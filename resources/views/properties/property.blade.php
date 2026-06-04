@extends('layouts.app')

@section('page-title', __('Properties'))
@section('page-heading', __('Create New Property'))

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('roles.index') }}">  {{ __('Properties') }}</a>
    </li>
    <li class="breadcrumb-item active">
        {{ __('Create') }}
    </li>
@stop
{{--<link href="https://stackpath.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" rel="stylesheet">--}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.js"></script>
{{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"> --}}
<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" crossorigin="anonymous">




<style>
    /* Styles for the loading popup */
.hidden {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    z-index: 1000;
    justify-content: center;
    align-items: center;
    text-align: center;
}

.loading-spinner {
    border: 6px solid #f3f3f3;
    border-top: 6px solid #3498db;
    border-radius: 50%;
    width: 50px;
    height: 50px;
    animation: spin 2s linear infinite;
    margin: 0 auto;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

    /* :target::before {
    content: "";
    display: block;
    height: 100;
    margin: -60px 0 0;
} */
.fa{
    font-size:18px;
}
    #galleryImages, #cropper{
        max-width: 100%;
  float: left;
  height: auto;
}
 #cropper{
  width: 100%;
  float: left;
  /* height: auto; */
}
canvas{
  max-width: 100%;
  display: inline-block;
}
#cropperImg{
  *max-width: 100%;
  max-height: 100%;
}
#cropImageBtn{
  display: none;
}
img{
  width: 100%;
}
.img-preview{
  float: left;
}
.singleImageCanvasContainer{
  max-width: 100px;
  display: inline-block;
  position: relative;
  margin: 2px;
}
.singleImageCanvasCloseBtn{
  position: absolute;
  top: 5px;
  right: 5px;
}

    .pac-container {
        background-color: #fff;
        position: absolute!important;
        z-index: 1000;
        border-radius: 2px;
        border-top: 1px solid #c1d7e3;
        font-family: Arial,sans-serif;
        box-shadow: 0 2px 6px rgba(0,0,0,0.3);
        -moz-box-sizing: border-box;
        -webkit-box-sizing: border-box;
        box-sizing: border-box;
        overflow: hidden;
        top:1370px !important;
        margin-top:30px !important;
    }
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
    #map {
        height: 250px;
    }
.table-striped td{
    font-size: 13px;
}


    .img-wrapper img {
        width: 100%;
    }


    html {
        scroll-behavior: smooth;
    }

    ul.itemColumns4 {
        list-style: none;
        padding: 0;
        margin: 0;
    }#sortable-pictures li {
         margin: 3px 3px 3px 0;
         padding: 1px;
         float: left;
         width: 150px;
         height: 80px;
         border: none;
         background: #FFFFFF;
     }.realestate ul.itemColumns4 li {
          display: inline-table;
          width: 24%;
      }.ui-state-default, .ui-widget-content .ui-state-default {
           border: 1px solid #ffffff;
           background: #f3f3f3;
           font-weight: normal;
           color: #555555;
           outline: none;
       }i.simple-icon-close {
            position: relative;
            margin: 0 3px;
            z-index: 1;
            color: #000;
            font-weight:900;
           display: inline-block;
        }img.bordered {
             padding: 2px;
             border: 1px solid #B4BCCA;
         }.ui-state-default a, .ui-state-default a:link, .ui-state-default a:visited {
              color: #555555;
              text-decoration: none;
              outline: none;
          }
    .picture-delete {
        position: absolute;
        margin: 5px 0 0 0px;
        width: 18px;
        height: 18px;
    }
    .gm-style .gmnoscreen, .gmnoscreen {    display:block!important;  }
    .gm-style .gmnoprint, .gmnoprint {    display:block!important;  }
</style>

<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" integrity="sha512-nMNlpuaDPrqlEls3IX/Q56H36qvBASwb3ipuo3MxeWbsQB1881ox0cRv7UPTgBlriqoynt35KjEwgGUeUXIPnw==" crossorigin="anonymous" />
@section('content')
    {!! Form::open(['route' => 'properties.saveCropImages', 'method' => 'POST','class'=>'property-form','enctype'=>'multipart/form-data']) !!}

    <div class="row">
        <div class="col-md-12 ">
            <h1>{{$property_data->name}} -#{{$property_data->id}}</h1>
        </div>
        <div class="col-md-2"></div>
        <div class="col-md-8 mb-2">

            <a href="{{ route('properties.list') }}" class="btn btn-primary btn-square float-right" style="margin-right: 10px">
                <i class="fas simple-icon-arrow-left-circle mr-2"></i>
                @lang('Back')
            </a>
            <a href="{{ route('properties.management',['id' => $property_data->id]) }}" class="btn btn-warning btn-square float-right" style="margin-right: 10px">
                <i class="fas iconsminds-management mr-2"></i>
                @lang('Management')
            </a>
           @if(@$valuation_created->property_id > 0)
            <a href="{{ route('properties.convert.valuation',['id' => $property_data->id]) }}" class="btn btn-info btn-square float-right disabled" style="margin-right: 10px">
                <i class="fas iconsminds-equalizer mr-2"></i>
                @lang('Valuation Created')
            </a>
            @else
                <a href="{{ route('properties.convert.valuation',['id' => $property_data->id]) }}" class="btn btn-info btn-square float-right" style="margin-right: 10px">
                    <i class="fas iconsminds-equalizer mr-2"></i>
                    @lang('Convert To Valuation')
                </a>
               @endif
            <button class="btn btn-primary btn-square float-right" type="submit" style="margin-right: 10px">
                <i class="fas iconsminds-arrow-down-2 mr-2"></i>
                @lang('Save Property Data')
            </button>
            <a href="{{ url('properties')}}/{{$property_data->id}}/duplicate" class="btn btn-info btn-square float-right" style="margin-right: 10px">
                <i class="fas iconsminds-equalizer mr-2"></i>
                @lang('Duplicate Data')
            </a>
        </div>
        <div class="col-md-12 separator mb-5"></div>
    </div>

    @include('partials.messages')

    <div class="row">
        <div class="col-md-10">
            <div class="card mb-4">
                <div class="card-body" id="customer-details">
                    <div class="row">
                        <div class="col-lg-12">
                            <h5 class="">Customer Details
                                &nbsp;<button type="button" class="btn btn-primary mb-1 btn-square" data-toggle="modal" data-target="#createContact">Create Contact <span class="glyph-icon simple-icon-user-follow ml-2"></span></button></h5>
                            <div class="form-row">
                                <div class="form-group col-lg-3">
                                    <label for="name">@lang('Select Customer')</label>
                                    <select class="custom-select" name="contact_id" id="contact_id" >
                                        <option value=''> -- Select Contact --</option>
                                    </select>

                                </div>
                                <div class="form-group col-lg-3">
                                    <label for="name">@lang('Customer First Name')</label>
                                    <input type="text" class="form-control" name="customer_first_name" id="customer_first_name" placeholder="" readonly value="{{$property_contacts->first_name}}">
                                </div>
                                <div class="form-group col-lg-3">
                                    <label for="name">@lang('Customer Last Name')</label>
                                    <input type="text" class="form-control" name="customer_last_name" id="customer_last_name" placeholder="" readonly value="{{$property_contacts->last_name}}">
                                </div>
                                <div class="form-group col-lg-3">
                                    <label for="name">@lang('Phone')</label>
                                    <input type="text" class="form-control" name="customer_phone" id="customer_phone" value="{{$property_contacts->phone}}" placeholder="" readonly >
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="name">@lang('Email')</label>
                                    <input type="email" class="form-control" name="customer_email" id="customer_email" value="{{$property_contacts->email}}" placeholder="" readonly>
                                    <input type="hidden" class="form-control" name="customer_id" id="customer_id" value="{{$property_contacts->id}}" placeholder="" readonly>
                                </div>

                                <div class="form-group col-md-2">
                                    <label for="name">Property Expiry Date<span class="required">*</span></label>
                                    @php
                                        $end = date('Y-m-d', strtotime('+5 years'));
                                    @endphp
                                    <input class="form-control" data-date-format='yyyy-mm-dd' placeholder="Date" name="expiry_date" id="expiry_date" value="@if($property_data->expire_date==''){{$end}}@else{{$property_data->expire_date}}@endif">
                                </div>
                                <div class="form-group col-md-2">
                                    <label for="name">@lang('Property Category ')<span class="required">*</span></label>
                                    <select class="form-control" name="category_type" id="category_type" required>
                                      <option value="">Select</option>
                                      <option value="1" @if($property_data->category_type == 1 || old('category_type') == 1) selected @endif>Residential</option>
                                      <option value="2" @if($property_data->category_type == 2 || old('category_type') == 2) selected @endif>Commercial</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-2">
                                    <label for="name">Property Type<span class="required">*</span></label>
                                    @if(isset($categories))
                                    <select class="form-control" name="propcategory_id" id="propcategory_id" >
                                        <option value="">Select</option>
                                        @foreach($categories as $cat)
                                        <option value="{{$cat->id}}" @if($property_data->category_id == $cat->id || old('propcategory_id') == $cat->id) selected @endif data-tag="{{ $cat->category_type }}">{{$cat->name}}</option>
                                            @endforeach
                                    </select>
                                    @endif
                                </div>
                                <div class="form-group col-md-2">
                                    <label for="name">@lang('Property Status')<span class="required">*</span></label>
                                     @if(isset($status))
                                         <select class="form-control" name="status_id" id="status_id" required>
                                             <option value="">-----------</option>
                                             @foreach($status as $stat)
                                             <option value="{{$stat->id}}" @if($property_data->status_id ==$stat->id || old('status_id') == $cat->id) selected @endif>{{$stat->name}}</option>
                                                 @endforeach
                                         </select>
                                         @endif
                                </div>
                                <div class="form-group col-md-1">
                                    <label for="name">Publish</label>
                                    <div class="custom-switch custom-switch-secondary mb-2">
                                        <input class="custom-switch-input" id="switch2" type="checkbox" name="moderation_status" @if($property_data->moderation_status =='approved') checked @endif value="approved">
                                        <label class="custom-switch-btn" for="switch2"></label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card mb-4">
                <div class="card-body" id="property-location-data">
                    <div class="row">
                        <div class="col-md-12">
                            <h5 class="mb-4">Property Location Data</h5>
                            <div class="form-row">
                                <div class="form-group col-md-8">
                                    <label for="name">@lang('Property Name')<span class="required">*</span></label>
                                   <input type="text" name="property_name" value="@if(old('property_name') != ""){{ old('property_name') }}@else{{$property_data->name}}@endif" class="form-control" required>
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="name">@lang('Transaction Type')<span class="required">*</span></label>
                                    <select class="form-control" name="transaction_id" id="transaction_id" required>
                                        <option value="">Select</option>
                                        @if(isset($features_subgrp))
                                            @foreach($features_subgrp as $subgrp1)
                                                @php
                                                    $condition_transaction_selected='';
                                                @endphp
                                                @if($subgrp1->option_name=='Transaction type' && $subgrp1->type=='selectbox' && $subgrp1->multiselect_integer==0)
                                                    @if(isset($property_features) && count($property_features) > 0)
                                                        @foreach($property_features as $condition_trafeature)
                                                            @php
                                                                if($condition_trafeature->feature_id==$subgrp1->id)
                                                                {
                                                                $condition_transaction_selected = 'selected';
                                                                break;
                                                                }
                                                            @endphp
                                                        @endforeach
                                                    @endif
                                                    <option value="{{$subgrp1->id}}" {{$condition_transaction_selected}}>{{$subgrp1->name}}</option>
                                                @endif
                                            @endforeach
                                        @endif

                                    </select>
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="name">@lang('Property  No') &nbsp;</label>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" @if(@$address->property_no_public ==1) checked @endif id="property_no_public" name="property_no_public" value="1">
                                        <label class="form-check-label" for="inlineCheckbox1">is public?</label>
                                    </div>
                                    <input type="text"
                                           class="form-control input-solid"
                                           id="property_no"
                                           name="property_no"
                                           placeholder=""
                                           value="@if(old('balcony_size3') != ""){{ old('balcony_size3') }}@else{{$property_data->balcony_size3}}@endif{{@$address->property_no}}">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="name">@lang('Apartment  No') &nbsp;</label>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" @if(@$address->apartment_no_public ==1) checked @endif id="apartment_no_public" name="apartment_no_public" value="1">
                                        <label class="form-check-label" for="apartment_no_public">is public?</label>
                                    </div>
                                    <input type="text"
                                           class="form-control input-solid"
                                           id="apartment_no"
                                           name="apartment_no"
                                           placeholder=""
                                           value="@if(old('balcony_size3') != ""){{ old('balcony_size3') }}@else{{$property_data->balcony_size3}}@endif{{@$address->apartment_no}}">
                                </div>
                                <div class="form-group col-md-4">
                                    <div class="form-check form-check-inline" style="padding-top: 35px;">
                                        <input class="form-check-input" type="checkbox" id="luxury" @if($property_data->is_luxury ==1 || old('luxury') ==1) checked @endif name="luxury" value="1">
                                        <label class="form-check-label" for="luxury">Is Luxury?</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="exclusive" name="exclusive" @if($property_data->is_exclusive ==1 || old('exclusive') ==1) checked @endif  value="1">
                                        <label class="form-check-label" for="exclusive">Is Exclusive?</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="short_term" name="short_term" @if($property_data->short_term ==1 || old('short_term') ==1) checked @endif  value="1">
                                        <label class="form-check-label" for="short_term">Is Short Term?</label>
                                    </div>
                                </div>

                                <div class="form-group col-md-4">
                                    <label for="name">@lang('Street Address')</label>
                                    <input type="text"
                                           class="form-control input-solid"
                                           id="place_name"
                                           name="formatted_address"
                                           placeholder=""
                                           value="@if(old('formatted_address') != ""){{ old('formatted_address') }}@else{{@$property_data->location}}@endif">
                                </div>
                                <div class="form-group col-md-4" >
                                    <label for="name">@lang('City')</label>
                                    <input type="text" name="cityname" class="form-control" value="@if(old('cityname') != ""){{ old('cityname') }}@else{{@$address->line1}}@endif">
                                </div>
                                <div class="form-group col-md-4" id="city_id">
                                    <label for="name">@lang('Parish')</label>
                                    <select class="form-control select2-single " id="city"  name="city" data-width="100%">
                                        <option value="" label="&nbsp;">-----------</option>
                                        @if(isset($cities))
                                            @foreach($cities as $city)
                                                <option value="{{$city->id}}" @if($property_data->city_id ==$city->id || old('city') == $city->id) selected @endif>{{$city->name}}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>

                                <div class="form-group col-md-4">
                                    <label for="name">@lang('Postal code')</label>
                                    <input type="text"
                                           class="form-control input-solid"
                                           id="postal_code"
                                           name="postal_code"
                                           placeholder=""
                                           value="@if(old('postal_code') != ""){{ old('postal_code') }}@else{{$property_data->zip_code}}@endif">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="name">@lang('Country')</label>
                                    <select class="form-control " id="country_id"  name="country_id" data-width="100%">
                                        <option value="" label="&nbsp;">-----------</option>
                                        @if(isset($countries))
                                            @foreach($countries as $country)
                                                <option value="{{$country->id}}"
                                                        @if(@$address->country_id==$country->id || old('country_id') == $country->id) selected
                                                        @elseif(@$address->country_id=='' && @$country->name=='Barbados')
                                                        selected @endif>
                                                    {{$country->name}}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                                <div class="form-group col-md-2">
                                    <label for="name">@lang('Latitude')</label>
                                    <input type="text"
                                           class="form-control input-solid"
                                           id="us2-lat"
                                           name="lat"
                                           placeholder="@lang('Latitude')"
                                           value="@if(old('lat') != ""){{ old('lat') }}@else{{@$address->latitude}}@endif">
                                </div>
                                <div class="form-group col-md-2">
                                    <label for="name">Longitude</label>
                                    <input type="text"
                                           class="form-control input-solid"
                                           id="us2-lon"
                                           name="lng"
                                           placeholder="@lang('Longitude')"
                                           value="@if(old('lng') != ""){{ old('lng') }}@else{{@$address->longitude}}@endif">
                                    <input type="hidden" name="address_id" value="{{@$address->id}}"/>
                                    <input type="hidden" name="country-id" id="country-id" value="{{@$address->country_name}}"/>
                                    <input name="country" type="hidden" value="" id="country">

                                </div>


                                <div class="form-group col-md-12">
                                    <div class="" id="us2" style="height: 400px"></div>
                                    @if(@$property_data->gmap_address!='')
                                        @php
                                                $location  = @$property_data->gmap_address
                                        @endphp
                                    @else
                                        @php
                                            $location  = 'Suite 3 Welches St. Thomas, BB22025, Barbados';
                                        @endphp
                                    @endif
{{--                                        <input id="find" type="text" placeholder="Type in an address" name="gmap_address" value="{{@$location}}" style="width: 40%;margin-top: 5px"/>--}}
                                    <input type="text" class="form-control pac-target-input" id="us2-address" placeholder="Enter a location" autocomplete="off" value="@if(old('gmap_address') != ""){{ old('gmap_address') }}@else{{$location}}@endif"  name="gmap_address" style="margin-top: 5px">

                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card mb-4">
                <div class="card-body" id="">
                    <div class="row">
                        <div class="col-md-12">
                            <h5 class="mb-4">Description</h5>
                            <div class="form-row">
                                <div class="form-group col-md-12">
                                    <textarea name="short_descriptipon" id="short_descriptipon" rows="4" class="form-control" placeholder="Short Description">@if(old('short_descriptipon') != ""){{ old('short_descriptipon') }}@else{{$property_data->description}}@endif</textarea>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-12">
                                    <input type="hidden" name="property_id" value="{{$property_data->id}}" id="property_id">
                                    <textarea name="content" class="" id="editor1" >@if(old('content') != ""){{ old('content') }}@else{{$property_data->content}}@endif</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card mb-4">
                <div class="card-body" id="transaction-data">
                    <div class="row">
                        <div class="col-md-12">
                            <h5 class="mb-4">Transaction data</h5>
                            <div class="form-row">

                                <div class="form-group col-md-2">
                                    <label for="name">@lang('Price') &nbsp;</label>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="price_plus_tax" value="1" @if($property_data->price_plus_tax_bool ==1) checked @endif name="price_plus_tax">
                                        <label class="form-check-label" for="price_plus_tax">plus tax</label>
                                    </div>
                                    <input class="form-control" type="number" name="price" id="price" value="@if(old('price') != ""){{ old('price') }}@else{{$property_data->price}}@endif">
                                </div>
                                <div class="form-group col-md-2">
                                    <label for="name">@lang('Price per unit')</label>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" style="visibility: hidden">
                                        <label class="form-check-label" >&nbsp;</label>
                                    </div>
                                    <input class="form-control" type="number" name="price_per_m" id="price_per_m" value="@if(old('price_per_m') != ""){{ old('price_per_m') }}@else{{$property_data->price_unit}}@endif">
                                </div>
                                <div class="form-group col-md-2">
                                    <label for="name">@lang('currency') <span class="required">*</span></label>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" style="visibility: hidden">
                                        <label class="form-check-label" >&nbsp; </label>
                                    </div>
                                    <select class="form-control" name="currency_id" id="currency_id" required>
                                        <option value="">-----</option>
                                        @if(isset($currencies))
                                            @foreach($currencies as $currency)
                                                <option value="{{$currency->id}}"
                                                        @if(@$property_data->currency_id ==$currency->id || old('currency_id') == $currency->id)
                                                        selected
                                                        @elseif(@$property_data->currency_id=='' && $currency->title=='BDS') selected @endif
                                                      >{{$currency->title}}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                                <div class="form-group col-md-2">
                                    <label for="name">@lang('Broker fee') &nbsp;</label>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" @if($property_data->broker_fee_is_public ==1 || old('broker_fee_is_public') == 1) checked @endif id="broker_fee_public" name="broker_fee_public" value="1">
                                        <label class="form-check-label" for="broker_fee_public">is public</label>
                                    </div>
                                    <input class="form-control" type="number" name="broker_fee" id="broker_fee" value="@if(old('broker_fee') != ""){{ old('broker_fee') }}@else{{$property_data->broker_fee}}@endif">
                                    <select class="form-control" name="broker_fee_type" id="broker_fee_type">
                                        <option value="">----</option>
                                        <option value="percent" @if($property_data->broker_fee_type =='percent' || old('broker_fee_type') == 'percent') selected @endif>Percent</option>
                                        <option value="sum" @if($property_data->broker_fee_type =='sum' || old('broker_fee_type') == 'sum') selected @endif>Sum</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-2">
                                    <label for="name">@lang('Extra costs')</label>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" style="visibility: hidden">
                                        <label class="form-check-label" >&nbsp;</label>
                                    </div>
                                    <select class="form-control" name="extra_costs_id" id="extra_costs_id">
                                        <option value="">-----</option>
                                        @if(isset($features_subgrp))
                                            @foreach($features_subgrp as $subgrp)
                                                @php
                                                    $extra_cost_selected ='';
                                                @endphp
                                                @if($subgrp->option_name=='Extra costs' && $subgrp->type=='selectbox' && $subgrp->multiselect_integer==0)
                                                    @if(isset($property_features) && count($property_features) > 0)
                                                        @foreach($property_features as $extra_cost_feature)
                                                            @php
                                                                if($extra_cost_feature->feature_id==$subgrp->id || old('extra_costs_id') == $subgrp->id)
                                                                {
                                                                $extra_cost_selected = 'selected';
                                                                break;
                                                                }
                                                            @endphp
                                                        @endforeach
                                                    @endif
                                                    <option value="{{$subgrp->id}}" {{$extra_cost_selected}}>{{$subgrp->name}}</option>
                                                @endif
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                                <div class="form-group col-md-2">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" style="visibility: hidden">
                                        <label class="form-check-label" >&nbsp;</label>
                                    </div>
                                    <label for="name">@lang('Price per day')</label>
                                    <input class="form-control" type="number" name="price_per_day" id="price_per_day" value="@if(old('price_per_day') != ""){{ old('price_per_day') }}@else{{$property_data->price_per_day}}@endif">
                                </div>
                                <div class="form-group col-md-2">
                                    <label for="name">@lang('Deposit')</label>
                                    <input class="form-control" type="number" name="deposit" id="deposit" value="@if(old('deposit') != ""){{ old('deposit') }}@else{{$property_data->deposit}}@endif">
                                </div>
                                <div class="form-group col-md-2">
                                    <label for="name">@lang('Advance')</label>
                                    <input class="form-control" type="number" name="advance" id="advance" value="@if(old('advance') != ""){{ old('advance') }}@else{{$property_data->advance}}@endif">
                                </div>
                                {{--<div class="form-group col-md-2">--}}
                                    {{--<div class="form-check form-check-inline">--}}
                                        {{--<input class="form-check-input" type="checkbox" @if($property_data->booked_until_bool ==1) checked @endif id="booked_until_bool" name="booked_until_bool" value="1">--}}
                                        {{--<label class="form-check-label" for="booked_until_bool">booked until</label>--}}
                                    {{--</div>--}}
                                    {{--<div class="form-check form-check-inline">--}}
                                        {{--<input class="form-check-input" type="checkbox" style="visibility: hidden">--}}
                                        {{--<label class="form-check-label" >&nbsp;</label>--}}
                                    {{--</div>--}}
                                    {{--<input class="form-control datepicker" data-date-format='yyyy-mm-dd' placeholder="Date" name="booked_until" id="booked_until" value="{{$property_data->booked_until}}">--}}
                                {{--</div>--}}


                                <div class="form-group col-md-8">
                                    <br>
                                    <div class="form-check form-check-inline" style="padding-top: 10px">
                                        <input class="form-check-input" type="checkbox" id="electricity_bool"  name="electricity_bool" value="1" @if($property_data->electricity_bool ==1 || old('electricity_bool') == 1) checked @endif>
                                        <label class="form-check-label" for="electricity_bool">Electricity</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="gas_bool" name="gas_bool" value="1" @if($property_data->gas_bool ==1 || old('gas_bool') == 1) checked @endif>
                                        <label class="form-check-label" for="gas_bool">Gas</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="water_bool" name="water_bool" value="1" @if($property_data->water_bool ==1 || old('water_bool') == 1) checked @endif>
                                        <label class="form-check-label" for="water_bool">Water</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="heating_bool" name="heating_bool" value="1" @if($property_data->heating_bool ==1 || old('heating_bool') == 1) checked @endif>
                                        <label class="form-check-label" for="heating_bool">Heating</label>
                                    </div>
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="name">@lang('Sales Pipeline Status')</label>
                                    <select class="form-control" name="sales_status">
                                        <option value="">----</option>
                                        <option value="yellow" @if($property_data->sales_status =='yellow' || old('sales_status') == 'yellow') selected @endif >Oppurtunity</option>
                                        <option value="green" @if($property_data->sales_status =='green' || old('sales_status') == 'green') selected @endif>Negotiation</option>
                                        <option value="blue" @if($property_data->sales_status =='blue' || old('sales_status') == 'blue') selected @endif>Closing</option>
                                        <option value="red" @if($property_data->sales_status =='red' || old('sales_status') == 'red') selected @endif>Amend & resent</option>
                                        <option value="purple" @if($property_data->sales_status =='purple' || old('sales_status') == 'purple') selected @endif>Confirmed</option>

                                    </select>
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="name">@lang('Sale Price')</label>
                                    <input class="form-control" type="number" id="sale_price" name="sale_price" value="@if(old('sale_price') != ""){{ old('sale_price') }}@else{{@($property_data->sale_price)}}@endif" step="any">
                                </div>

                                <div class="form-group col-md-3">
                                    <label for="name">@lang('Sale Commission Percentage(%)')</label>
                                    <input class="form-control" type="number" id="sale_commission_percentage" name="sale_commission_percentage" value="@if(old('sale_commission_percentage') != ""){{ old('sale_commission_percentage') }}@else{{@($property_data->sale_comm_percentage)}}@endif" step="any">
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="name">@lang('Sale Commission')</label>
                                    <input class="form-control" type="number" id="sale_commission" name="sale_commission" value="@if(old('sale_commission') != ""){{ old('sale_commission') }}@else{{@($property_data->sale_commission)}}@endif" step="any">
                                </div>
                                <hr>

                                <table id="myTable" class=" table order-list">
                                    <thead>
                                    <tr>
                                        <td width="20%" style="font-size: 13px"> <label for="name">@lang('Client')</label></td>
                                        <td width="20%" style="font-size: 13px">Offer Date</td>
                                        <td width="20%" style="font-size: 13px">Offer Amount</td>
                                        {{--  <td width="15%">Default</td>  --}}
                                        <td width="20%" style="font-size: 13px">Notes</td>
                                    </tr>
                                    </thead>
                                    <tbody>

                                    @if(@$offers->offers!='')
                                        @for($i=0;$i<count(@$offers->offers);$i++)
                                            <tr class="data-tr">
                                                <td width="20%" class="tr-class">
                                                    @if(isset($contacts))
                                                    @foreach($contacts as $contactt)
                                                    @if($offers->offers[$i]->client_offer==$contactt->id)
                                                      @php
                                                          if($contactt->first_name!=''||$contactt->last_name!=''){
                                                            @$text = $contactt->first_name.' '.$contactt->last_name;

                                                          }
                                                          else {
                                                            @$text = $contactt->email;

                                                          }
                                                      @endphp
                                                    @endif
                                                   @endforeach
                                                   @endif
                                                    <select class="form-control client" name="client_offer[]" id="client_offer" data-width="100%">
                                                        <option value='0'> -- Select Contact --</option>
                                                        <option value="{{$offers->offers[$i]->client_offer}}" selected="selected">{{ @$text }}</option>
                                                    </select>

                                                    {{-- <select class="form-control" id="client_offer"  name="client_offer[]" data-width="100%">
                                                        <option value="" label="&nbsp;">-----------</option>
                                                        @if(isset($contacts))
                                                            @foreach($contacts as $contactt)
                                                                @if($contactt->first_name!='' || $contactt->last_name!='' || $contactt->email!='')
                                                                    <option value="{{$contactt->id}}" @if(@$offers->offers[$i]->client_offer ==$contactt->id) selected @endif>{{$contactt->first_name}} {{$contactt->last_name}} @if($contactt->email!='') {{$contactt->email}} @endif</option>
                                                                @endif
                                                            @endforeach
                                                        @endif
                                                    </select> --}}
                                                </td>
                                                <td width="20%">
                                                    <input type="date" data-date-format="yyyy-mm-dd" class="form-control" name="offer_date[]" id="offer_date" placeholder=""  value="{{@$offers->offers[$i]->offer_date}}" >

                                                </td>
                                                <td width="20%">
                                                    <input type="text" class="form-control " name="offer_amount[]" id="offer_amount" placeholder=""  value="{{@$offers->offers[$i]->offer_amount}}">
                                                </td>
                                                <td width="20%">
                                                    <textarea type="text" class="form-control" name="offer_notes[]" id="offer_notes" placeholder="" >{{@$offers->offers[$i]->offer_notes}}</textarea>
                                                </td>
                                                <td class="col-sm-2"><input type="button" class="ibtnDel btn btn-md btn-danger "  value="Delete"><i class="fa fa-trash"></i></td>
                                            </tr>
                                        @endfor
                                    @endif

                                    </tbody>
                                    <tfoot>
                                    <tr>
                                        <td colspan="5" style="text-align: left;">
                                            <input type="button" class="btn btn-primary mt-5 " id="addrow" value="Add More" />
                                        </td>
                                    </tr>
                                    <tr>
                                    </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card mb-4">
                <div class="card-body" id="description">
                    <div class="row">
                        <div class="col-md-12">
                            <h5 class="mb-4">Property Details - Land </h5>
                            <div class="form-row">
                                <div class="form-group col-md-3">
                                <label for="name">Land Size(Gross)</label>
                                <input type="number" class="form-control" name="land_size" id="land_size" value="@if(old('land_size') != ""){{ old('land_size') }}@else{{$property_data->land_area}}@endif">
                                </div>

                                <div class="form-group col-md-3">
                                    <label for="name">Unit</label>
                                    <select class="form-control" name="land_unit" id="land_unit">
                                        <option value="">-----</option>
                                        @if(isset($features_subgrp))
                                            @foreach($features_subgrp as $subgrp)
                                                @if($subgrp->option_name=='Unit of Measure' && $subgrp->type=='selectbox' && $subgrp->multiselect_integer==0)

                   <option value="{{$subgrp->name}}" @if(@$property_data->land_unit==$subgrp->name)
                   selected
                           @elseif(@$property_data->land_unit=='' && $subgrp->name=='sq. ft') selected @endif>{{$subgrp->name}}</option>
                                                @endif
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="name">Road Reserve</label>
                                    <input type="text" name="road_reserve" id="road_reserve" class="form-control" value="@if(old('road_reserve') != ""){{ old('road_reserve') }}@else{{$property_data->road_reserve}}@endif">
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="name">Land Area Net</label>
                                    <input type="text" class="form-control" name="land_area_net" id="land_area_net" value="@if(old('land_area_net') != ""){{ old('land_area_net') }}@else{{$property_data->land_area_net}}@endif">
                                </div>

                                <div class="form-group col-md-3">
                                <label for="name">@lang('Ownership')</label>
                                <select class="form-control" name="ownership_id" id="ownership_id">
                                <option value="">-----</option>
                                @if(isset($features_subgrp))
                                @foreach($features_subgrp as $subgrp)
                                @php
                                $ownership_feature_selected='';
                                @endphp
                                @if($subgrp->option_name=='Ownership' && $subgrp->type=='selectbox' && $subgrp->multiselect_integer==0)
                                @if(isset($property_features) && count($property_features) > 0)
                                @foreach($property_features as $ownership_feature)
                                @php
                                if($ownership_feature->feature_id==$subgrp->id)
                                {
                                $ownership_feature_selected = 'selected';
                                break;
                                }
                                @endphp
                                @endforeach
                                @endif
                                <option value="{{$subgrp->id}}" {{$ownership_feature_selected}}>{{$subgrp->name}}</option>
                                @endif
                                @endforeach
                                @endif
                                </select>
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="name">Land Tax Referrence #</label>
                                    <input type="text" class="form-control" name="land_tax_ref" id="land_tax_ref" value="@if(old('land_tax_ref') != ""){{ old('land_tax_ref') }}@else{{ $property_data->land_tax_ref }}@endif">
                                    </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card mb-4">
                <div class="card-body" id="description">
                    <div class="row">
                        <div class="col-md-12">
                            <h5 class="mb-4">Property Details - Building </h5>
                            <div class="form-row">
                                <div class="form-group col-md-2">
                                    <label for="name">@lang('Condition')</label>
                                    <select class="form-control" name="condition_id" id="condition_id">
                                        <option value="">-----</option>
                                        @if(isset($features_subgrp))
                                            @foreach($features_subgrp as $subgrp)
                                                @php
                                                    $condition_feature_selected='';
                                                @endphp
                                                @if($subgrp->option_name=='Condition' && $subgrp->type=='selectbox' && $subgrp->multiselect_integer==0)
                                                    @if(isset($property_features) && count($property_features) > 0)
                                                        @foreach($property_features as $condition_feature)
                                                            @php
                                                                if($condition_feature->feature_id==$subgrp->id )
                                                                {
                                                                $condition_feature_selected = 'selected';
                                                                break;
                                                                }
                                                            @endphp
                                                        @endforeach
                                                    @endif
                                                    <option value="{{$subgrp->id}}" {{$condition_feature_selected}}>{{$subgrp->name}}</option>
                                                @endif
                                            @endforeach
                                        @endif
                                    </select>
                                </div>

                                <div class="form-group col-md-2">
                                    <label for="name">Building structure</label>
                                    <select class="form-control" name="building_structure_id" id="building_structure_id">
                                        <option value="">-----</option>
                                        @if(isset($features_subgrp))
                                            @foreach($features_subgrp as $subgrp)
                                                @php
                                                    $building_structure_feature_selected='';
                                                @endphp
                                                @if($subgrp->option_name=='Building structure' && $subgrp->type=='selectbox' && $subgrp->multiselect_integer==0)
                                                    @if(isset($property_features) && count($property_features) > 0)
                                                        @foreach($property_features as $building_structure_feature)
                                                            @php
                                                                if($building_structure_feature->feature_id==$subgrp->id)
                                                                {
                                                                $building_structure_feature_selected = 'selected';
                                                                break;
                                                                }
                                                            @endphp
                                                        @endforeach
                                                    @endif
                                                    <option value="{{$subgrp->id}}" {{$building_structure_feature_selected}}>{{$subgrp->name}}</option>
                                                @endif
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                                <div class="form-group col-md-2">
                                    <label for="name">Building year</label>
                                    <select class="form-control" name="building_yr" id="building_yr">
                                        <option value="">-----</option>
                                        @for($i=1901;$i<=2023;$i++)
                                            <option value="{{$i}}" @if($property_data->building_year ==$i) selected @endif>{{$i}}</option>
                                        @endfor
                                    </select>
                                </div>
                                <div class="form-group col-md-2">
                                    <label for="name">Area</label>
                                    <input type="number" class="form-control" name="area" id="area" value="@if(old('area') != ""){{ old('area') }}@else{{$property_data->floor_area}}@endif">
                                </div>
                                <div class="form-group col-md-2">
                                    <label for="name">Unit of Measure</label>
                                    <select class="form-control" name="unit_of_measure" id="unit_of_measure">
                                        <option value="">-----</option>
                                        @if(isset($features_subgrp))
                                            @foreach($features_subgrp as $subgrp)
                                                @php
                                                    $unit_of_measure='';
                                                @endphp
                                                @if($subgrp->option_name=='Unit of Measure' && $subgrp->type=='selectbox' && $subgrp->multiselect_integer==0)
                                                    @if(isset($property_features) && count($property_features) > 0)
                                                        @foreach($property_features as $measure_feature)
                                                            @php
                                                                if($measure_feature->feature_id==$subgrp->id)
                                                                {
                                                                $unit_of_measure = 'selected';
                                                                break;
                                                                }
                                                            @endphp
                                                        @endforeach
                                                    @endif
                                                    <option value="{{$subgrp->id}}" {{$unit_of_measure}}>{{$subgrp->name}}</option>
                                                @endif
                                            @endforeach
                                        @endif
                                    </select>
                                    <input type="hidden" name="building_unit" id="building_unit" value="">
                                </div>
                                <div class="form-group col-md-2">
                                    <label for="name">No. of floors</label>
                                    <select class="form-control" name="no_of_floors" id="no_of_floors">
                                        <option value="">-----</option>
                                        @for($i=0;$i<20;$i++)
                                            <option value="{{$i}}" @if($property_data->number_floor ==$i) selected @endif>{{$i}}</option>
                                        @endfor
                                    </select>
                                </div>

                                <div class="form-group col-md-2">
                                    <label for="name">No. of bedrooms</label>
                                    <select class="form-control" name="no_of_bedrooms" id="no_of_bedrooms">
                                        <option value="">-----</option>
                                        @for($i=0;$i<10;$i++)
                                            <option value="{{$i}}" @if($property_data->number_bedroom ==$i) selected @endif>{{$i}}</option>
                                        @endfor
                                    </select>
                                </div>
                                <div class="form-group col-md-2">
                                    <label for="name">No. of bathrooms</label>
                                    <select class="form-control" name="no_of_bathrooms" id="no_of_bathrooms">
                                        <option value="">-----</option>
                                        @for($i=0;$i<6;$i++)
                                            <option value="{{$i}}" @if($property_data->number_bathroom ==$i) selected @endif>{{$i}}</option>
                                        @endfor
                                    </select>
                                </div>
                                <div class="form-group col-md-2">
                                    <label for="name">No. of livingrooms</label>
                                    <select class="form-control" name="no_of_living_rooms" id="no_of_living_rooms">
                                        <option value="">-----</option>
                                        @for($i=0;$i<20;$i++)
                                            <option value="{{$i}}" @if($property_data->no_of_living_rooms ==$i) selected @endif>{{$i}}</option>
                                        @endfor
                                    </select>
                                </div>
                                <div class="form-group col-md-2">
                                    <label for="name">No. of kitchens</label>
                                    <select class="form-control" name="no_of_kitchens" id="no_of_kitchens">
                                        <option value="">-----</option>
                                        @for($i=0;$i<20;$i++)
                                            <option value="{{$i}}" @if($property_data->no_of_kitchens ==$i) selected @endif>{{$i}}</option>
                                        @endfor
                                    </select>
                                </div>
                                <div class="form-group col-md-2">
                                    <label for="name">No. of Powder Rooms</label>
                                    <select class="form-control" name="no_of_powder" id="no_of_powder">
                                        <option value="">-----</option>
                                        @for($i=0;$i<6;$i++)
                                            <option value="{{$i}}" @if($property_data->number_powder ==$i) selected @endif>{{$i}}</option>
                                        @endfor
                                    </select>
                                </div>

                                {{--<div class="form-group col-md-2">--}}
                                    {{--<label for="name">kitchen Area</label>--}}
                                    {{--<input type="number" class="form-control" name="kitchen_area" id="kitchen_area" value="{{$property_data->kitchen_area}}">--}}
                                {{--</div>--}}
                                {{--<div class="form-group col-md-2">--}}
                                    {{--<label for="name">Stove</label>--}}
                                    {{--<select class="form-control" name="stove_id" id="stove_id">--}}
                                        {{--<option value="">-----</option>--}}
                                        {{--@if(isset($features_subgrp))--}}
                                            {{--@foreach($features_subgrp as $subgrp)--}}
                                                {{--@php--}}
                                                    {{--$stove_feature_selected='';--}}
                                                {{--@endphp--}}
                                                {{--@if($subgrp->option_name=='Stove' && $subgrp->type=='selectbox' && $subgrp->multiselect_integer==0)--}}
                                                    {{--@if(isset($property_features) && count($property_features) > 0)--}}
                                                        {{--@foreach($property_features as $stove_feature)--}}
                                                            {{--@php--}}
                                                                {{--if($stove_feature->feature_id==$subgrp->id)--}}
                                                                {{--{--}}
                                                                {{--$stove_feature_selected = 'selected';--}}
                                                                {{--break;--}}
                                                                {{--}--}}
                                                            {{--@endphp--}}
                                                        {{--@endforeach--}}
                                                    {{--@endif--}}
                                                    {{--<option value="{{$subgrp->id}}" {{$stove_feature_selected}}>{{$subgrp->name}}</option>--}}
                                                {{--@endif--}}
                                            {{--@endforeach--}}
                                        {{--@endif--}}
                                    {{--</select>--}}
                                {{--</div>--}}
                                {{--<div class="form-group col-md-2">--}}
                                    {{--<label for="name">No.of rooms</label>--}}
                                    {{--<select class="form-control" name="no_of_rooms" id="no_of_rooms">--}}
                                        {{--<option value="">-----</option>--}}
                                        {{--@for($i=0;$i<20;$i++)--}}
                                            {{--<option value="{{$i}}" @if($property_data->no_of_rooms ==$i) selected @endif>{{$i}}</option>--}}
                                        {{--@endfor--}}
                                    {{--</select>--}}
                                {{--</div>--}}


                                {{--<div class="form-group col-md-2">--}}
                                    {{--<label for="name">No. of Wcs</label>--}}
                                    {{--<select class="form-control" name="no_of_wcs" id="no_of_wcs">--}}
                                        {{--<option value="">-----</option>--}}
                                        {{--@for($i=0;$i<6;$i++)--}}
                                            {{--<option value="{{$i}}" @if($property_data->no_of_wcs ==$i) selected @endif>{{$i}}</option>--}}
                                        {{--@endfor--}}
                                    {{--</select>--}}
                                {{--</div>--}}



                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card mb-4">
                <div class="card-body" id="surroundings">
                    <div class="row">
                        <div class="col-md-12">
                            <h5 class="mb-4">Surroundings</h5>
                            <div class="form-row">
                                <div class="form-group col-md-3">
                                    <label for="name">@lang('Body of water')</label>
                                    <select class="form-control" name="body_of_water_id" id="body_of_water_id">
                                        <option value="">-----</option>
                                        @if(isset($features_subgrp))
                                            @foreach($features_subgrp as $subgrp)
                                                @php
                                                    $body_of_water_feature_selected ='';
                                                @endphp
                                                @if($subgrp->option_name=='Body of water' && $subgrp->type=='selectbox' && $subgrp->multiselect_integer==0)
                                                    @if(isset($property_features) && count($property_features) > 0)
                                                        @foreach($property_features as $body_of_water_feature)
                                                            @php
                                                                if($body_of_water_feature->feature_id==$subgrp->id)
                                                                {
                                                                $body_of_water_feature_selected = 'selected';
                                                                break;
                                                                }
                                                            @endphp
                                                        @endforeach
                                                    @endif
                                                    <option value="{{$subgrp->id}}" {{$body_of_water_feature_selected}}>{{$subgrp->name}}</option>
                                                @endif
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="name">@lang('Location')</label>
                                    <select class="form-control" name="surrounding_location_id" id="surrounding_location_id">
                                        <option value="" >-----</option>
                                        @if(isset($features_subgrp))
                                            @foreach($features_subgrp as $subgrp)
                                                @php
                                                    $surrounding_location_feature_selected='';
                                                @endphp
                                                @if($subgrp->option_name=='Location' && $subgrp->type=='selectbox' && $subgrp->multiselect_integer==0)
                                                    @if(isset($property_features) && count($property_features) > 0)
                                                        @foreach($property_features as $surrounding_location_feature)
                                                            @php
                                                                if($surrounding_location_feature->feature_id==$subgrp->id)
                                                                {
                                                                $surrounding_location_feature_selected = 'selected';
                                                                break;
                                                                }
                                                            @endphp
                                                        @endforeach
                                                    @endif
                                                    <option value="{{$subgrp->id}}" {{$surrounding_location_feature_selected}}>{{$subgrp->name}}</option>
                                                @endif
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="name">@lang('Nearby buildings')</label>
                                    <select class="form-control" name="surrounding_nearby_building_id" id="surrounding_nearby_building_id">
                                        <option value="">-----</option>
                                        @if(isset($features_subgrp))
                                            @foreach($features_subgrp as $subgrp)
                                                @php
                                                    $nearby_building_feature_selected ='';
                                                @endphp
                                                @if($subgrp->option_name=='Nearby buildings' && $subgrp->type=='selectbox' && $subgrp->multiselect_integer==0)
                                                    @if(isset($property_features) && count($property_features) > 0)
                                                        @foreach($property_features as $nearby_building_feature)
                                                            @php
                                                                if($nearby_building_feature->feature_id==$subgrp->id)
                                                                {
                                                                $nearby_building_feature_selected = 'selected';
                                                                break;
                                                                }
                                                            @endphp
                                                        @endforeach
                                                    @endif
                                                    <option value="{{$subgrp->id}}" {{$nearby_building_feature_selected}}>{{$subgrp->name}}</option>
                                                @endif
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="name">@lang('Name')</label>
                                    <input class="form-control" type="text" name="surrounding_name" id="surrounding_name" value="@if(old('surrounding_name') != ""){{ old('surrounding_name') }}@else{{$property_data->surrounding_name}}@endif">
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="name">@lang('Distance')</label>
                                    <input class="form-control" type="number" name="surrounding_distance" id="surrounding_distance" value="@if(old('surrounding_distance') != ""){{ old('surrounding_distance') }}@else{{$property_data->surrounding_distance}}@endif">
                                </div>
<!--                                --><?php //dd($property_data); ?>
                                <div class="form-group col-md-3">
                                    <label for="name">Unit of Measure</label>
                                    <select class="form-control" name="surrounding_unit_measure" id="surrounding_unit_measure">
                                        <option value="">---------</option>
                                        @if(isset($features_subgrp))
                                            @foreach($features_subgrp as $subgrp)
                                                @if($subgrp->option_name=='Unit of Measure' && $subgrp->type=='selectbox' && $subgrp->multiselect_integer==0)
                                                    <option value="{{$subgrp->name}}" @if($property_data->surrounding_unit_measure ==$subgrp->name) selected @endif>{{$subgrp->name}}</option>
                                                @endif
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body" id="parking">
                    <div class="row">
                        <div class="col-md-12">
                            <h5 class="mb-4">Parking</h5>
                            <div class="form-row">
                                <div class="form-group col-md-4">
                                    <label for="name">@lang('Parking')</label>
                                    <select class="form-control select2-multiple" multiple name="parking_id[]" >
                                        <option value="">-----</option>
                                        @if(isset($features_subgrp))
                                            @foreach($features_subgrp as $subgrp)
                                                @php
                                                    $parking_feature_selected='';
                                                @endphp
                                                @if($subgrp->option_name=='Parking' && $subgrp->type=='selectbox' && $subgrp->multiselect_integer==1)
                                                    @if(isset($property_features) && count($property_features) > 0)
                                                        @foreach($property_features as $parking_feature)
                                                            @php
                                                                if($parking_feature->feature_id==$subgrp->id)
                                                                {
                                                                $parking_feature_selected = 'selected';
                                                                break;
                                                                }
                                                            @endphp
                                                        @endforeach
                                                    @endif
                                                    <option value="{{$subgrp->id}}" {{$parking_feature_selected}}>{{$subgrp->name}}</option>
                                                @endif
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="name">@lang('No. of parking spaces')</label>
                                    <input type="number" class="form-control" name="no_of_parking_spaces" id="no_of_parking_spaces" value="@if(old('no_of_parking_spaces') != ""){{ old('no_of_parking_spaces') }}@else{{$property_data->no_of_parking_spaces}}@endif">
                                </div>
                                <div class="form-group col-md-4">
                                    <br>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="parking_paid" @if($property_data->parking_is_paid ==1 || old('parking_paid') ==1) checked @endif name="parking_paid" value="1">
                                        <label class="form-check-label" for="parking_paid">paid</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="parking_free" name="parking_free" @if($property_data->parking_is_free ==1 || old('parking_is_free') ==1) checked @endif  value="1">
                                        <label class="form-check-label" for="parking_free">free</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card mb-4">
                <div class="card-body" id="balconies">
                    <div class="row">
                        <div class="col-md-12">
                            <h5 class="mb-4">Balconies</h5>
                            <div class="form-row">
                                <div class="form-group col-md-3">
                                    <label for="name">@lang('Balcony')</label>
                                    <select class="form-control" name="balcony_1" id="balcony_1">
                                        <option value="">-----</option>
                                        @if(isset($features_subgrp))
                                            @foreach($features_subgrp as $subgrp)
                                                @if($subgrp->option_name=='Balcony' && $subgrp->type=='selectbox' && $subgrp->multiselect_integer==0)
                                                    <option value="{{$subgrp->name}}" @if($property_data->balcony1 ==$subgrp->name || old('balcony_1') == $subgrp->name) selected @endif>{{$subgrp->name}}</option>
                                                @endif
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="name">@lang('Unit of Measure') </label>
                                    <select class="form-control" name="balcony_unit_measure1">
                                        <option value="">---------</option>
                                    @if(isset($features_subgrp))
                                        @foreach($features_subgrp as $subgrp)
                                            @if($subgrp->option_name=='Unit of Measure' && $subgrp->type=='selectbox' && $subgrp->multiselect_integer==0)
                                                <option value="{{$subgrp->name}}" @if($property_data->balcony_unit_measure1 ==$subgrp->name || old('balcony_unit_measure1') == $subgrp->name) selected @endif>{{$subgrp->name}}</option>
                                            @endif
                                        @endforeach
                                    @endif
                                    </select>

                                </div>
                                <div class="form-group col-md-3">
                                    <label for="name">@lang('Size') </label>
                                    <input type="number"
                                           class="form-control input-solid"
                                           id="balcony_size_1"
                                           name="balcony_size_1"
                                           placeholder=""
                                           value="@if(old('balcony_size1') != ""){{ old('balcony_size1') }}@else{{$property_data->balcony_size1}}@endif">
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-3">
                                    <label for="name">@lang('Balcony')</label>
                                    <select class="form-control" name="balcony_2" id="balcony_2">
                                        <option value="">-----</option>
                                        @if(isset($features_subgrp))
                                            @foreach($features_subgrp as $subgrp)
                                                @if($subgrp->option_name=='Balcony' && $subgrp->type=='selectbox' && $subgrp->multiselect_integer==0)
                                                    <option value="{{$subgrp->name}}" @if($property_data->balcony2 ==$subgrp->name || old('balcony_2') == $subgrp->name) selected @endif>{{$subgrp->name}}</option>
                                                @endif
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="name">@lang('Unit of Measure') </label>
                                    <select class="form-control" name="balcony_unit_measure2">
                                        <option value="">---------</option>
                                        @if(isset($features_subgrp))
                                            @foreach($features_subgrp as $subgrp)
                                                @if($subgrp->option_name=='Unit of Measure' && $subgrp->type=='selectbox' && $subgrp->multiselect_integer==0)
                                                    <option value="{{$subgrp->name}}" @if($property_data->balcony_unit_measure2 ==$subgrp->name || old('balcony_unit_measure2') == $subgrp->name) selected @endif>{{$subgrp->name}}</option>
                                                @endif
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="name">@lang('Size') </label>
                                    <input type="number"
                                           class="form-control input-solid"
                                           id="balcony_size_2"
                                           name="balcony_size_2"
                                           placeholder=""
                                           value="@if(old('balcony_size2') != ""){{ old('balcony_size2') }}@else{{$property_data->balcony_size2}}@endif">
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-3">
                                    <label for="name">@lang('Balcony')</label>
                                    <select class="form-control" name="balcony_3" id="balcony_3">
                                        <option value="">-----</option>
                                        @if(isset($features_subgrp))
                                            @foreach($features_subgrp as $subgrp)
                                                @if($subgrp->option_name=='Balcony' && $subgrp->type=='selectbox' && $subgrp->multiselect_integer==0)
                                                    <option value="{{$subgrp->name}}" @if($property_data->balcony3 ==$subgrp->name || old('balcony_3') == $subgrp->name) selected @endif>{{$subgrp->name}}</option>
                                                @endif
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="name">@lang('Unit of Measure') </label>
                                    <select class="form-control" name="balcony_unit_measure3">
                                        <option value="">---------</option>
                                        @if(isset($features_subgrp))
                                            @foreach($features_subgrp as $subgrp)
                                                @if($subgrp->option_name=='Unit of Measure' && $subgrp->type=='selectbox' && $subgrp->multiselect_integer==0)
                                                    <option value="{{$subgrp->name}}" @if($property_data->balcony_unit_measure3 ==$subgrp->name || old('balcony_unit_measure3') == $subgrp->name) selected @endif>{{$subgrp->name}}</option>
                                                @endif
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="name">@lang('Size') </label>
                                    <input type="number"
                                           class="form-control input-solid"
                                           id="balcony_size_3"
                                           name="balcony_size_3"
                                           placeholder=""
                                           value="@if(old('balcony_size3') != ""){{ old('balcony_size3') }}@else{{$property_data->balcony_size3}}@endif">
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-3">
                                    <label for="name">@lang('Balcony') </label>
                                    <select class="form-control" name="balcony_4" id="balcony_4">
                                        <option value="">-----</option>
                                        @if(isset($features_subgrp))
                                            @foreach($features_subgrp as $subgrp)
                                                @if($subgrp->option_name=='Balcony' && $subgrp->type=='selectbox' && $subgrp->multiselect_integer==0)
                                                    <option value="{{$subgrp->name}}" @if($property_data->balcony4 ==$subgrp->name || old('balcony_4') == $subgrp->name) selected @endif>{{$subgrp->name}}</option>
                                                @endif
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="name">@lang('Unit of Measure') </label>
                                    <select class="form-control" name="balcony_unit_measure4">
                                        <option value="">---------</option>
                                        @if(isset($features_subgrp))
                                            @foreach($features_subgrp as $subgrp)
                                                @if($subgrp->option_name=='Unit of Measure' && $subgrp->type=='selectbox' && $subgrp->multiselect_integer==0)
                                                    <option value="{{$subgrp->name}}" @if($property_data->balcony_unit_measure4 ==$subgrp->name || old('balcony_unit_measure4') == $subgrp->name) selected @endif>{{$subgrp->name}}</option>
                                                @endif
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="name">@lang('Size') </label>
                                    <input type="number"
                                           class="form-control input-solid"
                                           id="balcony_size_4"
                                           name="balcony_size_4"
                                           placeholder=""
                                           value="@if(old('balcony_size4') != ""){{ old('balcony_size4') }}@else{{$property_data->balcony_size4}}@endif">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @if(isset($features))
                @foreach($features as $feature)
                    @php
                        $feature_options =  DB::table('re_features')
                       ->join('re_features_option_groups', 're_features.re_feature_option_group_id', '=', 're_features_option_groups.id')
                       ->select('re_features.*')
                       ->where('re_features.re_feature_option_group_id', $feature->id)
                       ->where('re_features.status', 'published')
                       ->where('re_features.active', 1)
                       ->where('re_features_option_groups.is_main_group', 1)
                       ->get();
                    @endphp
                    @if(isset($feature_options) && count($feature_options) > 0)
                        <div class="card mb-4" id="property-features">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <h5 class="mb-4">@if($feature->name=='Heating') Heating/Cooling @else {{$feature->name}} @endif</h5>
                                        <hr>
                                        <div class="form-row">
                                            @foreach($feature_options as $option)
                                                @php
                                                $checked  = '';
                                                @endphp
                                                @if($feature->multiselect_integer==1 && $feature->type=='checkbox')
                                                    @if(isset($property_features) && count($property_features) > 0)
                                                    @foreach($property_features as $property_feature)
                                                        @php
                                                        if($property_feature->feature_id==$option->id || old('features[]') == $option->id )
                                                        {
                                                        $checked = 'checked';
                                                        break;
                                                        }
                                                        @endphp
                                                    @endforeach
                                                    @endif
                                                    <div class="form-group col-md-3">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="checkbox" {{$checked}} id="features[]" name="features[]" value="{{$option->id}}">
                                                            <label class="form-check-label" for="inlineCheckbox1">{{$option->name}}{{$checked}}</label>
                                                        </div>
                                                    </div>
                                                @endif
                                            @endforeach
                                            @if($feature->multiselect_integer==1 && $feature->type=='selectbox')
                                                <div class="form-group col-md-6">
                                                    <select class="form-control select2-multiple" multiple="multiple" id="features[]" name="features[]" data-width="100%">                    @foreach($feature_options as $option)
                                                             @php
                                                             $selected ='';                                                                                                                                  @endphp
                                                            @if(isset($property_features) && count($property_features) > 0)
                                                             @foreach($property_features as $property_feature_select)
                                                                @php
                                                                    if($property_feature_select->feature_id==$option->id)
                                                                    {
                                                                    $selected = 'checked';
                                                                    break;
                                                                    }
                                                                @endphp
                                                            @endforeach                                                                                                                                   @endif
                                                            <option value="{{$option->id}}" {{$selected}}>{{$option->name}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            @endif

            <div class="card mb-4" id="cobroke-details">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <h5 class="mb-4">Cobroke Details  <button type="button" class="btn btn-primary mb-1 btn-square" data-toggle="modal" data-target="#createContact">Create Contact <span class="glyph-icon simple-icon-user-follow ml-2"></span></button></h5>
                            <div class="form-row">
                                <div class="form-group col-md-3">
                                    <label for="name">@lang('First Name')<span class="required">*</span></label>
                                    <select class="custom-select" name="cobroke_contact_id" id="cobroke_contact_id" >
                                        <option value='0'> -- Select Contact --</option>
                                    </select>
                                    {{--<select class="form-control select2-single contact-det" id="cobroke_contact_id"  name="cobroke_contact_id" data-width="100%">--}}
                                        {{--<option value="" label="&nbsp;">-----------</option>--}}
                                        {{--@if(isset($contacts))--}}
                                            {{--@foreach($contacts as $contact)--}}
                                                {{--<option value="{{$contact->id}}" @if($property_data->crm_cobroke_id ==$contact->id) selected @endif>{{$contact->first_name}}</option>--}}
                                    {{--@endforeach--}}
                                    {{--@endif--}}
                                    {{--</select>--}}
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="name">@lang('First Name')</label>
                                    <input type="text"
                                           class="form-control input-solid"
                                           id="cobroke_first_name"
                                           name="cobroke_first_name"
                                           placeholder=""
                                           value="{{$property_cobrokes->first_name}}" readonly>
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="name">@lang('Last Name')</label>
                                    <input type="text"
                                           class="form-control input-solid"
                                           id="cobroke_last_name"
                                           name="cobroke_last_name"
                                           placeholder=""
                                           value="{{$property_cobrokes->last_name}}" readonly>
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="name">@lang('Phone')</label>
                                    <input type="text"
                                           class="form-control input-solid"
                                           id="cobroke_phone"
                                           name="cobroke_phone"
                                           placeholder=""
                                           value="{{$property_cobrokes->phone}}" readonly>
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="name">@lang('Email')</label>
                                    <input type="text"
                                           class="form-control input-solid"
                                           id="cobroke_email"
                                           name="cobroke_email"
                                           placeholder=""
                                           value="{{$property_cobrokes->email}}" readonly>
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="name">@lang('Cobroke percentage(%)')</label>
                                    <input type="number"
                                           class="form-control input-solid"
                                           id="cobroke_percentage"
                                           name="cobroke_percentage"
                                           placeholder=""
                                           value="@if(old('cobroke_percentage') != ""){{ old('cobroke_percentage') }}@else{{$property_data->cobroke_percentage}}@endif">
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="name">@lang('Cobroke commission amount')</label>
                                    <input type="number"
                                           class="form-control input-solid"
                                           id="cobroke_commission"
                                           name="cobroke_commission"
                                           placeholder=""
                                           value="@if(old('cobroke_commission') != ""){{ old('cobroke_commission') }}@else{{$property_data->cobroke_commission_amount}}@endif">
                                    <input type="hidden"
                                           class="form-control input-solid"
                                           id="cobroke_id"
                                           name="cobroke_id"
                                           placeholder=""
                                           value="{{$property_cobrokes->id}}">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card mb-4" id="additional-info">
                <div class="card-body" >
                    <div class="row">
                        <div class="col-md-12">
                            <h5 class="mb-4">Additional info </h5>
                            <div class="form-row">
                                <div class="form-group col-md-12">
                                    <textarea class="form-control" rows="5" name="additional_info" id="additional_info" value="{{$property_data->additional_info}}">@if(old('additional_info') != ""){{ old('additional_info') }}@else{{$property_data->additional_info}}@endif</textarea>
                                </div>
                                <div class="form-group col-md-12">
                                    <label for="name">Slogan</label>
                                    <textarea class="form-control" rows="1" name="slogan" id="slogan" value="{{$property_data->slogan}}">@if(old('slogan') != ""){{ old('slogan') }}@else{{$property_data->slogan}}@endif</textarea>
                                </div>
                                <div class="form-group col-md-12">
                                    <label for="name">Keywords</label>
                                    <textarea class="form-control" rows="1" name="keywords" id="keywords" value="{{$property_data->keywords}}">@if(old('keywords') != ""){{ old('keywords') }}@else{{$property_data->keywords}}@endif</textarea>
                                </div>
                                <div class="form-group col-md-12">
                                    <label for="name">Video iframe</label>
                                    <input type="text" class="form-control" name="video_iframe" id="video_iframe" value="@if(old('video_iframe') != ""){{ old('video_iframe') }}@else{{$property_data->video_iframe}}@endif">

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4" id="prop_pictures">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <h5 class="mb-4">Property Pictures</h5>
                            <hr>
                            <ul id="sortable-pictures" class="itemColumns4 ui-sortable nav">
                                @if($images->image_order !='')
                                    @php $arr = json_decode($images->image_order);
//
                                    $filterArr = array_filter($arr , function($value) {return !empty(trim($value->image)); });
                                    usort($arr, function($a, $b) { //Sort the array using a user defined function
                                    return $a->order > $b->order ? 1 : -1; //Compare the scores
                                    });

                                    @endphp
                                    @if(count($filterArr) > 0)
                                @foreach($filterArr as $image)

                                <li class="ui-state-default nowrap" data-id="{{@$image->image}}" id="{{@$image->image}}">
                                    <input type="checkbox" name="visible_to_outputs[2132]" value="1" checked="" tabindex="206">
                                    <a href="javascript:;" data-id="{{$image->image}}" class="picture-delete">
                                        <i class="simple-icon-close"></i>
                                    </a>
                                    <a href="{{@$image->image}}" class="big-image-link img-link" target="_blank">
                                        <img src="{{@$image->image}}" class="bordered lazy-img" data-id="{{@$image->image}}" alt="" width="100" height="75" style="display: inline;">
                                    </a>
                                    <input type="hidden" name="existing_pictures[2132]" value="{{@$image->image}}" tabindex="207">
                                    <input type="hidden" name="existing_pictures_wo_watermark[2132]" value="Ram say Real estate" tabindex="208">

                                </li>

                                    @endforeach
                                @endif
                                @endif

                            </ul>
                            <hr class="my-5">
                            {{-- @if(count($arr) > 0) --}}
                            <div class="row">
                                <div id="msg" class="mb-3"></div>
                                <div class="col-md-12" >
                                <a href="javascript:void(0);" class="btn btn-outline-primary reorder" id="updateReorder">Reorder Images</a>
                                <div id="reorder-msg" class="alert alert-warning mt-3" style="display:none;">
                                    <i class="fa fa-3x fa-exclamation-triangle float-right"></i> 1. Drag photos to reorder.<br>2. Click 'Save Reordering' when finished.
                                </div>
                                </div>
                            </div>
                            {{-- @endif --}}
                            <div class="clearfix"></div>
                            <hr>
                            <div class="form-row mt-5" >
                                <div class="form-group col-md-8">
                                    <input type="file" name="images[]" multiple id="imageCropFileInput">
                                    <input type="hidden" name="images_old[]" multiple value="{{$images->image_order}}">
                                    <input type="hidden" id="profile_img_data" name="image_data_url">
                                    <input type="hidden" id="saveImage" name="saveImage" value="">

                                    <p style="color: red;margin-top:15px;">Image size should be less than 2MB</p>
                                </div>
                                <div class=" img-preview" data-toggle="modal" data-target="#imageCropModal"></div>

                                 <div class="form-group col-md-6 d-none">
                                   <button type="submit" class="btn btn-light btn-square " id="b2">Save Pictures</button>
                                </div>
                                <div class="form-group col-md-6" >

                              <p type="submit" id="openImageModal"  data-toggle="modal" class="btn btn-info btn-square float-left" data-target="#imageCropModal" style="display: none" >Show Cropped Images</p>

                                </div>

                            </div>
                                {{-- <div class="row">
<div class="col-md-3"></div>
                                <div id="cropper" class="col-md-9">
                                    <canvas id="cropperImg" width="0" height="0"></canvas>
                                </div>
                                <div class="col-md-3"></div>

                                  <button class="col-md-2 btn btn-danger cropImageBtn" id="cropImageBtn">Crop</button>
                                  <button class="col-md-2 btn btn-info" id="rotateLeft">
                                    <img src="icon.svg" alt="SVG Icon" width="100" height="100">
                                </button>
                                  <button class="col-md-2 btn btn-info" id="rotateRight">
                                    <i class="simple-icon-action-redo"></i>
                                </button>
                                </div> --}}
                        </div>
                    </div>
                </div>
            </div>
            <div class="card mb-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <h5 class="mb-4">Files</h5>
                            <hr>
                            <label style="cursor: pointer" id="add-file">+ Add File <i class="fas iconsminds-folder-add--" style="font-size: 15px;color:blue"></i></label>
                            <br>
                            <div class="form-row">
                                    <div class="form-group col-md-4" id="dropzone1">
                                        <input type="file" class="" name="property_file">
                                    </div>
                                    <div class="form-group col-md-2">
                                    </div>
                                        <table class="table table-borderless table-striped">
                                            <thead>
                                            <tr>
                                                <th></th>
                                                <th class="max-width-700"></th>
                                                <th class="min-width-150"></th>
                                                <th class="min-width-100"></th>
                                                <th class="min-width-80"></th>
                                                <th class="min-width-80"></th>
                                                <th class="text-center min-width-150"></th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @if(isset($property_files))
                                                @foreach($property_files as $files)
                                                <tr>
                                                    <td><label><i class="fas simple-icon-doc"></i>
                                                            <a href="{{$files->file_name}}" target="_blank">{{$files->file_name}}</a></label></td>
                                                    <td><label>{{$files->doc_name}}</label></td>
                                                    <td><label>{{$files->created_at}}</label></td>
                                                    <td> <a href="/properties/files/{{$files->id}}/delete" class="btn btn-icon" title="Delete User" data-method="DELETE" data-confirm-title="Please Confirm" data-confirm-text="You are about to delete a file. Are you sure?"  data-confirm-delete="Yes!"><i class="fas simple-icon-trash"></i></a></td>
                                                </tr>
                                                  @endforeach
                                                @endif

                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
            <div class="card mb-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <h5 class="mb-4"> Add a Map</h5>
                            <div class="form-row">
                                <input type="file" name="map" >
                                @if($property_data->map)
                                    <img src="{{$property_data->map}}" width="250">
                                    @endif
                                <input type="hidden" value="{{$property_data->map}}" name="mappath">
                            </div>
                        </div>
                    </div>
                 </div>
               </div>
             </div>
            </div>


    <div class="col-md-9 "> <button type="submit" class="btn btn-primary mt-5 " >
        {{ __( 'Save Property Data') }}
    </button></div>
    {!! Form::close() !!}
<br><br>
    {!! Form::open(['route' => 'properties.document.property-card', 'method' => 'GET','class'=>'property-form','enctype'=>'multipart/form-data','target'=>'_blank']) !!}
    <div class="row">
        <div class="form-group col-md-3">  &nbsp;
            <button type="submit" class="btn btn-default mb-1 btn-square  mg-bt-25" >Download Property Card
                <span class="glyph-icon simple-icon-folder-alt ml-2"></span>
            </button></div>
        <div class="form-group col-md-4">
            <input type="hidden" name="property_id" value="{{$property_data->id}}">
        </div>

    </div>
    {!! Form::close() !!}
    {!! Form::open(['route' => 'properties.document-generation', 'method' => 'GET','class'=>'property-form','enctype'=>'multipart/form-data','target'=>'_blank']) !!}
<div class="row">
    <div class="form-group col-md-3"></div>
    <div class="form-group col-md-4">
        <select  class="form-control" name="doc_type" id="doc_type" required>
            @if(isset($features_subgrp))
                @foreach($features_subgrp as $subgrp)
                    @if($subgrp->option_name=='Contract Documents' && $subgrp->type=='selectbox')
                        <option value="{{$subgrp->name}}">{{$subgrp->name}}</option>
                    @endif
                @endforeach
            @endif
        </select>
        <input type="hidden" name="property_id" value="{{$property_data->id}}">
    </div>
    <div class="form-group col-md-2">
        <select  class="form-control" name="letterhead" id="letterhead" required>
            @if(isset($features_subgrp))
                @foreach($features_subgrp as $subgrp)
                    @if($subgrp->option_name=='Letterheads' && $subgrp->type=='selectbox')
                        <option value="{{$subgrp->name}}">{{$subgrp->name}}</option>
                    @endif
                @endforeach
            @endif
        </select>
    </div>
    &nbsp;<button type="submit" class="btn btn-info mb-1 btn-square  mg-bt-25" >PDF
        <span class="glyph-icon simple-icon-folder-alt ml-2"></span>
    </button>
</div>
    {!! Form::close() !!}
    <div class="app-menu">
        <div class="p-4 h-100">
            <div class="scroll">
                <p class="text-muted text-small"></p>
                <ul class="list-unstyled mb-5">
                    <li class="">
                        <a href="#customer-details" class="listed-a">
                            <i class="simple-icon-check"></i>
                            Customer Data
                        </a>
                    </li>
                    <li>
                        <a href="#property-location-data" class="listed-a">
                            <i class="simple-icon-check"></i>
                            Property Data
                        </a>
                    </li>
                    <li>
                        <a href="#transaction-data" class="listed-a">
                            <i class="simple-icon-check"></i>
                            Transaction Data
                        </a>
                    </li>
                    <li>
                        <a href="#surroundings" class="listed-a">
                            <i class="simple-icon-check"></i>
                            Surroundings
                        </a>
                    </li>
                    <li>
                        <a href="#parking" class="listed-a">
                            <i class="simple-icon-check"></i>
                            Parking
                        </a>
                    </li>
                    <li>
                        <a href="#balconies" class="listed-a">
                            <i class="simple-icon-check"></i>
                            Balconies
                        </a>
                    </li>
                    <li>
                        <a href="#property-features" class="listed-a">
                            <i class="simple-icon-check"></i>
                            Property features
                        </a>
                    </li>
                    <li>
                        <a href="#cobroke-details" class="listed-a">
                            <i class="simple-icon-check"></i>
                            Cobroke Details
                        </a>
                    </li>
                    <li>
                        <a href="#additional-info" class="listed-a">
                            <i class="simple-icon-check"></i>
                            Additional info
                        </a>
                    </li>
                    <li>
                        <a href="#prop_pictures" class="listed-a">
                            <i class="simple-icon-check"></i>
                            Pictures
                        </a>
                    </li>
                    <li>

                </ul>

            </div>
        </div>
    </div>
    {{-- <div id="createContact" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true" style="display: none;"> --}}
        <div id="createContact" class="modal fade" role="dialog" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg" role="document">
            {!! Form::open([ 'method' => 'POST','class'=>'','enctype'=>'multipart/form-data','id' => 'contactForm']) !!}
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
                                        <input type="radio" id="customRadio1" name="type" class="custom-control-input" value="person">
                                        <label class="custom-control-label" for="customRadio1">Person</label>
                                    </div>
                                    <div class="custom-control custom-radio" style="display:inline-block;">
                                        <input type="radio" id="customRadio2" name="type" class="custom-control-input" value="company">
                                        <label class="custom-control-label" for="customRadio2">Company</label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label for="name">@lang('First Name')</label>
                                <input type="text"
                                       class="form-control input-solid"
                                       id="fname"
                                       name="fname"
                                       value="" required>
                            </div>
                            <div class="col-md-4">
                                <label for="name">@lang('Last Name')</label>
                                <input type="text"
                                       class="form-control input-solid"
                                       id="lname"
                                       name="lname"
                                       value="">
                            </div>
                            <div class="col-md-4">
                                <label for="name">@lang('Mobile')</label>
                                <input type="text"
                                       class="form-control input-solid"
                                       id="cmobile"
                                       name="cmobile"
                                       value="">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="name">@lang('Email')</label>
                                <input type="text"
                                       class="form-control input-solid"
                                       id="cemail"
                                       name="cemail"
                                       value="" >
                            </div>
                            <div class="col-md-4">
                                <label for="name">@lang('Skype')</label>
                                <input type="text"
                                       class="form-control input-solid"
                                       id="cskype"
                                       name="cskype"
                                       value="">
                            </div>
                            <div class="col-md-4">
                                <label for="name">@lang('Company')</label>
                                <input type="text"
                                       class="form-control input-solid"
                                       id="company"
                                       name="company"
                                       value="">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="name">@lang('Job title')</label>
                                <input type="text"
                                       class="form-control input-solid"
                                       id="job_title"
                                       name="job_title"
                                       value="">
                            </div>
                            <div class="col-md-4">
                                <label for="name">@lang('Category')</label>

                                <select class="form-control" name="category_id" id="category_id" >
                                    <option value="">Select</option>
                                    @if(isset($features_subgrp))
                                        @foreach($features_subgrp as $subgrp)
                                            @if($subgrp->option_name=='Contacts-Category' && $subgrp->type=='selectbox' && $subgrp->multiselect_integer==0)
                                                <option value="{{$subgrp->id}}">{{$subgrp->name}}</option>
                                            @endif
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="name">@lang('Reffered By')</label><br>
                                <select class="custom-select form-control contact-det" name="reffered_by" id="reffered_by" >
                                    <option value='0'> -- Select Contact --</option>
                                </select>
                                {{--<select class="form-control select2-single contact-det" id="reffered_by"  name="reffered_by" data-width="100%">--}}
                                    {{--<option value="" label="&nbsp;">-----------</option>--}}
                                    {{--@if(isset($contacts))--}}
                                        {{--@foreach($contacts as $contact)--}}
                                            {{--<option value="{{$contact->id}}" @if($property_data->crm_contact_id ==$contact->id) selected @endif>{{$contact->first_name}}</option>--}}
                                        {{--@endforeach--}}
                                    {{--@endif--}}
                                {{--</select>--}}
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="name">@lang('Description')</label>
                                <textarea
                                        class="form-control input-solid"
                                        id="desc"
                                        name="desc"
                                        value="" rows="4"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary mb-0">SAVE</button>
                </div>
                {!! Form::close() !!}
            </div>
        </div>
    </div>


  <!-- Modal -->

  <div class="modal fade" id="imageCropModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
      <div class="modal-content">
       <div class="modal-header" style="padding: 20px;">
          <h1 class="modal-title" id="exampleModalLabel">Crop & Upload Images</h1>
          {{-- <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button> --}}
        </div>
        <div class="modal-body">
            <div id="loadingPopup" class="hidden">
                <div class="loading-spinner">
                </div>
                {{-- <span style="color: white;
                font-size: 26px;
                margin-top: 20px;">Loading...</span> --}}
            </div>
            <div class="img-preview"></div>

            <div class="galleryImages" id="galleryImages"></div>
            <div id="cropper">
                <canvas id="cropperImg" width="1920" height="1080" style="width:100%;height:100%"></canvas>

              </div>


              </div>
        <div class="modal-footer" style="border-top: none;">


        <div class="btn-group">
            <button type="button" id="zoom-in" class="btn btn-primary" data-method="zoom" data-option="0.1" title="Zoom In" fdprocessedid="mzl38">
              <span class="docs-tooltip" data-toggle="tooltip" title="" data-original-title="Zoom In">
                <span class="fa fa-search-plus"></span>
              </span>
            </button>
            <button type="button" id="zoom-out" class="btn btn-primary" data-method="zoom" data-option="-0.1" title="Zoom Out" fdprocessedid="g4vex2o">
              <span class="docs-tooltip" data-toggle="tooltip" title="" data-original-title="Zoom Out">
                <span class="fa fa-search-minus"></span>
              </span>
            </button>
          </div>
          <div class="btn-group">
            <button type="button" id="rotateLeft" class="btn btn-primary" data-method="rotate" data-option="-45" title="Rotate Left" fdprocessedid="hs8jm">
              <span class="docs-tooltip" data-toggle="tooltip" title="" data-original-title="Rotate Left">
                <span class="fa fa-undo-alt"></span>
              </span>
            </button>
            <button type="button" id="rotateRight"  class="btn btn-primary" data-method="rotate" data-option="45" title="Rotate Right" fdprocessedid="iqaob">
              <span class="docs-tooltip" data-toggle="tooltip" title="" data-original-title="Rotate Right">
                <span class="fa fa-redo-alt"></span>
              </span>
            </button>
          </div>
          <div class="btn-group">
            {{-- <button type="button" class="btn btn-primary" data-method="crop" title="Crop" fdprocessedid="305vw">
              <span class="docs-tooltip" data-toggle="tooltip" title="" data-original-title="cropper.crop()">
                <span class="fa fa-check"></span>
              </span>
            </button> --}}
            <button type="button" id="cancelCropButton" class="btn btn-primary" data-method="clear" title="Clear" fdprocessedid="c940ee">
              <span class="docs-tooltip" data-toggle="tooltip" title="" data-original-title="Cancel Cropping">
                <span class="fa fa-times"></span>
              </span>
              <button type="button" id="dragCropButton" class="btn btn-primary" data-method="setDragMode" data-option="move" title="Move" fdprocessedid="e4t3gq">
                <span class="docs-tooltip" data-toggle="tooltip" title="" data-original-title="Drag Crop">
                  <span class="fa fa-arrows-alt"></span>
                </span>
              </button>
            </button>

              <button type="button" id="removeCropButton" class="btn btn-primary" data-method="disable" title="Disable" fdprocessedid="kgbi">
                <span class="docs-tooltip" data-toggle="tooltip" title="" data-original-title="Cropper Disable">
                  <span class="fa fa-lock"></span>
                </span>
              </button>
              <button type="button" id="enableCropButton" class="btn btn-primary" data-method="enable" title="Enable" fdprocessedid="6q6t2f">
                <span class="docs-tooltip" data-toggle="tooltip" title="" data-original-title="Cropper Enable">
                  <span class="fa fa-unlock"></span>
                </span>
              </button>
          </div><br>
          <div class="btn-group">

          <button type="button" id="cropImageBtn" class="btn btn-primary btn-square" data-method="setDragMode" data-option="crop" title="Crop" fdprocessedid="bgzkvo">
            <span class="docs-tooltip" data-toggle="tooltip" title="" data-original-title="crop Image">
              {{-- <span class="fa fa-crop-alt"></span> --}}
              <span class="fa fa-check"></span>

            </span>
            Crop
          </button>
          </div>


        </div>
        <div class="modal-footer">
            <p type="button" class="btn btn-primary btn-square" data-dismiss="modal" style="margin-bottom: 0px;">Close</p>
            <button type="submit" class="btn btn-primary btn-square" id="b1">Save Pictures</button>

        </div>
      </div>
    </div>
  </div>

@stop
@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/typeahead.js/0.11.1/typeahead.bundle.min.js"></script>

    <script type="text/javascript">

        // CSRF Token
        var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
        $(document).ready(function() {
            var gross = $("#land_size").val();
            var road = $("#road_reserve").val();
            var net="";
            if(gross.match(/^\d+(\.\d+)?$/)) {
                var net = gross;
                if(road!="" && (road.match(/^\d+$/) ))
                {
                    var net = gross - road;
                }
            }
            $("#land_area_net").val(net.toLocaleString());
           var country_value = $('#country_id :selected').text();
           //alert(country_value)
           if($.trim(country_value)=='Barbados')
           {
               $("#city_id").show();
           }
           else
           {
               $("#city_id").hide()
           }
           $(".client").select2({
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
            $("#contact_id").select2({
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
            $("#cobroke_contact_id").select2({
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
            // $("#reffered_by").select2({
                $('#createContact').on('shown.bs.modal', function () {

var dropdownParent = $(document.body);
  $('#reffered_by').select2({
         dropdownParent: dropdownParent,
                ajax: {
                // ajax: {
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
        });
            // });
        </script>
    <script>
        function clientDropdown(){
        $(".client").select2({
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
        }
        $('#sale_commission_percentage,#sale_price').on('change', function() {
            var sale_commission_percentage = $('#sale_commission_percentage').val().replace(/[^\d\.]/g,'');
            var sale_price                 = $('#sale_price').val().replace(/[^\d\.]/g,'');
            sale_commission                = (sale_price*sale_commission_percentage)/100;
            $('#sale_commission').val(sale_commission);

        });
        $('#price,#land_size').on('change', function() {
            var price                      = $('#price').val().replace(/[^0-9\.-]/g, '');
            var land_size                 = ($('#land_size').val().replace(/[^0-9\.-]/g, ''));
             if(price!='' && land_size!='')
             {
                 per_per_unit                = price/land_size;
                 $('#price_per_m').val(per_per_unit);
             }

        });
        $(document).on('ajaxStart', function (e) {
            $.blockUI({ message: '<p style="padding-top:15px;font-size:15px">Please wait <i class="fas iconsminds-arrow-around"></i></p>' });
        });
        $(document).on('ajaxComplete', function (e) {
            $.unblockUI();
        });
        $('#editor1').summernote({height: 250});
        $('#country_id').on('change', function() {
            var client_country_id                 = $('#country_id option:selected').html();
            // console.log(client_country_id)
            if($.trim(client_country_id)=='Barbados')
            {
                $("#city_id").show();
            }
            else
            {
                $("#city_id").hide();
            }

        });

        $(document).ready(function() {
            country_val = $("#country").val();
            // console.log(country_val)
            var cat_type = $('#category_type').val();
            if(cat_type==1)
            $("#propcategory_id > option[data-tag=2]").hide();
            else
            $("#propcategory_id > option[data-tag=1]").hide();
            $("#dropzone1").hide();
            $("#add-file").click(function(){
                $("#dropzone1").show();

            });
            $("#listview").click(function(){
                $("#nomap").show();
                $("#map").hide();

            });
            var property_id = $('#property_id').val();
            $('.reorder').on('click',function(){
                $("ul.nav").sortable({ tolerance: 'pointer' });
                $('.reorder').html('Save Reordering');
                $('.reorder').attr("id","updateReorder");
                $('#reorder-msg').slideDown('');
                $('.img-link').attr("href","javascript:;");
                $('.img-link').css("cursor","move");
                $("#updateReorder").click(function( e ){
                    if(!$("#updateReorder i").length){
                       // $(this).html('').prepend('<i class="fas iconsminds-arrow-around"></i>');
                        $("ul.nav").sortable('destroy');
                        $("#reorder-msg").html( "Reordering Photos - This could take a moment. Please don't navigate away from this page." ).removeClass('light_box').addClass('notice notice_error');

                        var h = [];
                        $("ul.nav li").each(function() {
                            console.log($(this).attr('id'))
                            h.push($(this).attr('id'));
                        });

                        $.ajax({
                            type: "GET",
                            url: "/properties/images/sort",
                            data: {ids: " " + h + "",property_id:property_id},
                            success: function(data){
                                if(data==1 || parseInt(data)==1){
                                    window.location.reload();
                                }
                            }
                        });
                        return false;
                    }
                    e.preventDefault();
                });
            });

            $(function() {
                $("#myDrop").sortable({
                    items: '.dz-preview',
                    cursor: 'move',
                    opacity: 0.5,
                    containment: '#myDrop',
                    distance: 20,
                    tolerance: 'pointer',
                });

                $("#myDrop").disableSelection();
            });

            //Dropzone script
            Dropzone.autoDiscover = false;

            var myDropzone = new Dropzone("div#myDrop",
                {
                    paramName: "files", // The name that will be used to transfer the file
                    addRemoveLinks: true,
                    uploadMultiple: true,
                    autoProcessQueue: false,
                    parallelUploads: 50,
                    maxFilesize: 5, // MB
                    acceptedFiles: ".png, .jpeg, .jpg, .gif",
                    url: "/properties/images/saveCropImages",
                    headers: {
                                   'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                               },
                });

            myDropzone.on("sending", function(file, xhr, formData) {
                var filenames = [];

                $('.dz-preview .dz-filename').each(function() {
                    filenames.push($(this).find('span').text());
                });

                formData.append('file', filenames);
                formData.append('property_id', property_id);
            });

            /* Add Files Script*/
            myDropzone.on("success", function(file, message){
                $("#msg").html(message);
                //setTimeout(function(){window.location.href="index.php"},200);
            });

            myDropzone.on("error", function (data) {
                $("#msg").html('<div class="alert alert-danger">There is some thing wrong, Please try again!</div>');
            });

            myDropzone.on("complete", function(file) {
                myDropzone.removeFile(file);
            });

            $("#add_file").on("click",function (){
                myDropzone.processQueue();
            });

            // $(".dropzone1").dropzone({
            //     url: "properties/images/store",
            //     init: function () {
            //         this.on("success", function (file, responseText) {
            //             console.log(responseText);
            //         });
            //         console.log(1)
            //     },
            //     thumbnailWidth: 160,
            //     previewTemplate: '<div class="dz-preview dz-file-preview mb-3"><div class="d-flex flex-row "><div class="p-0 w-30 position-relative"><div class="dz-error-mark"><span><i></i></span></div><div class="dz-success-mark"><span><i></i></span></div><div class="preview-container"><img data-dz-thumbnail class="img-thumbnail border-0" /><i class="simple-icon-doc preview-icon" ></i></div></div><div class="pl-3 pt-2 pr-2 pb-1 w-70 dz-details position-relative"><div><span data-dz-name></span></div><div class="text-primary text-extra-small" data-dz-size /><div class="dz-progress"><span class="dz-upload" data-dz-uploadprogress></span></div><div class="dz-error-message"><span data-dz-errormessage></span></div></div></div><a href="#/" class="remove" data-dz-remove><i class="glyph-icon simple-icon-trash"></i></a></div>'
            // });
            // var property_id = $('#property_id').val();
            //     $(".dropzone").dropzone({
            //         headers: {
            //             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            //         },
            //         url: "/properties/images/store",
            //         params: {
            //             'property_id' : property_id // Your property Id
            //         },
            //         init: function () {
            //             thisDropzone = this;
            //             $.get('/properties/images/get/'+property_id, function(data) {
            //                 $.each(data, function(key,value) {
            //                     var mockFile = { name: value, size: 12345 };
            //                     thisDropzone.options.addedfile.call(thisDropzone, mockFile);
            //                     thisDropzone.options.thumbnail.call(thisDropzone, mockFile, value);
            //                     //document.querySelector(".dz-progress").style.display = 'none';
            //                     thisDropzone.emit("complete", mockFile);
            //
            //                 });
            //             });
            //             this.on("success", function (file, responseText) {
            //                 $('.property-form').submit();
            //             });
            //
            //         },
            //
            //         //addRemoveLinks: true,
            //         dictRemoveFileConfirmation:"Do you really really really want to remove this image?",
            //         removedfile: function(file) {
            //             var name = file.name;
            //             $.blockUI({ message: '<p style="padding-top:15px;font-size:15px">Please wait <i class="fas iconsminds-arrow-around"></i></p>' });
            //             $.ajax({
            //                 type: 'POST',
            //                 url: '/properties/images/delete',
            //                 data: {img:name,id:property_id},
            //                 dataType: 'html'
            //             });
            //             $.unblockUI();
            //             var _ref;
            //             return (_ref = file.previewElement) != null ? _ref.parentNode.removeChild(file.previewElement) : void 0;
            //
            //         },
            //
            //         thumbnailWidth: 160,
            //         previewTemplate: '<div class="dz-preview dz-file-preview mb-3"><div class="d-flex flex-row "><div class="p-0 w-30 position-relative"><div class="dz-error-mark"><span><i></i></span></div><div class="dz-success-mark"><span><i></i></span></div><div class="preview-container"><img data-dz-thumbnail class="img-thumbnail border-0" /><i class="simple-icon-doc preview-icon" ></i></div></div><div class="pl-3 pt-2 pr-2 pb-1 w-70 dz-details position-relative"><div><span data-dz-name></span></div><div class="dz-progress" id="dz-progress"><span class="dz-upload" data-dz-uploadprogress></span></div><div class="dz-error-message"><span data-dz-errormessage></span></div></div></div><a href="#/" class="remove" data-dz-remove><i class="glyph-icon simple-icon-trash"></i></a></div>'
            //     });

        });

        $("#category_type").change(function(){
        var cat_type = $(this).val();
        $("#propcategory_id > option").not(':first').hide();
        $("#propcategory_id > option").filter(function(){return $(this).data('tag') == cat_type}).show();
        });


        $('#unit_of_measure').change(function(e){
          var building_unit = $(this).val();
          $("#building_unit").val(building_unit);
        });

        $('#contact_id').change(function(e){
            e.preventDefault();
            var contact_id = $(this).val();
            if(contact_id != '')
            {
                $.ajax({
                    url:"/properties/contact",
                    type:"POST",
                    dataType: 'json',
                    cache: false,
                    data:{contact_id:contact_id},
                    success:function(json)
                    {
                        if (json['success']) {
                            $('#customer_first_name').val(json['data'][0]['first_name']);

                            $('#customer_id').val(json['data'][0]['id']);
                            $('#customer_last_name').val(json['data'][0]['last_name']);
                            $('#customer_phone').val(json['data'][0]['phone']);
                            $('#customer_email').val(json['data'][0]['email']);
                        }

                    }
                });
            }

        });
        $('#cobroke_contact_id').change(function(e){
            e.preventDefault();
            var cobroke_contact_id = $(this).val();
            if(cobroke_contact_id != '')
            {
                $.ajax({
                    url:"/properties/contact",
                    type:"POST",
                    dataType: 'json',
                    cache: false,
                    data:{contact_id:cobroke_contact_id},
                    success:function(json)
                    {
                        if (json['success']) {
                            $('#cobroke_first_name').val(json['data'][0]['first_name']);
                            $('#cobroke_last_name').val(json['data'][0]['last_name']);
                            $('#cobroke_phone').val(json['data'][0]['phone']);
                            $('#cobroke_email').val(json['data'][0]['email']);
                            $('#cobroke_id').val(json['data'][0]['id']);
                        }

                    }
                });
            }

        });
        $("form#contactForm").submit(function(e)
        {
            e.preventDefault();
            var formData = new FormData($(this)[0]);
            $.blockUI({ message: '<p style="padding-top:15px;font-size:15px">Please wait <i class="fas iconsminds-arrow-around"></i></p>' });
            $.ajax({
                url: "/properties/save-contact",
                type: 'POST',
                dataType: 'json',
                data: formData,
                async: false,
                success: function(json) {
                    if (json['success']) {
                        console.log(json['id']);
                        console.log(json['name']);
                        $('#contact_id').append(new Option(json['name'],json['id']));
                        $('#reffered_by').append(new Option(json['name'],json['id']));
                        $('#cobroke_contact_id').append(new Option(json['name'],json['id']));
                        $('#createContact').modal('hide');
                        toastr.success('Success', 'You have successfully Created a Contact');

                        return true;
                    }else
                    {
                        //$('#createContact').modal('hide');
                        toastr.error('Error', json['error']);

                    }
                },
                cache: false,
                contentType: false,
                processData: false
            });
            $.unblockUI();
            //return false;
        });
        $(".picture-delete").click(function(e) {
          //  alert('hi');
            if(confirm("Are you sure you want to delete this Image?")){
                var property_id = $('#property_id').val();
                var name= $(this).attr("data-id")
                $.ajax({
                    type: 'POST',
                    url: '/properties/images/delete',
                    data: {img: name, id: property_id},
                    dataType: 'html',
                    success: function(data) {
                        toastr.success('Success', 'You have successfully Deleted this Image');
                        $('.ui-state-default').filter('[data-id="'+name+'"]').remove();

                    }
                });

            }
            else{
                return false;
            }

        });

        $("#land_size,#road_reserve").on('change',function(){
            var gross = $("#land_size").val();
            var road = $("#road_reserve").val();
            var net="";
            if(gross.match(/^\d+(\.\d+)?$/)) {
                var net = gross;
                if(road!="" && (road.match(/^\d+$/) ))
                {
                    var net = gross - road;
                }
            }
            $("#land_area_net").val(net.toLocaleString());
        });
        $("#addrow").on("click", function () {
                var newRow = $("<tr class='data-tr'>");
                var cols = "";
                cols += '<td><select class="form-control client" id="client_offer"  name="client_offer[]" data-width="100%"><option value="0">--Select Contact--</option></select></td>';
                cols += '<td><input class="form-control" type="date" data-date-format="yyyy-mm-dd" placeholder="Date" name="offer_date[]" id="offer_date" value=""></td>';
                cols += '<td><input type="text" class="form-control " name="offer_amount[]" id="offer_amount" placeholder=""  value=""></td>';
                cols += '<td><textarea type="text" class="form-control" name="offer_notes[]" id="offer_notes" placeholder="" ></textarea></td>';
                cols += '<td><input type="button" class="ibtnDel btn btn-md btn-danger "  value="Delete"><i class="fa fa-trash"></i></td>';
                newRow.append(cols);
                $("table.order-list").append(newRow);
                clientDropdown();
                counter++;
            });
        $(document).ready(function () {
            var counter = 2;

            $("table.order-list").on("click", ".ibtnDel", function (event) {
                $(this).closest("tr").remove();
                counter -= 1
            });
            @if(@$address->latitude!='' && @$address->longitude!='')
                @php
                $newlat = $address->latitude;
                $newlon = $address->longitude;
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
                //18,300
                zoom : 18,
                radius: 300,
                inputBinding: {
                    latitudeInput: $('#us2-lat'),
                    longitudeInput: $('#us2-lon'),
                    radiusInput: $('#us2-radius'),
                    locationNameInput: $('#us2-address')
                },
                enableAutocomplete: true
            });
        });
    </script>
{{--    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.4/jquery.min.js"></script>--}}

    <script>


        var c;
        var galleryImagesContainer = document.getElementById('galleryImages');
        var openImageModal = document.getElementById('openImageModal');
        var imageCropFileInput = document.getElementById('imageCropFileInput');
        var cropperImageInitCanvas = document.getElementById('cropperImg');
        var cropImageButton = document.getElementById('cropImageBtn');
        var rotateLeft = document.getElementById('rotateLeft');

        var rotateRight = document.getElementById('rotateRight');

        // Crop Function On change
          function imagesPreview(input) {
            var cropper;
            galleryImagesContainer.innerHTML = '';
            // galleryImagesContainer1.innerHTML = '';

            var img = [];
            if(cropperImageInitCanvas.cropper){
              cropperImageInitCanvas.cropper.destroy();
            //   cropImageButton.style.display = 'none';
                //    rotateLeft.style.display = 'none';
            //   rotateRight.style.display = 'none';

              cropperImageInitCanvas.width = 0;
              cropperImageInitCanvas.height = 0;
            }
            if (input.files.length) {
              var i = 0;
              var index = 0;
              for (let singleFile of input.files) {
                var reader = new FileReader();
                reader.onload = function(event) {
                  var blobUrl = event.target.result;
                  img.push(new Image());
                  img[i].onload = function(e) {
                    // Canvas Container
                    var singleCanvasImageContainer = document.createElement('div');
                    singleCanvasImageContainer.id = 'singleImageCanvasContainer'+index;
                    singleCanvasImageContainer.className = 'singleImageCanvasContainer';
                    // Canvas Close Btn
                    var singleCanvasImageCloseBtn = document.createElement('button');
                    var singleCanvasImageCloseBtnText = document.createTextNode('Close');
                    // var singleCanvasImageCloseBtnText = document.createElement('i');
                    // singleCanvasImageCloseBtnText.className = 'fa fa-times';
                    singleCanvasImageCloseBtn.id = 'singleImageCanvasCloseBtn'+index;
                    singleCanvasImageCloseBtn.className = 'singleImageCanvasCloseBtn';
                    singleCanvasImageCloseBtn.onclick = function() { removeSingleCanvas(this) };
                    singleCanvasImageCloseBtn.appendChild(singleCanvasImageCloseBtnText);
                    singleCanvasImageContainer.appendChild(singleCanvasImageCloseBtn);
                    // Image Canvas
                    var canvas = document.createElement('canvas');
                    canvas.id = 'imageCanvas'+index;
                    canvas.className = 'imageCanvas singleImageCanvas';
                    canvas.width = e.currentTarget.width;
                    canvas.height = e.currentTarget.height;
                    canvas.onclick = function() { cropInit(canvas.id); };
                    singleCanvasImageContainer.appendChild(canvas)

                    // Canvas Context
                    var ctx = canvas.getContext('2d');
                    ctx.drawImage(e.currentTarget,0,0);
                    // galleryImagesContainer.append(canvas);
                    // galleryImagesContainer1.appendChild(singleCanvasImageContainer);
                    galleryImagesContainer.appendChild(singleCanvasImageContainer);

                    var myModal = new bootstrap.Modal(document.getElementById('imageCropModal'), { backdrop: 'static',
    keyboard: false});
            myModal.show();
                    while (document.querySelectorAll('.singleImageCanvas').length == input.files.length) {
                      var allCanvasImages = document.querySelectorAll('.singleImageCanvas')[0].getAttribute('id');
                      cropInit(allCanvasImages);
                      break;
                    };
                    urlConversion();
                    index++;
                  };
                  img[i].src = blobUrl;
                  i++;
                }
                reader.readAsDataURL(singleFile);
              }
              // addCropButton();
              // cropImageButton.style.display = 'block';
            }
          }
          imageCropFileInput.addEventListener("change", function (event) {
    document.getElementById("loadingPopup").style.display = "flex"; // Display the loading popup

    var myModal = new bootstrap.Modal(document.getElementById('imageCropModal'), {
        backdrop: 'static',
        keyboard: false
    });

    // Show the modal
    myModal.show();

    // Use setTimeout to hide the loading popup after a short delay
    setTimeout(function () {
        document.getElementById("loadingPopup").style.display = "none"; // Hide the loading popup
    }, 500); // Adjust the delay as needed

    // Now, you can proceed with your image cropping or other operations
    imagesPreview(event.target);
});



          // Replace the existing cropInit function with this updated one
function cropInit(selector) {
    c = document.getElementById(selector);

    if (cropperImageInitCanvas.cropper) {
        cropperImageInitCanvas.cropper.destroy();
    }

    var allCloseButtons = document.querySelectorAll('.singleImageCanvasCloseBtn');
    for (let element of allCloseButtons) {
        element.style.display = 'block';
    }

    // Create a new image element and set its src to the original image URL
    var image = new Image();
    image.src = c.toDataURL('image/jpeg'); // Replace 'image/jpeg' with the appropriate image format

    // Wait for the image to load before creating the Cropper instance
    image.onload = function() {
        cropperImageInitCanvas.width = image.width;
        cropperImageInitCanvas.height = image.height;
        var ctx = cropperImageInitCanvas.getContext('2d');
        ctx.drawImage(image, 0, 0);

        cropper = new Cropper(cropperImageInitCanvas, {
            aspectRatio: 16/ 9, // Set your desired aspect ratio
            // autoCropArea: 1.0,
            zoomable: true, // Enables zooming
          scalable: false,
           viewMode: 1,
            preview: '.img-preview',
            viewport: { width: 1900, height: 1080 },
            boundary: { width: 300, height: 300 },
            crop: function(event) {
                cropImageButton.style.display = 'block';
            }
        });
    };
}

        // Initialize Cropper
    //       function cropInit(selector) {
    //         c = document.getElementById(selector);
    //         console.log(document.getElementById(selector));
    //         if(cropperImageInitCanvas.cropper){
    //             cropperImageInitCanvas.cropper.destroy();
    //         }
    //         var allCloseButtons = document.querySelectorAll('.singleImageCanvasCloseBtn');
    //         for (let element of allCloseButtons) {
    //           element.style.display = 'block';
    //         }
    //         c.previousSibling.style.display = 'none';
    //         // c.id = croppedImg;
    //         var ctx=c.getContext('2d');
    //         var imgData=ctx.getImageData(0, 0, c.width, c.height);
    //         var image = cropperImageInitCanvas;
    //         image.width = c.width;
    //         image.height = c.height;
    //         var ctx = image.getContext('2d');
    //         ctx.putImageData(imgData,0,0);
    //         cropper = new Cropper(image, {
    //         //   aspectRatio: 1,
    //         aspectRatio: 16 / 9,
    // autoCropArea: 3.0,
    // viewMode: 3,
    //           preview: '.img-preview',
    //           viewport: { width: 1900, height: 1080 },
    // boundary: { width: 300, height: 300 },
    //           crop: function(event) {

    //             cropImageButton.style.display = 'block';
    //           }
    //         });

    //       }

        // Crop Image
          function image_crop() {
            if(cropperImageInitCanvas.cropper){
              var cropcanvas = cropperImageInitCanvas.cropper.getCroppedCanvas({width: 1920, height: 1080});
              // document.getElementById('cropImages').appendChild(cropcanvas);
              var ctx=cropcanvas.getContext('2d');
                var imgData=ctx.getImageData(0, 0, cropcanvas.width, cropcanvas.height);
                // var image = document.getElementById(c);
                c.width = cropcanvas.width;
                c.height = cropcanvas.height;
                var ctx = c.getContext('2d');
                ctx.putImageData(imgData,0,0);
                cropperImageInitCanvas.cropper.destroy();
                cropperImageInitCanvas.width = 0;
                cropperImageInitCanvas.height = 0;
                // cropImageButton.style.display = 'none';
                var allCloseButtons = document.querySelectorAll('.singleImageCanvasCloseBtn');
                for (let element of allCloseButtons) {
                  element.style.display = 'block';
                }
                urlConversion();
                // cropperImageInitCanvas.style.display = 'none';
            } else {
              alert('Please select any Image you want to crop');
            }
          }
          cropImageButton.addEventListener("click", function(){
            image_crop();
          });
        // Image Close/Remove
          function removeSingleCanvas(selector) {
            selector.parentNode.remove();
            urlConversion();
          }
        // Get Converted Url
          function urlConversion() {
            var allImageCanvas = document.querySelectorAll('.singleImageCanvas');
            var convertedUrl = '';
            for (let element of allImageCanvas) {
              convertedUrl += element.toDataURL('image/jpeg');
              convertedUrl += 'img_url';
            }
            // alert(convertedUrl);

            document.getElementById('profile_img_data').value = convertedUrl;
            document.getElementById('saveImage').value = "saveImage";

            if(convertedUrl != ""){
                openImageModal.style.display = 'block';

            }
          }
        document.getElementById('rotateLeft').addEventListener('click', function() {
            if (cropper) {
                cropper.rotate(-90);  // Rotates the image 45 degrees to the left
            }
        });

        document.getElementById('rotateRight').addEventListener('click', function() {
            if (cropper) {
                cropper.rotate(90);  // Rotates the image 45 degrees to the right
            }
        });
        const removeCropButton = document.getElementById('removeCropButton');
        removeCropButton.addEventListener('click', () => {
    // Reset the cropping area to its original state
    // cropper.reset();
    cropper.clear();

  });
  const cancelCropButton = document.getElementById('cancelCropButton');
  cancelCropButton.addEventListener('click', () => {
    // Reset the cropping area to its original state
    cropper.reset();
    // cropper.clear();
    // cropper.zoom(0.1); // Increase zoom by 0.1


  });
  const enableCropButton = document.getElementById('enableCropButton');
  enableCropButton.addEventListener('click', () => {
    // Reset the cropping area to its original state
    cropper.enable();
    // cropper.clear();
    // cropper.zoom(0.1); // Increase zoom by 0.1


  });
  document.getElementById('dragCropButton').addEventListener('click', function() {
  cropper.setDragMode(); // Decrease zoom by 0.1
});
  // Zoom In
document.getElementById('zoom-in').addEventListener('click', function() {
  cropper.zoom(0.1); // Increase zoom by 0.1
});

// Zoom Out
document.getElementById('zoom-out').addEventListener('click', function() {
  cropper.zoom(-0.1); // Decrease zoom by 0.1
});

var button1 = document.getElementById('b1');
var button2 = document.getElementById('b2');

// Add a click event listener to button1
button1.addEventListener('click', function() {
  // Programmatically trigger a click event on button2
  button2.click();
  var loadingPopup = document.getElementById("loadingPopup");
    loadingPopup.style.display = "flex"; // Display the loading popup

    // Simulate a delay (e.g., an API request) for 5 seconds
    // setTimeout(function () {
    //     loadingPopup.style.display = "none"; // Hide the loading popup
    // }, 5000);
});

// Add a click event listener to button2
button2.addEventListener('click', function() {
  // Do something when button2 is clicked
  console.log('Button 2 was clicked.');
});
        </script>

<script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
{{--    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.6/umd/popper.min.js" integrity="sha384-wHAiFfRlMFy6i5SRaxvfOCifBUQy1xHdJ/yoi7FRNXMRBu5WHdZYu1hA6ZOblgut" crossorigin="anonymous"></script>--}}
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/js/bootstrap.min.js" integrity="sha384-B0UglyR+jN6CkvvICOB2joaf5I4l3gm9GU6Hc1og6Ls7i6U/mkkaduKaBhlAXv9k" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.blockUI/2.70/jquery.blockUI.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.0.2/js/toastr.min.js"></script>

    <script>
        $('a[href^="#"]').on('click', function(event) {
        var target = $(this.getAttribute('href'));
        if (target.length) {
            event.preventDefault();
            $('html, body').stop().animate({
                scrollTop: target.offset().top - 100 /* Height of your navbar or desired offset */
            }, 100);
        }
    });

    </script>

@stop

