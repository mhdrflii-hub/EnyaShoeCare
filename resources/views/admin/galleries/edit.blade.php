@extends('admin.layout')
@section('title', 'Edit Galeri')
@section('content')
    <div class="admin-page-heading"><div><h1>Edit dokumentasi</h1><p>Perbarui galeri {{ $gallery->title }}.</p></div></div>
    <section class="admin-panel"><div class="admin-panel-body">@include('admin.galleries._form')</div></section>
@endsection
