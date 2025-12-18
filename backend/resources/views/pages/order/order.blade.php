<x-app-layout>
    <x-slot name="title">{{ $title }}</x-slot>

    <div class="h-screen-content overflow-auto">
        <!-- Breadcrumb -->
        <x-ui-breadcrumb :breadcrumbs="['Dashboard' => route('dashboard'), 'Order' => '']" />

        <!-- Content -->
        <div class="px-3">
            <div class="card">
                <div class="card-header">
                    <h2 class="capitalize">{{ $title }} order</h2>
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
                                    <th class="w-[10%]">Date</th>
                                    <th class="w-[10%] text-left">Invoice</th>
                                    <th class="w-[30%] text-left">Info</th>
                                    <th class="w-[15%] text-end">Grand Total</th>
                                    <th class="w-[10%]">Pay Status</th>
                                    <th class="w-[15%]">Status</th>
                                    <th class="w-[5%]"></th>
                                </tr>
                                @foreach ($items as $key => $item)
                                    <tr>
                                        <th>{{ ++$key }}</th>
                                        <th>{{ $item->created_at->format('d-M-Y') }}</th>
                                        <th class="text-start">{{ str_pad($item->invoice, 3, '0', STR_PAD_LEFT) }}</th>
                                        <th class="text-start">
                                            {{ $item->customer->name }}
                                            <span class="text-red-400 text-sm italic">({{ $item->customer->phone->number }})</span>
                                        </th>
                                        <th class="text-end">{{ $item->grand_total }}</th>
                                        <th class="text-center capitalize">{{ $item->payment_status }}</th>
                                        <th class="text-center capitalize">
                                            <form action="{{ route('admin.order.status') }}" method="post">
                                                @csrf
                                                <input type="text" name="id" value="{{ $item->id }}"
                                                    class="hidden">
                                                <x-form-select placeholder="Select status" name="status"
                                                    :items="[
                                                        ['title' => 'pending'],
                                                        ['title' => 'processing'],
                                                        ['title' => 'onDelivery'],
                                                        ['title' => 'success'],
                                                        ['title' => 'cancle'],
                                                    ]" :field="['value' => 'title', 'text' => 'title']" :selected="$item?->status"
                                                    onchange="this.form.submit()" />
                                            </form>
                                        </th>
                                        <td>
                                            <x-table-buttonGroup>
                                                <a href="{{ route('admin.order.invoice.view', [encrypt($item->invoice)]) }}"
                                                    target="_blank" class="btn btn-info">
                                                    <i class="far fa-eye"></i>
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
    </div>
</x-app-layout>
