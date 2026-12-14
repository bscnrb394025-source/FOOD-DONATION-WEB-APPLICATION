@extends('layouts.app')
@section('content')
<h2>User Verification</h2>
<div class="card p-3"><div class="table-responsive"><table class="table align-middle">
<tr><th>Name</th><th>Email</th><th>Role</th><th>Location</th><th>Verified</th><th>Action</th></tr>
@foreach($users as $u)<tr><td>{{ $u->name }}</td><td>{{ $u->email }}</td><td>{{ strtoupper($u->role) }}</td><td>{{ $u->location }}</td><td>{{ $u->is_verified ? 'Yes':'No' }}</td><td>@if(!$u->is_verified)<form method="POST" action="{{ route('admin.users.verify',$u) }}">@csrf<button class="btn btn-sm btn-success">Verify</button></form>@endif</td></tr>@endforeach
</table></div></div>
{{ $users->links() }}
@endsection
