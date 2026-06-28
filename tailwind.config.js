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
                display: ['Outfit', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                wasef: {
                    primary: 'var(--wasef-primary, #0d9488)',
                    'primary-dark': 'var(--wasef-primary-dark, #0f766e)',
                    accent: 'var(--wasef-accent, #f59e0b)',
                    'accent-light': 'var(--wasef-accent-light, #fcd34d)',
                    dark: 'var(--wasef-dark, #0f172a)',
                    muted: 'var(--wasef-muted, #64748b)',
                },
            },
            backdropBlur: {
                xs: '2px',
            },
        },
    },

    plugins: [forms],
};
