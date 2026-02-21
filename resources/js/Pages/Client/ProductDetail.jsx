import React, { useState, useMemo } from 'react';
import { Link } from '@inertiajs/react';
import ClientLayout from '../../Components/layout/ClientLayout';
import ProductGridCard from '../../Components/features/ProductGridCard';
import { useCartContext } from '../../Components/providers/CartProvider';

/**
 * ProductDetail page — wraps content in ClientLayout so CartProvider is available.
 * Cart logic lives in ProductDetailContent (child of ClientLayout/CartProvider).
 */
export default function ProductDetail(props) {
    return (
        <ClientLayout>
            <ProductDetailContent {...props} />
        </ClientLayout>
    );
}

function ProductDetailContent({ product, relatedProducts }) {
    const cart = useCartContext();
    const [selectedVariant, setSelectedVariant] = useState(
        product.variants?.length > 0 ? product.variants[0] : null
    );
    const [selectedModifiers, setSelectedModifiers] = useState([]);
    const [quantity, setQuantity] = useState(1);

    const modifierTotal = useMemo(() =>
        selectedModifiers.reduce((sum, m) => sum + m.price, 0),
        [selectedModifiers]);

    const variantExtra = selectedVariant?.priceModifier || 0;
    const unitPrice = product.price + variantExtra + modifierTotal;
    const totalPrice = unitPrice * quantity;
    const totalPoints = (product.points || 0) * quantity;

    const toggleModifier = (mod) => {
        setSelectedModifiers(prev => {
            const exists = prev.find(m => m.id === mod.id);
            if (exists) return prev.filter(m => m.id !== mod.id);
            return [...prev, mod];
        });
    };

    const handleAddToCart = () => {
        cart.addItem(product, quantity, selectedVariant, selectedModifiers);
        // Visual feedback could be added here
    };

    return (
        <>
            {/* Hero Image */}
            <div className="relative h-72 w-full bg-gray-200 overflow-hidden">
                {product.image ? (
                    <img
                        src={product.image}
                        alt={product.name}
                        className="w-full h-full object-cover"
                    />
                ) : (
                    <div className="w-full h-full bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                        <span className="material-icons-outlined text-6xl text-gray-300">restaurant</span>
                    </div>
                )}
                <Link
                    href="/menu"
                    className="absolute top-4 left-4 bg-white/90 backdrop-blur-sm text-primary w-10 h-10 rounded-full flex items-center justify-center shadow-md"
                >
                    <span className="material-icons-round">arrow_back</span>
                </Link>
            </div>

            {/* Product Info */}
            <div className="px-6 -mt-6 relative z-10">
                <div className="bg-white rounded-2xl shadow-lg p-5">
                    {product.category && (
                        <span className="text-[10px] uppercase tracking-wider font-bold text-gray-400 bg-gray-50 px-2 py-1 rounded-md">
                            {product.category}
                        </span>
                    )}
                    <h1 className="text-2xl font-bold text-primary mt-2 mb-2">{product.name}</h1>
                    <p className="text-sm text-gray-500 leading-relaxed mb-4">{product.description}</p>

                    <div className="flex items-center justify-between">
                        <div className="flex items-center gap-3">
                            <span className="text-2xl font-bold text-primary">${product.price.toFixed(2)}</span>
                            {product.comparePrice && (
                                <span className="text-lg text-gray-400 line-through">${product.comparePrice.toFixed(2)}</span>
                            )}
                        </div>
                        {product.points > 0 && (
                            <div className="flex items-center gap-1 bg-primary/5 px-3 py-1.5 rounded-full">
                                <span className="material-icons-round text-primary/60 text-sm">bolt</span>
                                <span className="text-sm font-medium text-primary/70">Gana {product.points} pts</span>
                            </div>
                        )}
                    </div>
                </div>
            </div>

            {/* Variants */}
            {product.variants?.length > 0 && (
                <div className="px-6 mt-6">
                    <h3 className="text-base font-bold text-primary mb-3">Tamaño / Variante</h3>
                    <div className="space-y-2">
                        {product.variants.map((v) => (
                            <label
                                key={v.id}
                                className={`flex items-center justify-between p-4 rounded-xl border-2 cursor-pointer transition-all ${selectedVariant?.id === v.id
                                    ? 'border-primary bg-primary/5'
                                    : 'border-gray-100 bg-white hover:border-gray-200'
                                    }`}
                            >
                                <div className="flex items-center gap-3">
                                    <div className={`w-5 h-5 rounded-full border-2 flex items-center justify-center ${selectedVariant?.id === v.id ? 'border-primary' : 'border-gray-300'
                                        }`}>
                                        {selectedVariant?.id === v.id && (
                                            <div className="w-2.5 h-2.5 rounded-full bg-primary"></div>
                                        )}
                                    </div>
                                    <span className="font-medium text-sm text-primary">{v.name}</span>
                                    {v.value && <span className="text-xs text-gray-400">({v.value})</span>}
                                </div>
                                {v.priceModifier !== 0 && (
                                    <span className="text-sm font-semibold text-primary">
                                        {v.priceModifier > 0 ? '+' : ''}${v.priceModifier.toFixed(2)}
                                    </span>
                                )}
                                <input
                                    type="radio"
                                    name="variant"
                                    className="hidden"
                                    checked={selectedVariant?.id === v.id}
                                    onChange={() => setSelectedVariant(v)}
                                />
                            </label>
                        ))}
                    </div>
                </div>
            )}

            {/* Modifiers / Adicionales */}
            {product.modifiers?.length > 0 && (
                <div className="px-6 mt-6">
                    <h3 className="text-base font-bold text-primary mb-1">Adicionales</h3>
                    <p className="text-xs text-gray-400 mb-3">Seleccioná los extras que quieras</p>
                    <div className="space-y-2">
                        {product.modifiers.map((m) => {
                            const isSelected = selectedModifiers.some(sm => sm.id === m.id);
                            return (
                                <label
                                    key={m.id}
                                    className={`flex items-center justify-between p-4 rounded-xl border-2 cursor-pointer transition-all ${isSelected
                                        ? 'border-primary bg-primary/5'
                                        : 'border-gray-100 bg-white hover:border-gray-200'
                                        }`}
                                >
                                    <div className="flex items-center gap-3">
                                        <div className={`w-5 h-5 rounded-md border-2 flex items-center justify-center ${isSelected ? 'border-primary bg-primary' : 'border-gray-300'
                                            }`}>
                                            {isSelected && (
                                                <span className="material-icons-round text-white text-sm">check</span>
                                            )}
                                        </div>
                                        <span className="font-medium text-sm text-primary">{m.name}</span>
                                        {m.isRequired && (
                                            <span className="text-[10px] font-bold text-red-500 bg-red-50 px-1.5 py-0.5 rounded">REQUERIDO</span>
                                        )}
                                    </div>
                                    <span className="text-sm font-semibold text-primary">+${m.price.toFixed(2)}</span>
                                    <input
                                        type="checkbox"
                                        className="hidden"
                                        checked={isSelected}
                                        onChange={() => toggleModifier(m)}
                                    />
                                </label>
                            );
                        })}
                    </div>
                </div>
            )}

            {/* Quantity + Add to Cart */}
            <div className="px-6 mt-8 pb-8">
                <div className="flex items-center justify-center gap-6 mb-6">
                    <button
                        onClick={() => setQuantity(Math.max(1, quantity - 1))}
                        className="w-10 h-10 rounded-full border-2 border-gray-200 flex items-center justify-center text-gray-500 hover:border-primary hover:text-primary transition-colors"
                    >
                        <span className="material-icons-round">remove</span>
                    </button>
                    <span className="text-2xl font-bold text-primary w-8 text-center">{quantity}</span>
                    <button
                        onClick={() => setQuantity(quantity + 1)}
                        className="w-10 h-10 rounded-full border-2 border-primary bg-primary text-white flex items-center justify-center hover:bg-primary-light transition-colors"
                    >
                        <span className="material-icons-round">add</span>
                    </button>
                </div>

                <button
                    onClick={handleAddToCart}
                    className="w-full bg-primary text-white py-4 rounded-2xl font-bold text-base shadow-xl shadow-primary/20 hover:shadow-2xl active:scale-[0.98] transition-all flex items-center justify-center gap-3"
                >
                    <span className="material-icons-round">shopping_cart</span>
                    <span>Agregar al carrito · ${totalPrice.toFixed(2)}</span>
                    {totalPoints > 0 && (
                        <span className="text-white/70 text-xs ml-1">+{totalPoints} pts</span>
                    )}
                </button>
            </div>

            {/* Related Products */}
            {relatedProducts?.length > 0 && (
                <div className="px-6 pb-28">
                    <h3 className="text-lg font-bold text-primary mb-4">También te puede gustar</h3>
                    <div className="grid grid-cols-2 gap-3">
                        {relatedProducts.map((p) => (
                            <ProductGridCard key={p.id} product={p} />
                        ))}
                    </div>
                </div>
            )}
        </>
    );
}
