@extends('layout.global', ['title' => 'Edit Role'])

@section('content')
<h1 class="section-title">Edit Role</h1>
<div class="card" style="padding:20px;">
    <form action="{{ route('roles.update', $role) }}" method="POST" class="split">
        @csrf @method('PUT')
        <div class="stack">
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
                <a class="btn ghost" href="{{ route('roles.index') }}">Kembali</a>
            </div>
        </div>

        <div>
            <h3 style="margin:0 0 10px">Permissions</h3>
            <div class="panel">
                <div class="toolbar">
                    <input class="input" id="perm-search" type="text" placeholder="Cari permission...">
                </div>
                <div class="scroll">
                    <div class="checklist">
                        @foreach($permissions as $perm)
                            <label class="check" data-perm-item data-perm-text="{{ strtolower($perm->name.' '.$perm->slug) }}">
                                <input type="checkbox" name="permissions[]" value="{{ $perm->id }}" {{ in_array($perm->id, $rolePermIds) ? 'checked' : '' }} />
                                <span>{{ $perm->name }}</span>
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
        const input = document.getElementById('perm-search');
        if(!input) return;
        input.addEventListener('input', function(e){
            const q = e.target.value.toLowerCase();
            document.querySelectorAll('[data-perm-item]').forEach(function(el){
                const t = el.getAttribute('data-perm-text') || '';
                el.style.display = t.includes(q) ? '' : 'none';
            });
        });
    })();
</script>
@endsection