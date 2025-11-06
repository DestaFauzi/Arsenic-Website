@extends('layout.global')

@section('title','Blog Settings')

@section('content')
<div class="page-header">
    <h1>Pengaturan Blog</h1>
    <p class="muted">Atur kategori, top trend, dan penulis untuk ditampilkan di beranda.</p>
</div>

@if(session('success'))
    <div class="alert success">{{ session('success') }}</div>
@endif

<div class="card">
    <form method="POST" action="{{ route('blog.settings.update') }}">
        @csrf
        <div class="form-group">
            <label for="categories">Kategori Blog (pisahkan dengan koma)</label>
            <input type="text" id="categories" name="categories" class="input" placeholder="Teknologi, Retail, ERP" value="{{ implode(', ', $settings->categories ?? []) }}">
            @error('categories')
                <div class="text-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="trending">Top Trend (pisahkan dengan koma)</label>
            <input type="text" id="trending" name="trending" class="input" placeholder="Transformasi Digital, AI untuk Bisnis" value="{{ implode(', ', $settings->trending ?? []) }}">
            @error('trending')
                <div class="text-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="authors">Penulis Blog (pisahkan dengan koma)</label>
            <input type="text" id="authors" name="authors" class="input" placeholder="Andi, Budi, Sari" value="{{ implode(', ', $settings->authors ?? []) }}">
            @error('authors')
                <div class="text-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="actions">
            <button type="submit" class="btn btn-primary">Simpan Pengaturan</button>
        </div>
    </form>
</div>

<style>
.page-header { margin-bottom: 16px; }
.muted { color: #6b7280; }
.card { background: #fff; border: 1px solid #e5e7eb; border-radius: 10px; padding: 16px; }
.form-group { margin-bottom: 14px; }
.input { width: 100%; padding: 10px 12px; border: 1px solid #e5e7eb; border-radius: 8px; }
.input:focus { outline: none; border-color: #10b981; box-shadow: 0 0 0 3px rgba(16,185,129,0.15); }
.actions { text-align: right; }
.btn { display: inline-block; padding: 8px 14px; border-radius: 8px; cursor: pointer; border: 1px solid transparent; }
.btn-primary { background: var(--green); color: #fff; }
.alert.success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; padding: 10px 12px; border-radius: 8px; margin-bottom: 12px; }
.text-error { color: #dc2626; font-size: 13px; margin-top: 6px; }
</style>
@endsection