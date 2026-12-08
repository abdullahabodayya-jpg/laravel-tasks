@extends('layouts.app')
@section('content')
<h2>Category details</h2><div class="card p-3"><p><strong>Category:</strong> {{ $category->title }}</p>@if($category->image)<img width="150" src="{{ asset('storage/'.$category->image) }}" alt="Current image">@endif<h3>Products</h3><ul>@foreach($category->products as $product)<li><a href="{{ route('products.show',$product) }}">{{ $product->name }}</a></li>@endforeach</ul><a href="{{ route('categories.index') }}">Back</a></div>
@endsection
