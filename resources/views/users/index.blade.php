@extends('layout.global', ['title' => 'Users'])

@section('content')
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
    <h1 style="margin:0">Users</h1>
    @canp('users.create')
    <a class="btn" href="{{ route('users.create') }}">Tambah User</a>
    @endcanp
</div>

<div class="card" style="padding:10px;">
    <table class="table">
        <thead>
        <tr>
            <th>Nama</th>
            <th>Email</th>
            <th>Roles</th>
            <th>Aksi</th>
        </tr>
        </thead>
        <tbody>
        @foreach($users as $user)
            <tr>
                <td>{{ $user->name }}</td>
                <td class="muted">{{ $user->email }}</td>
                <td>{{ $user->roles->pluck('name')->join(', ') ?: '-' }}</td>
                <td>
                    @canp('users.edit')
                    <a class="btn secondary" href="{{ route('users.edit', $user) }}">Edit</a>
                    @endcanp
                    @canp('users.delete')
                    <form action="{{ route('users.destroy', $user) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button class="btn" onclick="return confirm('Hapus user ini?')">Hapus</button>
                    </form>
                    @endcanp
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection