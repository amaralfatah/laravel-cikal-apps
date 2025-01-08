<div class="row">
    <div class="">
        @component('components.widget', ['class' => 'box-solid', 'title'=> 'Monitoring table'])
            <div class="row">
                <div class="col-md-12">
                    @slot('tool')
                        <div class="box-tools">
{{--                            <button type="button" class="btn btn-block btn-primary btn-modal"--}}
{{--                                    data-href="{{action([\Modules\EnrollmentManagements\Http\Controllers\SettingsController::class, 'create'])}}"--}}
{{--                                    data-container=".student-grade-create-modal">--}}
{{--                                <i class="fa fa-plus"></i> @lang( 'messages.add' )</button>--}}
                        </div>
                    @endslot

                </div>
            </div>
            {{--			@can('tax_rate.view')--}}
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="monitoring-table" style="width:100%; white-space: nowrap;" >
                    <thead>
                    <tr style="background-color: #c9daf6">
                        <th rowspan="2" class="text-center">No</th>
                        <th rowspan="2" class="text-center">Reg. ID</th>
                        <th rowspan="2" class="text-center">Student Name</th>
                        <th rowspan="2" class="text-center">AO website Progress</th>
                        <th rowspan="2" class="text-center">1st Enrolment TA</th>
                        <th rowspan="2" class="text-center">Level</th>
                        <th rowspan="2" class="text-center">Package</th>

                        <th colspan="2" class="text-center"> Status </th>
                        <th colspan="2" class="text-center"> CTM Discount </th>
                        <th colspan="2" class="text-center"> MKT Discount 1 </th>
                        <th colspan="2" class="text-center"> MKT Discount 2 </th>
                        <th colspan="2" class="text-center"> BD Discount </th>
                        <th colspan="2" class="text-center"> Special Discount </th>

                        <th rowspan="2" class="text-center"> Total Discount </th>
                        <th rowspan="2" class="text-center"> Enrollment Fee </th>
                        <th rowspan="2" class="text-center"> Total be paid</th>
                    </tr>
                    <tr>
                        <th class="text-center" style="background-color: #c9daf6">Student/New</th>
                        <th class="text-center" style="background-color: #cccccc">PIC</th>
                        <th class="text-center" style="background-color: #c9daf6">Option</th>
                        <th class="text-center" style="background-color: #cccccc">Amount</th>
                        <th class="text-center" style="background-color: #c9daf6">Option</th>
                        <th class="text-center" style="background-color: #cccccc">Amount</th>
                        <th class="text-center" style="background-color: #c9daf6">Option</th>
                        <th class="text-center" style="background-color: #cccccc">Amount</th>
                        <th class="text-center" style="background-color: #c9daf6">Option</th>
                        <th class="text-center" style="background-color: #cccccc">Amount</th>
                        <th class="text-center" style="background-color: #c9daf6">Option</th>
                        <th class="text-center" style="background-color: #cccccc">Amount</th>
                    </tr>
                    </thead>
                </table>
            </div>
            {{--			@endcan--}}
        @endcomponent
    </div>
</div>