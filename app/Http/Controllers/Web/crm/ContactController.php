<?php

namespace Vanguard\Http\Controllers\Web\crm;

use DataTables;
use Illuminate\Http\Request;
use Vanguard\Address;
use Vanguard\CrmContacts;
use Vanguard\Http\Requests\CRM\ContactSaveRequest;
use Vanguard\Support\Enum\UserStatus;
use Vanguard\Contact;
use Vanguard\User;
use Vanguard\Country;
use Vanguard\City;
use Vanguard\Role;
use Vanguard\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;
use Vanguard\VContactRelations;
use DB;
use Vanguard\ContactCompanyTemp;
use Vanguard\ContactPersonTemp;
use Redirect;
use Vanguard\Options;



class ContactController extends Controller
{
    public function index(Request $request)
    {
        return view('crm.contact.contact-list');
    }

    public function edit($id)
    {
        $data = VContactRelations::latest()->where('contact_id', $id)->get();
        $contact = CrmContacts::where('id', $id)->first();
        $refered_by = CrmContacts::where('refered_by', $contact->refered_by)->first();
        // echo '<pre>';print_r($contact);exit;
        $appraiser_role = Role::where('name', 'Appraiser')->first();
        // $address = Address::where('id',$contact->address_id)->first();
        return view('crm.contact.contact-add', [
            'appraisers' => User::get()->where('role_id', $appraiser_role->id),
            'counrtries' => Country::get(),
            'cities' => City::get(),
            'contact' => $contact,
            'address' => Address::find($contact->address_id),
            'refered_by' => $refered_by,
            'relations' => $data,

        ]);
    }

    public function create(Request $request)
    {
        $appraiser_role = Role::where('name', 'Appraiser')->first();
        return view('crm.contact.contact-add', [
            'counrtries' => Country::get(),
            'cities' => City::get()
        ]);
    }

    public function delete($id)
    {
        $contact = CrmContacts::find($id);
        if ($contact != null) {
            if ($contact->address_id)
                Address::where('id', $contact->address_id)->delete();
            Contact::where('id', $id)->delete();
        }

        return redirect()->route('crm.contact.contact-list')
            ->withSuccess(__('Deleted Successfully'));
    }


    public function dataTable(Request $request)
    {

        $data = CrmContacts::latest()->get();


        return \Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                $btn = '<a href="/crm/contact-edit/' . $row->id . '" class="btn btn-icon edit" title="Edit User"><i class="fas simple-icon-note edit-icon"></i></a><a href="/crm/contact-relations/' . $row->id . '" class="btn btn-icon edit" title="View Relations"><i class="fas simple-icon-link edit-icon"></i></a><a href="/crm/contact-delete/' . $row->id . '" class="btn btn-icon" title="Delete User" data-method="DELETE" data-confirm-title="Please Confirm" data-confirm-text="Are you sure that you want to delete this user?" data-confirm-delete="Yes, delete him!"><i class="fas simple-icon-trash delete-icon"></i></a>';
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function save(ContactSaveRequest $request)
    {

        DB::enableQueryLog();

        if ($request->input('type') == 'person') {
            $request->validate([
              //  'client_first_name' => 'required',
              //  'client_last_name' => 'required',
              //  'client_job_title' => 'required',
               // 'client_phone' => 'required',
                'client_email' => 'required',

            ]);
        }
        if ($request->input('type') == 'company') {
            $request->validate([
                // 'company_name' => 'required',
               // 'client_phone' => 'required',
               'client_email' => 'required',


            ]);
        }

        if ($request->contactId == 0 && $request->input('type') != 'company') {

            $users = DB::table('crm_contacts')
            ->where(['first_name' => $request->input('client_first_name'), 'last_name' => $request->input('client_last_name')])
            ->count();
        if ($users > 0) {
            return Redirect::back()->withErrors(['The First And Last Name have already been taken ! Try Again']);

        }
        $contact = new CrmContacts();
        } else if($request->contactId != 0 && $request->input('type') != 'company'){

            $contact = CrmContacts::find($request->id);

        }else{

        }
        if($request->input('client_city_id') != 0){

        $city['name'] = City::where('id', $request->input('client_city_id'))->first();
        }
        else{
            $city['name'] = "";
        }
        $address = new Address();
        $address->country_id = $request->input('client_country_id');
        $address->city_id = $request->input('client_city_id');
        $address->city_name = $city['name'];
        $address->line1 = $request->input('formatted_address');
        $address->line2 = $request->input('client_region');

        $address->save();

        if($request->input('company_id') != 0){
            $company = CrmContacts::where('id', $request->input('company_id'))->first();
            $company_name = $company->company_name;

        }else if($request->input('company') != ""){
            $company_name = $request->input('company');

        }
        else{
            $company_name = " ";

        }

        $contacts = CrmContacts::updateOrCreate
        (
            ['id' => $request->input('contactId')],
            ['company_id' => $request->input('company_id'),
            'company_name' => $company_name,
                'first_name' => $request->input('client_first_name'),
                'last_name' => $request->input('client_last_name'),
                'phone' => $request->input('client_phone'),
                'address_id' => $address->id,
                'job_title' => $request->input('client_job_title'),
                'skype' => $request->input('client_skype'),
                'description' => $request->input('client_description'),
                'refered_by' => $request->input('client_refer_id'),
                'type' => $request->input('type'),
                'status' => UserStatus::ACTIVE,
                'email' => $request->input('client_email')
            ]
        );
        // dd(DB::getQueryLog());
        return redirect()->route('crm.contact.contact-list')
            ->withSuccess(__('Contact updated successfully with ID #' . $contacts->id));

    }






    //Universal Contact Search

    public function search(Request $request)
    {
        $search_data = CrmContacts::search($request->get('q'))->limit(5)->get();

        $response = array();
        foreach($search_data as $data){
            if($data->first_name!='' || $data->last_name!='' || $data->email!='') {
                $text = $data->first_name . " " . $data->last_name;

                if (trim($data->email) != '') {
                    $text = $text . ' (' . $data->email . ' )';
                }
            }
            $response[] = array(
                "id"=>$data->id,
                "text"=>$text
            );

        }

        return $response;
    }

    public function searchCompany(Request $request){
        DB::enableQueryLog(); // Enable query log

        $search_data = CrmContacts::search($request->get('q'))->where('type','company')->limit(15)->get();
       // dd(DB::getQueryLog()); // Show results of log

        $response = array();
        foreach($search_data as $data){

            if($data->first_name!='' || $data->last_name!='' || $data->company_name!='')
            {
            $text = $data->first_name." ".$data->last_name;

            if(trim($data->company_name)!=''){
                $text =$text.' ('.$data->company_name.')';
            }
            }
            $response[] = array(
                "id"=>$data->id,
                "text"=>$text
            );

        }

        return $response;
    }

    public function contactRelations($id)
    {

        $contact = CrmContacts::find((int) $id);
        return view('crm.contact.contact-relations',['contact' => $contact ]);
    }


    public function dataTableContactRelations($id,Request $request)
    {


        $data = VContactRelations::latest()->where('contact_id',$request->id)->get();


        return \Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                $btn = '<a href="' . $row->url . '" class="btn btn-icon edit" title="View Relation"><i class="fas simple-icon-link edit-icon"></i></a>';
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    function ImportCompanyData()
    {
        $import_data = ContactCompanyTemp::all();
        foreach ($import_data as $data)
        {

            $address                  = new Address;
            $address->place_name      = $data->street;
            $address->country_name    = empty($data->country) ? NULL :$data->country;
            $address->zip_code        = empty($data->zipcode)? NULL:$data->zipcode;
            $address->save();
            $address_id            = empty($address->id) ? 0:$address->id;
            $contact = new CrmContacts;
            $contact->type         = 'company';
            $contact->company_name = $data->company_name;
            $contact->email        = $data->email;
            $contact->phone        = $data->phone;
            $contact->skype        = $data->skype;
            if($data->company_category!='') {
                $contact->category_id = empty($this->getFeatureIDByName('Contacts-Category', $data->company_category))?NULL:$this->getFeatureIDByName('Contacts-Category', $data->company_category);
            }
            $contact->status       = 'active';
            $contact->address_id   = $address_id;
            $contact->company_scoro_id = $data->company_scoro_id;
            $contact->save();


        }
        return Redirect::back()->withSuccess(['Successfully Imported Data']);
    }
    function ImportPersonData()
    {
        $import_data = ContactPersonTemp::all();
        foreach ($import_data as $data)
        {

            $address                  = new Address;
            $address->place_name      = $data->street;
            $address->country_name    = empty($data->country) ? NULL :$data->country;
            $address->zip_code        = empty($data->zipcode)? NULL:$data->zipcode;
            $address->save();
            $address_id            = empty($address->id) ? 0:$address->id;
            $contact = new CrmContacts;
            $contact->type         = 'person';
            $contact->first_name   = $data->person_first_name;
            $contact->last_name   = $data->person_last_name;
            $contact->job_title   = $data->person_position;
            $contact->email        = $data->email;
            $contact->phone        = $data->phone;
            $contact->skype        = $data->skype;
            if($data->person_category!='')
            {
            $contact->category_id  = empty($this->getFeatureIDByName('Contacts-Category',$data->person_category)) ? NULL :$this->getFeatureIDByName('Contacts-Category',$data->person_category);
            }
            $contact->status       = 'active';
            $contact->address_id   = $address_id;
            $contact->company_name = $data->related_company_name;
            $contact->company_scoro_id = $data->person_scoro_id;
            $contact->save();


        }
        return Redirect::back()->withSuccess(['Successfully Imported Data']);
    }
    public function getFeatureIDByName($string,$option_name)

    {
        DB::enableQueryLog();
        $features_subgrp = Options::join('re_features_option_groups', 're_features.re_feature_option_group_id', '=', 're_features_option_groups.id')
            ->select('re_features.id')
            ->where('re_features.status', 'published')
            ->where('re_features.active', 1)
            ->where('re_features_option_groups.name', $string)
            ->where('re_features.name', $option_name)
            ->get();
        if($features_subgrp->isEmpty())
        {
            return null;
        }else
        {
            //echo '<pre>';print_r($company[0]->id);
            return $features_subgrp[0]->id;

        }
        //dd(DB::getQueryLog());

    }
}
