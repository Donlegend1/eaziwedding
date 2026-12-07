@extends('layouts.couples')

@section('content')

<section class="bg-gray-50 dark:bg-gray-950 min-h-screen py-10 px-4">
    <div class="max-w-7xl mx-auto space-y-8">

        {{-- Header Section --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                    All Weddings
                </h1>
                <p class="text-gray-500 dark:text-gray-400 mt-1">
                    Manage and monitor all wedding websites in one place.
                </p>
            </div>

            <a href="/user/weddings/create"
               class="bg-black text-white px-6 py-2 rounded-xl shadow hover:bg-yellow-400 hover:text-black transition">
                + Create Wedding
            </a>
        </div>

        {{-- Card Container --}}
        <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-lg overflow-hidden">

            {{-- Table Header --}}
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-800 flex justify-between items-center">
                <h3 class="font-semibold text-gray-800 dark:text-gray-200">
                    Wedding List
                </h3>
                <span class="text-sm text-gray-500">
                    {{ $weddings->count() }} total
                </span>
            </div>

            {{-- Table --}}
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">

                    <thead class="bg-gray-50 dark:bg-gray-800 text-gray-600 dark:text-gray-300 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-4 text-left">Couple</th>
                            <th class="px-6 py-4 text-left">Date</th>
                            <th class="px-6 py-4 text-left">RSVPs</th>
                            <th class="px-6 py-4 text-left">Status</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">

                        @forelse ($weddings as $wedding)

                            @php
                                $isPast = \Carbon\Carbon::parse($wedding->wedding_date)->isPast();
                            @endphp

                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800 transition">

                                {{-- Couple --}}
                                <td class="px-6 py-5">
                                    <div class="font-semibold text-gray-900 dark:text-white">
                                        {{ "{$wedding->groom_name} & {$wedding->bride_name}" }}
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        /{{ $wedding->slug }}
                                    </div>
                                </td>

                                {{-- Date --}}
                                <td class="px-6 py-5 text-gray-600 dark:text-gray-300">
                                    {{ \Carbon\Carbon::parse($wedding->wedding_date)->format('M d, Y') }}
                                </td>

                                {{-- RSVP --}}
                                <td class="px-6 py-5">
                                    <span class="px-3 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300">
                                        {{ $wedding->rsvps_count ?? 0 }} Guests
                                    </span>
                                </td>

                                {{-- Status --}}
                                <td class="px-6 py-5">
                                    @if($isPast)
                                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-600 dark:bg-red-900/40 dark:text-red-300">
                                            Completed
                                        </span>
                                    @else
                                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-600 dark:bg-green-900/40 dark:text-green-300">
                                            Upcoming
                                        </span>
                                    @endif
                                </td>

                                {{-- Actions --}}
                                <td class="px-6 py-5 text-right">
                                    <div class="flex justify-end gap-3">

                                        <a href="/{{ $wedding->slug }}/weddings/edit"
                                           class="p-2 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-700 transition"
                                           title="Edit">
                                            <i class="fa fa-pen text-gray-600 dark:text-gray-300"></i>
                                        </a>

                                        <a href="{{ url('/'.$wedding->slug.'/rsvp-manager') }}"
                                           class="p-2 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-700 transition"
                                           title="RSVPs">
                                            <i class="fa fa-envelope text-gray-600 dark:text-gray-300"></i>
                                        </a>

                                        <a href="{{ url('/'.$wedding->slug.'/wedding-card') }}"
                                           class="p-2 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-700 transition"
                                           title="Wedding card">
                                            <i class="fa fa-id-card text-gray-600 dark:text-gray-300"></i>
                                        </a>

                                        <a href="{{ url('/'.$wedding->slug.'/event-schedule') }}"
                                           class="p-2 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-700 transition"
                                           title="Event card">
                                            <i class="fa fa-calendar text-gray-600 dark:text-gray-300"></i>
                                        </a>

                                        <a href="/{{ $wedding->slug }}"
                                           target="_blank"
                                           class="p-2 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-700 transition"
                                           title="View Website">
                                            <i class="fa fa-eye text-gray-600 dark:text-gray-300"></i>
                                        </a>

                                        <form method="POST" action="{{ route('weddings.destroy', $wedding->slug) }}" onsubmit="return confirm('Delete this wedding page? This cannot be undone.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 rounded-lg hover:bg-red-50 transition" title="Delete">
                                                <i class="fa fa-trash text-red-500"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            {{-- Empty State --}}
                            <tr>
                                <td colspan="5" class="px-6 py-16">
                                    <div class="flex flex-col items-center text-center">

                                        <div class="bg-pink-100 dark:bg-pink-900/30 text-pink-600 dark:text-pink-300 p-5 rounded-full mb-4">
                                            <i class="fa fa-heart text-2xl"></i>
                                        </div>

                                        <h4 class="text-lg font-semibold mb-2">
                                            No Weddings Yet
                                        </h4>

                                        <p class="text-gray-500 dark:text-gray-400 max-w-sm mb-6">
                                            You haven’t created any wedding websites yet. Start by creating your first wedding page.
                                        </p>

                                        <a href="/user/weddings/create"
                                           class="bg-black text-white px-6 py-2 rounded-xl hover:bg-yellow-400 hover:text-black transition">
                                            + Create First Wedding
                                        </a>

                                    </div>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

        </div>

    </div>
</section>

@endsection