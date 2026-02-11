@extends('layouts.app')

@section('content')

<div class="card shadow">
    <div class="card-header bg-primary text-white">
        Tambah Ticket
    </div>

    <div class="card-body">
        <form action="{{ route('tickets.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Judul Ticket</label>
                <input type="text" name="title" class="form-control" placeholder="Masukkan judul">
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="description" class="form-control" rows="4" placeholder="Masukkan deskripsi"></textarea>
            </div>

            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('tickets.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

@endsection
