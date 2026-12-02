<?php

namespace App\Support;

class BlogFaqCatalog
{
    /**
     * Structured FAQs for blog guides (rendered via <x-faq> with automatic FAQPage JSON-LD).
     *
     * @return list<array{q: string, a: string}>
     */
    public static function forSlug(string $slug): array
    {
        $items = [
            'convert-pdf-to-editable-word-without-losing-formatting' => [
                [
                    'q' => 'How can I convert a PDF to DOCX for free?',
                    'a' => 'Upload your PDF (up to 25 MB) to Formnexa’s PDF to Word converter, choose Editable Text to extract headings, lists, and paragraphs as native text or Visual Layout to embed page frames (up to 25 pages), and download a watermark-free .docx file.',
                ],
                [
                    'q' => 'What is the difference between Editable Text mode and Visual Layout mode?',
                    'a' => 'Editable Text extracts digital headings, bullet lists, and paragraphs into native Microsoft Word text styled in Calibri so you can rewrite directly. Visual Layout embeds rendered page images inside the .docx (up to 25 pages) so multi-column brochures, graphics, and scanned pages keep their original appearance.',
                ],
                [
                    'q' => 'Does Editable Text reconstruct complex tables and multi-column designs?',
                    'a' => 'No. Editable Text extracts linear headings, bullet lists, and paragraphs cleanly rather than rebuilding multi-column boxes or nested Word tables cell-by-cell. Pick Visual Layout when keeping complex visual alignment matters more than editing individual words, or use PDF to Excel for tabular data.',
                ],
                [
                    'q' => 'Can Formnexa convert a scanned image PDF into editable Word text?',
                    'a' => 'Scanned or camera-captured PDFs contain pixel images rather than a selectable text layer. Formnexa does not perform OCR text conversion on scanned images; instead, when no selectable text is found, it automatically preserves the scanned pages using Visual Layout mode rather than outputting a blank file.',
                ],
                [
                    'q' => 'Why do fonts sometimes look different after opening a converted DOCX in Word?',
                    'a' => 'If a PDF uses custom embedded fonts that are not installed on your computer or in Word’s default font set, Microsoft Word substitutes the closest system font (such as Calibri). Installing the original font or using Visual Layout keeps the exact typography look.',
                ],
                [
                    'q' => 'How do I convert my edited Word (.docx) document back into a locked PDF?',
                    'a' => 'Once you finish editing your file in Microsoft Word, Google Docs, or LibreOffice, upload it to Formnexa’s free Word to PDF converter to export a clean, share-ready PDF.',
                ],
            ],
            'what-is-an-ats-based-resume-guide' => [
                [
                    'q' => 'What is the full form of ATS in a resume?',
                    'a' => 'ATS stands for Applicant Tracking System—software employers use to collect, organize, parse, and filter incoming job applications.',
                ],
                [
                    'q' => 'What does an ATS-friendly resume mean?',
                    'a' => 'An ATS-friendly resume uses selectable text, standard section headings (Summary, Work Experience, Education, Skills), consistent dates, and linear reading order so automated parsers extract your profile accurately.',
                ],
                [
                    'q' => 'Why do Canva or Photoshop resumes often fail ATS screening?',
                    'a' => 'Graphic design CVs frequently place text inside floating boxes, layered columns, progress bars, or flattened images that text-based resume parsers skip or scramble.',
                ],
                [
                    'q' => 'Should I upload a PDF or Word (.docx) for an ATS application?',
                    'a' => 'Unless an employer specifically requests .docx, a selectable-text vector PDF (such as those exported from Formnexa’s Resume Builder) keeps your layout identical across devices while remaining fully machine-readable.',
                ],
                [
                    'q' => 'How can I check if my resume passes an ATS parser for free?',
                    'a' => 'Upload your PDF, DOCX, or pasted CV text to Formnexa’s free ATS Resume Checker (optionally alongside a target job description) to review contact detection, section parsing, action verbs, and keyword coverage.',
                ],
            ],
            'how-to-convert-pdf-to-powerpoint' => [
                [
                    'q' => 'How do I convert a PDF to PowerPoint (.pptx) for free?',
                    'a' => 'Upload your PDF (up to 25 MB) to Formnexa’s PDF to PowerPoint converter, pick Exact Visual Slides (Recommended) or Editable Text & Bullets in the Slide Conversion Mode panel, and click Convert PDF to PowerPoint to download a 16:9 .pptx file.',
                ],
                [
                    'q' => 'What is the difference between Exact Visual Slides and Editable Text & Bullets?',
                    'a' => 'Exact Visual Slides renders each PDF page onto a centered 16:9 slide frame so charts, fonts, and multi-column designs stay visually intact. Editable Text & Bullets extracts selectable text per page into an editable 24pt bold title and 14pt bullet list (up to 14 lines per slide).',
                ],
                [
                    'q' => 'How many PDF pages can I convert to PowerPoint at once?',
                    'a' => 'In Exact Visual Slides mode, browser rendering processes up to 25 pages per PDF cleanly (or up to 30 pages via server rendering fallback) within the 25 MB upload limit. Editable Text & Bullets processes selectable-text pages directly.',
                ],
                [
                    'q' => 'Why does Editable Text & Bullets fail on a scanned PDF?',
                    'a' => 'Scanned or camera-captured PDFs contain images rather than a selectable text layer, and Formnexa does not perform OCR. Switch Slide Conversion Mode to Exact Visual Slides (Recommended) so every scanned page renders cleanly on its own 16:9 slide.',
                ],
                [
                    'q' => 'How can I turn an edited PPTX presentation back into a PDF?',
                    'a' => 'Once you finish updating slides in PowerPoint, Google Slides, or Keynote, upload your .pptx deck to Formnexa’s free PowerPoint to PDF converter to export a share-ready PDF handout.',
                ],
            ],
            'ats-resume-example-fresher-pakistan' => [
                [
                    'q' => 'How long should an ATS resume for a fresher in Pakistan be?',
                    'a' => 'One clean single-column page is ideal for fresh graduates and candidates with under two years of experience, prioritizing Education, Final Year Project, Internships, and Core Skills.',
                ],
                [
                    'q' => 'Should freshers include CNIC, father name, or religion on a CV in Pakistan?',
                    'a' => 'For corporate software houses, banks, and multinational applications, omit CNIC numbers and personal bio-data fields; HR collects identity documents only after issuing a job offer.',
                ],
                [
                    'q' => 'Where should Education go on a fresher ATS resume?',
                    'a' => 'Place Education immediately below your Professional Summary so recruiters and parsers see your degree title, university, graduation year, and relevant coursework first.',
                ],
                [
                    'q' => 'Can I download this Pakistani fresher CV format in Word and PDF?',
                    'a' => 'Yes. Formnexa lets you download an editable Word (.docx) starter on the Pakistani CV Template page or customize and export a selectable vector PDF in the Resume Builder.',
                ],
            ],
            'ats-resume-example-accountant' => [
                [
                    'q' => 'Which section format works best for an accountant ATS resume?',
                    'a' => 'Use a single-column chronological layout with plain headings (Professional Summary, Core Accounting Skills, Work Experience, Education, Certifications) rather than visible Word layout tables.',
                ],
                [
                    'q' => 'Should I list accounting software like QuickBooks, SAP, or Excel separately?',
                    'a' => 'Yes. Group software platforms clearly under Core Accounting Skills and also mention them inside Work Experience bullets showing how you applied them.',
                ],
                [
                    'q' => 'Should I include accounting certifications that are still in progress?',
                    'a' => 'Only list an active license/designation next to your name; if you are still taking exams, state your candidate status accurately under Certifications so credentials are never overstated.',
                ],
                [
                    'q' => 'Can I check if my accountant resume matches a job description for free?',
                    'a' => 'Yes. Paste the role description alongside your PDF or DOCX inside Formnexa’s free ATS Resume Checker to review missing accounting keywords.',
                ],
            ],
            'ats-resume-example-software-engineer' => [
                [
                    'q' => 'Is single-column or two-column better for a software engineer ATS resume?',
                    'a' => 'Single-column layouts are safest for corporate job portals because text extraction stays strictly top-to-bottom without mixing sidebar skills into work history.',
                ],
                [
                    'q' => 'How should software engineers format Technical Skills for ATS parsing?',
                    'a' => 'Group plain comma-separated keywords into clear lines (Languages, Frameworks, Databases, Cloud & Testing) instead of star ratings or percentage bars.',
                ],
                [
                    'q' => 'Should GitHub and portfolio links go inside a Word header?',
                    'a' => 'No. Place your email, phone, GitHub, and LinkedIn links in standard body text near the top of page one so parsers do not skip document headers.',
                ],
                [
                    'q' => 'What if I am a junior engineer without multiple years of work experience?',
                    'a' => 'Include a concise Projects section below Work Experience (or above if recently graduated) describing real applications you built, the stack used, and testing.',
                ],
            ],
            'proforma-invoice-vs-commercial-invoice-guide' => [
                [
                    'q' => 'What does proforma invoice mean?',
                    'a' => 'A proforma invoice is a preliminary bill of sale sent before shipment or service completion to confirm estimated pricing, delivery terms, and buyer approvals without creating an accounts receivable charge.',
                ],
                [
                    'q' => 'What is the main difference between a proforma invoice and a commercial invoice?',
                    'a' => 'A proforma invoice is issued before delivery as a committed quote or advance payment request, whereas a commercial invoice is issued upon delivery as a binding demand for payment and bookkeeping entry.',
                ],
                [
                    'q' => 'Can a buyer claim VAT or tax deductions from a proforma invoice?',
                    'a' => 'Generally no—buyers typically need the final commercial tax invoice to claim deductions or input VAT, though statutory rules vary by jurisdiction (verify local tax guidance).',
                ],
                [
                    'q' => 'How do I create a proforma invoice PDF for free?',
                    'a' => 'Open Formnexa’s Proforma Invoice Generator, enter seller/buyer details, currency, line items, and validity terms, and download a clean PDF without watermarks.',
                ],
            ],
            'gross-pay-vs-net-pay-explained' => [
                [
                    'q' => 'What is gross pay vs net pay (or net salary)?',
                    'a' => 'Gross pay is total pay earned before taxes or benefit deductions. Net pay (net salary or take-home pay) is the remaining amount paid to the employee after subtracting all deductions.',
                ],
                [
                    'q' => 'Does net salary mean before or after taxes?',
                    'a' => 'Net salary always means after taxes and deductions have been subtracted from gross pay.',
                ],
                [
                    'q' => 'What deductions sit between gross pay and net pay?',
                    'a' => 'Common deductions include pre-tax benefit contributions (health insurance, qualifying retirement savings), statutory income and social taxes, and post-tax deductions such as advances or garnishments.',
                ],
                [
                    'q' => 'Does Formnexa calculate government tax brackets automatically?',
                    'a' => 'No. Formnexa multiplies hours by rate, sums gross pay, and subtracts the deduction figures you enter manually—verify statutory tax amounts using official tables or payroll software.',
                ],
            ],
            'how-to-make-receipt-for-small-business-guide' => [
                [
                    'q' => 'What details must a small business receipt include?',
                    'a' => 'Include the RECEIPT heading, sequential receipt number, payment date, business and customer names, itemized items or invoice reference, payment method, total paid, and remaining balance due.',
                ],
                [
                    'q' => 'What is the difference between a receipt and an invoice?',
                    'a' => 'An invoice requests payment before funds are sent, while a receipt confirms payment has already been received.',
                ],
                [
                    'q' => 'Can I make a receipt for cash, card, or bank transfer payments?',
                    'a' => 'Yes. Formnexa’s Free Receipt Generator lets you record Cash, Card, Wire Transfer, or online payment references and download a clean Paid PDF.',
                ],
                [
                    'q' => 'Are Formnexa receipt PDFs free without watermarks?',
                    'a' => 'Yes. All payment receipts export cleanly as PDF files without watermarks or sign-up.',
                ],
            ],
            'credit-note-format-when-to-issue-guide' => [
                [
                    'q' => 'What is a credit note used for?',
                    'a' => 'A credit note is issued by a seller to reduce or cancel an amount owed on a previously issued invoice without deleting the original invoice from accounting records.',
                ],
                [
                    'q' => 'When should a business issue a credit note?',
                    'a' => 'Issue a credit note when goods are returned damaged, an invoice overcharge occurred, a post-sale discount is agreed, or an already-invoiced order is cancelled.',
                ],
                [
                    'q' => 'What is the difference between a credit note and a debit note?',
                    'a' => 'A seller issues a credit note to reduce the buyer’s balance, whereas a buyer typically sends a debit note to request a credit or document a return.',
                ],
                [
                    'q' => 'How do I create a credit note PDF with Formnexa?',
                    'a' => 'Open Formnexa’s Credit Note Generator, enter your original invoice reference, list credited items or adjustments, and download a watermark-free PDF.',
                ],
            ],
        ];

        return $items[$slug] ?? [];
    }
}
