@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#f8f8f3] py-10 sm:py-14 px-4 sm:px-6">
    <div class="max-w-4xl mx-auto space-y-6">

        <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-900 font-medium">
            <strong>Draft Preview (`noindex`):</strong> Confirm operator details, team information, and official contact details marked <code class="font-mono font-bold">TODO:</code> before removing <code class="font-mono">noindex</code> and adding to the public footer/sitemap.
        </div>

        <x-schema.breadcrumbs :items="[['Home', url('/')], ['About Formnexa', route('about')]]" />

        <div class="bg-white rounded-3xl border border-[#dfe4df] p-6 sm:p-10 shadow-sm space-y-6">
            <div class="space-y-3 border-b border-[#dfe4df] pb-6">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#e8f7ed] border border-[#c8f3dc] text-[#184f3a] font-mono text-[11px] font-bold uppercase tracking-wider">
                    Draft Trust Page
                </span>
                <h1 class="font-display text-3xl sm:text-4xl font-extrabold text-[#17211b] tracking-[-0.03em]">
                    About Formnexa
                </h1>
                <p class="text-sm sm:text-base text-[#536058] leading-relaxed">
                    Formnexa builds fast, free, watermark-free web tools for everyday paperwork—commercial invoices, ATS-ready resumes, resignation letters, paystubs, and PDF file conversions—without forcing sign-up walls.
                </p>
            </div>

            <div class="space-y-4 text-sm text-[#46534b] leading-relaxed">
                <h2 class="font-display text-xl font-extrabold text-[#17211b]">What Tools Formnexa Provides</h2>
                <ul class="list-disc pl-5 space-y-2">
                    <li><strong>{{ count(\App\Http\Controllers\InvoiceController::$generators) }} Business Document Generators:</strong> Invoices, receipts, quotes, estimates, credit notes, purchase orders, sales orders, proforma invoices, timesheets, work orders, account statements, and packing slips.</li>
                    <li><strong>ATS Resume Suite:</strong> Live resume builder across {{ count(\App\Support\ResumeCatalog::templates()) }} layouts, existing-CV importer, and diagnostic <a href="{{ route('resume.checker') }}" class="text-[#184f3a] font-semibold underline">ATS Resume Checker</a>.</li>
                    <li><strong>Career &amp; Payroll Makers:</strong> Free Resignation Letter Maker and Paystub / Salary Slip Generator.</li>
                    <li><strong>{{ count(\App\Support\ConverterCatalog::all()) }} PDF File Converters:</strong> Bidirectional conversions including PDF to Word, Word (DOCX) to PDF, PDF to PowerPoint, Excel to PDF, JPG to PDF, HTML to PDF, PDF to Excel, and PDF to PDF/A.</li>
                </ul>
            </div>

            <div class="rounded-2xl bg-[#fbfbf7] border border-[#dfe4df] p-5 space-y-2.5 text-sm text-[#46534b]">
                <h2 class="font-display text-lg font-extrabold text-[#17211b]">Who Operates Formnexa (`TODO:` Confirm Before Publishing)</h2>
                <p><strong>Operator / Organization:</strong> <code>TODO: Confirm legal operator name and relationship to domain</code></p>
                <p><strong>Editorial &amp; Engineering Contact:</strong> <code>TODO: Confirm lead maintainer bio &amp; official support email</code></p>
                <p><strong>Location / Jurisdiction:</strong> <code>TODO: Confirm city and country</code></p>
                <p class="pt-1">Questions or feedback? Reach us anytime via the <a href="{{ route('contact') }}" class="text-[#184f3a] font-bold hover:underline">Contact page &rarr;</a>.</p>
            </div>
        </div>
    </div>
</div>
@endsection
