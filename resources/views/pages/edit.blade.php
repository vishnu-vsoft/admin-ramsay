@extends('layouts.app')

@section('page-title', __('Pages'))
@section('page-heading', __('Create New Page'))

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('roles.index') }}">  {{ __('Pages') }}</a>
    </li>
    <li class="breadcrumb-item active">
        {{ __('Create') }}
    </li>
@stop
<style>
    .panel-default>.panel-heading {
        color: #333;
        background-color: #f5f5f5;
        border-color: #ddd;
    }
    .panel-heading {
        padding: 10px 15px;
        border-bottom: 1px solid transparent;
        border-top-left-radius: 3px;
        border-top-right-radius: 3px;
    }
</style>
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
@section('content')

    <div class="row">
        <div class="col-md-6">
            <h1>{{$page->name}}</h1>
        </div>
        <div class="col-md-6">
            <a href="{{ route('pages') }}" class="btn btn-primary btn-rounded float-right">
                <i class="fas simple-icon-arrow-left-circle mr-2"></i>
                @lang('Back')
            </a>
        </div>
        <div class="col-md-12 separator mb-5"></div>
    </div>

    @include('partials.messages')

    {!! Form::open(['route' => 'pages.update', 'method' => 'PUT', 'id' => 'role-form','enctype'=>'multipart/form-data']) !!}
    <div class="card mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <div class="form-row">
                        <div class="form-group col-md-12">
                            <h5 class="mb-4">Name</h5>
                            <input type="text" name="name" class="form-control" value="{{$page->name}}">
                            <input type="hidden" name="id" class="form-control" value="{{$page->id}}">
                        </div>
                        <div class="form-group col-md-12">
                            <h5 class="mb-4">Description</h5>
                            <textarea  name="description" class="form-control" placeholder="Short Description" rows="4">{{$page->decription}}</textarea>
                        </div>
                        <div class="col-md-12">
                            <h5 class="mb-4">Content</h5>
                            <div class="form-row">
                                <div class="form-group col-md-12">
                                    <textarea name="content" id="editor1">{{$page->content}}</textarea>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="custom-switch custom-switch-secondary mb-2">
                                <h5 class="mb-4">Is featured</h5>
                                <input class="custom-switch-input" id="switch2" type="checkbox" name="is_featured" @if($page->is_featured ==1) checked @endif value="1">
                                <label class="custom-switch-btn" for="switch2"></label>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <h5 class="mb-4"> Upload Image</h5>
                    <div class="form-row">
                        <div class="form-group col-md-12">
                            @if($page->image!=null)
                            <img src="{{$page->image}}" alt="{{$page->name}}"  class="card-img">
                            <br> <br>
                            @endif
                            <input type="file" name="image" id="image">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                    <h5 class="mb-4">Search Engine Optimize</h5>
                    <div class="form-row">
                        <div class="form-group col-md-12">
                            <div class="form-row">
                                <div class="form-group col-md-12">
                                    <input type="text" name="seo_title" class="form-control" placeholder="SEO title" value="{{$page->seo_title}}">
                                </div>
                            </div>
                        </div>
                        <div class="form-group col-md-12">
                            <div class="form-row">
                                <div class="form-group col-md-12">
                                    <textarea name="seo_description" class="form-control" placeholder="SEO Description" rows="4">{{$page->seo_description}}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <button type="submit" class="btn btn-primary mt-5">
        {{ __( 'Save') }}
    </button>

@stop

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>
    <script>

        $('#editor1').summernote({height: 250});
    </script>

@stop
