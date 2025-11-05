<div class="relative">
    <label class="block mb-2 text-sm text-slate-600">{{ $label }}</label>
    
    <select
        {{ $attributes->merge([
            'class' => 'w-full bg-transparent placeholder:text-slate-400 text-slate-700 text-sm border border-slate-200 rounded pl-3 pr-8 py-2 transition duration-300 ease focus:outline-none focus:border-slate-400 hover:border-slate-400 shadow-sm focus:shadow-md appearance-none cursor-pointer',
            'name' => $name
        ]) }}
    >
        <option value="">{{ $label }}</option>
        @foreach ($options as $option)
            <option value="{{ $option->id }}">{{ $option->{$optionLabel} }}</option>
        @endforeach
    </select>
    
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.2" stroke="currentColor" class="h-5 w-5 ml-1 absolute top-9 right-2.5 text-slate-700 pointer-events-none">
        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15 12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9" />
    </svg>
</div>