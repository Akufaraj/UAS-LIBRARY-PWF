@extends('layouts.app')

@section('title', 'Detail Peminjaman')

@section('content')
    <h3 class="mb-3">Detail Peminjaman</h3>

    @include('partials.errors')

    <div class="card mb-3">
        <div class="card-body">
            <table class="table table-bordered mb-0">
                <tbody>
                    <tr>
                        <th style="width: 200px;">Petugas Pencatat</th>
                        <td>{{ $borrowing->user->name }}</td>
                    </tr>
                    <tr>
                        <th>Anggota</th>
                        <td>{{ $borrowing->member->member_code }} - {{ $borrowing->member->name }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Pinjam</th>
                        <td>{{ $borrowing->borrow_date->format('d-m-Y') }}</td>
                    </tr>
                    <tr>
                        <th>Jatuh Tempo</th>
                        <td>{{ $borrowing->due_date->format('d-m-Y') }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Kembali</th>
                        <td>{{ $borrowing->return_date?->format('d-m-Y') ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            @if ($borrowing->status === 'borrowed')
                                <span class="badge bg-warning text-dark">Dipinjam</span>
                            @else
                                <span class="badge bg-success">Dikembalikan</span>
                            @endif
                        </td>
                    </tr>
                </tbody>
            </table>

            <div class="mt-3">
                @if ($borrowing->status === 'borrowed')
                    <form method="POST" action="{{ route('borrowings.return', $borrowing) }}" class="d-inline" onsubmit="return confirm('Proses pengembalian buku ini?')">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-success">Kembalikan</button>
                    </form>
                @endif
                <a href="{{ route('borrowings.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>

    <h5 class="mb-3">Daftar Buku</h5>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Kode Buku</th>
                            <th>Judul</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($borrowing->details as $detail)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $detail->book->code }}</td>
                                <td>{{ $detail->book->title }}</td>
                                <td>{{ $detail->quantity }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
