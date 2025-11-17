@extends('layouts.app')

@section('title', 'Contact Us - SimpleStay')

@section('content')

<!-- Contact Section -->
<section class="min-h-screen bg-[#0D0D0D] py-16 px-6 flex items-center justify-center">

    <div class="max-w-7xl w-full grid grid-cols-1 md:grid-cols-2 gap-12">

        <!-- Contact Form -->
        <div class="bg-gradient-to-br from-[#1A1A1A]/90 to-[#0D0D0D]/90 p-8 rounded-3xl shadow-2xl text-[#FFD700] border border-[#FFD700]/40 hover:scale-105 transition-transform duration-500">
            <h2 class="text-3xl font-bold mb-6 text-center md:text-left">Get in Touch</h2>
            <form action="#" method="POST" class="space-y-5">
                <div>
                    <label class="block mb-1 font-semibold">Full Name</label>
                    <input type="text" name="name" placeholder="Your Name"
                        class="w-full px-4 py-3 rounded-xl bg-[#0D0D0D] border border-[#FFD700] text-[#FFD700] focus:ring-2 focus:ring-[#FFD700] focus:outline-none hover:border-[#FFECB3] transition-all duration-300">
                </div>
                <div>
                    <label class="block mb-1 font-semibold">Email</label>
                    <input type="email" name="email" placeholder="you@example.com"
                        class="w-full px-4 py-3 rounded-xl bg-[#0D0D0D] border border-[#FFD700] text-[#FFD700] focus:ring-2 focus:ring-[#FFD700] focus:outline-none hover:border-[#FFECB3] transition-all duration-300">
                </div>
                <div>
                    <label class="block mb-1 font-semibold">Message</label>
                    <textarea name="message" rows="5" placeholder="Your Message"
                        class="w-full px-4 py-3 rounded-xl bg-[#0D0D0D] border border-[#FFD700] text-[#FFD700] focus:ring-2 focus:ring-[#FFD700] focus:outline-none hover:border-[#FFECB3] transition-all duration-300"></textarea>
                </div>
                <button type="submit"
                    class="bg-gradient-to-r from-[#FFD700] to-[#FFECB3] text-[#0D0D0D] px-6 py-3 rounded-full font-bold hover:scale-105 hover:shadow-lg transition-all duration-300 block w-full md:w-auto mx-auto md:mx-0">
                    Send Message
                </button>
            </form>
        </div>

        <!-- Contact Info -->
        <div class="bg-gradient-to-br from-[#1A1A1A]/90 to-[#0D0D0D]/90 p-8 rounded-3xl shadow-2xl text-[#FFD700] border border-[#FFD700]/40 hover:scale-105 transition-transform duration-500 space-y-6">
            <h2 class="text-3xl font-bold mb-4 text-center md:text-left">Our Location</h2>
            <p class="text-[#FFECB3] flex items-center gap-2">
                <i class="fas fa-map-marker-alt text-[#FFD700]"></i> Kathmandu, Nepal
            </p>
            <p class="text-[#FFECB3] flex items-center gap-2">
                <i class="fas fa-phone-alt text-[#FFD700]"></i> +977-9800000000
            </p>
            <p class="text-[#FFECB3] flex items-center gap-2">
                <i class="fas fa-envelope text-[#FFD700]"></i> info@simplestay.com
            </p>

            <!-- Google Maps Embed -->
            <div class="mt-6 rounded-xl overflow-hidden shadow-inner">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3532.1234567890!2d85.3240!3d27.7172!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb190e0c123456%3A0xabcdef1234567890!2sKathmandu%2C%20Nepal!5e0!3m2!1sen!2sus!4v1699999999999"
                    width="100%" height="250" class="border-0 rounded-xl" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </div>
</section>

@endsection
