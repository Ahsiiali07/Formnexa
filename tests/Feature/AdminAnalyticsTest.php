<?php

namespace Tests\Feature;

use App\Models\Invoice;
use App\Models\Resume;
use App\Models\User;
use App\Support\ResumeCatalog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AdminAnalyticsTest extends TestCase
{
    use RefreshDatabase;

    public function test_download_quality_separates_interaction_repeats_and_bots(): void
    {
        $invoice = Invoice::create(['invoice_number' => 'QUALITY']);
        $url = "/invoice/{$invoice->uuid}/pdf";
        $this->get($url)->assertOk();
        $this->post('/usage/interaction')->assertOk();
        $this->post('/usage/interaction')->assertOk();
        $this->get($url)->assertOk();
        $this->get($url, ['User-Agent' => 'ExampleBot'])->assertOk();
        $this->assertSame(1, DB::table('usage_events')->where('event', 'interact')->count());
        foreach (['pdf_unverified', 'pdf_engaged', 'pdf_bot'] as $event) {
            $this->assertSame(1, DB::table('usage_events')->where('event', $event)->count());
        }
        $this->assertSame(2, DB::table('usage_events')->where('event', 'pdf_repeat')->count());
        $this->assertSame(2, DB::table('usage_events')->where('event', 'pdf')->count());
        $this->actingAs(User::factory()->create(['is_admin' => true]))->get('/admin')
            ->assertOk()->assertSee('Traffic quality for this period');
    }

    public function test_period_filters_and_csv_export_share_totals_and_daily_dates(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 28)->setTime(10, 0));
        foreach ([0, 6, 7, 13, 14, 27, 28] as $offset) {
            foreach (['view', 'pdf'] as $event) {
                DB::table('usage_events')->insert([
                    'day' => now('Asia/Karachi')->subDays($offset)->toDateString(),
                    'visitor' => (string) \Illuminate\Support\Str::uuid(),
                    'source' => 'Direct / unknown', 'registered' => false,
                    'event' => $event, 'tool' => $event === 'pdf' ? 'invoice.pdf' : null,
                ]);
            }
        }
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        foreach ([7 => 2, 14 => 4, 28 => 6] as $period => $count) {
            $response = $this->get("/admin?days={$period}")->assertOk()
                ->assertSee("Last {$period} days")->assertSee('Export CSV');
            $report = $response->viewData('analytics');
            $this->assertCount($period, $report['days']);
            $this->assertEquals($count, $report['week']['downloads']);
            $this->assertEquals($count * 2, $report['week']['sessions']);
            $start = now('Asia/Karachi')->subDays($period - 1)->toDateString();
            $export = $this->get("/admin/analytics/export?days={$period}")->assertOk()
                ->assertDownload("formnexa-stats-{$start}-to-2026-12-28.csv");
            $rows = array_map(static fn ($line) => str_getcsv($line, ',', '"', ''), explode("\n", trim($export->streamedContent())));
            $this->assertSame(['Total', (string) ($count * 2), (string) $count, (string) $count, '0', '0'], $rows[2]);
            $this->assertSame($start, $rows[6][0]);
            $this->assertSame('2026-12-28', $rows[5 + $period][0]);
        }
        $this->get('/admin')->assertOk()->assertSee('Last 7 days');
        $this->getJson('/admin?days=365')->assertUnprocessable();
        $this->getJson('/admin/analytics/export?days=365')->assertUnprocessable();
    }

    public function test_analytics_export_requires_admin_access(): void
    {
        $this->get('/admin/analytics/export')->assertRedirect('/login');
        $this->actingAs(User::factory()->create(['is_admin' => false]))
            ->get('/admin/analytics/export')->assertForbidden();
    }

    public function test_draft_retries_are_scoped_to_one_session_and_do_not_merge_changed_content(): void
    {
        $this->travelTo(now()->setTime(10, 0));
        $body = ['invoice_number' => 'ABC', 'items' => [['quantity' => 1, 'unit_price' => 0]]];
        $headers = ['X-Draft-Key' => 'draft-one'];
        $first = $this->postJson('/api/invoices', $body, $headers)->assertOk()->json('uuid');
        $this->postJson('/api/invoices', $body, $headers)->assertOk()->assertJsonPath('uuid', $first);
        $this->postJson('/api/invoices', $body, ['X-Draft-Key' => 'draft-two'])->assertOk();
        $this->postJson('/api/invoices', $body + ['from_name' => 'Changed'], $headers)->assertOk();
        $this->assertDatabaseCount('invoices', 3);
        $this->flushSession();
        $this->postJson('/api/invoices', $body, $headers)->assertOk();
        $this->assertDatabaseCount('invoices', 4);
        $this->travel(121)->seconds();
        $this->postJson('/api/invoices', $body, $headers)->assertOk();
        $this->assertDatabaseCount('invoices', 5);
        $report = $this->actingAs(User::factory()->create(['is_admin' => true]))->get('/admin')
            ->assertOk()->assertSee('Document review')->viewData('analytics');
        $this->assertSame(3, $report['review']['invoices']['Possible duplicate']);
        $this->assertSame(2, $report['review']['invoices']['Repeat within 60s']);
        $this->assertEquals(1, $report['saves']->firstWhere('event', 'retry')->total);
    }

    public function test_save_activity_distinguishes_converter_updates_and_automation_signals_from_visits(): void
    {
        $this->freezeTime();
        $body = ['content' => ResumeCatalog::defaultContent()];
        $headers = ['X-Draft-Key' => 'ats-one', 'X-Resume-Source' => 'converter'];
        $uuid = $this->postJson('/api/resumes', $body, $headers)->assertOk()->json('uuid');
        $this->postJson('/api/resumes', $body, $headers)->assertOk()->assertJsonPath('uuid', $uuid);
        $this->postJson('/api/resumes', $body + ['uuid' => $uuid])->assertOk();
        for ($i = 0; $i < 4; $i++) {
            $this->postJson('/api/resumes', $body + ['title' => "CV $i"])->assertOk();
        }
        $this->postJson('/api/resumes', $body, ['User-Agent' => 'ExampleBot'])->assertOk();
        $this->assertDatabaseCount('resumes', 6);
        $this->assertDatabaseHas('usage_events', ['event' => 'retry', 'tool' => 'converter']);
        $this->assertDatabaseHas('usage_events', ['event' => 'update', 'tool' => 'resume']);
        $this->assertDatabaseHas('usage_events', ['event' => 'burst']);
        $this->assertDatabaseHas('usage_events', ['event' => 'bot_create']);
        $report = $this->actingAs(User::factory()->create(['is_admin' => true]))->get('/admin')
            ->assertOk()->viewData('analytics');
        $this->assertSame(0, $report['week']['sessions']);
        $this->assertSame(5, $report['review']['resumes']['Possible duplicate']);
    }

    public function test_report_deduplicates_sessions_and_counts_only_pdf_attachments(): void
    {
        $this->get('/fpsc-photo-resizer', ['Referer' => 'https://www.google.com.pk/search?q=private'])
            ->assertOk()->assertSee('recordToolStart');
        $this->post('/usage/start/fpsc-photo-resizer')->assertOk();
        $this->post('/usage/start/fpsc-photo-resizer')->assertOk();
        $this->post('/usage/start/unknown')->assertNotFound();
        $invoice = Invoice::create(['invoice_number' => 'ABC']);
        $this->get("/invoice/{$invoice->uuid}/pdf?stream=1")->assertOk();
        $this->get("/invoice/{$invoice->uuid}/pdf")->assertOk();
        $this->get('/invoice/not-found/pdf')->assertNotFound();
        $this->get('/', ['User-Agent' => 'Googlebot'])->assertOk();
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->get('/')->assertOk();
        $report = $this->get('/admin')->assertOk()->assertSee('Most-used tools')->viewData('analytics');
        $this->assertSame(1, $report['week']['sessions']);
        $this->assertEquals(1, $report['week']['views']);
        $this->assertEquals(1, $report['week']['downloads']);
        $this->assertSame(1, $report['pdfs']['invoice.pdf']);
        $this->assertFalse(array_values($report['days'])[0]['tracked']);
        $this->assertTrue(array_values($report['days'])[6]['tracked']);
        $this->assertSame(1, $report['tools']['fpsc-photo-resizer']);
        $this->assertSame(['Google'], DB::table('usage_events')->distinct()->pluck('source')->all());
    }

    public function test_saved_records_use_pakistan_midnight_and_flag_samples_without_filtering(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 21)->setTime(10, 0));
        $user = User::factory()->create();
        foreach (['2026-12-14 18:59:59', '2026-12-14 19:00:00', '2026-12-20 19:00:00'] as $date) {
            Invoice::create(['created_at' => $date, 'from_name' => 'Pulse Growth Digital',
                'to_name' => 'Urban Thread Apparel', 'invoice_number' => 'AGY-1289']);
        }
        Resume::create(['content' => ResumeCatalog::defaultContent(), 'user_id' => $user->id]);
        $this->actingAs($user)->get('/?utm_source=bing')->assertOk();
        $report = $this->actingAs(User::factory()->create(['is_admin' => true]))->get('/admin')
            ->assertOk()->assertSee('Possible duplicate')->assertSee('Sample names')->assertSee('Sample profile')
            ->viewData('analytics');
        $this->assertSame(2, $report['week']['invoices']);
        $this->assertSame(1, $report['days']['2026-12-21']['invoices']);
        $this->assertSame([2, 1], $report['owners']);
        $this->assertSame('Bing', $report['sources']->first()->source);
        $this->assertSame(1, $report['audience'][1]->sessions);
    }
}
