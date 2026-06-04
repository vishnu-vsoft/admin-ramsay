@extends('layouts.app')

@section('page-title', __('Comparables Upload' ))
@section('page-heading', __('Users'))

@section('breadcrumbs')
    <li class="breadcrumb-item active">
        @lang('Users')
    </li>
@stop



@section('content')

    <div class="row">
        <div class="col-md-6">
            <h1>Comparables Upload</h1>

        </div>
        <div class="col-md-6">
            <a href="{{ route('valuations.comparables') }}" class="btn btn-primary btn-rounded float-right">
                <i class="simple-icon-arrow-left"></i>
                @lang('Back')
            </a>
        </div>
    </div>
    <div class="col-md-12 separator mb-5"></div>



    @include('partials.messages')


    <div class="row">
        <div class="col-md-6  mb-4">
            {!! Form::open(['route' => 'valuations.comparables.normal_land', 'id' => 'convert_to_valuation', 'files' => true ]) !!}
        <div class="card">
            <h6 class="card-header">
               Normal Land
            </h6>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <input type="file" name="file" class="form-control" required>
                            <br>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <button type="submit" class="btn btn-primary">
                            Upload  Data
                        </button>
                    </div>
                    <a href="https://ramsay-assets.s3-us-west-2.amazonaws.com/Excel+comparables++samples+/Land.xlsx" target="_blank"><i class="fas iconsminds-files" style="font-size: 15px;color:blue"></i> Download Sample </a>
                </div>
            </div>
        </div>
            {!! Form::close() !!}
        </div>

        <div class="col-md-6 mb-4">
            {!! Form::open(['route' => 'valuations.comparables.house_sales_upload', 'id' => 'convert_to_valuation2', 'files' => true ]) !!}
        <div class="card">
            <h6 class="card-header">
                House Sales    </h6>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <input type="file" name="file" class="form-control" required>
                            <br>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <button type="submit" class="btn btn-primary">
                            Upload  Data
                        </button>
                    </div>
                    <a href="https://ramsay-assets.s3-us-west-2.amazonaws.com/Excel+comparables++samples+/House+Sales.xlsx" target="_blank"><i class="fas iconsminds-files" style="font-size: 15px;color:blue"></i> Download Sample </a>

                </div>
            </div>
        </div>
            {!! Form::close() !!}
        </div>

        {{--<div class="col-md-6  mb-4">--}}
            {{--{!! Form::open(['route' => 'valuations.comparables.house_sales_upload', 'id' => 'convert_to_valuation3', 'files' => true ]) !!}--}}
                 {{--<div class="card">--}}
                     {{--<h6 class="card-header">--}}
                         {{--Yields    </h6>--}}
                {{--<div class="card-body">--}}

                    {{--<div class="row">--}}
                        {{--<div class="col-md-6">--}}
                            {{--<div class="form-group">--}}
                                {{--<input type="file" name="file" class="form-control">--}}
                                {{--<br>--}}
                            {{--</div>--}}
                        {{--</div>--}}

                        {{--<div class="col-md-6">--}}
                            {{--<button type="submit" class="btn btn-primary">--}}
                                {{--Upload  Data--}}
                            {{--</button>--}}
                        {{--</div>--}}

                    {{--</div>--}}
                {{--</div>--}}
            {{--</div>--}}
            {{--{!! Form::close() !!}--}}
        {{--</div>--}}
             {{--<div class="col-md-6 mb-4">--}}
                {{--{!! Form::open(['route' => 'valuations.comparables.house_sales_upload', 'id' => 'convert_to_valuation4', 'files' => true ]) !!}--}}
                {{--<div class="card">--}}
                    {{--<h6 class="card-header">--}}
                        {{--Units    </h6>--}}
                    {{--<div class="card-body">--}}
                        {{--<div class="row">--}}
                            {{--<div class="col-md-6">--}}
                                {{--<div class="form-group">--}}
                                    {{--<input type="file" name="file" class="form-control">--}}
                                    {{--<br>--}}
                                {{--</div>--}}
                            {{--</div>--}}

                            {{--<div class="col-md-6">--}}
                                {{--<button type="submit" class="btn btn-primary">--}}
                                    {{--Upload  Data--}}
                                {{--</button>--}}
                            {{--</div>--}}

                        {{--</div>--}}
                    {{--</div>--}}
                {{--</div>--}}
           {{--{!! Form::close() !!}--}}
        {{--</div>--}}
        {{--<div class="col-md-6 mb-4">--}}
                    {{--{!! Form::open(['route' => 'valuations.comparables.house_sales_upload', 'id' => 'convert_to_valuation5', 'files' => true ]) !!}--}}
                    {{--<div class="card ">--}}
                        {{--<h6 class="card-header">--}}
                            {{--Rents    </h6>--}}
                        {{--<div class="card-body">--}}
                            {{--<div class="row">--}}
                                {{--<div class="col-md-6">--}}
                                    {{--<div class="form-group">--}}
                                        {{--<input type="file" name="file" class="form-control">--}}
                                        {{--<br>--}}
                                    {{--</div>--}}
                                {{--</div>--}}

                                {{--<div class="col-md-6">--}}
                                    {{--<button type="submit" class="btn btn-primary">--}}
                                        {{--Upload  Data--}}
                                    {{--</button>--}}
                                {{--</div>--}}

                            {{--</div>--}}
                        {{--</div>--}}
                    {{--</div>--}}
                {{--{!! Form::close() !!}--}}
                    {{--</div>--}}

    </div>



@stop

@section('styles')


@stop

@section('scripts')




@stop
