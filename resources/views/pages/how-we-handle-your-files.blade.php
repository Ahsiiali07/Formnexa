@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#f8f8f3] py-10 sm:py-14 px-4 sm:px-6">
    <div class="max-w-4xl mx-auto space-y-6">

        <x-schema.breadcrumbs :items="[['Home', url('/')], ['How We Handle Your Files', route('trust.files')]]" />

        <div class="bg-white rounded-3xl border border-[#dfe4df] p-6 sm:p-10 shadow-sm space-y-7">
            <div class="space-y-3 border-b border-[#dfe4df] pb-6">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#e8f7ed] border border-[#c8f3dc] text-[#184f3a] font-mono text-[11px] font-bold uppercase tracking-wider">
                    File Handling &amp; Privacy
                </span>
                <h1 class="font-display text-3xl sm:text-4xl font-extrabold text-[#17211b] tracking-[-0.03em]">
                    How We Handle Your Files
                </h1>
                <p class="text-sm sm:text-base text-[#536058] leading-relaxed">
                    A clear, plain-language summary of how Formnexa processes uploaded files and document drafts in your browser and on our servers.
                </p>
            </div>

            <div class="space-y-6 text-sm text-[#46534b] leading-relaxed">
                <section class="space-y-2">
                    <h2 class="font-display text-xl font-extrabold text-[#17211b]">1. PDF &amp; Office File Converters</h2>
                    <ul class="list-disc pl-5 space-y-1.5">
                        <li><strong>Encrypted transfer:</strong> Files you upload (up to 10 MB&ndash;25 MB depending on the converter) are sent over HTTPS strictly to complete your requested conversion and returned directly for download without response caching.</li>
                        <li><strong>Browser page rendering when needed:</strong> When you convert PDF pages to JPG images or choose visual page-frame modes in Word, PowerPoint, or archival PDF/A tools, page images may be rendered in your browser before the output file is packaged.</li>
                        <li><strong>Automatic temporary file removal:</strong> Any temporary working files created on our server during conversion are deleted immediately once your converted download is ready. Uploaded converter source files are not saved to your account or stored in permanent cloud folders.</li>
                    </ul>
                </section>

                <section class="space-y-2">
                    <h2 class="font-display text-xl font-extrabold text-[#17211b]">2. Free ATS Resume Checker</h2>
                    <ul class="list-disc pl-5 space-y-1.5">
                        <li><strong>In-memory scanning:</strong> Uploaded resumes (up to 10 MB) or pasted CV text are analyzed in memory to generate your formatting score, section breakdown, and keyword suggestions.</li>
                        <li><strong>Optional editor handoff:</strong> Extracted text fields are kept temporarily in your active browser session only so clicking <em>Fix in Resume Builder</em> can pre-fill the template editor. Your original uploaded resume file is not saved permanently on our servers.</li>
                    </ul>
                </section>

                <section class="space-y-2">
                    <h2 class="font-display text-xl font-extrabold text-[#17211b]">3. Document Builders (Invoices, Resumes, Paystubs &amp; Letters)</h2>
                    <ul class="list-disc pl-5 space-y-1.5">
                        <li><strong>Local browser drafts:</strong> While you edit, your draft entries stay stored locally inside your own web browser so refreshing the page does not clear your work.</li>
                        <li><strong>Optional saved history:</strong> Invoices and resumes are saved to our database only when you explicitly save them or use an account to keep document history.</li>
                    </ul>
                </section>

                <section class="rounded-2xl bg-[#fbfbf7] border border-[#dfe4df] p-5 space-y-2">
                    <h2 class="font-display text-lg font-extrabold text-[#17211b]">Questions &amp; Legal Policies</h2>
                    <p>
                        You can also review our <a href="{{ route('privacy') }}" class="text-[#184f3a] font-semibold underline">Privacy Policy</a> and <a href="{{ route('terms') }}" class="text-[#184f3a] font-semibold underline">Terms of Service</a>, or reach out via our <a href="{{ route('contact') }}" class="text-[#184f3a] font-semibold underline">Contact page</a> with any privacy questions.
                    </p>
                </section>
            </div>
        </div>
    </div>
</div>
@endsection
