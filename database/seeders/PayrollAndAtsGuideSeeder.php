<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;

class PayrollAndAtsGuideSeeder extends BlogPostSeeder
{
    public function run(): void
    {
        DB::transaction(fn () => $this->seedPosts([
            'how-to-create-pay-stubs-for-employees',
            'what-is-an-ats-based-resume-guide',
        ], require __DIR__ . '/data/paystub_posts.php'));
    }
}
