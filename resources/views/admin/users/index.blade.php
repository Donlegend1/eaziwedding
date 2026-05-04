@extends("layouts.admin")

@section("content")

<div class="min-h-screen bg-gray-50 p-6 lg:p-8">

  {{-- Page Header --}}
  <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-8">
    <div>
      <h1 class="text-3xl font-semibold text-gray-900 tracking-tight">Users</h1>
      <p class="text-sm text-gray-500 mt-1">Manage registered accounts and their wedding events</p>
    </div>
    <div class="flex items-center gap-2 self-start sm:self-auto bg-white border border-gray-200 rounded-full px-4 py-2 text-sm text-gray-500 shadow-sm">
      <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
      Live data
    </div>
  </div>

  {{-- Stat Cards --}}
  <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
      <p class="text-xs font-medium text-gray-400 uppercase tracking-widest mb-2">Total Users</p>
      <p class="text-4xl font-light text-gray-900">{{ $users->total() }}</p>
      <p class="text-xs text-gray-400 mt-2">All registered accounts</p>
    </div>
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
      <p class="text-xs font-medium text-gray-400 uppercase tracking-widest mb-2">With Weddings</p>
      <p class="text-4xl font-light text-gray-900">{{ $weddingCount }}</p>
      <p class="text-xs text-gray-400 mt-2">Users with at least one event</p>
    </div>
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
      <p class="text-xs font-medium text-gray-400 uppercase tracking-widest mb-2">New This Month</p>
      <p class="text-4xl font-light text-emerald-500">+{{ $users->getCollection()->where('created_at', '>=', now()->subMonth())->count() }}</p>
      <p class="text-xs text-gray-400 mt-2">Registered in the last 30 days</p>
    </div>
  </div>

  {{-- Main Table Card --}}
  <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

    {{-- Toolbar --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 px-6 py-4 border-b border-gray-100">
      <form action="{{ route('admin.users') }}" method="GET" class="flex items-center gap-3 bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 w-full sm:w-80">
        <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
        </svg>
        <input
          type="text"
          name="search"
          value="{{ request('search') }}"
          placeholder="Search by name or email…"
          class="bg-transparent text-sm text-gray-700 placeholder-gray-400 outline-none w-full"
        />
        @if(request('search'))
            <a href="{{ route('admin.users') }}" class="text-gray-400 hover:text-gray-600">
                <i class="fa fa-times-circle"></i>
            </a>
        @endif
      </form>
      <p class="text-xs text-gray-400 shrink-0">
        Showing {{ $users->firstItem() }}–{{ $users->lastItem() }} of {{ $users->total() }} users
      </p>
    </div>

    {{-- Table --}}
    <div class="overflow-x-auto">
      <table class="min-w-full divide-y divide-gray-100">
        <thead>
          <tr class="bg-gray-50">
            <th class="px-6 py-3 text-left text-[11px] font-semibold text-gray-400 uppercase tracking-widest w-1/4">User</th>
            <th class="px-6 py-3 text-left text-[11px] font-semibold text-gray-400 uppercase tracking-widest w-1/4">Email</th>
            <th class="px-6 py-3 text-left text-[11px] font-semibold text-gray-400 uppercase tracking-widest">Weddings</th>
            <th class="px-6 py-3 text-left text-[11px] font-semibold text-gray-400 uppercase tracking-widest">Joined</th>
            <th class="px-6 py-3 text-left text-[11px] font-semibold text-gray-400 uppercase tracking-widest">Status</th>
            <th class="px-6 py-3 text-right text-[11px] font-semibold text-gray-400 uppercase tracking-widest">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
          @foreach ($users as $user)
            @php
              $initials = collect(explode(' ', $user->name))
                ->map(fn($w) => strtoupper($w[0] ?? ''))
                ->take(2)
                ->join('');
              $count = $user->weddings->count();
              $colors = [
                'bg-violet-100 text-violet-600',
                'bg-pink-100 text-pink-600',
                'bg-sky-100 text-sky-600',
                'bg-amber-100 text-amber-600',
                'bg-emerald-100 text-emerald-600',
                'bg-rose-100 text-rose-600',
              ];
              $color = $colors[crc32($user->name) % count($colors)];
              $isNew = $user->created_at >= now()->subMonth();
            @endphp
            <tr class="hover:bg-gray-50/70 transition-colors group">

              {{-- Name + Avatar --}}
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center gap-3">
                  <div class="w-9 h-9 rounded-full flex items-center justify-center text-xs font-semibold shrink-0 {{ $color }}">
                    {{ $initials }}
                  </div>
                  <div>
                    <p class="text-sm font-medium text-gray-900">{{ $user->name }}</p>
                    <p class="text-xs text-gray-400">ID #{{ $user->id }}</p>
                  </div>
                </div>
              </td>

              {{-- Email --}}
              <td class="px-6 py-4 whitespace-nowrap">
                <span class="text-sm text-gray-600">{{ $user->email }}</span>
              </td>

              {{-- Weddings --}}
              <td class="px-6 py-4 whitespace-nowrap">
                @if($count > 0)
                  <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 text-xs font-medium px-3 py-1 rounded-full border border-emerald-100">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                    {{ $count }} {{ Str::plural('wedding', $count) }}
                  </span>
                @else
                  <span class="inline-flex items-center gap-1.5 bg-gray-100 text-gray-400 text-xs font-medium px-3 py-1 rounded-full">
                    None
                  </span>
                @endif
              </td>

              {{-- Joined --}}
              <td class="px-6 py-4 whitespace-nowrap">
                <p class="text-sm text-gray-600">{{ $user->created_at->format('M j, Y') }}</p>
                <p class="text-xs text-gray-400">{{ $user->created_at->diffForHumans() }}</p>
              </td>

              {{-- Status --}}
              <td class="px-6 py-4 whitespace-nowrap">
                @if($isNew)
                  <span class="inline-flex items-center gap-1.5 bg-violet-50 text-violet-600 text-xs font-medium px-3 py-1 rounded-full border border-violet-100">
                    <span class="w-1.5 h-1.5 rounded-full bg-violet-400"></span>
                    New
                  </span>
                @else
                  <span class="inline-flex items-center gap-1.5 bg-gray-100 text-gray-500 text-xs font-medium px-3 py-1 rounded-full">
                    Active
                  </span>
                @endif
              </td>

              {{-- Actions --}}
              <td class="px-6 py-4 whitespace-nowrap text-right">
                <div class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                  
                    <a
                    href="{{ route('admin.users.show', $user->id) }}"
                    title="View Details"
                    class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:text-violet-600 hover:bg-violet-50 transition-colors"
                    >
                    <i class="fa fa-eye text-sm"></i>
                  </a>

                  <a
                  
                    href="/admin/users/{{ $user->id }}/delete"
                    title="Delete User"
                    onclick="return confirm('Are you sure you want to delete this user and all their weddings?')"
                    class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:text-red-500 hover:bg-red-50 transition-colors"
                  >
                    <i class="fa fa-trash text-sm"></i>
                  </a>
                </div>
              </td>

            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    {{-- Pagination --}}
    <div class="px-6 py-4 border-t border-gray-100 flex justify-end">
      {{ $users->links() }}
    </div>

  </div>
</div>

@endsection