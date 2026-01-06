<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Author;

class AuthorSeeder extends Seeder
{
    public function run(): void
    {
        $authors = [
            'Nguyễn Nhật Ánh',
            'Haruki Murakami',
            'J.K. Rowling',
            'Stephen King',
            'Paulo Coelho'
        ];

        foreach ($authors as $name) {
            Author::create([
                'name' => $name
            ]);
        }
    }
}
