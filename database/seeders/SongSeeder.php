<?php

namespace Database\Seeders;

use App\Models\Song;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SongSeeder extends Seeder
{
    public function run(): void
    {
        // Tắt foreign key để truncate không lỗi
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Xóa dữ liệu cũ
        Song::truncate();

        $songs = [
            // Pop songs
            [
                'title' => 'Shape of You',
                'artist' => 'Ed Sheeran',
                'album' => '÷ (Divide)',
                'category_id' => 1,
                'is_active' => 1,
                'image' => null,
            ],
            [
                'title' => 'Someone You Loved',
                'artist' => 'Lewis Capaldi',
                'album' => 'Divinely Uninspired to a Hellish Extent',
                'category_id' => 1,
                'is_active' => 1,
                'image' => null,
            ],
            [
                'title' => 'Watermelon Sugar',
                'artist' => 'Harry Styles',
                'album' => 'Fine Line',
                'category_id' => 1,
                'is_active' => 1,
                'image' => null,
            ],
            [
                'title' => 'Levitating',
                'artist' => 'Dua Lipa',
                'album' => 'Future Nostalgia',
                'category_id' => 1,
                'is_active' => 1,
                'image' => null,
            ],
            
            // Rock songs
            [
                'title' => 'Bohemian Rhapsody',
                'artist' => 'Queen',
                'album' => 'A Night at the Opera',
                'category_id' => 2,
                'is_active' => 1,
                'image' => null,
            ],
            [
                'title' => 'Hotel California',
                'artist' => 'Eagles',
                'album' => 'Hotel California',
                'category_id' => 2,
                'is_active' => 1,
                'image' => null,
            ],
            
            // Electronic songs
            [
                'title' => 'Blinding Lights',
                'artist' => 'The Weeknd',
                'album' => 'After Hours',
                'category_id' => 7,
                'is_active' => 1,
                'image' => null,
            ],
            [
                'title' => 'Closer',
                'artist' => 'The Chainsmokers ft. Halsey',
                'album' => 'Collage',
                'category_id' => 7,
                'is_active' => 1,
                'image' => null,
            ],
            
            // Hip Hop songs
            [
                'title' => 'Industry Baby',
                'artist' => 'Lil Nas X ft. Jack Harlow',
                'album' => 'MONTERO',
                'category_id' => 6,
                'is_active' => 1,
                'image' => null,
            ],
            [
                'title' => 'Good 4 U',
                'artist' => 'Olivia Rodrigo',
                'album' => 'SOUR',
                'category_id' => 1,
                'is_active' => 1,
                'image' => null,
            ],
            
            // Vietnamese songs
            [
                'title' => 'Lạc Trôi',
                'artist' => 'Sơn Tùng M-TP',
                'album' => 'Lạc Trôi',
                'category_id' => 1,
                'is_active' => 1,
                'image' => null,
            ],
            [
                'title' => 'Tháng Tư Là Lời Nói Dối Của Em',
                'artist' => 'Hà Anh Tuấn',
                'album' => 'Acoustic',
                'category_id' => 3,
                'is_active' => 1,
                'image' => null,
            ],
            [
                'title' => 'Chúng Ta Của Hiện Tại',
                'artist' => 'Sơn Tùng M-TP',
                'album' => 'Sky Tour',
                'category_id' => 1,
                'is_active' => 1,
                'image' => null,
            ],
            [
                'title' => 'Anh Ơi Ở Lại',
                'artist' => 'Chi Pu',
                'album' => 'Single',
                'category_id' => 1,
                'is_active' => 1,
                'image' => null,
            ],
            [
                'title' => 'Đừng Như Thói Quen',
                'artist' => 'Jaykii',
                'album' => 'Single',
                'category_id' => 3,
                'is_active' => 1,
                'image' => null,
            ],
        ];

        foreach ($songs as $song) {
            Song::create($song);
        }

        // Bật lại foreign key
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}