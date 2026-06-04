@extends('layouts.app')

@section('page-title', __('Valuation Request - #'. $data->id ))
@section('page-heading', __('Users'))

@section('breadcrumbs')
    <li class="breadcrumb-item active">
        @lang('Users')
    </li>
@stop



@section('content')

    <div class="row">
        <div class="col-md-6">
            <h1>Valuation Request - #{{ $data->id }} </h1>
            <span class="badge badge-lg {{ $data->status_classname }}" style="vertical-align: super">{{ $data->status_name }}</span>
        </div>
        <div class="col-md-6">
            <a href="{{ route('valuations.valuation_requests') }}" class="btn btn-primary btn-rounded float-right">
                <i class="simple-icon-arrow-left"></i>
                @lang('Back')
            </a>
            </div>
        </div>
        <div class="col-md-12 separator mb-5"></div>
    </div>


    @include('partials.messages')

    <div class="card">

    {!! Form::open(['route' => 'valuations.valuation_requests.convert_to_valuation', 'method'=>'POST','id' => 'convert_to_valuation']) !!}

        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="username">@lang('First Name') <span class="required">*</span></label>
                        <input type="text"
                               class="form-control input-solid"
                               id="client_first_name"
                               placeholder="(@lang('Full Name'))"
                               name="client_first_name"
                               value="{{ $data->first_name }}">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="username">@lang('Last Name') <span class="required">*</span></label>
                        <input type="text"
                               class="form-control input-solid"
                               id="client_last_name"
                               placeholder="(@lang('Last Name'))"
                               name="client_last_name"
                               value="{{ $data->last_name }}">
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label for="phone">@lang('Phone') <span class="required">*</span></label>
                        <input type="text"
                               class="form-control input-solid"
                               id="client_phone"
                               placeholder="(@lang('Address'))"
                               name="client_phone"
                               value="{{ $data->phone }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="email">@lang('Email') <span class="required">*</span></label>
                        <input type="text"
                               class="form-control input-solid"
                               id="client_email"
                               placeholder="(@lang('Address'))"
                               name="client_email"
                               value="{{ $data->email }}">
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label for="category_id">@lang('Category') <span class="required">*</span></label>

                        <select class="form-control m-bot15" name="category_id">
                            @if($categories->count() > 0)
                                @foreach($categories as $category)
                                    <option   value="{{ $category->id }}" {{ $data->category_id == $category->id ? 'selected=true' : '' }}>{{ $category->name }}</option>
                                @endForeach
                            @else
                                No Record Found
                            @endif
                        </select>

                    </div>


                </div>

                <input hidden id="valuation_request_id"
                       name="valuation_request_id" value="{{ $data->id }}">

                <input hidden id="address_id"
                       name="address_id" value="{{ $data->address_id }}">

                <input hidden id="city_id"
                       name="city_id" value="{{ $data->address->city_id }}">

                <input hidden id="state_id"
                       name="state_id" value="{{ $data->address->state_id }}">

                <input hidden id="country_id"
                       name="country_id" value="{{ $data->address->country_id }}">

                <div class="col-md-4">
                    <div class="form-group">
                        <label for="address_line1">@lang('Address Line 1') <span class="required">*</span></label>
                        <input type="text"
                               class="form-control input-solid"
                               id="address_line1"
                               placeholder="(@lang('Address'))"
                               name="address_line1"
                                value="{{ $data->address->line1 }}">
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label for="address_line2">@lang('Address Line 2') <span class="required">*</span></label>
                        <input type="text"
                               class="form-control input-solid"
                               id="address_line2"
                               placeholder="(@lang('Address'))"
                               name="address_line2"
                               value="{{ $data->address->line2 }}">
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label for="landmark">@lang('Landmark') <span class="required">*</span></label>
                        <input type="text"
                               class="form-control input-solid"
                               id="landmark"
                               placeholder="(@lang('Address'))"
                               name="landmark"
                               value="{{ $data->address->landmark }}">
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label for="city_name">@lang('City') <span class="required">*</span></label>
                        <input type="text"
                               class="form-control input-solid"
                               id="client_city"
                               placeholder="(@lang('Address'))"
                               name="client_city"
                               value="{{ $data->address->city_name }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="state_name">@lang('State') <span class="required">*</span></label>
                        <input type="text"
                               class="form-control input-solid"
                               id="state_name"
                               placeholder="(@lang('Address'))"
                               name="state_name"
                               value="{{ $data->address->state_name }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="state_name">@lang('Postal Code') <span class="required">*</span></label>
                        <input type="text"
                               class="form-control input-solid"
                               id="state_name"
                               placeholder="(@lang('Postal Code'))"
                               name="state_name"
                               value="{{ $data->address->zip_code }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="country_name">@lang('Country') <span class="required">*</span></label>
                        <input type="text"
                               class="form-control input-solid"
                               id="client_country"
                               placeholder="(@lang('Address'))"
                               name="client_country"
                               value="{{ $data->address->country_name }}">
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label for="year_built">@lang('Year Built') <span class="required">*</span></label>
                        <input type="number"
                               class="form-control input-solid"
                               id="year_built"
                               name="year_built"
                               value="{{ $data->year_built }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="year_built">@lang('Extension') </label>
                        <input type="text"
                               class="form-control input-solid"
                               id="extension"
                               name="extension"
                               value="{{ $data->extension }}">
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label for="number_bedroom">@lang('No of Bedrooms') <span class="required">*</span></label>
                        <input type="number"
                               class="form-control input-solid"
                               id="number_bedroom"
                               name="number_bedroom"
                               value="{{ $data->number_bedroom }}">
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label for="number_bathroom">@lang('No of Bathrooms') <span class="required">*</span></label>
                        <input type="number"
                               class="form-control input-solid"
                               id="number_bathroom"
                               name="number_bathroom"
                               value="{{ $data->number_bathroom }}">
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label for="square">@lang('Floor Area') <span class="required">*</span></label>
                        <input type="number"
                               class="form-control input-solid"
                               id="square"
                               name="square"
                               value="{{ $data->square }}">
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="form-group">
                        <label for="remarks">@lang('Additional Info')</label>
                        <textarea
                                class="form-control input-solid"
                                id="remarks"
                                name="remarks">{{ $data->additional_info }}
                        </textarea>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <h5 class=""><b>Documents Submitted</b></h5>
                    <hr>
                    @if(json_decode(@$data->docs)!='')
                    @foreach(json_decode($data->docs) as $docs)
                        <a href="{{$docs}}" target="_blank">{{$docs}}</a>
                        <input type="hidden" value="{{$docs}}" name="docs[]">
                        <br>
                    @endforeach
                        @endif
                </div>
            </div>
        </div>
    </div>


    <div class="row mt-5">
        <div class="col-md-12">
           @if($data->status->status_type=='valuation-created' || $data->status->status_type=='deleted')
               @php
               $disabled='disabled';
               @endphp
            @else
                @php
                    $disabled='';
                @endphp
            @endif
            <button type="submit" class="btn btn-primary" {{$disabled}}>
                Create Valuation
            </button>
        </div>
    </div>

    {!! Form::close() !!}





@stop

@section('styles')


@stop

@section('scripts')




@stop
