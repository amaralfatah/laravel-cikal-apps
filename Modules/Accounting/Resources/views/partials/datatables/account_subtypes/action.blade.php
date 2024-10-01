@if (!$row->is_default_type)
    <div class="btn-group">
        <button href="#" class="btn btn-info dropdown-toggle btn-xs" data-toggle="dropdown" aria-expanded="false"><i
                class="fas fa-pencil-alt"></i>
            <span></span><span class="sr-only"></span>
        </button>
        <div class="dropdown-menu dropdown-menu-right">
            <a href="{{ url('accounting/settings/account_subtypes/' . $row->id . '/edit') }}" class="dropdown-item">
                <i class="fas fa-edit" aria-hidden="true"></i>
                <span>{{ trans_choice('accounting::lang.edit', 1) }}</span>
            </a>
            <div class="dropdown-divider"></div>
            <a href="#" class="dropdown-item confirm-delete"
                form_id="delete-account-subtype-{{ $row->id }}-form"
                action="{{ url('accounting/settings/account_subtypes/' . $row->id . '/destroy') }}">
                <i class="fas fa-trash" aria-hidden="true"></i>
                <span>{{ trans_choice('accounting::lang.delete', 1) }}</span>
            </a>
            <form id="delete-account-subtype-{{ $row->id }}-form" method="post">
                @csrf
                @method('delete')
            </form>
        </div>
    </div>
@endif
