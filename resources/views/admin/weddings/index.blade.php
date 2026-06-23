@extends("layouts.admin")

@section("content")

<div class="min-h-screen bg-gray-50 p-6 lg:p-8">

  {{-- Page Header --}}
  <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-8">
    <div>
      <h1 class="text-3xl font-semibold text-gray-900 tracking-tight">Weddings</h1>
      <p class="text-sm text-gray-500 mt-1">Manage all wedding events across the platform</p>
    </div>
    <div class="flex items-center gap-2 self-start sm:self-auto bg-white border border-gray-200 rounded-full px-4 py-2 text-sm text-gray-500 shadow-sm">
      <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
      Live management
    </div>
  </div>

  {{-- Stat Cards --}}
  <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
      <p class="text-xs font-medium text-gray-400 uppercase tracking-widest mb-2">Total Events</p>
      <p class="text-4xl font-light text-gray-900">{{ $totalWeddings }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
      <p class="text-xs font-medium text-gray-400 uppercase tracking-widest mb-2">Published</p>
      <p class="text-4xl font-light text-emerald-600">{{ $publishedCount }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
      <p class="text-xs font-medium text-gray-400 uppercase tracking-widest mb-2">Unpublished</p>
      <p class="text-4xl font-light text-amber-500">{{ $unpublishedCount }}</p>
    </div>
  </div>

  {{-- Main Table Card --}}
  <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

    {{-- Toolbar --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 px-6 py-4 border-b border-gray-100">
      <form action="{{ route('admin.weddings') }}" method="GET" class="flex items-center gap-3 bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 w-full sm:w-80">
        <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
        </svg>
        <input
          type="text"
          name="search"
          value="{{ request('search') }}"
          placeholder="Search by couple or location…"
          class="bg-transparent text-sm text-gray-700 placeholder-gray-400 outline-none w-full"
        />
      </form>
      <p class="text-xs text-gray-400 shrink-0">
        Showing {{ $weddings->firstItem() }}–{{ $weddings->lastItem() }} of {{ $weddings->total() }} events
      </p>
    </div>

    {{-- Table --}}
    <div class="overflow-x-auto">
      <table class="min-w-full divide-y divide-gray-100">
        <thead>
          <tr class="bg-gray-50">
            <th class="px-6 py-3 text-left text-[11px] font-semibold text-gray-400 uppercase tracking-widest">Couple</th>
            <th class="px-6 py-3 text-left text-[11px] font-semibold text-gray-400 uppercase tracking-widest">Date</th>
            <th class="px-6 py-3 text-left text-[11px] font-semibold text-gray-400 uppercase tracking-widest">Location</th>
            <th class="px-6 py-3 text-left text-[11px] font-semibold text-gray-400 uppercase tracking-widest">Owner</th>
            <th class="px-6 py-3 text-left text-[11px] font-semibold text-gray-400 uppercase tracking-widest">Status</th>
            <th class="px-6 py-3 text-right text-[11px] font-semibold text-gray-400 uppercase tracking-widest">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
          @foreach ($weddings as $wedding)
            <tr class="hover:bg-gray-50/70 transition-colors group">
              <td class="px-6 py-4 whitespace-nowrap">
                <p class="text-sm font-medium text-gray-900">{{ $wedding->bride_name }} & {{ $wedding->groom_name }}</p>
                <p class="text-xs text-gray-400">#{{ $wedding->id }} · {{ $wedding->slug }}</p>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <p class="text-sm text-gray-600">{{ $wedding->wedding_date->format('M j, Y') }}</p>
                <p class="text-xs text-gray-400">{{ $wedding->wedding_date->diffForHumans() }}</p>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <p class="text-sm text-gray-600">{{ $wedding->state ?? 'N/A' }}</p>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                {{ $wedding->user->name }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                @if($wedding->is_published)
                  <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-600 text-xs font-medium px-3 py-1 rounded-full border border-emerald-100">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                    Published
                  </span>
                @else
                  <span class="inline-flex items-center gap-1.5 bg-amber-50 text-amber-600 text-xs font-medium px-3 py-1 rounded-full border border-amber-100">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                    Draft
                  </span>
                @endif
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                    <a href="{{ route('admin.weddings.show', $wedding->slug) }}" class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:text-pink-600 hover:bg-pink-50 transition-colors">
                        <i class="fa fa-eye"></i>
                    </a>
                    <form action="{{ route('admin.wedding.delete', $wedding->id) }}" method="POST" onsubmit="return confirm('Delete this wedding permanently?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:text-red-500 hover:bg-red-50 transition-colors">
                            <i class="fa fa-trash"></i>
                        </button>
                    </form>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div class="px-6 py-4 border-t border-gray-100 flex justify-end">
      {{ $weddings->links() }}
    </div>

  </div>
</div>

@endsection
