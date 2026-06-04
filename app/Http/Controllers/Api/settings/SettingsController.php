<?php

namespace Vanguard\Http\Controllers\Api\settings;
use Illuminate\Http\Request;
use Vanguard\Http\Controllers\Api\ApiController;
use Vanguard\Setting;
use Vanguard\Http\Resources\SettingResource;
use DB;
use Datatables;


/**
 * @package Vanguard\Http\Controllers\Api\Settings
 */
class SettingsController extends ApiController
{
    public function __construct()
    {
        $this->middleware('permission:settings.general');
    }
    /**
     * System settings.
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        return response()->json(Setting::all());
    }
    public function settings($type)
    {
        $user = DB::table('settings')->where('type', $type)->get();
        $resource = SettingResource::collection($user);
        return DataTables::of($resource)
                          ->toJson();
    }
    public function update(Request $request,$key)
    {
        $request->validate([
            'value' => 'required'
        ]);
        $data = $request->only([
           'value', 'type', 'required'
        ]);
        $update   = Setting::where('key', $key)
                  ->update($data);

        return $this->respondWithSuccess();
    }
}
