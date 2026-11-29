@extends('layouts.app')

@section('title', 'Tambah User')

@section('content')
    <h3 class="mb-3">Tambah User</h3>

    <div class="card">
        <div class="card-body">
            @include('partials.errors')

            <form method="POST" action="{{ route('users.store') }}">
                @csrf
                @include('users._form')

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('users.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
