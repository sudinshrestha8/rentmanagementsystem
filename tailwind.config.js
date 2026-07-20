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
            },

            colors: {
                primary: {
                    50: '#eff6ff',
                    100: '#dbeafe',
                    200: '#bfdbfe',
                    300: '#93c5fd',
                    400: '#60a5fa',
                    500: '#3b82f6',
                    600: '#2563eb',
                    700: '#1d4ed8',
                    800: '#1e40af',
                    900: '#1e3a8a',
                    950: '#172554',
                },
                ink: '#0F172A',
                muted: '#64748B',
                surface: '#F8FAFC',
                success: '#16A34A',
            },

            borderRadius: {
                xl: '12px',
                '2xl': '16px',
            },

            boxShadow: {
                soft: '0 1px 2px 0 rgba(15, 23, 42, 0.04), 0 1px 3px 0 rgba(15, 23, 42, 0.06)',
                card: '0 4px 24px -6px rgba(15, 23, 42, 0.08), 0 2px 6px -2px rgba(15, 23, 42, 0.05)',
                lift: '0 20px 45px -20px rgba(37, 99, 235, 0.35), 0 12px 24px -12px rgba(15, 23, 42, 0.12)',
                glow: '0 0 0 1px rgba(37, 99, 235, 0.10), 0 12px 40px -12px rgba(37, 99, 235, 0.45)',
            },

            fontSize: {
                display: ['48px', { lineHeight: '1.05', letterSpacing: '-0.03em', fontWeight: '800' }],
                'display-sm': ['36px', { lineHeight: '1.1', letterSpacing: '-0.02em', fontWeight: '800' }],
                heading: ['32px', { lineHeight: '1.15', letterSpacing: '-0.02em', fontWeight: '700' }],
            },

            keyframes: {
                'fade-in': {
                    '0%': { opacity: '0' },
                    '100%': { opacity: '1' },
                },
                'fade-in-up': {
                    '0%': { opacity: '0', transform: 'translateY(16px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                'fade-in-down': {
                    '0%': { opacity: '0', transform: 'translateY(-16px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                float: {
                    '0%, 100%': { transform: 'translateY(0)' },
                    '50%': { transform: 'translateY(-10px)' },
                },
                marquee: {
                    '0%': { transform: 'translateX(0)' },
                    '100%': { transform: 'translateX(-50%)' },
                },
                shimmer: {
                    '100%': { transform: 'translateX(100%)' },
                },
                'pulse-ring': {
                    '0%': { transform: 'scale(0.9)', opacity: '0.6' },
                    '70%, 100%': { transform: 'scale(1.6)', opacity: '0' },
                },
            },

            animation: {
                'fade-in': 'fade-in 0.6s ease-out both',
                'fade-in-up': 'fade-in-up 0.7s cubic-bezier(0.22, 1, 0.36, 1) both',
                'fade-in-down': 'fade-in-down 0.7s cubic-bezier(0.22, 1, 0.36, 1) both',
                float: 'float 6s ease-in-out infinite',
                marquee: 'marquee 32s linear infinite',
                'pulse-ring': 'pulse-ring 2.4s cubic-bezier(0.66, 0, 0, 1) infinite',
            },
        },
    },

    plugins: [forms],
};
