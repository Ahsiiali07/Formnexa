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
        ];

        return $items[$slug] ?? [];
    }
}
