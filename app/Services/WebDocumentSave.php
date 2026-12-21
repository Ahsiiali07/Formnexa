<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Resume;
use Closure;
use Illuminate\Http\Request;

class WebDocumentSave
{
    // Both web store routes lock the session before reading this short-lived retry list.
    public function run(Request $request, array $validated, Closure $save): Invoice|Resume
    {
        $invoice = $request->routeIs('invoice.store');
        $kind = $invoice ? 'invoice' : 'resume';
        $session = $request->session();
        $now = now()->timestamp;
        $key = $request->header('X-Draft-Key');
        $fingerprint = null;
        $recent = array_filter($session->get('document_retries', []), fn ($entry) => $entry['expires'] > $now);
        if (empty($validated['uuid']) && $key && $request->isJson() && !$request->allFiles()) {
            $fingerprint = hash('sha256', serialize([$kind, $request->user()?->id, $key, $validated]));
            if (isset($recent[$fingerprint])) {
                $query = $invoice ? Invoice::query() : Resume::query();
                $previous = $query->where('user_id', $request->user()?->id)
                    ->where('uuid', $recent[$fingerprint]['uuid'])->first();
                if ($previous) {
                    $request->attributes->set('document_event', 'retry');
                    return $previous;
                }
            }
        }

        $result = $save();
        $document = $result[$kind];
        $event = 'update';
        if ($result['created']) {
            if ($fingerprint) {
                $recent[$fingerprint] = ['expires' => $now + 120, 'uuid' => $document->uuid];
            }
            $times = array_filter($session->get('document_times', []), fn ($time) => $time > $now - 60);
            $times[] = $now;
            $session->put('document_times', array_slice($times, -5));
            $event = count($times) >= 5 ? 'burst' : 'create';
        } else {
            // An older retry must never return a stale saved version after edits.
            $recent = array_filter($recent, fn ($entry) => $entry['uuid'] !== $document->uuid);
        }
        $session->put('document_retries', array_slice($recent, -12, null, true));
        $request->attributes->set('document_event', $event);

        return $document;
    }
}
