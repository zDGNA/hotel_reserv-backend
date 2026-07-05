@extends('layouts.admin')
@section('title', 'Manajemen Kamar')
@section('page-title', 'Manajemen Kamar')

@section('content')
<div class="space-y-4 pt-2">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row gap-3 items-start sm:items-center justify-between">
        <form method="GET" class="flex gap-2 flex-wrap">
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Cari nama kamar..."
                class="border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-400 w-48">
            <select name="category" class="border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-400">
                <option value="">Semua Kategori</option>
                @foreach(['Deluxe','Suite','Family'] as $cat)
                    <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>
            <button type="submit" class="bg-slate-700 text-white px-4 py-2 rounded-lg text-sm hover:bg-slate-600">
                <i class="fas fa-search mr-1"></i> Cari
            </button>
            @if(request()->hasAny(['search','category']))
                <a href="{{ route('admin.rooms.index') }}" class="border border-slate-300 text-slate-600 px-4 py-2 rounded-lg text-sm hover:bg-slate-50">Reset</a>
            @endif
        </form>
        <a href="{{ route('admin.rooms.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors flex-shrink-0">
            <i class="fas fa-plus mr-1"></i> Tambah Kamar
        </a>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wide">Kamar</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wide">Kategori</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wide">Harga/malam</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wide">Kapasitas</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wide">Status</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wide">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($rooms as $room)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-3">
                            @if($room->image_url)
                                <img src="{{ $room->image_url }}" alt="{{ $room->name }}"
                                     class="w-10 h-10 rounded-lg object-cover flex-shrink-0">
                            @else
                                <div class="w-10 h-10 rounded-lg bg-slate-200 flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-bed text-slate-400 text-xs"></i>
                                </div>
                            @endif
                            <div>
                                <p class="font-medium text-slate-800">{{ $room->name }}</p>
                                <p class="text-xs text-slate-400">{{ $room->bed_count }} bed · {{ $room->size }} m²</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3">
                        <span class="bg-blue-100 text-blue-700 text-xs px-2 py-0.5 rounded-full font-medium">{{ $room->category }}</span>
                    </td>
                    <td class="px-4 py-3 font-medium text-slate-800">
                        Rp {{ number_format($room->price, 0, ',', '.') }}
                    </td>
                    <td class="px-4 py-3 text-slate-600">{{ $room->capacity }} tamu</td>
                    <td class="px-4 py-3">
                        <form action="{{ route('admin.rooms.toggle', $room) }}" method="POST">
                            @csrf @method('PATCH')
                            <button type="submit"
                                class="text-xs px-2.5 py-1 rounded-full font-medium transition-colors
                                {{ $room->is_available ? 'bg-green-100 text-green-700 hover:bg-green-200' : 'bg-red-100 text-red-700 hover:bg-red-200' }}">
                                {{ $room->is_available ? 'Tersedia' : 'Tidak Tersedia' }}
                            </button>
                        </form>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.rooms.edit', $room) }}"
                               class="text-slate-500 hover:text-blue-600 transition-colors" title="Edit">
                                <i class="fas fa-pencil text-sm"></i>
                            </a>
                            <form action="{{ route('admin.rooms.destroy', $room) }}" method="POST"
                                  onsubmit="return confirm('Hapus kamar {{ $room->name }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-slate-500 hover:text-red-600 transition-colors" title="Hapus">
                                    <i class="fas fa-trash text-sm"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-12 text-slate-400">
                        <i class="fas fa-bed text-3xl mb-3 block opacity-30"></i>
                        Belum ada kamar
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-5 py-3 border-t border-slate-100">
            {{ $rooms->links() }}
        </div>
    </div>
</div>
@endsection
