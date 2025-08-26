
@extends('layouts.master') {{-- Meng-extend layout utama agar tampilan konsisten --}}

@section('konten') {{-- Awal section 'konten' yang akan diisi di layout master --}}
    <h1>Detail Produk</h1> {{-- Judul halaman --}}
    <hr>
    <div class="card"> {{-- Card Bootstrap untuk membungkus tabel --}}
        <div class="card-header">
            Detail Produk {{-- Header card --}}
        </div>
        
<div class="card-body">
    <img src="https://placehold.co/600x400" class="img-fluid" alt="...">
    <p>Nama Produk : {{$produk->nama_produk}}</p>
    <p>Harga : Rp.{{$produk->harga}}</p>
    <p>Deskripsi : {{$produk->deskripsi_produk}}</p>
    <p>Kategori : Barang Elektronik</p>
    <p>Stok : Tersedia 3</p>
    <a href="/produk" class="btn btn-primary">Kembali Ke Produk</a>
</div>
</div>

@endsection {{-- Akhir section 'konten' --}}