<template>
    <header class="header border-b z-50 transition-all duration-500 ease-out">
        <div class="container">
            <div class="grid grid-cols-2 md:grid-cols-3 items-center py-6 px-5">
                <!-- Social media -->
                <ul class="social-media">
                    <li class="">
                        <a href="" class="socila-media-link">
                            <font-awesome-icon :icon="['fab', 'facebook-f']" />
                        </a>
                    </li>
                    <li class="">
                        <a href="" class="socila-media-link">
                            <font-awesome-icon :icon="['fab', 'instagram']" />
                        </a>
                    </li>
                    <li class="">
                        <a href="" class="socila-media-link">
                            <font-awesome-icon :icon="['fab', 'twitter']" />
                        </a>
                    </li>
                    <li class="">
                        <a href="" class="socila-media-link">
                            <font-awesome-icon :icon="['fab', 'youtube']" />
                        </a>
                    </li>
                </ul>
                <!-- Logo -->
                <NuxtLink to="/" class="uppercase font-extrabold text-center text-3xl italic tracking-wide">
                    <span class="">Zarf</span>
                    <span class="text-secondary">Cart</span>
                </NuxtLink>
                <!-- Other icon -->
                <ul class="shop-tools">
                    <li class="shop-tools-item search-btn">
                        <Icon name="material-symbols:search" class="shop-tools-link" />
                    </li>
                    <li class="shop-tools-item">
                        <Icon name="material-symbols:favorite" class="shop-tools-link" />
                    </li>
                    <li class="shop-tools-item">
                        <Icon name="material-symbols:shopping-bag-outline" class="cart shop-tools-link" />
                        <p
                            class="cart-count cart-top-count">
                            0
                        </p>
                    </li>
                    <li class="flex items-center relative lg:hidden">
                        <Icon name="material-symbols:segment" class="mobile-nav-btn shop-tools-link" />
                    </li>
                </ul>
                <!-- search section -->
                 <layout-search />
                
                <!-- cart section -->
                 <layout-cart />
                
                <!-- login section -->
                <layout-login/>
            </div>
        </div>
    </header>
</template>