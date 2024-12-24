@section('css')
	<style>
		body {
			font-size: 9px;
		}

		.table {
			width: 100%;
			border: 1px solid #ccc;
			border-collapse: collapse;
		}

		.table th,
		td {
			padding: 5px;
			text-align: left;
			border: 1px solid #ccc;
		}

		.light-heading th {
			background-color: #eeeeee
		}

		.green-heading th {
			background-color: #4CAF50;
			color: white;
		}

		.text-center {
			text-align: center;
		}

		.table-striped tr:nth-child(even) {
			background-color: #f2f2f2;
		}

		.text-danger {
			color: #a94442;
		}

		.text-success {
			color: #3c763d;
		}

		.comma-separated {
			white-space: nowrap;
			overflow: hidden;
			text-overflow: ellipsis;
		}

		a {
			text-decoration: none;
		}
	</style>
@endsection

<h3 class="text-center">{{ Session::get('business.name') }}</h3>
<h3 class="text-center">{{ trans_choice('accounting::general.sub_account', 1) }}</h3>

<table id="data-table" class="table table-striped table-condensed table-hover">
	<thead>
	<tr>
		<th>{{ trans_choice('accounting::lang.name', 1) }}</th>
		<th>{{ trans_choice('accounting::general.parent_account', 1) }}</th>
		<th>{{ trans_choice('accounting::general.gl_code', 2) }}</th>
		<th>{{ trans_choice('accounting::general.accounting_code', 1) }}</th>
		<th>{{ trans_choice('accounting::lang.active', 1) }}</th>
		<th>{{ trans_choice('accounting::general.business_entities', 1) }}</th>
		<th>{{ trans_choice('accounting::general.business_sites', 1) }}</th>
		<th>{{ trans_choice('accounting::general.departments', 1) }}</th>
	</tr>
	</thead>
	<tbody>
	@foreach($data as $key)
		<tr>
			<td>
				<span>{{ $key->name }}</span>
			</td>
			<td>
				<span>{{ optional($key->coa)->name }}</span>
			</td>
			<td>
				<span>{{ $key->gl_code }}</span>
			</td>
			<td>
				<span>{{ $key->accounting_code }}</span>
			</td>
			<td>
				@if($key->is_active == 1)
					<span class="label label-success">{{ trans_choice('accounting::lang.yes', 1) }}</span>
				@else
					<span class="label label-danger">{{ trans_choice('accounting::lang.no', 1) }}</span>
				@endif
			</td>
			<td class="comma-separated">
				{{ $key->coaHasLocations->pluck('businessLocation.location_id')->unique()->implode(', ') }}
			</td>
			<td class="comma-separated">
				{{ $key->coaHasLocations->map(function($location) {
                    return $location->businessLocationSite ?
                        "({$location->businessLocation->location_id}) {$location->businessLocationSite->alias} - {$location->businessLocationSite->name}" :
                        null;
                })->filter()->unique()->implode(', ') }}
			</td>
			<td class="comma-separated">
				{{ $key->coaSubDepartments->pluck('name')->implode(', ') }}
			</td>
		</tr>
	@endforeach
	</tbody>
</table>