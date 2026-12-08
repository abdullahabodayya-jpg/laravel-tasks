@extends('layouts.app')
@section('content')
<h2>User details</h2><div class="card p-3"><p><strong>Name:</strong> {{ $user->name }}</p><p><strong>Email:</strong> {{ $user->email }}</p><h3>Orders</h3><ul>@foreach($user->orders as $order)<li><a href="{{ route('orders.show',$order) }}">Order #{{ $order->id }}</a></li>@endforeach</ul><a href="{{ route('users.index') }}">Back</a></div>
@endsection
