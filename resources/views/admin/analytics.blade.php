@php
    $today = $days[array_key_last($days)];
    $cards = [
        'sessions' => 'Recorded sessions', 'views' => 'Page views',
        'invoices' => 'Invoices & docs', 'resumes' => 'Resumes', 'downloads' => 'PDF downloads',
    ];
@endphp
<style>
    .usage {background:white;border:1px solid #dbe4dc;border-radius:18px;padding:clamp(14px,3vw,26px);color:#17211b;font-size:13px}
    .usage h2 {font-size:21px;font-weight:750;letter-spacing:-.03em}
    .usage h3 {font-size:14px;font-weight:700;margin-bottom:10px}
    .usage p,.usage small,.usage th {color:#58685f;font-size:12px;line-height:1.6}
    .usage-grid {display:grid;gap:16px;grid-template-columns:repeat(auto-fit,minmax(min(100%,270px),1fr));margin:20px 0}
    .usage-cards {grid-template-columns:repeat(auto-fit,minmax(125px,1fr));gap:8px}
    .usage-cards div {background:#f3f7f4;padding:12px;border-radius:12px;font-weight:600}
    .usage-cards strong {display:block;font-size:26px;color:#184f3a}
    .usage table {width:100%;text-align:right;font-variant-numeric:tabular-nums}
    .usage th,.usage td {padding:6px 3px;border-bottom:1px solid #edf1ed}
    .usage tr > :first-child {text-align:left}
    .usage-heading,.usage-actions {display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap}
    .usage-actions {gap:6px}
    .usage-actions a {padding:8px 12px;border:1px solid #dbe4dc;border-radius:10px;font-weight:700;white-space:nowrap}
    .usage-actions a:hover {background:#e8f7ed}
    .usage-actions a[aria-current="true"],.usage-actions .usage-export {background:#184f3a;color:white;border-color:#184f3a}
    .usage-grid > div {min-width:0}
    .usage-chart {display:flex;gap:5px;text-align:center;justify-content:space-between;overflow-x:auto;padding-bottom:6px}
    .usage-chart > div {flex:1;min-width:42px}
    .usage-chart span {display:flex;align-items:end;height:80px;background:#f6f8f6;border-bottom:1px solid #d6e1da;margin:5px 0}
    .usage-chart i {width:100%;border-radius:5px 5px 0 0}
    .usage-chart small {display:block;font-size:11px}
</style>
<section class="usage" aria-label="Usage analytics">
    <div class="usage-heading">
        <h2>Last {{ $period }} days</h2>
        <nav class="usage-actions" aria-label="Analytics period and export">
            @foreach([7, 14, 28] as $option)
                <a href="{{ route('admin.dashboard', ['days' => $option]) }}" aria-current="{{ $period === $option ? 'true' : 'false' }}">{{ $option }} days</a>
            @endforeach
            <a class="usage-export" href="{{ route('admin.analytics.export', ['days' => $period]) }}">Export CSV</a>
        </nav>
    </div>
    <p>{{ $days[array_key_first($days)]['label'] }} – {{ $today['label'] }} · Includes today so far · Pakistan time</p>
    <div class="usage-grid usage-cards">
        @foreach($cards as $key => $label)
            <div>{{ $label }}<strong>{{ number_format($week[$key] ?? 0) }}</strong>
                <small>{{ number_format($today[$key]) }} today</small>
            </div>
        @endforeach
    </div>
    @if(!$week['sessions'])
        <p>No visits recorded in this period. Saved records are counted separately.</p>
    @endif
    @if(!$days[array_key_first($days)]['tracked'])
        <p>A dash marks dates before the first recorded visit. Traffic totals only cover tracked days.</p>
    @endif
    <div class="usage-grid">
        @foreach(['sessions' => '#207457', 'views' => '#5478af', 'downloads' => '#7658b4'] as $key => $color)
            <div>
                <h3>{{ $cards[$key] }} per day</h3>
                @php($peak = max(1, max(array_column($days, $key))))
                <div class="usage-chart">
                    @foreach($days as $day)
                        <div>{{ $day['tracked'] ? $day[$key] : '–' }}
                            <span><i style="height:{{ 100 * $day[$key] / $peak }}%;background:{{ $color }}"></i></span>
                            <small>{{ $day['label'] }}</small>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
    <div class="usage-grid">
        <div>
            <h3>First traffic source</h3>
            <table>
                <thead><tr><th>Source</th><th>Sessions</th><th>PDFs</th></tr></thead>
                <tbody>
                @forelse($sources as $row)
                    <tr><td>{{ $row->source }}</td><td>{{ $row->sessions }}</td><td>{{ $row->downloads }}</td></tr>
                @empty
                    <tr><td colspan="3">No visits recorded yet</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div>
            <h3>Most-used tools</h3>
            <table>
                <thead><tr><th>Tool</th><th>Active sessions</th></tr></thead>
                <tbody>
                @forelse($tools as $tool => $count)
                    <tr><td>{{ str_replace('-', ' ', ucfirst($tool)) }}</td><td>{{ $count }}</td></tr>
                @empty
                    <tr><td colspan="2">No tool interactions yet</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div>
            <h3>Activity by account</h3>
            <table>
                <thead><tr><th>Account</th><th>Sessions</th><th>Records</th><th>PDFs</th></tr></thead>
                <tbody>
                @foreach(['Guest', 'Registered'] as $index => $label)
                    <tr><td>{{ $label }}</td><td>{{ $audience[$index]->sessions ?? 0 }}</td>
                        <td>{{ $owners[$index] }}</td><td>{{ $audience[$index]->downloads ?? 0 }}</td></tr>
                @endforeach
                </tbody>
            </table>
            <p>Signing in can place a session in both rows. Records use current ownership.</p>
        </div>
    </div>
    <h3>Traffic quality for this period</h3>
<p><strong>{{ $quality['interact']->sessions ?? 0 }} sessions had recorded browser interaction.</strong> This count covers available interaction tracking only. It is not comparable with older untracked dates. PDF deliveries and document creation counts may include repeat activity and are not unique users.</p>
    <table><tbody>
        <tr><td>Sessions with browser interaction</td><td>{{ $quality['interact']->sessions ?? 0 }}</td></tr>
        @foreach(['pdf_engaged' => 'PDFs after browser interaction that day', 'pdf_unverified' => 'PDFs without confirmed interaction', 'pdf_bot' => 'PDFs with bot-like browser identifiers', 'pdf_repeat' => 'Same document requested again within 10 minutes'] as $key => $label)
            <tr><td>{{ $label }}</td><td>{{ $quality[$key]->total ?? 0 }}</td></tr>
        @endforeach
    </tbody></table>
    <p>These measurements start with this update. Browser interaction is a signal of human activity, not proof of a unique person. Direct downloads and blocked JavaScript can lack the signal. Repeats overlap other PDF categories. Historical requests cannot be classified retrospectively. Bot-identified downloads are excluded from the main totals.</p>
    <h3>Document review · Last {{ $period }} days</h3>
    <div style="overflow-x:auto">
        <table>
            <thead><tr><th>Saved records</th><th>Total</th><th>Sample identity</th><th>Empty details</th><th>Possible repeats</th><th>Within 60s</th></tr></thead>
            <tbody>
            @foreach(['invoices' => 'Invoices & docs', 'resumes' => 'Resumes'] as $type => $label)
                <tr>
                    <td>{{ $label }}</td><td>{{ $week[$type] }}</td>
                    <td>{{ $review[$type]['Sample names'] ?? $review[$type]['Sample profile'] ?? 0 }}</td>
                    <td>{{ $type === 'invoices' ? ($review[$type]['Empty details'] ?? 0) : '–' }}</td>
                    <td>{{ $review[$type]['Possible duplicate'] ?? 0 }}</td>
                    <td>{{ $review[$type]['Repeat within 60s'] ?? 0 }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <p>Flags can overlap. Repeats match invoice number, type, parties, currency and total, or identical resume content, under the same account or among guests. Different guests can use the same template. The last column shows the subset saved within a minute of the previous match.</p>
    <div style="margin:18px 0;overflow-x:auto">
        <h3>Web save activity · Last {{ $period }} days</h3>
        <table>
            <thead><tr><th>Source</th><th>New</th><th>Edits</th><th>Retries prevented</th><th>Rapid creates</th><th>Bot indicators</th></tr></thead>
            <tbody>
            @foreach(['invoice' => 'Invoice tools', 'resume' => 'Resume builder', 'converter' => 'ATS converter'] as $tool => $label)
                @php($counts = $saves->where('tool', $tool)->pluck('total', 'event'))
                <tr>
                    <td>{{ $label }}</td>
                    <td>{{ $counts->only(['create', 'burst', 'bot_create'])->sum() }}</td>
                    <td>{{ $counts['update'] ?? 0 }}</td><td>{{ $counts['retry'] ?? 0 }}</td>
                    <td>{{ $counts['burst'] ?? 0 }}</td><td>{{ $counts['bot_create'] ?? 0 }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <p>Web tracking starts with this update and excludes signed-in admins and mobile API calls. New includes flagged creations. A bot-like browser identifier takes priority over rapid activity (fifth and later creations in one session within 60 seconds). Neither proves automation. The ATS converter saves before opening the builder.</p>
    </div>
    <h3>PDF downloads by document type</h3>
    <div class="usage-grid usage-cards">
        @foreach(['invoice.pdf' => 'Invoices & docs', 'resume.pdf' => 'Resumes', 'paystub.pdf' => 'Paystubs & salary slips', 'letter.resignation.pdf' => 'Resignation letters'] as $routeName => $name)
            <div>{{ $name }} <b>{{ $pdfs[$routeName] ?? 0 }}</b></div>
        @endforeach
    </div>
    <details>
        <summary class="cursor-pointer font-bold">Daily document counts and how to read this report</summary>
        <table>
            <thead><tr><th>Day</th><th>Invoices &amp; docs</th><th>Resumes</th></tr></thead>
            <tbody>
            @foreach(array_reverse($days) as $day)
                <tr><td>{{ $day['label'] }}</td><td>{{ $day['invoices'] }}</td><td>{{ $day['resumes'] }}</td></tr>
            @endforeach
            </tbody>
        </table>
        <p>Records include saved drafts and samples. The document tabs flag template identities and possible repeats among displayed rows. Flags never remove records.</p>
        <p>Tracking starts at deployment. Earlier traffic is unavailable. Sessions are counted once per period, even across days. Signed-in admins and common bots are excluded from traffic. The first campaign source or referrer can include paid visits. Google Search Console counts search clicks separately.</p>
        <p>Tool starts require browser interaction. PDFs count successful web attachments for business documents, resumes, paystubs and resignation letters. Previews and browser-only conversions are excluded. Delivery does not confirm a file was saved.</p>
    </details>
</section>
