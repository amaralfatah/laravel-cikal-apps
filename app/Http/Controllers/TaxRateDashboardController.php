<?php

namespace App\Http\Controllers;

use App\GroupSubTax;
use App\TaxRate;
use App\Utils\TaxUtil;
use Illuminate\Http\Request;    
use Yajra\DataTables\Facades\DataTables;

class TaxRateDashboardController extends Controller
{
    protected $taxUtil;

    public function __construct(TaxUtil $taxUtil)
	{
		$this->taxUtil = $taxUtil;
	}

    public function index()
    {
        return view ( 'tax_rate.index' );    
    }
}
