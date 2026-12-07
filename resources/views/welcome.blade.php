@extends("layouts.app")

@section('title', 'EaziWedding - Create Your Perfect Wedding Website & Digital Invitations')
@section('meta_description', 'EaziWedding is the easiest way to design a beautiful, personalized wedding website, create digital & downloadable invites, collect RSVPs, and manage your guest list online—all in one place.')
@section('meta_keywords', 'wedding website builder, digital wedding invitations, online RSVP manager, wedding registry, wedding planning tools, couple website')

@section("content")
<!-- Structured Schema.org Markup for SoftwareApplication -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "SoftwareApplication",
  "name": "EaziWedding",
  "operatingSystem": "All",
  "applicationCategory": "BusinessApplication",
  "offers": {
    "@type": "AggregateOffer",
    "lowPrice": "10000",
    "highPrice": "15000",
    "priceCurrency": "NGN"
  },
  "description": "EaziWedding helps couples create personalized wedding websites, design digital and downloadable invitations, collect RSVPs, and manage guest lists effortlessly.",
  "publisher": {
    "@type": "Organization",
    "name": "EaziWedding",
    "url": "{{ url('/') }}",
    "logo": "{{ asset('logo/logoblack2.png') }}"
  }
}
</script>

@include('components.hero')
@include('components.work')
@include('components.features')
@include('components.demo')
@include('components.pricing')
@include('components.testimonial')
@include('components.faq')
@include('components.conversion')

@endsection