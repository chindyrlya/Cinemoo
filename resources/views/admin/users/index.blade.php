@extends('admin.layout')

@section('title', 'Kelola User')

@section('content')

<div class="admin-card">
    <div class="admin-card-header">
        <h3>Daftar User</h3>
    </div>

    {{-- Filter --}}
    <form method="GET" class="admin-filter">
        <input type="text" name="search" class="admin-input" style="max-width:240px"
               placeholder="Cari nama / email..." value="{{ request('search') }}">
        <select name="role" class="admin-input admin-select" style="max-width:140px">
            <option value="">Semua Role</option>
            <option value="user"  {{ request('role') === 'user'  ? 'selected' : '' }}>User</option>
            <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
        </select>
        <button type="submit" class="admin-btn admin-btn--sm">Filter</button>
        <a href="{{ route('admin.users.index') }}" class="admin-link">Reset</a>
    </form>

    <div class="admin-table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Avatar</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Bergabung</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>
                            <div class="user-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                        </td>
                        <td class="fw-600">{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            <span class="badge badge--{{ $user->role === 'admin' ? 'paid' : 'pending' }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td>{{ $user->created_at->format('d M Y') }}</td>
                        <td>
                            @if($user->id !== Auth::id())
                                <div class="table-actions">
                                    <form action="{{ route('admin.users.toggleRole', $user) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="action-btn action-btn--edit">
                                            {{ $user->role === 'admin' ? '→ User' : '→ Admin' }}
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                          onsubmit="return confirm('Hapus user {{ addslashes($user->name) }}?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="action-btn action-btn--delete">Hapus</button>
                                    </form>
                                </div>
                            @else
                                <span class="text-muted text-sm">Kamu</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="table-empty">Belum ada user.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="admin-pagination">
        {{ $users->appends(request()->query())->links() }}
    </div>
</div>

@endsection