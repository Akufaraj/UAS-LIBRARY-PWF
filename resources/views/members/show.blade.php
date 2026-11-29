@extends('layouts.app')

@section('title', 'Detail Anggota')

@section('content')
    <h3 class="mb-3">Detail Anggota</h3>

    <div class="card mb-3">
        <div class="card-body">
            <table class="table table-bordered mb-0">
                <tbody>
                    <tr>
                        <th style="width: 200px;">Kode Anggota</th>
                        <td>{{ $member->member_code }}</td>
                    </tr>
                    <tr>
                        <th>Nama</th>
                        <td>{{ $member->name }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ $member->email ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Nomor Telepon</th>
                        <td>{{ $member->phone }}</td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td>{{ $member->address }}</td>
                    </tr>
                </tbody>
            </table>

            <div class="mt-3">
                <a href="{{ route('members.edit', $member) }}" class="btn btn-warning">Edit</a>
                <a href="{{ route('members.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>

    <h5 class="mb-3">Riwayat Peminjaman</h5>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Tanggal Pinjam</th>
                            <th>Jatuh Tempo</th>
                            <th>Tanggal Kembali</th>
                            <th>Status</th>
                            <th>Buku</th>
                            <th>Petugas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($member->borrowings as $borrowing)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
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
                                <td>
                                    @foreach ($borrowing->details as $detail)
                                        {{ $detail->book->title }} ({{ $detail->quantity }})<br>
                                    @endforeach
                                </td>
                                <td>{{ $borrowing->user->name }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">Belum ada riwayat peminjaman.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
