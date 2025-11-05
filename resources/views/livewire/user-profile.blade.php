<div class="min-h-screen py-8 px-4 bg-[#d7ffd5]">
    {{-- Notifikasi --}}
    @if (session()->has('success'))
    <x-alert type="success" :message="session('success')" />
    @endif

    @if (session()->has('error'))
    <x-alert type="error" :message="session('error')" />
    @endif

    @if (session()->has('warning'))
    <x-alert type="warning" :message="session('warning')" />
    @endif

    <div class="max-w-4xl mx-auto">
        <form action="{{ route('user.edit', $id) }}" method="POST" class="rounded-lg shadow-lg p-8 bg-[##F4C326]">
            @csrf
            @method('PUT')
            <div class="space-y-12">
                {{-- Profile Section --}}
                <div class="border-b pb-12 border-[#705555]">
                    <h2 class="text-base font-semibold text-[#705555]">Profile Settings</h2>
                    <p class="mt-1 text-sm text-[#705555] opacity-80">
                        Profile Admin Sistem Arsip FT UMY
                    </p>

                    <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
                        {{-- Name Field --}}
                        <div class="sm:col-span-4">
                            <label class="block text-sm font-medium text-[#705555]">Full Name</label>
                            <div class="mt-2">
                                <input id="name" type="text" name="name"
                                    class="block w-full bg-[#d7ffd5] text-[#705555] border border-solid border-[#5D835A] rounded-md px-3 py-2 text-base"
                                    value="{{ old('name', $name) }}"/>
                            </div>
                            @error('name')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Email Field --}}
                        <div class="sm:col-span-4">
                            <label class="block text-sm font-medium text-[#705555]">Email Address</label>
                            <div class="mt-2">
                                <input id="email" type="email" name="email"
                                    class="block w-full bg-[#d7ffd5] text-[#705555] border border-solid border-[#5D835A] rounded-md px-3 py-2 text-base"
                                    value="{{ old('email', $email) }}" />
                            </div>
                            @error('email')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Password Field --}}
                        <div class="sm:col-span-4">
                            <label class="block text-sm font-medium text-[#705555]">New Password</label>
                            <div class="relative mt-2">
                                <input id="password" type="password" name="password"
                                    class="block w-full rounded-md px-3 py-2 pr-12 text-base outline-2 -outline-offset-1 focus:outline-2 focus:-outline-offset-2 transition-all"
                                    style="background-color: #d7ffd5; color: #705555; border: 1px solid #5D835A; outline: none;"
                                    placeholder="Enter your password" />
                                <button type="button" id="toggle-button"
                                    class="absolute text-[#705555] right-3 top-1/2 transform -translate-y-1/2 text-sm font-medium hover:opacity-80 transition-opacity">
                                    <span id="open">show</span>
                                    <span id="closed" class="hidden">hide</span>
                                </button>
                            </div>
                            @error('password')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                            <p class="mt-2 text-xs text-[#705555] opacity-70">
                                Use a strong password with at least 8 characters.
                            </p>

                            <script>
                                document.addEventListener('DOMContentLoaded', function () {
                                    const toggleBtn = document.getElementById('toggle-button');
                                    const passwordInput = document.getElementById('password');
                                    const open = document.getElementById('open');
                                    const closed = document.getElementById('closed');

                                    toggleBtn.addEventListener('click', function () {
                                        const isPassword = passwordInput.type === 'password';
                                        passwordInput.type = isPassword ? 'text' : 'password';
                                        open.classList.toggle('hidden', !isPassword);
                                        closed.classList.toggle('hidden', isPassword);
                                    });
                                });
                            </script>
                        </div>
                    </div>
                </div>

                {{-- Current Values Preview --}}
                <div class="border-b pb-12 border-[#705555]">
                    <h3 class="text-base font-semibold text-[#705555]">
                        Current Information
                    </h3>
                    <p class="mt-1 text-sm text-[#705555] opacity-80">
                        Review your current profile information below.
                    </p>

                    <div class="mt-6 p-4 rounded-lg bg-[#d7ffd5]">
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                            <div>
                                <dt class="text-sm font-medium text-[#705555]">Name:</dt>
                                <dd class="mt-1 text-sm text-[#705555] opacity-80">
                                    @if ($name ?? false)
                                    {{ $name }}
                                    @else
                                    Not set
                                    @endif
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-[#705555]">Email:</dt>
                                <dd class="mt-1 text-sm text-[#705555] opacity-80">
                                    @if ($email ?? false)
                                    {{ $email }}
                                    @else
                                    Not set
                                    @endif
                                </dd>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Action Button --}}
            <div class="mt-6 flex items-center justify-end gap-6">
                <button type="button"
                    class="text-sm cursor-pointer hover:underline font-semibold hover:opacity-80 transition-opacity text-[#705555]">
                    Cancel
                </button>
                <button type="submit"
                    class="rounded-md cursor-pointer bg-[#386641] px-4 py-2 text-sm font-semibold text-[#FAF9EE] shadow-sm hover:shadow-lg hover:opacity-90 transition-all focus:outline-none focus:ring-4">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>