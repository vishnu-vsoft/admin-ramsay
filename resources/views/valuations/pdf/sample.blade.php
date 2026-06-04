<!DOCTYPE html>
<html>
<title>W3.CSS</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
    /* ==========================================================================
   Author's custom styles
   ========================================================================== */
    /* ==========================================================================
   Author's custom styles
   ========================================================================== */


    .fl {
        float: left;
    }

    .lh {
        line-height: .5
    }

    .col-md-6 {
        width: 48.9%;
    }

    .col-sm-3 {
        width: 22.9%;
    }

    .col-sm-9 {
        width: 73.9%;
    }

    .col-sm-12 {
        width: 98.9%;
    }

    .col-sm-7 {
        width: 57.9%;
    }

    .col-sm-5 {
        width: 40%;
    }

    p {
        text-transform: uppercase;
        font-size: 10px !important
    }

    body {
        color: #000;
        margin: 0 0 10px;
        font-weight: 600;
    }

    .section {
        padding: 50px 0
    }

    .doted-line {
        font-size: 10px;
        font-weight: normal;
        display: inline-block;
        width: 60%;
        border-bottom: 1px dashed #000;
    }

    #side-heading {
        position: relative;
        border-spacing: 10px 0px;
    }





    #side-heading .side-list {
        clear: both;
    }

    .side-list .doted-line {
        width: 100%
    }

    .side-list p {
        text-transform: uppercase;
    }

    #side-heading .side-list ul {
        width: 150px;
        padding: 0;
        list-style: none;
        margin: 0;
    }

    .f-s-10 {
        line-height: 16px !important;
        font-size: 10px !important;
    }

    .small-text {
        font-size: 10px !important;
        line-height: 24px;
    }

    .subject .side-list {
        margin-left: 20px !important;
    }

    .subject .m-l-0 {
        margin-left: 0px !important;
    }

    .p-l-10 {
        padding-left: 10px !important;
    }

    .p-l-0 {
        padding-left: 0px !important;
    }

    .m-l-10 {
        margin-left: 10px !important;
    }

    .m-l-0 {
        margin-left: 0px !important;
    }

    .m-0 {
        margin: 0px !important;
    }

    .p-0 {
        padding: 0px !important;
    }

    /* The standalone checkbox square*/
    .checkbox {
        width: 10px;
        height: 10px;
        border: 1px solid #000;
        display: inline-block;
    }

    /* This is what simulates a checkmark icon */
    .checkbox.checked:after {
        content: '';
        display: block;
        width: 3px;
        height: 9px;
        position: relative;
        top: -2px;
        left: 4px;
        border: solid #000;
        border-width: 0 1px 1px 0;
        transform: rotate(45deg);
    }

    .rotate {
        text-transform: uppercase;
        position: absolute;
        left: -125px;
        transform: rotate(-90deg);
        font-size: 16px;
        top: 190px;
        color: #7575;
        border: 1px solid #000;
        border-right: 0px !important;
        border-left: 0px !important;
        background-color: #eaeaea;
        padding: 7px 30px 7px 30px;
    }

    .rotate2 {
        text-transform: uppercase;
        position: absolute;
        left: -75px;
        transform: rotate(-90deg);
        font-size: 16px;
        top: 680px;
        color: #7575;
        border: 1px solid #000;
        border-right: 0px !important;
        border-left: 0px !important;
        background-color: #eaeaea;
        padding: 7px 130px 7px 130px;
    }

    .rotate3 {
        text-transform: uppercase;
        position: absolute;
        left: -115px;
        transform: rotate(-90deg);
        font-size: 16px;
        top: 150px;
        color: #7575;
        border: 1px solid #000;
        border-right: 0px !important;
        border-left: 0px !important;
        background-color: #eaeaea;
        padding: 7px 30px 7px 30px;
    }
</style>








<div class="invoice-box">
    <table cellpadding="0" cellspacing="0" style="width: 100%;line-height: inherit;text-align: left;">

        <tr>
            <td colspan="6">
                <p>Client Reference Number: <span class="doted-line">&nbsp;</span></p>
            </td>

            <td colspan="">
                <table style="width: 100%;line-height: inherit;text-align: left;">
                    <tr>
                        <td colspan="2">
                            <p>NAS No: <span class="doted-line">&nbsp;</span></p>
                        </td>
                        <td colspan="">
                            <p>File No: <span class="doted-line">&nbsp;</span></p>
                        </td>

                    </tr>
                </table>
            </td>
        </tr>

    </table>

    <table cellpadding="0" cellspacing="0" style="width: 100%;line-height: inherit;text-align: left;   position: relative;">
        <h1 class="rotate">CLIENT & APPRAISER</h1>
        <tr>
            <td>


                <table cellpadding="0" cellspacing="0" style="width: 100%;line-height: inherit;text-align: left;">

                    <tr>

                        <td>
                            <p>CLIENT :</p>
                        </td>
                        <td> <span class="doted-line">Bank of Baroda</span></td>
                    </tr>
                    <tr>
                        <td>
                            <p>ATTENTION :</p>
                        </td>
                        <td> <span class="doted-line">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                            <p>ADDRESS:</p>
                        </td>
                        <td><span class="doted-line">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                            <p>CITY:</p>
                        </td>
                        <td> <span class="doted-line">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                            <p>Region:</p>
                        </td>
                        <td> <span class="doted-line">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                            <p>country:</p>
                        </td>
                        <td> <span class="doted-line">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                            <p>Email:</p>
                        </td>
                        <td> <span class="doted-line">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                            <p>Phone:</p>
                        </td>
                        <td> <span class="doted-line">&nbsp;</span></td>
                    </tr>




                </table>

            </td>
            <td>
                <table cellpadding="0" id="ssW" cellspacing="0" style="width: 100%;line-height: inherit;text-align: left;  position: relative;">
                    <tr>
                        <td>
                            <p>APPRAISER :</p>
                        </td>
                        <td> <span class="doted-line">Bank of Baroda</span></td>
                    </tr>
                    <tr>
                        <td>
                            <p>COMAPNY :</p>
                        </td>
                        <td> <span class="doted-line">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                            <p>ADDRESS:</p>
                        </td>
                        <td><span class="doted-line">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                            <p>CITY:</p>
                        </td>
                        <td> <span class="doted-line">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                            <p>Region:</p>
                        </td>
                        <td> <span class="doted-line">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                            <p>Country:</p>
                        </td>
                        <td> <span class="doted-line">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                            <p>Phone:</p>
                        </td>
                        <td> <span class="doted-line">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                            <p>Email:</p>
                        </td>
                        <td> <span class="doted-line">&nbsp;</span></td>
                    </tr>
                </table>
            </td>
    </table>

    <table cellpadding="0" cellspacing="0" style="width: 100%;line-height: inherit;text-align: left;   position: relative;">
        <h1 class="rotate2">SUBJECT</h1>
        <tr>

            <td colspan="6">


                <table cellpadding="0" cellspacing="0" style="width: 100%;line-height: inherit;text-align: left;">

                    <tr>

                        <td>
                            <p>applicant name :</p>
                        </td>
                        <td> <span class="doted-line">Bank of Baroda</span></td>
                    </tr>
                    <tr>
                        <td>
                            <p>property address :</p>
                        </td>
                        <td> <span class="doted-line">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                            <p>latitude:</p>
                        </td>
                        <td><span class="doted-line">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                            <p>longitude:</p>
                        </td>
                        <td> <span class="doted-line">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                            <p>CITY:</p>
                        </td>
                        <td> <span class="doted-line">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                            <p>REGION:</p>
                        </td>
                        <td> <span class="doted-line">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                            <p>COUNTRY:</p>
                        </td>
                        <td> <span class="doted-line">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                            <p>legal description:</p>
                        </td>
                        <td> <span class="doted-line">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                            <p class="small-text">Imps $:</p>
                        </td>
                        <td> <span class="doted-line">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                            <p class="small-text">Assignment date :</p>
                        </td>
                        <td> <span class="doted-line">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                            <p class="small-text">Year :</p>
                        </td>
                        <td> <span class="doted-line">&nbsp;</span></td>
                    </tr>




                </table>

            </td>
            <td colspan="8">
                <table cellpadding="0" id="ssW" cellspacing="0" style="width: 100%;line-height: inherit;text-align: left;  position: relative;">
                    <tr>
                        <td>
                            <p>BLOCK :</p>
                        </td>
                        <td> <span class="doted-line">Bank of Baroda</span></td>
                    </tr>
                    <tr>
                        <td>
                            <p>PARCEL :</p>
                        </td>
                        <td> <span class="doted-line">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                            <p>title reference:</p>
                        </td>
                        <td><span class="doted-line">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                            <p>is there a caveat on property title :</p>
                        </td>
                        <td>
                            <p class="checkbox checked fl"></p>
                            <p class="fl" style="margin-left:5px; margin-right:10px">Y </p>
                            <p class="checkbox  fl"></p>
                            <p class="fl" style="margin-left:5px; margin-right:10px">N </p>
                            <p class="checkbox  fl"></p>
                            <p class="fl" style="margin-left:5px; margin-right:10px">O </p>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <p>Volume:</p>
                        </td>
                        <td> <span class="doted-line">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                            <p>FOLIO:</p>
                        </td>
                        <td> <span class="doted-line">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                            <p>LAND TAX #:</p>
                        </td>
                        <td> <span class="doted-line">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                            <p class="small-text">Total $:</p>
                        </td>
                        <td> <span class="doted-line">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                            <p>ASSIGNMENT&nbsp;land $:</p>
                        </td>
                        <td> <span class="doted-line">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                            <p class="small-text">Tax :</p>
                        </td>
                        <td> <span class="doted-line">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                            <p class="small-text"> purpose of appraisal :</p>
                        </td>
                        <td> <span class="doted-line">&nbsp;</span></td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td colspan="14">
                <table cellpadding="0" id="ssW" cellspacing="0" style="width: 100%;line-height: inherit;text-align: left;  position: relative;">
                    <tr>
                        <td colspan="">
                            <p>purpose of appraisal:</p>
                        </td>
                        <td colspan="12">
                            <p class="checkbox checked fl"></p>
                            <p class="fl" style="margin-left:5px; margin-right:10px">To estimate market value</p>
                            <p class="checkbox  fl"></p>
                            <p class="fl" style="margin-left:5px; margin-right:10px">Other </p>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="">
                            <p> property rights appraised:</p>
                        </td>
                        <td colspan="12">
                            <p class="checkbox checked fl"></p>
                            <p class="fl" style="margin-left:5px; margin-right:10px">Fee Simple</p>
                            <p class="checkbox  fl"></p>
                            <p class="fl" style="margin-left:5px; margin-right:10px">Leasehold </p>
                            <p class="checkbox  fl"></p>
                            <p class="fl" style="margin-left:5px; margin-right:10px">Cooperative </p>
                            <!-- <br>


                            <p class="checkbox  fl"></p>
                            <p class="fl" style="margin-left:5px; margin-right:10px">Condminimum </p>

                            <p class="checkbox  fl"></p>
                            <p class="fl" style="margin-left:5px; margin-right:10px">Co-ownership </p> -->
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <table cellpadding="0" cellspacing="0" style="width: 100%;line-height: inherit;text-align: left;   position: relative;">
        <h1 class="rotate3">neighbourhood</h1>
        <tr>
            <td>


                <table cellpadding="0" cellspacing="0" style="width: 100%;line-height: inherit;text-align: left;">

                    <tr>

                        <td>
                            <p>neighbour :</p>
                        </td>
                        <td> <span class="doted-line">Bank of Baroda</span></td>
                    </tr>
                    <tr>
                        <td>
                            <p>ATTENTION :</p>
                        </td>
                        <td> <span class="doted-line">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                            <p>ADDRESS:</p>
                        </td>
                        <td><span class="doted-line">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                            <p>CITY:</p>
                        </td>
                        <td> <span class="doted-line">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                            <p>Region:</p>
                        </td>
                        <td> <span class="doted-line">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                            <p>country:</p>
                        </td>
                        <td> <span class="doted-line">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                            <p>Email:</p>
                        </td>
                        <td> <span class="doted-line">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                            <p>Phone:</p>
                        </td>
                        <td> <span class="doted-line">&nbsp;</span></td>
                    </tr>




                </table>

            </td>
            <td>
                <table cellpadding="0" id="ssW" cellspacing="0" style="width: 100%;line-height: inherit;text-align: left;  position: relative;">
                    <tr>
                        <td>
                            <p>APPRAISER :</p>
                        </td>
                        <td> <span class="doted-line">Bank of Baroda</span></td>
                    </tr>
                    <tr>
                        <td>
                            <p>COMAPNY :</p>
                        </td>
                        <td> <span class="doted-line">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                            <p>ADDRESS:</p>
                        </td>
                        <td><span class="doted-line">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                            <p>CITY:</p>
                        </td>
                        <td> <span class="doted-line">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                            <p>Region:</p>
                        </td>
                        <td> <span class="doted-line">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                            <p>Country:</p>
                        </td>
                        <td> <span class="doted-line">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                            <p>Phone:</p>
                        </td>
                        <td> <span class="doted-line">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td>
                            <p>Email:</p>
                        </td>
                        <td> <span class="doted-line">&nbsp;</span></td>
                    </tr>
                </table>
            </td>
    </table>
</div>





</html>
