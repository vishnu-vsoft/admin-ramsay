<?php

/**
 * Created by PhpStorm.
 * User: arjunkaimattathil
 * Date: 2020-09-25
 * Time: 23:27
 */

Route::group(
        [
                'middleware' => ['auth', 'verified'],
                'prefix' => 'valuations'

        ],
        function () {


                /*
             * Routes relating to Valuations Module
             *R
             * */


                Route::get('downloadPDF', 'Valuations\ValuationsController@downloadPDF');
                Route::get("valuation-requests", "Valuations\ValuationRequestsController@index")->name("valuations.valuation_requests");
                Route::get("valuation-requests-datatable", "Valuations\ValuationRequestsController@dataTable");
                Route::get("valuation-requests/{id}/edit", "Valuations\ValuationRequestsController@show");
                Route::delete("valuation-requests/{id}/delete", "Valuations\ValuationRequestsController@delete");

                Route::post("valuation-requests/convert-to-valuation", "Valuations\ValuationRequestsController@convertToValuation")->name("valuations.valuation_requests.convert_to_valuation");
                Route::post("valuation-requests/saveValuation1", "Valuations\ValuationsController@saveValuation1")->name("valuations.valuation_requests.saveValuation1");
                Route::get('valuations', "Valuations\ValuationsController@index")->name("valuations")->middleware('permission:valuations.manage');
                Route::get('/completed', "Valuations\ValuationsController@completedValuations")->name("valuations.completed")->middleware('permission:valuations.manage');
                Route::get('/assigned', "Valuations\ValuationsController@AssignedValuations")->name("valuations.assigned")->middleware('permission:valuations.manage');

                Route::get("valuations-datatable", "Valuations\ValuationsController@dataTable")->name('valuations.datatable');
                Route::get("valuations-datatable-completed", "Valuations\ValuationsController@dataTableCompleted")->name('valuations.datatable.completed');
                Route::get("valuations-datatable-assigned", "Valuations\ValuationsController@dataTableAssigned")->name('valuations.datatable.assigned');

                Route::get('comparables', "Valuations\ComparablesController@index")->name("valuations.comparables")->middleware('permission:comparables.manage');
                Route::post('comparables/house-sales-upload', "Valuations\ComparablesController@houseSalesUpload")->name("valuations.comparables.house_sales_upload");
                Route::post("save-valuation1", "Valuations\ValuationsController@saveValuation1");
                Route::post("save-valuationProperty", "Valuations\ValuationsController@saveValuationProperty");
                Route::post("save-valuationNeighbourhood", "Valuations\ValuationsController@saveValuationNeighbourhood");
                Route::post("save-valuationConformity", "Valuations\ValuationsController@saveValuationConformity");
                Route::post("save-valuationPresentLand", "Valuations\ValuationsController@saveValuationPresentLand");
                Route::post("save-valuationDistanceTo", "Valuations\ValuationsController@saveValuationDistanceTo");
                Route::post("save-valuationLandSite", "Valuations\ValuationsController@saveValuationLandSite");


                Route::get("/comparables/{id}/modify", "Valuations\ValuationRequestsController@viewComparables")->middleware('permission:valuations.manage');
                Route::get("create-valuation", "Valuations\ValuationRequestsController@create")->middleware('permission:valuations.manage');

                Route::get("/create", "Valuations\ValuationRequestsController@create")->middleware('permission:valuations.manage');
                Route::get("/{id}/modify", "Valuations\ValuationRequestsController@view")->name("valuations.view")->middleware('permission:valuations.manage');
                //    {{modified below}} 
                Route::get("/{id}/detailsmodify","Valuations\ValuationRequestsController@view2")->name("valuations.view2")->middleware('permission:valuations.manage');
                Route::get("/{id}/copy", "Valuations\ValuationRequestsController@copy")->name("valuations.copy")->middleware('permission:valuations.manage');

                Route::delete("/{id}/delete", "Valuations\ValuationRequestsController@destroy")->name("valuations.delete")->middleware('permission:valuations.delete');
                Route::get("/{id}/modify/size", "Valuations\ValuationRequestsController@size")->name("valuations.size")->middleware('permission:valuations.manage');
                Route::get("/{id}/modify/comparable", "Valuations\ValuationRequestsController@comparable")->name("valuations.comparable")->middleware('permission:valuations.manage');
                Route::get("/{id}/modify/comparable/land", "Valuations\ValuationRequestsController@comparableLandOnly")->name("valuations.comparable.landonly")->middleware('permission:valuations.manage');
                Route::get("/{id}/modify/media", "Valuations\ValuationRequestsController@media")->name("valuations.media")->middleware('permission:valuations.manage');
                Route::get("/multiple-comparables/{id}", "Valuations\ValuationRequestsController@getComparableData")->name("valuations.multiple-comparables")->middleware('permission:valuations.manage');
                Route::get("/multiple-comparables/{id}/landonly", "Valuations\ValuationRequestsController@getComparableDataLandOnly")->name("valuations.multiple-comparables.landonly")->middleware('permission:valuations.manage');
                Route::get("/{id}/modify/pdf/introduction", "Valuations\ValuationRequestsController@getPDFIntoText")->name("valuations.pdf.intoduction")->middleware('permission:valuations.manage');
                Route::get("/{id}/modify/finalpage", "Valuations\ValuationRequestsController@getFinalPage")->name("valuations.finalpage")->middleware('permission:valuations.manage');
                Route::get("/get-comparables", "Valuations\ValuationRequestsController@dataTableComparables")->name("comparables.list")->middleware('permission:valuations.manage');

                Route::post("/users", "Valuations\ValuationRequestsController@users")->name("valuations.users");
                //     modified
                Route::post("save-valuation-contact", "Valuations\ValuationRequestsController@saveValuationContact")->name("valuations.save-contact")->middleware('permission:valuations.manage');
                Route::post("save-valuation-modified", "Valuations\ValuationRequestsController@savevaluationmodified")->name("save-valuation-modified")->middleware('permission:valuations.manage');
                Route::post("save-valuation-secondpage", "Valuations\ValuationRequestsController@savevaluationsecondpage")->name("save-valuation-secondpage")->middleware('permission:valuations.manage');
                // Route::post("save-valuations-thirdpage", "Valuations\ValuationRequestsController@savevaluationthirdpage")->name("save-valuations-thirdpage")->middleware('permission:valuations.manage');


                Route::post("save-valuations-customers", "Valuations\ValuationRequestsController@saveValuationCustomer")->name("save-valuations-customers")->middleware('permission:valuations.manage');
                Route::post("save-valuations-appraisers", "Valuations\ValuationRequestsController@saveValuationAppraiser")->name("save-valuations-appraisers")->middleware('permission:valuations.manage');
                Route::post("save-valuations-supervisor", "Valuations\ValuationRequestsController@saveValuationSupervisor")->name("save-valuations-supervisor")->middleware('permission:valuations.manage');

                Route::post("save-valuations-applicants", "Valuations\ValuationRequestsController@saveValuationApplicants")->name("save-valuations-applicants")->middleware('permission:valuations.manage');
                Route::post("save-valuations-properties", "Valuations\ValuationRequestsController@saveValuationProperties")->name("save-valuations-properties")->middleware('permission:valuations.manage');
                Route::post("save-valuations-neighbourhood", "Valuations\ValuationRequestsController@saveValuationNeighbourhood")->name("save-valuations-neighbourhood")->middleware('permission:valuations.manage');
                Route::post("save-valuations-land", "Valuations\ValuationRequestsController@saveValuationland")->name("save-valuations-land")->middleware('permission:valuations.manage');
                Route::post("save-valuations-improvements", "Valuations\ValuationRequestsController@saveValuationImprovements")->name("save-valuations-improvements")->middleware('permission:valuations.manage');
                Route::post("save-valuations-size", "Valuations\ValuationRequestsController@saveValuationSize")->name("save-valuations-size")->middleware('permission:valuations.manage');
                Route::post("save-valuations-market", "Valuations\ValuationRequestsController@saveValuationMarket")->name("save-valuations-market")->middleware('permission:valuations.manage');
                Route::post("save-valuations-income", "Valuations\ValuationRequestsController@saveValuationIncome")->name("save-valuations-income")->middleware('permission:valuations.manage');
                Route::post("save-valuations-cost", "Valuations\ValuationRequestsController@saveValuationCost")->name("save-valuations-cost")->middleware('permission:valuations.manage');
                Route::post("save-valuations-comparables_multiple", "Valuations\ValuationRequestsController@saveValuationComparablesMultiple")->name("save-valuations-comparables_multiple")->middleware('permission:valuations.manage');
                Route::post("save-valuations-comparable-notes", "Valuations\ValuationRequestsController@saveValuationComparablesNotes")->name("save-valuations-comparable-notes")->middleware('permission:valuations.manage');
                Route::post("save-valuations-plotPlan", "Valuations\ValuationRequestsController@saveValuationPlotPlan")->name("save-valuations-plotPlan")->middleware('permission:valuations.manage');
                Route::post("save-valuations-attachments", "Valuations\ValuationRequestsController@saveValuationAttachments")->name("save.valuations.attachments")->middleware('permission:valuations.manage');
                Route::post("save-valuations-sketch-map", "Valuations\ValuationRequestsController@saveValuationSketchMap")->name("save-valuations-sketch-map")->middleware('permission:valuations.manage');
                Route::post("save-valuations-images", "Valuations\ValuationRequestsController@saveValuationImages")->name("save-valuations-images")->middleware('permission:valuations.manage');
                Route::post("save-valuations-rooms", "Valuations\ValuationRequestsController@saveValuationRooms")->name("save-valuations-rooms")->middleware('permission:valuations.manage');
                Route::post("save-valuations-comparables", "Valuations\ValuationRequestsController@saveValuationComparables")->name("save-valuations-comparables")->middleware('permission:valuations.manage');
                Route::post("save-valuations-comparables-landonly", "Valuations\ValuationRequestsController@saveValuationComparablesLandOnly")->name("save-valuations-comparables-landonly")->middleware('permission:valuations.manage');
                Route::post("save-valuations-roomscount", "Valuations\ValuationRequestsController@saveValuationRoomsCount")->name("save-valuations-rooms-count")->middleware('permission:valuations.manage');
                Route::post("save-valuations-certifications", "Valuations\ValuationRequestsController@saveCertifications")->name("save-valuations-certifications")->middleware('permission:valuations.manage');

                Route::get("{id}/valuations-download-pdf", "Valuations\ValuationRequestsController@getValuationPDF")->name("valuations-download-pdf")->middleware('permission:valuations.manage');
			Route::get("{id}/generate-valuation-json", "Valuations\ValuationRequestsController@generateValuationJsonOnly")->name("valuations.generate-json")->middleware('permission:valuations.manage');
                Route::post("save-valuation-status", "Valuations\ValuationRequestsController@saveValuationStatus")->name("save-valuations-status")->middleware('permission:valuations.manage');
                Route::get("/convert/property", "Valuations\ValuationRequestsController@ConvertToProperty")->name("valautions.convert.property")->middleware('permission:valuations.manage');
                Route::delete("/files/{id}/delete", "Valuations\ValuationRequestsController@DeleteFiles")->name("valautions.documents.delete")->middleware('permission:properties.manage');
                Route::post("save-valuations-files", "Valuations\ValuationRequestsController@saveValuationFiles")->name("save-valuations-files")->middleware('permission:valuations.manage');

                Route::post("valuations/comparables/normal_land", "Valuations\ComparablesController@importNormalLandData")->name("valuations.comparables.normal_land")->middleware('permission:valuations.manage');

                Route::get('/{id}/pdf/format2', 'Valuations\ValuationRequestsController@valuationPDFFormat2');
                Route::get('/{id}/pdf/format3', 'Valuations\ValuationRequestsController@valuationPDFFormat3');
                Route::get('/image/delete', 'Valuations\ValuationRequestsController@DeleteMediaImages')->name("valuations.delete.images")->middleware('permission:valuations.manage');
                Route::post("valuations/PDFValuationText", "Valuations\ValuationRequestsController@PDFValuationText")->name("valuations.pdf.format2")->middleware('permission:valuations.manage');

        }
);
