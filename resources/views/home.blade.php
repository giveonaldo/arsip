<x-layouts.app :title="'Sistem Arsip Fakultas Teknik TI UMY'">
    <div class="flex flex-col pt-10 max-w-4xl h-[90vh] mx-auto" x-data="{ open: false, showModal: false }">
        <div class="border-b border-slate-200" x-data="{ open: false }">
            <button @click="open = !open"
                class="w-full flex cursor-pointer justify-between items-center py-5 text-slate-800">
                <span class="text-[#8e731a]">Deskripsi</span>
                <span class="text-[#8e731a] transition-transform duration-300" :class="{ 'rotate-45': open }">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="w-4 h-4">
                        <path
                            d="M8.75 3.75a.75.75 0 0 0-1.5 0v3.5h-3.5a.75.75 0 0 0 0 1.5h3.5v3.5a.75.75 0 0 0 1.5 0v-3.5h3.5a.75.75 0 0 0 0-1.5h-3.5v-3.5Z" />
                    </svg>
                </span>
            </button>
            <div x-show="open" x-collapse.duration.300ms>
                <div class="pb-5 text-sm text-slate-500">
                    Sistem Informasi Arsip ISO Fakultas Teknik UMY adalah Aplikasi Pengarsipan dokumen-dokumen milik
                    fakultas teknik dan program studi di bawahnya.<br /> Arsip yang diunggah ke aplikasi ini terdiri
                    dari:
                    <div class="flex justify-between max-w-xl ml-8 mt-4">
                        <div class="list-decimal space-y-1">
                            <p>1. Arsip Akademik</p>
                            <p>2. SK dan Peraturan</p>
                            <p>3. Kepegawaian</p>
                            <p>4. Kemahasiswaan</p>
                        </div>
                        <div class="list-decimal space-y-1">
                            <p>5. Keuangan</p>
                            <p>6. Sarana Pra Sarana</p>
                            <p>7. Alumni</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <x-footer />
    </div>
</x-layouts.app>