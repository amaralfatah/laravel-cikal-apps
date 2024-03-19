<div class="row">
    <div class="">
        @component('components.widget', ['class' => 'box-solid', 'title'=> 'Student Grade'])
            <div class="row">
                <div class="col-md-12">
                    @slot('tool')
                        <div class="box-tools">
                            <button type="button" class="btn btn-block btn-primary btn-modal"
                                    data-href="{{action([\Modules\EnrollmentManagements\Http\Controllers\SettingsController::class, 'create'])}}"
                                    data-container=".student-grade-create-modal">
                                <i class="fa fa-plus"></i> @lang( 'messages.add' )</button>
                        </div>
                    @endslot

                </div>
            </div>
            {{--			@can('tax_rate.view')--}}
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="student-grade-table">
                    <thead>
                    <tr>
                        <th>@lang( 'name' )</th>
                        <th>@lang( 'action' )</th>
                    </tr>
                    </thead>
                </table>
            </div>
            {{--			@endcan--}}
        @endcomponent
    </div>
</div>