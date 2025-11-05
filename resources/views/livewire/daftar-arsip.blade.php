<div>
    @php
        $subKategoriList = $kategoris->firstWhere('id', $kategori_id)?->subKategoris ?? [];
        $hasActiveFilters = $searchTerm || $kategori_id || $sub_kategori_id || $akre_standar_id || $department_id || $semester_id || $tahun_ajaran_id || $tahun_terbit_id;
    @endphp

    {{-- Notifikasi --}}
    <x-session-alerts />

    {{-- Error Message --}}
    @if(isset($error))
        <div class="max-w-4xl mx-auto mt-6 px-4">
            <div class="bg-red-50 border border-red-200 rounded-lg p-4 text-center">
                <div class="flex items-center justify-center mb-2">
                    <svg class="w-6 h-6 text-red-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.732-.833-2.5 0L4.732 19.5c-.77.833.192 2.5 1.732 2.5z"></path>
                    </svg>
                    <h3 class="text-lg font-semibold text-red-800">Terjadi Kesalahan</h3>
                </div>
                <p class="text-red-700">{{ $error }}</p>
            </div>
        </div>
    @else

    {{-- Header Section --}}
    <section class="flex flex-col items-center max-w-4xl mx-auto mt-10">
        <x-heading subtitle="Daftar Sistem Informasi Arsip Fakultas Teknik Universitas Muhammadiyah Yogyakarta.">
            Daftar Arsip
        </x-heading>

        {{-- Search --}}
        <form wire:submit.prevent class="flex w-full mt-8">
            <input wire:model.live.debounce.500ms="searchTerm" type="text" placeholder="Cari Arsip..." autofocus
                class="border border-gray-300 rounded px-4 py-2 w-full" />
        </form>
    </section>

    <div wire:loading wire:target="searchTerm"
        class="fixed top-24 right-4 px-4 py-2 bg-gray-300 text-black rounded shadow z-50">
        Sedang mencari arsip...
    </div>

    {{-- Main Content --}}
    <section class="grid grid-cols-3 max-w-6xl mx-auto mt-10 pt-5 gap-4">
        {{-- Filter Sidebar --}}
        <div class="col-span-1 border-t border-[#2D582A] p-4 flex flex-col gap-4">
            <div class="flex items-center justify-between">
                <h3 class=" font-semibold text-xl text-[#2D582A]">Filters</h3>

                {{-- Clear Filters Button --}}
                @if($hasActiveFilters)
                    <button wire:click="clearFilters" class="text-xs text-red-600 hover:text-red-800 underline">
                        Clear All
                    </button>
                @endif
            </div>

            {{-- Active Filters Summary --}}
            @if($hasActiveFilters)
                <div class="bg-blue-50 border border-blue-200 rounded p-3 text-sm">
                    <div class="font-medium text-blue-800 mb-1">Active Filters:</div>
                    <div class="space-y-1 text-blue-700">
                        @if($searchTerm)
                            <div>Search: "{{ $searchTerm }}"</div>
                        @endif
                        @if($kategori_id)
                            <div>Category: {{ $kategoris->firstWhere('id', $kategori_id)?->name }}</div>
                        @endif
                        @if($sub_kategori_id)
                            <div>Sub Category: {{ $subKategoriList->firstWhere('id', $sub_kategori_id)?->name }}</div>
                        @endif
                        @if($department_id)
                            <div>Department: {{ $department->firstWhere('id', $department_id)?->dep_name }}</div>
                        @endif
                        @if($semester_id)
                            <div>Semester: {{ $semester->firstWhere('id', $semester_id)?->smt_nama }}</div>
                        @endif
                        @if($tahun_ajaran_id)
                            <div>Academic Year: {{ $tahunAjaran->firstWhere('id', $tahun_ajaran_id)?->ta_nama }}</div>
                        @endif
                        @if($tahun_terbit_id)
                            <div>Publication Year: {{ $tahunTerbit->firstWhere('id', $tahun_terbit_id)?->tahun }}</div>
                        @endif
                        @if($akre_standar_id)
                            <div>Accreditation Standard: {{ $akreStandarList->firstWhere('id', $akre_standar_id)?->standar }}
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            {{-- Filter Kategori - Only show if there are categories with archives --}}
            @if($kategoris->isNotEmpty())
                <x-daftar-filter wireModel="kategori_id" id="kategori-select" label="Kategori"
                    defaultOption="Semua Kategori" :options="$kategoris">
                    <x-slot:helpText>
                        Filter kategori dapat memicu sub-kategori yg lain.
                    </x-slot:helpText>
                </x-daftar-filter>
            @endif

            @if ($kategori_id && $kategori_id != "8" && $kategori_id != "9")
                {{-- Filter: Sub Kategori - Only show if there are sub categories --}}
                @if($subKategoriList->isNotEmpty())
                    <x-daftar-filter wireModel="sub_kategori_id" id="sub-kategori-select" label="Sub Kategori"
                        defaultOption="Semua Sub Kategori" :options="$subKategoriList">
                    </x-daftar-filter>
                @endif

                <!-- Filter Department - Only show if there are departments with archives -->
                @if($department->isNotEmpty())
                    <x-select-filter wireModel="department_id" id="department-select" label="Prodi" defaultOption="Semua Prodi"
                        :options="$department" textField="dep_name" />
                @endif

                @if ($kategori_id == "1")
                    <!-- Filter Semester - Only show if there are semesters with archives -->
                    @if($semester->isNotEmpty())
                        <x-select-filter wireModel="semester_id" id="semester-select" label="Semester"
                            defaultOption="Semua Semester" :options="$semester" textField="smt_nama" />
                    @endif

                    <!-- Filter Tahun Ajaran - Only show if there are tahun ajaran with archives -->
                    @if($tahunAjaran->isNotEmpty())
                        <x-select-filter wireModel="tahun_ajaran_id" id="tahun-ajaran-select" label="Tahun Ajaran"
                            defaultOption="Semua Tahun Ajaran" :options="$tahunAjaran" textField="ta_nama" />
                    @endif
                @endif

                @if ($kategori_id == "2")
                    {{-- Tahun Terbit - Only show if there are tahun terbit with archives --}}
                    @if($tahunTerbit->isNotEmpty())
                        <x-select-filter wireModel="tahun_terbit_id" id="tahun-terbit-select" label="Tahun Terbit"
                            defaultOption="Semua Tahun Terbit" :options="$tahunTerbit" textField="tahun" />
                    @endif
                @endif

            @elseif ($kategori_id && ($kategori_id == "8" || $kategori_id == "9"))
                {{-- Filter: Akre Standar - Only show if there are akre standar with archives --}}
                @if($akreStandarList->isNotEmpty())
                    <x-daftar-filter wireModel="akre_standar_id" id="standar-akreditasi-select" label="Standar Akreditasi"
                        defaultOption="Semua Standar Akreditasi" :options="$akreStandarList" textField="standar">
                    </x-daftar-filter>
                @endif
            @endif
        </div>

        {{-- Result Area --}}
        <div x-data="{
            init() {
                window.addEventListener('scroll', () => {
                    if (window.innerHeight + window.scrollY >= document.body.offsetHeight - 100) {
                        @this.call('loadMore')
                    }
                });
            }
        }" x-init="init" class="relative col-span-2 bg-[#F0F0F0] p-4 flex flex-col gap-4">
            <p class="absolute -top-8 left-0 font-normal leading-relaxed text-slate-500 text-sm">Result : {{
    $result->total() }}</p>

            {{-- Arsip List --}}
            <div x-data="{ showModal: false, selectedItem: null }">
                @forelse ($result as $item)
                    <div
                        class="flex font-Inter flex-col w-full shadow-sm border border-slate-200 rounded-lg bg-white py-4 px-6 mb-4">
                        <div class="mb-4">
                            <h4 class="text-slate-600 leading-normal font-light mb-2">{{ $item->created_at->format('d/m/Y')
                                                                    }}</h4>
                            <a class="text-slate-800 text-xl font-semibold hover:underline"
                                href="{{ route('daftar-arsip.show', $item->id) }}">{{ $item->nama }}</a>
                        </div>

                        <div class="flex items-center justify-between w-full mt-2">
                            <div>
                                <x-info-item label="Kategori" :value="$item->Kategori?->name" />
                                @if (!empty($item->subKategori?->name))
                                    <x-info-item label="Sub Kategori" :value="$item->subKategori?->name" />
                                @else
                                    <x-info-item label="Standar" :value="$item->akreStandar?->standar" />
                                @endif
                            </div>
                            <div class="flex items-end gap-4 text-sm font-bold">
                                @if ($item->dapat_diunduh)
                                    <x-download-button :href="route('arsip.download', $item->id)">
                                        Unduh
                                    </x-download-button>
                                @endif

                                <x-delete-form :action="route('arsip.destroy', $item->id)">
                                    Hapus
                                </x-delete-form>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 text-sm">Tidak ada data ditemukan.</p>
                @endforelse
            </div>

            {{-- Loader --}}
            @if ($result->hasMorePages())
                <div wire:loading class="text-center py-4 text-sm text-gray-500">
                    Memuat lebih banyak data...
                </div>
            @endif
        </div>
    </section>

    {{-- Floating Back To Top --}}
    <div x-data="{ showTop: false }" x-init="window.addEventListener('scroll', () => {
        showTop = window.scrollY > window.innerHeight;
    })" x-show="showTop" x-transition class="fixed bottom-6 right-6 z-50">
        <button @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
            class="bg-[#2D582A] text-white p-3 rounded-full shadow-lg hover:bg-green-700 focus:outline-none">
            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor"
                class="bi bi-arrow-up-circle" viewBox="0 0 16 16">
                <path fill-rule="evenodd"
                    d="M1 8a7 7 0 1 0 14 0A7 7 0 0 0 1 8m15 0A8 8 0 1 1 0 8a8 8 0 0 1 16 0m-7.5 3.5a.5.5 0 0 1-1 0V5.707L5.354 7.854a.5.5 0 1 1-.708-.708l3-3a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1-.708.708L8.5 5.707z" />
            </svg>
        </button>
    </div>
    @endif {{-- End of @if(isset($error)) @else --}}
</div>