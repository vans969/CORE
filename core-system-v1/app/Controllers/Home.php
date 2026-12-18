<?php

namespace App\Controllers;

use App\Models\DashboardModel;
use App\Models\CalendarModel;
use App\Models\EnergyModel;
use App\Models\TargetModel;
use App\Models\ProjectModel;

use Config\Database;

class Home extends BaseController
{
    protected $db;
    protected $DashboardModel;
    protected $EnergyModel;
    protected $ProjectModel;
    protected $TargetModel;
    public function __construct()
    {
        helper('core_access');
        if (coreUserPlants(session()->get('id_user')) !== null) {
            throw new \CodeIgniter\HTTP\Exceptions\RedirectException(
                redirect()->to(coreUserLandingUrl(session()->get('id_user')))
            );
        }
        $this->DashboardModel = new DashboardModel();
        $this->ProjectModel = new ProjectModel();
        $this->TargetModel = new TargetModel();
        $this->EnergyModel = new EnergyModel();
        $this->db = Database::connect();

    }


    public function index(): string
    {
        $coreStart = microtime(true);
        $session   = session();
        $data['title'] = "Dashboard";
        $data['side_title'] = "Dashboard";
        $id_user = session()->get('id_user');
        $data['role_app'] = session()->get('role_app');
        $filter = 1;
        $plant = ($filter == 1) ? 'O&M' : 'Sesna';
        // Other Data
        $data['filter'] = $filter;
        $data['plant_selected'] = $plant;

        $data['project'] = $this->DashboardModel->getprojectbycategory();
        
        
        // ===== ambil input =====
        $filter_active = $this->request->getPost('filter_by');
        $filter_value = $this->request->getPost('filter_value');
        $filter_by = $this->request->getPost('filter_by');
        $id_project = $this->request->getPost('id_project');
        $date      = $this->request->getPost('filter_value');
        
        $data['filter_active_dashboard'] = $filter_active;
        $data['filter_value'] = $filter_value;

        if (empty($filter_by)) {
            $filter_by = 'daily';
        }
        if (empty($id_project)) {
            $id_project = 'all';
        }
        $id_cluster = 'all';
        
        $data['filter_by'] = $filter_by;
        
        //new version filter
        $start_month = $this->request->getPost('start_month'); // "YYYY-MM"
        $end_month   = $this->request->getPost('end_month');
        
        $data['start_month'] = $start_month;
        
        if ($filter_by == 'daily') {

            if (empty($date)) {
                $date = date('Y-m-d');
            }

            if ($id_project === 'all') {
                $url_akses = 'all';
            } else {
                $project = $this->db->table('tb_project')
                    ->select('url_akses')
                    ->where('id_project', $id_project)
                    ->get()
                    ->getRowArray();

                $url_akses = $project['url_akses'] ?? null;
            }
            $data['url_akses'] = $url_akses;
            $data['date'] = $date;

            $energyAchievement     = $this->getEnergyAchievement($url_akses, $date);
            
       
           
            $accumulativeAchievement     = $this->getAccumulativeAchievement($url_akses, $date);
            
            // achivement
            $data['pln_target']     = $energyAchievement['pln_target'];
            $data['pln_percent']   = $energyAchievement['pln_percent'];
            $data['company_target'] = $energyAchievement['company_target'];
            $data['company_percent'] = $energyAchievement['company_percent'];
            $data['energy_deliverd_month'] = $energyAchievement['total_e'];



            // Accumulative Achievement
            $data['accumulative_pln_target']     = $accumulativeAchievement['accumulative_pln_target'];
            $data['accumulative_pln_percent']   = $accumulativeAchievement['accumulative_pln_percent'];
            $data['accumulative_company_target'] = $accumulativeAchievement['accumulative_company_target'];
            $data['accumulative_company_percent'] = $accumulativeAchievement['accumulative_company_percent'];
           
            $data['accumulative_total_e'] = $accumulativeAchievement['accumulative_total_e'];

            // $data['PowerPlantHealth'] = $this->DashboardModel->getPowerPlantHealth($id_project, $date);

            $jml_hari = 1;
            // $foh = $this->EnergyModel->TripDailyCategory($url_akses, $date, 'FOH');
            // $moh =  $this->EnergyModel->TripDailyCategory($url_akses, $date, 'MOH');
            // $poh =  $this->EnergyModel->TripDailyCategory($url_akses, $date, 'POH');

            // $total_foh = $foh && isset($foh->total) ? $foh['total'] : 0;
            // $total_moh = $moh && isset($moh->total) ? $moh['total'] : 0;
            // $total_poh = $poh && isset($poh->total) ? $poh['total'] : 0;

            // $ph_all = $jml_hari * 12;
            // $uh_all = $total_foh + $total_moh + $total_poh;
            // $ah_all = $ph_all - $uh_all;
            // $data['eaf_persentase'] = $ph_all == 0 ? 0 : ($ah_all / $ph_all) * 100;
            
            
            // Reliability data
            // $reliabilityRaw = $this->EnergyModel->getSystemReliabilityRaw($url_akses, $date, $id_cluster);
            // $total_outage = array_sum(array_column($reliabilityRaw, 'outage_hours'));
            // $total_freq   = array_sum(array_column($reliabilityRaw, 'failure_freq'));
            
           

            // System Availability
            $internal = $this->EnergyModel->getDowntime($url_akses, 'PLTS', $date);
            $external = $this->EnergyModel->getDowntime($url_akses, 'PLN', $date);

            $totalDowntime = $internal + $external;

            $availabilityInternal = 0;
            $availabilityExternal = 0;

            if ($totalDowntime > 0) {
                $availabilityInternal = ($internal / $totalDowntime) * 100;
                $availabilityExternal = ($external / $totalDowntime) * 100;
            }

            $data['availabilityInternal'] = round($availabilityInternal, 2);
            $data['availabilityExternal'] = round($availabilityExternal, 2);
            
            
            // new version PowerPlantHealth arm
            $year = date('Y', strtotime($date));

            // $datafilter = [
            //     'id_project'  => null,
            //     'start_month' => $year . '-01',
            //     'end_month'   => $year . '-12',
            // ];
            
            // // SATU SOURCE SAJA
            // $raw = $this->PowerPlantHealthcalculatedata($datafilter, 'all');
            
            // if (!is_array($raw) || empty($raw['data'])) {
            //     $raw = ['data' => []];
            // }
            
            // // kategori EA
            // $catEA = function (float $ea) {
            //     if ($ea > 100) return 1.0;
            //     if ($ea >= 95 && $ea <= 100) return 0.8;
            //     if ($ea >= 90 && $ea < 95) return 0.6;
            //     if ($ea >= 85 && $ea < 90) return 0.4;
            //     return 0.2;
            // };
            
            // // kategori PR
            // $catPR = function (float $prPctOfTarget) {
            //     if ($prPctOfTarget > 100) return 1.0;
            //     if ($prPctOfTarget >= 95 && $prPctOfTarget <= 100) return 0.8;
            //     if ($prPctOfTarget >= 90 && $prPctOfTarget < 95) return 0.6;
            //     if ($prPctOfTarget >= 85 && $prPctOfTarget < 90) return 0.4;
            //     return 0.2;
            // };
            
            // // kategori EAF
            // $catEAF = function (float $eaf) {
            //     if ($eaf == 100.0) return 1.0;
            //     if ($eaf >= 97 && $eaf < 100) return 0.8;
            //     if ($eaf >= 94 && $eaf < 97) return 0.6;
            //     if ($eaf >= 90 && $eaf < 94) return 0.4;
            //     return 0.2;
            // };
            
            // // bobot
            // $W_EA  = 50;
            // $W_PR  = 30;
            // $W_EAF = 20;
            
            // $plantHealth = [];
            
            // if (!empty($raw['data'])) {
            //     foreach ($raw['data'] as $row) {
            //         $nama_project = $row['nama_project'] ?? '-';
            //         $initial      = $row['initial'] ?? '-';
            //         $pv_system    = $row['pv_system'] ?? '-';
            //         $url_akses    = $row['url_akses'] ?? '-';
            
            //         // semua langsung dari PowerPlantHealthcalculatedata
            //         $ea        = (float) ($row['energy_achievement'] ?? 0);
            //         $prAvg     = (float) ($row['performance_ratio'] ?? 0);
            //         $targetAvg = (float) ($row['target_pr'] ?? 0);
            //         $eaf       = (float) ($row['eaf'] ?? 0);
            
            //         // scoring EA
            //         $resEA = $W_EA * $catEA($ea);
            
            //         // scoring PR
            //         if ($targetAvg > 0) {
            //             $prPctOfTarget = ($prAvg / $targetAvg) * 100;
            //             $resPR = $W_PR * $catPR($prPctOfTarget);
            //         } else {
            //             $resPR = 0;
            //         }
            
            //         // scoring EAF
            //         $resEAF = $W_EAF * $catEAF($eaf);
            
            //         // total plant health
            //         $score = round($resEA + $resPR + $resEAF, 2);
            
            //         $plantHealth[] = [
            //             'initial'      => $initial,
            //             'nama_project' => $nama_project,
            //             'pv_system'    => $pv_system,
            //             'url_akses'    => $url_akses,
            //             'plant_health' => round((float) $score, 2),
            //         ];
            //     }
            // }
            
            // // sorting: paling buruk dulu
            // usort($plantHealth, function ($a, $b) {
            //     return $a['plant_health'] <=> $b['plant_health'];
            // });
            
            // $data['plantHealthdatafix'] = $plantHealth;
            // $data['totalPowerPlantHealth'] = count($data['plantHealthdatafix']);
            $data['plantHealthdatafix'] = [];
            $data['totalPowerPlantHealth'] = '0';
        } elseif ($filter_by == 'monthly') {

            if (empty($date)) {
                $date = date('Y-m');
            }

            if ($id_project === 'all') {
                $url_akses = 'all';
            } else {
                $project = $this->db->table('tb_project')
                    ->select('url_akses')
                    ->where('id_project', $id_project)
                    ->get()
                    ->getRowArray();

                $url_akses = $project['url_akses'] ?? null;
            }

            $data['url_akses'] = $url_akses;
            $data['date'] = $date;
            
            $energyAchievement     = $this->getEnergyAchievement($url_akses, $date);
            $accumulativeAchievement     = $this->getAccumulativeAchievement($url_akses, $date);
            // achivement
            $data['pln_target']     = $energyAchievement['pln_target'];
            $data['pln_percent']   = $energyAchievement['pln_percent'];
            $data['company_target'] = $energyAchievement['company_target'];
            $data['company_percent'] = $energyAchievement['company_percent'];
            $data['energy_deliverd_month'] = $energyAchievement['total_e'];


            // Accumulative Achievement
            $data['accumulative_pln_target']     = $accumulativeAchievement['accumulative_pln_target'];
            $data['accumulative_pln_percent']   = $accumulativeAchievement['accumulative_pln_percent'];
            $data['accumulative_company_target'] = $accumulativeAchievement['accumulative_company_target'];
            $data['accumulative_company_percent'] = $accumulativeAchievement['accumulative_company_percent'];
           
            $data['accumulative_total_e'] = $accumulativeAchievement['accumulative_total_e'];

            // Plant Health card dimuat melalui AJAX (powerPlantHealthCardJson).
            $data['totalPowerPlantHealth'] = 0;

            $jml_hari = $date ? cal_days_in_month(CAL_GREGORIAN, (int)substr($date, 5, 2), (int)substr($date, 0, 4)) : 0;

            $foh = $this->EnergyModel->TripMonthCategory($url_akses, $date, 'FOH');
            $moh =  $this->EnergyModel->TripMonthCategory($url_akses, $date, 'MOH');
            $poh =  $this->EnergyModel->TripMonthCategory($url_akses, $date, 'POH');

            $total_foh = $foh && isset($foh->total) ? $foh['total'] : 0;
            $total_moh = $moh && isset($moh->total) ? $moh['total'] : 0;
            $total_poh = $poh && isset($poh->total) ? $poh['total'] : 0;

            $ph_all = $jml_hari * 12;
            $uh_all = $total_foh + $total_moh + $total_poh;
            $ah_all = $ph_all - $uh_all;


            // Prevent division by zero for EAF and SF percentage calculations
            $data['eaf_persentase'] = $ph_all == 0 ? 0 : ($ah_all / $ph_all) * 100;
            
            // Reliability data
            $reliabilityRaw = $this->EnergyModel->getSystemReliabilityRaw($url_akses, $date, $id_cluster);
            $total_outage = array_sum(array_column($reliabilityRaw, 'outage_hours'));
            $total_freq   = array_sum(array_column($reliabilityRaw, 'failure_freq'));

            // System Availability
            $internal = $this->EnergyModel->getDowntime($url_akses, 'PLTS', $date);
            $external = $this->EnergyModel->getDowntime($url_akses, 'PLN', $date);

            $totalDowntime = $internal + $external;

            $availabilityInternal = 0;
            $availabilityExternal = 0;

            if ($totalDowntime > 0) {
                $availabilityInternal = ($internal / $totalDowntime) * 100;
                $availabilityExternal = ($external / $totalDowntime) * 100;
            }

            $data['availabilityInternal'] = round($availabilityInternal, 2);
            $data['availabilityExternal'] = round($availabilityExternal, 2);
        } elseif ($filter_by == 'yearly') {
            if (empty($date)) {
                $date = date('Y');
            }


            if ($id_project === 'all') {
                $url_akses = 'all';
            } else {
                $project = $this->db->table('tb_project')
                    ->select('url_akses')
                    ->where('id_project', $id_project)
                    ->get()
                    ->getRowArray();

                $url_akses = $project['url_akses'] ?? null;
            }
            
            $data['url_akses'] = $url_akses;
            $data['date'] = $date;
            
            $energyAchievement     = $this->getEnergyAchievement($url_akses, $date);
            $accumulativeAchievement     = $this->getAccumulativeAchievement($url_akses, $date);
            // achivement
            $data['pln_target']     = $energyAchievement['pln_target'];
            $data['pln_percent']   = $energyAchievement['pln_percent'];
            $data['company_target'] = $energyAchievement['company_target'];
            $data['company_percent'] = $energyAchievement['company_percent'];
            $data['energy_deliverd_month'] = $energyAchievement['total_e'];


            // Accumulative Achievement
            $data['accumulative_pln_target']     = $accumulativeAchievement['accumulative_pln_target'];
            $data['accumulative_pln_percent']   = $accumulativeAchievement['accumulative_pln_percent'];
            $data['accumulative_company_target'] = $accumulativeAchievement['accumulative_company_target'];
            $data['accumulative_company_percent'] = $accumulativeAchievement['accumulative_company_percent'];
           
            $data['accumulative_total_e'] = $accumulativeAchievement['accumulative_total_e'];

            // Plant Health card dimuat melalui AJAX (powerPlantHealthCardJson).
            $data['totalPowerPlantHealth'] = 0;
            $hari = \DateTime::createFromFormat('Y-m-d', "$date-12-31");
            $jml_hari = (int) $hari->format('z') + 1;
            

            $foh = $this->EnergyModel->TripYearCategory($url_akses, $date, 'FOH');
            $moh =  $this->EnergyModel->TripYearCategory($url_akses, $date, 'MOH');
            $poh =  $this->EnergyModel->TripYearCategory($url_akses, $date, 'POH');

            $total_foh = $foh && isset($foh->total) ? $foh->total : 0;
            $total_moh = $moh && isset($moh->total) ? $moh->total : 0;
            $total_poh = $poh && isset($poh->total) ? $poh->total : 0;

            $ph_all = $jml_hari * 12;
            $uh_all = $total_foh + $total_moh + $total_poh;
            $ah_all = $ph_all - $uh_all;


            // Prevent division by zero for EAF and SF percentage calculations
            $data['eaf_persentase'] = $ph_all == 0 ? 0 : ($ah_all / $ph_all) * 100;
            
            // Reliability data
            $reliabilityRaw = $this->EnergyModel->getSystemReliabilityRaw($url_akses, $date, $id_cluster);
            $total_outage = array_sum(array_column($reliabilityRaw, 'outage_hours'));
            $total_freq   = array_sum(array_column($reliabilityRaw, 'failure_freq'));

            // System Availability
            $internal = $this->EnergyModel->getDowntime($url_akses, 'PLTS', $date);
            $external = $this->EnergyModel->getDowntime($url_akses, 'PLN', $date);

            $totalDowntime = $internal + $external;

            $availabilityInternal = 0;
            $availabilityExternal = 0;

            if ($totalDowntime > 0) {
                $availabilityInternal = ($internal / $totalDowntime) * 100;
                $availabilityExternal = ($external / $totalDowntime) * 100;
            }

            $data['availabilityInternal'] = round($availabilityInternal, 2);
            $data['availabilityExternal'] = round($availabilityExternal, 2);
        }


        // $data['reliability_score'] = $this->calculateSingleReliability($total_outage, $total_freq, $jml_hari);
        // $data['avg_pr'] =  $this->getAveragePrRange('all', $start_month, $end_month);


        if (!empty($start_month) && !empty($end_month)) {
    
        // var_dump($start_month);
        // die;
    
        $rangeStart = $start_month . '-01';
        $rangeEnd   = date('Y-m-t', strtotime($end_month . '-01'));
    
        if (strtotime($rangeStart) > strtotime($rangeEnd)) {
            [$start_month, $end_month] = [$end_month, $start_month];
            $rangeStart = $start_month . '-01';
            $rangeEnd   = date('Y-m-t', strtotime($end_month . '-01'));
        }
    
        // =========================================
        // helper month range
        // =========================================
        $buildMonthRange = function(string $startYM, string $endYM): array {
            $start = \DateTime::createFromFormat('Y-m-d', $startYM . '-01');
            $end   = \DateTime::createFromFormat('Y-m-d', $endYM . '-01');
    
            if (!$start || !$end) return [];
    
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
    
        $monthsYM = $buildMonthRange($start_month, $end_month);
    
        // =====================================================
        // 1. EAF CARD = average dari chart System Availability
        // =====================================================
        $projectsEaf = $this->db->table('tb_project')
            ->select('id_project, is_online, nama_project, url_akses')
            ->where('is_sesna', 1);
        
        if ($id_project !== 'all') {
            $projectsEaf->where('id_project', $id_project);
        }
        
        $listProjectEaf = $projectsEaf->get()->getResultArray();
        $projectCountEaf = count($listProjectEaf);
        
        $eafSum = array_fill(0, count($monthsYM), 0.0);
        
        foreach ($listProjectEaf as $lp) {
            $cacheYear = [];
        
            foreach ($monthsYM as $i => $ym) {
                $y = (int) substr($ym, 0, 4);
                $m = (int) substr($ym, 5, 2);
        
                if (!isset($cacheYear[$y])) {
                    $downtimeRaw = $this->DashboardModel->getTotalDownHoursEAF($lp['url_akses'], 'yearly', $y);
        
                    $map = [];
                    foreach ($downtimeRaw as $row) {
                        $map[(int)$row['period']] = (float)$row['downtime_hour'];
                    }
        
                    $cacheYear[$y] = $map;
                }
        
                $dt = (float) ($cacheYear[$y][$m] ?? 0.0);
        
                $daysInMonth  = cal_days_in_month(CAL_GREGORIAN, $m, $y);
                $periodeHours = $daysInMonth * 12;
        
                $projectEaf = $periodeHours > 0
                    ? round((($periodeHours - $dt) / $periodeHours) * 100, 2)
                    : 100;
        
                $eafSum[$i] += $projectEaf;
            }
        }
        
        $eafValues = [];
        
        for ($i = 0; $i < count($monthsYM); $i++) {
            $eafValues[] = $projectCountEaf > 0
                ? round($eafSum[$i] / $projectCountEaf, 2)
                : 100;
        }
        
        $data['eaf_persentase'] = !empty($eafValues)
            ? round(array_sum($eafValues) / count($eafValues), 2)
            : 0;
    
    
        // =====================================================
        // 2. RELIABILITY CARD = average dari chart Reliability
        //    (chart ini basisnya PER PROJECT, bukan per bulan)
        // =====================================================
        $projectQueryRel = $this->db->table('tb_project')
            ->select('id_project, url_akses, initial')
            ->where('is_sesna', 1);
        
        if ($id_project !== 'all') {
            $projectQueryRel->where('id_project', $id_project);
        }
        
        $projectsRel = $projectQueryRel->get()->getResultArray();
        
        $reliabilityValues = [];
        
        $startDateObj = new \DateTime($rangeStart);
        $endDateObj   = new \DateTime($rangeEnd);
        $diffDays     = $startDateObj->diff($endDateObj)->days + 1;
        $periodHours  = $diffDays * 12;
        $ph           = 12;
        
        foreach ($projectsRel as $p) {
            $url = $p['url_akses'];
        
            $rawData = $this->EnergyModel
                ->getSystemReliabilityRawRange($url, $start_month, $end_month, $id_cluster);
        
            $totalOutage = 0;
            $totalFreq   = 0;
        
            foreach ($rawData as $row) {
                $outage = (float) $row['outage_hours'];
                $freq   = (int) $row['failure_freq'];
        
                if ($outage <= 0) {
                    $freq = 1;
                } elseif ($freq <= 0) {
                    $freq = 1;
                }
        
                $totalOutage += $outage;
                $totalFreq   += $freq;
            }
        
            if ($totalFreq == 0) {
                $reliability = 100;
            } else {
                $days = (int) ($periodHours / 12);
        
                $denominator = (($ph * $days) - $totalOutage) / $totalFreq;
        
                $reliability = $denominator > 0
                    ? exp(-$ph / $denominator) * 100
                    : 0;
            }
        
            $reliabilityValues[] = round($reliability, 2);
        }
        
        $data['reliability_score'] = !empty($reliabilityValues)
            ? round(array_sum($reliabilityValues) / count($reliabilityValues), 2)
            : 0;
    
    
        // =====================================================
        // 3. DONUT System Availability
        // =====================================================
       
        $internal = $this->EnergyModel->getDowntimeRange('all', 'PLTS', $start_month,$end_month);
        $external = $this->EnergyModel->getDowntimeRange('all', 'PLN', $start_month,$end_month);
     
        $startDate = new \DateTime($start_month . '-01');
        $endDate   = new \DateTime(date('Y-m-t', strtotime($end_month . '-01')));
    
        $total_days = $startDate->diff($endDate)->days + 1;
    
        $total_hours = $total_days * 12;
    
        $availabilityInternal = ($internal / $total_hours) * 100;
        $availabilityExternal = ($external / $total_hours) * 100;
    
        $data['availabilityInternal'] = round($availabilityInternal, 2);
        $data['availabilityExternal'] = round($availabilityExternal, 2);
        $availability_rate = 100 - ($data['availabilityExternal'] + $data['availabilityInternal']);
        $data['availability_rate'] = round($availability_rate, 2);
    
        
        $data['avg_pr'] =  $this->getAveragePrRange('all', $start_month, $end_month);

        // Plant Health card diambil asynchronous dari endpoint JSON; tidak dihitung ulang di HTML utama.
        $energyAchievement = $this->getEnergyAchievementByRange($url_akses, $start_month, $end_month);
    
        $data['pln_target']          = $energyAchievement['pln_target'];
        $data['pln_percent']         = $energyAchievement['pln_percent'];
        $data['company_target']      = $energyAchievement['company_target'];
        $data['company_percent']     = $energyAchievement['company_percent'];
        $data['energy_deliverd_month'] = $energyAchievement['total_e'];
        
         $accumulativeAchievement = $this->getAccumulativeAchievementByRange(
            $url_akses,
            $start_month,
            $end_month
        );
    
        $data['accumulative_pln_target']        = $accumulativeAchievement['accumulative_pln_target'];
        $data['accumulative_pln_percent']       = $accumulativeAchievement['accumulative_pln_percent'];
        $data['accumulative_company_target']    = $accumulativeAchievement['accumulative_company_target'];
        $data['accumulative_company_percent']   = $accumulativeAchievement['accumulative_company_percent'];
        $data['accumulative_total_e']           = $accumulativeAchievement['accumulative_total_e'];
    }
        if (empty($start_month) || empty($end_month)) {
            $year_now = date('Y');
            $month_now = date('m');
    
            $start_month_now = $year_now . '-01';
            $end_month_now   = $year_now . '-' . $month_now;

            // Hindari query Plant Health berat yang duplikat pada halaman utama; endpoint AJAX tetap aktif.
            
            $rangeStart = $start_month_now . '-01';
            $rangeEnd   = date('Y-m-t', strtotime($end_month_now . '-01'));
            
            // =====================================================
            // EAF CARD = average dari chart System Availability
            // untuk kondisi default (start_month / end_month kosong)
            // =====================================================
            $buildMonthRange = function(string $startYM, string $endYM): array {
                $start = \DateTime::createFromFormat('Y-m-d', $startYM . '-01');
                $end   = \DateTime::createFromFormat('Y-m-d', $endYM . '-01');
        
                if (!$start || !$end) return [];
        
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
        
            $monthsYM = $buildMonthRange($start_month_now, $end_month_now);
        
            $projectsEaf = $this->db->table('tb_project')
                ->select('id_project, is_online, nama_project, url_akses')
                ->where('is_sesna', 1);
        
            if ($id_project !== 'all') {
                $projectsEaf->where('id_project', $id_project);
            }
        
            $listProjectEaf = $projectsEaf->get()->getResultArray();
            $projectCountEaf = count($listProjectEaf);
        
            $eafSum = array_fill(0, count($monthsYM), 0.0);
        
            foreach ($listProjectEaf as $lp) {
                $cacheYear = [];
        
                foreach ($monthsYM as $i => $ym) {
                    $y = (int) substr($ym, 0, 4);
                    $m = (int) substr($ym, 5, 2);
        
                    if (!isset($cacheYear[$y])) {
                        $downtimeRaw = $this->DashboardModel->getTotalDownHoursEAF($lp['url_akses'], 'yearly', $y);
        
                        $map = [];
                        foreach ($downtimeRaw as $row) {
                            $map[(int)$row['period']] = (float) $row['downtime_hour'];
                        }
        
                        $cacheYear[$y] = $map;
                    }
        
                    $dt = (float) ($cacheYear[$y][$m] ?? 0.0);
        
                    $daysInMonth  = cal_days_in_month(CAL_GREGORIAN, $m, $y);
                    $periodeHours = $daysInMonth * 12;
        
                    $projectEaf = $periodeHours > 0
                        ? round((($periodeHours - $dt) / $periodeHours) * 100, 2)
                        : 100;
        
                    $eafSum[$i] += $projectEaf;
                }
            }
        
            $eafValues = [];
        
            for ($i = 0; $i < count($monthsYM); $i++) {
                $eafValues[] = $projectCountEaf > 0
                    ? round($eafSum[$i] / $projectCountEaf, 2)
                    : 100;
            }
            
            $data['eaf_persentase'] = !empty($eafValues)
                ? round(array_sum($eafValues) / count($eafValues), 2)
                : 0;
            
            // =====================================================
            // 2. RELIABILITY CARD = average dari chart Reliability
            //    (chart ini basisnya PER PROJECT, bukan per bulan)
            // =====================================================
                
                
            $projectQueryRel = $this->db->table('tb_project')
                ->select('id_project, url_akses, initial')
                ->where('is_sesna', 1);
            
            if ($id_project !== 'all') {
                $projectQueryRel->where('id_project', $id_project);
            }
            
            $projectsRel = $projectQueryRel->get()->getResultArray();
            
            $reliabilityValues = [];
            
            $startDateObj = new \DateTime($rangeStart);
            $endDateObj   = new \DateTime($rangeEnd);
            $diffDays     = $startDateObj->diff($endDateObj)->days + 1;
            
            $periodHours = $diffDays * 12;
            $ph = 12;
            
            foreach ($projectsRel as $p) {
                $url = $p['url_akses'];
            
                // 🔥 pakai RANGE (bukan yearly)
                $rawData = $this->EnergyModel
                    ->getSystemReliabilityRawRange($url, $start_month_now, $end_month_now, $id_cluster);
            
                $totalOutage = 0;
                $totalFreq   = 0;
            
                foreach ($rawData as $row) {
                    $outage = (float) $row['outage_hours'];
                    $freq   = (int) $row['failure_freq'];
            
                    // 🔥 samakan dengan chart
                    if ($outage <= 0) {
                        $freq = 1;
                    } elseif ($freq <= 0) {
                        $freq = 1;
                    }
            
                    $totalOutage += $outage;
                    $totalFreq   += $freq;
                }
            
                if ($totalFreq == 0) {
                    $reliability = 100;
                } else {
                    $days = (int) ($periodHours / 12);
            
                    $denominator = (($ph * $days) - $totalOutage) / $totalFreq;
            
                    $reliability = $denominator > 0
                        ? exp(-$ph / $denominator) * 100
                        : 0;
                }
            
                $reliabilityValues[] = round($reliability, 2);
            }
            
            $data['reliability_score'] = !empty($reliabilityValues)
                ? round(array_sum($reliabilityValues) / count($reliabilityValues), 2)
                : 0;
            
            // $internal = $this->EnergyModel->getDowntimeRange($url_akses, 'PLTS', $start_month_now,$end_month_now);
            // $external = $this->EnergyModel->getDowntimeRange($url_akses, 'PLN', $start_month_now,$end_month_now);
            $year = date('Y', strtotime($date));
            $total_days = date('L', strtotime($year.'-01-01')) ? 366 : 365;
    
            $total_hours = $total_days * 12;
            
            $internal = $this->EnergyModel->getDowntime('all', 'PLTS', $year);
            $external = $this->EnergyModel->getDowntime('all', 'PLN', $year);
           
    
            $availabilityInternal = ($internal / $total_hours) * 100;
            $availabilityExternal = ($external / $total_hours) * 100;
            $data['availabilityInternal'] = round($availabilityInternal, 2);
            $data['availabilityExternal'] = round($availabilityExternal, 2);
            $availability_rate = 100 - ($data['availabilityExternal'] + $data['availabilityInternal']);
            $data['availability_rate'] = round($availability_rate, 2);
            $data['avg_pr'] =  $this->getAveragePrRange('all', $start_month_now, $end_month_now);
            
        }
        // Plant Health card di-load oleh AJAX pada view.
            $data['id_project'] = $id_project;
           
            $data['alarmsProject'] = $this->EnergyModel->getActiveAlarms($url_akses);
            
            $data['start_month'] = $start_month;
            $data['end_month']   = $end_month;
    
            $viewStart = microtime(true);
            $html = view('index', $data);

            log_message('error', '[CORE HOME PERF] Render View: ' . round((microtime(true) - $viewStart) * 1000, 2) . ' ms');
            log_message('error', '[CORE HOME PERF] Total Dashboard: ' . round((microtime(true) - $coreStart) * 1000, 2) . ' ms');

            return $html;
        }


    // public function energyday($url, $date, $id_cluster)
    // {
    //     $data = $this->EnergyModel->realEnergyRealtimeThisDay($url, $date, $id_cluster);
    //     return $data;
    // }
    // public function energyMonth($url, $month, $id_cluster)
    // {
    //     $data = $this->EnergyModel->realEnergyRealtimeThisMonth($url, $month, $id_cluster)->getResultArray();
    //     return $data;
    // }
    // public function energyYear($url, $year, $id_cluster)
    // {
    //     $data = $this->EnergyModel->realEnergyRealtime($url, $year, $id_cluster)->getResultArray();
    //     return $data;
    // }
    
    public function energyday($url, $date, $id_cluster)
    {
        $year = (int) substr($date, 0, 4);

        if ($year < 2023) {
            // Jika tahun di bawah 2019
            $data = $this->EnergyModel->summaryEnergyDaily($url, $date, $id_cluster);
        } else {
            // Jika tahun 2019 ke atas
            $data = $this->EnergyModel->realEnergyRealtimeThisDay($url, $date, $id_cluster);
        }
        
        return $data;
    }
    
    // public function energyMonth($url, $month, $id_cluster)
    // {
    //     $year = (int) substr($month, 0, 4);
        
    //     // if ($year < 2023) {
    //     //     $data = $this->EnergyModel->summaryEnergy($url, $month);
    //     // } else {
    //     //     $data = $this->EnergyModel->realEnergyRealtimeThisMonth($url, $month, $id_cluster)->getResultArray();
    //     // }
        
    //     $data = $this->EnergyModel->summaryEnergy($url, $month);
        
    //     return $data;
    // }
    
    public function energyMonth($url, $month, $id_cluster)
    {
        $year = (int) substr($month, 0, 4);
    
        $data = $this->EnergyModel->summaryEnergy($url, $month, $id_cluster);
    
        // hanya tambahkan jika bulan yang dihitung = bulan sekarang
        if (is_array($data) && $month === date('Y-m')) {
            $todayDate = date('Y-m-d');
            $realtimeToday = (float) $this->getRealtimeEnergyOneDay($url, $todayDate, $id_cluster);
    
            // kalau return summaryEnergy adalah 1 row assoc array
            if ($url === '3huKI9' && !$data && $realtimeToday > 0) {
                $data[] = ['date' => $todayDate, 'id_cluster' => $id_cluster, 'energy_production' => $realtimeToday];
            } elseif (array_key_exists('energy_production', $data)) {
                $data['energy_production'] = round(
                    (float) ($data['energy_production'] ?? 0) + $realtimeToday,
                    2
                );
            }
            // kalau return summaryEnergy adalah array of rows
            elseif (isset($data[0]) && is_array($data[0])) {
                foreach ($data as &$row) {
                    if (isset($row['energy_production'])) {
                        $row['energy_production'] = round(
                            (float) ($row['energy_production'] ?? 0) + $realtimeToday,
                            2
                        );
                        break;
                    }
                }
                unset($row);
            }
        }
    
        return $data;
    }
    
    
    // public function energyMonth($url, $month, $id_cluster)
    // {
    //     $year      = (int) substr($month, 0, 4);
    //     $monthNum  = (int) substr($month, 5, 2);
    
    //     $rows = $this->EnergyModel->summaryEnergy($url, $month);
    
    //     if (!is_array($rows)) {
    //         $rows = [];
    //     }
    
    //     $summaryTotal = 0.0;
    //     foreach ($rows as $row) {
    //         $summaryTotal += (float) ($row['energy_production'] ?? 0);
    //     }
    
    //     $realtimeToday = 0.0;
    
    //     $currentYear  = (int) date('Y');
    //     $currentMonth = (int) date('m');
    
    //     if ($year === $currentYear && $monthNum === $currentMonth) {
    //         $todayDate = date('Y-m-d');
    //         $realtimeToday = (float) $this->getRealtimeEnergyOneDay($url, $todayDate, $id_cluster);
    //     }
    
    //     return [
    //         'energy_production' => round($summaryTotal + $realtimeToday, 2)
    //     ];
    // }
    
    // public function energyYear($url, $year, $id_cluster)
    // {
    //     // if ($year < 2023) {
    //     //     // Jika tahun di bawah 2019
    //     //     $data = $this->EnergyModel->summaryEnergyYear($url, $year);
    //     // } else {
    //     //     // Jika tahun 2019 ke atas
    //     //     $data = $this->EnergyModel->realEnergyRealtime($url, $year, $id_cluster)->getResultArray();
    //     // }
        
        
    //     $data = $this->EnergyModel->summaryEnergyYear($url, $year);
    //     return $data;
    // }
    
    
    public function energyYear($url, $year, $id_cluster)
    {
        $data = $this->EnergyModel->summaryEnergyYear($url, $year, $id_cluster);
    
        if (!is_array($data)) {
            return [];
        }
    
        $currentYear  = (int) date('Y');
        $currentMonth = (int) date('m');
    
        // hanya tambahkan realtime kalau tahun yang dihitung = tahun sekarang
        if ((int) $year === $currentYear) {
            $todayDate = date('Y-m-d');
            $realtimeToday = (float) $this->getRealtimeEnergyOneDay($url, $todayDate, $id_cluster);
            $hasCurrentMonth = false;
    
            foreach ($data as &$row) {
                $rowMonth = isset($row['month']) ? (int) $row['month'] : 0;


                if ($rowMonth === $currentMonth) {
                    $hasCurrentMonth = true;
                    $row['energy_production'] = round(
                        (float) ($row['energy_production'] ?? 0) + $realtimeToday,
                        2
                    );
                    break;
                }
            }
            unset($row);
            if ($url === '3huKI9' && !$hasCurrentMonth && $realtimeToday > 0) {
                $data[] = ['month' => $currentMonth, 'energy_production' => $realtimeToday];
            }


        }
    
        return $data;
    }
    
    public function potentialsDays($url, $date)
    {
        $irradiance = $this->EnergyModel->cuacaToday($url, $date)->getResultArray();
        $total_perjam = getEnergy($irradiance);
        // var_dump($irradiance); die;
        return $total_perjam;
    }

    public function potentialsMonth($url, $month)
    {
        $irradiance = $this->EnergyModel->cuacaMonthoverview($url, $month)->getResultArray();
        $total_perjam = getEnergy($irradiance);
        // var_dump($irradiance); die;
        return $total_perjam;
    }

    public function potentialsYear($url, $year, $cluster = null)
    {
        $irradiance = $this->EnergyModel->cuacaYear($url, $year, $cluster)->getResultArray();
        $total_perjam = getEnergy($irradiance);

        $sumByMonthIrradiance = [];
        $start_date = '2025-07-25';

        foreach ($total_perjam as $item => $value) {
            
            // if ($url === 'RLbTfs') {
            //     $value = $value * 0.32;
                
            // }

            $month = date('m', strtotime($item));

            // === PERSIS CI3 ===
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
    
    
   public function getEnergyAchievement($url, $date)
    {
        $id_cluster = 'all';

        // ===== DATE NORMALIZATION =====
        if (preg_match('/^\d{4}$/', $date)) {
            // YEAR ONLY → pakai bulan sekarang
            $month = $date . '-' . date('m');
        } elseif (strtotime($date) !== false) {
            $month = date('Y-m', strtotime($date));
        } else {
            $month = date('Y-m');
        }

        // ===== GET PROJECTS =====
        $projectQuery = $this->db->table('tb_project')
            ->select('id_project, url_akses')
            ->where('is_sesna', 1);

        if ($url !== 'all') {
            $projectQuery->where('url_akses', $url);
        }

        $list_project = $projectQuery->get()->getResultArray();

        // ===== INIT TOTAL =====
        $total_e             = 0;
        $company_target_num  = 0;
        $pln_target_num      = 0;

        // ===== LOOP PROJECT =====
        foreach ($list_project as $lp) {

            // === TARGET ===
            $target = $this->TargetModel
                ->getMonthlyTarget($lp['url_akses'], $month)
                ->getRowArray();

            $company_target_num += (float) ($target['total_company'] ?? 0);
            $pln_target_num     += (float) ($target['total_pln'] ?? 0);

            // === ENERGY ===
            $energy = $this->energyMonth($lp['url_akses'], $month, $id_cluster);
           
            // foreach ($energy as $e) {
            //     $ex   = round($e['last_ex'], 2) - round($e['first_ex'], 2);
            //     $im   = round($e['last_im'], 2) - round($e['first_im'], 2);
            //     $real = ($ex - $im) * (float) $e['fkm_utama'];

            //     $total_e += round($real, 2);
            // }
            
               
            foreach ($energy as $e) {
                $total_e += (float) ($e['energy_production'] ?? 0);;
            }

            
        }
        
     
        // ===== PERCENTAGE BAR =====
        // $company_percent = $company_target_num > 0
        //     ? min(100, round(($total_e / $company_target_num) * 100, 1))
        //     : 0;

        // $pln_percent = $pln_target_num > 0
        //     ? min(100, round(($total_e / $pln_target_num) * 100, 1))
        //     : 0;

        $company_percent = $company_target_num > 0
            ? round(($total_e / $company_target_num) * 100, 1)
            : 0;
        
        $pln_percent = $pln_target_num > 0
            ? round(($total_e / $pln_target_num) * 100, 1)
            : 0;
        // ===== RETURN =====
        return [
            'total_e'              => rupiah2($total_e),

            'company_target'       => rupiah2($company_target_num),
            'company_percent'      => $company_percent,
            'company_remaining'    => max(0, round(100 - $company_percent, 1)),

            'pln_target'           => rupiah2($pln_target_num),
            'pln_percent'          => $pln_percent,
            'pln_remaining'        => max(0, round(100 - $pln_percent, 1)),
        ];
    }
    
    public function getEnergyAchievementByRange($url, string $start_month, string $end_month)
{
    $id_cluster = 'all';

    // =========================================
    // NORMALISASI RANGE
    // =========================================
    $start = \DateTime::createFromFormat('Y-m-d', $start_month . '-01');
    $end   = \DateTime::createFromFormat('Y-m-d', $end_month . '-01');

    if (!$start || !$end) {
        return [
            'total_e'           => rupiah2(0),
            'company_target'    => rupiah2(0),
            'company_percent'   => 0,
            'company_remaining' => 100,
            'pln_target'        => rupiah2(0),
            'pln_percent'       => 0,
            'pln_remaining'     => 100,
        ];
    }

    if ($start > $end) {
        [$start, $end] = [$end, $start];
        [$start_month, $end_month] = [$end_month, $start_month];
    }

    // build range bulan
    $monthsYM = [];
    $cur = clone $start;
    while ($cur <= $end) {
        $monthsYM[] = $cur->format('Y-m');
        $cur->modify('+1 month');
    }

    // max 12 bulan kalau mau konsisten
    if (count($monthsYM) > 12) {
        $monthsYM = array_slice($monthsYM, 0, 12);
    }

    // =========================================
    // GET PROJECTS
    // =========================================
    $projectQuery = $this->db->table('tb_project')
        ->select('id_project, url_akses')
        ->where('is_sesna', 1);

    if ($url !== 'all') {
        $projectQuery->where('url_akses', $url);
    }

    $list_project = $projectQuery->get()->getResultArray();

    // =========================================
    // INIT TOTAL
    // =========================================
    $total_e            = 0;
    $company_target_num = 0;
    $pln_target_num     = 0;

    // =========================================
    // LOOP PROJECT
    // =========================================
    foreach ($list_project as $lp) {
        foreach ($monthsYM as $month) {

            // === TARGET ===
            $target = $this->TargetModel
                ->getMonthlyTarget($lp['url_akses'], $month)
                ->getRowArray();

            $company_target_num += (float) ($target['total_company'] ?? 0);
            $pln_target_num     += (float) ($target['total_pln'] ?? 0);

            // === ENERGY ===
            $energy = $this->energyMonth($lp['url_akses'], $month, $id_cluster);

            // foreach ($energy as $e) {
            //     $ex   = round((float)$e['last_ex'], 2) - round((float)$e['first_ex'], 2);
            //     $im   = round((float)$e['last_im'], 2) - round((float)$e['first_im'], 2);
            //     $real = ($ex - $im) * (float) $e['fkm_utama'];

            //     $total_e += round($real, 2);
            // }
            foreach ($energy as $e) {
                $total_e += (float) ($e['energy_production'] ?? 0);;
            }
        }
    }

    // =========================================
    // PERCENTAGE BAR
    // =========================================
    // $company_percent = $company_target_num > 0
    //     ? min(100, round(($total_e / $company_target_num) * 100, 1))
    //     : 0;

    // $pln_percent = $pln_target_num > 0
    //     ? min(100, round(($total_e / $pln_target_num) * 100, 1))
    //     : 0;
    
    $company_percent = $company_target_num > 0
    ? round(($total_e / $company_target_num) * 100, 1)
    : 0;
    
    $pln_percent = $pln_target_num > 0
        ? round(($total_e / $pln_target_num) * 100, 1)
        : 0;

    // =========================================
    // RETURN
    // =========================================
    return [
        'total_e'           => rupiah2($total_e),

        'company_target'    => rupiah2($company_target_num),
        'company_percent'   => $company_percent,
        'company_remaining' => max(0, round(100 - $company_percent, 1)),

        'pln_target'        => rupiah2($pln_target_num),
        'pln_percent'       => $pln_percent,
        'pln_remaining'     => max(0, round(100 - $pln_percent, 1)),
    ];
}


    // public function getAccumulativeAchievement($url, $date)
    // {
    //     $id_cluster = 'all';

    //     $year = $date;
    //     if (preg_match('/^\d{4}$/', $date)) {
    //         $year = (int) $date;
    //     } elseif (strtotime($date) !== false) {
    //         $year = date('Y', strtotime($date));
    //     }

    //     $energy     = $this->energyYear($url, $year, $id_cluster);
    //     $target     = $this->TargetModel->getTotalTargetPerYear($url, $year)->getRowArray();


    //     $total_e = 0;

    //     $list_cluster = $this->ProjectModel->getClusterByProject($url)->getResultArray();
    //     foreach ($list_cluster as $lc2) {
    //         // var_dump($lc2['id_cluster']); die;
    //         $data2 = $this->energyYear($url, $year, $lc2['id_cluster']);
    //         // var_dump($data2);

    //         foreach ($data2 as $e) {
    //             $formattedDate = $e['month'];
    //             if ($formattedDate < 10) {
    //                 $month = '0' . $formattedDate;
    //             } else {
    //                 $month = $formattedDate;
    //             }


    //             $month_konverter =  date("$year-$month");

    //             $cek_offset =  energyOffsetMonth($month_konverter, $url, $lc2['id_cluster']);


    //             if ($cek_offset === false) {
    //                 $ex = round($e['last_ex'], 2) - round($e['first_ex'], 2);
    //                 $im = round($e['last_im'], 2) - round($e['first_im'], 2);
    //                 $real = ($ex - $im) * $e['fkm_utama'];
    //                 $real = round($real, 2);
    //                 $total_e += $real;
    //             } else {
    //                 // if energy meter change, check the offset
    //                 $real = $cek_offset['real'] * $e['fkm_utama'];
    //                 $total_e += $real;
    //             }
    //         }
    //     }

    //     // === TARGET ===
    //     $pln_target_num     = (float) ($target['total_pln'] ?? 0);
    //     $company_target_num = (float) ($target['total_company'] ?? 0);

    //     // === PERCENTAGE ===
    //     $achievement_percent = $company_target_num > 0
    //         ? round(($total_e / $company_target_num) * 100, 1)
    //         : 0;

    //     $remaining_percent = max(0, round(100 - $achievement_percent, 1));

    //     // === RETURN DATA ONLY ===
    //     return [
    //         'accumulative_total_e'             => rupiah2($total_e),
    //         'accumulative_company_target'      => rupiah2($company_target_num),
    //         'accumulative_pln_target'          => rupiah2($pln_target_num),
    //         'accumulative_achievement_percent' => $achievement_percent,
    //         'accumulative_remaining_percent'   => $remaining_percent,
    //     ];
    // }
    
    public function getAccumulativeAchievement($url, $date)
    {
        $id_cluster = 'all';

        // === YEAR NORMALIZATION ===
        if (preg_match('/^\d{4}$/', $date)) {
            $year = (int) $date;
        } elseif (strtotime($date) !== false) {
            $year = date('Y', strtotime($date));
        } else {
            $year = date('Y');
        }
    
        // === PROJECT LIST ===
        $projectQuery = $this->db->table('tb_project')
            ->select('id_project, url_akses')
            ->where('is_sesna', 1);

        if ($url !== 'all') {
            $projectQuery->where('url_akses', $url);
        }

        $projects = $projectQuery->get()->getResultArray();

        // === INIT TOTAL ===
        $total_e              = 0;
        $company_target_total = 0;
        $pln_target_total     = 0;

        // === LOOP PROJECT ===
        foreach ($projects as $project) {

            $project_url = $project['url_akses'];

            // === TARGET PER PROJECT ===
            $target = $this->TargetModel
                ->getTotalTargetPerYear($project_url, $year)
                ->getRowArray();

            $company_target_total += (float) ($target['total_company'] ?? 0);
            $pln_target_total     += (float) ($target['total_pln'] ?? 0);

            // === CLUSTER PER PROJECT ===
            $list_cluster = $this->ProjectModel
                ->getClusterByProject($project_url)
                ->getResultArray();

            foreach ($list_cluster as $cluster) {

                // $energy = $this->energyYear($project_url, $year, $cluster['id_cluster']);
                // $energy = $this->EnergyModel->getEnergyMonthlyList($project_url, $year, $cluster['id_cluster']);
                $energy =  $this->energyYear($project_url, $year, $cluster['id_cluster']);;

                foreach ($energy as $e) {

                    $month = str_pad($e['month'], 2, '0', STR_PAD_LEFT);
                    $month_converter = "$year-$month";

                    // $cek_offset = energyOffsetMonth(
                    //     $month_converter,
                    //     $project_url,
                    //     $cluster['id_cluster']
                    // );

                    // if ($cek_offset === false) {
                    //     $ex = round($e['last_ex'], 2) - round($e['first_ex'], 2);
                    //     $im = round($e['last_im'], 2) - round($e['first_im'], 2);
                    //     $real = ($ex - $im) * (float) $e['fkm_utama'];
                    // } else {
                    //     $real = $cek_offset['real'] * (float) $e['fkm_utama'];
                    // }
                    
                    $real = (float) ($e['energy_production'] ?? 0);


                    $total_e += round($real, 2);
                }
            }
        }

        // === PERCENTAGE ===
        $company_percent = $company_target_total > 0
            ? round(($total_e / $company_target_total) * 100, 1)
            : 0;

        $pln_percent = $pln_target_total > 0
            ? round(($total_e / $pln_target_total) * 100, 1)
            : 0;

        // === LIMIT ===
        $company_percent = min($company_percent, 100);
        $pln_percent     = min($pln_percent, 100);

        // === RETURN ===
        return [
            'accumulative_total_e'        => rupiah2($total_e),

            'accumulative_company_target' => rupiah2($company_target_total),
            'accumulative_company_percent' => $company_percent,
            'accumulative_company_remaining' => max(0, round(100 - $company_percent, 1)),

            'accumulative_pln_target'     => rupiah2($pln_target_total),
            'accumulative_pln_percent'    => $pln_percent,
            'accumulative_pln_remaining' => max(0, round(100 - $pln_percent, 1)),
        ];
    }


    
    
    // Get data chart
    
    // get data

    // chart energy tracker
    // public function getdatachartEnergyTracker($filter_by, $filter_value, $url_akses, $id_cluster = 'all')
    // {
    //     $isAllProject = ($url_akses === 'all');


    //     if ($filter_by === 'yearly') {

    //         // =============================
    //         // NORMALISASI TAHUN
    //         // =============================
    //         if (preg_match('/^\d{4}$/', $filter_value)) {
    //             $year = (int) $filter_value;
    //         } elseif (strtotime($filter_value) !== false) {
    //             $year = date('Y', strtotime($filter_value));
    //         } else {
    //             $year = date('Y');
    //         }
    //         // =============================
    //         // PROJECT LIST
    //         // =============================
    //         $projects = ($url_akses === 'all')
    //             ? $this->ProjectModel->getAllProject()->getResultArray()
    //             : [$this->ProjectModel->getProjectByUrl($url_akses)];


    //         // =============================
    //         // LABEL BULAN
    //         // =============================
           
    //         // $labels = range(1, $month_now);
            
           
    //             $labels = range(1, 12);
            


    //         // =============================
    //         // INIT DATASET
    //         // =============================
    //         $yieldData         = array_fill(0, count($labels), 0);
    //         $potentialsData    = array_fill(0, count($labels), 0);
    //         $companyTargetData = array_fill(0, count($labels), 0);

    //         // =============================
    //         // LOOP PROJECT
    //         // =============================
    //         foreach ($projects as $project) {

    //             $url = $project['url_akses'];
    //             $em  = (float) $project['efesiensi_modul'];
    //             $ma  = (float) $project['modul_area'];

    //             // =============================
    //             // ENERGY DELIVERED
    //             // =============================
    //             $list_cluster = $this->ProjectModel
    //                 ->getClusterByProject($url)
    //                 ->getResultArray();
                
    //             foreach ($list_cluster as $lc2) {

    //                 // loop bulan 1–12
    //                 foreach ($labels as $month) {
                
    //                     $monthStr = sprintf('%04d-%02d', $year, $month);
                
    //                     $dataMonth = $this->EnergyModel
    //                         ->realEnergyRealtimeThisMonth($url, $monthStr, $lc2['id_cluster'])
    //                         ->getResultArray();
                
    //                     foreach ($dataMonth as $e) {
    //                         $ex = round($e['last_ex'], 2) - round($e['first_ex'], 2);
    //                         $im = round($e['last_im'], 2) - round($e['first_im'], 2);
    //                         $real = round(($ex - $im) * $e['fkm_utama'], 2);
                
    //                         $index = array_search($month, $labels);
    //                         $yieldData[$index] += $real;
    //                     }
    //                 }
    //             }


    //             // =============================
    //             // ENERGY POTENTIAL
    //             // =============================
    //             $irradiance = $this->potentialsYear($url, $year);
    //             foreach ($irradiance as $m => $val) {
    //                 $index = array_search((int) $m, $labels);
    //                 if ($index !== false) {
    //                     $potentialsData[$index] += round(($ma * $em * $val) / 1000, 2);
    //                 }
    //             }

    //             // =============================
    //             // ENERGY TARGET
    //             // =============================
    //             $target = $this->EnergyModel->targetYear($url, $year);
    //             foreach ($target as $t) {
    //                 $index = array_search((int) $t['month'], $labels);
    //                 if ($index !== false) {
    //                     $companyTargetData[$index] += round($t['company_target'], 2);
    //                 }
    //             }
    //         }

    //         // =============================
    //         // LABEL TEXT
    //         // =============================
    //         $monthNames = [
    //             1  => 'Jan',
    //             2  => 'Feb',
    //             3  => 'Mar',
    //             4  => 'Apr',
    //             5  => 'Mei',
    //             6  => 'Jun',
    //             7  => 'Jul',
    //             8  => 'Aug',
    //             9  => 'Sep',
    //             10 => 'Oct',
    //             11 => 'Nov',
    //             12 => 'Dec',
    //         ];

    //         $labelText = array_map(fn($m) => $monthNames[$m], $labels);
            
    //         for ($i = 0; $i < 12; $i++) {
    //             $yieldData[$i]         = round((float)$yieldData[$i], 2);
    //             $potentialsData[$i]    = round((float)$potentialsData[$i], 2);
    //             $companyTargetData[$i] = round((float)$companyTargetData[$i], 2);
    //         }


    //         // =============================
    //         // RESPONSE
    //         // =============================
    //         return $this->response->setJSON([
    //             'labels'           => $labelText,
    //             'energy_delivered' => $yieldData,
    //             'energy_potential' => $potentialsData,
    //             'energy_target'    => $companyTargetData,
    //         ]);
    //     }


    //     return $this->response->setJSON([]);
    // }
    // public function getdatachartEnergyTracker($filter_by, $filter_value, $url_akses, $id_cluster = 'all')
    // {
    //     $isAllProject = ($url_akses === 'all');


    //     if ($filter_by === 'yearly') {

    //         // =============================
    //         // NORMALISASI TAHUN
    //         // =============================
    //         if (preg_match('/^\d{4}$/', $filter_value)) {
    //             $year = (int) $filter_value;
    //         } elseif (strtotime($filter_value) !== false) {
    //             $year = date('Y', strtotime($filter_value));
    //         } else {
    //             $year = date('Y');
    //         }
    //         // =============================
    //         // PROJECT LIST
    //         // =============================
    //         $projects = ($url_akses === 'all')
    //             ? $this->ProjectModel->getAllProject()->getResultArray()
    //             : [$this->ProjectModel->getProjectByUrl($url_akses)];


            
    //         $labels = range(1, 12);
            
    //         $yieldData         = array_fill(0, 12, 0);
    //         $potentialsData    = array_fill(0, 12, 0);
    //         $companyTargetData = array_fill(0, 12, 0);
            
    //         // =============================
    //         // LOOP PROJECT
    //         // =============================
    //         foreach ($projects as $project) {
            
    //             $url = $project['url_akses'];
    //             $em  = (float) $project['efesiensi_modul'];
    //             $ma  = (float) $project['modul_area'];
            
    //             // =============================
    //             // CLUSTER
    //             // =============================
    //             $clusters = $this->ProjectModel
    //                 ->getClusterByProject($url)
    //                 ->getResultArray();
            
    //             foreach ($clusters as $cluster) {
            
    //                 // 🔥 1 QUERY SETAHUN
    //                 $yearlyEnergy = $this->EnergyModel
    //                     ->realEnergyRealtimeYearly($url, $year, $cluster['id_cluster']);
            
    //                 foreach ($yearlyEnergy as $row) {
    //                     $idx = (int)$row['month'] - 1;
    //                     $yieldData[$idx] += (float)$row['energy'];
    //                 }
    //             }
            
    //             // =============================
    //             // ENERGY POTENTIAL
    //             // =============================
    //             $irradiance = $this->potentialsYear($url, $year);
    //             foreach ($irradiance as $m => $val) {
    //                 $idx = (int)$m - 1;
    //                 $potentialsData[$idx] += round(($ma * $em * $val) / 1000, 2);
    //             }
            
    //             // =============================
    //             // ENERGY TARGET
    //             // =============================
    //             $target = $this->EnergyModel->targetYear($url, $year);
    //             foreach ($target as $t) {
    //                 $idx = (int)$t['month'] - 1;
    //                 $companyTargetData[$idx] += round($t['company_target'], 2);
    //             }
    //         }


    //         // =============================
    //         // LABEL TEXT
    //         // =============================
    //         // $monthNames = [
    //         //     1  => 'Jan',
    //         //     2  => 'Feb',
    //         //     3  => 'Mar',
    //         //     4  => 'Apr',
    //         //     5  => 'Mei',
    //         //     6  => 'Jun',
    //         //     7  => 'Jul',
    //         //     8  => 'Aug',
    //         //     9  => 'Sep',
    //         //     10 => 'Oct',
    //         //     11 => 'Nov',
    //         //     12 => 'Dec',
    //         // ];

    //         // $labelText = array_map(fn($m) => $monthNames[$m], $labels);
            
    //         // for ($i = 0; $i < 12; $i++) {
    //         //     $yieldData[$i]         = round((float)$yieldData[$i], 2);
    //         //     $potentialsData[$i]    = round((float)$potentialsData[$i], 2);
    //         //     $companyTargetData[$i] = round((float)$companyTargetData[$i], 2);
    //         // }
            
    //         $monthNames = [
    //             1 => 'Jan',
    //             2 => 'Feb',
    //             3 => 'Mar',
    //             4 => 'Apr',
    //             5 => 'Mei',
    //             6 => 'Jun',
    //             7 => 'Jul',
    //             8 => 'Aug',
    //             9 => 'Sep',
    //             10 => 'Oct',
    //             11 => 'Nov',
    //             12 => 'Dec',
    //         ];

    //         // Label tetap 1 sampai 12 (Jan - Dec)
    //         $labelText = array_map(fn($m) => $monthNames[$m], $labels);

    //         // Ambil bulan sekarang (1-12) dan tahun sekarang
    //         $currentMonth = (int)date('n');
    //         $currentYear  = (int)date('Y');

    //         for ($i = 0; $i < 12; $i++) {
    //             $monthNum = $i + 1;

    //             // Jika tahun yang dipilih adalah tahun berjalan (2026) 
    //             // DAN bulan di loop lebih besar dari bulan sekarang (Maret - Desember)
    //             if ($year == $currentYear && $monthNum > $currentMonth) {
    //                 // Data dikosongkan agar grafik tidak muncul setelah bulan ini
    //                 // $yieldData[$i]         = 0;
    //                 // $potentialsData[$i]    = 0;
    //                 // $companyTargetData[$i] = 0;
    //                 $yieldData[$i]         = null;
    //                 $potentialsData[$i]    = null;
    //                 $companyTargetData[$i] = null;
    //             } else {
    //                 // Data tetap ditampilkan seperti biasa
    //                 $yieldData[$i]         = round((float)$yieldData[$i], 2);
    //                 $potentialsData[$i]    = round((float)$potentialsData[$i], 2);
    //                 $companyTargetData[$i] = round((float)$companyTargetData[$i], 2);
    //             }
    //         }



    //         // =============================
    //         // RESPONSE
    //         // =============================
    //         return $this->response->setJSON([
    //             'labels'           => $labelText,
    //             'energy_delivered' => $yieldData,
    //             'energy_potential' => $potentialsData,
    //             'energy_target'    => $companyTargetData,
    //         ]);
    //     }


    //     return $this->response->setJSON([]);
    // }
    public function getdatachartEnergyTracker($filter_by, $filter_value, $url_akses, $id_cluster = 'all')
    {
        $start_month = $this->request->getGet('start_month');
        $end_month   = $this->request->getGet('end_month');
        $useRange    = (!empty($start_month) && !empty($end_month));
    
        // =========================
        // CACHE
        // =========================
        $cacheKey = 'energy_tracker_' . md5(json_encode([
            'filter_by'    => $filter_by,
            'filter_value' => $filter_value,
            'url_akses'    => $url_akses,
            'id_cluster'   => $id_cluster,
            'start_month'  => $start_month,
            'end_month'    => $end_month,
        ]));
    
        $cache = cache();
        $cached = $cache->get($cacheKey);
        if ($cached !== null) {
            return $this->response->setJSON($cached);
        }
    
        $buildMonthRange = function (string $startYM, string $endYM): array {
            $start = \DateTime::createFromFormat('Y-m-d', $startYM . '-01');
            $end   = \DateTime::createFromFormat('Y-m-d', $endYM . '-01');
            if (!$start || !$end) return [];
    
            if ($start > $end) {
                $tmp = $start;
                $start = $end;
                $end = $tmp;
            }
    
            $out = [];
            $cur = clone $start;
            while ($cur <= $end) {
                $out[] = $cur->format('Y-m');
                $cur->modify('+1 month');
            }
            return $out;
        };
    
        $mapShort = [
            '01' => 'Jan', '02' => 'Feb', '03' => 'Mar', '04' => 'Apr',
            '05' => 'May', '06' => 'Jun', '07' => 'Jul', '08' => 'Aug',
            '09' => 'Sep', '10' => 'Oct', '11' => 'Nov', '12' => 'Dec'
        ];
    
        $projects = ($url_akses === 'all')
            ? $this->ProjectModel->getAllProject()->getResultArray()
            : [$this->ProjectModel->getProjectByUrl($url_akses)];
    
        if (!$projects) {
            return $this->response->setJSON([]);
        }
    
        // =========================
        // HELPER DELIVERED
        // =========================
        $getDeliveredMonthTotal = function (string $url, string $ym, $selectedCluster = 'all'): float {
            // $rows = $this->EnergyModel
            //     ->realEnergyRealtimeThisMonth($url, $ym, $selectedCluster)
            //     ->getResultArray();
            $rows = $this->EnergyModel->summaryEnergy($url, $ym, $selectedCluster);
    
            if (!$rows) {
                return 0;
            }
    
            $total = 0;
            foreach ($rows as $e) {
                // $ex  = round((float)($e['last_ex'] ?? 0), 2) - round((float)($e['first_ex'] ?? 0), 2);
                // $im  = round((float)($e['last_im'] ?? 0), 2) - round((float)($e['first_im'] ?? 0), 2);
                // $fkm = (float)($e['fkm_utama'] ?? 1);
    
                // $total += round(($ex - $im) * $fkm, 2);
                $total += (float) ($e['energy_production'] ?? 0);

            }
    
            return round($total, 2);
        };
        
        
    
        if ($useRange) {
            $monthsYM = $buildMonthRange($start_month, $end_month);
            if (empty($monthsYM)) {
                return $this->response->setJSON([]);
            }
    
            if (count($monthsYM) > 12) {
                $monthsYM = array_slice($monthsYM, 0, 12);
            }
    
            $labels = array_map(fn($ym) => $mapShort[substr($ym, 5, 2)] ?? substr($ym, 5, 2), $monthsYM);
    
            $year_left  = substr($monthsYM[0], 0, 4);
            $lastYm     = $monthsYM[count($monthsYM) - 1];
            $year_right = substr($lastYm, 0, 4);
    
            $yieldData         = array_fill(0, count($monthsYM), 0);
            $potentialsData    = array_fill(0, count($monthsYM), 0);
            $companyTargetData = array_fill(0, count($monthsYM), 0);
    
            foreach ($projects as $project) {
                if (empty($project['url_akses'])) {
                    continue;
                }
    
                $url = $project['url_akses'];
    
                $clusters = $this->ProjectModel->getClusterByProject($url)->getResultArray();
                if (!$clusters) {
                    $clusters = [];
                }
    
                $irrCache              = [];
                $moduleEfficiencyCache = [];
                $targetIndexedCache    = [];
    
                foreach ($monthsYM as $i => $ym) {
                    $year  = (int)substr($ym, 0, 4);
                    $month = (int)substr($ym, 5, 2);
    
                    // =========================
                    // ENERGY DELIVERED
                    // cukup 1 query per project per month
                    // =========================
                    $yieldData[$i] += $getDeliveredMonthTotal($url, $ym, $id_cluster);
    
                    // =========================
                    // ENERGY POTENTIAL
                    // =========================
                    if (!isset($irrCache[$year])) {
                        $irrCache[$year] = $this->potentialsYear($url, $year);
                        if (!is_array($irrCache[$year])) {
                            $irrCache[$year] = [];
                        }
                    }
    
                    if (!isset($moduleEfficiencyCache[$year])) {
                        $moduleEfficiencyCache[$year] = $this->ProjectModel
                            ->getModuleEfficiencyByProjectYear($url, $year);
                    }
    
                    if (isset($irrCache[$year][$month])) {
                        foreach ($clusters as $lc2) {
                            if ($id_cluster !== 'all' && (string)$lc2['id_cluster'] !== (string)$id_cluster) {
                                continue;
                            }
    
                            $ma = (float)($lc2['modul_area'] ?? 0);
    
                            $moduleEfficiency = is_numeric($moduleEfficiencyCache[$year])
                                ? (float)$moduleEfficiencyCache[$year]
                                : (float)($lc2['efesiensi_modul'] ?? 0);
    
                            $potentialsData[$i] += round(
                                ($ma * $moduleEfficiency * (float)$irrCache[$year][$month]) / 1000,
                                2
                            );
                        }
                    }
    
                    // =========================
                    // ENERGY TARGET
                    // =========================
                    if (!isset($targetIndexedCache[$year])) {
                        $targetRows = $this->EnergyModel->targetYear($url, $year);
                        if (!is_array($targetRows)) {
                            $targetRows = [];
                        }
    
                        $targetIndexedCache[$year] = [];
                        foreach ($targetRows as $t) {
                            $m = (int)($t['month'] ?? 0);
                            if (!isset($targetIndexedCache[$year][$m])) {
                                $targetIndexedCache[$year][$m] = 0;
                            }
                            $targetIndexedCache[$year][$m] += round((float)($t['company_target'] ?? 0), 2);
                        }
                    }
    
                    $companyTargetData[$i] += (float)($targetIndexedCache[$year][$month] ?? 0);
                }
            }
    
            $currentYM = date('Y-m');
            foreach ($monthsYM as $i => $ym) {
                if ($ym > $currentYM) {
                    $yieldData[$i]         = null;
                    $potentialsData[$i]    = null;
                    $companyTargetData[$i] = null;
                } else {
                    $yieldData[$i]         = round((float)$yieldData[$i], 2);
                    $potentialsData[$i]    = round((float)$potentialsData[$i], 2);
                    $companyTargetData[$i] = round((float)$companyTargetData[$i], 2);
                }
            }
    
            $result = [
                'labels'           => $labels,
                'energy_delivered' => $yieldData,
                'energy_potential' => $potentialsData,
                'energy_target'    => $companyTargetData,
                'year_left'        => $year_left,
                'year_right'       => $year_right
            ];
    
            $cache->save($cacheKey, $result, 300); // 5 menit
            return $this->response->setJSON($result);
        }
    
        if ($filter_by === 'yearly') {
            if (preg_match('/^\d{4}$/', $filter_value)) {
                $year = (int)$filter_value;
            } elseif (strtotime($filter_value) !== false) {
                $year = (int)date('Y', strtotime($filter_value));
            } else {
                $year = (int)date('Y');
            }
    
            $labels = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    
            $yieldData         = array_fill(0, 12, 0);
            $potentialsData    = array_fill(0, 12, 0);
            $companyTargetData = array_fill(0, 12, 0);
    
            foreach ($projects as $project) {
                if (empty($project['url_akses'])) {
                    continue;
                }
    
                $url = $project['url_akses'];
    
                $clusters = $this->ProjectModel->getClusterByProject($url)->getResultArray();
                if (!$clusters) {
                    $clusters = [];
                }
    
                $irradiance = $this->potentialsYear($url, $year);
                if (!is_array($irradiance)) {
                    $irradiance = [];
                }
    
                $targetRows = $this->EnergyModel->targetYear($url, $year);
                if (!is_array($targetRows)) {
                    $targetRows = [];
                }
    
                $targetIndexed = [];
                foreach ($targetRows as $t) {
                    $m = (int)($t['month'] ?? 0);
                    if (!isset($targetIndexed[$m])) {
                        $targetIndexed[$m] = 0;
                    }
                    $targetIndexed[$m] += round((float)($t['company_target'] ?? 0), 2);
                }
    
                $moduleEfficiencyFromTable = $this->ProjectModel
                    ->getModuleEfficiencyByProjectYear($url, $year);
    
                // =========================
                // ENERGY DELIVERED
                // cukup 12 query per project
                // =========================
                for ($month = 1; $month <= 12; $month++) {
                    $monthStr = sprintf('%04d-%02d', $year, $month);
                    $yieldData[$month - 1] += $getDeliveredMonthTotal($url, $monthStr, $id_cluster);
                }
    
                // =========================
                // ENERGY POTENTIAL
                // =========================
                foreach ($clusters as $lc2) {
                    if ($id_cluster !== 'all' && (string)$lc2['id_cluster'] !== (string)$id_cluster) {
                        continue;
                    }
    
                    $ma = (float)($lc2['modul_area'] ?? 0);
    
                    $moduleEfficiency = is_numeric($moduleEfficiencyFromTable)
                        ? (float)$moduleEfficiencyFromTable
                        : (float)($lc2['efesiensi_modul'] ?? 0);
    
                    foreach ($irradiance as $m => $val) {
                        $idx = ((int)$m) - 1;
                        if ($idx >= 0 && $idx < 12) {
                            $potentialsData[$idx] += round(
                                ($ma * $moduleEfficiency * (float)$val) / 1000,
                                2
                            );
                        }
                    }
                }
    
                // =========================
                // ENERGY TARGET
                // =========================
                for ($month = 1; $month <= 12; $month++) {
                    $companyTargetData[$month - 1] += (float)($targetIndexed[$month] ?? 0);
                }
            }
    
            $currentYear  = (int)date('Y');
            $currentMonth = (int)date('n');
            $limitMonth   = ($year === $currentYear) ? $currentMonth : 12;
    
            for ($i = 0; $i < 12; $i++) {
                $monthNum = $i + 1;
                if ($monthNum > $limitMonth) {
                    $yieldData[$i]         = null;
                    $potentialsData[$i]    = null;
                    $companyTargetData[$i] = null;
                } else {
                    $yieldData[$i]         = round((float)$yieldData[$i], 2);
                    $potentialsData[$i]    = round((float)$potentialsData[$i], 2);
                    $companyTargetData[$i] = round((float)$companyTargetData[$i], 2);
                }
            }
    
            $result = [
                'labels'           => $labels,
                'energy_delivered' => $yieldData,
                'energy_potential' => $potentialsData,
                'energy_target'    => $companyTargetData
            ];
    
            $cache->save($cacheKey, $result, 300); // 5 menit
            return $this->response->setJSON($result);
        }
    
        return $this->response->setJSON([]);
    }
    
    
//     public function prYearlyOverview($year, $id_project)
//     {
//     $start_month = $this->request->getGet('start_month'); // YYYY-MM
//     $end_month   = $this->request->getGet('end_month');   // YYYY-MM
//     $useRange    = (!empty($start_month) && !empty($end_month));

//     // ================= PROJECT =================
//     $projectQuery = $this->db->table('tb_project')
//         ->select('id_project, nama_project, url_akses, initial')
//         ->where('is_sesna', 1)
//         ->orderBy('cod', 'ASC');

//     if ($id_project !== 'all') {
//         $projectQuery->where('id_project', $id_project);
//     }

//     $list_project = $projectQuery->get()->getResultArray();

//     if (!$list_project) {
//         return $this->response->setJSON([
//             'status'  => false,
//             'message' => 'Project tidak ditemukan',
//             'data'    => null
//         ]);
//     }

//     // helper build range bulan (inklusif)
//     $buildMonthRange = function(string $startYM, string $endYM): array {
//         $start = \DateTime::createFromFormat('Y-m-d', $startYM . '-01');
//         $end   = \DateTime::createFromFormat('Y-m-d', $endYM . '-01');
//         if (!$start || !$end) return [];

//         // pastikan start <= end
//         if ($start > $end) { $tmp = $start; $start = $end; $end = $tmp; }

//         $out = [];
//         $cur = clone $start;
//         while ($cur <= $end) {
//             $out[] = $cur->format('Y-m'); // YYYY-MM
//             $cur->modify('+1 month');
//         }
//         return $out;
//     };

//     $mapShort = [
//         '01'=>'Jan','02'=>'Feb','03'=>'Mar','04'=>'Apr','05'=>'Mei','06'=>'Jun',
//         '07'=>'Jul','08'=>'Aug','09'=>'Sep','10'=>'Oct','11'=>'Nov','12'=>'Dec'
//     ];

//     /* =========================================================
//       MODE 1: RANGE (start_month & end_month)
//       monthly key => "YYYY-MM"
//       ========================================================= */
//     if ($useRange) {
//         $monthsYM = $buildMonthRange($start_month, $end_month);

//         if (empty($monthsYM)) {
//             return $this->response->setJSON([
//                 'status'  => false,
//                 'message' => 'Range bulan tidak valid',
//                 'data'    => null
//             ]);
//         }

//         // enforce max 12 bulan
//         if (count($monthsYM) > 12) {
//             $monthsYM = array_slice($monthsYM, 0, 12);
//         }

//         $labels     = array_map(fn($ym) => $mapShort[substr($ym, 5, 2)], $monthsYM);
//         $year_left  = substr($monthsYM[0], 0, 4);
//         $year_right = substr(end($monthsYM), 0, 4);

//         // kumpulkan tahun unik biar cache efisien
//         $yearsNeeded = array_values(array_unique(array_map(fn($ym) => (int)substr($ym, 0, 4), $monthsYM)));

//         $result = [];

//         foreach ($list_project as $lp) {

//             // init slot sesuai range
//             $monthly = [];
//             foreach ($monthsYM as $ym) {
//                 $monthly[$ym] = [
//                     'delivered' => 0.0,
//                     'ep'        => 0.0,
//                     'pr'        => 0.0
//                 ];
//             }

//             $clusters = $this->db->table('tb_cluster_monitoring')
//                 ->where('kode_project', $lp['url_akses'])
//                 ->get()
//                 ->getResultArray();

//             // cache irr per year (karena potentialsYear tidak pakai cluster)
//             $irrCache = []; // [year => [monthInt => irr]]

//             foreach ($clusters as $lc) {
//                 $id_cluster = $lc['id_cluster'];
//                 // $em = (float)$lc['efesiensi_modul'];
//                 $ma = (float)$lc['modul_area'];

//                 // cache energy per year per cluster
//                 $energyCache = []; // [year => rows energyYear]
//                 $moduleEfficiencyCache = [];


//                 foreach ($yearsNeeded as $yy) {
//                     if (!isset($moduleEfficiencyCache[$yy])) {
//                          $moduleEfficiencyFromTable = $this->ProjectModel->getModuleEfficiencyByProjectYear($lp['url_akses'], $yy);
//                          $moduleEfficiencyCache[$yy] = is_numeric($moduleEfficiencyFromTable) ? (float) $moduleEfficiencyFromTable : (float) ($lc['efesiensi_modul'] ?? 0);
//                     }

//                     // ===== ENERGY YEAR (per cluster+year) =====
//                     if (!isset($energyCache[$yy])) {
//                         $energyCache[$yy] = $this->energyYear($lp['url_akses'], $yy, $id_cluster);
//                     }

//                     foreach ($energyCache[$yy] as $e) {
//                         $mInt  = (int)$e['month'];
//                         $mm    = str_pad($mInt, 2, '0', STR_PAD_LEFT);
//                         $slot  = $yy . '-' . $mm; // YYYY-MM

//                         // skip kalau slot tidak termasuk range
//                         if (!isset($monthly[$slot])) continue;

//                         $month_date = "$yy-$mm";

//                         $cek_offset = energyOffsetMonth(
//                             $month_date,
//                             $lp['url_akses'],
//                             $id_cluster
//                         );

//                         if ($cek_offset === false) {
//                             $ex   = round($e['last_ex'], 2) - round($e['first_ex'], 2);
//                             $im   = round($e['last_im'], 2) - round($e['first_im'], 2);
//                             $real = ($ex - $im) * $e['fkm_utama'];
//                         } else {
//                             $real = $cek_offset['real'] * $e['fkm_utama'];
//                         }

//                         $monthly[$slot]['delivered'] += round($real, 2);
//                     }

//                     // ===== POTENTIAL YEAR (per year, shared for all clusters) =====
//                     if (!isset($irrCache[$yy])) {
//                         $irrCache[$yy] = $this->potentialsYear($lp['url_akses'], $yy); // [1..12 => irr]
//                         if (!is_array($irrCache[$yy])) $irrCache[$yy] = [];
//                     }

//                     foreach ($irrCache[$yy] as $m => $irr) {
//                         $mm   = str_pad((int)$m, 2, '0', STR_PAD_LEFT);
//                         $slot = $yy . '-' . $mm;

//                         if (!isset($monthly[$slot])) continue;
//                         $em = $moduleEfficiencyCache[$yy];

//                         $ep = ($ma * $em * (float)$irr) / 1000;
//                         $monthly[$slot]['ep'] += round($ep, 2);
//                     }
//                 }
//             }

//             // ===== HITUNG PR PER SLOT =====
//             foreach ($monthly as $slot => $v) {
//                 $pr = ($v['ep'] > 0)
//         ? round(($v['delivered'] / $v['ep']) * 100, 2)
//         : 0;

//     if ($pr > 100 || $pr < 0) {
//         $pr = 0;
//     }

//     $monthly[$slot]['pr'] = $pr;
//                 unset($monthly[$slot]['delivered'], $monthly[$slot]['ep']);
//             }

//             $result[] = [
//                 'project' => $lp['initial'],
//                 'monthly' => $monthly
//             ];
//         }

//         return $this->response->setJSON([
//             'status'     => true,
//             'months'     => $monthsYM,     // penting buat urutan slot di JS
//             'labels'     => $labels,       // label bulan pendek
//             'year_left'  => $year_left,
//             'year_right' => $year_right,
//             'data'       => $result
//         ]);
//     }

//     /* =========================================================
//       MODE 2: DEFAULT (1 tahun, key "01".."12") — TETAP BEHAVIOR LAMA
//       ========================================================= */
//     $year = preg_match('/^\d{4}$/', $year)
//         ? (int)$year
//         : (int)date('Y', strtotime($year));

//     $result = [];

//     foreach ($list_project as $lp) {

//         $monthly = [];

//         // init bulan 01–12
//         for ($m = 1; $m <= 12; $m++) {
//             $key = str_pad($m, 2, '0', STR_PAD_LEFT);
//             $monthly[$key] = [
//                 'delivered' => 0,
//                 'ep'        => 0,
//                 'pr'        => 0
//             ];
//         }

//         $clusters = $this->db->table('tb_cluster_monitoring')
//             ->where('kode_project', $lp['url_akses'])
//             ->get()
//             ->getResultArray();

//         // cache irr sekali per project (biar gak dipanggil per cluster)
//         $irr_monthly = $this->potentialsYear($lp['url_akses'], $year);
//         if (!is_array($irr_monthly)) $irr_monthly = [];

//         foreach ($clusters as $lc) {

//             $id_cluster = $lc['id_cluster'];
//             // $em = (float)$lc['efesiensi_modul'];
//             $moduleEfficiencyFromTable = $this->ProjectModel->getModuleEfficiencyByProjectYear($lp['url_akses'], $year);
//             $em = is_numeric($moduleEfficiencyFromTable) ? (float) $moduleEfficiencyFromTable : (float) ($lc['efesiensi_modul'] ?? 0);
//             $ma = (float)$lc['modul_area'];

//             // ===== ENERGY PER BULAN =====
//             $energy_year = $this->energyYear($lp['url_akses'], $year, $id_cluster);

//             foreach ($energy_year as $e) {

//                 $month = str_pad($e['month'], 2, '0', STR_PAD_LEFT);
//                 $month_date = "$year-$month";

//                 $cek_offset = energyOffsetMonth(
//                     $month_date,
//                     $lp['url_akses'],
//                     $id_cluster
//                 );

//                 if ($cek_offset === false) {
//                     $ex = round($e['last_ex'], 2) - round($e['first_ex'], 2);
//                     $im = round($e['last_im'], 2) - round($e['first_im'], 2);
//                     $real = ($ex - $im) * $e['fkm_utama'];
//                 } else {
//                     $real = $cek_offset['real'] * $e['fkm_utama'];
//                 }

//                 $monthly[$month]['delivered'] += round($real, 2);
//             }

//             // ===== POTENTIAL PER BULAN =====
//             foreach ($irr_monthly as $m => $irr) {
//                 $month = str_pad((int)$m, 2, '0', STR_PAD_LEFT);
//                 $ep = ($ma * $em * (float)$irr) / 1000;
//                 $monthly[$month]['ep'] += round($ep, 2);
//             }
//         }

//         // ===== HITUNG PR PER BULAN =====
//         foreach ($monthly as $m => $v) {
//             $pr = ($v['ep'] > 0)
//         ? round(($v['delivered'] / $v['ep']) * 100, 2)
//         : 0;

//     if ($pr > 100 || $pr < 0) {
//         $pr = 0;
//     }

//     $monthly[$m]['pr'] = $pr;

//             unset($monthly[$m]['delivered'], $monthly[$m]['ep']);
//         }

//         $result[] = [
//             'project' => $lp['initial'],
//             'monthly' => $monthly
//         ];
//     }

//     return $this->response->setJSON([
//         'status' => true,
//         'year'   => $year,
//         'data'   => $result
//     ]);
// }


public function prYearlyOverview($year, $id_project)
{
    $start_month = $this->request->getGet('start_month'); // YYYY-MM
    $end_month   = $this->request->getGet('end_month');   // YYYY-MM
    $showEnergy  = $this->request->getGet('show_energy') == '1';
    $useRange    = (!empty($start_month) && !empty($end_month));

    // ================= PROJECT =================
    $projectQuery = $this->db->table('tb_project')
        ->select('id_project, nama_project, url_akses, initial')
        ->where('is_sesna', 1)
        ->orderBy('cod', 'ASC');

    if ($id_project !== 'all') {
        $projectQuery->where('id_project', $id_project);
    }

    $list_project = $projectQuery->get()->getResultArray();

    if (!$list_project) {
        return $this->response->setJSON([
            'status'  => false,
            'message' => 'Project tidak ditemukan',
            'data'    => null
        ]);
    }

    // helper build range bulan (inklusif)
    $buildMonthRange = function (string $startYM, string $endYM): array {
        $start = \DateTime::createFromFormat('Y-m-d', $startYM . '-01');
        $end   = \DateTime::createFromFormat('Y-m-d', $endYM . '-01');
        if (!$start || !$end) return [];

        if ($start > $end) {
            $tmp = $start;
            $start = $end;
            $end = $tmp;
        }

        $out = [];
        $cur = clone $start;
        while ($cur <= $end) {
            $out[] = $cur->format('Y-m');
            $cur->modify('+1 month');
        }
        return $out;
    };

    $mapShort = [
        '01' => 'Jan',
        '02' => 'Feb',
        '03' => 'Mar',
        '04' => 'Apr',
        '05' => 'May',
        '06' => 'Jun',
        '07' => 'Jul',
        '08' => 'Aug',
        '09' => 'Sep',
        '10' => 'Oct',
        '11' => 'Nov',
        '12' => 'Dec'
    ];

    /* =========================================================
       MODE 1: RANGE (start_month & end_month)
       monthly key => "YYYY-MM"
       ========================================================= */
    if ($useRange) {
        $monthsYM = $buildMonthRange($start_month, $end_month);

        if (empty($monthsYM)) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Range bulan tidak valid',
                'data'    => null
            ]);
        }

        if (count($monthsYM) > 12) {
            $monthsYM = array_slice($monthsYM, 0, 12);
        }

        $labels     = array_map(fn($ym) => $mapShort[substr($ym, 5, 2)], $monthsYM);
        $year_left  = substr($monthsYM[0], 0, 4);
        $year_right = substr(end($monthsYM), 0, 4);

        $yearsNeeded = array_values(array_unique(array_map(fn($ym) => (int) substr($ym, 0, 4), $monthsYM)));

        $result = [];

        foreach ($list_project as $lp) {
            $isVolex = $lp['url_akses'] === '3huKI9';
            $clusterPr = [];

            // init slot sesuai range
            $monthly = [];
            foreach ($monthsYM as $ym) {
                $monthly[$ym] = [
                    'delivered' => 0.0,
                    'ep'        => 0.0,
                    'pr'        => 0.0
                ];
            }

            $clusters = $this->db->table('tb_cluster_monitoring')
                ->where('kode_project', $lp['url_akses'])
                ->get()
                ->getResultArray();

            // cache irr per year
            $irrCache = [];

            foreach ($clusters as $lc) {
                $id_cluster = $lc['id_cluster'];
                $ma = (float) $lc['modul_area'];
                if ($isVolex) {
                    $before = $monthly;
                    $irrCache = [];
                }
                // cache energy per year per cluster
                $energyCache = [];

                // cache efficiency per slot YYYY-MM
                $moduleEfficiencyCache = [];

                foreach ($yearsNeeded as $yy) {

                    // ===== ENERGY YEAR (per cluster+year) =====
                    if (!isset($energyCache[$yy])) {
                        $energyCache[$yy] = $this->energyYear($lp['url_akses'], $yy, $id_cluster);
                    }

                    foreach ($energyCache[$yy] as $e) {
                        $mInt  = (int) $e['month'];
                        $mm    = str_pad($mInt, 2, '0', STR_PAD_LEFT);
                        $slot  = $yy . '-' . $mm;

                        if (!isset($monthly[$slot])) continue;

                        $month_date = "$yy-$mm";

                        $cek_offset = energyOffsetMonth(
                            $month_date,
                            $lp['url_akses'],
                            $id_cluster
                        );

                        // if ($cek_offset === false) {
                        //     $ex   = round($e['last_ex'], 2) - round($e['first_ex'], 2);
                        //     $im   = round($e['last_im'], 2) - round($e['first_im'], 2);
                        //     $real = ($ex - $im) * $e['fkm_utama'];
                        // } else {
                        //     $real = $cek_offset['real'] * $e['fkm_utama'];
                        // }
                        
                            $real = (float) ($e['energy_production'] ?? 0);

                        $monthly[$slot]['delivered'] += round($real, 2);
                    }

                    // ===== POTENTIAL YEAR =====
                    if (!isset($irrCache[$yy])) {
                        $irrCache[$yy] = $this->potentialsYear($lp['url_akses'], $yy, $id_cluster);
                        if (!is_array($irrCache[$yy])) $irrCache[$yy] = [];
                    }

                    foreach ($irrCache[$yy] as $m => $irr) {
                        $mm   = str_pad((int) $m, 2, '0', STR_PAD_LEFT);
                        $slot = $yy . '-' . $mm;

                        if (!isset($monthly[$slot])) continue;

                        if (!isset($moduleEfficiencyCache[$slot])) {
                            $moduleEfficiencyFromTable = $this->ProjectModel->getModuleEfficiencyByProjectYear(
                                $lp['url_akses'],
                                $slot
                            );

                            $moduleEfficiencyCache[$slot] = is_numeric($moduleEfficiencyFromTable)
                                ? (float) $moduleEfficiencyFromTable
                                : (float) ($lc['efesiensi_modul'] ?? 0);
                        }

                        $em = $moduleEfficiencyCache[$slot];

                        $ep = ($ma * $em * (float) $irr) / 1000;
                        $monthly[$slot]['ep'] += round($ep, 2);
                    }
                }
                if ($isVolex) {
                    $this->collectVolexPr($clusterPr, $before, $monthly);
                }
            }

            // ===== HITUNG PR PER SLOT =====
            foreach ($monthly as $slot => $v) {
                if ($lp['url_akses'] === 'b7ZRTA') {
                    $pr = $this->getMonthlyPrForB7ZRTA($lp['url_akses'], $slot);
                } else {
                    $pr = ($v['ep'] > 0)
                        ? round(($v['delivered'] / $v['ep']) * 100, 2)
                        : 0;

                    if ($pr > 100 || $pr < 0) {
                        $pr = 0;
                    }
                }

                $monthly[$slot]['pr'] = $pr;
                if (!empty($clusterPr[$slot])) {
                    $monthly[$slot]['pr'] = round(array_sum($clusterPr[$slot]) / count($clusterPr[$slot]), 2);
                }

                if ($showEnergy) {
                    $monthly[$slot]['energy_delivered'] = round($monthly[$slot]['delivered'], 2);
                    $monthly[$slot]['energy_potential'] = round($monthly[$slot]['ep'], 2);
                }

                unset($monthly[$slot]['delivered'], $monthly[$slot]['ep']);
            }

            $result[] = [
                'project' => $lp['initial'],
                'monthly' => $monthly
            ];
        }

        return $this->response->setJSON([
            'status'     => true,
            'months'     => $monthsYM,
            'labels'     => $labels,
            'year_left'  => $year_left,
            'year_right' => $year_right,
            'data'       => $result
        ]);
    }

    /* =========================================================
       MODE 2: DEFAULT (1 tahun, key "01".."12")
       chart tetap bulanan, jadi fiscal juga harus per bulan
       ========================================================= */
    $year = preg_match('/^\d{4}$/', $year)
        ? (int) $year
        : (int) date('Y', strtotime($year));

    $result = [];

    foreach ($list_project as $lp) {
        $isVolex = $lp['url_akses'] === '3huKI9';
        $clusterPr = [];

        $monthly = [];

        // init bulan 01–12
        for ($m = 1; $m <= 12; $m++) {
            $key = str_pad($m, 2, '0', STR_PAD_LEFT);
            $monthly[$key] = [
                'delivered' => 0,
                'ep'        => 0,
                'pr'        => 0
            ];
        }

        $clusters = $this->db->table('tb_cluster_monitoring')
            ->where('kode_project', $lp['url_akses'])
            ->get()
            ->getResultArray();

        // cache irr sekali per project
        $irr_monthly = $isVolex ? [] : $this->potentialsYear($lp['url_akses'], $year);
        if (!is_array($irr_monthly)) $irr_monthly = [];

        foreach ($clusters as $lc) {

            $id_cluster = $lc['id_cluster'];
            $ma = (float) $lc['modul_area'];
            if ($isVolex) {
                $before = $monthly;
                $irr_monthly = $this->potentialsYear($lp['url_akses'], $year, $id_cluster);
            }
            // cache efficiency per month 01..12
            $moduleEfficiencyCache = [];

            // ===== ENERGY PER BULAN =====
            $energy_year = $this->energyYear($lp['url_akses'], $year, $id_cluster);

            foreach ($energy_year as $e) {

                $month = str_pad($e['month'], 2, '0', STR_PAD_LEFT);
                $month_date = "$year-$month";

                $cek_offset = energyOffsetMonth(
                    $month_date,
                    $lp['url_akses'],
                    $id_cluster
                );

                // if ($cek_offset === false) {
                //     $ex = round($e['last_ex'], 2) - round($e['first_ex'], 2);
                //     $im = round($e['last_im'], 2) - round($e['first_im'], 2);
                //     $real = ($ex - $im) * $e['fkm_utama'];
                // } else {
                //     $real = $cek_offset['real'] * $e['fkm_utama'];
                // }
                
                $real = (float) ($e['energy_production'] ?? 0);

                $monthly[$month]['delivered'] += round($real, 2);
            }

            // ===== POTENTIAL PER BULAN =====
            foreach ($irr_monthly as $m => $irr) {
                $month = str_pad((int) $m, 2, '0', STR_PAD_LEFT);
                $month_date = $year . '-' . $month;

                if (!isset($moduleEfficiencyCache[$month])) {
                    $moduleEfficiencyFromTable = $this->ProjectModel->getModuleEfficiencyByProjectYear(
                        $lp['url_akses'],
                        $month_date
                    );

                    $moduleEfficiencyCache[$month] = is_numeric($moduleEfficiencyFromTable)
                        ? (float) $moduleEfficiencyFromTable
                        : (float) ($lc['efesiensi_modul'] ?? 0);
                }

                $em = $moduleEfficiencyCache[$month];

                $ep = ($ma * $em * (float) $irr) / 1000;
                $monthly[$month]['ep'] += round($ep, 2);
            }
            if ($isVolex) {
                $this->collectVolexPr($clusterPr, $before, $monthly);
            }
        }

        // ===== HITUNG PR PER BULAN =====
        foreach ($monthly as $m => $v) {
            if ($lp['url_akses'] === 'b7ZRTA') {
                $slot = $year . '-' . $m;
                $pr = $this->getMonthlyPrForB7ZRTA($lp['url_akses'], $slot);
            } else {
                $pr = ($v['ep'] > 0)
                    ? round(($v['delivered'] / $v['ep']) * 100, 2)
                    : 0;

                if ($pr > 100 || $pr < 0) {
                    $pr = 0;
                }
            }

            $monthly[$m]['pr'] = $pr;
            if (!empty($clusterPr[$m])) {
                $monthly[$m]['pr'] = round(array_sum($clusterPr[$m]) / count($clusterPr[$m]), 2);
            }

            if ($showEnergy) {
                $monthly[$m]['energy_delivered'] = round($monthly[$m]['delivered'], 2);
                $monthly[$m]['energy_potential'] = round($monthly[$m]['ep'], 2);
            }

            unset($monthly[$m]['delivered'], $monthly[$m]['ep']);
        }

        $result[] = [
            'project' => $lp['initial'],
            'energy' => $lp['initial'],
            'monthly' => $monthly
        ];
    }

    return $this->response->setJSON([
        'status' => true,
        'year'   => $year,
        'data'   => $result
    ]);
}

private function collectVolexPr(array &$ratios, array $before, array $monthly): void
{
    foreach ($monthly as $key => $point) {
        $potential = $point['ep'] - $before[$key]['ep'];
        if ($potential > 0) {
            $energy = $point['delivered'] - $before[$key]['delivered'];
            $pr = round($energy / $potential * 100, 2);
            $ratios[$key][] = $pr >= 0 && $pr <= 100 ? $pr : 0;
        }
    }
}

private function getMonthlyPrForB7ZRTA(string $urlAkses, string $monthYm): float
{
    $startDate = $monthYm . '-01';
    $endDate   = date('Y-m-t', strtotime($startDate));

    // ambil project
    $project = $this->db->table('tb_project')
        ->select('url_akses, modul_area, efesiensi_sistem')
        ->where('url_akses', $urlAkses)
        ->get()
        ->getRowArray();

    if (!$project) {
        return 0;
    }

    $clusters = $this->db->table('tb_cluster_monitoring')
        ->where('kode_project', $urlAkses)
        ->get()
        ->getResultArray();

    if (empty($clusters)) {
        return 0;
    }

    $efisiensiSistem = round(((float) ($project['efesiensi_sistem'] ?? 0)) * 100, 2);

    // ambil daily export/import per tanggal
    $dailyEnergy = $this->db->table('tb_summary_export')
        ->select("
            date,
            SUM(export) AS export,
            SUM(import) AS import
        ")
        ->where('kode_project', $urlAkses)
        ->where('date >=', $startDate)
        ->where('date <=', $endDate)
        ->groupBy('date')
        ->orderBy('date', 'ASC')
        ->get()
        ->getResultArray();

    if (empty($dailyEnergy)) {
        return 0;
    }

    // module efficiency bulan itu, sama seperti logic existing
    $moduleEfficiencyByMonth = $this->ProjectModel->getModuleEfficiencyByProjectYear(
        $urlAkses,
        $monthYm
    );

    $validPr = [];

    foreach ($dailyEnergy as $de) {
        $date = $de['date'];

        // skip weekend / libur nasional
        $dayOfWeek = date('N', strtotime($date)); // 6 = Sabtu, 7 = Minggu
        $isWeekend = ($dayOfWeek == 6 || $dayOfWeek == 7);
        $isHoliday = hariLiburNasional($date);

        if ($isWeekend || $isHoliday) {
            continue;
        }

        $import = is_numeric($de['import']) ? (float) $de['import'] : 0;
        $export = is_numeric($de['export']) ? (float) $de['export'] : 0;
        $real   = round($export - $import, 2);

        $epTotal = 0;

        foreach ($clusters as $lc) {
            $ma = (float) ($lc['modul_area'] ?? 0);

            // ✅ ambil efisiensi modul per bulan, fallback ke cluster
            $em = is_numeric($moduleEfficiencyByMonth)
                ? (float) $moduleEfficiencyByMonth
                : (float) ($lc['efesiensi_modul'] ?? 0);

            $totalRadiation = $this->db->table('tbl_detail_cuaca')
    ->select("
        date,
        DATE_FORMAT(date,'%Y-%m-%d') AS tgl,
        DATE_FORMAT(date,'%H') AS jam,
        AVG(solarradiation) AS solar
    ")
    ->where('date_new', $date)
    ->where('url_akses', $urlAkses)
    ->where("DATE_FORMAT(date,'%H') >=", '06', false)
    ->where("DATE_FORMAT(date,'%H') <=", '18', false)
    ->groupBy("DATE_FORMAT(date, '%Y-%m-%d %H')")
    ->get()
    ->getResultArray();
            $irradiance = getEnergy($totalRadiation);

            $epCluster = 0;
            foreach ($irradiance as $val) {
                $epCluster = ($ma * $em * $val) / 1000;
                $epCluster = round($epCluster, 2);
            }

            $epTotal += $epCluster;
        }

        if ($epTotal <= 0) {
            continue;
        }

        $abs = round(($real / $epTotal) * 100, 2);
        $pr  = round(($abs * $efisiensiSistem) / 100, 2);

        // skip invalid / no data
        if ($pr <= 0 || $pr > 100) {
            continue;
        }

        $validPr[] = $pr;
    }

    return !empty($validPr)
        ? round(array_sum($validPr) / count($validPr), 2)
        : 0;
}




    // public function getdatachartSystemAvailabilityTracker($filter_value, $id_project)
    // {
    //     $projectQuery = $this->db->table('tb_project')
    //         ->select('id_project, is_online, nama_project, url_akses')
    //         ->where('is_sesna', 1);

    //     if ($id_project !== 'all') {
    //         $projectQuery->where('id_project', $id_project);
    //     }

    //     $year = preg_match('/^\d{4}$/', $filter_value)
    //         ? (int)$filter_value
    //         : (int)date('Y', strtotime($filter_value));

        
    //     $list_project = $projectQuery->get()->getResultArray();

    //     if (!$list_project) {
    //         return $this->response->setJSON([]);
    //     }

    //     // ================= INIT GLOBAL =================
    //     $labels   = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    //     $downtime = array_fill(1, 12, 0); // index 1–12
    //     $efor     = [];
    //     $eaf      = [];

    //     // ================= LOOP PROJECT =================
    //     foreach ($list_project as $lp) {

    //         $downtimeRaw = $this->DashboardModel
    //             ->getTotalDownHours($lp['url_akses'], 'yearly', $year);

    //         $map = [];
    //         foreach ($downtimeRaw as $row) {
    //             $map[(int)$row['period']] = (float)$row['downtime_hour'];
    //         }

    //         // ⬅️ JUMLAHKAN PER BULAN
    //         for ($m = 1; $m <= 12; $m++) {
    //             $downtime[$m] += $map[$m] ?? 0;
    //         }
    //     }

    //     // ================= HITUNG EFOR & EAF =================
    //     for ($m = 1; $m <= 12; $m++) {

    //         $daysInMonth  = cal_days_in_month(CAL_GREGORIAN, $m, $year);
    //         $periodeHours = $daysInMonth * 12;

    //         $dt = $downtime[$m];

    //         if ($periodeHours > 0) {
    //             $efor[] = round(($dt / $periodeHours) * 100, 2);
    //             $eaf[]  = round((($periodeHours - $dt) / $periodeHours) * 100, 2);
    //         } else {
    //             $efor[] = 0;
    //             $eaf[]  = 100;
    //         }
    //     }

    //     return $this->response->setJSON([
    //         'labels'   => $labels,
    //         'downtime' => array_values($downtime),
    //         'efor'     => $efor,
    //         'eaf'      => $eaf
    //     ]);
    // }
    
    
    // belum di average

//   public function getdatachartSystemAvailabilityTracker($filter_value, $id_project)
// {
//     $start_month = $this->request->getGet('start_month'); // YYYY-MM
//     $end_month   = $this->request->getGet('end_month');   // YYYY-MM
//     $useRange    = (!empty($start_month) && !empty($end_month));

//     // ambil list project
//     $projectQuery = $this->db->table('tb_project')
//         ->select('id_project, is_online, nama_project, url_akses')
//         ->where('is_sesna', 1);

//     if ($id_project !== 'all') {
//         $projectQuery->where('id_project', $id_project);
//     }

//     $list_project = $projectQuery->get()->getResultArray();
//     if (!$list_project) {
//         return $this->response->setJSON([]);
//     }

//     // helper build range bulan (inklusif)
//     $buildMonthRange = function(string $startYM, string $endYM): array {
//         $start = \DateTime::createFromFormat('Y-m-d', $startYM . '-01');
//         $end   = \DateTime::createFromFormat('Y-m-d', $endYM . '-01');
//         if (!$start || !$end) return [];

//         // pastikan start <= end
//         if ($start > $end) { $tmp = $start; $start = $end; $end = $tmp; }

//         $out = [];
//         $cur = clone $start;
//         while ($cur <= $end) {
//             $out[] = $cur->format('Y-m');
//             $cur->modify('+1 month');
//         }
//         return $out;
//     };

//     $mapShort = ['01'=>'Jan','02'=>'Feb','03'=>'Mar','04'=>'Apr','05'=>'May','06'=>'Jun','07'=>'Jul','08'=>'Aug','09'=>'Sep','10'=>'Oct','11'=>'Nov','12'=>'Dec'];

//     /* =========================================================
//       MODE 1: RANGE (start_month & end_month)
//       ========================================================= */
//     if ($useRange) {
//         $monthsYM = $buildMonthRange($start_month, $end_month);

//         // kalau kosong, balikin kosong
//         if (empty($monthsYM)) {
//             return $this->response->setJSON([]);
//         }

//         // OPTIONAL: enforce max 12 bulan (kalau belum kamu enforce di JS)
//         if (count($monthsYM) > 12) {
//             $monthsYM = array_slice($monthsYM, 0, 12);
//         }

//         $labels = array_map(fn($ym) => $mapShort[substr($ym, 5, 2)], $monthsYM);
//         $year_left  = substr($monthsYM[0], 0, 4);
//         $year_right = substr(end($monthsYM), 0, 4);

//         // downtime per slot (index 0..n-1)
//         $downtime = array_fill(0, count($monthsYM), 0.0);

//         foreach ($list_project as $lp) {
//             $cacheYear = [];

//             foreach ($monthsYM as $i => $ym) {
//                 $y = (int) substr($ym, 0, 4);
//                 $m = (int) substr($ym, 5, 2);

//                 if (!isset($cacheYear[$y])) {
//                     $downtimeRaw = $this->DashboardModel->getTotalDownHoursEAF($lp['url_akses'], 'yearly', $y);

//                     $map = [];
//                     foreach ($downtimeRaw as $row) {
//                         $map[(int)$row['period']] = (float)$row['downtime_hour'];
//                     }
//                     $cacheYear[$y] = $map; // bulan=>downtime
//                 }

//                 $downtime[$i] += $cacheYear[$y][$m] ?? 0.0;
//             }
//         }

//         // hitung efor/eaf per slot bulan
//         $efor = [];
//         $eaf  = [];

//         foreach ($monthsYM as $i => $ym) {
//             $y = (int) substr($ym, 0, 4);
//             $m = (int) substr($ym, 5, 2);

//             $daysInMonth  = cal_days_in_month(CAL_GREGORIAN, $m, $y);
//             $periodeHours = $daysInMonth * 12;
//             $dt = $downtime[$i];

//             $efor[] = $periodeHours > 0 ? round(($dt / $periodeHours) * 100, 2) : 0;
//             $eaf[]  = $periodeHours > 0 ? round((($periodeHours - $dt) / $periodeHours) * 100, 2) : 100;
//         }

//         return $this->response->setJSON([
//             'labels'     => $labels,
//             'downtime'   => $downtime,
//             'efor'       => $efor,
//             'eaf'        => $eaf,
//             'year_left'  => $year_left,
//             'year_right' => $year_right,
//         ]);
//     }

//     /* =========================================================
//       MODE 2: DEFAULT (12 bulan dari $filter_value: yearly/monthly)
//       ========================================================= */

//     // tentukan year dari filter_value
//     $year = preg_match('/^\d{4}$/', $filter_value)
//         ? (int) $filter_value
//         : (int) date('Y', strtotime($filter_value));

//     $labels = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];

//     $downtime = array_fill(1, 12, 0.0);

//     foreach ($list_project as $lp) {
//         $downtimeRaw = $this->DashboardModel->getTotalDownHoursEAF($lp['url_akses'], 'yearly', $year);

//         $map = [];
//         foreach ($downtimeRaw as $row) {
//             $map[(int)$row['period']] = (float)$row['downtime_hour'];
//         }

//         for ($m = 1; $m <= 12; $m++) {
//             $downtime[$m] += $map[$m] ?? 0.0;
//         }
//     }

//     // limit bulan kalau tahun berjalan
//     $currentYear  = (int) date('Y');
//     $currentMonth = (int) date('n');
//     $limitMonth   = ($year === $currentYear) ? $currentMonth : 12;

//     $efor = [];
//     $eaf  = [];

//     for ($m = 1; $m <= 12; $m++) {
//         if ($m > $limitMonth) {
//             $efor[] = null;
//             $eaf[]  = null;
//             continue;
//         }

//         $daysInMonth  = cal_days_in_month(CAL_GREGORIAN, $m, $year);
//         $periodeHours = $daysInMonth * 12;
//         $dt = $downtime[$m];

//         $efor[] = $periodeHours > 0 ? round(($dt / $periodeHours) * 100, 2) : 0;
//         $eaf[]  = $periodeHours > 0 ? round((($periodeHours - $dt) / $periodeHours) * 100, 2) : 100;
//     }

//     return $this->response->setJSON([
//         'labels'   => $labels,
//         'downtime' => array_values($downtime), // jadi 0..11
//         'efor'     => $efor,
//         'eaf'      => $eaf
//     ]);
// }
    
    
    // sudah di average
    public function getdatachartSystemAvailabilityTracker($filter_value, $id_project)
{
    $start_month = $this->request->getGet('start_month'); // YYYY-MM
    $end_month   = $this->request->getGet('end_month');   // YYYY-MM
    $useRange    = (!empty($start_month) && !empty($end_month));

    // ambil list project
    $projectQuery = $this->db->table('tb_project')
        ->select('id_project, is_online, nama_project, url_akses')
        ->where('is_sesna', 1);

    if ($id_project !== 'all') {
        $projectQuery->where('id_project', $id_project);
    }

    $list_project = $projectQuery->get()->getResultArray();
    if (!$list_project) {
        return $this->response->setJSON([]);
    }

    $projectCount = count($list_project);

    // helper build range bulan (inklusif)
    $buildMonthRange = function(string $startYM, string $endYM): array {
        $start = \DateTime::createFromFormat('Y-m-d', $startYM . '-01');
        $end   = \DateTime::createFromFormat('Y-m-d', $endYM . '-01');
        if (!$start || !$end) return [];

        if ($start > $end) {
            $tmp = $start;
            $start = $end;
            $end = $tmp;
        }

        $out = [];
        $cur = clone $start;
        while ($cur <= $end) {
            $out[] = $cur->format('Y-m');
            $cur->modify('+1 month');
        }
        return $out;
    };

    $mapShort = [
        '01'=>'Jan','02'=>'Feb','03'=>'Mar','04'=>'Apr',
        '05'=>'May','06'=>'Jun','07'=>'Jul','08'=>'Aug',
        '09'=>'Sep','10'=>'Oct','11'=>'Nov','12'=>'Dec'
    ];

    /* =========================================================
       MODE 1: RANGE (start_month & end_month)
       ========================================================= */
    if ($useRange) {
        $monthsYM = $buildMonthRange($start_month, $end_month);

        if (empty($monthsYM)) {
            return $this->response->setJSON([]);
        }

        if (count($monthsYM) > 12) {
            $monthsYM = array_slice($monthsYM, 0, 12);
        }

        $labels = array_map(fn($ym) => $mapShort[substr($ym, 5, 2)] ?? substr($ym, 5, 2), $monthsYM);
        $year_left  = substr($monthsYM[0], 0, 4);
        $year_right = substr(end($monthsYM), 0, 4);

        // total downtime tetap disimpan kalau mau dipakai
        $downtime = array_fill(0, count($monthsYM), 0.0);

        // untuk average
        $eforSum = array_fill(0, count($monthsYM), 0.0);
        $eafSum  = array_fill(0, count($monthsYM), 0.0);

        foreach ($list_project as $lp) {
            $cacheYear = [];

            foreach ($monthsYM as $i => $ym) {
                $y = (int) substr($ym, 0, 4);
                $m = (int) substr($ym, 5, 2);

                if (!isset($cacheYear[$y])) {
                    $downtimeRaw = $this->DashboardModel->getTotalDownHoursEAF($lp['url_akses'], 'yearly', $y);

                    $map = [];
                    foreach ($downtimeRaw as $row) {
                        $map[(int)$row['period']] = (float)$row['downtime_hour'];
                    }
                    $cacheYear[$y] = $map;
                }

                $dt = (float) ($cacheYear[$y][$m] ?? 0.0);
                $downtime[$i] += $dt;

                $daysInMonth  = cal_days_in_month(CAL_GREGORIAN, $m, $y);
                $periodeHours = $daysInMonth * 12;

                $projectEfor = $periodeHours > 0 ? round(($dt / $periodeHours) * 100, 2) : 0;
                $projectEaf  = $periodeHours > 0 ? round((($periodeHours - $dt) / $periodeHours) * 100, 2) : 100;

                $eforSum[$i] += $projectEfor;
                $eafSum[$i]  += $projectEaf;
            }
        }

        $efor = [];
        $eaf  = [];

        for ($i = 0; $i < count($monthsYM); $i++) {
            $efor[] = $projectCount > 0 ? round($eforSum[$i] / $projectCount, 2) : 0;
            $eaf[]  = $projectCount > 0 ? round($eafSum[$i] / $projectCount, 2) : 100;
        }

        return $this->response->setJSON([
            'labels'     => $labels,
            'downtime'   => $downtime,
            'efor'       => $efor,
            'eaf'        => $eaf,
            'year_left'  => $year_left,
            'year_right' => $year_right,
        ]);
    }

    /* =========================================================
       MODE 2: DEFAULT (12 bulan dari $filter_value: yearly/monthly)
       ========================================================= */

    $year = preg_match('/^\d{4}$/', $filter_value)
        ? (int) $filter_value
        : (int) date('Y', strtotime($filter_value));

    $labels = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];

    $downtime = array_fill(1, 12, 0.0);
    $eforSum  = array_fill(1, 12, 0.0);
    $eafSum   = array_fill(1, 12, 0.0);

    foreach ($list_project as $lp) {
        $downtimeRaw = $this->DashboardModel->getTotalDownHoursEAF($lp['url_akses'], 'yearly', $year);

        $map = [];
        foreach ($downtimeRaw as $row) {
            $map[(int)$row['period']] = (float)$row['downtime_hour'];
        }

        for ($m = 1; $m <= 12; $m++) {
            $dt = (float) ($map[$m] ?? 0.0);
            $downtime[$m] += $dt;

            $daysInMonth  = cal_days_in_month(CAL_GREGORIAN, $m, $year);
            $periodeHours = $daysInMonth * 12;

            $projectEfor = $periodeHours > 0 ? round(($dt / $periodeHours) * 100, 2) : 0;
            $projectEaf  = $periodeHours > 0 ? round((($periodeHours - $dt) / $periodeHours) * 100, 2) : 100;

            $eforSum[$m] += $projectEfor;
            $eafSum[$m]  += $projectEaf;
        }
    }

    $currentYear  = (int) date('Y');
    $currentMonth = (int) date('n');
    $limitMonth   = ($year === $currentYear) ? $currentMonth : 12;

    $efor = [];
    $eaf  = [];

    for ($m = 1; $m <= 12; $m++) {
        if ($m > $limitMonth) {
            $efor[] = null;
            $eaf[]  = null;
            continue;
        }

        $efor[] = $projectCount > 0 ? round($eforSum[$m] / $projectCount, 2) : 0;
        $eaf[]  = $projectCount > 0 ? round($eafSum[$m] / $projectCount, 2) : 100;
    }

    return $this->response->setJSON([
        'labels'   => $labels,
        'downtime' => array_values($downtime),
        'efor'     => $efor,
        'eaf'      => $eaf
    ]);
}
    
    // System Period Hours Tracker

    // public function getdatachartSystemPeriodHoursTracker($filter_value, $id_project)
    // {
    //     $start_month = $this->request->getGet('start_month'); // YYYY-MM
    //     $end_month   = $this->request->getGet('end_month');   // YYYY-MM
    //     $useRange    = (!empty($start_month) && !empty($end_month));
    
    //     // ambil list project
    //     $projectQuery = $this->db->table('tb_project')
    //         ->select('id_project, is_online, nama_project, url_akses')
    //         ->where('is_sesna', 1);
    
    //     if ($id_project !== 'all') {
    //         $projectQuery->where('id_project', $id_project);
    //     }
    
    //     $list_project = $projectQuery->get()->getResultArray();
    //     if (!$list_project) {
    //         return $this->response->setJSON([]);
    //     }
    
    //     // helper build range bulan (inklusif)
    //     $buildMonthRange = function(string $startYM, string $endYM): array {
    //         $start = \DateTime::createFromFormat('Y-m-d', $startYM . '-01');
    //         $end   = \DateTime::createFromFormat('Y-m-d', $endYM . '-01');
    //         if (!$start || !$end) return [];
    
    //         if ($start > $end) { $tmp = $start; $start = $end; $end = $tmp; }
    
    //         $out = [];
    //         $cur = clone $start;
    //         while ($cur <= $end) {
    //             $out[] = $cur->format('Y-m'); // 2025-08
    //             $cur->modify('+1 month');
    //         }
    //         return $out;
    //     };
    
    //     $mapShort = [
    //         '01'=>'Jan','02'=>'Feb','03'=>'Mar','04'=>'Apr','05'=>'Mei','06'=>'Jun',
    //         '07'=>'Jul','08'=>'Aug','09'=>'Sep','10'=>'Oct','11'=>'Nov','12'=>'Dec'
    //     ];
    
    //     /* =========================================================
    //       MODE 1: RANGE
    //       ========================================================= */
    //     if ($useRange) {
    //         $monthsYM = $buildMonthRange($start_month, $end_month);
    //         if (empty($monthsYM)) {
    //             return $this->response->setJSON([]);
    //         }
    
    //         // enforce max 12 bulan (kalau rule ini sudah ada di FE, tetap aman di BE)
    //         if (count($monthsYM) > 12) {
    //             $monthsYM = array_slice($monthsYM, 0, 12);
    //         }
    
    //         $labels = array_map(fn($ym) => $mapShort[substr($ym, 5, 2)], $monthsYM);
    //         $year_left  = substr($monthsYM[0], 0, 4);
    //         $year_right = substr(end($monthsYM), 0, 4);
    
    //         $n = count($monthsYM);
    
    //         // init arrays
    //         $uhData  = array_fill(0, $n, 0.0);
    //         $rshData = array_fill(0, $n, 0.0);
    //         $shData  = array_fill(0, $n, 0.0);
    
    //         $uhPercent  = array_fill(0, $n, 0.0);
    //         $rshPercent = array_fill(0, $n, 0.0);
    //         $shPercent  = array_fill(0, $n, 0.0);
    
    //         foreach ($monthsYM as $i => $ym) {
    //             $y = (int)substr($ym, 0, 4);
    //             $m = substr($ym, 5, 2);
    //             $new_month = $y . '-' . $m;
    
    //             $total_hari = jumlah_hari("$y-$m");
    //             $ph = 12 * $total_hari;
    
    //             $totalUH  = 0.0;
    //             $totalRSH = 0.0;
    
    //             foreach ($list_project as $lp) {
    //                 $foh = (float)($this->EnergyModel->TripMonthCategory($lp['url_akses'], $new_month, 'FOH')['total'] ?? 0);
    //                 $moh = (float)($this->EnergyModel->TripMonthCategory($lp['url_akses'], $new_month, 'MOH')['total'] ?? 0);
    //                 $poh = (float)($this->EnergyModel->TripMonthCategory($lp['url_akses'], $new_month, 'POH')['total'] ?? 0);
    //                 $rsh = (float)($this->EnergyModel->TripMonthCategory($lp['url_akses'], $new_month, 'RSH')['total'] ?? 0);
    
    //                 $totalUH  += ($foh + $moh + $poh);
    //                 $totalRSH += $rsh;
    //             }
    
    //             $ah = $ph - $totalUH;
    //             $sh = $ah - $totalRSH;
    
    //             $uhData[$i]  = $totalUH;
    //             $rshData[$i] = $totalRSH;
    //             $shData[$i]  = max($sh, 0);
    
    //             $uhPercent[$i]  = $ph > 0 ? round(($totalUH / $ph) * 100, 2) : 0;
    //             $rshPercent[$i] = $ph > 0 ? round(($totalRSH / $ph) * 100, 2) : 0;
    //             $shPercent[$i]  = $ph > 0 ? round((max($sh,0) / $ph) * 100, 2) : 0;
    //         }
    
    //         return $this->response->setJSON([
    //             'labels'      => $labels,
    //             'SH'          => $shData,
    //             'RSH'         => $rshData,
    //             'UAH'         => $uhData,
    //             'SH_percent'  => $shPercent,
    //             'RSH_percent' => $rshPercent,
    //             'UAH_percent' => $uhPercent,
    //             'year_left'   => $year_left,
    //             'year_right'  => $year_right,
    //         ]);
    //     }
    
    //     /* =========================================================
    //       MODE 2: DEFAULT (12 bulan dari $filter_value)
    //       ========================================================= */
    
    //     // Tahun
    //     $year = $filter_value;
    //     if (preg_match('/^\d{4}$/', $filter_value)) {
    //         $year = (int)$filter_value;
    //     } elseif (strtotime($filter_value) !== false) {
    //         $year = (int)date('Y', strtotime($filter_value));
    //     } else {
    //         $year = (int)date('Y');
    //     }
    
    //     $labels = range(1, 12);
    
    //     $uhData  = [];
    //     $rshData = [];
    //     $shData  = [];
    
    //     $uhPercent  = [];
    //     $rshPercent = [];
    //     $shPercent  = [];
    
    //     $currentYear  = (int)date('Y');
    //     $currentMonth = (int)date('m');
    
    //     foreach ($labels as $i => $monthInt) {
    //         $uhData[$i]  = 0;
    //         $rshData[$i] = 0;
    //         $shData[$i]  = 0;
    
    //         // 🚫 bulan belum terjadi (tahun berjalan)
    //         if ($year == $currentYear && $monthInt > $currentMonth) {
    //             continue;
    //         }
    
    //         $month = str_pad($monthInt, 2, '0', STR_PAD_LEFT);
    //         $new_month = $year . '-' . $month;
    
    //         $total_hari = jumlah_hari("$year-$month");
    //         $ph = 12 * $total_hari;
    
    //         $totalUH  = 0;
    //         $totalRSH = 0;
    
    //         foreach ($list_project as $lp) {
    //             $foh = (float)($this->EnergyModel->TripMonthCategory($lp['url_akses'], $new_month, 'FOH')['total'] ?? 0);
    //             $moh = (float)($this->EnergyModel->TripMonthCategory($lp['url_akses'], $new_month, 'MOH')['total'] ?? 0);
    //             $poh = (float)($this->EnergyModel->TripMonthCategory($lp['url_akses'], $new_month, 'POH')['total'] ?? 0);
    //             $rsh = (float)($this->EnergyModel->TripMonthCategory($lp['url_akses'], $new_month, 'RSH')['total'] ?? 0);
    
    //             $totalUH  += ($foh + $moh + $poh);
    //             $totalRSH += $rsh;
    //         }
    
    //         $ah = $ph - $totalUH;
    //         $sh = $ah - $totalRSH;
    
    //         $uhData[$i]  = $totalUH;
    //         $rshData[$i] = $totalRSH;
    //         $shData[$i]  = max($sh, 0);
    
    //         $uhPercent[$i]  = $ph > 0 ? round(($totalUH / $ph) * 100, 2) : 0;
    //         $rshPercent[$i] = $ph > 0 ? round(($totalRSH / $ph) * 100, 2) : 0;
    //         $shPercent[$i]  = $ph > 0 ? round((max($sh,0) / $ph) * 100, 2) : 0;
    //     }
    
    //     $monthNames = [
    //         1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
    //         7 => 'Jul', 8 => 'Aug', 9 => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Dec'
    //     ];
    //     $labelText = array_map(fn($m) => $monthNames[$m], $labels);
    
    //     return $this->response->setJSON([
    //         'labels'      => $labelText,
    //         'SH'          => $shData,
    //         'RSH'         => $rshData,
    //         'UAH'         => $uhData,
    //         'SH_percent'  => $shPercent,
    //         'RSH_percent' => $rshPercent,
    //         'UAH_percent' => $uhPercent,
    //     ]);
    // }
    
    public function getdatachartSystemPeriodHoursTracker($filter_value, $id_project)
    {
        $start_month = $this->request->getGet('start_month'); // YYYY-MM
        $end_month   = $this->request->getGet('end_month');   // YYYY-MM
        $useRange    = (!empty($start_month) && !empty($end_month));
    
        // ambil list project
        $projectQuery = $this->db->table('tb_project')
            ->select('id_project, is_online, nama_project, url_akses')
            ->where('is_sesna', 1);
    
        if ($id_project !== 'all') {
            $projectQuery->where('id_project', $id_project);
        }
    
        $list_project = $projectQuery->get()->getResultArray();
        if (!$list_project) {
            return $this->response->setJSON([]);
        }
    
        $isAllProject = ($id_project === 'all');
        $totalProject = count($list_project);
    
        // helper build range bulan (inklusif)
        $buildMonthRange = function (string $startYM, string $endYM): array {
            $start = \DateTime::createFromFormat('Y-m-d', $startYM . '-01');
            $end   = \DateTime::createFromFormat('Y-m-d', $endYM . '-01');
            if (!$start || !$end) {
                return [];
            }
    
            if ($start > $end) {
                $tmp = $start;
                $start = $end;
                $end = $tmp;
            }
    
            $out = [];
            $cur = clone $start;
            while ($cur <= $end) {
                $out[] = $cur->format('Y-m');
                $cur->modify('+1 month');
            }
    
            return $out;
        };
    
        $mapShort = [
            '01' => 'Jan',
            '02' => 'Feb',
            '03' => 'Mar',
            '04' => 'Apr',
            '05' => 'May',
            '06' => 'Jun',
            '07' => 'Jul',
            '08' => 'Aug',
            '09' => 'Sep',
            '10' => 'Oct',
            '11' => 'Nov',
            '12' => 'Dec',
        ];
    
        /* =========================================================
          MODE 1: RANGE
          ========================================================= */
        if ($useRange) {
            $monthsYM = $buildMonthRange($start_month, $end_month);
            if (empty($monthsYM)) {
                return $this->response->setJSON([]);
            }
    
            if (count($monthsYM) > 12) {
                $monthsYM = array_slice($monthsYM, 0, 12);
            }
    
            $labels     = array_map(fn($ym) => $mapShort[substr($ym, 5, 2)], $monthsYM);
            $year_left  = substr($monthsYM[0], 0, 4);
            $year_right = substr(end($monthsYM), 0, 4);
    
            $n = count($monthsYM);
    
            $uhData  = array_fill(0, $n, 0.0);
            $rshData = array_fill(0, $n, 0.0);
            $shData  = array_fill(0, $n, 0.0);
    
            $uhPercent  = array_fill(0, $n, 0.0);
            $rshPercent = array_fill(0, $n, 0.0);
            $shPercent  = array_fill(0, $n, 0.0);
    
            foreach ($monthsYM as $i => $ym) {
                $y = (int) substr($ym, 0, 4);
                $m = substr($ym, 5, 2);
                $new_month = $y . '-' . $m;
    
                $total_hari = jumlah_hari("$y-$m");
                $ph = 12 * $total_hari;
    
                $totalUH  = 0.0;
                $totalRSH = 0.0;
    
                foreach ($list_project as $lp) {
                    $foh = (float) ($this->EnergyModel->TripMonthCategory($lp['url_akses'], $new_month, 'FOH')['total'] ?? 0);
                    $moh = (float) ($this->EnergyModel->TripMonthCategory($lp['url_akses'], $new_month, 'MOH')['total'] ?? 0);
                    $poh = (float) ($this->EnergyModel->TripMonthCategory($lp['url_akses'], $new_month, 'POH')['total'] ?? 0);
                    $rsh = (float) ($this->EnergyModel->TripMonthCategory($lp['url_akses'], $new_month, 'RSH')['total'] ?? 0);
    
                    $totalUH  += ($foh + $moh + $poh);
                    $totalRSH += $rsh;
                }
    
                // kalau all, ambil rata-rata per project
                if ($isAllProject && $totalProject > 0) {
                    $totalUH  = $totalUH / $totalProject;
                    $totalRSH = $totalRSH / $totalProject;
                }
    
                $ah = $ph - $totalUH;
                $sh = $ah - $totalRSH;
    
                $uhData[$i]  = round($totalUH, 2);
                $rshData[$i] = round($totalRSH, 2);
                $shData[$i]  = round(max($sh, 0), 2);
    
                $uhPercent[$i]  = $ph > 0 ? round(($totalUH / $ph) * 100, 2) : 0;
                $rshPercent[$i] = $ph > 0 ? round(($totalRSH / $ph) * 100, 2) : 0;
                $shPercent[$i]  = $ph > 0 ? round((max($sh, 0) / $ph) * 100, 2) : 0;
            }
    
            return $this->response->setJSON([
                'labels'      => $labels,
                'SH'          => $shData,
                'RSH'         => $rshData,
                'UAH'         => $uhData,
                'SH_percent'  => $shPercent,
                'RSH_percent' => $rshPercent,
                'UAH_percent' => $uhPercent,
                'year_left'   => $year_left,
                'year_right'  => $year_right,
            ]);
        }
    
        /* =========================================================
          MODE 2: DEFAULT (12 bulan dari $filter_value)
          ========================================================= */
    
        $year = $filter_value;
        if (preg_match('/^\d{4}$/', $filter_value)) {
            $year = (int) $filter_value;
        } elseif (strtotime($filter_value) !== false) {
            $year = (int) date('Y', strtotime($filter_value));
        } else {
            $year = (int) date('Y');
        }
    
        $labels = range(1, 12);
    
        $uhData  = [];
        $rshData = [];
        $shData  = [];
    
        $uhPercent  = [];
        $rshPercent = [];
        $shPercent  = [];
    
        $currentYear  = (int) date('Y');
        $currentMonth = (int) date('m');
    
        foreach ($labels as $i => $monthInt) {
            $uhData[$i]  = 0;
            $rshData[$i] = 0;
            $shData[$i]  = 0;
    
            if ($year == $currentYear && $monthInt > $currentMonth) {
                continue;
            }
    
            $month = str_pad($monthInt, 2, '0', STR_PAD_LEFT);
            $new_month = $year . '-' . $month;
    
            $total_hari = jumlah_hari("$year-$month");
            $ph = 12 * $total_hari;
    
            $totalUH  = 0.0;
            $totalRSH = 0.0;
    
            foreach ($list_project as $lp) {
                $foh = (float) ($this->EnergyModel->TripMonthCategory($lp['url_akses'], $new_month, 'FOH')['total'] ?? 0);
                $moh = (float) ($this->EnergyModel->TripMonthCategory($lp['url_akses'], $new_month, 'MOH')['total'] ?? 0);
                $poh = (float) ($this->EnergyModel->TripMonthCategory($lp['url_akses'], $new_month, 'POH')['total'] ?? 0);
                $rsh = (float) ($this->EnergyModel->TripMonthCategory($lp['url_akses'], $new_month, 'RSH')['total'] ?? 0);
    
                $totalUH  += ($foh + $moh + $poh);
                $totalRSH += $rsh;
            }
    
            // kalau all, ambil rata-rata per project
            if ($isAllProject && $totalProject > 0) {
                $totalUH  = $totalUH / $totalProject;
                $totalRSH = $totalRSH / $totalProject;
            }
    
            $ah = $ph - $totalUH;
            $sh = $ah - $totalRSH;
    
            $uhData[$i]  = round($totalUH, 2);
            $rshData[$i] = round($totalRSH, 2);
            $shData[$i]  = round(max($sh, 0), 2);
    
            $uhPercent[$i]  = $ph > 0 ? round(($totalUH / $ph) * 100, 2) : 0;
            $rshPercent[$i] = $ph > 0 ? round(($totalRSH / $ph) * 100, 2) : 0;
            $shPercent[$i]  = $ph > 0 ? round((max($sh, 0) / $ph) * 100, 2) : 0;
        }
    
        $monthNames = [
            1  => 'Jan',
            2  => 'Feb',
            3  => 'Mar',
            4  => 'Apr',
            5  => 'May',
            6  => 'Jun',
            7  => 'Jul',
            8  => 'Aug',
            9  => 'Sep',
            10 => 'Oct',
            11 => 'Nov',
            12 => 'Dec',
        ];
    
        $labelText = array_map(fn($m) => $monthNames[$m], $labels);
    
        return $this->response->setJSON([
            'labels'      => $labelText,
            'SH'          => $shData,
            'RSH'         => $rshData,
            'UAH'         => $uhData,
            'SH_percent'  => $shPercent,
            'RSH_percent' => $rshPercent,
            'UAH_percent' => $uhPercent,
        ]);
    }

    // System Outage Hours Tracker (support range start_month/end_month)
public function getdatachartSystemOutageHoursTracker($filter_value, $id_project)
{
    $start_month = $this->request->getGet('start_month'); // YYYY-MM
    $end_month   = $this->request->getGet('end_month');   // YYYY-MM
    $useRange    = (!empty($start_month) && !empty($end_month));

    // ================= PROJECT LIST =================
    $projectQuery = $this->db->table('tb_project')
        ->select('id_project, url_akses')
        ->where('is_sesna', 1);

    if ($id_project !== 'all') {
        $projectQuery->where('id_project', $id_project);
    }

    $projects = $projectQuery->get()->getResultArray();
    if (empty($projects)) {
        return $this->response->setJSON([]);
    }

    // helper build month range inklusif
    $buildMonthRange = function(string $startYM, string $endYM): array {
        $start = \DateTime::createFromFormat('Y-m-d', $startYM . '-01');
        $end   = \DateTime::createFromFormat('Y-m-d', $endYM . '-01');
        if (!$start || !$end) return [];

        if ($start > $end) { $tmp = $start; $start = $end; $end = $tmp; }

        $out = [];
        $cur = clone $start;
        while ($cur <= $end) {
            $out[] = $cur->format('Y-m'); // YYYY-MM
            $cur->modify('+1 month');
        }
        return $out;
    };

    $mapShort = [
        '01'=>'Jan','02'=>'Feb','03'=>'Mar','04'=>'Apr','05'=>'May','06'=>'Jun',
        '07'=>'Jul','08'=>'Aug','09'=>'Sep','10'=>'Oct','11'=>'Nov','12'=>'Dec'
    ];

    /* =========================================================
       MODE 1: RANGE (start_month - end_month)
       months key => ["2025-10","2025-11",...]
       ========================================================= */
    if ($useRange) {
        $monthsYM = $buildMonthRange($start_month, $end_month);
        if (empty($monthsYM)) {
            return $this->response->setJSON([]);
        }

        // max 12 bulan
        if (count($monthsYM) > 12) $monthsYM = array_slice($monthsYM, 0, 12);

        $labels = array_map(fn($ym) => $mapShort[substr($ym, 5, 2)], $monthsYM);

        $FOH = $MOH = $POH = array_fill(0, count($monthsYM), 0.0);

        foreach ($monthsYM as $i => $ym) {
            foreach ($projects as $p) {
                $FOH[$i] += (float)($this->EnergyModel->TripMonthCategory($p['url_akses'], $ym, 'FOH')['total'] ?? 0);
                $MOH[$i] += (float)($this->EnergyModel->TripMonthCategory($p['url_akses'], $ym, 'MOH')['total'] ?? 0);
                $POH[$i] += (float)($this->EnergyModel->TripMonthCategory($p['url_akses'], $ym, 'POH')['total'] ?? 0);
            }
        }

        $year_left  = substr($monthsYM[0], 0, 4);
        $year_right = substr(end($monthsYM), 0, 4);

        return $this->response->setJSON([
            'months'     => $labels,    // untuk legend/dataset label (Jan, Feb, ...)
            'months_ym'  => $monthsYM,  // opsional kalau mau dipakai debugging
            'FOH'        => $FOH,
            'MOH'        => $MOH,
            'POH'        => $POH,
            'year_left'  => $year_left,
            'year_right' => $year_right,
        ]);
    }

    /* =========================================================
       MODE 2: DEFAULT YEARLY (Jan - Dec) + null future months
       ========================================================= */

    // Tahun dari filter_value (YYYY atau date)
    $year = preg_match('/^\d{4}$/', $filter_value)
        ? (int)$filter_value
        : (int)date('Y', strtotime($filter_value ?: date('Y-m-d')));

    $labels = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];

    $FOH = $MOH = $POH = array_fill(0, 12, 0.0);

    foreach (range(1, 12) as $i => $month) {
        $ym = $year . '-' . str_pad($month, 2, '0', STR_PAD_LEFT);

        foreach ($projects as $p) {
            $FOH[$i] += (float)($this->EnergyModel->TripMonthCategory($p['url_akses'], $ym, 'FOH')['total'] ?? 0);
            $MOH[$i] += (float)($this->EnergyModel->TripMonthCategory($p['url_akses'], $ym, 'MOH')['total'] ?? 0);
            $POH[$i] += (float)($this->EnergyModel->TripMonthCategory($p['url_akses'], $ym, 'POH')['total'] ?? 0);
        }
    }

    // null-kan bulan setelah bulan sekarang kalau year = tahun berjalan
    $currentYear  = (int)date('Y');
    $currentMonth = (int)date('n');

    if ($year === $currentYear) {
        for ($i = 0; $i < 12; $i++) {
            $m = $i + 1;
            if ($m > $currentMonth) {
                $FOH[$i] = null;
                $MOH[$i] = null;
                $POH[$i] = null;
            }
        }
    }

    return $this->response->setJSON([
        'months'     => $labels,
        'FOH'        => $FOH,
        'MOH'        => $MOH,
        'POH'        => $POH,
        'year_left'  => (string)$year,
        'year_right' => (string)$year,
    ]);
}
    
    


public function getdatachartSystemReliabilityInsight($filter_value, $id_project)
{
    $start_month = $this->request->getGet('start_month'); // YYYY-MM
    $end_month   = $this->request->getGet('end_month');   // YYYY-MM
    $useRange    = (!empty($start_month) && !empty($end_month));

    // YEAR fallback
    $year = preg_match('/^\d{4}$/', $filter_value) ? (int)$filter_value : (int)date('Y');

    // project list
    $projectQuery = $this->db->table('tb_project')
        ->select('id_project, url_akses, initial')
        ->where('is_sesna', 1);

    if ($id_project !== 'all') $projectQuery->where('id_project', $id_project);

    $projects = $projectQuery->get()->getResultArray();
    if (!$projects) return $this->response->setJSON([]);

    $labels = [];
    $taData = [];
    $failureData = [];
    $reliabilityData = [];

    foreach ($projects as $p) {
        $url = $p['url_akses'];
        $labels[] = $p['initial'];

        // ✅ ambil raw sesuai mode
        if ($useRange) {
            // kamu perlu bikin method model raw-by-range
            $rawData = $this->EnergyModel->getSystemReliabilityRawRange($url, $start_month, $end_month, 'all');
        } else {
            $rawData = $this->EnergyModel->getSystemReliabilityRaw($url, $year, 'all');
        }

        $totalOutage = 0;
        $totalFreq   = 0;

        foreach ($rawData as $row) {
            $outage = (float)$row['outage_hours'];
            $freq   = (int)$row['failure_freq'];

            // proteksi
            if ($outage <= 0) $freq = 1;
            elseif ($freq <= 0) $freq = 1;

            $totalOutage += $outage;
            $totalFreq   += $freq;
        }

        // ✅ hours periode sesuai mode
        if ($useRange) {
            // hitung jumlah hari dari start_month..end_month
            $startDate = $start_month . '-01';
            $endDate   = date('Y-m-t', strtotime($end_month . '-01'));
            $days = (int)((strtotime($endDate) - strtotime($startDate)) / 86400) + 1;
            $periodHours = $days * 12;
        } else {
            $daysInYear  = date('L', strtotime("$year-01-01")) ? 366 : 365;
            $periodHours = $daysInYear * 12;
        }

        $ph = 12;

        $noOfFailures = $totalFreq;

        $uptime = max($periodHours - $totalOutage, 0);

        // TA baru
        if ($periodHours > 0) {
            $ta = ($uptime / $periodHours) * 100;
        } else {
            $ta = 0;
        }

        // Reliability
        if ($totalFreq == 0) {

            $reliability = 100;

        } else {

            $days = (int) ($periodHours / 12);

            $denominator = (($ph * $days) - $totalOutage) / $totalFreq;

            $reliability = $denominator > 0
                ? exp(-$ph / $denominator) * 100
                : 0;
        }

        $taData[]          = round($ta, 2);
        $failureData[]     = $noOfFailures;
        $reliabilityData[] = round($reliability, 2);
    }

    $result = [
        'labels'                 => $labels,
        'Technical+Availability' => $taData,
        'No_of_Failures'         => $failureData,
        'Reliability'            => $reliabilityData,
    ];

    return $this->response->setJSON($result);
}

    
    // public function plantHealth()
    // {
    //     $data['title'] = "Detail Power Plant Health";
    //     $data['side_title'] = "Dashboard";

    //     $filterBy  = $this->request->getPost('filter_by');
    //     $year      = $this->request->getPost('year');
    //     $startYear = $this->request->getPost('start_year');
    //     $endYear   = $this->request->getPost('end_year');

    //     if (empty($filterBy)) {
    //         $filterBy = 'Yearly';
    //     }

    //     $filters = [
    //         'filter_by'  => $filterBy,
    //         'year'       => null,
    //         'start_year' => null,
    //         'end_year'   => null,
    //     ];

    //     if ($filterBy === 'Yearly') {
    //         // Jika mode Yearly, gunakan input 'year', jika kosong default ke tahun ini
    //         $filters['year'] = !empty($year) ? $year : date('Y');
    //     } elseif ($filterBy === 'Custom') {
    //         $filters['filter_by'] = 'yearly';
    //         $filters['start_year'] = $startYear;
    //         $filters['end_year']   = $endYear;
    //     }
    //     $data['PowerPlantHealth'] = $this->DashboardModel->getPowerPlantHealthdetail($filters);

    //     $id_cluster = 'all';

    //     foreach ($data['PowerPlantHealth'] as &$po) {

    //         $po['pr'] = 0;
    //         $project = $this->DashboardModel->getProjectByUrl($po['url_akses']);

    //         $em = (float) $project['efesiensi_modul'];
    //         $ma = (float) $project['modul_area'];

    //         $total_e   = 0;
    //         $total_pot = 0;

    //         // ================= REAL ENERGY =================
    //         $list_cluster = $this->DashboardModel
    //             ->getClusterByProject($po['url_akses'])
    //             ->getResultArray();

    //         foreach ($list_cluster as $lc2) {

    //             // ✅ WAJIB pakai $filters
    //             $data2 = $this->energyYear($po['url_akses'], $year, $lc2['id_cluster']);
    //             foreach ($data2 as $e) {
    //                 $formattedDate = $e['month'];
    //                 if ($formattedDate < 10) {
    //                     $month = '0' . $formattedDate;
    //                 } else {
    //                     $month = $formattedDate;
    //                 }


    //                 $month_konverter =  date("$year-$month");

    //                 $cek_offset =  energyOffsetMonth($month_konverter, $po['url_akses'], $lc2['id_cluster']);


    //                 if ($cek_offset === false) {
    //                     $ex = round($e['last_ex'], 2) - round($e['first_ex'], 2);
    //                     $im = round($e['last_im'], 2) - round($e['first_im'], 2);
    //                     $real = ($ex - $im) * $e['fkm_utama'];
    //                     $total_e += $real;
    //                 } else {
    //                     // if energy meter change, check the offset
    //                     $real = $cek_offset['real'] * $e['fkm_utama'];
    //                     $export = $cek_offset['export'] * $e['fkm_utama'];

    //                     $total_e += $real;
    //                 }
    //             }
    //         }

    //         // ================= POTENTIAL ENERGY =================
    //         $irradiance = $this->potentialsYear($po['url_akses'], $year);

    //         foreach ($irradiance as $val) {
    //             $ep = ($ma * $em * $val) / 1000;
    //             $total_pot += $ep;
    //         }
    //         // ================= PR =================
    //         $po['pr'] = ($total_pot > 0)
    //             ? round(($total_e / $total_pot) * 100, 2)
    //             : 0;
    //     }

    //     unset($po);


    //     $data['filterInfo'] = [
    //         'filter_by'  => $filters['filter_by'],
    //         'year'       => $filters['year'],
    //         'start_year' => $filters['start_year'],
    //         'end_year'   => $filters['end_year'],
    //     ];

    //     return view('v_list_plantHealth', $data);
    // }
    
    // public function plantHealth()
    // {
    //     $data['title'] = "Detail Power Plant Health";
    //     $data['side_title'] = "Dashboard";

    //     $filterBy  = $this->request->getPost('filter_by');
    //     $year      = $this->request->getPost('year');
    //     $startYear = $this->request->getPost('start_year');
    //     $endYear   = $this->request->getPost('end_year');
        
       
    //     if (empty($filterBy)) {
    //         $filterBy = 'Yearly';
    //     }
    
    //     $filters = [
    //         'start_month' => null,
    //         'end_month'   => null,
    //     ];
    
    //     if ($filterBy === 'Yearly') {
    //         $year = !empty($year) ? $year : date('Y');
    
    //         $filters['start_month'] = $year . '-01';
    //         $filters['end_month']   = $year . '-12';
    //     } elseif ($filterBy === 'Custom') {
    //         $startYear = !empty($startYear) ? $startYear : date('Y');
    //         $endYear   = !empty($endYear) ? $endYear : date('Y');
    
    //         if ($startYear > $endYear) {
    //             [$startYear, $endYear] = [$endYear, $startYear];
    //         }
    
    //         $filters['start_month'] = $startYear . '-01';
    //         $filters['end_month']   = $endYear . '-12';
    //     }
    
    //     $urlAksesPlant = 'all';
        
        
    //     $data['filterInfo'] = [
    //         'filter_by'  => $filterBy,
    //         'year'       => $filterBy === 'Yearly' ? $year : null,
    //         'start_year' => $filterBy === 'Custom' ? $startYear : null,
    //         'end_year'   => $filterBy === 'Custom' ? $endYear : null,
    //     ];
        
        
    //     $data['PowerPlantHealth'] = $this->DashboardModel->getPowerPlantHealthdetail($filters);

    //     // bikin index: url_akses => mtbf/mttr
    //     $mtMap = [];
    //     if (!empty($data['PowerPlantHealth']) && is_array($data['PowerPlantHealth'])) {
    //         foreach ($data['PowerPlantHealth'] as $ph) {
    //             $u = $ph['url_akses'] ?? null;
    //             if (!$u) continue;
        
    //             $mtMap[$u] = [
    //                 'mtbf' => $ph['mtbf'] ?? null,
    //                 'mttr' => $ph['mttr'] ?? null,
    //             ];
    //         }
    //     }
        
        
    //     $raw = $this->PowerPlantHealthByFilters($filters, $urlAksesPlant);
        
    //     if (!is_array($raw) || empty($raw['data'])) {
    //         $raw = ['data' => []];
    //     }
        
        
    //     // perhitungan yang terbaru
    //       // 2) Helper: ambil nilai terakhir yang tidak null (bulan terbaru yang sudah ada datanya)
    //   $avgNonNull = function (array $arr) {
    //         $sum = 0.0;
    //         $n   = 0;
        
    //         foreach ($arr as $v) {
    //             if ($v === null || $v === '') continue;
    //             $sum += (float) $v;
    //             $n++;
    //         }
        
    //         return ($n > 0) ? ($sum / $n) : 0.0;
    //     };

    //     // 3) Helper kategori -> multiplier (1, 0.8, 0.6, 0.4, 0.2)
    //     $catEA = function (float $ea) {
    //         if ($ea > 100) return 1.0;
    //         if ($ea >= 95 && $ea <= 100) return 0.8;
    //         if ($ea >= 90 && $ea < 95) return 0.6;
    //         if ($ea >= 85 && $ea < 90) return 0.4;
    //         return 0.2;
    //     };

    //     $catPR = function (float $prPctOfTarget) {
    //         // prPctOfTarget = (PR / targetPR) * 100
    //         if ($prPctOfTarget > 100) return 1.0;
    //         if ($prPctOfTarget >= 95 && $prPctOfTarget <= 100) return 0.8;
    //         if ($prPctOfTarget >= 90 && $prPctOfTarget < 95) return 0.6;
    //         if ($prPctOfTarget >= 85 && $prPctOfTarget < 90) return 0.4;
    //         return 0.2;
    //     };

    //     $catEAF = function (float $eaf) {
    //         if ($eaf == 100.0) return 1.0;
    //         if ($eaf >= 97 && $eaf < 100) return 0.8;
    //         if ($eaf >= 94 && $eaf < 97) return 0.6;
    //         if ($eaf >= 90 && $eaf < 94) return 0.4;
    //         return 0.2;
    //     };

    //     // 4) Bobot
    //     $W_EA  = 50;
    //     $W_PR  = 30;
    //     $W_EAF = 20;

    //     $plantHealth = [];

    //     if (!empty($raw['data'])) {
    //         foreach ($raw['data'] as $row) {

    //             $nama_project = $row['nama_project'] ?? '-';
    //             $initial = $row['initial'] ?? '-';
    //             $pv_system    = $row['pv_system'] ?? '-';
    //             $url_akses    = $row['url_akses'] ?? '-';
                

    //             // ambil bulan terbaru yang ada data
    //             $ea  = $avgNonNull($row['energy_achievement'] ?? []);
    //             $prAvg     = $avgNonNull($row['performance_ratio'] ?? []);
    //             $targetAvg = $avgNonNull($row['target_pr'] ?? []);
    //             $eaf = $avgNonNull($row['eaf'] ?? []);

    //             // result per komponen
    //             $resEA  = $W_EA  * $catEA($ea);
    //             if ($targetAvg > 0) {
    //                 $prPctOfTarget = ($prAvg / $targetAvg) * 100;   // % terhadap target
    //                 $resPR = $W_PR * $catPR($prPctOfTarget);
    //             } else {
    //                 $prPctOfTarget = null; // optional, kalau mau dipakai untuk debug
    //                 $resPR = 0;            // target invalid => PR score = 0
    //             }

    //             $resEAF = $W_EAF * $catEAF($eaf);

    //             // total plant health
    //             $score = round($resEA + $resPR + $resEAF, 2);
                
    //             $url = $row['url_akses'] ?? null;
    //             $mt  = ($url && isset($mtMap[$url])) ? $mtMap[$url] : ['mtbf' => null, 'mttr' => null];

    //             $plantHealth[] = [
    //                 'initial'      => $initial,
    //                 'nama_project' => $nama_project,
    //                 'pv_system'    => $pv_system,
    //                 'url_akses'    => $url_akses,
    //                 'energy_achievement' => round((float)$ea),
    //                 'pr'                 => round((float)$prAvg, 2),
    //                 'eaf'                => round((float)$eaf, 2),
    //                 'mtbf'               => isset($mt['mtbf']) ? round((float)$mt['mtbf'], 2) : null,
    //                 'mttr'               => isset($mt['mttr']) ? round((float)$mt['mttr'], 2) : null,
    //                 'plant_health'       => round((float)$score, 2),
    //             ];
    //         }
    //     }

    //     // 5) Sorting (misal paling buruk dulu)
    //     usort($plantHealth, function ($a, $b) {
    //         return $a['plant_health'] <=> $b['plant_health']; // asc
    //         // return $b['plant_health'] <=> $a['plant_health']; // desc (kalau mau terbaik dulu)
    //     });
        
       

    //     // 6) Inject ke view
    //     $data['plantHealthdatafix'] = $plantHealth;
        
    //     return view('v_list_plantHealth', $data);
    // }
    
    
    
    public function plantHealth()
    {
        $data['title'] = "Detail Power Plant Health";
        $data['side_title'] = "Dashboard";
    
        $filterBy  = $this->request->getPost('filter_by');
        $year      = $this->request->getPost('year');
        $startYear = $this->request->getPost('start_year');
        $endYear   = $this->request->getPost('end_year');
    
        if (empty($filterBy)) {
            $filterBy = 'Yearly';
        }
    
        $filters = [
            'start_month' => null,
            'end_month'   => null,
        ];
    
        if ($filterBy === 'Yearly') {
            $year = !empty($year) ? $year : date('Y');
    
            $filters['start_month'] = $year . '-01';
            $filters['end_month']   = $year . '-12';
        } elseif ($filterBy === 'Custom') {
            $startYear = !empty($startYear) ? $startYear : date('Y');
            $endYear   = !empty($endYear) ? $endYear : date('Y');
    
            if ($startYear > $endYear) {
                [$startYear, $endYear] = [$endYear, $startYear];
            }
    
            $filters['start_month'] = $startYear . '-01';
            $filters['end_month']   = $endYear . '-12';
        }
    
        $urlAksesPlant = 'all';
    
        $data['filterInfo'] = [
            'filter_by'  => $filterBy,
            'year'       => $filterBy === 'Yearly' ? $year : null,
            'start_year' => $filterBy === 'Custom' ? $startYear : null,
            'end_year'   => $filterBy === 'Custom' ? $endYear : null,
        ];
    
        $raw = $this->PowerPlantHealthcalculatedata($filters, $urlAksesPlant);
        if (!is_array($raw) || empty($raw['data'])) {
            $raw = ['data' => []];
        }
    
        // kategori EA
        $catEA = function (float $ea) {
            if ($ea > 100) return 1.0;
            if ($ea >= 95 && $ea <= 100) return 0.8;
            if ($ea >= 90 && $ea < 95) return 0.6;
            if ($ea >= 85 && $ea < 90) return 0.4;
            return 0.2;
        };
    
        // kategori PR
        $catPR = function (float $prPctOfTarget) {
            if ($prPctOfTarget > 100) return 1.0;
            if ($prPctOfTarget >= 95 && $prPctOfTarget <= 100) return 0.8;
            if ($prPctOfTarget >= 90 && $prPctOfTarget < 95) return 0.6;
            if ($prPctOfTarget >= 85 && $prPctOfTarget < 90) return 0.4;
            return 0.2;
        };
    
        // kategori EAF
        $catEAF = function (float $eaf) {
            if ($eaf == 100.0) return 1.0;
            if ($eaf >= 97 && $eaf < 100) return 0.8;
            if ($eaf >= 94 && $eaf < 97) return 0.6;
            if ($eaf >= 90 && $eaf < 94) return 0.4;
            return 0.2;
        };
    
        // bobot
        $W_EA  = 50;
        $W_PR  = 30;
        $W_EAF = 20;
    
        $plantHealth = [];
    
        if (!empty($raw['data'])) {
            foreach ($raw['data'] as $row) {
                $nama_project = $row['nama_project'] ?? '-';
                $initial      = $row['initial'] ?? '-';
                $pv_system    = $row['pv_system'] ?? '-';
                $url_akses    = $row['url_akses'] ?? '-';
    
                $ea        = (float) ($row['energy_achievement'] ?? 0);
                $prAvg     = (float) ($row['performance_ratio'] ?? 0);
                $targetAvg = (float) ($row['target_pr'] ?? 0);
                $eaf       = (float) ($row['eaf'] ?? 0);
    
                // scoring EA
                $resEA = $W_EA * $catEA($ea);
    
                // scoring PR
                if ($targetAvg > 0) {
                    $prPctOfTarget = ($prAvg / $targetAvg) * 100;
                    $resPR = $W_PR * $catPR($prPctOfTarget);
                } else {
                    $prPctOfTarget = null;
                    $resPR = 0;
                }
    
                // scoring EAF
                $resEAF = $W_EAF * $catEAF($eaf);
    
                // total plant health
                $score = round($resEA + $resPR + $resEAF, 2);
    
                $plantHealth[] = [
                    'initial'                => $initial,
                    'nama_project'           => $nama_project,
                    'pv_system'              => $pv_system,
                    'url_akses'              => $url_akses,
                    'total_energy_delivered' => round((float) ($row['total_energy_delivered'] ?? 0), 2),
                    'total_pln_target'       => (int) round((float) ($row['total_pln_target'] ?? 0)),
                    'energy_achievement'     => (int) round($ea),
                    'pr'                     => round($prAvg, 2),
                    'target_pr'              => round($targetAvg, 2),
                    'eaf'                    => round($eaf, 2),
                    'plant_health'           => round((float) $score, 2),
                ];
                
               
            }
        }
    
        // sorting: paling buruk dulu
        usort($plantHealth, function ($a, $b) {
            return $a['plant_health'] <=> $b['plant_health'];
        });
    
        $data['plantHealthdatafix'] = $plantHealth;
    
        return view('v_list_plantHealth', $data);
    }
    
    public function exportPlantHealth()
    {
        $filterBy  = $this->request->getGet('filter_by');
        $year      = $this->request->getGet('year');
        $startYear = $this->request->getGet('start_year');
        $endYear   = $this->request->getGet('end_year');
    
        if (empty($filterBy)) {
            $filterBy = 'Yearly';
        }
    
        $filters = [
            'start_month' => null,
            'end_month'   => null,
        ];
    
        if ($filterBy === 'Yearly') {
            $year = !empty($year) ? $year : date('Y');
    
            $filters['start_month'] = $year . '-01';
            $filters['end_month']   = $year . '-12';
        } elseif ($filterBy === 'Custom') {
            $startYear = !empty($startYear) ? $startYear : date('Y');
            $endYear   = !empty($endYear) ? $endYear : date('Y');
    
            if ($startYear > $endYear) {
                [$startYear, $endYear] = [$endYear, $startYear];
            }
    
            $filters['start_month'] = $startYear . '-01';
            $filters['end_month']   = $endYear . '-12';
        }
    
        $urlAksesPlant = 'all';
    
        $data['filterInfo'] = [
            'filter_by'  => $filterBy,
            'year'       => $filterBy === 'Yearly' ? $year : null,
            'start_year' => $filterBy === 'Custom' ? $startYear : null,
            'end_year'   => $filterBy === 'Custom' ? $endYear : null,
        ];
    
        // SATU SUMBER DATA SAJA
        $raw = $this->PowerPlantHealthcalculatedata($filters, $urlAksesPlant);
    
        if (!is_array($raw) || empty($raw['data'])) {
            $raw = ['data' => []];
        }
    
        $catEA = function (float $ea) {
            if ($ea > 100) return 1.0;
            if ($ea >= 95 && $ea <= 100) return 0.8;
            if ($ea >= 90 && $ea < 95) return 0.6;
            if ($ea >= 85 && $ea < 90) return 0.4;
            return 0.2;
        };
    
        $catPR = function (float $prPctOfTarget) {
            if ($prPctOfTarget > 100) return 1.0;
            if ($prPctOfTarget >= 95 && $prPctOfTarget <= 100) return 0.8;
            if ($prPctOfTarget >= 90 && $prPctOfTarget < 95) return 0.6;
            if ($prPctOfTarget >= 85 && $prPctOfTarget < 90) return 0.4;
            return 0.2;
        };
    
        $catEAF = function (float $eaf) {
            if ($eaf == 100.0) return 1.0;
            if ($eaf >= 97 && $eaf < 100) return 0.8;
            if ($eaf >= 94 && $eaf < 97) return 0.6;
            if ($eaf >= 90 && $eaf < 94) return 0.4;
            return 0.2;
        };
    
        $W_EA  = 50;
        $W_PR  = 30;
        $W_EAF = 20;
    
        $plantHealth = [];
    
        if (!empty($raw['data'])) {
            foreach ($raw['data'] as $row) {
                $nama_project = $row['nama_project'] ?? '-';
                $initial      = $row['initial'] ?? '-';
                $pv_system    = $row['pv_system'] ?? '-';
                $url_akses    = $row['url_akses'] ?? '-';
    
                $ea        = (float) ($row['energy_achievement'] ?? 0);
                $prAvg     = (float) ($row['performance_ratio'] ?? 0);
                $targetAvg = (float) ($row['target_pr'] ?? 0);
                $eaf       = (float) ($row['eaf'] ?? 0);
    
                $resEA = $W_EA * $catEA($ea);
    
                if ($targetAvg > 0) {
                    $prPctOfTarget = ($prAvg / $targetAvg) * 100;
                    $resPR = $W_PR * $catPR($prPctOfTarget);
                } else {
                    $resPR = 0;
                }
    
                $resEAF = $W_EAF * $catEAF($eaf);
                $score  = round($resEA + $resPR + $resEAF, 2);
    
                $plantHealth[] = [
                    'initial'                => $initial,
                    'nama_project'           => $nama_project,
                    'pv_system'              => $pv_system,
                    'url_akses'              => $url_akses,
                    'total_energy_delivered' => round((float) ($row['total_energy_delivered'] ?? 0), 2),
                    'total_pln_target'       => (int) round((float) ($row['total_pln_target'] ?? 0)),
                    'energy_achievement'     => (int) round($ea),
                    'pr'                     => round((float) $prAvg, 2),
                    'target_pr'              => round((float) $targetAvg, 2),
                    'eaf'                    => round((float) $eaf, 2),
                    'plant_health'           => round((float) $score, 2),
                ];
            }
        }
    
        usort($plantHealth, function ($a, $b) {
            return $a['plant_health'] <=> $b['plant_health'];
        });
    
        $data['plantHealthdatafix'] = $plantHealth;
    
        // title excel
        if ($filterBy === 'Custom') {
            $titleFilter = $startYear . ' - ' . $endYear;
            $filename = 'Plant_Health_List_' . $startYear . '_' . $endYear . '.xls';
        } else {
            $titleFilter = $year;
            $filename = 'Plant_Health_List_' . $year . '.xls';
        }
    
        $data['exportTitle'] = 'Plant Health List ' . $titleFilter;
    
        return $this->response
            ->setHeader('Content-Type', 'application/vnd-ms-excel')
            ->setHeader('Content-Disposition', "attachment; filename={$filename}")
            ->setBody(
                view('v_export_plant_health', $data)
            );
    }
    
    public function PowerPlantHealthByFilters(array $filters, string $url_akses = 'all'): array
    {
        // =============================
        // NORMALISASI FILTER BARU
        // =============================
        
        $startMonthStr = $filters['start_month'] ?? (date('Y') . '-01');
        $endMonthStr   = $filters['end_month'] ?? (date('Y') . '-12');
    
        if ($startMonthStr > $endMonthStr) {
            [$startMonthStr, $endMonthStr] = [$endMonthStr, $startMonthStr];
        }
    
        $startYear  = (int) substr($startMonthStr, 0, 4);
        $startMonth = (int) substr($startMonthStr, 5, 2);
    
        $endYear    = (int) substr($endMonthStr, 0, 4);
        $endMonth   = (int) substr($endMonthStr, 5, 2);
    
        // =============================
        // AMBIL LIST PROJECT
        // =============================
        $projects = ($url_akses === 'all')
            ? $this->ProjectModel->getAllProject()->getResultArray()
            : [$this->ProjectModel->getProjectByUrl($url_akses)];
    
        $labels = [];
        $result = [];
    
        $monthNames = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'May', 6 => 'Jun',
            7 => 'Jul', 8 => 'Aug', 9 => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Dec'
        ];
    
        foreach ($projects as $project) {
            if (!$project) continue;
    
            $nama_project = $project['nama_project'] ?? '-';
            $pv_system    = $project['pv_system'] ?? '-';
            $category     = $project['category'];
            $url          = $project['url_akses'];
            $initial      = $project['initial'] ?? $nama_project ?? $url;
    
            // $em = (float) ($project['efesiensi_modul'] ?? 0);
            $ma = (float) ($project['modul_area'] ?? 0);
    
            // =============================
            // HELPER: EA bulan berjalan pakai data HARIAN (MTD)
            // =============================
            $calcEaMtdDaily = function (string $url, int $y, int $monthNum) use ($category): float {    
                $mm = str_pad((string) $monthNum, 2, '0', STR_PAD_LEFT);
                $monthStr = "$y-$mm";
    
                $todayMonth = date('Y-m');
                $todayDay   = (int) date('d');
    
                $jmlHari  = jumlah_hari($monthStr);
                $limitDay = ($monthStr === $todayMonth) ? min($todayDay, $jmlHari) : $jmlHari;
    
                $clusters = $this->ProjectModel->getClusterByProject($url)->getResultArray();
    
                $sumYield  = 0.0;
                $sumTarget = 0.0;
    
                // =============================
                // SUM YIELD (harian)
                // =============================
                foreach ($clusters as $lc) {
                    $id_cluster = $lc['id_cluster'] ?? null;
                    if (!$id_cluster) continue;
    
                    $energy = $this->energyMonth($url, $monthStr, $id_cluster);
    
                    // $yr = (int) substr($monthStr, 0, 4);
    
                    // if ($yr < 2020) {
                    //     foreach ($energy as $e) {
                    //         $day = (int) date('d', strtotime($e['created']));
                    //         if ($day >= 1 && $day <= $limitDay) {
                    //             $sumYield += (float) ($e['energy_production'] ?? 0);
                    //         }
                    //     }
                    // } else {
                    //     foreach ($energy as $e) {
                    //         $day = (int) date('d', strtotime($e['date']));
                    //         if ($day < 1 || $day > $limitDay) continue;
    
                    //         $ex  = round((float) ($e['last_ex'] ?? 0), 2) - round((float) ($e['first_ex'] ?? 0), 2);
                    //         $im  = round((float) ($e['last_im'] ?? 0), 2) - round((float) ($e['first_im'] ?? 0), 2);
                    //         $fkm = (float) ($e['fkm_utama'] ?? 1);
    
                    //         $sumYield += (float) (($ex - $im) * $fkm);
                    //     }
                    // }
                    
                    foreach ($energy as $e) {
                        $sumYield += (float) ($e['energy_production'] ?? 0);;
                    }
                }
    
                // =============================
                // SUM TARGET (harian)
                // =============================
                // $target = $this->EnergyModel->targetMonth($url, $monthStr);
    
                // foreach ($target as $t) {
                //     $day = (int) date('d', strtotime($t['tahun']));
                //     if ($day >= 1 && $day <= $limitDay) {
                //         $sumTarget += (float) ($t['company_target'] ?? 0);
                //     }
                // }
                
                $target = $this->EnergyModel->targetMonth($url, $monthStr);

                foreach ($target as $t) {
                    $day = (int) date('d', strtotime($t['tahun']));
                    if ($day >= 1 && $day <= $limitDay) {
                
                        if ($category === 'IPP') {
                            $sumTarget += (float) ($t['company_target'] ?? 0);
                        } else {
                            $sumTarget += (float) ($t['pln_target'] ?? 0);
                        }
                
                    }
                }
                    
                return ($sumTarget > 0) ? round(($sumYield / $sumTarget) * 100, 2) : 0.0;
            };
    
            // =============================
            // HELPER: hitung 1 tahun full (12 bulan)
            // =============================
            // $calcOneYear = function (int $y) use ($url, $em, $ma, $calcEaMtdDaily, $pv_system, $category) {
            $calcOneYear = function (int $y) use ($url, $project, $ma, $calcEaMtdDaily, $pv_system, $category) {
                
                $moduleEfficiencyFromTable = $this->ProjectModel->getModuleEfficiencyByProjectYear($url, (string) $y);
                $em = is_numeric($moduleEfficiencyFromTable)
                    ? (float) $moduleEfficiencyFromTable
                    : (float) ($project['efesiensi_modul'] ?? 0);
    
                $currentYear  = (int) date('Y');
                $currentMonth = (int) date('n');
                $isThisYear   = ($y === $currentYear);
    
                $labelsYear = range(1, 12);
    
                $yieldData      = array_fill(0, 12, 0);
                $potentialsData = array_fill(0, 12, 0);
                $companyTarget  = array_fill(0, 12, 0);
    
                $achievementData = array_fill(0, 12, null);
                $prData          = array_fill(0, 12, null);
                $eafData         = array_fill(0, 12, null);
                $targetPrData    = array_fill(0, 12, null);
    
                $prRef = $this->EnergyModel->getTargetPrYear($url, $y);
                $targetPrValue = $prRef ? (float) $prRef['pr'] : 0;
    
                for ($i = 0; $i < 12; $i++) {
                    $monthNum = $i + 1;
                    if ($isThisYear && $monthNum > $currentMonth) {
                        $targetPrData[$i] = null;
                    } else {
                        $targetPrData[$i] = $targetPrValue;
                    }
                }
    
                // potentials
                $irradiance = $this->potentialsYear($url, $y);
    
                // production
                // $clusters = $this->ProjectModel->getClusterByProject($url)->getResultArray();
                // foreach ($clusters as $lc) {
                //     $id_cluster  = $lc['id_cluster'];
                //     $energy_year = $this->energyYear($url, $y, $id_cluster);
    
                //     foreach ($energy_year as $e) {
                //         $m  = (int) $e['month'];
                //         $mm = ($m < 10) ? '0' . $m : (string) $m;
    
                //         $month_konverter = date("$y-$mm");
                //         $cek_offset = energyOffsetMonth($month_konverter, $url, $id_cluster);
    
                //         $idx = array_search($m, $labelsYear);
                //         if ($idx === false) continue;
    
                //         if ($cek_offset === false) {
                //             $ex = round((float) $e['last_ex'], 2) - round((float) $e['first_ex'], 2);
                //             $im = round((float) $e['last_im'], 2) - round((float) $e['first_im'], 2);
                //             $real = (($ex - $im) * (float) $e['fkm_utama']);
                //             $yieldData[$idx] += $real;
                //         } else {
                //             $real = (float) $cek_offset['real'] * (float) $e['fkm_utama'];
                //             $yieldData[$idx] += $real;
                //         }
                //     }
                // }
                
                for ($monthNum = 1; $monthNum <= 12; $monthNum++) {
                    $idx = $monthNum - 1;
                    $yieldData[$idx] = $this->getDeliveredEnergyMonthWithToday($url, $y, $monthNum);
                }
                
                // for ($monthNum = 1; $monthNum <= 12; $monthNum++) {
                //     $idx = $monthNum - 1;
                
                //     // =============================
                //     // 🔥 KHUSUS HYBRID
                //     // =============================
                //     if ($pv_system === 'Hybrid') {
                
                //         $yieldData[$idx] = 0;
                
                //         $list_cluster = $this->ProjectModel->getClusterByProject($url)->getResultArray();
                
                //         foreach ($list_cluster as $lc2) {
                //             $data2 = $this->energyYear($url, $y, $lc2['id_cluster']);
                
                //             foreach ($data2 as $e) {
                
                //                 $m_val = (int)$e['month'];
                
                //                 // pastikan sesuai bulan
                //                 if ($m_val != $monthNum) continue;
                
                //                 $month = ($m_val < 10) ? '0' . $m_val : $m_val;
                //                 $month_konverter = "$y-$month";
                
                //                 $cek_offset = energyOffsetMonth($month_konverter, $url, $lc2['id_cluster']);
                
                //                 if ($cek_offset === false) {
                //                     $ex = round($e['last_ex'], 2) - round($e['first_ex'], 2);
                //                     $im = round($e['last_im'], 2) - round($e['first_im'], 2);
                //                     $real = ($ex - $im) * $e['fkm_utama'];
                //                 } else {
                //                     $real = $cek_offset['real'] * $e['fkm_utama'];
                //                 }
                
                //                 $yieldData[$idx] += round($real, 2);
                //             }
                //         }
                
                //     } 
                //     // =============================
                //     // 🔥 NON HYBRID (PAKAI EXISTING)
                //     // =============================
                //     else {
                //         $yieldData[$idx] = $this->getDeliveredEnergyMonthWithToday($url, $y, $monthNum);
                //     }
                   
                // }
                
             
    
                // potential
                foreach ($irradiance as $m => $val) {
                    $m = (int) $m;
                    $idx = array_search($m, $labelsYear);
                    if ($idx === false) continue;
                    $potentialsData[$idx] = (($ma * $em * (float) $val) / 1000);
                }
    
                // target (untuk achievement)
                // $target = $this->EnergyModel->targetYear($url, $y);
                // foreach ($target as $t) {
                //     $idx = array_search((int) $t['month'], $labelsYear);
                //     if ($idx === false) continue;
                //     $companyTarget[$idx] = round((float) $t['company_target'], 2);
                // }
                
                $target = $this->EnergyModel->targetYear($url, $y);

                foreach ($target as $t) {
                    $idx = array_search((int) $t['month'], $labelsYear);
                    if ($idx === false) continue;
                
                    if ($category === 'IPP') {
                        $companyTarget[$idx] = round((float) ($t['company_target'] ?? 0), 2);
                    } else {
                        $companyTarget[$idx] = round((float) ($t['pln_target'] ?? 0), 2);
                    }
                }
    
                // loop 12 bulan
                for ($i = 0; $i < 12; $i++) {
                    $monthNum = $i + 1;
    
                    if ($isThisYear && $monthNum > $currentMonth) {
                        $achievementData[$i] = null;
                        $prData[$i]          = null;
                        $eafData[$i]         = null;
                        continue;
                    }
    
                    $mm = str_pad((string) $monthNum, 2, '0', STR_PAD_LEFT);
                    $monthStr = "$y-$mm";
    
                    $del = (float) ($yieldData[$i] ?? 0);
                    $tgt = (float) ($companyTarget[$i] ?? 0);
                    $pot = (float) ($potentialsData[$i] ?? 0);
                    
                    
                    $achievementData[$i] = ($tgt > 0) ? round(($del / $tgt) * 100, 2) : 0;
                    
                    // $daysInMonth = jumlah_hari($monthStr);
                    // if ($isThisYear && $monthNum === $currentMonth && (int) date('d') < $daysInMonth) {
                    //     $achievementData[$i] = $calcEaMtdDaily($url, $y, $monthNum);
                    // }
    
                    $prData[$i] = ($pot > 0) ? round(($del / $pot) * 100, 2) : 0;
    
                    $foh = $this->EnergyModel->TripMonthCategory($url, $monthStr, 'FOH');
                    $moh = $this->EnergyModel->TripMonthCategory($url, $monthStr, 'MOH');
                    $poh = $this->EnergyModel->TripMonthCategory($url, $monthStr, 'POH');
    
                    $foh = $foh['total'] ?? 0;
                    $moh = $moh['total'] ?? 0;
                    $poh = $poh['total'] ?? 0;
    
                    $totalDays = jumlah_hari(date("$y-$mm"));
                    $ph = 12 * $totalDays;
                    $uh = $foh + $moh + $poh;
                    $ah = $ph - $uh;
    
                    $eafData[$i] = ($ph > 0) ? round(($ah / $ph) * 100, 2) : 0;
                }
    
                return [
                    'year'               => $y,
                    'energy_achievement' => $achievementData,
                    'performance_ratio'  => $prData,
                    'target_pr'          => $targetPrData,
                    'eaf'                => $eafData,
                    'yield_data'         => $yieldData,
                ];
            };
    
            // =============================
            // BUILD DATA SESUAI RANGE BARU
            // =============================
            if ($startYear === $endYear) {
                $one = $calcOneYear($startYear);
    
                $startIdx = $startMonth - 1;
                $len      = ($endMonth - $startMonth) + 1;
    
                $labelsLocal = [];
                for ($m = $startMonth; $m <= $endMonth; $m++) {
                    $labelsLocal[] = $monthNames[$m] ?? (string) $m;
                }
    
                if (empty($labels)) {
                    $labels = $labelsLocal;
                }
    
                $ea  = array_slice($one['energy_achievement'], $startIdx, $len);
                $pr  = array_slice($one['performance_ratio'],  $startIdx, $len);
                $tpr = array_slice($one['target_pr'],          $startIdx, $len);
                $eaf = array_slice($one['eaf'],                $startIdx, $len);
                $yield = array_slice($one['yield_data'],       $startIdx, $len);
    
                $result[] = [
                    'nama_project'       => $nama_project,
                    'pv_system'          => $pv_system,
                    'initial'            => $initial,
                    'url_akses'          => $url,
                    'energy_achievement' => $ea,
                    'performance_ratio'  => $pr,
                    'target_pr'          => $tpr,
                    'eaf'                => $eaf,
                    'yield_data'         => $yield,
                ];
    
                continue;
            }
    
            // =============================
            // MODE: lintas tahun
            // =============================
            $eaAll      = [];
            $prAll      = [];
            $tprAll     = [];
            $eafAll     = [];
            $labelsAll  = [];
            
            for ($y = $startYear; $y <= $endYear; $y++) {
                $one = $calcOneYear($y);
            
                foreach (range(1, 12) as $m) {
                    $labelsAll[] = $monthNames[$m] ?? (string) $m;
                }
            
                $eaAll  = array_merge($eaAll,  $one['energy_achievement']);
                $prAll  = array_merge($prAll,  $one['performance_ratio']);
                $tprAll = array_merge($tprAll, $one['target_pr']);
                $eafAll = array_merge($eafAll, $one['eaf']);
            }
            
            $startIdx = $startMonth - 1;
            $len = (($endYear - $startYear) * 12) + ($endMonth - $startMonth) + 1;
            
            $labelsLocal = array_slice($labelsAll, $startIdx, $len);
            
            if (empty($labels)) {
                $labels = $labelsLocal;
            }
            
            $ea  = array_slice($eaAll,  $startIdx, $len);
            $pr  = array_slice($prAll,  $startIdx, $len);
            $tpr = array_slice($tprAll, $startIdx, $len);
            $eaf = array_slice($eafAll, $startIdx, $len);
            
            $result[] = [
                'nama_project'       => $nama_project,
                'pv_system'          => $pv_system,
                'initial'            => $initial,
                'url_akses'          => $url,
                'energy_achievement' => $ea,
                'performance_ratio'  => $pr,
                'target_pr'          => $tpr,
                'eaf'                => $eaf,
            ];
        }
    
        return [
            'labels' => $labels,
            'data'   => $result,
        ];
    }
    private function getAveragePrRange($id_project, string $start_month, string $end_month): float
    {
    $projectQuery = $this->db->table('tb_project')
        ->select('id_project, nama_project, url_akses, initial')
        ->where('is_sesna', 1)
        ->orderBy('cod', 'ASC');

    if ($id_project !== 'all') {
        $projectQuery->where('id_project', $id_project);
    }

    $list_project = $projectQuery->get()->getResultArray();

    if (!$list_project) {
        return 0;
    }

    $buildMonthRange = function(string $startYM, string $endYM): array {
        $start = \DateTime::createFromFormat('Y-m-d', $startYM . '-01');
        $end   = \DateTime::createFromFormat('Y-m-d', $endYM . '-01');
        if (!$start || !$end) return [];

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

    $monthsYM = $buildMonthRange($start_month, $end_month);

    if (empty($monthsYM)) {
        return 0;
    }

    if (count($monthsYM) > 12) {
        $monthsYM = array_slice($monthsYM, 0, 12);
    }

    $yearsNeeded = array_values(array_unique(
        array_map(fn($ym) => (int) substr($ym, 0, 4), $monthsYM)
    ));

    $prValues = [];

    foreach ($list_project as $lp) {
        $monthly = [];

        foreach ($monthsYM as $ym) {
            $monthly[$ym] = [
                'delivered' => 0.0,
                'ep'        => 0.0,
                'pr'        => 0.0
            ];
        }

        $clusters = $this->db->table('tb_cluster_monitoring')
            ->where('kode_project', $lp['url_akses'])
            ->get()
            ->getResultArray();

        $irrCache = [];
         $moduleEfficiencyCache = [];
            $clusterPr = [];
        foreach ($clusters as $lc) {
            $id_cluster = $lc['id_cluster'];
                if ($lp['url_akses'] === '3huKI9') {
                    $before = $monthly;
                    $irrCache = [];
                }
            $ma = (float) $lc['modul_area'];

            $energyCache = [];

            foreach ($yearsNeeded as $yy) {
                if (!isset($energyCache[$yy])) {
                    $energyCache[$yy] = $this->energyYear($lp['url_akses'], $yy, $id_cluster);
                }

                foreach ($energyCache[$yy] as $e) {
                    $mInt = (int) $e['month'];
                    $mm   = str_pad($mInt, 2, '0', STR_PAD_LEFT);
                    $slot = $yy . '-' . $mm;

                    if (!isset($monthly[$slot])) continue;

                    $month_date = "$yy-$mm";

                    $cek_offset = energyOffsetMonth(
                        $month_date,
                        $lp['url_akses'],
                        $id_cluster
                    );

                    // if ($cek_offset === false) {
                    //     $ex   = round($e['last_ex'], 2) - round($e['first_ex'], 2);
                    //     $im   = round($e['last_im'], 2) - round($e['first_im'], 2);
                    //     $real = ($ex - $im) * $e['fkm_utama'];
                    // } else {
                    //     $real = $cek_offset['real'] * $e['fkm_utama'];
                    // }
                    
                    $real = (float) ($e['energy_production'] ?? 0);

                    $monthly[$slot]['delivered'] += round($real, 2);
                }

                if (!isset($irrCache[$yy])) {
                    $irrCache[$yy] = $this->potentialsYear($lp['url_akses'], $yy, $id_cluster);
                    if (!is_array($irrCache[$yy])) {
                        $irrCache[$yy] = [];
                    }
                }
                
                 if (!isset($moduleEfficiencyCache[$yy])) {
                    $moduleEfficiencyFromTable = $this->ProjectModel
                        ->getModuleEfficiencyByProjectYear($lp['url_akses'], $yy);

                    $moduleEfficiencyCache[$yy] = is_numeric($moduleEfficiencyFromTable)
                        ? (float) $moduleEfficiencyFromTable
                        : null;
                }

                $moduleEfficiency = $moduleEfficiencyCache[$yy];
                if ($moduleEfficiency === null) {
                    $moduleEfficiency = (float) ($lc['efesiensi_modul'] ?? 0);
                }


                foreach ($irrCache[$yy] as $m => $irr) {
                    $mm   = str_pad((int) $m, 2, '0', STR_PAD_LEFT);
                    $slot = $yy . '-' . $mm;

                    if (!isset($monthly[$slot])) continue;

                    // $ep = ($ma * $em * (float) $irr) / 1000;
                    $ep = ($ma * $moduleEfficiency * (float) $irr) / 1000;
                    $monthly[$slot]['ep'] += round($ep, 2);
                }
            }
                if ($lp['url_akses'] === '3huKI9') {
                    $this->collectVolexPr($clusterPr, $before, $monthly);
                }
            }

        foreach ($monthly as $slot => $v) {
    $pr = ($v['ep'] > 0) ? round(($v['delivered'] / $v['ep']) * 100, 2) : 0;
                if (!empty($clusterPr[$slot])) {
                    $pr = round(array_sum($clusterPr[$slot]) / count($clusterPr[$slot]), 2);
                }
    // invalid
    if ($pr > 100 || $pr < 0) {
        $pr = 0;
    }

    // skip 0
    if ($pr <= 0) {
        continue;
    }

    // khusus b7ZRTA: jangan hitung weekend / hari libur
    if ($lp['url_akses'] === 'b7ZRTA') {
        // ambil tanggal representatif dari slot bulan tsb
        // misalnya pakai tanggal 1 di bulan itu
        $slotDate = $slot . '-01';

        $dayOfWeek = date('N', strtotime($slotDate)); // 6=Sabtu, 7=Minggu
        $isWeekend = ($dayOfWeek == 6 || $dayOfWeek == 7);
        $isHoliday = hariLiburNasional($slotDate);

        if ($isWeekend || $isHoliday) {
            continue;
        }
    }

    $prValues[] = $pr;
    
  
}
    }

    return !empty($prValues)
        ? round(array_sum($prValues) / count($prValues), 2)
        : 0;
}

    public function PowerPlantHealthByMonthRange(string $start_month, string $end_month, string $url_akses = 'all'): array
    {
        // =============================
        // NORMALISASI RANGE
        // =============================
        $start = \DateTime::createFromFormat('Y-m-d', $start_month . '-01');
        $end   = \DateTime::createFromFormat('Y-m-d', $end_month . '-01');
    
        if (!$start || !$end) {
            return [];
        }
    
        if ($start > $end) {
            [$start, $end] = [$end, $start];
            [$start_month, $end_month] = [$end_month, $start_month];
        }
    
        // build range bulan inklusif
        $monthsYM = [];
        $cur = clone $start;
        while ($cur <= $end) {
            $monthsYM[] = $cur->format('Y-m');
            $cur->modify('+1 month');
        }
    
        // max 12 bulan
        if (count($monthsYM) > 12) {
            $monthsYM = array_slice($monthsYM, 0, 12);
        }
    
        // =============================
        // AMBIL LIST PROJECT
        // =============================
        $projects = ($url_akses === 'all')
            ? $this->ProjectModel->getAllProject()->getResultArray()
            : [$this->ProjectModel->getProjectByUrl($url_akses)];
    
        if (empty($projects)) {
            return [];
        }
    
        // =============================
        // HELPER
        // =============================
        $avgNonNull = function (array $arr): float {
            $sum = 0.0;
            $n   = 0;
    
            foreach ($arr as $v) {
                if ($v === null || $v === '') {
                    continue;
                }
                $sum += (float) $v;
                $n++;
            }
    
            return $n > 0 ? round($sum / $n, 2) : 0.0;
        };
    
        $firstNonNull = function (array $arr): float {
            foreach ($arr as $v) {
                if ($v !== null && $v !== '') {
                    return round((float) $v, 2);
                }
            }
            return 0.0;
        };
    
        // EA bulan berjalan pakai MTD daily, sama seperti acuan lama
        $calcEaMtdDaily = function (string $url, int $y, int $monthNum): float {
            $mm = str_pad((string)$monthNum, 2, '0', STR_PAD_LEFT);
            $monthStr = "$y-$mm";
    
            $todayMonth = date('Y-m');
            $todayDay   = (int) date('d');
    
            $jmlHari  = jumlah_hari($monthStr);
            $limitDay = ($monthStr === $todayMonth) ? min($todayDay, $jmlHari) : $jmlHari;
    
            $clusters = $this->ProjectModel->getClusterByProject($url)->getResultArray();
    
            $sumYield  = 0.0;
            $sumTarget = 0.0;
    
            foreach ($clusters as $lc) {
                $id_cluster = $lc['id_cluster'] ?? null;
                if (!$id_cluster) {
                    continue;
                }
    
                $energy = $this->energyMonth($url, $monthStr, $id_cluster);
                // $yr = (int) substr($monthStr, 0, 4);
    
                // if ($yr < 2020) {
                //     foreach ($energy as $e) {
                //         $day = (int) date('d', strtotime($e['created']));
                //         if ($day >= 1 && $day <= $limitDay) {
                //             $sumYield += (float) ($e['energy_production'] ?? 0);
                //         }
                //     }
                // } else {
                //     foreach ($energy as $e) {
                //         $day = (int) date('d', strtotime($e['date']));
                //         if ($day < 1 || $day > $limitDay) {
                //             continue;
                //         }
    
                //         $ex  = round((float)($e['last_ex'] ?? 0), 2) - round((float)($e['first_ex'] ?? 0), 2);
                //         $im  = round((float)($e['last_im'] ?? 0), 2) - round((float)($e['first_im'] ?? 0), 2);
                //         $fkm = (float)($e['fkm_utama'] ?? 1);
    
                //         $sumYield += (float)(($ex - $im) * $fkm);
                //     }
                // }
                
                foreach ($energy as $e) {
                    $sumYield += (float) ($e['energy_production'] ?? 0);;
                }
            }
    
            $target = $this->EnergyModel->targetMonth($url, $monthStr);
    
            foreach ($target as $t) {
                $day = (int) date('d', strtotime($t['tahun']));
                if ($day >= 1 && $day <= $limitDay) {
                    $sumTarget += (float) ($t['company_target'] ?? 0);
                }
            }
    
            return ($sumTarget > 0) ? round(($sumYield / $sumTarget) * 100, 2) : 0.0;
        };
    
        // =============================
        // KATEGORI SCORE
        // =============================
        $catEA = function (float $ea) {
            if ($ea > 100) return 1.0;
            if ($ea >= 95 && $ea <= 100) return 0.8;
            if ($ea >= 90 && $ea < 95) return 0.6;
            if ($ea >= 85 && $ea < 90) return 0.4;
            return 0.2;
        };
    
        $catPR = function (float $prPctOfTarget) {
            if ($prPctOfTarget > 100) return 1.0;
            if ($prPctOfTarget >= 95 && $prPctOfTarget <= 100) return 0.8;
            if ($prPctOfTarget >= 90 && $prPctOfTarget < 95) return 0.6;
            if ($prPctOfTarget >= 85 && $prPctOfTarget < 90) return 0.4;
            return 0.2;
        };
    
        $catEAF = function (float $eaf) {
            if ($eaf == 100.0) return 1.0;
            if ($eaf >= 97 && $eaf < 100) return 0.8;
            if ($eaf >= 94 && $eaf < 97) return 0.6;
            if ($eaf >= 90 && $eaf < 94) return 0.4;
            return 0.2;
        };
    
        $W_EA  = 50;
        $W_PR  = 30;
        $W_EAF = 20;
    
        $result = [];
    
        $currentYear  = (int) date('Y');
        $currentMonth = (int) date('n');
        $currentDay   = (int) date('d');
    
        // =============================
        // LOOP PROJECT
        // =============================
        foreach ($projects as $project) {
            if (!$project) {
                continue;
            }
    
            $project_name = $project['nama_project'] ?? '-';
            $url          = $project['url_akses'] ?? null;
            $initial      = $project['initial'] ?? $project_name;
    
            if (empty($url)) {
                continue;
            }
    
            $emProject = (float) ($project['efesiensi_modul'] ?? 0);
            $maProject = (float) ($project['modul_area'] ?? 0);
    
            $clusters = $this->ProjectModel->getClusterByProject($url)->getResultArray();
    
            $eaValues       = [];
            $prValues       = [];
            $eafValues      = [];
            $targetPrValues = [];
    
            foreach ($monthsYM as $ym) {
                $y  = (int) substr($ym, 0, 4);
                $m  = (int) substr($ym, 5, 2);
                $mm = str_pad((string) $m, 2, '0', STR_PAD_LEFT);
    
                $monthStr = $y . '-' . $mm;
    
                // =========================================
                // Skip future month pada tahun berjalan
                // sama seperti acuan lama
                // =========================================
                if ($y === $currentYear && $m > $currentMonth) {
                    $targetPrValues[] = null;
                    $eaValues[]       = null;
                    $prValues[]       = null;
                    $eafValues[]      = null;
                    continue;
                }
    
                // =============================
                // TARGET PR
                // =============================
                $prRef = $this->EnergyModel->getTargetPrYear($url, $y);
                $targetPrValue = $prRef ? (float)($prRef['pr'] ?? 0) : 0;
                $targetPrValues[] = $targetPrValue;
    
                // =============================
                // ENERGY DELIVERED
                // =============================
                $delivered = 0.0;
    
                foreach ($clusters as $cluster) {
                    $id_cluster = $cluster['id_cluster'] ?? null;
                    if (!$id_cluster) {
                        continue;
                    }
    
                    $energyYear = $this->energyYear($url, $y, $id_cluster);
    
                    foreach ($energyYear as $e) {
                        if ((int) ($e['month'] ?? 0) !== $m) {
                            continue;
                        }
    
                        // $cek_offset = energyOffsetMonth($monthStr, $url, $id_cluster);
    
                        // if ($cek_offset === false) {
                        //     $ex  = round((float) ($e['last_ex'] ?? 0), 2) - round((float) ($e['first_ex'] ?? 0), 2);
                        //     $im  = round((float) ($e['last_im'] ?? 0), 2) - round((float) ($e['first_im'] ?? 0), 2);
                        //     $fkm = (float) ($e['fkm_utama'] ?? 1);
                        //     $real = ($ex - $im) * $fkm;
                        // } else {
                        //     $real = (float) ($cek_offset['real'] ?? 0) * (float) ($e['fkm_utama'] ?? 1);
                        // }
                        
                        $real = (float) ($e['energy_production'] ?? 0);
    
                        $delivered += round($real, 2);
                    }
                }
    
                // =============================
                // ENERGY POTENTIAL
                // =============================
                $potential = 0.0;
                $irradiance = $this->potentialsYear($url, $y);
    
                if (!empty($irradiance[$m])) {
                    $potential = (($maProject * $emProject * (float) $irradiance[$m]) / 1000);
                }
    
                // =============================
                // COMPANY TARGET / EA
                // =============================
                $companyTarget = 0.0;
                $targetRows = $this->EnergyModel->targetYear($url, $y);
    
                foreach ($targetRows as $t) {
                    if ((int) ($t['month'] ?? 0) === $m) {
                        $companyTarget = round((float) ($t['company_target'] ?? 0), 2);
                        break;
                    }
                }
    
                $eaMonth = ($companyTarget > 0)
                    ? round(($delivered / $companyTarget) * 100, 2)
                    : 0.0;
    
                // override bulan berjalan pakai MTD daily
                $daysInMonth = jumlah_hari($monthStr);
                if ($y === $currentYear && $m === $currentMonth && $currentDay < $daysInMonth) {
                    $eaMonth = $calcEaMtdDaily($url, $y, $m);
                }
    
                // =============================
                // PR
                // =============================
                $prMonth = ($potential > 0)
                    ? round(($delivered / $potential) * 100, 2)
                    : 0.0;
    
                // =============================
                // EAF
                // =============================
                $foh = $this->EnergyModel->TripMonthCategory($url, $monthStr, 'FOH');
                $moh = $this->EnergyModel->TripMonthCategory($url, $monthStr, 'MOH');
                $poh = $this->EnergyModel->TripMonthCategory($url, $monthStr, 'POH');
    
                $fohVal = (float) ($foh['total'] ?? 0);
                $mohVal = (float) ($moh['total'] ?? 0);
                $pohVal = (float) ($poh['total'] ?? 0);
    
                $ph = 12 * $daysInMonth;
                $uh = $fohVal + $mohVal + $pohVal;
                $ah = $ph - $uh;
    
                $eafMonth = ($ph > 0)
                    ? round(($ah / $ph) * 100, 2)
                    : 0.0;
    
                $eaValues[]  = $eaMonth;
                $prValues[]  = $prMonth;
                $eafValues[] = $eafMonth;
            }
    
            // =============================
            // AVERAGE PER PROJECT
            // =============================
            $eaAvg    = $avgNonNull($eaValues);
            $prAvg    = $avgNonNull($prValues);
            $eafAvg   = $avgNonNull($eafValues);
            $targetPr = $firstNonNull($targetPrValues);
    
            // =============================
            // SCORING
            // =============================
            $resEA = $W_EA * $catEA($eaAvg);
    
            if ($targetPr > 0) {
                $prPctOfTarget = ($prAvg / $targetPr) * 100;
                $resPR = $W_PR * $catPR($prPctOfTarget);
            } else {
                $resPR = 0;
            }
    
            $resEAF = $W_EAF * $catEAF($eafAvg);
    
            $score = round($resEA + $resPR + $resEAF, 2);
    
            $result[] = [
                'project_name' => $project_name,
                'url_akses' => $url,
                'initial'      => $initial,
                'ea'           => round($eaAvg, 2),
                'pr'           => round($prAvg, 2),
                'eaf'          => round($eafAvg, 2),
                'target_pr'    => round($targetPr, 2),
                'plant_health' => round($score, 2),
            ];
        }
    
        usort($result, function ($a, $b) {
            return $a['plant_health'] <=> $b['plant_health'];
        });
    
        return $result;
    }

    public function getAccumulativeAchievementByRange($url, string $start_month, string $end_month)
    {
        // =========================================
        // NORMALISASI RANGE ENERGY (sesuai filter)
        // =========================================
        $start = \DateTime::createFromFormat('Y-m-d', $start_month . '-01');
        $end   = \DateTime::createFromFormat('Y-m-d', $end_month . '-01');
    
        if (!$start || !$end) {
            return [
                'accumulative_total_e'               => rupiah2(0),
                'accumulative_company_target'        => rupiah2(0),
                'accumulative_company_percent'       => 0,
                'accumulative_company_remaining'     => 100,
                'accumulative_pln_target'            => rupiah2(0),
                'accumulative_pln_percent'           => 0,
                'accumulative_pln_remaining'         => 100,
            ];
        }
    
        if ($start > $end) {
            [$start, $end] = [$end, $start];
            [$start_month, $end_month] = [$end_month, $start_month];
        }
    
        // =========================================
        // HELPER BUILD RANGE BULAN
        // =========================================
        $buildMonthRange = function (\DateTime $startDate, \DateTime $endDate): array {
            $out = [];
            $cur = clone $startDate;
    
            while ($cur <= $endDate) {
                $out[] = $cur->format('Y-m');
                $cur->modify('+1 month');
            }
    
            return $out;
        };
    
        // =========================================
        // RANGE ENERGY = SESUAI FILTER
        // =========================================
        $energyMonths = $buildMonthRange($start, $end);
    
        // =========================================
        // RANGE TARGET = START MONTH + 11 BULAN
        // total 12 bulan inklusif
        // =========================================
        $targetStart = clone $start;
        $targetEnd   = clone $start;
        $targetEnd->modify('+11 month');
    
        $targetMonths = $buildMonthRange($targetStart, $targetEnd);
    
        // =========================================
        // PROJECT LIST
        // =========================================
        $projectQuery = $this->db->table('tb_project')
            ->select('id_project, url_akses')
            ->where('is_sesna', 1);
    
        if ($url !== 'all') {
            $projectQuery->where('url_akses', $url);
        }
    
        $projects = $projectQuery->get()->getResultArray();
    
        // =========================================
        // INIT TOTAL
        // =========================================
        $total_e              = 0;
        $company_target_total = 0;
        $pln_target_total     = 0;
    
        // =========================================
        // LOOP PROJECT
        // =========================================
        foreach ($projects as $project) {
            $project_url = $project['url_akses'];
    
            // =====================================================
            // 1. TARGET: dihitung dari start_month sampai 12 bulan
            // =====================================================
            foreach ($targetMonths as $ym) {
                $target = $this->TargetModel
                    ->getMonthlyTarget($project_url, $ym)
                    ->getRowArray();
    
                $company_target_total += (float) ($target['total_company'] ?? 0);
                $pln_target_total     += (float) ($target['total_pln'] ?? 0);
            }
    
            // =====================================================
            // 2. ENERGY: dihitung hanya dari start_month - end_month
            // =====================================================
            $list_cluster = $this->ProjectModel
                ->getClusterByProject($project_url)
                ->getResultArray();
    
            // kelompokkan energy range berdasarkan tahun biar efisien
            $yearsNeeded = array_values(array_unique(array_map(function ($ym) {
                return (int) substr($ym, 0, 4);
            }, $energyMonths)));
    
            foreach ($list_cluster as $cluster) {
                $id_cluster = $cluster['id_cluster'];
    
                foreach ($yearsNeeded as $year) {
                    // $energy = $this->EnergyModel->getEnergyMonthlyList($project_url, $year, $id_cluster);
    
                    // foreach ($energy as $e) {
                    //     $month = str_pad($e['month'], 2, '0', STR_PAD_LEFT);
                    //     $month_converter = $year . '-' . $month;
    
                    //     if (!in_array($month_converter, $energyMonths, true)) {
                    //         continue;
                    //     }
    
                    //     $cek_offset = energyOffsetMonth(
                    //         $month_converter,
                    //         $project_url,
                    //         $id_cluster
                    //     );
    
                    //     if ($cek_offset === false) {
                    //         $ex = round((float)$e['last_ex'], 2) - round((float)$e['first_ex'], 2);
                    //         $im = round((float)$e['last_im'], 2) - round((float)$e['first_im'], 2);
                    //         $real = ($ex - $im) * (float) $e['fkm_utama'];
                    //     } else {
                    //         $real = (float)$cek_offset['real'] * (float) $e['fkm_utama'];
                    //     }
    
                    //     $total_e += round($real, 2);
                    // }
                    
                    $energy =  $this->energyYear($project_url, $year, $cluster['id_cluster']);;

                    foreach ($energy as $e) {
    
                        $month = str_pad($e['month'], 2, '0', STR_PAD_LEFT);
                        $month_converter = "$year-$month";
    
                        // $cek_offset = energyOffsetMonth(
                        //     $month_converter,
                        //     $project_url,
                        //     $cluster['id_cluster']
                        // );
    
                        // if ($cek_offset === false) {
                        //     $ex = round($e['last_ex'], 2) - round($e['first_ex'], 2);
                        //     $im = round($e['last_im'], 2) - round($e['first_im'], 2);
                        //     $real = ($ex - $im) * (float) $e['fkm_utama'];
                        // } else {
                        //     $real = $cek_offset['real'] * (float) $e['fkm_utama'];
                        // }
                        
                        $real = (float) ($e['energy_production'] ?? 0);
    
    
                        $total_e += round($real, 2);
                    }
                }
            }
        }
    
        // =========================================
        // PERCENTAGE
        // percent = energy(filter range) / target(12 bulan dari start)
        // =========================================
        $company_percent = $company_target_total > 0
            ? round(($total_e / $company_target_total) * 100, 1)
            : 0;
    
        $pln_percent = $pln_target_total > 0
            ? round(($total_e / $pln_target_total) * 100, 1)
            : 0;
    
        // $company_percent = min($company_percent, 100);
        // $pln_percent     = min($pln_percent, 100);
    
        // =========================================
        // RETURN
        // =========================================
        return [
            'accumulative_total_e'               => rupiah2($total_e),
    
            'accumulative_company_target'        => rupiah2($company_target_total),
            'accumulative_company_percent'       => $company_percent,
            'accumulative_company_remaining'     => max(0, round(100 - $company_percent, 1)),
    
            'accumulative_pln_target'            => rupiah2($pln_target_total),
            'accumulative_pln_percent'           => $pln_percent,
            'accumulative_pln_remaining'         => max(0, round(100 - $pln_percent, 1)),
        ];
    }


    // private function getRealtimeEnergyOneDay(string $url, string $date): float
    // {
    //     $clusters = $this->ProjectModel->getClusterByProject($url)->getResultArray();
    //     $sumRealtime = 0.0;
    
    //     foreach ($clusters as $cluster) {
    //         $id_cluster = $cluster['id_cluster'] ?? null;
    //         if (!$id_cluster) {
    //             continue;
    //         }
    
    //         $rows = $this->EnergyModel->realEnergyRealtimeOneDay($url, $date, $id_cluster)->getResultArray();
    
    //         foreach ($rows as $row) {
    //             $ex  = round((float) ($row['last_ex'] ?? 0), 2) - round((float) ($row['first_ex'] ?? 0), 2);
    //             $im  = round((float) ($row['last_im'] ?? 0), 2) - round((float) ($row['first_im'] ?? 0), 2);
    //             $fkm = (float) ($row['fkm_utama'] ?? 1);
    
    //             $sumRealtime += (($ex - $im) * $fkm);
    //         }
    //     }
    
    //     return round($sumRealtime, 2);
    // }
    
    
    private function getRealtimeEnergyOneDay(string $url, string $date, $selectedCluster = null): float
    {
        $clusters = $this->ProjectModel->getClusterByProject($url)->getResultArray();
        $sumRealtime = 0.0;
    
        foreach ($clusters as $cluster) {
            $id_cluster = $cluster['id_cluster'] ?? null;
            if ($url === '3huKI9' && in_array((string) $selectedCluster, ['14', '15'], true)
                && (int) $selectedCluster !== (int) $id_cluster) {
                continue;
            }
            if (!$id_cluster) {
                continue;
            }
    
            $rows = $this->EnergyModel
                ->realEnergyRealtimeOneDay($url, $date, $id_cluster)
                ->getResultArray();
    
            foreach ($rows as $row) {
    
                $cek_offset = energyOffset($date, $url, $id_cluster);
    
                if ($cek_offset === false) {
                    // HITUNGAN BAWAAN, TIDAK DIUBAH
                    $ex  = round((float) ($row['last_ex'] ?? 0), 2) - round((float) ($row['first_ex'] ?? 0), 2);
                    $im  = round((float) ($row['last_im'] ?? 0), 2) - round((float) ($row['first_im'] ?? 0), 2);
                    $fkm = (float) ($row['fkm_utama'] ?? 1);
    
                    $sumRealtime += (($ex - $im) * $fkm);
                } else {
                    // JIKA ADA OFFSET
                    $fkm = (float) ($row['fkm_utama'] ?? 1);
    
                    $sumRealtime += ((float) $cek_offset['real'] * $fkm);
                }
            }
        }
    
        return round($sumRealtime, 2);
    }
    
    private function getDeliveredEnergyMonthWithToday(string $url, int $year, int $monthNum): float
    {
        $mm = str_pad((string) $monthNum, 2, '0', STR_PAD_LEFT);
        $monthStr = $year . '-' . $mm;
    
        // ambil total summary energy bulanan
        $summary = $this->EnergyModel->summaryEnergyMonth($url, $monthStr);
        $summaryTotal = (float) ($summary['energy_production'] ?? 0);
    
        // default tambahan realtime = 0
        $realtimeToday = 0.0;
    
        // hanya tambahkan jika month yang sedang dihitung = bulan hari ini
        $todayMonth = date('Y-m');
        if ($monthStr === $todayMonth) {
            $todayDate = date('Y-m-d');
            $realtimeToday = $this->getRealtimeEnergyOneDay($url, $todayDate);
        }
    
        return round($summaryTotal + $realtimeToday, 2);
    }
    
    
    public function PowerPlantHealthDailyEnergyJson(array $filters, string $url_akses = 'all'): array
    {
        $startMonthStr = $filters['start_month'] ?? (date('Y') . '-01');
        $endMonthStr   = $filters['end_month'] ?? (date('Y') . '-12');
    
        if ($startMonthStr > $endMonthStr) {
            [$startMonthStr, $endMonthStr] = [$endMonthStr, $startMonthStr];
        }
    
        $projects = ($url_akses === 'all')
            ? $this->ProjectModel->getAllProject()->getResultArray()
            : [$this->ProjectModel->getProjectByUrl($url_akses)];
    
        if (!$projects) {
            return [
                'filters' => [
                    'start_month' => $startMonthStr,
                    'end_month'   => $endMonthStr,
                ],
                'data' => []
            ];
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
    
            $months = [];
            $cur = clone $start;
    
            while ($cur <= $end) {
                $months[] = $cur->format('Y-m');
                $cur->modify('+1 month');
            }
    
            return $months;
        };
    
        $months = $buildMonthRange($startMonthStr, $endMonthStr);
        $today  = date('Y-m-d');
        $result = [];
        
        
    
        foreach ($projects as $project) {
            if (!$project || empty($project['url_akses'])) {
                continue;
            }
    
            $url  = $project['url_akses'];
            $nama = $project['nama_project'] ?? '-';
    
            $clusters = $this->ProjectModel->getClusterByProject($url)->getResultArray();
    
            $totalEnergyDelivered = 0.0;
            $totalPlnTarget       = 0.0;
    
            foreach ($months as $month) {
                $year = (int) substr($month, 0, 4);
    
                // =========================
                // ENERGY DELIVERED
                // =========================
                foreach ($clusters as $lc) {
                    $id_cluster = $lc['id_cluster'] ?? null;
                    if (!$id_cluster) {
                        continue;
                    }
    
                    // $energyRows = $this->energyMonth($url, $month, $id_cluster);
                    $energyRows = $this->EnergyModel->summaryEnergy($url, $month, $id_cluster);
                    
                    foreach ($energyRows as $e) {
                        $totalEnergyDelivered += (float) ($e['energy_production'] ?? 0);
                    }
                    // if ($year < 2020) {
                    //     foreach ($energyRows as $e) {
                    //         $totalEnergyDelivered += (float) ($e['energy_production'] ?? 0);
                    //     }
                    // } else {
                    //     foreach ($energyRows as $e) {
                    //         $ex   = (float) ($e['last_ex'] ?? 0) - (float) ($e['first_ex'] ?? 0);
                    //         $im   = (float) ($e['last_im'] ?? 0) - (float) ($e['first_im'] ?? 0);
                    //         $fkm  = (float) ($e['fkm_utama'] ?? 1);
                    //         $real = ($ex - $im) * $fkm;
    
                    //         $totalEnergyDelivered += $real;
                    //     }
                    // }
                }
    
                // =========================
                // PLN TARGET sampai hari ini
                // =========================
                $targetRows = $this->EnergyModel->targetMonth($url, $month);
                foreach ($targetRows as $t) {
                    $dateTarget = date('Y-m-d', strtotime($t['tahun']));
    
                    if ($dateTarget <= $today) {
                        $totalPlnTarget += (float) ($t['pln_target'] ?? 0);
                    }
                }
            }
    
            $energyAchievement = 0;
            if ($totalPlnTarget > 0) {
                $energyAchievement = ($totalEnergyDelivered / $totalPlnTarget) * 100;
            }
    
            $result[] = [
                'nama_project'           => $nama,
                'url_akses'              => $url,
                'total_energy_delivered' => round($totalEnergyDelivered, 2),
                'total_pln_target'       => (int) round($totalPlnTarget),
                'energy_achievement'     => (int) round($energyAchievement),
            ];
        }
    
        return [
            'filters' => [
                'start_month' => $startMonthStr,
                'end_month'   => $endMonthStr,
                'today'       => $today,
            ],
            'data' => $result,
        ];
    }
    
    
    
    
    //  ini buat test data 
    
    
    public function PowerPlantHealthcalculatedata(array $filters, string $url_akses = 'plnWairbleler'): array
    {
        // =============================
        // NORMALISASI FILTER
        // =============================
        $startMonthStr = $filters['start_month'] ?? (date('Y') . '-01');
        $endMonthStr   = $filters['end_month'] ?? (date('Y') . '-12');
    
        if ($startMonthStr > $endMonthStr) {
            [$startMonthStr, $endMonthStr] = [$endMonthStr, $startMonthStr];
        }
    
        $startYear  = (int) substr($startMonthStr, 0, 4);
        $startMonth = (int) substr($startMonthStr, 5, 2);
    
        $endYear    = (int) substr($endMonthStr, 0, 4);
        $endMonth   = (int) substr($endMonthStr, 5, 2);
    
        $today = date('Y-m-d');
    
        // =============================
        // AMBIL LIST PROJECT
        // =============================
        $projects = ($url_akses === 'all')
            ? $this->ProjectModel->getAllProject()->getResultArray()
            : [$this->ProjectModel->getProjectByUrl($url_akses)];
            
       
    
        if (!$projects) {
            return [
                'filters' => [
                    'start_month' => $startMonthStr,
                    'end_month'   => $endMonthStr,
                    'today'       => $today,
                ],
                'data' => []
            ];
        }
    
        $result = [];
    
        $monthNames = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'May', 6 => 'Jun',
            7 => 'Jul', 8 => 'Aug', 9 => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Dec'
        ];
    
        foreach ($projects as $project) {
            if (!$project || empty($project['url_akses'])) {
                continue;
            }
    
            $nama_project = $project['nama_project'] ?? '-';
            $pv_system    = $project['pv_system'] ?? '-';
            $category     = $project['category'] ?? '';
            $url          = $project['url_akses'];
            $initial      = $project['initial'] ?? $nama_project ?? $url;
            $ma           = (float) ($project['modul_area'] ?? 0);
    
            // =============================
            // HELPER: hitung 1 tahun full untuk PR / Target PR / EAF
            // =============================
            $calcOneYear = function (int $y) use ($url, $project, $ma, $pv_system, $category) {
                $moduleEfficiencyFromTable = $this->ProjectModel->getModuleEfficiencyByProjectYear($url, (string) $y);
                $em = is_numeric($moduleEfficiencyFromTable)
                    ? (float) $moduleEfficiencyFromTable
                    : (float) ($project['efesiensi_modul'] ?? 0);
    
                $currentYear  = (int) date('Y');
                $currentMonth = (int) date('n');
                $isThisYear   = ($y === $currentYear);
    
                $labelsYear = range(1, 12);
    
                $yieldData      = array_fill(0, 12, 0);
                $potentialsData = array_fill(0, 12, 0);
                $companyTarget  = array_fill(0, 12, 0);
    
                $achievementData = array_fill(0, 12, null);
                $prData          = array_fill(0, 12, null);
                $eafData         = array_fill(0, 12, null);
                $targetPrData    = array_fill(0, 12, null);
    
                $prRef = $this->EnergyModel->getTargetPrYear($url, $y);
                $targetPrValue = $prRef ? (float) $prRef['pr'] : 0;
    
                for ($i = 0; $i < 12; $i++) {
                    $monthNum = $i + 1;
                    if ($isThisYear && $monthNum > $currentMonth) {
                        $targetPrData[$i] = null;
                    } else {
                        $targetPrData[$i] = $targetPrValue;
                    }
                }
    
                // potentials
                $irradiance = $this->potentialsYear($url, $y);
    
                // production
                for ($monthNum = 1; $monthNum <= 12; $monthNum++) {
                    $idx = $monthNum - 1;
                    $yieldData[$idx] = $this->getDeliveredEnergyMonthWithToday($url, $y, $monthNum);
                }
    
                // potential
                foreach ($irradiance as $m => $val) {
                    $m = (int) $m;
                    $idx = array_search($m, $labelsYear);
                    if ($idx === false) continue;
                    $potentialsData[$idx] = (($ma * $em * (float) $val) / 1000);
                }
    
                // target achievement bulanan
                $target = $this->EnergyModel->targetYear($url, $y);
                foreach ($target as $t) {
                    $idx = array_search((int) $t['month'], $labelsYear);
                    if ($idx === false) continue;
    
                    $companyTarget[$idx] = round((float) ($t['pln_target'] ?? 0), 2);
                    
                }
    
                // loop 12 bulan
                for ($i = 0; $i < 12; $i++) {
                    $monthNum = $i + 1;
    
                    if ($isThisYear && $monthNum > $currentMonth) {
                        $achievementData[$i] = null;
                        $prData[$i]          = null;
                        $eafData[$i]         = null;
                        continue;
                    }
    
                    $mm = str_pad((string) $monthNum, 2, '0', STR_PAD_LEFT);
                    $monthStr = "$y-$mm";
    
                    $del = (float) ($yieldData[$i] ?? 0);
                    $tgt = (float) ($companyTarget[$i] ?? 0);
                    $pot = (float) ($potentialsData[$i] ?? 0);
    
                    $achievementData[$i] = ($tgt > 0) ? round(($del / $tgt) * 100, 2) : 0;
                    $prData[$i]          = ($pot > 0) ? round(($del / $pot) * 100, 2) : 0;
    
                    $foh = $this->EnergyModel->TripMonthCategory($url, $monthStr, 'FOH');
                    $moh = $this->EnergyModel->TripMonthCategory($url, $monthStr, 'MOH');
                    $poh = $this->EnergyModel->TripMonthCategory($url, $monthStr, 'POH');
    
                    $foh = (float) ($foh['total'] ?? 0);
                    $moh = (float) ($moh['total'] ?? 0);
                    $poh = (float) ($poh['total'] ?? 0);
    
                    $totalDays = jumlah_hari("$y-$mm");
                    $ph = 12 * $totalDays;
                    $uh = $foh + $moh + $poh;
                    $ah = $ph - $uh;
    
                    $eafData[$i] = ($ph > 0) ? round(($ah / $ph) * 100, 2) : 0;
                }
    
                return [
                    'year'               => $y,
                    'energy_achievement' => $achievementData,
                    'performance_ratio'  => $prData,
                    'target_pr'          => $targetPrData,
                    'eaf'                => $eafData,
                    'yield_data'         => $yieldData,
                ];
            };
    
            // =============================
            // BUILD MONTH RANGE
            // =============================
            $buildMonthRange = function (string $startYM, string $endYM): array {
                $start = \DateTime::createFromFormat('Y-m-d', $startYM . '-01');
                $end   = \DateTime::createFromFormat('Y-m-d', $endYM . '-01');
    
                if (!$start || !$end) {
                    return [];
                }
    
                if ($start > $end) {
                    [$start, $end] = [$end, $start];
                }
    
                $months = [];
                $cur = clone $start;
    
                while ($cur <= $end) {
                    $months[] = $cur->format('Y-m');
                    $cur->modify('+1 month');
                }
    
                return $months;
            };
    
            $monthsRange = $buildMonthRange($startMonthStr, $endMonthStr);
    
            // =============================
            // TOTAL ENERGY / TARGET / ACHIEVEMENT
            // SAMAKAN DENGAN PowerPlantHealthDailyEnergyJson
            // =============================
            $clusters = $this->ProjectModel->getClusterByProject($url)->getResultArray();
    
            $totalEnergyDelivered = 0.0;
            $totalPlnTarget       = 0.0;
    
            foreach ($monthsRange as $month) {
                $year = (int) substr($month, 0, 4);
    
                // ENERGY DELIVERED
                foreach ($clusters as $lc) {
                    $id_cluster = $lc['id_cluster'] ?? null;
                    if (!$id_cluster) {
                        continue;
                    }
    
                    $energyRows = $this->energyMonth($url, $month, $id_cluster);
                    
                    foreach ($energyRows as $e) {
                        $totalEnergyDelivered += (float) ($e['energy_production'] ?? 0);
                    }
    
                    // if ($year < 2020) {
                    //     foreach ($energyRows as $e) {
                    //         $totalEnergyDelivered += (float) ($e['energy_production'] ?? 0);
                    //     }
                    // } else {
                    //     foreach ($energyRows as $e) {
                    //         $ex   = (float) ($e['last_ex'] ?? 0) - (float) ($e['first_ex'] ?? 0);
                    //         $im   = (float) ($e['last_im'] ?? 0) - (float) ($e['first_im'] ?? 0);
                    //         $fkm  = (float) ($e['fkm_utama'] ?? 1);
                    //         $real = ($ex - $im) * $fkm;
    
                    //         $totalEnergyDelivered += $real;
                    //     }
                    // }
                }
    
                // PLN TARGET sampai hari ini
                $targetRows = $this->EnergyModel->targetMonth($url, $month);
                foreach ($targetRows as $t) {
                    $dateTarget = date('Y-m-d', strtotime($t['tahun']));
    
                    if ($dateTarget <= $today) {
                        $totalPlnTarget += (float) ($t['pln_target'] ?? 0);
                    }
                }
            }
    
            $energyAchievement = 0;
            if ($totalPlnTarget > 0) {
                $energyAchievement = ($totalEnergyDelivered / $totalPlnTarget) * 100;
            }
    
            // =============================
            // AMBIL ARRAY BULANAN UNTUK PR / TARGET PR / EAF
            // =============================
            $prAll      = [];
            $tprAll     = [];
            $eafAll     = [];
    
            for ($y = $startYear; $y <= $endYear; $y++) {
                $one = $calcOneYear($y);
    
                $prAll  = array_merge($prAll,  $one['performance_ratio']);
                $tprAll = array_merge($tprAll, $one['target_pr']);
                $eafAll = array_merge($eafAll, $one['eaf']);
            }
    
            $globalStartIdx = ($startMonth - 1);
            $len = (($endYear - $startYear) * 12) + ($endMonth - $startMonth) + 1;
    
            $prSlice  = array_slice($prAll,  $globalStartIdx, $len);
            $tprSlice = array_slice($tprAll, $globalStartIdx, $len);
            $eafSlice = array_slice($eafAll, $globalStartIdx, $len);
    
            $prValid  = array_values(array_filter($prSlice,  fn($v) => $v !== null));
            $tprValid = array_values(array_filter($tprSlice, fn($v) => $v !== null));
            $eafValid = array_values(array_filter($eafSlice, fn($v) => $v !== null));
    
            $performanceRatio = !empty($prValid)  ? round(array_sum($prValid) / count($prValid), 2) : 0;
            $targetPr         = !empty($tprValid) ? round(array_sum($tprValid) / count($tprValid), 2) : 0;
            $eaf              = !empty($eafValid) ? round(array_sum($eafValid) / count($eafValid), 2) : 0;
    
            $result[] = [
                'nama_project'           => $nama_project,
                'pv_system'              => $pv_system,
                'initial'                => $initial,
                'url_akses'              => $url,
                'total_energy_delivered' => round($totalEnergyDelivered, 2),
                'total_pln_target'       => (int) round($totalPlnTarget),
                'energy_achievement'     => (int) round($energyAchievement),
                'performance_ratio'      => $performanceRatio,
                'target_pr'              => $targetPr,
                'eaf'                    => $eaf,
            ];
        }
    
        return [
            'filters' => [
                'start_month' => $startMonthStr,
                'end_month'   => $endMonthStr,
                'today'       => $today,
            ],
            'data' => $result,
        ];
    }
    

    public function getDailyEnergyDeliveredJson($url_akses = 'all')
    {
        $filters = [
            'start_month' => $this->request->getGet('start_month') ?? date('Y') . '-01',
            'end_month'   => $this->request->getGet('end_month') ?? date('Y') . '-12',
        ];
    
        $result = $this->PowerPlantHealthDailyEnergyJson($filters, $url_akses);
    
        return $this->response->setJSON($result);
    }
    
    public function getDailyEnergyDeliveredJson1($url_akses = 'all')
    {
        $year = $this->request->getGet('year');
        $filters = [
            'start_month' => $this->request->getGet('start_month') ?? (($year ? $year : date('Y')) . '-01'),
            'end_month'   => $this->request->getGet('end_month') ?? (($year ? $year : date('Y')) . '-12'),
        ];

    
        $result = $this->PowerPlantHealthcalculatedata($filters, $url_akses);
    
        return $this->response->setJSON($result);
    }
    
    public function powerPlantHealthCardJson()
    {
        $year        = $this->request->getGet('year');
        $start_month = $this->request->getGet('start_month');
        $end_month   = $this->request->getGet('end_month');
    
        // =========================================
        // FILTER
        // =========================================
        if (!empty($start_month) && !empty($end_month)) {
            if ($start_month > $end_month) {
                [$start_month, $end_month] = [$end_month, $start_month];
            }
    
            $datafilter = [
                'id_project'  => null,
                'start_month' => $start_month,
                'end_month'   => $end_month,
            ];
        } else {
            $year = !empty($year) ? $year : date('Y');
    
            $datafilter = [
                'id_project'  => null,
                'start_month' => $year . '-01',
                'end_month'   => $year . '-12',
            ];
        }
    
        // =========================================
        // CACHE KEY
        // =========================================
        $cacheKey = 'powerPlantHealthCardJson_v2_' . md5(json_encode($datafilter));
    
        $cached = cache($cacheKey);
        if ($cached !== null) {
            return $this->response->setJSON($cached);
        }
    
        // SATU SOURCE SAJA
        $raw = $this->PowerPlantHealthcalculatedata($datafilter, 'all');
    
        if (!is_array($raw) || empty($raw['data'])) {
            $raw = ['data' => []];
        }
    
        // kategori EA
        $catEA = function (float $ea) {
            if ($ea > 100) return 1.0;
            if ($ea >= 95 && $ea <= 100) return 0.8;
            if ($ea >= 90 && $ea < 95) return 0.6;
            if ($ea >= 85 && $ea < 90) return 0.4;
            return 0.2;
        };
    
        // kategori PR
        $catPR = function (float $prPctOfTarget) {
            if ($prPctOfTarget > 100) return 1.0;
            if ($prPctOfTarget >= 95 && $prPctOfTarget <= 100) return 0.8;
            if ($prPctOfTarget >= 90 && $prPctOfTarget < 95) return 0.6;
            if ($prPctOfTarget >= 85 && $prPctOfTarget < 90) return 0.4;
            return 0.2;
        };
    
        // kategori EAF
        $catEAF = function (float $eaf) {
            if ($eaf == 100.0) return 1.0;
            if ($eaf >= 97 && $eaf < 100) return 0.8;
            if ($eaf >= 94 && $eaf < 97) return 0.6;
            if ($eaf >= 90 && $eaf < 94) return 0.4;
            return 0.2;
        };
    
        $W_EA  = 50;
        $W_PR  = 30;
        $W_EAF = 20;
    
        $plantHealth = [];
    
        if (!empty($raw['data'])) {
            foreach ($raw['data'] as $row) {
                $ea        = (float) ($row['energy_achievement'] ?? 0);
                $prAvg     = (float) ($row['performance_ratio'] ?? 0);
                $targetAvg = (float) ($row['target_pr'] ?? 0);
                $eaf       = (float) ($row['eaf'] ?? 0);
        
                $resEA = $W_EA * $catEA($ea);
        
                if ($targetAvg > 0) {
                    $prPctOfTarget = ($prAvg / $targetAvg) * 100;
                    $resPR = $W_PR * $catPR($prPctOfTarget);
                } else {
                    $resPR = 0;
                }
        
                $resEAF = $W_EAF * $catEAF($eaf);
                $score  = round($resEA + $resPR + $resEAF, 2);
        
                $status = plantHealthStatus($score);
        
                $plantHealth[] = [
                    'initial'      => $row['initial'] ?? '-',
                    'nama_project' => $row['nama_project'] ?? '-',
                    'pv_system'    => $row['pv_system'] ?? '-',
                    'url_akses'    => $row['url_akses'] ?? '-',
                    'plant_health' => round((float) $score, 2),
                    'status_label' => $status['label'] ?? '-',
                    'status_color' => $status['color'] ?? '#F04438',
                ];
            }
        }
    
        // sorting: paling buruk dulu
        usort($plantHealth, function ($a, $b) {
            return $a['plant_health'] <=> $b['plant_health'];
        });
    
        $result = [
            'filters' => $datafilter,
            'total'   => count($plantHealth),
            'data'    => $plantHealth,
        ];
    
        // simpan cache 5 menit
        cache()->save($cacheKey, $result, 300);
    
        return $this->response->setJSON($result);
    }

}
