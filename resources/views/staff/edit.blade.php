<x-layouts.app :title="'Edit Staff'">

    @if (session()->has('success'))
    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show"
        class="fixed top-24 right-4 px-4 py-2 bg-green-600 text-white rounded shadow z-50" x-transition>
        {{ session('success') }}
    </div>
    @endif

    {{-- Create Staff --}}
    <section class="flex flex-col items-center max-w-4xl mx-auto font-Inter my-15">
        <div class="flex flex-col w-full">
            <div class="items-start">
                <h1 class="text-3xl font-bold italic">Edit Dokumentasi Staff</h1>
                <p class="font-light text-[#746F6F] mt-2 mb-6">Tambahkan deskripsi disini..</p>
            </div>
            <form action="{{ route('update.staff', $staff->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="flex flex-col">
                    <label class="mb-2">Nama Staff</label>
                    <input name="name" class="px-4 py-3 border-2 border-gray-300 w-full rounded-lg" type="text"
                        value="{{ old('name', $staff->name) }}" />
                    @error('name')
                    <p class="text-red-600 text-sm ml-2 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <button type="submit"
                    class="bg-[#4B0082] rounded-lg w-fit font-medium text-white px-6 py-2 cursor-pointer hover:bg-blue-700 mt-4 focus:ring-blue-300 mr-4">Submit</button>
                <a href="{{ route('master.index') }}"
                    class="bg-[#820000] rounded-lg w-fit font-medium text-white px-6 py-2.5 cursor-pointer hover:bg-red-700 mt-4 focus:ring-red-300">Cancel</a>
            </form>
        </div>
    </section>
</x-layouts.app>