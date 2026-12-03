/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'selector',
    theme: {
        extend: {
            fontFamily: {
                sans: ['"Golos Text"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                display: ['"Rethink Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                instrumentsans: ['"Rethink Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                mono: ['"Fragment Mono"', 'ui-monospace', 'SFMono-Regular', 'Menlo', 'monospace'],
            },
        },
    },
}
