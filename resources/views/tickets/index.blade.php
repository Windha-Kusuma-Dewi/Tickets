@extends('layouts.app')

@section('content')

<a href="{{ route('tickets.create') }}" class="btn btn-primary mb-3">Tambah Ticket</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Title</th>
            <th>Status</th>
            <th width="200">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($tickets as $ticket)
        <tr>
            <td>{{ $ticket->title }}</td>
            <td>
                <span class="badge bg-success">{{ $ticket->status }}</span>
            </td>
            <td>
                <a href="{{ route('tickets.show',$ticket->id) }}" class="btn btn-info btn-sm">Detail</a>
                <a href="{{ route('tickets.edit',$ticket->id) }}" class="btn btn-warning btn-sm">Edit</a>

                <form action="{{ route('tickets.destroy',$ticket->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
