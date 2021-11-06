<?php
namespace App\Importers\Excel;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromArray;

class FileExporter implements FromArray
{
    protected $rows;

    public function __construct(array $rows)
    {
        $this->rows = $rows;
    }

    public function array(): array
    {
        return $this->rows;
    }
}
