<?php

namespace Modules\Budgeting\Entities;

use App\Attachment;
use App\BudgetApprovalHistory;
use App\BudgetType;
use App\BusinessEntities;
use App\BusinessUnits;
use App\FtaStatus;
use App\InvoiceType;
use App\TransactionPayment;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Modules\Accounting\Entities\Budget;
use Modules\Budgeting\Entities\BudgetApprovals;
use Modules\Accounting\Entities\BusinessLocation;
use Modules\Accounting\Entities\Category;
use Modules\Accounting\Entities\ChartOfAccount;
use Modules\Accounting\Entities\Contact;
use Modules\Accounting\Entities\ExpenseCategory;
use Modules\Accounting\Entities\TaxRate;
use Modules\Accounting\Entities\Transaction;
use Modules\Accounting\Entities\User;

class BudgetRequests extends Model
{
    use Notifiable, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'budget_requests';

    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = ['id'];

    // protected $fillable = ['*'];

    public function approval(): BelongsToMany
    {
        return $this->belongsToMany(__CLASS__, 'budget_approvals', 'budget_id', 'id');
    }

    public function budgetApprovals(): HasMany
    {
        return $this->hasMany(BudgetApprovals::class, 'budget_id', 'id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function codeOfAccount(): BelongsTo
    {
        return $this->belongsTo(ChartOfAccount::class, 'coa');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function businessLocation(): BelongsTo
    {
        return $this->belongsTo(BusinessLocation::class, 'business_entities_id');
    }

    public function businessSite(): BelongsTo
    {
        return $this->belongsTo(BusinessEntities::class, 'business_sites_id');
    }

    public function expenseCategory(): BelongsTo
    {
        return $this->belongsTo(ExpenseCategory::class, 'expense_id');
    }

    public function invoiceTypes(): BelongsTo
    {
        return  $this->belongsTo(InvoiceType::class, 'invoice_type', 'id');
    }

    public function budgetTypes(): BelongsTo
    {
        return  $this->belongsTo(BudgetType::class, 'budget_type', 'id');
    }

    public function businessUnit(): BelongsTo
    {
        return $this->belongsTo(BusinessUnits::class, 'business_units_id');
    }

    public function taxRate(): BelongsTo
    {
        return $this->belongsTo(TaxRate::class, 'tax_rate_id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'ref_no', 'budget_no');
    }

    public function transactionPayments(): HasManyThrough
    {
        return $this->hasManyThrough(
            TransactionPayment::class,
            Transaction::class,
            'ref_no',
            'transaction_id',
            'budget_no',
            'id'
        );
    }

    public function budgetApproval(): HasOne
    {
        return $this->hasOne(BudgetApprovals::class, 'budget_id', 'id');
    }

    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class, 'vendor_id', 'id');
    }

    public function userContact(): BelongsTo
    {
        return $this->belongsTo(User::class, 'employee_vendor_id', 'id');
    }

    public function budgetReject(): HasOne
    {
        return $this->hasOne(BudgetApprovalHistory::class, 'budget_id', 'id');
    }

    public function scopeGetBudgetReject(Builder $builder, $column): Builder
    {
        return $builder->with(['budgetReject' => function ($query) use ($column) {
            return $query->where($column, 4);
        }]);
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(Attachment::class, 'transactional_id', 'id');
    }

    public static function recipient($ids): ?User
    {
        if (!blank($ids)) {
            return User::whereIn('id', json_decode($ids));
        }
        return null;
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Contact::class, 'vendor_id')
            ->withDefault([
                'id' => 1
            ]);
    }

    public function chartOfAccount(): belongsTo
    {
        return $this->belongsTo(ChartOfAccount::class, 'coa', 'id');
    }

    public function getActualAttribute()
    {
        $this->transactions->where('type', 'expense');
    }

    public function budget(): HasOne
    {
        return $this->hasOne(Budget::class, 'chart_of_account_id', 'coa');
    }

    public function budgetRequestDetails(): HasMany
    {
        return $this->hasMany(BudgetRequestDetail::class, 'budget_request_id', 'id');
    }

    public function ftaStatuses(): belongsTo
    {
        return $this->belongsTo(FtaStatus::class, 'status_fta_id', 'status_id');
    }

    public function scopeFromUserDepartments(Builder $builder): Builder
    {
        if (!auth()->user()->can_access_all_departments) {
            return $builder->where('budget_requests.category_id', auth()->user()->essentials_department_id);
        }

        return $builder;
    }
}
