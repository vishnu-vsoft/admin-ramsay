<div class="card card-right mt-4">
    <div class="card-body body-pad ">

<div class="row border-wrap" id="services">

    <div class="col-md-12">
        <h4 class="mb-4 mt-4 fnt-wt-600">
            @lang('Services')

         </h4>
        </div>
</div>
<div class="row border-wrap">
    @if(isset($options))
    @foreach($options as $option)
    @if(strcmp($option->name,"Utilities")==0)
    <div class="col-md-3 mt-2">
        <div class="form-group">
            <label for="utilities">@lang('Utilities') <span class="required">*</span></label>
                <div class="mb-4">
                    @foreach($option->option as $op)
                    @if($option->multiselect_integer==1)
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input"  id={{'utilities_select_'.$op->id}}  value="{{$op->id}}" name="utilities_select[]">
                        <label class="custom-control-label" for={{'utilities_select_'.$op->id}}>{{$op->name}}</label>
                    </div>
                    @else
                    <div class="custom-control custom-radio">
                    <input type="radio"  id={{'utilities_select_'.$op->id}} name="utilities_select[]" value="{{$op->id}}"
                        class="custom-control-input">
                    <label class="custom-control-label" for={{'utilities_select_'.$op->id}}>{{$op->name}}</label>
                    </div>
                @endif
                    @endforeach
                </div>
        </div>
    </div>
    @foreach($option->option as $op)
@if($op->is_text)
    <div class="col-md-9">
        <div class="form-group">
            <label for="utilities_others">{{$op->name}} <span class="required">*</span></label>
            <textarea
                    class="form-control input-solid"
                    id="utilities_others"
                    name="utilities_others">
                {{--  {{ $data->remarks }}  --}}
            </textarea>
        </div>
    </div>
    @endif
    @endforeach
    @endif




    @if(strcmp($option->name,"Features")==0)
    <div class="col-md-3 mt-2">
        <div class="form-group">
            <label for="features">@lang('Features') <span class="required">*</span></label>
                <div class="mb-4">
                    @foreach($option->option as $op)
                    @if($option->multiselect_integer==1)
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input"  id={{'features_select_'.$op->id}}  value="{{$op->id}}" name="features_select[]">
                        <label class="custom-control-label" for={{'features_select_'.$op->id}}>{{$op->name}}</label>
                    </div>
                    @else
                    <div class="custom-control custom-radio">
                    <input type="radio"  id={{'features_select_'.$op->id}} name="features_select[]" value="{{$op->id}}"
                        class="custom-control-input">
                    <label class="custom-control-label" for={{'features_select_'.$op->id}}>{{$op->name}}</label>
                    </div>
                @endif
                    @endforeach
                </div>
        </div>
    </div>
    @foreach($option->option as $op)
    @if($op->is_text)
    <div class="col-md-9">
        <div class="form-group">
            <label for="features_explanation">{{$op->name}} <span class="required">*</span></label>
            <textarea
                    class="form-control input-solid"
                    id="features_explanation"
                    name="features_explanation">
                {{--  {{ $data->remarks }}  --}}
            </textarea>
        </div>
    </div>
    @endif
    @endforeach
    @endif



    @if(strcmp($option->name,"Electrical")==0)
    <div class="col-md-3 mt-2">
        <div class="form-group">
            <label for="electrical">@lang('Electrical') <span class="required">*</span></label>
                <div class="mb-4">
                    @foreach($option->option as $op)
                    @if($option->multiselect_integer==1)
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input"  id={{'electrical_select_'.$op->id}}  value="{{$op->id}}" name="electrical_select[]">
                        <label class="custom-control-label" for={{'electrical_select_'.$op->id}}>{{$op->name}}</label>
                    </div>
                    @else
                    <div class="custom-control custom-radio">
                    <input type="radio"  id={{'electrical_select_'.$op->id}} name="electrical_select[]" value="{{$op->id}}"
                        class="custom-control-input">
                    <label class="custom-control-label" for={{'electrical_select_'.$op->id}}>{{$op->name}}</label>
                    </div>
                @endif
                    @endforeach
                </div>
        </div>
    </div>
    @foreach($option->option as $op)
    @if($op->is_text)
    <div class="col-md-9">
        <div class="form-group">
            <label for="electrical_explanation">{{$op->name}} <span class="required">*</span></label>
            <textarea
                    class="form-control input-solid"
                    id="electrical_explanation"
                    name="electrical_explanation">
                {{--  {{ $data->remarks }}  --}}
            </textarea>
        </div>
    </div>
    @endif
    @endforeach
    @endif


    @if(strcmp($option->name,"Driveway")==0)
    <div class="col-md-3 mt-2">
        <div class="form-group">
            <label for="driveway">@lang('Driveway') <span class="required">*</span></label>
                <div class="mb-4">
                    @foreach($option->option as $op)
                    @if($option->multiselect_integer==1)
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input"  id={{'driveway_select_'.$op->id}}  value="{{$op->id}}" name="driveway_select[]">
                        <label class="custom-control-label" for={{'driveway_select_'.$op->id}}>{{$op->name}}</label>
                    </div>
                    @else
                    <div class="custom-control custom-radio">
                    <input type="radio"  id={{'driveway_select_'.$op->id}} name="driveway_select[]" value="{{$op->id}}"
                        class="custom-control-input">
                    <label class="custom-control-label" for={{'driveway_select_'.$op->id}}>{{$op->name}}</label>
                    </div>
                @endif
                    @endforeach
                </div>
        </div>
    </div>
    @foreach($option->option as $op)
    @if($op->is_text)
    <div class="col-md-9">
        <div class="form-group">
            <label for="driveway_explanation">{{$op->name}} <span class="required">*</span></label>
            <textarea
                    class="form-control input-solid"
                    id="driveway_explanation"
                    name="driveway_explanation">
                {{--  {{ $data->remarks }}  --}}
            </textarea>
        </div>
    </div>
    @endif
    @endforeach
    @endif


    @if(strcmp($option->name,"Surface")==0)
    <div class="col-md-3 mt-2">
        <div class="form-group">
            <label for="surface">@lang('Surface') <span class="required">*</span></label>
                <div class="mb-4">
                    @foreach($option->option as $op)
                    @if($option->multiselect_integer==1)
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input"  id={{'surface_select_'.$op->id}}  value="{{$op->id}}" name="surface_select[]">
                        <label class="custom-control-label" for={{'surface_select_'.$op->id}}>{{$op->name}}</label>
                    </div>
                    @else
                    <div class="custom-control custom-radio">
                    <input type="radio"  id={{'surface_select_'.$op->id}} name="surface_select[]" value="{{$op->id}}"
                        class="custom-control-input">
                    <label class="custom-control-label" for={{'surface_select_'.$op->id}}>{{$op->name}}</label>
                    </div>
                @endif
                    @endforeach
                </div>
        </div>
    </div>
    @foreach($option->option as $op)
    @if($op->is_text)
    <div class="col-md-9">
        <div class="form-group">
            <label for="surface_explanation">{{$op->name}} <span class="required">*</span></label>
            <textarea
                    class="form-control input-solid"
                    id="driveway_explanation"
                    name="driveway_explanation">
                {{--  {{ $data->remarks }}  --}}
            </textarea>
        </div>
    </div>
    @endif
    @endforeach
    @endif


    @if(strcmp($option->name,"Parking")==0)
    <div class="col-md-3 mt-2">
        <div class="form-group">
            <label for="parking">@lang('Parking') <span class="required">*</span></label>
                <div class="mb-4">
                    @foreach($option->option as $op)
                    @if($option->multiselect_integer==1)
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input"  id={{'parking_select_'.$op->id}}  value="{{$op->id}}" name="parking_select[]">
                        <label class="custom-control-label" for={{'parking_select_'.$op->id}}>{{$op->name}}</label>
                    </div>
                    @else
                    <div class="custom-control custom-radio">
                    <input type="radio"  id={{'parking_select_'.$op->id}} name="parking_select[]" value="{{$op->id}}"
                        class="custom-control-input">
                    <label class="custom-control-label" for={{'parking_select_'.$op->id}}>{{$op->name}}</label>
                    </div>
                @endif
                    @endforeach

                </div>
        </div>
    </div>
    @foreach($option->option as $op)
    @if($op->is_text)
    <div class="col-md-9">
        <div class="form-group">
            <label for="parking_explanation">{{$op->name}} <span class="required">*</span></label>
            <textarea
                    class="form-control input-solid"
                    id="parking_explanation"
                    name="parking_explanation">
                {{--  {{ $data->remarks }}  --}}
            </textarea>
        </div>
    </div>
    @endif
    @endforeach
    @endif



    {{--  <div class="col-md-3 mt-2">
        <div class="form-group">
            <label for="parking">@lang('Parking') <span class="required">*</span></label>
                <div class="mb-4">
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" id="parking_select">
                        <label class="custom-control-label" for="parking_select">Garage</label>
                    </div>
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" id="parking_select2">
                        <label class="custom-control-label" for="parking_select2">Carspot</label>
                    </div>
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" id="parking_select3">
                        <label class="custom-control-label" for="parking_select3">Street</label>
                    </div>
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" id="parking_select4">
                        <label class="custom-control-label" for="parking_select4">Driveway</label>
                    </div>
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" id="parking_select6">
                        <label class="custom-control-label" for="parking_select6">Other</label>
                    </div>


                </div>
        </div>
    </div>  --}}
    {{--  <div class="col-md-3 mt-2">
        <div class="form-group">
            <label for="parking">@lang('Parking') <span class="required">*</span></label>
                <div class="mb-4">
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" id="parking_select">
                        <label class="custom-control-label" for="parking_select">Garage</label>
                    </div>
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" id="parking_select2">
                        <label class="custom-control-label" for="parking_select2">Carspot</label>
                    </div>
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" id="parking_select3">
                        <label class="custom-control-label" for="parking_select3">Street</label>
                    </div>
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" id="parking_select4">
                        <label class="custom-control-label" for="parking_select4">Driveway</label>
                    </div>
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" id="parking_select6">
                        <label class="custom-control-label" for="parking_select6">Other</label>
                    </div>


                </div>
        </div>
    </div>  --}}


    @endforeach
    @endif

    <div class="col-md-12">
        <div class="form-group">
            <label for="environmental_matters">@lang('Environmental Matters') <span class="required">*</span></label>
            <textarea
                    class="form-control input-solid"
                    id="environmental_matters"
                    name="environmental_matters">
                {{--  {{ $data->remarks }}  --}}
            </textarea>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label for="contamination_hazardous">@lang('Contamination & Hazardous Materials') <span class="required">*</span></label>
            <textarea
                    class="form-control input-solid"
                    id="contamination_hazardous"
                    name="contamination_hazardous">
                {{--  {{ $data->remarks }}  --}}
            </textarea>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label for="source_of_information">@lang('Source Of Information') <span class="required">*</span></label>
            <textarea
                    class="form-control input-solid"
                    id="source_of_information"
                    name="source_of_information">
                {{--  {{ $data->remarks }}  --}}
            </textarea>
        </div>
    </div>

</div>

<div class="row m-4">
    <div class="col-sm-12 text-right">
        <button type="submit" class="btn badge-add">
            Save
        </button>
    </div>
</div>
</div>
</div>
