<script setup>
defineProps({
    item: {
        type: Object,
        required: true
    }
});
</script>

<template>
    <NuxtLink to=""
        class="swiper-slide text-center flex flex-col justify-center items-center gap-5 shadow bg-primary-1 py-5 px-1.5 rounded-md transition-300 hover:bg-primary group cursor-pointer">
        <img :src="item.image" :alt="item.name.toLowerCase()"
            class="w-16 h-16 object-cover m-auto group-hover:animate-shake" />
        <h2 class="capitalize text-sm md:text-base transition-300 group-hover:text-secondary">
            {{ item.name }}
        </h2>
    </NuxtLink>
</template>