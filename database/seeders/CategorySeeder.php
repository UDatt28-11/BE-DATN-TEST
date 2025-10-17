<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Tắt kiểm tra khóa ngoại
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Xóa toàn bộ dữ liệu cũ trong bảng categories
        Category::truncate();

        // Thêm dữ liệu mẫu
        $categories = [
            ['name' => 'Pop'],
            ['name' => 'Rock'],
            ['name' => 'Ballad'],
            ['name' => 'EDM'],
            ['name' => 'Rap'],
            ['name' => 'Hip Hop'],
            ['name' => 'Electronic'],
            ['name' => 'Jazz'],
            ['name' => 'R&B'],
            ['name' => 'Country'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Bật lại kiểm tra khóa ngoại
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}