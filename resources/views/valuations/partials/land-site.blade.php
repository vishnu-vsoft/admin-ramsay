<div class="card card-right mt-4">
    <div class="card-body body-pad ">


<div class="row border-wrap" id="land_site">
    <div class="col-md-12">
        <h4 class="mb-4 mt-4 fnt-wt-600">
            @lang('Land/Site')
         </h4>
        </div>
</div>
<div class="row border-wrap">
    <div class="col-md-3">
        <div class="form-group">
            <label for="land_area">@lang('Land Area(Gross)') <span class="required">*</span></label>
            <input type="text"
                   class="form-control input-solid"
                   id="land_area_grose"
                   {{--  placeholder="(@lang('Source'))"  --}}
                   name="land_area_grose"
                   {{--  value="{{ $data->phone }}"--}}
                   >
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="land_area_unit">@lang('Unit') <span class="required">*</span></label>
            <select class="custom-select" name="land_area_unit" id="land_area_unit" required>
                <option value="0" selected="">Choose...</option>
                <option value="1">sq Mile</option>
                <option value="2">sq Km</option>
                <option value="3" selected="selected">sq ft</option>
            </select>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="road_reserve">@lang('Road Reserve') <span class="required">*</span></label>
            <input type="text"
                   class="form-control input-solid"
                   id="road_reserve"
                   {{--  placeholder="(@lang('Source'))"  --}}
                   name="road_reserve"
                   {{--  value="{{ $data->phone }}"--}}
                   >
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="land_area">@lang('Land Area (net)') <span class="required">*</span></label>
            <input type="text"
                   class="form-control input-solid"
                   id="land_area_net"
                   {{--  placeholder="(@lang('Source'))"  --}}
                   name="land_area_net"
                   {{--  value="{{ $data->phone }}"--}}
                   >
        </div>
    </div>

@if(isset($options))
@foreach($options as $option)
@if(strcmp($option->name,"Land Data Source")==0)
    <div class="col-md-3 mt-2">
        <div class="form-group">
            <label for="email">@lang('Land Data Source') <span class="required">*</span></label>
                <div class="mb-4">
                    @foreach($option->option as $op)
                    @if($option->multiselect_integer==1)
                    <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id={{'land_data_source_select_'.$op->id}}  value="{{$op->id}}" name="land_data_source_select[]" >
                    <label class="custom-control-label" for={{'land_data_source_select_'.$op->id}}>{{$op->name}}</label>
                    </div>
                    @else
                    <div class="custom-control custom-radio">
                        <input type="radio"  id={{'land_data_source_select_'.$op->id}} name="land_data_source_select[]" value="{{$op->id}}"
                            class="custom-control-input">
                        <label class="custom-control-label" for={{'land_data_source_select_'.$op->id}}>{{$op->name}}</label>
                    </div>
                    @endif
                    @endforeach
                </div>
        </div>
    </div>
    @endif
    @if(strcmp($option->name,"Topography")==0)
    <div class="col-md-3 mt-2">
        <div class="form-group">
            <label for="email">@lang('Topography') <span class="required">*</span></label>
                <div class="mb-4">
                    @foreach($option->option as $op)
                    @if($option->multiselect_integer==1)
                    <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id={{'topography_select_'.$op->id}}  value="{{$op->id}}" name="topography_select[]" >
                    <label class="custom-control-label" for={{'topography_select_'.$op->id}}>{{$op->name}}</label>
                    </div>
                    @else
                    <div class="custom-control custom-radio">
                        <input type="radio"  id={{'topography_select_'.$op->id}} name="topography_select[]" value="{{$op->id}}"
                            class="custom-control-input">
                        <label class="custom-control-label" for={{'topography_select_'.$op->id}}>{{$op->name}}</label>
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
        <button type="submit" onclick="valuationLandSite()"  class="btn badge-add">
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
     function valuationLandSite(){
           var data ={
              "_token": "{{ csrf_token() }}",
              id :$("input[name=property_id]").val(),
              land_area_grose :$("input[name=land_area_grose]").val(),
              land_area_unit :document.getElementById('land_area_unit').value,
              road_reserve :$("input[name=road_reserve]").val(),
              land_area_net :$("input[name=land_area_net]").val(),
              land_data_source_select :getMulticheckbox("land_data_source_select[]"),
              topography_select :getMulticheckbox("topography_select[]"),
            }
            console.log(data)
          debugger
          event.preventDefault();
          $.ajax({
            url: "/valuations/save-valuationLandSite",
            type:"POST",
            data:data,
            success:function(response){
              console.log(response);
            },
           });
          }
   </script>
