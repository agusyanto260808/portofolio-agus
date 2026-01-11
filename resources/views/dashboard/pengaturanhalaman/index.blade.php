@extends('dashboard.layout')

@section('kontem')
<form action="{{ route('pengaturanhalaman.update') }}" method="POST">
    @csrf
    <div class="form-group row">
        <label for="judul_halaman" class="col-sm-2 col-form-label">About</label>
        <div class="col-sm-6">
            <select class="form-control form-control-sm" id="_halaman_about" name="_halaman_about">
                <option value="">Pilih Opsi</option>
                @foreach ($datahalaman as $item)
                <option value="{{ $item->id }}" {{ get_metadata('_halaman_about') == $item->id ? 'selected' : '' }}>
                    {{ $item->judul }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="form-group row">
        <label for="judul_halaman" class="col-sm-2 col-form-label">Interst</label>
        <div class="col-sm-6">
            <select class="form-control form-control-sm" id="_halaman_interest" name="_halaman_interest">
                <option value="">Pilih Opsi</option>
                @foreach ($datahalaman as $item)
                <option value="{{ $item->id }}" {{ get_metadata('_halaman_interest') == $item->id ? 'selected' : '' }}>
                    {{ $item->judul }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="form-group row">
        <label for="judul_halaman" class="col-sm-2 col-form-label">Award</label>
        <div class="col-sm-6">
            <select class="form-control form-control-sm" id="_halaman_awards" name="_halaman_awards">
                <option value="">Pilih Opsi</option>
                @foreach ($datahalaman as $item)
                <option value="{{ $item->id }}" {{ get_metadata('_halaman_awards') == $item->id ? 'selected' : '' }}>
                    {{ $item->judul }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
</form> 
    
@endsection
