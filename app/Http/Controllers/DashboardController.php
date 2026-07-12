<?php

namespace App\Http\Controllers;

use App\Models\Donasi;
use App\Models\Kampanye;

class DashboardController extends Controller
{
    public function index()
    {
        if (auth()->user()->role == 'admin') {

            $totalKampanye = Kampanye::count();

            $totalDonasi = Donasi::where('status', 'diterima')
                ->sum('nominal');

            $diterima = Donasi::where('status', 'diterima')->count();

            $pending = Donasi::where('status', 'pending')->count();


            return view('dashboard.index', compact(
                'totalKampanye',
                'totalDonasi',
                'diterima',
                'pending'
            ));
        }

        $riwayatDonasi = Donasi::with(['kampanye','user'])
            ->latest()
            ->get();

        return view('dashboard.index', compact('riwayatDonasi'));
    }
}