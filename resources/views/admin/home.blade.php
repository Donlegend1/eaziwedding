@extends("layouts.admin")

@section("content")

<div class="min-h-screen bg-gray-50 p-6 lg:p-8">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-semibold text-gray-900 tracking-tight">Admin Dashboard</h1>
            <p class="text-sm text-gray-500 mt-1">Overview of your application's performance and activity</p>
        </div>
        <div class="flex items-center gap-2 bg-white border border-gray-200 rounded-full px-4 py-2 text-sm text-gray-500 shadow-sm">
            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
            System Online
        </div>
    </div>

    {{-- Stat Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
            <div class="w-10 h-10 bg-violet-50 text-violet-600 rounded-xl flex items-center justify-center mb-4">
                <i class="fa fa-users text-lg"></i>
            </div>
            <p class="text-xs font-medium text-gray-400 uppercase tracking-widest mb-1">Total Users</p>
            <p class="text-3xl font-semibold text-gray-900">{{ $totalUsers }}</p>
        </div>
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
            <div class="w-10 h-10 bg-pink-50 text-pink-600 rounded-xl flex items-center justify-center mb-4">
                <i class="fa fa-heart text-lg"></i>
            </div>
            <p class="text-xs font-medium text-gray-400 uppercase tracking-widest mb-1">Total Weddings</p>
            <p class="text-3xl font-semibold text-gray-900">{{ $totalWeddings }}</p>
        </div>
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
            <div class="w-10 h-10 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center mb-4">
                <i class="fa fa-globe text-lg"></i>
            </div>
            <p class="text-xs font-medium text-gray-400 uppercase tracking-widest mb-1">Published</p>
            <p class="text-3xl font-semibold text-emerald-600">{{ $publishedWeddings }}</p>
        </div>
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
            <div class="w-10 h-10 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center mb-4">
                <i class="fa fa-credit-card text-lg"></i>
            </div>
            <p class="text-xs font-medium text-gray-400 uppercase tracking-widest mb-1">Total Revenue</p>
            <p class="text-3xl font-semibold text-gray-900">₦{{ number_format($totalRevenue) }}</p>
        </div>
    </div>

    <div class="grid lg:grid-cols-2 gap-8">
        {{-- Recent Users --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-widest">Recent Users</h2>
                <a href="{{ route('admin.users') }}" class="text-xs font-medium text-violet-600 hover:text-violet-700">View All</a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100 text-sm">
                    <thead>
                        <tr class="bg-gray-50/50">
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase">User</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase">Weddings</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-400 uppercase">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach ($users->take(5) as $user)
                            <tr class="hover:bg-gray-50/50 transition-colors">
                                <td class="px-6 py-4">
                                    <p class="font-medium text-gray-900">{{ $user->name }}</p>
                                    <p class="text-xs text-gray-400">{{ $user->email }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-600 text-[11px] font-semibold px-2 py-0.5 rounded-full">
                                        {{ $user->weddings->count() }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('admin.users.show', $user->id) }}" class="text-gray-400 hover:text-violet-600"><i class="fa fa-eye"></i></a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Recent Weddings --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-widest">Recent Weddings</h2>
                <a href="{{ route('admin.weddings') }}" class="text-xs font-medium text-pink-600 hover:text-pink-700">View All</a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100 text-sm">
                    <thead>
                        <tr class="bg-gray-50/50">
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase">Wedding</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase">Owner</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-400 uppercase">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach ($recentWeddings as $wedding)
                            <tr class="hover:bg-gray-50/50 transition-colors">
                                <td class="px-6 py-4">
                                    <p class="font-medium text-gray-900">{{ $wedding->bride_name }} & {{ $wedding->groom_name }}</p>
                                    <p class="text-xs text-gray-400">{{ $wedding->wedding_date->format('M j, Y') }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-xs font-medium text-gray-700">{{ $wedding->user->name }}</p>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('admin.weddings.show', $wedding->slug) }}" class="text-gray-400 hover:text-pink-600"><i class="fa fa-eye"></i></a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection