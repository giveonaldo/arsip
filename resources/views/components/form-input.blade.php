<div>
    <label class="block mb-2 text-sm text-slate-600">{{ $label }}</label>
    <input {{ $attributes->merge([
    'class' => 'w-full bg-transparent placeholder:text-slate-400 text-slate-700 text-sm border border-slate-200
    rounded-md px-3 py-2 transition duration-300 ease focus:outline-none focus:border-slate-400 hover:border-slate-300
    shadow-sm focus:shadow',
    ]) }}
    name="{{ $name }}"
    placeholder="{{ $placeholder }}"
    />
    @error($name)
    <p class="text-red-600 text-sm ml-2 mt-1">{{ $message }}</p>
    @enderror
</div>