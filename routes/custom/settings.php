<?php
/**
 * Created by PhpStorm.
 * User: arjunkaimattathil
 * Date: 2020-09-29
 * Time: 00:57
 */

Route::group(
    ['middleware' => ['auth', 'verified'],
        'prefix' => 'settings'

    ], function () {

    Route::get("statuses","Settings\StatusesController@index")->name("settings.statuses")->middleware('permission:settings.general');

    Route::get("statuses/datatable","Settings\StatusesController@dataTable")->name("settings.statuses.datatables")->middleware('permission:settings.general');

    Route::get("statuses/create","Settings\StatusesController@create")->name("settings.statuses.create")->middleware('permission:settings.general');

    Route::post("statuses/store","Settings\StatusesController@store")->name("settings.statuses.store")->middleware('permission:settings.general');

    Route::get("statuses/{id}/edit","Settings\StatusesController@show")->name("settings.statuses.edit")->middleware('permission:settings.general');

    Route::post("statuses/update","Settings\StatusesController@edit")->name("settings.statuses.update")->middleware('permission:settings.general');
    Route::get("/","Settings\SettingsController@index")->name("settings")->middleware('permission:settings.general');
    Route::post("/update","Settings\SettingsController@update")->name("settings.update.general")->middleware('permission:settings.general');
    Route::post("exchange/update","Settings\SettingsController@updateExchangeRates")->name("settings.update.exchange")->middleware('permission:settings.general');
    Route::delete("statuses/{id}/delete","Settings\StatusesController@destroy")->name("settings.statuses.delete")->middleware('permission:settings.general');

});
