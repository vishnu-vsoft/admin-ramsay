@extends('layouts.app')

@section('page-title', __('Property Management' ))
@section('page-heading', __('Users'))

@section('breadcrumbs')
    <li class="breadcrumb-item active">
        @lang('Users')
    </li>
@stop


<style>
    /*.table input{*/
        /*border: none;*/
    /*}*/
    .table td, .table th {
        font-size: 13px;
        padding: .5rem;
        vertical-align: top;
        border-top: 1px solid #dee2e6;
    }
    .table input{
        border: none;
    }
</style>
@section('content')

    <div class="row">
        <div class="col-md-10">
            <h1>{{$data->name}} -#{{$data->id}} </h1>
            <span class="badge badge-lg " style="vertical-align: super;font-size: 12px">{{$data->location}}</span>
        </div>
        <div class="col-md-12 mb-2">
            <a href="{{ route('properties.list') }}" class="btn btn-primary btn-rounded float-right">
                <i class="simple-icon-arrow-left"></i>
                @lang('Back')
            </a>
            <a href="{{ route('properties.download.account-statement',['id' => $data->id]) }}" class="btn btn-info btn-square float-right" style="margin-right: 10px">
                <i class="fas iconsminds-equalizer mr-2"></i>
                @lang('Export To PDF')
            </a>


        </div>

    </div>
    <div class="col-md-12 separator mb-5"></div>


    @include('partials.messages')
    <div class="card mb-4">

        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="form-row">
                        <table class="table table-borderless table-striped">
                            <thead>
                            <tr>
                                <th>Select</th>
                                <th class="text-center max-width-700">Date</th>
                                <th class="text-center min-width-150">Type</th>
                                <th class=" text-center min-width-100">Account</th>
                                <th class="text-center min-width-80">Notes</th>
                                <th class=" min-width-80">Debit</th>
                                <th class=" min-width-150">Credit</th>
                                <th class="  min-width-80">Balance</th>
                                <th class="text-center min-width-150">Negative Balance (indicator)</th>
                                <th class="text-center min-width-150">Action</th>
                            </tr>
                            </thead>
                            <tbody>

                            @if(isset($transactions))
                                @foreach($transactions as $transaction)
                                    {!! Form::open(['route' => 'properties.records.update', 'method'=>'POST','id' => '']) !!}
                                    <tr>
                                        <td class="text-center"><input type="checkbox" name="comparable[]" class="subject-lis" disabled value="{{$transaction->credit - $transaction->debit}}" ></td>
                                        <td class="text-center"><input type="text" class="datepicker" name="date" data-date-format='yyyy-mm-dd' value="{{$transaction->date}}"> </td>
                                        <td class="text-center">{{$transaction->related->name}}</td>
                                        <td class="text-center"><input type="text" name="account" value="{{$transaction->account}}"></td>
                                        <td class="text-center"><input type="text" name="notes" value="{{$transaction->notes}}"> </td>
                                        <td class=""><input type="text" name="debit" value="{{@number_format($transaction->debit)}}"></td>
                                        <td class=""><input type="text" name="credit" value="{{@number_format($transaction->credit)}}"></td>
                                        <td class=""><input type="text"  name="balance" value="{{$transaction->credit - $transaction->debit}}"><input type="hidden"  name="id" value="{{$transaction->id}}"></td>

                                        <td class="text-center">
                                      @if($transaction->debit==$transaction->credit)
                                           <label>BALANCED</label>
                                        @else
                                            <label>UNBALANCED</label>
                                          @endif
                                        </td>
                                        <td class=""><button type="submit" class="btn btn-success btn-xs mb-2" data-toggle="popover" data-placement="top" data-content="">Edit & Save</button>
                                         <a href="/properties/property/management/delete/{{$transaction->id}}" class="btn btn-icon" title="Delete User" data-method="DELETE" data-confirm-title="Please Confirm" data-confirm-text="You are about to delete this record. Are you sure?"  data-confirm-delete="Yes!"><i class="fas simple-icon-trash"></i></a></td>
                                    </tr>
                                    {!! Form::close() !!}
                                    @endforeach
                                <tr>
                                    <td colspan="5"><b>TOTAL</b></td>
                                    <td><b>{{@number_format($transactions_debit)}}</b></td>
                                    <td><b>{{@number_format($transactions_credit)}}</b></td>
                                    <td><b>({{@number_format($transactions_balance)}})</b></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                              @endif

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <div class="card">

        {!! Form::open(['route' => 'property-mangament.store', 'method'=>'POST','id' => '']) !!}

        <div class="card-body">
            <h5>Create/Edit Entry</h5>
            <hr>
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="username">@lang('Type') <span class="required">*</span></label>
                       <select class="form-control" id="type" name="type" required>
                           <option value="">----------</option>
                           @if(isset($transfer_types))
                               @foreach($transfer_types as $transfer_type)
                                   <option value="{{$transfer_type->id}}">{{$transfer_type->name}}({{$transfer_type->type}})</option>
                                   @endforeach
                               @endif
                       </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="username">@lang('Account') <span class="required">*</span></label>
                        <input type="text"
                               class="form-control input-solid"
                               id="account"
                               placeholder="@lang('Account')"
                               name="account"
                               value="" required>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="phone">@lang('Amount') <span class="required">*</span></label>
                        <input type="text"
                               class="form-control input-solid"
                               id="amount"
                               placeholder="@lang('Amount')"
                               name="amount"
                               value="" required>
                        <input type="hidden" id="identify_relation_by" name="identify_relation_by">
                        <input type="hidden" id="formula" name="formula">
                        <input type="hidden" id="value">
                        <input type="hidden" id="value_type">
                        <input type="hidden" id="relates_to">
                        <input type="hidden" id="amount_relates">
                        <input type="hidden" id="manual_amount_relates">
                        <input type="hidden" id="property_id" name="property_id" value="{{$data->id}}">
                        <input type="hidden" id="type_relates">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="email">@lang('Debit') <span class="required">*</span></label>
                        <input type="text"
                               class="form-control input-solid  "
                               id="debit"
                               placeholder="@lang('Debit')"
                               name="debit"
                               value=""  required>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="email">@lang('Credit') <span class="required">*</span></label>
                        <input type="text"
                               class="form-control input-solid  "
                               id="credit"
                               placeholder="@lang('Credit')"
                               name="credit"
                               value=""  required>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="email">@lang('Balance') <span class="required">*</span></label>
                        <input type="text"
                               class="form-control input-solid  "
                               id="balance"
                               placeholder="@lang('Balance')"
                               name="balance"
                               value=""  required>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="form-group">
                        <label for="email">@lang('Date') <span class="required">*</span></label>
                        <input type="text"
                               class="form-control input-solid datepicker "
                               id="date"
                               placeholder="@lang('Date')"
                               name="date"
                               value="" data-date-format='yyyy-mm-dd' required>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="remarks">@lang('Notes')</label>
                        <textarea
                                class="form-control input-solid"
                                id="notes"
                                name="notes" rows="4">
                        </textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-md-12">
            <button type="submit" class="btn btn-primary" >
               Save  <i class="iconsminds-save"></i>
            </button>
        </div>
    </div>

    {!! Form::close() !!}

@stop

@section('styles')


@stop

@section('scripts')
<script>
    $(document).on('ajaxStart', function (e) {
        $.blockUI({ message: '<p style="padding-top:15px;font-size:15px">Please wait <i class="fas iconsminds-arrow-around"></i></p>' });
    });
    $(document).on('ajaxComplete', function (e) {
        $.unblockUI();
    });
    $(".subject-lis").change(function(){
        console.log($(this).val())
        $('#manual_amount_relates').val($(this).val());
        var checkedLen=$(".subject-lis:checked").length;

        var maxLength=(checkedLen==1);
        $(".subject-lis:not(:checked)").prop('disabled',maxLength).attr('title',(maxLength ? 'Maximum 1 properties can be compared' : ''));
        console.log('checked')
        $('#find_property').prop('disabled',checkedLen<1 );

        Calculate();

    });


    function Calculate()
    {
        console.log('ff')
        var identify_relation     = $('#identify_relation_by').val();
        var formula               = $('#formula').val();
        var value                 = $('#value').val() ?  $('#value').val().replace(/[^0-9\.-]/g, '') : 0;
        var  value_type           = $('#value_type').val();
        var  amount_relates       = $('#amount_relates').val();
        var manual_amount_relates = $('#manual_amount_relates').val();
        var relates_type          = $('#type_relates').val();
        if(value_type=='autopopulate')
        {
            if(identify_relation=='last_created')
            {

                if(formula=='sum_of')
                {
                    console.log('3')
                    var amount=0;
                    if(!isNaN(parseFloat(amount_relates)))
                    {
                        if(!isNaN(parseFloat(value)))
                        {

                            var amount = parseFloat(amount_relates) + parseFloat(value)
                            console.log(amount)
                            $('#amount').val(amount);
                            if(relates_type=='credit')
                            {
                                $('#credit').val(amount);
                                $('#debit').val(0);
                                $('#balance').val(amount);
                            }else
                            {
                                $('#debit').val(amount);
                                $('#balance').val(-amount);
                                $('#credit').val(0);
                            }
                        }
                    }

                }
                if(formula=='percentage')
                {
                    console.log('3')
                    var amount=0;
                    if(!isNaN(parseFloat(amount_relates)))
                    {
                        if(!isNaN(parseFloat(value)))
                        {

                            var amount = parseFloat(amount_relates) / parseFloat(value)
                            console.log(amount)
                            $('#amount').val(amount) ;
                            if(relates_type=='credit')
                            {
                                $('#credit').val(amount);
                                $('#debit').val(0);
                                $('#balance').val(amount);
                            }else
                            {
                                $('#debit').val(amount);
                                $('#balance').val(-amount);
                                $('#credit').val(0);
                            }
                        }

                    }

                }
            }
            if(identify_relation=='manual_selection')
            {
                $('.subject-lis').removeAttr("disabled");
                alert('choose from the list')
                if(formula=='sum_of')
                {
                    console.log('3')
                    var amount=0;
                    if(!isNaN(parseFloat(manual_amount_relates)))
                    {
                        if(!isNaN(parseFloat(value)))
                        {

                            var amount = parseFloat(manual_amount_relates) + parseFloat(value)
                            console.log(amount)
                            $('#amount').val(amount) ;
                            if(relates_type=='credit')
                            {
                                $('#credit').val(amount);
                                $('#debit').val(0);
                                $('#balance').val(amount);

                            }else
                            {
                                $('#debit').val(amount);
                                $('#balance').val(-amount);
                                $('#credit').val(0);
                            }
                        }
                    }

                }
                if(formula=='percentage')
                {
                    console.log('3')
                    var amount=0;
                    if(!isNaN(parseFloat(manual_amount_relates)))
                    {
                        if(!isNaN(parseFloat(value)))
                        {

                            var amount = parseFloat(manual_amount_relates) / parseFloat(value)
                            console.log(amount)
                            $('#amount').val(amount) ;
                            if(relates_type=='credit')
                            {
                                $('#credit').val(amount);
                                $('#debit').val(0);
                                $('#balance').val(amount);
                            }else
                            {
                                $('#debit').val(amount);
                                $('#balance').val(-amount);
                                $('#credit').val(0);
                            }
                        }
                    }

                }
            }
        }
    }
    $('#type').change(function(e){
        //$('.subject-lis').attr('disabled');
        $('input[type=checkbox]').prop('checked',false);
        $(".subject-lis").attr( "disabled", "disabled" );



        //$('.subject-lis').removeAttr("disabled");

        e.preventDefault();
        var type = $(this).val();
        if(type != '')
        {
            $.ajax({
                url:"/properties/getTransactionType",
                type:"POST",
                dataType: 'json',
                cache: false,
                data:{type:type},
                success:function(json)
                {
                    if (json['success'])
                    {

                        $('#identify_relation_by').val(json['data']['identify_relation_by']);
                        $('#formula').val(json['data']['formula']);
                        $('#value').val(json['data']['value']);
                        $('#value_type').val(json['data']['value_type']);
                        $('#relates_to').val(json['data']['relates']['name']);
                        $('#amount_relates').val(json['data']['relates']['balance']);
                        $('#type_relates').val(json['data']['type']);
                        Calculate();
                    }

                }
            });
        }

    });
    </script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.blockUI/2.70/jquery.blockUI.js"></script>
@stop
