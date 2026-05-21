@extends('layouts.main')
@section('content')

@if ($errors->any())
<div class="alert alert-danger">

    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
<div class="container">

    <h3>Create Invoice</h3>

    <form action="{{ route('invoices.update',$invoice->id) }}" method="POST">

        @csrf
        @method('PUT')
        <!-- Invoice Details -->

        <div class="row mb-3">

            <div class="col-md-3">
                <label>Invoice Date</label>

                <input type="date"
                    name="invoice_date"
                    class="form-control"
                    value="{{ $invoice->invoice_date }}">
            </div>

            <div class="col-md-4">
                <label>Customer</label>

                <select name="customer_id" class="form-control">

                    <option value="">Select Customer</option>

                    @foreach($customers as $customer)

                    <option value="{{ $customer->id }}" {{ old('customer_id', $invoice->customer_id ?? '') == $customer->id ? 'selected' : '' }}>
                        {{ $customer->name }}
                    </option>

                    @endforeach

                </select>
            </div>

        </div>

        <hr>

        <!-- Item Table -->

        <table class="table table-bordered" id="itemTable">

            <thead>

                <tr>
                    <th>Item</th>
                    <th>Qty</th>
                    <th>Rate</th>
                    <th>Discount</th>
                    <th>GST%</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>

            </thead>

            <tbody>
                @foreach($invoice_items as $key => $row)

                <tr>

                    <td>

                        <select name="items[{{ $key }}][item_id]"
                            class="form-control item-select">

                            @foreach($items as $item)

                            <option value="{{ $item->id }}"
                                {{ $row->item_id == $item->id ? 'selected' : '' }}

                                data-rate="{{ $item->rate }}"
                                data-gst="{{ $item->gst }}">

                                {{ $item->name }}

                            </option>

                            @endforeach

                        </select>

                    </td>

                    <td>
                        <input type="number"
                            name="items[{{ $key }}][qty]"
                            class="form-control qty"
                            value="{{ $row->qty }}">
                    </td>

                    <td>
                        <input type="text"
                            name="items[{{ $key }}][rate]"
                            class="form-control rate"
                            value="{{ $row->rate }}">
                    </td>

                    <td>
                        <input type="text"
                            name="items[{{ $key }}][discount]"
                            class="form-control discount"
                            value="{{ $row->discount }}">
                    </td>

                    <td>
                        <input type="text"
                            name="items[{{ $key }}][gst]"
                            class="form-control gst"
                            value="{{ $row->gst }}">
                    </td>

                    <td>
                        <input type="text"
                            name="items[{{ $key }}][total]"
                            class="form-control total"
                            value="{{ $row->total }}"
                            readonly>
                    </td>

                    <td>

                        <button type="button"
                            class="btn btn-danger btn-sm removeRow">

                            X

                        </button>
                        <button type="button"
                            class="btn btn-success btn-sm addRow">

                            +

                        </button>


                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

        <!-- Footer -->

        <div class="row">

            <div class="col-md-3 offset-md-9">

                <label>Sub Total</label>

                <input type="text"
                    id="subTotal"
                    class="form-control" value="{{$invoice->sub_total}}"
                    readonly>

                <br>

                <label>Extra Charge</label>

                <input type="number"
                    step="0.01"
                    name="extra_charge"
                    id="extraCharge"
                    class="form-control"
                    value="{{$invoice->extra_charge}}">

                <br>

                <label>Grand Total</label>

                <input type="text"
                    id="grandTotal"
                    class="form-control" value="{{$invoice->total}}"
                    readonly>

            </div>

        </div>

        <br>

        <button type="submit" class="btn btn-primary">
            Save Invoice
        </button>

    </form>

</div>


<script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>

<script>
    let rowIndex = 1;


    // Add New Row

    $(document).on('click', '.addRow', function() {

        let html = `

        <tr>

            <td>

                <select name="items[${rowIndex}][item_id]"
                        class="form-control item-select">

                    <option value="">Select Item</option>

                    @foreach($items as $item)

                        <option value="{{ $item->id }}"
                                data-rate="{{ $item->rate }}"
                                data-gst="{{ $item->gst }}">

                            {{ $item->name }}

                        </option>

                    @endforeach

                </select>

            </td>

            <td>

                <input type="number"
                    name="items[${rowIndex}][qty]"
                    class="form-control qty"
                    value="1">

            </td>

            <td>

                <input type="number"
                    step="0.01"
                    name="items[${rowIndex}][rate]"
                    class="form-control rate">

            </td>

            <td>

                <input type="number"
                    step="0.01"
                    name="items[${rowIndex}][discount]"
                    class="form-control discount"
                    value="0">

            </td>

            <td>

                <input type="number"
                    step="0.01"
                    name="items[${rowIndex}][gst]"
                    class="form-control gst">

            </td>

            <td>

                <input type="number"
                    step="0.01"
                    name="items[${rowIndex}][total]"
                    class="form-control total"
                    readonly>

            </td>

            <td class="text-center">

                <button type="button"
                        class="btn btn-danger removeRow">

                    X

                </button>

            </td>

        </tr>

        `;

        $('#itemTable tbody').append(html);

        rowIndex++;

    });



    // Remove Row

    $(document).on('click', '.removeRow', function() {

        $(this).closest('tr').remove();

        calculateGrandTotal();

    });



    // Auto Fill Rate + GST

    $(document).on('change', '.item-select', function() {

        let row = $(this).closest('tr');

        let rate = $(this).find(':selected').data('rate');

        let gst = $(this).find(':selected').data('gst');

        row.find('.rate').val(rate);

        row.find('.gst').val(gst);

        calculateRow(row);

    });




    // Qty / Rate / Discount Change

    $(document).on('keyup change',
        '.qty, .rate, .discount, .gst',
        function() {

            let row = $(this).closest('tr');

            calculateRow(row);
        });




    // Calculate Row Total

    function calculateRow(row) {
        let qty =
            parseFloat(row.find('.qty').val()) || 0;

        let rate =
            parseFloat(row.find('.rate').val()) || 0;

        let discount =
            parseFloat(row.find('.discount').val()) || 0;

        let gst =
            parseFloat(row.find('.gst').val()) || 0;


        let amount = qty * rate;

        amount = amount - discount;

        let gstAmount = (amount * gst) / 100;

        let total = amount + gstAmount;

        row.find('.total').val(total.toFixed(2));

        calculateGrandTotal();
    }




    // Grand Total

    function calculateGrandTotal() {
        let subTotal = 0;

        $('.total').each(function() {

            subTotal +=
                parseFloat($(this).val()) || 0;
        });

        $('#subTotal').val(subTotal.toFixed(2));

        let extraCharge =
            parseFloat($('#extraCharge').val()) || 0;

        let grandTotal =
            subTotal + extraCharge;

        $('#grandTotal')
            .val(grandTotal.toFixed(2));
    }



    // Extra Charge Change

    $(document).on('keyup change',
        '#extraCharge',
        function() {

            calculateGrandTotal();

        });
</script>


@endsection