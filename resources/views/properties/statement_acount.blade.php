<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
    <title>Account Statement - Andre Moore</title>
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
        .main-content  p {
            font-size: 19px;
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
        .table {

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
        }
        .table-striped tbody tr:nth-of-type(odd) {
            background-color: #bfd3e4!important;
        }
        .table td, .table th {
            padding: .75rem;
            vertical-align: top;
            border-top: 1px solid #dee2e6;
        }
        .first-tb td{
            font-size: 19px;
            margin-top: 4px;
            margin-bottom: 4px;
        }
    </style>
</head>

<body>
<div class="title mb-2">
    <h5 style="color:#145388">Statement of Account - {{@$property_data->contact->first_name}} {{@$property_data->contact->last_name}}</h5>
    <h5></h5>
</div>
<div class="caption">
    <hr>
</div>

<div class="main-content" style="margin-bottom: 50px;margin-top: 50px">
    <table  class="table-content">
    <tr>
          {{--<td class="table-content" colspan="8" width="778px">778px--}}

        <td class="table-content" style="width: 368px;font-size:19px">
            <div class="py-1" style="padding: 5px">
                <span class="client_head" style="font-weight: 500">Client  &nbsp; &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp; &nbsp; &nbsp;&nbsp;:</span>
                <span class=" client_name">{{@$property_data->contact->first_name}} {{@$property_data->contact->last_name}}</span>

            </div>
            <div class="py-1" style="padding: 5px">
                <span class="client_head" style="font-weight: 500">Property situate at :</span>
                <span class=" client_attention">{{@$property_data->location}}</span>
            </div>
            {{--<div class="py-1" style="padding: 5px">--}}
                {{--<span class="client_head" style="font-weight: 500">Current Tenant &nbsp; &nbsp;&nbsp;:</span>--}}
                {{--<span class=" client_attention">Apt A - Ralph Watson - $1,100 per month no utilities--}}
{{--Due: 25th of every month.--}}
{{--Start Date: </span>--}}
            {{--</div>--}}
            <div class="py-1" style="padding: 5px">
                <span class="client_head" style="font-weight: 500;">Date &nbsp; &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp; &nbsp;:</span>
                <span class=" client_address"><?php echo date("j F Y");?></span>
            </div>
        </td>
        <td class="table-content" style="width: 368px;font-size:19px;border: 1px dashed;" >
            <div class="py-1 underline" style="padding: 15px">
                <span class="client_head">THIS ACCOUNT IS CURRENTLY :</span>
                <span class=" client_name" style="color: #dc7171!important">
                    @if($transactions_debit==$transactions_credit)
                        BALANCED
                        @else
                    UNBALANCED
                        @endif
                           </span>
            </div>
            <div class="py-1 underline" style="padding: 15px">
                <span class="client_head">SECURITY DEPOSIT ON HAND &nbsp; :</span>
                <span class=" client_attention" style="color: #dc7171!important">{{@number_format(@$first_record->credit)}}</span>
            </div>
            <div class="py-1 underline" style="padding: 15px">
                <span class="client_head">CASH ON HAND FOR OWNER &nbsp;&nbsp; :</span>
                <span class=" client_address" style="color: #dc7171!important"> {{@number_format($transactions_balance-@$first_record->credit)}}</span>
            </div>
            <div class="py-1 " style="padding: 15px">
                <span class="client_head">TOTAL CASH ON HAND &nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;    :</span>
                <span class=" client_address" style="color: #dc7171!important">{{@number_format($transactions_balance)}}</span>
            </div>
        </td>
        </tr>
    </table>

</div>
<table class="table table-borderless table-striped"  width="100%" >
    <thead>
    <tr>
        <th>No</th>
        <th>Date</th>
        <th>Type</th>
        <th>Account</th>
        <th>Notes</th>
        <th>DEBIT(+)</th>
        <th>CREDIT(-)</th>
        <th>BALANCE</th>
        <th>Negative Balance (indicator)</th>

    </tr>
    </thead>
    <tbody>
    @if(isset($transactions))
        @foreach($transactions as $transaction)
            <tr>
                <td><label>{{$transaction->id}}</label></td>
                <td><label>{{date('j F Y',strtotime($transaction->date))}}</label></td>
                <td><label>{{$transaction->related->name}}</label></td>
                <td><label>{{$transaction->account}}</label></td>
                <td><label>{{$transaction->notes}}</label></td>
                <td><label>{{@number_format($transaction->debit)}}</label></td>
                <td><label>{{@number_format($transaction->credit)}}</label></td>
                <td><label style="color:#dc7171 !important;">({{@number_format($transaction->credit - $transaction->debit)}})</label></td>
                <td>
                    @if($transaction->debit==$transaction->credit)
                        <label>BALANCED</label>
                    @else
                        <label>UNBALANCED</label>
                    @endif
                </td>
            </tr>
        @endforeach
         <tr>
            <td colspan="5"><b>TOTAL</b></td>
            <td><b>{{@number_format($transactions_debit)}}</b></td>
            <td><b>{{@number_format($transactions_credit)}}</b></td>
            <td><b>({{@number_format($transactions_balance)}})</b></td>
             <td></td>
        </tr>
    @endif
    </tbody>
</table>
<p class="fw-b pd-t-40"></p>
<div class="title mb-2 pd-t-40"><span></span></div>
<div class="pd-t-40 text-center">
    <span class="pd-t-40">
    </span>
</div>
</body>


</html>
