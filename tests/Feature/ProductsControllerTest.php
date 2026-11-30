<?php

use App\Models\Products;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('products can be created, listed, updated, shown, and soft deleted', function () {
    $attributes = [
        'name' => 'Notebook',
        'sku' => 'NB-001',
        'category' => 'Computers',
        'unit' => 'Pcs',
        'itemBarcode' => '123456789',
        'description' => 'Test product',
        'quantity' => 10,
        'price' => 1200.50,
        'quantityAlert' => 2,
        'manufacturer' => 'Acme',
        'expiryOn' => null,
    ];

    $this->post(route('products.store'), $attributes)
        ->assertRedirect(route('products.index'))
        ->assertSessionHasNoErrors();

    $product = Products::where('sku', 'NB-001')->firstOrFail();

    $this->get(route('products.index'))
        ->assertOk()
        ->assertSee('Notebook');

    $this->get(route('products.show', $product))
        ->assertOk()
        ->assertSee('123456789');

    $this->put(route('products.update', $product), array_merge($attributes, [
        'name' => 'Updated Notebook',
        'sku' => 'NB-002',
    ]))->assertRedirect(route('products.index'));

    $this->assertDatabaseHas('products', [
        'id' => $product->id,
        'name' => 'Updated Notebook',
        'sku' => 'NB-002',
    ]);

    $this->delete(route('products.destroy', $product))
        ->assertRedirect(route('products.index'));

    $this->assertSoftDeleted('products', ['id' => $product->id]);
});

test('product creation validates required and unique fields', function () {
    $this->from(route('products.create'))
        ->post(route('products.store'), [])
        ->assertRedirect(route('products.create'))
        ->assertSessionHasErrors(['name', 'sku', 'category', 'unit', 'quantity', 'price']);

    $attributes = [
        'name' => 'Notebook',
        'sku' => 'NB-001',
        'category' => 'Computers',
        'unit' => 'Pcs',
        'quantity' => 10,
        'price' => 1200.50,
    ];

    Products::create($attributes);

    $this->from(route('products.create'))
        ->post(route('products.store'), $attributes)
        ->assertRedirect(route('products.create'))
        ->assertSessionHasErrors(['sku']);
});
