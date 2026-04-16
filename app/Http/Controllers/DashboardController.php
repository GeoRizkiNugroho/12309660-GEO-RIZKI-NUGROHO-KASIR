<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPenjualanHariIni = Transaction::whereDate('created_at', Carbon::today())->count();

        return view('dashboard.index', [
            'totalPenjualanHariIni' => $totalPenjualanHariIni
        ]);
    }
}