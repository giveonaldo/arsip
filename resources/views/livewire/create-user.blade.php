<section class="flex flex-col items-center max-w-4xl mx-auto font-Inter my-15">
    {{-- Notifikasi --}}
    <x-session-alerts />

    <div class="flex flex-col w-full">
        <div class="items-start mb-4">
            <x-page-header description="Menambah Admin untuk sistem arsip.">
                Create Admin Sistem Arsip FT UMY
            </x-page-header>
        </div>

        <form wire:submit="register" class="flex flex-col">
            <div class="grid grid-cols-6 gap-6 mb-4">
                <div class="flex flex-col col-span-3">
                    <x-form-input label="Nama Admin" wire:model="name" name="name" placeholder="Masukan nama Admin baru"
                        type="text" />
                </div>

                <div class="flex flex-col col-span-3">
                    <x-form-input label="Email Admin" wire:model="email" name="email"
                        placeholder="Masukan email Admin baru" type="email" />
                </div>

                <div class="flex flex-col col-span-3">
                    <x-form-input label="Password Admin" wire:model="password" name="password"
                        placeholder="Masukan password Admin baru" type="password" />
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