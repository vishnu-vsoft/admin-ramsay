@extends('layouts.app')

@section('page-title', __('Valuations'))
@section('page-heading', __('Create New Valuation'))

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('roles.index') }}">  {{ __('Properties') }}</a>
    </li>
    <li class="breadcrumb-item active">
        {{ __('Create') }}
    </li>
@stop

<style>

    html {
        scroll-behavior: smooth;
    }
    #comparables th{
        font-size:13px;
        text-align: center;
    }
    .calculated-row{
        background:#17a2b8 !important;
        color:#fff !important;}
    .manualy-entere-row{
        background: orange!important;
        color: #fff!important;
    }
    .property-row{
        background: green!important;
        color: #fff!important;
    }
.hightlight-row{
   background: #f3e4e4!important
}

</style>
@section('content')

    <div class="row">
        <div class="col-md-6">
            <h1>Valuations</h1>
        </div>
        <div class="col-md-6">
            <a href="{{ route('valuations') }}" class="btn btn-primary btn-rounded float-right">
                <i class="fas simple-icon-arrow-left-circle mr-2"></i>
                @lang('Back')
            </a>
        </div>
        <div class="col-md-12 separator mb-5"></div>
    </div>

    @include('partials.messages')

    <div class="card mb-4" id="valuation-comparables-land">
        {!! Form::open([ 'route'=> 'save-valuations-comparables-landonly','method' => 'POST','class'=>'property-form','id'=>'form1','enctype'=>'multipart/form-data']) !!}
        <div class="card-body" id="customer-details">
            <div class="row">
                <div class="col-md-12">
                    <h5 class=""><b>Comparables - Land Only</b>
                        &nbsp
                    </h5>
                    <hr>
                    &nbsp;<a href="/valuations/multiple-comparables/{{$valuation->id}}/landonly" class="btn btn-info mb-1 btn-square  mg-bt-25" >Multiple Comparables
                        <span class="glyph-icon simple-icon-folder-alt ml-2"></span>
                    </a>
                    <br>
                </div>
                @if(session()->get( 'comparable' ) != NULL || $comparables!='')
                    @if(session()->get( 'comparable' ) != NULL)
                       @php unset($comparables);
                        @endphp @endif
                        <div class="col-md-12">
                        <table class="table table-bordered" id="comparables" style="border: 1px solid #d7d7d7 !important;">
                            <thead>
                            @php
                                $cols=Session::get('count');
                            @endphp
                            <tr>
                                <th></th>
                                <th>Subject Property</th>
                                <th>Comparable1</th>
                                <th>Comparable2</th>
                                <th>Comparable3</th>
                                <th>Comparable4</th>
                            </tr>
                            </thead>
                            <tbody>

                            <tr>
                                <td><b>Address</b></td>
                                @if(@$comparables[0]->property_address=='')
                                    <td><input type="text" name="property_address"  class="form-control property-row" value="{{@$property->property_city}}{{@$property->property_region}} "></td>
                                @else
                                    <td><input type="text" name="property_address"  class="form-control property-row" value="{{@$comparables[0]->property_address}}"></td>
                                @endif
                                <input type="hidden" name="valuation_id" value="{{$valuation->id}}">

                                <input type="hidden" name="comparable1_id" value="{{@Session::get('comparable')[0]->id}}">
                                <input type="hidden" name="comparable2_id" value="{{@Session::get('comparable')[1]->id}}">
                                <input type="hidden" name="comparable3_id" value="{{@Session::get('comparable')[2]->id}}">
                                <input type="hidden" name="comparable4_id" value="{{@Session::get('comparable')[3]->id}}">

                                @if(@$comparables[0]->comparable1_address=='')
                                    <td><input type="text" name="comparable1_address"  class="form-control" value="{{@Session::get('comparable')[0]->district}} {{@Session::get('comparable')[0]->parish}}"></td>
                                @else
                                    <td><input type="text" name="comparable1_address"  class="form-control" value="{{@$comparables[0]->comparable1_address}}"></td>
                                @endif

                                @if(@$comparables[0]->comparable2_address=='')
                                    <td><input type="text" name="comparable2_address"  class="form-control" value="{{@Session::get('comparable')[1]->district}} {{@Session::get('comparable')[1]->parish}}"></td>
                                @else

                                    <td><input type="text" name="comparable2_address"  class="form-control" value="{{@$comparables[0]->comparable2_address}}"></td>
                                @endif
                                @if(@$comparables[0]->comparable3_address=='')
                                    <td><input type="text" name="comparable3_address"  class="form-control" value="{{@Session::get('comparable')[2]->district}} {{@Session::get('comparable')[2]->parish}}"></td>
                                @else
                                    <td><input type="text" name="comparable3_address"  class="form-control" value="{{@$comparables[0]->comparable3_address}}"></td>
                                @endif
                                @if(@$comparables[0]->comparable4_address=='')
                                    <td><input type="text" name="comparable4_address"  class="form-control" value="{{@Session::get('comparable')[3]->district}} {{@Session::get('comparable')[3]->parish}}"></td>
                                @else
                                    <td><input type="text" name="comparable4_address"  class="form-control" value="{{@$comparables[0]->comparable4_address}}"></td>
                                @endif
                            </tr>
                            <tr>
                                <td><b>Assessed per sq. ft. value</b></td>
                                <td><input type="number" name="property_asessed_per_value" id="accessed_per_sq_val" class="form-control property-row" value="{{@$comparables[0]->property_asessed_per_value}}"></td>
                                <td><input type="text" class="form-control assessed-per-sqft" name="comparable1_asessed_per_value" id="assessed_per_sqft_comparable1" value="{{@$comparables[0]->comparable1_asessed_per_value}}"></td>
                                <td><input type="text" name="comparable2_asessed_per_value" id="assessed_per_sqft_comparable2" class="form-control assessed-per-sqft" value="{{@$comparables[0]->comparable2_asessed_per_value}}"></td>
                                <td><input type="text" name="comparable3_asessed_per_value" id="assessed_per_sqft_comparable3" class="form-control assessed-per-sqft" value="{{@$comparables[0]->comparable3_asessed_per_value}}"></td>
                                <td><input type="text" name="comparable4_asessed_per_value" id="assessed_per_sqft_comparable4" class="form-control assessed-per-sqft" value="{{@$comparables[0]->comparable4_asessed_per_value}}"></td>
                            </tr>
                            <tr>
                                <td><b>Building Cost</b></td>
                                {{--BUilding Cost = rate/sq.ft --}}
                                {{-- @if(@$land_area->land_site!='')
                                    @php $building_cost = 0;$total_land_area=0;@endphp
                                    @for($i=0;$i<count(@$land_area->land_site);$i++)
                                        @php
                                            @$total_land_area+= @$land_area->land_site[$i]->land_area;
                                        @endphp
                                    @endfor
                                    @for($i=0;$i<count(@$land_area->land_site);$i++)
                                        @php
                                            @$perc = (($land_area->land_site[$i]->land_area)/$total_land_area)*100;
                                            @$building_cost+= (($perc)*($land_area->land_site[$i]->rate_sqft_land_area_net))/100;
                                        @endphp
                                    @endfor
                                @endif --}}
                                @if(($land_area != '') && !(empty($valuation_cost->building)))
                                @php
                                $array= json_decode(json_encode($valuation_cost),true);
                                $total_area = $array['building'] + $array['garages'] + $array['basement_cost'] + $array['other_extra_1']+
                                          $array['other_extra_2']+$array['other_extra_3']+$array['other_extra_4'];
                                $sum1 = ($array['building']/$total_area) * $array['rate_sqft_building'];
                                $sum2 = ($array['garages']/$total_area) * $array['rate_sqft_garages'];
                                $sum3 = ($array['basement_cost']/$total_area) * $array['rate_sqft_basement'];
                                $sum4 = ($array['other_extra_1']/$total_area) * $array['rate_sqft_extra_1'];
                                $sum5 = ($array['other_extra_2']/$total_area) * $array['rate_sqft_extra_2'];
                                $sum6 = ($array['other_extra_3']/$total_area) * $array['rate_sqft_extra_3'];
                                $sum7 = ($array['other_extra_4']/$total_area) * $array['rate_sqft_extra_4'];
                                $building_cost = $sum1+$sum2+$sum3+$sum4+$sum5+$sum6+$sum7;@endphp
                                 @endif
                                <td><input type="number" name="property_building_cost"  id="building_cost" class="form-control property-row" value="{{ @$comparables[0]->property_building_cost }}"></td>
                                <td><input type="text" name="comparable1_building_cost" class="form-control"  value="{{@$comparables[0]->comparable1_building_cost}}"></td>
                                <td><input type="text" name="comparable2_building_cost"  class="form-control" value="{{@$comparables[0]->comparable2_building_cost}}"></td>
                                <td><input type="text" name="comparable3_building_cost"  class="form-control" value="{{@$comparables[0]->comparable3_building_cost}}"></td>
                                <td><input type="text" name="comparable4_building_cost"  class="form-control" value="{{@$comparables[0]->comparable4_building_cost}}"></td>
                            </tr>
                            <tr>
                                <td><b>GPS coordinates</b></td>
                                <td><input type="text" name="property_gps_coordinates"  class="form-control property-row" value="{{@$property->property_latitude}} {{@$property->property_longitude}}"></td>
                                <td><input type="text" name="comparable1_gps_coordinates" class="form-control" value="{{@Session::get(comparable)[0]->map_reference??@$comparables[0]->comparable1_gps_coordinates}}"></td>
                                <td><input type="text" name="comparable2_gps_coordinates"  class="form-control" value="{{@Session::get(comparable)[1]->map_reference??@$comparables[0]->comparable2_gps_coordinates}}"></td>
                                <td><input type="text" name="comparable3_gps_coordinates"  class="form-control" value="{{@Session::get(comparable)[2]->map_reference??@$comparables[0]->comparable3_gps_coordinates}}"></td>
                                <td><input type="text" name="comparable4_gps_coordinates"  class="form-control" value="{{@Session::get(comparable)[3]->map_reference??@$comparables[0]->comparable4_gps_coordinates}}"></td>
                            </tr>
                            <tr>
                                <td><b>Distance from Subject(km)</b></td>
                                <td><input type="text" name="property_distance_from_subject"  class="form-control property-row" value="{{@$comparables[0]->property_distance_from_subject}}"></td>
                                <td>
                                    <div class="row">
                                        <div class="col-md-6" >
                                            <input type="text" class="form-control" name="comparable1_distance" value="{{@$comparables[0]->comparable1_distance}}">
                                        </div>
                                        <div class="col-md-6" >
                                            <input type="text" class="form-control manualy-entere-row" name="comparable1_distance_from_subject" id="distance_from_subject_comparable1" value="{{@$comparables[0]->comparable1_distance_from_subject}}">
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="row">
                                        <div class="col-md-6" >
                                            <input type="text" class="form-control" name="comparable2_distance" value="{{@$comparables[0]->comparable2_distance}}">
                                        </div>
                                        <div class="col-md-6" >
                                            <input type="text" class="form-control manualy-entere-row" name="comparable2_distance_from_subject" id="distance_from_subject_comparable2" value="{{@$comparables[0]->comparable2_distance_from_subject}}">
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="row">
                                        <div class="col-md-6" >
                                            <input type="text" class="form-control" name="comparable3_distance" value="{{@$comparables[0]->comparable3_distance}}">
                                        </div>
                                        <div class="col-md-6" >
                                            <input type="text" class="form-control manualy-entere-row" name="comparable3_distance_from_subject" id="distance_from_subject_comparable3" value="{{@$comparables[0]->comparable3_distance_from_subject}}">
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="row">
                                        <div class="col-md-6" >
                                            <input type="text" class="form-control" name="comparable4_distance" value="{{@$comparables[0]->comparable4_distance}}">
                                        </div>
                                        <div class="col-md-6" >
                                            <input type="text" class="form-control manualy-entere-row" name="comparable4_distance_from_subject" id="distance_from_subject_comparable4" value=" {{@$comparables[0]->comparable4_distance_from_subject}}">
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td><b>Date of Agreement</b></td>
                                <td><input type="text" name="property_date_of_agreement"  data-date-format='yyyy-mm-dd' class="form-control datepicker property-row" value="{{@$comparables[0]->property_date_of_agreement}}"></td>
                                <td>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input type="text" class="form-control datepicker" data-date-format='yyyy-mm-dd' name="comparable1_dateagreement"  value="{{@Session::get(comparable)[0]->comparable1_dateagreement??@$comparables[0]->comparable1_dateagreement}}">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="number" class="form-control manualy-entere-row" name="comparable1_date_of_agreement" id="date_of_agreement_comparable1" value="{{@$comparables[0]->comparable1_date_of_agreement }}">
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input type="text" class="form-control datepicker" data-date-format='yyyy-mm-dd' name="comparable2_dateagreement" value="{{@Session::get(comparable)[1]->comparable2_dateagreement??@$comparables[0]->comparable2_dateagreement}}">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="number" class="form-control manualy-entere-row" name="comparable2_date_of_agreement" id="date_of_agreement_comparable2" value="{{@$comparables[0]->comparable2_date_of_agreement}}">
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="row">
                                        <div class="col-md-6" >
                                            <input type="text" class="form-control datepicker" data-date-format='yyyy-mm-dd' name="comparable3_dateagreement" value="{{@Session::get(comparable)[2]->comparable3_dateagreement??@$comparables[0]->comparable3_dateagreement}}">
                                        </div>
                                        <div class="col-md-6" >
                                            <input type="number" class="form-control manualy-entere-row" name="comparable3_date_of_agreement" id="date_of_agreement_comparable3" value="{{@$comparables[0]->comparable3_date_of_agreement}}">
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input type="text" class="form-control datepicker" data-date-format='yyyy-mm-dd' name="comparable4_dateagreement" value="{{@Session::get(comparable)[3]->comparable4_dateagreement??@$comparables[0]->comparable4_dateagreement}}">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="number" class="form-control manualy-entere-row" name="comparable4_date_of_agreement" id="date_of_agreement_comparable4" value="{{@$comparables[0]->comparable4_date_of_agreement}}">
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td><b>Date of Sale</b></td>
                                <td><input type="text" name="property_date_of_sale" data-date-format='yyyy-mm-dd' class="form-control property-row datepicker" value="{{@$comparables[0]->property_date_of_sale}}"></td>
                                <td>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input type="text" class="form-control datepicker" data-date-format='yyyy-mm-dd' name="comparable1_datesale" value="{{@Session::get(comparable)[0]->comparable1_datesale??@$comparables[0]->comparable1_datesale}}">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="number" class="form-control manualy-entere-row" name="comparable1_date_of_sale" id="date_of_sale_comparable1" value="{{@$comparables[0]->comparable1_date_of_sale}}">
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input type="text" class="form-control datepicker" data-date-format='yyyy-mm-dd' name="comparable2_datesale" value="{{@Session::get(comparable)[1]->comparable2_datesale??@$comparables[0]->comparable2_datesale}}">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="number" class="form-control manualy-entere-row" name="comparable2_date_of_sale" id="date_of_sale_comparable2" value="{{@$comparables[0]->comparable2_date_of_sale}}">
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input type="text" class="form-control datepicker" data-date-format='yyyy-mm-dd' name="comparable3_datesale" value="{{@Session::get(comparable)[2]->comparable3_datesale??@$comparables[0]->comparable3_datesale}}">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="number" class="form-control manualy-entere-row"  name="comparable3_date_of_sale" id="date_of_sale_comparable3" value="{{@$comparables[0]->comparable3_date_of_sale}}">
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input type="text" class="form-control datepicker" data-date-format='yyyy-mm-dd' name="comparable4_datesale" value="{{@Session::get(comparable)[3]->comparable3_datesale??@$comparables[0]->comparable4_datesale}}">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" class="form-control manualy-entere-row datepicker" name="comparable4_date_of_sale" id="date_of_sale_comparable4" value="{{@$comparables[0]->comparable4_date_of_sale}}">
                                        </div>
                                    </div>
                                </td>
                            </tr>

                            <tr>
                                <td><b>Sale Price (BDS)</b></td>
                                <td><input type="text" name="property_sale_price"  class="form-control property-row" value="{{@$comparables[0]->property_sale_price}}"></td>
                                <td>
                                    <div class="row">
                                        <div class="col-md-6">
                                            @if(@$comparables[0]->comparable1_sale_price=='')
                                            <input type="text" class="form-control" name="comparable1_sale_price" id="sale_price_comparable1" placeholder="" value="{{@number_format(Session::get('comparable')[0]->property_sale_price)}}">
                                                @else
                                                <input type="text" class="form-control" name="comparable1_sale_price" id="sale_price_comparable1" placeholder="" value="{{@$comparables[0]->comparable1_sale_price}}">
                                                @endif
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" class="form-control manualy-entere-row" name="comparable1_second_sale_price" id="sale_price_second_comparable1" value="{{@$comparables[0]->comparable1_second_sale_price}}">
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="row">
                                        <div class="col-md-6">
                                            @if(@$comparables[0]->comparable2_sale_price=='')
                                            <input type="text" class="form-control"  name="comparable2_sale_price" id="sale_price_comparable2" placeholder=""
                                                   value="{{@number_format(Session::get('comparable')[1]->sale_price)}}">
                                                @else
                                                <input type="text" class="form-control"  name="comparable2_sale_price" id="sale_price_comparable2" placeholder=""
                                                       value="{{@$comparables[0]->comparable2_sale_price}}">
                                                @endif
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" class="form-control manualy-entere-row"  name="comparable2_second_sale_price" id="sale_price_second_comparable2" value="{{@$comparables[0]->comparable2_second_sale_price}}">
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="row">
                                        <div class="col-md-6">
                                            @if(@$comparables[0]->comparable3_sale_price=='')

                                            <input type="text" class="form-control"  name="comparable3_sale_price" id="sale_price_comparable3" placeholder=""
                                                   value="{{@number_format(Session::get('comparable')[2]->sale_price)}}">
                                                @else
                                                <input type="text" class="form-control"  name="comparable3_sale_price" id="sale_price_comparable3" placeholder=""
                                                       value="{{@$comparables[0]->comparable3_sale_price}}">
                                                @endif
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" class="form-control manualy-entere-row" name="comparable3_second_sale_price" id="sale_price_second_comparable3" value="{{@$comparables[0]->comparable3_second_sale_price}}">
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="row">
                                        <div class="col-md-6">
                                            @if(@$comparables[0]->comparable4_sale_price=='')
                                            <input type="text" class="form-control"  name="comparable4_sale_price" id="sale_price_comparable4" placeholder=""
                                                   value="{{@number_format(Session::get('comparable')[3]->sale_price)}}">
                                                @else
                                                <input type="text" class="form-control"  name="comparable4_sale_price" id="sale_price_comparable4" placeholder=""
                                                       value="{{@$comparables[0]->comparable4_sale_price}}">
                                                @endif
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" class="form-control manualy-entere-row"  name="comparable4_second_sale_price" id="sale_price_second_comparable4" value="{{@$comparables[0]->comparable4_second_sale_price}}">
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td><b>Source</b></td>
                                <td><input type="text" name="property_source"  class="form-control property-row" value="{{@$valuation_cost->source}}"></td>
                                <td>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input type="text" class="form-control" name="comparable1_source" value="{{@$comparables[0]->comparable1_source}}">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" class="form-control manualy-entere-row" name="comparable1_source2" id="source_comparable1" value="{{@$comparables[0]->comparable1_source2}}">
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input type="text" class="form-control"  name="comparable2_source" value="{{@$comparables[0]->comparable2_source}}">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" class="form-control manualy-entere-row"  name="comparable2_source2" id="source_comparable2" value="{{@$comparables[0]->comparable2_source2}}">
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input type="text" class="form-control"  name="comparable3_source" value="{{@$comparables[0]->comparable3_source}}">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" class="form-control manualy-entere-row" name="comparable3_source2" id="source_comparable3" value="{{@$comparables[0]->comparable3_source2}}">
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input type="text" class="form-control"  name="comparable4_source" value="{{@$comparables[0]->comparable4_source}}">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" class="form-control manualy-entere-row" name="comparable4_source2" id="source_comparable4" value="{{@$comparables[0]->comparable4_source2}}">
                                        </div>
                                    </div>
                                </td>
                            </tr>

                            <tr>
                                <td><b>Comparable Type</b></td>
                                <td><input type="text" name="property_comparable_type"  class="form-control property-row" value="{{@$comparables[0]->property_comparable_type}}"></td>
                                <td>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input type="text" class="form-control"  name="comparable1_type" value="{{@Session::get('comparable')[0]->comparable_type??@$comparables[0]->comparable1_type}}">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" class="form-control manualy-entere-row"  name="comparable1_type2" id="type_comparable1" value="{{@$comparables[0]->comparable1_type2}}">
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input type="text" class="form-control" name="comparable2_type" value="{{@Session::get('comparable')[1]->comparable_type??@$comparables[0]->comparable2_type}}">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" class="form-control manualy-entere-row" name="comparable2_type2" id="type_comparable2" value="{{@$comparables[0]->comparable2_type2}}">
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input type="text" class="form-control" name="comparable3_type" value="{{@Session::get('comparable')[2]->comparable_type??@$comparables[0]->comparable3_type}}">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" class="form-control manualy-entere-row" name="comparable3_type2" id="type_comparable3" value="{{@$comparables[0]->comparable3_type2}}">
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input type="text" class="form-control"  name="comparable4_type" value="{{@Session::get('comparable')[3]->comparable_type??@$comparables[0]->comparable4_type}}">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" class="form-control manualy-entere-row"  name="comparable4_type2" id="type_comparable4" value="{{@$comparables[0]->comparable4_type2}}">
                                        </div>
                                    </div>
                                </td>

                            </tr>

                            <tr>
                                <td><b>Location</b></td>
                                <td><select class="form-control" name="property_location" >
                                        <option value="">-------------</option>
                                        <option value="Similar" @if (@$comparables[0]->property_location=='Similar') selected @endif>Similar</option>
                                        <option value="Superior" @if (@$comparables[0]->property_location=='Superior') selected @endif>Superior</option>
                                        <option value="Inferior" @if (@$comparables[0]->property_location=='Inferior') selected @endif>Inferior</option>

                                    </select>
                                {{--<input type="text" name="property_location"  class="form-control property-row" value="{{@$property->property_county}}">--}}</td>
                                <td>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <select class="form-control" name="comparable1_location" >
                                                <option value="">-------------</option>
                                                <option value="Similar" @if (@$comparables[0]->comparable1_location=='Similar') selected @endif>Similar</option>
                                                <option value="Superior" @if (@$comparables[0]->comparable1_location=='Superior') selected @endif>Superior</option>
                                                <option value="Inferior" @if (@$comparables[0]->comparable1_location=='Inferior') selected @endif>Inferior</option>

                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="numeric" class="form-control manualy-entere-row" name="comparable1_location2" id="location_comparable1" value="{{@$comparables[0]->comparable1_location2}}">

                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <select class="form-control" name="comparable2_location" >
                                                <option value="">-------------</option>
                                                <option value="Similar" @if (@$comparables[0]->comparable2_location=='Similar') selected @endif>Similar</option>
                                                <option value="Superior" @if (@$comparables[0]->comparable2_location=='Superior') selected @endif>Superior</option>
                                                <option value="Inferior" @if (@$comparables[0]->comparable2_location=='Inferior') selected @endif>Inferior</option>

                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="numeric" class="form-control manualy-entere-row" name="comparable2_location2" id="location_comparable2" value="{{@$comparables[0]->comparable2_location2}}">
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <select class="form-control" name="comparable3_location" >
                                                <option value="">-------------</option>
                                                <option value="Similar" @if (@$comparables[0]->comparable3_location=='Similar') selected @endif>Similar</option>
                                                <option value="Superior" @if (@$comparables[0]->comparable3_location=='Superior') selected @endif>Superior</option>
                                                <option value="Inferior" @if (@$comparables[0]->comparable3_location=='Inferior') selected @endif>Inferior</option>

                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="numeric" class="form-control manualy-entere-row" name="comparable3_location2" id="location_comparable3" value="{{@$comparables[0]->comparable3_location2}}">
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <select class="form-control" name="comparable4_location" >
                                                <option value="">-------------</option>
                                                <option value="Similar" @if (@$comparables[0]->comparable4_location=='Similar') selected @endif>Similar</option>
                                                <option value="Superior" @if (@$comparables[0]->comparable4_location=='Superior') selected @endif>Superior</option>
                                                <option value="Inferior" @if (@$comparables[0]->comparable4_location=='Inferior') selected @endif>Inferior</option>

                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="numeric" class="form-control manualy-entere-row" name="comparable4_location2" id="location_comparable4" value="{{@$comparables[0]->comparable4_location2}}">
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td><b>Site Area (sq. ft)</b></td>
                                @php
                                    $site_area ='';
                                @endphp
                                @if(@$land_area->land_site!='')
                                    @for(@$i=0;@$i<count(@$land_area->land_site);@$i++)

                                        <input type="hidden" class="form-control land_net_area" name="net_land_area[]" id="net_land_area"  value="{{@$land_area->land_site[$i]->land_area}}" readonly>
                                        <input type="hidden" class="form-control rqsft" name="net_land_area[]" id="net_land_area"  value="{{@$land_area->land_site[$i]->rate_sqft_land_area_net}}" readonly>
                                    @endfor
                                @endif

                                <td><input type="text" name="property_site_area" class="form-control property-row sitearea" id="site_area" value="{{@$comparables[0]->property_site_area }}"></td>
                                <td>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input type="text" class="form-control" name="comparable1_site_area" id="site_area_comparable1" value="{{@Session::get('comparable')[0]->area_ft2??@$comparables[0]->comparable1_site_area}}">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" class="form-control site_area_val calculated-row" name="comparable1_site_area2" id="site_area_cal_val_comparable1" value="{{@$comparables[0]->comparable1_site_area2}}" readonly>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input type="text" class="form-control" name="comparable2_site_area" id="site_area_comparable2" value="{{@Session::get('comparable')[1]->area_ft2??@$comparables[0]->comparable2_site_area}}">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" class="form-control site_area_val calculated-row" name="comparable2_site_area2" id="site_area_cal_val_comparable2" value="{{@$comparables[0]->comparable2_site_area2}}" readonly>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="row">
                                        <div class="col-md-6">
                                            {{--<input type="text" class="form-control"  value="{{Session::get('comparable.')->land_net_area_sq_ft}}">--}}
                                            <input type="text" class="form-control" name="comparable3_site_area" id="site_area_comparable3" value="{{@Session::get('comparable')[2]->area_ft2??@$comparables[0]->comparable3_site_area}}">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" class="form-control site_area_val calculated-row" name="comparable3_site_area2" id="site_area_cal_val_comparable3" value="{{@$comparables[0]->comparable3_site_area2}}" readonly>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="row">
                                        <div class="col-md-6">
                                            {{--<input type="text" class="form-control"  value="{{Session::get('comparable.')->land_net_area_sq_ft}}">--}}
                                            <input type="text" class="form-control" name="comparable4_site_area" id="site_area_comparable4" value="{{@Session::get('comparable')[3]->area_ft2??@$comparables[0]->comparable4_site_area}}">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" class="form-control site_area_val calculated-row" name="comparable4_site_area2" id="site_area_cal_val_comparable4" value="{{@$comparables[0]->comparable4_site_area2}}" readonly>
                                        </div>
                                    </div>
                                </td>

                            </tr>

                            <tr>
                                <td><b>Improvements</b></td>
                                <td><input type="text" name="property_improvements"  class="form-control property-row" value="{{@$comparables[0]->property_improvements}}"></td>
                                <td>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input type="text" class="form-control" name="comparable1_improvements" value="{{@$comparables[0]->comparable1_improvements}}">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" class="form-control manualy-entere-row" value="{{@$comparables[0]->comparable1_improvements2}}" name="comparable1_improvements2" id="improvement_comparable1">
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input type="text" class="form-control" name="comparable2_improvements" value="{{@$comparables[0]->comparable2_improvements}}">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" class="form-control manualy-entere-row" value="{{@$comparables[0]->comparable2_improvements2}}" name="comparable2_improvements2" id="improvement_comparable2">
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input type="text" class="form-control" name="comparable3_improvements" value="{{@$comparables[0]->comparable3_improvements}}">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" class="form-control manualy-entere-row" value="{{@$comparables[0]->comparable3_improvements2}}" name="comparable3_improvements2" id="improvement_comparable3">
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input type="text" class="form-control"  name="comparable4_improvements" value="{{@$comparables[0]->comparable4_improvements}}">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" class="form-control manualy-entere-row" value="{{@$comparables[0]->comparable4_improvements2}}" name="comparable4_improvements2" id="improvement_comparable4">
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="hightlight-row"><b>Adjustments (Gross/Net)</b></td>
                                <td><input type="text" name="property_adjustments"  class="form-control property-row" value="{{@$comparables[0]->property_adjustments}}"></td>
                                <td class="">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input type="text" name="comparable1_adjustments"  id="adjustment_gross_net_first_comparable1" class="form-control calculated-row" value="{{@$comparables[0]->comparable1_adjustments}}" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" name="comparable1_adjustments2"  class="form-control calculated-row" id="adjustment_gross_net_comparable1" value="{{@$comparables[0]->comparable1_adjustments2}}" readonly>
                                        </div>
                                    </div>
                                </td>

                                <td class="">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input type="text" name="comparable2_adjustments" id="adjustment_gross_net_first_comparable2" class="form-control calculated-row" value="{{@$comparables[0]->comparable2_adjustments}}" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" name="comparable2_adjustments2"  class="form-control calculated-row" id="adjustment_gross_net_comparable2" value="{{@$comparables[0]->comparable2_adjustments2}}" readonly>
                                        </div>
                                    </div>
                                </td>
                                <td class="">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input type="text" name="comparable3_adjustments" id="adjustment_gross_net_first_comparable3" class="form-control calculated-row" value="{{@$comparables[0]->comparable3_adjustments}}" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" name="comparable3_adjustments2"  class="form-control calculated-row" id="adjustment_gross_net_comparable3" value="{{@$comparables[0]->comparable3_adjustments2}}" readonly>
                                        </div>
                                    </div>
                                </td>
                                <td class="">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input type="text" name="comparable4_adjustments" id="adjustment_gross_net_first_comparable4" class="form-control calculated-row" value="{{@$comparables[0]->comparable4_adjustments}}" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" name="comparable4_adjustments2"  class="form-control calculated-row" id="adjustment_gross_net_comparable4" value="{{@$comparables[0]->comparable4_adjustments}}" readonly>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="hightlight-row"><b>Adjusted Values</b></td>
                                <td><input type="text" name="property_adjusted_values"  class="form-control property-row" value="{{@$comparables[0]->property_adjusted_values}}"></td>
                                <td><input type="text" name="comparable1_adjusted_values"  class="form-control calculated-row adjusted-values-field" id="adjusted_values_comparable1" value="{{@$comparables[0]->comparable1_adjusted_values}}"></td>
                                <td><input type="text" name="comparable2_adjusted_values"  class="form-control calculated-row adjusted-values-field" value="{{@$comparables[0]->comparable2_adjusted_values}}" id="adjusted_values_comparable2"></td>
                                <td><input type="text" name="comparable3_adjusted_values"  class="form-control calculated-row adjusted-values-field" value="{{@$comparables[0]->comparable3_adjusted_values}}" id="adjusted_values_comparable3"></td>
                                <td><input type="text" name="comparable4_adjusted_values"  class="form-control calculated-row adjusted-values-field" value="{{@$comparables[0]->comparable4_adjusted_values}}" id="adjusted_values_comparable4"></td>
                            </tr>
                            
                            <tr>
                                <td class="hightlight-row"><b>Market Adjustment</b></td>
                                <td><input type="text" name="property_market_adjusted"  class="form-control property-row" id="market_adjustment_comparable1" value="{{@$comparables[0]->property_market_adjusted}}"></td>
                                <td><input type="text" name="comparable1_market_adjusted"  class="form-control" id="market_adjustment_comparable2" value="{{@$comparables[0]->comparable1_market_adjusted}}"></td>
                                <td><input type="text" name="comparable2_market_adjusted"  class="form-control" id="market_adjustment_comparable3" value="{{@$comparables[0]->comparable2_market_adjusted}}"></td>
                                <td><input type="text" name="comparable3_market_adjusted"  class="form-control" id="market_adjustment_comparable4" value="{{@$comparables[0]->comparable3_market_adjusted}}"></td>
                                <td><input type="text" name="comparable4_market_adjusted"  class="form-control" value="{{@$comparables[0]->comparable4_market_adjusted}}"></td>
                            </tr>
                            <tr>
                                <td class="hightlight-row"><b>Adjust Price </b></td>
                                <td><input type="text" name="property_adjust_price"  class="form-control property-row" value="{{@$comparables[0]->property_adjust_price}}"></td>
                                <td><input type="text" name="comparable1_adjust_price"  class="form-control calculated-row adjust-price-field" id="adjust_price_comparable1" value="{{@$comparables[0]->comparable1_adjust_price}}"></td>
                                <td><input type="text" name="comparable2_adjust_price"  class="form-control calculated-row adjust-price-field" id="adjust_price_comparable2" value="{{@$comparables[0]->comparable2_adjust_price}}"></td>
                                <td><input type="text" name="comparable3_adjust_price"  class="form-control calculated-row adjust-price-field" id="adjust_price_comparable3" value="{{@$comparables[0]->comparable3_adjust_price}}"></td>
                                <td><input type="text" name="comparable4_adjust_price"  class="form-control calculated-row adjust-price-field" id="adjust_price_comparable4" value="{{@$comparables[0]->comparable4_adjust_price}}"></td>
                            </tr>
                            <tr>
                                <td class="hightlight-row"><b>Comments</b></td>
                                <td><input type="text" name="property_comments" class="form-control" value="{{@$comparables[0]->property_comments}}"></td>
                                <td><input type="text" name="comparable1_comments" class="form-control" value="{{@$comparables[0]->comparable1_comments}}"></td>
                                <td><input type="text" name="comparable2_comments" class="form-control" value="{{@$comparables[0]->comparable2_comments}}"></td>
                                <td><input type="text" name="comparable3_comments" class="form-control" value="{{@$comparables[0]->comparable3_comments}}"></td>
                                <td><input type="text" name="comparable4_comments" class="form-control" value="{{@$comparables[0]->comparable4_comments}}"></td>
                            </tr>
                            <tr>
                                <td class="hightlight-row"><b>Average per sq ft of comparables</b></td>
                                <td><input type="text" name="property_avg_per_sqft" class="form-control" id="avg_per_sqft_comparables" value="{{@$comparables[0]->property_avg_per_sqft}}" readonly></td>
                                <td colspan="4"></td>
                            </tr>
                            
                            <tr>
                                <td class="hightlight-row"><b>Average value</b></td>
                                <td><input type="text" name="property_avg_value" class="form-control" id="avg_value_comparables" value="{{@$comparables[0]->property_avg_value}}" readonly></td>
                                <td colspan="4"></td>
                            </tr>
                            <tr>
                                <td class="hightlight-row"><b>Average per sq ft based on subject</b></td>
                                <td><input type="text" name="property_avg_per_sqft_comparables" class="form-control" id="avg_per_sqft_value_comparables" value="{{@$comparables[0]->property_avg_per_sqft_comparables}}" readonly></td>
                                <td colspan="4"></td>
                            </tr>
                            <tr>
                                <td class="hightlight-row"><b>Average adjusted value</b></td>
                                <td><input type="text" name="property_avg_adjusted_value" class="form-control" id="avg_adjusted_value_comparables" value="{{@$comparables[0]->property_avg_adjusted_value}}" readonly></td>
                                <td colspan="4"></td>
                            </tr>
                            <tr>
                                <td class="hightlight-row"><b>Average Assessed</b></td>
                                <td><input type="text" name="property_avg_assessed" class="form-control" id="avg_assessed_comparables" value="{{@$comparables[0]->property_avg_assessed}}" readonly></td>
                                <td colspan="4"></td>
                            </tr>
                            <tr>
                                <td class="hightlight-row"><b>Average Assesed</b></td>
                                <td colspan="5">
                                    <div class="row" style="margin: 0;">
                                        <!-- Header Row -->
                                        <div class="col-md-12" style="padding: 0; margin-bottom: 5px;">
                                            <div class="row" style="margin: 0;">
                                                <div class="col-md-2" style="padding: 0 5px;">
                                                    <div style="font-weight: bold; text-align: center; height: 20px;">Unit price from subject</div>
                                                </div>
                                                <div class="col-md-1" style="padding: 0 5px;">
                                                    <div style="height: 20px;"></div>
                                                </div>
                                                <div class="col-md-2" style="padding: 0 5px;">
                                                    <div style="font-weight: bold; text-align: center; height: 20px;">Site Area of Subject</div>
                                                </div>
                                                <div class="col-md-1" style="padding: 0 5px;">
                                                    <div style="height: 20px;"></div>
                                                </div>
                                                <div class="col-md-2" style="padding: 0 5px;">
                                                    <div style="height: 20px;"></div>
                                                </div>
                                                <div class="col-md-2" style="padding: 0 5px;">
                                                    <div style="font-weight: bold; text-align: center; height: 20px;">Rounded</div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Input Row -->
                                        <div class="col-md-12" style="padding: 0;">
                                            <div class="row" style="margin: 0; align-items: center;">
                                                <div class="col-md-2" style="padding: 0 5px;">
                                                    <div style="background-color: #d0e7ff; padding: 8px; text-align: center; border: 1px solid #ccc;">
                                                        <span style="font-weight: bold;">$</span>
                                                        <input type="text" id="unit_price_from_subject" class="form-control" style="display: inline-block; width: 80px; text-align: center; border: none; background: transparent; padding: 0;" value="{{@$comparables[0]->property_asessed_per_value}}" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-md-1" style="padding: 0 5px; text-align: center; font-size: 18px; font-weight: bold;">
                                                    x
                                                </div>
                                                <div class="col-md-2" style="padding: 0 5px;">
                                                    <div style="background-color: #d0e7ff; padding: 8px; text-align: center; border: 1px solid #ccc;">
                                                        <input type="text" id="site_area_of_subject" class="form-control" style="display: inline-block; width: 100px; text-align: center; border: none; background: transparent; padding: 0;" value="{{@$comparables[0]->property_site_area}}" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-md-1" style="padding: 0 5px; text-align: center; font-size: 18px; font-weight: bold;">
                                                    =
                                                </div>
                                                <div class="col-md-2" style="padding: 0 5px;">
                                                    <div style="background-color: #d0e7ff; padding: 8px; text-align: center; border: 1px solid #ccc;">
                                                        <span style="font-weight: bold;">$</span>
                                                        <input type="text" id="calculated_average_assessed" class="form-control" style="display: inline-block; width: 120px; text-align: center; border: none; background: transparent; padding: 0;" value="{{@$comparables[0]->property_avg_assessed}}" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-md-2" style="padding: 0 5px;">
                                                    <div style="background-color: #d0e7ff; padding: 8px; text-align: center; border: 1px solid #ccc;">
                                                        <span style="font-weight: bold;">$</span>
                                                        <input type="text" id="rounded_average_assessed" class="form-control" style="display: inline-block; width: 120px; text-align: center; border: none; background: transparent; padding: 0;" value="{{@$comparables[0]->property_avg_assessed_rounded}}" readonly>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            

                            </tbody>
                            <tr>
                                <th colspan="2"><b>Value by Comparison</b></th>
                                <td colspan="2"><input type="text" class="form-control manualy-entere-row number" name="value_by_comparison" value="{{@$comparables[0]->value_by_comparison}}"></td>
                            </tr>
                        </table>

                    </div>
                @endif

            </div>
            <input type="checkbox" value="1" name="show_in_pdf" @if(@$valuation->show_in_pdf==1) checked @endif> <b>SHOW IN VALUATION PDF </b>
            <button type="submit" class="btn btn-primary mb-0 float-right" >SAVE</button>
        </div>
        {!! Form::close() !!}
    </div>

    <a href="/valuations/{{$valuation->id}}/modify/size" type="submit" class="btn btn-primary mt-5">
        {{ __( 'Previous') }}
    </a>
    <a href="/valuations/{{$valuation->id}}/modify/comparable" type="submit" class="btn btn-success mt-5">
        {{ __( 'Save & Next') }}
    </a>

    {!! Form::close() !!}



@stop

@section('scripts')
    <script>
        $( document ).ready(function() {
            $('body').addClass('sub-hidden');
            // $("#gross").val(localStorage.getItem("building_cost"));

            var land_value_totsl=0;
            $(".land_net_area").each(function(){
                if(($(this).val()))
                {

                    land_value_totsl+=parseFloat($(this).val().replace(/[^0-9\.-]/g, ''));

                }
            });
            $(".sitearea").val(land_value_totsl);
            calculateComparables();
            // Calculate averages after all initial data is loaded
            setTimeout(function() {
                calculateAveragePerSqft();
                calculateAverageAdjustedValues();
                calculateAverageAdjustedValue();
                calculateAveragePerSqftValue();
                calculateAverageAssessed();
                calculateAverageAssessedRounded();
                syncAverageAssessedBreakdown();
            }, 100);
        });
        $(".number").on("focusout", function(){

         $(this).val($(this).val().replace(/(\d)(?=(\d\d\d)+(?!\d))/g, "$1,"));
        });

        $('#accessed_per_sq_val,#building_cost,td').on('change', function(){
            calculateComparables();
        });

        // Calculate average when assessed per sq ft values change (from DB or manual entry)
        // Multiple events ensure it works for both manual entry and programmatic changes
        $('.assessed-per-sqft').on('change blur input keyup paste', function(){
            calculateAveragePerSqft();
        });
        
        // Also trigger on focusout to catch any missed changes
        $('.assessed-per-sqft').on('focusout', function(){
            setTimeout(function() {
                calculateAveragePerSqft();
            }, 50);
        });

        // Calculate average adjusted values when adjusted values fields change
        $('.adjusted-values-field').on('change blur input keyup paste focusout', function(){
            calculateAverageAdjustedValues();
        });

        // Calculate average adjusted value when adjust price fields change
        $('.adjust-price-field').on('change blur input keyup paste focusout', function(){
            calculateAverageAdjustedValue();
        });

function calculateComparables() {
    var site_area                 = $('#site_area').val().replace(/[^0-9\.-]/g, '');
    var accessed_per_sq_val       = $('#accessed_per_sq_val').val().replace(/[^0-9\.-]/g, '');
    var building_cost             = $('#building_cost').val().replace(/[^0-9\.-]/g, '');


    var i;
    for (i = 1; i < 5; i++) {
        if($('#site_area_comparable'+i).val()!='')
        {
            var val1 = $('#site_area_comparable'+i).val().replace(/[^0-9\.-]/g, '');
            // alert(site_area);
            $('#site_area_cal_val_comparable'+i).val(((site_area - val1)*accessed_per_sq_val).toLocaleString());
        }
    }



    var k;
    for (k = 1; k < 5; k++) {


        site_area_cal_val_comparable          =  $('#site_area_cal_val_comparable'+k).val() ? $('#site_area_cal_val_comparable'+k).val().replace(/[^0-9\.-]/g, '')  : 0;
        comparable_sale_price                 =  $('#sale_price_comparable'+k).val().replace(/[^0-9\.-]/g, '');
        gross_net                             = site_area_cal_val_comparable;
        val                                  = (Math.ceil(((gross_net/parseInt(comparable_sale_price))*100).toFixed(2)));

        if(isNaN(val) || val < 0 || val > 100)
        {
            val =0
        }
       // alert(val);
       $('#adjustment_gross_net_comparable' + k).val(val+'%');
        adjustment_gross_net_comparable       =  $('#adjustment_gross_net_comparable' + k).val().replace(/[^0-9\.-]/g, '');
        percentage_val = (Math.ceil((100-adjustment_gross_net_comparable).toFixed(2)));
        if(percentage_val <= 100 && val > 0){
            $('#adjustment_gross_net_first_comparable' + k).val(percentage_val+'%');

        }
        else
        {
            $('#adjustment_gross_net_first_comparable' + k).val('');
            $('#adjustment_gross_net_comparable' + k).val('');
        }

    }

    var m;
    for (m = 1; m < 5; m++) {
        distance_from_subject_comparable        =  $('#distance_from_subject_comparable'+m).val() ? $('#distance_from_subject_comparable'+m).val().replace(/[^0-9\.-]/g, '') : 0;
        date_of_sale_comparable                 =  $('#date_of_sale_comparable'+m).val() ? $('#date_of_sale_comparable'+m).val().replace(/[^0-9\.-]/g, ''):0 ;
        sale_price_second_comparable            =  $('#sale_price_second_comparable'+m).val().replace(/[^0-9\.]/g, '') ? $('#sale_price_second_comparable'+m).val().replace(/[^0-9\.-]/g, '') : 0;
        source_comparable                       =  $('#source_comparable'+m).val() ? $('#source_comparable'+m).val().replace(/[^0-9\.-]/g, '') : 0;
        type_comparable                         =  $('#type_comparable'+m).val() ? $('#type_comparable'+m).val().replace(/[^0-9\.-]/g, '') : 0;
        location_comparable                     =  $('#location_comparable'+m).val().replace(/[^0-9\.-]/g, '') ? $('#location_comparable'+m).val().replace(/[^0-9\.-]/g, '') : 0;
        site_area_cal_val_comparable            =  $('#site_area_cal_val_comparable'+m).val().replace(/[^0-9\.-]/g, '') ? $('#site_area_cal_val_comparable'+m).val().replace(/[^0-9\.-]/g, '') : 0;
        date_of_agreement_comparable            =  $('#date_of_agreement_comparable'+m).val()?$('#date_of_agreement_comparable'+m).val().replace(/[^0-9\.-]/g, '') : 0;

        improvement_comparable                  =  $('#improvement_comparable'+m).val().replace(/[^0-9\.]/g, '') ? $('#improvement_comparable'+m).val().replace(/[^0-9\.-]/g, '') : 0;
        sale_price_comparable                   =  $('#sale_price_comparable'+m).val().replace(/[^0-9\.]/g, '') ? $('#sale_price_comparable'+m).val().replace(/[^0-9\.-]/g, '') :0;

        adjusted_values_comparable              =  parseFloat(distance_from_subject_comparable)+parseFloat(date_of_sale_comparable)+parseFloat(date_of_agreement_comparable)+parseFloat(sale_price_second_comparable)+parseFloat(source_comparable)+parseFloat(type_comparable)+parseFloat(location_comparable)+parseFloat(site_area_cal_val_comparable)+parseFloat(improvement_comparable)+parseFloat(sale_price_comparable)

        $('#adjusted_values_comparable' + m).val(adjusted_values_comparable.toLocaleString());
    }

    // Calculate average of adjusted values after they are calculated
    calculateAverageAdjustedValues();

    var n;
    for (n = 1; n < 5; n++) {

        market_adjustment_comparable =  $('#market_adjustment_comparable' + n).val() ? $('#market_adjustment_comparable' + n).val().replace(/[^0-9\.-]/g, '') : 0;
        adjusted_values_comparable   =  $('#adjusted_values_comparable' + n).val() ? $('#adjusted_values_comparable' + n).val().replace(/[^0-9\.-]/g, '') : 0;
        adjust_price_comparable      =  adjusted_values_comparable*(1+parseFloat(market_adjustment_comparable));
        // console.log(1+parseFloat(market_adjustment_comparable))
        $('#adjust_price_comparable' + n).val(adjust_price_comparable.toLocaleString());

    }

    // Calculate average of adjust prices after they are calculated
    calculateAverageAdjustedValue();

    // Recalculate average per sq ft after all comparables calculations
    calculateAveragePerSqft();

    }

    function calculateAveragePerSqft() {
        var total = 0;
        var count = 0;
        var average = 0;

        // Calculate average of comparables 1, 2, 3, and 4 only (excludes Subject Property)
        for (var i = 1; i <= 4; i++) {
            var value = $('#assessed_per_sqft_comparable' + i).val();
            if (value && value !== '') {
                var numValue = parseFloat(value.replace(/[^0-9\.-]/g, ''));
                if (!isNaN(numValue) && numValue > 0) {
                    total += numValue;
                    count++;
                }
            }
        }

        // Calculate average
        if (count > 0) {
            average = total / count;
            $('#avg_per_sqft_comparables').val(average.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}));
        } else {
            $('#avg_per_sqft_comparables').val('');
        }
    }

    function calculateAverageAdjustedValues() {
        var total = 0;
        var count = 0;
        var average = 0;

        // Calculate average of adjusted values for comparables 1, 2, 3, and 4 only (excludes Subject Property)
        for (var i = 1; i <= 4; i++) {
            var value = $('#adjusted_values_comparable' + i).val();
            if (value && value !== '') {
                var numValue = parseFloat(value.replace(/[^0-9\.-]/g, ''));
                if (!isNaN(numValue) && numValue > 0) {
                    total += numValue;
                    count++;
                }
            }
        }

        // Calculate average
        if (count > 0) {
            average = total / count;
            $('#avg_value_comparables').val(average.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}));
        } else {
            $('#avg_value_comparables').val('');
        }
        
        // Recalculate average per sq ft when average value changes
        calculateAveragePerSqftValue();
    }

    function calculateAverageAdjustedValue() {
        var total = 0;
        var count = 0;
        var average = 0;

        // Calculate average of adjust prices for comparables 1, 2, 3, and 4 only (excludes Subject Property)
        for (var i = 1; i <= 4; i++) {
            var value = $('#adjust_price_comparable' + i).val();
            if (value && value !== '') {
                var numValue = parseFloat(value.replace(/[^0-9\.-]/g, ''));
                if (!isNaN(numValue) && numValue > 0) {
                    total += numValue;
                    count++;
                }
            }
        }

        // Calculate average
        if (count > 0) {
            average = total / count;
            $('#avg_adjusted_value_comparables').val(average.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}));
        } else {
            $('#avg_adjusted_value_comparables').val('');
        }
    }

    function calculateAveragePerSqftValue() {
        var averageValue = $('#avg_value_comparables').val();
        var siteArea = $('#site_area').val();
        var result = 0;

        // Calculate: Average Value / Site Area (Site Area from Subject Property only)
        if (averageValue && averageValue !== '' && siteArea && siteArea !== '') {
            var avgValueNum = parseFloat(averageValue.replace(/[^0-9\.-]/g, ''));
            var siteAreaNum = parseFloat(siteArea.replace(/[^0-9\.-]/g, ''));
            
            if (!isNaN(avgValueNum) && !isNaN(siteAreaNum) && siteAreaNum > 0) {
                result = avgValueNum / siteAreaNum;
                $('#avg_per_sqft_value_comparables').val(result.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}));
            } else {
                $('#avg_per_sqft_value_comparables').val('');
            }
        } else {
            $('#avg_per_sqft_value_comparables').val('');
        }
    }

    // Calculate average per sq ft when site area changes
    $('#site_area').on('change blur input keyup paste focusout', function(){
        calculateAveragePerSqftValue();
        calculateAverageAssessed();
    });

    // Calculate average assessed when assessed per sq ft value or site area changes
    $('#accessed_per_sq_val').on('change blur input keyup paste focusout', function(){
        calculateAverageAssessed();
    });

    function calculateAverageAssessed() {
        var assessedPerSqft = $('#accessed_per_sq_val').val();
        var siteArea = $('#site_area').val();
        var result = 0;

        // Calculate: Assessed per sq. ft. value × Site Area (both from Subject Property)
        if (assessedPerSqft && assessedPerSqft !== '' && siteArea && siteArea !== '') {
            var assessedNum = parseFloat(assessedPerSqft.replace(/[^0-9\.-]/g, ''));
            var siteAreaNum = parseFloat(siteArea.replace(/[^0-9\.-]/g, ''));
            
            if (!isNaN(assessedNum) && !isNaN(siteAreaNum)) {
                result = assessedNum * siteAreaNum;
                var resultFormatted = result.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
                $('#avg_assessed_comparables').val(resultFormatted);
                $('#calculated_average_assessed').val(resultFormatted);
                
                // Calculate rounded value (CEILING to nearest 5000)
                calculateAverageAssessedRounded();
            } else {
                $('#avg_assessed_comparables').val('');
                $('#calculated_average_assessed').val('');
                $('#avg_assessed_rounded_comparables').val('');
                $('#rounded_average_assessed').val('');
            }
        } else {
            $('#avg_assessed_comparables').val('');
            $('#calculated_average_assessed').val('');
            $('#avg_assessed_rounded_comparables').val('');
            $('#rounded_average_assessed').val('');
        }
        
        // Sync breakdown row
        syncAverageAssessedBreakdown();
    }

    function calculateAverageAssessedRounded() {
        // Get the product directly from unit price and site area
        var unitPrice = $('#accessed_per_sq_val').val();
        var siteArea = $('#site_area').val();
        var roundedValue = 0;
        var roundedFormatted = '';

        // Calculate: CEILING(Unit price from subject × Site Area of Subject, 5000)
        if (unitPrice && unitPrice !== '' && siteArea && siteArea !== '') {
            var unitPriceNum = parseFloat(unitPrice.replace(/[^0-9\.-]/g, ''));
            var siteAreaNum = parseFloat(siteArea.replace(/[^0-9\.-]/g, ''));
            
            if (!isNaN(unitPriceNum) && !isNaN(siteAreaNum) && unitPriceNum > 0 && siteAreaNum > 0) {
                // Calculate product: Unit price × Site Area
                var product = unitPriceNum * siteAreaNum;
                
                // Check if product is already a multiple of 5000 (with tolerance for floating point errors)
                // If yes, show the product itself (no rounding needed)
                // If no, round up using CEILING to nearest multiple of 5000
                var remainder = Math.abs(product % 5000);
                // Use a small tolerance (0.01) to handle floating point precision issues
                // Check if remainder is close to 0 (meaning it's a multiple of 5000)
                if (remainder < 0.01) {
                    // Product is already a multiple of 5000, show it as is
                    roundedValue = product;
                    // Format with 2 decimals when showing product itself
                    roundedFormatted = roundedValue.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
                } else {
                    // Product is not a multiple of 5000, round up using CEILING
                    // CEILING formula: Math.ceil(product / 5000) * 5000
                    roundedValue = Math.ceil(product / 5000) * 5000;
                    // Format as whole number when rounded
                    roundedFormatted = roundedValue.toLocaleString(undefined, {minimumFractionDigits: 0, maximumFractionDigits: 0});
                }
                
                // Set the values
                $('#avg_assessed_rounded_comparables').val(roundedFormatted);
                $('#rounded_average_assessed').val(roundedFormatted);
            } else {
                // Clear values if inputs are invalid
                $('#avg_assessed_rounded_comparables').val('');
                $('#rounded_average_assessed').val('');
            }
        } else {
            // Clear values if inputs are empty
            $('#avg_assessed_rounded_comparables').val('');
            $('#rounded_average_assessed').val('');
        }
    }

    // Sync the breakdown row fields with calculated values
    function syncAverageAssessedBreakdown() {
        // Sync unit price from subject
        var unitPrice = $('#accessed_per_sq_val').val();
        if (unitPrice && unitPrice !== '') {
            var unitPriceNum = parseFloat(unitPrice.replace(/[^0-9\.-]/g, ''));
            if (!isNaN(unitPriceNum)) {
                $('#unit_price_from_subject').val(unitPriceNum.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}));
            }
        } else {
            $('#unit_price_from_subject').val('');
        }

        // Sync site area of subject
        var siteArea = $('#site_area').val();
        if (siteArea && siteArea !== '') {
            var siteAreaNum = parseFloat(siteArea.replace(/[^0-9\.-]/g, ''));
            if (!isNaN(siteAreaNum)) {
                $('#site_area_of_subject').val(siteAreaNum.toLocaleString(undefined, {minimumFractionDigits: 0, maximumFractionDigits: 0}));
            }
        } else {
            $('#site_area_of_subject').val('');
        }

        // Sync calculated average assessed (product of unit price × site area)
        var unitPrice = $('#accessed_per_sq_val').val();
        var siteArea = $('#site_area').val();
        if (unitPrice && unitPrice !== '' && siteArea && siteArea !== '') {
            var unitPriceNum = parseFloat(unitPrice.replace(/[^0-9\.-]/g, ''));
            var siteAreaNum = parseFloat(siteArea.replace(/[^0-9\.-]/g, ''));
            if (!isNaN(unitPriceNum) && !isNaN(siteAreaNum)) {
                var product = unitPriceNum * siteAreaNum;
                $('#calculated_average_assessed').val(product.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}));
            }
        } else {
            $('#calculated_average_assessed').val('');
        }

        // Sync rounded value (CEILING(product, 5000))
        // Recalculate rounded value to ensure it's always up to date
        calculateAverageAssessedRounded();
    }

    // Calculate average on page load (handles both DB prefilled data and manual entry)
    // This is already called in the main document.ready, but keeping as backup
    $(window).on('load', function() {
        setTimeout(function() {
            calculateAveragePerSqft();
            calculateAverageAdjustedValues();
            calculateAverageAdjustedValue();
            calculateAveragePerSqftValue();
            calculateAverageAssessed();
            calculateAverageAssessedRounded();
            syncAverageAssessedBreakdown();
        }, 200);
    });

    </script>


@stop