@extends('layouts.app')

@section('page-title', __('Statuses'))
@section('page-heading', __('Users'))

@section('breadcrumbs')

@stop



@section('content')

    <div class="row">
        <div class="col-md-6">
            <h1>Statuses  </h1>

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

        {!! Form::open(['route' => 'settings.statuses.update', 'method' => 'POST']) !!}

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
                               value="{{$data->name}}" required>
                        <input type="hidden" value="{{$data->id}}" name="id">
                    </div>
                </div>



                <div class="col-md-4">
                    <div class="form-group">
                        <label for="name">@lang('Class Name') <span class="required">*</span></label>
                        <select class="form-control" name="class_name">
                            <option value="">Select</option>
                            <option value="badge badge-primary mb-1" @if ($data->class_name =='badge badge-primary mb-1') selected @endif>Primary</option>
                            <option value="badge badge-secondary mb-1" @if ($data->class_name =='badge badge-secondary mb-1') selected @endif>Secondary</option>
                            <option value="badge badge-success mb-1" @if ($data->class_name =='badge badge-success mb-1') selected @endif>Success</option>
                            <option value="badge badge-danger mb-1" @if ($data->class_name =='badge badge-danger mb-1') selected @endif>Danger</option>
                            <option value="badge badge-warning mb-1" @if ($data->class_name =='badge badge-warning mb-1') selected @endif>Warning</option>
                            <option value="badge badge-info mb-1" @if ($data->class_name =='badge badge-info mb-1') selected @endif>Info</option>
                            <option value="badge badge-light mb-1" @if ($data->class_name =='badge badge-light mb-1') selected @endif>Light</option>
                            <option value="badge badge-dark mb-1" @if ($data->class_name =='badge badge-dark mb-1') selected @endif>Dark</option>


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
                               value="{{$data->order}}">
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
                            value="">{{$data->description}}</textarea>
                    </div>
                </div>
            </div>
        </div>


        <div class="row mt-5">
            <div class="col-md-12">
                <button type="submit" class="btn btn-primary">
                    Update
                </button>
            </div>
        </div>

    {!! Form::close() !!}





@stop

@section('styles')


@stop

@section('scripts')




@stop
