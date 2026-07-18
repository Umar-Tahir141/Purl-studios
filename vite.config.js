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
                "resources/css/capabilities.css",
                'resources/css/navbar.css',
                'resources/css/t-shirts.css',
                'resources/css/pricing.css',
                'resources/css/hoodies.css',
                'resources/css/gallery.css',
                'resources/css/merchandise.css',
                'resources/css/userdash.css',
                'resources/css/userdashboard-css/products-panel.css',
                'resources/css/userdashboard-css/sharedstyles.css',
                'resources/js/nav-footer.js',
                'resources/js/login.js',
                'resources/js/loginotp-resend.js',
                'resources/js/purlstudios.js',
                'resources/js/app.js',
                'resources/js/gallery.js',
                'resources/js/merchandise.js',
                'resources/js/userdashboard-js/products-panel.js',
                'resources/js/userdashboard-js/billing-panel.js',
                'resources/js/userdashboard-js/sampling-panel.js',
                'resources/js/userdashboard-js/production-panel.js',
                'resources/js/techpeck.js',
                'resources/js/step-1.js',
                'resources/js/step-2.js',
                'resources/js/step-3.js',
                'resources/js/step-4.js',
                'resources/js/step-5.js',
                'resources/js/step-6.js',
            ],
            refresh: true,
        }),
    ],
});