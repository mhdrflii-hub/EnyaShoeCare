@extends('admin.layout')
@section('title', 'Edit Profil')
@section('content')
    <div class="admin-page-heading"><div><h1>Edit profil perusahaan</h1><p>Perbarui informasi {{ $profile->name }}.</p></div></div>
    <section class="admin-panel"><div class="admin-panel-body">@include('admin.company-profiles._form')</div></section>
@endsection
