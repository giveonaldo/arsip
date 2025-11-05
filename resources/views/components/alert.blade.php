@props(['type' => 'success', 'message' => null])

@php
$colors = [
'success' => 'text-green-800 bg-green-50 border border-green-300',
'error' => 'text-red-800 bg-red-50 border border-red-300',
'warning' => 'text-yellow-800 bg-yellow-50 border border-yellow-300',
];

$titles = [
'success' => 'Berhasil!',
'error' => 'Terjadi Kesalahan!',
'warning' => 'Peringatan!',
];

$icons = [
'success' => '
<path
    d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 7.207-4 4a1 1 0 0 1-1.414 0l-2-2A1 1 0 1 1 7.707 8.793L9 10.086l3.293-3.293a1 1 0 0 1 1.414 1.414Z" />
',
'error' => '
<path
    d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm0 13a1 1 0 1 1 0 2 1 1 0 0 1 0-2Zm1-7v4a1 1 0 0 1-2 0V6a1 1 0 0 1 2 0Z" />
',
'warning' => '
<path
    d="M8.257 3.099c.765-1.36 2.721-1.36 3.486 0l6.518 11.591c.75 1.335-.213 2.987-1.743 2.987H3.482c-1.53 0-2.493-1.652-1.743-2.987L8.257 3.1zM11 15a1 1 0 1 0-2 0 1 1 0 0 0 2 0zm-1-2a1 1 0 0 0 1-1V9a1 1 0 1 0-2 0v3a1 1 0 0 0 1 1z" />
',
];

$timeout = [
'success' => 3000,
'error' => 5000,
'warning' => 5000,
];
@endphp

@if ($message)
<div x-data="{ show: true }" x-init="setTimeout(() => show = false, {{ $timeout[$type] ?? 3000 }})" x-show="show"
    x-transition
    class="flex z-50 items-center fixed top-24 right-6 w-fit p-4 mb-4 text-sm rounded-lg shadow-lg {{ $colors[$type] ?? 'bg-gray-100 text-gray-800' }}"
    role="alert">

    {{-- Icon --}}
    <svg class="shrink-0 inline w-5 h-5 me-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
        viewBox="0 0 20 20">
        {!! $icons[$type] ?? $icons['success'] !!}
    </svg>

    {{-- Content --}}
    <div class="flex-1">
        <span class="font-semibold">{{ $titles[$type] ?? 'Info' }}</span> {{ $message }}
    </div>

    {{-- Close Button --}}
    <button @click="show = false" type="button" class="ms-2 text-gray-500 hover:text-gray-700 focus:outline-none">
        ✕
    </button>
</div>
@endif