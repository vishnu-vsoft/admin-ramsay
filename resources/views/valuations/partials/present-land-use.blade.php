<div class="card card-right mt-4">
    <div class="card-body body-pad ">

<div class="row border-wrap" id="present_land">
    <div class="col-md-12">
        <h4 class="mb-4 mt-4 fnt-wt-600">
            @lang('Present Land Use %')
         </h4>
        </div>
</div>
<div class="row border-wrap">
    <div class="col-sm-3">

        <div class="form-group">
            <label for="age_from">@lang('1 Family') <span class="required">*</span></label>
            <input type="text"
                   class="form-control input-solid"
                   id="age_from"
                   {{--  placeholder="(@lang('Religion'))"  --}}
                   name="family_1"
                   {{--  value="{{ $data->last_name }}" --}}
                   >
        </div>
    </div>
    <div class="col-sm-3">

        <div class="form-group">
            <label for="age_from">@lang('2-4 Family') <span class="required">*</span></label>
            <input type="text"
                   class="form-control input-solid"
                   id="age_from"
                   {{--  placeholder="(@lang('Religion'))"  --}}
                   name="family_2_4"
                   {{--  value="{{ $data->last_name }}" --}}
                   >
        </div>
    </div>
    <div class="col-sm-3">

        <div class="form-group">
            <label for="age_from">@lang('Multi Family') <span class="required">*</span></label>
            <input type="text"
                   class="form-control input-solid"
                   id="age_from"
                   {{--  placeholder="(@lang('Religion'))"  --}}
                   name="family_multi"
                   {{--  value="{{ $data->last_name }}" --}}
                   >
        </div>
    </div>
    <div class="col-sm-3">

        <div class="custom-control custom-checkbox">
            <input type="checkbox" class="custom-control-input" id="na_select"name="na_select[]" value="1">
            <label class="custom-control-label" for="na_select">N/A</label>
        </div>

    </div>
</div>
<div class="row border-wrap">
    <div class="col-sm-12">
            <div class="row">
                <div class="col-sm-6">
                    <div class="col-md-12  pl-0">
                        <h4 class="mb-4 mt-4 fnt-wt-600">
                            @lang('Age Range of Properties')
                         </h4>
                        </div>
                    <div class="row">
                        <div class="col-sm-6">

                            <div class="form-group">
                                <label for="age_from">@lang('From (Years)') <span class="required">*</span></label>
                                <input type="text"
                                       class="form-control input-solid"
                                       id="age_from"
                                       {{--  placeholder="(@lang('Religion'))"  --}}
                                       name="from_years"
                                       {{--  value="{{ $data->last_name }}" --}}
                                       >
                            </div>
                        </div>
                        <div class="col-sm-6">

                            <div class="form-group">
                                <label for="age_to">@lang('To (Years)') <span class="required">*</span></label>
                                <input type="text"
                                       class="form-control input-solid"
                                       id="age_to"
                                       {{--  placeholder="(@lang('Religion'))"  --}}
                                       name="to_years"
                                       {{--  value="{{ $data->last_name }}" --}}
                                       >
                            </div>
                        </div>
                    </div>

                </div>
                <div class="col-sm-6 ">
                    <div class="col-md-12  pl-0">
                        <h4 class="mb-4 mt-4  fnt-wt-600">
                            @lang('Price Range of Properties')
                         </h4>
                        </div>
                    <div class="row">
                        <div class="col-sm-6">

                            <div class="form-group">
                                <label for="price_from">@lang('From (in $)') <span class="required">*</span></label>
                                <input type="text"
                                       class="form-control input-solid"
                                       id="price_from"
                                       {{--  placeholder="(@lang('Religion'))"  --}}
                                       name="price_from"
                                       {{--  value="{{ $data->last_name }}" --}}
                                       >
                            </div>
                        </div>
                        <div class="col-sm-6">

                            <div class="form-group">
                                <label for="price_to">@lang('To (in $)') <span class="required">*</span></label>
                                <input type="text"
                                       class="form-control input-solid"
                                       id="price_to"
                                       {{--  placeholder="(@lang('Religion'))"  --}}
                                       name="price_to"
                                       {{--  value="{{ $data->last_name }}" --}}
                                       >
                            </div>
                        </div>
                    </div>
                </div>
            </div>

    </div>
    <div class="col-md-3 mt-2">
        <div class="form-group">
            <label for="email">@lang('Adverser influences') <span class="required">*</span></label>
                <div class="mb-4">

                    <div class="custom-control custom-radio">
                        <input type="radio" id="adverserRadio1" name="adverserRadio[]" value="0"
                            class="custom-control-input">
                        <label class="custom-control-label" for="adverserRadio1">Yes</label>
                    </div>
                    <div class="custom-control custom-radio">
                        <input type="radio" id="adverserRadio2" name="adverserRadio[]" value="1"
                            class="custom-control-input">
                        <label class="custom-control-label" for="adverserRadio2">No</label>
                    </div>



                </div>
        </div>
    </div>
</div>

<div class="row m-4">
    <div class="col-sm-12 text-right">
        <button type="submit" onclick="valuationPresentLand()" class="btn badge-add">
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
  function valuationPresentLand(){
        var data ={
           "_token": "{{ csrf_token() }}",
           id :$("input[name=property_id]").val(),
           family_1 :$("input[name=family_1]").val(),
           family_2_4 :$("input[name=family_2_4]").val(),
           family_multi :$("input[name=family_multi]").val(),
           na_select :getMulticheckbox("na_select[]")==""?"0":getMulticheckbox("na_select[]"),
           from_years :$("input[name=from_years]").val(),
           to_years :$("input[name=to_years]").val(),
           price_from :$("input[name=price_from]").val(),
           price_to :$("input[name=price_to]").val(),
           adverserRadio :getMulticheckbox("adverserRadio[]")
         }
         console.log(data)
       debugger
       event.preventDefault();
       $.ajax({
         url: "/valuations/save-valuationPresentLand",
         type:"POST",
         data:data,
         success:function(response){
           console.log(response);
         },
        });
       }
</script>
