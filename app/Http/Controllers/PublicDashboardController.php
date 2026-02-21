<?php

namespace App\Http\Controllers;

use App\Models\CashTransaction;
use Illuminate\Http\Request;

class PublicDashboardController extends Controller
{
    public function index()
    {
        $totalMasuk = CashTransaction::where('jenis','masuk')->sum('jumlah');
        $totalKeluar = CashTransaction::where('jenis','keluar')->sum('jumlah');
        $saldo = $totalMasuk - $totalKeluar;

        return view('public.dashboard', compact('totalMasuk','totalKeluar','saldo'));
    }
}
