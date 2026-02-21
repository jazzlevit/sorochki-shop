import ShopLayout from '@/Layouts/ShopLayout';
import { Head, Link } from '@inertiajs/react';

const STATUS_LABELS = {
    pending: 'Очікує підтвердження',
    processing: 'В обробці',
    shipped: 'Відправлено',
    completed: 'Виконано',
    cancelled: 'Скасовано',
};

export default function OrderConfirmation({ order }) {
    return (
        <ShopLayout>
            <Head title={`Замовлення #${order.id} — Rubashki Shop`} />

            <div className="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                {/* Success header */}
                <div className="text-center mb-8">
                    <div className="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg className="w-8 h-8 text-green-600" fill="none" viewBox="0 0 24 24" strokeWidth={1.5} stroke="currentColor">
                            <path strokeLinecap="round" strokeLinejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </div>
                    <h1 className="text-2xl font-bold text-gray-900">Дякуємо за замовлення!</h1>
                    <p className="text-gray-500 mt-1">
                        Замовлення №{order.id} від {order.created_at} успішно оформлено
                    </p>
                </div>

                {/* Order card */}
                <div className="bg-white rounded-lg shadow-sm overflow-hidden">
                    {/* Status bar */}
                    <div className="bg-amber-50 border-b border-amber-100 px-6 py-4 flex items-center justify-between">
                        <span className="text-sm font-medium text-amber-800">
                            Статус: {STATUS_LABELS[order.status] || order.status}
                        </span>
                        <span className="text-sm text-gray-500">
                            На вашу пошту {order.customer_email} надіслано підтвердження
                        </span>
                    </div>

                    <div className="p-6 space-y-6">
                        {/* Customer info */}
                        <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <h3 className="text-xs font-medium text-gray-500 uppercase tracking-wide mb-2">Покупець</h3>
                                <p className="text-sm font-semibold text-gray-900">{order.customer_name}</p>
                                <p className="text-sm text-gray-600">{order.customer_email}</p>
                                {order.customer_phone && (
                                    <p className="text-sm text-gray-600">{order.customer_phone}</p>
                                )}
                            </div>
                            <div>
                                <h3 className="text-xs font-medium text-gray-500 uppercase tracking-wide mb-2">Адреса доставки</h3>
                                <p className="text-sm text-gray-900">{order.shipping_address}</p>
                            </div>
                        </div>

                        {order.notes && (
                            <div>
                                <h3 className="text-xs font-medium text-gray-500 uppercase tracking-wide mb-2">Коментар</h3>
                                <p className="text-sm text-gray-600">{order.notes}</p>
                            </div>
                        )}

                        {/* Items */}
                        <div>
                            <h3 className="text-xs font-medium text-gray-500 uppercase tracking-wide mb-3">Товари</h3>
                            <div className="divide-y divide-gray-100">
                                {order.items.map(item => (
                                    <div key={item.id} className="py-3 flex justify-between items-start">
                                        <div>
                                            <p className="text-sm font-medium text-gray-900">{item.product_name}</p>
                                            <p className="text-xs text-gray-500">
                                                {item.size && `Розмір: ${item.size} • `}
                                                {item.quantity} × {item.product_price_formatted}
                                            </p>
                                        </div>
                                        <p className="text-sm font-semibold text-gray-900">{item.subtotal_formatted}</p>
                                    </div>
                                ))}
                            </div>

                            <div className="border-t border-gray-100 pt-3 flex justify-between font-bold text-gray-900 mt-2">
                                <span>Разом:</span>
                                <span className="text-lg">{order.total_formatted}</span>
                            </div>
                        </div>
                    </div>
                </div>

                {/* Actions */}
                <div className="mt-6 flex flex-col sm:flex-row gap-3 justify-center">
                    <Link
                        href="/shop"
                        className="inline-block bg-amber-500 text-white font-semibold px-8 py-3 rounded-lg hover:bg-amber-600 transition-colors text-center"
                    >
                        Продовжити покупки
                    </Link>
                    <Link
                        href="/orders"
                        className="inline-block border border-gray-300 text-gray-700 font-semibold px-8 py-3 rounded-lg hover:bg-gray-50 transition-colors text-center"
                    >
                        Мої замовлення
                    </Link>
                </div>
            </div>
        </ShopLayout>
    );
}
