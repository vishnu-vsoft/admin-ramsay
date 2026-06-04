@extends('layouts.app')

@section('page-title', __('PDF'))
@section('page-heading', __('Pages'))

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="">  {{ __('pages') }}</a>
    </li>
    <li class="breadcrumb-item active">
        {{ __('Create') }}
    </li>
@stop
<style>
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
            <h1>{{@$doc_type}}</h1>
        </div>
        <div class="col-md-6">
            <a href="{{ route('properties.list') }}" class="btn btn-primary btn-rounded float-right">
                <i class="fas simple-icon-arrow-left-circle mr-2"></i>
                @lang('Back')
            </a>
        </div>
        <div class="col-md-12 separator mb-5"></div>
    </div>

    @include('partials.messages')

    {!! Form::open(['route' => 'properties.editor.pdf', 'method' => 'POST', 'id' => 'role-form','enctype'=>'multipart/form-data']) !!}
    <div class="card mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="form-row">
                        <div class="col-md-12">
                            <div class="form-row">
                                <div class="form-group col-md-12">
                                    <label>Property Location</label>
                                    <input name="location" id="" class="form-control" value="Property situate @ {{@$property->location}}, {{@$property->city->name}}">
                                </div>

                                <div class="form-group col-md-12">
                                    <label>Saluation</label>
                                    <input name="salutation" id="" class="form-control" value="Dear Agent">
                                </div>
                                <div class="form-group col-md-12">
                                    <label>Content</label>
                                    <input type="hidden" name="property_id" value="{{@$property_id}}">
                                    <input type="hidden" name="doc_type" value="{{@$doc_type}}">
                                    <input type="text" name="doc_type" value="{{@$doc_type}}" class="form-control">
                                    <input type="hidden" name="letterhead" value="{{$letterhead}}">
                                    <textarea name="data" id="editor1" rows="5"required>
                                        @if($letterhead=='Letterhead GAR')
                                            @php
                                                $company='George A. Ramsay & Co. Ltd';
                                            @endphp
                                        @elseif($letterhead=='Letterhead RR')
                                            @php
                                                $company='Ramsay Real Estate';
                                            @endphp
                                        @else
                                            @php
                                                $company='Ramsay Property Services';
                                            @endphp
                                        @endif
                                        <p class="fw-b_small pd-t-20">
        Regarding The Above Mentioned Offer I, {{@$property->contact->first_name}} {{@$property->contact->last_name}} accept the above offer of {{@$property->currency->title}} {{@$property->currency->symbol}} {{@$property->price}} for the
        purchase of my property known as “{{@$property->name}}”, situated at {{@$property->location}}, {{@$property->city->name}} -
        SUBJECT TO FORMAL CONTRACT. I hereby agree not to entertain any other offers until further notice. Signed:
        ................................................. Name: Simon Milligan Regarding an offer to purchase the property known as<br>
        “{{@$property->name}}”<br>
        <b> {{@$company}}</b></p>
    <p>We, _ of _,Barbados, herewith submit an offer of {{@$property->currency->title}} {{@$property->currency->symbol}}_ to be submitted by yourselves to the Vendor for the property known as “{{@$property->name}}”, situated at {{@$property->location}}, {{@$property->city->name}}</p>
 <p class="fw-b_small pd-t-10">Kindly note this offer is being made SUBJECT TO FORMAL CONTRACT and Good and Marketable Title.</p>
    <p class="fw-b_small pd-t-10">We would appreciate your submitting said offer to the Vendor at the earliest possible opportunity, in order that a
        decision on the acceptability of our offer may be determined. As soon as a decision has been made regarding
        the acceptability of the offer, please inform us immediately. Our financing has been secured and we are in a
        position to move forward.</p>

                                    </textarea>

                                </div>

                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>


    <button type="submit" class="btn btn-primary mt-5">
        {{ __( 'Download PDF') }}
    </button>

@stop


@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>
    <script>

        $('#editor1').summernote({height: 250});
        $('#editor2').summernote({height: 250});

    </script>
@stop
