<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Tiểu thuyết',
            'Kinh doanh',
            'Tâm lý',
            'Kỹ năng sống',
            'Lập trình',
            'Ngoại ngữ',
            'Sách thiếu nhi',
            'Học thuật',
            'Trinh thám',
            'Khoa học'
        ];

        foreach ($categories as $name) {
            Category::create([
                'name' => $name,
                'slug' => \Str::slug($name)
            ]);
        }
    }
}
