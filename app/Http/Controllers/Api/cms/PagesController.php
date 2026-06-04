<?php
/**
 * Author:              Soumya
 * Created at:          8/24/2020 06:56 PM
 * Purpose:             Pages CRUD
 */
namespace Vanguard\Http\Controllers\Api\cms;
use Vanguard\Http\Controllers\Api\ApiController;
use Vanguard\Page;
use Vanguard\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Vanguard\Http\Resources\PageResource;
use Datatables;
use Illuminate\Support\Facades\Storage;
use DB;



class PagesController extends ApiController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $pages    = Page::all();
        $resource = PageResource::collection($pages);
        return DataTables::of($resource)
            ->removeColumn('seo_description')
            ->removeColumn('seo_title')
            ->removeColumn('slug')
            ->removeColumn('is_featured')
            ->toJson();
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return PageResource
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'status' => 'required',
            'content' => 'required',
            'decription'=> 'required',
            'seo_title'=> 'required',
            'seo_description'=> 'required',
            'slug'=> 'required|unique:pages',
        ]);
        $data = $request->only([
            'name', 'content', 'status', 'decription', 'seo_title',
            'seo_description', 'slug', 'is_featured'
        ]);
        if($request->hasFile('image')) {
            $image = $request->file('image');
            $path =  Storage::disk('s3')->put('pages', $image,'public');
            $data += [
                'image' => Storage::disk('s3')->url($path)
            ];

        }


        $page = Page::create($data);
        return new PageResource($page);


    }

    /**
     * Display the specified resource.
     *
     * @param  \Vanguard\Page  $page
     * @return PageResource
     */
    public function show($id)
    {
        $page = Page::findOrFail($id);
        return new PageResource($page);

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \Vanguard\Page  $page
     * @return \Illuminate\Http\Response
     */
    public function edit(Page $page)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Vanguard\Page  $page
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request,$id)
    {
        $request->validate([
            'name' => 'required'
        ]);
        $data = $request->only([
            'name', 'content', 'status', 'decription', 'seo_title',
            'seo_description', 'slug', 'is_featured'
        ]);
        if($request->hasFile('image')) {
            $image = $request->file('image');
            $path =  Storage::disk('s3')->put('pages', $image,'public');
            $data += [
                'image' => Storage::disk('s3')->url($path)
            ];

        }

        $page   = Page::where('id', $id)
                ->update($data);

        return $this->respondWithSuccess();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \Vanguard\Page $page
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        $page = Page::find($id);
        $page->delete();

        return $this->respondWithSuccess();
    }
}
