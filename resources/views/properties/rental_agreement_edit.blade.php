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
                                    <label>{{$exclusive}} RIGHT TO RENT</label>
                                    <textarea name="right_to_rent" id="editor1" class="form-control" ><b> I, {{@$property->contact->first_name}} {{@$property->contact->last_name}}</b>, of <b>{{@$property->location}}, {{@$property->city->name}}</b>, Hereby appoint
                                        {{@$company}}. to act as my sole Agent for the purpose of finding a tenant for my property at <b>{{@$property->location}}, {{@$property->city->name}}</b> for rent. This exclusive right commences <b><?php echo $date= date('Y-m-d')?>.</b>.</textarea>
                                </div>
                                <div class="form-group col-md-12">
                                    <label>RENT</label>
                                    <textarea name="rent" id="editor2" class="form-control" >Property situate @ RENT</textarea>
                                </div>
                                <input type="hidden" name="property_id" value="{{@$property_id}}">
                                <input type="hidden" name="doc_type" value="{{@$doc_type}}">
                                {{--<input type="text" name="doc_type" value="{{@$doc_type}}" class="form-control">--}}
                                <input type="hidden" name="letterhead" value="{{$letterhead}}">

                                <div class="form-group col-md-12">
                                    <label>COMPENSATION</label>
                                    <textarea name="compensation" id="editor3" class="form-control" rows="5">A Finder’s Fee equivalent to the monthly rent will be payable to the Agent on the successful introduction of a tenant,
this Fee includes Inter alia listing the property, site visits for viewing and advertising cost whether in newspapers, by
means of posters or otherwise, and shall defray the expenses of printing and distribution and other announcements
incidental to rental.</textarea>
                                </div>
                                <div class="form-group col-md-12">
                                    <label>WITHDRAWAL</label>
                                    <textarea name="withdrawal" id="editor4" class="form-control" rows="5">In the event that I decide to withdraw the property for rent, whether by reason of inability or unwillingness to rent,
commission shall be payable at the rate of {{@$property->sale_comm_percentage}} % of the above scale or such fee as is reasonable in all the
circumstances. I may withdraw the property for rent only by delivering to the agents 60 days written notice by
registered or certified mail. Any prospective tenant(s) introduced by the agent prior to the property being withdrawn,
who subsequently rent(s) within 6 months thereafter will be covered under the terms of this agreement</textarea>
                                </div>
                                <div class="form-group col-md-12">
                                    <label>BINDING CLAUSE</label>
                                    <textarea name="binding" id="editor5" class="form-control" rows="5">On my acceptance hereof, this agreement shall be binding upon each of us and our respective heirs and Successors.
This agreement shall not be assigned. If this agreement is signed by two or more persons, as owners of the property,
the liability of such persons hereunder shall be joint and several.</textarea>
                                </div>
                                <div class="form-group col-md-12">
                                    <label>ENTIRE AGREEMENT AND GOVERNING LAW</label>
                                    <textarea name="agreement" id="editor6" class="form-control" rows="5">This constitutes our complete agreement, supersedes all prior discussion, negotiations and agreements written or
oral. This agreement shall be governed by the laws of Barbados and may not be amended or modified except in
writing signed by all parties hereto.</textarea>
                                </div>
                                <div class="form-group col-md-12">
                                    <label>DISCLAIMER</label>
                                    <textarea name="disclaimer" id="editor7" class="form-control" rows="5">All statements made in relation to my property are made without responsibility on the part of the agents.</textarea>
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
        $('#editor3').summernote({height: 250});
        $('#editor4').summernote({height: 250});
        $('#editor5').summernote({height: 250});
        $('#editor6').summernote({height: 250});
        $('#editor7').summernote({height: 250});

    </script>
@stop
