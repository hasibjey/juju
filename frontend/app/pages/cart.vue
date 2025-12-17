<script setup>

</script>

<template>
    <section class="py-10 px-2">
        <div class="container">
            <h2 class="text-center text-2xl font-bold uppercase tracking-wide">
                <span class="border-b-2 border-secondary pb-1">your Cart</span>
            </h2>

            <!-- cart -->
            <div class="hidden md:flex md:flex-col lg:flex-row mt-10 gap-5 items-start">
                <div class="border border-border rounded-sm md:w-full lg:w-[70%]">
                    <table class="w-full cart-table">
                        <tbody>
                            <tr>
                                <th>#</th>
                                <th>Items</th>
                                <th>QTY</th>
                                <th>Rate</th>
                                <th>Total</th>
                            </tr>
                            <tr
                                class="border-b last:border-none border-gray-400 *:py-3 *:px-2 *:border-r *:last:border-none *:border-gray-400">
                                <th>
                                    <Icon name="material-symbols:delete-forever-rounded"
                                        class="text-2xl transition-all duration-300 cursor-pointer scale-100 hover:text-red-600 active:scale-0" />
                                </th>
                                <td>
                                    Brazilian Kiss Cupuacu Lip Brazilian Kiss Cupuacu Lip Brazilian Kiss Cupuacu Lip
                                </td>
                                <td>
                                    <div class="">
                                        <div class="flex flex-row border border-gray-400 rounded-sm">
                                            <button
                                                class="decrease w-6 px-1.5 text-gray-300 text-sm flex items-center transition-300 hover:text-secondary cursor-pointer">
                                                <font-awesome-icon :icon="['fas', 'plus']"
                                                    class="text-secondary hover:text-primary transition-all duration-300" />
                                            </button>
                                            <input type="text"
                                                class="w-[100px] text-center border-x border-gray-400 py-2" value="1"
                                                disabled>
                                            <button
                                                class="increase w-6 px-1.5 text-gray-300 text-sm flex items-center transition-300 hover:text-secondary cursor-pointer">
                                                <font-awesome-icon :icon="['fas', 'minus']"
                                                    class="text-secondary hover:text-primary transition-all duration-300" />
                                            </button>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    TK 39.00
                                </td>
                                <td>
                                    TK 39999.00
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="bg-gray-100 md:w-full lg:w-[30%] rounded-sm px-3 py-4">
                    <ul class="grid grid-cols-2 mb-3">
                        <li>Total</li>
                        <li class="text-end font-bold text-xl">TK 999999.00</li>
                    </ul>
                    <p class="text-sm text-center mb-10">Discount and shipping calculated at checkout</p>
                    <NuxtLink to=""
                        class="flex justify-center items-center gap-0 bg-primary text-black w-full text-base rounded-sm py-1.5 text-center transition-all duration-300 hover:bg-secondary hover:text-white  hover:gap-2 group">
                        <span>Checkout</span>
                        <Icon name="material-symbols:arrow-right-alt"
                            class="opacity-0 text-xl group-hover:opacity-100" />
                    </NuxtLink>
                </div>
            </div>

            <!-- Mobile cart -->
            <div class="mt-10 flex flex-col gap-4 md:hidden">
                <div class="bg-gray-100 md:w-full lg:w-[30%] rounded-sm px-3 py-4">
                    <ul class="grid grid-cols-2 mb-3">
                        <li>Total</li>
                        <li class="text-end font-bold text-xl">TK 999999.00</li>
                    </ul>
                    <p class="text-sm text-center mb-10">Discount and shipping calculated at checkout</p>
                    <NuxtLink to=""
                        class="flex justify-center items-center gap-0 bg-primary text-black w-full text-base rounded-sm py-1.5 text-center transition-all duration-300 hover:bg-secondary hover:text-white  hover:gap-2 group">
                        <span>Checkout</span>
                        <Icon name="material-symbols:arrow-right-alt"
                            class="opacity-0 text-xl group-hover:opacity-100" />
                    </NuxtLink>
                </div>
                <div class="border border-border rounded-sm">
                    <table class="w-full cart-mobile-table">
                        <thead>
                            <tr
                                class="border-b last:border-b-none border-border *:py-3 *:px-2 *:border-r *:last:border-none *:border-border">
                                <th class="w-[70%]">Items</th>
                                <th class="w-[30%]">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="border-b last:border-none *:py-1 *:px-2">
                                <td class="border-r last:border-none border-border flex flex-col gap-3">
                                    <div class="">
                                        Brazilian Kiss Cupuacu Lip Brazilian Kiss Cupuacu Lip Brazilian Kiss
                                        Cupuacu Lip
                                    </div>
                                    <div>
                                        <p class="text-gray-500">Quantity:</p>
                                        <div class="flex flex-row border w-[148px]">
                                            <button
                                                class="decrease w-6 px-1.5 text-gray-300 text-sm flex items-center transition-300 hover:text-secondary">
                                                <font-awesome-icon :icon="['fas', 'plus']" />
                                            </button>
                                            <input type="text" class="w-[100px] text-center border-x py-2" value="1"
                                                disabled>
                                            <button
                                                class="increase w-6 px-1.5 text-gray-300 text-sm flex items-center transition-300 hover:text-secondary">
                                                <font-awesome-icon :icon="['fas', 'minus']" />
                                            </button>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Rate:</span>
                                        39.00
                                    </div>
                                    <Icon name="material-symbols:delete-forever-rounded"
                                        class="text-2xl cursor-pointer text-secondary scale-100 transition-all duration-300 active:scale-0" />
                                </td>
                                <td class="border-r last:border-none text-end text-wrap">
                                    TK.399999.00
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</template>