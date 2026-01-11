<?php

namespace App\Http\Controllers;

use App\Models\Riwayat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class ExperienceController extends Controller
{
    protected string $_tipe;

    public function __construct()
    {
        $this->_tipe = 'experience';
    }

    public function index()
    {
        $data = Riwayat::where('tipe', $this->_tipe)
            ->orderBy('tanggal_mulai', 'desc')
            ->get();

        return view('dashboard.experience.index', compact('data'));
    }

    public function create()
    {
        return view('dashboard.experience.create');
    }

    public function store(Request $request)
    {
        Session::flash('judul', $request->judul);
        Session::flash('info1', $request->info1);
        Session::flash('tanggal_mulai', $request->tanggal_mulai);
        Session::flash('tanggal_akhir', $request->tanggal_akhir);
        Session::flash('isi', $request->isi);

        $request->validate([
            'judul' => 'required|string|max:255',
            'info1' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_mulai',
            'isi' => 'required|string',
        ]);

        Riwayat::create([
            'judul' => $request->judul,
            'tipe' => $this->_tipe,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_akhir' => $request->tanggal_akhir,
            'info1' => $request->info1,
            'isi' => $request->isi,
        ]);

        return redirect()
            ->route('experience.index')
            ->with('success', 'Experience berhasil ditambahkan!');
    }

    public function edit(string $id)
    {
        $data = Riwayat::where('id', $id)
            ->where('tipe', $this->_tipe)
            ->firstOrFail();

        return view('dashboard.experience.edit', compact('data'));
    }

    // 🔥 INI YANG PALING PENTING
    public function update(Request $request, string $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'info1' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_mulai',
            'isi' => 'required|string',
        ]);

        $data = Riwayat::where('id', $id)
            ->where('tipe', $this->_tipe)
            ->firstOrFail();

        $data->update([
            'judul' => $request->judul,
            'info1' => $request->info1,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_akhir' => $request->tanggal_akhir,
            'isi' => $request->isi,
        ]);

        return redirect()
            ->route('experience.index')
            ->with('success', 'Experience berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        Riwayat::where('id', $id)
            ->where('tipe', $this->_tipe)
            ->delete();

        return redirect()
            ->route('experience.index')
            ->with('success', 'Experience berhasil dihapus!');
    }
}
