<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Brand;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductInlineEditTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_inline_update_product_name_and_order(): void
    {
        $admin = Admin::factory()->create();
        $brand = Brand::factory()->create();
        $product = Product::factory()->create(['brand_id' => $brand->id, 'name' => 'Old', 'order' => 1]);

        $this->actingAs($admin, 'admin');

        $this->get(route('admin.products.index'))
            ->assertOk()
            ->assertSee('data-inline-edit', false);

        $this->patchJson(route('admin.products.inline-update', $product), [
            'name' => 'New Name',
            'order' => 5,
        ])->assertOk()->assertJson(['name' => 'New Name', 'order' => 5]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'New Name',
            'slug' => 'new-name',
            'order' => 5,
        ]);

        $this->patchJson(route('admin.products.inline-update', $product), ['order' => 'abc'])
            ->assertStatus(422);
    }
}
