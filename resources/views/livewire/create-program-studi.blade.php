<div>
    {{-- Notifikasi --}}
    <x-session-alerts />

    <section class="flex flex-col items-center max-w-4xl mx-auto font-Inter my-15">
        <div class="flex flex-col w-full">
            <div class="items-start mb-4">
                <x-page-header description="Table Program Studi Sistem Arsip FT UMY.">
                    Create Program Studi
                </x-page-header>
            </div>
            <form action="{{ route('store.programStudi') }}" method="POST" class="flex flex-col">
                @csrf
                <div class="grid grid-cols-6 gap-6 mb-4">
                    <div class="flex flex-col col-span-2">
                        <x-form-input label="Kode Program Studi" name="dep_code" placeholder="TI" type="text" />
                    </div>
                    <div class="flex flex-col col-span-4">
                        <x-form-input label="Nama Program Studi" name="dep_name" placeholder="Teknologi Informasi"
                            type="text" />
                    </div>
                    <div class="col-span-3">
                        {{-- Custom Component Dropdown --}}
                        <x-custom-select name="fakultas_id" label="Pilih Fakultas" :options="$fakultas"
                            option-label="nama" />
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
</div>