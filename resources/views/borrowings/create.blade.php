@extends('layouts.app')

@section('title', 'Tambah Peminjaman')

@section('content')
    <h3 class="mb-3">Tambah Peminjaman</h3>

    <div class="card">
        <div class="card-body">
            @include('partials.errors')

            @php
                $oldBooks = old('books', [['book_id' => '', 'quantity' => 1]]);
                if (count($oldBooks) === 0) {
                    $oldBooks = [['book_id' => '', 'quantity' => 1]];
                }
            @endphp

            <form method="POST" action="{{ route('borrowings.store') }}">
                @csrf

                <div class="mb-3">
                    <label for="member_id" class="form-label">Anggota</label>
                    <select class="form-select" id="member_id" name="member_id" required>
                        <option value="">Pilih anggota</option>
                        @foreach ($members as $member)
                            <option value="{{ $member->id }}" {{ (string) old('member_id') === (string) $member->id ? 'selected' : '' }}>
                                {{ $member->member_code }} - {{ $member->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="borrow_date" class="form-label">Tanggal Pinjam</label>
                    <input type="date" class="form-control" id="borrow_date" name="borrow_date" value="{{ old('borrow_date', now()->toDateString()) }}" required>
                    <div class="form-text">Jatuh tempo dihitung otomatis 7 hari setelah tanggal pinjam.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Daftar Buku</label>
                    <div class="row g-2 mb-2 fw-bold">
                        <div class="col-md-7">Buku</div>
                        <div class="col-md-3">Jumlah</div>
                        <div class="col-md-2">Aksi</div>
                    </div>

                    <div id="book-rows">
                        @foreach ($oldBooks as $index => $row)
                            @include('borrowings._book_row', [
                                'index' => $index,
                                'selectedBookId' => $row['book_id'] ?? '',
                                'quantity' => $row['quantity'] ?? 1,
                            ])
                        @endforeach
                    </div>

                    <button type="button" class="btn btn-secondary btn-sm" id="add-book-row">Tambah Baris Buku</button>
                </div>

                <button type="submit" class="btn btn-primary">Simpan Peminjaman</button>
                <a href="{{ route('borrowings.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>

    <template id="book-row-template">
        @include('borrowings._book_row', [
            'index' => '__INDEX__',
            'selectedBookId' => '',
            'quantity' => 1,
        ])
    </template>
@endsection

@push('scripts')
    <script>
        const bookRows = document.getElementById('book-rows');
        const bookRowTemplate = document.getElementById('book-row-template');
        let bookIndex = {{ count($oldBooks) }};

        document.getElementById('add-book-row').addEventListener('click', function () {
            const row = bookRowTemplate.innerHTML.replaceAll('__INDEX__', bookIndex);
            bookIndex++;
            bookRows.insertAdjacentHTML('beforeend', row);
        });

        bookRows.addEventListener('click', function (event) {
            const button = event.target.closest('.remove-book-row');

            if (! button) {
                return;
            }

            if (bookRows.querySelectorAll('.book-row').length > 1) {
                button.closest('.book-row').remove();
            }
        });
    </script>
@endpush
