<x-layouts.app :title="'Create Sub Akreditasi'">
    {{-- Notifikasi --}}
    <x-session-alerts />

    <section class="flex flex-col items-center max-w-4xl mx-auto font-Inter my-15">
        <div class="flex flex-col w-full">
            <div class="items-start mb-4">
                <x-page-header
                    description="Daftar Sub Akreditasi dari table Akreditasi, digunakan pada form Pendukung Akreditasi.">
                    Create Sub Akreditasi Standar
                </x-page-header>
            </div>

            <form action="{{ route('subAkre.store') }}" method="POST" class="flex flex-col">
                @csrf
                <div class="grid grid-cols-6 gap-6 mb-4 items-center">
                    <div class="flex flex-col col-span-1">
                        {{-- Custom Dropdown Component --}}
                        <x-custom-select name="akre_standar_id" label="Standar" :options="$akreStandar"
                            option-label="standar" />
                    </div>

                    <div class="flex flex-col col-span-5">
                        <x-form-input label="Nama" name="sub_standar" placeholder="Visi dan Misi" type="text" />
                    </div>
                </div>
                <x-form-actions :backUrl="route('master.index')">
                    <x-submit-button>
                        Submit
                    </x-submit-button>
                </x-form-actions>
            </form>
        </div>
    </section>
</x-layouts.app>