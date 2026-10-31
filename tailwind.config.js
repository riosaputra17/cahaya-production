/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    theme: {
        extend: {
            fontFamily: {
                gibson: ['"Yellowtail"', 'cursive'],
                rock: ['"Kaushan Script"', 'cursive'],
                damion: ['"Damion"', 'cursive'],
                oleo: ['"Oleo Script"', 'cursive'],
                sans: ['"Plus Jakarta Sans"', 'sans-serif'],
            },
        },
    },
    plugins: [],
};
