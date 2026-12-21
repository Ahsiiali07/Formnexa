<?php

namespace App\Http\Controllers;

use App\Models\Resume;
use App\Services\ResumeParser;
use App\Services\ResumeService;
use App\Services\WebDocumentSave;
use App\Support\ResumeCatalog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ResumeController extends Controller
{
    /**
     * FlowCV-inspired Resume Templates Gallery & Landing Page.
     */
    public function templates(): View
    {
        $templates = ResumeCatalog::templates();
        $styles = ResumeCatalog::styles();
        $colors = ResumeCatalog::colors();
        $categories = ResumeCatalog::categories();

        return view('resume.templates', compact('templates', 'styles', 'colors', 'categories'));
    }

    /**
     * Dedicated Free Pakistani CV Template (Word & PDF, ATS-Friendly) Landing Page.
     */
    public function pakistanCv(): View
    {
        $template = ResumeCatalog::find('pakistan-ats-cv') ?? ResumeCatalog::templates()[0];

        return view('resume.pakistan-cv', compact('template'));
    }

    /**
     * Stream an editable 1-page Pakistani ATS CV template as Microsoft Word (.docx).
     */
    public function downloadPakistanCvDocx()
    {
        $template = ResumeCatalog::find('pakistan-ats-cv') ?? ResumeCatalog::templates()[0];
        $content = $template['preset_content'] ?? [];
        $personal = $content['personal'] ?? [];

        $phpWord = new \PhpOffice\PhpWord\PhpWord();
        $phpWord->setDefaultFontName('Calibri');
        $phpWord->setDefaultFontSize(10.5);

        $section = $phpWord->addSection([
            'marginTop' => 720,
            'marginBottom' => 720,
            'marginLeft' => 840,
            'marginRight' => 840,
        ]);

        $section->addText(
            strtoupper((string) ($personal['full_name'] ?? 'ZAINAB TARIQ')),
            ['bold' => true, 'size' => 16, 'color' => '17211B'],
            ['spaceAfter' => 40]
        );
        $section->addText(
            (string) ($personal['job_title'] ?? 'Operations & Business Analyst'),
            ['bold' => true, 'size' => 11, 'color' => '184F3A'],
            ['spaceAfter' => 60]
        );

        $contactParts = array_filter([
            $personal['location'] ?? null,
            $personal['phone'] ?? null,
            $personal['email'] ?? null,
            $personal['linkedin'] ?? null,
        ]);
        $section->addText(implode('  |  ', $contactParts), ['size' => 9.5, 'color' => '475569'], ['spaceAfter' => 160]);

        $addHeading = static function (string $title) use ($section): void {
            $section->addText(
                $title,
                ['bold' => true, 'size' => 11, 'color' => '184F3A'],
                ['spaceBefore' => 120, 'spaceAfter' => 60, 'borderBottomSize' => 6, 'borderBottomColor' => 'C8F3DC']
            );
        };

        if (!empty($content['summary'])) {
            $addHeading('PROFESSIONAL SUMMARY');
            $section->addText((string) $content['summary'], ['size' => 10, 'color' => '1E293B'], ['spaceAfter' => 120]);
        }

        if (!empty($content['experience'])) {
            $addHeading('WORK EXPERIENCE');
            foreach ($content['experience'] as $exp) {
                $header = trim(($exp['role'] ?? '') . ' — ' . ($exp['company'] ?? ''));
                $dates = trim(($exp['start_date'] ?? '') . ' – ' . ($exp['end_date'] ?? ''));
                $loc = trim((string) ($exp['location'] ?? ''));
                $meta = implode('  |  ', array_filter([$loc, $dates]));

                $section->addText($header, ['bold' => true, 'size' => 10.5, 'color' => '0F172A'], ['spaceBefore' => 60, 'spaceAfter' => 20]);
                if ($meta !== '') {
                    $section->addText($meta, ['italic' => true, 'size' => 9.5, 'color' => '64748B'], ['spaceAfter' => 40]);
                }

                $lines = preg_split('/\r?\n/', (string) ($exp['bullets_text'] ?? '')) ?: [];
                foreach ($lines as $line) {
                    $clean = ltrim(trim($line), "-•* \t");
                    if ($clean !== '') {
                        $section->addListItem($clean, 0, ['size' => 10, 'color' => '1E293B'], null, ['spaceAfter' => 30]);
                    }
                }
            }
        }

        if (!empty($content['education'])) {
            $addHeading('EDUCATION');
            foreach ($content['education'] as $edu) {
                $deg = trim(($edu['degree'] ?? '') . ' — ' . ($edu['school'] ?? ''));
                $dates = trim(($edu['start_date'] ?? '') . ' – ' . ($edu['end_date'] ?? ''));
                $details = trim((string) ($edu['details'] ?? ''));
                $section->addText($deg, ['bold' => true, 'size' => 10.5, 'color' => '0F172A'], ['spaceAfter' => 20]);
                $meta = implode('  |  ', array_filter([$edu['location'] ?? null, $dates, $details]));
                if ($meta !== '') {
                    $section->addText($meta, ['size' => 9.5, 'color' => '475569'], ['spaceAfter' => 80]);
                }
            }
        }

        if (!empty($content['skills'])) {
            $addHeading('SKILLS');
            $section->addText(implode('  •  ', $content['skills']), ['size' => 10, 'color' => '1E293B'], ['spaceAfter' => 100]);
        }

        if (!empty($content['languages'])) {
            $addHeading('LANGUAGES');
            $section->addText(implode('  •  ', $content['languages']), ['size' => 10, 'color' => '1E293B'], ['spaceAfter' => 60]);
        }

        $tmpFile = tempnam(sys_get_temp_dir(), 'fx_pkcv_') . '.docx';
        \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'Word2007')->save($tmpFile);
        $bytes = (string) file_get_contents($tmpFile);
        @unlink($tmpFile);

        return response($bytes, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'Content-Disposition' => 'attachment; filename="pakistani-cv-template-ats.docx"',
            'Cache-Control' => 'no-store, no-cache',
        ]);
    }

    /**
     * Dedicated ATS Resume Converter Landing & Tool Page.
     */
    public function atsConverter(): View
    {
        $styles = ResumeCatalog::styles();
        $templates = ResumeCatalog::templates();

        return view('resume.converter', compact('styles', 'templates'));
    }

    /**
     * Live Interactive Resume Builder Studio (No Login Required).
     */
    public function builder(Request $request): View|RedirectResponse
    {
        $loadedResume = null;
        if ($request->has('load')) {
            $candidate = Resume::where('uuid', $request->query('load'))->first();
            if ($candidate && ($candidate->user_id === null || $candidate->user_id === Auth::id())) {
                $loadedResume = $candidate;
            }
        }

        $loadedTemplate = null;
        if ($request->has('template')) {
            $templateSlug = trim((string) $request->query('template'));
            $loadedTemplate = $templateSlug !== '' ? ResumeCatalog::find($templateSlug) : null;
            if (!$loadedTemplate) {
                return redirect()->route('resume.builder', [], 301);
            }
        }

        $styles = ResumeCatalog::styles();
        $colors = ResumeCatalog::colors();
        $categories = ResumeCatalog::categories();
        $allTemplates = ResumeCatalog::templates();
        $defaultContent = ResumeCatalog::defaultContent();
        $blankContent = ResumeCatalog::blankContent();
        $openImport = $request->boolean('import');

        if (Auth::check()) {
            $recentResumes = Resume::where('user_id', Auth::id())
                ->orderBy('created_at', 'desc')
                ->take(10)
                ->get(['id', 'uuid', 'title', 'template_style', 'accent_color', 'content', 'created_at']);
        } else {
            $guestUuids = $request->session()->get('guest_resume_uuids', []);
            $recentResumes = !empty($guestUuids)
                ? Resume::whereIn('uuid', $guestUuids)
                    ->whereNull('user_id')
                    ->orderBy('created_at', 'desc')
                    ->take(10)
                    ->get(['id', 'uuid', 'title', 'template_style', 'accent_color', 'content', 'created_at'])
                : collect();
        }

        return view('resume.builder', compact(
            'loadedResume',
            'loadedTemplate',
            'recentResumes',
            'styles',
            'colors',
            'categories',
            'allTemplates',
            'defaultContent',
            'blankContent',
            'openImport'
        ));
    }

    /**
     * Import and parse an existing CV file (PDF, DOCX, TXT, JSON) or raw pasted CV text.
     */
    public function import(Request $request, ResumeParser $parser, ResumeService $resumeService): JsonResponse
    {
        $result = $resumeService->importFromRequest($request, $parser);
        return response()->json($result['payload'], $result['status']);
    }

    /**
     * Save or update a resume record in the database.
     */
    public function store(Request $request, ResumeService $resumeService): JsonResponse
    {
        $input = $resumeService->normalizeInput($request);
        $validated = Validator::make($input, $resumeService->validationRules())->validate();

        $resume = app(WebDocumentSave::class)->run($request, $validated,
            fn () => $resumeService->save($validated, Auth::id(), $request));

        // Track guest-created resume UUIDs for session & optional signup claiming
        if (!Auth::check() && $request->hasSession()) {
            $guestUuids = $request->session()->get('guest_resume_uuids', []);
            if (!in_array($resume->uuid, $guestUuids, true)) {
                $guestUuids[] = $resume->uuid;
                $request->session()->put('guest_resume_uuids', array_slice($guestUuids, -20));
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Resume saved successfully!',
            'uuid' => $resume->uuid,
            'view_url' => route('resume.show', $resume->uuid),
            'pdf_url' => route('resume.pdf', $resume->uuid),
        ]);
    }

    /**
     * Public Shareable Resume Web View.
     */
    public function show(string $uuid): View
    {
        $resume = Resume::where('uuid', $uuid)->firstOrFail();
        return view('resume.show', [
            'resume' => $resume,
            'seo' => [
                'title' => ($resume->title ?: 'Resume') . ' | Formnexa',
                'robots' => 'noindex,nofollow',
            ],
        ]);
    }

    /**
     * Export Crisp A4 Vector PDF Resume.
     */
    public function downloadPdf(string $uuid, Request $request, ResumeService $resumeService)
    {
        $resume = Resume::where('uuid', $uuid)->firstOrFail();
        $pdf = $resumeService->buildPdf($resume);

        $slug = Str::slug($resume->content['personal']['full_name'] ?? $resume->title ?? 'resume') ?: 'resume';
        $fileName = $slug . '-resume.pdf';

        if ($request->has('stream')) {
            return $pdf->stream($fileName);
        }

        return $pdf->download($fileName);
    }

    /**
     * Delete a saved resume from the authenticated user's history.
     */
    public function destroy(string $uuid): RedirectResponse
    {
        $resume = Resume::where('uuid', $uuid)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $title = $resume->title;
        $resume->delete();

        return back()->with('success', "Resume \"{$title}\" deleted from your history.");
    }
}
