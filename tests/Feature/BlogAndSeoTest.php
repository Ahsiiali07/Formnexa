<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Invoice;
use App\Models\Resume;
use App\Models\User;
use Database\Seeders\BlogPostSeeder;
use Database\Seeders\SearchGrowthBlogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogAndSeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_and_tool_pages_have_complete_seo_tags_and_schema(): void
    {
        $this->seed(BlogPostSeeder::class);

        $home = $this->get('/');
        $home->assertStatus(200)
            ->assertSee('<title>Free Invoice Maker, ATS Resume Builder &amp; PDF Tools | Formnexa</title>', false)
            ->assertSee('<link rel="canonical" href="http://localhost">', false)
            ->assertSee('href="http://localhost/favicon.svg?v=2"', false)
            ->assertSee('href="http://localhost/apple-touch-icon.png?v=2"', false)
            ->assertSee('property="og:title"', false)
            ->assertSee('property="og:image" content="http://localhost/images/og/default.jpg"', false)
            ->assertSee('name="twitter:card" content="summary_large_image"', false)
            ->assertSee('{"@context":"https://schema.org"', false)
            ->assertSee('"@type":"Organization"', false)
            ->assertSee('"@type":"WebSite"', false)
            ->assertSee('"alternateName":"Formnexa"', false)
            ->assertSee('"@type":"FAQPage"', false)
            ->assertSee('Free Invoice Maker, <span>Resume Builder &amp; PDF Converter</span>', false)
            ->assertSee('Practical guides to help you get paid &amp; hired.', false)
            ->assertDontSee('<meta name="keywords"', false)
            ->assertDontSee('<b></b>', false);

        $this->assertSame(1, preg_match_all('/<h1\b/i', $home->getContent()));
        $this->assertSame(0, preg_match_all('/<h4\b/i', $home->getContent()));
        $this->assertSame(0, preg_match_all('/<a\b(?![^>]*\bhref=)[^>]*>/i', $home->getContent()));
        $this->assertSame(0, preg_match_all('/<a\b[^>]*rel=["\']nofollow["\'][^>]*href=["\'](?:https?:\/\/(?:localhost|formnexa\.dcpakpattan\.gov\.pk)|\/)[^"\']*["\']/i', $home->getContent()));

        // Query parameters must strip cleanly from canonical URL and maintain a single H1
        $importView = $this->get('/resume-builder?import=1&utm_source=test');
        $importView->assertStatus(200)
            ->assertSee('<link rel="canonical" href="http://localhost/resume-builder">', false)
            ->assertSee('{"@context":"https://schema.org","@type":"WebApplication"', false)
            ->assertSee('{"@context":"https://schema.org","@type":"BreadcrumbList"', false);
        $this->assertSame(1, preg_match_all('/<h1\b/i', $importView->getContent()));

        $templates = $this->get('/resume-templates');
        $templates->assertStatus(200);
        $this->assertSame(1, preg_match_all('/<h1\b/i', $templates->getContent()));

        // Dedicated ATS Resume Converter landing page
        $atsConv = $this->get('/ats-resume-converter');
        $atsConv->assertStatus(200)
            ->assertSee('<title>Convert CV to ATS Format Free – Upload PDF or Word | Formnexa</title>', false)
            ->assertSee('Convert Your CV to ATS Format for Free', false)
            ->assertSee('Convert a PDF resume or Word resume to ATS format in a few minutes.', false)
            ->assertSee('Most CVs convert cleanly, but always review the result in the editor before you download:', false)
            ->assertSee('Single-column layouts such as Wall Street ATS Classic are generally the safest choice for automated screening.', false)
            ->assertSee('Is my CV stored?', false)
            ->assertSee('{"@context":"https://schema.org","@type":"WebApplication"', false)
            ->assertSee('{"@context":"https://schema.org","@type":"BreadcrumbList"', false);
        $this->assertSame(1, preg_match_all('/<h1\b/i', $atsConv->getContent()));

        // Unique SEO copy + schema on document generator and converter tool
        $quote = $this->get('/quote-generator');
        $quote->assertStatus(200)
            ->assertSee('Free Quote Generator – Make a Quotation PDF | Formnexa', false)
            ->assertSee('Quote vs. Estimate &amp; Sales Order', false)
            ->assertSee('"@type":"FAQPage"', false);
        $this->assertSame(1, preg_match_all('/<h1\b/i', $quote->getContent()));

        $pdfToWord = $this->get('/convert/pdf-to-word');
        $pdfToWord->assertStatus(200)
            ->assertSee('PDF to Word Converter Free Online (.DOCX) | Formnexa', false)
            ->assertSee('PDF to Word Converter (.DOCX)', false)
            ->assertSee('Word to PDF Converter', false)
            ->assertSee('All ' . count(\App\Support\ConverterCatalog::all()) . ' PDF Converters', false)
            ->assertSee('UtilitiesApplication', false);
        $this->assertSame(1, preg_match_all('/<h1\b/i', $pdfToWord->getContent()));

        $htmlToPdf = $this->get('/convert/html-to-pdf');
        $htmlToPdf->assertStatus(200);
        $this->assertSame(1, preg_match_all('/<h1\b/i', $htmlToPdf->getContent()));

        // Verify trailing-slash and www canonical 301 redirects
        $kernel = app(\Illuminate\Contracts\Http\Kernel::class);
        $slashReq = \Illuminate\Http\Request::create('http://localhost/ats-resume-checker/', 'GET');
        $slashRes = $kernel->handle($slashReq);
        $this->assertSame(301, $slashRes->getStatusCode());
        $this->assertSame('http://localhost/ats-resume-checker', $slashRes->headers->get('Location'));

        $wwwReq = \Illuminate\Http\Request::create('https://www.formnexa.dcpakpattan.gov.pk/paystub-generator/', 'GET');
        $wwwRes = $kernel->handle($wwwReq);
        $this->assertSame(301, $wwwRes->getStatusCode());
        $this->assertSame('https://formnexa.dcpakpattan.gov.pk/paystub-generator', $wwwRes->headers->get('Location'));
    }

    public function test_private_and_auth_routes_emit_noindex_headers_and_meta(): void
    {
        $login = $this->get('/login');
        $login->assertStatus(200)
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('<meta name="robots" content="noindex,follow">', false);

        $this->get('/signup')
            ->assertStatus(200)
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow');

        $invoice = Invoice::create([
            'invoice_number' => 'INV-9001',
            'invoice_title' => 'INVOICE',
            'from_name' => 'Studio Alpha',
            'to_name' => 'Client Beta',
            'currency' => 'USD',
            'currency_symbol' => '$',
            'total' => 250,
            'balance_due' => 250,
        ]);

        $this->get('/invoice/' . $invoice->uuid)
            ->assertStatus(200)
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('<meta name="robots" content="noindex,nofollow">', false);

        $resume = Resume::create([
            'title' => 'Jane Doe CV',
            'template_style' => 'flow_sidebar',
            'content' => ['personal' => ['full_name' => 'Jane Doe']],
        ]);

        $this->get('/resume/' . $resume->uuid)
            ->assertStatus(200)
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('<meta name="robots" content="noindex,nofollow">', false);

        // Ensure /api/* endpoints return X-Robots-Tag: noindex, nofollow (including 405 MethodNotAllowed)
        $this->get('/api/v1/bootstrap')
            ->assertStatus(200)
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow');

        $this->get('/api/resumes')
            ->assertStatus(405)
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    }

    public function test_public_blog_index_category_search_and_article_rendering(): void
    {
        $this->seed(BlogPostSeeder::class);

        $this->get('/blog')
            ->assertStatus(200)
            ->assertSee('Document, Resume &amp; PDF Guides Blog | Formnexa', false)
            ->assertSee('Asia, USA &amp; Europe', false)
            ->assertSee('Browse Guides by Category')
            ->assertSee('Resume and ATS')
            ->assertSee('Careers')
            ->assertSee('Invoicing and Payroll')
            ->assertSee('"@type":"BreadcrumbList"', false);

        $this->get('/blog/category/resumes')
            ->assertStatus(200)
            ->assertSee('ATS Resume &amp; CV Guides – Formatting Rules &amp; Layouts | Formnexa Blog', false)
            ->assertSee('Modern hiring relies heavily on Applicant Tracking Systems (ATS)')
            ->assertSee('ATS-Friendly Resume');

        $this->get('/blog?q=Europe')
            ->assertStatus(200)
            ->assertSee('<meta name="robots" content="noindex,follow">', false)
            ->assertSee('<link rel="canonical" href="http://localhost/blog">', false)
            ->assertSee('Asia, USA &amp; Europe', false);

        $this->get('/blog/international-invoice-format-asia-usa-europe-guide')
            ->assertStatus(200)
            ->assertSee('property="og:type" content="article"', false)
            ->assertSee('property="og:image" content="http://localhost/images/og/default.jpg"', false)
            ->assertSee('property="og:image:width" content="1200"', false)
            ->assertSee('property="og:image:height" content="630"', false)
            ->assertSee('name="twitter:image" content="http://localhost/images/og/default.jpg"', false)
            ->assertSee('property="article:published_time"', false)
            ->assertSee('property="article:modified_time"', false)
            ->assertSee('{"@context":"https://schema.org","@type":"BlogPosting"', false)
            ->assertSee('{"@context":"https://schema.org","@type":"BreadcrumbList"', false)
            ->assertSee('"name":"International Invoice Format Guide for Asia, USA & Europe (Free Template)"', false)
            ->assertSee('Open Free Multi-Currency Invoice Generator', false)
            ->assertSee('<h2 id="essential-elements-of-a-cross-border-business-invoice"', false);

        $this->get('/blog/non-existent-slug-999')->assertStatus(404);
    }

    public function test_phase5_cluster_blog_posts_are_drafts_meet_seo_criteria_and_render_for_admin(): void
    {
        $this->seed(BlogPostSeeder::class);
        $admin = User::factory()->create(['is_admin' => true]);

        $slugs = [
            'ats-resume-score-explained',
            'how-to-check-if-your-resume-is-ats-friendly',
            'ats-resume-keywords-how-to-match-a-job-description',
            'how-to-write-a-resignation-letter',
            'two-weeks-notice-letter-examples',
            'how-to-resign-professionally-checklist',
            'resignation-letter-for-new-job',
            'what-is-on-a-pay-stub',
            'paystub-vs-payslip-vs-salary-slip',
            'gross-pay-vs-net-pay-explained',
            'how-to-create-pay-stubs-for-employees',
            'salary-slip-format-pakistan-india-uae',
        ];

        foreach ($slugs as $slug) {
            $post = BlogPost::where('slug', $slug)->firstOrFail();
            $this->assertTrue($post->is_published, "Post {$slug} should be published");
            $this->assertGreaterThanOrEqual(900, str_word_count(strip_tags($post->content)), "Post {$slug} word count check");
            $this->assertLessThanOrEqual(60, strlen((string) $post->meta_title), "Post {$slug} meta_title <= 60");
            $this->assertLessThanOrEqual(155, strlen((string) $post->meta_description), "Post {$slug} meta_description <= 155");

            // Published Phase 5 cluster posts render publicly with full SEO schema
            $this->get('/blog/' . $slug)
                ->assertStatus(200)
                ->assertSee('Published ')
                ->assertSee('Updated ')
                ->assertSee('{"@context":"https://schema.org","@type":"BlogPosting"', false)
                ->assertSee('{"@context":"https://schema.org","@type":"BreadcrumbList"', false);
        }
    }

    public function test_admin_dashboard_blogs_crud_active_toggle_and_modules_data(): void
    {
        $this->seed(BlogPostSeeder::class);

        $regularUser = User::factory()->create();
        $admin = User::factory()->create(['is_admin' => true]);

        Invoice::create([
            'user_id' => $regularUser->id,
            'invoice_number' => 'INV-7001',
            'invoice_title' => 'INVOICE',
            'from_name' => 'Euro Studio',
            'to_name' => 'Asia Labs',
            'currency' => 'EUR',
            'currency_symbol' => '€',
            'total' => 1200,
            'balance_due' => 1200,
            'status' => 'draft',
        ]);

        Resume::create([
            'user_id' => $regularUser->id,
            'title' => 'Product Lead CV',
            'template_style' => 'flow_sidebar',
            'content' => ['personal' => ['full_name' => 'Alex Morgan']],
        ]);

        // Unauthenticated and non-admin blocked
        $this->get('/admin')->assertRedirect('/login');
        $this->actingAs($regularUser)->get('/admin')->assertStatus(403);

        // Admin sees all module data on /admin
        $this->actingAs($admin)
            ->get('/admin')
            ->assertStatus(200)
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('Admin Dashboard')
            ->assertSee('INV-7001')
            ->assertSee('Product Lead CV')
            ->assertSee($regularUser->email);

        // Add Blog via Admin
        $this->actingAs($admin)->post('/admin/blogs', [
            'title' => 'Global Tax ID Guide for USA and Europe Billing',
            'slug' => 'global-tax-id-guide-usa-europe',
            'category' => 'global-billing',
            'excerpt' => 'Short guide to formatting EIN and VAT IDs on international client invoices.',
            'content' => "## Regional Tax IDs\n\nInclude EIN for US clients and VAT ID across Europe.",
            'featured_tool_route' => 'invoice.studio',
            'featured_tool_label' => 'Launch Invoice Maker',
            'focus_keyword' => 'USA Europe invoice tax id',
            'is_published' => '1',
        ])->assertRedirect('/admin?tab=blogs');

        $post = BlogPost::where('slug', 'global-tax-id-guide-usa-europe')->firstOrFail();
        $this->assertTrue($post->is_published);

        // Edit Blog via Admin
        $this->actingAs($admin)->put('/admin/blogs/' . $post->id, [
            'title' => 'Updated Tax ID Guide for Asia, USA & Europe',
            'slug' => 'global-tax-id-guide-usa-europe',
            'category' => 'global-billing',
            'excerpt' => 'Updated short guide covering Asia, USA, and Europe billing fields.',
            'content' => "## Regional Tax IDs\n\nInclude EIN, VAT ID, or GST registration clearly.",
            'is_published' => '1',
        ])->assertRedirect('/admin?tab=blogs');

        $this->assertSame('Updated Tax ID Guide for Asia, USA & Europe', $post->fresh()->title);

        // Toggle Active -> Inactive hides it from public visitors & sitemap (logged-out gets 404)
        $this->actingAs($admin)
            ->patch('/admin/blogs/' . $post->id . '/toggle')
            ->assertRedirect('/admin?tab=blogs');

        $this->assertFalse($post->fresh()->is_published);
        auth()->logout();
        $this->get('/blog/' . $post->slug)->assertStatus(404);
        $this->get('/sitemap.xml')->assertDontSee('https://formnexa.dcpakpattan.gov.pk/blog/global-tax-id-guide-usa-europe', false);

        // Toggle Inactive -> Active restores it cleanly
        $this->actingAs($admin)
            ->patch('/admin/blogs/' . $post->id . '/toggle')
            ->assertRedirect('/admin?tab=blogs');

        $this->assertTrue($post->fresh()->is_published);
        $this->get('/blog/' . $post->slug)->assertStatus(200);

        // Sitemap contains active post and omits private/admin routes
        $this->actingAs($admin)->post('/admin/seo/sitemap')->assertRedirect('/admin?tab=seo');
        $this->get('/sitemap.xml')
            ->assertStatus(200)
            ->assertSee('https://formnexa.dcpakpattan.gov.pk/blog/global-tax-id-guide-usa-europe', false)
            ->assertDontSee('localhost', false)
            ->assertDontSee('127.0.0.1', false)
            ->assertDontSee('/admin', false)
            ->assertDontSee('/login', false);

        // Delete Blog via Admin
        $this->actingAs($admin)
            ->delete('/admin/blogs/' . $post->id)
            ->assertRedirect('/admin?tab=blogs');

        $this->assertDatabaseMissing('blog_posts', ['id' => $post->id]);
    }

    public function test_gsc_invalid_template_redirects_and_no_raw_js_api_links(): void
    {
        $this->get('/invoice-generator?template=undefined&style=modern')
            ->assertStatus(301)
            ->assertRedirect(route('invoice.studio'));

        $this->get('/resume-builder?template=undefined')
            ->assertStatus(301)
            ->assertRedirect(route('resume.builder'));

        $this->get('/invoice')
            ->assertStatus(301)
            ->assertRedirect('/invoice-generator');

        $this->get('/email')
            ->assertStatus(301)
            ->assertRedirect('/invoice-generator');

        $invoiceStudio = $this->get('/invoice-generator')->assertOk()->getContent();
        $this->assertStringNotContainsString("fetch('/api/invoices'", $invoiceStudio);
        $this->assertStringNotContainsString('"/email"', $invoiceStudio);

        $resumeBuilder = $this->get('/resume-builder')->assertOk()->getContent();
        $this->assertStringNotContainsString("fetch('/api/resumes'", $resumeBuilder);
        $this->assertStringNotContainsString("fetch('/api/resumes/import'", $resumeBuilder);

        $templates = $this->get('/templates')->assertOk()->getContent();
        $this->assertStringContainsString('rel="nofollow"', $templates);

        $resumeTemplates = $this->get('/resume-templates')->assertOk()->getContent();
        $this->assertStringContainsString('rel="nofollow"', $resumeTemplates);
    }

    public function test_prompt_a_pdf_to_word_redirect_kept_post_and_tool_guide_link(): void
    {
        $this->seed(BlogPostSeeder::class);

        $this->get('/blog/convert-pdf-to-docx-without-losing-formatting-guide')
            ->assertStatus(301)
            ->assertRedirect('/blog/convert-pdf-to-editable-word-without-losing-formatting');

        $keptPost = $this->get('/blog/convert-pdf-to-editable-word-without-losing-formatting')
            ->assertStatus(200)
            ->assertSee('<title>How to Convert PDF to DOCX and Keep the Layout</title>', false)
            ->assertSee('<meta name="description" content="Convert PDF to Word for free. Choose Editable Text to change the words, or Visual Layout to preserve the original page as an image.">', false)
            ->assertSee('/samples/conversion-example-visual.docx', false)
            ->assertSee('/samples/conversion-example-editable.docx', false)
            ->assertSee('"@type":"FAQPage"', false)
            ->assertSee('/convert/pdf-to-word', false)
            ->assertSee('/convert/word-to-pdf', false)
            ->assertSee('/blog/word-file-to-pdf-converter-docx-free-guide', false)
            ->assertDontSee('$(X, Y)', false)
            ->assertDontSee('&amp;rarr;', false);

        // Step 3 sub-bullets stay nested inside Step 3 so Step 4 continues in the same <ol>
        $keptHtml = $keptPost->getContent();
        $this->assertMatchesRegularExpression('/<ol\b[^>]*>.*?Open the converter:.*?Choose the right mode for your file:.*?<ul\b[^>]*>.*?Editable Text:.*?Visual Layout:.*?<\/ul>.*?Download and review:.*?<\/ol>/s', $keptHtml);

        $this->assertSame(1, preg_match_all('/<h1\b/i', $keptHtml));

        $this->get('/convert/pdf-to-word')
            ->assertStatus(200)
            ->assertSee('Read full PDF to Word formatting guide', false)
            ->assertSee('/blog/convert-pdf-to-editable-word-without-losing-formatting', false);

        $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->post('/admin/seo/sitemap')
            ->assertRedirect('/admin?tab=seo');

        $this->get('/sitemap.xml')
            ->assertStatus(200)
            ->assertSee('/blog/convert-pdf-to-editable-word-without-losing-formatting', false)
            ->assertDontSee('/blog/convert-pdf-to-docx-without-losing-formatting-guide', false);
    }

    public function test_prompt_b_ats_explainer_rewritten_with_faq_schema_and_inbound_link(): void
    {
        $this->seed(BlogPostSeeder::class);

        $atsExplainer = $this->get('/blog/what-is-an-ats-based-resume-guide')
            ->assertStatus(200)
            ->assertSee('<title>What Is an ATS Resume? Meaning, Full Form and Examples</title>', false)
            ->assertSee('<meta name="description" content="ATS stands for Applicant Tracking System. Learn what an ATS resume is, how it works, and how to make yours pass. Includes examples.">', false)
            ->assertSee('ATS means Applicant Tracking System, software employers use to collect and filter applications.', false)
            ->assertSee('ATS Full Form in Resume:', false)
            ->assertSee('/ats-resume-checker', false)
            ->assertSee('"@type":"FAQPage"', false);

        $atsHtml = $atsExplainer->getContent();
        $this->assertSame(1, preg_match_all('/<h1\b/i', $atsHtml));
        $this->assertSame(1, substr_count($atsHtml, 'ATS means Applicant Tracking System, software employers use to collect and filter applications.'));
        $answerPos = strpos($atsHtml, 'id="ats-full-form-in-a-resume-cv-meaning"');
        $carouselPos = strpos($atsHtml, 'Interactive Resume Studio');
        $this->assertNotFalse($answerPos);
        $this->assertNotFalse($carouselPos);
        $this->assertGreaterThan($answerPos, $carouselPos);

        // Re-seeding does not overwrite existing published_at on already published articles
        $originalPublishedAt = BlogPost::where('slug', 'what-is-an-ats-based-resume-guide')->value('published_at');
        $this->travel(2)->days();
        $this->seed(BlogPostSeeder::class);
        $this->assertEquals($originalPublishedAt, BlogPost::where('slug', 'what-is-an-ats-based-resume-guide')->value('published_at'));

        $this->get('/blog/convert-cv-to-ats-format-free-guide')
            ->assertStatus(200)
            ->assertSee('what is an ATS resume', false)
            ->assertSee('/blog/what-is-an-ats-based-resume-guide', false);
    }

    public function test_prompt_c_and_f_seo_updates_and_housekeeping(): void
    {
        $this->seed(BlogPostSeeder::class);

        // Prompt C titles, descriptions, and key headings/content
        $this->get('/convert/word-to-pdf')
            ->assertStatus(200)
            ->assertSee('<title>Word to PDF Converter (DOCX to PDF) Free | Formnexa</title>', false)
            ->assertSee('<meta name="description" content="Convert DOCX, RTF, ODT, and TXT files to A4 or US Letter PDF free online. Keeps headings, lists, tables, and images clean.">', false)
            ->assertSee('DOCX to PDF', false)
            ->assertDontSee('layout never shifts', false)
            ->assertSee('"@type":"FAQPage"', false);

        $this->get('/convert/pdf-to-powerpoint')
            ->assertStatus(200)
            ->assertSee('<title>PDF to PPTX Converter Free | Formnexa</title>', false)
            ->assertSee('<meta name="description" content="Convert PDF to PowerPoint (.pptx) for free. Keep charts and layout as slide images, or turn selectable text into editable titles and bullets.">', false)
            ->assertSee('/samples/conversion-example-editable.pptx', false)
            ->assertSee('/blog/how-to-convert-pdf-to-powerpoint', false)
            ->assertSee('"@type":"FAQPage"', false);

        $this->get('/blog/category/pdf-tools')
            ->assertStatus(200)
            ->assertSee('/convert/pdf-to-powerpoint', false);

        $this->get('/work-order-generator')
            ->assertStatus(200)
            ->assertSee('<title>Free Work Order Generator: Create and Download PDF</title>', false)
            ->assertSee('<meta name="description" content="Create professional work orders online. Add tasks, labour, parts and signatures, then download a PDF. Free.">', false)
            ->assertSee('Online Work Order Generator', false)
            ->assertSee('/timesheet-generator', false)
            ->assertSee('/invoice-generator', false)
            ->assertSee('/blog/weekly-timesheets-and-work-orders-contractor-guide', false)
            ->assertSee('"@type":"FAQPage"', false);

        $this->get('/blog/word-file-to-pdf-converter-docx-free-guide')
            ->assertStatus(200)
            ->assertSee('<title>How to Convert DOCX to PDF for Free (4 Easy Methods)</title>', false)
            ->assertSee('/convert/word-to-pdf', false);

        // Prompt F: zero duplicate titles/descriptions across config & published blog posts
        $titles = [];
        $descs = [];
        foreach (config('seo-pages', []) as $k => $v) {
            $titles[$v['title']][] = $k;
            $descs[$v['description']][] = $k;
        }
        foreach (BlogPost::published()->get() as $post) {
            $t = $post->meta_title ?: ($post->title . ' | Formnexa');
            $d = $post->meta_description ?: \Illuminate\Support\Str::limit($post->excerpt, 155, '');
            $titles[$t][] = $post->slug;
            $descs[$d][] = $post->slug;
        }
        foreach ($titles as $title => $owners) {
            $this->assertCount(1, $owners, "Duplicate SEO title found: {$title}");
        }
        foreach ($descs as $desc => $owners) {
            $this->assertCount(1, $owners, "Duplicate SEO description found: {$desc}");
        }

        // Prompt F: robots.txt blocks /api/ and API errors emit X-Robots-Tag: noindex
        $robotsTxt = file_get_contents(public_path('robots.txt')) ?: '';
        $this->assertStringContainsString('Disallow: /api/', $robotsTxt);
        $this->get('/api/invoices')->assertHeader('X-Robots-Tag', 'noindex, nofollow');

        // Prompt F: every Section 6 URL is in sitemap.xml, returns 200, and emits index,follow
        $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->post('/admin/seo/sitemap')
            ->assertRedirect('/admin?tab=seo');
        auth()->logout();
        $sitemap = $this->get('/sitemap.xml')->assertStatus(200)->getContent();

        foreach ([
            '/paystub-generator',
            '/convert/html-to-pdf',
            '/convert/pdf-to-ats',
            '/resignation-letter/new-job',
            '/resignation-letter/relocation',
            '/resignation-letter/personal-reasons',
            '/resignation-letter/short-notice',
            '/blog/what-is-on-a-pay-stub',
            '/blog/paystub-vs-payslip-vs-salary-slip',
            '/blog/salary-slip-format-pakistan-india-uae',
            '/blog/how-to-resign-professionally-checklist',
        ] as $path) {
            $this->assertStringContainsString($path, $sitemap);
            $this->get($path)
                ->assertStatus(200)
                ->assertSee('index,follow', false);
        }
    }

    public function test_tool_examples_and_discovery_links_render_without_javascript(): void
    {
        $this->seed(BlogPostSeeder::class);
        foreach ([
            '/convert/pdf-to-ats' => 'Mixed columns copied from a PDF',
            '/purchase-order-generator' => 'PKR 13,800',
            '/convert/pdf-to-excel' => '=SUM(B2:B4)',
            '/convert/pdf-to-jpg' => 'How to save one PDF page as a JPG',
        ] as $path => $example) {
            $this->get($path)->assertOk()->assertSee($example)
                ->assertSee('<meta name="robots" content="index,follow', false);
        }
        $this->get('/ats-resume-converter')->assertOk()->assertDontSee('Mixed columns copied from a PDF');
        foreach ([
            '/convert/pdf-to-ats' => ['/blog/how-to-edit-pdf-cv-online-free-guide'],
            '/convert/pdf-to-jpg' => ['/blog/how-to-convert-pdf-to-powerpoint'],
            '/convert/pdf-to-word' => ['/blog/how-to-convert-pdf-to-word-on-mobile'],
            '/purchase-order-generator' => ['/blog/purchase-order-vs-sales-order-vs-packing-slip'],
            '/invoice-generator' => ['/blog/invoice-vs-receipt-vs-quote-vs-proforma', '/blog/uk-germany-invoice-requirements-vat-guide'],
            '/blog/how-to-write-two-weeks-notice-resignation-letter-guide' => [
                '/resignation-letter/new-job', '/resignation-letter/personal-reasons',
                '/resignation-letter/relocation', '/resignation-letter/short-notice',
            ],
        ] as $source => $targets) {
            $page = $this->get($source)->assertOk();
            foreach ($targets as $target) {
                $page->assertSee('href="'.url($target).'"', false);
                $this->get($target)->assertOk()->assertSee('<meta name="robots" content="index,follow', false);
            }
        }
    }

    public function test_mobile_guide_seeder_only_refreshes_the_target_article(): void
    {
        $this->seed(BlogPostSeeder::class);
        $post = BlogPost::where('slug', 'how-to-convert-pdf-to-word-on-mobile')->firstOrFail();
        $date = $post->published_at;
        $post->update(['content' => 'Previous guide']);
        $other = BlogPost::where('slug', 'how-to-convert-pdf-to-powerpoint')->firstOrFail();
        $other->update(['title' => 'Custom title']);
        $this->seed(\Database\Seeders\MobilePdfGuideSeeder::class);
        $this->assertStringContainsString('Convert a PDF to Word on Android', $post->refresh()->content);
        $this->assertTrue($date->equalTo($post->published_at));
        $this->assertSame('Custom title', $other->refresh()->title);
    }

    public function test_prompt_d_and_e_pakistan_cv_draft_support_and_trust_pages(): void
    {
        $this->seed(BlogPostSeeder::class);

        // Prompt D: /resume-templates/pakistan-cv + DOCX download + updated Pakistan guide
        $pkPage = $this->get('/resume-templates/pakistan-cv')
            ->assertStatus(200)
            ->assertSee('<title>Free Pakistani CV Template (Word and PDF, ATS-Friendly)</title>', false)
            ->assertSee('<meta name="description" content="Download a free CV template made for Pakistani job applications. ATS-friendly, editable, in Word and PDF.">', false)
            ->assertSee('/resume-builder?template=pakistan-ats-cv', false)
            ->assertSee('/resume-templates/pakistan-cv/download-docx', false)
            ->assertSee('/blog/cv-format-for-jobs-in-pakistan-guide', false)
            ->assertSee('"@type":"FAQPage"', false);
        $this->assertSame(1, preg_match_all('/<h1\b/i', $pkPage->getContent()));

        $docxRes = $this->get('/resume-templates/pakistan-cv/download-docx')
            ->assertStatus(200)
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        $this->assertStringStartsWith('PK', $docxRes->getContent());

        $this->get('/resume-templates')->assertStatus(200)->assertSee('/resume-templates/pakistan-cv', false);
        $this->get('/templates')->assertStatus(200)->assertSee('/resume-templates/pakistan-cv', false);

        $this->get('/blog/cv-format-for-jobs-in-pakistan-guide')
            ->assertStatus(200)
            ->assertSee('<title>CV Format in Pakistan (2026): Best Layout and Template</title>', false)
            ->assertSee('<meta name="description" content="The best CV format for jobs in Pakistan: sections, length, photo, and a free template you can download and edit.">', false)
            ->assertSee('/resume-templates/pakistan-cv', false);

        $admin = User::factory()->create(['is_admin' => true]);
        $slug = 'how-to-convert-pdf-to-word-on-mobile';
        $post = BlogPost::where('slug', $slug)->firstOrFail();
        $this->assertTrue($post->is_published);
        $this->get('/blog/' . $slug)
            ->assertOk()
            ->assertHeaderMissing('X-Robots-Tag')
            ->assertSee('<meta name="robots" content="index,follow', false)
            ->assertSee('Convert a PDF to Word on iPhone')
            ->assertSee('Convert a PDF to Word on Android')
            ->assertSee('Download File Again');

        $post->update(['is_published' => false]);
        $this->get('/blog/' . $slug)->assertNotFound();
        $this->actingAs($admin)->get('/blog/' . $slug)
            ->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('<meta name="robots" content="noindex,nofollow">', false)
            ->assertSee('Draft Preview');
        auth()->logout();
        $post->update(['is_published' => true]);

        $aboutRes = $this->get('/about')
            ->assertStatus(200)
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        $this->assertSame(1, preg_match_all('/<h1\b/i', $aboutRes->getContent()));

        $filesRes = $this->get('/how-we-handle-your-files')
            ->assertStatus(200)
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('<title>How Formnexa Handles Your Files | Formnexa</title>', false)
            ->assertDontSee('Draft', false)
            ->assertDontSee('TODO:', false)
            ->assertDontSee('ConverterController', false)
            ->assertDontSee('DocumentConverter', false)
            ->assertDontSee('sys_get_temp_dir', false)
            ->assertDontSee('@unlink', false)
            ->assertDontSee('/api/convert/', false)
            ->assertDontSee('pending_builder_import', false);
        $this->assertSame(1, preg_match_all('/<h1\b/i', $filesRes->getContent()));

        $this->get('/convert/word-to-pdf')->assertStatus(200)->assertDontSee('/how-we-handle-your-files', false);
        $this->get('/ats-resume-checker')->assertStatus(200)->assertDontSee('/how-we-handle-your-files', false);

        // Dynamic counts agree across nav, sidebar, checker, and converter pages
        $tplCount = count(\App\Support\ResumeCatalog::templates());
        $convCount = count(\App\Support\ConverterCatalog::all());
        $this->get('/ats-resume-checker')
            ->assertSee($tplCount . ' editorial serif', false)
            ->assertSee('Loads your content into ' . $tplCount . ' ATS layouts', false);
        $this->get('/blog/what-is-an-ats-based-resume-guide')
            ->assertSee('All ' . $convCount . ' PDF Converters', false);

        // Sitemap includes /resume-templates/pakistan-cv and excludes drafts/thin support posts & trust pages
        $this->actingAs($admin)->post('/admin/seo/sitemap')->assertRedirect('/admin?tab=seo');
        auth()->logout();
        $this->get('/sitemap.xml')
            ->assertStatus(200)
            ->assertSee('/resume-templates/pakistan-cv', false)
            ->assertDontSee('/about', false)
            ->assertDontSee('/how-we-handle-your-files', false)
            ->assertSee('/blog/how-to-convert-pdf-to-powerpoint', false)
            ->assertSee('how-to-convert-pdf-to-word-on-mobile', false);
    }

    public function test_growth_guide_steps_1_to_9_links_analytics_og_hygiene_and_draft_clusters(): void
    {
        $this->seed(BlogPostSeeder::class);
        $admin = User::factory()->create(['is_admin' => true]);

        // Step 1 & 2: Footer & strongest ATS post internal links
        $this->get('/')->assertStatus(200)
            ->assertSee('/convert/html-to-pdf', false)
            ->assertSee('/convert/pdf-to-ats', false);

        $this->get('/blog/convert-cv-to-ats-format-free-guide')
            ->assertStatus(200)
            ->assertSee('Upload your PDF or Word CV to the free ATS Resume Converter')
            ->assertSee("Check your resume's ATS score free")
            ->assertSee('/ats-resume-checker', false)
            ->assertSee('/convert/pdf-to-ats', false)
            ->assertSee('/resume-builder', false)
            ->assertSee('/blog/what-is-an-ats-based-resume-guide', false)
            ->assertSee('/blog/convert-pdf-to-editable-word-without-losing-formatting', false)
            ->assertSee('Next Steps', false);

        // Step 3: Privacy-respecting telemetry events & updated /privacy policy
        $this->get('/paystub-generator')->assertStatus(200)
            ->assertSee('tool_view', false)
            ->assertSee('tool_start', false)
            ->assertSee('tool_success', false)
            ->assertSee('"paystub-generator"', false);
        $this->get('/privacy')->assertStatus(200)
            ->assertSee('tool_view', false)
            ->assertSee('tool_start', false)
            ->assertSee('tool_success', false)
            ->assertSee('tool_name', false)
            ->assertSee('page_path', false);

        // Step 5: Per-tool & category OG PNG images resolve cleanly
        $this->get('/convert/html-to-pdf')->assertStatus(200)
            ->assertSee('images/og/convert-html-to-pdf.png', false);
        $this->get('/blog/category/resumes')->assertStatus(200)
            ->assertSee('images/og/blog-category-resumes.png', false);

        // Step 6: Paginated blog self-canonical & unique title + real 404 + clean sitemap
        $this->get('/blog?page=2')->assertStatus(200)
            ->assertSee('Page 2', false)
            ->assertSee('<link rel="canonical" href="http://localhost/blog?page=2">', false);
        $this->get('/non-existent-seo-hygiene-check-404')->assertStatus(404);

        $pptGuide = $this->get('/blog/how-to-convert-pdf-to-powerpoint')
            ->assertStatus(200)
            ->assertSee('index,follow', false)
            ->assertSee('/samples/conversion-example-visual.pptx', false)
            ->assertSee('/samples/conversion-example-editable.pptx', false)
            ->assertSee('"@type":"FAQPage"', false)
            ->assertSee('/convert/powerpoint-to-pdf', false)
            ->assertSee('/blog/convert-pdf-to-editable-word-without-losing-formatting', false);
        $this->assertFalse($pptGuide->headers->has('X-Robots-Tag'));

        // Step 8: 3 ATS resume example posts are published (>= 1000 words) with sample text & FAQs
        foreach ([
            'ats-resume-example-fresher-pakistan',
            'ats-resume-example-accountant',
            'ats-resume-example-software-engineer',
        ] as $exampleSlug) {
            $ex = BlogPost::where('slug', $exampleSlug)->firstOrFail();
            $this->assertTrue($ex->is_published);
            $this->assertGreaterThanOrEqual(1000, str_word_count(strip_tags($ex->content)), "Example {$exampleSlug} length");
            $this->assertLessThanOrEqual(60, strlen((string) $ex->meta_title));
            $this->assertLessThanOrEqual(155, strlen((string) $ex->meta_description));
            $exampleRes = $this->get('/blog/' . $exampleSlug)
                ->assertStatus(200)
                ->assertSee('"@type":"FAQPage"', false)
                ->assertSee('/ats-resume-checker', false);
            $this->assertNull($exampleRes->headers->get('X-Robots-Tag'));
        }

        // Step 9: Weak posts rewritten answer-first with FAQPage schema
        foreach ([
            'proforma-invoice-vs-commercial-invoice-guide',
            'gross-pay-vs-net-pay-explained',
            'how-to-make-receipt-for-small-business-guide',
            'credit-note-format-when-to-issue-guide',
        ] as $rewrittenSlug) {
            $this->get('/blog/' . $rewrittenSlug)
                ->assertStatus(200)
                ->assertSee('"@type":"FAQPage"', false);
        }
    }

    public function test_search_growth_seeder_refreshes_target_content_and_activates_all_posts(): void
    {
        $this->seed(SearchGrowthBlogSeeder::class);
        $this->assertDatabaseCount('blog_posts', 4);

        $guide = BlogPost::where('slug', 'how-to-convert-pdf-to-powerpoint')->firstOrFail();
        $publishedAt = now()->subMonth()->startOfDay();
        $guide->update([
            'meta_title' => 'Old title',
            'published_at' => $publishedAt,
            'is_published' => false,
        ]);

        $unrelated = $guide->replicate();
        $unrelated->slug = 'convert-pdf-to-docx-without-losing-formatting-guide';
        $unrelated->published_at = null;
        $unrelated->save();

        $this->get('/convert/pdf-to-powerpoint')->assertOk()->assertDontSee('/blog/how-to-convert-pdf-to-powerpoint', false);
        $this->seed(SearchGrowthBlogSeeder::class);

        $this->assertDatabaseCount('blog_posts', 5);
        $this->assertSame(0, BlogPost::where('is_published', false)->count());
        $guide->refresh();
        $this->assertSame('How to Convert PDF to PowerPoint (PPTX) in Two Modes', $guide->meta_title);
        $this->assertTrue($guide->published_at->equalTo($publishedAt));
        $this->assertSame('Old title', $unrelated->refresh()->meta_title);
        $this->assertNotNull($unrelated->published_at);
        $this->get('/convert/pdf-to-powerpoint')->assertOk()->assertSee('/blog/how-to-convert-pdf-to-powerpoint', false);
    }

    public function test_published_sitemap_pages_render_without_cleanup_sweep_leftovers(): void
    {
        $this->seed(BlogPostSeeder::class);

        $this->assertSame(0, BlogPost::where('is_published', false)->count());

        $sitemapPath = public_path('sitemap.xml');
        $originalSitemap = file_exists($sitemapPath) ? file_get_contents($sitemapPath) : null;

        try {
            \Illuminate\Support\Facades\Artisan::call('seo:sitemap', [
                '--url' => 'https://formnexa.dcpakpattan.gov.pk',
            ]);

            $xml = simplexml_load_string((string) file_get_contents($sitemapPath));
            $this->assertNotFalse($xml, 'Generated sitemap.xml must be valid XML');

            $paths = [];
            foreach ($xml->url as $urlNode) {
                $path = parse_url((string) $urlNode->loc, PHP_URL_PATH) ?: '/';
                $paths[] = $path;
            }

            $this->assertNotEmpty($paths);
            $this->assertNotContains('/about', $paths);
            $this->assertNotContains('/how-we-handle-your-files', $paths);
            $this->assertContains('/blog/how-to-convert-pdf-to-powerpoint', $paths);
            $this->assertContains('/blog/how-to-convert-pdf-to-word-on-mobile', $paths);

            // Wait-exclude /content-todo.md from being served anywhere
            $this->get('/content-todo.md')->assertStatus(404);

            $exactForbidden = [
                'TODO',
                'FX-AUTHENTIC',
                'ATS-certified',
                '$(',
                '$$',
                '&amp;rarr;',
                '&amp;amp;',
                'Draft Preview',
                'DRAFT',
            ];

            foreach ($paths as $path) {
                $response = $this->get($path);
                $response->assertStatus(200);

                // Skip any route explicitly marked noindex
                $robotsHeader = strtolower((string) $response->headers->get('X-Robots-Tag', ''));
                if (str_contains($robotsHeader, 'noindex')) {
                    continue;
                }

                $visibleHtml = (string) preg_replace('#<(script|style)\b[^>]*>.*?</\1>#is', '', $response->getContent());

                foreach ($exactForbidden as $token) {
                    $this->assertFalse(
                        str_contains($visibleHtml, $token),
                        "Published page [{$path}] rendered forbidden text [{$token}]"
                    );
                }

                $this->assertFalse(
                    stripos($visibleHtml, 'lorem') !== false,
                    "Published page [{$path}] rendered forbidden text [lorem]"
                );
            }
        } finally {
            if ($originalSitemap !== null) {
                file_put_contents($sitemapPath, $originalSitemap);
            }
        }
    }
}
