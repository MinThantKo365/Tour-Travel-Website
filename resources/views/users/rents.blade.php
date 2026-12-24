@extends('users.layout')
@section('content')
<div class="h3 homie p-0 m-0">
    @if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif
</div>

@endsection
