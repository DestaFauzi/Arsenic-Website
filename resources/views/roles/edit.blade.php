@extends('layout.global', ['title' => 'Edit Role'])

@section('content')
<h1 style="margin:0 0 16px">Edit Role</h1>
<div class="card" style="padding:20px;">
    <form action="{{ route('roles.update', $role) }}" method="POST" style="display:grid; grid-template-columns: 1fr 1fr; gap:20px; align-items:start;">
        @csrf @method('PUT')
        <div style="display:grid; gap:12px;">
            <label>
                <div>Nama</div>
                <input class="input" type="text" name="name" value="{{ old('name', $role->name) }}" required />
                @error('name')<div class="muted" style="color:#ef4444">{{ $message }}</div>@enderror
            </label>
            <label>
                <div>Slug</div>
                <input class="input" type="text" name="slug" value="{{ old('slug', $role->slug) }}" required />
                @error('slug')<div class="muted" style="color:#ef4444">{{ $message }}</div>@enderror
            </label>
            <div style="display:flex; gap:10px;">
                <button class="btn" type="submit">Simpan</button>
                <a class="btn secondary" href="{{ route('roles.index') }}">Kembali</a>
            </div>
        </div>

        <div>
            <h3 style="margin:0 0 10px">Permissions</h3>
            <div class="card" style="padding:10px; max-height:420px; overflow:auto;">
                <div style="display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:10px;">
                    @foreach($permissions as $perm)
                        <label class="muted" style="display:flex; align-items:center; gap:8px;">
                            <input type="checkbox" name="permissions[]" value="{{ $perm->id }}" {{ in_array($perm->id, $rolePermIds) ? 'checked' : '' }} />
                            {{ $perm->name }}
                            <span style="font-size:12px; color:#6b7280">({{ $perm->slug }})</span>
                        </label>
                    @endforeach
                </div>
            </div>
        </div>
    </form>
</div>
@endsection