@extends('layout.global')

@section('title','Edit Service')

@section('content')
<h1 class="section-title">Edit Service</h1>
<form method="POST" action="{{ route('services.update',$service) }}" class="stack">
    @csrf
    @method('PUT')
    <div class="panel stack">
        <div class="split">
            <div class="field">
                <label>Nama</label>
                <input type="text" name="name" class="input" value="{{ old('name',$service->name) }}" required>
                @error('name')<div class="muted">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label>Slug</label>
                <input type="text" name="slug" class="input" value="{{ old('slug',$service->slug) }}" required>
                @error('slug')<div class="muted">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="split">
            <div class="field">
                <label>Icon</label>
                <input type="text" name="icon" class="input" value="{{ old('icon',$service->icon) }}">
            </div>
            <div class="field">
                <label>Kategori</label>
                <input type="text" name="category" class="input" value="{{ old('category',$service->category) }}">
            </div>
        </div>

        <div class="field">
            <label>Deskripsi Singkat</label>
            <input type="text" name="short_desc" class="input" value="{{ old('short_desc',$service->short_desc) }}">
        </div>
        <div class="field">
            <label>Deskripsi</label>
            <textarea name="description" class="input" rows="4">{{ old('description',$service->description) }}</textarea>
        </div>
        <div class="field">
            <label>Fitur (satu poin per baris)</label>
            <textarea name="features_text" class="input" rows="6">{{ old('features_text',$features_text) }}</textarea>
        </div>
        <div class="split">
            <div class="field">
                <label>Urutan</label>
                <input type="number" name="order" class="input" value="{{ old('order',$service->order) }}" min="0">
            </div>
            <div class="field">
                <label><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$service->is_active))> Aktif</label>
            </div>
        </div>
    </div>
    <div>
        <button class="btn">Simpan</button>
        <a href="{{ route('services.index') }}" class="btn ghost">Batal</a>
    </div>
</form>
@endsection