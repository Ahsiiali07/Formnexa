@extends('layouts.app')

@section('content')
<div class="bg-[#f8f8f3] min-h-screen text-[#17211b]">

    {{-- Breadcrumbs & Schema --}}
    <div class="max-w-[1180px] mx-auto px-4 sm:px-6 pt-6 sm:pt-8">
        <x-schema.breadcrumbs :items="[
            ['Home', url('/')],
            ['Resume Builder', route('resume.builder')],
            ['Convert CV to ATS Format', route('resume.ats_converter')],
        ]" />
        <x-schema.tool
            name="ATS Resume Converter"
            description="Upload your PDF or Word CV and rebuild it in a clean, ATS-friendly layout. Edit online and download a free PDF. No watermark."
            category="BusinessApplication" />
    </div>

    {{-- Hero & Converter Tool Area --}}
    <section class="max-w-[1180px] mx-auto px-4 sm:px-6 pt-6 sm:pt-8 pb-14 grid lg:grid-cols-2 items-center gap-8 lg:gap-12">
        <div class="space-y-5">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#e8f7ed] border border-[#c8f3dc] text-[#184f3a] font-mono text-[11px] font-bold uppercase tracking-wider">
                ATS resume converter
            </span>
            <h1 class="font-display text-3xl sm:text-5xl font-extrabold text-[#17211b] tracking-[-0.04em] leading-[1.08]">
                {{ request()->is('convert/pdf-to-ats') ? 'PDF to ATS Converter' : 'Convert Your CV to ATS Format for Free' }}
            </h1>
            <p class="text-sm sm:text-base text-[#536058] leading-relaxed max-w-2xl mx-auto">
                Convert a PDF resume or Word resume to ATS format in a few minutes. Edit the result online and download a PDF without a watermark.
            </p>
            <ol class="hidden lg:grid gap-5 pt-4">
                @foreach([
                    'Add your CV' => 'Upload a document or paste your text.',
                    'Choose a layout' => 'Start with ATS Classic for a single column.',
                    'Review and download' => 'Check the imported sections in the resume builder.',
                ] as $step => $detail)
                    <li class="flex items-start gap-4">
                        <span class="rounded-full bg-[#184f3a] text-white w-9 h-9 flex items-center justify-center font-bold text-sm shrink-0">{{ $loop->iteration }}</span>
                        <div><strong>{{ $step }}</strong><p class="text-sm text-[#536058]">{{ $detail }}</p></div>
                    </li>
                @endforeach
            </ol>
        </div>

        {{-- Interactive ATS Converter Card --}}
        <div id="converter" x-data="atsConverter()" class="scroll-mt-28 min-w-0 bg-white rounded-3xl border border-[#dfe4df] shadow-xl shadow-[#17211b]/5 p-4 sm:p-7 space-y-5">
            
            {{-- Mode Switcher Tabs --}}
            <div class="flex items-center justify-between flex-wrap gap-3 pb-2 border-b border-[#dfe4df]">
                <div class="inline-flex p-1 bg-[#f4f7f5] rounded-xl border border-[#dfe4df]">
                    <button type="button" @click="mode = 'file'; errorMessage = ''" :aria-pressed="mode === 'file'"
                            class="px-4 py-2 rounded-lg text-xs font-bold transition cursor-pointer"
                            :class="mode === 'file' ? 'bg-white text-[#17211b] shadow-sm' : 'text-[#68736d] hover:text-[#17211b]'">
                        Upload file
                    </button>
                    <button type="button" @click="mode = 'text'; errorMessage = ''" :aria-pressed="mode === 'text'"
                            class="px-4 py-2 rounded-lg text-xs font-bold transition cursor-pointer"
                            :class="mode === 'text' ? 'bg-white text-[#17211b] shadow-sm' : 'text-[#68736d] hover:text-[#17211b]'">
                        Paste text
                    </button>
                </div>

                <div class="flex items-center gap-2 text-xs text-[#68736d]">
                    <span class="w-2 h-2 rounded-full bg-[#184f3a]"></span>
                    <span>100% Free &bull; No Sign-Up</span>
                </div>
            </div>

            {{-- Mode 1: File Upload Dropzone --}}
            <div x-show="mode === 'file'" class="space-y-3">
                <label @dragover.prevent @drop.prevent="selectFile($event.dataTransfer.files[0])" class="block focus-within:ring-2 focus-within:ring-emerald-700 p-5 sm:p-8 rounded-2xl border-2 border-dashed border-[#c6d1ca] hover:border-[#184f3a] bg-[#fbfbf7] hover:bg-[#e8f7ed]/30 text-center cursor-pointer transition group">
                    <div class="w-12 h-12 mx-auto mb-3 rounded-xl bg-white border border-[#dfe4df] flex items-center justify-center text-[#184f3a] group-hover:scale-105 transition-transform shadow-sm">
                        <x-icon name="upload" class="w-6 h-6" />
                    </div>
                    <div class="text-sm sm:text-base font-bold text-[#17211b] break-all" x-text="fileName || 'Choose a CV or drop it here'"></div>
                    <p class="text-xs text-[#68736d] mt-1.5" x-show="!fileName">
                        PDF, DOCX, TXT, MD or JSON · Up to 5 MB
                    </p>
                    <p class="text-xs text-[#184f3a] font-semibold mt-1.5" x-show="fileName" x-text="'Selected file size: ' + fileSize"></p>
                    <input type="file" @change="selectFile($event.target.files[0])" accept=".pdf,.docx,.txt,.md,.json" class="sr-only">
                </label>
            </div>

            {{-- Mode 2: Paste Text Area --}}
            <div x-show="mode === 'text'" x-cloak class="space-y-2.5">
                <div class="flex items-center justify-between">
                    <label for="cv-text" class="text-xs font-bold text-[#17211b] uppercase tracking-wider">Paste your CV or LinkedIn profile text</label>
                    <button type="button" @click="fillSample()" class="text-xs font-bold text-[#184f3a] hover:underline cursor-pointer">
                        Insert Sample CV Text
                    </button>
                </div>
                <textarea id="cv-text" x-model="rawText" @input="markStarted()" rows="8"
                          placeholder="Paste your resume content here (Name, Contact Details, Summary, Work History, Education, Skills)..."
                          class="w-full p-4 rounded-2xl bg-[#fbfbf7] border border-[#dfe4df] text-xs sm:text-sm text-[#17211b] leading-relaxed focus:bg-white focus:border-[#184f3a] focus:ring-1 focus:ring-[#184f3a] focus:outline-none"></textarea>
            </div>

            {{-- Target Template Selector --}}
            <div class="p-4 rounded-2xl bg-[#f8f8f3] border border-[#dfe4df] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <label for="targetStyleSelect" class="text-xs font-bold text-[#17211b] block">Resume layout</label>
                    <span class="text-[11px] text-[#68736d]">You can switch layouts later.</span>
                </div>
                <select id="targetStyleSelect" x-model="targetStyle" @change="onStyleChange($event)" class="min-w-0 max-w-full pl-3 pr-8 py-2 rounded-xl bg-white border border-[#c6d1ca] font-semibold text-xs text-[#17211b] focus:border-[#184f3a] focus:outline-none">
                    <option value="ats_classic">Wall Street ATS Classic</option>
                    <option value="ribbon_centered">Classic Top-Band Centered</option>
                    <option value="banner_split_date">Colored Banner &amp; Split Dates</option>
                    <option value="bento_modern">Bento Modular Grid</option>
                    <option value="stripe_clean">Precision Top-Band</option>
                    <option value="aurora_pill">Aurora Pill &amp; Bar</option>
                    <option value="obsidian_header">Obsidian Header Grid</option>
                    <option value="minimal_swiss">Zurich Swiss Grid</option>
                    <option value="tech_stack">Silicon Valley Stack</option>
                    <option value="compact_onepage">Hyper-Compact One-Pager</option>
                    <option value="flow_sidebar">Linear Left-Rail</option>
                </select>
            </div>

            {{-- Error Message Display --}}
            <div role="alert" x-show="errorMessage" x-cloak class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-medium flex items-start gap-2">
                <span class="font-bold shrink-0">&bull;</span>
                <span x-text="errorMessage"></span>
            </div>

            {{-- CTA Submit Button --}}
            <button type="button" @click="convert()" :disabled="converting"
                    class="w-full py-4 rounded-xl bg-[#184f3a] hover:bg-[#123e2d] disabled:bg-[#a7bab0] text-white font-bold text-sm sm:text-base transition-colors flex items-center justify-center gap-2 shadow-sm cursor-pointer">
                <template x-if="!converting">
                    <span class="inline-flex items-center gap-2">
                        <span>Convert and open editor</span>
                        <x-icon name="arrow-right" class="w-4 h-4" />
                    </span>
                </template>
                <template x-if="converting">
                    <span class="inline-flex items-center gap-2">
                        <svg class="animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span>Extracting &amp; Rebuilding in ATS Layout...</span>
                    </span>
                </template>
            </button>

            <p class="text-xs text-center text-[#536058] leading-relaxed">
                Conversion saves an editable draft. <a class="underline" href="{{ route('privacy') }}">Privacy Policy</a>
            </p>
        </div>
    </section>

    {{-- In-Depth Editorial Guide & Educational Context --}}
    <section class="max-w-[1180px] mx-auto px-4 sm:px-6 pb-20 space-y-12">
        @if(request()->routeIs('convert.pdf_to_ats'))
            <section class="bg-white rounded-2xl border border-[#dfe4df] p-6 sm:p-10 space-y-4 text-sm leading-relaxed">
                <h2 class="text-xl font-extrabold">Check the reading order of your PDF resume</h2>
                <p>Copy the first job entry from your PDF into a plain text editor. If a sidebar interrupts the job title or separates it from the dates, correct the order before importing with <strong>Paste Plain Text</strong>.</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-slate-50 rounded-xl p-4">
                        <h3 class="font-bold mb-2">Mixed columns copied from a PDF</h3>
                        <p>Support Agent | Skills | Excel<br>North Star Ltd | English | 2022–2025<br>Resolved 35 customer requests per day.</p>
                    </div>
                    <div class="bg-[#fbfbf7] rounded-xl p-4">
                        <h3 class="font-bold mb-2">One job entry in reading order</h3>
                        <p>Work Experience<br>Support Agent, North Star Ltd, 2022–2025<br>Resolved 35 customer requests per day.</p>
                    </div>
                </div>
                <p>Move Excel and English to their own skills and languages sections. If you cannot select any words, use the original document or run text recognition first. After import, compare each employer, date and contact detail with the original.</p>
                @if(\App\Models\BlogPost::publishedBySlugs(['how-to-edit-pdf-cv-online-free-guide'])->isNotEmpty())
                    <p>For layout changes, see <a class="font-bold underline" href="{{ url('/blog/how-to-edit-pdf-cv-online-free-guide') }}">how to edit a PDF CV</a>.</p>
                @endif
                <p><a class="font-bold underline" href="{{ route('resume.checker') }}">Check the exported resume</a> for missing sections before applying.</p>
            </section>
        @endif

        {{-- 3-Step Workflow --}}
        <div class="bg-[#fbfbf7] rounded-3xl border border-[#dfe4df] p-6 sm:p-10 space-y-8">
            <div class="max-w-2xl">
                <span class="text-xs font-mono font-bold uppercase tracking-wider text-[#184f3a]">Simple 3-Step Process</span>
                <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-[#17211b] mt-1.5">
                    How Formnexa converts your CV into an ATS-friendly layout
                </h2>
                <p class="text-xs sm:text-sm text-[#536058] mt-2 leading-relaxed">
                    Many applicant tracking systems read a CV line by line and ignore visual styling. Formnexa eliminates formatting traps while preserving your career details.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-2xl border border-[#dfe4df] space-y-3 shadow-xs">
                    <div class="w-8 h-8 rounded-lg bg-[#e8f7ed] text-[#184f3a] font-bold text-xs flex items-center justify-center font-mono">01</div>
                    <h3 class="font-bold text-[#17211b] text-sm sm:text-base">Upload or Paste Your CV</h3>
                    <p class="text-xs text-[#536058] leading-relaxed">
                        Provide your current resume in PDF, Word (.docx), or plain text. Uploaded files are processed in temporary memory to extract text and are deleted immediately after parsing. Your parsed resume text is saved to your session so you can edit and download your PDF. See our <a href="{{ route('privacy') }}" class="text-[#184f3a] font-bold hover:underline">Privacy Policy</a>.
                    </p>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-[#dfe4df] space-y-3 shadow-xs">
                    <div class="w-8 h-8 rounded-lg bg-[#e8f7ed] text-[#184f3a] font-bold text-xs flex items-center justify-center font-mono">02</div>
                    <h3 class="font-bold text-[#17211b] text-sm sm:text-base">Rebuilt in a Single-Column Layout</h3>
                    <p class="text-xs text-[#536058] leading-relaxed">
                        Your career data is reorganized into standard chronological hierarchy with machine-readable headings. Review the imported content carefully, especially when the source uses columns, tables, or graphics.
                    </p>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-[#dfe4df] space-y-3 shadow-xs">
                    <div class="w-8 h-8 rounded-lg bg-[#e8f7ed] text-[#184f3a] font-bold text-xs flex items-center justify-center font-mono">03</div>
                    <h3 class="font-bold text-[#17211b] text-sm sm:text-base">Review, Edit &amp; Export Free</h3>
                    <p class="text-xs text-[#536058] leading-relaxed">
                        Fine-tune your bullet points, adjust font density, or switch template styles in Formnexa's live builder. When satisfied, download an instant, watermark-free vector PDF ready for job applications.
                    </p>
                </div>
            </div>
        </div>

        {{-- ATS Compliance Rules & Manual Check Advice --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            {{-- What makes a CV ATS-friendly --}}
            <div class="bg-white rounded-3xl border border-[#dfe4df] p-6 sm:p-9 space-y-4">
                <span class="text-xs font-mono font-bold uppercase tracking-wider text-[#184f3a]">Design Standards</span>
                <h2 class="font-display text-xl sm:text-2xl font-extrabold text-[#17211b]">
                    What makes a CV truly ATS-friendly?
                </h2>
                <p class="text-xs sm:text-sm text-[#536058] leading-relaxed">
                    Automated hiring software often reads documents from left to right and top to bottom. These layout choices help keep your document readable. Formatting alone does not guarantee a successful application:
                </p>
                <ul class="space-y-3 text-xs sm:text-sm text-[#46534b] pt-1">
                    <li class="flex items-start gap-2.5">
                        <span class="text-[#184f3a] font-bold shrink-0">&check;</span>
                        <span><strong>Single-Column Flow:</strong> Multi-column sidebars frequently cause parser bots to merge left and right text lines, corrupting job titles and company dates.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="text-[#184f3a] font-bold shrink-0">&check;</span>
                        <span><strong>Standard Section Headings:</strong> Bots search for standard terminology: "Experience", "Education", "Skills", and "Summary". Creative titles like "My Journey" may not be recognized.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="text-[#184f3a] font-bold shrink-0">&check;</span>
                        <span><strong>No Text Inside Graphics or Tables:</strong> Rating meters, skill bars, icons, and nested tables cannot be extracted by search bots and appear blank in recruiter applicant summaries.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="text-[#184f3a] font-bold shrink-0">&check;</span>
                        <span><strong>Selectable Vector Typography:</strong> Text must be embedded as selectable characters, never rasterized into a flat image or scanned photo.</span>
                    </li>
                </ul>
            </div>

            {{-- What may need a manual check --}}
            <div class="bg-white rounded-3xl border border-[#dfe4df] p-6 sm:p-9 space-y-4">
                <span class="text-xs font-mono font-bold uppercase tracking-wider text-[#b45309]">Review Checklist</span>
                <h2 class="font-display text-xl sm:text-2xl font-extrabold text-[#17211b]">
                    What to check manually after conversion
                </h2>
                <p class="text-xs sm:text-sm text-[#536058] leading-relaxed">
                    Most CVs convert cleanly, but always review the result in the editor before you download:
                </p>
                <ul class="space-y-3 text-xs sm:text-sm text-[#46534b] pt-1">
                    <li class="flex items-start gap-2.5">
                        <span class="text-[#b45309] font-bold shrink-0">&bull;</span>
                        <span><strong>Employment Dates &amp; Roles:</strong> If your previous document omitted company names or used informal date ranges (e.g., "Fall 2021"), verify that start and end dates align with each position.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="text-[#b45309] font-bold shrink-0">&bull;</span>
                        <span><strong>Extracted Skills List:</strong> If your original resume displayed skill proficiencies with star icons or progress bars, verify that every important competency appears as clean text.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="text-[#b45309] font-bold shrink-0">&bull;</span>
                        <span><strong>Scanned PDFs:</strong> Scanned PDFs (photos or images of paper) usually cannot be read because this tool does not run OCR. Paste your CV text directly or upload a file with selectable text.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="text-[#b45309] font-bold shrink-0">&bull;</span>
                        <span><strong>Bullet Point Action Verbs:</strong> Verify that each accomplishment begins with a strong active verb and includes quantifiable outcomes (percentages, revenue, team scale).</span>
                    </li>
                </ul>
            </div>
        </div>


        <section class="grid md:grid-cols-2 gap-6">
            <div class="rounded-3xl bg-[#184f3a] text-white p-6 sm:p-9">
                <span class="text-xs uppercase tracking-wider text-emerald-200">Before you upload</span>
                <h2 class="text-2xl font-extrabold mt-3 mb-5">Start with a readable document</h2>
                <ul class="space-y-4 text-sm leading-relaxed">
                    <li>Use a PDF with selectable text or your original DOCX file.</li>
                    <li>Keep the file under 5 MB, or paste your resume text directly.</li>
                    <li>Scanned pages need text recognition first. This converter does not run OCR.</li>
                </ul>
            </div>
            <div class="rounded-3xl bg-white border border-[#dfe4df] p-6 sm:p-9">
                <span class="text-xs uppercase tracking-wider text-[#184f3a]">Before you apply</span>
                <h2 class="text-2xl font-extrabold mt-3 mb-5">Make every detail count</h2>
                <ul class="space-y-4 text-sm leading-relaxed text-[#536058]">
                    <li>Compare your contact details, employers and dates with the original.</li>
                    <li>Update your summary and experience for the role you want.</li>
                    <li>Open the downloaded PDF and review its text and page breaks.</li>
                </ul>
                <a href="{{ route('resume.checker') }}" class="inline-block mt-5 font-bold text-sm text-[#184f3a] underline">Check your resume &rarr;</a>
            </div>
        </section>
        {{-- FAQ Component --}}
        <div class="bg-white rounded-3xl border border-[#dfe4df] p-6 sm:p-10 shadow-sm">
            @php
                $converterFaqs = [
                [
                    'q' => 'How does this free ATS CV converter work?',
                    'a' => 'You upload your existing PDF or Word (.docx) resume, or paste its text. Formnexa extracts your personal info, work experience, education, and skills, then maps them into a clean, single-column ATS layout that screening bots can parse accurately.'
                ],
                [
                    'q' => 'Will converting my CV change my wording or experience?',
                    'a' => 'Formnexa keeps your original wording, but parsing is automatic, so check every section before you download.'
                ],
                [
                    'q' => 'Is my CV stored?',
                    'a' => 'Conversion creates an editable resume draft so you can continue in the builder. See our Privacy Policy for document storage details.'
                ],
                [
                    'q' => 'Is this ATS converter truly free with no watermark?',
                    'a' => 'Yes. You can convert your CV, edit all sections in our live builder, and download a print-ready vector PDF completely free with zero watermark and no mandatory account sign-up.'
                ],
                [
                    'q' => 'Which ATS template layout should I choose?',
                    'a' => 'Single-column layouts such as Wall Street ATS Classic are generally the safest choice for automated screening.'
                ],
                [
                    'q' => 'Can I edit my resume after conversion?',
                    'a' => 'Yes. Upon conversion, your CV opens directly in Formnexa\'s live resume editor. You can reorder bullet points, add certifications, adjust typography, and switch template themes before downloading.'
                ],
                [
                    'q' => 'Can I convert my resume back to Word (DOCX) later?',
                    'a' => 'Yes. Export your PDF from the builder, then use the PDF to Word tool linked below to create a DOCX file. Review the resulting layout before using it.'
                ],
             ];
            @endphp
            <x-faq :items="$converterFaqs" heading="Questions about converting your CV" />
            <a href="{{ route('privacy') }}" class="inline-block mt-5 text-sm font-bold text-[#184f3a] underline">Read our Privacy Policy</a>
        </div>

        {{-- Related Tools & Guides Cross-Navigation --}}
        <div class="bg-[#fbfbf7] rounded-3xl border border-[#dfe4df] p-6 sm:p-8 space-y-6">
            <div class="space-y-2">
                <h3 class="font-bold text-[#17211b] text-base">Explore companion resume tools &amp; guides</h3>
                <p class="text-xs text-[#536058]">Explore our full gallery of CV templates, document converters, or read our in-depth guides.</p>
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3">
                <a href="{{ route('resume.checker') }}" class="p-5 rounded-xl bg-[#e8f7ed] border border-[#c8f3dc] hover:border-[#184f3a] text-xs font-bold text-[#184f3a] transition">
                    Free ATS Resume Checker &rarr;
                </a>
                <a href="{{ route('resume.templates') }}" class="p-5 rounded-xl bg-white border border-[#dfe4df] hover:border-[#184f3a] text-xs font-bold text-[#17211b] transition">
                    Browse {{ count($templates) }} CV Templates &rarr;
                </a>
                <a href="{{ route('resume.builder') }}" class="p-5 rounded-xl bg-white border border-[#dfe4df] hover:border-[#184f3a] text-xs font-bold text-[#17211b] transition">
                    Live Resume Studio &rarr;
                </a>
                <a href="{{ route('convert.tool', 'pdf-to-word') }}" class="p-5 rounded-xl bg-white border border-[#dfe4df] hover:border-[#184f3a] text-xs font-bold text-[#17211b] transition">
                    PDF to Word &rarr;
                </a>
                <a href="{{ route('convert.tool', 'word-to-pdf') }}" class="p-5 rounded-xl bg-white border border-[#dfe4df] hover:border-[#184f3a] text-xs font-bold text-[#17211b] transition">
                    Word to PDF &rarr;
                </a>
                <a href="{{ route('blog.show', 'convert-cv-to-ats-format-free-guide') }}" class="p-5 rounded-xl bg-[#17211b] hover:bg-[#184f3a] text-white text-xs font-bold transition">
                    Read Step-by-Step ATS Guide &rarr;
                </a>
            </div>
        </div>

    </section>
</div>
@endsection

@push('scripts')
<script>
function atsConverter() {
    return {
        mode: 'file',
        file: null,
        fileName: '',
        fileSize: '',
        rawText: '',
        targetStyle: 'ats_classic',
        converting: false,
        errorMessage: '',
        toolStartedTracked: false,

        markStarted() {
            if (!this.toolStartedTracked) {
                this.toolStartedTracked = true;
                if (typeof window.track === 'function') {
                    window.track('tool_started', { tool_name: 'ats_resume_converter' });
                }
            }
        },

        onStyleChange(event) {
            const sel = event.target;
            const styleName = sel?.options[sel.selectedIndex]?.text || this.targetStyle;
            if (typeof window.track === 'function') {
                window.track('template_selected', { template_name: styleName });
            }
        },

        selectFile(f) {
            if (!f) return;
            this.file = null;
            this.fileName = '';
            if (!/\.(pdf|docx|txt|md|json)$/i.test(f.name)) {
                this.errorMessage = 'Choose a PDF, DOCX, TXT, MD or JSON file.';
                return;
            }
            if (f.size > 5 * 1024 * 1024) {
                this.errorMessage = 'File exceeds the 5MB limit. Please choose a smaller file or paste plain text.';
                return;
            }
            this.markStarted();
            this.file = f;
            this.fileName = f.name;
            this.fileSize = (f.size / 1024).toFixed(1) + ' KB';
            this.errorMessage = '';

            const fileExt = (f.name.split('.').pop() || 'pdf').toLowerCase();
            if (typeof window.track === 'function') {
                window.track('file_uploaded', { tool_name: 'ats_resume_converter', file_type: fileExt });
            }
        },

        fillSample() {
            this.markStarted();
            this.mode = 'text';
            this.rawText = `Jordan Michaels
Senior Product Manager
jordan.michaels@example.com | +1 415-890-3321 | San Francisco, CA | linkedin.com/in/jordanmichaels

PROFILE
Strategic Product Manager with 6+ years leading SaaS workflow products from discovery through enterprise scale. Focused on customer retention, analytics, and cross-functional agile delivery.

WORK EXPERIENCE
Senior Product Manager | Horizon Cloud | San Francisco, CA | 2022 - Present
• Launched enterprise self-serve onboarding increasing trial-to-paid conversion by 34%.
• Led roadmap for 3 engineering squads shipping real-time collaboration tools.

Product Manager | PeakMetrics | Austin, TX | 2019 - 2022
• Managed B2B analytics platform serving 1,800+ paying organizations.
• Reduced churn by 18% via automated health-score alerts and billing insights.

EDUCATION
MBA, Technology Management | UC Berkeley Haas | 2017 - 2019

SKILLS
Product Strategy, Roadmapping, SQL, A/B Testing, Agile / Scrum, Figma, User Research, Go-To-Market

LANGUAGES
English (Native), French (Conversational)

CERTIFICATIONS
Certified Scrum Product Owner (CSPO) - 2021`;
            this.errorMessage = '';
        },

        async convert() {
            this.errorMessage = '';
            if (this.mode === 'file' && !this.file) {
                this.errorMessage = 'Please select a PDF, DOCX, TXT, or JSON resume file first.';
                return;
            }
            if (this.mode === 'text' && !this.rawText.trim()) {
                this.errorMessage = 'Please paste your CV text or click "Insert Sample CV Text".';
                return;
            }

            this.converting = true;
            try {
                const csrfMeta = document.querySelector('meta[name="csrf-token"]');
                const csrf = csrfMeta ? csrfMeta.getAttribute('content') : '';

                let importResponse;
                const importEndpoint = [window.location.origin, 'api', 'resumes', 'import'].join('/');
                if (this.mode === 'file') {
                    const fd = new FormData();
                    fd.append('cv_file', this.file);
                    importResponse = await fetch(importEndpoint, {
                        method: 'POST',
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                        body: fd,
                    });
                } else {
                    importResponse = await fetch(importEndpoint, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                        body: JSON.stringify({ cv_text: this.rawText }),
                    });
                }

                const data = await importResponse.json();
                if (!importResponse.ok || !data.success) {
                    this.errorMessage = data.message || 'Could not extract text from this CV. If this is a scanned image PDF, please paste your CV text instead.';
                    this.converting = false;
                    return;
                }

                if (typeof window.track === 'function') {
                    window.track('conversion_completed', { tool_name: 'ats_resume_converter' });
                }

                const parsed = data.parsed;
                const chosenStyle = this.targetStyle || 'ats_classic';
                const resumeTitle = (parsed.personal && parsed.personal.full_name)
                    ? parsed.personal.full_name + ' ATS Resume'
                    : 'ATS Resume';

                // Save via POST /api/resumes to register session/guest UUID
                let redirectUrl = '{{ route("resume.builder") }}?converted=1';
                try {
                    const saveEndpoint = [window.location.origin, 'api', 'resumes'].join('/');
                    const saveResponse = await fetch(saveEndpoint, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf,
                            'X-Draft-Key': '{{ \Illuminate\Support\Str::uuid() }}', 'X-Resume-Source': 'converter',
                        },
                        body: JSON.stringify({
                            title: resumeTitle,
                            template_style: chosenStyle,
                            accent_color: '#0F172A',
                            font_family: 'sans',
                            content: parsed,
                        }),
                    });

                    if (saveResponse.ok) {
                        const saveData = await saveResponse.json();
                        if (saveData.uuid) {
                            redirectUrl = '{{ route("resume.builder") }}?load=' + encodeURIComponent(saveData.uuid) + '&converted=1';
                        }
                    }
                } catch (saveErr) {
                    console.warn('API save fallback to localStorage:', saveErr);
                }

                // Also populate local draft storage as a robust fallback
                localStorage.setItem('formnexa_resume_draft', JSON.stringify({
                    title: resumeTitle,
                    template_style: chosenStyle,
                    accent_color: '#0F172A',
                    font_family: 'sans',
                    density: 'comfortable',
                    photo_data: '',
                    hasCustomCv: true,
                    content: parsed,
                }));

                window.location.href = redirectUrl;
            } catch (err) {
                this.errorMessage = 'Network error during conversion. Please check your connection and try again.';
                this.converting = false;
            }
        }
    };
}
</script>
@endpush
