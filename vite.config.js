import { defineConfig } from "vite";

export default defineConfig({
    base: "/wp-content/themes/midnight/",
    build: {
        outDir: "dist",
        emptyOutDir: true,
        manifest: false,
        cssCodeSplit: false,
        rollupOptions: {
            input: {
                main: "./resources/js/app.js"
            },
            output: {
                entryFileNames: "app.js",
                assetFileNames: (assetInfo) => {
                    if (assetInfo.name && assetInfo.name.endsWith('.css')) {
                        return "app.css";
                    }
                    return assetInfo.name;
                }
            }
        }
    },
    css: {
        postcss: "./postcss.config.js"
    }
});