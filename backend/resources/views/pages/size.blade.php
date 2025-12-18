<x-app-layout>
    <x-slot name="title">Sizes</x-slot>

    <div class="h-screen-content overflow-auto">
        <!-- Breadcrumb -->
        <x-ui-breadcrumb :breadcrumbs="['Dashboard' => route('dashboard'), 'Sizes' => '']" />

        <!-- Content -->
        <div class="px-3">
            <div class="flex flex-row gap-5">
                <!-- Data -->
                <div class="w-8/12">
                    <div class="card">
                        <div class="card-header">
                            <h2>Sizes</h2>
                            <div class="card-setting">
                                <x-ui-search />
                            </div>
                        </div>
                        <div class="card-body">
                            @if ($items)
                                <div class="table-container overflow-x-auto">
                                    <table>
                                        <tr>
                                            <th class="w-[10%]">#</th>
                                            <th class="w-[80%]">Size</th>
                                            <th class="w-[10%]">Action</th>
                                        </tr>
                                        @foreach ($items as $key => $item)
                                            <tr>
                                                <th>{{ ++$key }}</th>
                                                <td>{{ $item->title }}</td>
                                                <td>
                                                    <x-table-buttonGroup :url="[
                                                        'update' => route('size.create', [
                                                            'uid' => encrypt($item->id),
                                                        ]),
                                                        'delete' => route('size.destroy', [encrypt($item->id)]),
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
                            <h2>Size {{ $update ? 'Update' : 'Insert' }}</h2>
                        </div>
                        <div class="card-body">
                            <x-form-base
                                action="{{ $update ? route('size.update') : route('size.store') }}"
                                method="post" :update="$update ?? ''" hasFiles="true">
                                <x-form-input label="size" id="size" name="size"
                                    placeholder="Enter size" :value="$update->title ?? old('size')" />
                                <div class="mt-10">
                                    <x-form-buttonGroup url="size.create" :update="$update ?? ''" />
                                </div>
                            </x-form-base>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
