<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// 1. Welcome/Home Page
Route::get('/', function () {
    return view('welcome');
})->name('home');

// 2. Quotations Page
Route::get('/quotations', [DashboardController::class, 'quotations'])->name('quotations');
Route::post('/quotations', [DashboardController::class, 'createQuotation'])->name('quotations.create');

// 3. Delivery Challans Page
Route::get('/delivery-challans', [DashboardController::class, 'deliveryChallans'])->name('delivery.challans');
Route::post('/delivery-challans', [DashboardController::class, 'createDeliveryChallan'])->name('delivery.challans.create');

// 4. Invoices Page
Route::get('/invoices', [DashboardController::class, 'invoices'])->name('invoices');
Route::post('/invoices', [DashboardController::class, 'createInvoice'])->name('invoices.create');

// 5. API Route for fetching Delivery Challan data
Route::get('/api/challan/{challanId}', [DashboardController::class, 'getChallanData'])->name('api.challan.data');

// 5. Reports Page
Route::get('/reports', [DashboardController::class, 'reports'])->name('reports');