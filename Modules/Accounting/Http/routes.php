<?php

use Illuminate\Support\Facades\Route;
use Modules\Accounting\Http\Controllers\ChartOfAccountController;
use Modules\Accounting\Http\Controllers\CoaSubController;

Route::group([
    'middleware' => ['web', 'authh', 'auth', 'SetSessionData', 'language', 'timezone', 'AdminSidebarMenu', 'CheckUserLogin'],
    'prefix' => 'accounting',
    'namespace' => 'Modules\Accounting\Http\Controllers'
], function () {
    Route::get('/install', 'InstallController@index');
    Route::post('/install', 'InstallController@install');
    Route::get('/install/uninstall', 'InstallController@uninstall');
    Route::get('/install/update', 'InstallController@update');

    /** Dashboard Routes */
    Route::prefix('dashboard')->group(function () {
        Route::get('/', 'DashboardController@index')->name('accounting.dashboard.index');
        Route::get('get_totals', 'DashboardController@get_totals');
    });

    /**Accounting routes */
    /////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    Route::get('trial_balance', 'AccountingController@trial_balance');
    Route::get('ledger', 'AccountingController@ledger');
    Route::get('balance_sheet', 'AccountingController@balance_sheet');
    Route::get('profit_and_loss', 'AccountingController@profit_and_loss');
    Route::get('cash_flow', 'AccountingController@cash_flow');
    Route::get('business-entity-options', 'AccountingController@getBusinessEntityOptions');
    Route::get('business-site-options', 'AccountingController@getBusinessSiteOptions');
    Route::get('business-unit-options', 'AccountingController@getBusinessUnitOptions');
    Route::get('payment-account-options', 'AccountingController@getPaymentAccountOptions');

    //chart of accounts
    Route::prefix('chart_of_account')->group(function () {
        Route::get('/', 'ChartOfAccountController@index')->name('accounting.chart_of_account.index');
        Route::get('get_chart_of_accounts', 'ChartOfAccountController@get_chart_of_accounts');
        Route::get('search-coa', 'ChartOfAccountController@searchCoa');
        Route::get('create', 'ChartOfAccountController@create');
        Route::get('get-chart-of-account-options', 'ChartOfAccountController@getChartOfAccountOptions');
        Route::get('get-account-subtype-options', 'ChartOfAccountController@getAccountSubtypeOptions');
        Route::get('get-account-detail-type-options', 'ChartOfAccountController@getAccountDetailTypeOptions');
        Route::post('store', 'ChartOfAccountController@store');
        Route::get('{id}/show', 'ChartOfAccountController@show');
        Route::get('{id}/journal-entries-table', 'ChartOfAccountController@getCoaJournalEntriesDataTable');
        Route::get('/get-coa-by-id/{id}', 'ChartOfAccountController@getCoaById');
        Route::get('{id}/edit', 'ChartOfAccountController@edit');
        Route::post('{id}/update', 'ChartOfAccountController@update');
        // Route::get('{id}/destroy', 'ChartOfAccountController@destroy');
        Route::post('destroy/{id}', 'ChartOfAccountController@destroy');
        Route::get('export', 'ChartOfAccountController@export');
        Route::get('edit-coa/{id}', [ChartOfAccountController::class, 'editCoa']);
        Route::get('pre-destroy/{id}', [ChartOfAccountController::class, 'preDestroy']);
    });

    // sub coa
    Route::group(['prefix' => 'sub-coa', 'as' => '.sub-coa.'], function () {
        Route::get('show-all/{id}', [CoaSubController::class, 'showAllSubCOA'])->name('sub-coa.show-all');
        Route::put('/update/{id}', [CoaSubController::class, 'update'])->name('sub-coa.update');
        Route::delete('/delete/{id}', [CoaSubController::class, 'destroy'])->name('sub-coa.delete');
        Route::get('/coa-sub', [CoaSubController::class, 'getCoaSubs'])->name('sub-coa.selection');
        Route::get('/coa-sub-fresh', [CoaSubController::class, 'getCoaSubFresh']);
        Route::post('/store', [CoaSubController::class, 'store'])->name('sub-coa.store');
        Route::get('/table-coa-sub', [CoaSubController::class, 'tableCoaSub'])->name('sub-coa.table-coa-sub');
        Route::put('/edit/{id}', [CoaSubController::class, 'edit'])->name('sub-coa.edit');
        Route::get('/get-chart-of-account-options', [CoaSubController::class, 'getChartOfAccountOptions'])->name('sub-coa.chart-of-account-options');
        Route::get('/get-sub-chart-of-account-options', [CoaSubController::class, 'getSubChartOfAccountOptions'])->name('sub-coa.sub-chart-of-account-options');
        Route::get('/get-coa-default-sub-option', [CoaSubController::class, 'getCoaDefaultSubOption'])->name('sub-coa.get-coa-default-sub-option');
        Route::get('/export', [CoaSubController::class, 'export'])->name('export');
    });

    //journal entries
    Route::prefix('journal-entry')->group(function () {
        Route::get('/', 'JournalEntryController@index');
        Route::get('get_journal_entries', 'JournalEntryController@get_journal_entries');
        Route::get('get-chart-of-account-options', 'JournalEntryController@getChartOfAccountOptions');
        Route::get('get-journal-entryid-options', 'JournalEntryController@getJournalEntryIdOptions');
        Route::get('create', 'JournalEntryController@create');
        Route::post('store', 'JournalEntryController@store');
        Route::get('{id}/show', 'JournalEntryController@show');
        Route::put('{id}/update-account', 'JournalEntryController@updateAccount')->name('journal-entry.update-account');
        Route::get('{id}/edit', 'JournalEntryController@edit');
        Route::get('{id}/reverse', 'JournalEntryController@reverse');
        Route::post('{id}/update', 'JournalEntryController@update');
        Route::get('{id}/destroy', 'JournalEntryController@destroy');
        Route::get('get_journal_entry_details/{transaction_number}', 'JournalEntryController@getJournalEntryDetails');
    });

    //Transactions
    Route::prefix('transactions')->group(function () {
        Route::get('sales', 'AccountingTransactionController@sales');
        Route::get('expenses', 'AccountingTransactionController@expenses');
        Route::get('payments', 'AccountingTransactionController@payments');
        Route::get('purchases', 'AccountingTransactionController@purchases');
        Route::post('map_to_chart_of_account', 'AccountingTransactionController@map_to_chart_of_account');

        Route::post('mass-checked', [
            Modules\Accounting\Http\Controllers\AccountingTransactionController::class,
            'massCheckedCoa'
        ]);

        Route::post('mass-approved', [
            Modules\Accounting\Http\Controllers\AccountingTransactionController::class,
            'massCheckedApproved'
        ]);
    });

    //Transfers
    Route::prefix('transfers')->group(function () {
        Route::get('/', 'AccountingController@transfers');
        Route::get('create', 'AccountingController@create_transfer');
        Route::post('store', 'AccountingController@store_transfer');
    });

    //Budget
    Route::prefix('budget')->group(function () {
        Route::get('/', 'BudgetController@index');
        Route::post('update_monthly_budget', 'BudgetController@update_monthly_budget');
        Route::post('update_quarterly_budget', 'BudgetController@update_quarterly_budget');
        Route::post('update_yearly_budget', 'BudgetController@update_yearly_budget');
        Route::post('store_financial_year_start', 'BudgetController@store_financial_year_start');
        Route::post('update_semester_budget', 'BudgetController@updateSemesterBudget');
    });

    //Reconcile
    Route::prefix('reconcile')->group(function () {
        Route::get('/', 'ReconcileController@index')->name('accounting.reconcile.index');
        Route::post('start', 'ReconcileController@start_reconcile');
        Route::post('store', 'ReconcileController@store_reconcile');
        Route::post('undo', 'ReconcileController@undo_reconcile');
    });

    // Debit Note
    Route::prefix('debit-note')->group(function () {
        Route::get('/', 'DebitNoteController@index')->name('debit-note.index');
    });

    Route::prefix('categories')->group(function () {
        Route::get('/', 'ChartOfAccountController@getCategories');
    });

    //Settings
    Route::prefix('settings')->group(function () {
        Route::get('/', 'SettingsController@index');
        Route::post('/save-settings', 'SettingsController@saveSettings');

        Route::prefix('account_subtypes')->group(function () {
            Route::get('/', 'AccountingSettingsController@accountSubtypes');
            Route::get('/table', 'AccountingSettingsController@getAccountSubtypesDataTable');
            Route::get('/get-account-subtype-options', 'AccountingSettingsController@getAccountSubtypeOptions');
            Route::get('/search/{accountType}', 'AccountingSettingsController@accountSubtypeSearchDropdown');
            Route::post('store', 'AccountingSettingsController@storeAccountSubtypes');
            Route::get('{id}/edit', 'AccountingSettingsController@editAccountSubtypes');
            Route::post('{id}/update', 'AccountingSettingsController@updateAccountSubtypes');
            Route::delete('{id}/destroy', 'AccountingSettingsController@destroyAccountSubtypes');
        });

        Route::prefix('detail_types')->group(function () {
            Route::get('/', 'AccountingSettingsController@detailTypes');
            Route::get('/table', 'AccountingSettingsController@getAccountDetailTypesDataTable');
            Route::get('/search/{id}', 'AccountingSettingsController@searchDropdownDeetailTypes');
            Route::post('store', 'AccountingSettingsController@storeDetailTypes');
            Route::get('{id}/edit', 'AccountingSettingsController@editDetailTypes');
            Route::post('{id}/update', 'AccountingSettingsController@updateDetailTypes');
            Route::delete('{id}/destroy', 'AccountingSettingsController@destroyDetailTypes');
        });
    });

    Route::get('business-entities/all', [ChartOfAccountController::class, "getBusinessEntities"]);
    Route::get('business-entities/site-by-entities', [ChartOfAccountController::class, "getSiteByEntities"]);
    Route::get('business-sites/all', [ChartOfAccountController::class, "getAllSites"]);
});

//Media
Route::group(['middleware' => ['web', 'authh', 'auth', 'SetSessionData', 'language', 'timezone', 'AdminSidebarMenu', 'CheckUserLogin'], 'prefix' => 'media', 'namespace' => 'Modules\Accounting\Http\Controllers'], function () {
    Route::post('{id}/download', 'MediaController@download')->name('media.download');
    Route::delete('{id}/delete', 'MediaController@delete')->name('media.delete');
});


Route::group(['middleware' => ['web', 'authh', 'auth', 'SetSessionData', 'language', 'timezone', 'AdminSidebarMenu', 'CheckUserLogin'], 'prefix' => 'report', 'namespace' => 'Modules\Accounting\Http\Controllers'], function () {
    Route::get('accounting', 'ReportController@index');

    //Business Overview
    Route::get('accounting/balance_sheet', 'ReportController@balance_sheet');
    Route::get('accounting/cash_flow', 'ReportController@cash_flow');
    Route::get('accounting/profit_and_loss', 'ReportController@profit_and_loss');

    // Bookkeeping
    Route::get('accounting/ledger', 'ReportController@ledger');
    Route::get('accounting/trial_balance', 'ReportController@trial_balance');
    Route::get('accounting/journal', 'ReportController@journal');

    // Budget
    Route::get('accounting/budget_overview', 'ReportController@budget_overview');

    // Who owes you
    Route::get('accounting/accounts_receivable_ageing_summary', 'ReportController@accounts_receivable_ageing_summary');
    Route::get('accounting/accounts_receivable_ageing_detail', 'ReportController@accounts_receivable_ageing_detail');

    // What you owe
    Route::get('accounting/accounts_payable_ageing_summary', 'ReportController@accounts_payable_ageing_summary');
    Route::get('accounting/accounts_payable_ageing_detail', 'ReportController@accounts_payable_ageing_detail');
});
