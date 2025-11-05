<section class="flex flex-col items-center max-w-4xl mx-auto mt-15 font-Inter">
    {{-- Notifikasi --}}
    <x-session-alerts />

    <div class="flex w-full justify-between gap-10">
        <div>
            <x-page-header description="Table Fakultas Sistem Arsip FT UMY">
                Fakultas
            </x-page-header>

            <form wire:submit.prevent="store" class="flex flex-col mt-6">
                <x-form-input label="Nama Fakultas" wire:model="nama" name="nama" placeholder="Fakultas Teknik" type="text" />
                <x-submit-button class="mt-4 self-end">
                    Submit
                </x-submit-button>
            </form>
        </div>

        {{-- Table Fakultas --}}
        <div class="flex flex-col gap-y-4 w-[60%]">
            <div class="relative overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-500">
                    <thead class="text-xs text-black uppercase bg-[#6EFFBB]">
                        <tr>
                            <th scope="col" class="px-6 py-3">Nama</th>
                            <th scope="col" class="px-6 py-3">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($fakultas as $item)
                        <tr class="bg-[#F0F0F0] border-b border-gray-200">
                            <td class="px-6 py-4 font-medium text-gray-900">{{ $item->nama }}</td>
                            <td class="px-6 py-4">
                                <x-delete-master :action="'destroy('.$item->id.')'" />
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="2" class="px-6 py-4 text-center">Data tidak ada.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>