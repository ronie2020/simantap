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
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                display: ['Plus Jakarta Sans', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                simt: {
                    dark: '#072A66',
                    primary: '#0B3B8C',
                    royal: '#1565C0',
                    light: '#E8F1FF',
                    gold: '#F59E0B',
                    red: '#DC2626',
                },
            },
        },
    },

    plugins: [forms],
};
