@extends('layouts.app')

@section('title', 'Manajemen Peminjaman')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Manajemen Peminjaman</h3>
        <a href="{{ route('borrowings.create') }}" class="btn btn-primary">Tambah Peminjaman</a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Anggota</th>
                            <th>Tanggal Pinjam</th>
                            <th>Jatuh Tempo</th>
                            <th>Tanggal Kembali</th>
                            <th>Status</th>
                            <th>Jumlah Buku</th>
                            <th>Petugas</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($borrowings as $borrowing)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $borrowing->member->name }}</td>
                                <td>{{ $borrowing->borrow_date->format('d-m-Y') }}</td>
                                <td>{{ $borrowing->due_date->format('d-m-Y') }}</td>
                                <td>{{ $borrowing->return_date?->format('d-m-Y') ?? '-' }}</td>
                                <td>
                                    @if ($borrowing->status === 'borrowed')
                                        <span class="badge bg-warning text-dark">Dipinjam</span>
                                    @else
                                        <span class="badge bg-success">Dikembalikan</span>
                                    @endif
                                </td>
                                <td>{{ $borrowing->details_count }}</td>
                                <td>{{ $borrowing->user->name }}</td>
                                <td>
                                    <a href="{{ route('borrowings.show', $borrowing) }}" class="btn btn-secondary btn-sm">Detail</a>
                                    @if ($borrowing->status === 'borrowed')
                                        <form method="POST" action="{{ route('borrowings.return', $borrowing) }}" class="d-inline" onsubmit="return confirm('Proses pengembalian buku ini?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-success btn-sm">Kembalikan</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center">Belum ada data peminjaman.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
