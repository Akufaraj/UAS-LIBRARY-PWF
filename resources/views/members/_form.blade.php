<div class="mb-3">
    <label for="member_code" class="form-label">Kode Anggota</label>
    <input type="text" class="form-control" id="member_code" name="member_code" value="{{ old('member_code', $member->member_code ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="name" class="form-label">Nama</label>
    <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $member->name ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="email" class="form-label">Email</label>
    <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $member->email ?? '') }}">
</div>

<div class="mb-3">
    <label for="phone" class="form-label">Nomor Telepon</label>
    <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone', $member->phone ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="address" class="form-label">Alamat</label>
    <textarea class="form-control" id="address" name="address" rows="3" required>{{ old('address', $member->address ?? '') }}</textarea>
</div>
