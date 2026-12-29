@extends('layouts.app')

@section('content')
<section class="max-w-5xl mx-auto px-4 py-6"><h2 class="text-xl font-bold">Prepare a clear Pakistan job application</h2><p>Match your CV to the vacancy. Include contact details, relevant qualifications, employment dates and examples of your work. For a first job, use projects and internships to demonstrate skills. Check the employer's instructions before including a photo or identity details.</p><p>Use a readable layout and review the exported text. A template cannot guarantee shortlisting or an ATS score.</p><p><a class="underline" href="/signature-resizer">Resize your signature</a> or <a class="underline" href="/ppsc-photo-resizer">prepare your PPSC application photo</a> when the form requests them.</p></section>

@php
    $c = $template['preset_content'] ?? [];
    $p = $c['personal'] ?? [];
    $accent = $template['accent_color'] ?? '#184f3a';
    $tStyle = $template['style'] ?? 'ats_classic';
    $exps = array_slice($c['experience'] ?? [], 0, 2);
    $edus = array_slice($c['education'] ?? [], 0, 2);
    $skills = array_slice($c['skills'] ?? [], 0, 7);
    $langs = array_slice($c['languages'] ?? [], 0, 3);
    $projs = [];
    $init = 'ZT';
@endphp

<x-schema.tool
    name="Free Pakistani CV Template (Word and PDF, ATS-Friendly)"
    description="Download a free CV template made for Pakistani job applications. ATS-friendly, editable, in Word and PDF."
    category="BusinessApplication" />

<div class="min-h-screen bg-[#f8f8f3] pb-16 sm:pb-20">
    {{-- Header Banner --}}
    <section class="bg-white border-b border-border-subtle pt-7 sm:pt-10 pb-10 px-4 sm:px-6">
        <div class="max-w-[1180px] mx-auto space-y-5">
            <x-schema.breadcrumbs :items="[
                ['Home', url('/')],
                ['Resume Templates', route('resume.templates')],
                ['Pakistani CV Template', route('resume.templates.pakistan')],
            ]" />

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-7 space-y-4">
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#e8f7ed] border border-[#c8f3dc] text-[#184f3a] font-mono text-[11px] font-bold uppercase tracking-wider">
                        Pakistani Job Applications &bull; Word (.docx) &amp; Vector PDF
                    </span>

                    <h1 class="font-display text-3xl sm:text-5xl font-extrabold text-[#17211b] tracking-[-0.03em] leading-[1.08]">
                        Free Pakistani CV Template (Word &amp; PDF, ATS-Friendly)
                    </h1>

                    <p class="text-sm sm:text-base text-[#536058] leading-relaxed max-w-2xl">
                        Download an original, single-column Pakistani CV template built for corporate, banking, fintech, and software-house hiring across Karachi, Lahore, Islamabad, and remote employers. Clean ATS structure—without outdated CNIC numbers or personal bio-data clutter.
                    </p>

                    <div class="flex flex-wrap gap-3 pt-1">
                        <a href="{{ route('fpsc.photo') }}" class="inline-flex items-center px-5 py-3 rounded-xl bg-white border text-sm font-bold">Resize an FPSC application photo</a>
                        <a href="{{ route('resume.builder', ['template' => $template['slug']]) }}"
                           rel="nofollow"
                           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-[#184f3a] hover:bg-[#123e2d] text-white text-sm font-bold shadow-sm transition">
                            <span>Open in Resume Builder (Export PDF) &rarr;</span>
                        </a>
                        <a href="{{ route('resume.templates.pakistan.docx') }}"
                           rel="nofollow"
                           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-white border border-[#c6d1ca] hover:border-[#184f3a] text-[#17211b] text-sm font-bold transition">
                            <span>Download Editable Word (.docx)</span>
                        </a>
                    </div>

                    <div class="flex flex-wrap items-center gap-4 pt-1 text-xs text-[#536058] font-medium">
                        <span>&check; Free &amp; Watermark-Free</span>
                        <span>&check; 1-Page ATS Classic Structure</span>
                        <span>&check; Ready for Word, Google Docs &amp; PDF</span>
                    </div>
                </div>

                {{-- Original A4 Visual Preview Frame --}}
                <div class="lg:col-span-5">
                    <div class="max-w-[340px] mx-auto bg-slate-100 p-4 rounded-2xl border border-[#dfe4df] shadow-md">
                        <div class="aspect-[1/1.41] w-full rounded-lg overflow-hidden shadow-sm border border-slate-200 bg-white">
                            @include('resume._template_miniature', ['tpl' => $template])
                        </div>
                        <div class="mt-3 text-center text-[11px] font-semibold text-[#536058]">
                            1-Page Pakistani ATS Layout Preview &mdash; Edit Online or Download `.docx`
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="max-w-[1180px] mx-auto px-4 sm:px-6 pt-10 space-y-10">

        {{-- What a Modern Pakistani CV Includes --}}
        <section class="bg-white rounded-3xl border border-[#dfe4df] p-6 sm:p-10 shadow-sm space-y-6">
            <div>
                <span class="text-[11px] font-mono font-bold uppercase tracking-wider text-[#184f3a]">Local Hiring Standards</span>
                <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-[#17211b] mt-1">
                    What a Professional CV in Pakistan Should Include
                </h2>
                <p class="text-sm text-[#536058] mt-2 max-w-3xl leading-relaxed">
                    Whether you apply to Pakistani commercial banks, telecoms, FMCGs, software houses, or Gulf/European remote teams, recruiters prioritize concise 1-to-2 page ATS-readable CVs over legacy bio-data forms.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="rounded-2xl bg-[#f8f8f3] border border-[#dfe4df] p-5 space-y-2.5">
                    <h3 class="font-bold text-base text-[#17211b]">Include These Core Sections</h3>
                    <ul class="space-y-2 text-xs sm:text-sm text-[#46534b] list-disc pl-5 leading-relaxed">
                        <li><strong>Contact Header:</strong> Full name, city &amp; country (e.g., <em>Islamabad, Pakistan</em>), active mobile/WhatsApp number with <code>+92</code> code, clean email, and LinkedIn profile.</li>
                        <li><strong>Professional Summary:</strong> 2–3 focused lines matching the target role and years of experience.</li>
                        <li><strong>Work Experience (or Final Year Projects for Freshers):</strong> Reverse-chronological roles with bullet points showing measurable outcomes.</li>
                        <li><strong>Education:</strong> HEC-recognized degree (BS, BBA, MS), university name, graduation year, and CGPA if 3.0+.</li>
                        <li><strong>Skills &amp; Languages:</strong> Relevant tools and language proficiency (English, Urdu).</li>
                    </ul>
                </div>

                <div class="rounded-2xl bg-[#fbfbf7] border border-[#dfe4df] p-5 space-y-2.5">
                    <h3 class="font-bold text-base text-[#17211b]">What to Leave Off Modern Pakistani CVs</h3>
                    <ul class="space-y-2 text-xs sm:text-sm text-[#46534b] list-disc pl-5 leading-relaxed">
                        <li><strong>CNIC Number:</strong> Keep your 13-digit CNIC private until after a job offer during formal HR onboarding.</li>
                        <li><strong>Religion, Marital Status &amp; Father's Name:</strong> Omit personal bio-data unless an official government/public-sector form explicitly asks for it.</li>
                        <li><strong>Passport Photo (Optional):</strong> Skip photos for multinational, remote, and software engineering roles unless a local hospitality/aviation or domestic posting requests one.</li>
                        <li><strong>"References Available Upon Request":</strong> Employers already assume references can be provided during later stages.</li>
                    </ul>
                </div>
            </div>

            <div class="pt-2 flex flex-wrap gap-3">
                <a href="{{ route('blog.show', 'cv-format-for-jobs-in-pakistan-guide') }}"
                   class="text-xs sm:text-sm font-bold text-[#184f3a] hover:underline">
                    Read the full Pakistan CV Format Guide (2026) &rarr;
                </a>
                <span class="text-[#dfe4df]">|</span>
                <a href="{{ route('resume.checker') }}"
                   class="text-xs sm:text-sm font-bold text-[#184f3a] hover:underline">
                    Scan Your Existing CV in Free ATS Checker &rarr;
                </a>
            </div>
        </section>

        {{-- Text Sample Preview --}}
        <section class="bg-white rounded-3xl border border-[#dfe4df] p-6 sm:p-10 shadow-sm space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <span class="text-[11px] font-mono font-bold uppercase tracking-wider text-[#184f3a]">Original Template Text</span>
                    <h2 class="font-display text-2xl font-extrabold text-[#17211b] mt-1">Sample 1-Page Pakistani CV Structure</h2>
                </div>
                <a href="{{ route('resume.templates.pakistan.docx') }}"
                   class="px-4 py-2 rounded-xl bg-[#e8f7ed] border border-[#c8f3dc] text-[#184f3a] text-xs font-bold hover:bg-[#d4eedc] transition">
                    Download .docx Sample &rarr;
                </a>
            </div>

            <pre class="p-5 rounded-2xl bg-[#17211b] text-[#e2ece6] font-mono text-xs sm:text-[13px] overflow-x-auto leading-relaxed">ZAINAB TARIQ — Operations &amp; Business Analyst
Islamabad, Pakistan | +92 321 5550148 | zainab.tariq@example.pk | linkedin.com/in/zainabtariq

PROFESSIONAL SUMMARY
Detail-oriented Operations &amp; Business Analyst with 3+ years of experience improving billing reconciliation, merchant onboarding, and reporting workflows across Pakistani fintech and logistics teams.

WORK EXPERIENCE
Operations &amp; Business Analyst | PayBridge Fintech Pakistan | Islamabad | Jan 2024 – Present
• Reconciled daily PKR merchant settlements across 1,400+ SME accounts, reducing dispute turnaround from 48h to 6h.
• Built weekly KPI dashboards tracking onboarding conversion, SLA compliance, and payout accuracy.

EDUCATION
BS in Management Sciences | National University of Sciences &amp; Technology (NUST) | 2018 – 2022 | CGPA: 3.45 / 4.00

SKILLS &amp; LANGUAGES
Financial Reconciliation • SQL &amp; Excel Modeling • Process Automation • Power BI • English (Fluent), Urdu (Native)</pre>
        </section>

        {{-- FAQs with Schema --}}
        <div class="bg-white rounded-3xl border border-[#dfe4df] p-6 sm:p-10 shadow-sm">
            <x-faq :items="[
                [
                    'q' => 'What is the best CV format for jobs in Pakistan?',
                    'a' => 'A clean, reverse-chronological 1-to-2 page ATS CV with selectable text, standard headings (Summary, Work Experience, Education, Skills), +92 phone format, and city/country location works best across Pakistani software houses, banks, MNCs, and remote employers.',
                ],
                [
                    'q' => 'Should I put my CNIC or photo on a Pakistani CV?',
                    'a' => 'Never include your CNIC number on a CV for privacy reasons—share it only after receiving a formal offer. Photos are unnecessary for tech, corporate, and multinational roles unless specifically requested.',
                ],
                [
                    'q' => 'Can I download this Pakistani CV template in both Word (.docx) and PDF?',
                    'a' => 'Yes. Click Download Editable Word (.docx) for an instant Word file, or click Open in Resume Builder to customize every field live and export a clean vector PDF.',
                ],
                [
                    'q' => 'Is this Pakistani CV template ATS-friendly and free?',
                    'a' => 'Yes. It uses a single-column layout without overlapping graphics or skill bars, with zero watermarks and no sign-up required.',
                ],
            ]" heading="Pakistani CV Template — Frequently Asked Questions" eyebrow="FAQ" />
        </div>

        <x-related-tools :tools="[
            [
                'title' => 'CV Format in Pakistan Guide (2026)',
                'description' => 'Detailed rules on Pakistani CV sections, length, photos, freshers, and common mistakes.',
                'url' => route('blog.show', 'cv-format-for-jobs-in-pakistan-guide'),
                'badge' => 'Guide',
                'cta' => 'Read Guide',
            ],
            [
                'title' => 'Free ATS Resume Checker',
                'description' => 'Check whether your Pakistani CV parses cleanly and matches your target job description.',
                'url' => route('resume.checker'),
                'badge' => 'Free Scan',
                'cta' => 'Check ATS Score',
            ],
            [
                'title' => 'ATS Resume Builder',
                'description' => 'Customize the Pakistani CV template or browse ' . count(\App\Support\ResumeCatalog::templates()) . ' clean layouts and export PDF.',
                'url' => route('resume.builder', ['template' => $template['slug']]),
                'badge' => 'Free Studio',
                'cta' => 'Open Builder',
            ],
        ]" heading="More Career Tools for Pakistani Job Seekers" eyebrow="Next Steps" />

    </div>
</div>
@endsection
