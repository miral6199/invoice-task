@extends('layouts.main')
@section('content')
<h2>Customer List</h2>
<div class="row">
    <div class="col-lg-12 margin-tb">

        <div class="pull-right">
            <a class="btn btn-success" href="{{ route('customer.create') }}"> Create New customer</a>
        </div>
    </div>
</div>

<!-- @if ($message = Session::get('success'))
    <div class="alert alert-success">
        <p>{{ $message }}</p>
    </div>
    @endif -->

<table class="table table-bordered table-hover">
    <tr>
        <th>No</th>
        <th>Name</th>
        <th>state</th>
        <th width="280px">Action</th>
    </tr>
    @foreach ($customers as $customer)
    <tr>
        <td>{{ $customer->id}}</td>
        <td>{{ $customer->name }}</td>
        <td>{{ $customer->state }}</td>
        <td>
            <form action="{{ route('customer.destroy',$customer->id) }}" method="POST">

                <a class="btn btn-info" href="{{ route('customer.show',$customer->id) }}">Show</a>

                <a class="btn btn-primary" href="{{ route('customer.edit',$customer->id) }}">Edit</a>

                @csrf
                @method('DELETE')

                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
{{ $customers->links('pagination::bootstrap-5') }}
@endsection