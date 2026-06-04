@extends('layouts.app')

@section('page-title', __('Transfer Types - Property Management' ))
@section('page-heading', __('Users'))

@section('breadcrumbs')
    <li class="breadcrumb-item active">
        @lang('Users')
    </li>
@stop



@section('content')

    <div class="row">
        <div class="col-md-10">
            <h1>Transfer Types(Property Management)</h1>
            <span class="badge badge-lg " style="vertical-align: super;font-size: 12px"></span>
        </div>
        <div class="col-md-2">
            <a href="{{ route('properties.transfer.types') }}" class="btn btn-primary btn-rounded float-right">
                <i class="simple-icon-arrow-left"></i>
                @lang('Back')
            </a>
        </div>
    </div>
    <div class="col-md-12 separator mb-5"></div>

    @include('partials.messages')

    <div class="card">

        {!! Form::open(['route' => 'transfer.types.store', 'method'=>'POST','id' => 'Transfer Types']) !!}

        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="username">@lang('Name') <span class="required">*</span></label>
                        <input type="text"
                               class="form-control input-solid"
                               id="name"
                               placeholder="(@lang('Name'))"
                               name="name"
                               value="" required>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="username">@lang('Default Account Text') <span class="required">*</span></label>
                        <input type="text"
                               class="form-control input-solid"
                               id="default_account_text"
                               placeholder="(@lang('Default Account Text'))"
                               name="default_account_text"
                               value="" required>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="phone">@lang('Value Type') <span class="required">*</span></label>
                        <div class="custom-control custom-radio" >
                            <input type="radio" id="value_type" name="value_type" class="custom-control-input" value="manual_entry">
                            <label class="custom-control-label" for="value_type">Manual Entry</label>
                        </div>
                        <div class="custom-control custom-radio" >
                            <input type="radio" id="value_type2" name="value_type" class="custom-control-input" value="autopopulate">
                            <label class="custom-control-label" for="value_type2">Auto Populate</label>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="email">@lang('Type') <span class="required">*</span></label>
                        <div class="custom-control custom-radio" >
                            <input type="radio" id="credit" name="type" class="custom-control-input" value="credit">
                            <label class="custom-control-label" for="credit">Credit</label>
                        </div>
                        <div class="custom-control custom-radio" >
                            <input type="radio" id="debit" name="type" class="custom-control-input" value="debit">
                            <label class="custom-control-label" for="debit">Debit</label>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 auto-populate">
                    <h5>Auto Populate Settings</h5>
                     <hr>
                    <div class="form-group">
                        <label for="email">@lang('Relates To') <span class="required">*</span></label>
                       <select class="form-control" name="relates_to">
                           <option value="">-----------</option>
                           @if(isset($transfer_types))
                               @foreach($transfer_types as $transfer_type)
                                   <option value="{{$transfer_type->id}}">{{$transfer_type->related->name}}</option>
                               @endforeach
                           @endif
                       </select>
                    </div>
                    <div class="form-group">
                        <label for="email">@lang('Identify relation by') <span class="required">*</span></label>
                        <div class="custom-control custom-radio" >
                            <input type="radio" id="last_created" name="identify_relation_by" class="custom-control-input" value="last_created">
                            <label class="custom-control-label" for="last_created">Last Created</label>
                        </div>
                        <div class="custom-control custom-radio" >
                            <input type="radio" id="manual_selection" name="identify_relation_by" class="custom-control-input" value="manual_selection">
                            <label class="custom-control-label" for="manual_selection">Manual Selection</label>
                        </div>
                    </div>
                </div>
                <div class="col-md-7 auto-populate">
                    <div class="form-group">
                        <label for="email">@lang('Formula to apply') <span class="required">*</span></label>
                        <div class="custom-control custom-radio" >
                            <input type="radio" id="percentage" name="formula_to_apply" class="custom-control-input" value="percentage">
                            <label class="custom-control-label" for="percentage">Percentage</label>
                        </div>
                        <div class="custom-control custom-radio" >
                            <input type="radio" id="sum" name="formula_to_apply" class="custom-control-input" value="sum_of">
                            <label class="custom-control-label" for="sum">Sum of</label>
                        </div>
                    </div>
                </div>
                <div class="col-md-2 auto-populate">
                    <div class="form-group">
                        <label for="">@lang('Value') <span class="required">*</span></label>
                       <input type="number" class="form-control" name="value">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row mt-5">
        <div class="col-md-12">
            <button type="submit" class="btn btn-primary" >
               Save
            </button>
        </div>
    </div>
    {!! Form::close() !!}

@stop

@section('styles')

@stop

@section('scripts')
<script>
    $('input[type="radio"]').click(function(){
        var inputValue = $(this).attr("value");
        if(inputValue=='manual_entry')
        {
            $(".auto-populate").hide()

        }else
        {
            $(".auto-populate").show()

        }
    });
</script>
@stop
