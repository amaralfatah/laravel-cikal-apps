<div class="row">
    @component('components.widget', ['class' => 'box-solid', 'title'=> 'Student Grade'])
        @slot('tool')
            <div class="box-tools">
                <button type="button" class="btn btn-block btn-primary btn-modal"
                        data-href="{{action([\Modules\EnrollmentManagements\Http\Controllers\SettingsController::class, 'create'])}}"
                        data-container=".student-grade-create-modal">
                    <i class="fa fa-plus me-2"></i>
                    <span>@lang('messages.add')</span>
                </button>
            </div>
        @endslot

        <div class="table-responsive">
            <table class="table table-bordered table-striped w-100" id="student-grade-table">
                <thead>
                <tr>
                    <th class="align-middle">@lang('name')</th>
                    <th class="align-middle" style="width: 120px;">@lang('action')</th>
                </tr>
                </thead>
            </table>
        </div>
    @endcomponent
</div>