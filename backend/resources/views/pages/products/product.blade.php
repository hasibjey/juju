<x-app-layout>
    <x-slot name="title">Products</x-slot>

    <div class="h-screen-content overflow-auto">
        <!-- Breadcrumb -->
        <x-ui-breadcrumb :breadcrumbs="['Dashboard' => route('dashboard'), 'Products' => '']" />

        <!-- Content -->
        <div class="px-3">
            <div class="card">
                <div class="card-header">
                    <h2>Products</h2>
                    <div class="card-setting">
                        <x-ui-search />
                    </div>
                    <div>
                        <a href="{{ route('product.create') }}" class="btn btn-success flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" aria-hidden="true"
                                xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 7.757v8.486M7.757 12h8.486M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>

                            <span>Add product</span>
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if ($items)
                        <div class="table-container overflow-x-auto">
                            <table>
                                <tr>
                                    <th class="w-[5%]">#</th>
                                    <th class="w-[10%]">Image</th>
                                    <th class="w-[25%] text-left">Title</th>
                                    <th class="w-[20%] text-left">Category&Brand</th>
                                    <th class="w-[10%]">Qty</th>
                                    <th class="w-[10%]">Rate</th>
                                    <th class="w-[10%]">Discount</th>
                                    <th class="w-[10%]">Action</th>
                                </tr>
                                @foreach ($items as $key => $item)
                                    <tr>
                                        <th>{{ ++$key }}</th>
                                        <td><img src="{{ asset($item->thumbnail) }}" alt="" class="table-image w-16 h-16 m-auto"></td>
                                        <td>{{ $item->title }}</td>
                                        <td>
                                            <p>
                                                <span class="font-semibold">Category:</span>
                                                <span>{{ $item->category->title }}</span>
                                            </p>
                                            @if (!empty($item->brand))
                                                <p>
                                                    <span class="font-semibold">Brand:</span>
                                                    <span>{{ $item->brand?->title }}</span>
                                                </p>
                                            @endif
                                        </td>
                                        <td class="text-center">{{ $item->stock ?? 0 }}</td>
                                        <td class="text-center">{{ $item->price ?? 0 }}</td>
                                        <td class="text-center">{{ $item->discount ?? 0 }}</td>
                                        <td>
                                            <x-table-buttonGroup :url="[
                                                'update' => route('product.create', [
                                                    'uid' => encrypt($item->id),
                                                ]),
                                                'delete' => route('product.destroy', [encrypt($item->id)]),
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
