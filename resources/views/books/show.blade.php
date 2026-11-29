@extends('layouts.app')

@section('title', 'Detail Buku')

@section('content')
    <h3 class="mb-3">Detail Buku</h3>

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered mb-0">
                <tbody>
                    <tr>
                        <th style="width: 200px;">Kode Buku</th>
                        <td>{{ $book->code }}</td>
                    </tr>
                    <tr>
                        <th>Judul</th>
                        <td>{{ $book->title }}</td>
                    </tr>
                    <tr>
                        <th>Kategori</th>
                        <td>{{ $book->category->name }}</td>
                    </tr>
                    <tr>
                        <th>Penulis</th>
                        <td>{{ $book->author }}</td>
                    </tr>
                    <tr>
                        <th>Penerbit</th>
                        <td>{{ $book->publisher }}</td>
                    </tr>
                    <tr>
                        <th>Tahun Terbit</th>
                        <td>{{ $book->publication_year }}</td>
                    </tr>
                    <tr>
                        <th>Stok</th>
                        <td>{{ $book->stock }}</td>
                    </tr>
                </tbody>
            </table>

            <div class="mt-3">
                <a href="{{ route('books.edit', $book) }}" class="btn btn-warning">Edit</a>
                <a href="{{ route('books.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
@endsection
