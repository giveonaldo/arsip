<x-layouts.app :title="'Create Standar Akreditasi'">
    {{-- Notifikasi --}}
    <x-session-alerts />

    <section class="flex flex-col items-center max-w-4xl mx-auto font-Inter my-15">
        <div class="flex flex-col w-full">
            <div class="items-start mb-4">
                <x-page-header description="Create Akreditasi Standar Sistem Arsip FT UMY.">
                    Create Akreditasi Standar
                </x-page-header>
            </div>

            <form action="{{ route('store.akreditasi') }}" method="POST" class="flex flex-col">
                @csrf
                <div class="grid grid-cols-6 gap-6 mb-4">
                    <div class="flex flex-col col-span-1">
                        <x-form-input label="Standar" name="standar" placeholder="1"
                        type="number" />
                    </div>

                    <div class="flex flex-col col-span-5">
                        <x-form-input label="Deskripsi" name="deskripsi" placeholder="Visi, Misi, Tujuan dan Sasaran..."
                        type="text" />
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