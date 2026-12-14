@extends('layouts.app')
@section('content')
<div class="row justify-content-center"><div class="col-lg-7"><div class="card p-4">
<h2>Edit Donation #{{ $donation->donation_id }}</h2>
<form method="POST" action="{{ route('donations.update',$donation) }}">@csrf @method('PUT')
<div class="mb-3"><label>Food Type</label><input name="food_type" value="{{ $donation->food_type }}" class="form-control" required></div>
<div class="row"><div class="col-md-6 mb-3"><label>Quantity</label><input name="quantity" type="number" min="1" value="{{ $donation->quantity }}" class="form-control" required></div>
<div class="col-md-6 mb-3"><label>Unit</label><input name="unit" value="{{ $donation->unit }}" class="form-control" required></div></div>
<div class="mb-3"><label>Description</label><textarea name="description" class="form-control">{{ $donation->description }}</textarea></div>
<div class="row"><div class="col-md-6 mb-3"><label>Expiry Date</label><input name="expiry_date" type="date" value="{{ $donation->expiry_date->format('Y-m-d') }}" class="form-control" required></div>
<div class="col-md-6 mb-3"><label>Location</label><input name="location" value="{{ $donation->location }}" class="form-control" required></div></div>
<button class="btn btn-primary">Save Changes</button>
</form>
<form method="POST" action="{{ route('donations.destroy',$donation) }}" class="mt-2">@csrf @method('DELETE')<button class="btn btn-outline-danger">Withdraw Donation</button></form>
</div></div></div>
@endsection
