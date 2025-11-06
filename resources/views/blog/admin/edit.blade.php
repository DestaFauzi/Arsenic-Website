@extends('layout.global')

@section('title','Edit Blog')

@section('content')
<h1 class="section-title">Edit Blog</h1>
<form method="POST" action="{{ route('blogs.update',$blog) }}" enctype="multipart/form-data" class="stack">
    @csrf
    @method('PUT')
    <div class="panel stack">
        <div class="split">
            <div class="field">
                <label>Judul</label>
                <input type="text" name="title" class="input" value="{{ old('title',$blog->title) }}" required>
                @error('title')<div class="muted">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label>Slug</label>
                <input type="text" name="slug" class="input" value="{{ old('slug',$blog->slug) }}" required>
                @error('slug')<div class="muted">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="split">
            <div class="field">
                <label>Kategori</label>
                <select name="category_id" class="input">
                    <option value="">-</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" @selected(old('category_id',$blog->category_id)==$c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label>Penulis</label>
                <input type="text" name="author_name" class="input" value="{{ old('author_name',$blog->author_name) }}">
            </div>
        </div>

        <div class="field">
            <label>Gambar</label>
            <input type="file" name="image" accept="image/*" class="input">
            @if($blog->image_filename)
            <div style="margin-top:8px;">
                <img src="{{ route('assets.blog.image',$blog->image_filename) }}" alt="Gambar" style="height:80px;border-radius:8px;border:1px solid #e5e7eb;">
            </div>
            @endif
        </div>

        <div class="field">
            <label>Excerpt</label>
            <input type="text" name="excerpt" class="input" value="{{ old('excerpt',$blog->excerpt) }}">
        </div>
        <div class="field">
            <label>Konten</label>
            <textarea id="blog-content" name="content" class="input" rows="10">{{ old('content',$blog->content) }}</textarea>
        </div>

        <div class="split">
            <div class="field"><label><input type="checkbox" name="is_published" value="1" @checked(old('is_published',$blog->is_published))> Publish</label></div>
            <div class="field"><label><input type="checkbox" name="is_trending" value="1" @checked(old('is_trending',$blog->is_trending))> Tandai Trending</label></div>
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