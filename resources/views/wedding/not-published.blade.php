@extends("layouts.wedding")

@section('content')
<section class="min-h-screen flex flex-col justify-center items-center bg-gray-50 px-4">
    <div class="bg-white p-10 rounded-xl shadow-md text-center max-w-md w-full">
        <h1 class="text-3xl font-bold text-gray-800 mb-4">
            @if(session('error'))
                🚫 Page Expired
            @else
                🚫 Wedding Not Published
            @endif
        </h1>
        <p class="text-gray-600 mb-6">
            @if(session('error'))
                {{ session('error') }} This page was on the Basic Plan and has expired.
            @else
                The wedding page you are trying to access has not been published yet.
                Please check back later or contact the administrator.
            @endif
        </p>
        <a href="/" class="inline-block px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
            Go Back Home
        </a>
    </div>
</section>
@endsection