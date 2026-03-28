@extends('layouts.app')

@section('title', 'Admin')

@section('content')
<h1>Admin panel</h1>

<div class="d-flex gap-2">
    <a class="btn btn-primary" href="/admin/users">Users management</a>
    <a class="btn btn-secondary" href="/admin/conferences">Conferences management</a>
</div>
@endsection
