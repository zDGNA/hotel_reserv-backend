@extends('layouts.admin')
@section('title', 'Tambah Kamar')
@section('page-title', 'Tambah Kamar Baru')

@section('content')
<div class="max-w-3xl pt-2">
    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
        <form action="{{ route('admin.rooms.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                {{-- Nama --}}
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Kamar <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}"
                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-400 @error('name') border-red-400 @enderror"
                        placeholder="Contoh: Deluxe Room">
                    @error('name') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                {{-- Kategori --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kategori <span class="text-red-500">*</span></label>
                    <select name="category" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-400">
                        @foreach(['Deluxe','Suite','Family','Standard'] as $cat)
                            <option value="{{ $cat }}" {{ old('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                    @error('category') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                {{-- Harga --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Harga / Malam (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" name="price" value="{{ old('price') }}" min="0"
                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-400"
                        placeholder="850000">
                    @error('price') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                {{-- Kapasitas --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kapasitas Tamu <span class="text-red-500">*</span></label>
                    <input type="number" name="capacity" value="{{ old('capacity', 2) }}" min="1" max="10"
                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-400">
                    @error('capacity') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                {{-- Jumlah Bed --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Jumlah Bed <span class="text-red-500">*</span></label>
                    <input type="number" name="bed_count" value="{{ old('bed_count', 1) }}" min="1"
                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-400">
                    @error('bed_count') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                {{-- Ukuran --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Ukuran (m²) <span class="text-red-500">*</span></label>
                    <input type="number" name="size" value="{{ old('size') }}" min="1" step="0.5"
                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-400"
                        placeholder="32">
                    @error('size') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Deskripsi --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi <span class="text-red-500">*</span></label>
                <textarea name="description" rows="3"
                    class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-400 resize-none"
                    placeholder="Deskripsi singkat kamar...">{{ old('description') }}</textarea>
                @error('description') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            {{-- Fasilitas --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Fasilitas <span class="text-red-500">*</span></label>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                    @foreach(['WiFi','AC','TV','Minibar','Safe Box','Balkon','Bathtub','Jacuzzi','Living Room','Butler','Dining Room','Kids Area','Extra Bed','Parking'] as $facility)
                    <label class="flex items-center gap-2 text-sm cursor-pointer">
                        <input type="checkbox" name="facilities[]" value="{{ $facility }}"
                            {{ in_array($facility, old('facilities', [])) ? 'checked' : '' }}
                            class="rounded border-slate-300 text-blue-600">
                        {{ $facility }}
                    </label>
                    @endforeach
                </div>
                @error('facilities') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            {{-- Gambar --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Gambar Kamar</label>
                <div class="space-y-2">
                    <input type="url" name="image_url" value="{{ old('image_url') }}"
                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-400"
                        placeholder="https://... (URL gambar dari internet)">
                    <p class="text-xs text-slate-400">atau upload file:</p>
                    <input type="file" name="image" accept="image/*"
                        class="w-full text-sm text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                </div>
            </div>

            {{-- Status --}}
            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_available" id="is_available" value="1"
                    {{ old('is_available', true) ? 'checked' : '' }}
                    class="rounded border-slate-300 text-blue-600">
                <label for="is_available" class="text-sm font-medium text-slate-700">Kamar tersedia untuk dipesan</label>
            </div>

            {{-- Actions --}}
            <div class="flex gap-3 pt-2 border-t border-slate-100">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg text-sm font-medium transition-colors">
                    <i class="fas fa-save mr-1"></i> Simpan Kamar
                </button>
                <a href="{{ route('admin.rooms.index') }}" class="border border-slate-300 text-slate-600 px-5 py-2 rounded-lg text-sm hover:bg-slate-50">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
