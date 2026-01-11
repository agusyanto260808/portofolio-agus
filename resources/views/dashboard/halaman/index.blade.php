@extends('dashboard.layout')

@section('kontem')

        <p class="card-title">Halaman</p>
        <div class="pb-3"><a href="{{ route('halaman.create') }}" class="btn btn-primary"> + Tambah</a></div>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Isi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; ?>
                  @foreach ($data as $index => $item)
                    <tr>
                        <td>{{ $no++ }}</td>
                        <td>{{ $item->judul }}</td>
                        <td>{{ $item->isi }}</td>
                        <td>
                            <a href="{{ route('halaman.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('halaman.destroy', $item->id) }}" method="POST" class="d-inline" method="POST">
@csrf
@method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    <?php $no ++; ?>
                    @endforeach
                    
                </tbody>
            </table>
        </div>
@endsection
