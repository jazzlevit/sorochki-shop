import ShopLayout from '@/Layouts/ShopLayout';
import { Head, Link } from '@inertiajs/react';

const STATUS_LABELS = {
    pending: 'Очікує',
    processing: 'В обробці',
    shipped: 'Відправлено',
    completed: 'Виконано',
    cancelled: 'Скасовано',
};

const STATUS_COLORS = {
    pending: 'bg-yellow-100 text-yellow-800',
    processing: 'bg-blue-100 text-blue-800',
    shipped: 'bg-purple-100 text-purple-800',
    completed: 'bg-green-100 text-green-800',
    cancelled: 'bg-red-100 text-red-800',
};

export default function Show({ order }) {
    return (
        <ShopLayout>
            <Head title={`Замовлення #${order.id} — Сорочки ОПТ`} />

            <div className="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                {/* Breadcrumb */}
                <nav className="text-sm text-gray-500 mb-6">
                    <Link href="/" className="hover:text-gray-700">Головна</Link>
                    <span className="mx-2">/</span>
                    <Link href="/orders" className="hover:text-gray-700">Мої замовлення</Link>
                    <span className="mx-2">/</span>
                    <span className="text-gray-900">Замовлення #{order.id}</span>
                </nav>

                {/* Header */}
                <div className="flex items-center justify-between mb-6">
                    <h1 className="text-2xl font-bold text-gray-900">Замовлення #{order.id}</h1>
                    <span className={`text-sm font-medium px-3 py-1 rounded-full ${STATUS_COLORS[order.status] || 'bg-gray-100 text-gray-600'}`}>
                        {STATUS_LABELS[order.status] || order.status}
                    </span>
                </div>

                <div className="bg-white rounded-lg shadow-sm overflow-hidden">
                    {/* Meta bar */}
                    <div className="bg-gray-50 border-b border-gray-100 px-6 py-3 text-sm text-gray-500">
                        Оформлено {order.created_at}
                    </div>

                    <div className="p-6 space-y-6">
                        {/* Customer + Shipping */}
                        <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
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
                                    <div key={item.id} className="py-3 flex justify-between items-start gap-4">
                                        <div className="flex-1 min-w-0">
                                            {item.product_slug ? (
                                                <Link
                                                    href={`/shop/products/${item.product_slug}`}
                                                    className="text-sm font-medium text-gray-900 hover:text-amber-600 transition-colors"
                                                >
                                                    {item.product_name}
                                                </Link>
                                            ) : (
                                                <p className="text-sm font-medium text-gray-900">{item.product_name}</p>
                                            )}
                                            <p className="text-xs text-gray-500 mt-0.5">
                                                {item.size && `Розмір: ${item.size} · `}
                                                {item.quantity} × {item.product_price_formatted}
                                            </p>
                                        </div>
                                        <p className="text-sm font-semibold text-gray-900 flex-shrink-0">{item.subtotal_formatted}</p>
                                    </div>
                                ))}
                            </div>

                            <div className="border-t border-gray-100 pt-4 mt-2 flex justify-between font-bold text-gray-900">
                                <span>Разом:</span>
                                <span className="text-lg">{order.total_formatted}</span>
                            </div>
                        </div>
                    </div>
                </div>

                {/* Actions */}
                <div className="mt-6 flex flex-col sm:flex-row gap-3">
                    <Link
                        href="/orders"
                        className="inline-block border border-gray-300 text-gray-700 font-semibold px-6 py-2.5 rounded-lg hover:bg-gray-50 transition-colors text-center text-sm"
                    >
                        ← Мої замовлення
                    </Link>
                    <Link
                        href="/shop"
                        className="inline-block bg-amber-500 text-white font-semibold px-6 py-2.5 rounded-lg hover:bg-amber-600 transition-colors text-center text-sm"
                    >
                        Продовжити покупки
                    </Link>
                </div>
            </div>
        </ShopLayout>
    );
}
