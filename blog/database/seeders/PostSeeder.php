<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;

class PostSeeder extends Seeder
{
    // Ejecuta el seeder
    public function run(): void
    {
        // Genera 50 posts usando la factory
        Post::factory()->count(50)->create();
    }
}
