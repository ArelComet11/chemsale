import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/**
 * MOLECORA Design System — Tailwind tokens.
 *
 * Warna "semantik" (canvas, surface, ink, line, …) dibaca dari CSS variable yang
 * didefinisikan di resources/css/app.css, sehingga otomatis berganti saat dark mode
 * (class "dark" pada <html>). Warna brand (navy, cyan, …) tetap konstan.
 *
 * @type {import('tailwindcss').Config}
 */
const token = (name) => `rgb(var(--mc-${name}) / <alpha-value>)`;

export default {
    darkMode: 'class',

    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    theme: {
        screens: {
            xs: '420px',
            ...defaultTheme.screens,
        },
        extend: {
            colors: {
                // Brand (konstan)
                navy: {
                    DEFAULT: '#102A43',
                    deep: '#0B1F33',
                },
                brand: {
                    blue: '#1677B8',
                    cyan: '#16B8C9',
                    ice: '#E7F9FC',
                },
                success: { DEFAULT: '#16A36A', soft: token('success-soft'), ink: token('success-ink') },
                warning: { DEFAULT: '#F2A93B', soft: token('warning-soft'), ink: token('warning-ink') },
                danger: { DEFAULT: '#DC4C4C', soft: token('danger-soft'), ink: token('danger-ink') },

                // Semantik (berubah otomatis di dark mode)
                canvas: token('canvas'),
                surface: {
                    DEFAULT: token('surface'),
                    2: token('surface-2'),
                },
                heading: token('heading'),
                ink: {
                    DEFAULT: token('ink'),
                    muted: token('ink-muted'),
                },
                line: token('line'),
                accent: {
                    DEFAULT: token('accent'),
                    soft: token('accent-soft'),
                },
            },
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                display: ['"Plus Jakarta Sans"', 'Inter', ...defaultTheme.fontFamily.sans],
            },
            fontSize: {
                // Skala tipografi (rem / line-height)
                'display-xl': ['3.25rem', { lineHeight: '1.08', letterSpacing: '-0.025em' }],
                'display-lg': ['2.5rem', { lineHeight: '1.12', letterSpacing: '-0.02em' }],
                'display-md': ['2rem', { lineHeight: '1.2', letterSpacing: '-0.015em' }],
            },
            borderRadius: {
                xl: '0.875rem',
                '2xl': '1.125rem',
                '3xl': '1.5rem',
            },
            boxShadow: {
                xs: '0 1px 2px rgb(16 42 67 / 0.06)',
                card: '0 1px 2px rgb(16 42 67 / 0.05), 0 4px 14px -4px rgb(16 42 67 / 0.08)',
                lift: '0 2px 4px rgb(16 42 67 / 0.06), 0 18px 36px -12px rgb(16 42 67 / 0.22)',
                glow: '0 10px 30px -10px rgb(22 184 201 / 0.55)',
                nav: '0 1px 0 rgb(16 42 67 / 0.06), 0 8px 24px -16px rgb(16 42 67 / 0.25)',
            },
            backgroundImage: {
                'brand-gradient': 'linear-gradient(135deg, #0B1F33 0%, #102A43 38%, #1677B8 78%, #16B8C9 100%)',
                // Versi tombol: cukup gelap agar teks putih kontras >= 4.5:1 (WCAG AA)
                'brand-gradient-soft': 'linear-gradient(135deg, #146FAE 0%, #117E96 100%)',
            },
            transitionTimingFunction: {
                smooth: 'cubic-bezier(.2,.7,.2,1)',
            },
            transitionDuration: {
                250: '250ms',
                400: '400ms',
                600: '600ms',
            },
            keyframes: {
                'fade-in': { from: { opacity: '0' }, to: { opacity: '1' } },
                'fade-up': { from: { opacity: '0', transform: 'translateY(14px)' }, to: { opacity: '1', transform: 'none' } },
                'scale-in': { from: { opacity: '0', transform: 'scale(.96)' }, to: { opacity: '1', transform: 'none' } },
                float: { '0%,100%': { transform: 'translateY(0)' }, '50%': { transform: 'translateY(-10px)' } },
                'spin-slow': { to: { transform: 'rotate(360deg)' } },
                shimmer: { '100%': { transform: 'translateX(100%)' } },
                'slide-in-right': { from: { opacity: '0', transform: 'translateX(24px)' }, to: { opacity: '1', transform: 'none' } },
                pop: { '0%': { transform: 'scale(1)' }, '40%': { transform: 'scale(1.25)' }, '100%': { transform: 'scale(1)' } },
            },
            animation: {
                'fade-in': 'fade-in .5s cubic-bezier(.2,.7,.2,1) both',
                'fade-up': 'fade-up .6s cubic-bezier(.2,.7,.2,1) both',
                'scale-in': 'scale-in .25s cubic-bezier(.2,.7,.2,1) both',
                float: 'float 7s ease-in-out infinite',
                'float-slow': 'float 11s ease-in-out infinite',
                'spin-slow': 'spin-slow 40s linear infinite',
                'slide-in-right': 'slide-in-right .35s cubic-bezier(.2,.7,.2,1) both',
                pop: 'pop .45s ease-out',
            },
        },
    },

    plugins: [forms],
};
