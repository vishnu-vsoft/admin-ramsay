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

    <div class="card mb-4" id="valuation-comparables-building">
        {!! Form::open([ 'route'=> 'save-valuations-comparables','method' => 'POST','class'=>'property-form','id'=>'form1','enctype'=>'multipart/form-data']) !!}
        <div class="card-body" id="customer-details">
            <div class="row">
                <div class="col-md-12">
                    <h5 class=""><b>Comparables - Building and Land</b>
                        &nbsp
                    </h5>
                    <hr>
                    &nbsp;<a href="/valuations/multiple-comparables/{{$valuation->id}}" class="btn btn-info mb-1 btn-square  mg-bt-25" >Multiple Comparables
                        <span class="glyph-icon simple-icon-folder-alt ml-2"></span>
                    </a>
                    <br>
                </div>
                @if(session()->get('comparable') != NULL || $comparables!='')
                    @if(session()->get('comparable') != NULL)
                        @php unset($comparables);
                        @endphp
                    @endif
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
                           @if(@$comparables[0]=='')
                                <td><input type="text" name="property_address"  class="form-control property-row" value="{{@$property->property_city}}{{@$property->property_parish}}{{@$property->property_country}}"></td>
                               @else
                            <td><input type="text" name="property_address"  class="form-control property-row" value="{{@$comparables[0]->property_address}}"></td>
                            @endif
                            <input type="hidden" name="valuation_id" value="{{$valuation->id}}">

                            <input type="hidden" name="comparable1_id" value="{{@Session::get('comparable')[0]->id}}">
                            <input type="hidden" name="comparable2_id" value="{{@Session::get('comparable')[1]->id}}">
                            <input type="hidden" name="comparable3_id" value="{{@Session::get('comparable')[2]->id}}">
                            <input type="hidden" name="comparable4_id" value="{{@Session::get('comparable')[3]->id}}">

                            @if(@$comparables[0]->comparable1_address=='')
                            <td><input type="text" name="comparable1_address"  class="form-control" value="{{@Session::get('comparable')[0]->district}}{{@Session::get('comparable')[0]->parish}}{{@Session::get('comparable')[0]->place}} "></td>
                            @else
                             <td><input type="text" name="comparable1_address"  class="form-control" value="{{@$comparables[0]->comparable1_address}}"></td>
                                @endif

                            @if(@$comparables[0]->comparable2_address=='')
                            <td><input type="text" name="comparable2_address"  class="form-control" value="{{@Session::get('comparable')[1]->district}} {{@Session::get('comparable')[1]->parish}}"></td>
                            @else

                            <td><input type="text" name="comparable2_address"  class="form-control" value="{{@$comparables[0]->comparable2_address}}"></td>
                            @endif
                            @if(@$comparables[0]->comparable3_address=='')
                            <td><input type="text" name="comparable3_address"  class="form-control" value="{{@Session::get('comparable')[2]->parish}} {{@Session::get('comparable')[2]->district}}"></td>
                                @else
                                <td><input type="text" name="comparable3_address"  class="form-control" value="{{@$comparables[0]->comparable3_address}}"></td>
                                @endif
                            @if(@$comparables[0]->comparable4_address=='')
                                <td><input type="text" name="comparable4_address"  class="form-control" value="{{@Session::get('comparable')[3]->parish}} {{@Session::get('comparable')[3]->district}}"></td>
                            @else
                                <td><input type="text" name="comparable4_address"  class="form-control" value="{{@$comparables[0]->comparable4_address}}"></td>@endif
                        </tr>
                        <tr>
                            <td><b>Assessed per sq. ft. value</b></td>
                            <td><input type="number" name="property_asessed_per_value" id="accessed_per_sq_val" class="form-control property-row" value="{{@$comparables[0]->property_asessed_per_value}}"></td>
                            <td><input type="text" class="form-control" name="comparable1_asessed_per_value" value="{{@$comparables[0]->comparable1_asessed_per_value}}"></td>
                            <td><input type="text" name="comparable2_asessed_per_value"  class="form-control" value="{{@$comparables[0]->comparable2_asessed_per_value}}"></td>
                            <td><input type="text" name="comparable3_asessed_per_value"  class="form-control" value="{{@$comparables[0]->comparable3_asessed_per_value}}"></td>
                            <td><input type="text" name="comparable4_asessed_per_value"  class="form-control" value="{{@$comparables[0]->comparable4_asessed_per_value}}"></td>
                        </tr>
                        <tr>
                            <td><b>Building Cost</b></td>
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
                            @if(@$comparables[0]=='')
                                <td><input type="text" name="property_gps_coordinates"  class="form-control property-row" value="{{@$property->property_latitude}}{{@$property->property_longitude}}"></td>
                            @else
                           <td><input type="text" name="property_gps_coordinates"  class="form-control property-row" value="{{@$comparables[0]->property_gps_coordinates}}"></td>
                           @endif
                           @if(Session::get('comparable')!=null)
                           <td><input type="text" name="comparable1_gps_coordinates" class="form-control" value="{{@Session::get('comparable')[0]->map_reference}}"></td>
                           <td><input type="text" name="comparable2_gps_coordinates"  class="form-control" value="{{@Session::get('comparable')[1]->map_reference}}"></td>
                           <td><input type="text" name="comparable3_gps_coordinates"  class="form-control" value="{{@Session::get('comparable')[2]->map_reference}}"></td>
                           <td><input type="text" name="comparable4_gps_coordinates"  class="form-control" value="{{@Session::get('comparable')[3]->map_reference}}"></td>
                            @else
                           <td><input type="text" name="comparable1_gps_coordinates" class="form-control" value="{{@$comparables[0]->comparable1_gps_coordinates}}"></td>
                            <td><input type="text" name="comparable2_gps_coordinates"  class="form-control" value="{{@$comparables[0]->comparable2_gps_coordinates}}"></td>
                            <td><input type="text" name="comparable3_gps_coordinates"  class="form-control" value="{{@$comparables[0]->comparable3_gps_coordinates}}"></td>
                            <td><input type="text" name="comparable4_gps_coordinates"  class="form-control" value="{{@$comparables[0]->comparable4_gps_coordinates}}"></td>
                        @endif
                        </tr>
                        <tr>
                            <td><b>Distance from Subject</b></td>
                           <td><input type="text" name="property_distance_from_subject"  class="form-control property-row" value="{{@$comparables[0]->property_distance_from_subject}}"></td>
                            <td>
                                <div class="row">
                                    <div class="col-md-4" >
                                        <input type="text" class="form-control" name="comparable1_distance" value="{{@$comparables[0]->comparable1_distance}}">
                                    </div>
                                    <div class="col-md-4" >
                                        <select class="form-control" name="comparable1_distance_from_subject" >
                                            <option value="">-------------</option>
                                            <option value="Km" @if (@$comparables[0]->comparable1_distance=='Km') selected @endif>Km</option>
                                            <option value="m" @if (@$comparables[0]->comparable1_distance=='m') selected @endif>m</option>
                                            <option value="Sq. mtrs" @if (@$comparables[0]->comparable1_distance=='Sq. mtrs') selected @endif>Sq. mtrs</option>
                                            <option value="Sq.ft" @if (@$comparables[0]->comparable1_distance=='Sq. ft') selected @endif>Sq. ft</option>

                                        </select>                                    </div>
                                    <div class="col-md-4" >
                                        <input type="number" class="form-control manualy-entere-row" name="comparable1_distance1" id="distance_from_subject_comparable1" value="{{@$comparables[0]->comparable1_distance_from_subject}}">
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="row">
                                    <div class="col-md-6" >
                                        <input type="text" class="form-control" name="comparable2_distance" value="{{@$comparables[0]->comparable2_distance}}">
                                    </div>
                                    <div class="col-md-6" >
                                        <select class="form-control" name="comparable2_distance_from_subject" >
                                            <option value="">-------------</option>
                                            <option value="Km" @if (@$comparables[0]->comparable2_distance_from_subject=='Km') selected @endif>Km</option>
                                            <option value="m" @if (@$comparables[0]->comparable2_distance_from_subject=='m') selected @endif>m</option>
                                            <option value="Sq. mtrs" @if (@$comparables[0]->comparable2_distance_from_subject=='Sq. mtrs') selected @endif>Sq. mtrs</option>
                                            <option value="Sq.ft" @if (@$comparables[0]->comparable2_distance_from_subject=='Sq. ft') selected @endif>Sq. ft</option>

                                        </select>                                     </div>
                                </div>
                            </td>
                            <td>
                                <div class="row">
                                    <div class="col-md-6" >
                                        <input type="text" class="form-control" name="comparable3_distance" value="{{@$comparables[0]->comparable3_distance}}">
                                    </div>
                                    <div class="col-md-6" >
                                        <select class="form-control" name="comparable3_distance_from_subject" >
                                            <option value="">-------------</option>
                                            <option value="Km" @if (@$comparables[0]->comparable3_distance_from_subject=='Km') selected @endif>Km</option>
                                            <option value="m" @if (@$comparables[0]->comparable3_distance_from_subject=='m') selected @endif>m</option>
                                            <option value="Sq. mtrs" @if (@$comparables[0]->comparable3_distance_from_subject=='Sq. mtrs') selected @endif>Sq. mtrs</option>
                                            <option value="Sq.ft" @if (@$comparables[0]->comparable3_distance_from_subject=='Sq. ft') selected @endif>Sq. ft</option>

                                        </select>                                     </div>
                                </div>
                            </td>
                            <td>
                                <div class="row">
                                    <div class="col-md-6" >
                                        <input type="text" class="form-control" name="comparable4_distance" value="{{@$comparables[0]->comparable4_distance}}">
                                    </div>
                                    <div class="col-md-6" >
                                        <select class="form-control" name="comparable4_distance_from_subject" >
                                            <option value="">-------------</option>
                                            <option value="Km" @if (@$comparables[0]->comparable4_distance_from_subject=='Km') selected @endif>Km</option>
                                            <option value="m" @if (@$comparables[0]->comparable4_distance_from_subject=='m') selected @endif>m</option>
                                            <option value="Sq. mtrs" @if (@$comparables[0]->comparable4_distance_from_subject=='Sq. mtrs') selected @endif>Sq. mtrs</option>
                                            <option value="Sq.ft" @if (@$comparables[0]->comparable4_distance_from_subject=='Sq. ft') selected @endif>Sq. ft</option>

                                        </select>                                     </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td><b>Date of Agreement</b></td>
                            <td><input type="text" name="property_date_of_agreement" data-date-format='yyyy-mm-dd'  class="form-control property-row datepicker" value="{{@$comparables[0]->property_date_of_agreement}}"></td>
                            <td>
                                <div class="row">
                                    <div class="col-md-6" >
                                        @if(@$comparables[0]!='')
                                        <input type="text" class="form-control datepicker" data-date-format='yyyy-mm-dd' name="comparable1_dateagreement" value="{{@$comparables[0]->comparable1_dateagreement}}">
                                        @else
                                        <input type="text" class="form-control datepicker" data-date-format='yyyy-mm-dd' name="comparable1_dateagreement" value="{{@Session::get('comparable')[0]->doa}}">
                                        @endif
                                    </div>
                                    <div class="col-md-6" >
                                        <input type="numeric" class="form-control manualy-entere-row" name="comparable1_date_of_agreement" id="date_of_agreement_comparable1" value="{{@$comparables[0]->comparable1_date_of_agreement }}">
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="row">
                                    <div class="col-md-6" >
                                        @if(@$comparables[0]!='')
                                        <input type="text" class="form-control datepicker" data-date-format='yyyy-mm-dd' name="comparable2_dateagreement" value="{{@$comparables[0]->comparable2_dateagreement}}">
                                        @else
                                        <input type="text" class="form-control datepicker" data-date-format='yyyy-mm-dd' name="comparable2_dateagreement" value="{{@Session::get('comparable')[1]->doa}}">
                                    @endif
                                    </div>
                                    <div class="col-md-6" >
                                        <input type="number" class="form-control  manualy-entere-row" name="comparable2_date_of_agreement" id="date_of_agreement_comparable2" value="{{@$comparables[0]->comparable2_date_of_agreement }}">
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="row">
                                    <div class="col-md-6" >
                                        @if(@$comparables[0]!='')
                                        <input type="text" class="form-control datepicker" data-date-format='yyyy-mm-dd' name="comparable3_dateagreement" value="{{@$comparables[0]->comparable3_dateagreement}}">
                                        @else
                                        <input type="text" class="form-control datepicker"  data-date-format='yyyy-mm-dd' name="comparable3_dateagreement" value="{{@Session::get('comparable')[2]->doa}}">
                                        @endif
                                    </div>
                                    <div class="col-md-6" >
                                        <input type="number" class="form-control manualy-entere-row" name="comparable3_date_of_agreement" id="date_of_agreement_comparable3" value="{{@$comparables[0]->comparable3_date_of_agreement}}">
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="row">
                                    <div class="col-md-6" >
                                        @if(@$comparables[0]!='')
                                        <input type="text" class="form-control datepicker" data-date-format='yyyy-mm-dd' name="comparable4_dateagreement" value="{{@$comparables[0]->comparable4_dateagreement}}">
                                        @else
                                        <input type="text" class="form-control datepicker" data-date-format='yyyy-mm-dd' name="comparable4_dateagreement" value="{{@Session::get('comparable')[3]->doa}}">
                                        @endif
                                   </div>
                                    <div class="col-md-6" >
                                        <input type="number" class="form-control manualy-entere-row" name="comparable4_date_of_agreement" id="date_of_agreement_comparable4" value="{{@$comparables[0]->comparable4_date_of_agreement}}">
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>

                            <td><b>Date of Sale</b></td>
                            <td><input type="text" name="property_date_of_sale"  class="form-control datepicker property-row" value="{{@$comparables[0]->property_date_of_sale}}"></td>
                            <td>
                                <div class="row">
                                    <div class="col-md-6" >
                                        @if(@$comparables[0]!='')
                                        <input type="text" class="form-control datepicker" data-date-format='yyyy-mm-dd' name="comparable1_datesale" value="{{@$comparables[0]->comparable1_datesale}}">
                                        @else
                                        <input type="text" class="form-control datepicker" data-date-format='yyyy-mm-dd' name="comparable1_datesale" value="{{@Session::get('comparable')[0]->doc}}">
                                        @endif
                                    </div>
                                    <div class="col-md-6" >
                                        <input type="number" class="form-control  manualy-entere-row" name="comparable1_date_of_sale" id="date_of_sale_comparable1" value="{{@$comparables[0]->comparable1_date_of_sale}}">
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="row">
                                    <div class="col-md-6" >
                                        @if(@$comparables[0]!='')
                                        <input type="text" class="form-control datepicker" data-date-format='yyyy-mm-dd' name="comparable2_datesale" value="{{@$comparables[0]->comparable2_datesale}}">
                                        @else
                                        <input type="text" class="form-control datepicker" data-date-format='yyyy-mm-dd' name="comparable2_datesale" value="{{@Session::get('comparable')[1]->doc}}">
                                        @endif
                                    </div>
                                    <div class="col-md-6" >
                                        <input type="number" class="form-control manualy-entere-row" name="comparable2_date_of_sale" id="date_of_sale_comparable2" value="{{@$comparables[0]->comparable2_date_of_sale}}">
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="row">
                                    <div class="col-md-6" >
                                        @if(@$comparables[0]!='')
                                        <input type="text" class="form-control datepicker" data-date-format='yyyy-mm-dd' name="comparable3_datesale" value="{{@$comparables[0]->comparable3_datesale}}">
                                        @else
                                        <input type="text" class="form-control datepicker" data-date-format='yyyy-mm-dd' name="comparable3_datesale" value="{{@Session::get('comparable')[2]->doc}}">
                                        @endif
                                    </div>
                                    <div class="col-md-6" >
                                        <input type="number" class="form-control manualy-entere-row" name="comparable3_date_of_sale" id="date_of_sale_comparable3" value="{{@$comparables[0]->comparable3_date_of_sale}}">
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="row">
                                    <div class="col-md-6" >
                                        @if(@$comparables[0]!='')
                                        <input type="text" class="form-control datepicker" data-date-format='yyyy-mm-dd' name="comparable4_datesale" value="{{@$comparables[0]->comparable4_datesale}}">
                                        @else
                                        <input type="text" class="form-control datepicker" data-date-format='yyyy-mm-dd' name="comparable4_datesale" value="{{@Session::get('comparable')[3]->doc}}">
                                        @endif
                                    </div>
                                    <div class="col-md-6" >
                                        <input type="number" class="form-control manualy-entere-row" name="comparable4_date_of_sale" id="date_of_sale_comparable4" value="{{@$comparables[0]->comparable4_date_of_sale}}">
                                    </div>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td><b>Sale Price (BDS)</b></td>
                            <td>  @if(@$comparables[0]->comparable1_sale_price=='')
                                <input type="text" class="form-control" name="property_sale_price" id="property_sale_price" placeholder="" value="{{@number_format($valuation_cost->sale_price)}}">

                                @else
                                <input type="text" name="property_sale_price"  class="form-control property-row" value="{{@$comparables[0]->property_sale_price}}"></td>
                            @endif
                                <td>
                                <div class="row">
                                    <div class="col-md-6">
                                        @if(@$comparables[0]->comparable1_sale_price=='')
                                            <input type="text" class="form-control" name="comparable1_sale_price" id="sale_price_comparable1" placeholder="" value="{{@number_format(Session::get('comparable')[0]->sale_price)}}">
                                        @else
                                            <input type="text" class="form-control" name="comparable1_sale_price" id="sale_price_comparable1" placeholder="" value="{{@$comparables[0]->comparable1_sale_price}}">
                                        @endif
                                    </div>
                                    <div class="col-md-6">
                                        <input type="number" class="form-control manualy-entere-row" name="comparable1_second_sale_price" id="sale_price_second_comparable1" value="{{@$comparables[0]->comparable1_second_sale_price}}">
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="row">
                                    <div class="col-md-6">
                                        @if(@$comparables[0]->comparable2_sale_price=='')
                                            <input type="text" class="form-control"  name="comparable2_sale_price" id="sale_price_comparable2" placeholder=""
                                                   value="{{@number_format(@Session::get('comparable')[1]->sale_price)}}">
                                        @else
                                            <input type="text" class="form-control"  name="comparable2_sale_price" id="sale_price_comparable2" placeholder=""
                                                   value="{{@$comparables[0]->comparable2_sale_price}}">
                                        @endif
                                    </div>
                                    <div class="col-md-6">
                                        <input type="number" class="form-control manualy-entere-row"  name="comparable2_second_sale_price" id="sale_price_second_comparable2" value="{{@$comparables[0]->comparable2_second_sale_price}}">
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="row">
                                    <div class="col-md-6">
                                        @if(@$comparables[0]->comparable3_sale_price=='')

                                            <input type="text" class="form-control"  name="comparable3_sale_price" id="sale_price_comparable3" placeholder=""
                                                   value="{{@number_format(@Session::get('comparable')[2]->sale_price)}}">
                                        @else
                                            <input type="text" class="form-control"  name="comparable3_sale_price" id="sale_price_comparable3" placeholder=""
                                                   value="{{@$comparables[0]->comparable3_sale_price}}">
                                        @endif
                                    </div>
                                    <div class="col-md-6">
                                        <input type="number" class="form-control manualy-entere-row" name="comparable3_second_sale_price" id="sale_price_second_comparable3" value="{{@$comparables[0]->comparable3_second_sale_price}}">
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="row">
                                    <div class="col-md-6">
                                        @if(@$comparables[0]->comparable4_sale_price=='')
                                            <input type="text" class="form-control"  name="comparable4_sale_price" id="sale_price_comparable4" placeholder=""
                                                   value="{{@number_format(@Session::get('comparable')[3]->sale_price)}}">
                                        @else
                                            <input type="text" class="form-control"  name="comparable4_sale_price" id="sale_price_comparable4" placeholder=""
                                                   value="{{@$comparables[0]->comparable4_sale_price}}">
                                        @endif
                                    </div>
                                    <div class="col-md-6">
                                        <input type="number" class="form-control manualy-entere-row"  name="comparable4_second_sale_price" id="sale_price_second_comparable4" value="{{@$comparables[0]->comparable4_second_sale_price}}">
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
                                        <input type="number" class="form-control manualy-entere-row" name="comparable1_source2" id="source_comparable1" value="{{@$comparables[0]->comparable1_source2}}">
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="row">
                                    <div class="col-md-6">
                                        <input type="text" class="form-control"  name="comparable2_source" value="{{@$comparables[0]->comparable2_source}}">
                                    </div>
                                    <div class="col-md-6">
                                        <input type="number" class="form-control manualy-entere-row"  name="comparable2_source2" id="source_comparable2" value="{{@$comparables[0]->comparable2_source2}}">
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
                                        <input type="number" class="form-control manualy-entere-row" name="comparable4_source2" id="source_comparable4" value="{{@$comparables[0]->comparable4_source2}}">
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
                                        @if(@$comparables[0]->comparable1_type=='')

                                        <input type="text" class="form-control"  name="comparable1_type" value="{{@Session::get('comparable')[0]->comparable_type}}">
                                        @else
                                        <input type="text" class="form-control"  name="comparable1_type" value="{{@$comparables[0]->comparable1_type}}">
                                        @endif

                                    </div>
                                    <div class="col-md-6">
                                        <input type="number" class="form-control manualy-entere-row"  name="comparable1_type2" id="type_comparable1" value="{{@$comparables[0]->comparable1_type2}}">
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="row">
                                    <div class="col-md-6">
                                        @if(@$comparables[0]->comparable2_type=='')

                                        <input type="text" class="form-control"  name="comparable2_type" value="{{@Session::get('comparable')[1]->comparable_type}}">
                                        @else
                                        <input type="text" class="form-control"  name="comparable2_type" value="{{@$comparables[0]->comparable2_type}}">
                                        @endif
                                    </div>
                                    <div class="col-md-6">
                                        <input type="number" class="form-control manualy-entere-row" name="comparable2_type2" id="type_comparable2" value="{{@$comparables[0]->comparable2_type2}}">
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="row">
                                    <div class="col-md-6">
                                        @if(@$comparables[0]->comparable3_type=='')

                                        <input type="text" class="form-control"  name="comparable3_type" value="{{@Session::get('comparable')[2]->comparable_type}}">
                                        @else
                                        <input type="text" class="form-control"  name="comparable3_type" value="{{@$comparables[0]->comparable3_type}}">
                                        @endif
                                    </div>
                                    <div class="col-md-6">
                                        <input type="number" class="form-control manualy-entere-row" name="comparable3_type2" id="type_comparable3" value="{{@$comparables[0]->comparable3_type2}}">
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="row">
                                    <div class="col-md-6">
                                        @if(@$comparables[0]->comparable4_type=='')

                                        <input type="text" class="form-control"  name="comparable4_type"  placeholder="" value="{{@Session::get('comparable')[3]->comparable_type}}">
                                        @else
                                        <input type="text" class="form-control"  name="comparable4_type" placeholder="" value="{{@$comparables[0]->comparable4_type}}">
                                        @endif
                                    </div>
                                    <div class="col-md-6">
                                        <input type="number" class="form-control manualy-entere-row"  name="comparable4_type2" id="type_comparable4" value="{{@$comparables[0]->comparable4_type2}}">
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
                                {{--<input type="text" name="property_location"  class="form-control property-row" value="{{@$property->property_county}}"></td>--}}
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
                                        <input type="number" class="form-control manualy-entere-row"  name="comparable1_location2" id="comparable1_location2" value="{{@$comparables[0]->comparable1_location2}}">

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
                               <input type="number" class="form-control manualy-entere-row"  name="comparable2_location2" id="comparable2_location2" value="{{@$comparables[0]->comparable2_location2}}">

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
                                        <input type="number" class="form-control manualy-entere-row"  name="comparable3_location2" id="comparable3_location2" value="{{@$comparables[0]->comparable3_location2}}">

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
                                        <input type="number" class="form-control manualy-entere-row"  name="comparable4_location2" id="comparable4_location2" value="{{@$comparables[0]->comparable4_location2}}">

                                    </div>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td><b>Site Area (sq. ft)</b></td>

                            @if(@$land_area->land_site!='')

                            @for(@$i=0;@$i<count(@$land_area->land_site);@$i++)

                                <input type="hidden" class="form-control land_net_area" name="net_land_area[]" id="net_land_area"  value="{{@$land_area->land_site[$i]->land_area}}" readonly>
                                    <input type="hidden" class="form-control" name="net_land_area[]" id="net_land_area"  value="{{@$land_area->land_site[$i]->rate_sqft_land_area_net}}" readonly>
                            @endfor
                            @endif

                            <td><input type="text" name="property_site_area" class="form-control property-row sitearea" id="site_area" value=""></td>

                            <td>
                                <div class="row">
                                    <div class="col-md-6">
                                    @if(@$comparables[0]=='')
                                    <input type="text" class="form-control"  name="comparable1_site_area" id="site_area_comparable1" value="{{Session::get('comparable')[0]->land_net_area_sq_ft}}">
                                    @else
                                    <input type="text" class="form-control" name="comparable1_site_area" id="site_area_comparable1" value="{{@$comparables[0]->comparable1_site_area}}">
                                    @endif
                                    </div>
                                        <div class="col-md-6">
                                    <input type="text" class="form-control site_area_val calculated-row" name="comparable1_site_area2" id="site_area_cal_val_comparable1" value="{{@$comparables[0]->comparable1_site_area2}}" readonly>
                                        </div>
                                </div>
                                </td>
                            <td>
                                <div class="row">
                                    <div class="col-md-6">
                                        @if(@$comparables[0]=='')
                                    <input type="text" class="form-control"  name="comparable2_site_area" id="site_area_comparable2" value="{{@Session::get('comparable')[1]->land_net_area_sq_ft}}">
                                    @else
                                    <input type="text" class="form-control" name="comparable2_site_area" id="site_area_comparable2" value="{{@$comparables[0]->comparable2_site_area}}">
                                    @endif
                                </div>
                                    <div class="col-md-6">
                                        <input type="text" class="form-control site_area_val calculated-row" name="comparable2_site_area2" id="site_area_cal_val_comparable2" value="{{@$comparables[0]->comparable2_site_area2}}" readonly>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="row">
                                    <div class="col-md-6">
                                        @if(@$comparables[0]=='')
                                        <input type="text" class="form-control"  name="comparable3_site_area" id="site_area_comparable3" value="{{@Session::get('comparable')[2]->land_net_area_sq_ft}}">
                                        @else
                                        <input type="text" class="form-control" name="comparable3_site_area" id="site_area_comparable3" value="{{@$comparables[0]->comparable3_site_area}}">
                                        @endif
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" class="form-control site_area_val calculated-row" name="comparable3_site_area2" id="site_area_cal_val_comparable3" value="{{@$comparables[0]->comparable3_site_area2}}" readonly>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="row">
                                    <div class="col-md-6">
                                        @if(@$comparables[0]=='')
                                        <input type="text" class="form-control"  name="comparable4_site_area" id="site_area_comparable4" value="{{@Session::get('comparable')[3]->land_net_area_sq_ft}}">
                                        @else
                                        <input type="text" class="form-control" name="comparable4_site_area" id="site_area_comparable4" value="{{@$comparables[0]->comparable4_site_area}}">
                                        @endif
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" class="form-control site_area_val calculated-row" name="comparable4_site_area2" id="site_area_cal_val_comparable4" value="{{@$comparables[0]->comparable4_site_area2}}" readonly>
                                    </div>
                                </div>
                            </td>

                        </tr>

                        <tr>
                            <td><b>Building Type</b></td>
                           <td><input type="text" name="property_building_type"  class="form-control property-row" value="{{@$improvements->building_type->value}}"></td>
                            <td>
                                <div class="row">
                                    <div class="col-md-6">
                                        <input type="text" class="form-control"  name="comparable1_building_type" value="{{@Session::get('comparable')[0]->construction ?? @$comparables[0]->comparable1_building_type}}">
                                    </div>
                                    <div class="col-md-6">
                                        <input type="number" class="form-control manualy-entere-row" name="comparable1_building_type2" id="building_type_comparable1" value="{{@$comparables[0]->comparable1_building_type2}}">
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="row">
                                    <div class="col-md-6">
                                        <input type="text" class="form-control"  name="comparable2_building_type" value="{{@Session::get('comparable')[1]->construction ?? @$comparables[0]->comparable2_building_type}}">
                                    </div>
                                    <div class="col-md-6">
                                        <input type="number" class="form-control manualy-entere-row" name="comparable2_building_type2" id="building_type_comparable2" value="{{@$comparables[0]->comparable2_building_type2}}">
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="row">
                                    <div class="col-md-6">
                                        <input type="text" class="form-control" name="comparable3_building_type" value="{{@Session::get('comparable')[2]->construction ?? @$comparables[0]->comparable3_building_type}}">
                                    </div>
                                    <div class="col-md-6">
                                        <input type="number" class="form-control manualy-entere-row"  name="comparable3_building_type2" id="building_type_comparable3" value="{{@$comparables[0]->comparable3_building_type2}}">
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="row">
                                    <div class="col-md-6">
                                        <input type="text" class="form-control" name="comparable4_building_type" value="{{@Session::get('comparable')[3]->construction ?? @$comparables[0]->comparable4_building_type}}">
                                    </div>
                                    <div class="col-md-6">
                                        <input type="number" class="form-control manualy-entere-row" name="comparable4_building_type2" id="building_type_comparable4" value="{{@$comparables[0]->comparable4_building_type2}}">
                                    </div>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td><b>Design Style</b></td>
                            <td> <input type="text" name="property_design_style"  class="form-control property-row" value="{{@$improvements->design_style->value}}"></td>
                            <td>
                                <div class="row">
                                    <div class="col-md-6">
                                        <input type="text" class="form-control" name="comparable1_design_style" value="{{@Session::get('comparable')[0]->type ?? @$comparables[0]->comparable1_design_style}}" >
                                    </div>
                                    <div class="col-md-6">
                                        <input type="number" class="form-control manualy-entere-row" name="comparable1_design_style2" id="design_style_comparable1" value="{{@$comparables[0]->comparable1_design_style2}}">
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="row">
                                    <div class="col-md-6">
                                        <input type="text" class="form-control"  name="comparable2_design_style" value="{{@Session::get('comparable')[1]->type ?? @$comparables[0]->comparable2_design_style}}">
                                    </div>
                                    <div class="col-md-6">
                                        <input type="number" class="form-control manualy-entere-row" name="comparable2_design_style2" id="design_style_comparable2" value="{{@$comparables[0]->comparable2_design_style2}}">
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="row">
                                    <div class="col-md-6">
                                        <input type="text" class="form-control" name="comparable3_design_style" value="{{@Session::get('comparable')[2]->type ?? @$comparables[0]->comparable3_design_style}}">
                                    </div>
                                    <div class="col-md-6">
                                        <input type="number" class="form-control manualy-entere-row" name="comparable3_design_style2" id="design_style_comparable3" value="{{@$comparables[0]->comparable3_design_style2}}">
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="row">
                                    <div class="col-md-6">
                                        <input type="text" class="form-control"  name="comparable4_design_style" value="{{@Session::get('comparable')[3]->type ?? @$comparables[0]->comparable4_design_style}}">
                                    </div>
                                    <div class="col-md-6">
                                        <input type="number" class="form-control manualy-entere-row" name="comparable4_design_style2" id="design_style_comparable4" value="{{@$comparables[0]->comparable4_design_style2}}">
                                    </div>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td><b>Age/Condition</b></td>
                           <td><input type="text" name="property_age"  class="form-control property-row" value="{{@$neighbourhood->confirmity_age[0]->value}} {{@$neighbourhood->confirmity_condition[0]->value}}"></td>
                                <td>
                                    <div class="row">
                                        <div class="col-md-6">
                                    <input type="text" name="comparable1_age"  class="form-control "
                                           value="{{@Session::get('comparable')[0]->age ?? @$comparables[0]->comparable1_age }}">
                                        </div>
                                        <div class="col-md-6">
                                    <input type="number" name="comparable1_age2" id="age_comparable1" class="form-control manualy-entere-row" value="{{@$comparables[0]->age_comparable1}}">
                                      </div>
                                    </div>
                                </td>
                            <td>
                                <div class="row">
                                    <div class="col-md-6">
                                        <input type="text" name="comparable2_age"  class="form-control" value="{{@Session::get('comparable')[1]->age ?? @$comparables[0]->comparable2_age}}">
                                    </div>
                                    <div class="col-md-6">
                                        <input type="number" name="comparable2_age2" id="age_comparable2" class="form-control manualy-entere-row " value="{{@$comparables[0]->comparable2_age2}}">
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="row">
                                    <div class="col-md-6">
                                        <input type="text" name="comparable3_age"  class="form-control" value="{{@Session::get('comparable')[2]->age ?? @$comparables[0]->comparable3_age}}">
                                    </div>
                                    <div class="col-md-6">
                                        <input type="number" name="comparable3_age2" id="age_comparable3" class="form-control manualy-entere-row" value="{{@$comparables[0]->comparable3_age2}}">
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="row">
                                    <div class="col-md-6">
                                        <input type="text" name="comparable4_age"  class="form-control" value="{{@Session::get('comparable')[3]->age ?? @$comparables[0]->age4_comparable}} ">
                                    </div>
                                    <div class="col-md-6">
                                        <input type="number" name="comparable4_age2" id="age_comparable4" class="form-control manualy-entere-row" value="{{@$comparables[0]->comparable4_age2}}">
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td><b>Gross Living Area (sq. ft.)</b></td>
                            {{--Gross Living Area = Building Area --}}
                           @php
                           for($i=0;$i<4;$i++){
                           if(isset(Session::get('comparable')[$i])){
                              $value1=intval(Session::get('comparable')[$i]->building_area_ground_floor);
                              $value2=intval(Session::get('comparable')[$i]->building_area_first_floor);
                              $gross_ar[$i]=$value1 + $value2;
                           }
                        }
                           $gross_area =@$valuation_cost->building + @$valuation_cost->garages + @$valuation_cost->basement_cost + @$valuation_cost->other_extra_1  + @$valuation_cost->other_extra_2 + @$valuation_cost->other_extra_3 + @$valuation_cost->other_extra_4;@endphp
                            <td><input type="number" name="property_gross_living_area" id="gross" class="form-control property-row" value="{{@$gross_area}}"></td>
                                <td>
                                    <div class="row">
                                        <div class="col-md-6">

                                    @if(@Session::get('comparable')[0]!='')
                                    <input type="text" name="comparable1_gross_living_area" id="living_area_comparable1" class="form-control " value="{{ @$gross_ar[0] }}">
                                     @else
                                    <input type="text" name="comparable1_gross_living_area" id="living_area_comparable1" class="form-control " value="{{@$comparables[0]->comparable1_gross_living_area}}">
                                       @endif </div>
                                        <div class="col-md-6">
                                    <input type="text" name="comparable1_gross_living_area2" id="calculated_gross_living_area_comparable1" class="form-control  calculated-row" value="{{@$comparables[0]->comparable1_gross_living_area2}}" readonly>
                                        </div>
                                    </div>
                                </td>
                            <td>
                                <div class="row">
                                    <div class="col-md-6">
                                        @if(@Session::get('comparable')[1]!='')
                                        <input type="text" name="comparable2_gross_living_area" id="living_area_comparable2" class="form-control " value="{{ @$gross_ar[1] }}">
                                         @else
                                        <input type="text" name="comparable2_gross_living_area" id="living_area_comparable2" class="form-control " value="{{@$comparables[0]->comparable2_gross_living_area}}">
                                           @endif
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" name="comparable2_gross_living_area2" id="calculated_gross_living_area_comparable2" class="form-control calculated-row" value="{{@$comparables[0]->comparable2_gross_living_area2}}" readonly>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="row">
                                    <div class="col-md-6">
                                        @if(@Session::get('comparable')[2]!='')
                                        <input type="text" name="comparable3_gross_living_area" id="living_area_comparable3" class="form-control " value="{{ @$gross_ar[2]}}">
                                         @else
                                        <input type="text" name="comparable3_gross_living_area" id="living_area_comparable3" class="form-control " value="{{@$comparables[0]->comparable3_gross_living_area}}">
                                           @endif
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" name="comparable4_gross_living_area2" id="calculated_gross_living_area_comparable3" class="form-control calculated-row" value="{{@$comparables[0]->comparable4_gross_living_area2}}" readonly>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="row">
                                    <div class="col-md-6">
                                        @if(@Session::get('comparable')[3]!='')
                                        <input type="text" name="comparable4_gross_living_area" id="living_area_comparable4" class="form-control " value="{{  @$gross_ar[3] }}">
                                         @else
                                        <input type="text" name="comparable4_gross_living_area" id="living_area_comparable4" class="form-control " value="{{@$comparables[0]->comparable4_gross_living_area}}">
                                           @endif
                                    </div>
                                    <div class="col-md-6">
                                        <input type="number" name="comparable4_gross_living_area2" id="calculated_gross_living_area_comparable4" class="form-control calculated-row" value="{{@$comparables[0]->comparable4_gross_living_area2}}" readonly>
                                    </div>
                                </div>
                            </td>
                        </tr>
<tr>
                        <td><b>Bedroom (total)</b></td>
                        <td> <input type="text" name="property_bedroom"  class="form-control property-row" value="{{ @$comparables[0]->property_bedroom}}"></td>
    <td>
        <div class="row">
            <div class="col-md-6">
                <input type="text" class="form-control" name="comparable1_bedroom" value="{{@Session::get('comparable')[0]->bedroom ?? @$comparables[0]->comparable1_bedroom}}">
            </div>
            <div class="col-md-6">
                <input type="text" class="form-control manualy-entere-row" name="comparable1_bedroom2" id="bedroom_total_comparable1" value="{{@$comparables[0]->comparable1_bedroom2}}">
            </div>
        </div>
    </td>
    <td>
        <div class="row">
            <div class="col-md-6">
                <input type="text" class="form-control" name="comparable2_bedroom" value="{{@Session::get('comparable')[1]->bedroom ?? @$comparables[0]->comparable2_bedroom}}" >
            </div>
            <div class="col-md-6">
                <input type="text" class="form-control manualy-entere-row"  name="comparable2_bedroom2" id="bedroom_total_comparable2" value="{{@$comparables[0]->comparable2_bedroom2}}">
            </div>
        </div>
    </td>
    <td>
        <div class="row">
            <div class="col-md-6">
                <input type="text" class="form-control" name="comparable3_bedroom"  value="{{@Session::get('comparable')[2]->bedroom ?? @$comparables[0]->comparable3_bedroom}}">
            </div>
            <div class="col-md-6">
                <input type="text" class="form-control manualy-entere-row" name="comparable3_bedroom2" id="bedroom_total_comparable3" value="{{@$comparables[0]->comparable3_bedroom2}}">
            </div>
        </div>
    </td>
    <td>
        <div class="row">
            <div class="col-md-6">
                <input type="text" class="form-control" name="comparable4_bedroom" value="{{@Session::get('comparable')[3]->bedroom ?? @$comparables[0]->comparable4_bedroom}}" >
            </div>
            <div class="col-md-6">
                <input type="text" class="form-control manualy-entere-row"  name="comparable4_bedroom2" id="bedroom_total_comparable4" value="{{@$comparables[0]->comparable4_bedroom2}}">
            </div>
        </div>
    </td>
                        </tr>
                        <tr>
                            <td><b>Bathrooms (total)</b></td>
                            <td><input type="text" name="property_bathrooms"  class="form-control property-row" value="{{@$comparables[0]->property_bathrooms}}"></td>
                            <td>
                                <div class="row">
                                    <div class="col-md-6">
                                        <input type="text" class="form-control" name="comparable1_bathrooms" value="{{@Session::get('comparable')[0]->bathroom ?? @$comparables[0]->comparable1_bathrooms}}" >
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" class="form-control manualy-entere-row" name="comparable1_bathrooms2" id="bathroom_total_comparable1" value="{{@$comparables[0]->comparable1_bathrooms2}}">
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="row">
                                    <div class="col-md-6">
                                        <input type="text" class="form-control" name="comparable2_bathrooms" value="{{@Session::get('comparable')[1]->bathroom ?? @$comparables[0]->comparable2_bathrooms}}" >
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" class="form-control manualy-entere-row" name="comparable2_bathrooms2" id="bathroom_total_comparable2" value="{{@$comparables[0]->comparable2_bathrooms2}}">
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="row">
                                    <div class="col-md-6">
                                        <input type="text" class="form-control" name="comparable3_bathrooms" value="{{@Session::get('comparable')[2]->bathroom ?? @$comparables[0]->comparable3_bathrooms}} " >
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" class="form-control manualy-entere-row" name="comparable3_bathrooms2" id="bathroom_total_comparable3" value="{{@$comparables[0]->comparable3_bathrooms2}}">
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="row">
                                    <div class="col-md-6">
                                        <input type="text" class="form-control" name="comparable4_bathrooms" value="{{@Session::get('comparable')[3]->bathroom ?? @$comparables[0]->comparable4_bathrooms}} " >
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" class="form-control manualy-entere-row" name="comparable3_bathrooms2" id="bathroom_total_comparable4" value="{{@$comparables[0]->comparable3_bathrooms2}}">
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
                           <td><input type="text" name="property_adjustments"  class="form-control property-row" value="{{@$comparables[0]->property_adjustments ? '$' . @$comparables[0]->property_adjustments : ''}}"></td>
                            <td class="">
                                <div class="row">
                                    <div class="col-md-6">
                                    <input type="text" name="comparable1_adjustments"  id="adjustment_gross_net_first_comparable1" class="form-control calculated-row" value="{{@$comparables[0]->comparable1_adjustments ? '$' . @$comparables[0]->comparable1_adjustments : ''}}" readonly>
                                    </div>
                                    <div class="col-md-6">
                                    <input type="text" name="comparable1_adjustments2"  class="form-control calculated-row" id="adjustment_gross_net_comparable1" value="{{@$comparables[0]->comparable1_adjustments2 ? '$' . @$comparables[0]->comparable1_adjustments2 : ''}}" readonly>
                                    </div>
                                </div>
                            </td>

                            <td class="">
                                <div class="row">
                                    <div class="col-md-6">
                                        <input type="text" name="comparable2_adjustments" id="adjustment_gross_net_first_comparable2" class="form-control calculated-row" value="{{@$comparables[0]->comparable2_adjustments ? '$' . @$comparables[0]->comparable2_adjustments : ''}}" readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" name="comparable2_adjustments2"  class="form-control calculated-row" id="adjustment_gross_net_comparable2" value="{{@$comparables[0]->comparable2_adjustments2 ? '$' . @$comparables[0]->comparable2_adjustments2 : ''}}" readonly>
                                    </div>
                                </div>
                            </td>
                            <td class="">
                                <div class="row">
                                    <div class="col-md-6">
                                        <input type="text" name="comparable3_adjustments" id="adjustment_gross_net_first_comparable3" class="form-control calculated-row" value="{{@$comparables[0]->comparable3_adjustments ? '$' . @$comparables[0]->comparable3_adjustments : ''}}" readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" name="comparable3_adjustments2"  class="form-control calculated-row" id="adjustment_gross_net_comparable3" value="{{@$comparables[0]->comparable3_adjustments2 ? '$' . @$comparables[0]->comparable3_adjustments2 : ''}}" readonly>
                                    </div>
                                </div>
                            </td>
                            <td class="">
                                <div class="row">
                                    <div class="col-md-6">
                                        <input type="text" name="comparable4_adjustments" id="adjustment_gross_net_first_comparable4" class="form-control calculated-row" value="{{@$comparables[0]->comparable4_adjustments ? '$' . @$comparables[0]->comparable4_adjustments : ''}}" readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" name="comparable4_adjustments2"  class="form-control calculated-row" id="adjustment_gross_net_comparable4" value="{{@$comparables[0]->comparable4_adjustments2 ? '$' . @$comparables[0]->comparable4_adjustments2 : ''}}" readonly>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="hightlight-row"><b>Adjusted Values</b></td>
                           <td><input type="text" name="property_adjusted_values"  class="form-control property-row" value="{{@$comparables[0]->property_adjusted_values ? '$' . @$comparables[0]->property_adjusted_values : ''}}"></td>
                           <td><input type="text" name="comparable1_adjusted_values"  class="form-control calculated-row" id="adjusted_values_comparable1" value="{{@$comparables[0]->comparable1_adjusted_values ? '$' . @$comparables[0]->comparable1_adjusted_values : ''}}"></td>
                            <td><input type="text" name="comparable2_adjusted_values"  class="form-control calculated-row" value="{{@$comparables[0]->comparable2_adjusted_values ? '$' . @$comparables[0]->comparable2_adjusted_values : ''}}" id="adjusted_values_comparable2"></td>
                            <td><input type="text" name="comparable3_adjusted_values"  class="form-control calculated-row" value="{{@$comparables[0]->comparable3_adjusted_values ? '$' . @$comparables[0]->comparable3_adjusted_values : ''}}" id="adjusted_values_comparable3"></td>
                            <td><input type="text" name="comparable4_adjusted_values"  class="form-control calculated-row" value="{{@$comparables[0]->comparable4_adjusted_values ? '$' . @$comparables[0]->comparable4_adjusted_values : ''}}" id="adjusted_values_comparable4"></td>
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
                            <td><input type="text" name="property_adjust_price"  class="form-control property-row" value="{{@$comparables[0]->property_adjust_price ? '$' . @$comparables[0]->property_adjust_price : ''}}"></td>
                            <td><input type="text" name="comparable1_adjust_price"  class="form-control calculated-row" id="adjust_price_comparable1" value="{{@$comparables[0]->comparable1_adjust_price ? '$' . @$comparables[0]->comparable1_adjust_price : ''}}"></td>
                            <td><input type="text" name="comparable2_adjust_price"  class="form-control calculated-row" id="adjust_price_comparable2" value="{{@$comparables[0]->comparable2_adjust_price ? '$' . @$comparables[0]->comparable2_adjust_price : ''}}"></td>
                            <td><input type="text" name="comparable3_adjust_price"  class="form-control calculated-row" id="adjust_price_comparable3" value="{{@$comparables[0]->comparable3_adjust_price ? '$' . @$comparables[0]->comparable3_adjust_price : ''}}"></td>
                            <td><input type="text" name="comparable4_adjust_price"  class="form-control calculated-row" id="adjust_price_comparable4" value="{{@$comparables[0]->comparable4_adjust_price ? '$' . @$comparables[0]->comparable4_adjust_price : ''}}"></td>
                        </tr>
                        <tr>
                            <td class="hightlight-row"><b>Comments</b></td>
                            <td><input type="text" name="property_comments" class="form-control property-row" value="{{@$comparables[0]->property_comments}}"></td>
                            <td><input type="text" name="comparable1_comments" class="form-control" value="{{@$comparables[0]->comparable1_comments}}"></td>
                            <td><input type="text" name="comparable2_comments" class="form-control" value="{{@$comparables[0]->comparable2_comments}}"></td>
                            <td><input type="text" name="comparable3_comments" class="form-control" value="{{@$comparables[0]->comparable3_comments}}"></td>
                            <td><input type="text" name="comparable4_comments" class="form-control" value="{{@$comparables[0]->comparable4_comments}}"></td>
                        </tr>
                        <tr>
                            <td class="hightlight-row"><b>Average</b></td>
                            <td><input type="text" name="property_average_adjusted_values" class="form-control property-row" id="average_adjusted_values" value="{{@$comparables[0]->property_average_adjusted_values ? '$' . @$comparables[0]->property_average_adjusted_values : ''}}" readonly></td>
                            <td colspan="4"></td>
                        </tr>
                        <tr>
                            <td class="hightlight-row"><b>Adjusted Average</b></td>
                            <td><input type="text" name="property_adjusted_average_price" class="form-control property-row" id="adjusted_average_price" value="{{@$comparables[0]->property_adjusted_average_price ? '$' . @$comparables[0]->property_adjusted_average_price : ''}}" readonly></td>
                            <td colspan="4"></td>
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
            <input type="checkbox" value="1" name="show_in_pdf1" @if(@$valuation->show_in_pdf1==1) checked @endif> <b>SHOW IN VALUATION PDF </b>

            <button type="submit" class="btn btn-primary mb-0 float-right" >SAVE</button>
        </div>
        {!! Form::close() !!}
    </div>

    <div class="card mb-4" id="valuation-notes">
        {!! Form::open([ 'route'=>'save-valuations-comparable-notes','method' => 'POST','class'=>'property-form','id'=>'form3','enctype'=>'multipart/form-data']) !!}
        <div class="card-body" id="customer-details">
            <div class="row">
                <div class="col-md-12">
                    <h5 class=""><b>Comparable Notes</b>

                    </h5>
                    <hr>
                </div>
                <div class="form-group col-md-3">
                    <label>Market Rent Required</label>
                    @if(isset($features_subgrp))
                        @foreach($features_subgrp as $subgrp)
                            @if($subgrp->option_name=='Market Rent Required' && $subgrp->type=='checkbox' && $subgrp->multiselect_integer==0)
                                <div class="custom-control custom-radio" >
                                    <input type="radio" id="market_rent_required{{$subgrp->name}}" @if(@$comparable_notes->market_rent==$subgrp->id) checked @endif name="market_rent_required" class="custom-control-input" value="{{$subgrp->id}}">
                                    <label class="custom-control-label" for="market_rent_required{{$subgrp->name}}">{{$subgrp->name}}</label>
                                </div>
                            @endif
                        @endforeach
                    @endif
                </div>
                <div class="form-group col-md-3">
                    <label>Has the subject sold in past 3 years</label>
                    @if(isset($features_subgrp))
                        @foreach($features_subgrp as $subgrp)
                            @if($subgrp->option_name=='Has the subject sold in past 3 years' && $subgrp->type=='checkbox' && $subgrp->multiselect_integer==0)
                                <div class="custom-control custom-radio" >
                                    <input type="radio" id="subject_sold{{$subgrp->name}}" @if(@$comparable_notes->subject_sold==$subgrp->id) checked @endif name="subject_sold" class="custom-control-input" value="{{$subgrp->id}}">
                                    <label class="custom-control-label" for="subject_sold{{$subgrp->name}}">{{$subgrp->name}}</label>
                                </div>
                            @endif
                        @endforeach
                    @endif
                </div>
                <div class="form-group col-md-3">
                    <label>Currently Listed</label>
                    @if(isset($features_subgrp))
                        @foreach($features_subgrp as $subgrp)
                            @if($subgrp->option_name=='Currently Listed' && $subgrp->type=='checkbox' && $subgrp->multiselect_integer==0)
                                <div class="custom-control custom-radio" >
                                    <input type="radio" id="currently_listed{{$subgrp->name}}" @if(@$comparable_notes->currently_listed==$subgrp->id) checked @endif name="currently_listed" class="custom-control-input" value="{{$subgrp->id}}">
                                    <label class="custom-control-label" for="currently_listed{{$subgrp->name}}">{{$subgrp->name}}</label>
                                </div>
                            @endif
                        @endforeach
                    @endif
                </div>
                <div class="form-group col-md-3">
                    <label>Exposure</label>
                    @if(isset($features_subgrp))
                        @foreach($features_subgrp as $subgrp)
                            @if($subgrp->option_name=='Exposure' && $subgrp->type=='checkbox' && $subgrp->multiselect_integer==0)
                                <div class="custom-control custom-radio" >
                                    <input type="radio" id="market_rent_required{{$subgrp->name}}" @if(@$comparable_notes->exposure==$subgrp->id) checked @endif name="exposure" class="custom-control-input" value="{{$subgrp->id}}">
                                    <label class="custom-control-label" for="market_rent_required{{$subgrp->name}}">{{$subgrp->name}}</label>
                                </div>
                            @endif
                        @endforeach
                    @endif
                </div>
                <div class="form-group col-md-12">
                    <label>Reconciliation</label>
                    <textarea type="text" class="form-control" name="reconciliation" id="reconciliation" rows="5" placeholder="Reconciliation">{{@$comparable_notes->reconciliation}}</textarea>

                </div>
                <div class="form-group col-md-12">
                    <label>Special Limitations</label>
                    <textarea type="text" class="form-control" name="special_limitations" id="special_limitations" rows="5" placeholder="Special Limitations">{{@$comparable_notes->special_limitations}}</textarea>
                </div>
                <div class="form-group col-md-12">
                    <label>Statement of limiting conditions</label>
                    <textarea type="text" class="form-control" name="statement_of_living_conditions" id="statement_of_living_conditions" rows="5" placeholder="Special Limitations">{{@$comparable_notes->statement_limiting_conditions}}</textarea>
                </div>
                <div class="form-group col-md-12">
                <label>Additional Commentary and Comparables</label>
              <textarea type="text" class="form-control" name="additional_commentary" id="additional_commentary" rows="3" placeholder="Additional Commentary and Comparables">{{@$comparable_notes->additional_commentary_comparables}}</textarea>
                </div>
                <div class="form-group col-md-12">
                 <label>Sale History of Subject Property</label>
                    <textarea type="text" class="form-control" name="sales_property_history" id="sales_property_history" rows="5" placeholder="Sale History of Subject Property">{{@$comparable_notes->sale_history_subject_property}}</textarea>
                </div>

                {{-- Pagination for Features --}}
                @if(isset($features_subgrp) && method_exists($features_subgrp, 'links'))
                    <div class="form-group col-md-12">
                        <div class="d-flex justify-content-center mt-3 mb-3">
                            {{ $features_subgrp->links() }}
                        </div>
                        <p class="text-muted text-center" style="font-size: 12px;">
                            <i class="simple-icon-info mr-1"></i>
                            Showing {{ $features_subgrp->firstItem() }} to {{ $features_subgrp->lastItem() }} of {{ $features_subgrp->total() }} features
                        </p>
                    </div>
                @endif

                <div class="form-group col-md-12">
                    <label>Conclusions</label>
                    <textarea type="text" class="form-control" name="conclusions" id="conclusions" rows="5" placeholder="Conclusions">{{@$comparable_notes->conclusions}}</textarea>
                    <input type="hidden" name="valuation_id" value="{{$valuation->id}}">
                </div>

            </div>
        </div>
        <button type="submit" class="btn btn-primary mb-0 float-right" >SAVE</button>

        {!! Form::close() !!}
    </div>
    <a href="/valuations/{{$valuation->id}}/modify/comparable/land" type="submit" class="btn btn-primary mt-5">
        {{ __( 'Previous') }}
    </a>
    <a href="/valuations/{{$valuation->id}}/modify/media" type="submit" class="btn btn-success mt-5">
        {{ __( 'Save & Next') }}
    </a>

    {!! Form::close() !!}



@stop

@section('scripts')
    <script>
        $( document ).ready(function() {
            $(".number").on("focusout", function(){

            $(this).val($(this).val().replace(/(\d)(?=(\d\d\d)+(?!\d))/g, "$1,"));
        });
            $('body').addClass('sub-hidden');
           // $("#gross").val(localStorage.getItem("building_cost"));
            calculateComparables();
            // Calculate averages on page load
            setTimeout(function() {
                calculateAverageAdjustedValues();
                calculateAdjustedAveragePrice();
            }, 100);
        });
        $('#accessed_per_sq_val,#building_cost,td').on('change', function(){

            calculateComparables();
        });

        var land_value_totsl=0;
        $(".land_net_area").each(function(){
            if(($(this).val()))
            {

                land_value_totsl+=parseFloat($(this).val().replace(/[^0-9\.-]/g, ''));

            }
        });
        $(".sitearea").val(land_value_totsl);
        var ptce=0;
        var perc=0;
        var newptce=0;
        $(".land_net_area").each(function(){
            if(($(this).val()))
            {
                perc = (($(this).val())/$(".sitearea").val())*100;

                $(".rqsft").each(function(){
                    if(($(this).val()))
                    {

                        ptce+= ((parseFloat(perc))*$(this).val())/100;

                    }
                });
            }

        });
        $(".tperc").val(ptce);


        var rq_sft=0;
        $(".rqsft").each(function(){
            if(($(this).val()))
            {
                rq_sft+=parseFloat($(this).val().replace(/[^0-9\.-]/g, ''));
            }
        });
        $(".rqstf").val(rq_sft);

function calculateComparables() {
    var site_area                 = $('#site_area').val().replace(/[^0-9\.-]/g, '');
    var accessed_per_sq_val       = $('#accessed_per_sq_val').val().replace(/[^0-9\.-]/g, '');
    var gross                     = $('#gross').val().replace(/[^0-9\.-]/g, '');
    var building_cost             = $('#building_cost').val().replace(/[^0-9\.-]/g, '');


    var i;
    for (i = 1; i < 5; i++) {
        if($('#site_area_comparable'+i).val()!='')
        {
            var val1 = $('#site_area_comparable'+i).val().replace(/[^0-9\.-]/g, '');
            $('#site_area_cal_val_comparable'+i).val(((site_area - val1)*accessed_per_sq_val).toLocaleString());
        }
    }

    var j;
    for (j = 1; j < 5; j++) {
        if ($('#living_area_comparable' + j).val() != '') {
            var living_area_val = ($('#living_area_comparable' + j).val().replace(/[^0-9\.-]/g, ''));
            var calculated_gross_living_area = (gross - living_area_val) * building_cost;
            $('#calculated_gross_living_area_comparable' + j).val(calculated_gross_living_area.toLocaleString());
        }
    }

    var k;
    for (k = 1; k < 5; k++) {
        calculated_gross_living_area_comparable    =  $('#calculated_gross_living_area_comparable'+k).val() ? $('#calculated_gross_living_area_comparable'+k).val().replace(/[^0-9\.-]/g, '') : 0;

        site_area_cal_val_comparable          =  $('#site_area_cal_val_comparable'+k).val() ? $('#site_area_cal_val_comparable'+k).val().replace(/[^0-9\.-]/g, '')  : 0;
        age_comparable                        =  $('#age_comparable'+k).val() ? $('#age_comparable'+k).val().replace(/[^0-9\.-]/g, '') : 0;
        comparable_sale_price                 =  $('#sale_price_comparable'+k).val().replace(/[^0-9\.-]/g, '');
        gross_net                             = parseInt(calculated_gross_living_area_comparable)+parseInt(site_area_cal_val_comparable)+parseInt(age_comparable);
        val                                  = (Math.ceil(((gross_net/parseInt(comparable_sale_price))*100).toFixed(2)));
        if(isNaN(val) || val < 0 || val > 600)
        {
            val =0
        }
        // alert(val);
        $('#adjustment_gross_net_comparable' +k).val(val+'%');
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
        //$('#adjustment_gross_net_first_comparable' + k).val((Math.ceil((100-adjustment_gross_net_comparable).toFixed(2)))+'%');

    }

    var m;
    for (m = 1; m < 5; m++) {
        distance_from_subject_comparable        =  $('#distance_from_subject_comparable'+m).val() ? $('#distance_from_subject_comparable'+m).val().replace(/[^0-9\.-]/g, '') : 0;
        date_of_agreement_comparable            =  $('#date_of_agreement_comparable'+m).val()?$('#date_of_agreement_comparable'+m).val().replace(/[^0-9\.-]/g, '') : 0;
        date_of_sale_comparable                 =  $('#date_of_sale_comparable'+m).val() ? $('#date_of_sale_comparable'+m).val().replace(/[^0-9\.-]/g, ''):0 ;
        sale_price_second_comparable            =  $('#sale_price_second_comparable'+m).val()? $('#sale_price_second_comparable'+m).val().replace(/[^0-9\.-]/g, '') : 0;
        source_comparable                       =  $('#source_comparable'+m).val() ? $('#source_comparable'+m).val().replace(/[^0-9\.-]/g, '') : 0;
        type_comparable                         =  $('#type_comparable'+m).val() ? $('#type_comparable'+m).val().replace(/[^0-9\.-]/g, '') : 0;
        location_comparable                     =  $('#location_comparable'+m).val()? $('#location_comparable'+m).val().replace(/[^\d]/, '') : 0;
        site_area_cal_val_comparable            =  $('#site_area_cal_val_comparable'+m).val() ? $('#site_area_cal_val_comparable'+m).val().replace(/[^0-9\.-]/g, '') : 0;
        building_type_comparable                =  $('#building_type_comparable'+m).val() ? $('#building_type_comparable'+m).val().replace(/[^0-9\.-]/g, '') : 0;
        design_style_comparable                 =  $('#design_style_comparable'+m).val() ? $('#design_style_comparable'+m).val().replace(/[^0-9\.-]/g, '') : 0;
        age_comparable                          =  $('#age_comparable'+m).val() ? $('#age_comparable'+m).val().replace(/[^0-9\.-]/g, '') : 0;
        calculated_gross_living_area_comparable =  $('#calculated_gross_living_area_comparable'+m)? $('#calculated_gross_living_area_comparable'+m).val().replace(/[^0-9\.-]/g, '') : 0;
        bedroom_total_comparable                =  $('#bedroom_total_comparable'+m).val() ? $('#bedroom_total_comparable'+m).val().replace(/[^0-9\.-]/g, '') : 0;
        bathroom_total_comparable               =  $('#bathroom_total_comparable'+m).val() ? $('#bathroom_total_comparable'+m).val().replace(/[^0-9\.-]/g, '') : 0;
        improvement_comparable                  =  $('#improvement_comparable'+m).val() ? $('#improvement_comparable'+m).val().replace(/[^0-9\.-]/g, '') : 0;
        sale_price_comparable                   =  $('#sale_price_comparable'+m).val() ? $('#sale_price_comparable'+m).val().replace(/[^0-9\.-]/g, '') :0;

        // console.log(parseInt(distance_from_subject_comparable)+parseInt(date_of_sale_comparable)+parseInt(sale_price_second_comparable)+parseInt(source_comparable)+parseInt(type_comparable)+parseInt(location_comparable)+parseInt(site_area_cal_val_comparable)+parseInt(building_type_comparable)+parseInt(design_style_comparable)+parseInt(age_comparable)+parseInt(calculated_gross_living_area_comparable)+parseInt(bedroom_total_comparable)+parseInt(bathroom_total_comparable)+parseInt(improvement_comparable)+parseInt(sale_price_comparable))

        adjusted_values_comparable              =  parseFloat(distance_from_subject_comparable)+parseFloat(date_of_agreement_comparable)+parseFloat(date_of_sale_comparable)+parseFloat(sale_price_second_comparable)+parseFloat(source_comparable)+parseFloat(type_comparable)+parseFloat(site_area_cal_val_comparable)+parseFloat(building_type_comparable)+parseFloat(design_style_comparable)+parseFloat(age_comparable)+parseFloat(calculated_gross_living_area_comparable)+parseFloat(bedroom_total_comparable)+parseFloat(bathroom_total_comparable)+parseFloat(improvement_comparable)+parseFloat(sale_price_comparable);
        // adjusted_values_comparable              =  parseFloat(sale_price_second_comparable)+parseFloat(site_area_cal_val_comparable)+parseFloat(calculated_gross_living_area_comparable)+parseFloat(improvement_comparable)+parseFloat(sale_price_comparable);

        $('#adjusted_values_comparable' + m).val('$' + adjusted_values_comparable.toLocaleString());
    }

    // Calculate average of adjusted values
    calculateAverageAdjustedValues();

    // Calculate adjusted average of adjust prices (only if adjust prices exist, don't overwrite manual entries)
    calculateAdjustedAveragePrice();

}

function calculateAverageAdjustedValues() {
    var total = 0;
    var count = 0;
    var average = 0;

    // Calculate average of adjusted values for comparables 1, 2, 3, and 4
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
        $('#average_adjusted_values').val('$' + average.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}));
    } else {
        $('#average_adjusted_values').val('');
    }
}

function calculateAdjustedAveragePrice() {
    var total = 0;
    var count = 0;
    var average = 0;

    // Calculate average of adjust prices for comparables 1, 2, 3, and 4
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
        $('#adjusted_average_price').val('$' + average.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2}));
    } else {
        $('#adjusted_average_price').val('');
    }
}

// Recalculate average when adjusted values change
$('.calculated-row').on('change blur input keyup paste focusout', function(){
    if ($(this).attr('id') && $(this).attr('id').includes('adjusted_values_comparable')) {
        calculateAverageAdjustedValues();
    }
    if ($(this).attr('id') && $(this).attr('id').includes('adjust_price_comparable')) {
        calculateAdjustedAveragePrice();
    }
});

// Specific event listeners for adjust price fields to ensure manual entry triggers calculation
$('#adjust_price_comparable1, #adjust_price_comparable2, #adjust_price_comparable3, #adjust_price_comparable4').on('change blur input keyup paste focusout', function(){
    calculateAdjustedAveragePrice();
});

    </script>


@stop
