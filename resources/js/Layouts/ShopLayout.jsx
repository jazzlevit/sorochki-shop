import { Link, usePage } from '@inertiajs/react';
import { useState, useRef, useEffect } from 'react';

function CatalogMegaMenu({ categories }) {
    const [open, setOpen] = useState(false);
    const ref = useRef(null);

    // Close when clicking outside
    useEffect(() => {
        function handleClick(e) {
            if (ref.current && !ref.current.contains(e.target)) setOpen(false);
        }
        document.addEventListener('mousedown', handleClick);
        return () => document.removeEventListener('mousedown', handleClick);
    }, []);

    return (
        <div ref={ref} className="relative">
            <button
                onClick={() => setOpen(o => !o)}
                className={`flex items-center gap-1.5 text-sm font-medium transition-colors ${
                    open ? 'text-amber-600' : 'text-gray-600 hover:text-gray-900'
                }`}
            >
                Каталог
                <svg
                    className={`w-3.5 h-3.5 transition-transform duration-200 ${open ? 'rotate-180' : ''}`}
                    fill="none" viewBox="0 0 24 24" strokeWidth={2} stroke="currentColor"
                >
                    <path strokeLinecap="round" strokeLinejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                </svg>
            </button>

            {open && (
                <div className="absolute top-full left-0 mt-2 bg-white rounded-xl shadow-xl border border-gray-100 z-50 p-5"
                    style={{ minWidth: 280, maxWidth: 680, width: 'max-content' }}
                >
                    <div
                        className="grid gap-x-8 gap-y-1"
                        style={{ gridTemplateColumns: `repeat(${Math.min(categories.length, 3)}, minmax(160px, 1fr))` }}
                    >
                        {categories.map(cat => (
                            <div key={cat.id} className="mb-3">
                                <Link
                                    href={`/shop/category/${cat.slug}`}
                                    onClick={() => setOpen(false)}
                                    className="block text-xs font-bold text-gray-900 uppercase tracking-wider hover:text-amber-600 transition-colors mb-1.5"
                                >
                                    {cat.name}
                                </Link>

                                {cat.children?.length > 0 && (
                                    <ul className="space-y-0.5">
                                        {cat.children.map(child => (
                                            <li key={child.id}>
                                                <Link
                                                    href={`/shop/category/${child.slug}`}
                                                    onClick={() => setOpen(false)}
                                                    className="text-sm text-gray-500 hover:text-amber-600 transition-colors leading-relaxed"
                                                >
                                                    {child.name}
                                                </Link>
                                            </li>
                                        ))}
                                    </ul>
                                )}
                            </div>
                        ))}
                    </div>

                    <div className="border-t border-gray-100 mt-3 pt-3">
                        <Link
                            href="/shop"
                            onClick={() => setOpen(false)}
                            className="text-sm font-medium text-amber-600 hover:text-amber-700 transition-colors"
                        >
                            Переглянути всі товари →
                        </Link>
                    </div>
                </div>
            )}
        </div>
    );
}

export default function ShopLayout({ children }) {
    const { auth, cartCount, flash } = usePage().props;
    const categories = usePage().props.categories ?? [];
    const [mobileMenuOpen, setMobileMenuOpen] = useState(false);
    const [expandedMobile, setExpandedMobile] = useState(null);

    return (
        <div className="min-h-screen bg-gray-50 flex flex-col">
            {/* Flash messages */}
            {flash?.success && (
                <div className="bg-green-100 border border-green-400 text-green-800 px-4 py-3 text-center text-sm">
                    {flash.success}
                </div>
            )}
            {flash?.error && (
                <div className="bg-red-100 border border-red-400 text-red-800 px-4 py-3 text-center text-sm">
                    {flash.error}
                </div>
            )}

            {/* Header */}
            <header className="bg-white shadow-sm sticky top-0 z-50">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div className="flex items-center justify-between h-16">

                        {/* Logo */}
                        <Link href="/" className="flex items-center gap-2 flex-shrink-0">
                            <span className="text-2xl font-bold text-gray-900 tracking-tight">Rubashki</span>
                            <span className="text-2xl font-light text-amber-500">Shop</span>
                        </Link>

                        {/* Desktop nav */}
                        <nav className="hidden md:flex items-center gap-6">
                            <Link
                                href="/shop"
                                className="text-sm font-medium text-gray-600 hover:text-gray-900 transition-colors"
                            >
                                Всі товари
                            </Link>
                            {categories.length > 0 && (
                                <CatalogMegaMenu categories={categories} />
                            )}
                        </nav>

                        {/* Right side */}
                        <div className="flex items-center gap-4">
                            {/* Cart */}
                            <Link href="/cart" className="relative p-2 text-gray-600 hover:text-gray-900 transition-colors">
                                <svg className="w-6 h-6" fill="none" viewBox="0 0 24 24" strokeWidth={1.5} stroke="currentColor">
                                    <path strokeLinecap="round" strokeLinejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                                </svg>
                                {cartCount > 0 && (
                                    <span className="absolute -top-1 -right-1 bg-amber-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center">
                                        {cartCount > 99 ? '99+' : cartCount}
                                    </span>
                                )}
                            </Link>

                            {/* Auth */}
                            {auth?.user ? (
                                <div className="hidden md:flex items-center gap-3">
                                    <Link href="/orders" className="text-sm text-gray-600 hover:text-gray-900 transition-colors">
                                        Мої замовлення
                                    </Link>
                                    <Link href="/profile" className="text-sm text-gray-600 hover:text-gray-900 transition-colors">
                                        {auth.user.name}
                                    </Link>
                                    <Link href="/logout" method="post" as="button" className="text-sm text-gray-500 hover:text-gray-700 transition-colors">
                                        Вийти
                                    </Link>
                                </div>
                            ) : (
                                <div className="hidden md:flex items-center gap-3">
                                    <Link href="/login" className="text-sm text-gray-600 hover:text-gray-900 transition-colors">
                                        Увійти
                                    </Link>
                                    <Link href="/register" className="bg-amber-500 text-white text-sm px-4 py-2 rounded-md hover:bg-amber-600 transition-colors font-medium">
                                        Реєстрація
                                    </Link>
                                </div>
                            )}

                            {/* Mobile menu toggle */}
                            <button
                                className="md:hidden p-2 text-gray-600"
                                onClick={() => setMobileMenuOpen(o => !o)}
                            >
                                <svg className="w-6 h-6" fill="none" viewBox="0 0 24 24" strokeWidth={1.5} stroke="currentColor">
                                    {mobileMenuOpen
                                        ? <path strokeLinecap="round" strokeLinejoin="round" d="M6 18L18 6M6 6l12 12" />
                                        : <path strokeLinecap="round" strokeLinejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                                    }
                                </svg>
                            </button>
                        </div>
                    </div>

                    {/* Mobile menu */}
                    {mobileMenuOpen && (
                        <div className="md:hidden border-t border-gray-100 py-3 space-y-1">
                            <Link
                                href="/shop"
                                className="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 rounded-md"
                                onClick={() => setMobileMenuOpen(false)}
                            >
                                Всі товари
                            </Link>

                            {categories.map(cat => (
                                <div key={cat.id}>
                                    <div className="flex items-center justify-between">
                                        <Link
                                            href={`/shop/category/${cat.slug}`}
                                            className="flex-1 block px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 rounded-md"
                                            onClick={() => setMobileMenuOpen(false)}
                                        >
                                            {cat.name}
                                        </Link>
                                        {cat.children?.length > 0 && (
                                            <button
                                                onClick={() => setExpandedMobile(expandedMobile === cat.id ? null : cat.id)}
                                                className="p-2 text-gray-400 hover:text-gray-600"
                                            >
                                                <svg
                                                    className={`w-4 h-4 transition-transform ${expandedMobile === cat.id ? 'rotate-180' : ''}`}
                                                    fill="none" viewBox="0 0 24 24" strokeWidth={2} stroke="currentColor"
                                                >
                                                    <path strokeLinecap="round" strokeLinejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                                </svg>
                                            </button>
                                        )}
                                    </div>

                                    {expandedMobile === cat.id && cat.children?.map(child => (
                                        <Link
                                            key={child.id}
                                            href={`/shop/category/${child.slug}`}
                                            onClick={() => setMobileMenuOpen(false)}
                                            className="block pl-7 pr-3 py-1.5 text-sm text-gray-500 hover:text-amber-600 hover:bg-amber-50 rounded-md transition-colors"
                                        >
                                            {child.name}
                                        </Link>
                                    ))}
                                </div>
                            ))}

                            <div className="border-t border-gray-100 pt-2 mt-2 space-y-1">
                                {auth?.user ? (
                                    <>
                                        <Link href="/orders" onClick={() => setMobileMenuOpen(false)} className="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 rounded-md">Мої замовлення</Link>
                                        <Link href="/profile" onClick={() => setMobileMenuOpen(false)} className="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 rounded-md">Профіль</Link>
                                        <Link href="/logout" method="post" as="button" className="block w-full text-left px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 rounded-md">Вийти</Link>
                                    </>
                                ) : (
                                    <>
                                        <Link href="/login" onClick={() => setMobileMenuOpen(false)} className="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 rounded-md">Увійти</Link>
                                        <Link href="/register" onClick={() => setMobileMenuOpen(false)} className="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 rounded-md">Реєстрація</Link>
                                    </>
                                )}
                            </div>
                        </div>
                    )}
                </div>
            </header>

            {/* Main content */}
            <main className="flex-1">
                {children}
            </main>

            {/* Footer */}
            <footer className="bg-gray-900 text-gray-400 mt-auto">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                    <div className="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <div>
                            <h3 className="text-white font-semibold mb-3">Сорочки ОПТ</h3>
                            <p className="text-sm">Якісний одяг для вашого стилю. Широкий вибір сорочок, футболок та светрів.</p>
                        </div>
                        <div>
                            <h3 className="text-white font-semibold mb-3">Каталог</h3>
                            <ul className="space-y-2 text-sm">
                                <li>
                                    <Link href="/shop" className="hover:text-white transition-colors">Усі товари</Link>
                                </li>
                                {categories.map(cat => (
                                    <li key={cat.id}>
                                        <Link href={`/shop/category/${cat.slug}`} className="hover:text-white transition-colors">
                                            {cat.name}
                                        </Link>
                                    </li>
                                ))}
                            </ul>
                        </div>
                        <div>
                            <h3 className="text-white font-semibold mb-3">Покупцям</h3>
                            <ul className="space-y-2 text-sm">
                                <li><Link href="/cart" className="hover:text-white transition-colors">Кошик</Link></li>
                                {auth?.user && (
                                    <li><Link href="/orders" className="hover:text-white transition-colors">Мої замовлення</Link></li>
                                )}
                            </ul>
                        </div>
                    </div>
                    <div className="border-t border-gray-800 mt-8 pt-8 text-center text-sm">
                        © {new Date().getFullYear()} Сорочки ОПТ. Усі права захищені.
                    </div>
                </div>
            </footer>
        </div>
    );
}
