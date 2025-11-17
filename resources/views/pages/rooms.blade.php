@extends('layouts.app')

@section('title', 'Rooms - SimpleStay')

@section('content')

<!-- Hero Section -->
<section class="grid md:grid-cols-2 h-[75vh] overflow-hidden">

    <!-- Left: Image -->
    <div class="relative p-6 md:p-10 group">
        <div class="relative h-full rounded-3xl overflow-hidden shadow-[0_0_25px_rgba(0,0,0,0.6)]
                border border-white/10 transform rotate-6 transition-transform duration-700
                group-hover:rotate-0 group-hover:scale-105">

            <img src="/images/roomimg0.jpg"
                alt="Rooms"
                class="absolute inset-0 w-full h-full object-cover brightness-75 transition-transform duration-700">

            <!-- Soft gradient overlay -->
            <div class="absolute inset-0 bg-gradient-to-br from-black/20 to-black/10
                    opacity-0 group-hover:opacity-40 transition-opacity duration-700"></div>
        </div>
    </div>

    <!-- Right: Content -->
    <div class="flex flex-col justify-center px-10 md:px-16
                bg-gradient-to-br">

        <h1 class="text-5xl md:text-6xl font-extrabold text-[#FFD700] leading-tight drop-shadow-2xl">
            Luxurious Rooms
        </h1>

        <p class="mt-4 text-lg md:text-xl text-[#FFECB3] max-w-md opacity-90">
            Experience the perfect blend of comfort and elegance in our premium rooms crafted for your ideal stay.
        </p>

        <!-- Improved Explore Button -->
        <a href="#rooms"
            class="mt-6 inline-block px-10 py-3 rounded-full font-bold text-black
                  bg-gradient-to-r from-[#FFD700] to-[#FFECB3]
                  border border-[#FFE066] shadow-lg
                  hover:shadow-[0_0_25px_#FFD700] hover:scale-110
                  relative overflow-hidden transition-all duration-300">

            <!-- Ripple highlight -->
            <span class="absolute inset-0 bg-white/30 opacity-0 group-hover:opacity-20
                          transition opacity duration-300"></span>

            Explore Rooms
        </a>

    </div>

</section>


<!-- Rooms List -->
<section id="rooms" class="max-w-7xl mx-auto px-6 py-20 space-y-20">

    @foreach([
    [
    'title' => 'Deluxe Suite',
    'desc' => 'Spacious suite with king-size bed, city view, and luxury amenities.',
    'price' => '$120 / night',
    'image' => '/images/room1.jpg',
    ],
    [
    'title' => 'Premium Room',
    'desc' => 'Comfortable premium room featuring elegant interiors and modern facilities.',
    'price' => '$90 / night',
    'image' => '/images/room2.jpg',
    ],
    [
    'title' => 'Family Suite',
    'desc' => 'A large family room with premium comfort and extra bedding.',
    'price' => '$150 / night',
    'image' => '/images/room3.jpg',
    ],
    ] as $room)

    <div class="grid md:grid-cols-2 gap-12 items-center group">

        <!-- Room Image -->
        <div class="relative rounded-3xl overflow-hidden shadow-2xl">

            <div class="absolute inset-0 bg-black/30 opacity-0
                        group-hover:opacity-40 transition-all duration-500"></div>

            <img src="{{ $room['image'] }}"
                alt="{{ $room['title'] }}"
                class="w-full h-80 object-cover transform
                        group-hover:scale-110 transition-all duration-700">
        </div>

        <!-- Room Info -->
        <div class="p-8 rounded-3xl bg-white/10 backdrop-blur-xl border border-white/20
                    shadow-xl space-y-6 hover:bg-white/20 transition-all duration-300">

            <h2 class="text-4xl font-extrabold text-[#FFD700] tracking-wide
                       group-hover:translate-x-2 transition-all duration-300">
                {{ $room['title'] }}
            </h2>

            <p class="text-[#FFECB3] text-lg leading-relaxed">
                {{ $room['desc'] }}
            </p>

            <p class="text-2xl font-bold text-white tracking-wide">
                {{ $room['price'] }}
            </p>

            <button
                class="mt-4 px-7 py-3 rounded-full font-bold text-black
                       bg-gradient-to-r from-[#FFD700] to-[#FFECB3]
                       shadow-lg hover:scale-110 hover:shadow-2xl
                       transition-all duration-300">
                Book Now
            </button>

        </div>

    </div>

    @endforeach

</section>

@endsection
