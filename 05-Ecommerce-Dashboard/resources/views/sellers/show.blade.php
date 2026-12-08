@extends('layouts.app')
@section('content')
<h2>Seller details</h2><div class="card p-3"><p><strong>Store:</strong> {{ $seller->store_name }}</p><p><strong>Owner:</strong> {{ $seller->user->name }}</p><h3>Products</h3><ul>@foreach($seller->products as $product)<li><a href="{{ route('products.show',$product) }}">{{ $product->name }}</a></li>@endforeach</ul><a href="{{ route('sellers.index') }}">Back</a></div>
@endsection
