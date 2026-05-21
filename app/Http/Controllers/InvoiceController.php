<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Item;
use Illuminate\Http\Request;
use App\Models\InvoiceItem;
use Illuminate\Support\Facades\Auth;

class InvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $invoice = Invoice::paginate(2);
        return view('invoice.index', compact('invoice'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $customers = Customer::get();
        $items = Item::get();
        return view('invoice.create', compact('customers', 'items'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate([
            'invoice_date' => 'required|date|after_or_equal:today',
            'customer_id' => 'required',
        ]);

        // invocie_number
        $loginState = auth()->user()->state;

        $customer = Customer::find($request->customer_id);

        $gstType = $customer != "" ?? ($loginState === $customer->state) ? 'cgst_sgst' : 'igst';

        $subtotal = 0;
        $totalGST = 0;
        foreach ($request->items as $item) {
            $total =
                ($item['qty'] * $item['rate'])
                - $item['discount'];
            $gstAmt =  ($total * $item['gst']) / 100;
            $subtotal += $total;
            $totalGST += $gstAmt;
        }

        $grand = $subtotal + $request->extra_charge + $totalGST;

        $invoice = Invoice::create([
            'invocie_number'        => 'INV-' . str_pad(Invoice::max('id') + 1, 4, '0', STR_PAD_LEFT),
            'invoice_date'          => $request->invoice_date,
            'customer_id'           => $request->customer_id,
            'subtotal'              => $subtotal,
            'extra_charge'          => $request->extra_charge,
            'cgst'                  => $gstType === 'cgst_sgst' ? $totalGST / 2 : 0,
            'sgst'                  => $gstType === 'cgst_sgst' ? $totalGST / 2 : 0,
            'igst'                  => $gstType === 'igst' ? $totalGST : 0,
            'total'           => $grand,
        ]);

        foreach ($request->items as $item) {
            $total = $item['qty'] * $item['rate'] * (1 - $item['discount'] / 100);
            $invoice->items()->create([...$item, 'gst' => $item['gst'] ? $item['gst'] : 0.00, 'total' => $total + $total * $item['gst'] / 100]);
        }

        return redirect()->route('invoices.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Invoice $invoice)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Invoice $invoice)
    {
        $customers = Customer::get();
        $items = Item::get();
        $invoice_items = InvoiceItem::where('invoice_id', $invoice->id)->get();
        return view('invoice.edit', compact('customers', 'items', 'invoice', 'invoice_items'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Invoice $invoice)
    {

        $customer =
            Customer::findOrFail($request->customer_id);

        $invoice->update([
            'invoice_date' => $request->invoice_date,
            'customer_id' => $request->customer_id,
            'extra_charge' => $request->extra_charge,
        ]);

        InvoiceItem::where('invoice_id', $invoice->id)
            ->delete();
        $subTotal = 0;
        $cgst = 0;
        $sgst = 0;
        $igst = 0;

        foreach ($request->items as $row) {

            $qty = $row['qty'];

            $rate = $row['rate'];

            $discount = $row['discount'];

            $gst = $row['gst'];

            $total =
                ($qty * $rate) - $discount;

            $gstAmount =
                ($total * $gst) / 100;

            if (auth()->user()->state == $customer->state) {

                $cgst += $gstAmount / 2;

                $sgst += $gstAmount / 2;
            } else {

                $igst += $gstAmount;
            }

            InvoiceItem::create([

                'invoice_id' => $invoice->id,

                'item_id' => $row['item_id'],

                'qty' => $qty,

                'rate' => $rate,

                'discount' => $discount,

                'gst' => $gst,

                'total' => $total,
            ]);

            $subTotal += $total;
        }

        $grandTotal =
            $subTotal
            + $request->extra_charge
            + $cgst
            + $sgst
            + $igst;

        $invoice->update([

            'sub_total' => $subTotal,

            'cgst' => $cgst,

            'sgst' => $sgst,

            'igst' => $igst,

            'grand_total' => $grandTotal,
        ]);


        return redirect()
            ->route('invoices.index')
            ->with('success', 'Invoice Updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Invoice $invoice)
    {
        $invoice->delete();
        $invoice->items()->delete();
        return redirect()
            ->route('invoices.index')
            ->with('success', 'Invoice deleted');
    }
}
