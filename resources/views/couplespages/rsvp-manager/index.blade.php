@extends('layouts.couples')

@section('title', 'RSVPs')

@section('content')
<section class="min-h-screen py-10 px-4">
    <div class="max-w-6xl mx-auto space-y-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Guest RSVPs</h1>
                <p class="text-sm text-gray-500 mt-1">
                    {{ $wedding->groom_name }} & {{ $wedding->bride_name }}
                </p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('weddings.edit', $wedding->slug) }}" class="px-4 py-2 rounded-xl bg-gray-100 text-sm font-medium hover:bg-gray-200">Edit page</a>
                <a href="{{ url('/'.$wedding->slug.'/rsvp-manager?export=csv') }}" class="px-4 py-2 rounded-xl bg-black text-white text-sm font-medium hover:bg-gray-800">Export CSV</a>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white rounded-2xl p-5">
                <p class="text-xs uppercase tracking-widest text-gray-400">Attending</p>
                <p class="text-3xl font-semibold mt-2">{{ $attending }}</p>
            </div>
            <div class="bg-white rounded-2xl p-5">
                <p class="text-xs uppercase tracking-widest text-gray-400">Declined</p>
                <p class="text-3xl font-semibold mt-2">{{ $declined }}</p>
            </div>
            <div class="bg-white rounded-2xl p-5">
                <p class="text-xs uppercase tracking-widest text-gray-400">Guest seats</p>
                <p class="text-3xl font-semibold mt-2">{{ $guestCount }}</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex flex-wrap gap-2">
                <a href="{{ url('/'.$wedding->slug.'/rsvp-manager') }}" class="px-3 py-1.5 rounded-full text-sm {{ $attendance ? 'bg-gray-100' : 'bg-black text-white' }}">All</a>
                <a href="{{ url('/'.$wedding->slug.'/rsvp-manager?attendance=yes') }}" class="px-3 py-1.5 rounded-full text-sm {{ $attendance === 'yes' ? 'bg-black text-white' : 'bg-gray-100' }}">Attending</a>
                <a href="{{ url('/'.$wedding->slug.'/rsvp-manager?attendance=no') }}" class="px-3 py-1.5 rounded-full text-sm {{ $attendance === 'no' ? 'bg-black text-white' : 'bg-gray-100' }}">Declined</a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-500">
                        <tr>
                            <th class="px-6 py-3 text-left">Guest</th>
                            <th class="px-6 py-3 text-left">Attendance</th>
                            <th class="px-6 py-3 text-left">Seats</th>
                            <th class="px-6 py-3 text-left">Message</th>
                            <th class="px-6 py-3 text-right">Submitted</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($rsvps as $rsvp)
                            <tr>
                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-900">{{ $rsvp->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $rsvp->email }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $rsvp->attendance === 'yes' ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-100 text-gray-600' }}">
                                        {{ $rsvp->attendance === 'yes' ? 'Attending' : 'Declined' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">{{ $rsvp->guests }}</td>
                                <td class="px-6 py-4 text-gray-600 max-w-sm">{{ $rsvp->message ?: '—' }}</td>
                                <td class="px-6 py-4 text-right text-gray-500">{{ $rsvp->created_at->format('M j, Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-16 text-center text-gray-500">
                                    No RSVPs yet. Share your wedding page so guests can respond.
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
