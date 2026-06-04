@extends('layouts.app')
@section('page-title', __('Valuations'))
@section('page-heading', __('Create New Valuation'))

@section('breadcrumbs')
<li class="breadcrumb-item">
    <a href="{{ route('roles.index') }}"> {{ __('Valuations') }}</a>
</li>
<li class="breadcrumb-item active">
    {{ __('Create') }}
</li>
@stop

<style>
    #map {
        height: 250px;
    }

    html {
        scroll-behavior: smooth;
    }

    /*.autocomplete {*/
    /*    position: relative;*/
    /*    display: inline-block;*/
    /*    margin-bottom: 0px !important;*/
    /*}*/
    .pac-container {
        z-index: 10000 !important;
        width: absolute !important;
        position: absolute !important;
        margin-top: -120 !important;

    }
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" integrity="sha512-nMNlpuaDPrqlEls3IX/Q56H36qvBASwb3ipuo3MxeWbsQB1881ox0cRv7UPTgBlriqoynt35KjEwgGUeUXIPnw==" crossorigin="anonymous" />
@section('content')

<div class="row">
    <div class="col-md-6">
        <h1>Valuations</h1>
    </div>
    <div class="col-md-4">
        <a href="{{ route('valuations') }}" class="btn btn-primary btn-rounded float-right">
            <i class="fas simple-icon-arrow-left-circle mr-2"></i>
            @lang('Back')
        </a>
        <a href="{{ route('valautions.convert.property',['id' => $valuation->id]) }}" class="btn btn-secondary btn-square float-right " style="margin-right: 10px">
            <i class="fas iconsminds-equalizer mr-2"></i>
            @lang('Convert To Property Listing')
        </a>
    </div>
    <div class="col-md-12 separator mb-5"></div>
</div>
@include('partials.messages')
<div class="row">
    <div class="col-md-10">
        <div class="card mb-4">
            {!! Form::open([ 'route'=>'save-valuation-modified','method' => 'POST','class'=>'property-form','id'=>'form-id','enctype'=>'multipart/form-data']) !!}
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-row">
                            <div class="form-group col-md-3">
                                <label for="name">@lang('Sl No')</label>
                                <input type="text" class="form-control" id="status_valuation_id" name="status_valuation_id" value="{{$valuation->id}}" readonly>
                            </div>
                            <div class="form-group col-md-3">
                                <label for="name">@lang('Date')</label>
                                <input type="text" class="form-control" name="status_date" value="{{$valuation->date}}" readonly>
                            </div>
                            <div class="form-group col-md-3">
                                <label for="name">@lang('Status')</label>
                                <select class="form-control" name="status_id">
                                    <option value="">---------</option>
                                    @foreach($status as $stat)
                                    <option value="{{$stat->id}}" @if($valuation->status_id==$stat->id) selected @endif>{{$stat->status_type}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-3">
                                <label for="name">@lang('Assigned To')</label>
                                <select class="form-control" name="status_assigned_to">
                                    <option value="">---------</option>
                                    @foreach($users as $user)
                                    <option value="{{$user->id}}" @if($valuation->assigned_id==$user->id) selected @endif>{{$user->first_name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- <button type="submit" class="btn btn-primary float-right">
                    Save
                </button>
                {!! Form::close() !!} -->
            </div>
        </div>
        <div class="card mb-4" id="client-details">
            <!-- {!! Form::open([ 'route'=>'save-valuations-customers','method' => 'POST','class'=>'property-form','id'=>'form1','enctype'=>'multipart/form-data']) !!} -->
            <div class="card-body" id="customer-details">
                <div class="row">
                    <div class="col-md-12">
                        <h5 class=""><b>Client Details</b>
                            &nbsp;<button type="button" class="btn btn-primary mb-1 btn-square" data-toggle="modal" data-target="#createContact">Create Contact
                                <span class="glyph-icon simple-icon-user-follow ml-2"></span>
                            </button>
                        </h5>
                        <hr>
                    </div>
                    <div class="form-group col-md-3">
                        <label for="name">@lang('Contact')</label>
                        <select class="custom-select" name="client_id" id="client_id">
                            <option value='0'> -- Select Contact --</option>
                        </select>
                        {{--<select class="form-control select2-single contact-det" id="client_id"  name="client_id" data-width="100%">--}}
                        {{--<option value="" label="&nbsp;">-----------</option>--}}
                        {{--@if(isset($contacts))--}}
                        {{--@foreach($contacts as $contact)--}}
                        {{--<option value="{{$contact->id}}" @if(@$clients[0]->client_id==$contact->id) selected @endif>{{$contact->first_name}}</option>--}}
                        {{--@endforeach--}}
                        {{--@endif--}}
                        {{--</select>--}}
                    </div>
                    <div class="form-group col-md-3">
                        <label for="name">@lang('First Name')</label>
                        <input type="text" class="form-control" name="client_first_name" id="client_first_name" readonly value="{{@$clients[0]->client_first_name}}">

                    </div>
                    <div class="form-group col-md-3">
                        <label for="name">@lang('Last Name')</label>
                        <input type="hidden" class="form-control" name="valuation_id" id="valuation_id" value="{{$valuation->id}}">

                        <input type="text" class="form-control" name="client_last_name" id="client_last_name" readonly value="{{@$clients[0]->client_last_name}}">
                    </div>
                    <div class="form-group col-md-3">
                        <label for="name">@lang('Company Name')</label>
                        <input type="text" class="form-control" name="client_company_name" id="client_company_name" readonly value="{{@$clients[0]->client_company_name}}">
                    </div>

                    <div class="form-group col-md-3">
                        <label for="name">@lang('Phone')</label>
                        <input type="text" class="form-control" name="client_phone" id="client_phone" readonly value="{{@$clients[0]->client_phone}}">
                    </div>
                     <div class="form-group col-md-6 " >
                        <label for="name">@lang('Address')</label>
                        <input type="text" class="form-control" name="client_address" id="client_address" readonly value="{{@$clients[0]->client_address}}">
                    </div>
                    <div class="form-group col-md-3">
                        <label for="name">@lang('City')</label>
                        <input type="text" class="form-control" name="client_city" id="client_city" readonly value="{{@$clients[0]->client_city}}">
                    </div>
                    <div class="form-group col-md-3">
                        <label for="name">@lang('Country')</label>
                        <select class="form-control " id="client_country" readonly name="client_country" data-width="100%">
                            <option value="" label="&nbsp;">-----------</option>
                            @if(isset($countries))
                            @foreach($countries as $country)
                            <option value="{{$country->name}}" @if(@$country->name=='Barbados')
                                selected @endif>{{$country->name}}</option>
                            @endforeach
                            @endif
                        </select>
                        {{--<input type="text" class="form-control" name="client_country" id="client_country"  value="{{@$clients[0]->client_country}}">--}}
                    </div>
                    <div class="form-group col-md-3" id="client_parish_id">
                        <label for="name">@lang('Parish')</label>
                        <select class="form-control " id="client_parish" readonly name="client_parish" data-width="100%">
                            <option value="" label="&nbsp;">-----------</option>
                            @if(isset($cities))
                            @foreach($cities as $city)
                            <option value="{{$city->name}}" @if(@$clients[0]->client_parish==$city->name) selected @endif>{{$city->name}}</option>
                            @endforeach
                            @endif
                        </select>
                    </div>

                    <div class="form-group col-md-3">
                        <label for="name">@lang('Email')</label>
                        <input type="text" class="form-control" name="client_email" readonly id="client_email" value="{{@$clients[0]->client_email}}">
                    </div>
                </div>
                <!-- <button type="submit" class="btn btn-primary mb-0 float-right save">SAVE</button> -->
            </div>
            <!-- {!! Form::close() !!} -->
        </div>
        <div class="card mb-4" id="appraiser-details">
            <!-- {!! Form::open([ 'route'=>'save-valuations-appraisers','method' => 'POST','class'=>'property-form','id'=>'form2','enctype'=>'multipart/form-data']) !!} -->
            <div class="card-body" id="">
                <div class="row">
                    <div class="col-md-12">
                        <h5 class=""><b>Appraiser Details</b>
                        </h5>
                        <hr>

                    </div>
                    <div class="form-group col-md-12">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="clear" name="clear" value="1">
                            <label class="form-check-label" for="electricity_bool">Clear</label>
                        </div>
                    </div>
                    <div class="form-group col-md-12">

                        <label for="name">@lang('Select')</label>
                        <select class="form-control select2-single" name="appraiser_id" id="appraiser_id">
                            @if(isset($appraisers))
                            <option value="0">-----------</option>

                            @foreach($appraisers as $appraiser)
                            <option value="{{$appraiser->id}}" @if(@$appraise[0]->appraiser_id==$appraiser->id) selected @endif>{{$appraiser->first_name}} {{$appraiser->last_name}}</option>
                            @endforeach
                            @endif
                        </select>
                    </div>

                    <div class="form-group col-md-3">
                        <label for="name">@lang('Company Name')</label>
                        <input type="text" class="form-control" name="appraiser_company_name" id="appraiser_company_name" placeholder="" readonly value="{{@$appraise[0]->appraiser_company_name}}">
                    </div>
                    <div class="form-group col-md-3">
                        <label for="name">@lang('First Name')</label>
                        <input type="hidden" class="form-control" name="valuation_id" id="valuation_id" value="{{$valuation->id}}">
                        <input type="text" class="form-control" name="appraiser_first_name" id="appraiser_first_name" placeholder="" readonly value="{{@$appraise[0]->appraiser_first_name}}">
                    </div>
                    <div class="form-group col-md-3">
                        <label for="name">@lang('Last Name')</label>
                        <input type="text" class="form-control" name="appraiser_last_name" id="appraiser_last_name" placeholder="" readonly value="{{@$appraise[0]->appraiser_last_name}}">
                    </div>
                    <div class="form-group col-md-3">
                        <label for="name">@lang('Phone')</label>
                        <input type="text" class="form-control" name="appraiser_phone" id="appraiser_phone" placeholder="" readonly value="{{@$appraise[0]->appraiser_phone}}">
                    </div>
                    <div class="form-group col-md-12">
                        <label for="name">@lang('Address')</label>
                        <input type="text" class="form-control" name="appraiser_address" id="appraiser_address" placeholder="" readonly value="{{@$appraise[0]->appraiser_address}}">
                    </div>
                    <div class="form-group col-md-3">
                        <label for="name">@lang('City')</label>
                        <input type="text" class="form-control" name="appraiser_city" readonly id="appraiser_city" placeholder="" value="{{@$appraise[0]->appraiser_city}}">
                    </div>
                    <div class="form-group col-md-3">
                        <label for="name">@lang('Country')</label>
                        <select class="form-control " id="appraiser_country" readonly name="appraiser_country" data-width="100%">
                            <option value="" label="&nbsp;">-----------</option>
                            @if(isset($countries))
                            @foreach($countries as $country)
                            <option value="{{$country->name}}" @if(@$country->name=='Barbados')
                                selected @endif>{{$country->name}}</option>
                            @endforeach
                            @endif
                        </select>
                        {{--<input type="text" class="form-control" name="appraiser_country" id="appraiser_country" placeholder=""  value="{{@$appraise[0]->appraiser_country}}">--}}
                    </div>
                    <div class="form-group col-md-3" id="appraiser_parish_id">
                        <label for="name">@lang('Parish')</label>
                        <select class="form-control " id="appraiser_parish" readonly name="appraiser_parish" data-width="100%">
                            <option value="" label="&nbsp;">-----------</option>
                            @if(isset($cities))
                            @foreach($cities as $city)
                            <option value="{{$city->name}}" @if(@$appraise[0]->appraiser_parish==$city->name) selected @endif>{{$city->name}}</option>
                            @endforeach
                            @endif
                        </select>
                    </div>

                    <div class="form-group col-md-3">
                        <label for="name">@lang('Email')</label>
                        <input type="text" class="form-control" readonly name="appraiser_email" id="appraiser_email" placeholder="" value="{{@$appraise[0]->appraiser_email}}">
                    </div>
                </div>
                <!-- <button type="submit" class="btn btn-primary mb-0 float-right save">SAVE</button>
                {!! Form::close() !!} -->
            </div>
        </div>
        <div class="card mb-4" id="supervisor-details">
            <!-- {!! Form::open([ 'route'=>'save-valuations-supervisor','method' => 'POST','class'=>'property-form','id'=>'form8','enctype'=>'multipart/form-data']) !!} -->
            <div class="card-body" id="customer-details">
                <div class="row">
                    <div class="col-md-12">
                        <h5 class=""><b>Supervisior Details</b>
                        </h5>
                        <hr>
                    </div>
                    <div class="form-group col-md-12">
                        <label for="name">@lang('Select')</label>
                        <select class="form-control " name="supervisor_id" id="supervisor_id">
                            <option value="">-------</option>
                            @if(isset($appraisers))
                            @foreach($appraisers as $appraiser)
                            <option value="{{$appraiser->id}}" @if($appraiser->id==1) selected @endif>{{$appraiser->first_name}} {{$appraiser->last_name}}</option>
                            @endforeach
                            @endif
                        </select>
                    </div>

                    <div class="form-group col-md-3">
                        <label for="name">@lang('Company Name')</label>
                        <input type="text" class="form-control" readonly name="supervisor_company_name" id="supervisor_company_name" placeholder="" value="{{@$supervisor[0]->supervisor_company_name}}">
                    </div>
                    <div class="form-group col-md-3">
                        <label for="name">@lang('First Name')</label>
                        <input type="hidden" class="form-control" name="valuation_id" id="valuation_id" value="{{$valuation->id}}">
                        <input type="text" class="form-control" name="supervisor_first_name" id="supervisor_first_name" placeholder="" value="{{@$supervisor[0]->supervisor_first_name}}" readonly>
                    </div>
                    <div class="form-group col-md-3">
                        <label for="name">@lang('Last Name')</label>
                        <input type="text" class="form-control" name="supervisor_last_name" id="supervisor_last_name" placeholder="" value="{{@$supervisor[0]->supervisor_last_name}}" readonly>
                    </div>
                    <div class="form-group col-md-3">
                        <label for="name">@lang('Phone')</label>
                        <input type="text" class="form-control" name="supervisor_phone" id="supervisor_phone" placeholder="" value="{{@$supervisor[0]->supervisor_phone}}" readonly>
                    </div>
                    <div class="form-group col-md-12">
                        <label for="name">@lang('Address')</label>
                        <input type="text" class="form-control" name="supervisor_address" id="supervisor_address" placeholder="" value="{{@$supervisor[0]->supervisor_address}}" readonly>
                    </div>
                    <div class="form-group col-md-3">
                        <label for="name">@lang('City')</label>
                        <input type="text" class="form-control" name="supervisor_city" id="supervisor_city" placeholder="" value="{{@$supervisor[0]->supervisor_city}}" readonly>
                    </div>
                    <div class="form-group col-md-3">
                        <label for="name">@lang('Country')</label>
                        <select class="form-control " id="supervisor_country" readonly name="supervisor_country" data-width="100%">
                            <option value="" label="&nbsp;">-----------</option>
                            @if(isset($countries))
                            @foreach($countries as $country)
                            <option value="{{$country->name}}" @if(@$country->name=='Barbados')
                                selected @endif>{{$country->name}}</option>
                            @endforeach
                            @endif
                        </select>
                        {{--<input type="text" class="form-control" name="supervisor_country" id="supervisor_country" placeholder=""  value="{{@$supervisor[0]->supervisor_country}}">--}}
                    </div>
                    <div class="form-group col-md-3" id="supervisor_parish_id">
                        <label for="name">@lang('Parish')</label>
                        <select class="form-control  " id="supervisor_parish" name="supervisor_parish" data-width="100%" readonly>
                            <option value="" label="&nbsp;">-----------</option>
                            @if(isset($cities))
                            @foreach($cities as $city)
                            <option value="{{$city->name}}" @if(@$supervisor[0]->supervisor_parish==$city->name) selected @endif>{{$city->name}}</option>
                            @endforeach
                            @endif
                        </select>
                    </div>

                    <div class="form-group col-md-3">
                        <label for="name">@lang('Email')</label>
                        <input type="text" class="form-control" name="supervisor_email" id="supervisor_email" placeholder="" value="{{@$supervisor[0]->supervisor_email}}" readonly>
                    </div>
                </div>
                <!-- <button type="submit" class="btn btn-primary mb-0 float-right save">SAVE</button>
                {!! Form::close() !!} -->
            </div>
        </div>
        <div class="card mb-4" id="applicant-details">
            <!-- {!! Form::open([ 'route'=>'save-valuations-applicants','method' => 'POST','class'=>'property-form','id'=>'form3','enctype'=>'multipart/form-data']) !!} -->
            <div class="card-body" id="">
                <div class="row">
                    <div class="col-md-12">
                        <h5 class=""><b>Applicant Details
                                <button type="button" class="btn btn-primary mb-1 btn-square" data-toggle="modal" data-target="#createContact">Create Contact
                                    <span class="glyph-icon simple-icon-user-follow ml-2"></span>
                                </button>
                            </b>
                        </h5>
                        <hr>
                    </div>
                    <div class="form-group col-md-12">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="same_as_client" name="same_as_client" value="1" @if(@$applicant[0]->applicant_id!='' && @$applicant[0]->applicant_id==@$clients[0]->client_id) checked @endif>
                            <label class="form-check-label" for="electricity_bool">Same as client</label>
                        </div>
                    </div>
                    <div class="form-group col-md-3">
                        <label for="name">@lang('Choose')</label>
                        <select class="form-control select2-single" id="applicant_id" name="applicant_id" data-width="100%">
                            <option value="0" label="&nbsp;">-----------</option>
                            @if(isset($contacts))
                            @foreach($contacts as $contact)
                            @if($contact->first_name!='' || $contact->last_name!='')

                            <option value="{{$contact->id}}" @if(@$applicant[0]->applicant_id==$contact->id) selected @endif>{{$contact->first_name}} {{$contact->last_name}} </option>
                            @endif
                            @endforeach
                            @endif
                        </select>
                    </div>
                    <div class="form-group col-md-3">
                        <label for="name">@lang('First Name')</label>
                        <input type="text" class="form-control" readonly name="applicant_first_name" id="applicant_first_name" placeholder="" value="{{@$applicant[0]->applicant_first_name}}">
                        <input type="hidden" class="form-control" name="applicant_id1" id="applicant_id1" placeholder="" value="{{@$applicant[0]->applicant_id}}">
                    </div>
                    <div class="form-group col-md-3">
                        <label for="name">@lang('Last Name')</label>
                        <input type="text" class="form-control" readonly name="applicant_last_name" id="applicant_last_name" placeholder="" value="{{@$applicant[0]->applicant_last_name}}">
                        <input type="hidden" class="form-control" name="valuation_id" id="valuation_id" value="{{$valuation->id}}">

                    </div>
                    <div class="form-group col-md-3">
                        <label for="name">@lang('Company Name')</label>
                        <input type="text" class="form-control" readonly name="applicant_company_name" id="applicant_company_name" placeholder="" value="{{@$applicant[0]->applicant_company_name}}">
                    </div>
                    <div class="form-group col-md-3">
                        <label for="name">@lang('Phone')</label>
                        <input type="text" class="form-control" name="applicant_phone" id="applicant_phone" placeholder="" value="{{@$applicant[0]->applicant_phone}}" readonly>
                    </div>
                    <div class="form-group col-md-3">
                        <label for="name">@lang('Email')</label>
                        <input type="text" class="form-control" name="applicant_email" id="applicant_email" placeholder="" value="{{@$applicant[0]->applicant_email}}" readonly>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="name">@lang('Address')</label>
                        <input type="text" class="form-control" name="applicant_address" id="applicant_address" placeholder="" value="{{@$applicant[0]->applicant_address}}" readonly>
                    </div>
                    <div class="form-group col-md-3">
                        <label for="name">@lang('City')</label>
                        <input type="text" class="form-control" name="applicant_city" id="applicant_city" placeholder="" value="{{@$applicant[0]->applicant_city}}" readonly>
                    </div>
                    <div class="form-group col-md-3">
                        <label for="name">@lang('Country')</label>
                        <select class="form-control " id="applicant_country" readonly name="applicant_country" data-width="100%">
                            <option value="" label="&nbsp;">-----------</option>
                            @if(isset($countries))
                            @foreach($countries as $country)
                            <option value="{{$country->name}}" @if(@$country->name=='Barbados')
                                selected @endif>{{$country->name}}</option>
                            @endforeach
                            @endif
                        </select>
                        {{--<input type="text" class="form-control" name="applicant_country" id="applicant_country" placeholder=""  value="{{@$applicant[0]->applicant_country}}">--}}
                    </div>
                    <div class="form-group col-md-3" id="applicant_parish_id">
                        <label for="name">@lang('Parish')</label>
                        <select class="form-control" readonly id="applicant_parish" name="applicant_parish" data-width="100%">
                            <option value="" label="&nbsp;">-----------</option>
                            @if(isset($cities))
                            @foreach($cities as $city)
                            <option value="{{$city->name}}" @if(@$applicant[0]->applicant_parish==$city->name) selected @endif>{{$city->name}}</option>
                            @endforeach
                            @endif
                        </select>
                    </div>


                </div>
                <!-- <button type="submit" class="btn btn-primary mb-0 float-right save">SAVE</button> -->

            </div>
        </div>

        <button type="submit" name="valuationfirstsave" class="btn btn-success mt-5" value="{{ $valuation->id }}">{{ __('Save & Next') }}</button>
        {!! Form::close() !!}

    </div>

</div>
</div>
<div class="app-menu">
    <div class="p-4 h-100">
        <div class="scroll">
            <p class="text-muted text-small"></p>
            <ul class="list-unstyled mb-5">
                <li class="">
                    <a href="#client-details" class="listed-a">
                        <i class="simple-icon-check"></i>
                        Clients Data
                    </a>
                </li>
                <li>
                    <a href="#appraiser-details" class="listed-a">
                        <i class="simple-icon-check"></i>
                        Appraiser Details

                    </a>
                </li>
                <li>
                    <a href="#supervisor-details" class="listed-a">
                        <i class="simple-icon-check"></i>
                        Supervisior Details

                    </a>
                </li>
                <li>
                    <a href="#applicant-details" class="listed-a">
                        <i class="simple-icon-check"></i>
                        Applicant Details

                    </a>
                </li>
            </ul>
        </div>
    </div>

</div>
<div id="createContact" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-lg" role="document">
        <form method="POST" class="" enctype="multipart/form-data" id="contactForm" action="javascript:void(0);">
        @csrf
        <input type="hidden" name="valuation_id" value="{{ $valuation->id }}">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalGridLabel">CREATE CONTACT</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="container-fluid">
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <div class="mb-4">
                                <div class="custom-control custom-radio" style="display:inline-block;">
                                    <input type="radio" id="customRadioqwer" name="type" class="custom-control-input" value="person">
                                    <label class="custom-control-label" for="customRadioqwer">Person</label>
                                </div>
                                <div class="custom-control custom-radio" style="display:inline-block;">
                                    <input type="radio" id="customRadioqwerss" name="type" class="custom-control-input" value="company">
                                    <label class="custom-control-label" for="customRadioqwerss">Company</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label for="name">@lang('First Name')</label>
                            <input type="text" class="form-control input-solid" id="fname" name="fname" value="">
                        </div>
                        <div class="col-md-4">
                            <label for="name">@lang('Last Name')</label>
                            <input type="text" class="form-control input-solid" id="lname" name="lname" value="">
                        </div>
                        <div class="col-md-4">
                            <label for="name">@lang('Mobile')</label>
                            <input type="text" class="form-control input-solid" id="cmobile" name="cmobile" value="">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="name">@lang('Email')</label>
                            <input type="text" class="form-control input-solid" id="cemail" name="cemail" value="">
                        </div>
                        <div class="col-md-4">
                            <label for="name">@lang('Skype')</label>
                            <input type="text" class="form-control input-solid" id="cskype" name="cskype" value="">
                        </div>
                        <div class="col-md-4">
                            <label for="name">@lang('Company')</label>
                            <input type="text" class="form-control input-solid" id="company" name="company" value="">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="name">@lang('Job title')</label>
                            <input type="text" class="form-control input-solid" id="job_title" name="job_title" value="">
                        </div>
                        <div class="col-md-4">
                            <label for="name">@lang('Category')</label>
                            <select class="form-control" name="category_id" id="category_id">
                                <option value="" label="&nbsp;">-----------</option>
                                @if(isset($contact_categories))
                                @foreach($contact_categories as $contact_category)
                                <option value="{{$contact_category->id}}">{{$contact_category->name}}</option>
                                @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="name">@lang('Reffered By')</label><br>
                            <select class="custom-select form-control contact-det" name="reffered_by" id="reffered_by">
                                <option value='0'> -- Select Contact --</option>
                            </select>
                            {{--<select class="form-control select2-single contact-det" id="reffered_by"  name="reffered_by" data-width="100%">--}}
                            {{--<option value="" label="&nbsp;">-----------</option>--}}
                            {{--@if(isset($contacts))--}}
                            {{--@foreach($contacts as $contact)--}}
                            {{--<option value="{{$contact->id}}" >{{$contact->first_name}}</option>--}}
                            {{--@endforeach--}}
                            {{--@endif--}}
                            {{--</select>--}}
                        </div>
                    </div>

                    <!-- add parish,address,country, to modal -->


                    <div class="row mb-3">
                        <div class="col-md-6">

                            <label for="name">@lang('Address')</label>
                            <input type="text" class="form-control" name="contact_address" id="contact_address" placeholder="" value="">
                        </div>
                        <div class="col-md-6">
                            <label for="name">@lang('City')</label>
                            <input type="text" class="form-control" name="contact_city" id="contact_city" placeholder="" value="">
                        </div>
                    </div>


                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="name">@lang('Country')</label>
                            <select class="form-control" id="contact_country" name="contact_country" data-width="100%">
                                <option value="" label="&nbsp;">-----------</option>
                                @if(isset($countries))
                                @foreach($countries as $country)
                                <option value="{{$country->name}}" @if(@$country->name=='Barbados')
                                    selected @endif>{{$country->name}}</option>
                                @endforeach
                                @endif
                            </select>
                            {{--<input type="text" class="form-control" name="applicant_country" id="applicant_country" placeholder=""  value="{{@$applicant[0]->applicant_country}}">--}}
                        </div>
                        <div class="col-md-6">
                            <label for="name">@lang('Parish')</label>
                            <select class="form-control" id="contact_parish" name="contact_parish" data-width="100%">
                                <option value="">----------</option>
                                            @if(isset($cities))
                                                @foreach($cities as $city)
                                                    <option value="{{$city->name}}" @if(@$address->city_id==$city->name) selected @endif>{{$city->name}}</option>
                                                @endforeach
                                            @endif
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label for="name">@lang('Description')</label>
                            <textarea class="form-control input-solid" id="desc" name="desc" value="" rows="4"></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" id="btn-save-contact" class="btn btn-primary mb-0">SAVE</button>
            </div>
        </div>
        </form>
    </div>
</div>
@stop

@section('scripts')

<script src="https://cdnjs.cloudflare.com/ajax/libs/typeahead.js/0.11.1/typeahead.bundle.min.js"></script>
<script type="text/javascript">
    // CSRF Token
    var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
    $(document).ready(function() {

        var country = $('#property_county :selected').text();
        if ($.trim(country).toUpperCase() == 'BARBADOS') {
            $("#property_parish_id").show()
        } else {
            $("#property_parish_id").hide()
        }
        var applicant_country = $("#applicant_country :selected").text();
        if ($.trim(applicant_country).toUpperCase() == 'BARBADOS') {
            $("#applicant_parish_id").show()
        } else {
            $("#applicant_parish_id").hide()
        }
        var supervisor_country = $("#supervisor_country :selected").text();
        if ($.trim(supervisor_country).toUpperCase() == 'BARBADOS') {
            $("#supervisor_parish_id").show()
        } else {
            $("#supervisor_parish_id").hide()
        }
        var appraiser_country = $("#appraiser_country :selected").text();
        if ($.trim(appraiser_country).toUpperCase() == 'BARBADOS') {
            $("#appraiser_parish_id").show()
        } else {
            $("#appraiser_parish_id").hide()
        }
        var client_country = $("#client_country :selected").text();
        if ($.trim(client_country).toUpperCase() == 'BARBADOS') {
            $("#client_parish_id").show()
        } else {
            $("#client_parish_id").hide()
        }

        $("#client_id").select2({
            ajax: {
                url: "/crm/search",
                type: "get",
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        _token: CSRF_TOKEN,
                        q: params.term // search term
                    };
                },
                processResults: function(response) {
                    return {
                        results: response
                    };
                },
                cache: true
            }

        });
        $("#reffered_by").select2({
            ajax: {
                url: "/crm/search",
                type: "get",
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        _token: CSRF_TOKEN,
                        q: params.term // search term
                    };
                },
                processResults: function(response) {
                    return {
                        results: response
                    };
                },
                cache: true
            }

        });
    });
</script>
<script>
    $(document).ready(function() {

        var supervisor_id = $("#supervisor_id").val();
        //alert(supervisor_id);
        if (supervisor_id != '') {
            $.ajax({
                url: "/valuations/users",
                type: "POST",
                dataType: 'json',
                cache: false,
                data: {
                    appraiser_id: supervisor_id
                },
                success: function(json) {
                    if (json['success']) {
                        $('#supervisor_first_name').val(json['data']['first_name']);
                        $('#supervisor_last_name').val(json['data']['last_name']);
                        $('#supervisor_phone').val(json['data']['phone']);
                        $('#supervisor_email').val(json['data']['email']);
                        $('#supervisor_address').val(json['data']['address']);

                    }

                }
            });
        }
        $('.listed-a').click(function() {
            var target = $(this.hash);
            if (target.length == 0) target = $('a[name="' + this.hash.substr(1) + '"]');
            if (target.length == 0) target = $('html');
            //$(this).parent().addClass('active');
            $('html, body').animate({
                scrollTop: target.offset().top - 100
            }, 1000);
            return false;
        });

    });
    // $(document).on('ajaxStart', function(e) {
    //     $.blockUI({
    //         message: '<p style="padding-top:15px;font-size:15px">Please wait <i class="fas iconsminds-arrow-around"></i></p>'
    //     });
    // });
    // $(document).on('ajaxComplete', function(e) {
    //     $.unblockUI();
    // });
    $('#client_id').change(function(e) {
        e.preventDefault();
        var contact_id = $(this).val();
        if (contact_id != '') {
            $.ajax({
                url: "/properties/contact",
                type: "POST",
                dataType: 'json',
                cache: false,
                data: {
                    contact_id: contact_id
                },
                success: function(json) {
                    console.log(json['data'][0]['company']['company_name']);
                    if (json['success']) {
                        $('#client_first_name').val(json['data'][0]['first_name']);
                        $('#client_last_name').val(json['data'][0]['last_name']);
                        $('#client_phone').val(json['data'][0]['phone']);
                        $('#client_email').val(json['data'][0]['email']);
                        $('#client_company_name').val(json['data'][0]['company']['company_name']);
                        $('#client_address').val(json['data'][0]['address']['line1']);
                        $('#client_city').val(json['data'][0]['address']['line2']);
                        $('#client_country').val(json['data'][0]['address']['country_name']);
                        $('#client_parish').val(json['data'][0]['address']['city_name']);

                    }

                }
            });
        }

    });
    function fillAppraiserFields(data) {
        if (!data) {
            return;
        }
        var addr = data.address || {};
        $('#appraiser_first_name').val(data.first_name || '');
        $('#appraiser_last_name').val(data.last_name || '');
        $('#appraiser_phone').val(data.phone || '');
        $('#appraiser_email').val(data.email || '');
        $('#appraiser_company_name').val(data.company_name || '');
        $('#appraiser_address').val(addr.line1 || '');
        $('#appraiser_city').val(addr.line2 || '');
        $('#appraiser_country').val(addr.country_name || '');
        $('#appraiser_parish').val(addr.city_name || '');
    }

    function loadAppraiserDetails(appraiserId) {
        if (!appraiserId || appraiserId === '0') {
            return;
        }
        $.ajax({
            url: "{{ route('valuations.users') }}",
            type: 'POST',
            dataType: 'json',
            cache: false,
            data: {
                _token: CSRF_TOKEN,
                appraiser_id: appraiserId
            },
            success: function(json) {
                if (json && json.success && json.data) {
                    fillAppraiserFields(json.data);
                }
            },
            error: function(xhr) {
                var message = 'Could not load appraiser details.';
                if (xhr.responseJSON && xhr.responseJSON.error) {
                    message = xhr.responseJSON.error;
                }
                toastr.error('Error', message);
            }
        });
    }

    $('#appraiser_id').on('change', function(e) {
        e.preventDefault();
        loadAppraiserDetails($(this).val());
    });

    loadAppraiserDetails($('#appraiser_id').val());
    $('#supervisor_id').change(function(e) {
        // alert('hi');
        e.preventDefault();
        var supervisor_id = $(this).val();
        // alert(appraiser_id);
        if (supervisor_id != '') {
            $.ajax({
                url: "/valuations/users",
                type: "POST",
                dataType: 'json',
                cache: false,
                data: {
                    appraiser_id: supervisor_id
                },
                success: function(json) {
                    if (json['success']) {
                        $('#supervisor_first_name').val(json['data']['first_name']);
                        $('#supervisor_last_name').val(json['data']['last_name']);
                        $('#supervisor_phone').val(json['data']['phone']);
                        $('#supervisor_email').val(json['data']['email']);
                        $('#supervisor_address').val(json['data']['address']);
                        $('#supervisor_company_name').val(json['data']['company_name']);
                        $('#supervisor_address').val(json['data']['address']['line1']);
                        $('#supervisor_city').val(json['data']['address']['line2']);
                        $('#supervisor_country').val(json['data']['address']['country_name']);
                        $('#supervisor_parish').val(json['data']['address']['city_name']);
                    }

                }
            });
        }

    });
    $('#applicant_id').change(function(e) {
        e.preventDefault();
        var applicant_id = $(this).val();
        if (applicant_id != '') {
            $.ajax({
                url: "/properties/contact",
                type: "POST",
                dataType: 'json',
                cache: false,
                data: {
                    contact_id: applicant_id
                },
                success: function(json) {
                    if (json['success']) {
                        $('#applicant_id1').val(applicant_id);
                        $('#applicant_first_name').val(json['data'][0]['first_name']);
                        $('#applicant_last_name').val(json['data'][0]['last_name']);
                        $('#applicant_phone').val(json['data'][0]['phone']);
                        $('#applicant_email').val(json['data'][0]['email']);
                        $('#applicant_company_name').val(json['data'][0]['company']['company_name']);
                        $('#applicant_address').val(json['data'][0]['address']['line1']);
                        $('#applicant_city').val(json['data'][0]['address']['line2']);
                        $('#applicant_country').val(json['data'][0]['address']['country_name']);
                        $('#applicant_parish').val(json['data'][0]['address']['city_name']);
                    }

                }
            });
        }

    });
    $('#btn-save-contact').on('click', function() {
        var form = document.getElementById('contactForm');
        var formData = new FormData(form);
        $.blockUI({
            message: '<p style="padding-top:15px;font-size:15px">Please wait <i class="fas iconsminds-arrow-around"></i></p>'
        });
        $.ajax({
            url: "{{ route('valuations.save-contact') }}",
            type: 'POST',
            dataType: 'json',
            data: formData,
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            cache: false,
            contentType: false,
            processData: false,
            success: function(json) {
                if (json && json.success && json.redirect_url) {
                    window.location.href = json.redirect_url;
                    return;
                }
                alert('Contact not saved. Please try again.');
            },
            error: function(xhr) {
                var message = 'Contact not saved. Please try again.';
                if (xhr.responseJSON && xhr.responseJSON.error) {
                    message = xhr.responseJSON.error;
                }
                alert(message);
            },
            complete: function() {
                $.unblockUI();
            }
        });
    });
    $('#same_as_client').change(function() {
        if (this.checked) {
            if ($(this).prop("checked") == true) {
                var client_id = $('#client_id').val();
                var client_first_name = $('#client_first_name').val();
                var client_last_name = $('#client_last_name').val();
                var client_company_name = $('#client_company_name').val();
                var client_phone = $('#client_phone').val();
                var client_email = $('#client_email').val();
                var client_address = $('#client_address').val();
                var client_city = $('#client_city').val();
                var client_region = $('#client_region').val();
                var client_country = $('#client_country').val();
                var client_parish = $('#client_parish').val();
                // alert(client_id);
                // $('#applicant_id').select2-single(client_id);
                // $('select[name^="applicant_id"] option[value=client_id]').attr("selected","selected");
                $('#applicant_id').val(client_id);
                $('#applicant_id1').val(client_id);
                $('#applicant_first_name').val(client_first_name);
                $('#applicant_last_name').val(client_last_name);
                $('#applicant_company_name').val(client_company_name);
                $('#applicant_phone').val(client_phone);
                $('#applicant_email').val(client_email);
                $('#applicant_address').val(client_address);
                $('#applicant_city').val(client_city);
                $('#applicant_region').val(client_region);
                $('#applicant_country').val(client_country);
                $('#applicant_parish').val(client_parish);

            }
        } else {
            // $('#applicant_id').val('');
            // $('#applicant_id1').val('');
            // $('#applicant_first_name').val('');
            // $('#applicant_last_name').val('');
            // $('#applicant_company_name').val('');
            // $('#applicant_phone').val('');
            // $('#applicant_email').val('');
            // $('#applicant_address').val('');
            // $('#applicant_city').val('');
            // $('#applicant_region').val('');
            // $('#applicant_country').val('');
        }
        //$('#textbox1').val(this.checked);
    });
    // $("#land_area_gross,#road_reserve").on('change',function(){
    //     var gross = $("#land_area_gross").val();
    //     var road = $("#road_reserve").val();
    //     var net="";
    //     if(gross.match(/^\d+$/)) {
    //         var net = gross;
    //         if(road!="" && (road.match(/^\d+$/) ))
    //         {
    //             var net = gross - road;
    //         }
    //     }
    //     $("#land_area_net").val(net.toLocaleString());
    // });
    $("#client_country").on('change', function() {
        var country = $('#client_country :selected').text();
        // var country = $("#client_country").val();
        if ($.trim(country).toUpperCase() == 'BARBADOS') {
            $("#client_parish_id").show()
        } else {
            $("#client_parish_id").hide()
        }
    });
    $("#appraiser_country").on('change', function() {
        var country = $("#appraiser_country :selected").text();
        if ($.trim(country).toUpperCase() == 'BARBADOS') {
            $("#appraiser_parish_id").show()
        } else {
            $("#appraiser_parish_id").hide()
        }
    });
    $("#supervisor_country").on('change', function() {
        var country = $("#supervisor_country :selected").text();
        if ($.trim(country).toUpperCase() == 'BARBADOS') {
            $("#supervisor_parish_id").show()
        } else {
            $("#supervisor_parish_id").hide()
        }
    });
    $("#applicant_country").on('change', function() {
        var country = $("#applicant_country :selected").text();
        if ($.trim(country).toUpperCase() == 'BARBADOS') {
            $("#applicant_parish_id").show()
        } else {
            $("#applicant_parish_id").hide()
        }
    });
    $("#property_county").on('change', function() {
        var country = $("#property_county :selected").text();
        if ($.trim(country).toUpperCase() == 'BARBADOS') {
            $("#property_parish_id").show()
        } else {
            $("#property_parish_id").hide()
        }
    });
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.blockUI/2.70/jquery.blockUI.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.0.2/js/toastr.min.js"></script>
<script>
    $(document).ready(function() {
        var counter = 2;
        // $(".order-list").find("tr:last").remove();

        replaceWithCommas();

    });
    $(".number").on("focusout", function() {
        // if($(this).val().match(/[0-9]/g) != null) {
        //     $(this).val($(this).val().replace(/,/g, ""));
        // }
        $(this).val($(this).val().replace(/(\d)(?=(\d\d\d)+(?!\d))/g, "$1,"));
    });

    function replaceWithCommas() {
        $(".number").each(function() {
            $(this).val($(this).val().replace(/(\d)(?=(\d\d\d)+(?!\d))/g, "$1,"));

        });
    }
    $(".order-list").on("click", ".ibtnDel", function(event) {
        $(this).closest("tr").remove();
        counter -= 1
    });

    // $('#us2-address').append('.pac-container');
    // $(".pac-container").parent()
    //     .css({position: "relative"});

    // $(document).mouseup(function(e) {
    //     var $target = $(e.target);
    //     // get any forms with changes that are not the current form or do not contain the clicked element
    //     var $otherFormsWithChanges = $('.pending').filter(function() {
    //         var $this=$(this);
    //         return $this.hasClass('pending') && (!$this.is($target) || $this.has($target).length !=0);
    //     });
    //     // if another form has a change, thow up a message
    //     // allow the user to go back to the form or ignore the changes
    //     if ($otherFormsWithChanges.length > 0 && $otherFormsWithChanges.has($target).length===0 ) {
    //         var c = confirm("You have unsaved changes.\n\n Click cancel to go back to the unsaved form or OK to ignore");
    //         c ? $otherFormsWithChanges.removeClass('pending') : $otherFormsWithChanges.find('input, select, textarea').focus();
    //     }
    // });

    $('.property-form').on('keyup change', 'input, textarea', function() {
        $(this).closest('.property-form').addClass('pending');
    });

    $('.save').click(function() {
        // save data...
        $(this).closest('.property-form').removeClass('pending');
    });
    $('#clear').change(function() {
        if (this.checked) {
            if ($(this).prop("checked") == true) {
                $('#appraiser_id').select2("val", "0");
                $('#appraiser_first_name').val('');
                $('#appraiser_company_name').val('');
                $('#appraiser_last_name').val('');
                $('#appraiser_phone').val('');
                $('#appraiser_address').val('');
                $('#appraiser_city').val('');
                $('#appraiser_country').val('');
                $('#appraiser_parish').val('');
                $('#appraiser_email').val('');
            }
        }
        //$('#textbox1').val(this.checked);
    });
</script>
<script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
{{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.6/umd/popper.min.js" integrity="sha384-wHAiFfRlMFy6i5SRaxvfOCifBUQy1xHdJ/yoi7FRNXMRBu5WHdZYu1hA6ZOblgut" crossorigin="anonymous"></script>--}}
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/js/bootstrap.min.js" integrity="sha384-B0UglyR+jN6CkvvICOB2joaf5I4l3gm9GU6Hc1og6Ls7i6U/mkkaduKaBhlAXv9k" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.blockUI/2.70/jquery.blockUI.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.0.2/js/toastr.min.js"></script>
@stop









