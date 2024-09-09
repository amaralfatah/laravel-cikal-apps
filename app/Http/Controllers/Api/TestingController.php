<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\CoreServices;
use Illuminate\Http\Request;

class TestingController extends Controller
{
  public function index(Request $request)
  {
    return (new CoreServices)->getCoaSubs($request);
  }
}
