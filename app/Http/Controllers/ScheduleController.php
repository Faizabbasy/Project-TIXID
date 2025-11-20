<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Cinema;
use App\Models\Movie;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ScheduleExport;
use Yajra\DataTables\Facades\DataTables;

class ScheduleController extends Controller
{
    public function index()
    {
        $cinemas = Cinema::all();
        $movies = Movie::all();
        $schedules = Schedule::with(['cinema', 'movie'])->get();

        return view('staff.schedule.index', compact('cinemas', 'movies', 'schedules'));
    }

public function store(Request $request)
    {
        $request->validate([
            'cinema_id' => 'required',
            'movie_id' => 'required',
            'price' => 'required|numeric',
            'hours.*' => 'required|date_format:H:i'
        ], [
            'cinema_id.required' => 'Bioskop wajib diisi!',
            'movie_id.required' => 'Movie wajib diisi!',
            'price.required' => 'Harga wajib diisi!',
            'price.numeric' => 'Harga wajib bernilai angka',
            'hours.*.required' => 'Jam tayang wajib diisi!',
            'hours.*.date_format' => 'Jam tayang wajib diisi dengan jam:menit',
        ]);
        // value() => hanya mengambil field tertentu
        $hours = Schedule::where('cinema_id', $request->cinema_id)->where('movie_id', $request->movie_id)->value('hours');
        // ??  ternary untuk mengatasi null jika tidak ada data sebelumnya
        $hoursBefore = $hours ?? [];
        // menggabungakan array dengan array
        $mergeHours = array_merge($hoursBefore, $request->hours);
        // untuk menghilankan data duplikat
        $newHours = array_unique($mergeHours);
        // array pertama mencari data kalau ketemu bakal update, kalau tidak semua bakal terbuat
        $createSchedule = Schedule::updateOrCreate([
            'cinema_id' => $request->cinema_id,
            'movie_id' => $request->movie_id,
        ], [
            'hours' => $newHours,
            'price' => $request->price,
        ]);

        if ($createSchedule) {
            return redirect()->route('staff.schedules.index')->with('success', 'Berhasil menambahkan data!');
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi');
}
}

    public function edit($id)
    {
        $schedule = Schedule::where('id', $id)->with('cinema', 'movie')->first();
        return view('staff.schedule.edit', compact('schedule'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'price' => 'required|numeric',
            'hours.*' => 'required|date_format:H:i'
        ], [
            'price.required' => 'Harga harus diisi',
            'price.numeric' => 'Harga harus diisi dengan angka',
            'hours.*.required' => 'Jam tayang harus diisi minimal satu data',
            'hours.*.date_format' => 'Jam tayang harus diisi dengan format jam:menit',
        ]);

        $updateData = Schedule::where('id', $id)->update([
            'price' => $request->price,
            'hours' => json_encode(array_unique($request->hours)), // ✅ simpan sebagai JSON
        ]);

        return $updateData
            ? redirect()->route('staff.schedules.index')->with('success', 'Berhasil Update Data')
            : redirect()->back()->with('error', 'Gagal coba lagi');
    }

    public function destroy($id)
    {
        Schedule::where('id', $id)->delete();
        return redirect()->route('staff.schedules.index')->with('success', 'Berhasil Hapus Data');
    }

    public function trash()
    {
        $schedules = Schedule::onlyTrashed()->with(['cinema', 'movie'])->get();
        return view('staff.schedule.trash', compact('schedules'));
    }

    public function restore($id)
    {
        $schedule = Schedule::onlyTrashed()->find($id);
        $schedule->restore();

        return redirect()->route('staff.schedules.index')->with('success', 'Berhasil mengembalikan data!!');
    }

    public function deletePermanent($id)
    {
        $schedule = Schedule::onlyTrashed()->find($id);
        $schedule->forceDelete();

        return redirect()->back()->with('success', 'Berhasil menghapus data selamanya!!');
    }

    public function exportSchedule()
    {
        $file_name = "data-film.xlsx";
        return Excel::download(new ScheduleExport, $file_name);
    }

    public function dataForDatatables() {
        $schedules = Schedule::with(['cinema', 'movie']);
        return DataTables::of($schedules)
        ->addIndexColumn()
        ->addColumn('cinemaName', function($data) {
            if ($data['cinema']) {
                            return '<span>'.$data['cinema']['name'] ?? '-' .'</span>';

            } else {
                return '-';
            }
        })
        ->addColumn('movieName', function($data) {
            if ($data['movie']) {
                            return '<span>' . $data['movie']['title'] ?? '-' . '</span>';

            } else {
                return '-';
            }
        })
        ->addColumn('price', function($data) {
            return 'Rp. ' . number_format($data['price'], 0, ',', '.') . '';
        })
        ->addColumn('hours', function($data) {
            $list = '';
            foreach($data['hours'] as $hours) {
                $list .= '<li>' . $hours . '</li>';
            }
            return '<ul>' . $list . '</ul>';
        })
        ->addColumn('buttons', function($data) {
            $btnEdit = '<a href="'. route('staff.schedules.edit', $data->id) .'" class="btn btn-primary">Edit</a>';
            $btnDelete = '<form action="'. route('staff.schedules.delete', $data->id) .'" method="POST">'.
                            csrf_field() .
                            method_field('DELETE').
                            '<button type="submit" class="btn btn-danger">Hapus</button>
                        </form>';
            return '<div class="d-flex justify-content-center gap-3">' . $btnDelete . $btnEdit .'</div>';
        })
        // rawColumns([]) : mendaftarkan column yang dibuat di addcolumn
        ->rawColumns(['cinemaName', 'movieName', 'price', 'hours', 'buttons'])
        ->make(true); //mengubah query menjadi JSON (format yang bisa dibaca datatables)
    }
}
