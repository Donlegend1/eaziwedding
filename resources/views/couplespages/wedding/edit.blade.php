@extends('layouts.couples')

@section('content')
<section class="max-w-5xl mx-auto px-6 py-10">
    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6">
        <div class="flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
            
            <!-- Title + Status -->
            <div class="space-y-2">
            <h2 class="text-2xl font-semibold text-gray-900">
                {{ $wedding->groom_name }} &amp; {{ $wedding->bride_name }}
            </h2>

            <p class="text-sm text-gray-500 font-playfair">
                {{ $wedding->wedding_date?->format('F jS Y') }}
            </p>

                <div class="flex items-center gap-3">
                    <!-- Payment Badge -->
                    <span
                        class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-medium rounded-full
                        {{ $wedding->isPaid()
                            ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200'
                            : 'bg-amber-50 text-amber-700 ring-1 ring-amber-200' }}"
                    >
                        <span class="h-1.5 w-1.5 rounded-full
                            {{ $wedding->isPaid()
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
                <form method="POST" action="{{ route('weddings.publish', $wedding->slug) }}" class="flex items-center gap-3">
                    @csrf
                    @if($wedding->isPaid())
                        <span class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-indigo-50 text-indigo-700 ring-1 ring-indigo-200 uppercase">
                            Plan: {{ $wedding->plan ?? 'basic' }}
                        </span>
                    @elseif(!$wedding->is_published)
                        <select name="plan" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 p-2">
                            <option value="basic">Basic Plan (₦10,000)</option>
                            <option value="premium">Premium Plan (₦15,000)</option>
                        </select>
                    @endif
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
    <div class="max-w-5xl mx-auto px-6 pb-4 flex flex-wrap gap-3">
        <a href="{{ url('/'.$wedding->slug.'/rsvp-manager') }}" class="px-4 py-2 rounded-xl bg-white border border-gray-200 text-sm font-medium hover:bg-gray-50">RSVPs</a>
        <a href="{{ url('/'.$wedding->slug.'/wedding-card') }}" class="px-4 py-2 rounded-xl bg-white border border-gray-200 text-sm font-medium hover:bg-gray-50">Wedding card</a>
        <a href="{{ url('/'.$wedding->slug.'/event-schedule') }}" class="px-4 py-2 rounded-xl bg-white border border-gray-200 text-sm font-medium hover:bg-gray-50">Event card</a>
        <a href="{{ url('/'.$wedding->slug.'/wedding/preview') }}" class="px-4 py-2 rounded-xl bg-white border border-gray-200 text-sm font-medium hover:bg-gray-50">Preview</a>
        <button type="button" onclick="navigator.clipboard.writeText(@json(url('/'.$wedding->slug)))" class="px-4 py-2 rounded-xl bg-white border border-gray-200 text-sm font-medium hover:bg-gray-50">Copy public link</button>
    </div>

    <div class="max-w-5xl mx-auto px-6 pb-8">
        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6">
            <h3 class="text-sm font-semibold text-gray-800 mb-4">Page settings</h3>
            @if(session('success'))
                <p class="mb-4 text-sm text-emerald-700">{{ session('success') }}</p>
            @endif
            <form method="POST" action="{{ route('weddings.settings', $wedding->slug) }}" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @csrf
                <div>
                    <label for="whatsapp_phone" class="block text-sm font-medium text-gray-700">Couple WhatsApp</label>
                    <input type="text" name="whatsapp_phone" id="whatsapp_phone" value="{{ old('whatsapp_phone', $wedding->whatsapp_phone) }}" class="mt-1 w-full border border-gray-300 rounded-xl px-3 py-2 text-sm" placeholder="2348012345678">
                </div>
                <div>
                    <label for="slug" class="block text-sm font-medium text-gray-700">Public URL</label>
                    <input type="text" name="slug" id="slug" value="{{ old('slug', $wedding->slug) }}" class="mt-1 w-full border border-gray-300 rounded-xl px-3 py-2 text-sm" {{ $wedding->is_published ? 'readonly' : '' }}>
                    @if($wedding->is_published)
                        <p class="text-xs text-gray-400 mt-1">The URL is locked after publish so guest links keep working.</p>
                    @endif
                </div>
                <div class="md:col-span-2">
                    <button type="submit" class="px-4 py-2 rounded-xl bg-gray-900 text-white text-sm font-medium hover:bg-gray-800">Save settings</button>
                </div>
            </form>
        </div>
    </div>
</section>

@if($wedding->isPaid() && $wedding->plan !== 'premium')
    <!-- Premium Upgrade Callouts on Edit Page -->
    <div class="max-w-5xl mx-auto px-6 py-4">
        <div class="bg-gradient-to-r from-indigo-900 to-indigo-700 text-white rounded-2xl p-6 shadow-md flex flex-col md:flex-row items-center justify-between gap-4">
            <div>
                <h3 class="text-lg font-bold">✨ Upgrade to Premium to Unlock Extra Features</h3>
                <p class="text-sm text-indigo-200 mt-1">Get map directions, custom schedule timeline, photo gallery backup, and all 6 invitation card templates.</p>
            </div>
            <form method="POST" action="{{ route('weddings.publish', $wedding->slug) }}">
                @csrf
                <input type="hidden" name="plan" value="premium">
                <button type="submit" class="bg-white text-indigo-900 hover:bg-gray-100 px-6 py-2.5 rounded-xl font-semibold text-sm shadow-sm transition whitespace-nowrap">
                    Upgrade for ₦5,000
                </button>
            </form>
        </div>
    </div>
@endif

<div id="wedding-color"></div>
<div id="banner-editor"></div>
<div id="couple-section"></div>
<div id="wedding-invitation"></div>

@if($wedding->plan === 'premium')
    <div id="wedding-events"></div>
    <section class="relative py-5 px-6">
        <div id="gallery"></div>
    </section>
    <div id="map"></div>
@else
    <!-- Locked features indicators -->
    <div class="max-w-5xl mx-auto px-6 py-6 space-y-6">
        <div class="bg-gray-50 border border-gray-200 rounded-2xl p-6 text-center text-gray-500">
            <p class="font-semibold text-lg mb-1">🔒 Schedule & Events Timeline</p>
            <p class="text-sm text-gray-400">Upgrade to the Premium Plan to customize your wedding event schedule timeline.</p>
        </div>
        <div class="bg-gray-50 border border-gray-200 rounded-2xl p-6 text-center text-gray-500">
            <p class="font-semibold text-lg mb-1">🔒 Photo Gallery Backup</p>
            <p class="text-sm text-gray-400">Upgrade to the Premium Plan to upload and back up memories in the photo gallery.</p>
        </div>
        <div class="bg-gray-50 border border-gray-200 rounded-2xl p-6 text-center text-gray-500">
            <p class="font-semibold text-lg mb-1">🔒 Map Directions</p>
            <p class="text-sm text-gray-400">Upgrade to the Premium Plan to add custom map navigation and directions for your guests.</p>
        </div>
    </div>
@endif

<section class="bg-pink-100 text-gray-800 py-10 px-6">
    <div class="max-w-6xl mx-auto space-y-6 text-center">

        {{-- Display Mode --}}
        <div class="space-y-4">
            <h2 class="text-2xl font-semibold font-playfair text-pink-700">
                {{ $coupleDetails->hashtag ?? "Not set" }}
            </h2>

            {{-- Format wedding date --}}
            <p class="text-gray-600">
                {{ \Carbon\Carbon::parse($wedding->wedding_date)->format('l jS F Y') }}
            </p>

            {{-- Branding --}}
            <p class="text-sm text-gray-500">
                {{ 'Built with ❤️ by Eaziwedding' }}
            </p>
        </div>

    </div>
</section>


<script>
    window.fromAdmin = @json(true);
</script>

@endsection
