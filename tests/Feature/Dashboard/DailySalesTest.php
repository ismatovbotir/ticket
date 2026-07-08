<?php

namespace Tests\Feature\Dashboard;

use App\Livewire\Dashboard\DailySales;
use App\Models\Location;
use App\Models\Pos;
use App\Models\Receipt;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class DailySalesTest extends TestCase
{
    use RefreshDatabase;

    protected function receiptToday(Location $shop, float $amount): Receipt
    {
        $pos = Pos::factory()->create(['location_id' => $shop->id]);

        return Receipt::factory()->create([
            'location_id' => $shop->id,
            'pos_id' => $pos->id,
            'total_amount' => $amount,
            'sold_at' => now(),
            'received_at' => now(),
        ]);
    }

    public function test_admin_sees_aggregate_sales_across_all_shops(): void
    {
        $shopA = Location::factory()->create();
        $shopB = Location::factory()->create();
        $this->receiptToday($shopA, 50);
        $this->receiptToday($shopB, 30);

        $admin = User::factory()->admin()->create();

        Livewire::actingAs($admin)
            ->test(DailySales::class)
            ->assertViewHas('totalSales', '80.00')
            ->assertViewHas('receiptCount', 2)
            ->assertViewHas('shopBreakdown', fn ($breakdown) => $breakdown->count() === 2);
    }

    public function test_operator_only_sees_their_own_shop_sales(): void
    {
        $ownShop = Location::factory()->create();
        $otherShop = Location::factory()->create();
        $this->receiptToday($ownShop, 50);
        $this->receiptToday($otherShop, 30);

        $operator = User::factory()->operator($ownShop)->create();

        Livewire::actingAs($operator)
            ->test(DailySales::class)
            ->assertViewHas('totalSales', '50.00')
            ->assertViewHas('receiptCount', 1)
            ->assertViewHas('shopBreakdown', null);
    }
}
