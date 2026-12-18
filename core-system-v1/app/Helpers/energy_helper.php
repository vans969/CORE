<?php

use Config\Database;

/* =========================
   ENERGY OFFSET MONTHLY
========================= */
if (!function_exists('energyOffsetMonth')) {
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

        // Jika tidak ada offset bulanan
        if (!$getOffset) {
            return false;
        }

        /* OLD METER */
        $export_old = (
            (float)$getOffset['kwh_exp_end_old'] -
            (float)$getOffset['kwh_exp_start_old']
        ) / 1000;

        $import_old = (
            (float)$getOffset['kwh_imp_end_old'] -
            (float)$getOffset['kwh_imp_start_old']
        ) / 1000;

        $real_energy_old = $export_old - $import_old;

        /* NEW METER */
        $export_new = (
            (float)$getOffset['kwh_exp_end_new'] -
            (float)$getOffset['kwh_exp_start_new']
        ) / 1000;

        $import_new = (
            (float)$getOffset['kwh_imp_end_new'] -
            (float)$getOffset['kwh_imp_start_new']
        ) / 1000;

        $real_energy_new = $export_new - $import_new;

        return [
            'real'   => round($real_energy_old + $real_energy_new, 4),
            'export' => round($export_old + $export_new, 4),
        ];
    }
}

/* =========================
   ENERGY OFFSET DAILY
========================= */
if (!function_exists('energyOffset')) {
    function energyOffset($date, $kode_project, $id_cluster)
    {
        $db = Database::connect();

        $builder = $db->table('tb_energy_offset');
        $builder->where([
            'kode_project' => $kode_project,
            'id_cluster'   => $id_cluster,
            'date'         => $date
        ]);

        $getOffset = $builder->get()->getRowArray();

        // Jika tidak ada offset harian
        if (!$getOffset) {
            return false;
        }

        /* OLD METER */
        $export_old = (
            (float)$getOffset['kwh_exp_end_old'] -
            (float)$getOffset['kwh_exp_start_old']
        ) / 1000;

        $import_old = (
            (float)$getOffset['kwh_imp_end_old'] -
            (float)$getOffset['kwh_imp_start_old']
        ) / 1000;

        $real_energy_old = $export_old - $import_old;

        /* NEW METER */
        $export_new = (
            (float)$getOffset['kwh_exp_end_new'] -
            (float)$getOffset['kwh_exp_start_new']
        ) / 1000;

        $import_new = (
            (float)$getOffset['kwh_imp_end_new'] -
            (float)$getOffset['kwh_imp_start_new']
        ) / 1000;

        $real_energy_new = $export_new - $import_new;

        return [
            'real'   => round($real_energy_old + $real_energy_new, 4),
            'export' => round($export_old + $export_new, 4),
        ];
    }
}