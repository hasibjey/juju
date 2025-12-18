<x-app-layout>
    <x-slot name="title">Admins information</x-slot>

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
                            <h2>Admins information</h2>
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
                                            <th class="w-[40%]">Name</th>
                                            <th class="w-[40%]">Email</th>
                                            <th class="w-[15%]">Action</th>
                                        </tr>
                                        @foreach ($items as $key => $item)
                                            <tr>
                                                <th>{{ ++$key }}</th>
                                                <td>{{ $item->name }}</td>
                                                <td>{{ $item->email }}</td>
                                                <td>
                                                    <x-table-buttonGroup :url="['delete' => route('admins.destroy', [encrypt($item->id)])]">
                                                        <a href="{{ route('admins.password.reset', ['id' => encrypt($item->id)]) }}" class="btn btn-info" title="Reset password">
                                                           <i class="fas fa-sync-alt"></i>
                                                        </a>
                                                    </x-table-buttonGroup>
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
                                action="{{ $update ? route('admins.update') : route('admins.store') }}"
                                method="post" :updateData="$update ?? ''">
                                <x-form-input label="name" id="name" name="name"
                                    placeholder="Enter your name" :value="$update->name ?? old('name')" />
                                <x-form-input label="email" id="email" name="email"
                                    placeholder="Enter your email address" :value="$update->user->email ?? old('email')" />
                                <div class="form-group">
                                    <label>Roles</label>
                                    <div class="grid grid-cols-2 gap-2">
                                        @if ($roles->isNotEmpty())
                                            @foreach ($roles as $role)
                                                <label class="custom-radio">
                                                    <input type="radio" id="role_{{ $role->id }}" name="role"
                                                        value="{{ $role->name }}"
                                                        {{ empty($update) ? null : (in_array($role->name, $updateRoles) ? 'checked' : null) }}>
                                                    <label for="role_{{ $role->id }}" class="capitalize">{{ $role->name }}</label>
                                                </label>
                                            @endforeach
                                        @endif
                                    </div>
                                </div>
                                <div class="mt-10">
                                    <x-form-buttonGroup url="admins.create" :update="$update ?? ''" />
                                </div>
                            </x-form-base>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
