<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Login' }}</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('images/favicon/favicon.ico') }}">
    {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body>
    <div class="min-h-screen relative flex flex-col items-center justify-center bg-gray-50 p-4">
        <div class="w-full max-w-md bg-white rounded-lg shadow-md p-8">

            {{-- Loading Overlay --}}
            {{-- <div id="loading-overlay" class="loading-overlay">
                <div class="flex items-center space-x-2 text-sm text-gray-600 font-medium">
                    <svg class="animate-spin h-6 w-6 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                        </circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                    </svg>
                    <span>Logging in...</span>
                </div>
            </div> --}}

            {{-- Header with logo --}}
            <div class="flex items-center mb-8 gap-4">
                <img src="{{ asset('images/logo-umy.png') }}" alt='Logo' width="60" height="60" />
                <h1 class='text-2xl font-extrabold text-[#705555]'>
                    <span class="block">SI ARSIP ISO <br />FT UMY</span>
                </h1>
            </div>

            <form method="POST" action="{{ route('login.post') }}" class="space-y-6" id="loginForm">
                @csrf

                @if ($errors->has('error'))
                    <div class="flex items-center p-4 mb-4 text-sm text-red-800 border border-red-300 rounded-lg bg-red-50"
                        role="alert">
                        <svg class="shrink-0 inline w-4 h-4 me-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                            fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z" />
                        </svg>
                        <span class="sr-only">Info</span>
                        <div>
                            {{ $errors->first('error') }}
                        </div>
                    </div>
                @endif

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                        class="shadow appearance-none border rounded w-full py-2 px-3">
                    @error('email')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4 relative">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="password">Password</label>

                    <input id="password" type="password" name="password"
                        class="shadow appearance-none border rounded w-full py-2 px-3 pr-10">

                    <!-- Toggle button (eye icon) -->
                    <button type="button" id="togglePassword"
                        class="absolute right-3 top-10 text-gray-500 hover:text-gray-700 focus:outline-none">
                        <!-- default: eye closed -->
                        <svg id="eyeClosed" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hidden"
                            viewBox="0 -960 960 960" fill="#3b3535ff">
                            <path
                                d="m644-428-58-58q9-47-27-88t-93-32l-58-58q17-8 34.5-12t37.5-4q75 0 127.5 52.5T660-500q0 20-4 37.5T644-428Zm128 126-58-56q38-29 67.5-63.5T832-500q-50-101-143.5-160.5T480-720q-29 0-57 4t-55 12l-62-62q41-17 84-25.5t90-8.5q151 0 269 83.5T920-500q-23 59-60.5 109.5T772-302Zm20 246L624-222q-35 11-70.5 16.5T480-200q-151 0-269-83.5T40-500q21-53 53-98.5t73-81.5L56-792l56-56 736 736-56 56ZM222-624q-29 26-53 57t-41 67q50 101 143.5 160.5T480-280q20 0 39-2.5t39-5.5l-36-38q-11 3-21 4.5t-21 1.5q-75 0-127.5-52.5T300-500q0-11 1.5-21t4.5-21l-84-82Zm319 93Zm-151 75Z" />
                        </svg>
                        <!-- hidden eye open -->
                        <svg id="eyeOpen" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 
               8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 
               7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>

                    </button>

                    @error('password')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit"
                    class="w-full mt-4 bg-[#F4C326] font-bold text-white py-2 px-4 rounded-md hover:text-[#705555] focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                    Login
                </button>
            </form>

            {{-- Footer --}}
            <div class="mt-8 pt-4 border-t border-gray-200 text-center text-sm text-gray-500">
                ©{{ $currentYear }} - Fakultas Teknik Universitas Muhammadiyah Yogyakarta
            </div>
        </div>
    </div>

    <script>
        // document.addEventListener("DOMContentLoaded", function () {
        //     const loginForm = document.getElementById("loginForm");
        //     if (loginForm) {
        //         loginForm.addEventListener("submit", function () {
        //             document.getElementById("loading-overlay").dataset.active = "true";
        //         });
        //     }

        //     const passwordInput = document.getElementById("password");
        //     const toggleBtn = document.getElementById("togglePassword");
        //     const eyeClosed = document.getElementById("eyeClosed");
        //     const eyeOpen = document.getElementById("eyeOpen");

        //     if (toggleBtn) {
        //         toggleBtn.addEventListener("click", () => {
        //             const isPassword = passwordInput.type === "password";
        //             passwordInput.type = isPassword ? "text" : "password";

        //             eyeClosed.classList.toggle("hidden", !isPassword);
        //             eyeOpen.classList.toggle("hidden", isPassword);
        //         });
        //     }
        // });
    </script>
</body>

</html>