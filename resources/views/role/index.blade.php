@extends('layouts.app')

@section('page-title', __('Roles'))
@section('page-heading', __('Roles'))

@section('breadcrumbs')
    <li class="breadcrumb-item active">
        @lang('Roles')
    </li>
@stop

@section('content')

    <div class="row">
        <div class="col-md-6">
            <h1>Roles</h1>
        </div>
        <div class="col-md-6">
            <a href="{{ route('roles.create') }}" class="btn btn-primary btn-rounded float-right">
                <i class="fas simple-icon-plus mr-2"></i>
                @lang('Add Role')
            </a>
        </div>
        <div class="col-md-12 separator mb-5"></div>
    </div>

    @include('partials.messages')

    <div class="card">
        <div class="card-body">


            <div class="table-responsive" id="users-table-wrapper">
                <table class="table table-striped table-borderless">
                    <thead>
                    <tr>
                        <th class="min-width-100">@lang('Name')</th>
                        <th class="min-width-150">@lang('Display Name')</th>
                        <th class="min-width-150">@lang('# of users with this role')</th>
                        <th class="text-center">@lang('Action')</th>
                    </tr>
                    </thead>
                    <tbody>
                        @if (count($roles))
                            @foreach ($roles as $role)
                                <tr>
                                    <td>{{ $role->name }}</td>
                                    <td>{{ $role->display_name }}</td>
                                    <td>{{ $role->users_count }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('roles.edit', $role) }}" class="btn btn-icon"
                                           title="@lang('Edit Role')">
                                            <i class="fas simple-icon-note"></i>
                                        </a>
                                        @if ($role->removable)
                                            <a href="{{ route('roles.destroy', $role) }}" class="btn btn-icon"
                                               title="@lang('Delete Role')"
                                               data-method="DELETE"
                                               data-confirm-title="@lang('Please Confirm')"
                                               data-confirm-text="@lang('Are you sure that you want to delete this role?')"
                                               data-confirm-delete="@lang('Yes, delete it!')">
                                                <i class="fas simple-icon-trash"></i>
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="4"><em>@lang('No records found.')</em></td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@stop
