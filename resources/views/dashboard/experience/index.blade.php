@extends('dashboard.layout')

@section('kontem')

        <p class="card-title">Experience</p>
        <div class="pb-3"><a href="{{ route('experience.create') }}" class="btn btn-primary"> + Tambah Experience</a></div>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Posisi</th>
                        <th>Nama Perusahaan</th>
                        <th>Tgl Mulai</th>
                        <th>Tgl Akhir</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; ?>
                  @foreach ($data as $index => $item)
                    <tr>
                        <td>{{ $no++ }}</td>
                        <td>{{ $item->judul }}</td>
                        <td>{{ $item->info1 }}</td>
                        <td>{{ $item->tanggal_mulai_indo }}</td>
                        <td>{{ $item->tanggal_akhir_indo }}</td>
                        <td>
                            <a href="{{ route('experience.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('experience.destroy', $item->id) }}" method="POST" class="d-inline" method="POST">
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
