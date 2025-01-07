@extends('layouts.app')
@section('title', __('user.users'))

@section('content')

    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>@lang('user.users')
            <small>@lang('user.manage_users')</small>
        </h1>
        {{-- <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Level</a></li>
            <li class="active">Here</li>
        </ol> --}}
    </section>

    <!-- Main content -->
    <section class="content" style="margin-top: 24px;">
        <div class="row">
            <div class="col-md-12">
                <div class="card-box">
                    <div class="card-box-header">
                        <div style="display: flex; align-items: center; justify-content: space-between">
                            <h3 class="card-box-title" style="margin: 0; color: #000000;">{{ __('user.all_users') }}</h3>
                            <div style="display: flex; align-items: center;">
                                <a class="btn btn-block btn-primary"
                                    href="{{ action([\App\Http\Controllers\ManageUserController::class, 'create']) }}">
                                    <i class="fa fa-plus"></i> @lang('messages.add')</a>
                            </div>
                        </div>
                    </div>
                    @can('user.view')
                        <div class="card-box-body">
                            <table class="table table-bordered table-striped" id="users_table" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th>@lang('business.username')</th>
                                        <th>@lang('user.name')</th>
                                        <th>@lang('user.role')</th>
                                        <th>@lang('business.email')</th>
                                        <th>@lang('messages.action')</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    @endcan
                </div>
            </div>
        </div>
    </section>
    <!-- /.content -->

    <div class="modal fade user_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel">
    </div>
@endsection

@section('javascript')
    <script type="text/javascript">
        //Roles table
        $(document).ready(function() {
            let users_table = $('#users_table').DataTable({
                processing: true,
                serverSide: true,
                scrollX: true,
                width: '100%',
                ajax: '/users',
                columnDefs: [{
                    "targets": [4],
                    "orderable": false,
                    "searchable": false
                }],
                "columns": [{
                        "data": "username"
                    },
                    {
                        "data": "full_name"
                    },
                    {
                        "data": "role"
                    },
                    {
                        "data": "email"
                    },
                    {
                        "data": "action"
                    }
                ]
            });

            $(document).on('click', 'button.delete_user_button', function() {
                swal({
                    title: LANG.sure,
                    text: LANG.confirm_delete_user,
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                }).then((willDelete) => {
                    if (willDelete) {
                        let href = $(this).data('href');
                        let data = $(this).serialize();
                        $.ajax({
                            method: "DELETE",
                            url: href,
                            dataType: "json",
                            data: data,
                            success: function(result) {
                                if (result.success == true) {
                                    toastr.success(result.msg);
                                    users_table.ajax.reload();
                                } else {
                                    toastr.error(result.msg);
                                }
                            }
                        });
                    }
                });
            });

        });
    </script>
@endsection
