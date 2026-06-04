<?php

namespace Vanguard\Imports;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Vanguard\Comparables;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;

class NormalHouseSalesImport implements ToCollection, WithHeadingRow,WithCalculatedFormulas
{
    public function collection(Collection $rows)
    {
        set_time_limit(1000);
        \Log::info('Excel Import.');
        ini_set('memory_limit','-1');
        // echo '<pre>'; print_r($rows); exit;
        foreach ($rows as $row) {
            $comparable                     = new Comparables;
            $comparable->map_reference      = $row['map_reference'];
            $comparable->cof                = $row['cof'];
            $comparable->cost_of_repairs    = $row['cost_of_repairs'];
            $comparable->construction       = $row['construction'];
            $comparable->type               = $row['type'];
            $comparable->building_area_ground_floor= $row['building_area_ground_floor'];
            $comparable->building_area_first_floor = $row['building_area_first_floor'];
            $comparable->land_net_area_sq_ft       = $row['land_net_area_sq_ft'];
            $comparable->sale_price         = $row['sale_price'];
            $comparable->exposure_time      = $row['exposure_time'];
            $comparable->asking_price       = $row['asking_price'];
            $comparable->doa                = is_null($row['doa']) ? null : date_format(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject(intval($row['doa'])),"Y-m-d");
            $comparable->district           = $row['district'];
            $comparable->parish             = $row['parish'];
            $comparable->master_rm          = $row['master_rm'];
            $comparable->bedroom            = $row['bedroom'];
            $comparable->living             = $row['living'];
            $comparable->bathroom           = $row['bathroom'];
            $comparable->dining             = $row['dining'];
            $comparable->patio              = $row['patio'];
            $comparable->laundry            = $row['laundry'];
            $comparable->kitchen            = $row['kitchen'];
            $comparable->study              = $row['study'];
            $comparable->condition          = $row['condition'];
            $comparable->view               = $row['view'];
            $comparable->miscalneous        = $row['miscalneous'];
            $comparable->possible_rent_per_month = $row['possible_rent_per_month'];
            $comparable->age                = $row['age'];
            $comparable->remarks            = $row['remarks'];
            $comparable->comments           = $row['comments'];
            $comparable->comparable_type    ='house_sales';
            $comparable->save();
        }
    }
}

