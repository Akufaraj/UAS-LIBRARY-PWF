@extends('layouts.app')

@section('title', 'Tambah Buku')

@section('content')
    <h3 class="mb-3">Tambah Buku</h3>

    <div class="card">
        <div class="card-body">
            @include('partials.errors')

            <form method="POST" action="{{ route('books.store') }}">
                @csrf
                @include('books._form', ['book' => null])

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('books.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
