@extends('admin.layout')
@section('title', 'Tambah Artikel')
@section('content')
    <div class="admin-page-heading"><div><h1>Tulis artikel</h1><p>Artikel draft tidak ditampilkan kepada pengunjung.</p></div></div>
    <section class="admin-panel"><div class="admin-panel-body">@include('admin.articles._form')</div></section>
@endsection
