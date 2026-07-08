<?php

namespace Tests\Feature\Authorization;

use App\Models\Location;
use App\Models\Stock;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_operator_is_blocked_from_admin_routes(): void
    {
        $operator = User::factory()->operator()->create();

        $this->actingAs($operator)->get('/admin/products')->assertForbidden();
        $this->actingAs($operator)->get('/admin/users')->assertForbidden();
        $this->actingAs($operator)->get('/admin/reorder-rules')->assertForbidden();
        $this->actingAs($operator)->get('/admin/locations')->assertForbidden();
        $this->actingAs($operator)->get('/admin/pos')->assertForbidden();
        $this->actingAs($operator)->get('/admin/receipts')->assertForbidden();
    }

    public function test_admin_can_access_admin_routes(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/admin/products')->assertOk();
        $this->actingAs($admin)->get('/admin/users')->assertOk();
        $this->actingAs($admin)->get('/admin/reorder-rules')->assertOk();
        $this->actingAs($admin)->get('/admin/locations')->assertOk();
        $this->actingAs($admin)->get('/admin/pos')->assertOk();
        $this->actingAs($admin)->get('/admin/receipts')->assertOk();
    }

    public function test_operator_can_update_only_their_own_shop_stock(): void
    {
        $ownShop = Location::factory()->create();
        $otherShop = Location::factory()->create();
        $operator = User::factory()->operator($ownShop)->create();

        $ownStock = Stock::factory()->create(['location_id' => $ownShop->id]);
        $otherStock = Stock::factory()->create(['location_id' => $otherShop->id]);

        $this->assertTrue($operator->can('update', $ownStock));
        $this->assertFalse($operator->can('update', $otherStock));

        // Read visibility is not restricted — operators can view other shops' stock, just not mutate it.
        $this->assertTrue($operator->can('view', $ownStock));
        $this->assertTrue($operator->can('view', $otherStock));
    }

    public function test_admin_can_update_any_shop_stock(): void
    {
        $admin = User::factory()->admin()->create();
        $stock = Stock::factory()->create();

        $this->assertTrue($admin->can('update', $stock));
    }
}
