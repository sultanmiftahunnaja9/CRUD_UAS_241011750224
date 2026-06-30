@extends('layouts.app')
@section('content')
<h3>Tambah Data Campaign</h3>
<form action="{{ route('admin.campaigns.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label>ID Campaign</label>
        <input type="text" name="id_campaign" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Nama Produk</label>
        <input type="text" name="nama_produk" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Platform</label>
        <input type="text" name="platform" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Durasi</label>
        <input type="text" name="durasi" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Biaya (Rp)</label>
        <input type="number" name="biaya" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Gambar</label>
        <input type="file" name="gambar" class="form-control" accept="image/*" required>
    </div>
    <button type="submit" class="btn btn-primary">Simpan</button>
</form>
@endsection