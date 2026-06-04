<?php
/**
 * Created by PhpStorm.
 * User: arjunkaimattathil
 * Date: 2020-09-25
 * Time: 23:31
 */

Route::group(
    ['middleware' => ['auth', 'verified'],
        'prefix' => 'cms'

    ], function () {

    Route::get("options","Options\OptionController@index")->name("options-list")->middleware('permission:content.manage');
    Route::get("option-groups","Options\OptionController@create")->name("options")->middleware('permission:content.manage');
    Route::get("option-groups-list","Options\OptionController@dataTable")->name("options.list")->middleware('permission:content.manage');
    Route::get("option-groups/{id}/edit","Options\OptionController@show")->name("options.edit")->middleware('permission:content.manage');
    Route::post("options/store","Options\OptionController@store")->name("options.store")->middleware('permission:content.manage');
    Route::put("options/update","Options\OptionController@edit")->name("options.update")->middleware('permission:content.manage');

    //Pages Routes
    Route::get("pages","Pages\PageController@index")->name("pages")->middleware('permission:content.manage');
    Route::get("pages/create","Pages\PageController@create")->name("pages.create")->middleware('permission:content.manage');
    Route::post("pages/store","Pages\PageController@store")->name("pages.store")->middleware('permission:content.manage');
    Route::get("pages-list","Pages\PageController@dataTable")->name("pages.list")->middleware('permission:content.manage');
    Route::get("pages/{id}/edit","Pages\PageController@show")->name("pages.edit")->middleware('permission:content.manage');
    Route::put("pages/update","Pages\PageController@edit")->name("pages.update")->middleware('permission:content.manage');
    Route::delete("pages/{id}","Pages\PageController@update")->name("pages.delete")->middleware('permission:content.manage');


});
