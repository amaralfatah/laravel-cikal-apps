@extends('layouts.app')
@section('title', __( 'account.trial_balance' ))

@section('content')

<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>@lang( 'account.trial_balance')
    </h1>
</section>

<!-- Main content -->
<section class="content">
    <div class="row no-print">
        <div class="col-sm-12">
            @component('components.filters', ['title' => __('report.filters')])
            <div class="row">
                <!-- Business Location Filter -->
                <div class="col-md-3">
                    <div class="form-group">
                        {!! Form::label('trial_bal_location_id', __('purchase.business_location') . ':') !!}
                        {!! Form::select('trial_bal_location_id', $business_locations, null, ['class' => 'form-control select2', 'style' => 'width:100%;']); !!}
                    </div>
                </div>
            
                <!-- Date Filter -->
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="end_date">@lang('messages.filter_by_date'):</label>
                        <div class="input-group">
                            <span class="input-group-addon">
                                <i class="fa fa-calendar"></i>
                            </span>
                            <input type="text" id="end_date" value="{{ @format_date('now') }}" class="form-control" readonly>
                        </div>
                    </div>
                </div>
            
                <!-- Export PDF Button -->
                <div class="col-md-3">
                    <div class="form-group" style="margin-top: 19px;">
                        <button id="export_pdf" class="btn btn-primary">
                            <i class="fa fa-file-pdf-o"></i> Export PDF
                        </button>
                    </div>
                </div>
            </div>
            @endcomponent
        </div>
    </div>
    <br>
    <div class="box box-solid">
        <div class="box-header print_section">
            <h3 class="box-title">{{session()->get('business.name')}} - @lang( 'account.trial_balance') - <span id="hidden_date">{{@format_date('now')}}</span></h3>
        </div>
        <div class="box-body">
            <table class="table table-border-center-col no-border table-pl-12" id="trial_balance_table">
                <thead>
                    <tr class="bg-gray">
                        <th>@lang('account.trial_balance')</th>
                        <th>@lang('account.debit')</th>
                        <th>@lang('account.credit')</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th>@lang('account.supplier_due'):</th>
                        <td>&nbsp;</td>
                        <td>
                            <input type="hidden" id="hidden_supplier_due" class="debit">
                            <span class="remote-data" id="supplier_due">
                                <i class="fas fa-sync fa-spin fa-fw"></i>
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>@lang('account.customer_due'):</th>
                        <td>
                            <input type="hidden" id="hidden_customer_due" class="credit">
                            <span class="remote-data" id="customer_due">
                                <i class="fas fa-sync fa-spin fa-fw"></i>
                            </span>
                        </td>
                        <td>&nbsp;</td>
                    </tr>
                    <tr>
                        <th>@lang('account.account_balances'):</th>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                    </tr>
                </tbody>
                <tbody id="account_balances_details">
                </tbody>
                {{--
                <tbody>
                    <tr>
                        <th>@lang('account.capital_accounts'):</th>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                    </tr>
                </tbody>
                <tbody id="capital_account_balances_details"></tbody>
                --}}
                <tfoot>
                    <tr class="bg-gray">
                        <th>@lang('sale.total')</th>
                        <td>
                            <span class="remote-data" id="total_credit">
                                <i class="fas fa-sync fa-spin fa-fw"></i>
                            </span>
                        </td>
                        <td>
                            <span class="remote-data" id="total_debit">
                                <i class="fas fa-sync fa-spin fa-fw"></i>
                            </span>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
        <div class="box-footer">
            <button type="button" class="btn btn-primary no-print pull-right"onclick="window.print()">
          <i class="fa fa-print"></i> @lang('messages.print')</button>
        </div>
    </div>

</section>
<!-- /.content -->
@stop
@section('javascript')
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://unpkg.com/jspdf@2.5.2/dist/jspdf.umd.min.js"></script> 
<script type="text/javascript">
    $(document).ready( function(){

        document.getElementById('export_pdf').addEventListener('click', function () {
            // Initialize jsPDF
            const { jsPDF } = window.jspdf;
            const pdf = new jsPDF({
                orientation: 'p',
                unit: 'mm',
                format: 'a4',
                putOnlyUsedFonts: true,
            });

            // Get page dimensions
            const pageWidth = pdf.internal.pageSize.width;
            const pageHeight = pdf.internal.pageSize.height;
            const margins = 20;
            
            // Calculate table dimensions
            const tableWidth = pageWidth - (margins * 2);
            const descColWidth = tableWidth * 0.4; // 40% for description
            const amountColWidth = tableWidth * 0.3; // 30% each for debit and credit

            // Get the data
            const supplier_due = document.getElementById('supplier_due').textContent;
            const customer_due = document.getElementById('customer_due').textContent;
            const total_debit = document.getElementById('total_debit').textContent;
            const total_credit = document.getElementById('total_credit').textContent;

            // Helper function to calculate text width
            const getTextWidth = (text, fontSize, fontStyle) => {
                pdf.setFontSize(fontSize);
                pdf.setFont('helvetica', fontStyle);
                return pdf.getTextWidth(text);
            };

            // Set initial font style
            pdf.setFont('helvetica', 'bold');
            pdf.setFontSize(16);
            
            // Add title
            pdf.text('Trial Balance', pageWidth / 2, 15, { align: 'center' });
            
            // Set font for content
            pdf.setFontSize(10);
            
            // Define table structure
            const startY = 25;
            const cellPadding = 5;
            const rowHeight = 8;

            // Draw header
            pdf.setFillColor(240, 240, 240);
            pdf.rect(margins, startY, tableWidth, rowHeight, 'F');
            
            pdf.setFont('helvetica', 'bold');
            pdf.text('Trial Balance', margins + cellPadding, startY + 5);
            pdf.text('Debit', margins + descColWidth + cellPadding, startY + 5);
            pdf.text('Credit', margins + descColWidth + amountColWidth + cellPadding, startY + 5);

            // Function to add row with proper alignment
            const addRow = (label, debit, credit, y) => {
                pdf.setFont('helvetica', 'normal');
                pdf.text(label, margins + cellPadding, y);
                
                if (debit && debit !== '&nbsp;') {
                    const debitX = margins + descColWidth + amountColWidth - getTextWidth(debit, 10, 'normal') - cellPadding;
                    pdf.text(debit, debitX, y);
                }
                
                if (credit && credit !== '&nbsp;') {
                    const creditX = margins + descColWidth + (amountColWidth * 2) - getTextWidth(credit, 10, 'normal') - cellPadding;
                    pdf.text(credit, creditX, y);
                }
            };

            let currentY = startY + rowHeight;

            // Add supplier due
            addRow('Supplier Due:', '', supplier_due, currentY + 5);
            currentY += rowHeight;

            // Add customer due
            addRow('Customer Due:', customer_due, '', currentY + 5);
            currentY += rowHeight;

            // Add Account Balances header
            pdf.setFont('helvetica', 'bold');
            addRow('Account Balances:', '', '', currentY + 5);
            currentY += rowHeight;

            // Add account balances
            pdf.setFont('helvetica', 'normal');
            const accountBalances = document.getElementById('account_balances_details').getElementsByTagName('tr');
            Array.from(accountBalances).forEach(row => {
                if (row.cells.length > 0) {
                    const label = row.cells[0].textContent.trim();
                    const credit = row.cells[1].textContent.trim();
                    addRow(label, credit, '', currentY + 5);
                    currentY += rowHeight;
                }
            });

            // Add total row
            currentY = Math.max(currentY, startY + 100);
            pdf.setFillColor(240, 240, 240);
            pdf.rect(margins, currentY, tableWidth, rowHeight, 'F');
            
            pdf.setFont('helvetica', 'bold');
            addRow('Total', total_credit, total_debit, currentY + 5);

            // Add borders
            pdf.rect(margins, startY, descColWidth, currentY - startY + rowHeight); // Description column
            pdf.rect(margins + descColWidth, startY, amountColWidth, currentY - startY + rowHeight); // Debit column
            pdf.rect(margins + descColWidth + amountColWidth, startY, amountColWidth, currentY - startY + rowHeight); // Credit column

            // Add page number if needed
            if (currentY > pageHeight - margins) {
                pdf.setFont('helvetica', 'normal');
                pdf.setFontSize(8);
                pdf.text('Page 1', pageWidth / 2, pageHeight - 10, { align: 'center' });
            }

            // Save PDF
            pdf.save('trial_balance.pdf');
        });

        //Date picker
        $('#end_date').datepicker({
            autoclose: true,
            format: datepicker_date_format
        });
        update_trial_balance();

        $('#end_date').change( function() {
            update_trial_balance();
            $('#hidden_date').text($(this).val());
        });
        $('#trial_bal_location_id').change( function() {
            update_trial_balance();
        });
    });

    function update_trial_balance(){
        var loader = '<i class="fas fa-sync fa-spin fa-fw"></i>';
        $('span.remote-data').each( function() {
            $(this).html(loader);
        });

        $('table#trial_balance_table tbody#capital_account_balances_details').html('<tr><td colspan="3"><i class="fas fa-sync fa-spin fa-fw"></i></td></tr>');
        $('table#trial_balance_table tbody#account_balances_details').html('<tr><td colspan="3"><i class="fas fa-sync fa-spin fa-fw"></i></td></tr>');

        var end_date = $('input#end_date').val();
        var location_id = $('#trial_bal_location_id').val()
        $.ajax({
            url: "{{action([\App\Http\Controllers\AccountReportsController::class, 'trialBalance'])}}?end_date=" + end_date + '&location_id=' + location_id,
            dataType: "json",
            success: function(result){
                $('span#supplier_due').text(__currency_trans_from_en(result.supplier_due, true));
                __write_number($('input#hidden_supplier_due'), result.supplier_due);

                $('span#customer_due').text(__currency_trans_from_en(result.customer_due, true));
                __write_number($('input#hidden_customer_due'), result.customer_due);

                var account_balances = result.account_balances;
                $('table#trial_balance_table tbody#account_balances_details').html('');
                for (var key in account_balances) {
                    var accnt_bal = __currency_trans_from_en(result.account_balances[key]);
                    var accnt_bal_with_sym = __currency_trans_from_en(result.account_balances[key], true);
                    var account_tr = '<tr><td class="pl-20-td">' + key + ':</td><td><input type="hidden" class="credit" value="' + accnt_bal + '">' + accnt_bal_with_sym + '</td><td>&nbsp;</td></tr>';
                    $('table#trial_balance_table tbody#account_balances_details').append(account_tr);
                }

                var capital_account_details = result.capital_account_details;
                $('table#trial_balance_table tbody#capital_account_balances_details').html('');
                for (var key in capital_account_details) {
                    var accnt_bal = __currency_trans_from_en(result.capital_account_details[key]);
                    var accnt_bal_with_sym = __currency_trans_from_en(result.capital_account_details[key], true);
                    var account_tr = '<tr><td class="pl-20-td">' + key + ':</td><td><input type="hidden" class="credit" value="' + accnt_bal + '">' + accnt_bal_with_sym + '</td><td>&nbsp;</td></tr>';
                    $('table#trial_balance_table tbody#capital_account_balances_details').append(account_tr);
                }

                var total_debit = 0;
                var total_credit = 0;
                $('input.debit').each( function(){
                    total_debit += __read_number($(this));
                });
                $('input.credit').each( function(){
                    total_credit += __read_number($(this));
                });

                $('span#total_debit').text(__currency_trans_from_en(total_debit, true));
                $('span#total_credit').text(__currency_trans_from_en(total_credit, true));
            }
        });
    }
</script>

@endsection