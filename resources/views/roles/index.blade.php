@extends('layout.global', ['title' => 'Roles'])

@section('content')
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
    <h1 style="margin:0">Roles</h1>
    @canp('roles.create')
    <a class="btn" href="{{ route('roles.create') }}">Tambah Role</a>
    @endcanp
</div>

<div class="card" style="padding:10px;">
    <table class="table">
        <thead>
        <tr>
            <th>Nama</th>
            <th>Slug</th>
            <th>Jumlah Permission</th>
            <th>Aksi</th>
        </tr>
        </thead>
        <tbody>
        @foreach($roles as $role)
            <tr>
                <td>{{ $role->name }}</td>
                <td class="muted">{{ $role->slug }}</td>
                <td>{{ $role->permissions_count }}</td>
                <td>
                    @canp('roles.edit')
                    <a class="btn secondary" href="{{ route('roles.edit', $role) }}">Edit</a>
                    @endcanp
                    @canp('roles.delete')
                    <form action="{{ route('roles.destroy', $role) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button class="btn" onclick="return confirm('Hapus role ini?')">Hapus</button>
                    </form>
                    @endcanp
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection