import {defineNuxtPlugin} from 'nuxt/app';

export default defineNuxtPlugin((nuxtApp) => {
    const config = useRuntimeConfig();
    const apiBase = config.public.apiBase || '/api';

    const useApi = () => ({
        getVacancies: async (page: number) => {
            const url = `${apiBase}/vacancies`;

            return await $fetch(url, {
                method: 'GET',
                query: {page},
                headers: {
                    'Content-Type': 'application/json'
                }
            });
        },

        getVacancy: async (id: string) => {
            const url = `${apiBase}/vacancies/${id}`

            return await $fetch(url, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json'
                }
            })
        },
    });

    return {
        provide: {
            api: useApi()
        }
    };
});
