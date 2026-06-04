<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
    <title></title>
    <style>
        @page {
            margin-top: 0.2in;
            margin-left: 0.1in;
            margin-right: 0.1in;
            margin-bottom: 0;
            padding: 0;
        }

        html,body{
            /* height:297mm; */
            width:100%;
            font-size: 10px;
        }
        .title{
            font-size: 16px;
            text-align: center;
            font-weight: bold;
        }
        .caption{
            font-size: 12px;
            margin-bottom: 4px;
            height: 16px;
        }
        .caption_no{
            width: 100px;
        }
        .caption span{
            vertical-align: bottom;
            display: inline-block;
        }
        .content {
            font-size: 10px;
            border-spacing: 0;
        }

        .text-left {
            text-align: left;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }

        h5 {
            text-align: center;
        }
        /* .table-content {
            width: 500px;
        }
    */
        .content-title-td {
            /* background: grey; */
            width: 20px;
            background: #c9c9c9;
        }

        .content-title {
            position: absolute;
            transform: rotate(-90deg);
            -webkit-transform: rotate(-90deg);
            -moz-transform:rotate(-90deg);
            -ms-transform:rotate(-90deg);
            -o-transform:rotate(-90deg);
            transform-origin: 50%;
            /* position: absolute; */
            transform: rotate(270turn);

            /*!* left: -16mm;   *!*/
            white-space: nowrap;
            /*writing-mode: vertical-lr;*/
            /*transform: rotate(-90deg);*/
        }
        .title-client{
            left:-4px;
            top: 88px;
        }
        .title-12{
            left:388px;
            top: 88px;
        }
        .title-subject{
            left:-8px;
            top: 320px;
        }
        .title-neighbourhood{
            left:-30px;
            top: 640px;
        }
        .title-site{
            left:0px;
            top: 960px;
        }
        .table-content{
            padding: 2px;
            vertical-align: top;
        }
        .content tr{
            width: 600px;

        }
        .client_head{
            width: 60px;
            display: inline-block;
        }
        .client_name{
            width: 298px;
            display: inline-block;
        }
        .appraiser_name{
            width: 298px;
            display: inline-block;
        }
        .client_attention{
            width: 298px;
            display: inline-block;
        }
        .appraiser_company{
            width: 298px;
            display: inline-block;
        }
        .client_address{
            width: 298px;
            display: inline-block;
        }
        .client_city{
            width: 298px;
            display: inline-block;
        }
        .client_region{
            width: 158px;
            display: inline-block;
        }
        .client_country{
            width: 76px;
            display: inline-block;
        }
        .client_phone{
            width: 120px;
            display: inline-block;
        }
        .client_email{
            width: 130px;
            display: inline-block;
        }
        .subject_header{
            width: 160px;
            display: inline-block;
        }
        .subject > div > span.underline{
            display: inline-block;
            vertical-align: bottom;
        }
        .application_name{
            width: 600px;
        }
        .property_address{
            width: 292px;
        }
        .latitude{
            width: 90px;
        }
        .longitude{
            width: 90px;
        }
        .city{
            width: 286px;
        }
        .sub_region{
            width: 120px;
        }
        .sub_country{
            width: 88px;
        }
        .legal_description{
            width: 282px;
        }
        .sub_block{
            width: 130px;
        }
        .sub_parcel{
            width: 94px;
        }
        .sub_title_reference{
            width: 160px;
        }
        .sub_volume{
            width: 160px;
        }
        .sub_flio{
            width: 170px;
        }
        .sub_configuration{
            width: 240px;
        }
        .land_tax{
            width: 146px;
        }
        .assessment{
            width: 65px;
        }
        .purpose_appraisal{
            width: 300px;
        }
        .maintenance_fee{
            width: 30px;
        }
        .intended_appraised{
            width: 318px;
            margin-left: 16px;
        }
        .intended_users{
            width: 594px;
        }
        .requested_by{
            width: 460px;
        }
        .report_completed_on{
            width: 230px;
        }
        .effective_date{
            width: 230px;
        }
        .subject_property{
            width: 400px;
        }
        .nature_district{
            width:52px;
            display: inline-block;
            vertical-align: bottom;
        }
        .nature_district2{
            width:68px;
            display: inline-block;
            vertical-align: bottom;
        }
        .neighbour_head1{
            width: 100px;
            display: inline-block;
            font-size: 9px;
        }
        .neighbour_content1_1{
            width: 64px;
        }
        .neighbour_content1_2{
            width: 60px;
        }
        .neighbour_content1_3{
            width: 68px;
        }
        .neighbour_content1_4{
            width: 76px;
        }
        .neighbour_head2{
            width: 80px;
            display: inline-block;
        }
        .neighbour_head22{
            width: 110px;
            display: inline-block;
        }
        .site_head1{
            width: 100px;
            display: inline-block;
        }
        .site_head2{
            width: 66px;
            display: inline-block;
            vertical-align: middle;
        }
        .site_content2_1 {
            width: 70px;
        }
        .site_content2_2 {
            width: 80px;
        }
        .site_content2_3 {
            width: 80px;
        }
        .site_content2_4 {
            width: 86px;
        }
        .site_content2_5 {
            width: 48px;
        }
        .site_content3_1 {
            width: 50px;
        }
        .site_content3_2 {
            width: 54px;
        }
        .site_content3_3 {
            width: 44px;
        }
        .site_content3_4 {
            width: 64px;
        }
        .site_area_rect{
            border: solid 1px gray;
            background: #c9c9c9;
            padding: 2px;
            display: inline-block;
        }
        .input-text{
            border: solid 1px;
            width: 120px;
            display: inline-block;
            vertical-align: bottom;
        }
        .comments{
            width: 230px;
        }
        .attach-checklist .check-item:first-child{
            width: 98px;
            display: inline-block;
        }
        .attach-checklist > span:nth-child(2) > span{
            width: 184px;
            display: inline-block;
        }
        .attach-checklist > span:nth-child(3) > span{
            width: 132px;
            display: inline-block;
        }
        .attach-checklist > span:nth-child(4) > span{
            width: 100px;
            display: inline-block;
        }
        .attach-checklist > span:nth-child(5) > span{
            width: 100px;
            display: inline-block;
        }
        .site_rect{
            border: solid 1px black;
            display: inline-block;
            width: 120px;
        }
        .sub_source{
            width: 280px;
            display: inline-block;
        }
        .confirm-zoning{
            width: 180px;
            display: inline-block;
        }
        .easements, .site_utilities, .site_features, .site_electrical, .site_driveway, .site_surface, .site_parking, .site_landscaping, .site_curb{
            width: 40px;
            display: inline-block;
        }
        p {
            margin-top: 2px;
            margin-bottom: 2px;
        }
        .vertical-top {
            vertical-align: top !important;
        }
        .vertical-middle{
            vertical-align: middle !important;
        }
        .vertical-bottom{
            vertical-align: bottom !important;
        }
        .underline{
            border-bottom: dashed 1px;
        }
        .check-row{
            height: 18px;
        }
        .check-row span{
            vertical-align: middle !important;
        }
        .check-row input{
            margin: 0;
            padding: 0;
            vertical-align: middle;
        }
        .mt-2{
            margin-top: 8px;
        }
        .mb-1{
            margin-bottom: 4px;
        }
        .mb-2{
            margin-bottom: 2px;
        }
        .pl-2{
            padding-left: 2px;
        }
        .pl-4{
            padding-left: 4px;
        }
        .pr-2{
            padding-right: 2px;
        }
        .pr-4{
            padding-right: 4px;
        }
        .pb-1{
            padding-bottom: 2px;
        }
        .py-1{
            padding: 2px 0;
        }
        .py-2{
            padding: 8px 0;
        }
        .my-2{
            margin: 8px 0;
        }
        .w-full{
            width: 100%;
            display: inline-block;
        }
        .fw-b{
            font-weight: bold;
        }
        .d-inline-block{
            display: inline-block;
        }
    </style>
</head>

<body>
<!-- <h1></h1>
    <label class="content"></label> -->
<div class="title mb-2"><span>RESIDENTIAL FULL APPRAISAL REPORT</span></div>

<div class="caption">
    <span style="width: 120px;"> Valuation ID #. </span>
    <span class="underline" style="width: 240px;">{{$valuation->id}}</span>
    <span style="width: 120px;"></span>
    {{--    <span style="width: 50px;"></span>--}}
    {{--    <span class="underline pl-4 caption_no"></span>--}}
    {{--    <span style="width: 50px;"></span>--}}
    {{--    <span class="underline pl-4 caption_no"></span>--}}
</div>

<div class="content-title title-client">CLIENT</div>
<div class="content-title title-12">APPRAISER</div>
<div class="content-title title-subject">SUBJECT</div>
<div class="content-title title-neighbourhood">NEIGHBOURHOOD</div>
<div class="content-title title-site">SITE</div>

<table class="content" border="0.1">
    <tr>
        <td class="content-title-td">
        </td>
        <td class="table-content" style="width: 368px">
            <div class="py-1">
                <span class="client_head">CLIENT:</span>
                <span class="underline client_name">{{@$clients[0]->client_first_name}} {{@$clients[0]->client_last_name}}</span>
            </div>
            <div class="py-1">
                <span class="client_head">ATTENTION:</span>
                <span class="underline client_attention"></span>
            </div>
            <div class="py-1">
                <span class="client_head">ADDRESS:</span>
                <span class="underline client_address">{{@$clients[0]->client_address}}</span>
            </div>
            <div class="py-1">
                <span class="client_head">CITY:</span>
                <span class="underline client_city">{{@$clients[0]->client_city}}</span>
            </div>
            <div class="py-1">

                <span class="d-inline-block pl-4 pr-2">COUNTRY: </span>
                <span class="underline client_country">{{@$clients[0]->client_country}}</span>
                <span class="client_head">PARISH: </span>
                <span class="underline client_region">{{@$clients[0]->client_parish}}</span>
            </div>
            <div class="py-1">
                <span class="client_head">PHONE: </span>
                <span class="underline client_phone">{{@$clients[0]->client_phone}}</span>
                <span class="d-inline-block pl-4 pr-2">EMAIL: </span>
                <span class="underline client_email">{{@$clients[0]->client_email}}</span>
            </div>
        </td>
        <td class="content-title-td">
        </td>
        <td class="table-content" style="width: 368px">
            <div class="py-1">
                <span class="client_head">APPRAISER:</span>
                <span class="underline appraiser_name">{{@$appraise[0]->appraiser_first_name}}  {{@$appraise[0]->appraiser_last_name}} </span>
            </div>
            <div class="py-1">
                <span class="client_head">COMPANY:</span>
                <span class="underline appraiser_company">{{@$appraise[0]->appraiser_company_name}}</span>
            </div>
            <div class="py-1">
                <span class="client_head">ADDRESS:</span>
                <span class="underline client_address">{{@$appraise[0]->appraiser_address}}</span>
            </div>
            <div class="py-1">
                <span class="client_head">CITY:</span>
                <span class="underline client_city">{{@$appraise[0]->appraiser_city}}</span>
            </div>
            <div class="py-1">

                <span class="d-inline-block pl-4 pr-2">COUNTRY: </span>
                <span class="underline client_country">{{@$appraise[0]->appraiser_country}}</span>
                <span class="client_head">PARISH: </span>
                <span class="underline client_region">{{@$appraise[0]->appraiser_parish}}</span>
            </div>
            <div class="py-1">
                <span class="client_head">PHONE: </span>
                <span class="underline client_phone">{{@$appraise[0]->appraiser_phone}}</span>
                <span class="d-inline-block pl-4 pr-2">EMAIL: </span>
                <span class="underline client_email">{{@$appraise[0]->appraiser_email}}</span>
            </div>
        </td>
    </tr>
    <tr>
        <td class="content-title-td">
        </td>
        <td class="table-content subject" style="height: 280px;" colspan="3">
            <div class="py-1">
                <span class="subject_header">APPLICANTS NAME:</span>
                <span class="underline application_name">{{@$applicant[0]->applicant_first_name}}  {{@$applicant[0]->applicant_last_name}}</span>
            </div>
            <div class="py-1">
                <span class="subject_header">PROPERTY ADDRESS:</span>
                <span class="underline property_address">{{@$property->property_apartment_no}} </span>
                <span class="pl-4 pr-2">LATITUDE:</span>
                <span class="underline latitude">{{@$property->property_latitude}}</span>
                <span class="pl-4 pr-2">LONGITUDE:</span>
                <span class="underline longitude">{{@$property->property_longitude}}</span>
            </div>
            <div class="py-1">
                <span class="subject_header">CITY:</span>
                <span class="underline city">{{@$property->property_city}}</span>
                <span class="pl-4 pr-2">PARISH:</span>
                <span class="underline sub_region">{{@$property->property_parish}}</span>
                <span class="pl-4 pr-2">COUNTRY:</span>
                <span class="underline sub_country">{{@$property->property_county}}</span>
            </div>
            <div class="py-1">
                <span class="subject_header">LEGAL DESCRIPTION:</span>
                <span class="underline legal_description">{{$valuation->legal_decription}}</span>
                <span class="pl-4 pr-2">BLOCK:</span>
                <span class="underline sub_block">{{@$property->property_block_no}}</span>
                <span class="pl-4 pr-2">PARCEL:</span>
                <span class="underline sub_parcel">{{@$property->property_parcel}}</span>
            </div>
            <div class="check-row">
                <span class="subject_header">TITLE REFERENCE: </span>
                <span class="underline sub_title_reference">{{$valuation->title_reference}}</span>
                <span style="margin-left: 16px">IS THERE A CAVEAT ON THE PROPERTY TITLE: </span>
                <span>
                    <input type="checkbox" @if(@$property->caveat_property_title=='no') checked @endif>
                    <span class="check-item" >No</span>
                </span>
                <span>
                    <input type="checkbox" @if(@$property->caveat_property_title=='yes') checked @endif>
                    <span class="check-item">Yes</span>
                </span>
                <span>
                    <input type="checkbox">
                    <span class="check-item">Unknown</span>
                </span>
            </div>
            <div>
                <span class="subject_header vertical-middle">VOLUME: </span>
                <span class="underline sub_volume">{{@$property->property_volume}}</span>
                <span> FOLIO: </span>
                <span class="underline sub_flio">{{@$property->property_folio}}</span>
                <span> LAND TAX #: </span>
                <span class="underline land_tax"></span>
            </div>
            <div class="py-1">
                <span style="width: 110px; display: inline-block" class="vertical-middle">ASSESSMENT: </span>
                <span>Land $ </span>
                <span class="underline assessment"></span>
                <span>Imps $ </span>
                <span class="underline assessment"></span>
                <span>Total $ </span>
                <span class="underline assessment"></span>
                <span>Assessment Date: </span>
                <span class="underline assessment"></span>
                <span>Taxes $: </span>
                <span class="underline assessment"></span>
                <span>Year </span>
                <span class="underline assessment"></span>
            </div>
            <div class="py-1 check-row">
                <span class="subject_header">PURPOSE OF APPRAISAL:</span>
                @if(isset($features_subgrp))
                    @foreach($features_subgrp as $subgrp)
                        @if($subgrp->option_name=='Purpose of Appraisel' && $subgrp->type=='checkbox' )
                            @php
                                $selected ='';
                            @endphp
                            @if(@$property->purpose_of_appraisal!='')
                                @for($i=0;$i<count(@$property->purpose_of_appraisal);$i++)
                                    @php
                                        if(@$property->purpose_of_appraisal[$i]->id==$subgrp->id)
                                        {
                                        $selected = 'checked';
                                        break;
                                        }
                                    @endphp
                                @endfor
                            @endif
                            <span>
                    <input type="checkbox" {{$selected}}>
                    <span class="check-item"> {{$subgrp->name}} </span>
                       </span>

                        @endif
                    @endforeach
                @endif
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
                <span class="underline purpose_appraisal vertical-bottom" style="">{{@$others_value}}</span>
            </div>
            <div class="py-1 check-row">
                <span class="subject_header">PROPERTY RIGHTS APPRAISED:</span>
                @if(isset($features_subgrp))
                    @foreach($features_subgrp as $subgrp)
                        @if($subgrp->option_name=='Property Right Appraisal' && $subgrp->type=='checkbox' )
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
                            <span>
                    <input type="checkbox" {{$selected}}>
                    <span class="check-item">{{$subgrp->name}}</span>
                </span>
                        @endif
                    @endforeach
                @endif
                <span style="margin-left: 4px; vertical-align: middle"> Maintenance Fee $ </span>
                <span class="underline maintenance_fee" style="vertical-align: middle">_</span>
                <span>
                    <input type="checkbox">
                    <span class="check-item">See Comments</span>
                </span>
            </div>
            <div class="py-1 check-row">
                <span class="subject_header">INTENDED USE OF APPRAISED:</span>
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
                            <span>
                    <input type="checkbox" {{$selected}}>
                    <span class="check-item">{{$subgrp->name}}</span>
                </span>
                        @endif
                    @endforeach
                @endif
                <span class="underline intended_appraised vertical-bottom">_</span>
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
            <div class="vertical-bottom">
                <span class="subject_header vertical-bottom">INTENTED USERS (by name or type):</span>
                <span class="underline intended_users vertical-bottom">{{@$intended_others_value}}</span>
            </div>
            <div class="py-1 check-row">
                <span class="subject_header">REQUESTED BY:</span>
                @if(isset($features_subgrp))
                    @foreach($features_subgrp as $requested_by)
                        @if($requested_by->option_name=='Requested By' && $requested_by->type=='checkbox')
                            <span>
                    <input type="checkbox" value="{{$requested_by->id}}" @if(@$property->requested_by->id==$requested_by->id) checked @endif>
                    <span class="check-item">{{$requested_by->name}}</span>
                </span>
                        @endif
                    @endforeach
                @endif
                <span class="underline requested_by">{{@$property->requested_by->clients_above??'_'}}</span>
            </div>
            <div class="py-1 check-row">
                <span>THIS APPRAISAL REPORT REPRESENTS THE MARKET VALUE: (if not current, see comments)</span>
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
                            <span>
                    <input type="checkbox" value="{{$requested_by->id}}" {{$selected}}>
                    <span class="check-item">{{$requested_by->name}}</span>
                </span>
                        @endif
                    @endforeach
                @endif
            </div>
            <div class="check-row">
                <span>
                    <input type="checkbox">
                    <span class="check-item">Updated of original report completed on</span>
                </span>
                <span class="underline report_completed_on">_</span>
                <span>with an effective date of </span>
                <span class="underline effective_date">_</span>
            </div>
            <div class="check-row">
                <span>IS THE SUBJECT A PRACTIONAL INTEREST, PHYSICAL SEGMENT OR PARTIAL HOLDING? </span>
                <span>
                    <input type="checkbox" @if(@$property->subject_of_interest=='no') checked @endif>
                    <span class="check-item">No</span>
                </span>
                <span>
                    <input type="checkbox" @if(@$property->subject_of_interest=='yes') checked @endif>
                    <span class="check-item">Yes</span>
                </span>
                <span> if Yes, see comments</span>
            </div>
            <div class="py-1">
                <span style="margin-right: 16px">EXISTING USE: </span>
                <span class="input-text"> @if(isset($category))
                        @foreach($category as $cat)
                            @if(@$valuation->existing_use==$cat->id) {{$cat->name}} @endif

                        @endforeach
                    @endif
                       </span>
                <span style="margin-left: 16px">Comments: </span>
                <span class="underline comments"></span>
                <span style="margin-left: 16px">Occupied By: </span>
                <span class="input-text">{{$valuation->occupied_by}}</span>
            </div>
            <div class="py-1 check-row">
                <span>HIGHEST AND BEST USE OF SUBJECT PROPERTY: </span>
                @if(isset($features_subgrp))
                    @foreach($features_subgrp as $subject_property_use)
                        @if($subject_property_use->option_name=='Highest and best use of subject property' && $subject_property_use->type=='checkbox')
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
                            <span>
                    <input type="checkbox" {{$selected}}>
                    <span class="check-item"> {{$subject_property_use->name}} </span>
                </span>

                        @endif
                    @endforeach
                @endif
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
                <span class="underline subject_property">{{$highest_and_best_use_property_value??'_'}}</span>
            </div>
            <span> Note: If hightest and best use is not the existing use, or not the use mentioned in the report, see addtional comments.</span>
        </td>
    </tr>
    <tr style="font-size: 9px">
        <td class="content-title-td">
        </td>
        <td class="table-content neighbour" colspan="3" style="height: 100px;">
            <div style="margin-top: 44px">
                <span style="display: inline-block; width: 480px;">
                    <div class="py-1 check-row">
                        <span class="neighbour_head1">NATURE OF DISTRICT:</span>
                        @if(isset($features_subgrp))
                            @php $k=0; @endphp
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
                                    @php $k++ @endphp
                                    <span class="d-inline-block neighbour_content1_{{$k}}">
                                        <input type="checkbox" {{$selected}}>
                                        <span class="check-item"> {{$subgrp->name}} </span>
                                    </span>
                                @endif
                            @endforeach
                        @endif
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
                        <span class="underline nature_district">{{@$nature_of_district_value}}</span>
                    </div>
                     <div class="py-1 check-row">
                        <span class="neighbour_head1">TREND OF DISTRICT:</span>
                         @if(isset($features_subgrp))
                             @php $k=0; @endphp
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
                                     @php $k++ @endphp
                                     <span class="d-inline-block neighbour_content1_{{$k}}">
                                        <input type="checkbox" {{$selected}}>
                                        <span class="check-item"> {{$subgrp->name}} </span>
                                    </span>
                                 @endif
                             @endforeach
                         @endif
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

                         <span class="underline nature_district">{{@$trend_of_district_value}}</span>
                    </div>
                     <div class="check-row">
                        <span class="neighbour_head1">BUILT-UP:</span>
                         @if(isset($features_subgrp))
                             @php $k=0; @endphp
                             @foreach($features_subgrp as $built_up)
                                 @if($built_up->option_name=='Built Up' && $built_up->type=='checkbox')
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
                                     @php $k++ @endphp
                                     <span class="d-inline-block neighbour_content1_{{$k}}">
                                        <input type="checkbox" {{$selected}}>
                                        <span class="check-item"> {{$built_up->name}} </span>
                                    </span>
                                 @endif
                             @endforeach
                         @endif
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
                         <span class="underline nature_district2">{{@$built_up_value}}</span>
                    </div>
                    <div class="check-row">
                        <span class="neighbour_head1">CONFORMITY Age:</span>
                        @if(isset($features_subgrp))
                            @php $k=0; @endphp
                            @foreach($features_subgrp as $age)
                                @if($age->option_name=='Age' && $age->type=='checkbox' )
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
                                    @php $k++ @endphp
                                    <span class="d-inline-block neighbour_content1_{{$k}}">
                                        <input type="checkbox" {{$selected}}>
                                        <span class="check-item"> {{$age->name}} </span>
                                    </span>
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
                        <span class="underline nature_district2">{{@$confirmity_age_value}}</span>
                    </div>
                    <div class="check-row">
                        <span class="neighbour_head1">Condition:</span>
                        @if(isset($features_subgrp))
                            @php $k=0; @endphp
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
                                    @php $k++ @endphp
                                    <span class="d-inline-block neighbour_content1_{{$k}}">
                                        <input type="checkbox" {{$selected}}>
                                        <span class="check-item"> {{$condition->name}} </span>
                                    </span>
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
                        <span class="underline nature_district2">{{@$confirmity_condition_value}}</span>
                    </div>
                    <div class="check-row">
                        <span class="neighbour_head1">Size:</span>
                        @if(isset($features_subgrp))
                            @php $k=0; @endphp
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
                                    @php $k++ @endphp
                                    <span class="d-inline-block neighbour_content1_{{$k}}">
                                        <input type="checkbox" {{$selected}}>
                                        <span class="check-item"> {{$size->name}} </span>
                                    </span>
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
                        <span class="underline nature_district2">{{@$confirmity_size_value}}</span>
                    </div>
                    <div class="check-row">
                        <span class="py-1 neighbour_head1">LAND USE CHANGE:</span>
                        @if(isset($features_subgrp))
                            @php $k=0; @endphp
                            @foreach($features_subgrp as $land_use_change)
                                @if($land_use_change->option_name=='Land Use Change' && $land_use_change->type=='checkbox' )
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
                                    @php $k++ @endphp
                                    <span class="d-inline-block neighbour_content1_{{$k}}">
                                        <input type="checkbox" {{$selected}}>
                                        <span class="check-item"> {{$land_use_change->name}} </span>
                                    </span>
                                @endif
                            @endforeach
                        @endif
                    </div>
                    <div class="py-1 check-row">
                        <span class="neighbour_head1">PRESENT LAND USE %:</span>
                        <span> 1 Family </span>
                        <span class="underline" style="width: 20px; display: inline-block; text-align: center">{{@$neighbourhood->present_land_of_use_1family??'_'}}</span><span>%</span>
                        <span> 2-4 Family </span>
                        <span class="underline" style="width: 20px; display: inline-block; text-align: center">{{@$neighbourhood->present_land_of_use_2family??'_'}}</span><span>%</span>
                        <span> Multi Family </span>
                        <span class="underline" style="width: 20px; display: inline-block; text-align: center">{{@$neighbourhood->present_land_of_use_multifamily??'_'}}</span><span>%</span>
                        <span>
                            <input type="checkbox">
                            <span class="check-item"> N/A </span>
                        </span>
                    </div>
                     <div class="py-1 check-row">
                        <span class="neighbour_head1">PREDOMINANT OCCUPANCY:</span>
                         @if(isset($features_subgrp))
                             @foreach($features_subgrp as $predominant_occupancy)
                                 @if($predominant_occupancy->option_name=='Predominant Occupancy' && $predominant_occupancy->type=='checkbox' )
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
                                     <span>
                            <input type="checkbox" {{$selected}}>
                            <span class="check-item"> {{$predominant_occupancy->name}} </span>
                        </span>
                                 @endif
                             @endforeach
                         @endif
                    </div>
                </span>
                <span style="position: absolute; display: inline-block; border-left: solid 1px; width: 320px; top: -44px; padding-left: 8px">
    <div class="py-1 check-row">
                        <span class="neighbour_head2">AGE RANGE OF PROPERTILES:</span>
                        <span class="underline" style="width: 20px; display: inline-block; text-align: center"> {{@$neighbourhood->property_age_range_from}} </span>
                        <span> to </span>
                        <span class="underline" style="width: 20px; display: inline-block; text-align: center"> {{@$neighbourhood->property_age_range_to}} </span>
                        <span> years(+-) </span>
                    </div>
<div class="py-1 check-row">
                        <span class="neighbour_head2">MARKET OVERVIEW Supply:</span>
    @if(isset($features_subgrp))
        @foreach($features_subgrp as $market_overview_supply)
            @if($market_overview_supply->option_name=='Market Overview Supply' && $market_overview_supply->type=='checkbox' )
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
                <span>
                            <input type="checkbox" {{$selected}}>
                            <span class="check-item"> {{$market_overview_supply->name}} </span>
                        </span>
            @endif
        @endforeach
    @endif
                    </div>
                     <div class="check-row">
                        <span class="neighbour_head2" style="text-align: right"> Demand: </span>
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
                                     <span>
                            <input type="checkbox" {{$selected}}>
                            <span class="check-item"> {{$market_overview_demand->name}} </span>
                        </span>
                                 @endif
                             @endforeach
                         @endif
                    </div>
                    <div class="check-row">
                        <span class="neighbour_head2">PRICE TRENDS: </span>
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
                                    <span>
                            <input type="checkbox" {{$selected}}>
                            <span class="check-item"> {{$price_trends->name}} </span>
                        </span>
                                @endif
                            @endforeach
                        @endif
                    </div>
                    <div class="py-1 check-row">
                        <span class="neighbour_head2">PRICE RANGE OF PROPERTIES:</span>
                        <span class="underline" style="width: 60px; display: inline-block;">  ${{@$neighbourhood->property_age_range_from}}</span>
                        <span> to </span>
                        <span class="underline" style="width: 60px; display: inline-block;"> $ {{@$neighbourhood->property_age_range_to}} </span>
                    </div>
                    <div class="py-1 check-row">
                        <span class="neighbour_head2">ADVERSE INFLUENCES: </span>
                         <span>
                            <input type="checkbox" @if(@$neighbourhood->adverser_influences=='no') checked @endif>
                            <span class="check-item"> No </span>
                        </span>
                        <span>
                            <input type="checkbox" @if(@$neighbourhood->adverser_influences=='yes') checked @endif>
                            <span class="check-item"> Yes </span>
                        </span>
                        <span> , see comments </span>
                    </div>
                    <div class="py-1 check-row">
                        <span class="neighbour_head2">DISTANCE TO: </span>
                        <span class="neighbour_head22">PrimaryElementary School: </span>
                        <span class="underline" style="width: 20px; display: inline-block;"> {{@$neighbourhood->distance_to->primary_school->value}} </span>
                        <span>{{@$neighbourhood->distance_to->primary_school->unit}} </span>

                    </div>
                    <div class="check-row">
                        <span class="neighbour_head2"></span>
                        <span class="neighbour_head22">Secondary School: </span>
                        <span class="underline" style="width: 20px; display: inline-block;"> {{@$neighbourhood->distance_to->secondary_school->value}} </span>
                        <span>  {{@$neighbourhood->distance_to->secondary_school->unit}}</span>
                    </div>
                    <div class="check-row">
                        <span class="neighbour_head2"></span>
                        <span class="neighbour_head22">Public Transportation: </span>
                        <span class="underline" style="width: 20px; display: inline-block;"> {{@$neighbourhood->distance_to->public_transportation->value}} </span>
                        <span> {{@$neighbourhood->distance_to->public_transportation->unit}} </span>

                    </div>
                    <div class="check-row">
                        <span class="neighbour_head2"></span>
                        <span class="neighbour_head22">Shopping Facilities: </span>
                        <span class="underline" style="width: 20px; display: inline-block;"> {{@$neighbourhood->distance_to->shopping_facilities->value}}</span>
                        <span> {{@$neighbourhood->distance_to->shopping_facilities->unit}} </span>

                    </div>
                </span>
            </div>
            <div style="border-top: solid 1px; margin-top: -24px">
                <p class="fw-b">

                </p>
                <p>
                    {{@$valuation->comment_neighbourhood}}
                </p>
                <span class="underline w-full" style="height: 16px; display: inline-block; vertical-align: bottom"></span>
                <div class="mt-1 check-row">
                    <span style="display: inline-block; width: 280px">Please provide an accurate rating of the neighbourhood:</span>
                    <span style="margin-left: 40px">
                        <input type="radio" @if(@$neighbourhood->neighbourhood_rating=="Excellent") checked @endif>
                        <span> Excellent </span>
                    </span>
                    <span style="margin-left: 40px">
                        <input type="radio" @if(@$neighbourhood->neighbourhood_rating=="Good") checked @endif>
                        <span class="check-item"> Good </span>
                    </span>
                    <span style="margin-left: 40px">
                        <input type="radio" @if(@$neighbourhood->neighbourhood_rating=="Average") checked @endif>
                        <span class="check-item"> Average </span>
                    </span>
                    <span style="margin-left: 40px">
                        <input type="radio" @if(@$neighbourhood->neighbourhood_rating=="Fair") checked @endif>
                        <span class="check-item"> Fair </span>
                    </span>
                    <span style="margin-left: 40px">
                        <input type="radio" @if(@$neighbourhood->neighbourhood_rating=="Poor") checked @endif>
                        <span class="check-item"> Poor </span>
                    </span>
                </div>
            </div>
        </td>
    </tr>
    <tr style="font-size: 9px">
        <td class="content-title-td">
        </td>
        <td class="table-content" colspan="3" style="height: 300px;">
            <div style="margin-top: 44px">
                <span style="display: inline-block; width: 330px">
                    <div class="check-row">
                        <span class="site_head1">SITE DIMENTSIONS: </span>
                        <span class="underline" style="width: 40px; display: inline-block;">_</span>
                        <span> X </span>
                        <span class="underline" style="width: 40px; display: inline-block;">_</span>
                         <span>
                            <input type="radio">
                            <span class="check-item"> Ft. </span>
                        </span>
                        <span>
                            <input type="radio">
                            <span class="check-item"> M. </span>
                        </span>
                    </div>
                    <div class="check-row">
                        <span class="site_area_rect">SITE AREA: </span>
                        <span class="underline" style="width: 100px; display: inline-block;">
                            @php
                                $site_area =@$valuation_cost->building + @$valuation_cost->garages + @$valuation_cost->basement_cost + @$valuation_cost->other_extra_1  + @$valuation_cost->other_extra_2 + @$valuation_cost->other_extra_3 + @$valuation_cost->other_extra_4;
                            @endphp
                            {{@number_format($site_area) ?? $comparables[0]->property_site_area}}
                        </span>
                         <span>
                            <input type="radio" checked>
                            <span class="check-item" > {{@$land->land_area_unit}} </span>
                        </span>
                        <span>
                            <input type="radio">
                            <span class="check-item">  </span>
                        </span>
                        <span>
                            <input type="radio">
                            <span class="check-item">  </span>
                        </span>
                    </div>
                    <div class="py-1 vertical-middle">
                        <span class="vertical-middle">SOURCE: </span>
                         <span class="underline sub_source vertical-middle">
                        @if(@$land->land_data_source!='')
                            @for($i=0;$i<count(@$land->land_data_source);$i++)
                                {{@$land->land_data_source[$i]->value}}
                            @endfor
                        @endif
                       {{--{{@$land->source??'_'}}--}}
                         </span>
                    </div>
                    <div class="py-1 check-row">
                        <span style="display: inline-block; width: 60px">IMPROVEMENT TYPE: </span>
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
                                    <span>
                            <input type="checkbox" {{$selected}}>
                            <span class="check-item"> {{$type->name}} </span>
                        </span>
                                @endif
                            @endforeach
                        @endif
                    </div>
                    <div class="py-1 check-row">
                        <span class="site_head1">TOPOGRAPHY: </span>
                        @if(isset($features_subgrp))
                            @foreach($features_subgrp as $typography)
                                @if($typography->option_name=='Topography' && $typography->type=='checkbox' && $typography->multiselect_integer==0)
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
                                    <span>
                            <input type="checkbox" {{$selected}}>
                            <span class="check-item"> {{$typography->name}} </span>
                        </span>
                                @endif
                            @endforeach
                        @endif
                    </div>
                    <div class="py-1 vertical-middle">
                        <span class="vertical-middle"> CONFIGURATION: </span>
                        <span class="underline sub_configuration vertical-middle d-inline-block"> {{@$land->configuration??'_'}} </span>
                    </div>
                    <div class="py-1 check-row">
                        <span class="site_head1"> ZONING: </span>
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
                                    <span>
                            <input type="checkbox" {{$selected}}>
                            <span class="check-item"> {{$zoning->name}} </span>
                        </span>
                                @endif
                            @endforeach
                        @endif
                        {{--<span class="site_rect"> {{@$land->zoning??'_'}} </span>--}}
                    </div>
                    <div class="py-1">
                        <span class="site_head1"> ZONING COMPLIANCE: </span>
                        <span class="site_rect"> {{@$land->zoning_compliance??'_'}} </span>
                    </div>
                    <div class="py-1 check-row">
                        <span class="confirm-zoning">DOES EXISTING USE CONFORM TO CURRENT ZONING? </span>
                         <span>
                            <input type="checkbox" @if(@$land->current_zoning=='yes') checked @endif>
                            <span class="check-item"> Yes </span>
                        </span>
                        <span>
                            <input type="checkbox" @if(@$land->current_zoning=='no') checked @endif>
                            <span class="check-item"> No </span>
                        </span>
                        <span>
                            See comments
                        </span>
                    </div>
                    <div class="py-1 check-row">
                        <span class="site_head1">EASEMENTS: </span>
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
                                    <span>
                            <input type="checkbox" {{$selected}}>
                            <span class="check-item"> {{$easement->name}} </span>
                        </span>
                                @endif
                            @endforeach
                        @endif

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
                        <span class="underline easements">{{empty(@$easements_others_value)?'_':@$easements_others_value}}</span>
                    </div>
                </span>
                <span style="display: inline-block; width: 440px; position: absolute; top: -44px; padding-left: 4px; border-left: solid 1px">
                    <div class="check-row">
                        <span class="site_head2">UTILITIES: </span>

                        @if(isset($utilities))
                            @for($j=0;$j<5;$j++)
                                @php
                                    $selected ='';
                                @endphp
                                @if(@$land->utilities!='')
                                    @for($i=0;$i<count(@$land->utilities);$i++)
                                        @php
                                            if(@$land->utilities[$i]->id==$utilities[$j]->id)
                                            {
                                            $selected = 'checked';
                                            break;
                                            }
                                        @endphp
                                    @endfor
                                @endif
                                <span class="d-inline-block site_content2_{{$j+1}}">
                            <input type="checkbox" {{$selected}}>
                            <span class="check-item"> {{$utilities[$j]->name}} </span>
                        </span>
                            @endfor
                        @endif
                    </div>
                    @php $other_select = ''; @endphp
                    <div class="check-row">
                        <span class="site_head2"></span>
                        @if(isset($utilities))
                            @for($j=5;$j<count($utilities);$j++)
                                @php
                                    $selected ='';
                                @endphp
                                @if(@$land->utilities!='')
                                    @for($i=0;$i<count(@$land->utilities);$i++)
                                        @php
                                            if(@$land->utilities[$i]->id==$utilities[$j]->id)
                                            {
                                            $selected = 'checked';
                                            break;
                                            }
                                        @endphp
                                    @endfor
                                @endif
                                @if($utilities[$j]->name != 'Other')
                                    <span class="d-inline-block site_content2_{{$j-4}}">
                                        <input type="checkbox" {{$selected}}>
                                        <span class="check-item"> {{$utilities[$j]->name}} </span>
                                    </span>
                                @else
                                    @php $other_select = $selected; @endphp
                                @endif
                            @endfor
                        @endif
                    </div>
                    @if(@$land->utilities!='')
                        @for($i=0;$i<count(@$land->utilities);$i++)
                            @if(@$land->utilities[$i]->Other!='')
                                <div class="check-row">
                                     <span class="site_head2"></span>
                                    <span class="d-inline-block">
                                        <input type="checkbox" {{$other_select}}>
                                        <span class="check-item"> Other </span>
                                    </span>
                                    <span class="underline site_utilities vertical-bottom" style="margin-left: 8px">{{@$land->utilities[$i]->Other}}</span>
                                </div>
                                @break;
                            @endif
                        @endfor
                    @endif

                    <div class="check-row">
                        <span class="site_head2">FEATURES: </span>
                        @if(isset($features))
                            @for($k=0;$k<5;$k++)
                                @php
                                    $selected ='';
                                @endphp
                                @if(@$land->features!='')
                                    @for($i=0;$i<count(@$land->features);$i++)
                                        @php
                                            if(@$land->features[$i]->id==$features[$k]->id)
                                            {
                                            $selected = 'checked';
                                            break;
                                            }
                                        @endphp
                                    @endfor
                                @endif
                                <span class="d-inline-block site_content2_{{$k+1}}">
                                    <input type="checkbox" {{$selected}}>
                                    <span class="check-item">{{$features[$k]->name}}</span>
                                </span>
                            @endfor
                        @endif
                    </div>
                     <div class="check-row">
                        <span class="site_head2"></span>
                         @if(isset($features))
                             @for($k=4;$k<count($features);$k++)
                                 @php
                                     $selected ='';
                                 @endphp
                                 @if(@$land->features!='')
                                     @for($i=0;$i<count(@$land->features);$i++)
                                         @php
                                             if(@$land->features[$i]->id==$features[$k]->id)
                                             {
                                             $selected = 'checked';
                                             break;
                                             }
                                         @endphp
                                     @endfor
                                 @endif
                                 @if($features[$k]->name == 'Other')
                                     <span class="d-inline-block">
                                        <input type="checkbox" {{$selected}}>
                                        <span class="check-item">{{$features[$k]->name}}</span>
                                    </span>
                                 @else
                                     <span class="d-inline-block site_content2_{{$k-3}}">
                                        <input type="checkbox" {{$selected}}>
                                        <span class="check-item">{{$features[$k]->name}}</span>
                                    </span>
                                 @endif
                             @endfor
                         @endif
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
                         <span class="underline site_features vertical-bottom" style="margin-left: 8px">{{empty(@$features_others_value)?'_':@$features_others_value}}</span>
                    </div>

                    <div class="check-row">
                        <span class="site_head2">ELECTRICAL:</span>
                        @foreach($features_subgrp as $electrical)
                            @php $k = 0; @endphp
                            @if($electrical->option_name=='Valuations Electrical' && $electrical->type=='checkbox' )
                                @php $k++; @endphp
                                <span class="d-inline-block site_content2_{{$k}}">
                                    <input type="checkbox">
                                    <span class="check-item"> {{$electrical->name}} </span>
                                </span>
                            @endif
                        @endforeach
                        <span class="underline site_electrical vertical-bottom"  style="margin-left: 8px">_</span>
                    </div>
                    <div class="check-row">
                        <span class="site_head2">DRIVEWAY: </span>
                        @if(isset($features_subgrp))
                            @php $feature_counter = 0; @endphp
                            @for($k=0;$k<count($features_subgrp);$k++)
                                @if($features_subgrp[$k]->option_name=='Driveway' && $features_subgrp[$k]->type=='checkbox' && $features_subgrp[$k]->multiselect_integer==1)
                                    @php
                                        $selected ='';
                                    @endphp
                                    @if(@$land->driveaway!='')
                                        @for($i=0;$i<count(@$land->driveaway);$i++)
                                            @php
                                                if(@$land->driveaway[$i]->id==$features_subgrp[$k]->id)
                                                {
                                                    $selected = 'checked';
                                                    break;
                                                }
                                            @endphp
                                        @endfor
                                    @endif
                                    <span class="d-inline-block site_content2_{{$feature_counter + 1}}">
                                        <input type="checkbox" {{$selected}}>
                                        <span class="check-item"> {{$features_subgrp[$k]->name}} </span>
                                    </span>
                                    @php $feature_counter++; @endphp
                                    @if($feature_counter == 5)
                    </div>
                    <div class="check-row">
                        <span class="site_head2"></span>
                        @php $feature_counter = 0; @endphp
                        @endif
                        @endif
                        @endfor
                        @endif
                        @php
                            $driveway_others_value ='';
                        @endphp
                        @if(@$land->driveaway!='')
                            @for($i=0;$i<count(@$land->driveaway);$i++)
                                @php
                                    if(@$land->driveaway[$i]->Other!='')
                                    {
                                        $driveway_others_value = @$land->driveaway[$i]->Other;
                                        break;
                                    }
                                @endphp
                            @endfor
                        @endif
                        <span class="underline site_driveway vertical-bottom"  style="margin-left: 8px">{{empty(@$land->driveaway[$i]->Other)?'_':@$land->driveaway[$i]->Other}}</span>
                    </div>
                    <div class="check-row">
                        <span class="site_head2">SURFACE: </span>
                        @if(isset($features_subgrp))
                            @php $feature_counter = 0; @endphp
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
                                    <span class="d-inline-block site_content2_{{$feature_counter + 1}}">
                                        <input type="checkbox" {{$selected}}>
                                        <span class="check-item"> {{$surface->name}} </span>
                                    </span>
                                    @php $feature_counter++; @endphp
                                    @if($feature_counter == 5)
                    </div>
                    <div class="check-row">
                        <span class="site_head2"></span>
                        @php $feature_counter = 0; @endphp
                        @endif
                        @endif
                        @endforeach
                        @endif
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
                        <span class="underline site_surface vertical-bottom"  style="margin-left: 8px">{{ empty(@$surface_others_value)?'_':@$surface_others_value}}</span>
                    </div>
                    <div class="check-row">
                        <span class="site_head2">PARKING: </span>
                        @if(isset($features_subgrp))
                            @php $k = 0; @endphp
                            @foreach($features_subgrp as $parking)
                                @if($parking->option_name=='Valuations Parking' && $parking->type=='checkbox' && $parking->multiselect_integer==0)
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
                                    @php $k++; @endphp
                                    <span class="d-inline-block site_content3_{{$k}}">
                                        <input type="checkbox" {{$selected}}>
                                        <span class="check-item"> {{$parking->name}} </span>
                                    </span>
                                @endif
                            @endforeach
                        @endif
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
                        <span class="underline site_parking">{{@$parking_others_value??'_'}}</span>
                    </div>
                    <div class="check-row">
                        <span class="site_head2">LANDSCAPING: </span>
                        @if(isset($features_subgrp))
                            @php $k=0; @endphp
                            @foreach($features_subgrp as $landscape)
                                @if($landscape->option_name=='Landscaping' && $landscape->type=='checkbox' && $landscape->multiselect_integer==0)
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
                                    @php $k++; @endphp
                                    <span class="d-inline-block site_content3_{{$k}}">
                                        <input type="checkbox" {{$selected}}>
                                        <span class="check-item"> {{$landscape->name}} </span>
                                    </span>
                                @endif
                            @endforeach
                        @endif
                        <span class="underline site_landscaping">_</span>
                    </div>
                    <div class="check-row">
                        <span class="site_head2">CURB APPEAL: </span>
                        @if(isset($features_subgrp))
                            @php $k=0; @endphp
                            @foreach($features_subgrp as $curb_appeal)
                                @if($curb_appeal->option_name=='Curb Appeal' && $curb_appeal->type=='checkbox' && $curb_appeal->multiselect_integer==0)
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
                                    @php $k++; @endphp
                                    <span class="d-inline-block site_content3_{{$k}}">
                                        <input type="checkbox" {{$selected}}>
                                        <span class="check-item"> {{$curb_appeal->name}} </span>
                                    </span>
                                @endif
                            @endforeach
                        @endif


                    </div>
                </span>
            </div>
            <div style="border-top: solid 1px;">
                <p class="fw-b">
                    Comments:{{@$valuation->environmental_matters}}
                </p>
                <p>
                    {{@$valuation->hazardous_materials}}
                </p>
                <span class="underline w-full" style="height: 16px; display: inline-block; vertical-align: bottom"></span>
            </div>
        </td>
    </tr>
</table>
<table>
    <tr>
        <td style="width: 340px"><div class="text-left">Page 1 of 15</div></td>
        <td><div class="text-center"></div></td>
        <td style="width: 340px"><div class="text-right"></div></td>
    </tr>
</table>

</body>

<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
    <title></title>
    <style>
        @page {
            margin-top: 0.2in;
            margin-left: 0.1in;
            margin-right: 0.1in;
            margin-bottom: 0;
            padding: 0;
        }

        html,body{
            /* height:297mm; */
            width:100%;
            font-size: 10px;
        }
        .title{
            font-size: 16px;
            text-align: center;
            font-weight: bold;
        }
        .caption{
            font-size: 12px;
            margin-bottom: 4px;
            height: 16px;
        }
        .caption_no{
            width: 100px;
        }
        .caption span{
            display: inline-block;
            vertical-align: bottom;
        }
        .content {
            font-size: 9px;
            border-spacing: 0;
        }

        .text-left {
            text-align: left;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .location-table{
            font-size: 9px;
        }
        h5 {
            text-align: center;
        }
        /* .table-content {
            width: 500px;
        }
    */
        .content-title-td {
            /* background: grey; */
            width: 20px;
            background: #c9c9c9;
        }

        .content-title {
            position: absolute;
            transform: rotate(-90deg);
            -webkit-transform: rotate(-90deg);
            -moz-transform:rotate(-90deg);
            -ms-transform:rotate(-90deg);
            -o-transform:rotate(-90deg);
            transform-origin: 50%;
            /* position: absolute; */
            transform: rotate(270turn);

            /*!* left: -16mm;   *!*/
            white-space: nowrap;
            /*writing-mode: vertical-lr;*/
            /*transform: rotate(-90deg);*/
        }
        .title-improvements{
            left:-28px;
            top: 388px;
        }
        .title-room{
            left:-40px;
            top: 920px;
        }
        .title-22{
            left:326px;
            top: 920px;
        }
        .table-content{
            padding: 2px;
            vertical-align: top;
        }
        .content tr{
            width: 600px;

        }
        .subject > div > span.underline{
            display: inline-block;
            vertical-align: bottom;
        }
        .floor_head{
            width: 60px;
            display: inline-block;
        }
        .floor_body{
            width: 130px;
            display: inline-block;
        }
        .type_label{
            width: 100px;
            display: inline-block;
        }
        .type_body{
            width: 130px;
            display: inline-block;
            border: solid 1px;
        }
        .border-text{
            border: solid 1px;
            width: 80px;
            display: inline-block;
            padding: 2px;
            vertical-align: middle;
        }
        .bedroom_num, .bathroom_num, .empty_num{
            width: 12px;
            display: inline-block;
        }
        .box_label{
            border: solid 1px;
            background: #c9c9c9;
        }
        .border-box{
            border: solid 1px;
        }
        .input-text{
            border: solid 1px;
            width: 120px;
            display: inline-block;
            vertical-align: bottom;
        }
        .basement{
            display: inline-block;
            width: 500px;
        }
        .improvement{
            display: inline-block;
            width: 554px;
        }
        .rect_input{
            border: solid 1px;
            padding: 1px
        }
        .cost_data{
            width: 60px;
            display: inline-block;
        }
        .cost_header{
            width: 120px;
            display: inline-block;
        }
        .land_value{
            width: 200px;
            display: inline-block;
        }
        .frence_type{
            display: inline-block;
            width: 676px;
        }
        .attach-checklist .check-item:first-child{
            width: 98px;
            display: inline-block;
        }
        .attach-checklist > span:nth-child(2) > span{
            width: 184px;
            display: inline-block;
        }
        .attach-checklist > span:nth-child(3) > span{
            width: 132px;
            display: inline-block;
        }
        .attach-checklist > span:nth-child(4) > span{
            width: 100px;
            display: inline-block;
        }
        .attach-checklist > span:nth-child(5) > span{
            width: 100px;
            display: inline-block;
        }
        .check-row-2 > span:nth-child(1){
            width: 88px;
            display: inline-block;
        }
        .check-row-2 > span:nth-child(2){
            width: 66px;
            display: inline-block;
        }
        .check-row-2 > span:nth-child(3){
            width: 64px;
            display: inline-block;
        }
        .check-row-2 > span:nth-child(4){
            width: 72px;
            display: inline-block;
        }
        .check-row-2 > span:nth-child(5){
            width: 72px;
            display: inline-block;
        }
        .chrow-head-4{
            display: inline-block;
            width: 60px;
            margin-right: 4px;
        }
        .check-row-4 > span:nth-child(2){
            width: 94px;
            display: inline-block;
        }
        .check-row-4 > span:nth-child(3){
            width: 40px;
            display: inline-block;
        }
        .check-row-4 > span:nth-child(4){
            width: 52px;
            display: inline-block;
        }
        .check-row-5 > span:nth-child(2), .check-row-5 > span:nth-child(3), .check-row-5 > span:nth-child(4){
            margin-right: 4px;
        }
        .top-separator{
            border-top: solid 1px;
        }
        p {
            margin-top: 2px;
            margin-bottom: 2px;
        }
        .vertical-top {
            vertical-align: top !important;
        }
        .vertical-middle{
            vertical-align: middle !important;
        }
        .vertical-bottom{
            vertical-align: bottom !important;
        }
        .d-line-block{
            display: inline-block !important;
        }
        .underline{
            border-bottom: dashed 1px;
        }
        .check-row, .check-row-2, .check-row-3, .check-row-4, .check-row-5{
            height: 18px;
        }
        .check-row span, .check-row-2 span, .check-row-3 span, .check-row-4 span, .check-row-5 span{
            vertical-align: middle !important;
        }
        .check-row input, .check-row-2 input, .check-row-3 input, .check-row-4 input, .check-row-5 input{
            margin: 0 !important;
            padding: 0 !important;
            vertical-align: middle;
        }
        .radio-label{
            margin-top: 2px;
            display: inline-block;
            padding-left: 4px;
        }
        .mt-1{
            margin-top: 4px;
        }
        .mt-2{
            margin-top: 8px;
        }
        .mt-3{
            margin-top: 12px;
        }
        .mb-1{
            margin-bottom: 4px;
        }
        .mb-11{
            margin-bottom: 2px;
        }
        .mb-2{
            margin-bottom: 2px;
        }
        .pl-4{
            padding-left: 4px;
        }
        .pb-1{
            padding-bottom: 2px;
        }
        .py-1{
            padding: 2px 0;
        }
        .pt-1{
            padding-top: 1px;
        }
        .py-2{
            padding: 8px 0;
        }
        .my-2{
            margin: 8px 0;
        }
        .w-full{
            width: 100%;
            display: inline-block;
        }
        .fw-b{
            font-weight: bold;
        }
    </style>
</head>

<body>
<!-- <h1></h1>
    <label class="content"></label> -->
<div class="title mb-2"><span>RESIDENTIAL FULL APPRAISAL REPORT</span></div>

<div class="caption">
    <span style="width: 480px; display: inline-block"></span>
    {{--    <span style="width: 50px"></span>--}}
    {{--    <span class="underline pl-4 caption_no"></span>--}}
    {{--    <span style="width: 50px"></span>--}}
    {{--    <span class="underline pl-4 caption_no"></span>--}}
</div>

<div class="content-title title-improvements">IMPROVEMENTS</div>
<div class="content-title title-room">ROOM ALL LOCATION</div>
@if(@$valuation_cost->show_in_pdf_cost==1)
    <div class="content-title title-22">COST APPROACH</div>
@endif

<table class="content" border="0.1" width="778px">
    <tr>
        <td class="content-title-td">
        </td>
        <td class="table-content" colspan="8" width="778px">
            <div>
                <div class="check-row">
                    <span style="display: inline-block; width: 160px; vertical-align: middle">CONSTRUCTION COMPLETE: </span>
                    <span style="display: inline-block"><input type="radio" @if(@$improvements->construction_complete=='yes') checked @endif><span class="radio-label">Yes</span></span>
                    <span style="display: inline-block"><input type="radio" @if(@$improvements->construction_complete=='no') checked @endif><span class="radio-label">No</span></span>
                    <span style="display: inline-block; width: 160px; margin-left: 30px">PERCENTAGE COMPLETE: </span>
                    <span class="underline" style="display: inline-block; width: 30px">_</span><span>%</span>
                    <span style="display: inline-block; width: 160px; margin-left: 30px">HOLD BACK RECOMMENDED: </span>
                    <span><input type="radio" @if(@$improvements->heldback_recommended=='yes') checked @endif><span class="radio-label">Yes</span></span>
                    <span><input type="radio" @if(@$improvements->heldback_recommended=='no') checked @endif><span class="radio-label">No</span></span>
                    <span class="underline" style="margin-left: 20px"></span>
                </div>
                <div class="py-1 check-row">
                    <span style="display: inline-block; width: 210px">ESTIMATE AGE OF SUBJECT (YEAR BULT): </span>
                    <span class="underline d-line-block" style="width: 60px">{{@$improvements->estimate_year_built}}</span>
                    <span style="display: inline-block; width: 80px; margin-left: 16px">EFFECTIVE AGE: </span>
                    <span class="underline d-line-block" style="width: 60px">{{@$improvements->effective_age}} </span>
                    <span>years</span>
                    <span style="display: inline-block; width: 180px; margin-left: 24px">REMAINING ECONOMIC LIFE (estimated): </span>
                    <span class="underline d-line-block" style="width: 60px">{{@$improvements->remaining_economic_life}}</span>
                    <span>years</span>
                </div>
            </div>
            <div style="position: relative;" class="mt-3">
                <span style="display: inline-block; width: 210px">
                    <div class="pt-1 check-row">
                        <span class="d-line-block">FLOOR AREA: </span>
                        <span class="d-line-block"><input type="radio" checked><span class="radio-label">SOFT</span></span>
                        <span class="d-line-block"><input type="radio"><span class="radio-label">SQM</span></span>
                    </div>
                    <div class="py-1">
                        <span class="floor_head">MAIN: </span>
                        <span class="underline floor_body">_</span>
                    </div>
                    <div class="py-1">
                        <span class="floor_head">SECOND: </span>
                        <span class="underline floor_body">_</span>
                    </div>
                    <div class="py-1">
                        <span class="floor_head">THIRD: </span>
                        <span class="underline floor_body">_</span>
                    </div>
                    <div class="py-1">
                        <span class="floor_head">FOURTH: </span>
                        <span class="underline floor_body">_</span>
                    </div>
                    <div class="py-1">
                        <span class="floor_head box_label">TOTAL: </span>
                        <span class="underline floor_body"></span>
                    </div>
                    <div class="border-box pt-1">
                        <span class="floor_head">SOURCE: </span>
                        <span class="underline floor_body">{{@$improvements->source}}</span>
                    </div>
                </span>
                <span style="border-left: solid 1px; padding-left: 8px; display: inline-block; width: 240px; position: absolute; top: -12px">
                    <div class="pt-1">
                        <span class="type_label">PROPERTY TYPE: </span>
                        <span class="type_body">@if(isset($features_subgrp))
                                @foreach($features_subgrp as $property_type)
                                    @if($property_type->option_name=='Property Type' && $property_type->type=='selectbox')
                                        @if(@$improvements->property_type->id==$property_type->id){{$property_type->name}} @endif
                                    @endif
                                @endforeach
                            @endif</span>
                    </div>
                    <div class="pt-1">
                        <span class="type_label">BUILDING TYPE: </span>
                        <span class="type_body"> @if(isset($features_subgrp))
                                @foreach($features_subgrp as $building_type)
                                    @if($building_type->option_name=='Building Type' && $building_type->type=='selectbox' && $building_type->multiselect_integer==0)
                                        @if(@$improvements->building_type->id==$building_type->id) {{$building_type->name}}  @endif
                                    @endif
                                @endforeach
                            @endif</span>
                    </div>
                    <div class="pt-1">
                        <span class="type_label">DESIGN/STYLE: </span>
                        <span class="type_body"> @if(isset($features_subgrp))
                                @foreach($features_subgrp as $design_style)
                                    @if($design_style->option_name=='Design Style' && $design_style->type=='selectbox' && $design_style->multiselect_integer==0)
                                        @if(@$improvements->design_style->id==$design_style->id) {{$design_style->name}} @endif
                                    @endif
                                @endforeach
                            @endif</span>
                    </div>

                    <div class="pt-1">
                        <span class="type_label">BASEMENT TYPE: </span>
                        <span class="type_body">  @if(isset($features_subgrp))
                                @foreach($features_subgrp as $basement_type)
                                    @if($basement_type->option_name=='Basement Type' && $basement_type->type=='selectbox')
                                        @if(@$improvements->basement_type->id==$basement_type->id) {{$basement_type->name}} @endif
                                    @endif
                                @endforeach
                            @endif</span>
                    </div>
                    <div class="pt-1">
                        <span class="type_label">BASEMENT AREA: </span>
                        <span class="type_body"> @if(isset($features_subgrp))
                                @foreach($features_subgrp as $basement_type)
                                    @if($basement_type->option_name=='Basement Area' && $basement_type->type=='selectbox')
                                        @if(@$improvements->basement_area->id==$basement_type->id) {{$basement_type->name}} @endif
                                    @endif
                                @endforeach
                            @endif</span>
                    </div>
                    <div class="pt-1">
                        <span class="type_label">WINDOWS: </span>
                        <span class="type_body">@if(isset($features_subgrp))
                                @foreach($features_subgrp as $windows)
                                    @if($windows->option_name=='Windows' && $windows->type=='selectbox')
                                        @if(@$improvements->windows->id==$windows->id) {{$windows->name}} @endif
                                    @endif
                                @endforeach
                            @endif</span>
                    </div>
                </span>
                <span style="border-left: solid 1px; padding-left: 8px; display: inline-block; width: 300px; position: absolute; left: 470px; top: -12px">
                    <div class="py-1">
                        <span style="display: inline-block; width: 100px">ROOFING:</span>
                        <span style="display: inline-block; width: 120px; border: solid 1px; padding: 1px; vertical-align: middle">@if(isset($features_subgrp))
                                @foreach($features_subgrp as $roofing)
                                    @if($roofing->option_name=='Roofing' && $roofing->type=='selectbox')
                                        @if(@$improvements->roofing->id==$roofing->id) {{$roofing->name}} @endif
                                    @endif
                                @endforeach
                            @endif</span>
                    </div>
                    <div class="py-1 check-row">
                        <span style="display: inline-block; width: 80px">CONDITION: </span>
                        <span><input type="checkbox" @if(@$improvements->roofing->condition=='good') checked @endif> Good</span>
                        <span><input type="checkbox" @if(@$improvements->roofing->condition=='average') checked @endif> Average</span>
                        <span><input type="checkbox" @if(@$improvements->roofing->condition=='fair') checked @endif> Fair</span>
                        <span><input type="checkbox" @if(@$improvements->roofing->condition=='poor') checked @endif> Poor</span>
                        <span><input type="checkbox" @if(@$improvements->roofing->condition=='n/a') checked @endif> N/A</span>
                    </div>
                    <div class="py-1">
                        <span style="display: inline-block; width: 100px">EXTERIOR FINISH:</span>
                        <span style="display: inline-block; width: 120px; border: solid 1px; padding: 1px; vertical-align: middle"> @if(isset($features_subgrp))
                                @foreach($features_subgrp as $property_type)
                                    @if($property_type->option_name=='Exterior Finish' && $property_type->type=='selectbox' && $property_type->multiselect_integer==0)
                                        @if(@$improvements->exterior_finish->id==$property_type->id) {{$property_type->name}} @endif
                                    @endif
                                @endforeach
                            @endif</span>
                    </div>
                    <div class="py-1 check-row">
                        <span style="display: inline-block; width: 80px">CONDITION: </span>
                        <span><input type="checkbox" @if(@$improvements->exterior_finish->condition=='good') checked @endif> Good</span>
                        <span><input type="checkbox" @if(@$improvements->exterior_finish->condition=='average') checked @endif> Average</span>
                        <span><input type="checkbox" @if(@$improvements->exterior_finish->condition=='fair') checked @endif> Fair</span>
                        <span><input type="checkbox" @if(@$improvements->exterior_finish->condition=='poor') checked @endif> Poor</span>
                        <span><input type="checkbox" @if(@$improvements->exterior_finish->condition=='n/a') checked @endif> N/A</span>
                    </div>
                    <div class="check-row">
                        <span style="display: inline-block; width: 150px;"></span>
                        <span><input type="checkbox"> See Comments</span>
                    </div>
                </span>
                <div class="top-separator w-full" style="margin-top: -20px"></div>
            </div>
            <div  style="position: relative; padding-top: 48px">
                <span style="display: inline-block; width: 364px; border-right: solid 1px;">
                    <div>
                        <table width="360px">
                            <tr>
                                <td>BEDROOMS(#)</td>
                                <td>BATHROOMS(#)</td>
                                <td> </td>
                                <td>INTERIOR FINISH:</td>
                                <td>Walls</td>
                                <td>Ceilings</td>
                            </tr>
                            <tr>
                                <td><span class="underline bedroom_num">{{@$improvements->interior_finish->Drywall->bedrooms}}</span><span class="d-line-block"> Large</span></td>
                                <td><span class="underline bathroom_num">{{@$improvements->interior_finish->Drywall->bathrooms}}</span><span class="d-line-block"> 2-piece</span></td>
                                <td><span class="underline empty_num">_</span><span class="d-line-block">{{@$improvements->interior_finish->Drywall->condition}}</span></td>
                                <td><span class="d-line-block">Drywall</span></td>
                                <td><input type="checkbox" @if(@$improvements->interior_finish->Drywall->walls==1) checked @endif></td>
                                <td><input type="checkbox" @if(@$improvements->interior_finish->Drywall->Ceilings==1) checked @endif></td>
                            </tr>
                            <tr>
                                <td><span class="underline bedroom_num">{{@$improvements->interior_finish->Plaster->bedrooms}}</span><span class="d-line-block">Average</span></td>
                                <td><span class="underline bathroom_num">{{@$improvements->interior_finish->Plaster->bathrooms}}</span><span class="d-line-block">3-piece</span></td>
                                <td><span class="underline empty_num">_</span><span class="d-line-block">{{@$improvements->interior_finish->Plaster->condition}}</span></td>
                                <td><span class="d-line-block">Plaster</span></td>
                                <td><input type="checkbox" @if(@$improvements->interior_finish->Plaster->walls==1) checked @endif></td>
                                <td><input type="checkbox" @if(@$improvements->interior_finish->Plaster->Ceilings==1) checked @endif></td>
                            </tr>
                            <tr>
                                <td><span class="underline bedroom_num">{{@$improvements->interior_finish->Panelling->bedrooms}}</span><span class="d-line-block">Small</span></td>
                                <td><span class="underline bathroom_num">{{@$improvements->interior_finish->Panelling->bathrooms}}</span><span class="d-line-block">4-piece</span></td>
                                <td><span class="underline empty_num">_</span><span class="d-line-block">{{@$improvements->interior_finish->Panelling->condition}}</span></td>
                                <td><span class="d-line-block">Paneling</span></td>
                                <td><input type="checkbox" @if(@$improvements->interior_finish->Paneling->walls==1) checked @endif></td>
                                <td><input type="checkbox" @if(@$improvements->interior_finish->Paneling->Ceilings==1) checked @endif></td>
                            </tr>
                            <tr>
                                <td><span class="underline bedroom_num">{{@$improvements->interior_finish->Partially_painted->bedrooms}}</span><span class="d-line-block">______</span></td>
                                <td><span class="underline bathroom_num">{{@$improvements->interior_finish->Partially_painted->bathrooms}}</span><span class="d-line-block">5-piece</span></td>
                                <td><span class="underline empty_num">_</span><span class="d-line-block">{{@$improvements->interior_finish->Partially_painted->condition}}</span></td>
                                <td><span class="underline">Partially Painted</span></td>
                                <td><input type="checkbox" @if(@$improvements->interior_finish->Partially_painted->walls==1) checked @endif></td>
                                <td><input type="checkbox" @if(@$improvements->interior_finish->Partially_painted->Ceilings==1) checked @endif></td>
                            </tr>
                            <tr>
                                <td><span class="underline bedroom_num">{{@$improvements->interior_finish->Custom->bedrooms}}</span><span class="d-line-block">______</span></td>
                                <td><span class="underline bathroom_num">{{@$improvements->interior_finish->Custom->bathrooms}}</span><span class="d-line-block">______</span></td>
                                <td><span class="underline empty_num">{{@$improvements->interior_finish->Custom->condition}}</span><span class="d-line-block">______</span></td>
                                <td><span class="d-line-block">{{@$improvements->interior_finish->Custom->type}}</span></td>
                                <td><input type="checkbox" @if(@$improvements->interior_finish->Custom->walls==1) checked @endif></td>
                                <td><input type="checkbox" @if(@$improvements->interior_finish->Custom->Ceilings==1) checked @endif></td>
                            </tr>
                        </table>
                    </div>
                    <div class="top-separator">
                        <div class="d-line-block vertical-middle mt-1">
                            <span class="d-line-block">CLOSETS:</span>
                            <span class="border-text">
                                @if(isset($features_subgrp))
                                    @foreach($features_subgrp as $closets)
                                        @if($closets->option_name=='Closets' && $closets->type=='selectbox')
                                            @if(@$improvements->closets->id==$closets->id) {{$closets->name}} @endif
                                        @endif
                                    @endforeach
                                @endif
                            </span>
                            <span class="d-line-block">FloorPLAN:</span>
                            <span class="border-text">
                                @if(isset($features_subgrp))
                                    @foreach($features_subgrp as $floor_plan)
                                        @if($floor_plan->option_name=='Floor Plan' && $floor_plan->type=='selectbox')
                                            @if(@$improvements->floor_plan->id==$floor_plan->id) {{$floor_plan->name}} @endif
                                        @endif
                                    @endforeach
                                @endif
                            </span>
                        </div>
                        <div class="check-row-2">
                            <span class="">INSULATION: </span>
                            @if(isset($features_subgrp))
                                @foreach($features_subgrp as $feature)
                                    @if($feature->option_name=='Insulation' && $feature->type=='checkbox' && $feature->multiselect_integer==0)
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
                                        <span><input type="checkbox" {{$checked}}>{{$feature->name}}</span>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                        <div class="check-row-2">
                            <span class="">FLOORING: </span>
                            @if(isset($flooring))
                                @for($m=0;$m<4;$m++)
                                    @php
                                        $checked ='';
                                    @endphp
                                    @if(@$improvements->flooring !='')
                                        @for($i=0;$i<count(@$improvements->flooring);$i++)
                                            @php
                                                if(@$improvements->flooring[$i]->id==$flooring[$m]->id)
                                                {
                                                $checked = 'checked';
                                                break;
                                                }
                                            @endphp
                                        @endfor
                                    @endif
                                    <span>
                                <input type="checkbox" {{$checked}}>{{$flooring[$m]->name}}
                            </span>
                                @endfor
                            @endif
                        </div>
                        <div class="check-row-2">
                            @if(isset($flooring))
                                @for($m=4;$m<(count($flooring)-3);$m++)
                                    @php
                                        $checked ='';
                                    @endphp
                                    @if(@$improvements->flooring !='')
                                        @for($i=0;$i<count(@$improvements->flooring);$i++)
                                            @php
                                                if(@$improvements->flooring[$i]->id==$flooring[$m]->id)
                                                {
                                                $checked = 'checked';
                                                break;
                                                }
                                            @endphp
                                        @endfor
                                    @endif
                                    <span>
                                <input type="checkbox" {{$checked}}>{{$flooring[$m]->name}}
                            </span>
                                @endfor
                            @endif
                        </div>
                        <div class="check-row-2">
                            @if(isset($flooring))
                                @for($m=9;$m<count($flooring);$m++)
                                    @php
                                        $checked ='';
                                    @endphp
                                    @if(@$improvements->flooring !='')
                                        @for($i=0;$i<count(@$improvements->flooring);$i++)
                                            @php
                                                if(@$improvements->flooring[$i]->id==$flooring[$m]->id)
                                                {
                                                $checked = 'checked';
                                                break;
                                                }
                                            @endphp
                                        @endfor
                                    @endif
                                    <span>
                                <input type="checkbox" {{$checked}}>{{$flooring[$m]->name}}
                            </span>
                                @endfor
                            @endif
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
                            <span class="underline" style="display: inline-block; vertical-align: middle; margin-left: 8px; width: 40px;">{{@$flooring_value}}</span>
                        </div>
                        <div>
                        </div>
                        <div class="check-row-2 mt-3 py-1">
                            <span>BUILT-INS/EXTRAS: </span>
                            @if(isset($built_in_extras))
                                @for($n=0;$n<4;$n++)

                                    @php
                                        $checked ='';
                                    @endphp
                                    @if(@$improvements->built_in_extras !='')
                                        @for($i=0;$i<count(@$improvements->built_in_extras);$i++)
                                            @php
                                                if(@$improvements->built_in_extras[$i]->id==$built_in_extras[$n]->id)
                                                {
                                                $checked = 'checked';
                                                break;
                                                }
                                            @endphp
                                        @endfor
                                    @endif
                                    <span>
                                        <input type="checkbox" {{$checked}}><span style="display: inline-block; width: 54px">{{$built_in_extras[$n]->name}}</span>
                                    </span>
                                @endfor
                            @endif
                        </div>
                         <div class="check-row-2 py-1">
                             @if(isset($built_in_extras))
                                 @for($n=4;$n<(count($built_in_extras)-8);$n++)

                                     @php
                                         $checked ='';
                                     @endphp
                                     @if(@$improvements->built_in_extras !='')
                                         @for($i=0;$i<count(@$improvements->built_in_extras);$i++)
                                             @php
                                                 if(@$improvements->built_in_extras[$i]->id==$built_in_extras[$n]->id)
                                                 {
                                                 $checked = 'checked';
                                                 break;
                                                 }
                                             @endphp
                                         @endfor
                                     @endif
                                     <span>
                                         <input type="checkbox" {{$checked}}><span style="display: inline-block; width: 54px">{{$built_in_extras[$n]->name}}</span>
                                     </span>
                                 @endfor
                             @endif
                         </div>
                          <div class="check-row-2 py-1">
                             @if(isset($built_in_extras))
                                  @for($n=9;$n<(count($built_in_extras)-3);$n++)

                                      @php
                                          $checked ='';
                                      @endphp
                                      @if(@$improvements->built_in_extras !='')
                                          @for($i=0;$i<count(@$improvements->built_in_extras);$i++)
                                              @php
                                                  if(@$improvements->built_in_extras[$i]->id==$built_in_extras[$n]->id)
                                                  {
                                                  $checked = 'checked';
                                                  break;
                                                  }
                                              @endphp
                                          @endfor
                                      @endif
                                      <span>
                                          <input type="checkbox" {{$checked}}><span style="display: inline-block; width: 54px">{{$built_in_extras[$n]->name}}</span>
                                      </span>
                                  @endfor
                              @endif
                         </div>

                         <div class="check-row-2">
                                @if(isset($built_in_extras))
                                 @for($n=14;$n<(count($built_in_extras));$n++)

                                     @php
                                         $checked ='';
                                     @endphp
                                     @if(@$improvements->built_in_extras !='')
                                         @for($i=0;$i<count(@$improvements->built_in_extras);$i++)
                                             @php
                                                 if(@$improvements->built_in_extras[$i]->id==$built_in_extras[$n]->id)
                                                 {
                                                 $checked = 'checked';
                                                 break;
                                                 }
                                             @endphp
                                         @endfor
                                     @endif
                                     <span>
                                         <input type="checkbox" {{$checked}}>{{$built_in_extras[$n]->name}}
                                     </span>
                                 @endfor
                             @endif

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
                             <span class="underline" style="display: inline-block; vertical-align: middle; margin-left: 8px; width: 40px;">{{@$built_in_extras_others_value}}</span>
                </div>
                    </div>
                </span>

                <span style="display: inline-block; width: 420px; position: absolute; top: -4px;">
                    <div style="position: relative">
                        <span style="display: inline-block; width: 270px; padding-left: 4px;">
                            <div style="margin-bottom: 4px"><span style="margin-left: 300px;">CONDITION: </span></div>
                            <div class="check-row-4">
                                <span class="chrow-head-4">FOUNDATION WALLS: </span>
                                @if(isset($foundation_walls))
                                    @for($s=0;$s<3;$s++)
                                        @php
                                            $checked ='';
                                        @endphp
                                        @if(@$improvements->foundation_walls !='')
                                            @for($i=0;$i<count(@$improvements->foundation_walls);$i++)
                                                @php
                                                    if(@$improvements->foundation_walls[$i]->id==$foundation_walls[$s]->id)
                                                    {
                                                    $checked = 'checked';
                                                    break;
                                                    }
                                                @endphp
                                            @endfor
                                        @endif
                                        <span><input type="checkbox" {{$checked}}>{{$foundation_walls[$s]->name}}</span>
                                    @endfor
                                @endif
                            </div>
                            <div class="check-row-4">
                                <span class="chrow-head-4"> </span>
                                @if(isset($foundation_walls))
                                    @for($s=3;$s<6;$s++)
                                        @php
                                            $checked ='';
                                        @endphp
                                        @if(@$improvements->foundation_walls !='')
                                            @for($i=0;$i<count(@$improvements->foundation_walls);$i++)
                                                @php
                                                    if(@$improvements->foundation_walls[$i]->id==$foundation_walls[$s]->id)
                                                    {
                                                    $checked = 'checked';
                                                    break;
                                                    }
                                                @endphp
                                            @endfor
                                        @endif
                                        <span><input type="checkbox" {{$checked}}>{{$foundation_walls[$s]->name}}</span>
                                    @endfor
                                @endif
                            </div>
                            <div class="check-row-4">
                                <span class="chrow-head-4"> </span>
                                @if(isset($foundation_walls))
                                    @for($s=6;$s<count($foundation_walls);$s++)
                                        @php
                                            $checked ='';
                                        @endphp
                                        @if(@$improvements->foundation_walls !='')
                                            @for($i=0;$i<count(@$improvements->foundation_walls);$i++)
                                                @php
                                                    if(@$improvements->foundation_walls[$i]->id==$foundation_walls[$s]->id)
                                                    {
                                                    $checked = 'checked';
                                                    break;
                                                    }
                                                @endphp
                                            @endfor
                                        @endif
                                        <span><input type="checkbox" {{$checked}}>{{$foundation_walls[$s]->name}}</span>
                                    @endfor
                                @endif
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
                                <span class="underline" style="display: inline-block; width: 40px">{{@$foundation_walls_others_value}}</span>
                            </div>
                            @php $other_check = ''; @endphp
                            <div class="check-row-4">
                                <span class="chrow-head-4">PLUMBING LINES: </span>
                                @if(isset($features_subgrp))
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
                                            @if($plumbing_lines->name != 'Other')
                                                <span><input type="checkbox" {{$checked}}>{{$plumbing_lines->name}}</span>
                                            @else
                                                @php $other_check = $checked; @endphp
                                            @endif
                                        @endif
                                    @endforeach
                                @endif
                            </div>
                            <div class="check-row-4">
                                <span class="chrow-head-4"></span>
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
                                <span><input type="checkbox" {{$other_check}}>Other</span>
                                <span class="underline" style="display: inline-block; width: 40px">{{@$plumbing_lines_others_value}}</span>
                            </div>
                            <div class="check-row-4 mt-1">
                                <span class="chrow-head-4"></span>
                                <span style="display: inline-block; width: 40px"></span>
                            </div>
                            <div class="check-row-5">
                                <span class="chrow-head-4">ELECTRICAL: </span>
                                @foreach($features_subgrp as $electrical)
                                    @if($electrical->option_name=='Valuations Electrical' && $electrical->type=='checkbox' )
                                        <span><input type="checkbox" value="{{$electrical->id}}" @if(@$improvements->electrical->id==$electrical->id) checked @endif>{{$electrical->name}}</span>
                                    @endif
                                @endforeach
                                <span class="underline" style="display: inline-block; width: 30px">{{@$improvements->electrical->amps??'_'}}</span><span>amps</span>
                            </div>
                            <div class="check-row-5" style="margin-bottom: 20px; margin-top: 4px">
                                <span class="chrow-head-4"></span>
                                <span>Comments: </span>
                                <span class="underline" style="display: inline-block; width: 120px">{{@$improvements->electrical->comments??'_'}}</span>
                            </div>
                            <div class="check-row-5">
                                <span class="chrow-head-4">WATER HEATER: </span>

                                @if(isset($water_heater))
                                    @for($j=0;$j<4;$j++)
                                        @php
                                            $checked ='';
                                        @endphp
                                        @if(@$improvements->water_heater !='')
                                            @for($i=0;$i<count(@$improvements->water_heater);$i++)
                                                @php
                                                    if(@$improvements->water_heater[$i]->id==$water_heater[$j]->id)
                                                    {
                                                    $checked = 'checked';
                                                    break;
                                                    }
                                                @endphp
                                            @endfor
                                        @endif
                                        <span><input type="checkbox" {{$checked}}>{{@$water_heater[$j]->name}}</span>
                                    @endfor
                                @endif
                            </div>
                            <div class="check-row-5">
                                <span class="chrow-head-4"></span>
                                @if(isset($water_heater))
                                    @for($j=4;$j<count($water_heater);$j++)
                                        @php
                                            $checked ='';
                                        @endphp
                                        @if(@$improvements->water_heater !='')
                                            @for($i=0;$i<count(@$improvements->water_heater);$i++)
                                                @php
                                                    if(@$improvements->water_heater[$i]->id==$water_heater[$j]->id)
                                                    {
                                                    $checked = 'checked';
                                                    break;
                                                    }
                                                @endphp
                                            @endfor
                                        @endif
                                        <span><input type="checkbox" {{$checked}}>{{@$water_heater[$j]->name}}</span>
                                    @endfor
                                @endif

                            </div>
                            <div class="check-row-5 mt-1">
                                <span class="chrow-head-4"></span>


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
                                <span class="underline" style="display: inline-block; width: 40px">{{@$water_heater_others_value}}</span>
                                <span> Capacity: </span>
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
                                <span class="underline" style="display: inline-block; width: 40px">{{empty(@$water_heater_capacity)?'_':@$water_heater_capacity}}</span>
                                <span class="input-text" style="display: inline-block; width: 40px; margin-left: 4px">_</span>
                            </div>
                            <div class="check-row-5">
                                <span class="chrow-head-4">HEATING/ COOLING</span>
                                @if(isset($heating))
                                    @for($j=0;$j<3;$j++)
                                        @php
                                            $checked ='';
                                        @endphp
                                        @if(@$improvements->water_heater !='')
                                            @for($i=0;$i<count(@$improvements->water_heater);$i++)
                                                @php
                                                    if(@$improvements->water_heater[$i]->id==$heating[$j]->id)
                                                    {
                                                    $checked = 'checked';
                                                    break;
                                                    }
                                                @endphp
                                            @endfor
                                        @endif
                                        <span><input type="checkbox">{{$heating[$j]->name}}</span>
                                    @endfor
                                @endif
                            </div>
                            <div class="check-row-5">
                                <span class="chrow-head-4"></span>
                                @if(isset($heating))
                                    @for($j=3;$j<count($heating);$j++)
                                        @php
                                            $checked ='';
                                        @endphp
                                        @if(@$improvements->water_heater !='')
                                            @for($i=0;$i<count(@$improvements->water_heater);$i++)
                                                @php
                                                    if(@$improvements->water_heater[$i]->id==$heating[$j]->id)
                                                    {
                                                    $checked = 'checked';
                                                    break;
                                                    }
                                                @endphp
                                            @endfor
                                        @endif
                                        <span><input type="checkbox">{{$heating[$j]->name}}</span>
                                    @endfor
                                @endif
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
                                <span class="underline" style="display: inline-block; width: 40px">{{@$heating_or_cooling_system_value}}</span>
                            </div>

                            <div class="check-row mt-1">
                                 <span class="chrow-head-4"></span>
                                 <span style="margin-left: 12px">Fuel Type:</span>
                                <span class="input-text" style="display: inline-block; width: 40px">{{@$improvements->heating_or_cooling_system->fuel_type??'_'}}</span>
                            </div>
                        </span>
                        <span style="position: absolute; width: 120px; display: inline-block; top: -48px">
                            <div class="border-box mb-11">
                                <div class="check-row"><span><input type="checkbox">Good, marketable as Is</span></div>
                                <div class="check-row"><span><input type="checkbox">Minor Work Needed</span></div>
                                <div class="check-row"><span><input type="checkbox">Major Work Needed</span></div>
                            </div>
                            <div class="border-box mb-11">
                                <div class="check-row"><span><input type="checkbox">Good, marketable as Is</span></div>
                                <div class="check-row"><span><input type="checkbox">Minor Work Needed</span></div>
                                <div class="check-row"><span><input type="checkbox">Major Work Needed</span></div>
                            </div>
                            <div class="border-box mb-11">
                                <div class="check-row"><span><input type="checkbox">Good, marketable as Is</span></div>
                                <div class="check-row"><span><input type="checkbox">Minor Work Needed</span></div>
                                <div class="check-row"><span><input type="checkbox">Major Work Needed</span></div>
                            </div>
                            <div class="border-box mb-11">
                                <div class="check-row"><span><input type="checkbox">Good, marketable as Is</span></div>
                                <div class="check-row"><span><input type="checkbox">Minor Work Needed</span></div>
                                <div class="check-row"><span><input type="checkbox">Major Work Needed</span></div>
                            </div>
                            <div class="border-box mb-11">
                                <div class="check-row"><span><input type="checkbox">Good, marketable as Is</span></div>
                                <div class="check-row"><span><input type="checkbox">Minor Work Needed</span></div>
                                <div class="check-row"><span><input type="checkbox">Major Work Needed</span></div>
                            </div>
                        </span>
                    </div>
                    <div class="check-row" style="margin-top: -58px">
                        <span class="d-line-block">RENEWABLE ENERGY SOURCE: </span>
                        @if(isset($features_subgrp))
                            @foreach($features_subgrp as $feature)
                                @if($feature->option_name=='Renewal Energy Source' && $feature->type=='checkbox' && $feature->multiselect_integer==0)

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
                                    <span style="display: inline-block; width: 50px"><input type="checkbox" {{$checked}}>{{$feature->name}}</span>
                                @endif
                            @endforeach
                        @endif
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
                        <span class="underline" style="display: inline-block; width: 20px">{{@$renewable_energy_source_value}}</span>
                    </div>
                    <div class="check-row mt-1" style="width: 320px">
                        <span class="d-line-block">OVERALL INTERIOR CONDITION: </span>
                        <span class="border-box" style="display: inline-block; width: 50px"><input type="checkbox" @if(@$improvements->overal_interior_condition=='good') checked @endif>Good</span>
                        <span class="border-box" style="display: inline-block; width: 50px"><input type="checkbox" @if(@$improvements->overal_interior_condition=='average') checked @endif>Average</span>
                        <span class="border-box" style="display: inline-block; width: 50px"><input type="checkbox" @if(@$improvements->overal_interior_condition=='fair') checked @endif>Fair</span>
                        <span class="border-box" style="display: inline-block; width: 50px"><input type="checkbox" @if(@$improvements->overal_interior_condition=='poor') checked @endif>Poor</span>
                        <span class="border-box" style="display: inline-block; width: 50px"><input type="checkbox" @if(@$improvements->overal_interior_condition=='n/a') checked @endif>N/A</span>
                    </div>
                </span>
            </div>
            <div class="top-separator" style="margin-top: -54px; padding-top: 2px;">
                <span class="improvement_head d-line-block">BASEMENT FINISHES/UTILITY: </span>
                <span class="underline basement d-line-block">{{$valuation->basement_finish_utility}}</span>
            </div>
            <div class="top-separator">
                <div class="mt-1">
                    <span class="improvement_head d-line-block">DECKS, PATIOS, OTHER IMPROVEMENTS: </span>
                    <span class="underline improvement d-line-block">{{$valuation->other_improvements}}</span>
                </div>
                <div class="mt-1">
                    <span class="improvement_head d-line-block">FRENCE TYPE: </span>
                    <span class="underline frence_type d-line-block">{{$valuation->fence_type}}</span>
                </div>
                <div class="check-row">
                    <span class="improvement_head">GARAGES/CARPORTS: </span>
                    @if(isset($features_subgrp))
                        @foreach($features_subgrp as $feature)
                            @if($feature->option_name=='Garbage/Carports' && $feature->type=='checkbox' && $feature->multiselect_integer==0)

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
                                <span><input type="checkbox" {{$checked}}> {{$feature->name}}</span>
                            @endif
                        @endforeach
                    @endif
                    <span style="margin-left: 20px"># of Cars</span>
                    <span class="underline" style="display: inline-block; width: 20px">{{@$improvements->carport_no_of_cars??'_'}}</span>
                    <span><input type="checkbox"> Dirveway</span>
                    <span style="margin-left: 20px"># of Cars</span>
                    <span class="underline" style="display: inline-block; width: 20px">{{@$improvements->driveaway_no_of_cars??'_'}}</span>
                    <span style="margin-left: 20px"> Driveway Surface: </span>
                    <span class="underline" style="display: inline-block; width: 60px">{{$valuation->driveaway_surface??'_'}}</span>
                </div>
            </div>
            <div class="top-separator">
                <p>COMMENTS: {{@$valuation->comment_improvements}}</p>
                <span class="w-full underline" style="height: 8px; margin-bottom: 4px;"></span>
            </div>
            <div class="top-separator">
                <div class="check-row">
                    <span>INTERIOR REPAIRES/DAMAGE:</span>
                    <span><input type="checkbox" @if(@$improvements->interior_repairs_or_damage->value=='no') checked @endif> No</span>
                    <span><input type="checkbox" @if(@$improvements->interior_repairs_or_damage->value=='yes') checked @endif> Yes</span>
                </div>
                <div><span>{{@$improvements->interior_repairs_or_damage->comments}}</span></div>
                <span class="w-full underline" style="height: 16px; display: inline-block"></span>
            </div>

            <div class="check-row">
                <span>INTERIOR IMPROVEMENTS: </span>
                @if(isset($features_subgrp))
                    @foreach($features_subgrp as $feature)
                        @if($feature->option_name=='Interior Improvements' && $feature->type=='checkbox' && $feature->multiselect_integer==0)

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
                            <span><input type="checkbox" {{$checked}}> {{$feature->name}}</span>
                        @endif
                    @endforeach
                @endif
                <span style="margin-left: 20px">OVERALL CONDITION: </span>
                <span><input type="checkbox" @if(@$improvements->overal_interior_condition=='good') checked @endif> Good</span>
                <span><input type="checkbox" @if(@$improvements->overal_interior_condition=='average') checked @endif> Average</span>
                <span><input type="checkbox" @if(@$improvements->overal_interior_condition=='fair') checked @endif> Fair</span>
                <span><input type="checkbox" @if(@$improvements->overal_interior_condition=='poor') checked @endif> Poor</span>
                <span><input type="checkbox" @if(@$improvements->overal_interior_condition=='n/a') checked @endif> N/A</span>
            </div>
        </td>
    </tr>
</table>
<table border="0.1" class="content location-table" width="810px" >
    <tr >
        {{--<td width="20px" class="content-title-td" rowspan="16"> </td>--}}
        {{--<td width="76px">LEVEL</td>--}}
        {{--<td width="44px">BASEMENT</td>--}}
        {{--<td width="44px">GROUND</td>--}}
        {{--<td width="44px">FIRST</td>--}}
        {{--<td width="44px">SECOND</td>--}}
        {{--<td width="44px">THIRD</td>--}}

        @if(@$valuation_cost->show_in_pdf_cost==1)
            @php
            $visibility = 'visible';
            $width      ='76px';
            $width2      ='44px';
            @endphp
            @else
            @php
             $visibility = 'hidden';
             $width      ='120px';
             $width2      ='120px';

            @endphp
        @endif
        <td width="20px" class="content-title-td" rowspan="16"> </td>
        <td width="{{@$width}}">LEVEL</td>
        <td width="{{@$width2}}">BASEMENT</td>
        <td width="{{@$width2}}">GROUND</td>
        <td width="{{@$width2}}">FIRST</td>
        <td width="{{@$width2}}">SECOND</td>
        <td width="{{@$width2}}">THIRD</td>
        <td width="20px" class="content-title-td" rowspan="16"> </td>
        <td rowspan="16" class="vertical-top" style="visibility: {{@$visibility}}">
            <div class="pt-1 check-row">
                <span class="cost_header">SOURCE OF COST DATA: </span>
                <span>
                    <input type="checkbox" @if(@$valuation_cost->source=='manual') checked  @endif>
                    <span class="check-item"> MANUAL </span>
                </span>
                <span>
                    <input type="checkbox" @if(@$valuation_cost->source=='contractor') checked  @endif>
                    <span class="check-item"> CONTRACTOR </span>
                </span>
                <span>
                    <input type="checkbox" @if(@$valuation_cost->source=='other') checked  @endif>
                    <span class="check-item"> OTHER </span>
                </span>
                <span class="underline cost_data">_</span>
            </div>
            <div class="pt-1 check-row">
                <span class="cost_header">LAND VALUE: </span>
                <span class="underline land_value">{{@$land->land_area_net }} Sqft * {{@$valuation_cost->rate_sqft_land_area_net}}/sqft</span>
                <span class="underline rect_input" style="margin-left: 8px; width: 80px; display: inline-block">{{@number_format(str_replace(',', '', @$land->land_area_net) * str_replace(',', '', @$valuation_cost->rate_sqft_land_area_net))}}</span>
            </div>
            <div class="pt-1 check-row">
                <span class="cost_header">BUILDING: </span>
                <span class="land_value">COST NEW</span>
                <span class="depreciated_cost">DEPRECIATED COST</span>
            </div>
            <div class="pt-1 check-row">
                <span style="display: inline-block; width: 120px">COST: </span>
                <span class="underline" style="display: inline-block; width: 30px">{{@$valuation_cost->building??'_'}}</span>
                <span style="display: inline-block; width: 30px; text-align: center"> @ $ </span>
                <span class="underline" style="display: inline-block; width: 30px">{{@number_format(@$valuation_cost->building * @$valuation_cost->rate_sqft_building)}}</span>
                <span class="underline" style="display: inline-block; width: 60px; margin-left: 6px">$</span>
            </div>
            <div class="pt-1 check-row">
                <span class="cost_header">GARAGE: </span>
                <span class="underline" style="display: inline-block; width: 80px">{{@$valuation_cost->garages}}</span>
                <span class="underline" style="display: inline-block; width: 80px; margin-left: 20px">$ {{@number_format(@$valuation_cost->garages * @$valuation_cost->rate_sqft_garages)}}</span>
                <span class="underline" style="display: inline-block; width: 80px; margin-left: 18px">$</span>
            </div>
            <div class="pt-1 check-row">
                <span class="cost_header">BASEMENT FINISH: </span>
                <span class="underline" style="width: 284px; display: inline-block">$ {{@number_format(@$valuation_cost->basement_cost * @$valuation_cost->rate_sqft_basement)}}</span>
            </div>
            <div class="pt-1 check-row">
                <span class="underline" style="width: 202px; display: inline-block">_</span>
                <span class="underline" style="display: inline-block; width: 80px; margin-left: 20px">$</span>
                <span class="underline" style="display: inline-block; width: 80px; margin-left: 20px">$</span>
            </div>
            <div class="pt-1 check-row">
                <span class="cost_header">OTHER EXTRAS: </span>
                <span class="underline" style="display: inline-block; width: 80px">$ {{@number_format(@$valuation_cost->other_extra_1 * @$valuation_cost->rate_sqft_extra_1)}}</span>
                <span class="underline" style="display: inline-block; width: 80px; margin-left: 20px">$ {{@number_format(@$valuation_cost->other_extra_2 * @$valuation_cost->rate_sqft_extra_2)}}</span>
                <span class="underline" style="display: inline-block; width: 80px; margin-left: 20px">$ {{@number_format(@$valuation_cost->other_extra_3 * @$valuation_cost->rate_sqft_extra_3)}}</span>
            </div>
            <div class="pt-1 check-row">
                <span class="underline" style="width: 202px; display: inline-block">Uncompleted work @ 20% remaining</span>
                <span class="underline" style="display: inline-block; width: 80px; margin-left: 20px">$ </span>
                <span class="underline" style="display: inline-block; width: 80px; margin-left: 20px">$ </span>
            </div>
            <div class="pt-1 check-row">
                <span class="underline" style="width: 202px; display: inline-block">_</span>
                <span class="underline" style="display: inline-block; width: 80px; margin-left: 20px">$ </span>
                <span class="underline" style="display: inline-block; width: 80px; margin-left: 20px">$ </span>
            </div>
            <div class="pt-1 check-row">
                <span>TOTAL REPLACEMENT COST</span>
                <span class="underline" style="display: inline-block; width: 80px; margin-left: 100px">$ {{@number_format(@$valuation_cost->total_replacement_cost)}}</span>
            </div>
            <div class="pt-1 check-row">
                <span>LESS: ACCRUED DEPREECIATION</span>
                <span class="underline" style="width: 48px; display: inline-block; margin-left: 10px">{{@number_format(@$valuation_cost->less_accrued_depreciation)}}</span>
                <span class="underline" style="display: inline-block; width: 80px; margin-left: 20px">$ {{@number_format(@$valuation_cost->less_accrued_depreciation_total)}}</span>
                <span class="underline" style="display: inline-block; width: 80px; margin-left: 20px">$ </span>
            </div>
            <div class="pt-1 check-row">
                <span>INDICATED VALUE</span>
                <span class="underline" style="display: inline-block; width: 200px; margin-left: 20px">$ {{@number_format(@$valuation_cost->indicated_value)}}</span>
                <span class="underline" style="display: inline-block; width: 80px; margin-left: 20px">$</span>
            </div>
            <div class="pt-1 check-row">
                <span>VALUE BY THE COST APPROACH (rounded)</span>
                <span class="underline" style="display: inline-block; width: 104px; margin-left: 20px">_</span>
                <span class="underline" style="display: inline-block; width: 80px; margin-left: 20px">$ </span>
            </div>
            <p></p>
        </td>
    </tr>
    <tr class="data-tr">
        <td>ENTRANCE</td>
        <td>{{@$rooms[0]->basement_entrance}}</td>
        <td>{{@$rooms[0]->ground_entrance}}</td>
        <td>{{@$rooms[0]->first_entrance}}</td>
        <td>{{@$rooms[0]->second_entrance}}</td>
        <td>{{@$rooms[0]->third_entrance}}</td>
    </tr>
    <tr class="data-tr">
        <td>LIVING</td>
        <td>{{@$rooms[0]->basement_living}}</td>
        <td>{{@$rooms[0]->ground_living}}</td>
        <td>{{@$rooms[0]->first_living}}</td>
        <td>{{@$rooms[0]->second_living}}</td>
        <td>{{@$rooms[0]->third_living}}</td>
    </tr>
    <tr class="data-tr">
        <td>DINING</td>
        <td>{{@$rooms[0]->basement_dining}}</td>
        <td>{{@$rooms[0]->ground_dining}}</td>
        <td>{{@$rooms[0]->first_dining}}</td>
        <td>{{@$rooms[0]->second_dining}}</td>
        <td>{{@$rooms[0]->third_dining}}</td>
    </tr>
    <tr>
        <td>KITCHEN</td>
        <td>{{@$rooms[0]->basement_kitchen}}</td>
        <td>{{@$rooms[0]->ground_kitchen}}</td>
        <td>{{@$rooms[0]->first_kitchen}}</td>
        <td>{{@$rooms[0]->second_kitchen}}</td>
        <td>{{@$rooms[0]->third_kitchen}}</td>
    </tr>
    <tr>
        <td>FULL BATH</td>
        <td>{{@$rooms[0]->basement_full_bath}}</td>
        <td>{{@$rooms[0]->ground_full_bath}}</td>
        <td>{{@$rooms[0]->first_full_bath}}</td>
        <td>{{@$rooms[0]->second_full_bath}}</td>
        <td>{{@$rooms[0]->third_full_bath}}</td>
    </tr>
    <tr>
        <td>PART BATH</td>
        <td>{{@$rooms[0]->basement_part_bath}}</td>
        <td>{{@$rooms[0]->ground_part_bath}}</td>
        <td>{{@$rooms[0]->first_part_bath}}</td>
        <td>{{@$rooms[0]->second_part_bath}}</td>
        <td>{{@$rooms[0]->third_part_bath}}</td>
    </tr>
    <tr>
        <td>BEDROOM</td>
        <td>{{@$rooms[0]->basement_bedroom}}</td>
        <td>{{@$rooms[0]->ground_bedroom}}</td>
        <td>{{@$rooms[0]->first_bedroom}}</td>
        <td>{{@$rooms[0]->second_bedroom}}</td>
        <td>{{@$rooms[0]->third_bedroom}}</td>
    </tr>
    <tr>
        <td>FAMILY</td>
        <td>{{@$rooms[0]->basement_family}}</td>
        <td>{{@$rooms[0]->ground_family}}</td>
        <td>{{@$rooms[0]->first_family}}</td>
        <td>{{@$rooms[0]->second_family}}</td>
        <td>{{@$rooms[0]->third_family}}</td>
    </tr>
    <tr>
        <td>LAUNDRY</td>
        <td>{{@$rooms[0]->basement_laundry}}</td>
        <td>{{@$rooms[0]->ground_laundry}}</td>
        <td>{{@$rooms[0]->first_laundry}}</td>
        <td>{{@$rooms[0]->second_laundry}}</td>
        <td>{{@$rooms[0]->third_laundry}}</td>
    </tr>
    <tr>
        <td>OTHER</td>
        <td>{{@$rooms[0]->basement_other}}</td>
        <td>{{@$rooms[0]->ground_other}}</td>
        <td>{{@$rooms[0]->first_other}}</td>
        <td>{{@$rooms[0]->second_other}}</td>
        <td>{{@$rooms[0]->third_other}}</td>
    </tr>
    <tr>
        <td>GARAGE</td>
        <td>{{@$rooms[0]->basement_garage}}</td>
        <td>{{@$rooms[0]->ground_garage}}</td>
        <td>{{@$rooms[0]->first_garage}}</td>
        <td>{{@$rooms[0]->second_garage}}</td>
        <td>{{@$rooms[0]->third_garage}}</td>
    </tr>
    <tr>
        <td>PATIO</td>
        <td>{{@$rooms[0]->basement_patio}}</td>
        <td>{{@$rooms[0]->ground_patio}}</td>
        <td>{{@$rooms[0]->first_patio}}</td>
        <td>{{@$rooms[0]->second_patio}}</td>
        <td>{{@$rooms[0]->third_patio}}</td>
    </tr>
    <tr>
        <td>{{@$rooms[0]->other1}}</td>
        <td>{{@$rooms[0]->basement_other1}} </td>
        <td>{{@$rooms[0]->ground_other1}}</td>
        <td>{{@$rooms[0]->first_other1}}</td>
        <td>{{@$rooms[0]->second_other1}}</td>
        <td>{{@$rooms[0]->third_other1}}</td>
    </tr>
    <tr>
        <td>{{@$rooms[0]->other2}}</td>
        <td>{{@$rooms[0]->basement_other2}}</td>
        <td>{{@$rooms[0]->ground_other2}}</td>
        <td>{{@$rooms[0]->first_other2}}</td>
        <td>{{@$rooms[0]->second_other2}}</td>
        <td>{{@$rooms[0]->third_other2}}</td>
    </tr>
    <tr>
        <td>TOTAL ROOMS</td>
        <td>{{@$rooms[0]->basement_total}}</td>
        <td>{{@$rooms[0]->ground_total}}</td>
        <td>{{@$rooms[0]->first_total}}</td>
        <td>{{@$rooms[0]->second_total}}</td>
        <td>{{@$rooms[0]->third_total}}</td>
    </tr>
</table>
<table>
    <tr>
        <td style="width: 340px"><div class="text-left">Page 2 of 15</div></td>
        <td><div class="text-center"></div></td>
        <td style="width: 340px"><div class="text-right"></div></td>
    </tr>
</table>

</body>
@if(@$valuation->show_in_pdf1==1)
<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
    <title></title>
    <style>
        @page {
            margin-top: 0.2in;
            margin-left: 0.1in;
            margin-right: 0.1in;
            margin-bottom: 0;
            padding: 0;
        }

        html,body{
            /* height:297mm; */
            width:100%;
            font-size: 10px;
        }
        .title3{
            font-size: 16px;
            text-align: center;
            font-weight: bold;
        }
        .caption3{
            font-size: 12px;
            margin-bottom: 4px;
            height: 16px;
        }
        .caption3 span{
            display: inline-block;
            vertical-align: bottom;
        }
        .caption_no3{
            width: 100px;
            vertical-align: bottom;
            display: inline-block;
        }

        .content-title3 {
            position: absolute;
            transform: rotate(-90deg);
            -webkit-transform: rotate(-90deg);
            -moz-transform:rotate(-90deg);
            -ms-transform:rotate(-90deg);
            -o-transform:rotate(-90deg);
            transform-origin: 50%;
            /* position: absolute; */
            transform: rotate(270turn);

            /*!* left: -16mm;   *!*/
            white-space: nowrap;
            /*writing-mode: vertical-lr;*/
            /*transform: rotate(-90deg);*/
        }
        .title-direct-comparison{
            left:-68px;
            top: 460px;
        }
        .title-expose{
            left:-12px;
            top: 910px;
        }
        .title-reconci{
            left:-28px;
            top: 1020px;
        }
        .content3 {
            border-spacing: 0.1px;
        }

        .content3 .text-left {
            text-align: left;
        }
        .content3 .text-center {
            text-align: center;
        }
        .content3 .text-right {
            text-align: right;
        }
        .content3 .h-18{
            height: 12px;
        }
        .content3 .w-120{
            width: 120px;
        }
        .content3 h5 {
            text-align: center;
        }

        .content3 .border-1 {
            border-top: solid 1px black;
        }
        /* .table-content {
            width: 500px;
        }
    */
        .content3-title-td {
            /* background: grey; */
            width: 20px;
            background: #c9c9c9;
            position: relative;
        }

        .content3 tr td{
            min-height: 13px;
            height: 13px;
        }
        .content3 .table-content{
            padding: 8px;
            vertical-align: top;
        }
        .content3 .check-row span, .under-row span{
            vertical-align: middle;
        }
        .content3 .dist-input{
            display: inline-block;
            width: 40px;
            text-align: center;
        }
        .content3 .input-box{
            display: inline-block;
            width: 48px;
            border: solid 1px;
            text-align: right;
            height: 16px;
            margin-top: 2px;
        }
        .content3 .input-all{
            display: inline-block;
            border: solid 1px;
            width: 76px;
            height: 16px;
            margin-top: 2px;
            padding: 1px;
        }
        .content3 .detach-container{
            position: relative;
        }
        .content3 .detach-label{
            position:absolute;
            left: 4px;
            top: 4px
        }
        .content3 .split-td{
            display: inline-block;
            width: 38px;
            border-right: dashed 1px;
            text-align: center;
            height: 14px;
        }
        .content3 .split-right{
            display: inline-block;
            width: 38px;
            text-align: center;
            height: 14px;
        }
        .content3 .unit{
            display: inline-block;
            width: 28px;
            border: solid 1px;
            margin-top: 2px;
        }
        .content3 p {
            margin-top: 4px;
            margin-bottom: 4px;
        }
        .content3 .vertical-top {
            vertical-align: top;
        }
        .content3 .underline{
            border-bottom: dashed 1px;
        }
        .content3 .ver-middle{
            vertical-align: middle;
        }
        .content3 .mt-2{
            margin-top: 8px;
        }
        .content3 .mb-2{
            margin-bottom: 2px;
        }
        .content3 .pl-4{
            padding-left: 16px;
        }
        .content3 .w-full{
            width: 100%;
            display: inline-block;
        }
        .content3 .vertical-middle{
            vertical-align: middle !important;
        }
        .content3 .vertical-bottom{
            vertical-align: bottom !important;
        }
        .content3 ul{
            padding: 0;
        }
        .content3 ul li{
            list-style-type: none;
        }
    </style>
</head>

<body>
<!-- <h1></h1>
    <label class="content"></label> -->
<div class="title3 mb-2"><span>RESIDENTIAL FULL APPRAISAL REPORT</span></div>

<div class="caption3">
    <span style="width: 480px; display: inline-block"></span>
    {{--    <span style="width: 50px"></span>--}}
    {{--    <span class="underline pl-4 caption_no3"></span>--}}
    {{--    <span style="width: 50px"></span>--}}
    {{--    <span class="underline pl-4 caption_no3"></span>--}}
</div>

<div class="content-title3 title-direct-comparison">DIRECT COMPARISON APPROACH</div>
<div class="content-title3 title-expose">EXPOSURE</div>
<div class="content-title3 title-reconci">RECONCILIATION</div>
<table class="content3" border="1">


    <tr>
        <td class="content3-title-td" rowspan="30">
        </td>
        <td rowspan="2" colspan="2" class="text-center">SUBJECT</td>
        <td colspan="2">COMPARABLE NO.1</td>
        <td colspan="2">COMPARABLE NO.2</td>
        <td colspan="2">COMPARABLE NO.3</td>
    </tr>
    <tr>
        <td class="text-center">Description</td>
        <td class="text-center">$ Adjustment</td>
        <td class="text-center">Description</td>
        <td class="text-center">$ Adjustment</td>
        <td class="text-center">Description</td>
        <td class="text-center">$ Adjustment</td>
    </tr>
    <tr>
        <td colspan="2">
            <ul>
                <li><span class="d-inline-block h-18 w-120 vertical-bottom"></span></li>
                <li><span class="d-inline-block h-18 w-120 vertical-bottom"></span></li>
                <li><span class="d-inline-block h-18 w-120 vertical-bottom">{{@$comparables[0]->property_address}}</span></li>
            </ul>
        </td>
        <td colspan="2">
            <ul>
                <li><span class="d-inline-block h-18 w-120 vertical-bottom"></span></li>
                <li><span class="d-inline-block h-18 w-120 vertical-bottom"></span></li>
                <li><span class="d-inline-block h-18 w-120 vertical-bottom">{{@$comparables[0]->comparable1_address}}</span></li>
            </ul>
        </td>
        <td colspan="2">
            <ul>
                <li><span class="d-inline-block h-18 w-120 vertical-bottom"></span></li>
                <li><span class="d-inline-block h-18 w-120 vertical-bottom"></span></li>
                <li><span class="d-inline-block h-18 w-120 vertical-bottom">{{@$comparables[0]->comparable2_address}}</span></li>
            </ul>
        </td>
        <td colspan="2">
            <ul>
                <li><span class="d-inline-block h-18 w-120 vertical-bottom"></span></li>
                <li><span class="d-inline-block h-18 w-120 vertical-bottom"></span></li>
                <li><span class="d-inline-block h-18 w-120 vertical-bottom">{{@$comparables[0]->comparable3_address}}</span></li>
            </ul>
        </td>
    </tr>
    <tr>
        <td>Latitude: </td>
        <td>Longitude: </td>
        <td>Latitude: </td>
        <td>Longitude: </td>
        <td>Latitude: </td>
        <td>Longitude: </td>
        <td>Latitude: </td>
        <td>Longitude: </td>
    </tr>
    <tr>
        <td>Approx. Dist. From Sub. </td>
        <td>{{@$comparables[0]->property_distance_from_subject}}</td>
        <td><span class="dist-input">{{@$comparables[0]->comparable1_distance}}</span>KM </td>
        <td>{{@$comparables[0]->comparable1_distance_from_subject}}</td>
        <td><span class="dist-input">{{@$comparables[0]->comparable2_distance}}</span>KM </td>
        <td>{{@$comparables[0]->comparable2_distance_from_subject}}</td>
        <td><span class="dist-input">{{@$comparables[0]->comparable3_distance}}</span>KM </td>
        <td>{{@$comparables[0]->comparable3_distance_from_subject}}</td>
    </tr>
    <tr>
        <td>DATE OF SALE</td>
        <td>{{@$comparables[0]->property_date_of_sale}}</td>
        <td>{{@$comparables[0]->comparable1_datesale}}</td>
        <td>{{@$comparables[0]->comparable1_date_of_sale}}</td>
        <td>{{@$comparables[0]->comparable2_datesale}}</td>
        <td>{{@$comparables[0]->comparable2_date_of_sale}}</td>
        <td>{{@$comparables[0]->comparable3_datesale}}</td>
        <td>{{@$comparables[0]->comparable3_date_of_sale}}</td>
    </tr>
    <tr>
        <td>SALE PRICE</td>
        <td>{{@$comparables[0]->property_sale_price}}</td>
        <td>{{@$comparables[0]->comparable1_sale_price}}</td>
        <td>{{@$comparables[0]->comparable1_second_sale_price}}</td>
        <td>{{@$comparables[0]->comparable2_sale_price}}</td>
        <td>{{@$comparables[0]->comparable2_second_sale_price}}</td>
        <td>{{@$comparables[0]->comparable3_sale_price}}</td>
        <td>{{@$comparables[0]->comparable3_second_sale_price}}</td>
    </tr>
    <tr>
        <td>SOURCE</td>
        <td>{{@$comparables[0]->property_source}}</td>
        <td>{{@$comparables[0]->comparable1_source}} </td>
        <td>{{@$comparables[0]->comparable1_source2}} </td>
        <td>{{@$comparables[0]->comparable2_source}} </td>
        <td>{{@$comparables[0]->comparable2_source2}} </td>
        <td>{{@$comparables[0]->comparable3_source}} </td>
        <td>{{@$comparables[0]->comparable3_source3}} </td>
    </tr>
    <tr>
        <td>COMPARABLE TYPE</td>
        <td>{{@$comparables[0]->property_comparable_type}} </td>
        <td>{{@$comparables[0]->comparable1_type}} </td>
        <td>{{@$comparables[0]->comparable1_type2}}</td>
        <td>{{@$comparables[0]->comparable2_type}}</td>
        <td>{{@$comparables[0]->comparable2_type2}}</td>
        <td>{{@$comparables[0]->comparable3_type}} </td>
        <td>{{@$comparables[0]->comparable3_type2}}</td>
    </tr>
    <tr>
        <td>DAYS ON MARKET</td>
        <td></td>
        <td><span class="input-box"></span><span style="vertical-align: middle"> Days</span></td>
        <td></td>
        <td><span class="input-box"></span><span style="vertical-align: middle"> Days</span></td>
        <td></td>
        <td><span class="input-box"></span><span style="vertical-align: middle"> Days</span></td>
        <td></td>
    </tr>
    <tr>
        <td>LOCATION</td>
        <td>{{@$comparables[0]->property_location}}</td>
        <td>{{@$comparables[0]->comparable1_location}}</td>
        <td>{{@$comparables[0]->comparable1_location2}}</td>
        <td>{{@$comparables[0]->comparable2_location}}</td>
        <td>{{@$comparables[0]->comparable2_location2}}</td>
        <td>{{@$comparables[0]->comparable3_location}}</td>
        <td>{{@$comparables[0]->comparable3_location3}}</td>
    </tr>
    <tr>
        <td>SITE DIMENSIONS</td>
        <td><span style="width: 40px; display: inline-block"></span> <span class="unit">M</span></td>
        <td><span class="input-all" style="width: 76px"></span></td>
        <td></td>
        <td><span class="input-all" style="width: 76px"></span></td>
        <td></td>
        <td><span class="input-all" style="width: 76px"></span></td>
        <td></td>
    </tr>
    <tr>
        <td>SITE AREA</td>
        <td><span style="width: 40px; display: inline-block">{{@$comparables[0]->property_site_area}}</span> <span class="unit">SQFT</span></td>
        <td>{{@$comparables[0]->comparable1_site_area}}</td>
        <td>{{@$comparables[0]->comparable1_site_area2}}</td>
        <td>{{@$comparables[0]->comparable1_site_area}}</td>
        <td>{{@$comparables[0]->comparable2_site_area2}}</td>
        <td>{{@$comparables[0]->comparable3_site_area}}</td>
        <td>{{@$comparables[0]->comparable3_site_area2}}</td>
    </tr>
    <tr>
        <td>BUILDING TYPE</td>
        <td>{{@$comparables[0]->property_building_type}}</td>
        <td><div class="detach-container"><span class="input-all"></span><span class="detach-label">{{@$comparables[0]->comparable1_building_type}}</span></div></td>
        <td>{{@$comparables[0]->comparable1_building_type2}}</td>
        <td><div class="detach-container"><span class="input-all"></span><span class="detach-label">{{@$comparables[0]->comparable2_building_type}}</span></div></td>
        <td>{{@$comparables[0]->comparable1_building_type2}}</td>
        <td><div class="detach-container"><span class="input-all"></span><span class="detach-label">{{@$comparables[0]->comparable3_building_type}}</span></div></td>
        <td>{{@$comparables[0]->comparable3_building_type3}}</td>
    </tr>
    <tr>
        <td>DESIGN/STYLE</td>
        <td>{{@$comparables[0]->property_design_style}}</td>
        <td><div class="detach-container"><span class="input-all"></span><span class="detach-label">{{@$comparables[0]->comparable1_design_style}}</span></div></td>
        <td>{{@$comparables[0]->comparable1_design_style2}}</td>
        <td><div class="detach-container"><span class="input-all"></span><span class="detach-label">{{@$comparables[0]->comparable2_design_style}}</span></div></td>
        <td>{{@$comparables[0]->comparable2_design_style2}}</td>
        <td><div class="detach-container"><span class="input-all"></span><span class="detach-label">{{@$comparables[0]->comparable3_design_style}}</span></div></td>
        <td>{{@$comparables[0]->comparable3_design_style}}3</td>
    </tr>
    <tr>
        <td>AGE/CONDITION</td>
        <td><span class="split-td">{{@$comparables[0]->property_age}}</span></td>
        <td><span class="split-td">{{@$comparables[0]->comparable1_age}}</span></td>
        <td>{{@$comparables[0]->comparable1_age2}}</td>
        <td><span class="split-td">{{@$comparables[0]->comparable2_age}}</span></td>
        <td>{{@$comparables[0]->comparable2_age2}}</td>
        <td><span class="split-td">{{@$comparables[0]->comparable3_age}}</span></td>
        <td>{{@$comparables[0]->comparable3_age2}}</td>
    </tr>
    <tr>
        <td>GROSS LIVING AREA</td>
        <td><span style="width: 40px; display: inline-block">{{@$comparables[0]->property_gross_living_area}}</span> <span class="unit">SOFT</span></td>
        <td><span style="width: 40px; display: inline-block">{{@$comparables[0]->comparable1_gross_living_area}}</span> <span class="unit">SOFT</span></td>
        <td>{{@$comparables[0]->comparable1_gross_living_area2}}</td>
        <td><span style="width: 40px; display: inline-block">{{@$comparables[0]->comparable2_gross_living_area}}</span> <span class="unit">SOFT</span></td>
        <td>{{@$comparables[0]->comparable2_gross_living_area2}}</td>
        <td><span style="width: 40px; display: inline-block">{{@$comparables[0]->comparable3_gross_living_area}}</span> <span class="unit">_</span></td>
        <td>{{@$comparables[0]->comparable3_gross_living_area2}}</td>
    </tr>
    <tr>
        <td></td>
        <td><span class="split-td" style="margin-top: 2px">Total</span><span class="split-right" style="margin-top: 2px">Bdrms</span></td>
        <td><span class="split-td" style="margin-top: 2px">Total</span><span class="split-right" style="margin-top: 2px">Bdrms</span></td>
        <td></td>
        <td><span class="split-td" style="margin-top: 2px">Total</span><span class="split-right" style="margin-top: 2px">Bdrms</span></td>
        <td></td>
        <td><span class="split-td" style="margin-top: 2px">Total</span><span class="split-right" style="margin-top: 2px">Bdrms</span></td>
        <td></td>
    </tr>
    <tr>
        <td>ROOM COUNT</td>
        <td><span class="split-td" style="margin-top: 2px"></span><span class="split-right" style="margin-top: 2px">{{@$comparables[0]->property_bedroom}}</span></td>
        <td><span class="split-td" style="margin-top: 2px"></span><span class="split-right" style="margin-top: 2px">{{@$comparables[0]->comparable1_bedroom}}</span></td>
        <td>{{@$comparables[0]->comparable1_bedroom2}}</td>
        <td><span class="split-td" style="margin-top: 2px"></span><span class="split-right" style="margin-top: 2px">{{@$comparables[0]->comparable2_bedroom}}</span></td>
        <td>{{@$comparables[0]->comparable2_bedroom2}}</td>
        <td><span class="split-td" style="margin-top: 2px"></span><span class="split-right" style="margin-top: 2px">{{@$comparables[0]->comparable3_bedroom}}</span></td>
        <td>{{@$comparables[0]->comparable3_bedroom3}}</td>
    </tr>
    <tr>
        <td>BATHROOM COUNT</td>
        <td class="text-center">{{@$comparables[0]->property_bathrooms}}</td>
        <td class="text-center">{{@$comparables[0]->comparable1_bathrooms}}</td>
        <td>{{@$comparables[0]->comparable1_bathrooms2}}</td>
        <td>{{@$comparables[0]->comparable2_bathrooms}}</td>
        <td>{{@$comparables[0]->comparable2_bathrooms2}}</td>
        <td>{{@$comparables[0]->comparable3_bathrooms}}</td>
        <td>{{@$comparables[0]->comparable3_bathrooms3}}</td>
    </tr>
    <tr>
        <td>BASEMENT</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td>PARKING</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td>DRIVEWAY</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td>_</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td>_</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td>_</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td>_</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td colspan="2">ADJUSTMENTS(Gross/NET)</td>
        <td><span class="split-td" style="margin-top: 2px">{{@$comparables[0]->comparable1_adjustments}}</span><span class="split-right" style="margin-top: 2px">{{@$comparables[0]->comparable1_adjustments2}}</span></td>
        <td></td>
        <td><span class="split-td" style="margin-top: 2px">{{@$comparables[0]->comparable2_adjustments}}</span><span class="split-right" style="margin-top: 2px">{{@$comparables[0]->comparable2_adjustments2}}</span></td></td>
        <td></td>
        <td><span class="split-td" style="margin-top: 2px">{{@$comparables[0]->comparable3_adjustments}}</span><span class="split-right" style="margin-top: 2px">{{@$comparables[0]->comparable1_adjustments2}}</span></td>
        <td></td>
    </tr>
    <tr>
        <td colspan="2">ADJUSTED VALUES</td>
        <td colspan="2">{{@$comparables[0]->comparable1_adjust_price}}</td>
        <td colspan="2">{{@$comparables[0]->comparable2_adjust_price}}</td>
        <td colspan="2">{{@$comparables[0]->comparable3_adjust_price}}</td>
    </tr>

    <tr>
        <td colspan="8">
            <p>CONCLUSIONS:</p>
            <p>Based on the current state of the property, market conditions and the comparatives available I estimate the Market value is BD5$496,000 (rounded) and to be $660,000 (rounded) upon completion of proposed work. A forced sale value at 85% of 496,000 or 422,000 (rounded) applicable for a 6 month period only. Please note any period there after the market would need to be reassessed.</p>
            <span class="w-full underline" style="display: inline-block; height: 14px"></span>
            <div class="mt-2">
                <span class="ver-middle">Market Rent Required: </span>
                @if(isset($features_subgrp))
                    @foreach($features_subgrp as $subgrp)
                        @if($subgrp->option_name=='Market Rent Required' && $subgrp->type=='checkbox' && $subgrp->multiselect_integer==0)
                            <span class="ver-middle"><input type="radio" name="rent_required" value="0" @if(@$comparable_notes->market_rent==$subgrp->id) checked @endif> {{$subgrp->name}}</span>
                        @endif
                    @endforeach
                @endif
            </div>
            <span class="w-full underline" style="display: inline-block; height: 24px"></span>
            <div class="mt-2" >
                <span class="ver-middle">Has the subject sold in past 3 years?: </span>
                @if(isset($features_subgrp))
                    @foreach($features_subgrp as $subgrp)
                        @if($subgrp->option_name=='Has the subject sold in past 3 years' && $subgrp->type=='checkbox' && $subgrp->multiselect_integer==0)
                            <span class="ver-middle"><input type="radio" name="rent_required" value="1" @if(@$comparable_notes->subject_sold==$subgrp->id) checked @endif> {{$subgrp->name}}</span>
                        @endif
                    @endforeach
                @endif
                <span class="ver-middle">Currently Listed? </span>
                @if(isset($features_subgrp))
                    @foreach($features_subgrp as $subgrp)
                        @if($subgrp->option_name=='Currently Listed' && $subgrp->type=='checkbox' && $subgrp->multiselect_integer==0)
                            <span class="ver-middle"><input type="radio" name="rent_required" value="1" @if(@$comparable_notes->currently_listed==$subgrp->id) checked @endif> {{$subgrp->name}}</span>
                        @endif
                    @endforeach
                @endif
            </div>
            <span style="font-size: 9px"> SALES HISTORY - ANALYSIS OF KNOWN CURRENT AGREEMENTS FOR SALE, PRIOR SALES, OPTIONS, LISTINGS OR MARKETING OF THE SUBJECTL: (minimum of 3 years)</span>
            <div class="w-full underline" style="display: inline-block; height: 24px"></div>
            <div class="mt-2 check-row">
                <span class="ver-middle">VALUE BY THE DIRECT COMPARISON APPROACH (rounded):    </span>
                <span class="underline ver-middle" style="display: inline-block; width: 80px">{{@$comparables[0]->value_by_comparison}}</span>
                <span class="ver-middle pl-4"><input type="checkbox" checked> As Is</span>
            </div>
        </td>
    </tr>

    <tr>
        <td class="content3-title-td"></td>
        <td colspan="8" style="height: 70px">
            <div>
                <span class="ver-middle">Comment on Reasonable Exposure Time: </span>
                @if(isset($features_subgrp))
                    @foreach($features_subgrp as $subgrp)
                        @if($subgrp->option_name=='Exposure' && $subgrp->type=='checkbox' && $subgrp->multiselect_integer==0)
                            <span class="ver-middle"><Input type="radio" name="exposure_time" value="0" @if(@$comparable_notes->exposure==$subgrp->id) checked @endif>{{$subgrp->name}}</span>
                        @endif
                    @endforeach
                @endif
            </div>
            <p>
                It is expected given the current state of the market that the property could take in the region of +/- 6months for reasonable and fair offers
            </p>
            <span class="w-full underline" style="display: inline-block; height: 14px"></span>
        </td>
    </tr>
    <tr>
        <td class="content3-title-td"></td>
        <td colspan="8" style="height: 110px">
            <p>
                RECONCILIATION AND FINAL ESTIMATE OF VALUE: (This box must include a reasonable and clear rational for how you arrived at the value)
            </p>
            <p>
                Market Value is the estimated amount of which a property should exchange on that date of Valuation between a willing buyer and a writing seller in an arm`s-length transaction after proper marketing wherein the parties had each acted knowledgeably, prudently and without compulsion.
            </p>
            <span class="w-full underline" style="display: inline-block; height: 14px">{{@$comparable_notes->reconciliation}}</span>
            <p>
                <span class="ver-middle">AS A RESULT OF MY APPRAISAL AND ANALYSIS OF ALL APPLICABLE DATA AND RELEVANT FACTORS, IT IS MY CONCLUSION THAT THE MARKET VALUE OF THE INTEREST IN THE SUBJECT PROPERTY AS OF</span>
                <span class="underline ver-middle" style="display: inline-block; width: 80px"><?php echo date('Y-m-d');?></span>
                <span class="ver-middle">(Effective Date of the Appraisal) IS</span>
                <span class="ver-middle"><input class="vertical-middle" type="checkbox" checked><span class="vertical-middle">As Is $ </span></span>
                <span class="underline vertical-middle" style="display: inline-block; width: 80px">_</span>
                <span class="ver-middle"><input class="vertical-middle" type="checkbox" checked><span class="vertical-middle">As Complete $ </span></span>
                <span class="underline vertical-middle" style="display: inline-block; width: 80px">_</span>
            </p>
            <span class="w-full underline" style="display: inline-block; height: 14px"></span>
            <div class="mt-2">
                <span class="ver-middle">THIS REPORT WAS COMPLETED ON :</span>
                <span class="underline ver-middle" style="display: inline-block; width: 400px"><?php echo date('Y-m-d');?></span>
                <span class="ver-middle">Forced Sale Value $</span>
                <span class="underline ver-middle" style="display: inline-block; width: 100px">_</span>
            </div>
        </td>
    </tr>
</table>
<table>
    <tr>
        <td style="width: 330px"><div class="text-left">Page 4 of 15</div></td>
        <td><div class="text-center"></div></td>
        <td style="width: 330px"><div class="text-right"></div></td>
    </tr>
</table>

</body>
@endif

{{-- LAND SALES DATA BEGIN--}}

@if(@$valuation->show_in_pdf==1)
    <head>
        <meta charset="utf-8">
        <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
        <title></title>
        <style>
            @page {
                margin-top: 0.2in;
                margin-left: 0.1in;
                margin-right: 0.1in;
                margin-bottom: 0;
                padding: 0;
            }

            html,body{
                /* height:297mm; */
                width:100%;
                font-size: 10px;
            }
            .title3{
                font-size: 16px;
                text-align: center;
                font-weight: bold;
            }
            .caption3{
                font-size: 12px;
                margin-bottom: 4px;
                height: 16px;
            }
            .caption3 span{
                display: inline-block;
                vertical-align: bottom;
            }
            .caption_no3{
                width: 100px;
                vertical-align: bottom;
                display: inline-block;
            }

            .content-title3 {
                position: absolute;
                transform: rotate(-90deg);
                -webkit-transform: rotate(-90deg);
                -moz-transform:rotate(-90deg);
                -ms-transform:rotate(-90deg);
                -o-transform:rotate(-90deg);
                transform-origin: 50%;
                /* position: absolute; */
                transform: rotate(270turn);

                /*!* left: -16mm;   *!*/
                white-space: nowrap;
                /*writing-mode: vertical-lr;*/
                /*transform: rotate(-90deg);*/
            }
            .title-direct-comparison{
                left:-68px;
                top: 460px;
            }
            .title-expose{
                left:-12px;
                top: 910px;
            }
            .title-reconci{
                left:-28px;
                top: 1020px;
            }
            .content3 {
                border-spacing: 0.1px;
            }

            .content3 .text-left {
                text-align: left;
            }
            .content3 .text-center {
                text-align: center;
            }
            .content3 .text-right {
                text-align: right;
            }
            .content3 .h-18{
                height: 12px;
            }
            .content3 .w-120{
                width: 120px;
            }
            .content3 h5 {
                text-align: center;
            }

            .content3 .border-1 {
                border-top: solid 1px black;
            }
            /* .table-content {
                width: 500px;
            }
        */
            .content3-title-td {
                /* background: grey; */
                width: 20px;
                background: #c9c9c9;
                position: relative;
            }

            .content3 tr td{
                min-height: 13px;
                height: 13px;
            }
            .content3 .table-content{
                padding: 8px;
                vertical-align: top;
            }
            .content3 .check-row span, .under-row span{
                vertical-align: middle;
            }
            .content3 .dist-input{
                display: inline-block;
                width: 40px;
                text-align: center;
            }
            .content3 .input-box{
                display: inline-block;
                width: 48px;
                border: solid 1px;
                text-align: right;
                height: 16px;
                margin-top: 2px;
            }
            .content3 .input-all{
                display: inline-block;
                border: solid 1px;
                width: 76px;
                height: 16px;
                margin-top: 2px;
                padding: 1px;
            }
            .content3 .detach-container{
                position: relative;
            }
            .content3 .detach-label{
                position:absolute;
                left: 4px;
                top: 4px
            }
            .content3 .split-td{
                display: inline-block;
                width: 38px;
                border-right: dashed 1px;
                text-align: center;
                height: 14px;
            }
            .content3 .split-right{
                display: inline-block;
                width: 38px;
                text-align: center;
                height: 14px;
            }
            .content3 .unit{
                display: inline-block;
                width: 28px;
                border: solid 1px;
                margin-top: 2px;
            }
            .content3 p {
                margin-top: 4px;
                margin-bottom: 4px;
            }
            .content3 .vertical-top {
                vertical-align: top;
            }
            .content3 .underline{
                border-bottom: dashed 1px;
            }
            .content3 .ver-middle{
                vertical-align: middle;
            }
            .content3 .mt-2{
                margin-top: 8px;
            }
            .content3 .mb-2{
                margin-bottom: 2px;
            }
            .content3 .pl-4{
                padding-left: 16px;
            }
            .content3 .w-full{
                width: 100%;
                display: inline-block;
            }
            .content3 .vertical-middle{
                vertical-align: middle !important;
            }
            .content3 .vertical-bottom{
                vertical-align: bottom !important;
            }
            .content3 ul{
                padding: 0;
            }
            .content3 ul li{
                list-style-type: none;
            }
            .title-land-cost{
                left:-68px;
                top: 280px;
            }


        </style>
    </head>

    <body>

    <div class="title mb-2"><span>RESIDENTIAL FULL APPRAISAL REPORT</span></div>
    <br><br>


    <div class="content-title title-land-cost">DIRECT COMPARISON APPROACH</div>
    <table class="content" border="1" style="width: 100%">
        <tr>
            <td class="content-title-td" rowspan="30">
            </td>
            <td rowspan="2" colspan="2" class="text-center">SUBJECT</td>
            <td colspan="2">COMPARABLE NO.1</td>
            <td colspan="2">COMPARABLE NO.2</td>
            <td colspan="2">COMPARABLE NO.3</td>
        </tr>
        <tr>
            <td class="text-center">Description</td>
            <td class="text-center">$ Adjustment</td>
            <td class="text-center">Description</td>
            <td class="text-center">$ Adjustment</td>
            <td class="text-center">Description</td>
            <td class="text-center">$ Adjustment</td>
        </tr>
        <tr>
            <td colspan="2"><div style="margin-top: 12px; padding: 2px"></div><div>{{@$comparables_land[0]->property_address}}</div></td>
            <td colspan="2"><div style="margin-bottom: 16px"></div>&nbsp;<div>{{@$comparables_land[0]->comparable1_address}}</div></td>
            <td colspan="2"><div style="margin-bottom: 16px"></div>&nbsp;<div></div><div>{{@$comparables_land[0]->comparable2_address}}</div></td>
            <td colspan="2"><div style="margin-bottom: 16px">&nbsp;</div><div></div><div>{{@$comparables_land[0]->comparable3_address}}</div></td>
        </tr>
        <tr>
            <td>Latitude: </td>
            <td>Longitude: </td>
            <td>Latitude: </td>
            <td>Longitude: </td>
            <td>Latitude: </td>
            <td>Longitude: </td>
            <td>Latitude: </td>
            <td>Longitude: </td>
        </tr>
        <tr>
            <td>Approx. Dist. From Sub. </td>
            <td>{{@$comparables_land[0]->property_distance_from_subject}}</td>
            <td><span class="dist-input">{{@$comparables_land[0]->comparable1_distance}}</span>KM </td>
            <td>{{@$comparables_land[0]->comparable1_distance_from_subject}}</td>
            <td><span class="dist-input">{{@$comparables_land[0]->comparable2_distance}}</span>KM </td>
            <td>{{@$comparables_land[0]->comparable2_distance_from_subject}}</td>
            <td><span class="dist-input">{{@$comparables_land[0]->comparable3_distance}}</span>KM </td>
            <td>{{@$comparables_land[0]->comparable3_distance_from_subject}}</td>
        </tr>
        <tr>
            <td>DATE OF SALE</td>
            <td>{{@$comparables_land[0]->property_date_of_sale}}</td>
            <td>{{@$comparables_land[0]->comparable1_datesale}}</td>
            <td>{{@$comparables_land[0]->comparable1_date_of_sale}}</td>
            <td>{{@$comparables_land[0]->comparable2_datesale}}</td>
            <td>{{@$comparables_land[0]->comparable2_date_of_sale}}</td>
            <td>{{@$comparables_land[0]->comparable3_datesale}}</td>
            <td>{{@$comparables_land[0]->comparable3_date_of_sale}}</td>
        </tr>
        <tr>
            <td>SALE PRICE</td>
            <td>{{@$comparables_land[0]->property_sale_price}}</td>
            <td>{{@$comparables_land[0]->comparable1_sale_price}}</td>
            <td>{{@$comparables_land[0]->comparable1_second_sale_price}}</td>
            <td>{{@$comparables_land[0]->comparable2_sale_price}}</td>
            <td>{{@$comparables_land[0]->comparable2_second_sale_price}}</td>
            <td>{{@$comparables_land[0]->comparable3_sale_price}}</td>
            <td>{{@$comparables_land[0]->comparable3_second_sale_price}}</td>
        </tr>
        <tr>
            <td>SOURCE</td>
            <td>{{@$comparables_land[0]->property_source}}</td>
            <td>{{@$comparables_land[0]->comparable1_source}} </td>
            <td>{{@$comparables_land[0]->comparable1_source2}} </td>
            <td>{{@$comparables_land[0]->comparable2_source}} </td>
            <td>{{@$comparables_land[0]->comparable2_source2}} </td>
            <td>{{@$comparables_land[0]->comparable3_source}} </td>
            <td>{{@$comparables_land[0]->comparable3_source3}} </td>
        </tr>
        <tr>
            <td>COMPARABLE TYPE</td>
            <td>{{@$comparables_land[0]->property_comparable_type}} </td>
            <td>{{@$comparables_land[0]->comparable1_type}} </td>
            <td>{{@$comparables_land[0]->comparable1_type2}}</td>
            <td>{{@$comparables_land[0]->comparable2_type}}</td>
            <td>{{@$comparables_land[0]->comparable2_type2}}</td>
            <td>{{@$comparables_land[0]->comparable3_type}} </td>
            <td>{{@$comparables_land[0]->comparable3_type2}}</td>
        </tr>
        <tr>
            <td>DAYS ON MARKET</td>
            <td></td>
            <td><span class="input-box"></span><span style="vertical-align: middle"> Days</span></td>
            <td></td>
            <td><span class="input-box"></span><span style="vertical-align: middle"> Days</span></td>
            <td></td>
            <td><span class="input-box"></span><span style="vertical-align: middle"> Days</span></td>
            <td></td>
        </tr>
        <tr>
            <td>LOCATION</td>
            <td>{{@$comparables_land[0]->property_location}}</td>
            <td>{{@$comparables_land[0]->comparable1_location}}</td>
            <td>{{@$comparables_land[0]->comparable1_location2}}</td>
            <td>{{@$comparables_land[0]->comparable2_location}}</td>
            <td>{{@$comparables_land[0]->comparable2_location2}}</td>
            <td>{{@$comparables_land[0]->comparable3_location}}</td>
            <td>{{@$comparables_land[0]->comparable3_location3}}</td>
        </tr>
        <tr>
            <td>SITE DIMENSIONS</td>
            <td><span style="width: 40px; display: inline-block"></span> <span class="unit">M</span></td>
            <td><span class="input-all" style="width: 76px"></span></td>
            <td></td>
            <td><span class="input-all" style="width: 76px"></span></td>
            <td></td>
            <td><span class="input-all" style="width: 76px"></span></td>
            <td></td>
        </tr>
        <tr>
            <td>SITE AREA</td>
            <td><span style="width: 40px; display: inline-block">{{@$comparables_land[0]->property_site_area}}</span> <span class="unit">SQFT</span></td>
            <td>{{@$comparables_land[0]->comparable1_site_area}}</td>
            <td>{{@$comparables_land[0]->comparable1_site_area2}}</td>
            <td>{{@$comparables_land[0]->comparable1_site_area}}</td>
            <td>{{@$comparables_land[0]->comparable2_site_area2}}</td>
            <td>{{@$comparables_land[0]->comparable3_site_area}}</td>
            <td>{{@$comparables_land[0]->comparable3_site_area2}}</td>
        </tr>



        <tr>
            <td colspan="2">ADJUSTMENTS(Gross/NET)</td>
            <td><span class="split-td" style="margin-top: 2px">{{@$comparables_land[0]->comparable1_adjustments}}</span><span class="split-right" style="margin-top: 2px">{{@$comparables_land[0]->comparable1_adjustments2}}</span></td>
            <td></td>
            <td><span class="split-td" style="margin-top: 2px">{{@$comparables_land[0]->comparable2_adjustments}}</span><span class="split-right" style="margin-top: 2px">{{@$comparables_land[0]->comparable2_adjustments2}}</span></td></td>
            <td></td>
            <td><span class="split-td" style="margin-top: 2px">{{@$comparables_land[0]->comparable3_adjustments}}</span><span class="split-right" style="margin-top: 2px">{{@$comparables_land[0]->comparable1_adjustments2}}</span></td>
            <td></td>
        </tr>
        <tr>
            <td colspan="2">ADJUSTED VALUES</td>
            <td colspan="2">{{@$comparables_land[0]->comparable1_adjust_price}}</td>
            <td colspan="2">{{@$comparables_land[0]->comparable2_adjust_price}}</td>
            <td colspan="2">{{@$comparables_land[0]->comparable3_adjust_price}}</td>
        </tr>

    </table>
    <table>
        <tr>
            <td style="width: 330px"><div class="text-left">Page 3 of 15</div></td>
            <td><div class="text-center"></div></td>
            <td style="width: 330px"><div class="text-right"></div></td>
        </tr>
    </table>

    </body>
@endif
{{-- LAND SALES DATA END--}}

<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
    <title></title>
    <style>
        .content-title4 {
            position: absolute;
            transform: rotate(-90deg);
            -webkit-transform: rotate(-90deg);
            -moz-transform:rotate(-90deg);
            -ms-transform:rotate(-90deg);
            -o-transform:rotate(-90deg);
            transform-origin: 50%;
            /* position: absolute; */
            transform: rotate(270turn);

            /*!* left: -16mm;   *!*/
            white-space: nowrap;
            /*writing-mode: vertical-lr;*/
            /*transform: rotate(-90deg);*/
        }
        .caption4{
            font-size: 12px;
            margin-bottom: 4px;
            height: 16px;
        }
        .caption4 span{
            display: inline-block;
            vertical-align: bottom;
        }
        .caption_no4{
            width: 100px;
            vertical-align: bottom;
            display: inline-block;
        }
        .title-general{
            left:-40px;
            top: 110px;
        }
        .title-limitations{
            left:-40px;
            top: 360px;
        }
        .title-conditions{
            left:-80px;
            top: 800px;
        }
    </style>
</head>

<body>
<!-- <h1></h1>
    <label class="content"></label> -->
<div class="title mb-2"><span>RESIDENTIAL FULL APPRAISAL REPORT</span></div>

<div class="caption4">
    <span style="width: 480px; display: inline-block"></span>
    {{--    <span style="width: 50px"></span>--}}
    {{--    <span class="underline pl-4 caption_no4"></span>--}}
    {{--    <span style="width: 50px"></span>--}}
    {{--    <span class="underline pl-4 caption_no4"></span>--}}
</div>

<div class="content-title4 title-general">GENERAL COMMENTS</div>
<div class="content-title4 title-limitations">SPECIAL LIMITATIONS</div>
<div class="content-title4 title-conditions" style="">STATEMENT OF LIMITING CONDITIONS</div>
<table class="content" border="1">
    <tr class="border-1">
        <td class="content-title-td" style="">
        </td>
        <td class="table-content" style="height: 150px;">
            <p>
                For the purpose of this appraisal report, the highest and best use is defined as that legaly permitted
                use for which there is a demand, and is most likely to produce the greatest net return, tangible or
                intangible to the subject property, while utilizing the property as a whole.
            </p>
            <p>
                The appraiser assumes that all information describing the insulation, and the water and sewer systems
                supplied by the owner of other sources, is correct. This information was not verified by the appraiser.
            </p>
        </td>
    </tr>
    <tr class="border-1">
        <td class="content-title-td">
        </td>
        <td class="table-content" style="height: 340px;">
            <p>
                {{@$comparable_notes->special_limitations}}
            </p>

        </td>
    </tr>
    <tr class="border-1">
        <td class="content-title-td">
        </td>
        <td class="table-content" style="height: 550px;">
            <p>{{@$comparable_notes->statement_limiting_conditions}}
            </p>


        </td>
    </tr>
</table>
<table>
    <tr>
        <td style="width: 340px"><div class="text-left">Page 4 of 15</div></td>
        <td><div class="text-center"></div></td>
        <td style="width: 340px"><div class="text-right"></div></td>
    </tr>
</table>

</body>

<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
    <title>Valuations</title>
    <style>
        .title-certification{
            left:-24px;
            top: 560px;
        }
        .caption4{
            font-size: 12px;
            margin-bottom: 4px;
            height: 16px;
        }
        .caption4 span{
            display: inline-block;
            vertical-align: bottom;
        }
        .caption_no4{
            width: 100px;
            vertical-align: bottom;
            display: inline-block;
        }
        .content4 {
            font-size: 10px;
            border-spacing: 0;
        }
        .content4 p {
            margin-top: 8px;
            margin-bottom: 8px;
        }
        .content4 .check-row span, .under-row span{
            vertical-align: middle;
        }
        .content4 .check-row .check-col-1{
            width: 380px;
            display: inline-block;
        }
        .content4 .check-row .check-col-2{
            width: 40px;
            display: inline-block;
        }
        .content4 .check-row .check-col-3{
            width: 40px;
            display: inline-block;
        }
        .content4 .attach-checklist .check-item:first-child{
            width: 98px;
            display: inline-block;
        }
        .content4 .attach-checklist > span:nth-child(2) > span{
            width: 184px;
            display: inline-block;
        }
        .content4 .attach-checklist > span:nth-child(3) > span{
            width: 132px;
            display: inline-block;
        }
        .content4 .attach-checklist > span:nth-child(4) > span{
            width: 100px;
            display: inline-block;
        }
        .content4 .attach-checklist > span:nth-child(5) > span{
            width: 100px;
            display: inline-block;
        }
        .content4 .password-row{
            vertical-align: middle;
        }
        .content4 .password-row span{
            vertical-align: middle;
            display: inline-block;
        }
        .content4 .appraiser_name{
            width: 316px;
            display: inline-block;
        }
        .content4 .appraiser_designation{
            width: 144px;
            display: inline-block;
        }
        .content4 .appraiser_member{
            width: 80px;
            display: inline-block;
        }
        .content4 .appraiser_date_signed{
            width: 274px;
            display: inline-block;
        }
        .content4 .appraiser_date_inspection{
            width: 238px;
            display: inline-block;
        }
        .content4 .appraiser_license{
            width: 200px;
            display: inline-block;
        }
        .content4 .under-row .under-col-1{
            width: 110px;
            display: inline-block;
        }
        .content4 .under-row .under-col-2{
            width: 640px;
            display: inline-block;
        }
        .content4 .under-row .under-col-21{
            width: 270px;
            display: inline-block;
        }
        .content4 .under-row .under-col-22{
            width: 60px;
            display: inline-block;
        }
        .content4 .under-row .under-col-23{
            width: 160px;
            display: inline-block;
        }
        .content4 .under-row .under-col-24{
            width: 60px;
            display: inline-block;
        }
        .content4 .under-row .under-col-25{
            width: 80px;
            display: inline-block;
        }
        .content4 .under-row .under-col-31{
            width: 120px;
            display: inline-block;
        }
        .content4 .under-row .under-col-32{
            width: 100px;
            display: inline-block;
        }
        .content4 .under-row .under-col-33{
            width: 80px;
            display: inline-block;
        }
        .content4 .pl-4{
            padding-left: 4px;
        }
        .content4 .pb-1{
            padding-bottom: 2px;
        }
        .content4 .w-full{
            width: 100%;
            display: inline-block;
        }
        .content4 .fw-b{
            font-weight: bold;
        }

    </style>
</head>

<body>
<!-- <h1></h1>
    <label class="content"></label> -->
<div class="title mb-2"><span>RESIDENTIAL FULL APPRAISAL REPORT</span></div>

<div class="caption4">
    <span style="width: 480px; display: inline-block"></span>
    {{--    <span style="width: 50px"></span><span class="underline pl-4 caption_no4"></span>--}}
    {{--    <span style="width: 50px"></span><span class="underline pl-4 caption_no4"></span>--}}
</div>

<div class="content-title title-certification">CERTIFICATION</div>
<table class="content4" border="1">
    <tr>
        <td class="content-title-td" rowspan="4">
        </td>
        <td class="table-content" style="height: 130px;">
            <div class="py-1">
                <p class="fw-b">
                    EXTRAORDINARY ASSUMPTIONS & LIMITING CONDITIONS
                </p>
                <div class="check-row">
                    <span class="check-col-1">
                        An extraordinary assumption or limiting condition has ben invoked in his appraisal report.
                    </span>
                    <span class="check-col-2"><input type="checkbox" @if(@$comparable_notes->assumptions_living_conditions=='yes') checked @endif> Yes</span>
                    <span class="check-col-3"><input type="checkbox" @if(@$comparable_notes->assumptions_living_conditions=='no') checked @endif> No</span>
                    <span class="check-col-4">
                        If yes, see attached addendum. _________________________________
                    </span>
                </div>
            </div>
            <div class="py-1">
                <p>
                    HYPOTHETICAL CONDITION
                </p>
                <div class="check-row">
                    <span class="check-col-1">
                        An hypothetical condition has been invoked in this appraisal report.
                    </span>
                    <span class="check-col-2"><input type="checkbox" @if(@$comparable_notes->hypothetical_conditions=='yes') checked @endif> Yes</span>
                    <span class="check-col-3"><input type="checkbox" @if(@$comparable_notes->hypothetical_conditions=='no') checked @endif> No</span>
                    <span class="check-col-4">
                        If yes, see attached addendum. _________________________________
                    </span>
                </div>
            </div>
            <div class="py-1">
                <p>
                    JURISDICTIONAL EXCEPTION
                </p>
                <div class="check-row">
                    <span class="check-col-1">
                        An jurisdictional exception has been invoked in this appraisal report.
                    </span>
                    <span class="check-col-2"><input type="checkbox" @if(@$comparable_notes->jursidical_exception=='yes') checked @endif> Yes</span>
                    <span class="check-col-3"><input type="checkbox" @if(@$comparable_notes->jursidical_exception=='no') checked @endif> No</span>
                    <span class="check-col-4">
                        If yes, see attached addendum. _________________________________
                    </span>
                </div>
            </div>
        </td>
    </tr>
    <tr>
        <td class="table-content" style="height: 280px;">
            <p>
                I certify that, to the best of my knowledge and belief.
            </p>
            <p>
                1. The statements of fact contained in this report are true and correct.
            </p>
            <p>
                2. The reported analyses, opinions and conclusions are limited only by the reported assumptions and limiting conditions amd are my personal, impartial and unbiased professional analyses, opinions and conclusions.
            </p>
            <p>
                3. I have no past, present or prospective interest or bias with respect to the property that is the subject of this report and no personal interest or bias with respect to the parties involved with this assignment, except as specified herein.
            </p>
            <p>
                4. My engagement in this assignment is not contingent upon developing or reporting a predetermined result, upon the amount of value estimate, upon a direction in value that favours the cause of the client, upon the attainment of a stipulated result or the occurrence of a subsequent event.
            </p>
            <p>
                5. My analyses, opinions and conclusions were developed, and this report has been prepared, in conformity local standards of professional practice.
            </p>
            <p>
                6. I have the knowledge and experience to complete this assignment competently.
            </p>
            <p>
                7. All mandatory Continuing Professional Development Program required by my designation have been fulfilled as at the date of this report.
            </p>
        </td>
    </tr>
    <tr>
        <td class="table-content" style="height: 100px;">
            <p class="fw-b">
                SUPERVISORY APPRAISER1S CERTIFICATION
            </p>
            <p>
                {{@$comparable_notes->supervisiory_appraiser_certification}}
            </p>
        </td>
    </tr>
    <tr>
        <td class="table-content" style="height: 490px;">
            <p class="fw-b">
                PROPERTY IDENTIFICATION
            </p>
            <div class="py-2">
                <div class="under-row">
                    <span class="under-col-1">
                        PROPERTY ADDRESS:
                    </span>
                    <span class="under-col-2 underline">
                        {{@$property->property_city}}  {{@$property->property_region}} {{@$property->property_county}}
                    </span>
                </div>
            </div>
            <div class="py-2">
                <div class="under-row">
                    <span class="under-col-1">
                        CITY:
                    </span>
                    <span class="under-col-21 underline">
                        {{@$property->property_city}}
                    </span>
                    <span class="under-col-22">
                        PARISH:
                    </span>
                    <span class="under-col-23 underline">
                     {{@$property->property_parish}}
                    </span>
                    <span class="under-col-24">
                        COUNTY:
                    </span>
                    <span class="under-col-25 underline">
                        {{@$property->property_county}}
                    </span>
                </div>
            </div>
            <div class="py-2">
                <div class="under-row">
                    <span class="under-col-1">
                        LEGAL DESCRIPTION:
                    </span>
                    <span class="under-col-2 underline">
                        {{$valuation->legal_decription}}
                    </span>
                </div>
            </div>
            <p style="font-size: 8px">
                AS A RESULT OF MY APPRAISAL AND ANALYSIS OF ALL APPLICABLE DATA AND RELEVANT FACTORS, IT IS MY CONCLUSION THAT THE MARKET VALUE OF THE INTEREST IN THE SUBJECT PROPERTY
            </p>
            <div>
                <div class="under-row">
                    <span class="py-1">
                        AS OF:
                    </span>
                    <span class="under-col-31 underline">
                        <?php echo date('Y-m-d')?>
                    </span>
                    <span class="py-1">
                        (Effective Date of the Appraisal) IS
                    </span>
                    <span class="py-1 vertical-middle">
                        <input class="vertical-middle" type="checkbox" checked>
                        <span class="vertical-middle">As Is</span>
                    </span>
                    <span class="under-col-32 underline">_</span>
                    <span class="py-1 vertical-middle">
                        <input class="vertical-middle" type="checkbox" checked>
                        <span class="vertical-middle">As Complete</span>
                    </span>
                    <span class="under-col-33 underline">_</span>
                </div>
            </div>

            <span class="w-full underline"  style="height: 12px">
            </span>

            <div style="margin-top: 44px">
                <span style="width: 350px; display: inline-block; margin: 8px">
                    <div style="border: solid 1px; padding: 4px; width: 350px; height: 74px">
                        <span style="height: 40px; width: 40px; display: inline-block; vertical-align: bottom">
                            APPRAISER SIGNATURE:
                        </span>
                        <div style="text-align: right">
                        @if(@$appraisers[0]->avatar!='')
                                <img src="{{@$appraisers[0]->avatar}}" width="50px">
                            @else
                                Locked
                            @endif
                        </div>
                    </div>
                    <div class="py-2 password-row">
                        <span>
                            Appraiser Password:
                        </span>
                        <span>

                        </span>
                    </div>
                    <div class="py-1 password-row">
                        <span>
                            Name:
                        </span>
                        <span class="underline appraiser_name">
{{@$appraise[0]->appraiser_first_name}} {{@$appraise[0]->appraiser_last_name}}
                        </span>
                    </div>
                    <div class="py-1 password-row">
                        <span>
                            DESIGNATION
                        </span>
                        <span class="underline appraiser_designation">_</span>
                        <span>
                            Member #
                        </span>
                        <span class="underline appraiser_member">_</span>
                    </div>
                    <div class="py-1 password-row">
                        <span>
                            DATE SIGNED:
                        </span>
                        <span class="underline appraiser_date_signed">
                            <?php echo date('Y-m-d')?>
                        </span>
                    </div>
                    <div class="py-1 password-row">
                        <span>
                            DATE OF INSPECTION:
                        </span>
                        <span class="underline appraiser_date_inspection">
                            <?php echo date('Y-m-d')?>
                        </span>
                    </div>
                    <div class="py-1 password-row">
                        <span>
                            LICENSE INFO (where applicable)
                        </span>
                        <span class="underline appraiser_license">_</span>
                    </div>
                    <div>
                        <p style="font-size: 8px">
                            NOTE: For this appraisal to be valid, an original or a password protected digital signature is required.
                        </p>
                    </div>
                </span>
                <span style="width: 360px; position: absolute;  margin-left:36px; top: -38px">
                    <div style="border: solid 1px; padding: 4px; width: 350px; height: 74px">
                        <span style="height: 40px; width: 40px; display: inline-block; vertical-align: bottom">
                            SUPERVISOR SIGNATURE:
                        </span>
                        <div style="text-align: right">
                            Locked
                        </div>
                    </div>
                    <div class="py-2 password-row">
                        <span >
                            Supervisor Password:
                        </span>
                        <span>_</span>
                    </div>
                    <div class="py-1 password-row">
                        <span >
                            Name:
                        </span>
                        <span class="underline appraiser_name">
                            {{@$supervisor[0]->supervisor_first_name}} {{@$supervisor[0]->supervisor_last_name}}
                        </span>
                    </div>
                    <div class="py-1 password-row">
                        <span>
                            DESIGNATION
                        </span>
                        <span class="underline appraiser_designation">_</span>
                        <span class="py-1">
                            Member #
                        </span>
                        <span class="underline appraiser_member">_</span>
                    </div>
                    <div class="py-1 password-row">
                        <span >
                            DATE SIGNED:
                        </span>
                        <span class="underline appraiser_date_signed">
                           <?php echo date('Y-m-d')?>
                        </span>
                    </div>
                    <div class="py-1 password-row">
                        <span>
                            DATE OF INSPECTION:
                        </span>
                        <span class="underline appraiser_date_inspection">
                     <?php echo date('Y-m-d')?>
                        </span>
                    </div>
                    <div class="py-1 password-row">
                        <span>
                            LICENSE INFO (where applicable)
                        </span>
                        <span class="underline appraiser_license">_</span>
                    </div>
                    <div>
                        <p style="font-size: 8px">
                            NOTE: For this appraisal to be valid, an original or a password protected digital signature is required.
                        </p>
                    </div>
                </span>
            </div>
            <div style="margin-top: -44px">
                <p class="fw-b">
                    ATTACHMENTS:
                </p>
            </div>
            <div class="check-row attach-checklist">
                @if(isset($attachment))
                    @for($j=0;$j<5;$j++)
                        @php
                            $selected ='';
                        @endphp
                        @if(@$attachments->attachments!='' || @$attachments->attachments!=NULL)
                            @for($i=0;$i<@(count(@$attachments->attachments));$i++)
                                @php
                                    if(@$attachments->attachments[$i]->id==$attachment[$j]->id)
                                    {
                                    $selected = 'checked';
                                    break;
                                    }
                                @endphp
                            @endfor
                        @endif
                        <span>
                    <input type="checkbox" {{$selected}}>
                    <span class="check-item">{{$attachment[$j]->name}}</span>
                </span>
                    @endfor
                @endif
            </div>
            <div class="check-row attach-checklist">
                @if(isset($attachment))
                    @for($j=5;$j<count($attachment);$j++)
                        @php
                            $selected ='';
                        @endphp
                        @if(@$attachments->attachments!='' || @$attachments->attachments!=NULL)
                            @for($i=0;$i<@(count(@$attachments->attachments));$i++)
                                @php
                                    if(@$attachments->attachments[$i]->id==$attachment[$j]->id)
                                    {
                                    $selected = 'checked';
                                    break;
                                    }
                                @endphp
                            @endfor
                        @endif
                        <span>
                    <input type="checkbox" {{$selected}}>
                    <span class="check-item">{{$attachment[$j]->name}}</span>
                </span>
                    @endfor
                @endif
                <span>
                    <input type="checkbox">
                    <span class="underline check-item">_</span>
                </span>
                <span>
                    <input type="checkbox">
                    <span class="underline check-item">_</span>
                </span>
                <span>
                    <input type="checkbox">
                    <span class="underline check-item">_</span>
                </span>
                <span>
                    <input type="checkbox">
                    <span class="underline check-item">_</span>
                </span>
            </div>
            <div class="check-row">
                <input type="checkbox">
                <span class="underline" style="width: 720px; display: inline-block">
                     _
                </span>
            </div>
        </td>
    </tr>
</table>
<table>
    <tr>
        <td style="width: 340px"><div class="text-left">Page 5 of 15</div></td>
        <td><div class="text-center"></div></td>
        <td style="width: 340px"><div class="text-right"></div></td>
    </tr>
</table>

</body>
@php $page=6; @endphp

@if(isset($attachments))
    @if(@$attachments->attachments!='' || @$attachments->attachments!=NULL)
        @for($i=0;$i<@(count(@$attachments->attachments));$i++)
            @if(@$attachments->attachments[$i]->value=='PHOTO ADDENDUM')
                @if($valuation->images!='')
<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
    <title></title>
    <style>
        .caption6{
            font-size: 12px;
            margin-bottom: 4px;
            height: 16px;
        }
        .caption_no6{
            width: 100px;
        }
        .caption6 span{
            vertical-align: bottom;
            display: inline-block;
        }
        .title-6-client{
            left:-4px;
            top: 88px;
        }
        .title-6-appraiser{
            left:388px;
            top: 88px;
        }
        .img-class img{
            border: 1px solid ;
            width:70%;
            padding: 20px;
        }
        .img-class{padding: 10px;width: 50%;display:inline-block;margin-bottom: 20px}
        .pd-10{padding: 10px;}
    </style>
</head>

<body>
<!-- <h1></h1>
    <label class="content"></label> -->
<div class="title mb-2"><span>RESIDENTIAL FULL APPRAISAL REPORT</span></div>

<div class="caption6">
    <span style="width: 120px;"></span>
    <span class="underline" style="width: 240px;"></span>
    <span style="width: 110px;"></span>
    {{--    <span style="width: 50px"></span>--}}
    {{--    <span class="underline pl-4 caption_no6"></span>--}}
    {{--    <span style="width: 50px"></span>--}}
    {{--    <span class="underline pl-4 caption_no6"></span>--}}
</div>

<div class="content-title title-6-client">CLIENT</div>
<div class="content-title title-6-appraiser">APPRAISER</div>

<table class="content" border="0.1">
    <tr>
        <td class="content-title-td">
        </td>
        <td class="table-content" style="width: 368px">
            <div class="py-1">
                <span class="client_head">CLIENT:</span>
                <span class="underline client_name">{{@$clients[0]->client_first_name}} {{@$clients[0]->client_last_name}}</span>
            </div>
            <div class="py-1">
                <span class="client_head">ATTENTION:</span>
                <span class="underline client_attention"></span>
            </div>
            <div class="py-1">
                <span class="client_head">ADDRESS:</span>
                <span class="underline client_address">{{@$clients[0]->client_address}}</span>
            </div>
            <div class="py-1">
                <span class="client_head">CITY:</span>
                <span class="underline client_city">{{@$clients[0]->client_city}}</span>
            </div>
            <div class="py-1">

                <span class="d-inline-block pl-4 pr-2">COUNTRY: </span>
                <span class="underline client_country">{{@$clients[0]->client_country}}</span>
                <span class="client_head">PARISH: </span>
                <span class="underline client_region">{{@$clients[0]->client_parish}}</span>
            </div>
            <div class="py-1">
                <span class="client_head">PHONE: </span>
                <span class="underline client_phone">{{@$clients[0]->client_phone}}</span>
                <span class="d-inline-block pl-4 pr-2">EMAIL: </span>
                <span class="underline client_email">{{@$clients[0]->client_email}}</span>
            </div>
        </td>
        <td class="content-title-td">
        </td>
        <td class="table-content" style="width: 368px">
            <div class="py-1">
                <span class="client_head">APPRAISER:</span>
                <span class="underline appraiser_name">{{@$appraise[0]->appraiser_first_name}}  {{@$appraise[0]->appraiser_last_name}} </span>
            </div>
            <div class="py-1">
                <span class="client_head">COMPANY:</span>
                <span class="underline appraiser_company">{{@$appraise[0]->appraiser_company_name}}</span>
            </div>
            <div class="py-1">
                <span class="client_head">ADDRESS:</span>
                <span class="underline client_address">{{@$appraise[0]->appraiser_address}}</span>
            </div>
            <div class="py-1">
                <span class="client_head">CITY:</span>
                <span class="underline client_city">{{@$appraise[0]->appraiser_city}}</span>
            </div>
            <div class="py-1">
                <span class="d-inline-block pl-4 pr-2">COUNTRY: </span>
                <span class="underline client_country">{{@$appraise[0]->appraiser_country}}</span>
                <span class="client_head">PARISH: </span>
                <span class="underline client_region">{{@$appraise[0]->appraiser_parish}}</span>
            </div>
            <div class="py-1">
                <span class="client_head">PHONE: </span>
                <span class="underline client_phone">{{@$appraise[0]->appraiser_phone}}</span>
                <span class="d-inline-block pl-4 pr-2">EMAIL: </span>
                <span class="underline client_email">{{@$appraise[0]->appraiser_email}}</span>
            </div>
        </td>
    </tr>
    <tr>
    </tr>
</table>

@php $page=6; @endphp

@if($valuation->images!='')
    @php $counter=0; @endphp
    @foreach(json_decode($valuation->images) as $image)
        <div style="padding:20px;text-align: center;width: 450px">
            <img src="{{$image->image}}" style="border: 1px solid;width: 450px;height: 400px">
            @foreach($features_subgrp as $feature)
                @if($feature->option_name=='Valuations Image Type' && $feature->type=='selectbox' && $feature->multiselect_integer==0)
                    <p style="font-size: 15px;border: 1px solid;padding: 10px">@if($image->title_id==$feature->id) {{$feature->name}} @endif</p>
                @endif
            @endforeach
        </div>
        @php $counter++; @endphp
        @if($counter == 2)
            <table>
                <tr>
                    <td style="width: 340px"><div class="text-left">Page {{ $page }} of 10</div></td>
                    <td><div class="text-center"></div></td>
                    <td style="width: 340px"><div class="text-right"></div></td>
                </tr>
            </table>
            <div class="page-break"/>
            @php $counter=0; $page++; @endphp
        @endif
    @endforeach
@endif

<table>
    <tr>
        <td style="width: 340px"><div class="text-left">Page {{ $page }} of 15</div></td>
        <td><div class="text-center"></div></td>
        <td style="width: 340px"><div class="text-right"></div></td>
    </tr>
</table>

</body>
                @endif
                @php break;@endphp
            @endif
        @endfor
    @endif
@endif

@php $page++; @endphp
<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
    <title></title>
    <style>
        .caption9 {
            font-size: 12px;
            margin-bottom: 4px;
            height: 16px;
        }
        .caption_no9 {
            width: 100px;
        }
        .caption9 span {
            display: inline-block;
            vertical-align: bottom;
        }
        .title-items-addendum{
            left:-76px;
            top: 540px;
        }
    </style>
</head>
<body>
<!-- <h1></h1>
    <label class="content"></label> -->
<div class="title mb-2"><span>RESIDENTIAL FULL APPRAISAL REPORT</span></div>

<div class="caption9">
    <span style="width: 480px; display: inline-block"></span>
    {{--    <span style="width: 50px"></span>--}}
    {{--    <span class="underline pl-4 caption_no9"></span>--}}
    {{--    <span style="width: 50px"></span>--}}
    {{--    <span class="underline pl-4 caption_no9"></span>--}}
</div>

<div class="content-title title-items-addendum" style="">EXTRAORDINARY ITEMS ADDENDUM</div>
<table class="content" border="1" width="770px">
    <tr class="border-1">
        <td class="content-title-td" rowspan="3">
        </td>
        <td class="table-content" style="height: 140px;" width="770px">

            <p>EXTRA ORDINARY ASSUMPTIONS AND LIVING CONDITIONS</p>
            <p>
                {{@$comparable_notes->assumptions_addendum}}
            </p>

        </td>
    </tr>
    <tr class="border-1">
        <td class="table-content" style="height: 300px;">
            <p>
                HYPOTHETICAL CONDITIONS
            </p>
            <p>
                {{@$comparable_notes->hypothetical_addendum}}
            </p>

        </td>
    </tr>
    <tr class="border-1">
        <td class="table-content" style="height: 600px;">
            <p>JURSIDICAL EXCEPTION
            </p>
            <p>{{@$comparable_notes->jursidical_addendum}}
            </p>


        </td>
    </tr>
</table>
<table>
    <tr>
        <td style="width: 340px"><div class="text-left">Page {{$page}} of 15</div></td>
        <td><div class="text-center"></div></td>
        <td style="width: 340px"><div class="text-right"></div></td>
    </tr>
</table>
</body>

@php $page++; @endphp
@if(isset($attachments))
    @if(@$attachments->attachments!='' || @$attachments->attachments!=NULL)
        @for($i=0;$i<@(count(@$attachments->attachments));$i++)
            @if(@$attachments->attachments[$i]->value=='MAP ADDENDUM')
                @if($valuation->plot_plan_image!='')
<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
    <title></title>
    <style>
        .caption10 {
            font-size: 12px;
            margin-bottom: 4px;
            height: 16px;
        }
        .caption_no10 {
            width: 100px;
        }
        .caption10 span {
            display: inline-block;
            vertical-align: bottom;
        }
        .title-10-cl{
            left:-4px;
            top: 88px;
        }
        .title-10-appa{
            left:388px;
            top: 88px;
        }
        .title-10-loc{
            left:-8px;
            top: 320px;
        }
        .img-class{padding: 10px;width: 50%;display:inline-block;margin-bottom: 20px}
        .pd-10{padding: 10px;}
    </style>
</head>

<body>
<!-- <h1></h1>
    <label class="content"></label> -->
<div class="title mb-2"><span>RESIDENTIAL FULL APPRAISAL REPORT</span></div>

<div class="caption10">
    <span style="width: 120px;"></span>
    <span class="underline" style="width: 240px;"></span>
    <span style="width: 120px;"></span>
    {{--    <span style="width: 50px"></span>--}}
    {{--    <span class="underline pl-4 caption_no10"></span>--}}
    {{--    <span style="width: 50px"></span>--}}
    {{--    <span class="underline pl-4 caption_no10"></span>--}}
</div>
<div class="content-title title-10-cl">CLIENT</div>
<div class="content-title title-10-appa">APPRAISER</div>
<div class="content-title title-10-loc">LOCATION MAP</div>
<table class="content" border="0.1">
    <tr>
        <td class="content-title-td">
        </td>
        <td class="table-content" style="width: 372px">
            <div class="py-1">
                <span class="client_head">CLIENT:</span>
                <span class="underline client_name">{{@$clients[0]->client_first_name}} {{@$clients[0]->client_last_name}}</span>
            </div>
            <div class="py-1">
                <span class="client_head">ATTENTION:</span>
                <span class="underline client_attention"></span>
            </div>
            <div class="py-1">
                <span class="client_head">ADDRESS:</span>
                <span class="underline client_address">{{@$clients[0]->client_address}}</span>
            </div>
            <div class="py-1">
                <span class="client_head">CITY:</span>
                <span class="underline client_city">{{@$clients[0]->client_city}}</span>
            </div>
            <div class="py-1">
                <span class="client_head">COUNTRY: </span>
                <span class="underline client_country">{{@$clients[0]->client_country}}</span>
                <span class="d-inline-block pl-4 pr-2">PARISH: </span>
                <span class="underline client_region">{{@$clients[0]->client_parish}}</span>
            </div>
            <div class="py-1">
                <span class="client_head">PHONE: </span>
                <span class="underline client_phone">{{@$clients[0]->client_phone}}</span>
                <span class="d-inline-block pl-4 pr-2">EMAIL: </span>
                <span class="underline client_email">{{@$clients[0]->client_email}}</span>
            </div>
        </td>
        <td class="content-title-td">
        </td>
        <td class="table-content" style="width: 372px">
            <div class="py-1">
                <span class="client_head">APPRAISER:</span>
                <span class="underline appraiser_name">{{@$appraise[0]->appraiser_first_name}}  {{@$appraise[0]->appraiser_last_name}} </span>
            </div>
            <div class="py-1">
                <span class="client_head">COMPANY:</span>
                <span class="underline appraiser_company">{{@$appraise[0]->appraiser_company_name}}</span>
            </div>
            <div class="py-1">
                <span class="client_head">ADDRESS:</span>
                <span class="underline client_address">{{@$appraise[0]->appraiser_address}}</span>
            </div>
            <div class="py-1">
                <span class="client_head">CITY:</span>
                <span class="underline client_city">{{@$appraise[0]->appraiser_city}}</span>
            </div>
            <div class="py-1">
                <span class="d-inline-block pl-4 pr-2">COUNTRY: </span>
                <span class="underline client_country">{{@$appraise[0]->appraiser_country}}</span>
                <span class="client_head">PARISH: </span>
                <span class="underline client_region">{{@$appraise[0]->appraiser_parish}}</span>
            </div>
            <div class="py-1">
                <span class="client_head">PHONE: </span>
                <span class="underline client_phone">{{@$appraise[0]->appraiser_phone}}</span>
                <span class="d-inline-block pl-4 pr-2">EMAIL: </span>
                <span class="underline client_email">{{@$appraise[0]->appraiser_email}}</span>
            </div>
        </td>
    </tr>
    <tr>

    </tr>
</table>
<table style="width: 100%;margin-top: 50px" >
    <tbody>
  <tr>
    <td>
     <img src="{{$valuation->plot_plan_image}}" width="500" style="text-align:center;"/>
     </td>
    </tr>
    </tbody>
</table>
<table>
    <tr>
        <td style="width: 340px"><div class="text-left">Page {{ $page }} of 15</div></td>
        <td><div class="text-center"></div></td>
        <td style="width: 340px"><div class="text-right"></div></td>
    </tr>
</table>

</body>

@endif
@php
    break;
@endphp
@endif
@endfor
@endif
@endif


<!-- SKETCH ADDENDUM STARTS -->
@php $page++; @endphp
@if(isset($attachments))
    @if(@$attachments->attachments!='' || @$attachments->attachments!=NULL)
        @for($i=0;$i<@(count(@$attachments->attachments));$i++)
            @if(@$attachments->attachments[$i]->value=='SKETCH ADDENDUM')
                @if($valuation->sketch_map!='')
                    <head>
                        <meta charset="utf-8">
                        <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
                        <title></title>
                        <style>
                            .caption10 {
                                font-size: 12px;
                                margin-bottom: 4px;
                                height: 16px;
                            }
                            .caption_no10 {
                                width: 100px;
                            }
                            .caption10 span {
                                display: inline-block;
                                vertical-align: bottom;
                            }
                            .title-10-cl{
                                left:-4px;
                                top: 88px;
                            }
                            .title-10-appa{
                                left:388px;
                                top: 88px;
                            }
                            .title-10-loc{
                                left:-8px;
                                top: 320px;
                            }
                            .img-class{padding: 10px;width: 50%;display:inline-block;margin-bottom: 20px}
                            .pd-10{padding: 10px;}
                        </style>
                    </head>

                    <body>
                    <!-- <h1></h1>
                        <label class="content"></label> -->
                    <div class="title mb-2"><span>RESIDENTIAL FULL APPRAISAL REPORT</span></div>

                    <div class="caption10">
                        <span style="width: 120px;"></span>
                        <span class="underline" style="width: 240px;"></span>
                        <span style="width: 120px;"></span>
                        {{--    <span style="width: 50px"></span>--}}
                        {{--    <span class="underline pl-4 caption_no10"></span>--}}
                        {{--    <span style="width: 50px"></span>--}}
                        {{--    <span class="underline pl-4 caption_no10"></span>--}}
                    </div>
                    <div class="content-title title-10-cl">CLIENT</div>
                    <div class="content-title title-10-appa">APPRAISER</div>
                    <div class="content-title title-10-loc">LOCATION MAP</div>
                    <table class="content" border="0.1">
                        <tr>
                            <td class="content-title-td">
                            </td>
                            <td class="table-content" style="width: 372px">
                                <div class="py-1">
                                    <span class="client_head">CLIENT:</span>
                                    <span class="underline client_name">{{@$clients[0]->client_first_name}} {{@$clients[0]->client_last_name}}</span>
                                </div>
                                <div class="py-1">
                                    <span class="client_head">ATTENTION:</span>
                                    <span class="underline client_attention"></span>
                                </div>
                                <div class="py-1">
                                    <span class="client_head">ADDRESS:</span>
                                    <span class="underline client_address">{{@$clients[0]->client_address}}</span>
                                </div>
                                <div class="py-1">
                                    <span class="client_head">CITY:</span>
                                    <span class="underline client_city">{{@$clients[0]->client_city}}</span>
                                </div>
                                <div class="py-1">

                                    <span class="d-inline-block pl-4 pr-2">COUNTRY: </span>
                                    <span class="underline client_country">{{@$clients[0]->client_country}}</span>
                                    <span class="client_head">PARISH: </span>
                                    <span class="underline client_region">{{@$clients[0]->client_parish}}</span>
                                </div>
                                <div class="py-1">
                                    <span class="client_head">PHONE: </span>
                                    <span class="underline client_phone">{{@$clients[0]->client_phone}}</span>
                                    <span class="d-inline-block pl-4 pr-2">EMAIL: </span>
                                    <span class="underline client_email">{{@$clients[0]->client_email}}</span>
                                </div>
                            </td>
                            <td class="content-title-td">
                            </td>
                            <td class="table-content" style="width: 372px">
                                <div class="py-1">
                                    <span class="client_head">APPRAISER:</span>
                                    <span class="underline appraiser_name">{{@$appraise[0]->appraiser_first_name}}  {{@$appraise[0]->appraiser_last_name}} </span>
                                </div>
                                <div class="py-1">
                                    <span class="client_head">COMPANY:</span>
                                    <span class="underline appraiser_company">{{@$appraise[0]->appraiser_company_name}}</span>
                                </div>
                                <div class="py-1">
                                    <span class="client_head">ADDRESS:</span>
                                    <span class="underline client_address">{{@$appraise[0]->appraiser_address}}</span>
                                </div>
                                <div class="py-1">
                                    <span class="client_head">CITY:</span>
                                    <span class="underline client_city">{{@$appraise[0]->appraiser_city}}</span>
                                </div>
                                <div class="py-1">
                                    <span class="d-inline-block pl-4 pr-2">COUNTRY: </span>
                                    <span class="underline client_country">{{@$appraise[0]->appraiser_country}}</span>
                                    <span class="client_head">PARISH: </span>
                                    <span class="underline client_region">{{@$appraise[0]->appraiser_parish}}</span>
                                </div>
                                <div class="py-1">
                                    <span class="client_head">PHONE: </span>
                                    <span class="underline client_phone">{{@$appraise[0]->appraiser_phone}}</span>
                                    <span class="d-inline-block pl-4 pr-2">EMAIL: </span>
                                    <span class="underline client_email">{{@$appraise[0]->appraiser_email}}</span>
                                </div>
                            </td>
                        </tr>
                        <tr>

                        </tr>
                    </table>
                    <table style="width: 100%;margin-top: 50px" >
                        <tbody>
                        <tr>
                            <td>
                                <img src="{{$valuation->sketch_map}}" width="500" style="text-align:center;"/>
                            </td>
                        </tr>

                        </tbody>
                    </table>
                    <table>
                        <tr>
                            <td style="width: 340px"><div class="text-left">Page {{ $page }} of 15</div></td>
                            <td><div class="text-center"></div></td>
                            <td style="width: 340px"><div class="text-right"></div></td>
                        </tr>
                    </table>

                    </body>

                @endif
                @php
                    break;
                @endphp
            @endif
        @endfor
    @endif
@endif
<!-- SKETCH ADDENDUM ENDS -->

<!-- NARRATIVE ADDENDUM STARTS-->
@php $page++; @endphp
@if(isset($attachments))
    @if(@$attachments->attachments!='' || @$attachments->attachments!=NULL)
        @for($i=0;$i<@(count(@$attachments->attachments));$i++)
            @if(@$attachments->attachments[$i]->value=='NARRATIVE ADDENDUM')
                @if($valuation->narrative_addendum!='')
                    <head>
                        <meta charset="utf-8">
                        <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
                        <title></title>
                        <style>
                            .caption9 {
                                font-size: 12px;
                                margin-bottom: 4px;
                                height: 16px;
                            }
                            .caption_no9 {
                                width: 100px;
                            }
                            .caption9 span {
                                display: inline-block;
                                vertical-align: bottom;
                            }
                            .title-items-narrative-addendum{
                                left:-76px;
                                top: 640px;
                            }

                        </style>
                    </head>

                    <body>
                    <!-- <h1></h1>
                        <label class="content"></label> -->
                    <div class="title mb-2"><span>RESIDENTIAL FULL APPRAISAL REPORT</span></div>

                    <div class="caption9">
                        <span style="width: 480px; display: inline-block"></span>
                    </div>

                    <div class="content-title title-items-narrative-addendum" style="">NARRATIVE ADDENDUM</div>
                    <table class="content" border="1" width="770px">
                        <tr class="border-1">
                            <td class="content-title-td" rowspan="3">
                            </td>
                            <td class="table-content" style="height: 1050px;" width="770px">

                                <p>NARRATIVE ADDENDUM</p>
                                <p>
                                    {!! $valuation->narrative_addendum !!}
                                </p>

                            </td>
                        </tr>

                    </table>
                    <table>
                        <tr>
                            <td style="width: 340px"><div class="text-left">Page {{$page}} of 15</div></td>
                            <td><div class="text-center"></div></td>
                            <td style="width: 340px"><div class="text-right"></div></td>
                        </tr>
                    </table>
                    </body>
                @endif
                @php
                    break;
                @endphp
            @endif
        @endfor
    @endif
@endif
<!-- NARRATIVE ADDENDUM ENDS-->



<!-- ADDITIONAL SALES STARTS-->
@php $page++; @endphp
@if(isset($attachments))
    @if(@$attachments->attachments!='' || @$attachments->attachments!=NULL)
        @for($i=0;$i<@(count(@$attachments->attachments));$i++)
            @if(@$attachments->attachments[$i]->value=='ADDITIONAL SALES')
                @if($valuation->narrative_addendum!='')
                    <head>
                        <meta charset="utf-8">
                        <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
                        <title></title>
                        <style>
                            .caption9 {
                                font-size: 12px;
                                margin-bottom: 4px;
                                height: 16px;
                            }
                            .caption_no9 {
                                width: 100px;
                            }
                            .caption9 span {
                                display: inline-block;
                                vertical-align: bottom;
                            }
                            .title-items-additional-sales{
                                left:-76px;
                                top: 640px;
                            }

                        </style>
                    </head>

                    <body>
                    <!-- <h1></h1>
                        <label class="content"></label> -->
                    <div class="title mb-2"><span>RESIDENTIAL FULL APPRAISAL REPORT</span></div>

                    <div class="caption9">
                        <span style="width: 480px; display: inline-block"></span>
                    </div>

                    <div class="content-title title-items-additional-sales" style="">ADDITIONAL SALES</div>
                    <table class="content" border="1" width="770px">
                        <tr class="border-1">
                            <td class="content-title-td" rowspan="3">
                            </td>
                            <td class="table-content" style="height: 1050px;" width="770px">

                                <p>ADDITIONAL SALES</p>
                                <p>
                                    {!! $valuation->additional_sales !!}
                                </p>

                            </td>
                        </tr>

                    </table>
                    <table>
                        <tr>
                            <td style="width: 340px"><div class="text-left">Page {{$page}} of 15</div></td>
                            <td><div class="text-center"></div></td>
                            <td style="width: 340px"><div class="text-right"></div></td>
                        </tr>
                    </table>
                    </body>
                @endif
                @php
                    break;
                @endphp
            @endif
        @endfor
    @endif
@endif
<!-- ADDITIONAL SALES ENDS-->


<!-- EXTRA ORDINARY ITEMS ADDENDUM STARTS-->
@php $page++; @endphp
@if(isset($attachments))
    @if(@$attachments->attachments!='' || @$attachments->attachments!=NULL)
        @for($i=0;$i<@(count(@$attachments->attachments));$i++)
            @if(@$attachments->attachments[$i]->value=='EXTRA ORDINARY ITEMS ADDENDUM')
                @if($valuation->extra_ordinary_items_addendum!='')
                    <head>
                        <meta charset="utf-8">
                        <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
                        <title></title>
                        <style>
                            .caption9 {
                                font-size: 12px;
                                margin-bottom: 4px;
                                height: 16px;
                            }
                            .caption_no9 {
                                width: 100px;
                            }
                            .caption9 span {
                                display: inline-block;
                                vertical-align: bottom;
                            }
                            .title-items-additional-sales{
                                left:-76px;
                                top: 640px;
                            }

                        </style>
                    </head>

                    <body>
                    <!-- <h1></h1>
                        <label class="content"></label> -->
                    <div class="title mb-2"><span>RESIDENTIAL FULL APPRAISAL REPORT</span></div>

                    <div class="caption9">
                        <span style="width: 480px; display: inline-block"></span>
                    </div>

                    <div class="content-title title-items-additional-sales" style="">EXTRA ORDINARY ITEMS ADDENDUM</div>
                    <table class="content" border="1" width="770px">
                        <tr class="">
                            <td class="content-title-td" rowspan="3">
                            </td>
                            <td class="table-content" style="height: 1050px;" width="770px">
                                <p>EXTRA ORDINARY ITEMS ADDENDUM</p>
                                <p>
                                    {!! $valuation->extra_ordinary_items_addendum !!}
                                </p>
                            </td>
                        </tr>
                    </table>
                    <table>
                        <tr>
                            <td style="width: 340px"><div class="text-left">Page {{$page}} of 15</div></td>
                            <td><div class="text-center"></div></td>
                            <td style="width: 340px"><div class="text-right"></div></td>
                        </tr>
                    </table>
                    </body>
                @endif
                @php
                    break;
                @endphp
            @endif
        @endfor
    @endif
@endif
<!-- EXTRA ORDINARY ITEMS ADDENDUM ENDS-->
</html>
