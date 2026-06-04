<?php
namespace Vanguard\Exports;
use Illuminate\Database\Eloquent\Model;

use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\FromView;
use Vanguard\Property;
use Vanguard\Address;
use Vanguard\City;
use Vanguard\Status;
use Vanguard\Category;
use Vanguard\Currency;

use Vanguard\Comparables;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;
use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Contracts\View\View;


class PropertyExport implements FromView
{
    // use Exportable;

    public function view(): View
    {

        $categories        =  Category::where('status', 'published')->get();
        $address           =  City::all();
        $status            =  Status::where('table_name', 're_properties')->where('active_yn', 1)->orderBy('name', 'ASC')->get();
        $data              = Property::query();
        $nextquery = "";
        $sum       = $data->sum('price');
		        $data      = $data->with('currency', 'city', 'category', 'status')->whereIn('status_id', [11,10,17])->where('moderation_status','approved')->orderBy('name', 'ASC')->paginate(1000);
        $property_count   =  $data->total();
        // dd($data);
        return view('properties.property-export', compact('categories', 'property_count', 'address', 'data', 'status', 'sum', 'nextquery'));

    }


}
