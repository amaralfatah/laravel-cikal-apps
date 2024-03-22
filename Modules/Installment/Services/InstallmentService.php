<?php

namespace Modules\Installment\Services;

use App\Contact;
use Carbon\Carbon;
use DateTime;
use DB;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection;
use Modules\Installment\Entities\Installments;

class InstallmentService
{
    public function __construct()
    {
        //
    }

    /**
     * @param $business_id
     * @return Collection
     */
    public function customer($business_id): Collection
    {
        return Contact::where('business_id', '=', $business_id)
                      ->where('type', '!=', 'supplier')
                      ->pluck('name', 'id')
                      ->prepend(__('lang_v1.select_all'), '0')
        ;
    }

    /**
     * @param $business_id
     * @param $request
     * @return Installments|JsonResponse
     */
    public function installment($business_id, $request)
    {
        return Installments::where('installments.business_id', $business_id)
                           ->join('transactions as t', 't.id', 'installments.transaction_id')
                           ->where(function ($query) use ($request) {
                               if ($request->id > 0) {
                                   $query->where('installments.contact_id', '=', $request->id);
                               }


                               if ($request->installment_id) {
                                   $query->where('installment_id', '=', $request->installment_id);
                               }

                               if ($request->installment_status == 1) {
                                   $query->where('payment_id', '>', 0);
                               }

                               if ($request->installment_status == 2) {
                                   $query->where('installmentdate', '>=', Carbon::now()->addDays(-1));
                                   $query->where('payment_id', '=', 0);
                               }
                               $is_admin = auth()->user()->hasRole('Admin#' . session('business.id')) ? true : false;
                               if (!$is_admin) {
                                   $query->where('t.created_by', '=', session('user.id'));
                               }

                               if ($request->installment_status == 3) {
                                   $query->where('installmentdate', '<', Carbon::now()->addDays(-1));
                                   $query->where('payment_id', '=', 0);
                               }


                               if (!$request->installment_id) {
                                   if ($request->datefrom && $request->dateto) {
                                       $query->whereBetween('installmentdate',
                                           [$request->datefrom, $request->dateto]);
                                   }
                               }
                           })
                           ->join('contacts', 'installments.contact_id', '=', 'contacts.id')
                           ->select([
                               'payment_id', 'installment_number', 'contacts.name', 'installmentdate',
                               'installment_value', 'benefit_value',
                               DB::raw('installment_value+benefit_value as total_value'), 'paid_date',
                               'installments.id'
                           ])
                           ->orderby('installmentdate')
        ;
    }

    /**
     * @param $installments
     * @return JsonResponse
     */
    public function tableInstallment($installments): JsonResponse
    {
        return datatables()->eloquent($installments)
                           ->editcolumn('paid_date', function ($row) {
                               $daylats    = 0;
                               $currentdat = Carbon::now();

                               $daylats = Carbon::parse($row->installmentdate)->diffInDays($currentdat);
                               if (Carbon::parse($row->installmentdate) > $currentdat) {
                                   $monthlats = Carbon::parse($row->installmentdate)->diffInMonths($currentdat);
                               }
                               $yearlats = Carbon::parse($row->installmentdate)->diffInYears($currentdat);

                               if ($daylats > 0 && $row->payment_id == 0 && $row->installmentdate < date("Y-m-d")) {
                                   $st = 'Delayed';
                                   return $daylats;
                               } else {
                                   return '-';
                               }


                           })
                           ->addColumn('payment_status', function ($row) {
                               $daylats = 0;
                               if ($row->payment_id > 0) {
                                   $st = 'Paid';
                               }


                               if ($daylats > 0 && $row->payment_id == 0) {
                                   $st = 'Late';
                               }


                               if ($daylats == 0 && $row->payment_id == 0) {
                                   $st = 'Due';
                               }


                               return $st;

                           })
                           ->addColumn(
                               'latdays', function ($row) {
                               return $row->paid_date;
                           })->editColumn('installment_value',function ($row){
                               return format_currency($row->installment_value);
                           })
                             ->editColumn('benefit_value',function ($row){
                               return format_currency($row->benefit_value);
                           })
                             ->editColumn('total_value',function ($row){
                               return format_currency($row->total_value);
                           })
                           ->addColumn(
                               'action',

                               '<button type="button" class="btn btn-sm btn-primary" onclick="tprint({{$id}})"  >
                                    <i class="fa fa-print"></i></button>
                     @if($payment_id==0)
                       @can("installment.add_Collection")
                        <button data-href="{{action(\'\Modules\Installment\Http\Controllers\InstallmentController@addpayment\', [$id])}}" class="btn btn-sm btn-primary add_payment"><i class="glyphicon glyphicon-edit"></i></button>
                        
                        @endcan
                    @endif
                    @if($payment_id>0)
                       @can("installment.delete_Collection")
                        <button data-href="{{action(\'\Modules\Installment\Http\Controllers\InstallmentController@paymentdelete\', [$id])}}" class="btn btn-xs  btn-danger paymentdelete"><i class="glyphicon glyphicon-edit"></i></button>
                         
                        @endcan
                    @endif
                    
                    
                    @can("installment.delete")
                        <button data-href="{{action(\'\Modules\Installment\Http\Controllers\InstallmentController@installmentdelete\', [$id])}}" class="btn btn-xs btn-danger installmentdelete"><i class="glyphicon glyphicon-trash"></i></button>
                    @endcan'
                           )
                           ->removeColumn('id')
                           ->removeColumn('payment_id')
                           ->rawColumns(['action', 'installment_value', 'benefit_value', 'total_value'])
                           ->toJson()
        ;
    }

    public function installmentForHome($business_id, $request): Installments|JsonResponse
    {
        return Installments::where('installments.business_id', $business_id)
                                    ->join('transactions as t', 't.id', 'installments.transaction_id')
                                    ->where(function ($query) use ($request) {
                                        if ($request->id > 0) {
                                            $query->where('installments.contact_id', '=', $request->id);
                                        }


                                        if ($request->installment_id) {
                                            $query->where('installment_id', '=', $request->installment_id);
                                        }

                                        if ($request->installment_status == 1) {
                                            $query->where('payment_id', '>', 0);
                                        }

                                        if ($request->installment_status == 2) {
                                            $query->where('installmentdate', '>=', Carbon::now()->addDays(-1));
                                            $query->where('payment_id', '=', 0);
                                        }
                                        $is_admin = auth()->user()->hasRole('Admin#' . session('business.id')) ? true : false;
                                        if (!$is_admin) {
                                            $query->where('t.created_by', '=', session('user.id'));
                                        }

                                        if ($request->installment_status == 3) {
                                            $query->where('installmentdate', '<', Carbon::now()->addDays(-1));
                                            $query->where('payment_id', '=', 0);
                                        }


                                        $query->whereNull('paid_date');
                                        $query->where('installmentdate', '<=', date("Y-m-d"));
                                        if (!$request->installment_id) {
                                            if ($request->datefrom && $request->dateto) {
                                                $query->whereBetween('installmentdate',
                                                    [$request->datefrom, $request->dateto]);
                                            }
                                        }
                                    })
                                    ->join('contacts', 'installments.contact_id', '=', 'contacts.id')
                                    ->leftJoin('customer_groups as cg', 'cg.id', 'contacts.customer_group_id')
                                    ->select([
                                        'payment_id', 'installment_number', 'contacts.name', 'cg.name as cg_name',
                                        'installmentdate', 'installment_value', 'benefit_value',
                                        DB::raw('installment_value+benefit_value as total_value'), 'installments.id'
                                    ])
        ;
    }

    public function tableInstallmentForHome($installments): JsonResponse
    {
        return datatables()->eloquent($installments)
                         ->addColumn(
                             'installmentdate_late', function ($row) {
                             return $this->cal_days_diff($row->installmentdate, date("Y-m-d"));
                             }
                         )
                         ->removeColumn('id')
                         ->removeColumn('payment_id')
                         ->removeColumn('installment_value')
                         ->removeColumn('benefit_value')
                         ->rawColumns([4])
                         ->toJson()
        ;
    }

    /**
     * @throws Exception
     */
    public function cal_days_diff($first_date, $second_date): bool|int|null
    {
        $date1    = new DateTime($first_date);
        $date2    = new DateTime($second_date);
        $interval = $date1->diff($date2);
        // echo "difference " . $interval->y . " years, " . $interval->m." months, ".$interval->d." days ";

        // shows the total amount of days (not divided into years, months and days like above)
        return $interval->days;
    }
}
