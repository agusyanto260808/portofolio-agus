@extends('dashboard.layout')

@section('kontem')
<form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row justify-content-between">
        <div class="col-5">
            <h3>Profile</h3>
            @if (get_metadata('_foto'))
            <img style="max-width:100px;max-height:100px" src="{{ asset('images') }}/{{ get_metadata('_foto') }}" alt="Foto Profil" width="150" class="mb-3"/>
            @endif
        <div class="mb-3">
        <label for="_foto" class="form-label">Foto Profil</label>
        <input
            type="file"
            class="form-control form-control-sm"
            name="_foto"
            id="_foto"
            value="{{ get_metadata('_foto') }}"
        />
        </div>
        <div class="mb-3">
        <label for="_kota" class="form-label">Kota</label>
        <input
            type="text"
            class="form-control form-control-sm"
            name="_kota"
            id="_kota"
            value="{{ get_metadata('_kota') }}"
        />
        </div>
        <div class="mb-3">
        <label for="_provinsi" class="form-label">Provinsi</label>
        <input
            type="text"
            class="form-control form-control-sm"
            name="_provinsi"
            id="_provinsi"
            value="{{ get_metadata('_provinsi') }}"
        />
        
        </div>
        <div class="mb-3">
        <label for="_nohp" class="form-label">Nomor HP</label>
        <input
            type="text"
            class="form-control form-control-sm"
            name="_nohp"
            id="_nohp"
            value="{{ get_metadata('_nohp') }}"
        />
        </div>
        <div class="mb-3">
        <label for="_email" class="form-label">Email</label>
        <input
            type="text"
            class="form-control form-control-sm"
            name="_email"
            id="_email"
            value="{{ get_metadata('_email') }}"
        />
        </div>
    </div>



  <div class="col-5">
    <h3>Social Media</h3>
    <div class="mb-3">
        <label for="_github" class="form-label">Github</label>
        <input
            type="text"
            class="form-control form-control-sm"
            name="_github"
            id="_github"
            value="{{ get_metadata('_github') }}"
        />
    </div>
    <div class="mb-3">
            <label for="_instagram" class="form-label">Instagram</label>
            <input
                type="text"
                class="form-control form-control-sm"
                name="_instagram"
                id="_instagram"
                value="{{ get_metadata('_instagram') }}"
            />
    </div>
    <div class="mb-3">
            <label for="_facebook" class="form-label">Facebook</label>
            <input
                type="text"
                class="form-control form-control-sm"
                name="_facebook"
                id="_facebook"
                value="{{ get_metadata('_facebook') }}"
            />
    </div>
  </div>
</div>
    
    <button type="submit" class="btn btn-primary">Simpan</button>
</form> 
    
@endsection

