<?php

namespace Vanguard\Http\Controllers\Web;

use Illuminate\Contracts\View\Factory;
use Illuminate\View\View;
use Vanguard\Http\Controllers\Controller;

class DashboardController extends Controller
{
    /**
     * Displays the application dashboard.
     *
     * @return Factory|View
     */
    public function index()
    {
        return view('dashboard.index');
    }

    public function getCount($table){
        if($table=='re_properties')
        {
            return   $count = \DB::table($table)->count();

        }else
        {
            return   $count = \DB::table($table)->where('status_id','<>',3)->count();

        }

    }
}
