<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;

class SearchGrowthBlogSeeder extends BlogPostSeeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $this->seedPosts([
                'convert-pdf-to-editable-word-without-losing-formatting',
                'convert-cv-to-ats-format-free-guide',
                'how-to-convert-pdf-to-powerpoint',
                'cv-format-for-jobs-in-pakistan-guide',
            ]);

            $this->call(ActivateBlogPostsSeeder::class);
        });
    }
}
