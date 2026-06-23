@extends("layouts.admin")

@section("content")

<div class="min-h-screen bg-gray-50 p-6 lg:p-8">

    {{-- Back --}}
    <a href="{{ route('admin.weddings') }}" class="inline-flex items-center gap-2 text-sm text-gray-400 hover:text-gray-700 transition-colors mb-6">
        <i class="fa fa-arrow-left text-xs"></i> Back to weddings
    </a>

    {{-- Success --}}
    @if(session('success'))
        <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-100 text-emerald-700 px-4 py-3 rounded-xl mb-6 text-sm shadow-sm">
            <i class="fa fa-check-circle text-emerald-400"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="flex flex-col lg:flex-row gap-8">
        
        {{-- Left Column: Main Info --}}
        <div class="lg:w-1/3 space-y-6">
            
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 overflow-hidden">
                <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-widest mb-6 flex items-center gap-2">
                    <i class="fa fa-info-circle text-gray-300"></i> Wedding Information
                </h2>

                <form action="{{ route('admin.weddings.update_details', $wedding->slug) }}" method="POST" class="space-y-4">
                    @csrf
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-gray-400 uppercase tracking-wider mb-1.5">Bride Name</label>
                            <input type="text" name="bride_name" value="{{ $wedding->bride_name }}" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-pink-300 outline-none transition">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-400 uppercase tracking-wider mb-1.5">Groom Name</label>
                            <input type="text" name="groom_name" value="{{ $wedding->groom_name }}" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-pink-300 outline-none transition">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-400 uppercase tracking-wider mb-1.5">Wedding Date</label>
                        <input type="date" name="wedding_date" value="{{ $wedding->wedding_date->format('Y-m-d') }}" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-pink-300 outline-none transition">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-400 uppercase tracking-wider mb-1.5">Location (State)</label>
                        <input type="text" name="state" value="{{ $wedding->state }}" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-pink-300 outline-none transition">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-400 uppercase tracking-wider mb-1.5">Publish Status</label>
                        <select name="is_published" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-pink-300 outline-none transition bg-white">
                            <option value="1" {{ $wedding->is_published ? 'selected' : '' }}>Published</option>
                            <option value="0" {{ !$wedding->is_published ? 'selected' : '' }}>Draft</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-400 uppercase tracking-wider mb-1.5">Wedding Slogan</label>
                        <input type="text" name="slogan" value="{{ $wedding->slogan }}" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-pink-300 outline-none transition">
                    </div>

                    <button type="submit" class="w-full bg-gray-900 text-white text-sm font-medium py-3 rounded-xl hover:bg-gray-800 transition-colors shadow-lg shadow-gray-200 mt-4">
                        Save Changes
                    </button>
                </form>
            </div>

            {{-- Owner Details --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-widest mb-4">Wedding Owner</h2>
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center text-gray-400">
                        <i class="fa fa-user"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900">{{ $wedding->user->name }}</p>
                        <p class="text-xs text-gray-400">{{ $wedding->user->email }}</p>
                    </div>
                </div>
                <div class="mt-4 pt-4 border-t border-gray-50">
                    <a href="{{ route('admin.users.show', $wedding->user->id) }}" class="text-xs text-violet-600 font-medium hover:underline">View Owner Profile →</a>
                </div>
            </div>

        </div>

        {{-- Right Column: Features Management --}}
        <div class="lg:w-2/3 space-y-6">
            
            {{-- Event Schedule --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-gray-50/30">
                    <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-widest flex items-center gap-2">
                        <i class="fa fa-calendar-check text-gray-300"></i> Event Schedule
                    </h2>
                    <span class="text-xs font-medium text-gray-400">{{ $wedding->events->count() }} Events</span>
                </div>
                <div class="divide-y divide-gray-100">
                    @forelse($wedding->events as $event)
                        <div class="px-6 py-4 flex items-start justify-between group">
                            <div class="flex gap-4">
                                <div class="w-10 h-10 bg-gray-50 rounded-xl flex flex-col items-center justify-center text-gray-400 shrink-0 group-hover:bg-pink-50 group-hover:text-pink-600 transition-colors">
                                    <i class="fa fa-clock text-xs"></i>
                                    <span class="text-[10px] font-bold">{{ \Carbon\Carbon::parse($event->time)->format('H:i') }}</span>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-900">{{ $event->title }}</p>
                                    <p class="text-xs text-gray-500 mt-1 line-clamp-2">{{ $event->description }}</p>
                                </div>
                            </div>
                            <div class="opacity-0 group-hover:opacity-100 transition-opacity">
                                <button class="p-2 text-gray-400 hover:text-red-500 transition-colors"><i class="fa fa-trash text-sm"></i></button>
                            </div>
                        </div>
                    @empty
                        <div class="px-6 py-12 text-center">
                            <p class="text-sm text-gray-400">No events scheduled for this wedding.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Gallery --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-gray-50/30">
                    <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-widest flex items-center gap-2">
                        <i class="fa fa-images text-gray-300"></i> Photo Gallery
                    </h2>
                    <span class="text-xs font-medium text-gray-400">{{ $wedding->gallery->count() }} Photos</span>
                </div>
                <div class="p-6 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                    @forelse($wedding->gallery as $image)
                        <div class="relative group aspect-square rounded-xl overflow-hidden bg-gray-100 border border-gray-100">
                            <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $image->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-2">
                                <button class="w-8 h-8 rounded-full bg-white/20 backdrop-blur-md text-white hover:bg-white hover:text-gray-900 transition-colors">
                                    <i class="fa fa-eye text-xs"></i>
                                </button>
                                <button class="w-8 h-8 rounded-full bg-red-500/80 backdrop-blur-md text-white hover:bg-red-600 transition-colors">
                                    <i class="fa fa-trash text-xs"></i>
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full py-12 text-center">
                            <p class="text-sm text-gray-400">No photos uploaded to this gallery yet.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Customization --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-widest mb-4 flex items-center gap-2">
                    <i class="fa fa-palette text-gray-300"></i> Visual Customization
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <p class="text-xs font-medium text-gray-400 uppercase tracking-wider mb-2">Primary Color</p>
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl border border-gray-100 shadow-sm" style="background-color: {{ $wedding->weddingColor->primary_color ?? '#000000' }}"></div>
                            <span class="text-sm font-mono text-gray-600">{{ $wedding->weddingColor->primary_color ?? 'Not set' }}</span>
                        </div>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-400 uppercase tracking-wider mb-2">Secondary Color</p>
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl border border-gray-100 shadow-sm" style="background-color: {{ $wedding->weddingColor->secondary_color ?? '#FFFFFF' }}"></div>
                            <span class="text-sm font-mono text-gray-600">{{ $wedding->weddingColor->secondary_color ?? 'Not set' }}</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>
</div>

@endsection
