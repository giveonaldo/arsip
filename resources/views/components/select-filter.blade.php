{{--
    File: resources/views/components/select-filter.blade.php

    Komponen dropdown filter yang dapat digunakan kembali untuk Livewire.

    Props:
    - wireModel: (string) Nama properti Livewire (cth: 'tahun_terbit_id').
    - id: (string) ID unik untuk elemen select dan label.
    - label: (string) Teks yang akan ditampilkan di label.
    - defaultOption: (string) Teks untuk opsi default (cth: "Semua Tahun Terbit").
    - options: (iterable) Koleksi data untuk di-loop sebagai <option>.
    - valueField: (string) Nama field dari koleksi untuk nilai <option> (default: 'id').
    - textField: (string) Nama field dari koleksi untuk teks <option> (default: 'name').
    - marginTop: (string) Kelas margin atas opsional (cth: 'mt-4').
--}}
@props([
    'wireModel',
    'id',
    'label',
    'defaultOption',
    'options',
    'valueField' => 'id',
    'textField' => 'name'
])

<div class="w-full max-w-sm min-w-[200px] mt-2">
  <label for="{{ $id }}" class="block mb-1 text-sm font-medium text-slate-800">
    {{ $label }}
  </label>
  <div class="relative">
    <select
      id="{{ $id }}"
      wire:model.live="{{ $wireModel }}"
      class="w-full cursor-pointer appearance-none rounded border border-slate-200 bg-transparent py-2 pl-3 pr-8 text-sm text-slate-700 shadow-sm transition duration-300 ease-in-out placeholder:text-slate-400 hover:border-slate-400 focus:border-slate-400 focus:shadow-md focus:outline-none"
    >
      <option value="">{{ $defaultOption }}</option>
      @foreach ($options as $option)
        <option value="{{ $option->{$valueField} }}">{{ $option->{$textField} }}</option>
      @endforeach
    </select>
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="pointer-events-none absolute right-2.5 top-2.5 h-5 w-5 text-slate-700">
      <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9" />
    </svg>
  </div>
</div>
