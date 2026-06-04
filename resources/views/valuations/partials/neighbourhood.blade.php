<div class="card card-right mt-4">
    <div class="card-body body-pad ">


<div class="row border-wrap" id="neighbourhood">
    <div class="col-md-12">
        <h4 class="mb-4 mt-4 fnt-wt-600">
            @lang('Neighbourhood')
         </h4>
        </div>
</div>

<div class="row border-wrap">
@if(isset($options))
@foreach($options as $option)
@if(strcmp($option->name,"Nature of District")==0)
    <div class="col-md-3 mt-2">
        <div class="form-group">
            <label for="email">@lang('Nature of District') <span class="required">*</span></label>
                <div class="mb-4">
                    @foreach($option->option as $op)
                    @if($option->multiselect_integer==1)
                    <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id={{'nature_district_select_'.$op->id}}  value="{{$op->id}}" name="nature_district_select[]" >
                    <label class="custom-control-label" for={{'nature_district_select_'.$op->id}}>{{$op->name}}</label>
                    </div>
                    @else
                    <div class="custom-control custom-radio">
                        <input type="radio"  id={{'nature_district_select_'.$op->id}} name="nature_district_select[]" value="{{$op->id}}"
                            class="custom-control-input">
                        <label class="custom-control-label" for={{'nature_district_select_'.$op->id}}>{{$op->name}}</label>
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
                    id={{'remark_'.$op->id}}
                    name="nature_district_select_remarks">
                {{--  {{ $data->remarks }}  --}}
            </textarea>
        </div>
    </div>
    @endif
    @endforeach
    @endif

    @if(strcmp($option->name,"Trend of District")==0)
    <div class="col-md-3 mt-2">
        <div class="form-group">
            <label for="email">@lang('Trend of District') <span class="required">*</span></label>
                <div class="mb-4">
                    @foreach($option->option as $op)
                    @if($option->multiselect_integer==1)
                    <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id={{'district_trend_'.$op->id}}  value="{{$op->id}}" name="district_trend[]" >
                    <label class="custom-control-label" for={{'district_trend_'.$op->id}}>{{$op->name}}</label>
                    </div>
                    @else
                    <div class="custom-control custom-radio">
                        <input type="radio"  id={{'district_trend_'.$op->id}} name="district_trend[]" value="{{$op->id}}"
                            class="custom-control-input">
                        <label class="custom-control-label" for={{'district_trend_'.$op->id}}>{{$op->name}}</label>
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
                    name="district_trend_remarks">
                {{--  {{ $data->remarks }}  --}}
            </textarea>
        </div>
    </div>
    @endif
    @endforeach
    @endif

    @if(strcmp($option->name,"Build Up")==0)
    <div class="col-md-3 mt-2">
        <div class="form-group">
            <label for="email">@lang('Build Up') <span class="required">*</span></label>
                <div class="mb-4">
                    @foreach($option->option as $op)
                    @if($option->multiselect_integer==1)
                    <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id={{'build_up_'.$op->id}}  value="{{$op->id}}" name="build_up[]" >
                    <label class="custom-control-label" for={{'build_up_'.$op->id}}>{{$op->name}}</label>
                    </div>
                    @else
                    <div class="custom-control custom-radio">
                        <input type="radio"  id={{'build_up_'.$op->id}} name="build_up[]" value="{{$op->id}}"
                            class="custom-control-input">
                        <label class="custom-control-label" for={{'build_up_'.$op->id}}>{{$op->name}}</label>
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
                    name="build_up_remarks">
                {{--  {{ $data->remarks }}  --}}
            </textarea>
        </div>
    </div>
    @endif
    @endforeach
    @endif




    @endforeach
    @endif


</div>
<div class="row m-4">
    <div class="col-sm-12 text-right">
        <button type="submit"  onclick="valuationNeigbhourhood()"class="btn badge-add">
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
  function valuationNeigbhourhood(){
        var data ={
           "_token": "{{ csrf_token() }}",
           id :$("input[name=property_id]").val(),
           nature_district_select_remarks :$("textarea[name=nature_district_select_remarks]").val(),
           district_trend_remarks :$("textarea[name=district_trend_remarks]").val(),
           build_up_remarks :$("textarea[name=build_up_remarks]").val(),
           nature_district_select :getMulticheckbox("nature_district_select[]"),
           district_trend :getMulticheckbox("district_trend[]"),
           build_up :getMulticheckbox("build_up[]"),

         }
         console.log(data)
       debugger
       event.preventDefault();
       $.ajax({
         url: "/valuations/save-valuationNeighbourhood",
         type:"POST",
         data:data,
         success:function(response){
           console.log(response);
         },
        });
       }
</script>
