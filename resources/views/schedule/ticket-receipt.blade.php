@extends('templates.app')

@section('navbar')
    <div class="card w-25 d-block mx-auto my-5 p-4">
        <div class="d-flex justify-content-end mb-4">
            <a href="{{ route('tickets.export.pdf', $ticket['id']) }}" class="btn btn-secondary">Unduh (.pdf)</a>
        </div>
        <div class="card-body">
            {{-- lopping berdasarkan jumlah kursi yang dipilih --}}
            <p class="text-right"><b>{{ $ticket['schedule']['cinema']['name'] }}</b></p>
            @foreach ($ticket['rows_of_seats'] as $kursi)
                <div class="w-100">
                    <hr style="border: none; height: 1px; background-color: #ccc; border-top: 2px dashed #333;">
                    <b>{{ $ticket['schedule']['movie']['title'] }}</b>
                    <p>Tanggal : {{ \Carbon\Carbon::parse($ticket['ticketPayment']['booked_date'])->format('d F, Y') }}</p>
                    <p>Waktu : {{ \Carbon\Carbon::parse($ticket['hour'])->format('H:i') }}</p>
                    <p>Kursi : {{ $kursi }}</p>
                    <p>Harga Tiket : Rp. {{ number_format($ticket['schedule']['price'], 0, ',', '.') }}</p>
                </div>
            @endforeach
        </div>
    </div>
@endsection
