@extends('layouts.app')

@section('title', 'Gallery - SimpleStay')

@section('content')

<!-- Hero Section -->
<section class="relative h-[70vh] md:h-[80vh] flex items-center justify-center overflow-hidden">

    <!-- Background image with lower brightness -->
    <img src="/images/gallery/galleryb.jpg"
        class="absolute inset-0 w-full h-full object-cover brightness-40 scale-110
                transition-transform duration-[30000ms] ease-linear animate-zoomSlow"
        alt="Gallery Hero">

    <!-- Overlay for contrast -->
    <div class="absolute inset-0 bg-black/30"></div>

    <!-- Hero Content (Centered) -->
    <div class="relative z-10 text-center px-6 max-w-4xl">
        <h1 class="text-5xl md:text-6xl font-extrabold text-transparent bg-clip-text
                   bg-gradient-to-r from-yellow-400 via-yellow-300 to-yellow-500 drop-shadow-2xl
                   animate-fadeIn">
            Welcome to Our Gallery
        </h1>


        <a href="#gallery"
            class="inline-block mt-7 px-8 py-3 rounded-full font-bold text-black
                  bg-gradient-to-r from-yellow-400 via-yellow-300 to-yellow-500
                  shadow-lg hover:scale-110 hover:shadow-2xl transition-transform duration-300 animate-fadeIn delay-400">
            Explore Gallery
        </a>
    </div>

</section>

<!-- Gallery Section -->
<section id="gallery" class="max-w-7xl mx-auto px-6 py-20">
    <h2 class="text-3xl font-bold text-center text-[#FFD700] mb-12">
        Explore Our Hotel
    </h2>

    <!-- Dynamic Grid with overlapping and hover effect -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
        @foreach([
        'gallery1.jpg','gallery2.jpg','gallery3.jpg',
        'gallery4.jpg','gallery5.jpg','gallery6.jpg',
        'gallery7.jpg','gallery8.jpg','gallery9.jpg'
        ] as $image)
        <div class="relative group overflow-hidden rounded-2xl shadow-2xl cursor-pointer">
            <img src="/images/gallery/{{ $image }}"
                alt="Gallery Image"
                class="w-full h-64 object-cover transform transition duration-700 group-hover:scale-110 group-hover:rotate-2">

            <!-- Shimmer overlay on hover -->
            <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-black/20 to-transparent
                        opacity-0 group-hover:opacity-70 transition-opacity duration-500 rounded-2xl"></div>

            <!-- Gold glow label -->
            <div class="absolute bottom-4 left-4 opacity-0 group-hover:opacity-100
                        transition-all duration-500">
                <h3 class="text-xl font-bold text-[#FFD700] drop-shadow-lg">Gallery Image</h3>
            </div>
        </div>
        @endforeach
    </div>
</section>

@endsection

@section('scripts')
<style>
    /* Fade-in animation */

    /* Fade-in animation */
    @keyframes fadeIn {
        0% {
            opacity: 0;
            transform: translateY(20px);
        }

        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-fadeIn {
        animation: fadeIn 1s ease-out forwards;
    }

    .animate-fadeIn.delay-200 {
        animation-delay: 0.2s;
    }

    .animate-fadeIn.delay-400 {
        animation-delay: 0.4s;
    }

    /* Slow zoom effect for hero image */
    @keyframes zoomSlow {
        0% {
            transform: scale(1.1);
        }

        100% {
            transform: scale(1.15);
        }
    }

    .animate-zoomSlow {
        animation: zoomSlow 5s linear infinite alternate;
    }
</style>
@endsection
