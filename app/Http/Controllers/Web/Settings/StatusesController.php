<?php

namespace Vanguard\Http\Controllers\Web\Settings;

use Illuminate\Http\Request;
use Vanguard\Http\Controllers\Controller;
use Vanguard\Status;
use DataTables;
use Illuminate\Support\Str;


class StatusesController extends Controller
{
    //

    public function index(){

        $data = Status::latest()->where('active_yn',1)->get();
        
        return view('settings.statuses.list',compact('data'));

    }

    public function dataTable(Request $request){

        $data = Status::latest()->where('active_yn',1)->get();


        return \Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('name', function($row){
                $btn = '<span class="badge badge-lg '.$row->class_name.'">'.$row->name.'</span>';
                return $btn;
            })
            ->addColumn('action', function($row){
                $btn = '<a href="/settings/statuses/'.$row->id.'/edit" class="btn btn-icon edit" title="Edit User"><i class="fas simple-icon-note"></i></a>';
                return $btn;
            })
            ->rawColumns(['action','name'])
            ->make(true);

    }

    public function create(){

        return view('settings.statuses.form',[
            'edit' => false,
            'tables' => \DB::connection()->getDoctrineSchemaManager()->listTableNames()
        ]);


    }
    public function show($id)
    {
        return view('settings.statuses.statuses-edit',[
            'data'   =>  Status::findOrFail($id),
            'tables' => \DB::connection()->getDoctrineSchemaManager()->listTableNames()
        ]);
    }
    public function store(Request $request)
    {

        $request->validate([
            'name'             => 'required',
            'class_name'       => 'required',
            'type'             => 'required'
        ]);

        $status              = new Status;
        $status->name        =$request->input('name');
        $status->description = $request->input('description');
        $status->table_name  = $request->input('table_name');
        $status->class_name  = $request->input('class_name');
        $status->status_type  = $request->input('type');
        $status->order        = $request->input('order');
        $status->active_yn    = 1;
        $status->save();

        return redirect()->route('settings.statuses')
            ->withSuccess(__(' Successfully Created.'));
    }
    public function edit(Request $request)
    {
        $data = array(
            'name'        => $request->input('name'),
            'description' => $request->input('description'),
            'class_name'  => $request->input('class_name'),
            'order'       => $request->input('order')
        );
        $id = $request->input('id');
        $affectedRows = Status::where('id', $id)->update($data);
        return redirect()->route('settings.statuses')
            ->withSuccess(__(' Successfully Updated.'));
    }
    public function destroy($id)
    {
        $data = array(

            'active_yn'       => 0
        );

        $affectedRows = Status::where('id', $id)->update($data);
        return redirect()->route('settings.statuses')
            ->withSuccess(__(' Successfully Updated.'));

    }


}

