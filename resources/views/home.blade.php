@extends('layouts.app')

@section('title', 'SimpleStay - Luxury Hotel Experience')

@section('content')

<!-- Hero Section -->
<section class="min-h-screen flex items-center justify-center relative overflow-hidden bg-cover bg-center"
    style="background-image: url('{{ asset('images/hotelimg.jpg') }}');">
    <!-- Dark Overlay -->
    <div class="absolute inset-0 bg-black/70">
        <div class="star" style="top:10%; left:5%; width:20px; height:20px; animation-duration:8s;"></div>
        <div class="star" style="top:20%; left:65%; width:15px; height:15px; animation-duration:10s;"></div>
        <div class="star" style="top:50%; left:95%; width:18px; height:18px; animation-duration:12s;"></div>
        <div class="star" style="top:30%; left:40%; width:12px; height:12px; animation-duration:7s;"></div>
        <div class="star" style="top:70%; left:60%; width:22px; height:22px; animation-duration:9s;"></div>
        <div class="star" style="top:80%; left:20%; width:16px; height:16px; animation-duration:11s;"></div>
    </div>



    <!-- Content -->
    <div class="relative z-10 text-center max-w-4xl mx-auto px-4 transition-all duration-1000 ease-out opacity-0 translate-y-8 animate-onload">
        <h1 class="text-5xl md:text-7xl font-bold mb-6 leading-tight text-[#FFD700] animate-pulse">
            Welcome to
            <span class="bg-gradient-to-r from-[#FFD700] to-[#FFECB3] bg-clip-text text-transparent">SimpleStay</span>
        </h1>
        <p class="text-xl md:text-2xl mb-8 text-[#FFECB3]">
            Experience luxury redefined with world-class amenities in our exquisite hotel.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="#" class="bg-gradient-to-r from-[#FFD700] to-[#FFECB3] text-[#0D0D0D] px-8 py-4 rounded-full text-lg font-bold hover:scale-105 transition-transform duration-300">
                Book Your Stay
            </a>
            <a href="#" class="border border-[#FFD700] text-[#FFD700] px-8 py-4 rounded-full text-lg font-bold hover:bg-[#FFD700]/20 transition-colors duration-300">
                Explore Rooms
            </a>
        </div>
    </div>
</section>

<!-- Search Section -->
<section class="bg-[#1A1A1A] shadow-2xl -mt-8 md:-mt-20 mx-4 md:mx-8 lg:mx-16 rounded-2xl relative z-20 transition-all duration-700 opacity-0 translate-y-8 animate-onload">
    <div class="max-w-6xl mx-auto p-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div>
                <label class="font-semibold text-[#FFD700]">Check-in</label>
                <input type="date" class="w-full px-4 py-3 border rounded-lg bg-[#0D0D0D] text-[#FFD700] border-[#FFD700]">
            </div>
            <div>
                <label class="font-semibold text-[#FFD700]">Check-out</label>
                <input type="date" class="w-full px-4 py-3 border rounded-lg bg-[#0D0D0D] text-[#FFD700] border-[#FFD700]">
            </div>
            <div>
                <label class="font-semibold text-[#FFD700]">Guests</label>
                <select class="w-full px-4 py-3 border rounded-lg bg-[#0D0D0D] text-[#FFD700] border-[#FFD700]">
                    <option>1 Guest</option>
                    <option>2 Guests</option>
                    <option>3 Guests</option>
                </select>
            </div>
            <div class="flex items-end">
                <button class="w-full bg-[#FFD700] text-[#0D0D0D] px-6 py-3 rounded-lg font-semibold hover:bg-[#FFECB3] transition-colors duration-300">
                    Search Rooms
                </button>
            </div>
        </div>
    </div>
</section>

<!-- Featured Rooms -->
<section class="py-20 bg-[#0D0D0D]">
    <div class="text-center mb-12">
        <h2 class="text-4xl font-bold text-[#FFD700]">Featured <span class="text-[#FFECB3]">Rooms</span></h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-7xl mx-auto px-4">

        <!-- Room Card 1 -->
        <div class="bg-[#1A1A1A] shadow-xl rounded-2xl overflow-hidden transform transition duration-300 hover:scale-105 hover:shadow-2xl">
            <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c" class="w-full h-64 object-cover">
            <div class="p-6 text-[#FFD700]">
                <h3 class="text-2xl font-bold mb-2">Ocean View Suite</h3>
                <p class="text-[#FFECB3] mb-4">Luxury suite with ocean view and private balcony.</p>
                <a href="#" class="bg-[#FFD700] text-[#0D0D0D] px-6 py-3 rounded-lg block text-center hover:bg-[#FFECB3] transition-colors duration-300">View Details</a>
            </div>
        </div>

        <!-- Room Card 2 -->
        <div class="bg-[#1A1A1A] shadow-xl rounded-2xl overflow-hidden transform transition duration-300 hover:scale-105 hover:shadow-2xl">
            <img src="https://images.unsplash.com/photo-1501117716987-c8e1ecb2100a" class="w-full h-64 object-cover">
            <div class="p-6 text-[#FFD700]">
                <h3 class="text-2xl font-bold mb-2">Premium Deluxe Room</h3>
                <p class="text-[#FFECB3] mb-4">Spacious room with premium bedding and decor.</p>
                <a href="#" class="bg-[#FFD700] text-[#0D0D0D] px-6 py-3 rounded-lg block text-center hover:bg-[#FFECB3] transition-colors duration-300">View Details</a>
            </div>
        </div>

        <!-- Room Card 3 -->
        <div class="bg-[#1A1A1A] shadow-xl rounded-2xl overflow-hidden transform transition duration-300 hover:scale-105 hover:shadow-2xl">
            <img src="https://images.unsplash.com/photo-1522708323590-d24dbb6b0267" class="w-full h-64 object-cover">
            <div class="p-6 text-[#FFD700]">
                <h3 class="text-2xl font-bold mb-2">Luxury Family Suite</h3>
                <p class="text-[#FFECB3] mb-4">Perfect for families, includes 2 king beds & lounge.</p>
                <a href="#" class="bg-[#FFD700] text-[#0D0D0D] px-6 py-3 rounded-lg block text-center hover:bg-[#FFECB3] transition-colors duration-300">View Details</a>
            </div>
        </div>

    </div>
</section>

<!-- Amenities Section -->
<section class="py-20 bg-[#1A1A1A]">
    <div class="text-center mb-12">
        <h2 class="text-4xl font-bold text-[#FFD700]">World-Class Amenities</h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-7xl mx-auto px-4">
        <div class="p-8 rounded-2xl text-center bg-[#0D0D0D] text-[#FFD700] transform transition duration-300 hover:scale-105 hover:shadow-2xl">
            <div class="text-5xl mb-3"><i class="fas fa-swimming-pool"></i></div>
            <h3 class="text-2xl font-bold mb-2">Infinity Pool</h3>
            <p class="text-[#FFECB3]">Enjoy breathtaking views while relaxing.</p>
        </div>
        <div class="p-8 rounded-2xl text-center bg-[#0D0D0D] text-[#FFD700] transform transition duration-300 hover:scale-105 hover:shadow-2xl">
            <div class="text-5xl mb-3"><i class="fas fa-utensils"></i></div>
            <h3 class="text-2xl font-bold mb-2">Fine Dining</h3>
            <p class="text-[#FFECB3]">Experience world-class cuisine prepared by top chefs.</p>
        </div>
        <div class="p-8 rounded-2xl text-center bg-[#0D0D0D] text-[#FFD700] transform transition duration-300 hover:scale-105 hover:shadow-2xl">
            <div class="text-5xl mb-3"><i class="fas fa-spa"></i></div>
            <h3 class="text-2xl font-bold mb-2">Spa & Wellness</h3>
            <p class="text-[#FFECB3]">Relax your mind and body with premium treatments.</p>
        </div>
    </div>
</section>

<script>
    // Animate elements on page load
    window.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.animate-onload').forEach(el => {
            el.classList.remove('opacity-0', 'translate-y-8');
            el.classList.add('opacity-100', 'translate-y-0');
        });
    });
</script>
<style>
    .star {
        position: absolute;
        background: gold;
        clip-path: polygon(50% 0%,
                61% 35%,
                98% 35%,
                68% 57%,
                79% 91%,
                50% 70%,
                21% 91%,
                32% 57%,
                2% 35%,
                39% 35%);
        opacity: 0.8;
        animation: floatStars linear infinite;
    }

    @keyframes floatStars {
        0% {
            transform: translateY(0) translateX(0) rotate(0deg);
            opacity: 0.6;
        }

        50% {
            transform: translateY(-25px) translateX(10px) rotate(45deg);
            opacity: 1;
        }

        100% {
            transform: translateY(0) translateX(0) rotate(0deg);
            opacity: 0.6;
        }
    }
</style>

@endsection
