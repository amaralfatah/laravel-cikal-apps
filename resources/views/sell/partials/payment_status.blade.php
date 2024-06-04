@if (($type ?? false) == 'budget')
    @if (($payment_status ?? false) == \App\Enums\PaymentStatusEnum::WAITING)
        <span class="label @payment_status($payment_status)">{{ __('lang_v1.' . $payment_status) }}</span>
    @else
        @if ($withoutAction ?? false)
            <span class="label @payment_status($payment_status)">{{ __('lang_v1.' . $payment_status) }}</span>
        @else
            <a data-href="{{ action([\App\Http\Controllers\TransactionPaymentController::class, 'show'], [$id]) . ('?type=' . $type ?? null) }}"
                class="{{ $className }}" data-orig-value="{{ $payment_status }}"
                data-status-name="{{ __('lang_v1.' . $payment_status) }}">
                <span class="label @payment_status($payment_status)">{{ __('lang_v1.' . $payment_status) }}</span>
            </a>
        @endif

    @endif
@else
    @if ($withoutAction ?? false)
        <span class="label @payment_status($payment_status)">{{ __('lang_v1.' . $payment_status) }} </span>
    @else
        <a href="{{ action([\App\Http\Controllers\TransactionPaymentController::class, 'show'], [$id]) }}"
            class="view_payment_modal payment-status-label" data-orig-value="{{ $payment_status }}"
            data-status-name="{{ __('lang_v1.' . $payment_status) }}">
            <span class="label @payment_status($payment_status)">{{ __('lang_v1.' . $payment_status) }} </span>
        </a>
    @endif
@endif
