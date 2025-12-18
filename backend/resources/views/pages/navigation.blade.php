<x-app-layout>
    <x-slot name="title">Navigations</x-slot>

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
                            <h2>Navigations</h2>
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
                                            <th class="w-[80%] text-start">Name</th>
                                            <th class="w-[10%]">Status</th>
                                            <th class="w-[10%]">Action</th>
                                        </tr>
                                        @foreach ($items as $key => $item)
                                            <tr>
                                                <th>{{ ++$key }}</th>
                                                <td>{{ $item->title }}</td>
                                                <td>
                                                    <form action="{{ route('navigation.status') }}" method="post">
                                                        @csrf
                                                        <input type="text" class="hidden" name="id" value="{{ encrypt($item->id) }}">
                                                        <div class="flex justify-center">
                                                            <label class="custom-switch custom-switch-change-box">
                                                                <input type="checkbox" class="peer hidden" value="{{ $item->status }}" 
                                                                {{ $item->status == 1? 'checked' : '' }} onchange="this.form.submit()">
                                                                <div class="custom-switch-box"></div>
                                                                <span class="custom-switch-btn"></span>
                                                            </label>
                                                        </div>
                                                    </form>
                                                </td>
                                                <td>
                                                    <x-table-buttonGroup :url="[
                                                        'update' => route('navigation.create', [
                                                            'uid' => encrypt($item->id),
                                                        ]),
                                                        'delete' => route('navigation.destroy', [encrypt($item->id)]),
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
                            <h2>Admin {{ $update ? 'Update' : 'Insert' }}</h2>
                        </div>
                        <div class="card-body">
                            <x-form-base
                                action="{{ $update ? route('navigation.update') : route('navigation.store') }}"
                                method="post" :update="$update ?? ''">
                                <x-form-input label="title" id="title" name="title"
                                    placeholder="Enter your navigation title" :value="$update->title ?? old('title')" />
                                <div class="mt-10">
                                    <x-form-buttonGroup url="navigation.create" :update="$update ?? ''" />
                                </div>
                            </x-form-base>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
