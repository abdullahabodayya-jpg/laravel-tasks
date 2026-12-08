@extends('layouts.app')
@section('content')
<h2>Product details</h2><div class="card p-3"><p><strong>Name:</strong> {{ $product->name }}</p><p><strong>Category:</strong> {{ $product->category->title }}</p><p><strong>Seller:</strong> {{ $product->seller->store_name }}</p><p><strong>Price:</strong> {{ $product->price }}</p><p><strong>Description:</strong> {{ $product->description }}</p>@if($product->image)<img width="150" src="{{ asset('storage/'.$product->image) }}" alt="Current image">@endif<h3>Orders</h3><ul>@foreach($product->orders as $order)<li><a href="{{ route('orders.show',$order) }}">Order #{{ $order->id }}</a> × {{ $order->pivot->quantity }}</li>@endforeach</ul><a href="{{ route('products.index') }}">Back</a></div>
@endsection
