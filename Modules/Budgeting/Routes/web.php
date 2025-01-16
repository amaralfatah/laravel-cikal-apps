<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// use Illuminate\Routing\Route;
use Illuminate\Support\Facades\Route;
use Modules\Budgeting\Http\Controllers\BudgetingController;
use Modules\Budgeting\Http\Controllers\BudgetingSettingsController;

// Route::middleware('web', 'authh', 'auth', 'SetSessionData', 'language', 'timezone', 'AdminSidebarMenu')->prefix('budget')->group(function () {
Route::group(['middleware' => ['web', 'authh', 'auth', 'SetSessionData', 'language', 'timezone', 'AdminSidebarMenu'], 'prefix' => 'budget'], function () {
    Route::get('/', 'BudgetingController@index');
    Route::get('/requests', 'BudgetingController@owner');
    Route::get('/create-budget-request', 'BudgetingController@createBudgetRequest');
    Route::get('/get-dashboard-data', [BudgetingController::class, 'dashboardBudgeting']);
    Route::get('install', 'InstallController@index');
    Route::get('/install/uninstall', [Modules\Budgeting\Http\Controllers\InstallController::class, 'uninstall']);
    Route::get('/install/update', [Modules\Budgeting\Http\Controllers\InstallController::class, 'update']);
    Route::get('set-local', []);
    Route::get('/get-business-sites/{id}', [BudgetingController::class, 'getBusinessUnits'])->name('business.get-business-units');
    Route::post('budget-requests/save', [BudgetingController::class, 'store']);
    Route::get('budget-requests/download/{id}', [BudgetingController::class, 'downloads']);
    Route::post('budget-requests/setting', [BudgetingController::class, 'setting']);
    Route::get('budget-requests/create', [BudgetingController::class, 'create']);
    Route::get('budget-requests/change-status/{id}', [BudgetingController::class, 'changeStatus']);
    Route::put('budget-requests/update-status/{id}', [BudgetingController::class, 'updateStatus']);
    Route::get('budget-requests/show-details/{id}', [BudgetingController::class, 'showDetails']);
    Route::get('budget-requests/show-detail-treasury/{id}', [BudgetingController::class, 'showDetailsTreasury']);
    Route::get('budget-requests/show-details-data-verification/{id}', [BudgetingController::class, 'showDetailsDataVerification']);
    Route::get('/budget/{id}/edit', 'BudgetController@edit')->name('edit');
    Route::get('/amount-and-qty', [BudgetingController::class, 'getAmountAndQty']);
    Route::get('/get-expense-by-category', [BudgetingController::class, 'getExpenseByCategory']);
    Route::get('/get-expense-budget', [BudgetingController::class, 'getExpenseBudget']);
    Route::get('/get-department-options', [BudgetingController::class, 'getDepartmentOptions']);
    Route::get('/get-max-amount', [BudgetingController::class, 'getMaxAmount']);
    Route::get('/get-business-units-by-budget-plans', [BudgetingController::class, 'getBusinessUnitsByBudgetPlans']);

    // -- update budget requests by creator, owner
    Route::get('requests/update/creator/{id}', [BudgetingController::class, 'changeStatusApprovalCreator']);
    Route::post('request/approveReject/bulk/creator', [BudgetingController::class, 'approveRejectBulkCreator']);
    Route::post('request/approveReject/bulk/owner', [BudgetingController::class, 'approveRejectBulkOwner']);
    Route::post('request/approveReject/bulk/controller', [BudgetingController::class, 'approveRejectBulkController']);
    Route::post('request/delete/bulk', [BudgetingController::class, 'deleteBulk']);
    Route::get('requests/update/owner/{id}', [BudgetingController::class, 'changeStatusApprovalOwner']);
    Route::get('requests/update/controller/{id}', [BudgetingController::class, 'changeStatusApprovalController']);
    Route::get('requests/update/tax-rate/{id}', [BudgetingController::class, 'changeTaxRate']);
    Route::get('requests/update/upload-attachments/{id}', [BudgetingController::class, 'uploadAttachments']);
    Route::post('requests/update/save-attachments/{id}', [BudgetingController::class, 'saveAttachments']);
    Route::put('requests/update/creator/{id}', [BudgetingController::class, 'updateStatusCreator']);
    Route::put('requests/update/owner/{id}', [BudgetingController::class, 'updateStatusOwner']);
    Route::put('requests/update/controller/{id}', [BudgetingController::class, 'updateStatusController']);
    Route::put('requests/update/tax-rate/{id}', [BudgetingController::class, 'updateTaxRate']);
    Route::put('requests/update/budget/{id}', [BudgetingController::class, 'updateBudget']);
    Route::put('requests/update/budget-bill-detail-treasury/{id}', [BudgetingController::class, 'upddateBudgetBillDetailTreasury']);
    Route::put('requests/update/budget/data-verification/{id}', [BudgetingController::class, 'updateBudgetDataVerification']);
    Route::get('buget/{id}/edit', [BudgetingController::class, 'edit']);

    // Coa
    Route::get('coa-lists', [BudgetingController::class, 'getChartOfAccounts']);
    Route::get('/get-chart-of-account-options', [BudgetingController::class, 'getChartOfAccountOptions']);
    Route::get('/get-sub-chart-of-account-options', [BudgetingController::class, 'getSubChartOfAccountOptions']);
    Route::get('/get-coa-default-sub-option', [BudgetingController::class, 'getCoaDefaultSubOption']);

    //Budget Dashboard
    Route::prefix('dashboard')->group(function () {
        Route::get('/', [BudgetingController::class, 'index']);
        Route::post('update_monthly_budget', 'BudgetController@update_monthly_budget');
        Route::post('update_quarterly_budget', 'BudgetController@update_quarterly_budget');
        Route::post('update_yearly_budget', 'BudgetController@update_yearly_budget');
        Route::post('store_financial_year_start', 'BudgetController@store_financial_year_start');
    });

    // -- Settings
    Route::prefix('settings')->group(function () {
        Route::get('/', [BudgetingSettingsController::class, 'index']);
        Route::post('store', [BudgetingSettingsController::class, 'store']);
    });

    // -- Settings
    Route::prefix('plans')->group(function () {
        Route::get('/', [BudgetingController::class, 'plan']);
//        Route::post('/create', [BudgetingController::class, 'createPlan']);
        Route::get('/view', [BudgetingController::class, 'viewPlan']);
        Route::get('/edit', [BudgetingController::class, 'editPlan']);
        Route::get('/approve', [BudgetingController::class, 'approvePlan']);
        Route::post('/show/modal/update-status', [BudgetingController::class, 'changeStatusApprovalBudgetController']);
        Route::get('/show/modal/update-status-plan-list', [BudgetingController::class, 'changeStatusApprovalBudgetControllerPlanList']);
        Route::post('/update-status', [BudgetingController::class, 'updateStatusPlan']);
        Route::get('/detail', [BudgetingController::class, 'getBudgetPlanDetailId']);
        Route::get('/already-insert', [BudgetingController::class, 'getBudgetPlanDetailAlreadyInsert']);
        Route::post('/insert-one', [BudgetingController::class, 'insertOne']);
        Route::post('/insert-bulk', [BudgetingController::class, 'insertBulk']);
        Route::put('/update-grid-row', [BudgetingController::class, 'updateGridRow']);
        Route::get('/reload-rejected', [BudgetingController::class, 'getBudgetPlanRejected']);

        //        Route::post('store', [BudgetingSettingsController::class, 'store']);
    });

    Route::get('/listBudgetPlan', [BudgetingController::class, 'listBudgetPlan']);
    Route::get('/dataVerification', [BudgetingController::class, 'dataVerification']);
});
