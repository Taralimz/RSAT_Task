/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
    ],
    theme: {
        extend: {},
    },
    plugins: [],
    safelist: [
        'translate-x-0', '-translate-x-full',
        'lg:translate-x-0', 'lg:static', 'lg:inset-auto',
    ],
};
