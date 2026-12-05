@extends('admin.layout')
@section('title', 'Tambah Galeri')
@section('content')
    <div class="admin-page-heading"><div><h1>Tambah dokumentasi</h1><p>Unggah foto before dan after dari pekerjaan nyata atau tandai sebagai data demo dengan jelas.</p></div></div>
    <section class="admin-panel"><div class="admin-panel-body">@include('admin.galleries._form')</div></section>
@endsection
