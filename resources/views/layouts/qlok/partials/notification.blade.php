@php
	$all_notifications = auth()->user()->notifications;
	$unread_notifications = $all_notifications->where('read_at', null);
	$total_unread = count($unread_notifications);
@endphp

<li class="dropdown notification-list">
	<a class="nav-link notifications_count dropdown-toggle load_notifications arrow-none nav-icon"
	   data-bs-toggle="dropdown" href="#" role="button"
	   aria-haspopup="false" aria-expanded="false" id="show_unread_notifications" data-loaded="false">
		<i class="ti ti-bell"></i>
		<span class="notifications_count">@if(!empty($total_unread))
				{{$total_unread}}
			@endif</span>
	</a>
	<div class="dropdown-menu dropdown-menu-end dropdown-lg pt-0">

		<h6 class="dropdown-item-text font-15 m-0 py-3 border-bottom d-flex justify-content-between align-items-center">
			Notifications <span class="badge bg-soft-primary badge-pill">@if(!empty($total_unread))
					{{$total_unread}}
				@endif</span>
		</h6>
		<div class="notification-menu notifications_list" data-simplebar>

		</div>
		<!-- All-->
		@if(count($all_notifications) > 10)
			<a href="javascript:void(0);" class="load_more_notifications dropdown-item text-center text-warning">
				@lang('lang_v1.load_more') <i class="fi-arrow-right"></i>
			</a>
		@endif
	</div>
</li>

<input type="hidden" id="notification_page" value="1">