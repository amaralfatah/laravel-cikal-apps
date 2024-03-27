<!-- Modal -->
<div class="modal-dialog" role="document">
    <div class="modal-content">
        <div class="modal-header">
            <h4 class="modal-title">
                Create budget plan
            </h4>

            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>

        @php
            $dataTableConfig = [
                            'processing' => true,
//                                        'serverSide'=> true,
                            'searching' => false,
                            'paging'=> false,
                            'info'=> false,
                            'ajax' => '/budget/plans',
                            "order"=> [],// disable sort table
                            'columnDefs'=> [

                                [
                                    // disable sort table
                                    'targets'=> 'no-sort',
                                    'orderable'=> false,
                                    'searchable'=> false,
                                ],

                            ],
                            'columns'=> [
                                [ 'data'=> 'name', 'name'=> 'name', 'className'=> "width-static"],
//                                            [ 'data'=> 'amount', 'name'=> 'amount', "className" => "text-right display-on-view"],
//                                            [ 'data'=> 'used_amount', 'name'=> 'used_amount', "className" => "text-right display-on-view"],
//                                            [ 'data'=> 'balance', 'name'=> 'balance', "className" => "text-right display-on-view" ],
                                [ 'data'=> 'period', 'name'=> 'input', "className"=> "display-on-create "],
                            ],
                            // disable sort table
                            "aoColumnDefs"=> [
                                [ "bSortable"=> false, "aTargets"=> [  0 ] ],
                                [ "bSearchable"=> false, "aTargets"=> [ 0 ] ]
                            ]
                        ];

            function getDataTableSetting( $isExist, $dataTableConfig, $url=null){
                if($url){
                    $dataTableConfig['ajax'] =$url;
                }
                return $dataTableConfig;
            }

            function getTableHeader($isExist){
                $header = [
                            ['name' => 'Period', 'class' => ''],
                            ['name' => 'amount', 'class' => 'display-on-view']
                           ];
                return $header;
            }

            function getUrl($range, $chart_of_account_id, $business_units_id, $business_entities_id, $business_sites_id, $financial_year){
                            return '/budget/plans?report_range='.$range
                                        ."&chart_of_account_id=" . $chart_of_account_id
                                        ."&business_units_id=" . $business_units_id
                                        ."&business_entities_id=" . $business_entities_id
                                        ."&business_sites_id=" . $business_sites_id
                                        ."&financial_year=" . $financial_year;
                        }
        @endphp

        {!! Form::open(['url' => action([Modules\Budgeting\Http\Controllers\BudgetingController::class, 'createPlan']), 'method' => 'post', 'id' => 'budget_create' ]) !!}
        @csrf
            <input type="hidden" id="report_range" name="report_range" value="monthly">
            <input type="hidden" id="business_units_id" name="business_units_id" value="{{$business_units_id??''}}">
            <input type="hidden" id="business_entities_id" name="business_entities_id" value="{{$business_entities_id??''}}">
            <input type="hidden" id="business_sites_id" name="business_sites_id" value="{{$business_sites_id??''}}">
            <input type="hidden" id="financial_year" name="financial_year" value="{{$financial_year??''}}">
            <input type="hidden" id="chart_of_account_id" name="chart_of_account_id" value="{{$chart_of_account_id??''}}">

            <div class="modal-body">
                <div class="mb-2">
                    {{ Form::tabNav('first_name', [
                            ['name' => 'Monthly' , 'id' => 'monthly'],
                            ['name' => 'Yearly' , 'id' => 'yearly'],
                            ['name' => 'Quarter', 'id' => 'quarterly'],
                            ['name' => 'Semester', 'id' => 'semester'],
                           ])
                     }}
                </div>
                <hr>

                <div class="tab-item-detail ">
                    <div class="width-100" id="modal-monthly">
                        <div>
                            {!!
                            form::tableBudgetPlan('modal_monthly',
                                getTableHeader(false),
                                getDataTableSetting(false, $dataTableConfig, getUrl('monthly', $chart_of_account_id, $business_units_id, $business_entities_id, $business_sites_id, $financial_year)),
                                ['title' => 'Budget Plan Monthly','report_range' => 'monthly']
                            );
                        !!}
                        </div>
                    </div>
                </div>

                <div class="tab-item-detail hidden">
                    <div class="width-100" id="modal-yearly">
                        <div>
                            {!!
                            form::tableBudgetPlan('modal_yearly',
                                getTableHeader( false),
                                getDataTableSetting(false,$dataTableConfig, getUrl('yearly', $chart_of_account_id, $business_units_id, $business_entities_id, $business_sites_id, $financial_year)),
                                ['title' => 'Budget Plan Yearly','report_range' => 'yearly']
                            );
                        !!}
                        </div>
                    </div>
                </div>

                <div class="tab-item-detail hidden">
                    <div class="row" id="modal-quarter">
                        <div>
                            {!!
                            form::tableBudgetPlan('modal_quarter',
                                getTableHeader(false),
                                getDataTableSetting(false, $dataTableConfig, getUrl('quarterly', $chart_of_account_id, $business_units_id, $business_entities_id, $business_sites_id, $financial_year)),
                                ['title' => 'Budget Plan Quarterly']
                            );
                        !!}
                        </div>
                    </div>
                </div>

                <div class="tab-item-detail hidden">
                    <div class="row" id="modal-semester">
                        <div>
                            {!!
                                                form::tableBudgetPlan('modal_semester',
                                                    getTableHeader( false),
                                                    getDataTableSetting( false,$dataTableConfig, getUrl('semester', $chart_of_account_id, $business_units_id, $business_entities_id, $business_sites_id, $financial_year)),
                                                    ['title' => 'Budget Plan Semester']
                                                );
                                            !!}
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save changes</button>
            </div>

        {!! Form::close() !!}

    </div>
</div>

<script>
    $(document).ready(function() {
            $('form#budget_create').submit(function(e) {
                e.preventDefault();
                var form = $(this);
                var data = form.serialize();

                $.ajax({
                    method: 'POST',
                    url: $(this).attr('action'),
                    dataType: 'json',
                    data: data,
                    beforeSend: function(xhr) {
                        __disable_submit_button(form.find('button[type="submit"]'));
                    },
                    success: function(result) {
                        if (result.success == true) {
                            $('#create_budget_plan').modal('hide');
                            toastr.success(result.msg);
                            const filteredArray = tableConfig.filter((element, index) => index < 4)
                            reloadTable(filteredArray);
                            checkApprove();
                            console.log(tableConfig, filteredArray)
                        } else {
                            toastr.error(result.msg);
                           form.find('button[type="submit"]').attr('disabled', false);

                        }
                    },
                });
            });

        function checkApprove() {
            const year = $('#financial_year').val();
            const business_units_id = $('select#business_units_id').val();
            const business_entities_id = $('select#business_entities_id').val();
            const business_sites_id = $('select#business_sites_id').val();
            const coa = $('select#coa').val();
            const tableName = $(this).closest('tr').data('table-name');
            const period = $(this).closest('tr').data('period');

            var url = '/budget/plans?check_approval=' + true
                    + '&chart_of_account_id=' + coa
                    + '&modal=' + true
                    + '&type=' + 'edit'
                    + '&period=' + period
                    + '&business_units_id=' + business_units_id
                    + '&business_entities_id=' + business_entities_id
                    + '&business_sites_id=' + business_sites_id
                    + '&financial_year=' + year;
            $.ajax({
                method: 'GET',
                url: url,
                dataType: 'json',
                success: function(result) {
                    console.log(result);

                    if (result.data ? result.data['is_need_approve'] : false) {

                        console.log('manan 1', result.data['is_need_approve']);
                        $('#submit-selection').attr('disabled', true);
                        $('#submit-selection').css('background-color', 'red');
                        $('#approve-selection').css('display', 'block');
                        $('#create-selection').css('display', 'none');
                        $('#submit-selection span').html('waiting for approve');
                    } else {
                        console.log('manan 2');
                        $('#submit-selection span').html('Update budget plan');
                        $('#approve-selection').css('display', 'none');
                        $('#create-selection').css('display', 'block');
                        $('#submit-selection').css('background-color', '#fea431');
                        $('#submit-selection').attr('disabled', false);
                    }


                },
            });
        }
    });

</script>
