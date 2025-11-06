@extends('layout.global')

@section('title','Edit Kategori')

@section('content')
<h1 class="section-title">Edit Kategori Blog</h1>
<form method="POST" action="{{ route('blog.categories.update',$category) }}" class="stack">
    @csrf
    @method('PUT')
    <div class="panel stack">
        <div class="split">
            <div class="field">
                <label>Nama</label>
                <input type="text" name="name" class="input" value="{{ old('name',$category->name) }}" required>
                @error('name')<div class="muted">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label>Slug</label>
                <input type="text" name="slug" class="input" value="{{ old('slug',$category->slug) }}" required>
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