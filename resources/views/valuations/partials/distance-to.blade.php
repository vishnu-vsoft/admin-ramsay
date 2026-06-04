<div class="card card-right mt-4">
    <div class="card-body body-pad ">

<div class="row border-wrap" id="distance_to">
    <div class="col-md-12">
        <h4 class="mb-4 mt-4 fnt-wt-600">
            @lang('Distance To')
         </h4>
        </div>
</div>

<div class="row border-wrap">
    <div class="col-md-3">
        <div class="form-group">
            <label for="primary_school">@lang('Primary/Elementary School') <span class="required">*</span></label>
            <input type="text"
                   class="form-control input-solid"
                   id="primary_school"
                   {{--  placeholder="(@lang('Source'))"  --}}
                   name="primary_school"
                   {{--  value="{{ $data->phone }}"--}}
                   >
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="primary_school_unit">@lang('Unit') <span class="required">*</span></label>
            <select class="custom-select" name="primary_school_unit" id="primary_school_unit" required>
                <option value="0" selected="">Choose...</option>
                <option value="1">Mile</option>
                <option value="2">M</option>
                <option value="3" selected="selected">Km</option>
            </select>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="secondary_school">@lang('Secondary School') <span class="required">*</span></label>
            <input type="text"
                   class="form-control input-solid"
                   id="secondary_school"
                   {{--  placeholder="(@lang('Source'))"  --}}
                   name="secondary_school"
                   {{--  value="{{ $data->phone }}"--}}
                   >
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="secondary_school_unit">@lang('Unit') <span class="required">*</span></label>
            <select class="custom-select" name="secondary_school_unit" id="secondary_school_unit" required>
                <option value="0" selected="">Choose...</option>
                <option value="1">Mile</option>
                <option value="2">M</option>
                <option value="3" selected="selected">Km</option>
            </select>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="public_transporation">@lang('Public Transportation') <span class="required">*</span></label>
            <input type="text"
                   class="form-control input-solid"
                   id="public_transporation"
                   {{--  placeholder="(@lang('Source'))"  --}}
                   name="public_transporation"
                   {{--  value="{{ $data->phone }}"--}}
                   >
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="public_transporation_unit">@lang('Unit') <span class="required">*</span></label>
            <select class="custom-select" name="public_transporation_unit" id="public_transporation_unit" required>
                <option value="0" selected="">Choose...</option>
                <option value="1">Mile</option>
                <option value="2">M</option>
                <option value="3" selected="selected">Km</option>
            </select>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="source">@lang('Shopping Facilities') <span class="required">*</span></label>
            <input type="text"
                   class="form-control input-solid"
                   id="shopping_facilities"
                   {{--  placeholder="(@lang('Source'))"  --}}
                   name="shopping_facilities"
                   {{--  value="{{ $data->phone }}"--}}
                   >
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="shopping_facilities_unit">@lang('Unit') <span class="required">*</span></label>
            <select class="custom-select" name="shopping_facilities_unit" id="shopping_facilities_unit" required>
                <option value="0" selected="">Choose...</option>
                <option value="1">Mile</option>
                <option value="2">M</option>
                <option value="3" selected="selected">Km</option>
            </select>
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            <label for="comment_on_neighbourhood">@lang('Comments on  Neighbourhood') <span class="required">*</span></label>
            <textarea
                    class="form-control input-solid"
                    id="comment_on_neighbourhood"
                    name="comment_on_neighbourhood">
                {{--  {{ $data->remarks }}  --}}
            </textarea>
        </div>
    </div>
</div>

<div class="row m-4">
    <div class="col-sm-12 text-right">
        <button type="submit" onclick="valuationDistanceTo()"  class="btn badge-add">
            Save
        </button>
    </div>
</div>

</div>
</div>
<script>
     function valuationDistanceTo(){
           var data ={
              "_token": "{{ csrf_token() }}",
              id :$("input[name=property_id]").val(),
              primary_school :$("input[name=primary_school]").val(),
              secondary_school :$("input[name=secondary_school]").val(),
              public_transporation :$("input[name=public_transporation]").val(),
              shopping_facilities :$("input[name=shopping_facilities]").val(),
              comment_on_neighbourhood :$("textarea[name=comment_on_neighbourhood]").val(),
              primary_school_unit :document.getElementById('primary_school_unit').value,
              secondary_school_unit :document.getElementById('secondary_school_unit').value,
              public_transporation_unit :document.getElementById('public_transporation_unit').value,
              shopping_facilities_unit :document.getElementById('shopping_facilities_unit').value,
            }
            console.log(data)
          debugger
          event.preventDefault();
          $.ajax({
            url: "/valuations/save-valuationDistanceTo",
            type:"POST",
            data:data,
            success:function(response){
              console.log(response);
            },
           });
          }
   </script>
