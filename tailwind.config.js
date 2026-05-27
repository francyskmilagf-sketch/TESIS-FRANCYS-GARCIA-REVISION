import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './vendor/laravel/jetstream/**/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            colors: {
                primary: {
                    50: '#f5f0ff',
                    100: '#ede5ff',
                    200: '#d4c2ff',
                    300: '#b18aff',
                    400: '#8a4dff',
                    500: '#6600FF',
                    600: '#5a00e6',
                    700: '#4a00cc',
                    800: '#3d00b3',
                    900: '#330099',
                },
            },
            fontFamily: {
                sans: ['Space Grotesk', ...defaultTheme.fontFamily.sans],
                display: ['Orbitron', 'system-ui'],
            },
        },
    },

    plugins: [forms, typography],
};
