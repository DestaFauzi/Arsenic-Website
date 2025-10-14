@extends('layout.global', ['title' => 'Tambah Role'])

@section('content')
<h1 style="margin:0 0 16px">Tambah Role</h1>
<div class="card" style="padding:20px; max-width:600px;">
    <form action="{{ route('roles.store') }}" method="POST" style="display:grid; gap:12px;">
        @csrf
        <label>
            <div>Nama</div>
            <input class="input" type="text" name="name" value="{{ old('name') }}" required />
            @error('name')<div class="muted" style="color:#ef4444">{{ $message }}</div>@enderror
        </label>
        <label>
            <div>Slug</div>
            <input class="input" type="text" name="slug" value="{{ old('slug') }}" required />
            @error('slug')<div class="muted" style="color:#ef4444">{{ $message }}</div>@enderror
        </label>
        <div style="display:flex; gap:10px;">
            <button class="btn" type="submit">Simpan</button>
            <a class="btn secondary" href="{{ route('roles.index') }}">Batal</a>
        </div>
    </form>
    
</div>
@endsection