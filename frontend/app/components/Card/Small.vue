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
        class="text-center flex flex-col justify-center items-center gap-5 shadow bg-primary-1 py-5 px-1.5 rounded-md transition-all duration cursor-pointer hover:bg-primary group">
        <img :src="item.image" :alt="item.name" class="w-8 object-cover m-auto group-hover:animate-shake" />
        <h2 class="capitalize text-sm md:text-base transition-300 group-hover:text-secondary">
            {{ item.name }}
        </h2>
    </NuxtLink>
</template>