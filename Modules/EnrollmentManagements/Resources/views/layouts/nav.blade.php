<nav class="navbar navbar-in-content">
	<div class="container-fluid">
		<!-- Brand and toggle get grouped for better mobile display -->
		<div class="navbar-header">
			<button type="button" class="navbar-toggle collapsed" data-toggle="collapse"
			        data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
				<span class="sr-only">Toggle navigation</span>
				<span class="icon-bar"></span>
				<span class="icon-bar"></span>
				<span class="icon-bar"></span>
			</button>
			<a href="{{ action([\Modules\EnrollmentManagements\Http\Controllers\DashboardController::class, 'index']) }}">
				{{ __('enrollment') }}</a>
		</div>

		<!-- Collect the nav links, forms, and other content for toggling -->
		<div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
			<ul class="nav navbar-nav">
				@if (auth()->user()->can('enrollment.view_dashboard'))
					<li @if (request()->segment(1) == 'enrollment' && request()->segment(2) == 'requests') class="active" @endif>
						<a
								href="{{ action([\Modules\EnrollmentManagements\Http\Controllers\DashboardController::class, 'index']) }}">{{ __('Dashboard') }}</a>
					</li>
				@endif
			</ul>

			{{--<ul class="nav navbar-nav">
				@if (auth()->user()->can('enrollment.master_data'))
					<li @if (request()->segment(1) == 'master') class="active" @endif><a
								href="{{ action([\Modules\EnrollmentManagements\Http\Controllers\MasterDataController::class, 'index']) }}">{{ __('Master Data') }}</a>
					</li>
				@endif
			</ul>--}}

			<ul class="nav navbar-nav">
				@if (auth()->user()->can('enrollment.monitoring'))
					<li @if (request()->segment(1) == 'monitoring') class="active" @endif><a
								href="{{ action([\Modules\EnrollmentManagements\Http\Controllers\MonitoringController::class, 'index']) }}">{{ __('Monitoring') }}</a>
					</li>
				@endif
			</ul>

			<ul class="nav navbar-nav">
				@if (auth()->user()->can('enrollment.create_import'))
					<li @if (request()->segment(1) == 'import') class="active" @endif><a
								href="{{ action([\Modules\EnrollmentManagements\Http\Controllers\ImportController::class, 'index']) }}">{{ __('Import AO') }}</a>
					</li>
				@endif
			</ul>


			<ul class="nav navbar-nav">
				@if (auth()->user()->can('enrollment.create_import_invoice'))
					<li @if (request()->segment(1) == 'import-invoice') class="active" @endif><a
								href="{{ action([\Modules\EnrollmentManagements\Http\Controllers\ImportController::class, 'invoice']) }}">{{ __('Import Invoice') }}</a>
					</li>
				@endif
			</ul>

			<ul class="nav navbar-nav">
				@if (auth()->user()->can('enrollment.coa'))
					<li @if (request()->segment(1) == 'coa') class="active" @endif><a href="{{ action([\Modules\EnrollmentManagements\Http\Controllers\EnrollmentCoaController::class, 'index']) }}">{{ __('Chart of Account Mapping') }}</a>
					</li>
				@endif
			</ul>

			<ul class="nav navbar-nav">
				@if (auth()->user()->can('enrollment.settings'))
					<li @if (request()->segment(1) == 'settings') class="active" @endif><a
								href="{{ action([\Modules\EnrollmentManagements\Http\Controllers\SettingsController::class, 'index']) }}">{{ __('Settings') }}</a>
					</li>
				@endif
			</ul>

		</div>
	</div>
</nav>