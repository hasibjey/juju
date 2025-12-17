<script setup></script>

<template>
    <section class="py-10">
        <div class="container">
            <div class="grid lg:grid-cols-3 gap-10 lg:gap-6">
                <div class="lg:col-span-2">
                    <!-- Address -->
                    <div class="">
                        <p class="mb-5 font-bold text-lg">Delivery Address:</p>
                        <div class="grid lg:grid-cols-2 gap-5">
                            <ul class="border rounded-md p-3">
                                <li class="flex flex-row items-start py-1 px-2 text-sm">
                                    <p class="w-[25%]">Name</p>
                                    <p class="w-[75%]">MD Hasibur Rahman</p>
                                </li>
                                <li class="flex flex-row items-start py-1 px-2 text-sm">
                                    <p class="w-[25%]">Phone</p>
                                    <p class="w-[75%]">01945907007</p>
                                </li>
                                <li class="flex flex-row items-start py-1 px-2 text-sm">
                                    <p class="w-[25%]">Counter</p>
                                    <p class="w-[75%]">Bangladesh</p>
                                </li>
                                <li class="flex flex-row items-start py-1 px-2 text-sm">
                                    <p class="w-[25%]">Address</p>
                                    <p class="w-[75%]">House#09, Road#03, Borobag, Bosoti Housing, Mirpur-1205, Dhaka
                                    </p>
                                </li>
                                <li class="flex flex-row items-start py-1 text-sm px-2 pt-3">
                                    <label class="flex items-center gap-2 cursor-pointer w-[70%]">
                                        <span
                                            class="block rounded-full ring-1 ring-offset-1 ring-gray-600 bg-white mb-0.5">
                                            <input type="radio" name="address" class="hidden peer">
                                            <span
                                                class="block w-2.5 h-2.5 rounded-full bg-secondary scale-0 peer-checked:scale-100 transition-300"></span>
                                        </span>
                                        <span>Delivery for home</span>
                                    </label>
                                    <p class="w-[30%] text-end"><button
                                            class="text-xs px-3 py-0.5 bg-red-500 text-white rounded-sm hover:bg-red-600">Delete</button>
                                    </p>

                                </li>
                            </ul>
                            <ul class="border rounded-md p-3">
                                <li class="flex flex-row items-start py-1 px-2 text-sm">
                                    <p class="w-[25%]">Name</p>
                                    <p class="w-[75%]">MD Hasibur Rahman</p>
                                </li>
                                <li class="flex flex-row items-start py-1 px-2 text-sm">
                                    <p class="w-[25%]">Phone</p>
                                    <p class="w-[75%]">01945907007</p>
                                </li>
                                <li class="flex flex-row items-start py-1 px-2 text-sm">
                                    <p class="w-[25%]">Counter</p>
                                    <p class="w-[75%]">Bangladesh</p>
                                </li>
                                <li class="flex flex-row items-start py-1 px-2 text-sm">
                                    <p class="w-[25%]">Address</p>
                                    <p class="w-[75%]">House#09, Road#03, Borobag, Bosoti Housing, Mirpur-1205, Dhaka
                                    </p>
                                </li>
                                <li class="flex flex-row items-start py-1 text-sm px-2 pt-3">
                                    <label class="flex items-center gap-2 cursor-pointer w-[70%]">
                                        <span
                                            class="block rounded-full ring-1 ring-offset-1 ring-gray-600 bg-white mb-0.5">
                                            <input type="radio" name="address" class="hidden peer">
                                            <span
                                                class="block w-2.5 h-2.5 rounded-full bg-secondary scale-0 peer-checked:scale-100 transition-300"></span>
                                        </span>
                                        <span>Delivery for office</span>
                                    </label>
                                    <p class="w-[30%] text-end"><button
                                            class="text-xs px-3 py-0.5 bg-red-500 text-white rounded-sm hover:bg-red-600">Delete</button>
                                    </p>

                                </li>
                            </ul>
                        </div>

                        <!-- New address information insert-->
                        <layoutAddressForm />

                        <div class="flex justify-center mt-10">
                            <button
                                class="flex flex-row justify-center items-center px-4 py-1 gap-3 bg-gray-200 rounded-sm transition-all duration-300 cursor-pointer hover:bg-secondary hover:text-white"
                                id="newAddress">
                                <Icon name="mdi:home-plus" class="text-xl" />
                                <span>New Address</span>
                            </button>
                        </div>
                    </div>

                    <!-- Payment option -->
                    <div class="pt-10">
                        <p class="mb-5 font-bold text-lg">Select your payment gateway:</p>
                        <form action="" method="post">
                            <div class="border flex items-center gap-3 rounded-sm overflow-hidden my-2">
                                <span class="w-10 bg-gray-200 py-2 flex justify-center">
                                    <label class="flex items-center gap-2 cursor-pointer">
                                        <span
                                            class="block rounded-full ring-1 ring-offset-1 ring-gray-600 mb-0.5 bg-white">
                                            <input type="radio" name="payment" class="hidden peer">
                                            <span
                                                class="block w-2.5 h-2.5 rounded-full bg-secondary scale-0 peer-checked:scale-100 transition-300"></span>
                                        </span>
                                    </label>
                                </span>
                                <span class="text-sm">Cash and delivery</span>
                            </div>
                            <div class="border flex items-center gap-3 rounded-sm overflow-hidden my-2">
                                <span class="w-10 bg-gray-200 py-2 flex justify-center">
                                    <label class="flex items-center gap-2 cursor-pointer">
                                        <span
                                            class="block rounded-full ring-1 ring-offset-1 ring-gray-600 mb-0.5 bg-white">
                                            <input type="radio" name="payment" class="hidden peer">
                                            <span
                                                class="block w-2.5 h-2.5 rounded-full bg-secondary scale-0 peer-checked:scale-100 transition-300"></span>
                                        </span>
                                    </label>
                                </span>
                                <span class="text-sm">SSLCommerz</span>
                            </div>
                            <div class="border flex items-center gap-3 rounded-sm overflow-hidden my-2">
                                <span class="w-10 bg-gray-200 py-2 flex justify-center">
                                    <label class="flex items-center gap-2 cursor-pointer">
                                        <span
                                            class="block rounded-full ring-1 ring-offset-1 ring-gray-600 mb-0.5 bg-white">
                                            <input type="radio" name="payment" class="hidden peer">
                                            <span
                                                class="block w-2.5 h-2.5 rounded-full bg-secondary scale-0 peer-checked:scale-100 transition-300"></span>
                                        </span>
                                    </label>
                                </span>
                                <span class="text-sm">ShurjoPay</span>
                            </div>
                        </form>
                    </div>

                    <NuxtLink to=""
                        class="hidden lg:flex lg:justify-center lg:items-center lg:gap-0 lg:hover:gap-2 capitalize w-full bg-gray-200 mt-16 text-center py-2 rounded-sm transition-all duration-300 cursor-pointer hover:bg-secondary hover:text-white group">
                        <span>Confirm your order</span>
                        <Icon name="material-symbols:arrow-right-alt"
                            class="opacity-0 text-xl group-hover:opacity-100" />
                    </NuxtLink>

                </div>
                <!-- Product section -->
                <div class="lg:col-span-1 lg:bg-gray-100 p-3 pb-6 rounded-md">
                    <!-- Coupon section -->
                    <div class="border-b border-gray-500 pb-5">
                        <p class="mb-5 font-bold text-lg">Coupon Code:</p>
                        <form action="" method="post" class="hidden">
                            <div class="flex flex-row items-center bg-white border rounded-md overflow-hidden">
                                <input type="text" class="w-full h-8 outline-none px-3"
                                    placeholder="Enter your coupon code">
                                <button
                                    class="border-l w-32 h-8 bg-gray-50 transition-300 hover:bg-black hover:text-white">Apply</button>
                            </div>
                        </form>
                        <p class="text-center text-sm mb-3 text-secondary">First login, then apply the coupon code.</p>
                        <div class="text-center">
                            <button
                                class="login w-full bg-primary px-6 py-0.5 rounded-sm transition-all duration-300 cursor-pointer hover:bg-secondary hover:text-white">Login</button>
                        </div>
                    </div>

                    <!-- Product information -->
                    <div class="pt-10 border-b border-gray-500 pb-10">
                        <p class="mb-5 font-bold text-lg">Products:</p>

                        <ul class="flex flex-col gap-4">
                            <li class="grid grid-cols-4 gap-2 text-sm">
                                <div class="relative">
                                    <div
                                        class="absolute -top-2 -right-1.5 bg-secondary w-6 h-6 rounded-full text-primary-1 text-xs text-center flex justify-center items-center">
                                        <span class="">1</span>
                                    </div>
                                    <img src="@/assets/images/products/13_62ec8068-cfc4-4cdf-a6de-d296eeca314f_540x.webp"
                                        alt="" class="lg:w-[92px] lg:h-[92px]">
                                </div>
                                <div class="col-span-2">
                                    <p class="">Taxes and shipping calculated at checkout</p>
                                    <p class="text-gray-600">(1 X 39)</p>
                                </div>
                                <p class="text-end">TK 39999.00</p>
                            </li>
                            <li class="grid grid-cols-4 gap-2 text-sm">
                                <div class="relative">
                                    <div
                                        class="absolute -top-2 -right-1.5 bg-secondary w-6 h-6 rounded-full text-primary-1 text-xs text-center flex justify-center items-center">
                                        <span class="">99</span>
                                    </div>
                                    <img src="@/assets/images/products/13_62ec8068-cfc4-4cdf-a6de-d296eeca314f_540x.webp"
                                        alt="" class="lg:w-[92px] lg:h-[92px]">
                                </div>
                                <div class="col-span-2">
                                    <p class="">Taxes and shipping calculated at checkout</p>
                                    <p class="text-gray-600">(1 X 39)</p>
                                </div>
                                <p class="text-end">TK 39999.00</p>
                            </li>
                        </ul>
                    </div>

                    <!-- Product total -->
                    <div class="pt-10">
                        <ul class="flex flex-col gap-4 text-sm">
                            <li class="grid grid-cols-2">
                                <p>Subtotal</p>
                                <p class="text-end">TK 39999.00</p>
                            </li>
                            <li class="grid grid-cols-2">
                                <p>Discount</p>
                                <p class="text-end">TK 39999.00</p>
                            </li>
                            <li class="grid grid-cols-2">
                                <p>Shipping</p>
                                <p class="text-end">TK 39999.00</p>
                            </li>
                            <li class="grid grid-cols-2 text-lg">
                                <p>Total</p>
                                <p class="text-end font-extrabold">TK 39999.00</p>
                            </li>
                        </ul>
                    </div>

                    <NuxtLink to=""
                        class="block lg:hidden capitalize w-full bg-gray-200 mt-16 text-center py-2 rounded-sm transition-all duration-300 hover:bg-secondary hover:text-white group">
                        <span>Confirm your order</span>
                        <Icon name="material-symbols:arrow-right-alt"
                            class="opacity-0 text-xl group-hover:opacity-100" />
                    </NuxtLink>
                </div>
            </div>
        </div>
    </section>
</template>