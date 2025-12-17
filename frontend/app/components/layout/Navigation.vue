<template>
    <nav class="navigation -left-full">
        <div class="bg-white w-full h-full">
            <div class="text-center py-5 lg:hidden">
                <div class="text-center py-5">
                    <Icon name="material-symbols:close" class="close-nav close-btn" />
                </div>
            </div>
            <ul class="nav-group">
                <li class="nav-item">
                    <NuxtLink to="/" class="nav-link">Home</NuxtLink>
                </li>
                <li class="nav-item group">
                    <a href="javascript:void(0)"
                        class="flex flex-row justify-between items-center transition-300 xl:hover:text-secondary">
                        <span>Shop</span>
                        <span class="nav-angle transition-all duration-300 rotate-0 text-lg mr-2 lg:hidden">
                            <Icon name="material-symbols:arrow-forward-ios-rounded" />
                        </span>
                    </a>
                    <ul class="nav-sub-group h-sub-nav-group hidden">
                        <li v-for="n in 20" :key="n">
                            <a href="" class="block px-4 py-1.5 transition-300 hover:text-secondary">Sub Item {{ n
                                }}</a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a href="" class="nav-link">About</a>
                </li>
                <li class="nav-item">
                    <NuxtLink to="/category" class="nav-link">Category</NuxtLink>
                </li>
                <li class="nav-item">
                    <a href="./products.html" class="nav-link">Products</a>
                </li>
                <li class="nav-item">
                    <a href="./product.html" class="nav-link">Product</a>
                </li>
                <li class="nav-item">
                    <NuxtLink to="/cart" class="nav-link">Cart</NuxtLink>
                </li>
                <li class="nav-item">
                    <NuxtLink to="/checkout" class="nav-link">Checkout</NuxtLink>
                </li>
            </ul>
        </div>
    </nav>
</template>