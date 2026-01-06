<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        $user = User::factory()->create([
            'name' => 'Admin Penulis',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'), // password default
            'bio' => 'Penulis senior di portal berita ini.',
            'phone' => '081234567890',
            'usertype' => 'admin',
        ]);

        // Create Categories
        $categories = [
            ['name' => 'Teknologi', 'slug' => 'teknologi'],
            ['name' => 'Olahraga', 'slug' => 'olahraga'],
            ['name' => 'Politik', 'slug' => 'politik'],
            ['name' => 'Hiburan', 'slug' => 'hiburan'],
            ['name' => 'Kesehatan', 'slug' => 'kesehatan'],
        ];

        foreach ($categories as $cat) {
            \App\Models\Category::create($cat);
        }

        // Create Tags
        $tagsData = ['Viral', 'Terkini', 'Hot', 'Exclusive', 'Trending'];
        $tags = [];
        foreach ($tagsData as $t) {
            $tags[] = \App\Models\Tag::create([
                'name' => $t,
                'slug' => \Illuminate\Support\Str::slug($t)
            ]);
        }

        // Create News
        $cats = \App\Models\Category::all();
        
        for ($i = 1; $i <= 10; $i++) {
            $news = \App\Models\News::create([
                'user_id' => $user->id,
                'category_id' => $cats->random()->id,
                'title' => 'Berita Contoh Judul ' . $i,
                'slug' => 'berita-contoh-judul-' . $i,
                'content' => 'Ini adalah isi berita contoh yang ke-' . $i . '. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.',
                'published_at' => now(),
                'image' => 'https://picsum.photos/seed/' . $i . '/800/600',
            ]);

            // Attach random tags
            $news->tags()->attach(collect($tags)->random(2)->pluck('id'));
        }
    }
}
