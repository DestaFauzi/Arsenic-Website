@extends('layout.global')

@section('title','Kelola Blog')

@section('content')
<div class="toolbar">
    <h1 class="section-title">Blog</h1>
    @canp('blog.create')
    <a href="{{ route('blogs.create') }}" class="btn">Tambah Blog</a>
    @endcanp
    </div>

@if(session('success'))
<div class="panel" style="border-color:#a7f3d0;background:#ecfdf5;color:#065f46;">{{ session('success') }}</div>
@endif

<div class="card" style="padding:0;">
    <table class="table">
        <thead>
            <tr>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Penulis</th>
                <th>Publish</th>
                <th>Trending</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($blogs as $b)
            <tr>
                <td>
                    <div style="font-weight:600">{{ $b->title }}</div>
                    <div class="slug">/{{ $b->slug }}</div>
                </td>
                <td>{{ $b->category?->name ?? '-' }}</td>
                <td>{{ $b->author_name ?? '-' }}</td>
                <td>{{ $b->is_published ? 'Ya' : 'Tidak' }}</td>
                <td>{{ $b->is_trending ? 'Ya' : 'Tidak' }}</td>
                <td>
                    @canp('blog.edit')
                    <a href="{{ route('blogs.edit',$b) }}" class="btn ghost">Edit</a>
                    @endcanp
                    @canp('blog.delete')
                    <form method="POST" action="{{ route('blogs.destroy',$b) }}" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button class="btn secondary" onclick="return confirm('Hapus blog ini?')">Hapus</button>
                    </form>
                    @endcanp
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="muted">Belum ada artikel.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top:12px;">{{ $blogs->links() }}</div>
@endsection