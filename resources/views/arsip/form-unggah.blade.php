<x-layouts.app :title="'Form Unggah Arsip'">
    {{-- Notifikasi --}}
    <x-session-alerts />

    <div x-data="{ dragActive: false }" class="min-h-screen bg-[#d7ffd5] py-8">
        <div class="max-w-4xl mx-auto px-4">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">📁 Form {{ $kategori->name }}</h1>
                <p class="text-gray-600">Kelola dan simpan arsip digital dengan mudah</p>
            </div>

            <form action="{{ route('arsip.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf

                {{-- Upload File --}}
                <div class="pb-4" x-data="fileUploader()" x-init="init">
                    <h2 class="text-xl font-semibold text-gray-800 mb-6">📎 Upload File</h2>

                    <div class="space-y-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">File Arsip (PDF/DOC/XLS/JPG)
                            * maksimal 5 MB.</label>

                        <div class="relative border-2 border-dashed rounded-lg p-6 transition-all duration-200"
                            :class="dragActive ? 'border-blue-500 bg-blue-50' : 'border-gray-300 hover:border-blue-400'"
                            @dragenter.prevent="dragActive = true" @dragleave.prevent="dragActive = false"
                            @dragover.prevent @drop.prevent="handleDrop">

                            <input type="file" name="file"
                                class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                                accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png" @change="handleFileChange" />
                            @error('file') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                            <div class="text-center">
                                <div class="text-4xl mb-4">📄</div>

                                <template x-if="file">
                                    <div>
                                        <p class="text-sm font-medium text-gray-700">File: <span
                                                x-text="file.name"></span></p>
                                        <p class="text-xs text-gray-500">Ukuran: <span
                                                x-text="(file.size / 1024 / 1024).toFixed(2)"></span> MB</p>
                                    </div>
                                </template>

                                <template x-if="!file">
                                    <p class="text-sm text-gray-600">Klik untuk memilih file </p>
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
                </div>

                {{-- Kategori & Pengaturan --}}
                <div class="border-b border-gray-200 pb-8">
                    <h2 class="text-xl font-semibold text-gray-800 mb-6">⚙️ Kategori & Pengaturan</h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Sub Kategori --}}
                        @if (!request()->is('unggah-arsip/borang-akreditasi') && !request()->is('unggah-arsip/pendukung-akreditasi'))
                            <div x-data="dropdownSelect('sub_kategori_id', 'Pilih Sub Kategori')" x-init="init()"
                                class="relative">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Sub Kategori <span class="text-red-500">*</span>
                                </label>

                                <!-- Hidden select -->
                                <select name="sub_kategori_id" x-model="selected" class="hidden">
                                    <option value="">Pilih Sub Kategori</option>
                                    @foreach ($kategori->subKategoris as $item)
                                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                                    @endforeach
                                </select>

                                <!-- Custom dropdown -->
                                <div @click="open = !open" class="w-full px-4 py-3 border rounded-lg bg-[#FFF9BD] cursor-pointer 
                                                                flex justify-between items-center">
                                    <span x-text="selectedName"></span>
                                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7" />
                                    </svg>
                                </div>

                                <!-- Options -->
                                <div x-show="open" @click.outside="open = false"
                                    class="absolute z-10 w-full mt-1 bg-[#FFF9BD] border rounded-md shadow-lg max-h-48 overflow-y-auto"
                                    x-transition>
                                    @foreach ($kategori->subKategoris as $item)
                                        <div @click="setSelected('{{ $item->id }}', '{{ $item->name }}')"
                                            class="px-4 py-2 hover:bg-blue-100 text-sm cursor-pointer">
                                            {{ $item->name }}
                                        </div>
                                    @endforeach
                                    <div @click="clearSelected()"
                                        class="px-4 py-2 bg-red-100 hover:bg-red-200 text-sm text-red-700 cursor-pointer">
                                        Reset Pilihan
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- Department --}}
                        <div x-data="dropdownSelect('department_id', 'Pilih Department')" x-init="init()"
                            class="relative">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Department</label>
                            <select name="department_id" x-model="selected" class="hidden">
                                <option value="">Pilih Department</option>
                                @foreach ($department as $item)
                                    <option value="{{ $item->id }}">{{ $item->dep_name }}</option>
                                @endforeach
                            </select>
                            <div @click="open = !open" class="w-full px-4 py-3 border rounded-lg bg-[#FFF9BD] cursor-pointer 
                    flex justify-between items-center">
                                <span x-text="selectedName"></span>
                                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                            <div x-show="open" @click.outside="open = false"
                                class="absolute z-10 w-full mt-1 bg-[#FFF9BD] border rounded-md shadow-lg max-h-48 overflow-y-auto"
                                x-transition>
                                @foreach ($department as $item)
                                    <div @click="setSelected('{{ $item->id }}', '{{ $item->dep_name }}')"
                                        class="px-4 py-2 hover:bg-blue-100 text-sm cursor-pointer">
                                        {{ $item->dep_name }}
                                    </div>
                                @endforeach
                                <div @click="clearSelected()"
                                    class="px-4 py-2 bg-red-100 hover:bg-red-200 text-sm text-red-700 cursor-pointer">
                                    Reset Pilihan
                                </div>
                            </div>
                        </div>

                        {{-- Sifat Arsip --}}
                        <div x-data="dropdownSelect('sifat_arsip_id', 'Pilih Sifat Arsip')" x-init="init()"
                            class="relative">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Sifat Arsip</label>

                            <!-- hidden select -->
                            <select name="sifat_arsip_id" x-model="selected" class="hidden">
                                <option value="">Pilih Sifat Arsip</option>
                                @foreach ($sifatArsip as $item)
                                    <option value="{{ $item->id }}">{{ $item->sifat }}</option>
                                @endforeach
                            </select>

                            <!-- custom dropdown -->
                            <div @click="open = !open"
                                class="w-full px-4 py-3 border rounded-lg bg-[#FFF9BD] cursor-pointer flex justify-between items-center">
                                <span x-text="selectedName"></span>
                                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>

                            <!-- options -->
                            <div x-show="open" @click.outside="open = false"
                                class="absolute z-10 w-full mt-1 bg-[#FFF9BD] border rounded-md shadow-lg max-h-48 overflow-y-auto"
                                x-transition>
                                @foreach ($sifatArsip as $item)
                                    <div @click="setSelected('{{ $item->id }}', '{{ $item->sifat }}')"
                                        class="px-4 py-2 hover:bg-blue-100 text-sm cursor-pointer">
                                        {{ $item->sifat }}
                                    </div>
                                @endforeach

                                <!-- tombol reset -->
                                <div @click="clearSelected()"
                                    class="px-4 py-2 bg-red-100 hover:bg-red-200 text-sm text-red-700 cursor-pointer">
                                    Reset Pilihan
                                </div>
                            </div>
                        </div>

                        {{-- Tahun Terbit (contoh sk-dan-peraturan) --}}
                        @if (request()->is('unggah-arsip/sk-dan-peraturan'))
                            <div x-data="dropdownSelect('tahun_terbit_id', 'Pilih Tahun Terbit')" x-init="init()"
                                class="relative">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Tahun Terbit</label>
                                <select name="tahun_terbit_id" x-model="selected" class="hidden">
                                    <option value="">Pilih Tahun Terbit</option>
                                    @foreach ($tahunTerbit as $item)
                                        <option value="{{ $item->id }}">{{ $item->tahun }}</option>
                                    @endforeach
                                </select>
                                <div @click="open = !open" class="w-full px-4 py-3 border rounded-lg bg-[#FFF9BD] cursor-pointer 
                                                            flex justify-between items-center">
                                    <span x-text="selectedName"></span>
                                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7" />
                                    </svg>
                                </div>
                                <div x-show="open" @click.outside="open = false"
                                    class="absolute z-10 w-full mt-1 bg-[#FFF9BD] border rounded-md shadow-lg max-h-48 overflow-y-auto"
                                    x-transition>
                                    @foreach ($tahunTerbit as $item)
                                        <div @click="setSelected('{{ $item->id }}', '{{ $item->tahun }}')"
                                            class="px-4 py-2 hover:bg-blue-100 text-sm cursor-pointer">
                                            {{ $item->tahun }}
                                        </div>
                                    @endforeach
                                    <div @click="clearSelected()"
                                        class="px-4 py-2 bg-red-100 hover:bg-red-200 text-sm text-red-700 cursor-pointer">
                                        Reset Pilihan
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- Route Akademik --}}
                        @if (request()->is('unggah-arsip/akademik'))
                            {{-- Tahun Ajaran --}}
                            <div x-data="{
                                                                            open: false,
                                                                            selected: localStorage.getItem('tahun_ajaran_id') || '',
                                                                            selectedName: localStorage.getItem('tahun_ajaran_name') || 'Pilih Tahun Ajaran',
                                                                            setSelected(id, name) {
                                                                                this.selected = id;
                                                                                this.selectedName = name;
                                                                                localStorage.setItem('tahun_ajaran_id', id);
                                                                                localStorage.setItem('tahun_ajaran_name', name);
                                                                                this.open = false;
                                                                            },
                                                                            clearSelected() {
                                                                                this.selected = '';
                                                                                this.selectedName = 'Pilih Tahun Ajaran';
                                                                                localStorage.removeItem('tahun_ajaran_id');
                                                                                localStorage.removeItem('tahun_ajaran_name');
                                                                                this.open = false;
                                                                            }
                                                                        }" class="relative">

                                <label class="block text-sm font-medium text-gray-700 mb-2">Tahun Ajaran</label>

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
                                        <div @click="setSelected('{{ $item->id }}', '{{ $item->ta_nama }}')"
                                            class="px-4 py-2 hover:bg-blue-100 text-sm cursor-pointer">
                                            {{ $item->ta_nama }}
                                        </div>
                                    @endforeach

                                    <!-- Tombol Reset -->
                                    <div @click="clearSelected()"
                                        class="px-4 py-2 bg-red-100 hover:bg-red-200 text-sm text-red-700 cursor-pointer">
                                        Reset Pilihan
                                    </div>
                                </div>
                            </div>



                            {{-- Semester --}}
                            <div x-data="{
                                                    open: false,
                                                    selected: localStorage.getItem('semester_id') || '',
                                                    selectedName: localStorage.getItem('semester_name') || 'Pilih Semester',
                                                    setSelected(id, name) {
                                                        this.selected = id;
                                                        this.selectedName = name;
                                                        localStorage.setItem('semester_id', id);
                                                        localStorage.setItem('semester_name', name);
                                                        this.open = false;
                                                    },
                                                    clearSelected() {
                                                        this.selected = '';
                                                        this.selectedName = 'Pilih Semester';
                                                        localStorage.removeItem('semester_id');
                                                        localStorage.removeItem('semester_name');
                                                        this.open = false;
                                                    }
                                                }" class="relative">

                                <label class="block text-sm font-medium text-gray-700 mb-2">Semester</label>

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
                                        <div @click="setSelected('{{ $item->id }}', '{{ $item->smt_nama }}')"
                                            class="px-4 py-2 hover:bg-blue-100 text-sm cursor-pointer">
                                            {{ $item->smt_nama }}
                                        </div>
                                    @endforeach

                                    <!-- Tombol Reset -->
                                    <div @click="clearSelected()"
                                        class="px-4 py-2 bg-red-100 hover:bg-red-200 text-sm text-red-700 cursor-pointer">
                                        Reset Pilihan
                                    </div>
                                </div>
                            </div>



                            {{-- Periode Wisuda --}}
                            <div x-data="{
                                                                                                                        open: false,
                                                                                                                        selected: localStorage.getItem('periode_wisuda_id') || '',
                                                                                                                        selectedName: localStorage.getItem('periode_wisuda_name') || 'Pilih Periode Wisuda',
                                                                                                                        setSelected(id, name) {
                                                                                                                            this.selected = id;
                                                                                                                            this.selectedName = name;
                                                                                                                            localStorage.setItem('periode_wisuda_id', id);
                                                                                                                            localStorage.setItem('periode_wisuda_name', name);
                                                                                                                            this.open = false;
                                                                                                                        },
                                                                                                                        clearSelected() {
                                                                                                                            this.selected = '';
                                                                                                                            this.selectedName = 'Pilih Periode Wisuda';
                                                                                                                            localStorage.removeItem('periode_wisuda_id');
                                                                                                                            localStorage.removeItem('periode_wisuda_name');
                                                                                                                        }
                                                                                                                    }"
                                class="relative">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Periode Wisuda</label>

                                <!-- Hidden input untuk submit -->
                                <input type="hidden" name="periode_wisuda_id" :value="selected">

                                <!-- Custom dropdown -->
                                <div @click="open = !open"
                                    class="w-full px-4 py-3 border rounded-lg bg-[#FFF9BD] cursor-pointer 
                                                                                                                               focus:ring-2 focus:ring-blue-500 flex justify-between items-center">
                                    <span x-text="selectedName"></span>
                                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7" />
                                    </svg>
                                </div>

                                <!-- Dropdown Options -->
                                <div x-show="open" @click.outside="open = false"
                                    class="absolute z-10 w-full mt-1 bg-[#FFF9BD] border rounded-md shadow-lg 
                                                                                                                               max-h-48 overflow-y-auto" x-transition>
                                    @foreach ($periodeWisuda as $item)
                                        <div @click="setSelected('{{ $item->id }}', '{{ $item->name }}')"
                                            class="px-4 py-2 hover:bg-blue-100 text-sm cursor-pointer">
                                            {{ $item->name }}
                                        </div>
                                    @endforeach

                                    <!-- Tambahkan tombol reset -->
                                    <div @click="clearSelected()"
                                        class="px-4 py-2 bg-red-100 hover:bg-red-200 text-sm text-red-700 cursor-pointer">
                                        Reset Pilihan
                                    </div>
                                </div>
                            </div>

                        @endif

                        @if (request()->is('unggah-arsip/kepegawaian'))
                            <!-- Staff -->
                            <div x-data="{
                                                                                                            open: false,
                                                                                                            selected: '',
                                                                                                            selectedName: 'Pilih Staff',
                                                                                                            search: '',
                                                                                                            staffs: {{ Js::from($namaStaff) }},
                                                                                                            get filteredStaffs() {
                                                                                                                return this.staffs.filter(item =>
                                                                                                                    item.name.toLowerCase().includes(this.search.toLowerCase())
                                                                                                                );
                                                                                                            }
                                                                                                        }"
                                class="relative">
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
                                    <div x-show="filteredStaffs.length === 0" class="px-4 py-2 text-sm text-gray-500">
                                        Staff
                                        tidak ditemukan</div>
                                </div>
                            </div>
                        @endif

                        {{-- Checkbox dengan state persistence --}}
                        <div class="flex justify-start ml-2 items-center">
                            <p class="text-sm text-gray-500">Secara default arsip tidak dapat diunduh. => klik <span
                                    class="underline font-bold">checkbox</span> disamping supaya bisa diunduh.</p>
                        </div>

                        <div class="flex justify-end items-center">
                            <!-- Hidden fallback -->
                            <input type="hidden" name="dapat_diunduh" value="0" id="hidden_dapat_diunduh">

                            <!-- Checkbox utama -->
                            <input id="dapat_diunduh" type="checkbox"
                                class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded-sm focus:ring-blue-500" />

                            <label for="dapat_diunduh" class="ms-2 text-sm font-medium text-gray-900">
                                Dapat diunduh
                            </label>
                        </div>

                        <script>
                            document.addEventListener("DOMContentLoaded", function () {
                                const checkbox = document.getElementById("dapat_diunduh");
                                const hiddenInput = document.getElementById("hidden_dapat_diunduh");

                                // ambil nilai awal dari localStorage, default = 0
                                const savedValue = localStorage.getItem("dapat_diunduh") || "0";
                                checkbox.checked = savedValue === "1";
                                hiddenInput.value = savedValue;

                                // event listener untuk klik checkbox
                                checkbox.addEventListener("change", function () {
                                    const value = checkbox.checked ? "1" : "0";
                                    hiddenInput.value = value;
                                    localStorage.setItem("dapat_diunduh", value);
                                });
                            });
                        </script>



                        {{-- Kategori ID hidden --}}
                        <input type="hidden" name="kategori_id" value="{{ $kategori->id }}">
                    </div>
                </div>

                {{-- Informasi Dasar --}}
                <div class="border-b border-gray-200 pb-8">
                    <h2 class="text-xl font-semibold text-gray-800 mb-6">✏️ Informasi Dasar</h2>


                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Deskripsi --}}
                        <x-form.input type="textarea" name="deskripsi" label="Deskripsi" containerClass="md:col-span-2"
                            placeholder="Masukkan deskripsi arsip" />

                        {{-- No Dokumen (Auto) --}}
                        <div x-data="{ preview: '{{ $autoNoDokumen }}' }">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nomor Dokumen (Auto)</label>
                            <input type="text" x-model="preview" name="no_dokumen" readonly
                                class="w-full px-4 py-3 border border-gray-300 bg-gray-100 rounded-lg text-gray-600 tracking-wider font-mono cursor-not-allowed shadow-sm" />

                            <p class="mt-1 text-xs text-gray-500">Nomor dokumen ini akan disimpan secara otomatis.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Submit --}}
                <div class="flex justify-end">
                    <x-submit-button>
                        Submit Arsip
                    </x-submit-button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            function fileUploader() {
                return {
                    file: null,
                    dragActive: false,
                    uploading: false,
                    progress: 0,

                    init() {
                        this.file = null;
                    },

                    handleFileChange(event) {
                        const file = event.target.files[0];
                        this.startUpload(file);
                    },

                    handleDrop(event) {
                        const file = event.dataTransfer.files[0];
                        this.startUpload(file);
                    },

                    startUpload(file) {
                        this.file = file;
                        this.uploading = true;
                        this.progress = 0;

                        // Simulasi progres upload
                        const interval = setInterval(() => {
                            if (this.progress >= 100) {
                                clearInterval(interval);
                                this.uploading = false;
                            } else {
                                this.progress += 10;
                            }
                        }, 100);
                    }
                }
            }

            function dropdownSelect(fieldName, placeholder) {
                return {
                    open: false,
                    selected: '{{ old('__FIELD__') }}'.replace('__FIELD__', fieldName) || localStorage.getItem(fieldName) || '',
                    selectedName: localStorage.getItem(fieldName + '_name') || placeholder,

                    init() {
                        if (this.selected) {
                            let optionEl = document.querySelector(`select[name='${fieldName}'] option[value='${this.selected}']`);
                            if (optionEl) {
                                this.selectedName = optionEl.textContent;
                                localStorage.setItem(fieldName + '_name', optionEl.textContent);
                            }
                        }
                    },

                    setSelected(id, name) {
                        this.selected = id;
                        this.selectedName = name;
                        localStorage.setItem(fieldName, id);
                        localStorage.setItem(fieldName + '_name', name);
                        this.open = false;
                    },

                    clearSelected() {
                        this.selected = '';
                        this.selectedName = placeholder;
                        localStorage.removeItem(fieldName);
                        localStorage.removeItem(fieldName + '_name');
                        this.open = false;
                    }
                }
            }
        </script>
    @endpush
</x-layouts.app>