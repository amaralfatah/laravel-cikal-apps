<?php

namespace Database\Seeders;

use App\Attachment;
use App\BudgetApprovalHistory;
use App\Transaction;
use App\TransactionPayment;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Modules\Accounting\Entities\Budget;
use Modules\Accounting\Entities\JournalEntry;
use Modules\Budgeting\Entities\BudgetApprovals;
use Modules\Budgeting\Entities\BudgetDetail;
use Modules\Budgeting\Entities\BudgetRequestDetail;
use Modules\Budgeting\Entities\BudgetRequests;

class CleanDatabase extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \Schema::disableForeignKeyConstraints();
        Attachment::truncate();//attachment
        Budget::truncate();//budget
        BudgetDetail::truncate();//budgget detail
        BudgetRequestDetail::truncate();//budget request detail
        BudgetRequests::truncate();// budget request
        BudgetApprovals::truncate();//	budget approval
        BudgetApprovalHistory::truncate();//budget approval history
        Transaction::truncate();//	transaction
        TransactionPayment::truncate();//	transaction payment
        JournalEntry::truncate();//	journal enties
        \Schema::enableForeignKeyConstraints();
    }
}
