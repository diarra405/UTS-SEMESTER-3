@extends('layouts.app')
@section('title', 'Edit Biodata')

@section('content')
<p class="cap"><a href="{{ route('biodata.index') }}">Daftar biodata</a> / Edit biodata</p>
<form class="card form-card" method="POST" action="{{ route('biodata.update', $biodata) }}" enctype="multipart/form-data" novalidate>
    <h1 class="h2">Edit biodata</h1>
    @include('biodata._form', ['method' => 'PUT'])
</form>
@endsection
