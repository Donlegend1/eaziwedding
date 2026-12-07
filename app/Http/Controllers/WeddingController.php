<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreWeddingRequest;
use App\Http\Requests\UpdateWeddingRequest;
use App\Models\Wedding;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class WeddingController extends Controller
{
    public function index()
    {
        $weddings = Wedding::where('user_id', auth()->id())
            ->withCount('rsvps')
            ->latest()
            ->get();

        return view('couplespages.wedding.index', compact('weddings'));
    }

    public function create()
    {
        return view('couplespages.wedding.create');
    }

    public function store(StoreWeddingRequest $request)
    {
        $data = $request->validated();
        unset($data['is_published'], $data['plan'], $data['payment_status'], $data['user_id']);

        if ($request->hasFile('cover_photo')) {
            $coverPhoto = $request->file('cover_photo');
            $filename = Str::uuid().'.'.$coverPhoto->getClientOriginalExtension();
            $coverPhoto->move(public_path('uploads/weddings'), $filename);
            $data['cover_photo'] = '/uploads/weddings/'.$filename;
        }

        $data['user_id'] = auth()->id();
        $data['white_venue'] = $data['white_venue'] ?? null;
        $data['venue_name'] = $data['white_venue'];
        $data['whatsapp_phone'] = Wedding::normalizeWhatsapp($data['whatsapp_phone'] ?? null);
        $data['slug'] = Wedding::makeUniqueSlug(
            $data['slug'] ?? null,
            $data['groom_name'],
            $data['bride_name'],
            $data['wedding_date']
        );

        Wedding::create($data);

        return redirect()->route('weddings.index')
            ->with('success', 'Wedding created successfully!');
    }

    public function show(Wedding $wedding)
    {
        return redirect('/'.$wedding->slug);
    }

    public function edit(Wedding $wedding)
    {
        $wedding->load('coupleDetails');

        return view('couplespages.wedding.edit', [
            'wedding' => $wedding,
            'coupleDetails' => $wedding->coupleDetails,
        ]);
    }

    public function update(UpdateWeddingRequest $request, $slug)
    {
        $data = $request->validated();
        $wedding = Wedding::where('slug', $slug)->firstOrFail();

        if ($request->hasFile('cover_photo')) {
            $coverPhoto = $request->file('cover_photo');
            $filename = Str::uuid().'.'.$coverPhoto->getClientOriginalExtension();
            $coverPhoto->move(public_path('uploads/weddings'), $filename);
            $data['cover_photo'] = '/uploads/weddings/'.$filename;
        }

        if ($wedding->is_published) {
            unset($data['slug']);
        } elseif (!empty($data['slug'])) {
            $data['slug'] = Wedding::makeUniqueSlug(
                $data['slug'],
                $data['groom_name'] ?? $wedding->groom_name,
                $data['bride_name'] ?? $wedding->bride_name,
                $data['wedding_date'] ?? $wedding->wedding_date,
                $wedding->id
            );
        }

        if (array_key_exists('white_venue', $data)) {
            $data['venue_name'] = $data['white_venue'];
        }

        $wedding->update($data);

        return response()->json([
            'message' => 'Wedding updated successfully.',
            'wedding' => $wedding->fresh(),
        ]);
    }

    public function updateSettings(Request $request, Wedding $wedding)
    {
        $request->merge([
            'slug' => $request->filled('slug') ? Str::slug((string) $request->input('slug')) : null,
            'whatsapp_phone' => Wedding::normalizeWhatsapp($request->input('whatsapp_phone')),
        ]);

        $data = $request->validate([
            'whatsapp_phone' => ['nullable', 'string', 'max:20'],
            'slug' => [
                'nullable',
                'string',
                'min:3',
                'max:80',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('weddings', 'slug')->ignore($wedding->id),
                Rule::notIn(Wedding::reservedSlugs()),
            ],
        ]);

        $payload = [
            'whatsapp_phone' => Wedding::normalizeWhatsapp($data['whatsapp_phone'] ?? null),
        ];

        if (!$wedding->is_published && !empty($data['slug'])) {
            $payload['slug'] = Wedding::makeUniqueSlug(
                $data['slug'],
                $wedding->groom_name,
                $wedding->bride_name,
                $wedding->wedding_date,
                $wedding->id
            );
        }

        $wedding->update($payload);

        return redirect('/'.$wedding->fresh()->slug.'/weddings/edit')
            ->with('success', 'Page settings saved.');
    }

    public function destroy(Wedding $wedding)
    {
        $wedding->gallery()->delete();
        $wedding->coupleDetails()->delete();
        $wedding->weddingCard()->delete();
        optional($wedding->weddingColor()->first())?->delete();
        $wedding->delete();

        return redirect()->route('weddings.index')
            ->with('success', 'Wedding deleted.');
    }
}
