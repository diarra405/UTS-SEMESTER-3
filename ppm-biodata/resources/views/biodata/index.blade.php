@extends('layouts.app')
@section('title', 'Daftar Biodata')

@section('content')
<div class="bar">
    <div>
        <h1 class="h2">Daftar biodata mahasiswa</h1>
        <p class="muted">{{ $biodatas->count() }} mahasiswa terdaftar</p>
    </div>
    <div class="tools">
        <form method="GET" action="{{ route('biodata.index') }}">
            <input class="in" style="width:240px" type="search" name="q" value="{{ $q }}" placeholder="Cari nama atau NIM" aria-label="Cari">
        </form>
        <a class="btn btn-primary" href="{{ route('biodata.create') }}">+ Tambah Biodata</a>
    </div>
</div>

<div class="tbl-wrap">
    <table>
        <thead>
        <tr><th>Mahasiswa</th><th>NIM</th><th>Program Studi</th><th>Jenis Kelamin</th><th>Nomor HP</th><th>Aksi</th></tr>
        </thead>
        <tbody>
        @forelse ($biodatas as $b)
            <tr>
                <td>
                    <div class="who">
                        @if ($b->foto_url)
                            <img class="av" src="{{ $b->foto_url }}" alt="Foto {{ $b->nama_lengkap }}">
                        @else
                            <span class="av">{{ $b->inisial }}</span>
                        @endif
                        {{ $b->nama_lengkap }}
                    </div>
                </td>
                <td>{{ $b->nim }}</td>
                <td><span class="badge b-{{ $b->program_studi }}">{{ $b->prodi_label }}</span></td>
                <td>{{ $b->jenis_kelamin_label }}</td>
                <td>{{ $b->no_hp }}</td>
                <td>
                    <div class="acts">
                        <a class="btn btn-secondary btn-sm" href="{{ route('biodata.show', $b) }}">Detail</a>
                        <a class="btn btn-secondary btn-sm" href="{{ route('biodata.edit', $b) }}">Edit</a>
                        <button type="button" class="btn btn-danger btn-sm" data-delete
                                data-action="{{ route('biodata.destroy', $b) }}" data-name="{{ $b->nama_lengkap }}">Hapus</button>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="empty">Belum ada data. Klik “+ Tambah Biodata” untuk mulai.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

{{-- Dialog konfirmasi sebelum penghapusan --}}
<dialog id="dlg">
    <form method="POST" id="delForm">
        @csrf
        @method('DELETE')
        <div>
            <h3 class="h2" style="font-size:18px">Hapus biodata?</h3>
            <p class="muted">Data <strong id="delName"></strong> akan dihapus permanen.</p>
        </div>
        <div class="foot" style="border:0;padding:0">
            <button type="button" class="btn btn-secondary" id="delCancel">Batal</button>
            <button type="submit" class="btn btn-danger">Ya, hapus</button>
        </div>
    </form>
</dialog>
@endsection

@push('scripts')
<script>
    const dlg = document.getElementById('dlg');
    document.querySelectorAll('[data-delete]').forEach(btn => btn.addEventListener('click', () => {
        document.getElementById('delForm').action = btn.dataset.action;
        document.getElementById('delName').textContent = btn.dataset.name;
        dlg.showModal();
    }));
    document.getElementById('delCancel').addEventListener('click', () => dlg.close());
</script>
@endpush
