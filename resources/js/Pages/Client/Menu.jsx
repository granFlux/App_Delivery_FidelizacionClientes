import React, { useState, useCallback } from 'react';
import { Link, router } from '@inertiajs/react';
import ClientLayout from '../../Components/layout/ClientLayout';
import SearchBar from '../../Components/ui/SearchBar';
import CategoryTabs from '../../Components/features/CategoryTabs';
import ProductListCard from '../../Components/features/ProductListCard';
import CartFloatingBar from '../../Components/features/CartFloatingBar';
import { useCartContext } from '../../Components/providers/CartProvider';

/**
 * Menu page — wraps content in ClientLayout so CartProvider is available.
 * Cart logic lives in MenuContent (child of ClientLayout/CartProvider).
 */
export default function Menu(props) {
    return (
        <ClientLayout>
            <MenuContent {...props} />
        </ClientLayout>
    );
}

function MenuContent({
    categories,
    productsByCategory,
    activeCategory,
    searchQuery,
    restaurantName,
    restaurantDescription,
    restaurantCover,
}) {
    const [search, setSearch] = useState(searchQuery || '');
    const cart = useCartContext();

    const handleSearch = useCallback((value) => {
        setSearch(value);
        // Debounced server-side search
        const timeout = setTimeout(() => {
            router.get('/menu', {
                search: value || undefined,
                category: activeCategory || undefined,
            }, { preserveState: true, preserveScroll: true });
        }, 300);
        return () => clearTimeout(timeout);
    }, [activeCategory]);

    const handleCategoryChange = useCallback((slug) => {
        router.get('/menu', {
            category: slug || undefined,
            search: search || undefined,
        }, { preserveState: true, preserveScroll: true });
    }, [search]);

    const handleAddToCart = useCallback((product) => {
        cart.addItem(product);
    }, [cart]);

    const hasProducts = productsByCategory && Object.keys(productsByCategory).length > 0;

    return (
        <>
            {/* Hero Banner */}
            <div className="relative h-52 w-full bg-gradient-to-br from-gray-900 to-gray-700 overflow-hidden">
                {restaurantCover && (
                    <img
                        src={restaurantCover}
                        alt={restaurantName}
                        className="w-full h-full object-cover opacity-60"
                    />
                )}
                <Link
                    href="/"
                    className="absolute top-4 left-4 bg-white/20 backdrop-blur-sm text-white w-10 h-10 rounded-full flex items-center justify-center"
                >
                    <span className="material-icons-round">arrow_back</span>
                </Link>
                <div className="absolute top-4 right-4 flex gap-2">
                    <button className="bg-white/20 backdrop-blur-sm text-white w-10 h-10 rounded-full flex items-center justify-center">
                        <span className="material-icons-round">search</span>
                    </button>
                    <button className="bg-white/20 backdrop-blur-sm text-white w-10 h-10 rounded-full flex items-center justify-center">
                        <span className="material-icons-round">more_horiz</span>
                    </button>
                </div>
            </div>

            {/* Restaurant Info Card */}
            <div className="relative -mt-8 mx-4 bg-white rounded-2xl shadow-lg px-5 py-4 mb-4">
                <div className="flex justify-between items-start mb-2">
                    <h2 className="text-xl font-bold text-primary">{restaurantName}</h2>
                    <div className="flex items-center gap-1 bg-gray-50 px-2.5 py-1 rounded-lg">
                        <span className="material-icons-round text-yellow-500 text-sm">star</span>
                        <span className="text-sm font-bold text-primary">4.8</span>
                    </div>
                </div>
                {restaurantDescription && (
                    <p className="text-sm text-gray-500 mb-3">{restaurantDescription}</p>
                )}
                <div className="flex items-center gap-6 text-sm text-gray-500">
                    <div className="flex items-center gap-2">
                        <span className="material-icons-outlined text-base">schedule</span>
                        <div>
                            <span className="text-gray-400 text-xs">Entrega</span>
                            <p className="font-semibold text-primary text-xs">15-25 min</p>
                        </div>
                    </div>
                    <div className="flex items-center gap-2">
                        <span className="material-icons-round text-base text-primary/60">stars</span>
                        <div>
                            <span className="text-gray-400 text-xs">Ganar</span>
                            <p className="font-semibold text-primary text-xs">2x Puntos Flux</p>
                        </div>
                    </div>
                </div>
            </div>

            {/* Search */}
            <div className="px-4 mb-4">
                <SearchBar
                    value={search}
                    onChange={handleSearch}
                    placeholder="Buscar en el menú..."
                />
            </div>

            {/* Category Tabs */}
            <CategoryTabs
                categories={categories}
                activeSlug={activeCategory}
                onChange={handleCategoryChange}
            />

            {/* Products by Category */}
            <div className="px-4 mt-4 pb-28">
                {hasProducts ? (
                    Object.entries(productsByCategory).map(([categoryName, products]) => (
                        <div key={categoryName} className="mb-6">
                            <h3 className="text-lg font-bold text-primary mb-3">
                                {activeCategory ? categoryName : `Más Populares`}
                            </h3>
                            <div className="grid gap-3">
                                {products.map((product) => (
                                    <ProductListCard
                                        key={product.id}
                                        product={product}
                                        onAdd={handleAddToCart}
                                    />
                                ))}
                            </div>
                        </div>
                    ))
                ) : (
                    <div className="flex flex-col items-center justify-center py-16 text-center">
                        <span className="material-icons-outlined text-5xl text-gray-300 mb-4">
                            search_off
                        </span>
                        <h4 className="text-lg font-bold text-gray-400 mb-1">Sin resultados</h4>
                        <p className="text-sm text-gray-400">
                            No encontramos productos para "{search || activeCategory}"
                        </p>
                    </div>
                )}
            </div>

            <CartFloatingBar />
        </>
    );
}
