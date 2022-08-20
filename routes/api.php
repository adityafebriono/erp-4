<?php

use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::get('purchase_request/detail/{id}', ['uses' =>'Logistic\PurchaseRequestController@detail','as' => 'api.purchase_request.detail']);
Route::get('inventory/detail/{id}', ['uses' =>'Logistic\InventoryController@detail','as' => 'api.inventory.detail']);

Route::middleware('auth:api')->get('/user', 'UserController@AuthRouteAPI');