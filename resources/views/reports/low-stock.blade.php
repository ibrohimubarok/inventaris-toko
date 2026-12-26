@extends('layouts.app')

@section('title', 'Laporan Stok Menipis')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Laporan Stok Menipis</h3>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-danger fs-6">{{ $items->count() }} barang</span>
            <button type="button" onclick="window.print()"
                    class="btn btn-outline-secondary btn-sm d-print-none">Cetak</button>
        </div>
    </div>

    <p class="d-none d-print-block">Dicetak: {{ now()->format('d/m/Y H:i') }}</p>

    <form method="GET" action="{{ route('reports.low-stock') }}" class="row g-2 mb-3 d-print-none">
        <div class="col-md-4">
            <select name="category_id" class="form-select" onchange="this.form.submit()">
                <option value="">Semua kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                            @selected(request('category_id') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th class="text-end">Stok</th>
                        <th class="text-end">Batas</th>
                        <th>Status</th>
                        <th class="d-print-none" style="width: 120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->code }}</td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->category->name }}</td>
                            <td class="text-end">{{ $item->stock }}</td>
                            <td class="text-end">{{ $item->min_stock }}</td>
                            <td>
                                @if ($item->stock === 0)
                                    <span class="badge bg-danger">Habis</span>
                                @else
                                    <span class="badge bg-warning text-dark">Menipis</span>
                                @endif
                            </td>
                            <td class="d-print-none">
                                <a href="{{ route('stock.in.create', ['item' => $item->id]) }}"
                                   class="btn btn-sm btn-success">Stok Masuk</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                Tidak ada barang dengan stok menipis.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
