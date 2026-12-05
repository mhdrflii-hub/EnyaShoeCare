@extends('admin.layout')
@section('title', 'Edit Layanan')
@section('content')
    <div class="admin-page-heading"><div><h1>Edit layanan</h1><p>Perbarui informasi {{ $service->name }}.</p></div></div>
    <section class="admin-panel"><div class="admin-panel-body">@include('admin.services._form')</div></section>
@endsection
