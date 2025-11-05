<section class="flex flex-col items-center max-w-4xl mx-auto font-Inter my-10">
    {{-- Notifikasi --}}
    <x-session-alerts />

    <div class="flex flex-col w-full gap-8">
        <div class="items-start flex flex-col">
            <x-page-header description="Daftar Akreditasi pada form di kategori Borang Akreditasi dan Pendukung Akreditasi.">
                Akreditasi
            </x-page-header>

            <x-create-button href="{{ route('create.akreditasi') }}">
                Create
            </x-create-button>
        </div>
        <table class="w-full text-sm text-left rtl:text-right text-gray-500">
            <thead class="text-xs text-black uppercase bg-[#6EFFBB]">
                <tr>
                    <th scope="col" class="px-6 py-3">
                        Standar Akreditasi
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Deskripsi
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Action
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse ($akreStandar as $item)
                <tr class="bg-[#F0F0F0] border-b border-gray-200">
                    <td scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                        {{ $item->standar }}
                    </td>
                    <td scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                        {{ $item->deskripsi ?? '' }}
                    </td>
                    <td class="px-6 py-4 flex gap-2">
                        <a wire:navigate class="hover:underline"
                            href="{{ route('edit.akreditasi', $item->id) }}">Edit</a> /
                        <x-delete-master :action="'delete('.$item->id.')'" />
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="2" class="px-6 py-4 text-center">Data tidak ada.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div>
            {{ $akreStandar->links('vendor.livewire.stay-pagination') }}
        </div>
    </div>
</section>