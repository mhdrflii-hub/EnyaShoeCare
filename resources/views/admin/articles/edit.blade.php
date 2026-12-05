@extends('admin.layout')
@section('title', 'Edit Artikel')
@section('content')
    <div class="admin-page-heading"><div><h1>Edit artikel</h1><p>Perbarui artikel {{ $article->title }}.</p></div></div>
    <section class="admin-panel"><div class="admin-panel-body">@include('admin.articles._form')</div></section>
@endsection
