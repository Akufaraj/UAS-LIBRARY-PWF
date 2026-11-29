<div class="mb-3">
    <label for="category_id" class="form-label">Kategori</label>
    <select class="form-select" id="category_id" name="category_id" required>
        <option value="">Pilih kategori</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" {{ (string) old('category_id', $book->category_id ?? '') === (string) $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label for="code" class="form-label">Kode Buku</label>
    <input type="text" class="form-control" id="code" name="code" value="{{ old('code', $book->code ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="title" class="form-label">Judul Buku</label>
    <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $book->title ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="author" class="form-label">Penulis</label>
    <input type="text" class="form-control" id="author" name="author" value="{{ old('author', $book->author ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="publisher" class="form-label">Penerbit</label>
    <input type="text" class="form-control" id="publisher" name="publisher" value="{{ old('publisher', $book->publisher ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="publication_year" class="form-label">Tahun Terbit</label>
    <input type="number" class="form-control" id="publication_year" name="publication_year" value="{{ old('publication_year', $book->publication_year ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="stock" class="form-label">Stok</label>
    <input type="number" class="form-control" id="stock" name="stock" value="{{ old('stock', $book->stock ?? 0) }}" min="0" required>
</div>
