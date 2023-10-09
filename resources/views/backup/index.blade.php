@extends('layouts.qlok.app')
@section('title', __('lang_v1.backup'))
@section('content')
    <div class="page-content-tab content-custom no-print">
        <div class="container-fluid">
            <!-- Page-Title -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="page-title-box">
                        <h4 class="page-title">@lang('lang_v1.backup')</h4>
                    </div><!--end page-title-box-->
                </div><!--end col-->
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="d-flex justify-content-between mb-3">
                        <div class="align-self-center">

                        </div><!--end /div-->
                        <div class="media">
                            <div class="media-body align-self-center">
                                <a id="create-new-backup-button" href="{{ url('backup/create') }}"
                                   class="btn btn-outline-warning btn-round btn-sm"
                     style="margin-bottom:2em;"><i
                          class="fa fa-plus"></i> @lang('lang_v1.create_new_backup')
            </a>
                            </div><!--end media-body-->
                        </div><!--end media-->
                    </div><!--end /div-->
                </div>
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-body">
                            @if (count($backups))
                                <table class="table mb-0 table-centered">
                  <thead>
                  <tr>
                      <th>@lang('lang_v1.file')</th>
                      <th>@lang('lang_v1.size')</th>
                      <th>@lang('lang_v1.date')</th>
                      <th>@lang('lang_v1.age')</th>
                      <th>@lang('messages.actions')</th>
                  </tr>
                  </thead>
                    <tbody>
                    @foreach($backups as $backup)
                        <tr>
                            <td>{{ $backup['file_name'] }}</td>
                            <td>{{ humanFilesize($backup['file_size']) }}</td>
                            <td>
                                {{ Carbon::createFromTimestamp($backup['last_modified'])->toDateTimeString() }}
                            </td>
                            <td>
                                {{ Carbon::createFromTimestamp($backup['last_modified'])->diffForHumans(Carbon::now()) }}
                            </td>
                            <td>
	                            <a class="btn btn-xs btn-outline-success"
                                   href="{{action([\App\Http\Controllers\BackUpController::class, 'download'], [$backup['file_name']])}}"><i
				                            class="ti ti-cloud-download"></i> @lang('lang_v1.download')</a>
	                            <a class="btn btn-outline-danger btn-xs link_confirmation" data-button-type="delete"
	                               href="{{action([\App\Http\Controllers\BackUpController::class, 'delete'], [$backup['file_name']])}}"><i
				                            class="ti ti-trash"></i>
                                    @lang('messages.delete')</a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
              </table>
            @else
                <div class="well">
                    <h4>There are no backups</h4>
                </div>
            @endif
                            <br>
                            <strong>@lang('lang_v1.auto_backup_instruction'):</strong><br>
                            <code>{{$cron_job_command}}</code> <br>
                            <strong>@lang('lang_v1.backup_clean_command_instruction'):</strong><br>
                            <code>{{$backup_clean_cron_job_command}}</code>
                        </div><!--end card-body-->
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop