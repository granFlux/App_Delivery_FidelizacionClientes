import { createInertiaApp } from '@inertiajs/react';
import { createRoot } from 'react-dom/client';
import '../css/app.css';

createInertiaApp({
    title: (title) => title ? `${title} - granFlux` : 'granFlux',
    resolve: (name) => {
        const pages = import.meta.glob('./Pages/**/*.jsx', { eager: true });
        const page = pages[`./Pages/${name}.jsx`];
        if (!page) {
            console.error(`[Inertia] Page not found: ./Pages/${name}.jsx`);
            return { default: () => <div style={{ padding: '2rem' }}><h1>Page not found: {name}</h1></div> };
        }
        return page.default ?? page;
    },
    setup({ el, App, props }) {
        createRoot(el).render(<App {...props} />);
    },
}).catch(err => {
    console.error('[Inertia] Init error:', err);
    const el = document.getElementById('app');
    if (el) el.innerHTML = `<div style="padding:2rem"><h1>Error</h1><pre>${err.message}</pre></div>`;
});
