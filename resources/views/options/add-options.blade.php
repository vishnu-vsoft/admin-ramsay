@extends('layouts.app')

@section('page-title', __('Options'))
@section('page-heading', __('Create New Role'))

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('roles.index') }}">  {{ __('Options') }}</a>
    </li>
    <li class="breadcrumb-item active">
        {{ __('Create') }}
    </li>
@stop

@section('content')

    <div class="row">
        <div class="col-md-6">
            <h1>Options</h1>
        </div>
        <div class="col-md-6">
            <a href="{{ route('options-list') }}" class="btn btn-primary btn-rounded float-right">
                <i class="fas simple-icon-arrow-left-circle mr-2"></i>
                @lang('Back')
            </a>
        </div>
        <div class="col-md-12 separator mb-5"></div>
    </div>


    @include('partials.messages')

    {!! Form::open(['route' => 'options.store', 'method' => 'POST', 'id' => 'role-form']) !!}
<div class="card mb-4">
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label for="name">@lang('Display Name')<span class="required">*</span></label>
                        <input type="text"
                               class="form-control input-solid"
                               id="name"
                               name="name"
                               placeholder="@lang(' Name')"
                               value="">
                    </div>
                    <div class="form-group col-md-4">
                        <label for="name">@lang('Table1')</label>
                        <select class="form-control" name="table1">
                            <option value="">Select</option>
                            @if(isset($tables))
                                @foreach($tables as $table)
                                    <option value="{{$table}}">{{$table}}</option>
                                @endforeach
                            @endif
                        </select>

                    </div>
                    <div class="form-group col-md-4">
                        <label for="name">@lang('Table2')</label>
                        <select class="form-control" name="table2">
                            <option value="">Select</option>
                            @if(isset($tables))
                                @foreach($tables as $table)
                                    <option value="{{$table}}">{{$table}}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label for="name">@lang('Type')</label>
                        <select class="form-control" name="type">
                            <option value="">Select</option>
                            <option value="checkbox">Check Box</option>
                            <option value="selectbox">Select Box</option>
                        </select>
                    </div>
                    <div class="form-group col-md-2">
                        <label for="name">@lang('Is main group')?<span class="required">*</span></label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="main_group" id="main_group" value="1" >
                            <label class="form-check-label" for="main_group">Yes</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="main_group" id="main_group" value="0" checked="checked">
                            <label class="form-check-label" for="main_group">No</label>
                        </div>
                    </div>
                    <div class="form-group col-md-2">
                        <label for="name">@lang('Multiselect')<span class="required">*</span></label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="multiselect" id="multiselect" value="1" >
                            <label class="form-check-label" for="multiselect">Yes</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="multiselect" id="multiselect" value="0" checked="checked">
                            <label class="form-check-label" for="multiselect">No</label>
                        </div>
                    </div>

                    <div class="form-group col-md-2">
                        <label for="name">@lang('Mandatory')<span class="required">*</span></label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="mandatory" id="mandatory" value="1">
                            <label class="form-check-label" for="mandatory">Yes</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="mandatory" id="mandatory" value="0" checked="checked">
                            <label class="form-check-label" for="mandatory">No</label>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
    <div class="card mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                <div class="form-row">
                    <h5 class="mb-4">Values</h5>
                    <table id="myTable" class=" table order-list">
                        <thead>
                        <tr>
                            <td width="20%">Value</td>
                            <td width="20%">Parent</td>
                            <td width="15%">Order</td>
                            {{--  <td width="15%">Default</td>  --}}
                            <td width="15%">Active</td>
                            <td width="15%">Text Field</td>
                            <td width="15%">Show on Website</td>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td width="20%">
                                <input type="text" name="value[]" class="form-control" required  />
                            </td>
                            <td width="20%">
                                <select class="form-control" name="parent_id[]">
                                    <option value="">Select</option>
                                @if(isset($options))
                                    @foreach($options as $option)
                                        <option value="{{$option->id}}">{{$option->name}}</option>
                                    @endforeach
                                @endif
                                </select>
                            </td>
                            <td width="15%">
                                <input type="text" name="order[]"  class="form-control" value="1"/>
                            </td>
                            {{--  <td width="15%">
                              <select class="form-control" name="is_default[]">
                                  <option value="1">Yes</option>
                                  <option value="0">No</option>

                              </select>
                            </td>  --}}
                            <td width="15%">
                                <select class="form-control" name="is_active[]">
                                    <option value="1">Yes</option>
                                    <option value="0">No</option>
                                </select>
                            </td>
                            <td width="15%">
                                <select class="form-control" name="is_text[]">
                                    <option value="1">Yes</option>
                                    <option value="0">No</option>
                                </select>
                            </td>
                            <td width="15%">
                                <select class="form-control" name="show_website[]" required>
                                    <option value="1">Yes</option>
                                    <option value="0">No</option>
                                </select>
                            </td>
                            <td class="col-sm-2"><input type="button" class="ibtnDel btn btn-md btn-danger "  value="Delete"><i class="fa fa-trash"></i></td>

                        </tr>
                        </tbody>
                        <tfoot>
                        <tr>
                            <td colspan="5" style="text-align: left;">
                                <input type="button" class="btn btn-primary mt-5 " id="addrow" value="Add More" />
                            </td>
                        </tr>
                        <tr>
                        </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<button type="submit" class="btn btn-primary mt-5">
    {{ __( 'Create') }}
</button>

@stop

@section('scripts')


<script>
    $(document).ready(function () {
        var counter = 2;

        $("#addrow").on("click", function () {
            var newRow = $("<tr>");
            var cols = "";

            cols += '<td><input type="text" required class="form-control" name="value[]' + counter + '"/></td>';
            cols += '<td><select class="form-control" name="parent_id[]' + counter + '"><option value="">Select</option>@if(isset($options)) @foreach($options as $option)<option value="{{$option->id}}">{{$option->name}}</option> @endforeach @endif</select></td>';
            cols += '<td><input type="text" class="form-control" name="order[]' + counter + '" value="' + counter + '"/></td>';
            //cols += '<td><select  class="form-control" name="is_default[]' + counter + '"><option value="1">Yes</option><option value="0">No</option></select></td>';
            cols += '<td><select  class="form-control" name="is_active[]' + counter + '"><option value="1">Yes</option><option value="0">No</option></select></td>';
            cols += '<td><select  class="form-control" name="is_text[]' + counter + '"><option value="1">Yes</option><option value="0">No</option></select></td>';
            cols += '<td><select  class="form-control" name="show_website[]' + counter + '"><option value="1">Yes</option><option value="0">No</option></select></td>';
            cols += '<td><input type="button" class="ibtnDel btn btn-md btn-danger "  value="Delete"><i class="fa fa-trash"></i></td>';
            newRow.append(cols);
            $("table.order-list").append(newRow);
            counter++;
        });



        $("table.order-list").on("click", ".ibtnDel", function (event) {
            $(this).closest("tr").remove();
            counter -= 1
        });


    });



    function calculateRow(row) {
        var price = +row.find('input[name^="price"]').val();

    }

    function calculateGrandTotal() {
        var grandTotal = 0;
        $("table.order-list").find('input[name^="price"]').each(function () {
            grandTotal += +$(this).val();
        });
        $("#grandtotal").text(grandTotal.toFixed(2));
    }
</script>
@stop
