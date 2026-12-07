@extends("layouts.admin")

@section("content")

<div class="min-h-screen bg-gray-50 p-6 lg:p-8">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-semibold text-gray-900 tracking-tight">Revenue & Payments</h1>
            <p class="text-sm text-gray-500 mt-1">Monitor platform income and transaction history</p>
        </div>
        <div class="flex items-center gap-2 self-start sm:self-auto bg-white border border-gray-200 rounded-full px-4 py-2 text-sm text-gray-500 shadow-sm">
            <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
            Financial Metrics
        </div>
    </div>

    {{-- Financial Stats --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-24 h-24 bg-emerald-50 rounded-bl-full -mr-8 -mt-8 opacity-50"></div>
            <p class="text-xs font-medium text-gray-400 uppercase tracking-widest mb-2">Total Revenue</p>
            <p class="text-4xl font-light text-emerald-600">₦{{ number_format($totalRevenue) }}</p>
            <p class="text-xs text-gray-400 mt-2">From {{ $totalTransactions }} successful payments</p>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <p class="text-xs font-medium text-gray-400 uppercase tracking-widest mb-2">Pending Revenue</p>
            <p class="text-4xl font-light text-amber-500">₦{{ number_format($pendingRevenue) }}</p>
            <p class="text-xs text-gray-400 mt-2">From unpublished/pending events</p>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <p class="text-xs font-medium text-gray-400 uppercase tracking-widest mb-2">Success Rate</p>
            @php
                $total = \App\Models\Wedding::count();
                $rate = $total > 0 ? round(($totalTransactions / $total) * 100, 1) : 0;
            @endphp
            <p class="text-4xl font-light text-violet-600">{{ $rate }}%</p>
            <p class="text-xs text-gray-400 mt-2">Conversion of created weddings</p>
        </div>
    </div>

    {{-- Transactions Table --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        
        {{-- Toolbar --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 px-6 py-4 border-b border-gray-100">
            <form action="{{ route('admin.payments') }}" method="GET" class="flex items-center gap-3 bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 w-full sm:w-80">
                <i class="fa fa-search text-gray-400"></i>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search by couple name…"
                    class="bg-transparent text-sm text-gray-700 placeholder-gray-400 outline-none w-full"
                />
            </form>
            <p class="text-xs text-gray-400 shrink-0">
                Showing {{ $payments->firstItem() ?? 0 }}–{{ $payments->lastItem() ?? 0 }} of {{ $payments->total() }} transactions
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="px-6 py-3 text-left text-[11px] font-semibold text-gray-400 uppercase tracking-widest">Transaction ID</th>
                        <th class="px-6 py-3 text-left text-[11px] font-semibold text-gray-400 uppercase tracking-widest">Wedding</th>
                        <th class="px-6 py-3 text-left text-[11px] font-semibold text-gray-400 uppercase tracking-widest">Owner</th>
                        <th class="px-6 py-3 text-left text-[11px] font-semibold text-gray-400 uppercase tracking-widest">Amount</th>
                        <th class="px-6 py-3 text-left text-[11px] font-semibold text-gray-400 uppercase tracking-widest">Status</th>
                        <th class="px-6 py-3 text-right text-[11px] font-semibold text-gray-400 uppercase tracking-widest">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 text-sm">
                    @forelse ($payments as $payment)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="font-mono text-gray-500">{{ $payment->reference }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($payment->wedding)
                                    <a href="{{ route('admin.weddings.show', $payment->wedding->slug) }}" class="font-medium text-gray-900 hover:text-pink-600 transition-colors">
                                        {{ $payment->wedding->bride_name }} & {{ $payment->wedding->groom_name }}
                                    </a>
                                @else
                                    <span class="text-gray-400">Removed</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-500">
                                {{ $payment->user->name ?? '—' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap font-semibold text-gray-900">
                                ₦{{ number_format($payment->amount) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 text-xs font-medium px-3 py-1 rounded-full
                                    {{ $payment->status === 'success' ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }}">
                                    {{ ucfirst($payment->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-gray-500">
                                {{ ($payment->paid_at ?? $payment->updated_at)->format('M j, Y H:i') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-sm text-gray-400">No payments yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-gray-100 flex justify-end">
            {{ $payments->links() }}
        </div>
    </div>
</div>

@endsection
