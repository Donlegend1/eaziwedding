@extends("layouts.wedding")

@section("content")
<div id="wedding">
    {{-- This will be replaced by the React Wedding component --}}
    <div class="min-h-screen flex items-center justify-center">
        <div class="animate-pulse flex flex-col items-center">
            <div class="h-12 w-12 border-4 border-pink-500 border-t-transparent rounded-full animate-spin mb-4"></div>
            <p class="text-pink-600 font-playfair text-xl">Loading your special day...</p>
        </div>
    </div>
</div>
@endsection