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
            colors: {
                sage: {
                    50: '#F5F5EC',
                    100: '#EAEBDB',
                    200: '#D5D7B7',
                    300: '#C0C393',
                    400: '#A5A96E',
                },
                forest: {
                    600: '#2E7D32',
                    700: '#1B5E20',
                    800: '#174F1A',
                    900: '#0D3B10',
                },
                burnt: {
                    500: '#E65100',
                    600: '#D84315',
                },
            },
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                display: ['Plus Jakarta Sans', 'sans-serif'],
            },
        },
    },

    plugins: [forms],
};
