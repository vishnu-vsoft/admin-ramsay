<div class="card card-right mt-4">
    <div class="card-body body-pad ">

<div class="row border-wrap" id="income">

    <div class="col-md-12">
        <h4 class="mb-4 mt-4 fnt-wt-600">
            @lang('Income')

         </h4>
        </div>
</div>

<div class="row border-wrap">
    {{--  <div class="col-md-12">  --}}
    <div class="col-md-3">
        <div class="form-group">
            <label for="montly_rent_income">@lang('Montly Rent') <span class="required">*</span></label>
            <input type="text"
                   class="form-control input-solid"
                   id="montly_rent_income"
                   {{--  placeholder="(@lang('Sl No'))"  --}}
                   name="montly_rent_income"
                   value="{{ $client ? $client->slno : '' }}">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="gross_annual_income">@lang('Gross Annual') <span class="required">*</span></label>
            <input type="text"
                   class="form-control input-solid"
                   id="gross_annual_income"
                   {{--  placeholder="(@lang('18-05-2020'))"  --}}
                   name="gross_annual_income"
                   value="{{ $client ? $client->date : '' }}">

        </div>
    </div>

    <div class="col-md-3">
        <div class="form-group">
            <label for="less_vacancy_allowance_income">@lang('Less Vacancy Allowance') <span class="required">*</span></label>
            <input type="text"
                   class="form-control input-solid"
                   id="less_vacancy_allowance_income"
                   {{--  placeholder="(@lang('Source'))"  --}}
                   name="less_vacancy_allowance_income"
                   {{--  value="{{ $data->phone }}"--}}
                   >
        </div>
    </div>
    <div class="col-md-12">
        <div class="col-md-3 pl-0">
        <div class="form-group">
            <label for="effective_gross_income" class="imp-label">@lang('Effective Gross') </label>
            <input type="text"
                   class="form-control input-solid bdr-color"
                   id="effective_gross_income"
                   {{--  placeholder="(@lang('Sl No'))"  --}}
                   name="effective_gross_income"
                   value="{{ $client ? $client->slno : '' }}">
        </div>
    </div>
    </div>

    <div class="col-md-3">
        <div class="form-group">
            <label for="insurance_income">@lang('Insurance') <span class="required">*</span></label>
            <input type="text"
                   class="form-control input-solid"
                   id="insurance_income"
                   {{--  placeholder="(@lang('Source'))"  --}}
                   name="insurance_income"
                   {{--  value="{{ $data->phone }}"--}}
                   >
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="utilities_income">@lang('Utilities') <span class="required">*</span></label>
            <input type="text"
                   class="form-control input-solid"
                   id="utilities_income"
                   {{--  placeholder="(@lang('Sl No'))"  --}}
                   name="utilities_income"
                   value="{{ $client ? $client->slno : '' }}">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="maintenance_income">@lang('Maintenance') <span class="required">*</span></label>
            <input type="text"
                   class="form-control input-solid"
                   id="maintenance_income"
                   {{--  placeholder="(@lang('18-05-2020'))"  --}}
                   name="maintenance_income"
                   value="{{ $client ? $client->date : '' }}">

        </div>
    </div>

    <div class="col-md-3">
        <div class="form-group">
            <label for="facility_management_income">@lang('Facility Management') <span class="required">*</span></label>
            <input type="text"
                   class="form-control input-solid"
                   id="facility_management_income"
                   {{--  placeholder="(@lang('Source'))"  --}}
                   name="facility_management_income"
                   {{--  value="{{ $data->phone }}"--}}
                   >
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="total_annual_land_tax_income">@lang('Total Annual Land Tax') <span class="required">*</span></label>
            <input type="text"
                   class="form-control input-solid"
                   id="total_annual_land_tax_income"
                   {{--  placeholder="(@lang('Sl No'))"  --}}
                   name="total_annual_land_tax_income"
                   value="{{ $client ? $client->slno : '' }}">
        </div>
    </div>

    <div class="col-md-3">
        <div class="form-group">
            <label for="replacement_reserve_income">@lang('Replacement Reserve') <span class="required">*</span></label>
            <input type="text"
                   class="form-control input-solid"
                   id="replacement_reserve_income"
                   {{--  placeholder="(@lang('Source'))"  --}}
                   name="replacement_reserve_income"
                   {{--  value="{{ $data->phone }}"--}}
                   >
        </div>
    </div>
    <div class="col-md-12">
    <div class="col-md-3 pl-0">
        <div class="form-group">
            <label for="total_expenses_income" class="imp-label">@lang('Total Expenses') </label>
            <input type="text"
                   class="form-control input-solid bdr-color"
                   id="total_expenses_income"
                   {{--  placeholder="(@lang('18-05-2020'))"  --}}
                   name="total_expenses_income"
                   value="{{ $client ? $client->date : '' }}">

        </div>
    </div>
    </div>

    <div class="col-md-12">
        <div class="col-md-3 pl-0">
            <div class="form-group">
                <label for="net_before_depreciation_income" class="imp-label">@lang('Net Before Depreciation') </label>
                <input type="text"
                       class="form-control input-solid bdr-color"
                       id="net_before_depreciation_income"
                       {{--  placeholder="(@lang('18-05-2020'))"  --}}
                       name="net_before_depreciation_income"
                       value="{{ $client ? $client->date : '' }}">

            </div>
        </div>
        </div>
        <div class="col-md-12">
            <div class="col-md-3 pl-0">
                <div class="form-group">
                    <label for="capitalization_rate_income" >@lang('Capitalization Rate') <span class="required">*</span></label>
                    <input type="text"
                           class="form-control input-solid "
                           id="capitalization_rate_income"
                           {{--  placeholder="(@lang('18-05-2020'))"  --}}
                           name="capitalization_rate_income"
                           value="{{ $client ? $client->date : '' }}">

                </div>
            </div>
            </div>
            <div class="col-md-12">
                <div class="col-md-3 pl-0">
                    <div class="form-group">
                        <label for="capitalization_value_income" class="imp-label">@lang('Capitalization Value') </label>
                        <input type="text"
                               class="form-control input-solid bdr-color"
                               id="capitalization_value_income"
                               {{--  placeholder="(@lang('18-05-2020'))"  --}}
                               name="capitalization_value_income"
                               value="{{ $client ? $client->date : '' }}">

                    </div>
                </div>
                </div>
    <div class="col-md-12">
        <div class="form-group">
            <label for="comment_on_income">@lang('Comment On Income Approach') <span class="required">*</span></label>
            <textarea
                    class="form-control input-solid"
                    id="comment_on_income"
                    name="comment_on_income">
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
