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
            text-align: right;
            font-size: 12px;
            height: 16px;
        }
        .caption_no{
            width: 100px;
            text-align: left;
            float: right;
            display: inline-block;
        }
        .underline{
            text-decoration: underline;
        }
        .mb-2{
            margin-bottom: 2px;
        }
        .pl-4{
            padding-left: 4px;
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

        .border-1 {
            border-top: solid 1px black;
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
            left:-40px;
            top: 110px;
        }
        .title-2{
            left:-40px;
            top: 360px;
        }
        .title-3{
            left:-80px;
            top: 800px;
        }
        .table-content{
            padding: 16px 8px;
            vertical-align: top;
        }
        p {
            margin-top: 2px;
            margin-bottom: 16px;
        }
    </style>
</head>

<body>
<!-- <h1>{{ $data["title"] }}</h1>
    <label class="content">{{ $data["content"] }}</label> -->
<div class="title mb-2"><span>RESIDENTIAL FULL APPRAISAL REPORT</span></div>

<div class="caption">
    <span class="caption_no"> <span class="underline pl-4"></span></span>
    <span class="caption_no"><span class="underline pl-4"></span></span>
</div>

<div class="content-title title-1"></div>
<div class="content-title title-2"></div>
<div class="content-title title-3" style="">EXTRAORDINARY ITEMS ADDENDUM</div>
<table class="content" border="1" width="100%">
    <tr class="border-1">
        <td class="content-title-td" style="">
        </td>
        <td class="table-content" style="height: 130px;width: 100%;">

            <p>EXTRA ORDINARY ASSUMPTIONS AND LIVING CONDITIONS</p>
            <p>
                {{@$comparable_notes->assumptions_addendum}}
            </p>

        </td>
    </tr>
    <tr class="border-1">
        <td class="content-title-td">
        </td>
        <td class="table-content" style="height: 290px;">
            <p>
                HYPOTHETICAL CONDITIONS
            </p>
            <p>
                {{@$comparable_notes->hypothetical_addendum}}
            </p>

        </td>
    </tr>
    <tr class="border-1">
        <td class="content-title-td">
        </td>
        <td class="table-content" style="height: 550px;">
            <p>JURSIDICAL EXCEPTION
            </p>
            <p>{{@$comparable_notes->jursidical_addendum}}
            </p>


        </td>
    </tr>
</table>
<table>
    <tr>
        <td style="width: 340px"><div class="text-left">Page 4 of 10</div></td>
        <td><div class="text-center"></div></td>
        <td style="width: 340px"><div class="text-right"></div></td>
    </tr>
</table>



</body>

</html>
