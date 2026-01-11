@extends('dashboard.layout')

@section('kontem')
<div class="pb-3"><a href="{{ route('halaman.index') }}" class="btn btn-secondary mb-3"> Kembali</a>
        <p class="card-title">Tambah Halaman</p>
</div>
<form action="{{ route('halaman.update', $data->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="" class="form-label">Judul</label>
        <input
            type="text"
            class="form-control"
            name="judul"
            id="judul"
            aria-describedby="helpId"
            placeholder="masukkan judul" value="{{ $data->judul }}"
        />
        
    </div>
    
    <div class="mb-3">
        <label for="" class="form-label">Isi</label>
        <textarea
            class="form-control summernote"
            name="isi"
            id="isi"
            rows="5"
            placeholder="masukkan isi halaman" 
           
        > {{ $data->isi }}</textarea>
    </div>
    <button type="submit" class="btn btn-primary">Simpan</button>
</form> 
    
@endsection