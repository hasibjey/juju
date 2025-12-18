<x-app-layout>
    <x-slot name="title">Products</x-slot>

    <x-slot name="css">
        <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
    </x-slot>

    <div class="h-screen-content overflow-auto">
        <!-- Breadcrumb -->
        <x-ui-breadcrumb :breadcrumbs="[
            'Dashboard' => route('dashboard'),
            'Products' => route('product.index'),
            'Entry form' => '',
        ]" />

        <!-- Content -->
        <div class="px-3">
            <div class="card">
                <div class="card-header">
                    <h2>Product {{ $update ? 'Update' : 'Insert' }}</h2>
                </div>
                <div class="card-body">
                    <x-form-base
                        action="{{ $update ? route('product.update') : route('product.store') }}"
                        method="post" :update="$update ?? ''" hasFiles="true">
                        <div class="grid grid-cols-2 gap-2">
                            <!-- Product information -->
                            <div class="card">
                                <div class="card-header">
                                    <h2>Product Information</h2>
                                </div>
                                <div class="card-body">
                                    <x-form-input label="title" id="title" name="title"
                                        placeholder="Enter product title" :value="$update->title ?? old('title')" />

                                    <x-form-input label="Sku" id="sku" name="sku"
                                        placeholder="Enter product SKU" :value="$update->sku ?? old('sku')" />

                                    <x-form-select label="Category" id="category" name="category"
                                        :items="$categories" :field="['value' => 'id', 'text' => 'title']" :selected="$update?->category_id" />

                                    <x-form-select label="Brand" id="brand" name="brand" :items="$brands"
                                        :field="['value' => 'id', 'text' => 'title']" :selected="$update?->brand_id" />

                                    <x-form-input label="price" id="price" name="price"
                                        placeholder="Enter product price" :value="$update->price ?? old('price')" />

                                    <x-form-input label="descount" id="discount" name="discount"
                                        placeholder="Enter product discount" :value="$update->discount ?? old('discount')" />

                                    <x-form-input label="Stock" id="stock" name="stock"
                                        placeholder="Enter product stock" :value="$update->stock ?? old('stock')" />

                                    <x-form-input label="stock alert" id="stock_alert" name="stock_alert"
                                        placeholder="Enter product stock alert" :value="$update->stock_alert ?? old('stock_alert')" />
                                </div>
                            </div>
                            <!-- Product image, color & size -->
                            <div class="card">
                                <div class="card-header">
                                    <h2>Product Images</h2>
                                </div>
                                <div class="card-body">
                                    <div class="form-group">
                                        <div class="thumbnail"></div>
                                        <x-form-error title="thumbnail" />
                                    </div>
                                    <div class="form-group">
                                        <div class="image"></div>
                                        <x-form-error title="image" />
                                    </div>

                                    <div class="form-group">
                                        <div class="multiselector color relative"
                                            data-target='@json($colors)'>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <div class="multiselector size relative"
                                            data-target='@json($sizes)'>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Product details -->
                            <div class="card col-span-2">
                                <div class="card-header">
                                    <h2>Product Description</h2>
                                </div>
                                <div class="card-body">
                                    <div class="form-group">
                                        <label for="">Description</label>
                                        <textarea id="description" name="description">{{ $update->description ?? old('description') }}</textarea>
                                        <x-form-error title="description" />
                                    </div>
                                    <div class="form-group">
                                        <label for="">Note</label>
                                        <textarea id="note" name="note">{{ $update->note ?? old('note') }}</textarea>
                                        <x-form-error title="note" />
                                    </div>
                                </div>
                            </div>
                            <!-- Product SEO -->
                            <div class="card col-span-2">
                                <div class="card-header">
                                    <h2>Product SEO</h2>
                                </div>
                                <div class="card-body">
                                    <div class="form-group">
                                        <label for="">Seo Tag</label>
                                        <textarea class="form-control" name="tag" rows="1">{{ $update->seo->tag ?? old('tag') }}</textarea>
                                        <x-form-error title="tag" />
                                    </div>
                                    <div class="form-group">
                                        <label for="">Seo description</label>
                                        <textarea class="form-control" name="seo_description" rows="2">{{ $update->seo->description ?? old('seo_description') }}</textarea>
                                        <x-form-error title="seo_description" />
                                    </div>
                                </div>
                            </div>

                            <!-- Submit button -->
                            <div class="mt-5 text-center col-span-2 flex justify-center">
                                <div class="w-1/2">
                                    <x-form-buttonGroup url="product.create" :update="$update ?? ''" />
                                </div>
                            </div>
                        </div>
                    </x-form-base>
                </div>
            </div>
        </div>
    </div>

    <x-slot name="js">
        <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
        <script src="https://kit.fontawesome.com/2f7a0c449d.js" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
        <script>
            document.addEventListener("DOMContentLoaded", () => {
                new xMultiImageUpload({
                    name: "thumbnail",
                    multiple: false,
                    containerSelector: ".thumbnail",
                    title: "Thumbnail",
                    subTitle: "(You can upload 1 image)",
                    fileLimit: 1,
                    columns: 3,
                    height: 200,
                    preload: @json($update ? $update : []),
                    dbField: 'thumbnail',
                    deleteUrl: '/product/thumbnail/destroy/'
                });
                new xMultiImageUpload({
                    name: "images[]",
                    multiple: true,
                    containerSelector: ".image",
                    title: "Images",
                    subTitle: "(You can upload 5 image)",
                    fileLimit: 5,
                    columns: 3,
                    height: 200,
                    preload: @json($update ? $update->gallery : []),
                    dbField: 'image',
                    deleteUrl: '/product/gallery/destroy/'
                });

                new xMultiSelector({
                    containerSelector: ".color",
                    title: "Select number",
                    placeholder: "Choose colors",
                    name: "colors[]",
                    itemField: ['id', 'name'],
                    update: @json($update?->colors->pluck('color_id'))
                });

                new xMultiSelector({
                    containerSelector: ".size",
                    title: "Select Size",
                    placeholder: "Choose size",
                    name: "sizes[]",
                    itemField: ['id', 'title'],
                    update: @json($update?->sizes->pluck('size_id'))
                });

                $('#description').summernote({
                    height: 300
                });
                $('#note').summernote({
                    height: 200
                });
            });
        </script>
    </x-slot>
</x-app-layout>
