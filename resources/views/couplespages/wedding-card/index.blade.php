@extends('layouts.couples')

@section('title', 'Wedding card')

@section('content')
<section class="py-10 px-4">
    <div class="max-w-4xl mx-auto space-y-6">
        <div class="text-center space-y-2">
            <h2 class="text-3xl font-bold">Wedding Card Studio</h2>
            <p class="text-gray-500">Choose a theme, save it, download PNG/PDF, or copy a share link.</p>
            <a href="{{ route('weddings.edit', $wedding->slug) }}" class="inline-block text-sm text-indigo-600 hover:underline">Back to wedding editor</a>
        </div>
        <div id="wedding-card-studio"></div>
    </div>
</section>

<script>
    window.fromAdmin = true;
    window.weddingSlug = @json($wedding->slug);
    window.publicWeddingUrl = @json(url('/'.$wedding->slug));
</script>
@endsection
