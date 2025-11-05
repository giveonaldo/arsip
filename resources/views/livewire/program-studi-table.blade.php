<section class="flex flex-col items-center max-w-4xl mx-auto font-Inter my-10">
    {{-- Notifikasi --}}
    <x-session-alerts />

    <div class="flex flex-col w-full gap-8">
        <div class="items-start flex flex-col">
            <x-page-header description="Table Program Studi Sistem Arsip FT UMY.">
                Program Studi
            </x-page-header>
            
            <x-create-button href="{{ route('create.programStudi') }}">
                Create
            </x-create-button>
        </div>

        <table class="w-full text-sm text-left rtl:text-right text-gray-500">
            <thead class="text-xs text-black uppercase bg-[#6EFFBB]">
                <tr>
                    <th scope="col" class="px-6 py-3">Code</th>
                    <th scope="col" class="px-6 py-3">Nama</th>
                    <th scope="col" class="px-6 py-3">Fakultas</th>
                    <th scope="col" class="px-6 py-3">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($programStudi as $item)
                <tr class="bg-[#F0F0F0] border-b border-gray-200">
                    <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">{{ $item->dep_code }}</td>
                    <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">{{ $item->dep_name }}</td>
                    <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                        {{ $item->fakultas->nama ?? '-' }}
                    </td>
                    <td class="px-6 py-4 flex gap-2">
                        <a class="hover:underline" href="{{ route('edit.programStudi', $item->id) }}">Edit</a> /
                        <x-delete-master :action="'destroy('.$item->id.')'" />
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-4 text-center">Data tidak ada.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>