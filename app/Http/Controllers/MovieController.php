<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MovieExport;
use Yajra\DataTables\Facades\DataTables;

class MovieController extends Controller
{

    public function home() {
        // format pencarian data : where('column', 'operator', 'value')
        // jika operator ==/= operator bisa TIDAK DITULIS
        // operator ug digunakan : < kurang dari | > lebih dari | <> tidak sama dengan
        // format mengurutkan data : orderBy('column', 'DESC/ASC') -> z-a/9-0, ASC a-z/0-9
        // get() : mengambil seluruh data HASIL FILTER
        // limit(angka) : mengambil data dengan jumlah tertentu/dibatasi
        $movies = Movie::where('actived', 1)->orderBy('created_at', 'DESC')->limit(4)->get();
        return view('home', compact('movies'));
    }

    public function homeAllMovie(Request $request)
    {
        // ambil data dari input name="search_movie"
        $title = $request->search_movie;
        // kalau search_movie ngga kosong, cari data
        if ($title != "") {
            // operator LIKE : mencari data yang mirip/mengandung kata tertentu
            // % digunakan untuk mengaktifkan LIKE
            // %kata : mencari kata belakang
            // kata% : mencari kata depan
            // %kata% : mencari kata depan, tengah, belakang
            $movies = Movie::where('title', 'LIKE', '%'.$title.'%')->where('actived', 1)->orderBy('created_at', 'DESC')->get();
        } else {
            $movies = Movie::where('actived', 1)->orderBy('created_at', 'DESC')->get();
        }
        return view('movies', compact('movies'));

    }

    public function movieSchedules($movie_id, Request $request)
    {
        $sortPrice = $request['sort-price'];
        if ($sortPrice) {
            // karena mau mengurutkan berdasarkan price yang ada di scjedules, maka sorting (orderBy) disimpan di relasi with schedule
            $movie = Movie::where('id', $movie_id)->with(['schedules' => function ($q) use($sortPrice) {
                // $q : mewakilkan model Schedule
                // 'schedules' => function($q) {....} : melakukan filter/menjalankan eloquent didalam relasi
                $q->orderBy('price', $sortPrice);
            }, 'schedules.cinema'])->first();
        } else {
            // mengambil relasi didalam relasi
            // relasi cinema ada di schedule -> schedules.cinema (.)
            $movie = Movie::where('id', $movie_id)->with(['schedules', 'schedules.cinema'])->first();
            // first() : karena 1 data film, diambilnya satu
        }

        $sortAlfabet = $request['sort-alfabet'];
        if ($sortAlfabet) {
            // ambil collection, collection : hasil dari get, first, all
            // $movie->schedules mengacu ke data relasi schedules
            // sortBy : mengurutkan collection, orderBy: mengururkan query eloquent
            $movie->schedules = $movie->schedules->sortBy(function($schedule) {
                return $schedule->cinema->name; //mengurukan berdasarkan name dari relasi cinema, data yang dikembalikan yang sudah diurutkan asc dari name di cinema
            })->values();
        } elseif($sortAlfabet == 'DESC') {
            // kalau sorAlfabet bukan ASC, berarti DESC, gunakan sortByDesc
            $movie->schedules = $movie->schedules->sortByDesc(function($schedule) {
                return $schedule->cinema->name;
            })->values();
            // value() : ambil ulang data dari collection
        }

        $searchCinema = $request['search-cinema'];
        if ($searchCinema) {
            // filter collection, amvil relasi schedules hanya yang cinema_idnya sesuai dengan search-cinema
            $movie->schedules = $movie->schedules->where('cinema_id', $searchCinema)->values();
        }

        // list untuk dropdown bioskop, data murni yang tidak terfilter/sort apapun
        $listCinema = Movie::where('id', $movie_id)->with(['schedules', 'schedules.cinema'])->first();

        return view('schedule.detail-film', compact('movie', 'listCinema'));
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $movies = Movie::all();
        return view('admin.movie.index', compact('movies')); //movie ngikutin nama foldernya
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.movie.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'duration' => 'required',
            'genre' => 'required',
            'director' => 'required',
            'age_rating' => 'required|numeric',
            // mimes => jenis file yg boleh diupload
            'poster' => 'required|mimes:jpg,jpeg,png,svg,webp',
            'description' => 'required',
        ], [
            'title.required' => 'Judul film harus diisi',
            'duration.required'=> 'Durasi film harus diisi',
            'genre.required' => 'Genre film harus diisi',
            'director.required' => 'Sutradara harus diisi',
            'age_rating.required' => 'Usia minimal harus diisi',
            'age_rating.numeric' => 'Usia minimal harus diisi dgn angka',
            'poster.required' => 'Poster file harus diisi',
            'poster.mimes' => 'Poster file harus berupa JPG/JPEG/SVG/PNG/WEBP',
            'description.required' => 'Sinopsis harus diisi'
        ]);
        // ambil file yg diupload
        $gambar = $request->file('poster');
        // buat nama baru, nama acak untuk membedakan tiap file
        // abc-poster. jpg
        $namaGambar = Str::random(5) . "-poster." . $gambar->getClientOriginalExtension();
        // storeAs() berupa alamat file, visibility : public/private
        $path = $gambar->storeAs("poster", $namaGambar, "public");

        $createData = Movie::create([
            'title' => $request->title,
            'duration' => $request->duration,
            'genre' => $request->genre,
            'director' =>$request->director,
            'age_rating' => $request->age_rating,
            // yg disimpan di db lokasi file nya dari storeAs() -> $path
            'poster' => $path,
            'description' => $request->description,
            'actived' => 1
        ]);
        if ($createData) {
            return redirect()->route('admin.movies.index')->with('success', 'Berhasil tambah data');
        } else {
            return redirect()->back()->with('error', 'Gagal silahkan coba lagi');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Movie $movie)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $movie = Movie::find($id);
        return view('admin.movie.edit', compact('movie'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
            $request->validate([
            'title' => 'required',
            'duration' => 'required',
            'genre' => 'required',
            'director' => 'required',
            'age_rating' => 'required|numeric',
            // mimes => jenis file yg boleh diupload
            'poster' => 'mimes:jpg,jpeg,png,svg,webp',
            'description' => 'required',
        ], [
            'title.required' => 'Judul film harus diisi',
            'duration.required'=> 'Durasi film harus diisi',
            'genre.required' => 'Genre film harus diisi',
            'director.required' => 'Sutradara harus diisi',
            'age_rating.required' => 'Usia minimal harus diisi',
            'age_rating.numeric' => 'Usia minimal harus diisi dgn angka',
            'poster.' => 'Poster file harus diisi',
            'poster.mimes' => 'Poster file harus berupa JPG/JPEG/SVG/PNG/WEBP',
            'description.required' => 'Sinopsis harus diisi'
        ]);

        // data sebelumnya
        $movie = Movie::find($id);
        // jika ada file poster baru
        if ($request->file('poster')) {
            $fileSebelumnya = storage_path("app/public/" . $movie['poster']);
            // file_exists() : cek apakah file ada di storage/app/public/poster/nama.jpg
            if (file_exists($fileSebelumnya)) {
                // unlink() : hapus
                unlink($fileSebelumnya);
            }

            // ambil file yg diupload
            $gambar = $request->file('poster');
            // buat nama baru, nama acak untuk membedakan tiap file
            // abc-poster. jpg
            $namaGambar = Str::random(5) . "-poster." . $gambar->getClientOriginalExtension();
            // storeAs() berupa alamat file, visibility : public/private
            $path = $gambar->storeAs("poster", $namaGambar, "public");

        }


        $updateData = Movie::where('id', $id)->update([
            'title' => $request->title,
            'duration' => $request->duration,
            'genre' => $request->genre,
            'director' =>$request->director,
            'age_rating' => $request->age_rating,
            // ?? ternary : (if, jika ada ambil) ?? (else, jika gaada ambil yg di else)
            // kalau $path ada file baru, ambil. kalau gaada ambil yg di data $movie sebelumnua
            'poster' => $path ?? $movie['poster'],
            'description' => $request->description,
            'actived' => 1
        ]);
        if ($updateData) {
            return redirect()->route('admin.movies.index')->with('success', 'Berhasil Ubah data');
        } else {
            return redirect()->back()->with('error', 'Gagal silahkan coba lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Movie $movie, $id)
    {
        $movies = Movie::find($id);
        $photo_path = storage_path("app/public" . $movie['poster']);


        $deleteData = Movie::where('id', $id)->delete();
        if ($deleteData) {
            return redirect()->route('admin.movies.index')->with('success', 'Berhasil menghapus');
        } else {
            return redirect()->back()->with('failed', 'Gagal! coba lagi');
        }
    }

    public function aktif() {
        $movies = Movie::where('actived', 1)->get();
        return view('aktif', compact('movies'));
    }

    public function actived($id)
{
    // ambil data film dari database lewat id
    $movie = Movie::findOrFail($id);

    // toggle status aktif: kalau 1 jadi 0, kalau 0 jadi 1
    $newStatus = $movie->actived == 1 ? 0 : 1;

    $movie->actived = $newStatus;
    $movie->save();

    if ($movie) {
    return redirect()->route('admin.movies.index')->with('success', 'Berhasil Menonaktifkan film');
} else {
    return redirect()->back()->with('failed', 'Gagal Coba lagi');
}}


public function exportExcel ()
    {
        $file_name = "data-film.xlsx";
        return Excel::download(new MovieExport, $file_name);
    }

    public function trash()
    {
        $movies = Movie::onlyTrashed()->get();
        return view('admin.movie.trash', compact('movies'));
    }

    public function restore($id)
    {
        $movie = Movie::onlyTrashed()->find($id);
        $movie->restore();

        return redirect()->route('admin.movies.index')->with('success', 'Berhasil mengembalikan data!!');
    }

    public function deletePermanent($id)
    {
        $movie = Movie::onlyTrashed()->find($id);
        $movie->forceDelete();

        return redirect()->back()->with('success', 'Berhasil menghapus data selamanya!!');
    }

    public function dataForDatatables()
    {
        // siapkan query eloquent dari model movie
        $movies = Movie::query();
        // DataTables::of($movies) : menyiapkan data untuk Datatables, data diambil dari $movies
        return DataTables::of($movies)
        ->addIndexColumn()
        // memberikan nomor 1,2,dst di column table
        // addColumn() : menambahkan data selain dari table movies, digunakan untuk button aksi dan data yang perlu di manipulasi
        ->addColumn('imgPoster', function($data) {
            $urlImage = asset('storage') . "/" . $data['poster'];
            // menambahkan data baru bernama imgPoster dengan hasil tag img yang link nya udh nyambung ke storage "' untuk konten ke variable
            return '<img src="'. $urlImage .'"width="150">' ;
        })
        ->addColumn('activedBadge', function($data) {
            // membuat data actived badge yang akan mengembalikan badge warna sesuai status
            if ($data->actived == 1) {
                return '<span class="badge badge-success">Aktif</span>';
            } else {
                return '<span class="badge badge-secondary">Non-Aktif</span>';
            }
        })
        ->addColumn('buttons', function($data) {
            $jsonData = e(json_encode($data));
            $btnDetail = '<button class="btn btn-secondary" onclick="showModal('. $jsonData .')">Detail</button>';
            $btnEdit = '<a href="'. route('admin.movies.edit', $data['id']) .'" class="btn btn-primary">Edit</a>';
            $btnDelete = '<form action="'. route('admin.movies.delete', $data['id']) .'" method="POST">'.
                            csrf_field() .
                            method_field('DELETE').
                            '<button type="submit" class="btn btn-danger">Hapus</button>
                        </form>';
            $btnNonAktif = '';
            if ($data->actived == 1) {
                $btnNonAktif = '<form action="'. route('admin.movies.actived', $data['id']) .'" method="POST">'.
                            csrf_field() .
                            method_field('PATCH').
                            '<button type="submit" class="btn btn-warning">Non-Aktif</button>
                        </form>';
            }
            return '<div class="d-flex justify-content-center gap-3">'. $btnDetail . $btnDelete . $btnEdit . $btnNonAktif .'</div>';
        })
        // rawColumns([]) : mendaftarkan column yang dibuat di addcolumn
        ->rawColumns(['imgPoster', 'activedBadge', 'buttons'])
        ->make(true); //mengubah query menjadi JSON (format yang bisa dibaca datatables)
    }

    public function dataChart()
    {
        $movieActive = Movie::where('actived', 1)->count();
        $movieNonActive = Movie::where('actived', 0)->count();

        $labels = ['Film Aktif', 'Film Non-Aktif'];
        $data = [$movieActive, $movieNonActive];

        return response()->json([
            'labels' => $labels,
            'data' => $data
        ]);
    }


}


