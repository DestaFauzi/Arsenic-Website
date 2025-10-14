@extends('layout.global', ['title' => 'Permissions'])

@section('content')
<h1 style="margin:0 0 16px">Permissions</h1>
<div class="card" style="padding:20px;">
    <p class="muted">Kelola akses dengan memberi permissions ke setiap role.</p>

    <div style="display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:20px;">
        @foreach($roles as $role)
        <div class="card" style="padding:16px;">
            <h3 style="margin:0 0 10px">{{ $role->name }} <span class="muted">({{ $role->slug }})</span></h3>
            <form action="{{ route('permissions.assign') }}" method="POST" style="display:grid; gap:12px;">
                @csrf
                <input type="hidden" name="role_id" value="{{ $role->id }}" />
                <div style="display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:8px;">
                    @foreach($permissions as $perm)
                        <label class="muted" style="display:flex; align-items:center; gap:8px;">
                            <input type="checkbox" name="permission_ids[]" value="{{ $perm->id }}" {{ $role->permissions->contains('id', $perm->id) ? 'checked' : '' }} />
                            {{ $perm->name }}
                            <span style="font-size:12px; color:#6b7280">({{ $perm->slug }})</span>
                        </label>
                    @endforeach
                </div>
                <div>
                    <button class="btn" type="submit">Simpan Permissions</button>
                </div>
            </form>
        </div>
        @endforeach
    </div>
</div>
@endsection