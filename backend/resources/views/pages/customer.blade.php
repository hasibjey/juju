<x-app-layout>
    <x-slot name="title">Customers</x-slot>

    <div class="h-screen-content overflow-auto">
        <!-- Breadcrumb -->
        <x-ui-breadcrumb :breadcrumbs="['Dashboard' => route('dashboard'), 'Customers' => '']" />

        <!-- Content -->
        <div class="px-3">
            <div class="card">
                <div class="card-header">
                    <h2>Customers</h2>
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
                                    <th class="w-[45%] text-left">Name</th>
                                    <th class="w-[20%] text-left">Phone</th>
                                    <th class="w-[20%]">Orders</th>
                                    <th class="w-[10%]">Action</th>
                                </tr>
                                @foreach ($items as $key => $item)
                                    <tr>
                                        <th>{{ ++$key }}</th>
                                        <td>{{ $item->name }}</td>
                                        <td>{{ $item->phone }}</td>
                                        <td>00</td>
                                        <td>
                                            <x-table-buttonGroup :url="[
                                                'update' => route('admin.customer.create', [
                                                    'uid' => $item->id,
                                                ]),
                                                'delete' => route('admin.product.destroy', [$item->id]),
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
    </div>
</x-app-layout>
