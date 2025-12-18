<x-app-layout>
    <x-slot name="title">Coupon information</x-slot>

    <div class="h-screen-content overflow-auto">
        <!-- Breadcrumb -->
        <x-ui-breadcrumb :breadcrumbs="[
            'Dashboard' => route('dashboard'),
            'Coupon' => route('coupon.index'),
            'Coupon form' => '',
        ]" />

        <!-- Content -->
        <div class="px-3">
            <div class="card">
                <div class="card-header">
                    <h2>Coupon {{ $update ? 'Update' : 'Insert' }}</h2>
                </div>
                <div class="card-body">
                    <x-form-base
                        action="{{ $update ? route('coupon.update') : route('coupon.store') }}"
                        method="post" :update="$update ?? ''" hasFiles="true">

                        <div class="form-group">
                            <div class="multiselector customers relative" data-target='@json($customers)'>
                            </div>
                            @error('customer')
                                <x-form-error title="customer"/>
                            @enderror
                        </div>

                        <x-form-input label="Coupon Code" id="code" name="code"
                            placeholder="Enter coupon code" :value="$update->code ?? old('code')" />

                        <x-form-select label="Discount type" id="type" placeholder="Select discount type"
                            name="discount_type" :items="$discountType" :field="['value' => 'id', 'text' => 'title']" :selected="$update?->type" />

                        <x-form-input label="Discount amount" id="amount" name="discount_amount"
                            placeholder="Enter discount amount" :value="$update->value ?? old('amount')" />

                        <x-form-input label="Minimum order amount" id="min_order" name="min_order"
                            placeholder="Enter minimum order amount" :value="$update->min_order ?? old('min_order')" />

                        <x-form-input label="Start date" id="state_date" name="start_date" type="date"
                            placeholder="Enter coupon start date" :value="$update->start_date ?? old('start_date')" />

                        <x-form-input label="End date" id="end_date" name="end_date" type="date"
                            placeholder="Enter coupon end date" :value="$update->end_date ?? old('end_date')" />

                        <div class="mt-5 text-center col-span-2 flex justify-center">
                            <div class="w-1/2">
                                <x-form-buttonGroup url="product.create" :update="$update ?? ''" />
                            </div>
                        </div>
                    </x-form-base>
                </div>
            </div>
        </div>
    </div>

    <x-slot name="js">
        <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
        <script src="https://kit.fontawesome.com/2f7a0c449d.js" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
        <script>
            document.addEventListener("DOMContentLoaded", () => {
                new xMultiSelector({
                    containerSelector: ".customers",
                    title: "Select Customers",
                    placeholder: "Choose Customers",
                    name: "customer",
                    itemLimit: 1,
                    itemField: ['id', 'name'],
                    update: @json($update ? [(int)$update->stakeholder] : [])
                });
            });
        </script>
    </x-slot>
</x-app-layout>
