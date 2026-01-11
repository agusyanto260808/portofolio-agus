@extends('dashboard.layout')

@section('kontem')
<div class="pb-3"><a href="{{ route('education.index') }}" class="btn btn-secondary mb-3"> Kembali</a>
        <p class="card-title">Tambah Education</p>
</div>
<form action="{{ route('education.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="" class="form-label">Universitas</label>
        <input
            type="text"
            class="form-control"
            name="judul"
            id="judul"
            aria-describedby="helpId"
            placeholder="masukkan universitas" value="{{Session::get('judul')}}"
        />
        
    </div>
    <div class="mb-3">
        <label for="" class="form-label">Nama Fakultas</label>
        <input
            type="text"
            class="form-control"
            name="info1"
            id="info1"
            aria-describedby="helpId"
            placeholder="masukkan nama fakultas" value="{{Session::get('info1')}}"
        />
        
    </div>
    <div class="mb-3">
        <label for="" class="form-label">Nama Prodi</label>
        <input
            type="text"
            class="form-control"
            name="info2"
            id="info2"
            aria-describedby="helpId"
            placeholder="masukkan nama prodi" value="{{Session::get('info2')}}"
        />
        
    </div>
    <div class="mb-3">
        <label for="" class="form-label">IPK</label>
        <input
            type="text"
            class="form-control"
            name="info3"
            id="info3"
            aria-describedby="helpId"
            placeholder="masukkan ipk" value="{{Session::get('info3')}}"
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
    
    <button type="submit" class="btn btn-primary">Simpan</button>
</form> 
    
@endsection