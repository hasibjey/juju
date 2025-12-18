@props([
    'label' => '',
    'name' => '',
    'id' => null,
    'class' => '',
    'placeholder' => 'Select an option',
    'items' => [],
    'field' => ['value' => 'id', 'text' => 'title'],
    'selected' => null,
    'attributes' => null
])
<div class="form-group">
    @if($label)
        <label for="{{ $id ?? $name }}">{{ ucfirst($label) }}</label>
    @endif

    <div class="select-control">
        <div class="custom-form-select {{ $class }}">
            <select
                name="{{ $name }}"
                id="{{ $id ?? $name }}"
                {{ $attributes }}
            >
                <option disabled selected>{{ $placeholder }}</option>
    
                @foreach ($items as $item)
                    <option
                        value="{{ strtolower($item[$field['value']]) }}"
                        {{ (string) $item[$field['value']] === (string) $selected ? 'selected' : '' }}
                    >
                        {{ $item[$field['text']] }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <x-form-error :title="strtolower($name)" />
</div>
