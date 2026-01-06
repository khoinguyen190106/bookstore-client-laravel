<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Review;
use App\Models\User;
use App\Models\Book;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 20; $i++) {
            Review::create([
                'user_id' => User::inRandomOrder()->first()->id ?? 1,
                'book_id' => Book::inRandomOrder()->first()->id,
                'rating' => rand(3, 5),
                'comment' => 'Đánh giá mẫu ' . $i,
            ]);
        }
    }
}
