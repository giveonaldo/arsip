<section class="flex flex-col items-center max-w-4xl mx-auto mt-15 font-Inter">

    {{-- Notifikasi --}}
    <x-session-alerts />

    <div class="flex w-full justify-between">
        <div>
            <x-page-header description="Table Semester pada arsip akademik">
                Semester
            </x-page-header>

            {{-- Form Input Semester --}}
            <form wire:submit.prevent="store" class="flex flex-col gap-2 mt-6">
                <x-form-input label="Semester" wire:model="smt_nama" name="smt_nama" placeholder="Gasal" type="text" />
                <x-submit-button class="mt-2 self-end">
                    Submit
                </x-submit-button>
            </form>
        </div>

        {{-- Tabel Semester --}}
        <div class="flex flex-col gap-y-4 w-[60%]">
            <div class="relative overflow-x-auto">
                <table class="w-full text-sm text-left rtl:text-right text-gray-500">
                    <thead class="text-xs text-black uppercase bg-[#6EFFBB]">
                        <tr>
                            <th scope="col" class="px-6 py-3">Semester</th>
                            <th scope="col" class="px-6 py-3">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($semester as $item)
                        <tr class="bg-[#F0F0F0] border-b border-gray-200">
                            <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                                {{ $item->smt_nama }}
                            </td>
                            <td class="px-6 py-4">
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
            </div>
        </div>
    </div>
</section>