@extends('layouts.app')

@section('title', 'Barang')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Barang</h3>
        <a href="{{ route('items.create') }}" class="btn btn-primary">Tambah Barang</a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th class="text-end">Harga</th>
                        <th class="text-end">Stok</th>
                        <th style="width: 280px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->code }}</td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->category->name }}</td>
                            <td class="text-end">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                            <td class="text-end">
                                {{ $item->stock }}
                                @if ($item->stock <= $item->min_stock)
                                    <span class="badge bg-danger">Menipis</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('stock.in.create', ['item' => $item->id]) }}"
                                       class="btn btn-sm btn-success">Masuk</a>
                                @if ($item->stock > 0)
                                    <a href="{{ route('stock.out.create', ['item' => $item->id]) }}"
                                        class="btn btn-sm btn-outline-danger">Keluar</a>
                                @endif
                                <a href="{{ route('items.edit', $item) }}" class="btn btn-sm btn-warning">Ubah</a>

                                <form action="{{ route('items.destroy', $item) }}" method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Hapus barang {{ $item->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">Belum ada barang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
