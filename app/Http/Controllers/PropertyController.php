<?php

namespace App\Http\Controllers;

use App\Http\Requests\Property\StorePropertyRequest;
use App\Http\Requests\Property\UpdatePropertyRequest;
use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PropertyController extends Controller
{
    /**
     * Display all real estate listings published by all registered users.
     */
    public function index(): View
    {
        $properties = Property::with('user')
            ->latest('listing_date')
            ->latest('id')
            ->paginate(9);

        return view('properties.index', compact('properties'));
    }

    /**
     * Display only the real estate listings published by the logged-in user.
     */
    public function myListings(Request $request): View
    {
        $properties = $request->user()
            ->properties()
            ->latest('listing_date')
            ->latest('id')
            ->paginate(9);

        return view('properties.my-listings', compact('properties'));
    }

    /**
     * Show the form to create a new real estate listing.
     */
    public function create(): View
    {
        return view('properties.create');
    }

    /**
     * Store a newly created real estate listing in the database.
     */
    public function store(StorePropertyRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['property_image'] = $this->storeImage($request->file('property_image'));

        $request->user()->properties()->create($validated);

        return redirect()
            ->route('properties.my')
            ->with('success', 'Property listing published successfully.');
    }

    /**
     * Show the form to edit an existing property listing owned by the user.
     */
    public function edit(Property $property): View
    {
        Gate::authorize('update', $property);

        return view('properties.edit', compact('property'));
    }

    /**
     * Update an existing property listing owned by the user.
     */
    public function update(UpdatePropertyRequest $request, Property $property): RedirectResponse
    {
        Gate::authorize('update', $property);

        $validated = $request->validated();

        if ($request->hasFile('property_image')) {
            $validated['property_image'] = $this->storeImage(
                $request->file('property_image'),
                $property->property_image
            );
        } else {
            unset($validated['property_image']);
        }

        $property->update($validated);

        return redirect()
            ->route('properties.my')
            ->with('success', 'Property listing updated successfully.');
    }

    /**
     * Delete a property listing owned by the user.
     */
    public function destroy(Property $property): RedirectResponse
    {
        Gate::authorize('delete', $property);

        $this->deleteImageIfExists($property->property_image);
        $property->delete();

        return redirect()
            ->route('properties.my')
            ->with('success', 'Property listing deleted successfully.');
    }

    /**
     * Stream a property's uploaded image from public storage for authenticated users.
     */
    public function image(Property $property): StreamedResponse
    {
        if (! Storage::disk('public')->exists($property->property_image)) {
            abort(404);
        }

        return Storage::disk('public')->response($property->property_image);
    }

    /**
     * Store a property image and optionally remove the previous image file.
     */
    private function storeImage(UploadedFile $file, ?string $previousPath = null): string
    {
        $path = $file->store('properties', 'public');

        if ($previousPath) {
            $this->deleteImageIfExists($previousPath);
        }

        return $path;
    }

    /**
     * Delete an image from public storage if it exists.
     */
    private function deleteImageIfExists(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
