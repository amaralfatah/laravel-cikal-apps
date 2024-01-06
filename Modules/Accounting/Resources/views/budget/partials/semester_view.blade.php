<div class="col-sm-12">
    <br>
    <div class="table-responsive">
        <table class="table table-bordered table-striped datatable" id="transfers_table">
            <thead>
            <tr>
                <th rowspan="2"></th>
                <th rowspan="2"></th>
                @for ($i = 1; $i <= 2; $i++)
                    <th colspan="3" class="text-center">Semester {{ $i }} {{ Request::get('year') }}</th>
                @endfor
            </tr>
            <tr>
                @for ($i = 1; $i <= 2; $i++)
                    <th class="text-center">BUDGET</th>
                    <th class="text-center">ACTUAL</th>
                    <th class="text-center">OVER BUDGET</th>
                @endfor
            </tr>
            </thead>
            <tbody>
            @foreach ($chart_of_accounts as $chart_of_account)
                <tr>
                    <td>
                        <div class="btn-group">
                            <button href="#" class="btn btn-info dropdown-toggle btn-xs" data-toggle="dropdown"
                                    aria-expanded="false">
                                    <i class="fas fa-pencil-alt"></i>
                                                                    <span></span><span class="sr-only"></span>
                            </button>
                            <div class="dropdown-menu dropdown-menu-left">
                                <a href="#" class="dropdown-item" data-toggle="modal" data-target="#editSemesterModal"
                                   chart_of_account_id="{{ $chart_of_account->id }}" @click="onClickEditBudget">
                                    <i class="fal  fa-edit"></i>{{ trans_choice('accounting::lang.edit', 1) }}
                                </a>
                            </div>
                        </div>
                    </td>
                    <td>{{ $chart_of_account->name }}</td>
                    @foreach ($chart_of_account->budgetSemester->semester as $quarter_key => $quartely_budget)
                        <td class="{{ $quarter_key }} text-center">
                            {{ ($quartely_budget == 0) ? number_format(0, 2) : number_format(floatval($quartely_budget ?? 0), 2) }}
                        </td>
                        <td class="text-center">
                            {{ $chart_of_account->amount }}
                        </td>
                        <td class="text-center">
                            @php
                                $budget = floatval($quartely_budget);
								$actual = floatval($chart_of_account->amount ?? 0);
								$over_budget = max($actual - $budget, 0);
								$percentage = ($budget > 0) ? ($over_budget / $budget) * 100 : 0;
                            @endphp
                            {{ $percentage }}%
                        </td>
                    @endforeach


                    {{--@dd($chart_of_account->budgetSemester)--}}
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@include('accounting::budget.modals.edit_semester_modal')
