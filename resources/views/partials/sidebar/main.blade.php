@php
    $permissions =  DB::table('permissions')
   ->join('permission_role', 'permission_role.permission_id', '=', 'permissions.id')
   ->join('roles', 'roles.id', '=', 'permission_role.role_id')
   ->join('users', 'users.role_id', '=', 'roles.id')
   ->select('permissions.*')
   ->where('users.id', Auth::id())
   ->get();
//echo '<pre>';print_r($feature_options);
@endphp

<div class="menu">
        <div class="main-menu">
            <div class="scroll">
                <ul class="list-unstyled">
                    <li class="{{ (request()->is('')) ? 'active' : '' }}">
                        <a href="/">
                            <i class="iconsminds-shop-4"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    @permission('users.manage')
                    <li class="{{ (request()->is('users/*')) ? 'active' : '' }}">
                        <a href="#users">
                            <i class="simple-icon-people"></i> Users
                        </a>
                    </li>
                    @endpermission
                    @permission('properties.manage')
                    <li class="{{ (request()->is('property/*')) ? 'active' : '' }}">
                        <a href="#property">
                            <i class="iconsminds-hotel"></i> Property
                        </a>
                    </li>
                    @endpermission
                    @permission('valuations.manage')
                    <li class="{{ (request()->is('valuations/*')) ? 'active' : '' }}">
                        <a href="#valuation">
                            <i class="iconsminds-money-bag"></i> Valuation
                        </a>
                    </li>
                    @endpermission
                    <li class="{{ (request()->is('crm/*')) ? 'active' : '' }}">
                        <a href="#crm">
                            <i class="iconsminds-handshake"></i> CRM</a>
                    </li>
                    @permission('content.manage')
                    <li class="{{ (request()->is('cms/*')) ? 'active' : '' }}">
                        <a href="#cms">
                            <i class="simple-icon-equalizer"></i> Settings
                        </a>
                    </li>
                    @endpermission
                </ul>
            </div>
        </div>
        <div class="sub-menu">
            <div class="scroll">
                <ul class="list-unstyled" data-link="users">
                    @permission('users.manage')
                    <li >
                        <a href="/users">
                            <i class="simple-icon-people"></i> <span class="d-inline-block">Users</span>
                        </a>
                    </li>
                    @endpermission
                    @permission('roles.manage')
                    <li>
                        <a href="/roles">
                            <i class="simple-icon-organization"></i> <span class="d-inline-block">Roles</span>
                        </a>
                    </li>
                    @endpermission
                    @permission('permissions.manage')
                    <li>
                        <a href="/permissions">
                            <i class="simple-icon-layers"></i> <span class="d-inline-block">Permission</span>
                        </a>
                    </li>
                    @endpermission
                </ul>
                <ul class="list-unstyled" data-link="property" id="property">
                    @permission('properties.manage')
                    <li >
                        <a href="/properties">
                            <i class="iconsminds-hotel"></i> <span class="d-inline-block">Properties</span>
                        </a>
                        <a href="/properties/transfer-types">
                            <i class="simple-icon-arrow-right"></i> <span class="d-inline-block">Transfer Types</span>
                        </a>
                        @endpermission
                        @permission('purchase_requests.manage')
                        <a href="/purchase-requests">
                            <i class="simple-icon-action-undo"></i> <span class="d-inline-block">Purchase Requests</span>
                        </a>
                        @endpermission
                    </li>
                </ul>
                <ul class="list-unstyled" data-link="cms">
                    @permission('content.manage')
                    <li >
                        <a href="/cms/pages">
                            <i class="simple-icon-screen-desktop"></i> <span class="d-inline-block">Pages</span>
                        </a>
                    </li>
                    @endpermission
                    @permission('settings.general')
                    <li>
                        <a href="/settings">
                            <i class="simple-icon-settings"></i> <span class="d-inline-block">General Settings</span>
                        </a>
                    </li>
                    @endpermission
                    @permission('settings.auth')
                    <li>
                        <a href="/settings/auth">
                            <i class="simple-icon-settings"></i> <span class="d-inline-block">Auth</span>
                        </a>
                    </li>
                    @endpermission
                    @permission('content.manage')
                    <li>
                        <a href="/cms/options">
                            <i class="simple-icon-settings"></i> <span class="d-inline-block">Options</span>
                        </a>
                    </li>

                    <li>
                        <a href="/settings/statuses">
                            <i class="simple-icon-settings"></i> <span class="d-inline-block">Statuses</span>
                        </a>
                    </li>
                    @endpermission
                </ul>
                <ul class="list-unstyled" data-link="valuation">
                    @permission('valuations.manage')
                    <li class="{{ (request()->is('valuations/valuations*')) ? 'active' : '' }}">
                        <a href="{{ route('valuations') }}">
                            <i class="iconsminds-money-bag"></i><span class="d-inline-block">Valuations</span>
                        </a>
                    </li>
                    <li class="{{ (request()->is('valuations/completed*')) ? 'active' : '' }}" >
                        <a href="/valuations/completed">
                            <i class="simple-icon-check"></i> <span class="d-inline-block">Completed</span>
                        </a>
                    </li>
                    <li class="{{ (request()->is('valuations/assigned*')) ? 'active' : '' }}" >
                        <a href="/valuations/assigned">
                            <i class="simple-icon-user-following"></i> <span class="d-inline-block">Assigned</span>
                        </a>
                    </li>

                    <li class="{{ (request()->is('valuations/valuation-requests*')) ? 'active' : '' }}">
                        <a href="/valuations/valuation-requests">
                            <i class="simple-icon-action-undo"></i> <span class="d-inline-block">Requests</span>
                        </a>
                    </li>
                    @endpermission
                    @permission('comparables.manage')
                    <li class="{{ (request()->is('valuations/comparables*')) ? 'active' : '' }}">
                        <a href="/valuations/comparables">
                            <i class="simple-icon-chart"></i> <span class="d-inline-block">Comparables</span>
                        </a>
                    </li>
                    @endpermission
                </ul>
                <ul class="list-unstyled" data-link="crm">
                    @permission('contacts.manage')
                    <li class="{{ (request()->is('crm/contact*')) ? 'active' : '' }}">
                        <a href="/crm/contact-list">
                            <i class="simple-icon-people"></i> <span class="d-inline-block">Contacts</span>
                        </a>
                    </li>
                    @endpermission
                    @permission('pipeline.manage')
                    <li class="{{ (request()->is('crm/pipeline*')) ? 'active' : '' }}">
                        <a href="/crm/pipeline">
                            <i class="simple-icon-graph"></i> <span class="d-inline-block">Pipeline</span>
                        </a>
                    </li>
                    @endpermission

                </ul>

            </div>
        </div>
    </div>

