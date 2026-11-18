import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/**
 * Token desain mengikuti docs/design.md bagian 3.
 * Pemetaan nama token dokumen -> class Tailwind:
 *   primary-600/700/100/50 -> bg-primary-600, text-primary-700, ...
 *   warning-700/50         -> text-warning-700, bg-warning-50
 *   error-600/50           -> text-danger-600, bg-danger-50
 *   neutral-status-*       -> text-status-neutral, bg-status-neutral-bg
 *   bg (krem putih)        -> bg-canvas
 *   surface                -> bg-surface
 *   border / border-strong -> border-line / border-line-strong
 *   text / text-muted / text-disabled -> text-ink / text-ink-muted / text-ink-disabled
 *   disabled-bg            -> bg-disabled
 */
/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './app/**/*.php',
    ],

    theme: {
        extend: {
            colors: {
                primary: {
                    50: '#EAF6EC',
                    100: '#D9ECDD',
                    600: '#2E7D32',
                    700: '#1B5E20',
                },
                warning: {
                    50: '#FEF3E2',
                    700: '#B45309',
                },
                danger: {
                    50: '#FDECEA',
                    600: '#B3261E',
                },
                'status-neutral': '#4B5563',
                'status-neutral-bg': '#F3F4F6',
                canvas: '#FAFAF7',
                surface: '#FFFFFF',
                line: '#E7E5E0',
                'line-strong': '#D9D7D1',
                ink: '#1F2937',
                'ink-muted': '#6B7280',
                'ink-disabled': '#9CA3AF',
                disabled: '#F0EFEA',
            },
            fontFamily: {
                sans: ['"Nunito Sans"', 'Inter', ...defaultTheme.fontFamily.sans],
                heading: ['Poppins', '"Nunito Sans"', ...defaultTheme.fontFamily.sans],
            },
            fontSize: {
                // skala tipografi design.md 3.2 (ukuran/line-height)
                h1: ['1.75rem', { lineHeight: '2.25rem', fontWeight: '600' }],
                'h1-lg': ['2.25rem', { lineHeight: '2.75rem', fontWeight: '600' }],
                h2: ['1.5rem', { lineHeight: '2rem', fontWeight: '600' }],
                'h2-lg': ['1.75rem', { lineHeight: '2.25rem', fontWeight: '600' }],
                h3: ['1.25rem', { lineHeight: '1.75rem', fontWeight: '600' }],
                'h3-lg': ['1.375rem', { lineHeight: '1.875rem', fontWeight: '600' }],
                h4: ['1.125rem', { lineHeight: '1.625rem', fontWeight: '600' }],
                'body-lg': ['1.0625rem', { lineHeight: '1.625rem' }],
                body: ['1rem', { lineHeight: '1.625rem' }],
                small: ['0.875rem', { lineHeight: '1.375rem' }],
                caption: ['0.75rem', { lineHeight: '1.125rem' }],
            },
            borderRadius: {
                sm: '0.5rem',
                DEFAULT: '0.75rem',
                md: '0.75rem',
                lg: '1rem',
                pill: '999px',
            },
            boxShadow: {
                soft: '0 1px 2px rgba(0,0,0,.06)',
                card: '0 4px 12px rgba(0,0,0,.06)',
            },
            spacing: {
                18: '4.5rem',
            },
            maxWidth: {
                public: '75rem', // 1200px
                ortu: '60rem', // 960px
            },
            screens: {
                tablet: '600px',
                desktop: '1024px',
                wide: '1440px',
            },
        },
    },

    plugins: [forms],
};
