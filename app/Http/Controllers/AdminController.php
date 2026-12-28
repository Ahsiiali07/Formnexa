<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\ContactMessage;
use App\Models\Invoice;
use App\Models\Resume;
use App\Models\User;
use App\Services\IndexNowService;
use App\Support\ConverterCatalog;
use App\Support\ResumeCatalog;
use App\Support\TemplateCatalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    private function analyticsPeriod(Request $request): int
    {
        $validated = $request->validate(['days' => ['sometimes', 'integer', Rule::in([7, 14, 28])]]);

        return (int) ($validated['days'] ?? 7);
    }

    public function exportAnalytics(Request $request): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $period = $this->analyticsPeriod($request);
        $report = app(\App\Services\AdminAnalytics::class)->report(collect(), collect(), $period);
        $start = array_key_first($report['days']);
        $end = array_key_last($report['days']);

        return response()->streamDownload(function () use ($report, $start, $end) {
            $output = fopen('php://output', 'w');
            $write = static fn (array $row) => fputcsv($output, $row, ',', '"', '');
            $write(['Formnexa usage statistics', $start, $end, 'Asia/Karachi', 'Includes today so far']);
            $write(['Period totals', 'Visitor sessions', 'Page views', 'PDF downloads', 'Invoices & docs', 'Resumes']);
            $totals = $report['week'];
            $write(['Total', $totals['sessions'] ?? 0, $totals['views'] ?? 0, $totals['downloads'] ?? 0, $totals['invoices'], $totals['resumes']]);
            $write(['Sessions are deduplicated across the selected period; daily sessions may not sum to the total.']);
            $write([]);
            $write(['Date (Pakistan time)', 'Traffic tracked', 'Visitor sessions', 'Page views', 'PDF downloads', 'Invoices & docs', 'Resumes']);
            foreach ($report['days'] as $date => $day) {
                $write([$date, $day['tracked'] ? 'Yes' : 'No',
                    $day['tracked'] ? $day['sessions'] : '', $day['tracked'] ? $day['views'] : '',
                    $day['tracked'] ? $day['downloads'] : '', $day['invoices'], $day['resumes']]);
            }
            $write([]);
            $write(['Document type', 'PDF downloads']);
            foreach (['invoice.pdf' => 'Invoices & docs', 'resume.pdf' => 'Resumes', 'paystub.pdf' => 'Paystubs & salary slips', 'letter.resignation.pdf' => 'Resignation letters'] as $route => $label) {
                $write([$label, $report['pdfs'][$route] ?? 0]);
            }
            $write(['Traffic quality since tracking update', 'Events', 'Sessions']);
            foreach ($report['quality'] as $event => $row) {
                $write([$event, $row->total, $row->sessions]);
            }
            $write([]);
            fclose($output);
        }, "formnexa-stats-{$start}-to-{$end}.csv", ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Unified Admin Dashboard showing Blogs (Add/Edit/Active/Inactive/Delete)
     * plus all Website Modules data (Invoices, Business Docs, Resumes, Users, Tools & SEO).
     */
    public function dashboard(Request $request): View
    {
        $period = $this->analyticsPeriod($request);
        $activeTab = (string) $request->query('tab', 'overview');
        $blogStatus = (string) $request->query('blog_status', 'all');
        $blogSearch = trim((string) $request->query('blog_q', ''));
        $invoiceSearch = trim((string) $request->query('inv_q', ''));
        $contactSearch = trim((string) $request->query('contact_q', ''));
        $contactStatus = (string) $request->query('contact_status', 'all');

        // KPI Metrics across every website module
        $stats = [
            'users_total' => User::count(),
            'users_admin' => User::where('is_admin', true)->count(),
            'blogs_total' => BlogPost::count(),
            'blogs_active' => BlogPost::where('is_published', true)->count(),
            'blogs_inactive' => BlogPost::where('is_published', false)->count(),
            'contacts_total' => ContactMessage::count(),
            'contacts_unread' => ContactMessage::where('is_read', false)->count(),
            'invoices_total' => Invoice::count(),
            'invoices_paid' => Invoice::where('status', 'paid')->count(),
            'invoices_pending' => Invoice::where('status', '!=', 'paid')->count(),
            'resumes_total' => Resume::count(),
            'generators_count' => count(InvoiceController::$generators),
            'converters_count' => count(ConverterCatalog::all()),
            'invoice_templates_count' => count(TemplateCatalog::templates()),
            'resume_templates_count' => count(ResumeCatalog::templates()),
        ];

        // Blogs filtered query
        $blogsQuery = BlogPost::with('author:id,name')->orderByDesc('updated_at');
        if ($blogStatus === 'active') {
            $blogsQuery->where('is_published', true);
        } elseif ($blogStatus === 'inactive') {
            $blogsQuery->where('is_published', false);
        }
        if ($blogSearch !== '') {
            $blogsQuery->where(function ($q) use ($blogSearch) {
                $q->where('title', 'like', '%' . $blogSearch . '%')
                    ->orWhere('slug', 'like', '%' . $blogSearch . '%')
                    ->orWhere('focus_keyword', 'like', '%' . $blogSearch . '%');
            });
        }
        $blogs = $blogsQuery->take(50)->get();

        // Invoices & Business Docs data
        $invoicesQuery = Invoice::with('user:id,name,email')->orderByDesc('created_at');
        if ($invoiceSearch !== '') {
            $invoicesQuery->where(function ($q) use ($invoiceSearch) {
                $q->where('invoice_number', 'like', '%' . $invoiceSearch . '%')
                    ->orWhere('invoice_title', 'like', '%' . $invoiceSearch . '%')
                    ->orWhere('from_name', 'like', '%' . $invoiceSearch . '%')
                    ->orWhere('to_name', 'like', '%' . $invoiceSearch . '%');
            });
        }
        $invoices = $invoicesQuery->take(40)->get();

        $docTypeBreakdown = Invoice::selectRaw('invoice_title, COUNT(*) as total')
            ->groupBy('invoice_title')
            ->orderByDesc('total')
            ->take(8)
            ->get();

        // Resumes data
        $resumes = Resume::with('user:id,name,email')
            ->orderByDesc('created_at')
            ->take(40)
            ->get();

        $resumeStyleBreakdown = Resume::selectRaw('template_style, COUNT(*) as total')
            ->groupBy('template_style')
            ->orderByDesc('total')
            ->take(6)
            ->get();

        // Users data
        $users = User::withCount(['invoices', 'resumes', 'blogPosts'])
            ->orderByDesc('created_at')
            ->take(50)
            ->get();

        // Contact Messages data
        $contactsQuery = ContactMessage::orderByDesc('created_at');
        if ($contactStatus === 'unread') {
            $contactsQuery->where('is_read', false);
        } elseif ($contactStatus === 'read') {
            $contactsQuery->where('is_read', true);
        }
        if ($contactSearch !== '') {
            $contactsQuery->where(function ($q) use ($contactSearch) {
                $q->where('name', 'like', '%' . $contactSearch . '%')
                    ->orWhere('email', 'like', '%' . $contactSearch . '%')
                    ->orWhere('subject', 'like', '%' . $contactSearch . '%')
                    ->orWhere('message', 'like', '%' . $contactSearch . '%');
            });
        }
        $contacts = $contactsQuery->take(50)->get();

        // Sitemap inspection
        $sitemapPath = public_path('sitemap.xml');
        $sitemapMeta = [
            'exists' => file_exists($sitemapPath),
            'updated_at' => file_exists($sitemapPath) ? date('M j, Y H:i', filemtime($sitemapPath)) : null,
            'urls_count' => file_exists($sitemapPath)
                ? substr_count((string) file_get_contents($sitemapPath), '<url>')
                : 0,
        ];

        $indexNow = app(IndexNowService::class);

        return view('admin.dashboard', [
            'analytics' => app(\App\Services\AdminAnalytics::class)->report($invoices, $resumes, $period),
            'activeTab' => $activeTab,
            'blogStatus' => $blogStatus,
            'blogSearch' => $blogSearch,
            'invoiceSearch' => $invoiceSearch,
            'contactSearch' => $contactSearch,
            'contactStatus' => $contactStatus,
            'stats' => $stats,
            'blogs' => $blogs,
            'blogCategories' => BlogPost::categories(),
            'contacts' => $contacts,
            'invoices' => $invoices,
            'docTypeBreakdown' => $docTypeBreakdown,
            'resumes' => $resumes,
            'resumeStyleBreakdown' => $resumeStyleBreakdown,
            'resumeStyles' => ResumeCatalog::styles(),
            'users' => $users,
            'generators' => InvoiceController::$generators,
            'converterTools' => ConverterCatalog::all(),
            'sitemapMeta' => $sitemapMeta,
            'indexNowMeta' => [
                'configured' => $indexNow->isConfigured(),
                'key' => $indexNow->key(),
                'key_url' => $indexNow->keyLocation(),
            ],
            'seo' => ['robots' => 'noindex,nofollow', 'title' => 'Admin Dashboard | Formnexa'],
        ]);
    }

    /**
     * Show Create Blog Form inside Admin.
     */
    public function createBlog(): View
    {
        return view('blog.form', [
            'post' => new BlogPost([
                'category' => 'invoicing',
                'is_published' => true,
                'reading_time_minutes' => 4,
            ]),
            'categories' => BlogPost::categories(),
            'toolOptions' => $this->toolOptions(),
            'isEdit' => false,
            'formAction' => route('admin.blogs.store'),
            'backUrl' => route('admin.dashboard', ['tab' => 'blogs'], false),
            'backLabel' => 'Back to Admin Blogs',
            'seo' => ['robots' => 'noindex,nofollow', 'title' => 'New Blog Article — Admin | Formnexa'],
        ]);
    }

    /**
     * Store New Blog Article from Admin.
     */
    public function storeBlog(Request $request): RedirectResponse
    {
        $data = $this->validatedBlogPayload($request);
        $data['user_id'] = Auth::id();

        $post = BlogPost::create($data);
        $this->refreshSitemapSafely($request);
        $this->pingBlogIndexNowIfPublished($post, $request);

        return redirect(route('admin.dashboard', ['tab' => 'blogs'], false))
            ->with('success', 'Blog "' . $post->title . '" created (' . ($post->is_published ? 'Active' : 'Inactive') . ') and sitemap refreshed.');
    }

    /**
     * Show Edit Blog Form inside Admin.
     */
    public function editBlog(BlogPost $post): View
    {
        return view('blog.form', [
            'post' => $post,
            'categories' => BlogPost::categories(),
            'toolOptions' => $this->toolOptions(),
            'isEdit' => true,
            'formAction' => route('admin.blogs.update', $post),
            'backUrl' => route('admin.dashboard', ['tab' => 'blogs'], false),
            'backLabel' => 'Back to Admin Blogs',
            'seo' => ['robots' => 'noindex,nofollow', 'title' => 'Edit Blog — Admin | Formnexa'],
        ]);
    }

    /**
     * Update Blog Article from Admin.
     */
    public function updateBlog(Request $request, BlogPost $post): RedirectResponse
    {
        $data = $this->validatedBlogPayload($request, $post);
        $post->update($data);
        $this->refreshSitemapSafely($request);
        $this->pingBlogIndexNowIfPublished($post, $request);

        return redirect(route('admin.dashboard', ['tab' => 'blogs'], false))
            ->with('success', 'Blog "' . $post->title . '" updated and sitemap refreshed.');
    }

    /**
     * Quick Active / Inactive Toggle for Blog Post.
     */
    public function toggleBlogStatus(Request $request, BlogPost $post): RedirectResponse
    {
        $nextState = !$post->is_published;
        $post->update([
            'is_published' => $nextState,
            'published_at' => $nextState ? ($post->published_at ?? now()) : $post->published_at,
        ]);
        $this->refreshSitemapSafely($request);
        $this->pingBlogIndexNowIfPublished($post, $request);

        $label = $nextState ? 'Active (Published)' : 'Inactive (Hidden from public)';

        return redirect(route('admin.dashboard', ['tab' => 'blogs'], false))
            ->with('success', 'Blog "' . $post->title . '" marked ' . $label . '.');
    }

    /**
     * Delete Blog Post from Admin.
     */
    public function destroyBlog(BlogPost $post): RedirectResponse
    {
        $title = $post->title;
        $post->delete();
        $this->refreshSitemapSafely();

        return redirect(route('admin.dashboard', ['tab' => 'blogs'], false))
            ->with('success', 'Blog "' . $title . '" deleted and removed from sitemap.');
    }

    /**
     * Toggle Invoice / Document Status (Paid <-> Draft).
     */
    public function toggleInvoiceStatus(Invoice $invoice): RedirectResponse
    {
        $next = $invoice->status === 'paid' ? 'draft' : 'paid';
        $invoice->update([
            'status' => $next,
            'balance_due' => $next === 'paid' ? 0 : $invoice->total,
        ]);

        return redirect(route('admin.dashboard', ['tab' => 'invoices'], false))
            ->with('success', 'Document #' . $invoice->invoice_number . ' updated to ' . strtoupper($next) . '.');
    }

    /**
     * Delete Invoice / Document from Admin.
     */
    public function destroyInvoice(Invoice $invoice): RedirectResponse
    {
        $num = $invoice->invoice_number;
        $invoice->delete();

        return redirect(route('admin.dashboard', ['tab' => 'invoices'], false))
            ->with('success', 'Document #' . $num . ' deleted.');
    }

    /**
     * Delete Resume from Admin.
     */
    public function destroyResume(Resume $resume): RedirectResponse
    {
        $title = $resume->title;
        $resume->delete();

        return redirect(route('admin.dashboard', ['tab' => 'resumes'], false))
            ->with('success', 'Resume "' . $title . '" deleted.');
    }

    /**
     * Toggle Admin Role for a User (guards against self-demotion).
     */
    public function toggleUserAdmin(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return redirect(route('admin.dashboard', ['tab' => 'users'], false))
                ->with('error', 'You cannot remove your own administrator permission while signed in.');
        }

        $user->is_admin = !$user->is_admin;
        $user->save();

        return redirect(route('admin.dashboard', ['tab' => 'users'], false))
            ->with('success', $user->name . ' admin access ' . ($user->is_admin ? 'enabled.' : 'revoked.'));
    }

    /**
     * Manually rebuild public/sitemap.xml from Admin SEO panel.
     */
    public function regenerateSitemap(Request $request): RedirectResponse
    {
        $domain = $this->resolveTargetDomain($request);
        Artisan::call('seo:sitemap', ['--url' => $domain]);

        return redirect(route('admin.dashboard', ['tab' => 'seo'], false))
            ->with('success', trim(Artisan::output()) ?: 'Sitemap regenerated successfully.');
    }

    /**
     * Submit all canonical sitemap URLs to Bing / IndexNow from Admin SEO panel.
     */
    public function submitIndexNow(Request $request, IndexNowService $indexNow): RedirectResponse
    {
        $domain = $this->resolveTargetDomain($request);
        $urls = $indexNow->collectSitemapUrls($domain);
        $result = $indexNow->submitUrls($urls, $domain);

        return redirect(route('admin.dashboard', ['tab' => 'seo'], false))
            ->with($result['success'] ? 'success' : 'error', $result['message']);
    }

    /**
     * Toggle read/unread status for a contact inquiry.
     */
    public function toggleContactRead(ContactMessage $contact): RedirectResponse
    {
        $contact->is_read = !$contact->is_read;
        $contact->save();

        return redirect(route('admin.dashboard', ['tab' => 'contacts'], false))
            ->with('success', 'Message marked as ' . ($contact->is_read ? 'Read' : 'Unread') . '.');
    }

    /**
     * Delete contact inquiry from Admin.
     */
    public function destroyContact(ContactMessage $contact): RedirectResponse
    {
        $contact->delete();

        return redirect(route('admin.dashboard', ['tab' => 'contacts'], false))
            ->with('success', 'Contact inquiry deleted successfully.');
    }

    protected function validatedBlogPayload(Request $request, ?BlogPost $existing = null): array
    {
        $categories = BlogPost::categories();

        $rawSlug = trim((string) $request->input('slug', ''));
        $slugCandidate = Str::slug($rawSlug !== '' ? $rawSlug : (string) $request->input('title', ''));
        if ($slugCandidate === '') {
            $slugCandidate = 'article-' . Str::lower(Str::random(6));
        }
        $request->merge(['slug' => $slugCandidate]);

        $validated = $request->validate([
            'title' => ['required', 'string', 'min:6', 'max:200'],
            'slug' => ['required', 'string', 'max:200', Rule::unique('blog_posts', 'slug')->ignore($existing?->id)],
            'category' => ['required', 'string', Rule::in(array_keys($categories))],
            'excerpt' => ['required', 'string', 'min:20', 'max:450'],
            'content' => ['required', 'string', 'min:50'],
            'featured_tool_route' => ['nullable', 'string', 'max:100'],
            'featured_tool_label' => ['nullable', 'string', 'max:100'],
            'meta_title' => ['nullable', 'string', 'max:160'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'focus_keyword' => ['nullable', 'string', 'max:120'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $isPublished = $request->boolean('is_published', false);
        $wordCount = str_word_count(strip_tags($validated['content']));

        return [
            'title' => $validated['title'],
            'slug' => $validated['slug'],
            'category' => $validated['category'],
            'category_label' => $categories[$validated['category']] ?? 'Guides',
            'excerpt' => $validated['excerpt'],
            'content' => $validated['content'],
            'featured_tool_route' => ($validated['featured_tool_route'] ?? null) ?: null,
            'featured_tool_label' => ($validated['featured_tool_label'] ?? null) ?: null,
            'meta_title' => ($validated['meta_title'] ?? null) ?: null,
            'meta_description' => ($validated['meta_description'] ?? null) ?: null,
            'focus_keyword' => ($validated['focus_keyword'] ?? null) ?: null,
            'reading_time_minutes' => max(1, (int) ceil($wordCount / 200)),
            'is_published' => $isPublished,
            'published_at' => $isPublished ? ($existing?->published_at ?? now()) : $existing?->published_at,
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function toolOptions(): array
    {
        $options = [
            'invoice.studio' => 'Invoice Generator (/invoice-generator)',
            'resume.builder' => 'ATS Resume Builder (/resume-builder)',
            'resume.templates' => 'Resume Templates (/resume-templates)',
            'templates.index' => 'Invoice Templates (/templates)',
            'convert.hub' => 'PDF Converter Hub (/convert)',
        ];

        foreach (InvoiceController::$generators as $slug => $meta) {
            if ($slug === 'invoice-generator') {
                continue;
            }
            $options['invoice.generator:' . $slug] = $meta['name'] . ' (/' . $slug . ')';
        }

        foreach (ConverterCatalog::all() as $tool) {
            $options['convert.tool:' . $tool['slug']] = $tool['name'] . ' (/convert/' . $tool['slug'] . ')';
        }

        return $options;
    }

    protected function refreshSitemapSafely(?Request $request = null): void
    {
        try {
            $domain = $this->resolveTargetDomain($request);
            Artisan::call('seo:sitemap', ['--url' => $domain]);
        } catch (\Throwable) {
            // Non-blocking
        }
    }

    protected function pingBlogIndexNowIfPublished(BlogPost $post, ?Request $request = null): void
    {
        if (!$post->is_published) {
            return;
        }

        $domain = $this->resolveTargetDomain($request);
        app(IndexNowService::class)->autoPingUrls([
            $domain . '/blog/' . ltrim($post->slug, '/'),
            $domain . '/blog',
            $domain . '/',
        ], $domain);
    }

    /**
     * Resolve the canonical live domain for sitemap generation.
     * Prevents localhost from being written into public/sitemap.xml in production.
     */
    protected function resolveTargetDomain(?Request $request = null): string
    {
        // 1. Explicit domain passed by browser/form
        if ($request && $request->filled('sitemap_url')) {
            $input = trim((string) $request->input('sitemap_url'));
            if (filter_var($input, FILTER_VALIDATE_URL) && !str_contains($input, 'localhost') && !str_contains($input, '127.0.0.1')) {
                return rtrim($input, '/');
            }
        }

        // 2. Check X-Forwarded-Host from reverse proxy (Cloudflare, Nginx, Apache)
        if ($request) {
            $forwardedHost = $request->header('x-forwarded-host');
            if ($forwardedHost && !str_contains($forwardedHost, 'localhost') && !str_contains($forwardedHost, '127.0.0.1')) {
                $host = explode(',', $forwardedHost)[0];
                $proto = $request->header('x-forwarded-proto') ?: 'https';
                return rtrim($proto . '://' . trim($host), '/');
            }

            // 3. Check regular Host header if not localhost
            $host = $request->header('host');
            if ($host && !str_contains($host, 'localhost') && !str_contains($host, '127.0.0.1')) {
                $proto = $request->isSecure() ? 'https' : 'https';
                return rtrim($proto . '://' . $host, '/');
            }
        }

        // 4. Check config('app.url') if real domain
        $configUrl = rtrim((string) config('app.url'), '/');
        if ($configUrl !== '' && !str_contains($configUrl, 'localhost') && !str_contains($configUrl, '127.0.0.1')) {
            return $configUrl;
        }

        // 5. Strict canonical production domain
        return 'https://formnexa.dcpakpattan.gov.pk';
    }
}
