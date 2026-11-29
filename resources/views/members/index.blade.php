@extends('layouts.app')

@section('title', 'Manajemen Anggota')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Manajemen Anggota</h3>
        <a href="{{ route('members.create') }}" class="btn btn-primary">Tambah Anggota</a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Kode Anggota</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Telepon</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($members as $member)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $member->member_code }}</td>
                                <td>{{ $member->name }}</td>
                                <td>{{ $member->email ?? '-' }}</td>
                                <td>{{ $member->phone }}</td>
                                <td>
                                    <a href="{{ route('members.show', $member) }}" class="btn btn-secondary btn-sm">Detail</a>
                                    <a href="{{ route('members.edit', $member) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('members.destroy', $member) }}" class="d-inline" onsubmit="return confirm('Hapus anggota ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">Belum ada data anggota.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
