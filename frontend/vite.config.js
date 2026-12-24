import { defineConfig } from "vite";
import react from "@vitejs/plugin-react";

export default defineConfig({
    plugins: [react()],

    base: "/stagefinder/",

    server: {
        proxy: {
            "/api": {
                target: "http://localhost",
                changeOrigin: true,
                rewrite: (path) =>
                    path.replace(/^\/api/, "/stagefinder/api.php")
            }
        }
    }
});