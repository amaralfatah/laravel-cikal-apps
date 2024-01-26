<?php

namespace App\Services\Services;

use App\Enums\PaymentStatusEnum;
use App\Transaction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Modules\Budgeting\Http\Controllers\BudgetingController;
use Mpdf\Mpdf;
use Mpdf\MpdfException;

class AccountabilityService
{
    public function __construct()
    {
        //
    }

    public function datatables($query): JsonResponse
    {
        return datatables()->eloquent($query)
                           ->addColumn('action', function ($row){
                               return view('accountability.partials.datatables.actions', compact('row'))
                                   ->render();
                           })
                           ->editColumn('budget_no', function ($row) {
                               return '<a data-href="' . action([BudgetingController::class, 'showDetails'],
                                       ['id' => $row->id]) . '" class="show_detail_budget cursor-pointer" data-orig-value="' . '">
                                    ' . $row->budget_no . '
                            </a>
                        ';
                           })
                           ->editColumn('status', function ($row) {
                               $status = collect($row->transactions)->pluck('payment_status')->unique();
                               if (collect($status)->contains(PaymentStatusEnum::PAID) && !blank($row->attachments??[])){
                                   return '<span class="text-red text-center text-bold">CLOSE</span>';
                               }
                               return '<span class="text-green text-center text-bold">OPEN</span>';
                           })
                           ->editColumn(
                               'amount',
                               '<span class="amount" data-orig-value="{{$amount}}">@format_currency($amount)</span>'
                           )
                           ->editColumn(
                               'date',
                               '{{@format_datetime($date)}}'
                           )
                           ->editColumn('tax_rate_name', function ($row) {
                               return '<span title="' . $row->tax_rate_name . '">' . $row->tax_rate_code . '<span>';
                           })
                           ->editColumn('actual',function ($row) {
                             return format_currency($row->transactions->pluck('actual_br')->sum());
                           })
                           ->addColumn('reported_document', function ($row) {
                                if(blank($row->attachments??[])){
                                    return '<a data-href="'
                                        . action([BudgetingController::class, 'uploadAttachments'], ['id' => $row->id ?? 0])
                                        . '" class="upload_documents cursor-pointer" data-orig-value="'
                                        . $row->status . '" data-status-name="' . $row->status . '">
                                            <span class="label badge" style="background-color:'
                                        . $row->approval_color_controller . ';"  title="' . "" . '" >
                                                ' . (blank($row->attachments) ?  "Waiting upload" : "Uploaded") . '
                                            </span>
                                        </a>
                                    ';
                                }
                                 return '<span title="' . "" . '">' . 'Uploaded' . '<span>';
                            })
                           ->rawColumns([
                               'budget_no', 'amount', 'tax_rate_name', 'date', 'status', 'report_documents', 'actual',
                               'reported_document', 'action'
                           ])
                           ->toJson();
    }

    /**
     * @throws MpdfException
     */
    public function generateReport($query): Mpdf
    {
        $html = view('accountability.partials.pdf.print', compact('query'))->render();
        $mpdf = new Mpdf([
            'tempDir' => public_path('uploads/temp'),
                    'mode' => 'utf-8',
                    'autoScriptToLang' => true,
                    'autoLangToFont' => true,
                    'autoVietnamese' => true,
                    'autoArabic' => true,
                    'margin_top' => 8,
                    'margin_bottom' => 8,
                    'debug' => true
                ]);
         $mpdf->useSubstitutions = true;
         $mpdf->curlAllowUnsafeSslRequests = true;
         $mpdf->SetTitle(__('lang_v1.accountability_menu'). '-'. $query->added_by);
         $mpdf->WriteHTML($html);
         $mpdf->Output(__('lang_v1.accountability_menu'). '-'. $query->added_by.'.pdf');

         return $mpdf;
    }
}
