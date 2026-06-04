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
<div class="card mb-4" id="valuation-notes">
{!! Form::open([ 'route'=>'save-valuations-certifications','method' => 'POST','class'=>'property-form','id'=>'form1','enctype'=>'multipart/form-data']) !!}
<div class="card-body" id="customer-details">
<div class="form-group col-md-12">
    <h5 class=""><b>Cerfication</b></h5>
    <hr>
    <label>Statement</label>
    <input type="hidden" name="valuation_id" value="{{$valuation->id}}">
    <textarea type="text" class="form-control" name="certification_statement" id="certification_statement" rows="5" placeholder="">{{@$comparable_notes->certification_statement}}</textarea>
</div>
<div class="form-group col-md-12">
    <label>Extra ordinary Assumptions & limiting Conditions</label>
    <div class="custom-control custom-radio" >
        <input type="radio" id="extra_ordinary_limiting_conditions" class="custom-control-input" name="assumptions_living_conditions" value="yes" @if(@$comparable_notes->assumptions_living_conditions=='yes') checked @endif>
        <label class="custom-control-label" for="extra_ordinary_limiting_conditions">Yes</label>
    </div>
    <div class="custom-control custom-radio" >
        <input type="radio" id="extra_ordinary_limiting_conditions_no" class="custom-control-input" name="assumptions_living_conditions" value="no" @if(@$comparable_notes->assumptions_living_conditions=='no') checked @endif>
        <label class="custom-control-label" for="extra_ordinary_limiting_conditions_no">No</label>
    </div>
</div>
<div class="form-group col-md-12">
    <label>Addendum</label>
    <textarea type="text" class="form-control" name="assumptions_addendum" id="assumptions_addendum" rows="5" placeholder="">{{@$comparable_notes->assumptions_addendum}}</textarea>
</div>
<div class="form-group col-md-12">
    <label>Hypothetical Conditions</label>
    <div class="custom-control custom-radio" >
        <input type="radio" id="hypothetical_conditions_yes" class="custom-control-input" name="hypothetical_conditions" value="yes" @if(@$comparable_notes->hypothetical_conditions=='yes') checked @endif>
        <label class="custom-control-label" for="hypothetical_conditions_yes">Yes</label>
    </div>
    <div class="custom-control custom-radio" >
        <input type="radio" id="hypothetical_conditions_no" class="custom-control-input" name="hypothetical_conditions" value="no" @if(@$comparable_notes->hypothetical_conditions=='no') checked @endif>
        <label class="custom-control-label" for="hypothetical_conditions_no">No</label>
    </div>
</div>
<div class="form-group col-md-12">
    <label>Addendum</label>
    <textarea type="text" class="form-control" name="hypothetical_addendum" id="hypothetical_addendum" rows="5" placeholder="">{{@$comparable_notes->hypothetical_addendum}}</textarea>
</div>
<div class="form-group col-md-12">
    <label>Jursidical Exception</label>
    <div class="custom-control custom-radio" >
        <input type="radio" id="jursidical_exception_yes" class="custom-control-input" name="jursidical_exception" value="yes" @if(@$comparable_notes->jursidical_exception=='yes') checked @endif>
        <label class="custom-control-label" for="jursidical_exception_yes">Yes</label>
    </div>
    <div class="custom-control custom-radio" >
        <input type="radio" id="jursidical_exception_yes_no" class="custom-control-input" name="jursidical_exception" value="no" @if(@$comparable_notes->jursidical_exception=='no') checked @endif>
        <label class="custom-control-label" for="jursidical_exception_yes_no">No</label>
    </div>
</div>
<div class="form-group col-md-12">
    <label>Addendum</label>
    <textarea type="text" class="form-control" name="jursidical_addendum" id="jursidical_addendum" rows="5" placeholder="">{{@$comparable_notes->jursidical_addendum}}</textarea>
</div>
<div class="form-group col-md-12">
    <label>Supervisiory Appraiser's Certification</label>
    <textarea type="text" class="form-control" name="supervisiory_appraiser_certification" id="supervisiory_appraiser_certification" rows="5" placeholder="">{{@$comparable_notes->supervisiory_appraiser_certification}}</textarea>
</div>
<div class="form-group col-md-4">
    <label>Date of Site Visit</label>
    <br><br>
    <input type="text" class="form-control datepicker" data-date-format='yyyy-mm-dd' name="site_visit_date" value="{{@$comparable_notes->site_visit_date}}">
</div>
<div class="form-group col-md-4">
    <label>Date of Valuation</label>
    <br><br>
    <input type="text" class="form-control datepicker" data-date-format='yyyy-mm-dd' name="valuation_date" value="{{@$comparable_notes->valuation_date}}">
</div>
<div class="form-group col-md-4">
    <label>Final Value</label>
    <br><br>
    <input type="number" class="form-control" step="any" name="final_value" value="{{@$comparable_notes->final_value}}">
</div>
</div>
<div class="form-group col-md-12">
    <label>Attachments</label>
                    <br><br>
                    @if(isset($features_subgrp))
                        @foreach($features_subgrp as $subgrp)
                            @if($subgrp->option_name=='Attachments' && $subgrp->type=='checkbox')
                                @php
                                    $selected ='';
                                @endphp
                                @if(@$attachments->attachments!='' || @$attachments->attachments!=NULL)
                                    @for($i=0;$i<@(count(@$attachments->attachments));$i++)
                                        @php
                                            if(@$attachments->attachments[$i]->id==$subgrp->id)
                                            {
                                            $selected = 'checked';
                                            break;
                                            }
                                        @endphp
                                    @endfor
                                @endif
                                <div class="form-check form-check-inline" >
                                    <input type="checkbox" id="{{$subgrp->name}}" {{$selected}} name="attachments[]" class="form-check-input" value="{{$subgrp->id}}">
                                    <label class="form-check-label" for="{{$subgrp->name}}">{{$subgrp->name}}</label>
                                </div>
                            @endif
                        @endforeach
                    @endif
                </div>
            </div>
        <button type="submit" class="btn btn-primary mb-0 float-right" >SAVE</button>

        {!! Form::close() !!}

    <a href="/valuations/{{$valuation->id}}/modify/pdf/introduction" type="submit" class="btn btn-primary mt-5">
        {{ __( 'Previous') }}
    </a>
    <a href="/valuations/{{$valuation->id}}/valuations-download-pdf" target="_blank" type="submit" class="btn btn-success mt-5" >
        {{ __( 'Download PDF')  }}
    </a>
	
	<a href="{{ url('valuations/' . $valuation->id . '/generate-valuation-json') }}" class="btn btn-success mt-5">
        {{ __( 'Download JSON File') }}
    </a>
	
    @if($valuation->status=='deleted' || $valuation->status=='completed')

    <a href="/valuations/{{$valuation->id}}/valuations-download-pdf" target="_blank" type="submit" class="btn btn-success mt-5 disabled" >
        {{ __( 'Download PDF') }}
    </a>
@else
    <a href="/valuations/{{$valuation->id}}/valuations-download-pdf" target="_blank" type="submit" class="btn btn-success mt-5">
        {{ __( 'Download PDF Format 1') }}
    </a>
    <a href="/valuations/{{$valuation->id}}/pdf/format2" target="_blank" type="submit" class="btn btn-success mt-5">
        {{ __( 'Download PDF Format 2') }}
    </a>
    <a href="/valuations/{{$valuation->id}}/pdf/format3" target="_blank" type="submit" class="btn btn-success mt-5">
        {{ __( 'Download PDF Format 3') }}

    </a>
@endif
</div>

@stop

