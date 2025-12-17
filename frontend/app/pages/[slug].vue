<template>
    <section class="">
        <div class="container">
            <div class="flex flex-row justify-between items-center my-10">
                <h2 class="text-2xl capitalize font-bold">Categories</h2>
                <div class="flex flex-row items-center gap-7">
                    <select class="border-b border-black text-gray-500 py-1 text-13 outline-none">
                        <option value="">Alphabetically, A-Z</option>
                        <option value="">Alphabetically, Z-A</option>
                    </select>
                </div>
            </div>

            <div class="grid lg:grid-cols-4 gap-10">
                <!-- Filter -->
                <div
                    class="fixed top-0 -left-full lg:block bg-black bg-opacity-50 w-full h-screen z-50 filter-section transition-300 lg:static lg:bg-transparent lg:h-auto lg:w-auto xl:z-0"
                    v-if="status.toLowerCase() !== 'category' && status.toLowerCase() !== 'brand'">
                    <div class="bg-white w-full md:w-1/2 lg:w-full pt-4 h-screen lg:h-auto">
                        <div class="text-center py-5 lg:hidden">
                            <span
                                class="close-filter material-symbols-outlined text-3xl transition-300 hover:rotate-180 hover:text-secondary cursor-pointer">
                                close
                            </span>
                        </div>
                        <div class="h-filter-screen overflow-auto px-6 lg:h-auto">
                            <p class="flex flex-row justify-start items-center gap-3 border-b uppercase font-bold pb-3">
                                <i class="fa-solid fa-sliders"></i>
                                <span>filter by</span>
                            </p>
                            <button
                                class="py-7 flex flex-row items-center gap-3 uppercase text-xs cursor-pointer transition-300 hover:text-secondary">
                                <i class="fa-solid fa-trash"></i>
                                <span class="font-bold">clear all</span>
                            </button>
        
                            <div class="flex flex-col gap-5">
                                <div class="mb-3">
                                    <div class="filter-header">
                                        <span class="capitalize text-sm flex flex-row items-center gap-3">
                                            <i class="fa-solid fa-align-left text-sm"></i>
                                            <span>category</span>
                                        </span>
                                        <i class="fa-solid fa-minus"></i>
                                    </div>
        
                                    <ul class="filter-items mt-3 flex flex-col gap-2.5">
                                        <li>
                                            <label
                                                class="checkbox flex items-center gap-2 cursor-pointer font-light relative">
                                                <input type="checkbox" class="peer hidden">
                                                <span
                                                    class="w-5 h-5 border rounded-full flex items-center justify-center transition-all peer-checked:bg-secondary peer-checked:text-white">
                                                </span>
                                                <span
                                                    class="material-symbols-outlined absolute top-1/2 -translate-y-1/2 left-0.5 text-base scale-0 transition-all duration-200 peer-checked:scale-100 peer-checked:text-white">
                                                    check
                                                </span>
                                                <span>In stack</span>
                                            </label>
                                        </li>
                                    </ul>
                                </div>
                                <div class="mb-3">
                                    <div class="filter-header">
                                        <span class="capitalize text-sm flex flex-row items-center gap-3">
                                            <i class="fa-solid fa-align-left text-sm"></i>
                                            <span>brands</span>
                                        </span>
                                        <i class="fa-solid fa-minus"></i>
                                    </div>
        
                                    <ul class="filter-items mt-3 flex flex-col gap-2.5">
                                        <li>
                                            <label
                                                class="checkbox flex items-center gap-2 cursor-pointer font-light relative">
                                                <input type="checkbox" class="peer hidden">
                                                <span
                                                    class="w-5 h-5 border rounded-full flex items-center justify-center transition-all peer-checked:bg-secondary peer-checked:text-white">
                                                </span>
                                                <span
                                                    class="material-symbols-outlined absolute top-1/2 -translate-y-1/2 left-0.5 text-base scale-0 transition-all duration-200 peer-checked:scale-100 peer-checked:text-white">
                                                    check
                                                </span>
                                                <span>In stack</span>
                                            </label>
                                        </li>
                                        <li>
                                            <label
                                                class="checkbox flex items-center gap-2 cursor-pointer font-light relative">
                                                <input type="checkbox" class="peer hidden">
                                                <span
                                                    class="w-5 h-5 border rounded-full flex items-center justify-center transition-all peer-checked:bg-secondary peer-checked:text-white">
                                                </span>
                                                <span
                                                    class="material-symbols-outlined absolute top-1/2 -translate-y-1/2 left-0.5 text-base scale-0 transition-all duration-200 peer-checked:scale-100 peer-checked:text-white">
                                                    check
                                                </span>
                                                <span>In stack</span>
                                            </label>
                                        </li>
                                    </ul>
                                </div>
                                <div class="mb-3">
                                    <div class="filter-header">
                                        <span class="capitalize text-sm flex flex-row items-center gap-3">
                                            <i class="fa-solid fa-align-left text-sm"></i>
                                            <span>colors</span>
                                        </span>
                                        <i class="fa-solid fa-minus"></i>
                                    </div>
        
                                    <ul class="mt-3 flex flex-row flex-wrap gap-2.5">
                                        <li>
                                            <label class="flex items-center gap-2 cursor-pointer font-light">
                                                <input type="checkbox" class="peer hidden">
                                                <img src="./assets/images/colors/1.png" alt=""
                                                    class="w-7 h-7 object-cover rounded-full ring-black ring-offset-2 transition-300 peer-checked:ring-2">
                                            </label>
                                        </li>
                                        <li>
                                            <label class="flex items-center gap-2 cursor-pointer font-light">
                                                <input type="checkbox" class="peer hidden">
                                                <img src="./assets/images/colors/2.png" alt=""
                                                    class="w-7 h-7 object-cover rounded-full ring-black ring-offset-2 transition-300 peer-checked:ring-2">
                                            </label>
                                        </li>
                                        <li>
                                            <label class="flex items-center gap-2 cursor-pointer font-light">
                                                <input type="checkbox" class="peer hidden">
                                                <img src="./assets/images/colors/3.png" alt=""
                                                    class="w-7 h-7 object-cover rounded-full ring-black ring-offset-2 transition-300 peer-checked:ring-2">
                                            </label>
                                        </li>
                                        <li>
                                            <label class="flex items-center gap-2 cursor-pointer font-light">
                                                <input type="checkbox" class="peer hidden">
                                                <img src="./assets/images/colors/4.png" alt=""
                                                    class="w-7 h-7 object-cover rounded-full ring-black ring-offset-2 transition-300 peer-checked:ring-2">
                                            </label>
                                        </li>
                                    </ul>
                                </div>
                                <div class="text-end">
                                    <button
                                        class="text-xs bg-gray-200 py-1 px-2.5 rounded-sm transition-300 hover:bg-black hover:text-white">Reset</button>
                                </div>
                                <div class="mb-3">
                                    <div class="filter-header">
                                        <span class="capitalize text-sm flex flex-row items-center gap-3">
                                            <i class="fa-solid fa-align-left text-sm"></i>
                                            <span>tags</span>
                                        </span>
                                    </div>
        
                                    <ul
                                        class="mt-3 flex flex-row flex-wrap gap-2.5 text-gray-700 font-light cursor-pointer">
                                        <li
                                            class="border px-1.5 py-px transition-300 hover:bg-tertiary hover:text-white">
                                            150ml</li>
                                        <li
                                            class="border px-1.5 py-px transition-300 hover:bg-tertiary hover:text-white">
                                            black</li>
                                        <li
                                            class="border px-1.5 py-px transition-300 hover:bg-tertiary hover:text-white">
                                            blue</li>
                                        <li
                                            class="border px-1.5 py-px transition-300 hover:bg-tertiary hover:text-white">
                                            eye care</li>
                                        <li
                                            class="border px-1.5 py-px transition-300 hover:bg-tertiary hover:text-white">
                                            face</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
        
                <!-- Products -->
                <div class="loading-content col-span-4" v-if="status.toLowerCase() === 'category' || status.toLowerCase() === 'brand'">
                    <!-- small card items -->
                    <div class="grid md:grid-cols-2 lg:grid-cols-6 gap-5" v-if="status.toLowerCase() === 'category'">
                        <div v-for="category in categoryStore.categories" :key="category.id">
                            <CardSmall :item="category" />
                        </div>
                    </div>
        
                    <!-- meddium card items -->
                    <div class="grid md:grid-cols-2 lg:grid-cols-6 gap-5" v-if="status.toLowerCase() === 'brand'">
                        <div v-for="brand in brandStore.brands" :key="brand.id">
                            <CardMedium :item="brand" />
                        </div>
                    </div>
        
                    <!-- <div class="loading-data flex flex-row justify-center items-center gap-1 mt-10 opacity-0">
                        <div class="text-lg italic">Loading</div>
                        <div class="loader w-5 aspect-[4/1] bg-gradient-radial from-black to-transparent bg-[length:calc(100%/3)_100%] bg-no-repeat bg-origin-padding clip-inset animate-loading_data"></div>
                    </div> -->
                </div>

                <!-- card items -->
                <div class="loading-content col-span-3" v-if="status.toLowerCase() !== 'category' && status.toLowerCase() !== 'brand'">
                    <!-- card items -->
                    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-y-8 gap-x-5">
                        <div v-for="product in productStore.products" :key="product.id">
                            <CardFull :item="product" />
                        </div>
                    </div>
        
                    <!-- <div class="loading-data flex flex-row justify-center items-center gap-1 mt-10 opacity-0">
                        <div class="text-lg italic">Loading</div>
                        <div class="loader w-5 aspect-[4/1] bg-gradient-radial from-black to-transparent bg-[length:calc(100%/3)_100%] bg-no-repeat bg-origin-padding clip-inset animate-loading_data"></div>
                    </div> -->
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
import { ref } from 'vue';
const route = useRoute();

const status = ref(route.params.slug);
const categoryStore = useCategoryStore();
const brandStore = useBrandStore();
const productStore = useProductStore();

await productStore.fetchProducts();




</script>