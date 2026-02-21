import React from 'react';
import { Link } from '@inertiajs/react';
import { useCartContext } from '../providers/CartProvider';

/**
 * Floating bar at the bottom of menu pages.
 * Shows item count, subtotal, and total points. Links to /cart.
 */
export default function CartFloatingBar() {
    const { itemCount, subtotal, totalPoints } = useCartContext();

    if (itemCount === 0) return null;

    return (
        <div className="fixed bottom-0 left-0 right-0 z-50 flex justify-center pointer-events-none">
            <div className="w-full max-w-md px-4 pb-4 pointer-events-auto">
                <Link href="/cart">
                    <div className="bg-primary text-white rounded-2xl px-5 py-4 flex items-center justify-between shadow-xl shadow-primary/20 hover:shadow-2xl hover:shadow-primary/30 transition-shadow">
                        <div className="flex items-center gap-3">
                            <div className="bg-white/20 text-white w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold">
                                {itemCount}
                            </div>
                            <span className="font-semibold text-sm">Ver Carrito</span>
                        </div>
                        <div className="flex items-center gap-3">
                            <span className="font-bold text-lg">${subtotal.toFixed(2)}</span>
                            {totalPoints > 0 && (
                                <span className="text-xs text-white/70 font-medium">+{totalPoints} pts</span>
                            )}
                        </div>
                    </div>
                </Link>
            </div>
        </div>
    );
}
