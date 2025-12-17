<template>
    <section class="login-section -right-full">
        <div class="bg-white w-full md:w-1/2 lg:w-1/4 h-screen overflow-auto">
            <div class="text-center py-5">
                <Icon name="material-symbols:close" class="close-login close-btn" />
            </div>

            <div class="px-8">
                <form action="">
                    <div class="mb-5">
                        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" name="email" id="email" autocomplete="email" required
                            placeholder="Enter your email" class="input-control" />
                    </div>
                    <div class="mb-2 relative">
                        <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                        <div class="relative">
                            <input type="password" name="password" id="password" autocomplete="current-password"
                                required placeholder="Enter your password" class="input-control" />

                            <Icon name="material-symbols:visibility"
                                class="toggle-password password-visibility opacity-100" />
                            <Icon name="material-symbols:visibility-off"
                                class="toggle-password password-visibility-off opacity-0" />

                        </div>
                    </div>
                    <div class="text-end mb-5">
                        <a href="" class="text-sm text-gray-500 hover:text-secondary">Forgot your
                            password?</a>
                    </div>
                    <div class="mb-5">
                        <button type="submit"
                            class="w-full py-2 bg-black text-white rounded-sm text-sm font-semibold uppercase italic group cursor-pointer">
                            <span
                                class="flex flex-row justify-center items-center gap-0 transition-all duration-300 group-hover:gap-2">
                                <span>Login</span>
                                <Icon name="material-symbols:arrow-right-alt"
                                    class="opacity-0 text-xl group-hover:opacity-100" />
                            </span>
                        </button>
                    </div>
                </form>
            </div>

            <div class="bg-primary text-center py-3 italic">
                Don't have an account?
                <NuxtLink to="register" class="socila-media-link close-login">Register now</NuxtLink>
            </div>

            <div class="flex flex-col gap-3 px-8 mt-10">
                <a href="" class="social-meida-login group">
                    <Icon name="fa7-brands:facebook-f" />
                    <span class="text-xs pr-0 transition-all duration-300 group-hover:pr-3">Login with Facebook</span>
                    <i class="fa-solid fa-right-long opacity-0 transition-300 group-hover:opacity-100"></i>
                </a>
                <a href=""
                    class="flex items-center justify-center gap-2 py-2 bg-red-600 text-white rounded-sm text-sm font-semibold uppercase italic group">
                    <Icon name="fa7-brands:google" />
                    <span class="text-xs pr-0 transition-all duration-300 group-hover:pr-3">Login with Google</span>
                    <i class="fa-solid fa-right-long opacity-0 transition-300 group-hover:opacity-100"></i>
                </a>
            </div>
        </div>
    </section>
</template>