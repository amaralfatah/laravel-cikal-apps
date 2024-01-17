<section class="no-print">
	{{-- <nav class="navbar navbar-default bg-white m-4"> --}}
		<nav class="navbar" style="margin-left:-70px">

		<div class="container-fluid" style="margin-left: 5px;margin-bottom: 20px;">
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
				{{-- <a class="navbar-brand" href="{{ url('tax-rates') }}">
					<i class="fas fa-receipt"></i>
					{{ __('tax_rate.tax_rates') }}
				</a> --}}
			</div>

			<!-- Collect the nav links, forms, and other content for toggling -->
			<div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1" style="margin-left: -5px;">
				<ul class="nav navbar-nav">
					<li @if (request()->segment(1) == 'tax-rates' && request()->segment(2) == null) class="active" @endif>
						<a href="{{action([\App\Http\Controllers\TaxRateController::class, 'index'])}}" class="nav_bar_item">
							@lang('Dashboard')
						</a>
					</li>
				</ul>

				<ul class="nav navbar-nav">
					<li @if (request()->segment(1) == 'tax-rates' && request()->segment(2) == 'advance') class="active" @endif>
						<a href="{{action([\App\Http\Controllers\TaxRateController::class, 'advance'])}}"
						   class="nav_bar_item">
							{{ __('Advance') }}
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
			</div><!-- /.navbar-collapse -->
		</div><!-- /.container-fluid -->
	</nav>
</section>

<style>
	.content-wrapper .content-header {
		padding-top: 10px; 
		margin-bottom: 0px;
	}
	th{
		font-size: 12px;
	}

	.content-header > h1 {
    margin: 0;
    text-transform: capitalize;
    font-weight: bold;
    display: flex;
    flex-direction: column;
    gap: 1rem;
    margin-bottom: 10px;
    margin-left: -17px;
    padding-left: -23px;
}
</style>