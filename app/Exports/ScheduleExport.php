<?php

namespace App\Exports;

use App\Models\Schedule;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;

class ScheduleExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */

    private $rowNumber = 0;

    public function collection()
    {
        return Schedule::all();
    }

    public function headings(): array
    {
        return ['No', 'Nama_Bioskop', 'Judul_Film', 'Harga', 'Jam_tayang', ''];
    }

    public function map($Schedule): array
    {

    if ($Schedule->type == 'percent') {
        $Schedule->price = $Schedule->price . "%";
    } else {
        $Schedule->price = 'Rp. ' . number_format($Schedule->price, 0, ',', '.');
    }

        return [
            ++$this->rowNumber,
            $Schedule->cinema?->name,   
            $Schedule->movie?->title,
            $Schedule->price,
            $Schedule->hours
        ];
    }
}
