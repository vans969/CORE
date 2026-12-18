<?php

use Config\Database;



function energyOffsetMonth($month, $kode_project, $id_cluster)
{
    $db = Database::connect();

    $builder = $db->table('tb_energy_offset_monthly');
    $builder->where([
        'kode_project' => $kode_project,
        'id_cluster'   => $id_cluster,
        'month'        => $month
    ]);

    $getOffset = $builder->get()->getRowArray();

    if (!$getOffset) {
        return false;
    }

    $export_old = ($getOffset['kwh_exp_end_old'] - $getOffset['kwh_exp_start_old']) / 1000;
    $import_old = ($getOffset['kwh_imp_end_old'] - $getOffset['kwh_imp_start_old']) / 1000;
    $real_energy_old = $export_old - $import_old;

    $export_new = ($getOffset['kwh_exp_end_new'] - $getOffset['kwh_exp_start_new']) / 1000;
    $import_new = ($getOffset['kwh_imp_end_new'] - $getOffset['kwh_imp_start_new']) / 1000;
    $real_energy_new = $export_new - $import_new;

    return [
        'real'   => $real_energy_old + $real_energy_new,
        'export' => $export_old + $export_new,
    ];
}


