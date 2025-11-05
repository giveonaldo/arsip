<x-layouts.app :title="'Edit Admin Sistem Arsip FT UMY'">
    {{-- Notifikasi --}}
    @if (session()->has('success'))
    <x-alert type="success" :message="session('success')" />
    @endif

    @if (session()->has('error'))
    <x-alert type="error" :message="session('error')" />
    @endif

    @if (session()->has('warning'))
    <x-alert type="warning" :message="session('warning')" />
    @endif

    <section class="flex flex-col items-center max-w-4xl mx-auto font-Inter my-15">
        <div class="flex flex-col w-full">
            <div class="items-start">
                <h1 class="text-3xl font-bold italic">Edit Admin Sistem Arsip FT UMY</h1>
                <p class="font-light text-[#746F6F] mt-2 mb-6">Update data Admin dibawah ini.</p>
            </div>

            <form action="{{ route('user.edit', $adminUser->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-6 gap-6 mb-4">
                    <div class="flex flex-col col-span-3">
                        <label class="block text-sm font-medium text-[#333] uppercase">Nama</label>
                        <input type='text' name="name" placeholder="Masukan Nama Admin"
                            class="mt-1 block w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            value="{{ old('name', $adminUser->name) }}" />
                        @error('name') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex flex-col col-span-3">
                        <label class="block text-sm font-medium text-[#333] uppercase">Email</label>
                        <input type='email' name="email" placeholder="Masukan Email Admin"
                            class="mt-1 block w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            value="{{ old('email', $adminUser->email) }}" />
                        @error('email') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                    </div>

                    <div class="col-span-3">
                        <label class="block text-sm font-medium text-[#333] uppercase">Password (Opsional)</label>
                        <input type="password" name="password" placeholder="Kosongkan jika tidak diubah"
                            class="mt-1 block w-full border border-gray-300 rounded-md px-4 py-2" />
                        @error('password') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                    </div>

                </div>
                <div class="mt-4">
                    <button type="submit"
                        class="bg-[#386641] cursor-pointer hover:bg-[#2f5736] text-white font-semibold px-6 py-2 rounded-md transition duration-200">
                        Simpan perubahan
                    </button>
                </div>
            </form>
        </div>
    </section>
</x-layouts.app>