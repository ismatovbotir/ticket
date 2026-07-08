<?php

namespace Database\Seeders;

use App\Models\Location;
use App\Models\Pos;
use App\Models\Product;
use App\Models\Stock;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Location::factory()->warehouse()->create(['code' => 'WH-MAIN']);

        User::factory()->admin()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
        ]);

        $products = Product::factory()->count(10)->create();

        $shops = Location::factory()->count(3)->create();

        foreach ($shops as $index => $shop) {
            User::factory()->operator($shop)->create([
                'name' => 'Operator '.($index + 1),
                'email' => 'operator'.($index + 1).'@example.com',
            ]);

            Pos::factory()->count(2)->create(['location_id' => $shop->id])->each(function (Pos $pos) {
                $token = $pos->issueApiToken();

                $this->command?->info("POS {$pos->code} token: {$token}");
            });

            foreach ($products as $product) {
                Stock::factory()->create([
                    'location_id' => $shop->id,
                    'product_id' => $product->id,
                ]);
            }
        }
    }
}
