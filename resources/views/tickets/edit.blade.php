@extends('layouts.app')

@section('content')

<div class="card shadow">
    <div class="card-header bg-warning">
        Edit Ticket
    </div>

    <div class="card-body">
        <form action="{{ route('tickets.update', $ticket->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Judul Ticket</label>
                <input 
                    type="text" 
                    name="title" 
                    class="form-control" 
                    value="{{ $ticket->title }}"
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea 
                    name="description" 
                    class="form-control" 
                    rows="4"
                >{{ $ticket->description }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="open" {{ $ticket->status == 'open' ? 'selected' : '' }}>Open</option>
                    <option value="progress" {{ $ticket->status == 'progress' ? 'selected' : '' }}>Progress</option>
                    <option value="done" {{ $ticket->status == 'done' ? 'selected' : '' }}>Done</option>
                </select>
            </div>

            <button type="submit" class="btn btn-success">Update</button>
            <a href="{{ route('tickets.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

@endsection
