@extends('layouts.couples')

@section('content')
{{-- 🔻 Other edit content --}}
<section class="max-w-4xl mx-auto px-4 py-10">
    <h2 class="text-2xl font-bold mb-6">
        🎉 Editing <span class="text-md font-playfair text-gray-600">{{ $wedding->slug }}</span>
    </h2>

    {{-- Additional editable wedding sections go here --}}
</section>
<div id="wedding-color"></div>


<section class="relative w-full h-screen mb-10">
    {{-- Banner Image --}}
    <img 
        src="{{ asset($wedding->cover_photo ?? 'images/default-banner.jpg') }}" 
        alt="Wedding Banner" 
        class="absolute inset-0 w-full h-full object-cover z-0"
    >

    {{-- Overlay --}}
    <div class="absolute inset-0 bg-black/40 z-10 flex flex-col justify-center items-center text-center px-4">
        <h1 class="text-white text-4xl md:text-6xl font-playfair font-bold mb-4">
            {{ $wedding->banner_text ?? 'Welcome to Our Wedding!' }}
        </h1>

        {{-- ✏️ Edit Button --}}
        <a 
            href="/" 
            class="bg-white text-gray-800 px-5 py-2 rounded shadow hover:bg-gray-100 transition text-sm font-semibold"
        >
            <i class="fas fa-edit mr-1"></i> Edit Banner
        </a>
    </div>
</section>

<section class="relative max-w-3xl mx-auto bg-white shadow-xl border border-gray-200 rounded-xl p-10 text-center mb-12">
    {{-- ✏️ Edit Button --}}
    <div class="absolute top-4 right-4">
        <a 
            href="" 
            class="bg-gray-100 text-gray-700 px-4 py-2 rounded shadow hover:bg-gray-200 transition"
        >
            <i class="fas fa-edit mr-1"></i> Edit Invitation
        </a>
    </div>

    <h2 class="text-2xl font-playfair font-bold text-gray-800 mb-4">You're Invited!</h2>
    
    <p class="text-gray-600 text-lg mb-6">
        We joyfully invite you to celebrate the union of
    </p>

    <h1 class="text-4xl font-playfair font-semibold text-gray-900 mb-2">
        {{ $wedding->groom_name }} <span class="text-pink-500">&</span> {{ $wedding->bride_name }}
    </h1>

    <p class="text-gray-500 text-md italic mb-6">
        {{ \Carbon\Carbon::parse($wedding->wedding_date)->format('l, jS F Y') }}
    </p>

    <p class="text-gray-700 text-md mb-2">
        Venue: <span class="font-semibold">{{ $wedding->venue ?? 'Coming soon...' }}</span>
    </p>

    <p class="text-gray-700 text-sm mt-4">
        Kindly save the date and join us in celebrating this special day.
    </p>
</section>

<section 
    class="relative py-16 px-6 bg-gray-100 text-gray-900" 
    style="background-image: url('{{ asset($wedding->cover_photo) }}'); background-size: cover; background-position: center;"
>
    {{-- Overlay for readability --}}
    <div class="absolute inset-0 bg-white bg-opacity-80 backdrop-blur-sm rounded-xl"></div>

    <div class="relative max-w-xl mx-auto bg-white/70 backdrop-blur rounded-xl shadow-lg p-6">
        {{-- Section Header --}}
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-3xl font-playfair text-pink-700 font-semibold flex items-center">
                <i class="fas fa-heart text-pink-500 mr-2 animate-pulse"></i>
                Our Special Day
            </h2>

            {{-- Edit Button --}}
            <a 
                href="#" 
                class="bg-pink-100 text-pink-700 px-3 py-1.5 text-sm rounded shadow hover:bg-pink-200 transition"
            >
                <i class="fas fa-edit mr-1"></i> Edit
            </a>
        </div>

        {{-- Decorative Divider --}}
        <div class="text-center mb-8">
            <span class="text-pink-300 text-xl">💞 💐 💒 💍 💗</span>
        </div>

        {{-- Activities Timeline --}}
        <div class="space-y-6 border-l-2 border-pink-300 pl-4">
            @php
                $activities = [
                    ['time' => '10:00 AM', 'title' => 'Guests Arrival', 'desc' => 'Welcoming loved ones to the venue 💕'],
                    ['time' => '10:30 AM', 'title' => 'Bridal Procession', 'desc' => 'The bride gracefully walks down the aisle 💒'],
                    ['time' => '11:00 AM', 'title' => 'Exchange of Vows', 'desc' => 'Heartfelt promises and ring exchange 💍'],
                    ['time' => '12:00 PM', 'title' => 'Reception', 'desc' => 'Music, dancing, and delicious food 🍽️'],
                    ['time' => '3:00 PM', 'title' => 'Cake Cutting & Toasts', 'desc' => 'Sweet moments and loving words 🎂🥂'],
                    ['time' => '4:00 PM', 'title' => 'First Dance', 'desc' => 'Our first dance as forever partners 💃🕺'],
                    ['time' => '5:00 PM', 'title' => 'Party Time!', 'desc' => 'Let the celebration begin! 🎉'],
                ];
            @endphp

            @foreach($activities as $activity)
                <div class="relative">
                    <div class="absolute -left-3 top-2 w-2.5 h-2.5 bg-pink-500 rounded-full shadow"></div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 font-playfair">
                            {{ $activity['time'] }} — {{ $activity['title'] }}
                        </h3>
                        <p class="text-gray-600 italic text-sm">{{ $activity['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Footer Icons --}}
        <div class="text-center mt-10">
            <span class="text-pink-300 text-xl">💖 💌 💕</span>
        </div>
    </div>
</section>
<section class="relative py-16 px-6 bg-white text-gray-900">
    {{-- Header --}}
    <div class="max-w-3xl mx-auto mb-10 flex items-center justify-between">
        <h2 class="text-3xl font-playfair text-pink-700 font-semibold flex items-center">
            <i class="fas fa-map-marker-alt mr-2 text-pink-500 animate-bounce"></i>
            Venue Location
        </h2>

        {{-- Edit Button --}}
        <a 
            href="#" 
            class="bg-pink-100 text-pink-700 px-4 py-2 rounded shadow hover:bg-pink-200 transition"
        >
            <i class="fas fa-edit mr-1"></i> Edit Location
        </a>
    </div>

    {{-- Decorative Divider --}}
    <div class="text-center mb-6">
        <span class="text-pink-300 text-2xl">📍 💒 💕</span>
    </div>

    {{-- Map Embed --}}
    <div class="max-w-3xl mx-auto overflow-hidden rounded-2xl shadow-lg border-2 border-pink-100">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3172.117681688096!2d-122.0856081846928!3d37.42206597982567!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x808fb0a6f0026a1f%3A0xb5a9c0d00e7f6c2d!2sGoogleplex!5e0!3m2!1sen!2sus!4v1676453436259!5m2!1sen!2sus" 
            width="100%" 
            height="400" 
            style="border:0;" 
            allowfullscreen="" 
            loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade"
        ></iframe>
    </div>

    {{-- Bottom Decorations --}}
    <div class="text-center mt-8">
        <span class="text-pink-300 text-2xl">💞 🗺️ 💖</span>
    </div>
</section>

<section 
    x-data="{
        showModal: false,
        activeImage: '',
        currentIndex: 0,
        images: [
            '{{ asset('images/wedding1.jpg') }}',
            '{{ asset('images/wedding2.jpg') }}',
            '{{ asset('images/wedding3.jpg') }}',
            '{{ asset('images/wedding4.jpg') }}',
        ],
        openModal(index) {
            this.currentIndex = index;
            this.activeImage = this.images[index];
            this.showModal = true;
        },
        next() {
            this.currentIndex = (this.currentIndex + 1) % this.images.length;
            this.activeImage = this.images[this.currentIndex];
        },
        prev() {
            this.currentIndex = (this.currentIndex - 1 + this.images.length) % this.images.length;
            this.activeImage = this.images[this.currentIndex];
        }
    }"
    class="relative py-16 px-6 bg-pink-50"
>
    {{-- Header --}}
    <div class="max-w-6xl mx-auto flex items-center justify-between mb-10">
        <h2 class="text-3xl font-playfair text-pink-700 font-semibold flex items-center">
            <i class="fas fa-heart mr-2 text-pink-500 animate-pulse"></i>
            Our Love Story in Pictures
        </h2>
        <a 
            href="#" 
            class="bg-white text-pink-600 px-4 py-2 rounded shadow hover:bg-pink-100 transition"
        >
            <i class="fas fa-edit mr-1"></i> Edit Gallery
        </a>
    </div>

    {{-- Decorative Divider --}}
    <div class="text-center mb-6">
        <span class="text-pink-400 text-2xl">💖 📸 💑 💒 💍</span>
    </div>

    {{-- Gallery Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 max-w-6xl mx-auto">
        <template x-for="(image, index) in images" :key="index">
            <div 
                @click="openModal(index)"
                class="cursor-pointer rounded-xl overflow-hidden shadow-lg hover:scale-105 transition-transform"
            >
                <img 
                    :src="image" 
                    alt="Wedding Photo" 
                    class="w-full h-64 object-cover"
                >
            </div>
        </template>
    </div>

    {{-- Modal --}}
    <div 
        x-show="showModal" 
        x-cloak
        class="fixed inset-0 bg-black bg-opacity-70 flex items-center justify-center z-50"
    >
        <div class="relative max-w-5xl mx-auto p-4">
            <img :src="activeImage" class="rounded-lg shadow-xl max-h-[90vh] w-auto">

            {{-- Close Button --}}
            <button 
                @click="showModal = false" 
                class="absolute top-2 right-2 text-white bg-black/50 hover:bg-black/70 p-2 rounded-full"
            >
                <i class="fas fa-times text-lg"></i>
            </button>

            {{-- Navigation --}}
            <button 
                @click="prev"
                class="absolute left-2 top-1/2 transform -translate-y-1/2 bg-black/50 text-white p-2 rounded-full hover:bg-black/70"
            >
                <i class="fas fa-chevron-left"></i>
            </button>
            <button 
                @click="next"
                class="absolute right-2 top-1/2 transform -translate-y-1/2 bg-black/50 text-white p-2 rounded-full hover:bg-black/70"
            >
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
    </div>

    {{-- Bottom Decorations --}}
    <div class="text-center mt-10">
        <span class="text-pink-400 text-2xl">🌸 💕 ✨ 🌹 📷</span>
    </div>
</section>

<section class="bg-pink-50 py-16 px-6">
    <div class="max-w-6xl mx-auto space-y-20" x-data="{ editBio: false, editTimeline: false, editHashtag: false }">

        {{-- 💑 Bride & Groom Bios --}}
        <div class="bg-white rounded-xl shadow-lg p-8 relative">
            <h2 class="text-3xl font-playfair text-pink-700 mb-6 flex items-center">
                <i class="fas fa-user-friends mr-3 text-pink-500"></i> Meet the Couple
            </h2>

            <button @click="editBio = !editBio" class="absolute top-6 right-6 bg-pink-100 text-pink-700 px-3 py-1 rounded hover:bg-pink-200 text-sm">
                <i class="fas fa-edit mr-1"></i> Edit Bios
            </button>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-10 mt-4">
                <div>
                    <img src="{{ asset('images/bride.jpg') }}" class="w-full rounded-lg shadow-md mb-4" alt="Bride">
                    <h3 class="text-xl font-semibold text-pink-600">Joy Adebayo</h3>
                    <p class="text-gray-700">A passionate designer who lights up every room. Joy believes in love, laughter, and forever beginnings.</p>
                </div>
                <div>
                    <img src="{{ asset('images/groom.jpg') }}" class="w-full rounded-lg shadow-md mb-4" alt="Groom">
                    <h3 class="text-xl font-semibold text-pink-600">Kunle Adetayo</h3>
                    <p class="text-gray-700">A devoted engineer who found his perfect match. Kunle is all about loyalty, respect, and joyful adventures together.</p>
                </div>
            </div>
        </div>

        {{-- 🕰️ Love Story Timeline --}}
        <div class="bg-white rounded-xl shadow-lg p-8 relative">
            <h2 class="text-3xl font-playfair text-pink-700 mb-6 flex items-center">
                <i class="fas fa-heartbeat mr-3 text-pink-500"></i> Our Love Story
            </h2>

            <button @click="editTimeline = !editTimeline" class="absolute top-6 right-6 bg-pink-100 text-pink-700 px-3 py-1 rounded hover:bg-pink-200 text-sm">
                <i class="fas fa-edit mr-1"></i> Edit Timeline
            </button>

            <div class="border-l-4 border-pink-300 pl-6 space-y-6">
                <div>
                    <h4 class="text-lg font-bold text-pink-600">💌 First Message — March 2021</h4>
                    <p class="text-gray-700">A simple "Hi" on Instagram became the start of everything.</p>
                </div>
                <div>
                    <h4 class="text-lg font-bold text-pink-600">🎡 First Date — April 2021</h4>
                    <p class="text-gray-700">We met at Lekki Conservation Centre and walked the canopy hand-in-hand.</p>
                </div>
                <div>
                    <h4 class="text-lg font-bold text-pink-600">💍 Proposal — December 2023</h4>
                    <p class="text-gray-700">Kunle popped the question under the stars in Zanzibar. Joy said yes!</p>
                </div>
            </div>
        </div>

        {{-- 🔗 Social Media Hashtag --}}
        <div class="bg-white rounded-xl shadow-lg p-8 relative text-center">
            <h2 class="text-2xl font-playfair text-pink-700 mb-2">
                <i class="fas fa-hashtag text-pink-500 mr-2"></i> Join the Celebration Online
            </h2>
            <button @click="editHashtag = !editHashtag" class="absolute top-6 right-6 bg-pink-100 text-pink-700 px-3 py-1 rounded hover:bg-pink-200 text-sm">
                <i class="fas fa-edit mr-1"></i> Edit Hashtag
            </button>
            <p class="text-xl text-pink-600 mt-4">Use our official hashtag to tag your photos:</p>
            <h3 class="text-3xl mt-2 font-bold text-gray-800 tracking-wide">#JoyKunle2025</h3>
        </div>

    </div>
</section>

<section x-data="{ editFooter: false, coupleNames: 'Joy & Kunle', weddingDate: 'March 15, 2025', branding: 'Built with ❤️ by Eaziwedding' }" class="bg-pink-100 text-gray-800 py-10 px-6">
    <div class="max-w-6xl mx-auto space-y-6 text-center">

        {{-- Display Mode --}}
        <div x-show="!editFooter" class="space-y-4">
            <h2 class="text-2xl font-semibold font-playfair text-pink-700" x-text="coupleNames"></h2>
            <p class="text-gray-600" x-text="weddingDate"></p>

            {{-- Social Share --}}
            <div class="flex justify-center items-center space-x-4">
                <span class="text-gray-600">Share the love:</span>
                <a :href="`https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(window.location.href)}`" target="_blank" class="text-pink-600 hover:text-pink-800">
                    <i class="fab fa-facebook fa-lg"></i>
                </a>
                <a :href="`https://twitter.com/intent/tweet?url=${encodeURIComponent(window.location.href)}`" target="_blank" class="text-pink-600 hover:text-pink-800">
                    <i class="fab fa-twitter fa-lg"></i>
                </a>
                <a :href="`https://api.whatsapp.com/send?text=${encodeURIComponent(window.location.href)}`" target="_blank" class="text-pink-600 hover:text-pink-800">
                    <i class="fab fa-whatsapp fa-lg"></i>
                </a>
            </div>

            {{-- Branding --}}
            <p class="text-sm text-gray-500" x-text="branding"></p>

            <button @click="editFooter = true" class="mt-4 text-sm text-pink-700 underline hover:text-pink-900">
                ✏️ Edit Footer
            </button>
        </div>

        {{-- Edit Mode --}}
        <div x-show="editFooter" x-cloak class="space-y-4">
            <div class="flex flex-col md:flex-row justify-center gap-4">
                <input type="text" x-model="coupleNames" placeholder="Couple Names" class="border p-2 rounded w-full md:w-1/3">
                <input type="text" x-model="weddingDate" placeholder="Wedding Date" class="border p-2 rounded w-full md:w-1/3">
            </div>
            <input type="text" x-model="branding" placeholder="Branding text (optional)" class="border p-2 rounded w-full md:w-2/3 mx-auto">

            <div class="flex justify-center gap-4">
                <button @click="editFooter = false" class="bg-pink-600 text-white px-4 py-2 rounded hover:bg-pink-700">
                    Save
                </button>
                <button @click="editFooter = false" class="text-gray-500 hover:underline">
                    Cancel
                </button>
            </div>
        </div>
    </div>
</section>

@endsection
