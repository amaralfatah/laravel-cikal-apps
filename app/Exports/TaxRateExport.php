<?php

namespace App\Exports;

use Illuminate\Database\Eloquent\Builder;
use Modules\Budgeting\Entities\BudgetRequests;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;


class TaxRateExport implements FromArray, WithColumnFormatting
{
	public function array(): array
	{
		$budgetRequests = BudgetRequests::query()
			->whereHas('transactions', function (Builder $query) {
				$query->where('business_id', 1);
			})
			->whereHas('contact')
			->whereHas('taxRate')
			->whereHas('businessSite')
			->whereHas('codeOfAccount')
			->with(['transactions', 'contact', 'taxRate', 'businessSite', 'codeOfAccount'])
			->get();
		
		$tax_rate_array = [ [ 'No.', 'WHT Date', 'Nama Penerima Penghasilan', 'NPWP', 'NIK', 'WHT Art', 'Tax Object Code', 'Description', 'Tax Base', 'Tax Rate', 'Tax Deduction', 'VAT', 'Tax Invoice No.', 'VAT Credited', 'Net Paid', 'Invoice / Document No.', 'Invoice / Document Date', 'Paid Date', 'Site/Location', 'COA Expense' ] ];

		foreach ($budgetRequests as $budgetRequest) {
			$amountNPWP = $budgetRequest->taxRate ? $budgetRequest->taxRate->amount * $budgetRequest->amount : 0;
			$amountNonNPWP = $budgetRequest->taxRate ? $budgetRequest->taxRate->amount_non_npwp * $budgetRequest->amount : 0;

			$transaction_arr = [
				$budgetRequest->transactions->first()->id,
				Date::stringToExcel($budgetRequest->transactions->first()->transaction_date),
				$budgetRequest->contact->supplier_business_name == null ? $budgetRequest->contact->name ?? '' : $budgetRequest->contact->supplier_business_name ?? '',
				$budgetRequest->contact->tax_number, // $budgetRequest->contact->is_npwp == 1 ? $budgetRequest->contact->tax_number : '',
				$budgetRequest->contact->tax_number,  // $budgetRequest->contact->is_npwp == 0 ?$budgetRequest->contact->tax_number : '',
				$budgetRequest->taxRate->name,
				$budgetRequest->taxRate->tax_object_code,
				$budgetRequest->desc,
				$budgetRequest->amount,
				$budgetRequest->contact->is_npwp == 1 ? $budgetRequest->taxRate->amount * 100 .'%' : $budgetRequest->taxRate->amount_non_npwp * 100 .'%',
				$budgetRequest->contact->is_npwp == 1 ? $amountNPWP : $amountNonNPWP,
				$budgetRequest->taxRate->amount, //VAT -> amount dari table tax
				$budgetRequest->budget_no, // Tax Invoice NO
				$budgetRequest->taxRate->amount_non_npwp, //VAT Creditd
				$budgetRequest->transactions->first()->final_total,
				$budgetRequest->budget_no, //Invoice / Document No. -> budget no
				Date::stringToExcel($budgetRequest->created_at), //Invoice / Document Date -> budget date
				Date::stringToExcel($budgetRequest->transactions->first()->transaction_date), //Paid Date -> transaksi date
				$budgetRequest->businessSite->name,
				$budgetRequest->codeOfAccount->name,
			];

			$tax_rate_array[] = $transaction_arr;
		}
		// dd($tax_rate_array);
	
		return $tax_rate_array;
	}

	public function columnFormats(): array
    {
        return [
			'B' => NumberFormat::FORMAT_DATE_DDMMYYYY,
			'Q' => NumberFormat::FORMAT_DATE_DDMMYYYY,
			'R' => NumberFormat::FORMAT_DATE_DDMMYYYY,
            'D' => NumberFormat::FORMAT_NUMBER,
			'E' => NumberFormat::FORMAT_NUMBER,
			'I' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
			'K' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
			'O' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
        ];
    }
}
