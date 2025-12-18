<x-app-layout>
    <x-slot name="title">Shipping Cost</x-slot>

    <div class="h-screen-content overflow-auto">
        <!-- Breadcrumb -->
        <x-ui-breadcrumb :breadcrumbs="['Dashboard' => route('dashboard'), 'Shipping Cost' => '']" />

        <!-- Content -->
        <div class="px-3">
            <div class="flex flex-row gap-5">
                <!-- Data -->
                <div class="w-8/12">
                    <div class="card">
                        <div class="card-header">
                            <h2>Shipping Cost</h2>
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
                                            <th class="w-[60%] text-start">Division</th>
                                            <th class="w-[20%]">Cost</th>
                                            <th class="w-[10%]">Action</th>
                                        </tr>
                                        @foreach ($items as $key => $item)
                                            <tr>
                                                <th>{{ ++$key }}</th>
                                                <td>{{ $item->division->name }}</td>
                                                <td class="text-center">{{ $item->cost }}</td>
                                                <td>
                                                    <x-table-buttonGroup :url="[
                                                        'update' => route('shipping.cost.index', [
                                                            'uid' => encrypt($item->id),
                                                        ])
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
                            <h2>Shipping cost {{ $update ? 'Update' : 'Insert' }}</h2>
                        </div>
                        <div class="card-body">
                            <x-form-base
                                action="{{ $update ? route('shipping.cost.update') : route('shipping.cost.store') }}"
                                method="post" :update="$update ?? ''">
                                <x-form-select label="Division" id="division" placeholder="Select divison"
                                    name="division" :items="$divisions" :field="['value' => 'id', 'text' => 'name']" :selected="$update?->division_id" />
                                <x-form-input label="Cost" id="cost" name="cost"
                                    placeholder="Enter shipping cost" :value="$update->cost ?? old('cost')" />
                                <div class="mt-10">
                                    <x-form-buttonGroup url="shipping.cost.index" :update="$update ?? ''" />
                                </div>
                            </x-form-base>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
