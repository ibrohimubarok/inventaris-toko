@extends('layouts.app')

@section('title', 'Stok Keluar')

@section('content')
    <h3 class="mb-3">Stok Keluar</h3>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('stock.out.store') }}">
                @csrf

                <div class="mb-3">
                    <label for="item_id" class="form-label">Barang</label>
                    <select name="item_id" id="item_id"
                            class="form-select @error('item_id') is-invalid @enderror" required>
                        <option value="">-- Pilih barang --</option>
                        @foreach ($items as $item)
                            <option value="{{ $item->id }}"
                                    @selected(old('item_id', request('item')) == $item->id)>
                                {{ $item->code }} - {{ $item->name }} (stok: {{ $item->stock }})
                            </option>
                        @endforeach
                    </select>
                    @error('item_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="quantity" class="form-label">Jumlah Keluar</label>
                        <input type="number" name="quantity" id="quantity" min="1"
                               class="form-control @error('quantity') is-invalid @enderror"
                               value="{{ (string) old('quantity') }}" required>
                        @error('quantity')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-8 mb-3">
                        <label for="note" class="form-label">Catatan (opsional)</label>
                        <input type="text" name="note" id="note"
                               class="form-control @error('note') is-invalid @enderror"
                               value="{{ (string) old('note') }}" placeholder="Misalnya: terjual, rusak, kedaluwarsa">
                        @error('note')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <button type="submit" class="btn btn-danger">Catat Stok Keluar</button>
                <a href="{{ route('items.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
