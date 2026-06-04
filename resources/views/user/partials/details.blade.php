<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label for="first_name">@lang('Role')<span class="required">*</span> </label>
            {!! Form::select('role_id', $roles, $edit ? $user->role->id : '',
                ['class' => 'form-control input-solid', 'id' => 'role_id', $profile ? 'disabled' : '']) !!}
        </div>
        <div class="form-group">
            <label for="status">@lang('Status')<span class="required">*</span></label>
            {!! Form::select('status', $statuses, $edit ? $user->status : '',
                ['class' => 'form-control input-solid', 'id' => 'status', $profile ? 'disabled' : '']) !!}
        </div>
        <div class="form-group">
            <label for="first_name">@lang('First Name')</label>
            <input type="text" class="form-control input-solid" id="first_name"
                   name="first_name" placeholder="@lang('First Name')" value="{{ $edit ? $user->first_name : '' }}">
        </div>
        <div class="form-group">
            <label for="last_name">@lang('Last Name')</label>
            <input type="text" class="form-control input-solid" id="last_name"
                   name="last_name" placeholder="@lang('Last Name')" value="{{ $edit ? $user->last_name : '' }}">
        </div>
        <div class="col-md-12 personal">
            <div class="form-group" style="width: 100%">
                <label for="company_name">@lang('Company Name') <span class="required">*</span></label>
                <br>
                <select class="custom-select" name="company_id" id="company_id" class="form-control input-solid">
                    <option value='0'> -- Select Company --</option>
                </select>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        {{--<div class="form-group">--}}
            {{--<label for="birthday">@lang('Date of Birth')</label>--}}
            {{--<div class="form-group">--}}
                {{--<input type="text"--}}
                       {{--name="birthday"--}}
                       {{--id='birthday'--}}
                       {{--value="{{ $edit && $user->birthday ? $user->present()->birthday : '' }}"--}}
                       {{--class="form-control input-solid" />--}}
            {{--</div>--}}
        {{--</div>--}}
        <div class="form-group">
            <label for="phone">@lang('Phone')</label>
            <input type="text" class="form-control input-solid" id="phone"
                   name="phone" placeholder="@lang('Phone')" value="{{ $edit ? $user->phone : '' }}">
        </div>
        <div class="form-group">
            <label for="address">@lang('Address')</label>
            <input type="text" class="form-control input-solid" id="address"
                   name="address" placeholder="@lang('Address')" value="{{ $edit ? @$address->line1 : '' }}">
        </div>
        <div class="form-group">
            <label for="region">@lang('City') <span class="required">*</span></label>
            <input type="text"
                   class="form-control input-solid"
                   id="line2"
                   placeholder="@lang('City')"
                   name="client_region"
                   value="{{ $edit ? @$address->line2 : '' }}"
            >
        </div>

        <div class="form-group">
            <label for="address">@lang('Country')</label>
            {!! Form::select('country_id', $countries, $edit ? $user->country_id : '', ['class' => 'form-control input-solid','id' => 'client_country_id']) !!}
        </div>
        <div class="form-group" id="parish_id">
            <label for="country">@lang('Parish') <span class="required">*</span></label>
            <select class="custom-select" name="city_id" id="client_city_id" >
                <option value="">----------</option>
                @if(isset($cities))
                    @foreach($cities as $city)
                        <option value="{{$city->id}}" @if(@$address->city_id==$city->id) selected @endif>{{$city->name}}</option>
                    @endforeach
                @endif
            </select>
        </div>

    </div>

    @if ($edit)
        <div class="col-md-12 mt-2">
            <button type="submit" class="btn btn-primary" id="update-details-btn">
                <i class="fa fa-refresh"></i>
                @lang('Update Details')
            </button>
        </div>
    @endif
</div>
@section('scripts')

    {{--<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.js"></script>--}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js" integrity="sha512-2ImtlRlf2VVmiGZsjm9bEyhjGW4dU7B6TNwh/hx/iSByxNENtj3WVE6o/9Lj4TJeVXPi4bnOIMXFIJJAeufa0A==" crossorigin="anonymous"></script>
    <script defer
            src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAHUdAPQxPuUCVtf47siqKkruTavMu8mT4&libraries=places">

    </script>
    <script src="/js/jquery.geocomplete.js"></script>
    <script type="text/javascript">

        // CSRF Token
        $(document).ready(function(){
            var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');

            $( "#client_refer_id" ).select2({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                ajax: {
                    url: "/crm/search",
                    type: "GET",
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        return {
                            _token: CSRF_TOKEN,
                            q: params.term // search term
                        };
                    },
                    processResults: function (response) {
                        return {
                            results: response
                        };
                    },
                    cache: true
                }

            });
            $( "#company_id").select2({
                ajax: {
                    url: "/crm/company/search/",
                    type: "GET",
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        return {
                            _token: CSRF_TOKEN,
                            q: params.term // search term
                        };
                    },
                    processResults: function (response) {
                        return {
                            results: response
                        };
                    },
                    cache: true
                }

            });

        });
        $('#client_country_id').on('change', function() {
            var client_country_id                 = $('#client_country_id option:selected').html();
           // console.log(client_country_id)
            if($.trim(client_country_id)=='Barbados')
            {
                $("#parish_id").show();
            }
            else
            {
                $("#parish_id").hide();
            }

        });
    </script>
@stop
