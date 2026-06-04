        <html>

            <head>
                <meta charset="utf-8">
                <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
                <title>Property List</title>
                <style>
                    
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
                        font-size: 12px;
                    }  p{
                           font-size: 14px !important;
                           line-height: 25px;
                           text-align: justify;
                       }
                </style>
            </head>
            <body>
            @if(isset($properties))
            <div class="table-responsive">
                <table class="table table-border table-striped" style="width:100%">
                 
            @foreach($properties as $property)
             <tr>
            {{-- <div class="main-content" style="margin-bottom: 40px;margin-top: 20px"> --}}
                
                @if(@$property->images_s3 !='')
                <td>
                    @foreach(json_decode($property->images_s3) as $image)
                    
                        <span><img src="{{$image}}" width="20%" style="padding: 5px"></span>
                        @php
                            break;
                        @endphp
                    @endforeach
                </td>
                @endif
                    
                    <td>
                <a class="fw-b proplink" style="font-size:20px !important;" target="_blank" href="{{ route('properties.view',['id'=>$property->id]) }}">{{$property->name}}</a></td>
                 <td style="font-size: 15px !important;">
                        
                        @if(@$property->address->property_no!='')
                            {{@$property->address->property_no}},
                        @endif
                        {{@$property->location}},
                        {{@$property->city->name}}
                </td>
               <td style="font-size: 15px !important;"> {{@$property->category->name}} </td>
               <td style="font-size: 15px !important;">Floor Area: {{@$property->floor_area}} </td>
                <td style="font-size: 15px !important;">Land Area: {{@$property->land_area}} </td>
                <td style="font-size: 15px !important;">Price: {{@$property->currency->symbol}} {{@number_format($property->price)}}</td>
            {{-- </div> --}}
    
                    </tr>
            @endforeach
     
      </table>
                
            </div>
            @endif 

            <script>
                window.onload = function () {
                    window.print();
                }
                // $('.proplink').on('click',function(){
                // app.launchURL($(this).attr('href'), true);
                // });
                
            </script>
           <div class="text-center">
            <p class="fw-b text-center" style="text-align: center!important;">RAMSAY REAL ESTATE
            </p>
        </div>
        <div class="title mb-2"><span><img src="https://ramsay-assets.s3-us-west-2.amazonaws.com/letterheads/letter-head-footer.png" width="100%"></span></div>

    </body> 
           </html>  
    
    
    
    
    
    
    