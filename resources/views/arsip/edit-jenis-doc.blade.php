<x-layouts.app :title="'Edit Jenis Dokumen'">
    <section class="flex flex-col items-center max-w-4xl mx-auto font-Inter my-15">
        <div class="flex flex-col w-full">
            <div class="items-start">
                <h1 class="text-3xl font-bold italic">Create Jenis Dokumen</h1>
                <p class="font-light text-[#746F6F] mt-2 mb-6">Edit Jenis Dokumen Sistem Arsip FT UMY</p>
            </div>

            {{-- Notifikasi --}}
            @if (session()->has('success'))
            <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show"
                class="fixed top-24 right-4 px-4 py-2 bg-green-600 text-white rounded shadow z-50" x-transition>
                {{ session('success') }}
            </div>
            @endif

            <form action="{{ route('update.subKategori', $jenisDoc->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-6 gap-6 mb-4">
                    <div class="flex flex-col col-span-3">
                        <label class="block text-sm font-medium text-[#333] uppercase">jenis dokumen</label>
                        <input type='text' name="name" placeholder="Nilai mata kuliah"
                            class="mt-1 block w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            value="{{ old('name', $jenisDoc->name) }}" />
                        @error('name') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex flex-col col-span-3">
                        <label class="block text-sm font-medium text-[#333] uppercase">slug</label>
                        <input type='text' name="slug" placeholder="nilai-mata-kuliah"
                            class="mt-1 block w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" 
                            value="{{ old('slug', $jenisDoc->slug) }}"/>
                        @error('email') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex flex-col col-span-3">
                        <div x-data="{ open: false, selected: '', selectedName: 'Pilih Kategori' }"
                            class="relative">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Kategori <span
                                    class="text-red-500">*</span></label>

                            <!-- Hidden select untuk dikirim saat submit -->
                            <select name="kategori_id" x-model="selected" class="hidden">
                                <option value="">Pilih kategori</option>
                                @foreach ($kategori as $item)
                                <option value="{{ $item->id }}" {{ $item->id == $jenisDoc->kategori_id ? 'selected'
                                    : '' }}>{{ $item->name }}</option>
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
                                @foreach ($kategori as $item)
                                <div @click="
                                    selected = '{{ $item->id }}'; 
                                    selectedName = '{{ $item->name }}'; 
                                    open = false"
                                    x-init="
                                        if (selected === '' && {{ $item->id }} == {{ $jenisDoc->kategori_id }}) {
                                        selected = '{{ $item->id }}'; 
                                        selectedName = '{{ $item->name }}';}"
                                    class="px-4 py-2 hover:bg-blue-100 text-sm cursor-pointer">
                                    {{ $item->name }}
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                </div>
                <div class="mt-6">
                    <button type="submit"
                        class="bg-[#386641] cursor-pointer hover:bg-[#2f5736] text-white font-semibold px-6 py-2 rounded-md transition duration-200">
                        Submit
                    </button>
                </div>
            </form>
        </div>
    </section>
</x-layouts.app>