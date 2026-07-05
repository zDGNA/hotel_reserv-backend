@extends('layouts.admin')
@section('title', 'Edit Kamar')
@section('page-title', 'Edit Kamar: ' . $room->name)

@section('content')
<div class="max-w-3xl pt-2">
    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
        <form action="{{ route('admin.rooms.update', $room) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Kamar <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $room->name) }}"
                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-400 @error('name') border-red-400 @enderror">
                    @error('name') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kategori <span class="text-red-500">*</span></label>
                    <select name="category" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-400">
                        @foreach(['Deluxe','Suite','Family','Standard'] as $cat)
                            <option value="{{ $cat }}" {{ old('category', $room->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Harga / Malam (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" name="price" value="{{ old('price', $room->price) }}" min="0"
                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-400">
                    @error('price') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kapasitas Tamu <span class="text-red-500">*</span></label>
                    <input type="number" name="capacity" value="{{ old('capacity', $room->capacity) }}" min="1"
                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-400">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Jumlah Bed <span class="text-red-500">*</span></label>
                    <input type="number" name="bed_count" value="{{ old('bed_count', $room->bed_count) }}" min="1"
                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-400">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Ukuran (m²) <span class="text-red-500">*</span></label>
                    <input type="number" name="size" value="{{ old('size', $room->size) }}" min="1" step="0.5"
                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-400">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi <span class="text-red-500">*</span></label>
                <textarea name="description" rows="3"
                    class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-400 resize-none">{{ old('description', $room->description) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Fasilitas <span class="text-red-500">*</span></label>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                    @foreach(['WiFi','AC','TV','Minibar','Safe Box','Balkon','Bathtub','Jacuzzi','Living Room','Butler','Dining Room','Kids Area','Extra Bed','Parking'] as $facility)
                    <label class="flex items-center gap-2 text-sm cursor-pointer">
                        <input type="checkbox" name="facilities[]" value="{{ $facility }}"
                            {{ in_array($facility, old('facilities', $room->facilities ?? [])) ? 'checked' : '' }}
                            class="rounded border-slate-300 text-blue-600">
                        {{ $facility }}
                    </label>
                    @endforeach
                </div>
            </div>

            {{-- Gambar saat ini --}}
            @if($room->image_url)
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Gambar Saat Ini</label>
                <img src="{{ $room->image_url }}" alt="{{ $room->name }}"
                     class="w-32 h-24 object-cover rounded-lg border border-slate-200">
            </div>
            @endif

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Ganti Gambar (opsional)</label>
                <div class="space-y-2">
                    <input type="url" name="image_url" value="{{ old('image_url') }}"
                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-400"
                        placeholder="https://... (URL gambar baru)">
                    <p class="text-xs text-slate-400">atau upload file baru:</p>
                    <input type="file" name="image" accept="image/*"
                        class="w-full text-sm text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                </div>
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_available" id="is_available" value="1"
                    {{ old('is_available', $room->is_available) ? 'checked' : '' }}
                    class="rounded border-slate-300 text-blue-600">
                <label for="is_available" class="text-sm font-medium text-slate-700">Kamar tersedia untuk dipesan</label>
            </div>

            <div class="flex gap-3 pt-2 border-t border-slate-100">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg text-sm font-medium transition-colors">
                    <i class="fas fa-save mr-1"></i> Simpan Perubahan
                </button>
                <a href="{{ route('admin.rooms.index') }}" class="border border-slate-300 text-slate-600 px-5 py-2 rounded-lg text-sm hover:bg-slate-50">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
