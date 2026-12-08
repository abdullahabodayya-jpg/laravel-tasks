@extends('layouts.app')
@section('content')
<h2>{{ $order->exists?'Edit':'Create' }} order</h2>
<form method="POST" action="{{ $order->exists?route('orders.update',$order):route('orders.store') }}">@csrf @if($order->exists) @method('PUT') @endif
<label>Customer</label><select class="form-select mb-3" name="user_id" required><option value="">Select user</option>@foreach($users as $user)<option value="{{ $user->id }}" @selected(old('user_id',$order->user_id)==$user->id)>{{ $user->name }}</option>@endforeach</select>
<label>Status</label><select class="form-select mb-3" name="status">@foreach(['pending','processing','completed','cancelled'] as $status)<option @selected(old('status',$order->status)===$status)>{{ $status }}</option>@endforeach</select>
<button class="btn btn-primary">Save order</button> <a href="{{ route('orders.index') }}">Cancel</a></form>
@endsection
