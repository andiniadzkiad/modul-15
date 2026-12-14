{{-- @extends('layouts.app')

@section('content')
    @include('default')
@endsection --}}

@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h4>{{ $pageTitle }}</h4>
        <hr>
        <div class="d-flex align-items-center py-3 px-4 bg-light rounded-3 border">
            <div class="bi-person-circle me-4 fs-1"></div>
            <div>
                <h4 class="mb-1">{{ $user->name }}</h4>
                <p class="mb-0 text-secondary">{{ $user->email }}</p>
            </div>
        </div>
    </div>
@endsection
