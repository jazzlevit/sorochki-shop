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
            'description' => 'У цій підгрупі Ви  можете знайти якісні сорочки з довгим рукавом від турецьких виробників за найнижчими цінами.
Сорочки різних моделей із довгим рукавом, різних кольорів: однотонні та з візерунком, у крапку або смужку.
Також для себе Ви можете підібрати виробника/фірму.
Сорочки продаються тільки гуртом, а саме: ростовка 1 моделі (як зазначено під кожною сорочкою окремо).
Вибирайте!!! Раді допомогти! ',
            'sort_order' => 1,
        ]);

        $parentShortShirts = Category::create([
            'name' => 'Сорочки з коротким рукавом',
            'slug' => 'sorochky-z-korotkym-rukavom',
            'description' => 'Весь асортимент чоловічих та дитячих сорочок',
            'sort_order' => 2,
        ]);

        $parentKidsShirts = Category::create([
            'name' => 'Дитячі сорочки',
            'slug' => 'dityachi-sorochky',
            'description' => 'Весь асортимент чоловічих та дитячих сорочок',
            'sort_order' => 3,
        ]);

        $parentTeplaShirts = Category::create([
            'name' => 'Тепла чоловіча сорочка',
            'slug' => 'tepla-cholovicha-sorochka',
            'description' => 'Якісна тепла сорочка від турецьких виробників за найнижчими цінами.',
            'sort_order' => 4,
        ]);

        $parentSweatshirts = Category::create([
            'name' => 'Чоловічі батники, кофти та светри',
            'slug' => 'cholivichi-batnyky-kofty-svetry',
            'description' => "Чоловічі батники, кофти та светри",
            'sort_order' => 5,
        ]);

        $parentSale = Category::create([
            'name' => 'Розпродаж',
            'slug' => 'rozprodazh',
            'description' => 'Спеціальні пропозиції та розпродаж',
            'sort_order' => 6,
        ]);

        $parentTshirts = Category::create([
            'name' => 'Чоловічі футболки',
            'slug' => 'cholivichi-futbolky',
            'description' => '',
            'sort_order' => 7,
        ]);

        // ── Subcategories from the JSON list ─────────────────────────────
            $longSub1 = Category::create([
                'parent_id' => $parentLongShirts->id,
                'name' => 'Приталена сорочка з коміром стійка',
                'slug' => 'pritalena-sorochka-z-komirm-stiyka',
                'description' => '',
                'sort_order' => 1,
            ]);
            $longSub2 = Category::create([
                'parent_id' => $parentLongShirts->id,
                'name' => 'Однотонні приталені сорочки з коміром',
                'slug' => 'odnotonni-pritaleni-sorochky-z-komirm',
                'description' => '',
                'sort_order' => 2,
            ]);
            $longSub3 = Category::create([
                'parent_id' => $parentLongShirts->id,
                'name' => 'Сорочки класичного крою',
                'slug' => 'sorochky-klassichnoho-kroju',
                'description' => '',
                'sort_order' => 3,
            ]);
            $longSub4 = Category::create([
                'parent_id' => $parentLongShirts->id,
                'name' => 'Приталена сорочка в клітку',
                'slug' => 'pritalena-sorochka-v-klitku',
                'description' => '',
                'sort_order' => 4,
            ]);
            $longSub5 = Category::create([
                'parent_id' => $parentLongShirts->id,
                'name' => 'Сорочки чоловічі батальні (велетні)',
                'slug' => 'sorochky-cholovichy-bataltni',
                'description' => '',
                'sort_order' => 5,
            ]);
            $longSub6 = Category::create([
                'parent_id' => $parentLongShirts->id,
                'name' => 'Сорочки батальні в клітку',
                'slug' => 'sorochky-batalni-v-klitku',
                'description' => '',
                'sort_order' => 6,
            ]);
            $longSub7 = Category::create([
                'parent_id' => $parentLongShirts->id,
                'name' => 'Супербатальні сорочки з довгим рукавом',
                'slug' => 'superbatalni-sorochky-z-dovhym-rukavom',
                'description' => '',
                'sort_order' => 7,
            ]);
            $longSub8 = Category::create([
                'parent_id' => $parentLongShirts->id,
                'name' => 'Приталена сорочка білого кольору та кольору айворі',
                'slug' => 'pritalena-sorochka-bilogo-kolyru-ta-kolyru-ayvory',
                'description' => '',
                'sort_order' => 8,
            ]);
            $longSub9 = Category::create([
                'parent_id' => $parentLongShirts->id,
                'name' => 'Чоловічі джинсові сорочки',
                'slug' => 'cholovichi-dzhynsovii-sorochky',
                'description' => '',
                'sort_order' => 9,
            ]);
            $longSub10 = Category::create([
                'parent_id' => $parentLongShirts->id,
                'name' => 'Сорочки з довгим рукавом - 100 % котон /льон',
                'slug' => 'sorochky-z-dovhym-rukavom-100-koton-lion',
                'description' => '',
                'sort_order' => 10,
            ]);
            $longSub11 = Category::create([
                'parent_id' => $parentLongShirts->id,
                'name' => 'Чоловіча вишиванка з довгим рукавом',
                'slug' => 'cholovichya-vyshivanka-z-dovhym-rukavom',
                'description' => '',
                'sort_order' => 11,
            ]);

            Category::create([
                'parent_id' => $parentShortShirts->id,
                'name' => 'Стрейчеві приталені сорочки з коротким рукавом на комір',
                'slug' => 'strejchevi-pritaleni-sorochky-z-korotkym-rukavom-na-komir',
                'description' => '',
                'sort_order' => 1,
            ]);
            Category::create([
                'parent_id' => $parentShortShirts->id,
                'name' => 'Приталена сорочка з коротким рукавом, стійка',
                'slug' => 'pritalena-sorochka-z-korotkym-rukavom-stiyka',
                'description' => '',
                'sort_order' => 2,
            ]);
            Category::create([
                'parent_id' => $parentShortShirts->id,
                'name' => 'Сорочка класичного крою з коротким рукавом',
                'slug' => 'sorochka-klassichnoho-kroju-z-korotkym-rukavom',
                'description' => '',
                'sort_order' => 3,
            ]);
            Category::create([
                'parent_id' => $parentShortShirts->id,
                'name' => 'Сорочка з коротким рукавом БАТАЛ',
                'slug' => 'sorochka-z-korotkym-rukavom-batal',
                'description' => '',
                'sort_order' => 4,
            ]);
            Category::create([
                'parent_id' => $parentShortShirts->id,
                'name' => 'Супербатальна сорочка з коротким рукавом',
                'slug' => 'superbatalyna-sorochka-z-korotkym-rukavom',
                'description' => '',
                'sort_order' => 5,
            ]);
            Category::create([
                'parent_id' => $parentShortShirts->id,
                'name' => 'Однотонна, біла та комбінована сорочка з коротким рукавом',
                'slug' => 'odnotonna-bila-ta-kombinyovana-sorochka-z-korotkym-rukavom',
                'description' => '',
                'sort_order' => 6,
            ]);
            Category::create([
                'parent_id' => $parentShortShirts->id,
                'name' => 'Сорочки у клітинку з коротким рукавом',
                'slug' => 'sorochky-u-klitnku-z-korotkym-rukavom',
                'description' => '',
                'sort_order' => 7,
            ]);
            Category::create([
                'parent_id' => $parentShortShirts->id,
                'name' => 'Джинсова сорочка з коротким рукавом',
                'slug' => 'djinsova-sorochka-z-korotkym-rukavom',
                'description' => '',
                'sort_order' => 8,
            ]);
            Category::create([
                'parent_id' => $parentShortShirts->id,
                'name' => 'Сорочки 100 % бавовна/льон з коротким рукавом',
                'slug' => 'sorochky-100-bavovna-lion-z-korotkym-rukavom',
                'description' => '',
                'sort_order' => 9,
            ]);

            Category::create([
                'parent_id' => $parentKidsShirts->id,
                'name' => 'Сорочки дитячі з довгим рукавом',
                'slug' => 'sorochky-dityachi-z-dovhym-rukavom',
                'description' => '',
                'sort_order' => 1,
            ]);
            Category::create([
                'parent_id' => $parentKidsShirts->id,
                'name' => 'Дитячі сорочки з коротким рукавом',
                'slug' => 'dityachi-sorochky-z-korotkym-rukavom',
                'description' => '',
                'sort_order' => 2,
            ]);
            Category::create([
                'parent_id' => $parentKidsShirts->id,
                'name' => 'Теплі дитячі сорочки',
                'slug' => 'tepli-dityachi-sorochky',
                'description' => '',
                'sort_order' => 3,
            ]);

            Category::create([
                'parent_id' => $parentTeplaShirts->id,
                'name' => 'Тепла сорочка приталеного крою',
                'slug' => 'tepla-sorochka-pritalenogo-kroju',
                'description' => '',
                'sort_order' => 1,
            ]);
            Category::create([
                'parent_id' => $parentTeplaShirts->id,
                'name' => 'Тепла сорочка класичного крою',
                'slug' => 'tepla-sorochka-klassichnoho-kroju',
                'description' => '',
                'sort_order' => 2,
            ]);
            Category::create([
                'parent_id' => $parentTeplaShirts->id,
                'name' => 'Тепла байкова сорочка',
                'slug' => 'tepla-bajkova-sorochka',
                'description' => '',
                'sort_order' => 3,
            ]);
            Category::create([
                'parent_id' => $parentTeplaShirts->id,
                'name' => 'Тепла батальна сорочка',
                'slug' => 'tepla-batalyna-sorochka',
                'description' => '',
                'sort_order' => 4,
            ]);
            Category::create([
                'parent_id' => $parentTeplaShirts->id,
                'name' => 'Тепла вельветова сорочка',
                'slug' => 'tepla-velmetova-sorochka',
                'description' => '',
                'sort_order' => 5,
            ]);
            Category::create([
                'parent_id' => $parentTeplaShirts->id,
                'name' => 'Флісові сорочки класичного крою',
                'slug' => 'flisovy-sorochky-klassichnoho-kroju',
                'description' => '',
                'sort_order' => 6,
            ]);
            Category::create([
                'parent_id' => $parentTeplaShirts->id,
                'name' => 'Флісові сорочки приталеного крою',
                'slug' => 'flisovy-sorochky-pritalenogo-kroju',
                'description' => '',
                'sort_order' => 7,
            ]);
            Category::create([
                'parent_id' => $parentTeplaShirts->id,
                'name' => 'Теплі чоловічі сорочки з хутром',
                'slug' => 'tepli-cholovichi-sorochky-z-khutrom',
                'description' => '',
                'sort_order' => 8,
            ]);

        Category::create([
            'parent_id' => $parentSweatshirts->id,
            'name' => 'Кофти на флісі',
            'slug' => 'kofty-na-flisi',
            'description' => '',
            'sort_order' => 1,
        ]);
        $childSweatshirts = Category::create([
            'parent_id' => $parentSweatshirts->id,
            'name' => 'Батальні кофти, поло та светри',
            'slug' => 'batalnye-kofty-polo-ta-svetry',
            'description' => '',
            'sort_order' => 2,
        ]);
        Category::create([
            'parent_id' => $parentSweatshirts->id,
            'name' => 'Чоловічі кофти, поло та светри',
            'slug' => 'cholovichi-kofty-polo-ta-svetry',
            'description' => '',
            'sort_order' => 3,
        ]);

        // ── Products assigned to subcategories ───────────────────────────
        $products = [
            // Сорочки з довгим рукавом
            [
                'category_id' => $longSub1->id,
                'name' => 'Біла класична сорочка',
                'slug' => 'bila-klasychna-sorochka',
                'description' => '<p>Елегантна біла сорочка для офісу та урочистих подій. Тканина преміум-класу.</p>',
                'price' => 149900,
                'stock' => 15,
                'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
                'is_featured' => true,
            ],
            [
                'category_id' => $longSub1->id,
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
                'category_id' => $longSub1->id,
                'name' => 'Синя джинсова сорочка',
                'slug' => 'synia-dzhynsova-sorochka',
                'description' => '<p>Стильна джинсова сорочка для повсякденного образу. Підходить під джинси та chinos.</p>',
                'price' => 129900,
                'stock' => 18,
                'sizes' => ['S', 'M', 'L', 'XL'],
                'is_featured' => false,
            ],
            [
                'category_id' => $longSub1->id,
                'name' => 'Гавайська сорочка з принтом',
                'slug' => 'havajska-sorochka-z-pryntom',
                'description' => '<p>Яскрава гавайська сорочка — для пляжу, відпочинку і доброго настрою.</p>',
                'price' => 99900,
                'stock' => 20,
                'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
                'is_featured' => true,
            ],
            [
                'category_id' => $longSub1->id,
                'name' => 'Поло класичне біле',
                'slug' => 'polo-klasychne-bile',
                'description' => '<p>Класичне поло білого кольору з вишитим логотипом. Ідеально для casual-офісу.</p>',
                'price' => 99900,
                'stock' => 30,
                'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
                'is_featured' => true,
            ],
            [
                'category_id' => $longSub1->id,
                'name' => 'Поло темно-синє',
                'slug' => 'polo-temno-syne',
                'description' => '<p>Стильне поло темно-синього кольору. Якісна трикотажна тканина піке.</p>',
                'price' => 109900,
                'stock' => 22,
                'sizes' => ['S', 'M', 'L', 'XL'],
                'is_featured' => false,
            ],
            [
                'category_id' => $longSub1->id,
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
                'category_id' => $longSub1->id,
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
                'category_id' => $longSub1->id,
                'name' => 'Біла базова футболка',
                'slug' => 'bila-bazova-futbolka',
                'description' => '<p>Класична біла футболка з якісного бавовняного трикотажу. Ідеальна для повсякденного носіння.</p>',
                'price' => 59900,
                'stock' => 50,
                'sizes' => ['XS', 'S', 'M', 'L', 'XL', 'XXL'],
                'is_featured' => true,
            ],
            [
                'category_id' => $longSub1->id,
                'name' => 'Чорна оверсайз футболка',
                'slug' => 'chorna-oversajz-futbolka',
                'description' => '<p>Стильна оверсайз футболка чорного кольору. Вільний крій забезпечує комфорт протягом усього дня.</p>',
                'price' => 79900,
                'stock' => 35,
                'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
                'is_featured' => true,
            ],
            [
                'category_id' => $longSub1->id,
                'name' => 'Футболка з принтом "Київ"',
                'slug' => 'futbolka-z-pryntom-kyiv',
                'description' => '<p>Патріотична футболка з авторським принтом міста Київ.</p>',
                'price' => 89900,
                'stock' => 20,
                'sizes' => ['S', 'M', 'L', 'XL'],
                'is_featured' => true,
            ],
            [
                'category_id' => $longSub1->id,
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
                'category_id' => $childSweatshirts->id,
                'name' => 'Сірий базовий світшот',
                'slug' => 'siryj-bazovyj-svitshot',
                'description' => '<p>М\'який та теплий світшот сірого кольору. Флісова підкладка забезпечує комфорт.</p>',
                'price' => 179900,
                'stock' => 20,
                'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
                'is_featured' => true,
            ],
            [
                'category_id' => $childSweatshirts->id,
                'name' => 'Чорний худі з капюшоном',
                'slug' => 'chornyj-khudi-z-kapyushonom',
                'description' => '<p>Класичний чорний худі з великим капюшоном. Кенгуру-кишеня спереду.</p>',
                'price' => 199900,
                'stock' => 15,
                'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
                'is_featured' => true,
            ],
            [
                'category_id' => $childSweatshirts->id,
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
                'category_id' => $parentSale->id,
                'name' => 'Лляна сорочка Noseda з довгим рукавом, розпродаж.',
                'slug' => 'llyana-sorochka-noseda-z-dovhym-rukavom-rozprodazh',
                'description' => '<p>Високоякісна лляна&nbsp;сорочка білого кольору з довгим рукавом від&nbsp;турецького виробника Noseda</p>
<p>Має приталений силует, гарну планку на спині, класичний комір і повністю застібається на кнопці. Сорочка виконана з високоякісної натуральної тканини -льон, яка відмінно лягає по фігурі, приємна до тіла, добре носиться і виглядає дорого.</p>
<p>Розміри: S-2XL. Ростовка 5 шт. ТІЛЬКИ ГУРТ&nbsp;</p>',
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
