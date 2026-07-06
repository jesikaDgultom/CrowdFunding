<?php

namespace App\Http\Controllers;

use App\Models\Donasi;
use App\Models\Kampanye;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DonasiController extends Controller
{
    public function create(Kampanye $kampanye)
    {
        return view('donasi.create', compact('kampanye'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kampanye_id' => 'required|exists:kampanyes,id',
            'nominal' => 'required|numeric|min:1000',
            'bukti_transfer' => 'required|image'
        ]);

        $fileName = null;

        if ($request->hasFile('bukti_transfer')) {
            $fileName = time() . '.' . $request->bukti_transfer->extension();
            $request->bukti_transfer->move(public_path('bukti'), $fileName);
        }

        Donasi::create([
            'user_id' => Auth::id(),
            'kampanye_id' => $validated['kampanye_id'],
            'nominal' => $validated['nominal'],
            'bukti_transfer' => $fileName,
            'preferensi' => [
                'anonim' => $request->boolean('anonim'),
                'pesan_doa' => $request->pesan_doa
            ],
            'status' => 'pending'
        ]);

        return redirect()->route('donasi.riwayat')->with('success', 'Donasi berhasil dikirim');
    }

    public function riwayat()
    {
        $donasis = Donasi::with('kampanye')->where('user_id', Auth::id())->latest()->get();

        return view('donasi.riwayat', compact('donasis'));
    }

    public function index()
    {
        abort_if(Auth::user()->role !== 'admin', 403);
        $donasis = Donasi::with(['user', 'kampanye'])->latest()->get();

        return view('donasi.index', compact('donasis'));
    }

    public function validasi(Donasi $donasi)
    {
        abort_if(Auth::user()->role !== 'admin', 403);
        $donasi->update(['status' => 'diterima']);

        return back()->with('success', 'Donasi berhasil divalidasi');
    }
}