import React from 'react';

export default function SearchBar({ value, onChange, placeholder = 'Buscar productos...', onFilter }) {
    return (
        <div className="relative group">
            <div className="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                <span className="material-icons-outlined text-gray-400 group-focus-within:text-primary transition-colors">search</span>
            </div>
            <input
                className="block w-full pl-11 pr-12 py-3.5 bg-white border-none rounded-xl text-sm shadow-sm placeholder-gray-400 focus:ring-2 focus:ring-primary/20 focus:outline-none transition-all"
                placeholder={placeholder}
                type="text"
                value={value}
                onChange={(e) => onChange(e.target.value)}
            />
            {onFilter && (
                <div className="absolute inset-y-0 right-0 pr-3 flex items-center">
                    <button
                        onClick={onFilter}
                        className="p-1.5 bg-gray-100 rounded-lg text-gray-600 hover:bg-gray-200 transition-colors"
                    >
                        <span className="material-icons-outlined text-lg">tune</span>
                    </button>
                </div>
            )}
        </div>
    );
}
