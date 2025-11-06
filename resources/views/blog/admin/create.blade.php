@extends('layout.global')

@section('title','Tambah Blog')

@section('content')
<h1 class="section-title">Tambah Blog</h1>
<form method="POST" action="{{ route('blogs.store') }}" enctype="multipart/form-data" class="stack">
    @csrf
    <div class="panel stack">
        <div class="split">
            <div class="field">
                <label>Judul</label>
                <input type="text" name="title" class="input" value="{{ old('title') }}" required>
                @error('title')<div class="muted">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label>Slug</label>
                <input type="text" name="slug" class="input" value="{{ old('slug') }}" placeholder="otomatis dari judul jika kosong">
                @error('slug')<div class="muted">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="split">
            <div class="field">
                <label>Kategori</label>
                <select name="category_id" class="input">
                    <option value="">-</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" @selected(old('category_id')==$c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label>Penulis</label>
                <input type="text" name="author_name" class="input" value="{{ old('author_name') }}">
            </div>
        </div>

        <div class="field">
            <label>Gambar</label>
            <input type="file" name="image" accept="image/*" class="input">
            <div class="slug">ukuran maks 3MB</div>
        </div>

        <div class="field">
            <label>Excerpt</label>
            <input type="text" name="excerpt" class="input" value="{{ old('excerpt') }}" placeholder="ringkasan singkat">
        </div>
        <div class="field">
            <label>Konten</label>
            <textarea id="blog-content" name="content" class="input" rows="10">{{ old('content') }}</textarea>
        </div>

        <div class="split">
            <div class="field"><label><input type="checkbox" name="is_published" value="1" @checked(old('is_published',true))> Publish</label></div>
            <div class="field"><label><input type="checkbox" name="is_trending" value="1" @checked(old('is_trending'))> Tandai Trending</label></div>
        </div>
    </div>
    <div>
        <button class="btn">Simpan</button>
        <a href="{{ route('blogs.index') }}" class="btn ghost">Batal</a>
    </div>
</form>
@endsection

<script src="https://cdn.ckeditor.com/4.22.1/full-all/ckeditor.js"></script>
<script>
    CKEDITOR.replace('blog-content', {
        height: 300,
        filebrowserUploadUrl: '{{ route('ckeditor.upload') }}?_token={{ csrf_token() }}',
        filebrowserUploadMethod: 'form',
        removePlugins: 'cloudservices',
    });
</script>