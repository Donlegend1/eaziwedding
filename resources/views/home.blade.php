@extends('layouts.couples')

@section('title', 'Dashboard')

@section('content')

<div class="space-y-8 p-5">

    {{-- Greeting Section --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold">Welcome back, {{ auth()->user()->name }} 👋</h1>
            <p class="text-gray-500 dark:text-gray-400">
                You are managing <span class="font-semibold">{{ $weddingCount }}</span> wedding websites.
            </p>
        </div>

        <a href="/user/weddings/create"
           class="bg-black text-white px-5 py-2 rounded-xl shadow hover:bg-yellow-400 hover:text-black transition">
            + Create New Wedding
        </a>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

        {{-- Total Weddings --}}
        <div class="bg-white dark:bg-gray-900 p-6 rounded-2xl shadow hover:shadow-lg transition">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm text-gray-500">Total Weddings</p>
                    <p class="text-3xl font-bold mt-2">{{ $weddingCount ?? 0 }}</p>
                </div>
                <div class="bg-pink-100 text-pink-600 p-3 rounded-xl">
                    <i class="fa fa-heart"></i>
                </div>
            </div>
        </div>

        {{-- This Month --}}
        <div class="bg-white dark:bg-gray-900 p-6 rounded-2xl shadow hover:shadow-lg transition">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm text-gray-500">This Month</p>
                    <p class="text-3xl font-bold mt-2">{{ $thisMonth }}</p>
                </div>
                <div class="bg-blue-100 text-blue-600 p-3 rounded-xl">
                    <i class="fa fa-calendar-day"></i>
                </div>
            </div>
        </div>

        {{-- Pending RSVPs --}}
        <div class="bg-white dark:bg-gray-900 p-6 rounded-2xl shadow hover:shadow-lg transition">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm text-gray-500">RSVPs received</p>
                    <p class="text-3xl font-bold mt-2">{{ $rsvpCount ?? 0 }}</p>
                </div>
                <div class="bg-yellow-100 text-yellow-600 p-3 rounded-xl">
                    <i class="fa fa-envelope"></i>
                </div>
            </div>
        </div>

        {{-- Milestone --}}
        <div class="bg-gradient-to-r from-green-500 to-emerald-600 text-white p-6 rounded-2xl shadow-lg">
            <p class="text-sm opacity-80">Milestone 🎉</p>
            <p class="text-lg font-semibold mt-2">
                You just launched your {{ $weddingCount }} wedding website!
            </p>
        </div>

    </div>

    {{-- Recent Weddings Section --}}
    <div class="bg-white dark:bg-gray-900 rounded-2xl shadow p-6">

        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold">Recent Weddings</h3>
            <a href="/user/weddings" class="text-sm text-yellow-500 hover:underline">
                View all
            </a>
        </div>

        <div class="space-y-4">

            @forelse($recentWeddings as $wedding)
                <div class="flex justify-between items-center p-4 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                    <div>
                        <p class="font-semibold">{{ $wedding->groom_name }} & {{ $wedding->bride_name }}</p>
                        <p class="text-sm text-gray-500">{{ \Carbon\Carbon::parse($wedding->wedding_date)->format('M d, Y') }}</p>
                    </div>

                    <a href="{{ route('weddings.edit', $wedding->slug) }}"
                    class="text-sm bg-gray-200 dark:bg-gray-700 px-3 py-1 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition">
                        Manage
                    </a>
                </div>

            @empty

                {{-- Empty State --}}
                <div class="flex flex-col items-center justify-center text-center py-12 border-2 border-dashed border-gray-200 dark:border-gray-700 rounded-2xl">

                    <div class="bg-pink-100 dark:bg-pink-900/30 text-pink-600 dark:text-pink-300 p-4 rounded-full mb-4">
                        <i class="fa fa-heart text-2xl"></i>
                    </div>

                    <h4 class="text-lg font-semibold mb-2">
                        No Recent Weddings Yet
                    </h4>

                    <p class="text-gray-500 dark:text-gray-400 max-w-sm mb-6">
                        You haven't created any wedding websites yet. Start by creating your first wedding page to manage guests, RSVP, schedules and more.
                    </p>

                    <a href="/user/weddings/create"
                    class="bg-black text-white px-6 py-2 rounded-xl hover:bg-yellow-400 hover:text-black transition">
                        + Create Your First Wedding
                    </a>

                </div>

            @endforelse

        </div>

    </div>

</div>

@endsection
