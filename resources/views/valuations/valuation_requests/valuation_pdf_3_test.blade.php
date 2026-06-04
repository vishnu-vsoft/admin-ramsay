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
            footer {
                position: fixed; 
                bottom: 30px; 
                left: 20px; 
                right: 20px;
                height: 50px; 

            }
    </style>
</head>

<body>

<div class="title mb-2">
    <span><img src="{{@$image}}" width="150"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
</div>

<div class="caption" style="padding-top: 10px">
   
</div>
<div class="main-content" style="margin-bottom: 30px;margin-top: 30px;text-align: center;padding-top: 80px">
    <img src="https://maps.googleapis.com/maps/api/staticmap?center={{@$property->property_latitude}},{{@$property->property_longitude}}&zoom=12&size=600x400&maptype=roadmap&markers=color:red%7Clabel:%7C{{@$property->address->latitude}},{{@$property->address->longitude}}&markers=color:red%7Clabel:G%7C{{@$property->address->latitude}},{{@$property->address->longitude}}&markers=color:red%7Clabel:C%7C{{@$property->address->latitude}},{{@$property->address->longitude}}&key=AIzaSyAHUdAPQxPuUCVtf47siqKkruTavMu8mT4" style="text-align: center;">
</div>
<p style="text-align: center;font-size: 26px;padding-top: 0px">Valuation Report on the Property Situate at</p><br><br>
<p style="text-align: center;font-size: 20px;padding-top: 0px">{{@$property->property_apartment_no}}, {{@$property->property_street_address}}, {{@$property->property_street_address}},
 {{@$property->property_city}}, {{@$property->property_parish}}, {{@$property->property_county}}</p><br><br>
 <p style="text-align: center;font-size: 20px;padding-top: 0px">Prepared By: Ramsay Property Service</p><br>
 <p style="text-align: center;font-size: 20px;padding-top: 0px">On behalf of: {{@$applicant[0]->applicant_first_name}} {{@$applicant[0]->applicant_last_name}}, {{@$applicant[0]->applicant_company_name}}</p>
 <footer>
    <img src="{{@$footer}}" width="770">
</footer>

</body>
<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
    {{--<title>Listing Agreement Letter(Exclusive) </title>--}}
</head>
<body>
    <div class="title mb-2">
        <span><img src="{{@$image}}" width="150"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
    </div>
    <div style="padding-top: 80px">
        <ol class="decimal-type" style="list-style-type: none;">
            <li>1 Contents</li>
            <li>2 SUMMARY LETTER</li>
            <li>3 PURPOSE OF THE APPRAISAL</li>
            <li>4 PROPERTY ADDRESS</li>
            <li>5 INTEREST TO BE VALUED</li>	
            <li>6 USE</li>
            <li>7 EXECUTIVE SUMMARY</li>
            <li>8 SUBJECT PROPERTY – {{@$re_property->name}}</li>
            <ol class="decimal-type" style="list-style-type: none;">
                <li>8.1 INTERNAL FLOOR DIMENSIONS</li>
                <li>8.2 EXTERNAL FLOOR DIMENSIONS</li>
                <li>8.3 SITE AREA</li>
                <li>8.4 TITLE</li>
                <li>8.5 CONDITION & DETAILS OF BUILDING</li>
                <li>8.6 SERVICES</li>
                <li>8.7 PLANNING & ZONING</li>
                <li>8.8 HIGHWAYS</li>
                <li>8.9 ENVIRONMENTAL ISSUES</li>
                <li>8.10 SUSTAINABILITY</li>
                <li>8.11 LAND TAX INFORMATION</li>
                <li>8.12 SOURCES OF INFORMATION</li>
            </ol>
            <li>9 MARKET COMMENTARY</li>
            <li>10 METHODS OF VALUATION</li>
            <ol class="decimal-type" style="list-style-type: none;">
                <li>10.1 THE MARKET APPROACH</li>
                <ol class="decimal-type" style="list-style-type: none;">
                    <li>10.1.1 THE MARKET APPROACH -COMPARATIVE SALES DATA – LAND ONLY</li>
                    <li>10.1.2 MARKET APPROACH - COMPARATIVE SALES DATA</li>
                </ol>
                <li>10.2 THE COST APPROACH - INSURANCE REINSTATEMENT</li>
                <ol class="decimal-type" style="list-style-type: none;">
                    <li>10.2.1 SITE AREA</li>
                </ol>
            </ol>
        </ol>
    </div>
</body>
<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
    {{--<title>Listing Agreement Letter(Exclusive) </title>--}}
</head>
<body>
    <div class="title mb-2">
        <span><img src="{{@$image}}" width="150"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
    </div>
    <div style="padding-top: 80px">
        <ol class="decimal-type" style="list-style-type: none;">
            <li>11 SUMMARY OF KEY INPUTS INTO THE VALUATION AND REASONING</li>
            <li>12 VALUATIONS</li>
            <li>13 VALUATION CONSIDERATIONS</li>
            <ol class="decimal-type" style="list-style-type: none;">
                    <li>13.1 GENERAL REMARKS</li>
                    <li>13.2 COMPARABLE EVIDENCE</li>
            </ol>
            <li>14 LIMITATION OF LIABILITY/PUBLICATION</li>
            <li>15 APEENDIX A – TERMS & CONDITIONS</li>	
            <li>16 APPENDIX B – AREA VIEW</li>
            <ol class="decimal-type" style="list-style-type: none;">
                    <li>16.1 AREA VIEW</li>
                    <li>16.2 PARISH REPORT - ST. GEORGE</li>
                    <li>16.3 AREA REPORT – DASH VALLEY, ST. GEORGE</li>
                </ol>
            <li>17 APPENDIX C – PHOTOS</li>
            <li>18 APPENDIX D - VALUATION METHODOLOGY & DEFINITION OF MARKET VALUE</li>
            <li>19 APPENDIX E – DEFINITIONS</li>
        </ol>
    </div>
</body>
<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
    {{--<title>Listing Agreement Letter(Exclusive) </title>--}}
</head>
<body>
    <div class="title mb-2">
        <span><img src="{{@$image}}" width="150"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
    </div>
    <div style="padding-top: 80px">
    <div class="first-box">
    <p class="fw-b bold">2   SUMMARY LETTER</p>
    <p class="fw-b">Date from valuation from certification section</p>
    <p class="fw-b">{{@$client[0]->client_first_name}} {{@$client[0]->client_last_name}}</p>
    <p class="fw-b">{{@$client[0]->client_address}}</p>
    <p class="fw-b">{{@$client[0]->client_city}}</p>
    <p class="fw-b">{{@$client[0]->client_parish}}</p>
    <p class="fw-b">{{@$client[0]->client_country}}</p>
    <br>
    <p class="fw-b">Dear Sir/Madam</p>
</div>

<div class="main-content">
    <p class="fw-b bold"><u>Re: Valuation Report on Property @ {{@$property->property_apartment_no}}, {{@$property->property_street_address}}, {{@$property->property_street_address}},
 {{@$property->property_city}}, {{@$property->property_parish}}, {{@$property->property_county}}</u></p>
    <br>
    <p class="fw-b">Pursuant to your request for an Estimate of the Value for the captioned property, kindly note that I have
examined same and herewith submit my estimates. The accompanying Report contains the results of
my investigations. In submitting this Report, I certify as follows: -</p>        
    <ol style="list-style-type: lower-roman;">
        <li>That the property described herein has been inspected.</li>
        <li>That I have no interest, present or contemplated, direct or indirect, financial or otherwise in the
Subject Property.</li>
        <li>That my employment in making this Appraisal is in no way contingent on the amount of my
estimate of value.</li>
         <li>All contingent and limiting conditions are contained herein, imposed by the terms of the
assignment or by the undersigned affecting the analyses, opinions and conclusions contained in
the Report.</li>
         <li>The Valuation and Report have been prepared in accordance with the International Valuation
Standards and the RICS Valuation – Global Standards effective 31 January 2020.</li>
        <li>All conclusions and opinions concerning the real estate that are set forth in the Appraisal Report
were prepared by the Appraiser whose signature appears on the Appraisal Report unless
indicated as “Review Appraiser”. No change of any item in the Report shall be made by anyone other than the Appraiser, and the Appraiser shall have no responsibility for any such
unauthorized change.</li>
        
    </ol>        
</div>
    </div>
</body>
<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
    {{--<title>Listing Agreement Letter(Exclusive) </title>--}}
</head>
<body>
    <div class="title mb-2">
        <span><img src="{{@$image}}" width="150"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
    </div>
    <ol style="list-style-type: none;">
    <li>vii. The Statement and facts contained in the Appraisal are true and correct to the best of my
knowledge.</li>
        <li>viii. The land was externally inspected on the Date of Site Visit format: {{(isset($valuation_comps_notes))? Carbon\Carbon::parse($valuation_comps_notes->site_visit_date)->format('M d, Y'):null}}
 by {{@$appraiser[0]->appraiser_first_name}} {{@$appraiser[0]->appraiser_last_name}}. who has prepared this report in conjunction with Arthur Ramsay who
is qualified and suitably experienced for the purpose of this instruction.</li>
    </ol>
    <div class="first-box">
        <p class="fw-b bold">BASIS OF VALUATION</p>
        <p class="fw-b">{{(isset($valuations))?$valuations->basis_valuation:null}}</p><br><br>
        <p class="fw-b"><b>i) Market Value (MV)</b>  Total Valuation for the site as a whole:</p>
        <p class="fw-b" style="text-align:center;">{{@$property->property_apartment_no}}, {{@$property->property_street_address}}, {{@$property->property_street_address}},
 {{@$property->property_city}}, {{@$property->property_parish}}, {{@$property->property_county}}</p>
        <p class="fw-b">as at the date of Date from valuation from certification section is: -</p>
        <p class="fw-b" style="text-align:center;"><b>BDS ${{@$re_property->price}}</b><br></p>
        <p class="fw-b">We consider a period between 12 and 24 months is realistic to achieve this value, although we anticipate that a static economy and prevailing land market conditions will have an impact on the exposure time.</p>

    </div>
    </body>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
        {{--<title>Listing Agreement Letter(Exclusive) </title>--}}
    </head> 
    <body>
        <div class="title mb-2">
            <span><img src="{{@$image}}" width="150"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
        </div>
        <p class="fw-b"><b>i. Insurance Reinstatement Value</b></p>
        <p class="fw-b">We are of the opinion that the current insurance reinstatement value of building structure at:</p>
        <p class="fw-b" style="text-align:center;">{{@$re_property->name}}</p>
        <p class="fw-b">as at the date of <b>25th day of October 2021</b> is: -</p>
        <p class="fw-b" style="text-align:center;"><b>BDS ${{@$re_property->price}}</b><br></p>
        <p class="fw-b">Yours faithfully,</p>
        <p class="fw-b bold">Ramsay Property Services</p>
    </body>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
        {{--<title>Listing Agreement Letter(Exclusive) </title>--}}
    </head> 
    <body>
        <div class="title mb-2">
            <span><img src="{{@$image}}" width="150"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
        </div>
        <div style="padding-top: 80px">
            <div class="first-box">
                <p class="fw-b bold">3   PURPOSE OF THE APPRAISAL</p>
                <p class="fw-b">{{(isset($valuations))? $valuations->purpose_appraisal_pdf2:null}}</p>
                <p class="fw-b">DATE OF SITE VISIT:{{(isset($valuation_comps_notes))? Carbon\Carbon::parse($valuation_comps_notes->site_visit_date)->format('M d, Y'):null}}</p>
                <p class="fw-b">VALUATION PREPARED on behalf of </p>
                <p class="fw-b">VALUATION REQUESTED BY: </p>
                <p class="fw-b">LAST VALUATION: n/a </p><br>
                <p class="fw-b bold">4   PROPERTY ADDRESS</p>
                <p class="fw-b">{{@$property->property_apartment_no}}, {{@$property->property_street_address}}, {{@$property->property_street_address}},
 {{@$property->property_city}}, {{@$property->property_parish}}, {{@$property->property_county}}</p>
                 <p class="fw-b bold">5   INTEREST TO BE VALUED</p>
                 <p class="fw-b">{{(isset($valuations))? $valuations->interest_valuation:null}}</p>
                 <p class="fw-b bold">6   USE</p>
                 <p class="fw-b">{{(isset($valuations))? $valuations->use_pdf2:null}}</p>
            </div>
        </div>      
    </body>   
    <head>
        <meta charset="utf-8">
        <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
        {{--<title>Listing Agreement Letter(Exclusive) </title>--}}
    </head> 
    <body>
        <div class="title mb-2">
            <span><img src="{{@$image}}" width="150"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
        </div>
        <div style="padding-top: 80px">
            <div class="first-box">
                <p class="fw-b bold">7   EXECUTIVE SUMMARY</p>
                <p class="fw-b">{{(isset($valuations))? $valuations->executive_summary:null}}</p>
                <p class="fw-b bold">8   SUBJECT PROPERTY – {{@$re_property->name}}</p>
                <p class="fw-b">{{(isset($valuations))? $valuations->subject_property_pdf2:null}}</p>
            </div>
        </div>
    </body> 
    <head>
        <meta charset="utf-8">
        <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
        {{--<title>Listing Agreement Letter(Exclusive) </title>--}}
    </head> 
    <body>
        <div class="title mb-2">
            <span><img src="{{@$image}}" width="150"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
        </div>
        <div style="padding-top: 80px">
            <div class="first-box">
            <p class="fw-b ">8.1   INTERNAL FLOOR DIMENSIONS</p>
                <table class="table table-strip"  style="" >
                    <thead>
                        <tr>
                            <th>FIRST FLOOR</th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                        </tr>
                        @if(isset($valuation_sizes))
                        @foreach($valuation_sizes as $size)
                        <tr>
                            <th>{{$size->room_name}}</th>
                            <th>{{$size->width}}</th>
                            <th>×</th>
                            <th>{{$size->length}}</th>
                            <th>=</th>
                            <th>{{$size->area}}</th>
                            <th>sq ft</th> 
                        </tr>
                        @endforeach
                    @endif
                        <tr>
                            <th COLSPAN="3"><B>SUBTOTAL INTERNAL FLOOR AREA - FIRST FLOOR</B></th>
                            <th></th>
                            <th>=</th>
                            <th>{{$subtotal_firtst_floor}}</th>
                            <th>sq ft</th> 
                        </tr>
                        <tr>
                            <th>GROUND FLOOR</th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                        </tr>
                        @if(isset($valuation_sizes_g))
                        @foreach($valuation_sizes_g as $size_g)
                        <tr>
                            <th>{{$size_g->room_name}}</th>
                            <th>{{$size_g->width}}</th>
                            <th>×</th>
                            <th>{{$size_g->length}}</th>
                            <th>=</th>
                            <th>{{$size_g->area}}</th>
                            <th>sq ft</th> 
                        </tr>
                        @endforeach
                        @endif total_internal
                        <tr>
                            <th COLSPAN="3"><B>SUBTOTAL INTERNAL FLOOR AREA - GROUND FLOOR</B></th>
                            <th></th>
                            <th>=</th>
                            <th>{{$subtotal_ground_floor}}</th>
                            <th>sq ft</th> 
                        </tr>
                        <tr>
                            <th COLSPAN="2"><B>TOTAL INTERNAL FLOOR AREA </B></th>
                            <th></th>
                            <th></th>
                            <th>=</th>
                            <th>{{$total_internal}}</th>
                            <th>sq ft</th> 
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div> 
    </body> 
    <head>
        <meta charset="utf-8">
        <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
        {{--<title>Listing Agreement Letter(Exclusive) </title>--}}
    </head> 
    <body>
        <div class="title mb-2">
            <span><img src="{{@$image}}" width="150"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
        </div>
        <div style="padding-top: 80px">
            <div class="first-box">
                <p class="fw-b ">8.4   TITLE</p>
                <p class="fw-b">{{(isset($valuations))? $valuations->title_pdf:null}}</p>
                <p class="fw-b ">8.5   CONDITION & DETAILS OF BUILDING</p>
                <p class="fw-b ">FOUNDATION:</p>
                <p class="fw-b ">FLOOR:</p>
                <p class="fw-b ">INTERNAL WALLS:</p>
                <p class="fw-b ">EXTERNAL WALLS:</p>
                <p class="fw-b ">FINISH:</p>
                <p class="fw-b ">WINDOWS:</p>
                <p class="fw-b ">DOORS:</p>
                <p class="fw-b ">CEILING:</p>
                <p class="fw-b ">ROOF:</p>
                <p class="fw-b ">FIXTURES & FITTINGS:</p>
                <p class="fw-b ">CONDITION:</p>
                <p class="fw-b ">APPROXIMATE AGE OF PROPERTY:</p>
            </div>     
        </div>
    </body>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
        {{--<title>Listing Agreement Letter(Exclusive) </title>--}}
    </head> 
    <body>
        <div class="title mb-2">
            <span><img src="{{@$image}}" width="150"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
        </div>
        <div style="padding-top: 80px">
            <div class="first-box">
                <p class="fw-b ">REMAINING ECONOMIC LIFE:</p>
                <p class="fw-b ">NATURE OF DISTRICT:</p>
                <p class="fw-b ">SUPPLY:</p>
                <p class="fw-b ">TOPOGRAPHY:</p>
                <p class="fw-b ">CONFIGURATION:</p>
                <p class="fw-b ">ZONING:</p>
                <p class="fw-b ">DEMAND:</p>
                <p class="fw-b ">8.6   SERVICES </p>
                <p class="fw-b ">ICT, water, & electricity are connected.</p>
                <p class="fw-b ">8.7   PLANNING & ZONING</p>
                <p class="fw-b">{{(isset($valuations))? $valuations->planning_zoning_pdf2:null}}</p>
                <p class="fw-b ">8.8   HIGHWAYS</p>
                <p class="fw-b">{{(isset($valuations))? $valuations->highways:null}}</p>
                <p class="fw-b ">8.9   ENVIRONMENTAL ISSUES</p>
                <p class="fw-b">{{(isset($valuations))? $valuations->environmental_issues_pdf2:null}}</p>
            </div> 
    </body>        
    <head>
        <meta charset="utf-8">
        <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
        {{--<title>Listing Agreement Letter(Exclusive) </title>--}}
    </head> 
    <body>
        <div class="title mb-2">
            <span><img src="{{@$image}}" width="150"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
        </div>
        <div style="padding-top: 80px">
            <div class="first-box">
                <p class="fw-b ">8.10   SUSTAINABILITY</p>
                <p class="fw-b">{{(isset($valuations))? $valuations->sustainability:null}}</p>
            </div>     
            <p class="fw-b ">8.11   LAND TAX INFORMATION</p>
                <table class="table table-strip"  style="" >
                    <thead>
                        <tr>
                            <th>VALUATION NO</th>
                            <th>72.13.04.003/0</th>
                        </tr>
                        <tr>
                            <th>SITE VALUE</th>
                            <th>$ 56,400.00</th>
                        </tr>
                        <tr>
                            <th>IMPROVED VALUE</th>
                            <th>$ 225,000.00</th>
                        </tr>
                        <tr>
                            <th>TAX PAYABLE FY 2021-22</th>
                            <th>$ 75.00</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
                <p class="fw-b ">8.12   SOURCES OF INFORMATION</p>
                <p class="fw-b">{{(isset($valuations))? $valuations->sources_info:null}}</p>
                <p class="fw-b bold">9.   MARKET COMMENTARY</p>
                <p class="fw-b">{{(isset($valuations))? $valuations->market_commentry:null}}</p>
                <p class="fw-b bold">10.   METHODS OF VALUATION</p>
                <p class="fw-b bold">10.1   THE MARKET APPROACH</p>
            </div> 
        </div>
        </body>
        <head>
        <meta charset="utf-8">
        <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
        {{--<title>Listing Agreement Letter(Exclusive) </title>--}}
    </head> 
    <body>
        <div class="title mb-2">
            <span><img src="{{@$image}}" width="150"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
        </div>
        <div style="padding-top: 80px">
            <div class="first-box">
                <p class="fw-b ">8.10   SUSTAINABILITY</p>
                <p class="fw-b">{{(isset($valuations))? $valuations->sustainability:null}}</p>
            </div> 
            <p class="fw-b bold">10.1.1   THE MARKET APPROACH -COMPARATIVE SALES DATA – LAND ONLY</p>    
                <table class="table table-strip"  style="" >
                    <thead>
                        <tr>
                        <th></th>
                        <th>Subject Property</th>
                        <th>Comparable 1</th>
                        <th>Comparable 2</th>
                        <th>Comparable 3</th>
                        </tr>
                        <tr>
                        <th>Address</th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        </tr>
                        <tr>
                        <th>Assessed per sq ft value</th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        </tr>
                        <tr>
                        <th>GPS</th>
                        <th></th>
                        <th> </th>
                        <th> </th>
                        <th> </th>
                        </tr>
                        <tr>
                        <th>Distance from subject</th>
                        <th></th>
                        <th> </th>
                        <th> </th>
                        <th> </th>
                        </tr>
                        <tr>
                        <th>Date of sale</th>
                        <th></th>
                        <th> </th>
                        <th> </th>
                        <th> </th>
                        </tr>
                        <tr>
                        <th>Sale price</th>
                        <th></th>
                        <th> </th>
                        <th> </th>
                        <th> </th>
                        </tr>
                        <tr>
                        <th>Source</th>
                        <th></th>
                        <th> </th>
                        <th> </th>
                        <th> </th>
                        </tr>
                        <tr>
                        <th>Comparable type</th>
                        <th></th>
                        <th> </th>
                        <th> </th>
                        <th> </th>
                        </tr>
                        <tr>
                        <th>Location</th>
                        <th></th>
                        <th> </th>
                        <th> </th>
                        <th> </th>
                        </tr>
                        <tr>
                        <th>Site area (acres)</th>
                        <th></th>
                        <th> </th>
                        <th> </th>
                        <th> </th>
                        </tr>
                        <tr>
                        <th>Adjustments (Gross/Net)</th>
                        <th></th>
                        <th> </th>
                        <th> </th>
                        <th> </th>
                        </tr>
                        <tr>
                        <th>Adjusted values</th>
                        <th></th>
                        <th> </th>
                        <th> </th>
                        <th> </th>
                        </tr>
                    </thead> 
                </table>
                <p class="fw-b ">10.1.1.1   SUMMARY OF COMPARABLES</p>
                <p class="fw-b ">Market Sales</p>
                <p class="fw-b">We have reviewed the three comparables in relation to the subject land and find that the comparables are all located in similar areas.  We have adjusted all based on the size difference over the subject property and have applied a unit value of $20.00 per sq. ft..</p>
                <table class="table table-strip"  style="">
                    <thead> 
                        <tr>
                            <th></th>
                            <th>Area (sq.ft)</th>
                            <th>Unit Price (per sq.ft)</th>
                            <th> </th>
                            <th> </th>
                            <th>Rounded </th>
                            <th> </th>
                        </tr>
                        <tr>
                        <th>Land Acre</th>
                            <th></th>
                            <th>×</th>
                            <th> </th>
                            <th> =</th>
                            <th> </th>
                            <th> </th>
                        </tr>
                    </thead>  
                </table>
            </div> 
        </div>
        </body>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
        {{--<title>Listing Agreement Letter(Exclusive) </title>--}}
    </head>
    <body>
        <div class="title mb-2">
            <span><img src="{{@$image}}" width="150"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
        </div>
        <div style="padding-top: 80px">
            <p class="fw-b">10.1.2 MARKET APPROACH - COMPARATIVE SALES DATA</p> 
            <table class="table table-strip"  style="">
                    <thead> 
                        <tr>
                            <th></th>
                            <th>Subject Property</th>
                            <th>Comparable 1</th>
                            <th>Comparable 2 </th>
                            <th>Comparable 3 </th>
                        </tr>
                        <tr>
                            <th> Address</th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th> </th>
                        </tr>
                        <tr>
                            <th>Assessed per sq ft value </th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th> </th>
                        </tr>
                        <tr>
                            <th>Building cost</th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th> </th>
                        </tr>
                        <tr>
                            <th>GPS cordinates</th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th> </th>
                        </tr>
                        <tr>
                            <th>Distance from subject</th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th> </th>
                        </tr>
                        <tr>
                            <th>Date of sale</th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th> </th>
                        </tr>
                        <tr>
                            <th>Sale price</th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th> </th>
                        </tr>
                        <tr>
                            <th>Source</th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th> </th>
                        </tr>
                        <tr>
                            <th>Comparable type</th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th> </th>
                        </tr>
                        <tr>
                            <th>Location</th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th> </th>
                        </tr>
                        <tr>
                            <th>Site Area</th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th> </th>
                        </tr>
                        <tr>
                            <th>Building type </th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th> </th>
                        </tr>
                        <tr>
                            <th>Design style</th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th> </th>
                        </tr>
                        <tr>
                            <th>Age/Condition</th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th> </th>
                        </tr>
                        <tr>
                            <th>Gross living area</th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th> </th>
                        </tr>
                        <tr>
                            <th>Bedroom</th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th> </th>
                        </tr>
                        <tr>
                            <th>Bathroom</th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th> </th>
                        </tr>
                        <tr>
                            <th>Improvements</th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th> </th>
                        </tr>
                        <tr>
                            <th>Adjustments</th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th> </th>
                        </tr>
                        <tr>
                            <th>Adjusted values</th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th> </th>
                        </tr>
                    </thead>  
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
            <span><img src="{{@$image}}" width="150"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
        </div>
        <div style="padding-top: 80px">
            <p class="fw-b">10.2. THE COST APPROACH - INSURANCE REINSTATEMENT</p>
            <p class="fw-b ">This Approach appraises the property from the viewpoint of a builder or Contractor. The expenses of building structure at today’s costs are computed, and then an estimate of any other improvements is added to that subtotal plus the associated professional fees thereby giving an insurance reinstatement value based on the cost approach. </p>
            <p class="fw-b">10.2.1 SUMMARY – COST APPROACH</p> 
        <p class="fw-b">We have used this method to determine the insurance reinstatement value of the property.</p>
        </div>
    </body>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
        {{--<title>Listing Agreement Letter(Exclusive) </title>--}}
    </head>
    <body>
        <div class="title mb-2">
            <span><img src="{{@$image}}" width="150"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
        </div>
        <div style="padding-top: 80px">
            <p class="fw-b">10.3 VALUE BY PROFITS (INCOME APPROACH) METHOD</p> 
            <table class="table table-strip"  style="">
                    <thead> 
                        <tr>
                            <th>Gross annual income</th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                        <th>Rent per month</th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                        <th>No of months</th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                        <th>Gross rental income</th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                        <th></th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                        <th>Less outgoings</th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                        <th>Percent of outgoings</th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                        <th></th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                        <th>Subtotal</th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                        <th></th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                        <th></th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                        <th>Capitalization</th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                        <th>Amount of capitalization</th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                        <th>Capitalization amount</th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                        <th></th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                        <th></th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                        <th>Indicated Value</th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                        <th></th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                        <th>Indicated value (rounded)</th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                        <th></th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                        <th>Date of inspection</th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                        <th>Reference Number</th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                        <th>Location</th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                        <th>Property Name</th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                        <th>Purpose of valuation</th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                        <th>Tenure</th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                        <th></th>
                            <th></th>
                            <th></th>
                            <th> </th>
                            <th></th>
                            <th></th>
                        </tr>
                    </thead>  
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
            <span><img src="{{@$image}}" width="150"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
        </div>
        <div style="padding-top: 80px">
              <p class="fw-b ">11   SUMMARY OF KEY INPUTS INTO THE VALUATION AND REASONING</p>
                <p class="fw-b">{{(isset($valuations))? $valuations->summary_key:null}}</p>
        </div>
    </body>

        <head>
        <meta charset="utf-8">
        <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
        {{--<title>Listing Agreement Letter(Exclusive) </title>--}}
    </head> 
    <body>
        <div class="title mb-2">
            <span><img src="{{@$image}}" width="150"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
        </div>
        <div style="padding-top: 80px">
            <div class="first-box">
            <p class="fw-b bold">12   VALUATIONS</p>
                <p class="fw-b">i. MARKET VALUE</p>
                <p class="fw-b">We are of the opinion that the current Market Value of the freehold interest of:</p>
                <p class="fw-b" style="text-align:center">{{@$re_property->name}}</p>
                <p class="fw-b">as at the date of 25th day of October 2021 is: -</p>
                <p class="fw-b" style="text-align:center">BDS $450,000.00<br>(Four hundred and fifty thousand Barbados dollars)</p>
                <p class="fw-b">We consider a period between 6 and 12 months is realistic to achieve this value, although we anticipate that a static economy and prevailing property market conditions may adversely affect the property performance.</p>
                <p class="fw-b">ii. INSURANCE REINSTATEMENT VALUE</p>
                <p class="fw-b">We are of the opinion that the current insurance reinstatement value of building structure at:</p>
                <p class="fw-b" style="text-align:center">{{@$re_property->name}}</p>
                <p class="fw-b">as at the date of 25th day of October 2021 is: -</p>
                <p class="fw-b" style="text-align:center">BDS ${{@$re_property->price}}<br></p>
            </div>     
        </div>
        </body>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
        {{--<title>Listing Agreement Letter(Exclusive) </title>--}}
    </head> 
    <body>
        <div class="title mb-2">
            <span><img src="{{@$image}}" width="150"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
        </div>
        <div style="padding-top: 80px">
            <div class="first-box">
            <p class="fw-b bold">13   VALUATION CONSIDERATIONS</p>
                <p class="fw-b">13.1 GENERAL REMARKS</p>
                <p class="fw-b">COMPARABLE EVIDENCE</p>
                <p class="fw-b">For the primary purpose of market value, comparable evidence has been taken into account, we have extrapolated from other transactions within the area or of similar properties. In order to formulate our opinion of value, we have taken into consideration the comparable evidence and made verbal enquiries of local agents as well as our brokerage department to arrive at our valuation as this is used in conjunction.
Comparable properties are listed detailing address, purchase date and price.
                </p>
                <p class="fw-b bold">14 LIMITATION OF LIABILITY/PUBLICATION</p>
                <p class="fw-b">This Valuation Report is provided for the stated purpose and for the sole use of the named client. It is confidential to the client and his professional advisers and the Valuer accepts no responsibility whatsoever to any other person.
Neither the whole nor any part of this Valuation Report nor any reference hereto may be included in any published document, circular, or statement, or published in any way, without the Valuer's written approval of the form and context in which it may appear.
                </p>
            </div>     
        </div>
        </body>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
        {{--<title>Listing Agreement Letter(Exclusive) </title>--}}
    </head> 
    <body>
        <div class="title mb-2">
            <span><img src="{{@$image}}" width="150"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
        </div>
        <div style="padding-top: 80px">
            <p class="fw-b bold">15. APEENDIX A – TERMS & CONDITIONS</p>
            <p class="fw-b">The certification of the Appraiser appearing in the Appraisal Report is subject to the following conditions and to such other specific and limiting conditions as are set forth by the Appraiser in the Report.</p>
            <ol class="decimal-type" style="list-style-type: decimal;">
                <li>Our valuation has been prepared in accordance with the RICS Valuation Standards (The ‘Red Book’). The surveyor who inspected and valued the property is experienced in valuing this type of property and is suitably qualified in accordance with the ‘Red Book’.</li>
                <li>The Appraiser assumes no responsibility for matters of a legal nature affecting the property appraised or title thereto, nor does the Appraiser render any opinion as to the title, which is assumed to be good and marketable. The property is appraised as though under responsible ownership. </li>
                <li>Any sketch in the Report may show approximate dimensions and is included to assist the reader in visualizing the property. The Appraiser has made no survey of the property. </li>
                <li>The Appraiser is not required to give testimony or appear in Court because of having made the Appraisal with reference to the property in question, unless arrangements have been previously made thereof. </li>
                <li>Any distribution of the Valuation in the Report between land and improvements applies only under the existing program of utilization. The separate valuations for land and building must not be used in conjunction with any other Appraisal and are invalid if so used. </li>
                <li>The Appraiser assumes that there are no hidden or unapparent conditions of the property, subsoil, or structures which would render it more or less valuable. The Appraiser assumes no responsibility for such conditions, or for engineering which might be required to discover such factors. </li>
                <li>Information, estimates and opinions furnished to the Appraiser and contained in the Report were obtained from sources considered reliable and believed to be true and correct. However, no responsibility for accuracy of such items furnished to the Appraiser can be assumed by the Appraiser. </li>
            </ol>
        </div>
    </body>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
        {{--<title>Listing Agreement Letter(Exclusive) </title>--}}
    </head> 
    <body>
        <div class="title mb-2">
            <span><img src="{{@$image}}" width="150"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
        </div>
        <div style="padding-top: 80px">
            <ol class="decimal-type" style="list-style-type: none;">
                <li>8. Disclosure of the contents of the Appraisal Report is governed by the RICS Valuation Standards.</li>
                <li>9. Neither all, nor any part of the content of the Report or copy thereof (including conclusions as to the property value, the identity of the Appraiser, professional designations, reference to any professional appraisal organizations or the firm with which the Appraiser is connected), shall be used for any purposes by anyone but the Client specified in the Report, the borrower, if appraisal fee paid by same, the Mortgagee or its successors and assigns, mortgage insurers, consultants, professional appraisal organizations, any department of government without the previous written consent of the Appraiser, nor shall it be conveyed by anyone to the public through advertising, public relations, news, sales or other media without the written consent and approval of the Appraiser. </li>
                <li>10. On all appraisals, subject to satisfactory completion, repairs, or alterations, the Appraisal Report and value conclusion are contingent upon completion of the improvements in a workmanlike manner. </li>
                <li>11. The Appraiser reserves the right to change or alter the Appraisal Report after its submission if new facts are received that in the Appraiser’s opinion, warrant a change. </li>
                <li>12. This report must not be construed as a building survey. We were specifically asked not to undertake such a survey and, therefore, we can give no guarantee that defects do not exist in the building.</li>
                <li>13. In carrying out this Valuation we have assumed that:</li>
                <li>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; a. Concerning construction, materials, services, fixtures and fittings:</li>
                <li>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; i. No significant defects or cause to alter the valuation would be revealed by an inspection of those areas which have not been inspected.</li>
                <li>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; ii. No hazardous or damaging materials or building techniques have been used in the property; there is no contamination in or from the ground; and the ground is not land-filled.</li>
            </ol>
        </div>
    </body>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
        {{--<title>Listing Agreement Letter(Exclusive) </title>--}}
    </head> 
    <body>
        <div class="title mb-2">
            <span><img src="{{@$image}}" width="150"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
        </div>
        <div style="padding-top: 80px">
            <ol class="decimal-type" style="list-style-type: none;">
                <li>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; iii. The property is connected to, and there is the right to use, the reported main services.</li>
                <li>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; iv. The valuation takes no account of furnishings, removable fittings and sales incentives of any description.</li>
                <li>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; b. Concerning legal matters:</li>
                <li>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; i. The property is sold with tenant possession (i.e., with leases rollover to the new owner).</li>
                <li>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; ii. No laws are broken by the condition of the property or by its present or intended use.</li>
                <li>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; iii. The property is not subject to any particularly troublesome or unusual restrictions; it is not affected by any problems which would be revealed by the usual legal inquiries; and all necessary planning permissions and Building Regulations consents (including consents for alterations) have been obtained and complied with.</li>
                <li>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; iv. The property has the right to use mains services on normal terms; and the main services and roads giving access to the property have been adopted (i.e., are under government authority, not private control).</li>
            </ol>
        </div>
    </body>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
        {{--<title>Listing Agreement Letter(Exclusive) </title>--}}
    </head> 
    <body>
        <div class="title mb-2">
            <span><img src="{{@$image}}" width="150"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
        </div>
        <div style="padding-top: 80px">
            <p class="fw-b bold">16. APPENDIX B – AREA VIEW</p>
            <p class="fw-b">16.1 AREA VIEW</p>
            <div class="main-content" style="text-align: left;">
                <img src="https://maps.googleapis.com/maps/api/staticmap?center={{@$property->property_latitude}},{{@$property->property_longitude}}&zoom=12&size=600x400&maptype=roadmap&markers=color:red%7Clabel:%7C{{@$property->address->latitude}},{{@$property->address->longitude}}&markers=color:red%7Clabel:G%7C{{@$property->address->latitude}},{{@$property->address->longitude}}&markers=color:red%7Clabel:C%7C{{@$property->address->latitude}},{{@$property->address->longitude}}&key=AIzaSyAHUdAPQxPuUCVtf47siqKkruTavMu8mT4" style="text-align: center;">
            </div>
        </div>
    </body>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
        {{--<title>Listing Agreement Letter(Exclusive) </title>--}}
    </head> 
    <body>
        <div class="title mb-2">
            <span><img src="{{@$image}}" width="150"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
        </div>
        <div style="padding-top: 80px">
            <p class="fw-b">16.2 PARISH REPORT</p>
            <p class="fw-b">{{(isset($valuations))? $valuations->parish_report_pdf2:null}}</p>
            <p class="fw-b">16.3 AREA REPORT</p>
            <p class="fw-b">{{(isset($valuations))? $valuations->area_report_pd2:null}}</p>
        </div>
    </body>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
        {{--<title>Listing Agreement Letter(Exclusive) </title>--}}
    </head>
    <body>
        <div class="title mb-2">
            <span><img src="{{@$image}}" width="150"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
        </div>
        <div style="padding-top: 80px">
            <p class="fw-b">18 APPENDIX D - VALUATION METHODOLOGY & DEFINITION OF MARKET VALUE</p>
            <p class="fw-b">a. Value is the most probable price…reasonably obtainable in the market on the valuation date in keeping with the Market Value definition. It is the best price reasonably obtainable by the seller and the most advantageous price reasonably obtainable by the buyer. This estimate specifically excludes an estimated price inflated or deflated by special terms or circumstances such as atypical financing, sale and leaseback arrangements, special considerations or concessions granted by anyone associated with the sale, or any element of special value. </p>
            <p class="fw-b">b. an asset should exchange...refers to the fact that the value of an asset is an estimated amount rather than a predetermined amount or actual sale price. It is the price in a transaction that meets all other elements of the Market Value definition should be completed on the valuation date. Note: The words asset or assets are deemed to include liability or liabilities, except where it is expressly stated otherwise, or is clear from the context that liabilities are excluded.  
</p>
            <p class="fw-b">c. on the valuation date...requires that the value is time specific as of a given date. Because markets and market conditions may change, the estimated value may be incorrect or inappropriate at another time. The valuation' amount will reflect the actual market state and circumstances as of the effective valuation date, not as of either a past or future date. The definition also assumes simultaneous exchange and completion of the contract for sale without any variation in price that might otherwise be made. </p>
            <p class="fw-b">d. between a willing buyer...refers to one who is motivated, but not compelled to buy. This buyer is neither over eager nor determined to buy at any price. This buyer is also one who purchases in accordance with the realities of the current market and with current market expectations, rather than in relation to an imaginary or hypothetical market that cannot be demonstrated or anticipated to exist. The assumed buyer would not pay a higher price than the market requires. The present owner is included among those who constitute "the market”. </p>
        </div>
    </body>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
        {{--<title>Listing Agreement Letter(Exclusive) </title>--}}
    </head>
    <body>
        <div class="title mb-2">
            <span><img src="{{@$image}}" width="150"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
        </div>
        <div style="padding-top: 80px">
            <p class="fw-b">e. a willing seller...is neither an over eager nor a forced seller prepared to sell at any price, nor one prepared to hold out for a price not considered reasonable in the current market. The willing seller is motivated to sell the asset at market terms for the best price attainable in the open market after proper marketing, whatever that price may be. The factual circumstances of the actual property owner are not a part of this consideration because the willing seller is a hypothetical owner.  </p>
            <p class="fw-b">f. in an arm's length transaction....is one between parties who do not have a particular or special relationship, e.g., parent and subsidiary companies or landlord and tenant, that may make the price level uncharacteristic of the market or inflated because of an element of special value. The Market Value transaction is presumed to be between unrelated parties each acting independently.  </p>
            <p class="fw-b">g.  after proper marketing...means that the asset would be exposed to the market in the most appropriate manner to effect its disposal at the best price reasonably obtainable in accordance with the Market Value definition. The method of sale is deemed to be that most appropriate to obtain the best price in the market to which the seller has access. The length of exposure time is not a fixed period but will vary according to the type of asset and market conditions. The only criterion is that there must have been sufficient time to allow the asset to be brought to the attention of an adequate number of market participants. The exposure period occurs prior to the valuation date.</p>
            <p class="fw-b">h.  where the parties had each acted knowledgeably; prudently...presumes that both the willing buyer and the willing seller are reasonably informed about the nature and characteristics of the asset, its actual and potential uses and the state of the market as of the valuation date. Each is further presumed to use that knowledge prudently to seek the best price that is most favourable for their respective positions in the transaction. Prudence is assessed by referring to the state of the market at the valuation date, not with benefit of hindsight at some later date. For example, it is not necessarily imprudent for a seller to sell assets in a market with falling prices at a price that is lower than previous market levels. In such cases, as is true for other exchanges in markets with changing prices, the prudent buyer or seller will act in accordance with the best market information available at the time. </p>
        </div>
    </body>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
        {{--<title>Listing Agreement Letter(Exclusive) </title>--}}
    </head>
    <body>
        <div class="title mb-2">
            <span><img src="{{@$image}}" width="150"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
        </div>
        <div style="padding-top: 80px">
            <p class="fw-b">i.   and without compulsion...establishes that each party is motivated to undertake the transaction, but neither is forced or unduly coerced to complete it. </p>
            <p class="fw-b bold">19 APPENDIX E – DEFINITIONS </p>
            <p class="fw-b">1.  The highest and best use as defined by The International Valuation Standards Council (IVSC) is “the most probable use of a property which is physically possible, appropriately justified, legally permissible, financially feasible and which results in the highest value of the property being valued”.</p>
            <p class="fw-b">2. The Market Approach Method - The Approach appraises property from the viewpoint of a potential buyer-user. Recent sales in the same or a comparable area of size and quality similar to that of the Subject Property are compiled and analysed as to utility, size, quality, location and time.</p>
        </div>
    </body>

</html>
