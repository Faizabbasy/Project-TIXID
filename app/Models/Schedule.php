<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Schedule extends Model
{
    use SoftDeletes;

    protected $fillable = ['movie_id', 'cinema_id', 'hours', 'price'];

    public function casts() : Array {
        return [
            "hours" => "array"
        ];
    }

    public function cinema()
    {
        // karena schedule ada FK cinema_id definisikan dengan : belongsTo
        return $this->belongsTo(Cinema::class);
    }

    public function movie()
    {
        return $this->belongsTo(Movie::class);
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
}
