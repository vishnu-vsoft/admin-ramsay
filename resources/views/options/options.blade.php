@extends('layouts.app')

@section('page-title', __('Option groups'))
@section('page-heading', __('Users'))

@section('breadcrumbs')

@stop



@section('content')

    <div class="row">
        <div class="col-md-6">
            <h1>Option Groups</h1>
        </div>
        <div class="col-md-6">
            <a href="{{ route('options') }}" class="btn btn-primary btn-rounded float-right">
                <i class="fas simple-icon-plus mr-2"></i>
                @lang('Add Option Group')
            </a>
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
                    <th> Name</th>
                    <th>Multiselect</th>
                    <th>Table 1</th>
                    <th>Table 2</th>
                    <th>Mandatory</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody>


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

        // Datatable with rows
        var $dataTableRows = $(".data-table").DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{route("options.list")}}",
            columns: [
                {data: 'id', name: 'id'},
                {data: 'name', name: 'name'},
                {data: 'multiselect', name: 'multiselect'},
                {data: 'table_name1', name: 'table_name1'},
                {data: 'table_name2', name: 'table_name2'},
                {data: 'mandatory', name: 'mandatory'},
                {
                    data: 'action',
                    name: 'action'
                }
            ],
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
