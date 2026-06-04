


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
                    margin-left: 50px;
                    margin-right: 50px;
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
        @if(isset($properties))

        {{--<div class="title mb-2" style="margin-bottom: 40px;text-align: center">--}}
            {{--<img src="https://ramsay-assets.s3-us-west-2.amazonaws.com/logo/ramsay.jpg" style="width:80px;">--}}
        {{--</div>--}}
        {{--<div class="social-footer  text-center">--}}
            {{--<img src="https://ramsay-assets.s3-us-west-2.amazonaws.com/icons/facebook.png" width="25" style="padding-right: 10px">--}}
            {{--<img src="https://ramsay-assets.s3-us-west-2.amazonaws.com/icons/instagram.png" width="25" style="padding-right: 10px">--}}
            {{--<img src="https://ramsay-assets.s3-us-west-2.amazonaws.com/icons/youtube.png" width="25" style="padding-right: 10px">--}}
            {{--<img src="https://ramsay-assets.s3-us-west-2.amazonaws.com/icons/twitter.png" width="25">--}}

        {{--</div>--}}
        @foreach($properties as $property)

<hr>
        <div class="main-content" style="margin-bottom: 40px;margin-top: 20px">
            @if(@$property->images_s3 !='')
                @foreach(json_decode($property->images_s3) as $image)
                    <span><img src="{{$image}}" width="50%" style="padding: 5px"></span>
                    @php
                        break;
                    @endphp
                @endforeach
            @endif
                <br>
            <p class="fw-b" style="font-size:25px !important;">{{$property->name}}</p>
                <p style="font-size: 20px !important;">
                    @if(@$property->address->apartment_no!='')
                        {{@$property->address->apartment_no}},
                    @endif
                    @if(@$property->address->property_no!='')
                        {{@$property->address->property_no}},
                    @endif
                    {{@$property->location}},
                    {{@$property->city->name}}</p>
                <br><br>
            <p style="font-size: 20px !important;">Bedrooms : {{@$property->number_bedroom}}</p>
                <p style="font-size: 20px !important;">Bathrooms : {{@$property->number_bedroom}}</p>
                <p style="font-size: 20px !important;">Floor Area:  {{@number_format($property->floor_area)}}</p>
                <p style="font-size: 20px !important;">Land Size:  {{@number_format($property->land_area_net)}}</p>
            <br>
            <p style="font-size: 20px !important;"><b> {{@$property->category->name}} Price: {{@$property->currency->symbol}} {{@number_format($property->price)}}</b></p>
        </div>


        </body>
        @endforeach

            <div class="pd-t-40 text-center">
                <p class="fw-b text-center" style="text-align: center!important;">RAMSAY REAL ESTATE
                </p>
            </div>

        @endif
        <script>
            window.onload = function () {
                window.print();
            }
        </script>
        </html>








