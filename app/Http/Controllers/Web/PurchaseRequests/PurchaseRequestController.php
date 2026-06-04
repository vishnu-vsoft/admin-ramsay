<?php

namespace Vanguard\Http\Controllers\Web\PurchaseRequests;

use Illuminate\Http\Request;
use Vanguard\Http\Controllers\Controller;
use DB;
use Illuminate\Support\Facades\Storage;
use Auth;
use Vanguard\PurchaseRequest;
use Vanguard\Category;
use Vanguard\Status;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

class PurchaseRequestController extends Controller
{

    public function index()
    {
        $purchase_requests = PurchaseRequest::with('status','category')->get();
        return view('purchase_requests.index',compact('purchase_requests'));

    }
    public function view($id)
    {
        $categories  =  Category::where('status', 'published')->get();
        $data =   DB::table('purchase_requests')
            ->leftjoin('re_categories', 're_categories.id','=', 'purchase_requests.category_id')
            ->leftjoin('statuses', 'purchase_requests.status_id','=', 'statuses.id')
            ->select('purchase_requests.*','re_categories.name as category_name','statuses.status_type as status')
            ->where('purchase_requests.id',$id)
            ->first();
        return view('purchase_requests.view',compact('data','categories'));

    }
    public function create()
    {
        $features_subgrp  =  DB::table('re_features')
            ->join('re_features_option_groups', 're_features.re_feature_option_group_id','=', 're_features_option_groups.id')
            ->select('re_features.*','re_features_option_groups.name as option_name','re_features_option_groups.mandatory','re_features_option_groups.multiselect_integer','re_features_option_groups.type')
            ->where('re_features.status', 'published')
            ->where('re_features.active', 1)
            ->where('re_features_option_groups.is_main_group', 0)
            ->get();
        $categories  =  Category::where('status', 'published')->get();
        return view('purchase_requests.create',compact('categories','features_subgrp'));

    }
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'square_footage'          => 'required',
            'type' => 'required',
        ]);

        $purchase_requests             = new PurchaseRequest;
        $purchase_requests->first_name = $request->input('customer_first_name');
        $purchase_requests->last_name  = $request->input('customer_last_name');
        $purchase_requests->category_id  = $request->input('type');
        $purchase_requests->phone  = $request->input('customer_phone');
        $purchase_requests->email  = $request->input('customer_email');
        $purchase_requests->number_bedroom  = empty($request->input('no_of_bedrooms_min'))?0:$request->input('no_of_bedrooms_min');
        $purchase_requests->number_bathroom  = empty($request->input('no_of_bathrooms_min'))?0:$request->input('no_of_bathrooms_min');
        $purchase_requests->square  = empty($request->input('square_footage'))?0:$request->input('square_footage');
        $purchase_requests->price_range_from  = $request->input('price_min');
        $purchase_requests->price_range_to  = $request->input('price_max');
        $purchase_requests->additional_info  = $request->input('add_info');
        $purchase_requests->preferred_city  = $request->input('prefered_city');
        $purchase_requests->preferred_state  = $request->input('prefered_state');
        $purchase_requests->status_id  = 1;
        $purchase_requests->type  = '';
        $purchase_requests->save();

        return redirect('purchase-requests')->withSuccess(__('Succesfully Created purchase request with id # '.$purchase_requests->id.''));

    }
    public function delete($id)
    {

        $status_delete = Status::where('status_type','deleted')->first();
        $data          = array('status_id'=> $status_delete->id);
        $affectedRows  = PurchaseRequest::where('id', $id)->update($data);
        return redirect()->route('purchase-requests.list')
            ->withSuccess(__('successfully Deleted.'));

    }
}
