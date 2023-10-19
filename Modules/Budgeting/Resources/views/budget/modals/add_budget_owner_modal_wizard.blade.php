<!-- Add Budget Owner Modal -->
<div class="modal fade" id="budgetOwner" tabindex="-1" role="dialog" aria-labelledby="budgetOwnerLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="budgetOwnerLabel">
                    {{-- {{ trans('accounting::lang.settings') }} --}}
                    Create Budget
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            {{-- <form method="post" action="{{ url('budgeting/budget/store_financial_year_start') }}">
                @csrf
            </form> --}}

            <form id="regForm" action="">
                <!-- One "tab" for each step in the form: -->
                <div class="tab">
                   <div class="form-group">
                        <h3 class="col-form-label" for="business_unit">BUDGET TYPE</h3>
                        <p>Please Select your budget type</p>
                        <div>
                            <select class="form-control" name="business_unit" id="business_unit">
                                <option selected>-- Select Budget Type --</option>
                                <option value="1">Advance</option>
                                <option value="2">Vendor Payment</option>
                                <option value="3">Other Budget</option>
                            </select>
                        </div>
                    </div>
                </div>
            
                <div class="tab">
                  <div class="form-group">
                  <h3 class="col-form-label" for="business_unit">INVOICE TYPE</h3>
                  <p>Please select your invoice type</p>
                  <div>
                    <select class="form-control" name="business_unit" id="business_unit">
                      <option selected>-- Select Invoice Type --</option>
                      <option value="1">All</option>
                      <option value="2">Split Bill</option>
                      <option value="3">Other Budget</option>
                    </select>
                  </div>
                </div>
                </div>
            
                <div class="tab">
                  <div class="form-group">
                    <h3 class="col-form-label" for="business_unit">BUDGET ACCOUNT</h3>
                    <p>Please select budget account</p>
                    <div>
                      <select class="form-control" name="business_unit" id="business_unit">
                        <option selected>-- Select Budget Account --</option>
                        <option value="1">Expense</option>
                        <option value="2">Wages</option>
                  
                      </select>
                    </div>
                  </div>
                </div>
            
                <div class="tab">
                  <div class="form-group">
                    <h3 class="col-form-label" for="business_unit">DESCRIPTIONS</h3>
                    <p>Please fill description</p>
                    <div class="form-group">
                      <textarea class="form-control" id="exampleFormControlTextarea1" rows="3"></textarea>
                    </div>
                  </div>
                </div>
            
                <div style="overflow:auto;">
                    <div style="float:right;">
                        <button type="button" class="btn btn-secondary" id="prevBtn" onclick="nextPrev(-1)">Previous</button>
                        <button type="button" class="btn btn-primary" id="nextBtn" onclick="nextPrev(1)">Next</button>
                    </div>
                </div>
            
                <!-- Circles which indicates the steps of the form: -->
                <div style="text-align:center;margin-top:40px;">
                    <span class="step"></span>
                    <span class="step"></span>
                    <span class="step"></span>
                    <span class="step"></span>
                </div>
            
            </form>

        </div>
    </div>
</div>

<style>
   
</style>

<script>
    var currentTab = 0; // Current tab is set to be the first tab (0)
    showTab(currentTab); // Display the current tab

function showTab(n) {
  // This function will display the specified tab of the form ...
  var x = document.getElementsByClassName("tab");
  x[n].style.display = "block";
  // ... and fix the Previous/Next buttons:
  if (n == 0) {
    document.getElementById("prevBtn").style.display = "none";
  } else {
    document.getElementById("prevBtn").style.display = "inline";
  }
  if (n == (x.length - 1)) {
    document.getElementById("nextBtn").innerHTML = "Submit";
  } else {
    document.getElementById("nextBtn").innerHTML = "Next";
  }
  // ... and run a function that displays the correct step indicator:
  fixStepIndicator(n)
}

function nextPrev(n) {
  // This function will figure out which tab to display
  var x = document.getElementsByClassName("tab");
  // Exit the function if any field in the current tab is invalid:
  if (n == 1 && !validateForm()) return false;
  // Hide the current tab:
  x[currentTab].style.display = "none";
  // Increase or decrease the current tab by 1:
  currentTab = currentTab + n;
  // if you have reached the end of the form... :
  if (currentTab >= x.length) {
    //...the form gets submitted:
    document.getElementById("regForm").submit();
    return false;
  }
  // Otherwise, display the correct tab:
  showTab(currentTab);
}

function validateForm() {
  // This function deals with validation of the form fields
  var x, y, i, valid = true;
  x = document.getElementsByClassName("tab");
  y = x[currentTab].getElementsByTagName("input");
  // A loop that checks every input field in the current tab:
  for (i = 0; i < y.length; i++) {
    // If a field is empty...
    if (y[i].value == "") {
      // add an "invalid" class to the field:
      y[i].className += " invalid";
      // and set the current valid status to false:
      valid = false;
    }
  }
  // If the valid status is true, mark the step as finished and valid:
  if (valid) {
    document.getElementsByClassName("step")[currentTab].className += " finish";
  }
  return valid; // return the valid status
}

function fixStepIndicator(n) {
  // This function removes the "active" class of all steps...
  var i, x = document.getElementsByClassName("step");
  for (i = 0; i < x.length; i++) {
    x[i].className = x[i].className.replace(" active", "");
  }
  //... and adds the "active" class to the current step:
  x[n].className += " active";
}
</script>
