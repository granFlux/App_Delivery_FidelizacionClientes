import React from 'react';
import { usePage } from '@inertiajs/react';
import { CartProvider, useCartContext } from '../providers/CartProvider';

export default function ClientLayout({ children, customerName, points }) {
    const { restaurant } = usePage().props;

    return (
        <CartProvider restaurantCode={restaurant?.code || 'default'}>
            <div className="max-w-md mx-auto min-h-screen relative pb-24 overflow-hidden shadow-2xl bg-background-light">
                {/* Header — only show when customerName is provided */}
                {customerName && (
                    <header className="px-6 pt-12 pb-4 flex justify-between items-center bg-surface-light rounded-b-3xl shadow-[0_4px_20px_-2px_rgba(0,0,0,0.05)] z-10 sticky top-0">
                        <div className="flex items-center gap-3">
                            <div className="h-12 w-12 rounded-full overflow-hidden border-2 border-primary/10 p-0.5">
                                <div className="h-full w-full rounded-full bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center">
                                    <span className="material-icons-round text-gray-500 text-xl">person</span>
                                </div>
                            </div>
                            <div>
                                <p className="text-sm text-gray-500 font-medium">Hola,</p>
                                <h2 className="text-xl font-bold text-primary leading-tight">{customerName || 'Invitado'}</h2>
                            </div>
                        </div>
                        {points !== undefined && (
                            <div className="bg-primary text-white px-4 py-2 rounded-full flex items-center gap-2 shadow-lg transform hover:scale-105 transition-transform duration-200 cursor-pointer">
                                <span className="material-icons-round text-lg">stars</span>
                                <span className="font-bold text-sm tracking-wide">{points.toLocaleString()} Puntos</span>
                            </div>
                        )}
                    </header>
                )}

                {/* Main Content */}
                <main className="flex-1">
                    {children}
                </main>

                {/* Bottom Navigation */}
                <nav className="fixed bottom-0 w-full max-w-md bg-white border-t border-gray-100 pb-6 pt-3 px-6 z-50 flex justify-between items-center rounded-t-3xl shadow-[0_-5px_20px_-5px_rgba(0,0,0,0.1)]">
                    <NavItem icon="home" label="Inicio" active href="/" />
                    <NavItem icon="card_giftcard" label="Recompensas" href="/rewards" />
                    <div className="relative -top-8">
                        <button className="bg-primary text-white h-14 w-14 rounded-full flex items-center justify-center shadow-xl shadow-primary/30 transform transition-transform active:scale-95 border-4 border-white">
                            <span className="material-icons-round text-2xl">qr_code_scanner</span>
                        </button>
                    </div>
                    <CartNavItem />
                    <NavItem icon="person_outline" label="Perfil" />
                </nav>
            </div>
        </CartProvider>
    );
}

function CartNavItem() {
    const { itemCount } = useCartContext();
    return (
        <a href="/cart" className="flex flex-col items-center gap-1 text-gray-400 hover:text-primary transition-colors relative">
            <div className="relative">
                <span className="material-icons-outlined text-2xl">shopping_cart</span>
                {itemCount > 0 && (
                    <span className="absolute -top-2 -right-2 bg-red-500 text-white text-[10px] font-bold min-w-[18px] h-[18px] rounded-full flex items-center justify-center px-1 shadow-sm animate-bounce-once">
                        {itemCount > 99 ? '99+' : itemCount}
                    </span>
                )}
            </div>
            <span className="text-[10px] font-medium">Carrito</span>
        </a>
    );
}

function NavItem({ icon, label, active = false, href }) {
    const classes = active
        ? 'flex flex-col items-center gap-1 text-primary'
        : 'flex flex-col items-center gap-1 text-gray-400 hover:text-primary transition-colors';

    const Tag = href ? 'a' : 'button';

    return (
        <Tag href={href} className={classes}>
            <span className={`material-icons-${active ? 'round' : 'outlined'} text-2xl`}>{icon}</span>
            <span className={`text-[10px] ${active ? 'font-bold' : 'font-medium'}`}>{label}</span>
        </Tag>
    );
}
