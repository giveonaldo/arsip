<div>
    <h1 {{ $attributes->merge(['class' => 'block text-xl font-semibold text-slate-800']) }}>
        {{ $slot }}
    </h1>
    @if(isset($description))
        <p class="text-slate-500 font-light">{{ $description }}</p>
    @endif
</div>