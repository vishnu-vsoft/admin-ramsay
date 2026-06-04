<?php

namespace Vanguard\Http\Controllers\Web\Valuations;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Vanguard\Http\Controllers\Controller;
use Vanguard\Imports\ComparableBuildingImport;
use Vanguard\Imports\ComparableNormalLandImport;
use Redirect;

class ComparablesController extends Controller
{
    //

    public function index()
    {

        return view('valuations.comparables.form');

    }

    public function houseSalesUpload(Request $request){


        \Excel::import(new ComparableBuildingImport(),request()->file('file'));

        return Redirect::back()->withSuccess(['SuccessFully Updated Data']);    }
    public function importNormalLandData(Request $request)
    {


        \Excel::import(new ComparableNormalLandImport(),request()->file('file'));

        return Redirect::back()->withSuccess(['SuccessFully Updated Data']);

    }
}
