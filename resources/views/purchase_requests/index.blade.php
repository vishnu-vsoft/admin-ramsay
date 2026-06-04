@extends('layouts.app')

@section('page-title', __('Purchase Requests'))
@section('page-heading', __('Purchase Requests'))

@section('breadcrumbs')

@stop



@section('content')

    <div class="row">
        <div class="col-md-6">
            <h1>Purchase Requests</h1>
        </div>
        <div class="col-md-6">
            <a href="{{ route('purchase-requests.create') }}" class="btn btn-primary mb-3 float-right" style="margin-right: 10px">
                <i class="fas simple-icon-plus mr-2"></i>
                @lang('Purchase Request')</a>
        </div>
        <div class="col-md-12 separator mb-5"></div>
    </div>


    @include('partials.messages')

    <div class="card">
        <div class="card-body">
            <table class="data-table data-tables-pagination responsive nowrap"
                   data-order="[[ 1, &quot;desc&quot; ]]">
                <thead>
                <tr>
                    <th>No</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Request For</th>
                    <th>Type</th>
                    <th>Proposed Time</th>
                    <th>Square Footage</th>
                    <th>Price Range</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody>

                @if(isset($purchase_requests))
                    @foreach($purchase_requests as $requests)
                        <tr>
                            <td>{{@$requests->id}}</td>
                            <td>{{$requests->first_name}} {{$requests->last_name}}</td>
                            <td>{{@$requests->email}}</td>
                            <td>{{@$requests->phone}}</td>
                            <td>@if($requests->type=='dream-home')
                                    @php $request_for = 'Dream Home'
                                    @endphp
                                @elseif($requests->type=='help-me-relocate')
                                    @php $request_for = 'Help Me Relocate'
                                    @endphp
                                    @else
                                    @php $request_for = ''
                                    @endphp
                                    @endif {{@$request_for}}</td>
                            <td>{{@$requests->category->name}}</td>
                            <td>{{@$requests->created_at}}</td>
                            <td>{{@$requests->square}}</td>
                            <td>${{number_format($requests->price_range_from)}} - ${{number_format($requests->price_range_to)}}</td>
                            <td><span class="{{$requests->status->class_name}}" style="font-size: 10px">{{$requests->status->status_type}}</span></td>
                            <td> <a href="/purchase-requests/{{$requests->id}}/view" class="btn btn-icon edit" title="Edit User"><i class="fas simple-icon-eye"></i></a>
                                <a href="/purchase-requests/{{$requests->id}}/delete" class="btn btn-icon delete" title="Delete User" data-method="DELETE" data-confirm-title="Please Confirm" data-confirm-text="Are you sure that you want to change the status?" data-confirm-delete="Yes !"><i class="fas simple-icon-trash" style="color:red;"></i></a></td>

                        </tr>
                    @endforeach

                @endif

                </tbody>
            </table>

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
        // Datatable with rows
        var $dataTableRows = $(".data-table").DataTable({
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
