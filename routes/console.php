<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('seo:sitemap')->daily();
Schedule::call(function () {
    \Illuminate\Support\Facades\DB::table('usage_events')
        ->where('day', '<', now('Asia/Karachi')->subDays(29)->toDateString())->delete();
})->daily();
