import React from 'react';
import { Link } from '@inertiajs/react';
import ClientLayout from '../../Components/layout/ClientLayout';
import { useCartContext } from '../../Components/providers/CartProvider';

/**
 * Cart page — wraps content in ClientLayout so CartProvider is available.
 * Cart logic lives in CartContent (child of ClientLayout/CartProvider).
 */
export default function Cart(props) {
    return (
        <ClientLayout>
            <CartContent {...props} />
        </ClientLayout>
    );
}

function CartContent({ restaurantName, acceptsDelivery, acceptsTakeaway }) {
    const { items, updateQuantity, removeItem, clearCart, subtotal, totalPoints, itemCount } = useCartContext();

    if (itemCount === 0) {
        return (
            <div className="flex flex-col items-center justify-center min-h-[60vh] px-6 text-center">
                <div className="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-6">
                    <span className="material-icons-outlined text-4xl text-gray-300">shopping_cart</span>
                </div>
                <h2 className="text-xl font-bold text-primary mb-2">Tu carrito está vacío</h2>
                <p className="text-sm text-gray-500 mb-6">Explorá el menú y agregá tus platos favoritos</p>
                <Link
                    href="/menu"
                    className="bg-primary text-white px-8 py-3 rounded-xl font-bold text-sm shadow-lg hover:shadow-xl transition-shadow"
                >
                    Ver Menú
                </Link>
            </div>
        );
    }

    const deliveryFee = 2.99;
    const total = subtotal + deliveryFee;

    return (
        <>
            {/* Header */}
            <div className="px-6 pt-6 pb-4 flex items-center justify-between">
                <div className="flex items-center gap-3">
                    <Link
                        href="/menu"
                        className="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-gray-200 transition-colors"
                    >
                        <span className="material-icons-round">arrow_back</span>
                    </Link>
                    <h1 className="text-xl font-bold text-primary">Tu Pedido</h1>
                </div>
                <button
                    onClick={clearCart}
                    className="text-xs font-medium text-red-500 hover:text-red-600 transition-colors"
                >
                    Vaciar
                </button>
            </div>

            {/* Cart Items */}
            <div className="px-6 space-y-3">
                {items.map((item) => (
                    <div key={item.key} className="bg-white rounded-2xl p-4 shadow-[0_2px_12px_-4px_rgba(0,0,0,0.06)] flex gap-4">
                        {/* Image */}
                        <div className="flex-shrink-0">
                            {item.image ? (
                                <img
                                    src={item.image}
                                    alt={item.name}
                                    className="w-16 h-16 rounded-xl object-cover"
                                />
                            ) : (
                                <div className="w-16 h-16 rounded-xl bg-gray-100 flex items-center justify-center">
                                    <span className="material-icons-outlined text-xl text-gray-300">restaurant</span>
                                </div>
                            )}
                        </div>

                        {/* Item info */}
                        <div className="flex-1 min-w-0">
                            <div className="flex items-start justify-between">
                                <div>
                                    <h4 className="font-bold text-sm text-primary">{item.name}</h4>
                                    {item.variant && (
                                        <p className="text-xs text-gray-400">{item.variant.name}</p>
                                    )}
                                    {item.modifiers?.length > 0 && (
                                        <p className="text-xs text-gray-400 line-clamp-1">
                                            {item.modifiers.map(m => m.name).join(', ')}
                                        </p>
                                    )}
                                </div>
                                <span className="font-bold text-sm text-primary ml-2">
                                    ${(item.price * item.quantity).toFixed(2)}
                                </span>
                            </div>

                            {/* Quantity controls */}
                            <div className="flex items-center justify-between mt-3">
                                <div className="flex items-center gap-3 bg-gray-50 rounded-full px-1 py-1">
                                    <button
                                        onClick={() => updateQuantity(item.key, item.quantity - 1)}
                                        className="w-7 h-7 rounded-full bg-white flex items-center justify-center text-gray-500 shadow-sm hover:text-primary transition-colors"
                                    >
                                        <span className="material-icons-round text-sm">
                                            {item.quantity === 1 ? 'delete' : 'remove'}
                                        </span>
                                    </button>
                                    <span className="text-sm font-bold text-primary w-4 text-center">{item.quantity}</span>
                                    <button
                                        onClick={() => updateQuantity(item.key, item.quantity + 1)}
                                        className="w-7 h-7 rounded-full bg-primary text-white flex items-center justify-center shadow-sm"
                                    >
                                        <span className="material-icons-round text-sm">add</span>
                                    </button>
                                </div>
                                <button
                                    onClick={() => removeItem(item.key)}
                                    className="text-xs text-gray-400 hover:text-red-500 transition-colors"
                                >
                                    Eliminar
                                </button>
                            </div>
                        </div>
                    </div>
                ))}
            </div>

            {/* Add more */}
            <div className="px-6 mt-4">
                <Link
                    href="/menu"
                    className="flex items-center gap-2 text-sm font-medium text-primary/60 hover:text-primary transition-colors"
                >
                    <span className="material-icons-round text-lg">add_circle_outline</span>
                    Agregar más productos
                </Link>
            </div>

            {/* Price Summary */}
            <div className="px-6 mt-6 pb-28">
                <div className="bg-white rounded-2xl p-5 shadow-[0_2px_12px_-4px_rgba(0,0,0,0.06)] space-y-3">
                    <div className="flex justify-between text-sm">
                        <span className="text-gray-500">Subtotal</span>
                        <span className="font-medium text-primary">${subtotal.toFixed(2)}</span>
                    </div>
                    <div className="flex justify-between text-sm">
                        <span className="text-gray-500">Envío</span>
                        <span className="font-medium text-primary">${deliveryFee.toFixed(2)}</span>
                    </div>
                    <hr className="border-gray-100" />
                    <div className="flex justify-between items-center">
                        <span className="font-bold text-primary">Total a pagar</span>
                        <span className="text-2xl font-bold text-primary">${total.toFixed(2)}</span>
                    </div>
                    {totalPoints > 0 && (
                        <div className="flex items-center gap-2 text-xs text-primary/60 bg-primary/5 px-3 py-2 rounded-lg">
                            <span className="material-icons-round text-sm">stars</span>
                            <span>Vas a ganar <strong className="text-primary">+{totalPoints} puntos</strong> con esta compra</span>
                        </div>
                    )}
                </div>

                {/* Checkout Button */}
                <button
                    className="w-full mt-6 bg-primary text-white py-4 rounded-2xl font-bold text-base shadow-xl shadow-primary/20 hover:shadow-2xl active:scale-[0.98] transition-all flex items-center justify-center gap-3"
                >
                    <span>Realizar Pedido</span>
                    <span className="font-bold">${total.toFixed(2)}</span>
                </button>
            </div>
        </>
    );
}
