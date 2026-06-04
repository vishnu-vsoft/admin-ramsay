@extends('layouts.app')

@section('page-title', __('Statuses'))
@section('page-heading', __('Users'))

@section('breadcrumbs')

@stop



@section('content')

    <div class="row">
        <div class="col-md-6">
            <h1>Statuses {{ $edit ? '- #'.$data->id : ''}} </h1>
            @if($edit)
            <span class="badge badge-lg {{ $data->class_name }}" style="vertical-align: super">{{ $data->name }}</span>
            @endif
        </div>
        <div class="col-md-6">
            <a href="{{ route('settings.statuses') }}" class="btn btn-primary btn-rounded float-right">
                <i class="simple-icon-arrow-left"></i>
                @lang('Back')
            </a>
        </div>
    </div>
    <div class="col-md-12 separator mb-5"></div>



    @include('partials.messages')

    <div class="card">

        {!! Form::open(['route' => 'settings.statuses.store', 'Method' => 'POST','id' => 'convert_to_valuation']) !!}

        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="display_name">@lang('Display Name') <span class="required">*</span></label>
                        <input type="text"
                               class="form-control input-solid"
                               id="name"
                               placeholder="@lang('Display Name')"
                               name="name"
                               value="" required>
                    </div>
                </div>


                <div class="col-md-4">
                    <div class="form-group">
                        <label for="name">@lang('Table Name') <span class="required">*</span></label>
                        <select class="form-control" name="table_name">
                            <option value="">Select</option>
                            @if(isset($tables))
                                @foreach($tables as $table)
                                    <option value="{{$table}}">{{$table}}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label for="name">@lang('Class Name') <span class="required">*</span></label>
                        <select class="form-control" name="class_name">
                            <option value="">Select</option>
                            <option value="badge badge-primary mb-1">Primary</option>
                            <option value="badge badge-secondary mb-1">Secondary</option>
                            <option value="badge badge-success mb-1">Success</option>
                            <option value="badge badge-danger mb-1">Danger</option>
                            <option value="badge badge-warning mb-1">Warning</option>
                            <option value="badge badge-info mb-1">Info</option>
                            <option value="badge badge-light mb-1">Light</option>
                            <option value="badge badge-dark mb-1">Dark</option>


                        </select>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label for="name">@lang('Order') <span class="required">*</span></label>
                        <input type="text"
                               class="form-control input-solid"
                               id="order"
                               placeholder="@lang('Order')"
                               name="order"
                               value="1">
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label for="name">@lang('Type') <span class="required">*</span></label>
                        <select class="form-control" name="type" required>
                            <option value="">Select</option>
                            <option value="pending">Pending</option>
                            <option value="in-progress">In Progress</option>
                            <option value="closed">Closed</option>
                            <option value="deleted">Deleted</option>
                            <option value="completed">Completed</option>
                            <option value="assigned">Assigned</option>
                            <option value="valuation-created">Valuation Created</option>
                                <option value="incomplete">Incomplete</option>
                                <option value="for_confirmation">For confirmation</option>
                                <option value="intent">Letter of intent</option>
                                <option value="active">Active</option>
                                <option value="paused">Ad paused</option>
                                <option value="pending">Unlocked</option>
                                <option value="deal">Deal done</option>
                                <option value="no_deal_conditions">Conditions not acceptable</option>
                                <option value="no_deal_broker">Withdrawn by broker</option>
                                <option value="no_deal_client">Withdrawn by client</option>
                                <option value="no_deal_own_deal">Own deal</option>
                                <option value="no_deal_other_broker">Other broker</option>
                                <option value="no_deal_modified">Deal modified</option>
                                <option value="no_deal_consulting">Consulting</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label for="name">@lang('Description') <span class="required">*</span></label>
                        <textarea
                            class="form-control input-solid"
                            id="description"
                            placeholder="@lang('Description')"
                            name="description"
                            value=""></textarea>
                    </div>
                </div>
        </div>
    </div>


    <div class="row mt-5">
        <div class="col-md-12">
            <button type="submit" class="btn btn-primary">
                Create
            </button>
        </div>
    </div>

    {!! Form::close() !!}





@stop

@section('styles')


@stop

@section('scripts')




@stop
