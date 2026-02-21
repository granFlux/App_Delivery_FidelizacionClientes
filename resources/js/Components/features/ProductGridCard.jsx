import React from 'react';
import { Link } from '@inertiajs/react';

/**
 * Vertical product card for home/favorites grid view.
 * Full-width image on top, name/description/price/points below.
 */
export default function ProductGridCard({ product }) {
    return (
        <Link href={`/menu/${product.slug}`} className="block">
            <div className="bg-white rounded-2xl shadow-[0_4px_20px_-2px_rgba(0,0,0,0.05)] overflow-hidden group hover:shadow-lg transition-shadow duration-300">
                {/* Image */}
                <div className="relative h-44 w-full overflow-hidden">
                    {product.image ? (
                        <img
                            alt={product.name}
                            className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                            src={product.image}
                        />
                    ) : (
                        <div className="w-full h-full bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                            <span className="material-icons-outlined text-5xl text-gray-300">restaurant</span>
                        </div>
                    )}
                    {product.comparePrice && (
                        <div className="absolute top-3 left-3 bg-red-500 text-white text-[10px] font-bold px-2 py-1 rounded-md">
                            OFERTA
                        </div>
                    )}
                </div>

                {/* Info */}
                <div className="p-4">
                    <div className="flex justify-between items-start mb-1">
                        <h4 className="text-base font-bold text-primary leading-tight flex-1 mr-2">{product.name}</h4>
                        <span className="text-base font-bold text-primary whitespace-nowrap">${product.price.toFixed(2)}</span>
                    </div>
                    {product.description && (
                        <p className="text-sm text-gray-500 mb-3 line-clamp-1">{product.description}</p>
                    )}
                    {product.points > 0 && (
                        <div className="flex items-center gap-1 text-xs font-medium text-primary/60">
                            <span className="material-icons-outlined text-sm">loyalty</span>
                            <span>Gana {product.points} pts</span>
                        </div>
                    )}
                    {product.category && (
                        <span className="inline-block mt-2 text-[10px] uppercase tracking-wider font-semibold text-gray-400 bg-gray-50 px-2 py-0.5 rounded-md">
                            {product.category}
                        </span>
                    )}
                </div>
            </div>
        </Link>
    );
}
