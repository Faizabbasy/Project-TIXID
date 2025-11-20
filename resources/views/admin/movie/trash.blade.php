@extends('templates.app')

@section('navbar')
    <div class="container mt-5">
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.movies.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
        @if (Session::get('success'))
            <div class="alert alert-success p-2 mt-4 rounded">{{Session::get('success')}}</div>
        @endif
        <h5>Data Sampah : Film</h5>
        <table class="table table-responsive table-bordered mt-3">
            <tr>
                <th>No</th>
                <th>Poster</th>
                <th>Judul FIlm</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>

            {{-- karena all() banyak data maka akan berbentuk arraym munculinnya gunakan foreach --}}
            {{-- $cinemas dari campact --}}
            {{-- key = indexnya item = isinya --}}
            @foreach ($movies as $key => $item )
                <tr>
                    <td>{{$key+1}}</td>
                    <td>
                        <img src="{{ asset('storage/' . $item['poster']) }}" width="120">
                    </td>
                    <td>{{$item['title']}}</td>
                    <td>
                        @if ($item['actived'] == 1)
                            <span class="badge badge-success">Aktif</span> {{-- Jika status actived 1 munculkan aksi untuk aktif --}}
                        @else
                            <span class="badge badge-warning">Non-Aktif</span>
                        @endif
                    </td>
                    <td class="d-flex justify-content-center gap-3">
                        {{-- onclick : event yang akan memanggil fungsi JS ketika di klik --}}
                        {{-- {{ $item }} : mengisi parameter, mengirim data movie ke JS --}}
                    <td class="d-flex justify-content-center">
                        <form action="{{ route('admin.movies.restore', $item->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success">Kembalikan</button>
                        </form>
                        <form action="{{ route('admin.movies.delete_permanent', $item->id) }}" class="ms-2"
                            method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus Selamanya</button>
                        </form>
                    </td>
                    </td>
                </tr>
            @endforeach

        </table>
    </div>
@endsection

@section('Footer')

@endsection
