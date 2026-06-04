@extends('layouts.app')

@section('page-title', __('Contacts'))
@section('page-heading', __('Contacts'))

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('users.index') }}">@lang('Users')</a>
    </li>
    <li class="breadcrumb-item active">
        @lang('Create')
    </li>
@stop


@section('styles')
    <style>
    .pac-container {
    background-color: #fff;
    position: absolute!important;
    z-index: 1000;
    border-radius: 2px;
    border-top: 1px solid #c1d7e3;
    font-family: Arial,sans-serif;
    box-shadow: 0 2px 6px rgba(0,0,0,0.3);
    -moz-box-sizing: border-box;
    -webkit-box-sizing: border-box;
    box-sizing: border-box;
    overflow: hidden;
    top:1400px !important;
    }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" integrity="sha512-nMNlpuaDPrqlEls3IX/Q56H36qvBASwb3ipuo3MxeWbsQB1881ox0cRv7UPTgBlriqoynt35KjEwgGUeUXIPnw==" crossorigin="anonymous" />
@stop


@section('content')

    <div class="row">
        <div class="col-md-6">
            <h1>Contacts</h1>
        </div>
        <div class="col-md-6">
            <a href="/crm/contact-list" class="btn btn-primary btn-rounded float-right">
                <i class="simple-icon-arrow-left"></i>
                @lang('Back')
            </a>
        </div>
        <div class="col-md-12 separator mb-5"></div>
    </div>

@include('partials.messages')


    {!! Form::open(['route' => 'crm.contact_save', 'id' => 'contact_save']) !!}

<input type="text" id="contactId" name="contactId" hidden  value="{{ @$contact["id"] ?? 0 }}">
    <div class="col-12 mb-4">
        <div class="card mb-4">
            <div id="smartWizardClickable">
                <ul class="card-header">
                    <li><a href="#defaultStep1"><small>Contact Details</small></a></li>
                    <li><a href="#defaultStep2"><small>Contact Relations</small></a></li>

                </ul>
                <div class="card-body">
                    <div id="defaultStep1">
                        <form id="createcontactform1">
                            <div class="row border-wrap">

                                <div class="col-md-4">
                                    <p>Type of Contact</p>

                                    <div class="custom-control custom-radio" style="display: inline-block">
                                        <input type="radio" id="person" name="type" class="custom-control-input" value="person" @if(@$contact["type"]=='person') checked @endif required>
                                        <label class="custom-control-label" for="person">Person</label>
                                    </div>
                                    <div class="custom-control custom-radio" style="display: inline-block">
                                        <input type="radio" id="company" name="type" class="custom-control-input" value="company" @if(@$contact["type"]=='company') checked @endif required>
                                        <label class="custom-control-label" for="company">Company</label>
                                    </div>
                                </div>

                            </div>
                            <div class="row border-wrap mt-3">

                                <div class="col-md-12 mt-1">
                                    <p><b>Contact Person</b></p>
                                </div>

                                <div class="col-md-4 personal">
                                    <div class="form-group">
                                        <label for="region">@lang('Job Title') </label>
                                        <input type="text"
                                               class="form-control input-solid"
                                               id="region"
                                               placeholder="@lang('Job Title')"
                                               name="client_job_title"
                                               value="{{ $contact["job_title"] ?? '' }}"
                                        >
                                    </div>
                                </div>

                                <div class="col-md-4 personal">
                                    <div class="form-group">
                                        <label for="first_name">@lang('First Name')</label>
                                        <input type="text"
                                               class="form-control input-solid"
                                               id="first_name"
                                               placeholder="@lang('First Name')"
                                               name="client_first_name"
                                               value="{{ $contact->first_name ?? '' }}"

                                               >
                                    </div>
                                </div>

                                <div class="col-md-4 personal">
                                    <div class="form-group">
                                        <label for="last_name">@lang('Last Name')</label>
                                        <input type="text"
                                               class="form-control input-solid"
                                               id="last_name"
                                               placeholder="@lang('Last Name')"
                                               name="client_last_name"
                                               value="{{ $contact->last_name ?? '' }}"
                                               >
                                    </div>
                                </div>

                                <div class="col-md-12 personal">
                                    <div class="form-group" style="width: 100%">
                                        <label for="company_name">@lang('Company Name')</label>
                                        <br>
                                        <select class="custom-select" name="company_id" id="company_id">
                                            <option value='0'> -- Select Company --</option>
                                            <option value='{{ $contact->company_id ?? '' }}' selected> {{ $contact->company_name ?? '' }}</option>

                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-12 company-name">
                                    <div class="form-group">
                                        <label for="company_name">@lang('Company Name') </label>
                                        <input type="text" name="company" value="{{$contact->company_name ?? ''}}" class="form-control">
                                    </div>
                                </div>


                                <div class="col-md-12 mt-1">
                                    <p><b>Contact Info</b></p>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="phone">@lang('Phone')</label>
                                        <input type="text"
                                               class="form-control input-solid"
                                               id="phone"
                                               placeholder="@lang('Phone')"
                                               name="client_phone"
                                               value="{{ $contact->phone ?? '' }}"
                                               >
                                        <input type="hidden" name="id" value="{{ @$contact["id"] }}">
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="email">@lang('Email')</label>
                                        <input type="email"
                                               class="form-control input-solid"
                                               id="email"
                                               placeholder="@lang('Email')"
                                               name="client_email"
                                               value="{{ $contact->email ?? '' }}"
                                               >
                                    </div>
                                </div>


                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="region">@lang('Skype') </label>
                                        <input type="text"
                                               class="form-control input-solid"
                                               id="region"
                                               placeholder="@lang('Skype Id')"
                                               name="client_skype"
                                               value="{{ $contact->skype ?? '' }}"
                                        >
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="description">@lang('Description') </label>
                                        <textarea type="text"
                                                  class="form-control input-solid"
                                                  id="address"
                                                  placeholder="@lang('Description')"
                                                  name="client_description"

                                        >{{ $contact->description ?? '' }}</textarea>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="address">@lang('Address') </label>
                                        <input type="text"
                                               class="form-control input-solid"
                                               id="address"
                                               placeholder="@lang('Address')"
                                               name="formatted_address"
                                               value="{{ $address->line1 ?? '' }}"
                                        >
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="region">@lang('City') </label>
                                        <input type="text"
                                               class="form-control input-solid"
                                               id="region"
                                               placeholder="@lang('City')"
                                               name="client_region"
                                               value="{{ $address->line2 ?? '' }}"
                                        >
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="country">@lang('Country')</label>
                                        <select class="custom-select" name="client_country_id" id="client_country_id" >
                                            <option value="">----------</option>
                                            @if(isset($counrtries))
                                                @foreach($counrtries as $counrty)
                                                    <option value="{{$counrty->id}}" @if(@$address->country_id==$counrty->id) selected @endif>{{$counrty->name}}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                               </div>
                                <div class="col-md-4" id="parish_id">
                                    <div class="form-group">
                                        <label for="country">@lang('Parish') </label>
                                        <select class="custom-select" name="client_city_id" id="client_city_id" >
                                            <option value="">----------</option>
                                            @if(isset($cities))
                                                @foreach($cities as $city)
                                                    <option value="{{$city->id}}" @if(@$address->city_id==$city->id) selected @endif>{{$city->name}}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>



                                {{--Select 2 Autocomplete--}}
                                <div class="col-md-4">
                                    <div class="form-group" style="width: 100%">
                                        <label for="client_refer_id">@lang('Referred By')</label>
                                        <select class="custom-select" name="client_refer_id" id="client_refer_id">
    @if(!empty($refered_by->refered_by))

                                            <option value='{{ $refered_by->refered_by ?? '' }}' selected> {{ $refered_by->email ?? '' }}
</option>

											
											@endif
                                        </select>
										
                                    </div>
                                </div>

                            </div>

                        <div class="form-group col-md-12">
                            <div class="map_canvas" style="height: 400px"></div>
                            @if(@$address["line1"]!='')
                                @php
                                    $location  = @$address["line1"]
                                @endphp
                            @else
                                @php
                                    $location  = 'Suite 3 Welches St. Thomas, BB22025, Barbados';
                                @endphp
                            @endif
                            <input id="geocomplete" type="text" placeholder="Type in an address" value="{{@$location}}" style="width: 40%;margin-top: 5px"/>
                            <input id="find" type="button" value="find" />
                        </div>

                        <div class="col-md-12">
                            <button type="submit" class="btn btn-primary btn-rounded float-right" value="valuation1Form" >
                                @if(isset($contact))
                                    @lang('Update User')
                                @else
                                    @lang('Create User')
                                @endif
                            </button>
                        </div>
                        </form>
                    </div>
                    <div id="defaultStep2">
                        <div>
                                    <table class="table table-borderless table-striped">
                                        <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Name</th>
                                            <th>Relation</th>
                                            <th>Created At</th>
                                            <th>View</th>

                                        </tr>
                                        </thead>
                                        <tbody>
                                        @if(@$contact["id"] > 0)
                                        @foreach($relations as $relation)
                                           <tr>
                                             <td>{{$relation->contact_id}}</td>
                                               <td>{{$relation->name}}</td>
                                               <td>{{$relation->relation}}</td>
                                               <td>{{$relation->created_at}}</td>
                                                <td><a href="{{$relation->url}}" class="btn btn-icon edit" title="View Relation"><i class="fas simple-icon-link edit-icon"></i></a></td>
                                           </tr>
                                            @endforeach
                                            @endif
                                        </tbody>
                                    </table>
                                </div>

                    </div>
                    <div class="clearfix"></div>


                    </div>
            </div>
        </div>
    </div>
<br>
@stop
@section('styles')
    {!! HTML::style('css/vendor/dataTables.bootstrap4.min.css') !!}
    {!! HTML::style('css/vendor/datatables.responsive.bootstrap4.min.css') !!}

@stop

@section('scripts')

    {{--<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.js"></script>--}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js" integrity="sha512-2ImtlRlf2VVmiGZsjm9bEyhjGW4dU7B6TNwh/hx/iSByxNENtj3WVE6o/9Lj4TJeVXPi4bnOIMXFIJJAeufa0A==" crossorigin="anonymous"></script>
    <script defer
            src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAHUdAPQxPuUCVtf47siqKkruTavMu8mT4&libraries=places">

    </script>
    <script src="/js/jquery.geocomplete.js"></script>
    <script type="text/javascript">

        // CSRF Token
        $(document).ready(function(){
            var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');

            $( "#client_refer_id" ).select2({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                ajax: {
                    url: "/crm/search",
                    type: "GET",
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
            $( "#company_id").select2({
                ajax: {
                    url: "/crm/company/search/",
                    type: "GET",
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

        });
    </script>
    <script type="text/javascript">


        $(document).ready(function(){

         var  firstval =$("input[type=radio]:checked").val();
         if(firstval=='company')
         {
             $(".personal").hide()
             $(".company-name").show()
         }else
         {
             $(".personal").show()
             $(".company-name").hide()
         }
            $('input[type="radio"]').click(function(){
                var inputValue = $(this).attr("value");
if(inputValue=='company')
{
    $(".personal").hide()
    $(".company-name").show()
}else
{
    $(".personal").show()
    $(".company-name").hide()
}
            });
        });

        $('#client_country_id').on('change', function() {
            var client_country_id                 = $('#client_country_id option:selected').html();
           // console.log(client_country_id)
            if($.trim(client_country_id)=='Barbados')
            {
                $("#parish_id").show();
            }
            else
            {
                $("#parish_id").hide();
            }

        });

        $(document).ready(function()
         {
        $(function(){
            $("#geocomplete").geocomplete({
                map: ".map_canvas",
                details: "form ",
                markerOptions: {
                    draggable: true
                }
            });

            $("#geocomplete").bind("geocode:dragged", function(event, latLng){
                //alert('kk')
                $("input[name=lat]").val(latLng.lat());
                $("input[name=lng]").val(latLng.lng());
                var geocoder = new google.maps.Geocoder();
                geocoder.geocode({
                    'latLng': latLng

                }, function (results, status) {
                    if (status == google.maps.GeocoderStatus.OK) {
                        if (results[0]) {
                            $("input[name=formatted_address]").val(results[0].formatted_address);
                            var value=results[0].formatted_address.split(",");
                            count=value.length;
                            country=value[count-1];
                            state=value[count-2];
                            city=value[count-3];
                            $.trim(country)
                            $("input[name=client_region]").val($.trim(city));
                            $("input[name=country]").val($.trim(country));

                            $("#client_country_id option").each(function () {
                                if ($(this).html() == $.trim(country))
                                {
                                    if($.trim(country)=='Barbados')
                                    {
                                        $("#parish_id").show();
                                    }
                                    else
                                    {
                                        $("#parish_id").hide();
                                    }
                                    $(this).attr("selected", "selected");
                                    return;
                                }
                            });
                        }
                    }
                });

                $("#reset").show();
            });

            $("#geocomplete").bind("geocode:result", function(event, result){
                if (result) {
                    console.log(result);
                    var value=result['formatted_address'].split(",");
                    count=value.length;
                    country=value[count-1];
                    state=value[count-2];
                    city=value[count-3];
                    //$('#client_country_id option').attr("selected", "");

                    $("#client_country_id option").each(function () {
                        if ($(this).html() == $.trim(country))
                        {
                            if($.trim(country)=='Barbados')
                            {
                                $("#parish_id").show();
                            }
                            else
                            {
                                $("#parish_id").hide();
                            }
                            $(this).attr("selected", "selected");
                            return;
                        }
                    });

                }

            });
            $("#reset").click(function(){
                $("#geocomplete").geocomplete("resetMarker");
                $("#reset").hide();
                return false;
            });

            $("#find").click(function(){
                $("#geocomplete").trigger("geocode");
            }).click();
        });
        });
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/typeahead.js/0.11.1/typeahead.bundle.min.js"></script>

@stop
