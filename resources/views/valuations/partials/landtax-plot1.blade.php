<div class="card card-right mt-4">
    <div class="card-body body-pad ">

<div class="row border-wrap" id="land_tax">

    <div class="col-md-12">
        <h4 class="mb-4 mt-4 fnt-wt-600">
            @lang('Land Tax Plot 1 (Legacy)')

         </h4>
        </div>
</div>

<div class="row border-wrap">
    {{--  <div class="col-md-12">  --}}
    <div class="col-md-3">
        <div class="form-group">
            <label for="financial_year">@lang('Financial Year') <span class="required">*</span></label>
            <input type="text"
                   class="form-control input-solid"
                   id="financial_year"
                   {{--  placeholder="(@lang('Sl No'))"  --}}
                   name="financial_year"
                   value="{{ $client ? $client->slno : '' }}">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="site_value">@lang('Site Value') <span class="required">*</span></label>
            <input type="text"
                   class="form-control input-solid"
                   id="site_value"
                   {{--  placeholder="(@lang('18-05-2020'))"  --}}
                   name="site_value"
                   value="{{ $client ? $client->date : '' }}">

        </div>
    </div>

    <div class="col-md-3">
        <div class="form-group">
            <label for="improved_value">@lang('Improved Value') <span class="required">*</span></label>
            <input type="text"
                   class="form-control input-solid"
                   id="improved_value"
                   {{--  placeholder="(@lang('Source'))"  --}}
                   name="improved_value"
                   {{--  value="{{ $data->phone }}"--}}
                   >
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="implied_bidg_value">@lang('Implied Bidg Value') <span class="required">*</span></label>
            <input type="text"
                   class="form-control input-solid"
                   id="implied_bidg_value"
                   {{--  placeholder="(@lang('Sl No'))"  --}}
                   name="implied_bidg_value"
                   value="{{ $client ? $client->slno : '' }}">
        </div>
    </div>

    <div class="col-md-3">
        <div class="form-group">
            <label for="annual_land_tax">@lang('Annual Land Tax') <span class="required">*</span></label>
            <input type="text"
                   class="form-control input-solid"
                   id="annual_land_tax"
                   {{--  placeholder="(@lang('Source'))"  --}}
                   name="annual_land_tax"
                   {{--  value="{{ $data->phone }}"--}}
                   >
        </div>
    </div>

    <div class="col-md-12">
        <div class="form-group">
            <label for="comment_on_land">@lang('Comment On Land') <span class="required">*</span></label>
            <textarea
                    class="form-control input-solid"
                    id="comment_on_land"
                    name="comment_on_land">
                {{--  {{ $data->remarks }}  --}}
            </textarea>
        </div>
    </div>

    </div>

    <div class="row m-4">
        <div class="col-sm-12 text-right">
            <button type="submit" class="btn badge-add">
                Save and Go
            </button>
        </div>
    </div>
</div>
</div>
