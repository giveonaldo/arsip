<x-layouts.app :title="'Create Staff'">
    {{-- Notifikasi --}}
    <x-session-alerts />

    <section class="flex flex-col items-center max-w-4xl mx-auto font-Inter my-15">
        <div class="flex flex-col w-full">
            <div class="items-start mb-4">
                <x-page-header description="Menambah Staff untuk table kepegawaian.">
                    Create Dokumentasi Staff
                </x-page-header>
            </div>
            <form action="{{ route('store.staff') }}" method="POST" class="flex flex-col">
                @csrf
                <div class="flex flex-col mb-4">
                    <x-form-input label="Nama Staff" name="name" placeholder="Dr. Ir. Gunawan Budiyanto, M.P."
                        type="text" />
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