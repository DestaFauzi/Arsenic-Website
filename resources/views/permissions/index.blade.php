@extends('layout.global', ['title' => 'Permissions'])

@section('content')
<h1 class="section-title">Permissions</h1>
<div class="card" style="padding:20px;">
    <p class="muted">Daftar permissions. Gunakan pencarian untuk menemukan item dengan cepat.</p>

    <div class="panel">
        <div class="toolbar">
            <input class="input" id="perm-search" type="text" placeholder="Cari permission...">
        </div>
        <div class="scroll">
            <div class="checklist">
                @foreach($permissions as $perm)
                    <div class="check" data-perm-item data-perm-text="{{ strtolower($perm->name.' '.$perm->slug) }}">
                        <span>{{ $perm->name }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
<script>
    (function(){
        const input = document.getElementById('perm-search');
        if(!input) return;
        input.addEventListener('input', function(e){
            const q = e.target.value.toLowerCase();
            document.querySelectorAll('[data-perm-item]').forEach(function(el){
                const t = el.getAttribute('data-perm-text') || '';
                el.style.display = t.includes(q) ? '' : 'none';
            });
        });
    })();
</script>
@endsection