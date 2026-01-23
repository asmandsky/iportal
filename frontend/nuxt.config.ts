import { defineNuxtConfig } from 'nuxt/config';

export default defineNuxtConfig({
    compatibilityDate: '2026-01-23',
    runtimeConfig: {
        public: {
            apiBase: '/api'
        }
    },
    routeRules: {
        '/api/**': {
            proxy: 'http://localhost:8080/api/**',
            cors: true,
            headers: {
                'Access-Control-Allow-Origin': 'http://localhost:3000'
            },
            ssr: false,
            isApi: true
        }
    }
})