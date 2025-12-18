<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Invoice</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        @media print {
            @page {
                size: A4 portrait;
                margin: 0.5cm;
            }

            /* Portrait single invoice per page */
            body {
                margin: 0;
            }

            .invoice-page {
                page-break-after: always;
            }

            .no-print {
                display: none;
            }
            footer {
                position: fixed;
                bottom: 5%;
                left:0;
                right: 0;
            }
        }
    </style>
</head>

<body class="bg-gray-100 p-4">

    <!-- Print Button -->
    <div class="no-print text-right mb-4">
        <a href="{{ route('admin.order.pending') }}" class="inline-block bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
            🏠 Home
        </a>
        <button onclick="window.print()" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
            🖨️ Print
        </button>
    </div>

    @php
        // Example products
        $products = $order->products->toArray();
        $items = 22;
        $everyPage = 21;
        $lastPage = 18;

        // Split products into multiple pages
        $pages = [];
        $index = 0;
        $total = count($products);

        while ($index < $total) {
            $remaining = $total - $index;
            $perPage = $remaining <= $lastPage ? $lastPage : $everyPage; // last page 16 items, others 20
            $pages[] = array_slice($products, $index, $perPage);
            $index += $perPage;
        }
    @endphp


    <!-- Invoice Pages -->
    <div class="flex flex-col gap-4 text">
        @foreach ($pages as $pageIndex => $pageProducts)
            @php $isLastPage = $pageIndex === count($pages) - 1; @endphp

            <div class="invoice-page bg-white p-6 rounded-md w-[21cm] m-auto">

                <!-- Header -->
                <header class="border-b-2 border-gray-500 pb-2 mb-2">
                    <section class="flex gap-2">
                        <img src="{{ asset('images/zarfcart_logo.png') }}" alt="Logo" class="w-[20%] object-cover">
                        <div class="flex flex-col justify-end text-end w-[80%]">
                            <p class="border-b border-gray-300 pb-1 text-2xl">Powering the Next-Gen Shopping Experience
                            </p>
                            <div class="text-sm mt-2">
                                <p>Email: zarfcart@gmail.com</p>
                                <p>Hotline: 01945907007</p>
                            </div>
                        </div>
                    </section>

                    <section class="grid grid-cols-2 gap-2 mt-3 text-sm">
                        <table class="text-gray-800">
                            <tr>
                                <th class="text-start w-[30%] pb-2">Name:</th>
                                <td>{{ $order->customer->name }}</td>
                            </tr>
                            <tr>
                                <th class="text-start w-[30%] pb-2">Phone:</th>
                                <td>{{ $order->customer->phone->number }}</td>
                            </tr>
                            <tr>
                                <th class="text-start w-[30%] pb-2">Email:</th>
                                <td>{{ $order->customer->user->email }}</td>
                            </tr>
                            <tr class="h-[80px]">
                                <th class="text-start w-[30%] pb-2 align-top">Address:</th>
                                <td class="align-top">
                                    {{ $order->customer->address }},
                                    {{ $order->customer->addresses->upazila->name }},
                                    {{ $order->customer->addresses->district->name }},
                                    {{ $order->customer->addresses->division->name }},
                                    {{ $order->customer->addresses->country }},
                                    {{ $order->customer->addresses->post_code }}
                                </td>
                            </tr>
                        </table>

                        <table>
                            <tr>
                                <th class="text-start w-[30%] pb-2">Invoice No:</th>
                                <td>#zc-{{ date('my') }}-{{ str_pad($order->invoice, 3, '0', STR_PAD_LEFT) }}</td>
                            </tr>
                            <tr>
                                <th class="text-start w-[30%] pb-2">Date:</th>
                                <td>{{ $order->created_at->format('d M Y') }}</td>
                            </tr>
                            <tr>
                                <th class="text-start w-[30%] pb-2">Sales persion:</th>
                                <td>Hasib</td>
                            </tr>
                            <tr class="capitalize align-top">
                                <th class="text-start w-[30%] pb-2">Payment Terms:</th>
                                <td>{{ $order->payment_type }}</td>
                            </tr>
                            <tr>
                                <th class="text-start w-[30%] pb-2 align-top">Courier:</th>
                                <td class="align-top">Sundarban Courier Service (Pvt.) Ltd. - Chuadanga </td>
                            </tr>
                        </table>
                    </section>
                </header>

                <!-- Table -->
                <main>
                    <h2 class="text-lg font-semibold mb-2">Product:</h2>
                    <table class="w-full border border-black text-sm">
                        <thead class="bg-gray-200">
                            <tr>
                                <th class="border border-black px-2 py-1 text-left">#</th>
                                <th class="border border-black px-2 py-1 text-left">Product</th>
                                <th class="border border-black px-2 py-1 text-right">Qty</th>
                                <th class="border border-black px-2 py-1 text-right">Price</th>
                                <th class="border border-black px-2 py-1 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                @foreach ($order->products as $key => $product)
                                    <td class="border border-black px-2 py-1">{{ $key + 1 + $pageIndex * $everyPage }}</td>
                                    <td class="border border-black px-2 py-1">{{ $product->product->title }}</td>
                                    <td class="border border-black px-2 py-1">{{ $product->qty }}</td>
                                    <td class="border border-black px-2 py-1 text-right">{{ $product->rate }}</td>
                                    <td class="border border-black px-2 py-1 text-right">{{ $product->price }}</td>
                                @endforeach
                            </tr>
                        </tbody>
                    </table>

                    <div class="grid grid-cols-2 gap-2">
                        <div></div>
                        @if ($isLastPage)
                            <div class="pt-2">
                                <div class="flex justify-between text-sm">
                                    <span>Subtotal</span>
                                    <span>{{ number_format($order->total, 2) }}</span>
                                </div>
                                <div class="flex justify-between text-sm border-t">
                                    <span>Tax (10%)</span>
                                    <span>{{ number_format($order->tax, 2) }}</span>
                                </div>
                                <div class="flex justify-between text-sm border-t">
                                    <span>Discount</span>
                                    <span>{{ number_format($order->discount, 2) }}</span>
                                </div>
                                <div class="flex justify-between text-base font-semibold border-t py-1">
                                    <span>Net Payable Amount</span>
                                    <span>{{ number_format($order->grand_total, 2) }}</span>
                                </div>
                                <div class="flex justify-between text-sm border-t">
                                    <span>Paid Amount</span>
                                    <span>00</span>
                                </div>
                                <div class="flex justify-between text-sm border-t">
                                    <span>Due Amount</span>
                                    <span>00</span>
                                </div>
                            </div>
                        @endif
                    </div>
                </main>

                <!-- Footer -->
                <footer class="border-t-2 mt-[22px] pt-1 text-center text-sm text-gray-500">
                    <div class="flex justify-between">
                        <p>Authority Signature</p>
                        <p>Customer Signature</p>
                    </div>
                    Thank you for your business! | Hasib Corp © 2025
                </footer>

            </div>
        @endforeach
    </div>

</body>

</html>
