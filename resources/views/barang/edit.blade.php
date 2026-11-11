@extends('layouts.app')
@section('title', 'Edit Barang')

@section('content')
<div class="card p-4" style="max-width:600px">
    <form action="{{ route('barang.update', $barang) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        @include('barang._form')
        <button class="btn btn-navy mt-2">Simpan Perubahan</button>
    </form>
</div>
@endsection
