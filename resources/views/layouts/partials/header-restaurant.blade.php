@inject('request', 'Illuminate\Http\Request')
<div class="container no-print">
    <div>
        	@if(file_exists(public_path('uploads/logo.png')))
		<div class="col-xs-12">
			<img src="/uploads/logo.png" class="img-rounded" alt="Logo" width="150" style="margin-bottom: 30px;">
		</div>
	@else
    	<h1 class="text-center page-header">{{ config('app.name', 'QAZIR') }}</h1>
    @endif
    </div>
  <div class="col-md-12">
    <a href="{{ action([\App\Http\Controllers\HomeController::class, 'index'])}}" title="{{ __('lang_v1.go_back') }}" data-toggle="tooltip" data-placement="bottom" class="btn btn-qlok m-10 hidden-xs  mt-10 pull-right">
        <strong><i class="fa fa-sign-out-alt fa-lg"></i></strong>
    </a>
  </div>
</div>
