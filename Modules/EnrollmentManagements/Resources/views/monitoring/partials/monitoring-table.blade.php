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
                        <th class="text-center">No</th>
                        <th class="text-center">Registration ID</th>
                        <th class="text-center">Academic Year</th>
                        <th class="text-center">School Location</th>
                        <th class="text-center">Alias School</th>
                        <th class="text-center">Student Name</th>
                        <th class="text-center">Grade</th>
                        <th class="text-center">Progress</th>
                    </tr>
                    </thead>
                </table>
            </div>
            {{--			@endcan--}}
        @endcomponent
    </div>
</div>