<template>
    <header class="bg-primary hidden md:block">
        <div class="flex justify-between items-center container py-1.5">
            <!-- Left top nav -->
            <ul class="flex items-center capitalize gap-2 text-13">
                <li class="border-r border-gray-700 last:border-0">
                    <a href="" class="block transition-300 hover:text-secondary px-2">about</a>
                </li>
                <li class="border-r border-gray-700 last:border-0">
                    <a href="" class="block px-2 transition-300 hover:text-secondary">wishlist</a>
                </li>
                <li class="border-r border-gray-700 last:border-0">
                    <a href="" class="block px-2 transition-300 hover:text-secondary">order tracking</a>
                </li>
            </ul>
            <!-- Right top nav -->
            <div class="flex justify-end items-center">
                <ul class="flex items-center capitalize gap-2 text-13">
                    <li class="border-r border-gray-700 last:border-0">
                        <NuxtLink to="register" class="block px-2 transition-all duration-300 cursor-pointer hover:text-secondary">Register</NuxtLink>
                    </li>
                    <li class="border-r border-gray-700 last:border-0">
                        <span class="login block px-2 cursor-pointer transition-all duration-300 hover:text-secondary">Login</span>
                    </li>
                    <li class="customer-btn border-r border-gray-700 last:border-0 relative">
                        <button class="flex flex-row justify-center items-center gap-1">
                            <span>
                                <img src="https://ui-avatars.com/api/?name=Hasibur Rahman" alt=""
                                    class="w-6 h-6 rounded-full border border-secondary flex flex-row justify-center items-center" />
                            </span>
                            <span>MD Hasibur Rahman</span>
                        </button>
                        <div class="customer-popup-nav rotate-x-90">
                            <ul class="customer-popup-nav-group">
                                <li>
                                    <NuxtLink to="" class="customer-popup-nav-link">my
                                        account</NuxtLink>
                                </li>
                                <li>
                                    <NuxtLink to="" class="customer-popup-nav-link">
                                        Profile</NuxtLink>
                                </li>
                                <li>
                                    <nuxtLink to="" class="customer-popup-nav-link">
                                        logout</nuxtLink>
                                </li>
                            </ul>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </header>
</template>