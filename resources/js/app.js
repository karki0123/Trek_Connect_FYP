
import React from 'react';
import { createRoot } from 'react-dom/client';
import '../css/app.css';
import App from './App';

const rootElement = document.getElementById('app');

if (rootElement) {
    createRoot(rootElement).render(
        <React.StrictMode>
            <App />
        </React.StrictMode>
    );
}
