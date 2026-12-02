@csrf

<div class="form-group">
    <label for="title" class="form-label">Property Title</label>
    <input
        id="title"
        type="text"
        name="title"
        value="{{ old('title', $property->title ?? '') }}"
        class="form-control"
        required
    >
    @error('title')
        <div class="form-error">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="location" class="form-label">Location / Address</label>
    <input
        id="location"
        type="text"
        name="location"
        value="{{ old('location', $property->location ?? '') }}"
        class="form-control"
        required
    >
    @error('location')
        <div class="form-error">{{ $message }}</div>
    @enderror
</div>

<div class="form-row">
    <div class="form-group">
        <label for="price" class="form-label">Price ($)</label>
        <input
            id="price"
            type="number"
            name="price"
            step="0.01"
            min="0"
            value="{{ old('price', $property->price ?? '') }}"
            class="form-control"
            required
        >
        @error('price')
            <div class="form-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="contact_number" class="form-label">Contact Number</label>
        <input
            id="contact_number"
            type="text"
            name="contact_number"
            value="{{ old('contact_number', $property->contact_number ?? '') }}"
            class="form-control"
            required
        >
        @error('contact_number')
            <div class="form-error">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="form-row">
    <div class="form-group">
        <label for="listing_date" class="form-label">Listing Date</label>
        <input
            id="listing_date"
            type="date"
            name="listing_date"
            value="{{ old('listing_date', isset($property) ? $property->listing_date->format('Y-m-d') : date('Y-m-d')) }}"
            class="form-control"
            required
        >
        @error('listing_date')
            <div class="form-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="property_image" class="form-label">
            Property Image {{ isset($property) ? '(Optional when updating)' : '' }}
        </label>
        <input
            id="property_image"
            type="file"
            name="property_image"
            accept="image/jpeg,image/png,image/jpg,image/webp"
            class="form-control"
            {{ isset($property) ? '' : 'required' }}
        >
        <div class="form-hint">Allowed: JPG, JPEG, PNG, WEBP (max 2MB).</div>
        @error('property_image')
            <div class="form-error">{{ $message }}</div>
        @enderror

        @isset($property)
            <img
                src="{{ route('properties.image', $property) }}"
                alt="{{ $property->title }}"
                class="image-preview"
            >
        @endisset
    </div>
</div>

<div class="form-group">
    <label for="description" class="form-label">Property Description</label>
    <textarea
        id="description"
        name="description"
        rows="4"
        class="form-control"
        required
    >{{ old('description', $property->description ?? '') }}</textarea>
    @error('description')
        <div class="form-error">{{ $message }}</div>
    @enderror
</div>
