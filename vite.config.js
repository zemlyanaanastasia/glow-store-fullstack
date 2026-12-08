import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'

export default defineConfig({
  plugins: [vue()],
  // Відносні шляхи дозволяють розміщувати збірку також у GitHub Pages.
  base: './'
})
