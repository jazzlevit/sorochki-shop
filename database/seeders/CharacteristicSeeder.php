<?php

namespace Database\Seeders;

use App\Models\Characteristic;
use Illuminate\Database\Seeder;

class CharacteristicSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'key' => 'brand',
                'label' => 'Бренд',
                'sort_order' => 1,
                'values' => ['Paul Smith', 'Hugo Boss', 'Armani', 'H&M', 'Zara', 'Reserved', 'Наш бренд'],
            ],
            [
                'key' => 'country',
                'label' => 'Країна виробник',
                'sort_order' => 2,
                'values' => ['Туреччина', 'Польща', 'Україна', 'Китай', 'Бангладеш', 'В\'єтнам'],
            ],
            [
                'key' => 'product_type',
                'label' => 'Вид виробу',
                'sort_order' => 3,
                'values' => ['Сорочка', 'Поло', 'Футболка', 'Светр', 'Батнік', 'Кофта'],
            ],
            [
                'key' => 'fit',
                'label' => 'Силует',
                'sort_order' => 4,
                'values' => ['Прямий', 'Приталений', 'Вільний', 'Оверсайз'],
            ],
            [
                'key' => 'collar_type',
                'label' => 'Фасон вирізу горловини',
                'sort_order' => 5,
                'values' => ['Класичний комір', 'Комір-поло', 'Стійка', 'Без коміра', 'Мао'],
            ],
            [
                'key' => 'sleeve_type',
                'label' => 'Тип сорочкового коміра',
                'sort_order' => 6,
                'values' => ['Довгий рукав', 'Короткий рукав', 'Рукав 3/4', 'Без рукавів'],
            ],
            [
                'key' => 'closure',
                'label' => 'Застібка',
                'sort_order' => 7,
                'values' => ['Гудзики', 'Кнопки', 'Блискавка', 'Без застібки', 'Часткова блискавка'],
            ],
            [
                'key' => 'fabric_type',
                'label' => 'Тип тканини',
                'sort_order' => 8,
                'values' => ['Бавовна', 'Льон', 'Стретч', 'Флanel', 'Шовк', 'Синтетика', 'Змішана'],
            ],
            [
                'key' => 'style',
                'label' => 'Стиль',
                'sort_order' => 9,
                'values' => ['Casual', 'Business', 'Sport', 'Classic', 'Smart Casual'],
            ],
            [
                'key' => 'color',
                'label' => 'Колір',
                'sort_order' => 10,
                'values' => ['Білий', 'Чорний', 'Синій', 'Блакитний', 'Сірий', 'Зелений', 'Червоний', 'Бежевий', 'Різні кольори'],
            ],
            [
                'key' => 'pattern',
                'label' => 'Візерунки і принти',
                'sort_order' => 11,
                'values' => ['Однотонний', 'Смужка', 'Клітинка', 'Абстрактний принт', 'Квітковий', 'Геометричний'],
            ],
        ];

        foreach ($data as $item) {
            $char = Characteristic::create([
                'key' => $item['key'],
                'label' => $item['label'],
                'sort_order' => $item['sort_order'],
            ]);

            foreach ($item['values'] as $i => $value) {
                $char->values()->create([
                    'value' => $value,
                    'sort_order' => $i,
                ]);
            }
        }
    }
}
