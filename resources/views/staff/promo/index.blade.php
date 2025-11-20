@extends('templates.app')

@section('navbar')
    <div class="container mt-5">
        @if (Session::get('login'))
            <div class="alert alert-success">{{ Session::get('login') }},
                <b>Selamat Datang {{ Auth::user()->name }}</b>
            </div>
        @endif
        <h5>Data Promo</h5>

        <div class="d-flex justify-content-end">
            <a href="{{ route('staff.promos.export') }}" class="btn btn-secondary me-2">Export (.xlsx)</a>
            <a href="{{ route('staff.promos.trash') }}" class="btn btn-secondary me-2">Data Sampah</a>
            <a href="{{ route('staff.promos.create') }}" class="btn btn-success">Tambah data</a>
        </div>

        <table class="table table-responsive table-bordered mt-3" id="promoTable">
            <thead>
            <tr>
                <th>No.</th>
                <th>Kode Promo</th>
                <th>Total Potongan</th>
                <th>Aksi</th>
            </tr>
            </thead>
            <tbody></tbody>


            {{-- @foreach ($promos as $key => $item)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $item['promo_code'] }}</td>
                    <td>
                        @if ($item['type'] === 'percent' && $item['discount'] <= 100)
                            {{ $item['discount'] }}%
                        @elseif ($item['type'] == 'rupiah' && $item['discount'] >= 1000)
                            Rp. {{ number_format($item->discount, 0, ',', '.') }}
                        @endif
                    </td>

                    <td>
                        <div class="d-flex justify-content-center">
                            <a href="{{ route('staff.promos.edit', $item->id) }}" class="btn btn-primary">Edit</a>

                            <form action="{{ route('staff.promos.delete', $item->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger ms-2">Hapus</button>
                            </form>
                            <form action="{{ route('staff.promos.actived', $item->id)}}" method="POST">
                                @csrf
                                @method('PATCH')
                                @if ($item['activated'] == 1)
                                    <button type="submit" class="btn btn-warning">Non-Aktifkan Promo</button>
                                @else
                                    <button type="submit" class="btn btn-success">Aktifkan Promo</button>
                                @endif
                            </form>
                        </div>
                    </td>
                    </td>

                </tr>
            @endforeach --}}
        </table>
    @endsection

    @section('Footer')
    @endsection

    @push('script')
        <script>
            $(function() {
                $('#promoTable').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: "{{ route('staff.promos.datatables') }}",

                    columns:[
                        { data: 'DT_RowIndex', name: 'RowIndex', orderable: false, searchable: false},
                        { data: 'promo_code', name: 'promo_code', orderable: true, searchable: true},
                        { data: 'hasil', name: 'hasil', orderable: true, searchable: true},
                        { data: 'discount', name: 'discount', visible: false, searchable: true},
                        { data: 'activedBadge', name: 'activedBadge', orderable: true, searchable: true },
                        { data: 'buttons', name: 'buttons', orderable: false, searchable: false }

                    ]
                })
            })
        </script>
    @endpush
