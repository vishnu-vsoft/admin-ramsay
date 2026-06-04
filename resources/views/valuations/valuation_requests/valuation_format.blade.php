@extends('layouts.app')
@section('page-title', __('Valuations'))
@section('page-heading', __('Create New Valuation'))
@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('roles.index') }}">  {{ __('Properties') }}</a>
    </li>
    <li class="breadcrumb-item active">
        {{ __('Create') }}
    </li>
@stop
<style>

    html {
        scroll-behavior: smooth;
    }
    #comparables th{
        font-size:13px;
        text-align: center;
    }
    .panel-default>.panel-heading {
        color: #333;
        background-color: #f5f5f5;
        border-color: #ddd;
    }
    .panel-heading {
        padding: 10px 15px;
        border-bottom: 1px solid transparent;
        border-top-left-radius: 3px;
        border-top-right-radius: 3px;
    }
</style>

<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
@section('content')

    <div class="row">
        <div class="col-md-6">
            <h1>Valuations</h1>
        </div>
        <div class="col-md-6">
            <a href="{{ route('valuations') }}" class="btn btn-primary btn-rounded float-right">
                <i class="fas simple-icon-arrow-left-circle mr-2"></i>
                @lang('Back')
            </a>
        </div>
        <div class="col-md-12 separator mb-5"></div>
    </div>

    @include('partials.messages')
    <div class="card mb-4">
        {!! Form::open([ 'route'=>'valuations.pdf.format2','method' => 'POST','class'=>'property-form','id'=>'form3','enctype'=>'multipart/form-data']) !!}
        <div class="card-body" id="customer-details">
            <div class="row">
                <div class="col-md-12">
                    <h5 class=""><b>Valuation Format 2 Text</b>

                    </h5>
                    <hr>
                </div>
                <div class="form-group col-md-12">
                    <label>INTRODUCTION TEXT</label>
                    <hr>
                    @php
                    $defualt_text1 ="Pursuant to your request for an Estimate of the Value for the captioned property, kindly note that I have examined same and herewith submit my estimates. The accompanying Report contains the results of my investigations. In submitting this Report, I certify as follows: -


That the property described herein has been inspected.


That I have no interest, present or contemplated, direct or indirect, financial or otherwise in the Subject Property.


That my employment in making this Appraisal is in no way contingent on the amount of my estimate of value.


All contingent and limiting conditions are contained herein, imposed by the terms of the assignment or by the undersigned affecting the analyses, opinions and conclusions contained in the Report.


This Appraisal Report has been made in conformity with and is subject to the requirements of the Code of Professional Ethics and Standards of Professional Conduct of the Appraisal organizations with which the Appraiser is affiliated.
All conclusions and opinions concerning the real estate that are set forth in the Appraisal Report were prepared by the Appraiser whose signature appears on the Appraisal Report unless indicated as “Review Appraiser”. No change of any item in the Report shall be made by anyone other than the Appraiser, and the Appraiser shall have no responsibility for any such unauthorized change.

The Statement and facts contained in the Appraisal are true and correct to the best of my knowledge.


";
                    @endphp
                    {{--<textarea name="intro_text_pdf2" id="editor1">{{@$valuation->intro_text_pdf2 ? @$valuation->intro_text_pdf2 : $defualt_text1}}</textarea>--}}
                    <textarea name="intro_text_pdf2" id="editor1">{{@$valuation->intro_text_pdf2 ? @$valuation->intro_text_pdf2 : $defualt_text1}}</textarea>
                </div>
                <div class="clearfix"></div>
                <div class="form-group col-md-12">
                    <label>PURPOSE OF THE APPRAISAL
                    </label>
                    <hr>
@php
$purpose_appraisel = "The purpose of this Appraisal is to estimate the Market Values of the property as of the effective date of the Report. The International Valuation Standards Council (IVSC) states that “the Market Value is defined for the purposes of International Valuation Standards as follows: -

Market Value is the estimated amount for which a property should exchange on the date of Valuation between a willing buyer and a willing seller in an arm’s-length transaction after proper marketing wherein the parties had each acted knowledgeably, prudently and without compulsion”.
";
@endphp
                    <textarea type="text" class="form-control" name="purpose_appraisal_pdf2"  id="editor2">{{@$valuation->purpose_appraisal_pdf2 ? $valuation->purpose_appraisal_pdf2 : $purpose_appraisel}}</textarea>
                </div>
                <div class="form-group col-md-12">
                    <label>VALUATION METHODOLOGY & DEFINITION OF MARKET VALUE</label>
                    <hr>
@php
$valuation_methodology ="Value is the most probable price…reasonably obtainable in the market on the valuation date in keeping with the Market Value definition. It is the best price reasonably obtainable by the seller and the most advantageous price reasonably obtainable by the buyer. This estimate specifically excludes an estimated price inflated or deflated by special terms or circumstances such as atypical financing,
sale and leaseback arrangements, special considerations or concessions granted by anyone associated with the sale, or any element of special value.

an asset should exchange...refers to the fact that the value of an asset is an estimated amount rather than a predetermined amount or actual sale price. It is the price in a transaction that meets all other elements of the Market Value definition should be completed on the valuation date. Note: The words asset or assets are deemed to include liability or liabilities, except where it is expressly stated otherwise, or is clear from the context that liabilities are excluded.

on the valuation date...requires that the value is time-specific as of a given date. Because markets and market conditions may change, the estimated value may be incorrect or inappropriate at another time. The valuation' amount will reflect the actual market state and circumstances as of the effective valuation date, not as of either a past or future date. The definition also assumes simultaneous exchange and completion of the contract for sale without any variation in price that might otherwise be made.

between a willing buyer...refers to one who is motivated, but not compelled to buy. This buyer is neither over eager nor determined to buy at any price. This buyer is also one who purchases in accordance with the realities of the current market and with current market expectations, rather than in relation to an imaginary or hypothetical market that cannot be demonstrated or anticipated to exist. The assumed buyer would not pay a higher price than the market requires. The present owner is included among those who constitute the market”.

a willing seller...is neither an over eager nor a forced seller prepared to sell at any price, nor one prepared to hold out for a price not considered reasonable in the current market. The willing seller is motivated to sell the asset at market terms for the best price attainable in the open market after proper marketing, whatever that price may be. The factual circumstances of the actual property owner are not a part of this consideration because the willing seller is a hypothetical owner.

in an arm's length transaction....is one between parties who do not have a particular or special relationship, e.g. parent and subsidiary companies or landlord and tenant, that may make the price level uncharacteristic of the market or inflated because of an element of special value. The Market Value transaction is presumed to be between unrelated parties each acting independently.

after proper marketing...means that the asset would be exposed to the market in the most appropriate manner to effect its disposal at the best price reasonably obtainable in accordance with the Market Value definition. The method of sale is deemed to be that most appropriate to obtain the best price in the market to which the seller has access. The length of exposure time is not a fixed period but will vary according to the type of asset and market conditions. The only criterion is that there must have been sufficient time to allow the asset to be brought to the attention of an adequate number of market participants. The exposure period occurs prior to the valuation date.

where the parties had each acted knowledgeably; prudently...presumes that both the willing buyer and the willing seller are reasonably informed about the nature and characteristics of the asset, its actual and potential uses and the state of the market as of the valuation date. Each is further presumed to use that knowledge prudently to seek the best price that is most favourable for their respective positions in the transaction. Prudence is assessed by referring to the state of the market at the valuation date, not with benefit of hindsight at some later date. For example, it is not necessarily imprudent for a seller to sell assets in a market with falling prices at a price that is lower than previous market levels. In such cases, as is true for other exchanges in markets with changing prices, the prudent buyer or seller will act in accordance with the best market information available at the time.

and without compulsion...establishes that each party is motivated to undertake the transaction, but neither is forced or unduly coerced to complete it.

The Market Data Approach is generally the most reliable method for estimating the value of a property and it will be selected in determining the value of this property.

The Replacement Method or The Replacement Cost Approach appraises the property from the view point of a Builder or Contractor. The expenses of building a structure at today’s costs are computed, the estimated accrued depreciation is subtracted from the cost of the structure and then an estimate of the land value and any other improvements is added to that subtotal, thereby giving a value based on the Cost Approach.

";
@endphp
                    <textarea name="methodology_pdf2" id="editor3" rows="5">{{@$valuation->methodology_pdf2 ? @$valuation->methodology_pdf2 : $valuation_methodology}}</textarea>
                </div>
                <div class="form-group col-md-12">
                    <label>PLANNING & ZONING
                    </label>
                    <hr>
@php
$planning = "No details have been supplied, but the property is located in a residential Zone. It is assumed that it was approved for residential purposes by the Chief Town Planner.";
@endphp
                    <textarea type="text" class="form-control" name="planning_zoning_pdf2" id="editor4" >{{@$valuation->planning_zoning_pdf2 ? @$valuation->planning_zoning_pdf2 : $planning}}</textarea>
                </div>

                <div class="form-group col-md-12">
                    <label>PARISH REPORT
                    </label>
                    <hr>
                    @php
                        $parish_report = "The parish of St. Michael, closely followed by that of Christ Church, has traditionally for decades seen the greatest demand for both residential and commercial property. As a direct result, several residential communities were created on the periphery of the urban centre. On the eastern end there was Belleville, Pine Hill & Pine Gardens for the more affluent and Welches Terrace, Kingston Terrace & Carrington Village for the middle- & lower-income sectors. Brighton, areas of Black Rock, Grazettes, Bush Hall and Cave Hill were to the west & north, respectively, and Christ Church to the south.

Commercial activity increased along Highways 1 through 7 radiating out from the City Centre. Demand remains high for property within: the Cave Hill/Husbands areas because of the close proximity to the Campus of the University of the West Indies, Highway 1 to Walmer Lodge (commercial). Highway 2 to Warrens and Jackson (mixed residential & commercial but becoming primarily commercial), Highway 3 to Hothersal Turning (mixed residential/commercial), Highway 4 to Haggatt Hall/Salters (mixed residential & commercial), Highway 5 to Mapp Hill (mixed residential/commercial) Highway 6, including Wildey; Upper & Lower Collymore Rock and (primarily commercial) Highway 7 to the Garrison (commercial).
";
                    @endphp
                    <textarea name="parish_report_pdf2" id="editor5" rows="5">{{@$valuation->parish_report_pdf2 ? @$valuation->parish_report_pdf2 :$parish_report }}</textarea>
                    <input type="hidden" name="valuation_id" value="{{$valuation->id}}">
                </div>

                <div class="form-group col-md-12">
                    <label>AREA REPORT
                    </label>
                    <hr>
@php
    $area_report = "The area which is residential/commercial in character, abuts the ABC Highway on its southern side and contains a mixed construction of timber, timber & wall and wall buildings. There are churches, supermarkets, schools (primary & secondary) within a one-mile radius. All utility services (water/telephone/electricity/cable & internet access, etc) are installed and public transportation is readily available on Highway 3 which runs through the area";
@endphp
                    <textarea name="area_report_pd2" id="editor6" rows="5">{{@$valuation->area_report_pd2 ? @$valuation->area_report_pd2 :$area_report}}</textarea>
                </div>
                <div class="form-group col-md-12">
                    <label>SITE</label>
                    <hr>
@php
$site = "Information taken from the Tax Demand Notice";
@endphp
                    <textarea type="text" class="form-control" name="site_pdf2" id="editor7" rows="10" placeholder="">{{@$valuation->site_pdf2 ? @$valuation->site_pdf2 : $site}}</textarea>
                </div>
                <div class="form-group col-md-12">
                    <label>USE</label>
                    <hr>
                    @php
                        $use = "The existing use of the property is Residential. The highest and best use of the property is also Residential. The highest and best use as defined by The International Valuation Standards Council (IVSC) is “the most probable use of a property which is physically possible, appropriately justified, legally permissible, financially feasible and which results in the highest value of the property being valued”";
                    @endphp
                    <textarea type="text" class="form-control" name="use_pdf2" id="editor8" rows="10" placeholder="">{{@$valuation->use_pdf2 ? @$valuation->use_pdf2 : $use}}</textarea>
                </div>
                <div class="form-group col-md-12">
                    <label>ENVIRONMENTAL ISSUES
                    </label>
                    <hr>
                    @php
                        $environmental_issues = "We have not been supplied with an EIA or any relevant report on environmental issues. We are not aware of any contamination in the area which could potentially have clean-up/ liability implications for the current and future owners, including mortgagees in possession or receivers. We are not aware that the area is prone to flooding nor have we been informed that it has flooded. We are not aware that the property is a listed building or one of special architectural significance. We are not aware of planning, highway or statutory considerations which will negatively impact the property”";
                    @endphp
                    <textarea type="text" class="form-control" name="environmental_issues_pdf2" id="editor9" rows="10" placeholder="">{{@$valuation->environmental_issues_pdf2 ? @$valuation->environmental_issues_pdf2 : $environmental_issues}}</textarea>
                </div>
                <div class="form-group col-md-12">
                    <label>SUBJECT PROPERTY
                    </label>
                    <hr>
@php
$subject_property ="";
@endphp
                    <textarea type="text" class="form-control" name="subject_property_pdf2" id="editor10" rows="5" placeholder="">{{@$valuation->subject_property_pdf2}}</textarea>
                </div>
                <div class="form-group col-md-12">
                    <label>METHODS OF VALUATION
                    </label>
                    <hr>
@php
$method_valuation ="In order to arrive at a Valuation of the Subject Property two methods of Valuations will be applied. They are: -

(1) The Replacement Method or The Replacement Cost Approach
This Approach appraises the property from the view point of a builder or Contractor.  The expenses of building a structure at today’s costs are computed, the estimated accrued depreciation is subtracted from the cost of the structure and then an estimate of the land value and any other improvements added to that subtotal thereby giving a value based on the cost approach.

(2) The Market Data Approach or Comparable Approach
The Approach appraises property from the view point of a potential buyer-user. Recent sales in the same or a comparable area of size and quality similar to that of the Subject Property are compiled and analysed as to utility, size, quality, location and time.

The Market Data Approach is generally the most reliable method for estimating the value of a residential property. It will be selected in determining the value of this property the Replacement Method will be used as a check
";
@endphp
                    <textarea name="methods_valuation_pdf2" id="editor11" rows="5">{{@$valuation->methods_valuation_pdf2 ? @$valuation->methods_valuation_pdf2 : $method_valuation}}</textarea>
                </div>
                <div class="form-group col-md-12">
                    <label>CONTINGENT & LIMITING CONDITIONS

                    </label>
                    <hr>
@php
$contigent = "The certification of the Appraiser appearing in the Appraisal Report is subject to the following conditions and to such other specific and limiting conditions as are set forth by the Appraiser in the Report.
The Appraiser assumes no responsibility for matters of a legal nature affecting the property appraised or title thereto, nor does the Appraiser render any opinion as to the title, which is assumed to be good and marketable. The property is appraised as though under responsible ownership.

Any sketch in the Report may show approximate dimensions and is included to assist the reader in visualizing the property. The Appraiser has made no survey of the property.

The Appraiser is not required to give testimony or appear in Court because of having made the Appraisal with reference to the property in question, unless arrangements have been previously made thereof.

Any distribution of the Valuation in the Report between land and improvements applies only under the existing program of utilization. The separate valuations for land and building must not be used in conjunction with any other Appraisal and are invalid if so used.

The Appraiser assumes that there are no hidden or unapparent conditions of the property, subsoil, or structures which would render it more or less valuable. The Appraiser assumes no responsibility for such conditions, or for engineering which might be required to discover such factors.

Information, estimates and opinions furnished to the Appraiser and contained in the Report were obtained from sources considered reliable and believed to be true and correct. However, no responsibility for accuracy of such items furnished to the Appraiser can be assumed by the Appraiser.

Disclosure of the contents of the Appraisal Report is governed by the By-Laws and Regulations of the Professional appraisal organizations with which the Appraiser is affiliated.

Neither all, nor any part of the content of the Report or copy thereof (including conclusions as to the property value, the identity of the Appraiser, professional designations, reference to any professional appraisal organizations or the firm with which the Appraiser is connected), shall be used for any purposes by anyone but the Client specified in the Report, the borrower, if appraisal fee paid by same, the Mortgagee or its successors and assigns, mortgage insurers, consultants, professional appraisal organizations, any department of government without the previous written consent of the Appraiser, nor shall it be conveyed by anyone to the public through advertising, public relations, news, sales or other media without the written consent and approval of the Appraiser.

On all appraisals, subject to satisfactory completion, repairs, or alterations, the Appraisal Report and value conclusion are contingent upon completion of the improvements in a workmanlike manner.

The Appraiser reserves the right to change or alter the Appraisal Report after its submission if new facts are received that in the Appraiser’s opinion, warrant a change
";
@endphp
                    <textarea name="limiting_conditions" id="editor12" rows="5">{{@$valuation->limiting_conditions ? @$valuation->limiting_conditions : $contigent}}</textarea>
                </div>

                <div class="form-group col-md-12">
                    <label>BASIS OF VALUATION </label><hr>
                    @php
                        $basis_valuation_default = "The basis upon which we usually prepare our Valuations and Reports is set out in the Terms of Engagement (Appendix 1). Unless and except where here specifically stated otherwise, this Report has been prepared in accordance with these Terms of Engagement.";
                    @endphp
                    <textarea name="basis_valuation" id="editor13" rows="5">{{@$valuation->basis_valuation ? @$valuation->basis_valuation : $basis_valuation_default}}</textarea>
                </div>
                <div class="form-group col-md-12">
                    <label>INTEREST TO BE VALUED </label><hr>
                    @php
                    $interest_valued_default = "The property is valued on the basis of good unencumbered assumed freehold title, with vacant possession. We have not been supplied with Title Deeds.";
                    @endphp
                    <textarea name="interest_valuation" id="editor14" rows="5">{{@$valuation->interest_valuation ? @$valuation->interest_valuation : $interest_valued_default}}</textarea>
                </div>
                <div class="form-group col-md-12">
                    <label>EXECUTIVE SUMMARY</label><hr>
                    @php
                    $ex_summary_default = "Location: The property is located in a residential area and affords easy access to the main roads and Highways
                    Situation: The property is situated on a gently sloped but elevated site. The front of the property facing approximately North and is surrounded by a mix of concrete residential structures and vacant lots.
                    Description: The property is a two-storey building constructed of concrete block built circa 2010 and consists of two apartments totalling 5 bedrooms and 2 bathrooms.
                    Externally: The property is well landscaped and fully enclosed with chainlink fencing and has on-premise parking in the driveway.
                    Tenure: The property is valued on the basis of good unencumbered assumed freehold title, with vacant possession.
                    ";
                    @endphp
                    <textarea name="executive_summary" id="editor15" rows="5">{{@$valuation->executive_summary ? @$valuation->executive_summary : $ex_summary_default}}</textarea>
                </div>
                <div class="form-group col-md-12">
                    <label>TITLE</label><hr>
                    @php
                    $title_pdf_default = "We have not been supplied by the vendor the information in this regard, we therefore can assume for the
purposes of this report that the property is available freehold, but subject to good and marketable title
being free from any onerous restrictions or covenants.
We have not inspected any documents of title and for the purposes of this valuation we have assumed that
the subject interest is unencumbered and free from any unduly onerous or unusual easements, restrictions,
outgoings, covenants or rights of way and that it is not affected by any government proposals. We
recommend that your attorneys be instructed to verify the position.
We confirm that we have not yet had sight of your Attorney’s report on title however, upon receipt of a
copy, would be pleased to separately confirm whether the content of this has an impact on the advice
provided within this appraisal report.";
                    @endphp
                    <textarea name="title_pdf" id="editor16" rows="5">{{@$valuation->title_pdf ? @$valuation->title_pdf : $title_pdf_default}}</textarea>
                </div>
                <div class="form-group col-md-12">
                    <label>HIGHWAYS</label><hr>
                    @php
                    $highways_default = "We are not aware of planning, highway or statutory considerations which will negatively impact the property.";
                    @endphp
                    <textarea name="highways" id="editor17" rows="5">{{@$valuation->highways ? @$valuation->highways : $highways_default}}</textarea>
                </div>
                <div class="form-group col-md-12">
                    <label>SUSTAINABILITY</label><hr>
                    @php
                    $sustainability_default = "The property utilises a solar heater for potable hot water.";
                    @endphp
                    <textarea name="sustainability" id="editor18" rows="5">{{@$valuation->sustainability ? @$valuation->sustainability : $sustainability_default}}</textarea>
                </div>
                <div class="form-group col-md-12">
                    <label>SOURCES OF INFORMATION</label><hr>
                    @php
                    $sources_info_default = "The property is valued utilising the market approach method as that is deemed most appropriate in this situation as a residential property. The market approach utilizes, web-based resources and discussion with local agents and peers.";
                    @endphp
                    <textarea name="sources_info" id="editor19" rows="5">{{@$valuation->sources_info ? @$valuation->sources_info : $sources_info_default}}</textarea>
                </div>
                <div class="form-group col-md-12">
                    <label>MARKET COMMENTARY</label><hr>
                    @php
                    $market_commentry_default = "The market at 25 October 2021 in this area is said to stable as it is an established residential development. The area has seen consistent demand with limited supply and as it is within close driving distance to the Haggatt Hall area and amenities which will bode well for stable to increasing market values.";
                    @endphp
                    <textarea name="market_commentry" id="editor20" rows="5">{{@$valuation->market_commentry ? @$valuation->market_commentry : $market_commentry_default}}</textarea>
                </div>
                <div class="form-group col-md-12">
                    <label>SUMMARY OF KEY INPUTS INTO THE VALUATION AND REASONING</label><hr>
                    @php
                    $summary_key_default = "Upon review of the property, the market approach method was used to determine the market value.
The property is determined to be in a desirable location and is determined to be in good condition as there is evidence of deferred maintenance and functional obsolescence.
The current economic impacts of COVID-19 operating environment should be noted as well as the prevailing excess supply in the price range of the subject property.
";
                    @endphp
                    <textarea name="summary_key" id="editor21" rows="5">{{@$valuation->summary_key ? @$valuation->summary_key : $summary_key_default}}</textarea>
                </div>
            </div>
        </div>


        <button type="submit" class="btn btn-primary mb-0 float-right" >SAVE</button>

        {!! Form::close() !!}
    </div>

    <a href="/valuations/{{$valuation->id}}/modify/comparable/land" type="submit" class="btn btn-primary mt-5">
        {{ __( 'Previous') }}
    </a>
    <a href="/valuations/{{$valuation->id}}/modify/finalpage" type="submit" class="btn btn-success mt-5">
        {{ __( 'Save & Next') }}
    </a>

    {!! Form::close() !!}



@stop
@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>
    <script>
        $('#editor1').summernote({height: 250,toolbar: [
          ['style', ['style']],
          ['font', ['bold', 'underline', 'clear']],
          ['color', ['color']],
          ['para', ['ul', 'ol', 'paragraph']],
          ['table', ['table']],
          ['insert', ['link', 'picture', 'video']],
          ['view', ['fullscreen', 'codeview', 'help']]
        ]});
        $('#editor2').summernote({height: 250,toolbar: [
          ['style', ['style']],
          ['font', ['bold', 'underline', 'clear']],
          ['color', ['color']],
          ['para', ['ul', 'ol', 'paragraph']],
          ['table', ['table']],
          ['insert', ['link', 'picture', 'video']],
          ['view', ['fullscreen', 'codeview', 'help']]
        ]});
        $('#editor3').summernote({height: 250,toolbar: [
          ['style', ['style']],
          ['font', ['bold', 'underline', 'clear']],
          ['color', ['color']],
          ['para', ['ul', 'ol', 'paragraph']],
          ['table', ['table']],
          ['insert', ['link', 'picture', 'video']],
          ['view', ['fullscreen', 'codeview', 'help']]
        ]});
        $('#editor4').summernote({height: 250,toolbar: [
          ['style', ['style']],
          ['font', ['bold', 'underline', 'clear']],
          ['color', ['color']],
          ['para', ['ul', 'ol', 'paragraph']],
          ['table', ['table']],
          ['insert', ['link', 'picture', 'video']],
          ['view', ['fullscreen', 'codeview', 'help']]
        ]});
        $('#editor5').summernote({height: 250,toolbar: [
          ['style', ['style']],
          ['font', ['bold', 'underline', 'clear']],
          ['color', ['color']],
          ['para', ['ul', 'ol', 'paragraph']],
          ['table', ['table']],
          ['insert', ['link', 'picture', 'video']],
          ['view', ['fullscreen', 'codeview', 'help']]
        ]});
        $('#editor6').summernote({height: 250,toolbar: [
          ['style', ['style']],
          ['font', ['bold', 'underline', 'clear']],
          ['color', ['color']],
          ['para', ['ul', 'ol', 'paragraph']],
          ['table', ['table']],
          ['insert', ['link', 'picture', 'video']],
          ['view', ['fullscreen', 'codeview', 'help']]
        ]});
        $('#editor7').summernote({height: 250,toolbar: [
          ['style', ['style']],
          ['font', ['bold', 'underline', 'clear']],
          ['color', ['color']],
          ['para', ['ul', 'ol', 'paragraph']],
          ['table', ['table']],
          ['insert', ['link', 'picture', 'video']],
          ['view', ['fullscreen', 'codeview', 'help']]
        ]});
        $('#editor8').summernote({height: 250,toolbar: [
          ['style', ['style']],
          ['font', ['bold', 'underline', 'clear']],
          ['color', ['color']],
          ['para', ['ul', 'ol', 'paragraph']],
          ['table', ['table']],
          ['insert', ['link', 'picture', 'video']],
          ['view', ['fullscreen', 'codeview', 'help']]
        ]});
        $('#editor9').summernote({height: 250,toolbar: [
          ['style', ['style']],
          ['font', ['bold', 'underline', 'clear']],
          ['color', ['color']],
          ['para', ['ul', 'ol', 'paragraph']],
          ['table', ['table']],
          ['insert', ['link', 'picture', 'video']],
          ['view', ['fullscreen', 'codeview', 'help']]
        ]});
        $('#editor10').summernote({height: 250,toolbar: [
          ['style', ['style']],
          ['font', ['bold', 'underline', 'clear']],
          ['color', ['color']],
          ['para', ['ul', 'ol', 'paragraph']],
          ['table', ['table']],
          ['insert', ['link', 'picture', 'video']],
          ['view', ['fullscreen', 'codeview', 'help']]
        ]});
        $('#editor11').summernote({height: 250,toolbar: [
          ['style', ['style']],
          ['font', ['bold', 'underline', 'clear']],
          ['color', ['color']],
          ['para', ['ul', 'ol', 'paragraph']],
          ['table', ['table']],
          ['insert', ['link', 'picture', 'video']],
          ['view', ['fullscreen', 'codeview', 'help']]
        ]});
        $('#editor12').summernote({height: 250,toolbar: [
          ['style', ['style']],
          ['font', ['bold', 'underline', 'clear']],
          ['color', ['color']],
          ['para', ['ul', 'ol', 'paragraph']],
          ['table', ['table']],
          ['insert', ['link', 'picture', 'video']],
          ['view', ['fullscreen', 'codeview', 'help']]
        ]});
        $('#editor13').summernote({height: 250,toolbar: [
          ['style', ['style']],
          ['font', ['bold', 'underline', 'clear']],
          ['color', ['color']],
          ['para', ['ul', 'ol', 'paragraph']],
          ['table', ['table']],
          ['insert', ['link', 'picture', 'video']],
          ['view', ['fullscreen', 'codeview', 'help']]
        ]});
        $('#editor14').summernote({height: 250,toolbar: [
          ['style', ['style']],
          ['font', ['bold', 'underline', 'clear']],
          ['color', ['color']],
          ['para', ['ul', 'ol', 'paragraph']],
          ['table', ['table']],
          ['insert', ['link', 'picture', 'video']],
          ['view', ['fullscreen', 'codeview', 'help']]
        ]});
        $('#editor15').summernote({height: 250,toolbar: [
          ['style', ['style']],
          ['font', ['bold', 'underline', 'clear']],
          ['color', ['color']],
          ['para', ['ul', 'ol', 'paragraph']],
          ['table', ['table']],
          ['insert', ['link', 'picture', 'video']],
          ['view', ['fullscreen', 'codeview', 'help']]
        ]});
        $('#editor16').summernote({height: 250,toolbar: [
          ['style', ['style']],
          ['font', ['bold', 'underline', 'clear']],
          ['color', ['color']],
          ['para', ['ul', 'ol', 'paragraph']],
          ['table', ['table']],
          ['insert', ['link', 'picture', 'video']],
          ['view', ['fullscreen', 'codeview', 'help']]
        ]});
        $('#editor17').summernote({height: 250,toolbar: [
          ['style', ['style']],
          ['font', ['bold', 'underline', 'clear']],
          ['color', ['color']],
          ['para', ['ul', 'ol', 'paragraph']],
          ['table', ['table']],
          ['insert', ['link', 'picture', 'video']],
          ['view', ['fullscreen', 'codeview', 'help']]
        ]});
        $('#editor18').summernote({height: 250,toolbar: [
          ['style', ['style']],
          ['font', ['bold', 'underline', 'clear']],
          ['color', ['color']],
          ['para', ['ul', 'ol', 'paragraph']],
          ['table', ['table']],
          ['insert', ['link', 'picture', 'video']],
          ['view', ['fullscreen', 'codeview', 'help']]
        ]});
        $('#editor19').summernote({height: 250,toolbar: [
          ['style', ['style']],
          ['font', ['bold', 'underline', 'clear']],
          ['color', ['color']],
          ['para', ['ul', 'ol', 'paragraph']],
          ['table', ['table']],
          ['insert', ['link', 'picture', 'video']],
          ['view', ['fullscreen', 'codeview', 'help']]
        ]});
        $('#editor20').summernote({height: 250,toolbar: [
          ['style', ['style']],
          ['font', ['bold', 'underline', 'clear']],
          ['color', ['color']],
          ['para', ['ul', 'ol', 'paragraph']],
          ['table', ['table']],
          ['insert', ['link', 'picture', 'video']],
          ['view', ['fullscreen', 'codeview', 'help']]
        ]});
        $('#editor21').summernote({height: 250,toolbar: [
          ['style', ['style']],
          ['font', ['bold', 'underline', 'clear']],
          ['color', ['color']],
          ['para', ['ul', 'ol', 'paragraph']],
          ['table', ['table']],
          ['insert', ['link', 'picture', 'video']],
          ['view', ['fullscreen', 'codeview', 'help']]
        ]});
    </script>
@stop
