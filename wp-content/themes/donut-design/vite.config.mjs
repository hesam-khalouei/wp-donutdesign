import { defineConfig } from 'vite';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
  base: './',

  plugins: [tailwindcss()],

  build: {
    outDir: 'dist',
    emptyOutDir: true,
    manifest: true,

    rollupOptions: {
      input: 'assets/src/js/main.js',

      output: {
        entryFileNames: 'assets/js/[name].js',
        chunkFileNames: 'assets/js/[name].js',
        assetFileNames: 'assets/[ext]/[name][extname]',
      },
    },
  },
});
