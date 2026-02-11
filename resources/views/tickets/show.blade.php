@extends('layouts.app')

@section('content')

<div class="card shadow">
    <div class="card-header bg-info text-white">
        Detail Ticket
    </div>

    <div class="card-body">
        <h4 class="mb-3">{{ $ticket->title }}</h4>

        <p>
            <strong>Deskripsi:</strong><br>
            {{ $ticket->description }}
        </p>

        <p>
            <strong>Status:</strong>
            <span class="badge bg-success">{{ $ticket->status }}</span>
        </p>

        <a href="{{ route('tickets.index') }}" class="btn btn-secondary">Kembali</a>
        <a href="{{ route('tickets.edit', $ticket->id) }}" class="btn btn-warning">Edit</a>
    </div>
</div>

@endsection
