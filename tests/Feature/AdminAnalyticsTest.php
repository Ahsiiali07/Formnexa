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
