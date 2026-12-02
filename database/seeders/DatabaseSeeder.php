<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\BlogComment;
use App\Models\Category;
use App\Models\Portfolio;
use App\Models\Technology;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Mengisi tabel technologies
        $techNames = ['Laravel', 'PHP', 'MySQL', 'Bootstrap', 'JavaScript', 'HTML & CSS'];
        $technologies = collect($techNames)->map(function ($name) {
            return Technology::create([
                'name' => $name,
            ]);
        });

        // 2. Mengisi tabel categories
        $categoryNames = ['Web Development', 'UI/UX Design', 'Database & Backend', 'Tech Tips'];
        $categories = collect($categoryNames)->map(function ($name) {
            return Category::create([
                'name' => $name,
                'slug' => Str::slug($name),
            ]);
        });

        // 3. Mengisi 15 portfolios + tabel pivot portfolio_technologies
        Portfolio::factory(15)->create()->each(function ($portfolio) use ($technologies) {
            $randomTechIds = $technologies->random(rand(1, 3))->pluck('id');
            $portfolio->technologies()->attach($randomTechIds);
        });

        // 4. Mengisi 25 blogs + tabel blog_comments dengan jumlah komentar acak tiap artikel
        Blog::factory(25)
            ->recycle($categories)
            ->create()
            ->each(function ($blog) {
                BlogComment::factory(rand(1, 6))->create([
                    'blog_id' => $blog->id,
                ]);
            });
    }
}