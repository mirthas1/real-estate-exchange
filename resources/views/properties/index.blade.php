@extends('layouts.app')

@section('title', 'All Real Estate Listings')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">All Real Estate Listings</h1>
            <p class="page-subtitle">Browse properties published by registered users.</p>
        </div>
        <a href="{{ route('properties.create') }}" class="btn btn-primary">Add New Listing</a>
    </div>

    @if ($properties->isEmpty())
        <div class="empty-state">
            <p style="margin: 0 0 12px;">No property listings have been published yet.</p>
            <a href="{{ route('properties.create') }}" class="btn btn-primary">Publish the First Listing</a>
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
