@extends('layouts.main')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Items</h2>
    <a href="{{ route('items.create') }}" class="btn btn-primary">+ Add Item</a>
</div>

<table class="table table-bordered table-hover">
    <thead class="table-dark">
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Rate</th>
            <th>GST</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($items as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->name }}</td>
            <td>{{ $item->rate ?? '—' }}</td>
            <td>{{ $item->gstRate?->label ?? '—' }}</td>
            <td>
                <a href="{{ route('items.show', $item) }}" class="btn btn-sm btn-primary">Show</a>
                <a href="{{ route('items.edit', $item) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('items.destroy', $item) }}" method="POST"
                    class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="text-center text-muted">No items found.</td>
        </tr>
        @endforelse
    </tbody>
</table>
{{ $items->links('pagination::bootstrap-5') }}



@endsection