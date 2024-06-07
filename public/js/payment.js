$(document).ready(function () {
    $(document).on('click', '.add_payment_modal', function (e) {
        e.preventDefault();
        // var container = $('.payment_modal');
        var container = $('.new_payment_modal');
        $('.modal').modal('hide');

        $.ajax({
            url: $(this).attr('href'),
            dataType: 'json',
            success: function (result) {
                if (result.status == 'due') {
                    container.html(result.view).modal('show');
                    __currency_convert_recursively(container);
                    $('#paid_on').datetimepicker({
                        format: moment_date_format + ' ' + moment_time_format,
                        ignoreReadonly: true,
                    });
                    container.find('form#transaction_payment_add_form').validate();
                    set_default_payment_account();

                    // $('.payment_modal')
                    $('.new_payment_modal')
                        .find('input[type="checkbox"].input-icheck')
                        .each(function () {
                            $(this).iCheck({
                                checkboxClass: 'icheckbox_square-blue',
                                radioClass: 'iradio_square-blue',
                            });
                        });
                } else {
                    toastr.error(result.msg);
                }
            },
            error: function (jqXHR, textStatus, errorThrown) {
                console.log({ error: errorThrown });
            },
        });
    });

    $(document).on('click', '.edit_payment', function (e) {
        e.preventDefault();
        var container = $('.edit_payment_modal');

        $.ajax({
            url: $(this).data('href'),
            dataType: 'html',
            success: function (result) {
                container.html(result).modal('show');
                __currency_convert_recursively(container);
                $('#paid_on').datetimepicker({
                    format: moment_date_format + ' ' + moment_time_format,
                    ignoreReadonly: true,
                });
                container.find('form#transaction_payment_add_form').validate();
            },
        });
    });

    $(document).on('click', '.view_payment_modal', function (e) {
        e.preventDefault();
        var container = $('.payment_modal');
        // var container = $('.new_payment_modal');

        $.ajax({
            url: $(this).attr('href'),
            dataType: 'html',
            success: function (result) {
                $(container).html(result).modal('show');
                __currency_convert_recursively(container);
            },
        });
    });

    function reloadDataTable() {
        if (typeof purchase_table != 'undefined') {
            purchase_table.ajax.reload();
        }
        if (typeof sell_table != 'undefined') {
            sell_table.ajax.reload();
        }
        if (typeof budget_table != 'undefined') {
            $('#selectDue').load(location.href + ' #selectDue');
            $('#selectPartial').load(location.href + ' #selectPartial');
            $('#selectPaid').load(location.href + ' #selectPaid');
            budget_table.ajax.reload();
        }
        if (typeof expense_table != 'undefined') {
            expense_table.ajax.reload();
        }
        if (typeof ob_payment_table != 'undefined') {
            ob_payment_table.ajax.reload();
        }
        // project Module
        if (typeof project_invoice_datatable != 'undefined') {
            project_invoice_datatable.ajax.reload();
        }
    }

    $(document).on('click', '.delete_payment', function (e) {
        swal({
            title: LANG.sure,
            text: LANG.confirm_delete_payment,
            icon: 'warning',
            buttons: true,
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: $(this).data('href'),
                    method: 'delete',
                    dataType: 'json',
                    success: function (result) {
                        if (result.success === true) {
                            $('div.payment_modal').modal('hide');
                            // $('div.new_payment_modal').modal('hide');
                            $('div.edit_payment_modal').modal('hide');
                            toastr.success(result.msg);
                            reloadDataTable();
                            if ($('#contact_payments_table').length) {
                                get_contact_payments();
                            }
                        } else {
                            toastr.error(result.msg);
                        }
                    },
                });
            }
        });
    });

    //view single payment
    $(document).on('click', '.view_payment', function () {
        var url = $(this).data('href');
        var container = $('.view_modal');
        $.ajax({
            method: 'GET',
            url: url,
            dataType: 'html',
            success: function (result) {
                $(container).html(result).modal('show');
                __currency_convert_recursively(container);
            },
        });
    });

    $(document).on('change', '#transaction_payment_add_form .payment_types_dropdown', function (e) {
        set_default_payment_account();
    });

    function set_default_payment_account() {
        var default_accounts = {};

        if (!_.isUndefined($('#transaction_payment_add_form #default_payment_accounts').val())) {
            default_accounts = JSON.parse(
                $('#transaction_payment_add_form #default_payment_accounts').val()
            );
        }

        var payment_type = $('#transaction_payment_add_form .payment_types_dropdown').val();
        if (payment_type && payment_type != 'advance') {
            var default_account =
                !_.isEmpty(default_accounts) && default_accounts[payment_type]['account']
                    ? default_accounts[payment_type]['account']
                    : '';
            $('#transaction_payment_add_form #account_id').val(default_account);
            $('#transaction_payment_add_form #account_id').change();
        }
    }

    $(document).on('change', '.payment_types_dropdown', function (e) {
        var payment_type = $('#transaction_payment_add_form .payment_types_dropdown').val();
        account_dropdown = $('#transaction_payment_add_form #account_id');
        if (payment_type == 'advance') {
            if (account_dropdown) {
                account_dropdown.prop('disabled', true);
                account_dropdown.closest('.form-group').addClass('hide');
            }
        } else {
            if (account_dropdown) {
                account_dropdown.prop('disabled', false);
                account_dropdown.closest('.form-group').removeClass('hide');
            }
        }
    });

    $(document).on('submit', 'form#transaction_payment_add_form', function (e) {
        e.preventDefault();
        var is_valid = true;
        var payment_type = $('#transaction_payment_add_form .payment_types_dropdown').val();
        const denomination =
            $(
                '#transaction_payment_add_form .enable_cash_denomination_for_payment_methods'
            ).val() ?? '[]';
        var denomination_for_payment_types = JSON.parse(denomination);
        if (
            denomination_for_payment_types.includes(payment_type) &&
            $('#transaction_payment_add_form .is_strict').length &&
            $('#transaction_payment_add_form .is_strict').val() === '1'
        ) {
            var payment_amount = __read_number($('#transaction_payment_add_form .payment_amount'));
            var total_denomination = $('#transaction_payment_add_form')
                .find('input.denomination_total_amount')
                .val();
            if (payment_amount != total_denomination) {
                is_valid = false;
            }
        }

        $('#transaction_payment_add_form').find('button[type="submit"]').attr('disabled', false);

        if (!is_valid) {
            $('#transaction_payment_add_form').find('.cash_denomination_error').removeClass('hide');
            e.preventDefault();
            return false;
        } else {
            $('#transaction_payment_add_form').find('.cash_denomination_error').addClass('hide');
        }
        var form = $(this);
        var data = form.serialize();
        var url = $(this).attr('action');

        // Use form data
        var formData = new FormData(form[0]); // Create FormData object from the form

        // Additional data can be appended to formData if needed
        // formData.append('key', 'value');

        // Access the file input element
        var inputFile = form.find('input[type="file"]')[0];

        // Check if a file is selected
        if (inputFile.files.length > 0) {
            formData.append('document', inputFile.files[0]); // 'document' should match the name attribute of your file input
        }

        $.ajax({
            method: 'POST',
            url: $(this).attr('action'),
            dataType: 'json',
            data: formData,
            contentType: false,
            processData: false,
            beforeSend: function (xhr) {
                __disable_submit_button(form.find('button[type="submit"]'));
            },
            success: function (result) {
                if (result.success == true) {
                    // $('div.payment_modal').modal('hide');
                    $('div.new_payment_modal').modal('hide');
                    $('div.edit_payment_modal').modal('hide');
                    $('div.brands_modal').modal('hide');
                    toastr.success(result.msg);
                    reloadDataTable();
                    var evt = new CustomEvent('brandAdded', { detail: result.data });
                    window.dispatchEvent(evt);
                    //event can be listened as
                    //window.addEventListener("brandAdded", function(evt) {}
                } else {
                    toastr.error(result.msg);
                }
            },
        });
        console.log(url);
    });
});
