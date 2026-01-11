<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use App\Models\Metadata;
use App\Models\User;

class ProfileController extends Controller
{
    public function index()
    {
        return view('dashboard.profile.index');
    }

    public function update(Request $request)
    {
        $request->validate([
            '_foto'  => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            '_email' => 'required|email',
        ]);

        /** @var User $user */
        $user = User::findOrFail(Auth::id());
        $user->email = $request->_email;

        if ($request->hasFile('_foto')) {
            $file = $request->file('_foto');
            $foto_baru = date('YmdHis') . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $foto_baru);

            // ambil foto lama dari metadata
            $foto_lama = Metadata::where('meta_key', '_foto')->value('meta_value');

            if ($foto_lama && File::exists(public_path('images/' . $foto_lama))) {
                File::delete(public_path('images/' . $foto_lama));
            }

            $user->foto = $foto_baru;

            Metadata::updateOrCreate(
                ['meta_key' => '_foto'],
                ['meta_value' => $foto_baru]
            );
        }

        Metadata::updateOrCreate(
            ['meta_key' => '_email'],
            ['meta_value' => $request->_email]
        );
        Metadata::updateOrCreate(
            ['meta_key' => '_kota'],
            ['meta_value' => $request->_kota]
        );
        Metadata::updateOrCreate(
            ['meta_key' => '_provinsi'],
            ['meta_value' => $request->_provinsi]
        );
        Metadata::updateOrCreate(
            ['meta_key' => '_nohp'],
            ['meta_value' => $request->_nohp]
        );
        Metadata::updateOrCreate(
            ['meta_key' => '_github'],
            ['meta_value' => $request->_github]
        );
        Metadata::updateOrCreate(
            ['meta_key' => '_instagram'],
            ['meta_value' => $request->_instagram]
        );
        Metadata::updateOrCreate(
            ['meta_key' => '_facebook'],
            ['meta_value' => $request->_facebook]
        );


        
        $user->save();

        return redirect()
            ->route('profile.index')
            ->with('success', 'Profil berhasil diperbarui');
    }
}
