<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
    <title>Offer and Acceptance</title>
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
        h1{
            font-size: 30px;
            padding-bottom: 5px;
            margin: 0px;
        }
        h5{
            font-size: 25px;
            padding-bottom: 5px;
            margin: 0px;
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
            line-height: 25px;
            text-align: justify;
        }
        p{
               font-size: 15px;
               line-height: 25px;
               text-align: justify;
           }
        .fw-b_small{
            font-size: 15px;
            line-height: 25px;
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
            padding-top: 30px;
        }
        .underline-input input{
            border-bottom: dashed 1px #000 !important;
        }
        input{
            border:none;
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
<div class="first-box">
    <p class="fw-b"><?php echo $date= date('Y-m-d')?></p>
    <p class="fw-b">{{@$salutation}}</p>
    <br>
    <p class="fw-b bold"><u>{{@$location}} </u></p>
</div>
<div class="main-content">
    <p class="fw-b_small ">Yours Sincerely,</p>
    <p class="fw-b_small ">Signed: .................................................</p>
    <p class="fw-b_small ">Witness: .................................................</p>
    <p class="fw-b_small ">Name of Witness: ................................................. .................................................</p>
    <p class="fw-b_small ">Address: .................................................</p>
    <p class="fw-b_small ">Description/Calling : .................................................</p>
    <p class="fw-b_small pd-t-20">
       {!! @$content_first_page!!}</p>
    <p class="fw-b_small">
        <span>Signed by Co-Broker</span>
        <br>
        <span> ______________________________</span>
    </p>
    <p class="fw-b_small">
        <span>Signed by Co-Broker</span>
        <br>
        <span> ______________________________</span>
    </p>
    <p class="fw-b_small">
        <span style="margin-right: 200px">Signed by Co-Broker</span><span>Print Name of Co-Broke Company  </span>

    </p>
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
