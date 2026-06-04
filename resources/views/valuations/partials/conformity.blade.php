<div class="card card-right mt-4">
    <div class="card-body body-pad ">

<div class="row border-wrap" id="conformity">
    <div class="col-md-12">
        <h4 class="mb-4 mt-4 fnt-wt-600">
            @lang('Conformity')
         </h4>
        </div>
</div>
<div class="row border-wrap">
    @if(isset($options))
    @foreach($options as $option)
    @if(strcmp($option->name,"Age")==0)
    <div class="col-md-3 mt-2">
        <div class="form-group">
            <label for="email">@lang('Age') <span class="required">*</span></label>
                <div class="mb-4">
                    @foreach($option->option as $op)
                    @if($option->multiselect_integer==1)
                    <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id={{'age_select_'.$op->id}}  value="{{$op->id}}" name="age_select[]" >
                    <label class="custom-control-label" for={{'age_select_'.$op->id}}>{{$op->name}}</label>
                    </div>
                    @else
                    <div class="custom-control custom-radio">
                        <input type="radio"  id={{'age_select_'.$op->id}} name="age_select[]" value="{{$op->id}}"
                            class="custom-control-input">
                        <label class="custom-control-label" for={{'age_select_'.$op->id}}>{{$op->name}}</label>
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
            <label for="email">{{$op->name}} <span class="required">*</span></label>
            <textarea
                    class="form-control input-solid"
                    id="remarks"
                    name="age_select_remarks">
                {{--  {{ $data->remarks }}  --}}
            </textarea>
        </div>
    </div>
    @endif
    @endforeach
    @endif

    @if(strcmp($option->name,"Condition")==0)
    <div class="col-md-3 mt-2">
        <div class="form-group">
            <label for="email">@lang('Condition') <span class="required">*</span></label>
                <div class="mb-4">
                    @foreach($option->option as $op)
                    @if($option->multiselect_integer==1)
                    <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id={{'condition_select_'.$op->id}}  value="{{$op->id}}" name="condition_select[]" >
                    <label class="custom-control-label" for={{'condition_select_'.$op->id}}>{{$op->name}}</label>
                    </div>
                    @else
                    <div class="custom-control custom-radio">
                        <input type="radio"  id={{'condition_select_'.$op->id}} name="condition_select[]" value="{{$op->id}}"
                            class="custom-control-input">
                        <label class="custom-control-label" for={{'condition_select_'.$op->id}}>{{$op->name}}</label>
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
            <label for="email">{{$op->name}} <span class="required">*</span></label>
            <textarea
                    class="form-control input-solid"
                    id="remarks"
                    name="condition_select_remarks">
                {{--  {{ $data->remarks }}  --}}
            </textarea>
        </div>
    </div>
    @endif
    @endforeach
    @endif

    @if(strcmp($option->name,"Size")==0)
    <div class="col-md-3 mt-2">
        <div class="form-group">
            <label for="email">@lang('Size') <span class="required">*</span></label>
                <div class="mb-4">
                    @foreach($option->option as $op)
                    @if($option->multiselect_integer==1)
                    <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id={{'size_select_'.$op->id}}  value="{{$op->id}}" name="size_select[]" >
                    <label class="custom-control-label" for={{'size_select_'.$op->id}}>{{$op->name}}</label>
                    </div>
                    @else
                    <div class="custom-control custom-radio">
                        <input type="radio"  id={{'size_select_'.$op->id}} name="size_select[]" value="{{$op->id}}"
                            class="custom-control-input">
                        <label class="custom-control-label" for={{'size_select_'.$op->id}}>{{$op->name}}</label>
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
            <label for="email">{{$op->name}} <span class="required">*</span></label>
            <textarea
                    class="form-control input-solid"
                    id="remarks"
                    name="size_select_remarks">
                {{--  {{ $data->remarks }}  --}}
            </textarea>
        </div>
    </div>
    @endif
    @endforeach
    @endif

    @if(strcmp($option->name,"Land Use Change")==0)
    <div class="col-md-3 mt-2">
        <div class="form-group">
            <label for="email">@lang('Land Use Change') <span class="required">*</span></label>
                <div class="mb-4">
                    @foreach($option->option as $op)
                    @if($option->multiselect_integer==1)
                    <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id={{'land_use_select_'.$op->id}}  value="{{$op->id}}" name="land_use_select[]" >
                    <label class="custom-control-label" for={{'land_use_select_'.$op->id}}>{{$op->name}}</label>
                    </div>
                    @else
                    <div class="custom-control custom-radio">
                        <input type="radio"  id={{'land_use_select_'.$op->id}} name="land_use_select[]" value="{{$op->id}}"
                            class="custom-control-input">
                        <label class="custom-control-label" for={{'land_use_select_'.$op->id}}>{{$op->name}}</label>
                    </div>
                    @endif
                    @endforeach
                </div>
        </div>
    </div>
    @endif

    @if(strcmp($option->name,"Market Overview Supply")==0)
    <div class="col-md-3 mt-2">
        <div class="form-group">
            <label for="email">@lang('Market Overview Supply') <span class="required">*</span></label>
                <div class="mb-4">
                    @foreach($option->option as $op)
                    @if($option->multiselect_integer==1)
                    <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id={{'market_overview_select_'.$op->id}}  value="{{$op->id}}" name="market_overview_select[]" >
                    <label class="custom-control-label" for={{'market_overview_select_'.$op->id}}>{{$op->name}}</label>
                    </div>
                    @else
                    <div class="custom-control custom-radio">
                        <input type="radio"  id={{'market_overview_select_'.$op->id}} name="market_overview_select[]" value="{{$op->id}}"
                            class="custom-control-input">
                        <label class="custom-control-label" for={{'market_overview_select_'.$op->id}}>{{$op->name}}</label>
                    </div>
                    @endif
                    @endforeach
                </div>
        </div>
    </div>
    @endif

    @if(strcmp($option->name,"Market Overview Supply")==0)
    <div class="col-md-3 mt-2">
        <div class="form-group">
            <label for="email">@lang('Market Overview Demand') <span class="required">*</span></label>
                <div class="mb-4">
                    @foreach($option->option as $op)
                    @if($option->multiselect_integer==1)
                    <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id={{'market_demand_select_'.$op->id}}  value="{{$op->id}}" name="market_demand_select[]" >
                    <label class="custom-control-label" for={{'market_demand_select_'.$op->id}}>{{$op->name}}</label>
                    </div>
                    @else
                    <div class="custom-control custom-radio">
                        <input type="radio"  id={{'market_demand_select_'.$op->id}} name="market_demand_select[]" value="{{$op->id}}"
                            class="custom-control-input">
                        <label class="custom-control-label" for={{'market_demand_select_'.$op->id}}>{{$op->name}}</label>
                    </div>
                    @endif
                    @endforeach
                </div>
        </div>
    </div>
    @endif

    @if(strcmp($option->name,"Price Trends")==0)
    <div class="col-md-3 mt-2">
        <div class="form-group">
            <label for="email">@lang('Price Trends') <span class="required">*</span></label>
                <div class="mb-4">
                    @foreach($option->option as $op)
                    @if($option->multiselect_integer==1)
                    <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id={{'price_trend_'.$op->id}}  value="{{$op->id}}" name="price_trend[]" >
                    <label class="custom-control-label" for={{'price_trend_'.$op->id}}>{{$op->name}}</label>
                    </div>
                    @else
                    <div class="custom-control custom-radio">
                        <input type="radio"  id={{'price_trend_'.$op->id}} name="price_trend[]" value="{{$op->id}}"
                            class="custom-control-input">
                        <label class="custom-control-label" for={{'price_trend_'.$op->id}}>{{$op->name}}</label>
                    </div>
                    @endif
                    @endforeach
                </div>
        </div>
    </div>
    @endif

    @if(strcmp($option->name,"Preominant Occupancy")==0)
    <div class="col-md-3 mt-2">
        <div class="form-group">
            <label for="email">@lang('Preominant Occupancy') <span class="required">*</span></label>
                <div class="mb-4">
                    @foreach($option->option as $op)
                    @if($option->multiselect_integer==1)
                    <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id={{'preominant_'.$op->id}}  value="{{$op->id}}" name="preominant[]" >
                    <label class="custom-control-label" for={{'preominant_'.$op->id}}>{{$op->name}}</label>
                    </div>
                    @else
                    <div class="custom-control custom-radio">
                        <input type="radio"  id={{'preominant_'.$op->id}} name="preominant[]" value="{{$op->id}}"
                            class="custom-control-input">
                        <label class="custom-control-label" for={{'preominant_'.$op->id}}>{{$op->name}}</label>
                    </div>
                    @endif
                    @endforeach
                </div>
        </div>
    </div>
    @endif

    @endforeach
    @endif

</div>

<div class="row m-4">
    <div class="col-sm-12 text-right">
        <button type="submit" onclick="valuationConformity()" class="btn badge-add">
            Save
        </button>
    </div>
</div>

</div>
</div>

<script>
    function getMulticheckbox(data){
        var checkboxes = document.getElementsByName(data)
        var vals = "";
        for (var i=0, n=checkboxes.length;i<n;i++)
        {
            if (checkboxes[i].checked)
            {
                vals += ","+checkboxes[i].value;
            }
        }
        if (vals) vals = vals.substring(1);
        return vals;
    }
  function valuationConformity(){
        var data ={
           "_token": "{{ csrf_token() }}",
           id :$("input[name=property_id]").val(),
           age_select_remarks :$("textarea[name=age_select_remarks]").val(),
           condition_select_remarks :$("textarea[name=condition_select_remarks]").val(),
           size_select_remarks :$("textarea[name=size_select_remarks]").val(),
           age_select :getMulticheckbox("age_select[]"),
           condition_select :getMulticheckbox("condition_select[]"),
           size_select :getMulticheckbox("size_select[]"),
           market_overview_select :getMulticheckbox("market_overview_select[]"),
           market_demand_select :getMulticheckbox("market_demand_select[]"),
           price_trend :getMulticheckbox("price_trend[]"),
           preominant :getMulticheckbox("preominant[]")
         }
         console.log(data)
       debugger
       event.preventDefault();
       $.ajax({
         url: "/valuations/save-valuationConformity",
         type:"POST",
         data:data,
         success:function(response){
           console.log(response);
         },
        });
       }
</script>
