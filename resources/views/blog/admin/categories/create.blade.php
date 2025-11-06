@extends('layout.global')

@section('title','Tambah Kategori')

@section('content')
<h1 class="section-title">Tambah Kategori Blog</h1>
<form method="POST" action="{{ route('blog.categories.store') }}" class="stack">
    @csrf
    <div class="panel stack">
        <div class="split">
            <div class="field">
                <label>Nama</label>
                <input type="text" name="name" class="input" value="{{ old('name') }}" required>
                @error('name')<div class="muted">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label>Slug (opsional)</label>
                <input type="text" name="slug" class="input" value="{{ old('slug') }}">
                @error('slug')<div class="muted">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>
    <div>
        <button class="btn">Simpan</button>
        <a href="{{ route('blog.categories.index') }}" class="btn ghost">Batal</a>
    </div>
</form>
@endsection