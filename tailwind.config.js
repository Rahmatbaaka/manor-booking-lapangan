import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',

    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', '"Space Grotesk"', ...defaultTheme.fontFamily.sans],
                display: ['"Space Grotesk"', '"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
                mono: ['"JetBrains Mono"', ...defaultTheme.fontFamily.mono],
            },
            colors: {
                brutal_yellow: '#FACC15',
                brutal_yellow_hover: '#EAB308',
                brutal_cream: '#FFFDF5',
                brutal_tint: '#FEF9C3',
                brutal_dark: '#0D0D0F',
                brutal_card_dark: '#18181B',
                manor_teal: '#148E96',
                manor_navy: '#0B3B71',
                manor_orange: '#F58220',
            },
            boxShadow: {
                brutal: '4px 4px 0px 0px #000000',
                brutal_sm: '2px 2px 0px 0px #000000',
                brutal_lg: '6px 6px 0px 0px #000000',
                brutal_yellow: '4px 4px 0px 0px #FACC15',
                brutal_yellow_sm: '2px 2px 0px 0px #FACC15',
            },
        },
    },

    plugins: [forms],
};
