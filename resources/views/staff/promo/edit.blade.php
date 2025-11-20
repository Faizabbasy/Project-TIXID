@extends('templates.app')

@section('navbar')

    <div class="w-75 d-block mx-auto mt-5 p-4">
        <form action="{{ route('staff.promos.update', $promo['id']) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="promo_code" class="form-label">Kode Promo</label>
                <input type="text" name="promo_code" id="promo_code" class="form-control @error('promo_code') is-invalid @enderror" value="{{ old('promo_code', $promo['promo_code']) }}">
                @error('promo_code')
                    <small class="text-danger">{{$message}}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="type" class="form-label">Tipe Promo</label>
                <select aria-label="Default select example" name="type" id="type" class="form-select @error('type')
                    is-invalid
                @enderror" >
                    <option value="" >Pilih</option>
                    <option value="percent" @selected(old('type', $promo['type']) == "percent")>%</option>
                    <option value="rupiah" @selected(old('type', $promo['type']) == "rupiah")>Rupiah</option>
                </select>
                @error('type')
                    <small class="text-danger">{{$message}}</small>
                @enderror
            </div>
                <div class="mb-3">
                <label for="discount" class="form-label">Jumlah Potongan</label>
                <input type="text" name="discount" id="discount" class="form-control @error('discount') is-invalid @enderror" value="{{ $promo['discount'] }}">
                @error('discount')
                    <small class="text-danger">{{$message}}</small>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Kirim Data</button>
        </form>
    </div>
    </div>

@endsection

@section('Footer')

@endsection
