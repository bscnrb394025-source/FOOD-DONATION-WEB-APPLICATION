@extends('layouts.app')
@section('content')
<div class="row justify-content-center"><div class="col-lg-7"><div class="card p-4">
<h2>Post Food Donation</h2>
<form method="POST" action="{{ route('donations.store') }}">@csrf
<div class="mb-3"><label>Food Type</label><input name="food_type" class="form-control" placeholder="e.g. Vegetables, Bread, Rice" required></div>
<div class="row"><div class="col-md-6 mb-3"><label>Quantity</label><input name="quantity" type="number" min="1" class="form-control" required></div>
<div class="col-md-6 mb-3"><label>Unit</label><input name="unit" class="form-control" value="kg" required></div></div>
<div class="mb-3"><label>Description</label><textarea name="description" class="form-control" rows="3"></textarea></div>
<div class="row"><div class="col-md-6 mb-3"><label>Expiry Date</label><input name="expiry_date" type="date" min="{{ now()->toDateString() }}" class="form-control" required></div>
<div class="col-md-6 mb-3"><label>Location</label><input name="location" class="form-control" value="{{ auth()->user()->location }}" required></div></div>
<button class="btn btn-success">Publish Donation</button>
<a href="{{ route('dashboard') }}" class="btn btn-light">Cancel</a>
</form></div></div></div>
@endsection
