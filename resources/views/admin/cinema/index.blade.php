@extends('templates.app')

@section('navbar')
    <div class="container mt-5">
        @if (Session::get('failed'))
            <div class="alert alert-danger p-2 mt-4 rounded">{{Session::get('failed')}}</div>
        @endif
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.cinemas.export') }}" class="btn btn-secondary me-2">Export (.xlsx)</a>
            <a href="{{ route('admin.cinemas.trash') }}" class="btn btn-secondary me-2">Data Sampah</a>
            <a href="{{ route('admin.cinemas.create') }}" class="btn btn-success">Tambah Data</a>
        </div>
        @if (Session::get('success'))
            <div class="alert alert-success p-2 mt-4 rounded">{{Session::get('success')}}</div>
        @endif
        <table class="table table-responsive table-bordered mt-3" id="cinemaTable">
            <thead>
            <tr>
                <th>No.</th>
                <th>Nama Bioskop</th>
                <th>Lokasi</th>
                <th>Aksi</th>
            </tr>
            </thead>
            <tbody></tbody>
            {{-- karena all() banyak data maka akan berbentuk arraym munculinnya gunakan foreach --}}
            {{-- $cinemas dari campact --}}
            {{-- key = indexnya item = isinya --}}
        </table>
    </div>
@endsection

@section('Footer')

@endsection

@push('script')
<script>
        $(function() {
            // $ memanggil jquery jS
            // membuat tampilang datatable di id="movieTable"
            $('#cinemaTable').DataTable({
                // memberi tandaload pas lagi memproses controller
                processing: true,
                // data yang disajikan di proses di controller (server side)
                serverSide: true,
                // route untuk menuju controller yang memproses datatable
                ajax: "{{ route('admin.cinemas.datatables') }}",

                columns: [ // menentukan urutan td
                    //  {data: namaDataAtauNamaColumn, name: namaDataAtauNamaColumn, orderable: TRUE/FALSE,searchable: TRUE/FALSE }
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'name', name: 'name', orderable: true, searchable: true },
                    { data: 'location', name: 'location', orderable: true, searchable: true },
                    { data: 'buttons', name: 'buttons', orderable: false, searchable: false }
                    // kalau mau ditambah aksi order -> orderable: true, kalau ngga mau ada sort di data tersebut -> orderable : dalse
                    // kalau mau disertakan pada proses pencarian -> searchable: true, kalau ngga mau disertakan untuk mencari data -> searchable: false
                ]
            })
        })
    </script>
@endpush
