<?php

namespace Vanguard\Http\Controllers\Web\Valuations;

use Illuminate\Http\Request;
use Vanguard\Address;
use Vanguard\Category;
use Vanguard\City;
use Vanguard\Http\Controllers\Controller;
use Vanguard\Http\Requests\ConvertToValuationRequest;
use Vanguard\Options;
use Vanguard\CrmContacts;
use Vanguard\ValuationComparableNotes;
use Vanguard\ValuationSize;
use Vanguard\ValuationMarket;
use Vanguard\ValuationIncome;
use Vanguard\ValuationCost;
use Vanguard\ValuationCustomRoom;
use Vanguard\ValuationCustomRoomSize;
use Vanguard\Comparables;
use DB;
use Vanguard\Plugins\Vanguard;
use Vanguard\Status;
use Vanguard\ValuationRequest;
use DataTables;
use Vanguard\User;
use Vanguard\OptionGroups;
use Vanguard\Country;
use Vanguard\Role;
use Carbon\Carbon;
use Vanguard\Valuation;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use PDF;
use Illuminate\Support\Facades\App;
use Redirect;
use Vanguard\Property;
use Vanguard\ValuationFiles;
use Vanguard\LanguageMeta;
use Vanguard\Slug;
use Illuminate\Support\Str;


use Auth;




class ValuationRequestsController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        return view('valuations.valuation_requests.valuation_request_list');
    }

    public function dataTable(Request $request)
    {

        $data = ValuationRequest::latest()->with('category', 'status')->get();


        return \Datatables::of($data)
            ->addIndexColumn()

            ->addColumn('action', function ($row) {
                $btn = '<a href="/valuations/valuation-requests/' . $row->id . '/edit" class="btn btn-icon edit" title="Edit User"><i class="fas simple-icon-note"></i></a><a href="/valuations/valuation-requests/' . $row->id . '/delete" class="btn btn-icon" title="Delete User" data-method="DELETE" data-confirm-title="Please Confirm" data-confirm-text="Are you sure that you want to change the status?" data-confirm-delete="Yes!"><i class="fas simple-icon-trash"></i></a>';
                return $btn;
            })
            ->addColumn('category', function ($row) {
                $category = $row->category->name;
                return $category;
            })
            ->addColumn('status', function ($row) {
                $status = '<span class="' . $row->status->class_name . '" style="font-size: 10px">' . $row->status->status_type . '</span>';
                return $status;
            })

            ->rawColumns(['action', 'category', 'status'])
            ->make(true);
    }
    public function delete($id)
    {

        $status_delete = Status::where('status_type', 'deleted')->where('active_yn', 1)->first();
        $data          = array('status_id' => @$status_delete->id);
        $affectedRows  = ValuationRequest::where('id', $id)->update($data);
        return redirect()->route('valuations.valuation_requests')
            ->withSuccess(__('successfully Deleted.'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function create()

    {

        $valuation         = new Valuation;
        $valuation->status = 'pending';
        $valuation->status_id = 1;
        $valuation->date   = date('Y-m-d');
        $valuation->save();
        $insert_id         = $valuation->id;

        if ($insert_id > 0) {
            return redirect('valuations/' . $insert_id . '/modify');
        } else {
            return redirect()->route('valuations')
                ->withErrors(__('Error in Processing Data.'));
        }
    }

    public function view($id)
    {
        $features_subgrp = Options::join('re_features_option_groups', 're_features.re_feature_option_group_id', '=', 're_features_option_groups.id')
            ->select('re_features.*', 're_features_option_groups.name as option_name', 're_features_option_groups.mandatory', 're_features_option_groups.multiselect_integer', 're_features_option_groups.type')
            ->where('re_features.status', 'published')
            ->where('re_features.active', 1)
            ->where('re_features_option_groups.is_main_group', 0)
            ->where('re_features_option_groups.table_name1', 'valuations')
            ->orWhere('re_features_option_groups.table_name2', 'valuations')
            ->get();

        $contact_categories = Options::join('re_features_option_groups', 're_features.re_feature_option_group_id', '=', 're_features_option_groups.id')
            ->select('re_features.*', 're_features_option_groups.name as option_name', 're_features_option_groups.mandatory', 're_features_option_groups.multiselect_integer', 're_features_option_groups.type')
            ->where('re_features.status', 'published')
            ->where('re_features.active', 1)
            ->where('re_features_option_groups.is_main_group', 0)
            ->where('re_features_option_groups.name', 'Contacts-Category')
            ->get();
        //$client = Valuation::findOrFail($id);
        //$client = $client['client'];
        // print_r(json_decode($client));
        // exit;
        $valuations  = DB::table('valuations')->where('id', $id)->first();
        $status      = Status::where('table_name', '!=', 're_properties')->where('active_yn', 1)->get();

        $cities           =  City::all();
        if ($valuations->client != "NULL") {
            $clients = json_decode($valuations->client);
        }
        if ($valuations->appraiser != "NULL") {
            $appraiser = json_decode($valuations->appraiser);
        }
        if ($valuations->applicant != "NULL") {
            $applicant = json_decode($valuations->applicant);
        }
        if ($valuations->property != "NULL") {
            $property = json_decode($valuations->property);
        }
        if ($valuations->neighbourhood != "NULL") {
            $neighbourhood = json_decode($valuations->neighbourhood);
        }
        if ($valuations->land != "NULL") {
            $land = json_decode($valuations->land);
        }
        if ($valuations->improvements != "NULL") {
            $improvements = json_decode($valuations->improvements);
        }
        if ($valuations->supervisor != "NULL") {
            $supervisor = json_decode($valuations->supervisor);
        }
        // dd(@$applicant[0]);
        return view('valuations.valuation_requests.valuations', [
            'valuation'          => Valuation::findOrFail($id),
            'appraisers'         => User::get()->where('status', 'Active'),
            'features_subgrp'    => $features_subgrp,
            'countries'         =>  Country::get(),
            'cities'             => City::get(),
            'category'           => Category::get(),
            'contacts'           => CrmContacts::all(),
            'contact_categories' => $contact_categories,
            'clients' => $clients,
            'appraise' => $appraiser,
            'applicant' => $applicant,
            'property' => $property,
            'address' => $valuations->legal_decription,
            'reference'=>$valuations->title_reference,
            'neighbourhood' => $neighbourhood,
            'land' => $land,
            'improvements' => $improvements,
            'status'       => $status,
            'users'        => User::all(),
            'supervisor'   => $supervisor

        ]);
    }
    public function view2($id)
    {
        $features_subgrp = Options::join('re_features_option_groups', 're_features.re_feature_option_group_id', '=', 're_features_option_groups.id')
            ->select('re_features.*', 're_features_option_groups.name as option_name', 're_features_option_groups.mandatory', 're_features_option_groups.multiselect_integer', 're_features_option_groups.type')
            ->where('re_features.status', 'published')
            ->where('re_features.active', 1)
            ->where('re_features_option_groups.is_main_group', 0)
            ->where('re_features_option_groups.table_name1', 'valuations')
            ->orWhere('re_features_option_groups.table_name2', 'valuations')
            ->get();

        $contact_categories = Options::join('re_features_option_groups', 're_features.re_feature_option_group_id', '=', 're_features_option_groups.id')
            ->select('re_features.*', 're_features_option_groups.name as option_name', 're_features_option_groups.mandatory', 're_features_option_groups.multiselect_integer', 're_features_option_groups.type')
            ->where('re_features.status', 'published')
            ->where('re_features.active', 1)
            ->where('re_features_option_groups.is_main_group', 0)
            ->where('re_features_option_groups.name', 'Contacts-Category')
            ->get();

        $valuations  = DB::table('valuations')->where('id', $id)->first();
        $status      = Status::where('table_name', '!=', 're_properties')->where('active_yn', 1)->get();


        $cities           =  City::all();
        if ($valuations->property != "NULL") {
            $property = json_decode($valuations->property);
        }
        if ($valuations->neighbourhood != "NULL") {
            $neighbourhood = json_decode($valuations->neighbourhood);
        }
        if ($valuations->land != "NULL") {
            $land = json_decode($valuations->land);
        }
        if ($valuations->improvements != "NULL") {
            $improvements = json_decode($valuations->improvements);
        }
        if ($valuations->supervisor != "NULL") {
            $supervisor = json_decode($valuations->supervisor);
        }
        return view('valuations.valuation_requests.valuations_second', [
            'valuation'          => Valuation::findOrFail($id),
            'appraisers'         => User::get()->where('status', 'Active'),
            'features_subgrp'    => $features_subgrp,
            'countries'         =>  Country::get(),
            'cities'             => City::get(),
            'category'           => Category::get(),
            'contacts'           => CrmContacts::all(),
            'contact_categories' => $contact_categories,
            'property' => $property,
            'neighbourhood' => $neighbourhood,
            'land' => $land,
            'improvements' => $improvements,
            'status'       => $status,
            'users'        => User::all(),
            'supervisor'   => $supervisor

        ]);
    }
    public function users(Request $request)
    {
        $id = (int) $request->input('appraiser_id');
        if ($id <= 0) {
            return response()->json(['success' => false, 'error' => 'No appraiser selected.'], 422);
        }

        $user = User::with('address')->findOrFail($id);
        $address = $user->address;

        return response()->json([
            'success' => true,
            'data' => [
                'first_name' => $user->first_name ?? '',
                'last_name' => $user->last_name ?? '',
                'phone' => $user->phone ?? '',
                'email' => $user->email ?? '',
                'company_name' => $user->company_name ?? '',
                'address' => [
                    'line1' => $address->line1 ?? '',
                    'line2' => $address->line2 ?? '',
                    'country_name' => $address->country_name ?? '',
                    'city_name' => $address->city_name ?? '',
                ],
            ],
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return view(
            'valuations.valuation_requests.valuation_request_form',
            [
                'data' => ValuationRequest::with('address', 'category', 'status')->get()->where('id', $id)->first(),
                'categories' => Category::get(),
                'statuses' => Status::get()->where('table_name', 'valuation_requests')->where('active_yn', 1),
                'cities' => City::get()
            ]
        );
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function convertToValuation(ConvertToValuationRequest $request)
    {
        $contacts             = new CrmContacts;
        $contacts->first_name = $request->client_first_name;
        $contacts->last_name  = $request->client_last_name;
        $contacts->category_id = $request->category_id;
        $contacts->phone       = $request->client_phone;
        $contacts->email       = $request->client_email;
        $contacts->address_id  = $request->address_id;
        $contacts->status      = 'active';
        $contacts->save();

        $clients[] = array(
            'client_city' => $request->client_city, 'client_id' => $contacts->id, 'client_first_name' => $request->client_first_name, 'client_last_name' => $request->client_last_name,
            'client_phone' => $request->client_phone, 'client_email' => $request->client_email, 'client_country' => $request->client_country
        );
        $valuation             = new Valuation;
        $valuation->status     = 'pending';
        $valuation->status_id  = 1;
        $valuation->client_id  = $contacts->id;
        $valuation->date       = date('Y-m-d');
        $valuation->valuation_request_id = $request->valuation_request_id;
        $valuation->client    = json_encode($clients);


        $valuation->save();
        $insert_id = $valuation->id;
        if ($insert_id > 0) {
            if ($request->has('docs')) {
                $docs = $request->input('docs');

                for ($j = 0; $j < count($docs); $j++) {

                    $files               = new ValuationFiles;
                    $files->valuation_id = $insert_id;
                    $files->file_name    = $docs[$j];
                    $files->doc_name     = 'Client Uploaded';
                    $files->save();
                }
            }
            $valuation_request = ValuationRequest::find($request->valuation_request_id);
            $valuation_request->status_id = 5;
            $valuation_request->save();
        }


        return redirect()->route('valuations.valuation_requests')
            ->withSuccess(__('Valuation created successfully with ID #' . $valuation->id));
    }
	
	/**
     * Generate valuation JSON and save to folder only (no PDF). Redirects back to final page.
     */
    public function generateValuationJsonOnly($id)
    {
        ini_set('memory_limit', '-1');
        $jsonData = $this->generateValuationJSON($id);
        $cleanData = $this->toJsonSerializable($jsonData);
        $jsonString = json_encode($cleanData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($jsonString === false) {
            Log::warning('Valuation JSON encode failed for id ' . $id . ': ' . json_last_error_msg());
            return redirect()->route('valuations.finalpage', ['id' => $id])->withErrors(__('JSON encode failed.'));
        }
        
        // Return JSON as a downloadable file to the browser
        $fileName = 'valuation_' . $id . '.json';
        return response($jsonString, 200, [
            'Content-Type'        => 'application/json',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ]);
    }
	
    /**
     * Remove the specified resource from storage.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    // public function savevaluationthirdpage(Request $request){
    //     // savevaluationsroomcount()
    //     $rooms[] = $request->except(['_token', 'valuation_id']);
    //     $valuationid                 = $request->input('valuation_id');
    //     $roomcount_data                         = array('rooms' => json_encode($rooms));
    //     $affectedRows                 = Valuation::where('id', $valuationid)->update($roomcount_data);
    // //   savevaluationroom()
    // $custom_rooms[]               = $request->except(['_token', 'valuation_id']);
    // $room_data                         = array('custom_rooms' => json_encode($custom_rooms));
    // $affectedRows                 = Valuation::where('id', $valuationid)->update($room_data);
    // // savevaluationmarket()
    // $valuation_market              = ValuationMarket::updateOrCreate(
    //     [
    //         'adverse_influences_area' => $request->input('adverse_influences_area'),
    //         'market_conditions_trends' => $request->input('market_conditions_trends'),
    //         'market_uncertainty'       => $request->input('market_conditions_trends')
    //     ]
    // );

    // // savevaluationcost()
    // $net_land_area = $request->input('net_land_area');
    //     $land_value = $request->input('land_value');
    //     $rate_sqft_land_area_net = $request->input('rate_sqft_land_area_net');
    //     if (isset($rate_sqft_land_area_net) && count($rate_sqft_land_area_net) > 0) {
    //         $count    = count($rate_sqft_land_area_net);
    //         for ($i = 0; $i < $count; $i++) {
    //             $land['land_site'][$i]['land_area']    = $net_land_area[$i];
    //             $land['land_site'][$i]['rate_sqft_land_area_net'] = $rate_sqft_land_area_net[$i];
    //             $land['land_site'][$i]['land_value']      = $land_value[$i];
    //         }
    //     }
    //     $valuation_income              = ValuationCost::updateOrCreate(

    //         // ['valuation_id'                     => $request->input('valuation_id')],
    //         [
    //             'building'                       => $request->input('building_cost'),
    //             'source'                         => $request->input('source'),
    //             'rate_sqft_land_area_net'        => $rate_sqft_land_area_net[0],
    //             'rate_sqft_building'             => $request->input('rate_sqft_building'),
    //             'garages'                        => $request->input('garages'),
    //             'rate_sqft_garages'          => $request->input('rate_sqft_garages'),
    //             'basement_cost'              => $request->input('basement_cost'),
    //             'rate_sqft_basement'         => $request->input('rate_sqft_basement'),
    //             'other_extra_1'              => (int)$this->replaceComma($request->input('other_extra_1')),
    //             'rate_sqft_extra_1'          => $request->input('rate_sqft_extra_1'),
    //             'other_extra_2'              => (int)$this->replaceComma($request->input('other_extra_2')),
    //             'rate_sqft_extra_2'         => $request->input('rate_sqft_extra_2'),
    //             'other_extra_3'             => (int)$this->replaceComma($request->input('other_extra_3')),
    //             'rate_sqft_extra_3'         => $request->input('rate_sqft_extra_3'),
    //             'other_extra_4'             => (int)$this->replaceComma($request->input('other_extra_4')),
    //             'rate_sqft_extra_4'         => $request->input('rate_sqft_extra_4'),
    //             'less_accrued_depreciation' => (int)$this->replaceComma($request->input('less_accrued_depreciation')),
    //             'total_replacement_cost'    => (int)$this->replaceComma($request->input('total_replacement_cost')),
    //             'indicated_value'          => (int)$this->replaceComma($request->input('indicated_value')),
    //             'less_accrued_depreciation_total'  => (int)$this->replaceComma($request->input('less_accrued_depreciation_total')),
    //             'professional_fees' => (int)$this->replaceComma($request->input('professional_fees')),
    //             'professional_fees_total' => (int)$this->replaceComma($request->input('professional_fees_total')),
    //             'improvements'              => $request->input('improvements'),
    //             'sub_total'                 => $request->input('sub_total'),
    //             'show_in_pdf_cost'          => $request->input('show_in_pdf_cost'),

    //         ]
    //     );

    //     $data_image         = array('land_area' => json_encode($land));
    //     $affectedRows       = ValuationCost::where('id', $valuation_income->id)->update($data_image);
    //     // savevaluationincome()

    //     if ($request->input('total_expenses') == 'NaN') {
    //         $total_expenses = 0;
    //     }
    //     if ($request->input('net_before_despreciation') == 'NaN') {
    //         $net_before_despreciation = 0;
    //     }
    //     if ($request->input('capitalization_value') == 'NaN') {
    //         $capitalization_value = 0;
    //     }
    //     $valuation_income              = ValuationIncome::updateOrCreate(
    //         // ['valuation_id'             => $request->input('valuation_id')],
    //         [
    //             'monthly_rent'             => empty($request->input('gross_annual')) ? 0 : (int)$this->replaceComma($request->input('monthly_rent')),
    //             'gross_annual'             => empty($request->input('gross_annual')) ? 0 : (int)$this->replaceComma($request->input('gross_annual')),
    //             'less_vacancy_allowance'   => empty($request->input('less_vacancy_allowance')) ? 0 : (int)$this->replaceComma($request->input('less_vacancy_allowance')),
    //             'effective_gross'          => empty($request->input('effective_gross')) ? 0 : (int)$this->replaceComma($request->input('effective_gross')),
    //             'total_annual_land_tax'    => empty($request->input('total_annual_land_tax')) ? 0 : (int)$this->replaceComma($request->input('total_annual_land_tax')),
    //             'replacement_reserve'    => empty($request->input('replacement_reserve')) ? 0 : (int)$this->replaceComma($request->input('replacement_reserve')),
    //             'insurance'              => empty($request->input('insurance')) ? 0 : (int)$this->replaceComma($request->input('insurance')),
    //             'utilities'              => empty($request->input('utilities')) ? 0 : (int)$this->replaceComma($request->input('utilities')),
    //             'maintenance'            => empty($request->input('maintenance')) ? 0 : (int)$this->replaceComma($request->input('maintenance')),
    //             'facility_management'    => empty($request->input('facility_management')) ? 0 : $this->replaceComma($request->input('facility_management')),
    //             'other_expenses'         => empty($request->input('other_expenses')) ? 0 : $this->replaceComma($request->input('other_expenses')),
    //             'total_expenses'         => empty($total_expenses) ? 0 : (int)$this->replaceComma($total_expenses),
    //             'net_before_despreciation' => empty($net_before_despreciation) ? 0 : (int)$this->replaceComma($net_before_despreciation),
    //             'capitalization_rate'     => empty($request->input('capitalization_rate')) ? 0 : (int)$this->replaceComma($request->input('capitalization_rate')),
    //             'capitalization_value'    => empty($capitalization_value) ? 0 : (int)$this->replaceComma($capitalization_value),
    //             'comment_income_approach' => $request->input('comment_income_approach'),
    //             'show_in_pdf_income'     => $request->input('show_in_pdf_income'),

    //         ]
    //     );
    //     // comparablelandonly()
    //     $comparable_notes = ValuationComparableNotes::where('valuation_id', $valuationid)->first();
    //     $features_subgrp = Options::join('re_features_option_groups', 're_features.re_feature_option_group_id', '=', 're_features_option_groups.id')
    //         ->select('re_features.*', 're_features_option_groups.name as option_name', 're_features_option_groups.mandatory', 're_features_option_groups.multiselect_integer', 're_features_option_groups.type')
    //         ->where('re_features.status', 'published')
    //         ->where('re_features.active', 1)
    //         ->where('re_features_option_groups.is_main_group', 0)
    //         ->where('re_features_option_groups.table_name1', 'valuations')
    //         ->get();
    //     $valuation_size = ValuationSize::where('valuation_id', $valuationid)->where('is_active', 1)->get();
    //     $valuation          = Valuation::findOrFail($valuationid);

    //     if (@$valuation->comparables_land != "NULL") {
    //         $comparables = json_decode(@$valuation->comparables_land);
    //     }
    //     if (@$comparable_notes->attachments != "NULL") {
    //         $attachments = json_decode(@$comparable_notes->attachments);
    //     }
    //     if (@$valuation->property != "NULL") {
    //         $property = json_decode(@$valuation->property);
    //     }
    //     if (@$valuation->neighbourhood != "NULL") {
    //         $neighbourhood = json_decode(@$valuation->neighbourhood);
    //     }
    //     if (@$valuation->land != "NULL") {
    //         $land = json_decode(@$valuation->land);
    //     }
    //     if (@$valuation->improvements != "NULL") {
    //         $improvements = json_decode(@$valuation->improvements);
    //     }
    //     $valuation_cost     = ValuationCost::where('valuation_id', $valuationid)->first();

    //     if (@$valuation_cost->land_area != "NULL") {
    //         @$land_area = json_decode(@$valuation_cost->land_area);
    //     }
    //     return view('valuations.valuation_requests.valuation_comparable_land', [
    //         'valuation'          => Valuation::findOrFail($valuationid),
    //         'features_subgrp'    => $features_subgrp,
    //         'valuation_size'     => $valuation_size,
    //         'comparable_notes'   => $comparable_notes,
    //         'comparables'        => $comparables,
    //         'attachments'        => $attachments,
    //         'property'           => $property,
    //         'neighbourhood'      => $neighbourhood,
    //         'land'               => $land,
    //         'improvements'       => $improvements,
    //         'valuation_cost'     => $valuation_cost,
    //         'land_area'          => $land_area,

    //     ]);


    // }

    public function savevaluationsecondpage(Request $request)
    {

        // savevaluationproperties()
        $purpose_of_appraisel = [];
        $property            = [];
        $property            = $request->all(['property_city', 'property_parish', 'property_region', 'property_county', 'property_district', 'property_latitude', 'property_longitude', 'property_cadastral_no', 'property_house_no', 'property_apartment_no', 'property_no', 'property_block_no', 'property_parcel', 'property_volume', 'property_folio', 'caveat_property_title', 'subject_of_interest', 'property_parish','property_street_address']);
        $address = $request->all(['line1', 'place_name']);
        if ($request->has('purpose_of_appraisal')) {
            $purpose_of_appraisal = $request->input('purpose_of_appraisal');

            for ($j = 0; $j < count($purpose_of_appraisal); $j++) {
                $purpose_of_appraisal_value = $this->getFeaturNameByID($purpose_of_appraisal[$j]);
                if ($purpose_of_appraisal_value != 'Others') {
                    $property['purpose_of_appraisal'][$j]['id']                    = $purpose_of_appraisal[$j];
                    $property['purpose_of_appraisal'][$j]['value']                 = $this->getFeaturNameByID($purpose_of_appraisal[$j]);
                } else {
                    $property['purpose_of_appraisal'][$j]['id']                        = $purpose_of_appraisal[$j];
                    $property['purpose_of_appraisal'][$j][$purpose_of_appraisal_value] = $request->input('purpose_of_appraisal_others');
                }
            }
        }
        if ($request->has('property_right_appraisel')) {
            $property_right_appraisel = $request->input('property_right_appraisel');
            for ($k = 0; $k < count($property_right_appraisel); $k++) {

                $property['property_right_appraisel'][$k]['id']                    = $property_right_appraisel[$k];
                $property['property_right_appraisel'][$k]['value']                 = $this->getFeaturNameByID($property_right_appraisel[$k]);
            }
        }
        if ($request->has('intended_use_of_appraisal')) {
            $intended_use_of_appraisal = $request->input('intended_use_of_appraisal');

            for ($m = 0; $m < count($intended_use_of_appraisal); $m++) {
                $intended_use_of_appraisal_value    = $this->getFeaturNameByID($intended_use_of_appraisal[$m]);
                if ($intended_use_of_appraisal_value != 'Other') {
                    $property['intended_use_of_appraisal'][$m]['id']                    = $intended_use_of_appraisal[$m];
                    $property['intended_use_of_appraisal'][$m]['value']                 = $this->getFeaturNameByID($intended_use_of_appraisal[$m]);
                } else {
                    $property['intended_use_of_appraisal'][$m]['id']                             = $intended_use_of_appraisal[$m];
                    $property['intended_use_of_appraisal'][$m][$intended_use_of_appraisal_value] = $request->input('intended_users');
                }
            }
        }


        if ($request->input('requested_by') != '') {
            $requested_by_value = $this->getFeaturNameByID($request->input('requested_by'));

            if ($requested_by_value != 'Clients Above') {
                $property['requested_by']['id']    = $request->input('requested_by');
                $property['requested_by']['value'] = $this->getFeaturNameByID($request->input('requested_by'));
            } else {
                $property['requested_by']['id']                 = $request->input('requested_by');
                $property['requested_by']['clients_above']      = $request->input('intended_users_for_request');
            }
        }

        if ($request->has('appraisel_market_value')) {
            $appraisel_market_value = $request->input('appraisel_market_value');
            for ($n = 0; $n < count($appraisel_market_value); $n++) {

                $property['appraisel_market_value'][$n]['id']                    = $appraisel_market_value[$n];
                $property['appraisel_market_value'][$n]['value']                 = $this->getFeaturNameByID($appraisel_market_value[$n]);
            }
        }

        if ($request->has('highest_and_best_use_property')) {
            $highest_and_best_use_property = $request->input('highest_and_best_use_property');
            for ($o = 0; $o < count($highest_and_best_use_property); $o++) {
                $highest_and_best_use_property_value    = $this->getFeaturNameByID($highest_and_best_use_property[$o]);
                if ($highest_and_best_use_property_value != 'Others') {
                    $property['highest_and_best_use_property'][$o]['id']                    = $highest_and_best_use_property[$o];
                    $property['highest_and_best_use_property'][$o]['value']                 = $this->getFeaturNameByID($highest_and_best_use_property[$o]);
                } else {
                    $property['highest_and_best_use_property'][$o]['id']                                 = $highest_and_best_use_property[$o];
                    $property['highest_and_best_use_property'][$o][$highest_and_best_use_property_value] = $request->input('highest_and_best_use_property_others');
                }
            }
        }

        $existing_use                 = $request->input('existing_use');
        $occupied_by                  = $request->input('occupied_by');
        $legal_description            = $request->input('legal_description');
        $title_reference              = $request->input('title_reference');
        $valuationid                 = $request->input('valuation_id');
        $property_details_comments    = $request->input('property_details_comments');
        $property_data                         = array(
            'property'         => json_encode($property),
            'legal_decription' => $legal_description,
            'title_reference' => $title_reference,
            'existing_use'    => $existing_use,
            'occupied_by'     => $occupied_by,
            'gmap_address'     =>  $request->input('gmap_address'),
            'comment_property_details' => $property_details_comments
        );

        $property_affectedRows                 = Valuation::where('id', $valuationid)->update($property_data);


        // savevaluationneighbourhood()
        $neighbourhood            = [];
        $neighbourhood            = $request->all(['adverser_influences', 'present_land_of_use_1family', 'present_land_of_use_2family', 'present_land_of_use_multifamily', 'present_land_of_use_na', 'property_age_range_from', 'property_age_range_to', 'property_price_rage_from', 'property_price_rage_to', 'neighbourhood_rating']);

        if ($request->has('nature_of_district')) {
            $nature_of_district_others = $request->input('nature_of_district');
            for ($o = 0; $o < count($nature_of_district_others); $o++) {
                $nature_of_district_others_value    = $this->getFeaturNameByID($nature_of_district_others[$o]);
                if ($nature_of_district_others_value != 'Other') {
                    $neighbourhood['nature_of_district'][$o]['id']                    = $nature_of_district_others[$o];
                    $neighbourhood['nature_of_district'][$o]['value']                 = $this->getFeaturNameByID($nature_of_district_others[$o]);
                } else {
                    $neighbourhood['nature_of_district'][$o]['id']                                 = $nature_of_district_others[$o];
                    $neighbourhood['nature_of_district'][$o][$nature_of_district_others_value]     = $request->input('nature_of_district_others');
                }
            }
        }
        if ($request->has('trend_of_district')) {
            $trend_of_district = $request->input('trend_of_district');
            for ($j = 0; $j < count($trend_of_district); $j++) {
                $trend_of_district_others_value    = $this->getFeaturNameByID($trend_of_district[$j]);
                if ($trend_of_district_others_value != 'Other') {
                    $neighbourhood['trend_of_district'][$j]['id']                    = $trend_of_district[$j];
                    $neighbourhood['trend_of_district'][$j]['value']                 = $this->getFeaturNameByID($trend_of_district[$j]);
                } else {
                    $neighbourhood['trend_of_district'][$j]['id']                                 = $trend_of_district[$j];
                    $neighbourhood['trend_of_district'][$j][$trend_of_district_others_value]      = $request->input('trend_of_district_others');
                }
            }
        }

        if ($request->has('built_up')) {
            $built_up = $request->input('built_up');
            for ($k = 0; $k < count($built_up); $k++) {
                $built_up_others_value    = $this->getFeaturNameByID($built_up[$k]);
                if ($built_up_others_value != 'Other') {
                    $neighbourhood['built_up'][$k]['id']                    = $built_up[$k];
                    $neighbourhood['built_up'][$k]['value']                 = $this->getFeaturNameByID($built_up[$k]);
                } else {
                    $neighbourhood['built_up'][$k]['id']                                 = $built_up[$k];
                    $neighbourhood['built_up'][$k][$built_up_others_value]               = $request->input('built_up_others');
                }
            }
        }

        if ($request->has('confirmity_age') != '') {
            $confirmity_age = $request->input('confirmity_age');
            for ($l = 0; $l < count($confirmity_age); $l++) {
                $confirmity_age_value = $this->getFeaturNameByID($confirmity_age[$l]);
                if ($confirmity_age_value != 'Other') {
                    $neighbourhood['confirmity_age'][$l]['id']    = $confirmity_age[$l];
                    $neighbourhood['confirmity_age'][$l]['value'] = $this->getFeaturNameByID($confirmity_age[$l]);
                } else {
                    $neighbourhood['confirmity_age'][$l]['id']                  = $confirmity_age[$l];
                    $neighbourhood['confirmity_age'][$l][$confirmity_age_value] = $request->input('age_others');
                }
            }
        }

        if ($request->has('confirmity_condition') != '') {
            $confirmity_condition = $request->input('confirmity_condition');
            for ($n = 0; $n < count($confirmity_condition); $n++) {
                $confirmity_condition_value = $this->getFeaturNameByID($confirmity_condition[$n]);
                if ($confirmity_condition_value != 'Other') {
                    $neighbourhood['confirmity_condition'][$n]['id']    = $confirmity_condition[$n];
                    $neighbourhood['confirmity_condition'][$n]['value'] = $this->getFeaturNameByID($confirmity_condition[$n]);
                } else {
                    $neighbourhood['confirmity_condition'][$n]['id']                        = $confirmity_condition[$n];
                    $neighbourhood['confirmity_condition'][$n][$confirmity_condition_value] = $request->input('confirmity_condition_others');
                }
            }
        }

        if ($request->has('confirmity_size') != '') {
            $confirmity_size = $request->input('confirmity_size');
            for ($j = 0; $j < count($confirmity_size); $j++) {
                $confirmity_size_value = $this->getFeaturNameByID($confirmity_size[$j]);
                if ($confirmity_size_value != 'Other') {
                    $neighbourhood['confirmity_size'][$j]['id']    = $confirmity_size[$j];
                    $neighbourhood['confirmity_size'][$j]['value'] = $this->getFeaturNameByID($confirmity_size[$j]);
                } else {
                    $neighbourhood['confirmity_size'][$j]['id']                        = $confirmity_size[$j];
                    $neighbourhood['confirmity_size'][$j][$confirmity_size_value]      = $request->input('confirmity_size_others');
                }
            }
        }
        if ($request->has('land_use_change') != '') {
            $land_use_change = $request->input('land_use_change');
            for ($p = 0; $p < count($land_use_change); $p++) {

                $neighbourhood['land_use_change'][$p]['id']                        = $land_use_change[$p];
                $neighbourhood['land_use_change'][$p]['value']                     = $this->getFeaturNameByID($land_use_change[$p]);
            }
        }
        if ($request->has('market_overview_supply') != '') {
            $market_overview_supply = $request->input('market_overview_supply');
            for ($q = 0; $q < count($market_overview_supply); $q++) {

                $neighbourhood['market_overview_supply'][$q]['id']                        = $market_overview_supply[$q];
                $neighbourhood['market_overview_supply'][$q]['value']                     = $this->getFeaturNameByID($market_overview_supply[$q]);
            }
        }

        if ($request->has('market_overview_demand') != '') {
            $market_overview_demand = $request->input('market_overview_demand');
            for ($r = 0; $r < count($market_overview_demand); $r++) {

                $neighbourhood['market_overview_demand'][$r]['id']                        = $market_overview_demand[$r];
                $neighbourhood['market_overview_demand'][$r]['value']                     = $this->getFeaturNameByID($market_overview_demand[$r]);
            }
        }
        if ($request->has('price_of_trends') != '') {
            $price_of_trends = $request->input('price_of_trends');
            for ($s = 0; $s < count($price_of_trends); $s++) {

                $neighbourhood['price_of_trends'][$s]['id']                        = $price_of_trends[$s];
                $neighbourhood['price_of_trends'][$s]['value']                     = $this->getFeaturNameByID($price_of_trends[$s]);
            }
        }
        if ($request->has('predominant_occupancy') != '') {
            $predominant_occupancy = $request->input('predominant_occupancy');
            for ($t = 0; $t < count($predominant_occupancy); $t++) {

                $neighbourhood['predominant_occupancy'][$t]['id']                        = $predominant_occupancy[$t];
                $neighbourhood['predominant_occupancy'][$t]['value']                     = $this->getFeaturNameByID($predominant_occupancy[$t]);
            }
        }


        $neighbourhood['distance_to']['primary_school']['value']    = $request->input('distance_to_primary_school');
        $neighbourhood['distance_to']['primary_school']['unit']     = $request->input('distance_to_primary_school_unit');

        $neighbourhood['distance_to']['secondary_school']['value']    = $request->input('distance_to_secondary_school');
        $neighbourhood['distance_to']['secondary_school']['unit']     = $request->input('distance_to_secondary_school_unit');

        $neighbourhood['distance_to']['public_transportation']['value'] = $request->input('public_transportation');
        $neighbourhood['distance_to']['public_transportation']['unit'] = $request->input('public_transportation_unit');

        $neighbourhood['distance_to']['shopping_facilities']['value']  = $request->input('shopping_facilities');
        $neighbourhood['distance_to']['shopping_facilities']['unit']  = $request->input('shopping_facilities_unit');

        $comments_neighbourhood       = $request->input('comments_on_neighbouhood');
        $neighbourhood_data                         = array(
            'neighbourhood'         => json_encode($neighbourhood),
            'comment_neighbourhood' => $comments_neighbourhood
        );
        $neighbourhood_affectedRows                 = Valuation::where('id', $valuationid)->update($neighbourhood_data);

        //savevaluationland()

        $land            = [];
        $land            = $request->all(['land_tax_plot_financial_year', 'land_tax_plot_site_value', 'land_tax_plot_improved_value', 'land_tax_plot_implied_bidg_value', 'land_tax_plot_annual_land_tax', 'source', 'zoning_compliance', 'configuration', 'current_zoning']);
        $land['land_tax_plot_financial_year'] = str_replace(',', '', $land['land_tax_plot_financial_year']);
        $land['land_tax_plot_site_value'] = str_replace(',', '', $land['land_tax_plot_site_value']);
        $land['land_tax_plot_improved_value'] = str_replace(',', '', $land['land_tax_plot_improved_value']);
        $land['land_tax_plot_implied_bidg_value'] = str_replace(',', '', $land['land_tax_plot_implied_bidg_value']);
        $land['land_tax_plot_annual_land_tax'] = str_replace(',', '', $land['land_tax_plot_annual_land_tax']);
        $existingLandJson = Valuation::where('id', $valuationid)->value('land');
        $existingLand = ($existingLandJson && $existingLandJson !== 'NULL')
            ? json_decode($existingLandJson, true)
            : [];
        if (! is_array($existingLand)) {
            $existingLand = [];
        }

        $land['land_site'] = $this->buildLandSiteFromRequest($request, $existingLand);

        if ($request->has('parking')) {
            $parking = $request->input('parking');
            for ($d = 0; $d < count($parking); $d++) {
                $parking_value = $this->getFeaturNameByID($parking[$d]);
                if ($parking_value != 'Other') {
                    $land['parking'][$d]['id']    = $parking[$d];
                    $land['parking'][$d]['value'] = $this->getFeaturNameByID($parking[$d]);
                } else {
                    $land['parking'][$d]['id']           = $parking[$d];
                    $land['parking'][$d][$parking_value] = $request->input('parking_others');
                }
            }
        }
        if ($request->has('easements')) {
            $easements = $request->input('easements');
            for ($d = 0; $d < count($easements); $d++) {
                $easements_value = $this->getFeaturNameByID($easements[$d]);
                if ($easements_value != 'Other') {
                    $land['easements'][$d]['id']    = $easements[$d];
                    $land['easements'][$d]['value'] = $this->getFeaturNameByID($easements[$d]);
                } else {
                    $land['easements'][$d]['id']           = $easements[$d];
                    $land['easements'][$d][$easements_value] = $request->input('easement_others');
                }
            }
        }

        if ($request->has('surface')) {
            $surface = $request->input('surface');
            for ($i = 0; $i < count($surface); $i++) {
                $surface_value = $this->getFeaturNameByID($surface[$i]);
                if ($surface_value != 'Other') {
                    $land['surface'][$i]['id']    = $surface[$i];
                    $land['surface'][$i]['value'] = $this->getFeaturNameByID($surface[$i]);
                } else {
                    $land['surface'][$i]['id']           = $surface[$i];
                    $land['surface'][$i][$surface_value] = $request->input('surface_others');
                }
            }
        }

        if ($request->has('land_data_source')) {
            $land_data_source = $request->input('land_data_source');
            for ($c = 0; $c < count($land_data_source); $c++) {


                $land['land_data_source'][$c]['id']    = $land_data_source[$c];
                $land['land_data_source'][$c]['value'] = $this->getFeaturNameByID($land_data_source[$c]);
            }
        }
        if ($request->has('improvement_type')) {
            $improvement_type = $request->input('improvement_type');
            for ($w = 0; $w < count($improvement_type); $w++) {


                $land['improvement_type'][$w]['id']    = $improvement_type[$w];
                $land['improvement_type'][$w]['value'] = $this->getFeaturNameByID($improvement_type[$w]);
            }
        }
        if ($request->has('typography')) {
            $typography = $request->input('typography');
            for ($s = 0; $s < count($typography); $s++) {


                $land['typography'][$s]['id']    = $typography[$s];
                $land['typography'][$s]['value'] = $this->getFeaturNameByID($typography[$s]);
            }
        }
        if ($request->has('landscaping')) {
            $landscaping = $request->input('landscaping');
            for ($t = 0; $t < count($landscaping); $t++) {

                $landscape_value = $this->getFeaturNameByID($landscaping[$t]);
                if ($landscape_value != 'Other') {
                    $land['landscaping'][$t]['id'] = $landscaping[$t];
                    $land['landscaping'][$t]['value'] = $landscape_value;
                } else {
                    $land['landscaping'][$t]['id'] = $landscaping[$t];
                    $land['landscaping'][$t][$landscape_value] = $request->input('landscaping_comments');
                }
            }
        }
        if ($request->has('curb_appeal')) {
            $curb_appeal = $request->input('curb_appeal');
            for ($p = 0; $p < count($curb_appeal); $p++) {


                $land['curb_appeal'][$p]['id']    = $curb_appeal[$p];
                $land['curb_appeal'][$p]['value'] = $this->getFeaturNameByID($curb_appeal[$p]);
            }
        }
        if ($request->has('zoning')) {
            $zoning = $request->input('zoning');
            for ($tt = 0; $tt < count($zoning); $tt++) {


                $land['zoning'][$tt]['id']    = $zoning[$tt];
                $land['zoning'][$tt]['value'] = $this->getFeaturNameByID($zoning[$tt]);
            }
        }
        if ($request->has('utilities')) {
            $utilities = $request->input('utilities');
            for ($i = 0; $i < count($utilities); $i++) {
                $utility_value = $this->getFeaturNameByID($utilities[$i]);
                if ($utility_value != 'Other') {
                    $land['utilities'][$i]['id']    = $utilities[$i];
                    $land['utilities'][$i]['value'] = $this->getFeaturNameByID($utilities[$i]);
                } else {
                    $land['utilities'][$i]['id']           = $utilities[$i];
                    $land['utilities'][$i][$utility_value] = $request->input('utilities_others');
                }
            }
        }
        if ($request->has('features')) {
            $features = $request->input('features');
            for ($i = 0; $i < count($features); $i++) {
                $features_value = $this->getFeaturNameByID($features[$i]);
                if ($features_value != 'Other') {
                    $land['features'][$i]['id']    = $features[$i];
                    $land['features'][$i]['value'] = $this->getFeaturNameByID($features[$i]);
                } else {
                    $land['features'][$i]['id']           = $features[$i];
                    $land['features'][$i][$features_value] = $request->input('features_others');
                }
            }
        }

        if ($request->has('driveaway')) {
            $driveaway = $request->input('driveaway');
            for ($i = 0; $i < count($driveaway); $i++) {
                $driveaway_value = $this->getFeaturNameByID($driveaway[$i]);
                if ($driveaway_value != 'Other') {
                    $land['driveaway'][$i]['id']    = $driveaway[$i];
                    $land['driveaway'][$i]['value'] = $this->getFeaturNameByID($driveaway[$i]);
                } else {
                    $land['driveaway'][$i]['id']           = $driveaway[$i];
                    $land['driveaway'][$i][$driveaway_value] = $request->input('driveaway_others');
                }
            }
        }
        $comments_land                = $request->input('comments_on_land');
        $environmental_matters        = $request->input('environmental_matters');
        $contamination_materials      = $request->input('contamination_materials');
        $src_of_info                  = $request->input('src_of_info');
        $land_data                         = array(
            'land'         => json_encode($land),
            'environmental_matters' => $environmental_matters,
            'hazardous_materials'   => $contamination_materials,
            'src_of_info'           => $src_of_info,
            'comment_land' => $comments_land
        );
        $land_affectedRows                 = Valuation::where('id', $valuationid)->update($land_data);

        //savevaluationimprovements()
        $improvements            = [];
        $improvements            = $request->all(['construction_complete', 'heldback_recommended', 'estimate_year_built', 'effective_age', 'remaining_economic_life', 'overal_interior_condition', 'carport_no_of_cars', 'driveaway_no_of_cars', 'source']);
        if ($request->has('plumbing_lines')) {
            $plumbing_lines = $request->input('plumbing_lines');
            for ($i = 0; $i < count($plumbing_lines); $i++) {
                $plumbing_lines_value = $this->getFeaturNameByID($plumbing_lines[$i]);
                if ($plumbing_lines_value != 'Other') {
                    $improvements['plumbing_lines'][$i]['id']    = $plumbing_lines[$i];
                    $improvements['plumbing_lines'][$i]['value'] = $this->getFeaturNameByID($plumbing_lines[$i]);
                } else {
                    $improvements['plumbing_lines'][$i]['id']                   = $plumbing_lines[$i];
                    $improvements['plumbing_lines'][$i][$plumbing_lines_value] = $request->input('plumbing_lines_others');
                }
            }
        }



        if ($request->input('electrical') != '') {
            $electrical_value    = $this->getFeaturNameByID($request->input('electrical'));
            if ($electrical_value != 'Other') {
                $improvements['electrical']['id']    = $request->input('electrical');
                $improvements['electrical']['value'] = $this->getFeaturNameByID($request->input('electrical'));
                $improvements['electrical']['amps']  = $request->input('electrical_amps');
                $improvements['electrical']['comments']  = $request->input('electrical_others');
            } else {
                $improvements['electrical']['id']                         = $request->input('electrical');
                $improvements['electrical'][$electrical_value]            = $request->input('electrical_others');
            }
        }
        if ($request->input('property_type') != '') {
            $improvements['property_type']['id']    = $request->input('property_type');
            $improvements['property_type']['value'] = $this->getFeaturNameByID($request->input('property_type'));
        }
        if ($request->input('building_type') != '') {
            $improvements['building_type']['id']    = $request->input('building_type');
            $improvements['building_type']['value'] = $this->getFeaturNameByID($request->input('building_type'));
        }
        if ($request->input('design_style') != '') {
            $improvements['design_style']['id']    = $request->input('design_style');
            $improvements['design_style']['value'] = $this->getFeaturNameByID($request->input('design_style'));
        }
        if ($request->input('basement_type') != '') {
            $improvements['basement_type']['id']    = $request->input('basement_type');
            $improvements['basement_type']['value'] = $this->getFeaturNameByID($request->input('basement_type'));
        }
        if ($request->input('basement_area') != '') {
            $improvements['basement_area']['id']    = $request->input('basement_area');
            $improvements['basement_area']['value'] = $this->getFeaturNameByID($request->input('basement_area'));
        }

        if ($request->input('roofing') != '') {

            $improvements['roofing_condition']['condition'] = $request->input('roofing_condition');
        }
        if ($request->input('exterior_finish') != '') {
            $improvements['exterior_finish']['id']    = $request->input('exterior_finish');
            $improvements['exterior_finish']['value'] = $this->getFeaturNameByID($request->input('exterior_finish'));
            $improvements['exterior_finish']['condition'] = $request->input('exterior_finish_condition');
        }
        if ($request->input('closets') != '') {
            $improvements['closets']['id']    = $request->input('closets');
            $improvements['closets']['value'] = $this->getFeaturNameByID($request->input('closets'));
        }
        if ($request->input('floor_plan') != '') {
            $improvements['floor_plan']['id']         = $request->input('floor_plan');
            $improvements['floor_plan']['value']      = $this->getFeaturNameByID($request->input('floor_plan'));
        }

        if ($request->has('insulation')) {
            $insulation = $request->input('insulation');
            for ($k = 0; $k < count($insulation); $k++) {


                $improvements['insulation'][$k]['id']    = $insulation[$k];
                $improvements['insulation'][$k]['value'] = $this->getFeaturNameByID($insulation[$k]);
            }
        }
        if ($request->has('flooring')) {
            $flooring = $request->input('flooring');
            for ($i = 0; $i < count($flooring); $i++) {
                $flooring_value = $this->getFeaturNameByID($flooring[$i]);
                if ($flooring_value != 'Other') {
                    $improvements['flooring'][$i]['id']    = $flooring[$i];
                    $improvements['flooring'][$i]['value'] = $this->getFeaturNameByID($flooring[$i]);
                } else {
                    $improvements['flooring'][$i]['id']                   = $flooring[$i];
                    $improvements['flooring'][$i][$flooring_value] = $request->input('flooring_others');
                }
            }
        }


        if ($request->has('foundation_walls')) {
            $foundation_walls = $request->input('foundation_walls');
            for ($i = 0; $i < count($foundation_walls); $i++) {
                $foundation_walls_value = $this->getFeaturNameByID($foundation_walls[$i]);
                if ($foundation_walls_value != 'Other') {
                    $improvements['foundation_walls'][$i]['id']    = $foundation_walls[$i];
                    $improvements['foundation_walls'][$i]['value'] = $this->getFeaturNameByID($foundation_walls[$i]);
                } else {
                    $improvements['foundation_walls'][$i]['id']                   = $foundation_walls[$i];
                    $improvements['foundation_walls'][$i][$foundation_walls_value] = $request->input('foundation_walls_other');
                }
            }
        }
        if ($request->has('water_heater')) {
            $water_heater = $request->input('water_heater');
            for ($j = 0; $j < count($water_heater); $j++) {
                $water_heater_value = $this->getFeaturNameByID($water_heater[$j]);
                if ($water_heater_value != 'Others') {
                    $improvements['water_heater'][$j]['id']                    = $water_heater[$j];
                    $improvements['water_heater'][$j]['value']                 = $this->getFeaturNameByID($water_heater[$j]);
                    $improvements['water_heater'][$j]['water_heater_capacity'] = $request->input('water_heater_capacity');
                } else {
                    $improvements['water_heater'][$j]['id']                = $water_heater[$j];
                    $improvements['water_heater'][$j][$water_heater_value] = $request->input('water_heater_others');
                }
            }
        }

        if ($request->has('heating_or_cooling_system')) {
            $heating_or_cooling_system = $request->input('heating_or_cooling_system');
            for ($j = 0; $j < count($heating_or_cooling_system); $j++) {
                $heating_or_cooling_others = $this->getFeaturNameByID($heating_or_cooling_system[$j]);
                if ($heating_or_cooling_others != 'Other') {
                    $improvements['heating_or_cooling_system'][$j]['id']                    = $heating_or_cooling_system[$j];
                    $improvements['heating_or_cooling_system'][$j]['value']                 = $this->getFeaturNameByID($heating_or_cooling_system[$j]);
                    $improvements['heating_or_cooling_system'][$j]['fuel_type']             = $request->input('fuel_type');
                } else {
                    $improvements['heating_or_cooling_system'][$j]['id']                       = $heating_or_cooling_system[$j];
                    $improvements['heating_or_cooling_system'][$j][$heating_or_cooling_others] = $request->input('heating_or_cooling_others');
                }
            }
        }

        if ($request->has('renewable_energy_source')) {
            $renewable_energy_source_others = $request->input('renewable_energy_source');
            for ($i = 0; $i < count($renewable_energy_source_others); $i++) {
                $renewable_energy_source_others_value = $this->getFeaturNameByID($renewable_energy_source_others[$i]);
                if ($renewable_energy_source_others_value != 'Other') {
                    $improvements['renewable_energy_source'][$i]['id']    = $renewable_energy_source_others[$i];
                    $improvements['renewable_energy_source'][$i]['value'] = $this->getFeaturNameByID($renewable_energy_source_others[$i]);
                } else {
                    $improvements['renewable_energy_source'][$i]['id']                   = $renewable_energy_source_others[$i];
                    $improvements['renewable_energy_source'][$i][$renewable_energy_source_others_value] = $request->input('renewable_energy_source_others');
                }
            }
        }


        if ($request->has('built_in_extras')) {
            $built_in_extras = $request->input('built_in_extras');
            for ($j = 0; $j < count($built_in_extras); $j++) {
                $built_in_extras_value = $this->getFeaturNameByID($built_in_extras[$j]);
                if ($built_in_extras_value != 'Other') {
                    $improvements['built_in_extras'][$j]['id']                    = $built_in_extras[$j];
                    $improvements['built_in_extras'][$j]['value']                 = $this->getFeaturNameByID($built_in_extras[$j]);
                } else {
                    $improvements['built_in_extras'][$j]['id']                  = $built_in_extras[$j];
                    $improvements['built_in_extras'][$j][$built_in_extras_value] = $request->input('built_in_extras_others');
                }
            }
        }

        if ($request->has('interior_improvements')) {
            $interior_improvements = $request->input('interior_improvements');
            for ($k = 0; $k < count($interior_improvements); $k++) {


                $improvements['interior_improvements'][$k]['id']    = $interior_improvements[$k];
                $improvements['interior_improvements'][$k]['value'] = $this->getFeaturNameByID($interior_improvements[$k]);
            }
        }

        if ($request->input('interior_repairs_or_damage') != '' || $request->input('interior_repairs_or_damage_comments') != '') {
            $improvements['interior_repairs_or_damage']['value']         = $request->input('interior_repairs_or_damage');
            $improvements['interior_repairs_or_damage']['comments']      = $request->input('interior_repairs_or_damage_comments');
        }
        if ($request->input('water_leakage') != '' || $request->input('water_leakage_comments') != '') {
            $improvements['water_leakage']['value']         = $request->input('water_leakage');
            $improvements['water_leakage']['comments']      = $request->input('water_leakage_comments');
        }

        if ($request->has('garbage_carports')) {
            $garbage_carports = $request->input('garbage_carports');
            for ($k = 0; $k < count($garbage_carports); $k++) {


                $improvements['garbage_carports'][$k]['id']    = $garbage_carports[$k];
                $improvements['garbage_carports'][$k]['value'] = $this->getFeaturNameByID($garbage_carports[$k]);
            }
        }
        if ($request->has('windows')) {
            $windows = $request->input('windows');
            for ($p = 0; $p < count($windows); $p++) {

                $improvements['windows'][$p]['id']    = $windows[$p];
                $improvements['windows'][$p]['value'] = $this->getFeaturNameByID($windows[$p]);
            }
        }
        if ($request->has('roofing')) {
            $roofing = $request->input('roofing');
            for ($pr = 0; $pr < count($roofing); $pr++) {

                $improvements['roofing'][$pr]['id']    = $roofing[$pr];
                $improvements['roofing'][$pr]['value'] = $this->getFeaturNameByID($roofing[$pr]);
            }
        }
        $improvements['interior_finish']['Drywall']['walls']     = $request->input('drywall_walls');
        $improvements['interior_finish']['Drywall']['Ceilings']  = $request->input('drywall_celings');
        $improvements['interior_finish']['Drywall']['bedrooms']  = $request->input('bedrooms_dry_wall');
        $improvements['interior_finish']['Drywall']['bathrooms']  = $request->input('bathrooms_dry_wall');
        $improvements['interior_finish']['Drywall']['condition']  = $request->input('condition');

        $improvements['interior_finish']['Plaster']['walls']     = $request->input('plaster_walls');
        $improvements['interior_finish']['Plaster']['Ceilings']  = $request->input('plaster_ceilings');
        $improvements['interior_finish']['Plaster']['bedrooms']     = $request->input('bedrooms_plaster');
        $improvements['interior_finish']['Plaster']['bathrooms']  = $request->input('bathrooms_plaster');
        $improvements['interior_finish']['Plaster']['condition']  = $request->input('condition_plaster');

        $improvements['interior_finish']['Panelling']['walls']     = $request->input('panelling_walls');
        $improvements['interior_finish']['Panelling']['Ceilings']  = $request->input('panelling_ceilings');
        $improvements['interior_finish']['Panelling']['bedrooms']     = $request->input('bedrooms_Panelling');
        $improvements['interior_finish']['Panelling']['bathrooms']  = $request->input('bathrooms_Panelling');
        $improvements['interior_finish']['Panelling']['condition']  = $request->input('condition_Panelling');

        $improvements['interior_finish']['Partially_painted']['walls']     = $request->input('partially_painted_walls');
        $improvements['interior_finish']['Partially_painted']['Ceilings']  = $request->input('partially_painted_ceilings');
        $improvements['interior_finish']['Partially_painted']['bedrooms']     = $request->input('bedrooms_partially_painted');
        $improvements['interior_finish']['Partially_painted']['bathrooms']  = $request->input('bathrooms_partially_painted');
        $improvements['interior_finish']['Partially_painted']['condition']  = $request->input('condition_partially_painted');

        $improvements['interior_finish']['Custom']['type']       = $request->input('custom_interior_finish');
        $improvements['interior_finish']['Custom']['walls']      = $request->input('custom_walls');
        $improvements['interior_finish']['Custom']['Ceilings']   = $request->input('custom_ceilings');
        $improvements['interior_finish']['Custom']['bedrooms']     = $request->input('bedrooms_custom');
        $improvements['interior_finish']['Custom']['bathrooms']  = $request->input('bathrooms_custom');
        $improvements['interior_finish']['Custom']['condition']  = $request->input('custom_condition');



        if ($request->has('external_walls')) {
            $external_walls = $request->input('external_walls');
            for ($k = 0; $k < count($external_walls); $k++) {

                $improvements['external_walls'][$k]['id']    = $external_walls[$k];
                $improvements['external_walls'][$k]['value'] = $this->getFeaturNameByID($external_walls[$k]);
            }
        }
        if ($request->has('internal_walls')) {
            $internal_walls = $request->input('internal_walls');
            for ($stk = 0; $stk < count($internal_walls); $stk++) {

                $improvements['internal_walls'][$stk]['id']    = $internal_walls[$stk];
                $improvements['internal_walls'][$stk]['value'] = $this->getFeaturNameByID($internal_walls[$stk]);
            }
        }
        if ($request->has('doors')) {
            $doors = $request->input('doors');
            for ($st1k = 0; $st1k < count($doors); $st1k++) {

                $improvements['doors'][$st1k]['id']    = $doors[$st1k];
                $improvements['doors'][$st1k]['value'] = $this->getFeaturNameByID($doors[$st1k]);
            }
        }
        if ($request->has('ceiling')) {
            $ceiling = $request->input('ceiling');
            for ($sttk = 0; $sttk < count($ceiling); $sttk++) {

                $improvements['ceiling'][$sttk]['id']    = $ceiling[$sttk];
                $improvements['ceiling'][$sttk]['value'] = $this->getFeaturNameByID($ceiling[$sttk]);
            }
        }
        if ($request->has('fixtures_fittings')) {
            $fixtures_fittings = $request->input('fixtures_fittings');
            for ($sttsk = 0; $sttsk < count($fixtures_fittings); $sttsk++) {

                $improvements['fixtures_fittings'][$sttsk]['id']    = $fixtures_fittings[$sttsk];
                $improvements['fixtures_fittings'][$sttsk]['value'] = $this->getFeaturNameByID($fixtures_fittings[$sttsk]);
            }
        }
        if ($request->has('services')) {
            $services = $request->input('services');
            for ($stttk = 0; $stttk < count($services); $stttk++) {

                $improvements['services'][$stttk]['id']    = $services[$stttk];
                $improvements['services'][$stttk]['value'] = $this->getFeaturNameByID($services[$stttk]);
            }
        }

        $comment_improvements         = $request->input('comments_improvements');
        $basement_finish_utility      = $request->input('basement_finish_utility');
        $other_improvements           = $request->input('other_improvements');
        $fence_type                   = $request->input('fence_type');
        $driveaway_surface            = $request->input('driveaway_surface');
        $improvements_data                         = array(
            'improvements'         => json_encode($improvements),
            'basement_finish_utility' => $basement_finish_utility,
            'other_improvements'      => $other_improvements,
            'fence_type'              => $fence_type,
            'driveaway_surface'       => $driveaway_surface,
            'comment_improvements'    => $comment_improvements
        );
        $improve_affectedRows                 = Valuation::where('id', $valuationid)->update($improvements_data);

        //size() copied here

        $features_subgrp = Options::join('re_features_option_groups', 're_features.re_feature_option_group_id', '=', 're_features_option_groups.id')
            ->select('re_features.*', 're_features_option_groups.name as option_name', 're_features_option_groups.mandatory', 're_features_option_groups.multiselect_integer', 're_features_option_groups.type')
            ->where('re_features.status', 'published')
            ->where('re_features.active', 1)
            ->where('re_features_option_groups.is_main_group', 0)
            ->where('re_features_option_groups.table_name1', 'valuations')
            ->orWhere('re_features_option_groups.table_name2', 'valuations')
            ->get();
        $valuation_size        = ValuationSize::where('valuation_id', $valuationid)->where('is_active', 1)->get();
        $valuation_customrooms = ValuationCustomRoom::where('valuation_id', $valuationid)->with('roomsize')->get();

        $valuation_income = ValuationIncome::where('valuation_id', $valuationid)->first();
        $valuations  = DB::table('valuations')->where('id', $valuationid)->first();

        $valuationSize = DB::table('valuation_sizes')->where('valuation_id', $valuationid)->get();
        if ($valuations->neighbourhood != "NULL") {
            $neighbourhood = json_decode($valuations->neighbourhood);
        }
        if ($valuations->land != "NULL") {
            $land = json_decode($valuations->land);
        }
        if ($valuations->improvements != "NULL") {
            $improvements = json_decode($valuations->improvements);
        }
        if ($valuations->rooms != "NULL") {
            $rooms = json_decode($valuations->rooms);
        }
        if (@$valuations->size != "NULL") {
            $sizes = json_decode(@$valuations->size);
        }
        if (@$valuations->custom_rooms != "NULL") {
            $custom_rooms = json_decode(@$valuations->custom_rooms);
        }
        $valuation_cost     = ValuationCost::where('valuation_id', $valuationid)->first();
        if (@$valuation_cost->land_area != "NULL") {
            @$land_area = json_decode(@$valuation_cost->land_area);
        }
        //$sizes = DB::select( DB::raw("SELECT SUM(area) as area,room_name,floor_name FROM `valuation_sizes`  WHERE valuation_id='$id' GROUP BY room_name,floor_name") );

        return view('valuations.valuation_requests.valuation_size', [
            'valuation'          => Valuation::findOrFail($valuationid),
            'features_subgrp'    => $features_subgrp,
            'valuation_size'     => $valuation_size,
            'valuation_market'   => ValuationMarket::where('valuation_id', $valuationid)->first(),
            'valuation_income'   => $valuation_income,
            'valuation_cost'     => $valuation_cost,
            'land'                  => $land,
            'valuation_customrooms' => $valuation_customrooms,
            'rooms'                 => $rooms,
            'valuationSize'         => $valuationSize,
            'sizes'                 => $sizes,
            'land_area'             => $land_area,
            'custom_rooms'          => $custom_rooms,


        ]);
    }




    public  function savevaluationmodified(Request $request)
    {
        $valuation_id                 = $request->input('valuation_id');
        $status_status                       = Status::where('id', $request->input('status_id'))->where('active_yn', 1)->first();

        $status_data                         = array('status_id' => $request->input('status_id'), 'status' => $status_status->status_type, 'assigned_id' => $request->input('assigned_to'));
        $status_affectedRows                 = Valuation::where('id', $valuation_id)->update($status_data);


        //savevaluationcustomer
        $client[] = $request->all([
            'client_id', 'client_company_name', 'client_first_name', 'client_last_name', 'client_phone', 'client_address', 'client_city', 'client_region',
            'client_country', 'client_email', 'client_parish'
        ]);

        $client_data                         = array('client' => json_encode($client), 'client_id' => $request->input('client_id'));
        $client_affectedRows                 = Valuation::where('id', $valuation_id)->update($client_data);

        // save valuationappraiser

        $appraiser[] = $request->all(['appraiser_id', 'appraiser_company_name', 'appraiser_first_name', 'appraiser_last_name', 'appraiser_phone', 'appraiser_address', 'appraiser_city', 'appraiser_country', 'appraiser_region', 'appraiser_email', 'appraiser_parish']);

        $appraiser_data                         = array('appraiser' => json_encode($appraiser), 'appraiser_id' => $request->input('appraiser_id'));
        $appraiser_affectedRows                 = Valuation::where('id', $valuation_id)->update($appraiser_data);


        //save valuationsupervisor
        $supervisor[] = $request->all(['supervisor_id', 'supervisor_company_name', 'supervisor_first_name', 'supervisor_last_name', 'supervisor_phone', 'supervisor_address', 'supervisor_city', 'supervisor_country', 'supervisor_region', 'supervisor_email', 'supervisor_parish']);

        $super_data                         = array('supervisor' => json_encode($supervisor), 'supervisor_id' => $request->input('supervisor_id'));
        $super_affectedRows                 = Valuation::where('id', $valuation_id)->update($super_data);

        //save valuationapplicat
        $applicant[] = $request->all(['applicant_id1', 'applicant_first_name', 'applicant_last_name', 'applicant_company_name', 'applicant_phone', 'applicant_address', 'applicant_city', 'applicant_region', 'applicant_country', 'applicant_email', 'applicant_parish']);

        $applicant_data                         = array('applicant' => json_encode($applicant), 'applicant_id' => $request->input('applicant_id1'));
        $affectedRows                 = Valuation::where('id', $valuation_id)->update($applicant_data);


        // view2() copied here

        $features_subgrp = Options::join('re_features_option_groups', 're_features.re_feature_option_group_id', '=', 're_features_option_groups.id')
            ->select('re_features.*', 're_features_option_groups.name as option_name', 're_features_option_groups.mandatory', 're_features_option_groups.multiselect_integer', 're_features_option_groups.type')
            ->where('re_features.status', 'published')
            ->where('re_features.active', 1)
            ->where('re_features_option_groups.is_main_group', 0)
            ->where('re_features_option_groups.table_name1', 'valuations')
            ->orWhere('re_features_option_groups.table_name2', 'valuations')
            ->get();

        $contact_categories = Options::join('re_features_option_groups', 're_features.re_feature_option_group_id', '=', 're_features_option_groups.id')
            ->select('re_features.*', 're_features_option_groups.name as option_name', 're_features_option_groups.mandatory', 're_features_option_groups.multiselect_integer', 're_features_option_groups.type')
            ->where('re_features.status', 'published')
            ->where('re_features.active', 1)
            ->where('re_features_option_groups.is_main_group', 0)
            ->where('re_features_option_groups.name', 'Contacts-Category')
            ->get();

        $valuations  = DB::table('valuations')->where('id', $valuation_id)->first();
        $status      = Status::where('table_name', '!=', 're_properties')->where('active_yn', 1)->get();

        $cities           =  City::all();
        if ($valuations->property != "NULL") {
            $property = json_decode($valuations->property);

        }
        if ($valuations->neighbourhood != "NULL") {
            $neighbourhood = json_decode($valuations->neighbourhood);
        }
        if ($valuations->land != "NULL") {
            $land = json_decode($valuations->land);
        }
        if ($valuations->improvements != "NULL") {
            $improvements = json_decode($valuations->improvements);
        }
        if ($valuations->supervisor != "NULL") {
            $supervisor = json_decode($valuations->supervisor);
        }
        return view('valuations.valuation_requests.valuations_second', [
            'valuation'          => Valuation::findOrFail($valuation_id),
            'appraisers'         => User::get()->where('status', 'Active'),
            'features_subgrp'    => $features_subgrp,
            'countries'         =>  Country::get(),
            'cities'             => City::get(),
            'category'           => Category::get(),
            'contacts'           => CrmContacts::all(),
            'contact_categories' => $contact_categories,
            'property' => $property,
            'address' => $valuations->legal_decription,
            'reference'=>$valuations->title_reference,
            'neighbourhood' => $neighbourhood,
            'land' => $land,
            'improvements' => $improvements,
            'status'       => $status,
            'users'        => User::all(),
            'supervisor'   => $supervisor

        ]);
    }

    // public function saveValuationCustomer(Request $request)

    // {

    //     $client[] = $request->all([
    //         'client_id', 'client_company_name', 'client_first_name', 'client_last_name', 'client_phone', 'client_address', 'client_city', 'client_region',
    //         'client_country', 'client_email', 'client_parish'
    //     ]);
    //     $valuation_id                 = $request->input('valuation_id');
    //     $data                         = array('client' => json_encode($client), 'client_id' => $request->input('client_id'));
    //     $affectedRows                 = Valuation::where('id', $valuation_id)->update($data);
    //     if ($affectedRows) {
    //         return redirect('valuations/' . $valuation_id . '/modify#client-details')->withSuccess(__('Successfully Updated Client Data.'));
    //     } else {
    //         return redirect('valuations/' . $valuation_id . '/modify#client-details')->withErrors(__('Error While Uploading  Data.'));
    //     }
    // }
    // public function saveValuationStatus(Request $request)

    // {


    //     $valuation_id                 = $request->input('valuation_id');
    //     $status                       = Status::where('id', $request->input('status_id'))->where('active_yn', 1)->first();

    //     $data                         = array('status_id' => $request->input('status_id'), 'status' => $status->status_type, 'assigned_id' => $request->input('assigned_to'));
    //     $affectedRows                 = Valuation::where('id', $valuation_id)->update($data);
    //     if ($affectedRows) {
    //         return redirect('valuations/' . $valuation_id . '/modify')->withSuccess(__('Successfully Updated  Data.'));
    //     } else {
    //         return redirect('valuations/' . $valuation_id . '/modify')->withErrors(__('Error While Uploading  Data.'));
    //     }
    // }
    // public function saveValuationAppraiser(Request $request)

    // {

    //     $appraiser[] = $request->all(['appraiser_id', 'appraiser_company_name', 'appraiser_first_name', 'appraiser_last_name', 'appraiser_phone', 'appraiser_address', 'appraiser_city', 'appraiser_country', 'appraiser_region', 'appraiser_email', 'appraiser_parish']);
    //     $valuation_id                 = $request->input('valuation_id');
    //     $data                         = array('appraiser' => json_encode($appraiser), 'appraiser_id' => $request->input('appraiser_id'));
    //     $affectedRows                 = Valuation::where('id', $valuation_id)->update($data);
    //     if ($affectedRows) {
    //         return redirect('valuations/' . $valuation_id . '/modify#appraiser-details')->withSuccess(__('Successfully Updated Appraiser Data.'));
    //     } else {
    //         return redirect('valuations/' . $valuation_id . '/modify#appraiser-details')->withErrors(__('Error While Uploading  Data.'));
    //     }
    // }
    // public function saveValuationSupervisor(Request $request)
    // {
    //     $supervisor[] = $request->all(['supervisor_id', 'supervisor_company_name', 'supervisor_first_name', 'supervisor_last_name', 'supervisor_phone', 'supervisor_address', 'supervisor_city', 'supervisor_country', 'supervisor_region', 'supervisor_email', 'supervisor_parish']);
    //     $valuation_id                 = $request->input('valuation_id');
    //     $data                         = array('supervisor' => json_encode($supervisor), 'supervisor_id' => $request->input('supervisor_id'));
    //     $affectedRows                 = Valuation::where('id', $valuation_id)->update($data);
    //     if ($affectedRows) {
    //         return redirect('valuations/' . $valuation_id . '/modify#supervisor-details')->withSuccess(__('Successfully Updated  Data.'));
    //     } else {
    //         return redirect('valuations/' . $valuation_id . '/modify#supervisor-details')->withErrors(__('Error While Uploading  Data.'));
    //     }
    // }
    // public function saveValuationApplicants(Request $request)

    // {

    //     $applicant[] = $request->all(['applicant_id1', 'applicant_first_name', 'applicant_last_name', 'applicant_company_name', 'applicant_phone', 'applicant_address', 'applicant_city', 'applicant_region', 'applicant_country', 'applicant_email', 'applicant_parish']);
    //     $valuation_id                 = $request->input('valuation_id');
    //     $data                         = array('applicant' => json_encode($applicant), 'applicant_id' => $request->input('applicant_id1'));
    //     $affectedRows                 = Valuation::where('id', $valuation_id)->update($data);
    //     if ($affectedRows) {
    //         return redirect('valuations/' . $valuation_id . '/modify#applicant-details')->withSuccess(__('Successfully Updated Applicant Data.'));
    //     } else {
    //         return redirect('valuations/' . $valuation_id . '/modify#applicant-details')->withErrors(__('Error while updating Applicant Data.'));
    //     }
    // }
    public function saveValuationProperties(Request $request)

    {
        $purpose_of_appraisel = [];
        $property            = [];
        $property            = $request->all(['property_city', 'property_parish', 'property_region', 'property_county', 'property_district', 'property_latitude', 'property_longitude', 'property_cadastral_no', 'property_house_no', 'property_apartment_no', 'property_no', 'property_block_no', 'property_parcel', 'property_volume', 'property_folio', 'caveat_property_title', 'subject_of_interest', 'property_parish']);

        if ($request->has('purpose_of_appraisal')) {
            $purpose_of_appraisal = $request->input('purpose_of_appraisal');

            for ($j = 0; $j < count($purpose_of_appraisal); $j++) {
                $purpose_of_appraisal_value = $this->getFeaturNameByID($purpose_of_appraisal[$j]);
                if ($purpose_of_appraisal_value != 'Others') {
                    $property['purpose_of_appraisal'][$j]['id']                    = $purpose_of_appraisal[$j];
                    $property['purpose_of_appraisal'][$j]['value']                 = $this->getFeaturNameByID($purpose_of_appraisal[$j]);
                } else {
                    $property['purpose_of_appraisal'][$j]['id']                        = $purpose_of_appraisal[$j];
                    $property['purpose_of_appraisal'][$j][$purpose_of_appraisal_value] = $request->input('purpose_of_appraisal_others');
                }
            }
        }
        if ($request->has('property_right_appraisel')) {
            $property_right_appraisel = $request->input('property_right_appraisel');
            for ($k = 0; $k < count($property_right_appraisel); $k++) {

                $property['property_right_appraisel'][$k]['id']                    = $property_right_appraisel[$k];
                $property['property_right_appraisel'][$k]['value']                 = $this->getFeaturNameByID($property_right_appraisel[$k]);
            }
        }
        if ($request->has('intended_use_of_appraisal')) {
            $intended_use_of_appraisal = $request->input('intended_use_of_appraisal');

            for ($m = 0; $m < count($intended_use_of_appraisal); $m++) {
                $intended_use_of_appraisal_value    = $this->getFeaturNameByID($intended_use_of_appraisal[$m]);
                if ($intended_use_of_appraisal_value != 'Other') {
                    $property['intended_use_of_appraisal'][$m]['id']                    = $intended_use_of_appraisal[$m];
                    $property['intended_use_of_appraisal'][$m]['value']                 = $this->getFeaturNameByID($intended_use_of_appraisal[$m]);
                } else {
                    $property['intended_use_of_appraisal'][$m]['id']                             = $intended_use_of_appraisal[$m];
                    $property['intended_use_of_appraisal'][$m][$intended_use_of_appraisal_value] = $request->input('intended_users');
                }
            }
        }


        if ($request->input('requested_by') != '') {
            $requested_by_value = $this->getFeaturNameByID($request->input('requested_by'));

            if ($requested_by_value != 'Clients Above') {
                $property['requested_by']['id']    = $request->input('requested_by');
                $property['requested_by']['value'] = $this->getFeaturNameByID($request->input('requested_by'));
            } else {
                $property['requested_by']['id']                 = $request->input('requested_by');
                $property['requested_by']['clients_above']      = $request->input('intended_users_for_request');
            }
        }

        if ($request->has('appraisel_market_value')) {
            $appraisel_market_value = $request->input('appraisel_market_value');
            for ($n = 0; $n < count($appraisel_market_value); $n++) {

                $property['appraisel_market_value'][$n]['id']                    = $appraisel_market_value[$n];
                $property['appraisel_market_value'][$n]['value']                 = $this->getFeaturNameByID($appraisel_market_value[$n]);
            }
        }

        if ($request->has('highest_and_best_use_property')) {
            $highest_and_best_use_property = $request->input('highest_and_best_use_property');
            for ($o = 0; $o < count($highest_and_best_use_property); $o++) {
                $highest_and_best_use_property_value    = $this->getFeaturNameByID($highest_and_best_use_property[$o]);
                if ($highest_and_best_use_property_value != 'Others') {
                    $property['highest_and_best_use_property'][$o]['id']                    = $highest_and_best_use_property[$o];
                    $property['highest_and_best_use_property'][$o]['value']                 = $this->getFeaturNameByID($highest_and_best_use_property[$o]);
                } else {
                    $property['highest_and_best_use_property'][$o]['id']                                 = $highest_and_best_use_property[$o];
                    $property['highest_and_best_use_property'][$o][$highest_and_best_use_property_value] = $request->input('highest_and_best_use_property_others');
                }
            }
        }

        $existing_use                 = $request->input('existing_use');
        $occupied_by                  = $request->input('occupied_by');
        $legal_description            = $request->input('legal_description');
        $title_reference              = $request->input('title_reference');
        $valuation_id                 = $request->input('valuation_id');
        $property_details_comments    = $request->input('property_details_comments');
        $data                         = array(
            'property'         => json_encode($property),
            'legal_decription' => $legal_description,
            'title_reference' => $title_reference,
            'existing_use'    => $existing_use,
            'occupied_by'     => $occupied_by,
            'gmap_address'     =>  $request->input('gmap_address'),
            'comment_property_details' => $property_details_comments
        );

        $affectedRows                 = Valuation::where('id', $valuation_id)->update($data);
        if ($affectedRows) {
            return redirect('valuations/' . $valuation_id . '/detailsmodify#property-details')->withSuccess(__('Successfully Updated Property Data.'));
        } else {
            return redirect('valuations/' . $valuation_id . '/detailsmodify#property-details')->withErrors(__('Error while updating Property Data.'));
        }
    }
    public function saveValuationNeighbourhood(Request $request)

    {

        $neighbourhood            = [];
        $neighbourhood            = $request->all(['adverser_influences', 'present_land_of_use_1family', 'present_land_of_use_2family', 'present_land_of_use_multifamily', 'present_land_of_use_na', 'property_age_range_from', 'property_age_range_to', 'property_price_rage_from', 'property_price_rage_to', 'neighbourhood_rating']);

        if ($request->has('nature_of_district')) {
            $nature_of_district_others = $request->input('nature_of_district');
            for ($o = 0; $o < count($nature_of_district_others); $o++) {
                $nature_of_district_others_value    = $this->getFeaturNameByID($nature_of_district_others[$o]);
                if ($nature_of_district_others_value != 'Other') {
                    $neighbourhood['nature_of_district'][$o]['id']                    = $nature_of_district_others[$o];
                    $neighbourhood['nature_of_district'][$o]['value']                 = $this->getFeaturNameByID($nature_of_district_others[$o]);
                } else {
                    $neighbourhood['nature_of_district'][$o]['id']                                 = $nature_of_district_others[$o];
                    $neighbourhood['nature_of_district'][$o][$nature_of_district_others_value]     = $request->input('nature_of_district_others');
                }
            }
        }
        if ($request->has('trend_of_district')) {
            $trend_of_district = $request->input('trend_of_district');
            for ($j = 0; $j < count($trend_of_district); $j++) {
                $trend_of_district_others_value    = $this->getFeaturNameByID($trend_of_district[$j]);
                if ($trend_of_district_others_value != 'Other') {
                    $neighbourhood['trend_of_district'][$j]['id']                    = $trend_of_district[$j];
                    $neighbourhood['trend_of_district'][$j]['value']                 = $this->getFeaturNameByID($trend_of_district[$j]);
                } else {
                    $neighbourhood['trend_of_district'][$j]['id']                                 = $trend_of_district[$j];
                    $neighbourhood['trend_of_district'][$j][$trend_of_district_others_value]      = $request->input('trend_of_district_others');
                }
            }
        }

        if ($request->has('built_up')) {
            $built_up = $request->input('built_up');
            for ($k = 0; $k < count($built_up); $k++) {
                $built_up_others_value    = $this->getFeaturNameByID($built_up[$k]);
                if ($built_up_others_value != 'Other') {
                    $neighbourhood['built_up'][$k]['id']                    = $built_up[$k];
                    $neighbourhood['built_up'][$k]['value']                 = $this->getFeaturNameByID($built_up[$k]);
                } else {
                    $neighbourhood['built_up'][$k]['id']                                 = $built_up[$k];
                    $neighbourhood['built_up'][$k][$built_up_others_value]               = $request->input('built_up_others');
                }
            }
        }

        if ($request->has('confirmity_age') != '') {
            $confirmity_age = $request->input('confirmity_age');
            for ($l = 0; $l < count($confirmity_age); $l++) {
                $confirmity_age_value = $this->getFeaturNameByID($confirmity_age[$l]);
                if ($confirmity_age_value != 'Other') {
                    $neighbourhood['confirmity_age'][$l]['id']    = $confirmity_age[$l];
                    $neighbourhood['confirmity_age'][$l]['value'] = $this->getFeaturNameByID($confirmity_age[$l]);
                } else {
                    $neighbourhood['confirmity_age'][$l]['id']                  = $confirmity_age[$l];
                    $neighbourhood['confirmity_age'][$l][$confirmity_age_value] = $request->input('age_others');
                }
            }
        }

        if ($request->has('confirmity_condition') != '') {
            $confirmity_condition = $request->input('confirmity_condition');
            for ($n = 0; $n < count($confirmity_condition); $n++) {
                $confirmity_condition_value = $this->getFeaturNameByID($confirmity_condition[$n]);
                if ($confirmity_condition_value != 'Other') {
                    $neighbourhood['confirmity_condition'][$n]['id']    = $confirmity_condition[$n];
                    $neighbourhood['confirmity_condition'][$n]['value'] = $this->getFeaturNameByID($confirmity_condition[$n]);
                } else {
                    $neighbourhood['confirmity_condition'][$n]['id']                        = $confirmity_condition[$n];
                    $neighbourhood['confirmity_condition'][$n][$confirmity_condition_value] = $request->input('confirmity_condition_others');
                }
            }
        }

        if ($request->has('confirmity_size') != '') {
            $confirmity_size = $request->input('confirmity_size');
            for ($j = 0; $j < count($confirmity_size); $j++) {
                $confirmity_size_value = $this->getFeaturNameByID($confirmity_size[$j]);
                if ($confirmity_size_value != 'Other') {
                    $neighbourhood['confirmity_size'][$j]['id']    = $confirmity_size[$j];
                    $neighbourhood['confirmity_size'][$j]['value'] = $this->getFeaturNameByID($confirmity_size[$j]);
                } else {
                    $neighbourhood['confirmity_size'][$j]['id']                        = $confirmity_size[$j];
                    $neighbourhood['confirmity_size'][$j][$confirmity_size_value]      = $request->input('confirmity_size_others');
                }
            }
        }
        if ($request->has('land_use_change') != '') {
            $land_use_change = $request->input('land_use_change');
            for ($p = 0; $p < count($land_use_change); $p++) {

                $neighbourhood['land_use_change'][$p]['id']                        = $land_use_change[$p];
                $neighbourhood['land_use_change'][$p]['value']                     = $this->getFeaturNameByID($land_use_change[$p]);
            }
        }
        if ($request->has('market_overview_supply') != '') {
            $market_overview_supply = $request->input('market_overview_supply');
            for ($q = 0; $q < count($market_overview_supply); $q++) {

                $neighbourhood['market_overview_supply'][$q]['id']                        = $market_overview_supply[$q];
                $neighbourhood['market_overview_supply'][$q]['value']                     = $this->getFeaturNameByID($market_overview_supply[$q]);
            }
        }

        if ($request->has('market_overview_demand') != '') {
            $market_overview_demand = $request->input('market_overview_demand');
            for ($r = 0; $r < count($market_overview_demand); $r++) {

                $neighbourhood['market_overview_demand'][$r]['id']                        = $market_overview_demand[$r];
                $neighbourhood['market_overview_demand'][$r]['value']                     = $this->getFeaturNameByID($market_overview_demand[$r]);
            }
        }
        if ($request->has('price_of_trends') != '') {
            $price_of_trends = $request->input('price_of_trends');
            for ($s = 0; $s < count($price_of_trends); $s++) {

                $neighbourhood['price_of_trends'][$s]['id']                        = $price_of_trends[$s];
                $neighbourhood['price_of_trends'][$s]['value']                     = $this->getFeaturNameByID($price_of_trends[$s]);
            }
        }
        if ($request->has('predominant_occupancy') != '') {
            $predominant_occupancy = $request->input('predominant_occupancy');
            for ($t = 0; $t < count($predominant_occupancy); $t++) {

                $neighbourhood['predominant_occupancy'][$t]['id']                        = $predominant_occupancy[$t];
                $neighbourhood['predominant_occupancy'][$t]['value']                     = $this->getFeaturNameByID($predominant_occupancy[$t]);
            }
        }


        $neighbourhood['distance_to']['primary_school']['value']    = $request->input('distance_to_primary_school');
        $neighbourhood['distance_to']['primary_school']['unit']     = $request->input('distance_to_primary_school_unit');

        $neighbourhood['distance_to']['secondary_school']['value']    = $request->input('distance_to_secondary_school');
        $neighbourhood['distance_to']['secondary_school']['unit']     = $request->input('distance_to_secondary_school_unit');

        $neighbourhood['distance_to']['public_transportation']['value'] = $request->input('public_transportation');
        $neighbourhood['distance_to']['public_transportation']['unit'] = $request->input('public_transportation_unit');

        $neighbourhood['distance_to']['shopping_facilities']['value']  = $request->input('shopping_facilities');
        $neighbourhood['distance_to']['shopping_facilities']['unit']  = $request->input('shopping_facilities_unit');
        $valuation_id                 = $request->input('valuation_id');
        $comments_neighbourhood       = $request->input('comments_on_neighbouhood');
        $data                         = array(
            'neighbourhood'         => json_encode($neighbourhood),
            'comment_neighbourhood' => $comments_neighbourhood
        );
        $affectedRows                 = Valuation::where('id', $valuation_id)->update($data);
        if ($affectedRows) {
            return redirect('valuations/' . $valuation_id . '/detailsmodify#neighbourhood-details')->withSuccess(__('Successfully Updated Neighbourhood Data.'));
        } else {
            return redirect('valuations/' . $valuation_id . '/detailsmodify#neighbourhood-details')->withErrors(__('Error while updating Neighbourhood Data.'));
        }
    }
    public function saveValuationland(Request $request)savevaluationsecondpage

    {
        $valuation_id = (int) $request->input('valuation_id');
        $existingLandJson = Valuation::where('id', $valuation_id)->value('land');
        $existingLand = ($existingLandJson && $existingLandJson !== 'NULL')
            ? json_decode($existingLandJson, true)
            : [];
        if (! is_array($existingLand)) {
            $existingLand = [];
        }

        $land            = [];
        $land            = $request->all(['land_tax_plot_financial_year', 'land_tax_plot_site_value', 'land_tax_plot_improved_value', 'land_tax_plot_implied_bidg_value', 'land_tax_plot_annual_land_tax', 'source', 'zoning_compliance', 'configuration', 'current_zoning']);
        $land['land_tax_plot_financial_year'] = str_replace(',', '', $land['land_tax_plot_financial_year']);
        $land['land_tax_plot_site_value'] = str_replace(',', '', $land['land_tax_plot_site_value']);
        $land['land_tax_plot_improved_value'] = str_replace(',', '', $land['land_tax_plot_improved_value']);
        $land['land_tax_plot_implied_bidg_value'] = str_replace(',', '', $land['land_tax_plot_implied_bidg_value']);
        $land['land_tax_plot_annual_land_tax'] = str_replace(',', '', $land['land_tax_plot_annual_land_tax']);
        $land['land_site'] = $this->buildLandSiteFromRequest($request, $existingLand);

        if ($request->has('parking')) {
            $parking = $request->input('parking');
            for ($d = 0; $d < count($parking); $d++) {
                $parking_value = $this->getFeaturNameByID($parking[$d]);
                if ($parking_value != 'Other') {
                    $land['parking'][$d]['id']    = $parking[$d];
                    $land['parking'][$d]['value'] = $this->getFeaturNameByID($parking[$d]);
                } else {
                    $land['parking'][$d]['id']           = $parking[$d];
                    $land['parking'][$d][$parking_value] = $request->input('parking_others');
                }
            }
        }
        if ($request->has('easements')) {
            $easements = $request->input('easements');
            for ($d = 0; $d < count($easements); $d++) {
                $easements_value = $this->getFeaturNameByID($easements[$d]);
                if ($easements_value != 'Other') {
                    $land['easements'][$d]['id']    = $easements[$d];
                    $land['easements'][$d]['value'] = $this->getFeaturNameByID($easements[$d]);
                } else {
                    $land['easements'][$d]['id']           = $easements[$d];
                    $land['easements'][$d][$easements_value] = $request->input('easement_others');
                }
            }
        }

        if ($request->has('surface')) {
            $surface = $request->input('surface');
            for ($i = 0; $i < count($surface); $i++) {
                $surface_value = $this->getFeaturNameByID($surface[$i]);
                if ($surface_value != 'Other') {
                    $land['surface'][$i]['id']    = $surface[$i];
                    $land['surface'][$i]['value'] = $this->getFeaturNameByID($surface[$i]);
                } else {
                    $land['surface'][$i]['id']           = $surface[$i];
                    $land['surface'][$i][$surface_value] = $request->input('surface_others');
                }
            }
        }

        if ($request->has('land_data_source')) {
            $land_data_source = $request->input('land_data_source');
            for ($c = 0; $c < count($land_data_source); $c++) {


                $land['land_data_source'][$c]['id']    = $land_data_source[$c];
                $land['land_data_source'][$c]['value'] = $this->getFeaturNameByID($land_data_source[$c]);
            }
        }
        if ($request->has('improvement_type')) {
            $improvement_type = $request->input('improvement_type');
            for ($w = 0; $w < count($improvement_type); $w++) {


                $land['improvement_type'][$w]['id']    = $improvement_type[$w];
                $land['improvement_type'][$w]['value'] = $this->getFeaturNameByID($improvement_type[$w]);
            }
        }
        if ($request->has('typography')) {
            $typography = $request->input('typography');
            for ($s = 0; $s < count($typography); $s++) {


                $land['typography'][$s]['id']    = $typography[$s];
                $land['typography'][$s]['value'] = $this->getFeaturNameByID($typography[$s]);
            }
        }
        if ($request->has('landscaping')) {
            $landscaping = $request->input('landscaping');
            for ($t = 0; $t < count($landscaping); $t++) {

                $landscape_value = $this->getFeaturNameByID($landscaping[$t]);
                if ($landscape_value != 'Other') {
                    $land['landscaping'][$t]['id'] = $landscaping[$t];
                    $land['landscaping'][$t]['value'] = $landscape_value;
                } else {
                    $land['landscaping'][$t]['id'] = $landscaping[$t];
                    $land['landscaping'][$t][$landscape_value] = $request->input('landscaping_comments');
                }
            }
        }
        if ($request->has('curb_appeal')) {
            $curb_appeal = $request->input('curb_appeal');
            for ($p = 0; $p < count($curb_appeal); $p++) {


                $land['curb_appeal'][$p]['id']    = $curb_appeal[$p];
                $land['curb_appeal'][$p]['value'] = $this->getFeaturNameByID($curb_appeal[$p]);
            }
        }
        if ($request->has('zoning')) {
            $zoning = $request->input('zoning');
            for ($tt = 0; $tt < count($zoning); $tt++) {


                $land['zoning'][$tt]['id']    = $zoning[$tt];
                $land['zoning'][$tt]['value'] = $this->getFeaturNameByID($zoning[$tt]);
            }
        }
        if ($request->has('utilities')) {
            $utilities = $request->input('utilities');
            for ($i = 0; $i < count($utilities); $i++) {
                $utility_value = $this->getFeaturNameByID($utilities[$i]);
                if ($utility_value != 'Other') {
                    $land['utilities'][$i]['id']    = $utilities[$i];
                    $land['utilities'][$i]['value'] = $this->getFeaturNameByID($utilities[$i]);
                } else {
                    $land['utilities'][$i]['id']           = $utilities[$i];
                    $land['utilities'][$i][$utility_value] = $request->input('utilities_others');
                }
            }
        }
        if ($request->has('features')) {
            $features = $request->input('features');
            for ($i = 0; $i < count($features); $i++) {
                $features_value = $this->getFeaturNameByID($features[$i]);
                if ($features_value != 'Other') {
                    $land['features'][$i]['id']    = $features[$i];
                    $land['features'][$i]['value'] = $this->getFeaturNameByID($features[$i]);
                } else {
                    $land['features'][$i]['id']           = $features[$i];
                    $land['features'][$i][$features_value] = $request->input('features_others');
                }
            }
        }

        if ($request->has('driveaway')) {
            $driveaway = $request->input('driveaway');
            for ($i = 0; $i < count($driveaway); $i++) {
                $driveaway_value = $this->getFeaturNameByID($driveaway[$i]);
                if ($driveaway_value != 'Other') {
                    $land['driveaway'][$i]['id']    = $driveaway[$i];
                    $land['driveaway'][$i]['value'] = $this->getFeaturNameByID($driveaway[$i]);
                } else {
                    $land['driveaway'][$i]['id']           = $driveaway[$i];
                    $land['driveaway'][$i][$driveaway_value] = $request->input('driveaway_others');
                }
            }
        }
        $valuation_id                 = $request->input('valuation_id');
        $comments_land                = $request->input('comments_on_land');
        $environmental_matters        = $request->input('environmental_matters');
        $contamination_materials      = $request->input('contamination_materials');
        $src_of_info                  = $request->input('src_of_info');
        $data                         = array(
            'land'         => json_encode($land),
            'environmental_matters' => $environmental_matters,
            'hazardous_materials'   => $contamination_materials,
            'src_of_info'           => $src_of_info,
            'comment_land' => $comments_land
        );
        $affectedRows                 = Valuation::where('id', $valuation_id)->update($data);
        if ($affectedRows) {
            return redirect('valuations/' . $valuation_id . '/detailsmodify#land-details')->withSuccess(__('Successfully Updated  Data.'));
        } else {
            return redirect('valuations/' . $valuation_id . '/detailsmodify#land-details')->withErrors(__('Error while updating  Data.'));
        }
    }
    public function saveValuationImprovements(Request $request)

    {
        $improvements            = [];
        $improvements            = $request->all(['construction_complete', 'heldback_recommended', 'estimate_year_built', 'effective_age', 'remaining_economic_life', 'overal_interior_condition', 'carport_no_of_cars', 'driveaway_no_of_cars', 'source']);
        if ($request->has('plumbing_lines')) {
            $plumbing_lines = $request->input('plumbing_lines');
            for ($i = 0; $i < count($plumbing_lines); $i++) {
                $plumbing_lines_value = $this->getFeaturNameByID($plumbing_lines[$i]);
                if ($plumbing_lines_value != 'Other') {
                    $improvements['plumbing_lines'][$i]['id']    = $plumbing_lines[$i];
                    $improvements['plumbing_lines'][$i]['value'] = $this->getFeaturNameByID($plumbing_lines[$i]);
                } else {
                    $improvements['plumbing_lines'][$i]['id']                   = $plumbing_lines[$i];
                    $improvements['plumbing_lines'][$i][$plumbing_lines_value] = $request->input('plumbing_lines_others');
                }
            }
        }



        if ($request->input('electrical') != '') {
            $electrical_value    = $this->getFeaturNameByID($request->input('electrical'));
            if ($electrical_value != 'Other') {
                $improvements['electrical']['id']    = $request->input('electrical');
                $improvements['electrical']['value'] = $this->getFeaturNameByID($request->input('electrical'));
                $improvements['electrical']['amps']  = $request->input('electrical_amps');
                $improvements['electrical']['comments']  = $request->input('electrical_others');
            } else {
                $improvements['electrical']['id']                         = $request->input('electrical');
                $improvements['electrical'][$electrical_value]            = $request->input('electrical_others');
            }
        }
        if ($request->input('property_type') != '') {
            $improvements['property_type']['id']    = $request->input('property_type');
            $improvements['property_type']['value'] = $this->getFeaturNameByID($request->input('property_type'));
        }
        if ($request->input('building_type') != '') {
            $improvements['building_type']['id']    = $request->input('building_type');
            $improvements['building_type']['value'] = $this->getFeaturNameByID($request->input('building_type'));
        }
        if ($request->input('design_style') != '') {
            $improvements['design_style']['id']    = $request->input('design_style');
            $improvements['design_style']['value'] = $this->getFeaturNameByID($request->input('design_style'));
        }
        if ($request->input('basement_type') != '') {
            $improvements['basement_type']['id']    = $request->input('basement_type');
            $improvements['basement_type']['value'] = $this->getFeaturNameByID($request->input('basement_type'));
        }
        if ($request->input('basement_area') != '') {
            $improvements['basement_area']['id']    = $request->input('basement_area');
            $improvements['basement_area']['value'] = $this->getFeaturNameByID($request->input('basement_area'));
        }
        // if($request->input('windows')!='') {
        //     $improvements['windows']['id']    = $request->input('windows');
        //     $improvements['windows']['value'] = $this->getFeaturNameByID($request->input('windows'));
        // }
        if ($request->input('roofing') != '') {

            $improvements['roofing_condition']['condition'] = $request->input('roofing_condition');
        }
        if ($request->input('exterior_finish') != '') {
            $improvements['exterior_finish']['id']    = $request->input('exterior_finish');
            $improvements['exterior_finish']['value'] = $this->getFeaturNameByID($request->input('exterior_finish'));
            $improvements['exterior_finish']['condition'] = $request->input('exterior_finish_condition');
        }
        if ($request->input('closets') != '') {
            $improvements['closets']['id']    = $request->input('closets');
            $improvements['closets']['value'] = $this->getFeaturNameByID($request->input('closets'));
        }
        if ($request->input('floor_plan') != '') {
            $improvements['floor_plan']['id']         = $request->input('floor_plan');
            $improvements['floor_plan']['value']      = $this->getFeaturNameByID($request->input('floor_plan'));
        }

        if ($request->has('insulation')) {
            $insulation = $request->input('insulation');
            for ($k = 0; $k < count($insulation); $k++) {


                $improvements['insulation'][$k]['id']    = $insulation[$k];
                $improvements['insulation'][$k]['value'] = $this->getFeaturNameByID($insulation[$k]);
            }
        }
        if ($request->has('flooring')) {
            $flooring = $request->input('flooring');
            for ($i = 0; $i < count($flooring); $i++) {
                $flooring_value = $this->getFeaturNameByID($flooring[$i]);
                if ($flooring_value != 'Other') {
                    $improvements['flooring'][$i]['id']    = $flooring[$i];
                    $improvements['flooring'][$i]['value'] = $this->getFeaturNameByID($flooring[$i]);
                } else {
                    $improvements['flooring'][$i]['id']                   = $flooring[$i];
                    $improvements['flooring'][$i][$flooring_value] = $request->input('flooring_others');
                }
            }
        }


        if ($request->has('foundation_walls')) {
            $foundation_walls = $request->input('foundation_walls');
            for ($i = 0; $i < count($foundation_walls); $i++) {
                $foundation_walls_value = $this->getFeaturNameByID($foundation_walls[$i]);
                if ($foundation_walls_value != 'Other') {
                    $improvements['foundation_walls'][$i]['id']    = $foundation_walls[$i];
                    $improvements['foundation_walls'][$i]['value'] = $this->getFeaturNameByID($foundation_walls[$i]);
                } else {
                    $improvements['foundation_walls'][$i]['id']                   = $foundation_walls[$i];
                    $improvements['foundation_walls'][$i][$foundation_walls_value] = $request->input('foundation_walls_other');
                }
            }
        }
        if ($request->has('water_heater')) {
            $water_heater = $request->input('water_heater');
            for ($j = 0; $j < count($water_heater); $j++) {
                $water_heater_value = $this->getFeaturNameByID($water_heater[$j]);
                if ($water_heater_value != 'Others') {
                    $improvements['water_heater'][$j]['id']                    = $water_heater[$j];
                    $improvements['water_heater'][$j]['value']                 = $this->getFeaturNameByID($water_heater[$j]);
                    $improvements['water_heater'][$j]['water_heater_capacity'] = $request->input('water_heater_capacity');
                } else {
                    $improvements['water_heater'][$j]['id']                = $water_heater[$j];
                    $improvements['water_heater'][$j][$water_heater_value] = $request->input('water_heater_others');
                }
            }
        }

        if ($request->has('heating_or_cooling_system')) {
            $heating_or_cooling_system = $request->input('heating_or_cooling_system');
            for ($j = 0; $j < count($heating_or_cooling_system); $j++) {
                $heating_or_cooling_others = $this->getFeaturNameByID($heating_or_cooling_system[$j]);
                if ($heating_or_cooling_others != 'Other') {
                    $improvements['heating_or_cooling_system'][$j]['id']                    = $heating_or_cooling_system[$j];
                    $improvements['heating_or_cooling_system'][$j]['value']                 = $this->getFeaturNameByID($heating_or_cooling_system[$j]);
                    $improvements['heating_or_cooling_system'][$j]['fuel_type']             = $request->input('fuel_type');
                } else {
                    $improvements['heating_or_cooling_system'][$j]['id']                       = $heating_or_cooling_system[$j];
                    $improvements['heating_or_cooling_system'][$j][$heating_or_cooling_others] = $request->input('heating_or_cooling_others');
                }
            }
        }

        if ($request->has('renewable_energy_source')) {
            $renewable_energy_source_others = $request->input('renewable_energy_source');
            for ($i = 0; $i < count($renewable_energy_source_others); $i++) {
                $renewable_energy_source_others_value = $this->getFeaturNameByID($renewable_energy_source_others[$i]);
                if ($renewable_energy_source_others_value != 'Other') {
                    $improvements['renewable_energy_source'][$i]['id']    = $renewable_energy_source_others[$i];
                    $improvements['renewable_energy_source'][$i]['value'] = $this->getFeaturNameByID($renewable_energy_source_others[$i]);
                } else {
                    $improvements['renewable_energy_source'][$i]['id']                   = $renewable_energy_source_others[$i];
                    $improvements['renewable_energy_source'][$i][$renewable_energy_source_others_value] = $request->input('renewable_energy_source_others');
                }
            }
        }


        if ($request->has('built_in_extras')) {
            $built_in_extras = $request->input('built_in_extras');
            for ($j = 0; $j < count($built_in_extras); $j++) {
                $built_in_extras_value = $this->getFeaturNameByID($built_in_extras[$j]);
                if ($built_in_extras_value != 'Other') {
                    $improvements['built_in_extras'][$j]['id']                    = $built_in_extras[$j];
                    $improvements['built_in_extras'][$j]['value']                 = $this->getFeaturNameByID($built_in_extras[$j]);
                } else {
                    $improvements['built_in_extras'][$j]['id']                  = $built_in_extras[$j];
                    $improvements['built_in_extras'][$j][$built_in_extras_value] = $request->input('built_in_extras_others');
                }
            }
        }

        if ($request->has('interior_improvements')) {
            $interior_improvements = $request->input('interior_improvements');
            for ($k = 0; $k < count($interior_improvements); $k++) {


                $improvements['interior_improvements'][$k]['id']    = $interior_improvements[$k];
                $improvements['interior_improvements'][$k]['value'] = $this->getFeaturNameByID($interior_improvements[$k]);
            }
        }

        if ($request->input('interior_repairs_or_damage') != '' || $request->input('interior_repairs_or_damage_comments') != '') {
            $improvements['interior_repairs_or_damage']['value']         = $request->input('interior_repairs_or_damage');
            $improvements['interior_repairs_or_damage']['comments']      = $request->input('interior_repairs_or_damage_comments');
        }
        if ($request->input('water_leakage') != '' || $request->input('water_leakage_comments') != '') {
            $improvements['water_leakage']['value']         = $request->input('water_leakage');
            $improvements['water_leakage']['comments']      = $request->input('water_leakage_comments');
        }

        if ($request->has('garbage_carports')) {
            $garbage_carports = $request->input('garbage_carports');
            for ($k = 0; $k < count($garbage_carports); $k++) {


                $improvements['garbage_carports'][$k]['id']    = $garbage_carports[$k];
                $improvements['garbage_carports'][$k]['value'] = $this->getFeaturNameByID($garbage_carports[$k]);
            }
        }
        if ($request->has('windows')) {
            $windows = $request->input('windows');
            for ($p = 0; $p < count($windows); $p++) {

                $improvements['windows'][$p]['id']    = $windows[$p];
                $improvements['windows'][$p]['value'] = $this->getFeaturNameByID($windows[$p]);
            }
        }
        if ($request->has('roofing')) {
            $roofing = $request->input('roofing');
            for ($pr = 0; $pr < count($roofing); $pr++) {

                $improvements['roofing'][$pr]['id']    = $roofing[$pr];
                $improvements['roofing'][$pr]['value'] = $this->getFeaturNameByID($roofing[$pr]);
            }
        }
        $improvements['interior_finish']['Drywall']['walls']     = $request->input('drywall_walls');
        $improvements['interior_finish']['Drywall']['Ceilings']  = $request->input('drywall_celings');
        $improvements['interior_finish']['Drywall']['bedrooms']  = $request->input('bedrooms_dry_wall');
        $improvements['interior_finish']['Drywall']['bathrooms']  = $request->input('bathrooms_dry_wall');
        $improvements['interior_finish']['Drywall']['condition']  = $request->input('condition');

        $improvements['interior_finish']['Plaster']['walls']     = $request->input('plaster_walls');
        $improvements['interior_finish']['Plaster']['Ceilings']  = $request->input('plaster_ceilings');
        $improvements['interior_finish']['Plaster']['bedrooms']     = $request->input('bedrooms_plaster');
        $improvements['interior_finish']['Plaster']['bathrooms']  = $request->input('bathrooms_plaster');
        $improvements['interior_finish']['Plaster']['condition']  = $request->input('condition_plaster');

        $improvements['interior_finish']['Panelling']['walls']     = $request->input('panelling_walls');
        $improvements['interior_finish']['Panelling']['Ceilings']  = $request->input('panelling_ceilings');
        $improvements['interior_finish']['Panelling']['bedrooms']     = $request->input('bedrooms_Panelling');
        $improvements['interior_finish']['Panelling']['bathrooms']  = $request->input('bathrooms_Panelling');
        $improvements['interior_finish']['Panelling']['condition']  = $request->input('condition_Panelling');

        $improvements['interior_finish']['Partially_painted']['walls']     = $request->input('partially_painted_walls');
        $improvements['interior_finish']['Partially_painted']['Ceilings']  = $request->input('partially_painted_ceilings');
        $improvements['interior_finish']['Partially_painted']['bedrooms']     = $request->input('bedrooms_partially_painted');
        $improvements['interior_finish']['Partially_painted']['bathrooms']  = $request->input('bathrooms_partially_painted');
        $improvements['interior_finish']['Partially_painted']['condition']  = $request->input('condition_partially_painted');

        $improvements['interior_finish']['Custom']['type']       = $request->input('custom_interior_finish');
        $improvements['interior_finish']['Custom']['walls']      = $request->input('custom_walls');
        $improvements['interior_finish']['Custom']['Ceilings']   = $request->input('custom_ceilings');
        $improvements['interior_finish']['Custom']['bedrooms']     = $request->input('bedrooms_custom');
        $improvements['interior_finish']['Custom']['bathrooms']  = $request->input('bathrooms_custom');
        $improvements['interior_finish']['Custom']['condition']  = $request->input('custom_condition');



        if ($request->has('external_walls')) {
            $external_walls = $request->input('external_walls');
            for ($k = 0; $k < count($external_walls); $k++) {

                $improvements['external_walls'][$k]['id']    = $external_walls[$k];
                $improvements['external_walls'][$k]['value'] = $this->getFeaturNameByID($external_walls[$k]);
            }
        }
        if ($request->has('internal_walls')) {
            $internal_walls = $request->input('internal_walls');
            for ($stk = 0; $stk < count($internal_walls); $stk++) {

                $improvements['internal_walls'][$stk]['id']    = $internal_walls[$stk];
                $improvements['internal_walls'][$stk]['value'] = $this->getFeaturNameByID($internal_walls[$stk]);
            }
        }
        if ($request->has('doors')) {
            $doors = $request->input('doors');
            for ($st1k = 0; $st1k < count($doors); $st1k++) {

                $improvements['doors'][$st1k]['id']    = $doors[$st1k];
                $improvements['doors'][$st1k]['value'] = $this->getFeaturNameByID($doors[$st1k]);
            }
        }
        if ($request->has('ceiling')) {
            $ceiling = $request->input('ceiling');
            for ($sttk = 0; $sttk < count($ceiling); $sttk++) {

                $improvements['ceiling'][$sttk]['id']    = $ceiling[$sttk];
                $improvements['ceiling'][$sttk]['value'] = $this->getFeaturNameByID($ceiling[$sttk]);
            }
        }
        if ($request->has('fixtures_fittings')) {
            $fixtures_fittings = $request->input('fixtures_fittings');
            for ($sttsk = 0; $sttsk < count($fixtures_fittings); $sttsk++) {

                $improvements['fixtures_fittings'][$sttsk]['id']    = $fixtures_fittings[$sttsk];
                $improvements['fixtures_fittings'][$sttsk]['value'] = $this->getFeaturNameByID($fixtures_fittings[$sttsk]);
            }
        }
        if ($request->has('services')) {
            $services = $request->input('services');
            for ($stttk = 0; $stttk < count($services); $stttk++) {

                $improvements['services'][$stttk]['id']    = $services[$stttk];
                $improvements['services'][$stttk]['value'] = $this->getFeaturNameByID($services[$stttk]);
            }
        }
        $valuation_id                 = $request->input('valuation_id');
        $comment_improvements         = $request->input('comments_improvements');
        $basement_finish_utility      = $request->input('basement_finish_utility');
        $other_improvements           = $request->input('other_improvements');
        $fence_type                   = $request->input('fence_type');
        $driveaway_surface            = $request->input('driveaway_surface');
        $data                         = array(
            'improvements'         => json_encode($improvements),
            'basement_finish_utility' => $basement_finish_utility,
            'other_improvements'      => $other_improvements,
            'fence_type'              => $fence_type,
            'driveaway_surface'       => $driveaway_surface,
            'comment_improvements'    => $comment_improvements
        );
        $affectedRows                 = Valuation::where('id', $valuation_id)->update($data);
        if ($affectedRows) {
            return redirect('valuations/' . $valuation_id . '/detailsmodify#improvements-details')->withSuccess(__('Successfully Updated Improvements Data.'));
        } else {
            return redirect('valuations/' . $valuation_id . '/detailsmodify#improvements-details')->withErrors(__('Error while updating Improvements Data.'));
        }
    }
    public function saveValuationComparables(Request $request)

    {

        $comparables[] = $request->except(['_token', 'valuation_id', 'show_in_pdf1']);
        $valuation_id                 = $request->input('valuation_id');
        $show_in_pdf1                 = $request->input('show_in_pdf1');
        $data                         = array('comparables' => json_encode($comparables), 'show_in_pdf1' => $show_in_pdf1);
        $affectedRows                 = Valuation::where('id', $valuation_id)->update($data);
        if ($affectedRows) {
            return redirect('valuations/' . $valuation_id . '/modify/comparable#valuation-comparables-building')->withSuccess(__('Successfully Updated  Data.'));
        } else {
            return redirect('valuations/' . $valuation_id . '/modify/comparable#valuation-comparables-building')->withErrors(__('Error while updating  Data.'));
        }
    }
    public function saveValuationComparablesLandOnly(Request $request)

    {

        $comparables[] = $request->except(['_token', 'valuation_id', 'show_in_pdf']);
        $show_in_pdf   = empty($request->input('show_in_pdf')) ? NULL : $request->input('show_in_pdf');
        $valuation_id                 = $request->input('valuation_id');
        $data                         = array('comparables_land' => json_encode($comparables), 'show_in_pdf' => $show_in_pdf);
        $affectedRows                 = Valuation::where('id', $valuation_id)->update($data);
        if ($affectedRows) {
            return redirect('valuations/' . $valuation_id . '/modify/comparable/land#valuation-comparables-land')->withSuccess(__('Successfully Updated  Data.'));
        } else {
            return redirect('valuations/' . $valuation_id . '/modify/comparable/land#valuation-comparables-land')->withErrors(__('Error while updating  Data.'));
        }
    }
    public function saveValuationRoomsCount(Request $request)
    {
        $rooms[] = $request->except(['_token', 'valuation_id']);
        $valuation_id                 = $request->input('valuation_id');
        $data                         = array('rooms' => json_encode($rooms));
        $affectedRows                 = Valuation::where('id', $valuation_id)->update($data);
        if ($affectedRows) {
            return redirect('valuations/' . $valuation_id . '/modify/size#valuation-roomcount')->withSuccess(__('Successfully Updated  Data.'));
        } else {
            return redirect('valuations/' . $valuation_id . '/modify/size#valuation-roomcount')->withErrors(__('Error while updating  Data.'));
        }
    }
    public function getComparableData(Request $request, $id)
    {

        if ($request->map_reference != null  || $request->district != '' || $request->building_area_ground_min != '' || $request->building_area_ground_max != '' || $request->sale_price_min != '' || $request->sale_price_max != '' || $request->no_of_bedrooms_min != '' || $request->no_of_bedrooms_max != '' || $request->no_of_bathrooms_max != '' || $request->no_of_bathrooms_min != '' || $request->type != '' || $request->has('parish')) {
            DB::enableQueryLog();
            $comparables =  DB::table('comparables')->select('*');
            $map_reference = $request->map_reference;
            $parish        = $request->parish;
            $district      = $request->district;
            $building_area_ground_max      = $request->building_area_ground_max;
            $building_area_ground_min      = $request->building_area_ground_min;
            $sale_price_min                 = $request->sale_price_min;
            $sale_price_max                 = $request->sale_price_max;

            $no_of_bedrooms_min                 = $request->no_of_bedrooms_min;
            $no_of_bedrooms_max                 = $request->no_of_bedrooms_max;
            $no_of_bathrooms_max                 = $request->no_of_bathrooms_max;
            $no_of_bathrooms_min                 = $request->no_of_bathrooms_min;
            $comp_type                            = $request->type;
            if ($request->has('map_reference') && $map_reference != '') {
                $comparables = $comparables->where('map_reference', 'LIKE', '%' . $map_reference . '%');
            }
            if ($request->has('parish')) {
                $comparables = $comparables->whereIn('parish', $parish);
            }
            if ($request->has('district') && $district != '') {
                $comparables = $comparables->where('district', 'LIKE', '%' . $district . '%');
            }
            if ($request->has('building_area_ground_min') && $building_area_ground_min != '') {
                $comparables = $comparables->where('land_net_area_sq_ft', '>=', $building_area_ground_min);
            }
            if ($request->has('building_area_ground_max') && $building_area_ground_max != '') {
                $comparables = $comparables->where('land_net_area_sq_ft', '<=', $building_area_ground_max);
            }
            if ($request->has('sale_price_min') && $sale_price_min != '') {
                $comparables = $comparables->where('sale_price', '>=', $sale_price_min);
            }
            if ($request->has('sale_price_max') && $sale_price_max != '') {
                $comparables = $comparables->where('sale_price', '<=', $sale_price_max);
            }
            if ($request->has('no_of_bedrooms_min') && $no_of_bedrooms_min != '') {
                $comparables = $comparables->where('bedroom', '>=', $no_of_bedrooms_min);
            }
            if ($request->has('no_of_bedrooms_max') && $no_of_bedrooms_max != '') {
                $comparables = $comparables->where('bedroom', '<=', $no_of_bedrooms_max);
            }
            if ($request->has('no_of_bathrooms_max') && $no_of_bathrooms_max != '') {
                $comparables = $comparables->where('bathroom', '<=', $no_of_bathrooms_max);
            }
            if ($request->has('no_of_bathrooms_min') && $no_of_bathrooms_min != '') {
                $comparables = $comparables->where('bathroom', '>=', $no_of_bathrooms_min);
            }
            if ($request->has('type') && $comp_type != '') {
                if ($comp_type == 'land') {
                    $comparables = $comparables->where('comparable_type', '=', 'normal_land');
                } else if ($comp_type == 'house_and_land') {
                    $comparables = $comparables->where('comparable_type', '=', 'house_sales');
                } else {
                    $comparables = $comparables->where('comparable_type', '=', '');
                }
            }
            $comparables =  $comparables->paginate(10)->withQueryString();
            //dd(DB::getQueryLog());
        } else {
            $comparables = Comparables::paginate(10)->withQueryString();
        }
        $for = 'all';
        DB::enableQueryLog();
        $parishes = Comparables::select('parish')->distinct('parish')->orderBy('parish', 'ASC')->get();
        //dd(DB::getQueryLog());
        return view('valuations.valuation_requests.multiple-comparables', compact('comparables', 'id', 'for', 'parishes'));
    }
    public function getComparableDataLandOnly(Request $request, $id)
    {
        DB::enableQueryLog();
        if ($request->map_reference != null || $request->has('parish') || $request->district != '' || $request->building_area_ground_min != '' || $request->building_area_ground_max != '' || $request->sale_price_min != '' || $request->sale_price_max != '' || $request->no_of_bedrooms_min != '' || $request->no_of_bedrooms_max != '' || $request->no_of_bathrooms_max != '' || $request->no_of_bathrooms_min != '' || $request->type != '') {

            $comparables =  DB::table('comparables')->select('*');
            $map_reference = $request->map_reference;
            $parish        = $request->parish;
            $district      = $request->district;
            $building_area_ground_max      = $request->building_area_ground_max;
            $building_area_ground_min      = $request->building_area_ground_min;
            $sale_price_min                 = $request->sale_price_min;
            $sale_price_max                 = $request->sale_price_max;

            $no_of_bedrooms_min                 = $request->no_of_bedrooms_min;
            $no_of_bedrooms_max                 = $request->no_of_bedrooms_max;
            $no_of_bathrooms_max                 = $request->no_of_bathrooms_max;
            $no_of_bathrooms_min                 = $request->no_of_bathrooms_min;
            $comp_type                            = $request->type;
            if ($request->has('map_reference') && $map_reference != '') {
                $comparables = $comparables->where('map_reference', 'LIKE', '%' . $map_reference . '%');
            }
            if ($request->has('parish')) {
                $comparables = $comparables->whereIn('parish', $parish);
            }
            if ($request->has('district') && $district != '') {
                $comparables = $comparables->where('district', 'LIKE', '%' . $district . '%');
            }
            if ($request->has('building_area_ground_min') && $building_area_ground_min != '') {
                $comparables = $comparables->where('land_net_area_sq_ft', '>=', $building_area_ground_min);
            }
            if ($request->has('building_area_ground_max') && $building_area_ground_max != '') {
                $comparables = $comparables->where('land_net_area_sq_ft', '<=', $building_area_ground_max);
            }
            if ($request->has('sale_price_min') && $sale_price_min != '') {
                $comparables = $comparables->where('sale_price', '>=', $sale_price_min);
            }
            if ($request->has('sale_price_max') && $sale_price_max != '') {
                $comparables = $comparables->where('sale_price', '<=', $sale_price_max);
            }
            if ($request->has('no_of_bedrooms_min') && $no_of_bedrooms_min != '') {
                $comparables = $comparables->where('bedroom', '>=', $no_of_bedrooms_min);
            }
            if ($request->has('no_of_bedrooms_max') && $no_of_bedrooms_max != '') {
                $comparables = $comparables->where('bedroom', '<=', $no_of_bedrooms_max);
            }
            if ($request->has('no_of_bathrooms_max') && $no_of_bathrooms_max != '') {
                $comparables = $comparables->where('bathroom', '<=', $no_of_bathrooms_max);
            }
            if ($request->has('no_of_bathrooms_min') && $no_of_bathrooms_min != '') {
                $comparables = $comparables->where('bathroom', '>=', $no_of_bathrooms_min);
            }
            if ($request->has('type') && $comp_type != '') {
                if ($comp_type == 'land') {
                    $comparables = $comparables->where('comparable_type', '=', 'normal_land');
                } else if ($comp_type == 'house_and_land') {
                    $comparables = $comparables->where('comparable_type', '=', 'house_sales');
                } else {
                    $comparables = $comparables->where('comparable_type', '=', '');
                }
            }
             $comparables = $comparables->paginate(10)->appends($request->query());
        // dd(DB::getQueryLog());

        } else {
            $comparables = Comparables::where('comparable_type', 'normal_land')->paginate(10)->appends($request->query());
        }

        $for = 'land-only';
        $parishes = Comparables::whereNotNull('parish')
		->where('parish', '!=', '')
		->select('parish')
		->distinct()
		->orderBy('parish', 'ASC')
		->get();
        return view('valuations.valuation_requests.multiple-comparables', compact('comparables', 'id', 'for', 'parishes'));
    }
    public function getFeaturNameByID($id)
    {
        $feature = Options::findOrFail($id);
        return $feature['name'];
    }
    public function size($id)
    {

        $features_subgrp = Options::join('re_features_option_groups', 're_features.re_feature_option_group_id', '=', 're_features_option_groups.id')
            ->select('re_features.*', 're_features_option_groups.name as option_name', 're_features_option_groups.mandatory', 're_features_option_groups.multiselect_integer', 're_features_option_groups.type')
            ->where('re_features.status', 'published')
            ->where('re_features.active', 1)
            ->where('re_features_option_groups.is_main_group', 0)
            ->where('re_features_option_groups.table_name1', 'valuations')
            ->orWhere('re_features_option_groups.table_name2', 'valuations')
            ->get();
        $valuation_size        = ValuationSize::where('valuation_id', $id)->where('is_active', 1)->get();
        $valuation_customrooms = ValuationCustomRoom::where('valuation_id', $id)->with('roomsize')->get();
        $valuation_income = ValuationIncome::where('valuation_id', $id)->first();
        $valuations  = DB::table('valuations')->where('id', $id)->first();
        $valuationSize = DB::table('valuation_sizes')->where('valuation_id', $id)->get();
        if ($valuations->neighbourhood != "NULL") {
            $neighbourhood = json_decode($valuations->neighbourhood);
        }
        if ($valuations->land != "NULL") {
            $land = json_decode($valuations->land);
        }
        if ($valuations->improvements != "NULL") {
            $improvements = json_decode($valuations->improvements);
        }
        if ($valuations->rooms != "NULL") {
            $rooms = json_decode($valuations->rooms);
        }
        if (@$valuations->size != "NULL") {
            $sizes = json_decode(@$valuations->size);
        }
        if (@$valuations->custom_rooms != "NULL") {
            $custom_rooms = json_decode(@$valuations->custom_rooms);
        }
        $valuation_cost     = ValuationCost::where('valuation_id', $id)->first();
        if (@$valuation_cost->land_area != "NULL") {
            @$land_area = json_decode(@$valuation_cost->land_area);
        }
        //$sizes = DB::select( DB::raw("SELECT SUM(area) as area,room_name,floor_name FROM `valuation_sizes`  WHERE valuation_id='$id' GROUP BY room_name,floor_name") );


        return view('valuations.valuation_requests.valuation_size', [
            'valuation'          => Valuation::findOrFail($id),
            'features_subgrp'    => $features_subgrp,
            'valuation_size'     => $valuation_size,
            'valuation_market'   => ValuationMarket::where('valuation_id', $id)->first(),
            'valuation_income'   => $valuation_income,
            'valuation_cost'     => $valuation_cost,
            'land'                  => $land,
            'valuation_customrooms' => $valuation_customrooms,
            'rooms'                 => $rooms,
            'valuationSize'         => $valuationSize,
            'sizes'                 => $sizes,
            'land_area'             => $land_area,
            'custom_rooms'          => $custom_rooms

        ]);
    }
    public function comparable(Request $request)
    {

        $comparable_notes = ValuationComparableNotes::where('valuation_id', $request->id)->first();
        $features_subgrp = Options::join('re_features_option_groups', 're_features.re_feature_option_group_id', '=', 're_features_option_groups.id')
            ->select('re_features.*', 're_features_option_groups.name as option_name', 're_features_option_groups.mandatory', 're_features_option_groups.multiselect_integer', 're_features_option_groups.type')
            ->where('re_features.status', 'published')
            ->where('re_features.active', 1)
            ->where('re_features_option_groups.is_main_group', 0)
            ->where('re_features_option_groups.table_name1', 'valuations')
            ->get();
        $valuation_size = ValuationSize::where('valuation_id', $request->id)->where('is_active', 1)->get();
        $valuation          = Valuation::findOrFail($request->id);
        // $property = Valuation::join('re_properties','re_properties.id','=','valuations.property_id')
        // ->leftjoin('cities','cities.id','=','re_properties.city_id')
        // ->leftjoin('addresses','addresses.id','=','re_properties.address_id')
        // ->select('re_properties.*','cities.name as parish','addresses.*')
        // ->where('valuations.id',$request->id)
        // ->get();
        if (@$valuation->comparables != "NULL") {
            $comparables = json_decode(@$valuation->comparables);
        }
        if (@$comparable_notes->attachments != "NULL") {
            $attachments = json_decode(@$comparable_notes->attachments);
        }
        if (@$valuation->property != "NULL") {
            $property = json_decode(@$valuation->property);
        }
        if (@$valuation->neighbourhood != "NULL") {
            $neighbourhood = json_decode(@$valuation->neighbourhood);
        }
        if (@$valuation->land != "NULL") {
            $land = json_decode(@$valuation->land);
        }
        if (@$valuation->improvements != "NULL") {
            $improvements = json_decode(@$valuation->improvements);
        }
        $valuation_cost     = ValuationCost::where('valuation_id', $request->id)->first();

        if (@$valuation_cost->land_area != "NULL") {
            @$land_area = json_decode(@$valuation_cost->land_area);
        }

        return view('valuations.valuation_requests.valuation_comparable', [
            'valuation'          => Valuation::findOrFail($request->id),
            'features_subgrp'    => $features_subgrp,
            'valuation_size'     => $valuation_size,
            'comparable_notes'   => $comparable_notes,
            'comparables'        => $comparables,
            'attachments'        => $attachments,
            'property'           => $property,
            'neighbourhood'      => $neighbourhood,
            'land'               => $land,
            'improvements'       => $improvements,
            'valuation_cost'     => $valuation_cost,
            'land_area' => $land_area,

        ]);
    }
    public function comparableLandOnly(Request $request)
    {
        $comparable_notes = ValuationComparableNotes::where('valuation_id', $request->id)->first();
        $features_subgrp = Options::join('re_features_option_groups', 're_features.re_feature_option_group_id', '=', 're_features_option_groups.id')
            ->select('re_features.*', 're_features_option_groups.name as option_name', 're_features_option_groups.mandatory', 're_features_option_groups.multiselect_integer', 're_features_option_groups.type')
            ->where('re_features.status', 'published')
            ->where('re_features.active', 1)
            ->where('re_features_option_groups.is_main_group', 0)
            ->where('re_features_option_groups.table_name1', 'valuations')
            ->get();
        $valuation_size = ValuationSize::where('valuation_id', $request->id)->where('is_active', 1)->get();
        $valuation          = Valuation::findOrFail($request->id);
        // $property = Valuation::join('re_properties','re_properties.id','=','valuations.property_id')
        // ->leftjoin('cities','cities.id','=','re_properties.city_id')
        // ->leftjoin('addresses','addresses.id','=','re_properties.address_id')
        // ->select('re_properties.*','cities.name as parish','addresses.*')
        // ->where('valuations.id',$request->id)
        // ->get();
        if (@$valuation->comparables_land != "NULL") {
            $comparables = json_decode(@$valuation->comparables_land);
        }
        if (@$comparable_notes->attachments != "NULL") {
            $attachments = json_decode(@$comparable_notes->attachments);
        }
        if (@$valuation->property != "NULL") {
            $property = json_decode(@$valuation->property);
        }
        if (@$valuation->neighbourhood != "NULL") {
            $neighbourhood = json_decode(@$valuation->neighbourhood);
        }
        if (@$valuation->land != "NULL") {
            $land = json_decode(@$valuation->land);
        }
        if (@$valuation->improvements != "NULL") {
            $improvements = json_decode(@$valuation->improvements);
        }
        $valuation_cost     = ValuationCost::where('valuation_id', $request->id)->first();

        if (@$valuation_cost->land_area != "NULL") {
            @$land_area = json_decode(@$valuation_cost->land_area);
        }
        return view('valuations.valuation_requests.valuation_comparable_land', [
            'valuation'          => Valuation::findOrFail($request->id),
            'features_subgrp'    => $features_subgrp,
            'valuation_size'     => $valuation_size,
            'comparable_notes'   => $comparable_notes,
            'comparables'        => $comparables,
            'attachments'        => $attachments,
            'property'           => $property,
            'neighbourhood'      => $neighbourhood,
            'land'               => $land,
            'improvements'       => $improvements,
            'valuation_cost'     => $valuation_cost,
            'land_area'          => $land_area,

        ]);
    }
    public function media(Request $request)
    {

        $property_files = ValuationFiles::where('valuation_id', $request->id)->get();
        $features_subgrp = Options::join('re_features_option_groups', 're_features.re_feature_option_group_id', '=', 're_features_option_groups.id')
            ->select('re_features.*', 're_features_option_groups.name as option_name', 're_features_option_groups.mandatory', 're_features_option_groups.multiselect_integer', 're_features_option_groups.type')
            ->where('re_features.status', 'published')
            ->where('re_features.active', 1)
            ->where('re_features_option_groups.is_main_group', 0)
            ->where('re_features_option_groups.table_name1', 'valuations')
            ->get();
        return view('valuations.valuation_requests.valuation_media', [
            'valuation'          => Valuation::findOrFail($request->id),
            'features_subgrp'    => $features_subgrp,
            'property_files'    => $property_files,

        ]);
    }
    public function saveValuationSize(Request $request)
    {


        DB::table('valuation_sizes')->where('valuation_id', $request->val_id)->delete();

        $room_id       = $request->input('room');
        $floor_id      = $request->input('floor');
        $width         = $request->input('width');
        $length        = $request->input('length');
        $area           = $request->input('area');

        if (isset($room_id) && count($room_id) > 0) {

            $count    = count($room_id);
            for ($i = 0; $i < $count; $i++) {

                DB::enableQueryLog();
                $valuation_sizes           = new ValuationSize;
                $valuation_sizes->room_id  = $room_id[$i];
                $valuation_sizes->room_name = $this->getFeatureNameByID($room_id[$i], 70);
                $valuation_sizes->floor_id = $floor_id[$i];
                $valuation_sizes->floor_name = $this->getFeatureNameByID($floor_id[$i], 71);
                $valuation_sizes->is_active   = 1;
                $valuation_sizes->width    = $width[$i];
                $valuation_sizes->length   = $length[$i];
                $valuation_sizes->area     = $area[$i];
                $valuation_sizes->valuation_id     = $request->val_id;

                $offers[str_replace(' ', '_', $this->getFeatureNameByID($room_id[$i], 70) . '_' . $this->getFeatureNameByID($floor_id[$i], 71))][]  = $area[$i];

                $valuation_sizes->save();
            }
            $array = array('size' => json_encode($offers));
            $affectedRows                      = Valuation::where('id', $request->val_id)->update($array);
            // dd(DB::getQueryLog());

        }
    }
    //        if(isset($request->valuation_sizes)){
    //
    //            ValuationSize::insert(array_values($request->valuation_sizes));
    //           // dd(DB::getQueryLog());
    //        }


    public function saveValuationMarket(Request $request)
    {

        $valuation_market              = ValuationMarket::updateOrCreate(
            ['valuation_id'            => $request->input('valuation_id')],
            [
                'adverse_influences_area' => $request->input('adverse_influences_area'),
                'market_conditions_trends' => $request->input('market_conditions_trends'),
                'market_uncertainty'       => $request->input('market_conditions_trends')
            ]
        );

        return redirect('valuations/' . $request->input('valuation_id') . '/modify/size#valuation-market')->withSuccess(__('Successfully Updated  Data.'));
    }
    public function saveValuationIncome(Request $request)
    {

        if ($request->input('total_expenses') == 'NaN') {
            $total_expenses = 0;
        }
        if ($request->input('net_before_despreciation') == 'NaN') {
            $net_before_despreciation = 0;
        }
        if ($request->input('capitalization_value') == 'NaN') {
            $capitalization_value = 0;
        }
        $valuation_income              = ValuationIncome::updateOrCreate(
            ['valuation_id'             => $request->input('valuation_id')],
            [
                'monthly_rent'             => empty($request->input('gross_annual')) ? 0 : (int)$this->replaceComma($request->input('monthly_rent')),
                'gross_annual'             => empty($request->input('gross_annual')) ? 0 : (int)$this->replaceComma($request->input('gross_annual')),
                'less_vacancy_allowance'   => empty($request->input('less_vacancy_allowance')) ? 0 : (int)$this->replaceComma($request->input('less_vacancy_allowance')),
                'effective_gross'          => empty($request->input('effective_gross')) ? 0 : (int)$this->replaceComma($request->input('effective_gross')),
                'total_annual_land_tax'    => empty($request->input('total_annual_land_tax')) ? 0 : (int)$this->replaceComma($request->input('total_annual_land_tax')),
                'replacement_reserve'    => empty($request->input('replacement_reserve')) ? 0 : (int)$this->replaceComma($request->input('replacement_reserve')),
                'insurance'              => empty($request->input('insurance')) ? 0 : (int)$this->replaceComma($request->input('insurance')),
                'utilities'              => empty($request->input('utilities')) ? 0 : (int)$this->replaceComma($request->input('utilities')),
                'maintenance'            => empty($request->input('maintenance')) ? 0 : (int)$this->replaceComma($request->input('maintenance')),
                'facility_management'    => empty($request->input('facility_management')) ? 0 : $this->replaceComma($request->input('facility_management')),
                'other_expenses'         => empty($request->input('other_expenses')) ? 0 : $this->replaceComma($request->input('other_expenses')),
                'total_expenses'         => empty($total_expenses) ? 0 : (int)$this->replaceComma($total_expenses),
                'net_before_despreciation' => empty($net_before_despreciation) ? 0 : (int)$this->replaceComma($net_before_despreciation),
                'capitalization_rate'     => empty($request->input('capitalization_rate')) ? 0 : (int)$this->replaceComma($request->input('capitalization_rate')),
                'capitalization_value'    => empty($capitalization_value) ? 0 : (int)$this->replaceComma($capitalization_value),
                'comment_income_approach' => $request->input('comment_income_approach'),
                'show_in_pdf_income'     => $request->input('show_in_pdf_income'),

            ]
        );

        return redirect('valuations/' . $request->input('valuation_id') . '/modify/size#valuation-income')->withSuccess(__('Successfully Updated  Data.'));
    }
    public function saveValuationCost(Request $request)
    {

        $net_land_area = $request->input('net_land_area');
        $land_value = $request->input('land_value');
        $rate_sqft_land_area_net = $request->input('rate_sqft_land_area_net');
        if (isset($rate_sqft_land_area_net) && count($rate_sqft_land_area_net) > 0) {
            $count    = count($rate_sqft_land_area_net);
            for ($i = 0; $i < $count; $i++) {
                $land['land_site'][$i]['land_area']    = $net_land_area[$i];
                $land['land_site'][$i]['rate_sqft_land_area_net'] = $rate_sqft_land_area_net[$i];
                $land['land_site'][$i]['land_value']      = $land_value[$i];
            }
            $rate_sqft_land_area_net[0] = $rate_sqft_land_area_net[0];
        }else{
            $rate_sqft_land_area_net[0] = "";
            $land = "";
        }
        // dd( $request->input('rate_sqft_land_area_net'));
        $valuation_income              = ValuationCost::updateOrCreate(

            ['valuation_id'                     => $request->input('valuation_id')],
            [
                'building'                       => $request->input('building_cost'),
                'source'                         => $request->input('source'),
                'rate_sqft_land_area_net'        => $rate_sqft_land_area_net[0],
                'rate_sqft_building'             => $request->input('rate_sqft_building'),
                'garages'                        => $request->input('garages'),
                'rate_sqft_garages'          => $request->input('rate_sqft_garages'),
                'basement_cost'              => $request->input('basement_cost'),
                'rate_sqft_basement'         => $request->input('rate_sqft_basement'),
                'other_extra_1'              => (int)$this->replaceComma($request->input('other_extra_1')),
                'rate_sqft_extra_1'          => $request->input('rate_sqft_extra_1'),
                'other_extra_2'              => (int)$this->replaceComma($request->input('other_extra_2')),
                'rate_sqft_extra_2'         => $request->input('rate_sqft_extra_2'),
                'other_extra_3'             => (int)$this->replaceComma($request->input('other_extra_3')),
                'rate_sqft_extra_3'         => $request->input('rate_sqft_extra_3'),
                'other_extra_4'             => (int)$this->replaceComma($request->input('other_extra_4')),
                'rate_sqft_extra_4'         => $request->input('rate_sqft_extra_4'),
                'less_accrued_depreciation' => (int)$this->replaceComma($request->input('less_accrued_depreciation')),
                'total_replacement_cost'    => (int)$this->replaceComma($request->input('total_replacement_cost')),
                'indicated_value'          => (int)$this->replaceComma($request->input('indicated_value')),
                'less_accrued_depreciation_total'  => (int)$this->replaceComma($request->input('less_accrued_depreciation_total')),
                'professional_fees' => (int)$this->replaceComma($request->input('professional_fees')),
                'professional_fees_total' => (int)$this->replaceComma($request->input('professional_fees_total')),
                'improvements'              => $request->input('improvements'),
                'sub_total'                 => $request->input('sub_total'),
                'show_in_pdf_cost'          => $request->input('show_in_pdf_cost'),



            ]
        );
        // dd($valuation_income);

        $data_image         = array('land_area' => json_encode($land));
        $affectedRows       = ValuationCost::where('id', $valuation_income->id)->update($data_image);


        return redirect('valuations/' . $request->input('valuation_id') . '/modify/size#valuation-cost')->withSuccess(__('Successfully Updated  Data.'));
    }
    public function saveValuationComparablesMultiple(Request $request)
    {

        if ($request->has('comparable')) {
            $comparables_id = $request->input('comparable');
            $redirect_to    = $request->input('what_for');
            DB::enableQueryLog();
            $comparable    = Comparables::whereIn('id', $comparables_id)->get();
            $getCount      = sizeOf($comparable);
            $request->session()->put('comparable_ids', $comparables_id);
            $request->session()->put('valuation_id', $request->input('id'));
        }
        if ($redirect_to == 'land-only') {
            return Redirect::route('valuations.comparable.landonly', $request->input('id'))->with(['comparable' => $comparable, 'count' => $getCount]);
        } else {
            return Redirect::route('valuations.comparable', $request->input('id'))->with(['comparable' => $comparable, 'count' => $getCount]);
        }
    }
    public function saveValuationComparablesNotes(Request $request)
    {
        $notes = [];
        $valuation_notes              = ValuationComparableNotes::updateOrCreate(
            ['valuation_id'                      => $request->input('valuation_id')],
            [
                'additional_commentary_comparables' => $request->input('additional_commentary'),
                'market_rent'                    => $request->input('market_rent_required'),
                'subject_sold'                   => $request->input('subject_sold'),
                'currently_listed'               => $request->input('currently_listed'),
                'exposure'                       => $request->input('exposure'),
                'reconciliation'                 => $request->input('reconciliation'),
                'special_limitations'            => $request->input('special_limitations'),
                'statement_limiting_conditions'  => $request->input('statement_of_living_conditions'),
                'sale_history_subject_property'  => $request->input('sales_property_history'),
                'conclusions'                    => $request->input('conclusions'),
            ]
        );
        $data_image         = array('attachments' => json_encode($notes));
        $affectedRows       = ValuationComparableNotes::where('id', $valuation_notes->id)->update($data_image);

        return redirect('valuations/' . $request->input('valuation_id') . '/modify/comparable#valuation-notes')->withSuccess(__('Successfully Updated  Data.'));
    }
    public function saveValuationPlotPlan(Request $request)
    {
        if ($request->hasFile('file')) {
            $image          =  $request->file('file');
            $path           =  Storage::disk('s3')->put('valuations/plot-plan', $image, 'public');
            $path           =  Storage::disk('s3')->url($path);
        }
        $valuation_id       = $request->input('valuation_id');
        $data_image         = array('plot_plan_image' => $path);
        $affectedRows       = Valuation::where('id', $valuation_id)->update($data_image);

        return redirect('valuations/' . $request->input('valuation_id') . '/modify/media#valuation-plot-plan')->withSuccess(__('Successfully Updated  Data.'));
    }
    public function saveValuationImages(Request $request)
    {
        $valuation_id = $request->input('valuation_id');
        if ($request->has('multiple_files') && $request->input('existing_pictures') == '') {
            $multiple_files = $request->file('multiple_files');
            for ($i = 0; $i < count($multiple_files); $i++) {
                $path = Storage::disk('s3')->put('valuations/images', $multiple_files[$i], 'public');
                $path = Storage::disk('s3')->url($path);
                $images[$i]['image']    = $path;
                $images[$i]['title_id'] = '';
                $images[$i]['title']    = '';
            }
            $data                       = array('images' => json_encode($images));
            $affectedRows               = Valuation::where('id', $valuation_id)->update($data);
        } elseif ($request->has('multiple_files') && $request->input('existing_pictures') != '') {
            $multiple_files = $request->file('multiple_files');
            for ($i = 0; $i < count($multiple_files); $i++) {
                $path = Storage::disk('s3')->put('valuations/images', $multiple_files[$i], 'public');
                $path = Storage::disk('s3')->url($path);
                $images[$i]['image']    = $path;
                $images[$i]['title_id'] = '';
                $images[$i]['title']    = '';
            }
            $type  = $request->input('type');
            $existing_pictures = $request->input('existing_pictures');
            for ($i = 0; $i < count($existing_pictures); $i++) {

                $images1[$i]['image']    = $existing_pictures[$i];
                $images1[$i]['title_id'] = $type[$i];
                $images1[$i]['title']    = $this->getFeaturNameByID($type[$i]);
            }
            $final_output =  array_merge($images, $images1);
            $data                       = array('images' => json_encode($final_output));
            $affectedRows               = Valuation::where('id', $valuation_id)->update($data);
        } elseif ($request->has('existing_pictures')) {
            $type  = $request->input('type');
            $multiple_files = $request->input('existing_pictures');
            for ($i = 0; $i < count($multiple_files); $i++) {

                $images[$i]['image']    = $multiple_files[$i];
                $images[$i]['title_id'] = $type[$i];
                $images[$i]['title']    = $this->getFeaturNameByID($type[$i]);
            }
            $data                       = array('images' => json_encode($images));
            $affectedRows               = Valuation::where('id', $valuation_id)->update($data);
        }



        return redirect('valuations/' . $request->input('valuation_id') . '/modify/media#valuation-media')->withSuccess(__('Successfully Updated  Data.'));
    }
    public function DeleteMediaImages(Request $request)
    {

        $valuation_id       = $request->input('id');
        $image_to_delete    = $request->input('img');
        DB::enableQueryLog();
        $images             = DB::table('valuations')
            ->select('valuations.images')
            ->where('valuations.id', $valuation_id)
            ->first();
        //dd(DB::getQueryLog());
        $img = [];
        foreach (json_decode($images->images) as $image) {
            if ($image->image == $image_to_delete) {

                unset($image);
            } else {
                $img[] = $image;
            }
        }

        $data                  = array('images' => json_encode($img));
        $affectedRows          = Valuation::where('id', $valuation_id)->update($data);
        //return response()->json(['message'=>'Successfully removed','status'=>true]);

        // return Redirect::back()->withSuccess(['SuccessFully Updated Data']);


    }
    public function saveValuationRooms(Request $request)
    {

        $custom_rooms[]               = $request->except(['_token', 'valuation_id']);
        $valuation_id                 = $request->input('valuation_id');
        $data                         = array('custom_rooms' => json_encode($custom_rooms));
        $affectedRows                 = Valuation::where('id', $valuation_id)->update($data);
        //        ValuationCustomRoom::where([['valuation_id',$request->valuation_id]])->delete();
        //        $data=$data1=array();
        //        $i=0;
        //        foreach($request->custom_room as $room)
        //        {
        //            if(!empty($room['name'])){
        //                $data["valuation_custom_rooms"]["name"]        =$room["name"];
        //                $data["valuation_custom_rooms"]["valuation_id"]=$request->valuation_id;
        //                $j=1;
        //                $result = ValuationCustomRoom::insert($data);
        //                $id     = DB::getPdo()->lastInsertId();
        //                $floors = $request->room['custom'.$i];
        //                foreach($floors["size"] as $floor)
        //                {
        //                    $data1["valuation_custom_room_sizes"]["floor_id"]      =$j;
        //                    $data1["valuation_custom_room_sizes"]["custom_room_id"]=$id;
        //                    $data1["valuation_custom_room_sizes"]["area"]          =$floor["area"];
        //                    $result1                                               =ValuationCustomRoomSize::insert($data1);
        //                    $j++;
        //                }
        //                $i++;
        //            }
        //        }
        return Redirect::back()->withSuccess(['SuccessFully Updated Data']);
    }
    public function getValuationPDF($id)
    {
        ini_set('memory_limit', '-1');
        $features_subgrp = Options::join('re_features_option_groups', 're_features.re_feature_option_group_id', '=', 're_features_option_groups.id')
            ->select('re_features.*', 're_features_option_groups.name as option_name', 're_features_option_groups.mandatory', 're_features_option_groups.multiselect_integer', 're_features_option_groups.type')
            ->where('re_features.status', 'published')
            ->where('re_features.active', 1)
            ->where('re_features_option_groups.is_main_group', 0)
            ->where('re_features_option_groups.table_name1', 'valuations')
            ->orWhere('re_features_option_groups.table_name2', 'valuations')
            ->get();

        $contact_categories = Options::join('re_features_option_groups', 're_features.re_feature_option_group_id', '=', 're_features_option_groups.id')
            ->select('re_features.*', 're_features_option_groups.name as option_name', 're_features_option_groups.mandatory', 're_features_option_groups.multiselect_integer', 're_features_option_groups.type')
            ->where('re_features.status', 'published')
            ->where('re_features.active', 1)
            ->where('re_features_option_groups.is_main_group', 0)
            ->where('re_features_option_groups.name', 'Contacts-Category')
            ->get();
        $valuations  = DB::table('valuations')->where('id', $id)->first();


        if ($valuations->client != "NULL") {
            $clients = json_decode($valuations->client);
        }
        if ($valuations->appraiser != "NULL") {
            $appraise = json_decode($valuations->appraiser);
        }
        if ($valuations->applicant != "NULL") {
            $applicant = json_decode($valuations->applicant);
        }
        if ($valuations->property != "NULL") {
            $property = json_decode($valuations->property);
        }
        if ($valuations->neighbourhood != "NULL") {
            $neighbourhood = json_decode($valuations->neighbourhood);
        }
        if ($valuations->land != "NULL") {
            $land = json_decode($valuations->land);
        }
        if ($valuations->improvements != "NULL") {
            $improvements = json_decode($valuations->improvements);
        }
        if ($valuations->supervisor != "NULL") {
            $supervisor = json_decode($valuations->supervisor);
        }
        $valuation_cost     = ValuationCost::where('valuation_id', $id)->first();
        $valuation_income     = ValuationIncome::where('valuation_id', $id)->first();

        $valuation          = Valuation::findOrFail($id);
        $category           = Category::get();
        view()->share('valuations.valuation_requests.valuations', [
            'valuation'          => Valuation::findOrFail($id),
            'appraisers'         => User::get()->where('role_id', 1),
            'features_subgrp'    => $features_subgrp,
            'counrtries'         => Country::get(),
            'cities'             => City::get(),
            'category'           => Category::get(),
            'contacts'           => CrmContacts::all(),
            'contact_categories' => $contact_categories,
            'clients'            => $clients,
            'appraise'           => $appraise,
            'applicant'          => $applicant,
            'property'           => $property,
            'neighbourhood'      => $neighbourhood,
            'land'               => $land,
            'improvements'       => $improvements,
        ]);
        $appraisers         = User::get()->where('role_id', 1);
        // dd($appraisers);
        $valuation_size        = ValuationSize::where('valuation_id', $id)->where('is_active', 1)->with('room', 'floor')->get();

        if (@$valuations->comparables != "NULL") {
            $comparables = json_decode(@$valuation->comparables);
        }
        if (@$valuations->comparables_land != "NULL") {
            $comparables_land = json_decode(@$valuation->comparables_land);
        }
        $comparable_notes = ValuationComparableNotes::where('valuation_id', $id)->first();
        $utilities = Options::join('re_features_option_groups', 're_features.re_feature_option_group_id', '=', 're_features_option_groups.id')
            ->select('re_features.*', 're_features_option_groups.name as option_name', 're_features_option_groups.mandatory', 're_features_option_groups.multiselect_integer', 're_features_option_groups.type')
            ->where('re_features.status', 'published')
            ->where('re_features.active', 1)
            ->where('re_features_option_groups.is_main_group', 0)
            ->where('re_features_option_groups.table_name1', 'valuations')
            ->where('re_features_option_groups.name', 'Utilities')
            ->where('re_features_option_groups.type', 'checkbox')
            ->get();
        $features = Options::join('re_features_option_groups', 're_features.re_feature_option_group_id', '=', 're_features_option_groups.id')
            ->select('re_features.*', 're_features_option_groups.name as option_name', 're_features_option_groups.mandatory', 're_features_option_groups.multiselect_integer', 're_features_option_groups.type')
            ->where('re_features.status', 'published')
            ->where('re_features.active', 1)
            ->where('re_features_option_groups.is_main_group', 0)
            ->where('re_features_option_groups.table_name1', 'valuations')
            ->where('re_features_option_groups.name', 'Features')
            ->where('re_features_option_groups.type', 'checkbox')
            ->get();
        $flooring = Options::join('re_features_option_groups', 're_features.re_feature_option_group_id', '=', 're_features_option_groups.id')
            ->select('re_features.*', 're_features_option_groups.name as option_name', 're_features_option_groups.mandatory', 're_features_option_groups.multiselect_integer', 're_features_option_groups.type')
            ->where('re_features.status', 'published')
            ->where('re_features.active', 1)
            ->where('re_features_option_groups.is_main_group', 0)
            ->where('re_features_option_groups.table_name1', 'valuations')
            ->where('re_features_option_groups.name', 'Flooring')
            ->where('re_features_option_groups.type', 'checkbox')
            ->get();
        $built_in_extras = Options::join('re_features_option_groups', 're_features.re_feature_option_group_id', '=', 're_features_option_groups.id')
            ->select('re_features.*', 're_features_option_groups.name as option_name', 're_features_option_groups.mandatory', 're_features_option_groups.multiselect_integer', 're_features_option_groups.type')
            ->where('re_features.status', 'published')
            ->where('re_features.active', 1)
            ->where('re_features_option_groups.is_main_group', 0)
            ->where('re_features_option_groups.table_name1', 'valuations')
            ->where('re_features_option_groups.name', 'Built In Extras')
            ->where('re_features_option_groups.type', 'checkbox')
            ->get();
        $foundation_walls = Options::join('re_features_option_groups', 're_features.re_feature_option_group_id', '=', 're_features_option_groups.id')
            ->select('re_features.*', 're_features_option_groups.name as option_name', 're_features_option_groups.mandatory', 're_features_option_groups.multiselect_integer', 're_features_option_groups.type')
            ->where('re_features.status', 'published')
            ->where('re_features.active', 1)
            ->where('re_features_option_groups.is_main_group', 0)
            ->where('re_features_option_groups.table_name1', 'valuations')
            ->where('re_features_option_groups.name', 'Foundation Walls')
            ->where('re_features_option_groups.type', 'checkbox')
            ->get();
        $water_heater = Options::join('re_features_option_groups', 're_features.re_feature_option_group_id', '=', 're_features_option_groups.id')
            ->select('re_features.*', 're_features_option_groups.name as option_name', 're_features_option_groups.mandatory', 're_features_option_groups.multiselect_integer', 're_features_option_groups.type')
            ->where('re_features.status', 'published')
            ->where('re_features.active', 1)
            ->where('re_features_option_groups.is_main_group', 0)
            ->where('re_features_option_groups.table_name1', 'valuations')
            ->where('re_features_option_groups.name', 'Water Heater')
            ->where('re_features_option_groups.type', 'checkbox')
            ->get();
        $heating = Options::join('re_features_option_groups', 're_features.re_feature_option_group_id', '=', 're_features_option_groups.id')
            ->select('re_features.*', 're_features_option_groups.name as option_name', 're_features_option_groups.mandatory', 're_features_option_groups.multiselect_integer', 're_features_option_groups.type')
            ->where('re_features.status', 'published')
            ->where('re_features.active', 1)
            ->where('re_features_option_groups.is_main_group', 0)
            ->where('re_features_option_groups.table_name1', 'valuations')
            ->where('re_features_option_groups.name', 'Healing/Cooling System')
            ->where('re_features_option_groups.type', 'checkbox')
            ->get();
        $attachment = Options::join('re_features_option_groups', 're_features.re_feature_option_group_id', '=', 're_features_option_groups.id')
            ->select('re_features.*', 're_features_option_groups.name as option_name', 're_features_option_groups.mandatory', 're_features_option_groups.multiselect_integer', 're_features_option_groups.type')
            ->where('re_features.status', 'published')
            ->where('re_features.active', 1)
            ->where('re_features_option_groups.is_main_group', 0)
            ->where('re_features_option_groups.table_name1', 'valuations')
            ->where('re_features_option_groups.name', 'Attachments')
            ->where('re_features_option_groups.type', 'checkbox')
            ->get();

        $comparable_notes = ValuationComparableNotes::where('valuation_id', $id)->first();
        if (@$comparable_notes->attachments != "NULL") {
            $attachments = json_decode(@$comparable_notes->attachments);
        }
        if (@$valuations->rooms != "NULL") {
            $rooms = json_decode(@$valuations->rooms);
        }
        if (@$valuations->size != "NULL") {
            $sizes = json_decode(@$valuations->size);
        }
        $pid = request('page', 1);
        $view  = "valuations.valuation_requests.pdf-new";
        $data = [
            'title' => 'Test Title',
            'content' => 'Test Content'
        ];
        // dd(@$valuations->size);
        return view($view,compact('clients', 'data', 'appraise','sizes', 'applicant', 'property', 'valuation', 'features_subgrp', 'category', 'neighbourhood', 'land', 'improvements', 'valuation_cost', 'valuation_income','valuation_size', 'comparables', 'comparable_notes', 'utilities', 'features', 'flooring', 'built_in_extras', 'foundation_walls', 'water_heater', 'heating', 'supervisor', 'attachments', 'attachment', 'rooms', 'appraisers', 'comparables_land'));

        // $random_string = $this->getRandomString(10);
        // $file_name     = $random_string . '_' . date('Y-m-d') . '_Valuations';
        // $pdf = App::make('dompdf.wrapper');

        // $pdf->loadView($view, compact('clients', 'data', 'appraise', 'applicant', 'property', 'valuation', 'features_subgrp', 'category', 'neighbourhood', 'land', 'improvements', 'valuation_cost', 'valuation_size', 'comparables', 'comparable_notes', 'utilities', 'features', 'flooring', 'built_in_extras', 'foundation_walls', 'water_heater', 'heating', 'supervisor', 'attachments', 'attachment', 'rooms', 'appraisers', 'comparables_land'))
        //     ->setOptions(['dpi' => 100, 'defaultFont' => 'ipag', 'isRemoteEnabled' => true])
        //     ->setPaper('A4', 'portrait');
        // return $pdf->stream();
        // $path           =  Storage::disk('s3')->put('valuations/PDF/' . $file_name, $pdf->output(), 'public');
        // $path           =  Storage::url('valuations/PDF/' . $file_name);

        // if ($path != '') {
        //     $files              = new ValuationFiles;
        //     $files->valuation_id = $id;
        //     $files->file_name   = $path;
        //     $files->file_type   = 'PDF';
        //     $files->doc_name    = 'Valuation PDF';
        //     $files->save();
        //     return Redirect::to($path);
        // } else {
        //     return Redirect::back()->withErrors(['Error in Generating Documents']);
        // }
    }
	/**
     * Build a list of images from valuation media (captured at /valuations/{id}/modify/media).
     * Returns array of [ url, title, title_id, index ] for each image.
     */
    private function buildMediaImagesList($imagesJson)
    {
        if (empty($imagesJson) || $imagesJson === 'NULL') {
            return [];
        }
        $decoded = json_decode($imagesJson);
        if (!is_array($decoded)) {
            return [];
        }
        $list = [];
        foreach ($decoded as $index => $item) {
            $list[] = [
                'index' => $index + 1,
                'url' => is_object($item) ? ($item->image ?? null) : (is_array($item) ? ($item['image'] ?? null) : null),
                'title' => is_object($item) ? ($item->title ?? null) : (is_array($item) ? ($item['title'] ?? null) : null),
                'title_id' => is_object($item) ? ($item->title_id ?? null) : (is_array($item) ? ($item['title_id'] ?? null) : null),
            ];
        }
        return $list;
    }
	
	private function formatDateOnly($dateValue)
{
    if (empty($dateValue) || $dateValue === null) {
        return null;
    }

    try {
        return \Carbon\Carbon::parse($dateValue)->format('Y-m-d');
    } catch (\Exception $e) {
        if (is_string($dateValue) && strlen($dateValue) >= 10) {
            return substr($dateValue, 0, 10);
        }
        return null;
    }
}

/**
 * Recursively format all date fields in an array/object to date-only format
 *
 * @param mixed $data Array or object to process
 * @return mixed Processed data with dates formatted
 */
private function formatDatesInData($data)
{
    if ($data === null) {
        return null;
    }

    if (is_array($data)) {
        foreach ($data as $key => $value) {
            if (is_string($key) && (
                stripos($key, 'date') !== false ||
                stripos($key, 'created_at') !== false ||
                stripos($key, 'updated_at') !== false
            )) {
                $data[$key] = $this->formatDateOnly($value);
            } elseif (is_array($value) || is_object($value)) {
                $data[$key] = $this->formatDatesInData($value);
            }
        }
    } elseif (is_object($data)) {
        $dataArray = (array) $data;
        foreach ($dataArray as $key => $value) {
            if (is_string($key) && (
                stripos($key, 'date') !== false ||
                stripos($key, 'created_at') !== false ||
                stripos($key, 'updated_at') !== false
            )) {
                $data->$key = $this->formatDateOnly($value);
            } elseif (is_array($value) || is_object($value)) {
                $data->$key = $this->formatDatesInData($value);
            }
        }
    }

    return $data;
}

    /**
     * Convert mixed data to JSON-serializable array for valid JSON output.
     */
    private function toJsonSerializable($data)
    {
        if (is_array($data)) {
            return array_map([$this, 'toJsonSerializable'], $data);
        }
        if ($data instanceof \stdClass) {
            return $this->toJsonSerializable((array) $data);
        }
        if (is_object($data)) {
            if (method_exists($data, 'toArray')) {
                return $this->toJsonSerializable($data->toArray());
            }
            if ($data instanceof \JsonSerializable) {
                return $this->toJsonSerializable($data->jsonSerialize());
            }
            if ($data instanceof \DateTimeInterface) {
                return $data->format('Y-m-d H:i:s');
            }
            return $this->toJsonSerializable((array) $data);
        }
        if (is_string($data) && !mb_check_encoding($data, 'UTF-8')) {
            return mb_convert_encoding($data, 'UTF-8', 'UTF-8');
        }
        return $data;
    }
	
    public function replaceComma($string)
    {
        return str_replace(',', '', $string);
    }
    public function numberRooms($floor_id, $room_id)
    {
        DB::enableQueryLog(); // Enable query log

        $count = DB::table('valuation_sizes')
            ->where('floor_id', $floor_id)
            ->where('room_id', $room_id)
            ->count('*');
        // dd(DB::getQueryLog()); // Show results of log

        return $count['count'];
    }
    public function getFeatureIDByName($string, $option_id)
    {
        DB::enableQueryLog();
        $id = DB::table('re_features')
            ->select('re_features.id as id')
            ->where('re_features.name', $string)
            ->where('re_features.re_feature_option_group_id', $option_id)
            ->first();
        //dd(DB::getQueryLog());
        return $id->id;
    }
    public function getFeatureNameByID($id, $option_id)
    {
        DB::enableQueryLog();
        $id = DB::table('re_features')
            ->select('re_features.name as name')
            ->where('re_features.id', $id)
            ->where('re_features.re_feature_option_group_id', $option_id)
            ->first();
        //dd(DB::getQueryLog());
        return str_replace('-', '_', $id->name);
    }
    public function dataTableComparables(Request $request)
    {


        $data = Comparables::all();


        return \Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('select', function ($row) {
                $btn = '<input type="checkbox" value="1">';
                return $btn;
            })

            ->rawColumns(['select'])
            ->make(true);
    }
    public function destroy($id)
    {
        $status_delete = Status::where('status_type', 'deleted')->where('active_yn', 1)->first();
        $data          = array('status_id' => @$status_delete->id, 'status' => @$status_delete->status_type);
        $affectedRows  = Valuation::where('id', $id)->update($data);
        return Redirect::back()->withSuccess(['successfully Deleted']);
    }
    public function ConvertToProperty(Request $request)
    {
        $id                        = $request->input('id');


        $valuation                   = Valuation::findOrFail($id);
        $property                   = new Property;
        if ($valuation->property != "NULL") {
            $property_det = json_decode($valuation->property);
            $address                     = new Address;
            $address->latitude           = @$property_det->property_latitude;
            $address->longitude          = @$property_det->property_longitude;
            $address->house_no           = @$property_det->property_house_no;
            $address->apartment_no       = @$property_det->property_apartment_no;
            $address->property_no        = @$property_det->property_no;
            $address->city_id            = @$property_det->property_parish;
            $address->save();
            $addresses_id = $address->id;
            $property->city_id           = @$property_det->property_parish;
        } else {
            $addresses_id = 0;
        }


        $property->name              = $valuation->title_reference;
        $property->crm_contact_id    = $valuation->client_id;
        $property->moderation_status = 'pending';
        $property->valuation_id      = $valuation->id;
        $property->author_id         = Auth::id();
        $property->category_id       = $valuation->existing_use;
        $property->address_id        = $addresses_id;
        $property->save();

        if ($property->id > 0) {
            $slug                 = new Slug;
            $slug->key            = Str::slug($valuation->title_reference);
            $slug->reference_id   = $property->id;
            $slug->prefix         = 'properties';
            $slug->reference_type = 'Botble\RealEstate\Models\Property';
            $slug->save();

            $language_meta               = new LanguageMeta;
            $language_meta->reference_id = $property->id;
            $language_meta->lang_meta_code = 'en_US';
            $language_meta->reference_type = 'Botble\RealEstate\Models\Property';
            $language_meta->lang_meta_origin = md5($this->getRandomString(10) . $property->id);
            $language_meta->save();

            return redirect('properties/' . $property->id . '/modify')->withSuccess(__('Succesfully Converted to Property'));
        } else {
            return Redirect::back()->withErrors(['Error in Valuation Conversion']);
        }
    }
    function getRandomString($n)
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $randomString = '';

        for ($i = 0; $i < $n; $i++) {
            $index = rand(0, strlen($characters) - 1);
            $randomString .= $characters[$index];
        }

        return $randomString;
    }
    public function DeleteFiles($id)
    {
        $file   = ValuationFiles::where('id', $id)->first();
        Storage::disk('s3')->delete($file->file_name);
        $delete =  ValuationFiles::where('id', $id)->delete();
        return Redirect::back()->withSuccess(['Deleted Successfully']);
    }
    public function saveValuationFiles(Request $request)
    {
        if ($request->hasFile('valuation_file')) {

            $image          =  $request->file('valuation_file');
            $path           =  Storage::disk('s3')->put('valuations/PDF', $image, 'public');
            $path           =  Storage::disk('s3')->url($path);


            if ($path != '') {

                $files              = new ValuationFiles();
                $files->valuation_id = $request->input('valuation_id');
                $files->file_name   = $path;
                $files->file_type   = '';
                $files->doc_name    = 'User Uploaded Document';
                $files->save();
                // return Redirect::to($path);
            }
        }
        return Redirect::back()->withSuccess(['Uploaded Successfully']);
    }
    public function copy($id)
    {

        DB::table('valuations')
            ->insert(
                (array) DB::table('valuations')
                    ->where('id', '=', $id)
                    ->select('date', 'category_id', 'status_id', 'status', 'source', 'client_id', 'client', 'appraiser_id', 'appraiser', 'applicant_id', 'applicant', 'supervisor_id', 'supervisor', 'property', 'neighbourhood', 'land', 'improvements', 'environmental_matters', 'hazardous_materials', 'src_of_info', 'legal_decription', 'title_reference', 'country', 'state', 'city_municipality', 'district', 'region', 'latitude', 'longitude', 'cadastral_no', 'house_no', 'apartment_no', 'property_no', 'block_no', 'parcel', 'volume', 'folio', 'caveat_property_title', 'property_appraised', 'market_value', 'fractionalInterestRadio', 'existing_use', 'comment_property_details', 'occupied_by', 'comment_neighbourhood', 'comment_land', 'comment_improvements', 'basement_finish_utility', 'other_improvements', 'fence_type', 'plot_plan_image', 'images', 'rooms', 'driveaway_surface', 'valuation_request_id', 'assigned_id', 'comparables', 'property_id', 'show_in_pdf', 'created_at', 'updated_at', 'intro_text_pdf2', 'purpose_appraisal_pdf2', 'methodology_pdf2', 'planning_zoning_pdf2', 'parish_report_pdf2', 'area_report_pd2', 'site_pdf2', 'use_pdf2', 'environmental_issues_pdf2', 'subject_property_pdf2', 'methods_valuation_pdf2', 'limiting_conditions', 'additional_sales', 'extra_ordinary_items_addendum', 'narrative_addendum', 'sketch_map')
                    ->first()
            );
        $valuation_id = DB::getPdo()->lastInsertId();

        DB::table('valuation_comps_notes')
            ->insert(
                (array) DB::table('valuation_comps_notes')
                    ->where('valuation_id', '=', $id)
                    ->select('additional_commentary_comparables', 'sale_history_subject_property', 'conclusions', 'reconciliation', 'special_limitations', 'statement_limiting_conditions', 'market_rent', 'subject_sold', 'currently_listed', 'exposure', 'certification_statement', 'assumptions_living_conditions', 'assumptions_addendum', 'hypothetical_conditions', 'hypothetical_addendum', 'jursidical_exception', 'jursidical_addendum', 'supervisiory_appraiser_certification', 'attachments', 'comps_id', 'valuation_id', 'site_visit_date', 'valuation_date', 'created_at', 'updated_at')
                    ->first()
            );
        $valuation_comps_notes = DB::getPdo()->lastInsertId();
        DB::table('valuation_cost')
            ->insert(
                (array) DB::table('valuation_cost')
                    ->where('valuation_id', '=', $id)
                    ->select('land_area', 'rate_sqft_land_area_net', 'source', 'building', 'rate_sqft_building', 'garages', 'rate_sqft_garages', 'basement_cost', 'rate_sqft_basement', 'other_extra_1', 'rate_sqft_extra_1', 'other_extra_2', 'rate_sqft_extra_2', 'other_extra_3', 'rate_sqft_extra_3', 'other_extra_4', 'rate_sqft_extra_4', 'less_accrued_depreciation', 'less_accrued_depreciation_total', 'total_replacement_cost', 'indicated_value', 'valuation_id', 'created_at', 'updated_at', 'improvements', 'professional_fees', 'professional_fees_total', 'show_in_pdf_cost')
                    ->first()
            );
        $valuation_cost = DB::getPdo()->lastInsertId();
        DB::table('valuation_files')
            ->insert(
                (array) DB::table('valuation_files')
                    ->where('valuation_id', '=', $id)
                    ->select('file_name', 'valuation_id', 'doc_name', 'file_size', 'file_type', 'created_at', 'updated_at')
                    ->first()
            );
        $valuation_files = DB::getPdo()->lastInsertId();
        DB::table('valuation_income')
            ->insert(
                (array) DB::table('valuation_income')
                    ->where('valuation_id', '=', $id)
                    ->select('monthly_rent', 'valuation_id', 'gross_annual', 'less_vacancy_allowance', 'effective_gross', 'total_annual_land_tax', 'replacement_reserve', 'insurance', 'utilities', 'maintenance', 'facility_management', 'other_expenses', 'total_expenses', 'net_before_despreciation', 'capitalization_rate', 'capitalization_value', 'comment_income_approach', 'created_at', 'updated_at', 'show_in_pdf_income')
                    ->first()
            );
        $valuation_income = DB::getPdo()->lastInsertId();
        DB::table('valuation_markets')
            ->insert(
                (array) DB::table('valuation_markets')
                    ->where('valuation_id', '=', $id)
                    ->select('adverse_influences_area', 'valuation_id', 'market_conditions_trends', 'market_uncertainty', 'created_at', 'updated_at')
                    ->first()
            );
        $valuation_markets = DB::getPdo()->lastInsertId();
        DB::table('valuation_sizes')
            ->insert(
                (array) DB::table('valuation_sizes')
                    ->where('valuation_id', '=', $id)
                    ->select('room_id', 'valuation_id', 'room_name', 'floor_id', 'floor_name', 'width', 'length', 'is_active', 'created_at', 'updated_at')
                    ->first()
            );
        $valuation_sizes = DB::getPdo()->lastInsertId();

        DB::table('valuation_custom_rooms')
            ->insert(
                (array) DB::table('valuation_custom_rooms')
                    ->where('valuation_id', '=', $id)
                    ->select('name', 'valuation_id', 'created_at', 'updated_at')
                    ->first()
            );

        $valuation_custom_rooms = DB::getPdo()->lastInsertId();
        $update                       = array('valuation_id' => $valuation_id);
        DB::enableQueryLog(); // Enable query log
        $affectedRows1                = ValuationComparableNotes::where('id', $valuation_comps_notes)->update($update);
        $affectedRows2                = ValuationCost::where('id', $valuation_cost)->update($update);
        $affectedRows3                = ValuationCustomRoom::where('id', $valuation_custom_rooms)->update($update);
        $affectedRows3                = ValuationFiles::where('id', $valuation_files)->update($update);
        $affectedRows4                = ValuationIncome::where('id', $valuation_income)->update($update);
        $affectedRows5                = ValuationMarket::where('id', $valuation_markets)->update($update);
        $affectedRows6                = ValuationSize::where('id', $valuation_sizes)->update($update);
        //dd(DB::getQueryLog()); // Show results of log

        return Redirect::back()->withSuccess([' Successfully Copied']);
    }
    public function valuationPDFFormat2($id)
    {

        $features_subgrp = Options::join('re_features_option_groups', 're_features.re_feature_option_group_id', '=', 're_features_option_groups.id')
            ->select('re_features.*', 're_features_option_groups.name as option_name', 're_features_option_groups.mandatory', 're_features_option_groups.multiselect_integer', 're_features_option_groups.type')
            ->where('re_features.status', 'published')
            ->where('re_features.active', 1)
            ->where('re_features_option_groups.is_main_group', 0)
            ->where('re_features_option_groups.table_name1', 'valuations')
            ->get();

        $contact_categories = Options::join('re_features_option_groups', 're_features.re_feature_option_group_id', '=', 're_features_option_groups.id')
            ->select('re_features.*', 're_features_option_groups.name as option_name', 're_features_option_groups.mandatory', 're_features_option_groups.multiselect_integer', 're_features_option_groups.type')
            ->where('re_features.status', 'published')
            ->where('re_features.active', 1)
            ->where('re_features_option_groups.is_main_group', 0)
            ->where('re_features_option_groups.name', 'Contacts-Category')
            ->get();
        $valuations  = DB::table('valuations')->where('id', $id)->first();


        if ($valuations->client != "NULL") {
            $clients = json_decode($valuations->client);
        }
        if ($valuations->appraiser != "NULL") {
            $appraise = json_decode($valuations->appraiser);
        }
        if ($valuations->applicant != "NULL") {
            $applicant = json_decode($valuations->applicant);
        }
        if ($valuations->property != "NULL") {
            $property = json_decode($valuations->property);
        }
        if ($valuations->neighbourhood != "NULL") {
            $neighbourhood = json_decode($valuations->neighbourhood);
        }
        if ($valuations->land != "NULL") {
            $land = json_decode($valuations->land);
        }
        if ($valuations->improvements != "NULL") {
            $improvements = json_decode($valuations->improvements);
        }
        if ($valuations->supervisor != "NULL") {
            $supervisor = json_decode($valuations->supervisor);
        }
        $valuation_cost     = ValuationCost::where('valuation_id', $id)->first();
        $valuation          = Valuation::findOrFail($id);
        $category           = Category::get();
        view()->share('valuations.valuation_requests.valuations', [
            'valuation'          => Valuation::findOrFail($id),
            'appraisers'         => User::get()->where('role_id', 1),
            'features_subgrp'    => $features_subgrp,
            'counrtries'         => Country::get(),
            'cities'             => City::get(),
            'category'           => Category::get(),
            'contacts'           => CrmContacts::all(),
            'contact_categories' => $contact_categories,
            'clients'            => $clients,
            'appraise'           => $appraise,
            'applicant'          => $applicant,
            'property'           => $property,
            'neighbourhood'      => $neighbourhood,
            'land'               => $land,
            'improvements'       => $improvements,
        ]);
        $appraisers         = User::get()->where('role_id', 1);
        $valuation_size        = ValuationSize::where('valuation_id', $id)->where('is_active', 1)->with('room', 'floor')->get();

        if ($valuations->comparables != "NULL") {
            $comparables = json_decode($valuation->comparables);
        }
        $comparable_notes = ValuationComparableNotes::where('valuation_id', $id)->first();
        $utilities = Options::join('re_features_option_groups', 're_features.re_feature_option_group_id', '=', 're_features_option_groups.id')
            ->select('re_features.*', 're_features_option_groups.name as option_name', 're_features_option_groups.mandatory', 're_features_option_groups.multiselect_integer', 're_features_option_groups.type')
            ->where('re_features.status', 'published')
            ->where('re_features.active', 1)
            ->where('re_features_option_groups.is_main_group', 0)
            ->where('re_features_option_groups.table_name1', 'valuations')
            ->where('re_features_option_groups.name', 'Utilities')
            ->where('re_features_option_groups.type', 'checkbox')
            ->get();
        $features = Options::join('re_features_option_groups', 're_features.re_feature_option_group_id', '=', 're_features_option_groups.id')
            ->select('re_features.*', 're_features_option_groups.name as option_name', 're_features_option_groups.mandatory', 're_features_option_groups.multiselect_integer', 're_features_option_groups.type')
            ->where('re_features.status', 'published')
            ->where('re_features.active', 1)
            ->where('re_features_option_groups.is_main_group', 0)
            ->where('re_features_option_groups.table_name1', 'valuations')
            ->where('re_features_option_groups.name', 'Features')
            ->where('re_features_option_groups.type', 'checkbox')
            ->get();
        $flooring = Options::join('re_features_option_groups', 're_features.re_feature_option_group_id', '=', 're_features_option_groups.id')
            ->select('re_features.*', 're_features_option_groups.name as option_name', 're_features_option_groups.mandatory', 're_features_option_groups.multiselect_integer', 're_features_option_groups.type')
            ->where('re_features.status', 'published')
            ->where('re_features.active', 1)
            ->where('re_features_option_groups.is_main_group', 0)
            ->where('re_features_option_groups.table_name1', 'valuations')
            ->where('re_features_option_groups.name', 'Flooring')
            ->where('re_features_option_groups.type', 'checkbox')
            ->get();
        $built_in_extras = Options::join('re_features_option_groups', 're_features.re_feature_option_group_id', '=', 're_features_option_groups.id')
            ->select('re_features.*', 're_features_option_groups.name as option_name', 're_features_option_groups.mandatory', 're_features_option_groups.multiselect_integer', 're_features_option_groups.type')
            ->where('re_features.status', 'published')
            ->where('re_features.active', 1)
            ->where('re_features_option_groups.is_main_group', 0)
            ->where('re_features_option_groups.table_name1', 'valuations')
            ->where('re_features_option_groups.name', 'Built In Extras')
            ->where('re_features_option_groups.type', 'checkbox')
            ->get();
        $foundation_walls = Options::join('re_features_option_groups', 're_features.re_feature_option_group_id', '=', 're_features_option_groups.id')
            ->select('re_features.*', 're_features_option_groups.name as option_name', 're_features_option_groups.mandatory', 're_features_option_groups.multiselect_integer', 're_features_option_groups.type')
            ->where('re_features.status', 'published')
            ->where('re_features.active', 1)
            ->where('re_features_option_groups.is_main_group', 0)
            ->where('re_features_option_groups.table_name1', 'valuations')
            ->where('re_features_option_groups.name', 'Foundation Walls')
            ->where('re_features_option_groups.type', 'checkbox')
            ->get();
        $water_heater = Options::join('re_features_option_groups', 're_features.re_feature_option_group_id', '=', 're_features_option_groups.id')
            ->select('re_features.*', 're_features_option_groups.name as option_name', 're_features_option_groups.mandatory', 're_features_option_groups.multiselect_integer', 're_features_option_groups.type')
            ->where('re_features.status', 'published')
            ->where('re_features.active', 1)
            ->where('re_features_option_groups.is_main_group', 0)
            ->where('re_features_option_groups.table_name1', 'valuations')
            ->where('re_features_option_groups.name', 'Water Heater')
            ->where('re_features_option_groups.type', 'checkbox')
            ->get();
        $heating = Options::join('re_features_option_groups', 're_features.re_feature_option_group_id', '=', 're_features_option_groups.id')
            ->select('re_features.*', 're_features_option_groups.name as option_name', 're_features_option_groups.mandatory', 're_features_option_groups.multiselect_integer', 're_features_option_groups.type')
            ->where('re_features.status', 'published')
            ->where('re_features.active', 1)
            ->where('re_features_option_groups.is_main_group', 0)
            ->where('re_features_option_groups.table_name1', 'valuations')
            ->where('re_features_option_groups.name', 'Healing/Cooling System')
            ->where('re_features_option_groups.type', 'checkbox')
            ->get();
        $attachment = Options::join('re_features_option_groups', 're_features.re_feature_option_group_id', '=', 're_features_option_groups.id')
            ->select('re_features.*', 're_features_option_groups.name as option_name', 're_features_option_groups.mandatory', 're_features_option_groups.multiselect_integer', 're_features_option_groups.type')
            ->where('re_features.status', 'published')
            ->where('re_features.active', 1)
            ->where('re_features_option_groups.is_main_group', 0)
            ->where('re_features_option_groups.table_name1', 'valuations')
            ->where('re_features_option_groups.name', 'Attachments')
            ->where('re_features_option_groups.type', 'checkbox')
            ->get();
        $sizes = DB::select(DB::raw("SELECT SUM(valuation_sizes.width) as width,SUM(valuation_sizes.length) as length,valuation_sizes.room_id,re_features.name FROM `valuation_sizes` JOIN re_features ON re_features.id = valuation_sizes.room_id WHERE valuation_sizes.valuation_id='$id' GROUP BY room_id"));
        $comparable_notes = ValuationComparableNotes::where('valuation_id', $id)->first();
        if (@$comparable_notes->attachments != "NULL") {
            $attachments = json_decode(@$comparable_notes->attachments);
        }
        if (@$valuations->rooms != "NULL") {
            $rooms = json_decode(@$valuations->rooms);
        }
        if (@$valuation->comparables_land != "NULL") {
            $comparables_land = json_decode(@$valuation->comparables_land);
        }
        $valuation_cost     = ValuationCost::where('valuation_id', $id)->first();
        $pdf = App::make('dompdf.wrapper');
        $view = 'valuations.valuation_requests.valuation_pdf_2';
        $image = 'https://ramsay-assets.s3-us-west-2.amazonaws.com/letterheads/RPS+Logo.png';
        $footer = 'https://ramsay-assets.s3-us-west-2.amazonaws.com/letterheads/Letterhead-footer.png';
        $color = '#006514';
        $pdf->loadView($view, compact('color', 'footer', 'image', 'clients', 'appraise', 'applicant', 'property', 'valuation', 'features_subgrp', 'category', 'neighbourhood', 'land', 'improvements', 'valuation_cost', 'valuation_size', 'comparables', 'comparable_notes', 'utilities', 'features', 'flooring', 'built_in_extras', 'foundation_walls', 'water_heater', 'heating', 'supervisor', 'attachments', 'attachment', 'rooms', 'appraisers', 'valuation_cost', 'sizes', 'comparables_land'))
            ->setOptions(['dpi' => 100, 'defaultFont' => 'ipag', 'isRemoteEnabled' => true, 'enable_css_float' => true])
            ->setPaper('A4', 'portrait');
        //$pdf->get_option('enable_css_float');
        return $pdf->stream();
    }

    public function getPDFIntoText($id)
    {
        return view(
            'valuations.valuation_requests.valuation_format',
            [
                'valuation' => Valuation::findOrFail($id),

            ]
        );
    }
    public function PDFValuationText(Request $request)
    {
        $valuation_id                 = $request->input('valuation_id');
        $data                         = array(
            'intro_text_pdf2' => $request->input('intro_text_pdf2'),
            'purpose_appraisal_pdf2' => $request->input('purpose_appraisal_pdf2'),
            'methodology_pdf2'     => $request->input('methodology_pdf2'),
            'planning_zoning_pdf2' => $request->input('planning_zoning_pdf2'),
            'parish_report_pdf2' => $request->input('parish_report_pdf2'),
            'area_report_pd2'    => $request->input('area_report_pd2'),
            'site_pdf2'          => $request->input('site_pdf2'),
            'use_pdf2'           => $request->input('use_pdf2'),
            'environmental_issues_pdf2'           => $request->input('environmental_issues_pdf2'),
            'subject_property_pdf2'               => $request->input('subject_property_pdf2'),
            'methods_valuation_pdf2'              => $request->input('methods_valuation_pdf2'),
            'limiting_conditions'                 => $request->input('limiting_conditions'),
            'basis_valuation'                 => $request->input('basis_valuation'),
            'interest_valuation'                 => $request->input('interest_valuation'),
            'executive_summary'                 => $request->input('executive_summary'),
            'title_pdf'                 => $request->input('title_pdf'),
            'highways'                 => $request->input('highways'),
            'sustainability'                 => $request->input('sustainability'),
            'sources_info'                 => $request->input('sources_info'),
            'market_commentry'                 => $request->input('market_commentry'),
            'summary_key'                 => $request->input('summary_key'),
        );
        $affectedRows                 = Valuation::where('id', $valuation_id)->update($data);
        if ($affectedRows) {
            return Redirect::back()->withSuccess([' Successfully Updated']);
        } else {
            return Redirect::back()->withErrors(['Error in Updating Data ! Try again Later']);
        }
    }
    public function saveValuationAttachments(Request $request)
    {
        $additional_sales                = $request->input('additional_sales');
        $extra_ordinary_items_addendum   = $request->input('extra_ordinary_items_addendum');
        $narrative_addendum              = $request->input('narrative_addendum');
        $valuation_id       = $request->input('valuation_id');
        $data               = array(
            'additional_sales'               => $additional_sales,
            'extra_ordinary_items_addendum' => $extra_ordinary_items_addendum,
            'narrative_addendum'            => $narrative_addendum
        );
        $affectedRows       = Valuation::where('id', $valuation_id)->update($data);

        return redirect('valuations/' . $request->input('valuation_id') . '/modify/media#valuations-attachments')->withSuccess(__('Successfully Updated  Data.'));
    }
    public function saveValuationSketchMap(Request $request)
    {
        if ($request->hasFile('sketch')) {
            $image          =  $request->file('sketch');
            $path           =  Storage::disk('s3')->put('valuations/sketch-map', $image, 'public');
            $path           =  Storage::disk('s3')->url($path);
        }
        $valuation_id       = $request->input('valuation_id');
        $data_image         = array('sketch_map' => $path);
        $affectedRows       = Valuation::where('id', $valuation_id)->update($data_image);

        return redirect('valuations/' . $request->input('valuation_id') . '/modify/media#valuation-sketch-map')->withSuccess(__('Successfully Updated  Data.'));
    }
    public function viewComparables(Request $request)
    {
        $comparable = Comparables::findOrFail($request->id);
        return view('valuations.valuation_requests.comparables_view', [
            'comparable'          => $comparable,
        ]);
    }
    public function getFinalPage(Request $request)
    {
        $comparable_notes = ValuationComparableNotes::where('valuation_id', $request->id)->first();
        $features_subgrp = Options::join('re_features_option_groups', 're_features.re_feature_option_group_id', '=', 're_features_option_groups.id')
            ->select('re_features.*', 're_features_option_groups.name as option_name', 're_features_option_groups.mandatory', 're_features_option_groups.multiselect_integer', 're_features_option_groups.type')
            ->where('re_features.status', 'published')
            ->where('re_features.active', 1)
            ->where('re_features_option_groups.is_main_group', 0)
            ->where('re_features_option_groups.table_name1', 'valuations')
            ->get();
        $valuation          = Valuation::findOrFail($request->id);
        //        dd($valuation->comparables);
        if (@$valuation->comparables != "NULL") {
            $comparables = json_decode(@$valuation->comparables);
        }
        if (@$comparable_notes->attachments != "NULL") {
            $attachments = json_decode(@$comparable_notes->attachments);
        }
        if (@$valuation->property != "NULL") {
            $property = json_decode(@$valuation->property);
        }

        if (@$valuation->improvements != "NULL") {
            $improvements = json_decode(@$valuation->improvements);
        }
        return view('valuations.valuation_requests.valuations_lastpage', [
            'valuation'          => Valuation::findOrFail($request->id),
            'features_subgrp'    => $features_subgrp,
            'comparable_notes'   => $comparable_notes,
            'comparables'        => $comparables,
            'attachments'        => $attachments,
            'property'           => $property,
            'improvements'       => $improvements,

        ]);
    }
    public function saveCertifications(Request $request)
    {
        $notes = [];
        if ($request->has('attachments')) {
            $attachments = $request->input('attachments');
            for ($k = 0; $k < count($attachments); $k++) {


                $notes['attachments'][$k]['id']    = $attachments[$k];
                $notes['attachments'][$k]['value'] = $this->getFeaturNameByID($attachments[$k]);
            }
        }
        $valuation_notes              = ValuationComparableNotes::updateOrCreate(
            ['valuation_id'                      => $request->input('valuation_id')],


            [
                'certification_statement'        => $request->input('certification_statement'),
                'assumptions_living_conditions'  => $request->input('assumptions_living_conditions'),
                'assumptions_addendum'           => $request->input('assumptions_addendum'),
                'hypothetical_conditions'        => $request->input('hypothetical_conditions'),
                'hypothetical_addendum'          => $request->input('hypothetical_addendum'),
                'jursidical_exception'           => $request->input('jursidical_exception'),
                'jursidical_addendum'            => $request->input('jursidical_addendum'),
                'site_visit_date'                => $request->input('site_visit_date'),
                'valuation_date'                 => $request->input('valuation_date'),
                'final_value'                    => $request->input('final_value'),
                'supervisiory_appraiser_certification'  => $request->input('supervisiory_appraiser_certification'),


            ]
        );

        $data_image         = array('attachments' => json_encode($notes));
        $affectedRows       = ValuationComparableNotes::where('id', $valuation_notes->id)->update($data_image);

        return redirect('valuations/' . $request->input('valuation_id') . '/modify/finalpage')->withSuccess(__('Successfully Updated Data.'));
    }
	
	/**
     * Generate comprehensive JSON data for valuation document generation
     * 
     * @param int $id Valuation ID
     * @return array JSON data structure
     */
    private function generateValuationJSON($id)
    {
        $valuation = Valuation::findOrFail($id);
        $category = Category::find($valuation->category_id);
        
        // Get property from re_properties if property_id exists
        $re_property = null;
        if ($valuation->property_id) {
            $re_property = DB::table('re_properties')->where('id', $valuation->property_id)->first();
        }
        
        // Decode JSON fields
        $clients = null;
        $appraise = null;
        $applicant = null;
        $property = null;
        $neighbourhood = null;
        $land = null;
        $improvements = null;
        $supervisor = null;
        $comparables = null;
        $comparables_land = null;
        $rooms = null;
        $sizes = null;
        $custom_rooms = null;
        
        if ($valuation->client != "NULL" && !empty($valuation->client)) {
            $clients = json_decode($valuation->client);
        }
        if ($valuation->appraiser != "NULL" && !empty($valuation->appraiser)) {
            $appraise = json_decode($valuation->appraiser);
        }
        if ($valuation->applicant != "NULL" && !empty($valuation->applicant)) {
            $applicant = json_decode($valuation->applicant);
        }
        if ($valuation->property != "NULL" && !empty($valuation->property)) {
            $property = json_decode($valuation->property);
        }
        if ($valuation->neighbourhood != "NULL" && !empty($valuation->neighbourhood)) {
            $neighbourhood = json_decode($valuation->neighbourhood);
        }
        if ($valuation->land != "NULL" && !empty($valuation->land)) {
            $land = json_decode($valuation->land);
        }
        if ($valuation->improvements != "NULL" && !empty($valuation->improvements)) {
            $improvements = json_decode($valuation->improvements);
        }
        if ($valuation->supervisor != "NULL" && !empty($valuation->supervisor)) {
            $supervisor = json_decode($valuation->supervisor);
        }
        if ($valuation->comparables != "NULL" && !empty($valuation->comparables)) {
            $comparables = json_decode($valuation->comparables);
        }
        if ($valuation->comparables_land != "NULL" && !empty($valuation->comparables_land)) {
            $comparables_land = json_decode($valuation->comparables_land);
        }
        if ($valuation->rooms != "NULL" && !empty($valuation->rooms)) {
            $rooms = json_decode($valuation->rooms);
        }
        if ($valuation->size != "NULL" && !empty($valuation->size)) {
            $sizes = json_decode($valuation->size);
        }
        if ($valuation->custom_rooms != "NULL" && !empty($valuation->custom_rooms)) {
            $custom_rooms = json_decode($valuation->custom_rooms);
        }
        
        // Get related data
        $valuation_cost = ValuationCost::where('valuation_id', $id)->first();
        $valuation_income = ValuationIncome::where('valuation_id', $id)->first();
        $valuation_market = ValuationMarket::where('valuation_id', $id)->first();
        $valuation_size = ValuationSize::where('valuation_id', $id)->where('is_active', 1)->with('room', 'floor')->get();
        $comparable_notes = ValuationComparableNotes::where('valuation_id', $id)->first();
        
        // Get appraiser user data
        $appraiser_user = null;
        if ($valuation->appraiser_id) {
            $appraiser_user = User::find($valuation->appraiser_id);
        }
        
        // Get valuation request details if valuation_request_id exists
        $valuation_request = null;
        $valuation_request_address = null;
        if ($valuation->valuation_request_id) {
            $valuation_request = ValuationRequest::with('category', 'status', 'address')->find($valuation->valuation_request_id);
            if ($valuation_request && $valuation_request->address) {
                $valuation_request_address = $valuation_request->address;
            }
        }
        
        // Get city/parish name
        $parish_name = null;
        $city_name = null;
        if ($valuation->city_municipality) {
            $city = City::find($valuation->city_municipality);
            $parish_name = $city ? $city->name : $valuation->city_municipality;
            $city_name = $city ? $city->name : ($valuation->city_municipality ?? null);
        }
        
        // Build property address
        $property_address = '';
        if ($property) {
            $address_parts = array_filter([
                $property->property_apartment_no ?? '',
                $property->property_street_address ?? '',
                $property->property_city ?? '',
                $property->property_parish ?? '',
                $property->property_region ?? '',
                $property->property_county ?? ''
            ]);
            $property_address = implode(', ', $address_parts);
        } elseif ($re_property) {
            $property_address = $re_property->location ?? '';
        }
        
        // Get property owner (assuming it's the applicant)
        $property_owner_first_name = null;
        $property_owner_last_name = null;
        if ($applicant && is_array($applicant) && isset($applicant[0])) {
            $property_owner_first_name = $applicant[0]->applicant_first_name ?? null;
            $property_owner_last_name = $applicant[0]->applicant_last_name ?? null;
        }
        
        // Get valuation date and site visit date
        $valuation_date_raw = $comparable_notes->valuation_date ?? $valuation->date ?? null;
        $site_visit_date_raw = $comparable_notes->site_visit_date ?? null;
        
        // Format dates to show only date (no time)
        $valuation_date = null;
        if ($valuation_date_raw) {
            try {
                $valuation_date = \Carbon\Carbon::parse($valuation_date_raw)->format('Y-m-d');
            } catch (\Exception $e) {
                // If parsing fails, try to extract just the date part
                $valuation_date = substr($valuation_date_raw, 0, 10);
            }
        }
        
        $site_visit_date = null;
        if ($site_visit_date_raw) {
            try {
                $site_visit_date = \Carbon\Carbon::parse($site_visit_date_raw)->format('Y-m-d');
            } catch (\Exception $e) {
                // If parsing fails, try to extract just the date part
                $site_visit_date = substr($site_visit_date_raw, 0, 10);
            }
        }
        
        // Get appraiser name
        $appraiser_name = null;
        if ($appraise && is_array($appraise) && isset($appraise[0])) {
            $appraiser_name = trim(($appraise[0]->appraiser_first_name ?? '') . ' ' . ($appraise[0]->appraiser_last_name ?? ''));
        } elseif ($appraiser_user) {
            $appraiser_name = trim(($appraiser_user->first_name ?? '') . ' ' . ($appraiser_user->last_name ?? ''));
        }
        
        // Extract "Other" comment for Renewable Energy Source (Improvements)
        $renewable_energy_source_other = null;
        if ($improvements && isset($improvements->renewable_energy_source) && is_array($improvements->renewable_energy_source)) {
            foreach ($improvements->renewable_energy_source as $resItem) {
                if (is_object($resItem) && isset($resItem->Other) && $resItem->Other !== '') {
                    $renewable_energy_source_other = $resItem->Other;
                    break;
                }
            }
        }
        
        // Get logo URL - use the logo from PDF template or admin settings
        $logo_url = null;
        // Try to get admin logo from settings first
        if (function_exists('setting')) {
            $admin_logo = setting('admin_logo');
            if ($admin_logo && !empty($admin_logo)) {
                // If RvMedia is available, use it to get the full URL
                if (class_exists('\Botble\Media\Facades\RvMedia')) {
                    $logo_url = \Botble\Media\Facades\RvMedia::getImageUrl($admin_logo);
                } else {
                    $logo_url = $admin_logo;
                }
            }
        }
        // Fallback to the logo used in PDF templates if no admin logo is set
        if (empty($logo_url)) {
            $logo_url = 'https://ramsay-assets.s3.us-west-2.amazonaws.com/pdf-3.png';
        }

        // Get PDF banner URL (image used on the first page of the PDF)
        // Currently this is hard-coded in the Blade view:
        // admin/resources/views/valuations/valuation_requests/pdf-new.blade.php
        // <img src="https://ramsay-assets.s3.us-west-2.amazonaws.com/pdf-banner.png" ...>
        // If needed in future, this can be made configurable via settings, similar to the logo.
        $pdf_banner_url = 'https://ramsay-assets.s3.us-west-2.amazonaws.com/pdf-banner.png';
        
        // Insurance reinstatement value (same as shown on PDF from valuation_income.insurance)
        $insurance_reinstatement_value = $valuation_income ? ($valuation_income->insurance ?? null) : null;

        // Build JSON structure
        $jsonData = [
            // Logo and banner URLs for template use
            'logo_url' => $logo_url,
            'pdf_banner_url' => $pdf_banner_url,
            
            // Insurance Reinstatement Value (from Valuation Income / Size page)
            'insurance_reinstatement_value' => $insurance_reinstatement_value,
            
            // Basic Property Information
            'property_basic' => [
                'property_name' => $re_property->name ?? null,
                'property_address' => $property_address ?: null,
                'property_owner' => [
                    'first_name' => $property_owner_first_name,
                    'last_name' => $property_owner_last_name,
                    'full_name' => trim(($property_owner_first_name ?? '') . ' ' . ($property_owner_last_name ?? '')) ?: null
                ],
                'parish_name' => $parish_name,
                'city_name' => $city_name,
                'valuation_date' => $valuation_date,
                'appraiser_name' => $appraiser_name,
                'site_visit_date' => $site_visit_date,
                'category' => $category ? $category->name : null,
                'category_id' => $valuation->category_id ?? null,
                'category_details' => $category ? [
                    'id' => $category->id ?? null,
                    'name' => $category->name ?? null,
                    'description' => $category->description ?? null,
                    'parent_id' => $category->parent_id ?? null,
                    'icon' => $category->icon ?? null,
                    'is_featured' => $category->is_featured ?? null,
                    'order' => $category->order ?? null,
                    'is_default' => $category->is_default ?? null,
                    'status' => $category->status ?? null
                ] : null
            ],

            // Original Valuation Request Details (if this valuation was created from a request)
            'valuation_request' => $valuation_request ? [
                'id' => $valuation_request->id ?? null,
                'first_name' => $valuation_request->first_name ?? null,
                'last_name' => $valuation_request->last_name ?? null,
                'phone' => $valuation_request->phone ?? null,
                'email' => $valuation_request->email ?? null,
                'category_id' => $valuation_request->category_id ?? null,
                'category' => $valuation_request->category ? [
                    'id' => $valuation_request->category->id ?? null,
                    'name' => $valuation_request->category->name ?? null,
                ] : null,
                'status_id' => $valuation_request->status_id ?? null,
                'status' => $valuation_request->status ? [
                    'id' => $valuation_request->status->id ?? null,
                    'name' => $valuation_request->status->status_type ?? $valuation_request->status->status ?? null,
                    'class_name' => $valuation_request->status->class_name ?? null,
                ] : null,
                'year_built' => $valuation_request->year_built ?? null,
                'number_bedroom' => $valuation_request->number_bedroom ?? null,
                'number_bathroom' => $valuation_request->number_bathroom ?? null,
                'square' => $valuation_request->square ?? null,
                'remarks' => $valuation_request->remarks ?? null,
                'proposed_time' => $valuation_request->proposed_time ?? null,
                'address' => $valuation_request_address ? [
                    'line1' => $valuation_request_address->line1 ?? null,
                    'line2' => $valuation_request_address->line2 ?? null,
                    'landmark' => $valuation_request_address->landmark ?? null,
                    'city_id' => $valuation_request_address->city_id ?? null,
                    'city_name' => $valuation_request_address->city_name ?? null,
                    'state_id' => $valuation_request_address->state_id ?? null,
                    'state_name' => $valuation_request_address->state_name ?? null,
                    'zip_code' => $valuation_request_address->zip_code ?? null,
                    'country_id' => $valuation_request_address->country_id ?? null,
                    'country_name' => $valuation_request_address->country_name ?? null,
                    'latitude' => $valuation_request_address->latitude ?? null,
                    'longitude' => $valuation_request_address->longitude ?? null,
                ] : null,
            ] : null,
            
            // Client Details
            'client_details' => $clients && is_array($clients) && isset($clients[0]) ? [
                'first_name' => $clients[0]->client_first_name ?? null,
                'last_name' => $clients[0]->client_last_name ?? null,
                'company_name' => $clients[0]->client_company_name ?? null, 
                'title' => @$clients[0]->client_title ?? null,
                'phone' => $clients[0]->client_phone ?? null,
                'email' => $clients[0]->client_email ?? null,
                'address' => $clients[0]->client_address ?? null,
                'city' => $clients[0]->client_city ?? null,
                'parish' => $clients[0]->client_parish ?? null,
                'country' => $clients[0]->client_country ?? null,
                'latitude' => $clients[0]->latitude ?? null,
                'longitude' => $clients[0]->longitude ?? null
            ] : null,
            
            // Appraiser Details
            'appraiser_details' => $appraise && is_array($appraise) && isset($appraise[0]) ? [
                'first_name' => $appraise[0]->appraiser_first_name ?? null,
                'last_name' => $appraise[0]->appraiser_last_name ?? null,
                'company_name' => $appraise[0]->appraiser_company_name ?? null,
                'title' => @$appraise[0]->appraiser_title ?? null,
                'phone' => $appraise[0]->appraiser_phone ?? null,
                'email' => $appraise[0]->appraiser_email ?? null,
                'address' => $appraise[0]->appraiser_address ?? null,
                'city' => $appraise[0]->appraiser_city ?? null,
                'parish' => $appraise[0]->appraiser_parish ?? null,
                'country' => $appraise[0]->appraiser_country ?? null
            ] : null,
            
            // Supervisor Details
            'supervisor_details' => $supervisor && is_array($supervisor) && isset($supervisor[0]) ? [
                'first_name' => $supervisor[0]->supervisor_first_name ?? null,
                'last_name' => $supervisor[0]->supervisor_last_name ?? null,
                'company_name' => $supervisor[0]->supervisor_company_name ?? null,
                'title' => @$supervisor[0]->supervisor_title ?? null,
                'phone' => $supervisor[0]->supervisor_phone ?? null,
                'email' => $supervisor[0]->supervisor_email ?? null,
                'address' => $supervisor[0]->supervisor_address ?? null,
                'city' => $supervisor[0]->supervisor_city ?? null,
                'parish' => $supervisor[0]->supervisor_parish ?? null,
                'country' => $supervisor[0]->supervisor_country ?? null
            ] : null,
            
            // Applicant Details
            'applicant_details' => $applicant && is_array($applicant) && isset($applicant[0]) ? [
                'first_name' => $applicant[0]->applicant_first_name ?? null,
                'last_name' => $applicant[0]->applicant_last_name ?? null,
                'company_name' => $applicant[0]->applicant_company_name ?? null,
                'title' => @$applicant[0]->applicant_title ?? null,
                'phone' => $applicant[0]->applicant_phone ?? null,
                'email' => $applicant[0]->applicant_email ?? null,
                'address' => $applicant[0]->applicant_address ?? null,
                'city' => $applicant[0]->applicant_city ?? null,
                'parish' => $applicant[0]->applicant_parish ?? null,
                'country' => $applicant[0]->applicant_country ?? null
            ] : null,
            
            // Property Details
            'property_details' => $property ? [
                'property_city' => $property->property_city ?? null,
                'property_parish' => $property->property_parish ?? null,
                'property_region' => $property->property_region ?? null,
                'property_county' => $property->property_county ?? null,
                'property_district' => $property->property_district ?? null,
                'property_latitude' => $property->property_latitude ?? null,
                'property_longitude' => $property->property_longitude ?? null,
                'property_cadastral_no' => $property->property_cadastral_no ?? null,
                'property_house_no' => $property->property_house_no ?? null,
                'property_apartment_no' => $property->property_apartment_no ?? null,
                'property_no' => $property->property_no ?? null,
                'property_block_no' => $property->property_block_no ?? null,
                'property_parcel' => $property->property_parcel ?? null,
                'property_volume' => $property->property_volume ?? null,
                'property_folio' => $property->property_folio ?? null,
                'property_street_address' => $property->property_street_address ?? null,
                'caveat_property_title' => $property->caveat_property_title ?? null,
                'subject_of_interest' => $property->subject_of_interest ?? null,
                'purpose_of_appraisal' => $property->purpose_of_appraisal ?? null,
                'property_right_appraisel' => $property->property_right_appraisel ?? null,
                'intended_use_of_appraisal' => $property->intended_use_of_appraisal ?? null,
                'requested_by' => $property->requested_by ?? null,
                'appraisel_market_value' => $property->appraisel_market_value ?? null,
                'highest_and_best_use_property' => $property->highest_and_best_use_property ?? null,
                'legal_description' => $valuation->legal_decription ?? null,
                'title_reference' => $valuation->title_reference ?? null,
                'existing_use' => $valuation->existing_use ?? null,
                'occupied_by' => $valuation->occupied_by ?? null,
                'gmap_address' => $valuation->gmap_address ?? null,
                'comment_property_details' => $valuation->comment_property_details ?? null
            ] : null,
            
            // Neighbourhood Details
            'neighbourhood_details' => $neighbourhood ? [
                'adverser_influences' => $neighbourhood->adverser_influences ?? null,
                'present_land_of_use_1family' => $neighbourhood->present_land_of_use_1family ?? null,
                'present_land_of_use_2family' => $neighbourhood->present_land_of_use_2family ?? null,
                'present_land_of_use_multifamily' => $neighbourhood->present_land_of_use_multifamily ?? null,
                'present_land_of_use_na' => $neighbourhood->present_land_of_use_na ?? null,
                'property_age_range_from' => $neighbourhood->property_age_range_from ?? null,
                'property_age_range_to' => $neighbourhood->property_age_range_to ?? null,
                'property_price_rage_from' => $neighbourhood->property_price_rage_from ?? null,
                'property_price_rage_to' => $neighbourhood->property_price_rage_to ?? null,
                'neighbourhood_rating' => $neighbourhood->neighbourhood_rating ?? null,
                'nature_of_district' => $neighbourhood->nature_of_district ?? null,
                'trend_of_district' => $neighbourhood->trend_of_district ?? null,
                'built_up' => $neighbourhood->built_up ?? null,
                'confirmity_age' => $neighbourhood->confirmity_age ?? null,
                'confirmity_condition' => $neighbourhood->confirmity_condition ?? null,
                'confirmity_size' => $neighbourhood->confirmity_size ?? null,
                'land_use_change' => $neighbourhood->land_use_change ?? null,
                'market_overview_supply' => $neighbourhood->market_overview_supply ?? null,
                'market_overview_demand' => $neighbourhood->market_overview_demand ?? null,
                'price_of_trends' => $neighbourhood->price_of_trends ?? null,
                'predominant_occupancy' => $neighbourhood->predominant_occupancy ?? null,
                'distance_to' => $neighbourhood->distance_to ?? null,
                'topography' => $land ? ($land->typography ?? null) : null, // Topography (from land/site details)
                'effective_age' => $improvements->effective_age ?? null, // Approximate age of property (from improvements)
                'remaining_economic_life' => $improvements->remaining_economic_life ?? null, // Remaining Economic Life of the property (from improvements)
                'comments_on_neighbouhood' => $valuation->comment_neighbourhood ?? null
            ] : null,
            
            // Land/Site Details
            'land_details' => $land ? [
                'valuation_no' => $valuation_cost->valuation_id ?? $valuation->id ?? null,
                'land_tax_plot_financial_year' => $land->land_tax_plot_financial_year ?? null,
                'land_tax_plot_map_reference_no' => $land->land_tax_plot_map_reference_no ?? null,
                'land_tax_plot_site_value' => $land->land_tax_plot_site_value ?? null,
                'land_tax_plot_improved_value' => $land->land_tax_plot_improved_value ?? null,
                'land_tax_plot_implied_bidg_value' => $land->land_tax_plot_implied_bidg_value ?? null,
                'land_tax_plot_annual_land_tax' => $land->land_tax_plot_annual_land_tax ?? null,
                'source' => $land->source ?? null,
                'zoning_compliance' => $land->zoning_compliance ?? null,
                'configuration' => $land->configuration ?? null,
                'current_zoning' => $land->current_zoning ?? null,
                'land_site' => $land->land_site ?? null,
                'parking' => $land->parking ?? null,
                'easements' => $land->easements ?? null,
                'surface' => $land->surface ?? null,
                'land_data_source' => $land->land_data_source ?? null,
                'improvement_type' => $land->improvement_type ?? null,
                'typography' => $land->typography ?? null,
                'landscaping' => $land->landscaping ?? null,
                'comment_land' => $valuation->comment_land ?? null
            ] : null,
            
            // Condition & Details of Building (for PDF Format 3)
            'building_condition_details' => $improvements ? [
                'foundation' => (isset($improvements->foundation_walls) && is_array($improvements->foundation_walls) && isset($improvements->foundation_walls[0])) 
                    ? $improvements->foundation_walls[0]->value ?? null 
                    : null,
                'floor' => (isset($improvements->flooring) && is_array($improvements->flooring)) 
                    ? [
                        'first' => isset($improvements->flooring[0]) ? ($improvements->flooring[0]->value ?? null) : null,
                        'second' => isset($improvements->flooring[1]) ? ($improvements->flooring[1]->value ?? null) : null,
                        'all_values' => array_map(function($item) {
                            return is_object($item) ? ($item->value ?? null) : $item;
                        }, is_array($improvements->flooring) ? $improvements->flooring : [])
                    ] 
                    : null,
                'internal_walls' => (isset($improvements->internal_walls) && is_array($improvements->internal_walls) && isset($improvements->internal_walls[0])) 
                    ? $improvements->internal_walls[0]->value ?? null 
                    : null,
                'external_walls' => (isset($improvements->external_walls) && is_array($improvements->external_walls) && isset($improvements->external_walls[0])) 
                    ? $improvements->external_walls[0]->value ?? null 
                    : null,
                'finish' => (isset($improvements->exterior_finish) && is_object($improvements->exterior_finish)) 
                    ? $improvements->exterior_finish->value ?? null 
                    : null,
                'windows' => (isset($improvements->windows) && is_array($improvements->windows)) 
                    ? [
                        'first' => isset($improvements->windows[0]) ? ($improvements->windows[0]->value ?? null) : null,
                        'second' => isset($improvements->windows[1]) ? ($improvements->windows[1]->value ?? null) : null,
                        'all_values' => array_map(function($item) {
                            return is_object($item) ? ($item->value ?? null) : $item;
                        }, is_array($improvements->windows) ? $improvements->windows : [])
                    ] 
                    : null,
                'doors' => (isset($improvements->doors) && is_array($improvements->doors) && isset($improvements->doors[0])) 
                    ? $improvements->doors[0]->value ?? null 
                    : null,
                'ceiling' => (isset($improvements->interior_finish) && is_object($improvements->interior_finish)) 
                    ? [
                        'drywall' => isset($improvements->interior_finish->Drywall->Ceilings) ? $improvements->interior_finish->Drywall->Ceilings : null,
                        'plaster' => isset($improvements->interior_finish->Plaster->Ceilings) ? $improvements->interior_finish->Plaster->Ceilings : null,
                        'panelling' => isset($improvements->interior_finish->Panelling->Ceilings) ? $improvements->interior_finish->Panelling->Ceilings : null,
                        'partially_painted' => isset($improvements->interior_finish->Partially_painted->Ceilings) ? $improvements->interior_finish->Partially_painted->Ceilings : null,
                        'custom' => isset($improvements->interior_finish->Custom->Ceilings) ? $improvements->interior_finish->Custom->Ceilings : null,
                        'custom_type' => isset($improvements->interior_finish->Custom->type) ? $improvements->interior_finish->Custom->type : null
                    ] 
                    : null,
                'roof' => (isset($improvements->roofing) && is_array($improvements->roofing) && isset($improvements->roofing[0])) 
                    ? $improvements->roofing[0]->value ?? null 
                    : null,
                'roofing_condition' => $improvements->roofing_condition ?? null,
                // Building Age Information
                'estimate_year_built' => $improvements->estimate_year_built ?? null,
                'effective_age' => $improvements->effective_age ?? null, // Approximate age of property
                'remaining_economic_life' => $improvements->remaining_economic_life ?? null
            ] : null,
            
            // Improvements Details
            'improvements_details' => $improvements ? [
                'construction_complete' => $improvements->construction_complete ?? null,
                'heldback_recommended' => $improvements->heldback_recommended ?? null,
                'estimate_year_built' => $improvements->estimate_year_built ?? null,
                'effective_age' => $improvements->effective_age ?? null,
                'remaining_economic_life' => $improvements->remaining_economic_life ?? null,
                'overal_interior_condition' => $improvements->overal_interior_condition ?? null,
                'carport_no_of_cars' => $improvements->carport_no_of_cars ?? null,
                'driveaway_no_of_cars' => $improvements->driveaway_no_of_cars ?? null,
                'source' => $improvements->source ?? null,
                'plumbing_lines' => $improvements->plumbing_lines ?? null,
                'electrical' => $improvements->electrical ?? null,
                'property_type' => $improvements->property_type ?? null,
                'building_type' => $improvements->building_type ?? null,
                'design_style' => $improvements->design_style ?? null,
                'basement_type' => $improvements->basement_type ?? null,
                'basement_area' => $improvements->basement_area ?? null,
                'roofing_condition' => $improvements->roofing_condition ?? null,
                'exterior_finish' => $improvements->exterior_finish ?? null,
                'closets' => $improvements->closets ?? null,
                'floor_plan' => $improvements->floor_plan ?? null,
                'insulation' => $improvements->insulation ?? null,
                'flooring' => $improvements->flooring ?? null,
                'foundation_walls' => $improvements->foundation_walls ?? null,
                'water_heater' => $improvements->water_heater ?? null,
                'heating_or_cooling_system' => $improvements->heating_or_cooling_system ?? null,
                'renewable_energy_source' => $improvements->renewable_energy_source ?? null,
                'renewable_energy_source_other' => $renewable_energy_source_other,
                'built_in_extras' => $improvements->built_in_extras ?? null,
                'interior_improvements' => $improvements->interior_improvements ?? null,
                'interior_repairs_or_damage' => $improvements->interior_repairs_or_damage ?? null,
                'water_leakage' => $improvements->water_leakage ?? null,
                'garbage_carports' => $improvements->garbage_carports ?? null,
                'windows' => $improvements->windows ?? null,
                'internal_walls' => $improvements->internal_walls ?? null,
                'external_walls' => $improvements->external_walls ?? null,
                'doors' => $improvements->doors ?? null,
                'roofing' => $improvements->roofing ?? null,
                'interior_finish' => $improvements->interior_finish ?? null, // Contains ceiling details (Drywall, Plaster, Panelling, etc.)
                'services' => $improvements->services ?? null,
                'utilities' => $improvements->utilities ?? null,
                'features' => $improvements->features ?? null,
                'comment_improvements' => $valuation->comment_improvements ?? null
            ] : null,
            
            // Size Details
            'size_details' => $valuation_size ? $valuation_size->map(function($size) {
                return [
                    'room_id' => $size->room_id ?? null,
                    'room_name' => $size->room_name ?? null,
                    'floor_id' => $size->floor_id ?? null,
                    'floor_name' => $size->floor_name ?? null,
                    'width' => $size->width ?? null,
                    'length' => $size->length ?? null,
                    'area' => $size->area ?? null
                ];
            })->toArray() : null,
            
            // External Floor Dimensions
            // Note: Currently hardcoded in PDF Format 3. These values should be captured from database when external dimensions feature is implemented.
            'external_floor_dimensions' => [
                'main_building_concrete' => null, // Currently hardcoded as 1921 in PDF Format 3
                'patios' => null, // Currently hardcoded as 211 in PDF Format 3
                'total_external_area' => null // Currently hardcoded as 2132 in PDF Format 3
            ],
            
            // Room Count Details
            'room_count_details' => $rooms && is_array($rooms) && isset($rooms[0]) ? $rooms[0] : null,
            
            // Room Details
            'room_details' => $custom_rooms && is_array($custom_rooms) && isset($custom_rooms[0]) ? $custom_rooms[0] : null,
            
            // Market Details
            'market_details' => $valuation_market ? [
                'adverse_influences_area' => $valuation_market->adverse_influences_area ?? null,
                'market_conditions_trends' => $valuation_market->market_conditions_trends ?? null,
                'market_uncertainty' => $valuation_market->market_uncertainty ?? null
            ] : null,
            
            // Cost Details
            'cost_details' => $valuation_cost ? [
                'building' => $valuation_cost->building ?? null,
                'source' => $valuation_cost->source ?? null,
                'rate_sqft_land_area_net' => $valuation_cost->rate_sqft_land_area_net ?? null,
                'rate_sqft_building' => $valuation_cost->rate_sqft_building ?? null,
                'garages' => $valuation_cost->garages ?? null,
                'rate_sqft_garages' => $valuation_cost->rate_sqft_garages ?? null,
                'basement_cost' => $valuation_cost->basement_cost ?? null,
                'rate_sqft_basement' => $valuation_cost->rate_sqft_basement ?? null,
                'other_extra_1' => $valuation_cost->other_extra_1 ?? null,
                'rate_sqft_extra_1' => $valuation_cost->rate_sqft_extra_1 ?? null,
                'other_extra_2' => $valuation_cost->other_extra_2 ?? null,
                'rate_sqft_extra_2' => $valuation_cost->rate_sqft_extra_2 ?? null,
                'other_extra_3' => $valuation_cost->other_extra_3 ?? null,
                'rate_sqft_extra_3' => $valuation_cost->rate_sqft_extra_3 ?? null,
                'other_extra_4' => $valuation_cost->other_extra_4 ?? null,
                'rate_sqft_extra_4' => $valuation_cost->rate_sqft_extra_4 ?? null,
                'less_accrued_depreciation' => $valuation_cost->less_accrued_depreciation ?? null,
                'total_replacement_cost' => $valuation_cost->total_replacement_cost ?? null,
                'indicated_value' => $valuation_cost->indicated_value ?? null,
                'less_accrued_depreciation_total' => $valuation_cost->less_accrued_depreciation_total ?? null,
                'professional_fees' => $valuation_cost->professional_fees ?? null,
                'professional_fees_total' => $valuation_cost->professional_fees_total ?? null,
                'improvements' => $valuation_cost->improvements ?? null,
                'sub_total' => $valuation_cost->sub_total ?? null,
                'show_in_pdf_cost' => $valuation_cost->show_in_pdf_cost ?? null,
                'land_area' => $valuation_cost->land_area ? json_decode($valuation_cost->land_area) : null
            ] : null,
            
            // Income Details
            'income_details' => $valuation_income ? [
                'monthly_rent' => $valuation_income->monthly_rent ?? null,
                'gross_annual' => $valuation_income->gross_annual ?? null,
                'less_vacancy_allowance' => $valuation_income->less_vacancy_allowance ?? null,
                'effective_gross' => $valuation_income->effective_gross ?? null,
                'total_annual_land_tax' => $valuation_income->total_annual_land_tax ?? null,
                'replacement_reserve' => $valuation_income->replacement_reserve ?? null,
                'insurance' => $valuation_income->insurance ?? null,
                'utilities' => $valuation_income->utilities ?? null,
                'maintenance' => $valuation_income->maintenance ?? null,
                'facility_management' => $valuation_income->facility_management ?? null,
                'other_expenses' => $valuation_income->other_expenses ?? null,
                'total_expenses' => $valuation_income->total_expenses ?? null,
                'net_before_despreciation' => $valuation_income->net_before_despreciation ?? null,
                'capitalization_rate' => $valuation_income->capitalization_rate ?? null,
                'capitalization_value' => $valuation_income->capitalization_value ?? null,
                'comment_income_approach' => $valuation_income->comment_income_approach ?? null,
                'show_in_pdf_income' => $valuation_income->show_in_pdf_income ?? null
            ] : null,
            
            // Environmental / Hazardous / Source of Information Details
            'environmental_details' => [
                'environmental_matters' => $valuation->environmental_matters ?? null,
                'hazardous_materials' => $valuation->hazardous_materials ?? null,
                'source_of_information' => $valuation->src_of_info ?? null,
                'environmental_issues_pdf2' => $valuation->environmental_issues_pdf2 ?? null,
            ],
            
            // Comparables (Building)
            'comparables_building' => $comparables && is_array($comparables) && isset($comparables[0]) ? $comparables[0] : null,
            
            // Comparables (Land)
            'comparables_land' => $comparables_land && is_array($comparables_land) && isset($comparables_land[0]) ? $comparables_land[0] : null,
            
            // Comparable Notes
            'comparable_notes' => $comparable_notes ? [
                'additional_commentary_comparables' => $comparable_notes->additional_commentary_comparables ?? null,
                'sale_history_subject_property' => $comparable_notes->sale_history_subject_property ?? null,
                'conclusions' => $comparable_notes->conclusions ?? null,
                'reconciliation' => $comparable_notes->reconciliation ?? null,
                'special_limitations' => $comparable_notes->special_limitations ?? null,
                'statement_limiting_conditions' => $comparable_notes->statement_limiting_conditions ?? null,
                'market_rent' => $comparable_notes->market_rent ?? null,
                'subject_sold' => $comparable_notes->subject_sold ?? null,
                'currently_listed' => $comparable_notes->currently_listed ?? null,
                'exposure' => $comparable_notes->exposure ?? null,
                'attachments' => $comparable_notes->attachments ? json_decode($comparable_notes->attachments) : null
            ] : null,
            
            // Media Details (from /valuations/{id}/modify/media)
            'media_details' => [
                'additional_sales' => $valuation->additional_sales ?? null,
                'extra_ordinary_items_addendum' => $valuation->extra_ordinary_items_addendum ?? null,
                'narrative_addendum' => $valuation->narrative_addendum ?? null,
                'plot_plan_image' => $valuation->plot_plan_image ?? null,
                'sketch_map' => $valuation->sketch_map ?? null,
                'images' => $valuation->images ? json_decode($valuation->images) : null
            ],
            // List of property images captured at /valuations/{id}/modify/media (Images section)
            'media_images_list' => $this->buildMediaImagesList($valuation->images),
            
            // Valuation Format 2 Text
            'valuation_format_2_text' => [
                'intro_text_pdf2' => $valuation->intro_text_pdf2 ?? null,
                'purpose_appraisal_pdf2' => $valuation->purpose_appraisal_pdf2 ?? null,
                'methodology_pdf2' => $valuation->methodology_pdf2 ?? null,
                'planning_zoning_pdf2' => $valuation->planning_zoning_pdf2 ?? null,
                'parish_report_pdf2' => $valuation->parish_report_pdf2 ?? null,
                'area_report_pd2' => $valuation->area_report_pd2 ?? null,
                'site_pdf2' => $valuation->site_pdf2 ?? null,
                'use_pdf2' => $valuation->use_pdf2 ?? null,
                'environmental_issues_pdf2' => $valuation->environmental_issues_pdf2 ?? null,
                'subject_property_pdf2' => $valuation->subject_property_pdf2 ?? null,
                'methods_valuation_pdf2' => $valuation->methods_valuation_pdf2 ?? null,
                'limiting_conditions' => $valuation->limiting_conditions ?? null,
                'basis_valuation' => $valuation->basis_valuation ?? null,
                'interest_valuation' => $valuation->interest_valuation ?? null,
                'executive_summary' => $valuation->executive_summary ?? null,
                'title_pdf' => $valuation->title_pdf ?? null,
                'highways' => $valuation->highways ?? null,
                'sustainability' => $valuation->sustainability ?? null,
                'sources_info' => $valuation->sources_info ?? null,
                'market_commentry' => $valuation->market_commentry ?? null,
                'summary_key' => $valuation->summary_key ?? null
            ],
            
            // Certification Details
            'certification_details' => $comparable_notes ? [
                'certification_statement' => $comparable_notes->certification_statement ?? null,
                'assumptions_living_conditions' => $comparable_notes->assumptions_living_conditions ?? null,
                'assumptions_addendum' => $comparable_notes->assumptions_addendum ?? null,
                'hypothetical_conditions' => $comparable_notes->hypothetical_conditions ?? null,
                'hypothetical_addendum' => $comparable_notes->hypothetical_addendum ?? null,
                'jursidical_exception' => $comparable_notes->jursidical_exception ?? null,
                'jursidical_addendum' => $comparable_notes->jursidical_addendum ?? null,
                'site_visit_date' => $this->formatDateOnly($comparable_notes->site_visit_date ?? null),
                'valuation_date' => $this->formatDateOnly($comparable_notes->valuation_date ?? null),
                'final_value' => $comparable_notes->final_value ?? null,
                'supervisiory_appraiser_certification' => $comparable_notes->supervisiory_appraiser_certification ?? null
            ] : null
        ];
        
        // Format all dates in the entire JSON structure recursively
        $jsonData = $this->formatDatesInData($jsonData);
        
        return $jsonData;
    }


    public function valuationPDFFormat3($id)
    {
        $headers = array(

            "Content-type"=>"text/html",

            "Content-Disposition"=>"attachment;Filename=Valuationfile.doc"

        );

        $valuations  = DB::table('valuations')->where('id', $id)->first();
        $valuation_comps_notes  = DB::table('valuation_comps_notes')->where('valuation_id', $valuations->id)->first();
        $valuation_sizes  = DB::table('valuation_sizes')->where('valuation_id', $valuations->id)->where('floor_id', '393')->get();
         $subtotal = DB::table('valuation_sizes')->where('valuation_id', $valuations->id)->where('floor_id', '393')->sum('area');
         $subtotal_firtst_floor = number_format((float)$subtotal, 2, '.', '');
         $valuation_sizes_g  = DB::table('valuation_sizes')->where('valuation_id', $valuations->id)->where('floor_id', '392')->get();
         $subtotal_g = DB::table('valuation_sizes')->where('valuation_id', $valuations->id)->where('floor_id', '392')->sum('area');
         $subtotal_ground_floor = number_format((float)$subtotal_g, 2, '.', '');
         $total_internal =  $subtotal_firtst_floor+$subtotal_ground_floor;
         $features_subgrp = Options::join('re_features_option_groups', 're_features.re_feature_option_group_id', '=', 're_features_option_groups.id')
         ->select('re_features.*', 're_features_option_groups.name as option_name', 're_features_option_groups.mandatory', 're_features_option_groups.multiselect_integer', 're_features_option_groups.type')
         ->where('re_features.status', 'published')
         ->where('re_features.active', 1)
         ->where('re_features_option_groups.is_main_group', 0)
         ->where('re_features_option_groups.table_name1', 'valuations')
         ->orWhere('re_features_option_groups.table_name2', 'valuations')
         ->get();

        $re_property = DB::table('re_properties')->where('id',$valuations->property_id)->first();
        // echo '<pre>';
        // print_r($re_property);
        // exit;
        $valuation_income  = DB::table('valuation_income')->where('valuation_id', $valuations->id)->first();
        if ($valuations->property != "NULL") {
            $property = json_decode($valuations->property);
        }

        if ($valuations->applicant != "NULL") {
            $applicant = json_decode($valuations->applicant);
        }
        if ($valuations->client != "NULL") {
            $client = json_decode($valuations->client);
        }
        if ($valuations->appraiser != "NULL") {
            $appraiser = json_decode($valuations->appraiser);
        }
        if ($valuations->appraiser_id != "NULL") {
            $appraiser_data = DB::table('users')->where('id', $valuations->appraiser_id)->first();
        }
        if ($valuations->supervisor_id != "NULL") {
            $supervisor = DB::table('users')->where('id', $valuations->supervisor_id)->first();
        }
        if ($valuations->market_value != "NULL") {
            $market_value = json_decode($valuations->market_value);
        }
        if(isset($re_property)) {
            if($re_property->images_s3 != "NULL"){
            $property_images = json_decode($re_property->images_s3);
            }
        }
        if ($valuations->comparables != "NULL") {
            $comparables = json_decode($valuations->comparables);
            // if ($comparables[0]->property_site_area != "NULL" && $comparables[0]->property_asessed_per_value != "NULL") {
            // $unit_price = $comparables[0]->property_site_area*$comparables[0]->property_asessed_per_value;
            // }
            // else
            // {
                $unit_price = 0;
            // }
        }
        if ($valuations->improvements != "NULL") {
            $improvements = json_decode($valuations->improvements);
        }

        $image = 'https://ramsay-assets.s3-us-west-2.amazonaws.com/letterheads/RPS+Logo.png';
        $footer = 'https://ramsay-assets.s3-us-west-2.amazonaws.com/letterheads/Letterhead-footer.png';
        $color = '#006514';
        // echo '<pre>';
        // print_r($property_images);
        // exit;
        $content = '
        <html>

    <head><meta charset="utf-8">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <style>
@page {
margin-top: 0.2in;
margin-left: 0.1in;
margin-right: 0.1in;
padding: 0;
}

html,body{
/* height:297mm; */
width:100%;
font-size: 10px;
padding:10px 50px 10px 50px
}
.title{
font-size: 14px;
text-align: center;
color:'.$color.';
}
.caption{
font-size: 12px;
margin-bottom: 4px;
}
.caption_no{
width: 100px;
vertical-align: bottom;
display: inline-block;
}
.content {
font-size: 10px;
border-spacing: 0.1px;
}

.text-left {
text-align: left;
}
.text-center {
text-align: center;
}
.text-right {
text-align: right;
}

h5 {
text-align: center;
}
.bold{
font-weight:bold
}
/* .table-content {
width: 500px;
}
*/
.content-title-td {
/* background: grey; */
width: 20px;
background: #c9c9c9;
position: relative;
}

.content-title {
position: absolute;
transform: rotate(-90deg);
-webkit-transform: rotate(-90deg);
-moz-transform:rotate(-90deg);
-ms-transform:rotate(-90deg);
-o-transform:rotate(-90deg);
transform-origin: 50%;
/* position: absolute; */
transform: rotate(270turn);

/*!* left: -16mm;   *!*/
white-space: nowrap;
/*writing-mode: vertical-lr;*/
/*transform: rotate(-90deg);*/
}
.title-1{
left:-24px;
top: 560px;
}
.table-content{
padding: 8px;
vertical-align: top;
}
.check-row span, .under-row span{
vertical-align: middle;
}
.check-row .check-col-1{
width: 380px;
display: inline-block;
}
.check-row .check-col-2{
width: 40px;
display: inline-block;
}
.check-row .check-col-3{
width: 40px;
display: inline-block;
}
.check-row .check-col-4{
width: 300px;
display: inline-block;
}
.under-row .under-col-1{
width: 110px;
display: inline-block;
}
.under-row .under-col-2{
width: 640px;
display: inline-block;
}
.under-row .under-col-21{
width: 270px;
display: inline-block;
}
.under-row .under-col-22{
width: 60px;
display: inline-block;
}
.under-row .under-col-23{
width: 160px;
display: inline-block;
}
.under-row .under-col-24{
width: 60px;
display: inline-block;
}
.under-row .under-col-25{
width: 80px;
display: inline-block;
}
.under-row .under-col-31{
width: 120px;
display: inline-block;
}
.under-row .under-col-32{
width: 100px;
display: inline-block;
}
.under-row .under-col-33{
width: 80px;
display: inline-block;
}
.appraiser_name{
width: 316px;
display: inline-block;
}
.appraiser_designation{
width: 144px;
display: inline-block;
}
.appraiser_member{
width: 80px;
display: inline-block;
}
.appraiser_date_signed{
width: 274px;
display: inline-block;
}
.appraiser_date_inspection{
width: 238px;
display: inline-block;
}
.appraiser_license{
width: 200px;
display: inline-block;
}
.attach-checklist .check-item:first-child{
width: 98px;
display: inline-block;
}
.attach-checklist > span:nth-child(2) > span{
width: 184px;
display: inline-block;
}
.attach-checklist > span:nth-child(3) > span{
width: 132px;
display: inline-block;
}
.attach-checklist > span:nth-child(4) > span{
width: 100px;
display: inline-block;
}
.attach-checklist > span:nth-child(5) > span{
width: 100px;
display: inline-block;
}
.location_column{
width: 80px;
}
p {
margin-top: 4px;
margin-bottom: 4px;
}
.vertical-top {
vertical-align: top;
}
.underline{
border-bottom: dashed 1px;
}
.mt-2{
margin-top: 8px;
}
.mb-2{
margin-bottom: 2px;
}
.pl-4{
padding-left: 4px;
}
.pb-1{
padding-bottom: 2px;
}
.py-1{
padding: 4px 0;
}
.py-2{
padding: 8px 0;
}
.my-2{
margin: 8px 0;
}
.w-full{
width: 100%;
display: inline-block;
}
.fw-b{
font-size: 18px;
line-height: 25px;
text-align: justify;
}
.first-box{
padding-top: 20px;
padding-bottom: 20px;
}
.pd-t-10{
padding-top: 10px;
}
.pd-t-20{
padding-top: 20px;
}
.pd-t-40{
padding-top: 40px;
}
.pd-t-30{
padding-top: 40px;
}
/*footer {*/
/*position: fixed;*/
/*bottom: 80px;*/
/*left: 0px;*/
/*right: 0px;*/
/*height: 50px;*/
/*z-index: 1000;*/

/*}*/
.table input{
border: none;
}
.table-striped{
border-bottom: 1px solid;
border-left: 1px solid;

font-size: 11px;
width: 100%;
}
.table-striped tbody tr:nth-of-type(odd) {
background-color: #ebecda!important;
}
.table td, .table th {
padding: .35rem;
vertical-align: top;
border-top: 1px solid #000;
border-right: 1px solid #000;

}.table-strip{
 font-size: 14px;
 width: 100%;
 border-bottom: 1px solid #000;
 border-left: 1px solid #000;
}
p{

font-size: 18px;
line-height: 25px;
text-align: justify;
padding-bottom: 5px;
}
li{ font-size: 18px;
line-height: 25px;
text-align: justify;}
footer {
    position: fixed;
    bottom: 30px;
    left: 20px;
    right: 20px;
    height: 50px;

}
</style>
    </head>
<body>
<div class="title mb-2">
<span><img src="'.$image.'" width="100" height="120"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
</div>

<div class="caption" style="padding-top: 10px">
<img src="https://maps.googleapis.com/maps/api/staticmap?center='.@$property->property_latitude.','.@$property->property_longitude.'&zoom=12&size=600x400&maptype=roadmap&markers=color:red%7Clabel:%7C'.@$property->property_latitude.','.@$property->property_longitude.'&markers=color:red%7Clabel:G%7C'.@$property->property_latitude.','.@$property->property_longitude.'&markers=color:red%7Clabel:C%7C'.@$property->property_latitude.','.@$property->property_longitude.'&key=AIzaSyAHUdAPQxPuUCVtf47siqKkruTavMu8mT4" style="text-align: center;">
</div>
<div class="main-content" style="margin-bottom: 30px;margin-top: 30px;text-align: center;padding-top: 80px">
</div>
<p style="text-align: center;font-size: 26px;padding-top: 0px">Valuation Report on the Property Situate at</p>
<p style="text-align: center;font-size: 20px;padding-top: 0px">'.@$property->property_apartment_no.', '.@$property->property_street_address.', '.@$property->property_street_address.',
'.@$property->property_city.', '.@$property->property_parish.', '.@$property->property_county.'</p>
<p style="text-align: center;font-size: 20px;padding-top: 0px">Prepared By: Ramsay Property Service</p>
<p style="text-align: center;font-size: 20px;padding-top: 0px">On behalf of: '.@$applicant[0]->applicant_first_name.' '.@$applicant[0]->applicant_last_name.', '.@$applicant[0]->applicant_company_name.'</p>
<footer>
<img src="'.$footer.'" width="770">
</footer>
</body>
<body>
<div class="title mb-2">
<span><img src="'.$image.'" width="100" height="120"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
</div>
<div style="padding-top: 80px">
<p style="font-size: 15px;">1 Contents</p>
<p style="font-size: 15px;">2 SUMMARY LETTER</p>
<p  style="font-size: 15px;">3 PURPOSE OF THE APPRAISAL</p>
<p style="font-size: 15px;">4 PROPERTY ADDRESS</p>
<p style="font-size: 15px;">5 INTEREST TO BE VALUED</p>
<p style="font-size: 15px;">6 USE</p>
<p style="font-size: 15px;">7 EXECUTIVE SUMMARY</p>
<p style="font-size: 15px;">8 SUBJECT PROPERTY – '.@$re_property->name.'</p>
    <p style="font-size: 15px;">8.1 INTERNAL FLOOR DIMENSIONS</p>
    <p style="font-size: 15px;">8.2 EXTERNAL FLOOR DIMENSIONS</p>
    <p style="font-size: 15px;">8.3 SITE AREA</p>
    <p style="font-size: 15px;">8.4 TITLE</p>
    <p style="font-size: 15px;">8.5 CONDITION & DETAILS OF BUILDING</p>
    <p style="font-size: 15px;">8.6 SERVICES</p>
    <p style="font-size: 15px;">8.7 PLANNING & ZONING</p>
    <p style="font-size: 15px;">8.8 HIGHWAYS</p>
    <p style="font-size: 15px;">8.9 ENVIRONMENTAL ISSUES</p>
    <p style="font-size: 15px;">8.10 SUSTAINABILITY</p>
    <p style="font-size: 15px;">8.11 LAND TAX INFORMATION</p>
    <p style="font-size: 15px;">8.12 SOURCES OF INFORMATION</p>
</div>
<footer>
<img src="'.$footer.'" width="770">
</footer>
</body>
<head>
<meta charset="utf-8">
<meta http-equiv="Content-type" content="text/html; charset=UTF-8">
</head>
<body>
<div class="title mb-2">
<span><img src="'.$image.'" width="100" height="120"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
</div>
<div style="padding-top: 80px">
<p style="font-size: 15px;">9 MARKET COMMENTARY</p>
<p style="font-size: 15px;">10 METHODS OF VALUATION</p>
    <p style="font-size: 15px;">10.1 THE MARKET APPROACH</p>
        <p style="font-size: 15px;">10.1.1 THE MARKET APPROACH -COMPARATIVE SALES DATA – LAND ONLY</p>
        <p style="font-size: 15px;">10.1.2 MARKET APPROACH - COMPARATIVE SALES DATA</p>
    <p style="font-size: 15px;">10.2 THE COST APPROACH - INSURANCE REINSTATEMENT</p>
        <p style="font-size: 15px;">10.2.1 SITE AREA</p>
<p style="font-size: 15px;">11 SUMMARY OF KEY INPUTS INTO THE VALUATION AND REASONING</p>
<p style="font-size: 15px;">12 VALUATIONS</p>
<p style="font-size: 15px;">13 VALUATION CONSIDERATIONS</p>
        <p style="font-size: 15px;">13.1 GENERAL REMARKS</p>
        <p style="font-size: 15px;">13.2 COMPARABLE EVIDENCE</p>
<p style="font-size: 15px;">14 LIMITATION OF LIABILITY/PUBLICATION</p>
<p style="font-size: 15px;">15 APEENDIX A – TERMS & CONDITIONS</p>
<p style="font-size: 15px;">16 APPENDIX B – AREA VIEW</p>
<p  style="font-size: 15px;">
        <p style="font-size: 15px;">16.1 AREA VIEW</p>
        <p style="font-size: 15px;">16.2 PARISH REPORT - ST. GEORGE</p>
        <p style="font-size: 15px;">16.3 AREA REPORT – DASH VALLEY, ST. GEORGE</p>
<p style="font-size: 15px;">17 APPENDIX C – PHOTOS</p>
<p style="font-size: 15px;">18 APPENDIX D - VALUATION METHODOLOGY & DEFINITION OF MARKET VALUE</p>
<p style="font-size: 15px;">19 APPENDIX E – DEFINITIONS</p>
</div>
<footer>
<img src="'.$footer.'" width="770">
</footer>
</body>
<body>
<div class="title mb-2">
<span><img src="'.$image.'" width="100" height="120"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
</div>
<div style="padding-top: 80px">
<div class="first-box">
<p class="fw-b bold">2   SUMMARY LETTER</p>
<p class="fw-b" style="font-size: 15px;">Date from valuation from certification section</p>
<span style="font-size:16px;">'.@$client[0]->client_first_name.' '.@$client[0]->client_last_name.'</span><br>
<span style="font-size:16px;">'.@$client[0]->client_address.'</span><br>
<span style="font-size:16px;">'.@$client[0]->client_city.'</span><br>
<span style="font-size:16px;">'.@$client[0]->client_parish.'</span><br>
<span style="font-size:16px;">'.@$client[0]->client_country.'</span>
</div>
<div class="main-content">
<p style="font-size: 15px;">Dear Sir/Madam</p>
<p class="fw-b bold" style="font-size: 15px;"><u>Re: Valuation Report on Property @ '.@$property->property_apartment_no.', '.@$property->property_street_address.', '.@$property->property_street_address.',
'.@$property->property_city.', '.@$property->property_parish.', '.@$property->property_county.'</u></p>
<p style="font-size: 15px;">Pursuant to your request for an Estimate of the Value for the captioned property, kindly note that I have
examined same and herewith submit my estimates. The accompanying Report contains the results of
my investigations. In submitting this Report, I certify as follows: -</p>

<p style="font-size: 15px;">i. That the property described herein has been inspected.</p>
<p style="font-size: 15px;">ii. That I have no interest, present or contemplated, direct or indirect, financial or otherwise in the
Subject Property.</p>
<p style="font-size: 15px;">iii. That my employment in making this Appraisal is in no way contingent on the amount of my
estimate of value.</p>
<p style="font-size: 15px;">iv. All contingent and limiting conditions are contained herein, imposed by the terms of the
assignment or by the undersigned affecting the analyses, opinions and conclusions contained in
the Report.</li>
<p style="font-size: 15px;">v. The Valuation and Report have been prepared in accordance with the International Valuation
Standards and the RICS Valuation – Global Standards effective 31 January 2020.</p>
</div>
</div>
<footer>
<img src="'.$footer.'" width="770">
</footer>
</body>
<body>
<div class="title mb-2">
<span><img src="'.$image.'" width="100" height="120"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
</div>
<div class="main-content">
<p style="font-size: 15px;">vi. All conclusions and opinions concerning the real estate that are set forth in the Appraisal Report
were prepared by the Appraiser whose signature appears on the Appraisal Report unless
indicated as “Review Appraiser”. No change of any item in the Report shall be made by anyone other than the Appraiser, and the Appraiser shall have no responsibility for any such
unauthorized change.
</p>
<p style="font-size: 15px;">vii. The Statement and facts contained in the Appraisal are true and correct to the best of my
knowledge.
</p>
<p style="font-size: 15px;">viii. The land was externally inspected on the Date of Site Visit format: '.@$valuation_comps_notes->site_visit_date.'
by '.@$appraiser[0]->appraiser_first_name.' '.@$appraiser[0]->appraiser_last_name.'. who has prepared this report in conjunction with Arthur Ramsay who
is qualified and suitably experienced for the purpose of this instruction.
</p>
<p class="fw-b bold">BASIS OF VALUATION</p>
<p style="font-size: 15px;">'.@$valuations->basis_valuation.'</p>
<p class="fw-b"><b>i) Market Value (MV)</b>  Total Valuation for the site as a whole:</p>
<p class="fw-b"  style="font-size: 15px;text-align:center;">'.@$property->property_apartment_no.', '.@$property->property_street_address.', '.@$property->property_street_address.',
'.@$property->property_city.', '.@$property->property_parish.', '.@$property->property_county.'</p>
<p class="fw-b" style="font-size: 15px;">as at the date of Date from valuation from certification section is: -</p>
<p class="fw-b"  style="text-align:center;font-size: 15px;"><b>BDS $'.@$re_property->price.'</b><br></p>
<p class="fw-b" style="font-size: 15px;">We consider a period between 12 and 24 months is realistic to achieve this value, although we anticipate that a static economy and prevailing land market conditions will have an impact on the exposure time.</p>
</div>
<footer><img src="'.$footer.'" width="770"></footer>
</body>
<body>
<div class="title mb-2">
<span><img src="'.@$image.'" width="100" height="120"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
</div>
<p class="fw-b"><b>i. Insurance Reinstatement Value</b></p>
<p class="fw-b" style="font-size: 15px;">We are of the opinion that the current insurance reinstatement value of building structure at:</p>
<p class="fw-b" style="text-align:center;font-size: 15px;">'.@$re_property->name.'</p>
<p class="fw-b" style="font-size: 15px;">as at the date of <b>25th day of October 2021</b> is: -</p>
<p class="fw-b" style="text-align:center;font-size: 15px;"><b>BDS $'.@$re_property->price.'</b><br></p><br>
<p class="fw-b" style="font-size: 15px;">Yours faithfully,</p><br><br>
<p class="fw-b bold" style="font-size: 15px;">Ramsay Property Services</p><br><br><br>
<table class="table table-strip"  style="" >
<tr>
<th>
    <img src="'.@$supervisor->avatar.'" width="100" height="120"><br><br>
    Professional Valuer - P104<br><br>
    '.@$supervisor->first_name.' '.@$supervisor->last_name.'
</th>
<th>
    <img src="'.@$appraiser_data->avatar.'" width="100" height="120"><br><br>
    Director – Operations - T118<br><br>
    '.@$appraiser_data->first_name.' '.@$appraiser_data->last_name.'
</th>
</tr>
</table><br><br><br>
<footer><img src="'.$footer.'" width="770"></footer>
</body>
<body>
<div class="title mb-2">
<span><img src="'.@$image.'" width="100" height="120"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
</div>
<div style="padding-top: 80px">
<div class="first-box">
<p class="fw-b bold">3   PURPOSE OF THE APPRAISAL</p>
<p class="fw-b" style="font-size: 15px;">'.@$valuations->purpose_appraisal_pdf2.'</p>
<p class="fw-b" style="font-size: 15px;">DATE OF SITE VISIT:'.@$valuation_comps_notes->site_visit_date.'</p>
<p class="fw-b" style="font-size: 15px;">VALUATION PREPARED on behalf of '.@$client[0]->client_first_name.' '.@$client[0]->client_last_name.'</p>
<p class="fw-b" style="font-size: 15px;">VALUATION REQUESTED BY: '.@$applicant[0]->applicant_first_name.' '.@$applicant[0]->applicant_last_name.'</p>
<p class="fw-b" style="font-size: 15px;">LAST VALUATION: n/a '.@$valuation_comps_notes->valuation_date.'</p><br>
<p class="fw-b bold">4   PROPERTY ADDRESS</p>
<p class="fw-b" style="font-size: 15px;">'.@$property->property_apartment_no.', '.@$property->property_street_address.', '.@$property->property_street_address.',
'.@$property->property_city.', '.@$property->property_parish.', '.@$property->property_county.'</p>
 <p class="fw-b bold">5   INTEREST TO BE VALUED</p>
 <p class="fw-b" style="font-size: 15px;">'.@$valuations->interest_valuation.'</p>
</div>
</div><br><br><br>
<footer><img src="'.$footer.'" width="770"></footer>
</body>
<body>
<div class="title mb-2">
<span><img src="'.@$image.'" width="100" height="120"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
</div>
<div style="padding-top: 80px">
<div class="first-box">
 <p class="fw-b bold">6   USE</p>
 <p class="fw-b" style="font-size: 15px;">'.@$valuations->use_pdf2.'</p>
 <p class="fw-b bold">7   EXECUTIVE SUMMARY</p>
 <p class="fw-b" style="font-size: 15px;">'.@$valuations->executive_summary.'</p>
 <p class="fw-b bold">8   SUBJECT PROPERTY – '.@$re_property->name.'</p>
 <p class="fw-b" style="font-size: 15px;">'.@$valuations->subject_property_pdf2.'</p>
</div>
</div>
<footer><img src="'.$footer.'" width="770"></footer>
</body>
        ';
        $content .= ' <body>
        <div class="title mb-2">
        <span><img src="'.@$image.'" width="100" height="120"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
        </div>
        <div style="padding-top: 80px">
        <div class="first-box">

        <p class="fw-b ">8.1   INTERNAL FLOOR DIMENSIONS</p>
        <table class="table">
        <thead>
        <tr>
            <th>FIRST FLOOR</th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
        </tr>';
        if(isset($valuation_sizes))
        {
            foreach($valuation_sizes as $size)
            {
            $content .= '
            <tr>
                <th>'.@$size->room_name.'</th>
                <th>'.@$size->width.'</th>
                <th>×</th>
                <th>'.@$size->length.'</th>
                <th>=</th>
                <th>'.@$size->area.'</th>
                <th>sq ft</th>
            </tr>';
            }
        }
        $content .= '
        <tr>
            <th COLSPAN="3"><B>SUBTOTAL INTERNAL FLOOR AREA - FIRST FLOOR</B></th>
            <th></th>
            <th>=</th>
            <th>'.@$subtotal_firtst_floor.'</th>
            <th>sq ft</th>
        </tr>
        <tr>
            <th>GROUND FLOOR</th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
        </tr>';
        if(isset($valuation_sizes_g))
        {
            foreach($valuation_sizes_g as $size_g)
            {
                $content .= '
                <tr>
                    <th>'.@$size_g->room_name.'</th>
                    <th>'.@$size_g->width.'</th>
                    <th>×</th>
                    <th>'.@$size_g->length.'</th>
                    <th>=</th>
                    <th>'.@$size_g->area.'</th>
                    <th>sq ft</th>
                </tr>
                ';
            }
        }
        $content .= '
                <tr>
                    <th COLSPAN="3"><B>SUBTOTAL INTERNAL FLOOR AREA - GROUND FLOOR</B></th>
                    <th></th>
                    <th>=</th>
                    <th>'.@$subtotal_ground_floor.'</th>
                    <th>sq ft</th>
                </tr>
                <tr>
                    <th COLSPAN="2"><B>TOTAL INTERNAL FLOOR AREA </B></th>
                    <th></th>
                    <th></th>
                    <th>=</th>
                    <th>'.@$total_internal.'</th>
                    <th>sq ft</th>
                </tr>
            </thead>
        <tbody></tbody>
    </table>
    <p class="fw-b ">8.2   EXTERNAL FLOOR DIMENSIONS</p>
    <table class="table">
        <thead>
            <tr>
                <th>MAIN BUILDING - CONCRETE</th>
                <th>=</th>
                <th>1921</th>
                <th>sq ft</th>
            </tr>
            <tr>
                <th>PATIOS</th>
                <th>=</th>
                <th>211</th>
                <th>sq ft</th>
            </tr>
            <tr>
                <th>TOTAL EXTERNAL AREA</th>
                <th>=</th>
                <th>2132</th>
                <th>sq ft</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
    <p class="fw-b ">8.3   SITE AREA</p>
    <table class="table">
    <thead>
        <tr>
            <th>Lot</th>
            <th>Sq. mtrs</th>
            <th>sq ft</th>
        </tr>
        <tr>
            <th>Land</th>
            <th>523.880</th>
            <th>5639</th>
        </tr>
    </thead>
    <tbody></tbody>
</table>
</div>
</div>
<footer><img src="'.$footer.'" width="770"></footer><br><br><br>
</body>
        ';
        $content .= '
        <body>
        <div class="title mb-2">
            <span><img src="'.@$image.'" width="150" height="120"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
        </div>
        <div style="padding-top: 80px">
            <div class="first-box">
                <p class="fw-b ">8.4   TITLE</p>
                <p class="fw-b" style="font-size:15px;">'.@$valuations->title_pdf.'</p>
                <p class="fw-b">8.5   CONDITION & DETAILS OF BUILDING</p>';

                $content .= '
                <p class="fw-b" style="font-size:15px;">FOUNDATION:  '.@$improvements->foundation_walls[0]->value.'</p>
                ';


                $content .= '
                <p class="fw-b" style="font-size:15px;">FLOOR: '.@$improvements->flooring[0]->value.','.@$improvements->flooring[1]->value.'</p>
                ';

                $content .= '
                <p class="fw-b" style="font-size:15px;">INTERNAL WALLS: '.@$improvements->internal_walls[0]->value.'</p>
                <p class="fw-b" style="font-size:15px;">EXTERNAL WALLS: '.@$improvements->external_walls[0]->value.'</p>
                <p class="fw-b" style="font-size:15px;">FINISH: '.@$improvements->exterior_finish->value.'</p>
                <p class="fw-b" style="font-size:15px;">WINDOWS: '.@$improvements->windows[0]->value.','.@$improvements->windows[1]->value.'</p>
                <p class="fw-b" style="font-size:15px;">DOORS: '.@$improvements->doors[0]->value.'</p>
                <p class="fw-b"style="font-size:15px;">CEILING: </p>

            </div>
        </div>
        <footer><img src="'.$footer.'" width="770"></footer>
    </body>
        ';
        $content .= '
        <body>
        <div class="title mb-2">
            <span><img src="'.@$image.'" width="150" height="120"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
        </div>
        <div style="padding-top: 80px">
                <div class="first-box">
                <p class="fw-b" style="font-size:15px;">ROOF: '.@$improvements->roofing[0]->value.'</p>
                <p class="fw-b" style="font-size:15px;">FIXTURES & FITTINGS: '.@$improvements->fixtures_fittings[0]->value.'</p>
                <p class="fw-b" style="font-size:15px;">CONDITION: '.@$improvements->overal_interior_condition.'</p>
                <p class="fw-b" style="font-size:15px;">APPROXIMATE AGE OF PROPERTY: '.@$improvements->effective_age.'</p>
                <p class="fw-b" style="font-size:15px;">REMAINING ECONOMIC LIFE: '.@$improvements->remaining_economic_life.'</p>
                <p class="fw-b" style="font-size:15px;">NATURE OF DISTRICT: '.@$improvements->remaining_economic_life.'</p>
                <p class="fw-b" style="font-size:15px;">SUPPLY: </p>
                <p class="fw-b" style="font-size:15px;">TOPOGRAPHY: </p>
                <p class="fw-b" style="font-size:15px;">CONFIGURATION:</p>
                <p class="fw-b" style="font-size:15px;">ZONING:</p>
                <p class="fw-b" style="font-size:15px;">DEMAND:</p>
                <p class="fw-b ">8.6   SERVICES </p>
                <p class="fw-b " style="font-size:15px;">'.@$improvements->services[0]->value.'</p>
                <p class="fw-b ">8.7   PLANNING & ZONING</p>
                <p class="fw-b" style="font-size:15px;">'.@$valuations->planning_zoning_pdf2.'</p>
                <p class="fw-b">8.8   HIGHWAYS</p>
                <p class="fw-b" style="font-size:15px;">'.@$valuations->highways.'</p>
            </div>
        </div>
        <footer><img src="'.$footer.'" width="770"></footer>
    </body>
        ';
        $content .= '
        <body>
        <div class="title mb-2">
            <span><img src="'.@$image.'" width="150" height="120"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
        </div>
        <div style="padding-top: 80px">
                <div class="first-box">
                <p class="fw-b ">8.9   ENVIRONMENTAL ISSUES</p>
                <p class="fw-b" style="font-size:15px;">'.@$valuations->environmental_issues_pdf2.'</p>
                <p class="fw-b ">8.10   SUSTAINABILITY</p>
                <p class="fw-b" style="font-size:15px;">'.@$valuations->sustainability.'</p>
                <p class="fw-b ">8.11   LAND TAX INFORMATION</p>
                <table class="table"  style="" >
                    <thead>
                        <tr>
                            <th>VALUATION NO</th>
                            <th>72.13.04.003/0</th>
                        </tr>
                        <tr>
                            <th>SITE VALUE</th>
                            <th>$ 56,400.00</th>
                        </tr>
                        <tr>
                            <th>IMPROVED VALUE</th>
                            <th>$ 225,000.00</th>
                        </tr>
                        <tr>
                            <th>TAX PAYABLE FY 2021-22</th>
                            <th>$ 75.00</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
                <p class="fw-b ">8.12   SOURCES OF INFORMATION</p>
                <p class="fw-b" style="font-size:15px;">'.@$valuations->sources_info.'</p>
                <p class="fw-b bold">9.   MARKET COMMENTARY</p>
                <p class="fw-b" style="font-size:15px;">'.@$valuations->market_commentry.'</p>
            </div>
        </div>
        <footer><img src="'.$footer.'" width="770"></footer>
    </body>
        ';
        $content .= '
        <body>
        <div class="title mb-2">
            <span><img src="'.@$image.'" width="150" height="120"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
        </div>
        <div style="padding-top: 80px">
            <div class="first-box">
                <p class="fw-b bold">10.   METHODS OF VALUATION</p>
                <p class="fw-b bold">10.1   THE MARKET APPROACH</p>
                <p class="fw-b bold">10.1.1   THE MARKET APPROACH -COMPARATIVE SALES DATA – LAND ONLY</p>
                <table class="table"  style="" >
                <thead>
                    <tr>
                    <th></th>
                    <th>Subject Property</th>
                    <th>Comparable 1</th>
                    <th>Comparable 2</th>
                    <th>Comparable 3</th>
                    </tr>
                    <tr>
                    <th>Address</th>
                    <th>'.@$comparables[0]->property_address.'</th>
                    <th>'.@$comparables[0]->comparable1_address.'</th>
                    <th>'.@$comparables[0]->comparable2_address.'</th>
                    <th>'.@$comparables[0]->comparable3_address.'</th>
                    </tr>
                    <tr>
                    <th>Assessed per sq ft value</th>
                    <th>$ '.@$comparables[0]->property_asessed_per_value.'</th>
                    <th>$ '.@$comparables[0]->comparable1_asessed_per_value.'</th>
                    <th>$ '.@$comparables[0]->comparable2_asessed_per_value.'</th>
                    <th>$ '.@$comparables[0]->comparable3_asessed_per_value.'</th>
                    </tr>
                    <tr>
                    <th>GPS</th>
                    <th></th>
                    <th>'.@$comparables[0]->comparable1_gps_coordinates.'</th>
                    <th>'.@$comparables[0]->comparable2_gps_coordinates.'</th>
                    <th>'.@$comparables[0]->comparable3_gps_coordinates.'</th>
                    </tr>
                    <tr>
                    <th>Distance from subject</th>
                    <th></th>
                    <th>'.@$comparables[0]->comparable1_distance.' '.@$comparables[0]->comparable1_distance1.'</th>
                    <th>'.@$comparables[0]->comparable2_distance.' '.@$comparables[0]->comparable2_distance_from_subject.'</th>
                    <th>'.@$comparables[0]->comparable3_distance.' '.@$comparables[0]->comparable3_distance_from_subject.'</th>
                    </tr>
                    <tr>
                    <th>Date of sale</th>
                    <th></th>
                    <th>'.@$comparables[0]->comparable1_datesale.'</th>
                    <th>'.@$comparables[0]->comparable2_datesale.'</th>
                    <th>'.@$comparables[0]->comparable3_datesale.'</th>
                    </tr>
                    <tr>
                    <th>Sale price</th>
                    <th></th>
                    <th>'.@$comparables[0]->comparable1_sale_price.'</th>
                    <th>'.@$comparables[0]->comparable2_sale_price.'</th>
                    <th>'.@$comparables[0]->comparable3_sale_price.'</th>
                    </tr>
                    <tr>
                    <th>Source</th>
                    <th>'.@$comparables[0]->property_source.'</th>
                    <th>'.@$comparables[0]->comparable1_source.'</th>
                    <th>'.@$comparables[0]->comparable2_source.'</th>
                    <th>'.@$comparables[0]->comparable3_source.'</th>
                    </tr>
                    <tr>
                    <th>Comparable type</th>
                    <th></th>
                    <th>'.@$comparables[0]->comparable1_type.'</th>
                    <th>'.@$comparables[0]->comparable2_type.'</th>
                    <th>'.@$comparables[0]->comparable3_type.'</th>
                    </tr>
                    <tr>
                    <th>Location</th>
                    <th></th>
                    <th>'.@$comparables[0]->comparable1_type.'</th>
                    <th>'.@$comparables[0]->comparable2_type.'</th>
                    <th>'.@$comparables[0]->comparable3_type.'</th>
                    </tr>
                    <tr>
                    <th>Site area (acres)</th>
                    <th>'.@$comparables[0]->property_site_area.'</th>
                    <th>'.@$comparables[0]->comparable1_site_area.' $ '.@$comparables[0]->comparable1_site_area2.'</th>
                    <th>'.@$comparables[0]->comparable2_site_area.' $ '.@$comparables[0]->comparable2_site_area2.'</th>
                    <th>'.@$comparables[0]->comparable3_site_area.' $ '.@$comparables[0]->comparable3_site_area2.'</th>
                    </tr>
                    <tr>
                    <th>Adjustments (Gross/Net)</th>
                    <th></th>
                    <th>'.@$comparables[0]->comparable1_adjustments.' '.@$comparables[0]->comparable1_adjustments2.'</th>
                    <th>'.@$comparables[0]->comparable2_adjustments.' '.@$comparables[0]->comparable2_adjustments2.'</th>
                    <th>'.@$comparables[0]->comparable3_adjustments.' '.@$comparables[0]->comparable3_adjustments2.'</th>
                    </tr>
                    <tr>
                    <th>Adjusted values</th>
                    <th></th>
                    <th>'.@$comparables[0]->comparable1_adjusted_values.'</th>
                    <th>'.@$comparables[0]->comparable2_adjusted_values.'</th>
                    <th>'.@$comparables[0]->comparable3_adjusted_values.'</th>
                    </tr>
                </thead>
            </table>
            <p class="fw-b ">10.1.1.1   SUMMARY OF COMPARABLES</p>
            <p class="fw-b ">Market Sales</p>
            <p class="fw-b" style="font-size:15px;">We have reviewed the three comparables in relation to the subject land and find that the comparables are all located in similar areas.  We have adjusted all based on the size difference over the subject property and have applied a unit value of $20.00 per sq. ft..</p>
            <br><br>
            <table class="table"  style="">
            <thead>
                <tr>
                    <th></th>
                    <th>Area (sq.ft)</th>
                    <th></th>
                    <th>Unit Price (per sq.ft)</th>
                    <th> </th>
                    <th> </th>
                    <th>Rounded</th>
                </tr>
                <tr>
                <th>Land Acre</th>
                    <th>'.@$comparables[0]->property_site_area.'</th>
                    <th>×</th>
                    <th>$ '.@$comparables[0]->property_asessed_per_value.'</th>

                    <th> =</th>
                    <th>$ '.@$unit_price.'</th>
                    <th>$ '.round($unit_price, 2).' </th>
                </tr>
            </thead>
        </table>
            </div>
        </div><br><br><br>
        <footer><img src="'.$footer.'" width="770"></footer>
    </body>
        ';
        $content .= '
        <body>
        <div class="title mb-2">
            <span><img src="'.@$image.'" width="150" height="120"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
        </div>
        <div style="padding-top: 80px">
            <div class="first-box">
                <p class="fw-b bold">10.1.2   MARKET APPROACH - COMPARATIVE SALES DATA</p>
                <table class="table"  style="" >
                <thead>
                    <tr>
                    <th></th>
                    <th>Subject Property</th>
                    <th>Comparable 1</th>
                    <th>Comparable 2</th>
                    <th>Comparable 3</th>
                    </tr>
                    <tr>
                    <th>Address</th>
                    <th>'.@$comparables[0]->property_address.'</th>
                    <th>'.@$comparables[0]->comparable1_address.'</th>
                    <th>'.@$comparables[0]->comparable2_address.'</th>
                    <th>'.@$comparables[0]->comparable3_address.'</th>
                    </tr>
                    <tr>
                    <th>Building cost (Blended rate)</th>
                    <th>'.@$comparables[0]->property_building_cost.'</th>
                    <th>'.@$comparables[0]->comparable1_building_cost.'</th>
                    <th>'.@$comparables[0]->comparable2_building_cost.'</th>
                    <th>'.@$comparables[0]->comparable3_building_cost.'</th>
                    </tr>
                    <tr>
                    <th>Assessed per sq ft value</th>
                    <th>$ '.@$comparables[0]->property_asessed_per_value.'</th>
                    <th>$ '.@$comparables[0]->comparable1_asessed_per_value.'</th>
                    <th>$ '.@$comparables[0]->comparable2_asessed_per_value.'</th>
                    <th>$ '.@$comparables[0]->comparable3_asessed_per_value.'</th>
                    </tr>
                    <tr>
                    <th>GPS Coodinates/Ref #</th>
                    <th></th>
                    <th>'.@$comparables[0]->comparable1_gps_coordinates.'</th>
                    <th>'.@$comparables[0]->comparable2_gps_coordinates.'</th>
                    <th>'.@$comparables[0]->comparable3_gps_coordinates.'</th>
                    </tr>
                    <tr>
                    <th>Distance from subject</th>
                    <th></th>
                    <th>'.@$comparables[0]->comparable1_distance.' '.@$comparables[0]->comparable1_distance1.'</th>
                    <th>'.@$comparables[0]->comparable2_distance.' '.@$comparables[0]->comparable2_distance_from_subject.'</th>
                    <th>'.@$comparables[0]->comparable3_distance.' '.@$comparables[0]->comparable3_distance_from_subject.'</th>
                    </tr>
                    <tr>
                    <th>Date of sale</th>
                    <th></th>
                    <th>'.@$comparables[0]->comparable1_datesale.'</th>
                    <th>'.@$comparables[0]->comparable2_datesale.'</th>
                    <th>'.@$comparables[0]->comparable3_datesale.'</th>
                    </tr>
                    <tr>
                    <th>Sale price</th>
                    <th></th>
                    <th>'.@$comparables[0]->comparable1_sale_price.'</th>
                    <th>'.@$comparables[0]->comparable2_sale_price.'</th>
                    <th>'.@$comparables[0]->comparable3_sale_price.'</th>
                    </tr>
                    <tr>
                    <th>Source</th>
                    <th>'.@$comparables[0]->property_source.'</th>
                    <th>'.@$comparables[0]->comparable1_source.'</th>
                    <th>'.@$comparables[0]->comparable2_source.'</th>
                    <th>'.@$comparables[0]->comparable3_source.'</th>
                    </tr>
                    <tr>
                    <th>Comparable type</th>
                    <th></th>
                    <th>'.@$comparables[0]->comparable1_type.'</th>
                    <th>'.@$comparables[0]->comparable2_type.'</th>
                    <th>'.@$comparables[0]->comparable3_type.'</th>
                    </tr>
                    <tr>
                    <th>Location</th>
                    <th></th>
                    <th>'.@$comparables[0]->comparable1_type.'</th>
                    <th>'.@$comparables[0]->comparable2_type.'</th>
                    <th>'.@$comparables[0]->comparable3_type.'</th>
                    </tr>
                    <tr>
                    <th>Site area (acres)</th>
                    <th>'.@$comparables[0]->property_site_area.'</th>
                    <th>'.@$comparables[0]->comparable1_site_area.' $ '.@$comparables[0]->comparable1_site_area2.'</th>
                    <th>'.@$comparables[0]->comparable2_site_area.' $ '.@$comparables[0]->comparable2_site_area2.'</th>
                    <th>'.@$comparables[0]->comparable3_site_area.' $ '.@$comparables[0]->comparable3_site_area2.'</th>
                    </tr>
                    <tr>
                    <th>Building Type</th>
                    <th>'.@$comparables[0]->property_building_type.'</th>
                    <th>'.@$comparables[0]->comparable1_building_type.'</th>
                    <th>'.@$comparables[0]->comparable2_building_type.'</th>
                    <th>'.@$comparables[0]->comparable3_building_type.'</th>
                    </tr>
                    <tr>
                    <th>Design Style</th>
                    <th>'.@$comparables[0]->property_design_style.'</th>
                    <th>'.@$comparables[0]->comparable1_design_style.'</th>
                    <th>'.@$comparables[0]->comparable2_design_style.'</th>
                    <th>'.@$comparables[0]->comparable3_design_style.'</th>
                    </tr>
                    <tr>
                    <th>Age/Condition</th>
                    <th>'.@$comparables[0]->property_age.'</th>
                    <th>'.@$comparables[0]->comparable1_age.'</th>
                    <th>'.@$comparables[0]->comparable2_age.'</th>
                    <th>'.@$comparables[0]->comparable3_age.'</th>
                    </tr>
                    <tr>
                    <th>Gross Living Area</th>
                    <th>'.@$comparables[0]->property_gross_living_area.'</th>
                    <th>'.@$comparables[0]->comparable1_gross_living_area.'</th>
                    <th>'.@$comparables[0]->comparable2_gross_living_area.'</th>
                    <th>'.@$comparables[0]->comparable3_gross_living_area.'</th>
                    </tr>
                    <tr>
                    <th>Bedroom(Total)</th>
                    <th>'.@$comparables[0]->property_bedroom.'</th>
                    <th>'.@$comparables[0]->comparable1_bedroom.'</th>
                    <th>'.@$comparables[0]->comparable2_bedroom.'</th>
                    <th>'.@$comparables[0]->comparable3_bedroom.'</th>
                    </tr>
                    <tr>
                    <th>Bathrooms(Total)</th>
                    <th>'.@$comparables[0]->property_bathrooms.'</th>
                    <th>'.@$comparables[0]->comparable1_bathrooms.'</th>
                    <th>'.@$comparables[0]->comparable2_bathrooms.'</th>
                    <th>'.@$comparables[0]->comparable3_bathrooms.'</th>
                    </tr>
                    <tr>
                    <th>Improvements</th>
                    <th>'.@$comparables[0]->property_improvements.'</th>
                    <th>'.@$comparables[0]->comparable1_improvements.'</th>
                    <th>'.@$comparables[0]->comparable2_improvements.'</th>
                    <th>'.@$comparables[0]->comparable3_improvements.'</th>
                    </tr>
                    <tr>
                    <th>Adjustments (Gross/Net)</th>
                    <th></th>
                    <th>'.@$comparables[0]->comparable1_adjustments.' '.@$comparables[0]->comparable1_adjustments2.'</th>
                    <th>'.@$comparables[0]->comparable2_adjustments.' '.@$comparables[0]->comparable2_adjustments2.'</th>
                    <th>'.@$comparables[0]->comparable3_adjustments.' '.@$comparables[0]->comparable3_adjustments2.'</th>
                    </tr>
                    <tr>
                    <th>Adjusted values</th>
                    <th></th>
                    <th>'.@$comparables[0]->comparable1_adjusted_values.'</th>
                    <th>'.@$comparables[0]->comparable2_adjusted_values.'</th>
                    <th>'.@$comparables[0]->comparable3_adjusted_values.'</th>
                    </tr>
                    <tr>
                    <th></th>
                    <th></th>
                    <th>The comparables has been adjusted in relation to the lot and building size.</th>
                    <th>The comparables has been adjusted in relation to the lot and building size as well as the building condition and location preference</th>
                    <th>The comparables has been adjusted in relation to the lot and building size as well as the building condition.</th>
                    </tr>
                </thead>
            </table>
            </div>
        </div><br><br><br>
        <footer><img src="'.$footer.'" width="770"></footer>
    </body>
        ';
        $content .= '
        <body>
        <div class="title mb-2">
            <span><img src="'.@$image.'" width="150" height="120"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
        </div>
        <div style="padding-top: 80px">
            <div class="first-box">
                <p class="fw-b bold">10.2   THE COST APPROACH - INSURANCE REINSTATEMENT</p>
                <p class="fw-b " style="font-size:15px;">This Approach appraises the property from the viewpoint of a builder or Contractor. The expenses of building structure at today’s costs are computed, and then an estimate of any other improvements is added to that subtotal plus the associated professional fees thereby giving an insurance reinstatement value based on the cost approach. </p>
                <table class="table"  style="">
                <thead>
                    <tr>
                        <th></th>
                        <th>sq ft</th>
                        <th></th>
                        <th>sq ft </th>
                        <th></th>
                        <th></th>
                        <th></th>
                    </tr>
                    <tr>
                        <th>Floor area - Main building</th>
                        <th></th>
                        <th>×</th>
                        <th> </th>
                        <th>=</th>
                        <th></th>
                        <th></th>
                    </tr>
                    <tr>
                        <th>Improvements (landscaping and enclosures)</th>
                        <th></th>
                        <th>×</th>
                        <th> </th>
                        <th>=</th>
                        <th></th>
                        <th></th>
                    </tr>
                    <tr>
                        <th>Subtotal Building and improvements</th>
                        <th></th>
                        <th>×</th>
                        <th> </th>
                        <th>=</th>
                        <th></th>
                        <th></th>
                    </tr>
                    <tr>
                        <th>Professional fees (including demolition and removal)</th>
                        <th></th>
                        <th>×</th>
                        <th>s </th>
                        <th>=</th>
                        <th></th>
                        <th></th>
                    </tr>
                    <tr>
                        <th>Indicated value</th>
                        <th></th>
                        <th></th>
                        <th> </th>
                        <th>=</th>
                        <th></th>
                        <th></th>
                    </tr>
                    <tr>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th> </th>
                        <th><th>
                        <th></th>
                        <th></th>
                    </tr>
                    <tr>
                        <th>Insurance Reinstatement Value:</th>
                        <th></th>
                        <th></th>
                        <th> </th>
                        <th><th>
                        <th></th>
                        <th></th>
                    </tr>
                </thead>
                </table>
                <p class="fw-b">10.2.1 SUMMARY – COST APPROACH</p>
                <p class="fw-b" style="font-size:15px;">We have used this method to determine the insurance reinstatement value of the property.</p>
            </div>
        </div><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>
        <footer><img src="'.$footer.'" width="770"></footer>
    </body>
        ';
        $content .= '
        <body>
        <div class="title mb-2">
            <span><img src="'.@$image.'" width="150" height="120"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
        </div>
        <div style="padding-top: 80px">
            <div class="first-box">
            <p class="fw-b">10.3 VALUE BY PROFITS (INCOME APPROACH) METHOD</p>
            <table class="table"  style="">
                    <thead>
                        <tr>
                            <th>Gross annual income</th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                        <th>Rent per month</th>
                            <th>'.@$valuation_income->monthly_rent.'</th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                        <th>No of months</th>
                            <th>12</th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                        <th>Gross rental income</th>
                            <th></th>
                            <th>'.@$valuation_income->gross_annual.'</th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                        <th></th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                        <th>Less outgoings</th>
                            <th>'.@$valuation_income->less_vacancy_allowance.'</th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                        <th>Percent of outgoings</th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                        <th></th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                        <th>Subtotal</th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                        <th></th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                        <th></th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                        <th>Capitalization</th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                        <th>Amount of capitalization</th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                        <th>Capitalization amount</th>
                            <th>'.@$valuation_income->capitalization_value.'</th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                        <th></th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                        <th></th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                        <th>Indicated Value</th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                        <th></th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                        <th>Indicated value (rounded)</th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                        <th></th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                        <th>Date of inspection</th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                        <th>Reference Number</th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                        <th>Location</th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                        <th>Property Name</th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                        <th>Purpose of valuation</th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                        <th>Tenure</th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <th></th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div> <br><br><br><br><br><br><br><br><br><br><br><br><br>
        <footer><img src="'.$footer.'" width="770"></footer>
    </body>
        ';
        $content .= '
        <body>
        <div class="title mb-2">
            <span><img src="'.@$image.'" width="150" height="120"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
        </div>
        <div style="padding-top: 80px">
            <div class="first-box">
                <p class="fw-b ">11   SUMMARY OF KEY INPUTS INTO THE VALUATION AND REASONING</p>
                <p class="fw-b" style="font-size:15px;">'.@$valuations->summary_key.'</p>
                <p class="fw-b bold">12   VALUATIONS</p>
                <p class="fw-b" style="font-size:14px;">i. MARKET VALUE</p>
                <p class="fw-b" style="font-size:14px;">We are of the opinion that the current Market Value of the freehold interest of:</p>
                <p class="fw-b" style="text-align:center;font-size:15px;">'.@$re_property->name.'</p>
                <p class="fw-b" style="font-size:14px;">as at the date of 25th day of October 2021 is: -</p>
                <p class="fw-b" style="text-align:center;font-size:15px;">BDS $450,000.00<br>(Four hundred and fifty thousand Barbados dollars)</p>
                <p class="fw-b" style="font-size:14px;">We consider a period between 6 and 12 months is realistic to achieve this value, although we anticipate that a static economy and prevailing property market conditions may adversely affect the property performance.</p>
                <p class="fw-b" style="font-size:14px;">ii. INSURANCE REINSTATEMENT VALUE</p>
                <p class="fw-b" style="font-size:14px;">We are of the opinion that the current insurance reinstatement value of building structure at:</p>
                <p class="fw-b" style="text-align:center;font-size:15px;">'.@$re_property->name.'</p>
                <p class="fw-b" style="font-size:14px;">as at the date of 25th day of October 2021 is: -</p>
                <p class="fw-b" style="text-align:center;font-size:15px;">BDS $'.@$re_property->price.'</p>
            </div>
        </div>
        <footer><img src="'.$footer.'" width="770"></footer>
    </body>
        ';
        $content .= '
        <body>
        <div class="title mb-2">
            <span><img src="'.@$image.'" width="150" height="120"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
        </div>
        <div style="padding-top: 80px">
        <div class="first-box">
        <p class="fw-b bold">13   VALUATION CONSIDERATIONS</p>
            <p class="fw-b">13.1 GENERAL REMARKS</p>
            <p class="fw-b">COMPARABLE EVIDENCE</p>
            <p class="fw-b" style="font-size:14px;">For the primary purpose of market value, comparable evidence has been taken into account, we have extrapolated from other transactions within the area or of similar properties. In order to formulate our opinion of value, we have taken into consideration the comparable evidence and made verbal enquiries of local agents as well as our brokerage department to arrive at our valuation as this is used in conjunction.
Comparable properties are listed detailing address, purchase date and price.
            </p>
            <p class="fw-b bold">14 LIMITATION OF LIABILITY/PUBLICATION</p>
            <p class="fw-b" style="font-size:14px;">This Valuation Report is provided for the stated purpose and for the sole use of the named client. It is confidential to the client and his professional advisers and the Valuer accepts no responsibility whatsoever to any other person.Neither the whole nor any part of this Valuation Report nor any reference hereto may be included in any published document, circular, or statement, or published in any way, without the Valuer written approval of the form and context in which it may appear.
            </p>
        </div>
        </div><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>
        <footer><img src="'.$footer.'" width="770"></footer>
    </body>
        ';
        $content .= '
        <body>
        <div class="title mb-2">
            <span><img src="'.@$image.'" width="150" height="120"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
        </div>
        <div style="padding-top: 80px">
        <div class="first-box">
        <p class="fw-b bold">15. APEENDIX A – TERMS & CONDITIONS</p>
        <p class="fw-b" style="font-size:15px;">The certification of the Appraiser appearing in the Appraisal Report is subject to the following conditions and to such other specific and limiting conditions as are set forth by the Appraiser in the Report.</p>
        <ol class="decimal-type" style="list-style-type: decimal;">
            <li style="font-size:15px;">Our valuation has been prepared in accordance with the RICS Valuation Standards (The ‘Red Book’). The surveyor who inspected and valued the property is experienced in valuing this type of property and is suitably qualified in accordance with the ‘Red Book’.</li>
            <li style="font-size:15px;">The Appraiser assumes no responsibility for matters of a legal nature affecting the property appraised or title thereto, nor does the Appraiser render any opinion as to the title, which is assumed to be good and marketable. The property is appraised as though under responsible ownership. </li>
            <li style="font-size:15px;">Any sketch in the Report may show approximate dimensions and is included to assist the reader in visualizing the property. The Appraiser has made no survey of the property. </li>
            <li style="font-size:15px;">The Appraiser is not required to give testimony or appear in Court because of having made the Appraisal with reference to the property in question, unless arrangements have been previously made thereof. </li>
            <li style="font-size:15px;">Any distribution of the Valuation in the Report between land and improvements applies only under the existing program of utilization. The separate valuations for land and building must not be used in conjunction with any other Appraisal and are invalid if so used. </li>
        </ol>
        </div>
        </div>
        <footer><img src="'.$footer.'" width="770"></footer>
    </body>
        ';
        $content .= '
        <body>
        <div class="title mb-2">
            <span><img src="'.@$image.'" width="150" height="120"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
        </div>
        <div style="padding-top: 80px">
        <div class="first-box">
            <p style="font-size:15px;">6. The Appraiser assumes that there are no hidden or unapparent conditions of the property, subsoil, or structures which would render it more or less valuable. The Appraiser assumes no responsibility for such conditions, or for engineering which might be required to discover such factors. </p>
            <p style="font-size:15px;">7. Information, estimates and opinions furnished to the Appraiser and contained in the Report were obtained from sources considered reliable and believed to be true and correct. However, no responsibility for accuracy of such items furnished to the Appraiser can be assumed by the Appraiser. </p>
            <p style="font-size:15px;">8. Disclosure of the contents of the Appraisal Report is governed by the RICS Valuation Standards.</p>
            <p style="font-size:15px;">9. Neither all, nor any part of the content of the Report or copy thereof (including conclusions as to the property value, the identity of the Appraiser, professional designations, reference to any professional appraisal organizations or the firm with which the Appraiser is connected), shall be used for any purposes by anyone but the Client specified in the Report, the borrower, if appraisal fee paid by same, the Mortgagee or its successors and assigns, mortgage insurers, consultants, professional appraisal organizations, any department of government without the previous written consent of the Appraiser, nor shall it be conveyed by anyone to the public through advertising, public relations, news, sales or other media without the written consent and approval of the Appraiser. </p>
            <p style="font-size:15px;">10. On all appraisals, subject to satisfactory completion, repairs, or alterations, the Appraisal Report and value conclusion are contingent upon completion of the improvements in a workmanlike manner. </p>
        </div>
        </div>
        <footer><img src="'.$footer.'" width="770"></footer>
    </body>
        ';
        $content .= '
        <body>
        <div class="title mb-2">
            <span><img src="'.@$image.'" width="150" height="120"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
        </div>
        <div style="padding-top: 80px">
        <div class="first-box">
            <p style="font-size:15px;">11. The Appraiser reserves the right to change or alter the Appraisal Report after its submission if new facts are received that in the Appraiser’s opinion, warrant a change. </p>
            <p style="font-size:15px;">12. This report must not be construed as a building survey. We were specifically asked not to undertake such a survey and, therefore, we can give no guarantee that defects do not exist in the building.</p>
            <p style="font-size:15px;">13. In carrying out this Valuation we have assumed that:</p>
            <p style="font-size:15px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; a. Concerning construction, materials, services, fixtures and fittings:</p>
            <p style="font-size:15px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; i. No significant defects or cause to alter the valuation would be revealed by an inspection of those areas which have not been inspected.</p>
            <p style="font-size:15px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; ii. No hazardous or damaging materials or building techniques have been used in the property; there is no contamination in or from the ground; and the ground is not land-filled.</p>
            <p style="font-size:15px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; iii. The property is connected to, and there is the right to use, the reported main services.</p>
            <p style="font-size:15px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; iv. The valuation takes no account of furnishings, removable fittings and sales incentives of any description.</p>
            <p style="font-size:15px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; b. Concerning legal matters:</p>
            <p style="font-size:15px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; i. The property is sold with tenant possession (i.e., with leases rollover to the new owner).</p>
            <p style="font-size:15px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; ii. No laws are broken by the condition of the property or by its present or intended use.</p>
        </div>
        </div>
        <footer><img src="'.$footer.'" width="770"></footer>
    </body>
        ';
        $content .= '
        <body>
        <div class="title mb-2">
            <span><img src="'.@$image.'" width="150" height="120"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
        </div>
        <div style="padding-top: 80px">
        <div class="first-box">
            <p style="font-size:15px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; iii. The property is not subject to any particularly troublesome or unusual restrictions; it is not affected by any problems which would be revealed by the usual legal inquiries; and all necessary planning permissions and Building Regulations consents (including consents for alterations) have been obtained and complied with.</p>
            <p style="font-size:15px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; iv. The property has the right to use mains services on normal terms; and the main services and roads giving access to the property have been adopted (i.e., are under government authority, not private control).</p>
            <p class="fw-b bold">16. APPENDIX B – AREA VIEW</p>
            <p class="fw-b">16.1 AREA VIEW</p>
            <div class="main-content" style="text-align: left;">
            <img src="https://maps.googleapis.com/maps/api/staticmap?center='.@$property->property_latitude.','.@$property->property_longitude.'&zoom=12&size=500x300&maptype=roadmap&markers=color:red%7Clabel:%7C'.@$property->property_latitude.','.@$property->property_longitude.'&markers=color:red%7Clabel:G%7C'.@$property->property_latitude.','.@$property->property_longitude.'&markers=color:red%7Clabel:C%7C'.@$property->property_latitude.','.@$property->property_longitude.'&key=AIzaSyAHUdAPQxPuUCVtf47siqKkruTavMu8mT4" style="text-align: center;">
            </div>
        </div>
        </div>
        <footer><img src="'.$footer.'" width="770"></footer>
    </body>
        ';
        $content .= '
        <body>
        <div class="title mb-2">
            <span><img src="'.@$image.'" width="150" height="120"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
        </div>
        <div style="padding-top: 80px">
        <div class="first-box">
        <p class="fw-b">16.2 PARISH REPORT</p>
        <p class="fw-b" style="font-size:15px;">'.@$valuations->parish_report_pdf2.'</p>
        <p class="fw-b">16.3 AREA REPORT</p>
        <p class="fw-b" style="font-size:15px;">'.@$valuations->area_report_pd2.'</p>
        </div>
        </div>
        <footer><img src="'.$footer.'" width="770"></footer>
    </body>
        ';
        $content .= '
        <body>
        <div class="title mb-2">
            <span><img src="'.@$image.'" width="150" height="120"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
        </div>
        <div style="padding-top: 80px">
        <div class="first-box">
            <p class="fw-b bold">17. APPENDIX C – PHOTOS</p>
            <div class="row">
            ';
            if(isset($property_images))
            {
            foreach($property_images as $x => $images_value)
            $content .= '
                <div class="col-md-3"><img src="'.@$images_value.'" width="500" height="300"></div>
            ';
            }
            $content .= '
            </div>
        </div>
        </div><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br
        <footer><img src="'.$footer.'" width="770"></footer>
    </body>
        ';
        $content .= '
        <body>
        <div class="title mb-2">
            <span><img src="'.@$image.'" width="150" height="120"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
        </div>
        <div style="padding-top: 80px">
        <div class="first-box">
        <p class="fw-b">18 APPENDIX D - VALUATION METHODOLOGY & DEFINITION OF MARKET VALUE</p>
        <p class="fw-b" style="font-size:15px;">a. Value is the most probable price…reasonably obtainable in the market on the valuation date in keeping with the Market Value definition. It is the best price reasonably obtainable by the seller and the most advantageous price reasonably obtainable by the buyer. This estimate specifically excludes an estimated price inflated or deflated by special terms or circumstances such as atypical financing, sale and leaseback arrangements, special considerations or concessions granted by anyone associated with the sale, or any element of special value. </p>
        <p class="fw-b" style="font-size:15px;">b. an asset should exchange...refers to the fact that the value of an asset is an estimated amount rather than a predetermined amount or actual sale price. It is the price in a transaction that meets all other elements of the Market Value definition should be completed on the valuation date. Note: The words asset or assets are deemed to include liability or liabilities, except where it is expressly stated otherwise, or is clear from the context that liabilities are excluded.
</p>
        <p class="fw-b" style="font-size:15px;">c. on the valuation date...requires that the value is time specific as of a given date. Because markets and market conditions may change, the estimated value may be incorrect or inappropriate at another time. The valuation amount will reflect the actual market state and circumstances as of the effective valuation date, not as of either a past or future date. The definition also assumes simultaneous exchange and completion of the contract for sale without any variation in price that might otherwise be made. </p>

        </div>
        </div>
        <footer><img src="'.$footer.'" width="770"></footer>
    </body>
        ';
        $content .= '
        <body>
        <div class="title mb-2">
            <span><img src="'.@$image.'" width="150" height="120"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
        </div>
        <div style="padding-top: 80px">
        <div class="first-box">
        <p class="fw-b" style="font-size:15px;">d. between a willing buyer...refers to one who is motivated, but not compelled to buy. This buyer is neither over eager nor determined to buy at any price. This buyer is also one who purchases in accordance with the realities of the current market and with current market expectations, rather than in relation to an imaginary or hypothetical market that cannot be demonstrated or anticipated to exist. The assumed buyer would not pay a higher price than the market requires. The present owner is included among those who constitute "the market”. </p>
        <p class="fw-b" style="font-size:15px;">e. a willing seller...is neither an over eager nor a forced seller prepared to sell at any price, nor one prepared to hold out for a price not considered reasonable in the current market. The willing seller is motivated to sell the asset at market terms for the best price attainable in the open market after proper marketing, whatever that price may be. The factual circumstances of the actual property owner are not a part of this consideration because the willing seller is a hypothetical owner.  </p>
        <p class="fw-b" style="font-size:15px;">f. in an arms length transaction....is one between parties who do not have a particular or special relationship, e.g., parent and subsidiary companies or landlord and tenant, that may make the price level uncharacteristic of the market or inflated because of an element of special value. The Market Value transaction is presumed to be between unrelated parties each acting independently.  </p>
        <p class="fw-b" style="font-size:15px;">g.  after proper marketing...means that the asset would be exposed to the market in the most appropriate manner to effect its disposal at the best price reasonably obtainable in accordance with the Market Value definition. </p>
        </div>
        </div>
        <footer><img src="'.$footer.'" width="770"></footer>
    </body>
        ';
        $content .= '
        <body>
        <div class="title mb-2">
            <span><img src="'.@$image.'" width="150" height="120"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
        </div>
        <div style="padding-top: 80px">
        <div class="first-box">
        <p class="fw-b" style="font-size:15px;">The method of sale is deemed to be that most appropriate to obtain the best price in the market to which the seller has access. The length of exposure time is not a fixed period but will vary according to the type of asset and market conditions. The only criterion is that there must have been sufficient time to allow the asset to be brought to the attention of an adequate number of market participants. The exposure period occurs prior to the valuation date.</p>
        <p class="fw-b" style="font-size:15px;">h.  where the parties had each acted knowledgeably; prudently...presumes that both the willing buyer and the willing seller are reasonably informed about the nature and characteristics of the asset, its actual and potential uses and the state of the market as of the valuation date. Each is further presumed to use that knowledge prudently to seek the best price that is most favourable for their respective positions in the transaction. Prudence is assessed by referring to the state of the market at the valuation date, not with benefit of hindsight at some later date. For example, it is not necessarily imprudent for a seller to sell assets in a market with falling prices at a price that is lower than previous market levels. In such cases, as is true for other exchanges in markets with changing prices, the prudent buyer or seller will act in accordance with the best market information available at the time. </p>
        <p class="fw-b" style="font-size:15px;">i.   and without compulsion...establishes that each party is motivated to undertake the transaction, but neither is forced or unduly coerced to complete it. </p>

        </div>
        </div><br><br><br><br>
        <footer><img src="'.$footer.'" width="770"></footer>
    </body>
        ';
        $content .= '
        <body>
        <div class="title mb-2">
            <span><img src="'.@$image.'" width="150" height="120"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
        </div>
        <div style="padding-top: 80px">
        <div class="first-box">

        <p class="fw-b bold">19 APPENDIX E – DEFINITIONS </p>
        <p class="fw-b" style="font-size:15px;">1.  The highest and best use as defined by The International Valuation Standards Council (IVSC) is “the most probable use of a property which is physically possible, appropriately justified, legally permissible, financially feasible and which results in the highest value of the property being valued”.</p>
        <p class="fw-b" style="font-size:15px;">2. The Market Approach Method - The Approach appraises property from the viewpoint of a potential buyer-user. Recent sales in the same or a comparable area of size and quality similar to that of the Subject Property are compiled and analysed as to utility, size, quality, location and time.</p>
        </div>
        </div><br><br><br><br><br><br><br><br>
        <footer><img src="'.$footer.'" width="770"></footer>
    </body>
        ';
        return \Response::make($content,200, $headers);
    }

    /**
     * Create a CRM contact from the valuation modify page (AJAX).
     */
    public function saveValuationContact(Request $request)
    {
        $firstName = trim((string) $request->input('fname', ''));
        $lastName = trim((string) $request->input('lname', ''));
        $companyName = trim((string) $request->input('company', ''));

        if ($firstName === '' && $lastName === '' && $companyName === '') {
            return response()->json([
                'success' => false,
                'error' => 'Please enter a first name, last name, or company name.',
            ], 422);
        }

        $valuationId = (int) $request->input('valuation_id');
        if ($valuationId <= 0 || ! DB::table('valuations')->where('id', $valuationId)->exists()) {
            return response()->json([
                'success' => false,
                'error' => 'Invalid valuation.',
            ], 422);
        }

        if (($firstName !== '' || $lastName !== '')
            && DB::table('crm_contacts')->where('first_name', $firstName)->where('last_name', $lastName)->exists()) {
            return response()->json([
                'success' => false,
                'error' => 'A contact with this name already exists.',
            ], 422);
        }

        $email = trim((string) $request->input('cemail', ''));
        if ($email !== '') {
            if (DB::table('crm_contacts')->where('email', $email)->exists()) {
                return response()->json([
                    'success' => false,
                    'error' => 'The email has already been taken.',
                ], 422);
            }
        } else {
            $email = 'contact-' . $valuationId . '-' . uniqid('', true) . '@noemail.local';
        }

        $referedBy = (int) $request->input('reffered_by', 0);
        $categoryId = (int) $request->input('category_id', 0);
        $now = now();

        $contactId = DB::table('crm_contacts')->insertGetId([
            'type' => $request->input('type', 'person') ?: 'person',
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => $email,
            'phone' => $request->input('cmobile'),
            'company_name' => $companyName !== '' ? $companyName : null,
            'job_title' => $request->input('job_title'),
            'category_id' => $categoryId > 0 ? $categoryId : 1,
            'description' => $request->input('desc'),
            'skype' => $request->input('cskype'),
            'refered_by' => $referedBy > 0 ? $referedBy : null,
            'status' => 'active',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        if (! $contactId) {
            return response()->json([
                'success' => false,
                'error' => 'Contact not saved. Please try again.',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'id' => $contactId,
            'redirect_url' => route('valuations.view', $valuationId),
        ]);
    }

    /**
     * Build land_site rows for valuations.land JSON from the request.
     */
    protected function buildLandSiteFromRequest(Request $request, array $existingLand = []): array
    {
        if (! $request->has('land_area_gross')) {
            $existing = $existingLand['land_site'] ?? [];
            return is_array($existing) ? array_values($existing) : [];
        }

        $values = $request->input('land_area_gross', []);
        $roadReserve = $request->input('road_reserve', []);
        $landNet = $request->input('land_area_net', []);
        $landUnit = $request->input('land_area_unit', []);
        $entries = [];

        foreach ($values as $i => $gross) {
            if ($gross === null || $gross === '') {
                continue;
            }

            $entries[] = [
                'land_area_gross' => $gross,
                'road_reserve' => $roadReserve[$i] ?? '',
                'land_area_net' => str_replace(',', '', (string) ($landNet[$i] ?? '')),
                'land_area_unit' => $landUnit[$i] ?? '',
            ];
        }

        return $entries;
    }
}
