@extends('layouts.app')

@section('page-title', __('General Settings'))
@section('page-heading', __('General Settings'))

@section('breadcrumbs')
<li class="breadcrumb-item text-muted">
    @lang('Settings')
</li>
<li class="breadcrumb-item active">
    @lang('General')
</li>
@stop

@section('content')
<div class="row">
    <div class="col-md-6">
        <h1>Settings</h1>
    </div>
    <div class="col-md-6">
    </div>
    <div class="col-md-12 separator mb-5"></div>
</div>
@include('partials.messages')


<div class="row">
    <div class="card mb-4">
        <div class="card-body">
            <h5>GENERAL SETTINGS</h5>
            @foreach($general as $gen)
            {!! Form::open(['route' => 'settings.update.general','method' =>'POST','id' => 'general-settings-form']) !!}
            <div class="row mt-5">
                <div class="col-md-5">
                    <label class="form-group has-float-label">
                        <input class="form-control" value="{{$gen->value}}" style="height: 55px" name="value" type="text" required>
                        <input class="form-control" value="{{$gen->id}}" style="height: 55px" name="id" type="hidden">
                        <input class="form-control" value="{{ucwords(str_replace("_", " ", $gen->key))}}" style="height: 55px" name="key" type="hidden">

                        @php $keys=ucwords(str_replace("_", " ", $gen->key) );@endphp
                        <span>{{ucwords(str_replace("Theme-flex-home-", " ",$keys))}}</span>
                        <input class="form-control" value="{{ucwords(str_replace("Theme-flex-home-", " ",$keys))}}" style="height: 55px" name="newkey" type="hidden">

                    </label>
                </div>
                <div class="col-md-1">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="required" id="required" @if($gen->required==1) checked @endif value="1">
                        <label class="form-check-label" for="gridCheck1">Required</label>
                    </div>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-info mb-1 btn-square  mg-bt-25">
                        {{ __( 'Save') }}
                    </button>
                </div>
            </div>
            {{ Form::close() }}
            @endforeach
        </div>
    </div>
</div>

<div class="row">
    <div class="card mb-4">
        <div class="card-body">
            <h5>WEBSITE SETTINGS</h5>
            @foreach($website as $web)
            {!! Form::open(['route' => 'settings.update.general','method' =>'POST','id' => 'general-settings-form']) !!}
            <div class="row mt-5">
                <div class="col-md-5">
                    <label class="form-group has-float-label">
                        <input class="form-control" value="{{$web->value}}" style="height: 55px" name="value" type="text" required>
                        <input class="form-control" value="{{$web->id}}" name="id" type="hidden">
                        <input class="form-control" value="{{ucwords(str_replace("_", " ", $web->key))}}" name="key" type="hidden">
                        @php $keys=ucwords(str_replace("_", " ", $web->key) );@endphp
                        <span>{{ucwords(str_replace("Theme-flex-home-", " ",$keys))}}</span>
                        <input class="form-control" value="{{ucwords(str_replace("Theme-flex-home-", " ",$keys))}}" style="height: 55px" name="newkey" type="hidden">

                    </label>
                </div>
                <div class="col-md-1">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="required" id="required" @if($web->required==1) checked @endif value="1">
                        <label class="form-check-label" for="gridCheck1">Required</label>
                    </div>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-info mb-1 btn-square  mg-bt-25">
                        {{ __( 'Save') }}
                    </button>
                </div>




            </div>
            {{ Form::close() }}
            @endforeach
        </div>
    </div>
</div>
<div class="row">
    <div class="card mb-4">
        <div class="card-body">
            <h5>Exchange Rates</h5>
            @foreach($currencies as $currency)
            {!! Form::open(['route' => 'settings.update.exchange','method' =>'POST','id' => 'general-settings-form']) !!}
            <div class="row mt-5">
                <div class="col-md-5">
                    <label class="form-group has-float-label">
                        <input class="form-control" value="{{$currency->title}}" style="height: 55px" name="title" type="text" readonly>
                        <input class="form-control" value="{{$currency->id}}" name="id" type="hidden">
                        <input class="form-control" value="{{$currency->exchange_rate}}" name="value" type="hidden">
                        {{-- @php $keys=ucwords(str_replace("_", " ", $web->key) );@endphp --}}
                        <input class="form-control" value="{{$currency->exchange_rate}}" style="height: 55px" name="newvalue">

                    </label>
                </div>

                <div class="col-md-4">
                    <button type="submit" class="btn btn-info mb-1 btn-square  mg-bt-25">
                        {{ __( 'Save') }}
                    </button>
                </div>
            </div>
            {{ Form::close() }}
            @endforeach
        </div>
    </div>
</div>
@stop