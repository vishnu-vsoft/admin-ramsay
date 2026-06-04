<?php
/**
 * Created by PhpStorm.
 * User: arjunkaimattathil
 * Date: 2020-09-25
 * Time: 23:30
 */

Route::group(
    ['middleware' => ['auth', 'verified'],
        'prefix' => 'purchase-requests'

    ], function () {




    Route::get("/","PurchaseRequests\PurchaseRequestController@index")->name('purchase-requests.list')->middleware('permission:purchase_requests.manage');
    Route::get("/create","PurchaseRequests\PurchaseRequestController@create")->name('purchase-requests.create')->middleware('permission:purchase_requests.manage');
    Route::post("/store","PurchaseRequests\PurchaseRequestController@store")->name('purchase-requests.store')->middleware('permission:purchase_requests.manage');
    Route::get("/{id}/view","PurchaseRequests\PurchaseRequestController@view")->name('purchase-requests.view')->middleware('permission:purchase_requests.manage');
    Route::delete("/{id}/delete","PurchaseRequests\PurchaseRequestController@delete")->name('purchase-requests.delete')->middleware('permission:purchase_requests.manage');

});
