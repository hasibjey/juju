<x-app-layout>
    <x-slot name="title">Coupon</x-slot>

    <div class="h-screen-content overflow-auto">
        <!-- Breadcrumb -->
        <x-ui-breadcrumb :breadcrumbs="['Dashboard' => route('dashboard'), 'Coupon' => '']" />

        <!-- Content -->
        <div class="px-3">
            <div class="card">
                <div class="card-header">
                    <h2>Products</h2>
                    <div class="card-setting">
                        <x-ui-search />
                    </div>
                    <div>
                        <a href="{{ route('coupon.create') }}"
                            class="btn btn-success flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 7.757v8.486M7.757 12h8.486M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>

                            <span>Add Coupon</span>
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if ($items)
                        <div class="table-container overflow-x-auto">
                            <table>
                                <tr>
                                    <th class="w-[5%]">#</th>
                                    <th class="w-[25%] text-left">Customer</th>
                                    <th class="w-[20%] text-left">Code</th>
                                    <th class="w-[10%]">Condition</th>
                                    <th class="w-[10%]">Discount</th>
                                    <th class="w-[10%]">Start&End</th>
                                    <th class="w-[10%]">Status</th>
                                    <th class="w-[10%]">Action</th>
                                </tr>
                                @foreach ($items as $key => $item)
                                    <tr>
                                        <th>{{ ++$key }}</th>
                                        <td>{{ $item->customer->name ?? 'All' }}</td>
                                        <td>{{ $item->code }}</td>
                                        <td>{{ $item->min_order }}</td>
                                        <td class="text-center">{{ $item->type == 'free_shipping' && $item->value > 0 ?  'Delivery cost '.$item->value."Tk" : ($item->type == 'free_shipping' && $item->value == 0? 'Free Delivery' : ($item->type == 'percentage' ? $item->value.'%' : $item->value.'Tk')) }}</td>
                                        <td class="text-center text-sm">
                                            <p>{{ $item->start_date }}</p>
                                            <p>{{ $item->end_date }}</p>
                                        </td>
                                        <td class="text-center">
                                            <form action="{{ route('coupon.status') }}" method="post">
                                                @csrf
                                                <input type="text" class="hidden" name="id"
                                                    value="{{ encrypt($item->id) }}">
                                                <div class="flex justify-center">
                                                    <label class="custom-switch custom-switch-change-box">
                                                        <input type="checkbox" class="peer hidden"
                                                            value="{{ $item->statusr  }}"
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
                                                'update' => route('coupon.create', [
                                                    'uid' => encrypt($item->id),
                                                ]),
                                                'delete' => route('coupon.destry', [encrypt($item->id)]),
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
