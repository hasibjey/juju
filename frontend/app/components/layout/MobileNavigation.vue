<template>
    <section class="fixed bottom-0 left-0 w-full bg-primary-1 z-40 shadow-inner md:hidden">
        <ul class="grid grid-cols-5 items-center gap-5 px-4 pt-4 pb-1 *:uppercase *:text-lg text-gray-600">
            <li>
                <a href="" class="flex flex-col justify-center items-center gap-2">
                    <Icon name="material-symbols:favorite" class="text-2xl" />
                    <span class="text-xs text-gray-500">wishlist</span>
                </a>
            </li>
            <li class="flex flex-col justify-center items-center gap-2 relative cart">
                <icon name="ri:shopping-basket-2-fill" class="text-2xl" />
                <span class="text-xs text-gray-500">cart</span>
                <span
                    class="cart-count flex justify-center items-center w-5 h-5 absolute -top-2.5 right-2 rounded-full bg-secondary text-xs text-center text-white pointer-events-none">0</span>
            </li>
            <li>
                <NuxtLink to="/" class="flex flex-col justify-center items-center gap-2">
                    <Icon name="ic:baseline-house" class="text-2xl" />
                    <span class="text-xs text-gray-500">home</span>
                </NuxtLink>
            </li>
            <li class="flex flex-col justify-center items-center gap-2 search-btn">
                <Icon name="material-symbols:search" class="text-2xl" />
                <span class="text-xs text-gray-500">search</span>
            </li>
            <li class="flex flex-col justify-center items-center gap-2 login">
                <Icon name="material-symbols:account-circle" class="text-2xl" />
                <!-- <img src="https://ui-avatars.com/api/?name=Hasibur Rahman" alt=""
                        class="w-6 h-6 rounded-full border border-secondary flex flex-row justify-center items-center"> -->
                <span class="text-xs text-gray-500">login</span>
            </li>
        </ul>
    </section>
</template>