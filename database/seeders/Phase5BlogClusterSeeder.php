<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use App\Support\ResumeCatalog;
use Illuminate\Database\Seeder;

class Phase5BlogClusterSeeder extends Seeder
{
    /**
     * Seed the 12 Phase 5 cluster posts across ATS, Resignation, and Paystub/Salary Slip topics.
     * Seeded as published (is_published = true).
     */
    public function run(): void
    {
        $posts = array_merge(
            require __DIR__ . '/data/ats_posts.php',
            require __DIR__ . '/data/resignation_posts.php',
            require __DIR__ . '/data/paystub_posts.php'
        );

        $templateCount = (string) count(ResumeCatalog::templates());

        foreach ($posts as $post) {
            $post['content'] = str_replace('__TEMPLATE_COUNT__', $templateCount, $post['content']);

            $existing = BlogPost::where('slug', $post['slug'])->first();
            if ($existing && $existing->published_at !== null) {
                unset($post['published_at']);
            }

            BlogPost::updateOrCreate(
                ['slug' => $post['slug']],
                $post
            );
        }
    }
}
