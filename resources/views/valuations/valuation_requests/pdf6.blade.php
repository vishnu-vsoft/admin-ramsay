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
        }
        .caption_no{
            width: 100px;
            vertical-align: middle;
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
        .title-1{
            left:-4px;
            top: 88px;
        }
        .title-12{
            left:388px;
            top: 88px;
        }
        .title-2{
            left:-8px;
            top: 320px;
        }
        .title-3{
            left:-30px;
            top: 640px;
        }
        .title-4{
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
            width: 80px;
            display: inline-block;
        }
        .client_phone{
            width: 120px;
            display: inline-block;
        }
        .client_email{
            width: 134px;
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
            width: 594px;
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
            width: 398px;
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
            width:20px;
            display: inline-block;
            vertical-align: bottom;
        }
        .neighbour_head1{
            width: 80px;
            display: inline-block;
            font-size: 9px;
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
            width: 80px;
            display: inline-block;
        }
        .site_head2{
            width: 64px;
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
            border: solid 1px;
            display: inline-block;
            width: 120px;
        }
        .sub_source{
            width: 280px;
            display: inline-block;
        }
        .easements, .site_utilities, .site_features, .site_electrical, .site_driveway, .site_surface, .site_parking, .site_landscaping, .site_curb{
            width: 60px;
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
            vertical-align: middle;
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
        .pl-4{
            padding-left: 4px;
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
<!-- <h1>{{ $data["title"] }}</h1>
    <label class="content">{{ $data["content"] }}</label> -->
<div class="title mb-2"><span>RESIDENTIAL FULL APPRAISAL REPORT</span></div>

<div class="caption">
    <span style="width: 120px; display: inline-block"> </span>
    <span class="underline" style="width: 240px; display: inline-block;"></span>
    <span style="width: 120px; display: inline-block"></span>
    <span style="display: inline-block"> </span>
    <span class="underline pl-4 caption_no"></span>
    <span style="display: inline-block"></span>
    <span class="underline pl-4 caption_no"></span>
</div>

<div class="content-title title-1">CLIENT</div>
<div class="content-title title-12">APPRAISER</div>
<div class="content-title title-2"></div>
<div class="content-title title-3"></div>
<div class="content-title title-4"></div>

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
                <span class="client_head">REGION: </span>
                <span class="underline client_region">{{@$clients[0]->client_region}}</span>
                <span>COUNTRY: </span>
                <span class="underline client_country">{{@$clients[0]->client_country}}</span>
            </div>
            <div class="py-1">
                <span class="client_head">PHONE: </span>
                <span class="underline client_phone">{{@$clients[0]->client_phone}}</span>
                <span>EMAIL: </span>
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
                <span class="client_head">REGION: </span>
                <span class="underline client_region">{{@$appraise[0]->appraiser_region}}</span>
                <span>COUNTRY: </span>
                <span class="underline client_country">{{@$appraise[0]->appraiser_country}}</span>
            </div>
            <div class="py-1">
                <span class="client_head">PHONE: </span>
                <span class="underline client_phone">{{@$appraise[0]->appraiser_phone}}</span>
                <span>EMAIL: </span>
                <span class="underline client_email">{{@$appraise[0]->appraiser_email}}</span>
            </div>
        </td>
    </tr>
    <tr>
    </tr>
</table>
<table class="content" border="1">

    @if($valuation->images!='')
        @foreach(json_decode($valuation->images) as $image)
           <div style="padding:20px;text-align: center;width: 450px">
              <img src="{{$image->image}}" style="border: 1px solid;width: 450px;height: 400px">
               @foreach($features_subgrp as $feature)
                   @if($feature->option_name=='Valuations Image Type' && $feature->type=='selectbox' && $feature->multiselect_integer==0)
                       <p style="font-size: 15px;border: 1px solid;padding: 10px">@if($image->title_id==$feature->id) {{$feature->name}} @endif</p>
                    @endif
                @endforeach
            </div>
        @endforeach
    @endif
</table>
<table>
    <tr>
        <td style="width: 340px"><div class="text-left">Page 1 of 10</div></td>
        <td><div class="text-center"></div></td>
        <td style="width: 340px"><div class="text-right"></div></td>
    </tr>
</table>

</body>

</html>
