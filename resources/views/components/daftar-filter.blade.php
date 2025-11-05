@props([
    'wireModel',
    'id',
    'label',
    'defaultOption',
    'options',
    'valueField' => 'id',
    'textField' => 'name',
])

<div class="w-full max-w-sm min-w-[200px]">
    <!-- Label -->
    <label for="{{ $id }}" class="block mb-1 text-sm font-medium text-slate-800">
        {{ $label }}
    </label>

    <!-- Select Dropdown -->
    <div class="relative">
        <select
            id="{{ $id }}"
            wire:model.live="{{ $wireModel }}"
            {{ $attributes->merge(['class' => 'w-full cursor-pointer appearance-none rounded border border-slate-200 bg-transparent py-2 pl-3 pr-8 text-sm text-slate-700 shadow-sm transition duration-300 ease-in-out placeholder:text-slate-400 hover:border-slate-400 focus:border-slate-400 focus:shadow-md focus:outline-none']) }}
        >
            <option value="">{{ $defaultOption }}</option>
            @foreach ($options as $option)
                <option value="{{ $option->{$valueField} }}">{{ $option->{$textField} }}</option>
            @endforeach
        </select>

        <!-- Ikon Panah -->
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="pointer-events-none absolute right-2.5 top-2.5 h-5 w-5 text-slate-700">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9" />
        </svg>
    </div>

    <!-- Slot Opsional untuk Teks Bantuan -->
    @if(isset($helpText))
        <div {{ $helpText->attributes->merge(['class' => 'mt-2 flex items-center text-xs text-[#2d582aba]']) }}>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="mr-2 h-5 w-5">
                <path fill-rule="evenodd" d="M2.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75S2.25 17.385 2.25 12zm8.706-1.442c1.146-.573 2.437.463 2.126 1.706l-.709 2.836.042-.02a.75.75 0 01.67 1.34l-.04.022c-1.147.573-2.438-.463-2.127-1.706l.71-2.836-.042.02a.75.75 0 11-.671-1.34l.041-.022zM12 9a.75.75 0 100-1.5.75.75 0 000 1.5z" clip-rule="evenodd"></path>
            </svg>
            {{ $helpText }}
        </div>
    @endif
</div>