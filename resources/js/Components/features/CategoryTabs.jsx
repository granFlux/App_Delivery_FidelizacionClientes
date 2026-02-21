import React from 'react';

export default function CategoryTabs({ categories, activeSlug, onChange }) {
    return (
        <div className="flex overflow-x-auto gap-3 px-6 pb-3 hide-scrollbar snap-x">
            <button
                onClick={() => onChange(null)}
                className={`flex-shrink-0 px-5 py-2.5 rounded-full text-sm font-semibold transition-all duration-200 snap-start ${!activeSlug
                        ? 'bg-primary text-white shadow-md'
                        : 'bg-white text-gray-600 border border-gray-200 hover:border-primary/30 hover:text-primary'
                    }`}
            >
                Popular
            </button>
            {categories?.map((cat) => (
                <button
                    key={cat.id}
                    onClick={() => onChange(cat.slug)}
                    className={`flex-shrink-0 px-5 py-2.5 rounded-full text-sm font-semibold transition-all duration-200 snap-start whitespace-nowrap ${activeSlug === cat.slug
                            ? 'bg-primary text-white shadow-md'
                            : 'bg-white text-gray-600 border border-gray-200 hover:border-primary/30 hover:text-primary'
                        }`}
                >
                    {cat.emoji && <span className="mr-1">{cat.emoji}</span>}
                    {cat.name}
                </button>
            ))}
        </div>
    );
}
