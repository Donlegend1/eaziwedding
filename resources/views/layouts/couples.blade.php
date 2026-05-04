<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="KingsleyKhord is a platform that connects you with the best service providers in your area. Whether you're looking for a plumber, electrician, or any other service, we've got you covered.">
    <meta name="keywords" content="KingsleyKhord, service providers, local services, find services, connect with service providers">
    <meta name="author" content="LengendOSA Consultants">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#FFD736">
    <meta name="google-site-verification" content="your-google-site-verification-code" />
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="manifest" href="/site.webmanifest">
   
    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script type="text/javascript" src="https://assets.calendly.com/assets/external/widget.js" async></script>
    <script src="https://js.paystack.co/v2/inline.js" ></script>
    <link href="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.css" rel="stylesheet" />

    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/app.js']) 

</head>
<body 
    class="bg-gray-100 dark:bg-gray-950" 
    x-data="{ sidebarOpen: false, logoutModal: false }"
>

<div class="flex h-screen overflow-hidden">

    {{-- Mobile Overlay --}}
    <div 
        x-show="sidebarOpen"
        x-transition.opacity
        @click="sidebarOpen = false"
        class="fixed inset-0 bg-black/50 z-40 md:hidden"
    ></div>

    {{-- Sidebar --}}
    <aside 
        class="fixed md:static inset-y-0 left-0 w-64 bg-white dark:bg-gray-900 shadow-lg z-50 transform md:translate-x-0 transition-transform duration-300"
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'"
    >

        <div class="p-6 border-b dark:border-gray-800 flex justify-between items-center">
            <h1 class="text-xl font-bold"><a href='/'>💍 Wedding Admin</a> </h1>

            {{-- Close button (mobile only) --}}
            <button @click="sidebarOpen = false" class="md:hidden text-gray-500">
                <i class="fa fa-times text-lg"></i>
            </button>
        </div>

        <nav class="flex-1 p-4 space-y-2">

            <a href="/home"
               class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition">
                <i class="fa fa-home"></i>
                Dashboard
            </a>

            <a href="/user/weddings"
               class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition">
                <i class="fa fa-heart"></i>
                Weddings
            </a>

            <a href="#"
               class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition">
                <i class="fa fa-users"></i>
                Guests
            </a>

            <a href="#"
               class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition">
                <i class="fa fa-chart-line"></i>
                Analytics
            </a>

        </nav>

        <div class="p-4 border-t dark:border-gray-800">

            <button 
                @click="logoutModal = true"
                class="w-full bg-red-500 text-white py-2 rounded-lg hover:bg-red-600 transition"
            >
                Logout
            </button>

        </div>

    </aside>

    {{-- Main Area --}}
    <div class="flex-1 flex flex-col overflow-y-auto">

        {{-- Topbar --}}
        <header class="bg-white dark:bg-gray-900 shadow px-6 py-4 flex justify-between items-center">

            <div class="flex items-center gap-4">

                {{-- Hamburger (mobile only) --}}
                <button 
                    @click="sidebarOpen = true"
                    class="md:hidden text-gray-700 dark:text-gray-300"
                >
                    <i class="fa fa-bars text-xl"></i>
                </button>

                <h2 class="text-lg font-semibold">
                    @yield('title', 'Dashboard')
                </h2>
            </div>

            <div class="flex items-center gap-4">
                <span class="text-sm text-gray-500">
                    {{ auth()->user()->name }}
                </span>

                <div class="w-10 h-10 bg-gray-300 rounded-full"></div>
            </div>

        </header>

        <main class="flex-grow">
            <div id="whats-app"></div>
            @yield('content')
        </main>

        <footer class="bg-gray-100 dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 py-5">
            <div class="max-w-7xl mx-auto px-4 flex justify-center text-sm text-gray-500 dark:text-gray-400">
                &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
            </div>
        </footer>

    </div>

    </div>
    {{-- Logout Modal --}}
    <div 
        x-show="logoutModal"
        x-transition
        class="fixed inset-0 flex items-center justify-center z-50"
        style="display: none;"
    >

        {{-- Overlay --}}
        <div 
            @click="logoutModal = false"
            class="absolute inset-0 bg-black/50 backdrop-blur-sm"
        ></div>

        {{-- Modal Card --}}
        <div 
            class="relative bg-white dark:bg-gray-900 rounded-2xl shadow-xl w-full max-w-md p-6"
        >
            <h3 class="text-lg font-semibold mb-3">
                Confirm Logout
            </h3>

            <p class="text-gray-600 dark:text-gray-400 mb-6">
                Are you sure you want to log out of your account?
            </p>

            <div class="flex justify-end gap-3">

                {{-- Cancel --}}
                <button 
                    @click="logoutModal = false"
                    class="px-4 py-2 rounded-lg bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600 transition"
                >
                    Cancel
                </button>

                {{-- Confirm Logout --}}
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button 
                        type="submit"
                        class="px-4 py-2 rounded-lg bg-red-500 text-white hover:bg-red-600 transition"
                    >
                        Yes, Logout
                    </button>
                </form>

            </div>
        </div>
    </div>
</body>
</html>
