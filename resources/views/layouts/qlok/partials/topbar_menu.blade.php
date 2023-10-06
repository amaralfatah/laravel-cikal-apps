@inject('request', 'Illuminate\Http\Request')
<!-- Top Bar Start -->
        <!-- Top Bar Start -->
        <div class="topbar">
            <!-- Navbar -->
            <nav class="navbar-custom" id="navbar-custom">
                <ul class="list-unstyled topbar-nav float-end mb-0">
	                @can('profit_loss_report.view')
		                <button type="button" id="view_todays_profit" title="{{ __('home.todays_profit') }}"
		                        data-toggle="tooltip" data-bs-placement="bottom"
		                        class="btn btn-outline-warning btn-round btn-sm">
			                <strong><i class="ti ti-report-money"></i></strong>
		                </button>
	                @endcan
	                &nbsp;
	                @if(in_array('pos_sale', $enabled_modules))
		                @can('sell.create')
			                <a href="{{action([\App\Http\Controllers\SellPosController::class, 'create'])}}"
			                   title="@lang('sale.pos_sale')" data-toggle="tooltip" data-bs-placement="bottom"
			                   class="btn btn-outline-warning btn-round btn-sm">
				                <strong><i class="ti ti-window"></i> &nbsp; @lang('sale.pos_sale')</strong>
			                </a>
		                @endcan
	                @endif
	                &nbsp;
	                <div>
		                <span class="d-none d-md-block fw-semibold font-12">{{ @format_date('now') }}</span>
	                </div>
	                {{-- <li class="dropdown">
						 <a class="nav-link dropdown-toggle arrow-none nav-icon" data-bs-toggle="dropdown" href="#" role="button"
						 aria-haspopup="false" aria-expanded="false">
						 <img src="{{ asset('qlok/images/flags/russia_flag.jpg') }}" alt="" class="thumb-xxs rounded-circle">
					 </a>
						 <div class="dropdown-menu">
							 <a class="dropdown-item" href="#"><img src="{{ asset('qlok/images/flags/italy_flag.jpg') }}" alt="" height="15" class="me-2">English</a>
						 </div>
					 </li>--}}<!--end topbar-language-->

	                @include('layouts.qlok.partials.notification')

                    <li class="dropdown">
                        <a class="nav-link dropdown-toggle nav-user" data-bs-toggle="dropdown" href="#" role="button"
                            aria-haspopup="false" aria-expanded="false">
                            <div class="d-flex align-items-center">
	                            @php
		                            $profile_photo = auth()->user()->media;
									$name = auth()->user()->first_name.' '.auth()->user()->last_name;
	                            @endphp
	                            @if(!empty($profile_photo))
		                            <img src="{{$profile_photo->display_url}}" class="rounded-circle thumb-sm"
		                                 alt="User Image"
		                                 onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name={{$name}}&background=FBA618&color=fff&size=128';">
	                            @else
		                            <img class="rounded-circle thumb-sm" alt='profile'
		                                 src="https://ui-avatars.com/api/?name={{$name}}&background=FBA618&color=fff">
	                            @endif
	                            &nbsp;
	                            &nbsp;
                                 <div>
                                    <span class="d-none d-md-block fw-semibold font-12">{{ Auth::User()->first_name }} {{ Auth::User()->last_name }} <i
                                            class="mdi mdi-chevron-down"></i></span>
                                </div>
                            </div>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
	                        <a class="dropdown-item"
	                           href="{{ action([\App\Http\Controllers\UserController::class, 'getProfile']) }}"><i
				                        class="ti ti-user font-16 me-1 align-text-bottom"></i> @lang('lang_v1.profile')
	                        </a>
	                        {{-- <a class="dropdown-item" href="#"><i class="ti ti-settings font-16 me-1 align-text-bottom"></i> Settings</a>--}}
                            <div class="dropdown-divider mb-0"></div>
	                        <a class="dropdown-item"
	                           href="{{ action([\App\Http\Controllers\Auth\LoginController::class, 'logout']) }}"><i
				                        class="ti ti-power font-16 me-1 align-text-bottom"></i> @lang('lang_v1.sign_out')
	                        </a>
                        </div>
                    </li><!--end topbar-profile-->
	                {{--<li class="notification-list">
						<a class="nav-link arrow-none nav-icon offcanvas-btn" href="#" data-bs-toggle="offcanvas" data-bs-target="#Appearance" role="button" aria-controls="Rightbar">
							<i class="ti ti-settings ti-spin"></i>
						</a>
					</li>--}}
                </ul><!--end topbar-nav-->

                <ul class="list-unstyled topbar-nav mb-0">
                    <li>
                        <button class="nav-link button-menu-mobile nav-icon" id="togglemenu">
                            <i class="ti ti-menu-2"></i>
                        </button>
                    </li>
                    <li class="hide-phone app-search">

                    </li>
                </ul>
            </nav>
        </div>