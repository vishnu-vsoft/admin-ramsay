<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
    {{--<title>Listing Agreement Letter(Exclusive) </title>--}}
    <style>
        @page {
            margin-top: 0.2in;
            margin-left: 0.1in;
            margin-right: 0.1in;
            padding: 0;
        }

        html,body{
            /* height:297mm; */
            width:100%;
            font-size: 10px;
            padding:10px 50px 10px 50px
        }
        .title{
            font-size: 14px;
            text-align: center;
            color:{{@$color}};
        }
        .caption{
            font-size: 12px;
            margin-bottom: 4px;
        }
        .caption_no{
            width: 100px;
            vertical-align: bottom;
            display: inline-block;
        }
        .content {
            font-size: 10px;
            border-spacing: 0.1px;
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
        .bold{
            font-weight:bold
        }
        /* .table-content {
            width: 500px;
        }
    */
        .content-title-td {
            /* background: grey; */
            width: 20px;
            background: #c9c9c9;
            position: relative;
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
            left:-24px;
            top: 560px;
        }
        .table-content{
            padding: 8px;
            vertical-align: top;
        }
        .check-row span, .under-row span{
            vertical-align: middle;
        }
        .check-row .check-col-1{
            width: 380px;
            display: inline-block;
        }
        .check-row .check-col-2{
            width: 40px;
            display: inline-block;
        }
        .check-row .check-col-3{
            width: 40px;
            display: inline-block;
        }
        .check-row .check-col-4{
            width: 300px;
            display: inline-block;
        }
        .under-row .under-col-1{
            width: 110px;
            display: inline-block;
        }
        .under-row .under-col-2{
            width: 640px;
            display: inline-block;
        }
        .under-row .under-col-21{
            width: 270px;
            display: inline-block;
        }
        .under-row .under-col-22{
            width: 60px;
            display: inline-block;
        }
        .under-row .under-col-23{
            width: 160px;
            display: inline-block;
        }
        .under-row .under-col-24{
            width: 60px;
            display: inline-block;
        }
        .under-row .under-col-25{
            width: 80px;
            display: inline-block;
        }
        .under-row .under-col-31{
            width: 120px;
            display: inline-block;
        }
        .under-row .under-col-32{
            width: 100px;
            display: inline-block;
        }
        .under-row .under-col-33{
            width: 80px;
            display: inline-block;
        }
        .appraiser_name{
            width: 316px;
            display: inline-block;
        }
        .appraiser_designation{
            width: 144px;
            display: inline-block;
        }
        .appraiser_member{
            width: 80px;
            display: inline-block;
        }
        .appraiser_date_signed{
            width: 274px;
            display: inline-block;
        }
        .appraiser_date_inspection{
            width: 238px;
            display: inline-block;
        }
        .appraiser_license{
            width: 200px;
            display: inline-block;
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
        .location_column{
            width: 80px;
        }
        p {
            margin-top: 4px;
            margin-bottom: 4px;
        }
        .vertical-top {
            vertical-align: top;
        }
        .underline{
            border-bottom: dashed 1px;
        }
        .mt-2{
            margin-top: 8px;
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
            padding: 4px 0;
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
            font-size: 18px;
            line-height: 25px;
            text-align: justify;
        }
        .first-box{
            padding-top: 20px;
            padding-bottom: 20px;
        }
        .pd-t-10{
            padding-top: 10px;
        }
        .pd-t-20{
            padding-top: 20px;
        }
        .pd-t-40{
            padding-top: 40px;
        }
        .pd-t-30{
            padding-top: 40px;
        }
        /*footer {*/
        /*position: fixed;*/
        /*bottom: 80px;*/
        /*left: 0px;*/
        /*right: 0px;*/
        /*height: 50px;*/
        /*z-index: 1000;*/

        /*}*/
        .table input{
            border: none;
        }
        .table-striped{
            border-bottom: 1px solid;
            border-left: 1px solid;

            font-size: 11px;
            width: 100%;
        }
        .table-striped tbody tr:nth-of-type(odd) {
            background-color: #ebecda!important;
        }
        .table td, .table th {
            padding: .35rem;
            vertical-align: top;
            border-top: 1px solid #000;
            border-right: 1px solid #000;

        }.table-strip{
             font-size: 14px;
             width: 100%;
             border-bottom: 1px solid #000;
             border-left: 1px solid #000;
         }
        p{

            font-size: 18px;
            line-height: 25px;
            text-align: justify;
            padding-bottom: 5px;
        }
        li{ font-size: 18px;
            line-height: 25px;
            text-align: justify;}
    </style>
</head>

<body>

<div class="title mb-2">
    <span><img src="{{@$image}}" width="150"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
</div>

<div class="caption" style="padding-top: 10px">
    <hr>
</div>
<div class="first-box">
    <p class="fw-b"><?php echo date("j F Y");?></p>
    <p class="fw-b"></p>
    <br><br>
    <p class="fw-b">{{@$clients[0]->client_first_name}} {{@$clients[0]->client_last_name}}</p>
    <p class="fw-b">{{@$clients[0]->client_address}}</p>
    <br>
    <p class="fw-b">Dear Sir/Madam</p>
</div>

<div class="main-content">
    <p class="fw-b bold"><u>Re: Valuation Report on Property @ lot 6, Lower Estate Gardens, St. Michael</u></p>
    <br>
    <p class="fw-b pd-t-20">{!! $valuation->intro_text_pdf2 !!}</p>


</div>

{{--<footer style="--}}
{{--bottom: 80px;--}}
{{--left: 0px;--}}
{{--right: 0px;--}}
{{--height: 50px;--}}
{{--z-index: 1000;">--}}
{{--<div class="title mb-2 pd-t-10 " style="">--}}
{{--<span>--}}
{{--@if($footer!='')--}}
{{--<img src="{{$footer}}" width="100%">--}}
{{--@endif--}}
{{--</span>--}}
{{--</div>--}}
{{--</footer>--}}

<div class="main-content ">
    <p class="fw-b bold"><u>Re: Valuation Report on Property @ lot 6, Lower Estate Gardens, St. Michael</u></p>
    <p class="fw-b pd-t-20"><u><b>Attention: {{@$clients[0]->client_first_name}} {{@$clients[0]->client_last_name}}</b></u>
    </p>

    <p class="fw-b pd-t-10">In my opinion as of the  {{date("j"),strtotime(@$comparable_notes->valuation_date)}}th day of {{date("F"),strtotime(@$comparable_notes->valuation_date)}}, {{date("Y"),strtotime(@$comparable_notes->valuation_date)}} the Value of the Property is<b>BDS. $415,000.00.</b>

    </p>

    <p class="fw-b pd-t-30">
        <b> Market Value (Building & Land)
            =
            Bds. $415,000.00</b>

    </p>


</div>
<div class="first-box pd-t-40" style="margin-top: 70px">

    <br><br>
    <p class="fw-b">Yours faithfully,
    </p>
    <p class="fw-b">Ramsay Property Services</p>
    <br><br>

    <p class="fw-b">G. Arthur Ramsay - Managing Director</p>
    <p class="fw-b">Professional Valuer - P104</p>
    <br>
    <br>

    <p class="fw-b">Gary Ramsay/Director – Operations - T118</p>
</div>

</body>
<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
    {{--<title>Listing Agreement Letter(Exclusive) </title>--}}

</head>

<body>

<div class="main-content pd-t-20">
    <p class="fw-b ">
        <u> PURPOSE OF THE APPRAISAL</u>
    </p>

    <p class="fw-b pd-t-10"> {!! @$valuation->purpose_appraisal_pdf2  !!}
    </p>


    <p class="fw-b pd-t-20">
        DATE OF SITE VISIT:  {{date("j F Y"),strtotime(@$comparable_notes->site_visit_date)}}

    </p>
    <p class="fw-b pd-t-20">VALUATION REQUESTED FOR: {{@$clients[0]->client_first_name}} {{@$clients[0]->client_last_name}}</p>
    <p class="fw-b pd-t-20">VALUATION METHODOLOGY & DEFINITION OF MARKET VALUE</p>
    <p class="fw-b pd-t-10"> {!! @$valuation->methodology_pdf2  !!}</p>
</div>

<div class="main-content pd-t-20">
    <p class="fw-b pd-t-10"><u>PLANNING & ZONING</u>
    </p>
    <p class="fw-b pd-t-10">{!! @$valuation->planning_zoning_pdf2 !!}
    </p>

    <p class="fw-b pd-t-10"><u>PARISH REPORT - ST. MICHAEL
        </u>
    </p>
    <p class="fw-b pd-t-10">{!! @$valuation->parish_report_pdf2 !!}
    </p>

    <p class="fw-b pd-t-10"><u>AREA REPORT – LOWER ESTATE GARDENS, ST. MICHAEL
        </u>
    </p>
    <p class="fw-b pd-t-10">{!! @$valuation->area_report_pd2 !!}.

    </p>

    <p class="fw-b pd-t-20"><u>SITE:</u>  {!! @$valuation->site_pdf2 !!}

    <p class="fw-b pd-t-20"><u>USE:</u>
    </p>
    <p class="fw-b pd-t-10">{!! @$valuation->use_pdf2 !!}
    </p>
    <p class="fw-b pd-t-20"><u>ENVIRONMENTAL ISSUES:</u>
    </p>
    <p class="fw-b pd-t-10">{!! @$valuation->environmental_issues_pdf2 !!}
    </p>
    <p class="fw-b pd-t-20"><u>SUBJECT PROPERTY – LOT 6, LOWER ESTATE GARDENS, ST. MICHAEL
        </u>
    </p>
    <p class="fw-b pd-t-10">{!! @$valuation->subject_property_pdf2 !!}

    </p>
    <p class="fw-b pd-t-20"><u>TENURE:</u>

    </p>
    <p class="fw-b pd-t-20"><u>VALUATION NO:
        </u> {{@$valuation_cost->valuation_id}}

    </p>
    <p class="fw-b pd-t-20"><u>SITE VALUE:
        </u> BDS ${{@$land->land_tax_plot_site_value}}

    </p>
    <p class="fw-b pd-t-20"><u>IMPROVED VALUE</u> :BDS ${{@$land->land_tax_plot_improved_value}}
    <p class="fw-b pd-t-20"><u>TAX PAYABLE</u> :BDS ${{@$land->land_tax_plot_annual_land_tax}}
    <p class="fw-b pd-t-10">Tax Demand Notice for Financial Year {{@$land->land_tax_plot_financial_year}}
    </p>
    <p class="fw-b pd-t-20"><u>LAND AREA </u> :{{@$land->land_area_net}} sq. ft.


    </p>
    <p class="fw-b pd-t-40"><u>METHODS OF VALUATION
        </u>
    </p>
    <p class="fw-b pd-t-10">{!!  $valuation->methods_valuation_pdf2 !!}

    </p>


    <p class="fw-b pd-t-20">FOUNDATION:
        @if(isset($improvements->foundation_walls))
            @for($i=0;$i<count(@$improvements->foundation_walls);$i++)
                {{$improvements->foundation_walls[$i]->value}} ,

            @endfor
        @endif
    </p>

    <p class="fw-b pd-t-20"> FLOOR:
        @if(@$improvements->flooring !='')
            @for($i=0;$i<count(@$improvements->flooring);$i++)
                {{@$improvements->flooring[$i]->value}} ,
            @endfor
        @endif.</p>
    <p class="fw-b pd-t-20">  EXTERNAL WALLS: {{@$improvements->external_walls}}.</p>

    <p class="fw-b pd-t-20">  INTERNAL WALLS: {{@$improvements->internal_walls}}.</p>

    <p class="fw-b pd-t-20">  FINISH: {{@$improvements->exterior_finish->value}}</p>

    <p class="fw-b pd-t-20">   WINDOWS:  {{@$improvements->windows->value}}</p>

    <p class="fw-b pd-t-20">    DOORS: {{@$improvements->doors}}</p>

    <p class="fw-b pd-t-20">    CEILING: {{@$improvements->ceiling}}</p>

    <p class="fw-b pd-t-20">   ROOF: {{@$improvements->roofing->value}}.</p>

    <p class="fw-b pd-t-20">  FIXTURES & FITTINGS:  {{@$improvements->fixtures_fittings}}.</p>

    <p class="fw-b pd-t-20">  SERVICES: {{@$improvements->services}}</p>

    <p class="fw-b pd-t-20">   CONDITION:
        @if(@$neighbourhood->confirmity_condition!='')
            @for($i=0;$i<count(@$neighbourhood->confirmity_condition);$i++)

                {{@$neighbourhood->confirmity_condition[$i]->value}} ,

            @endfor
        @endif</p>

    <p class="fw-b pd-t-20">    APPROXIMATE AGE OF PROPERTY: {{@$improvements->effective_age}} Years</p>

    <p class="fw-b pd-t-20">    REMAINING ECONOMIC LIFE: {{@$improvements->remaining_economic_life}} Years</p>

    <p class="fw-b pd-t-20">    NATURE OF DISTRICT:
        @if(@$neighbourhood->nature_of_district!='')
            @for($i=0;$i<count(@$neighbourhood->nature_of_district);$i++)
                {{@$neighbourhood->nature_of_district[$i]->value}}
            @endfor
        @endif.</p>

    <p class="fw-b pd-t-20">    SUPPLY:
        @if(@$neighbourhood->market_overview_supply!='')
            @for($i=0;$i<count(@$neighbourhood->market_overview_supply);$i++)
                {{@$neighbourhood->market_overview_supply[$i]->value}}

            @endfor
        @endif.  DEMAND: @if(@$neighbourhood->market_overview_demand!='')
            @for($i=0;$i<count(@$neighbourhood->market_overview_demand);$i++)
                {{@$neighbourhood->market_overview_demand[$i]->value}}

            @endfor
        @endif.</p>

    <p class="fw-b pd-t-20">    TOPOGRAPHY:
        @if(@$land->typography!='')
            @for($i=0;$i<count(@$land->typography);$i++)
                {{@$land->typography[$i]->value}}
            @endfor
        @endif.</p>

    <p class="fw-b pd-t-20">    CONFIGURATION:  {{@$land->configuration}}.</p>

    <p class="fw-b pd-t-20">    ZONING:  {{@$land->zoning}}.
    </p>
</div>


</body>
<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
    {{--<title>Listing Agreement Letter(Exclusive) </title>--}}

</head>

<body>

<div class="title mb-2">
    {{--<span><img src="{{@$image}}" width="150"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>--}}
</div>

{{--<div class="caption mb-2" style="padding-top: 10px">--}}
{{--<hr>--}}
{{--</div>--}}

<div class="first-box "></div>
<div class="main-content pd-t-30">
    <p class="fw-b pd-t-10"><u>INTERNAL DIMENSION

        </u>
    </p>
    <br><br><br><br>

    <table class="table table-strip" id="comparables" style="" >

        <thead>


        </thead>
        <tbody>
        @if(isset($sizes))
            @foreach($sizes as $size)
                <tr>
                    <td>{{$size->name}}</td>
                    <td>{{$size->width}}</td>
                    <td style="text-align: center">X</td>
                    <td>{{$size->length}}</td>
                    <td style="text-align: center">=</td>
                    <td>{{$size->width * $size->length}}</td>

                </tr>
            @endforeach
        @endif

        </tbody>

    </table>
    <p class="fw-b pd-t-30" ><u>EXTERNAL DIMENSION</u>
    </p>

    <p class="fw-b pd-t-40 " >BUILDING = {{@number_format(@$valuation_cost->building)}} sq.ft</p>

    <p class="fw-b pd-t-40 " ><b><u>REPLACEMENT METHOD</u></b></p>
    <br><br><br><br>

    <table class="table table-strip" id="comparables" style="" >

        <thead>
        <tr>
            <td></td>
            <td>Sq.ft</td>
            <td style="text-align: center"></td>
            <td style="text-align: center">Sq.ft</td>
            <td></td>
            <td style="text-align: center"></td>
            <td></td>

        </tr>

        </thead>
        <tbody>
        <tr>
            @php $floor_area   = @$valuation_cost->building;
            $floor_area_sq_ft  = @$valuation_cost->rate_sqft_building;
            @endphp
            <td>Floor Area {{ @number_format($floor_area)}} sq.ft @  $ {{@$floor_area_sq_ft}} per sq.ft
            </td>
            <td style="text-align: right">{{ @$floor_area}}</td>
            <td style="text-align: center">X</td>
            <td>$ {{@$floor_area_sq_ft}}</td>
            <td style="text-align: center">=</td>
            <td>$ {{ @number_format(@$floor_area * @$floor_area_sq_ft)}}</td>
            <td></td>
        </tr>

        <tr>
            <td>Less depreciation @ {{@$valuation_cost->less_accrued_depreciation}}% (<b>minor deferred maintenance & functional obsolences</b>)</td>
            <td>{{@$valuation_cost->less_accrued_depreciation}}%</td>
            <td style="text-align: center"></td>
            <td></td>
            <td style="text-align: center">=</td>
            <td style="color:red">(${{@$valuation_cost->less_accrued_depreciation_total}})</td>
            <td></td>

        </tr>

        <tr>
            <td style="text-align: right"><b>Sub Total</b></td>
            <td></td>
            <td style="text-align: center"></td>
            <td></td>
            <td style="text-align: center">=</td>
            <td>$ {{@number_format((@$floor_area * @$floor_area_sq_ft) - @$valuation_cost->less_accrued_depreciation_total)}}</td>
            <td>$ {{@number_format((@$floor_area * @$floor_area_sq_ft) - @$valuation_cost->less_accrued_depreciation_total)}}</td>

        </tr>

        <tr>
            <td>Improvements(Fencing Landscaping)</td>
            <td></td>
            <td style="text-align: center"></td>
            <td></td>
            <td style="text-align: center">=</td>
            <td></td>
            <td>$ {{@$valuation_cost->improvements}}</td>

        </tr>

        <tr>
            <td style="text-align: right"><b>Sub Total Building and Improvements</b></td>
            <td></td>
            <td style="text-align: center"></td>
            <td></td>
            <td style="text-align: center"></td>
            <td></td>
            @php
                $first = (@$floor_area * @$floor_area_sq_ft);
               $second = @$first - @$valuation_cost->less_accrued_depreciation_total;
               if(@$valuation_cost->improvements > 0)
              {
              $third = @$second + str_replace(",", "", @$valuation_cost->improvements);
              }
            else
            {
            $third = @$second;
            }
            @endphp
            <td><b>$ {{@number_format($third)}}</b></td>
        </tr>

        <tr>
            <td>Land Area $ {{@$land->land_area_net}} sq.ft @ ${{@$valuation_cost->rate_sqft_land_area_net}} per sq.ft</td>
            <td style="text-align: right"> {{@$land->land_area_net}}</td>
            <td style="text-align: center">X</td>
            <td>$ {{@$valuation_cost->rate_sqft_land_area_net}}</td>
            <td style="text-align: center">=</td>
            <td></td>
            <td>$ {{@number_format(str_replace(",", "", @$land->land_area_net) * str_replace(",", "", @$valuation_cost->rate_sqft_land_area_net))}}</td>

        </tr>
        <tr>
            <td style="text-align: right"><b>Total Indicated Value</b></td>
            <td></td>
            <td style="text-align: center">0</td>
            <td></td>
            <td style="text-align: center">=</td>
            <td></td>
            <td><b>$ {{@number_format(@$third + (str_replace(",", "", @$land->land_area_net) * str_replace(",", "", @$valuation_cost->rate_sqft_land_area_net)))}}</b></td>

        </tr>
        <tr>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td style="text-align: center">&nbsp;</td>
            <td>&nbsp;</td>
            <td style="text-align: center">&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>

        </tr>
        <tr>
            <td><b>REPLACEMENT VALUE (Building & Improvements):(Rounded)</b></td>
            <td><b>$ {{@number_format(round($third))}}</b></td>
            <td style="text-align: center"></td>
            <td></td>
            <td style="text-align: center"></td>
            <td></td>
            <td></td>

        </tr>
        <tr>
            <td><b>Value of land(Rounded)</b></td>
            <td><b>$ {{@number_format(round(str_replace(",", "", @$land->land_area_net) * str_replace(",", "", @$valuation_cost->rate_sqft_land_area_net)))}}</b></td>
            <td style="text-align: center"></td>
            <td></td>
            <td style="text-align: center"></td>
            <td></td>
            <td></td>

        </tr>
        <tr>
            <td style="text-align: right"><b>Total</b></td>
            @php $total = round($third) + (round(str_replace(",", "", @$land->land_area_net) * str_replace(",", "", @$valuation_cost->rate_sqft_land_area_net)))
            @endphp
            <td><b>$ {{@number_format(@$total)}}</b></td>
            <td style="text-align: center"></td>
            <td></td>
            <td style="text-align: center"></td>
            <td></td>
            <td></td>

        </tr>
        </tbody>

    </table>

</div>


</body>
<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
    {{--<title>Listing Agreement Letter(Exclusive) </title>--}}

</head>

<body>

<div class="title mb-2">
    {{--<span><img src="{{@$image}}" width="150"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>--}}
</div>

{{--<div class="caption mb-2" style="padding-top: 10px">--}}
{{--<hr>--}}
{{--</div>--}}

<div class="first-box "></div>
<div class="main-content pd-t-30">
    <p class="fw-b pd-t-10"><u>COMPARATIVE SALES DATA & MARKET DATA APPROACH
        </u>
    </p>
    <br><br><br><br>
    <table class="table table-striped " id="comparables" style="" >
        <thead>
        <tr>
            <th style="border: none"></th>
            <th>Subject Property</th>
            <th>Comparable1</th>
            <th>Comparable2</th>
            <th>Comparable3</th>

        </tr>
        </thead>
        <tbody>

        <tr>
            <td><b>Address</b></td>
            <td><input type="text" name="property_address"  class="form-control property-row" value="{{@$comparables[0]->property_address}} "></td>
            <input type="hidden" name="valuation_id" value="{{$valuation->id}}">

            <input type="hidden" name="comparable1_id" value="{{@Session::get('comparable')[0]->id}}">
            <input type="hidden" name="comparable2_id" value="{{@Session::get('comparable')[1]->id}}">
            <input type="hidden" name="comparable3_id" value="{{@Session::get('comparable')[2]->id}}">
            <input type="hidden" name="comparable4_id" value="{{@Session::get('comparable')[3]->id}}">


            <td>
                <input type="text" name="comparable1_address"  class="form-control" value="{{@$comparables[0]->comparable1_address}}"></td>
            <td><input type="text" name="comparable2_address"  class="form-control" value="{{@$comparables[0]->comparable2_address}}"></td>
            <td><input type="text" name="comparable3_address"  class="form-control" value="{{@$comparables[0]->comparable3_address}}"></td>

        </tr>
        <tr>
            <td><b>Assessed per sq. ft. value</b></td>
            <td><input type="number" name="property_asessed_per_value" id="accessed_per_sq_val" class="form-control property-row" value="{{@$comparables[0]->property_asessed_per_value}}"></td>
            <td><input type="text" class="form-control" name="comparable1_asessed_per_value" value="{{@$comparables[0]->comparable1_asessed_per_value}}"></td>
            <td><input type="text" name="comparable2_asessed_per_value"  class="form-control" value="{{@$comparables[0]->comparable2_asessed_per_value}}"></td>
            <td><input type="text" name="comparable3_asessed_per_value"  class="form-control" value="{{@$comparables[0]->comparable3_asessed_per_value}}"></td>
        </tr>
        <tr>
            <td><b>Building Cost</b></td>
            <td><input type="number" name="property_building_cost"  id="building_cost" class="form-control property-row" value="{{@$comparables[0]->property_building_cost}}"></td>
            <td><input type="text" name="comparable1_building_cost" class="form-control"  value="{{@$comparables[0]->comparable1_building_cost}}"></td>
            <td><input type="text" name="comparable2_building_cost"  class="form-control" value="{{@$comparables[0]->comparable2_building_cost}}"></td>
            <td><input type="text" name="comparable3_building_cost"  class="form-control" value="{{@$comparables[0]->comparable3_building_cost}}"></td>
        </tr>
        <tr>
            <td><b>GPS coordinates</b></td>
            <td><input type="text" name="property_gps_coordinates"  class="form-control property-row" value="{{@$comparables[0]->property_gps_coordinates}}"></td>
            <td><input type="text" name="comparable1_gps_coordinates" class="form-control" value="{{@$comparables[0]->comparable1_gps_coordinates}}"></td>
            <td><input type="text" name="comparable2_gps_coordinates"  class="form-control" value="{{@$comparables[0]->comparable2_gps_coordinates}}"></td>
            <td><input type="text" name="comparable3_gps_coordinates"  class="form-control" value="{{@$comparables[0]->comparable3_gps_coordinates}}"></td>
        </tr>
        <tr>
            <td><b>Distance from Subject</b></td>
            <td><input type="text" name="property_distance_from_subject"  class="form-control property-row" value="{{@$comparables[0]->property_distance_from_subject}}"></td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" class="form-control" name="comparable1_distance" value="{{@$comparables[0]->comparable1_distance}}">
                    </div>
                    <div class="col-md-6"  style="float: right;">
                        <input type="text" class="form-control manualy-entere-row" name="comparable1_distance_from_subject" id="distance_from_subject_comparable1" value="{{@$comparables[0]->comparable1_distance_from_subject}}">
                    </div>
                </div>
            </td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" class="form-control" name="comparable2_distance" value="{{@$comparables[0]->comparable2_distance}}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row" name="comparable2_distance_from_subject" id="distance_from_subject_comparable2" value="{{@$comparables[0]->comparable2_distance_from_subject}}">
                    </div>
                </div>
            </td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" class="form-control" name="comparable3_distance" value="{{@$comparables[0]->comparable3_distance}}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row" name="comparable3_distance_from_subject" id="distance_from_subject_comparable3" value="{{@$comparables[0]->comparable3_distance_from_subject}}">
                    </div>
                </div>
            </td>

        </tr>

        <tr>
            <td><b>Date of Sale</b></td>
            <td><input type="text" name="property_date_of_sale"  class="form-control property-row" value="{{@$comparables[0]->property_date_of_sale}}"></td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" class="form-control" name="comparable1_datesale" value="{{@$comparables[0]->comparable1_datesale}}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row" name="comparable1_date_of_sale" id="date_of_sale_comparable1" value="{{@$comparables[0]->comparable1_date_of_sale}}">
                    </div>
                </div>
            </td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" class="form-control" name="comparable2_datesale" value="{{@$comparables[0]->comparable1_datesale}}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row" name="comparable2_date_of_sale" id="date_of_sale_comparable2" value="{{@$comparables[0]->comparable2_date_of_sale}}">
                    </div>
                </div>
            </td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" class="form-control" name="comparable3_datesale" value="{{@$comparables[0]->comparable3_datesale}}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row" name="comparable3_date_of_sale" id="date_of_sale_comparable3" value="{{@$comparables[0]->comparable3_date_of_sale}}">
                    </div>
                </div>
            </td>

        </tr>

        <tr>
            <td><b>Sale Price (BDS)</b></td>
            <td><input type="text" name="property_sale_price"  class="form-control property-row" value="{{@$comparables[0]->property_sale_price}}"></td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        @if(@$comparables[0]->comparable1_sale_price=='')
                            <input type="text" class="form-control" name="comparable1_sale_price" id="sale_price_comparable1" placeholder="" value="{{@number_format(Session::get('comparable')[0]->sale_price)}}">
                        @else
                            <input type="text" class="form-control" name="comparable1_sale_price" id="sale_price_comparable1" placeholder="" value="{{@$comparables[0]->comparable1_sale_price}}">
                        @endif
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row" name="comparable1_second_sale_price" id="sale_price_second_comparable1" value="{{@$comparables[0]->comparable1_second_sale_price}}">
                    </div>
                </div>
            </td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        @if(@$comparables[0]->comparable2_sale_price=='')
                            <input type="text" class="form-control"  name="comparable2_sale_price" id="sale_price_comparable2" placeholder=""
                                   value="{{@number_format(Session::get('comparable')[1]->sale_price)}}">
                        @else
                            <input type="text" class="form-control"  name="comparable2_sale_price" id="sale_price_comparable2" placeholder=""
                                   value="{{@$comparables[0]->comparable2_sale_price}}">
                        @endif
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row"  name="comparable2_second_sale_price" id="sale_price_second_comparable2" value="{{@$comparables[0]->comparable2_second_sale_price}}">
                    </div>
                </div>
            </td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        @if(@$comparables[0]->comparable3_sale_price=='')

                            <input type="text" class="form-control"  name="comparable3_sale_price" id="sale_price_comparable3" placeholder=""
                                   value="{{@number_format(Session::get('comparable')[2]->sale_price)}}">
                        @else
                            <input type="text" class="form-control"  name="comparable3_sale_price" id="sale_price_comparable3" placeholder=""
                                   value="{{@$comparables[0]->comparable3_sale_price}}">
                        @endif
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row" name="comparable3_second_sale_price" id="sale_price_second_comparable3" value="{{@$comparables[0]->comparable3_second_sale_price}}">
                    </div>
                </div>
            </td>

        </tr>
        <tr>
            <td><b>Source</b></td>
            <td><input type="text" name="property_source"  class="form-control property-row" value="{{@$comparables[0]->property_source}}"></td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" class="form-control" name="comparable1_source" value="{{@$comparables[0]->comparable1_source}}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row" name="comparable1_source2" id="source_comparable1" value="{{@$comparables[0]->comparable1_source2}}">
                    </div>
                </div>
            </td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" class="form-control"  name="comparable2_source" value="{{@$comparables[0]->comparable2_source}}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row"  name="comparable2_source2" id="source_comparable2" value="{{@$comparables[0]->comparable2_source2}}">
                    </div>
                </div>
            </td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" class="form-control"  name="comparable3_source" value="{{@$comparables[0]->comparable3_source}}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row" name="comparable3_source2" id="source_comparable3" value="{{@$comparables[0]->comparable3_source2}}">
                    </div>
                </div>
            </td>

        </tr>

        <tr>
            <td><b>Comparable Type</b></td>
            <td><input type="text" name="property_comparable_type"  class="form-control property-row" value="{{@$comparables[0]->property_comparable_type}}"></td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" class="form-control"  name="comparable1_type" value="{{@$comparables[0]->comparable1_type}}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row"  name="comparable1_type2" id="type_comparable1" value="{{@$comparables[0]->comparable1_type2}}">
                    </div>
                </div>
            </td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" class="form-control" name="comparable2_type" value="{{@$comparables[0]->comparable2_type}}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row" name="comparable2_type2" id="type_comparable2" value="{{@$comparables[0]->comparable2_type2}}">
                    </div>
                </div>
            </td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" class="form-control" name="comparable3_type" value="{{@$comparables[0]->comparable3_type}}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row" name="comparable3_type2" id="type_comparable3" value="{{@$comparables[0]->comparable3_type2}}">
                    </div>
                </div>
            </td>


        </tr>

        <tr>
            <td><b>Location</b></td>
            <td><input type="text" name="property_location"  class="form-control property-row" value="{{@$comparables[0]->property_county}}"></td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" class="form-control" name="comparable1_location" value="{{@$comparables[0]->comparable1_location}}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row" name="comparable1_location2" id="location_comparable1" value="{{@$comparables[0]->comparable1_location2}}">
                    </div>
                </div>
            </td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" class="form-control"  name="comparable2_location" value="{{@$comparables[0]->comparable2_location}}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row" name="comparable2_location2" id="location_comparable2" value="{{@$comparables[0]->comparable2_location2}}">
                    </div>
                </div>
            </td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" class="form-control" name="comparable3_location" value="{{@$comparables[0]->comparable3_location}}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row" name="comparable3_location2" id="location_comparable3" value="{{@$comparables[0]->comparable3_location2}}">
                    </div>
                </div>
            </td>

        </tr>

        <tr>
            <td><b>Site Area (sq. ft)</b></td>
            <td><input type="text" name="property_site_area" class="form-control property-row" id="site_area" value="{{@$comparables[0]->property_site_area}}"></td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        {{--<input type="text" class="form-control"  value="{{Session::get('comparable.')->land_net_area_sq_ft}}">--}}
                        <input type="text" class="form-control" name="comparable1_site_area" id="site_area_comparable1" value="{{@$comparables[0]->comparable1_site_area}}" >
                    </div>
                    <div class="col-md-6" style="float: right">
                        <input type="text" class="form-control site_area_val calculated-row" name="comparable1_site_area2" id="site_area_cal_val_comparable1" value="{{@$comparables[0]->comparable1_site_area2}}" readonly>
                    </div>
                </div>
            </td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        {{--<input type="text" class="form-control"  value="{{Session::get('comparable.')->land_net_area_sq_ft}}">--}}
                        <input type="text" class="form-control" name="comparable2_site_area" id="site_area_comparable2" value="{{@$comparables[0]->comparable2_site_area}}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control site_area_val calculated-row" name="comparable2_site_area2" id="site_area_cal_val_comparable2" value="{{@$comparables[0]->comparable2_site_area2}}" readonly>
                    </div>
                </div>
            </td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        {{--<input type="text" class="form-control"  value="{{Session::get('comparable.')->land_net_area_sq_ft}}">--}}
                        <input type="text" class="form-control" name="comparable3_site_area" id="site_area_comparable3" value="{{@$comparables[0]->comparable3_site_area}}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control site_area_val calculated-row" name="comparable3_site_area2" id="site_area_cal_val_comparable3" value="{{@$comparables[0]->comparable3_site_area2}}" readonly>
                    </div>
                </div>
            </td>

        </tr>

        <tr>
            <td><b>Building Type</b></td>
            <td><input type="text" name="property_building_type"  class="form-control property-row" value="{{@$improvements->building_type->value}}"></td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" class="form-control"  name="comparable1_building_type" value="{{@Session::get('comparable')[0]->construction ?? @$comparables[0]->comparable1_building_type}}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row" name="comparable1_building_type2" id="building_type_comparable1" value="{{@$comparables[0]->comparable1_building_type2}}">
                    </div>
                </div>
            </td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" class="form-control"  name="comparable2_building_type" value="{{@Session::get('comparable')[1]->construction ?? @$comparables[0]->comparable2_building_type}}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row" name="comparable2_building_type2" id="building_type_comparable2" value="{{@$comparables[0]->comparable2_building_type2}}">
                    </div>
                </div>
            </td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" class="form-control" name="comparable3_building_type" value="{{@Session::get('comparable')[2]->construction ?? @$comparables[0]->comparable3_building_type}}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row"  name="comparable3_building_type2" id="building_type_comparable3" value="{{@$comparables[0]->comparable3_building_type2}}">
                    </div>
                </div>
            </td>

        </tr>

        <tr>
            <td><b>Design Style</b></td>
            <td> <input type="text" name="property_design_style"  class="form-control property-row" value="{{@$improvements->design_style->value}}"></td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" class="form-control" name="comparable1_design_style" value="{{@Session::get('comparable')[0]->type ?? @$comparables[0]->comparable1_design_style}}" >
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row" name="comparable1_design_style2" id="design_style_comparable1" value="{{@$comparables[0]->comparable1_design_style2}}">
                    </div>
                </div>
            </td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" class="form-control"  name="comparable2_design_style" value="{{@Session::get('comparable')[1]->type ?? @$comparables[0]->comparable2_design_style}}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row" name="comparable2_design_style2" id="design_style_comparable2" value="{{@$comparables[0]->comparable2_design_style2}}">
                    </div>
                </div>
            </td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" class="form-control" name="comparable3_design_style" value="{{@Session::get('comparable')[2]->type ?? @$comparables[0]->comparable3_design_style}}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row" name="comparable3_design_style2" id="design_style_comparable3" value="{{@$comparables[0]->comparable3_design_style2}}">
                    </div>
                </div>
            </td>

        </tr>

        <tr>
            <td><b>Age/Condition</b></td>
            <td><input type="text" name="property_age"  class="form-control property-row" value="{{@$neighbourhood->confirmity_age[0]->value}} {{@$neighbourhood->confirmity_condition[0]->value}}"></td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" name="comparable1_age"  class="form-control "
                               value="{{@Session::get('comparable')[0]->age ?? @$comparables[0]->comparable1_age }}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" name="comparable1_age2" id="age_comparable1" class="form-control manualy-entere-row" value="{{@$comparables[0]->age_comparable1}}">
                    </div>
                </div>
            </td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" name="comparable2_age"  class="form-control" value="{{@Session::get('comparable')[1]->age ?? @$comparables[0]->comparable2_age}}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" name="comparable2_age2" id="age_comparable2" class="form-control manualy-entere-row " value="{{@$comparables[0]->age_comparable2}}">
                    </div>
                </div>
            </td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" name="comparable3_age"  class="form-control" value="{{@Session::get('comparable')[2]->age ?? @$comparables[0]->comparable3_age}}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" name="comparable3_age2" id="age_comparable3" class="form-control manualy-entere-row" value="{{@$comparables[0]->age_comparable3}}">
                    </div>
                </div>
            </td>

        </tr>
        <tr>
            <td><b>Gross Living Area (sq. ft.)</b></td>
            <td><input type="number" name="property_gross_living_area" id="gross" class="form-control property-row" value="{{@$comparables[0]->property_gross_living_area}}"></td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" name="comparable1_gross_living_area" id="living_area_comparable1" class="form-control " value="{{@$comparables[0]->comparable1_gross_living_area}}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" name="comparable1_gross_living_area2" id="calculated_gross_living_area_comparable1" class="form-control  calculated-row" value="{{@$comparables[0]->comparable1_gross_living_area2}}" readonly>
                    </div>
                </div>
            </td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" name="comparable2_gross_living_area" id="living_area_comparable2" class="form-control " value="{{@$comparables[0]->comparable2_gross_living_area}}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" name="comparable2_gross_living_area2" id="calculated_gross_living_area_comparable2" class="form-control calculated-row" value="{{@$comparables[0]->comparable2_gross_living_area2}}" readonly>
                    </div>
                </div>
            </td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" name="comparable3_gross_living_area" id="living_area_comparable3" class="form-control " value="{{@$comparables[0]->comparable3_gross_living_area}}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" name="comparable4_gross_living_area2" id="calculated_gross_living_area_comparable3" class="form-control calculated-row" value="{{@$comparables[0]->comparable4_gross_living_area2}}" readonly>
                    </div>
                </div>
            </td>

        </tr>
        <tr>
            <td><b>Bedroom (total)</b></td>
            <td> <input type="text" name="property_bedroom"  class="form-control property-row" value="{{@$comparables[0]->property_bedroom}}"></td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" class="form-control" name="comparable1_bedroom" value="{{@Session::get('comparable')[0]->bedroom ?? @$comparables[0]->comparable1_bedroom}}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row" name="comparable1_bedroom2" id="bedroom_total_comparable1" value="{{@$comparables[0]->comparable1_bedroom2}}">
                    </div>
                </div>
            </td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" class="form-control" name="comparable2_bedroom" value="{{@Session::get('comparable')[1]->bedroom ?? @$comparables[0]->comparable2_bedroom}}" >
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row"  name="comparable2_bedroom2" id="bedroom_total_comparable2" value="{{@$comparables[0]->comparable2_bedroom2}}">
                    </div>
                </div>
            </td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" class="form-control" name="comparable3_bedroom"  value="{{@Session::get('comparable')[2]->bedroom ?? @$comparables[0]->comparable3_bedroom}}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row" name="comparable3_bedroom2" id="bedroom_total_comparable3" value="{{@$comparables[0]->comparable3_bedroom2}}">
                    </div>
                </div>
            </td>

        </tr>
        <tr>
            <td><b>Bathrooms (total)</b></td>
            <td><input type="text" name="property_bathrooms"  class="form-control property-row" value="{{@$comparables[0]->property_bathrooms}}"></td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" class="form-control" name="comparable1_bathrooms" value="{{@Session::get('comparable')[0]->bathroom ?? @$comparables[0]->comparable1_bathrooms}}" >
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row" name="comparable1_bathrooms2" id="bathroom_total_comparable1" value="{{@$comparables[0]->comparable1_bathrooms2}}">
                    </div>
                </div>
            </td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" class="form-control" name="comparable2_bathrooms" value="{{@Session::get('comparable')[1]->bathroom ?? @$comparables[0]->comparable2_bathrooms}}" >
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row" name="comparable2_bathrooms2" id="bathroom_total_comparable2" value="{{@$comparables[0]->comparable2_bathrooms2}}">
                    </div>
                </div>
            </td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" class="form-control" name="comparable3_bathrooms" value="{{@Session::get('comparable')[2]->bathroom ?? @$comparables[0]->comparable3_bathrooms}} " >
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row" name="comparable3_bathrooms2" id="bathroom_total_comparable3" value="{{@$comparables[0]->comparable3_bathrooms2}}">
                    </div>
                </div>
            </td>


        </tr>
        <tr>
            <td><b>Improvements</b></td>
            <td><input type="text" name="property_improvements"  class="form-control property-row" value="{{@$comparables[0]->property_improvements}}"></td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" class="form-control" name="comparable1_improvements" value="{{@$comparables[0]->comparable1_improvements}}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row" value="{{@$comparables[0]->comparable1_improvements2}}" name="comparable1_improvements2" id="improvement_comparable1">
                    </div>
                </div>
            </td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" class="form-control" name="comparable2_improvements" value="{{@$comparables[0]->comparable2_improvements}}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row" value="{{@$comparables[0]->comparable2_improvements2}}" name="comparable2_improvements2" id="improvement_comparable2">
                    </div>
                </div>
            </td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" class="form-control" name="comparable3_improvements" value="{{@$comparables[0]->comparable3_improvements}}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row" value="{{@$comparables[0]->comparable3_improvements2}}" name="comparable3_improvements2" id="improvement_comparable3">
                    </div>
                </div>
            </td>

        </tr>
        <tr>
            <td class="hightlight-row"><b>Adjustments (Gross/Net)</b></td>
            <td><input type="text" name="property_adjustments"  class="form-control property-row" value="{{@$comparables[0]->property_adjustments}}"></td>
            <td class="">
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" name="comparable1_adjustments"  id="adjustment_gross_net_first_comparable1" class="form-control calculated-row" value="{{@$comparables[0]->comparable1_adjustments}}" readonly>
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" name="comparable1_adjustments2"  class="form-control calculated-row" id="adjustment_gross_net_comparable1" value="{{@$comparables[0]->comparable1_adjustments2}}" readonly>
                    </div>
                </div>
            </td>

            <td class="">
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" name="comparable2_adjustments" id="adjustment_gross_net_first_comparable2" class="form-control calculated-row" value="{{@$comparables[0]->comparable2_adjustments}}" readonly>
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" name="comparable2_adjustments2"  class="form-control calculated-row" id="adjustment_gross_net_comparable2" value="{{@$comparables[0]->comparable2_adjustments2}}" readonly>
                    </div>
                </div>
            </td>
            <td class="">
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" name="comparable3_adjustments" id="adjustment_gross_net_first_comparable3" class="form-control calculated-row" value="{{@$comparables[0]->comparable3_adjustments}}" readonly>
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" name="comparable3_adjustments2"  class="form-control calculated-row" id="adjustment_gross_net_comparable3" value="{{@$comparables[0]->comparable3_adjustments2}}" readonly>
                    </div>
                </div>
            </td>

        </tr>
        <tr>
            <td class="hightlight-row"><b>Adjusted Values</b></td>
            <td><input type="text" name="property_adjusted_values"  class="form-control property-row" value="{{@$comparables[0]->property_adjusted_values}}"></td>
            <td><input type="text" name="comparable1_adjusted_values"  class="form-control calculated-row" id="adjusted_values_comparable1" value="{{@$comparables[0]->comparable1_adjusted_values}}"></td>
            <td><input type="text" name="comparable2_adjusted_values"  class="form-control calculated-row" value="{{@$comparables[0]->comparable2_adjusted_values}}" id="adjusted_values_comparable2"></td>
            <td><input type="text" name="comparable3_adjusted_values"  class="form-control calculated-row" value="{{@$comparables[0]->comparable3_adjusted_values}}" id="adjusted_values_comparable3"></td>

        </tr>
        <tr>
            <td class="hightlight-row"><b>Market Adjustment</b></td>
            <td><input type="text" name="property_market_adjusted"  class="form-control property-row" id="market_adjustment_comparable1" value="{{@$comparables[0]->property_market_adjusted}}"></td>
            <td><input type="text" name="comparable1_market_adjusted"  class="form-control" id="market_adjustment_comparable2" value="{{@$comparables[0]->comparable1_market_adjusted}}"></td>
            <td><input type="text" name="comparable2_market_adjusted"  class="form-control" id="market_adjustment_comparable3" value="{{@$comparables[0]->comparable2_market_adjusted}}"></td>
            <td><input type="text" name="comparable3_market_adjusted"  class="form-control" id="market_adjustment_comparable4" value="{{@$comparables[0]->comparable3_market_adjusted}}"></td>
        </tr>
        <tr>
            <td class="hightlight-row"><b>Adjust Price </b></td>
            <td><input type="text" name="property_adjust_price"  class="form-control property-row" value="{{@$comparables[0]->property_adjust_price}}"></td>
            <td><input type="text" name="comparable1_adjust_price"  class="form-control calculated-row" id="adjust_price_comparable1" value="{{@$comparables[0]->comparable1_adjust_price}}"></td>
            <td><input type="text" name="comparable2_adjust_price"  class="form-control calculated-row" id="adjust_price_comparable2" value="{{@$comparables[0]->comparable2_adjust_price}}"></td>
            <td><input type="text" name="comparable3_adjust_price"  class="form-control calculated-row" id="adjust_price_comparable3" value="{{@$comparables[0]->comparable3_adjust_price}}"></td>

        </tr>

        </tbody>
        {{--<tr>--}}
        {{--<th colspan="2"><b>Value by Comparison</b></th>--}}
        {{--<td colspan="2"><input type="text" class="form-control manualy-entere-row" name="value_by_comparison" value="{{@$comparables[0]->value_by_comparison}}"></td>--}}
        {{--</tr>--}}
    </table>
    <p class="fw-b pd-t-20" >In my opinion as of the  {{date("j"),strtotime(@$comparable_notes->valuation_date)}}th day of {{date("F"),strtotime(@$comparable_notes->valuation_date)}}, {{date("Y"),strtotime(@$comparable_notes->valuation_date)}} the Value of the Property is <b>BDS. $415,000.00.</b></p>

    <p class="fw-b pd-t-20 " ><b> Market Value (Building & Land)
            =
            Bds. $415,000.00</b></p>


</div>


</body>
<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
    {{--<title>Listing Agreement Letter(Exclusive) </title>--}}

</head>

<body>

<div class="title mb-2">
    {{--<span><img src="{{@$image}}" width="150"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>--}}
</div>

{{--<div class="caption mb-2" style="padding-top: 10px">--}}
{{--<hr>--}}
{{--</div>--}}

<div class="first-box "></div>
<div class="main-content pd-t-30">
    <p class="fw-b pd-t-10"><u>COMPARATIVE LAND SALES DATA
        </u>
    </p>
    <br><br><br><br>
    <table class="table table-striped " id="comparables" style="" >
        <thead>
        <tr>
            <th style="border: none"></th>
            <th>Subject Property</th>
            <th>Comparable1</th>
            <th>Comparable2</th>
            <th>Comparable3</th>

        </tr>
        </thead>
        <tbody>

        <tr>
            <td><b>Address</b></td>
            <td><input type="text" name="property_address"  class="form-control property-row" value="{{@$comparables_land[0]->property_address}} "></td>
            <input type="hidden" name="valuation_id" value="{{$valuation->id}}">

            <input type="hidden" name="comparable1_id" value="{{@Session::get('comparable')[0]->id}}">
            <input type="hidden" name="comparable2_id" value="{{@Session::get('comparable')[1]->id}}">
            <input type="hidden" name="comparable3_id" value="{{@Session::get('comparable')[2]->id}}">
            <input type="hidden" name="comparable4_id" value="{{@Session::get('comparable')[3]->id}}">


            <td>
                <input type="text" name="comparable1_address"  class="form-control" value="{{@$comparables_land[0]->comparable1_address}}"></td>
            <td><input type="text" name="comparable2_address"  class="form-control" value="{{@$comparables_land[0]->comparable2_address}}"></td>
            <td><input type="text" name="comparable3_address"  class="form-control" value="{{@$comparables_land[0]->comparable3_address}}"></td>

        </tr>
        <tr>
            <td><b>Assessed per sq. ft. value</b></td>
            <td><input type="number" name="property_asessed_per_value" id="accessed_per_sq_val" class="form-control property-row" value="{{@$comparables_land[0]->property_asessed_per_value}}"></td>
            <td><input type="text" class="form-control" name="comparable1_asessed_per_value" value="{{@$comparables_land[0]->comparable1_asessed_per_value}}"></td>
            <td><input type="text" name="comparable2_asessed_per_value"  class="form-control" value="{{@$comparables_land[0]->comparable2_asessed_per_value}}"></td>
            <td><input type="text" name="comparable3_asessed_per_value"  class="form-control" value="{{@$comparables_land[0]->comparable3_asessed_per_value}}"></td>
        </tr>
        <tr>
            <td><b>Building Cost</b></td>
            <td><input type="number" name="property_building_cost"  id="building_cost" class="form-control property-row" value="{{@$comparables_land[0]->property_building_cost}}"></td>
            <td><input type="text" name="comparable1_building_cost" class="form-control"  value="{{@$comparables_land[0]->comparable1_building_cost}}"></td>
            <td><input type="text" name="comparable2_building_cost"  class="form-control" value="{{@$comparables_land[0]->comparable2_building_cost}}"></td>
            <td><input type="text" name="comparable3_building_cost"  class="form-control" value="{{@$comparables_land[0]->comparable3_building_cost}}"></td>
        </tr>
        <tr>
            <td><b>GPS coordinates</b></td>
            <td><input type="text" name="property_gps_coordinates"  class="form-control property-row" value="{{@$comparables_land[0]->property_gps_coordinates}}"></td>
            <td><input type="text" name="comparable1_gps_coordinates" class="form-control" value="{{@$comparables_land[0]->comparable1_gps_coordinates}}"></td>
            <td><input type="text" name="comparable2_gps_coordinates"  class="form-control" value="{{@$comparables_land[0]->comparable2_gps_coordinates}}"></td>
            <td><input type="text" name="comparable3_gps_coordinates"  class="form-control" value="{{@$comparables_land[0]->comparable3_gps_coordinates}}"></td>
        </tr>
        <tr>
            <td><b>Distance from Subject</b></td>
            <td><input type="text" name="property_distance_from_subject"  class="form-control property-row" value="{{@$comparables_land[0]->property_distance_from_subject}}"></td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" class="form-control" name="comparable1_distance" value="{{@$comparables_land[0]->comparable1_distance}}">
                    </div>
                    <div class="col-md-6"  style="float: right;">
                        <input type="text" class="form-control manualy-entere-row" name="comparable1_distance_from_subject" id="distance_from_subject_comparable1" value="{{@$comparables_land[0]->comparable1_distance_from_subject}}">
                    </div>
                </div>
            </td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" class="form-control" name="comparable2_distance" value="{{@$comparables_land[0]->comparable2_distance}}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row" name="comparable2_distance_from_subject" id="distance_from_subject_comparable2" value="{{@$comparables_land[0]->comparable2_distance_from_subject}}">
                    </div>
                </div>
            </td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" class="form-control" name="comparable3_distance" value="{{@$comparables_land[0]->comparable3_distance}}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row" name="comparable3_distance_from_subject" id="distance_from_subject_comparable3" value="{{@$comparables_land[0]->comparable3_distance_from_subject}}">
                    </div>
                </div>
            </td>

        </tr>

        <tr>
            <td><b>Date of Sale</b></td>
            <td><input type="text" name="property_date_of_sale"  class="form-control property-row" value="{{@$comparables_land[0]->property_date_of_sale}}"></td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" class="form-control" name="comparable1_datesale" value="{{@$comparables_land[0]->comparable1_datesale}}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row" name="comparable1_date_of_sale" id="date_of_sale_comparable1" value="{{@$comparables_land[0]->comparable1_date_of_sale}}">
                    </div>
                </div>
            </td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" class="form-control" name="comparable2_datesale" value="{{@$comparables_land[0]->comparable1_datesale}}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row" name="comparable2_date_of_sale" id="date_of_sale_comparable2" value="{{@$comparables_land[0]->comparable2_date_of_sale}}">
                    </div>
                </div>
            </td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" class="form-control" name="comparable3_datesale" value="{{@$comparables_land[0]->comparable3_datesale}}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row" name="comparable3_date_of_sale" id="date_of_sale_comparable3" value="{{@$comparables_land[0]->comparable3_date_of_sale}}">
                    </div>
                </div>
            </td>

        </tr>

        <tr>
            <td><b>Sale Price (BDS)</b></td>
            <td><input type="text" name="property_sale_price"  class="form-control property-row" value="{{@$comparables_land[0]->property_sale_price}}"></td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        @if(@$comparables_land[0]->comparable1_sale_price=='')
                            <input type="text" class="form-control" name="comparable1_sale_price" id="sale_price_comparable1" placeholder="" value="{{@number_format(Session::get('comparable')[0]->sale_price)}}">
                        @else
                            <input type="text" class="form-control" name="comparable1_sale_price" id="sale_price_comparable1" placeholder="" value="{{@$comparables_land[0]->comparable1_sale_price}}">
                        @endif
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row" name="comparable1_second_sale_price" id="sale_price_second_comparable1" value="{{@$comparables_land[0]->comparable1_second_sale_price}}">
                    </div>
                </div>
            </td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        @if(@$comparables_land[0]->comparable2_sale_price=='')
                            <input type="text" class="form-control"  name="comparable2_sale_price" id="sale_price_comparable2" placeholder=""
                                   value="{{@number_format(Session::get('comparable')[1]->sale_price)}}">
                        @else
                            <input type="text" class="form-control"  name="comparable2_sale_price" id="sale_price_comparable2" placeholder=""
                                   value="{{@$comparables_land[0]->comparable2_sale_price}}">
                        @endif
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row"  name="comparable2_second_sale_price" id="sale_price_second_comparable2" value="{{@$comparables_land[0]->comparable2_second_sale_price}}">
                    </div>
                </div>
            </td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        @if(@$comparables_land[0]->comparable3_sale_price=='')

                            <input type="text" class="form-control"  name="comparable3_sale_price" id="sale_price_comparable3" placeholder=""
                                   value="{{@number_format(Session::get('comparable')[2]->sale_price)}}">
                        @else
                            <input type="text" class="form-control"  name="comparable3_sale_price" id="sale_price_comparable3" placeholder=""
                                   value="{{@$comparables_land[0]->comparable3_sale_price}}">
                        @endif
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row" name="comparable3_second_sale_price" id="sale_price_second_comparable3" value="{{@$comparables_land[0]->comparable3_second_sale_price}}">
                    </div>
                </div>
            </td>

        </tr>
        <tr>
            <td><b>Source</b></td>
            <td><input type="text" name="property_source"  class="form-control property-row" value="{{@$comparables_land[0]->property_source}}"></td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" class="form-control" name="comparable1_source" value="{{@$comparables_land[0]->comparable1_source}}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row" name="comparable1_source2" id="source_comparable1" value="{{@$comparables_land[0]->comparable1_source2}}">
                    </div>
                </div>
            </td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" class="form-control"  name="comparable2_source" value="{{@$comparables_land[0]->comparable2_source}}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row"  name="comparable2_source2" id="source_comparable2" value="{{@$comparables_land[0]->comparable2_source2}}">
                    </div>
                </div>
            </td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" class="form-control"  name="comparable3_source" value="{{@$comparables_land[0]->comparable3_source}}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row" name="comparable3_source2" id="source_comparable3" value="{{@$comparables_land[0]->comparable3_source2}}">
                    </div>
                </div>
            </td>

        </tr>

        <tr>
            <td><b>Comparable Type</b></td>
            <td><input type="text" name="property_comparable_type"  class="form-control property-row" value="{{@$comparables_land[0]->property_comparable_type}}"></td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" class="form-control"  name="comparable1_type" value="{{@$comparables_land[0]->comparable1_type}}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row"  name="comparable1_type2" id="type_comparable1" value="{{@$comparables_land[0]->comparable1_type2}}">
                    </div>
                </div>
            </td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" class="form-control" name="comparable2_type" value="{{@$comparables_land[0]->comparable2_type}}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row" name="comparable2_type2" id="type_comparable2" value="{{@$comparables_land[0]->comparable2_type2}}">
                    </div>
                </div>
            </td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" class="form-control" name="comparable3_type" value="{{@$comparables_land[0]->comparable3_type}}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row" name="comparable3_type2" id="type_comparable3" value="{{@$comparables_land[0]->comparable3_type2}}">
                    </div>
                </div>
            </td>


        </tr>

        <tr>
            <td><b>Location</b></td>
            <td><input type="text" name="property_location"  class="form-control property-row" value="{{@$comparables_land->property_location}}"></td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" class="form-control" name="comparable1_location" value="{{@$comparables_land[0]->comparable1_location}}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row" name="comparable1_location2" id="location_comparable1" value="{{@$comparables_land[0]->comparable1_location2}}">
                    </div>
                </div>
            </td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" class="form-control"  name="comparable2_location" value="{{@$comparables_land[0]->comparable2_location}}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row" name="comparable2_location2" id="location_comparable2" value="{{@$comparables_land[0]->comparable2_location2}}">
                    </div>
                </div>
            </td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" class="form-control" name="comparable3_location" value="{{@$comparables_land[0]->comparable3_location}}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row" name="comparable3_location2" id="location_comparable3" value="{{@$comparables_land[0]->comparable3_location2}}">
                    </div>
                </div>
            </td>

        </tr>

        <tr>
            <td><b>Site Area (sq. ft)</b></td>
            <td><input type="text" name="property_site_area" class="form-control property-row" id="site_area" value="{{@$comparables_land[0]->property_site_area}}"></td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left">
                        {{--<input type="text" class="form-control"  value="{{Session::get('comparable.')->land_net_area_sq_ft}}">--}}
                        <input type="text" class="form-control" name="comparable1_site_area" id="site_area_comparable1" value="{{@$comparables_land[0]->comparable1_site_area}}" >
                    </div>
                    <div class="col-md-6" style="float: right">
                        <input type="text" class="form-control site_area_val calculated-row" name="comparable1_site_area2" id="site_area_cal_val_comparable1" value="{{@$comparables_land[0]->comparable1_site_area2}}" readonly>
                    </div>
                </div>
            </td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        {{--<input type="text" class="form-control"  value="{{Session::get('comparable.')->land_net_area_sq_ft}}">--}}
                        <input type="text" class="form-control" name="comparable2_site_area" id="site_area_comparable2" value="{{@$comparables_land[0]->comparable2_site_area}}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control site_area_val calculated-row" name="comparable2_site_area2" id="site_area_cal_val_comparable2" value="{{@$comparables_land[0]->comparable2_site_area2}}" readonly>
                    </div>
                </div>
            </td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        {{--<input type="text" class="form-control"  value="{{Session::get('comparable.')->land_net_area_sq_ft}}">--}}
                        <input type="text" class="form-control" name="comparable3_site_area" id="site_area_comparable3" value="{{@$comparables_land[0]->comparable3_site_area}}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control site_area_val calculated-row" name="comparable3_site_area2" id="site_area_cal_val_comparable3" value="{{@$comparables_land[0]->comparable3_site_area2}}" readonly>
                    </div>
                </div>
            </td>

        </tr>

        <tr>
            <td><b>Improvements</b></td>
            <td><input type="text" name="property_improvements"  class="form-control property-row" value="{{@$comparables_land[0]->property_improvements}}"></td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" class="form-control" name="comparable1_improvements" value="{{@$comparables_land[0]->comparable1_improvements}}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row" value="{{@$comparables_land[0]->comparable1_improvements2}}" name="comparable1_improvements2" id="improvement_comparable1">
                    </div>
                </div>
            </td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" class="form-control" name="comparable2_improvements" value="{{@$comparables_land[0]->comparable2_improvements}}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row" value="{{@$comparables_land[0]->comparable2_improvements2}}" name="comparable2_improvements2" id="improvement_comparable2">
                    </div>
                </div>
            </td>
            <td>
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" class="form-control" name="comparable3_improvements" value="{{@$comparables_land[0]->comparable3_improvements}}">
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" class="form-control manualy-entere-row" value="{{@$comparables_land[0]->comparable3_improvements2}}" name="comparable3_improvements2" id="improvement_comparable3">
                    </div>
                </div>
            </td>

        </tr>
        <tr>
            <td class="hightlight-row"><b>Adjustments (Gross/Net)</b></td>
            <td><input type="text" name="property_adjustments"  class="form-control property-row" value="{{@$comparables_land[0]->property_adjustments}}"></td>
            <td class="">
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" name="comparable1_adjustments"  id="adjustment_gross_net_first_comparable1" class="form-control calculated-row" value="{{@$comparables_land[0]->comparable1_adjustments}}" readonly>
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" name="comparable1_adjustments2"  class="form-control calculated-row" id="adjustment_gross_net_comparable1" value="{{@$comparables_land[0]->comparable1_adjustments2}}" readonly>
                    </div>
                </div>
            </td>

            <td class="">
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" name="comparable2_adjustments" id="adjustment_gross_net_first_comparable2" class="form-control calculated-row" value="{{@$comparables_land[0]->comparable2_adjustments}}" readonly>
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" name="comparable2_adjustments2"  class="form-control calculated-row" id="adjustment_gross_net_comparable2" value="{{@$comparables_land[0]->comparable2_adjustments2}}" readonly>
                    </div>
                </div>
            </td>
            <td class="">
                <div class="row">
                    <div class="col-md-6" style="float: left;">
                        <input type="text" name="comparable3_adjustments" id="adjustment_gross_net_first_comparable3" class="form-control calculated-row" value="{{@$comparables_land[0]->comparable3_adjustments}}" readonly>
                    </div>
                    <div class="col-md-6" style="float: right;">
                        <input type="text" name="comparable3_adjustments2"  class="form-control calculated-row" id="adjustment_gross_net_comparable3" value="{{@$comparables_land[0]->comparable3_adjustments2}}" readonly>
                    </div>
                </div>
            </td>

        </tr>
        <tr>
            <td class="hightlight-row"><b>Adjusted Values</b></td>
            <td><input type="text" name="property_adjusted_values"  class="form-control property-row" value="{{@$comparables_land[0]->property_adjusted_values}}"></td>
            <td><input type="text" name="comparable1_adjusted_values"  class="form-control calculated-row" id="adjusted_values_comparable1" value="{{@$comparables_land[0]->comparable1_adjusted_values}}"></td>
            <td><input type="text" name="comparable2_adjusted_values"  class="form-control calculated-row" value="{{@$comparables_land[0]->comparable2_adjusted_values}}" id="adjusted_values_comparable2"></td>
            <td><input type="text" name="comparable3_adjusted_values"  class="form-control calculated-row" value="{{@$comparables_land[0]->comparable3_adjusted_values}}" id="adjusted_values_comparable3"></td>

        </tr>
        <tr>
            <td class="hightlight-row"><b>Market Adjustment</b></td>
            <td><input type="text" name="property_market_adjusted"  class="form-control property-row" id="market_adjustment_comparable1" value="{{@$comparables_land[0]->property_market_adjusted}}"></td>
            <td><input type="text" name="comparable1_market_adjusted"  class="form-control" id="market_adjustment_comparable2" value="{{@$comparables_land[0]->comparable1_market_adjusted}}"></td>
            <td><input type="text" name="comparable2_market_adjusted"  class="form-control" id="market_adjustment_comparable3" value="{{@$comparables_land[0]->comparable2_market_adjusted}}"></td>
            <td><input type="text" name="comparable3_market_adjusted"  class="form-control" id="market_adjustment_comparable4" value="{{@$comparables_land[0]->comparable3_market_adjusted}}"></td>
        </tr>
        <tr>
            <td class="hightlight-row"><b>Adjust Price </b></td>
            <td><input type="text" name="property_adjust_price"  class="form-control property-row" value="{{@$comparables_land[0]->property_adjust_price}}"></td>
            <td><input type="text" name="comparable1_adjust_price"  class="form-control calculated-row" id="adjust_price_comparable1" value="{{@$comparables_land[0]->comparable1_adjust_price}}"></td>
            <td><input type="text" name="comparable2_adjust_price"  class="form-control calculated-row" id="adjust_price_comparable2" value="{{@$comparables_land[0]->comparable2_adjust_price}}"></td>
            <td><input type="text" name="comparable3_adjust_price"  class="form-control calculated-row" id="adjust_price_comparable3" value="{{@$comparables_land[0]->comparable3_adjust_price}}"></td>

        </tr>

        </tbody>

    </table>

</div>


</body>

<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
    {{--<title>Listing Agreement Letter(Exclusive) </title>--}}

</head>

<body>

<div class="title mb-2">
    {{--<span><img src="{{@$image}}" width="150"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>--}}
</div>

{{--<div class="caption mb-2" style="padding-top: 10px">--}}
{{--<hr>--}}
{{--</div>--}}

<div class="first-box "></div>
<div class="main-content pd-t-30">

    <p class="fw-b pd-t-10 text-center" style="text-align: center"><b><u>CONTINGENT & LIMITING CONDITIONS</u></b></p>

    <p class="fw-b pd-t-30">{!! @$valuation->limiting_conditions !!}
    </p>



</div>


</body>

</html>
