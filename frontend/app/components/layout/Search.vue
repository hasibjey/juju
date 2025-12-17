<template>
    <section class="search-section -right-full">
        <div class="bg-white w-full md:w-1/2 lg:w-1/3 h-full">
            <div class="text-center py-5">
                <Icon name="material-symbols:close" class="close-search close-btn" />
            </div>
            <div class="relative mx-8">
                <input type="text" class="input-control" placeholder="Search here" />

                <span class="search-icon absolute top-1/2 -translate-x-1/2 right-0 text-2xl cursor-pointer hidden">
                    <Icon name="material-symbols:search" />
                </span>
                <span class="search-lodding absolute top-2 right-0  text-2xl cursor-pointer">
                    <Icon name="material-symbols:sync" class="animate-spin" />
                </span>
            </div>
            <div class="overflow-auto h-search-item mt-2">
                <ul class="mt-5 px-8">
                    <li class="flex flex-row justify-between items-start py-2 border-gray-300 gap-5" v-for="n in 10"
                        :key="n">
                        <img src="/assets/images/13_62ec8068-cfc4-4cdf-a6de-d296eeca314f_small.webp" alt=""
                            class="w-24 h-2w-24 object-cover border rounded-sm bg-black bg-opacity-50" />
                        <div class="w-full group">
                            <h2 class="">
                                <a href="" class="transition-300 group-hover:text-secondary">Flower
                                    Harmonizing Cream Flower Harmonizing Cream</a>
                            </h2>
                            <span class="text-sm mt-2 text-secondary group-hover:text-black">$19.00 x
                                1</span>
                        </div>
                    </li>
                </ul>
                <a href=""
                    class="block py-1 rounded-sm border border-secondary text-center mt-3 uppercase italic mx-8 transition-300 hover:bg-black hover:border-black hover:text-white group">
                    <span class="flex flex-row justify-center items-center gap-2">
                        <span>See all</span>
                    </span>
                </a>
            </div>
        </div>
    </section>
</template>