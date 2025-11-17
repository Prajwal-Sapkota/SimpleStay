@extends('layouts.app')

@section('title', 'Amenities - SimpleStay')

@section('content')

<!-- Hero Section -->
<section class="relative h-[65vh] flex items-center justify-center overflow-hidden">

    <!-- Background Image -->
    <img src="/images/amenitie4.jpg"
         class="absolute inset-0 w-full h-full object-cover brightness-[.35]"
         alt="Amenities">

    <!-- Content -->
    <div class="relative z-10 text-center">
        <h1 class="text-5xl md:text-6xl font-extrabold text-[#FFD700] drop-shadow-2xl">
            Premium Amenities
        </h1>
        <p class="text-[#FFECB3] mt-4 text-lg max-w-xl mx-auto">
            Enjoy world-class facilities designed for comfort, relaxation, and unforgettable experiences.
        </p>
    </div>

</section>


<!-- Amenities Zig-Zag Grid -->
<section class="max-w-7xl mx-auto px-6 py-20 space-y-24">

    @php
        $amenities = [
            [
                'icon' => '🏊‍♂️',
                'title' => 'Infinity Pool',
                'desc' => 'Take a refreshing dip with breathtaking views of the horizon.',
                'image' => '/images/amenities4.jpg'
            ],
            [
                'icon' => '💆‍♀️',
                'title' => 'Luxury Spa',
                'desc' => 'Rejuvenate with our premium spa treatments and aromatherapy.',
                'image' => '/images/amenities1.jpg'
            ],
            [
                'icon' => '🍽',
                'title' => 'Fine Dining',
                'desc' => 'Indulge in gourmet dishes crafted by world-class chefs.',
                'image' => '/images/amenities2.jpg'
            ],
            [
                'icon' => '🏋️‍♂️',
                'title' => 'Fitness Center',
                'desc' => 'Stay active with our state-of-the-art fitness equipment.',
                'image' => '/images/amenities5.jpg'
            ],
        ];
    @endphp

    @foreach ($amenities as $i => $a)

    <!-- Zig-Zag Layout -->
    <div class="grid md:grid-cols-2 gap-12 items-center">

        @if ($i % 2 === 0)
            <!-- Image Left -->
            <div class="relative group">
                <div class="rounded-3xl overflow-hidden shadow-2xl transform transition-all duration-700
                            group-hover:scale-[1.05] group-hover:shadow-[0_0_40px_rgba(255,215,0,0.3)]
                            rotate-3 group-hover:rotate-0">

                    <img src="{{ $a['image'] }}"
                         class="w-full h-80 object-cover"
                         alt="{{ $a['title'] }}">
                </div>
            </div>

            <!-- Content Right -->
            <div class="space-y-4 px-4">
                <div class="text-6xl">{{ $a['icon'] }}</div>
                <h2 class="text-4xl font-bold text-[#FFD700]">{{ $a['title'] }}</h2>
                <p class="text-[#FFECB3] text-lg">{{ $a['desc'] }}</p>
            </div>

        @else
            <!-- Content Left -->
            <div class="space-y-4 px-4 md:order-1">
                <div class="text-6xl">{{ $a['icon'] }}</div>
                <h2 class="text-4xl font-bold text-[#FFD700]">{{ $a['title'] }}</h2>
                <p class="text-[#FFECB3] text-lg">{{ $a['desc'] }}</p>
            </div>

            <!-- Image Right -->
            <div class="relative group md:order-2">
                <div class="rounded-3xl overflow-hidden shadow-2xl transform transition-all duration-700
                            group-hover:scale-[1.05] group-hover:shadow-[0_0_40px_rgba(255,215,0,0.3)]
                            -rotate-3 group-hover:rotate-0">

                    <img src="{{ $a['image'] }}"
                         class="w-full h-80 object-cover"
                         alt="{{ $a['title'] }}">
                </div>
            </div>

        @endif

    </div>

    @endforeach

</section>

@endsection
