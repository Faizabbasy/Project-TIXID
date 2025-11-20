<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cinema extends Model
{
    // mengaktifkan softdeletes : menghapus tanpa benar benar hilang di database
    use SoftDeletes;

    // mendaftarkan column-column selain yang bawaannya, selain id dan timestamps softdeletes. agar dapat diisi datanya ke column tersebut
    protected $fillable = ['name', 'location'];

    // mendefinisikan relasi, one to many (cinema ke schedule)
    // many di schedule, jadi nama fungsi jamak (S)
    public function schedules() {
        //panggil jenis relasi
        return $this->hasMany(Schedule::class);
    }
}
