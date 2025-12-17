<template>
  <div class="px-2">
    <!-- Categories -->
    <section class="my-10">
      <div class="container">
        <div class="slider-section relative">
          <Swiper :modules="[Navigation, Pagination]" :navigation="{
            nextEl: '.category-button-next',
            prevEl: '.category-button-prev',
          }" :breakpoints="{
            '425': {
              slidesPerView: 2,
              spaceBetween: 20,
            },
            '768': {
              slidesPerView: 4,
              spaceBetween: 20,
            },
            '1280': {
              slidesPerView: 6,
              spaceBetween: 20,
            },
          }" class="mySwiper">
            <SwiperSlide v-for="cat in category.categories" :key="cat.id">
              <CardSmall :item="cat" />
            </SwiperSlide>
          </Swiper>
          <layoutSwiperNavigation :addClass="{ next: 'category-button-next', prev: 'category-button-prev'}" />
        </div>
      </div>
    </section>

    <!-- Main Slider -->
    <section class="py-10">
      <div class="container ">
        <div class="relative">
          <Swiper :modules="[Navigation, Pagination]" :navigation="{
            nextEl: '.main-button-next',
            prevEl: '.main-button-prev',
          }" slidesPerView="1" class="main-slider rounded-md relative">
            <SwiperSlide v-for="slid in slider.sliders" :key="slid.id">
              <img :src="slid.image" alt="" class="w-full max-h-[690px] object-cover rounded-md" />
            </SwiperSlide>
          </Swiper>
          <layoutSwiperNavigation :addClass="{ next: 'main-button-next', prev: 'main-button-prev' }" />
        </div>
      </div>
    </section>

    <!-- Notice section -->
    <section class="py-10">
      <div class="container">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 md:gap-5">
          <div
            class="px-16 py-5 border-0 md:border-r last:border-0 flex flex-col justify-center items-center gap-3 text-center">
            <img src="@/assets/images/i-1_120x.png" alt="" />
            <h3 class="capitalize text-lg font-semibold mt-4">
              Free Shipping
            </h3>
            <p class="text-gray-400">
              Free shipping on all US order or order above $200
            </p>
          </div>
          <div
            class="px-16 py-5 border-0 md:border-r last:border-0 md:border-0 flex flex-col justify-center items-center gap-3 text-center">
            <img src="@/assets/images/i-2_120x.png" alt="" />
            <h3 class="capitalize text-lg font-semibold mt-4">
              Support 24/7
            </h3>
            <p class="text-gray-400">
              Contact us 24 hours a day, 7 days a week
            </p>
          </div>
          <div
            class="px-16 py-5 border-0 md:border-r last:border-0 flex flex-col justify-center items-center gap-3 text-center">
            <img src="@/assets/images/i-3_120x.png" alt="" />
            <h3 class="capitalize text-lg font-semibold mt-4">
              7 Days Return
            </h3>
            <p class="text-gray-400">
              Simply return it within 7 days for an exchange.
            </p>
          </div>
          <div
            class="px-16 py-5 border-0 md:border-r last:border-0 flex flex-col justify-center items-center gap-3 text-center">
            <img src="@/assets/images/i-4_120x.png" alt="" />
            <h3 class="capitalize text-lg font-semibold mt-4">
              Payment Secure
            </h3>
            <p class="text-gray-400">We ensure secure payment with PEV</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Product tab -->
    <section class="py-10 mx-2 lg:mx-0">
      <div class="container">
        <div class="text-center text-4xl mb-8">Gotta Have I</div>
        <section class="tab-container">
          <!-- Tab navigation -->
          <ul class="tab">
            <li class="tab-item active" data-target="new">
              new
            </li>
            <li class="tab-item" data-target="trending">
              trending
            </li>
            <li class="tab-item" data-target="popular">
              popular
            </li>
          </ul>
          <!-- Tab content -->
          <div class="tab-content active" id="new">
            <!-- Item loading -->
            <div class="text-center" v-if="productStore.loading">Loading...</div>
            <div class="relative" v-else>
              <Swiper :modules="[Navigation, Pagination]" :navigation="{
                nextEl: '.new-button-next',
                prevEl: '.new-button-prev',
              }" :breakpoints="{
                '425': {
                  slidesPerView: 1,
                  spaceBetween: 20,
                },
                '768': {
                  slidesPerView: 2,
                  spaceBetween: 20,
                },
                '1024': {
                  slidesPerView: 3,
                  spaceBetween: 20,
                },
                '1280': {
                  slidesPerView: 4,
                  spaceBetween: 20,
                },
              }" class="product-slider">
                <SwiperSlide v-for="product in productStore.products" :key="product.id">
                  <card-full :item="product" />
                </SwiperSlide>
              </Swiper>
              <layoutSwiperNavigation :addClass="{ next: 'new-button-next', prev: 'new-button-prev' }" />
            </div>
          </div>
          <div class="tab-content" id="trending">
            <!-- Item loading -->
            <div class="text-center" v-if="productStore.loading">Loading...</div>
            <div class="relative" v-else>
              <Swiper :modules="[Navigation, Pagination]" :navigation="{
                nextEl: '.trending-button-next',
                prevEl: '.trending-button-prev',
              }" :breakpoints="{
                '425': {
                  slidesPerView: 1,
                  spaceBetween: 20,
                },
                '768': {
                  slidesPerView: 2,
                  spaceBetween: 20,
                },
                '1024': {
                  slidesPerView: 3,
                  spaceBetween: 20,
                },
                '1280': {
                  slidesPerView: 4,
                  spaceBetween: 20,
                },
              }" class="product-slider">
                <SwiperSlide v-for="product in productStore.products" :key="product.id">
                  <card-full :item="product" />
                </SwiperSlide>
              </Swiper>
              <layoutSwiperNavigation :addClass="{ next: 'trending-button-next', prev: 'trending-button-prev' }" />
            </div>
          </div>
          <div class="tab-content" id="popular">
            <!-- Item loading -->
            <div class="text-center" v-if="productStore.loading">Loading...</div>
            <div class="relative" v-else>
              <Swiper :modules="[Navigation, Pagination]" :navigation="{
                nextEl: '.popular-button-next',
                prevEl: '.popular-button-prev',
              }" :breakpoints="{
                '425': {
                  slidesPerView: 1,
                  spaceBetween: 20,
                },
                '768': {
                  slidesPerView: 2,
                  spaceBetween: 20,
                },
                '1024': {
                  slidesPerView: 3,
                  spaceBetween: 20,
                },
                '1280': {
                  slidesPerView: 4,
                  spaceBetween: 20,
                },
              }" class="product-slider">
                <SwiperSlide v-for="product in productStore.products" :key="product.id">
                  <card-full :item="product" />
                </SwiperSlide>
              </Swiper>
              <layoutSwiperNavigation :addClass="{ next: 'popular-button-next', prev: 'popular-button-prev' }" />
            </div>
          </div>
        </section>
      </div>
    </section>

    <!-- adds section -->
    <section class="py-20">
      <div class="container">
        <div class="add-group">
          <a href="" class="add-item group">
            <img src="@/assets/images/products/13_62ec8068-cfc4-4cdf-a6de-d296eeca314f_540x.webp" alt=""
              class="w-40 h-40 m-auto object-cover" />
            <h2 class="mt-5 text-center h-[48px] transition-all duration-500 hover:text-secondary">100% Pure natural
              hemp seed oil</h2>
          </a>
          <a href="" class="add-item group">
            <img src="@/assets/images/products/14_72b3e5ca-1587-4389-92c7-562df39a4c72_540x.webp" alt=""
              class="w-40 h-40 m-auto object-cover" />
            <h2 class="mt-5 text-center h-[48px] transition-all duration-500 hover:text-secondary">100% Pure natural
              hemp seed oil</h2>
          </a>
          <a href="" class="add-item group">
            <img src="@/assets/images/products/19_540x.webp" alt="" class="w-40 h-40 m-auto object-cover" />
            <h2 class="mt-5 text-center h-[48px] transition-all duration-500 hover:text-secondary">100% Pure natural
              hemp seed oil</h2>
          </a>
          <a href="" class="add-item group">
            <img src="@/assets/images/products/47_540x.webp" alt="" class="w-40 h-40 m-auto object-cover" />
            <h2 class="mt-5 text-center h-[48px] transition-all duration-500 hover:text-secondary">100% Pure natural
              hemp seed oil</h2>
          </a>
        </div>
      </div>
    </section>

    <!-- Brands -->
    <section class="my-10">
      <div class="container">
        <div class="text-start text-4xl mb-8">Brands</div>
        <div class="slider-section relative">
          <Swiper :modules="[Navigation, Pagination]" :navigation="{
            nextEl: '.brand-button-next',
            prevEl: '.brand-button-prev',
          }" :breakpoints="{
            '425': {
              slidesPerView: 2,
              spaceBetween: 20,
            },
            '768': {
              slidesPerView: 4,
              spaceBetween: 20,
            },
            '1280': {
              slidesPerView: 6,
              spaceBetween: 20,
            },
          }" class="mySwiper">
            <SwiperSlide v-for="brand in brandStore.brands" :key="brand.id">
              <card-medium :item="brand" />
            </SwiperSlide>
          </Swiper>
          <layoutSwiperNavigation :addClass="{ next: 'brand-button-next', prev: 'brand-button-prev' }" />
        </div>
      </div>
    </section>


  </div>
</template>

<script setup>
import { Navigation, Pagination } from 'swiper/modules'

const category = useCategoryStore();
const slider = useSliderStore();
const productStore = useProductStore();
const brandStore = useBrandStore();

await productStore.fetchProducts();

</script>

<style scoped></style>