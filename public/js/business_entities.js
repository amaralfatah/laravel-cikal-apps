$(document).ready(function () {
    //Business locations CRUD
    let business_entities = $('#business_entities_table').DataTable({
        processing: true,
        serverSide: true,
        bPaginate: false,
        buttons: [],
        ajax: '/business-entities',
        columnDefs: [
            {
                // targets: 14,
                targets: 10,
                orderable: false,
                searchable: false,
            },
        ],
    });

    let business_units = $('#business_units_table').DataTable({
        processing: true,
        serverSide: true,
        bPaginate: false,
        buttons: [],
        ajax: '/business-units',
        columnDefs: [
            {
                targets: 13,
                orderable: false,
                searchable: false,
            },
        ],
    });

    $('.entities_add_modal, .entities_edit_modal').on('shown.bs.modal', function (e) {
        $('form#business_entities_add_form')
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
                                $('div.entities_add_modal').modal('hide');
                                $('div.entities_edit_modal').modal('hide');
                                toastr.success(result.msg);
                                business_entities.ajax.reload();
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
