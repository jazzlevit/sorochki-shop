import ShopLayout from '@/Layouts/ShopLayout';
import { Head, Link, router } from '@inertiajs/react';
import { useState } from 'react';

function CartItem({ item, onQuantityChange, onRemove }) {
    const [qty, setQty] = useState(item.quantity);

    const handleQtyChange = (newQty) => {
        if (newQty < 1) return;
        setQty(newQty);
        onQuantityChange(item.id, newQty);
    };

    if (!item.product) {
        return null;
    }

    return (
        <div className="flex gap-4 py-4 border-b border-gray-100 last:border-0">
            {/* Image */}
            <div className="w-20 h-20 flex-shrink-0 bg-gray-100 rounded-md overflow-hidden">
                {item.product.cover_image ? (
                    <img src={item.product.cover_image} alt={item.product.name} className="w-full h-full object-cover" />
                ) : (
                    <div className="w-full h-full flex items-center justify-center text-gray-300">
                        <svg className="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={1} d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                )}
            </div>

            {/* Details */}
            <div className="flex-1 min-w-0">
                <Link
                    href={`/shop/products/${item.product.slug}`}
                    className="text-sm font-semibold text-gray-900 hover:text-amber-600 transition-colors line-clamp-2"
                >
                    {item.product.name}
                </Link>
                {item.size && (
                    <p className="text-xs text-gray-500 mt-0.5">Розмір: {item.size}</p>
                )}
                {item.product.pack_quantity > 1 && (
                    <p className="text-xs text-amber-700 mt-0.5">
                        Пачка {item.product.pack_quantity} шт · разом {item.quantity * item.product.pack_quantity} шт
                    </p>
                )}
                <p className="text-sm font-medium text-gray-700 mt-1">{item.product.price_formatted}</p>
            </div>

            {/* Qty + subtotal + remove */}
            <div className="flex flex-col items-end gap-2">
                <p className="text-sm font-bold text-gray-900">{item.subtotal_formatted}</p>

                <div className="flex items-center gap-2">
                    <button
                        onClick={() => handleQtyChange(qty - 1)}
                        className="w-7 h-7 rounded border border-gray-300 flex items-center justify-center text-sm hover:bg-gray-50"
                        disabled={qty <= 1}
                    >
                        −
                    </button>
                    <span className="w-6 text-center text-sm font-medium">{qty}</span>
                    <button
                        onClick={() => handleQtyChange(qty + 1)}
                        className="w-7 h-7 rounded border border-gray-300 flex items-center justify-center text-sm hover:bg-gray-50"
                        disabled={qty >= item.product.stock}
                    >
                        +
                    </button>
                </div>

                <button
                    onClick={() => onRemove(item.id)}
                    className="text-xs text-red-500 hover:text-red-700 transition-colors"
                >
                    Видалити
                </button>
            </div>
        </div>
    );
}

export default function Cart({ items, total, total_formatted }) {
    const handleQuantityChange = (itemId, quantity) => {
        router.patch(`/cart/items/${itemId}`, { quantity }, { preserveScroll: true });
    };

    const handleRemove = (itemId) => {
        router.delete(`/cart/items/${itemId}`, { preserveScroll: true });
    };

    return (
        <ShopLayout>
            <Head title="Кошик — Сорочки ОПТ" />

            <div className="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <h1 className="text-2xl font-bold text-gray-900 mb-6">Кошик</h1>

                {items.length === 0 ? (
                    <div className="text-center py-16">
                        <div className="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg className="w-12 h-12 text-gray-400" fill="none" viewBox="0 0 24 24" strokeWidth={1.5} stroke="currentColor">
                                <path strokeLinecap="round" strokeLinejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                            </svg>
                        </div>
                        <h2 className="text-xl font-semibold text-gray-900 mb-2">Кошик порожній</h2>
                        <p className="text-gray-500 mb-6">Додайте товари з нашого каталогу</p>
                        <Link
                            href="/shop"
                            className="inline-block bg-amber-500 text-white font-semibold px-8 py-3 rounded-lg hover:bg-amber-600 transition-colors"
                        >
                            До каталогу
                        </Link>
                    </div>
                ) : (
                    <div className="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        {/* Items list */}
                        <div className="lg:col-span-2">
                            <div className="bg-white rounded-lg shadow-sm p-6">
                                {items.map(item => (
                                    <CartItem
                                        key={item.id}
                                        item={item}
                                        onQuantityChange={handleQuantityChange}
                                        onRemove={handleRemove}
                                    />
                                ))}
                            </div>
                        </div>

                        {/* Summary */}
                        <div>
                            <div className="bg-white rounded-lg shadow-sm p-6 sticky top-20">
                                <h2 className="font-semibold text-gray-900 mb-4 text-lg">Підсумок</h2>

                                <div className="space-y-2 mb-4">
                                    {items.filter(i => i.product).map(item => (
                                        <div key={item.id} className="flex justify-between text-sm text-gray-600">
                                            <span className="truncate mr-2">{item.product.name} ×{item.quantity}</span>
                                            <span className="flex-shrink-0">{item.subtotal_formatted}</span>
                                        </div>
                                    ))}
                                </div>

                                <div className="border-t border-gray-100 pt-4 flex justify-between font-bold text-gray-900 text-lg mb-6">
                                    <span>Разом:</span>
                                    <span>{total_formatted}</span>
                                </div>

                                <Link
                                    href="/checkout"
                                    className="block w-full bg-amber-500 text-white text-center font-semibold py-3 px-6 rounded-lg hover:bg-amber-600 transition-colors"
                                >
                                    Оформити замовлення
                                </Link>

                                <Link
                                    href="/shop"
                                    className="block w-full text-center text-sm text-gray-500 hover:text-gray-700 mt-3 transition-colors"
                                >
                                    Продовжити покупки
                                </Link>
                            </div>
                        </div>
                    </div>
                )}
            </div>
        </ShopLayout>
    );
}
