<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Category;
use App\Models\Author;
use App\Models\Publisher;
use Str;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 50; $i++) {

            $title = "Sách mẫu số $i";

            Book::create([
                'category_id' => Category::inRandomOrder()->first()->id,
                'author_id' => Author::inRandomOrder()->first()->id,
                'publisher_id' => Publisher::inRandomOrder()->first()->id,
                'title' => $title,
                'slug' => Str::slug($title) . '-' . $i,
                'price' => rand(50000, 200000),
                'sale_price' => rand(30000, 100000),
                'quantity' => rand(5, 130),
                'description' => 'Mô tả ngẫu nhiên cho sách ' . $i,
                'cover_image' => 'noimage.jpg'
            ]);
        }
    }
}
