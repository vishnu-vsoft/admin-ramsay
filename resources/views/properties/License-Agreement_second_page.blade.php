<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
    {{--<title>Properties</title>--}}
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
            color:#006514;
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
            font-size: 16px;
            line-height: 25px;
            text-align: justify;
        }
        .first-box{
            padding-top: 20px;
            padding-bottom: 20px;
        }
        .pd-t-20{
            padding-top: 20px;
        }
        .pd-t-10{
            padding-top: 10px;
        }
        .pd-t-40{
            padding-top: 40px;
        }
        .underline-input{
            width:400px;
        }
    </style>
</head>

<body>
<!-- <h1>{{ $data["title"] }}</h1>
    <label class="content">{{ $data["content"] }}</label> -->
<div class="title mb-2"><span><img src="https://ramsay-assets.s3-us-west-2.amazonaws.com/letterheads/RPS+Logo.png" width="150"><br>Suite 3,Welches,St.Thomas Barbados<br>Phone:246.628-1376/236-7826 | Email:admin@ramsayrealestate.com </span></div>

<div class="caption" style="padding-top: 10px">
    <hr>
</div>

<div class="main-content">
    <p class="fw-b pd-t-20">All information about the property as provided by the Vendor will be true, complete and accurate.</p>
    <p class="fw-b pd-t-20">If your property is owned by a corporation, please identify the name and domicile to us. Please also indicate
        whether the company is in good standing and that financial statements are available.</p>
    <p class="fw-b pd-t-20">We take this opportunity to thank you for listing your property with us and we look forward to assisting you with
        this sale.</p>
    <p class="fw-b pd-t-20">Please sign and return the attached copy of this letter as confirmation of the above terms and conditions. </p>

    <p class="fw-b pd-t-20">Yours Sincerely,</p>
    <p class="fw-b pd-t-10"><b><i><u>Ramsay Real Estate.</u></i></b></p>
    <p class="fw-b pd-t-20">I hereby agree to and confirm the above terms and conditions.</p>
    <p class="fw-b pd-t-20">The captioned mentioned property is owned by: <span class="underline-input"><input type="text"> </span></p>
    <p class="fw-b pd-t-20">Person Responsible(if other than owner): <span class="underline-input"><input type="text"> </span></p>
    <p class="fw-b pd-t-20">Name of Attorney: <span class="underline-input"><input type="text"> </span></p>
    <p class="fw-b pd-t-20">Attorney Address <span class="underline-input"><input type="text"> </span></p>
    <p class="fw-b pd-t-20">Attorney Email: <span class="underline-input"><input type="text"> </span></p>
    <p class="fw-b pd-t-20">Attorney Phone: <span class="underline-input"><input type="text"> </span></p>
    <p class="fw-b pd-t-40">Approved: <span class="underline-input"><input type="text"> </span> Date: <span class="underline-input"><input type="text"> </span></p>

</div>

<div class="title mb-2 pd-t-40"><span><img src="https://ramsay-assets.s3-us-west-2.amazonaws.com/letterheads/letter-head-footer.png" width="100%"></span></div>

</body>
</html>
