@extends('layouts.app')

@section('title', 'Edit Anggota')

@section('content')
    <h3 class="mb-3">Edit Anggota</h3>

    <div class="card">
        <div class="card-body">
            @include('partials.errors')

            <form method="POST" action="{{ route('members.update', $member) }}">
                @csrf
                @method('PUT')
                @include('members._form', ['member' => $member])

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('members.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
