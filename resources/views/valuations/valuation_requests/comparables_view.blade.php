@extends('layouts.app')

@section('page-title', __('Comparables'))
@section('page-heading', __('Comparables'))

@section('breadcrumbs')
    <li class="breadcrumb-item">
    </li>
    <li class="breadcrumb-item active">
    </li>
@stop

@section('content')

    <div class="row">
        <div class="col-md-6">
            <h1>Comparables - #{{@$comparable->id}} {{@ucwords(str_replace("_", " ", $comparable->comparable_type))}}
            </h1>
            <span></span>
            <br>
            <span></span>
        </div>
        <div class="col-md-6">
            {{--<a href="{{ route('purchase-requests.list') }}" class="btn btn-primary btn-rounded float-right">--}}
                {{--<i class="fas simple-icon-arrow-left-circle mr-2"></i>--}}
                {{--@lang('Back')--}}
            {{--</a>--}}
        </div>
        <div class="col-md-12 separator mb-5"></div>
    </div>


    @include('partials.messages')

    {!! Form::open(['route' => 'purchase-requests.store', 'method' => 'POST', 'id' => 'role-form']) !!}
    <div class="card mb-4">
        <div class="card-body">

            <div class="row">
                <div class="col-md-12">
                    <hr>
                    <div class="form-row">
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Map Reference')</label>
                            <input type="text" class="form-control" name="" value="{{@$comparable->map_reference}}" required>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('C.O.F No.')</label>
                            <input type="text" class="form-control" name="" value="{{@$comparable->cof}}" required>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('D.O.C')</label>
                            <input type="text" class="form-control" name="" value="{{@$comparable->doc}}" required>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Sale Price')</label>
                            <input type="text" class="form-control" name="" value="{{@number_format(@$comparable->sale_price)}}" required>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Asking Price')</label>
                            <input type="text" class="form-control" value="{{@$comparable->asking_price}}" name="customer_phone" required>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Exposure Time')</label>
                            <input type="text" class="form-control" value="{{@$comparable->exposure_time}}" name="prefered_state">
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Parish')</label>
                            <input type="text" class="form-control" name="prefered_parish" value="{{@$comparable->parish}}" required>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('District')</label>
                            <input type="text" class="form-control" value="{{@$comparable->district}}" name="prefered_city">
                        </div>

                    </div>
                </div>
                <div class="col-md-12">
                    <hr>
                    <div class="form-row">
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Age')</label>
                            <input type="text" class="form-control" name="" value="{{@$comparable->age}}" required>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Cost of Repairs')</label>
                            <input type="text" class="form-control" name="" value="{{@$comparable->cost_of_repairs}}" required>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Construction')</label>
                            <input type="text" class="form-control" name="" value="{{@$comparable->construction}}" required>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Type')</label>
                            <input type="text" class="form-control" name="" value="{{@$comparable->type}}" required>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Building Area Ground Floor')</label>
                            <input type="text" class="form-control" name="" value="{{@$comparable->building_area_ground_floor}}" required>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Building Area First Floor')</label>
                            <input type="text" class="form-control" name="" value="{{@$comparable->building_area_first_floor}}" required>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Land Net Area sq_ft')</label>
                            <input type="text" class="form-control" name="" value="{{@$comparable->land_net_area_sq_ft}}" required>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Master Room')</label>
                            <input type="text" class="form-control" name="" value="{{@$comparable->master_rm}}" required>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Bedroom')</label>
                            <input type="text" class="form-control" name="" value="{{@$comparable->bedroom}}" required>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Living Room')</label>
                            <input type="text" class="form-control" name="" value="{{@$comparable->living}}" required>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Dining')</label>
                            <input type="text" class="form-control" name="" value="{{@$comparable->dining}}" required>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Patio')</label>
                            <input type="text" class="form-control" value="{{@$comparable->patio}}" name="customer_phone" required>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Laundry')</label>
                            <input type="text" class="form-control" value="{{@$comparable->laundry}}" name="prefered_state">
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('kitchen')</label>
                            <input type="text" class="form-control" name="customer_email" value="{{@$comparable->kitchen}}" required>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Study')</label>
                            <input type="text" class="form-control" name="customer_email" value="{{@$comparable->study}}" required>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Condition')</label>
                            <input type="text" class="form-control" name="customer_email" value="{{@$comparable->condition}}" required>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Miscalneous')</label>
                            <input type="text" class="form-control" name="customer_email" value="{{@$comparable->miscalneous}}" required>
                        </div>
                        <div class="form-group col-md-9">
                            <label for="name">@lang('Remarks')</label>
                            <input type="text" class="form-control" name="customer_email" value="{{@$comparable->remarks}}" required>
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <hr>
                    <div class="form-row">
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Possible Rent Per Month')</label>
                            <input type="text" class="form-control" name="" value="{{@$comparable->possible_rent_per_month}}" required>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Area ft2')</label>
                            <input type="text" class="form-control" name="" value="{{@$comparable->area_ft2}}" required>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Unit Rate')</label>
                            <input type="text" class="form-control" name="" value="{{@$comparable->unit_rate}}" required>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Lot')</label>
                            <input type="text" class="form-control" name="" value="{{@$comparable->lot}}" required>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Area')</label>
                            <input type="text" class="form-control" name="" value="{{@$comparable->area}}" required>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Shape')</label>
                            <input type="text" class="form-control" value="{{@$comparable->shape}}" name="customer_phone" required>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Access Road')</label>
                            <input type="text" class="form-control" value="{{@$comparable->access_road}}" name="prefered_state">
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Class')</label>
                            <input type="text" class="form-control" name="customer_email" value="{{@$comparable->class}}" required>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <button type="submit" class="btn btn-primary mt-5" >
        {{ __( 'Save') }}
    </button>

    {!! Form::close() !!}



@stop

@section('scripts')

@stop
