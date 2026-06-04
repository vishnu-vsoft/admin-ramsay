<?php

namespace Vanguard\Http\Controllers\Web\Settings;

use Illuminate\Http\Request;
use Vanguard\Http\Controllers\Controller;
use Vanguard\Setting;
use DB;
use Redirect;


class SettingsController extends Controller
{
    public function index()
    {
        $general = Setting::where('type','GENERAL')->get();
        $website = Setting::where('type','WEBSITE')->get();
        $currencies = DB::table('currencies')->get();
        return view('settings.settings',compact('general','website','currencies'));
    }
    public function update(Request $request)
    {
      $id            = $request->id;
      $value         = $request->value;
      $key           = $request->key;
      $newkey        = $request->newkey;
      $required      = empty($request->required) ? 0: 1;
      $data          = array('value'=>$value,'required'=>$required);
      $affectedRows  = Setting::where('id', $id)->update($data);
      return Redirect::back()->withSuccess(['successfully Updated ']);

    }
    public function updateExchangeRates(Request $request)
    {
      $id              = $request->id;
      $title           = $request->title;
      $value           = $request->value;
      $newvalue        = str_replace(',', '', $request->newvalue);
      if($newvalue!=null && $newvalue!='0') 
      {
       DB::table('currencies')->where('id',$id)->update(['exchange_rate'=>$newvalue]);
       return Redirect::back()->withSuccess(['successfully Updated ']);
      }
    }
}
