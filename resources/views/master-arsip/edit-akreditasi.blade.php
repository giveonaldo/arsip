<x-layouts.app :title="'Edit Akreditasi'">
    <section class="flex flex-col items-center max-w-4xl mx-auto font-Inter my-15">
        <div class="flex flex-col w-full">

            @if (session()->has('success'))
            <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show"
                class="fixed top-24 right-4 px-4 py-2 bg-green-600 text-white rounded shadow z-50" x-transition>
                {{ session('success') }}
            </div>
            @endif

            <div class="items-start">
                <h1 class="text-3xl font-bold italic">Edit Akreditasi Standar</h1>
                <p class="font-light text-[#746F6F] mt-2 mb-6">Edit Akreditasi Standar Sistem Arsip FT UMY</p>
            </div>

            <form action="{{ route('update.akreditasi', $akreStandar->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-6 gap-6 mb-4">
                    <div class="flex flex-col col-span-1">
                        <label class="block text-sm font-medium text-[#333] uppercase">Standar</label>
                        <input type='number' name="standar" placeholder="1"
                            class="mt-1 block w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            value="{{ old('standar', $akreStandar->standar) }}" />
                        @error('standar') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex flex-col col-span-5">
                        <label class="block text-sm font-medium text-[#333] uppercase">deskripsi</label>
                        <input type='text' name="deskripsi" placeholder="Visi dan Misi Univ"
                            class="mt-1 block w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            value="{{ old('deskripsi', $akreStandar->deskripsi) }}" />
                        @error('deskripsi') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                    </div>

                </div>
                <div class="mt-6 flex gap-x-4 items-center">
                    <button type="submit"
                        class="bg-[#386641] h-fit w-fit cursor-pointer hover:bg-[#2f5736] text-white font-semibold px-6 py-2 rounded-md transition duration-200">
                        Submit
                    </button>
                    <a href="{{ route('master.index') }}"
                        class="bg-[#820000] rounded-lg h-fit w-fit font-medium text-white px-6 py-2 cursor-pointer hover:bg-red-700 focus:ring-red-300">Cancel</a>
                </div>
            </form>
        </div>
    </section>
</x-layouts.app>