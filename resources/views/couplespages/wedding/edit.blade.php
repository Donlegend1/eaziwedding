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

<section 
    class="relative py-5 px-6 "
>
  <div id="gallery"></div>
</section>
<div id="map"></div>

<section class="bg-pink-100 text-gray-800 py-10 px-6">
    <div class="max-w-6xl mx-auto space-y-6 text-center">

        {{-- Display Mode --}}
        <div class="space-y-4">
            <h2 class="text-2xl font-semibold font-playfair text-pink-700">
                {{ $coupleDetails->hashtag }}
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
