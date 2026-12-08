@extends('layouts.app')
@section('content')
<h2>{{ $item->exists?'Edit':'Add' }} order item</h2>
<form method="POST" action="{{ $item->exists?route('orders.items.update',[$order,$item]):route('orders.items.store',$order) }}">@csrf @if($item->exists) @method('PUT') @endif
<label>Product</label><select class="form-select mb-3" name="product_id" required><option value="">Select product</option>@foreach($products as $product)<option value="{{ $product->id }}" @selected(old('product_id',$item->product_id)==$product->id)>{{ $product->name }} — {{ $product->price }}</option>@endforeach</select>
<label>Quantity</label><input class="form-control mb-3" type="number" name="quantity" min="1" max="999" value="{{ old('quantity',$item->quantity??1) }}" required>
<button class="btn btn-primary">Save item</button> <a href="{{ route('orders.show',$order) }}">Cancel</a></form>
@endsection
