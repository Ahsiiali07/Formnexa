<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class RecordUsage
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $bot = preg_match('/bot|crawler|spider|slurp|headless|facebookexternalhit|lighthouse/i', $request->userAgent() ?? '');
        $save = $request->attributes->get('document_event');
        if (!$response->isOk() || $request->isMethod('HEAD') || $request->routeIs('admin.*')
            || $request->user()?->is_admin || $request->prefetch() ) {
            return $response;
        }

        $type = $response->headers->get('Content-Type', '');
        if ($save) {
            $event = $bot && in_array($save, ['create', 'burst'], true) ? 'bot_create' : $save;
            $tool = $request->routeIs('invoice.store') ? 'invoice' :
                ($request->header('X-Resume-Source') === 'converter' ? 'converter' : 'resume');
        } elseif ($request->routeIs('usage.interaction')) {
            $event = 'interact';
            $tool = null;
        } elseif ($request->routeIs('usage.start')) {
            $event = 'start';
            $tool = $request->route('tool');
        } elseif ($request->isMethod('GET') && str_starts_with($type, 'text/html')) {
            $event = 'view';
            $tool = null;
        } elseif (str_starts_with($type, 'application/pdf')
            && str_starts_with($response->headers->get('Content-Disposition', ''), 'attachment')
            && $request->routeIs('resume.pdf', 'invoice.pdf', 'paystub.pdf', 'letter.resignation.pdf')) {
            $event = 'pdf';
            $tool = $request->route()->getName();
        } else {
            return $response;
        }

        if ($bot && !$save && $event !== 'pdf') return $response;

        // A separate random key survives login session rotation. Never log the session cookie.
        $session = $request->session();
        if (!$session->has('usage.visitor')) {
            $session->put('usage', [
                'visitor' => (string) Str::uuid(),
                'source' => $this->source($request),
            ]);
        }

        try {
            $record = [
                'day' => now('Asia/Karachi')->toDateString(),
                'visitor' => $session->get('usage.visitor'),
                'source' => $session->get('usage.source'),
                'registered' => $request->user() !== null,
                'event' => $event,
                'tool' => $tool,
            ];
            if ($event === 'interact') {
                if ($session->get('usage.interacted_day') === $record['day']) return $response;
                $session->put('usage.interacted_day', $record['day']);
            }
            if ($event === 'pdf') {
                $kind = $bot ? 'pdf_bot' : ($session->get('usage.interacted_day') === $record['day'] ? 'pdf_engaged' : 'pdf_unverified');
                DB::table('usage_events')->insert(array_replace($record, ['event' => $kind]));
                if ($request->route('uuid')) {
                    $key = hash('sha256', $tool.'|'.$request->route('uuid'));
                    $recent = array_filter($session->get('usage.pdf_recent', []), fn ($time) => $time > time() - 600);
                    if (isset($recent[$key])) {
                        DB::table('usage_events')->insert(array_replace($record, ['event' => 'pdf_repeat']));
                    }
                    $recent[$key] = time();
                    $session->put('usage.pdf_recent', array_slice($recent, -30, null, true));
                }
                if ($bot) return $response;
            }
            DB::table('usage_events')->insert($record);
        } catch (\Throwable $error) {
            // A reporting failure must never interrupt a visitor's download.
            report($error);
        }

        return $response;
    }

    private function source(Request $request): string
    {
        $host = strtolower((string) parse_url($request->headers->get('referer', ''), PHP_URL_HOST));
        $tag = $request->query('utm_source');
        if (is_string($tag) && $tag !== '') {
            $host = strtolower(trim($tag));
        } elseif ($host === '' || $host === $request->getHost()) {
            return 'Direct / unknown';
        }

        return match (true) {
            (bool) preg_match('/(^|\.)google(\.[a-z]{2,3}(\.[a-z]{2})?)?$/', $host) => 'Google',
            (bool) preg_match('/(^|\.)bing(\.com)?$/', $host) => 'Bing',
            (bool) preg_match('/(^|\.)(facebook|fb|instagram|linkedin|twitter|x|whatsapp|youtube|reddit|tiktok|pinterest|telegram|t\.co|t\.me|wa\.me)(\.com|\.net)?$/', $host) => 'Social',
            default => 'Other referral',
        };
    }
}
