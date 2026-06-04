<?php

namespace Vanguard\Imports;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Vanguard\Comparables;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;
use Carbon\Carbon;
class NormalLandImport implements ToCollection, WithHeadingRow,WithCalculatedFormulas
{
    public function collection(Collection $rows)
    {
        set_time_limit(1000);
        \Log::info('Excel Import.');
        ini_set('memory_limit','-1');
        foreach ($rows as $row)
        {
            
            $comparable                     = new Comparables;
            $comparable->map_reference      = $row['reference_no'];
            $comparable->cof                = $row['cof_no'];
            $comparable->area_ft2           = $row['area_ft2'];
            $comparable->sale_price         = $row['sales_price'];
            $comparable->unit_rate          = $row['unit_rate'];
            $comparable->doa                = is_null($row['doa']) ? null : date_format(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject(intval($row['doa'])),"Y-m-d");
            $comparable->doc                = is_null($row['doc']) ? null : date_format(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject(intval($row['doc'])),"Y-m-d");
            $comparable->district           = $row['districts'];
            $comparable->lot                = $row['lot'];
            $comparable->parish             = $row['parish'];
            $comparable->class              = $row['class'];
            $comparable->area               = $row['area'];
            $comparable->shape              = $row['shape'];
            $comparable->remarks            = $row['remarks_use'];
            $comparable->access_road        = $row['access_road'];
            $comparable->comments           = $row['comments'];
            $comparable->comparable_type    ='normal_land';
            $comparable->save();
        }
    }
}

