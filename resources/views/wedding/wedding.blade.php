@extends("layouts.wedding")

@section("content")

<div id="wedding">

</div>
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

@endsection