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

export default function Category({ category, products, categories }) {
    return (
        <ShopLayout>
            <Head title={`${category.name} — Rubashki Shop`} />

            <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                {/* Breadcrumb */}
                <nav className="text-sm text-gray-500 mb-6">
                    <Link href="/" className="hover:text-gray-700">Головна</Link>
                    <span className="mx-2">/</span>
                    <Link href="/shop" className="hover:text-gray-700">Каталог</Link>
                    <span className="mx-2">/</span>
                    <span className="text-gray-900">{category.name}</span>
                </nav>

                <div className="flex flex-col md:flex-row gap-8">
                    {/* Sidebar */}
                    <aside className="md:w-64 flex-shrink-0">
                        <div className="bg-white rounded-lg shadow-sm p-5">
                            <h2 className="font-semibold text-gray-900 mb-4">Категорії</h2>
                            <ul className="space-y-2">
                                <li>
                                    <Link
                                        href="/shop"
                                        className="text-sm text-gray-600 hover:text-amber-600 transition-colors"
                                    >
                                        Всі товари
                                    </Link>
                                </li>
                                {categories.map(cat => (
                                    <li key={cat.id}>
                                        <Link
                                            href={`/shop/category/${cat.slug}`}
                                            className={`text-sm transition-colors ${
                                                cat.id === category.id
                                                    ? 'text-amber-600 font-semibold'
                                                    : 'text-gray-600 hover:text-amber-600'
                                            }`}
                                        >
                                            {cat.name}
                                        </Link>
                                    </li>
                                ))}
                            </ul>
                        </div>
                    </aside>

                    {/* Main content */}
                    <div className="flex-1">
                        <div className="flex items-center justify-between mb-6">
                            <div>
                                <h1 className="text-2xl font-bold text-gray-900">{category.name}</h1>
                                {category.description && (
                                    <p className="text-gray-500 text-sm mt-1">{category.description}</p>
                                )}
                            </div>
                            <span className="text-sm text-gray-500">{products.total} товарів</span>
                        </div>

                        {products.data.length === 0 ? (
                            <div className="text-center py-16 text-gray-500">
                                <p className="text-lg font-medium">В цій категорії поки немає товарів</p>
                                <Link href="/shop" className="mt-4 inline-block text-amber-600 hover:text-amber-700">
                                    Переглянути весь каталог
                                </Link>
                            </div>
                        ) : (
                            <>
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
