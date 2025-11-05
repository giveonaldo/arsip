<{{ 'h' . $level }} {{ $attributes->merge([
    'class' => 'mb-4 text-4xl font-extrabold leading-none tracking-tight text-[#2D582A] md:text-5xl lg:text-4xl'
]) }}>
    {{ $slot }}
</{{ 'h' . $level }}>

@if ($subtitle)
    <p class="mb-6 leading-normal font-light text-[#41703e] sm:px-4 xl:px-8">
        {{ $subtitle }}
    </p>
@endif
