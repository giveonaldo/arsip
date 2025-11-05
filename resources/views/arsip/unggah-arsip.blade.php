<x-layouts.app :title="'Unggah Arsip'">
    <div class="flex flex-col pt-10 max-w-4xl min-h-[85vh] mx-auto mt-10">
        <section class="w-full mb-8">
            <h2 class="font-Inter font-bold text-3xl text-[#2D582A] mb-8">Kategori</h2>
            <x-kategori-list :items="$items" basePath="/unggah-arsip" />
        </section>
        <x-footer />
    </div>
</x-layouts.app>