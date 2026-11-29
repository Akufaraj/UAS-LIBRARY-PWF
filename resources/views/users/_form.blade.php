@php($editing = isset($user))

<div class="mb-3">
    <label for="name" class="form-label">Nama</label>
    <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $user->name ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="email" class="form-label">Email</label>
    <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $user->email ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="password" class="form-label">Password {{ $editing ? '(kosongkan jika tidak diubah)' : '' }}</label>
    <input type="password" class="form-control" id="password" name="password" {{ $editing ? '' : 'required' }}>
</div>

<div class="mb-3">
    <label for="role" class="form-label">Role</label>
    <select class="form-select" id="role" name="role" required>
        <option value="admin" {{ old('role', $user->role ?? '') === 'admin' ? 'selected' : '' }}>Admin</option>
        <option value="petugas" {{ old('role', $user->role ?? 'petugas') === 'petugas' ? 'selected' : '' }}>Petugas</option>
    </select>
</div>
