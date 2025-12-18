<x-app-layout>
    <x-slot name="title">Social media link</x-slot>

    <div class="h-screen-content overflow-auto">
        <!-- Breadcrumb -->
        <x-ui-breadcrumb :breadcrumbs="['Dashboard' => route('dashboard'), 'Brands' => '']" />

        <!-- Content -->
        <div class="px-3">
            <div class="card">
                <div class="card-header">
                    <h2>Social media link</h2>
                </div>
                <div class="card-body">
                    <section class="grid lg:grid-cols-3 gap-4">
                        <!-- Social media item -->
                        @if ($social->count() > 0)
                            @foreach ($social as $soc)
                                <div class="card">
                                    <div class="card-header">
                                        <div class="flex items-center gap-2">
                                            <span class="w-7 h-7 rounded-full border flex justify-center items-center">{!! $soc->icon !!}</span>
                                            <p class="font-bold italic">{{ $soc->title }}</p>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <x-form-base action="{{ route('social.store') }}" method="post">
                                            <input type="text" value="{{ $soc->id }}" name="id" class="hidden">
                                            <x-form-input placeholder="Enter facebook link" name="link"
                                                value="{{ $soc->link ?? old('link') }}" />

                                    </div>
                                    <div class="card-footer">
                                        <div class="flex justify-between items-center">
                                            <label class="custom-switch custom-switch-change-box">
                                                <input type="checkbox" class="peer hidden" value="1" name="status"
                                                    {{ $soc->status == 1 ? 'checked' : '' }}>
                                                <div class="custom-switch-box"></div>
                                                <span class="custom-switch-btn"></span>
                                                <span class="custom-switch-text">Deactive</span>
                                            </label>

                                            <button class="btn btn-success">Save</button>
                                            </x-form-base>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </section>
                </div>
            </div>
        </div>
    </div>
</x-admin.layouts.app>
