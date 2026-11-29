@extends('layouts.app')

@section('title', 'Tambah Anggota')

@section('content')
    <h3 class="mb-3">Tambah Anggota</h3>

    <div class="card">
        <div class="card-body">
            @include('partials.errors')

            <form method="POST" action="{{ route('members.store') }}">
                @csrf
                @include('members._form', ['member' => null])

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('members.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
