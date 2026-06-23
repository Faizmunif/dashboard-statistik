<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class DatasetTemplateExport implements FromArray, WithHeadings
{
    protected $columns;

    public function __construct($columns)
    {
        $this->columns = $columns;
    }

    public function headings(): array
    {
        return array_map(fn($col) => $col['label'], $this->columns);
    }

    public function array(): array
    {
        return [
            array_fill(0, count($this->columns), '')
        ];
    }
}