@extends('layouts.app')

@section('title', 'Edit Buku')

@section('content')
    <h3 class="mb-3">Edit Buku</h3>

    <div class="card">
        <div class="card-body">
            @include('partials.errors')

            <form method="POST" action="{{ route('books.update', $book) }}">
                @csrf
                @method('PUT')
                @include('books._form', ['book' => $book])

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('books.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
