@extends('admin.layout')
@section('title', 'Tambah Profil')
@section('content')
    <div class="admin-page-heading"><div><h1>Tambah profil perusahaan</h1><p>Isi hanya informasi usaha yang sudah terkonfirmasi.</p></div></div>
    <section class="admin-panel"><div class="admin-panel-body">@include('admin.company-profiles._form')</div></section>
@endsection
