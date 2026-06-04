<?php

namespace Vanguard\Http\Controllers\Web\Pages;

use Illuminate\Http\Request;
use Vanguard\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Vanguard\Page;
use Vanguard\Slug;
use Illuminate\Support\Str;


class PageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('pages.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('pages.pages');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function dataTable(Request $request){

        $data = Page::latest()->get();


        return \Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('image',function($row){
                if($row->image!=null)
                {
                    $img = '<img src="'.$row->image.'" alt="'.$row->name.'" width="75">';
                    return $img;
                }
                else
                {
                    return '';
                }


            })
            ->addColumn('published', function($row){
                if($row->status=='published')
                {
                $published = '<button type="button" class="btn btn-primary default mb-1">'.$row->status.'</button>';
                return $published;
                }
                else
                {
                    $published = '<button type="button" class="btn btn-warning default mb-1">Unpublished</button>';
                    return $published;
                }
            })

            ->addColumn('action', function($row){
                $btn = '<a href="/cms/pages/'.$row->id.'/edit" class="btn btn-icon edit" title="Edit User"><i class="fas simple-icon-note"></i></a>
<a href="pages/'.$row->id.'" class="btn btn-icon" title="Delete User" data-method="DELETE" data-confirm-title="Please Confirm" data-confirm-text="Are you sure that you want to change the status?" data-confirm-delete="Yes !"><i class="fas simple-icon-trash"></i></a>';
                return $btn;
            })
            ->rawColumns(['action','image','published'])
            ->make(true);

    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:pages',
            'content' => 'required',
            'seo_title' => 'required',
            'seo_description' => 'required',
        ]);


        $pages                  = new Page;
        $pages->name            = $request->input('name');
        $pages->content         = $request->input('content');
        $pages->decription      = $request->input('description');
        $pages->seo_title       = Str::slug($request->input('seo_title'));
        $pages->seo_description = $request->input('seo_description');
        $pages->status          = 'published';
        $pages->template        = 'default';
        $pages->slug            = Str::slug($request->input('name'));


        if (empty($request->input('is_featured'))) {
            $pages->is_featured = 0;
        } else {
            $pages->is_featured = $request->input('is_featured');
        }
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $path = Storage::disk('s3')->put('pages', $image, 'public');
            $image_path = Storage::disk('s3')->url($path);
            $pages->image = $image_path;
        }
        $pages->save();
        $insert_id = $pages->id;

        if ($insert_id > 0){

        $slug = new Slug;
        $slug->key = Str::slug($request->input('name'));
        $slug->reference_id = $insert_id;
        $slug->reference_type = 'Botble\Page\Models\Page';
        $slug->save();
    }
        return redirect()->route('pages')
            ->withSuccess(__('successfully Added.'));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $page = Page::findOrFail($id);
        return view('pages.edit',compact('page'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request)
    {
        $request->validate([
            'name'          => 'required',
            'content'       => 'required',
            'seo_title'     => 'required',
            'seo_description'=> 'required',
        ]);

        $data = array(
            'name'                => $request->input('name'),
            'content'             => $request->input('content'),
            'decription'          => $request->input('description'),
            'seo_title'           => Str::slug($request->input('seo_title')),
            'seo_description'     => $request->input('seo_description'),
            'slug'                => Str::slug($request->input('name'))

        );

        if(empty($request->input('is_featured')))
        {
            $data['is_featured'] = 0;
        }
        else
        {
            $data['is_featured']  = $request->input('is_featured');
        }
        if($request->hasFile('image')) {
            $image         = $request->file('image');
            $path          =  Storage::disk('s3')->put('pages', $image,'public');
            $data['image'] = Storage::disk('s3')->url($path);
        }
        $id           = $request->input('id');
        $affectedRows = Page::where('id', $id)->update($data);

        return redirect()->route('pages')
            ->withSuccess(__('successfully Updated.'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $page = Page::findOrFail($id);
        if($page->status=="published")
        {
            $data         = array('status'=> 'unpulished');

        }
        else
        {
            $data         = array('status'=> 'published');

        }
        $affectedRows = Page::where('id', $id)->update($data);
        return redirect()->route('pages')
            ->withSuccess(__('successfully Updated.'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
