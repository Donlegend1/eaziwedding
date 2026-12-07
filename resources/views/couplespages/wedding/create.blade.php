@extends('layouts.couples')

@section('content')

<section class="max-w-4xl mx-auto px-4 py-10">
    <h2 class="text-2xl font-bold mb-2">Create a wedding page</h2>
    <p class="text-gray-500 mb-6">Start with the couple names, date, and a public URL. You can finish the rest in the editor.</p>

    @if($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('weddings.store') }}" enctype="multipart/form-data" class="space-y-6 bg-white shadow-md rounded-lg p-6">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="groom_name" class="block font-medium">Groom name</label>
                <input type="text" name="groom_name" id="groom_name" required class="form-input w-full mt-1" value="{{ old('groom_name') }}">
            </div>
            <div>
                <label for="bride_name" class="block font-medium">Bride name</label>
                <input type="text" name="bride_name" id="bride_name" required class="form-input w-full mt-1" value="{{ old('bride_name') }}">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="wedding_date" class="block font-medium">Wedding date</label>
                <input type="date" name="wedding_date" id="wedding_date" required class="form-input w-full mt-1" value="{{ old('wedding_date') }}">
            </div>
            <div>
                <label for="wedding_time" class="block font-medium">Wedding time (optional)</label>
                <input type="time" name="wedding_time" id="wedding_time" class="form-input w-full mt-1" value="{{ old('wedding_time') }}">
            </div>
        </div>

        <div>
            <label for="white_venue" class="block font-medium">Ceremony venue</label>
            <input type="text" name="white_venue" id="white_venue" class="form-input w-full mt-1" value="{{ old('white_venue') }}" placeholder="Church, hall, or garden name">
        </div>

        <div>
            <label for="slogan" class="block font-medium">Slogan (optional)</label>
            <input type="text" name="slogan" id="slogan" class="form-input w-full mt-1" value="{{ old('slogan') }}" placeholder="Two hearts, one story">
        </div>

        <div>
            <label for="invitation_message" class="block font-medium">Invitation message</label>
            <textarea name="invitation_message" id="invitation_message" rows="4" class="form-textarea w-full mt-1">{{ old('invitation_message') }}</textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="rsvp_deadline" class="block font-medium">RSVP deadline (optional)</label>
                <input type="date" name="rsvp_deadline" id="rsvp_deadline" class="form-input w-full mt-1" value="{{ old('rsvp_deadline') }}">
            </div>
            <div>
                <label for="whatsapp_phone" class="block font-medium">Couple WhatsApp</label>
                <input type="text" name="whatsapp_phone" id="whatsapp_phone" class="form-input w-full mt-1" value="{{ old('whatsapp_phone') }}" placeholder="2348012345678">
                <p class="text-xs text-gray-500 mt-1">Guests will use this on the public page. Include country code, or a local 0-number.</p>
            </div>
        </div>

        <div>
            <label for="slug" class="block font-medium">Custom page URL (optional)</label>
            <div class="flex items-center gap-2 mt-1">
                <span class="text-sm text-gray-500">{{ url('/') }}/</span>
                <input type="text" name="slug" id="slug" class="form-input w-full" value="{{ old('slug') }}" placeholder="tunde-and-bisi-2026">
            </div>
            <p class="text-xs text-gray-500 mt-1">Letters, numbers, and hyphens only. Leave blank to generate from the couple names and date.</p>
        </div>

        <div>
            <label for="cover_photo" class="block font-medium">Cover photo</label>
            <input type="file" name="cover_photo" id="cover_photo" accept="image/*" class="form-input w-full mt-1">
        </div>

        <div>
            <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold px-6 py-2 rounded">
                Create wedding
            </button>
        </div>
    </form>
</section>

@endsection
