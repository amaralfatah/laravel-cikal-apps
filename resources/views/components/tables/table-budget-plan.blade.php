<div class="table-responsive tbl-custom">
    <div>

        <h5 class="table-title"> {{$optional ? ($optional['title'] ?? '') : ''}} </h5>
    <div id="export-assets-{{$name ?? ''}}" class="export-assets-div"></div>
    </div>
    <table id="{{$name ?? ''}}"
           class="table table-responsive table-condensed table-hover">
        <thead>
        <tr>
            @foreach($headers ?? [] as $header)
                <th class="{{$header['class'] ?? ''}}">{{$header['name']}}</th>
            @endforeach
        </tr>
        </thead>
        <tbody>

        </tbody>
        <tfoot>

        </tfoot>
    </table>
</div>

<!-- Avoid only draw one if template use multiple time on same page -->
<script>
    var tableConfig;
    var dataTable = @json($dataTable ?? []);
    var name = @json($name ?? '');
    var optional = @json($optional ?? '');
    if (!(tableConfig ?? false)) {
        tableConfig = [];
    }

    var index = tableConfig.findIndex(item => item.name === name);

    if (index !== -1) {
        // If an object with the same name exists, replace it
        tableConfig[index].dataTable = dataTable;
    } else {
        // If not, push a new object
        tableConfig.push({ 'name': name, 'dataTable': dataTable ,'optional': optional});
    }
</script>

@section('javascript')
    <!-- Core function to build table -->
    <script>
        function buildTable(tableConfig){
            tableConfig.forEach(function(item) {
                console.log('aa');
                // Name of the filename when exported (except for extension)
                var export_filename = 'export-' + new Date();
                // Configure Export Buttons
                item.dataTable['buttons'] = [
                    {
                        text: '<img src="/img/clipboard.svg" alt="File Icon">' ,
                        extend: 'copy',
                        className: 'btn btn-xs btn-primary p-5 m-0 width-35 assets-export-btn export-copy ttip ',
                    }, {
                        text: '<img src="/img/export_cvs.svg" alt="File Icon">' ,
                        extend: 'csv',
                        className: 'btn btn-xs btn-primary p-5 m-0 width-35 assets-export-btn export-csv ttip',
                        title: export_filename,
                        extension: '.csv',
                    }, {
                        text: '<img src="/img/export_xls.svg" alt="File Icon">',
                        extend: 'excel',
                        className: 'btn btn-xs btn-primary p-5 m-0 width-35 assets-export-btn export-xls ttip',
                        title: export_filename,
                        extension: '.xls',
                    }, {
                        text: '<img src="/img/export_pdf.svg" alt="File Icon">' ,
                        extend: 'pdf',
                        className: 'btn btn-xs btn-primary p-5 m-0 width-35 assets-export-btn export-pdf ttip',
                        title: export_filename,
                        extension: '.pdf',
                    },
                ];

                <!-- Add data attribute on tr -->
                item.dataTable['createdRow'] = function(row, data, dataIndex) {
                    $(row).attr('data-id', data.id ?? '');
                    $(row).attr('data-period', data.period ?? '')
                    $(row).attr('data-table-name', item.name ?? '');
                };

                let isInputNew = false;
                (item.dataTable['columns']??[]).forEach(function(d){
                    if(d['name'] == 'input'){
                        isInputNew = true;
                        d['render'] = function(data, type, rowData, meta){
                            if(type === 'display'){
                                data = "<input name='" + rowData['period'] + "' "
                                    +"class='table-input form-control' "
                                    +"value = '"+rowData['amount']+"'>";
                            }
                            return data;
                        }
                    }
                    if(d['className'].includes('number-format')) {
                        d['render'] = function(data, type, rowData, meta){

                            if (type === 'display') {
                                if(d['className'].includes('number-color')) {
                                    let html =  '<span '
                                        + 'class="'+(data <= 0 ? 'font-red' : 'font-green')+'">'
                                        + formatNumber(data)
                                        + '</span>';

                                    if(d['amount'] && rowData['approval_amount']){
                                        html =  '<span style="display:block; text-decoration: line-through red;"'
                                            + 'class="'+(data <= 0 ? 'font-red' : 'font-green')+'">'
                                            + formatNumber(data)
                                            + '</span>';

                                        html  = html +'<span style="display:block; color:grey"'
                                            +' class="'+(data <= 0 ? 'font-red' : 'font-green')+'">'
                                            + formatNumber(rowData['approval_amount'])
                                            + '</span>';
                                    }

                                    if(d['used_amount'] && rowData['approval_used_amount']){
                                        html =  '<span style="display:block; text-decoration: line-through red;"'
                                            + 'class="'+(data <= 0 ? 'font-red' : 'font-green')+'">'
                                            + formatNumber(data)
                                            + '</span>';

                                        html  = html +'<span style="display:block; color:grey"'
                                            +' class="'+(data <= 0 ? 'font-red' : 'font-green')+'">'
                                            +formatNumber(rowData['approval_used_amount'])
                                            + '</span>';
                                    }

                                    if((d['name'] == 'balance') && rowData['approval_balance']){
                                        html =  '<span style="display:block; text-decoration: line-through red;"'
                                            + 'class="'+(data <= 0 ? 'font-red' : 'font-green')+'"'
                                            +'>'
                                            + formatNumber(data)
                                            + '</span>';

                                        html  = html +'<span style="display:block; color:grey"'
                                            +' class="'+(data <= 0 ? 'font-red' : 'font-green')+'">'
                                            +formatNumber(rowData['approval_balance'])
                                            + '</span>';
                                    }

                                   return html;
                                } else{
                                    let html =  '<span class="" >' +formatNumber(data) + '</span>';
                                    if((d['name'] == 'amount') && rowData['approval_amount']){
                                        html =  '<span class="" style="display:block; text-decoration: line-through red;">' +formatNumber(data) + '</span>';
                                        html  = html +'<span class=""  style="display:block; color:grey">' +formatNumber(rowData['approval_amount']) + '</span>';
                                    }

                                    if((d['name']  == 'used_amount') && rowData['approval_used_amount']){
                                        html =  '<span class="" style="display:block; text-decoration: line-through red;">' +formatNumber(data) + '</span>';
                                        html  = html +'<span class="" style="display:block; color:grey">' +formatNumber(rowData['approval_used_amount']) + '</span>';
                                    }

                                    if((d['name'] == 'balance') && rowData['approval_balance']){
                                        html =  '<span class="" style="display:block; text-decoration: line-through red;">' +formatNumber(data) + '</span>';
                                        html  = html +'<span class="" style="display:block; color:grey">' +formatNumber(rowData['approval_balance']) + '</span>';
                                    }
                                    return html
                                }
                            }
                            return data;
                        }
                    }
                });


                console.log(item.dataTable);
                <!-- draw table -->
                item.table = $('#' + item.name).DataTable(item.dataTable);

                <!-- Remove existing button export asset and append to other div for easy to style -->
                if(!isInputNew){
                    item.table.buttons(0, null).container().appendTo('#export-assets-' + item.name);
                }

            });
            formatNumber();
        }

        function reloadTable(tableConfig){

            console.log($('#financial_year'));
            const coaId = $('select#coa').val();
            const year = $('#financial_year').val();
            const business_units_id= $('select#business_units_id').val() ?? null;
            const business_entities_id = $('select#business_entities_id').val() ?? null;
            const business_sites_id = $('select#business_sites_id').val() ?? null;

            tableConfig.forEach(function(item) {
                console.log(item)
                item.table.ajax.url("/budget/plans?report_range="+item.optional.report_range
                    +"&chart_of_account_id=" + coaId
                    + "&business_units_id=" + business_units_id
                    + "&business_entities_id=" + business_entities_id
                    + "&business_sites_id=" + business_sites_id
                    + "&financial_year=" + year
                ).load()
            })
        }

        function rebuildTable(){

            tableConfig.forEach(function(item) {
                item.table = $('#' + item.name).DataTable().clear().destroy();
                // item.table = $('#' + item.name).empty();
                item.table = $('#' + item.name).DataTable(item.dataTable);
            })

            reloadTable(tableConfig)
        }

        function formatNumber(number){
                return new Intl.NumberFormat("id-ID", {
                    style: "currency",
                    currency: "IDR"
                }).format(number);
        }
    </script>

    <!-- Click function -->
    <script>
        $(document).ready(function() {
            buildTable(tableConfig);
            $('#coa, #financial_year').on('change', function() {
                $('#submit-selection').attr('disabled', true);
                const filteredArray = tableConfig.filter((element, index) => index < 4)
                checkApprove();
                reloadTable(filteredArray)
            });

            $('#business_units_id, #business_entities_id, #business_sites_id').on('change', function() {
                $('#submit-selection').attr('disabled', true);
                const filteredArray = tableConfig.filter((element, index) => index < 4)
                checkApprove();
                reloadTable(filteredArray)
                getCoa();
            });
        });

        function getCoa(){
            var data = {
                sites_id: $("#business_sites_id").val(),
                units_id: $("#business_units_id").val(),
                entities_id: $("#business_entities_id").val(),
            };

            $.ajax({
                method: 'GET',
                url: '/business-units/get-coa',
                dataType: 'html',
                data: data,
                success: function (result) {
                    console.log('result' , result)
                    $('select#coa').html(result);

                }
            })
        }

        <!-- Add click on coloumn with class -->
        $(document).on('click', '.table-edit-icon', function(e) {
            // console.log(e.offsetX , $(this).width());
            const year = $('#financial_year').val();
            const business_units_id= $('select#business_units_id').val();
            const business_entities_id = $('select#business_entities_id').val();
            const business_sites_id = $('select#business_sites_id').val();
            const coa = $('select#coa').val();
            const tableName = $(this).closest('tr').data('table-name');
            const period = $(this).closest('tr').data('period');


            var url = "/budget/plans?report_range=" +tableName
                + "&chart_of_account_id=" + coa
                + "&modal=" + true
                + "&type=" + 'edit'
                + "&period=" + period
                + "&business_units_id=" + business_units_id
                + "&business_entities_id=" + business_entities_id
                + "&business_sites_id=" + business_sites_id
                + "&financial_year=" + year;
            $.ajax({
                method: 'GET',
                url: url,
                dataType: 'html',
                success: function (result) {
                    $('#edit_budget_plan').html(result)
                    $('#edit_budget_plan').modal('show');
                }
            });
        });

        $(document).on('click', '#approve-budget', function(e) {
            // console.log(e.offsetX , $(this).width());
            const year = $('#financial_year').val();
            const business_units_id= $('select#business_units_id').val();
            const business_entities_id = $('select#business_entities_id').val();
            const business_sites_id = $('select#business_sites_id').val();
            const coa = $('select#coa').val();
            const tableName = $(this).closest('tr').data('table-name');
            const period = $(this).closest('tr').data('period');

            console.log('bbbb');
            var url = "/budget/plans/show/modal/update-status?report_range=" +tableName
                + "&chart_of_account_id=" + coa
                + "&modal=" + true
                + "&type=" + 'edit'
                + "&period=" + period
                + "&business_units_id=" + business_units_id
                + "&business_entities_id=" + business_entities_id
                + "&business_sites_id=" + business_sites_id
                + "&financial_year=" + year;
            $.ajax({
                method: 'GET',
                url: url,
                dataType: 'html',
                success: function (result) {
                    $('#status_modal').html(result).modal('show');
                }
            });

            // var url = "/budget/plans?report_range=" +tableName
            //     + "&chart_of_account_id=" + coa
            //     + "&modal=" + true
            //     + "&type=" + 'edit'
            //     + "&period=" + period
            //     + "&business_units_id=" + business_units_id
            //     + "&business_entities_id=" + business_entities_id
            //     + "&business_sites_id=" + business_sites_id
            //     + "&financial_year=" + year;
            // $.ajax({
            //     method: 'GET',
            //     url: url,
            //     dataType: 'html',
            //     success: function (result) {
            //         $('#edit_budget_plan').html(result)
            //         $('#edit_budget_plan').modal('show');
            //     }
            // });
        });

        $(document).on('click', '#reject-budget', function(e) {
            // console.log(e.offsetX , $(this).width());
            // const year = $('#financial_year').val();
            // const business_units_id= $('select#business_units_id').val();
            // const business_entities_id = $('select#business_entities_id').val();
            // const business_sites_id = $('select#business_sites_id').val();
            // const coa = $('select#coa').val();
            // const tableName = $(this).closest('tr').data('table-name');
            // const period = $(this).closest('tr').data('period');

            console.log('aaaa');

            // var url = "/budget/plans?report_range=" +tableName
            //     + "&chart_of_account_id=" + coa
            //     + "&modal=" + true
            //     + "&type=" + 'edit'
            //     + "&period=" + period
            //     + "&business_units_id=" + business_units_id
            //     + "&business_entities_id=" + business_entities_id
            //     + "&business_sites_id=" + business_sites_id
            //     + "&financial_year=" + year;
            // $.ajax({
            //     method: 'GET',
            //     url: url,
            //     dataType: 'html',
            //     success: function (result) {
            //         $('#edit_budget_plan').html(result)
            //         $('#edit_budget_plan').modal('show');
            //     }
            // });
        });

        <!-- Create budget -->
        $(document).on('click', '.create-budget-plan', function(e) {
            // console.log(e.offsetX , $(this).width());
            const year = $('#financial_year').val();
            const business_units_id= $('select#business_units_id').val();
            const business_entities_id = $('select#business_entities_id').val();
            const business_sites_id = $('select#business_sites_id').val();
            const coa = $('select#coa').val();
            const tableName = $(this).closest('tr').data('table-name');
            const period = $(this).closest('tr').data('period');

            var url = "/budget/plans?report_range=" +tableName
                + "&chart_of_account_id=" + coa
                + "&modal=" + true
                + "&type=" + 'create'
                + "&business_units_id=" + business_units_id
                + "&business_entities_id=" + business_entities_id
                + "&business_sites_id=" + business_sites_id
                + "&financial_year=" + year;
            $.ajax({
                method: 'GET',
                url: url,
                dataType: 'html',
                success: function (result) {
                    $('#create_budget_plan').html(result)
                    $('#create_budget_plan').modal('show');
                    console.log(tableConfig)
                    const filteredArray = tableConfig.filter((element, index) => index > 3)
                    buildTable(filteredArray);
                }
            });

        });

        function checkApprove(){
            const year = $('#financial_year').val();
            const business_units_id= $('select#business_units_id').val();
            const business_entities_id = $('select#business_entities_id').val();
            const business_sites_id = $('select#business_sites_id').val();
            const coa = $('select#coa').val();
            const tableName = $(this).closest('tr').data('table-name');
            const period = $(this).closest('tr').data('period');

            var url = "/budget/plans?check_approval=" + true
                + "&chart_of_account_id=" + coa
                + "&modal=" + true
                + "&type=" + 'edit'
                + "&period=" + period
                + "&business_units_id=" + business_units_id
                + "&business_entities_id=" + business_entities_id
                + "&business_sites_id=" + business_sites_id
                + "&financial_year=" + year;
            $.ajax({
                method: 'GET',
                url: url,
                dataType: 'json',
                success: function (result) {
                    console.log(result)

                        if(result.data ? result.data['is_need_approve'] : false) {

                            console.log('manan 1', result.data['is_need_approve'])
                            $('#submit-selection').attr('disabled', true);
                            $('#submit-selection').css('background-color', 'red')
                            $('#approve-selection').css('display', 'block')
                            $('#create-selection').css('display', 'none')
                            $('#submit-selection span').html('waiting for approve')
                        } else{
                            console.log('manan 2')
                            $('#submit-selection span').html('Update budget plan')
                            $('#approve-selection').css('display', 'none')
                            $('#create-selection').css('display', 'block')
                            $('#submit-selection').css('background-color', '#fea431')
                            $('#submit-selection').attr('disabled', false);
                        }


                }
            });
        }

    </script>

    <script>
        $(document).ready(function() {
            $('#business_entities_id').on('change', function() {
                getSites();
            });

            $('#business_sites_id').on('change', function() {
                getUnits();
            });
            var currentYear = new Date().getFullYear();

            $('#financial_year').datepicker({
                uiLibrary: 'bootstrap4',
                format: "yyyy",  // Set the date format to show only the year
                startView: "years",  // Set the starting view to years
                minViewMode: "years",  // Set the minimum view to years
                autoclose: true,
                defaultViewDate: { year: currentYear }
            });

            function getSites() {

                var data = {
                    entities_id : $("#business_entities_id").val()
                };

                $.ajax({
                    method: 'GET',
                    url: '/business-entities/get-entities',
                    dataType: 'html',
                    data: data,
                    success: function(result) {
                        console.log(data,result);
                        $('select#business_sites_id').html(result);
                    }
                });
            }
            function getUnits() {
                var data = {
                    sites_id : $("#business_sites_id").val()
                };

                $.ajax({
                    method: 'GET',
                    url: '/business-units/get-units',
                    dataType: 'html',
                    data: data,
                    success: function(result) {
                        $('select#business_units_id').html(result);
                    }
                });
            }
        });

    </script>

@endsection

<!-- Avoid double css -->
@if(!collect(['yearly','semester','quarterly'])->contains($name))
    <style>
        th, td {
            white-space: nowrap;
        }

        table td {
            /*width: auto;*/
        }

        tbody .table-edit-icon {
            position: relative;
        }

        .table > tbody > tr > td {
            padding: 10px;
            vertical-align: middle;
        }

        table {
            /*color: rgb(77, 77, 77);*/
        }

        tbody .table-edit-icon:hover:before {
            color: #fea431;
        }

        tbody .table-edit-icon:before {
            font-family: "Font Awesome 5 Free";
            font-weight: 900;
            content: "\f044";
            cursor: pointer;
            position: absolute;
            top: 0;
            right: 0;
            fill: #fea431;
            color: darkgray;
            transform: translate(-10px, 14px);
            font-size: 14px;
        }

        .export-assets-div {
            float: right;
        }

        .assets-export-btn {
            color: white;
        }

        .tbl-custom {
            margin-bottom: 20px;
            background-color: #f5faff;
            border: none;
            padding: 10px;
            border-radius: 10px;
        }
        .width-static{
            min-width: 150px;
            max-width: 150px;
        }
        .table{
            border: none;
            min-width: 100%;
        }
        .table-title{
            width: fit-content;
            float: left;
        }
        .dataTables_wrapper div:first-child{
            display: none;
        }
        .table-input{
            height: 20px;
            width: 100% !important;
            border-radius: 0px;
        }
        .display-none{
            display: none;
        }

        .display-on-create{
            width: 100%;
        }
        .font-red{
            color:red;
        }
        .font-green{
            color:green;
        }

        img,.fa-lg{
            width: 18px;
        }

        .dt-buttons.btn-group {
    padding: 0px 10px;
        }
    </style>
@endif

