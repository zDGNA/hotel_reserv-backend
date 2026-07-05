@extends('layouts.admin')
@section('title', 'Manajemen Pengguna')
@section('page-title', 'Manajemen Pengguna')

@section('content')
<div class="space-y-4 pt-2">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row gap-3 items-start sm:items-center justify-between">
        <form method="GET" class="flex gap-2 flex-wrap">
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Cari nama atau email..."
                class="border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-400 w-52">
            <select name="role" class="border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-400">
                <option value="">Semua Role</option>
                <option value="guest"   {{ request('role') === 'guest'   ? 'selected' : '' }}>Tamu</option>
                <option value="cashier" {{ request('role') === 'cashier' ? 'selected' : '' }}>Kasir</option>
                <option value="admin"   {{ request('role') === 'admin'   ? 'selected' : '' }}>Admin</option>
            </select>
            <button type="submit" class="bg-slate-700 text-white px-4 py-2 rounded-lg text-sm hover:bg-slate-600">
                <i class="fas fa-search mr-1"></i> Cari
            </button>
            @if(request()->hasAny(['search','role']))
                <a href="{{ route('admin.users.index') }}" class="border border-slate-300 text-slate-600 px-4 py-2 rounded-lg text-sm hover:bg-slate-50">Reset</a>
            @endif
        </form>
        <a href="{{ route('admin.users.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium flex-shrink-0">
            <i class="fas fa-user-plus mr-1"></i> Tambah User
        </a>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-slate-500 uppercase">Pengguna</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">No. Telepon</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Role</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Total Booking</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Bergabung</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($users as $user)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full flex items-center justify-center text-white font-bold text-sm flex-shrink-0
                                {{ $user->role === 'admin' ? 'bg-slate-700' : ($user->role === 'cashier' ? 'bg-amber-500' : 'bg-blue-500') }}">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div>
                                <p class="font-medium text-slate-800">{{ $user->name }}</p>
                                <p class="text-xs text-slate-400">{{ $user->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-slate-600">{{ $user->phone ?? '-' }}</td>
                    <td class="px-4 py-3">
                        <span class="text-xs px-2 py-0.5 rounded-full font-medium capitalize
                            {{ $user->role === 'admin' ? 'bg-slate-200 text-slate-700' :
                               ($user->role === 'cashier' ? 'bg-amber-100 text-amber-700' : 'bg-blue-100 text-blue-700') }}">
                            {{ $user->role === 'cashier' ? 'Kasir' : ucfirst($user->role) }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-slate-600">{{ $user->bookings_count }}</td>
                    <td class="px-4 py-3 text-xs text-slate-400">{{ $user->created_at->format('d M Y') }}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.users.edit', $user) }}"
                               class="text-slate-500 hover:text-blue-600 transition-colors" title="Edit">
                                <i class="fas fa-pencil text-sm"></i>
                            </a>
                            @if($user->id !== session('admin_user.id'))
                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                  onsubmit="return confirm('Hapus user {{ $user->name }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-slate-500 hover:text-red-600 transition-colors" title="Hapus">
                                    <i class="fas fa-trash text-sm"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-12 text-slate-400">
                        <i class="fas fa-users text-3xl mb-3 block opacity-30"></i>
                        Belum ada pengguna
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-5 py-3 border-t border-slate-100">
            {{ $users->links() }}
        </div>
    </div>
</div>
@endsection
