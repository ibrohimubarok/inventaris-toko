@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h3 class="mb-3">Dashboard</h3>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted">Total Barang</div>
                    <div class="fs-2 fw-bold">{{ $totalItems }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted">Total Kategori</div>
                    <div class="fs-2 fw-bold">{{ $totalCategories }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <a href="{{ route('reports.low-stock') }}" class="text-decoration-none">
                <div class="card h-100 {{ $lowStockCount > 0 ? 'border-danger' : '' }}">
                    <div class="card-body">
                        <div class="text-muted">Stok Menipis</div>
                        <div class="fs-2 fw-bold {{ $lowStockCount > 0 ? 'text-danger' : 'text-success' }}">
                            {{ $lowStockCount }}
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">Aktivitas Stok Terbaru</div>
        <div class="table-responsive">
            <table class="table mb-0">
                <tbody>
                    @forelse ($recentMovements as $movement)
                        <tr>
                            <td>{{ $movement->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $movement->item->name }}</td>
                            <td>
                                @if ($movement->type === 'in')
                                    <span class="badge bg-success">Masuk</span>
                                @else
                                    <span class="badge bg-danger">Keluar</span>
                                @endif
                            </td>
                            <td class="text-end">{{ $movement->quantity }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td class="text-center text-muted">Belum ada aktivitas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
