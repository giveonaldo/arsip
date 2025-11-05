@props([
    'name',
    'label',
    'type' => 'text',
    'value' => null,
    'required' => false,
    'containerClass' => '',
    'placeholder' => ''
])

<div class="{{ $containerClass }}">
    <label for="{{ $name }}" class="block text-sm font-medium text-gray-700 mb-2">
        {{ $label }}
        @if ($required)
            <span class="text-red-500">*</span>
        @endif
    </label>

    @if ($type === 'textarea')
        <textarea
            id="{{ $name }}"
            name="{{ $name }}"
            placeholder="{{ $placeholder }}"
            {{ $attributes->merge(['class' => 'w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500 resize-none', 'rows' => '3']) }}
            @if ($required) required @endif
        >{{ old($name, $value) }}</textarea>
    @else
        <input
            type="{{ $type }}"
            id="{{ $name }}"
            name="{{ $name }}"
            placeholder="{{ $placeholder }}"
            value="{{ old($name, $value) }}"
            {{ $attributes->merge(['class' => 'w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500']) }}
            @if ($required) required @endif
        >
    @endif

    @error($name)
        <span class="text-sm text-red-600 mt-1">{{ $message }}</span>
    @enderror
</div>
