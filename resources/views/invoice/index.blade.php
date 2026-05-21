@extends('layouts.main')
@section('content')
<h2>Invoice List</h2>
<div class="row">
    <div class="col-lg-12 margin-tb">

        <div class="pull-right">
            <a class="btn btn-success" href="{{ route('invoices.create') }}"> Create invoice</a>
        </div>
    </div>
</div>

@if ($message = Session::get('success'))
<div class="alert alert-success">
    <p>{{ $message }}</p>
</div>
@endif

<table class="table table-bordered table-hover">
    <tr>
        <th>No</th>
        <th>Customer Name</th>
        <th>Invoice Number</th>
        <th>Invoice Date</th>
        <th width="280px">Action</th>
    </tr>
    @foreach ($invoice as $invc)
    <tr>
        <td>{{ $invc->id}}</td>
        <td>{{ $invc->customer ? $invc->customer->name : "-"}}</td>
        <td>{{ $invc->invocie_number}}</td>
        <td>{{ $invc->invoice_date }}</td>
        <td>
            <form action="{{ route('invoices.destroy',$invc->id) }}" method="POST">

                <!-- <a class="btn btn-info" href="{{ route('invoices.show',$invc->id) }}">Show</a> -->

                <a class="btn btn-primary" href="{{ route('invoices.edit',$invc->id) }}">Edit</a>

                @csrf
                @method('DELETE')

                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
{{ $invoice->links('pagination::bootstrap-5') }}

@endsection