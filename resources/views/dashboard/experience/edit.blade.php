@extends('dashboard.layout')

@section('kontem')
<div class="pb-3">
    <a href="{{ route('experience.index') }}" class="btn btn-secondary mb-3">Kembali</a>
    <p class="card-title">Edit Experience</p>
</div>

<form action="{{ route('experience.update', $data->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Posisi</label>
        <input
            type="text"
            class="form-control"
            name="judul"
            value="{{ old('judul', $data->judul) }}"
        />
    </div>

    <div class="mb-3">
        <label class="form-label">Nama Perusahaan</label>
        <input
            type="text"
            class="form-control"
            name="info1"
            value="{{ old('info1', $data->info1) }}"
        />
    </div>

    <div class="mb-3 row">
        <div class="col-auto">Tanggal mulai</div>
        <div class="col-auto">
            <input
                type="date"
                class="form-control form-control-sm"
                name="tanggal_mulai"
                value="{{ old('tanggal_mulai', \Carbon\Carbon::parse($data->tanggal_mulai)->format('Y-m-d')) }}"
            />
        </div>

        <div class="col-auto">Tanggal selesai</div>
        <div class="col-auto">
            <input
                type="date"
                class="form-control form-control-sm"
                name="tanggal_akhir"
                value="{{ old('tanggal_akhir', optional($data->tanggal_akhir ? \Carbon\Carbon::parse($data->tanggal_akhir) : null)->format('Y-m-d')) }}"
            />
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Isi</label>
        <textarea
            class="form-control summernote"
            name="isi"
            rows="5"
        >{{ old('isi', $data->isi) }}</textarea>
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
</form>
@endsection
