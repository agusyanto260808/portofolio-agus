@extends('dashboard.layout')

@section('kontem')
<form action="{{ route('skill.update') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="" class="form-label">Programming languages & tools</label>
        <input
            type="text"
            class="form-control-sm skill"
            name="_languages"
            id="judul"
            aria-describedby="helpId"
            placeholder="masukkan programming languages & tools" value="{{get_metadata('_languages')}}"
        />
        
    </div>
    
    <div class="mb-3">
        <label for="" class="form-label">workflow</label>
        <textarea
            class="form-control summernote"
            name="_workflow"
            id="isi"
            rows="5"
            placeholder="masukkan workflow" 
           
        >{{ get_metadata('_workflow') }}</textarea>
    </div>
    <button type="submit" class="btn btn-primary">Simpan</button>
</form> 
    
@endsection

@push('child-scripts')

    <script>
    $(document).ready(function() {
        $('.skill').tokenfield({
            autocomplete: {
                source: [{!! $skill !!}],
                delay: 100
            },
            showAutocompleteOnFocus: true
        });
    });
</script>
@endpush