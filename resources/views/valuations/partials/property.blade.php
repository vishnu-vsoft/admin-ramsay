<div class="card card-right mt-4">
    <div class="card-body body-pad ">
<form id="valuationProperty1">
<div class="row border-wrap" id="property1">

    <div class="col-md-12">
        <h4 class="mb-4 mt-4 fnt-wt-600">
            @lang('Property')

         </h4>
        </div>
</div>
<input type="hidden"
class="form-control input-solid"
id="property_id"
{{--  placeholder="(@lang('Address'))"  --}}
name="property_id"
value="{{ $id ? $id : '' }}">
<div class="row border-wrap">
        <div class="col-md-12">
            <div class="form-group">
                <label for="legal_description">@lang('Legal Description') <span class="required">*</span></label>
                <input type="text"
                       class="form-control input-solid"
                       id="legal_description"
                       {{--  placeholder="(@lang('Address'))"  --}}
                       name="legal_description"
                       {{--  value="{{ $data->phone }}"--}}
                       >
            </div>
        </div>
        <div class="col-md-12">
            <div class="form-group">
                <label for="title_reference">@lang('Title Reference') <span class="required">*</span></label>
                <input type="text"
                       class="form-control input-solid"
                       id="title_reference"
                       {{--  placeholder="(@lang('Address'))"  --}}
                       name="title_reference"
                       {{--  value="{{ $data->phone }}"--}}
                       >
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label for="country">@lang('Country') <span class="required">*</span></label>
                <input type="text"
                       class="form-control input-solid"
                       id="country"
                       placeholder="(@lang('Barbados'))"
                       name="country"
                       {{--  value="{{ $data->first_name }}"--}}
                       >
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label for="state">@lang('State') <span class="required">*</span></label>
                <input type="text"
                       class="form-control input-solid"
                       id="state"
                       placeholder="(@lang('Barbados'))"
                       name="state"
                       {{--  value="{{ $data->last_name }}" --}}
                       >
            </div>
        </div>

        <div class="col-md-3">
            <div class="form-group">
                <label for="city">@lang('City') <span class="required">*</span></label>
                <input type="text"
                       class="form-control input-solid"
                       id="city"
                       placeholder="(@lang('Bridge Town'))"
                       name="city_municipality"
                       {{--  value="{{ $data->phone }}"--}}
                       >
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label for="city_muncipality">@lang('City/Muncipality') <span class="required">*</span></label>
                <input type="text"
                       class="form-control input-solid"
                       id="city_muncipality"
                       placeholder="(@lang('Chrish Church'))"
                       name="city_muncipality">
                       {{--  value="{{ $data->email }}"
                       >  --}}
            </div>
        </div>
</div>






{{--  map view  --}}
<div class="row border-wrap">
<div class="col-sm-12">
<div class="row">
<div class="col-sm-6">
<div class="row">
<div class="col-sm-6">

        <div class="form-group">
            <label for="email">@lang('District') <span class="required">*</span></label>
            <select class="custom-select" required name="district" id="district">
                <option value="0" >Choose...</option>
                <option value="3" selected="selected">Sutherland </option>
            </select>
        </div>


</div>
<div class="col-sm-6">
    <div class="form-group">
        <label for="region">@lang('Region') <span class="required">*</span></label>
        <input type="text"
               class="form-control input-solid"
               id="region"
               placeholder="(@lang('Chrish Church'))"
               name="region"
               {{--  value="{{ $data->last_name }}" --}}
               >
    </div>

</div>
</div>
<div class="row">
<div class="col-sm-6">

    <div class="form-group">
        <label for="latitude">@lang('Latitude') <span class="required">*</span></label>
        <input type="text"
               class="form-control input-solid"
               id="latitude"
               placeholder="(@lang('Latitude'))"
               name="latitude"
               {{--  value="{{ $data->last_name }}" --}}
               >
    </div>
</div>
<div class="col-sm-6">

    <div class="form-group">
        <label for="longitude">@lang('Longitude') <span class="required">*</span></label>
        <input type="text"
               class="form-control input-solid"
               id="longitude"
               {{--  placeholder="(@lang('Religion'))"  --}}
               name="longitude"
               {{--  value="{{ $data->last_name }}" --}}
               >
    </div>
</div>
</div>
<div class="row">
<div class="col-sm-6">

    <div class="form-group">
        <label for="cadastral_no">@lang('Cadastral No') <span class="required">*</span></label>
        <input type="text"
               class="form-control input-solid"
               id="cadastral_no"
               {{--  placeholder="(@lang('Religion'))"  --}}
               name="cadastral_no"
               {{--  value="{{ $data->last_name }}" --}}
               >
    </div>
</div>
<div class="col-sm-6">

    <div class="form-group">
        <label for="house_no">@lang('House No') <span class="required">*</span></label>
        <input type="text"
               class="form-control input-solid"
               id="house_no"
               {{--  placeholder="(@lang('Religion'))"  --}}
               name="house_no"
               {{--  value="{{ $data->last_name }}" --}}
               >
    </div>
</div>
</div>
<div class="row">
<div class="col-sm-6">

    <div class="form-group">
        <label for="apartment_no">@lang('Apartment No') <span class="required">*</span></label>
        <input type="text"
               class="form-control input-solid"
               id="apartment_no"
               {{--  placeholder="(@lang('Religion'))"  --}}
               name="apartment_no"
               {{--  value="{{ $data->last_name }}" --}}
               >
    </div>
</div>
<div class="col-sm-6">

    <div class="form-group">
        <label for="property_no">@lang('Property No') <span class="required">*</span></label>
        <input type="text"
               class="form-control input-solid"
               id="property_no"
               {{--  placeholder="(@lang('Religion'))"  --}}
               name="property_no"
               {{--  value="{{ $data->last_name }}" --}}
               >
    </div>
</div>
</div>
</div>
<div class="col-sm-6 ">
<div class="map"></div>
</div>
</div>
</div>
</div>
<div class="row border-wrap">


<div class="col-md-3">
<div class="form-group">
<label for="block_no">@lang('Block No') <span class="required">*</span></label>
<input type="text"
       class="form-control input-solid"
       id="block_no"
       {{--  placeholder="(@lang('City'))"  --}}
       name="block_no"
       {{--  value="{{ $data->first_name }}"--}}
       >
</div>
</div>
<div class="col-md-3">
<div class="form-group">
<label for="paracel">@lang('Paracel') <span class="required">*</span></label>
<input type="text"
       class="form-control input-solid"
       id="paracel"
       {{--  placeholder="(@lang('Religion'))"  --}}
       name="paracel"
       {{--  value="{{ $data->last_name }}" --}}
       >
</div>
</div>

<div class="col-md-3">
<div class="form-group">
<label for="volume">@lang('Volume') <span class="required">*</span></label>
<input type="text"
       class="form-control input-solid"
       id="volume"
       {{--  placeholder="(@lang('Country'))"  --}}
       name="volume"
       {{--  value="{{ $data->phone }}"--}}
       >
</div>
</div>
<div class="col-md-3">
<div class="form-group">
<label for="folio">@lang('Folio') <span class="required">*</span></label>
<input type="text"
       class="form-control input-solid"
       id="folio"
       placeholder="(@lang('Email'))"
       name="folio">
       {{--  value="{{ $data->email }}"
       >  --}}
</div>
</div>

@if(isset($options))
@foreach($options as $option)
@if(strcmp($option->name,"Is there a caveat on the property title")==0)
<div class="col-md-3 mt-2">
<div class="form-group">
<label for="email">@lang('Is there a caveat on the property title') <span class="required">*</span></label>
    <div class="mb-4">
        @foreach($option->option as $op)
        @if($option->multiselect_integer==1)
        <div class="custom-control custom-radio">
            <input type="radio"  id={{'caveatRadio_'.$op->id}} name="caveat_property_title[]" value="{{$op->id}}"
                class="custom-control-input">
            <label class="custom-control-label" for={{'caveatRadio_'.$op->id}}>{{$op->name}}</label>
        </div>
        @else
        <div class="custom-control custom-radio">
            <input type="radio"  id={{'caveat_property_title_'.$op->id}} name="caveat_property_title[]" value="{{$op->id}}"
                class="custom-control-input">
            <label class="custom-control-label" for={{'caveat_property_title_'.$op->id}}>{{$op->name}}</label>
        </div>
        @endif
    @endforeach
    </div>
</div>
</div>
@endif

@if(strcmp($option->name,"Property Right Appraised")==0)
<div class="col-md-3 mt-2">
    <div class="form-group">
    <label for="email">@lang('Property Right Appraised') <span class="required">*</span></label>
        <div class="mb-4">
                @foreach($option->option as $op)
                @if($option->multiselect_integer==1)
                    <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id={{'Property_right_appraised_'.$op->id}}  value="{{$op->id}}" name="property_appraised[]" >
                    <label class="custom-control-label" for={{'Property_right_appraised_'.$op->id}}>{{$op->name}}</label>
                    </div>
                    @else
                    <div class="custom-control custom-radio">
                    <input type="radio"  id={{'Property_right_appraised_'.$op->id}} name="property_appraised[]" value="{{$op->id}}"
                        class="custom-control-input">
                    <label class="custom-control-label" for={{'Property_right_appraised_'.$op->id}}>{{$op->name}}</label>
                    </div>
                @endif
                @endforeach
        </div>
    </div>
</div>
@endif

@if(strcmp($option->name,"This Appraisal Report Represents the market Value")==0)
<div class="col-md-3 mt-2">
    <div class="form-group">
        <label for="email">@lang('This Appraisal Report Represents the market Value') <span class="required">*</span></label>
        <div class="mb-4">
                @foreach($option->option as $op)
                @if($option->multiselect_integer==1)
                    <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id={{'market_value_'.$op->id}}  value="{{$op->id}}" name="market_value[]" >
                    <label class="custom-control-label" for={{'market_value_'.$op->id}}>{{$op->name}}</label>
                    </div>
                    @else
                    <div class="custom-control custom-radio">
                    <input type="radio"  id={{'market_value_'.$op->id}} name="market_value[]" value="{{$op->id}}"
                        class="custom-control-input">
                    <label class="custom-control-label" for={{'market_value_'.$op->id}}>{{$op->name}}</label>
                    </div>
                @endif
                @endforeach
        </div>
    </div>
</div>
@endif



@if(strcmp($option->name,"Is the Subject A Fractional Interest. Physical Segment or Partial Holding? (If Yes, Comments Required)")==0)
<div class="col-md-3 mt-2">
<div class="form-group">
<label for="email">@lang('Is the Subject A Fractional Interest. Physical Segment or Partial Holding? (If Yes, Comments Required)') <span class="required">*</span></label>
    <div class="mb-4">
            @foreach($option->option as $op)
            @if($option->multiselect_integer==1)
                <div class="custom-control custom-radio">
                    <input type="radio"  id={{'fractionalInterestRadio_'.$op->id}} name="fractionalInterestRadio[]" value="{{$op->id}}"
                        class="custom-control-input">
                    <label class="custom-control-label" for={{'fractionalInterestRadio_'.$op->id}}>{{$op->name}}</label>
                </div>
                @else
                    <div class="custom-control custom-radio">
                    <input type="radio"  id={{'fractionalInterestRadio_'.$op->id}} name="fractionalInterestRadio[]" value="{{$op->id}}"
                        class="custom-control-input">
                    <label class="custom-control-label" for={{'fractionalInterestRadio_'.$op->id}}>{{$op->name}}</label>
                    </div>
                @endif
            @endforeach
    </div>
</div>
</div>
@endif






@if(strcmp($option->name,"Purpose of Appraisal")==0)
<div class="col-md-3 mt-2">
<div class="form-group">
<label for="email">@lang('Purpose of Appraisal') <span class="required">*</span></label>
    <div class="mb-4">
            @foreach($option->option as $op)
            @if($option->multiselect_integer==1)
            <div class="custom-control custom-checkbox">
                <input type="checkbox" class="custom-control-input"  id={{'purpose_appraisal_'.$op->id}}  value="{{$op->id}}" name="purpose_appraisal[]">
                <label class="custom-control-label" for={{'purpose_appraisal_'.$op->id}}>{{$op->name}}</label>
            </div>
            @else
            <div class="custom-control custom-radio">
            <input type="radio"  id={{'purpose_appraisal_'.$op->id}} name="purpose_appraisal[]" value="{{$op->id}}"
                class="custom-control-input">
            <label class="custom-control-label" for={{'purpose_appraisal_'.$op->id}}>{{$op->name}}</label>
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
        name="purpose_appraisal_remarks">
    {{--  {{ $data->remarks }}  --}}
</textarea>
</div>
</div>
@endif
@endforeach
@endif






@if(strcmp($option->name,"Intended use of Appraisal")==0)
<div class="col-md-3 mt-2">
<div class="form-group">
<label for="email">@lang('Intended use of Appraisal') <span class="required">*</span></label>
    <div class="mb-4">
            @foreach($option->option as $op)
            @if($option->multiselect_integer==1)
            <div class="custom-control custom-checkbox">
                <input type="checkbox" class="custom-control-input"  id={{'intendeduse_appraisal_'.$op->id}}  value="{{$op->id}}" name="intendeduse_appraisal[]">
                <label class="custom-control-label" for={{'intendeduse_appraisal_'.$op->id}}>{{$op->name}}</label>
            </div>
            @else
            <div class="custom-control custom-radio">
            <input type="radio"  id={{'intendeduse_appraisal_'.$op->id}} name="intendeduse_appraisal[]" value="{{$op->id}}"
                class="custom-control-input">
            <label class="custom-control-label" for={{'intendeduse_appraisal_'.$op->id}}>{{$op->name}}</label>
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
        name="intendeduse_appraisal_remarks">
    {{--  {{ $data->remarks }}  --}}
</textarea>
</div>
</div>
@endif
@endforeach
@endif




@if(strcmp($option->name,"Requested By")==0)
<div class="col-md-3 mt-2">
<div class="form-group">
<label for="email">@lang('Intended use of Appraisal') <span class="required">*</span></label>
    <div class="mb-4">
            @foreach($option->option as $op)
            @if($option->multiselect_integer==1)
            <div class="custom-control custom-checkbox">
                <input type="checkbox" class="custom-control-input"  id={{'requested_by_'.$op->id}}  value="{{$op->id}}" name="requested_by[]">
                <label class="custom-control-label" for={{'requested_by_'.$op->id}}>{{$op->name}}</label>
            </div>
            @else
            <div class="custom-control custom-radio">
            <input type="radio"  id={{'requested_by_'.$op->id}} name="requested_by[]" value="{{$op->id}}"
                class="custom-control-input">
            <label class="custom-control-label" for={{'requested_by_'.$op->id}}>{{$op->name}}</label>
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
        name="requested_by_remarks">
    {{--  {{ $data->remarks }}  --}}
</textarea>
</div>
</div>
@endif
@endforeach
@endif


@if(strcmp($option->name,"Highest And Best User of Subject Property")==0)
<div class="col-md-3 mt-2">
<div class="form-group">
<label for="email">@lang('Highest And Best User of Subject Property') <span class="required">*</span></label>
    <div class="mb-4">
            @foreach($option->option as $op)
            @if($option->multiselect_integer==1)
            <div class="custom-control custom-checkbox">
                <input type="checkbox" class="custom-control-input"  id={{'subject_property_'.$op->id}}  value="{{$op->id}}" name="subject_property[]">
                <label class="custom-control-label" for={{'subject_property_'.$op->id}}>{{$op->name}}</label>
            </div>
            @else
            <div class="custom-control custom-radio">
            <input type="radio"  id={{'subject_property_'.$op->id}} name="subject_property[]" value="{{$op->id}}"
                class="custom-control-input">
            <label class="custom-control-label" for={{'subject_property_'.$op->id}}>{{$op->name}}</label>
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
        name="subject_property_remarks">
    {{--  {{ $data->remarks }}  --}}
</textarea>
</div>
</div>
@endif
@endforeach
@endif




{{--  end for and if  --}}
@endforeach
@endif







<div class="col-md-3">
<div class="form-group">
<label for="email">@lang('Existing Use') <span class="required">*</span></label>
<select class="custom-select" required name="existing_use"id="existing_use">
    <option value="0" >Choose...</option>
    <option value="1">Pending</option>
    <option value="2">Completed</option>
    <option value="3" selected="selected">Single Family Residental</option>
</select>
</div>
</div>
<div class="col-md-3">
<div class="form-group">
<label for="email">@lang('Occupied By') <span class="required">*</span></label>
<select class="custom-select" required  name="occupied_by"id="occupied_by">
    <option value="0" >Choose...</option>
    <option value="1">Pending</option>
    <option value="2">Completed</option>
    <option value="3" selected="selected">Vacant</option>
</select>
</div>
</div>

<div class="col-md-12">
<div class="form-group">
<label for="email">@lang('Comment on Property Details') <span class="required">*</span></label>
<textarea
        class="form-control input-solid"
        id="remarks"
        name="comment_property_details">
    {{--  {{ $data->remarks }}  --}}
</textarea>
</div>
</div>


</div>
<div class="row m-4">
    <div class="col-sm-12 text-right">
        <button type="button" class="btn badge-add" onclick="valuationProperty()">
            Save
        </button>
    </div>
</div>

</form>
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
  function valuationProperty(){
        var data ={
           "_token": "{{ csrf_token() }}",
           id :$("input[name=property_id]").val(),
           legal_description :$("input[name=legal_description]").val(),
           title_reference :$("input[name=title_reference]").val(),
           country :$("input[name=country]").val(),
           region :$("input[name=region]").val(),
           Parish :$("input[name=state]").val(),
           city_municipality :$("input[name=city_municipality]").val(),
           district :document.getElementById('district').value,
           latitude :$("input[name=latitude]").val(),
           longitude :$("input[name=longitude]").val(),
           cadastral_no :$("input[name=cadastral_no]").val(),
           house_no :$("input[name=house_no]").val(),
           apartment_no :$("input[name=apartment_no]").val(),
           property_no :$("input[name=property_no]").val(),
           block_no :$("input[name=block_no]").val(),
           folio :$("input[name=folio]").val(),
           volume :$("input[name=volume]").val(),
           parcel :$("input[name=paracel]").val(),
           caveat_property_title :getMulticheckbox("caveat_property_title[]"),
           property_appraised :getMulticheckbox("property_appraised[]"),
           market_value :getMulticheckbox("market_value[]"),
           fractionalInterestRadio :getMulticheckbox("fractionalInterestRadio[]"),
           existing_use :document.getElementById('existing_use').value,
           occupied_by :document.getElementById('occupied_by').value,
           comment_property_details :$("textarea[name=comment_property_details]").val(),
           purpose_appraisal :getMulticheckbox("purpose_appraisal[]"),
           purpose_appraisal_remarks :$("textarea[name=purpose_appraisal_remarks]").val(),
           intendeduse_appraisal :getMulticheckbox("intendeduse_appraisal[]"),
           occupiedintendeduse_appraisal_remarks_by :$("textarea[name=intendeduse_appraisal_remarks]").val(),
           requested_by :getMulticheckbox("requested_by[]"),
           requested_by_remarks :$("textarea[name=requested_by_remarks]").val(),
           subject_property :getMulticheckbox("subject_property[]"),
           subject_property_remarks :$("textarea[name=subject_property_remarks]").val(),
         }
       debugger
       event.preventDefault();
       $.ajax({
         url: "/valuations/save-valuationProperty",
         type:"POST",
         data:data,
         success:function(response){
           console.log(response);
         },
        });
       }
</script>
