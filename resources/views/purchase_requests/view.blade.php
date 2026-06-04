@extends('layouts.app')

@section('page-title', __('Purchase Request'))
@section('page-heading', __('Purchase Request'))

@section('breadcrumbs')
    <li class="breadcrumb-item">
    </li>
    <li class="breadcrumb-item active">
    </li>
@stop
<style>
    #map {
        height: 250px;
    }
</style>
@section('content')

    <div class="row">
        <div class="col-md-6">
            <h1>Purchase Request - #{{$data->id}}
                </h1>
            <span>

                @if($data->type!='')
                    @if($data->type=='dream-home')
                    @php $request_for = 'Dream Home' @endphp
                @elseif($data->type=='help-me-relocate')
                    @php $request_for = 'Help Me Relocate'
                    @endphp
                @endif {{$request_for}}
                @endif
            </span>
            <br>
            <span>{{$data->first_name}} {{$data->last_name}} ({{$data->phone}})</span>
        </div>
        <div class="col-md-6">
            <a href="{{ route('purchase-requests.list') }}" class="btn btn-primary btn-rounded float-right">
                <i class="fas simple-icon-arrow-left-circle mr-2"></i>
                @lang('Back')
            </a>
        </div>
        <div class="col-md-12 separator mb-5"></div>
    </div>


    @include('partials.messages')

            {!! Form::open(['route' => 'properties.list', 'method' => 'GET', 'id' => 'role-form']) !!}
            <div class="card mb-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-row">
                                <div class="form-group col-md-3">
                                    <label for="name">@lang('Sl No')</label>
                                    <input type="text" class="form-control" placeholder="1" value="{{$data->id}}" readonly>
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="name">@lang('Date')</label>
                                    <input type="text" class="form-control" placeholder="10/10/2020" value="{{$data->proposed_time}}" readonly>
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="name">@lang('Source')</label>
                                    <input type="text" class="form-control" placeholder="Website" readonly>
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="name">@lang('Status')</label>
                                    <input type="text" class="form-control" placeholder="Pending" value="{{$data->status}}" readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <h5 class=""><b>Customer Details</b></h5>
                            <hr>
                            <div class="form-row">
                                <div class="form-group col-md-3">
                                    <label for="name">@lang('Customer First Name')</label>
                                  <input type="text" class="form-control" name="customer_first_name" value="{{$data->first_name}}" readonly >
                                </div>

                                <div class="form-group col-md-3">
                                    <label for="name">@lang('Customer Last Name')</label>
                                    <input type="text" class="form-control" name="customer_last_name" value="{{$data->last_name}}" readonly>
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="name">@lang('Customer Phone')</label>
                                    <input type="text" class="form-control" value="{{$data->phone}}" readonly>
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="name">@lang('Customer Email')</label>
                                    <input type="email" class="form-control" name="customer_email" value="{{$data->email}}" readonly>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <h5 class=""><b>Preferences</b></h5>
                            <hr>
                            <div class="form-row">

                                <div class="form-group col-md-3">
                                    <label for="name">@lang('Prefered City')</label>
                                    <input type="text" class="form-control" value="{{$data->preferred_city}}">
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="name">@lang('Prefered Parish')</label>
                                    <input type="text" class="form-control" value="{{$data->preferred_state}}">
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="name">@lang('Type of Property')</label>
                                    <select class="form-control" name="type" id="type" >
                                        <option value="">Select</option>
                                        @if(isset($categories))
                                            @foreach($categories as $category)
                                                <option value="{{$category->id}}" @if($data->category_id==$category->id) selected @endif>{{$category->name}}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="name">@lang('Extension')</label>
                                    <input type="text" class="form-control" value="{{$data->extension}}">
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="name">@lang('Minimum Bedrooms')</label>
                                    <select class="form-control" name="no_of_bedrooms_min" id="no_of_bedrooms_min"><option  value="">Minimum Bedrooms</option>
                                        <option value="0" @if($data->number_bedroom==0) selected @endif>any</option>
                                        @for($i=1;$i<6;$i++)
                                            <option value="{{$i}}" @if($data->number_bedroom==$i) selected @endif>{{$i}}</option>
                                        @endfor
                                    </select>
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="name">@lang('Minimum Bathrooms')</label>
                                    <select class="form-control" name="no_of_bathrooms_min"><option  value="">Minimum Bathrooms</option>
                                        <option value="0" @if($data->number_bathroom==0) selected @endif>any</option>
                                        @for($i=1;$i<6;$i++)
                                            <option value="{{$i}}" @if($data->number_bathroom==$i) selected @endif>{{$i}}</option>
                                        @endfor
                                    </select>
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="name">@lang('Minimum Square Footage')</label>
                                    <input type="text" class="form-control" value="{{$data->square}}">
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="name">@lang('Price Range From')</label>
                                    <select class="form-control" name="price_min">
                                        <option value="">Price Range From</option>
                                        @for($i=0;$i<10000000;$i+=10000)
                                            <option value="{{$i}}" @if($data->price_range_from==$i && $data->price_range_from!='') selected @endif>Bds$ {{number_format($i)}}</option>
                                        @endfor
                                    </select>
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="name">@lang('Price Range To')</label>
                                    <select class="form-control" name="price_max"><option value="">Price Range To</option>
                                        @for($i=0;$i<10000000;$i+=10000)
                                            <option value="{{$i}}" @if($data->price_range_to==$i && $data->price_range_to!='') selected @endif>Bds$ {{number_format($i)}}</option>
                                        @endfor</select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <h5 class=""><b>Additional Info</b></h5>
                            <hr>
                            <div class="form-row">
                                <div class="form-group col-md-12">
                                    <label for="name">@lang('')</label>
                                   <textarea class="form-control" rows="4">{{$data->additional_info}}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    @if($data->status=='deleted')
        <button type="submit" class="btn btn-primary mt-5" disabled>
            {{ __( 'Search') }}
        </button>
    @else
        <button type="submit" class="btn btn-primary mt-5">
            {{ __( 'Search') }}
        </button>
        @endif
            {!! Form::close() !!}
        </div>
    </div>


@stop

@section('scripts')

@stop
