@extends('layouts.app')

@section('page-title', __('Dashboard'))
@section('page-heading', __('Dashboard'))

@section('breadcrumbs')
    <li class="breadcrumb-item active">
        @lang('Dashboard')
    </li>
@stop

@section('content')
    @include('partials.messages')

        <div class="row">
            <div class="col-12">
                <h1>Dashboard</h1>
                <div class="separator mb-5"></div>
            </div>

        </div>


        <div class="row">
            <div class="col-md-12 col-lg-12 col-xl-12">
                <div class="row">
                    <div class="col-md-4">
                        <a href="{{route('properties.list')}}">
                        <div class="card mb-4 progress-banner">
                            <div class="card-body justify-content-between d-flex flex-row align-items-center">
                                <div>
                                    <i class="simple-icon-home mr-2 text-white align-text-bottom d-inline-block"></i>
                                    <div>
                                        <p class="lead text-white re_properties">Loading...</p>
                                        <p class="text-small text-white">Properties</p>
                                    </div>
                                </div>


                            </div>
                        </div>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="{{route('purchase-requests.list')}}">
                        <div class="card mb-4 progress-banner">
                            <div class="card-body justify-content-between d-flex flex-row align-items-center">
                                <div>
                                    <i class="simple-icon-bubble mr-2 text-white align-text-bottom d-inline-block"></i>
                                    <div>
                                        <p class="lead text-white purchase_requests">Loading...</p>
                                        <p class="text-small text-white">Purchase Requests</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <div class="card mb-4 progress-banner">
                            <a href="{{route('valuations')}}"
                               class="card-body justify-content-between d-flex flex-row align-items-center">
                                <div>
                                    <i class="simple-icon-speedometer mr-2 text-white align-text-bottom d-inline-block"></i>
                                    <div>
                                        <p class="lead text-white valuations">Loading...</p>
                                        <p class="text-small text-white">Valuations</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>


@stop

@section('scripts')

    <script type="application/javascript">

        //Get Count Ajax
        function showCount(table_name) {
            $.ajax({
                url: '/get-count/' + table_name,
                timeout: 60000,
                success: function (result) {
                    $('.' + table_name).html(parseInt(result, 10) || 0);
                },
                error: function () {
                    $('.' + table_name).html('—');
                }
            });
        }

        // A $( document ).ready() block.
        $( document ).ready(function() {
            showCount("purchase_requests");
            showCount("re_properties");
            showCount("valuations");
        });

    </script>

@stop
