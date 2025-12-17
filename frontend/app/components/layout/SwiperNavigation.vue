<script setup>
defineProps({
    addClass: {
        type: Object,
        required: true
    }
});
</script>

<template>
    <div class="swiper-navigation hidden lg:block">
        <button :class="[addClass.prev, 'swiper-nav prev disabled:opacity-0']">
            <Icon name="material-symbols:arrow-back-ios-rounded" class="absolute top-1/2 left-3 -translate-y-1/2" />
        </button>
        <button :class="[addClass.next, 'swiper-nav next disabled:opacity-0']">
            <Icon name="material-symbols:arrow-forward-ios-rounded" class="absolute top-1/2 left-3 -translate-y-1/2" />
        </button>
    </div>
</template>