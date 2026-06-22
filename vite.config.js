import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/purlstudios.css',
                'resources/css/pricing.css',
                'resources/css/login.css',
                'resources/js/app.js',
                'resources/js/purlstudios.js',
                'resources/css/navbar.css',
                'resources/css/pricing.css',
                'resources/js/nav-footer.js',
                'resources/js/login.js',
                'resources/js/loginotp-resend.js',
                 "resources/css/capabilities.css",
            ],
            refresh: true,
        }),
    ],
});
