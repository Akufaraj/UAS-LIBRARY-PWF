<div class="row g-2 mb-2 book-row">
    <div class="col-md-7">
        <select name="books[{{ $index }}][book_id]" class="form-select" required>
            <option value="">Pilih buku</option>
            @foreach ($books as $book)
                <option value="{{ $book->id }}" {{ (string) $selectedBookId === (string) $book->id ? 'selected' : '' }}>
                    {{ $book->title }} - {{ $book->category->name }} (stok {{ $book->stock }})
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <input type="number" name="books[{{ $index }}][quantity]" class="form-control" value="{{ $quantity }}" min="1" required>
    </div>
    <div class="col-md-2">
        <button type="button" class="btn btn-danger w-100 remove-book-row">Hapus</button>
    </div>
</div>
