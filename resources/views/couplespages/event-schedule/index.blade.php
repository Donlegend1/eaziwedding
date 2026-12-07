@extends('layouts.couples')

@section('title', 'Event cards')

@section('content')
<section class="py-10 px-4">
    <div class="max-w-4xl mx-auto space-y-6">
        <div class="text-center space-y-2">
            <h2 class="text-3xl font-bold">Event Card Studio</h2>
            <p class="text-gray-500">Export your schedule as an image or PDF for guests.</p>
            <a href="{{ route('weddings.edit', $wedding->slug) }}" class="inline-block text-sm text-indigo-600 hover:underline">Back to wedding editor</a>
        </div>
        <div id="event-card-studio"></div>
    </div>
</section>

<script>
    window.fromAdmin = true;
    window.weddingSlug = @json($wedding->slug);
    window.weddingCoverPhoto = @json($wedding->cover_photo);
    window.weddingPlan = @json($wedding->plan ?? 'basic');
    window.weddingEvents = @json($events);
</script>
@endsection
