@extends('templates.app')

@section('navbar')
    <div class="container mt-5">
        @if (Session::get('failed'))
            <div class="alert alert-danger p-2 mt-4 rounded">{{Session::get('failed')}}</div>
        @endif
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.staff.export') }}" class="btn btn-secondary me-2">Export (.xlsx)</a>
            <a href="{{ route('admin.staff.trash') }}" class="btn btn-secondary me-2">Data Sampah</a>
            <a href="{{ route('admin.staff.create') }}" class="btn btn-success">Tambah Data</a>
        </div>
        @if (Session::get('success'))
            <div class="alert alert-success p-2 mt-4 rounded">{{Session::get('success')}}</div>
        @endif
        <table class="table table-responsive table-bordered mt-3" id="staffTable">
            <tr>
                <th>No.</th>
                <th>Nama Lengkap</th>
                <th>Email</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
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
        $('#staffTable').DataTable({
            destroy: true,
            processing: true,
            serverSide: true,
            ajax: "{{ route('admin.staff.datatables') }}",

            columns:[
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                { data: 'name', name: 'name', orderable: true, searchable: true},
                { data: 'email', name: 'email', orderable: true, searchable: true},
                { data: 'role', name: 'role', orderable: true, searchable: true},
                { data: 'buttons', name: 'buttons', orderable: false, searchable: false}
            ]
        })
    })
</script>
@endpush
