import { defineStore } from 'pinia';
import dove from '@/assets/images/brands/dove.png'
import garnier from '@/assets/images/brands/garnier.png'
import mac from '@/assets/images/brands/mac.png'

export const useBrandStore = defineStore('brand', {
    state: () => ({
        brands: [
            { id: 1, name: 'dove', slug: "dove", image: dove},
            { id: 2, name: 'garnier', slug: 'garnier', image: garnier},
            { id: 3, name: 'mac', slug: 'mac', image: mac},
            { id: 4, name: 'dove', slug: "dove", image: dove},
            { id: 5, name: 'garnier', slug: 'garnier', image: garnier},
            { id: 6, name: 'mac', slug: 'mac', image: mac},
            { id: 7, name: 'dove', slug: "dove", image: dove },
            { id: 8, name: 'dove', slug: "dove", image: dove },
            { id: 9, name: 'dove', slug: "dove", image: dove },
        ],
        loading: false,
        error: null
    }),
    actions: {
        async fetchBrands() {
            this.loading = true
            this.error = null

            try {
                const { data, error } = await useFetch('https://subdomain.okta.com/api/v1/brands')

                if (error.value) {
                    throw new Error(error.value.message)
                }

                this.brands = data.value || []
            } catch (err) {
                this.error = err.message
            } finally {
                this.loading = false
            }
        }
    },
});