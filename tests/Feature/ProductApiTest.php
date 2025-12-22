<?php

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\Fluent\AssertableJson;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Create a test product for testing show, update, and delete
    $this->product = Product::factory()->create([
        'name' => 'Test Product',
        'description' => 'This is a test product',
        'price' => 99.99,
        'stock' => 10
    ]);

    // Create some additional products for testing pagination and listing
    Product::factory()->count(11)->create();
});

// Test listing products
it('can list products with pagination', function () {
    $response = $this->getJson('/api/products');

    $response->assertStatus(200)
        ->assertJson(fn (AssertableJson $json) =>
            $json->has('data')
                ->has('meta')
                ->has('links')
                ->where('meta.total', 12) // 1 from beforeEach + 5 from factory
                ->etc()
        );
});

// Test filtering products
it('can filter products by name', function () {
    $response = $this->getJson('/api/products?name=Test');

    $response->assertStatus(200)
        ->assertJson(fn (AssertableJson $json) =>
            $json->has('data', 1)
                ->where('data.0.name', 'Test Product')
                ->etc()
        );
});

// Test creating a product
it('can create a product', function () {
    $productData = [
        'name' => 'New Product',
        'description' => 'A brand new product',
        'price' => 199.99,
        'stock' => 20
    ];

    $response = $this->postJson('/api/products', $productData);

    $response->assertStatus(201)
        ->assertJson(fn (AssertableJson $json) =>
            $json->where('success', true)
                ->where('message', 'Product created successfully')
                ->where('data.name', $productData['name'])
                ->where('data.description', $productData['description'])
                ->where('data.price', $productData['price'])
                ->where('data.stock', $productData['stock'])
                ->etc()
        );

    $this->assertDatabaseHas('products', $productData);
});

// Test validation for creating a product
it('validates required fields when creating a product', function () {
    $response = $this->postJson('/api/products', []);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['name', 'price', 'stock']);
});

// Test showing a product
it('can show a product', function () {
    $response = $this->getJson("/api/products/{$this->product->id}");

    $response->assertStatus(200)
        ->assertJson(fn (AssertableJson $json) =>
            $json->where('success', true)
                ->where('data.id', $this->product->id)
                ->where('data.name', $this->product->name)
                ->where('data.description', $this->product->description)
                ->where('data.price', (string)$this->product->price)
                ->where('data.stock', $this->product->stock)
                ->etc()
        );
});

// Test showing a non-existent product
it('returns 404 when product not found', function () {
    $nonExistentId = 9999;
    $response = $this->getJson("/api/products/{$nonExistentId}");

    $response->assertStatus(404);
});

// Test updating a product
it('can update a product', function () {
    $updateData = [
        'name' => 'Updated Product Name',
        'description' => 'Updated description',
        'price' => 299.99,
        'stock' => 30
    ];

    $response = $this->putJson("/api/products/{$this->product->id}", $updateData);

    $response->assertStatus(200)
        ->assertJson(fn (AssertableJson $json) =>
            $json->where('success', true)
                ->where('message', 'Product updated successfully')
                ->where('data.name', $updateData['name'])
                ->where('data.description', $updateData['description'])
                ->where('data.price', $updateData['price'])
                ->where('data.stock', $updateData['stock'])
                ->etc()
        );

    $this->assertDatabaseHas('products', array_merge(['id' => $this->product->id], $updateData));
});

// Test updating a non-existent product
it('returns 404 when updating non-existent product', function () {
    $nonExistentId = 9999;
    $response = $this->putJson("/api/products/{$nonExistentId}", [
        'name' => 'Test',
        'description' => 'description',
        'price' => 100,
        'stock' => 10
    ]);

    $response->assertStatus(404);
});

// Test deleting a product
it('can delete a product', function () {
    $product = Product::factory()->create();

    $response = $this->deleteJson("/api/products/{$product->id}");

    $response->assertStatus(200)
        ->assertJson([
            'success' => true,
            'message' => 'Product deleted successfully'
        ]);
        
    $this->assertSoftDeleted('products', [
        'id' => $product->id,
    ]);

});

// Test deleting a non-existent product
it('returns 404 when deleting non-existent product', function () {
    $nonExistentId = 9999;
    $response = $this->deleteJson("/api/products/{$nonExistentId}");

    $response->assertStatus(404);
});
