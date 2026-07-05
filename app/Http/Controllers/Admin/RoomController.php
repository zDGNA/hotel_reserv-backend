<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $query = Room::query();
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('category', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        $rooms = $query->orderBy('price')->paginate(10)->withQueryString();
        return view('admin.rooms.index', compact('rooms'));
    }

    public function create()
    {
        return view('admin.rooms.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'         => ['required', 'string', 'max:100'],
            'category'     => ['required', 'string'],
            'description'  => ['required', 'string'],
            'price'        => ['required', 'numeric', 'min:0'],
            'capacity'     => ['required', 'integer', 'min:1'],
            'bed_count'    => ['required', 'integer', 'min:1'],
            'size'         => ['required', 'numeric', 'min:1'],
            'facilities'   => ['required', 'array'],
            'facilities.*' => ['string'],
            'image'        => ['nullable', 'image', 'max:2048'],
            'image_url'    => ['nullable', 'url'],
        ]);

        $imageUrl = $validated['image_url'] ?? null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('rooms', 'public');
            $imageUrl = asset('storage/' . $path);
        }

        Room::create([
            'name'         => $validated['name'],
            'category'     => $validated['category'],
            'description'  => $validated['description'],
            'price'        => $validated['price'],
            'capacity'     => $validated['capacity'],
            'bed_count'    => $validated['bed_count'],
            'size'         => $validated['size'],
            'facilities'   => $validated['facilities'],
            'image_url'    => $imageUrl,
            'gallery'      => [],
            'rating'       => 0,
            'review_count' => 0,
            'is_available' => $request->boolean('is_available', true),
        ]);

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Kamar berhasil ditambahkan.');
    }

    public function edit(Room $room)
    {
        return view('admin.rooms.edit', compact('room'));
    }

    public function update(Request $request, Room $room)
    {
        $validated = $request->validate([
            'name'         => ['required', 'string', 'max:100'],
            'category'     => ['required', 'string'],
            'description'  => ['required', 'string'],
            'price'        => ['required', 'numeric', 'min:0'],
            'capacity'     => ['required', 'integer', 'min:1'],
            'bed_count'    => ['required', 'integer', 'min:1'],
            'size'         => ['required', 'numeric', 'min:1'],
            'facilities'   => ['required', 'array'],
            'image'        => ['nullable', 'image', 'max:2048'],
            'image_url'    => ['nullable', 'url'],
        ]);

        $imageUrl = $room->image_url;
        if ($request->filled('image_url')) {
            $imageUrl = $validated['image_url'];
        }
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('rooms', 'public');
            $imageUrl = asset('storage/' . $path);
        }

        $room->update([
            'name'        => $validated['name'],
            'category'    => $validated['category'],
            'description' => $validated['description'],
            'price'       => $validated['price'],
            'capacity'    => $validated['capacity'],
            'bed_count'   => $validated['bed_count'],
            'size'        => $validated['size'],
            'facilities'  => $validated['facilities'],
            'image_url'   => $imageUrl,
            'is_available'=> $request->boolean('is_available'),
        ]);

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Kamar berhasil diperbarui.');
    }

    public function destroy(Room $room)
    {
        if ($room->bookings()->whereNotIn('status', ['cancelled', 'completed'])->exists()) {
            return back()->with('error', 'Kamar tidak dapat dihapus karena masih ada booking aktif.');
        }
        $room->delete();
        return redirect()->route('admin.rooms.index')
            ->with('success', 'Kamar berhasil dihapus.');
    }

    public function toggleAvailability(Room $room)
    {
        $room->update(['is_available' => !$room->is_available]);
        $status = $room->is_available ? 'tersedia' : 'tidak tersedia';
        return back()->with('success', "Kamar {$room->name} sekarang {$status}.");
    }
}
