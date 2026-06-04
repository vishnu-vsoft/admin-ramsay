<?php

namespace Vanguard\Http\Controllers\Web\Options;

use Vanguard\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Vanguard\Options;
use Vanguard\OptionGroups;
use Illuminate\Support\Facades\Log;
use Vanguard\LanguageMeta;

use DB;
use DataTables;


class OptionController extends Controller
{

    public function index()
    {



        return view('options.options');
    }

    public function dataTable(Request $request){

        $data = OptionGroups::latest()->get();


        return \Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('mandatory',function($row){
                if($row->mandatory ==1)
                {
                    return 'Yes';
                }
                else
                {
                    return 'No';
                }


            })
            ->addColumn('multiselect',function($row){
                if($row->multiselect_integer ==1)
                {
                    return 'Yes';
                }
                else
                {
                    return 'No';
                }


            })
            ->addColumn('action', function($row){
                $btn = '<a href="/cms/option-groups/'.$row->id.'/edit" class="btn btn-icon edit" title="Edit User"><i class="fas simple-icon-note"></i></a>';
                return $btn;
            })
            ->rawColumns(['action','mandatory','multiselect'])
            ->make(true);

    }
    public function create()
    {
       $tables  = \DB::connection()->getDoctrineSchemaManager()->listTableNames();
       $options = Options::all();

        return view('options.add-options',compact('tables','options'));
    }

    public function store(Request $request)
    {

        $request->validate([
            'name'          => 'required|unique:re_features_option_groups',
        ]);
        $options_groups                      = new OptionGroups;
        $options_groups->name                = $request->input('name');
        $options_groups->table_name1         = $request->input('table1');
        $options_groups->table_name2         = $request->input('table2');
        $options_groups->multiselect_integer = $request->input('multiselect');
        $options_groups->mandatory           = $request->input('mandatory');
        $options_groups->type                = $request->input('type');
        $options_groups->is_main_group       = $request->input('main_group');
        $options_groups->save();
        $insert_id = $options_groups->id;


        $values      = $request->input('value');
        $order       = $request->input('order');
        $active      = $request->input('is_active');
        $parent_id   = $request->input('parent_id');
        $is_text     = $request->input('is_text');
        $show_website= $request->input('show_website');

        if($insert_id > 0)
        {
            if(isset($values) && count($values))
            {
                $count = count($values);
                for($i=0; $i<$count;$i++)
                {
                    $options                    = new Options;
                    $options->name              = $values[$i];
                    $options->order             = $order[$i];
                    $options->active            = $active[$i];
                    $options->parent_id         = $parent_id[$i];
                    $options->is_text           = $is_text[$i];
                    $options->re_feature_option_group_id   = $insert_id;
                    $options->show_website                 = $show_website[$i];
                    $options->save();

                    if($options->id > 0)
                    {
                        $language_meta               = new LanguageMeta;
                        $language_meta->reference_id = $options->id;
                        $language_meta->lang_meta_code = 'en_US';
                        $language_meta->reference_type = 'Botble\RealEstate\Models\Feature';
                        $language_meta->lang_meta_origin = md5($this->getRandomString(10).$insert_id);
                        $language_meta->save();
                    }

                }
            }


        }
        return redirect()->route('options')
            ->withSuccess(__(' successfully Added.'));
    }
    public function show($id)
    {
        $option_groups = OptionGroups::findOrFail($id);
        $tables  = \DB::connection()->getDoctrineSchemaManager()->listTableNames();
        $options       = Options::all();
        $edit_options  = Options::where('re_feature_option_group_id', $id)->get();
        return view('options.edit-options',compact('option_groups','options','tables','edit_options'));
    }
    public function edit(Request $request)
    {


        $data = array(
            'name'                => $request->input('name'),
            'table_name1'         => $request->input('table1'),
            'table_name2'         => $request->input('table2'),
            'multiselect_integer' => $request->input('multiselect'),
            'mandatory'     => $request->input('mandatory'),
            'type'          => $request->input('type'),
            'is_main_group' => $request->input('main_group')

        );
        $id = $request->input('option_group_id');
        $affectedRows = OptionGroups::where('id', $id)->update($data);

        $values = $request->input('value');
        $order = $request->input('order');
        $active = $request->input('is_active');
        $parent_id = $request->input('parent_id');
        $is_text   = $request->input('is_text');
        $show_website= $request->input('show_website');

            if (isset($values) && count($values) > 0) {
                $count= count($values);
                for ($i = 0; $i < $count; $i++) {
                    $options = new Options;
                    $options->name             = $values[$i];
                    $options->order             = $order[$i];
                    $options->active            = $active[$i];
                    $options->parent_id         = is_numeric( $parent_id[$i])?  $parent_id[$i]:0;
                    $options->is_text         = $is_text[$i];
                    $options->re_feature_option_group_id = $id;
                    $options->show_website                 = $show_website[$i];
                    $options->save();
                }
            }

            Log::info("source =". $request->input('value_edit')[0]);

        $value_edit = $request->input('value_edit');
        $order_edit = $request->input('order_edit');
        $is_active_edit = $request->input('is_active_edit');
        $parent_edit_id =$request->input('parent_edit_id');
        $option_id = $request->input('option_id');
        $is_text = $request->input('is_text_edit');
        $show_website_edit = $request->input('show_website_edit');

        if(isset($value_edit) && count($value_edit) > 0)
        {
        for ($j = 0; $j < count($value_edit); $j++) {
            Options::where('id', $option_id[$j])
                ->update([
                    'name' => $value_edit[$j],
                    'order' => $order_edit[$j],
                    'active' => $is_active_edit[$j],
                    'parent_id' =>is_numeric( $parent_edit_id[$j])?  $parent_edit_id[$j]:0,
                    'is_text' => $is_text[$j],
                    're_feature_option_group_id' => $id,
                    'show_website' => $show_website_edit[$j]

                ]);
        }

       }
        return redirect()->route('options-list')
            ->withSuccess(__(' successfully Updated.'));
    }
    function getRandomString($n) {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $randomString = '';

        for ($i = 0; $i < $n; $i++) {
            $index = rand(0, strlen($characters) - 1);
            $randomString .= $characters[$index];
        }

        return $randomString;
    }

}
