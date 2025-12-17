import { defineStore } from 'pinia';
import sunscreen from '@/assets/images/categories/sunscreen.png'
import shampoo from '@/assets/images/categories/bottle.png'
import lotion from '@/assets/images/categories/lotion.png'
import makup from '@/assets/images/categories/makeup.png'
import lipstick from '@/assets/images/categories/lipstick.png'
import serum from '@/assets/images/categories/serum.png'
import care from '@/assets/images/categories/care.png'

export const useCategoryStore = defineStore('category', {
    state: () => ({
        categories: [
            { id: 1, name: 'sunscreen', slug: 'sunscreen', image: sunscreen },
            { id: 2, name: 'Shampoo', slug: 'Shampoo', image: shampoo },
            { id: 3, name: 'Lotion', slug: 'Lotion', image: lotion },
            { id: 4, name: 'Makeup', slug: 'Makeup', image: makup },
            { id: 5, name: 'Lipstick', slug: 'Lipstick', image: lipstick },
            { id: 6, name: 'Serum', slug: 'Serum', image: serum },
            { id: 7, name: 'baby care', slug: 'baby_care', image: care },
        ],
    }),
    actions: {
        setCategories(categories) {
            this.categories = categories;
        },
    },
});