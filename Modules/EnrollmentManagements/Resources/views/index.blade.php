@extends('layouts.app')

@section('title', __('enrollmentmanagements::lang.enrollment'))

@section('content')
    @include('enrollmentmanagements::layouts.nav')
    <!-- Content Header (Page header) -->
    <!-- Main content -->
    <section class="content no-print">
	    @component('components.widget', ['class' => 'box-solid', 'title' => 'Master Data Enrollment'])
            <div class="row">
                <div class="col-md-12">
                    @slot('tool')
                        <div class="box-tools">

                        </div>
                    @endslot

                </div>
            </div>
            <div class="modal fade whatsapp_add_modal" role="dialog"
                 aria-labelledby="gridSystemModalLabel">
            </div>
            <div class="modal fade whatsapp_edit_modal" role="dialog"
                 aria-labelledby="gridSystemModalLabel">
            </div>
        @endcomponent
    </section>
    <!-- /.content -->
@stop