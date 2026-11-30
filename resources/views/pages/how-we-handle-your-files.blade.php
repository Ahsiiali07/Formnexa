@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#f8f8f3] py-10 sm:py-14 px-4 sm:px-6">
    <div class="max-w-4xl mx-auto space-y-6">

        <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-900 font-medium">
            <strong>Draft Preview (`noindex`):</strong> Technical descriptions below match verified Formnexa controller &amp; converter code. Confirm items marked <code class="font-mono font-bold">TODO:</code> before publishing.
        </div>

        <x-schema.breadcrumbs :items="[['Home', url('/')], ['How We Handle Your Files', route('trust.files')]]" />

        <div class="bg-white rounded-3xl border border-[#dfe4df] p-6 sm:p-10 shadow-sm space-y-7">
            <div class="space-y-3 border-b border-[#dfe4df] pb-6">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#e8f7ed] border border-[#c8f3dc] text-[#184f3a] font-mono text-[11px] font-bold uppercase tracking-wider">
                    Draft Technical Privacy Summary
                </span>
                <h1 class="font-display text-3xl sm:text-4xl font-extrabold text-[#17211b] tracking-[-0.03em]">
                    How We Handle Your Files
                </h1>
                <p class="text-sm sm:text-base text-[#536058] leading-relaxed">
                    A transparent breakdown of what happens inside your browser and on our Laravel server when you upload a file or generate a document on Formnexa.
                </p>
            </div>

            <div class="space-y-6 text-sm text-[#46534b] leading-relaxed">
                <section class="space-y-2">
                    <h2 class="font-display text-xl font-extrabold text-[#17211b]">1. PDF &amp; Office File Converters (`/convert/*`)</h2>
                    <ul class="list-disc pl-5 space-y-1.5">
                        <li><strong>How conversions run:</strong> Files uploaded to <code class="font-mono text-xs">/api/convert/{tool}</code> (size limits `10 MB–25 MB` depending on tool) are transmitted over HTTPS to our Laravel server (`ConverterController` &amp; `DocumentConverter`) and returned directly in the download response (`Cache-Control: no-store, no-cache`).</li>
                        <li><strong>Browser-assisted visual frames:</strong> For `PDF to JPG` and visual layout modes on `PDF to Word`, `PDF to PowerPoint`, and `PDF to PDF/A`, PDF.js can render page frames in your browser before packaging them on the server.</li>
                        <li><strong>Immediate temporary cleanup:</strong> Intermediate working files created during server conversion in the system temp directory (`sys_get_temp_dir()`) are deleted via <code class="font-mono text-xs">@unlink()</code> inside `finally` cleanup blocks before returning the response. Uploaded converter source files are not stored in our database or persistent `storage/` disk.</li>
                    </ul>
                </section>

                <section class="space-y-2">
                    <h2 class="font-display text-xl font-extrabold text-[#17211b]">2. Free ATS Resume Checker (`/ats-resume-checker`)</h2>
                    <ul class="list-disc pl-5 space-y-1.5">
                        <li><strong>Server parsing:</strong> Uploaded `.pdf`, `.docx`, `.txt`, `.md`, or `.json` files (up to `10 MB`) or pasted text are parsed in memory to compute the ATS score and keyword feedback.</li>
                        <li><strong>Session handoff only:</strong> Extracted structured resume fields (`parsed_resume`) are placed in your active browser PHP session (`pending_builder_import`) so clicking <em>Open in Resume Builder</em> pre-fills the editor cleanly—original uploaded binary files are not saved to database tables or persistent storage folders.</li>
                    </ul>
                </section>

                <section class="space-y-2">
                    <h2 class="font-display text-xl font-extrabold text-[#17211b]">3. Document Builders (Invoices, Resumes, Paystubs, Letters)</h2>
                    <ul class="list-disc pl-5 space-y-1.5">
                        <li><strong>Local browser drafts:</strong> Editing studios automatically cache work-in-progress drafts inside browser <code class="font-mono text-xs">localStorage</code> on your own device.</li>
                        <li><strong>Database records:</strong> Saved invoice and resume records are written to our database only when you generate/save or sync them to an optional account.</li>
                    </ul>
                </section>

                <section class="rounded-2xl bg-[#fbfbf7] border border-[#dfe4df] p-5 space-y-2">
                    <h2 class="font-display text-lg font-extrabold text-[#17211b]">Items to Confirm (`TODO:` Before Publishing)</h2>
                    <ul class="list-disc pl-5 space-y-1.5">
                        <li><code>TODO:</code> Confirm web server / reverse-proxy HTTP access log retention period (days kept on hosting environment).</li>
                        <li><code>TODO:</code> Confirm official privacy/support contact email address and link from footer alongside <a href="{{ route('privacy') }}" class="text-[#184f3a] font-semibold underline">Privacy Policy</a> and <a href="{{ route('terms') }}" class="text-[#184f3a] font-semibold underline">Terms of Service</a>.</li>
                    </ul>
                </section>
            </div>
        </div>
    </div>
</div>
@endsection
