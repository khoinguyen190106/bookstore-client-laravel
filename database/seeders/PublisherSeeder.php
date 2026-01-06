<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Publisher;

class PublisherSeeder extends Seeder
{
    public function run(): void
    {
        $publishers = [
            'NXB Trẻ',
            'NXB Kim Đồng',
            'NXB Hà Nội',
            'NXB Lao Động',
            'NXB Thế Giới'
        ];

        foreach ($publishers as $name) {
            Publisher::create([
                'name' => $name
            ]);
        }
    }
}
