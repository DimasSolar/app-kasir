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
                brand: {
                    bg: '#EEF5FC',
                    50: '#E3F2FF',
                    100: '#D3DFEC',
                    200: '#C9DAEE',
                    300: '#C3D9EE',
                    600: '#4562AB',
                    700: '#3A5391',
                    800: '#2F4376',
                },
            },
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};
