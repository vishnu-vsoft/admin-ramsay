<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://kit.fontawesome.com/ad6a8911f5.js" crossorigin="anonymous"></script>

    <style>
        * {
            font-family: 'Roboto', sans-serif;
        }

        a {
            text-decoration: none;
        }

        .container {
            /* padding-right: 15px; */
            /* padding-left: 15px; */
            margin-right: 1rem;
            margin-left: 1rem;

        }

        a:hover {
            color: rgb(179, 179, 179);
        }

        .site-header {
            padding: 0 .4em;
            display: flex;
            justify-content: space-between;
            background-color: #1b4925;
            height: 140px;
        }

        .site-identity h1 {
            font-family: 'Roboto', sans-serif;
            font-size: 3em;
            font-weight: 300;
            margin: 1em 0;
            margin-left: 1.5em;
            display: inline-block;
        }

        .site-identity h1 a {
            color: #12265E;
        }

        .site-navigation ul,
        .site-navigation li {
            margin: 0;
            padding: 0;
        }

        .site-navigation li {
            display: inline-block;
            margin: 2.5em 2.5em 1em 1em;
        }

        .detail {
            margin: 1em 0;
            margin-left: 4em;
        }

        .detail i {
            color: #be9d00;
            font-size: 30px;
        }

        .detail img {
            margin-top: 10px;
            /* margin-left: 3em; */
            border-radius: 20px;
        }

        .detail span {
            color: #be9d00;
            font-size: 30px;
            font-weight: 300;
            margin-top: 100px;
            margin-bottom: 10px;
        }

        .row {
            display: flex;
            margin-right: -15px;
            margin-left: -15px;
        }

        .row:after,
        .row:before {
            display: table;
            content: " ";
        }

        .row:after {
            clear: both;
        }

        .col-xs-1,
        .col-sm-1,
        .col-md-1,
        .col-lg-1,
        .col-xs-2,
        .col-sm-2,
        .col-md-2,
        .col-lg-2,
        .col-xs-3,
        .col-sm-3,
        .col-md-3,
        .col-lg-3,
        .col-xs-4,
        .col-sm-4,
        .col-md-4,
        .col-lg-4,
        .col-xs-5,
        .col-sm-5,
        .col-md-5,
        .col-lg-5,
        .col-xs-6,
        .col-sm-6,
        .col-md-6,
        .col-lg-6,
        .col-xs-7,
        .col-sm-7,
        .col-md-7,
        .col-lg-7,
        .col-xs-8,
        .col-sm-8,
        .col-md-8,
        .col-lg-8,
        .col-xs-9,
        .col-sm-9,
        .col-md-9,
        .col-lg-9,
        .col-xs-10,
        .col-sm-10,
        .col-md-10,
        .col-lg-10,
        .col-xs-11,
        .col-sm-11,
        .col-md-11,
        .col-lg-11,
        .col-xs-12,
        .col-sm-12,
        .col-md-12,
        .col-lg-12 {
            position: relative;
            min-height: 1px;
            padding-right: 15px;
            padding-left: 15px;
        }

        .col-md-6 {
            width: 50%;
        }

        .row45 {
            display: flex;
            margin-left: 4em;
            margin-right: 4em;
        }

        .column {
            flex: 50%;
        }


        .column .card1 {
            margin-left: 4em;
            width: 50%;
        }

        .column .card1 table .left {
            color: #12265E;
            font-size: 25px;
        }

        .column .card1 table .right {
            font-size: 25px;
            font-weight: 100;
        }

        .column .card {
            margin-top: 20px;
            background-color: #12265E;
            width: 400px;
            border-bottom-right-radius: 20px;
            border-top-right-radius: 20px;

        }

        .column .card table {
            margin-left: 4em;
            padding: 10px 0;
        }

        .column .card table tr i {
            color: #be9d00;
            font-size: 25px;
            margin-right: 25px;
        }

        .column .card table tr td {
            color: #fff;
            font-size: 25px;
            font-weight: 200;

        }

        vr {
            display: inline-block;
            background-color: #be9d00;
            width: 2px;
            margin: 50px 5px 0px 5px;
            height: 270px;
            vertical-align: top;
        }

        .column span {
            color: #12265E;
            font-size: 30px;
        }

        .column .contents {
            margin-top: 10px;
            margin-left: 25px;
            margin-right: 30px;
            font-weight: 300;
            line-height: 25px;
        }

        /* Create two unequal columns that floats next to each other */
        .columns {
            float: left;
            padding: 10px;
        }

        .left {
            width: 55%;
            margin-left: 4em;
        }

        .right {
            width: 35%;
        }

        .rows {
            display: inline-flex;
        }

        .vertical {
            width: 3px;
            border-color: #be9d00;
            margin-top: 5px;
            height: 200px;
        }

        /* Clear floats after the columns */

        .rows:after {
            content: "";
            display: table;
            clear: both;
        }

        .rows .columns h2 {
            color: #12265E;
            font-size: 30px;
        }

        .rows .columns .map_hr {
            float: left;
            width: 300px;
            height: 1.5px;
            background-color: #be9d00;
            border-color: #be9d00;
            margin-bottom: 5px;
        }

        .rows .columns .pro_hr {
            float: left;
            width: 300px;
            height: 1.5px;
            background-color: #be9d00;
        }

        .details2 {
            margin-top: 25px;
            margin-left: 4em;
        }

        .details2 h2 {
            color: #12265E;
            font-size: 30px;
        }

        .details2 .desc_hr {
            height: 1.5px;
            background-color: #be9d00;
            margin-bottom: 5px;
        }

        .row3 {
            margin-top: 20px;
        }

        .column3 {
            float: left;
            width: 33.33%;
        }


        .row3:after {
            content: "";
            display: table;
            clear: both;
        }

        .row3 .column3 h2 {
            color: #be9d00;
            margin-bottom: 0;
        }

        .row3 .column3 span {
            font-size: 22px;
            font-weight: 200;
        }

        /*********** Footer **********/

        .footer-distributed {
            background-color: rgb(244, 243, 243);
            box-shadow: 0 1px 1px 0 rgba(0, 0, 0, 0.12);
            box-sizing: border-box;
            width: 100%;
            text-align: left;
            font: normal 16px sans-serif;
            padding: 45px 50px;
        }

        .footer-distributed .footer-left p {
            color: #12265E;
            font-size: 14px;
            margin: 0;
        }

        /* Footer links */

        .footer-distributed p.footer-links {
            font-size: 18px;
            /* font-weight: bold; */
            color: #12265E;
            margin: 0 0 10px;
            padding: 0;
            transition: ease .25s;
        }

        .footer-distributed p.footer-links a {
            display: inline-block;
            line-height: 1.8;
            text-decoration: none;
            color: inherit;
            transition: ease .25s;
        }

        .footer-distributed .footer-links a:before {
            content: "·";
            font-size: 20px;
            left: 0;
            color: #12265E;
            display: inline-block;
            padding-right: 5px;
        }

        .footer-distributed .footer-links .link-1:before {
            content: none;
        }

        .footer-distributed .footer-right {
            float: right;
            margin-top: 6px;
            max-width: 340px;
        }

        .footer-distributed .footer-right a {
            display: inline-block;
            width: 35px;
            height: 35px;
            background-color: rgb(244, 243, 243);
            border-radius: 2px;
            font-size: 20px;
            color: #12265E;
            text-align: center;
            line-height: 35px;
            margin-left: 3px;
            transition: all .25s;
        }

        .footer-distributed .footer-right span {
            color: #12265E;
            font-size: 30px;
        }

        .footer-distributed .footer-right i {
            padding-left: 40px;
            color: #be9d00;
            font-size: 25px;
        }

        .footer-distributed .footer-right a:hover {
            transform: scale(1.1);
            -webkit-transform: scale(1.1);
        }

        .footer-distributed p.footer-links a:hover {
            text-decoration: underline;
        }

        @page {
            margin-left: 5px;
            margin-right: 5px;
            margin-top: 3px;
            margin-bottom: 2px;

            @bottom-center {
                content: element(footer);
            }
        }

        @media print {

            html,
            body {
                width: 100%;
                height: auto;
                margin: auto;
                padding: 0;
                zoom: 100%;
            }

            div.divFooter {
                position: fixed;
                bottom: 0;
                width: 100%;
            }

            body {
                -webkit-print-color-adjust: exact;
            }
        }

        .first-page-eval {
            width: 50%;
            margin: 0 auto;
            text-align: center;
        }

        .top-of-page-header {
            background-color: #1b4925;
            height: 140px;
        }

        .top-of-page-header img {
            text-align: right;
            float: right;
            height: 100px;
            margin-top: auto;
            padding-right: 50px;
            padding-top: 15px;
            position: relative;
            top: 11px;
        }

        .top-of-page-header h1 {
            color: white;
            font-size: 50px;
            position: absolute;

        }

        .summery-letter h1 {
            padding-top: 35px;
            padding-left: 50px;
            font-weight: 300;
        }

        ul.top-li li {
            margin-bottom: 15px;
        }

        .top-li,
        data-uni {
            color: #1b4925;
        }


        .top-li li::marker,
        .data-entry {
            color: #bf9c00;
        }

        table {
            padding-bottom: 20px;
            font-family: Roboto;
        }
    </style>

    <style>
        h1 {
            font-family: Roboto;
            font-weight: 100;
        }

        .green-label {
            font-weight: 700 !important;
        }

        p {
            font-family: Roboto;
        }

        h2 {
            font-style: normal;
            font-weight: normal;
            font-size: 9pt;
            font-family: Roboto;
            color: #bf9c00;
        }

        h3 {
            font-family: Roboto;
        }

        label {
            font-style: normal;
            font-weight: bold;
            font-size: 9pt;
            font-family: Roboto;
            color: #1b4925;
        }

        input {
            padding: 5px;
            border-color: light-grey;
        }

        .empty-space {
            padding-top: 20px;
        }

        table {
            padding-bottom: 20px;
            font-family: Roboto;
        }

        #table003 input {
            width: 120px;
        }

        .CellOverride-8,
        .CellOverride-7,
        td.Basic-Table.CellOverride-4,
        td.Basic-Table.CellOverride-3,
        td.Basic-Table.CellOverride-6,
        #table004 td.Basic-Table.CellOverride-5,
        #table002 td.Basic-Table.CellOverride-5,
        td.Basic-Table.CellOverride-1,
        p.Basic-Paragraph.ParaOverride-8,
        Basic-Table.CellOverride-9 {
            background-color: #1b4925;
            color: white;
            padding: 4px;
        }

        label {
            font-weight: 400;
        }

        input[type="text"] {
            width: 70%;
            margin-bottom: 15px;
        }

        .label-only,
        label {
            padding-right: 10px;
            width: 100%;
        }

        .label-only {
            /*font-size:16px;*/
            font-weight: 700 !important;
        }


        .heading-title {
            font-weight: 700;
            font-size: 20px;
            color: #1b4925;
        }

        .top-li,
        data-uni {
            color: #1b4925;
        }


        .top-li li::marker,
        .data-entry {
            color: #bf9c00;
        }


        .first-table label {
            width: 120px;
        }

        .table-labels {
            width: 120px;
        }

        .top-of-page-header {
            background-color: #1b4925;
            height: 140px;
        }

        .top-of-page-header img {
            text-align: right;
            float: right;
            height: 100px;
            margin-top: auto;
            padding-right: 50px;
            padding-top: 15px;
            position: relative;
            top: 11px;
        }

        .top-of-page-header h1 {
            color: white;
            font-size: 50px;
            position: absolute;

        }

        .left,
        .right {
            width: 600px;
            float: left;
        }

        h1 {
            font-size: 25px;
            color: #1b4925;

        }

        body>.img-uploads {

            display: flex;
            flex-wrap: wrap;
        }

        body>.img-uploads>div {
            flex-grow: 1;
            width: 33%;
            height: 100px;
        }


        body>.img-uploads>.head-sections {
            flex-grow: 1;
            width: 45%;
            height: 100px;
        }

        .right-row {
            width: 100px;
        }

        textarea {
            display: flex;
            width: 100%;
            height: 100px;
        }

        h4 {
            font-size: 22px;
            color: #bf9c00;
            font-family: Roboto;
        }

        span {
            font-family: Roboto;
        }

        .first-page-eval {
            width: 50%;
            margin: 0 auto;
            text-align: center;
        }

        input[type="text"],
        input[type="checkout"] {
            font-weight: 400;
        }




        .head-sections h1 {
            font-weight: 300;
            padding-top: 35px;
            padding-left: 50px;
        }

        .first-page-eval img {
            margin-right: 40px;
        }

        .summery-letter h1 {
            padding-top: 35px;
            padding-left: 50px;
            font-weight: 300;
        }

        .clientData {
            margin-top: 50px;
            margin-bottom: 40px;
        }

        ul.top-li li {
            margin-bottom: 15px;
        }

        .basis-val {
            color: #bf9c00;
            font-weight: 500;
            margin-top: 50px;
            border-bottom: 2px solid;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        span.data-uni {
            color: #1b4925;
            font-weight: 800;
        }

        span.data-entry {
            font-weight: bold;
        }

        .MEMBER {
            text-align: right;
            position: relative;
            left: 60px;
        }

        .client-details {
            font-size: 18px;
            font-weight: 500;
            border-bottom: 1px solid;
            padding-bottom: 10px;
            margin-bottom: 35px;
            margin-top: 45px;
            text-transform: uppercase;
        }

        .client-details-tb label {
            font-weight: bold;
        }

        .client-details-tb1 input {
            margin: 0;
            width: 95%;
        }

        .client-details-tb1 label.green-label {
            display: block;
        }

        .client-details-tb1,
        .client-details-tb2 {
            margin-bottom: 20px;
        }

        .client-details-tb1 label.green-label {
            display: block;
            color: #1b4925;
        }

        .client-details-tb2 label.green-label {
            color: #1b4925;
        }

        table.school-info input[type=text] {
            margin-left: 0;
        }

        table.school-info {
            width: 100%;
        }

        table.school-info tr td:nth-child(2) input[type=text] {
            width: 280px;
        }

        table#table001 thead td p,
        table#table002 thead td p,
        table#table003 thead td p,
        table#table004 thead td p {
            margin: 0;
        }

        table#table001 thead td,
        table#table002 thead td,
        table#table003 thead td,
        table#table004 thead td {
            text-align: center;
            padding: 10px;
            background: #1b4925;
        }

        table.table td input[type=text] {
            width: 90%;
        }

        table.table td label {
            font-weight: bold;
        }

        @media only screen and (max-width:991px) {

            .label-only,
            label {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <div class="container">

        <header class="site-header">
            <div class="site-identity">
                <h1 style="color:#bf9c00;">Valuation Report</h1>
            </div>
            <nav class="site-navigation">
                <ul class="nav">
                    <li class="head-sections"><img src="https://ramsay-assets.s3.us-west-2.amazonaws.com/pdf-3.png">
                    </li>
                </ul>
            </nav>
        </header>
        <img src="https://ramsay-assets.s3.us-west-2.amazonaws.com/pdf-banner.png" width="100%" height="680">

        <div class="row">
            <div class="column col-md-6" style="width:50%">
                <h1 style="color:#1b4925;font-size: 36px;">Valuation Report</h1>
                <h1 style="font-weight: 300;"> on the property<br />situated at:</h1><br />


            </div>

            <div class="col-md-6" style="width:50%">
                <h1 style="color:#1b4925; font-weight:400;">
                    <p>
                        @if (@$property->property_apartment_no != '')
                            Apt{{ @$property->property_apartment_no }},<br />
                        @endif
                        @if (@$property->property_street_address != '')
                            {{ @$property->property_street_address }},<br />
                        @endif
                        @if (@$property->property_city != '')
                            {{ @$property->property_city }},
                            @endif @if (@$property->property_parish != '')
                                {{ @$property->property_parish }},<br />
                            @endif
                            @if (@$property->property_county != '')
                                {{ @$property->property_county }}
                            @endif
                    </p>
                </h1>


            </div>


        </div>
        <div class="row">
            <div class="col-md-6">
                <h4>Prepared By:</h4>
                <span>Based on the Company Selected (RPS, RR, GAR)</span>
            </div>
            <div class="col-md-6">
                <h4>On behalf of</h4>
                @if (@$appraise[0]->appraiser_first_name != '' && @$appraise[0]->appraiser_last_name != '')
                    <span>{{ @$appraise[0]->appraiser_first_name }} {{ @$appraise[0]->appraiser_last_name }}
                        @if (@$appraise[0]->appraiser_company_name != '')
                            <span> , {{ @$appraise[0]->appraiser_company_name }}</span>
                        @endif
                    </span>
                @endif
            </div>
        </div>


        <hr / style="color:#bf9c00;float: left;width: 100%;border-top: 2px solid;">

        <div class="first-page-eval">
            <img src="https://ramsay-assets.s3.us-west-2.amazonaws.com/pdf-1.png"> <img
                src="https://ramsay-assets.s3.us-west-2.amazonaws.com/pdf-2.png">
        </div>

        <div class="top-of-page-header" style="page-break-before: always;">
            <div class="summery-letter">
                <h1 id="idletter">Summary Letter</h1>
                <img src="https://ramsay-assets.s3.us-west-2.amazonaws.com/pdf-3.png">
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="clientData">

                    <h1 style="color: #bf9c00; font-weight:400">Date of Valuation :@if (@$valuation->date != '')
                            {{ Carbon\Carbon::parse(@$valuation->date)->format('M d, Y') }}
                        @endif
                    </h1>
                    <h1 style="color: #bf9c00; font-weight:400">
                        @if (@$clients[0]->client_first_name != '')
                            Client Name : {{ @$clients[0]->client_first_name }} {{ @$clients[0]->client_last_name }}
                        @endif
                    </h1>
                    <h1 style="color: #bf9c00; font-weight:400">
                        @if (@$clients[0]->client_address != '')
                            Client Address : {{ @$clients[0]->client_address }}
                        @endif
                    </h1>
                </div>

                <p style="color: #1b4925;font-size: 21px;">Dear Sir/Madam,</p>

                <div class="heading-title">
                    <h1 style="font-weight:600">Re: Valuation Report on Property situated at <span
                            style="color:#bf9c00;">
                            @if (@$property->property_apartment_no != '')
                                Apt {{ @$property->property_apartment_no }},
                                @endif @if (@$property->property_no != '')
                                    Property {{ @$property->property_no }},
                                @endif
                                @if (@$property->property_street_address != '')
                                    {{ @$property->property_street_address }},
                                @endif
                                @if (@$property->property_city)
                                    {{ @$property->property_city }},
                                    @endif @if (@$property->property_parish != '')
                                        {{ @$property->property_parish }},
                                    @endif
                                    @if (@$property->property_county)
                                        {{ @$property->property_county }}
                                    @endif
                        </span> </h1>
                </div>
                @php   echo $valuation->intro_text_pdf2  @endphp

                {{-- <p>Pursuant to your request for an Estimate of the Value for the captioned property, kindly note that I
                have examined same and herewith submit my estimates. The accompanying Report contains the
                results of my investigations. In submitting this Report, I certify as follows: -</p>

            <ul class="top-li">
                <li>That the property described herein has been inspected.</li>
                <li>That I have no interest, present or contemplated, direct or indirect, financial or otherwise in the
                    Subject Property.</li>
                <li>That my employment in making this Appraisal is in no way contingent on the amount of my
                    estimate of value.</li>
                <li>All contingent and limiting conditions are contained herein, imposed by the terms of the assignment
                    or by the undersigned affecting the analyses, opinions and conclusions contained in the Report.</li>
                <li>The Valuation and Report have been prepared in accordance with the International Valuation
                    Standards and the RICS Valuation – Global Standards effective 31 January 2022.</li>
                <li>All conclusions and opinions concerning the real estate that are set forth in the Appraisal Report
                    were prepared by the Appraiser whose signature appears on the Appraisal Report unless indicated
                    as “Review Appraiser”. No change of any item in the Report shall be made by anyone other than the
                    Appraiser, and the Appraiser shall have no responsibility for any such unauthorized change.</li>
                <li>The Statement and facts contained in the Appraisal are true and correct to the best of my
                    knowledge.</li>
                <li>The property was externally and internally inspected on the <span class="data-entry">
                        <inspection date>
                    </span> by <span class="data-entry">
                        <valuer onsite>
                    </span>,
                    who has prepared this valuation report in conjunction with <span class="data-entry">
                        <valuation supervisor>
                    </span> who is qualified
                    and suitably experienced for the purpose of this instruction.</li>
            </ul> --}}

            </div>
        </div>
        <div class="row">
            <div class="col-md-12">

                <h1 class="basis-val"> Basis of Valuation </h1>

                {{-- <p>The basis upon which we usually prepare our Valuations and Reports is set out in the Terms of
                Engagement (Appendix 1). Unless and except where here specifically stated otherwise, this Report
                has been prepared in accordance with these Terms of Engagement.</p>

            <p>We have prepared our valuation on the basis of;</p> --}}
                @php echo $valuation->basis_valuation  @endphp

                <div class="heading-title">i. Market Value (MV)</div>
                <p>Total Valuation for the site at <span>
                        @if (@$property->property_apartment_no != '')
                            Apt {{ @$property->property_apartment_no }},
                            @endif @if (@$property->property_no != '')
                                Property {{ @$property->property_no }},
                            @endif
                            @if (@$property->property_street_address != '')
                                {{ @$property->property_street_address }},
                            @endif
                            @if (@$property->property_city)
                                {{ @$property->property_city }},
                                @endif @if (@$property->property_parish != '')
                                    {{ @$property->property_parish }},
                                @endif
                                @if (@$property->property_county)
                                    {{ @$property->property_county }}
                                @endif
                    </span> as a whole as of <span class="data-uni">effective
                        date of valuation</span> is: - @if (@$valuation->date != '')
                        {{ Carbon\Carbon::parse(@$valuation->date)->format('M d, Y') }}
                    @endif></span>

                <p><span class="data-entry">&lt;Market Value&gt; <(Value text)></span></p>

                <p>In our opinion, a full professional marketing campaign of <span
                        class="data-uni">&lt;exposure&gt;</span>
                    prior to
                    the effective date of the valuation would be realistic to achieve this market value.</p>

                <div class="heading-title">ii. Insurance Reinstatement Value</div>
                <p>We are of the opinion that the current insurance reinstatement value of building structure at:</p>

                <p>
                    <span class="data-entry">
                        @if (@$property->property_apartment_no != '')
                            Apt {{ @$property->property_apartment_no }},
                            @endif @if (@$property->property_no != '')
                                Property {{ @$property->property_no }},
                            @endif
                            @if (@$property->property_street_address != '')
                                {{ @$property->property_street_address }},
                            @endif
                            @if (@$property->property_city)
                                {{ @$property->property_city }},
                                @endif @if (@$property->property_parish != '')
                                    {{ @$property->property_parish }},
                                @endif
                                @if (@$property->property_county)
                                    {{ @$property->property_county }}
                                @endif
                    </span> as at the date of <effective date of valuation>
                        is: @if (@$valuation->date != '')
                            {{ Carbon\Carbon::parse(@$valuation->date)->format('M d, Y') }}
                        @endif
                        <span class="data-uni">&lt;InsuranceValue&gt; <(InsuranceValue text)></span>
                </p>

                <p>Yours faithfully, <br /><span class="heading-title">&lt;Company&gt;</span></p>

            </div>
        </div>
        @php
            $appraiser_sign = DB::table('users')
                ->where('id', @$valuation->appraiser_id)
                ->first();
            $superwiser_sign = DB::table('users')
                ->where('id', @$valuation->supervisor_id)
                ->first();
            // dd(@$valuation);
        @endphp
        <table class="table table-bordered ">

            <tr>
                <td><label><span class="">APPRAISER SIGNATURE:</span></label></td>
                <td>
                    <span>
                        @if ($appraiser_sign != null)
                            <img src="{{ $appraiser_sign->avatar }}" width="50px">
                        @else
                            Locked
                        @endif
                    </span>
                </td>
                <td class=""><label><span class="">SUPERVISOR SIGNATURE:</span></label></td>
                <td> <span>
                        @if ($superwiser_sign != null)
                            <img src="{{ $superwiser_sign->avatar }}" width="50px">
                        @else
                            Locked
                        @endif
                    </span>
                </td>
            </tr>
            <tr>
                <td><label><span class="">NAME: </span></label></td>
                {{-- @if (@$appraise[0]->appraiser_first_name != null) --}}
                <td><input type="text" value="{{ @$appraise[0]->appraiser_first_name }}"></td>
                {{-- @endif --}}
                <td class=""><label><span class="">NAME: </span></label></td>
                {{-- @if (@$supervisor[0]->supervisor_first_name != null) --}}
                <td><input type="text" value="{{ @$supervisor[0]->supervisor_first_name }}"></td>
                {{-- @endif --}}
            </tr>
            <tr>
                <td style="vertical-align: top;"><label><span class="">DESIGNATION </span></label></td>
                <td><input type="text" value="APPRAISER">
                    {{-- <label><span>MEMBER
                    #</span></label><input type="text" readonly id="_idContainer044" name="_idContainer044"> --}}
                </td>
                <td style="vertical-align: top;"><label><span class="">DESIGNATION </span></label></td>
                <td><input type="text" value="SUPERVISOR">
                    {{-- <label><span>MEMBER
                    #</span></label><input type="text" readonly id="_idContainer043" name="_idContainer043"> --}}
                </td>
            </tr>
            <tr>
                <td><label><span class="">DATE SIGNED: </span></label></td>
                <td><input type="text" value="{{ Carbon\Carbon::parse(date('Y-m-d'))->format('M d, Y') }}"></td>
                <td class=""><label><span class="">DATE SIGNED:</span></label></td>
                <td><input type="text" value="{{ Carbon\Carbon::parse(date('Y-m-d'))->format('M d, Y') }}"></td>
            </tr>
            <tr>
                <td class=""><label><span class="">DATE OF INSPECTION: </span></label></td>
                <td><input type="text" value="{{ Carbon\Carbon::parse(date('Y-m-d'))->format('M d, Y') }}">
                </td>
                <td><label><span class="">DATE OF INSPECTION: </span></label></td>
                <td><input type="text" value="{{ Carbon\Carbon::parse(date('Y-m-d'))->format('M d, Y') }}">
                </td>
            </tr>

        </table>
        <p style="font-size: 14px;">“The estimated amount for which a property should exchange on the date of valuation
            between a willing buyer and a willing seller in an
            arm’s-length transaction after proper marketing wherein the parties had each acted knowledgeably, prudently
            and
            without compulsion.”</p>
        <h2 class="client-details">CLIENT DETAILS</h2>
        <div class="row">
            @if (@$clients[0]->client_first_name != null)
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="green-label"> First Name</label>
                         <input type="text" readonly  value="{{ @$clients[0]->client_first_name }}">
                    </div>
                </div>
            @endif
            @if (@$clients[0]->client_last_name != null)
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="green-label">Last Name</label>
                         <input type="text" readonly  value="{{ @$clients[0]->client_last_name }}">
                    </div>
                </div>
            @endif
        </div>

        <div class="client-details-tb2">
            <div class="row">
                @if (@$clients[0]->client_company_name != null)
                    <div class="col-md-5"><label class="green-label" style="padding-right:40px;">Company</label>

                         <input type="text" readonly  id="_idContainer099" name="_idContainer099"
                            value="{{ @$clients[0]->client_company_name }}">
                    </div>
                @endif
                @if (@$clients[0]->client_phone != null)
                    <div class="col-md-4"><label class="green-label">Phone</label>
                         <input type="text" readonly  id="_idContainer100" name="_idContainer100"
                            value="{{ @$clients[0]->client_phone }}">
                    </div>
                @endif
                @if (@$clients[0]->client_email != null)
                    <div class="col-md-3"><label class="green-label">Email </label><input type="text" readonly
                            id="_idContainer101" name="_idContainer101" value="{{ @$clients[0]->client_email }}"">
                    </div>
                @endif
            </div>
        </div>

        <h2 class="client-details">APPRAISER DETAILS</h2>

        <div class="client-details-tb1">
            <div class="row">
                @if (@$clients[0]->appraiser_first_name != null)
                    <div class="col-md-6"><label class="green-label">Appraiser</label>
                         <input type="text" readonly  value="{{ @$appraise[0]->appraiser_first_name }} ">
                    </div>
                @endif
                @if (@$clients[0]->appraiser_last_name != null)
                    <div class="col-md-6">
                        <label class="green-label">&nbsp;</label>
                         <input type="text" readonly  value="{{ @$appraise[0]->appraiser_last_name }} ">
                    </div>
                @endif
            </div>

        </div>
        <div class="client-details-tb2">
            <div class="row">
                @if (@$clients[0]->appraiser_company_name != null)
                    <div class="col-md-5"><label class="green-label" style="padding-right:40px;">Company</label>
                         <input type="text" readonly  value="{{ @$appraise[0]->appraiser_company_name }} ">
                    </div>
                @endif
                @if (@$clients[0]->appraiser_phone != null)
                    <div class="col-md-4"><label class="green-label">Phone</label>
                         <input type="text" readonly  value="{{ @$appraise[0]->appraiser_phone }} ">
                    </div>
                @endif
                @if (@$clients[0]->appraiser_email != null)
                    <div class="col-md-3"><label class="green-label">Email </label>
                         <input type="text" readonly  value="{{ @$appraise[0]->appraiser_email }} ">
                    </div>
                @endif
            </div>
        </div>
        <div class="client-details-tb2">
            <div class="row">
                @if (@$clients[0]->appraiser_address != null)
                    <div class="col-md-4"><label class="green-label" style="padding-right:40px;">Address</label>
                        <textarea id="_idContainer859" name="_idContainer859" rows="4" cols="50"> {{ @$appraise[0]->appraiser_address }} </textarea>
                    </div>
                @endif
                @if (@$clients[0]->appraiser_city != null)
                    <div class="col-md-4"><label class="green-label">City</label><input type="text" readonly
                            id="_idContainer115" name="_idContainer115"
                            value="{{ @$appraise[0]->appraiser_city }} ">
                    </div>
                @endif
                @if (@$clients[0]->appraiser_parish != null)
                    <div class="col-md-4">
                        <div><label class="green-label">Parish </label>
                             <input type="text" readonly  value="{{ @$appraise[0]->appraiser_parish }} ">
                        </div></br />
                @endif
                @if (@$clients[0]->appraiser_country != null)
                    <div><label class="green-label">Country </label><input type="text" readonly id="_idContainer11611"
                            name="_idContainer11611" value="{{ @$appraise[0]->appraiser_country }} "></div>
            </div>
            @endif
        </div>
    </div>

    <h2 class="client-details">SUBJECT PROPERTY DETAILS</h2>

    <div class="client-details-tb1">
        <div class="row">
            <div class="col-md-1"><label class="green-label">Clients</label></div>
            @if (@$clients[0]->applicant_first_name != null)
            <div class="col-md-5"><label class="green-label">First name</label>
                 <input type="text" readonly  value="{{ @$applicant[0]->applicant_first_name }}">
            </div>
            @endif
                @if (@$clients[0]->applicant_last_name != null)
            <div class="col-md-6"><label class="green-label">Last name </label>
                 <input type="text" readonly  value="{{ @$applicant[0]->applicant_last_name }}">
            </div>
            @endif

        </div>

    </div>
    <div class="client-details-tb2">
        <div class="row">
            @if (@$property->property_street_address != '')

            <div class="col-md-4"><label class="green-label" style="padding-right:40px;">Address</label>
                <textarea id="_idContainer8591" name="_idContainer8591" rows="4" cols="50">
@if (@$property->property_apartment_no != '')
Apt-{{ @$property->property_apartment_no }},
@endif
                    @if (@$property->property_street_address != '')
{{ @$property->property_street_address }}
@endif
</textarea>
            </div>
            @endif

            <div class="col-md-4">
                @if (@$property->property_no != '')

                <label class="green-label">Property #</label>
                 <input type="text" readonly  value="{{ @$property->property_no }}""><br /></br />
                       @endif
                @if (@$property->property_city != '')
                <label class="green-label">City #</label><input type="text" readonly id="_idContainer132"
                    name="_idContainer132" value="{{ @$property->property_city }}"">
                         @endif

            </div>
            <div class="col-md-4">
                @if (@$property->property_apartment_no != '')
                <div>
                    <label class="green-label">Apt # </label>
                     <input type="text" readonly  value="{{ @$property->property_apartment_no }}"></div></br />@endif
                    @if (@$property->property_parish != '')
                    <div><label class="green-label">Parish </label>
                         <input type="text" readonly  value="{{ @$property->property_parish }}"></div>
                        @endif
            </div>
        </div>
    </div>
    <div class="client-details-tb2">
        <div class="row">
            @if (@$property->property_latitude != '')

            <div class="col-md-4"><label class="green-label">Latitude</label><br>
                 <input type="text" readonly  value="{{ @$property->property_latitude }}">
            </div>
            @endif

            @if (@$property->property_longitude != '')

            <div class="col-md-4"><label class="green-label">Longitude</label><br>
                 <input type="text" readonly  value="{{ @$property->property_longitude }}">
            </div>
            @endif

            @if (@$property->property_county != '')
            <div class="col-md-4"><label class="green-label">Country </label> <br>
                 <input type="text" readonly  value="{{ @$property->property_county }}"></div>
                    @endif

        </div>

    </div>
    @if (@$property->caveat_property_title != '')
    <div class="client-details-tb2">
        <div class="row">
            <div class="col-md-12"><label class="green-label">Is there a caveat on the property title:</label>
                 <input type="text" readonly  id="_idContainer140" name="_idContainer140"
                    value="{{ @$property->caveat_property_title }}">
            </div>

        </div>

    </div>
    @endif
    @if (@$property->purpose_of_appraisal != '')
    <div class="client-details-tb2">
        <div class="row">
            <div class="col-md-12"><label class="green-label">Purpose of Appraisal:</label><br>
                @if (isset($features_subgrp))
                    @foreach ($features_subgrp as $subgrp)
                        @if ($subgrp->option_name == 'Purpose of Appraisel' && $subgrp->type == 'checkbox')
                            @php
                                $selected = '';
                            @endphp
                            @if (@$property->purpose_of_appraisal != '')
                                @for ($i = 0; $i < count(@$property->purpose_of_appraisal); $i++)
                                    @php
                                        if (@$property->purpose_of_appraisal[$i]->id == $subgrp->id) {
                                            $selected = 'checked';
                                            break;
                                        }
                                    @endphp
                                @endfor
                            @endif
                            <span>
                                <label><input type="checkbox" {{ $selected }}>
                                    <span class="check-item"> {{ $subgrp->name }} </span>
                            </span></label><br>
                        @endif
                    @endforeach
                @endif
                @php
                    $others_value = '';
                @endphp
                @if (@$property->purpose_of_appraisal != '')
                    @for ($i = 0; $i < count(@$property->purpose_of_appraisal); $i++)
                        @php
                            if (@$property->purpose_of_appraisal[$i]->Others != '') {
                                $others_value = @$property->purpose_of_appraisal[$i]->Others;
                                break;
                            }
                        @endphp
                    @endfor
                @endif
            </div>

        </div>

    </div>
    @endif

    @if (@$others_value != '')
        <div class="client-details-tb2">
            <div class="row">
                <div class="col-md-12"><label class="green-label">If others, explain:</label>
                    <textarea id="_idContainer8941" name="_idContainer8941" rows="4" cols="50">{{ @$others_value }}</textarea>
                </div>

            </div>

        </div>
    @endif
    <div class="client-details-tb2">
        <div class="row">
            @if (@$land->land_tax_plot_implied_bidg_value != '')
                <div class="col-md-4"><label class="green-label">Land Tax Ref #:</label><span>
                         <input type="text" readonly  id="_idContainer140" name="_idContainer140"
                            value="{{ @$land->land_tax_plot_implied_bidg_value }}">
                    </span></div>
            @endif
            @if (@$land->land_tax_plot_site_value != '')
                <div class="col-md-4"><label class="green-label">Site Value:</label><span>
                         <input type="text" readonly  id="_idContainer140" name="_idContainer140"
                            value="{{ @$land->land_tax_plot_site_value }}">
                    </span></div>
            @endif
            @if (@$land->land_tax_plot_improved_value != '')
                <div class="col-md-4"><label class="green-label">Improved Value: </label><span>
                         <input type="text" readonly  id="_idContainer140" name="_idContainer140"
                            value="{{ @$land->land_tax_plot_improved_value }}">
                    </span></div>
            @endif
        </div>

    </div>
    <div class="client-details-tb2">
        <div class="row">
            @if (@$land->and_tax_plot_annual_land_tax != '')
                <div class="col-md-4"><label class="green-label">Tax Assessed:</label>
                     <input type="text" readonly  id="_idContainer140" name="_idContainer140"
                        value="{{ @$land->and_tax_plot_annual_land_tax }}">
                    <span></span>
                </div>
            @endif
            @if (@$land->land_tax_plot_financial_year != '')
                <div class="col-md-4"><label class="green-label">Financial Year:</label>
                     <input type="text" readonly  id="_idContainer140" name="_idContainer140"
                        value="{{ @$land->land_tax_plot_financial_year }}">
                    <span></span>
                </div>
            @endif

        </div>

    </div>
    @if (@$property->property_right_appraisel != '')

    <label class="green-label">Property Right Appraisal:</label><br>
    @if (isset($features_subgrp))
        @foreach ($features_subgrp as $subgrp)
            @if ($subgrp->option_name == 'Property Right Appraisal' && $subgrp->type == 'checkbox')
                @php
                    $selected = '';
                @endphp
                @if (@$property->property_right_appraisel != '')
                    @for ($i = 0; $i < count(@$property->property_right_appraisel); $i++)
                        @php
                            if (@$property->property_right_appraisel[$i]->id == $subgrp->id) {
                                $selected = 'checked';
                                break;
                            }
                        @endphp
                    @endfor
                @endif
                <span>
                    <label><input type="checkbox" {{ $selected }}>
                        <span class="check-item">{{ $subgrp->name }}</span></label><br>
            @endif
        @endforeach
    @endif
    <div class="empty-space"></div>
    @endif
    @if (@$property->intended_use_of_appraisal != '')
    <label class="green-label">Intended use of Appraisals</label><br>
    @if (isset($features_subgrp))
        @foreach ($features_subgrp as $subgrp)
            @if ($subgrp->option_name == 'Intended use of Appraisal' && $subgrp->type == 'checkbox')
                @php
                    $selected = '';
                @endphp
                @if (@$property->intended_use_of_appraisal != '')
                    @for ($i = 0; $i < count(@$property->intended_use_of_appraisal); $i++)
                        @php
                            if (@$property->intended_use_of_appraisal[$i]->id == $subgrp->id) {
                                $selected = 'checked';
                                break;
                            }
                        @endphp
                    @endfor
                @endif
                <span>
                    <label> <input type="checkbox" {{ $selected }}>
                        <span class="check-item">{{ $subgrp->name }}</span>
                </span> </label><br>
            @endif
        @endforeach
    @endif

    <div class="empty-space"></div>
    @endif
    @php
        $intended_others_value = '';
    @endphp
    @if (@$property->intended_use_of_appraisal != '')
        @for ($i = 0; $i < count(@$property->intended_use_of_appraisal); $i++)
            @php
                if (@$property->intended_use_of_appraisal[$i]->Other != '') {
                    $intended_others_value = @$property->intended_use_of_appraisal[$i]->Other;
                    break;
                }
            @endphp
        @endfor
    @endif
    @if (@$intended_others_value != '')
        <label class="green-label">Intended Users </label><span>
            <textarea id="_idContainer8941" name="_idContainer8941" rows="4" cols="50">{{ @$intended_others_value }}</textarea>
        </span></br>
    @endif
    <div class="empty-space"></div>
    @if (@$property->appraisel_market_value != '')
    <label class="green-label">This Appraisal Report Represents the market value:</label><br>
    @if (isset($features_subgrp))
        @foreach ($features_subgrp as $requested_by)
            @if (
                $requested_by->option_name == 'This Appraisal Report Represents the market value' &&
                    $requested_by->type == 'checkbox')
                @php
                    $selected = '';
                @endphp
                @if (@$property->appraisel_market_value != '')
                    @for ($i = 0; $i < count(@$property->appraisel_market_value); $i++)
                        @php
                            if (@$property->appraisel_market_value[$i]->id == $requested_by->id) {
                                $selected = 'checked';
                                break;
                            }
                        @endphp
                    @endfor
                @endif
                <label><span>
                        <input type="checkbox" value="{{ $requested_by->id }}" {{ $selected }}>
                        <span class="check-item">{{ $requested_by->name }}</span>
                    </span></label><br>
            @endif
        @endforeach
    @endif
    <div class="empty-space"></div>
@endif

@if (@$property->requested_by->id != '')
    <label class="green-label">Requested By:</label><br>
    @if (isset($features_subgrp))
        @foreach ($features_subgrp as $requested_by)
            @if ($requested_by->option_name == 'Requested By' && $requested_by->type == 'checkbox')
                <span>
                    <input type="checkbox" value="{{ $requested_by->id }}"
                        @if (@$property->requested_by->id == $requested_by->id) checked @endif>
                    <span class="check-item">{{ $requested_by->name }}</span>
                </span><br>
            @endif
        @endforeach
    @endif
    <div class="empty-space"></div>
    @endif
    @if (@$property->requested_by->clients_above != '')
        <label class="green-label">If Others, explain:</label>
        <textarea id="_idContainer191" name="_idContainer191" rows="4" cols="50">{{ @$property->requested_by->clients_above }}</textarea></br>
    @endif
    <div class="empty-space"></div>

    @if (@$property->subject_of_interest != "")
    <h2>Is the Subject a Fractional Interest, Physical Segment or Partial Holding? (if yes,Comments Required)</h2>
    <label> <input type="checkbox" @if (@$property->subject_of_interest == 'yes') checked @endif>
        ` Yes </label><br>
    <label>
        <input type="checkbox" @if (@$property->subject_of_interest == 'no') checked @endif>
        No
    </label></br>
    <div class="empty-space"></div>
    @endif
    @if ($valuation->comment_improvements != '')
        <label class="green-label">Comments</label>
        <textarea id="_idContainer85931" name="_idContainer85931" rows="4" cols="50">{{ $valuation->comment_improvements }}</textarea></br>
    @endif
    <div class="empty-space"></div>
    <div class="row">
        @if ($valuation->existing_use != '')
            <div class="col-md-6">
                <label class="green-label">Existing Use</label>
                <span class="input-text">
                    @if (isset($category))
                        @foreach ($category as $cat)
                            @if (@$valuation->existing_use == $cat->id)
                                 <input type="text" readonly  value="{{ $cat->name }}">
                            @endif
                        @endforeach
                    @endif
                </span>

                </br></br>
            </div>
        @endif
        @if ($valuation->occupied_by != '')
            <div class="col-md-6"> <label class="green-label">Occupied By </label>
                 <input type="text" readonly  id="_idContainer210" value="{{ $valuation->occupied_by }}">
                </br>
            </div>
        @endif
    </div>
    <div class="empty-space"></div>

    @if (@$property->highest_and_best_use_property != '')
    <label class="green-label">Highest and best use of subject property</label><br>
    <label>
        @if (isset($features_subgrp))
            @foreach ($features_subgrp as $subject_property_use)
                @if (
                    $subject_property_use->option_name == 'Highest and best use of subject property' &&
                        $subject_property_use->type == 'checkbox')
                    @php
                        $selected = '';
                    @endphp
                    @if (@$property->highest_and_best_use_property != '')
                        @for ($i = 0; $i < count(@$property->highest_and_best_use_property); $i++)
                            @php
                                if (@$property->highest_and_best_use_property[$i]->id == $subject_property_use->id) {
                                    $selected = 'checked';
                                    break;
                                }
                            @endphp
                        @endfor
                    @endif
                    <span>
                        <input type="checkbox" {{ $selected }}>
                        <span class="check-item"> {{ $subject_property_use->name }} </span>
                    </span>
                @endif
            @endforeach
        @endif

        @php
           $highest_and_best_use_property_value = '';
      @endphp

        @if (@$property->highest_and_best_use_property != null)
            @for ($i = 0; $i < count(@$property->highest_and_best_use_property); $i++)
                @php
                    if (@$property->highest_and_best_use_property[$i]->Others != null) {
                        $highest_and_best_use_property_value = @$property->highest_and_best_use_property[$i]->Others;
                    }
                @endphp
            @endfor
        @endif
    {{-- @if($highest_and_best_use_property_value) --}}
        <label class="green-label">If Other, explain:</label>
        <textarea id="_idContainer250" name="_idContainer250" rows="4" cols="50">{{ $highest_and_best_use_property_value ?? '_' }}</textarea></br>
        <div class="empty-space"></div>
    @endif

    <h2 class="client-details">NEIGHBOURHOOD</h2>

    @if (@$neighbourhood->nature_of_district != '')
    <label class="label-only">Nature of District</label><br>
    <label>
        @if (isset($features_subgrp))
            @php $k=0; @endphp
            @foreach ($features_subgrp as $subgrp)
                @if ($subgrp->option_name == 'Nature of District' && $subgrp->type == 'checkbox')
                    @php
                        $selected = '';
                    @endphp
                    @if (@$neighbourhood->nature_of_district != '')
                        @for ($i = 0; $i < count(@$neighbourhood->nature_of_district); $i++)
                            @php
                                if (@$neighbourhood->nature_of_district[$i]->id == $subgrp->id) {
                                    $selected = 'checked';
                                    break;
                                }
                            @endphp
                        @endfor
                    @endif
                    @php $k++ @endphp
                    <span class="d-inline-block neighbour_content1_{{ $k }}">
                        <input type="checkbox" {{ $selected }}>
                        <span class="check-item"> {{ $subgrp->name }} </span>
                    </span><br>
                @endif
            @endforeach
        @endif
        @php
            $nature_of_district_value = '';
        @endphp
        @if (@$neighbourhood->nature_of_district != '')
            @for ($i = 0; $i < count(@$neighbourhood->nature_of_district); $i++)
                @php
                    if (@$neighbourhood->nature_of_district[$i]->Other != '') {
                        $nature_of_district_value = @$neighbourhood->nature_of_district[$i]->Other;
                        break;
                    }
                @endphp
            @endfor
        @endif
    </label>
    <div class="empty-space"></div>
    @endif
    @if (@$nature_of_district_value != '')
        <label class="label-only">If Other, explain:</label>
        <textarea id="_idContainer276" name="_idContainer276" rows="4" cols="50">{{ @$nature_of_district_value }}</textarea></br>
        <div class="empty-space"></div>
    @endif

    @if (@$neighbourhood->trend_of_district != '')
    <label class="label-only">Trend of District</label><br>
    <div class="row">
        <div class="col-md-3">
            @if (isset($features_subgrp))
                @php $k=0; @endphp
                @foreach ($features_subgrp as $subgrp)
                    @if ($subgrp->option_name == 'Trend of District' && $subgrp->type == 'checkbox')
                        @php
                            $selected = '';
                        @endphp
                            @for ($i = 0; $i < count(@$neighbourhood->trend_of_district); $i++)
                                @php
                                    if (@$neighbourhood->trend_of_district[$i]->id == $subgrp->id) {
                                        $selected = 'checked';
                                        break;
                                    }
                                @endphp
                            @endfor
                        {{-- @endif --}}
                        @php $k++ @endphp
                        <span class="d-inline-block neighbour_content1_{{ $k }}">
                            <input type="checkbox" {{ $selected }}>
                            <span class="check-item"> {{ $subgrp->name }} </span>
                        </span><br>
                    @endif
                @endforeach
            @endif
            @endif
            @php
                $trend_of_district_value = '';
            @endphp
            @if (@$neighbourhood->trend_of_district != '')
                @for ($i = 0; $i < count(@$neighbourhood->trend_of_district); $i++)
                    @php
                        if (@$neighbourhood->trend_of_district[$i]->Other != '') {
                            $trend_of_district_value = @$neighbourhood->trend_of_district[$i]->Other;
                            break;
                        }
                    @endphp
                @endfor
            @endif
        </div>
    </div>
    <div class="empty-space"></div>
    @if (@$trend_of_district_value != '')
        <label class="label-only">If Other, explain:</label>
        <textarea id="_idContainer298" name="_idContainer298" rows="4" cols="50">{{ @$trend_of_district_value }}</textarea></br>
        <div class="empty-space"></div>
    @endif

    @if (@$neighbourhood->built_up != '')
    <label class="label-only">Built Up</label><br>
    <label>
        @if (isset($features_subgrp))
            @php $k=0; @endphp
            @foreach ($features_subgrp as $built_up)
                @if ($built_up->option_name == 'Built Up' && $built_up->type == 'checkbox')
                    @php
                        $selected = '';
                    @endphp
                        @for ($i = 0; $i < count(@$neighbourhood->built_up); $i++)
                            @php
                                if (@$neighbourhood->built_up[$i]->id == $built_up->id) {
                                    $selected = 'checked';
                                    break;
                                }
                            @endphp
                        @endfor
                    {{-- @endif --}}
                    @php $k++ @endphp
                    <span class="d-inline-block neighbour_content1_{{ $k }}">
                        <input type="checkbox" {{ $selected }}>
                        <span class="check-item"> {{ $built_up->name }} </span>
                    </span><br>
                @endif
            @endforeach
        @endif
    </label>
    <div class="empty-space"></div>
        @endif
        @php
            $built_up_value = '';
        @endphp
        @if (@$neighbourhood->built_up != '')
            @for ($i = 0; $i < count(@$neighbourhood->built_up); $i++)
                @php
                    if (@$neighbourhood->built_up[$i]->Other != '') {
                        $built_up_value = @$neighbourhood->built_up[$i]->Other;
                        break;
                    }
                @endphp
            @endfor
        @endif

    @if (@$built_up_value != '')
        <label class="label-only">If Other, explain:</label>
        <textarea id="_idContainer323" name="_idContainer323" rows="4" cols="50">{{ @$built_up_value }}</textarea></br>
        <div class="empty-space"></div>
    @endif

    @if (@$neighbourhood->land_use_change != '')
    <label class="label-only">Land Use Change</label><br>
    <label>
        @if (isset($features_subgrp))
            @php $k=0; @endphp
            @foreach ($features_subgrp as $land_use_change)
                @if ($land_use_change->option_name == 'Land Use Change' && $land_use_change->type == 'checkbox')
                    @php
                        $selected = '';
                    @endphp
                        @for ($i = 0; $i < count(@$neighbourhood->land_use_change); $i++)
                            @php
                                if (@$neighbourhood->land_use_change[$i]->id == $land_use_change->id) {
                                    $selected = 'checked';
                                    break;
                                }
                            @endphp
                        @endfor
                    {{-- @endif --}}
                    @php $k++ @endphp
                    <span class="d-inline-block neighbour_content1_{{ $k }}">
                        <input type="checkbox" {{ $selected }}>
                        <span class="check-item"> {{ $land_use_change->name }} </span>
                    </span><br>
                @endif
            @endforeach
        @endif
    </label>
    <div class="empty-space"></div>
@endif

@if (@$neighbourhood->present_land_of_use_1family != '' || @$neighbourhood->present_land_of_use_2family != '' || @$neighbourhood->present_land_of_use_multifamily != '')
    <label class="label-only">Present Land Use%</label><br>
    <label><input type="checkbox" id="_idContainer328" name="_idContainer328" value="_idContainer328"
            @if (@$neighbourhood->present_land_of_use_1family != '') checked @endif> 1 Family
    </label><br>
    <label><input type="checkbox" id="_idContainer355" name="_idContainer355" value="_idContainer355"
            @if (@$neighbourhood->present_land_of_use_2family != '') checked @endif> 2-4 Family
    </label><br>
    <label><input type="checkbox" id="_idContainer382" name="_idContainer382" value="_idContainer382"
            @if (@$neighbourhood->present_land_of_use_multifamily != '') checked @endif> Multifamily
    </label><br>
    <label><input type="checkbox" id="_idContainer406" name="_idContainer406" value="_idContainer406"> N/A
    </label>
    <div class="empty-space"></div>
@endif

@if (@$neighbourhood->confirmity_age != '')
    <label class="label-only">Age</label><br>
    <label>
        @if (isset($features_subgrp))
            @php $k=0; @endphp
            @foreach ($features_subgrp as $age)
                @if ($age->option_name == 'Age' && $age->type == 'checkbox')
                    @php
                        $selected = '';
                    @endphp
                        @for ($i = 0; $i < count(@$neighbourhood->confirmity_age); $i++)
                            @php
                                if (@$neighbourhood->confirmity_age[$i]->id == $age->id) {
                                    $selected = 'checked';
                                    break;
                                }
                            @endphp
                        @endfor
                    {{-- @endif --}}
                    @php $k++ @endphp
                    <span class="d-inline-block neighbour_content1_{{ $k }}">
                        <input type="checkbox" {{ $selected }}>
                        <span class="check-item"> {{ $age->name }} </span>
                    </span><bR>
                @endif
            @endforeach
        @endif
    </label>
    <div class="empty-space"></div>
        @endif
        @php
            $confirmity_age_value = '';
        @endphp
        @if (@$neighbourhood->confirmity_age != '')
            @for ($i = 0; $i < count(@$neighbourhood->confirmity_age); $i++)
                @php
                    if (@$neighbourhood->confirmity_age[$i]->Other != '') {
                        $confirmity_age_value = @$neighbourhood->confirmity_age[$i]->Other;
                        break;
                    }
                @endphp
            @endfor
        @endif

    @if (@$confirmity_age_value != "")
        <label class="label-only">If Other, explain:</label>
        <textarea id="_idContainer667" name="_idContainer667" rows="4" cols="50">{{ @$confirmity_age_value }}</textarea></br>
        <div class="empty-space"></div>
    @endif

    @if (@$neighbourhood->confirmity_condition != '')
    <label class="label-only">Condition</label><br>
    <label>
        @if (isset($features_subgrp))
            @php $k=0; @endphp
            @foreach ($features_subgrp as $condition)
                @if ($condition->option_name == 'Confirmity Condition' && $condition->type == 'checkbox')
                    @php
                        $selected = '';
                    @endphp
                        @for ($i = 0; $i < count(@$neighbourhood->confirmity_condition); $i++)
                            @php
                                if (@$neighbourhood->confirmity_condition[$i]->id == $condition->id) {
                                    $selected = 'checked';
                                    break;
                                }
                            @endphp
                        @endfor
                    {{-- @endif --}}
                    @php $k++ @endphp
                    <span class="d-inline-block neighbour_content1_{{ $k }}">
                        <input type="checkbox" {{ $selected }}>
                        <span class="check-item"> {{ $condition->name }} </span>
                    </span><br>
                @endif
            @endforeach
        @endif
    </label>
    <div class="empty-space"></div>
        @endif
        @php
            $confirmity_condition_value = '';
        @endphp
        @if (@$neighbourhood->confirmity_condition != '')
            @for ($i = 0; $i < count(@$neighbourhood->confirmity_condition); $i++)
                @php
                    if (@$neighbourhood->confirmity_condition[$i]->Other != '') {
                        $confirmity_condition_value = @$neighbourhood->confirmity_condition[$i]->Other;
                        break;
                    }
                @endphp
            @endfor
        @endif

    @if ($confirmity_condition_value != '')
        <label class="label-only">If Other, explain:</label>
        <textarea rows="4" cols="50">{{ $confirmity_condition_value }}</textarea></br>
        <div class="empty-space"></div>
    @endif

    @if (@$neighbourhood->confirmity_size != '')
    <label class="label-only">Size</label><br>
    <label>
        @if (isset($features_subgrp))
            @php $k=0; @endphp
            @foreach ($features_subgrp as $size)
                @if ($size->option_name == 'Size' && $size->type == 'checkbox')
                    @php
                        $selected = '';
                    @endphp
                        @for ($i = 0; $i < count(@$neighbourhood->confirmity_size); $i++)
                            @php
                                if (@$neighbourhood->confirmity_size[$i]->id == $size->id) {
                                    $selected = 'checked';
                                    break;
                                }
                            @endphp
                        @endfor
                    {{-- @endif --}}
                    @php $k++ @endphp
                    <span class="d-inline-block neighbour_content1_{{ $k }}">
                        <input type="checkbox" {{ $selected }}>
                        <span class="check-item"> {{ $size->name }} </span>
                    </span><br>
                @endif
            @endforeach
        @endif
        @endif


        @php
            $confirmity_size_value = '';
        @endphp
        @if (@$neighbourhood->confirmity_size != '')
            @for ($i = 0; $i < count(@$neighbourhood->confirmity_size); $i++)
                @php
                    if (@$neighbourhood->confirmity_size[$i]->Other != '') {
                        $confirmity_size_value = @$neighbourhood->confirmity_size[$i]->Other;
                        break;
                    }
                @endphp
            @endfor
        </label>

            <div class="empty-space"></div>

        @endif
    @if (@$confirmity_size_value != '')
        <label class="label-only">If Other, explain:</label>
        <textarea id="_idContainer341" name="_idContainer341" rows="4" cols="50">{{ @$confirmity_size_value }}</textarea></br>
        <div class="empty-space"></div>
    @endif

    @if (@$neighbourhood->predominant_occupancy != '')
    <label class="label-only">Predominant Occupancy</label><br>
    <label>
        @if (isset($features_subgrp))
            @foreach ($features_subgrp as $predominant_occupancy)
                @if ($predominant_occupancy->option_name == 'Predominant Occupancy' && $predominant_occupancy->type == 'checkbox')
                    @php
                        $selected = '';
                    @endphp
                        @for ($i = 0; $i < count(@$neighbourhood->predominant_occupancy); $i++)
                            @php
                                if (@$neighbourhood->predominant_occupancy[$i]->id == $predominant_occupancy->id) {
                                    $selected = 'checked';
                                    break;
                                }
                            @endphp
                        @endfor
                    {{-- @endif --}}
                    <span>
                        <input type="checkbox" {{ $selected }}>
                        <span class="check-item"> {{ $predominant_occupancy->name }} </span>
                    </span><br>
                @endif
            @endforeach
        @endif
    </label></br>        @endif

    @php
        $predominant_occupancy_value = '';
    @endphp
    @if (@$neighbourhood->predominant_occupancy != '')
        @for ($i = 0; $i < count(@$neighbourhood->predominant_occupancy); $i++)
            @php
                if (@$neighbourhood->predominant_occupancy[$i]->Other != '') {
                    $predominant_occupancy_value = @$neighbourhood->predominant_occupancy[$i]->Other;
                    break;
                }
            @endphp
        @endfor
    @endif
    <div class="empty-space"></div>
    @if (@$predominant_occupancy_value != '')
        <label class="label-only">If Other, explain:</label>
        <textarea id="_idContainer335" name="_idContainer335" rows="4" cols="50">{{ @$predominant_occupancy_value }}</textarea></br>
        <div class="empty-space"></div>
    @endif
    <h2 class="client-details">NEIGHBOURHOOD</h2>

    {{-- @php dd(@$neighbourhood);@endphp --}}
    <div class="client-details-tb2">
        <div class="row">
            @if(@$neighbourhood->property_age_range_from != "" || @$neighbourhood->property_age_range_to != "")
            <div class="col-md-6">
                <label class="label-only">Age Range of Properties</label></br>
                <div class="empty-space"></div>
                @if(@$neighbourhood->property_age_range_from != "")
                <label>From years</label><input type="text" readonly
                    value="{{ @$neighbourhood->property_age_range_from }}"></br></br>
                    @endif
                    @if(@$neighbourhood->property_age_range_to != "")
                <label>To Years</label><input type="text" readonly value="{{ @$neighbourhood->property_age_range_to }}"
                    name="_idContainer445"></br></br>
                    @endif
            </div>
       @endif
       @if(@$neighbourhood->property_price_rage_from != "" || @$neighbourhood->property_price_rage_to != "")
            <div class="col-md-6">
                <label class="label-only">Price Range of Properties</label></br>
                <div class="empty-space"></div>
                <label>From years</label><input type="text" readonly
                    value="{{ @$neighbourhood->property_price_rage_from }}" name="_idContainer496"></br></br>
                <label>To Years</label><input type="text" readonly value="{{ @$neighbourhood->property_price_rage_to }}"
                    name="_idContainer494"></br></br>
            </div>
            @endif
        </div>
    </div>

@if(@$neighbourhood->adverser_influences != "")
    <label class="label-only">Adverser Influences</label>
    <label> <input type="checkbox" @if (@$neighbourhood->adverser_influences == 'yes') checked @endif>
        ` Yes </label><br>
    <label>
        <input type="checkbox" @if (@$neighbourhood->adverser_influences == 'no') checked @endif>
        No
    </label>
    <div class="empty-space"></div>
@endif
    <table class="table">
        <tr>
            <th><label class="label-only">Distance To</label></th>
            <th><label class="label-only">School Name</label></th>
            <th><label class="label-only">Unit</label></th>
        </tr>
        <tr>
            <td><label>Primary/Elementary School</label></td>
            <td><label><input type="text" readonly value="{{ @$neighbourhood->distance_to->primary_school->value }}"
                        name="_idContainer212"></label></td>
            <td><label><input type="text" readonly value="{{ @$neighbourhood->distance_to->primary_school->unit }}"
                        name="_idContainer232"></label></td>
        </tr>
        <tr>
            <td><label>Secondary School</label></td>
            <td><label><input type="text" readonly value="{{ @$neighbourhood->distance_to->secondary_school->value }}"
                        name="_idContainer213"></label></td>
            <td><label><input type="text" readonly value="{{ @$neighbourhood->distance_to->secondary_school->unit }}"
                        name="_idContainer220"></label></td>
        </tr>
        <tr>
            <td><label>Public Transportation</label></td>
            <td><label><input type="text" readonly
                        value="{{ @$neighbourhood->distance_to->public_transportation->value }}"
                        name="_idContainer464"></label></td>
            <td><label><input type="text" readonly value="{{ @$neighbourhood->distance_to->public_transportation->unit }}"
                        name="_idContainer465"></label></td>
        <tr>
        <tr>
            <td><label>Shopping Facilities</label></td>
            <td><label><input type="text" readonly value="{{ @$neighbourhood->distance_to->shopping_facilities->value }}"
                        name="_idContainer221"></label></td>
            <td><label><input type="text" readonly value="{{ @$neighbourhood->distance_to->shopping_facilities->unit }}"
                        name="_idContainer466"></label></td>
        </tr>
    </table></br>
    <div class="empty-space"></div>

    @if (@$neighbourhood->market_overview_supply != '')

    <label class="label-only">Market Overview Supply</label><br>
    <label>
        @if (isset($features_subgrp))
            @foreach ($features_subgrp as $market_overview_supply)
                @if ($market_overview_supply->option_name == 'Market Overview Supply' && $market_overview_supply->type == 'checkbox')
                    @php
                        $selected = '';
                    @endphp
                        @for ($i = 0; $i < count(@$neighbourhood->market_overview_supply); $i++)
                            @php
                                if (@$neighbourhood->market_overview_supply[$i]->id == $market_overview_supply->id) {
                                    $selected = 'checked';
                                    break;
                                }
                            @endphp
                        @endfor
                    {{-- @endif --}}
                    <span>
                        <input type="checkbox" {{ $selected }}>
                        <span class="check-item"> {{ $market_overview_supply->name }} </span><br>
                    </span>
                @endif
            @endforeach
        @endif
    </label>
    <div class="empty-space"></div>
    @endif
    @if ($valuation->comment_neighbourhood != '')
        <label class="label-only">Comments on Neighbourhood:</label>
        <textarea id="_idContainer6201" name="_idContainer6201" rows="4" cols="50">{{ $valuation->comment_neighbourhood }}</textarea></br>
        <div class="empty-space"></div>
    @endif
    @if (@$neighbourhood->neighbourhood_rating != '')
        <div class="row">
            <div class="col-md-12">
                <label class="label-only">Neighbourhood Rating</label>
                 <input type="text" readonly  value="{{ @$neighbourhood->neighbourhood_rating }}"></br>
            </div>
        </div>
        <div class="empty-space"></div>
    @endif


    <label class="label-only">Land/Site</label></br>
    <div class="empty-space"></div>
    @if (@$land->land_site != '')
        @for ($i = 0; $i < count(@$land->land_site); $i++)
            <div class="row">
                <div class="col-md-4">
                    <input type="text" readonly class="form-control land_gross"
                        value="{{ @$land->land_site[$i]->land_area_gross }}">
                </div>
                <div class="col-md-4">
                    <input type="text" readonly class="form-control road_reserve"
                        value="{{ @$land->land_site[$i]->land_area_unit }}">


                </div>
                <div class="col-md-4">
                    <input type="text" readonly class="form-control road_reserve"
                        value="{{ @$land->land_site[$i]->road_reserve }}">

                </div>
                <div class="col-md-4">
                     <input type="text" readonly  class="form-control land_area_net number"
                        value="{{ @$land->land_site[$i]->land_area_net }}">
                </div>

            </div>
        @endfor
    @endif

    {{-- @php dd(@$land);@endphp --}}

    <h2 class="client-details">SITE</h2>

    @if (@$land->land_data_source != '')

    <label class="label-only">Land Data Source</label><br>
    <label>
        @if (isset($features_subgrp))
            @foreach ($features_subgrp as $land_data_source)
                @if ($land_data_source->option_name == 'Land Data Source' && $land_data_source->type == 'checkbox')
                    @php
                        $selected = '';
                    @endphp
                        @for ($i = 0; $i < count(@$land->land_data_source); $i++)
                            @php
                                if (@$land->land_data_source[$i]->id == $land_data_source->id) {
                                    $selected = 'checked';
                                    break;
                                }
                            @endphp
                        @endfor
                    {{-- @endif --}}
                    <span>
                        <input type="checkbox" {{ $selected }}>
                        <span class="check-item"> {{ @$land_data_source->name }} </span><br>
                    </span>
                @endif
            @endforeach
        @endif
    </label>
    <div class="empty-space"></div>
        @endif

        @php
            $land_data_source = '';
        @endphp
        @if (@$land->land_data_source != '')
            @for ($i = 0; $i < count(@$land->land_data_source); $i++)
                @php
                    if (@$land->land_data_source[$i]->Other != '') {
                        $land_data_source = @$land->land_data_source[$i]->Other;
                        break;
                    }
                @endphp
            @endfor
        @endif

    @if (@$land_data_source != '')
        <label class="label-only">If Other, explain:</label>
        <textarea id="_idContainer341" name="_idContainer341" rows="4" cols="50">{{ @$land_data_source }}</textarea></br>
        <div class="empty-space"></div>
    @endif

    @if (@$land->typography != '')
    <label class="label-only">Typography</label><br>
    <label>
        @if (isset($features_subgrp))
            @foreach ($features_subgrp as $typography)
                @if (
                    $typography->option_name == 'Topography' &&
                        $typography->type == 'checkbox' &&
                        $typography->multiselect_integer == 0)
                    @php
                        $selected = '';
                    @endphp
                        @for ($i = 0; $i < count(@$land->typography); $i++)
                            @php
                                if (@$land->typography[$i]->id == $typography->id) {
                                    $selected = 'checked';
                                    break;
                                }
                            @endphp
                        @endfor
                    {{-- @endif --}}
                    <span>
                        <input type="checkbox" {{ $selected }}>
                        <span class="check-item"> {{ $typography->name }} </span><br>
                    </span>
                @endif
            @endforeach
        @endif
    </label>
    </br>
    <div class="empty-space"></div>
    @endif

    @if (@$land->easements != '')
    <label class="label-only">Easements</label><br>
    <label>
        @if (isset($features_subgrp))
            @foreach ($features_subgrp as $easement)
                @if ($easement->option_name == 'Easements' && $easement->type == 'checkbox')
                    @php
                        $selected = '';
                    @endphp
                    @if (@$land->easements != '')
                        @for ($i = 0; $i < count(@$land->easements); $i++)
                            @php
                                if (@$land->easements[$i]->id == $easement->id) {
                                    $selected = 'checked';
                                    break;
                                }
                            @endphp
                        @endfor
                    @endif
                    <span>
                        <input type="checkbox" {{ $selected }}>
                        <span class="check-item"> {{ $easement->name }} </span><br>
                    </span>
                @endif
            @endforeach
        @endif
    </label></br>
    <div class="empty-space"></div>
    @endif

        @php
            $easements_others_value = '';
        @endphp
        @if (@$land->easements != '')
            @for ($i = 0; $i < count(@$land->easements); $i++)
                @php
                    if (@$land->easements[$i]->Other != '') {
                        $easements_others_value = @$land->easements[$i]->Other;
                        break;
                    }
                @endphp
            @endfor
        @endif

    @if (@$easements_others_value != '')
        <label class="label-only">If Other, explain:</label>
        <textarea id="_idContainer576" name="_idContainer576" rows="4" cols="50">{{ empty(@$easements_others_value) ? '_' : @$easements_others_value }}</textarea></br>
        <div class="empty-space"></div>
    @endif

    @if (@$land->improvement_type != '')
    <label class="label-only">Improvement Type</label><br>
    <label>
        @if (isset($features_subgrp))
            @foreach ($features_subgrp as $type)
                @if ($type->option_name == 'Improvement Type' && $type->type == 'checkbox')
                    @php
                        $selected = '';
                    @endphp
                    {{-- @if (@$land->improvement_type != '') --}}
                        @for ($i = 0; $i < count(@$land->improvement_type); $i++)
                            @php
                                if (@$land->improvement_type[$i]->id == $type->id) {
                                    $selected = 'checked';
                                    break;
                                }
                            @endphp
                        @endfor
                    {{-- @endif --}}
                    <span>
                        <input type="checkbox" {{ $selected }}>
                        <span class="check-item"> {{ $type->name }} </span><br>
                    </span>
                @endif
            @endforeach
        @endif
    </label>
    </br>
    <div class="empty-space"></div>
    @endif

    @if (@$land->zoning != '')

    <label class="label-only">Zoning</label><br>
    <label>
        @if (isset($features_subgrp))
            @foreach ($features_subgrp as $zoning)
                @if ($zoning->option_name == 'Zoning' && $zoning->type == 'checkbox')
                    @php
                        $selected = '';
                    @endphp
                        @for ($i = 0; $i < count(@$land->zoning); $i++)
                            @php
                                if (@$land->zoning[$i]->id == $zoning->id) {
                                    $selected = 'checked';
                                    break;
                                }
                            @endphp
                        @endfor
                    {{-- @endif --}}
                    <span>
                        <input type="checkbox" {{ $selected }}>
                        <span class="check-item"> {{ $zoning->name }} </span>
                    </span><br>
                @endif
            @endforeach
        @endif
    </label></br>
    <div class="empty-space"></div>
    @endif

    @if(@$zoning->current_zoning != "")

    <label class="label-only">Does Existing use confirm to current zoning?</label>
    <label><input type="checkbox" id="_idContainer557" name="_idContainer557" value="_idContainer557"
            @if (@$zoning->current_zoning == 'yes') checked @endif> Yes
    </label>
    <label><input type="checkbox" id="_idContainer560" name="_idContainer560" value="_idContainer560"
            @if (@$zoning->current_zoning == 'no') checked @endif> No
    </label></br>
    <div class="empty-space"></div>
@endif

    <div class="row">
        @if (@$land->configuration != '' || @$land->zoning_compliance != '')
            <div class="col-md-6">
                <label class="label-only">Configuration </label><input type="text" readonly
                    value="{{ @$land->configuration ?? '_' }}" name="_idContainer568">
                <div class="empty-space"></div>
            </div>
            <div class="col-md-6">
                <label class="label-only">Zoning Compliance</label><input type="text" readonly
                    value="{{ @$land->zoning_compliance ?? '_' }}" name="_idContainer566"></br>
                <div class="empty-space"></div>
            </div>
        @endif
    </div>

    @if (@$land->utilities != '')

    <label class="label-only">Utilities</label></br>

    <div class="row">
        <div class="col-md-4">
            <label>
                @if (isset($utilities))
                    @for ($j = 0; $j < 5; $j++)
                        @php
                            $selected = '';
                        @endphp
                            @for ($i = 0; $i < count(@$land->utilities); $i++)
                                @php
                                    if (@$land->utilities[$i]->id == $utilities[$j]->id) {
                                        $selected = 'checked';
                                        break;
                                    }
                                @endphp
                            @endfor
                        {{-- @endif --}}
                        <span class="d-inline-block site_content2_{{ $j + 1 }}">
                            <input type="checkbox" {{ $selected }}>
                            <span class="check-item"> {{ $utilities[$j]->name }} </span>
                        </span><br>
                    @endfor
                @endif
            </label>
        </div>


        @php $other_select = ''; @endphp
        <div class="col-md-4">
            <label>
                @if (isset($utilities))
                    @for ($j = 5; $j < count($utilities); $j++)
                        @php
                            $selected = '';
                        @endphp
                        @if (@$land->utilities != '')
                            @for ($i = 0; $i < count(@$land->utilities); $i++)
                                @php
                                    if (@$land->utilities[$i]->id == $utilities[$j]->id) {
                                        $selected = 'checked';
                                        break;
                                    }
                                @endphp
                            @endfor
                        @endif
                        @if ($utilities[$j]->name != 'Other')
                            <span class="d-inline-block site_content2_{{ $j - 4 }}">
                                <input type="checkbox" {{ $selected }}>
                                <span class="check-item"> {{ $utilities[$j]->name }} </span>
                            </span><br>
                        @else
                            @php $other_select = $selected; @endphp
                        @endif
                    @endfor
                @endif
            </label>
        </div>
        @endif
        @if (@$land->utilities != '')
            @for ($i = 0; $i < count(@$land->utilities); $i++)
                @if (@$land->utilities[$i]->Other != '')
                    <div class="col-md-4">
                        <label>
                            <span class="site_head2"></span>
                            <span class="d-inline-block">
                                <input type="checkbox" {{ $other_select }}>
                                <span class="check-item"> Other </span>
                            </span>
                            <label class="label-only">If Other, explain:</label>
                            <textarea id="_idContainer594" name="_idContainer594" rows="4" cols="50">{{ @$land->utilities[$i]->Other }}</textarea></br>
                    </div>
                @break;
            @endif
        @endfor
    @endif
    </label>
</div>
<div class="empty-space"></div>

@if (@$land->features != '')

<label class="label-only">Features</label></br>

<div class="row">
    <div class="col-md-3">
        <label>
            @if (isset($features))
                @for ($k = 0; $k < 5; $k++)
                    @php
                        $selected = '';
                    @endphp
                        @for ($i = 0; $i < count(@$land->features); $i++)
                            @php
                                if (@$land->features[$i]->id == $features[$k]->id) {
                                    $selected = 'checked';
                                    break;
                                }
                            @endphp
                        @endfor
                    {{-- @endif --}}
                    <label>
                        <span class="d-inline-block site_content2_{{ $k + 1 }}">
                            <input type="checkbox" {{ $selected }}>
                            <span class="check-item">{{ $features[$k]->name }}</span>
                        </span><br> </label>
                @endfor
            @endif
        </label>
    </div>
    <div class="check-row">
        @if (isset($features))
            @for ($k = 4; $k < count($features); $k++)
                @php
                    $selected = '';
                @endphp
                @if (@$land->features != '')
                    @for ($i = 0; $i < count(@$land->features); $i++)
                        @php
                            if (@$land->features[$i]->id == $features[$k]->id) {
                                $selected = 'checked';
                                break;
                            }
                        @endphp
                    @endfor
                @endif
                @if ($features[$k]->name == 'Other')
                    <label>
                        <span class="d-inline-block">
                            <input type="checkbox" {{ $selected }}>
                            <span class="check-item">{{ $features[$k]->name }}</span>
                        </span><br> </label>
                @else
                    <label>
                        <span class="d-inline-block site_content2_{{ $k - 3 }}">
                            <input type="checkbox" {{ $selected }}>
                            <span class="check-item">{{ $features[$k]->name }}</span>
                        </span><br>
                    </label>
                @endif
            @endfor
        @endif

        @php
            $features_others_value = '';
        @endphp
        @if (@$land->features != '')
            @for ($i = 0; $i < count(@$land->features); $i++)
                @php
                    if (@$land->features[$i]->Other != '') {
                        $features_others_value = @$land->features[$i]->Other;
                        break;
                    }
                @endphp
            @endfor
        @endif

        </label>
    </div>
</div>
</br>
<div class="empty-space"></div>
@endif

@if (@$features_others_value != '')
    <label class="label-only">If Other, explain:</label>
    <textarea id="_idContainer611" name="_idContainer611" rows="4" cols="50">{{ empty(@$features_others_value) ? '_' : @$features_others_value }}</textarea></br>
    <div class="empty-space"></div>
@endif

@if(@$improvements->electrical->id != "")
<label class="label-only">Electrical</label></br>

@if (isset($features_subgrp))
    @foreach ($features_subgrp as $electrical)
        @if ($electrical->option_name == 'Valuations Electrical' && $electrical->type == 'checkbox')
            <div class="form-check form-check-inline col-md-12">
                <input class="form-check-input" type="checkbox" id="electrical_fuses{{ $electrical->name }}"
                    name="electrical" value="{{ $electrical->id }}"
                    @if (@$improvements->electrical->id == $electrical->id) checked @endif>
                <label class="form-check-label"
                    for="electrical_fuses{{ $electrical->name }}">{{ $electrical->name }}</label>
            </div>
        @endif
    @endforeach
    <div class="empty-space"></div>
@endif
    <label class="label-only" for="name">@lang('amps')</label>
     <input type="text" readonly  class="form-control" name="electrical_amps" id="electrical_amps"
        value="{{ @$improvements->electrical->amps }}">
@endif
<div class="empty-space"></div>
@if (@$improvements->electrical->comments != '')
    <label class="label-only">If Other, explain:</label>
    <textarea id="_idContainer620" name="_idContainer620" rows="4" cols="50">{{ @$improvements->electrical->comments ?? '_' }}</textarea></br>
    <div class="empty-space"></div>
@endif

@if(@$land->driveaway != null)

<label class="label-only">Driveway</label></br>

<div class="row">
    <div class="col-md-3">
        <label>
            @if (isset($features_subgrp))
                @php $feature_counter = 0; @endphp
                @for ($k = 0; $k < count($features_subgrp); $k++)
                    @if (
                        $features_subgrp[$k]->option_name == 'Driveway' &&
                            $features_subgrp[$k]->type == 'checkbox' &&
                            $features_subgrp[$k]->multiselect_integer == 1)
                        @php
                            $selected = '';
                        @endphp
                        @if (@$land->driveaway != '')
                            @for ($i = 0; $i < count(@$land->driveaway); $i++)
                                @php
                                    if (@$land->driveaway[$i]->id == $features_subgrp[$k]->id) {
                                        $selected = 'checked';
                                        break;
                                    }
                                @endphp
                            @endfor
                        @endif
                        <span class="d-inline-block site_content2_{{ $feature_counter + 1 }}">
                            <input type="checkbox" {{ $selected }}>
                            <span class="check-item"> {{ $features_subgrp[$k]->name }} </span><br>
                        </span>
                        @php $feature_counter++; @endphp
                        @if ($feature_counter == 5)
    </div>
    <div class="check-row">
        <label>
            @php $feature_counter = 0; @endphp
            @endif
            @endif
            @endfor
            @endif
            @endif

            @php
                $driveway_others_value = '';
            @endphp
            @if (@$land->driveaway != '')
                @for ($i = 0; $i < count(@$land->driveaway); $i++)
                    @php
                        if (@$land->driveaway[$i]->Other != '') {
                            $driveway_others_value = @$land->driveaway[$i]->Other;
                            break;
                        }
                    @endphp
                @endfor
            @endif
            <span class="underline site_driveway vertical-bottom"
                style="margin-left: 8px">{{ empty(@$land->driveaway[$i]->Other) ? '' : @$land->driveaway[$i]->Other }}</span>
        </label>
    </div>

</div></br>
<div class="empty-space"></div>
@if ($driveway_others_value != '')
    <label class="label-only">If Other, explain:</label>
    <textarea id="_idContainer693"rows="4" cols="50">{{  $driveway_others_value }}</textarea></br>
    <div class="empty-space"></div>
@endif

@if (@$land->surface != '')
<label class="label-only">Surface</label><br>
<div class="row">
    <div class="col-md-3">
        <label>
            @if (isset($features_subgrp))
                @php $feature_counter = 0; @endphp
                @foreach ($features_subgrp as $surface)
                    @if ($surface->option_name == 'Surface' && $surface->type == 'checkbox' && $surface->multiselect_integer == 1)
                        @php
                            $selected = '';
                        @endphp
                        {{-- @if (@$land->surface != '') --}}
                            @for ($i = 0; $i < count(@$land->surface); $i++)
                                @php
                                    if (@$land->surface[$i]->id == $surface->id) {
                                        $selected = 'checked';
                                        break;
                                    }
                                @endphp
                            @endfor
                        {{-- @endif --}}
                        <span class="d-inline-block site_content2_{{ $feature_counter + 1 }}">
                            <input type="checkbox" {{ $selected }}>
                            <span class="check-item"> {{ $surface->name }} </span><br>
                        </span>
                        @php $feature_counter++; @endphp
                        @if ($feature_counter == 5)
    </div>
    <div class="check-row">
        <label>
            @php $feature_counter = 0; @endphp
            @endif
            @endif
            @endforeach
            @endif
            @php
                $surface_others_value = '';
            @endphp
            @if (@$land->surface != '')
                @for ($i = 0; $i < count(@$land->surface); $i++)
                    @php
                        if (@$land->surface[$i]->Other != '') {
                            $surface_others_value = @$land->surface[$i]->Other;
                            break;
                        }
                    @endphp
                @endfor
            @endif
        </label>
    </div>
</div>
</br>
<div class="empty-space"></div>
@endif
@if (@$surface_others_value != '')
    <label class="label-only">If Other, explain:</label>
    <textarea id="_idContainer910" name="_idContainer910" rows="4" cols="50">{{ empty(@$surface_others_value) ? '_' : @$surface_others_value }}</textarea></br>
    <div class="empty-space"></div>
@endif

@if (@$land->parking != '')

<label class="label-only">Parking</label><br>
<div class="row">
    <div class="col-md-3">
        <label>
            @if (isset($features_subgrp))
                @php $k = 0; @endphp
                @foreach ($features_subgrp as $parking)
                    @if ($parking->option_name == 'Valuations Parking' && $parking->type == 'checkbox' && $parking->multiselect_integer == 0)
                        @php
                            $selected = '';
                        @endphp
                            @for ($i = 0; $i < count(@$land->parking); $i++)
                                @php
                                    if (@$land->parking[$i]->id == $parking->id) {
                                        $selected = 'checked';
                                        break;
                                    }
                                @endphp
                            @endfor
                        {{-- @endif --}}
                        @php $k++; @endphp
                        <span class="d-inline-block site_content3_{{ $k }}">
                            <input type="checkbox" {{ $selected }}>
                            <span class="check-item"> {{ $parking->name }} </span><br>
                        </span>
                    @endif
                @endforeach
            @endif
            @php
                $parking_others_value = '';
            @endphp
            @if (@$land->parking != '')
                @for ($i = 0; $i < count(@$land->parking); $i++)
                    @php
                        if (@$land->parking[$i]->Other != '') {
                            $parking_others_value = @$land->parking[$i]->Other;
                            break;
                        }
                    @endphp
                @endfor
            @endif
        </label>
    </div>
</div></br>
<div class="empty-space"></div>@endif
@if (@$parking_others_value != '')
    <label class="label-only">If Other, explain:</label>
    <textarea id="_idContainer745" name="_idContainer745" rows="4" cols="50">{{ @$parking_others_value ?? '_' }}</textarea></br>
    <div class="empty-space"></div>
@endif

@if (@$land->landscaping != '')
<label class="label-only">Landscaping</label><br>
<div class="row">
    <div class="col-md-6">
        <label>
            @if (isset($features_subgrp))
                @php $k=0; @endphp
                @foreach ($features_subgrp as $landscape)
                    @if ($landscape->option_name == 'Landscaping' && $landscape->type == 'checkbox' && $landscape->multiselect_integer == 0)
                        @php
                            $selected = '';
                        @endphp
                            @for ($i = 0; $i < count(@$land->landscaping); $i++)
                                @php
                                    if (@$land->landscaping[$i]->id == $landscape->id) {
                                        $selected = 'checked';
                                        break;
                                    }
                                @endphp
                            @endfor
                        {{-- @endif --}}
                        @php $k++; @endphp
                        <span class="d-inline-block site_content3_{{ $k }}">
                            <input type="checkbox" {{ $selected }}>
                            <span class="check-item"> {{ $landscape->name }} </span><br>
                        </span>
                    @endif
                @endforeach
            @endif
        </label>
    </div>
</div></br>
<div class="empty-space"></div>
@endif
@php
    $landscaping_comments_value = '';
@endphp
@if (@$land->landscaping != '')

    @for ($i = 0; $i < count(@$land->landscaping); $i++)
        @php

            if (@$land->landscaping[$i]->Other != '') {
                $landscaping_comments_value = @$land->landscaping[$i]->Other;
                break;
            }
        @endphp
    @endfor
@endif
@if (@$landscaping_comments_value != '')
    <div class="form-group col-md-4">
        <label for="landscaping_comments">@lang('Comments')</label>
        <textarea class="form-control" name="landscaping_comments" id="landscaping_comments" placeholder="">{{ @$landscaping_comments_value }}</textarea>
    </div>
    <div class="empty-space"></div>
@endif

@if (@$land->curb_appeal != '')
<label class="label-only">Curb Appeal</label><br>
<label>
    @if (isset($features_subgrp))
        @php $k=0; @endphp
        @foreach ($features_subgrp as $curb_appeal)
            @if (
                $curb_appeal->option_name == 'Curb Appeal' &&
                    $curb_appeal->type == 'checkbox' &&
                    $curb_appeal->multiselect_integer == 0)
                @php
                    $selected = '';
                @endphp
                {{-- @if (@$land->curb_appeal != '') --}}
                    @for ($i = 0; $i < count(@$land->curb_appeal); $i++)
                        @php
                            if (@$land->curb_appeal[$i]->id == $curb_appeal->id) {
                                $selected = 'checked';
                                break;
                            }
                        @endphp
                    @endfor
                {{-- @endif --}}
                @php $k++; @endphp
                <span class="d-inline-block site_content3_{{ $k }}">
                    <input type="checkbox" {{ $selected }}>
                    <span class="check-item"> {{ $curb_appeal->name }} </span><br>
                </span>
            @endif
        @endforeach
    @endif

</label></br>
<div class="empty-space"></div>
@endif
<div class="row">
    @if (@$valuation->environmental_matters != '')
        <div class="col-md-6">
            <label class="label-only">Enviromental Matters</label>
            <textarea id="_idContainer7191" name="_idContainer7191" rows="4" cols="50">{{ @$valuation->environmental_matters }}</textarea>

        </div>
    @endif
    @if (@$valuation->hazardous_materials != '')
        <div class="col-md-6">
            <label class="label-only">Contamination & Hazardous Materials</label>
            <textarea id="_idContainer2191" name="_idContainer2191" rows="4" cols="50">{{ @$valuation->hazardous_materials }}
            </textarea>
        </div>
    @endif
    @if (@$valuation->src_of_info != '')
        <div class="col-md-6">
            <label class="label-only">Source of Information</label>
             <input type="text" readonly  id="_idContainer2032" value="{{ @$valuation->src_of_info }}"
                name="_idContainer2032"></br>
        </div>
    @endif
</div>
</br>
<div class="empty-space"></div>

{{-- <label class="label-only">Comments</label><textarea id="_idContainer818" name="_idContainer818" rows="4"
        cols="50"></textarea></br>
    <div class="empty-space"></div> --}}


<h2 class="client-details">IMPROVEMENTS</h2>

@if (@$improvements->construction_complete != '')
    <label class="label-only">Construction Complete</label>
    <label><input type="radio" @if (@$improvements->construction_complete == 'yes') checked @endif> Yes </label>
    <label><input type="radio" @if (@$improvements->construction_complete == 'no') checked @endif> No
    </label></br>
    <div class="empty-space"></div>
@endif
{{-- @php dd(@$improvements);@endphp --}}
<div class="row">
    {{-- <div class="col-md-5">
        <label class="label-only">Percentage Completed</label><input type="text" readonly value="_"
            name="_idContainer449">
        %
    </div> --}}
    @if (@$improvements->heldback_recommended != '')

    <div class="col-md-4">
        <label class="label-only">Holdback Recommended</label><br>
        <label><input type="checkbox" @if (@$improvements->heldback_recommended == 'yes') checked @endif>
            Yes </label><br>
        <label><input type="checkbox" @if (@$improvements->heldback_recommended == 'no') checked @endif>
            No </label>

    </div>
    @endif
    <div class="col-md-3">
        {{--  <input type="text" readonly  value="_"> % --}}
    </div>
</div>



</br>
<div class="empty-space"></div>

<div class="row">
    @if (@$improvements->estimate_year_built != '')
        <div class="col-md-6">

            <label class="label-only">Estimate Age of
                Subject(YearBuilt)</label><input type="text" readonly
                value="{{ @$improvements->estimate_year_built }}">
        </div>
    @endif
    @if (@$improvements->effective_age != '')
        <div class="col-md-6">
            <label class="label-only">Estimate Age</label><input type="text" readonly
                value="{{ @$improvements->effective_age }}"></br>
        </div>
    @endif
</div>
<div class="empty-space"></div>
@if (@$improvements->remaining_economic_life)
    <label class="label-only">Remaining
        Economic Life</label>
     <input type="text" readonly  value="{{ @$improvements->remaining_economic_life }}"></br>
    <div class="empty-space"></div>
@endif
<div class="row">
        @if (isset($features_subgrp))
            @foreach ($features_subgrp as $property_type)
                @if ($property_type->option_name == 'Property Type' && $property_type->type == 'selectbox')
                    @if (@$improvements->property_type->id == $property_type->id)
                    <div class="col-md-6">
                    <label class="label-only">Property Type</label>
                         <input type="text" readonly  value="{{ @$property_type->name }}">
                    </div>
                    @endif
                @endif
            @endforeach
        @endif
        @if (isset($features_subgrp))
            @foreach ($features_subgrp as $building_type)
                @if (
                    $building_type->option_name == 'Building Type' &&
                        $building_type->type == 'selectbox' &&
                        $building_type->multiselect_integer == 0)
                    @if (@$improvements->building_type->id == $building_type->id)
                    <div class="col-md-6">
                    <label class="label-only">Building Type</label>
                         <input type="text" readonly  value="{{ @$building_type->name }}">
                    </div>
                    @endif
                @endif
            @endforeach
        @endif
</div>
<div class="empty-space"></div>
<div class="row">
        @if (isset($features_subgrp))
            @foreach ($features_subgrp as $design_style)
                @if (
                    $design_style->option_name == 'Design Style' &&
                        $design_style->type == 'selectbox' &&
                        $design_style->multiselect_integer == 0)
                    @if (@$improvements->design_style->id == $design_style->id)
                    <div class="col-md-6">
                    <label class="label-only">Design Style</label>
                         <input type="text" readonly  value="{{ @$design_style->name }}">
                    </div>
                    @endif
                @endif
            @endforeach
        @endif
    </div>
    @if (@$improvements->construction_complete != '')
        <div class="col-md-6">
            <label class="label-only">Construction</label>
             <input type="text" readonly  value="{{ @$improvements->construction_complete }}">
        </div>
    @endif
</div></br>
<div class="empty-space"></div>

<div class="row">
        @if (isset($features_subgrp))
            @foreach ($features_subgrp as $basement_type)
                @if ($basement_type->option_name == 'Basement Type' && $basement_type->type == 'selectbox')
                    @if (@$improvements->basement_type->id == $basement_type->id)
                    <div class="col-md-6">
                        <label class="label-only">Basement Type</label>
                         <input type="text" readonly  value="{{ @$basement_type->name }}">
                    </div>
                    @endif
                @endif
            @endforeach
        @endif

        @if (isset($features_subgrp))
            @foreach ($features_subgrp as $basement_type)
                @if ($basement_type->option_name == 'Basement Area' && $basement_type->type == 'selectbox')
                    @if (@$improvements->basement_area->id == $basement_type->id)
                    <div class="col-md-6">
                        <label class="label-only">Basement Area</label>
                         <input type="text" readonly  value=" {{ $basement_type->name }}">
                    </div>
                    @endif
                @endif
            @endforeach
        @endif
</div>
<div class="empty-space"></div>

@if (@$improvements->windows != '')

<label class="label-only">Windows</label><br>

<label>
    @if (isset($features_subgrp))
        @php $k=0; @endphp
        @foreach ($features_subgrp as $windows)
            @if ($windows->option_name == 'Windows')
                @php
                    $selected = '';
                @endphp
                    @for ($i = 0; $i < count(@$improvements->windows); $i++)
                        @php
                            // dd(@$improvements->windows[$i]->id,$windows->id);

                            if (@$improvements->windows[$i]->id == $windows->id) {
                                $selected = 'checked';
                                break;
                            }
                        @endphp
                    @endfor
                {{-- @endif --}}
                @php $k++; @endphp
                <span class="d-inline-block site_content3_{{ $k }}">
                    <input type="checkbox" {{ $selected }}>
                    <span class="check-item"> {{ $windows->name }} </span><br>
                </span>
            @endif
        @endforeach
    @endif

</label></br>
<div class="empty-space"></div>
@endif
{{-- <label class="label-only">Comments</label><textarea id="_idContainer839" name="_idContainer839" rows="4"
        cols="50"></textarea></br>
    <div class="empty-space"></div> --}}
@if (@$improvements->roofing_condition->condition != "")
<label class="label-only">Roofing</label>
<label><input type="checkbox" @if (@$improvements->roofing_condition->condition == 'good') checked @endif> Good
</label>
<label><input type="checkbox" @if (@$improvements->roofing_condition->condition == 'average') checked @endif> Average
</label>
<label><input type="checkbox" @if (@$improvements->roofing_condition->condition == 'fair') checked @endif> Fair
</label>
<label><input type="checkbox" @if (@$improvements->roofing_condition->condition == 'poor') checked @endif> Poor
</label>
<label><input type="checkbox" @if (@$improvements->roofing_condition->condition == 'n/a') checked @endif> N/A
</label></br>
<div class="empty-space"></div>
@endif

@if (@$improvements->exterior_finish->condition != "")

<label class="label-only">Exterior Finish</label>
<label><input type="checkbox" @if (@$improvements->exterior_finish->condition == 'good') checked @endif> Good
</label>
<label><input type="checkbox" @if (@$improvements->exterior_finish->condition == 'average') checked @endif> Average
</label>
<label><input type="checkbox" @if (@$improvements->exterior_finish->condition == 'fair') checked @endif> Fair
</label>
<label><input type="checkbox" @if (@$improvements->exterior_finish->condition == 'poor') checked @endif> Poor
</label>
<label><input type="checkbox" @if (@$improvements->exterior_finish->condition == 'n/a') checked @endif> N/A
</label></br>
<div class="empty-space"></div>
{{-- <label class="label-only">Comments</label><textarea id="_idContainer914" name="_idContainer914" rows="4"
        cols="50">_</textarea></br>
    <div class="empty-space"></div> --}}
@endif

@if (@$improvements->electrical->id != "")
<label class="label-only">Electrical</label>
<label>
    @foreach ($features_subgrp as $electrical)
        @if ($electrical->option_name == 'Valuations Electrical' && $electrical->type == 'checkbox')
            <span><input type="checkbox" value="{{ $electrical->id }}"
                    @if (@$improvements->electrical->id == $electrical->id) checked @endif>{{ $electrical->name }}</span>
        @endif
    @endforeach
</label></br>
<div class="empty-space"></div>
@endif

@if (@$improvements->electrical->amps != "")

<label>Amps</label><input type="text" readonly value="{{ @$improvements->electrical->amps ?? '_' }}"></br>
<div class="empty-space"></div>
@endif

@if (@$improvements->foundation_walls != '')

<label class="label-only">Foundation Walls</label><br>
<div class="row">
    <div class="col-md-3">
        <label>
            @if (isset($foundation_walls))
                @for ($s = 0; $s < 3; $s++)
                    @php
                        $checked = '';
                    @endphp
                        @for ($i = 0; $i < count(@$improvements->foundation_walls); $i++)
                            @php
                                if (@$improvements->foundation_walls[$i]->id == $foundation_walls[$s]->id) {
                                    $checked = 'checked';
                                    break;
                                }
                            @endphp
                        @endfor
                    {{-- @endif --}}
                    <span><input type="checkbox"
                            {{ $checked }}>{{ $foundation_walls[$s]->name }}</span><br>
                @endfor
            @endif
        </label>
    </div>
    <div class="col-md-3">
        <label>
            @if (isset($foundation_walls))
                @for ($s = 3; $s < 6; $s++)
                    @php
                        $checked = '';
                    @endphp
                    @if (@$improvements->foundation_walls != '')
                        @for ($i = 0; $i < count(@$improvements->foundation_walls); $i++)
                            @php
                                if (@$improvements->foundation_walls[$i]->id == $foundation_walls[$s]->id) {
                                    $checked = 'checked';
                                    break;
                                }
                            @endphp
                        @endfor
                    @endif
                    <span><input type="checkbox"
                            {{ $checked }}>{{ $foundation_walls[$s]->name }}</span><br>
                @endfor
            @endif
        </label>
    </div>
    <div class="col-md-3">
        <label>
            @if (isset($foundation_walls))
                @for ($s = 6; $s < count($foundation_walls); $s++)
                    @php
                        $checked = '';
                    @endphp
                    @if (@$improvements->foundation_walls != '')
                        @for ($i = 0; $i < count(@$improvements->foundation_walls); $i++)
                            @php
                                if (@$improvements->foundation_walls[$i]->id == $foundation_walls[$s]->id) {
                                    $checked = 'checked';
                                    break;
                                }
                            @endphp
                        @endfor
                    @endif
                    <span><input type="checkbox"
                            {{ $checked }}>{{ $foundation_walls[$s]->name }}</span><br>
                @endfor
            @endif
            @php
                $foundation_walls_others_value = '';
            @endphp
            @if (@$improvements->foundation_walls != '')
                @for ($i = 0; $i < count(@$improvements->foundation_walls); $i++)
                    @php
                        if (@$improvements->foundation_walls[$i]->Other != '') {
                            $foundation_walls_others_value = @$improvements->foundation_walls[$i]->Other;
                            break;
                        }
                    @endphp
                @endfor
            @endif
        </label>
    </div>
</div></br>
<div class="empty-space"></div>
@endif

@if (@$foundation_walls_others_value != '')
    <label class="label-only">If Other, explain:</label>
    <textarea id="_idContainer1019" name="_idContainer1019" rows="4" cols="50">{{ @$foundation_walls_others_value }}</textarea></br>
    <div class="empty-space"></div>
@endif

@if (@$improvements->plumbing_lines != '')
<label class="label-only">Plumbing Lines</label><br>
<label>
    @if (isset($features_subgrp))
        @foreach ($features_subgrp as $plumbing_lines)
            @if (
                $plumbing_lines->option_name == 'Plumbing Lines' &&
                    $plumbing_lines->type == 'checkbox' &&
                    $plumbing_lines->multiselect_integer == 1)
                @php
                    $checked = '';
                @endphp
                    @for ($i = 0; $i < count(@$improvements->plumbing_lines); $i++)
                        @php
                            if (@$improvements->plumbing_lines[$i]->id == $plumbing_lines->id) {
                                $checked = 'checked';
                                break;
                            }
                        @endphp
                    @endfor
                {{-- @endif --}}
                @if ($plumbing_lines->name != 'Other')
                    <span><input type="checkbox" {{ $checked }}>{{ $plumbing_lines->name }}</span><br>
                @else
                    @php $other_check = $checked; @endphp
                    <input type="checkbox" {{ $other_check }}>Other
                @endif
            @endif
        @endforeach
    @endif
</label></br>
<div class="empty-space"></div>
@endif
@php
    $plumbing_lines_others_value = '';
@endphp
@if (@$improvements->plumbing_lines != '')
    @for ($i = 0; $i < count(@$improvements->plumbing_lines); $i++)
        @php
            if (@$improvements->plumbing_lines[$i]->Other != '') {
                $plumbing_lines_others_value = @$improvements->plumbing_lines[$i]->Other;
                break;
            }
        @endphp
    @endfor
@endif
@if (@$plumbing_lines_others_value != '')
    <label class="label-only">Comments</label>
    <textarea id="_idContainer1119" name="_idContainer1119" rows="4" cols="50">{{ @$plumbing_lines_others_value }}</textarea></br>
    <div class="empty-space"></div>
@endif

@if (@$improvements->water_heater != '')
<label class="label-only">Water Heater</label><br>
<div class="row">
    <div class="col-md-4">
        @if (isset($water_heater))
            @for ($j = 0; $j < 4; $j++)
                @php
                    $checked = '';
                @endphp
                    @for ($i = 0; $i < count(@$improvements->water_heater); $i++)
                        @php
                            if (@$improvements->water_heater[$i]->id == $water_heater[$j]->id) {
                                $checked = 'checked';
                                break;
                            }
                        @endphp
                    @endfor
                {{-- @endif --}}
                <span><input type="checkbox" {{ $checked }}>{{ @$water_heater[$j]->name }}</span><br>
            @endfor
        @endif
    </div>
    <div class="col-md-4">
        @if (isset($water_heater))
            @for ($j = 4; $j < count($water_heater); $j++)
                @php
                    $checked = '';
                @endphp
                @if (@$improvements->water_heater != '')
                    @for ($i = 0; $i < count(@$improvements->water_heater); $i++)
                        @php
                            if (@$improvements->water_heater[$i]->id == $water_heater[$j]->id) {
                                $checked = 'checked';
                                break;
                            }
                        @endphp
                    @endfor
                @endif
                <span><input type="checkbox" {{ $checked }}>{{ @$water_heater[$j]->name }}</span><br>
            @endfor
        @endif

    </div>
</div></br>
<div class="empty-space"></div>
@endif
@php
    $water_heater_others_value = '';
@endphp
@if (@$improvements->water_heater != '')
    @for ($i = 0; $i < count(@$improvements->water_heater); $i++)
        @php
            if (@$improvements->water_heater[$i]->Others != '') {
                $water_heater_others_value = @$improvements->water_heater[$i]->Others;
                break;
            }
        @endphp
    @endfor
@endif
<div class="empty-space"></div>
@if (@$water_heater_others_value != '')
    <label class="label-only">Other</label>
    <textarea id="_idContainer839" name="_idContainer839" rows="4" cols="50">{{ @$water_heater_others_value }}</textarea></br>
@endif
@php
    $water_heater_capacity = '';
@endphp
@if (@$improvements->water_heater != '')
    @for ($i = 0; $i < count(@$improvements->water_heater); $i++)
        @php
            if (@$improvements->water_heater[$i]->water_heater_capacity != '') {
                $water_heater_capacity = @$improvements->water_heater[$i]->water_heater_capacity;
                break;
            }
        @endphp
    @endfor
@endif
@if (@$water_heater_capacity != '')
    <label>Capacity</label><input type="text" readonly
        value="{{ empty(@$water_heater_capacity) ? '_' : @$water_heater_capacity }}"></br>
    <div class="empty-space"></div>
@endif

@if (@$improvements->water_heater != '')
<label class="label-only">Heating/Cooling System</label><br>
@if (isset($heating))
    @for ($j = 0; $j < 3; $j++)
        @php
            $checked = '';
        @endphp
            @for ($i = 0; $i < count(@$improvements->water_heater); $i++)
                @php
                    if (@$improvements->water_heater[$i]->id == $heating[$j]->id) {
                        $checked = 'checked';
                        break;
                    }
                @endphp
            @endfor
        {{-- @endif --}}
        <span><input type="checkbox">{{ $heating[$j]->name }}</span><br>
    @endfor
@endif
@if (isset($heating))
    @for ($j = 3; $j < count($heating); $j++)
        @php
            $checked = '';
        @endphp
        @if (@$improvements->water_heater != '')
            @for ($i = 0; $i < count(@$improvements->water_heater); $i++)
                @php
                    if (@$improvements->water_heater[$i]->id == $heating[$j]->id) {
                        $checked = 'checked';
                        break;
                    }
                @endphp
            @endfor
        @endif
        <span><input type="checkbox">{{ $heating[$j]->name }}</span><br>
    @endfor
@endif
@endif
@php
    $heating_or_cooling_system_value = '';
@endphp
@if (@$improvements->heating_or_cooling_system != '')
    @for ($i = 0; $i < count(@$improvements->heating_or_cooling_system); $i++)
        @php
            if (@$improvements->heating_or_cooling_system[$i]->Other != '') {
                $heating_or_cooling_system_value = @$improvements->heating_or_cooling_system[$i]->Other;
                break;
            }
        @endphp
    @endfor
@endif
<span class="underline"
    style="display: inline-block; width: 40px">{{ @$heating_or_cooling_system_value }}</span>
<div class="empty-space"></div>
@if (@$improvements->heating_or_cooling_system->fuel_type != '')
    <label>Fuel Type</label><input type="text" readonly
        value="{{ @$improvements->heating_or_cooling_system->fuel_type ?? '_' }}"></br>
    <div class="empty-space"></div>
@endif

@if (@$improvements->external_walls != '')
<div class="row">
    <div class="col-md-6">
        <label class="label-only">External Walls</label><br>
        @if (isset($features_subgrp))
            @foreach ($features_subgrp as $subgrp)
                @if ($subgrp->option_name == 'External Walls' && $subgrp->type == 'selectbox' && $subgrp->multiselect_integer == 1)
                    @php
                        $external_walls_selected = '';
                    @endphp
                        @for ($i = 0; $i < count(@$improvements->external_walls); $i++)
                            @php
                                if (@$improvements->external_walls[$i]->id == $subgrp->id) {
                                    $external_walls_selected = 'checked';
                                    break;
                                }
                            @endphp
                        @endfor
                    {{-- @endif --}}
                    <span><input type="checkbox" {{ @$external_walls_selected }}>{{ $subgrp->name }}</span><br>
                @endif
            @endforeach
        @endif
        <div class="empty-space"></div>
        @endif

        @if (@$improvements->doors != '')
        <label class="label-only">Doors</label><br>
        @if (isset($features_subgrp))
            @foreach ($features_subgrp as $subgrp)
                @if ($subgrp->option_name == 'Doors' && $subgrp->type == 'selectbox' && $subgrp->multiselect_integer == 1)
                    @php
                        $selected = '';
                    @endphp
                        @for ($i = 0; $i < count(@$improvements->doors); $i++)
                            @php
                                if (@$improvements->doors[$i]->id == $subgrp->id) {
                                    $selected = 'checked';
                                    break;
                                }
                            @endphp
                        @endfor
                    {{-- @endif --}}
                    <span><input type="checkbox" {{ @$selected }}>{{ $subgrp->name }}</span><br>
                @endif
            @endforeach
        @endif
        <div class="empty-space"></div>
        @endif

        @if (@$improvements->fixtures_fittings != '')
        <label class="label-only">Fixtures & Fittings</label><br>
        @if (isset($features_subgrp))
            @foreach ($features_subgrp as $subgrp)
                @if ($subgrp->option_name == 'Fixtures & Fittings' && $subgrp->type == 'selectbox' && $subgrp->multiselect_integer == 1)
                    @php
                        $selected = '';
                    @endphp
                        @for ($i = 0; $i < count(@$improvements->fixtures_fittings); $i++)
                            @php
                                if (@$improvements->fixtures_fittings[$i]->id == $subgrp->id) {
                                    $selected = 'checked';
                                    break;
                                }
                            @endphp
                        @endfor
                    {{-- @endif --}}
                    <span><input type="checkbox" {{ @$selected }}>{{ $subgrp->name }}</span><br>
                @endif
            @endforeach
        @endif
        <div class="empty-space"></div>
    </div>
    @endif

    @if (@$improvements->internal_walls != '')
    <div class="col-md-6">
        <label class="label-only">Internal Walls</label><br>
        @if (isset($features_subgrp))
            @foreach ($features_subgrp as $subgrp)
                @if ($subgrp->option_name == 'Internal Walls' && $subgrp->type == 'selectbox' && $subgrp->multiselect_integer == 1)
                    @php
                        $selected = '';
                    @endphp
                    @if (@$improvements->internal_walls != '')
                        @for ($i = 0; $i < count(@$improvements->internal_walls); $i++)
                            @php
                                if (@$improvements->internal_walls[$i]->id == $subgrp->id) {
                                    $selected = 'checked';
                                    break;
                                }
                            @endphp
                        @endfor
                    @endif
                    <span><input type="checkbox" {{ @$selected }}>{{ $subgrp->name }}</span><br>
                @endif
            @endforeach
        @endif
        <div class="empty-space"></div>
        @endif

        @if (@$improvements->ceiling != '')
            <label class="label-only">Ceiling</label><br>
        @endif
        @if (isset($features_subgrp))
            @foreach ($features_subgrp as $subgrp)
                @if ($subgrp->option_name == 'Ceiling' && $subgrp->type == 'selectbox' && $subgrp->multiselect_integer == 1)
                    @php
                        $selected = '';
                    @endphp
                    @if (@$improvements->ceiling != '')
                        @for ($i = 0; $i < count(@$improvements->ceiling); $i++)
                            @php
                                if (@$improvements->ceiling[$i]->id == $subgrp->id) {
                                    $selected = 'checked';
                                    break;
                                }
                            @endphp
                        @endfor
                    @endif
                    <span><input type="checkbox" {{ @$selected }}>{{ $subgrp->name }}</span><br>
                @endif
            @endforeach
        <div class="empty-space"></div>
        @endif

        @if (@$improvements->services != '')
        <label class="label-only">Services</label><br>
        @if (isset($features_subgrp))
            @foreach ($features_subgrp as $subgrp)
                @if ($subgrp->option_name == 'Services' && $subgrp->type == 'selectbox' && $subgrp->multiselect_integer == 1)
                    @php
                        $selected = '';
                    @endphp
                        @for ($i = 0; $i < count(@$improvements->services); $i++)
                            @php
                                if (@$improvements->services[$i]->id == $subgrp->id) {
                                    $selected = 'checked';
                                    break;
                                }
                            @endphp
                        @endfor
                    {{-- @endif --}}
                    <span><input type="checkbox" {{ @$selected }}>{{ $subgrp->name }}</span><br>
                @endif
            @endforeach
        @endif
        <div class="empty-space"></div>
        @endif
    </div>

</div>

{{-- @php dd(@$improvements->interior_finish); @endphp --}}

@if(@$improvements->interior_finish != null)
<table class="table">
    <tr>
    <tr>
        <th><label class="label-only">Interior Finish</label></th>
        <th><label class="label-only">Walls</label></th>
        <th><label class="label-only">Ceilings</label></th>
    <tr>
    <tr>
        <td><label>Drywall</label></td>
        <td>
            <input type="checkbox" value="1" @if (@$improvements->interior_finish->Drywall->walls == 1) checked @endif>
        </td>
        <td>
            <input type="checkbox" value="1" @if (@$improvements->interior_finish->Drywall->Ceilings == 1) checked @endif>
        </td>
    </tr>
    <tr>
        <td><label>Plaster</label></td>
        <td>
            <input type="checkbox" value="1" @if (@$improvements->interior_finish->Plaster->walls == 1) checked @endif>
        </td>
        <td>
            <input type="checkbox" value="1" @if (@$improvements->interior_finish->Plaster->Ceilings == 1) checked @endif>
        </td>
    </tr>
    <tr>
        <td><label>Panelling</label></td>
        <td>
            <input type="checkbox" value="1" @if (@$improvements->interior_finish->Panelling->walls == 1) checked @endif>
        </td>
        <td>
            <input type="checkbox" value="1" @if (@$improvements->interior_finish->Panelling->Ceilings == 1) checked @endif>
        </td>
    </tr>
    <tr>
        <td><label>Partially Painted</label></td>
        <td>
            <input type="checkbox" value="1" @if (@$improvements->interior_finish->Partially_painted->walls == 1) checked @endif>
        </td>
        <td>
            <input type="checkbox" value="1" @if (@$improvements->interior_finish->Partially_painted->Ceilings == 1) checked @endif>
        </td>
    </tr>
    <tr>
        <td><label>Other</label></td>
        <td>
            <input type="checkbox" value="1" @if (@$improvements->interior_finish->Custom->walls == 1) checked @endif>
        </td>
        <td>
            <input type="checkbox" value="1" @if (@$improvements->interior_finish->Custom->Ceilings == 1) checked @endif>
        </td>
    </tr>
</table>
<div class="empty-space"></div>
@endif

<div class="row">
    @if (@$improvements->closets->value != '')
        <div class="col-md-6">
            <label class="label-only">Closets</label>
             <input type="text" readonly  value="{{ @$improvements->closets->value }}">
            <div class="empty-space"></div>
        </div>
    @endif
    @if (@$improvements->floor_plan->value != '')
        <div class="col-md-6">
            <label class="label-only">Floor Plan</label>
             <input type="text" readonly  value="{{ @$improvements->floor_plan->value }}">
        </div>
    @endif
</div>
<div class="empty-space"></div>

@if (@$improvements->flooring != '')
<label class="label-only">Flooring</label> </br>
<div class="row">
    <div class="col-md-4">
        @if (isset($flooring))
            @for ($j = 0; $j < 4; $j++)
                @php
                    $checked = '';
                @endphp
                    @for ($i = 0; $i < count(@$improvements->flooring); $i++)
                        @php
                            if (@$improvements->flooring[$i]->id == $flooring[$j]->id) {
                                $checked = 'checked';
                                break;
                            }
                        @endphp
                    @endfor
                {{-- @endif --}}
                <span><input type="checkbox" {{ $checked }}>{{ @$flooring[$j]->name }}</span><br>
            @endfor
        @endif
    </div>
    <div class="col-md-4">
        @if (isset($flooring))
            @for ($j = 4; $j < 8; $j++)
                @php
                    $checked = '';
                @endphp
                @if (@$improvements->flooring != '')
                    @for ($i = 0; $i < count(@$improvements->flooring); $i++)
                        @php
                            if (@$improvements->flooring[$i]->id == $flooring[$j]->id) {
                                $checked = 'checked';
                                break;
                            }
                        @endphp
                    @endfor
                @endif
                <span><input type="checkbox" {{ $checked }}>{{ @$flooring[$j]->name }}</span><br>
            @endfor
        @endif

    </div>
    <div class="col-md-4">
        @if (isset($flooring))
            @for ($j = 8; $j < count($flooring); $j++)
                @php
                    $checked = '';
                @endphp
                @if (@$improvements->flooring != '')
                    @for ($i = 0; $i < count(@$improvements->flooring); $i++)
                        @php
                            if (@$improvements->flooring[$i]->id == $flooring[$j]->id) {
                                $checked = 'checked';
                                break;
                            }
                        @endphp
                    @endfor
                @endif
                <span><input type="checkbox" {{ $checked }}>{{ @$flooring[$j]->name }}</span><br>
            @endfor
        @endif

    </div>

</div>
<div class="empty-space"></div>
@endif
@php
    $flooring_value = '';
@endphp
@if (@$improvements->flooring != '')
    @for ($i = 0; $i < count(@$improvements->flooring); $i++)
        @php
            if (@$improvements->flooring[$i]->Other != '') {
                $flooring_value = @$improvements->flooring[$i]->Other;
                break;
            }
        @endphp
    @endfor
@endif
@if ($flooring_value != '')
    <label class="label-only">If Other, explain:</label>
    <textarea id="_idContainer1061" name="_idContainer1061" rows="4" cols="50">{{ $flooring_value }}</textarea></br>
    <div class="empty-space"></div>
@endif

@if (isset($features_subgrp))
    @if (@$improvements->insulation != '')
        <label class="label-only">Insulation</label>
        @foreach ($features_subgrp as $feature)
            @if ($feature->option_name == 'Insulation' && $feature->type == 'checkbox')
                @php
                    $checked = '';
                @endphp
                @if (@$improvements->insulation != '')
                    @for ($i = 0; $i < count(@$improvements->insulation); $i++)
                        @php
                            if (@$improvements->insulation[$i]->id == $feature->id) {
                                $checked = 'checked';
                                break;
                            }
                        @endphp
                    @endfor
                @endif
                <div class="form-check form-check-inline col-md-12">
                    <input class="form-check-input" type="checkbox" id="{{ $feature->name }}"
                        {{ $checked }} name="insulation[]" value="{{ $feature->id }}"
                        @if (@$improvements->insulation->id == $feature->id) checked @endif>
                    <label class="form-check-label" for="{{ $feature->name }}">{{ $feature->name }}</label>
                </div>
            @endif
        @endforeach
    @endif
    <div class="empty-space"></div>
@endif

@if (@$improvements->renewable_energy_source != '')
    @if (isset($features_subgrp))
        <label class="label-only">Renewal Energy Source</label>
        @foreach ($features_subgrp as $feature)
            @if ($feature->option_name == 'Renewal Energy Source' && $feature->type == 'checkbox')
                @php
                    $checked = '';
                @endphp
                @if (@$improvements->renewable_energy_source != '')
                    @for ($i = 0; $i < count(@$improvements->renewable_energy_source); $i++)
                        @php
                            if (@$improvements->renewable_energy_source[$i]->id == $feature->id) {
                                $checked = 'checked';
                                break;
                            }
                        @endphp
                    @endfor
                @endif
                <div class="form-check form-check-inline col-md-12">
                    <input class="form-check-input" type="checkbox"
                        id="renewable_energy_source{{ $feature->name }}" {{ $checked }}
                        name="renewable_energy_source[]" value="{{ $feature->id }}"
                        @if (@$improvements->renewable_energy_source->id == $feature->id) checked @endif>
                    <label class="form-check-label"
                        for="renewable_energy_source{{ $feature->name }}">{{ $feature->name }}</label>
                </div>
            @endif
        @endforeach
    @endif
    <div class="empty-space"></div>
@endif
@php
    $renewable_energy_source_value = '';
@endphp
@if (@$improvements->renewable_energy_source != '')
    @for ($i = 0; $i < count(@$improvements->renewable_energy_source); $i++)
        @php
            if (@$improvements->renewable_energy_source[$i]->Other != '') {
                $renewable_energy_source_value = @$improvements->renewable_energy_source[$i]->Other;
                break;
            }
        @endphp
    @endfor
@endif
@if (@$renewable_energy_source_value != '')
    <label>If Other, explain:</label>
    <textarea rows="4" cols="50">{{ @$renewable_energy_source_value }}</textarea></br>
    <div class="empty-space"></div>
@endif

<label class="label-only">Built in Extras</label>
<div class="row">
    @if (@$improvements->flooring != '')
    <div class="col-md-4">
        @if (isset($features_subgrp))
            @foreach ($features_subgrp as $feature)
                @if ($feature->option_name == 'Built In Extras' && $feature->type == 'checkbox' && $feature->multiselect_integer == 1)
                    {{-- @for ($j = 0; $j < 4; $j++) --}}
                    @php
                        $checked = '';
                    @endphp
                        @for ($i = 0; $i < count(@$improvements->built_in_extras); $i++)
                            @php
                                if (@$improvements->built_in_extras[$i]->id == $feature->id) {
                                    $checked = 'checked';
                                    break;
                                }
                            @endphp
                        @endfor
                    {{-- @endif --}}
                    <label><input type="checkbox" {{ $checked }}>{{ @$feature->name }}</label><br>
                @endif
            @endforeach
        @endif
    </div>

</div>
<div class="empty-space"></div>
@endif
@php
    $built_in_extras_others_value = '';
@endphp
@if (@$improvements->built_in_extras != '')
    @for ($i = 0; $i < count(@$improvements->built_in_extras); $i++)
        @php
            if (@$improvements->built_in_extras[$i]->Other != '') {
                $built_in_extras_others_value = @$improvements->built_in_extras[$i]->Other;
                break;
            }
        @endphp
    @endfor
@endif
@if (@$built_in_extras_others_value != '')
    <label class="label-only">If Other, explain:</label>
    <textarea id="_idContainer1094" name="_idContainer1094" rows="4" cols="50">{{ $built_in_extras_others_value }}</textarea></br>
    <div class="empty-space"></div>
@endif
@if(@$improvements->overal_interior_condition != "")
<label class="label-only">Overall Interior Condition</label>
<label>
    <input type="checkbox" @if (@$improvements->overal_interior_condition == 'good') checked @endif> Good
</label>
<label>
    <input type="checkbox" @if (@$improvements->overal_interior_condition == 'average') checked @endif> Average
</label>
<label>
    <input type="checkbox" @if (@$improvements->overal_interior_condition == 'fair') checked @endif> Fair
</label>
<label>
    <input type="checkbox" @if (@$improvements->overal_interior_condition == 'poor') checked @endif> Poor
</label>
<label>
    <input type="checkbox" @if (@$improvements->overal_interior_condition == 'n/a') checked @endif> N/A
</label>
<div class="empty-space"></div>
@endif

@if (@$valuation->basement_finish_utility != '')
    <label class="label-only">Basement Finishes/Utility</label>
     <input type="text" readonly  value=">{{ $valuation->basement_finish_utility }}"></br>
    <div class="empty-space"></div>
@endif

@if ($valuation->other_improvements != '')
    <label class="label-only">Decks,Patios & Other Improvements</label>
     <input type="text" readonly  value="{{ $valuation->other_improvements }}"></br>
    <div class="empty-space"></div>
@endif
@if ($valuation->fence_type != '')
    <label class="label-only">Fence Type</label>
     <input type="text" readonly  value="{{ $valuation->fence_type }}"></br>
    <div class="empty-space"></div>
@endif

@if(@$improvements->overal_interior_condition != "")
<label class="label-only">Garage/Carports</label>
<div class="row">
    <div class="col-md-12">
        @if (isset($features_subgrp))
            @foreach ($features_subgrp as $feature)
                @if ($feature->option_name == 'Garbage/Carports' && $feature->type == 'checkbox')
                    @php
                        $checked = '';
                    @endphp
                    {{-- @if (@$improvements->garbage_carports != '') --}}
                        @for ($i = 0; $i < count(@$improvements->garbage_carports); $i++)
                            @php
                                if (@$improvements->garbage_carports[$i]->id == $feature->id) {
                                    $checked = 'checked';
                                    break;
                                }
                            @endphp
                        @endfor
                    {{-- @endif --}}
                    <input class="form-check-input" type="checkbox"
                        id="garbage_carports{{ $feature->name }}" {{ $checked }}
                        name="garbage_carports[]" value="{{ $feature->id }}"
                        @if (@$improvements->garbage_carports->id == $feature->id) checked @endif>
                    <label class="form-check-label"
                        for="garbage_carports{{ $feature->name }}">{{ $feature->name }}</label><br>
                @endif
            @endforeach
        @endif
    </div>
@endif

@if(@$improvements->carport_no_of_cars != "")
    <div class="col-md-12">
        <label>No. of cars</label>
         <input type="text" readonly  value="{{ @$improvements->carport_no_of_cars }}">
    </div>
    @endif

    @if(@$improvements->driveaway_no_of_cars != "")

    <div class="col-md-12">

        <label> No. of cars</label>
         <input type="text" readonly  value="{{ @$improvements->driveaway_no_of_cars }}">
    </div>
@endif

</div>

<div class="empty-space"></div>

@if(@$valuation->driveaway_surface != "")
<label class="label-only">Surface</label>
<div class="row">
    <div class="col-md-12">
        <textarea name="driveaway_surface" id="driveaway_surface" rows="4" cols="50" placeholder="">{{ $valuation->driveaway_surface }}</textarea>

    </div>
</div></br>
<div class="empty-space"></div>
@endif

@if(@$improvements->interior_repairs_or_damage != "")

<label class="label-only">Interior Repairs/damage</label>
<label><input type="checkbox" @if (@$improvements->interior_repairs_or_damage->value == 'yes') checked @endif> Yes
</label>
<label><input type="checkbox" @if (@$improvements->interior_repairs_or_damage->value == 'no') checked @endif> No
</label></br>
<div class="empty-space"></div>
@endif

@if(@$improvements->interior_repairs_or_damage->comments != "")

<label class="label-only">If Other, explain:</label>
<textarea id="_idContainer180944" name="_idContainer180944" rows="4" cols="50">{{ @$improvements->interior_repairs_or_damage->comments }}</textarea></br>
<div class="empty-space"></div>
@endif

@if(@$improvements->water_leakage->value != "")

<label class="label-only">Moisture/water Leakage</label>
<label><input type="checkbox" @if (@$improvements->water_leakage->value == 'yes') checked @endif> Yes
</label>
<label><input type="checkbox" @if (@$improvements->water_leakage->value == 'no') checked @endif> No
</label></br>
<div class="empty-space"></div>
@endif

@if(@$improvements->water_leakage->comments != "")

<label class="label-only">If Other, explain:</label>
<textarea id="_idContainer190944" name="_idContainer190944" rows="4" cols="50">{{ @$improvements->water_leakage->comments }}</textarea></br>
<div class="empty-space"></div>
@endif


@if (@$improvements->interior_improvements != '')

<label class="label-only">Interior Improvements</label>
@if (isset($features_subgrp))
    @foreach ($features_subgrp as $feature)
        @if ($feature->option_name == 'Interior Improvements' && $feature->type == 'checkbox')
            @php
                $checked = '';
            @endphp
                @for ($i = 0; $i < count(@$improvements->interior_improvements); $i++)
                    @php
                        if (@$improvements->interior_improvements[$i]->id == $feature->id) {
                            $checked = 'checked';
                            break;
                        }
                    @endphp
                @endfor
            {{-- @endif --}}
            <div class="form-check form-check-inline col-md-12">
                <input class="form-check-input" type="checkbox"
                    id="interior_improvements{{ $feature->name }}" {{ $checked }}
                    name="interior_improvements[]" value="{{ $feature->id }}"
                    @if (@$improvements->interior_improvements->id == $feature->id) checked @endif>
                <label class="form-check-label"
                    for="interior_improvements{{ $feature->name }}">{{ $feature->name }}</label>
            </div>
        @endif
    @endforeach
@endif
<div class="empty-space"></div>
@endif


@if ($valuation->comment_improvements != '')

<label class="label-only">Comments on Improvements</label>
<textarea id="_idContainer190947" name="_idContainer190947" rows="4" cols="50">{{ $valuation->comment_improvements }}</textarea></br>
<div class="empty-space"></div>
@endif

<h2 class="client-details">ROOM ALLOCATION AND FLOOR AREAS</h2>


<h1 class="label-only">INTERNAL FLOOR AREA</h1>
<table id="table001" class="Basic-Table table">
    <colgroup>
        <col class="_idGenTableRowColumn-1">
        <col class="_idGenTableRowColumn-1">
        <col class="_idGenTableRowColumn-1">
        <col class="_idGenTableRowColumn-1">
        <col class="_idGenTableRowColumn-1">
    </colgroup>
    <thead>
        <tr class="Basic-Table _idGenTableRowColumn-2">
            <td class="Basic-Table CellOverride-1">
                <p class="Basic-Paragraph ParaOverride-7"><span
                        class="Character-Style-3 CharOverride-39">ROOM</span></p>
            </td>
            <td class="Basic-Table CellOverride-1">
                <p class="Basic-Paragraph ParaOverride-7"><span
                        class="Character-Style-3 CharOverride-39">FLOOR</span></p>
            </td>
            <td class="Basic-Table CellOverride-1">
                <p class="Basic-Paragraph ParaOverride-7"><span
                        class="Character-Style-3 CharOverride-39">WIDTH</span></p>
            </td>
            <td class="Basic-Table CellOverride-1">
                <p class="Basic-Paragraph ParaOverride-7"><span
                        class="Character-Style-3 CharOverride-39">LENGTH</span></p>
            </td>
            <td class="Basic-Table CellOverride-1">
                <p class="Basic-Paragraph ParaOverride-7"><span
                        class="Character-Style-3 CharOverride-39">AREA</span></p>
            </td>
        </tr>
    </thead>
    <tbody>
        @if (isset($valuation_size))
            @foreach ($valuation_size as $floor)
                <tr class="Basic-Table _idGenTableRowColumn-3">
                    <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                         <input type="text" readonly  value="{{ $floor->room_name }}" >
                    </td>
                    <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                         <input type="text" readonly  value="{{ $floor->floor_name }}" >
                    </td>
                    <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                         <input type="text" readonly  value="{{ $floor->width }}">
                    </td>
                    <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                         <input type="text" readonly  value="{{ $floor->length }}">
                    </td>
                    <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                         <input type="text" readonly  value="{{ $floor->area }}">
                    </td>

                </tr>
            @endforeach
        @endif

    </tbody>
</table>


<h1 class="label-only">ROOM COUNT</h1>
<table id="table002" class="Basic-Table table">

    <thead>
        <tr class="Basic-Table _idGenTableRowColumn-5">
            <td class="Basic-Table CellOverride-1">
                <p class="Basic-Paragraph ParaOverride-7"><span
                        class="Character-Style-3 CharOverride-39">LEVEL</span></p>
            </td>
            <td class="Basic-Table CellOverride-1">
                <p class="Basic-Paragraph ParaOverride-7"><span
                        class="Character-Style-3 CharOverride-39">BASEMENT</span></p>
            </td>
            <td class="Basic-Table CellOverride-1">
                <p class="Basic-Paragraph ParaOverride-7"><span
                        class="Character-Style-3 CharOverride-40">Ground</span></p>
            </td>
            <td class="Basic-Table CellOverride-1">
                <p class="Basic-Paragraph ParaOverride-7"><span
                        class="Character-Style-3 CharOverride-40">First</span></p>
            </td>
            <td class="Basic-Table CellOverride-3">
                <p class="Basic-Paragraph ParaOverride-7"><span
                        class="Character-Style-3 CharOverride-40">Second</span></p>
            </td>
            <td class="Basic-Table CellOverride-4">
                <p class="Basic-Paragraph ParaOverride-7"><span
                        class="Character-Style-3 CharOverride-40">Third</span></p>
            </td>
        </tr>
    </thead>
    <tbody>
        <tr class="Basic-Table _idGenTableRowColumn-3">
            <td class="first">
                <p class="Basic-Paragraph"><span class="Character-Style-3 CharOverride-32">ENTRANCE</span>
                </p>
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Entrances_Basement) }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Entrances_Ground_Floor) }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Entrances_First_Floor) }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Entrances_Second_Floor) }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Entrances_Third_Floor) }}">
            </td>
        </tr>
        <tr class="Basic-Table _idGenTableRowColumn-3">
            <td class="first">
                <p class="Basic-Paragraph"><span class="Character-Style-3 CharOverride-32">LIVING
                        ROOM</span>
                </p>
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Living_Rooms_Basement) }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Living_Rooms_Ground_Floor) }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Living_Rooms_First_Floor) }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Living_Rooms_Second_Floor) }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Living_Rooms_Third_Floor) }}">
            </td>
        </tr>
        <tr class="Basic-Table _idGenTableRowColumn-3">
            <td class="first">
                <p class="Basic-Paragraph"><span class="Character-Style-3 CharOverride-32">DINING
                        ROOM</span>
                </p>
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Dining_Rooms_Basement) }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Dining_Rooms_Ground_Floor) }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Dining_Rooms_First_Floor) }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Dining_Rooms_Second_Floor) }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Dining_Rooms_Third_Floor) }}">
            </td>
        </tr>
        <tr class="Basic-Table _idGenTableRowColumn-3">
            <td class="first">
                <p class="Basic-Paragraph"><span class="Character-Style-3 CharOverride-32">KITCHEN</span>
                </p>
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Kitchens_Basement) }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Kitchens_Ground_Floor) }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Kitchens_First_Floor) }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Kitchens_Second_Floor) }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Kitchens_Third_Floor) }}">
            </td>
        </tr>
        <tr class="Basic-Table _idGenTableRowColumn-3">
            <td class="first">
                <p class="Basic-Paragraph"><span class="Character-Style-3 CharOverride-32">FULL BATH</span>
                </p>
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Bathroom___Full_Basement) }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Bathroom___Full_Ground_Floor) }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Bathroom___Full_First_Floor) }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Bathroom___Full_Second_Floor) }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Bathroom___Full_Third_Floor) }}">
            </td>
        </tr>
        <tr class="Basic-Table _idGenTableRowColumn-3">
            <td class="first">
                <p class="Basic-Paragraph"><span class="Character-Style-3 CharOverride-32">PART BATH</span>
                </p>
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Bathroom___Part_Basement) }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Bathroom___Part_Ground_Floor) }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Bathroom___Part_First_Floor) }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Bathroom___Part_Second_Floor) }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Bathroom___Part_Third_Floor) }}">
            </td>
        </tr>
        <tr class="Basic-Table _idGenTableRowColumn-3">
            <td class="first">
                <p class="Basic-Paragraph"><span class="Character-Style-3 CharOverride-32">BEDROOM</span>
                </p>
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Bedrooms_Basement) }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Bedrooms_Ground_Floor) }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Bedrooms_First_Floor) }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Bedrooms_Second_Floor) }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Bedrooms_Third_Floor) }}">
            </td>
        </tr>
        <tr class="Basic-Table _idGenTableRowColumn-3">
            <td class="first">
                <p class="Basic-Paragraph"><span class="Character-Style-3 CharOverride-32">FAMILY
                        ROOM</span>
                </p>
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Family_Rooms_Basement) }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Family_Rooms_Ground_Floor) }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Family_Rooms_First_Floor) }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Family_Rooms_Second_Floor) }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Family_Rooms_Third_Floor) }}">
            </td>
        </tr>
        <tr class="Basic-Table _idGenTableRowColumn-3">
            <td class="first">
                <p class="Basic-Paragraph"><span class="Character-Style-3 CharOverride-32">LAUNDRY</span>
                </p>
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Laundry_Room_Basement) }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Laundry_Room_Ground_Floor) }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Laundry_Room_First_Floor) }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Laundry_Room_Second_Floor) }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Laundry_Room_Third_Floor) }}">
            </td>
        </tr>
        <tr class="Basic-Table _idGenTableRowColumn-3">
            <td class="first">
                <p class="Basic-Paragraph"><span class="Character-Style-3 CharOverride-32">STUDY</span></p>
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Study_Basement) }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Study_Ground_Floor) }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Study_First_Floor) }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Study_Second_Floor) }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Study_Third_Floor) }}">
            </td>
        </tr>
        <tr class="Basic-Table _idGenTableRowColumn-3">
            <td class="first">
                <p class="Basic-Paragraph"><span class="Character-Style-3 CharOverride-32">PATIOS</span></p>
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Patios_Basement) }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Patios_Ground_Floor) }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Patios_First_Floor) }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Patios_Second_Floor) }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Patios_Third_Floor) }}">
            </td>
        </tr>
        <tr class="Basic-Table _idGenTableRowColumn-3">
            <td class="first">
                <p class="Basic-Paragraph"><span class="Character-Style-3 CharOverride-32">GARAGES</span>
                </p>
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Garages_Basement) }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Garages_Ground_Floor) }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Garages_First_Floor) }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Garages_Second_Floor) }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ @count($sizes->Garages_Third_Floor) }}">
            </td>
        </tr>
        <tr class="Basic-Table _idGenTableRowColumn-3">
            <td class="first">
                <p class="Basic-Paragraph"><span class="Character-Style-3 CharOverride-32">TOTAL
                        ROOMS</span>
                </p>
            </td>
            @php
                $basement_total = @count($sizes->Entrances_Basement) + @count($sizes->Living_Rooms_Basement) + @count($sizes->Dining_Rooms_Basement) + @count($sizes->Kitchens_Basement) + @count($sizes->Bathroom___Full_Basement) + @count($sizes->Bathroom___Part_Basement) + @count($sizes->Bedrooms_Basement) + @count($sizes->Family_Rooms_Basement) + @count($sizes->Laundry_Room_Basement) + @count($sizes->Study_Basement) + @count($sizes->Patios_Basement) + @count($sizes->Garages_Basement);
                $ground_total = @count($sizes->Entrances_Ground_Floor) + @count($sizes->Living_Rooms_Ground_Floor) + @count($sizes->Dining_Rooms_Ground_Floor) + @count($sizes->Kitchens_Ground_Floor) + @count($sizes->Bathroom___Full_Ground_Floor) + @count($sizes->Bathroom___Part_Ground_Floor) + @count($sizes->Bedrooms_Ground_Floor) + @count($sizes->Family_Rooms_Ground_Floor) + @count($sizes->Laundry_Room_Ground_Floor) + @count($sizes->Study_Ground_Floor) + @count($sizes->Patios_Ground_Floor) + @count($sizes->Garages_Ground_Floor);
                $first_total = @count($sizes->Entrances_First_Floor) + @count($sizes->Living_Rooms_First_Floor) + @count($sizes->Dining_Rooms_First_Floor) + @count($sizes->Kitchens_First_Floor) + @count($sizes->Bathroom___Full_First_Floor) + @count($sizes->Bathroom___Part_First_Floor) + @count($sizes->Bedrooms_First_Floor) + @count($sizes->Family_Rooms_First_Floor) + @count($sizes->Laundry_Room_First_Floor) + @count($sizes->Study_First_Floor) + @count($sizes->Patios_First_Floor) + @count($sizes->Garages_First_Floor);
                $second_total = @count($sizes->Entrances_Second_Floor) + @count($sizes->Living_Rooms_Second_Floor) + @count($sizes->Dining_Rooms_Second_Floor) + @count($sizes->Kitchens_Second_Floor) + @count($sizes->Bathroom___Full_Second_Floor) + @count($sizes->Bathroom___Part_Second_Floor) + @count($sizes->Bedrooms_Second_Floor) + @count($sizes->Family_Rooms_Second_Floor) + @count($sizes->Laundry_Room_Second_Floor) + @count($sizes->Study_Second_Floor) + @count($sizes->Patios_Second_Floor) + @count($sizes->Garages_Second_Floor);
                $third_total = @count($sizes->Entrances_Third_Floor) + @count($sizes->Living_Rooms_Third_Floor) + @count($sizes->Dining_Rooms_Third_Floor) + @count($sizes->Kitchens_Third_Floor) + @count($sizes->Bathroom___Full_Third_Floor) + @count($sizes->Bathroom___Part_Third_Floor) + @count($sizes->Bedrooms_Third_Floor) + @count($sizes->Family_Rooms_Third_Floor) + @count($sizes->Laundry_Room_Third_Floor) + @count($sizes->Study_Third_Floor) + @count($sizes->Patios_Third_Floor) + @count($sizes->Garages_Third_Floor);
            @endphp
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ $basement_total }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ $ground_total }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ $first_total }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ $second_total }}">
            </td>
            <td class="Basic-Table CellOverride-2 _idGenCellOverride-1">
                 <input type="text" readonly  value="{{ $third_total }}">
            </td>
        </tr>
    </tbody>
</table>


<h1 class="label-only">FLOOR AREA BY FLOOR</h1>
<table id="table003" class="Basic-Table table">

    <thead>
        <tr class="Basic-Table _idGenTableRowColumn-7">
            <td class="Basic-Table CellOverride-1">
            </td>
            <td class="Basic-Table CellOverride-1">
                <p class="Basic-Paragraph ParaOverride-7"><span
                        class="Character-Style-3 CharOverride-40">Basement</span></p>
            </td>
            <td class="Basic-Table CellOverride-1">
                <p class="Basic-Paragraph ParaOverride-7"><span class="Character-Style-3 CharOverride-40">Ground
                        Floor</span></p>
            </td>
            <td class="Basic-Table CellOverride-1">
                <p class="Basic-Paragraph ParaOverride-7"><span class="Character-Style-3 CharOverride-40">First
                        Floor
                    </span></p>

            </td>
            <td class="Basic-Table CellOverride-3">
                <p class="Basic-Paragraph ParaOverride-7"><span class="Character-Style-3 CharOverride-40">Second
                        Floor</span></p>
            </td>
            <td class="Basic-Table CellOverride-6">
                <p class="Basic-Paragraph ParaOverride-7"><span class="Character-Style-3 CharOverride-40">Third
                        Floor
                    </span></p>

            </td>
            <td class="Basic-Table CellOverride-6">
                <p class="Basic-Paragraph ParaOverride-7"><span
                        class="Character-Style-3 CharOverride-40">Others</span></p>
            </td>
            <td class="Basic-Table CellOverride-4">
                <p class="Basic-Paragraph ParaOverride-7"><span
                        class="Character-Style-3 CharOverride-40">Total</span></p>
            </td>
        </tr>
    </thead>
    <tbody>
        <tr class="Basic-Table _idGenTableRowColumn-3">
            <td class="first">
                <p class="Basic-Paragraph"><span class="Character-Style-3 CharOverride-37">Bedrooms</span>
                </p>
            </td>
            <td class="first _idGenCellOverride-1"><input type="text"
                    value="{{ @array_sum($sizes->Bedrooms_Basement) }}" readonly></td>
            <td class="first _idGenCellOverride-1"><input type="text"
                    value="{{ @array_sum($sizes->Bedrooms_Ground_Floor) }}" readonly></td>
            <td class="first _idGenCellOverride-1"><input type="text"
                    value="{{ @array_sum($sizes->Bedrooms_First_Floor) }}" readonly></td>
            <td class="first _idGenCellOverride-1"><input type="text"
                    value="{{ @array_sum($sizes->Bedrooms_Second_Floor) }}" readonly></td>
            <td class="first _idGenCellOverride-1"><input type="text"
                    value="{{ @array_sum($sizes->Bedrooms_Third_Floor) }}" readonly></td>
            <td class="first _idGenCellOverride-1"><input type="text"
                    value="{{ @array_sum($sizes->Bedrooms_Others) }}" readonly></td>
            <td class="first _idGenCellOverride-1"><input type="text"
                    value=" {{ @array_sum($sizes->Bedrooms_Basement) + @array_sum($sizes->Bedrooms_Ground_Floor) + @array_sum($sizes->Bedrooms_First_Floor) + @array_sum($sizes->Bedrooms_Second_Floor) + @array_sum($sizes->Bedrooms_Third_Floor) + @array_sum($sizes->Bedrooms_Others) }}"
                    readonly></td>

        </tr>
        <tr class="Basic-Table _idGenTableRowColumn-3">
            <td class="first">
                <p class="Basic-Paragraph"><span class="Character-Style-3 CharOverride-37">Entrances</span>
                </p>
            </td>
            <td><input type="text" class="form-control first_base" name=""
                    value="{{ @array_sum($sizes->Entrances_Basement) }}" readonly></td>
            <td><input type="text" class="form-control first_ground" name=""
                    value="{{ @array_sum($sizes->Entrances_Ground_Floor) }}" readonly></td>
            <td><input type="text" class="form-control first_second" name=""
                    value="{{ @array_sum($sizes->Entrances_First_Floor) }}" readonly></td>
            <td><input type="text" class="form-control first_second_floor" name=""
                    value="{{ @array_sum($sizes->Entrances_Second_Floor) }}" readonly></td>
            <td><input type="text" class="form-control first_third" name=""
                    value="{{ @array_sum($sizes->Entrances_Third_Floor) }}" readonly></td>
            <td><input type="text" class="form-control first_others" name=""
                    value="{{ @array_sum($sizes->Entrances_Others) }}" readonly></td>
            <td><input type="text" class="form-control first_total_val" name=""
                    value="{{ @array_sum($sizes->Entrances_Basement) + @array_sum($sizes->Entrances_Ground_Floor) + @array_sum($sizes->Entrances_First_Floor) + @array_sum($sizes->Entrances_Second_Floor) + @array_sum($sizes->Entrances_Third_Floor) + @array_sum($sizes->Entrances_Others) }}"
                    readonly></td>

        </tr>
        <tr class="Basic-Table _idGenTableRowColumn-3">
            <td class="first">
                <p class="Basic-Paragraph"><span class="Character-Style-3 CharOverride-37">Living
                        Rooms</span>
                </p>
            </td>
            <td><input type="text" class="form-control first_base" name=""
                    value="{{ @array_sum($sizes->Living_Rooms_Basement) }}" readonly></td>
            <td><input type="text" class="form-control first_ground" name=""
                    value="{{ @array_sum($sizes->Living_Rooms_Ground_Floor) }}" readonly></td>
            <td><input type="text" class="form-control first_second" name=""
                    value="{{ @array_sum($sizes->Living_Rooms_First_Floor) }}" readonly></td>
            <td><input type="text" class="form-control first_second_floor" name=""
                    value="{{ @array_sum($sizes->Living_Rooms_Second_Floor) }}" readonly></td>
            <td><input type="text" class="form-control first_third" name=""
                    value="{{ @array_sum($sizes->Living_Rooms_Third_Floor) }}" readonly></td>
            <td><input type="text" class="form-control first_others" name=""
                    value="{{ @array_sum($sizes->Living_Rooms_Others) }}" readonly></td>
            <td><input type="text" class="form-control first_total_val" name=""
                    value="{{ @array_sum($sizes->Living_Rooms_Basement) + @array_sum($sizes->Living_Rooms_Ground_Floor) + @array_sum($sizes->Living_Rooms_First_Floor) + @array_sum($sizes->Living_Rooms_Second_Floor) + @array_sum($sizes->Living_Rooms_Third_Floor) + @array_sum($sizes->Living_Rooms_Others) }}"
                    readonly></td>
        </tr>
        <tr class="Basic-Table _idGenTableRowColumn-3">
            <td class="first">
                <p class="Basic-Paragraph"><span class="Character-Style-3 CharOverride-37">Dining
                        Rooms</span>
                </p>
            </td>
            <td><input type="text" class="form-control first_base" name=""
                    value="{{ @array_sum($sizes->Dining_Rooms_Basement) }}" readonly></td>
            <td><input type="text" class="form-control first_ground" name=""
                    value="{{ @array_sum($sizes->Dining_Rooms_Ground_Floor) }}" readonly></td>
            <td><input type="text" class="form-control first_second" name=""
                    value="{{ @array_sum($sizes->Dining_Rooms_First_Floor) }}" readonly></td>
            <td><input type="text" class="form-control first_second_floor" name=""
                    value="{{ @array_sum($sizes->Dining_Rooms_Second_Floor) }}" readonly></td>
            <td><input type="text" class="form-control first_third" name=""
                    value="{{ @array_sum($sizes->Dining_Rooms_Third_Floor) }}" readonly></td>
            <td><input type="text" class="form-control first_others" name=""
                    value="{{ @array_sum($sizes->Dining_Rooms_Others) }}" readonly></td>
            <td><input type="text" class="form-control first_total_val" name=""
                    value="{{ @array_sum($sizes->Dining_Rooms_Basement) + @array_sum($sizes->Dining_Rooms_First_Floor) + @array_sum($sizes->Dining_Rooms_Second_Floor) + @array_sum($sizes->Dining_Rooms_Third_Floor) + @array_sum($sizes->Dining_Rooms_Others) }}"
                    readonly></td>
        </tr>
        <tr class="Basic-Table _idGenTableRowColumn-3">
            <td class="first">
                <p class="Basic-Paragraph"><span class="Character-Style-3 CharOverride-37">Kitchens</span>
                </p>
            </td>
            <td><input type="text" class="form-control first_base" name=""
                    value="{{ @array_sum($sizes->Kitchens_Basement) }}" readonly></td>
            <td><input type="text" class="form-control first_ground" name=""
                    value="{{ @array_sum($sizes->Kitchens_Ground_Floor) }}" readonly></td>
            <td><input type="text" class="form-control first_second" name=""
                    value="{{ @array_sum($sizes->Kitchens_First_Floor) }}" readonly></td>
            <td><input type="text" class="form-control first_second_floor" name=""
                    value="{{ @array_sum($sizes->Kitchens_Second_Floor) }}" readonly></td>
            <td><input type="text" class="form-control first_third" name=""
                    value="{{ @array_sum($sizes->Kitchens_Third_Floor) }}" readonly></td>
            <td><input type="text" class="form-control first_others" name=""
                    value="{{ @array_sum($sizes->Kitchens_Others) }}" readonly></td>
            <td><input type="text" class="form-control first_total_val" name=""
                    value="{{ @array_sum($sizes->Kitchens_Basement) + @array_sum($sizes->Kitchens_Ground_Floor) + @array_sum($sizes->Kitchens_First_Floor) + @array_sum($sizes->Kitchens_Second_Floor) + @array_sum($sizes->Kitchens_Third_Floor) + @array_sum($sizes->Kitchens_Others) }}"
                    readonly></td>

        </tr>
        <tr class="Basic-Table _idGenTableRowColumn-3">
            <td class="first">
                <p class="Basic-Paragraph"><span class="Character-Style-3 CharOverride-37">Bathroom -
                        Full</span></p>
            </td>
            <td><input type="text" class="form-control first_base" name=""
                    value="{{ @array_sum($sizes->Bathroom___Full_Basement) }}" readonly></td>
            <td><input type="text" class="form-control first_ground" name=""
                    value="{{ @array_sum($sizes->Bathroom___Full_Ground_Floor) }}" readonly></td>
            <td><input type="text" class="form-control first_second" name=""
                    value="{{ @array_sum($sizes->Bathroom___Full_First_Floor) }}" readonly></td>
            <td><input type="text" class="form-control first_second_floor" name=""
                    value="{{ @array_sum($sizes->Bathroom___Full_Second_Floor) }}" readonly></td>
            <td><input type="text" class="form-control first_third" name=""
                    value="{{ @array_sum($sizes->Bathroom___Full_Third_Floor) }}" readonly></td>
            <td><input type="text" class="form-control first_others" name=""
                    value="{{ @array_sum($sizes->Bathroom___Full_Others) }}" readonly></td>
            <td><input type="text" class="form-control first_total_val" name=""
                    value="{{ @array_sum($sizes->Bathroom___Full_Basement) + @array_sum($sizes->Bathroom___Full_Ground_Floor) + @array_sum($sizes->Bathroom___Full_First_Floor) + @array_sum($sizes->Bathroom___Full_Second_Floor) + @array_sum($sizes->Bathroom___Full_Third_Floor) + @array_sum($sizes->Bathroom___Full_Others) }}"
                    readonly></td>
        </tr>
        <tr class="Basic-Table _idGenTableRowColumn-8">
            <td class="first">
                <p class="Basic-Paragraph"><span class="Character-Style-3 CharOverride-37">Bathroom -
                        Part</span></p>
            </td>
            <td><input type="text" class="form-control first_base" name=""
                    value="{{ @array_sum($sizes->Bathroom___Part_Basement) }}" readonly></td>
            <td><input type="text" class="form-control first_ground" name=""
                    value="{{ @array_sum($sizes->Bathroom___Part_Ground_Floor) }}" readonly></td>
            <td><input type="text" class="form-control first_second" name=""
                    value="{{ @array_sum($sizes->Bathroom___Part_First_Floor) }}" readonly></td>
            <td><input type="text" class="form-control first_second_floor" name=""
                    value="{{ @array_sum($sizes->Bathroom___Part_Second_Floor) }}" readonly></td>
            <td><input type="text" class="form-control first_third" name=""
                    value="{{ @array_sum($sizes->Bathroom___Part_Third_Floor) }}" readonly></td>
            <td><input type="text" class="form-control first_others" name=""
                    value="{{ @array_sum($sizes->Bathroom___Part_Others) }}" readonly></td>
            <td><input type="text" class="form-control first_total_val" name=""
                    value="{{ @array_sum($sizes->Bathroom___Part_Basement) + @array_sum($sizes->Bathroom___Part_Ground_Floor) + @array_sum($sizes->Bathroom___Part_First_Floor) + @array_sum($sizes->Bathroom___Part_Second_Floor) + @array_sum($sizes->Bathroom___Part_Third_Floor) + @array_sum($sizes->Bathroom___Part_Others) }}"
                    readonly></td>
        </tr>
        <tr class="Basic-Table _idGenTableRowColumn-3">
            <td class="first">
                <p class="Basic-Paragraph"><span class="Character-Style-3 CharOverride-37">Family
                        Rooms</span>
                </p>
            </td>
            <td><input type="text" class="form-control first_base" name=""
                    value="{{ @array_sum($sizes->Family_Rooms_Basement) }}" readonly></td>
            <td><input type="text" class="form-control first_ground " name=""
                    value="{{ @array_sum($sizes->Family_Rooms_Ground_Floor) }}" readonly></td>
            <td><input type="text" class="form-control first_second" name=""
                    value="{{ @array_sum($sizes->Family_Rooms_First_Floor) }}" readonly></td>
            <td><input type="text" class="form-control first_second_floor" name=""
                    value="{{ @array_sum($sizes->Family_Rooms_Second_Floor) }}" readonly></td>
            <td><input type="text" class="form-control first_third" name=""
                    value="{{ @array_sum($sizes->Family_Rooms_Third_Floor) }}" readonly></td>
            <td><input type="text" class="form-control first_others" name=""
                    value="{{ @array_sum($sizes->Family_Rooms_Others) }}" readonly></td>
            <td><input type="text" class="form-control first_total_val" name=""
                    value="{{ @array_sum($sizes->Family_Rooms_Others) + @array_sum($sizes->Family_Rooms_Third_Floor) + @array_sum($sizes->Family_Rooms_Second_Floor) + @array_sum($sizes->Family_Rooms_First_Floor) + @array_sum($sizes->Family_Rooms_Ground_Floor) + @array_sum($sizes->Family_Rooms_Basement) }}"
                    readonly></td>

        </tr>
        <tr class="Basic-Table _idGenTableRowColumn-8">
            <td class="first">
                <p class="Basic-Paragraph"><span class="Character-Style-3 CharOverride-37">Laundry
                        Rooms</span>
                </p>
            </td>
            <td><input type="text" class="form-control first_base" name=""
                    value="{{ @array_sum($sizes->Laundry_Room_Basement) }}" readonly></td>
            <td><input type="text" class="form-control first_ground" name=""
                    value="{{ @array_sum($sizes->Laundry_Room_Ground_Floor) }}" readonly></td>
            <td><input type="text" class="form-control first_second" name=""
                    value="{{ @array_sum($sizes->Laundry_Room_First_Floor) }}" readonly></td>
            <td><input type="text" class="form-control first_second_floor" name=""
                    value="{{ @array_sum($sizes->Laundry_Room_Second_Floor) }}" readonly></td>
            <td><input type="text" class="form-control first_third" name=""
                    value="{{ @array_sum($sizes->Laundry_Room_Third_Floor) }}" readonly></td>
            <td><input type="text" class="form-control first_others" name=""
                    value="{{ @array_sum($sizes->Laundry_Room_Others) }}" readonly></td>
            <td><input type="text" class="form-control first_total_val" name=""
                    value="{{ @array_sum($sizes->Laundry_Room_Basement) + @array_sum($sizes->Laundry_Room_Ground_Floor) + @array_sum($sizes->Laundry_Room_First_Floor) + @array_sum($sizes->Laundry_Room_Second_Floor) + @array_sum($sizes->Laundry_Room_Third_Floor) + @array_sum($sizes->Laundry_Room_Others) }}"
                    readonly></td>
        </tr>
        <tr class="Basic-Table _idGenTableRowColumn-3">
            <td class="first">
                <p class="Basic-Paragraph"><span class="Character-Style-3 CharOverride-37">Study</span></p>
            </td>
            <td><input type="text" class="form-control first_base" name=""
                    value="{{ @array_sum($sizes->Study_Basement) }}" readonly></td>
            <td><input type="text" class="form-control first_ground" name=""
                    value="{{ @array_sum($sizes->Study_Ground_Floor) }}" readonly></td>
            <td><input type="text" class="form-control first_second" name=""
                    value="{{ @array_sum($sizes->Study_First_Floor) }}" readonly></td>
            <td><input type="text" class="form-control first_second_floor" name=""
                    value="{{ @array_sum($sizes->Study_Second_Floor) }}" readonly></td>
            <td><input type="text" class="form-control first_third" name=""
                    value="{{ @array_sum($sizes->Study_Third_Floor) }}" readonly></td>
            <td><input type="text" class="form-control first_others" name=""
                    value="{{ @array_sum($sizes->Study_Others) }}" readonly></td>
            <td><input type="text" class="form-control first_total_val" name=""
                    value="{{ @array_sum($sizes->Study_Basement) + @array_sum($sizes->Study_Ground_Floor) + @array_sum($sizes->Study_First_Floor) + @array_sum($sizes->Study_Second_Floor) + @array_sum($sizes->Study_Third_Floor) + @array_sum($sizes->Study_Others) }}"
                    readonly></td>
        </tr>
        <tr class="Basic-Table _idGenTableRowColumn-3">
            <td class="first">
                <p class="Basic-Paragraph"><span class="Character-Style-3 CharOverride-37">Patios</span></p>
            </td>
            <td><input type="text" class="form-control first_base" name=""
                    value="{{ @array_sum($sizes->Patios_Basement) }}" readonly></td>
            <td><input type="text" class="form-control first_ground" name=""
                    value="{{ @array_sum($sizes->Patios_Ground_Floor) }}" readonly></td>
            <td><input type="text" class="form-control first_second" name=""
                    value="{{ @array_sum($sizes->Patios_First_Floor) }}" readonly></td>
            <td><input type="text" class="form-control first_second_floor" name=""
                    value="{{ @array_sum($sizes->Patios_Second_Floor) }}" readonly></td>
            <td><input type="text" class="form-control first_third" name=""
                    value="{{ @array_sum($sizes->Patios_Third_Floor) }}" readonly></td>
            <td><input type="text" class="form-control first_others" name=""
                    value="{{ @array_sum($sizes->Patios_Others) }}" readonly></td>
            <td><input type="text" class="form-control first_total_val" name="" id="patios_total"
                    value="{{ @array_sum($sizes->Patios_Basement) + @array_sum($sizes->Patios_Ground_Floor) + @array_sum($sizes->Patios_First_Floor) + @array_sum($sizes->Patios_Second_Floor) + @array_sum($sizes->Patios_Third_Floor) + @array_sum($sizes->Patios_Others) }}"
                    readonly></td>
        </tr>
        <tr class="Basic-Table _idGenTableRowColumn-3">
            <td class="first">
                <p class="Basic-Paragraph"><span class="Character-Style-3 CharOverride-37">Garages</span>
                </p>
            </td>
            <td><input type="text" class="form-control first_base" name=""
                    value="{{ @array_sum($sizes->Garages_Basement) }}" readonly></td>
            <td><input type="text" class="form-control first_ground" name=""
                    value="{{ @array_sum($sizes->Garages_Ground_Floor) }}" readonly></td>
            <td><input type="text" class="form-control first_second" name=""
                    value="{{ @array_sum($sizes->Garages_First_Floor) }}" readonly></td>
            <td><input type="text" class="form-control first_second_floor" name=""
                    value="{{ @array_sum($sizes->Garages_Second_Floor) }}" readonly></td>
            <td><input type="text" class="form-control first_third" name=""
                    value="{{ @array_sum($sizes->Garages_Third_Floor) }}" readonly></td>
            <td><input type="text" class="form-control first_others" name=""
                    value="{{ @array_sum($sizes->Garages_Others) }}" readonly></td>
            <td><input type="text" class="form-control first_total_val" id="garages_total" name=""
                    value="{{ @array_sum($sizes->Garages_Basement) + @array_sum($sizes->Garages_Ground_Floor) + @array_sum($sizes->Garages_First_Floor) + @array_sum($sizes->Garages_Second_Floor) + @array_sum($sizes->Garages_Third_Floor) + @array_sum($sizes->Garages_Others) }}"
                    readonly></td>
        </tr>
    </tbody>
</table>

@if ($valuation->show_in_pdf1 == 1)

    <h2 class="client-details">MARKET APPROACH - LAND</h2>
    <table id="table004" class="Basic-Table table" style="width: 100%;">
        <thead>
            <tr class="Basic-Table _idGenTableRowColumn-5">
                <td class="Basic-Table CellOverride-1">
                </td>
                <td class="Basic-Table CellOverride-1">
                    <p class="Basic-Paragraph ParaOverride-8"><span
                            class="Character-Style-3 CharOverride-39">Subject
                            Property</span></p>
                </td>
                @if (@$comparables[0]->comparable1_id == '')
                    <td class="Basic-Table CellOverride-9 _idGenCellOverride-2" colspan="4">
                        <p class="Basic-Paragraph ParaOverride-8"><span
                                class="Character-Style-3 CharOverride-39">Comparable
                                1</span></p>
                    </td>
                @endif
                @if (@$comparables[0]->comparable2_id == '')
                    <td class="Basic-Table CellOverride-9 _idGenCellOverride-2" colspan="3">
                        <p class="Basic-Paragraph ParaOverride-8"><span
                                class="Character-Style-3 CharOverride-39">Comparable
                                2</span></p>
                    </td>
                @endif
                @if (@$comparables[0]->comparable3_id == '')
                    <td class="Basic-Table CellOverride-9 _idGenCellOverride-2" colspan="3">
                        <p class="Basic-Paragraph ParaOverride-8"><span
                                class="Character-Style-3 CharOverride-39">Comparable
                                3</span></p>
                    </td>
                @endif
            </tr>
        </thead>
        <tbody>
            <tr class="Basic-Table _idGenTableRowColumn-9">
                <td class="first">
                    <p class="Basic-Paragraph ParaOverride-2"><span
                            class="Character-Style-3 CharOverride-32">Address</span></p>
                </td>
                <td class="Basic-Table CellOverride-10 _idGenCellOverride-1">
                     <input type="text" readonly  value="{{ @$comparables[0]->property_address }}">
                </td>
                <td class="Basic-Table CellOverride-9 _idGenCellOverride-2" colspan="4">
                    <input style="width:95%" type="text"
                        value="{{ @$comparables[0]->comparable1_address }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="3">
                     <input type="text" readonly  style="width:95%"
                        value="{{ @$comparables[0]->comparable2_address }}">

                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="3">
                     <input type="text" readonly  style="width:95%"
                        value="{{ @$comparables[0]->comparable3_address }}">

                </td>
            </tr>
            <tr class="Basic-Table _idGenTableRowColumn-8">
                <td class="first">
                    <p class="Basic-Paragraph ParaOverride-2"><span
                            class="Character-Style-3 CharOverride-32">Assessed
                            per sq. ft. value</span></p>
                </td>
                <td class="Basic-Table CellOverride-10 _idGenCellOverride-1">
                     <input type="text" readonly  value="{{ @$comparables[0]->property_asessed_per_value }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="4">
                     <input type="text" readonly  style="width:95%"
                        value="{{ @$comparables[0]->comparable1_asessed_per_value }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="3">
                     <input type="text" readonly  style="width:95%"
                        value="{{ @$comparables[0]->comparable2_asessed_per_value }}">

                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="3">
                     <input type="text" readonly  style="width:95%"
                        value="{{ @$comparables[0]->comparable3_asessed_per_value }}">

                </td>
            </tr>
            <tr class="Basic-Table _idGenTableRowColumn-9">
                <td class="first">
                    <p class="Basic-Paragraph ParaOverride-2"><span
                            class="Character-Style-3 CharOverride-32">Building
                            Cost</span></p>
                </td>
                <td class="Basic-Table CellOverride-10 _idGenCellOverride-1">
                     <input type="text" readonly  value="{{ @$comparables[0]->property_building_cost }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="4">
                     <input type="text" readonly  style="width:95%"
                        value="{{ @$comparables[0]->comparable1_building_cost }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="3">
                     <input type="text" readonly  style="width:95%"
                        value="{{ @$comparables[0]->comparable2_building_cost }}">

                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="3">
                     <input type="text" readonly  style="width:95%"
                        value="{{ @$comparables[0]->comparable3_building_cost }}">

                </td>
            </tr>
            <tr class="Basic-Table _idGenTableRowColumn-9">
                <td class="first">
                    <p class="Basic-Paragraph ParaOverride-2"><span
                            class="Character-Style-3 CharOverride-32">GPS
                            Coordinates</span></p>
                </td>
                <td class="Basic-Table CellOverride-10 _idGenCellOverride-1">
                     <input type="text" readonly  value="{{ @$comparables[0]->property_gps_coordinates }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="4">
                     <input type="text" readonly  style="width:95%"
                        value="{{ @$comparables[0]->comparable1_gps_coordinates }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="3">
                     <input type="text" readonly  style="width:95%"
                        value="{{ @$comparables[0]->comparable2_gps_coordinates }}">

                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="3">
                     <input type="text" readonly  style="width:95%"
                        value="{{ @$comparables[0]->comparable3_gps_coordinates }}">

                </td>
            </tr>
            <tr class="Basic-Table _idGenTableRowColumn-8">
                <td class="first">
                    <p class="Basic-Paragraph ParaOverride-2"><span
                            class="Character-Style-3 CharOverride-32">Distance
                            from Subject (km)</span></p>
                </td>
                <td class="Basic-Table CellOverride-10 _idGenCellOverride-1">
                     <input type="text" readonly  value="{{ @$comparables[0]->property_distance_from_subject }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="2">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable1_distance }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="2">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable1_distance_from_subject }}">

                </td>
                <td class="Basic-Table CellOverride-10 _idGenCellOverride-1">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable2_distance }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="2">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable2_distance_from_subject }}">
                </td>
                <td class="Basic-Table CellOverride-10 _idGenCellOverride-1">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable3_distance }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="2">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable3_distance_from_subject }}">
                </td>

            </tr>
            <tr class="Basic-Table _idGenTableRowColumn-9">
                <td class="first">
                    <p class="Basic-Paragraph ParaOverride-2"><span
                            class="Character-Style-3 CharOverride-32">Date
                            of Agreement</span></p>
                </td>
                <td class="Basic-Table CellOverride-10 _idGenCellOverride-1">
                     <input type="text" readonly  value="{{ @$comparables[0]->property_date_of_agreement }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="2">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable1_dateagreement }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="2">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable1_date_of_agreement }}">

                </td>
                <td class="Basic-Table CellOverride-10 _idGenCellOverride-1">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable2_dateagreement }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="2">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable2_date_of_agreement }}">
                </td>
                <td class="Basic-Table CellOverride-10 _idGenCellOverride-1">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable3_dateagreement }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="2">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable3_date_of_agreement }}">
                </td>
            </tr>
            <tr class="Basic-Table _idGenTableRowColumn-9">
                <td class="first">
                    <p class="Basic-Paragraph ParaOverride-2"><span
                            class="Character-Style-3 CharOverride-32">Date
                            of Sale</span></p>
                </td>
                <td class="Basic-Table CellOverride-10 _idGenCellOverride-1">
                     <input type="text" readonly  value="{{ @$comparables[0]->property_date_of_sale }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="2">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable1_datesale }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="2">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable1_date_of_sale }}">

                </td>
                <td class="Basic-Table CellOverride-10 _idGenCellOverride-1">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable2_datesale }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="2">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable2_date_of_sale }}">
                </td>
                <td class="Basic-Table CellOverride-10 _idGenCellOverride-1">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable3_datesale }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="2">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable3_date_of_sale }}">
                </td>
            </tr>
            <tr class="Basic-Table _idGenTableRowColumn-9">
                <td class="first">
                    <p class="Basic-Paragraph ParaOverride-2"><span
                            class="Character-Style-3 CharOverride-32">Sale
                            Prics (BDS)</span></p>
                </td>
                <td class="Basic-Table CellOverride-10 _idGenCellOverride-1">
                     <input type="text" readonly  value="{{ @$comparables[0]->property_sale_price }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="2">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable1_sale_price }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="2">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable1_second_sale_price }}">

                </td>
                <td class="Basic-Table CellOverride-10 _idGenCellOverride-1">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable2_sale_price }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="2">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable2_second_sale_price }}">
                </td>
                <td class="Basic-Table CellOverride-10 _idGenCellOverride-1">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable3_sale_price }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="2">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable3_second_sale_price }}">
                </td>
            </tr>
            <tr class="Basic-Table _idGenTableRowColumn-9">
                <td class="first">
                    <p class="Basic-Paragraph ParaOverride-2"><span
                            class="Character-Style-3 CharOverride-32">Source</span></p>
                </td>
                <td class="Basic-Table CellOverride-10 _idGenCellOverride-1">
                     <input type="text" readonly  value="{{ @$comparables[0]->property_source }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="2">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable1_source }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="2">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable1_source2 }}">

                </td>
                <td class="Basic-Table CellOverride-10 _idGenCellOverride-1">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable2_source }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="2">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable2_source2 }}">
                </td>
                <td class="Basic-Table CellOverride-10 _idGenCellOverride-1">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable3_source }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="2">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable3_source2 }}">
                </td>
            </tr>
            <tr class="Basic-Table _idGenTableRowColumn-9">
                <td class="first">
                    <p class="Basic-Paragraph ParaOverride-2"><span
                            class="Character-Style-3 CharOverride-32">Comparable
                            Type</span></p>
                </td>
                <td class="Basic-Table CellOverride-10 _idGenCellOverride-1">
                     <input type="text" readonly  value="{{ @$comparables[0]->property_comparable_type }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="2">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable1_type }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="2">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable1_type2 }}">

                </td>
                <td class="Basic-Table CellOverride-10 _idGenCellOverride-1">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable2_type }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="2">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable2_type2 }}">
                </td>
                <td class="Basic-Table CellOverride-10 _idGenCellOverride-1">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable3_type }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="2">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable3_type2 }}">
                </td>

            </tr>
            <tr class="Basic-Table _idGenTableRowColumn-9">
                <td class="first">
                    <p class="Basic-Paragraph ParaOverride-2"><span
                            class="Character-Style-3 CharOverride-32">Location</span></p>
                </td>
                <td class="Basic-Table CellOverride-10 _idGenCellOverride-1">
                     <input type="text" readonly  value="{{ @$comparables[0]->property_location }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="2">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable1_location }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="2">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable1_location2 }}">

                </td>
                <td class="Basic-Table CellOverride-10 _idGenCellOverride-1">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable2_location }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="2">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable2_location2 }}">
                </td>
                <td class="Basic-Table CellOverride-10 _idGenCellOverride-1">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable3_location }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="2">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable3_location2 }}">
                </td>
            </tr>
            <tr class="Basic-Table _idGenTableRowColumn-9">
                <td class="first">
                    <p class="Basic-Paragraph ParaOverride-2"><span
                            class="Character-Style-3 CharOverride-32">Site
                            Area (sq. ft.)</span></p>
                </td>
                <td class="Basic-Table CellOverride-10 _idGenCellOverride-1">
                     <input type="text" readonly  value="{{ @$comparables[0]->property_site_area }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="2">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable1_site_area }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="2">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable1_site_area2 }}">

                </td>
                <td class="Basic-Table CellOverride-10 _idGenCellOverride-1">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable2_site_area }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="2">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable2_site_area2 }}">
                </td>
                <td class="Basic-Table CellOverride-10 _idGenCellOverride-1">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable3_site_area }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="2">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable3_site_area2 }}">
                </td>
            </tr>
            <tr class="Basic-Table _idGenTableRowColumn-9">
                <td class="first">
                    <p class="Basic-Paragraph ParaOverride-2"><span
                            class="Character-Style-3 CharOverride-32">Improvements</span></p>
                </td>
                <td class="Basic-Table CellOverride-10 _idGenCellOverride-1">
                     <input type="text" readonly  value="{{ @$comparables[0]->property_improvements }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="2">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable1_improvements }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="2">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable1_improvements2 }}">

                </td>
                <td class="Basic-Table CellOverride-10 _idGenCellOverride-1">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable2_improvements }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="2">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable2_improvements2 }}">
                </td>
                <td class="Basic-Table CellOverride-10 _idGenCellOverride-1">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable3_improvements }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="2">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable3_improvements2 }}">
                </td>
            </tr>
            <tr class="Basic-Table _idGenTableRowColumn-8">
                <td class="first">
                    <p class="Basic-Paragraph ParaOverride-2"><span
                            class="Character-Style-3 CharOverride-32">Adjustments (Gross/Net)</span></p>
                </td>
                <td class="Basic-Table CellOverride-10 _idGenCellOverride-1">
                     <input type="text" readonly  value="{{ @$comparables[0]->property_adjustments }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="2">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable1_adjustments }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="2">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable1_adjustments }}">

                </td>
                <td class="Basic-Table CellOverride-10 _idGenCellOverride-1">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable2_location }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="2">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable2_location2 }}">
                </td>
                <td class="Basic-Table CellOverride-10 _idGenCellOverride-1">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable3_location }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-3" colspan="2">
                     <input type="text" readonly  value="{{ @$comparables[0]->comparable3_location2 }}">
                </td>
            </tr>
            <tr class="Basic-Table _idGenTableRowColumn-9">
                <td class="first">
                    <p class="Basic-Paragraph ParaOverride-2"><span
                            class="Character-Style-3 CharOverride-32">Adjusted
                            Values</span></p>
                </td>
                <td class="Basic-Table CellOverride-10"><input type="text"
                        value=" value="{{ @$comparables[0]->comparable2_adjust_price }}"></td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-2" colspan="4"><input
                        style="width:95%" type="text"
                        value="{{ @$comparables[0]->comparable2_adjust_price }}"></td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-2" colspan="2"><input
                        style="width:95%" type="text"
                        value="{{ @$comparables[0]->comparable3_adjust_price }}"></td>
            </tr>
            <tr class="Basic-Table _idGenTableRowColumn-9">
                <td class="first">
                    <p class="Basic-Paragraph ParaOverride-2"><span
                            class="Character-Style-3 CharOverride-32">Market
                            Adjustment</span></p>
                </td>
                <td class="Basic-Table CellOverride-10">
                     <input type="text" readonly  value="{{ @$comparables[0]->property_market_adjusted }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-2" colspan="4">
                     <input type="text" readonly  style="width:95%"
                        value="{{ @$comparables[0]->comparable1_market_adjusted }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-2" colspan="2">
                     <input type="text" readonly  style="width:95%"
                        value="{{ @$comparables[0]->comparable2_market_adjusted }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-2" colspan="2">
                     <input type="text" readonly  style="width:95%"
                        value="{{ @$comparables[0]->comparable3_market_adjusted }}">
                </td>
            </tr>
            <tr class="Basic-Table _idGenTableRowColumn-9">
                <td class="first">
                    <p class="Basic-Paragraph ParaOverride-2"><span
                            class="Character-Style-3 CharOverride-32">Adjust
                            Price</span></p>
                </td>
                <td class="Basic-Table CellOverride-10">
                     <input type="text" readonly  value="{{ @$comparables[0]->property_adjust_price }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-2" colspan="4">
                    <input style="width:95%" type="text"
                        value="{{ @$comparables[0]->comparable1_adjust_price }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-2" colspan="2">
                    <input style="width:95%" type="text"
                        value="{{ @$comparables[0]->comparable2_adjust_price }}">
                </td>
                <td class="Basic-Table CellOverride-11 _idGenCellOverride-2" colspan="2">
                    <input style="width:95%" type="text"
                        value="{{ @$comparables[0]->comparable3_adjust_price }}">
                </td>
            </tr>
            <tr class="Basic-Table _idGenTableRowColumn-10">
                <td class="Basic-Table CellOverride-12 _idGenCellOverride-2" colspan="2">
                    <p class="Basic-Paragraph ParaOverride-2"><span
                            class="Character-Style-3 CharOverride-32">Value
                            by Comparison</span></p>
                </td>
                <td class="Basic-Table CellOverride-13 _idGenCellOverride-2" colspan="4">
                    {{ @$comparables[0]->value_by_comparison }}
                </td>
            </tr>
        </tbody>
    </table>
@endif
<h3 style="text-align:center; font-weight:bold;color: #1b4925;">Average Assesed Per Sq ft x Site Area =
    Assessed Value</h3>
<div class="empty-space"></div>
<div class="empty-space"></div>

<div class="row">
    @if(@$comparable_notes->market_rent != "")
    <div class="col-md-4">
        <label class="label-only">Market Rent Required</label>
        @if (isset($features_subgrp))
            @foreach ($features_subgrp as $subgrp)
                @if ($subgrp->option_name == 'Market Rent Required' && $subgrp->type == 'checkbox' && $subgrp->multiselect_integer == 0)
                    <div class="custom-control custom-radio">
                        <input type="radio" id="market_rent_required{{ $subgrp->name }}"
                            @if (@$comparable_notes->market_rent == $subgrp->id) checked @endif name="market_rent_required"
                            class="custom-control-input" value="{{ $subgrp->id }}">
                        <label class="custom-control-label"
                            for="market_rent_required{{ $subgrp->name }}">{{ $subgrp->name }}</label>
                    </div>
                @endif
            @endforeach
        @endif
    </div>
    @endif
    @if(@$comparable_notes->subject_sold != "")
    <div class="col-md-4">
        <label class="label-only">Has the subject sold in the
            past 3 years?</label>
        @if (isset($features_subgrp))
            @foreach ($features_subgrp as $subgrp)
                @if (
                    $subgrp->option_name == 'Has the subject sold in past 3 years' &&
                        $subgrp->type == 'checkbox' &&
                        $subgrp->multiselect_integer == 0)
                    <div class="custom-control custom-radio">
                        <input type="radio" id="subject_sold{{ $subgrp->name }}"
                            @if (@$comparable_notes->subject_sold == $subgrp->id) checked @endif name="subject_sold"
                            class="custom-control-input" value="{{ $subgrp->id }}">
                        <label class="custom-control-label"
                            for="subject_sold{{ $subgrp->name }}">{{ $subgrp->name }}</label>
                    </div>
                @endif
            @endforeach
        @endif

    </div>
    @endif
    @if(@$comparable_notes->currently_listed != "")

    <div class="col-md-4"><label class="label-only">Currently Listed</label>
        @if (isset($features_subgrp))
            @foreach ($features_subgrp as $subgrp)
                @if ($subgrp->option_name == 'Currently Listed' && $subgrp->type == 'checkbox' && $subgrp->multiselect_integer == 0)
                    <div class="custom-control custom-radio">
                        <input type="radio" id="currently_listed{{ $subgrp->name }}"
                            @if (@$comparable_notes->currently_listed == $subgrp->id) checked @endif name="currently_listed"
                            class="custom-control-input" value="{{ $subgrp->id }}">
                        <label class="custom-control-label"
                            for="currently_listed{{ $subgrp->name }}">{{ $subgrp->name }}</label>
                    </div>
                @endif
            @endforeach
        @endif
    </div>
    <div class="empty-space"></div>
    @endif
    @if(@$comparable_notes->exposure != "")

    <div class="col-md-4">
        <label class="label-only">Exposure</label>
        @if (isset($features_subgrp))
            @foreach ($features_subgrp as $subgrp)
                @if ($subgrp->option_name == 'Exposure' && $subgrp->type == 'checkbox' && $subgrp->multiselect_integer == 0)
                    <div class="custom-control custom-radio">
                        <input type="radio" id="market_rent_required{{ $subgrp->name }}"
                            @if (@$comparable_notes->exposure == $subgrp->id) checked @endif name="exposure"
                            class="custom-control-input" value="{{ $subgrp->id }}">
                        <label class="custom-control-label"
                            for="market_rent_required{{ $subgrp->name }}">{{ $subgrp->name }}</label>
                    </div>
                @endif
            @endforeach
        @endif
    </div>
    @endif

</div>

<div class="empty-space"></div>

@if (@$comparable_notes->conclusions != '')
    <label class="label-only">Conclusions</label>
    <textarea rows="4" cols="50">{{ @$comparable_notes->conclusions }}</textarea></br>
    <div class="empty-space"></div>
@endif
@if (@$comparable_notes->sale_history_subject_property != '')
    <label class="label-only">Sale History of Subject Property</label>
    <textarea rows="4" cols="50">{{ @$comparable_notes->sale_history_subject_property }}</textarea></br>
    <div class="empty-space"></div>
@endif
@if (@$comparable_notes->additional_commentary_comparables != '')
    <label class="label-only">Additional Commentary and Comparables</label>
    <textarea rows="4" cols="50">{{ @$comparable_notes->additional_commentary_comparables }}</textarea></br>
    <div class="empty-space"></div>
@endif
@if (@$comparable_notes->reconciliation != '')
    <label class="label-only">Reconciliation</label>
    <textarea rows="4 cols="50">{{ @$comparable_notes->reconciliation }}</textarea></br>
    <div class="empty-space"></div>
@endif

@if ($valuation->show_in_pdf_cost == 1)
    <h2 class="client-details">DEPRECIATED REPLACEMENT COST APPROACH METHOD</h2>


    <label class="label-only">Source of Cost Data</label><br>
    <label><input type="checkbox"@if (@$valuation_cost->source == 'manual') checked @endif> Manual
    </label><br>
    <label><input type="checkbox" @if (@$valuation_cost->source == 'contractor') checked @endif>
        Contractor
    </label><br>
    <label><input type="checkbox" @if (@$valuation_cost->source == 'other') checked @endif> Other
    </label></br>
    <div class="empty-space"></div>


    <table class="table">
        <tr>
            <th></th>
            <th>Rate/sqft</th>
            <th>Total</th>
        </tr>
        <tr>
            <td><label>Building</label></td>
            <td><label><input type="text" readonly value="{{ @$valuation_cost->rate_sqft_building }}"></label>
            </td>
            <td><label><input type="text" readonly
                        value="$ {{ @number_format(@$valuation_cost->building * @$valuation_cost->rate_sqft_building) }}"></label>
            </td>
        </tr>
        <tr>
            <td><label>Garages & Patios</label></td>
            <td><label><input type="text" readonly value="{{ @$valuation_cost->rate_sqft_garages }}"></label>
            </td>
            <td><label><input type="text" readonly
                        value="$ {{ @number_format(@$valuation_cost->garages * @$valuation_cost->rate_sqft_garages) }}"></label>
            </td>
        </tr>
        <tr>
            <td><label>Basement</label></td>
            <td><label><input type="text" readonly value="{{ @$valuation_cost->rate_sqft_basement }}"></label>
            </td>
            <td><label><input type="text" readonly
                        value="$ {{ @number_format(@$valuation_cost->basement_cost * @$valuation_cost->rate_sqft_basement) }}"></label>
            </td>
        </tr>
        <tr>
            <td><label>Other Extra 1</label></td>
            <td><label><input type="text" readonly value="{{ @$valuation_cost->rate_sqft_extra_1 }}"></label>
            </td>
            <td><label><input type="text" readonly
                        value="$ {{ @number_format(@$valuation_cost->other_extra_1 * @$valuation_cost->rate_sqft_extra_1) }}"></label>
            </td>
        </tr>
        <tr>
            <td><label>Other Extra 2</label></td>
            <td><label><input type="text" readonly value="{{ @$valuation_cost->rate_sqft_extra_2 }}"></label>
            </td>
            <td><label><input type="text" readonly
                        value="$ {{ @number_format(@$valuation_cost->other_extra_2 * @$valuation_cost->rate_sqft_extra_2) }}"></label>
            </td>
        </tr>
        <tr>
            <td><label>Other Extra 3</label></td>
            <td><label><input type="text" readonly value="{{ @$valuation_cost->rate_sqft_extra_3 }}"></label>
            </td>
            <td><label><input type="text" readonly
                        value="$ {{ @number_format(@$valuation_cost->other_extra_3 * @$valuation_cost->rate_sqft_extra_3) }}"></label>
            </td>
        </tr>
        <tr>
            <td><label>Other Extra 4</label></td>
            <td><label><input type="text" readonly value="{{ @$valuation_cost->rate_sqft_extra_4 }}"></label>
            </td>
            <td><label><input type="text" readonly
                        value="$ {{ @number_format(@$valuation_cost->other_extra_4 * @$valuation_cost->rate_sqft_extra_4) }}"></label>
            </td>
        </tr>
    </table>
    {{-- @php dd(@$valuation_cost);@endphp --}}

    <label class="label-only">Total Replacement Cost</label><input type="text" readonly
        value="$ {{ @number_format(@$valuation_cost->total_replacement_cost) }}"></br>
    <div class="empty-space"></div>

    <label class="label-only">Less Accrued Depreciation @</label>

    <div class="row">
        <div class="col-md-6">
             <input type="text" readonly  value="$ {{ @number_format(@$valuation_cost->less_accrued_depreciation) }}">
        </div>
        <div class="col-md-6"><input type="text"
                value="$ {{ @number_format(@$valuation_cost->less_accrued_depreciation_total) }}"></br>
        </div>
    </div>
    <div class="empty-space"></div>
    <div class="empty-space"></div>
    <label class="label-only">Depreciated value building only Cost</label><input type="text" readonly
        value="$ {{ @number_format(@$valuation_cost->indicated_value) }}"></br>
    <div class="empty-space"></div>
    <label class="label-only">Improvements</label><input type="text" readonly
        value="$ {{ @number_format(@$valuation_cost->improvements) }}"></br>
    <div class="empty-space"></div>
    <label class="label-only">Sub Total(Improvements +
        Depreciated Building)</label><input type="text" readonly
        value="$ {{ @number_format(@$valuation_cost->sub_total) }}"></br>
    <div class="empty-space"></div>
    <label class="label-only">Indicated Value (Land
        (if applicable) + Building)</label><input type="text" readonly
        value="$ {{ @number_format(@$valuation_cost->indicated_value) }}"></br>
    <div class="empty-space"></div>

    <label class="label-only">Professional Fees %</label><input type="text" readonly
        value="$ {{ @number_format(@$valuation_cost->professional_fees) }}"></label></br>
    <div class="empty-space"></div>
    <label class="label-only">Total Indicated Value</label><input type="text" readonly
        value="$ {{ @number_format(@$valuation_cost->indicated_value) }}"></br>
    <div class="empty-space"></div>

    <label class="label-only">Comments</label>
    <textarea rows="4" cols="50">_</textarea></br>
    <div class="empty-space"></div>


    <h2 class="client-details">INCOME APPROACH / PROFITS METHOD</h2>
    <label class="label-only">Income</label>
    <div class="empty-space"></div>
    <div class="row">
        <div class="col-md-4">

            <label>Monthly Rent</label><input type="text" readonly value="{{ @$valuation_income->monthly_rent }}">
        </div>
        <div class="col-md-4">
            <label>Gross Annual</label><input type="text" readonly value="{{ @$valuation_income->gross_annual }}">
        </div>
        <div class="col-md-4">
            <label>Less Vacancy Allowance (%)</label><input type="text" readonly
                value="{{ @$valuation_income->less_vacancy_allowance }}">
        </div>
    </div>

    <div class="empty-space"></div>

    <label>Effective Gross</label><input type="text" readonly
        value="{{ @$valuation_income->effective_gross }}"></br>

    <div class="empty-space"></div>
    <div class="row">
        <div class="col-md-6">
            <label>Total Annual Land Tax</label><input type="text" readonly
                value="{{ @$valuation_income->total_annual_land_tax }}">
        </div>
        <div class="col-md-6">
            <label>Replacement Reserve</label><input type="text" readonly
                value="{{ @$valuation_income->replacement_reserve }}">
            </br>
            <div class="empty-space"></div>
        </div>

        <div class="col-md-6">
            <label>Insurance</label><input type="text" readonly value="{{ @$valuation_income->insurance }}">
            </br>
            <div class="empty-space"></div>
        </div>
        <div class="col-md-6">
            <label>Utilities</label><input type="text" readonly value="{{ @$valuation_income->utilities }}">
            </br>
            <div class="empty-space"></div>
        </div>


    </div>
    <div class="empty-space"></div>


    <label class="label-only">Total Expenses</label><input type="text" readonly
        value="{{ @$valuation_income->total_expenses }}"></br>
    <div class="empty-space"></div>
    <div class="row">
        <div class="col-md-4">

            <label>Net Before Depreciation</label><input type="text" readonly
                value="{{ @$valuation_income->net_before_despreciation }}">
        </div>
        <div class="col-md-4">
            <label>Capitalization Rate</label><input type="text" readonly
                value="{{ @$valuation_income->capitalization_rate }}">
        </div>
        <div class="col-md-4">
            <label>Capitalization Value</label><input type="text" readonly
                value="{{ @$valuation_income->capitalization_value }}"></br>
            <div class="empty-space"></div>
        </div>
    </div>

    <label>Comments on Income Approach</label>
    <textarea id="_idContainer12691" name="_idContainer12691" rows="4" cols="50">{{ @$valuation_income->comment_income_approach }}</textarea></br>
    <div class="empty-space"></div>
@endif

@if (@$comparable_notes->special_limitations != '')
    <h2 class="client-details">CERTIFICATION</h2>
    <label class="label-only">Special Limitations</label>
    <textarea value="_idContainer126921" name="_idContainer126921" rows="4" cols="50">{{ @$comparable_notes->special_limitations }}</textarea></br>
    <div class="empty-space"></div>
@endif
@if (@$comparable_notes->statement_limiting_conditions != '')
    <label class="label-only">Statement of Limiting Conditions</label>
    <textarea id="_idContainer126921" name="_idContainer126921" rows="4" cols="50">{{ @$comparable_notes->statement_limiting_conditions }}</textarea></br>
    <div class="empty-space"></div>
@endif

<div class="row">
    @if (@$comparable_notes->assumptions_living_conditions  != "")
    <div class="col-md-4">
        <label class="label-only">Extraordinary Assumptions & Limiting Conditions</label>
        <label><input type="checkbox" @if (@$comparable_notes->assumptions_living_conditions == 'yes') checked @endif>
            Yes </label>
        <label><input type="checkbox" @if (@$comparable_notes->assumptions_living_conditions == 'no') checked @endif>
            No </label>
    </div>
@endif
@if (@$comparable_notes->hypothetical_conditions  != "")

    <div class="col-md-4">
        <label class="label-only">Hypothetical Conditions</label>
        <label><input type="checkbox" @if (@$comparable_notes->hypothetical_conditions == 'yes') checked @endif>
            Yes </label>
        <label><input type="checkbox" @if (@$comparable_notes->hypothetical_conditions == 'no') checked @endif>
            No </label>
    </div>
@endif
@if (@$comparable_notes->jursidical_exception  != "")
    <div class="col-md-4">
        <label class="label-only">Jursidical Exception</label>
        <label><input type="checkbox" @if (@$comparable_notes->jursidical_exception == 'yes') checked @endif>
            Yes </label>
        <label><input type="checkbox" @if (@$comparable_notes->jursidical_exception == 'no') checked @endif>
            No </label>
    </div>
@endif
</div>

</br>
<div class="empty-space"></div>
{{-- @php dd(@$comparable_notes); @endphp --}}

@if (@$comparable_notes->certification_statement != '')
    <label class="label-only">Certification Text</label>
    <textarea id="_idContainer126923" name="_idContainer126923" rows="4" cols="50">{{ @$comparable_notes->certification_statement }}</textarea></br>
    <div class="empty-space"></div>
@endif
@if (@$comparable_notes->supervisiory_appraiser_certification != '')
    <label class="label-only"> Supervisory Appraiser’s Certification</label>
    <textarea name="_idContainer126926" rows="4" cols="50">{{ @$comparable_notes->supervisiory_appraiser_certification }}</textarea>

    </br>
    <div class="empty-space"></div>
@endif

<h2 class="client-details">Property Details</h2>
<div class="client-details-tb1">
    <div class="row">
        @if (@$applicant[0]->applicant_first_name != '')
        <div class="col-md-6"><label class="green-label">Clients</label>
                 <input type="text" readonly  value="{{ @$applicant[0]->applicant_first_name }}"
                    placeholder="First name">
        </div>
        @endif
        @if (@$applicant[0]->applicant_last_name != '')
            <div class="col-md-6">
                <label class="green-label">&nbsp;</label><input type="text" readonly
                    value="{{ @$applicant[0]->applicant_last_name }}" placeholder="Last name">
            </div>
        @endif
    </div>

</div>


<div class="client-details-tb2">
    <div class="row">
        @if (@$property->property_street_address != '')
        <div class="col-md-4"><label class="green-label" style="padding-right:40px;">Address</label>
            <textarea rows="4" cols="50">{{ @$property->property_street_address }}</textarea>
        </div>
        @endif

        <div class="col-md-4">
            @if (@$property->property_no != '')
            <label class="green-label">Property #</label>
             <input type="text" readonly  value="{{ @$property->property_no }}">
            <div class="empty-space"></div>
            @endif
            @if (@$property->property_city != '')
            <label class="green-label">City </label>
             <input type="text" readonly  value="{{ @$property->property_city }}">
             @endif
        </div>
        <div class="col-md-4">
            @if (@$property->property_apartment_no != '')
            <label class="green-label">Apt # </label>
             <input type="text" readonly  value="{{ @$property->property_apartment_no }}">
            <div class="empty-space"></div>
            @endif
            @if (@$property->property_parish != '')
            <label class="green-label">Parish </label>
             <input type="text" readonly  value="{{ @$property->property_parish }}">
             @endif
        </div>
    </div>
</div>


<div class="client-details-tb2">
    <div class="row">
        @if (@$property->property_latitude != '')
        <div class="col-md-3"> <label class="green-label">Latitude</label>
             <input type="text" readonly  value="{{ @$property->property_latitude }}">
        </div>
        @endif
        @if (@$property->property_longitude != '')
        <div class="col-md-3"> <label class="green-label">Longitude </label>
             <input type="text" readonly  value="{{ @$property->property_longitude }}">
        </div>
        @endif
        @if (@$property->property_county != '')
        <div class="col-md-6"> <label class="green-label">Country </label><br>
             <input type="text" readonly  value="{{ @$property->property_county }}">
        </div>
        @endif
    </div>
</div>

<p>As a result of my appraisal and analysis of all applicable data and relevant factors, it is my conclusion
    that the value of the
    interest in the subject property as of:</p>
<div class="row">
    @if (@$valuation->date != '')
    <div class="col-md-6">
        <label class="label-only">Date of Valuation </label><br>
         <input type="text" readonly  value="{{ @$valuation->date }}">
    </div>
    @endif
    @if (@$comparable_notes->valuation_date != '')
    <div class="col-md-6">
        <label class="label-only">Effective Date of Appraisal </label><br>
         <input type="text" readonly  value="{{ @$comparable_notes->valuation_date }}">
    </div>
    @endif
</div>
<div class="empty-space"></div>

<label class="label-only">AS-IS </label>
<div class="row">
    <div class="col-md-6">
         <input type="text" readonly  id="_idContainer910702" name="_idContainer910702">
    </div>
    @if (@$comparables[0]->value_by_comparison  != '')
    <div class="col-md-6">
        <input type="text" readonly  value="{{ @$comparables[0]->value_by_comparison }}"
            placeholder="Value by Comparison">
    </div>
    @endif
</div>
</br>
<div class="empty-space"></div>
<div class="row">
    <div class="col-md-6">
        <label class="label-only">UPON COMPLETION </label><br>
        <input type="text" readonly >
    </div>

    <div class="col-md-6">
        <input type="text" readonly>
    </div>
</div>
<div class="empty-space"></div>

<h2>INSURANCE REINSTATEMENT VALUE</h2>

<label class="label-only">AS-IS </label>

<div class="row">
    <div class="col-md-6">
         <input type="text" readonly  value="{{ @$valuation_income->insurance }}">
    </div>

    <div class="col-md-6">
        <input type="text" readonly>
    </div>
</div>
<div class="empty-space"></div>

<label class="label-only">UPON COMPLETION </label>
<div class="row">
    <div class="col-md-6">
         <input type="text" readonly>
    </div>

    <div class="col-md-6">
         <input type="text" readonly >
    </div>
</div></br>
<div class="empty-space"></div>

</br>
<div class="empty-space"></div>
{{-- @php dd(@$valuation);@endphp --}}

<table class="table">
    <tr>
        <td><label><span class="">APPRAISER SIGNATURE:</span></label></td>
        <td colspan="4">
            <span>
                @if ($appraiser_sign != null)
                    <img src="{{ $appraiser_sign->avatar }}" width="50px">
                @else
                    Locked
                @endif
            </span>
        </td>
        <td class=""><label><span class="">SUPERVISOR SIGNATURE:</span></label></td>
        <td colspan="4">
            <span>
                @if ($superwiser_sign != null)
                    <img src="{{ $superwiser_sign->avatar }}" width="50px">
                @else
                    Locked
                @endif
            </span>
        </td>
    </tr>
    <tr>
        @if(@$appraise[0]->appraiser_first_name != "")

        <td><label><span class="">NAME: </span></label></td>
        <td colspan="4">
             <input type="text" readonly  value="{{ @$appraise[0]->appraiser_first_name }}">
        </td>
        @endif
        @if(@$appraise[0]->appraiser_first_name != "")

        <td class=""><label><span class="">NAME: </span></label></td>
        <td colspan="4">
             <input type="text" readonly  value="{{ @$supervisor[0]->appraiser_first_name }}">
        </td>
        @endif

    </tr>
    <tr>
        <td><label><span class="">DESIGNATION </span></label></td>
        <td colspan="4">
             <input type="text" readonly  value="Appraiser">
        </td>
        {{-- <td><label><span>MEMBER
                        #</span></label></td>
            <td><input type="text" id="_idContainer0440" name="_idContainer0440"></td> --}}

        <td><label><span class="">DESIGNATION </span></label></td>
        <td colspan="4">
             <input type="text" readonly  value="Supervisor">
        </td>
        {{-- <td> <label>
                    <span>MEMBER #</span></label></td>
            <td>
                 <input type="text" readonly  id="_idContainer0430" name="_idContainer0430">
            </td> --}}
    </tr>
    <tr>
        <td><label><span class="">DATE SIGNED: </span></label></td>
        <td colspan="4">
             <input type="text" readonly  value="<?php echo date('Y-m-d'); ?>">
        </td>
        <td class=""><label><span class="">DATE SIGNED:</span></label></td>
        <td colspan="4">
             <input type="text" readonly  value="<?php echo date('Y-m-d'); ?>">
        </td>
    </tr>
    <tr>
        <td class=""><label><span class="">DATE OF INSPECTION: </span></label></td>
        <td colspan="4">
             <input type="text" readonly  value="<?php echo date('Y-m-d'); ?>">
        </td>
        <td><label><span class="">DATE OF INSPECTION: </span></label></td>
        <td colspan="4">
             <input type="text" readonly  value="<?php echo date('Y-m-d'); ?>">
        </td>
    </tr>
    <tr>
        <td><label><span class="">LICENSE INFO (where applicable):</span></label> </td>
        <td colspan="1">
            <textarea id="_idContainer0540" name="_idContainer0540" rows="4" cols="50"></textarea>
        </td>
        <td><label><span class="">LICENSE INFO (where applicable):</span></label></td>
        <td colspan="4">
            <textarea id="_idContainer054220" name="_idContainer054220" rows="4" cols="50"></textarea><label>
        </td>
    </tr>
</table>


<h2 class="client-details">CLIENT DETAILS</h2>
<div class="row">
    @if (@$clients[0]->client_first_name != '')
        <div class="col-md-6">
            <div class="form-group">
                <label class="green-label">Clients</label>
                 <input type="text" readonly  value="{{ @$clients[0]->client_first_name }}">
            </div>
        </div>
    @endif
    @if (@$clients[0]->client_last_name != '')
        <div class="col-md-6">
            <div class="form-group">
                <label class="green-label">&nbsp;</label>
                 <input type="text" readonly  value="{{ @$clients[0]->client_last_name }}">
            </div>
        </div>
    @endif
</div>
<div class="client-details-tb2">
    <div class="row">
        @if (@$clients[0]->client_company_name != '')
            <div class="col-md-5"><label class="green-label" style="padding-right:40px;">Company</label>
                 <input type="text" readonly  value="{{ @$clients[0]->client_company_name }}">
            </div>
        @endif
        @if (@$clients[0]->client_phone != '')
            <div class="col-md-4">
                <label class="green-label">Phone</label>
                 <input type="text" readonly  value="{{ @$clients[0]->client_phone }}">
            </div>
        @endif
        @if (@$clients[0]->client_email != '')
            <div class="col-md-3">
                <label class="green-label">Email </label>
                 <input type="text" readonly  value="{{ @$clients[0]->client_email }}">
            </div>
        @endif
    </div>
</div>

<h2 class="client-details">APPRAISER DETAILS</h2>
<div class="client-details-tb1">
    <div class="row">
        @if (@$appraise[0]->appraiser_first_name != '')
            <div class="col-md-6"><label class="green-label">Appraiser</label>
                 <input type="text" readonly  value="{{ @$appraise[0]->appraiser_first_name }}">
            </div>
        @endif
        @if (@$appraise[0]->appraiser_last_name != '')
            <div class="col-md-6">
                <label class="green-label">&nbsp;</label>
                 <input type="text" readonly  value="{{ @$appraise[0]->appraiser_last_name }}">
            </div>
        @endif
    </div>
</div>
<div class="client-details-tb2">
    <div class="row">
        @if (@$appraise[0]->appraiser_company_name != '')
            <div class="col-md-5"><label class="green-label" style="padding-right:40px;">Company</label>
                 <input type="text" readonly  value="{{ @$appraise[0]->appraiser_company_name }}">
            </div>
        @endif
        @if (@$appraise[0]->appraiser_phone != '')
            <div class="col-md-4"><label class="green-label">Phone</label>
                 <input type="text" readonly  value="{{ @$appraise[0]->appraiser_phone }}">
            </div>
        @endif
        @if (@$appraise[0]->appraiser_email != '')
            <div class="col-md-3">
                <label class="green-label">Email </label>
                 <input type="text" readonly  value="{{ @$appraise[0]->appraiser_email }}">
            </div>
        @endif
    </div>
</div>
<div class="client-details-tb2">
    <div class="row">
        @if (@$appraise[0]->appraiser_address != '')
        <div class="col-md-4"><label class="green-label" style="padding-right:40px;">Address</label>
            <textarea name="_idContainer859" rows="4" cols="50">{{ @$appraise[0]->appraiser_address }} </textarea>
        </div>
        @endif
         @if (@$appraise[0]->appraiser_city != '')
        <div class="col-md-4"><label class="green-label">City</label><br>
            <input type="text" readonly value="{{ @$appraise[0]->appraiser_city }} " >
        </div>
        @endif
        <div class="col-md-4">
            @if (@$appraise[0]->appraiser_parish != '')

            <div><label class="green-label">Parish </label>
                <input type="text" readonly value="{{ @$appraise[0]->appraiser_parish }} "></div></br />
                    @endif

                    @if (@$appraise[0]->appraiser_country != '')

            <div><label class="green-label">Country </label>
                <input type="text" readonly value="{{ @$appraise[0]->appraiser_country }} "></div>
                    @endif

        </div>
    </div>
</div>

</br>
<div class="empty-space"></div>

<label class="green-label">Photos</label>
<div class="img-uploads">

    <div class="row">
        @if ($valuation->images != '')
            @foreach (json_decode($valuation->images) as $image)
                <div class="col-md-4">
                    {{-- <input type="checkbox" name="visible_to_outputs[2132]" value="1" checked="" tabindex="206"> --}}
                    <a href="javascript:;" data-id="{{ $image->image }}" class="picture-delete">
                        <i class="simple-icon-close"></i>
                    </a>
                    <a href="{{ $image->image }}" class="big-image-link" target="_blank">
                        <img src="{{ $image->image }}" class="bordered lazy-img"
                            data-id="{{ $image->image }}" alt="" width="100%" height="100"
                            style="display: inline;height:100%">
                    </a>
                </div>
            @endforeach
        @endif
    </div>

</div>

@if(@$property->property_latitude != "")
<h2 class="client-details" style="page-break-before: always;">LOCATION MAP</h2>
<img src="https://maps.googleapis.com/maps/api/staticmap?center={{ @$property->property_latitude }},{{ @$property->property_longitude }}&zoom=15&size=600x400&maptype=roadmap&markers=color:red%7Clabel:%7C{{ @$property->property_latitude }},{{ @$property->property_longitude }}&markers=color:red%7Clabel:G%7C{{ @$property->property_latitude }},{{ @$property->property_longitude }}&markers=color:red%7Clabel:C%7C{{ @$property->property_latitude }},{{ @$property->property_longitude }}&key=AIzaSyAHUdAPQxPuUCVtf47siqKkruTavMu8mT4"
    style="width: 100%;margin-bottom:40px;">
@endif

<div class="client-details-tb1">
    <div class="row">
        @if(@$clients[0]->client_first_name != "")

        <div class="col-md-6"><label>Clients</label>
             <input type="text" readonly  value="{{ @$clients[0]->client_first_name }}" placeholder="First name">
        </div>
        @endif
        @if(@$clients[0]->client_last_name != "")
        <div class="col-md-6">
            <label>&nbsp;</label>
            <input type="text" readonly value="{{ @$clients[0]->client_last_name }}" placeholder="Last name">
        </div>
        @endif
    </div>

</div>
    {{-- @php dd(@$clients[0]);@endphp --}}

<div class="client-details-tb2">
    <div class="row">
        @if(@$clients[0]->client_address != "")
        <div class="col-md-4"><label style="padding-right:40px;">Address</label>
            <textarea id="_idContainer98591" name="_idContainer98591" rows="4" cols="50">{{ @$clients[0]->client_address }}</textarea>
        </div>
        @endif
        {{-- @if(@$clients[0]->client_last_name != "")

        <div class="col-md-4">
            <label>Property #</label><input type="text" readonly value="{{ @$clients[0]->client_city }}"
                name="_idContainer9121">
            <div class="empty-space"></div><label>City </label><input type="text" readonly
                value="{{ @$clients[0]->client_city }}" name="_idContainer9132">
        </div> --}}
        {{-- @endif --}}
        <div class="col-md-4">
            @if(@$clients[0]->client_city != "")
            <label>City </label><input type="text" readonly value="{{ @$clients[0]->client_city }}"
                name="_idContainer9131"></br />
            <div class="empty-space"></div>

                @endif
            @if(@$clients[0]->client_parish != "")

            <label>Parish </label><input type="text" readonly
                value="{{ @$clients[0]->client_parish }}" name="_idContainer9133">
                @endif
        </div>
    </div>
</div>


<div class="client-details-tb2">
    <div class="row">
        @if (@$clients[0]->latitude != '')
            <div class="col-md-3"> <label>Latitude</label>  <input type="text" readonly
                    value="{{ @$clients[0]->latitude }}" name="_idContainer9140"></div>
        @endif
        @if (@$clients[0]->longitude != '')
            <div class="col-md-3"> <label>Longitude </label><input type="text" readonly
                    value="{{ @$clients[0]->longitude }}" name="_idContainer9143"></div>
        @endif
        @if (@$clients[0]->client_country != '')

        <div class="col-md-6"> <label>Country </label><input type="text" readonly
                value="{{ @$clients[0]->client_country }}" name="_idContainer9147"></div>
                @endif
    </div>
</div>

</br>
<div class="empty-space"></div>

@if($valuation->plot_plan_image != "")
<label style="page-break-before: always;">Display Plot Plan</label><br>
<img src="{{ $valuation->plot_plan_image }}" width="500"
    style="text-align:center;width:100%;margin-top:30px;" />
    @endif
{{-- <textarea id="_idContainer054520" name="_idContainer054520" rows="10" cols="50"> --}}

{{-- </textarea> --}}
<div class="empty-space"></div>
{{-- <div class="img-uploads">Apparently something goes here

        <input type="file" name="fileToUpload" id="fileToUpload">
    </div> --}}

</body>
<script>
    setTimeout(function() {
        window.print();
    }, 1500);
</script>

</html>
