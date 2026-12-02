@extends('layouts.app')

@section('title', 'My Listings - Real Estate Exchange')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">My Listings</h1>
            <p class="page-subtitle">Manage the real estate advertisements you have published.</p>
        </div>
        <a href="{{ route('properties.create') }}" class="btn btn-primary">Add New Listing</a>
    </div>

    @if ($properties->isEmpty())
        <div class="empty-state">
            <p style="margin: 0 0 12px;">You have not published any property listings yet.</p>
            <a href="{{ route('properties.create') }}" class="btn btn-primary">Create Your First Listing</a>
        </div>
    @else
        <div class="property-grid">
            @foreach ($properties as $property)
                @include('properties._card', ['property' => $property])
            @endforeach
        </div>

        {{ $properties->links() }}
    @endif
@endsection
