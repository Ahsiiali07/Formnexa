<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ActivateBlogPostsSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $inactive = BlogPost::where('is_published', false);

            (clone $inactive)->whereNull('published_at')->update([
                'is_published' => true,
                'published_at' => now(),
            ]);

            $inactive->update(['is_published' => true]);
        });
    }
}
