<form action="{{ $action }}" method="POST" onsubmit="return confirm('Yakin hapus data ini?')">
    @csrf
    @method('DELETE')

    <button type="submit" {{ $attributes->merge([
        'class' => 'rounded-md bg-red-600 py-2 px-4 border border-transparent text-center text-sm text-white
        transition-all shadow-md hover:shadow-lg focus:bg-red-700 focus:shadow-none active:bg-red-700 hover:bg-red-700
        active:shadow-none disabled:pointer-events-none disabled:opacity-50 disabled:shadow-none ml-2'
        ]) }}
        >
        {{ $slot ?? 'Delete' }}
    </button>
</form>