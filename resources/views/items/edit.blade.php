@extends('layouts.main')
@section('content')
<h2 class="mb-4">Add Item</h2>

<form action="{{ route('items.update',$item->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label fw-bold">Name*</label>
        <input type="text"
            name="name"
            class="form-control @error('name') is-invalid @enderror"
            value="{{ old('name', $item->name ?? '') }}"
            placeholder="Enter item name">
        @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold">Rate(optional)</label>
        <input type="number"
            name="rate"
            step="0.01"
            class="form-control @error('rate') is-invalid @enderror"
            value="{{ old('rate', $item->rate ?? '') }}"
            placeholder="Enter rate">
        @error('rate')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold">GST Rate(optional)</label>
        <select name="gst_rate_id" class="form-select @error('gst_rate_id') is-invalid @enderror">
            <option value="">Select GST Rate </option>
            @foreach($gstRates as $gst)
            <option value="{{ $gst->id }}"
                {{ old('gst_rate_id', $item->gst_rate_id ?? '') == $gst->id ? 'selected' : '' }}>
                {{ $gst->label }}
            </option>
            @endforeach
        </select>
        @error('gst_rate_id')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <button type="submit" class="btn btn-primary">Save Item</button>
</form>
@endsection