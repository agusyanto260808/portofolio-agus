<?php

namespace App\Http\Controllers;
use App\Models\halaman;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\riwayat;

class depanController extends Controller
{
    public function index()
    {
        $about_id = get_metadata('_halaman_about'); 
        $about_data = halaman::where('id', $about_id)->first(); 

        $interest_id = get_metadata('_halaman_interest'); 
        $interest_data = halaman::where('id', $interest_id)->first(); 

        $award_id = get_metadata('_halaman_awards'); 
        $award_data = halaman::where('id', $award_id)->first();



        $experience_data = riwayat::where('tipe', 'experience')->get();
        $education_data = riwayat::where('tipe', 'education')->get();

        return view('depan.index')->with('about', $about_data)->with('interest', $interest_data)->with('award', $award_data)->with('experience', $experience_data)->with('education', $education_data); 
    }
}
