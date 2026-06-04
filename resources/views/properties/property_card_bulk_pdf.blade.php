
@if(isset($properties))
    @foreach($properties as $property)

        <html>

        <head>
            <meta charset="utf-8">
            <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
            {{--<title><?php echo date('Y-m-d')?>_propertycard</title>--}}
            <style>
                .checkboxes label {

                    display: inline-block;

                    /*padding-right: 0px;*/

                    /*padding-left: 15px;*/
                    width:120px;

                    text-indent: -22px;


                }

                .checkboxes input {

                    vertical-align: middle;
                    margin-left: 20px;
                }

                .checkboxes label span {

                    vertical-align: middle;

                }
                footer {
                    position: fixed;
                    bottom: 80px;
                    right: 0px;
                    height: 50px;
                    z-index: 1000;
                    text-align: center;


                }
                @page {
                    margin-left: 0.1in;
                    margin-right: 0.1in;
                    margin-top: 30px; margin-bottom: 50px;
                }

                html,body{
                    /* height:297mm; */
                    width:100%;
                    font-size: 10px;
                    padding:10px 50px 10px 50px
                }
                .title{

                    text-align: center;
                    color:#000;
                }
                .caption{
                    font-size: 12px;
                    margin-bottom: 4px;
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
                    font-size: 16px;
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
                h1{
                    font-size: 45px;
                    padding-bottom: 5px;
                    margin: 0px;
                }
                h5{
                    font-size: 25px;
                    padding-bottom: 5px;
                    margin: 0px;
                }
                .fw-b{
                    font-size: 16px;
                    line-height: 25px;

                }
                .table-bordered {
                    border: 1px solid #000;
                    font-size: 15px;
                }
                .table-bordered>tbody>tr>td, .table-bordered>tbody>tr>th, .table-bordered>tfoot>tr>td, .table-bordered>tfoot>tr>th, .table-bordered>thead>tr>td, .table-bordered>thead>tr>th {
                    border: 1px solid #000;
                }
                .table>caption+thead>tr:first-child>td, .table>caption+thead>tr:first-child>th, .table>colgroup+thead>tr:first-child>td, .table>colgroup+thead>tr:first-child>th, .table>thead:first-child>tr:first-child>td, .table>thead:first-child>tr:first-child>th {
                    border-top: 0;
                }
                .table-bordered>tbody>tr>td{
                    text-align: center;
                    font-size: 15px;
                }  p{
                       font-size: 14px !important;
                       line-height: 25px;
                       text-align: justify;
                   }
            </style>
        </head>
        <body>
        <div class="title mb-2" style="text-align:center;">
            <img src="https://ramsay-assets.s3-us-west-2.amazonaws.com/logo/ramsay.jpg" style="width:80px;text-align: center">

            @php
                $feature_options =  DB::table('re_features')
               ->join('re_features_option_groups', 're_features.re_feature_option_group_id', '=', 're_features_option_groups.id')
               ->join('re_property_features', 're_features.id', '=', 're_property_features.feature_id')
               ->join('re_properties', 're_properties.id', '=', 're_property_features.property_id')
               ->select('re_features.*')
               ->where('re_features.status', 'published')
               ->where('re_features.active', 1)
               ->where('re_features_option_groups.name', 'Transaction type')
               ->where('re_property_features.property_id', $property->id)
               ->first();
            @endphp
            <h2 style="font-size:24px;margin-bottom: 0px">{{@$property->category->name}}({{@$property->name}})</h2>

        </div>

        <div class="caption">
            <p style="text-align: center;font-size: 16px">
                @if(@$property->address->apartment_no!='')
                    {{@$property->address->apartment_no}},
                @endif
                @if(@$property->address->property_no!='')
                    {{@$property->address->property_no}},
                @endif
                {{@$property->location}},
                {{@$property->city->name}}</p>

            <hr>

        </div>

        <div class="main-content text-center" style="margin-bottom: 40px;margin-top: 20px">
            @if($property->image_order!='')
                @php $arr = json_decode($property->image_order);
                                    usort($arr, function($a, $b) { //Sort the array using a user defined function
                                    return $a->order > $b->order ? 1 : -1; //Compare the orders
                                    });
                @endphp
                <img src="{{trim($arr[0]->image)}}" width="400" alt="" style="padding: 5px;width:400px !important;height:350px !important;"/>
            @endif
        </div>
        <div class="main-content" style="margin-bottom: 30px;text-align: center">
            <table cellspacing="0" cellpadding="0"  width="50%" style="text-align: center;">
                <tr>
                    <td style="padding-right:20px;">
                        <p>Price  </p></td>
                    <td> </td>
                    <td> <p> {{@$property->currency->symbol}} {{@number_format($property->price)}}</p> </td>


                </tr>
                <tr>
                    <td> <p>Property Type</p> </td>
                    <td> </td>

                    <td> <p>  {{@$property->category->name}}</p> </td>
                </tr>
                <tr>
                    <td> <p>Land Gross</p> </td>
                    <td> </td>

                    <td> <p>{{@number_format($property->land_area_gross)}}</p> </td>
                </tr>
                <tr>
                    <td> <p>Land Net</p> </td>
                    <td> </td>
                    <td> <p>{{@number_format($property->land_area_net)}}</p> </td>
                </tr>
                @if(@$property->category->name!='Land')
                <tr>
                    <td> <p>Bedrooms</p> </td>
                    <td> </td>
                    <td> <p>{{@$property->number_bedroom}}</p> </td>
                </tr>
                <tr>
                    <td> <p>Bathrooms</p> </td>
                    <td> </td>
                    <td> <p>{{@$property->number_bathroom}}</p> </td>
                </tr>
                <tr>
                    <td> <p>Powder Rooms</p> </td>
                    <td> </td>
                    <td> <p>{{@$property->number_powder}}</p> </td>
                </tr>
                <tr>
                    <td> <p>Floors</p> </td>
                    <td> </td>
                    <td> <p>{{@$property->number_floor}}</p> </td>
                </tr>
                @endif
                {{--<tr>--}}
                {{--<td> <p>Website</p> </td>--}}
                {{--<td> </td>--}}
                {{--<td> <p>   <a href="https://beta.ramsayrealestate.com/properties/{{@$property_slug->key}}" target="_blank" class="text-center"--}}
                {{--style="text-align: center !important;">https://beta.ramsayrealestate.com/properties/{{@$property_slug->key}}</a></p> </td>--}}
                {{--</tr>--}}
            </table>

            <p class="fw-b pd-t-30" style="margin-top: 20px;margin-bottom: 10px">{!! $property->content !!}</p>
        </div>
        <br><br><br><br><br><br>

        <footer>
            <div class="pd-t-40 text-center">
                <p class="fw-b text-center" style="text-align: center!important;">
                    <br> Ramsay Real Estate, Suite #3 Welches, St. Thomas Barbados, Email:  admin@ramsayrealestate.com</p>
                @php $property_slug = DB::table('slugs')->where('reference_id',$property->id)->where('reference_type','Botble\RealEstate\Models\Property')->where('prefix','properties')->first();
                @endphp
                {{--<a href="https://beta.ramsayrealestate.com/properties/{{@$property_slug->key}}" target="_blank" class="text-center" style="text-align: center">https://beta.ramsayrealestate.com/properties/{{@$property_slug->key}}</a>--}}
                <div class="social-footer pd-t-30 text-center">
                    <img src="https://ramsay-assets.s3-us-west-2.amazonaws.com/icons/facebook.png" width="25" style="padding-right: 20px">
                    <img src="https://ramsay-assets.s3-us-west-2.amazonaws.com/icons/instagram.png" width="25" style="padding-right: 20px">
                    <img src="https://ramsay-assets.s3-us-west-2.amazonaws.com/icons/youtube.png" width="25" style="padding-right: 20px">
                    <img src="https://ramsay-assets.s3-us-west-2.amazonaws.com/icons/twitter.png" width="25">

                </div>
            </div>
        </footer>
        </body>
        <head>
            <meta charset="utf-8">
            <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
            {{--<title><?php echo date('Y-m-d')?>_propertycard</title>--}}

        </head>
        <body>
        <div class="title mb-2" style="text-align:center;">
            <img src="https://ramsay-assets.s3-us-west-2.amazonaws.com/logo/ramsay.jpg" style="width:80px;text-align: center">

            @php
                $feature_options =  DB::table('re_features')
               ->join('re_features_option_groups', 're_features.re_feature_option_group_id', '=', 're_features_option_groups.id')
               ->join('re_property_features', 're_features.id', '=', 're_property_features.feature_id')
               ->join('re_properties', 're_properties.id', '=', 're_property_features.property_id')
               ->select('re_features.*')
               ->where('re_features.status', 'published')
               ->where('re_features.active', 1)
               ->where('re_features_option_groups.name', 'Transaction type')
               ->where('re_property_features.property_id', $property->id)
               ->first();
            @endphp
            <h2 style="font-size:24px;margin-bottom: 0px">{{@$property->category->name}}({{@$property->name}})</h2>

        </div>
        <div class="caption">
            <p style="text-align: center;font-size: 16px">
                @if(@$property->address->apartment_no!='')
                    {{@$property->address->apartment_no}},
                @endif
                @if(@$property->address->property_no!='')
                    {{@$property->address->property_no}},
                @endif
                {{@$property->location}},
                {{@$property->city->name}}</p>

            <hr>

        </div>
        {{--@if(isset($property->map))--}}
            <div class="main-content" style="margin-bottom: 30px;margin-top: 20px;text-align: center;">
                    <img src="https://maps.googleapis.com/maps/api/staticmap?center={{@$property->address->latitude}},{{@$property->address->longitude}}&zoom=4&size=600x400&maptype=roadmap&markers=color:red%7Clabel:%7C{{@$property->address->latitude}},{{@$property->address->longitude}}&markers=color:red%7Clabel:G%7C{{@$property->address->latitude}},{{@$property->address->longitude}}&markers=color:red%7Clabel:C%7C{{@$property->address->latitude}},{{@$property->address->longitude}}&key=AIzaSyAHUdAPQxPuUCVtf47siqKkruTavMu8mT4" style="text-align: center;">
                    {{--<img src="{{@$property->map}}" style="text-align: center;width:500px">--}}
                {{--<img src="{{@$property->map}}" style="text-align: center;">--}}
            </div>
        {{--@endif--}}
        @php
            $results = DB::select( DB::raw("SELECT
        re_features.name
        FROM
        `re_features`
        JOIN
        re_features_option_groups ON re_features_option_groups.id = re_features.re_feature_option_group_id
        JOIN
        re_property_features ON re_property_features.feature_id = re_features.id
        WHERE
        (re_features_option_groups.name = 'Additional data'
        )
        AND re_property_features.property_id = '$property->id'") );

        @endphp
        @if(isset($results) && count($results) > 0)
            <div class="card mb-4" id="property-features" style="margin-bottom: 30px;margin-top: 20px">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <h5 class="mb-4" style="text-align: left;font-size: 18px;font-weight:500px">Additional Data</h5>
                            <hr>

                            <div class="form-row" style="margin-left: 20px;margin-top: 10px">
                                <div class="checkboxes">
                                    @foreach($results as $result)
                                        <label for="x"><input type="checkbox" id="x" checked/> <span>{{$result->name}}</span></label>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
        @php
            $results2 = DB::select( DB::raw("SELECT
        re_features.name
        FROM
        `re_features`
        JOIN
        re_features_option_groups ON re_features_option_groups.id = re_features.re_feature_option_group_id
        JOIN
        re_property_features ON re_property_features.feature_id = re_features.id
        WHERE
        (re_features_option_groups.name = 'Interior/security'
        )
        AND re_property_features.property_id = '$property->id'") );

        @endphp
        @if(isset($results2) && count($results2) > 0)
            <div class="card mb-4" id="property-features" style="margin-bottom: 30px">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <h5 class="mb-4" style="text-align: left;font-size: 18px;font-weight:500px">Interior/security</h5><hr>
                            <div class="form-row" style="margin-left: 20px;margin-top: 10px">
                                <div class="checkboxes">
                                    @foreach($results2 as $result)
                                        <label for="x"><input type="checkbox" id="x" checked/> <span>{{$result->name}}</span></label>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
        @php
            $results3 = DB::select( DB::raw("SELECT
        re_features.name
        FROM
        `re_features`
        JOIN
        re_features_option_groups ON re_features_option_groups.id = re_features.re_feature_option_group_id
        JOIN
        re_property_features ON re_property_features.feature_id = re_features.id
        WHERE
        (re_features_option_groups.name = 'Washing'
        )
        AND re_property_features.property_id = '$property->id'") );

        @endphp
        @if(isset($results3) && count($results3) > 0)
            <div class="card mb-4" id="property-features" style="margin-bottom: 30px">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <h5 class="mb-4" style="text-align: left;font-size: 18px;font-weight:500px">Washing</h5>
                            <hr>
                            <div class="form-row" style="margin-left: 20px;margin-top: 10px">
                                <div class="checkboxes" >
                                    @foreach($results3 as $result)
                                        <label for="x"><input type="checkbox" id="x" checked/> <span>{{$result->name}}</span></label>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
        @php
            $results4 = DB::select( DB::raw("SELECT
        re_features.name
        FROM
        `re_features`
        JOIN
        re_features_option_groups ON re_features_option_groups.id = re_features.re_feature_option_group_id
        JOIN
        re_property_features ON re_property_features.feature_id = re_features.id
        WHERE
        (re_features_option_groups.name = 'Heating'
        )
        AND re_property_features.property_id = '$property->id'") );

        @endphp
        @if(isset($results4) && count($results4) > 0)
            <div class="card mb-4" id="property-features" style="margin-bottom: 30px">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <h5 class="mb-4" style="text-align: left;font-size: 18px;font-weight:500px">Heating/Cooling</h5>
                            <hr>
                            <div class="form-row" style="margin-left: 20px;margin-top: 10px">
                                <div class="checkboxes" >
                                    @foreach($results4 as $result)
                                        <label for="x"><input type="checkbox" id="x" checked/> <span>{{$result->name}}</span></label>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif


        </body>
        <head>
            <meta charset="utf-8">
            <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
            {{--<title><?php echo date('Y-m-d')?>_propertycard</title>--}}

        </head>
        <body>
        <div class="title mb-2" style="text-align:center;">
            <img src="https://ramsay-assets.s3-us-west-2.amazonaws.com/logo/ramsay.jpg" style="width:80px;text-align: center">

            @php
                $feature_options =  DB::table('re_features')
               ->join('re_features_option_groups', 're_features.re_feature_option_group_id', '=', 're_features_option_groups.id')
               ->join('re_property_features', 're_features.id', '=', 're_property_features.feature_id')
               ->join('re_properties', 're_properties.id', '=', 're_property_features.property_id')
               ->select('re_features.*')
               ->where('re_features.status', 'published')
               ->where('re_features.active', 1)
               ->where('re_features_option_groups.name', 'Transaction type')
               ->where('re_property_features.property_id', $property->id)
               ->first();
            @endphp
            <h2 style="font-size:24px;margin-bottom: 0px">{{@$property->category->name}}({{@$property->name}})</h2>

        </div>

        <div class="caption">
            <p style="text-align: center;font-size: 16px">
                @if(@$property->address->apartment_no!='')
                    {{@$property->address->apartment_no}},
                @endif
                @if(@$property->address->property_no!='')
                    {{@$property->address->property_no}},
                @endif
                {{@$property->location}},
                {{@$property->city->name}}</p>

            <hr>

        </div>

        <div class="main-content pd-t-40" style="margin-top: 50px;text-align: center">
            @if($property->image_order !='')
                @php $arr = json_decode($property->image_order);
                                    usort($arr, function($a, $b) { //Sort the array using a user defined function
                                    return $a->order > $b->order ? 1 : -1; //Compare the scores
                                    });

                @endphp
                @foreach($arr as $image)
                    {{--@if(@$images->images_s3 !='')--}}
                    {{--@foreach(json_decode($images->images_s3) as $image)--}}
                    <span><img src="{{trim($image->image)}}" width="150" style="padding: 5px;height:100px"></span>
                @endforeach
            @endif
        </div>
        </body>
        @endforeach
    @endif
</html>








