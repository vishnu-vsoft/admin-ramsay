<?php

namespace Vanguard\Http\Controllers\web\crm;

use Illuminate\Http\Request;
use Vanguard\Http\Controllers\Controller;
use Vanguard\Property;

class PipelineController extends Controller
{
    public function index(Request $request)
    {
        return view('crm.pipeline');
    }

    public function pipelineData(){

        //,"name","location","price"
        $properties             =   Property::whereNotNull('sales_status')->with('currency')->get();
        $sale_commission_sum    =   Property::whereNotNull('sales_status')->with('currency')->sum('sale_commission');
        $properties_with_status =   count($properties);

        $data = new \stdClass();
        $data->config = new \stdClass();
        $data->config->maxid = $properties_with_status+1;
        $data->cards = [];
        $data->count               =  $properties_with_status;
        $data->sum_commission_sale =  number_format(round(($sale_commission_sum)));
        for ($i=0;$i<$properties_with_status;$i++){
            $data->cards[$i]["title"]           = $properties[$i]->name;
            $data->cards[$i]["description"]     = $properties[$i]->location;
            $data->cards[$i]["position"]        = $properties[$i]->sales_status;
            $data->cards[$i]["price"]           = number_format($properties[$i]->price);
            $data->cards[$i]["id"]              = (int)$properties[$i]->id;
            $data->cards[$i]["sale_price"]      = number_format($properties[$i]->sale_price);
            $data->cards[$i]["sale_commission"] = number_format($properties[$i]->sale_commission);
            $data->cards[$i]["currency"]        =  $properties[$i]->currency->title;

        }


        return response()->json($data);
    }

    public function pipelineUpdate(Request $request){

        $property = Property::findorfail((int)$request->id);
        $property->sales_status = (string)$request->sales_status;
        $property->update();

        return $property;
    }


}
