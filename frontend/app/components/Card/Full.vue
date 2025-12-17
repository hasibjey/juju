<script setup>
defineProps({
    item: {
        type: Object,
        required: true
    }
});
</script>

<template>
    <div class="card">
        <!-- image section -->
        <div class="card-header product-image-section group">
            <NuxtLink to="" class="product-image">
                <img :src="item.image" alt=""
                    class="transition-all duration-700 lg:group-hover:scale-150 overflow-hidden" />
            </NuxtLink>

            <ul class="product-icon-group bottom-5">
                <li class="product-icon-item translate-y-17 group-hover:translate-y-0" onclick=''>
                    <Icon name="mdi:cards-heart-outline" class=" text-2xl pointer-events-none" />
                </li>
                <!-- <li class="product-icon-item translate-y-17 group-hover:translate-y-0">
                    <Icon name="material-symbols:favorite-outline-rounded" class="text-2xl pointer-events-none" />
                </li> -->
                <li class="product-icon-item translate-y-17 group-hover:translate-y-0 delay-200">
                    <Icon name="mdi:cart-plus" class="text-2xl pointer-events-none" />
                </li>
                <!-- <li class="product-icon-item translate-y-17 group-hover:translate-y-0 delay-300" onclick=''>
                    <Icon name="mdi:cart-plus" class="text-2xl pointer-events-none" />
                </li> -->
            </ul>

            <!-- popup cart box -->
            <div class="popup-cart-box bg-white p-3 absolute bottom-18 right-0 left-0 mx-3 rounded shadow z-50 hidden">
                <div class="mb-4 flex flex-col gap-2">
                    <div class="text-center italic">Please select color and size</div>
                    <div class="text-center italic">Please select color</div>
                    <div class="text-center italic">Please select size</div>
                    <!-- color section -->
                    <div class="">
                        <p class="uppercase text-xs font-bold mb-1">color:</p>
                        <ul class="flex flex-row items-center gap-3">
                            <li>
                                <label class="color-checkbox-product flex items-center gap-2 cursor-pointer font-light">
                                    <input type="radio" class="peer hidden" name="color" value="">
                                    <div class="w-5 h-5 object-cover rounded-full ring-black ring-offset-2 transition-300 peer-checked:ring-2"
                                        style="background-color: FF0;"></div>
                                </label>
                            </li>
                        </ul>
                    </div>
                    <!-- size section -->
                    <div class="">
                        <p class="uppercase text-xs font-bold mb-1">size:</p>
                        <ul class="flex flex-row items-center gap-3">
                            <li>
                                <label class="flex items-center gap-2">
                                    <input type="checkbox" class="peer hidden" name="size" value="">
                                    <div
                                        class="border py-0.5 px-1 text-xs cursor-pointer font-normal transition-all duration-500 hover:bg-black hover:text-white peer-checked:bg-black peer-checked:text-white">
                                    </div>
                                </label>
                            </li>
                        </ul>
                    </div>
                </div>
                <button type="submit"
                    class="add-to-cart bg-secondary w-full text-white px-3 py-1 rounded font-semibold hover:bg-secondary/80 transition-300 cursor-pointer"
                    onclick=''>
                    Add to Cart
                </button>
            </div>

            <!-- condition section -->
            <div class="">
                <span class="absolute top-3 left-3 bg-secondary text-white text-xs px-2 py-1 rounded font-semibold"> New
                </span>
                <span class="absolute top-3 left-3 bg-secondary text-white text-xs px-2 py-1 rounded font-semibold"> Hot
                </span>
                <span class="absolute top-3 left-3 bg-secondary text-white text-xs px-2 py-1 rounded font-semibold">
                    Sale </span>
            </div>

            <!-- discount section -->
            <div class="">
                <span class="absolute top-3 right-3 bg-secondary text-white text-xs px-2 py-1 rounded font-semibold">
                    -%
                </span>
            </div>

        </div>

        <!-- content section -->
        <div class="flex flex-col gap-1">
            <NuxtLink to="">
                <h2 class="tarnsition-all duration-300 hover:text-secondary cursor-pointer h-6 truncate">
                    {{ item.title }}
                </h2>
            </NuxtLink>
            <div class="cursor-pointer">
                <Icon name="mdi:star" class="text-gray-500 text-lg transition-all duration-300 hover:text-secondary" />
                <Icon name="mdi:star" class="text-gray-500 text-lg transition-all duration-300 hover:text-secondary" />
                <Icon name="mdi:star" class="text-gray-500 text-lg transition-all duration-300 hover:text-secondary" />
                <Icon name="mdi:star" class="text-gray-500 text-lg transition-all duration-300 hover:text-secondary" />
                <Icon name="mdi:star" class="text-gray-500 text-lg transition-all duration-300 hover:text-secondary" />
            </div>
            <div class="text-gray-400 flex items-center gap-1">
                <span class="text-tertiary">${{ item.price }}</span>
                <del class="text-sm">$99.00</del>
            </div>
        </div>
    </div>
</template>