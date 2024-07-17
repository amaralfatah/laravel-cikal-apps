$(document).ready(function () {
    //Business locations CRUD

    let business_units = $('#business_units_table').DataTable({
        processing: true,
        serverSide: true,
        bPaginate: false,
        buttons: [],
        ajax: '/business-units',
        // columns: [
        //     {
        //         data: 'entitas_name',
        //         name: 'entitas_name',
        //     },
        //     {
        //         data: 'entitas_alias',
        //         name: 'entitas_alias',
        //     },
        //     {
        //         data: 'business_sites_name',
        //         name: 'business_sites_name',
        //     },
        //     {
        //         data: 'aliases',
        //         name: 'aliases',
        //     },
        //     {
        //         data: 'name',
        //         name: 'name',
        //     },
        //     {
        //         data: 'school_name',
        //         name: 'school_name',
        //     },
        //     {
        //         data: 'share_rate',
        //         name: 'share_rate',
        //         orderable: false,
        //         searchable: false,
        //     },
        //     {
        //         data: 'is_active',
        //         name: 'is_active',
        //         orderable: false,
        //         searchable: false,
        //     },
        //     {
        //         data: 'price_group',
        //         name: 'price_group',
        //         orderable: false,
        //         searchable: false,
        //     },
        //     {
        //         data: 'invoice_scheme',
        //         name: 'invoice_scheme',
        //         orderable: false,
        //         searchable: false,
        //     },
        //     {
        //         data: 'invoice_layout',
        //         name: 'invoice_layout',
        //         orderable: false,
        //         searchable: false,
        //     },
        //     {
        //         data: 'sale_invoice_layout',
        //         name: 'sale_invoice_layout',
        //         orderable: false,
        //         searchable: false,
        //     },
        //     {
        //         data: 'action',
        //         name: 'action',
        //         orderable: false,
        //         searchable: false,
        //     },
        // ],
        columnDefs: [
            {
                // targets: 15,
                targets: 12,
                orderable: false,
                searchable: false,
            },
        ],
        createdRow: function (row, data, dataIndex) {
            // Format the share_rate column on the client-side
            if (data[6]) {
                const newShareRate = (parseFloat(data[6]) * 100).toFixed(2) + '%';
                $('td:eq(6)', row).html(newShareRate);
            }
        },
    });

    $('.units_add_modal, .units_edit_modal').on('shown.bs.modal', function (e) {
        $('form#business_units_add_form')
            .submit(function (e) {
                e.preventDefault();
            })
            .validate({
                rules: {
                    location_id: {
                        remote: {
                            url: '/business-location/check-location-id',
                            type: 'post',
                            data: {
                                location_id: function () {
                                    return $('#location_id').val();
                                },
                                hidden_id: function () {
                                    if ($('#hidden_id').length) {
                                        return $('#hidden_id').val();
                                    } else {
                                        return '';
                                    }
                                },
                            },
                        },
                    },
                },
                messages: {
                    location_id: {
                        remote: LANG.location_id_already_exists,
                    },
                },
                submitHandler: function (form) {
                    e.preventDefault();
                    var data = $(form).serialize();

                    $.ajax({
                        method: 'POST',
                        url: $(form).attr('action'),
                        dataType: 'json',
                        data: data,
                        beforeSend: function (xhr) {
                            __disable_submit_button($(form).find('button[type="submit"]'));
                        },
                        success: function (result) {
                            if (result.success == true) {
                                $('div.units_add_modal').modal('hide');
                                $('div.units_edit_modal').modal('hide');
                                toastr.success(result.msg);
                                business_units.ajax.reload();
                            } else {
                                toastr.error(result.msg);
                            }
                        },
                    });
                },
            });

        $('form#business_entities_add_form')
            .find('#featured_products')
            .select2({
                minimumInputLength: 2,
                allowClear: true,
                placeholder: '',
                ajax: {
                    url: '/products/list?not_for_selling=true',
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        return {
                            term: params.term, // search term
                            page: params.page,
                        };
                    },
                    processResults: function (data) {
                        return {
                            results: $.map(data, function (obj) {
                                var string = obj.name;
                                if (obj.type == 'variable') {
                                    string += '-' + obj.variation;
                                }

                                string += ' (' + obj.sub_sku + ')';
                                return { id: obj.variation_id, text: string };
                            }),
                        };
                    },
                },
            });
    });
});
