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
        .title-1{
            left:-28px;
            top: 388px;
        }
        .title-2{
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
        .check-row-2 span:nth-child(1){
            width: 96px;
            display: inline-block;
        }
        .check-row-2 span:nth-child(2){
            width: 66px;
            display: inline-block;
        }
        .check-row-2 span:nth-child(3){
            width: 64px;
            display: inline-block;
        }
        .check-row-2 span:nth-child(4){
            width: 80px;
            display: inline-block;
        }
        .check-row-2 span:nth-child(5){
            width: 72px;
            display: inline-block;
        }
        .chrow-head-4{
            display: inline-block;
            width: 60px;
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
            vertical-align: middle;
        }
        .underline{
            border-bottom: dashed 1px;
        }
        .check-row, .check-row-2, .check-row-3 .check-row-4{
            height: 18px;
        }
        .check-row span, .check-row-2 span, .check-row-3 span, .check-row-4 span{
            vertical-align: middle !important;
        }
        .check-row input, .check-row-2 input, .check-row-3 input, .check-row-4 input{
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
<!-- <h1>{{ $data["title"] }}</h1>
    <label class="content">{{ $data["content"] }}</label> -->
<div class="title mb-2"><span>RESIDENTIAL FULL APPRAISAL REPORT</span></div>

<div class="caption">
    <span style="width: 480px; display: inline-block"></span>
    <span style="display: inline-block"> File No.:</span>
    <span class="underline pl-4 caption_no">123</span>
    <span style="display: inline-block">NAS No.:</span>
    <span class="underline pl-4 caption_no">123</span>
</div>

<div class="content-title title-1">IMPROVEMENTS</div>
<div class="content-title title-2">ROOM ALL LOCATION</div>
<div class="content-title title-22">COST APPROACH</div>

<table class="content" border="0.1" width="778px">
    <tr>
        <td class="content-title-td">
        </td>
        <td class="table-content" colspan="8" width="778px">
            <div>
                <div class="check-row">
                    <span style="display: inline-block; width: 160px;">CONSTRUCTION COMPLETE: </span>
                    <span><input type="radio" @if(@$improvements->construction_complete=='yes') checked @endif> Yes</span>
                    <span><input type="radio" @if(@$improvements->construction_complete=='no') checked @endif> No</span>
                    <span style="display: inline-block; width: 160px; margin-left: 30px">PERCENTAGE COMPLETE: </span>
                    <span class="underline"></span>
                    <span style="display: inline-block; width: 160px; margin-left: 30px">HOLD BACK RECOMMENDED: </span>
                    <span><input type="radio" @if(@$improvements->heldback_recommended=='yes') checked @endif> Yes</span>
                    <span><input type="radio" @if(@$improvements->heldback_recommended=='no') checked @endif> No</span>
                    <span class="underline" style="margin-left: 20px"></span>
                </div>
                <div class="py-1 check-row">
                    <span style="display: inline-block; width: 220px">ESTIMATE AGE OF SUBJECT (YEAR BULT): </span>
                    <span class="underline">{{@$improvements->estimate_year_built}}</span>
                    <span style="display: inline-block; width: 140px; margin-left: 16px">EFFECTIVE AGE: </span>
                    <span class="underline">{{@$improvements->effective_age}} </span>
                    <span>years</span>
                    <span style="display: inline-block; width: 230px; margin-left: 24px">REMAINING ECONOMIC LIFE (estimated): </span>
                    <span class="underline">{{@$improvements->remaining_economic_life}}</span>
                    <span>years</span>
                </div>
            </div>
            <div style="position: relative;" class="mt-2">
                <span style="display: inline-block; width: 210px">
                    <div class="pt-1 check-row">
                        <span>FLOOR AREA: </span>
                        <span><input type="radio" checked> SOFT</span>
                        <span><input type="radio"> SQM</span>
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
                        <span class="floor_head box_label">TOTAL:</span>
                        <span class="underline floor_body">2,070</span>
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
                        <span class="type_body">
                            @if(isset($features_subgrp))
                                @foreach($features_subgrp as $design_style)
                                    @if($design_style->option_name=='Design Style' && $design_style->type=='selectbox' && $design_style->multiselect_integer==0)
                                        @if(@$improvements->design_style->id==$design_style->id) {{$design_style->name}} @endif
                                    @endif
                                @endforeach
                            @endif
                        </span>
                    </div>
                    <div class="pt-1">
                        <span class="type_label">BASEMENT TYPE: </span>
                        <span class="type_body">
                            @if(isset($features_subgrp))
                                @foreach($features_subgrp as $basement_type)
                                    @if($basement_type->option_name=='Basement Type' && $basement_type->type=='selectbox')
                                        @if(@$improvements->basement_type->id==$basement_type->id) {{$basement_type->name}} @endif
                                    @endif
                                @endforeach
                            @endif
                        </span>
                    </div>
                    <div class="pt-1">
                        <span class="type_label">BASEMENT AREA: </span>
                        <span class="type_body">
                            @if(isset($features_subgrp))
                                @foreach($features_subgrp as $basement_type)
                                    @if($basement_type->option_name=='Basement Area' && $basement_type->type=='selectbox')
                                        @if(@$improvements->basement_area->id==$basement_type->id) {{$basement_type->name}} @endif
                                    @endif
                                @endforeach
                            @endif
                        </span>
                    </div>
                    <div class="pt-1">
                        <span class="type_label">WINDOWS: </span>
                        <span class="type_body">
                            @if(isset($features_subgrp))
                                @foreach($features_subgrp as $windows)
                                    @if($windows->option_name=='Windows' && $windows->type=='selectbox')
                                        @if(@$improvements->windows->id==$windows->id) {{$windows->name}} @endif
                                    @endif
                                @endforeach
                            @endif
                        </span>
                    </div>
                </span>
                <span style="border-left: solid 1px; padding-left: 8px; display: inline-block; width: 300px; position: absolute; left: 460px; top: -12px">
                    <div class="py-1">
                        <span style="display: inline-block; width: 100px">ROOFING:</span>
                        <span style="display: inline-block; width: 120px; border: solid 1px; padding: 1px; vertical-align: middle">
                            @if(isset($features_subgrp))
                                @foreach($features_subgrp as $roofing)
                                    @if($roofing->option_name=='Roofing' && $roofing->type=='selectbox')
                                        @if(@$improvements->roofing->id==$roofing->id) {{$roofing->name}} @endif
                                    @endif
                                @endforeach
                            @endif
                        </span>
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
                                <td><span class="underline">{{@$improvements->interior_finish->Drywall->bedrooms}}</span> Large</td>
                                <td><span class="underline">{{@$improvements->interior_finish->Drywall->bathrooms}}</span> 2-piece</td>
                                <td><span class="underline"></span> {{@$improvements->interior_finish->Drywall->condition}}</td>
                                <td>Drywall</td>
                                <td><input type="checkbox" @if(@$improvements->interior_finish->Drywall->walls==1) checked @endif></td>
                                <td><input type="checkbox" @if(@$improvements->interior_finish->Drywall->Ceilings==1) checked @endif></td>
                            </tr>
                            <tr>
                                <td><span class="underline">{{@$improvements->interior_finish->Plaster->bedrooms}}</span> Average</td>
                                <td><span class="underline">{{@$improvements->interior_finish->Plaster->bathrooms}}</span> 3-piece</td>
                                <td><span class="underline">_</span> {{@$improvements->interior_finish->Plaster->condition}}</td>
                                <td>Plaster</td>
                                <td><input type="checkbox" @if(@$improvements->interior_finish->Plaster->walls==1) checked @endif></td>
                                <td><input type="checkbox" @if(@$improvements->interior_finish->Plaster->Ceilings==1) checked @endif></td>
                            </tr>
                            <tr>
                                <td><span class="underline">{{@$improvements->interior_finish->Panelling->bedrooms}}</span> Small</td>
                                <td><span class="underline">{{@$improvements->interior_finish->Panelling->bathrooms}}</span> 4-piece</td>
                                <td><span class="underline">_</span> {{@$improvements->interior_finish->Panelling->condition}}</td>
                                <td>Paneling</td>
                                <td><input type="checkbox" @if(@$improvements->interior_finish->Paneling->walls==1) checked @endif></td>
                                <td><input type="checkbox" @if(@$improvements->interior_finish->Paneling->Ceilings==1) checked @endif></td>
                            </tr>
                            <tr>
                                <td><span class="underline">{{@$improvements->interior_finish->Partially_painted->bedrooms}}</span> </td>
                                <td><span class="underline">{{@$improvements->interior_finish->Partially_painted->bathrooms}}</span> 5-piece</td>
                                <td><span class="underline">_</span> {{@$improvements->interior_finish->Partially_painted->condition}}</td>
                                <td><span class="underline">Partially Painted</span></td>
                                <td><input type="checkbox" @if(@$improvements->interior_finish->Partially_painted->walls==1) checked @endif></td>
                                <td><input type="checkbox" @if(@$improvements->interior_finish->Partially_painted->Ceilings==1) checked @endif></td>
                            </tr>
                            <tr>
                                <td><span class="underline">{{@$improvements->interior_finish->Custom->bedrooms}}</span> ______</td>
                                <td><span class="underline">{{@$improvements->interior_finish->Custom->bathrooms}}</span> ______</td>
                                <td><span class="underline">{{@$improvements->interior_finish->Custom->condition}}</span> ______</td>
                                <td>{{@$improvements->interior_finish->Custom->type}}</td>
                                <td><input type="checkbox" @if(@$improvements->interior_finish->Custom->walls==1) checked @endif></td>
                                <td><input type="checkbox" @if(@$improvements->interior_finish->Custom->Ceilings==1) checked @endif></td>
                            </tr>
                        </table>
                    </div>
                    <div class="top-separator">
                        <div>
                            <span>CLOSETS:</span>
                            <span class="border-text"> @if(isset($features_subgrp))
                                    @foreach($features_subgrp as $closets)
                                        @if($closets->option_name=='Closets' && $closets->type=='selectbox')
                                            @if(@$improvements->closets->id==$closets->id) {{$closets->name}} @endif
                                        @endif
                                    @endforeach
                                @endif</span>
                            <span>FloorPLAN:</span>
                            <span class="border-text">  @if(isset($features_subgrp))
                                    @foreach($features_subgrp as $floor_plan)
                                        @if($floor_plan->option_name=='Floor Plan' && $floor_plan->type=='selectbox')
                                            @if(@$improvements->floor_plan->id==$floor_plan->id) {{$floor_plan->name}} @endif
                                        @endif
                                    @endforeach
                                @endif</span>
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
                        <div class="check-row-3">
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
                                    <input type="checkbox" {{$checked}}><span style="display: inline-block; width: 52px">{{$built_in_extras[$n]->name}}</span>
                                @endfor
                            @endif

                        </div>
 <div class="check-row-3">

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
             <input type="checkbox" {{$checked}}><span style="display: inline-block; width: 52px">{{$built_in_extras[$n]->name}}</span>
         @endfor
     @endif
 </div>
              <div class="check-row-3">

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
                          <input type="checkbox" {{$checked}}><span style="display: inline-block; width: 52px">{{$built_in_extras[$n]->name}}</span>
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
                                     <input type="checkbox" {{$checked}}><span style="display: inline-block; width: 52px">{{$built_in_extras[$n]->name}}</span>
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
                             <span class="underline">{{@$built_in_extras_others_value}}</span>
                </div>
                    </div>
                </span>

                <span style="display: inline-block; width: 420px; position: absolute; top: -4px;">
                    <div style="position: relative">
                        <span style="display: inline-block; width: 270px; padding-left: 4px; margin-top: -8px">
                            <div><span style="margin-left: 300px;">CONDITION: </span></div>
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
                                            <span><input type="checkbox" {{$checked}}>{{$plumbing_lines->name}}</span>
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
                                <span class="underline" style="display: inline-block; width: 40px">{{@$plumbing_lines_others_value}}</span>
                            </div>
                            <div class="check-row-4">
                                <span class="chrow-head-4">ELECTRICAL: </span>
                                @foreach($features_subgrp as $electrical)
                                    @if($electrical->option_name=='Valuations Electrical' && $electrical->type=='checkbox' )
                                        <span><input type="checkbox" value="{{$electrical->id}}" @if(@$improvements->electrical->id==$electrical->id) checked @endif>{{$electrical->name}}</span>
                                    @endif
                                @endforeach
                                <span class="underline" style="display: inline-block; width: 30px">{{@$improvements->electrical->amps}}</span> amps
                            </div>
                            <div class="check-row-4" style="margin-bottom: 24px">
                                <span class="chrow-head-4"></span>
                                <span>Comments: </span>
                                <span class="underline" style="display: inline-block; width: 120px">{{@$improvements->electrical->comments}}</span>
                            </div>
                            <div class="check-row">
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
                            <div class="check-row">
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
                            <div class="check-row">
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
                                <span class="underline" style="display: inline-block; width: 40px">{{@$water_heater_capacity}}</span>
                            </div>
                            <div class="check-row">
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
                            <div class="check-row">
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

                            <div class="check-row">
                                 <span class="chrow-head-4"></span>
                              <span style="margin-left: 12px">Fuel Type:</span>
                                <span class="input-text" style="display: inline-block; width: 40px">{{@$improvements->heating_or_cooling_system->fuel_type}}</span>
                            </div>
                        </span>
                        <span style="position: absolute; width: 120px; display: inline-block; top: -44px">
                            <div class="border-box">
                                <div class="check-row"><span><input type="checkbox">Good, marketable as Is</span></div>
                                <div class="check-row"><span><input type="checkbox">Minor Work Needed</span></div>
                                <div class="check-row"><span><input type="checkbox">Major Work Needed</span></div>
                            </div>
                            <div class="border-box">
                                <div class="check-row"><span><input type="checkbox">Good, marketable as Is</span></div>
                                <div class="check-row"><span><input type="checkbox">Minor Work Needed</span></div>
                                <div class="check-row"><span><input type="checkbox">Major Work Needed</span></div>
                            </div>
                            <div class="border-box">
                                <div class="check-row"><span><input type="checkbox">Good, marketable as Is</span></div>
                                <div class="check-row"><span><input type="checkbox">Minor Work Needed</span></div>
                                <div class="check-row"><span><input type="checkbox">Major Work Needed</span></div>
                            </div>
                            <div class="border-box">
                                <div class="check-row"><span><input type="checkbox">Good, marketable as Is</span></div>
                                <div class="check-row"><span><input type="checkbox">Minor Work Needed</span></div>
                                <div class="check-row"><span><input type="checkbox">Major Work Needed</span></div>
                            </div>
                            <div class="border-box">
                                <div class="check-row"><span><input type="checkbox">Good, marketable as Is</span></div>
                                <div class="check-row"><span><input type="checkbox">Minor Work Needed</span></div>
                                <div class="check-row"><span><input type="checkbox">Major Work Needed</span></div>
                            </div>
                        </span>
                    </div>
                    <div class="check-row" style="margin-top: -40px">
                        <span>RENEWABLE ENERGY SOURCE: </span>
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
                    <div class="check-row" style="width: 320px">
                        <span>OVERALL INTERIOR CONDITION: </span>
                        <span class="border-box" style="display: inline-block; width: 50px"><input type="checkbox" @if(@$improvements->overal_interior_condition=='good') checked @endif>Good</span>
                        <span class="border-box" style="display: inline-block; width: 50px"><input type="checkbox" @if(@$improvements->overal_interior_condition=='average') checked @endif>Average</span>
                        <span class="border-box" style="display: inline-block; width: 50px"><input type="checkbox" @if(@$improvements->overal_interior_condition=='fair') checked @endif>Fair</span>
                        <span class="border-box" style="display: inline-block; width: 50px"><input type="checkbox" @if(@$improvements->overal_interior_condition=='poor') checked @endif>Poor</span>
                        <span class="border-box" style="display: inline-block; width: 50px"><input type="checkbox" @if(@$improvements->overal_interior_condition=='n/a') checked @endif>N/A</span>
                    </div>
                </span>
            </div>
            <div class="top-separator" style="margin-top: -54px">
                <span class="improvement_head">BASEMENT FINISHES/UTILITY: </span>
                <span class="underline basement">{{$valuation->basement_finish_utility}}</span>
            </div>
            <div class="top-separator">
                <div>
                    <span class="improvement_head">DECKS, PATIOS, OTHER IMPROVEMENTS: </span>
                    <span class="underline improvement">{{$valuation->other_improvements}}</span>
                </div>
                <div>
                    <span class="improvement_head">FRENCE TYPE: </span>
                    <span class="underline frence_type">{{$valuation->fence_type}}</span>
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
                    <span class="underline" style="display: inline-block; width: 20px">{{@$improvements->carport_no_of_cars}}</span>
                    <span><input type="checkbox"> Dirveway</span>
                    <span style="margin-left: 20px"># of Cars</span>
                    <span class="underline" style="display: inline-block; width: 20px">{{@$improvements->driveaway_no_of_cars}}</span>
                    <span style="margin-left: 20px"> Driveway Surface: </span>
                    <span class="underline" style="display: inline-block; width: 60px">{{$valuation->driveaway_surface}}</span>
                </div>
            </div>
            <div class="top-separator">
                <p>COMMENTS: (building, appearance, quality, condition, services, anticipated pubic or private improvements, etc)</p>
                <p>This property is in an unfinished state but the major construction is completed. There are signs of leaking from the roof and repairs are needed to the roof to address the leaks. The master bathroom is complete. All internal flooring is in place. The garage and driveway is unfinished. All interior and exterior walls are unpainted and the roof is partially in some areas. Electricity in place. All built-in bedroom and kitchen cupboards are in place but unpainted. Laundry area is incomplete.</p>
                <span class="w-full underline"></span>
            </div>
            <div class="top-separator">
                <div class="check-row">
                    <span>INTERIOR REPAIRES/DAMAGE:</span>
                    <span><input type="checkbox" @if(@$improvements->interior_repairs_or_damage->value=='no') checked @endif> No</span>
                    <span><input type="checkbox" @if(@$improvements->interior_repairs_or_damage->value=='yes') checked @endif> Yes</span>
                </div>
                <div><span>Property needs to be completed.</span></div>
                <span class="w-full underline" style="height: 16px; display: inline-block">{{@$improvements->interior_repairs_or_damage->comments}}</span>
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
<table border="0.1" class="content location-table" width="810px">
    <tr>
        <td width="20px" class="content-title-td" rowspan="16"> </td>
        <td width="76px">LEVEL</td>
        <td width="44px">BASEMENT</td>
        <td width="44px">GROUND</td>
        <td width="44px">FIRST</td>
        <td width="44px">SECOND</td>
        <td width="44px">THIRD</td>
        <td width="20px" class="content-title-td" rowspan="16"> </td>
        <td rowspan="16" class="vertical-top">
            <div class="pt-1 check-row">
                <span class="cost_header">SOURCE OC COST DATA: </span>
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
                <span class="underline" style="display: inline-block; width: 30px">{{@$valuation_cost->building}}</span>
                <span style="display: inline-block; width: 30px; text-align: center"> @ $ </span>
                <span class="underline" style="display: inline-block; width: 30px">{{@number_format(@$valuation_cost->building * @$valuation_cost->rate_sqft_building)}}</span>
                <span class="underline" style="display: inline-block; width: 60px; margin-left: 8px"></span>
            </div>
            <div class="pt-1 check-row">
                <span class="cost_header">GARAGE: </span>
                <span class="underline" style="display: inline-block; width: 80px">{{@$valuation_cost->garages}}</span>
                <span class="underline" style="display: inline-block; width: 80px; margin-left: 20px">$ {{@number_format(@$valuation_cost->garages * @$valuation_cost->rate_sqft_garages)}}</span>
                <span class="underline" style="display: inline-block; width: 80px; margin-left: 20px"></span>
            </div>
            <div class="pt-1 check-row">
                <span class="cost_header">BASEMENT FINISH: </span>
                <span class="underline" style="width: 240px; display: inline-block">$ {{@number_format(@$valuation_cost->basement_cost * @$valuation_cost->rate_sqft_basement)}}</span>
            </div>
            <div class="pt-1 check-row">
                <span class="underline" style="width: 200px; display: inline-block">_</span>
                <span class="underline" style="display: inline-block; width: 80px; margin-left: 20px"></span>
                <span class="underline" style="display: inline-block; width: 80px; margin-left: 20px"></span>
            </div>
            <div class="pt-1 check-row">
                <span class="cost_header">OTHER EXTRAS: </span>
                <span class="underline" style="display: inline-block; width: 80px">$ {{@number_format(@$valuation_cost->other_extra_1 * @$valuation_cost->rate_sqft_extra_1)}}</span>
                <span class="underline" style="display: inline-block; width: 80px; margin-left: 20px">$ {{@number_format(@$valuation_cost->other_extra_2 * @$valuation_cost->rate_sqft_extra_2)}}</span>
                <span class="underline" style="display: inline-block; width: 80px; margin-left: 20px">$ {{@number_format(@$valuation_cost->other_extra_3 * @$valuation_cost->rate_sqft_extra_3)}}</span>
            </div>
            <div class="pt-1 check-row">
                <span class="underline" style="width: 200px; display: inline-block">Uncompleted work @ 20% remaining</span>
                <span class="underline" style="display: inline-block; width: 80px; margin-left: 20px">$ </span>
                <span class="underline" style="display: inline-block; width: 80px; margin-left: 20px">$ </span>
            </div>
            <div class="pt-1 check-row">
                <span class="underline" style="width: 200px; display: inline-block">_</span>
                <span class="underline" style="display: inline-block; width: 80px; margin-left: 20px">$ </span>
                <span class="underline" style="display: inline-block; width: 80px; margin-left: 20px">$ </span>
            </div>
            <div class="pt-1 check-row">
                <span>TOTAL REPLACEMENT COST</span>
                <span class="underline" style="display: inline-block; width: 80px; margin-left: 80px">$ {{@number_format(@$valuation_cost->total_replacement_cost)}}</span>
            </div>
            <div class="pt-1 check-row">
                <span>LESS: ACCRUED DEPREECIATION</span>
                <span class="underline" style="width: 30px; display: inline-block; margin-left: 10px">{{@number_format(@$valuation_cost->less_accrued_depreciation)}}</span>
                <span class="underline" style="display: inline-block; width: 80px; margin-left: 20px">$ {{@number_format(@$valuation_cost->less_accrued_depreciation_total)}}</span>
                <span class="underline" style="display: inline-block; width: 80px; margin-left: 20px">$ </span>
            </div>
            <div class="pt-1 check-row">
                <span>INDICATED VALUE</span>
                <span class="underline" style="display: inline-block; width: 190px; margin-left: 20px">$ {{@number_format(@$valuation_cost->indicated_value)}}</span>
                <span class="underline" style="display: inline-block; width: 80px; margin-left: 20px"></span>
            </div>
            <div class="pt-1 check-row">
                <span>VALUE BY THE COST APPROACH (rounded)</span>
                <span class="underline" style="display: inline-block; width: 80px; margin-left: 20px">_</span>
                <span class="underline" style="display: inline-block; width: 80px; margin-left: 20px">$ </span>
            </div>
            <p>NOTE: The construction cost estimated here in were not prepared for insurrance purpose and are invalid for that use. THe Cost Apprachs is not applicable when appraising individual slata/conforminium type and units.</p>
        </td>
    </tr>
    <tr class="data-tr">
        <td>ENTRANCE</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr class="data-tr">
        <td>LIVING</td>
        <td>1</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr class="data-tr">
        <td>DINING</td>
        <td>1</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td>KITCHEN</td>
        <td>1</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td>FULL BATH</td>
        <td>2</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td>PART BATH</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td>REOROOM</td>
        <td>3</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td>FAMILY</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td>LAUNDRY</td>
        <td>1</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td>OTHER</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td>GARAGE</td>
        <td>1</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td>PATIO</td>
        <td>1</td>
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
    </tr>
    <tr>
        <td>_</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td>TOTLA ROOMS</td>
        <td>8</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
</table>
<table>
    <tr>
        <td style="width: 340px"><div class="text-left">Page 2 of 10</div></td>
        <td><div class="text-center">NAS VALUATIONS INC</div></td>
        <td style="width: 340px"><div class="text-right">FULL V14.11.14</div></td>
    </tr>
</table>

</body>

</html>
