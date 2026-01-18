@extends('layouts.app')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Barang</h1>
        <a href="{{ route('barang.list') }}" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Edit Barang</h6>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('barang.update', $barang->id_barang) }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="nama_barang">Nama Barang</label>
                    <input type="text" class="form-control form-control-user @error('nama_barang') is-invalid @enderror"
                        id="nama_barang" name="nama_barang" value="{{ old('nama_barang', $barang->nama_barang) }}" required>
                    @error('nama_barang')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="deskripsi_barang">Deskripsi</label>
                    <textarea class="form-control @error('deskripsi_barang') is-invalid @enderror"
                        id="deskripsi_barang" name="deskripsi_barang" rows="3" required>{{ old('deskripsi_barang', $barang->deskripsi_barang) }}</textarea>
                    @error('deskripsi_barang')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="id_kategori">Kategori</label>
                    <select class="form-control @error('id_kategori') is-invalid @enderror" id="id_kategori" name="id_kategori" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategoris as $kat)
                            <option value="{{ $kat->id_kategori }}" {{ (old('id_kategori') ?? $barang->id_kategori) == $kat->id_kategori ? 'selected' : '' }}>
                                {{ $kat->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_kategori')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="harga_barang">Harga (Rp)</label>
                    <input type="number" step="0.01" class="form-control form-control-user @error('harga_barang') is-invalid @enderror"
                        id="harga_barang" name="harga_barang" value="{{ old('harga_barang', $barang->harga_barang) }}" min="0" required>
                    @error('harga_barang')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="stok_barang">Stok</label>
                    <input type="number" class="form-control form-control-user @error('stok_barang') is-invalid @enderror"
                        id="stok_barang" name="stok_barang" value="{{ old('stok_barang', $barang->stok_barang) }}" min="0" required>
                    @error('stok_barang')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="tanggal_barang">Tanggal Masuk</label>
                    <input type="date" class="form-control form-control-user @error('tanggal_barang') is-invalid @enderror"
                        id="tanggal_barang" name="tanggal_barang" value="{{ old('tanggal_barang', $barang->tanggal_barang?->format('Y-m-d')) }}" required>
                    @error('tanggal_barang')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary btn-user btn-block">
                    Update Barang
                </button>
            </form>
        </div>
    </div>
@endsection