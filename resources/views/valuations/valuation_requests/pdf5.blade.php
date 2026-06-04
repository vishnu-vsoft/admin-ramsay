<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
    <title>Valuations</title>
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
    <span> </span><span class="underline pl-4 caption_no"></span>
    <span></span><span class="underline pl-4 caption_no"></span>
</div>

<div class="content-title title-1">CERTIFICATION</div>
<table class="content" border="1">
    <tr>
        <td class="content-title-td" rowspan="4">
        </td>
        <td class="table-content" style="height: 130px;">
            <div>
                <p class="fw-b">
                    EXTRAORDINARY ASSUMPTIONS & LIMITING CONDITIONS
                </p>
                <div class="check-row">
                    <span class="check-col-1">
                        An extraordinary assumption or limiting condition has ben invoked in his appraisal report.
                    </span>
                    <span class="check-col-2"><input type="checkbox" @if(@$comparable_notes->assumptions_living_conditions=='yes') checked @endif> Yes</span>
                    <span class="check-col-3"><input type="checkbox" @if(@$comparable_notes->assumptions_living_conditions=='no') checked @endif> No</span>
                    <span class="check-col-4">
                        If yes, see attached addendum. _________________________________
                    </span>
                </div>
            </div>
            <div>
                <p>
                    HYPOTHETICAL CONDITION
                </p>
                <div class="check-row">
                    <span class="check-col-1">
                        An hypothetical condition has been invoked in this appraisal report.
                    </span>
                    <span class="check-col-2"><input type="checkbox" @if(@$comparable_notes->hypothetical_conditions=='yes') checked @endif> Yes</span>
                    <span class="check-col-3"><input type="checkbox" @if(@$comparable_notes->hypothetical_conditions=='no') checked @endif> No</span>
                    <span class="check-col-4">
                        If yes, see attached addendum. _________________________________
                    </span>
                </div>
            </div>
            <div>
                <p>
                    JURISDICTIONAL EXCEPTION
                </p>
                <div class="check-row">
                    <span class="check-col-1">
                        An jurisdictional exception has been invoked in this appraisal report.
                    </span>
                    <span class="check-col-2"><input type="checkbox" @if(@$comparable_notes->jursidical_exception=='yes') checked @endif> Yes</span>
                    <span class="check-col-3"><input type="checkbox" @if(@$comparable_notes->jursidical_exception=='no') checked @endif> No</span>
                    <span class="check-col-4">
                        If yes, see attached addendum. _________________________________
                    </span>
                </div>
            </div>
        </td>
    </tr>
    <tr>
        <td class="table-content" style="height: 200px;">
            <p>
                I certify that, to the best of my knowledge and belief.
            </p>
            <p>
                1. The statements of fact contained in this report are true and correct.
            </p>
            <p>
                2. The reported analyses, opinions and conclusions are limited only by the reported assumptions and limiting conditions amd are my personal, impartial and unbiased professional analyses, opinions and conclusions.
            </p>
            <p>
                3. I have no past, present or prospective interest or bias with respect to the property that is the subject of this report and no personal interest or bias with respect to the parties involved with this assignment, except as specified herein.
            </p>
            <p>
                4. My engagement in this assignment is not contingent upon developing or reporting a predetermined result, upon the amount of value estimate, upon a direction in value that favours the cause of the client, upon the attainment of a stipulated result or the occurrence of a subsequent event.
            </p>
            <p>
                5. My analyses, opinions and conclusions were developed, and this report has been prepared, in conformity local standards of professional practice.
            </p>
            <p>
                6. I have the knowledge and experience to complete this assignment competently.
            </p>
            <p>
                7. All mandatory Continuing Professional Development Program required by my designation have been fulfilled as at the date of this report.
            </p>
        </td>
    </tr>
    <tr>
        <td class="table-content" style="height: 100px;">
            <p class="fw-b">
                SUPERVISORY APPRAISER1S CERTIFICATION
            </p>
            <p>
                {{@$comparable_notes->supervisiory_appraiser_certification}}
            </p>
        </td>
    </tr>
    <tr>
        <td class="table-content" style="height: 530px;">
            <p class="fw-b">
                PROPERTY IDENTIFICATION
            </p>
            <div class="py-2">
                <div class="under-row">
                    <span class="under-col-1">
                        PROPERTY ADDRESS:
                    </span>
                    <span class="under-col-2 underline">
                        {{@$property->property_city}}  {{@$property->property_region}} {{@$property->property_county}}
                    </span>
                </div>
            </div>
            <div class="py-2">
                <div class="under-row">
                    <span class="under-col-1">
                        CITY:
                    </span>
                    <span class="under-col-21 underline">
                        {{@$property->property_city}}
                    </span>
                    <span class="under-col-22">
                        REGION:
                    </span>
                    <span class="under-col-23 underline">
                     {{@$property->property_region}}
                    </span>
                    <span class="under-col-24">
                        COUNTY:
                    </span>
                    <span class="under-col-25 underline">
                        {{@$property->property_county}}
                    </span>
                </div>
            </div>
            <div class="py-2">
                <div class="under-row">
                    <span class="under-col-1">
                        LEGAL DESCRIPTION:
                    </span>
                    <span class="under-col-2 underline">
                        {{$valuation->legal_decription}}
                    </span>
                </div>
            </div>
            <p style="font-size: 8px">
                AS A RESULT OF MY APPRAISAL AND ANALYSIS OF ALL APPLICABLE DATA AND RELEVANT FACTORS, IT IS MY CONCLUSION THAT THE MARKET VALUE OF THE INTEREST IN THE SUBJECT PROPERTY
            </p>
            <div>
                <div class="under-row">
                    <span class="py-1">
                        AS OF:
                    </span>
                    <span class="under-col-31 underline">
                        <?php echo date('Y-m-d')?>
                    </span>
                    <span class="py-1">
                        (Effective Date of the Appraisal) IS
                    </span>
                    <span class="py-1">
                        <input type="checkbox" checked> As Is
                    </span>
                    <span class="under-col-32 underline">

                    </span>
                    <span class="py-1">
                        <input type="checkbox" checked> As Complete
                    </span>
                    <span class="under-col-33 underline">

                    </span>
                </div>
            </div>

            <span class="w-full underline"  style="height: 12px">
            </span>

            <div style="margin-top: 44px">
                <span style="width: 350px; display: inline-block; margin: 8px">
                    <div style="border: solid 1px; padding: 4px; width: 350px;">
                        <span style="height: 40px; width: 40px; display: inline-block; vertical-align: bottom">
                            APPRAISER SIGNATURE:
                        </span>
                        <div style="text-align: right">
                            Locked
                        </div>
                    </div>
                    <div class="py-2">
                        <span>
                            Appraiser Password:
                        </span>
                        <span>

                        </span>
                    </div>
                    <div class="py-1">
                        <span>
                            Name:
                        </span>
                        <span class="underline appraiser_name">
{{@$appraise[0]->appraiser_first_name}} {{@$appraise[0]->appraiser_last_name}}
                        </span>
                    </div>
                    <div class="py-1">
                        <span>
                            DESIGNATION
                        </span>
                        <span class="underline appraiser_designation">

                        </span>
                        <span>
                            Member #
                        </span>
                        <span class="underline appraiser_member">

                        </span>
                    </div>
                    <div class="py-1">
                        <span>
                            DATE SIGNED:
                        </span>
                        <span class="underline appraiser_date_signed">
                            <?php echo date('Y-m-d')?>
                        </span>
                    </div>
                    <div class="py-1">
                        <span>
                            DATE OF INSPECTION:
                        </span>
                        <span class="underline appraiser_date_inspection">
                            <?php echo date('Y-m-d')?>
                        </span>
                    </div>
                    <div class="py-1">
                        <span>
                            LICENSE INFO (where applicable)
                        </span>
                        <span class="underline appraiser_license">

                        </span>
                    </div>
                    <div>
                        <p style="font-size: 8px">
                            NOTE: For this appraisal to be valid, an original or a password protected digital signature is required.
                        </p>
                    </div>
                </span>
                <span style="width: 350px; position: absolute;  margin-left:16px; top: -36px">
                    <div style="border: solid 1px; padding: 4px; width: 350px;">
                        <span style="height: 40px; width: 40px; display: inline-block; vertical-align: bottom">
                            SUPERVISOR SIGNATURE:
                        </span>
                        <div style="text-align: right">
                            Locked
                        </div>
                    </div>
                    <div class="py-2">
                        <span >
                            Supervisor Password:
                        </span>
                        <span>

                        </span>
                    </div>
                    <div class="py-1">
                        <span >
                            Name:
                        </span>
                        <span class="underline appraiser_name">
{{@$supervisor[0]->supervisor_first_name}} {{@$supervisor[0]->supervisor_last_name}}
                        </span>
                    </div>
                    <div class="py-1">
                        <span >
                            DESIGNATION
                        </span>
                        <span class="underline appraiser_designation">

                        </span>
                        <span class="py-1">
                            Member #
                        </span>
                        <span class="underline appraiser_member">

                        </span>
                    </div>
                    <div class="py-1">
                        <span >
                            DATE SIGNED:
                        </span>
                        <span class="underline appraiser_date_signed">
                           <?php echo date('Y-m-d')?>
                        </span>
                    </div>
                    <div class="py-1">
                        <span>
                            DATE OF INSPECTION:
                        </span>
                        <span class="underline appraiser_date_inspection">
                     <?php echo date('Y-m-d')?>
                        </span>
                    </div>
                    <div class="py-1">
                        <span>
                            LICENSE INFO (where applicable)
                        </span>
                        <span class="underline appraiser_license">

                        </span>
                    </div>
                    <div>
                        <p style="font-size: 8px">
                            NOTE: For this appraisal to be valid, an original or a password protected digital signature is required.
                        </p>
                    </div>
                </span>
                <p class="fw-b">
                    ATTACHMENTS:
                </p>
                <div class="check-row attach-checklist">
                    @if(isset($attachment))
                        @for($j=0;$j<5;$j++)
                            @php
                                $selected ='';
                            @endphp
                            @if(@$attachments->attachments!='' || @$attachments->attachments!=NULL)
                                @for($i=0;$i<@(count(@$attachments->attachments));$i++)
                                    @php
                                        if(@$attachments->attachments[$i]->id==$attachment[$j]->id)
                                        {
                                        $selected = 'checked';
                                        break;
                                        }
                                    @endphp
                                @endfor
                            @endif
                    <span>
                        <input type="checkbox" {{$selected}}>
                        <span class="check-item">{{$attachment[$j]->name}}</span>
                    </span>
                        @endfor
                    @endif
                </div>
                <div class="check-row attach-checklist">
                    @if(isset($attachment))
                        @for($j=5;$j<count($attachment);$j++)
                            @php
                                $selected ='';
                            @endphp
                            @if(@$attachments->attachments!='' || @$attachments->attachments!=NULL)
                                @for($i=0;$i<@(count(@$attachments->attachments));$i++)
                                    @php
                                        if(@$attachments->attachments[$i]->id==$attachment[$j]->id)
                                        {
                                        $selected = 'checked';
                                        break;
                                        }
                                    @endphp
                                @endfor
                            @endif
                            <span>
                        <input type="checkbox" {{$selected}}>
                        <span class="check-item">{{$attachment[$j]->name}}</span>
                    </span>
                        @endfor
                    @endif
                    <span>
                        <input type="checkbox">
                        <span class="underline check-item">_</span>
                    </span>
                    <span>
                        <input type="checkbox">
                        <span class="underline check-item">_</span>
                    </span>
                    <span>
                        <input type="checkbox">
                        <span class="underline check-item">_</span>
                    </span>
                    <span>
                        <input type="checkbox">
                        <span class="underline check-item">_</span>
                    </span>
                </div>
                <div class="check-row">
                    <input type="checkbox">
                    <span class="underline" style="width: 720px; display: inline-block">
                         _
                    </span>
                </div>
            </div>
        </td>
    </tr>
</table>
<table>
    <tr>
        <td style="width: 340px"><div class="text-left">Page 5 of 10</div></td>
        <td><div class="text-center"></div></td>
        <td style="width: 340px"><div class="text-right"></div></td>
    </tr>
</table>

</body>




</html>
