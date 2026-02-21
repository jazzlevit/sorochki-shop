import ShopLayout from '@/Layouts/ShopLayout';
import { Head, Link, useForm } from '@inertiajs/react';

export default function Checkout({ items, total_formatted, user }) {
    const { data, setData, post, processing, errors } = useForm({
        customer_name: user?.name || '',
        customer_email: user?.email || '',
        customer_phone: '',
        shipping_address: '',
        notes: '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        post('/orders');
    };

    if (items.length === 0) {
        return (
            <ShopLayout>
                <Head title="Оформлення замовлення — Rubashki Shop" />
                <div className="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-16 text-center">
                    <h1 className="text-2xl font-bold text-gray-900 mb-4">Кошик порожній</h1>
                    <p className="text-gray-500 mb-6">Додайте товари перед оформленням замовлення</p>
                    <Link href="/shop" className="inline-block bg-amber-500 text-white font-semibold px-8 py-3 rounded-lg hover:bg-amber-600 transition-colors">
                        До каталогу
                    </Link>
                </div>
            </ShopLayout>
        );
    }

    return (
        <ShopLayout>
            <Head title="Оформлення замовлення — Rubashki Shop" />

            <div className="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <h1 className="text-2xl font-bold text-gray-900 mb-6">Оформлення замовлення</h1>

                <div className="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    {/* Form */}
                    <div className="lg:col-span-2">
                        <form onSubmit={handleSubmit} className="bg-white rounded-lg shadow-sm p-6 space-y-5">
                            <h2 className="font-semibold text-gray-900 text-lg mb-2">Контактна інформація</h2>

                            <div>
                                <label className="block text-sm font-medium text-gray-700 mb-1">
                                    Ім'я та прізвище *
                                </label>
                                <input
                                    type="text"
                                    value={data.customer_name}
                                    onChange={e => setData('customer_name', e.target.value)}
                                    className="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-amber-500 focus:border-amber-500"
                                    placeholder="Іван Іваненко"
                                />
                                {errors.customer_name && (
                                    <p className="mt-1 text-xs text-red-600">{errors.customer_name}</p>
                                )}
                            </div>

                            <div>
                                <label className="block text-sm font-medium text-gray-700 mb-1">
                                    Email *
                                </label>
                                <input
                                    type="email"
                                    value={data.customer_email}
                                    onChange={e => setData('customer_email', e.target.value)}
                                    className="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-amber-500 focus:border-amber-500"
                                    placeholder="ivan@example.com"
                                />
                                {errors.customer_email && (
                                    <p className="mt-1 text-xs text-red-600">{errors.customer_email}</p>
                                )}
                            </div>

                            <div>
                                <label className="block text-sm font-medium text-gray-700 mb-1">
                                    Телефон
                                </label>
                                <input
                                    type="tel"
                                    value={data.customer_phone}
                                    onChange={e => setData('customer_phone', e.target.value)}
                                    className="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-amber-500 focus:border-amber-500"
                                    placeholder="+380 50 123 45 67"
                                />
                                {errors.customer_phone && (
                                    <p className="mt-1 text-xs text-red-600">{errors.customer_phone}</p>
                                )}
                            </div>

                            <div>
                                <label className="block text-sm font-medium text-gray-700 mb-1">
                                    Адреса доставки *
                                </label>
                                <textarea
                                    value={data.shipping_address}
                                    onChange={e => setData('shipping_address', e.target.value)}
                                    rows={3}
                                    className="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-amber-500 focus:border-amber-500"
                                    placeholder="м. Київ, вул. Хрещатик, 1, кв. 10"
                                />
                                {errors.shipping_address && (
                                    <p className="mt-1 text-xs text-red-600">{errors.shipping_address}</p>
                                )}
                            </div>

                            <div>
                                <label className="block text-sm font-medium text-gray-700 mb-1">
                                    Коментар до замовлення
                                </label>
                                <textarea
                                    value={data.notes}
                                    onChange={e => setData('notes', e.target.value)}
                                    rows={2}
                                    className="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-amber-500 focus:border-amber-500"
                                    placeholder="Ваші побажання або уточнення..."
                                />
                            </div>

                            <button
                                type="submit"
                                disabled={processing}
                                className="w-full bg-amber-500 text-white font-semibold py-3 px-6 rounded-lg hover:bg-amber-600 transition-colors disabled:opacity-50 disabled:cursor-not-allowed mt-4"
                            >
                                {processing ? 'Оформлюємо...' : 'Підтвердити замовлення'}
                            </button>
                        </form>
                    </div>

                    {/* Order summary */}
                    <div>
                        <div className="bg-white rounded-lg shadow-sm p-6 sticky top-20">
                            <h2 className="font-semibold text-gray-900 mb-4 text-lg">Ваше замовлення</h2>

                            <div className="space-y-3 mb-4">
                                {items.filter(i => i.product).map(item => (
                                    <div key={item.id} className="flex gap-3">
                                        <div className="w-12 h-12 flex-shrink-0 bg-gray-100 rounded overflow-hidden">
                                            {item.product.cover_image && (
                                                <img src={item.product.cover_image} alt={item.product.name} className="w-full h-full object-cover" />
                                            )}
                                        </div>
                                        <div className="flex-1 min-w-0">
                                            <p className="text-xs font-medium text-gray-900 truncate">{item.product.name}</p>
                                            {item.size && <p className="text-xs text-gray-500">Розмір: {item.size}</p>}
                                            <p className="text-xs text-gray-500">×{item.quantity}</p>
                                        </div>
                                        <p className="text-xs font-semibold text-gray-900 flex-shrink-0">{item.subtotal_formatted}</p>
                                    </div>
                                ))}
                            </div>

                            <div className="border-t border-gray-100 pt-4 flex justify-between font-bold text-gray-900">
                                <span>Разом:</span>
                                <span>{total_formatted}</span>
                            </div>

                            <Link
                                href="/cart"
                                className="block text-center text-xs text-amber-600 hover:text-amber-700 mt-3 transition-colors"
                            >
                                ← Змінити кошик
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </ShopLayout>
    );
}
