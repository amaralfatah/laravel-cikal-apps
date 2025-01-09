<nav class="navbar navbar-in-content">

	<div class="container-fluid">

		<!-- Mobile view -->
		<div class="navbar-header">
			<button type="button" class="navbar-toggle collapsed" data-toggle="collapse"
					data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
				<span class="sr-only">Toggle navigation</span>
				<span class="icon-bar"></span>
				<span class="icon-bar"></span>
				<span class="icon-bar"></span>
			</button>
			<a href="{{action([\App\Http\Controllers\TaxRateController::class, 'index'])}}">{{ __('Tax System') }}</a>
		</div>

		<!-- Menu list -->
		<div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">

			<ul class="nav navbar-nav">
				<li @if (request()->segment(1) == 'tax-rates' && request()->segment(2) == null) class="active" @endif>
					<a href="{{action([\App\Http\Controllers\TaxRateController::class, 'index'])}}" class="nav_bar_item">
						@lang('Dashboard')
					</a>
				</li>
			</ul>

			<ul class="nav navbar-nav">
				<li @if (request()->segment(1) == 'tax-rates' && request()->segment(2) == 'report') class="active" @endif>
					<a href="{{action([\App\Http\Controllers\TaxRateController::class, 'reportTax'])}}" class="nav_bar_item">
						{{ __('Tax Report') }}
					</a>
				</li>
			</ul>

			<ul class="nav navbar-nav">
				<li @if (request()->segment(1) == 'tax-rates' && request()->segment(2) == 'setting') class="active" @endif>
					<a href="{{action([\App\Http\Controllers\TaxRateController::class, 'setting'])}}" class="nav_bar_item">
						{{ __('Settings') }}
					</a>
				</li>
			</ul>

		</div>
	</div>
</nav>
