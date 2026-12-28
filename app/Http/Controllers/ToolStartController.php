<?php

namespace App\Http\Controllers;

use App\Support\ConverterCatalog;
use Illuminate\Http\Response;

class ToolStartController
{
    public function __invoke(string $tool): Response
    {
        $allowed = [
            'resume-builder', 'ats-resume-checker', 'ats-resume-converter',
            'resignation-letter-generator', 'paystub-generator', 'salary-slip-generator',
            'fpsc-photo-resizer', 'notice-period-calculator', 'resume-pdf-compressor',
            ...array_column(InvoiceController::$generators, 'slug'),
            ...array_column(ConverterCatalog::all(), 'slug'),
        ];
        abort_unless(in_array($tool, $allowed, true), 404);

        return response('', 200);
    }
}
