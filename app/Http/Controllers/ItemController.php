<?php

namespace App\Http\Controllers;

use App\Models\GstRate;
use App\Models\Item;
use Illuminate\Http\Request;
use App\Http\Requests\ItemRequest;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = Item::with('gstRate')->paginate(10);
        return view('items.index', compact('items'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $gstRates = GstRate::orderBy('rate')->get();
        return view('items.create', compact('gstRates'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ItemRequest $request)
    {
        Item::create($request->validated());
        return redirect()->route('items.index')
            ->with('success', 'items created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Item $item)
    {
        $gstRates = GstRate::orderBy('rate')->get();
        return view('items.view', compact('gstRates', 'item'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Item $item)
    {
        $gstRates = GstRate::orderBy('rate')->get();
        return view('items.edit', compact('gstRates', 'item'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ItemRequest $request, Item $item)
    {
        $item->update($request->validated());
        return redirect()->route('items.index')
            ->with('success', 'Item updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Item $item)
    {
        $item->delete();
        return redirect()->route('items.index')
            ->with('success', 'Item deleted successfully!');
    }
}
