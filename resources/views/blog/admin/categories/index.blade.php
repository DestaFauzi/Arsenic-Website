@extends('layout.global')

@section('title','Kategori Blog')

@section('content')
<div class="toolbar">
    <h1 class="section-title">Kategori Blog</h1>
    @canp('blog.categories.create')
    <a href="{{ route('blog.categories.create') }}" class="btn">Tambah Kategori</a>
    @endcanp
</div>

@if(session('success'))
<div class="panel" style="border-color:#a7f3d0;background:#ecfdf5;color:#065f46;">{{ session('success') }}</div>
@endif

<div class="card" style="padding:0;">
    <table class="table">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Slug</th>
                <th style="width:160px">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $c)
            <tr>
                <td>{{ $c->name }}</td>
                <td class="muted">/{{ $c->slug }}</td>
                <td>
                    @canp('blog.categories.edit')
                    <a href="{{ route('blog.categories.edit',$c) }}" class="btn ghost">Edit</a>
                    @endcanp
                    @canp('blog.categories.delete')
                    <form action="{{ route('blog.categories.destroy',$c) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button class="btn secondary" onclick="return confirm('Hapus kategori ini?')">Hapus</button>
                    </form>
                    @endcanp
                </td>
            </tr>
            @empty
            <tr><td colspan="3" class="muted">Belum ada kategori.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top:12px;">{{ $categories->links() }}</div>
@endsection