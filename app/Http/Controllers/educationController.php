<?php

namespace App\Http\Controllers;

use App\Models\Riwayat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class educationController extends Controller
{
    protected string $_tipe;

    public function __construct()
    {
        $this->_tipe = 'education';
    }

    public function index()
    {
        $data = Riwayat::where('tipe', $this->_tipe)
            ->orderBy('tanggal_mulai', 'desc')
            ->get();

        return view('dashboard.education.index', compact('data'));
    }

    public function create()
    {
        return view('dashboard.education.create');
    }

    public function store(Request $request)
    {
        Session::flash('judul', $request->judul);
        Session::flash('info1', $request->info1);
        Session::flash('info2', $request->info2);
        Session::flash('info3', $request->info3);
        Session::flash('tanggal_mulai', $request->tanggal_mulai);
        Session::flash('tanggal_akhir', $request->tanggal_akhir);

        $request->validate([
            'judul' => 'required|string|max:255',
            'info1' => 'required|string|max:255',
            'info2' => 'required|string|max:255',
            'info3' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        Riwayat::create([
            'judul' => $request->judul,
            'tipe' => $this->_tipe,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_akhir' => $request->tanggal_akhir,
            'info1' => $request->info1,
            'info2' => $request->info2,
            'info3' => $request->info3,
        ]);

        return redirect()
            ->route('education.index')
            ->with('success', 'Education berhasil ditambahkan!');
    }

    public function edit(string $id)
    {
        $data = Riwayat::where('id', $id)
            ->where('tipe', $this->_tipe)
            ->firstOrFail();

        return view('dashboard.education.edit', compact('data'));
    }

    // 🔥 INI YANG PALING PENTING
    public function update(Request $request, string $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'info1' => 'required|string|max:255',
            'info2' => 'required|string|max:255',
            'info3' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        $data = Riwayat::where('id', $id)
            ->where('tipe', $this->_tipe)
            ->firstOrFail();

        $data->update([
            'judul' => $request->judul,
            'info1' => $request->info1,
            'info2' => $request->info2,
            'info3' => $request->info3,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_akhir' => $request->tanggal_akhir,
        ]);

        return redirect()
            ->route('education.index')
            ->with('success', 'Education berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        Riwayat::where('id', $id)
            ->where('tipe', $this->_tipe)
            ->delete();

        return redirect()
            ->route('education.index')
            ->with('success', 'Education berhasil dihapus!');
    }
}
