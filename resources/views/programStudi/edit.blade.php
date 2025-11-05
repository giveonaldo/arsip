<x-layouts.app :title="'Edit Program Studi'">
    {{-- Notifikasi --}}
    <x-session-alerts />

    {{-- Edit Program Studi --}}
    <section class="flex flex-col items-center max-w-4xl mx-auto font-Inter my-15">
        <div class="flex flex-col w-full">
            <div class="items-start">
                <h1 class="text-3xl font-bold italic">Edit Program Studi</h1>
                <p class="font-light text-[#746F6F] mt-2 mb-6">Form untuk mengedit program studi.</p>
            </div>
            <form action="{{ route('update.programStudi', $programStudi->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-6 gap-6 mb-4">
                    <div class="flex flex-col col-span-2">
                        <x-form-input label="Kode Program Studi" name="dep_code"
                            placeholder="{{ old('dep_code', $programStudi->dep_code) }}" type="text" />
                    </div>
                    <div class="flex flex-col col-span-4">
                        <x-form-input label="Nama Program Studi" name="dep_name"
                            placeholder="{{ old('dep_name', $programStudi->dep_name) }}" type="text" />
                    </div>
                    <div class="col-span-3">
                        <div x-data="{ open: false, selected: '', selectedName: 'Pilih Fakultas' }" class="relative">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Fakultas <span
                                    class="text-red-500">*</span></label>

                            <!-- Hidden select untuk dikirim saat submit -->
                            <select name="fakultas_id" x-model="selected" class="hidden">
                                <option value="">Pilih sub kategori</option>
                                @foreach ($fakultas as $item)
                                                            <option value="{{ $item->id }}" {{ $item->id == $programStudi->fakultas_id ? 'selected'
                                    : '' }}>{{ $item->nama }}</option>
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
                                @foreach ($fakultas as $item)
                                    <div @click="
                                                        selected = '{{ $item->id }}'; 
                                                        selectedName = '{{ $item->nama }}'; 
                                                        open = false" x-init="
                                                        if (selected === '' && {{ $item->id }} == {{ $programStudi->fakultas_id }}) {
                                                        selected = '{{ $item->id }}'; 
                                                        selectedName = '{{ $item->nama }}';}"
                                        class="px-4 py-2 hover:bg-blue-100 text-sm cursor-pointer">
                                        {{ $item->nama }}
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                <x-form-actions :backUrl="route('master.index')">
                    <x-submit-button>
                        Ubah
                    </x-submit-button>
                </x-form-actions>
            </form>
        </div>
    </section>
</x-layouts.app>