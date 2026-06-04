<?php
/**
 * Created by PhpStorm.
 * User: arjunkaimattathil
 * Date: 2020-09-25
 * Time: 23:30
 */

Route::group(
    ['middleware' => ['auth', 'verified'],
        'prefix' => 'crm'

    ], function () {




        Route::get("contact-list","crm\ContactController@index")->name('crm.contact.contact-list')->middleware('permission:contacts.manage');
        Route::get("contact-add","crm\ContactController@create")->name('crm.contact.add')->middleware('permission:contacts.manage');
        Route::get("contact-edit/{id}","crm\ContactController@edit")->name('crm.contact.edit')->middleware('permission:contacts.manage');
        Route::get("search/{id}","crm\ContactController@search")->middleware('permission:contacts.manage');
        Route::get("company/search/","crm\ContactController@searchCompany")->middleware('permission:contacts.manage');
        Route::delete("contact-delete/{id}","crm\ContactController@delete")->middleware('permission:contacts.delete');
        Route::post("save","crm\ContactController@save")->name('crm.contact_save')->middleware('permission:contacts.manage');


        Route::get("contact-requests-datatable","crm\ContactController@dataTable")->middleware('permission:contacts.manage');
        Route::get('search', 'crm\ContactController@search')->middleware('permission:contacts.manage');
    Route::get('search-company', 'crm\ContactController@searchCompany')->middleware('permission:contacts.manage');

    Route::get("contact-relations/{id}","crm\ContactController@contactRelations")->middleware('permission:contacts.manage');
    Route::get("contact-relations-datatable/{id}","crm\ContactController@dataTableContactRelations")->middleware('permission:contacts.manage');

    Route::get("pipeline","crm\PipelineController@index")->name('crm.pipeline')->middleware('permission:pipeline.manage');
    Route::get("pipeline-data","crm\PipelineController@pipelineData")->name('crm.pipeline_data')->middleware('permission:pipeline.manage');
    Route::post("pipeline-update","crm\PipelineController@pipelineUpdate")->name('crm.pipeline.update')->middleware('permission:pipeline.manage');
    Route::get("company/import","crm\ContactController@ImportCompanyData")->name("companies.import")->middleware('permission:contacts.manage');
    Route::get("person/import","crm\ContactController@ImportPersonData")->name("person.import")->middleware('permission:contacts.manage');

});
