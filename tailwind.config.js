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
                sans: ['Inter', 'Noto Sans Ethiopic', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                brand: {
                    950: '#043A2C',
                    900: '#064E3B',
                    800: '#059669',
                    700: '#059669',
                    100: '#e7f3ef',
                },
                accent: {
                    400: '#F5B91B',
                    100: '#FFF4CC',
                },
            },
            boxShadow: {
                card: '0 1px 2px rgba(23,33,29,0.04), 0 8px 24px rgba(23,33,29,0.04)',
            },
        },
    },

    plugins: [forms],
};
