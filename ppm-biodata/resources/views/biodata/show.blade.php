@extends('layouts.app')
@section('title', 'Detail Biodata')

@section('content')
<p class="cap"><a href="{{ route('biodata.index') }}">Daftar biodata</a> / Detail</p>
<div class="card form-card">
    <div class="who">
        @if ($biodata->foto_url)
            <img class="av av-lg" src="{{ $biodata->foto_url }}" alt="Foto {{ $biodata->nama_lengkap }}">
        @else
            <span class="av av-lg">{{ $biodata->inisial }}</span>
        @endif
        <div>
            <h1 class="h2">{{ $biodata->nama_lengkap }}</h1>
            <span class="badge b-{{ $biodata->program_studi }}">{{ $biodata->prodi_label }}</span>
        </div>
    </div>
    <dl class="detail">
        <dt>NIM</dt><dd>{{ $biodata->nim }}</dd>
        <dt>Jenis kelamin</dt><dd>{{ $biodata->jenis_kelamin_label }}</dd>
        <dt>Tanggal lahir</dt><dd>{{ $biodata->tanggal_lahir->translatedFormat('d F Y') }}</dd>
        <dt>Nomor HP</dt><dd>{{ $biodata->no_hp }}</dd>
        <dt>Alamat</dt><dd>{{ $biodata->alamat }}</dd>
    </dl>
    <div class="foot">
        <a class="btn btn-secondary" href="{{ route('biodata.index') }}">Kembali</a>
        <a class="btn btn-primary" href="{{ route('biodata.edit', $biodata) }}">Edit</a>
    </div>
</div>
@endsection
