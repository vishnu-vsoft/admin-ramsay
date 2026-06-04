@extends('layouts.app')

@section('page-title', __('Comparables'))
@section('page-heading', __('Comparables'))

@section('breadcrumbs')

@stop



@section('content')

    <div class="row">
        <div class="col-md-6">
            <h1>Comparables</h1>
        </div>
        <div class="col-md-6">

        </div>
        <div class="col-md-12 separator mb-5"></div>
    </div>

    @include('partials.messages')

    <div class="card">
        <div class="card-body">
            <form id="application_form" method="get"  enctype="multipart/form-data">

            <div class="row">
                <div class="col-md-2">
                    <label class="control-label">Map Reference</label>
                    <div class="form-group">
                        <input maxlength="200" type="text" class="form-control valuation_sizes_width"  id="width_{}" name="map_reference" value="{{@$_GET['map_reference']}}" />
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="control-label">Parish</label>
                    <div class="form-group">
                        <select class="form-control  select2-multiple" multiple name="parish[]">
                            <option value="">----------------------</option>
                            @if(isset($parishes))
                                @foreach($parishes as $parish)
                                    @php
                                        $selected = '';
                                    @endphp
                                    @if(isset($_GET['parish']))
                                        @foreach($_GET['parish'] as $feature)
                                            @php
                                                if($feature==$parish->parish)
                                                {
                                                $selected = 'selected';
                                                break;
                                                }
                                            @endphp
                                        @endforeach
                                    @endif
                                    <option value="{{$parish->parish}}" {{$selected}}>{{$parish->parish}}</option>
                                    @endforeach
                                @endif
                        </select>
                    </div>
                </div>
                    <div class="col-md-2">
                        <label class="control-label">Land Area Min</label>
                        <div class="form-group">
                            <input maxlength="200" type="number" class="form-control valuation_sizes_width"  id="width_{}" name="building_area_ground_min" value="{{@$_GET['building_area_ground_min']}}" />
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label class="control-label">Land Area Max</label>
                        <div class="form-group">
                            <input maxlength="200" type="number" class="form-control valuation_sizes_width"  id="width_{}" name="building_area_ground_max" value="{{@$_GET['building_area_ground_max']}}" />
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label class="control-label">Sale Price Min</label>
                        <div class="form-group">
                            <input maxlength="200" type="number" class="form-control valuation_sizes_width"  id="width_{}" name="sale_price_min" value="{{@$_GET['sale_price_min']}}" />
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label class="control-label">Sale Price Max</label>
                        <div class="form-group">
                            <input maxlength="200" type="number" class="form-control valuation_sizes_width"  id="width_{}" name="sale_price_max" value="{{@$_GET['sale_price_max']}}" />
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label class="control-label">No.of.bedrooms Min</label>
                        <div class="form-group">
                            <input maxlength="200" type="number" class="form-control valuation_sizes_width"  id="width_{}" name="no_of_bedrooms_min" value="{{@$_GET['no_of_bedrooms_min']}}" />
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label class="control-label">No.of.bedrooms Max</label>
                        <div class="form-group">
                            <input maxlength="200" type="number" class="form-control valuation_sizes_width"  id="width_{}" name="no_of_bedrooms_max" value="{{@$_GET['no_of_bedrooms_max']}}" />
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label class="control-label">No.of.bathrooms Max</label>
                        <div class="form-group">
                            <input maxlength="200" type="number" class="form-control valuation_sizes_width"  id="width_{}" name="no_of_bathrooms_max" value="{{@$_GET['no_of_bathrooms_max']}}" />
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label class="control-label">No.of.bathrooms Min</label>
                        <div class="form-group">
                            <input maxlength="200" type="number" class="form-control valuation_sizes_width"  id="width_{}" name="no_of_bathrooms_min" value="{{@$_GET['no_of_bathrooms_min']}}" />
                            <input maxlength="200" type="hidden" class="form-control valuation_sizes_width"  id="width_{}" name="id" value="{{$id}}" />

                        </div>
                    </div>
                <div class="col-md-2">
                    <label class="control-label">Type</label>
                    <div class="form-group">
                       <select class="form-control" name="type">
                           <option value="">---------------------------</option>
                           <option value="land" @if(@$_GET['type']=='land') selected @endif>Land</option>
                           <option value="house_and_land" @if(@$_GET['type']=='house_and_land') selected @endif>House & Land</option>
                           <option value="other" @if(@$_GET['type']=='other') selected @endif>Other</option>
                       </select>
                    </div>
                </div>
                </div>
                <div class="col-md-12" style="text-align: center"><br><button type="submit" class="btn btn-success " style="padding:0.5rem 6.25rem .5rem 6.25rem !important;">Search</button>
                </div>
            </form>
        </div>
    </div>
    <br>
    <div class="card">
    {{--@if(session()->get( 'comparable_ids' ) != NULL && session()->get('valuation_id')==$id)--}}
        {{--@php echo '<pre>';print_r(session()->get( 'comparable_ids')) @endphp--}}
        {{--@endif--}}

   <div class="card-body">
       {!! Form::open([ 'route'=> 'save-valuations-comparables_multiple','method' => 'POST','class'=>'property-form','id'=>'form1','enctype'=>'multipart/form-data']) !!}
       <table class="data-table data-tables-pagination responsive nowrap"
              data-order="[[ 1, &quot;desc&quot; ]]">
           <thead>
           <tr>
               <th>Select</th>
               <th>Map reference</th>
               <th>Type</th>
               <th>Parish</th>
               <th>District</th>
               <th>Sale Price</th>
               <th>Land Net Area sq.ft</th>
               <th>Bedrooms</th>
               <th>Bathrooms</th>
               <th>Condition</th>
               <th>D.O.A</th>
               <th>D.O.C</th>
               <th>Comparable Type</th>
               <th>Action</th>
           </tr>
           </thead>
           <tbody>
           @if(isset($comparables))
               @foreach($comparables as $comparable)
                   @php
                       $selected ='';
                       @endphp
                       @if(session()->get('comparable_ids') != NULL && session()->get('valuation_id')==$id)
                        @php
                       $session_values = session()->get( 'comparable_ids')
                       @endphp
                       @foreach($session_values as $session_value)
                           @if($comparable->id==$session_value)
                               @php
                               $selected = 'checked';
                               break;
                               @endphp
                           @endif
                       @endforeach
                   @endif
                   <tr>
                       <td><input type="checkbox" name="comparable[]" class="subject-lis" {{$selected}} value="{{$comparable->id}}"></td>
                     <td>{{$comparable->map_reference}}</td>
                     <td>{{$comparable->type}}</td>
                     <td>{{$comparable->parish}}</td>
                     <td>{{$comparable->district}}</td>
                     <td>{{@$comparable->sale_price}}</td>
                     <td>@if($comparable->land_net_area_sq_ft != null){{$comparable->land_net_area_sq_ft}}@else {{ $comparable->area_ft2}}@endif</td>
                     <td>{{$comparable->bedroom}}</td>
                     <td>{{$comparable->bathroom}}</td>
                     <td>{{$comparable->condition}}</td>
                     <td>{{$comparable->doa}}</td>
                     <td>{{$comparable->doc}}</td>
                   <td>{{ucwords(str_replace("_", " ", $comparable->comparable_type))}}</td>
                       <input type="hidden" value="{{$id}}" name="id">
                     <input type="hidden" value="{{$for}}" name="what_for">
                     <td><a href="/valuations/comparables/{{$comparable->id}}/modify" class="btn btn-icon edit" title="Edit User"><i class="fas simple-icon-eye"></i></a></td>
                   </tr>
               @endforeach
               @endif
           </tbody>
       </table>
	   
	   {{-- Laravel Server-Side Pagination Links --}}
		@if(isset($comparables) && method_exists($comparables, 'links'))
			<div class="d-flex justify-content-center mt-3 mb-3">
				{{ $comparables->links() }}
			</div>
		@endif
       <div class="col-md-12" style="text-align: center"><button type="submit" id="find_property" disabled class="btn btn-success mb-0 " style="padding:0.5rem 6.25rem .5rem 6.25rem !important;">Compare</button></div>
   </div>
</div>

@stop

@section('styles')
{!! HTML::style('css/vendor/dataTables.bootstrap4.min.css') !!}
{!! HTML::style('css/vendor/datatables.responsive.bootstrap4.min.css') !!}
{!! HTML::style('css/dore.light.bluenavy.min.css') !!}
@stop
@section('scripts')
<script src="/js/vendor/datatables.min.js"></script>
{{--{!! HTML::script('https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js') !!}--}}
{{--<script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>--}}
{!! HTML::script('https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js') !!}
{!! HTML::script('https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js') !!}>
{!! HTML::script('https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js') !!}
{!! HTML::script('https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js') !!}
{!! HTML::script('https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js') !!}
<script type="application/javascript">
   $(".subject-lis").change(function(){
       var checkedLen=$(".subject-lis:checked").length;
       var maxLength=(checkedLen==3);
       $(".subject-lis:not(:checked)").prop('disabled',maxLength).attr('title',(maxLength ? 'Maximum 3 properties can be compared' : ''));
       $('#find_property').prop('disabled',checkedLen<1 );
   });
   $( document ).ready(function() {
       var checkedLen=$(".subject-lis:checked").length;
       var maxLength=(checkedLen==3);
       $(".subject-lis:not(:checked)").prop('disabled',maxLength).attr('title',(maxLength ? 'Maximum 3 properties can be compared' : ''));
       $('#find_property').prop('disabled',checkedLen<1 );
   });
   // Datatable with rows
   var $dataTableRows = $(".data-table").DataTable({
	   paging:false,
       processing: true,
       bLengthChange: false,
       buttons: [
           'copyHtml5',
           'excelHtml5',
           'csvHtml5',
           'pdfHtml5'
       ],
       destroy: true,
       info: false,
       sDom: '<"row view-filter"<"col-sm-12"<"float-left"l><"float-right"f><"clearfix">>>t<"row view-pager"<"col-sm-12"<"text-center"ip>>>',
       pageLength: 10,
       language: {
           paginate: {
               previous: "<i class='simple-icon-arrow-left'></i>",
               next: "<i class='simple-icon-arrow-right'></i>"
           }
       }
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
</script>
@stop
