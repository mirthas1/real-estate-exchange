<article class="property-card">
    <img
        src="{{ route('properties.image', $property) }}"
        alt="{{ $property->title }}"
        class="property-image"
    >

    <div class="property-body">
        <div class="property-header">
            <h2 class="property-title">{{ $property->title }}</h2>
            @if ($property->user_id === auth()->id())
                <span class="badge-own">Yours</span>
            @endif
        </div>

        <div class="property-price">
            ${{ number_format((float) $property->price, 2) }}
        </div>

        <p class="property-description">{{ $property->description }}</p>

        <div class="property-meta">
            <div><strong>Location:</strong> {{ $property->location }}</div>
            <div><strong>Contact:</strong> {{ $property->contact_number }}</div>
            <div><strong>Listed On:</strong> {{ $property->listing_date->format('M d, Y') }}</div>
            <div><strong>Published By:</strong> {{ $property->user->name }}</div>
        </div>

        @canany(['update', 'delete'], $property)
            <div class="property-actions">
                @can('update', $property)
                    <a href="{{ route('properties.edit', $property) }}" class="btn btn-secondary btn-sm">
                        Edit
                    </a>
                @endcan

                @can('delete', $property)
                    <form
                        method="POST"
                        action="{{ route('properties.destroy', $property) }}"
                        onsubmit="return confirm('Are you sure you want to delete this property listing?');"
                        style="margin: 0;"
                    >
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                    </form>
                @endcan
            </div>
        @endcanany
    </div>
</article>
