import ShopLayout from '@/Layouts/ShopLayout';
import { Head, Link, router } from '@inertiajs/react';
import { useState } from 'react';

export default function Product({ product, related }) {
    const [selectedImage, setSelectedImage] = useState(0);
    const [selectedSize, setSelectedSize] = useState(null);
    const [quantity, setQuantity] = useState(1);
    const [adding, setAdding] = useState(false);
    const [message, setMessage] = useState(null);

    const handleAddToCart = () => {
        if (product.sizes && product.sizes.length > 0 && !selectedSize) {
            setMessage({ type: 'error', text: 'Будь ласка, оберіть розмір' });
            return;
        }

        setAdding(true);
        router.post('/cart/add', {
            product_id: product.id,
            size: selectedSize,
            quantity,
        }, {
            onSuccess: () => {
                setMessage({ type: 'success', text: 'Товар додано до кошика!' });
                setAdding(false);
                setTimeout(() => setMessage(null), 3000);
            },
            onError: () => {
                setMessage({ type: 'error', text: 'Помилка при додаванні до кошика' });
                setAdding(false);
            },
            preserveScroll: true,
        });
    };

    return (
        <ShopLayout>
            <Head title={`${product.name} — Сорочки ОПТ`} />

            <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                {/* Breadcrumb */}
                <nav className="text-sm text-gray-500 mb-6">
                    <Link href="/" className="hover:text-gray-700">Головна</Link>
                    <span className="mx-2">/</span>
                    <Link href="/shop" className="hover:text-gray-700">Каталог</Link>
                    {product.category && (
                        <>
                            <span className="mx-2">/</span>
                            <Link href={`/shop/category/${product.category.slug}`} className="hover:text-gray-700">
                                {product.category.name}
                            </Link>
                        </>
                    )}
                    <span className="mx-2">/</span>
                    <span className="text-gray-900">{product.name}</span>
                </nav>

                <div className="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-12">
                    {/* Image gallery */}
                    <div>
                        <div className="aspect-square bg-gray-100 rounded-lg overflow-hidden mb-3">
                            {product.images.length > 0 ? (
                                <img
                                    src={product.images[selectedImage]?.url || product.cover_image}
                                    alt={product.name}
                                    className="w-full h-full object-cover"
                                />
                            ) : (
                                <div className="w-full h-full flex items-center justify-center text-gray-300">
                                    <svg className="w-24 h-24" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={1} d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            )}
                        </div>

                        {product.images.length > 1 && (
                            <div className="flex gap-2 overflow-x-auto">
                                {product.images.map((img, i) => (
                                    <button
                                        key={img.id}
                                        onClick={() => setSelectedImage(i)}
                                        className={`flex-shrink-0 w-16 h-16 rounded-md overflow-hidden border-2 transition-colors ${
                                            selectedImage === i ? 'border-amber-500' : 'border-transparent'
                                        }`}
                                    >
                                        <img src={img.url} alt="" className="w-full h-full object-cover" />
                                    </button>
                                ))}
                            </div>
                        )}
                    </div>

                    {/* Product info */}
                    <div>
                        {product.category && (
                            <Link
                                href={`/shop/category/${product.category.slug}`}
                                className="text-sm text-amber-600 font-medium uppercase tracking-wide hover:text-amber-700"
                            >
                                {product.category.name}
                            </Link>
                        )}

                        <h1 className="text-2xl md:text-3xl font-bold text-gray-900 mt-2">{product.name}</h1>

                        <p className="text-3xl font-bold text-gray-900 mt-4">{product.price_formatted}</p>

                        {product.stock > 0 ? (
                            <p className="text-sm text-green-600 mt-1">
                                В наявності {product.stock > 10 ? '' : `(залишилось ${product.stock} шт)`}
                            </p>
                        ) : (
                            <p className="text-sm text-red-600 mt-1">Немає в наявності</p>
                        )}

                        {product.pack_quantity > 1 && (
                            <p className="text-sm text-amber-700 mt-1">
                                Пачка: <span className="font-semibold">{product.pack_quantity} шт</span>
                            </p>
                        )}

                        {/* Size selector */}
                        {product.sizes && product.sizes.length > 0 && (
                            <div className="mt-6">
                                <div className="flex items-center justify-between mb-2">
                                    <span className="text-sm font-medium text-gray-900">Розмір</span>
                                    {selectedSize && (
                                        <span className="text-sm text-amber-600">{selectedSize}</span>
                                    )}
                                </div>
                                <div className="flex flex-wrap gap-2">
                                    {product.sizes.map(size => (
                                        <button
                                            key={size}
                                            onClick={() => setSelectedSize(size)}
                                            className={`px-4 py-2 text-sm rounded-md border font-medium transition-colors ${
                                                selectedSize === size
                                                    ? 'bg-gray-900 border-gray-900 text-white'
                                                    : 'border-gray-300 text-gray-700 hover:border-gray-900'
                                            }`}
                                        >
                                            {size}
                                        </button>
                                    ))}
                                </div>
                            </div>
                        )}

                        {/* Quantity */}
                        <div className="mt-6">
                            <div className="flex items-center justify-between mb-2">
                                <span className="text-sm font-medium text-gray-900">Кількість пачок</span>
                                {product.pack_quantity > 1 && (
                                    <span className="text-sm text-amber-700">
                                        Разом: <span className="font-semibold">{quantity * product.pack_quantity} шт</span>
                                    </span>
                                )}
                            </div>
                            <div className="flex items-center gap-3">
                                <button
                                    onClick={() => setQuantity(q => Math.max(1, q - 1))}
                                    className="w-10 h-10 rounded-md border border-gray-300 flex items-center justify-center hover:bg-gray-50 transition-colors"
                                >
                                    −
                                </button>
                                <span className="w-12 text-center font-semibold text-lg">{quantity}</span>
                                <button
                                    onClick={() => setQuantity(q => Math.min(product.stock, q + 1))}
                                    className="w-10 h-10 rounded-md border border-gray-300 flex items-center justify-center hover:bg-gray-50 transition-colors"
                                >
                                    +
                                </button>
                            </div>
                        </div>

                        {/* Message */}
                        {message && (
                            <div className={`mt-4 px-4 py-3 rounded-md text-sm ${
                                message.type === 'success'
                                    ? 'bg-green-50 text-green-800 border border-green-200'
                                    : 'bg-red-50 text-red-800 border border-red-200'
                            }`}>
                                {message.text}
                            </div>
                        )}

                        {/* Add to cart */}
                        <div className="mt-6 flex gap-3">
                            <button
                                onClick={handleAddToCart}
                                disabled={product.stock === 0 || adding}
                                className="flex-1 bg-amber-500 text-white font-semibold py-3 px-6 rounded-lg hover:bg-amber-600 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                            >
                                {adding ? 'Додаємо...' : product.stock === 0 ? 'Немає в наявності' : 'Додати до кошика'}
                            </button>
                            <Link
                                href="/cart"
                                className="border border-gray-300 text-gray-700 font-semibold py-3 px-6 rounded-lg hover:bg-gray-50 transition-colors"
                            >
                                Кошик
                            </Link>
                        </div>

                        {/* Description */}
                        {product.description && (
                            <div className="mt-8 prose prose-sm max-w-none text-gray-600">
                                <h3 className="text-base font-semibold text-gray-900 mb-3">Опис</h3>
                                <div dangerouslySetInnerHTML={{ __html: product.description }} />
                            </div>
                        )}

                    </div>
                </div>

                {/* Characteristics */}
                {product.characteristics && product.characteristics.length > 0 && (
                    <div className="mt-12 bg-white rounded-lg shadow-sm p-6">
                        <h2 className="text-lg font-bold text-gray-900 mb-4">Характеристики</h2>
                        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-12">
                            {product.characteristics.map((char, i) => (
                                <div key={i} className="flex justify-between py-2.5 border-b border-gray-100">
                                    <span className="text-sm text-gray-500">{char.label}</span>
                                    <span className="text-sm font-medium text-gray-900 text-right ml-4">{char.values.join(', ')}</span>
                                </div>
                            ))}
                        </div>
                    </div>
                )}

                {/* Related products */}
                {related.length > 0 && (
                    <div className="mt-16">
                        <h2 className="text-xl font-bold text-gray-900 mb-6">Схожі товари</h2>
                        <div className="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
                            {related.map(prod => (
                                <Link key={prod.id} href={`/shop/products/${prod.slug}`} className="group">
                                    <div className="bg-white rounded-lg overflow-hidden shadow-sm hover:shadow-md transition-shadow">
                                        <div className="aspect-square bg-gray-100 overflow-hidden">
                                            {prod.cover_image ? (
                                                <img src={prod.cover_image} alt={prod.name} className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" />
                                            ) : (
                                                <div className="w-full h-full flex items-center justify-center text-gray-300">
                                                    <svg className="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={1} d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                    </svg>
                                                </div>
                                            )}
                                        </div>
                                        <div className="p-3">
                                            <h3 className="text-sm font-medium text-gray-900 group-hover:text-amber-600 transition-colors line-clamp-2">{prod.name}</h3>
                                            <p className="mt-1 font-bold text-gray-900">{prod.price_formatted}</p>
                                        </div>
                                    </div>
                                </Link>
                            ))}
                        </div>
                    </div>
                )}
            </div>
        </ShopLayout>
    );
}
