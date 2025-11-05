<x-layouts.app :title="'Create Jenis Dokumen'">
    {{-- Notifikasi --}}
    <x-session-alerts />

    <section class="flex flex-col items-center max-w-4xl mx-auto font-Inter my-15">
        <div class="flex flex-col w-full">
            <div class="items-start mb-4">
                <x-page-header description="Create Jenis Dokumen pada form unggah arsip.">
                    Create Jenis Dokumen
                </x-page-header>
            </div>

            <form action="{{ route('store.subKategori') }}" method="POST" class="flex flex-col">
                @csrf
                <div class="flex flex-col gap-6">
                    <div class="flex flex-col col-span-3">
                        <x-form-input label="jenis dokumen" name="name" placeholder="Nilai Mata Kuliah"
                        type="text" />
                    </div>

                    <div class="flex flex-col">
                        {{-- Custom Dropdown Component --}}
                        <x-custom-select name="kategori_id" label="Kategori" :options="$kategori"
                            option-label="name" />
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