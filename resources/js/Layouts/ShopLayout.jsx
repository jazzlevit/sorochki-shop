import { Link, usePage } from '@inertiajs/react';
import { useState } from 'react';

function CategoryDropdown({ category }) {
    const [open, setOpen] = useState(false);

    if (!category.children || category.children.length === 0) {
        return (
            <Link
                href={`/shop/category/${category.slug}`}
                className="text-gray-600 hover:text-gray-900 text-sm font-medium transition-colors"
            >
                {category.name}
            </Link>
        );
    }

    return (
        <div className="relative" onMouseEnter={() => setOpen(true)} onMouseLeave={() => setOpen(false)}>
            <button className="flex items-center gap-1 text-gray-600 hover:text-gray-900 text-sm font-medium transition-colors">
                <Link href={`/shop/category/${category.slug}`}>{category.name}</Link>
                <svg className="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" strokeWidth={2} stroke="currentColor">
                    <path strokeLinecap="round" strokeLinejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                </svg>
            </button>

            {open && (
                <div className="absolute top-full left-0 mt-1 w-64 bg-white rounded-lg shadow-lg border border-gray-100 py-2 z-50">
                    {category.children.map(child => (
                        <Link
                            key={child.id}
                            href={`/shop/category/${child.slug}`}
                            className="flex items-center gap-3 px-4 py-2 text-sm text-gray-700 hover:bg-amber-50 hover:text-amber-700 transition-colors"
                        >
                            {child.photo_url && (
                                <img src={child.photo_url} alt="" className="w-8 h-8 rounded object-cover flex-shrink-0" />
                            )}
                            {child.name}
                        </Link>
                    ))}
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

                        {/* Desktop Nav — category dropdowns */}
                        <nav className="hidden md:flex items-center gap-6">
                            <Link href="/shop" className="text-gray-600 hover:text-gray-900 text-sm font-medium transition-colors">
                                Всі товари
                            </Link>
                            {categories.map(cat => (
                                <CategoryDropdown key={cat.id} category={cat} />
                            ))}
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
                                    <Link href="/orders" className="text-sm text-gray-600 hover:text-gray-900 transition-colors">Мої замовлення</Link>
                                    <Link href="/profile" className="text-sm text-gray-600 hover:text-gray-900 transition-colors">{auth.user.name}</Link>
                                    <Link href="/logout" method="post" as="button" className="text-sm text-gray-500 hover:text-gray-700 transition-colors">Вийти</Link>
                                </div>
                            ) : (
                                <div className="hidden md:flex items-center gap-3">
                                    <Link href="/login" className="text-sm text-gray-600 hover:text-gray-900 transition-colors">Увійти</Link>
                                    <Link href="/register" className="bg-amber-500 text-white text-sm px-4 py-2 rounded-md hover:bg-amber-600 transition-colors font-medium">Реєстрація</Link>
                                </div>
                            )}

                            {/* Mobile menu button */}
                            <button className="md:hidden p-2 text-gray-600" onClick={() => setMobileMenuOpen(!mobileMenuOpen)}>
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
                            <Link href="/shop" className="block px-2 py-2 text-sm text-gray-700 hover:bg-gray-50 rounded">Всі товари</Link>

                            {categories.map(cat => (
                                <div key={cat.id}>
                                    <button
                                        onClick={() => setExpandedMobile(expandedMobile === cat.id ? null : cat.id)}
                                        className="flex items-center justify-between w-full px-2 py-2 text-sm text-gray-700 hover:bg-gray-50 rounded"
                                    >
                                        <Link href={`/shop/category/${cat.slug}`} onClick={e => e.stopPropagation()}>
                                            {cat.name}
                                        </Link>
                                        {cat.children.length > 0 && (
                                            <svg className={`w-4 h-4 transition-transform ${expandedMobile === cat.id ? 'rotate-180' : ''}`} fill="none" viewBox="0 0 24 24" strokeWidth={2} stroke="currentColor">
                                                <path strokeLinecap="round" strokeLinejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                            </svg>
                                        )}
                                    </button>

                                    {expandedMobile === cat.id && cat.children.map(child => (
                                        <Link
                                            key={child.id}
                                            href={`/shop/category/${child.slug}`}
                                            className="block pl-6 px-2 py-1.5 text-sm text-gray-600 hover:bg-gray-50 rounded"
                                        >
                                            {child.name}
                                        </Link>
                                    ))}
                                </div>
                            ))}

                            <div className="border-t border-gray-100 pt-2 mt-2">
                                {auth?.user ? (
                                    <>
                                        <Link href="/orders" className="block px-2 py-2 text-sm text-gray-700 hover:bg-gray-50 rounded">Мої замовлення</Link>
                                        <Link href="/profile" className="block px-2 py-2 text-sm text-gray-700 hover:bg-gray-50 rounded">Профіль</Link>
                                        <Link href="/logout" method="post" as="button" className="block w-full text-left px-2 py-2 text-sm text-gray-700 hover:bg-gray-50 rounded">Вийти</Link>
                                    </>
                                ) : (
                                    <>
                                        <Link href="/login" className="block px-2 py-2 text-sm text-gray-700 hover:bg-gray-50 rounded">Увійти</Link>
                                        <Link href="/register" className="block px-2 py-2 text-sm text-gray-700 hover:bg-gray-50 rounded">Реєстрація</Link>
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
                            <h3 className="text-white font-semibold mb-3">Rubashki Shop</h3>
                            <p className="text-sm">Якісний одяг для вашого стилю. Широкий вибір сорочок, футболок та светрів.</p>
                        </div>
                        <div>
                            <h3 className="text-white font-semibold mb-3">Каталог</h3>
                            <ul className="space-y-2 text-sm">
                                <li><Link href="/shop" className="hover:text-white transition-colors">Усі товари</Link></li>
                                {categories.slice(0, 4).map(cat => (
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
                        © {new Date().getFullYear()} Rubashki Shop. Усі права захищені.
                    </div>
                </div>
            </footer>
        </div>
    );
}
