@extends('dashboard.layout')

@section('kontem')
<div class="pb-3"><a href="{{ route('experience.index') }}" class="btn btn-secondary mb-3"> Kembali</a>
        <p class="card-title">Tambah Experience</p>
</div>
<form action="{{ route('experience.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="" class="form-label">Posisi</label>
        <input
            type="text"
            class="form-control"
            name="judul"
            id="judul"
            aria-describedby="helpId"
            placeholder="masukkan posisi" value="{{Session::get('judul')}}"
        />
        
    </div>
    <div class="mb-3">
        <label for="" class="form-label">Nama Perusahaan</label>
        <input
            type="text"
            class="form-control"
            name="info1"
            id="info1"
            aria-describedby="helpId"
            placeholder="masukkan nama perusahaan" value="{{Session::get('info1')}}"
        />
        
    </div>
    <div class="mb-3">
        <div class="row">
            <div class="col-auto"> Tanggal mulai </div>
                <div class="col-auto">
                    <input
                        type="date"
                        class="form-control form-control-sm"
                        name="tanggal_mulai"
                        id="tanggal_mulai" 
                        placeholder="dd/mm/yyyy" value="{{Session::get('tanggal_mulai')}}"
                    />
    </div>
            <div class="col-auto"> Tanggal selesai </div>
                <div class="col-auto">
                    <input
                        type="date"
                        class="form-control form-control-sm"
                        name="tanggal_akhir"
                        id="tanggal_akhir" 
                        placeholder="dd/mm/yyyy" value="{{Session::get('tanggal_akhir')}}"
                    />
    </div>
        </div>
    </div>
    
    <div class="mb-3">
        <label for="" class="form-label">Isi</label>
        <textarea
            class="form-control summernote"
            name="isi"
            id="isi"
            rows="5"
            placeholder="masukkan isi halaman" 
            value="{{Session::get('isi')}}"
        ></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Simpan</button>
</form> 
    
@endsection