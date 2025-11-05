@props([
    'label',
    'value'
])

@if($value)
<p class="text-slate-600 leading-normal font-light">{{ $label }}:
    <span class="font-semibold italic">{{ $value ?? ''}}</span>
</p>
@endif