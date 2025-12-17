@extends('layouts.couples')

@section('content')
<section class="max-w-5xl mx-auto px-6 py-10">
    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6">
        <div class="flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
            
            <!-- Title + Status -->
            <div class="space-y-2">
                @php
                $parts = explode('-', $wedding->slug);

                // Extract date (last 3 parts)
                $dateString = implode('-', array_slice($parts, -3));
                $date = \Carbon\Carbon::createFromFormat('Y-m-d', $dateString);

                // Extract names (everything before date)
                $nameParts = array_slice($parts, 0, -3);
                $names = collect($nameParts)
                    ->map(fn ($part) => $part === 'and' ? 'and' : ucfirst($part))
                    ->implode(' ');
            @endphp

            <h2 class="text-2xl font-semibold text-gray-900">
                {{ $names }}
            </h2>

            <p class="text-sm text-gray-500 font-playfair">
                {{ $date->format('F jS Y') }}
            </p>

                <div class="flex items-center gap-3">
                    <!-- Payment Badge -->
                    <span
                        class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-medium rounded-full
                        {{ $wedding->payment_status === 'paid'
                            ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200'
                            : 'bg-amber-50 text-amber-700 ring-1 ring-amber-200' }}"
                    >
                        <span class="h-1.5 w-1.5 rounded-full
                            {{ $wedding->payment_status === 'paid'
                                ? 'bg-emerald-500'
                                : 'bg-amber-500' }}">
                        </span>
                        Payment {{ ucfirst($wedding->payment_status ?? 'pending') }}
                    </span>

                    <!-- Publish Status -->
                    <span class="text-xs text-gray-400">
                        {{ $wedding->is_published ? 'Live' : 'Draft' }}
                    </span>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center gap-3">
                <form method="POST" action="{{ route('weddings.publish', $wedding->slug) }}">
                    @csrf
                    <button
                        type="submit"
                        class="inline-flex items-center gap-2 px-5 py-2 text-sm font-medium rounded-xl transition
                        {{ $wedding->is_published
                            ? 'bg-gray-100 text-gray-400 cursor-not-allowed'
                            : 'bg-indigo-600 text-white hover:bg-indigo-700 shadow-sm' }}"
                        {{ $wedding->is_published ? 'disabled' : '' }}
                    >
                        @if($wedding->is_published)
                            ✓ Published
                        @else
                            🚀 Publish
                        @endif
                    </button>
                </form>
            </div>

        </div>
    </div>

    {{-- Additional editable wedding sections go here --}}
</section>

<div id="wedding-color"></div>
<div id="banner-editor"></div>
<div id="couple-section"></div>
<div id="wedding-invitation"></div>
<div id="wedding-events"></div>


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
    class="relative py-5 px-6 "
>
  <div id="gallery"></div>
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

<script>
    window.fromAdmin = @json(true);
</script>

@endsection
