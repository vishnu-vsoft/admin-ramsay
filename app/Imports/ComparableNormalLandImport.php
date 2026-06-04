<?php

namespace Vanguard\Imports;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;


class ComparableNormalLandImport implements  WithMultipleSheets,WithHeadingRow
{


    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */


    /**
     * @return array
     */
    public function sheets(): array
    {
        return [
            'Normal Land' => new NormalLandImport(),
        ];
    }
}

