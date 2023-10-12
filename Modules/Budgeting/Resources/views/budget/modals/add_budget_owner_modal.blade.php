<!-- Add Budget Owner Modal -->
<div class="modal fade" id="budgetOwner" tabindex="-1" role="dialog" aria-labelledby="budgetOwnerLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="budgetOwnerLabel">
                    {{-- {{ trans('accounting::lang.settings') }} --}}
                    Create Budget Owner
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form method="post" action="{{ url('budgeting/budget/store_financial_year_start') }}">
                @csrf
                <div class="modal-body">
                
                    <div class="form-group">
                        <label class="col-form-label" for="branch">Branch</label>
                        <div >
                            <select class="form-control" name="branch" id="branch">
                              <option selected>Choose branch or type</option>
                              <option value="1">Lebak bulus</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-form-label" for="business_unit">Business Unit</label>
                        <div >
                            <select class="form-control" name="business_unit" id="business_unit">
                              <option selected>Choose Business Unit or type</option>
        
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-form-label" for="dev">Department</label>
                        <div >
                            <select class="form-control" name="dev" id="dev">
                              <option selected>Choose Department or type</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-form-label" for="name">Budget Owner</label>
                        <div >
                            <select class="form-control" name="name" id="name">
                              <option selected>Choose name or type</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-form-label" for="approval">Budget Approval</label>
                        <div >
                            <select class="form-control" name="approval" id="approval">
                              <option selected>Choose Approve or type</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-form-label" for="approval">Access Multi Branch ?</label>
                        <input type="radio" aria-label="Radio button for following text input"/>
                        
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create</button>
                </div>
            </form>

        </div>
    </div>
</div>
