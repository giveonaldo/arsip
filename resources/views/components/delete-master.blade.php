@props(['action', 'confirm' => 'Hapus data ini?'])

<button 
    wire:click="{{ $action }}"
    onclick="return confirm('{{ $confirm }}')"
    {{ $attributes->merge(['class' => 'cursor-pointer text-red-600 hover:underline']) }}
>
    Delete
</button>
