import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";

export default defineConfig({
    plugins: [
        laravel({
            input: [
                "resources/css/app.css",
                "resources/css/purlstudios.css",
                "resources/css/navbar.css",
                "resources/css/pricing.css",
                "resources/css/capabilities.css",
                "resources/js/app.js",
                "resources/js/purlstudios.js",
                "resources/js/nav-footer.js",
            ],
            refresh: true,
        }),
    ],
});
