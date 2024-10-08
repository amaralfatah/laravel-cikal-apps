<script type="text/javascript">
    $(document).ready(function() {
        //Date range as a button
        $('#sell_list_filter_date_range').daterangepicker(
            dateRangeSettings,
            function(start, end) {
                $('#sell_list_filter_date_range').val(start.format(moment_date_format) + ' ~ ' + end.format(
                    moment_date_format));
                sell_table.ajax.reload();
            },
        );
        $('#sell_list_filter_date_range').on('cancel.daterangepicker', function(ev, picker) {
            $('#sell_list_filter_date_range').val('');
            sell_table.ajax.reload();
        });

        sell_table = $('#sell_table').DataTable({
            processing: true,
            serverSide: true,
            scrollX: true,
            aaSorting: [
                [3, 'desc'],
            ],
            'ajax': {
                'url': "/accounting/transactions/sales?type={{ Request::get('type') }}",
                'data': function(d) {
                    if ($('#sell_list_filter_date_range').val()) {
                        var start = $('#sell_list_filter_date_range').data('daterangepicker').startDate.format(
                            'YYYY-MM-DD');
                        var end = $('#sell_list_filter_date_range').data('daterangepicker').endDate.format(
                            'YYYY-MM-DD');
                        d.start_date = start;
                        d.end_date = end;
                    }
                    d.is_direct_sale = 1;

                    d.location_id = $('#sell_list_filter_location_id').val();
                    d.business_sites_id = $('#sell_list_filter_site_id').val();
                    d.business_units_id = $('#sell_list_filter_unit_id').val();
                    d.customer_id = $('#sell_list_filter_customer_id').val();
                    d.payment_status = $('#sell_list_filter_payment_status').val();
                    d.created_by = $('#created_by').val();
                    d.sales_cmsn_agnt = $('#sales_cmsn_agnt').val();
                    d.service_staffs = $('#service_staffs').val();
                    d.type = '{{ request()->type }}';

                    if ($('#shipping_status').length) {
                        d.shipping_status = $('#shipping_status').val();
                    }

                    if ($('#sell_list_filter_source').length) {
                        d.source = $('#sell_list_filter_source').val();
                    }

                    if ($('#only_subscriptions').is(':checked')) {
                        d.only_subscriptions = 1;
                    }

                    d = __datatable_ajax_callback(d);
                },
            },
            columns: [
                {
                data: 'checked_coa',
                name: 'checked_coa',
                orderable: false,
            },
                {
                    data: 'coa_status',
                    name: 'coa_status',
                    orderable: false,
                    'searchable': false,
                },

                {
                    data: 'mapping',
                    name: 'mapping',
                    orderable: false,
                    'searchable': false,
                },
                {
                    data: 'chart_of_account',
                    name: 'chart_of_account',
                },
                {
                    data: 'transaction_date',
                    name: 'transaction_date',
                },
                {
                    data: 'invoice_no',
                    name: 'invoice_no',
                },
                {
                    data: 'contact_name',
                    name: 'contact_name',
					@if (Request::get('type') != 'invoice')
                    visible: false
					@endif
                },
                {
                    data: 'business_location',
                    name: 'bl.name',
                },
                {
                    data: 'sites_name',
                    name: 'ba.name',
                },
                {
                    data: 'units_name',
                    name: 'bi.name',
                },
                {
                    data: 'payment_status',
                    name: 'payment_status',
                },
                {
                    data: 'payment_methods',
                    orderable: false,
                    'searchable': false,
                },
                {
                    data: 'final_total',
                    name: 'final_total',
                },
                {
                    data: 'total_paid',
                    name: 'total_paid',
                    'searchable': false,
                },
                {
                    data: 'total_remaining',
                    name: 'total_remaining',
                },
                {
                    data: 'return_due',
                    orderable: false,
                    'searchable': false,
                },
                {
                    data: 'shipping_status',
                    name: 'shipping_status',
                },
                {
                    data: 'total_items',
                    name: 'total_items',
                    'searchable': false,
                },
                {
                    data: 'types_of_service_name',
                    name: 'tos.name',
					@if (empty($is_types_service_enabled))
                    visible: false
					@endif
                },
                {
                    data: 'service_custom_field_1',
                    name: 'service_custom_field_1',
					@if (empty($is_types_service_enabled))
                    visible: false
					@endif
                },
                {
                    data: 'added_by',
                    name: 'u.first_name',
                },
                {
                    data: 'additional_notes',
                    name: 'additional_notes',
                },
                {
                    data: 'staff_note',
                    name: 'staff_note',
                },
                {
                    data: 'shipping_details',
                    name: 'shipping_details',
                },
                {
                    data: 'table_name',
                    name: 'tables.name',
					@if (empty($is_tables_enabled))
                    visible: false
					@endif
                },
                {
                    data: 'waiter',
                    name: 'ss.first_name',
					@if (empty($is_service_staff_enabled))
                    visible: false
					@endif
                },
            ],
            'fnDrawCallback': function(oSettings) {
                __currency_convert_recursively($('#sell_table'));
            },
            'footerCallback': function(row, data, start, end, display) {
                var footer_sale_total = 0;
                var footer_total_paid = 0;
                var footer_total_remaining = 0;
                var footer_total_sell_return_due = 0;
                for (var r in data) {
                    footer_sale_total += $(data[r].final_total).data('orig-value') ? parseFloat($(data[r].final_total)
                        .data('orig-value')) : 0;
                    footer_total_paid += $(data[r].total_paid).data('orig-value') ? parseFloat($(data[r].total_paid)
                        .data('orig-value')) : 0;
                    footer_total_remaining += $(data[r].total_remaining).data('orig-value') ? parseFloat($(data[r]
                        .total_remaining).data('orig-value')) : 0;
                    footer_total_sell_return_due += $(data[r].return_due).find('.sell_return_due').data('orig-value') ?
                        parseFloat($(data[r].return_due).find('.sell_return_due').data('orig-value')) : 0;
                }

                $('.footer_total_sell_return_due').html(__currency_trans_from_en(footer_total_sell_return_due));
                $('.footer_total_remaining').html(__currency_trans_from_en(footer_total_remaining));
                $('.footer_total_paid').html(__currency_trans_from_en(footer_total_paid));
                $('.footer_sale_total').html(__currency_trans_from_en(footer_sale_total));

                $('.footer_payment_status_count').html(__count_status(data, 'payment_status'));
                $('.service_type_count').html(__count_status(data, 'types_of_service_name'));
                $('.payment_method_count').html(__count_status(data, 'payment_methods'));
            },
            createdRow: function(row, data, dataIndex) {
                $(row).find('td:eq(6)').attr('class', 'clickable_td');
            },
        });


        $(document).on('change', '#sell_list_filter_location_id', function () {
            getSites();
        });

        $(document).on('change', '#sell_list_filter_site_id', function () {
            getUnits();
            getUnits('_checkbox');
        });

        $(document).on('change',
            '#sell_list_filter_unit_id, #sell_list_filter_customer_id, #sell_list_filter_payment_status, #created_by, #sales_cmsn_agnt, #service_staffs, #shipping_status, #sell_list_filter_source',
            function() {
                sell_table.ajax.reload();
            });
        
        function getSites() {
			var data = {
				entities_id: $("#sell_list_filter_location_id").val()
			};

			$.ajax({
				method: 'GET',
				url: '/business-entities/get-entities',
				dataType: 'html',
				data: data,
				success: function (result) {
					$('select#sell_list_filter_site_id').html(result);
				}
			});
		}

		function getUnits(formType = null) {
			var data = {
				sites_id: $("#sell_list_filter_site_id").val(),
				entities_id: $("#sell_list_filter_location_id").val(),
			};

			$.ajax({
				method: 'GET',
				url: '/business-units/get-units',
				dataType: 'html',
				data: data,
				success: function (result) {
						$('select#sell_list_filter_unit_id').html(result);
					}
			});
		}

        $('#only_subscriptions').on('ifChanged', function(event) {
            sell_table.ajax.reload();
        });

        // select all

        $(document).on('click', '#select-all-row', function(e) {
            var table_id = $(this).data('table-id');
            if (this.checked) {
                $('#' + table_id)
                    .find('tbody')
                    .find('input.row-select')
                    .each(function() {
                        if (!this.checked) {
                            $(this)
                                .prop('checked', true)
                                .change();
                        }
                    });
            } else {
                $('#' + table_id)
                    .find('tbody')
                    .find('input.row-select')
                    .each(function() {
                        if (this.checked) {
                            $(this)
                                .prop('checked', false)
                                .change();
                        }
                    });
            }
        });

        // process here

        $(document).on('click', '#checked-selected', function(e) {
            e.preventDefault();
            var selected_rows = getSelectedRows();

            if (selected_rows.length > 0) {
                $('input#selected_rows').val(selected_rows);
                swal({
                    title: 'Check COA',
                    text: 'Apakah anda sudah yakin ?',
                    icon: 'warning',
                    buttons: true,
                    dangerMode: true,
                }).then((willDelete) => {
                    if (willDelete) {
                        $('form#mass_update_form').submit();
                    }
                });
            } else {
                $('input#selected_rows').val('');
                swal('@lang('lang_v1.no_row_selected')');
            }
        });

        $(document).on('click', '#approve-selected', function(e) {
            e.preventDefault();
            var selected_rows = getSelectedRows();

            if (selected_rows.length > 0) {
                $('input#selected_rows').val(selected_rows);
                swal({
                    title: 'Approve COA',
                    text: 'Apakah anda sudah yakin ?',
                    icon: 'warning',
                    buttons: true,
                    dangerMode: true,
                }).then((willDelete) => {
                    if (willDelete) {
                        $('form#mass_approved_form').submit();
                    }
                });
            } else {
                $('input#selected_rows').val('');
                swal('@lang('lang_v1.no_row_selected')');
            }
        });

    });
</script>
