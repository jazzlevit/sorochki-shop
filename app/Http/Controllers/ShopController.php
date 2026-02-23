<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Characteristic;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ShopController extends Controller
{
    public function home(): Response
    {
        $featured = Product::with(['category', 'images'])
            ->where('is_active', true)
            ->where('is_featured', true)
            ->latest()
            ->take(8)
            ->get()
            ->map(fn ($p) => $this->transformProduct($p));

        $categories = $this->getNavCategories();

        return Inertia::render('Shop/Home', [
            'featured' => $featured,
            'categories' => $categories,
        ]);
    }

    public function index(Request $request): Response
    {
        $query = Product::with(['category', 'images'])
            ->where('is_active', true);

        if ($request->filled('category')) {
            // Match on both parent slug and subcategory slug
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category)
                    ->orWhereHas('parent', fn ($p) => $p->where('slug', $request->category));
            });
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', (int) ($request->min_price * 100));
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', (int) ($request->max_price * 100));
        }

        if ($request->filled('sizes')) {
            $sizes = (array) $request->sizes;
            foreach ($sizes as $size) {
                $query->whereJsonContains('sizes', $size);
            }
        }

        // Characteristic filters: ?chars[color]=1,5&chars[brand]=2
        if ($request->filled('chars')) {
            foreach ((array) $request->chars as $key => $valueIds) {
                $ids = array_filter(explode(',', (string) $valueIds));
                if ($ids) {
                    $query->whereHas('characteristicValues', function ($q) use ($ids) {
                        $q->whereIn('characteristic_values.id', $ids);
                    });
                }
            }
        }

        $products = $query->latest()->paginate(12)->withQueryString();

        $characteristics = $this->getFilterCharacteristics();
        $categories      = $this->getNavCategories();

        return Inertia::render('Shop/Products', [
            'products'        => $products->through(fn ($p) => $this->transformProduct($p)),
            'categories'      => $categories,
            'characteristics' => $characteristics,
            'filters'         => $request->only(['category', 'min_price', 'max_price', 'sizes', 'chars']),
        ]);
    }

    public function category(Category $category): Response
    {
        abort_unless($category->is_active, 404);

        // If this is a parent category, include products from all its subcategories
        if ($category->parent_id === null) {
            $subIds = $category->children()->pluck('id');
            $productQuery = Product::with(['category', 'images'])
                ->where('is_active', true)
                ->where(function ($q) use ($category, $subIds) {
                    $q->where('category_id', $category->id)
                        ->orWhereIn('category_id', $subIds);
                });
        } else {
            $productQuery = Product::with(['category', 'images'])
                ->where('is_active', true)
                ->where('category_id', $category->id);
        }

        $products = $productQuery->latest()->paginate(12);

        $categories = $this->getNavCategories();

        return Inertia::render('Shop/Category', [
            'category' => $this->transformCategory($category),
            'products' => $products->through(fn ($p) => $this->transformProduct($p)),
            'categories' => $categories,
        ]);
    }

    public function show(Product $product): Response
    {
        abort_unless($product->is_active, 404);

        $product->load(['category.parent', 'images', 'characteristicValues.characteristic']);

        $related = Product::with(['images'])
            ->where('is_active', true)
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get()
            ->map(fn ($p) => $this->transformProduct($p));

        return Inertia::render('Shop/Product', [
            'product' => $this->transformProduct($product),
            'related' => $related,
        ]);
    }

    // ── Helpers ──────────────────────────────────────────────────────────

    /**
     * Top-level categories with their active subcategories, for navigation.
     */
    private function getNavCategories(): array
    {
        return Category::with(['children' => fn ($q) => $q->where('is_active', true)->orderBy('sort_order')])
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(fn ($cat) => $this->transformCategory($cat))
            ->all();
    }

    private function transformCategory(Category $category): array
    {
        return [
            'id' => $category->id,
            'name' => $category->name,
            'slug' => $category->slug,
            'description' => $category->description,
            'photo_url' => $category->photo ? asset('storage/' . $category->photo) : null,
            'parent_id' => $category->parent_id,
            'parent' => $category->parent ? [
                'id' => $category->parent->id,
                'name' => $category->parent->name,
                'slug' => $category->parent->slug,
            ] : null,
            'children' => $category->relationLoaded('children')
                ? $category->children->map(fn ($c) => [
                    'id' => $c->id,
                    'name' => $c->name,
                    'slug' => $c->slug,
                    'photo_url' => $c->photo ? asset('storage/' . $c->photo) : null,
                ])->values()->all()
                : [],
        ];
    }

    private function transformProduct(Product $product): array
    {
        return [
            'id' => $product->id,
            'name' => $product->name,
            'slug' => $product->slug,
            'description' => $product->description,
            'price' => $product->price,
            'price_formatted' => number_format($product->price / 100, 0, '.', ' ') . ' ₴',
            'stock' => $product->stock,
            'pack_quantity' => $product->pack_quantity ?? 1,
            'sizes' => $product->sizes ?? [],
            'is_featured' => $product->is_featured,
            'category' => $product->category ? [
                'id' => $product->category->id,
                'name' => $product->category->name,
                'slug' => $product->category->slug,
                'parent' => $product->category->parent ? [
                    'id' => $product->category->parent->id,
                    'name' => $product->category->parent->name,
                    'slug' => $product->category->parent->slug,
                ] : null,
            ] : null,
            'images' => $product->images->map(fn ($img) => [
                'id' => $img->id,
                'url' => asset('storage/' . $img->path),
                'sort_order' => $img->sort_order,
            ])->values()->all(),
            'cover_image' => $product->images->first()
                ? asset('storage/' . $product->images->first()->path)
                : null,
            'characteristics' => $product->relationLoaded('characteristicValues')
                ? $product->characteristicValues
                    ->groupBy(fn ($v) => $v->characteristic->label)
                    ->map(fn ($vals, $label) => [
                        'label'  => $label,
                        'values' => $vals->pluck('value')->all(),
                    ])->values()->all()
                : [],
        ];
    }

    /**
     * All characteristics with their values, for the sidebar filter.
     */
    private function getFilterCharacteristics(): array
    {
        return Characteristic::with(['values' => fn ($q) => $q->orderBy('sort_order')->orderBy('value')])
            ->orderBy('sort_order')
            ->get()
            ->map(fn ($char) => [
                'id'     => $char->id,
                'key'    => $char->key,
                'label'  => $char->label,
                'values' => $char->values->map(fn ($v) => [
                    'id'    => $v->id,
                    'value' => $v->value,
                ])->values()->all(),
            ])
            ->all();
    }
}
