<?php
/**
 * Created by PhpStorm.
 * User: arjunkaimattathil
 * Date: 2020-09-25
 * Time: 23:30
 */
Route::get("/download_property","Properties\PropertyController@getPropertyToExcel")->name("properties.download_property");

Route::group(
    ['middleware' => ['auth', 'verified'],
        'prefix' => 'properties'

    ], function () {
    Route::get("statuses","Settings\StatusesController@index")->name("settings.statuses");
    Route::get("statuses/data-table","Settings\StatusesController@index")->name("settings.statuses");
    Route::get("/create","Properties\PropertyController@create")->name("properties.create")->middleware('permission:properties.manage');
    Route::post("/add","Properties\PropertyController@add")->name("properties.add")->middleware('permission:properties.manage');
    Route::get("/{id}/modify","Properties\PropertyController@view")->name("properties.view")->middleware('permission:properties.manage');
    Route::get("/{id}/duplicate","Properties\PropertyController@duplicate")->name("properties.duplicate")->middleware('permission:properties.manage');
    Route::delete("/{id}/delete","Properties\PropertyController@destroy")->name("properties.delete")->middleware('permission:properties.delete');

    Route::post("/store","Properties\PropertyController@store")->name("properties.store");
    Route::post("/saveCropImages","Properties\PropertyController@saveCropImages")->name("properties.saveCropImages");

    Route::get("/","Properties\PropertyController@index")->name("properties.list")->middleware('permission:properties.manage');
    Route::get("/all_excel_property","Properties\PropertyController@getAllPropertyToExcel")->name("properties.download_all_property");
    Route::get("/all_csv_property","Properties\PropertyController@getAllPropertyToCSV")->name("properties.download_all_property");

    Route::get("/convert/valuation","Properties\PropertyController@ConvertToValuation")->name("properties.convert.valuation")->middleware('permission:properties.manage');
    Route::get("/management","Properties\PropertyController@Management")->name("properties.management")->middleware('permission:properties.manage');
    Route::get("/transfer-types/create","Properties\PropertyController@TransferTypesCreate")->name("properties.transfer.types.create")->middleware('permission:properties.manage');
    Route::get("/transfer-types","Properties\PropertyController@TransferTypes")->name("properties.transfer.types")->middleware('permission:properties.manage');
    Route::post("/transfer-types/store","Properties\PropertyController@saveTransferTypes")->name("transfer.types.store")->middleware('permission:properties.manage');

    Route::post("/contact","Properties\PropertyController@contacts")->name("properties.contacts")->middleware('permission:properties.manage');
    Route::post("/save-contact","Properties\PropertyController@saveContact")->name("properties.save.contacts")->middleware('permission:properties.manage');
    Route::post("/images/store","Properties\PropertyController@saveImage")->name("properties.save.images")->middleware('permission:properties.manage');
    Route::get("/images/get/{id}","Properties\PropertyController@getImage")->name("properties.get.images")->middleware('permission:properties.manage');
    Route::post("/images/delete","Properties\PropertyController@deleteImage")->name("properties.delete.images")->middleware('permission:properties.manage');
    Route::get("/print","Properties\PropertyController@generatePropertyDocuments")->name("properties.document-generation")->middleware('permission:properties.manage');
    Route::get("/propertyCard","Properties\PropertyController@PropertyCard")->name("properties.document.property-card")->middleware('permission:properties.manage');
    Route::get("/propertyCardBulk","Properties\PropertyController@PropertyCardBulk")->name("properties.document.property-card-bulk")->middleware('permission:properties.manage');
    Route::delete("/files/{id}/delete","Properties\PropertyController@DeleteFiles")->name("properties.documents.delete")->middleware('permission:properties.manage');

    Route::get("/import","Properties\PropertyController@ImportPropertyData")->name("properties.import")->middleware('permission:properties.manage');

    Route::get("/download_property_selected","Properties\PropertyController@PropertySelectedPdf")->name("properties.download_property_selected")->middleware('permission:properties.manage');

    Route::post("properties.editor.pdf","Properties\PropertyController@getPDFfromHTML")->name("properties.editor.pdf")->middleware('permission:properties.manage');

    Route::get("/transfer-types/datatable","Properties\PropertyController@TransferTypesDatatable")->name("transfer-types.datatable")->middleware('permission:properties.manage');
    Route::post("/getTransactionType","Properties\PropertyController@getTransactionType")->name("properties.get.types")->middleware('permission:properties.manage');
    Route::post("/property-management/save","Properties\PropertyController@savePropertyTransactions")->name("property-mangament.store")->middleware('permission:properties.manage');

    Route::get("/download/account-statement","Properties\PropertyController@PropertyAccountStatement")->name("properties.download.account-statement")->middleware('permission:properties.manage');
    Route::delete("/property/management/delete/{id}","Properties\PropertyController@DeleteTransactionRecord")->name("properties.records.delete")->middleware('permission:properties.manage');
    Route::post("/property/management/update","Properties\PropertyController@UpdateTransactionRecord")->name("properties.records.update")->middleware('permission:properties.manage');

    Route::get("/transfer-types/{id}/edit","Properties\PropertyController@EditTransferTypes")->name("properties.transfer-types.edit")->middleware('permission:properties.manage');
    Route::post("/transfer-types/update","Properties\PropertyController@UpdateTransferTypes")->name("transfer.types.update")->middleware('permission:properties.manage');
    Route::get("/import/images","Properties\PropertyController@ImageUploadFromLink")->name("properties.import.images")->middleware('permission:properties.manage');
    Route::get("/import/valua/property","Properties\PropertyController@ConvertToValuationCopy")->name("properties.import.valuation")->middleware('permission:properties.manage');
    Route::get("/images/sort","Properties\PropertyController@SortImages")->name("properties.images.sort")->middleware('permission:properties.manage');


});
