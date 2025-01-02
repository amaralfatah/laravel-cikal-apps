$(document).ready(function() {

    update_statistics();

    function update_statistics(start = null, end = null) {
        var location_id = '';
        if ($('#dashboard_location').length > 0) {
            location_id = $('#dashboard_location').val();
        }
        let entity_type = $('#entity_type').val();
        let business_entities_id = $('#business_entities_id').val();

        // Fallback ke nilai dari query URL jika elemen HTML kosong
        const urlParams = new URLSearchParams(window.location.search);
        entity_type = entity_type || urlParams.get('entity_type');
        business_entities_id = business_entities_id || urlParams.get('business_entities_id');

        // Siapkan data untuk dikirim
        var data = { start, end, location_id, entity_type, business_entities_id };
        //get purchase details
        var loader = '<i class="fas fa-sync fa-spin fa-fw margin-bottom"></i>';

        /**
         * @var array
         * Fields to populate on the dashboard
         */
        const fields = [
            //totals
            'all_transactions',

            //count
            'no_journal_entries',
            'no_charts_of_account',
        ];

        //Attach the loader spinner animation to the fields
        for (const field of fields) {
            $(`.${field}`).html(loader);
        }

        $.ajax({
            method: 'get',
            url: '/accounting/dashboard/get_totals',
            dataType: 'json',
            data: data,
            success(data) {
                for (const field of fields) {
                    /**
                     * @var string
                     * The class that contains the value of the field on tehe dashboard frontend
                     */
                    const _class = `.${field}`;

                    /**
                     * @var float
                     * The value of that field fetched from the server
                     * Currency values are formatted
                     */
                    const value = is_count(field) ? data[field] : __currency_trans_from_en(data[field], true);

                    $(_class).html(value);
                }
            },
            error(e) {
                console.error(e.responseText);
            },
        });

        function is_count(field) {
            return field.includes('no_');
        }
    }

    $('#btn-filter-coa').on('click', function () {
        update_statistics();
    });

    $(document).on('change', '#entity_type, #business_entities_id', function () {
        update_statistics();
    });
});