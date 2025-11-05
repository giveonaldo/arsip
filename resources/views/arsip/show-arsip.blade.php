<x-layouts.app :title="'Detail Arsip'">
    {{-- Notifikasi --}}
    <x-session-alerts />
    
    @php
    $ext = strtolower(pathinfo($arsip->file, PATHINFO_EXTENSION));
    @endphp
    @if (session()->has('error'))
    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show"
        class="fixed top-24 right-4 px-4 py-2 bg-red-600 text-white rounded shadow z-50" x-transition>
        {{ session('error') }}
    </div>
    @endif
    <div class="flex flex-col pt-10 max-w-3xl h-full mx-auto my-10">
        <section class="w-full flex flex-col">
            <div class="flex items-center justify-between mb-4 border-b pb-3 border-gray-300">
                <h2 class="font-bold text-xl">Detail Arsip</h2>
                <p>{{ $arsip->created_at->format('d/m/Y') }}</p>
            </div>

            <div class="flex flex-col px-4 w-full mb-4 border-b pb-4 border-gray-300">
                <p><span class="font-semibold">Nama : </span>{{ $arsip->nama }}</p>
                <p><span class="font-semibold">Department : </span>{{ $arsip->department->dep_name ?? '-' }}</p>
                <p><span class="font-semibold">Kategori : </span>{{ $arsip->kategori->name }}</p>
                @isset($arsip->subKategori->name)
                <p><span class="font-semibold">Sub Kategori : </span>{{ $arsip->subKategori->name }}</p>
                @endisset
                @isset($arsip->akreStandar)
                <p><span class="font-semibold">Standar Akreditasi : </span>{{ $arsip->akreStandar->standar }} {{
                    $arsip->akreStandar->deskripsi }}</p>
                @endisset
                @isset($arsip->subStandar)
                <p><span class="font-semibold">Standar Sub Akreditasi : </span>{{ $arsip->subStandar->sub_standar }}</p>
                @endisset
                <p><span class="font-semibold">Sifat Arsip : </span>{{ $arsip->sifatArsip->sifat ?? '-' }}</p>
                @isset($arsip->semester->smt_nama)
                <p><span class="font-semibold">Semester : </span>{{ $arsip->semester->smt_nama ?? '-' }}</p>
                @endisset

                @isset($arsip->periodeWisuda->name)
                <p><span class="font-semibold">Periode Wisuda : </span>{{ $arsip->periodeWisuda->name ?? '-' }}</p>
                @endisset

                @isset($arsip->tahunAjaran->ta_nama)
                <p><span class="font-semibold">Tahun Ajaran : </span>{{ $arsip->tahunAjaran->ta_nama ?? '-' }}</p>
                @endisset

                @isset($arsip->tahunTerbit->tahun)
                <p><span class="font-semibold">Tahun Terbit : </span>{{ $arsip->tahunTerbit->tahun ?? '-' }}</p>
                @endisset

                @isset($arsip->namaStaff->name)
                <p><span class="font-semibold">Staff : </span>{{ $arsip->namaStaff->name ?? '-' }}</p>
                @endisset
                @if ($arsip->dapat_diunduh)
                <p>
                    <span class="font-semibold">File : </span>
                    <a class="cursor-pointer hover:underline text-blue-600"
                        href="{{ route('arsip.download', $arsip->id) }}">{{ $arsip->file ?? 'tidak ada
                        file.' }}
                    </a>
                    @if ($arsip->file)
                    @if ($ext === 'pdf')
                    <iframe class="my-4" src="{{ route('arsip.view', $arsip->id) }}" width="100%" height="600px"></iframe>
                    @elseif (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                    <img src="{{ route('arsip.view', $arsip->id) }}" alt="Preview"
                        class="max-w-full h-auto rounded shadow">
                    @endif
                    @endif
                </p>
                @endif
            </div>

            <div class="flex flex-col px-4 w-full mb-4 border-b pb-6 border-gray-300">
                <h3 class="font-semibold text-lg mb-2 text-center">Deskripsi</h3>
                <p class="text-gray-700">{{ $arsip->deskripsi ?? 'Tidak ada deskripsi' }}</p>
            </div>

            <div class="grid grid-cols-3 gap-2 px-4 w-full">

                <div class="col-span-1">
                    <p class="font-semobold"><span class="font-light">No Dokument : </span>{{ $arsip->no_dokumen ?? '-' }}
                </div>
                
            </div>

            <div class="flex justify-end mt-6 items-center gap-4">
                <x-delete-form :action="route('arsip.destroy', $arsip->id)">
                    Hapus
                </x-delete-form>

                <x-edit-button :href="route('daftar-arsip.edit', $arsip->id)">
                    Edit
                </x-edit-button>
            </div>
        </section>
    </div>
</x-layouts.app>