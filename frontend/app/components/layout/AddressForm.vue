<script setup></script>

<template>
    <div class="fixed top-0 left-0 right-0 w-full h-screen overflow-auto bg-black/50 z-50 flex justify-center items-center transition-all duration-300 scale-0"
        id="addressForm">
        <div class="w-1/2 bg-white py-3 px-8 rounded-md shadow-2xl">
            <div class="text-center py-5">
                <Icon name="material-symbols:close" class="close-address close-btn" />
            </div>
            <p class="mb-5 font-bold text-lg">Add your new delivery address:</p>
            <form action="" method="post">
                <div class="mb-4">
                    <label>Name</label>
                    <input type="text"
                        class="w-full border h-10 rounded-md px-3 outline-none transition-300 focus:border-secondary"
                        placeholder="Enter full name">
                </div>
                <div class="mb-4">
                    <label>Phone</label>
                    <input type="text"
                        class="w-full border h-10 rounded-md px-3 outline-none transition-300 focus:border-secondary"
                        placeholder="Enter phone number">
                </div>
                <div class="mb-2">
                    <label>Address</label>
                    <textarea rows="3"
                        class="w-full border rounded-md px-3 py-1 outline-none transition-300 focus:border-secondary"
                        placeholder="House#00, Road#00, Flat#00"></textarea>
                </div>
                <div class="mb-4">
                    <label>Country</label>
                    <div class="custom-select">
                        <select name="">
                            <option value="">Bangladesh</option>
                            <option value="">Bangladesh</option>
                            <option value="">Bangladesh</option>
                            <option value="">Bangladesh</option>
                        </select>
                    </div>
                </div>
                <div class="mb-4 grid lg:grid-cols-2 gap-3">
                    <div class="">
                        <label>District</label>
                        <div class="custom-select">
                            <select name="">
                                <option value="">Dhaka</option>
                                <option value="">Chitagong</option>
                                <option value="">Bangladesh</option>
                                <option value="">Bangladesh</option>
                            </select>
                        </div>
                    </div>
                    <div class="">
                        <label>Division</label>
                        <div class="custom-select">
                            <select name="">
                                <option value="">Bangladesh</option>
                                <option value="">Bangladesh</option>
                                <option value="">Bangladesh</option>
                                <option value="">Bangladesh</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="mb-4 grid lg:grid-cols-2 gap-3">
                    <div class="">
                        <label>Upozila</label>
                        <div class="custom-select">
                            <select name="">
                                <option value="">Bangladesh</option>
                                <option value="">Bangladesh</option>
                                <option value="">Bangladesh</option>
                                <option value="">Bangladesh</option>
                            </select>
                        </div>
                    </div>
                    <div class="">
                        <label>Post code</label>
                        <input type="text"
                            class="w-full border h-10 rounded-md px-3 outline-none transition-300 focus:border-secondary">
                    </div>
                </div>
                <div class="mt-10 text-center">
                    <button
                        class="bg-gray-300 px-10 py-1 rounded-sm transition-300 hover:bg-secondary hover:text-white">Save</button>
                </div>
            </form>
        </div>
    </div>
</template>