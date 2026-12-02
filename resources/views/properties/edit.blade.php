@extends('layouts.app')

@section('title', 'Edit Listing - Real Estate Exchange')

@section('content')
    <div class="form-wrapper">
        <div class="page-header">
            <div>
                <h1 class="page-title">Edit Property Listing</h1>
                <p class="page-subtitle">Update the details of your property advertisement.</p>
            </div>
        </div>

        <div class="card-panel">
            <form method="POST" action="{{ route('properties.update', $property) }}" enctype="multipart/form-data">
                @method('PUT')
                @include('properties._form', ['property' => $property])

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Update Listing</button>
                    <a href="{{ route('properties.my') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
