<?php

namespace Vanguard\Http\Controllers\Web\Properties;

use Illuminate\Database\Eloquent\Model;
use Vanguard\Comparables;
use Vanguard\Http\Controllers\Controller;
use Vanguard\Category;
use Vanguard\Options;
use Vanguard\Country;
use Vanguard\OptionGroups;
use Vanguard\Currency;
use Vanguard\Property;
use Vanguard\PropertyFeatures;
use Vanguard\CrmContacts;
use Vanguard\Address;
use Vanguard\City;
use Vanguard\Status;
use Vanguard\Exports\PropertyExport;
use Vanguard\Exports\AllPropertyExport;
use Illuminate\Http\Request;
use DB;
use Illuminate\Support\Facades\Storage;
use Auth;
use Vanguard\Slug;
use Illuminate\Support\Str;
use Image;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\App;
use Vanguard\Valuation;
use Redirect;
use Vanguard\PropertyFiles;
use Vanguard\PropertyTemp;
use Vanguard\LanguageMeta;
use Vanguard\TransferTypes;
use Vanguard\PropertyTransactions;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Facades\Excel;


include('../lib.php');



class PropertyController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */



    public function index(Request $request)
    {
        $prop_name = $request->input('prop_name');
        $search = $request->input('search');
        $moderation_status = $request->input('status');
        $category_id       = $request->input('type');
		 $expiry_date       = $request->input('expiry_date');
        $bedroom_min       = $request->input('no_of_bedrooms_min');
        $bedroom_max       = $request->input('no_of_bedrooms_max');
        $land_area_max     = $request->input('land_area_max');
        $land_area_min     = $request->input('land_area_min');
        $floor_area_max    = $request->input('floor_area_max');
        $floor_area_min    = $request->input('floor_area_min');
        $bathroom_min      = $request->input('no_of_bathrooms_min');
        $bathroom_max      = $request->input('no_of_bathrooms_max');
        $price_max         = $request->input('price_max');
        $price_min         = $request->input('price_min');
        $address_id        = $request->input('address');
        $categories        =  Category::where('status', 'published')->get();
        $address           =  City::all();
        $status            =  Status::where('table_name', 're_properties')->where('active_yn', 1)->orderBy('name', 'ASC')->get();
        $data              = Property::query();
        if ($request->has('search')) {
            $data->where('name', 'like', '%' . $search . '%');
            $data->orwhere('id', 'like', '%' . $search . '%');

        }
        if ($request->has('address')) {
            $data->whereIn('city_id', $address_id);
        }
        if ($request->has('prop_name')) {
            $data->where('name', 'like', '%' . $prop_name . '%');
        }

        if ($request->has('no_of_bedrooms_min') && $bedroom_min != '') {
            $data->where('number_bedroom', '>=', $bedroom_min);
        }
        if ($request->has('no_of_bedrooms_max') && $bedroom_max != '') {
            $data->where('number_bedroom', '<=', $bedroom_max);
        }
        if ($request->has('no_of_bathrooms_min') && $bathroom_min != '') {
            $data->where('number_bathroom', '>=', $bathroom_min);
        }
        if ($request->has('no_of_bathrooms_max') && $bathroom_max != '') {
            $data->where('number_bathroom', '<=', $bathroom_max);
        }
        if ($request->has('land_area_min') && $land_area_min != '') {
            $data->where('land_area', '>=', $land_area_min);
        }
        if ($request->has('land_area_max')  && $land_area_max != '') {
            $data->where('land_area', '<=', $land_area_max);
        }
        if ($request->has('floor_area_min') && $floor_area_min != '') {
            $data->where('floor_area', '>=', $floor_area_min);
        }
        if ($request->has('floor_area_max') && $floor_area_max != '') {
            $data->where('floor_area', '<=', $floor_area_max);
        }

        if ($request->has('price_min') && $price_min != null) {
            $data->where('price', '>=', $price_min);
        }
        if ($request->has('price_max') && $price_max != null) {
            $data->where('price', '<=', $price_max);
        }
        if ($request->has('type') && $category_id != null) {
            $data->where('category_id', $category_id);
        }
		 if ($request->has('expiry_date') && $expiry_date != null) {
            $data->where( 'expire_date', '=', $expiry_date);
        }
        if ($request->has('status')) {
            $data->whereIn('status_id', $moderation_status);
        }
        $nextquery = $request->all();

        $sum       = $data->sum('price');
        if ($search != "") {
            $data      = $data->with('currency', 'city', 'category', 'status')->orderBy('name', 'ASC')->paginate();


        }else{
       $data      = $data->with('currency', 'city', 'category', 'status')->orderBy('id', 'DESC')->paginate();

        }
        // $data      = $data->with('currency', 'city', 'category', 'status')->orderBy('name', 'ASC')->get();
        $property_count   =  $data->total();

        // dd($data);
        return view('properties.index', compact('categories', 'search','property_count', 'address', 'data', 'status', 'sum', 'nextquery'));
    }


// select all prroperty list and downlod as csv ----



public function getPropertyToExcel(Request $request)
{
	 set_time_limit(1000);
        ini_set('memory_limit', '-1');

    return \Excel::download(new PropertyExport(), 'property.csv');
}

    public function getAllPropertyToCSV(Request $request)
    {
		 set_time_limit(1000);
        ini_set('memory_limit', '-1');

        return \Excel::download(new AllPropertyExport(), 'property.csv');
    }

    public function getAllPropertyToExcel(Request $request)
    {
 set_time_limit(1000);
        ini_set('memory_limit', '-1');
        return \Excel::download(new AllPropertyExport(), 'property.xls');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categories       =  Category::where('status', 'published')->get();
        $currencies       =  Currency::all();
        $features         =  OptionGroups::where('active', '1')->get();
        $countries        =  Country::all();
        $features_subgrp  =  DB::table('re_features')
            ->join('re_features_option_groups', 're_features.re_feature_option_group_id', '=', 're_features_option_groups.id')
            ->select('re_features.*', 're_features_option_groups.name as option_name', 're_features_option_groups.mandatory', 're_features_option_groups.multiselect_integer', 're_features_option_groups.type')
            ->where('re_features.status', 'published')
            ->where('re_features.active', 1)
            ->where('re_features_option_groups.is_main_group', 0)
            ->get();
        return view('properties.add-property', compact('categories', 'features', 'features_subgrp', 'countries', 'currencies'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function add(Request $request)
    {

        $request->validate([
            'category_id'          => 'required',
            'transaction_id'       => 'required',
            'name'                 => 'required|unique:re_properties'
        ]);

        $type                  = Options::findOrFail($request->input('transaction_id'));

        DB::enableQueryLog();
        $property              = new Property;
        $property->category_id = $request->input('category_id');
        $property->name        = $request->input('name');
        if ($type != '') {
            if ($type->name == 'Sales') {
                $property->type   = 'sale';
                $property->status = 'selling';
            } elseif ($type->name == 'Rent') {
                $property->type   = 'rent';
                $property->status = 'renting';
            } else {
                $property->type   = 'other';
                $property->status = 'other';
            }
        }

        $property->save();
        //dd(DB::getQueryLog());
        $insert_id             = $property->id;

        if ($insert_id > 0) {

            $features              = new PropertyFeatures;
            $features->property_id = $insert_id;
            $features->feature_id  = $request->input('transaction_id');
            $features->save();


            $slug                 = new Slug;
            $slug->key            = Str::slug($request->input('name'));
            $slug->reference_id   = $insert_id;
            $slug->prefix         = 'properties';
            $slug->reference_type = 'Botble\RealEstate\Models\Property';
            $slug->save();


            $language_meta               = new LanguageMeta;
            $language_meta->reference_id = $insert_id;
            $language_meta->lang_meta_code = 'en_US';
            $language_meta->reference_type = 'Botble\RealEstate\Models\Property';
            $language_meta->lang_meta_origin = md5($this->getRandomString(10) . $insert_id);
            $language_meta->save();


            return redirect('properties/' . $insert_id . '/modify');
        } else {
            return redirect()->route('properties.add')
                ->withErrors(__('Error in Processing Property Data.'));
        }
    }



    public function duplicate($id)
    {
        $categories       =  Category::where('status', 'published')->get();
        $currencies       =  Currency::all();
        $features         =  OptionGroups::where('active', '1')->get();
        $countries        =  Country::all();
        $contacts         =  CrmContacts::all();
        $cities           =  City::orderBy('name', 'ASC')->get();
        $status           =  Status::where('table_name', 're_properties')->where('active_yn', 1)->orderBy('name', 'ASC')->get();
        $features_subgrp  =  DB::table('re_features')
            ->join('re_features_option_groups', 're_features.re_feature_option_group_id', '=', 're_features_option_groups.id')
            ->select('re_features.*', 're_features_option_groups.name as option_name', 're_features_option_groups.mandatory', 're_features_option_groups.multiselect_integer', 're_features_option_groups.type')
            ->where('re_features.status', 'published')
            ->where('re_features.active', 1)
            ->where('re_features_option_groups.is_main_group', 0)
            ->get();
		
          $address = Address::whereHas('property', function ($query) use ($id) {
                $query->where('id', $id);
            })->first();
		
        $property_data     = Property::findOrFail($id);
        // dd($property_data);
        if (!empty($property_data) && $property_data['category_id']>0 ) {
            $property_data['category_type'] = DB::table('re_categories')->where('id', $property_data['category_id'])->first()->category_type;
        }

        if (@$property_data->offers != "NULL") {
            $offers = json_decode(@$property_data->offers);
        }
        $property_features = DB::table('re_properties')
            ->join('re_property_features', 're_property_features.property_id', '=', 're_properties.id')
            ->select('re_property_features.*')
            ->where('re_property_features.property_id', $id)
            ->get();
        $property_contacts  =  DB::table('re_properties')
            ->leftjoin('crm_contacts', 'crm_contacts.id', '=', 're_properties.crm_contact_id')
            ->select('crm_contacts.*')
            ->where('re_properties.id', $id)
            ->first();
        $property_cobrokes  =  DB::table('re_properties')
            ->leftjoin('crm_contacts', 'crm_contacts.id', '=', 're_properties.crm_cobroke_id')
            ->select('crm_contacts.*')
            ->where('re_properties.id', $id)
            ->first();
        $images         = DB::table('re_properties')
            ->select('re_properties.image_order')
            ->where('re_properties.id', $id)
            ->first();
		
		 if ($address) {
                // Create a duplicate address
                $newAddress = $address->replicate();
                $newAddress->save(); // Save as a new record
            
            }
		
        $valuation_created = Valuation::where('property_id', $id)->first();
        $property_files    = PropertyFiles::where('property_id', $id)->get();
        $property              = new Property;


             $property->address_id  = @$newAddress->id;
            $property->content     = @$property_data->content;
            $property->price               = @$property_data->price;
            $property->price_plus_tax_bool  = @$property_data->price_plus_tax_bool;
            $property->currency_id          = @$property_data->currency_id;
            $property->broker_fee          = @$property_data->broker_fee;
            $property->broker_fee_is_public = @$property_data->broker_fee_is_public;
            $property->broker_fee_type     = @$property_data->broker_fee_type;
            $property->booked_until_bool    = @$property_data->booked_until_bool;
            $property->booked_until         = @$property_data->booked_until;
            $property->price_per_day       = @$property_data->price_per_day;
            $property->deposit              = @$property_data->deposit;
            $property->advance              = @$property_data->advance;
            $property->electricity_bool    = @$property_data->electricity_bool;
            $property->gas_bool             = @$property_data->gas_bool;
            $property->water_bool           = @$property_data->water_bool;
            $property->heating_bool         = @$property_data->heating_bool;
            $property->surroundings_name    = @$property_data->surrounding_name;
            $property->surroundings_distance = @$property_data->surrounding_distance;
            $property->surrounding_unit_measure = @$property_data->surrounding_unit_measure;
            $property->building_year       = @$property_data->building_year;
            $property->number_floor         = @$property_data->number_floor;
            $property->kitchen_area         = @$property_data->kitchen_area;
            $property->no_of_rooms          = @$property_data->no_of_rooms;
            $property->number_bedroom      = @$property_data->number_bedroom;
            $property->number_bathroom     = @$property_data->number_bathroom;
            $property->no_of_wcs           = @$property_data->no_of_wcs;
            $property->no_of_living_rooms   = @$property_data->no_of_living_rooms;
            $property->no_of_kitchens      = @$property_data->no_of_kitchens;
            $property->land_area            = @$property_data->land_area;
            $property->no_of_parking_spaces = @$property_data->no_of_parking_spaces;
            $property->parking_is_paid      = @$property_data->parking_is_paid;
            $property->parking_is_free      = @$property_data->parking_is_free;
            $property->balcony1             = @$property_data->balcony1;
            $property->balcony2            = @$property_data->balcony2;
            $property->balcony3            = @$property_data->balcony3;
            $property->balcony4            = @$property_data->balcony4;
            $property->balcony_size1       = @$property_data->balcony_size1;
            $property->balcony_size2        = @$property_data->balcony_size2;
            $property->balcony_size3        = @$property_data->balcony_size4;
            $property->balcony_size4        = @$property_data->balcony_size4;
            $property->balcony_unit_measure1        = @$property_data->balcony_unit_measure1;
            $property->balcony_unit_measure2       = @$property_data->balcony_unit_measure2;
            $property->balcony_unit_measure3        = @$property_data->balcony_unit_measure3;
            $property->balcony_unit_measure4        = @$property_data->balcony_unit_measure4;
            $property->cobroke_percentage          = @$property_data->cobroke_percentage;
            $property->cobroke_commission_amount   = @$property_data->cobroke_commission_amount;
            $property->additional_info            = @$property_data->additional_info;
            $property->slogan                     = @$property_data->slogan;
            $property->keywords                   = @$property_data->keywords;
            $property->video_iframe               = @$property_data->video_iframe;
            $property->moderation_status           = @$property_data->moderation_status;
            $property->floor_area                  = @$property_data->floor_area;
            $property->crm_contact_id             = @$property_data->crm_contact_id;
            $property->crm_cobroke_id             = @$property_data->crm_cobroke_id;
            $property->description                = @$property_data->description;
            $property->expire_date                = @$property_data->expire_date;
            $property->author_id                  = Auth::id();
            $property->status_id                  = @$property_data->status_id;
            $property->category_id                 = @$property_data->category_id;
            $property->price_unit                  = @$property_data->price_unit;
            $property->is_featured                =  @$property_data->is_featured;
            $property->city_id                     = @$property_data->city_id;
            $property->location                   = @$property_data->location;
            $property->is_luxury                   = @$property_data->is_luxury;
            $property->is_exclusive                = @$property_data->is_exclusive;
            $property->short_term                 = @$property_data->short_term;
            $property->sales_status                = @$property_data->sales_status;
            $property->name                        = @$property_data->name;
            $property->sale_price                 = @$property_data->sale_price;
            $property->sale_commission             = @$property_data->sale_commission;
            $property->sale_comm_percentage        = @$property_data->sale_comm_percentage;
            $property->road_reserve              = @$property_data->road_reserve;
            $property->land_area_net             = @$property_data->land_area_net;
            $property->land_tax_ref              = @$property_data->land_tax_ref;
            $property->land_unit                = @$property_data->land_unit;
            $property->unit_of_measure                = @$property_data->unit_of_measure;
            $property->map                      = @$property_data->map;
            $property->number_powder           = @$property_data->number_powder;
            $property->gmap_address            = @$property_data->gmap_address;
            $property->offers             = @$property_data->offers;
            $property->type             = @$property_data->type;
            $property->status              = @$property_data->status;
            $property->images              = @$property_data->images;
            $property->image_order             = @$property_data->image_order;
        $property->save();
        $insert_id             = $property->id;

        $type                  = Options::where('name',@$property_data->type)->first();

  if($property->id > 0){
    $features              = new PropertyFeatures;
    $features->property_id = $insert_id;
    $features->feature_id  = $type->id;
    $features->save();


    $slug                 = new Slug;
    $slug->key            = Str::slug(@$property_data->name);
    $slug->reference_id   = $insert_id;
    $slug->prefix         = 'properties';
    $slug->reference_type = 'Botble\RealEstate\Models\Property';
    $slug->save();


    $language_meta               = new LanguageMeta;
    $language_meta->reference_id = $insert_id;
    $language_meta->lang_meta_code = 'en_US';
    $language_meta->reference_type = 'Botble\RealEstate\Models\Property';
    $language_meta->lang_meta_origin = md5($this->getRandomString(10) . $insert_id);
    $language_meta->save();
return redirect('properties/' . $property->id . '/modify');
} else {
    return redirect()->route('properties/' . $id . '/modify')
        ->withErrors(__('Error in Processing Property Data.'));
}
        return view('properties.property', compact('categories', 'features', 'features_subgrp', 'countries', 'currencies', 'property_data', 'address', 'property_features', 'contacts', 'property_contacts', 'property_cobrokes', 'images', 'cities', 'valuation_created', 'property_files', 'status', 'offers'));
    }

    public function view($id)
    {
        $categories       =  Category::where('status', 'published')->get();
        $currencies       =  Currency::all();
        $features         =  OptionGroups::where('active', '1')->get();
        $countries        =  Country::all();
        $contacts         =  CrmContacts::all();
        $cities           =  City::orderBy('name', 'ASC')->get();
        $status           =  Status::where('table_name', 're_properties')->where('active_yn', 1)->orderBy('name', 'ASC')->get();
        $features_subgrp  =  DB::table('re_features')
            ->join('re_features_option_groups', 're_features.re_feature_option_group_id', '=', 're_features_option_groups.id')
            ->select('re_features.*', 're_features_option_groups.name as option_name', 're_features_option_groups.mandatory', 're_features_option_groups.multiselect_integer', 're_features_option_groups.type')
            ->where('re_features.status', 'published')
            ->where('re_features.active', 1)
            ->where('re_features_option_groups.is_main_group', 0)
            ->get();
        $address          =  DB::table('addresses')
            ->leftjoin('re_properties', 're_properties.address_id', '=', 'addresses.id')
            ->select('addresses.*')
            ->where('re_properties.id', $id)
            ->first();
        $property_data     = Property::findOrFail($id);
        // dd($property_data);
        if (!empty($property_data) && $property_data['category_id']>0 ) {
            $property_data['category_type'] = DB::table('re_categories')->where('id', $property_data['category_id'])->first()->category_type;
        }

        //echo '<pre>'; print_r($property_data->toArray());
        // echo '<pre>'; print_r($property_data->toJsaon(JSON_PRETTY_PRINT));
        //exit;
        if (@$property_data->offers != "NULL") {
            $offers = json_decode(@$property_data->offers);
        }
        $property_features = DB::table('re_properties')
            ->join('re_property_features', 're_property_features.property_id', '=', 're_properties.id')
            ->select('re_property_features.*')
            ->where('re_property_features.property_id', $id)
            ->get();
        $property_contacts  =  DB::table('re_properties')
            ->leftjoin('crm_contacts', 'crm_contacts.id', '=', 're_properties.crm_contact_id')
            ->select('crm_contacts.*')
            ->where('re_properties.id', $id)
            ->first();
        $property_cobrokes  =  DB::table('re_properties')
            ->leftjoin('crm_contacts', 'crm_contacts.id', '=', 're_properties.crm_cobroke_id')
            ->select('crm_contacts.*')
            ->where('re_properties.id', $id)
            ->first();
        $images         = DB::table('re_properties')
            ->select('re_properties.image_order')
            ->where('re_properties.id', $id)
            ->first();
        $valuation_created = Valuation::where('property_id', $id)->first();
        $property_files    = PropertyFiles::where('property_id', $id)->get();
        return view('properties.property', compact('categories', 'features', 'features_subgrp', 'countries', 'currencies', 'property_data', 'address', 'property_features', 'contacts', 'property_contacts', 'property_cobrokes', 'images', 'cities', 'valuation_created', 'property_files', 'status', 'offers'));
    }

    public function saveCropImages(Request $request)
    {
        set_time_limit(1000);
        ini_set('memory_limit', '-1');
        if($request->input('saveImage') == null){
        $request->validate([
            // 'contact_id'         => 'required',
           // 'expiry_date' => 'required|date|after:' . date('Y-m-d', strtotime('+1 year')),
            'property_name'       => 'required',
            'propcategory_id'     => 'required',
          //  'land_tax_ref'        => 'nullable|regex:/^[a-zA-Z0-9\s]+$/',
        ]);
    }
        $address_id               = $request->input('address_id');
        $property_id              = $request->input('property_id');

        // $city = City::where('id',$request->input('city'))->get();
        if($request->input('city') != ""){
            $city = City::findOrFail($request->input('city'));
            $city_name =  $city->name;
            $country_name = $city->country_name;
        }
       else{
            $city_name = "";
            $country_name = "";
        }

        if (isset($address_id)) {
            $address_data        = array(
                'city_id'        => $request->input('city'),
                'city_name'      => $city_name,
                'house_no'       => $request->input('house_no'),
                'apartment_no'   => $request->input('apartment_no'),
                'cadastral_no'   => $request->input('cadastral_no'),
                'property_no'    => $request->input('property_no'),
                'place_name'      => $request->input('formatted_address'),
                'zip_code'       => $request->input('postal_code'),
                'latitude'        => empty($request->input('lat')) ? 0.0 : $request->input('lat'),
                'longitude'       => empty($request->input('lng')) ? 0.0 : $request->input('lng'),
                'property_no_public' => $request->input('property_no_public'),
                'cadastral_no_public' => $request->input('cadastral_no_public'),
                'apartment_no_public' => $request->input('apartment_no_public'),
                'house_no_public'    => $request->input('house_no_public'),
                'country_id'     => $request->input('country_id'),
                'country_name'     => $country_name,
                'line1'          => $request->input('cityname'),


            );

            $affectedRows       = Address::where('id', $address_id)->update($address_data);
        } else {


            $address                  = new Address;
            $address->city_id         = $request->input('city');
            $address->city_name      = $city_name;
            $address->house_no        = $request->input('house_no');
            $address->apartment_no    = $request->input('apartment_no');
            $address->cadastral_no    = $request->input('cadastral_no');
            $address->property_no     = $request->input('property_no');
            $address->place_name      = $request->input('formatted_address');
            $address->zip_code        = $request->input('postal_code');
            $address->latitude        = empty($request->input('lat')) ? 0.0 : $request->input('lat');
            $address->longitude       = empty($request->input('lng')) ? 0.0 : $request->input('lng');
            $address->property_no_public       = $request->input('property_no_public');
            $address->cadastral_no_public      = $request->input('cadastral_no_public');
            $address->apartment_no_public      = $request->input('apartment_no_public');
            $address->house_no_public          = $request->input('house_no_public');
            $address->country_id               = $request->input('country_id');
            $address->country_name      = $country_name;
            $address->line1                    = $request->input('cityname');

            $address->save();
            $address_id                        = empty($address->id) ? 0 : $address->id;
        }

        if ($request->input('broker_fee_public') == '') {
            $broker_fee_is_public = 0;
        } else {
            $broker_fee_is_public = 1;
        }
        $moderation_status = $request->input('moderation_status')??'pending'; //'approved'; changes for publish button
        // dd($request->hasFile('map'),$request->input('mappath'));

        if ($request->hasFile('map')) {

            $map          =  $request->file('map');
            // dd($map);
            $path2        =  Storage::disk('s3')->put('properties', $map, 'public');
            $mappath      =  Storage::disk('s3')->url($path2);
        } else {
            $mappath      =  $request->input('mappath');
              // dd($mappath);

        }
        $property_data             = array(

            'address_id'           => $address_id,
            'content'              => $request->input('content'),
            'price'                => $request->input('price'),
            'price_plus_tax_bool'  => empty($request->input('price_plus_tax')) ? 0 : $request->input('price_plus_tax'),
            'currency_id'          => $request->input('currency_id'),
            'broker_fee'           => $request->input('broker_fee'),
            'broker_fee_is_public' => $broker_fee_is_public,
            'broker_fee_type'      => $request->input('broker_fee_type'),
            'booked_until_bool'    => empty($request->input('booked_until_bool')) ? 0 : 1,
            'booked_until'         => $request->input('booked_until'),
            'price_per_day'        => $request->input('price_per_day'),
            'deposit'              => $request->input('deposit'),
            'advance'              => $request->input('advance'),
            'electricity_bool'     => empty($request->input('electricity_bool')) ? 0 : 1,
            'gas_bool'             => empty($request->input('gas_bool')) ? 0 : 1,
            'water_bool'           => empty($request->input('water_bool')) ? 0 : 1,
            'heating_bool'         => empty($request->input('heating_bool')) ? 0 : 1,
            'surroundings_name'    => $request->input('surrounding_name'),
            'surroundings_distance' => $request->input('surrounding_distance'),
            'surrounding_unit_measure' => $request->input('surrounding_unit_measure'),
            'building_year'        => $request->input('building_yr'),
            'number_floor'         => $request->input('no_of_floors'),
            'kitchen_area'         => $request->input('kitchen_area'),
            'no_of_rooms'          => $request->input('no_of_rooms'),
            'number_bedroom'       => $request->input('no_of_bedrooms'),
            'number_bathroom'      => $request->input('no_of_bathrooms'),
            'no_of_wcs'            => $request->input('no_of_wcs'),
            'no_of_living_rooms'   => $request->input('no_of_living_rooms'),
            'no_of_kitchens'       => $request->input('no_of_kitchens'),
            'land_area'            => $request->input('land_size'),
            'no_of_parking_spaces' => $request->input('no_of_parking_spaces'),
            'parking_is_paid'      => empty($request->input('parking_paid')) ? 0 : 1,
            'parking_is_free'      => empty($request->input('parking_free')) ? 0 : 1,
            'balcony1'             => $request->input('balcony_1'),
            'balcony2'             => $request->input('balcony_2'),
            'balcony3'             => $request->input('balcony_3'),
            'balcony4'             => $request->input('balcony_4'),
            'balcony_size1'        => $request->input('balcony_size_1'),
            'balcony_size2'        => $request->input('balcony_size_2'),
            'balcony_size3'        => $request->input('balcony_size_3'),
            'balcony_size4'        => $request->input('balcony_size_4'),
            'balcony_unit_measure1'        => $request->input('balcony_unit_measure1'),
            'balcony_unit_measure2'        => $request->input('balcony_unit_measure2'),
            'balcony_unit_measure3'        => $request->input('balcony_unit_measure3'),
            'balcony_unit_measure4'        => $request->input('balcony_unit_measure4'),
            'cobroke_percentage'          => $request->input('cobroke_percentage'),
            'cobroke_commission_amount'   => $request->input('cobroke_commission'),
            'additional_info'             => $request->input('additional_info'),
            'slogan'                      => $request->input('slogan'),
            'keywords'                    => $request->input('keywords'),
            'video_iframe'                => $request->input('video_iframe'),
            'moderation_status'           => $moderation_status,
            'floor_area'                  => $request->input('area'),
            'crm_contact_id'              => $request->input('customer_id'),
            'crm_cobroke_id'              => $request->input('cobroke_id'),
            'description'                 => $request->input('short_descriptipon'),
           // 'expire_date'                 => $request->input('expiry_date'),
            'author_id'                   => Auth::id(),
            'status_id'                   => $request->input('status_id'),
            'category_id'                 => $request->input('propcategory_id'),
            'price_unit'                  => $request->input('price_per_m'),
            'is_featured'                 => 1,
            'city_id'                     => $request->input('city'),
            'location'                    => $request->input('formatted_address'),
            'is_luxury'                   => $request->input('luxury'),
            'is_exclusive'                => $request->input('exclusive'),
            'short_term'                  => $request->input('short_term'),
            'sales_status'                => $request->input('sales_status'),
            'name'                        => $request->input('property_name'),
            'sale_price'                  => empty($request->input('sale_price')) ? 0 : (int)$this->replaceComma($request->input('sale_price')),
            'sale_commission'             => empty($request->input('sale_commission')) ? 0 : (int)$this->replaceComma($request->input('sale_commission')),
            'sale_comm_percentage'        => empty($request->input('sale_commission_percentage')) ? 0 : (int)$this->replaceComma($request->input('sale_commission_percentage')),
            'road_reserve'              => (int)$this->replaceComma($request->input('road_reserve')),
            'land_area_net'             => (int)$this->replaceComma($request->input('land_area_net')),
            'land_tax_ref'              => $request->input('land_tax_ref'),
            'land_unit'                 => $request->input('land_unit'),
            'unit_of_measure'                 => $request->input('unit_of_measure'),
            'map'                       => $mappath,
            'number_powder'             => $request->input('no_of_powder'),
            'gmap_address'              => $request->input('gmap_address'),


        );


        $client_offer = $request->input('client_offer');
        $offer_date   = $request->input('offer_date');
        $offer_amount = $request->input('offer_amount');
        $offer_notes  = $request->input('offer_notes');
        if (isset($client_offer) && count($client_offer) > 0) {
            $count    = count($client_offer);
            for ($i = 0; $i < $count; $i++) {
                $offers['offers'][$i]['client_offer']       = $client_offer[$i];
                $offers['offers'][$i]['offer_date']         = $offer_date[$i];
                $offers['offers'][$i]['offer_amount']       = $offer_amount[$i];
                $offers['offers'][$i]['offer_notes']        = $offer_notes[$i];
            }
        }
        $property_data['offers'] = @json_encode($offers);
        // DB::enableQueryLog();

        // dd(DB::getQueryLog());

        $delete_features =  DB::table('re_property_features')->where('property_id', $property_id)->delete();
        $type                  = Options::findOrFail($request->input('transaction_id'));
        if ($type != '') {
            if ($type->name == 'Sales') {
                $property_data['type']   = 'sale';
                $property_data['status'] = 'selling';
            } elseif ($type->name == 'Rent') {
                $property_data['type']   = 'rent';
                $property_data['status'] = 'renting';
            } else {
                $property_data['type']   = 'other';
                $property_data['status'] = 'other';
            }
        }
        if ($request->input('transaction_id') != '') {
            $features = new PropertyFeatures;
            $features->property_id = $property_id;
            $features->feature_id = $request->input('transaction_id');
            $features->save();
        }
        if ($request->input('extra_costs_id') != '') {

            $extra_costs = new PropertyFeatures;
            $extra_costs->property_id = $property_id;
            $extra_costs->feature_id = $request->input('extra_costs_id');
            $extra_costs->save();
        }
        if ($request->input('unit_of_measure') != '') {

            $unit_of_measure = new PropertyFeatures;
            $unit_of_measure->property_id = $property_id;
            $unit_of_measure->feature_id = $request->input('unit_of_measure');
            $unit_of_measure->save();
        }
        if ($request->input('surrounding_unit_measure') != '') {

            $surrounding_unit_measure = new PropertyFeatures;
            $surrounding_unit_measure->property_id = $property_id;
            $surrounding_unit_measure->feature_id = $request->input('surrounding_unit_measure');
            $surrounding_unit_measure->save();
        }
        if ($request->input('body_of_water_id') != '') {
            $body_of_water = new PropertyFeatures;
            $body_of_water->property_id = $property_id;
            $body_of_water->feature_id = $request->input('body_of_water_id');
            $body_of_water->save();
        }
        if ($request->input('surrounding_location_id') != '') {
            $surrounding_location = new PropertyFeatures;
            $surrounding_location->property_id = $property_id;
            $surrounding_location->feature_id = $request->input('surrounding_location_id');
            $surrounding_location->save();
        }
        if ($request->input('surrounding_nearby_building_id') != '') {
            $nearbuy_buildings = new PropertyFeatures;
            $nearbuy_buildings->property_id = $property_id;
            $nearbuy_buildings->feature_id = $request->input('surrounding_nearby_building_id');
            $nearbuy_buildings->save();
        }
        if ($request->input('condition_id') != '') {
            $condition = new PropertyFeatures;
            $condition->property_id = $property_id;
            $condition->feature_id = $request->input('condition_id');
            $condition->save();
        }

        if ($request->input('ownership_id') != '') {
            $ownership = new PropertyFeatures;
            $ownership->property_id = $property_id;
            $ownership->feature_id = $request->input('ownership_id');
            $ownership->save();
        }
        if ($request->input('building_structure_id') != '') {
            $building_structure = new PropertyFeatures;
            $building_structure->property_id = $property_id;
            $building_structure->feature_id = $request->input('building_structure_id');
            $building_structure->save();
        }

        if ($request->input('stove_id') != '') {
            $stove = new PropertyFeatures;
            $stove->property_id = $property_id;
            $stove->feature_id = $request->input('stove_id');
            $stove->save();
        }

        $features                          = $request->input('features');
        if (isset($features) && count($features) > 0) {
            $count = count($features);
            for ($i = 0; $i < $count; $i++) {
                $feature                          = new PropertyFeatures;
                $feature->property_id             = $property_id;
                $feature->feature_id              = $features[$i];
                $feature->save();
            }
        }

        $parking                              = $request->input('parking_id');
        if (isset($parking) && count($parking) > 0) {
            $count_parking = count($parking);
            for ($j = 0; $j < $count_parking; $j++) {
                $Parking                          = new PropertyFeatures;
                $Parking->property_id             = $property_id;
                $Parking->feature_id              = $parking[$j];
                $Parking->save();
            }
        }
        $affectedRows                      = Property::where('id', $property_id)->update($property_data);
        if ($affectedRows) {
            $slug_data          = array('key_slug' => Str::slug($request->input('property_name') . $property_id),'key' => $property_id);            $update_slug        = Slug::where('reference_id', $property_id)
                ->where('prefix', 'properties')
                ->where('reference_type', 'Botble\RealEstate\Models\Property')->update($slug_data);
        }

        if ($request->hasFile('property_file')) {
            $image          =  $request->file('property_file');
            $path           =  Storage::disk('s3')->put('properties/contract-documents', $image, 'public');
            $path           =  Storage::disk('s3')->url($path);


            if ($path != '') {

                $files              = new PropertyFiles;
                $files->property_id = $property_id;
                $files->file_name   = $path;
                $files->file_type   = '';
                $files->doc_name    = 'User Uploaded Document';
                $files->save();
                // return Redirect::to($path);
            }
        }

            $croppedImages = $request->input('image_data_url');
            if($request->input('image_data_url')){

            $property_properties         = DB::table('re_properties')
                ->select('re_properties.images_s3', 're_properties.images', 're_properties.image_order')
                ->where('re_properties.id', $property_id)
                ->get();
            // $image          =  $request->file('images');
            $imageDataURL = $request->input('image_data_url');
            $images = explode("img_url", $imageDataURL);

            $s3_links_images2 = [];
            $path = [];
            $file_name =[];
            $count = 1;  // Assuming you want to start with 1
            $i = 0;

            foreach ($images as $base64Image) {
                if (!empty($base64Image)) {
                    // Convert base64 to image data
                    $imageData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $base64Image));
                    // dd($imageData);
                                        $imgFile = Image::make($imageData);
                                        $filename = 'properties/' . uniqid() . '.jpg';
                                        $isUploaded = Storage::disk('s3')->put($filename, $imgFile->stream()->__toString(), 'public');

                                        if ($isUploaded) {
                                            $s3Url = Storage::disk('s3')->url($filename);
                                            // dd($s3Url);  // This should give you the full S3 URL.
                                        } else {
                                            dd("Failed to upload the image.");
                                        }
                    $path_split = explode("/", $s3Url);
                    if (isset($path_split[4])) {
                        $path_split_new = explode(".", $path_split[4]);
                        $resizedName = $path_split_new[0] . '-640x480.' . $path_split_new[1];

                        // Resize and add watermark
                        $watermark = Image::make('https://ramsay-assets.s3.us-west-2.amazonaws.com/rs-watermark-logo.png')->resize(120, 120);
                        $imgFile->insert($watermark, 'center');
                        $resizedPath = Storage::disk('s3')->put('properties/' . $resizedName, $imgFile->stream()->__toString(), 'public');

                        // $s3_resized_url = Storage::disk('s3')->url($resizedPath);
                        if ($resizedPath) {
                            $s3_resized_url = Storage::disk('s3')->url('properties/' . $resizedName);
                            // dd($s3_resized_url);  // This should give you the full S3 URL.
                        } else {
                            dd("Failed to upload the image.");
                        }
                        $imagesInfo = [
                            'image' => $s3_resized_url,
                            'order' => $count++
                        ];

                        $s3_links_images2[] = $imagesInfo;
                        $path[$i] =  'https://ramsay-assets.s3.us-west-2.amazonaws.com/properties/'.$resizedName;
                        // $resized_path  =  Storage::disk('s3')->url($resized_path);
                        $imp       = explode("/", $path[$i]);
                        $file_name[$i] = ($imp[3] . '/' . $imp[4]);
                        // $images['image'] = $resized_path;
                        // $images['order'] = $count++;
                        // array_push($s3_links_images2, $images);
                    }
                }
                $i++;
            }
        //    dd($s3_links_images2);

            // echo '<pre>'; print_r($path);print_r($file_name);exit;
            $image_path = array();

            if (isset($property_properties) && count($property_properties) > 0) {
                foreach ($property_properties as $property) {
                    if ($property->images_s3 != '') {
                        $image_path  = json_decode($property->images_s3);
                    }
                }
            }

            $output = array_merge($path, $image_path);
            $data                        = array('images_s3' => json_encode($output));
            $affectedRows                = Property::where('id', $property_id)->update($data);


            $images = array();
            if (isset($property_properties) && count($property_properties) > 0) {
                foreach ($property_properties as $property) {
                    if ($property->images != '') {
                        $images  = json_decode($property->images);
                    }
                }
            }

            $orderd_images               = array();
            if (isset($property_properties) && count($property_properties) > 0) {
                foreach ($property_properties as $property) {
                    if ($property->image_order != '') {
                        $orderd_images  = json_decode($property->image_order);
                    }
                }
            }

            $final_orderd_images  = array_merge($orderd_images, $s3_links_images2);
            $final_output                =  array_merge($images, $file_name);
            $data_image                  = array('images' => json_encode($final_output), 'image_order' => json_encode($final_orderd_images));
            $affectedRows                = Property::where('id', $property_id)->update($data_image);
        }
        return redirect('properties/' . $property_id . '/modify')->withSuccess(__('Succesfully Updated'));
    }

    public function store(Request $request)
    {
        set_time_limit(1000);
        ini_set('memory_limit', '-1');

        $request->validate([
            // 'contact_id'         => 'required',
            // 'expiry_date'         => 'required|date|after:today',
            //'expiry_date' => 'required|date|after:' . date('Y-m-d', strtotime('+1 year')),
            'property_name'       => 'required',
            'propcategory_id'     => 'required',
          //  'land_tax_ref'        => 'nullable|regex:/^[a-zA-Z0-9\s]+$/',
        ]);

        $address_id               = $request->input('address_id');
        $property_id              = $request->input('property_id');

        // $city = City::where('id',$request->input('city'))->get();
        if($request->input('city') != ""){
            $city = City::findOrFail($request->input('city'));
            $city_name =  $city->name;
            $country_name = $city->country_name;
        }
       else{
            $city_name = "";
            $country_name = "";
        }

        if (isset($address_id)) {
            $address_data        = array(
                'city_id'        => $request->input('city'),
                'city_name'      => $city_name,
                'house_no'       => $request->input('house_no'),
                'apartment_no'   => $request->input('apartment_no'),
                'cadastral_no'   => $request->input('cadastral_no'),
                'property_no'    => $request->input('property_no'),
                'place_name'      => $request->input('formatted_address'),
                'zip_code'       => $request->input('postal_code'),
                'latitude'        => empty($request->input('lat')) ? 0.0 : $request->input('lat'),
                'longitude'       => empty($request->input('lng')) ? 0.0 : $request->input('lng'),
                'property_no_public' => $request->input('property_no_public'),
                'cadastral_no_public' => $request->input('cadastral_no_public'),
                'apartment_no_public' => $request->input('apartment_no_public'),
                'house_no_public'    => $request->input('house_no_public'),
                'country_id'     => $request->input('country_id'),
                'country_name'     => $country_name,
                'line1'          => $request->input('cityname'),


            );

            $affectedRows       = Address::where('id', $address_id)->update($address_data);
        } else {


            $address                  = new Address;
            $address->city_id         = $request->input('city');
            $address->city_name      = $city_name;
            $address->house_no        = $request->input('house_no');
            $address->apartment_no    = $request->input('apartment_no');
            $address->cadastral_no    = $request->input('cadastral_no');
            $address->property_no     = $request->input('property_no');
            $address->place_name      = $request->input('formatted_address');
            $address->zip_code        = $request->input('postal_code');
            $address->latitude        = empty($request->input('lat')) ? 0.0 : $request->input('lat');
            $address->longitude       = empty($request->input('lng')) ? 0.0 : $request->input('lng');
            $address->property_no_public       = $request->input('property_no_public');
            $address->cadastral_no_public      = $request->input('cadastral_no_public');
            $address->apartment_no_public      = $request->input('apartment_no_public');
            $address->house_no_public          = $request->input('house_no_public');
            $address->country_id               = $request->input('country_id');
            $address->country_name      = $country_name;
            $address->line1                    = $request->input('cityname');

            $address->save();
            $address_id                        = empty($address->id) ? 0 : $address->id;
        }

        if ($request->input('broker_fee_public') == '') {
            $broker_fee_is_public = 0;
        } else {
            $broker_fee_is_public = 1;
        }
        $moderation_status = $request->input('moderation_status')??'pending'; //'approved'; changes for publish button
        // dd($request->hasFile('map'),$request->input('mappath'));

        if ($request->hasFile('map')) {

            $map          =  $request->file('map');
            // dd($map);
            $path2        =  Storage::disk('s3')->put('properties', $map, 'public');
            $mappath      =  Storage::disk('s3')->url($path2);
        } else {
            $mappath      =  $request->input('mappath');
              // dd($mappath);

        }
        $property_data             = array(

            'address_id'           => $address_id,
            'content'              => $request->input('content'),
            'price'                => $request->input('price'),
            'price_plus_tax_bool'  => empty($request->input('price_plus_tax')) ? 0 : $request->input('price_plus_tax'),
            'currency_id'          => $request->input('currency_id'),
            'broker_fee'           => $request->input('broker_fee'),
            'broker_fee_is_public' => $broker_fee_is_public,
            'broker_fee_type'      => $request->input('broker_fee_type'),
            'booked_until_bool'    => empty($request->input('booked_until_bool')) ? 0 : 1,
            'booked_until'         => $request->input('booked_until'),
            'price_per_day'        => $request->input('price_per_day'),
            'deposit'              => $request->input('deposit'),
            'advance'              => $request->input('advance'),
            'electricity_bool'     => empty($request->input('electricity_bool')) ? 0 : 1,
            'gas_bool'             => empty($request->input('gas_bool')) ? 0 : 1,
            'water_bool'           => empty($request->input('water_bool')) ? 0 : 1,
            'heating_bool'         => empty($request->input('heating_bool')) ? 0 : 1,
            'surroundings_name'    => $request->input('surrounding_name'),
            'surroundings_distance' => $request->input('surrounding_distance'),
            'surrounding_unit_measure' => $request->input('surrounding_unit_measure'),
            'building_year'        => $request->input('building_yr'),
            'number_floor'         => $request->input('no_of_floors'),
            'kitchen_area'         => $request->input('kitchen_area'),
            'no_of_rooms'          => $request->input('no_of_rooms'),
            'number_bedroom'       => $request->input('no_of_bedrooms'),
            'number_bathroom'      => $request->input('no_of_bathrooms'),
            'no_of_wcs'            => $request->input('no_of_wcs'),
            'no_of_living_rooms'   => $request->input('no_of_living_rooms'),
            'no_of_kitchens'       => $request->input('no_of_kitchens'),
            'land_area'            => $request->input('land_size'),
            'no_of_parking_spaces' => $request->input('no_of_parking_spaces'),
            'parking_is_paid'      => empty($request->input('parking_paid')) ? 0 : 1,
            'parking_is_free'      => empty($request->input('parking_free')) ? 0 : 1,
            'balcony1'             => $request->input('balcony_1'),
            'balcony2'             => $request->input('balcony_2'),
            'balcony3'             => $request->input('balcony_3'),
            'balcony4'             => $request->input('balcony_4'),
            'balcony_size1'        => $request->input('balcony_size_1'),
            'balcony_size2'        => $request->input('balcony_size_2'),
            'balcony_size3'        => $request->input('balcony_size_3'),
            'balcony_size4'        => $request->input('balcony_size_4'),
            'balcony_unit_measure1'        => $request->input('balcony_unit_measure1'),
            'balcony_unit_measure2'        => $request->input('balcony_unit_measure2'),
            'balcony_unit_measure3'        => $request->input('balcony_unit_measure3'),
            'balcony_unit_measure4'        => $request->input('balcony_unit_measure4'),
            'cobroke_percentage'          => $request->input('cobroke_percentage'),
            'cobroke_commission_amount'   => $request->input('cobroke_commission'),
            'additional_info'             => $request->input('additional_info'),
            'slogan'                      => $request->input('slogan'),
            'keywords'                    => $request->input('keywords'),
            'video_iframe'                => $request->input('video_iframe'),
            'moderation_status'           => $moderation_status,
            'floor_area'                  => $request->input('area'),
            'crm_contact_id'              => $request->input('customer_id'),
            'crm_cobroke_id'              => $request->input('cobroke_id'),
            'description'                 => $request->input('short_descriptipon'),
          //  'expire_date'                 => $request->input('expiry_date'),
            'author_id'                   => Auth::id(),
            'status_id'                   => $request->input('status_id'),
            'category_id'                 => $request->input('propcategory_id'),
            'price_unit'                  => $request->input('price_per_m'),
            'is_featured'                 => 1,
            'city_id'                     => $request->input('city'),
            'location'                    => $request->input('formatted_address'),
            'is_luxury'                   => $request->input('luxury'),
            'is_exclusive'                => $request->input('exclusive'),
            'short_term'                  => $request->input('short_term'),
            'sales_status'                => $request->input('sales_status'),
            'name'                        => $request->input('property_name'),
            'sale_price'                  => empty($request->input('sale_price')) ? 0 : (int)$this->replaceComma($request->input('sale_price')),
            'sale_commission'             => empty($request->input('sale_commission')) ? 0 : (int)$this->replaceComma($request->input('sale_commission')),
            'sale_comm_percentage'        => empty($request->input('sale_commission_percentage')) ? 0 : (int)$this->replaceComma($request->input('sale_commission_percentage')),
            'road_reserve'              => (int)$this->replaceComma($request->input('road_reserve')),
            'land_area_net'             => (int)$this->replaceComma($request->input('land_area_net')),
            'land_tax_ref'              => $request->input('land_tax_ref'),
            'land_unit'                 => $request->input('land_unit'),
            'unit_of_measure'                 => $request->input('unit_of_measure'),
            'map'                       => $mappath,
            'number_powder'             => $request->input('no_of_powder'),
            'gmap_address'              => $request->input('gmap_address'),


        );


        $client_offer = $request->input('client_offer');
        $offer_date   = $request->input('offer_date');
        $offer_amount = $request->input('offer_amount');
        $offer_notes  = $request->input('offer_notes');
        if (isset($client_offer) && count($client_offer) > 0) {
            $count    = count($client_offer);
            for ($i = 0; $i < $count; $i++) {
                $offers['offers'][$i]['client_offer']       = $client_offer[$i];
                $offers['offers'][$i]['offer_date']         = $offer_date[$i];
                $offers['offers'][$i]['offer_amount']       = $offer_amount[$i];
                $offers['offers'][$i]['offer_notes']        = $offer_notes[$i];
            }
        }
        $property_data['offers'] = @json_encode($offers);
        // DB::enableQueryLog();

        // dd(DB::getQueryLog());

        $delete_features =  DB::table('re_property_features')->where('property_id', $property_id)->delete();
        $type                  = Options::findOrFail($request->input('transaction_id'));
        if ($type != '') {
            if ($type->name == 'Sales') {
                $property_data['type']   = 'sale';
                $property_data['status'] = 'selling';
            } elseif ($type->name == 'Rent') {
                $property_data['type']   = 'rent';
                $property_data['status'] = 'renting';
            } else {
                $property_data['type']   = 'other';
                $property_data['status'] = 'other';
            }
        }
        if ($request->input('transaction_id') != '') {
            $features = new PropertyFeatures;
            $features->property_id = $property_id;
            $features->feature_id = $request->input('transaction_id');
            $features->save();
        }
        if ($request->input('extra_costs_id') != '') {

            $extra_costs = new PropertyFeatures;
            $extra_costs->property_id = $property_id;
            $extra_costs->feature_id = $request->input('extra_costs_id');
            $extra_costs->save();
        }
        if ($request->input('unit_of_measure') != '') {

            $unit_of_measure = new PropertyFeatures;
            $unit_of_measure->property_id = $property_id;
            $unit_of_measure->feature_id = $request->input('unit_of_measure');
            $unit_of_measure->save();
        }
        if ($request->input('surrounding_unit_measure') != '') {

            $surrounding_unit_measure = new PropertyFeatures;
            $surrounding_unit_measure->property_id = $property_id;
            $surrounding_unit_measure->feature_id = $request->input('surrounding_unit_measure');
            $surrounding_unit_measure->save();
        }
        if ($request->input('body_of_water_id') != '') {
            $body_of_water = new PropertyFeatures;
            $body_of_water->property_id = $property_id;
            $body_of_water->feature_id = $request->input('body_of_water_id');
            $body_of_water->save();
        }
        if ($request->input('surrounding_location_id') != '') {
            $surrounding_location = new PropertyFeatures;
            $surrounding_location->property_id = $property_id;
            $surrounding_location->feature_id = $request->input('surrounding_location_id');
            $surrounding_location->save();
        }
        if ($request->input('surrounding_nearby_building_id') != '') {
            $nearbuy_buildings = new PropertyFeatures;
            $nearbuy_buildings->property_id = $property_id;
            $nearbuy_buildings->feature_id = $request->input('surrounding_nearby_building_id');
            $nearbuy_buildings->save();
        }
        if ($request->input('condition_id') != '') {
            $condition = new PropertyFeatures;
            $condition->property_id = $property_id;
            $condition->feature_id = $request->input('condition_id');
            $condition->save();
        }

        if ($request->input('ownership_id') != '') {
            $ownership = new PropertyFeatures;
            $ownership->property_id = $property_id;
            $ownership->feature_id = $request->input('ownership_id');
            $ownership->save();
        }
        if ($request->input('building_structure_id') != '') {
            $building_structure = new PropertyFeatures;
            $building_structure->property_id = $property_id;
            $building_structure->feature_id = $request->input('building_structure_id');
            $building_structure->save();
        }

        if ($request->input('stove_id') != '') {
            $stove = new PropertyFeatures;
            $stove->property_id = $property_id;
            $stove->feature_id = $request->input('stove_id');
            $stove->save();
        }

        $features                          = $request->input('features');
        if (isset($features) && count($features) > 0) {
            $count = count($features);
            for ($i = 0; $i < $count; $i++) {
                $feature                          = new PropertyFeatures;
                $feature->property_id             = $property_id;
                $feature->feature_id              = $features[$i];
                $feature->save();
            }
        }

        $parking                              = $request->input('parking_id');
        if (isset($parking) && count($parking) > 0) {
            $count_parking = count($parking);
            for ($j = 0; $j < $count_parking; $j++) {
                $Parking                          = new PropertyFeatures;
                $Parking->property_id             = $property_id;
                $Parking->feature_id              = $parking[$j];
                $Parking->save();
            }
        }
        $affectedRows                      = Property::where('id', $property_id)->update($property_data);
        if ($affectedRows) {
            $slug_data          = array('key_slug' => Str::slug($request->input('property_name') . $property_id),'key' => $property_id);
            $update_slug        = Slug::where('reference_id', $property_id)
                ->where('prefix', 'properties')
                ->where('reference_type', 'Botble\RealEstate\Models\Property')->update($slug_data);
        }

        if ($request->hasFile('property_file')) {
            $image          =  $request->file('property_file');
            $path           =  Storage::disk('s3')->put('properties/contract-documents', $image, 'public');
            $path           =  Storage::disk('s3')->url($path);


            if ($path != '') {

                $files              = new PropertyFiles;
                $files->property_id = $property_id;
                $files->file_name   = $path;
                $files->file_type   = '';
                $files->doc_name    = 'User Uploaded Document';
                $files->save();
                // return Redirect::to($path);
            }
        }

        if ($request->hasFile('images')) {
            $property_properties         = DB::table('re_properties')
                ->select('re_properties.images_s3', 're_properties.images', 're_properties.image_order')
                ->where('re_properties.id', $property_id)
                ->get();
            $image          =  $request->file('images');
            $path = array();
            $file_name = array();
            $count   = 1;
            $s3_links_images2 = [];
            for ($i = 0; $i < count($image); $i++) {
                $imgFile   = Image::make($image[$i]);
                // $imgFile->text('Ramsay Real Estate', 120, 100, function($font) {
                //     $font->size(80);
                //     $font->color('#00000');
                //     $font->align('center');
                //     $font->valign('bottom');
                //     $font->angle(90);
                // });
                // dd($image[$i]);
                $imgFile->insert('https://admin.ramsayrealestate.com/assets/img/vanguard-logo-no-text.jpg', 'bottom-right', 10, 10);

                $path1              =  Storage::disk('s3')->put('properties', $image[$i], 'public');

                $path[$i]           =  Storage::disk('s3')->url($path1);
                // dd($path[$i]);

                $path_split     = explode("/", $path[$i]);
                $path_split_new = explode(".", $path_split[4]);

                $path[$i]    = ($path_split_new[0] . '-640x480.' . $path_split_new[1]);

                $img_resized   = Image::make($image[$i]);
                // $img_resized->text('Ramsay Real Estate', 120, 100, function($font) {
                //     $font->size(80);
                //     $font->color('#00000');
                //     $font->align('center');
                //     $font->valign('bottom');
                //     $font->angle(90);
                // });
                $watermark = Image::make('https://ramsay-assets.s3.us-west-2.amazonaws.com/rs-watermark-logo.png')->resize(120, 120);

                $img_resized->insert($watermark, 'center');

               $resized_path = Storage::disk('s3')->put('properties/' .$path[$i], $img_resized->stream(),'public');

                // ->Storage::putFile('photos', new File('/property'));
                // ->save(public_path('/property').'/'.$file_name1);
                // $resized_path  =  Storage::disk('s3')->put('properties/' . $file_name1, $img_resized->stream(), 'public');

                // $resized_path  =  Storage::disk('s3')->put('properties/' . $file_name1, $img_resized->stream(), 'public');
                $path[$i] =  'https://ramsay-assets.s3.us-west-2.amazonaws.com/properties/'.$path[$i];
                $resized_path  =  Storage::disk('s3')->url($resized_path);
                $imp       = explode("/", $path[$i]);
                $file_name[$i] = ($imp[3] . '/' . $imp[4]);
                $images['image'] = $path[$i];
                $images['order'] = $count++;
                array_push($s3_links_images2, $images);
            }
            // echo '<pre>'; print_r($path);print_r($path);exit;
                    //    dd($s3_links_images2);

            $image_path = array();

            if (isset($property_properties) && count($property_properties) > 0) {
                foreach ($property_properties as $property) {
                    if ($property->images_s3 != '') {
                        $image_path  = json_decode($property->images_s3);
                    }
                }
            }

            $output = array_merge($path, $image_path);
            $data                        = array('images_s3' => json_encode($output));
            $affectedRows                = Property::where('id', $property_id)->update($data);


            $images = array();
            if (isset($property_properties) && count($property_properties) > 0) {
                foreach ($property_properties as $property) {
                    if ($property->images != '') {
                        $images  = json_decode($property->images);
                    }
                }
            }

            $orderd_images               = array();
            if (isset($property_properties) && count($property_properties) > 0) {
                foreach ($property_properties as $property) {
                    if ($property->image_order != '') {
                        $orderd_images  = json_decode($property->image_order);
                    }
                }
            }

            $final_orderd_images  = array_merge($orderd_images, $s3_links_images2);
            $final_output                =  array_merge($images, $file_name);
            $data_image                  = array('images' => json_encode($final_output), 'image_order' => json_encode($final_orderd_images));
            $affectedRows                = Property::where('id', $property_id)->update($data_image);
        }
        return redirect('properties/' . $property_id . '/modify')->withSuccess(__('Succesfully Updated'));
    }
    public function contacts(Request $request)
    {

        $contact_id = $request->input('contact_id');
        $contacts   =  CrmContacts::where('id',$contact_id)->with('address','company')->get();
        // $properties    = Property::whereIn('id', $property_id)->with('currency', 'city', 'category', 'address')->get();
        $json = array(
            'data' => $contacts
        );
        $json['success'] = true;
        echo json_encode($json);
    }
    public function saveContact(Request $request)
    {

        if (1) {
            $users = DB::table('crm_contacts')
                ->where(['first_name' => $request->input('fname'), 'last_name' => $request->input('lname')])
                ->count();

            if ($users === 0) {

                if ($request->input('cemail') != '') {

                    $validator = Validator::make($request->all(), [
                        'cemail' => 'unique:crm_contacts,email'
                    ]);
                    if ($validator->passes()) {

                    //     $address = new Address();
                    //     $address->line1 = $request->input('applicant_address');
                    //     $address->line2 = $request->input('applicant_city');
                    //     $address->country_id = $request->input('applicant_country');
                    //     $address->city_id = $request->input('applicant_parish');

                    //    $address->save();
                        $contact = new CrmContacts;

                        $contact->type = $request->input('type');
                        $contact->first_name = $request->input('fname');
                        $contact->last_name = $request->input('lname');
                        $contact->email = $request->input('cemail');
                        $contact->phone = $request->input('cmobile');
                        $contact->job_title = $request->input('job_title');
                        $contact->category_id = $request->input('category_id');
                        $contact->description = $request->input('desc');
                        $contact->skype = $request->input('cskype');
                        $contact->refered_by = $request->input('reffered_by');
                        // $contact->address_id = $address->id;
                        $contact->status = 'active';
                        $contact->save();

                        // dd(1);

                        $contact_save_id = $contact->id;
                        if ($contact_save_id > 0) {
                            $json['success'] = true;
                            $json['id'] = $contact_save_id;
                            $json['name'] = $contact->first_name;
                        } else {
                            $json['success'] = false;
                        }
                    } else {
                        return response()->json(['error' => 'The email has already been taken', 'success' => false]);
                    }
                } else {

                //     $address = new Address();
                //     $address->line1 = $request->input('applicant_address');
                //     $address->line2 = $request->input('applicant_city');
                //     $address->country_id = $request->input('applicant_country');
                //     $address->city_id = $request->input('applicant_parish');

                //    $address->save();
                    $contact = new CrmContacts;
                    $contact->type = $request->input('type');
                    $contact->first_name = $request->input('fname');
                    $contact->last_name = $request->input('lname');
                    $contact->email = $request->input('cemail');
                    $contact->phone = $request->input('cmobile');
                    $contact->job_title = $request->input('job_title');
                    $contact->category_id = $request->input('category_id');
                    $contact->description = $request->input('desc');
                    $contact->skype = $request->input('cskype');
                    $contact->refered_by = $request->input('reffered_by');
                    // $contact->address = $request->input('applicant_address');
                    // $contact->city = $request->input('applicant_city');
                    // $contact->country = $request->input('applicant_country');
                    // $contact->parish = $request->input('applicant_parish');
                    // $contact->address_id = $address->id;
                    $contact->status = 'active';
                    $contact->save();



                    $contact_save_id = $contact->id;
                    if ($contact_save_id > 0) {
                        $json['success'] = true;
                        $json['id'] = $contact_save_id;
                        $json['name'] = $contact->first_name;
                    } else {
                        $json['success'] = false;
                    }
                }
            } else {
                return response()->json(['error' => 'The Name has already been taken', 'success' => false]);
            }
        }

        echo json_encode($json);
    }
    public function saveImage1(Request $request)
    {

        $property_id     = $request->input('property_id');

        $property_properties         = DB::table('re_properties')
            ->select('re_properties.images_s3', 're_properties.images')
            ->where('re_properties.id', $property_id)
            ->get();
        if ($request->hasFile('file')) {
            $image          =  $request->file('file');
            $path           =  Storage::disk('s3')->put('properties', $image, 'public');
            $path           =  Storage::disk('s3')->url($path);

            $path_split     = explode("/", $path);
            $path_split_new = explode(".", $path_split[4]);

            $file_name    = ($path_split_new[0] . '-410x270.' . $path_split_new[1]);
            $img_resized  = Image::make($image)->resize(410, 270);

            $resized_path =  Storage::disk('s3')->put('properties/' . $file_name, $img_resized->stream(), 'public');
            $resized_path =  Storage::disk('s3')->url($resized_path);
        }

        $image_path = array();

        if (isset($property_properties) && count($property_properties) > 0) {
            foreach ($property_properties as $property) {
                if ($property->images_s3 != '') {
                    $image_path  = json_decode($property->images_s3);
                }
            }
        }
        array_push($image_path, $path);

        $data                        = array('images_s3' => json_encode($image_path));
        $affectedRows                = Property::where('id', $property_id)->update($data);

        $imp       = explode("/", $path);
        $file_name = ($imp[3] . '/' . $imp[4]);

        $images = array();
        if (isset($property_properties) && count($property_properties) > 0) {
            foreach ($property_properties as $property) {
                if ($property->images != '') {
                    $images  = json_decode($property->images);
                }
            }
        }
        array_push($images, $file_name);

        $data_image                  = array('images' => json_encode($images));
        $affectedRows                = Property::where('id', $property_id)->update($data_image);
    }
    public function saveImage(Request $request)
    {
        //  dd($request->file('files'));
        $property_id     = $request->input('property_id');
        if ($request->hasFile('files')) {
            $s3_links = [];
            $s3_links_images = [];
            $s3_links_images2 = [];
            $images = [];
            $files = $request->file('files');
            $n = 0;
            $s = 0;
            $prepareNames   =   array();
            $count  =   1;
            foreach ($files as $image) {
                $path1    =  Storage::disk('s3')->put('properties', $image, 'public');
                $path     =   Storage::url($path1);
                $path_split     = explode("/", $path);
                $path_split_new = explode(".", $path_split[4]);
                $file_name1    = ($path_split_new[0] . '-410x270.' . $path_split_new[1]);
                $img_resized  = Image::make($image)->resize(410, 270);
                $resized_path =  Storage::disk('s3')->put('properties/' . $file_name1, $img_resized->stream(), 'public');
                $resized_path =  Storage::url('properties/' . $file_name1);
                $imp          = explode("/", $path);
                $file_name    = ($imp[3] . '/' . $imp[4]);
                array_push($s3_links, $path);
                array_push($s3_links_images, $file_name);
                $images['image'] = $path;
                $images['order'] = $count++;
                array_push($s3_links_images2, $images);
            }
            DB::enableQueryLog();

            $data                        = array('images_s3' => json_encode($s3_links), 'images' => json_encode($s3_links_images), 'image_order' => json_encode($s3_links_images2));
            $affectedRows                = Property::where('id', $property_id)->update($data);
            // dd(DB::getQueryLog());
            // exit;

            if ($affectedRows) {
                $Sflag = 1;
            } else {
                $Sflag = 2;
            }
            if ($Sflag == 1) {
                echo '{Images uploaded successfully!}';
            } else if ($Sflag == 2) {
                echo '{File not move to the destination.}';
            } else if ($Sflag == 3) {
                echo '{File extention not good. Try with .PNG, .JPEG, .GIF, .JPG}';
            }
        }
    }
    public function getImage($id)
    {
        $images         = DB::table('re_properties')
            ->select('re_properties.images_s3')
            ->where('re_properties.id', $id)
            ->get();
        $img = array();
        if (isset($images) && count($images) > 0) {
            foreach ($images as $image) {
                if ($image->images_s3 != '') {
                    $img  = json_decode($image->images_s3);
                }
            }
        }
        return $img;
    }
    public function deleteImage(Request $request)
    {
        $property_id        = $request->input('id');
        $image_to_delete    = $request->input('img');
        //print_r($image_to_delete);
        $images             = DB::table('re_properties')
            ->select('re_properties.images_s3', 're_properties.images', 're_properties.image_order')
            ->where('re_properties.id', $property_id)
            ->first();

        $img = [];
        $s3_links_images2 = [];
        foreach (json_decode($images->images_s3) as $image) {
            if ($image == $image_to_delete) {
                unset($image);
            } else {
                $img[] = $image;
            }
        }

        $data_image                  = array('images_s3' => json_encode($img));
        $affectedRows                = Property::where('id', $property_id)->update($data_image);
        if ($affectedRows) {
            $imp       = explode("/", $image_to_delete);
            $file_name = ($imp[3] . '/' . $imp[4]);

            $propert_images = array();
            foreach (json_decode($images->images) as $property_image) {
                if ($property_image == $file_name) {
                    unset($property_image);
                } else {
                    $propert_images[] = $property_image;
                }
            }
            $count = 1;
            foreach (json_decode($images->image_order) as $image_order) {

                if ($image_order->image == $image_to_delete) {

                    unset($image_order->image);
                    unset($image_order->order);
                } else {
                    $images2['image'] = $image_order->image;
                    $images2['order'] = $count++;
                    array_push($s3_links_images2, $images2);
                }
            }

            $data                  = array('images' => json_encode($propert_images), 'image_order' => json_encode($s3_links_images2));
            $affectedRows          = Property::where('id', $property_id)->update($data);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $property                 = Property::findOrFail($id);
        $property->delete();
        $delete_keys              =  Slug::where('reference_id', $id)->where('reference_type', 'Botble\RealEstate\Models\Property')->where('prefix', 'properties')->delete();
        $delete_language_meta     =  LanguageMeta::where('reference_id', $id)->where('reference_type', 'Botble\RealEstate\Models\Property')->where('lang_meta_code', 'en_US')->delete();
        $delete_features          =  DB::table('re_property_features')->where('property_id', $id)->delete();
        return redirect()->route('properties.list')
            ->withSuccess(__('Successfully Deleted.'));
    }
    public function generatePropertyDocuments(Request $request)
    {
        $doc_type   = $request->doc_type;
        $letterhead = $request->letterhead;
        $property_id = $request->property_id;
        $property = Property::where('id', $property_id)->with('currency', 'city', 'category')->first();
        if ($doc_type == 'Listing Agreement Letter(Exclusive)' && $letterhead == 'Letterhead RR') {
            $view      = "properties.License-Agreement_first_page";
            $view1     = "properties.pdf_edit";
            $exclusive = "Exclusive";
            $image = 'https://ramsay-assets.s3-us-west-2.amazonaws.com/letterheads/RamsayRealEstate_Logo_FC.png';
            $footer = 'https://ramsay-assets.s3-us-west-2.amazonaws.com/letterheads/RR+letterhead+Footer.png';
            $color = '#145388';
        } else if ($doc_type == 'Listing Agreement Letter(Exclusive)' && $letterhead == 'Letterhead RPS') {
            $view = "properties.License-Agreement_first_page";
            $image = 'https://ramsay-assets.s3-us-west-2.amazonaws.com/letterheads/RPS+Logo.png';
            $footer = 'https://ramsay-assets.s3-us-west-2.amazonaws.com/letterheads/Letterhead-footer.png';
            $color = '#006514';
            $view1     = "properties.pdf_edit";
            $exclusive = "Exclusive";
        } else if ($doc_type == 'Listing Agreement Letter(Exclusive)' && $letterhead == 'Letterhead GAR') {
            $view = "properties.License-Agreement_first_page";
            $image = '';
            $color = '';
            $footer = '';
            $view1     = "properties.pdf_edit";
            $exclusive = "Exclusive";
        } else if ($doc_type == 'Listing Agreement Letter(Non Exclusive) new' && $letterhead == 'Letterhead RPS') {
            $view = "properties.License-Agreement_non_exclusive";
            $image = 'https://ramsay-assets.s3-us-west-2.amazonaws.com/letterheads/RPS+Logo.png';
            $footer = 'https://ramsay-assets.s3-us-west-2.amazonaws.com/letterheads/Letterhead-footer.png';

            $color = '#006514';
            $view1     = "properties.pdf_edit";
            $exclusive = "Non Exclusive";
        } else if ($doc_type == 'Listing Agreement Letter(Non Exclusive) new' && $letterhead == 'Letterhead RR') {
            $view = "properties.License-Agreement_non_exclusive";
            $image = 'https://ramsay-assets.s3-us-west-2.amazonaws.com/letterheads/RamsayRealEstate_Logo_FC.png';
            $footer = 'https://ramsay-assets.s3-us-west-2.amazonaws.com/letterheads/RR+letterhead+Footer.png';
            $color = '#145388';
            $view1     = "properties.pdf_edit";
            $exclusive = "Non Exclusive";
        } else if ($doc_type == 'Listing Agreement Letter(Non Exclusive) new' && $letterhead == 'Letterhead GAR') {
            $view = "properties.License-Agreement_non_exclusive";
            $image = '';
            $color = '';
            $footer = '';
            $view1     = "properties.pdf_edit";
            $exclusive = "Non Exclusive";
        } else if ($doc_type == 'Rental Agreement(Exclusive)' && $letterhead == 'Letterhead RR') {
            $view = "properties.rental_agreement";
            $image = 'https://ramsay-assets.s3-us-west-2.amazonaws.com/letterheads/RamsayRealEstate_Logo_FC.png';
            $footer = 'https://ramsay-assets.s3-us-west-2.amazonaws.com/letterheads/RR+letterhead+Footer.png';
            $color = '#145388';
            $view1     = "properties.rental_agreement_edit";
            $exclusive = "Exclusive";
        } else if ($doc_type == 'Rental Agreement(Exclusive)' && $letterhead == 'Letterhead RPS') {
            $view = "properties.rental_agreement";
            $image = 'https://ramsay-assets.s3-us-west-2.amazonaws.com/letterheads/RPS+Logo.png';
            $footer = 'https://ramsay-assets.s3-us-west-2.amazonaws.com/letterheads/Letterhead-footer.png';

            $color = '#006514';
            $view1     = "properties.rental_agreement_edit";
            $exclusive = "Exclusive";
        } else if ($doc_type == 'Rental Agreement(Exclusive)' && $letterhead == 'Letterhead GAR') {
            $view = "properties.rental_agreement";
            $image = '';
            $color = '';
            $footer = '';
            $view1     = "properties.rental_agreement_edit";
            $exclusive = "Exclusive";
        } else if ($doc_type == 'Rental Agreement(Non Exclusive)' && $letterhead == 'Letterhead RR') {
            $view = "properties.rental_agreement_non_exclusive";
            $image = 'https://ramsay-assets.s3-us-west-2.amazonaws.com/letterheads/RamsayRealEstate_Logo_FC.png';
            $footer = 'https://ramsay-assets.s3-us-west-2.amazonaws.com/letterheads/RR+letterhead+Footer.png';
            $color = '#145388';
            $view1     = "properties.rental_agreement_edit";
            $exclusive = "Exclusive";
        } else if ($doc_type == 'Rental Agreement(Non Exclusive)' && $letterhead == 'Letterhead RPS') {
            $view = "properties.rental_agreement_non_exclusive";
            $image = 'https://ramsay-assets.s3-us-west-2.amazonaws.com/letterheads/RPS+Logo.png';
            $footer = 'https://ramsay-assets.s3-us-west-2.amazonaws.com/letterheads/Letterhead-footer.png';

            $color = '#006514';
            $view1     = "properties.rental_agreement_edit";
            $exclusive = "Non Exclusive";
        } else if ($doc_type == 'Rental Agreement(Non Exclusive)' && $letterhead == 'Letterhead GAR') {
            $view = "properties.rental_agreement_non_exclusive";
            $image = '';
            $color = '';
            $footer = '';
            $view1     = "properties.rental_agreement_edit";
            $exclusive = "Non Exclusive";
        } else if ($doc_type == 'Offer and Acceptance' && $letterhead == 'Letterhead GAR') {
            $view = "properties.offer_acceptance";
            $image = '';
            $color = '';
            $footer = '';
            $view1     = "properties.offer_accpetance_edit";
            $exclusive = "Non Exclusive";
        } else if ($doc_type == 'Offer and Acceptance' && $letterhead == 'Letterhead RR') {
            $view = "properties.offer_acceptance";
            $footer = 'https://ramsay-assets.s3-us-west-2.amazonaws.com/letterheads/RR+letterhead+Footer.png';
            $image = 'https://ramsay-assets.s3-us-west-2.amazonaws.com/letterheads/RamsayRealEstate_Logo_FC.png';
            $color = '#145388';
            $view1     = "properties.offer_accpetance_edit";
            $exclusive = "";
        } else if ($doc_type == 'Offer and Acceptance' && $letterhead == 'Letterhead RPS') {
            $view = "properties.offer_acceptance";
            $view1 = "properties.offer_acceptance";
            $image = 'https://ramsay-assets.s3-us-west-2.amazonaws.com/letterheads/RPS+Logo.png';
            $footer = 'https://ramsay-assets.s3-us-west-2.amazonaws.com/letterheads/Letterhead-footer.png';
            $color = '#006514';
            $view1     = "properties.offer_accpetance_edit";
            $exclusive = "";
        }
        $data = [
            'title'   => 'Test Title',
            'content' => 'Test Content'
        ];

        $pdf = App::make('dompdf.wrapper');
        $preview = \View::make(
            $view,
            compact('data', 'property', 'image', 'color', 'footer')
        );
        //return $preview;
        //        $pdf->loadHtml(($preview))
        //            ->setOptions(['dpi' => 100, 'defaultFont' => 'ipag', 'isRemoteEnabled' => true])
        //            ->setPaper('A4', 'portrait');
        //        return $pdf->stream();
        return view($view1, compact('preview', 'property_id', 'doc_type', 'property', 'letterhead', 'exclusive'));
        //        return $preview;
        //        exit;
        //        $random_string = $this->getRandomString(5);
        //        $file_name = $random_string.'_'.str_replace(' ', '_', $doc_type).'_'.date('Y-m-d');
        //        $pdf->loadView($view, compact('data','property','image','color','footer'))
        //            ->setOptions(['dpi' => 100, 'defaultFont' => 'ipag', 'isRemoteEnabled' => true])
        //            ->setPaper('A4', 'portrait');
        //        $path           =  Storage::disk('s3')->put('properties/contract-documents/'.$file_name, $pdf->output(),'public');
        //        $path           =  Storage::url('properties/contract-documents/'.$file_name);
        //        if($path!='')
        //        {
        //
        //            $files              = new PropertyFiles;
        //            $files->property_id = $property_id;
        //            $files->file_name   = $path;
        //            $files->file_type   = 'PDF';
        //            $files->doc_name    = $doc_type;
        //            $files->save();
        //            return Redirect::to($path);
        //
        //        }else
        //        {
        //            return Redirect::back()->withError(['Error in Generating Documents']);
        //        }

        // return $path;
        //return $pdf->stream();
    }
    public function PropertyCard(Request $request)
    {
        set_time_limit(1000);
        ini_set('memory_limit', '-1');

        $property_id = $request->property_id;
        $features         =  OptionGroups::where('active', '1')->get();
        $images      = DB::table('re_properties')
            ->select('re_properties.images_s3', 're_properties.image_order')
            ->where('re_properties.id', $property_id)
            ->first();
        $property    = Property::where('id', $property_id)->with('currency', 'city', 'category')->first();
        $pdf         = App::make('dompdf.wrapper');
        $property_slug = Slug::where('reference_id', $property_id)->where('reference_type', 'Botble\RealEstate\Models\Property')->where('prefix', 'properties')->first();
        $view          = "properties.property_card_pdf";
        $pdf->loadView($view, compact('property', 'images', 'property_slug', 'features'))
            ->setOptions(['dpi' => 100, 'defaultFont' => 'ipag', 'isRemoteEnabled' => true, 'isHtml5ParserEnabled' => true])
            ->setPaper('A4', 'portrait');
        $file_name      = 'property-card_' . date('Y-m-d');
        $path           =  Storage::disk('s3')->put('properties/contract-documents/' . $file_name, $pdf->output(), 'public');
        $path           =  Storage::url('properties/contract-documents/' . $file_name);
        //        if($path!='')
        //        {
        //
        //            $files              = new PropertyFiles;
        //            $files->property_id = $property_id;
        //            $files->file_name   = $path;
        //            $files->file_type   = 'PDF';
        //            $files->doc_name    = 'Property Card';
        //            $files->save();
        //            return Redirect::to($path);
        //
        //        }else
        //        {
        //            return Redirect::back()->withError(['Error in Generating Property Card']);
        //        }
        return $pdf->stream();
    }
    public function PropertyCardBulk2(Request $request)
    {
        set_time_limit(1000);
        ini_set('memory_limit', '-1');

        $property_id = $request->properties;
        $images      = DB::table('re_properties')
            ->select('re_properties.images_s3')
            ->whereIn('re_properties.id', $property_id)
            ->first();
        DB::enableQueryLog();
        $properties    = Property::whereIn('id', $property_id)->with('currency', 'city', 'category', 'address')->get();
        //dd(DB::getQueryLog());
        $pdf           = App::make('dompdf.wrapper');
        $property_slug = Slug::whereIn('reference_id', $property_id)->where('reference_type', 'Botble\RealEstate\Models\Property')->where('prefix', 'properties')->get();
        $view          = "properties.property_card_bulk_pdf";
        $pdf->loadView($view, compact('properties', 'images', 'property_slug'))
            ->setOptions(['dpi' => 100, 'defaultFont' => 'ipag', 'isRemoteEnabled' => true])
            ->setPaper('A4', 'portrait');
        $file_name      = 'property-card_' . date('Y-m-d');
        $path           =  Storage::disk('s3')->put('properties/contract-documents/' . $file_name, $pdf->output(), 'public');
        $path           =  Storage::url('properties/contract-documents/' . $file_name);
        //        if($path!='')
        //        {
        //
        //            $files              = new PropertyFiles;
        //            $files->property_id = $property_id;
        //            $files->file_name   = $path;
        //            $files->file_type   = 'PDF';
        //            $files->doc_name    = 'Property Card';
        //            $files->save();
        //            return Redirect::to($path);
        //
        //        }else
        //        {
        //            return Redirect::back()->withError(['Error in Generating Property Card']);
        //        }
        return $pdf->stream();
    }
    public function PropertyCardBulk(Request $request)
    {
        if ($request->print == 1) {
            set_time_limit(1000);
            ini_set('memory_limit', '-1');
            $property_id = $request->properties;
            $images      = DB::table('re_properties')
                ->select('re_properties.images_s3')
                ->whereIn('re_properties.id', $property_id)
                ->first();
            DB::enableQueryLog();
            $properties    = Property::whereIn('id', $property_id)->with('currency', 'city', 'category', 'address')->get();
            $property_slug = Slug::whereIn('reference_id', $property_id)->where('reference_type', 'Botble\RealEstate\Models\Property')->where('prefix', 'properties')->get();
            return view('properties.property_print', compact('properties', 'images', 'property_slug'));
        } else {
            set_time_limit(1000);
            ini_set('memory_limit', '-1');

            $property_id = $request->properties;
            $images      = DB::table('re_properties')
                ->select('re_properties.images_s3')
                ->whereIn('re_properties.id', $property_id)
                ->first();
            DB::enableQueryLog();
            $properties    = Property::whereIn('id', $property_id)->with('currency', 'city', 'category', 'address')->get();
            //dd(DB::getQueryLog());
            // $results = OptionGroups::with(['option'=>function($with) use($property_id){
            //     $with->join('re_property_features','re_property_features.feature_id','re_features.id')
            //     ->whereIn('re_property_features.property_id',$property_id);
            // }])->withCount('option')->get()->toArray();
            // $pdf           = App::make('dompdf.wrapper');
            $property_slug = Slug::whereIn('reference_id', $property_id)->where('reference_type', 'Botble\RealEstate\Models\Property')->where('prefix', 'properties')->get();
            // $view          = "properties.property_card_bulk_pdf";
            $view = "properties.property_card_pdf_new";
            // $pdf->loadView($view, compact('properties', 'images', 'property_slug'))
            //     ->setOptions(['dpi' => 100, 'defaultFont' => 'ipag', 'isRemoteEnabled' => true])
            //     ->setPaper('A4', 'portrait');
            $file_name      = 'property-card_' . date('Y-m-d');
            // $path           =  Storage::disk('s3')->put('properties/contract-documents/' . $file_name, $pdf->output(), 'public');
            // $path           =  Storage::url('properties/contract-documents/' . $file_name);
            //        if($path!='')
            //        {
            //
            //            $files              = new PropertyFiles;
            //            $files->property_id = $property_id;
            //            $files->file_name   = $path;
            //            $files->file_type   = 'PDF';
            //            $files->doc_name    = 'Property Card';
            //            $files->save();
            //            return Redirect::to($path);
            //
            //        }else
            //        {
            //            return Redirect::back()->withError(['Error in Generating Property Card']);
            //        }
            return view($view,compact('properties','images','property_slug'));
        }
    }
    public function ConvertToValuation(Request $request)
    {

        $id       = $request->input('id');
        $property = Property::where('id', $id)->with('contact')->first();
        // $city=City::where('id',$property->city_id)->get();
    //   dd($property);

        if ($property->contact->address_id > 0) {
            $client_address = Address::findOrFail($property->contact->address_id);
            $client_city    = $client_address->city_name;
            $client_country = $client_address->country_name;
        } else {
            $client_city    = '';
            $client_country = '';
        }

        if ($property->address_id > 0) {


            $property_address = Address::findOrFail($property->address_id);
            $property_house_no = $property_address->house_no;
            $property_apartment_no = $property_address->apartment_no;
            $property_cadastral_no = $property_address->cadastral_no;
            $property_property_no  = $property_address->property_no;
            $property_country      = $property_address->country_name;
            $property_latitude      = $property_address->latitude;
            $property_longitude     = $property_address->longitude;
            // $property_city          = $property_address->city_name;
            //fields are added here for valuation second page
            $property_city          = $property_address->line1;
            $property_street        = $property_address->place_name;

            $property_parish         = $property_address->city_id;

        } else {
            $property_house_no = '';
            $property_apartment_no = '';
            $property_cadastral_no = '';
            $property_property_no  = '';
            $property_country      = '';
            $property_latitude      = '';
            $property_longitude     = '';
            $property_city          = '';
            $property_parish = '';
            $property_street      ='';
        }


        $valuation            = new Valuation;

        $valuation->status    = 'pending';
        $valuation->status_id = 1;
        $valuation->date      = date('Y-m-d');
        $clients[]            = array(
            'client_first_name' => $property->contact->first_name,
            'client_last_name' => $property->contact->last_name,
            'client_email'     => $property->contact->email,
            'client_phone'     => $property->contact->phone,
            'client_id'        => $property->contact->id,
            'client_company_name'  => $property->contact->company_id,
            'client_city'          => $client_city,
            'client_country'       => $client_country,
        );
        $properties            = [];
        $properties            = array(
            'property_latitude'  => $property_latitude,
            'property_longitude' => $property_longitude,
            'property_county'    => $property_country,
            'property_no'        => $property_property_no,
            'property_apartment_no' => $property_apartment_no,
            'property_cadastral_no' => $property_cadastral_no,
            'property_house_no' => $property_house_no,
            'property_city'    => $property_city,
            'property_parish'  => $property_parish,
            'property_street_address' => $property_street


        );



        $valuation->property    = json_encode($properties);

        $valuation->client      = json_encode($clients);
        $valuation->client_id   = $property->contact->id;
        $valuation->property_id = $property->id;

        $valuation->save();
        $valuation_id = $valuation->id;
        if ($valuation_id > 0) {
            return redirect('valuations/' . $valuation_id . '/modify')->withSuccess(__('Valuation Created Successfully.'));
        } else {
            return redirect('valuations/' . $valuation_id . '/modify')->withErrors(__('Error While Uploading  Data.'));
        }
    }
    public function replaceComma($string)
    {
        return str_replace(',', '', $string);
    }
    public function DeleteFiles($id)
    {
        $file   = PropertyFiles::where('id', $id)->first();
        Storage::disk('s3')->delete($file->file_name);
        $delete =  PropertyFiles::where('id', $id)->delete();
        return Redirect::back()->withSuccess(['Deleted Successfully']);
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
    function ImportPropertyData()
    {
        $count = 1;
        $import_data = PropertyTemp::where('property_id', 0)->get();
        ini_set('memory_limit', '-1');

        foreach ($import_data as $data) {

            $address = new Address;
            $address->house_no = empty($data->house_number) ? '' : $data->house_number;
            $address->apartment_no = empty($data->apartment_number) ? '' : $data->apartment_number;
            $address->cadastral_no = empty($data->cadastral_number) ? '' : $data->cadastral_number;
            $address->place_name = empty($data->street) ? '' : $data->street;
            $address->country_name = empty($data->country) ? '' : $data->country;
            $address->zip_code = empty($data->zip) ? '' : $data->zip;
            $lat_long = explode(",", $data->coordinates);
            $address->city_id = empty($data->parish) ? '' : $this->findParishIdByName($data->parish);

            if ($data->coordinates != '') {
                //echo '<pre>'; print_r($data->coordinates);
                $address->latitude = trim($lat_long[0]);
                $address->longitude = trim($lat_long[1]);
            } else {
                $address->latitude = 0;
                $address->longitude = 0;
            }


            $address->save();
            $address_id = empty($address->id) ? 0 : $address->id;
            $property = new Property;
            $property->scoro_id = $data->scoro_id;
            $property->category_id = $this->getCategoryIDByName($data->type);
            print_r($data->type);
            $property->price = $data->price;
            $property->is_featured = 1;

            //$property->moderation_status  = $data->status;
            if ($data->status == 'Active') {
                $property->moderation_status = 'approved';
                $property->status_id = $this->getStatusById('Active');
            } else {
                $property->moderation_status = 'approved';
                $property->status_id = $this->getStatusById($data->status);
            }
            $property->price_unit = $data->price_per_m2;
            $property->building_year = $data->build_year;
            $property->number_floor = empty($data->number_of_floors) ? 0 : $data->number_of_floors;
            $property->no_of_rooms = empty($data->number_of_rooms) ? 0 : $data->number_of_rooms;
            $property->number_bedroom = empty($data->number_of_bedrooms) ? 0 : $data->number_of_bedrooms;
            $property->number_bathroom = empty($data->number_of_bathrooms) ? 0 : $data->number_of_bathrooms;
            $property->balcony1 = $data->balcony_1;
            $property->balcony2 = $data->balcony_2;
            $property->balcony3 = $data->balcony_3;
            $property->balcony4 = $data->balcony_4;
            $property->balcony_size1 = empty($data->balcony_1_area) ? NULL : $data->balcony_1_area;
            $property->balcony_size2 = empty($data->balcony_2_area) ? NULL : $data->balcony_2_area;
            $property->balcony_size3 = empty($data->balcony_3_area) ? NULL : $data->balcony_3_area;
            $property->balcony_size4 = empty($data->balcony_4_area) ? NULL : $data->balcony_4_area;
            $property->additional_info = $data->additional_info_ENG;
            $property->cobroke_percentage = empty($data->cobroke_percentage) ? NULL : $data->cobroke_percentage;
            $property->address_id = $address_id;
            $property->location = $data->street . $data->city;
            $property->land_area = empty($data->land_size) ? NULL : $data->land_size;
            $property->website_link = $data->website_page;
            $property->name = $data->street . $data->city . ' ' . $data->type;
            $property->deposit = empty($data->deposit_amount) ? NULL : $data->deposit_amount;
            $property->electricity_bool = $data->electricity;
            $property->gas_bool = $data->gas;
            $property->water_bool = $data->water;
            $property->heating_bool = $data->heating;
            $property->expire_date = date('Y-m-d', strtotime('+2 years'));
            $property->currency_id = $this->getCurrencyIDByName('BDS');
            $property->author_id = Auth::id();
            $property->floor_area = empty($data->area_size) ? NULL : $data->area_size;
            $property->city_id = empty($data->parish) ? '' : $this->findParishIdByName($data->parish);
            if ($data->company != '') {
                $property->crm_contact_id = empty($this->getContactIdByName($data->company)) ? NULL : $this->getContactIdByName($data->company);
            }
            $type = Options::where('name', $data->transaction)->first();
            if ($type != '') {
                if ($type->name == 'Sales') {
                    $property->type = 'sale';
                    $property->status = 'selling';
                } elseif ($type->name == 'Rent') {
                    $property->type = 'rent';
                    $property->status = 'renting';
                } else {
                    $property->type = 'other';
                    $property->status = 'other';
                }
            }

            $property->save();
            if ($property->id > 0) {
                if ($type != '') {
                    $features_trans = new PropertyFeatures;
                    $features_trans->property_id = $property->id;
                    $features_trans->feature_id = $type->id;
                    $features_trans->save();
                }

                $image_path = array();
                $file_name = array();
                $s3_links_images2 = [];
                $s3_links_images = [];
                $image_path[] = $this->getDefaultImage('place-holder');
                $image_path2 = $this->getDefaultImage('place-holder');

                $imp = explode("/", $this->getDefaultImage('place-holder'));
                $file_name[] = ($imp[3] . '/' . $imp[4]);
                $images = [];
                $count = 1;
                if ($data->images_s3 == '') {
                    $images['image'] = $image_path2;
                    $images['order'] = $count;
                    array_push($s3_links_images, $images);
                    $data_update = array('images_s3' => json_encode($image_path), 'images' => $file_name, 'image_order' => json_encode($s3_links_images));
                } else {

                    $files = json_decode($data->images_s3);
                    foreach ($files as $image) {
                        $images['image'] = $image;
                        $images['order'] = $count++;
                        array_push($s3_links_images2, $images);
                    }


                    $data_update = array('images_s3' => $data->images_s3, 'images' => $data->images, 'image_order' => $s3_links_images2);
                }

                $affectedRows = Property::where('id', $property->id)->update($data_update);

                if ($data->ownership != '') {
                    $ownership = new PropertyFeatures;
                    $ownership->property_id = $property->id;
                    $ownership->feature_id = $this->getFeatureIDByName('Ownership', $data->ownership);
                    $ownership->save();
                }
                if ($data->building_structure != '') {
                    $building_structure = new PropertyFeatures;
                    $building_structure->property_id = $property->id;
                    $building_structure->feature_id = $this->getFeatureIDByName('Building structure', $data->building_structure);
                    $building_structure->save();
                }
                if ($data->body_of_water != '') {
                    $body_of_water = new PropertyFeatures;
                    $body_of_water->property_id = $property->id;
                    $body_of_water->feature_id = $this->getFeatureIDByName('Body of water', $data->body_of_water);
                    $body_of_water->save();
                }
                if ($data->location != '') {
                    $surrounding_location = new PropertyFeatures;
                    $surrounding_location->property_id = $property->id;
                    $surrounding_location->feature_id = $this->getFeatureIDByName('Location', $data->location);
                    if ($this->getFeatureIDByName('Location', $data->location) > 0 || $this->getFeatureIDByName('Location', $data->location) != '') {
                        $surrounding_location->save();
                    }
                }
                if ($data->nearby_buildings != '') {
                    $nearbuy_buildings = new PropertyFeatures;
                    $nearbuy_buildings->property_id = $property->id;
                    $nearbuy_buildings->feature_id = $this->getFeatureIDByName('Nearby buildings', $data->nearby_buildings);
                    if ($this->getFeatureIDByName('Nearby buildings', $data->nearby_buildings) > 0 || $this->getFeatureIDByName('Nearby buildings', $data->nearby_buildings) != '') {
                        $nearbuy_buildings->save();
                    }
                }
                if ($data->extra_costs != '') {

                    $extra_costs = new PropertyFeatures;
                    $extra_costs->property_id = $property->id;
                    $extra_costs->feature_id = $this->getFeatureIDByName('Extra costs', $data->extra_costs);
                    $extra_costs->save();
                }
                if ($data->gas_other > 0) {
                    $gas = new PropertyFeatures;
                    $gas->property_id = $property->id;
                    $gas->feature_id = $this->getFeatureIDByName('Heating', 'Gas');
                    $gas->save();
                }
                if ($data->stove_heating > 0) {
                    $stove_heating = new PropertyFeatures;
                    $stove_heating->property_id = $property->id;
                    $stove_heating->feature_id = $this->getFeatureIDByName('Heating', 'Stove heating');
                    $stove_heating->save();
                }
                if ($data->fireplace > 0) {
                    $fireplace = new PropertyFeatures;
                    $fireplace->property_id = $property->id;
                    $fireplace->feature_id = $this->getFeatureIDByName('Heating', 'Fireplace');
                    $fireplace->save();
                }
                if ($data->electric_heating > 0) {
                    $electric_heating = new PropertyFeatures;
                    $electric_heating->property_id = $property->id;
                    $electric_heating->feature_id = $this->getFeatureIDByName('Heating', 'Electric heating');
                    $electric_heating->save();
                }
                if ($data->central_heating > 0) {
                    $central_heating = new PropertyFeatures;
                    $central_heating->property_id = $property->id;
                    $central_heating->feature_id = $this->getFeatureIDByName('Heating', 'Central heating');
                    $central_heating->save();
                }
                if ($data->underfloor_heating > 0) {
                    $underfloor_heating = new PropertyFeatures;
                    $underfloor_heating->property_id = $property->id;
                    $underfloor_heating->feature_id = $this->getFeatureIDByName('Heating', 'Underfloor heating');
                    $underfloor_heating->save();
                }
                if ($data->water_underfloor_heating > 0) {
                    $water_underfloor_heating = new PropertyFeatures;
                    $water_underfloor_heating->property_id = $property->id;
                    $water_underfloor_heating->feature_id = $this->getFeatureIDByName('Heating', 'Water underfloor heating');
                    $water_underfloor_heating->save();
                }
                if ($data->conditioner > 0) {
                    $water_underfloor_heating = new PropertyFeatures;
                    $water_underfloor_heating->property_id = $property->id;
                    $water_underfloor_heating->feature_id = $this->getFeatureIDByName('Heating', 'Conditioner');
                    $water_underfloor_heating->save();
                }
                if ($data->solid_fuel > 0) {
                    $solid_fuel = new PropertyFeatures;
                    $solid_fuel->property_id = $property->id;
                    $solid_fuel->feature_id = $this->getFeatureIDByName('Heating', 'Solid fuel');
                    $solid_fuel->save();
                }
                if ($data->liquid_fuel > 0) {
                    $liquid_fuel = new PropertyFeatures;
                    $liquid_fuel->property_id = $property->id;
                    $liquid_fuel->feature_id = $this->getFeatureIDByName('Heating', 'Liquid fuel');
                    $liquid_fuel->save();
                }
                if ($data->combined_heating > 0) {
                    $combined_heating = new PropertyFeatures;
                    $combined_heating->property_id = $property->id;
                    $combined_heating->feature_id = $this->getFeatureIDByName('Heating', 'Combined heating');
                    $combined_heating->save();
                }
                if ($data->geothermal_heating > 0) {
                    $geothermal_heating = new PropertyFeatures;
                    $geothermal_heating->property_id = $property->id;
                    $geothermal_heating->feature_id = $this->getFeatureIDByName('Heating', 'Geothermal heating');
                    $geothermal_heating->save();
                }
                if ($data->shower > 0) {
                    $shower = new PropertyFeatures;
                    $shower->property_id = $property->id;
                    $shower->feature_id = $this->getFeatureIDByName('Washing', 'Shower');
                    $shower->save();
                }
                if ($data->separate_WC_and_bathroom > 0) {
                    $separate_WC_and_bathroom = new PropertyFeatures;
                    $separate_WC_and_bathroom->property_id = $property->id;
                    $separate_WC_and_bathroom->feature_id = $this->getFeatureIDByName('Washing', 'Separate WC and bathroom');
                    $separate_WC_and_bathroom->save();
                }
                if ($data->bathtub > 0) {
                    $bathtub = new PropertyFeatures;
                    $bathtub->property_id = $property->id;
                    $bathtub->feature_id = $this->getFeatureIDByName('Washing', 'Bathtub');
                    $bathtub->save();
                }
                if ($data->sauna > 0) {
                    $sauna = new PropertyFeatures;
                    $sauna->property_id = $property->id;
                    $sauna->feature_id = $this->getFeatureIDByName('Washing', 'Sauna');
                    $sauna->save();
                }
                if ($data->boiler > 0) {
                    $boiler = new PropertyFeatures;
                    $boiler->property_id = $property->id;
                    $boiler->feature_id = $this->getFeatureIDByName('Washing', 'Boiler');
                    $boiler->save();
                }
                if ($data->TV > 0) {
                    $TV = new PropertyFeatures;
                    $TV->property_id = $property->id;
                    $TV->feature_id = $this->getFeatureIDByName('Interior/security', 'TV');
                    $TV->save();
                }
                if ($data->refrigerator > 0) {
                    $refrigerator = new PropertyFeatures;
                    $refrigerator->property_id = $property->id;
                    $refrigerator->feature_id = $this->getFeatureIDByName('Interior/security', 'Refrigerator');
                    $refrigerator->save();
                }
                if ($data->washing_machine > 0) {
                    $washing_machine = new PropertyFeatures;
                    $washing_machine->property_id = $property->id;
                    $washing_machine->feature_id = $this->getFeatureIDByName('Interior/security', 'Washing machine');
                    $washing_machine->save();
                }
                if ($data->furniture > 0) {
                    $furniture = new PropertyFeatures;
                    $furniture->property_id = $property->id;
                    $furniture->feature_id = $this->getFeatureIDByName('Interior/security', 'Furniture');
                    $furniture->save();
                }
                if ($data->furniture_optional > 0) {
                    $furniture_optional = new PropertyFeatures;
                    $furniture_optional->property_id = $property->id;
                    $furniture_optional->feature_id = $this->getFeatureIDByName('Interior/security', 'Furniture optional');
                    $furniture_optional->save();
                }
                if ($data->alarm > 0) {
                    $alarm = new PropertyFeatures;
                    $alarm->property_id = $property->id;
                    $alarm->feature_id = $this->getFeatureIDByName('Interior/security', 'Alarm');
                    $alarm->save();
                }
                if ($data->security_door > 0) {
                    $security_door = new PropertyFeatures;
                    $security_door->property_id = $property->id;
                    $security_door->feature_id = $this->getFeatureIDByName('Interior/security', 'Security door');
                    $security_door->save();
                }
                if ($data->locked_staircase > 0) {
                    $locked_staircase = new PropertyFeatures;
                    $locked_staircase->property_id = $property->id;
                    $locked_staircase->feature_id = $this->getFeatureIDByName('Interior/security', 'Locked staircase');
                    $locked_staircase->save();
                }
                if ($data->kitchen_furniture > 0) {
                    $kitchen_furniture = new PropertyFeatures;
                    $kitchen_furniture->property_id = $property->id;
                    $kitchen_furniture->feature_id = $this->getFeatureIDByName('Interior/security', 'Kitchen furniture');
                    $kitchen_furniture->save();
                }
                if ($data->neighbourhood_watch > 0) {
                    $neighbourhood_watch = new PropertyFeatures;
                    $neighbourhood_watch->property_id = $property->id;
                    $neighbourhood_watch->feature_id = $this->getFeatureIDByName('Interior/security', 'Neighbourhood watch');
                    $neighbourhood_watch->save();
                }
                if ($data->guard > 0) {
                    $guard = new PropertyFeatures;
                    $guard->property_id = $property->id;
                    $guard->feature_id = $this->getFeatureIDByName('Interior/security', 'Guard');
                    $guard->save();
                }
                if ($data->video_cameras > 0) {
                    $video_cameras = new PropertyFeatures;
                    $video_cameras->property_id = $property->id;
                    $video_cameras->feature_id = $this->getFeatureIDByName('Interior/security', 'Video cameras');
                    $video_cameras->save();
                }
                if ($data->separate_rooms > 0) {
                    $separate_rooms = new PropertyFeatures;
                    $separate_rooms->property_id = $property->id;
                    $separate_rooms->feature_id = $this->getFeatureIDByName('Interior/security', 'Separate rooms');
                    $separate_rooms->save();
                }
                if ($data->elevator > 0) {
                    $elevator = new PropertyFeatures;
                    $elevator->property_id = $property->id;
                    $elevator->feature_id = $this->getFeatureIDByName('Additional data', 'Elevator');
                    $elevator->save();
                }
                if ($data->storeroom > 0) {
                    $storeroom = new PropertyFeatures;
                    $storeroom->property_id = $property->id;
                    $storeroom->feature_id = $this->getFeatureIDByName('Additional data', 'Storeroom');
                    $storeroom->save();
                }
                if ($data->basement > 0) {
                    $basement = new PropertyFeatures;
                    $basement->property_id = $property->id;
                    $basement->feature_id = $this->getFeatureIDByName('Additional data', 'Basement');
                    $basement->save();
                }
                if ($data->garage > 0) {
                    $garage = new PropertyFeatures;
                    $garage->property_id = $property->id;
                    $garage->feature_id = $this->getFeatureIDByName('Additional data', 'Garage');
                    $garage->save();
                }
                if ($data->balcony > 0) {
                    $balcony = new PropertyFeatures;
                    $balcony->property_id = $property->id;
                    $balcony->feature_id = $this->getFeatureIDByName('Additional data', 'Balcony');
                    $balcony->save();
                }
                if ($data->wardrobe > 0) {
                    $wardrobe = new PropertyFeatures;
                    $wardrobe->property_id = $property->id;
                    $wardrobe->feature_id = $this->getFeatureIDByName('Additional data', 'Wardrobe');
                    $wardrobe->save();
                }
                if ($data->parquet > 0) {
                    $parquet = new PropertyFeatures;
                    $parquet->property_id = $property->id;
                    $parquet->feature_id = $this->getFeatureIDByName('Additional data', 'Parquet');
                    $parquet->save();
                }
                if ($data->phone > 0) {
                    $phone = new PropertyFeatures;
                    $phone->property_id = $property->id;
                    $phone->feature_id = $this->getFeatureIDByName('Additional data', 'Phone');
                    $phone->save();
                }
                if ($data->cable_tv > 0) {
                    $cable_tv = new PropertyFeatures;
                    $cable_tv->property_id = $property->id;
                    $cable_tv->feature_id = $this->getFeatureIDByName('Additional data', 'Cable TV');
                    $cable_tv->save();
                }
                if ($data->internet > 0) {
                    $internet = new PropertyFeatures;
                    $internet->property_id = $property->id;
                    $internet->feature_id = $this->getFeatureIDByName('Additional data', 'Internet');
                    $internet->save();
                }
                if ($data->open_kitchen > 0) {
                    $open_kitchen = new PropertyFeatures;
                    $open_kitchen->property_id = $property->id;
                    $open_kitchen->feature_id = $this->getFeatureIDByName('Additional data', 'Open kitchen');
                    $open_kitchen->save();
                }
                if ($data->new_plumbing > 0) {
                    $new_plumbing = new PropertyFeatures;
                    $new_plumbing->property_id = $property->id;
                    $new_plumbing->feature_id = $this->getFeatureIDByName('Additional data', 'New plumbing');
                    $new_plumbing->save();
                }
                if ($data->roof_apartment > 0) {
                    $roof_apartment = new PropertyFeatures;
                    $roof_apartment->property_id = $property->id;
                    $roof_apartment->feature_id = $this->getFeatureIDByName('Additional data', 'Roof apartment');
                    $roof_apartment->save();
                }
                if ($data->closed_courtyard > 0) {
                    $closed_courtyard = new PropertyFeatures;
                    $closed_courtyard->property_id = $property->id;
                    $closed_courtyard->feature_id = $this->getFeatureIDByName('Additional data', 'Closed courtyard');
                    $closed_courtyard->save();
                }
                if ($data->separate_entrance > 0) {
                    $separate_entrance = new PropertyFeatures;
                    $separate_entrance->property_id = $property->id;
                    $separate_entrance->feature_id = $this->getFeatureIDByName('Additional data', 'Separate entrance');
                    $separate_entrance->save();
                }
                if ($data->apartment_through_floors > 0) {
                    $apartment_through_floors = new PropertyFeatures;
                    $apartment_through_floors->property_id = $property->id;
                    $apartment_through_floors->feature_id = $this->getFeatureIDByName('Additional data', 'Apartment through floors');
                    $apartment_through_floors->save();
                }
                if ($data->high_ceilings > 0) {
                    $high_ceilings = new PropertyFeatures;
                    $high_ceilings->property_id = $property->id;
                    $high_ceilings->feature_id = $this->getFeatureIDByName('Additional data', 'High ceilings');
                    $high_ceilings->save();
                }
                if ($data->new_electric_circuit > 0) {
                    $new_electric_circuit = new PropertyFeatures;
                    $new_electric_circuit->property_id = $property->id;
                    $new_electric_circuit->feature_id = $this->getFeatureIDByName('Additional data', 'New electric circuit');
                    $new_electric_circuit->save();
                }
                if ($data->wall_cupboard > 0) {
                    $wall_cupboard = new PropertyFeatures;
                    $wall_cupboard->property_id = $property->id;
                    $wall_cupboard->feature_id = $this->getFeatureIDByName('Additional data', 'Wall cupboard');
                    $wall_cupboard->save();
                }
                if ($data->garret > 0) {
                    $garret = new PropertyFeatures;
                    $garret->property_id = $property->id;
                    $garret->feature_id = $this->getFeatureIDByName('Additional data', 'Garret');
                    $garret->save();
                }
                if ($data->central_water > 0) {
                    $central_water = new PropertyFeatures;
                    $central_water->property_id = $property->id;
                    $central_water->feature_id = $this->getFeatureIDByName('Additional data', 'Central water');
                    $central_water->save();
                }
                if ($data->local_water > 0) {
                    $local_water = new PropertyFeatures;
                    $local_water->property_id = $property->id;
                    $local_water->feature_id = $this->getFeatureIDByName('Additional data', 'Local water');
                    $local_water->save();
                }
                if ($data->fenced_territory > 0) {
                    $fenced_territory = new PropertyFeatures;
                    $fenced_territory->property_id = $property->id;
                    $fenced_territory->feature_id = $this->getFeatureIDByName('Additional data', 'Fenced territory');
                    $fenced_territory->save();
                }
                if ($data->deepwell > 0) {
                    $deepwell = new PropertyFeatures;
                    $deepwell->property_id = $property->id;
                    $deepwell->feature_id = $this->getFeatureIDByName('Additional data', 'Deepwell');
                    $deepwell->save();
                }
                if ($data->well > 0) {
                    $well = new PropertyFeatures;
                    $well->property_id = $property->id;
                    $well->feature_id = $this->getFeatureIDByName('Additional data', 'Well');
                    $well->save();
                }
                if ($data->ancillary_building > 0) {
                    $ancillary_building = new PropertyFeatures;
                    $ancillary_building->property_id = $property->id;
                    $ancillary_building->feature_id = $this->getFeatureIDByName('Additional data', 'Ancillary building');
                    $ancillary_building->save();
                }
                if ($data->public_transportation > 0) {
                    $public_transportation = new PropertyFeatures;
                    $public_transportation->property_id = $property->id;
                    $public_transportation->feature_id = $this->getFeatureIDByName('Additional data', 'Public transportation');
                    $public_transportation->save();
                }
                if ($data->nearby_forest > 0) {
                    $nearby_forest = new PropertyFeatures;
                    $nearby_forest->property_id = $property->id;
                    $nearby_forest->feature_id = $this->getFeatureIDByName('Additional data', 'Nearby forest');
                    $nearby_forest->save();
                }
                if ($data->pool > 0) {
                    $pool = new PropertyFeatures;
                    $pool->property_id = $property->id;
                    $pool->feature_id = $this->getFeatureIDByName('Additional data', 'Pool');
                    $pool->save();
                }
                if ($data->shop_windows > 0) {
                    $shop_windows = new PropertyFeatures;
                    $shop_windows->property_id = $property->id;
                    $shop_windows->feature_id = $this->getFeatureIDByName('Additional data', 'Shop windows');
                    $shop_windows->save();
                }
                if ($data->street_entrance > 0) {
                    $street_entrance = new PropertyFeatures;
                    $street_entrance->property_id = $property->id;
                    $street_entrance->feature_id = $this->getFeatureIDByName('Additional data', 'Street entrance');
                    $street_entrance->save();
                }
                if ($data->trestle > 0) {
                    $trestle = new PropertyFeatures;
                    $trestle->property_id = $property->id;
                    $trestle->feature_id = $this->getFeatureIDByName('Additional data', 'Trestle');
                    $trestle->save();
                }
                if ($data->goods_lift > 0) {
                    $goods_lift = new PropertyFeatures;
                    $goods_lift->property_id = $property->id;
                    $goods_lift->feature_id = $this->getFeatureIDByName('Additional data', 'Goods lift');
                    $goods_lift->save();
                }

                $slug = new Slug;
                $slug->key = Str::slug($data->street . $data->city . ' ' . $data->type . $property->id);
                $slug->reference_id = $property->id;
                $slug->prefix = 'properties';
                $slug->reference_type = 'Botble\RealEstate\Models\Property';
                $slug->save();


                $language_meta = new LanguageMeta;
                $language_meta->reference_id = $property->id;
                $language_meta->lang_meta_code = 'en_US';
                $language_meta->reference_type = 'Botble\RealEstate\Models\Property';
                $language_meta->lang_meta_origin = md5($this->getRandomString(10) . $property->id);
                $language_meta->save();

                $update_property_temp = array('property_id' => $property->id);
                $update_property_temp = PropertyTemp::where('id', $data->id)->update($update_property_temp);
            }
        }

        return Redirect::back()->withSuccess(['Successfully Imported Data']);
    }

    public function getCategoryIDByName($name)
    {
        //print_r($name);
        $category = Category::where('name', $name)->first();
        /// echo $name;
        return $category->id;
    }
    public function getFeatureIDByName($string, $option_name)

    {
        DB::enableQueryLog();
        $features_subgrp = Options::join('re_features_option_groups', 're_features.re_feature_option_group_id', '=', 're_features_option_groups.id')
            ->select('re_features.id')
            ->where('re_features.status', 'published')
            ->where('re_features.active', 1)
            ->where('re_features_option_groups.name', $string)
            ->where('re_features.name', $option_name)
            ->get();

        //dd(DB::getQueryLog());
        if ($features_subgrp->isEmpty()) {
            return null;
        } else {
            //echo '<pre>';print_r($company[0]->id);
            return $features_subgrp[0]->id;
        }
    }
    public function getCurrencyIDByName($currency)
    {
        $currency_id = Currency::where('title', $currency)->first();
        return $currency_id->id;
    }
    public function getContactIdByName($company)
    {
        DB::enableQueryLog();
        $company = CrmContacts::where('company_name', $company)->orWhereRaw("CONCAT(`first_name`, ' ', `last_name`) LIKE ?", ['%' . $company . '%'])->get();
        if ($company->isEmpty()) {
            return null;
        } else {
            //echo '<pre>';print_r($company[0]->id);
            return $company[0]->id;
        }
        // dd(DB::getQueryLog());

    }
    public function getDefaultImage($name)
    {
        $image = DB::table('media_files')
            ->where('name', $name)
            ->first();

        return $image->url;
    }
    public function getPDFfromHTML(Request $request)
    {

        $doc_type   = $request->doc_type;
        //        print_r($request->letterhead);
        //        exit;
        $letterhead = $request->letterhead;
        $location = $request->location;
        $content_first_page = $request->data;
        $content_second_page = $request->data_second;
        $salutation = $request->salutation;
        $heading = $request->heading;

        $property_id = $request->property_id;
        $property = Property::where('id', $property_id)->with('currency', 'city', 'category')->first();


        $rent = $request->rent;
        $compensation = $request->compensation;
        $withdrawal = $request->withdrawal;
        $rent = $request->rent;
        $agreement = $request->agreement;
        $binding = $request->binding;
        $disclaimer = $request->disclaimer;
        $right_to_rent = $request->right_to_rent;

        if ($doc_type == 'Listing Agreement Letter(Exclusive)' && $letterhead == 'Letterhead RR') {
            $view = "properties.License-Agreement_first_page";
            $image = 'https://ramsay-assets.s3-us-west-2.amazonaws.com/letterheads/RamsayRealEstate_Logo_FC.png';
            $footer = 'https://ramsay-assets.s3-us-west-2.amazonaws.com/letterheads/RR+letterhead+Footer.png';
            $color = '#145388';
        } else if ($doc_type == 'Listing Agreement Letter(Exclusive)' && $letterhead == 'Letterhead RPS') {
            $view = "properties.License-Agreement_first_page";
            $image = 'https://ramsay-assets.s3-us-west-2.amazonaws.com/letterheads/RPS+Logo.png';
            $footer = 'https://ramsay-assets.s3-us-west-2.amazonaws.com/letterheads/Letterhead-footer.png';
            $color = '#006514';
        } else if ($doc_type == 'Listing Agreement Letter(Exclusive)' && $letterhead == 'Letterhead GAR') {
            $view = "properties.License-Agreement_first_page";
            $image = '';
            $color = '';
            $footer = '';
        } else if ($doc_type == 'Listing Agreement Letter(Non Exclusive) new' && $letterhead == 'Letterhead RPS') {
            $view = "properties.License-Agreement_non_exclusive";
            $image = 'https://ramsay-assets.s3-us-west-2.amazonaws.com/letterheads/RPS+Logo.png';
            $footer = 'https://ramsay-assets.s3-us-west-2.amazonaws.com/letterheads/Letterhead-footer.png';

            $color = '#006514';
        } else if ($doc_type == 'Listing Agreement Letter(Non Exclusive) new' && $letterhead == 'Letterhead RR') {
            $view = "properties.License-Agreement_non_exclusive";
            $image = 'https://ramsay-assets.s3-us-west-2.amazonaws.com/letterheads/RamsayRealEstate_Logo_FC.png';
            $footer = 'https://ramsay-assets.s3-us-west-2.amazonaws.com/letterheads/RR+letterhead+Footer.png';
            $color = '#145388';
        } else if ($doc_type == 'Listing Agreement Letter(Non Exclusive) new' && $letterhead == 'Letterhead GAR') {
            $view = "properties.License-Agreement_non_exclusive";
            $image = '';
            $color = '';
            $footer = '';
        } else if ($doc_type == 'Rental Agreement(Exclusive)' && $letterhead == 'Letterhead RR') {
            $view = "properties.rental_agreement";
            $image = 'https://ramsay-assets.s3-us-west-2.amazonaws.com/letterheads/RamsayRealEstate_Logo_FC.png';
            $footer = 'https://ramsay-assets.s3-us-west-2.amazonaws.com/letterheads/RR+letterhead+Footer.png';
            $color = '#145388';
        } else if ($doc_type == 'Rental Agreement(Exclusive)' && $letterhead == 'Letterhead RPS') {
            $view = "properties.rental_agreement";
            $image = 'https://ramsay-assets.s3-us-west-2.amazonaws.com/letterheads/RPS+Logo.png';
            $footer = 'https://ramsay-assets.s3-us-west-2.amazonaws.com/letterheads/Letterhead-footer.png';

            $color = '#006514';
        } else if ($doc_type == 'Rental Agreement(Exclusive)' && $letterhead == 'Letterhead GAR') {
            $view = "properties.rental_agreement";
            $image = '';
            $color = '';
            $footer = '';
        } else if ($doc_type == 'Rental Agreement(Non Exclusive)' && $letterhead == 'Letterhead RR') {
            $view = "properties.rental_agreement_non_exclusive";
            $image = 'https://ramsay-assets.s3-us-west-2.amazonaws.com/letterheads/RamsayRealEstate_Logo_FC.png';
            $footer = 'https://ramsay-assets.s3-us-west-2.amazonaws.com/letterheads/RR+letterhead+Footer.png';
            $color = '#145388';
        } else if ($doc_type == 'Rental Agreement(Non Exclusive)' && $letterhead == 'Letterhead RPS') {
            $view = "properties.rental_agreement_non_exclusive";
            $image = 'https://ramsay-assets.s3-us-west-2.amazonaws.com/letterheads/RPS+Logo.png';
            $footer = 'https://ramsay-assets.s3-us-west-2.amazonaws.com/letterheads/Letterhead-footer.png';

            $color = '#006514';
        } else if ($doc_type == 'Rental Agreement(Non Exclusive)' && $letterhead == 'Letterhead GAR') {
            $view = "properties.rental_agreement_non_exclusive";
            $image = '';
            $color = '';
            $footer = '';
        } else if ($doc_type == 'Offer and Acceptance' && $letterhead == 'Letterhead GAR') {
            $view = "properties.offer_acceptance";
            $image = '';
            $color = '';
            $footer = '';
        } else if ($doc_type == 'Offer and Acceptance' && $letterhead == 'Letterhead RR') {
            $view = "properties.offer_acceptance";
            $footer = 'https://ramsay-assets.s3-us-west-2.amazonaws.com/letterheads/RR+letterhead+Footer.png';
            $image = 'https://ramsay-assets.s3-us-west-2.amazonaws.com/letterheads/RamsayRealEstate_Logo_FC.png';
            $color = '#145388';
        } else if ($doc_type == 'Offer and Acceptance' && $letterhead == 'Letterhead RPS') {
            $view = "properties.offer_acceptance";
            $image = 'https://ramsay-assets.s3-us-west-2.amazonaws.com/letterheads/RPS+Logo.png';
            $footer = 'https://ramsay-assets.s3-us-west-2.amazonaws.com/letterheads/Letterhead-footer.png';
            $color = '#006514';
        }


        $pdf = App::make('dompdf.wrapper');
        $random_string = $this->getRandomString(5);
        $file_name = $random_string . '_' . str_replace(' ', '_', $doc_type) . '_' . date('Y-m-d');
        $pdf->loadView(($view), compact('image', 'footer', 'color', 'location', 'content_first_page', 'salutation', 'heading', 'content_second_page', 'rent', 'disclaimer', 'agreement', 'binding', 'withdrawal', 'compensation', 'right_to_rent', 'letterhead'))
            ->setOptions(['dpi' => 100, 'defaultFont' => 'ipag', 'isRemoteEnabled' => true])
            ->setPaper('A4', 'portrait');
        //return $pdf->stream();
        $path           =  Storage::disk('s3')->put('properties/contract-documents/' . $file_name, $pdf->output(), 'public');
        $path           =  Storage::url('properties/contract-documents/' . $file_name);
        if ($path != '') {

            $files              = new PropertyFiles;
            $files->property_id = $property_id;
            $files->file_name   = $path;
            $files->file_type   = 'PDF';
            $files->doc_name    = $doc_type;
            $files->save();
            return Redirect::to($path);
        } else {
            return Redirect::back()->withErrors(['Error in Generating Documents']);
        }
    }
    public function Management(Request $request)
    {

        $transfer_types = TransferTypes::all();
        $data           = Property::findOrFail($request->id);
        $transactions   = PropertyTransactions::where('property_id', $request->id)->with('related')->get();
        $transactions_debit    = PropertyTransactions::where('property_id', $request->id)->with('related')->sum('debit');
        $transactions_credit   = PropertyTransactions::where('property_id', $request->id)->with('related')->sum('credit');
        $transactions_balance  = PropertyTransactions::where('property_id', $request->id)->with('related')->sum('balance');
        //echo '<pre>'; print_r($transactions);
        //  exit;
        return view('properties.property_management', compact('data', 'transfer_types', 'transactions', 'transactions_debit', 'transactions_credit', 'transactions_balance'));
    }
    public function TransferTypes()
    {
        return view('properties.transfer_types_list');
    }
    public function TransferTypesCreate()
    {
        $transfer_types = PropertyTransactions::with('related')->get();

        return view('properties.transfer_types', compact('transfer_types'));
    }
    public function saveTransferTypes(Request $request)
    {
        $request->validate([
            'value_type'          => 'required',
            'type'                => 'required',
            'name'                => 'required|unique:transfer_types',

        ]);
        $transfer_types                       = new TransferTypes;
        $transfer_types->name                 = $request->input('name');
        $transfer_types->default_account_text = $request->input('default_account_text');
        $transfer_types->value_type           = $request->input('value_type');
        $transfer_types->type                 = $request->input('type');
        $transfer_types->relates_to           = $request->input('relates_to');
        $transfer_types->identify_relation_by = $request->input('identify_relation_by');
        $transfer_types->formula              = $request->input('formula_to_apply');
        $transfer_types->value                = $request->input('value');
        $transfer_types->save();
        if ($transfer_types->id > 0) {
            return Redirect::back()->withSuccess(['Successfully Created ']);
        } else {
            return Redirect::back()->withErrors(['Error in Creating ! Try Again']);
        }
    }
    public function TransferTypesDatatable()
    {
        $data = TransferTypes::latest()->with('relates')->get();
        return \Datatables::of($data)
            ->addIndexColumn()

            ->addColumn('action', function ($row) {
                $btn = '<a href="/properties/transfer-types/' . $row->id . '/edit" class="btn btn-icon edit" title="Edit User"><i class="fas simple-icon-note"></i></a>';
                return $btn;
            })

            ->rawColumns(['action'])
            ->make(true);
    }
    public function getTransactionType(Request $request)
    {
        $id = $request->input('type');
        $types   =  TransferTypes::where('id', $id)->with('relates')->first();
        //print_r($contacts);
        $json = array(
            'data' => $types
        );
        $json['success'] = true;
        echo json_encode($json);
    }
    public function savePropertyTransactions(Request $request)
    {
        $request->validate([
            'type'          => 'required',
            'date'          => 'required',
            'account'       => 'required',
            'amount'       => 'required',
            'credit'       => 'required',
            'debit'       => 'required',
            'balance'       => 'required',
        ]);
        $save_transaction          = new PropertyTransactions;
        $save_transaction->type    = $request->input('type');
        $getvalue                  = $this->getCreditOrDebit($save_transaction->type);
        $save_transaction->credit = $request->input('credit');
        $save_transaction->debit = $request->input('debit');
        $save_transaction->balance = $request->input('balance');

        //        if($getvalue=='debit')
        //       {
        //           $save_transaction->debit = $request->input('amount');
        //           $save_transaction->credit = 0;
        //           $save_transaction->balance =0-$request->input('amount');
        //       }
        //       else
        //       {
        //          $save_transaction->credit = $request->input('amount');
        //           $save_transaction->debit = 0;
        //           $save_transaction->balance = $request->input('amount');
        //       }
        $save_transaction->account = $request->input('account');
        $save_transaction->date    = $request->input('date');
        $save_transaction->notes   = $request->input('notes');
        $save_transaction->property_id = $request->input('property_id');
        $save_transaction->save();
        if ($save_transaction->id > 0) {
            return Redirect::back()->withSuccess(['Successfully updated ']);
        } else {
            return Redirect::back()->withErrors(['Error in Updating ! Try Again']);
        }
    }
    public function getCreditOrDebit($id)
    {
        $types   =  TransferTypes::where('id', $id)->first();
        return  $types->type;
    }
    public function PropertyAccountStatement(Request $request)
    {
        $property_data         = Property::where('id', $request->id)->with('contact')->first();
        $transactions          = PropertyTransactions::where('property_id', $request->id)->orderBy('date', 'ASC')->with('related')->get();
        $transactions_debit    = PropertyTransactions::where('property_id', $request->id)->with('related')->sum('debit');
        $transactions_credit   = PropertyTransactions::where('property_id', $request->id)->with('related')->sum('credit');
        $transactions_balance  = PropertyTransactions::where('property_id', $request->id)->with('related')->sum('balance');
        $first_record          = PropertyTransactions::where('property_id', $request->id)->orderBy('date', 'ASC')->with('related')->first();
        $view = "properties.statement_acount";
        $pdf  = App::make('dompdf.wrapper');
        $pdf->loadView($view, compact('transactions', 'property_data', 'transactions_debit', 'transactions_credit', 'transactions_balance', 'first_record'))
            ->setOptions(['dpi' => 100, 'defaultFont' => 'ipag', 'isRemoteEnabled' => true])
            ->setPaper('A4', 'landscape');
        return $pdf->stream();
    }
    public function DeleteTransactionRecord($id)
    {
        $delete_records =  DB::table('re_p_transactions')->where('id', $id)->delete();

        return Redirect::back()->withSuccess(['Successfully Deleted this Record ']);
    }
    public function UpdateTransactionRecord(Request $request)
    {

        $update = array(
            'account' => $request->input('account'),
            'notes' => $request->input('notes'),
            'debit' => empty($request->input('debit')) ? 0 : (int)$this->replaceComma($request->input('debit')),
            'credit' => empty($request->input('credit')) ? 0 : (int)$this->replaceComma($request->input('credit')),
            'balance' => empty($request->input('balance')) ? 0 : (int)$this->replaceComma($request->input('balance')),
            'date' => $request->input('date')
        );
        $affectedRows = PropertyTransactions::where('id', $request->input('id'))->update($update);
        return Redirect::back()->withSuccess(['Successfully Updated this Record ']);
    }
    public function EditTransferTypes($id)
    {
        $types   =  TransferTypes::where('id', $id)->first();
        $transfer_types = PropertyTransactions::with('related')->get();

        return view('properties.edit-transfer-types', compact('transfer_types', 'types'));
    }
    public function UpdateTransferTypes(Request $request)
    {

        $update = array(
            'name' => $request->input('name'), 'default_account_text' => $request->input('default_account_text'), 'value_type' => $request->input('value_type'), 'relates_to' => $request->input('relates_to'), 'type' => $request->input('type'), 'identify_relation_by' => $request->input('identify_relation_by'),
            'formula' => $request->input('formula_to_apply'), 'value' => $request->input('value')
        );

        $affectedRows = TransferTypes::where('id', $request->input('id'))->update($update);
        if ($affectedRows) {
            return Redirect::back()->withSuccess(['Successfully Updated ']);
        } else {
            return Redirect::back()->withErrors(['Error in Updating ! Try Again']);
        }
    }
    public function search(Request $request)
    {
        $search_data = CrmContacts::search($request->get('q'))->limit(5)->get();

        $response = array();
        foreach ($search_data as $data) {

            $text = $data->first_name . " " . $data->last_name;

            if (trim($data->company_name) != '') {
                $text = $text . ' (' . $data->company_name . ' )';
            }

            $response[] = array(
                "id" => $data->id,
                "text" => $text
            );
        }

        return $response;
    }
    public function getStatusById($name)
    {
        print_r($name);
        DB::enableQueryLog();
        $status = Status::where('name', trim($name))->where('active_yn', 1)->get();
        //dd(DB::getQueryLog());
        //echo '<pre>';print_r($company[0]->id);
        return $status[0]->id;
    }
    public function getNameByStatusId($id)
    {
        DB::enableQueryLog();
        $status = Status::where('id', $id)->where('active_yn', 1)->get();
        if ($status->isEmpty()) {
            return null;
        } else {
            //echo '<pre>';print_r($company[0]->id);
            return $status[0]->name;
        }
    }
    public function findParishIdByName($name)
    {
        DB::enableQueryLog();
        $string = str_replace(' ', '', $name);

        $cities = City::where('name', trim($name))->get();
        //dd(DB::getQueryLog());
        if ($cities->isEmpty()) {
            return null;
        } else {
            //echo '<pre>';print_r($company[0]->id);
            return $cities[0]->id;
        }
    }
    public function ImageUploadFromLink1()
    {
        $property_temp = PropertyTemp::where('link', NULL)->get();

        foreach ($property_temp as $temp) {
            if (strlen($temp->website_page) > 2) {
                $a = new \SimpleXMLElement($temp->website_page);
                $array = array('link' => $a['href']);
                $affectedRows       = PropertyTemp::where('id', $temp->id)->update($array);
            }
        }
    }
    public function ImageUploadFromLink2()
    {
        ini_set('memory_limit', '-1');

        $property_temp = PropertyTemp::where('link', '!=', '')->where('image_json', NULL)->limit(200)->get();
        foreach ($property_temp as $temp) {
            if (strlen($temp->link) > 2) {
                $images = [];
                $temp->link = str_replace("http://ramsayrealestate", "http://www.ramsayrealestate", $temp->link);
                print_r($temp->link);

                $html = file_get_html($temp->link);
                $es = @$html->find('li.big-slides img');
                if (isset($es)) {
                    foreach ($es as $element) {
                        array_push($images, $element->src);
                    }
                    if (count($images) > 0) {
                        $array = array('image_json' => json_encode($images));
                        $affectedRows       = PropertyTemp::where('id', $temp->id)->update($array);
                    }
                }
            }
        }
    }
    public function ImageUploadFromLink()
    {
        ini_set('memory_limit', '-1');
        set_time_limit(300);

        $property_temp = PropertyTemp::where('image_json', '!=', '')->where('images_s3', NULL)->where('images', NULL)->limit(6)->get();
        foreach ($property_temp as $temp) {

            if (strlen($temp->image_json) > 2) {
                $images_json = json_decode($temp->image_json);
                if (count($images_json) > 0) {
                    $s3_links = [];
                    $s3_links_images = [];
                    foreach ($images_json as $image) {
                        $src  = $image;
                        $name = md5(uniqid());
                        $ext  = pathinfo($src, PATHINFO_EXTENSION);
                        $file_content = file_get_contents($src);
                        $filename = "{$name}.{$ext}";
                        $path1    =  Storage::disk('s3')->put('properties/' . $filename, $file_content, 'public');
                        $path     =   Storage::url('properties/' . $filename);
                        $path_split     = explode("/", $path);
                        $path_split_new = explode(".", $path_split[4]);

                        $file_name1    = ($path_split_new[0] . '-410x270.' . $path_split_new[1]);
                        $img_resized  = Image::make($file_content)->resize(410, 270);

                        $resized_path =  Storage::disk('s3')->put('properties/' . $file_name1, $img_resized->stream(), 'public');
                        $resized_path =  Storage::url('properties/' . $file_name1);
                        //print_r($resized_path);
                        //exit;
                        $imp       = explode("/", $path);
                        $file_name = ($imp[3] . '/' . $imp[4]);
                        array_push($s3_links, $path);
                        array_push($s3_links_images, $file_name);
                    }
                    $data                        = array('images_s3' => json_encode($s3_links), 'images' => json_encode($s3_links_images));
                    $affectedRows                = PropertyTemp::where('id', $temp->id)->update($data);
                }
                // exit();
            }
        }
    }
    public function SortImages()
    {
        $s3_links_images = [];
        $idArray      = explode(",", $_GET['ids']);
        $property_id  = $_GET['property_id'];
        $count = 1;
        foreach ($idArray as $id) {
            $images['image'] = $id;
            $images['order'] = $count++;
            array_push($s3_links_images, $images);
        }

        $data                        = array('image_order' => json_encode($s3_links_images));
        $affectedRows                = Property::where('id', $property_id)->update($data);
        echo '1';
    }
    public function ConvertToValuationCopy1(Request $request)
    {
        DB::enableQueryLog();
        $properties =  DB::table('re_properties')
            ->join('re_property_features', 're_properties.id', '=', 're_property_features.property_id')
            ->select('re_properties.*')
            ->where('re_property_features.feature_id', 4)
            ->get();

        foreach ($properties as $property) {

            if ($property->address_id > 0) {
                $client_address = Address::findOrFail($property->address_id);
                $client_city = $client_address->city_name;
                $client_country = $client_address->country_name;
            } else {
                $client_city = '';
                $client_country = '';
            }

            if ($property->address_id > 0) {
                $property_address = Address::findOrFail($property->address_id);
                $property_house_no = $property_address->house_no;
                $property_apartment_no = $property_address->apartment_no;
                $property_cadastral_no = $property_address->cadastral_no;
                $property_property_no = $property_address->property_no;
                $property_country = $property_address->country_name;
                $property_latitude = $property_address->latitude;
                $property_longitude = $property_address->longitude;
                $property_city = $property_address->city_name;
                $property_parish = $property_address->city_id;
            } else {
                $property_house_no = '';
                $property_apartment_no = '';
                $property_cadastral_no = '';
                $property_property_no = '';
                $property_country = '';
                $property_latitude = '';
                $property_longitude = '';
                $property_city = '';
                $property_parish = '';
            }
            if ($property->crm_contact_id > 0) {
                $clinet_id         = $property->crm_contact_id;
                $client_details    = CrmContacts::findOrFail($property->crm_contact_id);
                $client_first_name = $client_details->first_name;
                $client_last_name  = $client_details->last_name;
                $client_email      = $client_details->email;
                $client_phone      = $client_details->phone;
                $client_company_name = $client_details->company_name;
            } else {
                $clinet_id = '';
                $client_first_name = '';
                $client_last_name = '';
                $client_email = '';
                $client_phone = '';
                $client_company_name = '';
            }
            $clients[] = array(
                'client_first_name' => $client_first_name,
                'client_last_name' => $client_last_name,
                'client_email'     => $client_email,
                'client_phone'     => $client_phone,
                'client_id'        => $clinet_id,
                'client_company_name' => $client_company_name,
                'client_city'    => $client_city,
                'client_country' => $client_country,
            );
            $properties = [];
            $properties = array(
                'property_latitude'  => $property_latitude,
                'property_longitude' => $property_longitude,
                'property_county'    => $property_country,
                'property_no'        => $property_property_no,
                'property_apartment_no' => $property_apartment_no,
                'property_cadastral_no' => $property_cadastral_no,
                'property_house_no' => $property_house_no,
                'property_city' => $property_city,
                'property_parish' => $property_parish
            );


            $valuation                   = new Valuation;
            $valuation->status           = 'completed';
            $valuation->status_id        = 6;
            $valuation->date             = date('Y-m-d');
            $valuation->property         = json_encode($properties);
            $valuation->client           = json_encode($clients);
            $valuation->property_id      = $property->id;
            $valuation->gmap_address     = $property->gmap_address;
            $valuation->title_reference  = $property->name;
            $valuation->category_id      = $property->category_id;
            $s3_links_images2            = [];
            $files = json_decode($property->images_s3);
            foreach ($files as $image) {
                $images['image'] = $image;
                $images['title_id'] = '';
                $images['title'] = '';
                array_push($s3_links_images2, $images);
            }
            // dd($s3_links_images2);
            $valuation->images           = json_encode($s3_links_images2);

            $valuation->save();
            //dd(DB::getQueryLog());
            $valuation_id = $valuation->id;
        }
    }

    public function ConvertToValuationCopy(Request $request)
    {

        $properties = DB::table('re_properties')
            ->join('statuses', 're_properties.status_id', '=', 'statuses.id')
            ->select('re_properties.*')
            ->where('statuses.name', 'Sold')
            ->get();
        //dd(DB::getQueryLog());
        foreach ($properties as $property) {

            $comparables                 = new Comparables;
            $comparables->building_area_ground_floor      = $property->floor_area;
            $comparables->land_net_area_sq_ft             = $property->land_area_net;
            $comparables->sale_price                      = $property->sale_price;
            $comparables->asking_price                    = $property->price;
            $city                                        = City::findOrFail($property->city_id);
            $comparables->parish                     = $city->name;
            $comparables->district                   = '';
            $comparables->master_rm                  = '';
            $comparables->bedroom                    = $property->number_bedroom;
            $comparables->living                     = $property->no_of_living_rooms;
            $comparables->kitchen                    = $property->no_of_kitchens;

            $feature_options =  DB::table('re_features')
                ->join('re_features_option_groups', 're_features.re_feature_option_group_id', '=', 're_features_option_groups.id')
                ->join('re_property_features', 're_features.id', '=', 're_property_features.feature_id')
                ->select('re_features.*')
                ->where('re_features_option_groups.name', 'Condition')
                ->where('re_property_features.property_id', $property->id)
                ->first();

            $comparables->condition                  = @$feature_options->name;
            $comparables->comments                   = $property->additional_info;
            $comparables->property_id                = $property->id;

            $comparables->save();
        }
    }
    public function PropertySelectedPdf(Request $request)
    {
        set_time_limit(500);
        $property_id = $request->property_ids;
        $images = null;
        DB::enableQueryLog();
        $properties    = Property::whereIn('id', $property_id)->with('currency', 'city', 'category', 'address')->get();

        $property_slug = Slug::whereIn('reference_id', $property_id)->where('reference_type', 'Botble\RealEstate\Models\Property')->where('prefix', 'properties')->get();
        // $view   = "properties.property_selected_pdf";
        $view   = "properties.properties_list_pdf";
        $pdf  = App::make('dompdf.wrapper');
        $pdf->loadView($view, compact('properties', 'images', 'property_slug'))
            ->setOptions(['dpi' => 100, 'defaultFont' => 'ipag', 'isRemoteEnabled' => true])
            ->setPaper('A4', 'portrait');
        //  $file_name      = 'property-list_selected'.date('Y-m-d');

        return $pdf->stream();
        //        if($path!='')
        //        {
        //
        //            $files              = new PropertyFiles;
        //            $files->property_id = $property_id;
        //            $files->file_name   = $path;
        //            $files->file_type   = 'PDF';
        //            $files->doc_name    = 'Property Card';
        //            $files->save();
        //            return Redirect::to($path);
        //
        //        }else
        //        {
        //            return Redirect::back()->withError(['Error in Generating Property Card']);
        //        }

    }
}
