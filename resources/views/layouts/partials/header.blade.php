@inject('request', 'Illuminate\Http\Request')
<!-- Main Header -->
<header class="main-header no-print">
    <a href="{{ route('home') }}" class="logo">
        <div class="logo-div">
            <img src="{{ asset('img/icons/default.png') }}" alt='Cikal logo' class='qlok-logo'>
            <span class="logo-lg">{{ Session::get('business.name') }}</span>
        </div>
    </a>

    <!-- Header Navbar -->
    <nav class="navbar navbar-static-top" role="navigation">
        <!-- Sidebar toggle button-->
        <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
            &#9776;
            <span class="sr-only">Toggle navigation</span>
        </a>


        <div class="qlok-header">
            <div class="qlok-left">
                @if (Module::has('Superadmin'))
                    <div class="qlok-submenu-left">

                        @includeIf('superadmin::layouts.partials.active_subscription')
                    </div>
                @endif

                @if (!empty(session('previous_user_id')) && !empty(session('previous_username')))
                    <div class="qlok-submenu-left">
                        <a href="{{ route('sign-in-as-user', session('previous_user_id')) }}"
                            class="btn btn-qlok btn-danger"><i class="fas fa-undo"></i> @lang('lang_v1.back_to_username', ['username' => session('previous_username')])
                        </a>
                    </div>
                @endif

                <div class="qlok-submenu-left dropdown user user-menu">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <!-- The user image in the navbar-->
                        @php
                            $profile_photo = auth()->user()->media;
                        @endphp
                        @if (!empty($profile_photo))
                            <img src="{{ $profile_photo->display_url }}" class="user-image" alt="User Image"
                                onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name={{ Auth::User()->first_name }}';">
                        @else
                            <img src="https://ui-avatars.com/api/?name={{ Auth::User()->first_name }} "
                                class="user-image" alt="User Image">
                        @endif
                        <!-- hidden-xs hides the username on small devices so only the image appears. -->
                        {{-- <span class="hidden-xs">{{ Auth::User()->first_name }}</span> --}}
                    </a>
                    <ul class="dropdown-menu">
                        <!-- The user image in the menu -->
                        <li class="user-header">
                            @if (!empty(Session::get('business.logo')))
                                <img src="{{ asset('uploads/business_logos/' . Session::get('business.logo')) }}"
                                    alt="Logo">
                            @endif
                            <br>
                            <h3 class="text-center mt-10">
                                {{ Auth::User()->first_name }} {{ Auth::User()->last_name }}
                            </h3>
                        </li>
                        <!-- Menu Body -->
                        <!-- Menu Footer-->
                        <li class="user-footer">
                            <div class="pull-left">
                                <a href="{{ action([\App\Http\Controllers\UserController::class, 'getProfile']) }}"
                                    class="btn btn-default btn-flat">@lang('lang_v1.profile')</a>
                            </div>
                            <div class="pull-right">
                                <a href="{{ action([\App\Http\Controllers\Auth\LoginController::class, 'logout']) }}"
                                    class="btn btn-default btn-flat">@lang('lang_v1.sign_out')</a>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="qlok-right">
                <div class="qlok-submenu-right" style="
					display: -webkit-box;">
                    <div class="qlok-submenu-right dropdown notifications-menu" style="display: grid">
                        @php
                            $all_notifications = auth()->user()->notifications;
                            $unread_notifications = $all_notifications->where('read_at', null);
                            $total_unread = count($unread_notifications);
                        @endphp
                        <a href="#" class="dropdown-toggle load_notifications" data-toggle="dropdown"
                           id="show_unread_notifications" data-loaded="false">
                            <i class="fas fa-bell label-notification-icon" style="font-size: 1.25em"></i>
                            <span
                                    class="label label-notification-count notifications_count">@if(!empty($total_unread))
                                    {{$total_unread}}
                                @endif</span>
                        </a>
                                <ul class="dropdown-menu" style="position: unset" content="width=device-width, initial-scale=1.0">
                                    <!-- <li class="header">You have 10 unread notifications</li> -->
                                    <li class="menu-notifications"><!-- inner menu: contains the actual data -->
                                        <ul class="menu" id="notifications_list"></ul>
                                    </li>
                                    @if (count($all_notifications) > 10)
                                        <li class="footer load_more_li">
                                            <a href="#" class="load_more_notifications">@lang('lang_v1.load_more')</a>
                                        </li>
                                    @endif
                                    <input type="hidden" id="notification_page" value="1">
        
                                </ul>
                       


                    </div>

                    @can('profit_loss_report.view')
                        <button type="button" id="view_todays_profit" title="{{ __('home.todays_profit') }}"
                            data-toggle="tooltip" data-placement="bottom" class="btn btn-qlok">
                            <strong><i class="fas fa-trophy fa-lg"></i></strong>
                        </button>
                    @endcan
                    @if (Module::has('Essentials'))
                        @includeIf('essentials::layouts.partials.header_part')
                    @endif

                    <button id="header_shortcut_dropdown" type="button" class="btn btn-qlok dropdown-toggle"
                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-plus-circle fa-lg"></i>
                    </button>
                    <ul class="dropdown-menu">
                        @if (Module::has('Essentials'))
                            <li><a href="#" class="btn-modal"
                                    data-href="{{ action([\Modules\Essentials\Http\Controllers\ToDoController::class, 'create']) }}"
                                    data-container="#task_modal">
                                    <i class="fas fa-clipboard-check" aria-hidden="true"></i> @lang('essentials::lang.add_to_do')</a>
                            </li>
                        @endif
                    </ul>

                    @if (Module::has('Repair'))
                        @includeIf('repair::layouts.partials.header')
                    @endif

                    @if ($request->segment(1) == 'pos')
                        @can('view_cash_register')
                            <button type="button" id="register_details" title="{{ __('cash_register.register_details') }}"
                                data-toggle="tooltip" data-placement="bottom" class="btn btn-qlok btn-modal"
                                data-container=".register_details_modal"
                                data-href="{{ action([\App\Http\Controllers\CashRegisterController::class, 'getRegisterDetails']) }}">
                                <strong><i class="fa fa-comment-dollar fa-lg" aria-hidden="true"></i></strong>
                            </button>
                        @endcan
                        @can('close_cash_register')
                            <button type="button" id="close_register" title="{{ __('cash_register.close_register') }}"
                                data-toggle="tooltip" data-placement="bottom" class="btn btn-danger btn-modal"
                                data-container=".close_register_modal"
                                data-href="{{ action([\App\Http\Controllers\CashRegisterController::class, 'getCloseRegister']) }}">
                                <strong><i class="fa fa-times fa-lg"></i></strong>
                            </button>
                        @endcan
                    @endif

                    @if (in_array('pos_sale', $enabled_modules))
                        @can('sell.create')
                            <a href="{{ action([\App\Http\Controllers\SellPosController::class, 'create']) }}"
                                title="@lang('sale.pos_sale')" data-toggle="tooltip" data-placement="bottom"
                                class="btn btn-qlok">
                                <strong><i class="fa fa-cash-register fa-lg"></i> </strong>
                            </a>
                        @endcan
                    @endif

                </div>
            </div>
        </div>


    </nav>
</header>


<style>
    /*.main-header .logo-div{*/
    /*    display: flex;*/
    /*    width: 230px;*/
    /*}*/
    /*.main-header .logo-div img{*/
    /*    width: 60px;*/
    /*    height: auto;*/
    /*    transform: translate(-10px,0px);*/
    /*}*/

    /*.main-header .logo-div span{*/
    /*    text-align: left;*/
    /*    width: 170px;*/
    /*    height: auto;*/
    /*}*/
    .skin-blue-light .main-header .navbar .sidebar-toggle {

        padding-left: 5px;
        padding-right: 20px;
    }
</style>
