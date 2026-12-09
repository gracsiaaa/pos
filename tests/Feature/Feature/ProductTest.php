<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use App\Models\Product;
use App\Models\Category;
use App\Enums\RoleEnum;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $cashier;
    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();
        
        $adminRole = Role::create(['name' => RoleEnum::ADMIN->value, 'display_name' => 'Admin']);
        $cashierRole = Role::create(['name' => RoleEnum::CASHIER->value, 'display_name' => 'Cashier']);
        
        $this->admin = User::factory()->create(['role_id' => $adminRole->id, 'is_active' => true]);
        $this->cashier = User::factory()->create(['role_id' => $cashierRole->id, 'is_active' => true]);
        
        $this->category = Category::create(['name' => 'Snack', 'slug' => 'snack']);
    }

    public function test_admin_can_view_product_list()
    {
        $response = $this->actingAs($this->admin)->get('/admin/products');
        $response->assertStatus(200);
    }

    public function test_cashier_cannot_view_product_list()
    {
        $response = $this->actingAs($this->cashier)->get('/admin/products');
        $response->assertStatus(403);
    }

    public function test_admin_can_create_product()
    {
        $productData = [
            'category_id' => $this->category->id,
            'sku' => 'SNK-001',
            'name' => 'Chitato',
            'purchase_price' => 4000,
            'selling_price' => 5000,
            'stock' => 10,
            'min_stock' => 5,
        ];

        $response = $this->actingAs($this->admin)->post('/admin/products', $productData);
        
        $response->assertRedirect('/admin/products');
        $this->assertDatabaseHas('products', ['sku' => 'SNK-001']);
    }

    public function test_duplicate_sku_is_rejected()
    {
        Product::create([
            'category_id' => $this->category->id,
            'sku' => 'SNK-001',
            'name' => 'Chitato',
            'purchase_price' => 4000,
            'selling_price' => 5000,
        ]);

        $productData = [
            'category_id' => $this->category->id,
            'sku' => 'SNK-001', // duplicate
            'name' => 'Lays',
            'purchase_price' => 4000,
            'selling_price' => 5000,
            'stock' => 10,
            'min_stock' => 5,
        ];

        $response = $this->actingAs($this->admin)->post('/admin/products', $productData);
        $response->assertSessionHasErrors('sku');
    }

    public function test_admin_can_increase_and_decrease_product_stock()
    {
        $product = Product::create([
            'category_id' => $this->category->id,
            'sku' => 'SNK-002',
            'name' => 'Taro',
            'purchase_price' => 3000,
            'selling_price' => 4500,
            'stock' => 10,
            'min_stock' => 5,
        ]);

        // Tambah stok: 10 -> 25
        $response = $this->actingAs($this->admin)
            ->from('/admin/products')
            ->post("/admin/products/{$product->id}/stock", [
                'new_stock' => 25,
                'note' => 'Restock dari supplier',
            ]);

        $response->assertRedirect('/admin/products');
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 25,
        ]);
        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'type' => 'in',
            'quantity' => 15,
            'stock_before' => 10,
            'stock_after' => 25,
            'note' => 'Restock dari supplier',
        ]);

        // Kurangi stok: 25 -> 18
        $response = $this->actingAs($this->admin)
            ->from('/admin/products')
            ->post("/admin/products/{$product->id}/stock", [
                'new_stock' => 18,
                'note' => 'Barang rusak',
            ]);

        $response->assertRedirect('/admin/products');
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 18,
        ]);
        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'type' => 'adjustment',
            'quantity' => 7,
            'stock_before' => 25,
            'stock_after' => 18,
            'note' => 'Barang rusak',
        ]);
    }

    public function test_update_stock_rejects_negative_quantity()
    {
        $product = Product::create([
            'category_id' => $this->category->id,
            'sku' => 'SNK-003',
            'name' => 'Oreo',
            'purchase_price' => 5000,
            'selling_price' => 7000,
            'stock' => 10,
            'min_stock' => 5,
        ]);

        $response = $this->actingAs($this->admin)
            ->post("/admin/products/{$product->id}/stock", [
                'new_stock' => -5,
            ]);

        $response->assertSessionHasErrors('new_stock');
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 10,
        ]);
    }

    public function test_admin_can_view_stock_movements_and_cashier_cannot()
    {
        $this->actingAs($this->admin)
            ->get('/admin/stock-movements')
            ->assertStatus(200);

        $this->actingAs($this->cashier)
            ->get('/admin/stock-movements')
            ->assertStatus(403);
    }
}
