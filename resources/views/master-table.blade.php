<x-layouts.app :title="'Master Table'">
    {{-- Notifikasi --}}
    <x-session-alerts />

    {{-- Heading --}}
    <div class="flex flex-col items-center max-w-4xl mx-auto mt-10">
        <x-heading subtitle="Master Table untuk mengatur beberapa table pada sistem arsip FT UMY.">
            Master Table
        </x-heading>
    </div>

    {{-- Table Fakultas --}}
    <livewire:fakultas-index />

    {{-- Sifat Arsip --}}
    <livewire:sifat-arsip />

    {{-- Semester --}}
    <livewire:semester />

    {{-- Tahun Ajaran --}}
    <livewire:tahun-ajaran />

    {{-- Tahun Terbit --}}
    <livewire:tahun-terbit />

    <hr class="max-w-4xl mx-auto my-8 text-gray-400" />

    {{-- Table Program Studi --}}
    <livewire:program-studi-table />

    {{-- Dokumentasi Staff --}}
    <livewire:table-doc-staff />

    {{-- Table Admin --}}
    <livewire:table-user />

    {{-- Jenis Dokumen --}}
    <livewire:table-jenis-doc />

    {{-- Akreditasi --}}
    <livewire:akre-standar />

    {{-- Sub Akreditasi --}}
    <livewire:sub-akreditasi />

    {{-- Footer --}}
    <x-footer />

</x-layouts.app>