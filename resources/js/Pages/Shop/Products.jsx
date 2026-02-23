import ShopLayout from '@/Layouts/ShopLayout';
import { Head, Link, router } from '@inertiajs/react';
import { useState } from 'react';

// Parse chars from URL: { color: '1,5' } → { color: [1, 5] }
function parseChars(chars) {
    if (!chars) return {};
    const result = {};
    Object.entries(chars).forEach(([key, val]) => {
        result[key] = val ? val.toString().split(',').filter(Boolean).map(Number) : [];
    });
    return result;
}

function CharacteristicFilter({ characteristic, selectedIds, onToggle }) {
    const [expanded, setExpanded] = useState(false);
    const count = selectedIds.length;

    return (
        <div className="border-t border-gray-100 pt-2 mt-2 first:border-t-0 first:pt-0 first:mt-0">
            <button
                onClick={() => setExpanded(e => !e)}
                className="w-full flex items-center justify-between py-1"
            >
                <span className={`text-sm font-medium flex items-center gap-1.5 ${count > 0 ? 'text-amber-700' : 'text-gray-700'}`}>
                    {characteristic.label}
                    {count > 0 && (
                        <span className="text-xs bg-amber-100 text-amber-700 rounded-full px-1.5 py-0.5 leading-none">{count}</span>
                    )}
                </span>
                <svg className={`w-3.5 h-3.5 text-gray-400 transition-transform flex-shrink-0 ${expanded ? 'rotate-180' : ''}`} fill="none" viewBox="0 0 24 24" strokeWidth={2} stroke="currentColor">
                    <path strokeLinecap="round" strokeLinejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                </svg>
            </button>

            {expanded && (
                <div className="mt-1.5 space-y-1 pl-1 pb-1">
                    {characteristic.values.map(val => (
                        <label key={val.id} className="flex items-center gap-2 cursor-pointer group">
                            <input
                                type="checkbox"
                                checked={selectedIds.includes(val.id)}
                                onChange={() => onToggle(val.id)}
                                className="rounded border-gray-300 text-amber-500 focus:ring-amber-500 focus:ring-offset-0 h-3.5 w-3.5"
                            />
                            <span className="text-sm text-gray-600 group-hover:text-gray-900">{val.value}</span>
                        </label>
                    ))}
                </div>
            )}
        </div>
    );
}

const SIZES = ['XS', 'S', 'M', 'L', 'XL', 'XXL'];

function ProductCard({ product }) {
    return (
        <Link href={`/shop/products/${product.slug}`} className="group">
            <div className="bg-white rounded-lg overflow-hidden shadow-sm hover:shadow-md transition-shadow">
                <div className="aspect-square bg-gray-100 overflow-hidden">
                    {product.cover_image ? (
                        <img
                            src={product.cover_image}
                            alt={product.name}
                            className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                        />
                    ) : (
                        <div className="w-full h-full flex items-center justify-center text-gray-300">
                            <svg className="w-16 h-16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={1} d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                    )}
                </div>
                <div className="p-4">
                    {product.category && (
                        <p className="text-xs text-amber-600 font-medium uppercase tracking-wide mb-1">
                            {product.category.parent ? `${product.category.parent.name} / ` : ''}{product.category.name}
                        </p>
                    )}
                    <h3 className="text-sm font-semibold text-gray-900 group-hover:text-amber-600 transition-colors line-clamp-2">
                        {product.name}
                    </h3>
                    <p className="mt-2 text-lg font-bold text-gray-900">{product.price_formatted}</p>
                    {product.stock === 0 && (
                        <span className="text-xs text-red-500 mt-1 block">Немає в наявності</span>
                    )}
                </div>
            </div>
        </Link>
    );
}

function CategorySidebar({ categories, activeSlug, onCategoryChange }) {
    const [expanded, setExpanded] = useState(() => {
        // Auto-expand the parent that contains the active slug
        for (const cat of categories) {
            if (cat.slug === activeSlug) return cat.id;
            if (cat.children?.some(c => c.slug === activeSlug)) return cat.id;
        }
        return null;
    });

    return (
        <ul className="space-y-1">
            <li>
                <button
                    onClick={() => onCategoryChange('')}
                    className={`w-full text-left text-sm px-2 py-1.5 rounded transition-colors ${
                        !activeSlug ? 'text-amber-700 font-semibold bg-amber-50' : 'text-gray-600 hover:text-amber-600'
                    }`}
                >
                    Всі категорії
                </button>
            </li>

            {categories.map(cat => (
                <li key={cat.id}>
                    <div className="flex items-center">
                        <button
                            onClick={() => onCategoryChange(cat.slug)}
                            className={`flex-1 text-left text-sm px-2 py-1.5 rounded transition-colors ${
                                activeSlug === cat.slug
                                    ? 'text-amber-700 font-semibold bg-amber-50'
                                    : 'text-gray-700 hover:text-amber-600 font-medium'
                            }`}
                        >
                            {cat.name}
                        </button>
                        {cat.children?.length > 0 && (
                            <button
                                onClick={() => setExpanded(expanded === cat.id ? null : cat.id)}
                                className="p-1 text-gray-400 hover:text-gray-600"
                            >
                                <svg className={`w-3.5 h-3.5 transition-transform ${expanded === cat.id ? 'rotate-180' : ''}`} fill="none" viewBox="0 0 24 24" strokeWidth={2} stroke="currentColor">
                                    <path strokeLinecap="round" strokeLinejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                </svg>
                            </button>
                        )}
                    </div>

                    {expanded === cat.id && cat.children?.length > 0 && (
                        <ul className="ml-3 mt-1 space-y-1 border-l border-gray-100 pl-3">
                            {cat.children.map(child => (
                                <li key={child.id}>
                                    <button
                                        onClick={() => onCategoryChange(child.slug)}
                                        className={`w-full text-left text-sm px-2 py-1 rounded transition-colors ${
                                            activeSlug === child.slug
                                                ? 'text-amber-700 font-semibold bg-amber-50'
                                                : 'text-gray-600 hover:text-amber-600'
                                        }`}
                                    >
                                        {child.name}
                                    </button>
                                </li>
                            ))}
                        </ul>
                    )}
                </li>
            ))}
        </ul>
    );
}

export default function Products({ products, categories, characteristics = [], filters }) {
    const [localFilters, setLocalFilters] = useState({
        category: filters.category || '',
        min_price: filters.min_price || '',
        max_price: filters.max_price || '',
        sizes: filters.sizes || [],
        chars: parseChars(filters.chars),
    });

    const applyFilters = (overrides = {}) => {
        const merged = { ...localFilters, ...overrides };
        const params = {};
        if (merged.category) params.category = merged.category;
        if (merged.min_price) params.min_price = merged.min_price;
        if (merged.max_price) params.max_price = merged.max_price;
        if (merged.sizes?.length > 0) params.sizes = merged.sizes;
        const charsParams = {};
        Object.entries(merged.chars || {}).forEach(([key, ids]) => {
            if (ids.length > 0) charsParams[key] = ids.join(',');
        });
        if (Object.keys(charsParams).length > 0) params.chars = charsParams;
        router.get('/shop', params);
    };

    const handleCategoryChange = (slug) => {
        const updated = { ...localFilters, category: slug };
        setLocalFilters(updated);
        applyFilters({ category: slug });
    };

    const resetFilters = () => {
        setLocalFilters({ category: '', min_price: '', max_price: '', sizes: [], chars: {} });
        router.get('/shop');
    };

    const toggleSize = (size) => {
        setLocalFilters(prev => ({
            ...prev,
            sizes: prev.sizes.includes(size)
                ? prev.sizes.filter(s => s !== size)
                : [...prev.sizes, size],
        }));
    };

    const toggleChar = (charKey, valueId) => {
        setLocalFilters(prev => {
            const current = prev.chars[charKey] || [];
            return {
                ...prev,
                chars: {
                    ...prev.chars,
                    [charKey]: current.includes(valueId)
                        ? current.filter(id => id !== valueId)
                        : [...current, valueId],
                },
            };
        });
    };

    return (
        <ShopLayout>
            <Head title="Каталог товарів — Сорочки ОПТ" />

            <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <h1 className="text-2xl font-bold text-gray-900 mb-6">Каталог товарів</h1>

                <div className="flex flex-col md:flex-row gap-8">
                    {/* Sidebar */}
                    <aside className="md:w-56 flex-shrink-0">
                        <div className="bg-white rounded-lg shadow-sm p-5 space-y-6">
                            <div>
                                <h2 className="font-semibold text-gray-900 mb-3">Категорії</h2>
                                <CategorySidebar
                                    categories={categories}
                                    activeSlug={localFilters.category}
                                    onCategoryChange={handleCategoryChange}
                                />
                            </div>

                            <div>
                                <h2 className="font-semibold text-gray-900 mb-2">Ціна (₴)</h2>
                                <div className="flex gap-2">
                                    <input
                                        type="number"
                                        placeholder="Від"
                                        value={localFilters.min_price}
                                        onChange={e => setLocalFilters(prev => ({ ...prev, min_price: e.target.value }))}
                                        className="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-amber-500"
                                    />
                                    <input
                                        type="number"
                                        placeholder="До"
                                        value={localFilters.max_price}
                                        onChange={e => setLocalFilters(prev => ({ ...prev, max_price: e.target.value }))}
                                        className="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-amber-500"
                                    />
                                </div>
                            </div>

                            <div>
                                <h2 className="font-semibold text-gray-900 mb-2">Розміри</h2>
                                <div className="flex flex-wrap gap-2">
                                    {SIZES.map(size => (
                                        <button
                                            key={size}
                                            onClick={() => toggleSize(size)}
                                            className={`px-3 py-1 text-sm rounded border transition-colors ${
                                                localFilters.sizes.includes(size)
                                                    ? 'bg-amber-500 border-amber-500 text-white'
                                                    : 'border-gray-300 text-gray-600 hover:border-amber-400'
                                            }`}
                                        >
                                            {size}
                                        </button>
                                    ))}
                                </div>
                            </div>

                            {characteristics.length > 0 && (
                                <div>
                                    <h2 className="font-semibold text-gray-900 mb-2">Характеристики</h2>
                                    <div className="space-y-0">
                                        {characteristics.map(char => (
                                            <CharacteristicFilter
                                                key={char.key}
                                                characteristic={char}
                                                selectedIds={localFilters.chars[char.key] || []}
                                                onToggle={(id) => toggleChar(char.key, id)}
                                            />
                                        ))}
                                    </div>
                                </div>
                            )}

                            <div className="flex gap-2 pt-2">
                                <button
                                    onClick={() => applyFilters()}
                                    className="flex-1 bg-amber-500 text-white text-sm py-2 rounded-md hover:bg-amber-600 transition-colors font-medium"
                                >
                                    Застосувати
                                </button>
                                <button
                                    onClick={resetFilters}
                                    className="flex-1 border border-gray-300 text-gray-600 text-sm py-2 rounded-md hover:bg-gray-50 transition-colors"
                                >
                                    Скинути
                                </button>
                            </div>
                        </div>
                    </aside>

                    {/* Products grid */}
                    <div className="flex-1">
                        {products.data.length === 0 ? (
                            <div className="text-center py-16 text-gray-500">
                                <svg className="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={1} d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <p className="text-lg font-medium">Товари не знайдено</p>
                                <p className="text-sm mt-1">Спробуйте змінити фільтри</p>
                            </div>
                        ) : (
                            <>
                                <p className="text-sm text-gray-500 mb-4">Знайдено {products.total} товарів</p>
                                <div className="grid grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
                                    {products.data.map(product => (
                                        <ProductCard key={product.id} product={product} />
                                    ))}
                                </div>

                                {products.last_page > 1 && (
                                    <div className="flex justify-center gap-2 mt-8">
                                        {products.links.map((link, i) => (
                                            <Link
                                                key={i}
                                                href={link.url || '#'}
                                                className={`px-4 py-2 text-sm rounded-md border transition-colors ${
                                                    link.active
                                                        ? 'bg-amber-500 border-amber-500 text-white'
                                                        : link.url
                                                            ? 'border-gray-300 text-gray-700 hover:bg-gray-50'
                                                            : 'border-gray-200 text-gray-400 cursor-not-allowed'
                                                }`}
                                                dangerouslySetInnerHTML={{ __html: link.label }}
                                            />
                                        ))}
                                    </div>
                                )}
                            </>
                        )}
                    </div>
                </div>
            </div>
        </ShopLayout>
    );
}
