@extends('dashboard.layout')

@section('kontem')
<div class="pb-3">
    <a href="{{ route('education.index') }}" class="btn btn-secondary mb-3">Kembali</a>
    <p class="card-title">Edit Education</p>
</div>

<form action="{{ route('education.update', $data->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Universitas</label>
        <input
            type="text"
            class="form-control"
            name="judul"
            value="{{ old('judul', $data->judul) }}"
        />
    </div>

    <div class="mb-3">
        <label class="form-label">Nama Fakultas</label>
        <input
            type="text"
            class="form-control"
            name="info1"
            value="{{ old('info1', $data->info1) }}"
        />
    </div>

    <div class="mb-3">
        <label class="form-label">Nama Prodi</label>
        <input
            type="text"
            class="form-control"
            name="info2"
            value="{{ old('info2', $data->info2) }}"
        />
    </div>

    <div class="mb-3">
        <label class="form-label">IPK</label>
        <input
            type="text"
            class="form-control"
            name="info3"
            value="{{ old('info3', $data->info3) }}"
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


    <button type="submit" class="btn btn-primary">Simpan</button>
</form>
@endsection
