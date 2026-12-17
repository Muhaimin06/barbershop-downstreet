<?php

namespace Database\Seeders;

use App\Models\HaircutModel;
use Illuminate\Database\Seeder;

class HaircutModelSeeder extends Seeder
{
    public function run(): void
    {
        $models = [
            [
                'model_name' => 'Low Fade',
                'description' => 'Model potongan rambut dengan gradasi rendah di bagian samping.',
                'image_path' => null,
                'is_active' => true,
            ],
            [
                'model_name' => 'Mid Fade',
                'description' => 'Model potongan rambut dengan gradasi sedang.',
                'image_path' => null,
                'is_active' => true,
            ],
            [
                'model_name' => 'High Fade',
                'description' => 'Model potongan rambut dengan gradasi tinggi di bagian samping.',
                'image_path' => null,
                'is_active' => true,
            ],
            [
                'model_name' => 'Taper Fade',
                'description' => 'Model potongan rambut dengan gradasi halus pada bagian samping dan belakang.',
                'image_path' => null,
                'is_active' => true,
            ],
            [
                'model_name' => 'Comma Hair',
                'description' => 'Model rambut dengan poni melengkung menyerupai tanda koma.',
                'image_path' => null,
                'is_active' => true,
            ],
            [
                'model_name' => 'Fresh Crop',
                'description' => 'Model rambut pendek dengan tekstur pada bagian atas.',
                'image_path' => null,
                'is_active' => true,
            ],
            [
                'model_name' => 'Buzz Cut',
                'description' => 'Model rambut pendek dengan panjang relatif merata.',
                'image_path' => null,
                'is_active' => true,
            ],
            [
                'model_name' => 'Brush Fade',
                'description' => 'Model rambut dengan bagian atas ditata bertekstur dan samping bergradasi.',
                'image_path' => null,
                'is_active' => true,
            ],
            [
                'model_name' => 'Mohawk',
                'description' => 'Model rambut dengan bagian tengah lebih panjang daripada sisi samping.',
                'image_path' => null,
                'is_active' => true,
            ],
            [
                'model_name' => 'Warrior Cut',
                'description' => 'Model potongan rambut bergaya tegas dan berkarakter.',
                'image_path' => null,
                'is_active' => true,
            ],
        ];

        foreach ($models as $item) {
            HaircutModel::updateOrCreate(
                ['model_name' => $item['model_name']],
                $item
            );
        }
    }
}
