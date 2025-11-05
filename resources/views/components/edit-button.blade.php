<a href="{{ $href }}"
   {{ $attributes->merge([
        'class' => 'rounded-md bg-amber-600 py-2 px-4 border border-transparent text-center text-sm text-white transition-all shadow-md hover:shadow-lg focus:bg-amber-700 focus:shadow-none active:bg-amber-700 hover:bg-amber-700 active:shadow-none disabled:pointer-events-none disabled:opacity-50 disabled:shadow-none ml-2'
   ]) }}>
   {{ $slot ?? 'Edit' }}
</a>
