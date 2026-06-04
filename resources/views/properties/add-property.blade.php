@extends('layouts.app')

@section('page-title', __('Properties'))
@section('page-heading', __('Create New Property'))

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('roles.index') }}">  {{ __('Properties') }}</a>
    </li>
    <li class="breadcrumb-item active">
        {{ __('Create') }}
    </li>
@stop
<style>
    #map {
        height: 250px;
    }
</style>
@section('content')

    <div class="row">
        <div class="col-md-6">
            <h1>Properties</h1>
        </div>
        <div class="col-md-6">
            <a href="{{ route('properties.list') }}" class="btn btn-primary btn-rounded float-right">
                <i class="fas simple-icon-arrow-left-circle mr-2"></i>
                @lang('Back')
            </a>
        </div>
        <div class="col-md-12 separator mb-5"></div>
    </div>


    @include('partials.messages')


   <div class="row">
    <div class="col-md-12">
{!! Form::open(['route' => 'properties.add', 'method' => 'POST', 'id' => 'role-form']) !!}
 <div class="card mb-4">
     <div class="card-body">
        <div class="row">
            <div class="col-lg-12">
                <div class="form-row">
                    <div class="form-group col-lg-2">
                        <label for="name">@lang('Property Category ')<span class="required">*</span></label>
                        <select class="form-control" name="category_type" id="category_type" required>
                          <option value="">Select</option>
                          <option value="1"  @if(old('category_type') == '1') selected @endif>Residential</option>
                          <option value="2"  @if(old('category_type') == '2') selected @endif>Commercial</option>
                        </select>
                    </div>
                    <div class="form-group col-lg-2">
                        <label for="name">@lang('Property Type ')<span class="required">*</span></label>
                        <select class="form-control" name="category_id" id="category_id" required>
                          <option value="">Select</option>
                            @if(isset($categories))
                                @foreach($categories as $category)
                                    <option value="{{$category->id}}" data-tag="{{ $category->category_type}}"  @if(old('category_id') == $category->id) selected @endif>{{$category->name}}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                    <div class="form-group col-lg-2">
                        <label for="name">@lang('Transaction Type ')<span class="required">*</span></label>
                        <select class="form-control" name="transaction_id" id="transaction_id" required>
                            <option value="">Select</option>
                        @if(isset($features_subgrp))
                            @foreach($features_subgrp as $subgrp)
                                @if($subgrp->option_name=='Transaction type' && $subgrp->type=='selectbox' && $subgrp->multiselect_integer==0)
                                <option value="{{$subgrp->id}}"  @if(old('transaction_id') == $subgrp->id) selected @endif>{{$subgrp->name}}</option>
                                @endif
                            @endforeach
                        @endif
                        </select>
                    </div>
                    <div class="form-group col-lg-4">
                        <label for="name">@lang('Property Name ')<span class="required">*</span></label>
                        <input type="text"
                               class="form-control input-solid"
                               id="name"
                               name="name"
                               placeholder=""
                               value="{{ old('name') }}" required>
                    </div>
                    <div class="form-group col-lg-2">
                        <label for="name">@lang('Date ')</label>
                        <input type="text"
                               class="form-control input-solid"
                               value="<?php echo date('Y-m-d')?>" readonly>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<button type="submit" class="btn btn-primary mt-5">
 {{ __( 'Save') }}
</button>
{!! Form::close() !!}
  </div>
 </div>


@stop

@section('scripts')
<script>
$(document).ready(function(){
    $("#category_id > option[data-tag=2]").hide();
});
$("#category_type").change(function(){
        var type = $(this).val();
        $("#category_id > option").not(':first').hide();
        $("#category_id > option").filter(function(){return $(this).data('tag') == type}).show();
});



</script>
@stop
