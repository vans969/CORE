<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use Config\Database;
use App\Models\ProjectModel;
use App\Models\EnergyModel;

class Sse extends BaseController
{
    protected $ProjectModel;
    protected $EnergyModel;
    protected $dbsmart;
    protected $db;
    protected $energy;

    public function __construct()
    {
        $this->ProjectModel = new ProjectModel();
        $this->EnergyModel  = new EnergyModel();
        $this->dbsmart = Database::connect('database_smart');
        $this->energy = new EnergyModel();
        $this->db = Database::connect();

        helper(['energy']); // energyOffset(), getEnergy(), encrypt_url()
    }


    // public function overviewDashboard($is_sesna)
    // {
    //     if ($this->request->getMethod() !== 'get') {
    //         exit;
    //     }

    //     while (ob_get_level() > 0) {
    //         ob_end_clean();
    //     }

    //     header('Content-Type: text/event-stream');
    //     header('Cache-Control: no-cache');
    //     header('Connection: keep-alive');
    //     header('X-Accel-Buffering: no');

    //     $id_project = $this->request->getGet('id_project') ?? 'all';
    //     $date = $this->request->getGet('date') ?? date('Y-m-d');



    //     // ====== DATE MODE ======
    //     if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
    //         $mode = 'day';
    //     } elseif (preg_match('/^\d{4}-\d{2}$/', $date)) {
    //         $mode = 'month';
    //     } elseif (preg_match('/^\d{4}$/', $date)) {
    //         $mode = 'year';
    //     } else {
    //         $date = date('Y-m-d');
    //         $mode = 'day';
    //     }
    
       
    //     // ====== SSE LOOP ======
    //     while (true) {

    //         $projects = [];
    //         $total_pr = 0;
    //         $count_pr = 0;

    //         $projectQuery = $this->dbsmart->table('tb_project')
    //             ->select('id_project, is_online, nama_project, url_akses')
    //             ->where('is_sesna', $is_sesna);

    //         // if ($id_project !== 'all') {
    //         //     $projectQuery->where('id_project', $id_project);
    //         // }
    //         if (!empty($id_project) && $id_project !== 'all') {
    //             $projectQuery->where('id_project', $id_project);
    //         }



    //         $list_project = $projectQuery->get()->getResultArray();

    //         foreach ($list_project as $lp) {

    //             $today_delivered = 0;
    //             $total_ep = 0;

    //             $clusters = $this->dbsmart->table('tb_cluster_monitoring')
    //                 ->where('kode_project', $lp['url_akses'])
    //                 ->get()
    //                 ->getResultArray();

    //             foreach ($clusters as $lc) {

    //                 $id_cluster = $lc['id_cluster'];
    //                 $em = $lc['efesiensi_modul'];
    //                 $ma = $lc['modul_area'];
                    
                    
                   
    //                 // ===== ENERGY =====
    //                 switch ($mode) {
                    
    //                     // ================= DAY =================
    //                     case 'day':
    //                         $data_today = $this->EnergyModel
    //                             ->realEnergyRealtimeThisDay($lp['url_akses'], $date, $id_cluster);
                    
    //                         foreach ($data_today as $d) {
    //                             $cek_offset = energyOffset($d['date'], $lp['url_akses'], $id_cluster);
                    
    //                             if ($cek_offset === false) {
    //                                 $real = (
    //                                     ($d['last_ex'] - $d['first_ex']) -
    //                                     ($d['last_im'] - $d['first_im'])
    //                                 ) * $d['fkm_utama'];
    //                             } else {
    //                                 $real = $cek_offset['real'] * $d['fkm_utama'];
    //                             }
                    
    //                             $today_delivered += $real;
    //                         }
                            
    //                         break;
                            
                    
    //                     // ================= MONTH =================
    //                     case 'month':
    //                         $energy_month = $this->EnergyModel
    //                             ->realEnergyRealtimeThisMonth($lp['url_akses'], $date, $id_cluster)
    //                             ->getResultArray();
                    
    //                         foreach ($energy_month as $e) {
    //                             $ex = round($e['last_ex'], 2) - round($e['first_ex'], 2);
    //                             $im = round($e['last_im'], 2) - round($e['first_im'], 2);
                    
    //                             $real = ($ex - $im) * $e['fkm_utama'];
    //                             $today_delivered += round($real, 2);
    //                         }
    //                         break;
                    
    //                     // ================= YEAR =================
    //                     case 'year':
    //                         $year = substr($date, 0, 4);
    //                         $energy_year = $this->energyYear($lp['url_akses'], $date, $id_cluster);
                    
    //                         foreach ($energy_year as $e) {
                    
    //                             $month = str_pad($e['month'], 2, '0', STR_PAD_LEFT);
    //                             $month_date = "$year-$month";
                    
    //                             $cek_offset = energyOffsetMonth($month_date, $lp['url_akses'], $id_cluster);
                    
    //                             if ($cek_offset === false) {
    //                                 $ex = round($e['last_ex'], 2) - round($e['first_ex'], 2);
    //                                 $im = round($e['last_im'], 2) - round($e['first_im'], 2);
    //                                 $real = ($ex - $im) * $e['fkm_utama'];
    //                             } else {
    //                                 $real = $cek_offset['real'] * $e['fkm_utama'];
    //                             }
                    
    //                             $today_delivered += round($real, 2);
    //                         }
    //                         break;
    //                 }

    //                 // ===== POTENTIAL =====
    //               switch ($mode) {
    //                     case 'month':
    //                         $irradiance_raw = $this->EnergyModel
    //                             ->cuacaMonthoverview($lp['url_akses'], $date)
    //                             ->getResultArray();
                    
    //                         $total_irradiance = array_sum(getEnergy($irradiance_raw));
    //                         break;
                    
    //                     case 'year':
    //                         // potentialsYear SUDAH FINAL
    //                         $irradiance_monthly = $this->potentialsYear($lp['url_akses'], $date);
                    
    //                         $total_irradiance = array_sum($irradiance_monthly);
    //                         break;
                    
    //                     default:
    //                         $irradiance_raw = $this->energy
    //                             ->cuacaToday($lp['url_akses'], $date)
    //                             ->getResultArray();
                    
    //                         $total_irradiance = array_sum(getEnergy($irradiance_raw));
    //                         break;
    //                 }

    //                 $ep = ($ma * $em * $total_irradiance) / 1000;
    //                 $total_ep += round($ep, 2);
    //             }

    //             $pr = ($total_ep > 0) ? ($today_delivered / $total_ep) * 100 : 0;

    //             $projects[] = [
    //                 'id_project'      => $lp['id_project'],
    //                 'project'         => $lp['nama_project'],
    //                 'is_online'       => $lp['is_online'],
    //                 'today_delivered' => round($today_delivered, 2),
    //                 'ep'              => round($total_ep, 2),
    //                 'pr'              => round($pr, 2),
    //             ];

    //             if ($total_ep > 0) {
    //                 $total_pr += $pr;
    //                 $count_pr++;
    //             }
    //         }

    //         $response = [
    //             'date'     => $date,
    //             'avg_pr'   => $count_pr ? round($total_pr / $count_pr, 2) : 0,
    //             'projects' => $projects,
    //         ];

    //         echo "data: " . json_encode($response) . "\n\n";
    //         ob_flush();
    //         flush();

    //         sleep(5); // ⏱ update tiap 5 detik
    //     }
    // }
    
//     public function overviewDashboard($is_sesna)
//     {
//     if ($this->request->getMethod() !== 'get') {
//         exit;
//     }

//     while (ob_get_level() > 0) {
//         ob_end_clean();
//     }

//     header('Content-Type: text/event-stream');
//     header('Cache-Control: no-cache');
//     header('Connection: keep-alive');
//     header('X-Accel-Buffering: no');

//     $id_project = $this->request->getGet('id_project') ?? 'all';
//     $date       = $this->request->getGet('date') ?? date('Y-m-d');
//     $start_month = $this->request->getGet('start_month');
//     $end_month   = $this->request->getGet('end_month');

//     $useRange = !empty($start_month) && !empty($end_month);

//     // ===== MODE DATE =====
//     if ($useRange) {
//         $mode = 'range_month';
//     }elseif (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
//         $mode = 'day';
//     } elseif (preg_match('/^\d{4}-\d{2}$/', $date)) {
//         $mode = 'month';
//     } elseif (preg_match('/^\d{4}$/', $date)) {
//         $mode = 'year';
//     } else {
//         $date = date('Y-m-d');
//         $mode = 'day';
//     }

//     // ===== PREVIOUS DATE =====
//     switch ($mode) {
//         case 'day':
//             $prev_date = date('Y-m-d', strtotime($date . ' -1 day'));
//             $compare_label = 'yesterday';
//             break;

//         case 'month':
//             $prev_date = date('Y-m', strtotime($date . '-01 -1 month'));
//             $compare_label = 'last month';
//             break;

//         case 'year':
//             $prev_date = ((int)$date - 1);
//             $compare_label = 'last year';
//             break;
//         case 'range_month':
//             $rangeStart = $start_month . '-01';
//             $rangeEnd   = date('Y-m-t', strtotime($end_month . '-01'));

//             if (strtotime($rangeStart) > strtotime($rangeEnd)) {
//                 [$start_month, $end_month] = [$end_month, $start_month];
//             }

//             $monthDiff = (
//                 ((int)substr($end_month, 0, 4) - (int)substr($start_month, 0, 4)) * 12
//             ) + ((int)substr($end_month, 5, 2) - (int)substr($start_month, 5, 2)) + 1;

//             $prev_start_month = date('Y-m', strtotime($start_month . '-01 -' . $monthDiff . ' month'));
//             $prev_end_month   = date('Y-m', strtotime($end_month   . '-01 -' . $monthDiff . ' month'));

//             $compare_label = 'previous period';
//             break;
//     }
//     $buildMonthRange = function(string $startYM, string $endYM): array {
//         $start = \DateTime::createFromFormat('Y-m-d', $startYM . '-01');
//         $end   = \DateTime::createFromFormat('Y-m-d', $endYM . '-01');

//         if (!$start || !$end) return [];

//         if ($start > $end) {
//             [$start, $end] = [$end, $start];
//         }

//         $out = [];
//         $cur = clone $start;

//         while ($cur <= $end) {
//             $out[] = $cur->format('Y-m');
//             $cur->modify('+1 month');
//         }

//         return $out;
//     };

//     // ===== SSE LOOP =====
//     while (true) {

//         $projects = [];
//         $total_pr = 0;
//         $count_pr = 0;

//         $current_total  = 0;
//         $previous_total = 0;

//         $projectQuery = $this->dbsmart->table('tb_project')
//             ->select('id_project, is_online, nama_project, url_akses, initial')
//             ->where('is_sesna', $is_sesna);

//         if ($id_project !== 'all') {
//             $projectQuery->where('id_project', $id_project);
//         }

//         $list_project = $projectQuery->get()->getResultArray();

//         foreach ($list_project as $lp) {

//     $today_delivered = 0;
//     $total_ep        = 0;

//     $project_current  = 0;
//     $project_previous = 0;

//     $clusters = $this->dbsmart->table('tb_cluster_monitoring')
//         ->where('kode_project', $lp['url_akses'])
//         ->get()
//         ->getResultArray();

//     // =========================================================
//     // ====================== MODE YEAR =========================
//     // =========================================================
//     if ($mode === 'year') {

//         $year = (int) $date;
//         $prev_year = (int) $prev_date;

//         foreach ($clusters as $lc) {

//             $id_cluster = $lc['id_cluster'];
//             $em = (float) $lc['efesiensi_modul'];
//             $ma = (float) $lc['modul_area'];

//             // ===== CURRENT YEAR ENERGY =====
//             $energy_year = $this->energyYear($lp['url_akses'], $year, $id_cluster);

//             foreach ($energy_year as $e) {

//                 $month = str_pad($e['month'], 2, '0', STR_PAD_LEFT);
//                 $month_date = "{$year}-{$month}";

//                 $cek_offset = energyOffsetMonth($month_date, $lp['url_akses'], $id_cluster);

//                 if ($cek_offset === false) {
//                     $ex = round((float)$e['last_ex'], 2) - round((float)$e['first_ex'], 2);
//                     $im = round((float)$e['last_im'], 2) - round((float)$e['first_im'], 2);
//                     $real = ($ex - $im) * (float)$e['fkm_utama'];
//                 } else {
//                     $real = $cek_offset['real'] * (float)$e['fkm_utama'];
//                 }

//                 $today_delivered += round($real, 2);
//                 $project_current += round($real, 2);
//             }

//             // ===== PREVIOUS YEAR ENERGY =====
//             $energy_prev = $this->energyYear($lp['url_akses'], $prev_year, $id_cluster);

//             foreach ($energy_prev as $p) {

//                 $month = str_pad($p['month'], 2, '0', STR_PAD_LEFT);
//                 $month_date = "{$prev_year}-{$month}";

//                 $cek_offset = energyOffsetMonth($month_date, $lp['url_akses'], $id_cluster);

//                 if ($cek_offset === false) {
//                     $ex = round((float)$p['last_ex'], 2) - round((float)$p['first_ex'], 2);
//                     $im = round((float)$p['last_im'], 2) - round((float)$p['first_im'], 2);
//                     $real_prev = ($ex - $im) * (float)$p['fkm_utama'];
//                 } else {
//                     $real_prev = $cek_offset['real'] * (float)$p['fkm_utama'];
//                 }

//                 $project_previous += round($real_prev, 2);
//             }

//             // ===== POTENTIAL YEAR =====
//             $irrByMonth = $this->potentialsYear($lp['url_akses'], $year);

//             foreach ($irrByMonth as $val) {
//                 $ep = ($ma * $em * (float)$val) / 1000;
//                 $total_ep += round($ep, 2);
//             }
//         }

//     }
//     elseif ($mode === 'range_month') {

//         $monthsCurrent = $buildMonthRange($start_month, $end_month);
//         $monthsPrev    = $buildMonthRange($prev_start_month, $prev_end_month);

//         foreach ($clusters as $lc) {

//             $id_cluster = $lc['id_cluster'];
//             $em = (float) $lc['efesiensi_modul'];
//             $ma = (float) $lc['modul_area'];

//             // ===== CURRENT RANGE =====
//             foreach ($monthsCurrent as $ym) {
//                 $yy = (int) substr($ym, 0, 4);
//                 $mm = (int) substr($ym, 5, 2);

//                 $energy_year = $this->energyYear($lp['url_akses'], $yy, $id_cluster);

//                 foreach ($energy_year as $e) {
//                     if ((int)$e['month'] !== $mm) continue;

//                     $month_date = $yy . '-' . str_pad($mm, 2, '0', STR_PAD_LEFT);
//                     $cek_offset = energyOffsetMonth($month_date, $lp['url_akses'], $id_cluster);

//                     if ($cek_offset === false) {
//                         $ex = round((float)$e['last_ex'], 2) - round((float)$e['first_ex'], 2);
//                         $im = round((float)$e['last_im'], 2) - round((float)$e['first_im'], 2);
//                         $real = ($ex - $im) * (float)$e['fkm_utama'];
//                     } else {
//                         $real = (float)$cek_offset['real'] * (float)$e['fkm_utama'];
//                     }

//                     $today_delivered += round($real, 2);
//                     $project_current += round($real, 2);
//                 }

//                 $irrByMonth = $this->potentialsYear($lp['url_akses'], $yy);

//                 if (isset($irrByMonth[$mm])) {
//                     $ep = ($ma * $em * (float)$irrByMonth[$mm]) / 1000;
//                     $total_ep += round($ep, 2);
//                 }
//             }

//             // ===== PREVIOUS RANGE =====
//             foreach ($monthsPrev as $ymPrev) {
//                 $yy = (int) substr($ymPrev, 0, 4);
//                 $mm = (int) substr($ymPrev, 5, 2);

//                 $energy_prev = $this->energyYear($lp['url_akses'], $yy, $id_cluster);

//                 foreach ($energy_prev as $p) {
//                     if ((int)$p['month'] !== $mm) continue;

//                         $month_date = $yy . '-' . str_pad($mm, 2, '0', STR_PAD_LEFT);
//                         $cek_offset = energyOffsetMonth($month_date, $lp['url_akses'], $id_cluster);

//                     if ($cek_offset === false) {
//                         $ex = round((float)$p['last_ex'], 2) - round((float)$p['first_ex'], 2);
//                         $im = round((float)$p['last_im'], 2) - round((float)$p['first_im'], 2);
//                         $real_prev = ($ex - $im) * (float)$p['fkm_utama'];
//                     } else {
//                         $real_prev = (float)$cek_offset['real'] * (float)$p['fkm_utama'];
//                     }

//                     $project_previous += round($real_prev, 2);
//                 }
//             }
//         }
//     }
//     // =========================================================
//     // ================= DAY & MONTH (TETAP ASLI) ==============
//     // =========================================================
//     else {

//         foreach ($clusters as $lc) {

//             $id_cluster = $lc['id_cluster'];
//             $em = $lc['efesiensi_modul'];
//             $ma = $lc['modul_area'];

//             switch ($mode) {
//                 case 'day':
//                     $rows = $this->EnergyModel
//                         ->realEnergyRealtimeThisDay($lp['url_akses'], $date, $id_cluster);
//                     break;

//                 case 'month':
//                     $rows = $this->EnergyModel
//                         ->realEnergyRealtimeThisMonth($lp['url_akses'], $date, $id_cluster)
//                         ->getResultArray();
//                     break;
//             }

//             foreach ($rows as $r) {

//                 if ($mode === 'day') {
//                     $real = (
//                         ($r['last_ex'] - $r['first_ex']) -
//                         ($r['last_im'] - $r['first_im'])
//                     ) * $r['fkm_utama'];
//                 } else {
//                     $ex = round($r['last_ex'], 2) - round($r['first_ex'], 2);
//                     $im = round($r['last_im'], 2) - round($r['first_im'], 2);
//                     $real = ($ex - $im) * (float)$r['fkm_utama'];
//                 }

//                 $today_delivered += $real;
//                 $project_current += $real;
//             }

//             // ===== PREVIOUS DAY/MONTH =====
//             switch ($mode) {
//                 case 'day':
//                     $prevRows = $this->EnergyModel
//                         ->realEnergyRealtimeThisDay($lp['url_akses'], $prev_date, $id_cluster);
//                     break;

//                 case 'month':
//                     $prevRows = $this->EnergyModel
//                         ->realEnergyRealtimeThisMonth($lp['url_akses'], $prev_date, $id_cluster)
//                         ->getResultArray();
//                     break;
//             }

//             foreach ($prevRows as $p) {

//                 if ($mode === 'day') {
//                     $real_prev = (
//                         ($p['last_ex'] - $p['first_ex']) -
//                         ($p['last_im'] - $p['first_im'])
//                     ) * $p['fkm_utama'];
//                 } else {
//                     $real_prev = ($p['last_ex'] - $p['last_im']) * $p['fkm_utama'];
//                 }

//                 $project_previous += $real_prev;
//             }

//             // ===== POTENTIAL DAY/MONTH =====
//             switch ($mode) {
//                 case 'month':
//                     $irr = $this->EnergyModel
//                         ->cuacaMonthoverview($lp['url_akses'], $date)
//                         ->getResultArray();
//                     break;

//                 default:
//                     $irr = $this->energy
//                         ->cuacaToday($lp['url_akses'], $date)
//                         ->getResultArray();
//                     break;
//             }

//             $total_irradiance = array_sum(getEnergy($irr));
//             $ep = ($ma * $em * $total_irradiance) / 1000;
//             $total_ep += $ep;
//         }
//     }

//     // ================= FINAL PER PROJECT =================
//     $current_total  += $project_current;
//     $previous_total += $project_previous;

//     $pr = ($total_ep > 0) ? ($today_delivered / $total_ep) * 100 : 0;

//     $projects[] = [
//         'id_project'      => $lp['id_project'],
//         'project'         => $lp['nama_project'],
//         'initial'         => $lp['initial'],
//         'is_online'       => $lp['is_online'],
//         'today_delivered' => round($today_delivered, 2),
//         'ep'              => round($total_ep, 2),
//         'pr'              => round($pr, 2),
//     ];

//     if ($total_ep > 0) {
//         $total_pr += $pr;
//         $count_pr++;
//     }
// }

//         // ===== COMPARE =====
//         $compare = [
//             'mode'           => $mode,
//             'label'          => $compare_label,
//             'current_value'  => round($current_total, 2),
//             'previous_value' => round($previous_total, 2),
//             'percent'        => 0,
//             'status'         => 'neutral'
//         ];

//         if ($previous_total > 0) {
//             $diff = (($current_total - $previous_total) / $previous_total) * 100;
//             // $compare['percent'] = round(abs($diff), 2);
//             $compare['percent'] = number_format(abs($diff), 2, ',', '.');
//             $compare['status']  = $diff > 0 ? 'up' : ($diff < 0 ? 'down' : 'neutral');
//         }

//         // ===== RESPONSE =====
//         $response = [
//             'date'     => $date,
//             'avg_pr'   => $count_pr ? round($total_pr / $count_pr, 2) : 0,
//             'projects' => $projects,
//             'compare'  => $compare
//         ];

//         echo "data: " . json_encode($response) . "\n\n";
//         ob_flush();
//         flush();

//         sleep(5);
//     }
// }

public function overviewDashboard($is_sesna)
{
    if ($this->request->getMethod() !== 'get') {
        exit;
    }

    while (ob_get_level() > 0) {
        ob_end_clean();
    }

    header('Content-Type: text/event-stream');
    header('Cache-Control: no-cache, no-store, must-revalidate');
    header('Pragma: no-cache');
    header('Expires: 0');
    header('Connection: keep-alive');
    header('X-Accel-Buffering: no');

    @ini_set('zlib.output_compression', 0);
    @ini_set('output_buffering', 'off');
    @ini_set('implicit_flush', 1);

    set_time_limit(0);
    ignore_user_abort(true);

    echo "retry: 5000\n\n";
    if (ob_get_length() !== false) {
        @ob_flush();
    }
    @flush();

    $id_project  = $this->request->getGet('id_project') ?? 'all';
    $date        = $this->request->getGet('date') ?? date('Y-m-d');
    $start_month = $this->request->getGet('start_month');
    $end_month   = $this->request->getGet('end_month');

    $useRange = !empty($start_month) && !empty($end_month);

    if ($useRange) {
        $mode = 'range_month';
    } elseif (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        $mode = 'day';
    } elseif (preg_match('/^\d{4}-\d{2}$/', $date)) {
        $mode = 'month';
    } elseif (preg_match('/^\d{4}$/', $date)) {
        $mode = 'year';
    } else {
        $date = date('Y-m-d');
        $mode = 'day';
    }

    switch ($mode) {
        case 'day':
            $prev_date = date('Y-m-d', strtotime($date . ' -1 day'));
            $compare_label = 'yesterday';
            break;

        case 'month':
            $prev_date = date('Y-m', strtotime($date . '-01 -1 month'));
            $compare_label = 'last month';
            break;

        case 'year':
            $prev_date = ((int) $date - 1);
            $compare_label = 'last year';
            break;

        case 'range_month':
            $rangeStart = $start_month . '-01';
            $rangeEnd   = date('Y-m-t', strtotime($end_month . '-01'));

            if (strtotime($rangeStart) > strtotime($rangeEnd)) {
                [$start_month, $end_month] = [$end_month, $start_month];
            }

            $monthDiff = (
                ((int) substr($end_month, 0, 4) - (int) substr($start_month, 0, 4)) * 12
            ) + ((int) substr($end_month, 5, 2) - (int) substr($start_month, 5, 2)) + 1;

            $prev_start_month = date('Y-m', strtotime($start_month . '-01 -' . $monthDiff . ' month'));
            $prev_end_month   = date('Y-m', strtotime($end_month . '-01 -' . $monthDiff . ' month'));

            $compare_label = 'previous period';
            break;
    }

    $buildMonthRange = function (string $startYM, string $endYM): array {
        $start = \DateTime::createFromFormat('Y-m-d', $startYM . '-01');
        $end   = \DateTime::createFromFormat('Y-m-d', $endYM . '-01');

        if (!$start || !$end) {
            return [];
        }

        if ($start > $end) {
            [$start, $end] = [$end, $start];
        }

        $out = [];
        $cur = clone $start;

        while ($cur <= $end) {
            $out[] = $cur->format('Y-m');
            $cur->modify('+1 month');
        }

        return $out;
    };

    while (true) {
        if (connection_aborted()) {
            break;
        }

        try {
            $projects = [];
            $total_pr = 0;
            $count_pr = 0;

            $current_total  = 0;
            $previous_total = 0;

            $projectQuery = $this->dbsmart->table('tb_project')
                ->select('id_project, is_online, nama_project, url_akses, initial')
                ->where('is_sesna', $is_sesna);

            if ($id_project !== 'all') {
                $projectQuery->where('id_project', $id_project);
            }

            $list_project = $projectQuery->get()->getResultArray();

            foreach ($list_project as $lp) {
                $today_delivered  = 0;
                $total_ep         = 0;
                $project_current  = 0;
                $project_previous = 0;

                $clusters = $this->dbsmart->table('tb_cluster_monitoring')
                    ->where('kode_project', $lp['url_akses'])
                    ->get()
                    ->getResultArray();

                if ($mode === 'year') {
                    $year      = (int) $date;
                    $prev_year = (int) $prev_date;

                    foreach ($clusters as $lc) {
                        $id_cluster = $lc['id_cluster'];
                        $em = (float) $lc['efesiensi_modul'];
                        $ma = (float) $lc['modul_area'];

                        $energy_year = $this->energyYear($lp['url_akses'], $year, $id_cluster);
                        foreach ($energy_year as $e) {
                            $month = str_pad($e['month'], 2, '0', STR_PAD_LEFT);
                            $month_date = "{$year}-{$month}";
                            $cek_offset = energyOffsetMonth($month_date, $lp['url_akses'], $id_cluster);

                            if ($cek_offset === false) {
                                $ex = round((float) $e['last_ex'], 2) - round((float) $e['first_ex'], 2);
                                $im = round((float) $e['last_im'], 2) - round((float) $e['first_im'], 2);
                                $real = ($ex - $im) * (float) $e['fkm_utama'];
                            } else {
                                $real = (float) $cek_offset['real'] * (float) $e['fkm_utama'];
                            }

                            $today_delivered += round($real, 2);
                            $project_current += round($real, 2);
                        }

                        $energy_prev = $this->energyYear($lp['url_akses'], $prev_year, $id_cluster);
                        foreach ($energy_prev as $p) {
                            $month = str_pad($p['month'], 2, '0', STR_PAD_LEFT);
                            $month_date = "{$prev_year}-{$month}";
                            $cek_offset = energyOffsetMonth($month_date, $lp['url_akses'], $id_cluster);

                            if ($cek_offset === false) {
                                $ex = round((float) $p['last_ex'], 2) - round((float) $p['first_ex'], 2);
                                $im = round((float) $p['last_im'], 2) - round((float) $p['first_im'], 2);
                                $real_prev = ($ex - $im) * (float) $p['fkm_utama'];
                            } else {
                                $real_prev = (float) $cek_offset['real'] * (float) $p['fkm_utama'];
                            }

                            $project_previous += round($real_prev, 2);
                        }

                        $irrByMonth = $this->potentialsYear($lp['url_akses'], $year);
                        foreach ($irrByMonth as $val) {
                            $ep = ($ma * $em * (float) $val) / 1000;
                            $total_ep += round($ep, 2);
                        }
                    }
                } elseif ($mode === 'range_month') {
    $monthsCurrent = $buildMonthRange($start_month, $end_month);
    $monthsPrev    = $buildMonthRange($prev_start_month, $prev_end_month);

    foreach ($clusters as $lc) {
        $id_cluster = $lc['id_cluster'];
        $em = (float) $lc['efesiensi_modul'];
        $ma = (float) $lc['modul_area'];

        $energyYearCache = [];
        $irrCache = [];

        foreach ($monthsCurrent as $ym) {
            $yy = (int) substr($ym, 0, 4);
            $mm = (int) substr($ym, 5, 2);

            if (!isset($energyYearCache[$yy])) {
                $energyYearCache[$yy] = $this->energyYear($lp['url_akses'], $yy, $id_cluster);
            }

            foreach ($energyYearCache[$yy] as $e) {
                if ((int) $e['month'] !== $mm) {
                    continue;
                }

                $month_date = $yy . '-' . str_pad($mm, 2, '0', STR_PAD_LEFT);
                $cek_offset = energyOffsetMonth($month_date, $lp['url_akses'], $id_cluster);

                if ($cek_offset === false) {
                    $ex = round((float) $e['last_ex'], 2) - round((float) $e['first_ex'], 2);
                    $im = round((float) $e['last_im'], 2) - round((float) $e['first_im'], 2);
                    $real = ($ex - $im) * (float) $e['fkm_utama'];
                } else {
                    $real = (float) $cek_offset['real'] * (float) $e['fkm_utama'];
                }

                $today_delivered += round($real, 2);
                $project_current += round($real, 2);
            }

            if (!isset($irrCache[$yy])) {
                $irrCache[$yy] = $this->potentialsYear($lp['url_akses'], $yy);
                if (!is_array($irrCache[$yy])) {
                    $irrCache[$yy] = [];
                }
            }

            if (isset($irrCache[$yy][$mm])) {
                $ep = ($ma * $em * (float) $irrCache[$yy][$mm]) / 1000;
                $total_ep += round($ep, 2);
            }
        }

        foreach ($monthsPrev as $ymPrev) {
            $yy = (int) substr($ymPrev, 0, 4);
            $mm = (int) substr($ymPrev, 5, 2);

            if (!isset($energyYearCache['prev_' . $yy])) {
                $energyYearCache['prev_' . $yy] = $this->energyYear($lp['url_akses'], $yy, $id_cluster);
            }

            foreach ($energyYearCache['prev_' . $yy] as $p) {
                if ((int) $p['month'] !== $mm) {
                    continue;
                }

                $month_date = $yy . '-' . str_pad($mm, 2, '0', STR_PAD_LEFT);
                $cek_offset = energyOffsetMonth($month_date, $lp['url_akses'], $id_cluster);

                if ($cek_offset === false) {
                    $ex = round((float) $p['last_ex'], 2) - round((float) $p['first_ex'], 2);
                    $im = round((float) $p['last_im'], 2) - round((float) $p['first_im'], 2);
                    $real_prev = ($ex - $im) * (float) $p['fkm_utama'];
                } else {
                    $real_prev = (float) $cek_offset['real'] * (float) $p['fkm_utama'];
                }

                $project_previous += round($real_prev, 2);
            }
        }
    }
}else {
                    foreach ($clusters as $lc) {
                        $id_cluster = $lc['id_cluster'];
                        $em = $lc['efesiensi_modul'];
                        $ma = $lc['modul_area'];

                        switch ($mode) {
                            case 'day':
                                $rows = $this->EnergyModel->realEnergyRealtimeThisDay($lp['url_akses'], $date, $id_cluster);
                                break;

                            case 'month':
                                $rows = $this->EnergyModel->realEnergyRealtimeThisMonth($lp['url_akses'], $date, $id_cluster)->getResultArray();
                                break;

                            default:
                                $rows = [];
                                break;
                        }

                        // foreach ($rows as $r) {
                        //     if ($mode === 'day') {
                        //         $real = (
                        //             ($r['last_ex'] - $r['first_ex']) -
                        //             ($r['last_im'] - $r['first_im'])
                        //         ) * $r['fkm_utama'];
                        //     } else {
                        //         $ex = round($r['last_ex'], 2) - round($r['first_ex'], 2);
                        //         $im = round($r['last_im'], 2) - round($r['first_im'], 2);
                        //         $real = ($ex - $im) * (float) $r['fkm_utama'];
                        //     }

                        //     $today_delivered += $real;
                        //     $project_current += $real;
                        // }
                        
                        foreach ($rows as $r) {
                            if ($mode === 'day') {
                        
                                $cek_offset = energyOffset($date, $lp['url_akses'], $id_cluster);
                        
                                if ($cek_offset === false) {
                                    // logic lama, jangan diubah
                                    $real = (
                                        ($r['last_ex'] - $r['first_ex']) -
                                        ($r['last_im'] - $r['first_im'])
                                    ) * $r['fkm_utama'];
                                } else {
                                    // jika ada offset / pergantian meter
                                    $real = (float) $cek_offset['real'] * (float) $r['fkm_utama'];
                                }
                        
                            } else {
                                $ex = round($r['last_ex'], 2) - round($r['first_ex'], 2);
                                $im = round($r['last_im'], 2) - round($r['first_im'], 2);
                                $real = ($ex - $im) * (float) $r['fkm_utama'];
                            }
                        
                            $today_delivered += $real;
                            $project_current += $real;
                        }

                        switch ($mode) {
                            case 'day':
                                $prevRows = $this->EnergyModel->realEnergyRealtimeThisDay($lp['url_akses'], $prev_date, $id_cluster);
                                break;

                            case 'month':
                                $prevRows = $this->EnergyModel->realEnergyRealtimeThisMonth($lp['url_akses'], $prev_date, $id_cluster)->getResultArray();
                                break;

                            default:
                                $prevRows = [];
                                break;
                        }

                        // foreach ($prevRows as $p) {
                        //     if ($mode === 'day') {
                        //         $real_prev = (
                        //             ($p['last_ex'] - $p['first_ex']) -
                        //             ($p['last_im'] - $p['first_im'])
                        //         ) * $p['fkm_utama'];
                        //     } else {
                        //         $exPrev = round($p['last_ex'], 2) - round($p['first_ex'], 2);
                        //         $imPrev = round($p['last_im'], 2) - round($p['first_im'], 2);
                        //         $real_prev = ($exPrev - $imPrev) * (float) $p['fkm_utama'];
                        //     }

                        //     $project_previous += $real_prev;
                        // }
                        
                        foreach ($prevRows as $p) {
                            if ($mode === 'day') {
                        
                                $cek_offset = energyOffset($prev_date, $lp['url_akses'], $id_cluster);
                        
                                if ($cek_offset === false) {
                                    // logic lama, jangan diubah
                                    $real_prev = (
                                        ($p['last_ex'] - $p['first_ex']) -
                                        ($p['last_im'] - $p['first_im'])
                                    ) * $p['fkm_utama'];
                                } else {
                                    // jika ada offset / pergantian meter
                                    $real_prev = (float) $cek_offset['real'] * (float) $p['fkm_utama'];
                                }
                        
                            } else {
                                $exPrev = round($p['last_ex'], 2) - round($p['first_ex'], 2);
                                $imPrev = round($p['last_im'], 2) - round($p['first_im'], 2);
                                $real_prev = ($exPrev - $imPrev) * (float) $p['fkm_utama'];
                            }
                        
                            $project_previous += $real_prev;
                        }

                        switch ($mode) {
                            case 'month':
                                $irr = $this->EnergyModel->cuacaMonthoverview($lp['url_akses'], $date)->getResultArray();
                                break;

                            default:
                                $irr = $this->energy->cuacaToday($lp['url_akses'], $date)->getResultArray();
                                break;
                        }

                        $total_irradiance = array_sum(getEnergy($irr));
                        $ep = ($ma * $em * $total_irradiance) / 1000;
                        $total_ep += $ep;
                    }
                }

                $current_total  += $project_current;
                $previous_total += $project_previous;

                $pr = ($total_ep > 0) ? ($today_delivered / $total_ep) * 100 : 0;

                $projects[] = [
                    'id_project'      => $lp['id_project'],
                    'project'         => $lp['nama_project'],
                    'initial'         => $lp['initial'],
                    'is_online'       => $lp['is_online'],
                    'today_delivered' => round($today_delivered, 2),
                    'ep'              => round($total_ep, 2),
                    'pr'              => round($pr, 2),
                ];

                if ($total_ep > 0) {
                    $total_pr += $pr;
                    $count_pr++;
                }
            }

            $compare = [
                'mode'           => $mode,
                'label'          => $compare_label,
                'current_value'  => round($current_total, 2),
                'previous_value' => round($previous_total, 2),
                'percent'        => 0,
                'status'         => 'neutral'
            ];

            if ($previous_total > 0) {
                $diff = (($current_total - $previous_total) / $previous_total) * 100;
                $compare['percent'] = number_format(abs($diff), 2, ',', '.');
                $compare['status']  = $diff > 0 ? 'up' : ($diff < 0 ? 'down' : 'neutral');
            }

            $response = [
                'date'     => $date,
                'avg_pr'   => $count_pr ? round($total_pr / $count_pr, 2) : 0,
                'projects' => $projects,
                'compare'  => $compare
            ];

            echo ": heartbeat " . date('H:i:s') . "\n";
            echo "data: " . json_encode($response) . "\n\n";

            if (ob_get_length() !== false) {
                @ob_flush();
            }
            @flush();
        } catch (\Throwable $e) {
            log_message('error', 'overviewDashboard SSE error: ' . $e->getMessage());

            // jangan kirim payload beda struktur ke frontend
            echo ": error " . str_replace(["\r", "\n"], ' ', $e->getMessage()) . "\n\n";

            if (ob_get_length() !== false) {
                @ob_flush();
            }
            @flush();
        }

        sleep(5);
    }

    exit;
}





     public function energyYear($url, $year, $id_cluster)
    {
        $data = $this->EnergyModel->realEnergyRealtime($url, $year, $id_cluster)->getResultArray();
        return $data;
    }



    public function potentialsYear($url, $year)
    {
        $irradiance = $this->EnergyModel->cuacaYear($url, $year)->getResultArray();
        $total_perjam = getEnergy($irradiance);

        $sumByMonthIrradiance = [];
        $start_date = '2025-07-25';

        foreach ($total_perjam as $item => $value) {

            $month = date('m', strtotime($item));
            if ($item < $start_date) {
                $value = ($value * 0.32) + $value;
            }

            if ($month !== '10') {
                $month = ltrim($month, '0');
            }

            $val = floatval($value);

            if (!isset($sumByMonthIrradiance[$month])) {
                $sumByMonthIrradiance[$month] = 0;
            }

            $sumByMonthIrradiance[$month] += $val;
        }

        return $sumByMonthIrradiance;
    }





    public function getEnviro($url){
        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        header('Content-Type: text/event-stream');
        header('Cache-Control: no-cache');
        header('Connection: keep-alive');
        header('X-Accel-Buffering: no');

        set_time_limit(0);

        while (true) {
            if (connection_aborted()) {
                break;
            }

            $now = date('Y-m-d');

            $data = $this->energy
                ->enviroToday($url, $now);

            echo "data: " . json_encode($data) . "\n\n";
            @ob_flush();
            flush();

            sleep(2); // kirim tiap 2 detik
        }
    }
}
