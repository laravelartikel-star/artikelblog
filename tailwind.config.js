import defaultTheme from "tailwindcss/defaultTheme";
import forms from "@tailwindcss/forms";

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./storage/framework/views/*.php",
        "./resources/views/**/*.blade.php",
    ],

    theme: {
        extend: {
            colors: {
                terracotta: "#B3541E",
                "warm-white": "#FCF9F7",
                "pure-white": "#FFFFFF",
            },
            fontFamily: {
                serif: ['"Playfair Display"', "serif"],
                sans: ["Inter", "sans-serif"],
            },
            boxShadow: {
                warm: "0 4px 20px -2px rgba(179, 84, 30, 0.05)",
            },
        },
    },

    plugins: [forms],
};
