@php
    $today = $days[array_key_last($days)];
    $cards = [
        'sessions' => 'Visitor sessions', 'views' => 'Page views',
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
    .usage-chart {display:flex;gap:5px;text-align:center;justify-content:space-between}
    .usage-chart > div {flex:1;min-width:0}
    .usage-chart span {display:flex;align-items:end;height:80px;background:#f6f8f6;border-bottom:1px solid #d6e1da;margin:5px 0}
    .usage-chart i {width:100%;border-radius:5px 5px 0 0}
    .usage-chart small {display:block;font-size:11px}
</style>
<section class="usage" aria-label="Usage analytics">
    <h2>Last 7 days</h2>
    <p>{{ $days[array_key_first($days)]['label'] }} – {{ $today['label'] }} · Includes today so far · Pakistan time</p>
    <div class="usage-grid usage-cards">
        @foreach($cards as $key => $label)
            <div>{{ $label }}<strong>{{ number_format($week[$key] ?? 0) }}</strong>
                <small>{{ number_format($today[$key]) }} today</small>
            </div>
        @endforeach
    </div>
    @if(!$week['sessions'])
        <p>No visits recorded this week. Saved records are counted separately.</p>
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
