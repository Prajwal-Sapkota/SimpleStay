<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SimpleStay - Luxury Hotel')</title>

    {{-- Vite CSS/JS --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>

<body class="bg-[#0D0D0D] text-[#FFD700]">

    <header id="navbar" class="sticky top-0 z-50 bg-transparent text-[#FFD700] shadow-md transition-colors duration-500">
        <div class="max-w-7xl mx-auto relative px-6 py-4 h-20 flex items-center">

            <!-- Logo (Left-most) -->
            <a href="/" class="text-2xl font-bold text-[#FFD700] hover:scale-105 transition-transform duration-300 absolute left-6">
                SimpleStay
            </a>

            <!-- Desktop Menu (Centered) -->
            <nav class="hidden md:flex gap-8 text-lg font-medium absolute left-1/2 transform -translate-x-1/2">
                <a href="/" class="group relative px-2 py-1">
                    Home
                    <span class="absolute left-0 -bottom-1 w-0 h-1 bg-gradient-to-r from-[#FFD700] to-[#FFECB3] transition-all duration-300 group-hover:w-full rounded-full"></span>
                </a>
                <a href="/rooms" class="group relative px-2 py-1">
                    Rooms
                    <span class="absolute left-0 -bottom-1 w-0 h-1 bg-gradient-to-r from-[#FFD700] to-[#FFECB3] transition-all duration-300 group-hover:w-full rounded-full"></span>
                </a>
                <a href="/amenities" class="group relative px-2 py-1">
                    Amenities
                    <span class="absolute left-0 -bottom-1 w-0 h-1 bg-gradient-to-r from-[#FFD700] to-[#FFECB3] transition-all duration-300 group-hover:w-full rounded-full"></span>
                </a>
                <a href="/gallery" class="group relative px-2 py-1">
                    Gallery
                    <span class="absolute left-0 -bottom-1 w-0 h-1 bg-gradient-to-r from-[#FFD700] to-[#FFECB3] transition-all duration-300 group-hover:w-full rounded-full"></span>
                </a>
                <a href="/contact" class="group relative px-2 py-1">
                    Contact
                    <span class="absolute left-0 -bottom-1 w-0 h-1 bg-gradient-to-r from-[#FFD700] to-[#FFECB3] transition-all duration-300 group-hover:w-full rounded-full"></span>
                </a>
            </nav>

            <!-- Mobile Hamburger (Right) -->
            <button id="menuBtn" class="md:hidden text-3xl text-[#FFD700] hover:scale-110 transition-transform duration-300 absolute right-6">
                 <i class="fas fa-bars"></i>
            </button>
        </div>

        <!-- Mobile Menu -->
        <nav id="mobileMenu" class="hidden md:hidden fixed top-20 left-0 w-full bg-black/80 backdrop-blur-md shadow-lg rounded-b-2xl overflow-hidden flex flex-col items-center px-6 py-4 space-y-4 transform -translate-y-4 opacity-0 transition-all duration-300">
            <a href="/" class="w-full text-center py-3 rounded-lg hover:bg-gradient-to-r from-[#FFD700] to-[#FFECB3] hover:text-[#0D0D0D] transition-all duration-300 font-semibold">
                Home
            </a>
            <a href="/rooms" class="w-full text-center py-3 rounded-lg hover:bg-gradient-to-r from-[#FFD700] to-[#FFECB3] hover:text-[#0D0D0D] transition-all duration-300 font-semibold">
                Rooms
            </a>
            <a href="amenities" class="w-full text-center py-3 rounded-lg hover:bg-gradient-to-r from-[#FFD700] to-[#FFECB3] hover:text-[#0D0D0D] transition-all duration-300 font-semibold">
                Amenities
            </a>
            <a href="/gallery" class="w-full text-center py-3 rounded-lg hover:bg-gradient-to-r from-[#FFD700] to-[#FFECB3] hover:text-[#0D0D0D] transition-all duration-300 font-semibold">
                Gallery
            </a>
            <a href="/contact" class="w-full text-center py-3 rounded-lg hover:bg-gradient-to-r from-[#FFD700] to-[#FFECB3] hover:text-[#0D0D0D] transition-all duration-300 font-semibold">
                Contact
            </a>
        </nav>

    </header>
    <!-- Page Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-[#0D0D0D] text-[#FFD700] mt-20 py-10">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-10 px-6">

            <div>
                <h2 class="text-xl font-semibold mb-4">SimpleStay</h2>
                <p class="text-[#FFECB3]">Experience luxury, comfort, and unforgettable moments.</p>
            </div>

            <div>
                <h2 class="text-xl font-semibold mb-4">Quick Links</h2>
                <ul class="space-y-2">
                    <li><a href="/" class="hover:text-[#FFECB3] transition">Home</a></li>
                    <li><a href="/rooms" class="hover:text-[#FFECB3] transition">Rooms</a></li>
                    <li><a href="/amenities" class="hover:text-[#FFECB3] transition">Amenities</a></li>
                    <li><a href="/gallery" class="hover:text-[#FFECB3] transition">Gallery</a></li>
                    <li><a href="/contact" class="hover:text-[#FFECB3] transition">Contact</a></li>
                </ul>
            </div>

            <div>
                <h2 class="text-xl font-semibold mb-4">Contact Us</h2>
                <p class="text-[#FFECB3]"><i class="fas fa-map-marker-alt mr-2"></i>Kathmandu, Nepal</p>
                <p class="text-[#FFECB3]"><i class="fas fa-phone-alt mr-2"></i>+977-9800000000</p>
                <p class="text-[#FFECB3]"><i class="fas fa-envelope mr-2"></i>info@simplestay.com</p>
            </div>

        </div>

        <div class="text-center mt-10 text-[#FFECB3]">
            © 2025 SimpleStay. All Rights Reserved.
        </div>
    </footer>

    <!-- Mobile menu toggle JS -->
    <script>
        const menuBtn = document.getElementById('menuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        const navbar = document.getElementById('navbar');

        menuBtn.addEventListener('click', () => {
            if (mobileMenu.classList.contains('hidden')) {
                mobileMenu.classList.remove('hidden');
                setTimeout(() => {
                    mobileMenu.classList.remove('-translate-y-4', 'opacity-0');
                    mobileMenu.classList.add('translate-y-0', 'opacity-100');
                }, 10);
            } else {
                mobileMenu.classList.add('-translate-y-4', 'opacity-0');
                mobileMenu.classList.remove('translate-y-0', 'opacity-100');
                setTimeout(() => {
                    mobileMenu.classList.add('hidden');
                }, 300); // duration matches transition
            }
        });
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) { // Change 50 to adjust when color triggers
                navbar.classList.remove('bg-transparent');
                navbar.classList.add('bg-black/60', 'backdrop-blur-md'); // Tailwind classes
            } else {
                navbar.classList.add('bg-transparent');
                navbar.classList.remove('bg-black/60', 'backdrop-blur-md');
            }
        });
    </script>

</body>

</html>
