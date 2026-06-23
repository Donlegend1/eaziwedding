<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://js.paystack.co/v2/inline.js"></script>
     <script src="https://js.stripe.com/v3/"></script>
    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.css" rel="stylesheet" />
</head>
<body class="bg-gray-100 text-gray-800">

<div class="min-h-screen flex">
  <!-- Sidebar -->
  <aside class="w-64 bg-black shadow-lg p-6 text-white">
    <div class="mb-10">
      <a href="/home" class="text-2xl font-bold"><img src="/logo/logo.png" alt="KingsleyKhord logo"></a>
    </div>
    <nav class="space-y-2">
      <a href="{{ route('admin.home') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('admin.home') ? 'bg-white/10 text-white shadow-sm' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
        <i class="fa fa-chart-line w-5 text-center"></i>
        <span class="font-medium">Dashboard</span>
      </a>
      <a href="{{ route('admin.users') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('admin.users*') ? 'bg-white/10 text-white shadow-sm' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
        <i class="fa fa-users w-5 text-center"></i>
        <span class="font-medium">Users</span>
      </a>
      <a href="{{ route('admin.weddings') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('admin.weddings*') ? 'bg-white/10 text-white shadow-sm' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
        <i class="fa fa-heart w-5 text-center"></i>
        <span class="font-medium">Weddings</span>
      </a>
      <a href="{{ route('admin.payments') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('admin.payments*') ? 'bg-white/10 text-white shadow-sm' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
        <i class="fa fa-credit-card w-5 text-center"></i>
        <span class="font-medium">Payments</span>
      </a>
   
      <div class="pt-4 mt-4 border-t border-white/5">
        <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-400 hover:text-white hover:bg-white/5 transition-all">
          <i class="fa fa-cog w-5 text-center"></i>
          <span class="font-medium">Settings</span>
        </a>
         <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-gray-400 hover:text-red-400 hover:bg-red-400/5 transition-all mt-1" type="submit" >
             <i class="fa fa-sign-out-alt w-5 text-center"></i> 
             <span class="font-medium">{{ __('Logout') }}</span>
          </button>
        </form>
      </div>
    </nav>
  </aside>

   @yield('content')
       
</div>

</body>
</html>
