@extends('layouts.app')
@section('title', 'Tambah Barang')

@section('content')
<div class="card p-4" style="max-width:600px">
    <form action="{{ route('barang.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('barang._form')
        <button class="btn btn-navy mt-2">Simpan Barang</button>
    </form>
</div>
@endsection
