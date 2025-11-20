@extends('templates.app')

@section('navbar')
    <link rel="stylesheet" href="{{ asset('css/detail.css') }}">
    <div class="container pt-5">
        <div class="w-75 d-block m-auto d-flex">
            <div style="width: 150px; height: 200px;">
                <img src="{{ asset('storage/' . $movie['poster']) }}" alt="" class="w-100 ">
            </div>
            <div class="ms-5 mt-4" style="margin-left: 43px !important;">
                <h5 class="fw-semibold">{{ $movie['title'] }}</h5>
                <table>
                    <tr>
                        <td><b class="text-secondary">Genre</b></td>
                        <td class="px-3"></td>
                        <td>{{ $movie['genre'] }}</td>
                    </tr>
                    <tr>
                        <td><b class="text-secondary">Duration</b></td>
                        <td class="px-3"></td>
                        <td>{{ $movie['duration'] }}</td>
                    </tr>
                    <tr>
                        <td><b class="text-secondary">Director</b></td>
                        <td class="px-3"></td>
                        <td>{{ $movie['director'] }}</td>
                    </tr>
                    <tr>
                        <td><b class="text-secondary">Age Rating</b></td>
                        <td class="px-3"></td>
                        <td><span class="badge badge-danger">{{ $movie['age_rating'] }}</span></td>
                    </tr>
                </table>
            </div>
        </div>
        <div class="w-100 row mt-5">
            <div class="col-6 pe-5">
                <div class="d-flex flex-column justify-content-end align-items-end">
                    <div class="d-flex align-items-center">
                        <h3 class="text-warning me-2">9.2</h3>
                        <div class="" style="margin-top: -8px !important;">
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                        </div>
                    </div>
                    <small>4.414 Vote</small>
                </div>
            </div>
            <div class="col-6 ps-5" style="border-left: 2px solid #c7c7c7">
                <div class="d-flex align-items-center" style="padding-bottom: 13px">
                    <div class="fas fa-heart text-danger me-2"></div>
                    <div class="fas fa-heart text-danger me-2"></div>
                    <div class="fas fa-heart text-danger me-2"></div>
                    <b>Added To Watchlist</b>
                </div>
                <small> People</small>
            </div>
            <div class="d-flex w-100 mt-3 gap-2">
                <div class="mt-2 dropdown">
                    <button class="btn-bgr btn rounded-3 shadow-lg dropdown-toggle" id="btn-button" type="button"
                        id="dropdownMenuButton" data-mdb-dropdown-init data-mdb-ripple-init aria-expanded="false">
                        <i class="fas fa-location-dot me-2"></i> Bioskop
                    </button>
                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                        @foreach ($listCinema['schedules'] as $schedule)
                            <li><a href="?search-cinema={{ $schedule['cinema']['id'] }}"
                                    class="dropdown-item">{{ $schedule['cinema']['name'] }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div class="mt-2 dropdown">
                    <button class="btn-bgr btn rounded-3 shadow-lg dropdown-toggle" id="btn-button" type="button"
                        id="dropdownMenuButton" data-mdb-dropdown-init data-mdb-ripple-init aria-expanded="false">
                        <i class="fas fa-location-dot me-2"></i> Sortir
                    </button>
                    @php
                        // ambil nilai tanda tanya ? di url : request()->get('nama-params')
                        if (request()->get('sort-price')) {
                            // kalau di url ada ?sort-price=
                            // cek jika nilai di url sekarang ASC, maka berikutnya DESC
                            if (request()->get('sort-price') == 'ASC') {
                                $typePrice = 'DESC';
                            } else {
                                $typePrice = 'ASC';
                            }
                        } else {
                            // kalau di url gaada ?sort-price= berarti baru pertama kali klik sortir isi default menjadi asc
                            $typePrice = 'ASC';
                        }

                        if (request()->get('sort-alfabet')) {
                            // kalau di url ada ?sort-price=
                            // cek jika nilai di url sekarang ASC, maka berikutnya DESC
                            if (request()->get('sort-alfabet') == 'ASC') {
                                $typeAlfabet = 'DESC';
                            } else {
                                $typeAlfabet = 'ASC';
                            }
                        } else {
                            // kalau di url gaada ?sort-price= berarti baru pertama kali klik sortir isi default menjadi asc
                            $typeAlfabet = 'ASC';
                        }
                    @endphp
                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                        {{-- href="?" tanda tanya digunakan untuk mengirimkan query params melalui http method get atau a href. biasanya digunakan untuk search, sort, limit --}}
                        <li><a class="dropdown-item" href="?sort-price={{ $typePrice }}">Harga</a></li>
                        <li><a class="dropdown-item" href="?sort-alfabet={{ $typeAlfabet }}">Alfabet</a></li>
                    </ul>
                </div>
            </div>
            <div class="mb-5">
                @foreach ($movie['schedules'] as $schedule)
                    <div class="w-100 my-3">
                        <div class="d-flex justify-content-between">
                            <div>
                                <i class="fa-solid fa-building"></i><b class="ms-2">{{ $schedule['cinema']['name'] }}</b>
                            </div>
                            <div>
                                <b>Rp . {{ number_format($schedule['price'], 0, ',', '.') }}</b>
                            </div>
                        </div>
                        <br>
                        <small class="ms-3">{{ $schedule['cinema']['location'] }}</small>
                        <div class="d-flex gap-3 ps-3 my-2">
                            @foreach ($schedule['hours'] as $index => $hours)
                                {{-- this : mengirimkan element html ini ke js untuk di manipulasi --}}
                                <div class="btn btn-outline-secondary" style="cursor: pointer"
                                    onclick="selectedHour('{{ $schedule->id }}', '{{ $index }}', this)">
                                    {{ $hours }}</div>
                            @endforeach
                        </div>
                    </div>
                    <hr>
                @endforeach
                <div class="bbyg w-85 p-2 mt-5 bg-success text-center d-flex justify-content-center align-items-center m-auto rounded-3"
                    style="box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2)" id="wrapBtn">
                    {{-- disabled button = kalau di a href (javascript:void(0)) --}}
                    <a href="javascript:void(0)" id="btnTicket"><i class="fa-solid fa-ticket"></i>BELI TIKET</a>
                </div>

            </div>
        </div>
    @endsection

    @section('footer')
    @endsection

    @push('script')
        <script>
            let elementBefore = null;

            function selectedHour(scheduleId, hourId, el) {
                // jika element sebelumnya ada dan sekarang pindah ke element lain kliknya. ubah element sebelumnya jadi putih lagi
                if (elementBefore) {
                    // ubah styling css : style.property
                    elementBefore.style.background = "";
                    elementBefore.style.color = "";
                    // property css kebab (border-color) di js jadi camel (borderColor)
                    elementBefore.style.borderColor = "";
                }
                // kasi warna ke element baru
                el.style.background = "#112646";
                el.style.color = "white";
                el.style.borderColor = "#112646";
                // update element sebelumnya pake element baru
                elementBefore = el;

                let wrapBtn = document.querySelector("#wrapBtn");
                let btnTicket = document.querySelector("#btnTicket");
                // kasi warna biru ke div wrap dan hilangkan warna abu
                // warna abu dari 'bg-light' class bootstrap
                wrapBtn.classList. remove('bg-light');
                wrapBtn.style.background = "#112646";
                // siapkan route
                let url = "{{ route('schedules.show_seats', ['scheduleId' => ':scheduleId', 'hourId' => ':hourId']) }}"
                    .replace(':scheduleId', scheduleId) //ubah parameter (:) dgn valuedari js
                    .replace(':hourId', hourId);
                // isi url ke href btnTicket
                btnTicket.href = url;
                btnTicket.style.color = 'white';
            }
        </script>
    @endpush
