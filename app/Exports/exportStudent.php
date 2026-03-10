<?php

namespace App\Exports;

use App\Models\students;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpParser\Builder\Function_;

class exportStudent implements FromArray,WithMapping
{
 use Exportable;

    protected $data;

    public function __construct($data)
    {
        $this->data = $data;

    }

    // public function headings(): array
    // {
    //     $header = [];
    //     foreach ($this->data->toArray()[0] as $data => $value) {
    //         $header[] = students::HEADING[$data];
    //     }
    //     return $header;
    // }
    // /** 
    //  *  @return array 
    //  */


    i need correction ?

    public function map($row): array
    {
        return
            [
                // $row['id'],
                $row['first_name'],
                $row['last_name'],
                // $row['other_name'],
                $row['subjects'] ,
              

            ];
    }

    public function  array(): array
    {
        // dd($this->data);
        return $this->data->toArray();
    }
}
