<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\halaman;
use App\Models\metadata;
use Illuminate\Support\Facades\Session;

class PengaturanHalamanController extends Controller
{
    public function index()
    {
        $datahalaman = halaman::orderBy('judul', 'asc')->get();
        return view('dashboard.pengaturanhalaman.index')
            ->with('datahalaman', $datahalaman);
    }

    public function update(Request $request)
    {
        metadata::updateOrCreate(
            ['meta_key' => '_halaman_about'],
            ['meta_value' => $request->input('_halaman_about')]

           
        );
        metadata::updateOrCreate(
            ['meta_key' => '_halaman_interest'],
            ['meta_value' => $request->input('_halaman_interest')]

           
        );
        metadata::updateOrCreate(
            ['meta_key' => '_halaman_awards'],
            ['meta_value' => $request->input('_halaman_awards')]
    
           
        );
        return redirect()->route('pengaturanhalaman.index')->with(
            'success',
            'Pengaturan halaman berhasil diperbarui.'
        );
    }
}
