<?php
namespace Database\Seeders;
use App\Models\BlogPost;
use Illuminate\Database\Seeder;
class TrafficRecoverySeeder extends Seeder
{
    public function run(): void
    {
        $posts = require database_path('seeders/data/paystub_posts.php');
        foreach ($posts as $post) {
            if ($post['slug'] !== 'how-to-create-pay-stubs-for-employees') continue;
            $existing = BlogPost::where('slug', $post['slug'])->first();
            if ($existing) $post['published_at'] = $existing->published_at;
            BlogPost::updateOrCreate(['slug' => $post['slug']], $post);
        }
    }
}
