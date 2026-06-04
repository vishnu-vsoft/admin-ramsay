@extends('layouts.app')

@section('page-title', __('Statuses'))
@section('page-heading', __('Statuses'))

@section('breadcrumbs')
    <li class="breadcrumb-item active">
        @lang('Users')
    </li>
@stop



@section('content')

    <div class="row">
        <div class="col-md-6">
            <h1>Statuses</h1>
        </div>
        <div class="col-md-6">
            <a href="{{ route('settings.statuses.create') }}" class="btn btn-primary btn-rounded float-right">
                <i class="fas simple-icon-plus mr-2"></i>
                @lang('Add Status')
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
                    <th>Name</th>
                    <th>Table Name</th>
                    <th>Type</th>
                    <th>Created At</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody>
                @if(isset($data))
                    @foreach($data as $datum)
                      <tr>
                          <td>{{$datum->id}}</td>
                          <td><span class="{{$datum->class_name}}">{{@$datum->name}}</span></td>
                          <td>{{@$datum->table_name}}</td>
                          <td>{{@$datum->status_type}}</td>
                          <td>{{@$datum->created_at}}</td>
                          <td><a href="/settings/statuses/{{$datum->id}}/edit" class="btn btn-icon edit" title="Edit User"><i class="fas simple-icon-note"></i></a>
                              <a href="/settings/statuses/{{$datum->id}}/delete" class="btn btn-icon" title="Delete User" data-method="DELETE" data-confirm-title="Please Confirm" data-confirm-text="Are you sure that you want to delete this Status?" data-confirm-delete="Yes!"><i class="fas simple-icon-trash"></i></a>
                          </td>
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
