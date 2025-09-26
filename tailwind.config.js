const defaultTheme = require("tailwindcss/defaultTheme");

/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./storage/framework/views/*.php",
        "./resources/views/Home/*.blade.php",
        "./resources/views/ClientDashBoard/*.blade.php",
        "./resources/views/AboutUs/*.blade.php",
        "./resources/views/ContactUs/*.blade.php",
        "./resources/views/BmiCalculater/*.blade.php",
        "./resources/views/Programs/Programs/*.blade.php",
        "./resources/views/Programs/ProgramDetails/*.blade.php",
        "./resources/views//Register/Register/*.blade.php",
        "./resources/views//Register/EditApplicationPage/*.blade.php",
        "./resources/views/Admin/Applications/*.blade.php",
        "./resources/views/Admin/ViewApplication/*.blade.php",
        "./resources/views/contact/create/*.blade.php",
        "./resources/views/contact/history/*.blade.php",
        "./resources/views/contact/index/*.blade.php",
        "./resources/views/contact/show/*.blade.php",
        "./resources/views/Admin/Expert/index/*.blade.php",
        "./resources/views/client/contct/index/*.blade.php",
        "./resources/views/Admin/Expert/create/*.blade.php",
        "./resources/views/Admin/Expert/edit/*.blade.php",
        "./resources/views/Admin/Expert/show/*.blade.php",
        "./resources/views/Admin/Review/dashboard/*.blade.php",
        "./resources/views/Admin/Meal/index/*.blade.php",
        "./resources/views/Admin/Meal/edit/*.blade.php",
        "./resources/views/Admin/Meal/create/*.blade.php",
        "./resources/views/Admin/Review/list/*.blade.php",
        "./resources/views/Admin/Applications/VerifiedMeals/*.blade.php",
        "./resources/views/Admin/Programs/index/*.blade.php",
        "./resources/views/Admin/Applications/RejectedApplication/*.blade.php",
    ],

    theme: {
        extend: {
            colors: {
                customOrange: "#FFA500",
            },
            fontFamily: {
                sans: ["Figtree", ...defaultTheme.fontFamily.sans],
            },
            backgroundColor: {
                primary: "#171717",
            },
            keyframes: {
                countUp: {
                    "0%": { content: "'0'" },
                    "100%": { content: "attr(data-count)" },
                },
                fadeInUp: {
                    "0%": { opacity: 0, transform: "translateY(40px)" },
                    "100%": { opacity: 1, transform: "translateY(0)" },
                },
                fadeIn: {
                    "0%": { opacity: "0" },
                    "100%": { opacity: "1" },
                },
                slideFadeIn: {
                    "0%": { opacity: "0", transform: "translateY(20px)" },
                    "100%": { opacity: "1", transform: "translateY(0)" },
                },
                bounce: {
                    "0%, 100%": { transform: "translateY(0)" },
                    "50%": { transform: "translateY(-10px)" },
                },
            },
            animation: {
                "fade-in-up": "fadeInUp 1s ease-out forwards",
                fadeIn: "fadeIn 1s ease-out forwards",
                slideFadeIn: "slideFadeIn 1s ease-out forwards",
                bounce: "bounce 1s ease-in-out infinite",
                countUp: "countUp 2s ease-out forwards",
            },
            borderColor: {
                customOrange: "#FFA500",
            },
        },
    },

    plugins: [require("@tailwindcss/forms")],
};
