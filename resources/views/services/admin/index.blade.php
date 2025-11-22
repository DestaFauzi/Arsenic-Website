@extends('layout.global')

@section('title','Kelola Services')

@section('content')
<div class="toolbar">
    <h1 class="section-title">Services</h1>
    @canp('services.create')
    <a href="{{ route('services.create') }}" class="btn">Tambah Service</a>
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
                <th>Kategori</th>
                <th>Urutan</th>
                <th>Aktif</th>
                <th style="width:200px">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($services as $s)
            <tr>
                <td>
                    <div style="display:flex;align-items:center;gap:8px;">
                        <span style="display:inline-flex;width:24px;height:24px;align-items:center;justify-content:center;border-radius:999px;background:#ecfdf5;color:#10b981;">{{ $s->icon }}</span>
                        <div style="font-weight:600">{{ $s->name }}</div>
                    </div>
                    <div class="slug">{{ $s->short_desc }}</div>
                </td>
                <td class="muted">/{{ $s->slug }}</td>
                <td>{{ $s->category ?? '-' }}</td>
                <td>{{ $s->order }}</td>
                <td>{{ $s->is_active ? 'Ya' : 'Tidak' }}</td>
                <td>
                    @canp('services.edit')
                    <a href="{{ route('services.edit',$s) }}" class="btn ghost">Edit</a>
                    @endcanp
                    @canp('services.delete')
                    <form method="POST" action="{{ route('services.destroy',$s) }}" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button class="btn secondary" onclick="return confirm('Hapus service ini?')">Hapus</button>
                    </form>
                    @endcanp
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="muted">Belum ada service.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top:12px;">{{ $services->links() }}</div>
@endsection