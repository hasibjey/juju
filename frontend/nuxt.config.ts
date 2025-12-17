import tailwindcss from "@tailwindcss/vite";

export default defineNuxtConfig({
  compatibilityDate: '2025-07-15',
  devtools: { enabled: false },
  css: ['~/assets/css/main.css', '@fortawesome/fontawesome-svg-core/styles.css'],
  vite: {
    plugins: [
      tailwindcss(),
    ],
  },

  modules: ['@pinia/nuxt', '@nuxt/icon', 'pinia-plugin-persistedstate/nuxt', '@nuxtjs/seo'],

  seo: {
    titleTemplate: '%title'
  },
})