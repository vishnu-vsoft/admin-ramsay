<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
    {{--<title>Rental Agreement(Non Exclusive)</title>--}}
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
            padding:10px 50px 10px 50px
        }
        .title{
            font-size: 14px;
            text-align: center;
            color:{{$color}};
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
            font-size: 15px;
            line-height: 20px;
            text-align: justify;
        }
        p{
            font-size: 15px;
            line-height: 20px;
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
    </style>
</head>

<body>

<div class="title mb-2">
    @if($image =='')
        <img src="https://ramsay-assets.s3-us-west-2.amazonaws.com/letterheads/GAR+new+letter-head.png">
    @else
    <span><img src="{{$image}}" width="100"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span>
        @endif
</div>
@if($image!='')
<div class="caption" style="padding-top: 10px">
    <hr>
</div>
@endif
<div class="main-content text-center">
    <br>
    <span class="fw-b"><b>REAL ESTATE AGREEMENT</b></span>
    <br>
</div>
<div class="main-content">
    <p class="fw-b bold">NON-EXCLUSIVE RIGHT TO RENT</p>
    <p class="fw-b pd-t-10">
        {!!  @$right_to_rent!!}</p>

    <p class="fw-b bold pd-t-10">RENT</p>
    <p class="fw-b ">  {!!  @$rent!!}</p>

    <p class="fw-b bold pd-t-10">COMPENSATION</p>
    <p class="fw-b ">{!!  @$compensation !!}</p>
    <p class="fw-b bold pd-t-10">WITHDRAWAL</p>
    <p class="fw-b ">{!! @$withdrawal !!}</p>
    <p class="fw-b bold pd-t-10">BINDING CLAUSE</p>
    <p class="fw-b ">{!! @$binding !!}</p>
    <p class="fw-b bold pd-t-10">ENTIRE AGREEMENT AND GOVERNING LAW</p>
    <p class="fw-b ">{!! @$agreement !!}</p>
    <p class="fw-b bold pd-t-10">DISCLAIMER</p>
    <p class="fw-b ">{!! @$disclaimer !!}</p><br><br>


    <span class="fw-b">  Dated this __________________ </span><span class="fw-b">day of ____________________, </span><span class="fw-b">20____.</span>
    <br><br><br>
    <span class="fw-b"> LANDLORD: ………………………………..…..….. </span><span class="fw-b">AGENT: <b>Ramsay Real Estate</b></span><br><br>
    <span class="fw-b"> <br>  WITNESS: ………………………………..…..…..</span><span class="fw-b"> WITNESS: ………………………………..…..…..</span>
</div>
<div class="title mb-2 pd-t-10">
    <span>
        @if($footer!='')
            <img src="{{$footer}}" width="100%">
        @endif
    </span>
</div>

</body>

</html>
