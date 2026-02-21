<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ShopSeeder extends Seeder
{
    public function run(): void
    {
        // ── Top-level (parent) categories ────────────────────────────────
        $parentLongShirts = Category::create([
            'name' => 'Сорочки з довгим рукавом',
            'slug' => 'sorochky-z-dovhym-rukavom',
            'description' => 'Весь асортимент чоловічих та дитячих сорочок',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $parentShortShirts = Category::create([
            'name' => 'Сорочки з коротким рукавом',
            'slug' => 'sorochky-z-korotkym-rukavom',
            'description' => 'Весь асортимент чоловічих та дитячих сорочок',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $parentKidsShirts = Category::create([
            'name' => 'Дитячі сорочки',
            'slug' => 'dityachi-sorochky',
            'description' => 'Весь асортимент чоловічих та дитячих сорочок',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $parentTshirts = Category::create([
            'name' => 'Футболки',
            'slug' => 'futbolky',
            'description' => 'Чоловічі футболки на будь-який смак',
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $parentSweatshirts = Category::create([
            'name' => 'Батники та светри',
            'slug' => 'batnyky-ta-svetry',
            'description' => "Чоловічі батники, кофти та в'язані светри",
            'is_active' => true,
            'sort_order' => 3,
        ]);

        $parentSale = Category::create([
            'name' => 'Акції',
            'slug' => 'aktsii',
            'description' => 'Спеціальні пропозиції та розпродаж',
            'is_active' => true,
            'sort_order' => 4,
        ]);

        // ── Subcategories from the JSON list ─────────────────────────────
        $longSleeve = Category::create([
            'parent_id' => $parentLongShirts->id,
            'name' => 'Сорочки з довгим рукавом',
            'slug' => 'sorochky-z-dovhym-rukavom',
            'description' => 'Класичні та повсякденні сорочки з довгим рукавом',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $shortSleeve = Category::create([
            'parent_id' => $parentLongShirts->id,
            'name' => 'Чоловічі сорочки з коротким рукавом',
            'slug' => 'cholovichi-sorochky-z-korotkymy-rukavom',
            'description' => 'Легкі сорочки з коротким рукавом для теплої пори року',
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $polo = Category::create([
            'parent_id' => $parentLongShirts->id,
            'name' => 'Поло',
            'slug' => 'polo',
            'description' => 'Сорочки-поло для будь-якого приводу',
            'is_active' => true,
            'sort_order' => 3,
        ]);

        $warmShirts = Category::create([
            'parent_id' => $parentLongShirts->id,
            'name' => 'Тепла чоловіча сорочка',
            'slug' => 'tepla-cholovicha-sorochka',
            'description' => 'Фланелеві та утеплені сорочки для холодного сезону',
            'is_active' => true,
            'sort_order' => 4,
        ]);

        $kidsShirts = Category::create([
            'parent_id' => $parentLongShirts->id,
            'name' => 'Дитячі сорочки',
            'slug' => 'dytyachi-sorochky',
            'description' => 'Сорочки для дітей усіх вікових груп',
            'is_active' => true,
            'sort_order' => 5,
        ]);

        $mensTshirts = Category::create([
            'parent_id' => $parentTshirts->id,
            'name' => 'Чоловічі футболки',
            'slug' => 'cholovichi-futbolky',
            'description' => 'Базові та принтовані чоловічі футболки',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $mensSweatshirts = Category::create([
            'parent_id' => $parentSweatshirts->id,
            'name' => 'Чоловічі батники, кофти та светри',
            'slug' => 'cholovichi-batnyky-kofty-svetry',
            'description' => 'Тепкий та стильний верхній одяг для чоловіків',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $sale = Category::create([
            'parent_id' => $parentSale->id,
            'name' => 'Розпродаж',
            'slug' => 'rozprodazh',
            'description' => 'Товари зі знижкою — встигніть купити за вигідною ціною',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        // ── Products assigned to subcategories ───────────────────────────
        $products = [
            // Сорочки з довгим рукавом
            [
                'category_id' => $longSleeve->id,
                'name' => 'Біла класична сорочка',
                'slug' => 'bila-klasychna-sorochka',
                'description' => '<p>Елегантна біла сорочка для офісу та урочистих подій. Тканина преміум-класу.</p>',
                'price' => 149900,
                'stock' => 15,
                'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
                'is_featured' => true,
            ],
            [
                'category_id' => $longSleeve->id,
                'name' => 'Чорна сорочка оксфорд',
                'slug' => 'chorna-sorochka-oxford',
                'description' => '<p>Стильна чорна сорочка з тканини оксфорд. Ідеальна для ділових зустрічей.</p>',
                'price' => 159900,
                'stock' => 12,
                'sizes' => ['S', 'M', 'L', 'XL'],
                'is_featured' => false,
            ],
            // Чоловічі сорочки з коротким рукавом
            [
                'category_id' => $shortSleeve->id,
                'name' => 'Синя джинсова сорочка',
                'slug' => 'synia-dzhynsova-sorochka',
                'description' => '<p>Стильна джинсова сорочка для повсякденного образу. Підходить під джинси та chinos.</p>',
                'price' => 129900,
                'stock' => 18,
                'sizes' => ['S', 'M', 'L', 'XL'],
                'is_featured' => false,
            ],
            [
                'category_id' => $shortSleeve->id,
                'name' => 'Гавайська сорочка з принтом',
                'slug' => 'havajska-sorochka-z-pryntom',
                'description' => '<p>Яскрава гавайська сорочка — для пляжу, відпочинку і доброго настрою.</p>',
                'price' => 99900,
                'stock' => 20,
                'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
                'is_featured' => true,
            ],
            // Поло
            [
                'category_id' => $polo->id,
                'name' => 'Поло класичне біле',
                'slug' => 'polo-klasychne-bile',
                'description' => '<p>Класичне поло білого кольору з вишитим логотипом. Ідеально для casual-офісу.</p>',
                'price' => 99900,
                'stock' => 30,
                'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
                'is_featured' => true,
            ],
            [
                'category_id' => $polo->id,
                'name' => 'Поло темно-синє',
                'slug' => 'polo-temno-syne',
                'description' => '<p>Стильне поло темно-синього кольору. Якісна трикотажна тканина піке.</p>',
                'price' => 109900,
                'stock' => 22,
                'sizes' => ['S', 'M', 'L', 'XL'],
                'is_featured' => false,
            ],
            [
                'category_id' => $polo->id,
                'name' => 'Поло з вишивкою',
                'slug' => 'polo-z-vyshyvkoyu',
                'description' => '<p>Ексклюзивне поло з ручною вишивкою українських мотивів.</p>',
                'price' => 159900,
                'stock' => 5,
                'sizes' => ['S', 'M', 'L', 'XL'],
                'is_featured' => false,
            ],
            // Тепла чоловіча сорочка
            [
                'category_id' => $warmShirts->id,
                'name' => 'Сорочка у клітинку фланелева',
                'slug' => 'sorochka-u-klitnku-flaneleva',
                'description' => '<p>Тепла фланелева сорочка у клітинку. Ідеальна для прохолодної погоди.</p>',
                'price' => 139900,
                'stock' => 12,
                'sizes' => ['M', 'L', 'XL', 'XXL'],
                'is_featured' => false,
            ],
            // Чоловічі футболки
            [
                'category_id' => $mensTshirts->id,
                'name' => 'Біла базова футболка',
                'slug' => 'bila-bazova-futbolka',
                'description' => '<p>Класична біла футболка з якісного бавовняного трикотажу. Ідеальна для повсякденного носіння.</p>',
                'price' => 59900,
                'stock' => 50,
                'sizes' => ['XS', 'S', 'M', 'L', 'XL', 'XXL'],
                'is_featured' => true,
            ],
            [
                'category_id' => $mensTshirts->id,
                'name' => 'Чорна оверсайз футболка',
                'slug' => 'chorna-oversajz-futbolka',
                'description' => '<p>Стильна оверсайз футболка чорного кольору. Вільний крій забезпечує комфорт протягом усього дня.</p>',
                'price' => 79900,
                'stock' => 35,
                'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
                'is_featured' => true,
            ],
            [
                'category_id' => $mensTshirts->id,
                'name' => 'Футболка з принтом "Київ"',
                'slug' => 'futbolka-z-pryntom-kyiv',
                'description' => '<p>Патріотична футболка з авторським принтом міста Київ.</p>',
                'price' => 89900,
                'stock' => 20,
                'sizes' => ['S', 'M', 'L', 'XL'],
                'is_featured' => true,
            ],
            [
                'category_id' => $mensTshirts->id,
                'name' => 'Смугаста футболка морської тематики',
                'slug' => 'smugasta-futbolka',
                'description' => '<p>Класична футболка у морській смужку. Легка та дихаюча тканина.</p>',
                'price' => 69900,
                'stock' => 25,
                'sizes' => ['XS', 'S', 'M', 'L', 'XL'],
                'is_featured' => false,
            ],
            // Батники, кофти та светри
            [
                'category_id' => $mensSweatshirts->id,
                'name' => 'Сірий базовий світшот',
                'slug' => 'siryj-bazovyj-svitshot',
                'description' => '<p>М\'який та теплий світшот сірого кольору. Флісова підкладка забезпечує комфорт.</p>',
                'price' => 179900,
                'stock' => 20,
                'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
                'is_featured' => true,
            ],
            [
                'category_id' => $mensSweatshirts->id,
                'name' => 'Чорний худі з капюшоном',
                'slug' => 'chornyj-khudi-z-kapyushonom',
                'description' => '<p>Класичний чорний худі з великим капюшоном. Кенгуру-кишеня спереду.</p>',
                'price' => 199900,
                'stock' => 15,
                'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
                'is_featured' => true,
            ],
            [
                'category_id' => $mensSweatshirts->id,
                'name' => 'Світшот з написом "Слава Україні"',
                'slug' => 'svitshot-slava-ukraini',
                'description' => '<p>Патріотичний світшот з написом. Якісний принт, що не вицвітає після прання.</p>',
                'price' => 189900,
                'stock' => 25,
                'sizes' => ['S', 'M', 'L', 'XL'],
                'is_featured' => false,
            ],
            // Розпродаж
            [
                'category_id' => $sale->id,
                'name' => 'Біла сорочка — розпродаж',
                'slug' => 'bila-sorochka-rozprodazh',
                'description' => '<p>Залишки колекції за зниженою ціною. Встигніть до закінчення запасів.</p>',
                'price' => 79900,
                'stock' => 8,
                'sizes' => ['M', 'L', 'XL'],
                'is_featured' => false,
            ],
        ];

        foreach ($products as $productData) {
            Product::create(array_merge($productData, ['is_active' => true]));
        }
    }
}
