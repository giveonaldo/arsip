<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600&display=swap" rel="stylesheet" />
    <link rel="icon" type="image/x-icon" href="{{ asset('images/favicon/favicon.ico') }}">
    <title>
        {{ $title ?? (request()->routeIs('login') ? 'Login' : 'Sistem Arsip FT UMY') }}
    </title>
    @vite('resources/css/app.css')
    @livewireStyles
    @vite('resources/js/app.js')
</head>

<body class="bg-gradient-to-br from-blue-50 to-purple-100 min-h-screen flex items-center justify-center p-4">
    <div class="container mx-auto max-w-6xl">
        <div class="grid lg:grid-cols-2 gap-8 items-center">
            <!-- Left Content Section -->
            <div class="text-center lg:text-left space-y-8">
                <!-- Main Heading -->
                <h1 class="text-4xl lg:text-5xl font-bold text-gray-800 mb-4">
                    Maintenance!
                </h1>
                
                <!-- Description -->
                <p class="text-gray-600 text-lg mb-8">
                    Kita sedang melakukan peningkatan pada situs Arsip ISO FT UMY. Berikut beberapa peningkatan yang kami lakukan:
                    <ul class="list-disc list-inside mt-4 space-y-2">
                        <li>Group Upload pada form input</li>
                        
                    </ul>
                </p>
                
                <!-- Social Media Section -->
                <div class="space-y-2">
                    <h3 class="text-lg font-medium text-gray-700">Jika masih terdapat kendala, silahkan hubungi nomor dibawah ini!</h3>
                    <p class="text-md text-gray-700">082241937264 <a href="https://wa.link/ghd52s" class="text-blue-600 hover:underline" target="_blank">(Available on WhatsApp)</a></p>
                </div>

                {{-- Jam Kerja Developer --}}
                <div class="space-y-2">
                    <h3 class="text-lg font-medium text-gray-700">Jam kerja Developer</h3>
                    <p class="text-md text-gray-700">Senin - Jumat : 09.00AM - 17.00PM</p>
                </div>
            </div>
            
            <!-- Right Robot Illustration Section -->
            <div class="flex justify-center lg:justify-end">
                <div class="relative">
                    <!-- Robot SVG Illustration -->
                    <svg width="300" height="400" viewBox="0 0 300 400" class="drop-shadow-lg">
                        <!-- Background circle -->
                        <circle cx="150" cy="200" r="140" fill="#E0E7FF" opacity="0.3"/>
                        
                        <!-- Robot Body -->
                        <rect x="100" y="180" width="100" height="120" rx="10" fill="#6B7280" stroke="#4B5563" stroke-width="2"/>
                        
                        <!-- Robot Head -->
                        <rect x="110" y="120" width="80" height="80" rx="15" fill="#6B7280" stroke="#4B5563" stroke-width="2"/>
                        
                        <!-- Antenna -->
                        <line x1="150" y1="120" x2="150" y2="100" stroke="#4B5563" stroke-width="3"/>
                        <circle cx="150" cy="95" r="5" fill="#F59E0B"/>
                        
                        <!-- Eyes -->
                        <rect x="125" y="140" width="15" height="8" rx="4" fill="#F59E0B"/>
                        <rect x="160" y="140" width="15" height="8" rx="4" fill="#F59E0B"/>
                        
                        <!-- Chest Panel -->
                        <rect x="120" y="200" width="60" height="40" rx="5" fill="#4B5563"/>
                        <line x1="130" y1="210" x2="170" y2="210" stroke="#F59E0B" stroke-width="2"/>
                        <line x1="130" y1="220" x2="170" y2="220" stroke="#F59E0B" stroke-width="2"/>
                        <line x1="130" y1="230" x2="170" y2="230" stroke="#F59E0B" stroke-width="2"/>
                        
                        <!-- Arms -->
                        <rect x="60" y="190" width="40" height="15" rx="7" fill="#6B7280" stroke="#4B5563" stroke-width="2"/>
                        <rect x="200" y="190" width="40" height="15" rx="7" fill="#6B7280" stroke="#4B5563" stroke-width="2"/>
                        
                        <!-- Hands -->
                        <circle cx="50" cy="197" r="12" fill="#4B5563" stroke="#374151" stroke-width="2"/>
                        <circle cx="250" cy="197" r="12" fill="#4B5563" stroke="#374151" stroke-width="2"/>
                        
                        <!-- Legs -->
                        <rect x="115" y="300" width="20" height="60" rx="10" fill="#6B7280" stroke="#4B5563" stroke-width="2"/>
                        <rect x="165" y="300" width="20" height="60" rx="10" fill="#6B7280" stroke="#4B5563" stroke-width="2"/>
                        
                        <!-- Feet -->
                        <ellipse cx="125" cy="375" rx="20" ry="8" fill="#374151"/>
                        <ellipse cx="175" cy="375" rx="20" ry="8" fill="#374151"/>
                        
                        <!-- Connection wires -->
                        <path d="M 50 197 Q 30 220 40 250 Q 50 280 80 300" stroke="#4B5563" stroke-width="2" fill="none"/>
                        <path d="M 250 197 Q 270 220 260 250 Q 250 280 220 300" stroke="#4B5563" stroke-width="2" fill="none"/>
                        
                        <!-- Floating elements -->
                        <circle cx="80" cy="150" r="3" fill="#F59E0B" opacity="0.7">
                            <animate attributeName="cy" values="150;140;150" dur="2s" repeatCount="indefinite"/>
                        </circle>
                        <circle cx="220" cy="160" r="2" fill="#F59E0B" opacity="0.5">
                            <animate attributeName="cy" values="160;150;160" dur="1.5s" repeatCount="indefinite"/>
                        </circle>
                        <circle cx="90" cy="320" r="2.5" fill="#F59E0B" opacity="0.6">
                            <animate attributeName="cy" values="320;310;320" dur="2.5s" repeatCount="indefinite"/>
                        </circle>
                    </svg>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Optional: Add some floating animation elements -->
    <div class="fixed inset-0 pointer-events-none overflow-hidden">
        <div class="absolute top-20 left-10 w-2 h-2 bg-blue-400 rounded-full opacity-30 animate-pulse"></div>
        <div class="absolute top-40 right-20 w-1 h-1 bg-purple-400 rounded-full opacity-40 animate-bounce"></div>
        <div class="absolute bottom-32 left-20 w-1.5 h-1.5 bg-pink-400 rounded-full opacity-25 animate-pulse"></div>
        <div class="absolute bottom-40 right-10 w-2 h-2 bg-yellow-400 rounded-full opacity-35 animate-bounce"></div>
    </div>
    @livewireScripts
</body>

</html>