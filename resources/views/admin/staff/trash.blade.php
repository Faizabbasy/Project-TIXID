@extends('templates.app')

@section('navbar')

    <div class="container my-5">
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.staff.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
        @if (Session::get('success'))
            <div class="alert alert-success">{{Session::get('success')}}</div>
        @endif
        <h3 class="my-3">Data Sampah : Jadwal Tayangan</h3>
        <table class="table table-bordered">
            <tr>
                <th>#</th>
                <th>Nama Lengkap</th>
                <th>Email</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
            @foreach ($staff as $key => $item)
                <tr>
                    <td>{{$key+1}}</td>
                    <td>{{$item['name']}}</td>
                    <td>{{$item['email']}}</td>
                    <td>
                        <span class="@if ($item['role'] === 'admin') bg-primary-subtle fw-semibold text-primary
                        @elseif ($item['role'] === 'staff') bg-success-subtle fw-semibold text-success @endif
                        px-2 py-1 rounded">
                        {{ $item['role'] }}
                        </span>
                    </td>
                    <td class="d-flex justify-content-center">
                        <form action="{{ route('admin.staff.restore', $item->id)}}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success">Kembalikan</button>
                        </form>
                        <form action="{{ route('admin.staff.delete_permanent', $item->id)}}" class="ms-2" method="POST">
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
