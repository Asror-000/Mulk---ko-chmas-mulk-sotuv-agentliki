@extends('layout.admin-master')

@section('content')

<h3 class="mb-4">
    Search result: <span class="text-primary">"{{ $q }}"</span>
</h3>

<div class="row g-4">

    {{-- USERS --}}
    @if($users->count())
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                Users ({{ $users->count() }})
            </div>
            <div class="card-body">
                @foreach($users as $user)
                    <div class="border-bottom pb-2 mb-2">
                        <strong>{{ $user->name }}</strong><br>
                        <small class="text-muted">{{ $user->email }}</small>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    {{-- AGENTS --}}
    @if($agents->count())
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
                Agents ({{ $agents->count() }})
            </div>
            <div class="card-body">
                @foreach($agents as $agent)
                    <div class="border-bottom pb-2 mb-2">
                        {{ $agent->name }}
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    {{-- DISTRICTS --}}
    @if($districts->count())
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                Districts ({{ $districts->count() }})
            </div>
            <div class="card-body">
                @foreach($districts as $district)
                    <div class="border-bottom pb-2 mb-2">
                        {{ $district->name }}
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    {{-- PROPERTIES --}}
    @if($properties->count())
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-warning">
                Properties ({{ $properties->count() }})
            </div>
            <div class="card-body">
                @foreach($properties as $property)
                    <div class="border-bottom pb-2 mb-2">
                        <strong>{{ $property->title }}</strong>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

</div>

{{-- AGAR UMUMAN HECH NIMA TOPILMASA --}}
@if(
    !$users->count() &&
    !$agents->count() &&
    !$districts->count() &&
    !$properties->count()
)
    <div class="alert alert-warning mt-4">
        Hech qanday natija topilmadi ❌
    </div>
@endif

@endsection
