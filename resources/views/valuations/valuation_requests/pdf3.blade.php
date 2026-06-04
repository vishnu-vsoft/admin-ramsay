<html>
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
        <td style="width: 330px"><div class="text-left">Page 3 of 10</div></td>
        <td><div class="text-center"></div></td>
        <td style="width: 330px"><div class="text-right"></div></td>
    </tr>
</table>

</body>
@endif
</html>
