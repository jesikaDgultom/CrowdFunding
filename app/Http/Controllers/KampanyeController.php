<?php

namespace App\Http\Controllers;

use App\Models\Kampanye;
use App\Models\Donasi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KampanyeController extends Controller
{
    public function index()
    {
        $kampanyes = Kampanye::latest()->get();
        return view('kampanye.index', compact('kampanyes'));
    }

    public function create()
    {
        abort_if(Auth::user()->role !== 'admin', 403);

        return view('kampanye.create');
    }

    public function store(Request $request)
    {
        abort_if(Auth::user()->role !== 'admin', 403);

        $request->validate([
            'judul' => 'required',
            'deskripsi' => 'required',
            'target_dana' => 'required|numeric',
            'tanggal_selesai' => 'required|date',
            'foto' => 'required|image'
        ]);

        $foto = null;

        if ($request->hasFile('foto')) {
            $foto = time() . '.' . $request->foto->extension();
            $request->foto->move(public_path('uploads'), $foto);
        }

        Kampanye::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'target_dana' => $request->target_dana,
            'tanggal_selesai' => $request->tanggal_selesai,
            'foto' => $foto
        ]);

        return redirect()->route('kampanye.index')
            ->with('success', 'Kampanye berhasil dibuat');
    }

    public function show(Kampanye $kampanye)
    {
        $totalDana = $kampanye->donasi()
            ->where('status', 'diterima')
            ->sum('nominal');

        $persen = $kampanye->target_dana > 0
            ? ($totalDana / $kampanye->target_dana) * 100
            : 0;

        return view('kampanye.show', compact('kampanye', 'totalDana', 'persen'));
    }

    public function edit(Kampanye $kampanye)
    {
        abort_if(Auth::user()->role !== 'admin', 403);

        return view('kampanye.edit', compact('kampanye'));
    }

    public function update(Request $request, Kampanye $kampanye)
    {
        abort_if(Auth::user()->role !== 'admin', 403);

        $data = $request->only([
            'judul',
            'deskripsi',
            'target_dana',
            'tanggal_selesai'
        ]);

        if ($request->hasFile('foto')) {
            $foto = time() . '.' . $request->foto->extension();
            $request->foto->move(public_path('uploads'), $foto);
            $data['foto'] = $foto;
        }

        $kampanye->update($data);

        return redirect()->route('kampanye.index')
            ->with('success', 'Kampanye berhasil diupdate');
    }

    public function destroy(Kampanye $kampanye)
    {
        abort_if(Auth::user()->role !== 'admin', 403);

        $kampanye->delete();

        return redirect()->route('kampanye.index')
            ->with('success', 'Kampanye berhasil dihapus');
    }

    // =========================
    // PDF ADMIN
    // =========================
    public function exportPdf(Kampanye $kampanye)
    {
        abort_if(Auth::user()->role !== 'admin', 403);

        $donasis = Donasi::with('user')
            ->where('kampanye_id', $kampanye->id)
            ->where('status', 'diterima')
            ->get();

        $totalDana = $donasis->sum('nominal');

        $pdf = Pdf::loadView('pdf.rekap-admin', compact('kampanye', 'donasis', 'totalDana'));

        return $pdf->download('rekap-admin-'.$kampanye->judul.'.pdf');
    }

    // =========================
    // PDF DONATUR
    // =========================
    public function exportPdfDonatur(Kampanye $kampanye)
    {
        abort_if(Auth::user()->role !== 'donatur', 403);

        $donasis = Donasi::with('user')
            ->where('kampanye_id', $kampanye->id)
            ->where('user_id', Auth::id())
            ->where('status', 'diterima')
            ->get();

        $totalDana = $donasis->sum('nominal');

        $pdf = Pdf::loadView('pdf.rekap-donatur', compact('kampanye', 'donasis', 'totalDana'));

        return $pdf->download('riwayat-donasi.pdf');
    }
}