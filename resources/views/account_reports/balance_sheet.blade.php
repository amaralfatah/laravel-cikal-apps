@extends('layouts.app')
@section('title', __( 'account.balance_sheet' ))

@section('content')

<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>@lang( 'account.balance_sheet')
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
                        {!! Form::label('bal_sheet_location_id', __('purchase.business_location') . ':') !!}
                        {!! Form::select('bal_sheet_location_id', $business_locations, null, ['class' => 'form-control select2', 'style' => 'width:100%;']) !!}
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
            <h3 class="box-title">{{session()->get('business.name')}} - @lang( 'account.balance_sheet') - <span id="hidden_date">{{@format_date('now')}}</span></h3>
        </div>
        <div class="box-body">
            <table class="table table-border-center no-border table-pl-12">
                <thead>
                    <tr class="bg-gray">
                        <th>@lang( 'account.liability')</th>
                        <th>@lang( 'account.assets')</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <table class="table">
                                <tr>
                                    <th>@lang('account.supplier_due'):</th>
                                <td>
                                    <input type="hidden" id="hidden_supplier_due" class="liability">
                                    <span class="remote-data" id="supplier_due">
                                        <i class="fas fa-sync fa-spin fa-fw"></i>
                                    </span>
                                </td>
                                </tr>
                            </table>
                        </td>
                        <td>
                            <table class="table" id="assets_table">
                                <tbody>
                                    <tr>
                                        <th>@lang('account.customer_due'):</th>
                                        <td>
                                            <input type="hidden" id="hidden_customer_due" class="asset">
                                            <span class="remote-data" id="customer_due">
                                                <i class="fas fa-sync fa-spin fa-fw"></i>
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>@lang('report.closing_stock'):</th>
                                        <td>
                                            <input type="hidden" id="hidden_closing_stock" class="asset">
                                            <span class="remote-data" id="closing_stock">
                                                <i class="fas fa-sync fa-spin fa-fw"></i>
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th colspan="2">@lang('account.account_balances'):</th>
                                    </tr>
                                </tbody>
                                <tbody id="account_balances" class="pl-20-td">
                                    <tr><td colspan="2"><i class="fas fa-sync fa-spin fa-fw"></i></td></tr>
                                </tbody>
                                {{--
                                <tbody>
                                    <tr>
                                        <th colspan="2">@lang('account.capital_accounts'):</th>
                                    </tr>
                                </tbody>
                                <tbody id="capital_account_balances" class="pl-20-td">
                                    <tr><td colspan="2"><i class="fas fa-sync fa-spin fa-fw"></i></td></tr>
                                </tbody>
                                --}}
                            </table>
                        </td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr class="bg-gray">
                        <td>
                            <table class="table bg-gray mb-0 no-border">
                                <tr>
                                    <th>
                                        @lang('account.total_liability'): 
                                    </th>
                                    <td>
                                        <span id="total_liabilty"><i class="fas fa-sync fa-spin fa-fw"></i></span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                        <td>
                            <table class="table bg-gray mb-0 no-border">
                                <tr>
                                    <th>
                                        @lang('account.total_assets'): 
                                    </th>
                                    <td>
                                        <span id="total_assets"><i class="fas fa-sync fa-spin fa-fw"></i></span>
                                    </td>
                                </tr>
                            </table>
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
            const colWidth = tableWidth / 2;

            // Get the data from existing table
            const supplier_due = document.getElementById('supplier_due').textContent;
            const customer_due = document.getElementById('customer_due').textContent;
            const closing_stock = document.getElementById('closing_stock').textContent;
            const total_liability = document.getElementById('total_liabilty').textContent;
            const total_assets = document.getElementById('total_assets').textContent;

            // Helper function to calculate text width
            const getTextWidth = (text, fontSize, fontStyle) => {
                pdf.setFontSize(fontSize);
                pdf.setFont('helvetica', fontStyle);
                return pdf.getTextWidth(text);
            };

            // Set font style for title
            pdf.setFont('helvetica', 'bold');
            pdf.setFontSize(16);
            
            // Add title
            pdf.text('Balance Sheet', pageWidth / 2, 15, { align: 'center' });
            
            // Set font for content
            pdf.setFontSize(10);
            pdf.setFont('helvetica', 'normal');

            // Define table structure
            const startY = 25;
            const cellPadding = 5;
            const rowHeight = 8;

            // Function to format amount position
            const formatAmountPosition = (label, amount, startX, y, width) => {
                const labelWidth = getTextWidth(label, 10, 'normal');
                const amountWidth = getTextWidth(amount, 10, 'normal');
                const availableSpace = width - cellPadding * 2;
                const xPos = startX + width - amountWidth - cellPadding;
                
                pdf.text(label, startX + cellPadding, y);
                pdf.text(amount, xPos, y);
            };

            // Draw header
            pdf.setFillColor(240, 240, 240);
            pdf.rect(margins, startY, colWidth, rowHeight, 'F');
            pdf.rect(margins + colWidth, startY, colWidth, rowHeight, 'F');
            
            pdf.setFont('helvetica', 'bold');
            pdf.text('Liability', margins + cellPadding, startY + 5);
            pdf.text('Assets', margins + colWidth + cellPadding, startY + 5);

            // Draw content
            let currentY = startY + rowHeight;

            // Liability section
            pdf.setFont('helvetica', 'normal');
            pdf.rect(margins, currentY, colWidth, rowHeight);
            formatAmountPosition('Supplier Due:', supplier_due, margins, currentY + 5, colWidth);

            // Assets section
            pdf.rect(margins + colWidth, currentY, colWidth, rowHeight);
            formatAmountPosition('Customer Due:', customer_due, margins + colWidth, currentY + 5, colWidth);

            currentY += rowHeight;

            // Closing stock row
            pdf.rect(margins + colWidth, currentY, colWidth, rowHeight);
            formatAmountPosition('Closing Stock:', closing_stock, margins + colWidth, currentY + 5, colWidth);

            currentY += rowHeight;

            // Account balances
            const accountBalances = document.getElementById('account_balances');
            const accounts = accountBalances.getElementsByTagName('tr');
            
            pdf.setFont('helvetica', 'bold');
            pdf.text('Account Balances:', margins + colWidth + cellPadding, currentY + 5);
            currentY += rowHeight;
            
            pdf.setFont('helvetica', 'normal');
            Array.from(accounts).forEach(account => {
                if (account.cells.length > 1) {
                    pdf.rect(margins + colWidth, currentY, colWidth, rowHeight);
                    const accountName = account.cells[0].textContent.trim();
                    const accountValue = account.cells[1].textContent.trim();
                    formatAmountPosition(accountName, accountValue, margins + colWidth, currentY + 5, colWidth);
                    currentY += rowHeight;
                }
            });

            // Total section
            currentY = Math.max(currentY, startY + 100); // Ensure enough space for totals
            
            // Draw total row with background
            pdf.setFillColor(240, 240, 240);
            pdf.rect(margins, currentY, colWidth, rowHeight, 'F');
            pdf.rect(margins + colWidth, currentY, colWidth, rowHeight, 'F');
            
            // Add total values
            pdf.setFont('helvetica', 'bold');
            formatAmountPosition('Total Liability:', total_liability, margins, currentY + 5, colWidth);
            formatAmountPosition('Total Assets:', total_assets, margins + colWidth, currentY + 5, colWidth);

            // Add borders to the whole table
            pdf.rect(margins, startY, colWidth, currentY - startY + rowHeight);
            pdf.rect(margins + colWidth, startY, colWidth, currentY - startY + rowHeight);

            // Add page number if needed
            if (currentY > pageHeight - margins) {
                pdf.setFont('helvetica', 'normal');
                pdf.setFontSize(8);
                pdf.text('Page 1', pageWidth / 2, pageHeight - 10, { align: 'center' });
            }

            // Save PDF
            pdf.save('balance_sheet.pdf');
        });
        //Date picker
        $('#end_date').datepicker({
            autoclose: true,
            format: datepicker_date_format
        });
        update_balance_sheet();

        $('#end_date').change( function() {
            update_balance_sheet();
            $('#hidden_date').text($(this).val());
        });
        $('#bal_sheet_location_id').change( function() {
            update_balance_sheet();
        });
    });

    function update_balance_sheet(){
        var loader = '<i class="fas fa-sync fa-spin fa-fw"></i>';
        $('span.remote-data').each( function() {
            $(this).html(loader);
        });

        $('table#assets_table tbody#account_balances').html('<tr><td colspan="2"><i class="fas fa-sync fa-spin fa-fw"></i></td></tr>');
        $('table#assets_table tbody#capital_account_balances').html('<tr><td colspan="2"><i class="fas fa-sync fa-spin fa-fw"></i></td></tr>');

        var end_date = $('input#end_date').val();
        var location_id = $('#bal_sheet_location_id').val()
        $.ajax({
            url: "{{action([\App\Http\Controllers\AccountReportsController::class, 'balanceSheet'])}}?end_date=" + end_date + '&location_id=' + location_id, 
            dataType: "json",
            success: function(result){
                $('span#supplier_due').text(__currency_trans_from_en(result.supplier_due, true));
                __write_number($('input#hidden_supplier_due'), result.supplier_due);

                $('span#customer_due').text(__currency_trans_from_en(result.customer_due, true));
                __write_number($('input#hidden_customer_due'), result.customer_due);

                $('span#closing_stock').text(__currency_trans_from_en(result.closing_stock, true));
                __write_number($('input#hidden_closing_stock'), result.closing_stock);
                var account_balances = result.account_balances;
                $('table#assets_table tbody#account_balances').html('');
                for (var key in account_balances) {
                    var accnt_bal = __currency_trans_from_en(result.account_balances[key]);
                    var accnt_bal_with_sym = __currency_trans_from_en(result.account_balances[key], true);
                    var account_tr = '<tr><td class="pl-20-td">' + key + ':</td><td><input type="hidden" class="asset" value="' + accnt_bal + '">' + accnt_bal_with_sym + '</td></tr>';
                    $('table#assets_table tbody#account_balances').append(account_tr);
                }
                var capital_account_details = result.capital_account_details;
                $('table#assets_table tbody#capital_account_balances').html('');
                for (var key in capital_account_details) {
                    var accnt_bal = __currency_trans_from_en(result.capital_account_details[key]);
                    var accnt_bal_with_sym = __currency_trans_from_en(result.capital_account_details[key], true);
                    var account_tr = '<tr><td class="pl-20-td">' + key + ':</td><td><input type="hidden" class="asset" value="' + accnt_bal + '">' + accnt_bal_with_sym + '</td></tr>';
                    $('table#assets_table tbody#capital_account_balances').append(account_tr);
                }


                var total_liabilty = 0;
                var total_assets = 0;
                $('input.liability').each( function(){
                    total_liabilty += __read_number($(this));
                });
                $('input.asset').each( function(){
                    total_assets += __read_number($(this));
                });

                $('span#total_liabilty').text(__currency_trans_from_en(total_liabilty, true));
                $('span#total_assets').text(__currency_trans_from_en(total_assets, true));
                
            }
        });
    }
</script>

@endsection