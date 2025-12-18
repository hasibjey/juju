<x-app-layout>
    <x-slot name="title">Colors</x-slot>

    <div class="h-screen-content overflow-auto">
        <!-- Breadcrumb -->
        <x-ui-breadcrumb :breadcrumbs="['Dashboard' => route('dashboard'), 'Colors' => '']" />

        <!-- Content -->
        <div class="px-3">
            <div class="flex flex-row gap-5">
                <!-- Data -->
                <div class="w-8/12">
                    <div class="card">
                        <div class="card-header">
                            <h2>Colors</h2>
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
                                            <th class="w-[10%]">Code</th>
                                            <th class="w-[70%]">Name</th>
                                            <th class="w-[10%]">Action</th>
                                        </tr>
                                        @foreach ($items as $key => $item)
                                            <tr>
                                                <th>{{ ++$key }}</th>
                                                <td>
                                                    <p class="w-6 h-6 m-auto rounded-full" style="background: {{ $item->code }}"></p>
                                                </td>
                                                <td>{{ $item->name }}</td>
                                                <td>
                                                    <x-table-buttonGroup :url="[
                                                        'update' => route('color.create', [
                                                            'uid' => encrypt($item->id),
                                                        ]),
                                                        'delete' => route('color.destroy', [encrypt($item->id)]),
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
                                action="{{ $update ? route('color.update') : route('color.store') }}"
                                method="post" :update="$update ?? ''" hasFiles="true">
                                <x-form-input label="name" id="name" name="name"
                                    placeholder="Enter color name" :value="$update->name ?? old('name')" />
                                <x-form-input label="color" id="code" name="code" type="color" class="h-10"
                                    placeholder="Enter color code" :value="$update->code ?? old('code')" />
                                <div class="mt-10">
                                    <x-form-buttonGroup url="color.create" :update="$update ?? ''" />
                                </div>
                            </x-form-base>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
