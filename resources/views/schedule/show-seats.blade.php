@extends('templates.app')

@section('navbar')
    <div class="container card my-5 p-4" style="margin-bottom: 10% !important;">
        <div class="card-body">
            <b>{{ $schedule['cinema']['name'] }}</b>
            <br>
            {{-- mengambil tanggal hari ini : Carbon::now() --}}
            <b> {{ \Carbon\Carbon::now()->format('d M, Y') }} || {{ $hour }}</b>

            <div class="d-flex justify-content-center">
                <div class="row w-50">
                    <div class="col-4">
                        <div style="width: 25%; height: 25%; background: #112646;"></div>
                        <p class="ms-2">Kursi kosong</p>
                    </div>
                    <div class="col-4">
                        <div style="width: 25%; height: 25%; background: #eaeaea;"></div>
                        <p class="ms-2">Kursi Terjual</p>
                    </div>
                    <div class="col-4">
                        <div style="width: 25%; height: 25%; background: #3e85ef;"></div>
                        <p class="ms-2">Kursi Dipilih</p>
                    </div>
                </div>
            </div>

            @php
                // membuat array isi A-H untuk baris, 1-18 untuk nomor kusri
                $row = range('A', 'H');
                $col = range(1, 18);
            @endphp
            {{-- looping untuk membuat baris A-H --}}
            @foreach ($row as $baris)
                <div class="d-flex justify-content-center my-1">
                    {{-- looping untuk membuat kursi di satu baris --}}
                    @foreach ($col as $kursi)
                        {{-- jika kursi nomor 7, tambahkan space kosong untuk jalan --}}
                        @if ($kursi == 6)
                            <div style="width: 35px;"></div>
                        @endif
                        @if ($kursi == 14)
                            <div style="width: 35px"></div>
                        @endif
                        @php
                            $seat = $baris . '-' . $kursi;
                        @endphp
                        @if (in_array($seat, $seatsFormat))
                            <div style="background: #eaeaea; border-radius: 20px 3px; width:45px; height: 45px; cursor: pointer;"
                                class="p-2 mx-1 text-dark ">
                                <span style="font-size: 12px;">{{ $baris }}+{{ $kursi }}</span>
                            </div>
                        @else
                            {{-- munculkan A-1 A-2 dst --}}
                            <div style="background: #112646; border-radius: 20px 3px; width:45px; height: 45px; cursor: pointer;"
                                class="p-2 mx-1 text-white "
                                onclick="selectedSeat('{{ $schedule->price }}', '{{ $baris }}', '{{ $kursi }}', this)">
                                <span style="font-size: 12px;">{{ $baris }}+{{ $kursi }}</span>
                            </div>
                        @endif
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>

    <div class="w-75 p-2  text-center fixed-bottom my-5"
        style="background: rgb(255, 255, 255);margin-left: 12%; border-radius: 20px;" id="wrapBtn">
        <b class="text-center p-3">LAYAR BIOSKOP</b>
        <div class="row w-75 " style="border: 1px solid #d1d1d1; margin-left: 12%;">
            <div class="col-6 text-center" style="border: 1px solid #d1d1d1">
                <p>Total Harga</p>
                <h5 id="totalPrice">RP. </h5>
            </div>
            <div class="col-6 text-center" style="border: 1px solid #d1d1d1">
                <p>Kursi dipilih</p>
                <h5 id="selectedSeats">-</h5>
            </div>
        </div>
        {{-- menyimpan value yang diperlukan untuk aksi ringkasan pemesanan --}}
        <input type="hidden" name="user_id" value="{{ Auth::user()->id }}" id="user_id">
        <input type="hidden" name="schedule_id" value="{{ $schedule->id }}" id="schedule_id">
        <input type="hidden" name="hour" value="{{ $hour }}" id="hour">
        <div style="color: rgb(0, 0, 0); font-weight: bold; cursor:not-allowed; margin-left: 25%; border-radius: 20px;"
            class="w-50 text-center mt-2" id="btnOrder">RINGKASAN PEMESANAN</div>
    </div>
@endsection


@push('script')
    <script>
        // array data kursi yang sudah dipilih
        let seats = [];
        let totalPriceData = null;

        function selectedSeat(price, row, col, el) {
            // membuat A-1 sesuai row dan col yang dipilih
            let seatItem = row + "-" + col;
            // cek apakah kursi ini udh ada di array seats
            let indexSeat = seats.indexOf(seatItem);
            // jika ada akan muncul index nya jika gaada -1
            if (indexSeat == -1) {
                // kalau gaada simpen kursi yang dipilih ke array
                seats.push(seatItem);
                // kasih warna biru muda ke element yang dipilih
                el.style.background = "red";
            } else {
                // kalau ada di array artinya klik kali ini untuk membatalkan pilihan (klikan ke 2 pada kursi )
                seats.splice(indexSeat, 1); //hapus item dari array
                // kembalikan warna ke biru tua
                el.style.background = "#112646";
            }
            // menghitung total harga sesuai kursi yang dipilih
            let totalPrice = price * (seats.length); //seats.length : jumlah item array
            totalPriceData = totalPrice;
            let totalPriceEl = document.querySelector("#totalPrice");
            totalPriceEl.innerText = "Rp " + totalPrice.toLocaleString();
            // memunculkan daftar kursi yang dipilih
            let selectedSeatsEl = document.querySelector("#selectedSeats");
            // seats.join(", ") mengubah array jdi string, dipisahkan dengan tnda tertentu
            selectedSeatsEl.innerText = seats.join(", ");


            // jika seats nya lebih dari / sama dengan 1 aktifkan order dan tambah fungsi onclick untuk proses data tiket
            let btnOrder = document.querySelector("#btnOrder");

            if (seats.length > 0) {
                btnOrder.style.background = '#112646';
                btnOrder.style.color = 'white';
                btnOrder.onclick = createTicketData;
                btnOrder.style.cursor = 'pointer';
            } else {
                btnOrder.style.background = '';
                btnOrder.style.color = '';
                btnOrder.style.cursor = '';
                btnOrder.onclick = null;
            }
        }

        function createTicketData() {
            // AJAX : asynchronus javascript and xml, jika mau akses data ke server melalui JS gunakan method ajax({}), bisa digunakan hanya melalui jquery ($)
            $.ajax({
                // routing untuk akses data
                url: "{{ route('tickets.store') }}",
                // http method
                method: "POST",
                // data yg akan dikirim (diambil pake Rquest $request)
                data: {
                    // CSRF token
                    _token: "{{ csrf_token() }}",
                    user_id: $("#user_id").val(),
                    schedule_id: $("#schedule_id").val(),
                    rows_of_seats: seats,
                    quantity: seats.length,
                    total_price: totalPriceData,
                    hour: $("#hour").val(),
                },
                success: function(response) {
                    // console.log(response)
                    // jika berhasil menambahkan data, arahkan halaman ke ticket order (ringkasan order)
                    // response : message & data
                    let ticketId = response.data.id;
                    window.location.href = `/tickets/${ticketId}/order`;
                },
                error: function(message) {
                    console.log(message);
                    alert("Terjadi kesalahan ketika membuat data tiket");
                }
            })
        }
    </script>
@endpush
