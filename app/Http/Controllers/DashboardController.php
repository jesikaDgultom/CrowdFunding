<?php

namespace App\Http\Controllers;

use App\Models\Donasi;
use App\Models\Kampanye;

class DashboardController extends Controller
{
    public function index()
    {
        $totalKampanye = Kampanye::count();
        $totalDonasi = Donasi::where('status', 'diterima')->sum('nominal');
        $pending = Donasi::where('status', 'pending')->count();
        $riwayatDonasi = Donasi::with(['user', 'kampanye'])->latest()->get();

        return view('dashboard.index', compact('totalKampanye', 'totalDonasi', 'pending', 'riwayatDonasi'));
    }
}