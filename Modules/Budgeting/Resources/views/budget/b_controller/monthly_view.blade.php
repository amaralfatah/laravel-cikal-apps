
    <br>
    <div class="table-responsive">
        <table class="table table-bordered table-striped datatable" id="transfers_table">
            <thead>
                <tr>
                    <th>Month</th>
                    <th>Budget</th>
                    <th>Actual</th>
                    <th>Difference</th>
                    <th>% Budget</th>
                 
                </tr>
            </thead>
            <tbody>
               <tr>
                    <td>Januari</td>
                    <td>150.000.000</td>
                    <td>170.000.000</td>
                    <td>20.000.000</td>
                    <td>
                        <div class="w3-light-grey">
                            <div class="w3-darkblue">
                                <span class="text-progress">75%</span>
                            </div>
                        </div>
                    </td>
               </tr>
               <tr>
                    <td>Februari</td>
                    <td>200.000.000</td>
                    <td>170.000.000</td>
                    <td style="color: red">(20.000.000)</td>
                    <td>
                        <div class="w3-light-grey">
                            <div class="w3-darkblue" style="background-color: orange!important;width: 50%">
                                <span class="text-progress">50%</span>
                            </div>
                        </div>
                    </td>
               </tr>
               <tr>
                    <td>Maret</td>
                    <td>150.000.000</td>
                    <td>170.000.000</td>
                    <td>20.000.000</td>
                    <td>
                        <div class="w3-light-grey">
                            <div class="w3-darkblue">
                                <span class="text-progress">75%</span>
                            </div>
                        </div>
                    </td>
                </tr>
            </tbody>
            <tfoot>
                <tr>
                    <th>Total</th>
                    <th>3.240.000.000</th>
                    <th>3.240.000.000</th>
                    <th>240.000.000</th>
                    <th></th>
                
                </tr>
            </tfoot>
        </table>
    </div>


@include('accounting::budget.modals.edit_monthly_modal')
