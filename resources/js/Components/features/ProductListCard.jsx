import React from 'react';
import { Link } from '@inertiajs/react';

/**
 * Horizontal product card for menu list view.
 * Matches the restaurant_menu_with_point_rewards mockup.
 */
export default function ProductListCard({ product, onAdd }) {
    return (
        <div className="bg-white rounded-2xl p-4 flex gap-4 items-center shadow-[0_2px_12px_-4px_rgba(0,0,0,0.06)] hover:shadow-md transition-shadow duration-300 group">
            {/* Product info */}
            <div className="flex-1 min-w-0">
                <Link href={`/menu/${product.slug}`} className="block">
                    <h4 className="text-base font-bold text-primary mb-1 group-hover:underline decoration-primary/30 underline-offset-2">
                        {product.name}
                    </h4>
                </Link>
                <p className="text-sm text-gray-500 mb-2 line-clamp-2 leading-relaxed">
                    {product.description}
                </p>
                <div className="flex items-center gap-3">
                    <span className="text-base font-bold text-primary">
                        ${product.price.toFixed(2)}
                    </span>
                    {product.comparePrice && (
                        <span className="text-sm text-gray-400 line-through">
                            ${product.comparePrice.toFixed(2)}
                        </span>
                    )}
                    {product.points > 0 && (
                        <div className="flex items-center gap-1 text-xs font-medium text-primary/70 bg-primary/5 px-2 py-1 rounded-full">
                            <span className="material-icons-round text-xs">bolt</span>
                            <span>Gana {product.points} puntos</span>
                        </div>
                    )}
                </div>
            </div>

            {/* Product image + add button */}
            <div className="relative flex-shrink-0">
                {product.image ? (
                    <img
                        src={product.image}
                        alt={product.name}
                        className="w-24 h-24 rounded-xl object-cover"
                    />
                ) : (
                    <div className="w-24 h-24 rounded-xl bg-gray-100 flex items-center justify-center">
                        <span className="material-icons-outlined text-3xl text-gray-300">restaurant</span>
                    </div>
                )}
                <button
                    onClick={(e) => { e.stopPropagation(); onAdd?.(product); }}
                    className="absolute -bottom-2 -right-2 bg-primary text-white w-8 h-8 rounded-full flex items-center justify-center shadow-lg hover:scale-110 active:scale-95 transition-transform"
                >
                    <span className="material-icons-round text-lg">add</span>
                </button>
            </div>
        </div>
    );
}
