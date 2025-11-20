@extends('templates.app')

@section('navbar')
    <div class="container my-5">
        <div class="d-flex justify-content-end">
            <a href="{{ route('staff.promos.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        <h5>Data Sampah : Promo</h5>
        <table class="table table-responsive table-bordered mt-3">
            <tr>
                <th>No.</th>
                <th>Kode Promo</th>
                <th>Total Potongan</th>
                <th>Aksi</th>
            </tr>

            @foreach ($promos as $key => $item)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $item['promo_code'] }}</td>
                    <td>
                        @if ($item['type'] === 'percent' && $item['discount'] <= 100)
                            {{ $item['discount'] }}%
                        @elseif ($item['type'] === 'rupiah' && $item['discount'] >= 1000)
                            Rp. {{ number_format($item->discount, 0, ',', '.') }}
                        @endif
                    </td>
                    <td class="d-flex justify-content-center">
                        <form action="{{ route('staff.promos.restore', $item->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success">Kembalikan</button>
                        </form>
                        <form action="{{ route('staff.promos.delete_permanent', $item->id) }}" class="ms-2"
                            method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus Selamanya</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    @endsection
    @section('Footer')
    @endsection
