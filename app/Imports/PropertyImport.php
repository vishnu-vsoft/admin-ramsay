<?php

namespace Vanguard\Imports;

use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Vanguard\Property;
use Vanguard\PropertyTemp;

class PropertyImport implements ToModel, WithHeadingRow, WithMultipleSheets
{


    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new PropertyTemp([
            'scoro_id'         => $row['ID'],
            'transaction'     => $row['transaction']
        ]);

    }

    public function batchSize(): int
    {
        return 100;
    }

    /**
     * @return array
     */
    public function sheets(): array
    {
        // TODO: Implement sheets() method.
    }
}
