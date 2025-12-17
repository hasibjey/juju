<template>
    <footer class="mt-10 pt-20 pb-5 bg-gray-100 px-2">
        <div class="container mb-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
                <div class="">
                    <div class="text-center">
                        <img src="@/assets/images/zarfcart_logo.png" alt="" class="w-32 mb-3" />
                    </div>
                    <p class="text-justify">
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Sit
                        repudiandae odio laborum molestias ab illo repellendus quod dolor
                        est! Repellat vel aspernatur quas. Alias, reprehenderit similique?
                        Aperiam magni quos praesentium?
                    </p>

                    <div class="mt-5 flex flex-col gap-2">
                        <!-- <p class="flex flex-row items-start gap-3">
                                <i class="fa-solid fa-house-chimney"></i>
                                <span class="font-normal">
                                    PA-74, Baishakhi Sarani, Middle Badda, Dhaka-1212
                                </span>
                            </p> -->
                        <p class="flex flex-row items-center gap-3">
                            <Icon name="material-symbols:attach-email-outline" class="text-xl" />
                            <a href=""
                                class="font-normal transition-all duration-300 hover:text-secondary hover:pl-1">info@xavimart.com</a>
                        </p>
                        <p class="flex flex-row items-center gap-3">
                            <Icon name="material-symbols:phone-in-talk-watchface-indicator-outline" class="text-lg" />
                            <a href=""
                                class="font-normal transition-all duration-300 hover:text-secondary hover:pl-1">01945907007</a>
                        </p>
                    </div>
                </div>

                <div class="">
                    <h3 class="footer-nav-title">company</h3>
                    <ul class="text-sm">
                        <li class="">
                            <a href="" class="footer-nav-link">about</a>
                        </li>
                        <li class="">
                            <a href="" class="footer-nav-link">contact</a>
                        </li>
                        <li class="">
                            <a href="" class="footer-nav-link">career</a>
                        </li>
                    </ul>
                </div>

                <div class="">
                    <h3 class="footer-nav-title">help</h3>
                    <ul class="text-sm">
                        <li class="">
                            <a href="" class="footer-nav-link">order
                                tracking</a>
                        </li>
                        <li class="">
                            <a href="" class="footer-nav-link">FAQ's</a>
                        </li>
                        <li class="">
                            <a href="" class="footer-nav-link">privacy
                                policy</a>
                        </li>
                        <li class="">
                            <a href="" class="footer-nav-link">terms &
                                condition</a>
                        </li>
                    </ul>
                </div>

                <div class="">
                    <h3 class="text-xl mb-3 uppercase">shop first with Zarfcart</h3>
                    <ul class="text-sm">
                        <li class="text-center mb-4">Available on both iOS & Android</li>
                        <li class="">
                            <a href="" class="footer-nav-link border mb-2 rounded-md">
                                <img src="@/assets/images/app-android.png" alt="Android" class="m-auto" />
                            </a>
                            <a href="" class="footer-nav-link border mb-2 rounded-md">
                                <img src="@/assets/images/app-ios.png" alt="app iso" class="m-auto" />
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- Footer bottom -->
        <div class="border-t pt-5">
            <div class="container">
                <div class="flex flex-col md:flex-row justify-between items-center gap-2">
                    <div class="">
                        <img src="@/assets/images/footer-payments.png" alt="" />
                    </div>
                    <div class=""></div>
                    <div class="capitalize text-sm">
                        &copy; 2024
                        <a href="" class="transition-300 hover:text-secondary">xavi mart</a>. all right reserve
                    </div>
                </div>
            </div>
        </div>
    </footer>
</template>