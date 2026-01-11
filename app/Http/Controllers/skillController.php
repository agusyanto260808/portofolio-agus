<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\metadata;

class skillController extends Controller
{
    public function index()
    {
        $skill_url = public_path('admin/devicon.json');
        $skill_url_data = file_get_contents($skill_url);
       $skill_data = json_decode($skill_url_data, true);
       $skill = array_column($skill_data, 'name');
       $skill = "'".implode("', '", $skill) ."'";
       session(['_all_skills' => $skill]);

        return view('dashboard.skill.index')->with('skill', $skill);
    }   
public function update(Request $request)
    {
      if ($request->isMethod('post')) {
        // Validasi input jika diperlukan
        $request->validate([
            '_languages' => 'required|string',
            '_workflow' => 'required|string',
        ], [
            '_languages.required' => 'silahkan masukkan programming languages & tools yang kamu kuasai.',
            '_workflow.required' => 'silahkan masukkan workflow yang kamu jalani.',    
        ]);

        // Simpan data ke session
        session([
            '_languages' => $request->input('_languages'),
            '_workflow' => $request->input('_workflow'),
        ]);

        metadata::updateOrCreate(
            ['meta_key' => '_languages'],
            ['meta_value' => $request->input('_languages')]
        );

        metadata::updateOrCreate(
            ['meta_key' => '_workflow'],
            ['meta_value' => $request->input('_workflow')]
        );

        // Redirect kembali dengan pesan sukses
        return redirect()->route('skill.index')->with('success', 'Skill updated successfully!');        
    }
}
}   