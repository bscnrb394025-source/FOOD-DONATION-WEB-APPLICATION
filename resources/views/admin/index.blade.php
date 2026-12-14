@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center"><h2>Administrator Dashboard</h2><div><a href="{{ route('admin.users') }}" class="btn btn-outline-primary">Users</a> <a href="{{ route('admin.reports') }}" class="btn btn-primary">Reports</a></div></div>
<div class="row g-3 my-3">
@foreach($stats as $key=>$value)<div class="col-md-3"><div class="card p-3"><div class="text-muted">{{ ucfirst($key) }}</div><div class="metric">{{ $value }}</div></div></div>@endforeach
</div>
<div class="card p-3"><h5>Recent Donations</h5><table class="table"><tr><th>ID</th><th>Food</th><th>Donor</th><th>Status</th></tr>
@foreach($recentDonations as $d)<tr><td>#{{ $d->donation_id }}</td><td>{{ $d->food_type }}</td><td>{{ $d->donor->user->name }}</td><td>{{ ucfirst($d->status) }}</td></tr>@endforeach
</table></div>
@endsection
