import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
                display: ['Sora', ...defaultTheme.fontFamily.sans],
                body: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                brand: {
                    bg: '#0a0a0c',
                    surface: '#131316',
                    surface2: '#1b1b20',
                    border: '#232328',
                    borderStrong: '#33333b',
                    red: '#e2142a',
                    redDark: '#a10f1f',
                    gold: '#d8a84e',
                    text: '#f4f4f6',
                    textMuted: '#92929c',
                },
            },
        },
    },

    plugins: [forms],
};
