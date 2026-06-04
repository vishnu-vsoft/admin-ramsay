@extends('layouts.app')

@section('page-title', __('Valuations'))
@section('page-heading', __('Create New Valuation'))

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('roles.index') }}">  {{ __('Valuations') }}</a>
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
    .pac-container{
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
            <div class="card mb-4" id="property-details">
                {!! Form::open([ 'route'=>'save-valuation-secondpage','method' => 'POST','class'=>'property-form','id'=>'form4','enctype'=>'multipart/form-data']) !!}
                <div class="card-body" id="">
                    <div class="row">
                        <div class="col-md-12">
                            <h5 class=""><b>Property</b>
                            </h5>
                            <hr>
                        </div>

                        <div class="form-group col-md-12" @if(@$property!='') readonly @endif>
                            <label for="name">@lang('Title Reference')</label>

                            <input type="text" class="form-control" name="title_reference" id="title_reference"  value="{{$reference??''}}" @if(@$reference!='')  @endif>
                        </div>
                        <div class="form-group col-md-12">
                            <label for="name">@lang('Street Address')</label>
                            <input type="text" class="form-control" name="property_street_address" id="street_address"  value="{{isset($property->property_street_address)?$property->property_street_address:''}}" @if(@$property->property_street_address!='')  @endif>
                        </div>
                        <!-- <div class="form-group col-md-12">
                            <label for="name">@lang('Legal Description')</label>
                    <input type="text" class="form-control" name="legal_description" id="legal_description"  value="{{@$address}}" @if(@$address!='')  @endif>
                                                    </div> -->
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Property No')</label>
                            <input type="text" class="form-control" name="property_no" id="property_no"   value="{{@$property->property_no}}" @if(@$property!='')  @endif>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Apartment No')</label>
                            <input type="text" class="form-control" name="property_apartment_no" id="property_apartment_no"   value="{{@$property->property_apartment_no}}" @if(@$property!='')  @endif>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('City')</label>
                            <input type="text" class="form-control" name="property_city" id="property_city"  value="{{@$property->property_city}}" @if(@$property!='')  @endif>
                        </div>
                        <div class="form-group col-md-3" id="property_parish_id">
                            <label for="name">@lang('Parish')</label>
                            <select class="form-control  " id="property_parish"  name="property_parish" data-width="100%" @if(@$property!='')  @endif>
                                <option value="" label="&nbsp;">-----------</option>
                                @if(isset($cities))
                                    @foreach($cities as $city)
                                        <option value="{{$city->name}}" @if(@$property->property_parish==$city->name) selected @endif>{{$city->name}}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Country')</label>
                            <select class="form-control " id="property_county"  name="property_county" data-width="100%" @if(@$property!='')  @endif>
                                <option value="" label="&nbsp;">-----------</option>
                                @if(isset($countries))
                                    @foreach($countries as $country)
                                        <option value="{{$country->name}}"  @if(@$country->name=='Barbados')
                                        selected @endif>{{$country->name}}</option>
                                    @endforeach
                                @endif
                            </select>
                            {{--<input type="text" class="form-control" name="property_county" id="property_county" placeholder=""  value="{{@$property->property_county}}">--}}
                        </div>


                        {{--<div class="col-md-6">--}}
                            {{--<div id="map"></div>--}}

                        {{--</div>--}}
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Latitude')</label>
                            <input type="text" class="form-control" name="property_latitude" id="us2-lat"   value="{{@$property->property_latitude}}" @if(@$property!='')  @endif>
                            <input type="hidden" class="form-control" name="valuation_id"   id="valuation_id"  value="{{$valuation->id}}">

                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Longitude')</label>
                            <input type="text" class="form-control" name="property_longitude" id="us2-lon"   value="{{@$property->property_longitude}}" @if(@$property!='')  @endif>
                        </div>
                        <div class="form-group col-md-12">
                            <div class="" id="us2" style="height: 400px"></div>
                            @if(@$valuation->gmap_address!='')
                                @php
                                    $location  = @$valuation->gmap_address
                                @endphp
                            @else
                                @php
                                    $location  = 'Suite 3 Welches St. Thomas, BB22025, Barbados';
                                @endphp
                            @endif
                            {{--                                        <input id="find" type="text" placeholder="Type in an address" name="gmap_address" value="{{@$location}}" style="width: 40%;margin-top: 5px"/>--}}
                            <input type="text" class="form-control pac-target-input" id="us2-address" placeholder="Enter a location" autocomplete="off" value="{{$location}}"  name="gmap_address" style="margin-top: 5px" @if(@$property!='')  @endif>

                        </div>

                        {{--                        <div class="form-group col-md-12">--}}
{{--                            <div class="map_canvas" style="height: 400px"></div>--}}
{{--                            @if(@$valuation->gmap_address!='')--}}
{{--                                @php--}}
{{--                                    $location  = @$valuation->gmap_address--}}
{{--                                @endphp--}}
{{--                            @else--}}
{{--                                @php--}}
{{--                                    $location  = 'Suite 3 Welches St. Thomas, BB22025, Barbados';--}}
{{--                                @endphp--}}
{{--                            @endif--}}
{{--                            <input id="geocomplete" type="text" placeholder="Type in an address" name="gmap_address" value="{{@$location}}" style="width: 40%;margin-top: 5px"/>--}}
{{--                            <input id="find" type="button" value="find" />--}}
{{--                        </div>--}}

                        {{--<div class="form-group col-md-3">--}}
                            {{--<label for="name">@lang('Cadastral No')</label>--}}
                            {{--<input type="text" class="form-control" name="property_cadastral_no" id="property_cadastral_no" placeholder=""  value="{{@$property->property_cadastral_no}}">--}}
                        {{--</div>--}}
                        {{--<div class="form-group col-md-3">--}}
                            {{--<label for="name">@lang('House No')</label>--}}
                            {{--<input type="text" class="form-control" name="property_house_no" id="property_house_no" placeholder=""  value="{{@$property->property_house_no}}">--}}
                        {{--</div>--}}


                        {{--<div class="form-group col-md-3">--}}
                            {{--<label for="name">@lang('Block No')</label>--}}
                            {{--<input type="text" class="form-control" name="property_block_no" id="property_block_no" placeholder=""  value="{{@$property->property_block_no}}">--}}
                        {{--</div>--}}
                        {{--<div class="form-group col-md-3">--}}
                            {{--<label for="name">@lang('Parcel')</label>--}}
                            {{--<input type="text" class="form-control" name="property_parcel" id="property_parcel" placeholder=""  value="{{@$property->property_parcel}}">--}}
                        {{--</div>--}}
                        {{--<div class="form-group col-md-3">--}}
                            {{--<label for="name">@lang('Volume')</label>--}}
                            {{--<input type="text" class="form-control" name="property_volume" id="property_volume" placeholder=""  value="{{@$property->property_volume}}">--}}
                        {{--</div>--}}
                        {{--<div class="form-group col-md-3">--}}
                            {{--<label for="name">@lang('Folio')</label>--}}
                            {{--<input type="text" class="form-control" name="property_folio" id="property_folio" placeholder=""  value="{{@$property->property_folio}}">--}}
                        {{--</div>--}}
                        <div class="form-group col-md-12">
                            <label for="name">@lang('Is there a caveat on the property title')</label><br>
                            <div class="custom-control custom-radio" >
                                <input type="radio" id="customRadio1" name="caveat_property_title" class="custom-control-input" value="yes"
                                @if(@$property->caveat_property_title=='yes') checked @endif>
                                <label class="custom-control-label" for="customRadio1">Yes</label>
                            </div>
                            <div class="custom-control custom-radio" >
                                <input type="radio" id="customRadio2" name="caveat_property_title" class="custom-control-input" value="no"  @if(@$property->caveat_property_title=='no') checked @endif>
                                <label class="custom-control-label" for="customRadio2">No</label>
                            </div>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="name">@lang('Purpose of Appraisel')</label>
                            @if(isset($features_subgrp))
                                @foreach($features_subgrp as $subgrp)
                                    @if($subgrp->option_name=='Purpose of Appraisel' && $subgrp->type=='checkbox')
                                        @php
                                            $selected ='';
                                        @endphp
                                        @if(@$property->purpose_of_appraisal!='' || @$property->purpose_of_appraisal!=NULL)
                                            @for($i=0;$i<@(count(@$property->purpose_of_appraisal));$i++)
                                                @php
                                                    if(@$property->purpose_of_appraisal[$i]->id==$subgrp->id)
                                                    {
                                                    $selected = 'checked';
                                                    break;
                                                    }
                                                   @endphp
                                                 @endfor
                                                @endif
                            <div class="form-check">
                                <input type="checkbox" id="purpose_of_appraisel" {{@$selected}} name="purpose_of_appraisal[]" class="form-check-input" value="{{@$subgrp->id}}">
                                <label class="" for="purpose_of_appraisel">{{@$subgrp->name}}</label>
                            </div>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                        @php
                            $others_value ='';
                        @endphp
                        @if(@$property->purpose_of_appraisal!='')
                            @for($i=0;$i<count(@$property->purpose_of_appraisal);$i++)
                                @php
                                    if(@$property->purpose_of_appraisal[$i]->Others!='')
                                    {
                                    $others_value = @$property->purpose_of_appraisal[$i]->Others;
                                    break;
                                    }
                                @endphp
                            @endfor
                        @endif
                        <div class="form-group col-md-6">
                            <label for="name">@lang('Explanation for others')</label>
                            <textarea class="form-control" name="purpose_of_appraisal_others" id="purpose_of_appraisal_others" rows="2">{{@$others_value}}</textarea>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="name">@lang('Property Right Appraisal')</label>
                            @if(isset($features_subgrp))
                                @foreach($features_subgrp as $subgrp)
                                    @if($subgrp->option_name=='Property Right Appraisal' && $subgrp->type=='checkbox')
                                        @php
                                            $selected ='';
                                        @endphp
                                        @if(@$property->property_right_appraisel!='')
                                            @for($i=0;$i<count(@$property->property_right_appraisel);$i++)
                                                @php
                                                    if(@$property->property_right_appraisel[$i]->id==$subgrp->id)
                                                    {
                                                    $selected = 'checked';
                                                    break;
                                                    }
                                                @endphp
                                            @endfor
                                        @endif
                                        <div class="form-check  col-md-12">
                                            <input class="form-check-input" type="checkbox" id="{{$subgrp->name}}" {{$selected}}  name="property_right_appraisel[]" value="{{$subgrp->id}}">
                                            <label class="" for="{{$subgrp->name}}">{{$subgrp->name}}</label>
                                        </div>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                        <div class="form-group col-md-4">
                            <label for="name">@lang('Intended use of Appraisals')</label>
                            @if(isset($features_subgrp))
                                @foreach($features_subgrp as $subgrp)
                                    @if($subgrp->option_name=='Intended use of Appraisal' && $subgrp->type=='checkbox')
                                        @php
                                            $selected ='';
                                        @endphp
                                        @if(@$property->intended_use_of_appraisal!='')
                                            @for($i=0;$i<count(@$property->intended_use_of_appraisal);$i++)
                                                @php
                                                    if(@$property->intended_use_of_appraisal[$i]->id==$subgrp->id)
                                                    {
                                                    $selected = 'checked';
                                                    break;
                                                    }
                                                @endphp
                                            @endfor
                                        @endif
                                        <div class="form-check col-md-12">
                                            <input class="form-check-input" type="checkbox" id="{{$subgrp->name}}" {{$selected}}  name="intended_use_of_appraisal[]" value="{{$subgrp->id}}">
                                            <label class="" for="{{$subgrp->name}}">{{$subgrp->name}}</label>
                                        </div>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                        @php
                            $intended_others_value ='';
                        @endphp
                        @if(@$property->intended_use_of_appraisal!='')
                            @for($i=0;$i<count(@$property->intended_use_of_appraisal);$i++)
                                @php
                                    if(@$property->intended_use_of_appraisal[$i]->Other!='')
                                    {
                                    $intended_others_value = @$property->intended_use_of_appraisal[$i]->Other;
                                    break;
                                    }
                                @endphp
                            @endfor
                        @endif
                        <div class="form-group col-md-4">
                            <label for="name">@lang('Intended users')</label>
                            <textarea class="form-control" name="intended_users" id="intended_users" rows="2">{{$intended_others_value}}</textarea>

                        </div>
                        <div class="form-group col-md-4">
                            <label for="name">@lang('Requested By')</label><br>
                            @if(isset($features_subgrp))
                                @foreach($features_subgrp as $requested_by)
                                    @if($requested_by->option_name=='Requested By' && $requested_by->type=='checkbox')
                            <div class="custom-control custom-radio" >
                                <input type="radio" id="requested_by{{$requested_by->name}}" name="requested_by" class="custom-control-input" @if(@$property->requested_by->id==$requested_by->id) checked @endif value="{{$requested_by->id}}">
                                <label class="custom-control-label" for="requested_by{{$requested_by->name}}">{{$requested_by->name}}</label>
                            </div>
                                    @endif
                                @endforeach
                            @endif
                        </div>

                        <div class="form-group col-md-8">
                            <label for="name">@lang('Intended users')</label>
                            <textarea class="form-control" name="intended_users_for_request" id="intended_users_for_request" rows="2">{{@$property->requested_by->clients_above}}</textarea>
                        </div>
                        <div class="form-group col-md-12">
                            <label for="name">@lang('This Appraisal Report Represents the market value')</label><br>
                            @if(isset($features_subgrp))
                                @foreach($features_subgrp as $requested_by)
                                    @if($requested_by->option_name=='This Appraisal Report Represents the market value' && $requested_by->type=='checkbox')
                                        @php
                                            $selected ='';
                                        @endphp
                                        @if(@$property->appraisel_market_value!='')
                                            @for($i=0;$i<count(@$property->appraisel_market_value);$i++)
                                                @php
                                                    if(@$property->appraisel_market_value[$i]->id==$requested_by->id)
                                                    {
                                                    $selected = 'checked';
                                                    break;
                                                    }
                                                @endphp
                                            @endfor
                                        @endif
                            <div class="form-check">
                                <input type="checkbox" id="appraisel_market_value_current" name="appraisel_market_value[]" {{$selected}} class="form-check-input" value="{{$requested_by->id}}">
                                <label class="" for="appraisel_market_value_current">{{$requested_by->name}}</label>
                            </div>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                        <div class="form-group col-md-12">
                            <label for="name">@lang('Is the Subject A Fractional Interest,Physical Segment or Partial Holding?(if yes,Comments Required)')</label><br>
                            <div class="custom-control custom-radio" >
                                <input type="radio" id="subject_of_interest_yes" name="subject_of_interest" class="custom-control-input" value="no" @if(@$property->subject_of_interest=='no') checked @endif>
                                <label class="custom-control-label" for="subject_of_interest_yes" >No</label>
                            </div>
                            <div class="custom-control custom-radio" >
                                <input type="radio" id="subject_of_interest_no" name="subject_of_interest" class="custom-control-input" value="yes" @if(@$property->subject_of_interest=='yes') checked @endif>
                                <label class="custom-control-label" for="subject_of_interest_no">Yes</label>
                            </div>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="name">@lang('Existing use')</label>
                            <select class="form-control" name="existing_use" id="existing_use">
                                <option value="">Select</option>
                                @if(isset($category))
                                    @foreach($category as $cat)
                                        <option value="{{$cat->id}}" @if(@$valuation->existing_use==$cat->id) selected @endif>{{$cat->name}}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="name">@lang('Occupied By')</label>
                           <input type="text" class="form-control" name="occupied_by" id="occupied_by" value="{{$valuation->occupied_by}}">
                        </div>
                        <div class="form-group col-md-6">
                            <label for="name">@lang('Highest and best use of subject property')</label><br>
                            @if(isset($features_subgrp))
                                @foreach($features_subgrp as $subject_property_use)
                                    @if($subject_property_use->option_name=='Highest and best use of subject property' && $subject_property_use->type=='checkbox' )
                                        @php
                                            $selected ='';
                                        @endphp
                                        @if(@$property->highest_and_best_use_property!='')
                                            @for($i=0;$i<count(@$property->highest_and_best_use_property);$i++)
                                                @php
                                                    if(@$property->highest_and_best_use_property[$i]->id==$subject_property_use->id)
                                                    {
                                                    $selected = 'checked';
                                                    break;
                                                    }
                                                @endphp
                                            @endfor
                                        @endif
                            <div class="form-check">
                                <input type="checkbox" id="highest_and_best_use_property{{$subject_property_use->name}}" {{$selected}} name="highest_and_best_use_property[]" class="form-check-input" value="{{$subject_property_use->id}}">
                                <label class="" for="highest_and_best_use_property{{$subject_property_use->name}}">{{$subject_property_use->name}}</label>
                            </div>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                        @php
                            $highest_and_best_use_property_value ='';
                        @endphp
                        @if(@$property->highest_and_best_use_property!='')
                            @for($i=0;$i<count(@$property->highest_and_best_use_property);$i++)
                                @php
                                    if(@$property->highest_and_best_use_property[$i]->Others!='')
                                    {
                                    $highest_and_best_use_property_value = @$property->highest_and_best_use_property[$i]->Others;
                                    break;
                                    }
                                @endphp
                            @endfor
                        @endif
                        <div class="form-group col-md-6">
                            <label for="name">@lang('Explanation for others')</label>
                            <textarea class="form-control" name="highest_and_best_use_property_others" id="highest_and_best_use_property_others" rows="2">{{@$highest_and_best_use_property_value}}</textarea>
                        </div>
                        <div class="form-group col-md-12">
                            <label for="name">@lang('Comments on Property Details')</label>
                            <textarea class="form-control" name="property_details_comments" id="property_details_comments" rows="4">{{$valuation->comment_property_details}}</textarea>
                        </div>
                    </div>
                    <!-- <button type="submit" class="btn btn-primary mb-0 float-right save" id="save4">SAVE</button> -->
                </div>
                <!-- {!! Form::close() !!} -->
            </div>
            <div class="card mb-4" id="neighbourhood-details">
                <!-- {!! Form::open([ 'route'=>'save-valuations-neighbourhood','method' => 'POST','class'=>'property-form','id'=>'form5','enctype'=>'multipart/form-data']) !!} -->
                <div class="card-body" id="">
                    <div class="row">
                        <div class="col-md-12">
                            <h5 class=""><b>Neighbourhood</b>
                            </h5>
                            <hr>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="name">@lang('Nature of District')</label>
                            @if(isset($features_subgrp))
                                @foreach($features_subgrp as $subgrp)
                                    @if($subgrp->option_name=='Nature of District' && $subgrp->type=='checkbox' )
                                        @php
                                            $selected ='';
                                        @endphp
                                        @if(@$neighbourhood->nature_of_district!='')
                                            @for($i=0;$i<count(@$neighbourhood->nature_of_district);$i++)
                                                @php
                                                    if(@$neighbourhood->nature_of_district[$i]->id==$subgrp->id)
                                                    {
                                                    $selected = 'checked';
                                                    break;
                                                    }
                                                @endphp
                                            @endfor
                                        @endif
                                        <div class="form-check col-md-12">
                                            <input class="form-check-input" type="checkbox" id="nature{{$subgrp->name}}" {{$selected}} name="nature_of_district[]" value="{{$subgrp->id}}">
                                            <label class="" for="nature{{$subgrp->name}}">{{$subgrp->name}}</label>
                                        </div>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                        @php
                            $nature_of_district_value ='';
                        @endphp
                        @if(@$neighbourhood->nature_of_district!='')
                            @for($i=0;$i<count(@$neighbourhood->nature_of_district);$i++)
                                @php
                                    if(@$neighbourhood->nature_of_district[$i]->Other!='')
                                    {
                                    $nature_of_district_value = @$neighbourhood->nature_of_district[$i]->Other;
                                    break;
                                    }
                                @endphp
                            @endfor
                        @endif
                        <div class="form-group col-md-5">
                            <label for="name">@lang('Others')</label>
                                <textarea class="form-control" name="nature_of_district_others" id="nature_of_district_others" rows="3">{{@$nature_of_district_value}}</textarea>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="name">@lang('Trend of District')</label>
                            @if(isset($features_subgrp))
                                @foreach($features_subgrp as $subgrp)
                                    @if($subgrp->option_name=='Trend of District' && $subgrp->type=='checkbox' )
                                        @php
                                            $selected ='';
                                        @endphp
                                        @if(@$neighbourhood->trend_of_district!='')
                                            @for($i=0;$i<count(@$neighbourhood->trend_of_district);$i++)
                                                @php
                                                    if(@$neighbourhood->trend_of_district[$i]->id==$subgrp->id)
                                                    {
                                                    $selected = 'checked';
                                                    break;
                                                    }
                                                @endphp
                                            @endfor
                                        @endif
                                        <div class="form-check col-md-12">
                                            <input class="form-check-input" type="checkbox" id="trend{{$subgrp->name}}" {{$selected}} name="trend_of_district[]" value="{{$subgrp->id}}">
                                            <label class="" for="trend{{$subgrp->name}}">{{$subgrp->name}}</label>
                                        </div>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                        @php
                            $trend_of_district_value ='';
                        @endphp
                        @if(@$neighbourhood->trend_of_district!='')
                            @for($i=0;$i<count(@$neighbourhood->trend_of_district);$i++)
                                @php
                                    if(@$neighbourhood->trend_of_district[$i]->Other!='')
                                    {
                                    $trend_of_district_value = @$neighbourhood->trend_of_district[$i]->Other;
                                    break;
                                    }
                                @endphp
                            @endfor
                        @endif
                        <div class="form-group col-md-5">
                            <label for="name">@lang('Others')</label>
                            <textarea class="form-control" rows="3" name="trend_of_district_others" id="trend_of_district_others">{{@$trend_of_district_value}}</textarea>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="name">@lang('Built Up')</label>
                            @if(isset($features_subgrp))
                                @foreach($features_subgrp as $built_up)
                                    @if($built_up->option_name=='Built Up' && $built_up->type=='checkbox' )
                                        @php
                                            $selected ='';
                                        @endphp
                                        @if(@$neighbourhood->built_up!='')
                                            @for($i=0;$i<count(@$neighbourhood->built_up);$i++)
                                                @php
                                                    if(@$neighbourhood->built_up[$i]->id==$built_up->id)
                                                    {
                                                    $selected = 'checked';
                                                    break;
                                                    }
                                                @endphp
                                            @endfor
                                        @endif
                            <div class="form-check col-md-12">
                                <input class="form-check-input" type="checkbox" id="built_up{{$built_up->name}}" {{$selected}} name="built_up[]" value="{{$built_up->id}}">
                                <label class="" for="built_up{{$built_up->name}}">{{$built_up->name}}</label>
                            </div>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                        @php
                            $built_up_value ='';
                        @endphp
                        @if(@$neighbourhood->built_up!='')
                            @for($i=0;$i<count(@$neighbourhood->built_up);$i++)
                                @php
                                    if(@$neighbourhood->built_up[$i]->Other!='')
                                    {
                                    $built_up_value = @$neighbourhood->built_up[$i]->Other;
                                    break;
                                    }
                                @endphp
                            @endfor
                        @endif
                        <div class="form-group col-md-5">
                            <label for="name">@lang('Others')</label>
                            <textarea class="form-control" rows="3" name="built_up_others" id="built_up_others">{{@$built_up_value}}</textarea>
                        </div>
                        <br>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <h5 class="">Conformity
                            </h5>
                            <br>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="name">@lang('Age')</label>
                            @if(isset($features_subgrp))
                                @foreach($features_subgrp as $age)
                                    @if($age->option_name=='Age' && $age->type=='checkbox')
                                        @php
                                            $selected ='';
                                        @endphp
                                        @if(@$neighbourhood->confirmity_age!='')
                                            @for($i=0;$i<count(@$neighbourhood->confirmity_age);$i++)
                                                @php
                                                    if(@$neighbourhood->confirmity_age[$i]->id==$age->id)
                                                    {
                                                    $selected = 'checked';
                                                    break;
                                                    }
                                                @endphp
                                            @endfor
                                        @endif
                                        <div class="form-check col-md-12">
                                            <input class="form-check-input" type="checkbox" id="confirmity_age{{$age->name}}" {{$selected}} name="confirmity_age[]" value="{{$age->id}}">
                                            <label class="" for="confirmity_age{{$age->name}}">{{$age->name}}</label>
                                        </div>
                                    @endif
                                @endforeach
                            @endif

                            @php
                                $confirmity_age_value ='';
                            @endphp
                            @if(@$neighbourhood->confirmity_age!='')
                                @for($i=0;$i<count(@$neighbourhood->confirmity_age);$i++)
                                    @php
                                        if(@$neighbourhood->confirmity_age[$i]->Other!='')
                                        {
                                        $confirmity_age_value = @$neighbourhood->confirmity_age[$i]->Other;
                                        break;
                                        }
                                    @endphp
                                @endfor
                            @endif
                            <label for="name">@lang('Others')</label>
                            <textarea class="form-control" name="age_others" id="age_others" rows="3">{{@$confirmity_age_value}}</textarea>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="name">@lang('Condition')</label>
                            @if(isset($features_subgrp))
                                @foreach($features_subgrp as $condition)
                                    @if($condition->option_name=='Confirmity Condition' && $condition->type=='checkbox' )
                                        @php
                                            $selected ='';
                                        @endphp
                                        @if(@$neighbourhood->confirmity_condition!='')
                                            @for($i=0;$i<count(@$neighbourhood->confirmity_condition);$i++)
                                                @php
                                                    if(@$neighbourhood->confirmity_condition[$i]->id==$condition->id)
                                                    {
                                                    $selected = 'checked';
                                                    break;
                                                    }
                                                @endphp
                                            @endfor
                                        @endif
                                        <div class="form-check col-md-12">
                                            <input class="form-check-input" type="checkbox" id="confirmity_condition{{$condition->id}}" {{$selected}} name="confirmity_condition[]" value="{{$condition->id}}">
                                            <label class="" for="confirmity_condition{{$condition->id}}">{{$condition->name}}</label>
                                        </div>
                                    @endif
                                @endforeach
                            @endif

                            @php
                                $confirmity_condition_value ='';
                            @endphp
                            @if(@$neighbourhood->confirmity_condition!='')
                                @for($i=0;$i<count(@$neighbourhood->confirmity_condition);$i++)
                                    @php
                                        if(@$neighbourhood->confirmity_condition[$i]->Other!='')
                                        {
                                        $confirmity_condition_value = @$neighbourhood->confirmity_condition[$i]->Other;
                                        break;
                                        }
                                    @endphp
                                @endfor
                            @endif
                            <label for="name">@lang('Others')</label>
                            <textarea class="form-control" rows="3" name="confirmity_condition_others" id="confirmity_condition_others">{{@$confirmity_condition_value}}</textarea>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="name">@lang('Size')</label>
                            @if(isset($features_subgrp))
                                @foreach($features_subgrp as $size)
                                    @if($size->option_name=='Size' && $size->type=='checkbox' )
                                        @php
                                            $selected ='';
                                        @endphp
                                        @if(@$neighbourhood->confirmity_size!='')
                                            @for($i=0;$i<count(@$neighbourhood->confirmity_size);$i++)
                                                @php
                                                    if(@$neighbourhood->confirmity_size[$i]->id==$size->id)
                                                    {
                                                    $selected = 'checked';
                                                    break;
                                                    }
                                                @endphp
                                            @endfor
                                        @endif
                            <div class="form-check col-md-12">
                                <input class="form-check-input" type="checkbox" id="size{{$size->name}}" {{$selected}} name="confirmity_size[]" value="{{$size->id}}">
                                <label class="" for="size{{$size->name}}">{{$size->name}}</label>
                            </div>

                                    @endif
                                @endforeach
                            @endif

                            @php
                                $confirmity_size_value ='';
                            @endphp
                            @if(@$neighbourhood->confirmity_size!='')
                                @for($i=0;$i<count(@$neighbourhood->confirmity_size);$i++)
                                    @php
                                        if(@$neighbourhood->confirmity_size[$i]->Other!='')
                                        {
                                        $confirmity_size_value = @$neighbourhood->confirmity_size[$i]->Other;
                                        break;
                                        }
                                    @endphp
                                    @endfor
                                    @endif
                            <label for="name">@lang('Others')</label>
                            <textarea class="form-control" rows="3" name="confirmity_size_others" id="confirmity_size_others">{{@$confirmity_size_value}}</textarea>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="name">@lang('Land Use Change')</label>
                            @if(isset($features_subgrp))
                                @foreach($features_subgrp as $land_use_change)
                                    @if($land_use_change->option_name=='Land Use Change' && $land_use_change->type=='checkbox')
                                        @php
                                            $selected ='';
                                        @endphp
                                        @if(@$neighbourhood->land_use_change!='')
                                            @for($i=0;$i<count(@$neighbourhood->land_use_change);$i++)
                                                @php
                                                    if(@$neighbourhood->land_use_change[$i]->id==$land_use_change->id)
                                                    {
                                                    $selected = 'checked';
                                                    break;
                                                    }
                                                @endphp
                                            @endfor
                                        @endif
                                        <div class="form-check col-md-12">
                                            <input class="form-check-input" type="checkbox" id="land_use_change{{$land_use_change->name}}" {{$selected}} name="land_use_change[]" value="{{$land_use_change->id}}">
                                            <label class="" for="land_use_change{{$land_use_change->name}}">{{$land_use_change->name}}</label>
                                        </div>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                        <div class="form-group col-md-4">
                            <label for="name">@lang('Market Overview Supply')</label>
                            @if(isset($features_subgrp))
                                @foreach($features_subgrp as $market_overview_supply)
                                    @if($market_overview_supply->option_name=='Market Overview Supply' && $market_overview_supply->type=='checkbox')
                                        @php
                                            $selected ='';
                                        @endphp
                                        @if(@$neighbourhood->market_overview_supply!='')
                                            @for($i=0;$i<count(@$neighbourhood->market_overview_supply);$i++)
                                                @php
                                                    if(@$neighbourhood->market_overview_supply[$i]->id==$market_overview_supply->id)
                                                    {
                                                    $selected = 'checked';
                                                    break;
                                                    }
                                                @endphp
                                            @endfor
                                        @endif
                                        <div class="form-check col-md-12">
                                            <input class="form-check-input" type="checkbox" id="market_overview_supply{{$market_overview_supply->name}}" {{$selected}} name="market_overview_supply[]" value="{{$market_overview_supply->id}}">

                                            <label class="" for="market_overview_supply{{$market_overview_supply->name}}">{{$market_overview_supply->name}}</label>
                                        </div>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                        <div class="form-group col-md-4">
                            <label for="name">@lang('Market Overview Demand')</label>
                            @if(isset($features_subgrp))
                                @foreach($features_subgrp as $market_overview_demand)
                                    @if($market_overview_demand->option_name=='Market Overview Demand' && $market_overview_demand->type=='checkbox' )
                                        @php
                                            $selected ='';
                                        @endphp
                                        @if(@$neighbourhood->market_overview_demand!='')
                                            @for($i=0;$i<count(@$neighbourhood->market_overview_demand);$i++)
                                                @php
                                                    if(@$neighbourhood->market_overview_demand[$i]->id==$market_overview_demand->id)
                                                    {
                                                    $selected = 'checked';
                                                    break;
                                                    }
                                                @endphp
                                            @endfor
                                        @endif
                                        <div class="form-check col-md-12">
                                            <input class="form-check-input" type="checkbox" id="market_overview_demand{{$market_overview_demand->name}}"  {{$selected}} name="market_overview_demand[]" value="{{$market_overview_demand->id}}"  >
                                            <label class="" for="market_overview_demand{{$market_overview_demand->name}}">{{$market_overview_demand->name}}</label>
                                        </div>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                        <div class="form-group col-md-4">
                            <label for="name">@lang('Price Trends')</label>
                            @if(isset($features_subgrp))
                                @foreach($features_subgrp as $price_trends)
                                    @if($price_trends->option_name=='Price Trends' && $price_trends->type=='checkbox' )
                                        @php
                                            $selected ='';
                                        @endphp
                                        @if(@$neighbourhood->price_of_trends!='')
                                            @for($i=0;$i<count(@$neighbourhood->price_of_trends);$i++)
                                                @php
                                                    if(@$neighbourhood->price_of_trends[$i]->id==$price_trends->id)
                                                    {
                                                    $selected = 'checked';
                                                    break;
                                                    }
                                                @endphp
                                            @endfor
                                        @endif
                                        <div class="form-check col-md-12">
                                            <input class="form-check-input" type="checkbox" id="price_of_trends{{$price_trends->name}}" {{$selected}} name="price_of_trends[]" value="{{$price_trends->id}}">
                                            <label class="" for="price_of_trends{{$price_trends->name}}">{{$price_trends->name}}</label>
                                        </div>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                        <div class="form-group col-md-4">
                            <label for="name">@lang('Predominant Occupancy')</label>
                            @if(isset($features_subgrp))
                                @foreach($features_subgrp as $predominant_occupancy)
                                    @if($predominant_occupancy->option_name=='Predominant Occupancy' && $predominant_occupancy->type=='checkbox')
                                        @php
                                            $selected ='';
                                        @endphp
                                        @if(@$neighbourhood->predominant_occupancy!='')
                                            @for($i=0;$i<count(@$neighbourhood->predominant_occupancy);$i++)
                                                @php
                                                    if(@$neighbourhood->predominant_occupancy[$i]->id==$predominant_occupancy->id)
                                                    {
                                                    $selected = 'checked';
                                                    break;
                                                    }
                                                @endphp
                                            @endfor
                                        @endif
                                        <div class="form-check col-md-12">
                                            <input class="form-check-input" type="checkbox" id="predominant_occupancy{{$predominant_occupancy->name}}" {{$selected}} name="predominant_occupancy[]" value="{{$predominant_occupancy->id}}">
                                            <label class="" for="predominant_occupancy{{$predominant_occupancy->name}}">{{$predominant_occupancy->name}}</label>
                                        </div>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                        <br>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <h5 class="">Present Land Use %
                            </h5>
                            <br>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('1 Family')</label>
                            <input type="text" class="form-control" name="present_land_of_use_1family" id="present_land_of_use_1family" placeholder=""  value="{{@$neighbourhood->present_land_of_use_1family}}">
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('2-4 Family')</label>
                            <input type="text" class="form-control" name="present_land_of_use_2family" id="present_land_of_use_2family" placeholder=""  value="{{@$neighbourhood->present_land_of_use_2family}}">

                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Multifamily')</label>
                            <input type="text" class="form-control" name="present_land_of_use_multifamily" id="present_land_of_use_multifamily" placeholder=""  value="{{@$neighbourhood->present_land_of_use_multifamily}}">
                        </div>
                        <div class="form-group col-md-3">
                            <br>
                            <div class="form-check form-check-inline ">
                                <input class="form-check-input" type="checkbox" id="present_land_of_use_na" name="present_land_of_use_na" value="n/a" @if(@$neighbourhood->present_land_of_use_na=='n/a') checked @endif>
                                <label class="form-check-label" for="present_land_of_use_na">N/A</label>
                            </div>
                        </div>
                        <br>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <h5 class="">Age & Price Range of Properties
                            </h5>
                            <br>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('From Years')</label>
                            <select class="form-control" name="property_age_range_from" id="property_age_range_from">
                            <option value="">-----</option>
                            @for($i=1901;$i<=2023;$i++)
                                <option value="{{$i}}" @if(@$neighbourhood->property_age_range_from==$i) selected @endif>{{$i}}</option>
                            @endfor
                            </select>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('To Years')</label>
                            <select class="form-control" name="property_age_range_to" id="property_age_range_to">
                            <option value="">-----</option>
                            @for($i=1901;$i<=2023;$i++)
                                <option value="{{$i}}" @if(@$neighbourhood->property_age_range_to==$i) selected @endif>{{$i}}</option>
                            @endfor
                            </select>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('From $')</label>
                            <input type="text" class="form-control" name="property_price_rage_from" id="property_price_rage_from" placeholder=""  value="{{@$neighbourhood->property_price_rage_from}}">
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('To $')</label>
                            <input class="form-control" type="text" name="property_price_rage_to" id="property_price_rage_to" value="{{@$neighbourhood->property_price_rage_to}}">
                        </div>
                        <div class="form-group col-md-12">
                            <label for="name">@lang('Adverser Influences')</label><br>
                            <div class="custom-control custom-radio" >
                                <input type="radio" id="adverser_influences_no" name="adverser_influences" class="custom-control-input" value="no" @if(@$neighbourhood->adverser_influences=='no') checked @endif>
                                <label class="custom-control-label" for="adverser_influences_no">No</label>
                            </div>
                            <div class="custom-control custom-radio" >
                                <input type="radio" id="adverser_influences_yes" name="adverser_influences" class="custom-control-input" value="yes" @if(@$neighbourhood->adverser_influences=='yes') checked @endif>
                                <label class="custom-control-label" for="adverser_influences_yes">Yes</label>
                            </div>
                        </div>
                        <br>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <h5 class="">Distance  To
                            </h5>
                            <br>
                        </div>
                        <div class="form-group col-md-5">
                            <label for="name">@lang('Primary/Elementary School')</label>
                            <input type="text" class="form-control" name="distance_to_primary_school" id="distance_to_primary_school" placeholder=""  value="{{@$neighbourhood->distance_to->primary_school->value}}">
                        </div>
                        <div class="form-group col-md-5">
                            <label for="name">@lang('Unit')</label>
                            <select name="distance_to_primary_school_unit" class="form-control">
                                <option value="">--------</option>
                                @if(isset($features_subgrp))
                                    @foreach($features_subgrp as $subgrp)
                                        @if($subgrp->option_name=='Unit of Measure' && $subgrp->type=='selectbox' )
                                            <option value="{{$subgrp->name}}"
                                                    @if(@$neighbourhood->distance_to->primary_school->unit==$subgrp->name)
                                                    selected
                                                    @elseif(@$neighbourhood->distance_to->primary_school->unit=='' && $subgrp->name=='km') selected @endif >
                                                {{$subgrp->name}}</option>
                                        @endif
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="form-group col-md-5">
                            <label for="name">@lang('Secondary School')</label>
                            <input type="text" class="form-control" name="distance_to_secondary_school" id="distance_to_secondary_school" placeholder=""  value="{{@$neighbourhood->distance_to->secondary_school->value}}">
                        </div>
                        <div class="form-group col-md-5">
                            <label for="name">@lang('Unit')</label>
                            <select name="distance_to_secondary_school_unit" class="form-control">
                                <option value="">--------</option>
                                @if(isset($features_subgrp))
                                    @foreach($features_subgrp as $subgrp)
                                        @if($subgrp->option_name=='Unit of Measure' && $subgrp->type=='selectbox')
                                            <option value="{{$subgrp->name}}"
                                                    @if(@$neighbourhood->distance_to->secondary_school->unit==$subgrp->name)
                                                    selected @elseif(@$neighbourhood->distance_to->secondary_school->unit=='' && $subgrp->name=='km') selected @endif>
                                                {{$subgrp->name}}</option>
                                        @endif
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="form-group col-md-5">
                            <label for="name">@lang('Public Transportation')</label>
                            <input type="text" class="form-control" name="public_transportation" id="public_transportation" placeholder=""  value="{{@$neighbourhood->distance_to->public_transportation->value}}">
                        </div>
                        <div class="form-group col-md-5">
                            <label for="name">@lang('Unit')</label>
                            <select name="public_transportation_unit" class="form-control">
                                <option value="">--------</option>
                                @if(isset($features_subgrp))
                                    @foreach($features_subgrp as $subgrp)
                                        @if($subgrp->option_name=='Unit of Measure' && $subgrp->type=='selectbox')
                                            <option value="{{$subgrp->name}}"
                                                    @if(@$neighbourhood->distance_to->public_transportation->unit==$subgrp->name)
                                                    selected @elseif(@$neighbourhood->distance_to->public_transportation->unit=='' && $subgrp->name=='km') selected @endif >
                                                {{$subgrp->name}}</option>
                                        @endif
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="form-group col-md-5">
                            <label for="name">@lang('Shopping Facilities')</label>
                            <input type="text" class="form-control" name="shopping_facilities" id="shopping_facilities" placeholder=""  value="{{@$neighbourhood->distance_to->shopping_facilities->value}}">
                        </div>
                        <div class="form-group col-md-5">
                            <label for="name">@lang('Unit')</label>
                            <select name="shopping_facilities_unit" class="form-control">
                                <option value="">--------</option>
                                @if(isset($features_subgrp))
                                    @foreach($features_subgrp as $subgrp)
                                        @if($subgrp->option_name=='Unit of Measure' && $subgrp->type=='selectbox')
                                            <option value="{{$subgrp->name}}"
                                                    @if(@$neighbourhood->distance_to->shopping_facilities->unit==$subgrp->name)
                                                    selected @elseif(@$neighbourhood->distance_to->shopping_facilities->unit=='' && $subgrp->name=='km') selected @endif>
                                                {{$subgrp->name}}</option>
                                        @endif
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="form-group col-md-10">
                            <label for="name">@lang('Rate Neighbourhood')</label>
                            <select class="form-control" name="neighbourhood_rating">
                                <option value="">Choose</option>
                                <option value="Excellent" @if(@$neighbourhood->neighbourhood_rating=="Excellent") selected @endif>Excellent</option>
                                <option value="Good" @if(@$neighbourhood->neighbourhood_rating=="Good") selected @endif>Good</option>
                                <option value="Average" @if(@$neighbourhood->neighbourhood_rating=="Average") selected @endif>Average</option>
                                <option value="Fair" @if(@$neighbourhood->neighbourhood_rating=="Fair") selected @endif>Fair</option>
                                <option value="Poor" @if(@$neighbourhood->neighbourhood_rating=="Poor") selected @endif>Poor</option>
                            </select>
                        </div>
                        <div class="form-group col-md-10">
                            <label for="name">@lang('Comments on Neighbourhood')</label>
                            <textarea  class="form-control" name="comments_on_neighbouhood" id="comments_on_neighbouhood" placeholder="">{{$valuation->comment_neighbourhood}}</textarea>
                            <input type="hidden" class="form-control" name="valuation_id"   id="valuation_id"  value="{{$valuation->id}}">
                        </div>
                        <br>
                    </div>
                    <!-- <button type="submit" class="btn btn-primary mb-0 float-right save" >SAVE</button> -->
                </div>
                <!-- {!! Form::close() !!} -->
            </div>
             <div class="card mb-4" id="land-details">
                 <!-- {!! Form::open([ 'route'=>'save-valuations-land','method' => 'POST','class'=>'property-form','id'=>'form6','enctype'=>'multipart/form-data']) !!} -->

                 <div class="card-body" id="">
                    <div class="row">
                        <div class="col-md-12">
                            <h5 class=""><b>Land/Site</b>
                            </h5>
                            <hr>
                        </div>
                        <table id="myTable" class="table">
                            <thead>
                            <tr>
                                <td width="20%" style="font-size: 13px"> <label for="name">@lang('Land Area(Gross)')</label></td>
                                <td width="20%" style="font-size: 13px">Unit</td>
                                <td width="20%" style="font-size: 13px">Road Reserve</td>
                                {{--  <td width="15%">Default</td>  --}}
                                <td width="20%" style="font-size: 13px">land Area(net)</td>
                            </tr>
                            </thead>
                            <tbody>
                        @if(@$land->land_site!='')
                                @for($i=0;$i<count(@$land->land_site);$i++++)
                                    <tr class="data-tr">
                                        <td width="20%" class="tr-class">
                                            <input type="number" class="form-control land_gross" name="land_area_gross[]" id="land_area_gross" placeholder=""  value="{{@$land->land_site[$i]->land_area_gross}}" required>
                                        </td>
                                        <td width="20%">
                                            <select name="land_area_unit[]" class="form-control">
                                                <option value="">--------</option>
                                                @if(isset($features_subgrp))
                                                    @foreach($features_subgrp as $subgrp)
                                                        @if($subgrp->option_name=='Unit of Measure' && $subgrp->type=='selectbox')
                                                            <option value="{{$subgrp->name}}" @if(@$land->land_site[$i]->land_area_unit==$subgrp->name) selected @endif >{{$subgrp->name}}</option>
                                                        @endif
                                                    @endforeach
                                                @endif
                                            </select>
                                        </td>
                                        <td width="20%">
                                            <input type="number" class="form-control road_reserve" name="road_reserve[]" id="road_reserve" placeholder=""  value="{{@$land->land_site[$i]->road_reserve}}">                                </td>
                                        <td width="20%">
                                            <input type="text" class="form-control land_area_net number" name="land_area_net[]" id="land_area_net" placeholder=""  value="{{@$land->land_site[$i]->land_area_net}}">
                                        </td>
                                        <td class="col-sm-2"><input type="button" class="ibtnDel btn btn-md btn-danger "  value="Delete"><i class="fa fa-trash"></i></td>
                                    </tr>
                                @endfor
                                @endif
                            </tbody>
                            <tbody class="order-list">
                            {{-- @else --}}
                           {{-- <tr class="data-tr">
                               <td width="20%" class="tr-class">
                                   <input type="number" class="form-control land_gross" name="land_area_gross[]" id="land_area_gross" placeholder=""  value="{{@$land->land_area_gross}}" required>
                               </td>
                               <td width="20%">
                                   <select name="land_area_unit[]" class="form-control">
                                       <option value="">--------</option>
                                       @if(isset($features_subgrp))
                                           @foreach($features_subgrp as $subgrp)
                                               @if($subgrp->option_name=='Unit of Measure' && $subgrp->type=='selectbox')
                                                   <option value="{{$subgrp->name}}" @if(@$land->land_area_unit==$subgrp->name) selected @endif >{{$subgrp->name}}</option>
                                               @endif
                                           @endforeach
                                       @endif
                                   </select>
                               </td>
                               <td width="20%">
                                   <input type="number" class="form-control road_reserve" name="road_reserve[]" id="road_reserve" placeholder=""  value="{{@$land->road_reserve}}">                                </td>
                               <td width="20%">
                                   <input type="text" class="form-control land_area_net" name="land_area_net[]" id="land_area_net" placeholder=""  value="{{@$land->land_area_net}}">
                               </td>
                               <td class="col-sm-2"><input type="button" class="ibtnDel btn btn-md btn-danger "  value="Delete"><i class="fa fa-trash"></i></td>

                      </tr> --}}
{{-- @endif --}}

                            </tbody>
                            <tfoot>
                            <tr>
                                <td colspan="5" style="text-align: left;">
                                    <input type="button" class="btn btn-primary mt-5" id="addrow" value="Add More" />
                                </td>
                            </tr>
                            <tr>
                            </tr>
                            </tfoot>
                        </table>
                        <input type="hidden" class="form-control" name="valuation_id"   id="valuation_id"  value="{{$valuation->id}}">
                        {{--<div class="form-group col-md-3">--}}
                            {{--<label for="name">@lang('Land Area(Gross)')</label>--}}
                            {{--<input type="text" class="form-control" name="land_area_gross" id="land_area_gross" placeholder=""  value="{{@$land->land_area_gross}}">--}}
                            {{--<input type="hidden" class="form-control" name="valuation_id"   id="valuation_id"  value="{{$valuation->id}}">--}}

                        {{--</div>--}}
                        {{--<div class="form-group col-md-3">--}}
                            {{--<label for="name">@lang('Unit')</label>--}}
                            {{--<select name="land_area_unit" class="form-control">--}}
                                {{--<option value="">--------</option>--}}
                            {{--@if(isset($features_subgrp))--}}
                                {{--@foreach($features_subgrp as $subgrp)--}}
                                   {{--@if($subgrp->option_name=='Unit of Measure' && $subgrp->type=='selectbox' && $subgrp->multiselect_integer==0)--}}
                                        {{--<option value="{{$subgrp->name}}" @if(@$land->land_area_unit==$subgrp->name) selected @endif >{{$subgrp->name}}</option>--}}
                                    {{--@endif--}}
                                {{--@endforeach--}}
                            {{--@endif--}}
                            {{--</select>--}}
                        {{--</div>--}}
                        {{--<div class="form-group col-md-3">--}}
                            {{--<label for="name">@lang('Road Reserve')</label>--}}
                            {{--<input type="text" class="form-control" name="road_reserve" id="road_reserve" placeholder=""  value="{{@$land->road_reserve}}">--}}
                        {{--</div>--}}
                        {{--<div class="form-group col-md-3">--}}
                            {{--<label for="name">@lang('land Area(net)')</label>--}}
                            {{--<input type="text" class="form-control" name="land_area_net" id="land_area_net" placeholder=""  value="{{@$land->land_area_net}}">--}}
                        {{--</div>--}}
                        <div class="form-group col-md-4">
                            <label for="name">@lang('Land Data Source')</label>
                            @if(isset($features_subgrp))
                                @foreach($features_subgrp as $land_data_source)
                                    @if($land_data_source->option_name=='Land Data Source' && $land_data_source->type=='checkbox')
                                        @php
                                            $selected ='';
                                        @endphp
                                        @if(@$land->land_data_source!='')
                                            @for($i=0;$i<count(@$land->land_data_source);$i++)
                                                @php
                                                    if(@$land->land_data_source[$i]->id==$land_data_source->id)
                                                    {
                                                    $selected = 'checked';
                                                    break;
                                                    }
                                                @endphp
                                            @endfor
                                        @endif
                                        <div class="form-check col-md-12">
                                            <input class="form-check-input" type="checkbox" id="land_data_source{{$land_data_source->name}}" {{$selected}} name="land_data_source[]" value="{{$land_data_source->id}}" >
                                            <label class="" for="land_data_source{{$land_data_source->name}}">{{$land_data_source->name}}</label>
                                        </div>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                        <div class="form-group col-md-4">
                            <label for="name">@lang('Typography')</label>
                            @if(isset($features_subgrp))
                                @foreach($features_subgrp as $typography)
                                    @if($typography->option_name=='Topography' && $typography->type=='checkbox')
                                        @php
                                            $selected ='';
                                        @endphp
                                        @if(@$land->typography!='')
                                            @for($i=0;$i<count(@$land->typography);$i++)
                                                @php
                                                    if(@$land->typography[$i]->id==$typography->id)
                                                    {
                                                    $selected = 'checked';
                                                    break;
                                                    }
                                                @endphp
                                            @endfor
                                        @endif
                                        <div class="form-check col-md-12">
                                            <input class="form-check-input" type="checkbox" id="typography{{$typography->name}}" {{$selected}} name="typography[]" value="{{$typography->id}}">
                                            <label class="" for="typography{{$typography->name}}">{{$typography->name}}</label>
                                        </div>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                        <div class="form-group col-md-4">
                            <label for="name">@lang('Improvement Type')</label>
                            @if(isset($features_subgrp))
                                @foreach($features_subgrp as $type)
                                    @if($type->option_name=='Improvement Type' && $type->type=='checkbox' )
                                        @php
                                            $selected ='';
                                        @endphp
                                        @if(@$land->improvement_type!='')
                                            @for($i=0;$i<count(@$land->improvement_type);$i++)
                                                @php
                                                    if(@$land->improvement_type[$i]->id==$type->id)
                                                    {
                                                    $selected = 'checked';
                                                    break;
                                                    }
                                                @endphp
                                            @endfor
                                        @endif
                                        <div class="form-check col-md-12">
                                            <input class="form-check-input" type="checkbox" id="improvement_type{{$type->name}}" {{$selected}} name="improvement_type[]" value="{{$type->id}}">
                                            <label class="" for="improvement_type{{$type->name}}">{{$type->name}}</label>
                                        </div>
                                    @endif
                                @endforeach
                            @endif
                        </div>
<?php //echo count(@$land->utilities)//print_r($land->utilities[3]->id)
//                        ;exit; ?>
                        <div class="form-group col-md-4">
                            <label for="name">@lang('Utilities')</label>
                            @if(isset($features_subgrp))
                        @foreach($features_subgrp as $utilities)
                            @if($utilities->option_name=='Utilities' && $utilities->type=='checkbox' && $utilities->multiselect_integer==1)
                                        @php
                                            $selected ='';
                                        @endphp
@if(@$land->utilities!='')
                                        @for($i=0;$i<count(@$land->utilities);$i++)
                                            @php
                                                if(@$land->utilities[$i]->id==$utilities->id)
                                                {
                                                $selected = 'checked';
                                                break;
                                                }
                                            @endphp
                                        @endfor
                                        @endif
                                        <div class="form-check form-check-inline col-md-12">
                                            <input class="form-check-input" type="checkbox" id="utilities" name="utilities[]" {{$selected}} value="{{$utilities->id}}">
                                            <label class="form-check-label" for="utilities" >{{$utilities->name}}</label>
                                        </div>
                                    @endif
                            @endforeach
                            @endif
                        </div>
                        @php
                            $utilities_others_value ='';
                        @endphp
                        @if(@$land->utilities!='')
                            @for($i=0;$i<count(@$land->utilities);$i++)
                                @php
                                    if(@$land->utilities[$i]->Other!='')
                                    {
                                    $utilities_others_value = @$land->utilities[$i]->Other;
                                    break;
                                    }
                                @endphp
                            @endfor
                        @endif
                        <div class="form-group col-md-6">
                            <label for="name">@lang('Explanation for Others')</label>

                            <textarea  class="form-control" name="utilities_others" id="utilities_others" placeholder="">{{@$utilities_others_value}}</textarea>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="name">@lang('Features')</label>
                            @if(isset($features_subgrp))
                                @foreach($features_subgrp as $feature)
                                    @if($feature->option_name=='Features' && $feature->type=='checkbox' && $feature->multiselect_integer==1)
                                            @php
                                                $selected ='';
                                            @endphp
                                            @if(@$land->features!='')
                                                @for($i=0;$i<count(@$land->features);$i++)
                                                    @php
                                                        if(@$land->features[$i]->id==$feature->id)
                                                        {
                                                        $selected = 'checked';
                                                        break;
                                                        }
                                                    @endphp
                                                @endfor
                                            @endif
                                        <div class="form-check form-check-inline col-md-12">
                                            <input class="form-check-input" type="checkbox" id="land_site_features" name="features[]" {{$selected}} value="{{$feature->id}}">
                                            <label class="form-check-label" for="land_site_features">{{$feature->name}}</label>
                                        </div>
                                    @endif
                                @endforeach
                            @endif
                        </div>

                        @php
                            $features_others_value ='';
                        @endphp
                        @if(@$land->features!='')
                            @for($i=0;$i<count(@$land->features);$i++)
                                @php
                                    if(@$land->features[$i]->Other!='')
                                    {
                                    $features_others_value = @$land->features[$i]->Other;
                                    break;
                                    }
                                @endphp
                            @endfor
                        @endif
                        <div class="form-group col-md-6">
                            <label for="name">@lang('Explanation for Others')</label>
                            <textarea  class="form-control" name="features_others" id="features_others" placeholder="">{{@$features_others_value}}</textarea>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="name">@lang('Driveway')</label>
                            @if(isset($features_subgrp))
                                @foreach($features_subgrp as $drive_away)
                                    @if($drive_away->option_name=='Driveway' && $drive_away->type=='checkbox' && $drive_away->multiselect_integer==1)
                                        @php
                                            $selected ='';
                                        @endphp
                                    @if(@$land->driveaway!='')
                                        @for($i=0;$i<count(@$land->driveaway);$i++)
                                            @php
                                                if(@$land->driveaway[$i]->id==$drive_away->id)
                                                {
                                                $selected = 'checked';
                                                break;
                                                }
                                            @endphp
                                        @endfor
                                            @endif
                                        <div class="form-check form-check-inline col-md-12">
                                            <input class="form-check-input" type="checkbox" id="driveaway" {{$selected}} name="driveaway[]" value="{{$drive_away->id}}">
                                            <label class="form-check-label" for="driveaway">{{$drive_away->name}}</label>
                                        </div>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                        @php
                            $driveaway_others_value ='';
                        @endphp
                        @if(@$land->driveaway!='')
                            @for($i=0;$i<count(@$land->driveaway);$i++)
                                @php
                                    if(@$land->driveaway[$i]->Other!='')

                                    {
                                    $driveaway_others_value = @$land->driveaway[$i]->Other;
                                    break;
                                    }
                                @endphp
                            @endfor
                        @endif
                        <div class="form-group col-md-6">
                            <label for="name">@lang('Explanation for Others')</label>
                            <textarea  class="form-control" name="driveaway_others" id="driveaway_others" placeholder="">{{@$driveaway_others_value}}</textarea>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="name">@lang('Surface')</label>
                            @if(isset($features_subgrp))
                                @foreach($features_subgrp as $surface)
                                    @if($surface->option_name=='Surface' && $surface->type=='checkbox' && $surface->multiselect_integer==1)
                                        @php
                                            $selected ='';
                                        @endphp
                                        @if(@$land->surface!='')
                                            @for($i=0;$i<count(@$land->surface);$i++)
                                                @php
                                                    if(@$land->surface[$i]->id==$surface->id)
                                                    {
                                                    $selected = 'checked';
                                                    break;
                                                    }
                                                @endphp
                                            @endfor
                                        @endif
                                        <div class="form-check col-md-12">
                                            <input class="form-check-input" type="checkbox" id="surface{{$surface->name}}" {{$selected}} name="surface[]" value="{{$surface->id}}" >
                                            <label class="" for="surface{{$surface->name}}">{{$surface->name}}</label>
                                        </div>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                        @php
                            $surface_others_value ='';
                        @endphp
                        @if(@$land->surface!='')
                            @for($i=0;$i<count(@$land->surface);$i++)
                                @php
                                    if(@$land->surface[$i]->Other!='')
                                    {
                                    $surface_others_value = @$land->surface[$i]->Other;
                                    break;
                                    }
                                @endphp
                            @endfor
                        @endif
                        <div class="form-group col-md-6">
                            <label for="name">@lang('Explanation for Others')</label>
                            <textarea  class="form-control" name="surface_others" id="surface_others" placeholder="">{{@$surface_others_value}}</textarea>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="name">@lang('Parking')</label>
                            @if(isset($features_subgrp))
                                @foreach($features_subgrp as $parking)
                                    @if($parking->option_name=='Valuations Parking' && $parking->type=='checkbox')
                                        @php
                                            $selected ='';
                                        @endphp
                                        @if(@$land->parking!='')
                                            @for($i=0;$i<count(@$land->parking);$i++)
                                                @php
                                                    if(@$land->parking[$i]->id==$parking->id)
                                                    {
                                                    $selected = 'checked';
                                                    break;
                                                    }
                                                @endphp
                                            @endfor
                                        @endif
                                        <div class="form-check col-md-12">
                                            <input class="form-check-input" type="checkbox" id="parking{{$parking->name}}" {{$selected}} name="parking[]" value="{{$parking->id}}">
                                            <label class="" for="parking{{$parking->name}}">{{$parking->name}}</label>
                                        </div>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                        @php
                            $parking_others_value ='';
                        @endphp
                        @if(@$land->parking!='')
                            @for($i=0;$i<count(@$land->parking);$i++)
                                @php
                                    if(@$land->parking[$i]->Other!='')
                                    {
                                    $parking_others_value = @$land->parking[$i]->Other;
                                    break;
                                    }
                                @endphp
                            @endfor
                        @endif
                        <div class="form-group col-md-6">
                            <label for="name">@lang('Explanation for Others')</label>
                            <textarea  class="form-control" name="parking_others" id="parking_others" placeholder="">{{@$parking_others_value}}</textarea>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="name">@lang('Landscaping')</label>
                            @if(isset($features_subgrp))
                                @foreach($features_subgrp as $landscape)
                                    @if($landscape->option_name=='Landscaping' && $landscape->type=='checkbox')
                                        @php
                                            $selected ='';
                                        @endphp
                                        @if(@$land->landscaping!='')
                                            @for($i=0;$i<count(@$land->landscaping);$i++)
                                                @php

                                                    if(@$land->landscaping[$i]->id==$landscape->id)
                                                    {
                                                    $selected = 'checked';
                                                    break;
                                                    }
                                                @endphp
                                            @endfor
                                        @endif
                                        <div class="form-check col-md-4">
                                            <input class="form-check-input" type="checkbox" id="landscape{{$landscape->name}}" {{$selected}} name="landscaping[]" value="{{$landscape->id}}">
                                            <label class="" for="landscape{{$landscape->name}}">{{$landscape->name}}</label>
                                        </div>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                        @php
                            $landscaping_comments_value ='';
                        @endphp
                        @if(@$land->landscaping!='')

                            @for($i=0;$i<count(@$land->landscaping);$i++)
                                @php

                                        if(@$land->landscaping[$i]->Other!='')
                                        {
                                        $landscaping_comments_value = @$land->landscaping[$i]->Other;
                                        break;
                                        }
                                @endphp
                            @endfor
                        @endif
                        <div class="form-group col-md-4">
                            <label for="landscaping_comments">@lang('Comments')</label>
                            <textarea  class="form-control" name="landscaping_comments" id="landscaping_comments" placeholder="">{{@$landscaping_comments_value}}</textarea>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="name">@lang('Curb Appeal')</label>
                            @if(isset($features_subgrp))
                                @foreach($features_subgrp as $curb_appeal)
                                    @if($curb_appeal->option_name=='Curb Appeal' && $curb_appeal->type=='checkbox')
                                        @php
                                            $selected ='';
                                        @endphp
                                        @if(@$land->curb_appeal!='')
                                            @for($i=0;$i<count(@$land->curb_appeal);$i++)
                                                @php
                                                    if(@$land->curb_appeal[$i]->id==$curb_appeal->id)
                                                    {
                                                    $selected = 'checked';
                                                    break;
                                                    }
                                                @endphp
                                            @endfor
                                        @endif
                                        <div class="form-check col-md-4">
                                            <input class="form-check-input" type="checkbox" id="curb_appeal{{$curb_appeal->name}}" {{$selected}} name="curb_appeal[]" value="{{$curb_appeal->id}}">
                                            <label class="" for="curb_appeal{{$curb_appeal->name}}">{{$curb_appeal->name}}</label>
                                        </div>
                                    @endif
                                @endforeach
                            @endif
                        </div>

                        <div class="form-group col-md-4">
                            <label for="name">@lang('Zoning')</label>
                            @if(isset($features_subgrp))
                                @foreach($features_subgrp as $zoning)
                                    @if($zoning->option_name=='Zoning' && $zoning->type=='checkbox')
                                        @php
                                            $selected ='';
                                        @endphp
                                        @if(@$land->zoning!='')
                                            @for($i=0;$i<count(@$land->zoning);$i++)
                                                @php
                                                    if(@$land->zoning[$i]->id==$zoning->id)
                                                    {
                                                    $selected = 'checked';
                                                    break;
                                                    }
                                                @endphp
                                            @endfor
                                        @endif
                                        <div class="form-check col-md-12">
                                            <input class="form-check-input" type="checkbox" id="zoning{{$zoning->name}}" {{$selected}} name="zoning[]" value="{{$zoning->id}}">
                                            <label class="" for="zoning{{$zoning->name}}">{{$zoning->name}}</label>
                                        </div>
                                    @endif
                                @endforeach
                            @endif
                            {{--<input type="text"  class="form-control" name="zoning" id="zoning"  placeholder="" value="{{@$land->zoning}}">--}}
                        </div>
                        <div class="form-group col-md-4">
                            <label for="name">@lang('Zoning Compliance')</label>
                            <input type="text"  class="form-control" name="zoning_compliance" id="zoning_compliance"  placeholder="" value="{{@$land->zoning_compliance}}">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="name">@lang('Configuration')</label>
                            <input type="text"  class="form-control" name="configuration" id="configuration"  placeholder="" value="{{@$land->configuration}}">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="name">@lang('Does Existing use confirm to current zoning?')</label><br>
                            <div class="custom-control custom-radio" >
                                <input type="radio" id="customRadio566" name="current_zoning" class="custom-control-input" value="yes"
                                       @if(@$land->current_zoning=='yes') checked @endif>
                                <label class="custom-control-label" for="customRadio566">Yes</label>
                            </div>
                            <div class="custom-control custom-radio" >
                                <input type="radio" id="customRadio565" name="current_zoning" class="custom-control-input" value="no"  @if(@$land->current_zoning=='no') checked @endif>
                                <label class="custom-control-label" for="customRadio565">No</label>
                            </div>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Easements')</label>
                            @if(isset($features_subgrp))
                                @foreach($features_subgrp as $easement)
                                    @if($easement->option_name=='Easements' && $easement->type=='checkbox')
                                        @php
                                            $selected ='';
                                        @endphp
                                        @if(@$land->easements!='')
                                            @for($i=0;$i<count(@$land->easements);$i++)
                                                @php
                                                    if(@$land->easements[$i]->id==$easement->id)
                                                    {
                                                    $selected = 'checked';
                                                    break;
                                                    }
                                                @endphp
                                            @endfor
                                        @endif
                                        <div class="form-check col-md-12">
                                            <input class="form-check-input" type="checkbox" id="easement{{$easement->name}}" {{$selected}} name="easements[]" value="{{$easement->id}}">
                                            <label class="" for="easement{{$easement->name}}">{{$easement->name}}</label>
                                        </div>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                        @php
                            $easements_others_value ='';
                        @endphp
                        @if(@$land->easements!='')
                            @for($i=0;$i<count(@$land->easements);$i++)
                                @php
                                    if(@$land->easements[$i]->Other!='')
                                    {
                                    $easements_others_value = @$land->easements[$i]->Other;
                                    break;
                                    }
                                @endphp
                            @endfor
                        @endif
                        <div class="form-group col-md-5">
                            <label for="name">@lang('Others')</label>
                            <textarea class="form-control" name="easement_others" id="easement_others"  placeholder="" value="">{{@$easements_others_value}}</textarea>
                        </div>
                        <div class="form-group col-md-10">
                            <label for="name">@lang('Environmental Matters')</label>
                            <textarea  class="form-control" name="environmental_matters" id="environmental_matters" rows="3" placeholder="" >{{$valuation->environmental_matters}}</textarea>
                        </div>
                        <div class="form-group col-md-5">
                            <label for="name">@lang('Contamination & Hazardous Materials')</label>
                            <textarea  class="form-control" name="contamination_materials" id="contamination_materials" rows="3" placeholder="" >{{$valuation->hazardous_materials}}</textarea>
                        </div>
                        <div class="form-group col-md-5">
                            <label for="name">@lang('Source of Information')</label>
                            <textarea  class="form-control" name="src_of_info" id="src_of_info" rows="3" placeholder="" >{{$valuation->src_of_info}}</textarea>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <h5 class="">Land Tax Plot 1(Legacy)
                            </h5>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="name">@lang('Financial Year')</label>
                            <input type="text" class="form-control number" name="land_tax_plot_financial_year" id="land_tax_plot_financial_year" placeholder=""  value="{{@$land->land_tax_plot_financial_year}}">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="name">@lang('Site Value')</label>
                            <input type="text" class="form-control number" name="land_tax_plot_site_value" id="land_tax_plot_site_value" placeholder=""  value="{{@$land->land_tax_plot_site_value}}">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="name">@lang('Improved Value')</label>
                            <input type="text" class="form-control number" name="land_tax_plot_improved_value" id="land_tax_plot_improved_value" placeholder=""  value="{{@$land->land_tax_plot_improved_value}}">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="name">@lang('Implied Bidg Value')</label>
                            <input type="text" class="form-control number" name="land_tax_plot_implied_bidg_value" id="land_tax_plot_implied_bidg_value" placeholder=""  value="{{@$land->land_tax_plot_implied_bidg_value}}">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="name">@lang('Annual Land Tax')</label>
                            <input  class="form-control number" name="land_tax_plot_annual_land_tax" id="land_tax_plot_annual_land_tax" value="{{@$land->land_tax_plot_annual_land_tax}}" >
                        </div>
                        <div class="form-group col-md-12">
                            <label for="name">@lang('Comments on Land')</label>
                            <textarea  class="form-control" name="comments_on_land" id="comments_on_land" rows="3" placeholder="" >{{$valuation->comment_land}}</textarea>
                        </div>

                    </div>
                    <!-- <button type="submit" class="btn btn-primary mb-0 float-right" >SAVE</button> -->

                </div>
                 <!-- {!! Form::close() !!} -->
             </div>
            <div class="card mb-4" id="improvements-details">
                <!-- {!! Form::open([ 'route'=>'save-valuations-improvements','method' => 'POST','class'=>'property-form','id'=>'butt','enctype'=>'multipart/form-data']) !!} -->

                <div class="card-body" id="">
                    <div class="row">
                        <div class="col-md-12">
                            <h5 class=""><b>Improvements</b>
                            </h5>
                            <hr>
                        </div>
                        <div class="form-group col-md-12">
                            <label for="name">@lang('Source')</label>
                            <input type="text" name="source" id="source" class="form-control" value="{{@$improvements->source}}">
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Property Type')</label>
                            <select class="form-control" name="property_type" id="property_type" >
                                <option value="">Select</option>

                                @if(isset($features_subgrp))
                                    @foreach($features_subgrp as $property_type)

                                        @if($property_type->option_name=='Property Type' && $property_type->type=='selectbox')
                                            <option value="{{$property_type->id}}" @if(@$improvements->property_type->id==$property_type->id) selected @endif>{{$property_type->name}}</option>
                                        @endif
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Building Type')</label>
                            <select class="form-control" name="building_type" id="building_type" >
                                <option value="">Select</option>
                                @if(isset($features_subgrp))
                                    @foreach($features_subgrp as $building_type)
                                        @if($building_type->option_name=='Building Type' && $building_type->type=='selectbox')
                                            <option value="{{$building_type->id}}" @if(@$improvements->building_type->id==$building_type->id) selected @endif>{{$building_type->name}}</option>
                                        @endif
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Design Style')</label>
                            <select class="form-control" name="design_style" id="design_style" >
                                <option value="">Select</option>
                                @if(isset($features_subgrp))
                                    @foreach($features_subgrp as $design_style)
                                        @if($design_style->option_name=='Design Style' && $design_style->type=='selectbox')
                                            <option value="{{$design_style->id}}" @if(@$improvements->design_style->id==$design_style->id) selected @endif>{{$design_style->name}}</option>
                                        @endif
                                    @endforeach
                                @endif
                            </select>                         </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Basement Type')</label>
                            <select class="form-control" name="basement_type" id="basement_type" >
                                <option value="">Select</option>
                                @if(isset($features_subgrp))
                                    @foreach($features_subgrp as $basement_type)
                                        @if($basement_type->option_name=='Basement Type' && $basement_type->type=='selectbox' )
                                            <option value="{{$basement_type->id}}" @if(@$improvements->basement_type->id==$basement_type->id) selected @endif>{{$basement_type->name}}</option>
                                        @endif
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Basement Area')</label>
                            <select class="form-control" name="basement_area" id="basement_area">
                                <option value="">Select</option>
                                @if(isset($features_subgrp))
                                    @foreach($features_subgrp as $basement_type)
                                        @if($basement_type->option_name=='Basement Area' && $basement_type->type=='selectbox' )
                                            <option value="{{$basement_type->id}}" @if(@$improvements->basement_area->id==$basement_type->id) selected @endif>{{$basement_type->name}}</option>
                                        @endif
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Windows')</label>
                            <select class="form-control select2-multiple" multiple name="windows[]">
                                <option value="0">-----</option>
                                @if(isset($features_subgrp))
                                    @foreach($features_subgrp as $windows)
                                        {{-- @if($windows->option_name=='Windows' && $windows->type=='selectbox' && $windows->multiselect_integer==0)
                                            <option value="{{$windows->id}}" @if(@$improvements->windows->id==$windows->id) selected @endif>{{$windows->name}}</option> --}}
                                        @if($windows->option_name=='Windows' && $windows->type=='selectbox')
                                        @php
                                        $windows_selected ='';

                                        @endphp

                                        @if(@$improvements->windows!='')
                                        @for($i=0;$i<count(@$improvements->windows);$i++)
                                            @php
                                                if(@$improvements->windows[$i]->id==$windows->id)
                                                {
                                                $windows_selected = 'selected';
                                                break;
                                                }
                                            @endphp
                                        @endfor
                                        @endif
                                    <option value="{{ $windows->id}}" {{@$windows_selected}}>{{ $windows->name}}</option>
                                @endif
                            @endforeach
                                        @endif

                            </select>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="name">@lang('Construction Complete')</label>
                            <div class="form-check form-check-inline col-md-12">
                                <input class="form-check-input" type="radio" id="construction_complete_yes" name="construction_complete" value="yes" @if(@$improvements->construction_complete=='yes') checked @endif>
                                <label class="form-check-label" for="construction_complete_yes">Yes</label>
                            </div>
                            <div class="form-check form-check-inline col-md-12">
                                <input class="form-check-input" type="radio" id="construction_complete_no" name="construction_complete" value="no" @if(@$improvements->construction_complete=='no') checked @endif>
                                <label class="form-check-label" for="construction_complete_no">No</label>
                            </div>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Heldback Recommended')</label>
                            <div class="form-check form-check-inline col-md-12">
                                <input class="form-check-input" type="radio" id="heldback_recommended_yes" name="heldback_recommended" value="yes" @if(@$improvements->heldback_recommended=='yes') checked @endif>
                                <label class="form-check-label" for="heldback_recommended_yes">Yes</label>
                            </div>
                            <div class="form-check form-check-inline col-md-12">
                                <input class="form-check-input" type="radio" id="heldback_recommended_no" name="heldback_recommended" value="no" @if(@$improvements->heldback_recommended=='no') checked @endif>
                                <label class="form-check-label" for="heldback_recommended_no">No</label>
                            </div>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Estimate Age of  Subject(YearBuilt)')</label>
                            <input type="text" class="form-control" name="estimate_year_built" id="estimate_year_built" placeholder=""  value="{{@$improvements->estimate_year_built}}">
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Effective Age')</label>
                            <input type="text" class="form-control" name="effective_age" id="effective_age" placeholder=""  value="{{@$improvements->effective_age}}">
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Remaining Economic Life')</label>
                            <input type="text" class="form-control" name="remaining_economic_life" id="remaining_economic_life" placeholder=""  value="{{@$improvements->remaining_economic_life}}">
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Roofing')</label>
                            <select class="form-control select2-multiple" multiple name="roofing[]">
                                <option value="0">-------</option>
                                @if(isset($features_subgrp))
                                    @foreach($features_subgrp as $roofing)
                                        {{-- @if($roofing->option_name=='Roofing' && $roofing->type=='selectbox' )
                                            <option value="{{$roofing->id}}" @if(@$improvements->roofing->id==$roofing->id) selected @endif>{{$roofing->name}}</option>
                                        @endif --}}
                                        @if($roofing->option_name=='Roofing' && $roofing->type=='selectbox')
                                        @php
                                        $roofing_selected ='';
                                        @endphp
                                        @if(@$improvements->roofing !='')
                                        @for($i=0;$i<count(@$improvements->roofing);$i++)
                                            @php

                                                if($improvements->roofing[$i]->id==$roofing->id)
                                                {
                                                $roofing_selected = 'selected';
                                                break;
                                                }
                                            @endphp
                                        @endfor
                                        @endif
                                    <option value="{{ $roofing->id}}" {{@$roofing_selected}}>{{ $roofing->name}}</option>
                                @endif
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="form-group col-md-9">
                            <br>  <br>
                            <div class="form-check form-check-inline ">
                                <input class="form-check-input" type="radio" id="roofing_condition1" name="roofing_condition" value="good" @if(@$improvements->roofing_condition->condition=='good') checked @endif>
                                <label class="form-check-label" for="roofing_condition1">Good</label>
                            </div>
                            <div class="form-check form-check-inline ">
                                <input class="form-check-input" type="radio" id="roofing_condition2" name="roofing_condition" value="average" @if(@$improvements->roofing_condition->condition=='average') checked @endif>
                                <label class="form-check-label" for="roofing_condition2">Average</label>
                            </div>
                            <div class="form-check form-check-inline ">
                                <input class="form-check-input" type="radio" id="roofing_condition3" name="roofing_condition" value="fair" @if(@$improvements->roofing_condition->condition=='fair') checked @endif>
                                <label class="form-check-label" for="roofing_condition3">Fair</label>
                            </div>
                            <div class="form-check form-check-inline ">
                                <input class="form-check-input" type="radio" id="roofing_condition4" name="roofing_condition" value="poor" @if(@$improvements->roofing_condition->condition=='poor') checked @endif>
                                <label class="form-check-label" for="roofing_condition4">Poor</label>
                            </div>
                            <div class="form-check form-check-inline ">
                                <input class="form-check-input" type="radio" id="roofing_condition5" name="roofing_condition" value="n/a" @if(@$improvements->roofing_condition->condition=='n/a') checked @endif>
                                <label class="form-check-label" for="roofing_condition5">N/A</label>
                            </div>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Exterior Finish')</label>
                            <select class="form-control" name="exterior_finish" id="exterior_finish">
                                <option value="">Select</option>
                                @if(isset($features_subgrp))
                                    @foreach($features_subgrp as $property_type)
                                        @if($property_type->option_name=='Exterior Finish' && $property_type->type=='selectbox')
                                            <option value="{{$property_type->id}}" @if(@$improvements->exterior_finish->id==$property_type->id) selected @endif>{{$property_type->name}}</option>
                                        @endif
                                    @endforeach
                                @endif
                            </select>
                        </div>

                        <div class="form-group col-md-9">
                            <br>  <br>
                            <div class="form-check form-check-inline ">
                                <input class="form-check-input" type="radio" id="exterior_finish_condition1" name="exterior_finish_condition" value="good" @if(@$improvements->exterior_finish->condition=='good') checked @endif>
                                <label class="form-check-label" for="exterior_finish_condition1">Good</label>
                            </div>
                            <div class="form-check form-check-inline ">
                                <input class="form-check-input" type="radio" id="exterior_finish_condition2" name="exterior_finish_condition" value="average" @if(@$improvements->exterior_finish->condition=='average') checked @endif>
                                <label class="form-check-label" for="exterior_finish_condition2">Average</label>
                            </div>
                            <div class="form-check form-check-inline ">
                                <input class="form-check-input" type="radio" id="exterior_finish_condition3" name="exterior_finish_condition" value="fair" @if(@$improvements->exterior_finish->condition=='fair') checked @endif>
                                <label class="form-check-label" for="exterior_finish_condition3">Fair</label>
                            </div>
                            <div class="form-check form-check-inline ">
                                <input class="form-check-input" type="radio" id="exterior_finish_condition4" name="exterior_finish_condition" value="poor" @if(@$improvements->exterior_finish->condition=='poor') checked @endif>
                                <label class="form-check-label" for="exterior_finish_condition4">Poor</label>
                            </div>
                            <div class="form-check form-check-inline ">
                                <input class="form-check-input" type="radio" id="exterior_finish_condition5" name="exterior_finish_condition" value="n/a" @if(@$improvements->exterior_finish->condition=='n/a') checked @endif>
                                <label class="form-check-label" for="exterior_finish_condition5">N/A</label>
                            </div>
                        </div>
                        <div class="form-group col-md-10">
                            <table class="table table-borderless">
                                <thead>
                                <tr>

                                    <th> <label class="form-check-label">
                                        Interior Finish</label></th>
                                    <th><label class="form-check-label">Walls</label></th>
                                    <th><label class="form-check-label">Ceilings</label></th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>

                                    <td>Drywall</td>
                                    <td>
                                        <div class="form-check form-check-inline col-md-12">
                                            <input class="form-check-input" type="checkbox" id="dry_wall"
                                                   name="drywall_walls" value="1"  @if(@$improvements->interior_finish->Drywall->walls==1) checked @endif>
                                            <label class="form-check-label" for="dry_wall">
                                            </label>
                                        </div>
                                    </td>
                                    <td><div class="form-check form-check-inline col-md-12">
                                            <input class="form-check-input" type="checkbox" id="drywall_celings"
                                                   name="drywall_celings" value="1" @if(@$improvements->interior_finish->Drywall->Ceilings==1) checked @endif>
                                            <label class="form-check-label" for="">
                                            </label>
                                        </div></td>
                                </tr>
                                <tr>


                                    <td>Plaster</td>
                                    <td><div class="form-check form-check-inline col-md-12">
                                            <input class="form-check-input" type="checkbox" id="plaster_walls"
                                                   name="plaster_walls" value="1" @if(@$improvements->interior_finish->Plaster->walls==1) checked @endif>
                                            <label class="form-check-label" for="plaster_walls">
                                            </label>
                                        </div> </td>
                                    <td><div class="form-check form-check-inline col-md-12">
                                            <input class="form-check-input" type="checkbox" id="plaster_ceilings"
                                                   name="plaster_ceilings" value="1" @if(@$improvements->interior_finish->Plaster->Ceilings==1) checked @endif>
                                            <label class="form-check-label" for="plaster_ceilings">
                                            </label>
                                        </div></td>
                                </tr>
                                <tr>

                                    <td>Panelling</td>
                                    <td><div class="form-check form-check-inline col-md-12">
                                            <input class="form-check-input" type="checkbox" id="panelling_walls"
                                                   name="panelling_walls" value="1" @if(@$improvements->interior_finish->Panelling->walls==1) checked @endif>
                                            <label class="form-check-label" for="panelling_walls">
                                            </label>
                                        </div></td>
                                    <td><div class="form-check form-check-inline col-md-12">
                                            <input class="form-check-input" type="checkbox" id="panelling_ceilings"
                                                   name="panelling_ceilings" value="1" @if(@$improvements->interior_finish->Panelling->Ceilings==1) checked @endif>
                                            <label class="form-check-label" for="panelling_ceilings">
                                            </label>
                                        </div>
                                    </td>

                                </tr>
                                <tr>

                                    <td>Partially Painted</td>
                                    <td><div class="form-check form-check-inline col-md-12">
                                            <input class="form-check-input" type="checkbox" id="partially_painted_walls"
                                                   name="partially_painted_walls" value="1" @if(@$improvements->interior_finish->Partially_painted->walls==1) checked @endif>
                                            <label class="form-check-label" for="partially_painted_walls">
                                            </label>
                                        </div></td>
                                    <td><div class="form-check form-check-inline col-md-12">
                                            <input class="form-check-input" type="checkbox" id="partially_painted_ceilings"
                                                   name="partially_painted_ceilings" value="1" @if(@$improvements->interior_finish->Partially_painted->Ceilings==1) checked @endif>
                                            <label class="form-check-label" for="partially_painted_ceilings">
                                            </label>
                                        </div></td>

                                </tr>
                                <tr>


                                    <td><input type="text" class="form-control" name="custom_interior_finish" value="{{@$improvements->interior_finish->Custom->type}}"></td>
                                    <td><div class="form-check form-check-inline col-md-12">
                                            <input class="form-check-input" type="checkbox" id="custom_walls"
                                                   name="custom_walls" value="1"  @if(@$improvements->interior_finish->Custom->walls==1) checked @endif>
                                            <label class="form-check-label" for="custom_walls">
                                            </label>
                                        </div></td>
                                    <td><div class="form-check form-check-inline col-md-12">
                                            <input class="form-check-input" type="checkbox" id="custom_ceilings"
                                                   name="custom_ceilings" value="1" @if(@$improvements->interior_finish->Custom->Ceilings==1) checked @endif>
                                            <label class="form-check-label" for="custom_ceilings">
                                            </label>
                                        </div></td>

                                </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="form-group col-md-3">
                            <label>External Walls</label>
                            <select class="form-control select2-multiple" multiple name="external_walls[]">
                                <option value="-1">-----</option>
                                @if(isset($features_subgrp))
                                    @foreach($features_subgrp as $subgrp)
                                        @if($subgrp->option_name=='External Walls' && $subgrp->type=='selectbox' && $subgrp->multiselect_integer==1)
                                            @php
                                                $external_walls_selected ='';
                                            @endphp
                                            @if(@$improvements->external_walls!='')
                                                @for($i=0;$i<count(@$improvements->external_walls);$i++)
                                                    @php
                                                        if(@$improvements->external_walls[$i]->id==$subgrp->id)
                                                        {
                                                        $external_walls_selected = 'selected';
                                                        break;
                                                        }
                                                    @endphp
                                                @endfor
                                            @endif
                                            <option value="{{$subgrp->id}}" {{@$external_walls_selected}}>{{$subgrp->name}}</option>
                                        @endif
                                    @endforeach
                                @endif
                            </select>
                            {{--<input type="text"  name="external_walls" class="form-control" value="{{@$improvements->external_walls}}">--}}
                        </div>
                        <div class="form-group col-md-3">
                            <label>Internal Walls</label>
                            <select class="form-control select2-multiple" multiple name="internal_walls[]" >
                                <option value="">-----</option>
                                @if(isset($features_subgrp))
                                    @foreach($features_subgrp as $subgrp)
                                        @if($subgrp->option_name=='Internal Walls' && $subgrp->type=='selectbox' && $subgrp->multiselect_integer==1)
                                         @php
                                                $internal_walls_selected ='';
                                            @endphp
                                            @if(@$improvements->internal_walls!='')
                                                @for($i=0;$i<count(@$improvements->internal_walls);$i++)
                                                    @php
                                                        if(@$improvements->internal_walls[$i]->id==$subgrp->id)
                                                        {
                                                        $internal_walls_selected = 'selected';
                                                        break;
                                                        }
                                                    @endphp
                                                @endfor
                                            @endif
                                            <option value="{{$subgrp->id}}" {{$internal_walls_selected}}>{{$subgrp->name}}</option>
                                        @endif
                                    @endforeach
                                @endif
                            </select>
                            {{--<input type="text" value="{{@$improvements->internal_walls}}" name="internal_walls" class="form-control">--}}
                        </div>
                        <div class="form-group col-md-3">
                            <label>Doors</label>
                            <select class="form-control select2-multiple" multiple name="doors[]" >
                                <option value="">-----</option>
                                @if(isset($features_subgrp))
                                    @foreach($features_subgrp as $subgrp)
                                        @if($subgrp->option_name=='Doors' && $subgrp->type=='selectbox' && $subgrp->multiselect_integer==1)
                                            @php
                                                $doors_selected ='';
                                            @endphp
                                            @if(@$improvements->doors!='')
                                                @for($i=0;$i<count(@$improvements->doors);$i++)
                                                    @php
                                                        if(@$improvements->doors[$i]->id==$subgrp->id)
                                                        {
                                                        $doors_selected = 'selected';
                                                        break;
                                                        }
                                                    @endphp
                                                @endfor
                                            @endif
                                            <option value="{{$subgrp->id}}" {{@$doors_selected}}>{{$subgrp->name}}</option>
                                        @endif
                                    @endforeach
                                @endif
                            </select>
                            {{--<input type="text" value="{{@$improvements->doors}}" name="doors" class="form-control">--}}
                        </div>
                        <div class="form-group col-md-3">
                            <label>Ceiling</label>
                            <select class="form-control select2-multiple" multiple name="ceiling[]" >
                                <option value="">-----</option>
                                @if(isset($features_subgrp))
                                    @foreach($features_subgrp as $subgrp)
                                        @if($subgrp->option_name=='Ceiling' && $subgrp->type=='selectbox' && $subgrp->multiselect_integer==1)
                                            @php
                                                $ceiling_selected ='';
                                            @endphp
                                            @if(@$improvements->ceiling!='')
                                                @for($i=0;$i<count(@$improvements->ceiling);$i++)
                                                    @php
                                                        if(@$improvements->ceiling[$i]->id==$subgrp->id)
                                                        {
                                                        $ceiling_selected = 'selected';
                                                        break;
                                                        }
                                                    @endphp
                                                @endfor
                                            @endif
                                            <option value="{{$subgrp->id}}" {{@$ceiling_selected}}>{{$subgrp->name}}</option>
                                        @endif
                                    @endforeach
                                @endif
                            </select>
                            {{--<input type="text" value="{{@$improvements->ceiling}}" name="ceiling" class="form-control">--}}
                        </div>
                        <div class="form-group col-md-5">
                            <label>Fixtures & Fittings</label>
                            <select class="form-control select2-multiple" multiple name="fixtures_fittings[]" >
                                <option value="">-----</option>
                                @if(isset($features_subgrp))
                                    @foreach($features_subgrp as $subgrp)
                                        @if($subgrp->option_name=='Fixtures & Fittings' && $subgrp->type=='selectbox' && $subgrp->multiselect_integer==1)
                                            @php
                                                $fixtures_fittings_selected ='';
                                            @endphp
                                            @if(@$improvements->fixtures_fittings!='')
                                                @for($i=0;$i<count(@$improvements->fixtures_fittings);$i++)
                                                    @php
                                                        if(@$improvements->fixtures_fittings[$i]->id==$subgrp->id)
                                                        {
                                                        $fixtures_fittings_selected = 'selected';
                                                        break;
                                                        }
                                                    @endphp
                                                @endfor
                                            @endif
                                            <option value="{{$subgrp->id}}" {{@$fixtures_fittings_selected}}>{{$subgrp->name}}</option>
                                        @endif
                                    @endforeach
                                @endif
                            </select>
                            {{--<input type="text" value="{{@$improvements->fixtures_fittings}}" name="fixtures_fittings" class="form-control">--}}
                        </div>
                        <div class="form-group col-md-5">
                            <label>Services</label>
                            <select class="form-control select2-multiple" multiple name="services[]" >
                                <option value="">-----</option>
                                @if(isset($features_subgrp))
                                    @foreach($features_subgrp as $subgrp)
                                        @if($subgrp->option_name=='Services' && $subgrp->type=='selectbox' && $subgrp->multiselect_integer==1)
                                            @php
                                                $services_selected ='';
                                            @endphp
                                            @if(@$improvements->services!='')
                                                @for($i=0;$i<count(@$improvements->services);$i++)
                                                    @php
                                                        if(@$improvements->services[$i]->id==$subgrp->id)
                                                        {
                                                        $services_selected = 'selected';
                                                        break;
                                                        }
                                                    @endphp
                                                @endfor
                                            @endif
                                            <option value="{{$subgrp->id}}" {{@$services_selected}}>{{$subgrp->name}}</option>
                                        @endif
                                    @endforeach
                                @endif
                            </select>
                            {{--<input type="text" value="{{@$improvements->services}}" name="services" class="form-control">--}}
                        </div>
                        <div class="form-group col-md-3">
                        @if(isset($features_subgrp))
                                <label for="name">@lang('Foundation Walls')</label>
                            @foreach($features_subgrp as $foundation_walls)
                                @if($foundation_walls->option_name=='Foundation Walls' && $foundation_walls->type=='checkbox' && $foundation_walls->multiselect_integer==1)
                                        @php
                                            $checked ='';
                                        @endphp
                                        @if(@$improvements->foundation_walls !='')
                                        @for($i=0;$i<count(@$improvements->foundation_walls);$i++)
                                            @php
                                                if(@$improvements->foundation_walls[$i]->id==$foundation_walls->id)
                                                {
                                                $checked = 'checked';
                                                break;
                                                }
                                            @endphp
                                        @endfor
                                        @endif
                                    <div class="form-check form-check-inline col-md-12">
                                        <input class="form-check-input" type="checkbox" id="foundation_walls" {{$checked}} name="foundation_walls[]" value="{{$foundation_walls->id}}">
                                        <label class="form-check-label" for="foundation_walls">{{$foundation_walls->name}}</label>
                                    </div>
                                @endif
                            @endforeach
                        @endif
                        </div>
                        @php
                            $foundation_walls_others_value ='';
                        @endphp
                        @if(@$improvements->foundation_walls!='')
                            @for($i=0;$i<count(@$improvements->foundation_walls);$i++)
                                @php
                                    if(@$improvements->foundation_walls[$i]->Other!='')
                                    {
                                    $foundation_walls_others_value = @$improvements->foundation_walls[$i]->Other;
                                    break;
                                    }
                                @endphp
                            @endfor
                        @endif
                        <div class="form-group col-md-9">
                            <br>
                            <label for="name">@lang('Other')</label>
                            <textarea  class="form-control" name="foundation_walls_other" id="foundation_walls_other" rows="3" placeholder="" >{{@$foundation_walls_others_value}}</textarea>
                        </div>
                        <div class="form-group col-md-3">
                            @if(isset($features_subgrp))
                                <label for="name">@lang('Plumbing Lines')</label>
                                @foreach($features_subgrp as $plumbing_lines)
                                    @if($plumbing_lines->option_name=='Plumbing Lines' && $plumbing_lines->type=='checkbox' && $plumbing_lines->multiselect_integer==1)
                                        @php
                                            $checked ='';
                                        @endphp
                                        @if(@$improvements->plumbing_lines !='')
                                            @for($i=0;$i<count(@$improvements->plumbing_lines);$i++)
                                                @php
                                                    if(@$improvements->plumbing_lines[$i]->id==$plumbing_lines->id)
                                                    {
                                                    $checked = 'checked';
                                                    break;
                                                    }
                                                @endphp
                                            @endfor
                                        @endif
                                        <div class="form-check form-check-inline col-md-12">
                                            <input class="form-check-input" type="checkbox" id="plumbing_lines{{$plumbing_lines->name}}" {{$checked}} name="plumbing_lines[]" value="{{$plumbing_lines->id}}" @if(@$improvements->plumbing_lines->id==$plumbing_lines->id) checked @endif>
                                            <label class="form-check-label" for="plumbing_lines{{$plumbing_lines->name}}">{{$plumbing_lines->name}}</label>
                                        </div>
                                    @endif
                                @endforeach
                            @endif
                        </div>

                        @php
                            $plumbing_lines_others_value ='';
                        @endphp
                        @if(@$improvements->plumbing_lines!='')
                            @for($i=0;$i<count(@$improvements->plumbing_lines);$i++)
                                @php
                                    if(@$improvements->plumbing_lines[$i]->Other!='')
                                    {
                                    $plumbing_lines_others_value = @$improvements->plumbing_lines[$i]->Other;
                                    break;
                                    }
                                @endphp
                            @endfor
                        @endif
                        <div class="form-group col-md-9">
                            <br>
                            <label for="name">@lang('Other')</label>
                            <textarea  class="form-control" name="plumbing_lines_others" id="plumbing_lines_others" rows="3" placeholder="" >{{@$plumbing_lines_others_value}}</textarea>
                        </div>
                        <div class="form-group col-md-3">
                            @if(isset($features_subgrp))
                                <label for="name">@lang('Electrical')</label>
                                @foreach($features_subgrp as $electrical)
                                    @if($electrical->option_name=='Valuations Electrical' && $electrical->type=='checkbox' )
                                        <div class="form-check form-check-inline col-md-12">
                                            <input class="form-check-input" type="checkbox" id="electrical_fuses{{$electrical->name}}" name="electrical" value="{{$electrical->id}}" @if(@$improvements->electrical->id==$electrical->id) checked @endif>
                                            <label class="form-check-label" for="electrical_fuses{{$electrical->name}}">{{$electrical->name}}</label>
                                        </div>
                                    @endif
                                @endforeach
                                <label for="name">@lang('amps')</label>
                                <input type="text" class="form-control" name="electrical_amps" id="electrical_amps" value="{{@$improvements->electrical->amps}}">
                            @endif

                        </div>
                        <div class="form-group col-md-9">
                            <br>
                            <label for="name">@lang('Comments')</label>
                            <textarea  class="form-control" name="electrical_others" id="electrical_others" rows="3" placeholder="" >{{@$improvements->electrical->comments}}</textarea>
                        </div>
                        <div class="form-group col-md-3">
                            @if(isset($features_subgrp))
                                <label for="name">@lang('Water heater')</label>
                                @foreach($features_subgrp as $water_heater)
                                    @if($water_heater->option_name=='Water Heater' && $water_heater->type=='checkbox' && $water_heater->multiselect_integer==1)
                                        @php
                                            $checked ='';
                                        @endphp
                                        @if(@$improvements->water_heater !='')
                                        @for($i=0;$i<count(@$improvements->water_heater);$i++)
                                            @php
                                                if(@$improvements->water_heater[$i]->id==$water_heater->id)
                                                {
                                                $checked = 'checked';
                                                break;
                                                }
                                            @endphp
                                        @endfor
                                            @endif
                                        <div class="form-check form-check-inline col-md-12">
                                            <input class="form-check-input" type="checkbox" id="water_heater{{$water_heater->name}}" {{$checked}} name="water_heater[]" value="{{$water_heater->id}}">
                                            <label class="form-check-label" for="water_heater{{$water_heater->name}}">{{$water_heater->name}}</label>
                                        </div>
                                    @endif
                                @endforeach
                                @php
                                    $water_heater_capacity ='';
                                @endphp
                                @if(@$improvements->water_heater!='')
                                    @for($i=0;$i<count(@$improvements->water_heater);$i++)
                                        @php
                                            if(@$improvements->water_heater[$i]->water_heater_capacity!='')
                                            {
                                            $water_heater_capacity = @$improvements->water_heater[$i]->water_heater_capacity;
                                            break;
                                            }
                                        @endphp
                                    @endfor
                                @endif
                                <label for="name">@lang('capacity')</label>
                                <input type="text" class="form-control" name="water_heater_capacity" id="water_heater_capacity" value="{{@$water_heater_capacity}}">
                            @endif

                        </div>
                        @php
                            $water_heater_others_value ='';
                        @endphp
                        @if(@$improvements->water_heater!='')
                            @for($i=0;$i<count(@$improvements->water_heater);$i++)
                                @php
                                    if(@$improvements->water_heater[$i]->Others!='')
                                    {
                                    $water_heater_others_value = @$improvements->water_heater[$i]->Others;
                                    break;
                                    }
                                @endphp
                            @endfor
                        @endif
                        <div class="form-group col-md-9">
                            <br>
                            <label for="name">@lang('Comments')</label>
                            <textarea  class="form-control" name="water_heater_others" id="water_heater_others" rows="3" placeholder="" >{{@$water_heater_others_value}}</textarea>
                        </div>
                        <div class="form-group col-md-3">
                            @if(isset($features_subgrp))
                                <label for="name">@lang('Heating/Cooling System')</label>
                                @foreach($features_subgrp as $feature)
                                    @if($feature->option_name=='Healing/Cooling System' && $feature->type=='checkbox' && $feature->multiselect_integer==1)

                                                @php
                                                    $checked ='';
                                                @endphp
                                                @if(@$improvements->heating_or_cooling_system!='')
                                                    @for($i=0;$i<count(@$improvements->heating_or_cooling_system);$i++)
                                                        @php
                                                            if(@$improvements->heating_or_cooling_system[$i]->id==$feature->id)
                                                            {
                                                            $checked = 'checked';
                                                            break;
                                                            }
                                                        @endphp
                                                    @endfor
                                                @endif
                                        <div class="form-check form-check-inline col-md-12">
                                            <input class="form-check-input" type="checkbox" id="heating_or_cooling_system{{$feature->name}}" {{$checked}} name="heating_or_cooling_system[]" value="{{$feature->id}}" {{$checked}}>
                                            <label class="form-check-label" for="heating_or_cooling_system{{$feature->name}}">{{$feature->name}}</label>
                                        </div>
                                    @endif
                                @endforeach
                                <label for="name">@lang('Fuel Type')</label>
                                <input type="text" class="form-control" name="fuel_type" id="fuel_type" value="{{@$improvements->heating_or_cooling_system->fuel_type}}">
                            @endif

                        </div>
                        @php
                            $heating_or_cooling_system_value ='';
                        @endphp
                        @if(@$improvements->heating_or_cooling_system!='')
                            @for($i=0;$i<count(@$improvements->heating_or_cooling_system);$i++)
                                @php
                                    if(@$improvements->heating_or_cooling_system[$i]->Other!='')
                                    {
                                    $heating_or_cooling_system_value = @$improvements->heating_or_cooling_system[$i]->Other;
                                    break;
                                    }
                                @endphp
                            @endfor
                        @endif
                        <div class="form-group col-md-9">
                            <br>
                            <label for="name">@lang('Comments')</label>
                            <textarea  class="form-control" name="heating_or_cooling_others" id="heating_or_cooling_others" rows="3" placeholder="" >{{@$heating_or_cooling_system_value}}</textarea>
                        </div>
                        <div class="form-group col-md-3">
                            @if(isset($features_subgrp))
                                <label for="name">@lang('Renewal Energy Source')</label>
                                @foreach($features_subgrp as $feature)
                                    @if($feature->option_name=='Renewal Energy Source' && $feature->type=='checkbox')

                                        @php
                                            $checked ='';
                                        @endphp
                                        @if(@$improvements->renewable_energy_source !='')
                                            @for($i=0;$i<count(@$improvements->renewable_energy_source);$i++)
                                                @php
                                                    if(@$improvements->renewable_energy_source[$i]->id==$feature->id)
                                                    {
                                                    $checked = 'checked';
                                                    break;
                                                    }
                                                @endphp
                                            @endfor
                                        @endif
                                        <div class="form-check form-check-inline col-md-12">
                                            <input class="form-check-input" type="checkbox" id="renewable_energy_source{{$feature->name}}" {{$checked}} name="renewable_energy_source[]" value="{{$feature->id}}" @if(@$improvements->renewable_energy_source->id==$feature->id) checked @endif>
                                            <label class="form-check-label" for="renewable_energy_source{{$feature->name}}">{{$feature->name}}</label>
                                        </div>
                                    @endif
                                @endforeach
                            @endif
                        </div>

                        @php
                            $renewable_energy_source_value ='';
                        @endphp
                        @if(@$improvements->renewable_energy_source!='')
                            @for($i=0;$i<count(@$improvements->renewable_energy_source);$i++)
                                @php
                                    if(@$improvements->renewable_energy_source[$i]->Other!='')
                                    {
                                    $renewable_energy_source_value = @$improvements->renewable_energy_source[$i]->Other;
                                    break;
                                    }
                                @endphp
                            @endfor
                        @endif
                        <div class="form-group col-md-9">
                            <br>
                            <label for="name">@lang('Comments')</label>
                            <textarea  class="form-control" name="renewable_energy_source_others" id="renewable_energy_source_others" rows="3" placeholder="" >{{@$renewable_energy_source_value}}</textarea>
                        </div>
                        <div class="form-group col-md-9">
                            <label for="name">@lang('Overall Interior Condition')</label>&nbsp;
                            <div class="form-check form-check-inline ">
                                <input class="form-check-input" type="radio" id="overal_interior_condition_good" name="overal_interior_condition" value="good" @if(@$improvements->overal_interior_condition=='good') checked @endif>
                                <label class="form-check-label" for="overal_interior_condition_good">Good</label>
                            </div>
                            <div class="form-check form-check-inline ">
                                <input class="form-check-input" type="radio" id="overal_interior_condition_avg" name="overal_interior_condition" value="average"  @if(@$improvements->overal_interior_condition=='average') checked @endif>
                                <label class="form-check-label" for="overal_interior_condition_avg">Average</label>
                            </div>
                            <div class="form-check form-check-inline ">
                                <input class="form-check-input" type="radio" id="overal_interior_condition_fair" name="overal_interior_condition" value="fair"  @if(@$improvements->overal_interior_condition=='fair') checked @endif>
                                <label class="form-check-label" for="overal_interior_condition_fair">Fair</label>
                            </div>
                            <div class="form-check form-check-inline ">
                                <input class="form-check-input" type="radio" id="overal_interior_condition_poor" name="overal_interior_condition" value="poor"  @if(@$improvements->overal_interior_condition=='poor') checked @endif>
                                <label class="form-check-label" for="overal_interior_condition_poor">Poor</label>
                            </div>
                            <div class="form-check form-check-inline ">
                                <input class="form-check-input" type="radio" id="overal_interior_condition_na" name="overal_interior_condition" value="n/a"  @if(@$improvements->overal_interior_condition=='n/a') checked @endif>
                                <label class="form-check-label" for="overal_interior_condition_na">N/A</label>
                            </div>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="name">@lang('Closets')</label>
                            <select class="form-control" name="closets" id="closets" >
                                <option value="">----</option>
                                @if(isset($features_subgrp))
                                @foreach($features_subgrp as $closets)
                                    @if($closets->option_name=='Closets' && $closets->type=='selectbox')
                                <option value="{{$closets->id}}" @if(@$improvements->closets->id==$closets->id) selected @endif>{{$closets->name}}</option>
                                    @endif
                                @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="name">@lang('Floor Plan')</label>
                            <select class="form-control" name="floor_plan" id="floor_plan" >
                                <option value="">----</option>
                                @if(isset($features_subgrp))
                                    @foreach($features_subgrp as $floor_plan)
                                        @if($floor_plan->option_name=='Floor Plan' && $floor_plan->type=='selectbox' )
                                            <option value="{{$floor_plan->id}}" @if(@$improvements->floor_plan->id==$floor_plan->id) selected @endif>{{$floor_plan->name}}</option>
                                        @endif
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="form-group col-md-12">
                            @if(isset($features_subgrp))
                                <label for="name">@lang('Insulation')</label>
                                @foreach($features_subgrp as $feature)
                                    @if($feature->option_name=='Insulation' && $feature->type=='checkbox' )
                                        @php
                                            $checked ='';
                                        @endphp
                                        @if(@$improvements->insulation !='')
                                            @for($i=0;$i<count(@$improvements->insulation);$i++)
                                                @php
                                                    if(@$improvements->insulation[$i]->id==$feature->id)
                                                    {
                                                    $checked = 'checked';
                                                    break;
                                                    }
                                                @endphp
                                            @endfor
                                        @endif
                                        <div class="form-check form-check-inline col-md-12">
                                            <input class="form-check-input" type="checkbox" id="{{$feature->name}}"  {{$checked}} name="insulation[]" value="{{$feature->id}}" @if(@$improvements->insulation->id==$feature->id) checked @endif>
                                            <label class="form-check-label" for="{{$feature->name}}">{{$feature->name}}</label>
                                        </div>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                        <div class="form-group col-md-3">
                            @if(isset($features_subgrp))
                                <label for="name">@lang('Flooring')</label>
                                @foreach($features_subgrp as $feature)
                                    @if($feature->option_name=='Flooring' && $feature->type=='checkbox' && $feature->multiselect_integer==1)

                                        @php
                                            $checked ='';
                                        @endphp
                                        @if(@$improvements->flooring !='')
                                            @for($i=0;$i<count(@$improvements->flooring);$i++)
                                                @php
                                                    if(@$improvements->flooring[$i]->id==$feature->id)
                                                    {
                                                    $checked = 'checked';
                                                    break;
                                                    }
                                                @endphp
                                            @endfor
                                        @endif
                                        <div class="form-check form-check-inline col-md-12">
                                            <input class="form-check-input" type="checkbox" id="flooring{{$feature->name}}" {{$checked}} name="flooring[]" value="{{$feature->id}}" @if(@$improvements->flooring->id==$feature->id) checked @endif>
                                            <label class="" for="flooring{{$feature->name}}">{{$feature->name}}</label>
                                        </div>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                        @php
                            $flooring_value ='';
                        @endphp
                        @if(@$improvements->flooring!='')
                            @for($i=0;$i<count(@$improvements->flooring);$i++)
                                @php
                                    if(@$improvements->flooring[$i]->Other!='')
                                    {
                                    $flooring_value = @$improvements->flooring[$i]->Other;
                                    break;
                                    }
                                @endphp
                            @endfor
                        @endif
                        <div class="form-group col-md-9">
                            <br>
                            <label for="name">@lang('Other')</label>
                            <textarea  class="form-control" name="flooring_others" id="flooring_others" rows="3" placeholder="" >{{@$flooring_value}}</textarea>
                        </div>
                        <div class="form-group col-md-3">
                            @if(isset($features_subgrp))
                                <label for="name">@lang('Built in Extras')</label>
                                @foreach($features_subgrp as $feature)
                                    @if($feature->option_name=='Built In Extras' && $feature->type=='checkbox' && $feature->multiselect_integer==1)
                                        @php
                                            $checked ='';
                                        @endphp
                                    @if(@$improvements->built_in_extras !='')
                                        @for($i=0;$i<count(@$improvements->built_in_extras);$i++)
                                            @php
                                                if(@$improvements->built_in_extras[$i]->id==$feature->id)
                                                {
                                                $checked = 'checked';
                                                break;
                                                }
                                            @endphp
                                        @endfor
                                        @endif
                                        <div class="form-check form-check-inline col-md-12">
                                            <input class="form-check-input" type="checkbox" id="built_in_extras" {{$checked}} name="built_in_extras[]" value="{{$feature->id}}">
                                            <label class="form-check-label" for="built_in_extras">{{$feature->name}}</label>
                                        </div>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                        @php
                            $built_in_extras_others_value ='';
                        @endphp
                        @if(@$improvements->built_in_extras!='')
                            @for($i=0;$i<count(@$improvements->built_in_extras);$i++)
                                @php
                                    if(@$improvements->built_in_extras[$i]->Other!='')
                                    {
                                    $built_in_extras_others_value = @$improvements->built_in_extras[$i]->Other;
                                    break;
                                    }
                                @endphp
                            @endfor
                        @endif
                        <div class="form-group col-md-9">
                            <br>
                            <label for="name">@lang('Other')</label>
                            <textarea  class="form-control" name="built_in_extras_others" id="built_in_extras_others" rows="3" placeholder="" >{{@$built_in_extras_others_value}}</textarea>
                        </div>
                        <div class="form-group col-md-12">
                            <br>
                            <label for="name">@lang('Basement finishes/utility')</label>
                            <textarea  class="form-control" name="basement_finish_utility" id="basement_finish_utility" rows="3" placeholder="" >{{$valuation->basement_finish_utility}}</textarea>
                        </div>
                        <div class="form-group col-md-12">
                            <br>
                            <label for="name">@lang('Decks,patios & Other Improvements')</label>
                            <textarea  class="form-control" name="other_improvements" id="other_improvements" rows="3" placeholder="" >{{$valuation->other_improvements}}</textarea>
                        </div>
                        <div class="form-group col-md-12">
                            <br>
                            <label for="name">@lang('Fence type')</label>
                            <textarea  class="form-control" name="fence_type" id="fence_type" rows="3" placeholder="" >{{$valuation->fence_type}}</textarea>
                        </div>
                        <div class="form-group col-md-3">
                            @if(isset($features_subgrp))
                                <label for="name">@lang('Garage/Carports')</label>
                                @foreach($features_subgrp as $feature)
                                    @if($feature->option_name=='Garbage/Carports' && $feature->type=='checkbox')

                                        @php
                                            $checked ='';
                                        @endphp
                                        @if(@$improvements->garbage_carports !='')
                                            @for($i=0;$i<count(@$improvements->garbage_carports);$i++)
                                                @php
                                                    if(@$improvements->garbage_carports[$i]->id==$feature->id)
                                                    {
                                                    $checked = 'checked';
                                                    break;
                                                    }
                                                @endphp
                                            @endfor
                                        @endif
                                        <div class="form-check form-check-inline col-md-12">
                                            <input class="form-check-input" type="checkbox" id="garbage_carports{{$feature->name}}" {{$checked}} name="garbage_carports[]" value="{{$feature->id}}" @if(@$improvements->garbage_carports->id==$feature->id) checked @endif>
                                            <label class="form-check-label" for="garbage_carports{{$feature->name}}">{{$feature->name}}</label>
                                        </div>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                        <div class="form-group col-md-4">
                            <label for="name">@lang('No of Cars')</label>
                            <input  class="form-control" name="carport_no_of_cars" id="carport_no_of_cars" placeholder="" value="{{@$improvements->carport_no_of_cars}}">
                            <br>
                            <label for="name">@lang('No of Cars')</label>
                            <input  class="form-control" name="driveaway_no_of_cars" id="driveaway_no_of_cars" placeholder="" value="{{@$improvements->driveaway_no_of_cars}}" >
                        </div>
                        <div class="form-group col-md-12">
                            <br>
                            <label for="name">@lang('Driveaway surface')</label>
                            <textarea  class="form-control" name="driveaway_surface" id="driveaway_surface" rows="3" placeholder="" >{{$valuation->driveaway_surface}}</textarea>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="name">@lang('Interiors Repairs/damage')</label><br>
                            <div class="custom-control custom-radio" >
                                <input type="radio" id="interior_repairs_or_damage_yes" name="interior_repairs_or_damage" class="custom-control-input" value="yes" @if(@$improvements->interior_repairs_or_damage->value=='yes') checked @endif>
                                <label class="custom-control-label" for="interior_repairs_or_damage_yes">Yes</label>
                            </div>
                            <div class="custom-control custom-radio" >
                                <input type="radio" id="interior_repairs_or_damage_no" name="interior_repairs_or_damage" class="custom-control-input" value="no" @if(@$improvements->interior_repairs_or_damage->value=='no') checked @endif>
                                <label class="custom-control-label" for="interior_repairs_or_damage_no">No</label>
                            </div>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="name">@lang('Comments')</label>
                            <textarea  class="form-control" name="interior_repairs_or_damage_comments" id="interior_repairs_or_damage_comments" rows="3" placeholder="" >{{@$improvements->interior_repairs_or_damage->comments}}</textarea>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="name">@lang('Moist/water Leakage')</label><br>
                            <div class="custom-control custom-radio" >
                                <input type="radio" id="water_leakage_yes" name="water_leakage" class="custom-control-input" value="yes" @if(@$improvements->water_leakage->value=='yes') checked @endif>
                                <label class="custom-control-label" for="water_leakage_yes">Yes</label>
                            </div>
                            <div class="custom-control custom-radio" >
                                <input type="radio" id="water_leakage_no" name="water_leakage" class="custom-control-input" value="no"  @if(@$improvements->water_leakage->value=='no') checked @endif>
                                <label class="custom-control-label" for="water_leakage_no">No</label>
                            </div>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="name">@lang('Comments')</label>
                            <textarea  class="form-control" name="water_leakage_comments" id="water_leakage_comments" rows="3" placeholder="" >{{@$improvements->water_leakage->comments}}</textarea>
                        </div>
                        <div class="form-group col-md-3">
                            @if(isset($features_subgrp))
                                <label for="name">@lang('Interior Improvements')</label>
                                @foreach($features_subgrp as $feature)
                                    @if($feature->option_name=='Interior Improvements' && $feature->type=='checkbox' )

                                        @php
                                            $checked ='';
                                        @endphp
                                        @if(@$improvements->interior_improvements !='')
                                            @for($i=0;$i<count(@$improvements->interior_improvements);$i++)
                                                @php
                                                    if(@$improvements->interior_improvements[$i]->id==$feature->id)
                                                    {
                                                    $checked = 'checked';
                                                    break;
                                                    }
                                                @endphp
                                            @endfor
                                        @endif
                                        <div class="form-check form-check-inline col-md-12">
                                            <input class="form-check-input" type="checkbox" id="interior_improvements{{$feature->name}}" {{$checked}} name="interior_improvements[]" value="{{$feature->id}}" @if(@$improvements->interior_improvements->id==$feature->id) checked @endif>
                                            <label class="form-check-label" for="interior_improvements{{$feature->name}}">{{$feature->name}}</label>
                                        </div>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                        <div class="form-group col-md-12">
                            <label for="name">@lang('Comments on Improvements')</label>
                            <textarea  class="form-control" name="comments_improvements" id="comments_improvements" rows="3" placeholder="" >{{$valuation->comment_improvements}}</textarea>
                            <input type="hidden" class="form-control" name="valuation_id"   id="valuation_id"  value="{{$valuation->id}}">

                        </div>
                    </div>
                    <!-- <button type="submit" class="btn btn-primary mb-0 float-right save" >SAVE</button> -->
                </div>

                <!-- {!! Form::close() !!} -->
            </div>
            <a href="/valuations/{{$valuation->id}}/modify" type="submit" class="btn btn-primary mt-5">
                {{ __( 'Previous') }}
            </a>
            <!-- <a href="/valuations/{{$valuation->id}}/modify/size" type="submit" class="btn btn-success mt-5">
                {{-- {{ __( 'Save & Next') }} --}}
            </a> -->

            <button type="submit" name="valuationsecondsave" class="btn btn-success mt-5" value="{{$valuation->id}}"> {{ __( 'Save & Next') }} </button>
            {!! Form::close() !!}
            <a href="/valuations/{{$valuation->id}}/modify/media" type="submit" class="btn btn-info mt-5 float-right" style="margin-right: 10px">
                <i class="fas simple-icon-arrow-right-circle mr-2"></i>
                {{ __( 'Media') }}
            </a>
            <a href="/valuations/{{$valuation->id}}/modify/comparable" type="submit" class="btn btn-info mt-5 float-right" style="margin-right: 10px">
                <i class="fas simple-icon-arrow-right-circle mr-2"></i>  {{ __( 'Comparables') }}
            </a>
            </div>
        </div>
    {!! Form::close() !!}
    <div class="app-menu">
        <div class="p-4 h-100">
            <div class="scroll">
                <p class="text-muted text-small"></p>
                <ul class="list-unstyled mb-5">
                    <li>
                        <a href="#property-details" class="listed-a">
                            <i class="simple-icon-check"></i>
                            Property

                        </a>
                    </li>
                    <li>
                        <a href="#neighbourhood-details" class="listed-a">
                            <i class="simple-icon-check"></i>
                            Neighbourhood
                        </a>
                    </li>
                    <li>
                        <a href="#land-details" class="listed-a">
                            <i class="simple-icon-check"></i>
                            Land/Site

                        </a>
                    </li>
                    <li>
                        <a href="#improvements-details" class="listed-a">
                            <i class="simple-icon-check"></i>
                            Improvements
                        </a>
                    </li>

                    <li>

                </ul>

            </div>
        </div>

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
            if($.trim(country).toUpperCase()=='BARBADOS') {
                $("#property_parish_id").show()
            }else
            {
                $("#property_parish_id").hide()
            }


            $("#reffered_by").select2({
                ajax: {
                    url: "/crm/search",
                    type: "get",
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        return {
                            _token: CSRF_TOKEN,
                            q: params.term // search term
                        };
                    },
                    processResults: function (response) {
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


            $('.listed-a').click(function() {
                var target = $(this.hash);
                if (target.length == 0) target = $('a[name="' + this.hash.substr(1) + '"]');
                if (target.length == 0) target = $('html');
                //$(this).parent().addClass('active');
                $('html, body').animate({ scrollTop: target.offset().top-100 }, 1000);
                return false;
            });

        });
        $(document).on('ajaxStart', function (e) {
            $.blockUI({ message: '<p style="padding-top:15px;font-size:15px">Please wait <i class="fas iconsminds-arrow-around"></i></p>' });
        });
        $(document).on('ajaxComplete', function (e) {
            $.unblockUI();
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

        $("#appraiser_country").on('change',function(){
            var country = $("#appraiser_country :selected").text();
            if($.trim(country).toUpperCase()=='BARBADOS') {
                $("#appraiser_parish_id").show()
            }else
            {
                $("#appraiser_parish_id").hide()
            }
        });


        $("#property_county").on('change',function(){
            var country = $("#property_county :selected").text();
            if($.trim(country).toUpperCase()=='BARBADOS') {
                $("#property_parish_id").show()
            }else
            {
                $("#property_parish_id").hide()
            }
        });
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.blockUI/2.70/jquery.blockUI.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.0.2/js/toastr.min.js"></script>
    <script>
    $(document).ready(function () {
        var counter = 2;
        // $(".order-list").find("tr:last").remove();
        $("#addrow").on("click", function () {
            var newRow = $("<tr class='data-tr'>");
            var cols = "";
            cols += '<td><input type="number" required class="form-control land_gross" name="land_area_gross[]"/></td>';
            cols += '<td><select name="land_area_unit[]" class="form-control"><option value="">--------</option>@if(isset($features_subgrp))@foreach($features_subgrp as $subgrp)@if($subgrp->option_name=='Unit of Measure' && $subgrp->type=='selectbox')<option value="{{$subgrp->name}}" @if(@$land->land_area_unit==$subgrp->name) selected @endif >{{$subgrp->name}}</option>@endif @endforeach @endif</select></td>';
            cols += '<td><input type="number" class="form-control road_reserve" name="road_reserve[]" id="road_reserve" placeholder=""  value=""</td>';
            cols += '<td><input type="text" class="form-control land_area_net" name="land_area_net[]" id="land_area_net" placeholder=""  value=""></td>';
            cols += '<td><input type="button" class="ibtnDel btn btn-md btn-danger "  value="Delete"><i class="fa fa-trash"></i></td>';
            newRow.append(cols);
            $(".order-list").append(newRow);
            counter++;

        });
        replaceWithCommas();

    });
    $(".number").on("focusout", function(){
    // if($(this).val().match(/[0-9]/g) != null) {
    //     $(this).val($(this).val().replace(/,/g, ""));
    // }
    $(this).val($(this).val().replace(/(\d)(?=(\d\d\d)+(?!\d))/g, "$1,"));
    });
        function replaceWithCommas()
        {
            $(".number").each(function()
            {
                $(this).val($(this).val().replace(/(\d)(?=(\d\d\d)+(?!\d))/g, "$1,"));

            });
        }
        $(".order-list").on("click", ".ibtnDel", function (event) {
        $(this).closest("tr").remove();
        counter -= 1
        });



    $(".order-list").on("change", "td", function (event)
    {

     var land_gross       =  $(this).closest("tr").find('.land_gross').val();
     var road_reserve     =  $(this).closest("tr").find('.road_reserve').val();
     var net              =  "";
            if(land_gross.match(/^\d+$/))
            {
                var net = land_gross;

                if(road_reserve!="" && (road_reserve.match(/^\d+$/)))
                {
                    var net = land_gross - road_reserve;
                }
            }

           $(this).closest("tr").find('.land_area_net').val(net.toLocaleString());
           replaceWithCommas();
         });
    @if(@$property->property_longitude!='' && @$property->property_latitude!='')
    @php
        $newlat = @$property->property_latitude;
        $newlon = @$property->property_longitude;
    @endphp
    @else
    @php
        $newlat = 13.1549709;
        $newlon = -59.6136443;
    @endphp
        @endif
    $('#us2').locationpicker({
        location: {
            latitude : {{$newlat}},
            longitude: {{$newlon}}
        },
        zoom:18,
        radius: 300,
        inputBinding: {
            latitudeInput: $('#us2-lat'),
            longitudeInput: $('#us2-lon'),
            radiusInput: $('#us2-radius'),
            locationNameInput: $('#us2-address')
        },
        enableAutocomplete: true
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
        if(this.checked) {
            if($(this).prop("checked") == true){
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
    {{--    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.6/umd/popper.min.js" integrity="sha384-wHAiFfRlMFy6i5SRaxvfOCifBUQy1xHdJ/yoi7FRNXMRBu5WHdZYu1hA6ZOblgut" crossorigin="anonymous"></script>--}}
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/js/bootstrap.min.js" integrity="sha384-B0UglyR+jN6CkvvICOB2joaf5I4l3gm9GU6Hc1og6Ls7i6U/mkkaduKaBhlAXv9k" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.blockUI/2.70/jquery.blockUI.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.0.2/js/toastr.min.js"></script>
@stop
