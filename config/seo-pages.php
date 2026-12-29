<?php

$d = '2026-11-19';

return [
    'signature-resizer' => ['title' => 'Signature Resizer - Set Dimensions and KB Limit | Formnexa', 'description' => 'Resize a signature image to a chosen width, height and file limit. Preview and download JPEG.'],
    'ppsc-photo-resizer' => ['title' => 'PPSC Photo Resizer - Prepare Application JPEG | Formnexa', 'description' => 'Prepare an application photo with custom dimensions and maximum file size. Preview and download JPEG.'],
    'notice-period-calculator' => [
        'title' => 'Notice Period Calculator | Last Working Day | Formnexa',
        'description' => 'Calculate a final day using calendar or working days. Choose weekends, exclude dates and use the result in your resignation letter.',
        'updated' => '2026-12-28',
    ],
    'resume-pdf-compressor' => [
        'title' => 'Resume PDF Compressor | Check 200 KB, 500 KB & 1 MB',
        'description' => 'Optimize resume PDF structure in your browser while keeping text. Compare the result with an upload limit and download the smaller file.',
        'updated' => '2026-12-28',
    ],
    '/' => [
        'title' => 'Free Invoice Maker, ATS Resume Builder & PDF Tools | Formnexa',
        'description' => 'Create invoices, build ATS-friendly resumes and convert PDF to Word online. ' . count(\App\Http\Controllers\InvoiceController::$generators) . ' business document tools and ' . count(\App\Support\ConverterCatalog::all()) . ' PDF converters. Free, no watermark.',
        'updated' => $d,
    ],

    // ---------- Invoices and business documents ----------
    'invoice-generator' => [
        'title' => 'Free Invoice Generator: Create PDF Invoices Online | Formnexa',
        'description' => 'Create and download professional invoices for free. Add your logo, taxes and payment details. No signup required.',
        'updated' => $d,
    ],
    'templates' => [
        'title' => 'Free Invoice Templates – 24 Designs, PDF | Formnexa',
        'description' => 'Browse 24 invoice templates for freelancers, agencies and shops. Customize colors and logo, then download a watermark-free PDF in seconds.',
        'updated' => $d,
    ],
    'receipt-generator' => [
        'title' => 'Free Receipt Generator – Payment Receipts | Formnexa',
        'description' => 'Make a payment receipt with your business name, items, amount paid and payment method. Preview and download a free PDF without a watermark.',
        'updated' => $d,
    ],
    'quote-generator' => [
        'title' => 'Free Quote Generator – Make a Quotation PDF | Formnexa',
        'description' => 'Build a professional quotation with line items, taxes and validity dates. Share as PDF or link. 100% free with no watermark or sign-up needed.',
        'updated' => $d,
    ],
    'estimate-generator' => [
        'title' => 'Free Estimate Generator – Job Estimate Maker | Formnexa',
        'description' => 'Create a detailed job estimate with labor, materials and taxes. Download a polished PDF in minutes. Free online estimate maker with no watermark.',
        'updated' => $d,
    ],
    'credit-note-generator' => [
        'title' => 'Free Credit Note Generator – Credit Memo PDF | Formnexa',
        'description' => 'Issue a credit note for refunds or corrections. Add reasons, taxes and invoice totals, then download an instant PDF. Free with zero watermark.',
        'updated' => $d,
    ],
    'purchase-order-generator' => [
        'title' => 'Free Purchase Order Generator – PO Template | Formnexa',
        'description' => 'Create a purchase order with item quantities, unit prices and delivery terms. Check a worked PO example and download your order as a PDF.',
        'updated' => '2026-12-21',
    ],
    'sales-order-generator' => [
        'title' => 'Free Sales Order Generator – Sales Order PDF | Formnexa',
        'description' => 'Confirm customer orders with a professional sales order. Add items, discounts and shipping, then download a free PDF with zero watermark.',
        'updated' => $d,
    ],
    'proforma-invoice-generator' => [
        'title' => 'Free Proforma Invoice Generator – PDF | Formnexa',
        'description' => 'Create a proforma invoice for quotes, advance payments and shipping. Add taxes and currency, then download a free PDF with zero watermark.',
        'updated' => $d,
    ],
    'timesheet-generator' => [
        'title' => 'Free Timesheet Generator – Weekly Timesheet | Formnexa',
        'description' => 'Track hours with a clean weekly timesheet. Add tasks, hourly rates and totals, then download or print a PDF. 100% free with zero watermark.',
        'updated' => $d,
    ],
    'work-order-generator' => [
        'title' => 'Free Work Order Generator: Create and Download PDF',
        'description' => 'Create professional work orders online. Add tasks, labour, parts and signatures, then download a PDF. Free.',
        'updated' => $d,
    ],
    'account-statement-generator' => [
        'title' => 'Free Account Statement Generator – PDF | Formnexa',
        'description' => 'Generate a customer statement of account with invoices, payments and balance due. Download a professional PDF for free with zero watermark.',
        'updated' => $d,
    ],
    'packing-slip-generator' => [
        'title' => 'Free Packing Slip Generator – Packing List & Shipping Slip PDF | Formnexa',
        'description' => 'Create and print professional packing slips online for free. Add order number, SKU items, shipping details and download instant PDFs with zero watermark.',
        'updated' => $d,
    ],

    // ---------- Resume ----------
    'resume-builder' => [
        'title' => 'Free Resume Builder ? Download PDF or Word | Formnexa',
        'description' => 'Build an ATS-friendly resume online for free. Pick a template, fill in your details, download as PDF or Word.',
        'updated' => $d,
    ],
    'ats-resume-converter' => [
        'title' => 'Convert CV to ATS Format Free – Upload PDF or Word | Formnexa',
        'description' => 'Upload your PDF or Word CV and rebuild it in a clean, ATS-friendly layout. Edit online and download a free PDF. No watermark.',
        'updated' => $d,
    ],
    'resume-templates' => [
        'title' => 'Free ATS Resume Templates (Word and PDF) | Formnexa',
        'description' => 'Download free ATS-friendly resume templates. Clean layouts that pass applicant tracking systems.',
        'updated' => $d,
    ],
    'fpsc-photo-resizer' => [
        'title' => 'FPSC Photo Resizer Under 30 KB | Formnexa',
        'description' => 'Crop your application photo on your phone or computer and download a JPEG smaller than 30 KB. See the exact file size before saving.',
        'updated' => '2026-12-14',
    ],
    'resume-templates/pakistan-cv' => [
        'title' => 'Free Pakistani CV Template (Word and PDF, ATS-Friendly)',
        'description' => 'Download a free CV template made for Pakistani job applications. ATS-friendly, editable, in Word and PDF.',
        'updated' => $d,
    ],
    'ats-resume-checker' => [
        'title' => 'Free ATS Resume Checker: Instant Score, No Sign-up',
        'description' => 'Check your resume for ATS compatibility in seconds. Get a 0-100 score, missing keywords and formatting fixes. Free, no sign-up.',
        'image' => 'images/og/ats-resume-checker.jpg',
        'updated' => $d,
    ],
    'resignation-letter-generator' => [
        'title' => 'Free Resignation Letter Generator (Two Weeks Notice)',
        'description' => 'Use a two weeks’ notice example or write your own resignation letter. Customize the wording and last working day, then download a free PDF or Word file.',
        'image' => 'images/og/resignation-letter-generator.jpg',
        'updated' => '2026-12-08',
    ],
    'resignation-letter/new-job' => [
        'title' => 'Resignation Letter for a New Job (Free Template)',
        'description' => 'Write a polite resignation letter for a new job. Customize your last day, download PDF or Word, and keep things professional.',
        'updated' => $d,
    ],
    'resignation-letter/two-weeks-notice' => [
        'title' => 'Two Weeks Notice Letter Generator (Free PDF & Word)',
        'description' => 'Create a clean two weeks notice letter in under a minute. Auto-calculates 14 days out with instant PDF and Word download.',
        'updated' => $d,
    ],
    'resignation-letter/relocation' => [
        'title' => 'Resignation Letter for Moving or Relocation (Free)',
        'description' => 'Write a thoughtful resignation letter when relocating or moving away. Pick your tone and download a free PDF or Word document.',
        'updated' => $d,
    ],
    'resignation-letter/personal-reasons' => [
        'title' => 'Resignation Letter for Personal Reasons (Private)',
        'description' => 'Write a respectful resignation letter for personal or family reasons without oversharing private details. Free PDF & Word.',
        'updated' => $d,
    ],
    'resignation-letter/short-notice' => [
        'title' => 'Short Notice & Immediate Resignation Letter Maker',
        'description' => 'Draft a professional short-notice or immediate resignation letter when you cannot give two weeks. Download free PDF or Word.',
        'updated' => $d,
    ],
    'paystub-generator' => [
        'title' => 'Free Paystub & Salary Slip Generator (PDF)',
        'description' => 'Create paystubs and salary slips for your employees online. Add earnings, deductions and YTD totals, then download a PDF.',
        'image' => 'images/og/paystub-generator.jpg',
        'updated' => $d,
    ],
    'salary-slip-generator' => [
        'title' => 'Free Salary Slip Generator for Pakistan, India and UAE',
        'description' => 'Create employee salary slips in PKR, INR, AED, or SAR online. Add allowances, deductions, and YTD totals, then download a clean PDF.',
        'updated' => $d,
    ],

    // ---------- PDF converters ----------
    'convert' => [
        'title' => 'Free Online PDF Converter – ' . count(\App\Support\ConverterCatalog::all()) . ' Tools | Formnexa',
        'description' => 'Convert JPG, Word, Excel, PowerPoint and HTML to PDF, or turn PDFs into Word, Excel, JPG and more. Free online file converters with zero watermark.',
        'updated' => $d,
    ],
    'convert/pdf-to-ats' => [
        'title' => 'PDF to ATS Converter: Free ATS-Friendly Resume Format | Formnexa',
        'description' => 'Convert a PDF resume into an editable, single-column CV. Check reading order, fix misplaced job dates and download your revised resume.',
        'updated' => '2026-12-21',
    ],
    'convert/jpg-to-pdf' => [
        'title' => 'JPG to PDF Converter – Online JPG to PDF Free | Formnexa',
        'description' => 'Online converter JPG to PDF free. Combine JPG, PNG, and WebP images into one crisp PDF in seconds with zero watermark and no sign-up required.',
        'updated' => $d,
    ],
    'convert/word-to-pdf' => [
        'title' => 'Word to PDF Converter (DOCX to PDF) Free | Formnexa',
        'description' => 'Convert DOCX, RTF, ODT, and TXT files to A4 or US Letter PDF free online. Keeps headings, lists, tables, and images clean.',
        'updated' => $d,
    ],
    'convert/powerpoint-to-pdf' => [
        'title' => 'PowerPoint to PDF – Free PPTX to PDF Converter | Formnexa',
        'description' => 'Turn PowerPoint presentations (.pptx, .ppt) into vector PDF files with slides and layout intact. Free, fast and watermark-free online converter.',
        'updated' => $d,
    ],
    'convert/excel-to-pdf' => [
        'title' => 'Excel to PDF Converter – Free XLSX to PDF | Formnexa',
        'description' => 'Convert Excel spreadsheets (.xlsx, .xls) to PDF online with tables and formatting preserved. Free, fast and watermark-free with no sign-up.',
        'updated' => $d,
    ],
    'convert/html-to-pdf' => [
        'title' => 'Free HTML to PDF Converter – Convert Web Page to PDF | Formnexa',
        'description' => 'Free HTML to PDF converter. Convert HTML files (up to 10 MB), pasted markup, or public web URLs into A4 or US Letter PDFs with zero watermark and no sign-up.',
        'updated' => $d,
    ],
    'convert/pdf-to-jpg' => [
        'title' => 'PDF to JPG Converter – Free PDF to Image | Formnexa',
        'description' => 'Save a single PDF page as a JPG or download up to 40 pages in one ZIP. Preview the images and choose from three image scales in your browser.',
        'updated' => '2026-12-21',
    ],
    'convert/pdf-to-word' => [
        'title' => 'PDF to Word Converter Free Online (.DOCX) | Formnexa',
        'description' => 'Convert PDF to Word (.docx) free with no sign-up. Choose Editable Text for paragraphs and lists, or Visual Layout to embed page frames.',
        'updated' => $d,
    ],
    'convert/pdf-to-powerpoint' => [
        'title' => 'PDF to PPTX Converter Free | Formnexa',
        'description' => 'Convert PDF to PowerPoint (.pptx) for free. Keep charts and layout as slide images, or turn selectable text into editable titles and bullets.',
        'updated' => '2026-12-08',
    ],
    'convert/pdf-to-excel' => [
        'title' => 'PDF to Excel Converter – Free PDF to XLSX | Formnexa',
        'description' => 'Convert PDF tables to Excel. Combine rows into one XLSX sheet or keep each page separate, then check your totals against the PDF.',
        'updated' => '2026-12-21',
    ],
    'convert/pdf-to-pdfa' => [
        'title' => 'PDF to PDF/A Converter – Free Archive PDF | Formnexa',
        'description' => 'Convert standard PDF to PDF/A for long-term digital archiving and compliance. Free, fast and ISO-standard compliant with zero watermark.',
        'updated' => $d,
    ],

    // ---------- Blog & Legal ----------
    'blog' => [
        'title' => 'Document, Resume & PDF Guides Blog | Formnexa',
        'description' => 'Practical guides on invoice formats, ATS resumes, PDF conversion workflows, and small-business billing templates with expert best practices.',
        'updated' => $d,
    ],
    'privacy' => [
        'title' => 'Privacy Policy | Formnexa',
        'description' => 'Learn how Formnexa handles document drafts, file conversions, and account data with strict privacy-first protections and no third-party tracking.',
        'updated' => $d,
    ],
    'terms' => [
        'title' => 'Terms of Service | Formnexa',
        'description' => 'Review Formnexa Terms of Service covering free invoice generation, ATS resume building, and online PDF conversion tools with fair usage terms.',
        'updated' => $d,
    ],
    'contact' => [
        'title' => 'Contact Us | Formnexa - Support & Inquiries',
        'description' => 'Get in touch with the Formnexa team. Submit questions about our free invoice maker, ATS resume builder, or PDF conversion tools anytime.',
        'updated' => $d,
    ],

    // ---------- Keep out of Google & Sitemap ----------
    'login' => [
        'title' => 'Log in | Formnexa',
        'description' => 'Log in to Formnexa to access your saved invoices and resumes.',
        'robots' => 'noindex,follow',
        'updated' => $d,
    ],
    'signup' => [
        'title' => 'Sign up | Formnexa',
        'description' => 'Create a free Formnexa account to save your billing and CV history.',
        'robots' => 'noindex,follow',
        'updated' => $d,
    ],
    'verify-otp' => [
        'title' => 'Verify Email Code | Formnexa',
        'description' => 'Enter your 6-digit email verification code to activate your Formnexa account.',
        'robots' => 'noindex,nofollow',
        'updated' => $d,
    ],
    'forgot-password' => [
        'title' => 'Forgot Password | Formnexa',
        'description' => 'Request a 6-digit verification code to reset your Formnexa password.',
        'robots' => 'noindex,nofollow',
        'updated' => $d,
    ],
    'reset-password' => [
        'title' => 'Reset Password | Formnexa',
        'description' => 'Verify your email code and set a new password for your Formnexa account.',
        'robots' => 'noindex,nofollow',
        'updated' => $d,
    ],
    'account/password' => [
        'title' => 'Account Security & Password | Formnexa',
        'description' => 'Update your Formnexa account password and security settings.',
        'robots' => 'noindex,nofollow',
        'updated' => $d,
    ],
    'history' => [
        'title' => 'Document History | Formnexa',
        'description' => 'Manage your saved invoices, quotes, and resumes in Formnexa.',
        'robots' => 'noindex,nofollow',
        'updated' => $d,
    ],
    'blog-studio' => [
        'title' => 'Blog Studio | Formnexa',
        'description' => 'Create and manage Formnexa SEO articles.',
        'robots' => 'noindex,nofollow',
        'updated' => $d,
    ],
    'admin' => [
        'title' => 'Admin Dashboard | Formnexa',
        'description' => 'Manage Formnexa blogs, invoices, resumes, users, and SEO.',
        'robots' => 'noindex,nofollow',
        'updated' => $d,
    ],
    'about' => [
        'title' => 'About Formnexa (Draft) | Formnexa',
        'description' => 'Draft overview of Formnexa free online invoice, ATS resume, and PDF tools. Confirm operator details before publishing.',
        'robots' => 'noindex,nofollow',
        'updated' => $d,
    ],
    'how-we-handle-your-files' => [
        'title' => 'How Formnexa Handles Your Files | Formnexa',
        'description' => 'Plain-language summary of how Formnexa handles uploaded PDFs, Word documents, and resumes.',
        'robots' => 'noindex,nofollow',
        'updated' => $d,
    ],
];
