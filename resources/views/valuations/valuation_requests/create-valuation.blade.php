@extends('layouts.app')

@section('page-title', __('Valuations'))
@section('page-heading', __('Users'))

@section('breadcrumbs')
    <li class="breadcrumb-item active">
        @lang('Valuations')
    </li>
@stop

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.js"></script>
<script src="/assets/js/as/create-valuation.js"></script>


@section('content')
<form id="valuation1Form">
    <div class="row">
        <div class="col-md-5">
            <h1>Valuation Request </h1>

                {{--  {{ $data->id }} </h1>  --}}
            {{--  <span class="badge badge-lg {{ $data->status_classname }}" style="vertical-align: super">{{ $data->status_name }}</span>  --}}
        </div>

        <div class="col-md-5">
            <a href="{{ route('valuations.valuation_requests') }}" class="btn btn-primary btn-rounded float-right mr-4">
                {{-- <i class="simple-icon-arrow-left"></i> --}}
                @lang('Generate Pdf')
            </a>
            <a href="{{ route('valuations.downloadPDF') }}" class="btn btn-primary btn-rounded float-right mr-4">
                <i class="simple-icon-arrow-left"></i>
                @lang('Back')
            </a>
            </div>
        </div>
        <div class="col-md-12 separator mb-5"></div>
    {{--  </div>  --}}


    @include('partials.messages')

    @include('valuations.partials.right-nav', ['land_site' => $land_site])




    <div class="card card-right">



            <div class="card-body body-pad ">


                {{-- {!! Form::open(['route' => 'valuations.valuation_requests.saveValuation1', 'id' => 'saveValuation1']) !!} --}}
                <div class="row border-wrap">
                    {{--  <div class="col-md-12">  --}}
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="slno">@lang('Sl No') <span class="required">*</span></label>
                            <input type="text" disabled
                                   class="form-control input-solid"
                                   id="slNo"
                                   placeholder="(@lang('Sl No'))"
                                   name="slNo"
                                   value="{{ $id ? $id : '' }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="date">@lang('Date') <span class="required">*</span></label>
                            <input type="text" disabled
                                   class="form-control input-solid"
                                   id="date"
                                   placeholder="(@lang('18-05-2020'))"
                                   name="date"
                                   value="{{ $date ? $date : '' }}">

                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="source">@lang('Source') <span class="required">*</span></label>
                            <input type="text" disabled
                                   class="form-control input-solid"
                                   id="source"
                                   placeholder="(@lang('Source'))"
                                   name="source"
                                    value="{{ $source }}"
                                   >
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="email">@lang('Status') <span class="required">*</span></label>
                            <select class="custom-select" required name="status"id="status" >
                                <option value="0" selected="">Choose...</option>
                                <option value="1">Pending</option>
                                <option value="2">Completed</option>
                                <option value="3" >Incomplete</option>
                            </select>
                        </div>
                    </div>
                    {{--  <div class="col-md-4">
                        <div class="form-group">
                            <label for="category_id">@lang('Category') <span class="required">*</span></label>

                            <select class="form-control m-bot15" name="category_id">
                                @if($categories->count() > 0)
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ $data->category_id == $category->id ? 'selected=selected' : '' }}>{{ $category->name }}</option>
                                    @endForeach
                                @else
                                    No Record Found
                                @endif
                            </select>

                        </div>


                    </div>  --}}
                    </div>
                    <div class="row border-wrap" id="client_detail">
                    <div class="col-md-12">
                    <h4 class="mb-4 mt-4 fnt-wt-600">
                        @lang('Client Details') <span class="badge badge-add ml-4" data-toggle="modal"
                        data-target="#createcontact" data-name="client"> @lang('Create Contact')  <span class="glyph-icon simple-icon-user-follow ml-2"></span></span>

                     </h4>
                    </div>
                    <div class="modal fade" id="createcontact" tabindex="-1" role="dialog"
                                aria-hidden="true">
                                <div class="modal-dialog modal-xl" role="document">
                                    <div class="modal-content  ">
                                        <div class="modal-header">
                                            <h4 class="mb-4 mt-4 fnt-wt-600">Create Contact</h4>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <form >
                                                <div class="row border-wrap">
                                                    <div class="col-md-3">
                                                       <div class="form-group">
                                                           <label for="company_name">@lang('Company Name') <span class="required">*</span></label>
                                                           <input type="text"
                                                                  class="form-control input-solid"
                                                                  id="company_name"
                                                                  placeholder="(@lang('Company Name'))"
                                                                  name="client_company_name"

                                                                  {{--  value="{{ $data->first_name }}"--}}
                                                                  >
                                                       </div>
                                                   </div>
                                                   <div class="col-md-3">
                                                       <div class="form-group">
                                                           <label for="first_name">@lang('First Name') <span class="required">*</span></label>
                                                           <input type="text"
                                                                  class="form-control input-solid"
                                                                  id="first_name"
                                                                  placeholder="(@lang('First Name'))"
                                                                  name="client_first_name"

                                                                  {{--  value="{{ $data->last_name }}" --}}
                                                                  >
                                                       </div>
                                                   </div>

                                                   <div class="col-md-3">
                                                       <div class="form-group">
                                                           <label for="last_name">@lang('Last Name') <span class="required">*</span></label>
                                                           <input type="text"
                                                                  class="form-control input-solid"
                                                                  id="last_name"
                                                                  placeholder="(@lang('Last Name'))"
                                                                  name="client_last_name"

                                                                  {{--  value="{{ $data->last_name }}" --}}
                                                                  >
                                                       </div>
                                                   </div>
                                                   <div class="col-md-3">
                                                       <div class="form-group">
                                                           <label for="phone">@lang('Phone') <span class="required">*</span></label>
                                                           <input type="text"
                                                                  class="form-control input-solid"
                                                                  id="phone"
                                                                  placeholder="(@lang('Phone'))"
                                                                  name="client_phone"

                                                                  {{--  value="{{ $data->phone }}"--}}
                                                                  >
                                                       </div>
                                                   </div>
                                                   <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="country">@lang('Country') <span class="required">*</span></label>
                                                        <select class="custom-select" name="client_country_id"id="client_country_id"required>
                                                            @if(isset($counrtries))
                                                                @foreach($counrtries as $counrty)
                                                                    <option value="{{$counrty->id}}">{{$counrty->name}}</option>
                                                                @endforeach
                                                            @endif
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="country">@lang('City') <span class="required">*</span></label>
                                                        <select class="custom-select" name="client_city_id"id="client_city_id"required>
                                                            @if(isset($cities))
                                                                @foreach($cities as $city)
                                                                    <option value="{{$city->id}}">{{$city->name}}</option>
                                                                @endforeach
                                                            @endif
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="email">@lang('Email') <span class="required">*</span></label>
                                                        <input type="text"
                                                               class="form-control input-solid"
                                                               id="email"
                                                               placeholder="(@lang('Email'))"
                                                               name="client_email">
                                                               {{--  value="{{ $data->email }}"
                                                               >  --}}
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="country">@lang('Refered By') <span class="required">*</span></label>
                                                        <select class="custom-select" name="client_refer_id"id="client_refer_id"required>
                                                            @if(isset($appraisers))
                                                                @foreach($appraisers as $appraiser)
                                                                <option value="{{$appraiser->id}}">{{$appraiser->username}}</option>
                                                                @endforeach
                                                             @endif
                                                        </select>
                                                    </div>
                                                </div>


                                                   <div class="col-md-12">
                                                       <div class="form-group">
                                                           <label for="address">@lang('Address') <span class="required">*</span></label>
                                                           <input type="text"
                                                                  class="form-control input-solid"
                                                                  id="address"
                                                                  placeholder="(@lang('Address'))"
                                                                  name="client_address"
                                                                  {{--  value="{{ $data->phone }}"--}}
                                                                  >
                                                       </div>
                                                   </div>

                                                   <div class="col-md-3">
                                                       <div class="form-group">
                                                           <label for="region">@lang('region') <span class="required">*</span></label>
                                                           <input type="text"
                                                                  class="form-control input-solid"
                                                                  id="region"
                                                                  placeholder="(@lang('region'))"
                                                                  name="client_region"
                                                                  {{--  value="{{ $data->last_name }}" --}}
                                                                  >
                                                       </div>
                                                   </div>
                                                   <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="region">@lang('Skype') <span class="required">*</span></label>
                                                        <input type="text"
                                                               class="form-control input-solid"
                                                               id="region"
                                                               placeholder="(@lang('Skype Id'))"
                                                               name="client_skype"
                                                               {{--  value="{{ $data->last_name }}" --}}
                                                               >
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="region">@lang('Job Title') <span class="required">*</span></label>
                                                        <input type="text"
                                                               class="form-control input-solid"
                                                               id="region"
                                                               placeholder="(@lang('Job Title'))"
                                                               name="client_job_title"
                                                               {{--  value="{{ $data->last_name }}" --}}
                                                               >
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="description">@lang('Description') <span class="required">*</span></label>
                                                        <input type="text"
                                                               class="form-control input-solid"
                                                               id="address"
                                                               placeholder="(@lang('description'))"
                                                               name="client_description"
                                                               {{--  value="{{ $data->phone }}"--}}
                                                               >
                                                    </div>
                                                </div>



                                            </form>
                                        </div>
                                        <div class="modal-footer mt-4">
                                            <button type="button" class="btn btn-secondary"
                                                data-dismiss="modal">Close</button>
                                                <button type="submit" class="btn badge-add" onclick="create()">
                                                    Create
                                                </button>

                                        </div>
                                    </div>
                                </div>
                            </div>

                    </div>




                    </div>

                    <div class="row border-wrap">
                        <span id="form_1" value="0"></span>
                     <div class="col-md-3">
                        <div class="form-group">
                            <label for="company_name">@lang('Company Name') <span class="required">*</span></label>
                            <input type="text"
                                   class="form-control input-solid"
                                   id="company_name_1"
                                   placeholder="(@lang('Company Name'))"
                                   name="client_company_name"
                                   onkeyup="search(this)"
                                   {{--  value="{{ $data->first_name }}"--}}
                                   >
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="first_name">@lang('First Name') <span class="required">*</span></label>
                            <input type="text"
                                   class="form-control input-solid"
                                   id="first_name_1"
                                   placeholder="(@lang('First Name'))"
                                   name="client_first_name"
                                   onkeyup="search(this)"
                                   {{--  value="{{ $data->last_name }}" --}}
                                   >
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="last_name">@lang('Last Name') <span class="required">*</span></label>
                            <input type="text"
                                   class="form-control input-solid"
                                   id="last_name_1"
                                   placeholder="(@lang('Last Name'))"
                                   name="client_last_name"
                                   onkeyup="search(this)"
                                   {{--  value="{{ $data->last_name }}" --}}
                                   >
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="phone">@lang('Phone') <span class="required">*</span></label>
                            <input type="text"
                                   class="form-control input-solid"
                                   id="phone_1"
                                   placeholder="(@lang('Phone'))"
                                   name="client_phone"
                                   onkeyup="search(this)"
                                   {{--  value="{{ $data->phone }}"--}}
                                   >
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="address">@lang('Address') <span class="required">*</span></label>
                            <input type="text"
                                   class="form-control input-solid"
                                   id="address_1"
                                   placeholder="(@lang('Address'))"
                                   name="client_address"
                                   {{--  value="{{ $data->phone }}"--}}
                                   >
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="city">@lang('City') <span class="required">*</span></label>
                            <input type="text"
                                   class="form-control input-solid"
                                   id="city_1"
                                   placeholder="(@lang('City'))"
                                   name="client_city"
                                   {{--  value="{{ $data->first_name }}"--}}
                                   >
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="region">@lang('region') <span class="required">*</span></label>
                            <input type="text"
                                   class="form-control input-solid"
                                   id="region_1"
                                   placeholder="(@lang('region'))"
                                   name="client_region"
                                   {{--  value="{{ $data->last_name }}" --}}
                                   >
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="email">@lang('Select') <span class="required">*</span></label>
                            <select class="custom-select" name="client_country_id"id="client_country_id_1"required>
                                @if(isset($counrtries))
                                    @foreach($counrtries as $counrty)
                                        <option value="{{$counrty->id}}">{{$counrty->name}}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="email">@lang('Email') <span class="required">*</span></label>
                            <input type="text"
                                   class="form-control input-solid"
                                   id="email_1"
                                   placeholder="(@lang('Email'))"
                                   name="client_email"
                                   onkeyup="search(this)"
                                   >

                                   {{--  value="{{ $data->email }}"
                                   >  --}}
                        </div>
                    </div>


                    <div class="col-md-12" id="appraiser_detail">
                        <h4 class="mb-4 mt-4 fnt-wt-600">
                            @lang('Appraiser Details')

                         </h4>
                        </div>

                        <div class="col-md-12">
                            <div class="pl-0 col-md-6 form-group">
                                <label for="email">@lang('Select') <span class="required">*</span></label>
                                <select class="custom-select" required id="appraiser-select" name ="appraiser_id" onchange="getval(this);">
                                    <option value="0" selected="">Choose...</option>
                                    @if(isset($appraisers))
                                        @foreach($appraisers as $appraiser)
                                            <option value="{{$appraiser->id}}">{{$appraiser->username}}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>

<script>
   function getval(sel)
    {
        var appraisers = @json($appraisers);
        for (const [key, appraiser] of Object.entries(appraisers)) {
                if(sel.value==appraiser.id){
                document.getElementById("appraiser_company_name").value = appraiser.company_name;
                document.getElementById("appraiser_email").value = appraiser.email
                document.getElementById("appraiser_region").value = appraiser.region;
                document.getElementById("appraiser_phone").value = appraiser.phone;
                document.getElementById("appraiser_first_name").value = appraiser.first_name;
                document.getElementById("appraiser_country_id").value = appraiser.country_id.toString();
                document.getElementById("appraiser_last_name").value = appraiser.last_name;
                document.getElementById("appraiser_city").value = appraiser.city;
                document.getElementById("appraiser_address").value = appraiser.address;
            }
        }
    }
</script>
                         <div class="col-md-3">
                            <div class="form-group">
                                <label for="company_name">@lang('Company Name') <span class="required">*</span></label>
                                <input disabled type="text"
                                       class="form-control input-solid"
                                       id="appraiser_company_name"
                                       placeholder="(@lang('Company Name'))"
                                       name="company_name"
                                       {{--  value="{{ $data->first_name }}"--}}
                                       >
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="first_name">@lang('First Name') <span class="required">*</span></label>
                                <input disabled type="text"
                                       class="form-control input-solid"
                                       id="appraiser_first_name"
                                       placeholder="(@lang('First Name'))"
                                       name="first_name"
                                       {{--  value="{{ $data->last_name }}" --}}
                                       >
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="last_name">@lang('Last Name') <span class="required">*</span></label>
                                <input disabled type="text"
                                       class="form-control input-solid"
                                       id="appraiser_last_name"
                                       placeholder="(@lang('Last Name'))"
                                       name="last_name"
                                       {{--  value="{{ $data->last_name }}" --}}
                                       >
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="phone">@lang('Phone') <span class="required">*</span></label>
                                <input disabled type="text"
                                       class="form-control input-solid"
                                       id="appraiser_phone"
                                       placeholder="(@lang('Phone'))"
                                       name="phone"
                                       {{--  value="{{ $data->phone }}"--}}
                                       >
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="address">@lang('Address') <span class="required">*</span></label>
                                <input disabled type="text"
                                       class="form-control input-solid"
                                       id="appraiser_address"
                                       placeholder="(@lang('Address'))"
                                       name="address"
                                       {{--  value="{{ $data->phone }}"--}}
                                       >
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="city">@lang('City') <span class="required">*</span></label>
                                <input disabled type="text"
                                       class="form-control input-solid"
                                       id="appraiser_city"
                                       placeholder="(@lang('City'))"
                                       name="city"
                                       {{--  value="{{ $data->first_name }}"--}}
                                       >
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="religion">@lang('Region') <span class="required">*</span></label>
                                <input disabled type="text"
                                       class="form-control input-solid"
                                       id="appraiser_region"
                                       placeholder="(@lang('Region'))"
                                       name="religion"
                                       {{--  value="{{ $data->last_name }}" --}}
                                       >
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="email">@lang('Select') <span class="required">*</span></label>
                                <select disabled class="custom-select" id="appraiser_country_id"required>
                                    @if(isset($counrtries))
                                        @foreach($counrtries as $counrty)
                                            <option value="{{$counrty->id}}">{{$counrty->name}}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="email">@lang('Email') <span class="required">*</span></label>
                                <input disabled type="text"
                                       class="form-control input-solid"
                                       id="appraiser_email"
                                       placeholder="(@lang('Email'))"
                                       name="email">
                                       {{--  value="{{ $data->email }}">  --}}
                            </div>
                        </div>
                    </div>
                    <div class="row border-wrap" id="applicant">
                        <div class="col-md-12">
                            <h4 class="mb-4 mt-4 fnt-wt-600">
                                @lang('Applicant Details') <span class="badge badge-add ml-4" data-toggle="modal"
                                data-target="#createapplicant" data-name="client"> @lang('Create Contact')  <span class="glyph-icon simple-icon-user-follow ml-2"></span></span>

                             </h4>
                            </div>
                            <div class="modal fade" id="createapplicant" tabindex="-1" role="dialog"
                            aria-hidden="true">
                            <div class="modal-dialog modal-xl" role="document">
                                <div class="modal-content  ">
                                    <div class="modal-header">
                                        <h4 class="mb-4 mt-4 fnt-wt-600">Create Contact</h4>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <form >
                                            <div class="row border-wrap">
                                                <div class="col-md-3">
                                                   <div class="form-group">
                                                       <label for="company_name">@lang('Company Name') <span class="required">*</span></label>
                                                       <input type="text"
                                                              class="form-control input-solid"
                                                              id="company_name"
                                                              placeholder="(@lang('Company Name'))"
                                                              name="client_company_name"
                                                              {{--  value="{{ $data->first_name }}"--}}
                                                              >
                                                   </div>
                                               </div>
                                               <div class="col-md-3">
                                                   <div class="form-group">
                                                       <label for="first_name">@lang('First Name') <span class="required">*</span></label>
                                                       <input type="text"
                                                              class="form-control input-solid"
                                                              id="first_name"
                                                              placeholder="(@lang('First Name'))"
                                                              name="client_first_name"
                                                              {{--  value="{{ $data->last_name }}" --}}
                                                              >
                                                   </div>
                                               </div>

                                               <div class="col-md-3">
                                                   <div class="form-group">
                                                       <label for="last_name">@lang('Last Name') <span class="required">*</span></label>
                                                       <input type="text"
                                                              class="form-control input-solid"
                                                              id="last_name"
                                                              placeholder="(@lang('Last Name'))"
                                                              name="client_last_name"
                                                              {{--  value="{{ $data->last_name }}" --}}
                                                              >
                                                   </div>
                                               </div>
                                               <div class="col-md-3">
                                                   <div class="form-group">
                                                       <label for="phone">@lang('Phone') <span class="required">*</span></label>
                                                       <input type="text"
                                                              class="form-control input-solid"
                                                              id="phone"
                                                              placeholder="(@lang('Phone'))"
                                                              name="client_phone"
                                                              {{--  value="{{ $data->phone }}"--}}
                                                              >
                                                   </div>
                                               </div>
                                               <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="country">@lang('Country') <span class="required">*</span></label>
                                                    <select class="custom-select" name="client_country_id"id="client_country_id"required>
                                                        @if(isset($counrtries))
                                                            @foreach($counrtries as $counrty)
                                                                <option value="{{$counrty->id}}">{{$counrty->name}}</option>
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="country">@lang('City') <span class="required">*</span></label>
                                                    <select class="custom-select" name="client_city_id"id="client_city_id"required>
                                                        @if(isset($cities))
                                                            @foreach($cities as $city)
                                                                <option value="{{$city->id}}">{{$city->name}}</option>
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="email">@lang('Email') <span class="required">*</span></label>
                                                    <input type="text"
                                                           class="form-control input-solid"
                                                           id="email"
                                                           placeholder="(@lang('Email'))"
                                                           name="client_email">
                                                           {{--  value="{{ $data->email }}"
                                                           >  --}}
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="country">@lang('Refered By') <span class="required">*</span></label>
                                                    <select class="custom-select" name="client_refer_id"id="client_refer_id"required>
                                                        @if(isset($appraisers))
                                                            @foreach($appraisers as $appraiser)
                                                            <option value="{{$appraiser->id}}">{{$appraiser->username}}</option>
                                                            @endforeach
                                                         @endif
                                                    </select>
                                                </div>
                                            </div>


                                               <div class="col-md-12">
                                                   <div class="form-group">
                                                       <label for="address">@lang('Address') <span class="required">*</span></label>
                                                       <input type="text"
                                                              class="form-control input-solid"
                                                              id="address"
                                                              placeholder="(@lang('Address'))"
                                                              name="client_address"
                                                              {{--  value="{{ $data->phone }}"--}}
                                                              >
                                                   </div>
                                               </div>

                                               <div class="col-md-3">
                                                   <div class="form-group">
                                                       <label for="region">@lang('region') <span class="required">*</span></label>
                                                       <input type="text"
                                                              class="form-control input-solid"
                                                              id="region"
                                                              placeholder="(@lang('region'))"
                                                              name="client_region"
                                                              {{--  value="{{ $data->last_name }}" --}}
                                                              >
                                                   </div>
                                               </div>
                                               <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="region">@lang('Skype') <span class="required">*</span></label>
                                                    <input type="text"
                                                           class="form-control input-solid"
                                                           id="region"
                                                           placeholder="(@lang('Skype Id'))"
                                                           name="client_skype"
                                                           {{--  value="{{ $data->last_name }}" --}}
                                                           >
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="region">@lang('Job Title') <span class="required">*</span></label>
                                                    <input type="text"
                                                           class="form-control input-solid"
                                                           id="region"
                                                           placeholder="(@lang('Job Title'))"
                                                           name="client_job_title"
                                                           {{--  value="{{ $data->last_name }}" --}}
                                                           >
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="description">@lang('Description') <span class="required">*</span></label>
                                                    <input type="text"
                                                           class="form-control input-solid"
                                                           id="address"
                                                           placeholder="(@lang('description'))"
                                                           name="client_description"
                                                           {{--  value="{{ $data->phone }}"--}}
                                                           >
                                                </div>
                                            </div>



                                        </form>
                                    </div>
                                    <div class="modal-footer mt-4">
                                        <button type="button" class="btn btn-secondary"
                                            data-dismiss="modal">Close</button>
                                        <button type="button" class="btn btn-primary" onclick="create1()">Create Contact</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                </div>
                    </div>






                    <div class="row border-wrap">
                        <div class="col-md-3">
                            <div class="form-group">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="Property_right_appraised5"value="1" onclick="checkSame();" name="applicant_client_status" >
                            <label class="custom-control-label" for="Property_right_appraised5">Same as Client</label>
                        </div>
                            </div></div>
                    </div>
                    <div class="row border-wrap">
                        <span id="form_2" value="0"></span>
                             <div class="col-md-3">
                                <div class="form-group">
                                    <label for="company_name">@lang('Company Name') <span class="required">*</span></label>
                                    <input type="text"
                                           class="form-control input-solid"
                                           id="company_name_2"
                                           placeholder="(@lang('Company Name'))"
                                           name="applicant_company_name"
                                           {{--  value="{{ $data->first_name }}"--}}
                                           onkeyup="search(this)"
                                           >
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="first_name">@lang('First Name') <span class="required">*</span></label>
                                    <input type="text"
                                           class="form-control input-solid"
                                           id="first_name_2"
                                           placeholder="(@lang('First Name'))"
                                           name="applicant_first_name"
                                           {{--  value="{{ $data->last_name }}" --}}
                                           onkeyup="search(this)"
                                           >
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="last_name">@lang('Last Name') <span class="required">*</span></label>
                                    <input type="text"
                                           class="form-control input-solid"
                                           id="last_name_2"
                                           placeholder="(@lang('Last Name'))"
                                           name="applicant_last_name"
                                           onkeyup="search(this)"
                                           {{--  value="{{ $data->last_name }}" --}}
                                           >
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="phone">@lang('Phone') <span class="required">*</span></label>
                                    <input type="text"
                                           class="form-control input-solid"
                                           id="phone_2"
                                           placeholder="(@lang('Phone'))"
                                           name="applicant_phone"
                                           onkeyup="search(this)"
                                           {{--  value="{{ $data->phone }}"--}}
                                           >
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="address">@lang('Address') <span class="required">*</span></label>
                                    <input type="text"
                                           class="form-control input-solid"
                                           id="address_2"
                                           placeholder="(@lang('Address'))"
                                           name="applicant_address"
                                           onkeyup="search(this)"
                                           {{--  value="{{ $data->phone }}"--}}
                                           >
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="city">@lang('City') <span class="required">*</span></label>
                                    <input type="text"
                                           class="form-control input-solid"
                                           id="city_2"
                                           placeholder="(@lang('City'))"
                                           name="applicant_city"
                                           onkeyup="search(this)"
                                           {{--  value="{{ $data->first_name }}"--}}
                                           >
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="region">@lang('region') <span class="required">*</span></label>
                                    <input type="text"
                                           class="form-control input-solid"
                                           id="region_2"
                                           placeholder="(@lang('region'))"
                                           name="applicant_region"
                                           onkeyup="search(this)"
                                           {{--  value="{{ $data->last_name }}" --}}
                                           >
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="email">@lang('Select') <span class="required">*</span></label>
                                    <select class="custom-select" name="applicant_country_id"id="applicant_country_id_2"required>
                                        @if(isset($counrtries))
                                            @foreach($counrtries as $counrty)
                                                <option value="{{$counrty->id}}">{{$counrty->name}}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="email">@lang('Email') <span class="required">*</span></label>
                                    <input type="text"
                                           class="form-control input-solid"
                                           id="email_2"
                                           placeholder="(@lang('Email'))"
                                           name="applicant_email"
                                           onkeyup="search(this)"
                                           >

                                           {{--  value="{{ $data->email }}"
                                           >  --}}
                                </div>
                            </div>
                    </div>

                    <div class="row m-4">
                        <div class="col-sm-12 text-right">
                            <button type="submit" class="btn badge-add" value="valuation1Form">
                                Save
                            </button>
                        </div>
                    </div>
                </div>
            </div>


            @include('valuations.partials.property', ['land_site' => $land_site])


            @include('valuations.partials.neighbourhood', ['land_site' => $land_site])
           {{--  Conformity  --}}
           @include('valuations.partials.conformity', ['land_site' => $land_site])

           @include('valuations.partials.present-land-use', ['land_site' => $land_site])





            @include('valuations.partials.distance-to', ['land_site' => $land_site])

            @include('valuations.partials.land-site', ['land_site' => $land_site])
            @include('valuations.partials.services', ['land_site' => $land_site])
            @include('valuations.partials.landtax-plot1', ['land_site' => $land_site])

            @include('valuations.partials.income', ['land_site' => $land_site])

            @include('valuations.partials.size', ['land_site' => $land_site])
        </div>
    </div>
</div>

</form>
                    <script type="text/javascript">

                        function create(){

                            event.preventDefault();
                            $.ajax({
                              url: "/crm/save",
                              type:"POST",
                              data:{
                                "_token": "{{ csrf_token() }}",
                                client_email : $("input[name=client_email]").val(),
                                client_country_id :document.getElementById('client_country_id').value,
                                client_city_id :document.getElementById('client_city_id').value,
                                client_refer_id :document.getElementById('client_refer_id').value,
                                client_region : $("input[name=client_region]").val(),
                                client_description : $("input[name=client_description]").val(),
                                client_address : $("input[name=client_address]").val(),
                                client_job_title : $("input[name=client_job_title]").val(),
                                client_skype : $("input[name=client_skype]").val(),
                                client_phone : $("input[name=client_phone]").val(),
                                client_last_name : $("input[name=client_last_name]").val(),
                                client_first_name : $("input[name=client_first_name]").val(),
                                client_company_name : $("input[name=client_company_name]").val(),

                              },
                              success:function(response){

                                if(response.success){
                                    $('#createcontact').modal('hide');
                                }else{
                                    window.alert("email already existing");
                                }
                              },
                             });
                            }


                          </script>

                          <script type="text/javascript">

                            function create1(){
                                debugger
                                event.preventDefault();
                                $.ajax({
                                  url: "/crm/save",
                                  type:"POST",
                                  data:{
                                    "_token": "{{ csrf_token() }}",
                                    client_email : $("input[name=client_email]").val(),
                                    client_country_id :document.getElementById('client_country_id').value,
                                    client_city_id :document.getElementById('client_city_id').value,
                                    client_refer_id :document.getElementById('client_refer_id').value,
                                    client_region : $("input[name=client_region]").val(),
                                    client_description : $("input[name=client_description]").val(),
                                    client_address : $("input[name=client_address]").val(),
                                    client_job_title : $("input[name=client_job_title]").val(),
                                    client_skype : $("input[name=client_skype]").val(),
                                    client_phone : $("input[name=client_phone]").val(),
                                    client_last_name : $("input[name=client_last_name]").val(),
                                    client_first_name : $("input[name=client_first_name]").val(),
                                    client_company_name : $("input[name=client_company_name]").val(),

                                  },
                                  success:function(response){

                                    if(response.success){
                                        if(response.success){
                                            $('#applicant').modal('hide');
                                        }else{
                                            window.alert("email already existing");
                                        }
                                    }
                                  },
                                 });
                                }


                              </script>


<script type="text/javascript">

    $('#valuation1Form').on('submit',function(event){
        $("input[name=status]")
        debugger
        event.preventDefault();
        $.ajax({
          url: "/valuations/save-valuation1",
          type:"POST",
          data:{
            "_token": "{{ csrf_token() }}",
            status :document.getElementById('status').value,
            id :$("input[name=slNo]").val(),
            client_id :document.getElementById('form_1').value,
            appraiser_id : $("input[name=appraiser_id]").val(),
            applicant_id : document.getElementById('form_2').value
          },
          success:function(response){
            console.log(response);
          },
         });
        });

        $(document).ready(function() {
            $('a[href^="#"]').click(function() {
                var target = $(this.hash);
                if (target.length == 0) target = $('a[name="' + this.hash.substr(1) + '"]');
                if (target.length == 0) target = $('html');
                $('html, body').animate({ scrollTop: target.offset().top-100 }, 1000);
                return false;
            });



          });







      </script>
{{-- for --}}

                                {{-- {!! Form::close() !!} --}}
















{{--  map view  --}}







    @stop

@section('styles')


@stop

@section('scripts')



@stop
