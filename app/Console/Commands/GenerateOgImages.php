<?php

namespace App\Console\Commands;

use App\Http\Controllers\InvoiceController;
use App\Models\BlogPost;
use App\Support\ConverterCatalog;
use App\Support\ResignationCatalog;
use Illuminate\Console\Command;

class GenerateOgImages extends Command
{
    protected $signature = 'seo:og-images {--force : Overwrite existing PNG files}';

    protected $description = 'Generate branded 1200x630 PNG Open Graph images for Formnexa tool and category pages';

    public function handle(): int
    {
        if (!extension_loaded('gd')) {
            $this->error('PHP GD extension is required to render OG images.');

            return self::FAILURE;
        }

        $fontBold = base_path('vendor/dompdf/dompdf/lib/fonts/DejaVuSans-Bold.ttf');
        $fontReg = base_path('vendor/dompdf/dompdf/lib/fonts/DejaVuSans.ttf');
        if (!file_exists($fontBold) || !file_exists($fontReg)) {
            $this->error('Required DejaVuSans TTF fonts were not found in vendor/dompdf.');

            return self::FAILURE;
        }

        $dir = public_path('images/og');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $targets = $this->collectTargets();
        $created = 0;

        foreach ($targets as $item) {
            $outPath = $dir . DIRECTORY_SEPARATOR . $item['file'];
            if (file_exists($outPath) && !$this->option('force')) {
                continue;
            }

            $this->renderCard(
                $outPath,
                $item['eyebrow'],
                $item['title'],
                $item['tagline'],
                $item['accent'] ?? [24, 79, 58],
                $fontBold,
                $fontReg
            );
            $created++;
        }

        $this->info("OG image generation complete ({$created} generated, " . count($targets) . ' total targets).');

        return self::SUCCESS;
    }

    /**
     * @return list<array{file: string, eyebrow: string, title: string, tagline: string, accent?: array{int,int,int}}>
     */
    private function collectTargets(): array
    {
        $items = [];

        // 1. Business document generators (skip custom .jpg ones only if desired; here we cover all cleanly)
        foreach (InvoiceController::$generators as $slug => $meta) {
            $items[] = [
                'file' => $slug . '.png',
                'eyebrow' => 'BUSINESS DOCUMENT TOOL',
                'title' => (string) ($meta['title'] ?? $meta['name'] ?? 'Document Generator'),
                'tagline' => 'Create and download watermark-free PDFs online. Free, no sign-up.',
                'accent' => [24, 79, 58],
            ];
        }

        // 2. Invoice & Resume hubs + Resume tools (excluding ats-resume-checker.jpg, paystub-generator.jpg, resignation-letter-generator.jpg which already have .jpg)
        $items[] = [
            'file' => 'templates.png',
            'eyebrow' => 'INVOICE TEMPLATES',
            'title' => '24 Free Invoice Templates',
            'tagline' => 'Browse clean invoice designs for freelancers, agencies, and shops.',
            'accent' => [24, 79, 58],
        ];
        $items[] = [
            'file' => 'resume-builder.png',
            'eyebrow' => 'ATS RESUME SUITE',
            'title' => 'Free ATS Resume Builder',
            'tagline' => 'Pick an editorial or single-column ATS template and export Word or PDF.',
            'accent' => [97, 66, 190],
        ];
        $items[] = [
            'file' => 'ats-resume-converter.png',
            'eyebrow' => 'ATS RESUME CONVERTER',
            'title' => 'Convert CV to ATS Format Free',
            'tagline' => 'Upload a PDF or Word CV and rebuild it in an ATS-readable layout.',
            'accent' => [24, 79, 58],
        ];
        $items[] = [
            'file' => 'resume-templates.png',
            'eyebrow' => 'RESUME GALLERY',
            'title' => 'Free ATS Resume Templates',
            'tagline' => 'Clean, recruiter-ready CV templates with zero watermarks.',
            'accent' => [97, 66, 190],
        ];
        $items[] = [
            'file' => 'resume-templates-pakistan-cv.png',
            'eyebrow' => 'PAKISTAN CV TEMPLATE',
            'title' => 'Free Pakistani CV Template',
            'tagline' => 'ATS-friendly single-page CV in editable Word (.docx) and PDF.',
            'accent' => [24, 79, 58],
        ];
        $items[] = [
            'file' => 'salary-slip-generator.png',
            'eyebrow' => 'REGIONAL PAYROLL',
            'title' => 'Free Salary Slip Generator',
            'tagline' => 'Monthly salary slips for PKR, INR, AED, and SAR with clean PDF export.',
            'accent' => [24, 79, 58],
        ];

        // 3. Resignation sub-landings
        foreach (ResignationCatalog::landingPages() as $slug => $meta) {
            $items[] = [
                'file' => 'resignation-letter-' . $slug . '.png',
                'eyebrow' => 'RESIGNATION LETTER',
                'title' => (string) ($meta['h1'] ?? $meta['title'] ?? 'Resignation Letter'),
                'tagline' => 'Customize your notice letter and download clean Word or PDF free.',
                'accent' => [97, 66, 190],
            ];
        }

        // 4. PDF Converter Hub + all 11 converters
        $items[] = [
            'file' => 'convert.png',
            'eyebrow' => 'PDF CONVERTER SUITE',
            'title' => 'Free Online PDF Converters',
            'tagline' => 'Convert Word, JPG, Excel, PowerPoint, and HTML to PDF or reverse PDFs.',
            'accent' => [180, 83, 9],
        ];
        foreach (ConverterCatalog::all() as $tool) {
            $slug = (string) $tool['slug'];
            $items[] = [
                'file' => 'convert-' . $slug . '.png',
                'eyebrow' => 'FREE PDF CONVERTER',
                'title' => (string) ($tool['title'] ?? $tool['name']),
                'tagline' => 'Fast, watermark-free conversion online with no sign-up required.',
                'accent' => $slug === 'pdf-to-ats' ? [24, 79, 58] : [37, 99, 235],
            ];
        }

        // 5. Blog hub & category pages
        $items[] = [
            'file' => 'blog.png',
            'eyebrow' => 'FORMNEXA GUIDES',
            'title' => 'Invoicing, Resume & PDF Guides',
            'tagline' => 'Practical tutorials, templates, and checklists for small teams and job seekers.',
            'accent' => [24, 79, 58],
        ];
        foreach (BlogPost::categories() as $catSlug => $catLabel) {
            $items[] = [
                'file' => 'blog-category-' . $catSlug . '.png',
                'eyebrow' => 'GUIDE CATEGORY',
                'title' => $catLabel . ' Guides',
                'tagline' => 'Step-by-step tutorials, formats, and free PDF tools from Formnexa.',
                'accent' => [24, 79, 58],
            ];
        }

        return $items;
    }

    /**
     * @param  array{int, int, int}  $accentRgb
     */
    private function renderCard(
        string $outPath,
        string $eyebrow,
        string $title,
        string $tagline,
        array $accentRgb,
        string $fontBold,
        string $fontReg
    ): void {
        $w = 1200;
        $h = 630;
        $img = imagecreatetruecolor($w, $h);
        imagealphablending($img, true);

        $bgCream = imagecolorallocate($img, 248, 248, 243);
        $cardWhite = imagecolorallocate($img, 255, 255, 255);
        $borderGray = imagecolorallocate($img, 223, 228, 223);
        $ink = imagecolorallocate($img, 23, 33, 27);
        $muted = imagecolorallocate($img, 83, 96, 88);
        $mintBg = imagecolorallocate($img, 232, 247, 237);
        $mintBorder = imagecolorallocate($img, 200, 243, 220);
        $accent = imagecolorallocate($img, $accentRgb[0], $accentRgb[1], $accentRgb[2]);
        $brandGreen = imagecolorallocate($img, 24, 79, 58);
        $barLight = imagecolorallocate($img, 55, 125, 96);
        $barMint = imagecolorallocate($img, 107, 182, 143);

        imagefilledrectangle($img, 0, 0, $w, $h, $bgCream);

        // Soft decorative circle glow in top right
        imagefilledellipse($img, 1090, 90, 420, 420, $mintBg);

        // Inner card container
        imagefilledrectangle($img, 56, 52, $w - 56, $h - 52, $cardWhite);
        imagerectangle($img, 56, 52, $w - 56, $h - 52, $borderGray);
        imagefilledrectangle($img, 56, 52, $w - 56, 62, $accent);

        // Brand mark (3 ascending bars)
        imagefilledrectangle($img, 108, 134, 118, 152, $barMint);
        imagefilledrectangle($img, 124, 122, 134, 152, $barLight);
        imagefilledrectangle($img, 140, 108, 150, 152, $brandGreen);
        imagettftext($img, 26, 0, 166, 145, $ink, $fontBold, 'formnexa');

        // Eyebrow pill on top right
        $pillText = strtoupper($eyebrow);
        $bbox = imagettfbbox(13, 0, $fontBold, $pillText);
        $pillW = ($bbox[2] - $bbox[0]) + 36;
        $pillX2 = $w - 108;
        $pillX1 = $pillX2 - $pillW;
        imagefilledrectangle($img, $pillX1, 108, $pillX2, 148, $mintBg);
        imagerectangle($img, $pillX1, 108, $pillX2, 148, $mintBorder);
        imagettftext($img, 13, 0, $pillX1 + 18, 134, $brandGreen, $fontBold, $pillText);

        // Main Title (auto-wrapped up to 2 lines)
        $wrappedTitle = wordwrap($title, 34, "\n", true);
        $titleLines = array_slice(explode("\n", $wrappedTitle), 0, 2);
        $y = 260;
        foreach ($titleLines as $line) {
            imagettftext($img, 40, 0, 108, $y, $ink, $fontBold, $line);
            $y += 62;
        }

        // Tagline (auto-wrapped up to 2 lines)
        $wrappedTag = wordwrap($tagline, 62, "\n", true);
        $tagLines = array_slice(explode("\n", $wrappedTag), 0, 2);
        $ty = $y + 18;
        foreach ($tagLines as $tLine) {
            imagettftext($img, 21, 0, 108, $ty, $muted, $fontReg, $tLine);
            $ty += 34;
        }

        // Footer bar
        imageline($img, 108, 500, $w - 108, 500, $borderGray);
        imagettftext($img, 15, 0, 108, 540, $brandGreen, $fontBold, 'Free Online Tool  •  Zero Watermarks  •  No Sign-Up');
        imagettftext($img, 15, 0, $w - 415, 540, $muted, $fontReg, 'formnexa.dcpakpattan.gov.pk');

        imagepng($img, $outPath, 6);
        imagedestroy($img);
    }
}
