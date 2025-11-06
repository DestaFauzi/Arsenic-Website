@extends('layout.global', ['title' => 'Edit User'])

@section('content')
<h1 class="section-title">Edit User</h1>
<div class="card" style="padding:20px;">
    <form action="{{ route('users.update', $user) }}" method="POST" class="split">
        @csrf @method('PUT')
        <div class="stack">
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
                <a class="btn ghost" href="{{ route('users.index') }}">Kembali</a>
            </div>
        </div>

        <div>
            <h3 style="margin:0 0 10px">Roles</h3>
            <div class="panel">
                <div class="toolbar">
                    <input class="input" id="role-search" type="text" placeholder="Cari role...">
                </div>
                <div class="scroll">
                    <div class="checklist">
                        @foreach($roles as $role)
                            <label class="check" data-role-item data-role-text="{{ strtolower($role->name.' '.$role->slug) }}">
                                <input type="checkbox" name="roles[]" value="{{ $role->id }}" {{ in_array($role->id, $userRoleIds) ? 'checked' : '' }} />
                                <span>{{ $role->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
<script>
    (function(){
        const input = document.getElementById('role-search');
        if(!input) return;
        input.addEventListener('input', function(e){
            const q = e.target.value.toLowerCase();
            document.querySelectorAll('[data-role-item]').forEach(function(el){
                const t = el.getAttribute('data-role-text') || '';
                el.style.display = t.includes(q) ? '' : 'none';
            });
        });
    })();
</script>
@endsection