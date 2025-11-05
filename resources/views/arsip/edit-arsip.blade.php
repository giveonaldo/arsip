<x-layouts.app :title="'Edit Arsip'">
    @php
    $selectedSubKategori = old('sub_kategori_id', $arsip->subKategori->id ?? '');
    $department = old('department_id', $arsip->department->id ?? '');
    $selectedSifatArsip = old('sifat_arsip_id', $arsip->sifatArsip->id ?? '');
    $selectedTahunAjaran = old('tahun_ajaran_id', $arsip->tahunAjaran->id ?? '');
    $selectedSemester = old('semester_id', $arsip->semester->id ?? '');
    $selectedPeriodeWisuda = old('periode_wisuda_id', $arsip->periodeWisuda->id ?? '');
    $selectedTahunTerbit = old('tahun_terbit_id', $arsip->tahunTerbit->id ?? '');
    $selectedStaff = old('nama_staff_id', $arsip->namaStaff->id ?? '');
    $selectedAkreStandar = old('akre_standar_id', $arsip->akreStandar->id ?? '');
    @endphp
    <div x-data="{ dragActive: false }" class="min-h-screen bg-[#d7ffd5] py-8">
        <div class="max-w-4xl mx-auto px-4">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">📁 Edit Form {{ $arsip->kategori->name }}</h1>
                <p class="text-gray-600">Kelola dan simpan arsip digital dengan mudah</p>
            </div>

            <form action="{{ route('daftar-arsip.update', $arsip->id) }}" method="POST" enctype="multipart/form-data"
                class="space-y-8">
                @csrf
                @method('PUT')

                <div class="border-b border-gray-200 pb-8">
                    <h2 class="text-xl font-semibold text-gray-800 mb-6">✏️ Informasi Dasar</h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        {{-- Nama Arsip --}}
                        <x-form.input name="nama" label="Nama Arsip" containerClass="md:col-span-2" :value="$arsip->nama" required />

                        {{-- Deskripsi Arsip --}}
                        <x-form.input type="textarea" name="deskripsi" label="Deskripsi" containerClass="md:col-span-2" :value="$arsip->deskripsi"/>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nomor Dokumen (Auto)</label>
                            <input type="text" name="no_dokumen" readonly
                                value="{{ old('no_dokumen', $arsip->no_dokumen) }}"
                                class="w-full px-4 py-3 border border-gray-300 bg-gray-100 rounded-lg text-gray-600 tracking-wider font-mono cursor-not-allowed shadow-sm" />

                            <p class="mt-1 text-xs text-gray-500">Nomor dokumen ini akan disimpan secara otomatis.</p>
                        </div>
                    </div>
                </div>

                <div class="border-b border-gray-200 pb-8">
                    <h2 class="text-xl font-semibold text-gray-800 mb-6">⚙️ Kategori & Pengaturan</h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        @isset($arsip->subKategori->name)
                        {{-- Sub Kategori --}}
                        <div x-data="{ open: false, selected: '{{ $selectedSubKategori }}', selectedName: '{{ $arsip->subKategori->name ?? 'Pilih Sub Kategori' }}' }"
                            class="relative">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Sub Kategori <span
                                    class="text-red-500">*</span></label>

                            <!-- Hidden select untuk dikirim saat submit -->
                            <select name="sub_kategori_id" x-model="selected" class="hidden">
                                <option value="">Pilih sub kategori</option>
                                @foreach ($arsip->kategori->subKategoris as $item)
                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                                @endforeach
                            </select>

                            <!-- Custom dropdown -->
                            <div @click="open = !open"
                                class="w-full px-4 py-3 border rounded-lg bg-[#FFF9BD] cursor-pointer focus:ring-2 focus:ring-blue-500 flex justify-between items-center">
                                <span x-text="selectedName"></span>
                                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>

                            <!-- Dropdown Options -->
                            <div x-show="open" @click.outside="open = false"
                                class="absolute z-10 w-full mt-1 bg-[#FFF9BD] border rounded-md shadow-lg max-h-48 overflow-y-auto"
                                x-transition>
                                @foreach ($arsip->kategori->subKategoris as $item)
                                <div @click="
                                    selected = '{{ $item->id }}'; 
                                    selectedName = '{{ $item->name }}'; 
                                    open = false" class="px-4 py-2 hover:bg-blue-100 text-sm cursor-pointer"
                                    :class="selected === '{{ $item->id }}' ? 'bg-blue-200 font-semibold' : ''">
                                    {{ $item->name }}
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endisset

                        @if(!empty($arsip->akre_standar_id) && empty($arsip->akre_sub_standar_id))
                        {{-- Akreditasi --}}
                        <div x-data="{ open: false, selected: '{{ $selectedAkreStandar }}', selectedName: '{{ $arsip->akreStandar->standar.' '. $arsip->akreStandar->deskripsi ?? 'Pilih Akrediasi' }}' }"
                            class="relative">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Standar Akreditasi <span
                                    class="text-red-500">*</span></label>

                            <!-- Hidden select untuk dikirim saat submit -->
                            <select name="akre_standar_id" x-model="selected" class="hidden">
                                <option value="">Pilih akreditasi</option>
                                @foreach ($akreStandar as $item)
                                <option value="{{ $item->id }}">{{ $item->standar }}</option>
                                @endforeach
                            </select>

                            <!-- Custom dropdown -->
                            <div @click="open = !open"
                                class="w-full px-4 py-3 border rounded-lg bg-[#FFF9BD] cursor-pointer focus:ring-2 focus:ring-blue-500 flex justify-between items-center">
                                <span x-text="selectedName"></span>
                                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>

                            <!-- Dropdown Options -->
                            <div x-show="open" @click.outside="open = false"
                                class="absolute z-10 w-full mt-1 bg-[#FFF9BD] border rounded-md shadow-lg max-h-48 overflow-y-auto"
                                x-transition>
                                @foreach ($akreStandar as $item)
                                <div @click="
                                    selected = '{{ $item->id }}'; 
                                    selectedName = '{{ $item->standar }} => {{ $item->deskripsi }}'; 
                                    open = false" class="px-4 py-2 hover:bg-blue-100 text-sm cursor-pointer"
                                    :class="selected === '{{ $item->id }}' ? 'bg-blue-200 font-semibold' : ''">
                                    {{ $item->standar }} => {{ $item->deskripsi }}
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        @isset($arsip->subStandar->akre_standar_id)
                        {{-- Sub Akreditasi --}}
                        <div x-data="{ open: false, selected: '{{ $selectedAkreStandar }}', selectedName: '{{$arsip->subStandar->akre_standar_id.' => '.$arsip->subStandar->sub_standar ?? 'Pilih Sub Akrediasi' }}' }"
                            class="relative">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Standar Sub Akreditasi <span
                                    class="text-red-500">*</span></label>

                            <!-- Hidden select untuk dikirim saat submit -->
                            <select name="akre_sub_standar_id" x-model="selected" class="hidden">
                                <option value="">Pilih akreditasi</option>
                                @foreach ($akreSubStandar as $item)
                                <option value="{{ $item->id }}">{{ $item->sub_standar }}</option>
                                @endforeach
                            </select>

                            <!-- Custom dropdown -->
                            <div @click="open = !open"
                                class="w-full px-4 py-3 border rounded-lg bg-[#FFF9BD] cursor-pointer focus:ring-2 focus:ring-blue-500 flex justify-between items-center">
                                <span x-text="selectedName"></span>
                                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>

                            <!-- Dropdown Options -->
                            <div x-show="open" @click.outside="open = false"
                                class="absolute z-10 w-full mt-1 bg-[#FFF9BD] border rounded-md shadow-lg max-h-48 overflow-y-auto"
                                x-transition>
                                @foreach ($akreSubStandar as $item)
                                <div @click="
                                    selected = '{{ $item->id }}'; 
                                    selectedName = '{{ $item->akre_standar_id }} => {{ $item->sub_standar }}'; 
                                    open = false" class="px-4 py-2 hover:bg-blue-100 text-sm cursor-pointer"
                                    :class="selected === '{{ $item->id }}' ? 'bg-blue-200 font-semibold' : ''">
                                    {{ $item->akre_standar_id }} => {{ $item->sub_standar }}
                                </div>
                                @endforeach
                                <div @click="
                                    selected = ''; 
                                    selectedName = 'None'; 
                                    open = false" class="px-4 py-2 hover:bg-blue-100 text-sm cursor-pointer"
                                    :class="selected === '' ? 'bg-blue-200 font-semibold' : ''">
                                    None
                                </div>
                            </div>
                        </div>
                        @endisset

                        {{-- Department --}}
                        <div x-data="{ open: false, selected: '{{ $department }}', selectedName: '{{ $arsip->department->dep_name ?? 'Pilih Department' }}' }"
                            class="relative">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Department<span
                                    class="text-red-500">*</span></label>

                            <!-- Hidden select untuk dikirim saat submit -->
                            <select name="department_id" x-model="selected" class="hidden">
                                <option value="">Pilih department</option>
                                @foreach ($departments as $item)
                                <option value="{{ $item->id }}">{{ $item->dep_name }}</option>
                                @endforeach
                            </select>

                            <!-- Custom dropdown -->
                            <div @click="open = !open"
                                class="w-full px-4 py-3 border rounded-lg bg-[#FFF9BD] cursor-pointer focus:ring-2 focus:ring-blue-500 flex justify-between items-center">
                                <span x-text="selectedName"></span>
                                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>

                            <!-- Dropdown Options -->
                            <div x-show="open" @click.outside="open = false"
                                class="absolute z-10 w-full mt-1 bg-[#FFF9BD] border rounded-md shadow-lg max-h-48 overflow-y-auto"
                                x-transition>
                                @foreach ($departments as $item)
                                <div @click="
                                    selected = '{{ $item->id }}'; 
                                    selectedName = '{{ $item->dep_name }}'; 
                                    open = false" class="px-4 py-2 hover:bg-blue-100 text-sm cursor-pointer"
                                    :class="selected === '{{ $item->id }}' ? 'bg-blue-200 font-semibold' : ''">
                                    {{ $item->dep_name }}
                                </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Sifat Arsip --}}
                        <div x-data="{ open: false, selected: '{{ $selectedSifatArsip }}', selectedName: '{{ $arsip->sifatArsip->sifat ?? 'Pilih Sifat Arsip' }}' }"
                            class="relative">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Sifat Arsip<span
                                    class="text-red-500">*</span></label>

                            <!-- Hidden select untuk dikirim saat submit -->
                            <select name="sifat_arsip_id" x-model="selected" class="hidden">
                                <option value="">Pilih sifat arsip</option>
                                @foreach ($sifatArsip as $item)
                                <option value="{{ $item->id }}">{{ $item->sifat }}</option>
                                @endforeach
                            </select>

                            <!-- Custom dropdown -->
                            <div @click="open = !open"
                                class="w-full px-4 py-3 border rounded-lg bg-[#FFF9BD] cursor-pointer focus:ring-2 focus:ring-blue-500 flex justify-between items-center">
                                <span x-text="selectedName"></span>
                                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>

                            <!-- Dropdown Options -->
                            <div x-show="open" @click.outside="open = false"
                                class="absolute z-10 w-full mt-1 bg-[#FFF9BD] border rounded-md shadow-lg max-h-48 overflow-y-auto"
                                x-transition>
                                @foreach ($sifatArsip as $item)
                                <div @click="
                                    selected = '{{ $item->id }}'; 
                                    selectedName = '{{ $item->sifat }}'; 
                                    open = false" class="px-4 py-2 hover:bg-blue-100 text-sm cursor-pointer"
                                    :class="selected === '{{ $item->id }}' ? 'bg-blue-200 font-semibold' : ''">
                                    {{ $item->sifat }}
                                </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Untuk Akademik --}}
                        @if ($arsip->kategori->name === 'Akademik')
                        {{-- Tahun Ajaran --}}
                        <div x-data="{ open: false, selected: '{{ $selectedTahunAjaran }}', selectedName: '{{ $arsip->tahunAjaran->ta_nama ?? 'Pilih Tahun Ajaran' }}' }"
                            class="relative">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tahun Ajaran<span
                                    class="text-red-500">*</span></label>

                            <!-- Hidden select untuk dikirim saat submit -->
                            <select name="tahun_ajaran_id" x-model="selected" class="hidden">
                                <option value="">Pilih tahun ajaran</option>
                                @foreach ($tahunAjaran as $item)
                                <option value="{{ $item->id }}">{{ $item->ta_nama }}</option>
                                @endforeach
                            </select>

                            <!-- Custom dropdown -->
                            <div @click="open = !open"
                                class="w-full px-4 py-3 border rounded-lg bg-[#FFF9BD] cursor-pointer focus:ring-2 focus:ring-blue-500 flex justify-between items-center">
                                <span x-text="selectedName"></span>
                                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>

                            <!-- Dropdown Options -->
                            <div x-show="open" @click.outside="open = false"
                                class="absolute z-10 w-full mt-1 bg-[#FFF9BD] border rounded-md shadow-lg max-h-48 overflow-y-auto"
                                x-transition>
                                @foreach ($tahunAjaran as $item)
                                <div @click="
                                    selected = '{{ $item->id }}'; 
                                    selectedName = '{{ $item->ta_nama }}'; 
                                    open = false" class="px-4 py-2 hover:bg-blue-100 text-sm cursor-pointer"
                                    :class="selected === '{{ $item->id }}' ? 'bg-blue-200 font-semibold' : ''">
                                    {{ $item->ta_nama }}
                                </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Semester --}}
                        <div x-data="{ open: false, selected: '{{ $selectedSemester }}', selectedName: '{{ $arsip->semester->smt_nama ?? 'Pilih Semester' }}' }"
                            class="relative">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Semester<span
                                    class="text-red-500">*</span></label>

                            <!-- Hidden select untuk dikirim saat submit -->
                            <select name="semester_id" x-model="selected" class="hidden">
                                <option value="">Pilih semester</option>
                                @foreach ($semester as $item)
                                <option value="{{ $item->id }}">{{ $item->smt_nama }}</option>
                                @endforeach
                            </select>

                            <!-- Custom dropdown -->
                            <div @click="open = !open"
                                class="w-full px-4 py-3 border rounded-lg bg-[#FFF9BD] cursor-pointer focus:ring-2 focus:ring-blue-500 flex justify-between items-center">
                                <span x-text="selectedName"></span>
                                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>

                            <!-- Dropdown Options -->
                            <div x-show="open" @click.outside="open = false"
                                class="absolute z-10 w-full mt-1 bg-[#FFF9BD] border rounded-md shadow-lg max-h-48 overflow-y-auto"
                                x-transition>
                                @foreach ($semester as $item)
                                <div @click="
                                    selected = '{{ $item->id }}'; 
                                    selectedName = '{{ $item->smt_nama }}'; 
                                    open = false" class="px-4 py-2 hover:bg-blue-100 text-sm cursor-pointer"
                                    :class="selected === '{{ $item->id }}' ? 'bg-blue-200 font-semibold' : ''">
                                    {{ $item->smt_nama }}
                                </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Periode Wisuda --}}
                        <div x-data="{ open: false, selected: '{{ $selectedPeriodeWisuda }}', selectedName: '{{ $arsip->periodeWisuda->name ?? 'Pilih Periode Wisuda' }}' }"
                            class="relative">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Periode Wisuda<span
                                    class="text-red-500">*</span></label>

                            <!-- Hidden select untuk dikirim saat submit -->
                            <select name="periode_wisuda_id" x-model="selected" class="hidden">
                                <option value="">Pilih periode wisuda</option>
                                @foreach ($periodeWisuda as $item)
                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                                @endforeach
                            </select>

                            <!-- Custom dropdown -->
                            <div @click="open = !open"
                                class="w-full px-4 py-3 border rounded-lg bg-[#FFF9BD] cursor-pointer focus:ring-2 focus:ring-blue-500 flex justify-between items-center">
                                <span x-text="selectedName"></span>
                                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>

                            <!-- Dropdown Options -->
                            <div x-show="open" @click.outside="open = false"
                                class="absolute z-10 w-full mt-1 bg-[#FFF9BD] border rounded-md shadow-lg max-h-48 overflow-y-auto"
                                x-transition>
                                @foreach ($periodeWisuda as $item)
                                <div @click="
                                    selected = '{{ $item->id }}'; 
                                    selectedName = '{{ $item->name }}'; 
                                    open = false" class="px-4 py-2 hover:bg-blue-100 text-sm cursor-pointer"
                                    :class="selected === '{{ $item->id }}' ? 'bg-blue-200 font-semibold' : ''">
                                    {{ $item->name }}
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        {{-- SK dan Peraturan --}}
                        @if ($arsip->kategori->name === 'Sk dan Peraturan')
                        {{-- Tahun Terbit --}}
                        <div x-data="{ open: false, selected: '{{ $selectedTahunTerbit }}', selectedName: '{{ $arsip->tahunTerbit->tahun ?? 'Pilih Tahun Terbit' }}' }"
                            class="relative">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tahun Terbit<span
                                    class="text-red-500">*</span></label>

                            <!-- Hidden select untuk dikirim saat submit -->
                            <select name="tahun_terbit_id" x-model="selected" class="hidden">
                                <option value="">Pilih periode wisuda</option>
                                @foreach ($tahunTerbit as $item)
                                <option value="{{ $item->id }}">{{ $item->tahun }}</option>
                                @endforeach
                            </select>

                            <!-- Custom dropdown -->
                            <div @click="open = !open"
                                class="w-full px-4 py-3 border rounded-lg bg-[#FFF9BD] cursor-pointer focus:ring-2 focus:ring-blue-500 flex justify-between items-center">
                                <span x-text="selectedName"></span>
                                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>

                            <!-- Dropdown Options -->
                            <div x-show="open" @click.outside="open = false"
                                class="absolute z-10 w-full mt-1 bg-[#FFF9BD] border rounded-md shadow-lg max-h-48 overflow-y-auto"
                                x-transition>
                                @foreach ($tahunTerbit as $item)
                                <div @click="
                                    selected = '{{ $item->id }}'; 
                                    selectedName = '{{ $item->tahun }}'; 
                                    open = false" class="px-4 py-2 hover:bg-blue-100 text-sm cursor-pointer"
                                    :class="selected === '{{ $item->id }}' ? 'bg-blue-200 font-semibold' : ''">
                                    {{ $item->tahun }}
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        {{-- Kepegawaian --}}
                        @if ($arsip->kategori->name === 'Kepegawaian')
                        <!-- Staff -->
                        <div x-data="{
    open: false,
    selected: '{{ $selectedStaff }}',
    selectedName: '{{ $arsip->namaStaff->name ?? 'Pilih Staff' }}',
    search: '',
    staffs: {{ Js::from($namaStaff) }},
    get filteredStaffs() {
        return this.staffs.filter(item =>
            item.name.toLowerCase().includes(this.search.toLowerCase())
        );
    }
}" class="relative">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Staff</label>

                            <!-- HIDDEN INPUT -->
                            <input type="hidden" name="nama_staff_id" :value="selected">

                            <!-- Custom dropdown trigger -->
                            <div @click="open = !open"
                                class="w-full px-4 py-3 border rounded-lg bg-[#FFF9BD] cursor-pointer focus:ring-2 focus:ring-blue-500 flex justify-between items-center">
                                <span x-text="selectedName"></span>
                                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>

                            <!-- Dropdown Options with search -->
                            <div x-show="open" @click.outside="open = false"
                                class="absolute z-10 w-full mt-1 bg-[#FFF9BD] border rounded-md shadow-lg max-h-60 overflow-y-auto"
                                x-transition>

                                <!-- Search box -->
                                <div class="p-2">
                                    <input x-model="search" type="text" placeholder="Cari staff..."
                                        class="w-full px-3 py-2 border rounded focus:ring-2 focus:ring-blue-400" />
                                </div>

                                <!-- Filtered results -->
                                <template x-for="item in filteredStaffs" :key="item.id">
                                    <div @click="selected = item.id; selectedName = item.name; open = false"
                                        class="px-4 py-2 hover:bg-blue-100 text-sm cursor-pointer" x-text="item.name">
                                    </div>
                                </template>

                                <!-- If nothing found -->
                                <div x-show="filteredStaffs.length === 0" class="px-4 py-2 text-sm text-gray-500">Staff
                                    tidak ditemukan</div>
                            </div>
                        </div>
                        @endif

                        {{-- Checkbox --}}
                        <div class="flex justify-start ml-2 items-center">
                            <p class="text-sm text-gray-500">Secara default arsip tidak dapat diunduh. => klik <span
                                    class="underline font-bold">checkbox</span> disamping supaya bisa diunduh.</p>
                        </div>
                        <div class="flex justify-end items-center">
                            <!-- Hidden fallback -->
                            <input type="hidden" name="dapat_diunduh" value="0">

                            <!-- Checkbox utama -->
                            <input id="dapat_diunduh" name="dapat_diunduh" type="checkbox" value="1" {{
                                old('dapat_diunduh', $arsip->dapat_diunduh) ? 'checked' : '' }}
                            class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded-sm focus:ring-blue-500" />
                            <label for="checked-checkbox" class="ms-2 text-sm font-medium text-gray-900">Dapat
                                diunduh</label>
                        </div>

                        {{-- Kategori ID hidden --}}
                        <input type="hidden" name="kategori_id" value="{{ $arsip->kategori->id }}">
                    </div>
                </div>

                {{-- Upload File --}}
                <div class="pb-8" x-data="fileUploader({{ json_encode(['initialFile' => $arsip->file]) }})"
                    x-init="init">
                    <h2 class="text-xl font-semibold text-gray-800 mb-6">📎 Upload File</h2>

                    <label class="block text-sm font-medium text-gray-700 mb-2">File Arsip (PDF/DOC/XLS/JPG)</label>
                    <div class="relative border-2 border-dashed rounded-lg p-6"
                        :class="dragActive ? 'border-blue-500 bg-blue-50' : 'border-gray-300 hover:border-blue-400'"
                        @dragenter.prevent="dragActive = true" @dragleave.prevent="dragActive = false" @dragover.prevent
                        @drop.prevent="handleDrop">

                        <input type="file" name="file" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                            accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png" @change="handleFileChange" />
                        @error('file') <span class="text-sm text-red-600">{{ $message }}</span> @enderror

                        <div class="text-center">
                            <div class="text-4xl mb-4">📄</div>

                            <template x-if="file">
                                <div>
                                    <p class="text-sm font-medium text-gray-700">File: <span x-text="file.name"></span>
                                    </p>
                                    <p class="text-xs text-gray-500">Ukuran: <span
                                            x-text="(file.size / 1024 / 1024).toFixed(2)"></span> MB</p>
                                </div>
                            </template>

                            <template x-if="!file && initialFile">
                                <div class="text-sm text-gray-700">
                                    File sebelumnya:
                                    <a href="{{ asset('storage/arsip/' . $arsip->file) }}"
                                        class="text-blue-600 underline" target="_blank">
                                        {{ $arsip->file }}
                                    </a>
                                </div>
                            </template>

                            <template x-if="!file && !initialFile">
                                <p class="text-sm text-gray-600">Klik untuk memilih file</p>
                            </template>

                            <template x-if="uploading">
                                <div class="mt-4 w-full bg-gray-200 rounded-full h-2.5 dark:bg-gray-700">
                                    <div class="bg-blue-600 h-2.5 rounded-full transition-all duration-300"
                                        :style="`width: ${progress}%`"></div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                {{-- Submit --}}
                <div class="flex justify-end">
                    <x-submit-button>
                        Simpan Arsip
                    </x-submit-button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function fileUploader(config = {}) {
            return {
                file: null,
                initialFile: config.initialFile || null,
                progress: 0,
                dragActive: false,

                init() {},

                handleFileChange(event) {
                    const files = event.target.files;
                    if (files.length > 0) {
                    this.file = files[0];
                    this.initialFile = null;
                    }
                },

        handleDrop(event) {
            const files = event.dataTransfer.files;
            if (files.length > 0) {
                const input = event.currentTarget.querySelector('input[type=file]');
                input.files = files; // force input to receive dropped files
                this.file = files[0]; // preview
                this.initialFile = null;
            }
        }
    }
}
    </script>

</x-layouts.app>