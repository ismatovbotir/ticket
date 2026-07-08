<?php

use App\Http\Controllers\Auth\LogoutController;
use App\Livewire\Admin\Locations\Index as AdminLocationsIndex;
use App\Livewire\Admin\Pos\Index as AdminPosIndex;
use App\Livewire\Admin\Receipts\Index as AdminReceiptsIndex;
use App\Livewire\Admin\ReorderRules\Index as AdminReorderRulesIndex;
use App\Livewire\Admin\Users\Index as AdminUsersIndex;
use App\Livewire\Auth\Login;
use App\Livewire\Dashboard\DailySales;
use App\Livewire\Orders\Create as OrdersCreate;
use App\Livewire\Orders\Index as OrdersIndex;
use App\Livewire\Orders\Show as OrdersShow;
use App\Livewire\Products\Index as ProductsIndex;
use App\Livewire\Stock\Index as StockIndex;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route(auth()->check() ? 'dashboard' : 'login'));

Route::get('/login', Login::class)->middleware('guest')->name('login');
Route::post('/logout', LogoutController::class)->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DailySales::class)->name('dashboard');
    Route::view('/menu', 'menu')->name('menu');

    Route::get('/orders', OrdersIndex::class)->name('orders.index');
    Route::get('/orders/create', OrdersCreate::class)->name('orders.create');
    Route::get('/orders/{order}', OrdersShow::class)->name('orders.show');

    Route::get('/stock', StockIndex::class)->name('stock.index');

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/locations', AdminLocationsIndex::class)->name('locations.index');
        Route::get('/pos', AdminPosIndex::class)->name('pos.index');
        Route::get('/products', ProductsIndex::class)->name('products.index');
        Route::get('/receipts', AdminReceiptsIndex::class)->name('receipts.index');
        Route::get('/users', AdminUsersIndex::class)->name('users.index');
        Route::get('/reorder-rules', AdminReorderRulesIndex::class)->name('reorder-rules.index');
    });
});
