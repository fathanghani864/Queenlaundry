<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = today();

        // Widget ringkasan
        $totalTransaksi = Transaction::whereDate('created_at', $today)
            ->count();

        $totalPendapatan = Transaction::whereDate('created_at', $today)
            ->where('payment_status', 'paid')
            ->sum('total_price');

        $antrian = Transaction::where('status', 'antrian')
            ->count();

        // Selesai = sudah disetrika (tahap akhir)
        $selesai = Transaction::whereDate('created_at', $today)
            ->where('status', 'disetrika')
            ->count();

        // Grafik pendapatan 7 hari terakhir
        $chartLabels = [];
        $chartPendapatan = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $chartLabels[] = $date->translatedFormat('d M');
            $chartPendapatan[] = (int) Transaction::whereDate('created_at', $date)
                ->where('payment_status', 'paid')
                ->sum('total_price');
        }

        // Distribusi status transaksi
        $statStatus = Transaction::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        return view('dashboard', compact(
            'totalTransaksi',
            'totalPendapatan',
            'antrian',
            'selesai',
            'chartLabels',
            'chartPendapatan',
            'statStatus'
        ));
    }
}