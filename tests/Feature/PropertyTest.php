<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PropertyTest extends TestCase
{
    use RefreshDatabase;

    private function fakePng(string $name = 'house.png'): UploadedFile
    {
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');

        return UploadedFile::fake()->createWithContent($name, $png);
    }

    public function test_guests_cannot_access_property_pages_or_actions(): void
    {
        $property = Property::factory()->create();

        $this->get(route('properties.index'))->assertRedirect(route('login'));
        $this->get(route('properties.my'))->assertRedirect(route('login'));
        $this->get(route('properties.create'))->assertRedirect(route('login'));
        $this->post(route('properties.store'), [])->assertRedirect(route('login'));
        $this->get(route('properties.edit', $property))->assertRedirect(route('login'));
        $this->put(route('properties.update', $property), [])->assertRedirect(route('login'));
        $this->delete(route('properties.destroy', $property))->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_create_listing_and_is_assigned_as_owner(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $response = $this->actingAs($user)->post(route('properties.store'), [
            'user_id' => $otherUser->id, // Attempt mass-assignment spoofing
            'title' => 'Modern Family Villa',
            'property_image' => $this->fakePng('villa.png'),
            'description' => 'Spacious 4-bedroom villa with garden.',
            'location' => '123 Maple Street, Springfield',
            'price' => '450000.00',
            'contact_number' => '+1 555 234 5678',
            'listing_date' => '2026-12-02',
        ]);

        $response->assertRedirect(route('properties.my'));

        $property = Property::first();
        $this->assertNotNull($property);
        $this->assertSame($user->id, $property->user_id);
        $this->assertSame('Modern Family Villa', $property->title);
        Storage::disk('public')->assertExists($property->property_image);
    }

    public function test_create_listing_validates_required_fields_and_image_type(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('properties.store'), [
            'title' => '',
            'property_image' => UploadedFile::fake()->create('script.php', 10, 'text/plain'),
            'description' => '',
            'location' => '',
            'price' => '-50',
            'contact_number' => 'abc',
            'listing_date' => 'not-a-date',
        ]);

        $response->assertSessionHasErrors([
            'title',
            'property_image',
            'description',
            'location',
            'price',
            'contact_number',
            'listing_date',
        ]);
    }

    public function test_all_listings_shows_listings_from_all_users_with_publisher_name(): void
    {
        $alice = User::factory()->create(['name' => 'Alice Owner']);
        $bob = User::factory()->create(['name' => 'Bob Seller']);

        Property::factory()->for($alice)->create(['title' => 'Alice Penthouse']);
        Property::factory()->for($bob)->create(['title' => 'Bob Cottage']);

        $response = $this->actingAs($alice)->get(route('properties.index'));

        $response->assertStatus(200);
        $response->assertSee('Alice Penthouse');
        $response->assertSee('Alice Owner');
        $response->assertSee('Bob Cottage');
        $response->assertSee('Bob Seller');
    }

    public function test_my_listings_shows_only_logged_in_users_listings(): void
    {
        $alice = User::factory()->create();
        $bob = User::factory()->create();

        Property::factory()->for($alice)->create(['title' => 'Alice Loft']);
        Property::factory()->for($bob)->create(['title' => 'Bob Mansion']);

        $response = $this->actingAs($alice)->get(route('properties.my'));

        $response->assertStatus(200);
        $response->assertSee('Alice Loft');
        $response->assertDontSee('Bob Mansion');
    }

    public function test_owner_can_update_own_listing_and_replace_image(): void
    {
        Storage::fake('public');
        $owner = User::factory()->create();
        $oldPath = $this->fakePng('old.png')->store('properties', 'public');

        $property = Property::factory()->for($owner)->create([
            'title' => 'Old Title',
            'property_image' => $oldPath,
        ]);

        $this->actingAs($owner)
            ->get(route('properties.edit', $property))
            ->assertStatus(200)
            ->assertSee('Old Title');

        $response = $this->actingAs($owner)->put(route('properties.update', $property), [
            'title' => 'Updated Luxury Condo',
            'property_image' => $this->fakePng('new.png'),
            'description' => 'Renovated interior.',
            'location' => '789 Oak Avenue',
            'price' => '320000',
            'contact_number' => '+1 555 987 6543',
            'listing_date' => '2026-12-02',
        ]);

        $response->assertRedirect(route('properties.my'));

        $property->refresh();
        $this->assertSame('Updated Luxury Condo', $property->title);
        $this->assertNotSame($oldPath, $property->property_image);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($property->property_image);
    }

    public function test_user_cannot_update_or_delete_another_users_listing(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $property = Property::factory()->for($owner)->create(['title' => 'Protected Villa']);

        $this->actingAs($intruder)
            ->get(route('properties.edit', $property))
            ->assertForbidden();

        $this->actingAs($intruder)
            ->put(route('properties.update', $property), [
                'title' => 'Hacked Title',
                'description' => 'Hacked',
                'location' => 'Nowhere',
                'price' => '1',
                'contact_number' => '1234567',
                'listing_date' => '2026-12-02',
            ])
            ->assertForbidden();

        $this->actingAs($intruder)
            ->delete(route('properties.destroy', $property))
            ->assertForbidden();

        $this->assertDatabaseHas('properties', [
            'id' => $property->id,
            'title' => 'Protected Villa',
        ]);
    }

    public function test_owner_can_delete_own_listing_and_its_image(): void
    {
        Storage::fake('public');
        $owner = User::factory()->create();
        $imagePath = $this->fakePng('delete-me.png')->store('properties', 'public');

        $property = Property::factory()->for($owner)->create([
            'property_image' => $imagePath,
        ]);

        $response = $this->actingAs($owner)->delete(route('properties.destroy', $property));

        $response->assertRedirect(route('properties.my'));
        $this->assertDatabaseMissing('properties', ['id' => $property->id]);
        Storage::disk('public')->assertMissing($imagePath);
    }

    public function test_blade_escapes_html_to_prevent_xss(): void
    {
        $user = User::factory()->create(['name' => '<script>alert(1)</script>']);
        Property::factory()->for($user)->create([
            'title' => '<script>alert("xss")</script>',
        ]);

        $response = $this->actingAs($user)->get(route('properties.index'));

        $response->assertStatus(200);
        $response->assertDontSee('<script>alert("xss")</script>', false);
        $response->assertSee('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;', false);
    }
}
