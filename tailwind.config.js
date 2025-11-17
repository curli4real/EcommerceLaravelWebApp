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
                serif: ['Playfair Display', 'Georgia', 'serif'],
            },
            colors: {
                luminos: {
                    navy: '#1a2332',
                    'navy-dark': '#0f1419',
                    'navy-light': '#243447',
                    gold: '#d4a574',
                    'gold-dark': '#c29563',
                    'gold-light': '#e8d4b8',
                    cream: '#f5f3f0',
                    'cream-dark': '#e8e3dd',
                    text: '#3a3a38',
                    'text-light': '#6b6b69',
                    'text-lighter': '#b0a89f',
                },
            },
        },
    },

    plugins: [forms],
};
