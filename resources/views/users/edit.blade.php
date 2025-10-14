@extends('layout.global', ['title' => 'Edit User'])

@section('content')
<h1 style="margin:0 0 16px">Edit User</h1>
<div class="card" style="padding:20px; max-width:700px;">
    <form action="{{ route('users.update', $user) }}" method="POST" style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">
        @csrf @method('PUT')
        <div style="display:grid; gap:12px;">
            <label>
                <div>Nama</div>
                <input class="input" type="text" name="name" value="{{ old('name', $user->name) }}" required />
                @error('name')<div class="muted" style="color:#ef4444">{{ $message }}</div>@enderror
            </label>
            <label>
                <div>Email</div>
                <input class="input" type="email" name="email" value="{{ old('email', $user->email) }}" required />
                @error('email')<div class="muted" style="color:#ef4444">{{ $message }}</div>@enderror
            </label>
            <label>
                <div>Password (opsional)</div>
                <input class="input" type="password" name="password" />
                @error('password')<div class="muted" style="color:#ef4444">{{ $message }}</div>@enderror
            </label>
            <label>
                <div>Konfirmasi Password</div>
                <input class="input" type="password" name="password_confirmation" />
            </label>
            <div style="display:flex; gap:10px;">
                <button class="btn" type="submit">Simpan</button>
                <a class="btn secondary" href="{{ route('users.index') }}">Kembali</a>
            </div>
        </div>

        <div>
            <h3 style="margin:0 0 10px">Roles</h3>
            <div class="card" style="padding:10px; max-height:420px; overflow:auto;">
                <div style="display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:10px;">
                    @foreach($roles as $role)
                        <label class="muted" style="display:flex; align-items:center; gap:8px;">
                            <input type="checkbox" name="roles[]" value="{{ $role->id }}" {{ in_array($role->id, $userRoleIds) ? 'checked' : '' }} />
                            {{ $role->name }}
                            <span style="font-size:12px; color:#6b7280">({{ $role->slug }})</span>
                        </label>
                    @endforeach
                </div>
            </div>
        </div>
    </form>
</div>
@endsection