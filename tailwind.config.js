import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './app/Livewire/**/*.php',
        './app/Http/Controllers/**/*.php',
    ],

    theme: {
        extend: {
            colors: {
              'talentia': {
                'navy-950': '#0A1329',   /* Fond profond adouci */
                'navy-900': '#13234D',   /* Fond principal éclairci */
                'navy-800': '#1C3263',   /* Fond secondaire éclairci */
                'gold-500': '#C9972B',
                'gold-400': '#E8B84B',
                'gold-300': '#F5D07A',
                'blue-700': '#1A4B8C',
                'blue-500': '#2563EB',
                'light':    '#EEF2F9',
                'surface':  '#F8FAFF',
                'gray':     '#6B7280',
                'green':    '#16A34A',
                'accent':   '#E8502A',
                'code':     '#1E293B',
              }
            },
            fontFamily: {
              'display': ['Clash Display', 'sans-serif'],
              'sans': ['Satoshi', 'Inter', 'sans-serif'],
              'mono': ['JetBrains Mono', 'monospace'],
            },
        },
    },

    plugins: [forms],
};
