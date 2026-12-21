<?php

namespace App\Services;

use App\Support\ResumeCatalog;
use App\Support\TemplateCatalog;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AdminAnalytics
{
    public function report(Collection $invoices, Collection $resumes): array
    {
        $today = now('Asia/Karachi')->startOfDay()->toImmutable();
        $start = $today->subDays(6);
        $events = DB::table('usage_events')->whereBetween('day', [$start->toDateString(), $today->toDateString()]);
        $firstDay = DB::table('usage_events')->min('day');
        $pdfs = (clone $events)->where('event', 'pdf')->selectRaw('tool, COUNT(*) AS deliveries')
            ->groupBy('tool')->pluck('deliveries', 'tool');
        $metrics = "COUNT(DISTINCT visitor) AS sessions,
            SUM(CASE WHEN event = 'view' THEN 1 ELSE 0 END) AS views,
            SUM(CASE WHEN event = 'pdf' THEN 1 ELSE 0 END) AS downloads";
        $traffic = (clone $events)->selectRaw("day, $metrics")->groupBy('day')->get()->keyBy('day');
        $week = (array) (clone $events)->selectRaw($metrics)->first();
        $sources = (clone $events)->selectRaw("source, $metrics")->groupBy('source')
            ->orderByDesc('sessions')->get();
        $tools = (clone $events)->where('event', 'start')->selectRaw('tool, COUNT(DISTINCT visitor) AS sessions')
            ->groupBy('tool')->orderByDesc('sessions')->limit(8)->pluck('sessions', 'tool');
        $audience = (clone $events)->selectRaw("registered, $metrics")->groupBy('registered')->get()->keyBy('registered');

        // Document timestamps are UTC. Use half-open ranges so local midnight belongs to one day.
        $days = [];
        $ranges = [];
        $bindings = [];
        for ($date = $start; $date <= $today; $date = $date->addDay()) {
            $key = $date->toDateString();
            $days[$key] = [
                'label' => $date->format('M j'),
                'tracked' => $firstDay !== null && $key >= $firstDay,
                'sessions' => $traffic[$key]->sessions ?? 0,
                'views' => $traffic[$key]->views ?? 0,
                'downloads' => $traffic[$key]->downloads ?? 0,
                'invoices' => 0, 'resumes' => 0,
            ];
            $ranges[] = 'WHEN created_at < ? THEN ?';
            array_push($bindings, $date->addDay()->utc()->toDateTimeString(), $key);
        }
        $owners = [0, 0];
        foreach (['invoices', 'resumes'] as $table) {
            $rows = DB::table($table)->where('created_at', '>=', $start->utc())
                ->where('created_at', '<', $today->addDay()->utc())
                ->selectRaw('CASE '.implode(' ', $ranges).' END AS created_day, COUNT(*) AS records, COUNT(user_id) AS owned', $bindings)
                ->groupBy('created_day')->get();
            foreach ($rows as $row) {
                $days[$row->created_day][$table] = $row->records;
                $owners[1] += $row->owned;
                $owners[0] += $row->records - $row->owned;
            }
            $week[$table] = array_sum(array_column($days, $table));
        }

        $flags = $this->flags($invoices, $resumes);

        return compact('week', 'days', 'sources', 'tools', 'audience', 'owners', 'flags', 'pdfs');
    }

    private function flags(Collection $invoices, Collection $resumes): array
    {
        $flags = ['invoices' => [], 'resumes' => []];
        $samples = [];
        foreach (TemplateCatalog::templates() as $template) {
            if (!empty($template['from_name'])) {
                $samples[] = [$template['from_name'], $template['to_name']];
            }
        }
        $profiles = [];
        foreach (ResumeCatalog::templates() as $template) {
            $person = $template['preset_content']['personal'];
            if (!empty($person['email'])) {
                $profiles[] = [$person['full_name'], $person['email']];
            }
        }

        // Compare only displayed records. Guest matches can belong to different people.
        $seen = [];
        foreach ($invoices->sortBy('id') as $invoice) {
            $names = [$invoice->from_name, $invoice->to_name];
            if (in_array($names, $samples, true)) {
                $flags['invoices'][$invoice->id][] = 'Sample names';
            } elseif (blank($names[0]) && blank($names[1]) && (float) $invoice->total === 0.0) {
                $flags['invoices'][$invoice->id][] = 'Empty details';
            }
            $key = serialize($invoice->only(['user_id', 'invoice_title', 'invoice_number', 'from_name',
                'to_name', 'from_email', 'to_email', 'currency', 'total']));
            if (isset($seen[$key])) {
                $flags['invoices'][$invoice->id][] = 'Possible duplicate';
            }
            $seen[$key] = true;
        }
        $seen = [];
        foreach ($resumes->sortBy('id') as $resume) {
            $person = $resume->content['personal'] ?? [];
            if (in_array([$person['full_name'] ?? null, $person['email'] ?? null], $profiles, true)) {
                $flags['resumes'][$resume->id][] = 'Sample profile';
            }
            $key = serialize([$resume->user_id, $resume->content]);
            if (isset($seen[$key])) {
                $flags['resumes'][$resume->id][] = 'Possible duplicate';
            }
            $seen[$key] = true;
        }

        return $flags;
    }
}
