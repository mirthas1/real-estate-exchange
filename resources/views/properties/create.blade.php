@extends('layouts.app')

@section('title', 'Create Listing - Real Estate Exchange')

@section('content')
    <div class="form-wrapper">
        <div class="page-header">
            <div>
                <h1 class="page-title">Create Property Listing</h1>
                <p class="page-subtitle">Publish a new real estate advertisement.</p>
            </div>
        </div>

        <div class="card-panel">
            <form method="POST" action="{{ route('properties.store') }}" enctype="multipart/form-data">
                @include('properties._form')

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Publish Listing</button>
                    <a href="{{ route('properties.my') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
