@extends('layouts.app')

@section('page-title', __('Purchase Request'))
@section('page-heading', __('Purchase Request'))

@section('breadcrumbs')
    <li class="breadcrumb-item">
    </li>
    <li class="breadcrumb-item active">
    </li>
@stop
<style>
    #map {
        height: 250px;
    }
</style>
@section('content')

    <div class="row">
        <div class="col-md-6">
            <h1>Purchase Request - #
            </h1>
            <span></span>
            <br>
            <span></span>
        </div>
        <div class="col-md-6">
            <a href="{{ route('purchase-requests.list') }}" class="btn btn-primary btn-rounded float-right">
                <i class="fas simple-icon-arrow-left-circle mr-2"></i>
                @lang('Back')
            </a>
        </div>
        <div class="col-md-12 separator mb-5"></div>
    </div>


    @include('partials.messages')

    {!! Form::open(['route' => 'purchase-requests.store', 'method' => 'POST', 'id' => 'role-form']) !!}
    <div class="card mb-4">
        <div class="card-body">

            <div class="row">
                <div class="col-md-12">
                    <h5 class=""><b>Customer Details</b> &nbsp;<button type="button" class="btn btn-primary mb-1 btn-square" data-toggle="modal" data-target="#createContact">Create Contact <span class="glyph-icon simple-icon-user-follow ml-2"></span></button></h5></h5>
                    <hr>

                    <div class="form-row">
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Select Customer')</label>
                            <select class="custom-select" name="contact_id" id="contact_id" >
                                <option value='0'> -- Select Contact --</option>
                            </select>
                            {{--<select class="form-control select2-single contact-det" id="contact_id"  name="contact_id" data-width="100%">--}}
                            {{--<option value="" label="&nbsp;">-----------</option>--}}
                            {{--@if(isset($contacts))--}}
                            {{--@foreach($contacts as $contact)--}}
                            {{--<option value="{{$contact->id}}" @if($property_data->crm_contact_id ==$contact->id) selected @endif>{{$contact->first_name}}</option>--}}
                            {{--@endforeach--}}
                            {{--@endif--}}
                            {{--</select>--}}
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Customer First Name')</label>
                            <input type="text" class="form-control" name="customer_first_name" id="customer_first_name" value=""  readonly>
                        </div>

                        <div class="form-group col-md-3">
                            <label for="name">@lang('Customer Last Name')</label>
                            <input type="text" class="form-control" name="customer_last_name" id="customer_last_name" value="" readonly>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Customer Phone')</label>
                            <input type="text" class="form-control" value="" name="customer_phone" id="customer_phone"  readonly>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Customer Email')</label>
                            <input type="email" class="form-control" name="customer_email"  id="customer_email" value="" readonly>
                        </div>

                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <h5 class=""><b>Preferences</b></h5>
                    <hr>
                    <div class="form-row">
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Prefered City')</label>
                            <input type="text" class="form-control" value="" name="prefered_city">
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Prefered Parish')</label>
                            <input type="text" class="form-control" value="" name="prefered_state">
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Type of Property')</label>
                            <select class="form-control" name="type" id="type" required>
                                <option value="">Select</option>
                                @if(isset($categories))
                                    @foreach($categories as $category)
                                        <option value="{{$category->id}}">{{$category->name}}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Extension')</label>
                            <input type="text" class="form-control" value="" name="extension">
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Minimum Bedrooms')</label>
                            <select class="form-control" name="no_of_bedrooms_min" id="no_of_bedrooms_min"><option  value="">Minimum Bedrooms</option>
                                <option value="0" >any</option>
                                @for($i=1;$i<6;$i++)
                                    <option value="{{$i}}" >{{$i}}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Minimum Bathrooms')</label>
                            <select class="form-control" name="no_of_bathrooms_min"><option  value="">Minimum Bathrooms</option>
                                <option value="0" >any</option>
                                @for($i=1;$i<6;$i++)
                                    <option value="{{$i}}">{{$i}}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Minimum Square Footage')</label>
                            <input type="number" class="form-control" value="" name="square_footage" required>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Price Range From')</label>
                            <select class="form-control" name="price_min">
                                <option value="">Price Range From</option>
                                @for($i=0;$i<10000000;$i+=10000)
                                    <option value="{{$i}}" >Bds$ {{number_format($i)}}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name">@lang('Price Range To')</label>
                            <select class="form-control" name="price_max"><option value="">Price Range To</option>
                                @for($i=0;$i<10000000;$i+=10000)
                                    <option value="{{$i}}" >Bds$ {{number_format($i)}}</option>
                                @endfor</select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <h5 class=""><b>Additional Info</b></h5>
                    <hr>
                    <div class="form-row">
                        <div class="form-group col-md-12">
                            <label for="name">@lang('')</label>
                            <textarea class="form-control" rows="4" name="add_info"></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <button type="submit" class="btn btn-primary mt-5" >
        {{ __( 'Save') }}
    </button>

    {!! Form::close() !!}
    <div id="createContact" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true" style="display: none;">
        {!! Form::open([ 'method' => 'POST','class'=>'','enctype'=>'multipart/form-data','id' => 'contactForm']) !!}

        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalGridLabel">CREATE CONTACT</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="container-fluid">
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <div class="mb-4">
                                    <div class="custom-control custom-radio" style="display:inline-block;">
                                        <input type="radio" id="customRadio1" name="type" class="custom-control-input" value="person">
                                        <label class="custom-control-label" for="customRadio1">Person</label>
                                    </div>
                                    <div class="custom-control custom-radio" style="display:inline-block;">
                                        <input type="radio" id="customRadio2" name="type" class="custom-control-input" value="company">
                                        <label class="custom-control-label" for="customRadio2">Company</label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label for="name">@lang('First Name')</label>
                                <input type="text"
                                       class="form-control input-solid"
                                       id="fname"
                                       name="fname"
                                       value="" required>
                            </div>
                            <div class="col-md-4">
                                <label for="name">@lang('Last Name')</label>
                                <input type="text"
                                       class="form-control input-solid"
                                       id="lname"
                                       name="lname"
                                       value="">
                            </div>
                            <div class="col-md-4">
                                <label for="name">@lang('Mobile')</label>
                                <input type="text"
                                       class="form-control input-solid"
                                       id="cmobile"
                                       name="cmobile"
                                       value="">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="name">@lang('Email')</label>
                                <input type="text"
                                       class="form-control input-solid"
                                       id="cemail"
                                       name="cemail"
                                       value="" required>
                            </div>
                            <div class="col-md-4">
                                <label for="name">@lang('Skype')</label>
                                <input type="text"
                                       class="form-control input-solid"
                                       id="cskype"
                                       name="cskype"
                                       value="">
                            </div>
                            <div class="col-md-4">
                                <label for="name">@lang('Company')</label>
                                <input type="text"
                                       class="form-control input-solid"
                                       id="company"
                                       name="company"
                                       value="">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="name">@lang('Job title')</label>
                                <input type="text"
                                       class="form-control input-solid"
                                       id="job_title"
                                       name="job_title"
                                       value="">
                            </div>
                            <div class="col-md-4">
                                <label for="name">@lang('Category')</label>

                                <select class="form-control" name="category_id" id="category_id" required>
                                    <option value="">Select</option>
                                    @if(isset($features_subgrp))
                                        @foreach($features_subgrp as $subgrp)
                                            @if($subgrp->option_name=='Contacts-Category' && $subgrp->type=='selectbox' && $subgrp->multiselect_integer==0)
                                                <option value="{{$subgrp->id}}">{{$subgrp->name}}</option>
                                            @endif
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="name">@lang('Reffered By')</label><br>
                                <select class="custom-select form-control contact-det" name="reffered_by" id="reffered_by" data-width="100%" >
                                    <option value='0'> -- Select Contact --</option>
                                </select>
                                {{--<select class="form-control select2-single contact-det" id="reffered_by"  name="reffered_by" data-width="100%">--}}
                                {{--<option value="" label="&nbsp;">-----------</option>--}}
                                {{--@if(isset($contacts))--}}
                                {{--@foreach($contacts as $contact)--}}
                                {{--<option value="{{$contact->id}}" @if($property_data->crm_contact_id ==$contact->id) selected @endif>{{$contact->first_name}}</option>--}}
                                {{--@endforeach--}}
                                {{--@endif--}}
                                {{--</select>--}}
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="name">@lang('Description')</label>
                                <textarea
                                        class="form-control input-solid"
                                        id="desc"
                                        name="desc"
                                        value="" rows="4"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary mb-0">SAVE</button>
                </div>
                {!! Form::close() !!}
            </div>
        </div>
    </div>
    {!! Form::close() !!}

    <script src="https://cdnjs.cloudflare.com/ajax/libs/typeahead.js/0.11.1/typeahead.bundle.min.js"></script>

    <script type="text/javascript">
        // CSRF Token
        var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
        $(document).ready(function() {
            $("#contact_id").select2({
                ajax: {
                    url: "/crm/search",
                    type: "get",
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        return {
                            _token: CSRF_TOKEN,
                            q: params.term // search term
                        };
                    },
                    processResults: function (response) {
                        return {
                            results: response
                        };
                    },
                    cache: true
                }

            });


        $('#contact_id').change(function(e){
            //alert('hh')
            e.preventDefault();
            var contact_id = $(this).val();
            //alert(contact_id)
            if(contact_id != '')
            {
                $.ajax({
                    url:"/properties/contact",
                    type:"POST",
                    dataType: 'json',
                    cache: false,
                    data:{contact_id:contact_id},
                    success:function(json)
                    {
                        if (json['success']) {
                            $('#customer_first_name').val(json['data']['first_name']);
                            $('#customer_last_name').val(json['data']['last_name']);
                            $('#customer_phone').val(json['data']['phone']);
                            $('#customer_email').val(json['data']['email']);
                        }

                    }
                });
            }

        });
            $("#reffered_by").select2({
                ajax: {
                    url: "/crm/search",
                    type: "get",
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        return {
                            _token: CSRF_TOKEN,
                            q: params.term // search term
                        };
                    },
                    processResults: function (response) {
                        return {
                            results: response
                        };
                    },
                    cache: true
                }

            });
            $("form#contactForm").submit(function(e)
            {
               // alert('jjj')
                e.preventDefault();
                var formData = new FormData($(this)[0]);
                $.ajax({
                    url: "/properties/save-contact",
                    type: 'POST',
                    dataType: 'json',
                    data: formData,
                    async: false,
                    success: function(json) {
                        if (json['success']) {
                            console.log(json['id']);
                            console.log(json['name']);
                            $('#contact_id').append(new Option(json['name'],json['id']));
                            $('#reffered_by').append(new Option(json['name'],json['id']));
                            $('#cobroke_contact_id').append(new Option(json['name'],json['id']));
                            $('#createContact').modal('hide');
                            toastr.success('Success', 'You have successfully Created a Contact');

                            return true;
                        }else
                        {
                            //$('#createContact').modal('hide');
                            toastr.error('Error', json['error']);

                        }
                    },
                    cache: false,
                    contentType: false,
                    processData: false
                });
                //return false;
            });
        })

    </script>
@stop

@section('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.blockUI/2.70/jquery.blockUI.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.0.2/js/toastr.min.js"></script>
@stop
