<?php
namespace App\Exports;
use App\Item;

use Maatwebsite\Excel\Concerns\FromCollection;

class DataExport implements FromCollection
{
    public function collection()
    {
        return Item::all();
    }
}