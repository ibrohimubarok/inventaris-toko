@extends('layouts.app')

@section('title', 'Ubah Barang')

@section('content')
    <h3 class="mb-3">Ubah Barang</h3>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('items.update', $item) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="category_id" class="form-label">Kategori</label>
                    <select name="category_id" id="category_id"
                            class="form-select @error('category_id') is-invalid @enderror" required>
                        <option value="">-- Pilih kategori --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                    @selected(old('category_id', $item->category_id) == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="code" class="form-label">Kode</label>
                        <input type="text" name="code" id="code"
                               class="form-control @error('code') is-invalid @enderror"
                               value="{{ (string) old('code', $item->code) }}" required>
                        @error('code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-8 mb-3">
                        <label for="name" class="form-label">Nama</label>
                        <input type="text" name="name" id="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ (string) old('name', $item->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="price" class="form-label">Harga (Rp)</label>
                        <input type="number" name="price" id="price" min="0"
                               class="form-control @error('price') is-invalid @enderror"
                               value="{{ (string) old('price', $item->price) }}" required>
                        @error('price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Stok Saat Ini</label>
                        <input type="text" class="form-control" value="{{ $item->stock }}" disabled>
                        <div class="form-text">Diubah lewat stok masuk/keluar.</div>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="min_stock" class="form-label">Batas Stok Menipis</label>
                        <input type="number" name="min_stock" id="min_stock" min="0"
                               class="form-control @error('min_stock') is-invalid @enderror"
                               value="{{ (string) old('min_stock', $item->min_stock) }}" required>
                        @error('min_stock')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('items.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
