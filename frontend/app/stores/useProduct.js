import { defineStore } from 'pinia';

export const useProductStore = defineStore('product', {
    state: () => ({
        products: [],
        loading: false,
        error: null
    }),
    actions: {
        async fetchProducts() {
            this.loading = true
            this.error = null

            try {
                const { data, error } = await useFetch('https://fakestoreapi.com/products')

                if (error.value) {
                    throw new Error(error.value.message)
                }

                this.products = data.value || []
            } catch (err) {
                this.error = err.message
            } finally {
                this.loading = false
            }
        }
    },
});