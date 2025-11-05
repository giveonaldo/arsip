<nav class="bg-[#2D582A] shadow-md h-20 flex items-center">
    <div class="mx-auto px-4 w-full max-w-7xl">
        <div class="flex justify-between items-center">
            {{-- Left - Logo --}}
            <a wire:navigate id="tooltipLogo" href="{{ route('home') }}"
                class="relative flex items-center gap-4 hover:opacity-80 transition-opacity">
                <img src="{{ asset('images/logo-umy.png') }}" alt="Logo" class="w-[55px] h-[55px]" />
                <h1 class="text-lg font-bold text-white">
                    <span class="block font-black leading-tight">SI ARSIP ISO <br />FT UMY</span>
                </h1>
            </a>

            {{-- Center - Nav Links --}}
            <div class="hidden md:flex items-center space-x-8 font-black">
                @php $path = request()->path(); @endphp

                <a href="{{ route('unggah-arsip') }}"
                    class="font-Inter tracking-wider text-white py-3 px-8 hover:bg-[#F4C326] hover:text-[#705555] {{ request()->is('unggah-arsip*') ? 'bg-[#F4C326] text-[#705555]' : 'bg-[#5D835A]' }}">
                    Unggah Arsip
                </a>

                <a href="{{ route('daftar-arsip') }}"
                    class="font-Inter tracking-wider text-white py-3 px-8 hover:bg-[#F4C326] hover:text-[#705555] {{ $path === 'daftar-arsip' ? 'bg-[#F4C326] text-[#705555]' : 'bg-[#5D835A]' }}">
                    Daftar Arsip
                </a>

                <a href="{{ route('master.index') }}"
                    class="font-Inter tracking-wider text-white py-3 px-8 hover:bg-[#F4C326] hover:text-[#705555] {{ $path === 'master-table' ? 'bg-[#F4C326] text-[#705555]' : 'bg-[#5D835A]' }}">
                    Master Table
                </a>
            </div>

            {{-- Right - Profile Dropdown --}}
            <div id="tooltip" class="relative" x-data="{ open: false }" @click.outside="open = false">
                <button @click="open = !open" type="button"
                    class="relative flex rounded-full bg-gray-800 cursor-pointer text-sm focus:ring-2 focus:ring-[#F4C326] focus:ring-offset-2 focus:ring-offset-[#5D835A]">
                    <span class="sr-only">Open user menu</span>
                    <img class="h-10 w-10 rounded-full" src="{{ asset('images/profile.png') }}" alt="User Profile">
                </button>

                <div x-show="open" x-transition
                    class="absolute right-0 top-12 z-10 w-48 origin-top-right rounded-md bg-white py-1 shadow-lg ring-1 ring-black/5 focus:outline-none"
                    @click.away="open = false" x-cloak>
                    @if (!request()->routeIs('user.profile'))
                        <a wire:navigate href="{{ route('user.profile') }}"
                            class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profile</a>
                    @endif
                    <a href="{{ route('maintenance') }}"
                        class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Maintenance</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            Sign out
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>


    <script>

        // Logo
        const a = document.getElementById('tooltipLogo');

        const text = "Sistem Arsip FT UMY"

        const tooltip = document.createElement('div');
        tooltip.innerText = text;
        tooltip.className = `
                absolute bg-gray-800 text-white text-sm rounded px-2 py-1
                top-17 left-1/2 transform -translate-x-1/2 whitespace-nowrap shadow-lg
                opacity-0 scale-95 transition-all duration-300 ease-out pointer-events-none
                `

        a.appendChild(tooltip);

        a.addEventListener('mouseover', () => {
            tooltip.classList.remove('opacity-0', 'scale-95');
            tooltip.classList.add('opacity-100', 'scale-100');
        })

        a.addEventListener('mouseleave', () => {
            tooltip.classList.remove('opacity-100', 'scale-100');
            tooltip.classList.add('opacity-0', 'scale-95');
        })

        // Profile
        const btn = document.getElementById('tooltip');

        const text2 = "Profile page"

        const tip = document.createElement('div');
        tip.innerText = text2;
        tip.className = `
                absolute bg-gray-800 text-white text-sm rounded px-2 py-1
                top-16 left-1/2 transform -translate-x-1/2 whitespace-nowrap shadow-lg
                opacity-0 scale-95 transition-all duration-300 ease-out pointer-events-none
                `

        btn.appendChild(tip);

        btn.addEventListener('mouseover', () => {
            tip.classList.remove('opacity-0', 'scale-95');
            tip.classList.add('opacity-100', 'scale-100');
        })

        btn.addEventListener('mouseleave', () => {
            tip.classList.remove('opacity-100', 'scale-100');
            tip.classList.add('opacity-0', 'scale-95');
        })
    </script>
</nav>