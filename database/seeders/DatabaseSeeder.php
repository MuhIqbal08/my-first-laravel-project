<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        // Manual
        // User::create([
        //     'name' => 'Muhammad Iqbal',
        //     'username' => 'iqbal',
        //     'email' => '6Tt4n@example.com',
        //     'email_verified_at' => now(),
        //     'password' => Hash::make('password'),
        //     'remember_token' => Str::random(10),
        // ]);

        // Category::create([
        //     'name' => 'Web Programming',
        //     'slug' => 'web-programming'
        // ]);

        // Post::create([
        //     'title' => 'Belajar Laravel',
        //     'author_id' => 1,
        //     'category_id' => 1,
        //     'slug' => 'belajar-laravel',
        //     'body' => 'If you have models that share a common relationship with another model, you may use the recycle method to ensure a single instance of the related model is recycled for all of the relationships created by the factory.',
        // ]);

        $this->call([
            CategorySeeder::class,
            UserSeeder::class
        ]);

        Post::factory(100)->recycle([
            Category::all(),
            User::all()
        ])->create();
    }
}
