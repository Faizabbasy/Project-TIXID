<?php

namespace App\Http\Controllers;

use App\Models\Cinema;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\BioskopExport;
use Yajra\DataTables\Facades\DataTables;


class CinemaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // mengambil data dari model
        // mengambil semua data di model Cinema/table cinemas
        $cinemas = Cinema::all();
        // mengirim data ke blade -> compact('namavariable')
        return view('admin.cinema.index', compact('cinemas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.cinema.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
        {
            $request->validate([
                'name' => 'required',
                'location' => 'required|min:10'
            ], [
                'name.required' => 'Nama Bioskop harus diisi',
                'location.required' => 'Lokasi Bioskop harus diisi',
                'location.min' => 'Lokasi Bioskop harus diisi minam 10 karakter',
            ]);
            $createData = Cinema::create([
                'name' => $request->name,
                'location' => $request->location,
            ]);
            if ('$createData') {
                return redirect()->route('admin.cinemas.index')->with('success',
                'Berhasil membuat data!');
            }else {
                return redirect()->back()->with('error', 'Gagal! silahkan coba lagi');
            }
    }

    /**
     * Display the specified resource.
     */
    public function show(Cinema $cinema)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        // {$id} : ngambil data dari {id} routenya
        // find{$id} : mencari data cinema yang id nya sesuai dengan isi $id
        $cinema = Cinema::find($id);
        return view('admin.cinema.edit', compact('cinema'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cinema $cinema, $id)
    {
        $request -> validate([
            'name' => 'required|min:3',
            'location' => 'required|min:10'
        ], [
            'name.required' => 'Nama Bioskop harus diisi',
            'name.min' => 'Nama Bioskop harus diisi minimal 3 karakter',
            'location.required' => 'Lokasi Bioskop harus diisi',
            'location.min' => 'Lokasi Bioskop harus diisi minimal 10 karakter',
        ]);
        // kirim data
        // where('id, $id) : mencari data cinema yang id nya sesuai dengan isi $id
        $updateData = Cinema::where('id', $id)->update([
            'name' => $request->name,
            'location' => $request->location
        ]);
        // perpindahan halaman
        if ($updateData) {
            return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil mengubah');
        } else {
            return redirect()->back()->with('failed,', 'Gagal! Silahkan Coba Lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cinema $cinema, $id)
    {
        $deleteData = Cinema::where('id', $id)->delete();
        if ($deleteData) {
            return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil menghapus');
        } else {
            return redirect()->back()->with('failed', 'Gagal! Silahkan Coba Lagi');
        }
    }

    public function exportExcel ()
    {
        $file_name = "data-bioskop.xlsx";
        return Excel::download(new BioskopExport, $file_name);
    }

    public function trash()
    {
        $cinemas = Cinema::onlyTrashed()->get();
        return view('admin.cinema.trash', compact('cinemas'));
    }

    public function restore($id)
    {
        $cinemas = Cinema::onlyTrashed()->find($id);
        // restore() : mengembalikan data ke belum dihapus
        $cinemas->restore();
        return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil mengembalikan data!!');
    }

    public function deletePermanent($id)
    {
        $cinemas = Cinema::onlyTrashed()->find($id);
        // forceDelete() : hapus selamanya dari database
        $cinemas->forceDelete();
        return redirect()->back()->with('success', 'Berhasil mengepaus data selamanya!!');
    }

    public function dataForDatatables()
    {
        // siapkan query eloquent dari model movie
        $cinemas = Cinema::query();
        // DataTables::of($movies) : menyiapkan data untuk Datatables, data diambil dari $movies
        return DataTables::of($cinemas)
        ->addIndexColumn()
        // memberikan nomor 1,2,dst di column table
        // addColumn() : menambahkan data selain dari table movies, digunakan untuk button aksi dan data yang perlu di manipulasi
        ->addColumn('buttons', function($data) {
            $btnEdit = '<a href="'. route('admin.cinemas.edit', $data['id']) .'" class="btn btn-primary">Edit</a>';
            $btnDelete = '<form action="'. route('admin.cinemas.delete', $data['id']) .'" method="POST">'.
                            csrf_field() .
                            method_field('DELETE').
                            '<button type="submit" class="btn btn-danger">Hapus</button>
                        </form>';
            return '<div class="d-flex justify-content-center gap-3">' . $btnDelete . $btnEdit .'</div>';
        })
        // rawColumns([]) : mendaftarkan column yang dibuat di addcolumn
        ->rawColumns(['buttons'])
        ->make(true); //mengubah query menjadi JSON (format yang bisa dibaca datatables)
    }

    public function listCinema()
    {
        $cinemas = Cinema::all();
        return view('schedule.cinemas', compact('cinemas'));
    }

    public function cinemaSchedules($cinema_id)
    {
        // whereHas ('namarelasi', function($q) {...} : argumen 1 (nama relasi))
        $schedules = Schedule::where('cinema_id', $cinema_id)->with('movie')->whereHas
        ('movie', function($q) {
            $q->where('actived', 1);
        })->get();
        return view('schedule.cinema-schedule', compact('schedules'));
    }
}
