<?php

return [
    'site_name' => 'Formnexa',
    'locale' => 'en_US',
    'twitter' => null, // Set to '@formnexa' when active
    'default_image' => 'images/og/default.jpg', // 1200x630 px
    'defaults' => [
        'title' => 'Free Invoice Maker, ATS Resume Builder & PDF Tools | Formnexa',
        'description' => 'Create invoices, build ATS-friendly resumes and convert PDF to Word online. ' . count(\App\Http\Controllers\InvoiceController::$generators) . ' business document tools and ' . count(\App\Support\ConverterCatalog::all()) . ' PDF converters. Free, no watermark.',
        'robots' => 'index,follow,max-image-preview:large',
        'type' => 'website',
    ],
];
