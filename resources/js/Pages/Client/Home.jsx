import React, { useState, useCallback } from 'react';
import { router, usePage } from '@inertiajs/react';
import ClientLayout from '../../Components/layout/ClientLayout';
import SearchBar from '../../Components/ui/SearchBar';
import CategoryTabs from '../../Components/features/CategoryTabs';
import ProductListCard from '../../Components/features/ProductListCard';
import CartFloatingBar from '../../Components/features/CartFloatingBar';
import { useCartContext } from '../../Components/providers/CartProvider';

export default function Home(props) {
    return (
        <ClientLayout customerName={props.customerName} points={props.customerPoints}>
            <HomeContent {...props} />
        </ClientLayout>
    );
}

function HomeContent({
    restaurantName,
    bannerPromo,
    categories = [],
    productsByCategory = {},
    activeCategory,
    searchQuery = '',
    customerName,
    customerPoints,
}) {
    const { addItem, itemCount } = useCartContext();
    const [localSearch, setLocalSearch] = useState(searchQuery);

    // Navigate with server-side search
    const handleSearch = useCallback((value) => {
        setLocalSearch(value);
        // Debounce: navigate after user stops typing
        const timeout = setTimeout(() => {
            router.get('/', {
                search: value || undefined,
                category: activeCategory || undefined,
            }, { preserveState: true, preserveScroll: true });
        }, 400);
        return () => clearTimeout(timeout);
    }, [activeCategory]);

    // Navigate with server-side category filter
    const handleCategoryChange = useCallback((slug) => {
        const newCategory = slug === activeCategory ? undefined : slug;
        router.get('/', {
            category: newCategory,
            search: localSearch || undefined,
        }, { preserveState: true, preserveScroll: true });
    }, [activeCategory, localSearch]);

    // Quick add product to cart (no variants)
    const handleQuickAdd = useCallback((product) => {
        addItem(product, 1, null, []);
    }, [addItem]);

    // Check if we have any results
    const categoryNames = Object.keys(productsByCategory);
    const hasProducts = categoryNames.length > 0;
    const isFiltering = searchQuery || activeCategory;

    return (
        <div className="pb-6">
            {/* Search Bar */}
            <div className="px-5 pt-4 pb-3">
                <SearchBar
                    value={localSearch}
                    onChange={handleSearch}
                    placeholder="Buscar productos..."
                />
            </div>

            {/* Banner Promo */}
            {bannerPromo && (
                <div className="px-5 mb-5">
                    <div className="bg-primary rounded-2xl p-5 text-white relative overflow-hidden">
                        <span className="inline-block text-xs font-semibold bg-white/20 px-3 py-1 rounded-full mb-2 tracking-wide uppercase">
                            {bannerPromo.badge}
                        </span>
                        <h3 className="text-2xl font-bold mb-1">{bannerPromo.title}</h3>
                        <p className="text-sm text-white/80 leading-relaxed">{bannerPromo.description}</p>
                    </div>
                </div>
            )}

            {/* Category Tabs */}
            {categories.length > 0 && (
                <div className="mb-4">
                    <CategoryTabs
                        categories={categories.map(c => ({
                            id: c.id,
                            slug: c.slug,
                            name: c.name,
                            emoji: c.emoji,
                        }))}
                        activeSlug={activeCategory}
                        onChange={handleCategoryChange}
                    />
                </div>
            )}

            {/* Products by Category */}
            {hasProducts ? (
                <div className="px-5 space-y-6">
                    {categoryNames.map(categoryName => (
                        <section key={categoryName}>
                            <h3 className="text-lg font-bold text-primary mb-3">{categoryName}</h3>
                            <div className="space-y-3">
                                {productsByCategory[categoryName].map(product => (
                                    <ProductListCard
                                        key={product.id}
                                        product={product}
                                        onAdd={handleQuickAdd}
                                    />
                                ))}
                            </div>
                        </section>
                    ))}
                </div>
            ) : (
                <div className="px-5 py-12 text-center">
                    <span className="material-icons-outlined text-5xl text-gray-300 mb-3 block">search_off</span>
                    <p className="text-gray-500 font-medium">
                        {isFiltering
                            ? 'No se encontraron productos con esos filtros.'
                            : 'No hay productos disponibles en este momento.'}
                    </p>
                    {isFiltering && (
                        <button
                            onClick={() => {
                                setLocalSearch('');
                                router.get('/', {}, { preserveScroll: true });
                            }}
                            className="mt-3 text-primary font-semibold text-sm hover:underline"
                        >
                            Limpiar filtros
                        </button>
                    )}
                </div>
            )}

            {/* Cart Floating Bar */}
            <CartFloatingBar />
        </div>
    );
}
