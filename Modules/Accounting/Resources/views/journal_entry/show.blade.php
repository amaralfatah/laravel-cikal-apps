@extends('accounting::layouts.app')
@section('title')
    {{ trans_choice('accounting::lang.view', 1) }} {{ trans_choice('accounting::lang.transaction', 1) }}
@endsection
<style>
.account-link {
    color: #333;
    text-decoration: none;
    border-bottom: 1px dashed #ccc;
    transition: all 0.2s ease;
}

.account-link:hover {
    color: #007bff;
    border-bottom-color: #007bff;
    text-decoration: none;
}
</style>

@section('content')

    <!-- Content Header (Page header) -->
    @component('accounting::components.section_header')
        @slot('title')
            {{ trans_choice('accounting::general.accounting', 1) }}
        @endslot
        @slot('subtitle')
            {{ trans_choice('accounting::lang.view', 1) }} {{ trans_choice('accounting::lang.transaction', 1) }}
        @endslot
    @endcomponent
    @include('accounting::layouts.nav')


    <!-- Main content -->
    <section class="content no-print" id="vue-app">
        @if (auth()->user()->can('product.view') || auth()->user()->can('accounting.journal_entries.create'))
            <div class="row">

                @component('accounting::components.box')
                    @slot('title')
                        {{ trans_choice('accounting::lang.transaction', 1) }} # {{ $data->first()->transaction_number }}
                    @endslot

                    @slot('header')
                        <div class="box-tools">
                            @if ($data->first()->reversed == 0 && $data->first()->reversible == 1)
                                @can('accounting.journal_entries.reverse')
                                    <a href="{{ url('accounting/journal-entry/' . $data->first()->transaction_number . '/reverse') }}"
                                        class="btn btn-danger confirm">
                                        <i class="fa fa-undo"></i> {{ trans_choice('accounting::general.reverse', 1) }}
                                    </a>
                                @endcan
                            @else
                                <span class="text-danger">
                                    {{ trans_choice('accounting::lang.transaction', 1) }}
                                    {{ trans_choice('accounting::general.reversed', 1) }}
                                </span>
                            @endif
                        </div>
                    @endslot

                    @slot('body')
                        <section class="content">
                            <div class="card">
                                <div class="card-header with-border">

                                    <div class="card-tools">

                                    </div>
                                </div>
                                <div class="card-body">
                                    <table class="table">
                                        <tr>
                                            <td>{{ trans_choice('business.business_entities', 1) }}</td>
                                            <td> :
                                                @if (!empty($data->first()->business_location))
                                                    {{ $data->first()->business_location->name }}
                                                @endif
                                            </td>
                                            <td>{{ trans_choice('accounting::lang.transaction', 1) }}
                                                {{ trans_choice('accounting::lang.date', 1) }}
                                            </td>
                                            <td> :
                                                {{ $data->first()->date }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>{{ trans_choice('business.business_locations', 1) }}</td>
                                            <td> :
                                                @if (!empty($data->first()->entities))
                                                    {{ $data->first()->entities->name }}
                                                @endif
                                            </td>
                                            <td>{{ __('Ref No') }}</td>
                                            <td> :
                                                {{ $data->first()->transactions->ref_no ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <td>{{ trans_choice('business.business_units', 1) }}</td>
                                            <td> :
                                                @if (!empty($data->first()->units))
                                                    {{ $data->first()->units->name }}
                                                @endif
                                            </td>
                                            <td>{{ trans_choice('accounting::lang.created_on', 1) }}</td>
                                            <td> :
                                                {{ $data->first()->created_at }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>{{ trans_choice('accounting::lang.created_by', 1) }}</td>
                                            <td> :
                                                @if (!empty($data->first()->created_by))
                                                    {{ $data->first()->created_by->first_name }}
                                                    {{ $data->first()->created_by->last_name }}
                                                @else
                                                    {{ trans_choice('accounting::lang.system', 1) }}
                                                @endif
                                            </td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                    </table>
                                    <table class="table table-bordered table-striped" id="data-table">
                                        <thead>
                                            <tr>
                                                <th> {{ trans_choice('accounting::lang.type', 1) }}</th>
                                                <th> {{ trans_choice('accounting::general.invoice', 1) }}</th>
                                                <th> {{ trans_choice('accounting::lang.gl_code', 1) }}</th>
                                                <th> {{ trans_choice('accounting::lang.account', 1) }}</th>
                                                <th>{{ __('Description') }}</th>
                                                <th> {{ trans_choice('accounting::general.debit', 1) }}</th>
                                                <th> {{ trans_choice('accounting::general.credit', 1) }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $totalDebit = 0;
                                                $totalCredit = 0;
                                            @endphp
                                            @foreach ($data as $key)
                                                <tr>
                                                    <td>
                                                        @if (!empty($key->chart_of_account))
                                                            {{ $key->chart_of_account->account_type_label }}
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if (!empty($key->budget_request->invoice_number))
                                                            {{ $key->budget_request->invoice_number }}
                                                        @endif
                                                    </td>
                                                    <td>
                                                        {{-- {{ $key->chart_of_account->gl_code }} --}}
                                                        {{ $key->chart_of_account->accounting_code }}
                                                    </td>
                                                    <td>
                                                        @if (!empty($key->chart_of_account))
                                                            {{ $key->chart_of_account->name }}
                                                            @can('accounting.journal_entries.edit')
                                                                <a href="#" 
                                                                    class="account-link"
                                                                    data-id="{{ $key->id }}"
                                                                    data-account="{{ $key->chart_of_account->id }}"
                                                                    data-account-name="{{ $key->chart_of_account->accounting_code }} - {{ $key->chart_of_account->name }}"
                                                                    data-account-type="{{ $key->chart_of_account->account_type }}">
                                                                    {{ $key->chart_of_account->name }}
                                                                </a>
                                                            @endcan
                                                        @endif
                                                    </td>

                                                    <td>
                                                        {{ $key->notes }}
                                                    </td>
                                                    <td>
                                                        @if (!empty($key->debit))
                                                            <span class='text-red'>{{ number_format($key->debit, 2) }}</span>
                                                            @php
                                                                $totalDebit += $key->debit;
                                                            @endphp
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if (!empty($key->credit))
                                                            {{ number_format($key->credit, 2) }}
                                                            @php
                                                                $totalCredit += $key->credit;
                                                            @endphp
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th colspan="4"></th>
                                                <th class="text-right"><strong>Total</strong></th>
                                                <th>
                                                    <span class="text-red"><strong>{{ number_format($totalDebit, 2) }}</strong></span>
                                                </th>
                                                <th>
                                                    <strong>{{ number_format($totalCredit, 2) }}</strong>
                                                </th>
                                            </tr>
                                        </tfoot>

                                    </table>

                                </div>
                                <!-- /.box-body -->
                            </div>
                        </section>
                    @endslot
                @endcomponent

            </div>
        @endif
    </section>
    <!-- Modal Edit Account -->
    <div class="modal fade" id="editAccountModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Account</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="editAccountForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Account</label>
                            <select name="chart_of_account_id" class="form-control select2-accounts" style="width: 100%;" required>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@stop
@section('javascript')
    <script>
        $(document).ready(function() {
            $('[data-toggle="tooltip"]').tooltip();
            
            // Fungsi untuk format tampilan account
            function formatAccount(account) {
                if (!account.id) return account.text;
                
                return $(`<span>${account.text}</span>`);
            }
            $('#data-table').DataTable();
            $('.account-link').click(function(e) {
                e.preventDefault();
                
                const id = $(this).data('id');
                const accountId = $(this).data('account');
                const accountName = $(this).data('account-name');
                const accountType = $(this).data('account-type');
                
                // Reset form
                $('#editAccountForm').trigger('reset');
                $('#editAccountForm').attr('action', `/accounting/journal-entry/${id}/update-account`);
                
                // Reinitialize select2 dengan options baru
                if ($('.select2-accounts').hasClass("select2-hidden-accessible")) {
                    $('.select2-accounts').select2('destroy');
                }
                
                // Initialize select2 with filtered data
                $('.select2-accounts').select2({
                    dropdownParent: $('#editAccountModal'),
                    placeholder: 'Search Account',
                    allowClear: true,
                    ajax: {
                        url: '/accounting/journal-entry/get-chart-of-account-options',
                        dataType: 'json',
                        delay: 250,
                        data: function(params) {
                            return {
                                search: params.term,
                                page: params.page || 1,
                                size: 15,
                                account_type: accountType
                            };
                        },
                        processResults: function(response, params) {
                            params.page = params.page || 1;
                            return {
                                results: response.data.data.map(function(item) {
                                    return {
                                        id: item.id,
                                        text: item.label,
                                        account_type: item.account_type
                                    };
                                }),
                                pagination: {
                                    more: response.data.current_page < response.data.last_page
                                }
                            };
                        },
                        cache: true
                    }
                });
                
                // Set selected account
                const newOption = new Option(accountName, accountId, true, true);
                $('.select2-accounts').empty().append(newOption).trigger('change');
                
                // Show modal
                $('#editAccountModal').modal('show');
            });

            $('#editAccountForm').on('submit', function(e) {
                e.preventDefault();
                
                const form = $(this);
                const url = form.attr('action');
                
                $.ajax({
                    url: url,
                    type: 'PUT',
                    data: form.serialize(),
                    success: function(response) {
                        if (response.success) {
                            // Show success message
                            toastr.success(response.message);
                            
                            // Close modal
                            $('#editAccountModal').modal('hide');
                            
                            // Reload page to reflect changes
                            window.location.reload();
                        } else {
                            toastr.error(response.message);
                        }
                    },
                    error: function(xhr) {
                        const error = xhr.responseJSON;
                        toastr.error(error.message || 'An error occurred');
                    }
                });
            });
        });
    </script>
@endsection

@section('css')
    <style>
        .btn {
            padding: 15px 10px !important;
            margin: 5px;
            font-size: 10px;
        }
    </style>
@endsection
