<template>
    <section class="cart-section -right-full">
        <div class="bg-white w-full md:w-1/2 lg:w-1/3 h-full">
            <div class="text-center py-5">
                <Icon name="material-symbols:close" class="close-cart close-btn" />
            </div>
            <div class="overflow-auto h-cart-item">
                <ul class="mt-5 px-8">
                    <li class="flex flex-row justify-between items-start py-2 border-gray-300 gap-5" v-for="n in 10"
                        :key="n">
                        <div class="relative">
                            <div
                                class="absolute -top-2 -right-1.5 bg-secondary w-6 h-6 rounded-full text-primary-1 text-xs text-center flex justify-center items-center">
                                <span class="">1</span>
                            </div>
                            <img src="/assets/images/13_62ec8068-cfc4-4cdf-a6de-d296eeca314f_small.webp" alt=""
                                class="w-24 h-2w-24 object-cover border rounded-sm bg-black bg-opacity-50" />
                        </div>
                        <div class="w-full group">
                            <h2 class="">
                                <a href="" class="transition-300 group-hover:text-secondary">Flower
                                    Harmonizing Cream Flower Harmonizing Cream</a>
                            </h2>
                            <span class="text-sm mt-2 text-secondary group-hover:text-black">
                                <span class="text-xs">TK</span>
                                <span>19.00</span>
                            </span>
                        </div>
                        <div class="w-10">
                            <div class="w-8 h-8 bg-gray-100 rounded-full group cursor-pointer relative flex justify-center items-center">
                                <span
                                    class="transition-all duration-300 group-hover:text-secondary mt-1 text-gray-600 text-sm">
                                    <Icon name="fa-solid:trash-alt" />
                                </span>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
            <div class="px-8 mt-8 flex flex-col gap-5 pb-5">
                <p class="flex flex-row justify-between items-center font-semibold text-lg">
                    <span>Total</span>
                    <span>$299.00</span>
                </p>
                <div class="flex flex-row justify-between items-center gap-5 *:block *:text-center">
                    <NuxtLink to=""
                        class="rounded-sm w-full py-2 uppercase text-xs font-semibold italic bg-black text-white hover:bg-secondary transition-all duration-300 cursor-pointer">
                        Check out
                    </NuxtLink>
                    <NuxtLink to=""
                        class="rounded-sm w-full py-2 uppercase text-xs font-semibold italic bg-secondary text-white hover:bg-black transition-all duration-300 cursor-pointer">
                        View Cart
                    </NuxtLink>
                </div>
            </div>
        </div>
    </section>
</template>