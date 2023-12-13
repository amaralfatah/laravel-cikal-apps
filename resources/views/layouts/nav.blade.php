<section class="no-print">
	<nav class="navbar navbar-default bg-white m-4">
		<div class="container-fluid">
			<!-- Brand and toggle get grouped for better mobile display -->
			<div class="navbar-header">
				<button type="button" class="navbar-toggle collapsed" data-toggle="collapse"
				        data-target="#bs-example-navbar-collapse-1"
				        aria-expanded="false">
					<span class="sr-only">Toggle navigation</span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
				</button>
				<a class="navbar-brand" href="{{ url('tax-rates') }}">
					<i class="fas fa-receipt"></i>
					{{ __('tax_rate.tax_rates') }}
				</a>
			</div>

			<!-- Collect the nav links, forms, and other content for toggling -->
			<div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
				<ul class="nav navbar-nav">
					<li @if (request()->segment(1) == 'tax-rates' && request()->segment(2) == null) class="active" @endif>
						<a href="{{action([\App\Http\Controllers\TaxRateController::class, 'index'])}}" class="nav_bar_item">
							@lang('tax_rate.dashboard')
						</a>
					</li>
				</ul>

				<ul class="nav navbar-nav">
					<li @if (request()->segment(1) == 'tax-rates' && request()->segment(2) == 'reportTax') class="active" @endif>
						<a href="{{action([\App\Http\Controllers\TaxRateController::class, 'reportTax'])}}" class="nav_bar_item">
							@lang('tax_rate.report_tax')
						</a>
					</li>
				</ul>

				<ul class="nav navbar-nav">
					<li @if (request()->segment(1) == 'tax-rates' && request()->segment(2) == 'setting') class="active" @endif>
						<a href="{{action([\App\Http\Controllers\TaxRateController::class, 'setting'])}}" class="nav_bar_item">
							@lang('tax_rate.setting')
						</a>
					</li>
				</ul>
			</div><!-- /.navbar-collapse -->
		</div><!-- /.container-fluid -->
	</nav>
</section>
