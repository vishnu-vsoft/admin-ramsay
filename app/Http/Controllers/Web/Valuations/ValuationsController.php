<?php

namespace Vanguard\Http\Controllers\Web\Valuations;
use Vanguard\Support\Enum\UserStatus;
use Illuminate\Http\Request;
use Vanguard\Http\Controllers\Controller;
use Vanguard\Valuation;
use Vanguard\Valuation1;
use DataTables;
// use PDF;
use Vanguard\User;
use Vanguard\Contact;
use PDF;
use Vanguard\ValuationOptionMaping;
use Vanguard\Role;
use Illuminate\Support\Facades\Log;

class ValuationsController extends Controller
{
    //

    public function index()
    {
        return view('valuations.valuation_list');
    }
    public function completedValuations()
    {
        return view('valuations.completed');
    }
    public function AssignedValuations()
    {
        return view('valuations.assigned');
    }

    public function dataTable(){

        $data = Valuation::latest()->where('status','!=','deleted')->with('category','status')->get();
        return \Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                if($row->status=='deleted')
                {
                    $btn='';
                    return $btn;

                }else
                {
                $btn = '<a href="/valuations/' . $row->id . '/modify/" class="btn btn-icon edit" title="Edit User"><i class="fas simple-icon-note"></i></a><a href="/valuations/' . $row->id . '/delete" class="btn btn-icon" title="Delete User" data-method="DELETE" data-confirm-title="Please Confirm" data-confirm-text="Are you sure that you want to delete this Valuation?"  data-confirm-delete="Yes!"><i class="fas simple-icon-trash"></i></a><a href="/valuations/' . $row->id . '/copy/" class="btn btn-success btn-xs mb-2" data-toggle="popover" data-placement="top" data-content="">Copy</a>';
                return $btn;
                }
            })
            ->addColumn('category', function ($row) {
                $category = $row->category->name;
                return $category;
            })

            ->rawColumns(['action','category'])
            ->make(true);
    }
    public function dataTableCompleted()
    {  $data = Valuation::latest()->where('status','completed')->with('category','status')->get();
        return \Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                $btn = '<a href="/valuations/' . $row->id . '/modify/" class="btn btn-icon edit" title="Edit User"><i class="fas simple-icon-note"></i></a><a href="/valuations/' . $row->id . '/delete" class="btn btn-icon" title="Delete User" data-method="DELETE" data-confirm-title="Please Confirm" data-confirm-text="Are you sure that you want to delete this Valuation?"  data-confirm-delete="Yes!"><i class="fas simple-icon-trash"></i></a>';
                return $btn;
            })
            ->addColumn('category', function ($row) {
                $category = $row->category->name;
                return $category;
            })
            ->addColumn('status', function ($row) {
                $status = '<span class="badge badge-success mb-1" style="font-size: 10px">Completed</span>';
                return $status;
            })
            ->rawColumns(['action', 'status','category'])
            ->make(true);

    }
    public function dataTableAssigned()
    {

        $data = Valuation::latest()->where('assigned_id','>',0)->where('status','assigned')->with('category','status','user')->get();
        return \Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                $btn = '<a href="/valuations/' . $row->id . '/modify/" class="btn btn-icon edit" title="Edit User"><i class="fas simple-icon-note"></i></a><a href="/valuations/' . $row->id . '/delete" class="btn btn-icon" title="Delete User" data-method="DELETE" data-confirm-title="Please Confirm" data-confirm-text="Are you sure that you want to delete this Valuation?"  data-confirm-delete="Yes!"><i class="fas simple-icon-trash"></i></a>';
                return $btn;
            })
            ->addColumn('category', function ($row) {
                $category = $row->category->name;
                return $category;
            })
            ->addColumn('status', function ($row) {
                $status = '<span class="badge badge-lg badge badge-info mb-1" style="font-size: 10px">Assigned</span>';
                return $status;
            })
            ->rawColumns(['action', 'status','category'])
            ->make(true);

    }
    public function createContact(Request $request){

        $client_user                     = new Contact;
        $client_user->company_id       = $request->input('client_company_id');
        $client_user->first_name         = $request->input('client_first_name');
        $client_user->last_name          = $request->input('client_last_name');
        $client_user->phone              = $request->input('client_phone');
        $client_user->address            = $request->input('client_address');
        $client_user->city               = $request->input('client_city');
        $client_user->region             = $request->input('client_region');
        $client_user->country_id         = $request->input('client_country_id');
        $client_user->email              = $request->input('client_email');
        $client_user->job_title          = $request->input('client_job_title');
        $client_user->skype              = $request->input('client_skype');
        $client_user->status             =UserStatus::ACTIVE;
        $client_user->save();
    }
    public function saveValuation1(Request $request){
        Log::info("source =". $request->input('applicant_email'));
        // Log::info("checkbox =". implode(',', $request->input('checkbox')));
        // Log::info("source =". $request);
        // $user = Role::where('name', 'User')->first();
        $valuation = Valuation::where('id',$request->input('id'))->first();
        $valuation->status                = $request->input('status');
        $valuation->client_id            =  $request->input('client_id');
        $valuation->appraiser_id         = $request->input('appraiser_id');
        $valuation->applicant_id            =  $request->input('applicant_id');
        $valuation->save();
        Log::info("valuation->id =". $valuation->id);
        return response()->json(['success'=>"Data Updated"]);
    }
    public function saveValuationProperty(Request $request){
        $valuation = Valuation::where('id',$request->input('id'))->first();
        $valuation->legal_decription     = $request->input('legal_description');
        $valuation->title_reference      = $request->input('title_reference');
        $valuation->country              = $request->input('country');
        $valuation->state                = $request->input('state');
        $valuation->city_municipality    = $request->input('city_municipality');

        $valuation->district             = $request->input('district');
        $valuation->region               = $request->input('region');
        $valuation->latitude             = $request->input('latitude');
        $valuation->longitude            = $request->input('longitude');
        $valuation->cadastral_no         = $request->input('cadastral_no');
        $valuation->house_no             = $request->input('house_no');
        $valuation->apartment_no         = $request->input('apartment_no');


        $valuation->property_no          = $request->input('property_no');
        $valuation->block_no             = $request->input('block_no');
        $valuation->parcel               = $request->input('parcel');
        $valuation->volume               = $request->input('volume');
        $valuation->folio                = $request->input('folio');

        $valuation->caveat_property_title= $request->input('caveat_property_title');
        $valuation->property_appraised   = $request->input('property_appraised');
        $valuation->market_value         = $request->input('market_value');
        $valuation->fractionalInterestRadio= $request->input('fractionalInterestRadio');
        $valuation->existing_use         = $request->input('existing_use');
        $valuation->occupied_by         = $request->input('occupied_by');
        $valuation->comment_property_details         = $request->input('comment_property_details');
        $valuation->save();
        Log::info("valuation->id =". $request->input('comment_property_details'));
        $option[] =  [
            'valuation_id' =>   $valuation->id,
            'option' => 'purpose_appraisal',
            'value' => $request->input('purpose_appraisal') ,
            'explanation' => $request->input('purpose_appraisal_remarks'),
        ];
        $option[] =  [
            'valuation_id' =>   $valuation->id,
            'option' => 'intendeduse_appraisal',
            'value' => $request->input('intendeduse_appraisal'),
            'explanation' => $request->input('intendeduse_appraisal_remarks'),
        ];
        $option[] =  [
            'valuation_id' =>   $valuation->id,
            'option' => 'requested_by',
            'value' => $request->input('requested_by') ,
            'explanation' => $request->input('requested_by_remarks'),
        ];
        $option[] =  [
            'valuation_id' =>   $valuation->id,
            'option' => 'subject_property',
            'value' => $request->input('subject_property') ,
            'explanation' => $request->input('subject_property_remarks'),
        ];
        ValuationOptionMaping::insert($option);
        Log::info("valuation->id =". $request->input('comment_property_details'));
        return response()->json(['success'=>"Data Updated"]);
    }

    public function saveValuationNeighbourhood(Request $request){
        $valuation = Valuation::where('id',$request->input('id'))->first();
        $option[] =  [
            'valuation_id' =>   $valuation->id,
            'option' => 'nature_district_select',
            'value' => $request->input('nature_district_select') ,
            'explanation' => $request->input('nature_district_select_remarks'),
        ];
        $option[] =  [
            'valuation_id' =>   $valuation->id,
            'option' => 'district_trend',
            'value' => $request->input('district_trend'),
            'explanation' => $request->input('district_trend_remarks'),
        ];
        $option[] =  [
            'valuation_id' =>   $valuation->id,
            'option' => 'build_up',
            'value' => $request->input('build_up') ,
            'explanation' => $request->input('build_up_remarks'),
        ];
        ValuationOptionMaping::insert($option);
        return response()->json(['success'=>"Data Updated"]);
    }
    public function saveValuationConformity( Request $request){
        $valuation = Valuation::where('id',$request->input('id'))->first();
        $option[] =  [
            'valuation_id' =>   $valuation->id,
            'option' => 'nature_district_select',
            'value' => $request->input('age_select') ,
            'explanation' => $request->input('age_select_remarks'),
        ];
         $option[] =  [
            'valuation_id' =>   $valuation->id,
            'option' => 'nature_district_select',
            'value' => $request->input('condition_select') ,
            'explanation' => $request->input('condition_select_remarks'),
        ];
         $option[] =  [
            'valuation_id' =>   $valuation->id,
            'option' => 'nature_district_select',
            'value' => $request->input('size_select') ,
            'explanation' => $request->input('size_select_remarks'),
        ];
        ValuationOptionMaping::insert($option);
        $valuation1 = new Valuation1;
        $valuation1->valuation_id     = $valuation->id;
        $valuation1->market_overview_select= $request->input('market_overview_select');
        $valuation1->market_demand_select  = $request->input('market_demand_select');
        $valuation1->price_trend            = $request->input('price_trend');
        $valuation1->preominant            = $request->input('preominant');
        $valuation1->save();
        return response()->json(['success'=>"Data Updated"]);
    }

    public function saveValuationPresentLand(Request $request){
        $valuation1 = Valuation1::where('valuation_id',$request->input('id'))->first();
        $valuation1->family_1     = $request->input('family_1');
        $valuation1->family_2_4     = $request->input('family_2_4');
        $valuation1->family_multi     = $request->input('family_multi');
        $valuation1->na_select     = $request->input('na_select');
        $valuation1->to_years     = $request->input('to_years');
        $valuation1->price_from     = $request->input('price_from');
        $valuation1->price_to     = $request->input('price_to');
        $valuation1->adverserRadio     = $request->input('adverserRadio');
        $valuation1->save();
        return response()->json(['success'=>"Data Updated"]);
    }
    public function saveValuationDistanceTo(Request $request){
        $valuation1 = Valuation1::where('valuation_id',$request->input('id'))->first();
        $valuation1->primary_school     = $request->input('primary_school');
        $valuation1->secondary_school     = $request->input('secondary_school');
        $valuation1->public_transporation     = $request->input('public_transporation');
        $valuation1->shopping_facilities     = $request->input('shopping_facilities');
        $valuation1->comment_on_neighbourhood     = $request->input('comment_on_neighbourhood');
        $valuation1->primary_school_unit     = $request->input('primary_school_unit');
        $valuation1->secondary_school_unit     = $request->input('secondary_school_unit');
        $valuation1->public_transporation_unit     = $request->input('public_transporation_unit');
        $valuation1->shopping_facilities_unit     = $request->input('shopping_facilities_unit');
        $valuation1->save();
        return response()->json(['success'=>"Data Updated"]);
    }
    public function saveValuationLandSite(Request $request){
        $valuation1 = Valuation1::where('valuation_id',$request->input('id'))->first();
        $valuation1->land_area_grose     = $request->input('land_area_grose');
        $valuation1->land_area_unit     = $request->input('land_area_unit');
        $valuation1->road_reserve     = $request->input('road_reserve');
        $valuation1->land_area_net     = $request->input('land_area_net');
        $valuation1->land_data_source_select     = $request->input('land_data_source_select');
        $valuation1->topography_select     = $request->input('topography_select');
        $valuation1->save();
        return response()->json(['success'=>"Data Updated"]);
    }




    public function downloadPDF() {

        $pdf = PDF::loadView('valuations\pdf\sample');

        return $pdf->download('disney.pdf');
}
}
