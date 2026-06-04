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
                                    <input name="location" id="" class="form-control" value="{{@$property->location}}, {{@$property->city->name}}">
                                </div>
                                <div class="form-group col-md-12">
                                    <label>Property Heading</label>
                                    <input name="heading" id="" class="form-control" value="Re:{{@$exclusive}} Sale Listing of the Property situate @ {{@$property->location}}, {{@$property->city->name}}">
                                </div>

                                <div class="form-group col-md-12">
                                    <label>Saluation</label>
                                    <input name="salutation" id="" class="form-control" value="Dear {{@$property->contact->first_name}} {{@$property->contact->last_name}}">
                                </div>
                                <div class="form-group col-md-12">
                                    <label>First Page</label>
                                    <input type="hidden" name="property_id" value="{{@$property_id}}">
                                    <input type="hidden" name="doc_type" value="{{@$doc_type}}">
                                    <input type="text" name="doc_type" value="{{@$doc_type}}" class="form-control">
                                    <input type="hidden" name="letterhead" value="{{$letterhead}}">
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
                                    <textarea name="data" id="editor1" rows="5"required>This agreement serves to confirm our {{@$exclusive}} Listing for sale of your property located at <b>{{@$property->location}}, {{@$property->city->name}}</b> at an asking price of {{@$property->currency->title}}. <b>{{@$property->currency->symbol}} {{@$property->price}}</b> neg. The Listing will be in
        effect for a period of one (1) year from the date of acknowledgement by you of the terms of this Listing subject
        nevertheless to the renewal of this Agreement for a further period of six (6) months upon such terms and
        conditions to be negotiated that may be deemed necessary and appropriate at the time of renewal.</p>
 <p class="fw-b pd-t-10">Should {{@$company}} introduce a successful Purchaser for the property, our commission will be {{@$property->sale_comm_percentage}}% of the agreed sale price. The commission is to be paid to <b><u>{{@$company}}</u></b> or its Nominee by your Attorney out of the proceeds of the sale on completion of the transaction.</p>
    <p class="fw-b pd-t-10">Should a sale result within six (6) months after the termination of this Agreement to someone who was
        introduced to the property during the term of the {{@$exclusive}} Listing Agreement, it is understood that commission
        in full is due to <b><u>{{@$company}}</u></b>.</p>
    <p class="fw-b pd-t-10">In the event that this transaction does not close because you the Vendor refuse or fail to perform, it is
        understood that commission in full is due to <b><u>{{@$company}}</u></b>.</p>
    <p class="fw-b pd-t-10"> If a Purchaser forfeits their deposit for any reason then commission (as specified above) on said deposit is due
        to <b><u>{{@$company}}</u></b>.</p>
    <p class="fw-b pd-t-10">
        As appointed {{@$exclusive}} Listing Agent for the above mentioned property, <b><u class="underline_text">{{@$company}}</u></b> is authorised to
        advertise and promote the property through exposure on their website, other appropriate web sites, and local and overseas publications.</p>

                                    </textarea>

                                </div>
                                <div class="form-group col-md-12">
                                    <label>Second Page</label>
                                    <input type="text" name="doc_type" value="{{@$doc_type}}" class="form-control">
                                    <textarea name="data_second" id="editor2" rows="5" required> <p class="fw-b pd-t-20">All information about the property as provided by the Vendor will be true, complete and accurate.</p>
    <p class="fw-b pd-t-20">If your property is owned by a corporation, please identify the name and domicile to us. Please also indicate
        whether the company is in good standing and that financial statements are available.</p>
    <p class="fw-b pd-t-20">We take this opportunity to thank you for listing your property with us and we look forward to assisting you with
        this sale.</p>
    <p class="fw-b pd-t-20">Please sign and return the attached copy of this letter as confirmation of the above terms and conditions. </p>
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
