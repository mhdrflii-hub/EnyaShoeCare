@extends('admin.layout')
@section('title', 'Tambah Layanan')
@section('content')
    <div class="admin-page-heading"><div><h1>Tambah layanan</h1><p>Tambahkan detail layanan baru ke katalog.</p></div></div>
    <section class="admin-panel"><div class="admin-panel-body">@include('admin.services._form')</div></section>
@endsection
