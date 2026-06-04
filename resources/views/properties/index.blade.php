@extends('layouts.app')

@section('page-title', __('Properties'))
@section('page-heading', __('Properties'))

@section('breadcrumbs')

@stop
@section('styles')
    {!! HTML::style('css/vendor/dataTables.bootstrap4.min.css') !!}
    {!! HTML::style('css/vendor/datatables.responsive.bootstrap4.min.css') !!}

@stop
@section('content')

    <div class="row">
        <div class="col-md-6">
            <h1>Properties
                </h1>
        </div>
        <div class="col-md-6">
            <a href="" id="menu-toggle" class="btn btn-primary  float-right" style="margin-right: 10px">
                <i class ="fas iconsminds-filter-2"></i>Filter</a>&nbsp;

            <a href="{{ route('properties.create') }}" class="btn btn-primary mb-3 float-right" style="margin-right: 10px">
                <i class="fas simple-icon-plus mr-2"></i>
                @lang('Create Property')</a>
{{--                        <a href="{{ route('properties.import.valuation') }}" class="btn btn-primary mb-3 float-right" style="margin-right: 10px">--}}
{{--                            <i class="fas simple-icon-plus mr-2"></i>--}}
{{--                            @lang('Import val')</a>--}}

{{--            <a href="{{ route('properties.import') }}" class="btn btn-primary mb-3 float-right" style="margin-right: 10px">--}}
{{--                <i class="fas simple-icon-plus mr-2"></i>--}}
{{--                @lang('Import')</a>--}}
{{--            <a href="{{ route('properties.import.images') }}" class="btn btn-primary mb-3 float-right" style="margin-right: 10px">--}}
{{--                <i class="fas simple-icon-plus mr-2"></i>--}}
{{--                @lang('Import Images')</a>--}}

        </div>
        <div class="col-md-12 separator mb-5"></div>
    </div>
    @include('partials.messages')

    <div class="card">
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-12">
                    <div class="portlet light bordered custom_portlet_light">
                        <h5><b>  @if(trim(@$_GET['customer_first_name'])!='' || trim(@$_GET['customer_last_name'])!='' || trim(@$_GET['customer_email'])!='')Search Results For : @foreach ($_GET as $key => $value)
                                    @if(trim($key)=='customer_first_name')
                                       {{ucwords(str_replace("_", " ", $value))}} {{ucwords(str_replace("_", " ", $_GET['customer_last_name']))}} ({{ucwords(str_replace("_", " ", $_GET['customer_email']))}}) <a href="mailto:{{$_GET['customer_email']}}"><i class="fas iconsminds-mail-open" style="font-size: 25px;color:#145388"></i></a>
                                    @endif
                                        @endforeach
                                    @endif</b></h5><br>
                        <h5><i class="fas iconsminds-filter-2" aria-hidden="true"></i> Filters : &nbsp;
                            <?php

                            $filter_found = false;
                            foreach ($_GET as $key => $value) {
                            $value1='';
                            $value2=[];
                            if(trim($key)!='address' && trim($key)!='status' && trim($key)!='page' && trim($key)!='customer_last_name' && trim($key)!='customer_first_name' && trim($key)!='customer_email' && trim($value)!='' && trim($key)!='type') {
                            $filter_found = true;
                            ?>
                            <button class="btn btn-secondary default mb-1" onclick="removeValueAndSubmitFilter('<?php echo $key;?>');"><?php echo ucwords(str_replace("_", " ", $key));?> : <?php echo $value;?> <i class="fas simple-icon-close
" aria-hidden="true"></i></button>
                            <?php
                            }elseif(trim($key)!='address' && trim($key)!='status' && trim($key)!='page' && trim($key)=='type' && trim($value)!='')
                                {
                                 $filter_found = true;
                                    if(isset($categories))
                                        {
                                          foreach($categories as $category)
                                              {
                                                  if($category->id==trim($value))
                                                      {
                                                          $value1 =  $category->name;
                                                      }

                                                   }

                                        }?>

                                         <button class="btn btn-secondary default mb-1" onclick="removeValueAndSubmitFilter('<?php echo $key;?>');"><?php echo ucwords(str_replace("_", " ", $key));?> : <?php echo $value1;?> <i class="fas simple-icon-close
" aria-hidden="true"></i></button>
                              <?php }elseif(trim($key)=='address')
                                {
                                if(isset($address))
                                    {
                                        foreach($address as $addres){
                                            if(isset($_GET['address']))
                                            {
                                            foreach($_GET['address'] as $feature){
                                            if($feature==$addres->id)
                                            {
                                                $filter_found = true;
                                                $value2[] =  $addres->name;
                                             }

                                            }
                                          }
                                        }
                                    }

                         ?>
                            <?php foreach($value2 as $val){ //echo $val};?>
                                    <button class="btn btn-secondary default mb-1" onclick="removeValueAndSubmitFilter('<?php echo $key;?>');"><?php echo ucwords(str_replace("_", " ", $key));?> : {{$val}} <i class="fas simple-icon-close
" aria-hidden="true"></i></button>
<?php }?>
                              <?php  }
                            }
                            if($filter_found){ ?>
{{--                            <button class="btn btn-dark default mb-1" onclick="clearFilterForm();">Clear All <i class="fas simple-icon-close--}}
{{--" aria-hidden="true"></i></button>--}}
                            <?php }else{ ?>
                            No filters applied
                            <?php }?>
                        </h5>
                    </div>
                </div>
            </div>
            <div class="row" >
                <div class="col-md-12 col-lg-12 col-xl-12">

                    <div class="row">

                        <div class="col-md-6">

                            <div class="card mb-4 progress-banner count-bars">
                                <div class="card-body">
                                            <p class="lead ">Total</p>
                                            <p class="text-small "> {{$property_count}}</p>


                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card mb-4 progress-banner count-bars">
                                <div class="card-body">
                                    <p class="lead ">Total Sum</p>

                                            <p class="text-small">{{$sum}}</p>
                                    </div>
                            </div>
                        </div>
                    </div>
                    {!! Form::open(['route' => 'properties.download_property', 'method' => 'GET','class'=>'property-form','enctype'=>'multipart/form-data','target'=>'_blank']) !!}
                    {{-- <button type="button" id="dataTablesExcel" class="btn btn-outline-primary mb-1">Download Excel <i class="fas iconsminds-download" aria-hidden="true"></i></button> --}}
                    <a href="properties/all_excel_property">
                        {{-- <button type="button" id="dataTablesCsv" class="btn btn-outline-primary mb-1">Download CSV <i class="fas iconsminds-download" aria-hidden="true"></i></button> --}}
                        <button type="button"  class="btn btn-outline-primary mb-1">Download Excel <i class="fas iconsminds-download" aria-hidden="true"></i></button>

                    </a>
                    <a href="properties/all_csv_property">
                        {{-- <button type="button" id="dataTablesCsv" class="btn btn-outline-primary mb-1">Download CSV <i class="fas iconsminds-download" aria-hidden="true"></i></button> --}}
                        <button type="button"  class="btn btn-outline-primary mb-1">Download CSV <i class="fas iconsminds-download" aria-hidden="true"></i></button>

                    </a>
                    {{--<button type="button" id="dataTablesPdf" class="btn btn-outline-primary mb-1">Download PDF <i class="fas iconsminds-download" aria-hidden="true"></i></button>--}}
                    {!! Form::close() !!}
                    {!! Form::open(['route' => 'properties.list', 'method' => 'GET','class'=>'property-form','enctype'=>'multipart/form-data']) !!}
                    <div class="row view-filter"><div class="col-sm-12"><div class="float-left"></div><div class="float-right"><div id="DataTables_Table_0_filter" class="dataTables_filter">
                        <label>Search:<input type="search" name="search" class="form-control form-control-sm" placeholder="Property Name" aria-controls="DataTables_Table_0" value="@if($search != "") {{$search}} @endif"></label></div></div><div class="clearfix"></div></div></div>
                    {!! Form::close() !!}

                    {!! Form::open(['route' => 'properties.document.property-card-bulk', 'method' => 'GET','class'=>'property-form','enctype'=>'multipart/form-data','target'=>'_blank']) !!}

                    <button type="submit" class="btn btn-outline-success mb-1 prop-card" style="display: none">Download Property Card
                        <span class="glyph-icon simple-icon-folder-alt ml-2"></span>
                    </button>
                   <a class="btn mb-1 btn-outline-secondary print-list" style='display: none' target='_blank' id="print_list" type="button">Property List
                    <span class="glyph-icon simple-icon-folder-alt ml-2"></span>
                   </a>
                    <table class="data-table data-tables-pagination responsive nowrap"
                           data-order="[[ 1, &quot;desc&quot; ]]">
                        <thead>
                        <tr>
                            <th>Select
                                <input type="checkbox" id="selectAll" class="subject-lis" value="">
                            </th>
                            <th>No</th>
                            <th>Picture</th>
                            <th>Property</th>
                            <th>Parish</th>
                            <th>Client</th>
                            <th>Price</th>
                            <th>Bedrooms</th>
                            <th>Bathrooms</th>
                            <th>Land Area</th>
                            <th>Floor Area</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody>

                        @if(isset($data))
                            <input type="hidden" name="print" id="print" value="0" >

                            @foreach($data as $datum)
                                <tr>
                                    <td><input type="checkbox" name="properties[]" class="subject-lis" value="{{$datum->id}}" onchange="valueChanged()"></td>
                                    <td>{{$datum->id}}</td>

                                    <td>
                                        @if($datum->image_order !='')
                                            @php $arr = json_decode($datum->image_order);
                                    usort($arr, function($a, $b) { //Sort the array using a user defined function
                                    return $a->order > $b->order ? 1 : -1; //Compare the orders
                                    });
                                            @endphp
                                               @foreach($arr as $image)
                                                @if($image->order==1)
                                                  <img src="{{@$image->image}}" class="img-responsive" width="100" height="70"/>
                                                @endif
                                              @endforeach
                                            @endif
                                    </td>
                                    @php

                                        DB::enableQueryLog();
                                           $feature_options =  DB::table('re_features')
                                          ->join('re_features_option_groups', 're_features.re_feature_option_group_id', '=', 're_features_option_groups.id')
                                          ->join('re_property_features', 're_features.id', '=', 're_property_features.feature_id')
                                          ->select('re_features.*')
                                          ->where('re_features_option_groups.name', 'Transaction type')
                                          ->where('re_property_features.property_id', $datum->id)
                                          ->first();

                                    @endphp
                                    <td>{{$datum->name}}<br><span style="color:darkgrey;">{{@$datum->category->name}} | {{@$feature_options->name}}</span></td>
                                <td>
                                    @if($datum->city_id > 0)

                                        {{@$datum->city->name}}
                                @endif
                                </td>
                                    <td>@if($datum->crm_contact_id > 0){{$datum->contact->full_name}}  @endif </td>
                                    <td>{{number_format(@$datum->price)}} {{@$datum->currency->title}}<input type="hidden" value="{{$datum->price}}" class="price"></td>
                                    <td>{{$datum->number_bedroom}}</td>
                                    <td>{{$datum->number_bathroom}} </td>
                                    <td>{{$datum->land_area}} </td>
                                    <td>{{$datum->floor_area}} </td>
                                    <td>
                                        @php
                                            $statuses =  DB::table('re_properties')
                                           ->join('statuses', 'statuses.id', '=', 're_properties.status_id')

                                           ->where('re_properties.status_id', $datum->status_id)
                                           ->first();
                                        @endphp
                                   <span class="{{@$statuses->class_name}}"> {{@$statuses->name}}</span>

                                       </td>
                                    <td><a href="/properties/{{$datum->id}}/modify" class="btn btn-icon edit" title="Edit User"><i class="fas simple-icon-eye"></i></a>
                                        <a href="/properties/{{$datum->id}}/delete" class="btn btn-icon" title="Delete User" data-method="DELETE" data-confirm-title="Please Confirm" data-confirm-text="Are you sure that you want to delete this property?"  data-confirm-delete="Yes!"><i class="fas simple-icon-trash"></i></a></td>
                                </tr>
                            @endforeach
                        @endif
                        </tbody>
                    </table>
                    {!! Form::close() !!}
                </div>
                <div class="col-md-12" style="text-align: center;">

               {{ $data->appends($nextquery)->links() }}
                </div>
            </div>
            <hr>


        </div>
    </div>
    <div class="app-menu" id="side-menu">
        <div class="p-4 h-100">
            <div class="scroll">
                <div class="container-fluid">
                    <a id="close-menu" href="#" class="pull-right toggle square"><i class="fas simple-icon-close"></i></a>

                    <h5 style="text-align: center">SEARCH</h5>
                    <hr>
                    {!! Form::open(['route' => 'properties.list', 'method' => 'GET', 'id' => 'role-form']) !!}
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="name">@lang('Property Name')</label>
                            <input type="text"
                                   class="form-control input-solid"
                                   id="prop_name"
                                   name="prop_name"
                                   value="{{@$_GET['prop_name']}}">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="name">@lang('Status')</label>
                            @if(isset($status))
                                <select class="form-control select2-multiple" multiple name="status[]" id="status" data-width="100%">
                                    <option value="">-----------</option>
                                    @foreach($status as $stat)
                                        @php
                                            $selected1 = '';
                                        @endphp
                                        @if(isset($_GET['status']))
                                            @foreach($_GET['status'] as $statu)
                                                @php
                                                    if($statu==$stat->id)
                                                    {
                                                    $selected1 = 'selected';
                                                    break;
                                                    }
                                                @endphp
                                            @endforeach
                                        @endif
                                        <option value="{{$stat->id}}" {{$selected1}}>{{$stat->name}}</option>
                                    @endforeach
                                </select>
                            @endif
                            {{--<select class="form-control status" name="status">--}}
                                {{--<option value="">-------</option>--}}
                                {{--<option value="pending" @if(@$_GET['status']=='pending') selected @endif>Pending</option>--}}
                                {{--<option value="approved" @if(@$_GET['status']=='approved') selected @endif>Approved</option>--}}
                            {{--</select>--}}
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="name">@lang('Type')</label>

                            <select class="form-control type" name="type" id="type" >
                                <option value="">-------</option>
                                @if(isset($categories))
                                    @foreach($categories as $category)
                                        <option value="{{$category->id}}" @if(@$_GET['type']==$category->id) selected @endif>{{$category->name}}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
						 <div class="col-md-12 mb-3">
                                    <label for="name">Property Expiry Date</label>
                                    @php
                                        $end = date('Y-m-d', strtotime('+5 years'));
                                    @endphp
                                    <input class="form-control" data-date-format='yyyy-mm-dd' placeholder="Date" name="expiry_date" id="expiry_date" value="{{@$_GET['expiry_date']}}">
                                </div>
                        <div class="col-md-6 mb-3">
                            <label for="name">@lang('Bedrooms Min')</label>
                            <select class="form-control bed_room_min" name="no_of_bedrooms_min" id="no_of_bedrooms_min">
                                <option value="">-----</option>
                                @for($i=1;$i<10;$i++)
                                    <option value="{{$i}}" @if(@$_GET['no_of_bedrooms_min']==$i) selected @endif>{{$i}}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="name">@lang('Bedrooms Max')</label>
                            <select class="form-control bed_room_max" name="no_of_bedrooms_max" id="no_of_bedrooms_max">
                                <option value="">-----</option>
                                @for($i=1;$i<11;$i++)
                                    <option value="{{$i}}" @if(@$_GET['no_of_bedrooms_max']==$i) selected @endif>{{$i}}</option>
                                @endfor
                            </select>
                        </div>
                    </div>
                    <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="name">@lang('Bathrooms Min')</label>
                        <select class="form-control bath_room_min" name="no_of_bathrooms_min" id="no_of_bathrooms_min">
                            <option value="">-----</option>
                            @for($i=1;$i<10;$i++)
                                <option value="{{$i}}" @if(@$_GET['no_of_bathrooms_min']==$i) selected @endif>{{$i}}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="name">@lang('Bathrooms Max')</label>
                        <select class="form-control bath_room_max" name="no_of_bathrooms_max" id="no_of_bathrooms_max">
                            <option value="">-----</option>
                            @for($i=1;$i<11;$i++)
                                <option value="{{$i}}" @if(@$_GET['no_of_bathrooms_max']==$i) selected @endif>{{$i}}</option>
                            @endfor
                        </select>
                    </div>
                </div>
                </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name">@lang('Land Area Max')</label>
                            <input type="hidden" name="customer_first_name" value="{{@$_GET['customer_first_name']}}">
                            <input type="hidden" name="customer_last_name" value="{{@$_GET['customer_last_name']}}">
                            <input type="hidden" name="customer_email" value="{{@$_GET['customer_email']}}">

                            <input type="number"
                                   class="form-control input-solid land_area_max"
                                   id="land_area_max"
                                   name="land_area_max"
                                   value="{{@$_GET['land_area_max']}}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="name">@lang('Land Area Min')</label>
                            <input type="number"
                                   class="form-control input-solid land_area_min"
                                   id="land_area_min"
                                   name="land_area_min"
                                   value="{{@$_GET['land_area_min']}}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="name">@lang('Floor Area Max')</label>
                            <input type="number"
                                   class="form-control input-solid floor_area_max"
                                   id="floor_area_max"
                                   name="floor_area_max"
                                   value="{{@$_GET['floor_area_max']}}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="name">@lang('Floor Area Min')</label>
                            <input type="number"
                                   class="form-control input-solid floor_area_min"
                                   id="floor_area_min"
                                   name="floor_area_min"
                                   value="{{@$_GET['floor_area_min']}}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="name">@lang('Price Max')</label>
                            <input type="number"
                                   class="form-control input-solid price_max"
                                   id="price_max"
                                   name="price_max"
                                   value="{{@$_GET['price_max']}}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="name">@lang('Price Min')</label>
                            <input type="number"
                                   class="form-control input-solid price_min"
                                   id="price_min"
                                   name="price_min"
                                   value="{{@$_GET['price_min']}}">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="name">@lang('Parish')</label>
                            <select class="form-control select2-multiple address" multiple  name="address[]" id="address" data-width="100%">
                                <option value="">Select</option>
                                @if(isset($address))
                                    @foreach($address as $addres)
                                        @php
                                            $selected = '';
                                        @endphp
                                        @if(isset($_GET['address']))
                                            @foreach($_GET['address'] as $feature)
                                                @php
                                                    if($feature==$addres->id)
                                                    {
                                                    $selected = 'selected';
                                                    break;
                                                    }
                                                @endphp
                                            @endforeach
                                        @endif
                                        <option value="{{$addres->id}}" {{$selected}}>{{$addres->name}}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="col-md-12 mb-3 text-center">
                            <button type="submit" class="btn btn-primary mb-0" style="padding:0.5rem 6.25rem .5rem 6.25rem !important;">Search</button>
                        </div>
                    </div>
                    {!! Form::close() !!}
                </div>
            </div>
        </div>

    </div>



@stop



@section('scripts')

    {{--<script src="js/vendor/jquery-3.3.1.min.js"></script>--}}
    {{--<script src="js/vendor/bootstrap.bundle.min.js"></script>--}}
    {{--<script src="js/vendor/perfect-scrollbar.min.js"></script>--}}
    <script src="js/vendor/datatables.min.js"></script>
    {{--<script src="js/dore.script.js"></script>--}}
    {{--<script src="js/scripts.js"></script>--}}
    {{--{!! HTML::script('https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js') !!}--}}
    {{--<script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>--}}
    {!! HTML::script('https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js') !!}
    {!! HTML::script('https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js') !!}>
    {!! HTML::script('https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js') !!}
    {!! HTML::script('https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js') !!}
    {!! HTML::script('https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js') !!}

    <script type="application/javascript">

$('#selectAll').click(function () {
      $('.subject-lis').prop('checked', $(this).prop('checked'));
   });
        // Close menu
        $("#close-menu").click(function(e) {
            e.preventDefault();
            $("#side-menu").toggleClass("active");
        });
        // Open menu
        $("#menu-toggle").click(function(e) {
            e.preventDefault();
            $("#side-menu").toggleClass("active");
        });

        //Datatable with rows
        var $dataTableRows = $(".data-table").DataTable({
            processing: true,
            bLengthChange: false,
            buttons: [
                'copyHtml5',
                'excelHtml5',
                'csvHtml5',
                'pdfHtml5'
            ],
           searching: false,
            destroy: true,
           // info: false,
            paginate:false,
            sDom: '<"row view-filter"<"col-sm-12"<"float-left"l><"float-right"f><"clearfix">>>t<"row view-pager"<"col-sm-12"<"text-center"ip>>>',
            language: {
                paginate: {
                    previous: "<i class='simple-icon-arrow-left'></i>",
                    next: "<i class='simple-icon-arrow-right'></i>"
                }
            },
            // initComplete: function () {// Apply the search
            //
            // },

            // drawCallback: function () {
            //     $($(".dataTables_wrapper .pagination li:first-of-type"))
            //         .find("a")
            //         .addClass("prev");
            //     $($(".dataTables_wrapper .pagination li:last-of-type"))
            //         .find("a")
            //         .addClass("next");
            //
            //     $(".dataTables_wrapper .pagination").addClass("pagination-sm");
            // }
        });

        $("#dataTablesCopy").on("click", function(event) {
            event.preventDefault();
            $dataTableRows.buttons(0).trigger();
        });

        $("#dataTablesExcel").on("click", function(event) {
            event.preventDefault();

            $dataTableRows.buttons(1).trigger();
        });

        $("#dataTablesCsv").on("click", function(event) {
            event.preventDefault();
            $dataTableRows.buttons(2).trigger();
        });

        $("#dataTablesPdf").on("click", function(event) {
            event.preventDefault();
            $dataTableRows.buttons(3).trigger();
        });


        function removeValueAndSubmitFilter(key='')
        {
            if(key=='status')
            {
                $('.status').val('');
            }

            if(key=='type')
            {
                $('.type').val('');
            }
            if(key=='address')
            {
                $('.address').val('');
            }
            if(key=='price_max')
            {
                $('.price_max').val('');
            }
            if(key=='price_min')
            {
                $('.price_min').val('');
            }
            if(key=='floor_area_max')
            {
                $('.floor_area_max').val('');
            }
            if(key=='floor_area_min')
            {
                $('.floor_area_min').val('');
            }
            if(key=='land_area_min')
            {
                $('.land_area_min').val('');
            }
            if(key=='land_area_max')
            {
                $('.land_area_max').val('');
            }
            if(key=='no_of_bathrooms_min')
            {
                $('.bath_room_min').val('');
            }
            if(key=='no_of_bathrooms_max')
            {
                $('.bath_room_max').val('');
            }
            $('.'+key).val('');
            $('#'+key).val('');

            $('#role-form').submit();
        }
        function removeValueAndSubmitFilterAddress($key,$val)
        {
            //alert($val);
            $('#address').find($($val)).attr('selected',false)

            console.log($('#address option['+$val+']'))

        }




        function clearFilterForm()
        {
            $("#role-form")[0].reset();
            $('.type').val('');
            $('.status').val('');
            $('.bed_room_min').val('');
            $('.bed_room_max').val('');
            $('.bath_room_max').val('');
            $('.bath_room_min').val('');
            $('.address').val('');
            $('.price_min').val('');
            $('.price_max').val('');
            $('.floor_area_max').val('');
            $('.floor_area_min').val('');
            $('.land_area_min').val('');
            $('.land_area_max').val('');
            $('#role-form').submit();
        }
        $(document).ready(function() {
            //alert('hi')
             sum = 0;
            $('.price').each(function() {
                sum += Number($(this).val());
                console.log(sum)
            });
            $("#total_price").html("Worth "  + sum + " BDS");

        });
        $('#print_list').on("click",function() {

            var property_ids = [];
            for(var i=0;i<$('.subject-lis:checked').length;i++) {
            property_ids.push($('.subject-lis:checked')[i].value);
            }
            $.ajax({
            url: '{{ route('properties.download_property_selected') }}',
            data:{ 'property_ids': property_ids},
            xhrFields: {
                responseType: 'blob'
            },
            success: function(result) {

    //             var pdf= window.open("")
    //             pdf.document.write("<iframe width='100%' height='100%'"+
    //            "src='data:application/pdf;base64, " + encodeURI(result)+"'></iframe>")
    const blob = new Blob([result], {type: 'application/pdf'});
    const downloadUrl = URL.createObjectURL(blob);
    const a = document.createElement("a");
    a.href = downloadUrl;
    a.download = "property_list.pdf";
    document.body.appendChild(a);
    a.click();
      },
      error: function(result) {

        console.log(result);
      }
    });

        });
        function valueChanged()
        {
            if($('.subject-lis').is(":checked"))
            {
                $(".prop-card").show();
                $(".print-list").show();

            }
            else
            {
                $(".prop-card").hide();
                $(".print-list").hide();
            }
        }

    </script>

@stop
