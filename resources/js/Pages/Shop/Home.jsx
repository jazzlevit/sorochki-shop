import ShopLayout from '@/Layouts/ShopLayout';
import { Head, Link } from '@inertiajs/react';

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

function CategoryCard({ category }) {
    return (
        <div className="bg-white rounded-lg overflow-hidden shadow-sm hover:shadow-md transition-shadow">
            {/* Category photo or placeholder */}
            <Link href={`/shop/category/${category.slug}`} className="block">
                <div className="aspect-video bg-gradient-to-br from-amber-50 to-amber-100 overflow-hidden">
                    {category.photo_url ? (
                        <img
                            src={category.photo_url}
                            alt={category.name}
                            className="w-full h-full object-cover hover:scale-105 transition-transform duration-300"
                        />
                    ) : (
                        <div className="w-full h-full flex items-center justify-center">
                            <svg className="w-12 h-12 text-amber-300" fill="none" viewBox="0 0 24 24" strokeWidth={1} stroke="currentColor">
                                <path strokeLinecap="round" strokeLinejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
                            </svg>
                        </div>
                    )}
                </div>
            </Link>

            <div className="p-4">
                <Link href={`/shop/category/${category.slug}`}>
                    <h3 className="font-semibold text-gray-900 hover:text-amber-600 transition-colors">
                        {category.name}
                    </h3>
                </Link>

                {/* Subcategory chips */}
                {category.children && category.children.length > 0 && (
                    <div className="flex flex-wrap gap-1.5 mt-2">
                        {category.children.map(child => (
                            <Link
                                key={child.id}
                                href={`/shop/category/${child.slug}`}
                                className="text-xs bg-gray-100 text-gray-600 hover:bg-amber-100 hover:text-amber-700 px-2 py-1 rounded-full transition-colors"
                            >
                                {child.name}
                            </Link>
                        ))}
                    </div>
                )}
            </div>
        </div>
    );
}

export default function Home({ featured, categories }) {
    return (
        <ShopLayout>
            <Head title="Rubashki Shop — Якісний одяг" />

            {/* Hero */}
            <section className="bg-gradient-to-br from-gray-900 to-gray-700 text-white">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 md:py-28 text-center">
                    <h1 className="text-4xl md:text-6xl font-bold mb-6 leading-tight">
                        Стиль починається<br />
                        <span className="text-amber-400">тут</span>
                    </h1>
                    <p className="text-lg md:text-xl text-gray-300 mb-8 max-w-xl mx-auto">
                        Широкий вибір якісних сорочок, футболок та светрів для вашого унікального стилю.
                    </p>
                    <Link
                        href="/shop"
                        className="inline-block bg-amber-500 hover:bg-amber-600 text-white font-semibold px-8 py-4 rounded-lg transition-colors text-lg"
                    >
                        Переглянути каталог
                    </Link>
                </div>
            </section>

            {/* Category tiles */}
            {categories.length > 0 && (
                <section className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                    <div className="flex items-center justify-between mb-6">
                        <h2 className="text-2xl font-bold text-gray-900">Категорії</h2>
                        <Link href="/shop" className="text-amber-600 hover:text-amber-700 text-sm font-medium">
                            Всі товари →
                        </Link>
                    </div>
                    <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
                        {categories.map(cat => (
                            <CategoryCard key={cat.id} category={cat} />
                        ))}
                    </div>
                </section>
            )}

            {/* Featured products */}
            {featured.length > 0 && (
                <section className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                    <div className="flex items-center justify-between mb-6">
                        <h2 className="text-2xl font-bold text-gray-900">Популярні товари</h2>
                        <Link href="/shop" className="text-amber-600 hover:text-amber-700 text-sm font-medium">
                            Всі товари →
                        </Link>
                    </div>
                    <div className="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
                        {featured.map(product => (
                            <ProductCard key={product.id} product={product} />
                        ))}
                    </div>
                </section>
            )}

            {/* CTA */}
            <section className="bg-amber-500 text-white">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 text-center">
                    <h2 className="text-2xl md:text-3xl font-bold mb-4">Знайдіть свій ідеальний стиль</h2>
                    <p className="text-amber-100 mb-6">Понад 15 моделей у наявності</p>
                    <Link
                        href="/shop"
                        className="inline-block bg-white text-amber-600 font-semibold px-8 py-3 rounded-lg hover:bg-amber-50 transition-colors"
                    >
                        До каталогу
                    </Link>
                </div>
            </section>
        </ShopLayout>
    );
}
