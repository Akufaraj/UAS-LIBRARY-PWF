@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h3 class="mb-3">Dashboard</h3>

    <div class="row">
        <div class="col-md-3 mb-3">
            <div class="card">
                <div class="card-body">
                    <div class="fs-2 fw-bold">{{ $totalTitles }}</div>
                    <div class="text-muted">Jumlah Judul Buku</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card">
                <div class="card-body">
                    <div class="fs-2 fw-bold">{{ $totalStock }}</div>
                    <div class="text-muted">Jumlah Stok Buku</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card">
                <div class="card-body">
                    <div class="fs-2 fw-bold">{{ $totalMembers }}</div>
                    <div class="text-muted">Jumlah Member</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card">
                <div class="card-body">
                    <div class="fs-2 fw-bold">{{ $activeBorrowings }}</div>
                    <div class="text-muted">Sedang Dipinjam</div>
                    <small class="text-muted">{{ $activeCopies }} eksemplar</small>
                </div>
            </div>
        </div>
    </div>
@endsection
