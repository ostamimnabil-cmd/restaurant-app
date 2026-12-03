<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // غيّر كلمة المرور بعد أول دخول
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'المدير', 'password' => Hash::make('password')]
        );

        $menu = [
            'مقبلات' => [
                ['حمص بالطحينة', 'حمص كريمي مع زيت زيتون وبهارات', 14, 'dishes/hummus.jpg'],
                ['متبل', 'باذنجان مشوي مع الطحينة والثوم', 16, 'dishes/mutabbal.jpg'],
                ['سمبوسة', 'محشوة باللحم والبصل', 12, 'dishes/sambousek.jpg'],
            ],
            'أطباق رئيسية' => [
                ['كبسة لحم', 'أرز بسمتي مع لحم طري وبهارات الكبسة', 48, 'dishes/kabsa.jpg'],
                ['مشاوي مشكلة', 'تشكيلة من الشواء على الفحم', 65, 'dishes/mixed-grill.jpg'],
                ['سمك مقلي', 'سمك طازج مع أرز وسلطة', 52, 'dishes/fried-fish.jpg'],
            ],
            'حلويات' => [
                ['كنافة', 'بالجبن الطازج والقطر', 22, 'dishes/kunafa.jpg'],
                ['أم علي', 'حلوى ساخنة بالمكسرات والزبيب', 18, 'dishes/umm-ali.jpg'],
            ],
        ];

        foreach ($menu as $categoryName => $dishes) {
            $category = Category::firstOrCreate(['name' => $categoryName]);
            foreach ($dishes as [$name, $description, $price, $image]) {
                $category->dishes()->updateOrCreate(
                    ['name' => $name],
                    ['description' => $description, 'price' => $price, 'image' => $image, 'is_available' => true]
                );
            }
        }
    }
}
