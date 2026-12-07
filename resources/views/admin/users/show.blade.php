@extends("layouts.admin")

@section("content")

<div class="min-h-screen bg-gray-50 p-6 lg:p-8">

    {{-- Back --}}
    <a href="{{ route('admin.users') }}" class="inline-flex items-center gap-2 text-sm text-gray-400 hover:text-gray-700 transition-colors mb-6">
        <i class="fa fa-arrow-left text-xs"></i> Back to users
    </a>

    {{-- Success --}}
    @if(session('success'))
        <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-100 text-emerald-700 px-4 py-3 rounded-xl mb-6 text-sm">
            <i class="fa fa-check-circle text-emerald-400"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- Page Header --}}
    @php
        $initials = collect(explode(' ', $user->name))->map(fn($w) => strtoupper($w[0] ?? ''))->take(2)->join('');
        $colors = ['bg-violet-100 text-violet-600','bg-pink-100 text-pink-600','bg-sky-100 text-sky-600','bg-amber-100 text-amber-600','bg-emerald-100 text-emerald-600'];
        $color = $colors[crc32($user->name) % count($colors)];
    @endphp

    <div class="flex flex-col sm:flex-row sm:items-center gap-4 mb-8">
        <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-lg font-semibold shrink-0 {{ $color }}">
            {{ $initials }}
        </div>
        <div>
            <h1 class="text-2xl font-semibold text-gray-900 tracking-tight">{{ $user->name }}</h1>
            <p class="text-sm text-gray-400 mt-0.5">Member since {{ $user->created_at->format('M j, Y') }} · {{ $weddings->count() }} {{ Str::plural('wedding', $weddings->count()) }}</p>
        </div>
        <div class="sm:ml-auto">
            <button onclick="openDeleteUserModal()"
                class="inline-flex items-center gap-2 px-4 py-2 text-sm text-red-500 border border-red-200 rounded-xl hover:bg-red-50 transition-colors">
                <i class="fa fa-trash text-xs"></i> Delete User
            </button>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">

        {{-- Left: Profile Edit --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sticky top-6">
                <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-widest mb-5">Profile</h2>

                <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-xs font-medium text-gray-400 uppercase tracking-wider mb-1.5">Full Name</label>
                        <input type="text" name="name" value="{{ $user->name }}"
                            class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-800 focus:ring-2 focus:ring-violet-300 focus:border-violet-300 outline-none transition">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-400 uppercase tracking-wider mb-1.5">Email</label>
                        <input type="email" name="email" value="{{ $user->email }}"
                            class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-800 focus:ring-2 focus:ring-violet-300 focus:border-violet-300 outline-none transition">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-400 uppercase tracking-wider mb-1.5">Role</label>
                        <select name="role"
                            class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-800 focus:ring-2 focus:ring-violet-300 focus:border-violet-300 outline-none transition bg-white">
                            <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>User</option>
                        </select>
                    </div>

                    <button type="submit"
                        class="w-full bg-gray-900 text-white text-sm font-medium rounded-xl py-2.5 hover:bg-gray-700 transition-colors mt-2">
                        Save Changes
                    </button>
                </form>

                {{-- Quick Stats --}}
                <div class="mt-6 pt-6 border-t border-gray-100 grid grid-cols-2 gap-3">
                    <div class="bg-gray-50 rounded-xl p-3">
                        <p class="text-xs text-gray-400">Weddings</p>
                        <p class="text-2xl font-light text-gray-900 mt-0.5">{{ $weddings->count() }}</p>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-3">
                        <p class="text-xs text-gray-400">Joined</p>
                        <p class="text-sm font-medium text-gray-900 mt-1">{{ $user->created_at->format('M Y') }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right: Weddings --}}
        <div class="lg:col-span-2 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-widest">
                    Weddings <span class="text-gray-300 font-normal">({{ $weddings->count() }})</span>
                </h2>
            </div>

            @forelse($weddings as $wedding)
                @php
                    $wDate = \Carbon\Carbon::parse($wedding->wedding_date);
                    $isPast = $wDate->isPast();
                    $isUpcoming = $wDate->isFuture();
                @endphp

                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 hover:border-gray-200 transition-colors">
                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                        <div class="flex-1 min-w-0">

                            {{-- Couple Names --}}
                            <div class="flex items-center gap-2 mb-3">
                                <h3 class="text-base font-semibold text-gray-900 truncate">
                                    {{ $wedding->bride_name }} & {{ $wedding->groom_name }}
                                </h3>
                                <span class="shrink-0 inline-flex items-center gap-1 text-xs font-medium px-2.5 py-0.5 rounded-full
                                    {{ $isPast ? 'bg-gray-100 text-gray-500' : 'bg-emerald-50 text-emerald-600 border border-emerald-100' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $isPast ? 'bg-gray-400' : 'bg-emerald-400' }}"></span>
                                    {{ $isPast ? 'Past' : ($wedding->status ?? 'Active') }}
                                </span>
                            </div>

                            {{-- Meta row --}}
                            <div class="flex flex-wrap gap-x-5 gap-y-1.5 text-sm text-gray-500">
                                <span class="flex items-center gap-1.5">
                                    <i class="fa fa-calendar text-gray-300 text-xs"></i>
                                    {{ $wDate->format('M d, Y') }}
                                    <span class="text-gray-300">·</span>
                                    <span class="text-xs text-gray-400">{{ $wDate->diffForHumans() }}</span>
                                </span>
                                @if($wedding->white_venue)
                                <span class="flex items-center gap-1.5">
                                    <i class="fa fa-map-marker text-gray-300 text-xs"></i>
                                    {{ $wedding->white_venue }}
                                </span>
                                @endif
                                @if($wedding->state)
                                <span class="flex items-center gap-1.5">
                                    <i class="fa fa-map-pin text-gray-300 text-xs"></i>
                                    {{ $wedding->state }}
                                </span>
                                @endif
                            </div>

                            @if($wedding->wedding_name)
                            <p class="text-xs text-gray-400 mt-2">
                                <span class="font-medium">Wedding:</span> {{ $wedding->wedding_name }}
                            </p>
                            @endif
                        </div>

                        {{-- Actions --}}
                        <div class="flex items-center gap-2 shrink-0">
                            <button onclick="openModal({{ $wedding->id }})"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium border border-gray-200 text-gray-600 rounded-lg hover:bg-gray-50 transition-colors">
                                <i class="fa fa-eye text-gray-400"></i> View
                            </button>
                            <button onclick="openDeleteWeddingModal({{ $wedding->id }}, '{{ addslashes($wedding->bride_name) }} & {{ addslashes($wedding->groom_name) }}')"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium border border-red-200 text-red-500 rounded-lg hover:bg-red-50 transition-colors">
                                <i class="fa fa-trash text-xs"></i> Delete
                            </button>
                        </div>
                    </div>
                </div>

                {{-- View Details Modal --}}
                <div id="modal-{{ $wedding->id }}"
                    class="fixed inset-0 bg-black/40 backdrop-blur-sm hidden items-center justify-center z-50 p-4">
                    <div class="bg-white w-full max-w-md rounded-2xl shadow-xl overflow-hidden">
                        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                            <h3 class="font-semibold text-gray-900">Wedding Details</h3>
                            <button onclick="closeModal({{ $wedding->id }})"
                                class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:bg-gray-100 transition-colors">
                                <i class="fa fa-times text-sm"></i>
                            </button>
                        </div>
                        <div class="px-6 py-5 space-y-4 text-sm">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Bride</p>
                                    <p class="font-medium text-gray-800">{{ $wedding->bride_name }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Groom</p>
                                    <p class="font-medium text-gray-800">{{ $wedding->groom_name }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Date</p>
                                    <p class="font-medium text-gray-800">{{ $wDate->format('M d, Y') }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Status</p>
                                    <span class="inline-flex items-center gap-1 text-xs font-medium px-2 py-0.5 rounded-full
                                        {{ $isPast ? 'bg-gray-100 text-gray-500' : 'bg-emerald-50 text-emerald-600' }}">
                                        {{ $isPast ? 'Past' : ($wedding->status ?? 'Active') }}
                                    </span>
                                </div>
                                @if($wedding->white_venue)
                                <div class="col-span-2">
                                    <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Venue</p>
                                    <p class="font-medium text-gray-800">{{ $wedding->white_venue }}</p>
                                </div>
                                @endif
                                @if($wedding->state)
                                <div class="col-span-2">
                                    <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Location</p>
                                    <p class="font-medium text-gray-800">{{ $wedding->state }}</p>
                                </div>
                                @endif
                                @if($wedding->wedding_name)
                                <div class="col-span-2">
                                    <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Wedding Name</p>
                                    <p class="font-medium text-gray-800">{{ $wedding->wedding_name }}</p>
                                </div>
                                @endif
                            </div>
                        </div>
                        <div class="px-6 py-4 border-t border-gray-100 flex justify-end">
                            <button onclick="closeModal({{ $wedding->id }})"
                                class="px-5 py-2 bg-gray-900 text-white text-sm font-medium rounded-xl hover:bg-gray-700 transition-colors">
                                Close
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Delete Wedding Form (hidden, submitted by modal) --}}
                <form id="delete-wedding-form-{{ $wedding->id }}"
                    action="{{ route('admin.wedding.delete', $wedding->id) }}" method="POST" class="hidden">
                    @csrf
                    @method('DELETE')
                </form>

            @empty
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-12 text-center">
                    <div class="w-12 h-12 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <i class="fa fa-heart text-gray-300 text-xl"></i>
                    </div>
                    <p class="text-sm font-medium text-gray-500">No weddings yet</p>
                    <p class="text-xs text-gray-400 mt-1">This user hasn't created any wedding events.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

{{-- ============================================================
     DELETE USER MODAL
     ============================================================ --}}
<div id="delete-user-modal"
    class="fixed inset-0 bg-black/40 backdrop-blur-sm hidden items-center justify-center z-50 p-4">
    <div class="bg-white w-full max-w-sm rounded-2xl shadow-xl overflow-hidden">
        <div class="p-6">
            <div class="w-12 h-12 bg-red-50 rounded-2xl flex items-center justify-center mb-4">
                <i class="fa fa-trash text-red-400 text-lg"></i>
            </div>
            <h3 class="text-base font-semibold text-gray-900 mb-1">Delete user?</h3>
            <p class="text-sm text-gray-500">
                This will permanently delete <span class="font-medium text-gray-700">{{ $user->name }}</span>
                and all their weddings. This action cannot be undone.
            </p>
        </div>
        <div class="flex gap-3 px-6 pb-6">
            <button onclick="closeDeleteUserModal()"
                class="flex-1 px-4 py-2.5 text-sm font-medium border border-gray-200 text-gray-600 rounded-xl hover:bg-gray-50 transition-colors">
                Cancel
            </button>
            <form method="POST" action="{{ route('admin.users.delete', $user) }}" class="flex-1">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="w-full px-4 py-2.5 text-sm font-medium bg-red-500 text-white rounded-xl hover:bg-red-600 transition-colors">
                    Delete
                </button>
            </form>
        </div>
    </div>
</div>

{{-- ============================================================
     DELETE WEDDING MODAL
     ============================================================ --}}
<div id="delete-wedding-modal"
    class="fixed inset-0 bg-black/40 backdrop-blur-sm hidden items-center justify-center z-50 p-4">
    <div class="bg-white w-full max-w-sm rounded-2xl shadow-xl overflow-hidden">
        <div class="p-6">
            <div class="w-12 h-12 bg-red-50 rounded-2xl flex items-center justify-center mb-4">
                <i class="fa fa-heart-o text-red-400 text-lg"></i>
            </div>
            <h3 class="text-base font-semibold text-gray-900 mb-1">Delete wedding?</h3>
            <p class="text-sm text-gray-500">
                You're about to delete <span id="delete-wedding-name" class="font-medium text-gray-700"></span>.
                This cannot be undone.
            </p>
        </div>
        <div class="flex gap-3 px-6 pb-6">
            <button onclick="closeDeleteWeddingModal()"
                class="flex-1 px-4 py-2.5 text-sm font-medium border border-gray-200 text-gray-600 rounded-xl hover:bg-gray-50 transition-colors">
                Cancel
            </button>
            <button id="delete-wedding-confirm"
                class="flex-1 px-4 py-2.5 text-sm font-medium bg-red-500 text-white rounded-xl hover:bg-red-600 transition-colors">
                Delete
            </button>
        </div>
    </div>
</div>

<script>
// --- View detail modals ---
function openModal(id) {
    const el = document.getElementById('modal-' + id);
    el.classList.remove('hidden');
    el.classList.add('flex');
}
function closeModal(id) {
    const el = document.getElementById('modal-' + id);
    el.classList.add('hidden');
    el.classList.remove('flex');
}

// --- Delete user modal ---
function openDeleteUserModal() {
    const el = document.getElementById('delete-user-modal');
    el.classList.remove('hidden');
    el.classList.add('flex');
}
function closeDeleteUserModal() {
    const el = document.getElementById('delete-user-modal');
    el.classList.add('hidden');
    el.classList.remove('flex');
}

// --- Delete wedding modal ---
let pendingWeddingId = null;
function openDeleteWeddingModal(id, name) {
    pendingWeddingId = id;
    document.getElementById('delete-wedding-name').textContent = name;
    document.getElementById('delete-wedding-confirm').onclick = function () {
        document.getElementById('delete-wedding-form-' + id).submit();
    };
    const el = document.getElementById('delete-wedding-modal');
    el.classList.remove('hidden');
    el.classList.add('flex');
}
function closeDeleteWeddingModal() {
    pendingWeddingId = null;
    const el = document.getElementById('delete-wedding-modal');
    el.classList.add('hidden');
    el.classList.remove('flex');
}

// Close modals on backdrop click
['delete-user-modal', 'delete-wedding-modal'].forEach(id => {
    document.getElementById(id).addEventListener('click', function(e) {
        if (e.target === this) {
            this.classList.add('hidden');
            this.classList.remove('flex');
        }
    });
});
</script>

@endsection