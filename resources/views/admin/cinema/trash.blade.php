@extends('templates.app')

@section('navbar')

    <div class="container my-5">
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.cinemas.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
        @if (Session::get('success'))
            <div class="alert alert-success">{{Session::get('success')}}</div>
        @endif
        <h3 class="my-3">Data Sampah : Jadwal Tayangan</h3>
        <table class="table table-bordered">
            <tr>
                <th>#</th>
                <th>Nama Bioskop</th>
                <th>Lokasi</th>
                <th>Aksi</th>
            </tr>
            @foreach ($cinemas as $key => $cinema)
                <tr>
                    <td>{{$key+1}}</td>
                    <td>{{$cinema['name']}}</td>
                    <td>{{$cinema['location']}}</td>
                    <td class="d-flex justify-content-center">
                        <form action="{{ route('admin.cinemas.restore', $cinema->id)}}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success">Kembalikan</button>
                        </form>
                        <form action="{{ route('admin.cinemas.delete_permanent', $cinema->id)}}" class="ms-2" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus Selamanya</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>

@endsection
