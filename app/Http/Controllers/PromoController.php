<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PromoExport;
use Yajra\DataTables\Facades\DataTables;

class PromoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $isDeleted = $request->boolean('deleted');

        // $promos = $isDeleted
        //     ? Promo::onlyTrashed()->get()
        //     : Promo::all();
        // ini buat kalo misal
        $promos = Promo::all();
        return view('staff.promo.index', compact('promos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('staff.promo.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
            $request->validate([
            'promo_code' => 'required|min:3',
            'type' => 'required',
            'discount' => 'required'
        ],[
            'promo_code.required' => 'Kode Promo Harus Diisi',
            'promo_code.min' => 'Kode Promo Minimal Diisi 3 Karakter',
            'type.required' => 'Type Promo Harus Diisi',
            'discount' => 'Jumlah Potongan Harus Diisi'
        ]);

        if ($request->type === 'percent' && $request->discount > 100) {
            return redirect()->back()->withErrors(['discount' => 'Jika Memilih Persen, Potongan Tidak Lebih Dari 100'])->withInput();
        }elseif ($request->type === 'rupiah' && $request->discount < 1000) {
            return redirect()->back()->withErrors(['discount' => 'Jika Memilih Rupiah, Potongan Tidak Kurang Dari 1000'])->withInput();
        }

        $createData = Promo::create([
            'promo_code' => $request->promo_code,
            'type' => $request->type,
            'discount' => $request->discount
        ]);
        // return redirect()->route('staff.promos.index')->with('success', 'Berhasil Menambahkan Data');

        if ($createData) {
            return redirect()->route('staff.promos.index')->with('success', 'Berhasil Menambahkan Data');
        }else {
            return redirect()->back()->with('error', 'Gagal Silahkan Coba Lagi!');
        }

    }

    /**
     * Display the specified resource.
     */
    public function show(Promo $promo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $promo = Promo::find($id);
        return view('staff.promo.edit', compact('promo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Promo $promo,$id)
    {
            $request->validate([
            'promo_code' => 'required|min:3',
            'type' => 'required',
            'discount' => 'required'
        ],[
            'promo_code.required' => 'Kode Promo Harus Diisi',
            'promo_code.min' => 'Kode Promo Minimal Diisi 3 Karakter',
            'type.required' => 'Type Promo Harus Diisi',
            'discount' => 'Jumlah Potongan Harus Diisi'
        ]);

        if ($request->type === 'percent' && $request->discount > 100) {
            return redirect()->back()->withErrors(['discount' => 'Jika Memilih Persen, Potongan Tidak Lebih Dari 100'])->withInput();
        }elseif ($request->type === 'rupiah' && $request->discount < 1000) {
            return redirect()->back()->withErrors(['discount' => 'Jika Memilih Rupiah, Potongan Tidak Kurang Dari 1000'])->withInput();
        }
        $updateData = Promo::where('id', $id)->update([
            'promo_code' => $request->promo_code,
            'type' => $request->type,
            'discount' => $request->discount
        ]);
        // perpindahan halaman
        if ($updateData) {
            return redirect()->route('staff.promos.index')->with('success', 'Berhasil mengubah');
        } else {
            return redirect()->back()->with('failed,', 'Gagal! Silahkan Coba Lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Promo $promo,$id)
    {
        $deleteData = Promo::find($id)->delete();
        return redirect()->back()->with('success', 'Berhasil Hapus Data');

    }

     public function exportExcel ()
    {
        $file_name = "data-promo.xlsx";
        return Excel::download(new PromoExport, $file_name);
    }


    public function trash()
    {
        $promos = Promo::onlyTrashed()->get();
        return view('staff.promo.trash', compact('promos'));
    }

    public function restore($id)
    {
        $promo = Promo::onlyTrashed()->find($id);
        $promo->restore();

        return redirect()->route('staff.promos.index')->with('success', 'Berhasil mengembalikan data!!');
    }

    public function deletePermanent($id)
    {
        $promo = Promo::onlyTrashed()->find($id);
        $promo->forceDelete();

        return redirect()->back()->with('success', 'Berhasil menghapus data selamanya!!');
    }

    public function dataForDatatables()
    {
        // siapkan query eloquent dari model movie
        $promo = Promo::query();
        // DataTables::of($movies) : menyiapkan data untuk Datatables, data diambil dari $movies
        return DataTables::of($promo)
        ->addIndexColumn()
        // memberikan nomor 1,2,dst di column table
        // addColumn() : menambahkan data selain dari table movies, digunakan untuk button aksi dan data yang perlu di manipulasi
        ->addColumn('hasil', function($data) {
            if ($data['type'] === 'percent' && $data['discount'] <= 100) {
                return '<span>' . $data['discount'] . '%</span>';
                } elseif ($data['type'] == 'rupiah' && $data['discount'] >= 1000) {
                return 'Rp' . number_format($data->discount, 0, ',', '.') . '';
    }})
        ->addColumn('activedBadge', function($data) {
            // membuat data actived badge yang akan mengembalikan badge warna sesuai status
            if ($data->actived == 1) {
                return '<span class="badge badge-success">Aktif</span>';
            } else {
                return '<span class="badge badge-secondary">Non-Aktif</span>';
            }
        })
        ->addColumn('buttons', function($data) {
            $btnEdit = '<a href="'. route('staff.promos.edit', $data['id']) .'" class="btn btn-primary">Edit</a>';
            $btnDelete = '<form action="'. route('staff.promos.delete', $data['id']) .'" method="POST">'.
                            csrf_field() .
                            method_field('DELETE').
                            '<button type="submit" class="btn btn-danger">Hapus</button>
                        </form>';
            $btnNonAktif = '';
            if ($data->actived == 1) {
                $btnNonAktif = '<form action="'. route('staff.promos.actived', $data['id']) .'" method="POST">'.
                            csrf_field() .
                            method_field('DELETE').
                            '<button type="submit" class="btn btn-warning">Non-Aktif</button>
                        </form>';
            }
            return '<div class="d-flex justify-content-center gap-3">' . $btnDelete . $btnEdit . $btnNonAktif .'</div>';
        })
        // rawColumns([]) : mendaftarkan column yang dibuat di addcolumn
        ->rawColumns(['activedBadge', 'buttons'])
        ->make(true); //mengubah query menjadi JSON (format yang bisa dibaca datatables)
    }

}
