import React, { createContext, useContext, useState, useEffect, useCallback, useMemo } from 'react';

const CartContext = createContext(null);

const CART_KEY_PREFIX = 'cart_';

/**
 * CartProvider manages cart state in localStorage.
 * Accepts restaurantCode as a prop (passed from layout).
 */
export function CartProvider({ restaurantCode = 'default', children }) {
    const storageKey = `${CART_KEY_PREFIX}${restaurantCode}`;

    const [items, setItems] = useState(() => {
        try {
            const stored = localStorage.getItem(storageKey);
            return stored ? JSON.parse(stored) : [];
        } catch {
            return [];
        }
    });

    // Persist to localStorage whenever items change
    useEffect(() => {
        localStorage.setItem(storageKey, JSON.stringify(items));
    }, [items, storageKey]);

    const addItem = useCallback((product, quantity = 1, variant = null, modifiers = []) => {
        setItems(prev => {
            const modifierKey = modifiers.map(m => m.id).sort().join(',');
            const key = `${product.id}-${variant?.id || 0}-${modifierKey}`;

            const existing = prev.find(item => item.key === key);
            if (existing) {
                return prev.map(item =>
                    item.key === key
                        ? { ...item, quantity: item.quantity + quantity }
                        : item
                );
            }

            const modifierTotal = modifiers.reduce((sum, m) => sum + m.price, 0);
            const variantExtra = variant?.priceModifier || 0;
            const unitPrice = product.price + variantExtra + modifierTotal;

            return [...prev, {
                key,
                productId: product.id,
                name: product.name,
                slug: product.slug,
                price: unitPrice,
                basePrice: product.price,
                quantity,
                image: product.image,
                points: product.points || 0,
                variant: variant ? { id: variant.id, name: variant.name, value: variant.value } : null,
                modifiers: modifiers.map(m => ({ id: m.id, name: m.name, price: m.price })),
            }];
        });
    }, []);

    const removeItem = useCallback((key) => {
        setItems(prev => prev.filter(item => item.key !== key));
    }, []);

    const updateQuantity = useCallback((key, quantity) => {
        if (quantity <= 0) {
            setItems(prev => prev.filter(item => item.key !== key));
            return;
        }
        setItems(prev => prev.map(item =>
            item.key === key ? { ...item, quantity } : item
        ));
    }, []);

    const clearCart = useCallback(() => {
        setItems([]);
    }, []);

    const itemCount = useMemo(() =>
        items.reduce((sum, item) => sum + item.quantity, 0),
        [items]);

    const subtotal = useMemo(() =>
        items.reduce((sum, item) => sum + item.price * item.quantity, 0),
        [items]);

    const totalPoints = useMemo(() =>
        items.reduce((sum, item) => sum + item.points * item.quantity, 0),
        [items]);

    const value = useMemo(() => ({
        items, addItem, removeItem, updateQuantity, clearCart,
        itemCount, subtotal, totalPoints,
    }), [items, addItem, removeItem, updateQuantity, clearCart, itemCount, subtotal, totalPoints]);

    return (
        <CartContext.Provider value={value}>
            {children}
        </CartContext.Provider>
    );
}

export function useCartContext() {
    const ctx = useContext(CartContext);
    if (!ctx) {
        // Return safe defaults when CartProvider is not mounted (e.g. pages without cart)
        return {
            items: [], addItem: () => { }, removeItem: () => { },
            updateQuantity: () => { }, clearCart: () => { },
            itemCount: 0, subtotal: 0, totalPoints: 0,
        };
    }
    return ctx;
}
