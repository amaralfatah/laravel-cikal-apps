<?php

namespace App\Exports;

use App\Enums\PaymentStatusEnum;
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
			->leftJoin('transactions as tc', 'budget_requests.budget_no', '=', 'tc.ref_no')
			->leftJoin('transaction_payments as tp', 'tc.id', '=', 'tp.transaction_id')
			->whereHas('transactions', function (Builder $query) {
				$query->where('business_id', 1);
			})
			->where('tc.payment_status', PaymentStatusEnum::PAID)
			->whereHas('contact')
			->whereHas('taxRate')
			->whereHas('businessSite')
			->whereHas('codeOfAccount')
			->with(['transactions', 'contact.taxRate', 'taxRate', 'businessSite', 'codeOfAccount'])
			->orderBy('tp.paid_on', 'desc')
			->get();

		$transaction_arr = [];
		$tax_rate_array = [['No.', 'Invoice To', 'WHT Date', 'Nama Penerima Penghasilan', 'NPWP', 'NIK', 'Description',  'WHT Art', 'Tax Object Code', 'Tax Base', 'WHT Tax Rate', 'Tax Deduction', 'VAT', 'Tax Invoice No.', 'VAT Credited', 'Net Paid', 'Invoice / Document No.', 'Invoice / Document Date', 'Paid Date', 'Site/Location', 'COA Expense'], ['PPH']];
		// PPH
		foreach ($budgetRequests as $budgetRequest) {
			$amountNPWP = $budgetRequest->contact->taxRate ? $budgetRequest->contact->taxRate->amount * $budgetRequest->transactions->first()->total_before_tax : 0;
			$amountNonNPWP = $budgetRequest->contact->taxRate ? $budgetRequest->contact->taxRate->amount_non_npwp * $budgetRequest->transactions->first()->total_before_tax : 0;

			$transaction_arr = [
				$budgetRequest->transactions->first()->id,
				$budgetRequest->businessLocation->name,
				// Date::stringToExcel($budgetRequest->transactions->first()->transaction_date),
				Date::stringToExcel($budgetRequest->transactionPayments->first()->paid_on),
				$budgetRequest->contact->supplier_business_name == null ? $budgetRequest->contact->name ?? '' : $budgetRequest->contact->supplier_business_name ?? '',
				$budgetRequest->contact->tax_number, // $budgetRequest->contact->is_npwp == 1 ? $budgetRequest->contact->tax_number : '',
				$budgetRequest->contact->tax_number,  // $budgetRequest->contact->is_npwp == 0 ?$budgetRequest->contact->tax_number : '',
				$budgetRequest->desc,
				// $budgetRequest->taxRate->tax_object_desc,
				$budgetRequest->contact->taxRate->name,
				$budgetRequest->contact->taxRate->tax_object_code,

				// $budgetRequest->amount,
				$budgetRequest->transactions->first()->total_before_tax,
				$budgetRequest->contact->is_npwp == 1 ? $budgetRequest->contact->taxRate->amount * 100 . '%' : $budgetRequest->contact->taxRate->amount_non_npwp * 100 . '%',
				$budgetRequest->contact->is_npwp == 1 ? $amountNPWP : $amountNonNPWP, // WHT amount
				// $budgetRequest->taxRate->amount, //VAT -> amount dari table tax
				$budgetRequest->transactions->first()->tax_amount, //VAT -> VAT amount dari total document
				$budgetRequest->vat_invoice_number, // Tax Invoice NO
				// $budgetRequest->taxRate->amount_non_npwp, //VAT Creditd
				$budgetRequest->transactions->first()->tax_amount, //VAT -> VAT amount dari total document
				$budgetRequest->transactions->first()->final_total,
				// $budgetRequest->budget_no, //Invoice / Document No. -> budget no
				$budgetRequest->invoice_number, //Invoice / Document No. -> budget no
				// Date::stringToExcel($budgetRequest->created_at), //Invoice / Document Date -> budget date
				Date::stringToExcel($budgetRequest->invoice_date), //Invoice / Document Date -> budget dates
				// Date::stringToExcel($budgetRequest->transactions->first()->transaction_date), //Paid Date -> transaksi date
				Date::stringToExcel($budgetRequest->transactionPayments->first()->paid_on), //Paid Date -> transaksi date
				$budgetRequest->businessSite->name,
				$budgetRequest->codeOfAccount->name,
			];

			$tax_rate_array[] = $transaction_arr;
		}
		$tax_rate_array[] = array_fill(0, count($transaction_arr), '');
		$tax_rate_array[] = count($transaction_arr) == 0 ? [] : [['PPN']];
		// PPN
		foreach ($budgetRequests as $budgetRequest) {
			if ($budgetRequest->taxRate->id == 1) {
				$amountNPWP = $budgetRequest->contact->taxRate ? $budgetRequest->taxRate->amount * $budgetRequest->transactions->first()->total_before_tax : 0;
				$amountNonNPWP = $budgetRequest->contact->taxRate ? $budgetRequest->taxRate->amount_non_npwp * $budgetRequest->transactions->first()->total_before_tax : 0;

				$transaction_arr = [
					$budgetRequest->transactions->first()->id,
					$budgetRequest->businessLocation->name,
					// Date::stringToExcel($budgetRequest->transactions->first()->transaction_date),
					Date::stringToExcel($budgetRequest->transactionPayments->first()->paid_on),
					$budgetRequest->contact->supplier_business_name == null ? $budgetRequest->contact->name ?? '' : $budgetRequest->contact->supplier_business_name ?? '',
					$budgetRequest->contact->tax_number, // $budgetRequest->contact->is_npwp == 1 ? $budgetRequest->contact->tax_number : '',
					$budgetRequest->contact->tax_number,  // $budgetRequest->contact->is_npwp == 0 ?$budgetRequest->contact->tax_number : '',
					$budgetRequest->desc,
					// $budgetRequest->taxRate->tax_object_desc,
					$budgetRequest->taxRate->name,
					$budgetRequest->taxRate->tax_object_code,

					// $budgetRequest->amount,
					$budgetRequest->transactions->first()->total_before_tax,
					$budgetRequest->contact->is_npwp == 1 ? $budgetRequest->taxRate->amount * 100 . '%' : $budgetRequest->taxRate->amount_non_npwp * 100 . '%',
					$budgetRequest->contact->is_npwp == 1 ? $amountNPWP : $amountNonNPWP, // WHT amount
					// $budgetRequest->taxRate->amount, //VAT -> amount dari table tax
					$budgetRequest->transactions->first()->tax_amount, //VAT -> VAT amount dari total document
					$budgetRequest->vat_invoice_number, // Tax Invoice NO
					// $budgetRequest->taxRate->amount_non_npwp, //VAT Creditd
					$budgetRequest->transactions->first()->tax_amount, //VAT -> VAT amount dari total document
					$budgetRequest->transactions->first()->final_total,
					// $budgetRequest->budget_no, //Invoice / Document No. -> budget no
					$budgetRequest->invoice_number, //Invoice / Document No. -> budget no
					// Date::stringToExcel($budgetRequest->created_at), //Invoice / Document Date -> budget date
					Date::stringToExcel($budgetRequest->invoice_date), //Invoice / Document Date -> budget dates
					// Date::stringToExcel($budgetRequest->transactions->first()->transaction_date), //Paid Date -> transaksi date
					Date::stringToExcel($budgetRequest->transactionPayments->first()->paid_on), //Paid Date -> transaksi date
					$budgetRequest->businessSite->name,
					$budgetRequest->codeOfAccount->name,
				];

				$tax_rate_array[] = $transaction_arr;
			}
		}

		return $tax_rate_array;
	}

	public function columnFormats(): array
	{
		return [
			// 'B' => NumberFormat::FORMAT_DATE_DDMMYYYY,
			'C' => 'mmm-yyyy',
			'E' => '@',
			'F' => '@',
			'Q' => NumberFormat::FORMAT_DATE_DDMMYYYY,
			'R' => NumberFormat::FORMAT_DATE_DDMMYYYY,
			'S' => NumberFormat::FORMAT_DATE_DDMMYYYY,
			'D' => NumberFormat::FORMAT_NUMBER,
			'E' => NumberFormat::FORMAT_NUMBER,
			'I' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
			'J' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
			'K' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
			'L' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
			'N' => '@',
			'M' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
			'O' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
			'P' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
			'Q' => '@',
		];
	}
}
