<x-app-layout>
    <x-slot name="title">Categories</x-slot>

    <div class="h-screen-content overflow-auto">
        <!-- Breadcrumb -->
        <x-ui-breadcrumb :breadcrumbs="['Dashboard' => route('dashboard'), 'Admin' => '']" />

        <!-- Content -->
        <div class="px-3">
            <div class="flex flex-row gap-5">
                <!-- Data -->
                <div class="w-8/12">
                    <div class="card">
                        <div class="card-header">
                            <h2>Categories</h2>
                            <div class="card-setting">
                                <x-ui-search />
                            </div>
                        </div>
                        <div class="card-body">
                            @if ($items)
                                <div class="table-container overflow-x-auto">
                                    <table>
                                        <tr>
                                            <th class="w-[5%]">#</th>
                                            <th class="w-[10%]">Image</th>
                                            <th class="w-[35%]">Title</th>
                                            <th class="w-[30%]">Navigat</th>
                                            <th class="w-[10%]">Status</th>
                                            <th class="w-[10%]">Action</th>
                                        </tr>
                                        @foreach ($items as $key => $item)
                                            <tr>
                                                <th>{{ ++$key }}</th>
                                                <td>
                                                    <img src="{{ asset($item->image) }}" alt=""
                                                        class="table-image m-auto">
                                                </td>
                                                <td>{{ $item->title }}</td>
                                                <td>{{ $item->Navigation->title }}</td>
                                                <td>
                                                    <form action="{{ route('category.status') }}"
                                                        method="post">
                                                        @csrf
                                                        <input type="text" class="hidden" name="id"
                                                            value="{{ encrypt($item->id) }}">
                                                        <div class="flex justify-center">
                                                            <label class="custom-switch custom-switch-change-box">
                                                                <input type="checkbox" class="peer hidden"
                                                                    value="{{ $item->status }}"
                                                                    {{ $item->status == 1 ? 'checked' : '' }}
                                                                    onchange="this.form.submit()">
                                                                <div class="custom-switch-box"></div>
                                                                <span class="custom-switch-btn"></span>
                                                            </label>
                                                        </div>
                                                    </form>
                                                </td>
                                                <td>
                                                    <x-table-buttonGroup :url="[
                                                        'update' => route('category.create', [
                                                            'uid' => encrypt($item->id),
                                                        ]),
                                                        'delete' => route('category.destroy', [encrypt($item->id)]),
                                                    ]" />
                                                </td>
                                            </tr>
                                        @endforeach
                                    </table>
                                </div>
                            @else
                                <x-notFound />
                            @endif
                        </div>
                    </div>
                </div>
                <!-- Form -->
                <div class="w-4/12">
                    <div class="card">
                        <div class="card-header">
                            <h2>Category {{ $update ? 'Update' : 'Insert' }}</h2>
                        </div>
                        <div class="card-body">
                            <x-form-base
                                action="{{ $update ? route('category.update') : route('category.store') }}"
                                method="post" :update="$update ?? ''" hasFiles="true">
                                <x-form-select label="navigation" id="navigation" placeholder="Select category"
                                    name="navigation" :items="$navigations" :field="['value' => 'id', 'text' => 'title']" :selected="$update?->navigation_id" />
                                <x-form-input label="title" id="title" name="title"
                                    placeholder="Enter your navigation title" :value="$update->title ?? old('title')" />
                                <div class="form-group">
                                    <div class="image" data-image="{{ $update->Category->image ?? '' }}"></div>
                                    <x-form-error title="image" />
                                </div>
                                <div class="mt-10">
                                    <x-form-buttonGroup url="category.create" :update="$update ?? ''" />
                                </div>
                            </x-form-base>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <x-slot name="js">
        <script>
            document.addEventListener("DOMContentLoaded", () => {
                new xMultiImageUpload({
                    name: "image",
                    multiple: false,
                    containerSelector: ".image",
                    title: "Image",
                    subTitle: "(You can upload 1 image)",
                    fileLimit: 1,
                    columns: 2,
                    height: 150,
                    preload: @json($update ? $update : []),
                    dbField: 'image',
                    deleteUrl: '/category/image/destroy/'
                });
            });
        </script>
    </x-slot>
</x-app-layout>
