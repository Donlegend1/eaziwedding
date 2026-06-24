@extends("layouts.wedding")

@section('title', ($wedding->groom_name ?? 'Groom') . ' & ' . ($wedding->bride_name ?? 'Bride') . '\'s Wedding Website' . ($wedding->slogan ? ' - ' . $wedding->slogan : ''))
@section('meta_description', 'Join us in celebrating the wedding of ' . ($wedding->groom_name ?? 'Groom') . ' and ' . ($wedding->bride_name ?? 'Bride') . ' on ' . ($wedding->wedding_date ? $wedding->wedding_date->format('F d, Y') : 'our special day') . '. View our schedule, photos, venue directions, and RSVP online.')
@section('meta_keywords', ($wedding->groom_name ?? '') . ', ' . ($wedding->bride_name ?? '') . ', wedding, wedding website, RSVP, ' . ($coupleDetails->hashtag ?? ''))
@section('og_image', $wedding->cover_photo ? asset('storage/' . $wedding->cover_photo) : asset('images/default-banner.webp'))

@section("content")
<!-- Structured Schema.org Markup for Wedding Event -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Event",
  "name": "{{ ($wedding->groom_name ?? 'Groom') }} & {{ ($wedding->bride_name ?? 'Bride') }}'s Wedding",
  "startDate": "{{ $wedding->wedding_date ? $wedding->wedding_date->format('Y-m-d') : '' }}",
  "endDate": "{{ $wedding->wedding_date ? $wedding->wedding_date->format('Y-m-d') : '' }}",
  "eventStatus": "https://schema.org/EventScheduled",
  "eventAttendanceMode": "https://schema.org/OfflineEventAttendanceMode",
  "location": {
    "@type": "Place",
    "name": "{{ $wedding->white_venue ?? ($wedding->trad_venue ?? 'Wedding Venue') }}",
    "address": {
      "@type": "PostalAddress",
      "streetAddress": "{{ $wedding->white_venue ?? ($wedding->trad_venue ?? '') }}",
      "addressLocality": "{{ $wedding->white_venue ?? ($wedding->trad_venue ?? '') }}"
    }
  },
  "image": [
    "{{ $wedding->cover_photo ? asset('storage/' . $wedding->cover_photo) : asset('images/default-banner.webp') }}"
  ],
  "description": "Celebrating the wedding of {{ ($wedding->groom_name ?? 'Groom') }} and {{ ($wedding->bride_name ?? 'Bride') }}. RSVP, see details, event schedules, and photo gallery."
}
</script>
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