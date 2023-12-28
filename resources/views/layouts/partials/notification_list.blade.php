{{-- <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="display:flex;justify-content: flex-end">
	<span aria-hidden="true">&times;</span>
  </button>   --}}
	@if(!empty($notifications_data))
	@foreach($notifications_data as $notification_data)
		<li class="@if(empty($notification_data['read_at'])) unread @endif notification-li">
			<a href="{{$notification_data['link'] ?? '#'}}"
			   @if(isset($notification_data['show_popup'])) class="show-notification-in-popup" @endif >
				<i class="notif-icon {{$notification_data['icon_class'] ?? ''}}"></i>
				<span class="notif-info">{!! $notification_data['msg'] ?? '' !!}</span>
				<span class="time">{{$notification_data['created_at']}}</span>
			</a>
		</li>
	@endforeach
@else
	<li class="text-center no-notification notification-li">
		@lang('lang_v1.no_notifications_found')
	</li>
@endif

@section('javascript')
<script type="text/javascript">

	var closeButton = document.querySelector('.close');

// Tambahkan event listener untuk mengatur properti setelah diklik
closeButton.addEventListener('click', function() {
  closeButton.style.display = 'none'; // agar tombol tidak muncul lagi setelah diklik
});
</script>

@endsection