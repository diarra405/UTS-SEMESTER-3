@extends('layouts.app')
@section('title', 'Tambah Biodata')

@section('content')
<p class="cap"><a href="{{ route('biodata.index') }}">Daftar biodata</a> / Tambah biodata</p>
<form class="card form-card" method="POST" action="{{ route('biodata.store') }}" enctype="multipart/form-data" novalidate>
    <h1 class="h2">Tambah biodata</h1>
    @include('biodata._form', ['method' => 'POST'])
</form>
@endsection
