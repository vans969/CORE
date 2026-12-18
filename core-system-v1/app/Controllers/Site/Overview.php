<?php

namespace App\Controllers\Site;

use App\Controllers\BaseController;
use Config\Database;
use App\Models\ProjectModel;
use App\Models\EnergyModel;
use App\Models\DashboardModel;
use App\Models\TargetModel;



class Overview extends BaseController
{
    private const VOLEX_URL = '3huKI9';
    private const VOLEX_NAME = 'PLTS Atap PT Volex Indonesia';
    private const VOLEX_CLUSTERS = [14, 15];

    // Setiap perhitungan memakai model tersendiri agar filter tidak terbawa ke gedung lain.
    private function forVolexCluster(int $cluster): self
    {
        $overview = clone $this;
        $overview->ProjectModel = $this->ProjectModel->forVolexCluster($cluster);
        $overview->EnergyModel = $this->EnergyModel->forVolexCluster($cluster);
        return $overview;
    }

    protected $db;
    protected $ProjectModel;
    protected $EnergyModel;
    protected $DashboardModel;
    protected $TargetModel;
    protected $dbbattery;


    public function __construct()
    {
        $this->db = Database::connect();
        $this->ProjectModel = new ProjectModel();
        $this->EnergyModel = new EnergyModel();
        $this->DashboardModel = new DashboardModel();
        $this->TargetModel = new TargetModel();
        $this->dbbattery = Database::connect('database_battery');
    }

    public function index($url_akses = null)
    {
        if ($url_akses === self::VOLEX_URL) {
            $cluster = $this->request->getPost('id_cluster') ?? $this->request->getGet('id_cluster');
            $sources = $this->volexSources($cluster);
            $siteData = [];
            foreach ($sources as $id) {
                $siteData[] = $this->forVolexCluster($id)->buildOverviewData(self::VOLEX_URL, (string) $id);
            }

            $data = $this->combineVolexMetrics($siteData);
            $data['project']['nama_project'] = self::VOLEX_NAME;
            $data['url_akses'] = self::VOLEX_URL;
            $data['side_title'] = self::VOLEX_URL;
            $data['id_cluster'] = count($sources) === 1 ? (string) $sources[0] : 'all';
            $data['volex_clusters'] = [14 => 'Volex B1', 15 => 'Volex B2'];
        } else {
            $data = $this->buildOverviewData($url_akses);
        }

        return view($data['project']['pv_system'] == 'Hybrid'
            ? 'site/overview/index_hm_v2'
            : 'site/overview/index_v2', $data);
    }

    private function volexSources($cluster): array
    {
        return is_scalar($cluster) && in_array((string) $cluster, ['14', '15'], true)
            ? [(int) $cluster] : self::VOLEX_CLUSTERS;
    }

    private function getProjectCodDate(string $url): ?string
    {
        $project = $this->ProjectModel->getProjectByUrl($url);
        $cod = trim((string) ($project['cod'] ?? ''));

        if ($cod === '' || $cod === '0000-00-00' || strtotime($cod) === false) {
            return null;
        }

        return date('Y-m-d', strtotime($cod));
    }

    private function isBeforeCodDate(string $date, ?string $codDate): bool
    {
        return $codDate !== null && substr($date, 0, 10) < $codDate;
    }

    private function isBeforeCodMonth(int $year, int $month, ?string $codDate): bool
    {
        return $codDate !== null
            && sprintf('%04d-%02d', $year, $month) < substr($codDate, 0, 7);
    }

    private function combineVolexMetrics(array $sites): array
    {
        $data = $sites[0];
        if (count($sites) === 1) {
            return $data;
        }

        foreach (
            [
                'total_e',
                'total_pot',
                'export',
                'gridPower',
                'current_power',
                'totalActivePower',
                'alarm_critical',
                'alarm_major',
                'alarm_minor',
                'alarm_warning'
            ] as $key
        ) {
            $first = $sites[0][$key] ?? null;
            $second = $sites[1][$key] ?? null;
            if (is_numeric($first) || is_numeric($second)) {
                $data[$key] = (float) $first + (float) $second;
            }
        }

        $totalEnergy = array_sum(array_map(static function (array $site): float {
            return (float) ($site['total_e'] ?? 0);
        }, $sites));
        $totalPotential = array_sum(array_map(static function (array $site): float {
            return (float) ($site['total_pot'] ?? 0);
        }, $sites));
        $data['pr'] = $totalPotential > 0
            ? round(($totalEnergy / $totalPotential) * 100, 2)
            : null;
        $data['gridHasError'] = $data['gridPower'] <= 0;
        $data['pvHasError'] = $data['totalActivePower'] <= 0;
        $data['pvLastUpdate'] = max(array_column($sites, 'pvLastUpdate'));
        $data['alarmsProject'] = array_merge($sites[0]['alarmsProject'], $sites[1]['alarmsProject']);
        $data['list_cluster'] = array_merge($sites[0]['list_cluster'], $sites[1]['list_cluster']);
        $data['info'] = ['id_cluster_selected' => 'all', 'nama_cluster' => 'All Cluster'];
        foreach (['eaf_persentase', 'reliability_score'] as $key) {
            $data[$key] = round(array_sum(array_column($sites, $key)) / count($sites), 2);
        }

        $yesterday = $sites[0]['compare_yesterday']['val_yesterday'] + $sites[1]['compare_yesterday']['val_yesterday'];
        $today = $data['total_e'];
        $change = $yesterday > 0 ? ($today - $yesterday) / $yesterday * 100 : ($today > 0 ? 100 : 0);
        $data['compare_yesterday'] = [
            'percent' => number_format(abs($change), 1, ',', ''),
            'status' => $change > 0 ? 'up' : ($change < 0 ? 'down' : 'neutral'),
            'val_yesterday' => $yesterday,
        ];

        foreach (['' => 'energy_deliverd_month', 'accumulative_' => 'accumulative_total_e'] as $prefix => $energyKey) {
            $energy = $this->sumOverviewAmounts($sites, $energyKey);
            $data[$energyKey] = rupiah2($energy);
            foreach (['company', 'pln'] as $type) {
                $targetKey = $prefix . $type . '_target';
                $target = $this->sumOverviewAmounts([$data], $targetKey);
                $data[$prefix . $type . '_percent'] = $target > 0 ? round($energy / $target * 100, 1) : 0;
            }
            $data[$prefix . 'achievement_percent'] = $data[$prefix . 'company_percent'];
            $data[$prefix . 'remaining_percent'] = max(0, round(100 - $data[$prefix . 'company_percent'], 1));
        }

        $health = array_column($sites, 'plantHealthdatafix');
        $target = (float) ($health[0]['total_pln_target'] ?? 0);
        $energy = array_sum(array_column($health, 'total_energy_delivered'));
        $data['plantHealthdatafix'] = $this->scorePlantHealth([
            'nama_project' => self::VOLEX_NAME,
            'energy_achievement' => $target > 0 ? $energy / $target * 100 : 0,
            'performance_ratio' => $data['pr'] ?? 0,
            'target_pr' => $health[0]['target_pr'] ?? 0,
            'eaf' => array_sum(array_column($health, 'eaf')) / count($health),
        ], self::VOLEX_URL);
        $data['plantHealthCategory']['plant_health'] = $data['plantHealthdatafix']['plant_health'];

        return $data;
    }

    private function sumOverviewAmounts(array $sites, string $key): float
    {
        $total = 0.0;
        foreach ($sites as $site) {
            // Achievement methods format their amounts using rupiah2().
            $value = $site[$key] ?? 0;
            $total += is_numeric($value) ? (float) $value : (float) str_replace(['.', ','], ['', '.'], $value);
        }
        return $total;
    }

    private function volexChart($cluster, \Closure $readChart, array $averagedSeries = [], bool $weightedActualPr = false)
    {
        $charts = [];
        foreach ($this->volexSources($cluster) as $id) {
            $chart = $readChart->call($this->forVolexCluster($id), self::VOLEX_URL, (string) $id);
            if ($chart !== null) {
                $charts[] = json_decode($chart->getBody(), true);
            }
        }

        if (count($charts) < 2 || empty($charts[0]['labels']) || empty($charts[1]['labels'])) {
            $chart = empty($charts[0]['labels']) ? ($charts[1] ?? []) : ($charts[0] ?? []);
            unset($chart['pr_energy_raw'], $chart['pr_potential_raw']);
            return $this->response->setJSON($chart);
        }

        $rows = [];
        $series = array_values(array_diff(
            array_keys($charts[0] + $charts[1]),
            ['labels', 'year_labels', 'pr_energy_raw', 'pr_potential_raw']
        ));
        $samePeriods = $charts[0]['labels'] === $charts[1]['labels'];
        foreach ($charts as $chart) {
            foreach ($chart['labels'] as $index => $label) {
                $key = $samePeriods ? $index : $label;
                $rows[$key]['label'] = $label;

                if ($weightedActualPr && is_numeric($chart['actual_pr'][$index] ?? null)) {
                    $energy = $chart['pr_energy_raw'][$index] ?? null;
                    $potential = $chart['pr_potential_raw'][$index] ?? null;
                    if (is_numeric($energy) && is_numeric($potential) && (float) $potential > 0) {
                        $rows[$key]['pr_energy_raw'] = ($rows[$key]['pr_energy_raw'] ?? 0) + (float) $energy;
                        $rows[$key]['pr_potential_raw'] = ($rows[$key]['pr_potential_raw'] ?? 0) + (float) $potential;
                    }
                }

                foreach ($series as $name) {
                    if ($weightedActualPr && $name === 'actual_pr') {
                        continue;
                    }

                    $value = $chart[$name][$index] ?? null;
                    if (is_numeric($value)) {
                        $rows[$key][$name][] = (float) $value;
                    }
                }
            }
        }

        if (!$samePeriods && !isset($charts[0]['year_labels'])) {
            ksort($rows, SORT_NATURAL);
        }
        $result = ['labels' => array_column($rows, 'label')];
        if (isset($charts[0]['year_labels'])) {
            $result['year_labels'] = $charts[0]['year_labels'];
        }
        foreach ($series as $name) {
            $result[$name] = [];
            foreach ($rows as $row) {
                if ($weightedActualPr && $name === 'actual_pr') {
                    $energy = (float) ($row['pr_energy_raw'] ?? 0);
                    $potential = (float) ($row['pr_potential_raw'] ?? 0);
                    if ($potential <= 0) {
                        $result[$name][] = null;
                        continue;
                    }

                    $percentage = ($energy / $potential) * 100;
                    $result[$name][] = $percentage > 150 ? 0 : round($percentage, 2);
                    continue;
                }

                $values = $row[$name] ?? [];
                $result[$name][] = $values
                    ? round(array_sum($values) / (in_array($name, $averagedSeries, true) ? count($values) : 1), 2)
                    : null;
            }
        }

        return $this->response->setJSON($result);
    }

    private function volexMonthlyEnergy($url, string $startMonth, string $endMonth, $cluster): array
    {
        $rows = [];
        $month = new \DateTimeImmutable($startMonth . '-01');
        while ($month->format('Y-m') <= $endMonth) {
            $period = $month->format('Y-m');
            $rows[] = [
                'year' => $month->format('Y'),
                'month' => $month->format('m'),
                'energy_production' => array_sum(array_column($this->energyMonth($url, $period, $cluster), 'energy_production')),
            ];
            $month = $month->modify('+1 month');
        }
        return $rows;
    }

    private function buildOverviewData($url_akses, $id_cluster = null): array
    {
        $volexCluster = $id_cluster;
        $targetUrl = $volexCluster === null ? $url_akses : self::VOLEX_URL;
        $data['title'] = 'Overview';
        $data['no'] = 1;
        $data['side_title'] = $url_akses;
        $data['url_akses'] = $url_akses;
        $data['subtitle'] = 'System Overview';

        $data['project'] = $this->ProjectModel->getProjectByUrl($url_akses);

        $filter_active = $this->request->getPost('filter_by');
        $filter_by = $this->request->getPost('filter_by');
        $filter_value = $this->request->getPost('filter_value');
        $date      = $this->request->getPost('filter_value');
        $month     = $this->request->getPost('filter_value');
        $year      = $this->request->getPost('filter_value');


        //  fiscal data  filter 
        $fiscal_label = $this->request->getPost('fiscal_label');

        $start_month = null;
        $end_month   = null;
        // $start_month = '2026-01';
        // $end_month   = '2026-03';

        if ($filter_by === 'fiscal_year' && !empty($filter_value) && strpos($filter_value, '|') !== false) {
            [$start_month, $end_month] = explode('|', $filter_value);
        }


        $data['fiscal_label'] = "Fiscal - $fiscal_label";
        $data['start_month'] = $start_month;
        $data['end_month'] = $end_month;

        // list cluster by project
        $data['list_cluster'] = $this->ProjectModel->getClusterByProject($url_akses)->getResultArray();
        // var_dump($data['list_cluster']); die;

        if ($id_cluster === null || $id_cluster === 'all') {

            $data['info'] = [
                'id_cluster_selected' => 'all',
                'nama_cluster'        => 'All Cluster',
            ];

            $id_cluster = 'all';
        } else {

            $cluster_selected = $this->db
                ->table('tb_cluster_monitoring')
                ->where('id_cluster', $id_cluster)
                ->get()
                ->getRowArray();

            $data['info'] = [
                'id_cluster_selected' => $id_cluster,
                'nama_cluster'        => $cluster_selected['nama_cluster'] ?? '-',
            ];
        }

        // var_dump($id_cluster); die;


        // if (empty($filter_by)) {
        //     $filter_by = 'daily';
        // }

        // $plantHealthByFilter = $this->getPlantHealthScoreByFilter($url_akses, $filter_by, $filter_value);

        // $data['plantHealthdatafix'] = $plantHealthByFilter;
        // $data['plant_health_score'] = $plantHealthByFilter['plant_health'];
        // $data['plantHealthToday'] = $this->getPlantHealthToday($url_akses);


        $hasFilter = !empty($filter_by);

        if (empty($filter_by)) {
            $filter_by = 'daily';
        }

        // =========================
        // PLANT HEALTH
        // =========================
        if (!$hasFilter) {

            // KHUSUS Plant Health saat halaman pertama dibuka:
            // gunakan accumulative tahun berjalan
            $plantHealthByFilter = $this->getPlantHealthScoreByFilter(
                $url_akses,
                'yearly',
                date('Y'),
                $volexCluster !== null
            );
        } else {

            // Kalau user memilih filter, ikuti filter seperti biasa
            $plantHealthByFilter = $this->getPlantHealthScoreByFilter(
                $url_akses,
                $filter_by,
                $filter_value,
                $volexCluster !== null
            );
        }

        $data['plantHealthdatafix'] = $plantHealthByFilter;

        $data['plant_health_score'] =
            $plantHealthByFilter['plant_health'] ?? 0;

        $data['plantHealthToday'] =
            $this->getPlantHealthToday($url_akses);


        // energy flow no filter 
        $flowDate  = date('Y-m-d');
        // $flowDate  = '2026-05-07';
        // =========================
        // ENERGY FLOW SELALU HARI INI
        // =========================
        $snListFlow = $this->db
            ->table('tb_devices')
            ->select('sn')
            ->where('kode_project', $url_akses)
            ->where($volexCluster === null ? [] : ['id_cluster' => $volexCluster])
            ->where('device_type', 'Inverter')
            ->get()
            ->getResultArray();

        $snArrayFlow = array_column($snListFlow, 'sn');

        // PV realtime hari ini
        $activePowerDataInverterFlow = $this->EnergyModel
            ->getActivePowerRealtimeTodaybysn($flowDate, $url_akses, $snArrayFlow)
            ->getResultArray();

        $latestPerSnFlow = [];
        $totalActivePowerFlow = 0;
        $pvLastUpdate = null;

        foreach ($activePowerDataInverterFlow as $inv) {
            $sn = $inv['sn'];

            if (!isset($latestPerSnFlow[$sn])) {
                $latestPerSnFlow[$sn] = $inv;
                $totalActivePowerFlow += (float) $inv['active_power'];
            }

            $currentCreated = $inv['created'] ?? $inv['created_at'] ?? null;
            if ($currentCreated) {
                if ($pvLastUpdate === null || strtotime($currentCreated) > strtotime($pvLastUpdate)) {
                    $pvLastUpdate = $currentCreated;
                }
            }
        }

        // var_dump($flowDate);
        // var_dump($url_akses);
        // var_dump($snListFlow);
        // var_dump($totalActivePowerFlow);
        // die;


        // GRID realtime hari ini
        if ($url_akses == 'RLbTfs') {
            $resultFlow = $this->EnergyModel->getTotalPowerRealtime($flowDate);
            $gridPowerFlow = (float) ($resultFlow['total_power'] ?? 0);
        } else {
            $gridPowerFlow = null;

            $hasPowerMeterFlow = $this->db
                ->table('tb_devices')
                ->where('kode_project', $url_akses)
                ->where($volexCluster === null ? [] : ['id_cluster' => $volexCluster])
                ->where('device_type', 'Power Meter')
                ->countAllResults();

            if ($hasPowerMeterFlow > 0) {
                $gridDataFlow = $this->EnergyModel->getGridPowerRealtime($flowDate, $url_akses)->getRowArray();

                if (!empty($gridDataFlow) && isset($gridDataFlow['active_power'])) {
                    $gridPowerFlow = abs((float) $gridDataFlow['active_power']);
                } else {
                    $gridPowerFlow = 0;
                }
            }
        }

        $data['gridPower']       = $gridPowerFlow;

        $data['gridHasError']    = ($gridPowerFlow <= 0);
        $data['pvHasError']      = ($totalActivePowerFlow <= 0);
        $data['current_power']   = $totalActivePowerFlow + ($gridPowerFlow ?? 0);
        $data['totalActivePower'] = $totalActivePowerFlow;
        $data['pvLastUpdate'] = $pvLastUpdate;

        if ($filter_by == 'daily') {

            if (empty($date)) {
                $date = date('Y-m-d');
            }

            $project = $data['project'];

            $energy     = $this->energyday($url_akses, $date, $id_cluster);

            $irradiance = $this->potentialsDays($url_akses, $date, $id_cluster);
            $energyAchievement     = $this->getEnergyAchievementForSite($url_akses, $date, $targetUrl);
            $accumulativeAchievement     = $this->getAccumulativeAchievement($url_akses, $date, $volexCluster);
            $data['PowerPlantHealth'] = $this->DashboardModel->getPowerPlantHealth($project['id_project'], $date)[0] ?? [];
            // $year = date('Y', strtotime($date));
            // $moduleEfficiencyFromTable = $this->ProjectModel->getModuleEfficiencyByProjectYear($url_akses, $year);
            $moduleEfficiencyFromTable = $this->ProjectModel->getModuleEfficiencyByProjectYear($url_akses, $date);   // daily


            $em = is_numeric($moduleEfficiencyFromTable) ? (float)$moduleEfficiencyFromTable : (float)$project['efesiensi_modul'];

            // $em = (float) $project['efesiensi_modul'];
            $ma = (float) $project['modul_area'];

            $total_e   = 0;
            $total_pot = 0;
            $export    = 0;
            $today = date('Y-m-d');

            // if ($date === $today) {
            //     foreach ($energy as $e) {
            //         $ex = round($e['last_ex'], 2) - round($e['first_ex'], 2);
            //         $im = round($e['last_im'], 2) - round($e['first_im'], 2);

            //         $real = ($ex - $im) * (float)$e['fkm_utama'];
            //         $total_e += round($real, 2);
            //     }
            // } else {
            //   foreach ($energy as $e) {
            //         $total_e += round($e['energy_production'], 2);
            //     }
            // }

            if ($date === $today) {
                foreach ($energy as $e) {

                    $cek_offset = energyOffset($date, $url_akses, $e['id_cluster']);

                    if ($cek_offset === false) {

                        // TEMPORARY FIX HBP - 24 NOVEMBER 2026
                        if (
                            $url_akses === 'plnHambapraing' &&
                            $date === '2026-11-24' &&
                            (int)$e['id_cluster'] === 11 &&
                            (float)$e['first_ex'] === 0.0 &&
                            (float)$e['first_im'] === 0.0
                        ) {
                            $e['first_ex'] = 496.89;
                            $e['first_im'] = 2.321;
                        }
                        // END TEMPORARY FIX HBP
                        $ex = round($e['last_ex'], 2) - round($e['first_ex'], 2);
                        $im = round($e['last_im'], 2) - round($e['first_im'], 2);

                        $real = ($ex - $im) * (float)$e['fkm_utama'];


                        $total_e += round($real, 2);
                    } else {
                        // jika ada pergantian meter, pakai offset harian
                        $real   = $cek_offset['real'] * (float)$e['fkm_utama'];
                        $export = $cek_offset['export'] * (float)$e['fkm_utama'];

                        $total_e += round($real, 2);
                    }
                }
            } else {
                foreach ($energy as $e) {
                    $total_e += round($e['energy_production'], 2);
                }
            }





            // $year = (int) substr($date, 0, 4);

            // if ($year < 2020) {
            //     // Jika tahun di bawah 2019
            //     foreach ($energy as $e) {
            //         $total_e += round($e['energy_production'], 2);
            //     }
            // } else {
            //     // Jika tahun 2019 ke atas
            //     foreach ($energy as $e) {
            //         $ex = round($e['last_ex'], 2) - round($e['first_ex'], 2);
            //         $im = round($e['last_im'], 2) - round($e['first_im'], 2);

            //         $real = ($ex - $im) * (float)$e['fkm_utama'];
            //         $total_e += round($real, 2);
            //     }
            // }



            // --- LOGIKA BARU: HITUNG DATA KEMARIN (Yesterday) ---
            $yesterday = date('Y-m-d', strtotime($date . ' -1 day'));
            $energyYesterday = $this->energyday($url_akses, $yesterday, $id_cluster);

            $total_e_yesterday = 0;


            foreach ($energyYesterday as $ey) {
                $total_e_yesterday += round($ey['energy_production'], 2);
            }


            // if ($year < 2020) {
            //     // Jika tahun di bawah 2019
            //     foreach ($energyYesterday as $ey) {
            //         $total_e_yesterday += round($ey['energy_production'], 2);
            //     }
            // } else {
            //     // Jika tahun 2019 ke atas
            //     foreach ($energyYesterday as $ey) {
            //         $realY = ($ey['last_ex'] - $ey['first_ex'] - ($ey['last_im'] - $ey['first_im'])) * $ey['fkm_utama'];
            //         $total_e_yesterday += round($realY, 2);
            //     }
            // }


            // --- HITUNG PERSENTASE PERUBAHAN ---
            $diff_percent = 0;
            $status_trend = 'neutral'; // up, down, neutral

            if ($total_e_yesterday > 0) {
                $diff_percent = (($total_e - $total_e_yesterday) / $total_e_yesterday) * 100;
                $status_trend = ($diff_percent > 0) ? 'up' : (($diff_percent < 0) ? 'down' : 'neutral');
            } elseif ($total_e > 0) {
                $diff_percent = 100; // Jika kemarin 0 dan sekarang ada isinya
                $status_trend = 'up';
            }

            // ================= POTENTIAL ENERGY =================
            foreach ($irradiance as $val) {
                $ep = ($ma * $em * $val) / 1000;
                $ep = round($ep, 2);

                $total_pot += $ep;
            }

            // ================= PR =================
            $pr = ($total_pot > 0)
                ? round(($total_e / $total_pot) * 100, 2)
                : 0;


            // data parsing
            $data['total_e']   = $total_e;
            $data['total_pot'] = $total_pot;
            $data['pr']        = $pr;
            $data['export']    = $export;

            // achivement
            $data['pln_target']     = $energyAchievement['pln_target'];
            $data['company_target'] = $energyAchievement['company_target'];
            $data['achievement_percent'] = $energyAchievement['achievement_percent'];
            $data['remaining_percent']   = $energyAchievement['remaining_percent'];
            $data['energy_deliverd_month'] = $energyAchievement['total_e'];
            $data['pln_percent']   = $energyAchievement['pln_percent'];
            $data['company_percent'] = $energyAchievement['company_percent'];

            // Accumulative Achievement
            $data['accumulative_pln_target']     = $accumulativeAchievement['accumulative_pln_target'];
            $data['accumulative_company_target'] = $accumulativeAchievement['accumulative_company_target'];
            $data['accumulative_achievement_percent'] = $accumulativeAchievement['accumulative_achievement_percent'];
            $data['accumulative_remaining_percent']   = $accumulativeAchievement['accumulative_remaining_percent'];
            $data['accumulative_total_e'] = $accumulativeAchievement['accumulative_total_e'];
            $data['accumulative_pln_percent']   = $accumulativeAchievement['accumulative_pln_percent'];
            $data['accumulative_company_percent'] = $accumulativeAchievement['accumulative_company_percent'];

            $jml_hari = 1;
            $foh = $this->EnergyModel->TripDailyCategory($url_akses, $date, 'FOH');
            $moh =  $this->EnergyModel->TripDailyCategory($url_akses, $date, 'MOH');
            $poh =  $this->EnergyModel->TripDailyCategory($url_akses, $date, 'POH');

            // $total_foh = $foh && isset($foh->total) ? $foh['total'] : 0;
            // $total_moh = $moh && isset($moh->total) ? $moh['total'] : 0;
            // $total_poh = $poh && isset($poh->total) ? $poh['total'] : 0;

            $total_foh = (float) ($foh['total'] ?? 0);
            $total_moh = (float) ($moh['total'] ?? 0);
            $total_poh = (float) ($poh['total'] ?? 0);

            $ph_all = $jml_hari * 12;
            $uh_all = $total_foh + $total_moh + $total_poh;
            $ah_all = $ph_all - $uh_all;
            $data['eaf_persentase'] = $ph_all == 0 ? 0 : ($ah_all / $ph_all) * 100;


            // Active power

            // Inverter
            // $activePowerDataInverter = $this->EnergyModel->getActivePowerRealtimeToday($date, $url_akses)->getResultArray();
            // $latestPerSn = [];
            // $totalActivePower = 0;

            // foreach ($activePowerDataInverter as $inv) {
            //     $sn = $inv['sn'];

            //     // ambil data TERBARU per SN
            //     if (!isset($latestPerSn[$sn])) {
            //         $latestPerSn[$sn] = $inv;
            //         $totalActivePower += (float) $inv['active_power'];
            //     }
            // }

            // $snList = $this->db
            //     ->table('tb_devices')
            //     ->select('sn')
            //     ->where('kode_project', $url_akses)
            //     ->where('device_type', 'Inverter')
            //     ->get()
            //     ->getResultArray();

            // // ubah ke array sederhana
            // $snArray = array_column($snList, 'sn');

            // $activePowerDataInverter = $this->EnergyModel->getActivePowerRealtimeTodaybysn($date, $url_akses, $snArray)->getResultArray();

            // $latestPerSn = [];
            // $totalActivePower = 0;

            // foreach ($activePowerDataInverter as $inv) {
            //     $sn = $inv['sn'];

            //     // ambil data TERBARU per SN
            //     if (!isset($latestPerSn[$sn])) {
            //         $latestPerSn[$sn] = $inv;
            //         $totalActivePower += (float) $inv['active_power'];
            //     }
            // }


            // // Power Meter
            // if ($url_akses == 'RLbTfs') {
            //     $result = $this->EnergyModel->getTotalPowerRealtime($date);

            //     $gridPower = (float) ($result['total_power'] ?? 0);

            // } else{

            //   $gridPower = null;

            //     // cek device Power Meter
            //     $hasPowerMeter = $this->db
            //         ->table('tb_devices')
            //         ->where('kode_project', $url_akses)
            //         ->where('device_type', 'Power Meter')
            //         ->countAllResults();

            //     if ($hasPowerMeter > 0) {
            //         $gridData = $this->EnergyModel->getGridPowerRealtime($date, $url_akses)->getRowArray();

            //         if (!empty($gridData) && isset($gridData['active_power'])) {
            //             $gridPower = abs((float) $gridData['active_power']);
            //         } else {
            //             $gridPower = 0;
            //         }
            //     }

            // }

            // $data['gridPower']    = $gridPower;
            // $data['gridHasError'] = ($gridPower !== null && $gridPower <= 0);
            // $data['pvHasError']    = ($totalActivePower <= 0);

            // $data['current_power'] = $totalActivePower + $gridPower;
            // $data['totalActivePower'] = $totalActivePower;

            // Reliability data
            $reliabilityRaw = $this->EnergyModel->getSystemReliabilityRaw($url_akses, $date, $id_cluster);
            $total_outage = array_sum(array_column($reliabilityRaw, 'outage_hours'));
            $total_freq   = array_sum(array_column($reliabilityRaw, 'failure_freq'));

            $data['compare_yesterday'] = [
                // 'percent' => abs(round($diff_percent, 1)),
                'percent' => number_format(abs($diff_percent), 1, ',', ''),
                'status'  => $status_trend,
                'val_yesterday' => $total_e_yesterday
            ];
        } elseif ($filter_by == 'monthly') {

            if (empty($month)) {
                $month = date('Y-m');
            }

            $project = $data['project'];

            $energy_monthly     = $this->energyMonth($url_akses, $month, $id_cluster);

            $irradiance = $this->potentialsMonth($url_akses, $month, $id_cluster);

            $energyAchievement     = $this->getEnergyAchievementForSite($url_akses, $date, $targetUrl);
            $accumulativeAchievement     = $this->getAccumulativeAchievement($url_akses, $date, $volexCluster);
            $data['PowerPlantHealth'] = $this->DashboardModel->getPowerPlantHealth($project['id_project'], $date)[0] ?? [];

            // $year = date('Y', strtotime($month));
            // $moduleEfficiencyFromTable = $this->ProjectModel->getModuleEfficiencyByProjectYear($url_akses, $year);

            $moduleEfficiencyFromTable = $this->ProjectModel->getModuleEfficiencyByProjectYear($url_akses, $month);  // monthly


            $em = is_numeric($moduleEfficiencyFromTable) ? (float)$moduleEfficiencyFromTable : (float)$project['efesiensi_modul'];


            // $em = (float) $project['efesiensi_modul'];
            $ma = (float) $project['modul_area'];

            $total_e   = 0;
            $total_em   = 0;
            $total_pot = 0;
            $export    = 0;

            // $year = (int) substr($date, 0, 4);

            // if ($year < 2020) {
            //     // Jika tahun di bawah 2019
            //     foreach ($energy as $e) {
            //         $total_e += round($e['energy_production'], 2);
            //     }
            // } else {
            //     // Jika tahun 2019 ke atas
            //     // ================= REAL ENERGY =================
            //     foreach ($energy as $e) {
            //         $ex = round($e['last_ex'], 2) - round($e['first_ex'], 2);
            //         $im = round($e['last_im'], 2) - round($e['first_im'], 2);
            //         $real = ($ex - $im) * $e['fkm_utama'];

            //         $real = round($real, 2);

            //         $export  += $ex * $e['fkm_utama'];
            //         $total_e += $real;
            //     }
            // }

            $today = date('Y-m-d');
            $energy     = $this->energyday($url_akses, $today, $id_cluster);

            if ($today === $today) {
                // foreach ($energy as $e) {
                //     $ex = round($e['last_ex'], 2) - round($e['first_ex'], 2);
                //     $im = round($e['last_im'], 2) - round($e['first_im'], 2);

                //     $real = ($ex - $im) * (float)$e['fkm_utama'];
                //     $total_e += round($real, 2);
                // }
                foreach ($energy as $e) {

                    $cek_offset = energyOffset($today, $url_akses, $e['id_cluster']);

                    if ($cek_offset === false) {
                        $ex = round($e['last_ex'], 2) - round($e['first_ex'], 2);
                        $im = round($e['last_im'], 2) - round($e['first_im'], 2);

                        $real = ($ex - $im) * (float)$e['fkm_utama'];
                        $total_e += round($real, 2);
                    } else {
                        // jika ada pergantian meter, pakai offset harian
                        $real   = $cek_offset['real'] * (float)$e['fkm_utama'];
                        $export = $cek_offset['export'] * (float)$e['fkm_utama'];

                        $total_e += round($real, 2);
                    }
                }
            } else {
                foreach ($energy as $e) {
                    $total_e += round($e['energy_production'], 2);
                }
            }

            $yesterday = date('Y-m-d', strtotime($today . ' -1 day'));
            $energyYesterday = $this->energyday($url_akses, $yesterday, $id_cluster);

            $total_e_yesterday = 0;


            foreach ($energyYesterday as $ey) {
                $total_e_yesterday += round($ey['energy_production'], 2);
            }

            $diff_percent = 0;
            $status_trend = 'neutral'; // up, down, neutral

            if ($total_e_yesterday > 0) {
                $diff_percent = (($total_e - $total_e_yesterday) / $total_e_yesterday) * 100;
                $status_trend = ($diff_percent > 0) ? 'up' : (($diff_percent < 0) ? 'down' : 'neutral');
            } elseif ($total_e > 0) {
                $diff_percent = 100; // Jika kemarin 0 dan sekarang ada isinya
                $status_trend = 'up';
            }

            $data['compare_yesterday'] = [
                // 'percent' => abs(round($diff_percent, 1)),
                'percent' => number_format(abs($diff_percent), 1, ',', ''),
                'status'  => $status_trend,
                'val_yesterday' => $total_e_yesterday
            ];


            // foreach ($energy as $e) {
            //     $total_e += round($e['energy_production'], 2);
            // }


            // ================= POTENTIAL ENERGY =================

            foreach ($energy_monthly as $emonthly) {
                $total_em += round($emonthly['energy_production'], 2);
            }
            foreach ($irradiance as $val) {
                $ep = ($ma * $em * $val) / 1000;
                $ep = round($ep, 2);

                $total_pot += $ep;
            }

            // ================= PR =================

            $pr = ($total_pot > 0)
                ? round(($total_em / $total_pot) * 100, 2)
                : 0;



            $data['total_e']   = $total_e;
            $data['total_pot'] = $total_pot;
            $data['pr']        = $pr;
            $data['export']    = $export;

            // achivement
            $data['pln_target']     = $energyAchievement['pln_target'];
            $data['company_target'] = $energyAchievement['company_target'];
            $data['achievement_percent'] = $energyAchievement['achievement_percent'];
            $data['remaining_percent']   = $energyAchievement['remaining_percent'];
            $data['energy_deliverd_month'] = $energyAchievement['total_e'];
            $data['pln_percent']   = $energyAchievement['pln_percent'];
            $data['company_percent'] = $energyAchievement['company_percent'];


            // Accumulative Achievement
            $data['accumulative_pln_target']     = $accumulativeAchievement['accumulative_pln_target'];
            $data['accumulative_company_target'] = $accumulativeAchievement['accumulative_company_target'];
            $data['accumulative_achievement_percent'] = $accumulativeAchievement['accumulative_achievement_percent'];
            $data['accumulative_remaining_percent']   = $accumulativeAchievement['accumulative_remaining_percent'];
            $data['accumulative_total_e'] = $accumulativeAchievement['accumulative_total_e'];
            $data['accumulative_pln_percent']   = $accumulativeAchievement['accumulative_pln_percent'];
            $data['accumulative_company_percent'] = $accumulativeAchievement['accumulative_company_percent'];

            $jml_hari = $month ? cal_days_in_month(CAL_GREGORIAN, (int)substr($month, 5, 2), (int)substr($month, 0, 4)) : 0;

            $foh = $this->EnergyModel->TripMonthCategory($url_akses, $month, 'FOH');
            $moh =  $this->EnergyModel->TripMonthCategory($url_akses, $month, 'MOH');
            $poh =  $this->EnergyModel->TripMonthCategory($url_akses, $month, 'POH');

            // $total_foh = $foh && isset($foh->total) ? $foh['total'] : 0;
            // $total_moh = $moh && isset($moh->total) ? $moh['total'] : 0;
            // $total_poh = $poh && isset($poh->total) ? $poh['total'] : 0;

            // BENAR
            $total_foh = (float) ($foh['total'] ?? 0);
            $total_moh = (float) ($moh['total'] ?? 0);
            $total_poh = (float) ($poh['total'] ?? 0);

            $ph_all = $jml_hari * 12;
            $uh_all = $total_foh + $total_moh + $total_poh;
            $ah_all = $ph_all - $uh_all;


            // Prevent division by zero for EAF and SF percentage calculations
            $data['eaf_persentase'] = $ph_all == 0 ? 0 : ($ah_all / $ph_all) * 100;


            [$year, $bulan] = array_map('intval', explode('-', $month));

            /* PV */
            // $pvMonth = $this->EnergyModel->getActivePowerPVMonthly($year, $bulan, $url_akses)->getResultArray();
            // $pvPower = 0;
            // foreach ($pvMonth as $pv) {
            //     $pvPower += (float) $pv['active_power'];
            // }

            // $snList = $this->db
            //     ->table('tb_devices')
            //     ->select('sn')
            //     ->where('kode_project', $url_akses)
            //     ->where('device_type', 'Inverter')
            //     ->get()
            //     ->getResultArray();

            // // ubah ke array sederhana
            // $snArray = array_column($snList, 'sn');

            // $pvMonthData = $this->EnergyModel->getActivePowerPVMonthlybysn($year, $bulan, $url_akses, $snArray)->getResultArray();
            // $pvPowerMonth = 0;
            // foreach ($pvMonthData as $pv) {
            //     $pvPowerMonth += (float) $pv['active_power']; // akumulasi semua SN
            // }



            // /* GRID */
            // $gridMonth = $this->EnergyModel->getGridPowerMonthly($year, $bulan, $url_akses);

            // $gridPower = (float) ($gridMonth['active_power'] ?? 0);
            // $gridPower = $gridPower * -1;
            // // $data['pvPower']       = $pvPower;
            // $data['gridPower']    = $gridPower;
            // $data['current_power'] = $pvPowerMonth + $gridPower;
            // $data['pvHasError']    = ($pvPowerMonth <= 0);
            // $data['gridHasError']  = ($gridPower <= 0);

            // $data['totalActivePower'] = $pvPowerMonth;
            // Reliability data
            $reliabilityRaw = $this->EnergyModel->getSystemReliabilityRaw($url_akses, $month, $id_cluster);
            $total_outage = array_sum(array_column($reliabilityRaw, 'outage_hours'));
            $total_freq   = array_sum(array_column($reliabilityRaw, 'failure_freq'));
        } elseif ($filter_by == 'yearly') {

            if (empty($year)) {
                $year = date('Y');
            }

            $project = $data['project'];

            $energy     = $this->energyYear($url_akses, $year, $id_cluster);
            $irradiance = $this->potentialsYear($url_akses, $year, $id_cluster);

            // $target     = $this->TargetModel->getTotalTarget($targetUrl, $year)->getRowArray();

            $currentYear  = date('Y');
            $currentMonth = date('m');

            if ((string)$year === (string)$currentYear) {
                $targetRows = $this->TargetModel
                    ->getTotalTargetRange($targetUrl, $year . '-01', $year . '-' . $currentMonth)
                    ->getResultArray();

                $pln_target_num = 0;
                $company_target_num = 0;

                foreach ($targetRows as $tr) {
                    $pln_target_num     += (float) ($tr['pln_target'] ?? 0);
                    $company_target_num += (float) ($tr['company_target'] ?? 0);
                }
            } else {
                $target = $this->TargetModel
                    ->getTotalTarget($targetUrl, $year)
                    ->getRowArray();

                $pln_target_num     = isset($target['total_pln']) ? (float) $target['total_pln'] : 0;
                $company_target_num = isset($target['total_company']) ? (float) $target['total_company'] : 0;
            }

            $accumulativeAchievement     = $this->getAccumulativeAchievement($url_akses, $date, $volexCluster);
            $data['PowerPlantHealth'] = $this->DashboardModel->getPowerPlantHealth($project['id_project'], $date)[0] ?? [];

            // $moduleEfficiencyFromTable = $this->ProjectModel->getModuleEfficiencyByProjectYear($url_akses, $year);

            $moduleEfficiencyFromTable = $this->ProjectModel->getModuleEfficiencyByProjectYear($url_akses, $year);   // yearly

            $em = is_numeric($moduleEfficiencyFromTable) ? (float)$moduleEfficiencyFromTable : (float)$project['efesiensi_modul'];

            // $em = (float) $project['efesiensi_modul'];
            $ma = (float) $project['modul_area'];

            $total_e   = 0;
            $total_energy_daily   = 0;
            $total_pot = 0;
            $export    = 0;

            // ================= REAL ENERGY =================
            // foreach ($energy as $e) {
            //     $ex = round($e['last_ex'], 2) - round($e['first_ex'], 2);
            //     $im = round($e['last_im'], 2) - round($e['first_im'], 2);
            //     $real = ($ex - $im) * $e['fkm_utama'];
            //     $real = round($real, 2);

            //     $export  += $ex * $e['fkm_utama'];
            //     $total_e += $real;
            // }
            //  if ($year < 2020) {
            // Jika tahun di bawah 2019
            // foreach ($energy as $e) {
            //     $total_e += round($e['energy_production'], 2);
            // }
            // } else {
            //     // Jika tahun 2019 ke atas
            //     $list_cluster = $this->ProjectModel->getClusterByProject($url_akses)->getResultArray();
            //     foreach ($list_cluster as $lc2) {
            //         // var_dump($lc2['id_cluster']); die;
            //         $data2 = $this->energyYear($url_akses, $year, $lc2['id_cluster']);
            //         // var_dump($data2);

            //         foreach ($data2 as $e) {
            //             $formattedDate = $e['month'];
            //             if ($formattedDate < 10) {
            //                 $month = '0' . $formattedDate;
            //             } else {
            //                 $month = $formattedDate;
            //             }


            //             $month_konverter =  date("$year-$month");

            //             $cek_offset =  energyOffsetMonth($month_konverter, $url_akses, $lc2['id_cluster']);

            //             if ($cek_offset === false) {
            //                 $ex = round($e['last_ex'], 2) - round($e['first_ex'], 2);
            //                 $im = round($e['last_im'], 2) - round($e['first_im'], 2);
            //                 $real = ($ex - $im) * $e['fkm_utama'];
            //                 $real = round($real, 2);
            //                 $total_e += $real;
            //             } else {
            //                 // if energy meter change, check the offset
            //                 $real = $cek_offset['real'] * $e['fkm_utama'];
            //                 $export = $cek_offset['export'] * $e['fkm_utama'];

            //                 $total_e += $real;
            //             }
            //         }
            //     }
            // }


            // energy daily

            $today = date('Y-m-d');
            $energydaily     = $this->energyday($url_akses, $today, $id_cluster);

            if ($today === $today) {
                // foreach ($energydaily as $e) {
                //     $ex = round($e['last_ex'], 2) - round($e['first_ex'], 2);
                //     $im = round($e['last_im'], 2) - round($e['first_im'], 2);

                //     $real = ($ex - $im) * (float)$e['fkm_utama'];
                //     $total_energy_daily += round($real, 2);
                // }
                foreach ($energydaily as $e) {

                    $cek_offset = energyOffset($today, $url_akses, $e['id_cluster']);

                    if ($cek_offset === false) {
                        $ex = round($e['last_ex'], 2) - round($e['first_ex'], 2);
                        $im = round($e['last_im'], 2) - round($e['first_im'], 2);

                        $real = ($ex - $im) * (float)$e['fkm_utama'];
                        $total_energy_daily += round($real, 2);
                    } else {
                        // jika ada pergantian meter, pakai offset harian
                        $real   = $cek_offset['real'] * (float)$e['fkm_utama'];
                        $export = $cek_offset['export'] * (float)$e['fkm_utama'];

                        $total_energy_daily += round($real, 2);
                    }
                }
            } else {
                foreach ($energydaily as $e) {
                    $total_energy_daily += round($e['energy_production'], 2);
                }
            }

            $yesterday = date('Y-m-d', strtotime($today . ' -1 day'));
            $energyYesterday = $this->energyday($url_akses, $yesterday, $id_cluster);

            $total_e_yesterday = 0;


            foreach ($energyYesterday as $ey) {
                $total_e_yesterday += round($ey['energy_production'], 2);
            }

            $diff_percent = 0;
            $status_trend = 'neutral'; // up, down, neutral

            if ($total_e_yesterday > 0) {
                $diff_percent = (($total_energy_daily - $total_e_yesterday) / $total_e_yesterday) * 100;
                $status_trend = ($diff_percent > 0) ? 'up' : (($diff_percent < 0) ? 'down' : 'neutral');
            } elseif ($total_energy_daily > 0) {
                $diff_percent = 100; // Jika kemarin 0 dan sekarang ada isinya
                $status_trend = 'up';
            }

            $data['compare_yesterday'] = [
                // 'percent' => abs(round($diff_percent, 1)),
                'percent' => number_format(abs($diff_percent), 1, ',', ''),
                'status'  => $status_trend,
                'val_yesterday' => $total_e_yesterday
            ];

            $list_cluster = $this->ProjectModel->getClusterByProject($url_akses)->getResultArray();
            foreach ($list_cluster as $lc2) {
                $data2 = $this->energyYear($url_akses, $year, $lc2['id_cluster']);
                foreach ($data2 as $e) {

                    $total_e += (float) ($e['energy_production'] ?? 0);
                }
            }

            // ================= POTENTIAL ENERGY =================
            foreach ($irradiance as $val) {
                $ep = ($ma * $em * $val) / 1000;
                $ep = round($ep, 2);

                $total_pot += $ep;
            }

            // ================= PR =================
            $pr = ($total_pot > 0)
                ? round(($total_e / $total_pot) * 100, 2)
                : 0;

            // $pln_target_num     = (float) $target['total_pln'];
            // $company_target_num = (float) $target['total_company'];
            // $pln_target_num     = isset($target['total_pln']) ? (float) $target['total_pln'] : 0;
            // $company_target_num = isset($target['total_company']) ? (float) $target['total_company'] : 0;


            $achievement_percent = $company_target_num > 0
                ? ($total_e / $company_target_num) * 100
                : 0;

            $remaining_percent = max(0, 100 - $achievement_percent);

            //  $company_percent = $company_target_num > 0
            // ? min(100, round(($total_e / $company_target_num) * 100, 1))
            // : 0;

            // $pln_percent = $pln_target_num > 0
            // ? min(100, round(($total_e / $pln_target_num) * 100, 1))
            // : 0;
            $company_percent = $company_target_num > 0
                ? round(($total_e / $company_target_num) * 100, 1)
                : 0;

            $pln_percent = $pln_target_num > 0
                ? round(($total_e / $pln_target_num) * 100, 1)
                : 0;

            $pln_target     = rupiah2($pln_target_num);
            $company_target = rupiah2($company_target_num);

            $data['total_e']   = $total_energy_daily;
            $data['total_pot'] = $total_pot;
            $data['pr']        = $pr;
            $data['export']    = $export;

            // Achievement
            $data['pln_target']     = $pln_target;
            $data['company_target'] = $company_target;
            $data['achievement_percent'] = round($achievement_percent, 1);
            $data['remaining_percent']   = round($remaining_percent, 1);
            $data['energy_deliverd_month'] = rupiah2($total_e);
            $data['pln_percent']   = $pln_percent;
            $data['company_percent'] = $company_percent;

            // Accumulative Achievement
            $data['accumulative_pln_target']     = $accumulativeAchievement['accumulative_pln_target'];
            $data['accumulative_company_target'] = $accumulativeAchievement['accumulative_company_target'];
            $data['accumulative_achievement_percent'] = $accumulativeAchievement['accumulative_achievement_percent'];
            $data['accumulative_remaining_percent']   = $accumulativeAchievement['accumulative_remaining_percent'];
            $data['accumulative_total_e'] = $accumulativeAchievement['accumulative_total_e'];
            $data['accumulative_pln_percent']   = $accumulativeAchievement['accumulative_pln_percent'];
            $data['accumulative_company_percent'] = $accumulativeAchievement['accumulative_company_percent'];

            $date = \DateTime::createFromFormat('Y-m-d', "$year-12-31");
            $jml_hari = (int) $date->format('z') + 1;

            $foh = $this->EnergyModel->TripYearCategory($url_akses, $year, 'FOH');
            $moh =  $this->EnergyModel->TripYearCategory($url_akses, $year, 'MOH');
            $poh =  $this->EnergyModel->TripYearCategory($url_akses, $year, 'POH');

            // $total_foh = $foh && isset($foh->total) ? $foh->total : 0;
            // $total_moh = $moh && isset($moh->total) ? $moh->total : 0;
            // $total_poh = $poh && isset($poh->total) ? $poh->total : 0;

            $total_foh = (float) ($foh->total ?? 0);
            $total_moh = (float) ($moh->total ?? 0);
            $total_poh = (float) ($poh->total ?? 0);

            $ph_all = $jml_hari * 12;
            $uh_all = $total_foh + $total_moh + $total_poh;
            $ah_all = $ph_all - $uh_all;


            // Prevent division by zero for EAF and SF percentage calculations
            $data['eaf_persentase'] = $ph_all == 0 ? 0 : ($ah_all / $ph_all) * 100;

            /* PV */
            // $pvYear = $this->EnergyModel->getActivePowerPVYearly($year, $url_akses)->getResultArray();

            // $pvPower = 0;
            // foreach ($pvYear as $pv) {
            //     $pvPower += (float) $pv['active_power'];
            // }

            // $snList = $this->db
            //     ->table('tb_devices')
            //     ->select('sn')
            //     ->where('kode_project', $url_akses)
            //     ->where('device_type', 'Inverter')
            //     ->get()
            //     ->getResultArray();

            // $snArray = array_column($snList, 'sn');

            // $pvYearData = $this->EnergyModel->getActivePowerPVYearlybysn($year, $url_akses, $snArray)->getResultArray();
            // $pvPower = 0;
            // foreach ($pvYearData as $pv) {
            //     $pvPower += (float) $pv['active_power']; // akumulasi semua SN
            // }


            // /* GRID */
            // $gridYear = $this->EnergyModel->getGridPowerYearly($year, $url_akses);

            // $gridPower = (float) ($gridYear['active_power'] ?? 0);

            // // $data['pvPower']    = $pvPower;
            // $data['gridPower'] = $gridPower;
            // $data['current_power'] = $pvPower + $gridPower;

            // $data['pvHasError']    = ($pvPower <= 0);
            // $data['gridHasError']  = ($gridPower <= 0);

            //  $data['totalActivePower'] = $pvPower;

            // Reliability data
            $reliabilityRaw = $this->EnergyModel->getSystemReliabilityRaw($url_akses, $year, $id_cluster);
            $total_outage = array_sum(array_column($reliabilityRaw, 'outage_hours'));
            $total_freq   = array_sum(array_column($reliabilityRaw, 'failure_freq'));
        } elseif ($filter_by == 'fiscal_year') {



            $project = $data['project'];

            $irradiance = $this->potentialsRangeMonthly($url_akses, $start_month, $end_month);
            $target     = $this->TargetModel->getTotalTargetRange($targetUrl, $start_month, $end_month)->getResultArray();
            $targetRows = $target;

            $pln_target_num = 0;
            $company_target_num = 0;

            foreach ($targetRows as $tr) {
                $pln_target_num     += (float) ($tr['pln_target'] ?? 0);
                $company_target_num += (float) ($tr['company_target'] ?? 0);
            }

            $accumulativeAchievement = $this->getAccumulativeAchievementRange($url_akses, $start_month, $end_month, $volexCluster);

            $data['PowerPlantHealth'] = [
                'eaf'         => $data['eaf_persentase'] ?? 0,
                'reliability' => $data['reliability'] ?? 0,
            ];

            $yearem = (int) substr($end_month, 0, 4);

            $moduleEfficiencyFromTable = $this->ProjectModel->getModuleEfficiencyByProjectYear($url_akses, $yearem);
            $em = is_numeric($moduleEfficiencyFromTable)
                ? (float)$moduleEfficiencyFromTable
                : (float)$project['efesiensi_modul'];

            $ma = (float)$project['modul_area'];

            $total_e   = 0;
            $total_energy_daily   = 0;
            $total_pot = 0;
            $export    = 0;

            // energy daily

            $today = date('Y-m-d');
            $energydaily     = $this->energyday($url_akses, $today, $id_cluster);

            if ($today === $today) {

                // foreach ($energydaily as $e) {
                //     $ex = round($e['last_ex'], 2) - round($e['first_ex'], 2);
                //     $im = round($e['last_im'], 2) - round($e['first_im'], 2);

                //     $real = ($ex - $im) * (float)$e['fkm_utama'];
                //     $total_energy_daily += round($real, 2);
                // }

                foreach ($energydaily as $e) {

                    $cek_offset = energyOffset($today, $url_akses, $e['id_cluster']);

                    if ($cek_offset === false) {
                        $ex = round($e['last_ex'], 2) - round($e['first_ex'], 2);
                        $im = round($e['last_im'], 2) - round($e['first_im'], 2);

                        $real = ($ex - $im) * (float)$e['fkm_utama'];
                        $total_energy_daily += round($real, 2);
                    } else {
                        // jika ada pergantian meter, pakai offset harian
                        $real   = $cek_offset['real'] * (float)$e['fkm_utama'];
                        $export = $cek_offset['export'] * (float)$e['fkm_utama'];

                        $total_energy_daily += round($real, 2);
                    }
                }
            } else {
                foreach ($energydaily as $e) {
                    $total_energy_daily += round($e['energy_production'], 2);
                }
            }

            $yesterday = date('Y-m-d', strtotime($today . ' -1 day'));
            $energyYesterday = $this->energyday($url_akses, $yesterday, $id_cluster);

            $total_e_yesterday = 0;


            foreach ($energyYesterday as $ey) {
                $total_e_yesterday += round($ey['energy_production'], 2);
            }

            $diff_percent = 0;
            $status_trend = 'neutral'; // up, down, neutral

            if ($total_e_yesterday > 0) {
                $diff_percent = (($total_energy_daily - $total_e_yesterday) / $total_e_yesterday) * 100;
                $status_trend = ($diff_percent > 0) ? 'up' : (($diff_percent < 0) ? 'down' : 'neutral');
            } elseif ($total_energy_daily > 0) {
                $diff_percent = 100; // Jika kemarin 0 dan sekarang ada isinya
                $status_trend = 'up';
            }

            $data['compare_yesterday'] = [
                // 'percent' => abs(round($diff_percent, 1)),
                'percent' => number_format(abs($diff_percent), 1, ',', ''),
                'status'  => $status_trend,
                'val_yesterday' => $total_e_yesterday
            ];

            $list_cluster = $this->ProjectModel->getClusterByProject($url_akses)->getResultArray();

            foreach ($list_cluster as $cluster) {

                if ($volexCluster !== null && (string) $cluster['id_cluster'] !== (string) $volexCluster) {
                    continue;
                }
                $energy = $volexCluster === null
                    ? $this->EnergyModel->realEnergyRealtimeRangeMonth($url_akses, $start_month, $end_month, $cluster['id_cluster'])
                    : $this->volexMonthlyEnergy($url_akses, $start_month, $end_month, $volexCluster);

                foreach ($energy as $e) {
                    // $yearMonth = $e['year'] . '-' . str_pad($e['month'], 2, '0', STR_PAD_LEFT);

                    // $cek_offset = energyOffsetMonth(
                    //     $yearMonth,
                    //     $url_akses,
                    //     $cluster['id_cluster']
                    // );

                    // if ($cek_offset === false) {
                    //     $ex = round($e['last_ex'], 2) - round($e['first_ex'], 2);
                    //     $im = round($e['last_im'], 2) - round($e['first_im'], 2);
                    //     $real = ($ex - $im) * (float)$e['fkm_utama'];
                    // } else {
                    //     $real = $cek_offset['real'] * (float)$e['fkm_utama'];
                    // }

                    // $total_e += round($real, 2);
                    $total_e += (float) ($e['energy_production'] ?? 0);
                }
            }

            foreach ($irradiance as $val) {
                $total_pot += round(($ma * $em * (float)$val) / 1000, 2);
            }
            // ================= PR =================

            $pr = ($total_pot > 0)
                ? round(($total_e / $total_pot) * 100, 2)
                : 0;

            // $pln_target_num     = (float) $target['total_pln'];
            // $company_target_num = (float) $target['total_company'];
            //  $pln_target_num     = isset($target['total_pln']) ? (float) $target['total_pln'] : 0;
            // $company_target_num = isset($target['total_company']) ? (float) $target['total_company'] : 0;


            $achievement_percent = $company_target_num > 0
                ? ($total_e / $company_target_num) * 100
                : 0;

            $remaining_percent = max(0, 100 - $achievement_percent);

            // $company_percent = $company_target_num > 0
            // ? min(100, round(($total_e / $company_target_num) * 100, 1))
            // : 0;

            // $pln_percent = $pln_target_num > 0
            // ? min(100, round(($total_e / $pln_target_num) * 100, 1))
            // : 0;
            $company_percent = $company_target_num > 0
                ? round(($total_e / $company_target_num) * 100, 1)
                : 0;

            $pln_percent = $pln_target_num > 0
                ? round(($total_e / $pln_target_num) * 100, 1)
                : 0;

            $pln_target     = rupiah2($pln_target_num);
            $company_target = rupiah2($company_target_num);

            $data['total_e']   = $total_energy_daily;
            $data['total_pot'] = $total_pot;
            $data['pr']        = $pr;
            $data['export']    = $export;

            // Achievement
            $data['pln_target']     = $pln_target;
            $data['company_target'] = $company_target;
            $data['achievement_percent'] = round($achievement_percent, 1);
            $data['remaining_percent']   = round($remaining_percent, 1);
            $data['energy_deliverd_month'] = rupiah2($total_e);
            $data['pln_percent']   = $pln_percent;
            $data['company_percent'] = $company_percent;

            // Accumulative Achievement
            $data['accumulative_pln_target']     = $accumulativeAchievement['accumulative_pln_target'];
            $data['accumulative_company_target'] = $accumulativeAchievement['accumulative_company_target'];
            $data['accumulative_achievement_percent'] = $accumulativeAchievement['accumulative_achievement_percent'];
            $data['accumulative_remaining_percent']   = $accumulativeAchievement['accumulative_remaining_percent'];
            $data['accumulative_total_e'] = $accumulativeAchievement['accumulative_total_e'];
            $data['accumulative_pln_percent']   = $accumulativeAchievement['accumulative_pln_percent'];
            $data['accumulative_company_percent'] = $accumulativeAchievement['accumulative_company_percent'];

            $start = strtotime($start_month . '-01');
            $end   = strtotime(date('Y-m-t', strtotime($end_month . '-01')));

            $jml_hari = (int) (($end - $start) / 86400) + 1;

            $foh = $this->EnergyModel->TripRangeCategory($url_akses, $start_month, $end_month, 'FOH');
            $moh = $this->EnergyModel->TripRangeCategory($url_akses, $start_month, $end_month, 'MOH');
            $poh = $this->EnergyModel->TripRangeCategory($url_akses, $start_month, $end_month, 'POH');

            $total_foh = $foh && isset($foh->total) ? $foh->total : 0;
            $total_moh = $moh && isset($moh->total) ? $moh->total : 0;
            $total_poh = $poh && isset($poh->total) ? $poh->total : 0;

            $ph_all = $jml_hari * 12;
            $uh_all = $total_foh + $total_moh + $total_poh;
            $ah_all = $ph_all - $uh_all;


            // Prevent division by zero for EAF and SF percentage calculations
            $data['eaf_persentase'] = $ph_all == 0 ? 0 : ($ah_all / $ph_all) * 100;


            $reliabilityRaw = $this->EnergyModel->getSystemReliabilityRawRange($url_akses, $start_month, $end_month, $id_cluster);
            $total_outage = array_sum(array_column($reliabilityRaw, 'outage_hours'));
            $total_freq   = array_sum(array_column($reliabilityRaw, 'failure_freq'));
        }

        $data['month'] = $month;
        $data['year'] = $year;
        $data['filter_by'] = $filter_by;
        if (empty($filter_value)) {
            $filter_value = date('Y-m-d');
        }
        $data['filter_value'] = $filter_value;

        $data['filter_active'] = $filter_active;

        $data['id_cluster'] = $id_cluster;


        // Alarm
        $data['alarm_critical'] = $this->EnergyModel->getAlarmClusterTotal($url_akses, 'Critical', $id_cluster);
        $data['alarm_major'] = $this->EnergyModel->getAlarmClusterTotal($url_akses, 'Major', $id_cluster);
        $data['alarm_minor'] = $this->EnergyModel->getAlarmClusterTotal($url_akses, 'Minor', $id_cluster);
        $data['alarm_warning'] = $this->EnergyModel->getAlarmClusterTotal($url_akses, 'Warning', $id_cluster);


        // Reliability proces
        $data['reliability_score'] = $this->calculateSingleReliability($total_outage, $total_freq, $jml_hari);
        $data['alarmsProject'] = $this->EnergyModel->getActiveAlarms(
            $volexCluster === null ? $url_akses : [$volexCluster => $url_akses]
        );
        // var_dump($data['alarmsProject']); die;

        $pv_system = $data['project']['pv_system'];

        // =========================
        // HEALTH CATEGORY
        // =========================
        $data['plantHealthCategory'] = [
            'plant_health' => $plantHealthByFilter['plant_health'] ?? 0,
        ];
        // end
        $category = $data['project']['category'];
        $cod = $data['project']['cod'];
        $data['category'] = $category;



        // list fiscal project
        $data['get_target_year'] = $this->TargetModel->getTotalTargetPerYearStrict($targetUrl)->getResultArray();
        if ($url_akses === self::VOLEX_URL) {
            $firstFiscalYear = 2026;
            $latestTarget = $this->db->table('tbl_energy_target')
                ->selectMax('tahun', 'last_target_date')
                ->where('id_project', self::VOLEX_URL)
                ->get()
                ->getRowArray();

            $latestDate = new \DateTimeImmutable($latestTarget['last_target_date'] ?? 'today');
            $lastFiscalYear = (int) $latestDate->format('Y') - ((int) $latestDate->format('n') < 11 ? 1 : 0);
            $lastFiscalYear = max($firstFiscalYear, $lastFiscalYear);
            $fiscalYearList = [];

            for ($year = $lastFiscalYear; $year >= $firstFiscalYear; $year--) {
                $start = new \DateTimeImmutable(sprintf('%04d-11-01', $year));
                $end = $start->modify('+11 months');
                $number = $year - $firstFiscalYear + 1;
                $startMonth = $start->format('Y-m');
                $endMonth = $end->format('Y-m');

                $fiscalYearList[] = [
                    'no'            => count($fiscalYearList) + 1,
                    'year'          => $year,
                    'fiscal_number' => $number,
                    'fiscal_label'  => sprintf('%d (%s - %s)', $number, $start->format('M Y'), $end->format('M Y')),
                    'start_month'   => $startMonth,
                    'end_month'     => $endMonth,
                    'fiscal_value'  => $startMonth . '|' . $endMonth,
                ];
            }
        } else {
            $rowsTarget = $data['get_target_year'] ?? [];
            $cod_year     = (int) date('Y', strtotime($cod ?? date('Y-m-d')));
            $current_year = (int) date('Y');

            $dates = array_column($rowsTarget, 'tanggal');
            sort($dates);

            $base_date  = $dates[0] ?? ($cod ?? date('Y-m-d'));
            $base_month = (int) date('m', strtotime($base_date));
            $base_year  = (int) date('Y', strtotime($base_date));

            $fiscal_start_year  = null;
            $fiscal_start_month = null;

            foreach ($rowsTarget as $row) {
                if (!empty($row['fiscal'])) {
                    $parts = explode('-', $row['fiscal']); // contoh: 2025-12
                    $fiscal_start_year  = (int) ($parts[0] ?? 0);
                    $fiscal_start_month = (int) ($parts[1] ?? 0);
                    break;
                }
            }

            if (!$fiscal_start_year || !$fiscal_start_month) {
                $fiscal_start_year  = $base_year;
                $fiscal_start_month = $base_month;
            }

            $isSpecialFiscal = in_array($url_akses, ['b7ZRTA', 'RLbTfs'], true);

            // FIX: untuk non-special, jangan sampai fiscal_start_year > cod_year
            if (!$isSpecialFiscal && $fiscal_start_year > $cod_year) {
                $fiscal_start_year = $cod_year;
            }

            $fiscalYearList = [];
            $no = 1;

            for ($year = $current_year; $year >= $cod_year; $year--) {

                if ($isSpecialFiscal) {
                    // SPECIAL: fiscal 12 bulan
                    $fiscal_number = ($year - $fiscal_start_year) + 1;

                    $start_date  = strtotime($year . '-' . $fiscal_start_month . '-01');
                    $end_date    = strtotime('+11 months', $start_date);
                    $start_label = date('M Y', $start_date);
                    $end_label   = date('M Y', $end_date);
                } else {
                    // NON-SPECIAL: split seperti mekanisme awal
                    $fiscal_number = ($year - $fiscal_start_year);

                    if ($year === $fiscal_start_year) {
                        // contoh: Feb 2017 - Dec 2017
                        $start_date  = strtotime($year . '-' . $fiscal_start_month . '-01');
                        $end_date    = strtotime($year . '-12-01');
                        $start_label = date('M Y', $start_date);
                        $end_label   = date('M Y', $end_date);
                    } else {
                        // contoh: Jan 2018 - Dec 2018
                        $start_date  = strtotime($year . '-01-01');
                        $end_date    = strtotime($year . '-12-01');
                        $start_label = date('M Y', $start_date);
                        $end_label   = date('M Y', $end_date);
                    }
                }

                $fiscal_label = $fiscal_number . ' (' . $start_label . ' - ' . $end_label . ')';

                $fiscalYearList[] = [
                    'no'            => $no,
                    'year'          => $year,
                    'fiscal_number' => $fiscal_number,
                    'fiscal_label'  => $fiscal_label,
                    'start_month'   => date('Y-m', $start_date),
                    'end_month'     => date('Y-m', $end_date),

                    // ini value buat dikirim saat option dipilih
                    'fiscal_value'  => date('Y-m', $start_date) . '|' . date('Y-m', $end_date),
                ];

                $no++;
            }
        }

        $data['fiscal_year_list'] = $fiscalYearList;




        if ($pv_system == 'Hybrid') {

            //  $snList = $this->db
            //         ->table('tb_devices')
            //         ->select('sn')
            //         ->where('kode_project', $url_akses)
            //         ->where('device_type', 'battery') // kalau ada
            //         ->get()
            //         ->getResultArray();

            //     $defaultBattery = [
            //         'power'   => 0,
            //         'current' => 0,
            //         'voltage' => 0,
            //         'soc'     => 0,
            //         'soh'     => 0,
            //     ];

            //     $totalBattery = $defaultBattery;
            //     $socCount = 0;
            //     $sohCount = 0;
            //     $volCount = 0;
            //     $minSoc = null;
            //     $maxSoc = null;


            //     $defaultBattery = [
            //         'power'   => 0,
            //         'current' => 0,
            //         'voltage' => 0,
            //         'soc'     => 0,
            //         'soh'     => 0,
            //     ];
            //   $dailyTime = null;

            //     if ($filter_by === 'daily') {
            //         $rowTime = $this->dbbattery->query("
            //             SELECT created_at
            //             FROM tb_power_battery
            //             WHERE DATE(created_at) = ?
            //             ORDER BY created_at DESC
            //             LIMIT 1
            //         ", [$date])->getRowArray();

            //         $dailyTime = $rowTime['created_at'] ?? null;
            //     }


            //   foreach ($snList as $row) {
            //     $sn = $row['sn'];

            //     if ($filter_by === 'daily') {
            //         if (!$dailyTime) continue;

            //         $battery = $this->EnergyModel
            //             ->getBatteryData('daily', $dailyTime, $sn);


            //     } elseif ($filter_by === 'monthly') {

            //         $battery = $this->EnergyModel
            //             ->getBatteryData('monthly', $month, $sn);

            //     } elseif ($filter_by === 'yearly') {

            //         $battery = $this->EnergyModel
            //             ->getBatteryData('yearly', $year, $sn);

            //     } else {
            //         $battery = null;
            //     }

            //     if (!$battery) continue;

            //     $totalBattery['power']   += (float) $battery['power'];
            //     $totalBattery['current'] += (float) $battery['current'];

            //     if ($battery['voltage'] > 0) {
            //         $totalBattery['voltage'] += $battery['voltage'];
            //         $volCount++;
            //     }

            //     if ($battery['soc'] > 0) {
            //         $totalBattery['soc'] += $battery['soc'];
            //         $socCount++;
            //     }

            //     if ($battery['soh'] > 0) {
            //         $totalBattery['soh'] += $battery['soh'];
            //         $sohCount++;
            //     }


            //     $minSoc = $battery['soc_min'];
            //     $maxSoc = $battery['soc_max'];

            // }


            // if ($volCount > 0) $totalBattery['voltage'] /= $volCount;
            // if ($socCount > 0) $totalBattery['soc'] /= $socCount;
            // if ($sohCount > 0) $totalBattery['soh'] /= $sohCount;

            // $data['battery'] = $totalBattery;
            // $data['battery_min_soc'] = $minSoc;
            // $data['battery_max_soc'] = $maxSoc;

            // Battery real time

            $snList = $this->db
                ->table('tb_devices')
                ->select('sn')
                ->where('kode_project', $url_akses)
                ->where('device_type', 'battery')
                ->get()
                ->getResultArray();

            $defaultBattery = [
                'power'   => 0,
                'current' => 0,
                'voltage' => 0,
                'soc'     => 0,
                'soh'     => 0,
            ];

            $totalBattery = $defaultBattery;
            $socCount = 0;
            $sohCount = 0;
            $volCount = 0;
            $minSoc = null;
            $maxSoc = null;

            // selalu ambil latest battery time hari ini
            // $rowTime = $this->dbbattery->query("
            //     SELECT created_at
            //     FROM tb_power_battery
            //     WHERE DATE(created_at) = ?
            //     ORDER BY created_at DESC
            //     LIMIT 1
            // ", [$flowDate])->getRowArray();

            // $dailyTime = $rowTime['created_at'] ?? null;

            $dailyTime = $pvLastUpdate;

            foreach ($snList as $row) {
                $sn = $row['sn'];

                if (!$dailyTime) {
                    continue;
                }

                $battery = $this->EnergyModel->getBatteryData('daily', $dailyTime, $sn);

                if (!$battery) continue;

                $totalBattery['power']   += (float) $battery['power'];
                $totalBattery['current'] += (float) $battery['current'];

                if ($battery['voltage'] > 0) {
                    $totalBattery['voltage'] += $battery['voltage'];
                    $volCount++;
                }

                if ($battery['soc'] > 0) {
                    $totalBattery['soc'] += $battery['soc'];
                    $socCount++;
                }

                if ($battery['soh'] > 0) {
                    $totalBattery['soh'] += $battery['soh'];
                    $sohCount++;
                }

                // $minSoc = $battery['soc_min'];
                // $maxSoc = $battery['soc_max'];

            }

            $socLimit = $this->EnergyModel->getBatterySocLimit();
            $minSoc = $socLimit['soc_low'];
            $maxSoc = $socLimit['soc_hi'];


            if ($volCount > 0) $totalBattery['voltage'] /= $volCount;
            if ($socCount > 0) $totalBattery['soc'] /= $socCount;
            if ($sohCount > 0) $totalBattery['soh'] /= $sohCount;

            $data['battery'] = $totalBattery;
            $data['battery_min_soc'] = $minSoc;
            $data['battery_max_soc'] = $maxSoc;
        }

        return $data;
    }




    // public function getServiceHours($filter, $filterValue, $urlAkses)
    // {
    //     $energyModel = new \App\Models\EnergyModel();

    //     if ($filter === 'monthly') {
    //         $data = $this->EnergyModel->getServiceHoursMonthlySummary($filterValue, $urlAkses);
    //     } elseif ($filter === 'annual') {
    //         $data = $this->EnergyModel->getServiceHoursAnnualSummary($filterValue, $urlAkses);
    //     } else {
    //         $data = [
    //             'labels'  => [],
    //             'pv'      => [],
    //             'hybrid'  => [],
    //             // 'genset'  => [],
    //         ];
    //     }

    //     return $this->response->setJSON($data);
    // }

    public function getServiceHours($filter, $filterValue, $urlAkses)
    {
        $energyModel = new \App\Models\EnergyModel();

        if ($filter === 'monthly') {
            $data = $this->EnergyModel->getServiceHoursMonthlySummary($filterValue, $urlAkses);
        } elseif ($filter === 'annual') {
            $data = $this->EnergyModel->getServiceHoursAnnualSummary($filterValue, $urlAkses);
        } elseif ($filter === 'range') {

            $parts = explode('__', $filterValue);

            $startMonth = $parts[0] ?? '';
            $endMonth   = $parts[1] ?? '';

            $data = $this->EnergyModel->getServiceHoursRangeSummary($startMonth, $endMonth, $urlAkses);
        } else {
            $data = [
                'labels'      => [],
                'year_labels' => [],
                'pv'          => [],
                'hybrid'      => [],
                'genset'      => [],
            ];
        }

        return $this->response->setJSON($data);
    }

    // public function getServiceHours($filter, $filterValue, $urlAkses)
    // {
    //     $labels  = [];
    //     $offgrid = [];
    //     $hybrid  = [];
    //     $genset  = [];

    //     if ($filter === 'monthly') {

    //         $year  = date('Y', strtotime($filterValue));
    //         $month = date('m', strtotime($filterValue));
    //         $days  = cal_days_in_month(CAL_GREGORIAN, $month, $year);

    //         for ($d = 1; $d <= $days; $d++) {

    //             $date = sprintf('%04d-%02d-%02d', $year, $month, $d);

    //             $daily = $this->calculateDailyServiceHours($date, $urlAkses);

    //             $labels[]  = str_pad($d, 2, '0', STR_PAD_LEFT);
    //             $offgrid[] = $daily['offgrid'];
    //             $hybrid[]  = $daily['hybrid'];
    //             $genset[]  = $daily['genset'];
    //         }
    //     } elseif ($filter === 'annual') {

    //         $year = (int) $filterValue;

    //         for ($m = 1; $m <= 12; $m++) {

    //             $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $m, $year);

    //             $offSum = $hybSum = $genSum = 0;

    //             for ($d = 1; $d <= $daysInMonth; $d++) {
    //                 $date = sprintf('%04d-%02d-%02d', $year, $m, $d);
    //                 $daily = $this->calculateDailyServiceHours($date, $urlAkses);

    //                 $offSum += $daily['offgrid'];
    //                 $hybSum += $daily['hybrid'];
    //                 $genSum += $daily['genset'];
    //             }

    //             $labels[]  = date('M', mktime(0, 0, 0, $m, 1));
    //             $offgrid[] = round($offSum / $daysInMonth, 2);
    //             $hybrid[]  = round($hybSum / $daysInMonth, 2);
    //             $genset[]  = round($genSum / $daysInMonth, 2);
    //         }
    //     }

    //     return $this->response->setJSON([
    //         'labels'  => $labels,
    //         'pv'      => $offgrid,
    //         'hybrid'  => $hybrid,
    //         'genset'  => $genset
    //     ]);
    // }
    private function calculateDailyServiceHours($date, $urlAkses)
    {

        $offgrid = 0;
        $hybrid  = 0;
        $genset  = 0;

        $id_cluster = $this->ProjectModel->getClusterByProject($urlAkses)->getRowArray()['id_cluster'] ?? null;

        for ($h = 6; $h < 18; $h++) {

            $datetime = sprintf('%s %02d:00:00', $date, $h);

            // =====================
            // LOAD
            // =====================
            $loadData = $this->EnergyModel->load($datetime, $id_cluster)->getRowArray();
            $load = $loadData['power'] ?? 0;

            if ($load <= 0) {
                continue;
            }

            // =====================
            // PV POWER
            // =====================
            $pvData = $this->EnergyModel->pvPower($datetime, $id_cluster)->getRowArray();
            $pv = $pvData['power'] ?? 0;

            // =====================
            // DG POWER
            // =====================
            $dg1 = $this->EnergyModel->dg1Power($urlAkses, $datetime)->getRowArray()['power'] ?? 0;
            $dg2 = $this->EnergyModel->dg2Power($urlAkses, $datetime)->getRowArray()['power'] ?? 0;
            $dg  = ($dg1 > 0) ? $dg1 : $dg2;

            $sisa = $load - $pv;

            if ($sisa > 0 && $sisa < $load) {
                // PV ada tapi tidak cukup
                $hybrid++;
            } elseif ($sisa == 0) {
                // Full PV
                $offgrid++;
            } elseif ($sisa == $load) {
                // PV = 0
                $genset++;
            }
        }

        return [
            'offgrid' => $offgrid,
            'hybrid'  => $hybrid,
            'genset'  => $genset
        ];
    }

    // public function energyday($url, $date, $id_cluster)
    // {
    //     $year = (int) substr($date, 0, 4);

    //     if ($year < 2020) {
    //         // Jika tahun di bawah 2019
    //         $data = $this->EnergyModel->summaryEnergyDaily($url, $date);
    //     } else {
    //         // Jika tahun 2019 ke atas
    //         $data = $this->EnergyModel->realEnergyRealtimeThisDay($url, $date, $id_cluster);
    //     }

    //     return $data;
    // }


    public function energyday($url, $date, $id_cluster)
    {
        $today = date('Y-m-d');

        if ($date === $today) {
            $data = $this->EnergyModel->realEnergyRealtimeThisDay($url, $date, $id_cluster);
        } else {
            $data = $this->EnergyModel->summaryEnergyDaily($url, $date);
        }

        return $data;
    }
    // public function energyMonth($url, $month, $id_cluster)
    // {
    //     $year = (int) substr($month, 0, 4);

    //     if ($year < 2020) {
    //         // Jika tahun di bawah 2019
    //         $data = $this->EnergyModel->summaryEnergy($url, $month);
    //     } else {
    //         // Jika tahun 2019 ke atas
    //         $data = $this->EnergyModel->realEnergyRealtimeThisMonth($url, $month, $id_cluster)->getResultArray();
    //     }

    //     return $data;
    // }

    public function energyMonth($url, $month, $id_cluster)
    {
        $data = $this->EnergyModel->summaryEnergy($url, $month);

        if (!is_array($data)) {
            $data = [];
        }

        // hanya untuk bulan berjalan
        if ($month === date('Y-m')) {
            $todayDate     = date('Y-m-d');
            $realtimeToday = (float) $this->getRealtimeEnergyOneDay($url, $todayDate, $id_cluster);

            $found = false;

            foreach ($data as &$row) {
                $rowDate = $row['date'] ?? $row['created'] ?? null;

                if ($rowDate === $todayDate) {
                    $row['energy_production'] = round(
                        (float) ($row['energy_production'] ?? 0) + $realtimeToday,
                        2
                    );
                    $found = true;
                    break;
                }
            }
            unset($row);

            // kalau hari ini belum ada di summary, tambahkan sebagai row baru
            if (!$found && $realtimeToday > 0) {
                $data[] = [
                    'id_summary'         => null,
                    'kode_project'       => $url,
                    'energy_production'  => round($realtimeToday, 2),
                    'first_ex'           => null,
                    'last_ex'            => null,
                    'first_im'           => null,
                    'last_im'            => null,
                    'id_cluster'         => $id_cluster,
                    'created'            => $todayDate,
                    'created_at'         => $todayDate . ' 23:59:59',
                    'date'               => $todayDate,
                ];
            }
        }

        return $data;
    }
    // public function energyYear($url, $year, $id_cluster)
    // {
    //     if ($year < 2020) {
    //         // Jika tahun di bawah 2019
    //         $data = $this->EnergyModel->summaryEnergyYear($url, $year);
    //     } else {
    //         // Jika tahun 2019 ke atas
    //         $data = $this->EnergyModel->realEnergyRealtime($url, $year, $id_cluster)->getResultArray();
    //     }
    //     return $data;
    // }

    public function energyYear($url, $year, $id_cluster)
    {
        $data = $this->EnergyModel->summaryEnergyYear($url, $year);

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




    public function getEnergyAchievement($url, $date)
    {
        return $this->getEnergyAchievementForSite($url, $date, $url);
    }

    private function getEnergyAchievementForSite($url, $date, $targetUrl)
    {
        $month      = $date;
        $id_cluster = 'all';

        if (strtotime($date) !== false) {
            $month = date('Y-m', strtotime($date));
        }
        $target = $this->TargetModel->getMonthlyTarget($targetUrl, $month)->getRowArray();

        $energy  = $this->energyMonth($url, $month, $id_cluster);



        $total_e = 0;

        // $year = (int) substr($date, 0, 4);

        // if ($year < 2020) {
        //     // Jika tahun di bawah 2019
        //     foreach ($energy as $e) {
        //         $total_e += round($e['energy_production'], 2);
        //     }
        // } else {
        //     // Jika tahun 2019 ke atas
        //     foreach ($energy as $e) {
        //         $ex   = round($e['last_ex'], 2) - round($e['first_ex'], 2);
        //         $im   = round($e['last_im'], 2) - round($e['first_im'], 2);
        //         $real = ($ex - $im) * (float) $e['fkm_utama'];
        //         $total_e += round($real, 2);
        //     }
        // }

        foreach ($energy as $e) {
            $total_e += (float) ($e['energy_production'] ?? 0);;
        }

        // === TARGET ===
        $pln_target_num     = (float) ($target['total_pln'] ?? 0);
        $company_target_num = (float) ($target['total_company'] ?? 0);

        // === PERCENTAGE ===
        $achievement_percent = $company_target_num > 0
            ? round(($total_e / $company_target_num) * 100, 1)
            : 0;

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

        $remaining_percent = max(0, round(100 - $achievement_percent, 1));

        // === RETURN DATA ONLY ===
        return [
            'total_e'             => rupiah2($total_e),
            'company_target'      => rupiah2($company_target_num),
            'pln_target'          => rupiah2($pln_target_num),
            'achievement_percent' => $achievement_percent,
            'remaining_percent'   => $remaining_percent,
            'company_percent'      => $company_percent,
            'pln_percent'          => $pln_percent,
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

    //     // if ($year < 2020) {
    //     //     // Jika tahun di bawah 2019
    //     //     foreach ($energy as $e) {
    //     //         $total_e += round($e['energy_production'], 2);
    //     //     }
    //     // } else {

    //     //     $list_cluster = $this->ProjectModel->getClusterByProject($url)->getResultArray();
    //     //     foreach ($list_cluster as $lc2) {
    //     //         // var_dump($lc2['id_cluster']); die;
    //     //         $data2 = $this->energyYear($url, $year, $lc2['id_cluster']);
    //     //         // var_dump($data2);

    //     //         foreach ($data2 as $e) {
    //     //             $formattedDate = $e['month'];
    //     //             if ($formattedDate < 10) {
    //     //                 $month = '0' . $formattedDate;
    //     //             } else {
    //     //                 $month = $formattedDate;
    //     //             }


    //     //             $month_konverter =  date("$year-$month");

    //     //             $cek_offset =  energyOffsetMonth($month_konverter, $url, $lc2['id_cluster']);

    //     //             if ($cek_offset === false) {
    //     //                 $ex = round($e['last_ex'], 2) - round($e['first_ex'], 2);
    //     //                 $im = round($e['last_im'], 2) - round($e['first_im'], 2);
    //     //                 $real = ($ex - $im) * $e['fkm_utama'];
    //     //                 $real = round($real, 2);
    //     //                 $total_e += $real;
    //     //             } else {
    //     //                 // if energy meter change, check the offset
    //     //                 $real = $cek_offset['real'] * $e['fkm_utama'];
    //     //                 $total_e += $real;
    //     //             }
    //     //         }
    //     //     }
    //     // }

    //     foreach ($energy as $e) {
    //         $total_e += round($e['energy_production'], 2);
    //     }



    //     // === TARGET ===
    //     $pln_target_num     = (float) ($target['total_pln'] ?? 0);
    //     $company_target_num = (float) ($target['total_company'] ?? 0);

    //     // === PERCENTAGE ===
    //     $achievement_percent = $company_target_num > 0
    //         ? round(($total_e / $company_target_num) * 100, 1)
    //         : 0;

    //     $remaining_percent = max(0, round(100 - $achievement_percent, 1));

    //     // === PERCENTAGE ===
    //     $company_percent = $company_target_num > 0
    //         ? round(($total_e / $company_target_num) * 100, 1)
    //         : 0;

    //     $pln_percent = $pln_target_num > 0
    //         ? round(($total_e / $pln_target_num) * 100, 1)
    //         : 0;

    //     // === LIMIT ===
    //     $company_percent = min($company_percent, 100);
    //     $pln_percent     = min($pln_percent, 100);

    //     // === RETURN DATA ONLY ===
    //     return [
    //         'accumulative_total_e'             => rupiah2($total_e),
    //         'accumulative_company_target'      => rupiah2($company_target_num),
    //         'accumulative_pln_target'          => rupiah2($pln_target_num),
    //         'accumulative_achievement_percent' => $achievement_percent,
    //         'accumulative_remaining_percent'   => $remaining_percent,
    //         'accumulative_pln_percent'    => $pln_percent,
    //         'accumulative_company_percent' => $company_percent,
    //     ];
    // }

    public function getAccumulativeAchievement($url, $date, $volexCluster = null)
    {
        $volexCluster = $url === self::VOLEX_URL && in_array((string) $volexCluster, ['14', '15'], true) ? $volexCluster : null;
        $id_cluster = $volexCluster ?? 'all';

        // =========================
        // ENERGY ONLY
        // =========================
        if (preg_match('/^\d{4}-\d{2}$/', $date)) {
            // kalau format 2026-01 => ambil bulanan
            // $month  = $date;
            // $year   = (int) substr($month, 0, 4);
            // $energy = $this->energyMonth($url, $month, $id_cluster);

            $end_month   = $date;
            $year        = (int) substr($end_month, 0, 4);
            $start_month = $year . '-01';

            $energy = $volexCluster === null
                ? $this->EnergyModel->realEnergyRealtimeRangeMonth($url, $start_month, $end_month)
                : $this->volexMonthlyEnergy($url, $start_month, $end_month, $volexCluster);
        } else {
            // selain itu tetap tahunan seperti sekarang
            $year = $date;
            if (preg_match('/^\d{4}$/', $date)) {
                $year = (int) $date;
            } elseif (strtotime($date) !== false) {
                $year = date('Y', strtotime($date));
            }

            $energy = $this->energyYear($url, $year, $id_cluster);
        }

        // target tetap seperti logic lama
        $target = $this->TargetModel->getTotalTargetPerYear($volexCluster === null ? $url : self::VOLEX_URL, $year)->getRowArray();

        $total_e = 0;
        foreach ($energy as $e) {
            $total_e += round((float) ($e['energy_production'] ?? 0), 2);
        }

        // === TARGET ===
        $pln_target_num     = (float) ($target['total_pln'] ?? 0);
        $company_target_num = (float) ($target['total_company'] ?? 0);

        // // === PERCENTAGE ===
        // $achievement_percent = $company_target_num > 0
        //     ? round(($total_e / $company_target_num) * 100, 1)
        //     : 0;

        // $remaining_percent = max(0, round(100 - $achievement_percent, 1));

        // $company_percent = $company_target_num > 0
        //     ? round(($total_e / $company_target_num) * 100, 1)
        //     : 0;

        // $pln_percent = $pln_target_num > 0
        //     ? round(($total_e / $pln_target_num) * 100, 1)
        //     : 0;

        // // === LIMIT ===
        // $company_percent = min($company_percent, 100);
        // $pln_percent     = min($pln_percent, 100);

        // return [
        //     'accumulative_total_e'             => rupiah2($total_e),
        //     'accumulative_company_target'      => rupiah2($company_target_num),
        //     'accumulative_pln_target'          => rupiah2($pln_target_num),
        //     'accumulative_achievement_percent' => $achievement_percent,
        //     'accumulative_remaining_percent'   => $remaining_percent,
        //     'accumulative_pln_percent'         => $pln_percent,
        //     'accumulative_company_percent'     => $company_percent,
        // ];


        $achievement_percent = $company_target_num > 0
            ? round(($total_e / $company_target_num) * 100, 1)
            : 0;

        $remaining_percent = max(
            0,
            round(100 - $achievement_percent, 1)
        );

        $company_percent = $company_target_num > 0
            ? round(($total_e / $company_target_num) * 100, 1)
            : 0;

        $pln_percent = $pln_target_num > 0
            ? round(($total_e / $pln_target_num) * 100, 1)
            : 0;

        return [
            'accumulative_total_e'             => rupiah2($total_e),
            'accumulative_company_target'      => rupiah2($company_target_num),
            'accumulative_pln_target'          => rupiah2($pln_target_num),
            'accumulative_achievement_percent' => $achievement_percent,
            'accumulative_remaining_percent'   => $remaining_percent,
            'accumulative_pln_percent'         => $pln_percent,
            'accumulative_company_percent'     => $company_percent,
        ];
    }

    private function calculateSingleReliability($outage, $freq, $jml_hari)
    {
        // Jika tidak ada kegagalan, reliability otomatis 100%
        if ($freq <= 0) {
            return 100;
        }

        $periodeHours = $jml_hari * 12; // 12 jam operasional per hari
        $uptime = max($periodeHours - $outage, 0);

        // Jika mesin mati total (outage >= periodeHours)
        if ($uptime <= 0) {
            return 0;
        }

        $mtbf = $uptime / $freq;

        // Rumus Eksponensial: e^(-1/MTBF * 12) * 100
        // Angka 12 di akhir rumus adalah jendela waktu prediksi (t)
        $reliability = exp((-1 / $mtbf) * 12) * 100;

        return round($reliability, 2);
    }

    // get data

    // chart energy tracker
    public function getdatachartEnergyTracker($filter_by, $filter_value, $url_akses, $id_cluster = 'all')
    {
        if ($url_akses === self::VOLEX_URL) {
            return $this->volexChart($id_cluster, function ($sourceUrl, $sourceCluster) use ($filter_by, $filter_value) {
                return $this->getdatachartEnergyTrackerForSite($filter_by, $filter_value, $sourceUrl, $sourceCluster, true);
            }, ['company_target', 'min_delivered_energy', 'production_energy', 'energy_target']);
        }

        return $this->getdatachartEnergyTrackerForSite($filter_by, $filter_value, $url_akses, $id_cluster);
    }

    private function getdatachartEnergyTrackerForSite($filter_by, $filter_value, $url_akses, $id_cluster = 'all', bool $volex = false)
    {
        // if ($filter_by === 'monthly') {

        //     $month = $filter_value;

        //     if (strtotime($filter_value) !== false) {
        //         $month = date('Y-m', strtotime($filter_value));
        //     }


        //     // Ambil data dari model EXISTING
        //     $energy     = $this->energyMonth($url_akses, $month, $id_cluster);
        //     $irradiance = $this->potentialsMonth($url_akses, $month);
        //     $target     = $this->EnergyModel->targetMonth($volex ? self::VOLEX_URL : $url_akses, $month);

        //     // info project
        //     $project = $this->ProjectModel->getProjectByUrl($url_akses);
        //     $em = (float) $project['efesiensi_modul'];
        //     $ma = (float) $project['modul_area'];

        //     // =============================
        //     // Generate LABEL (tanggal)
        //     // =============================
        //     $jml_hari = jumlah_hari($month);
        //     $labels = [];
        //     for ($i = 1; $i <= $jml_hari; $i++) {
        //         $labels[] = str_pad($i, 2, '0', STR_PAD_LEFT);
        //     }

        //     // =============================
        //     // Init dataset
        //     // =============================
        //     $yieldData         = array_fill(0, count($labels), 0);
        //     $potentialsData    = array_fill(0, count($labels), 0);
        //     $plnTarget100Data  = array_fill(0, count($labels), 0);
        //     $companyTargetData = array_fill(0, count($labels), 0);

        //     // =============================
        //     // ENERGY PRODUCTION
        //     // =============================
        //     foreach ($energy as $e) {
        //         $day   = date('d', strtotime($e['date']));
        //         $index = array_search($day, $labels);

        //         if ($index !== false) {
        //             $ex   = round($e['last_ex'], 2) - round($e['first_ex'], 2);
        //             $im   = round($e['last_im'], 2) - round($e['first_im'], 2);
        //             $real = round(($ex - $im) * $e['fkm_utama'], 2);

        //             $yieldData[$index] = $real;
        //         }
        //     }

        //     // =============================
        //     // ENERGY POTENTIAL
        //     // =============================
        //     foreach ($irradiance as $ct => $val) {
        //         $day   = date('d', strtotime($ct));
        //         $index = array_search($day, $labels);

        //         if ($index !== false) {
        //             $ep = round(($ma * $em * $val) / 1000, 2);
        //             $potentialsData[$index] = $ep;
        //         }
        //     }

        //     // =============================
        //     // TARGET
        //     // =============================
        //     foreach ($target as $t) {
        //         $day   = date('d', strtotime($t['tahun']));
        //         $index = array_search($day, $labels);

        //         if ($index !== false) {
        //             $plnTarget100Data[$index]  = round($t['pln_target'], 2);
        //             $companyTargetData[$index] = round($t['company_target'], 2);
        //         }
        //     }

        //     // RESPONSE
        //     return $this->response->setJSON([
        //         'labels'               => $labels,
        //         'production_energy'    => $companyTargetData,
        //         'min_delivered_energy' => $plnTarget100Data,
        //         'energy_delivered'     => $yieldData,
        //         'energy_potential'     => $potentialsData,
        //     ]);
        // }


        if ($filter_by === 'monthly') {

            $month = $filter_value;
            if (strtotime($filter_value) !== false) {
                $month = date('Y-m', strtotime($filter_value));
            }

            // Ambil data dari model EXISTING
            $energy     = $this->energyMonth($url_akses, $month, $id_cluster);

            $irradiance = $this->potentialsMonth($url_akses, $month);

            $target     = $this->EnergyModel->targetMonth($volex ? self::VOLEX_URL : $url_akses, $month);
            $year = date('Y', strtotime($month));
            $moduleEfficiencyFromTable = $this->ProjectModel->getModuleEfficiencyByProjectYear($url_akses, $year);
            // info project
            $project = $this->ProjectModel->getProjectByUrl($url_akses);
            $em = is_numeric($moduleEfficiencyFromTable) ? (float)$moduleEfficiencyFromTable : (float)$project['efesiensi_modul'];
            $ma = (float) $project['modul_area'];

            // =============================
            // Generate LABEL (tanggal) - TETAP FULL BULAN
            // =============================
            $jml_hari = jumlah_hari($month);
            $labels = [];
            for ($i = 1; $i <= $jml_hari; $i++) {
                $labels[] = str_pad($i, 2, '0', STR_PAD_LEFT);
            }

            // Mendapatkan tanggal hari ini untuk pembatasan data
            $today_day   = (int) date('d');
            $today_month = date('Y-m');

            // =============================
            // Init dataset dengan logika NULL
            // =============================
            $yieldData         = [];
            $potentialsData    = [];
            $plnTarget100Data  = [];
            $companyTargetData = [];

            foreach ($labels as $label) {
                $day_val = (int)$label;

                // Jika bulan yang dipilih adalah bulan ini dan tanggal melebihi hari ini, set NULL
                if ($month == $today_month && $day_val > $today_day) {
                    $defaultValue = null;
                } else {
                    $defaultValue = 0;
                }

                $yieldData[]         = $defaultValue;
                $potentialsData[]    = $defaultValue;
                $plnTarget100Data[]  = $defaultValue;
                $companyTargetData[] = $defaultValue;
            }

            // =============================
            // ENERGY PRODUCTION
            // =============================
            // $year = (int) substr($month, 0, 4);
            // if ($year < 2020) {
            //     // Jika tahun di bawah 2019
            //     foreach ($energy as $e) {
            //         $formattedDate = date('d', strtotime($e['created']));
            //         $index = array_search($formattedDate, $labels);
            //         if ($index !== false) {
            //             $yieldData[$index] = round($e['energy_production'], 2);
            //         }
            //     }
            // } else {
            //     foreach ($energy as $e) {
            //         $day   = date('d', strtotime($e['date']));
            //         $index = array_search($day, $labels);

            //         if ($index !== false && $yieldData[$index] !== null) {
            //             $ex   = round($e['last_ex'], 2) - round($e['first_ex'], 2);
            //             $im   = round($e['last_im'], 2) - round($e['first_im'], 2);
            //             $real = round(($ex - $im) * $e['fkm_utama'], 2);

            //             $yieldData[$index] = $real;
            //         }
            //     }
            // }   

            foreach ($energy as $e) {
                $formattedDate = date('d', strtotime($e['date']));
                $index = array_search($formattedDate, $labels);
                if ($index !== false) {
                    $yieldData[$index] = round($e['energy_production'], 2);
                }
            }


            // =============================
            // ENERGY POTENTIAL
            // =============================
            // var_dump($em); die;
            foreach ($irradiance as $ct => $val) {
                $day   = date('d', strtotime($ct));
                $index = array_search($day, $labels);

                if ($index !== false && $potentialsData[$index] !== null) {
                    $ep = round(($ma * $em * $val) / 1000, 2);
                    $potentialsData[$index] = $ep;
                }
            }

            // foreach ($irradiance as $ct => $val) {
            //     $day   = date('d', strtotime($ct));
            //     $index = array_search($day, $labels);

            //     if ($index !== false && $potentialsData[$index] !== null) {
            //         $solar_value = (float) $val;

            //         // Khusus plnWairbleler: Irradiance AWS + 14.48%
            //         if ($url_akses == 'plnWairbleler') {
            //             $solar_value = $solar_value + ($solar_value * 14.48 / 100);
            //             // atau: $solar_value *= 1.1448;
            //         }

            //         $ep = round(($ma * $em * $solar_value) / 1000, 2);
            //         $potentialsData[$index] = $ep;
            //     }
            // }

            // =============================
            // TARGET
            // =============================
            foreach ($target as $t) {
                $day   = date('d', strtotime($t['tahun']));
                $index = array_search($day, $labels);

                if ($index !== false && $companyTargetData[$index] !== null) {
                    $plnTarget100Data[$index]  = round($t['pln_target'], 2);
                    $companyTargetData[$index] = round($t['company_target'], 2);
                }
            }

            // RESPONSE
            return $this->response->setJSON([
                'labels'               => $labels,
                'company_target'       => $companyTargetData,
                'min_delivered_energy' => $plnTarget100Data,
                'energy_delivered'     => $yieldData,
                'energy_potential'     => $potentialsData,
            ]);
        }

        // if ($filter_by === 'daily') {
        //     $date = $filter_value;

        //     $time_ranges = [
        //         ['06:00:00', '07:00:00'],
        //         ['07:00:00', '08:00:00'],
        //         ['08:00:00', '09:00:00'],
        //         ['09:00:00', '10:00:00'],
        //         ['10:00:00', '11:00:00'],
        //         ['11:00:00', '12:00:00'],
        //         ['12:00:00', '13:00:00'],
        //         ['13:00:00', '14:00:00'],
        //         ['14:00:00', '15:00:00'],
        //         ['15:00:00', '16:00:00'],
        //         ['16:00:00', '17:00:00'],
        //         ['17:00:00', '18:00:00'],
        //     ];

        //     $labels = ['06.00'];          // ⬅️ jam awal
        //     $energyDelivered = [0];       // ⬅️ jam 06 = 0
        //     $energyPotential = [0];

        //     // summary
        //     $summary_today = $this->EnergyModel->summaryExport($url_akses, $date)->getRowArray();
        //     $export_end_today = $summary_today['export_end'] ?? 0;

        //     $previous_date = date('Y-m-d', strtotime($date . ' -1 day'));
        //     $summary_prev = $this->EnergyModel->summaryExport($url_akses, $previous_date)->getRowArray();
        //     $export_end_prev = $summary_prev['export_end'] ?? 0;

        //     foreach ($time_ranges as $index => [$start_time, $end_time]) {

        //         // 🔹 label = JAM AKHIR
        //         $labels[] = date('H.i', strtotime($end_time));

        //         $start_datetime = date('Y-m-d H:i', strtotime("$date $start_time"));
        //         $end_datetime   = date('Y-m-d H:i', strtotime("$date $end_time"));

        //         $meter_start = $this->EnergyModel->getMeter($url_akses, $start_datetime)->getRowArray();
        //         $meter_end   = $this->EnergyModel->getMeter($url_akses, $end_datetime)->getRowArray();

        //         $export_start = isset($meter_start['kwh_export']) ? $meter_start['kwh_export'] / 1000 : 0;
        //         $export_end   = isset($meter_end['kwh_export']) ? $meter_end['kwh_export'] / 1000 : 0;

        //         // khusus interval pertama
        //         if ($index === 0) {
        //             $export_start = $export_end_prev;
        //         }

        //         // khusus interval terakhir
        //         if ($index === count($time_ranges) - 1) {
        //             $export_end = $export_end_today;
        //         }

        //         $energy = 0;
        //         if ($export_start && $export_end) {
        //             $energy = max(0, round($export_end - $export_start, 2));
        //         }

        //         $energyDelivered[] = $energy;
        //         $energyPotential[] = 0;
        //     }

        //     return $this->response->setJSON([
        //         'labels'           => $labels,
        //         'energy_delivered' => $energyDelivered,
        //         'energy_potential' => $energyPotential,
        //     ]);
        // }

        // modul efisiensi lama 
        // if ($filter_by === 'daily') {
        //     $date = $filter_value;

        //     // ambil data cuaca
        //     $irradiance = $this->EnergyModel->cuacaToday($url_akses, $date)->getResult();

        //     $list_cluster = $this->ProjectModel->getClusterByProject($url_akses)->getResultArray();

        //     // fix labels 06.00 - 18.00
        //     $labels = [];
        //     $energyDelivered = [];
        //     $energyPotential = [];

        //     for ($hour = 6; $hour <= 18; $hour++) {
        //         $labels[] = str_pad($hour, 2, '0', STR_PAD_LEFT) . '.00';
        //         $energyDelivered[] = 0;
        //         $energyPotential[] = 0;
        //     }

        //     // mapping per cluster
        //     foreach ($list_cluster as $lc) {
        //         $real_energy = $this->EnergyModel->realEnergyByDailyRealtimeMinute($url_akses, $date, $lc['id_cluster']);

        //         foreach ($real_energy as $ed) {
        //             $hour = intval(date('H', strtotime($ed['time']))); // ambil jam dari time
        //             $index = $hour - 6; // jam 6 = index 0

        //             if ($index >= 0 && $index < count($labels)) {
        //                 $ex = $ed['last_ex'] - $ed['first_ex'];
        //                 $im = $ed['last_im'] - $ed['first_im'];
        //                 $real = ($ex - $im) * $ed['fkm_utama'];

        //                 $energyDelivered[$index] += $real;
        //             }
        //         }

        //         // mapping irradiance per jam
        //         foreach ($irradiance as $data) {
        //             $hour = intval(date('H', strtotime($data->tgl . ' ' . $data->jam . ':00')));
        //             $index = $hour - 6;

        //             if ($index >= 0 && $index < count($labels)) {
        //                 $solar_value = $data->solar;
        //                 $ep = ($lc['modul_area'] * $lc['efesiensi_modul'] * $solar_value) / 1000;
        //                 $energyPotential[$index] += round($ep, 2);
        //             }
        //         }
        //     }

        //     // response JSON
        //     return $this->response->setJSON([
        //         'labels'           => $labels,
        //         'energy_delivered' => $energyDelivered,
        //         'energy_potential' => $energyPotential,
        //     ]);
        // }
        // modul efisiensi baru
        if ($filter_by === 'daily') {
            $date = $filter_value;
            $year = date('Y', strtotime($date));

            // ambil data cuaca
            $irradiance = $this->EnergyModel->cuacaToday($url_akses, $date)->getResult();

            $list_cluster = $this->ProjectModel->getClusterByProject($url_akses)->getResultArray();

            // 🔥 ambil efisiensi dari tabel (sekali saja)
            $moduleEfficiencyFromTable = $this->ProjectModel
                ->getModuleEfficiencyByProjectYear($url_akses, $year);

            // fix labels 06.00 - 18.00
            $labels = [];
            $energyDelivered = [];
            $energyPotential = [];

            for ($hour = 6; $hour <= 18; $hour++) {
                $labels[] = str_pad($hour, 2, '0', STR_PAD_LEFT) . '.00';
                $energyDelivered[] = 0;
                $energyPotential[] = 0;
            }

            // mapping per cluster
            foreach ($list_cluster as $lc) {

                // 🔥 fallback efisiensi (INI SAJA YANG BERUBAH)
                $moduleEfficiency = is_numeric($moduleEfficiencyFromTable)
                    ? (float)$moduleEfficiencyFromTable
                    : (float)($lc['efesiensi_modul'] ?? 0);

                $real_energy = $this->EnergyModel->realEnergyByDailyRealtimeMinute($url_akses, $date, $lc['id_cluster']);

                foreach ($real_energy as $ed) {
                    $hour = intval(date('H', strtotime($ed['time'])));
                    $index = $hour - 6;

                    if ($index >= 0 && $index < count($labels)) {
                        $ex = $ed['last_ex'] - $ed['first_ex'];
                        $im = $ed['last_im'] - $ed['first_im'];
                        $real = ($ex - $im) * $ed['fkm_utama'];

                        // $energyDelivered[$index] += $real;
                        // ==========================================
                        // TEMPORARY FIX HBP - 24 NOVEMBER 2026
                        // ==========================================
                        if (
                            $url_akses === 'plnHambapraing' &&
                            $date === '2026-11-24' &&
                            (int)$lc['id_cluster'] === 11 &&
                            (float)$ed['first_ex'] === 0.0 &&
                            (float)$ed['first_im'] === 0.0
                        ) {
                            $real = 0;
                        }
                        // END TEMPORARY FIX

                        $energyDelivered[$index] += $real;
                    }
                }

                // mapping irradiance per jam
                foreach ($irradiance as $data) {
                    $hour = intval(date('H', strtotime($data->tgl . ' ' . $data->jam . ':00')));
                    $index = $hour - 6;

                    if ($index >= 0 && $index < count($labels)) {
                        $solar_value = $data->solar;

                        // 🔥 GANTI DI SINI SAJA
                        $ep = ($lc['modul_area'] * $moduleEfficiency * $solar_value) / 1000;

                        $energyPotential[$index] += round($ep, 2);
                    }
                }
            }


            // response JSON
            return $this->response->setJSON([
                'labels'           => $labels,
                'energy_delivered' => $energyDelivered,
                'energy_potential' => $energyPotential,
            ]);
        }

        if ($filter_by === 'yearly') {
            $year = $filter_value;
            if (preg_match('/^\d{4}$/', $filter_value)) {
                $year = (int) $filter_value;
            } elseif (strtotime($filter_value) !== false) {
                $year = date('Y', strtotime($filter_value));
            }

            $year_now  = date('Y');
            $month_now = date('n'); // Bulan sekarang (1-12)

            // =============================
            // Ambil data
            // =============================
            $irradiance = $this->potentialsYear($url_akses, $year);
            $target     = $this->EnergyModel->targetYear($volex ? self::VOLEX_URL : $url_akses, $year);
            $project    = $this->ProjectModel->getProjectByUrl($url_akses);
            $moduleEfficiencyFromTable = $this->ProjectModel->getModuleEfficiencyByProjectYear($url_akses, $year);
            // info project
            $em = is_numeric($moduleEfficiencyFromTable) ? (float)$moduleEfficiencyFromTable : (float)$project['efesiensi_modul'];
            // $em         = (float) $project['efesiensi_modul'];
            $ma         = (float) $project['modul_area'];

            // =============================
            // Labels bulan (SELALU 1-12)
            // =============================
            $labels = range(1, 12);

            // =============================
            // Init dataset dengan NULL untuk bulan mendatang
            // =============================
            $yieldData         = [];
            $potentialsData    = [];
            $companyTargetData = [];

            foreach ($labels as $m) {
                // Jika tahun ini, bulan di atas bulan sekarang diisi null
                // Jika tahun lalu, semua bulan (1-12) diisi 0 (siap menampung data)
                if ($year < $year_now || ($year == $year_now && $m <= $month_now)) {
                    $initialValue = 0;
                } else {
                    $initialValue = null; // Ini agar grafik tidak menukik ke nol
                }

                $yieldData[]         = $initialValue;
                $potentialsData[]    = $initialValue;
                $companyTargetData[] = $initialValue;
            }

            // =============================
            // ENERGY PRODUCTION (ENERGY DELIVERED)
            // =============================
            // if ($year < 2020) {
            //     // Jika tahun di bawah 2019
            //     $list_cluster = $this->ProjectModel->getClusterByProject($url_akses)->getResultArray();
            //     foreach ($list_cluster as $lc2) {
            //         $energy = $this->energyYear($url_akses, $year, $lc2['id_cluster']);
            //         foreach ($energy as $e) {
            //             $formattedDate = $e['month'];
            //             $index = array_search($formattedDate, $labels);
            //             if ($index !== false) {
            //                 $yieldData[$index] = round($e['energy_production'], 2);
            //             }
            //         }
            //     }
            // } else {
            //     $list_cluster = $this->ProjectModel->getClusterByProject($url_akses)->getResultArray();
            //     foreach ($list_cluster as $lc2) {
            //         $data2 = $this->energyYear($url_akses, $year, $lc2['id_cluster']);
            //         foreach ($data2 as $e) {
            //             $m_val = (int)$e['month'];
            //             $index = array_search($m_val, $labels);

            //             if ($index !== false && $yieldData[$index] !== null) {
            //                 $month = ($m_val < 10) ? '0' . $m_val : $m_val;
            //                 $month_konverter = date("$year-$month");

            //                 $cek_offset = energyOffsetMonth($month_konverter, $url_akses, $lc2['id_cluster']);

            //                 if ($cek_offset === false) {
            //                     $ex = round($e['last_ex'], 2) - round($e['first_ex'], 2);
            //                     $im = round($e['last_im'], 2) - round($e['first_im'], 2);
            //                     $real = ($ex - $im) * $e['fkm_utama'];
            //                 } else {
            //                     $real = $cek_offset['real'] * $e['fkm_utama'];
            //                 }
            //                 $yieldData[$index] += round($real, 2);
            //             }
            //         }
            //     }
            // }

            $list_cluster = $this->ProjectModel->getClusterByProject($url_akses)->getResultArray();
            foreach ($list_cluster as $lc2) {
                $energy = $this->energyYear($url_akses, $year, $lc2['id_cluster']);
                foreach ($energy as $e) {
                    $formattedDate = $e['month'];
                    $index = array_search($formattedDate, $labels);
                    if ($index !== false) {
                        $yieldData[$index] = round($e['energy_production'], 2);
                    }
                }
            }

            // =============================
            // ENERGY POTENTIAL
            // =============================
            foreach ($irradiance as $ct => $val) {
                $index = array_search((int)$ct, $labels);
                if ($index !== false && $potentialsData[$index] !== null) {
                    $ep = ($ma * $em * $val) / 1000;
                    $potentialsData[$index] = round($ep, 2);
                }
            }

            // =============================
            // ENERGY TARGET (COMPANY)
            // =============================
            foreach ($target as $t) {
                $m_target = (int)$t['month'];
                $index = array_search($m_target, $labels);
                if ($index !== false && $companyTargetData[$index] !== null) {
                    $companyTargetData[$index] = round($t['company_target'], 2);
                }
            }

            $monthNames = [
                1 => 'Jan',
                2 => 'Feb',
                3 => 'Mar',
                4 => 'Apr',
                5 => 'May',
                6 => 'Jun',
                7 => 'Jul',
                8 => 'Aug',
                9 => 'Sep',
                10 => 'Oct',
                11 => 'Nov',
                12 => 'Dec'
            ];
            $labelText = array_map(fn($m) => $monthNames[$m], $labels);

            // =============================
            // RESPONSE JSON
            // =============================
            return $this->response->setJSON([
                'labels'            => $labelText,
                'production_energy' => $companyTargetData, // Sesuai mapping awal Anda
                'energy_delivered'  => $yieldData,
                'energy_potential'  => $potentialsData,
                'energy_target'     => $companyTargetData,
            ]);
        }

        return $this->response->setJSON([]);
    }

    // chart System Performance Insight
    public function getdatachartSystemPerformanceInsight($filter_by, $filter_value, $url_akses, $id_cluster = 'all')
    {
        if ($url_akses === self::VOLEX_URL) {
            return $this->volexChart($id_cluster, function ($sourceUrl, $sourceCluster) use ($filter_by, $filter_value) {
                return $this->getdatachartSystemPerformanceInsightForSite($filter_by, $filter_value, $sourceUrl, $sourceCluster, true);
            }, ['target_pr'], true);
        }

        return $this->getdatachartSystemPerformanceInsightForSite($filter_by, $filter_value, $url_akses, $id_cluster);
    }

    private function getdatachartSystemPerformanceInsightForSite($filter_by, $filter_value, $url_akses, $id_cluster = 'all', bool $volex = false)
    {
        $codDate = $this->getProjectCodDate($url_akses);

        if ($filter_by === 'monthly') {
            $month = $filter_value;

            if (strtotime($filter_value) !== false) {
                $month = date('Y-m', strtotime($filter_value));
            }

            $year = date('Y', strtotime($month));

            // Ambil data dari model EXISTING
            $energy     = $this->energyMonth($url_akses, $month, $id_cluster);

            $irradiance = $this->potentialsMonth($url_akses, $month);
            // var_dump($irradiance); die;
            $target     = $this->EnergyModel->targetMonth($url_akses, $month);

            // info project
            $project = $this->ProjectModel->getProjectByUrl($url_akses);
            $moduleEfficiencyFromTable = $this->ProjectModel->getModuleEfficiencyByProjectYear($url_akses, $year);
            $em = is_numeric($moduleEfficiencyFromTable) ? (float)$moduleEfficiencyFromTable : (float)$project['efesiensi_modul'];
            $ma = (float) $project['modul_area'];

            // =============================
            // Generate LABEL (tanggal)
            // =============================
            $jml_hari = jumlah_hari($month);
            $labels = [];
            for ($i = 1; $i <= $jml_hari; $i++) {
                $labels[] = str_pad($i, 2, '0', STR_PAD_LEFT);
            }

            $yieldData         = array_fill(0, count($labels), 0);
            $potentialsData    = array_fill(0, count($labels), 0);
            $prEnergyData      = array_fill(0, count($labels), 0.0);
            $prPotentialData   = array_fill(0, count($labels), 0.0);
            $companyTargetData = array_fill(0, count($labels), 0);

            // =============================
            // ENERGY PRODUCTION
            // =============================
            foreach ($energy as $e) {
                $day   = date('d', strtotime($e['date']));
                $index = array_search($day, $labels);

                if ($index !== false) {
                    // $ex   = round($e['last_ex'], 2) - round($e['first_ex'], 2);
                    // $im   = round($e['last_im'], 2) - round($e['first_im'], 2);
                    // $real = round(($ex - $im) * $e['fkm_utama'], 2);

                    // $yieldData[$index] = $real;
                    $energyProduction = (float) ($e['energy_production'] ?? 0);
                    $yieldData[$index] = round($energyProduction, 2);
                    $prEnergyData[$index] = $energyProduction;
                }
            }

            // =============================
            // ENERGY POTENTIAL
            // =============================
            foreach ($irradiance as $ct => $val) {
                $day   = date('d', strtotime($ct));
                $index = array_search($day, $labels);

                if ($index !== false) {
                    $rawPotential = ($ma * $em * (float) $val) / 1000;
                    $potentialsData[$index] = round($rawPotential, 2);
                    $prPotentialData[$index] = $rawPotential;
                }
            }

            // =============================
            // TARGET
            // =============================
            // foreach ($target as $t) {
            //     $day   = date('d', strtotime($t['tahun']));
            //     $index = array_search($day, $labels);

            //     if ($index !== false) {
            //         $companyTargetData[$index] = round($t['company_target'], 2);
            //     }
            // }

            $prRef = $this->EnergyModel->getTargetPrYear($volex ? self::VOLEX_URL : $url_akses, $year);

            $targetPrValue = $prRef
                ? (float) $prRef['pr']
                : 0;

            // =============================
            // CALCULATE PR (%)
            // =============================
            $actualPR = [];
            $targetPR = [];

            $todayDay = (int) date('d');
            $isThisMonth = ($month === date('Y-m'));

            // foreach ($labels as $i => $label) {
            //     $day = (int) $label;

            //     $total_pot = $potentialsData[$i];


            //     if (!$isThisMonth || $day <= $todayDay) {

            //         $actualPR[$i] = ($total_pot > 0)
            //         ? round(($yieldData[$i] / $total_pot) * 100, 2)
            //         : 0;


            //         $targetPR[$i] = $targetPrValue;
            //     } else {

            //       $actualPR[$i] = null; 

            //         $targetPR[$i] = null; 
            //     }
            // }

            foreach ($labels as $i => $label) {
                $day = (int) $label;
                $total_pot = $potentialsData[$i];

                if (!$isThisMonth || $day <= $todayDay) {

                    if ($total_pot > 0) {
                        $percentage = ($yieldData[$i] / $total_pot) * 100;
                        $actualPR[$i] = ($percentage > 150) ? 0 : round($percentage, 2);
                    } else {
                        $actualPR[$i] = $volex ? null : 0;
                    }

                    $targetPR[$i] = $this->isBeforeCodDate($month . '-' . $label, $codDate)
                        ? null
                        : $targetPrValue;
                } else {
                    $actualPR[$i] = null;
                    $targetPR[$i] = null;
                }
            }

            $actualPR = array_map(function ($v) {
                return ($v < 0) ? 0 : $v;
            }, $actualPR);

            $targetPR = array_map(function ($v) {
                return ($v < 0) ? 0 : $v;
            }, $targetPR);
            // RESPONSE
            $responseData = [
                'labels'               => $labels,
                'actual_pr'            => $actualPR,
                'target_pr'            => $targetPR,
            ];
            if ($volex) {
                $responseData['pr_energy_raw'] = $prEnergyData;
                $responseData['pr_potential_raw'] = $prPotentialData;
            }

            return $this->response->setJSON($responseData);
        }

        if ($filter_by === 'yearly') {
            $year = $filter_value;
            if (preg_match('/^\d{4}$/', $filter_value)) {
                $year = (int) $filter_value;
            } elseif (strtotime($filter_value) !== false) {
                $year = date('Y', strtotime($filter_value));
            }


            $yeardata = (int) $year; // <<< PENTING BANGET

            $currentYear  = (int) date('Y');
            $currentMonth = (int) date('n');

            $isThisYear = ($yeardata === $currentYear);



            // =============================
            // Ambil data
            // =============================
            // $energy     = $this->energyYear($url_akses, $year, $id_cluster);
            $irradiance = $this->potentialsYear($url_akses, $year);
            $target     = $this->EnergyModel->targetYear($url_akses, $year);

            $project = $this->ProjectModel->getProjectByUrl($url_akses);
            $moduleEfficiencyFromTable = $this->ProjectModel->getModuleEfficiencyByProjectYear($url_akses, $year);
            $em = is_numeric($moduleEfficiencyFromTable) ? (float)$moduleEfficiencyFromTable : (float)$project['efesiensi_modul'];
            $ma = (float) $project['modul_area'];

            // =============================
            // Labels bulan
            // =============================
            $labels = range(1, 12);

            // =============================
            // Init dataset
            // =============================
            $yieldData         = array_fill(0, 12, 0);
            $potentialsData    = array_fill(0, 12, 0);
            $prEnergyData      = array_fill(0, 12, 0.0);
            $prPotentialData   = array_fill(0, 12, 0.0);
            $companyTargetData = array_fill(0, 12, 0);


            // =============================
            // ENERGY PRODUCTION
            // =============================
            $list_cluster = $this->ProjectModel->getClusterByProject($url_akses)->getResultArray();
            //   var_dump($list_cluster); die;
            foreach ($list_cluster as $lc2) {
                // var_dump($lc2['id_cluster']); die;
                $data2 = $this->energyYear($url_akses, $year, $lc2['id_cluster']);
                // var_dump($data2);

                foreach ($data2 as $e) {
                    $formattedDate = $e['month'];
                    if ($formattedDate < 10) {
                        $month = '0' . $formattedDate;
                    } else {
                        $month = $formattedDate;
                    }


                    $month_konverter =  date("$year-$month");

                    $cek_offset =  energyOffsetMonth($month_konverter, $url_akses, $lc2['id_cluster']);
                    $index = array_search($formattedDate, $labels);
                    if ($index !== false) {
                        // if ($cek_offset === false) {
                        //     $ex = round($e['last_ex'], 2) - round($e['first_ex'], 2);
                        //     $im = round($e['last_im'], 2) - round($e['first_im'], 2);
                        //     $real = ($ex - $im) * $e['fkm_utama'];
                        //     $real = round($real, 2);
                        //     $yieldData[$index] += $real;
                        // } else {
                        //     // if energy meter change, check the offset
                        //     $real = $cek_offset['real'] * $e['fkm_utama'];
                        //     $total_export = $cek_offset['export'] * $e['fkm_utama'];
                        //     $yieldData[$index] += $real;
                        // }
                        $energyProduction = (float) ($e['energy_production'] ?? 0);
                        $yieldData[$index] += $energyProduction;
                        $prEnergyData[$index] += $energyProduction;
                    }
                }
            }


            // =============================
            // ENERGY POTENTIAL
            // =============================
            foreach ($irradiance as $month => $val) {
                $month = (int) $month;
                $index = array_search($month, $labels);

                if ($index !== false) {
                    $rawPotential = ($ma * $em * (float) $val) / 1000;
                    $potentialsData[$index] = round($rawPotential, 2);
                    $prPotentialData[$index] = $rawPotential;
                }
            }

            // =============================
            // ENERGY TARGET (COMPANY)
            // =============================
            // foreach ($target as $t) {
            //     $month = (int) $t['month'];
            //     $index = array_search($month, $labels);

            //     if ($index !== false) {
            //         $companyTargetData[$index] = round($t['company_target'], 2);
            //     }
            // }

            $prRef = $this->EnergyModel->getTargetPrYear($volex ? self::VOLEX_URL : $url_akses, $year);

            $targetPrValue = $prRef
                ? (float) $prRef['pr']
                : 0;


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






            // =============================
            // CALCULATE PR (%)
            // =============================
            // $actualPR = [];
            // $targetPR = [];

            // foreach ($labels as $i => $m) {

            //     if ($m > $maxMonth) {
            //         $actualPR[$i] = null;
            //         $targetPR[$i] = null;
            //         continue;
            //     }

            //     $total_pot = $potentialsData[$i];

            //     // Actual PR
            //     $actualPR[$i] = ($total_pot > 0)
            //         ? round(($yieldData[$i] / $total_pot) * 100, 2)
            //         : 0;

            //     // Target PR
            //     // $targetPR[$i] = ($total_pot > 0)
            //     //     ? round(($companyTargetData[$i] / $total_pot) * 100, 2)
            //     //     : 0;

            //     $targetPR[$i] = $targetPrValue;
            // }

            $actualPR = [];
            $targetPR = [];

            foreach ($labels as $i => $m) {

                // =============================
                // BATAS WAKTU (SAMA DENGAN MONTHLY)
                // =============================
                if (!$isThisYear || $m <= $currentMonth) {

                    $total_pot = $potentialsData[$i];

                    // Actual PR
                    $actualPR[$i] = ($total_pot > 0)
                        ? round(($yieldData[$i] / $total_pot) * 100, 2)
                        : ($volex ? null : 0);

                    // Target PR (flat tahunan)
                    $targetPR[$i] = $this->isBeforeCodMonth($yeardata, (int) $m, $codDate)
                        ? null
                        : $targetPrValue;
                } else {
                    // Bulan setelah bulan berjalan → NULL
                    $actualPR[$i] = null;
                    $targetPR[$i] = null;
                }
            }


            $actualPR = array_map(function ($v) {
                return ($v < 0) ? 0 : $v;
            }, $actualPR);

            $targetPR = array_map(function ($v) {
                return ($v < 0) ? 0 : $v;
            }, $targetPR);
            // =============================
            // RESPONSE JSON
            // =============================
            $responseData = [
                'labels'            => $labelText,
                'actual_pr'            => $actualPR,
                'target_pr'            => $targetPR,
            ];
            if ($volex) {
                $responseData['pr_energy_raw'] = $prEnergyData;
                $responseData['pr_potential_raw'] = $prPotentialData;
            }

            return $this->response->setJSON($responseData);
        }

        return $this->response->setJSON([]);
    }

    // cahrt System Availability Tracker
    // public function getdatachartSystemAvailabilityTracker($filter_by, $filter_value, $url_akses, $id_cluster = 'all')
    // {
    //     if ($filter_by === 'monthly') {
    //         $month = $filter_value;

    //         if (strtotime($filter_value) !== false) {
    //             $month = date('Y-m', strtotime($filter_value));
    //         }


    //         // Ambil data dari model EXISTING
    //         $project = $this->ProjectModel->getProjectByUrl($url_akses);
    //         $id_project = $project['id_project'];

    //         $year  = substr($month, 0, 4);
    //         $bulan = substr($month, 5, 2);

    //         $downtimeRaw = $this->DashboardModel
    //             ->getTotalDownHours($id_project, $filter_by, $month);

    //         // mapping hasil model
    //         $map = [];
    //         foreach ($downtimeRaw as $row) {
    //             $day = date('d', strtotime($row['period']));
    //             $map[$day] = (float)$row['downtime_hour'];
    //         }

    //         // =============================
    //         // LABEL & DATA
    //         // =============================
    //         $jml_hari = cal_days_in_month(CAL_GREGORIAN, $bulan, $year);
    //         $labels = [];
    //         $downtime = [];
    //         $efor = [];
    //         $eaf = [];

    //         $periodeHours = 12; // PER HARI

    //         for ($i = 1; $i <= $jml_hari; $i++) {
    //             $day = str_pad($i, 2, '0', STR_PAD_LEFT);

    //             $dt = $map[$day] ?? 0;

    //             $labels[]   = $day;
    //             $downtime[] = round($dt, 2);

    //             // EFOR = Downtime / Period * 100
    //             $efor[] = round(($dt / $periodeHours) * 100, 2);

    //             // EAF = (Period - Downtime) / Period * 100
    //             $eaf[] = round((($periodeHours - $dt) / $periodeHours) * 100, 2);
    //         }

    //         return $this->response->setJSON([
    //             'labels'   => $labels,
    //             'downtime' => $downtime,
    //             'efor'    => $efor,
    //             'eaf'     => $eaf
    //         ]);
    //     }

    //     if ($filter_by === 'yearly') {
    //         $year = $filter_value;
    //         if (preg_match('/^\d{4}$/', $filter_value)) {
    //             $year = (int) $filter_value;
    //         } elseif (strtotime($filter_value) !== false) {
    //             $year = date('Y', strtotime($filter_value));
    //         }
    //         $project = $this->ProjectModel->getProjectByUrl($url_akses);
    //         $id_project = $project['id_project'];


    //         $year = $filter_value;

    //         $downtimeRaw = $this->DashboardModel
    //             ->getTotalDownHours($id_project, 'yearly', $year);

    //         // mapping hasil model
    //         $map = [];
    //         foreach ($downtimeRaw as $row) {
    //             $map[(int)$row['period']] = (float)$row['downtime_hour'];
    //         }

    //         $labels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    //         $downtime = [];
    //         $efor = [];
    //         $eaf = [];

    //         for ($m = 1; $m <= 12; $m++) {

    //             $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $m, $year);
    //             $periodeHours = $daysInMonth * 12;

    //             $dt = $map[$m] ?? 0;

    //             $downtime[] = round($dt, 2);
    //             $efor[] = round(($dt / $periodeHours) * 100, 2);
    //             $eaf[]  = round((($periodeHours - $dt) / $periodeHours) * 100, 2);
    //         }

    //         return $this->response->setJSON([
    //             'labels'   => $labels,
    //             'downtime' => $downtime,
    //             'efor'    => $efor,
    //             'eaf'     => $eaf
    //         ]);
    //     }

    //     return $this->response->setJSON([]);
    // }



    // public function getdatachartSystemAvailabilityTracker($filter_by, $filter_value, $url_akses, $id_cluster = 'all')
    // {
    //     $project = $this->ProjectModel->getProjectByUrl($url_akses);
    //     if (!$project) {
    //         return $this->response->setJSON([]);
    //     }

    //     $id_project = $project['id_project'];


    //     if ($filter_by === 'monthly') {

    //         $month = strtotime($filter_value) !== false ? date('Y-m', strtotime($filter_value)) : $filter_value;

    //         $year  = (int)substr($month, 0, 4);
    //         $bulan = (int)substr($month, 5, 2);

    //         $downtimeRaw = $this->DashboardModel->getTotalDownHours($url_akses, 'monthly', $month);

    //         // map downtime per tanggal
    //         $map = [];
    //         foreach ($downtimeRaw as $row) {
    //             $day = date('d', strtotime($row['period']));
    //             $map[$day] = (float)$row['downtime_hour'];
    //         }

    //         $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $bulan, $year);

    //         $labels   = [];
    //         $downtime = [];
    //         $efor     = [];
    //         $eaf      = [];

    //         $periodeHours = 12; // jam operasional per hari

    //         for ($i = 1; $i <= $daysInMonth; $i++) {
    //             $day = str_pad($i, 2, '0', STR_PAD_LEFT);
    //             $dt  = $map[$day] ?? 0;

    //             $labels[]   = $day;
    //             $downtime[] = round($dt, 2);

    //             if ($periodeHours > 0) {
    //                 $efor[] = round(($dt / 12) * 100, 2);
    //                 $eaf[]  = round((($periodeHours - $dt) / $periodeHours) * 100, 2);
    //             } else {
    //                 $efor[] = 0;
    //                 $eaf[]  = 100;
    //             }
    //         }

    //         return $this->response->setJSON(compact(
    //             'labels',
    //             'downtime',
    //             'efor',
    //             'eaf'
    //         ));
    //     }
    //     if ($filter_by === 'yearly') {

    //         $year = preg_match('/^\d{4}$/', $filter_value)
    //             ? (int)$filter_value
    //             : (int)date('Y', strtotime($filter_value));

    //         $downtimeRaw = $this->DashboardModel->getTotalDownHours($url_akses, 'yearly', $year);

    //         // map downtime per bulan
    //         $map = [];
    //         foreach ($downtimeRaw as $row) {
    //             $map[(int)$row['period']] = (float)$row['downtime_hour'];
    //         }

    //         $labels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    //         $downtime = [];
    //         $efor = [];
    //         $eaf = [];

    //         for ($m = 1; $m <= 12; $m++) {

    //             $daysInMonth  = cal_days_in_month(CAL_GREGORIAN, $m, $year);
    //             $periodeHours = $daysInMonth * 12;

    //             $dt = $map[$m] ?? 0;

    //             $downtime[] = round($dt, 2);

    //             if ($periodeHours > 0) {
    //                 $efor[] = round(($dt / $periodeHours) * 100, 2);
    //                 $eaf[]  = round((($periodeHours - $dt) / $periodeHours) * 100, 2);
    //             } else {
    //                 $efor[] = 0;
    //                 $eaf[]  = 100;
    //             }
    //         }

    //         return $this->response->setJSON(compact(
    //             'labels',
    //             'downtime',
    //             'efor',
    //             'eaf'
    //         ));
    //     }

    //     return $this->response->setJSON([]);
    // }


    public function getdatachartSystemAvailabilityTracker($filter_by, $filter_value, $url_akses, $id_cluster = 'all')
    {
        if ($url_akses === self::VOLEX_URL) {
            return $this->volexChart($id_cluster, function ($sourceUrl, $sourceCluster) use ($filter_by, $filter_value) {
                return $this->getdatachartSystemAvailabilityTrackerForSite($filter_by, $filter_value, $sourceUrl, $sourceCluster);
            }, ['eaf', 'efor']);
        }

        return $this->getdatachartSystemAvailabilityTrackerForSite($filter_by, $filter_value, $url_akses, $id_cluster);
    }

    private function getdatachartSystemAvailabilityTrackerForSite($filter_by, $filter_value, $url_akses, $id_cluster = 'all')
    {
        $project = $this->ProjectModel->getProjectByUrl($url_akses);
        if (!$project) {
            return $this->response->setJSON([]);
        }

        $codDate = $this->getProjectCodDate($url_akses);
        $id_project = $project['id_project'];


        // if ($filter_by === 'monthly') {

        //     $month = date('Y-m', strtotime($filter_value));
        //     $year  = (int)substr($month, 0, 4);
        //     $bulan = (int)substr($month, 5, 2);

        //     $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $bulan, $year);

        //     $labels = [];
        //     $eaf = [];

        //     for ($i = 1; $i <= $daysInMonth; $i++) {

        //         $day  = str_pad($i, 2, '0', STR_PAD_LEFT);
        //         $date = $month . '-' . $day;

        //         // ===== ENERGY TRIP (PER HARI) =====
        //         $foh = $this->EnergyModel->TripDaysCategory($url_akses, $date, 'FOH')['total'] ?? 0;
        //         $moh = $this->EnergyModel->TripDaysCategory($url_akses, $date, 'MOH')['total'] ?? 0;
        //         $poh = $this->EnergyModel->TripDaysCategory($url_akses, $date, 'POH')['total'] ?? 0;

        //         $uh = $foh + $moh + $poh;

        //         $ph = 12;
        //         $ah = max($ph - $uh, 0);

        //         $eaf_value = ($ph > 0)
        //             ? round(($ah / $ph) * 100, 2)
        //             : 0;

        //         // ================= EFOR (BARU) =================
        //         // ================= EFOR =================
        //         $eforHours = $foh; // FOH SAJA
        //         $efor_value = ($ph > 0)
        //             ? round(($eforHours / $ph) * 100, 2)
        //             : 0;

        //         $efor[] = $efor_value;

        //         $labels[] = $day;
        //         $eaf[]    = $eaf_value;
        //     }

        //     return $this->response->setJSON(compact(
        //         'labels',
        //         'eaf',
        //         'efor'
        //     ));
        // }
        if ($filter_by === 'monthly') {

            $month = date('Y-m', strtotime($filter_value));
            $year  = (int) substr($month, 0, 4);
            $bulan = (int) substr($month, 5, 2);

            $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $bulan, $year);

            $labels = [];
            $eaf    = [];
            $efor   = []; // ✅ WAJIB

            $isThisMonth = ($year == date('Y') && $bulan == date('n'));
            $currentDay  = (int) date('j'); // hari ini (1–31)

            for ($i = 1; $i <= $daysInMonth; $i++) {

                $day  = str_pad($i, 2, '0', STR_PAD_LEFT);
                $date = $month . '-' . $day;

                // LABEL HANYA SEKALI
                $labels[] = $day;

                if ($this->isBeforeCodDate($date, $codDate)) {
                    $eaf[]  = null;
                    $efor[] = null;
                    continue;
                }

                // ===============================
                // BULAN SEKARANG & HARI DEPAN
                // ===============================
                if ($isThisMonth && $i > $currentDay) {
                    $eaf[]  = null;
                    $efor[] = null;
                    continue;
                }

                // ===== ENERGY TRIP (PER HARI) =====
                $foh = $this->EnergyModel->TripDaysCategory($url_akses, $date, 'FOH')['total'] ?? 0;
                $moh = $this->EnergyModel->TripDaysCategory($url_akses, $date, 'MOH')['total'] ?? 0;
                $poh = $this->EnergyModel->TripDaysCategory($url_akses, $date, 'POH')['total'] ?? 0;

                $uh = $foh + $moh + $poh;

                $ph = 12;
                $ah = max($ph - $uh, 0);

                $eaf_value = ($ph > 0)
                    ? round(($ah / $ph) * 100, 2)
                    : 0;

                // ===== EFOR =====
                $eforHours = $uh;
                $efor_value = ($ph > 0)
                    ? round(($eforHours / $ph) * 100, 2)
                    : 0;

                $eaf[]  = $eaf_value;
                $efor[] = $efor_value;
            }

            return $this->response->setJSON(compact(
                'labels',
                'eaf',
                'efor'
            ));
        }



        if ($filter_by === 'yearly') {

            $year = preg_match('/^\d{4}$/', $filter_value)
                ? (int) $filter_value
                : (int) date('Y', strtotime($filter_value));

            $currentYear  = (int) date('Y');
            $currentMonth = (int) date('n'); // 1–12
            $isThisYear   = ($year === $currentYear);

            // ===== ENERGY TRIP PER BULAN =====
            $foh = $this->EnergyModel->TripYearCategorychart($url_akses, $year, 'FOH');
            $moh = $this->EnergyModel->TripYearCategorychart($url_akses, $year, 'MOH');
            $poh = $this->EnergyModel->TripYearCategorychart($url_akses, $year, 'POH');

            $map = ['FOH' => [], 'MOH' => [], 'POH' => []];
            foreach ($foh as $r) $map['FOH'][$r['month']] = $r['total'];
            foreach ($moh as $r) $map['MOH'][$r['month']] = $r['total'];
            foreach ($poh as $r) $map['POH'][$r['month']] = $r['total'];

            $labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

            $eaf  = [];
            $efor = [];

            for ($m = 1; $m <= 12; $m++) {

                if ($this->isBeforeCodMonth($year, $m, $codDate)) {
                    $eaf[]  = null;
                    $efor[] = null;
                    continue;
                }

                // ===============================
                // TAHUN SEKARANG & BULAN DEPAN
                // ===============================
                if ($isThisYear && $m > $currentMonth) {
                    $eaf[]  = null;
                    $efor[] = null;
                    continue;
                }

                $days = cal_days_in_month(CAL_GREGORIAN, $m, $year);
                $ph   = 12 * $days;

                $uh = ($map['FOH'][$m] ?? 0)
                    + ($map['MOH'][$m] ?? 0)
                    + ($map['POH'][$m] ?? 0);

                $ah = max($ph - $uh, 0);

                // ===== EAF =====
                $eaf[] = ($ph > 0)
                    ? round(($ah / $ph) * 100, 2)
                    : 0;

                // ===== EFOR =====
                $eforHours = $uh;
                $efor[] = ($ph > 0)
                    ? round(($eforHours / $ph) * 100, 2)
                    : 0;
            }

            return $this->response->setJSON(compact(
                'labels',
                'eaf',
                'efor'
            ));
        }




        return $this->response->setJSON([]);
    }

    //     private function systemAvailabilityTracker($url_akses, $filter, $date)
    // {
    //     if ($filter == 'Monthly') {

    //         $month = $date;

    //         $year  = (int)substr($month, 0, 4);
    //         $bulan = (int)substr($month, 5, 2);

    //         $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $bulan, $year);

    //         $periodeHours = 12;

    //         $tableDowntime = [];

    //         for ($i = 1; $i <= $daysInMonth; $i++) {

    //             $day = str_pad($i, 2, '0', STR_PAD_LEFT);
    //             $dateDay = $month . '-' . $day;

    //             // 🔥 SAMAKAN DENGAN CHART (FOH + MOH + POH)
    //             $foh = $this->EnergyModel->TripDaysCategory($url_akses, $dateDay, 'FOH')['total'] ?? 0;
    //             $moh = $this->EnergyModel->TripDaysCategory($url_akses, $dateDay, 'MOH')['total'] ?? 0;
    //             $poh = $this->EnergyModel->TripDaysCategory($url_akses, $dateDay, 'POH')['total'] ?? 0;

    //             $dt = (float)$foh + (float)$moh + (float)$poh;

    //             $eforValue = ($periodeHours > 0) ? round(($dt / $periodeHours) * 100, 2) : 0;
    //             $eafValue  = ($periodeHours > 0) ? round((($periodeHours - $dt) / $periodeHours) * 100, 2) : 100;

    //             $tableDowntime[] = [
    //                 'date'     => $day . ' ' . date('M Y', strtotime($month . '-01')),
    //                 'downtime' => round($dt, 2),
    //                 'efor'     => $eforValue,
    //                 'eaf'      => $eafValue,
    //             ];
    //         }

    //         return $tableDowntime;

    //     } elseif ($filter == 'Annual') {

    //         $year = $date;

    //         // 🔥 SAMAKAN DENGAN CHART
    //         $foh = $this->EnergyModel->TripYearCategorychart($url_akses, $year, 'FOH');
    //         $moh = $this->EnergyModel->TripYearCategorychart($url_akses, $year, 'MOH');
    //         $poh = $this->EnergyModel->TripYearCategorychart($url_akses, $year, 'POH');

    //         $map = ['FOH'=>[], 'MOH'=>[], 'POH'=>[]];

    //         foreach ($foh as $r) $map['FOH'][(int)$r['month']] = (float)$r['total'];
    //         foreach ($moh as $r) $map['MOH'][(int)$r['month']] = (float)$r['total'];
    //         foreach ($poh as $r) $map['POH'][(int)$r['month']] = (float)$r['total'];

    //         $labels = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];

    //         $tableData = [];

    //         for ($m = 1; $m <= 12; $m++) {

    //             $daysInMonth  = cal_days_in_month(CAL_GREGORIAN, $m, $year);
    //             $periodeHours = $daysInMonth * 12;

    //             $dt = ($map['FOH'][$m] ?? 0)
    //                 + ($map['MOH'][$m] ?? 0)
    //                 + ($map['POH'][$m] ?? 0);

    //             $eforValue = ($periodeHours > 0) ? round(($dt / $periodeHours) * 100, 2) : 0;
    //             $eafValue  = ($periodeHours > 0) ? round((($periodeHours - $dt) / $periodeHours) * 100, 2) : 100;

    //             $tableData[] = [
    //                 'date'     => $labels[$m - 1],
    //                 'downtime' => round($dt, 2),
    //                 'efor'     => $eforValue,
    //                 'eaf'      => $eafValue,
    //             ];
    //         }

    //         return $tableData;

    //     } elseif ($filter === 'Daily') {

    //         $trips = $this->getTripDaily($url_akses, $date);

    //         $tableDowntime = [];

    //         $periodeHours = 12;
    //         $startHour = 6;
    //         $endHour   = 18;

    //         for ($hour = $startHour; $hour < $endHour; $hour++) {

    //             $slotStart = strtotime("$date " . sprintf('%02d:00:00', $hour));
    //             $slotEnd   = strtotime("$date " . sprintf('%02d:00:00', $hour + 1));

    //             $dt = 0.0;

    //             foreach ($trips as $trip) {

    //                 if (empty($trip['start_hours']) || empty($trip['end_hours'])) {
    //                     continue;
    //                 }

    //                 $tripStart = strtotime($date . ' ' . $trip['start_hours']);
    //                 $tripEnd   = strtotime($date . ' ' . $trip['end_hours']);

    //                 if ($tripStart === false) {
    //                     $tripStart = strtotime($date . ' ' . $trip['start_hours'] . ':00');
    //                 }
    //                 if ($tripEnd === false) {
    //                     $tripEnd = strtotime($date . ' ' . $trip['end_hours'] . ':00');
    //                 }

    //                 if ($tripStart === false || $tripEnd === false) {
    //                     continue;
    //                 }

    //                 if ($tripEnd < $tripStart) {
    //                     $tripEnd = strtotime('+1 day', $tripEnd);
    //                 }

    //                 // 🔥 REAL OVERLAP (bukan dt=1)
    //                 $overlapStart = max($tripStart, $slotStart);
    //                 $overlapEnd   = min($tripEnd, $slotEnd);

    //                 if ($overlapStart < $overlapEnd) {
    //                     $dt += ($overlapEnd - $overlapStart) / 3600;
    //                 }
    //             }

    //             // max 1 jam per slot
    //             $dt = min($dt, 1);
    //             $dt = round($dt, 2);

    //             $eforValue = ($periodeHours > 0) ? round(($dt / $periodeHours) * 100, 2) : 0;
    //             $eafValue  = ($periodeHours > 0) ? round((($periodeHours - $dt) / $periodeHours) * 100, 2) : 100;

    //             $tableDowntime[] = [
    //                 'date'     => sprintf('%s %02d:00', date('d M Y', strtotime($date)), $hour),
    //                 'downtime' => $dt,
    //                 'efor'     => $eforValue,
    //                 'eaf'      => $eafValue,
    //             ];
    //         }

    //         return $tableDowntime;
    //     }
    // }

    private function systemAvailabilityTracker($url_akses, $filter, $date)
    {
        if ($filter == 'Monthly') {

            $month = $date;

            $year  = (int)substr($month, 0, 4);
            $bulan = (int)substr($month, 5, 2);

            $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $bulan, $year);

            $periodeHours = 12;

            $tableDowntime = [];

            for ($i = 1; $i <= $daysInMonth; $i++) {

                $day = str_pad($i, 2, '0', STR_PAD_LEFT);
                $dateDay = $month . '-' . $day;

                // 🔥 SAMAKAN DENGAN CHART (FOH + MOH + POH)
                $foh = $this->EnergyModel->TripDaysCategory($url_akses, $dateDay, 'FOH')['total'] ?? 0;
                $moh = $this->EnergyModel->TripDaysCategory($url_akses, $dateDay, 'MOH')['total'] ?? 0;
                $poh = $this->EnergyModel->TripDaysCategory($url_akses, $dateDay, 'POH')['total'] ?? 0;

                $dt = (float)$foh + (float)$moh + (float)$poh;

                $eforValue = ($periodeHours > 0) ? round(($dt / $periodeHours) * 100, 2) : 0;
                $eafValue  = ($periodeHours > 0) ? round((($periodeHours - $dt) / $periodeHours) * 100, 2) : 100;

                $tableDowntime[] = [
                    'date'     => $day . ' ' . date('M Y', strtotime($month . '-01')),
                    'downtime' => round($dt, 2),
                    'efor'     => $eforValue,
                    'eaf'      => $eafValue,
                ];
            }

            return $tableDowntime;
        } elseif ($filter == 'Annual') {

            $year = $date;

            // 🔥 SAMAKAN DENGAN CHART
            $foh = $this->EnergyModel->TripYearCategorychart($url_akses, $year, 'FOH');
            $moh = $this->EnergyModel->TripYearCategorychart($url_akses, $year, 'MOH');
            $poh = $this->EnergyModel->TripYearCategorychart($url_akses, $year, 'POH');

            $map = ['FOH' => [], 'MOH' => [], 'POH' => []];

            foreach ($foh as $r) $map['FOH'][(int)$r['month']] = (float)$r['total'];
            foreach ($moh as $r) $map['MOH'][(int)$r['month']] = (float)$r['total'];
            foreach ($poh as $r) $map['POH'][(int)$r['month']] = (float)$r['total'];

            $labels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

            $tableData = [];

            for ($m = 1; $m <= 12; $m++) {

                $daysInMonth  = cal_days_in_month(CAL_GREGORIAN, $m, $year);
                $periodeHours = $daysInMonth * 12;

                $dt = ($map['FOH'][$m] ?? 0)
                    + ($map['MOH'][$m] ?? 0)
                    + ($map['POH'][$m] ?? 0);

                $eforValue = ($periodeHours > 0) ? round(($dt / $periodeHours) * 100, 2) : 0;
                $eafValue  = ($periodeHours > 0) ? round((($periodeHours - $dt) / $periodeHours) * 100, 2) : 100;

                $tableData[] = [
                    'date'     => $labels[$m - 1],
                    'downtime' => round($dt, 2),
                    'efor'     => $eforValue,
                    'eaf'      => $eafValue,
                ];
            }

            return $tableData;
        } elseif ($filter === 'Daily') {

            $trips = $this->getTripDaily($url_akses, $date);

            $tableDowntime = [];

            $periodeHours = 12;
            $startHour = 6;
            $endHour   = 18;

            for ($hour = $startHour; $hour < $endHour; $hour++) {

                $slotStart = strtotime("$date " . sprintf('%02d:00:00', $hour));
                $slotEnd   = strtotime("$date " . sprintf('%02d:00:00', $hour + 1));

                $dt = 0.0;

                foreach ($trips as $trip) {

                    if (empty($trip['start_hours']) || empty($trip['end_hours'])) {
                        continue;
                    }

                    $tripStart = strtotime($date . ' ' . $trip['start_hours']);
                    $tripEnd   = strtotime($date . ' ' . $trip['end_hours']);

                    if ($tripStart === false) {
                        $tripStart = strtotime($date . ' ' . $trip['start_hours'] . ':00');
                    }
                    if ($tripEnd === false) {
                        $tripEnd = strtotime($date . ' ' . $trip['end_hours'] . ':00');
                    }

                    if ($tripStart === false || $tripEnd === false) {
                        continue;
                    }

                    if ($tripEnd < $tripStart) {
                        $tripEnd = strtotime('+1 day', $tripEnd);
                    }

                    // 🔥 REAL OVERLAP (bukan dt=1)
                    $overlapStart = max($tripStart, $slotStart);
                    $overlapEnd   = min($tripEnd, $slotEnd);

                    if ($overlapStart < $overlapEnd) {
                        $dt += ($overlapEnd - $overlapStart) / 3600;
                    }
                }

                // max 1 jam per slot
                $dt = min($dt, 1);
                $dt = round($dt, 2);

                $eforValue = ($periodeHours > 0) ? round(($dt / $periodeHours) * 100, 2) : 0;
                $eafValue  = ($periodeHours > 0) ? round((($periodeHours - $dt) / $periodeHours) * 100, 2) : 100;

                $tableDowntime[] = [
                    'date'     => sprintf('%s %02d:00', date('d M Y', strtotime($date)), $hour),
                    'downtime' => $dt,
                    'efor'     => $eforValue,
                    'eaf'      => $eafValue,
                ];
            }

            return $tableDowntime;
        }
    }



    // System Period Hours Tracker

    public function getdatachartSystemPeriodHoursTracker($filter_by, $filter_value, $url_akses, $id_cluster = 'all')
    {
        if ($url_akses === self::VOLEX_URL) {
            $response = $this->getdatachartSystemPeriodHoursTrackerForSite($filter_by, $filter_value, $url_akses, $id_cluster);
            $start = $filter_by === 'monthly'
                ? date('Y-m-01', strtotime($filter_value))
                : date('Y-01-01', strtotime(preg_match('/^\d{4}$/', $filter_value) ? $filter_value . '-01-01' : $filter_value));
            return $this->volexPlantPeriodHours($response, $start, $filter_by === 'monthly', $id_cluster);
        }

        return $this->getdatachartSystemPeriodHoursTrackerForSite($filter_by, $filter_value, $url_akses, $id_cluster);
    }

    private function getdatachartSystemPeriodHoursTrackerForSite($filter_by, $filter_value, $url_akses, $id_cluster = 'all')
    {
        $codDate = $this->getProjectCodDate($url_akses);
        // if ($filter_by === 'monthly') {
        //     $month = $filter_value;

        //     // normalisasi bulan
        //     if (strtotime($filter_value) !== false) {
        //         $month = date('Y-m', strtotime($filter_value));
        //     }

        //     // info project
        //     $project = $this->ProjectModel->getProjectByUrl($url_akses);

        //     // jumlah hari dalam bulan
        //     $jml_hari = jumlah_hari($month);

        //     // LABEL TANGGAL
        //     $labels = [];
        //     for ($i = 1; $i <= $jml_hari; $i++) {
        //         $labels[] = str_pad($i, 2, '0', STR_PAD_LEFT);
        //     }

        //     // INIT DATA ARRAY
        //     $fohData = $mohData = $pohData = [];
        //     $ppaData = $rshData = $shData = $uhData = [];
        //     $eaf     = [];

        //     for ($i = 0; $i < count($labels); $i++) {

        //         $date = $month . '-' . $labels[$i]; // YYYY-MM-DD

        //         $foh = $this->EnergyModel->TripDaysCategory($url_akses, $date, 'FOH');
        //         $foh = $foh['total'] ?? 0;

        //         $moh = $this->EnergyModel->TripDaysCategory($url_akses, $date, 'MOH');
        //         $moh = $moh['total'] ?? 0;

        //         $poh = $this->EnergyModel->TripDaysCategory($url_akses, $date, 'POH');
        //         $poh = $poh['total'] ?? 0;

        //         $ppa = $this->EnergyModel->TripDaysCategory($url_akses, $date, 'PPA');
        //         $ppa = $ppa['total'] ?? 0;

        //         $rsh = $this->EnergyModel->TripDaysCategory($url_akses, $date, 'RSH');
        //         $rsh = $rsh['total'] ?? 0;

        //         // === HITUNGAN ===
        //         $uh = $foh + $moh + $poh;
        //         $ph = 12;
        //         $ah = max($ph - $uh, 0);

        //         $eaf[$i] = ($ph > 0) ? round(($ah / $ph) * 100, 2) : 0;

        //         $sh = max($ah - $rsh, 0);

        //         // SIMPAN DATA
        //         $fohData[$i] = (float)$foh;
        //         $mohData[$i] = (float)$moh;
        //         $pohData[$i] = (float)$poh;
        //         $ppaData[$i] = (float)$ppa;
        //         $rshData[$i] = (float)$rsh;
        //         $uhData[$i]  = (float)$uh;
        //         $shData[$i]  = (float)$sh;
        //     }

        //     // RESPONSE
        //     return $this->response->setJSON([
        //         'labels' => $labels,
        //         'SH'     => $shData,
        //         'RSH'    => $rshData,
        //         'UAH'     => $uhData,
        //     ]);
        // }
        // if ($filter_by === 'monthly') {
        //     $month = $filter_value;

        //     // normalisasi bulan
        //     if (strtotime($filter_value) !== false) {
        //         $month = date('Y-m', strtotime($filter_value));
        //     }

        //     // info project
        //     $project = $this->ProjectModel->getProjectByUrl($url_akses);

        //     // jumlah hari dalam bulan
        //     $jml_hari = jumlah_hari($month);

        //     $today       = date('Y-m-d');
        //     $currentYm   = date('Y-m');
        //     $isThisMonth = ($month === $currentYm);
        //     $todayDay    = (int) date('d');

        //     // LABEL TANGGAL
        //     $labels = [];
        //     for ($i = 1; $i <= $jml_hari; $i++) {
        //         $labels[] = str_pad($i, 2, '0', STR_PAD_LEFT);
        //     }

        //     // INIT DATA ARRAY
        //     $fohData = $mohData = $pohData = [];
        //     $ppaData = $rshData = $shData = $uhData = [];
        //     $eaf     = [];
        //     $rawData = $this->EnergyModel->TripDaysCategoryBulk($url_akses, $month);
        //     $map = [];

        //     foreach ($rawData as $row) {
        //         $day = date('d', strtotime($row['day']));
        //         $map[$day][$row['type']] = (float)$row['total'];
        //     }
        //     for ($i = 0; $i < count($labels); $i++) {

        //         $day = $labels[$i];
        //         $key = str_pad($day, 2, '0', STR_PAD_LEFT);

        //         if ($isThisMonth && $day > $todayDay) {
        //             $fohData[] = 0;
        //             $mohData[] = 0;
        //             $pohData[] = 0;
        //             $ppaData[] = 0;
        //             $rshData[] = 0;
        //             $uhData[]  = 0;
        //             $shData[]  = 0;
        //             continue;
        //         }

        //         $foh = $map[$key]['FOH'] ?? 0;
        //         $moh = $map[$key]['MOH'] ?? 0;
        //         $poh = $map[$key]['POH'] ?? 0;
        //         $ppa = $map[$key]['PPA'] ?? 0;
        //         $rsh = $map[$key]['RSH'] ?? 0;

        //         $uh = $foh + $moh + $poh;
        //         $ph = 12;
        //         $ah = max($ph - $uh, 0);
        //         $sh = max($ah - $rsh, 0);

        //         $fohData[] = $foh;
        //         $mohData[] = $moh;
        //         $pohData[] = $poh;
        //         $ppaData[] = $ppa;
        //         $rshData[] = $rsh ?? 0;
        //         $uhData[]  = $uh ?? 0;
        //         $shData[]  = $sh ?? 0;
        //     }


        //     // RESPONSE
        //     return $this->response->setJSON([
        //         'labels' => $labels,
        //         'SH'     => $shData,
        //         'RSH'    => $rshData,
        //         'UAH'     => $uhData,
        //     ]);
        // }
        if ($filter_by === 'monthly') {
            $month = $filter_value;

            if (strtotime($filter_value) !== false) {
                $month = date('Y-m', strtotime($filter_value));
            }

            $project = $this->ProjectModel->getProjectByUrl($url_akses);

            $jml_hari = jumlah_hari($month);

            $today       = date('Y-m-d');
            $currentYm   = date('Y-m');
            $isThisMonth = ($month === $currentYm);
            $todayDay    = (int) date('d');

            $labels = [];
            for ($i = 1; $i <= $jml_hari; $i++) {
                $labels[] = str_pad($i, 2, '0', STR_PAD_LEFT);
            }

            $fohData = $mohData = $pohData = [];
            $ppaData = $rshData = $shData = $uhData = [];
            $shPercentData = $rshPercentData = $uhPercentData = [];

            $rawData = $this->EnergyModel->TripDaysCategoryBulk($url_akses, $month);
            $map = [];

            foreach ($rawData as $row) {
                $day = date('d', strtotime($row['day']));
                $map[$day][$row['type']] = (float)$row['total'];
            }

            for ($i = 0; $i < count($labels); $i++) {
                $day = $labels[$i];
                $key = str_pad($day, 2, '0', STR_PAD_LEFT);

                $ph = 12; // period hours per day

                if ($this->isBeforeCodDate($month . '-' . $key, $codDate)) {
                    $fohData[] = null;
                    $mohData[] = null;
                    $pohData[] = null;
                    $ppaData[] = null;
                    $rshData[] = null;
                    $uhData[]  = null;
                    $shData[]  = null;
                    $uhPercentData[]  = null;
                    $rshPercentData[] = null;
                    $shPercentData[]  = null;
                    continue;
                }

                if ($isThisMonth && (int)$day > $todayDay) {
                    $fohData[] = 0;
                    $mohData[] = 0;
                    $pohData[] = 0;
                    $ppaData[] = 0;
                    $rshData[] = 0;
                    $uhData[]  = 0;
                    $shData[]  = 0;

                    $uhPercentData[]  = 0;
                    $rshPercentData[] = 0;
                    $shPercentData[]  = 0;
                    continue;
                }

                $foh = $map[$key]['FOH'] ?? 0;
                $moh = $map[$key]['MOH'] ?? 0;
                $poh = $map[$key]['POH'] ?? 0;
                $ppa = $map[$key]['PPA'] ?? 0;
                $rsh = $map[$key]['RSH'] ?? 0;

                $uh = $foh + $moh + $poh;
                $ah = max($ph - $uh, 0);
                $sh = max($ah - $rsh, 0);

                $uh = max($uh, 0);
                $rsh = max($rsh, 0);
                $sh = max($sh, 0);

                $fohData[] = $foh;
                $mohData[] = $moh;
                $pohData[] = $poh;
                $ppaData[] = $ppa;
                $rshData[] = $rsh;
                $uhData[]  = $uh;
                $shData[]  = $sh;

                $uhPercentData[]  = $ph > 0 ? round(($uh / $ph) * 100, 2) : 0;
                $rshPercentData[] = $ph > 0 ? round(($rsh / $ph) * 100, 2) : 0;
                $shPercentData[]  = $ph > 0 ? round(($sh / $ph) * 100, 2) : 0;
            }

            return $this->response->setJSON([
                'labels'       => $labels,
                'SH'           => $shData,
                'RSH'          => $rshData,
                'UAH'          => $uhData,
                'SH_percent'   => $shPercentData,
                'RSH_percent'  => $rshPercentData,
                'UAH_percent'  => $uhPercentData,
            ]);
        }

        // if ($filter_by === 'yearly') {
        //     $month_now = (int) date('m');

        //     $year = $filter_value;

        //     if (preg_match('/^\d{4}$/', $filter_value)) {
        //         $year = (int) $filter_value;
        //     } elseif (strtotime($filter_value) !== false) {
        //         $year = date('Y', strtotime($filter_value));
        //     }

        //     $labels = range(1, 12);

        //     $fohData = $mohData = $pohData = [];
        //     $ppaData = $rshData = $shData = $uhData = [];
        //     $eaf     = [];
        //     $total_hari_1_year = 0;

        //     $currentYear  = (int) date('Y');
        //     $currentMonth = (int) date('m');

        //     for ($i = 0; $i < count($labels); $i++) {

        //         $monthInt = (int)$labels[$i];
        //         $month = str_pad($monthInt, 2, '0', STR_PAD_LEFT);
        //         $new_month = $year . '-' . $month;

        //         // 🚫 BULAN BELUM TERJADI
        //         if ($year == $currentYear && $monthInt > $currentMonth) {
        //             $shData[$i]  = 0;
        //             $rshData[$i] = 0;
        //             $uhData[$i]  = 0;
        //             continue;
        //         }

        //         // === QUERY DATA ===
        //         $foh = (float)($this->EnergyModel->TripMonthCategory($url_akses, $new_month, 'FOH')['total'] ?? 0);
        //         $moh = (float)($this->EnergyModel->TripMonthCategory($url_akses, $new_month, 'MOH')['total'] ?? 0);
        //         $poh = (float)($this->EnergyModel->TripMonthCategory($url_akses, $new_month, 'POH')['total'] ?? 0);
        //         $rsh = (float)($this->EnergyModel->TripMonthCategory($url_akses, $new_month, 'RSH')['total'] ?? 0);

        //         $total_hari = jumlah_hari("$year-$month");

        //         $uh = $foh + $moh + $poh;
        //         $ph = 12 * $total_hari;
        //         $ah = $ph - $uh;
        //         $sh = $ah - $rsh;

        //         $uhData[$i]  = $uh;
        //         $rshData[$i] = $rsh;
        //         $shData[$i]  = $sh;
        //     }


        //     $monthNames = [
        //         1  => 'Jan',
        //         2  => 'Feb',
        //         3  => 'Mar',
        //         4  => 'Apr',
        //         5  => 'Mei',
        //         6  => 'Jun',
        //         7  => 'Jul',
        //         8  => 'Aug',
        //         9  => 'Sep',
        //         10 => 'Oct',
        //         11 => 'Nov',
        //         12 => 'Dec',
        //     ];

        //     $labelText = array_map(fn($m) => $monthNames[$m], $labels);

        //     // =============================
        //     // RESPONSE JSON
        //     // =============================
        //     return $this->response->setJSON([
        //         'labels' => $labelText,
        //         'SH'     => $shData,
        //         'RSH'    => $rshData,
        //         'UAH'     => $uhData,
        //     ]);
        // }

        // if ($filter_by === 'yearly') {
        //     $month_now = (int) date('m');

        //     $year = $filter_value;

        //     if (preg_match('/^\d{4}$/', $filter_value)) {
        //         $year = (int) $filter_value;
        //     } elseif (strtotime($filter_value) !== false) {
        //         $year = date('Y', strtotime($filter_value));
        //     }

        //     $labels = range(1, 12);

        //     $fohData = $mohData = $pohData = [];
        //     $ppaData = $rshData = $shData = $uhData = [];
        //     $shPercentData = $rshPercentData = $uhPercentData = [];

        //     $currentYear  = (int) date('Y');
        //     $currentMonth = (int) date('m');

        //     for ($i = 0; $i < count($labels); $i++) {
        //         $monthInt = (int) $labels[$i];
        //         $month = str_pad($monthInt, 2, '0', STR_PAD_LEFT);
        //         $new_month = $year . '-' . $month;

        //         $total_hari = jumlah_hari("$year-$month");
        //         $ph = 12 * $total_hari;

        //         if ($year == $currentYear && $monthInt > $currentMonth) {
        //             $shData[$i]  = 0;
        //             $rshData[$i] = 0;
        //             $uhData[$i]  = 0;

        //             $shPercentData[$i]  = 0;
        //             $rshPercentData[$i] = 0;
        //             $uhPercentData[$i]  = 0;
        //             continue;
        //         }

        //         $foh = (float)($this->EnergyModel->TripMonthCategory($url_akses, $new_month, 'FOH')['total'] ?? 0);
        //         $moh = (float)($this->EnergyModel->TripMonthCategory($url_akses, $new_month, 'MOH')['total'] ?? 0);
        //         $poh = (float)($this->EnergyModel->TripMonthCategory($url_akses, $new_month, 'POH')['total'] ?? 0);
        //         $rsh = (float)($this->EnergyModel->TripMonthCategory($url_akses, $new_month, 'RSH')['total'] ?? 0);

        //         $uh = $foh + $moh + $poh;
        //         $ah = max($ph - $uh, 0);
        //         $sh = max($ah - $rsh, 0);

        //         $uh = max($uh, 0);
        //         $rsh = max($rsh, 0);
        //         $sh = max($sh, 0);

        //         $uhData[$i]  = $uh;
        //         $rshData[$i] = $rsh;
        //         $shData[$i]  = $sh;

        //         $uhPercentData[$i]  = $ph > 0 ? round(($uh / $ph) * 100, 2) : 0;
        //         $rshPercentData[$i] = $ph > 0 ? round(($rsh / $ph) * 100, 2) : 0;
        //         $shPercentData[$i]  = $ph > 0 ? round(($sh / $ph) * 100, 2) : 0;
        //     }

        //     $monthNames = [
        //         1  => 'Jan',
        //         2  => 'Feb',
        //         3  => 'Mar',
        //         4  => 'Apr',
        //         5  => 'May',
        //         6  => 'Jun',
        //         7  => 'Jul',
        //         8  => 'Aug',
        //         9  => 'Sep',
        //         10 => 'Oct',
        //         11 => 'Nov',
        //         12 => 'Dec',
        //     ];

        //     $labelText = array_map(fn($m) => $monthNames[$m], $labels);

        //     return $this->response->setJSON([
        //         'labels'       => $labelText,
        //         'SH'           => $shData,
        //         'RSH'          => $rshData,
        //         'UAH'          => $uhData,
        //         'SH_percent'   => $shPercentData,
        //         'RSH_percent'  => $rshPercentData,
        //         'UAH_percent'  => $uhPercentData,
        //     ]);
        // }


        if ($filter_by === 'yearly') {

            $year = preg_match('/^\d{4}$/', (string) $filter_value)
                ? (int) $filter_value
                : (int) date('Y', strtotime($filter_value));

            $currentYear = (int) date('Y');
            $currentMonth = (int) date('n');

            // Ambil data tahunan per kategori
            $fohRows = $this->EnergyModel->TripYearCategorychart($url_akses, $year, 'FOH');
            $mohRows = $this->EnergyModel->TripYearCategorychart($url_akses, $year, 'MOH');
            $pohRows = $this->EnergyModel->TripYearCategorychart($url_akses, $year, 'POH');
            $rshRows = $this->EnergyModel->TripYearCategorychart($url_akses, $year, 'RSH');

            $map = [
                'FOH' => [],
                'MOH' => [],
                'POH' => [],
                'RSH' => [],
            ];

            foreach (['FOH' => $fohRows, 'MOH' => $mohRows, 'POH' => $pohRows, 'RSH' => $rshRows] as $type => $rows) {
                foreach ($rows as $row) {
                    $month = (int) $row['month'];
                    $map[$type][$month] = (float) ($row['total'] ?? 0);
                }
            }

            $labels = [
                'Jan',
                'Feb',
                'Mar',
                'Apr',
                'May',
                'Jun',
                'Jul',
                'Aug',
                'Sep',
                'Oct',
                'Nov',
                'Dec'
            ];

            $shData = [];
            $rshData = [];
            $uhData = [];
            $shPercentData = [];
            $rshPercentData = [];
            $uhPercentData = [];

            for ($m = 1; $m <= 12; $m++) {

                if ($this->isBeforeCodMonth($year, $m, $codDate)) {
                    $shData[] = null;
                    $rshData[] = null;
                    $uhData[] = null;
                    $shPercentData[] = null;
                    $rshPercentData[] = null;
                    $uhPercentData[] = null;
                    continue;
                }

                if ($year === $currentYear && $m > $currentMonth) {
                    $shData[] = 0;
                    $rshData[] = 0;
                    $uhData[] = 0;

                    $shPercentData[] = 0;
                    $rshPercentData[] = 0;
                    $uhPercentData[] = 0;
                    continue;
                }

                $days = cal_days_in_month(CAL_GREGORIAN, $m, $year);
                $ph = 12 * $days;

                $foh = $map['FOH'][$m] ?? 0;
                $moh = $map['MOH'][$m] ?? 0;
                $poh = $map['POH'][$m] ?? 0;
                $rsh = $map['RSH'][$m] ?? 0;

                $uh = max($foh + $moh + $poh, 0);
                $rsh = max($rsh, 0);
                $ah = max($ph - ($foh + $moh + $poh), 0);
                $sh = max($ah - $rsh, 0);

                $shData[] = $sh;
                $rshData[] = $rsh;
                $uhData[] = $uh;

                $shPercentData[] = $ph > 0 ? round(($sh / $ph) * 100, 2) : 0;
                $rshPercentData[] = $ph > 0 ? round(($rsh / $ph) * 100, 2) : 0;
                $uhPercentData[] = $ph > 0 ? round(($uh / $ph) * 100, 2) : 0;
            }

            return $this->response->setJSON([
                'labels'      => $labels,
                'SH'          => $shData,
                'RSH'         => $rshData,
                'UAH'         => $uhData,
                'SH_percent'  => $shPercentData,
                'RSH_percent' => $rshPercentData,
                'UAH_percent' => $uhPercentData,
            ]);
        }


        return $this->response->setJSON([]);
    }

    // System Reliability Insight
    //   public function getdatachartSystemReliabilityInsight($filter_by, $filter_value, $url_akses, $id_cluster = 'all')
    //     {
    //         if ($filter_by === 'monthly') {

    //             $month = $filter_value;
    //             if (strtotime($filter_value) !== false) {
    //                 $month = date('Y-m', strtotime($filter_value));
    //             }

    //             $jml_hari = jumlah_hari($month);
    //             $labels = [];
    //             for ($i = 1; $i <= $jml_hari; $i++) {
    //                 $labels[] = str_pad($i, 2, '0', STR_PAD_LEFT);
    //             }

    //             $rawData = $this->EnergyModel->getSystemReliabilityRaw($url_akses, $month, $id_cluster);

    //             // default value
    //             $taData          = array_fill(0, $jml_hari, 0);
    //             $failureData     = array_fill(0, $jml_hari, 0);
    //             $reliabilityData = array_fill(0, $jml_hari, 0);

    //             if (!empty($rawData)) {
    //                 foreach ($rawData as $row) {

    //                     $dayIndex = (int) date('d', strtotime($row['period'])) - 1;

    //                     $outage = (float) $row['outage_hours'];
    //                     $freq   = !empty($row['failure_freq']) ? (int) $row['failure_freq'] : 0;

    //                     // 🔐 FINAL GUARD
    //                     $noOfFailures = $freq; // simpan nilai asli
    //                     if ($freq <= 0) {
    //                         $freq = 1;      // agar tidak error di pembagian
    //                         $outage = 0;
    //                     }

    //                     $periodeHours = 12;
    //                     $uptime = max($periodeHours - $outage, 0);

    //                     // ====== MTBF / MTTR ======
    //                     $mtbf = $uptime / $freq;
    //                     $mttr = $outage / $freq;

    //                     // ====== TECHNICAL AVAILABILITY ======
    //                     if ($noOfFailures <= 0) {
    //                         $ta = 100;
    //                     } elseif (($mtbf + $mttr) > 0) {
    //                         $ta = ($mtbf / ($mtbf + $mttr)) * 100;
    //                     } else {
    //                         $ta = 0;
    //                     }


    //                     // ====== RELIABILITY ======
    //                     $reliability = $mtbf > 0
    //                         ? exp((-1 / $mtbf) * 12) * 100
    //                         : 0;

    //                     // ✅ PUSH KE OUTPUT
    //                     $taData[$dayIndex]          = round($ta, 2);
    //                     $failureData[$dayIndex]     = $noOfFailures;
    //                     $reliabilityData[$dayIndex] = round($reliability, 2);
    //                 }
    //             } else {
    //                 // jika rawData kosong, TA=100, No_of_Failures=0, Reliability tetap dihitung sebagai MTBF = periodeHours/1
    //                 for ($i = 0; $i < $jml_hari; $i++) {
    //                     $taData[$i] = 100;
    //                     $failureData[$i] = 0;
    //                     $mtbf = 12 / 1; // periodeHours / 1
    //                     $reliabilityData[$i] = round(exp((-1 / $mtbf) * 12) * 100, 2);
    //                 }
    //             }

    //             return $this->response->setJSON([
    //                 'labels'                 => $labels,
    //                 'Technical+Availability' => $taData,
    //                 'No_of_Failures'         => $failureData,
    //                 'Reliability'            => $reliabilityData,
    //             ]);
    //         }

    //         if ($filter_by === 'yearly') {

    //             $year = preg_match('/^\d{4}$/', $filter_value)
    //                 ? (int) $filter_value
    //                 : (strtotime($filter_value) !== false ? date('Y', strtotime($filter_value)) : date('Y'));

    //             $rawData = $this->EnergyModel->getSystemReliabilityRaw($url_akses, $year, $id_cluster);

    //             $labels = range(1, 12);

    //             $taData          = array_fill(0, 12, 0);
    //             $failureData     = array_fill(0, 12, 0);
    //             $reliabilityData = array_fill(0, 12, 0);

    //             if (!empty($rawData)) {
    //                 foreach ($rawData as $row) {

    //                     $month = (int) date('n', strtotime($row['period']));
    //                     $monthIndex = $month - 1;

    //                     $outage = (float) $row['outage_hours'];
    //                     $freq   = !empty($row['failure_freq']) ? (int) $row['failure_freq'] : 0;

    //                     // 🔐 FINAL GUARD
    //                     $noOfFailures = $freq;
    //                     if ($freq <= 0) {
    //                         $freq = 1;
    //                         $outage = 0;
    //                     }

    //                     $start = date('Y-m-01', strtotime($row['period']));
    //                     $end   = date('Y-m-t', strtotime($row['period']));
    //                     $days  = (strtotime($end) - strtotime($start)) / 86400 + 1;
    //                     $periodeHours = $days * 12;
    //                     $uptime = max($periodeHours - $outage, 0);

    //                     $mtbf = $uptime / $freq;
    //                     $mttr = $outage / $freq;

    //                     if ($noOfFailures <= 0) {
    //                         $ta = 100;
    //                     } elseif (($mtbf + $mttr) > 0) {
    //                         $ta = ($mtbf / ($mtbf + $mttr)) * 100;
    //                     } else {
    //                         $ta = 0;
    //                     }


    //                     $reliability = $mtbf > 0
    //                         ? exp((-1 / $mtbf) * 12) * 100
    //                         : 0;

    //                     $taData[$monthIndex]          = round($ta, 2);
    //                     $failureData[$monthIndex]     = $noOfFailures;
    //                     $reliabilityData[$monthIndex] = round($reliability, 2);
    //                 }
    //             } else {
    //                 // jika rawData kosong
    //                 for ($i = 0; $i < 12; $i++) {
    //                     $taData[$i] = 100;
    //                     $failureData[$i] = 0;
    //                     $mtbf = (365 / 12) * 12 / 1; // default perkiraan jam
    //                     $reliabilityData[$i] = round(exp((-1 / $mtbf) * 12) * 100, 2);
    //                 }
    //             }

    //             $monthNames = [
    //                 1  => 'Jan',
    //                 2  => 'Feb',
    //                 3  => 'Mar',
    //                 4  => 'Apr',
    //                 5  => 'Mei',
    //                 6  => 'Jun',
    //                 7  => 'Jul',
    //                 8  => 'Aug',
    //                 9  => 'Sep',
    //                 10 => 'Oct',
    //                 11 => 'Nov',
    //                 12 => 'Dec',
    //             ];

    //             $labelText = array_map(fn($m) => $monthNames[$m], $labels);

    //             return $this->response->setJSON([
    //                 'labels'                 => $labelText,
    //                 'Technical+Availability' => $taData,
    //                 'No_of_Failures'         => $failureData,
    //                 'Reliability'            => $reliabilityData,
    //             ]);
    //         }

    //         return $this->response->setJSON([]);
    //     }

    public function getdatachartSystemReliabilityInsight($filter_by, $filter_value, $url_akses, $id_cluster = 'all')
    {
        if ($url_akses === self::VOLEX_URL) {
            return $this->volexChart($id_cluster, function ($sourceUrl, $sourceCluster) use ($filter_by, $filter_value) {
                return $this->getdatachartSystemReliabilityInsightForSite($filter_by, $filter_value, $sourceUrl, $sourceCluster);
            }, ['Technical+Availability', 'Reliability']);
        }

        return $this->getdatachartSystemReliabilityInsightForSite($filter_by, $filter_value, $url_akses, $id_cluster);
    }

    private function getdatachartSystemReliabilityInsightForSite($filter_by, $filter_value, $url_akses, $id_cluster = 'all')
    {
        $currentYearMonth = date('Y-m');
        $currentYear      = (int) date('Y');
        $currentDay       = (int) date('d');
        $currentMonthNum  = (int) date('n');
        $codDate          = $this->getProjectCodDate($url_akses);

        if ($filter_by === 'monthly') {
            $month = $filter_value;
            if (strtotime($filter_value) !== false) {
                $month = date('Y-m', strtotime($filter_value));
            }

            $jml_hari = jumlah_hari($month);
            $labels   = [];

            // default null agar future date tidak tampil 0
            $taData          = array_fill(0, $jml_hari, null);
            $failureData     = array_fill(0, $jml_hari, null);
            $reliabilityData = array_fill(0, $jml_hari, null);

            // default value hanya sampai hari berjalan / semua hari jika bulan lampau
            for ($i = 1; $i <= $jml_hari; $i++) {
                $labels[] = str_pad($i, 2, '0', STR_PAD_LEFT);

                if (
                    !$this->isBeforeCodDate($month . '-' . str_pad($i, 2, '0', STR_PAD_LEFT), $codDate)
                    && ($month < $currentYearMonth || ($month === $currentYearMonth && $i <= $currentDay))
                ) {
                    $periodHours = 12;
                    $uptime      = $periodHours;
                    $ta          = ($periodHours > 0) ? ($uptime / $periodHours) * 100 : 0;

                    // default reliability saat tidak ada failure = 100
                    $reliability = 100;

                    $taData[$i - 1]          = round($ta, 2);
                    $failureData[$i - 1]     = 0;
                    $reliabilityData[$i - 1] = round($reliability, 2);
                }
            }

            $rawData = $this->EnergyModel->getSystemReliabilityRaw($url_akses, $month, $id_cluster);

            if (!empty($rawData)) {
                foreach ($rawData as $row) {
                    $dayNum   = (int) date('d', strtotime($row['period']));
                    $dayIndex = $dayNum - 1;

                    if ($this->isBeforeCodDate($row['period'], $codDate)) {
                        continue;
                    }

                    // skip future day pada bulan berjalan
                    if ($month === $currentYearMonth && $dayNum > $currentDay) {
                        continue;
                    }

                    $outage = (float) $row['outage_hours'];
                    $freq   = (int) ($row['failure_freq'] ?? 0);

                    // simpan jumlah failure asli untuk chart
                    $noOfFailures = $freq;

                    // ikuti logic controller pertama
                    if ($outage <= 0) {
                        $freq = 1;
                    } elseif ($freq <= 0) {
                        $freq = 1;
                    }

                    $periodHours = 12;
                    $ph          = 12;
                    // $days        = 1;
                    $days        = $jml_hari;

                    $uptime = max($periodHours - $outage, 0);

                    // Technical Availability
                    $ta = ($periodHours > 0) ? ($uptime / $periodHours) * 100 : 0;

                    // Reliability
                    if ($noOfFailures == 0) {
                        $reliability = 100;
                    } else {
                        $denominator = (($ph * $days) - $outage) / $freq;
                        $reliability = $denominator > 0
                            ? exp(-$ph / $denominator) * 100
                            : 0;
                    }

                    $taData[$dayIndex]          = round($ta, 2);
                    $failureData[$dayIndex]     = $noOfFailures;
                    $reliabilityData[$dayIndex] = round($reliability, 2);
                }
            }

            return $this->response->setJSON([
                'labels'                 => $labels,
                'Technical+Availability' => $taData,
                'No_of_Failures'         => $failureData,
                'Reliability'            => $reliabilityData,
            ]);
        }

        if ($filter_by === 'yearly') {
            $year = preg_match('/^\d{4}$/', $filter_value)
                ? (int) $filter_value
                : (strtotime($filter_value) !== false ? (int) date('Y', strtotime($filter_value)) : $currentYear);

            $labels = range(1, 12);

            $taData          = array_fill(0, 12, null);
            $failureData     = array_fill(0, 12, null);
            $reliabilityData = array_fill(0, 12, null);

            // default value
            for ($i = 1; $i <= 12; $i++) {
                if (
                    !$this->isBeforeCodMonth($year, $i, $codDate)
                    && ($year < $currentYear || ($year === $currentYear && $i <= $currentMonthNum))
                ) {
                    $daysInMonth  = cal_days_in_month(CAL_GREGORIAN, $i, $year);
                    $periodHours  = $daysInMonth * 12;
                    $uptime       = $periodHours;
                    $ta           = ($periodHours > 0) ? ($uptime / $periodHours) * 100 : 0;
                    $reliability  = 100;

                    $taData[$i - 1]          = round($ta, 2);
                    $failureData[$i - 1]     = 0;
                    $reliabilityData[$i - 1] = round($reliability, 2);
                }
            }

            $rawData = $this->EnergyModel->getSystemReliabilityRaw($url_akses, $year, $id_cluster);

            if (!empty($rawData)) {
                foreach ($rawData as $row) {
                    $time_period = strtotime($row['period']);
                    $monthNum    = (int) date('n', $time_period);
                    $rowYear     = (int) date('Y', $time_period);
                    $monthIndex  = $monthNum - 1;

                    if ($this->isBeforeCodMonth($rowYear, $monthNum, $codDate)) {
                        continue;
                    }

                    // skip future month di tahun berjalan
                    if ($rowYear === $currentYear && $monthNum > $currentMonthNum) {
                        continue;
                    }

                    $outage = (float) $row['outage_hours'];
                    $freq   = (int) ($row['failure_freq'] ?? 0);

                    // jumlah failure asli untuk chart
                    $noOfFailures = $freq;

                    // ikuti logic controller pertama
                    if ($outage <= 0) {
                        $freq = 1;
                    } elseif ($freq <= 0) {
                        $freq = 1;
                    }

                    $daysInMonth = (int) date('t', $time_period);
                    $periodHours = $daysInMonth * 12;
                    $ph          = 12;
                    $days        = $daysInMonth;

                    $uptime = max($periodHours - $outage, 0);

                    // Technical Availability
                    $ta = ($periodHours > 0) ? ($uptime / $periodHours) * 100 : 0;

                    // Reliability
                    if ($noOfFailures == 0) {
                        $reliability = 100;
                    } else {
                        $denominator = (($ph * $days) - $outage) / $freq;
                        $reliability = $denominator > 0
                            ? exp(-$ph / $denominator) * 100
                            : 0;
                    }

                    $taData[$monthIndex]          = round($ta, 2);
                    $failureData[$monthIndex]     = $noOfFailures;
                    $reliabilityData[$monthIndex] = round($reliability, 2);
                }
            }

            $monthNames = [
                1 => 'Jan',
                2 => 'Feb',
                3 => 'Mar',
                4 => 'Apr',
                5 => 'May',
                6 => 'Jun',
                7 => 'Jul',
                8 => 'Aug',
                9 => 'Sep',
                10 => 'Oct',
                11 => 'Nov',
                12 => 'Dec',
            ];
            $labelText = array_map(fn($m) => $monthNames[$m], $labels);

            return $this->response->setJSON([
                'labels'                 => $labelText,
                'Technical+Availability' => $taData,
                'No_of_Failures'         => $failureData,
                'Reliability'            => $reliabilityData,
            ]);
        }

        return $this->response->setJSON([]);
    }


    // chart load track
    public function getdatachartLoadTrack($filter_by, $filter_value, $url_akses)
    {


        if ($filter_by === 'daily') {

            $startHour = 6;
            $endHour   = 18;

            $rows = $this->EnergyModel
                ->reportLoadHourly($filter_value, $url_akses, $id_cluster ?? null)
                ->getResultArray();
            // var_dump($rows); die;

            $hourMap = [];

            for ($h = $startHour; $h <= $endHour; $h++) {
                $hourMap[$h] = [];
            }

            foreach ($rows as $row) {
                $jam = (int) $row['jam'];

                if ($jam < $startHour || $jam > $endHour) {
                    continue;
                }

                if ($row['power'] === null || $row['power'] === '') {
                    continue;
                }

                $hourMap[$jam][] = (float) $row['power'];
            }

            $labels  = [];
            $maxData = [];
            $avgData = [];
            $minData = [];

            for ($h = $startHour; $h <= $endHour; $h++) {

                $labels[] = str_pad($h, 2, '0', STR_PAD_LEFT) . '.00';

                $values = $hourMap[$h];

                if (!empty($values)) {
                    $max = max($values);
                    $min = min($values);
                    $avg = array_sum($values) / count($values);

                    $maxData[] = round($max, 2);
                    $avgData[] = round($avg, 2);
                    $minData[] = round($min, 2);
                } else {
                    $maxData[] = 0;
                    $avgData[] = 0;
                    $minData[] = 0;
                }
            }
            // var_dump($minData);die;

            return $this->response->setJSON([
                'labels' => $labels,
                'max'    => $maxData,
                'avg'    => $avgData,
                'min'    => $minData,
            ]);
        }
        /* =========================
       MONTHLY
       ========================= */
        if ($filter_by === 'monthly') {

            // =========================
            // NORMALISASI FILTER VALUE
            // =========================
            if (strlen($filter_value) > 7) {
                // contoh: 2026-03-10 -> 2026-03
                $month = date('Y-m', strtotime($filter_value));
            } else {
                // contoh: 2026-03
                $month = $filter_value;
            }

            $jml_hari = jumlah_hari($month);

            $rows = $this->EnergyModel
                ->reportLoadDailyMonth($month, $url_akses)
                ->getResultArray();

            $dailyMap = [];

            foreach ($rows as $row) {
                $dailyMap[(int)$row['hari']] = $row;
            }

            $labels  = [];
            $maxData = [];
            $avgData = [];
            $minData = [];

            for ($d = 1; $d <= $jml_hari; $d++) {

                $labels[] = str_pad($d, 2, '0', STR_PAD_LEFT);

                if (isset($dailyMap[$d])) {
                    $maxData[] = (float)$dailyMap[$d]['max_load'];
                    $avgData[] = (float)$dailyMap[$d]['avg_load'];
                    $minData[] = (float)$dailyMap[$d]['min_load'];
                } else {
                    $maxData[] = 0;
                    $avgData[] = 0;
                    $minData[] = 0;
                }
            }

            return $this->response->setJSON([
                'labels' => $labels,
                'max'    => $maxData,
                'avg'    => $avgData,
                'min'    => $minData
            ]);
        }
    }

    public function getdatachartEnergyTrackerHM($filter_by, $filter_value, $url_akses, $id_cluster = 'all')
    {
        if ($filter_by === 'monthly') {

            $month = $filter_value;
            if (strtotime($filter_value) !== false) {
                $month = date('Y-m', strtotime($filter_value));
            }

            // Ambil data dari model EXISTING
            $energy     = $this->energyMonth($url_akses, $month, $id_cluster);
            $irradiance = $this->potentialsMonth($url_akses, $month);
            $target     = $this->EnergyModel->targetMonth($url_akses, $month);

            // info project
            $project = $this->ProjectModel->getProjectByUrl($url_akses);
            $em = (float) $project['efesiensi_modul'];
            $ma = (float) $project['modul_area'];

            // =============================
            // Generate LABEL (tanggal) - TETAP FULL BULAN
            // =============================
            $jml_hari = jumlah_hari($month);
            $labels = [];
            for ($i = 1; $i <= $jml_hari; $i++) {
                $labels[] = str_pad($i, 2, '0', STR_PAD_LEFT);
            }

            // Mendapatkan tanggal hari ini untuk pembatasan data
            $today_day   = (int) date('d');
            $today_month = date('Y-m');

            // =============================
            // Init dataset dengan logika NULL
            // =============================
            $yieldData         = [];
            $potentialsData    = [];
            $plnTarget100Data  = [];
            $companyTargetData = [];

            foreach ($labels as $label) {
                $day_val = (int)$label;

                // Jika bulan yang dipilih adalah bulan ini dan tanggal melebihi hari ini, set NULL
                if ($month == $today_month && $day_val > $today_day) {
                    $defaultValue = null;
                } else {
                    $defaultValue = 0;
                }

                $yieldData[]         = $defaultValue;
                $potentialsData[]    = $defaultValue;
                $plnTarget100Data[]  = $defaultValue;
                $companyTargetData[] = $defaultValue;
            }

            // =============================
            // ENERGY PRODUCTION
            // =============================
            // $year = (int) substr($month, 0, 4);
            // if ($year < 2020) {
            //     // Jika tahun di bawah 2019
            //     foreach ($energy as $e) {
            //         $formattedDate = date('d', strtotime($e['created']));
            //         $index = array_search($formattedDate, $labels);
            //         if ($index !== false) {
            //             $yieldData[$index] = round($e['energy_production'], 2);
            //         }
            //     }
            // } else {
            //     foreach ($energy as $e) {
            //         $day   = date('d', strtotime($e['date']));
            //         $index = array_search($day, $labels);

            //         if ($index !== false && $yieldData[$index] !== null) {
            //             $ex   = round($e['last_ex'], 2) - round($e['first_ex'], 2);
            //             $im   = round($e['last_im'], 2) - round($e['first_im'], 2);
            //             $real = round(($ex - $im) * $e['fkm_utama'], 2);

            //             $yieldData[$index] = $real;
            //         }
            //     }
            // }

            foreach ($energy as $e) {
                $formattedDate = date('d', strtotime($e['created']));
                $index = array_search($formattedDate, $labels);
                if ($index !== false) {
                    $yieldData[$index] = round($e['energy_production'], 2);
                }
            }


            // =============================
            // ENERGY POTENTIAL
            // =============================
            foreach ($irradiance as $ct => $val) {
                $day   = date('d', strtotime($ct));
                $index = array_search($day, $labels);

                if ($index !== false && $potentialsData[$index] !== null) {
                    $ep = round(($ma * $em * $val) / 1000, 2);
                    $potentialsData[$index] = $ep;
                }
            }

            // =============================
            // TARGET
            // =============================
            foreach ($target as $t) {
                $day   = date('d', strtotime($t['tahun']));
                $index = array_search($day, $labels);

                if ($index !== false && $companyTargetData[$index] !== null) {
                    $plnTarget100Data[$index]  = round($t['pln_target'], 2);
                    $companyTargetData[$index] = round($t['company_target'], 2);
                }
            }

            // RESPONSE
            return $this->response->setJSON([
                'labels'               => $labels,
                'company_target'       => $companyTargetData,
                'min_delivered_energy' => $plnTarget100Data,
                'energy_delivered'     => $yieldData,
                'energy_potential'     => $potentialsData,
            ]);
        }


        // if ($filter_by === 'daily') {
        //     $date = $filter_value;

        //     $labels = [];
        //     $pvEnergyMap = [];
        //     $gensetMap = [];
        //     $bessMap = [];
        //     $energyNeedMap = [];

        //     for ($hour = 6; $hour <= 18; $hour++) {
        //         $labels[] = str_pad($hour, 2, '0', STR_PAD_LEFT) . '.00';
        //         $pvEnergyMap[$hour] = 0;
        //         $gensetMap[$hour] = 0;
        //         $bessMap[$hour] = 0;
        //         $energyNeedMap[$hour] = 0;
        //     }

        //     // =========================
        //     // PV / INVERTER
        //     // =========================
        //     $snList = $this->db
        //         ->table('tb_devices')
        //         ->select('sn')
        //         ->where('kode_project', $url_akses)
        //         ->where('device_type', 'Inverter')
        //         ->get()
        //         ->getResultArray();

        //     $snArray = array_column($snList, 'sn');

        //     if (!empty($snArray)) {
        //         $activePowerDataInverter = $this->EnergyModel
        //             ->getActivePowerRealtimeTodaybysn($date, $url_akses, $snArray)
        //             ->getResultArray();

        //         foreach ($activePowerDataInverter as $row) {
        //             if (empty($row['created_at'])) {
        //                 continue;
        //             }

        //             $hour = (int) date('H', strtotime($row['created_at']));

        //             if ($hour >= 6 && $hour <= 18) {
        //                 $pvEnergyMap[$hour] += (float) $row['active_power'];
        //             }
        //         }
        //     }

        //     // =========================
        //     // GENSET / GRID
        //     // =========================
        //     if ($url_akses == 'RLbTfs') {
        //         $gensetRows = $this->EnergyModel->getTotalPowerRealtimeDaily($date);

        //         foreach ($gensetRows as $row) {
        //             if (empty($row['created_at'])) {
        //                 continue;
        //             }

        //             $hour = (int) date('H', strtotime($row['created_at']));

        //             if ($hour >= 6 && $hour <= 18) {
        //                 $gensetMap[$hour] += (float) $row['total_power'];
        //             }
        //         }
        //     } else {
        //         $gridRows = $this->EnergyModel->getGridPowerRealtimeDaily($date, $url_akses);

        //         foreach ($gridRows as $row) {
        //             if (empty($row['created_at'])) {
        //                 continue;
        //             }

        //             $hour = (int) date('H', strtotime($row['created_at']));

        //             if ($hour >= 6 && $hour <= 18) {
        //                 $gensetMap[$hour] += abs((float) $row['active_power']);
        //             }
        //         }
        //     }

        //     // =========================
        //     // BESS / BATTERY
        //     // =========================
        //     $batteryDevices = $this->db
        //         ->table('tb_devices')
        //         ->select('sn')
        //         ->where('kode_project', $url_akses)
        //         ->where('device_type', 'Battery')
        //         ->get()
        //         ->getResultArray();

        //     $batterySnList = array_column($batteryDevices, 'sn');

        //     if (!empty($batterySnList)) {
        //         for ($hour = 6; $hour <= 18; $hour++) {
        //             $dailyTime = $date . ' ' . str_pad($hour, 2, '0', STR_PAD_LEFT) . ':00:00';

        //             $totalBatteryPower = 0;

        //             foreach ($batterySnList as $batterySn) {
        //                 $battery = $this->EnergyModel->getBatteryData('daily', $dailyTime, $batterySn);
        //                 $totalBatteryPower += (float) ($battery['power'] ?? 0);
        //             }

        //             $bessMap[$hour] = $totalBatteryPower;
        //         }
        //     }

        //     // =========================
        //     // ENERGY NEED = PV + GENSET + BESS
        //     // =========================
        //     for ($hour = 6; $hour <= 18; $hour++) {
        //         $energyNeedMap[$hour] = $pvEnergyMap[$hour] + $gensetMap[$hour] + $bessMap[$hour];
        //     }

        //     // =========================
        //     // FINAL FORMAT
        //     // =========================
        //     $pvEnergy = [];
        //     $genset = [];
        //     $bess = [];
        //     $energyNeed = [];

        //     for ($hour = 6; $hour <= 18; $hour++) {
        //         $pvEnergy[]   = round($pvEnergyMap[$hour], 2);
        //         $genset[]     = round($gensetMap[$hour], 2);
        //         $bess[]       = round($bessMap[$hour], 2);
        //         $energyNeed[] = round($energyNeedMap[$hour], 2);
        //     }

        //     return $this->response->setJSON([
        //         'labels'       => $labels,
        //         'bess'         => $bess,
        //         'energy_need'  => $energyNeed,
        //         'pv_energy'    => $pvEnergy,
        //         'genset'       => $genset,
        //     ]);
        // }


        // data median
        if ($filter_by === 'daily') {
            $date = $filter_value;

            $labels = [];
            $pvEnergyMap = [];
            $gensetMap = [];
            $bessMap = [];
            $energyNeedMap = [];

            for ($hour = 6; $hour <= 18; $hour++) {
                $labels[] = str_pad($hour, 2, '0', STR_PAD_LEFT) . '.00';
                $pvEnergyMap[$hour] = 0;
                $gensetMap[$hour] = 0;
                $bessMap[$hour] = 0;
                $energyNeedMap[$hour] = 0;
            }

            // =========================
            // PV / INVERTER -> MEDIAN PER HOUR
            // =========================
            $snList = $this->db
                ->table('tb_devices')
                ->select('sn')
                ->where('kode_project', $url_akses)
                ->where('device_type', 'Inverter')
                ->get()
                ->getResultArray();

            $snArray = array_column($snList, 'sn');

            if (!empty($snArray)) {
                $pvMedianHourly = $this->EnergyModel->getPvPowerMedianHourlyDaily($date, $url_akses, $snArray);

                for ($hour = 6; $hour <= 18; $hour++) {
                    $pvEnergyMap[$hour] = (float) ($pvMedianHourly[$hour] ?? 0);
                }
            }

            // =========================
            // GENSET / GRID -> MEDIAN PER HOUR
            // =========================
            if ($url_akses == 'RLbTfs') {
                $gensetMedianHourly = $this->EnergyModel->getGensetPowerMedianHourlyDaily($date);

                for ($hour = 6; $hour <= 18; $hour++) {
                    $gensetMap[$hour] = (float) ($gensetMedianHourly[$hour] ?? 0);
                }
            } else {
                $gridMedianHourly = $this->EnergyModel->getGridPowerMedianHourlyDaily($date, $url_akses);

                for ($hour = 6; $hour <= 18; $hour++) {
                    $gensetMap[$hour] = (float) ($gridMedianHourly[$hour] ?? 0);
                }
            }

            // =========================
            // BESS / BATTERY -> MEDIAN PER HOUR
            // =========================
            $batteryDevices = $this->db
                ->table('tb_devices')
                ->select('sn')
                ->where('kode_project', $url_akses)
                ->where('device_type', 'Battery')
                ->get()
                ->getResultArray();

            $batterySnList = array_column($batteryDevices, 'sn');

            if (!empty($batterySnList)) {
                $batteryMedianHourly = $this->EnergyModel->getBatteryPowerMedianHourlyDaily($date, $batterySnList);

                for ($hour = 6; $hour <= 18; $hour++) {
                    $bessMap[$hour] = (float) ($batteryMedianHourly[$hour] ?? 0);
                }
            }

            // =========================
            // ENERGY NEED = PV + GENSET + BESS
            // =========================
            for ($hour = 6; $hour <= 18; $hour++) {
                $energyNeedMap[$hour] = $pvEnergyMap[$hour] + $gensetMap[$hour] + $bessMap[$hour];
            }

            // =========================
            // FINAL FORMAT
            // =========================
            $pvEnergy = [];
            $genset = [];
            $bess = [];
            $energyNeed = [];

            for ($hour = 6; $hour <= 18; $hour++) {
                $pvEnergy[]   = round($pvEnergyMap[$hour], 2);
                $genset[]     = round($gensetMap[$hour], 2);
                $bess[]       = round($bessMap[$hour], 2);
                $energyNeed[] = round($energyNeedMap[$hour], 2);
            }

            return $this->response->setJSON([
                'labels'       => $labels,
                'bess'         => $bess,
                'energy_need'  => $energyNeed,
                'pv_energy'    => $pvEnergy,
                'genset'       => $genset,
            ]);
        }

        if ($filter_by === 'annual') {
            $year = $filter_value;
            if (preg_match('/^\d{4}$/', $filter_value)) {
                $year = (int) $filter_value;
            } elseif (strtotime($filter_value) !== false) {
                $year = date('Y', strtotime($filter_value));
            }

            $year_now  = date('Y');
            $month_now = date('n'); // Bulan sekarang (1-12)

            // =============================
            // Ambil data
            // =============================
            $irradiance = $this->potentialsYear($url_akses, $year);
            $target     = $this->EnergyModel->targetYear($url_akses, $year);
            $project    = $this->ProjectModel->getProjectByUrl($url_akses);
            $em         = (float) $project['efesiensi_modul'];
            $ma         = (float) $project['modul_area'];

            // =============================
            // Labels bulan (SELALU 1-12)
            // =============================
            $labels = range(1, 12);

            // =============================
            // Init dataset dengan NULL untuk bulan mendatang
            // =============================
            $yieldData         = [];
            $potentialsData    = [];
            $companyTargetData = [];

            foreach ($labels as $m) {
                // Jika tahun ini, bulan di atas bulan sekarang diisi null
                // Jika tahun lalu, semua bulan (1-12) diisi 0 (siap menampung data)
                if ($year < $year_now || ($year == $year_now && $m <= $month_now)) {
                    $initialValue = 0;
                } else {
                    $initialValue = null; // Ini agar grafik tidak menukik ke nol
                }

                $yieldData[]         = $initialValue;
                $potentialsData[]    = $initialValue;
                $companyTargetData[] = $initialValue;
            }

            // =============================
            // ENERGY PRODUCTION (ENERGY DELIVERED)
            // =============================
            // if ($year < 2020) {
            //     // Jika tahun di bawah 2019
            //     $list_cluster = $this->ProjectModel->getClusterByProject($url_akses)->getResultArray();
            //     foreach ($list_cluster as $lc2) {
            //         $energy = $this->energyYear($url_akses, $year, $lc2['id_cluster']);
            //         foreach ($energy as $e) {
            //             $formattedDate = $e['month'];
            //             $index = array_search($formattedDate, $labels);
            //             if ($index !== false) {
            //                 $yieldData[$index] = round($e['energy_production'], 2);
            //             }
            //         }
            //     }
            // } else {
            //     $list_cluster = $this->ProjectModel->getClusterByProject($url_akses)->getResultArray();
            //     foreach ($list_cluster as $lc2) {
            //         $data2 = $this->energyYear($url_akses, $year, $lc2['id_cluster']);
            //         foreach ($data2 as $e) {
            //             $m_val = (int)$e['month'];
            //             $index = array_search($m_val, $labels);

            //             if ($index !== false && $yieldData[$index] !== null) {
            //                 $month = ($m_val < 10) ? '0' . $m_val : $m_val;
            //                 $month_konverter = date("$year-$month");

            //                 $cek_offset = energyOffsetMonth($month_konverter, $url_akses, $lc2['id_cluster']);

            //                 if ($cek_offset === false) {
            //                     $ex = round($e['last_ex'], 2) - round($e['first_ex'], 2);
            //                     $im = round($e['last_im'], 2) - round($e['first_im'], 2);
            //                     $real = ($ex - $im) * $e['fkm_utama'];
            //                 } else {
            //                     $real = $cek_offset['real'] * $e['fkm_utama'];
            //                 }
            //                 $yieldData[$index] += round($real, 2);
            //             }
            //         }
            //     }
            // }

            $list_cluster = $this->ProjectModel->getClusterByProject($url_akses)->getResultArray();
            foreach ($list_cluster as $lc2) {
                $energy = $this->energyYear($url_akses, $year, $lc2['id_cluster']);
                foreach ($energy as $e) {
                    $formattedDate = $e['month'];
                    $index = array_search($formattedDate, $labels);
                    if ($index !== false) {
                        $yieldData[$index] = round($e['energy_production'], 2);
                    }
                }
            }
            // =============================
            // ENERGY POTENTIAL
            // =============================
            foreach ($irradiance as $ct => $val) {
                $index = array_search((int)$ct, $labels);
                if ($index !== false && $potentialsData[$index] !== null) {
                    $ep = ($ma * $em * $val) / 1000;
                    $potentialsData[$index] = round($ep, 2);
                }
            }

            // =============================
            // ENERGY TARGET (COMPANY)
            // =============================
            foreach ($target as $t) {
                $m_target = (int)$t['month'];
                $index = array_search($m_target, $labels);
                if ($index !== false && $companyTargetData[$index] !== null) {
                    $companyTargetData[$index] = round($t['company_target'], 2);
                }
            }

            $monthNames = [
                1 => 'Jan',
                2 => 'Feb',
                3 => 'Mar',
                4 => 'Apr',
                5 => 'May',
                6 => 'Jun',
                7 => 'Jul',
                8 => 'Aug',
                9 => 'Sep',
                10 => 'Oct',
                11 => 'Nov',
                12 => 'Dec'
            ];
            $labelText = array_map(fn($m) => $monthNames[$m], $labels);

            // =============================
            // RESPONSE JSON
            // =============================
            return $this->response->setJSON([
                'labels'            => $labelText,
                'production_energy' => $companyTargetData, // Sesuai mapping awal Anda
                'energy_delivered'  => $yieldData,
                'energy_potential'  => $potentialsData,
                'energy_target'     => $companyTargetData,
            ]);
        }
        return $this->response->setJSON([]);
    }


    public function getdatachartEnergyTrackerdetail($filter_by, $filter_value, $url_akses, $id_cluster = 'all')
    {
        if ($url_akses === self::VOLEX_URL) {
            return $this->volexChart($id_cluster, function ($sourceUrl, $sourceCluster) use ($filter_by, $filter_value) {
                return $this->getdatachartEnergyTrackerdetailForSite($filter_by, $filter_value, $sourceUrl);
            });
        }

        return $this->getdatachartEnergyTrackerdetailForSite($filter_by, $filter_value, $url_akses);
    }

    private function getdatachartEnergyTrackerdetailForSite($filter_by, $filter_value, $url_akses)
    {
        // if ($filter_by === 'daily') {

        //     $date = $filter_value;

        //     $irradiance = $this->EnergyModel
        //         ->cuacaToday5Minute($url_akses, $date);

        //     $list_cluster = $this->ProjectModel
        //         ->getClusterByProject($url_akses)
        //         ->getResultArray();

        //     $labels = [];
        //     $energyDelivered = [];
        //     $energyPotential = [];

        //     // ================================
        //     // LOOP PER CLUSTER
        //     // ================================
        //     foreach ($list_cluster as $lc) {

        //         $data5min = $this->EnergyModel
        //             ->realEnergyByDailyRealtime5Minute(
        //                 $url_akses,
        //                 $date,
        //                 $lc['id_cluster']
        //             );

        //         $prev = null;

        //         foreach ($data5min as $row) {

        //             if (!$prev) {
        //                 $prev = $row;
        //                 continue;
        //             }

        //             $ex = $row['ex'] - $prev['ex'];
        //             $im = $row['im'] - $prev['im'];

        //             $real = ($ex - $im) * $row['fkm_utama'];

        //             // pakai waktu sebelumnya
        //             $timeLabel = substr($prev['time'], 0, 5);

        //             if (!isset($energyDelivered[$timeLabel])) {
        //                 $energyDelivered[$timeLabel] = 0;
        //             }

        //             $energyDelivered[$timeLabel] += $real;

        //             $prev = $row;
        //         }
        //     }

        //     // ================================
        //     // HITUNG POTENTIAL PER 5 MENIT
        //     // ================================
        //     foreach ($irradiance as $data) {

        //         // sinkron dengan delivered (start interval)
        //         $time = date('H:i', strtotime($data->date . ' -5 minutes'));

        //         foreach ($list_cluster as $lc) {

        //             $ep = (
        //                 (float)$lc['modul_area']
        //                 * (float)$lc['efesiensi_modul']
        //                 * (float)$data->solar
        //             ) / 1000;

        //             if (!isset($energyPotential[$time])) {
        //                 $energyPotential[$time] = 0;
        //             }

        //             $energyPotential[$time] += $ep * 0.083;
        //         }
        //     }


        //     ksort($energyDelivered);
        //     ksort($energyPotential);

        //     return $this->response->setJSON([
        //         'labels' => array_keys($energyDelivered),
        //         'energy_delivered' => array_values($energyDelivered),
        //         'energy_potential' => array_values($energyPotential),
        //     ]);
        // }

        if ($filter_by === 'daily') {

            $date = $filter_value;
            $year = date('Y', strtotime($date));

            $irradiance = $this->EnergyModel
                ->cuacaToday5Minute($url_akses, $date);

            $list_cluster = $this->ProjectModel
                ->getClusterByProject($url_akses)
                ->getResultArray();

            // 🔥 ambil efisiensi dari tabel (sekali saja)
            $moduleEfficiencyFromTable = $this->ProjectModel
                ->getModuleEfficiencyByProjectYear($url_akses, $year);

            $labels = [];
            $energyDelivered = [];
            $energyPotential = [];

            // ================================
            // LOOP PER CLUSTER (DELIVERED)
            // ================================
            foreach ($list_cluster as $lc) {

                $data5min = $this->EnergyModel
                    ->realEnergyByDailyRealtime5Minute(
                        $url_akses,
                        $date,
                        $lc['id_cluster']
                    );

                $prev = null;

                foreach ($data5min as $row) {

                    if (!$prev) {
                        $prev = $row;
                        continue;
                    }

                    $ex = $row['ex'] - $prev['ex'];
                    $im = $row['im'] - $prev['im'];

                    $real = ($ex - $im) * $row['fkm_utama'];

                    // if ($url_akses === 'plnHambapraing') {

                    //     if (
                    //         (float)$prev['ex'] === 0.0 &&
                    //         (float)$prev['im'] === 0.0
                    //     ) {
                    //         $real = 0;
                    //     }
                    // }

                    $timeLabel = substr($prev['time'], 0, 5);

                    if (!isset($energyDelivered[$timeLabel])) {
                        $energyDelivered[$timeLabel] = 0;
                    }

                    $energyDelivered[$timeLabel] += $real;

                    $prev = $row;
                }
            }

            // ================================
            // HITUNG POTENTIAL PER 5 MENIT
            // ================================
            foreach ($irradiance as $data) {

                $time = date('H:i', strtotime($data->date . ' -5 minutes'));

                foreach ($list_cluster as $lc) {

                    // 🔥 fallback efisiensi
                    $moduleEfficiency = is_numeric($moduleEfficiencyFromTable)
                        ? (float)$moduleEfficiencyFromTable
                        : (float)($lc['efesiensi_modul'] ?? 0);

                    $ep = (
                        (float)$lc['modul_area']
                        * $moduleEfficiency
                        * (float)$data->solar
                    ) / 1000;

                    if (!isset($energyPotential[$time])) {
                        $energyPotential[$time] = 0;
                    }

                    $energyPotential[$time] += $ep * 0.083; // 5 menit = 1/12 jam
                }
            }

            ksort($energyDelivered);
            ksort($energyPotential);

            return $this->response->setJSON([
                'labels' => array_keys($energyDelivered),
                'energy_delivered' => array_values($energyDelivered),
                'energy_potential' => array_values($energyPotential),
            ]);
        }
    }

    // private function getPlantHealthScoreByFilter(string $url_akses, string $filter_by, ?string $filter_value): array
    // {
    //     $filter_value = $filter_value ?: date('Y-m-d');

    //     if ($filter_by === 'daily') {
    //         // daily tidak punya perhitungan harian di PowerPlantHealthByFilters
    //         // jadi pakai bulan dari tanggal yang dipilih
    //         $selectedMonth = date('Y-m', strtotime($filter_value));

    //         $datafilter = [
    //             'id_project'  => null,
    //             'start_month' => $selectedMonth,
    //             'end_month'   => $selectedMonth,
    //         ];
    //     } elseif ($filter_by === 'monthly') {
    //         $selectedMonth = date('Y-m', strtotime($filter_value));

    //         $datafilter = [
    //             'id_project'  => null,
    //             'start_month' => $selectedMonth,
    //             'end_month'   => $selectedMonth,
    //         ];
    //     } else { // yearly
    //         $selectedYear = date('Y', strtotime($filter_value));

    //         $datafilter = [
    //             'id_project'  => null,
    //             'start_month' => $selectedYear . '-01',
    //             'end_month'   => $selectedYear . '-12',
    //         ];
    //     }

    //     // $raw = $this->PowerPlantHealthByFilters($datafilter, $url_akses);

    //     $raw = $this->PowerPlantHealthcalculatedata($datafilter, $url_akses);

    //     if (!is_array($raw) || empty($raw['data'][0])) {
    //         return [
    //             'initial'      => '-',
    //             'nama_project' => '-',
    //             'pv_system'    => '-',
    //             'url_akses'    => $url_akses,
    //             'plant_health' => 0,
    //             'ea_avg'       => 0,
    //             'pr_avg'       => 0,
    //             'target_avg'   => 0,
    //             'eaf_avg'      => 0,
    //         ];
    //     }

    //     $row = $raw['data'][0];

    //     $avgNonNull = function (array $arr): float {
    //         $sum = 0.0;
    //         $n   = 0;

    //         foreach ($arr as $v) {
    //             if ($v === null || $v === '') {
    //                 continue;
    //             }

    //             $sum += (float) $v;
    //             $n++;
    //         }

    //         return ($n > 0) ? ($sum / $n) : 0.0;
    //     };

    //     $catEA = function (float $ea): float {
    //         if ($ea > 100) return 1.0;
    //         if ($ea >= 95 && $ea <= 100) return 0.8;
    //         if ($ea >= 90 && $ea < 95) return 0.6;
    //         if ($ea >= 85 && $ea < 90) return 0.4;
    //         return 0.2;
    //     };

    //     $catPR = function (float $prPctOfTarget): float {
    //         if ($prPctOfTarget > 100) return 1.0;
    //         if ($prPctOfTarget >= 95 && $prPctOfTarget <= 100) return 0.8;
    //         if ($prPctOfTarget >= 90 && $prPctOfTarget < 95) return 0.6;
    //         if ($prPctOfTarget >= 85 && $prPctOfTarget < 90) return 0.4;
    //         return 0.2;
    //     };

    //     $catEAF = function (float $eaf): float {
    //         if ($eaf == 100.0) return 1.0;
    //         if ($eaf >= 97 && $eaf < 100) return 0.8;
    //         if ($eaf >= 94 && $eaf < 97) return 0.6;
    //         if ($eaf >= 90 && $eaf < 94) return 0.4;
    //         return 0.2;
    //     };

    //     $W_EA  = 50;
    //     $W_PR  = 30;
    //     $W_EAF = 20;

    //     $ea        = $avgNonNull($row['energy_achievement'] ?? []);
    //     $prAvg     = $avgNonNull($row['performance_ratio'] ?? []);
    //     $targetAvg = $avgNonNull($row['target_pr'] ?? []);
    //     $eaf       = $avgNonNull($row['eaf'] ?? []);

    //     $resEA = $W_EA * $catEA($ea);

    //     if ($targetAvg > 0) {
    //         $prPctOfTarget = ($prAvg / $targetAvg) * 100;
    //         $resPR = $W_PR * $catPR($prPctOfTarget);
    //     } else {
    //         $resPR = 0;
    //     }

    //     $resEAF = $W_EAF * $catEAF($eaf);
    //     $score  = round($resEA + $resPR + $resEAF, 2);

    //     return [
    //         'initial'      => $row['initial'] ?? '-',
    //         'nama_project' => $row['nama_project'] ?? '-',
    //         'pv_system'    => $row['pv_system'] ?? '-',
    //         'url_akses'    => $row['url_akses'] ?? $url_akses,
    //         'plant_health' => $score,
    //         'ea_avg'       => round($ea, 2),
    //         'pr_avg'       => round($prAvg, 2),
    //         'target_avg'   => round($targetAvg, 2),
    //         'eaf_avg'      => round($eaf, 2),
    //     ];
    // }


    private function getPlantHealthScoreByFilter(string $url_akses, string $filter_by, ?string $filter_value, bool $volex = false): array
    {
        $filter_value = $filter_value ?: date('Y-m-d');

        // =============================
        // FILTER
        // =============================
        if ($volex && $filter_by === 'fiscal_year' && preg_match('/^\d{4}-\d{2}\|\d{4}-\d{2}$/', $filter_value)) {
            [$startMonth, $endMonth] = explode('|', $filter_value);
            $datafilter = ['start_month' => $startMonth, 'end_month' => $endMonth];
        } elseif ($filter_by === 'daily') {

            $selectedMonth = date('Y-m', strtotime($filter_value));

            $datafilter = [
                'start_month' => $selectedMonth,
                'end_month'   => $selectedMonth,
            ];
        } elseif ($filter_by === 'monthly') {

            $selectedMonth = date('Y-m', strtotime($filter_value));

            $datafilter = [
                'start_month' => $selectedMonth,
                'end_month'   => $selectedMonth,
            ];
        } else {

            $selectedYear = $volex && preg_match('/^\d{4}$/', $filter_value)
                ? $filter_value
                : date('Y', strtotime($filter_value));

            $datafilter = [
                'start_month' => $selectedYear . '-01',
                'end_month'   => $selectedYear . '-12',
            ];
        }

        // =====================================================
        // PAKAI SOURCE YANG SAMA DENGAN plantHealth()
        // =====================================================
        $raw = $this->calculatePlantHealthData(
            $datafilter,
            $url_akses,
            $volex ? self::VOLEX_URL : null
        );

        if (!is_array($raw) || empty($raw['data'][0])) {
            return [
                'initial'            => '-',
                'nama_project'       => '-',
                'pv_system'          => '-',
                'url_akses'          => $url_akses,
                'energy_achievement' => 0,
                'pr'                 => 0,
                'target_pr'          => 0,
                'eaf'                => 0,
                'score_ea'           => 0,
                'score_pr'           => 0,
                'score_eaf'          => 0,
                'plant_health'       => 0,
            ];
        }

        $row = $raw['data'][0];
        $score = $this->scorePlantHealth($row, $url_akses);
        if ($volex) {
            $score['total_energy_delivered'] = $row['total_energy_delivered'];
            $score['total_pln_target'] = $row['total_pln_target'];
        }
        return $score;
    }

    private function scorePlantHealth(array $row, string $url_akses): array
    {

        // =============================
        // CATEGORY EA
        // =============================
        $catEA = function (float $ea): float {
            if ($ea > 100) return 1.0;
            if ($ea >= 95 && $ea <= 100) return 0.8;
            if ($ea >= 90 && $ea < 95) return 0.6;
            if ($ea >= 85 && $ea < 90) return 0.4;

            return 0.2;
        };

        // =============================
        // CATEGORY PR
        // =============================
        $catPR = function (float $prPctOfTarget): float {
            if ($prPctOfTarget > 100) return 1.0;
            if ($prPctOfTarget >= 95 && $prPctOfTarget <= 100) return 0.8;
            if ($prPctOfTarget >= 90 && $prPctOfTarget < 95) return 0.6;
            if ($prPctOfTarget >= 85 && $prPctOfTarget < 90) return 0.4;

            return 0.2;
        };

        // =============================
        // CATEGORY EAF
        // =============================
        $catEAF = function (float $eaf): float {
            if ($eaf == 100.0) return 1.0;
            if ($eaf >= 97 && $eaf < 100) return 0.8;
            if ($eaf >= 94 && $eaf < 97) return 0.6;
            if ($eaf >= 90 && $eaf < 94) return 0.4;

            return 0.2;
        };

        // =============================
        // BOBOT
        // =============================
        $W_EA  = 50;
        $W_PR  = 30;
        $W_EAF = 20;

        // =====================================================
        // LANGSUNG AMBIL NILAI DARI PowerPlantHealthcalculatedata
        // JANGAN DI-AVERAGE LAGI
        // =====================================================
        $ea        = (float) ($row['energy_achievement'] ?? 0);
        $prAvg     = (float) ($row['performance_ratio'] ?? 0);
        $targetAvg = (float) ($row['target_pr'] ?? 0);
        $eaf       = (float) ($row['eaf'] ?? 0);

        // =============================
        // SCORE EA
        // =============================
        $resEA = $W_EA * $catEA($ea);

        // =============================
        // SCORE PR
        // =============================
        $prPctOfTarget = null;

        if ($targetAvg > 0) {
            $prPctOfTarget = ($prAvg / $targetAvg) * 100;
            $resPR = $W_PR * $catPR($prPctOfTarget);
        } else {
            $resPR = 0;
        }

        // =============================
        // SCORE EAF
        // =============================
        $resEAF = $W_EAF * $catEAF($eaf);

        // =============================
        // FINAL SCORE
        // =============================
        $score = round(
            $resEA + $resPR + $resEAF,
            2
        );

        return [
            'initial' => $row['initial'] ?? '-',

            'nama_project' =>
            $row['nama_project'] ?? '-',

            'pv_system' =>
            $row['pv_system'] ?? '-',

            'url_akses' =>
            $row['url_akses'] ?? $url_akses,

            'energy_achievement' =>
            round($ea, 2),

            'pr' =>
            round($prAvg, 2),

            'target_pr' =>
            round($targetAvg, 2),

            'pr_percent_of_target' =>
            $prPctOfTarget !== null
                ? round($prPctOfTarget, 2)
                : null,

            'eaf' =>
            round($eaf, 2),

            'score_ea' =>
            round($resEA, 2),

            'score_pr' =>
            round($resPR, 2),

            'score_eaf' =>
            round($resEAF, 2),

            'plant_health' =>
            $score,
        ];
    }

    public function PowerPlantHealthcalculatedata(array $filters, string $url_akses = 'plnWairbleler'): array
    {
        return $this->calculatePlantHealthData($filters, $url_akses);
    }

    private function calculatePlantHealthData(array $filters, string $url_akses, ?string $targetUrl = null): array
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
            1 => 'Jan',
            2 => 'Feb',
            3 => 'Mar',
            4 => 'Apr',
            5 => 'May',
            6 => 'Jun',
            7 => 'Jul',
            8 => 'Aug',
            9 => 'Sep',
            10 => 'Oct',
            11 => 'Nov',
            12 => 'Dec'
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
            $calcOneYear = function (int $y) use ($url, $project, $ma, $pv_system, $category, $targetUrl) {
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

                $prRef = $this->EnergyModel->getTargetPrYear($targetUrl ?? $url, $y);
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
                $target = $this->EnergyModel->targetYear($targetUrl ?? $url, $y);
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
                $targetRows = $this->EnergyModel->targetMonth($targetUrl ?? $url, $month);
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
            1 => 'Jan',
            2 => 'Feb',
            3 => 'Mar',
            4 => 'Apr',
            5 => 'May',
            6 => 'Jun',
            7 => 'Jul',
            8 => 'Aug',
            9 => 'Sep',
            10 => 'Oct',
            11 => 'Nov',
            12 => 'Dec'
        ];

        foreach ($projects as $project) {
            if (!$project) continue;

            $nama_project = $project['nama_project'] ?? '-';
            $pv_system    = $project['pv_system'] ?? '-';
            $category     = $project['category'];
            $url          = $project['url_akses'];
            $initial      = $project['initial'] ?? $nama_project ?? $url;

            $em = (float) ($project['efesiensi_modul'] ?? 0);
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

                    $yr = (int) substr($monthStr, 0, 4);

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
                        $day = (int) date('d', strtotime($e['created']));
                        if ($day >= 1 && $day <= $limitDay) {
                            $sumYield += (float) ($e['energy_production'] ?? 0);
                        }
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
            $calcOneYear = function (int $y) use ($url, $em, $ma, $calcEaMtdDaily, $pv_system, $category) {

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
                    'energy_achievement_total' => $this->calculatePlantHealthEaRange(
                        $url,
                        $startMonthStr,
                        $endMonthStr
                    ),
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

    private function getRealtimeEnergyOneDay(string $url, string $date): float
    {
        $clusters = $this->ProjectModel->getClusterByProject($url)->getResultArray();
        $sumRealtime = 0.0;

        foreach ($clusters as $cluster) {
            $id_cluster = $cluster['id_cluster'] ?? null;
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
                    // $ex  = round((float) ($row['last_ex'] ?? 0), 2) - round((float) ($row['first_ex'] ?? 0), 2);
                    // $im  = round((float) ($row['last_im'] ?? 0), 2) - round((float) ($row['first_im'] ?? 0), 2);
                    // $fkm = (float) ($row['fkm_utama'] ?? 1);

                    // $sumRealtime += (($ex - $im) * $fkm);

                    // TEMPORARY FIX HBP - 24 NOVEMBER 2026

                    if (
                        $url === 'plnHambapraing' &&
                        $date === '2026-11-24' &&
                        (int)$id_cluster === 11 &&
                        (float)$row['first_ex'] === 0.0 &&
                        (float)$row['first_im'] === 0.0
                    ) {
                        $row['first_ex'] = 496.89;
                        $row['first_im'] = 2.321;
                    }
                    // ==========================================
                    // END TEMPORARY FIX
                    // ==========================================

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





    // range function 
    public function potentialsRangeMonthly($url, $start_month, $end_month)
    {
        $startDate = $start_month . '-01';
        $endDate   = date('Y-m-t', strtotime($end_month . '-01'));

        $irradiance = $this->EnergyModel->cuacaRangeoverview($url, $startDate, $endDate)->getResultArray();
        $total_perjam = getEnergy($irradiance);

        $sumByMonthIrradiance = [];
        $start_date = '2025-07-25';

        foreach ($total_perjam as $item => $value) {
            $monthKey = date('Y-m', strtotime($item));

            if ($item < $start_date) {
                $value = ($value * 0.32) + $value;
            }

            $val = floatval($value);

            if (!isset($sumByMonthIrradiance[$monthKey])) {
                $sumByMonthIrradiance[$monthKey] = 0;
            }

            $sumByMonthIrradiance[$monthKey] += $val;
        }

        return $sumByMonthIrradiance;
    }


    public function getAccumulativeAchievementRange($url, $start_month, $end_month, $volexCluster = null)
    {
        $volexCluster = $url === self::VOLEX_URL && in_array((string) $volexCluster, ['14', '15'], true) ? $volexCluster : null;
        $targetRows = $this->TargetModel->getTotalTargetRange($volexCluster === null ? $url : self::VOLEX_URL, $start_month, $end_month)->getResultArray();

        $list_cluster = $this->ProjectModel->getClusterByProject($url)->getResultArray();

        $total_e = 0;

        foreach ($list_cluster as $cluster) {
            if ($volexCluster !== null && (string) $cluster['id_cluster'] !== (string) $volexCluster) {
                continue;
            }
            $energy = $volexCluster === null
                ? $this->EnergyModel->realEnergyRealtimeRangeMonth($url, $start_month, $end_month, $cluster['id_cluster'])
                : $this->volexMonthlyEnergy($url, $start_month, $end_month, $volexCluster);

            foreach ($energy as $e) {
                // $yearMonth = $e['year'] . '-' . str_pad($e['month'], 2, '0', STR_PAD_LEFT);

                // $cek_offset = energyOffsetMonth($yearMonth, $url, $cluster['id_cluster']);

                // if ($cek_offset === false) {
                //     $ex = round($e['last_ex'], 2) - round($e['first_ex'], 2);
                //     $im = round($e['last_im'], 2) - round($e['first_im'], 2);
                //     $real = ($ex - $im) * (float)$e['fkm_utama'];
                // } else {
                //     $real = $cek_offset['real'] * (float)$e['fkm_utama'];
                // }

                // $total_e += round($real, 2);
                $total_e += (float) ($e['energy_production'] ?? 0);
            }
        }

        $pln_target_num = 0;
        $company_target_num = 0;

        foreach ($targetRows as $t) {
            $pln_target_num += (float) ($t['pln_target'] ?? 0);
            $company_target_num += (float) ($t['company_target'] ?? 0);
        }

        $achievement_percent = $company_target_num > 0
            ? round(($total_e / $company_target_num) * 100, 1)
            : 0;

        $remaining_percent = max(0, round(100 - $achievement_percent, 1));

        $company_percent = $company_target_num > 0
            ? round(($total_e / $company_target_num) * 100, 1)
            : 0;

        $pln_percent = $pln_target_num > 0
            ? round(($total_e / $pln_target_num) * 100, 1)
            : 0;

        $company_percent = min($company_percent, 100);
        $pln_percent     = min($pln_percent, 100);

        return [
            'accumulative_total_e'             => rupiah2($total_e),
            'accumulative_company_target'      => rupiah2($company_target_num),
            'accumulative_pln_target'          => rupiah2($pln_target_num),
            'accumulative_achievement_percent' => $achievement_percent,
            'accumulative_remaining_percent'   => $remaining_percent,
            'accumulative_pln_percent'         => $pln_percent,
            'accumulative_company_percent'     => $company_percent,
        ];
    }

    // range mode
    public function getdatachartEnergyTrackerRange($start_month, $end_month, $url_akses, $id_cluster = 'all')
    {
        if ($url_akses === self::VOLEX_URL) {
            return $this->volexChart($id_cluster, function ($sourceUrl, $sourceCluster) use ($start_month, $end_month) {
                return $this->getdatachartEnergyTrackerRangeForSite($start_month, $end_month, $sourceUrl, $sourceCluster, true);
            }, ['production_energy', 'energy_target']);
        }

        return $this->getdatachartEnergyTrackerRangeForSite($start_month, $end_month, $url_akses, $id_cluster);
    }

    private function getdatachartEnergyTrackerRangeForSite($start_month, $end_month, $url_akses, $id_cluster = 'all', bool $volex = false)
    {
        $project = $this->ProjectModel->getProjectByUrl($url_akses);

        if (!$project) {
            return $this->response->setJSON([
                'labels'            => [],
                'year_labels'       => [],
                'production_energy' => [],
                'energy_delivered'  => [],
                'energy_potential'  => [],
                'energy_target'     => [],
            ]);
        }

        $yearem = (int) substr($end_month, 0, 4);

        $moduleEfficiencyFromTable = $this->ProjectModel->getModuleEfficiencyByProjectYear($url_akses, $yearem);

        $em = is_numeric($moduleEfficiencyFromTable)
            ? (float)$moduleEfficiencyFromTable
            : (float)$project['efesiensi_modul'];

        $ma = (float)$project['modul_area'];

        // pakai logic yang sama seperti yearly
        $irradiance = $this->potentialsRangeMonthly($url_akses, $start_month, $end_month);

        $target = $this->TargetModel->getTotalTargetRange($volex ? self::VOLEX_URL : $url_akses, $start_month, $end_month)->getResultArray();

        $start = new \DateTime($start_month . '-01');
        $end   = new \DateTime($end_month . '-01');
        $end->modify('first day of next month');

        $period = new \DatePeriod($start, new \DateInterval('P1M'), $end);

        $monthNames = [
            1 => 'Jan',
            2 => 'Feb',
            3 => 'Mar',
            4 => 'Apr',
            5 => 'May',
            6 => 'Jun',
            7 => 'Jul',
            8 => 'Aug',
            9 => 'Sep',
            10 => 'Oct',
            11 => 'Nov',
            12 => 'Dec'
        ];

        $labels            = [];
        $yearLabels        = [];
        $monthKeys         = [];
        $yieldData         = [];
        $potentialsData    = [];
        $companyTargetData = [];

        $tmpYear  = null;
        $tmpStart = 0;
        $i        = 0;

        foreach ($period as $dt) {
            $m  = (int)$dt->format('n');
            $y  = $dt->format('Y');
            $ym = $dt->format('Y-m');

            $labels[] = $monthNames[$m];
            $monthKeys[] = $ym;

            $yieldData[]         = 0;
            $potentialsData[]    = 0;
            $companyTargetData[] = 0;

            if ($tmpYear === null) {
                $tmpYear = $y;
                $tmpStart = $i;
            } elseif ($tmpYear !== $y) {
                $yearLabels[] = [
                    'year'       => $tmpYear,
                    'startIndex' => $tmpStart,
                    'endIndex'   => $i - 1,
                ];
                $tmpYear = $y;
                $tmpStart = $i;
            }

            $i++;
        }

        if ($tmpYear !== null) {
            $yearLabels[] = [
                'year'       => $tmpYear,
                'startIndex' => $tmpStart,
                'endIndex'   => $i - 1,
            ];
        }

        // =============================
        // ENERGY DELIVERED
        // =============================
        $list_cluster = [];

        if ($id_cluster === 'all') {
            $list_cluster = $this->ProjectModel->getClusterByProject($url_akses)->getResultArray();
        } else {
            $list_cluster[] = ['id_cluster' => $id_cluster];
        }

        foreach ($list_cluster as $cluster) {
            $energyRows = $volex
                ? $this->volexMonthlyEnergy($url_akses, $start_month, $end_month, $cluster['id_cluster'])
                : $this->EnergyModel->realEnergyRealtimeRangeMonth($url_akses, $start_month, $end_month, $cluster['id_cluster']);

            foreach ($energyRows as $e) {
                $ym = $e['year'] . '-' . str_pad($e['month'], 2, '0', STR_PAD_LEFT);
                $index = array_search($ym, $monthKeys, true);

                if ($index !== false) {
                    // $cek_offset = energyOffsetMonth($ym, $url_akses, $cluster['id_cluster']);

                    // if ($cek_offset === false) {
                    //     $ex = round((float)$e['last_ex'], 2) - round((float)$e['first_ex'], 2);
                    //     $im = round((float)$e['last_im'], 2) - round((float)$e['first_im'], 2);
                    //     $real = ($ex - $im) * (float)$e['fkm_utama'];
                    // } else {
                    //     $real = (float)$cek_offset['real'] * (float)$e['fkm_utama'];
                    // }
                    $yieldData[$index] += (float) ($e['energy_production'] ?? 0);

                    // $yieldData[$index] += round($real, 2);
                }
            }
        }

        // =============================
        // ENERGY POTENTIAL
        // samakan dengan yearly:
        // ep = (ma * em * val) / 1000
        // overwrite, bukan +=
        // =============================
        foreach ($irradiance as $ct => $val) {
            $index = array_search($ct, $monthKeys, true);

            if ($index !== false && $potentialsData[$index] !== null) {
                $ep = ($ma * $em * (float)$val) / 1000;
                $potentialsData[$index] = round($ep, 2);
            }
        }

        // =============================
        // TARGET COMPANY
        // production_energy harus isi target
        // =============================
        foreach ($target as $t) {
            $monthKey = $t['month_key'];
            $index = array_search($monthKey, $monthKeys, true);

            if ($index !== false && $companyTargetData[$index] !== null) {
                $companyTargetData[$index] = round((float)$t['company_target'], 2);
            }
        }

        // return $this->response->setJSON([
        //     'labels'            => $labels,
        //     'year_labels'       => $yearLabels,
        //     'production_energy' => $companyTargetData,
        //     'energy_delivered'  => $yieldData,
        //     'energy_potential'  => $potentialsData,
        //     'energy_target'     => $companyTargetData,
        // ]);

        return $this->response->setJSON([
            'labels'            => $labels,
            'year_labels'       => $yearLabels,
            'production_energy' => $this->nullifyZero($companyTargetData),
            'energy_delivered'  => $this->nullifyZero($yieldData),
            'energy_potential'  => $this->nullifyZero($potentialsData),
            'energy_target'     => $this->nullifyZero($companyTargetData),
        ]);
    }



    public function getdatachartSystemPerformanceInsightRange($start_month, $end_month, $url_akses, $id_cluster = 'all')
    {
        if ($url_akses === self::VOLEX_URL) {
            return $this->volexChart($id_cluster, function ($sourceUrl, $sourceCluster) use ($start_month, $end_month) {
                return $this->getdatachartSystemPerformanceInsightRangeForSite($start_month, $end_month, $sourceUrl, $sourceCluster, true);
            }, ['target_pr'], true);
        }

        return $this->getdatachartSystemPerformanceInsightRangeForSite($start_month, $end_month, $url_akses, $id_cluster);
    }

    private function getdatachartSystemPerformanceInsightRangeForSite($start_month, $end_month, $url_akses, $id_cluster = 'all', bool $volex = false)
    {
        $project = $this->ProjectModel->getProjectByUrl($url_akses);

        if (!$project) {
            return $this->response->setJSON([
                'labels'     => [],
                'year_labels' => [],
                'actual_pr'  => [],
                'target_pr'  => [],
            ]);
        }

        $codDate = $this->getProjectCodDate($url_akses);

        $start = new \DateTime($start_month . '-01');
        $end   = new \DateTime($end_month . '-01');
        $end->modify('first day of next month');

        $period = new \DatePeriod($start, new \DateInterval('P1M'), $end);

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

        $labels         = [];
        $yearLabels     = [];
        $monthKeys      = [];
        $yieldData      = [];
        $potentialsData = [];
        $prEnergyData   = [];
        $prPotentialData = [];

        $tmpYear  = null;
        $tmpStart = 0;
        $i        = 0;

        foreach ($period as $dt) {
            $m  = (int) $dt->format('n');
            $y  = $dt->format('Y');
            $ym = $dt->format('Y-m');

            $labels[]         = $monthNames[$m];
            $monthKeys[]      = $ym;
            $yieldData[]      = 0;
            $potentialsData[] = 0;
            $prEnergyData[]   = 0.0;
            $prPotentialData[] = 0.0;

            if ($tmpYear === null) {
                $tmpYear  = $y;
                $tmpStart = $i;
            } elseif ($tmpYear !== $y) {
                $yearLabels[] = [
                    'year'       => $tmpYear,
                    'startIndex' => $tmpStart,
                    'endIndex'   => $i - 1,
                ];
                $tmpYear  = $y;
                $tmpStart = $i;
            }

            $i++;
        }

        if ($tmpYear !== null) {
            $yearLabels[] = [
                'year'       => $tmpYear,
                'startIndex' => $tmpStart,
                'endIndex'   => $i - 1,
            ];
        }

        // ambil module efficiency
        // samakan dengan pola endpoint range Energy Tracker:
        // ambil dari tahun end_month
        $yearem = (int) substr($end_month, 0, 4);

        $moduleEfficiencyFromTable = $this->ProjectModel->getModuleEfficiencyByProjectYear($url_akses, $yearem);
        $em = is_numeric($moduleEfficiencyFromTable) ? (float) $moduleEfficiencyFromTable : (float) $project['efesiensi_modul'];

        $ma = (float) $project['modul_area'];

        // irradiance range bulanan
        // pakai model yang sama seperti Energy Tracker range
        $irradiance = $this->potentialsRangeMonthly($url_akses, $start_month, $end_month);

        // target PR tahunan
        // karena di yearly sekarang target PR flat dari getTargetPrYear($url_akses, $year)
        // maka untuk range kita ambil per bulan berdasarkan tahunnya masing-masing
        $targetPrByYear = [];

        foreach ($yearLabels as $yl) {
            $yr = (int) $yl['year'];

            $prRef = $this->EnergyModel->getTargetPrYear($volex ? self::VOLEX_URL : $url_akses, $yr);
            $targetPrByYear[$yr] = $prRef ? (float) $prRef['pr'] : 0;
        }

        // =============================
        // ENERGY DELIVERED
        // samakan pola dengan Energy Tracker range
        // =============================
        $list_cluster = [];

        if ($id_cluster === 'all') {
            $list_cluster = $this->ProjectModel->getClusterByProject($url_akses)->getResultArray();
        } else {
            $list_cluster[] = ['id_cluster' => $id_cluster];
        }

        foreach ($list_cluster as $cluster) {
            $energyRows = $volex
                ? $this->volexMonthlyEnergy($url_akses, $start_month, $end_month, $cluster['id_cluster'])
                : $this->EnergyModel->realEnergyRealtimeRangeMonth($url_akses, $start_month, $end_month, $cluster['id_cluster']);

            foreach ($energyRows as $e) {
                $ym = $e['year'] . '-' . str_pad($e['month'], 2, '0', STR_PAD_LEFT);
                $index = array_search($ym, $monthKeys, true);

                if ($index !== false) {
                    // $cek_offset = energyOffsetMonth($ym, $url_akses, $cluster['id_cluster']);

                    // if ($cek_offset === false) {
                    //     $ex   = round((float) $e['last_ex'], 2) - round((float) $e['first_ex'], 2);
                    //     $im   = round((float) $e['last_im'], 2) - round((float) $e['first_im'], 2);
                    //     $real = ($ex - $im) * (float) $e['fkm_utama'];
                    // } else {
                    //     $real = (float) $cek_offset['real'] * (float) $e['fkm_utama'];
                    // }

                    $energyProduction = (float) ($e['energy_production'] ?? 0);
                    $yieldData[$index] += $energyProduction;
                    $prEnergyData[$index] += $energyProduction;
                }
            }
        }

        // =============================
        // ENERGY POTENTIAL
        // samakan dengan Energy Tracker range
        // =============================
        foreach ($irradiance as $ct => $val) {
            $index = array_search($ct, $monthKeys, true);

            if ($index !== false) {
                $ep = ($ma * $em * (float) $val) / 1000;
                $potentialsData[$index] = round($ep, 2);
                $prPotentialData[$index] = $ep;
            }
        }

        // =============================
        // ACTUAL PR & TARGET PR
        // =============================
        $actualPR = [];
        $targetPR = [];

        foreach ($monthKeys as $i => $ym) {
            $year = (int) substr($ym, 0, 4);
            $total_pot = (float) ($potentialsData[$i] ?? 0);

            if ($total_pot > 0) {
                $percentage = ($yieldData[$i] / $total_pot) * 100;
                $actualPR[$i] = ($percentage > 150) ? 0 : round($percentage, 2);
            } else {
                $actualPR[$i] = $volex ? null : 0;
            }

            $targetPR[$i] = $this->isBeforeCodMonth($year, (int) substr($ym, 5, 2), $codDate)
                ? null
                : ($targetPrByYear[$year] ?? 0);
        }

        $actualPR = array_map(function ($v) {
            return ($v < 0) ? 0 : $v;
        }, $actualPR);

        $targetPR = array_map(function ($v) {
            return ($v < 0) ? 0 : $v;
        }, $targetPR);

        $responseData = [
            'labels'      => $labels,
            'year_labels' => $yearLabels,
            'actual_pr'   => $actualPR,
            'target_pr'   => $targetPR,
        ];
        if ($volex) {
            $responseData['pr_energy_raw'] = $prEnergyData;
            $responseData['pr_potential_raw'] = $prPotentialData;
        }

        return $this->response->setJSON($responseData);
    }


    public function getdatachartSystemAvailabilityTrackerRange($start_month, $end_month, $url_akses, $id_cluster = 'all')
    {
        if ($url_akses === self::VOLEX_URL) {
            return $this->volexChart($id_cluster, function ($sourceUrl, $sourceCluster) use ($start_month, $end_month) {
                return $this->getdatachartSystemAvailabilityTrackerRangeForSite($start_month, $end_month, $sourceUrl, $sourceCluster);
            }, ['eaf', 'efor']);
        }

        return $this->getdatachartSystemAvailabilityTrackerRangeForSite($start_month, $end_month, $url_akses, $id_cluster);
    }

    private function getdatachartSystemAvailabilityTrackerRangeForSite($start_month, $end_month, $url_akses, $id_cluster = 'all')
    {
        $project = $this->ProjectModel->getProjectByUrl($url_akses);
        if (!$project) {
            return $this->response->setJSON([
                'labels'      => [],
                'year_labels' => [],
                'eaf'         => [],
                'efor'        => [],
            ]);
        }
        $codDate = $this->getProjectCodDate($url_akses);

        $start = new \DateTime($start_month . '-01');
        $end   = new \DateTime($end_month . '-01');
        $end->modify('first day of next month');

        $period = new \DatePeriod($start, new \DateInterval('P1M'), $end);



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

        $labels      = [];
        $yearLabels  = [];
        $monthKeys   = [];
        $eaf         = [];
        $efor        = [];

        $tmpYear  = null;
        $tmpStart = 0;
        $i        = 0;

        foreach ($period as $dt) {
            $m  = (int) $dt->format('n');
            $y  = $dt->format('Y');
            $ym = $dt->format('Y-m');

            $labels[]    = $monthNames[$m];
            $monthKeys[] = $ym;

            if ($tmpYear === null) {
                $tmpYear  = $y;
                $tmpStart = $i;
            } elseif ($tmpYear !== $y) {
                $yearLabels[] = [
                    'year'       => $tmpYear,
                    'startIndex' => $tmpStart,
                    'endIndex'   => $i - 1,
                ];
                $tmpYear  = $y;
                $tmpStart = $i;
            }

            $i++;
        }

        if ($tmpYear !== null) {
            $yearLabels[] = [
                'year'       => $tmpYear,
                'startIndex' => $tmpStart,
                'endIndex'   => $i - 1,
            ];
        }

        foreach ($monthKeys as $ym) {
            [$year, $month] = array_map('intval', explode('-', $ym));
            if ($this->isBeforeCodMonth($year, $month, $codDate)) {
                $eaf[] = null;
                $efor[] = null;
                continue;
            }

            $foh = (float) ($this->EnergyModel->TripRangeCategory($url_akses, $ym, $ym, 'FOH')->total ?? 0);
            $moh = (float) ($this->EnergyModel->TripRangeCategory($url_akses, $ym, $ym, 'MOH')->total ?? 0);
            $poh = (float) ($this->EnergyModel->TripRangeCategory($url_akses, $ym, $ym, 'POH')->total ?? 0);

            $days = jumlah_hari($ym);
            $ph   = 12 * $days;

            $uh = $foh + $moh + $poh;
            $ah = max($ph - $uh, 0);

            $eaf[] = $ph > 0 ? round(($ah / $ph) * 100, 2) : 0;
            $efor[] = $ph > 0 ? round(($uh / $ph) * 100, 2) : 0;
        }

        return $this->response->setJSON([
            'labels'      => $labels,
            'year_labels' => $yearLabels,
            'eaf'         => $eaf,
            'efor'        => $efor,
        ]);
    }



    public function getdatachartSystemPeriodHoursTrackerRange($start_month, $end_month, $url_akses, $id_cluster = 'all')
    {
        if ($url_akses === self::VOLEX_URL) {
            $response = $this->getdatachartSystemPeriodHoursTrackerRangeForSite($start_month, $end_month, $url_akses, $id_cluster);
            return $this->volexPlantPeriodHours($response, $start_month . '-01', false, $id_cluster);
        }

        return $this->getdatachartSystemPeriodHoursTrackerRangeForSite($start_month, $end_month, $url_akses, $id_cluster);
    }

    private function volexPlantPeriodHours($response, string $start, bool $daily, $cluster)
    {
        $data = json_decode($response->getBody(), true);
        $count = count($data['labels'] ?? []);
        if ($count === 0) {
            return $response;
        }

        $first = new \DateTimeImmutable($start);
        $end = $first->modify('+' . $count . ($daily ? ' days' : ' months'));
        $query = $this->db->table('tb_trip')
            ->select('date, type, start_hours, end_hours')
            ->where('url_akses', self::VOLEX_URL)
            ->where('date >=', $first->format('Y-m-d'))
            ->where('date <', $end->format('Y-m-d'))
            ->where('category !=', 'PPA')
            ->whereIn('type', ['FOH', 'MOH', 'POH', 'RSH']);
        if (in_array((string) $cluster, ['14', '15'], true)) {
            $query->whereIn('id_cluster', [0, (int) $cluster]);
        }
        $tripsByDate = [];
        foreach ($query->get()->getResultArray() as $trip) {
            $tripsByDate[$trip['date']][] = $trip;
        }

        $cod = $this->getProjectCodDate(self::VOLEX_URL);
        $today = date('Y-m-d');
        for ($index = 0; $index < $count; $index++) {
            if (($data['SH'][$index] ?? null) === null) {
                continue;
            }
            $periodStart = $first->modify('+' . $index . ($daily ? ' days' : ' months'));
            $periodEnd = $periodStart->modify($daily ? '+1 day' : '+1 month');
            $hours = ['SH' => 0.0, 'RSH' => 0.0, 'UAH' => 0.0];
            $periodHours = 0;
            for ($day = $periodStart; $day < $periodEnd; $day = $day->modify('+1 day')) {
                $date = $day->format('Y-m-d');
                if ($date > $today || ($cod !== null && $date < $cod)) {
                    continue;
                }
                $periodHours += 12;
                $events = [];
                $boundaries = [21600, 64800];
                foreach ($tripsByDate[$date] ?? [] as $trip) {
                    $startTime = explode(':', $trip['start_hours']);
                    $endTime = explode(':', $trip['end_hours']);
                    $from = (int) ($startTime[0] ?? 0) * 3600 + (int) ($startTime[1] ?? 0) * 60 + (int) ($startTime[2] ?? 0);
                    $to = (int) ($endTime[0] ?? 0) * 3600 + (int) ($endTime[1] ?? 0) * 60 + (int) ($endTime[2] ?? 0);
                    if ($to < $from) {
                        $to += 86400;
                    }
                    $from = max(21600, $from);
                    $to = min(64800, $to);
                    if ($to <= $from) {
                        continue;
                    }
                    $events[] = [$from, $to, $trip['type'] === 'RSH' ? 'RSH' : 'UAH'];
                    $boundaries[] = $from;
                    $boundaries[] = $to;
                }
                $boundaries = array_values(array_unique($boundaries));
                sort($boundaries, SORT_NUMERIC);
                for ($slot = 0; $slot < count($boundaries) - 1; $slot++) {
                    $kind = 'SH';
                    foreach ($events as [$from, $to, $eventKind]) {
                        if ($from <= $boundaries[$slot] && $to >= $boundaries[$slot + 1]) {
                            $kind = $eventKind;
                            if ($kind === 'UAH') {
                                break;
                            }
                        }
                    }
                    $hours[$kind] += ($boundaries[$slot + 1] - $boundaries[$slot]) / 3600;
                }
            }
            foreach ($hours as $name => $value) {
                $data[$name][$index] = $periodHours > 0 ? round($value, 2) : null;
                $data[$name . '_percent'][$index] = $periodHours > 0 ? round($value / $periodHours * 100, 2) : null;
            }
        }
        return $this->response->setJSON($data);
    }

    private function getdatachartSystemPeriodHoursTrackerRangeForSite($start_month, $end_month, $url_akses, $id_cluster = 'all')
    {
        $project = $this->ProjectModel->getProjectByUrl($url_akses);
        if (!$project) {
            return $this->response->setJSON([
                'labels'      => [],
                'year_labels' => [],
                'SH'          => [],
                'RSH'         => [],
                'UAH'         => [],
                'SH_percent'  => [],
                'RSH_percent' => [],
                'UAH_percent' => [],
            ]);
        }

        $codDate = $this->getProjectCodDate($url_akses);

        $start = new \DateTime($start_month . '-01');
        $end   = new \DateTime($end_month . '-01');
        $end->modify('first day of next month');

        $period = new \DatePeriod($start, new \DateInterval('P1M'), $end);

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

        $labels          = [];
        $yearLabels      = [];
        $monthKeys       = [];
        $shData          = [];
        $rshData         = [];
        $uhData          = [];
        $shPercentData   = [];
        $rshPercentData  = [];
        $uhPercentData   = [];

        $tmpYear  = null;
        $tmpStart = 0;
        $i        = 0;

        foreach ($period as $dt) {
            $m  = (int) $dt->format('n');
            $y  = $dt->format('Y');
            $ym = $dt->format('Y-m');

            $labels[]    = $monthNames[$m];
            $monthKeys[] = $ym;

            if ($tmpYear === null) {
                $tmpYear  = $y;
                $tmpStart = $i;
            } elseif ($tmpYear !== $y) {
                $yearLabels[] = [
                    'year'       => $tmpYear,
                    'startIndex' => $tmpStart,
                    'endIndex'   => $i - 1,
                ];
                $tmpYear  = $y;
                $tmpStart = $i;
            }

            $i++;
        }

        if ($tmpYear !== null) {
            $yearLabels[] = [
                'year'       => $tmpYear,
                'startIndex' => $tmpStart,
                'endIndex'   => $i - 1,
            ];
        }

        foreach ($monthKeys as $ym) {
            $monthTimestamp = strtotime($ym . '-01');
            $year = (int) date('Y', $monthTimestamp);
            $month = (int) date('n', $monthTimestamp);

            if ($this->isBeforeCodMonth($year, $month, $codDate)) {
                $uhData[] = null;
                $rshData[] = null;
                $shData[] = null;
                $uhPercentData[] = null;
                $rshPercentData[] = null;
                $shPercentData[] = null;
                continue;
            }

            $foh = (float) ($this->EnergyModel->TripRangeCategory($url_akses, $ym, $ym, 'FOH')->total ?? 0);
            $moh = (float) ($this->EnergyModel->TripRangeCategory($url_akses, $ym, $ym, 'MOH')->total ?? 0);
            $poh = (float) ($this->EnergyModel->TripRangeCategory($url_akses, $ym, $ym, 'POH')->total ?? 0);
            $rsh = (float) ($this->EnergyModel->TripRangeCategory($url_akses, $ym, $ym, 'RSH')->total ?? 0);

            $days = jumlah_hari($ym);
            $ph   = 12 * $days;

            $uh = max($foh + $moh + $poh, 0);
            $ah = max($ph - $uh, 0);
            $sh = max($ah - $rsh, 0);
            $rsh = max($rsh, 0);

            $uhData[]  = round($uh, 2);
            $rshData[] = round($rsh, 2);
            $shData[]  = round($sh, 2);

            $uhPercentData[]  = $ph > 0 ? round(($uh / $ph) * 100, 2) : 0;
            $rshPercentData[] = $ph > 0 ? round(($rsh / $ph) * 100, 2) : 0;
            $shPercentData[]  = $ph > 0 ? round(($sh / $ph) * 100, 2) : 0;
        }

        return $this->response->setJSON([
            'labels'       => $labels,
            'year_labels'  => $yearLabels,
            'SH'           => $shData,
            'RSH'          => $rshData,
            'UAH'          => $uhData,
            'SH_percent'   => $shPercentData,
            'RSH_percent'  => $rshPercentData,
            'UAH_percent'  => $uhPercentData,
        ]);
    }



    public function getdatachartSystemReliabilityInsightRange($start_month, $end_month, $url_akses, $id_cluster = 'all')
    {
        if ($url_akses === self::VOLEX_URL) {
            return $this->volexChart($id_cluster, function ($sourceUrl, $sourceCluster) use ($start_month, $end_month) {
                return $this->getdatachartSystemReliabilityInsightRangeForSite($start_month, $end_month, $sourceUrl, $sourceCluster);
            }, ['Technical+Availability', 'Reliability']);
        }

        return $this->getdatachartSystemReliabilityInsightRangeForSite($start_month, $end_month, $url_akses, $id_cluster);
    }

    private function getdatachartSystemReliabilityInsightRangeForSite($start_month, $end_month, $url_akses, $id_cluster = 'all')
    {
        $currentYear     = (int) date('Y');
        $currentMonthNum = (int) date('n');
        $codDate         = $this->getProjectCodDate($url_akses);

        if (
            empty($start_month) || empty($end_month) ||
            !preg_match('/^\d{4}-\d{2}$/', $start_month) ||
            !preg_match('/^\d{4}-\d{2}$/', $end_month)
        ) {
            return $this->response->setJSON([
                'labels'                 => [],
                'year_labels'            => [],
                'Technical+Availability' => [],
                'No_of_Failures'         => [],
                'Reliability'            => [],
            ]);
        }

        $start = new \DateTime($start_month . '-01');
        $end   = new \DateTime($end_month . '-01');
        $end->modify('first day of next month');

        $period = new \DatePeriod($start, new \DateInterval('P1M'), $end);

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

        $labels           = [];
        $yearLabels       = [];
        $monthKeys        = [];
        $taData           = [];
        $failureData      = [];
        $reliabilityData  = [];

        $tmpYear  = null;
        $tmpStart = 0;
        $i        = 0;

        foreach ($period as $dt) {
            $m  = (int) $dt->format('n');
            $y  = (int) $dt->format('Y');
            $ym = $dt->format('Y-m');

            $labels[]    = $monthNames[$m];
            $monthKeys[] = $ym;

            // default value untuk bulan yang sudah lewat / bulan berjalan
            if (
                !$this->isBeforeCodMonth($y, $m, $codDate)
                && ($y < $currentYear || ($y === $currentYear && $m <= $currentMonthNum))
            ) {
                $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $m, $y);
                $periodHours = $daysInMonth * 12;
                $uptime      = $periodHours;
                $ta          = ($periodHours > 0) ? ($uptime / $periodHours) * 100 : 0;
                $reliability = 100;

                $taData[]          = round($ta, 2);
                $failureData[]     = 0;
                $reliabilityData[] = round($reliability, 2);
            } else {
                $taData[]          = null;
                $failureData[]     = null;
                $reliabilityData[] = null;
            }

            if ($tmpYear === null) {
                $tmpYear  = $y;
                $tmpStart = $i;
            } elseif ($tmpYear !== $y) {
                $yearLabels[] = [
                    'year'       => (string) $tmpYear,
                    'startIndex' => $tmpStart,
                    'endIndex'   => $i - 1,
                ];
                $tmpYear  = $y;
                $tmpStart = $i;
            }

            $i++;
        }

        if ($tmpYear !== null) {
            $yearLabels[] = [
                'year'       => (string) $tmpYear,
                'startIndex' => $tmpStart,
                'endIndex'   => $i - 1,
            ];
        }

        $rawData = $this->EnergyModel->getSystemReliabilityRawRangechart($url_akses, $start_month, $end_month, $id_cluster);

        if (!empty($rawData)) {
            foreach ($rawData as $row) {
                $rowYear   = (int) ($row['year'] ?? 0);
                $monthNum  = (int) ($row['month'] ?? 0);
                $monthKey  = $rowYear . '-' . str_pad($monthNum, 2, '0', STR_PAD_LEFT);
                $monthIndex = array_search($monthKey, $monthKeys, true);

                if ($monthIndex === false) {
                    continue;
                }

                if ($this->isBeforeCodMonth($rowYear, $monthNum, $codDate)) {
                    continue;
                }

                // skip future month di tahun berjalan
                if ($rowYear === $currentYear && $monthNum > $currentMonthNum) {
                    continue;
                }

                $outage = (float) ($row['outage_hours'] ?? 0);
                $freq   = (int) ($row['failure_freq'] ?? 0);

                $noOfFailures = $freq;

                if ($outage <= 0) {
                    $freq = 1;
                } elseif ($freq <= 0) {
                    $freq = 1;
                }

                $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $monthNum, $rowYear);
                $periodHours = $daysInMonth * 12;
                $ph          = 12;
                $days        = $daysInMonth;

                $uptime = max($periodHours - $outage, 0);

                // Technical Availability
                $ta = ($periodHours > 0) ? ($uptime / $periodHours) * 100 : 0;

                // Reliability
                if ($noOfFailures == 0) {
                    $reliability = 100;
                } else {
                    $denominator = (($ph * $days) - $outage) / $freq;
                    $reliability = $denominator > 0
                        ? exp(-$ph / $denominator) * 100
                        : 0;
                }

                $taData[$monthIndex]          = round($ta, 2);
                $failureData[$monthIndex]     = $noOfFailures;
                $reliabilityData[$monthIndex] = round($reliability, 2);
            }
        }

        return $this->response->setJSON([
            'labels'                 => $labels,
            'year_labels'            => $yearLabels,
            'Technical+Availability' => $taData,
            'No_of_Failures'         => $failureData,
            'Reliability'            => $reliabilityData,
        ]);
    }


    private function nullifyZero(array $data): array
    {
        return array_map(function ($v) {
            if ($v === null) return null;
            return ((float) $v === 0.0) ? null : $v;
        }, $data);
    }

    private function getPlantHealthToday($url_akses)
    {
        $date = date('Y-m-d');
        $year = date('Y');

        $project = $this->ProjectModel->getProjectByUrl($url_akses);

        if (!$project) {
            return [
                'energy_achievement' => 0,
                'pr'                 => 0,
                'target_pr'          => 0,
                'eaf'                => 0,
                'score_ea'           => 0,
                'score_pr'           => 0,
                'score_eaf'          => 0,
                'plant_health'       => 0,
            ];
        }

        $id_cluster = 'all';

        // =========================================
        // 1. ENERGY ACHIEVEMENT
        // =========================================

        $energyAchievement = $this->getEnergyAchievement(
            $url_akses,
            $date
        );

        $ea = (float) (
            $energyAchievement['achievement_percent'] ?? 0
        );


        // =========================================
        // 2. PERFORMANCE RATIO HARI INI
        // =========================================

        $energy = $this->energyday(
            $url_akses,
            $date,
            $id_cluster
        );

        $irradiance = $this->potentialsDays(
            $url_akses,
            $date
        );

        $moduleEfficiencyFromTable = $this->ProjectModel
            ->getModuleEfficiencyByProjectYear(
                $url_akses,
                $date
            );

        $em = is_numeric($moduleEfficiencyFromTable)
            ? (float) $moduleEfficiencyFromTable
            : (float) ($project['efesiensi_modul'] ?? 0);

        $ma = (float) ($project['modul_area'] ?? 0);

        $totalEnergy = 0;
        $totalPotential = 0;

        foreach ($energy as $e) {

            $cekOffset = energyOffset(
                $date,
                $url_akses,
                $e['id_cluster']
            );

            if ($cekOffset === false) {

                $ex = round((float) $e['last_ex'], 2)
                    - round((float) $e['first_ex'], 2);

                $im = round((float) $e['last_im'], 2)
                    - round((float) $e['first_im'], 2);

                $real = ($ex - $im)
                    * (float) $e['fkm_utama'];
            } else {

                $real = (float) $cekOffset['real']
                    * (float) $e['fkm_utama'];
            }

            $totalEnergy += round($real, 2);
        }


        foreach ($irradiance as $value) {

            $potential = ($ma * $em * (float) $value) / 1000;

            $totalPotential += round($potential, 2);
        }


        $pr = $totalPotential > 0
            ? round(($totalEnergy / $totalPotential) * 100, 2)
            : 0;


        // =========================================
        // TARGET PR
        // =========================================

        $prRef = $this->EnergyModel->getTargetPrYear(
            $url_akses,
            $year
        );

        $targetPr = $prRef
            ? (float) ($prRef['pr'] ?? 0)
            : 0;


        // =========================================
        // 3. EAF HARI INI
        // =========================================

        $foh = $this->EnergyModel
            ->TripDailyCategory($url_akses, $date, 'FOH');

        $moh = $this->EnergyModel
            ->TripDailyCategory($url_akses, $date, 'MOH');

        $poh = $this->EnergyModel
            ->TripDailyCategory($url_akses, $date, 'POH');


        $totalFoh = $foh && isset($foh->total)
            ? (float) $foh->total
            : 0;

        $totalMoh = $moh && isset($moh->total)
            ? (float) $moh->total
            : 0;

        $totalPoh = $poh && isset($poh->total)
            ? (float) $poh->total
            : 0;


        $periodHours = 12;

        $unavailableHours =
            $totalFoh +
            $totalMoh +
            $totalPoh;

        $availableHours = max(
            $periodHours - $unavailableHours,
            0
        );

        $eaf = $periodHours > 0
            ? ($availableHours / $periodHours) * 100
            : 0;


        // =========================================
        // CATEGORY
        // SAMA DENGAN PLANT HEALTH TAHUNAN
        // =========================================

        $catEA = function (float $value) {

            if ($value > 100) return 1.0;

            if ($value >= 95 && $value <= 100)
                return 0.8;

            if ($value >= 90 && $value < 95)
                return 0.6;

            if ($value >= 85 && $value < 90)
                return 0.4;

            return 0.2;
        };


        $catPR = function (float $value) {

            if ($value > 100) return 1.0;

            if ($value >= 95 && $value <= 100)
                return 0.8;

            if ($value >= 90 && $value < 95)
                return 0.6;

            if ($value >= 85 && $value < 90)
                return 0.4;

            return 0.2;
        };


        $catEAF = function (float $value) {

            if ($value == 100.0)
                return 1.0;

            if ($value >= 97 && $value < 100)
                return 0.8;

            if ($value >= 94 && $value < 97)
                return 0.6;

            if ($value >= 90 && $value < 94)
                return 0.4;

            return 0.2;
        };


        // =========================================
        // WEIGHT
        // =========================================

        $W_EA  = 50;
        $W_PR  = 30;
        $W_EAF = 20;


        // =========================================
        // SCORE EA
        // =========================================

        $scoreEA = $W_EA * $catEA($ea);


        // =========================================
        // SCORE PR
        // =========================================

        if ($targetPr > 0) {

            $prPctOfTarget = ($pr / $targetPr) * 100;

            $scorePR = $W_PR * $catPR(
                $prPctOfTarget
            );
        } else {

            $prPctOfTarget = 0;
            $scorePR = 0;
        }


        // =========================================
        // SCORE EAF
        // =========================================

        $scoreEAF = $W_EAF * $catEAF($eaf);


        // =========================================
        // FINAL PLANT HEALTH
        // =========================================

        $plantHealth = round(
            $scoreEA +
                $scorePR +
                $scoreEAF,
            2
        );


        return [
            'date'               => $date,

            'energy_achievement' => round($ea, 2),

            'pr'                 => round($pr, 2),

            'target_pr'          => round($targetPr, 2),

            'pr_target_percent'  => round(
                $prPctOfTarget,
                2
            ),

            'eaf'                => round($eaf, 2),

            'score_ea'           => round($scoreEA, 2),

            'score_pr'           => round($scorePR, 2),

            'score_eaf'          => round($scoreEAF, 2),

            'plant_health'       => $plantHealth,
        ];
    }

    private function calculatePlantHealthEaRange(
        string $url,
        string $startMonth,
        string $endMonth
    ): float {

        $start = \DateTime::createFromFormat(
            'Y-m-d',
            $startMonth . '-01'
        );

        $end = \DateTime::createFromFormat(
            'Y-m-d',
            $endMonth . '-01'
        );

        if (!$start || !$end) {
            return 0;
        }

        if ($start > $end) {
            [$start, $end] = [$end, $start];
        }

        $totalEnergy = 0.0;
        $totalTarget = 0.0;

        $clusters = $this->ProjectModel
            ->getClusterByProject($url)
            ->getResultArray();

        $today = date('Y-m-d');

        $current = clone $start;

        while ($current <= $end) {

            $month = $current->format('Y-m');

            // ==========================
            // ENERGY
            // ==========================
            foreach ($clusters as $cluster) {

                $idCluster =
                    $cluster['id_cluster'] ?? null;

                if (!$idCluster) {
                    continue;
                }

                $energyRows = $this->energyMonth(
                    $url,
                    $month,
                    $idCluster
                );

                foreach ($energyRows as $row) {
                    $totalEnergy += (float) (
                        $row['energy_production'] ?? 0
                    );
                }
            }

            // ==========================
            // TARGET
            // sama dengan controller acuan
            // ==========================
            $targetRows =
                $this->EnergyModel->targetMonth(
                    $url,
                    $month
                );

            foreach ($targetRows as $target) {

                $dateTarget = date(
                    'Y-m-d',
                    strtotime($target['tahun'])
                );

                if ($dateTarget <= $today) {
                    $totalTarget += (float) (
                        $target['pln_target'] ?? 0
                    );
                }
            }

            $current->modify('+1 month');
        }

        return $totalTarget > 0
            ? ($totalEnergy / $totalTarget) * 100
            : 0;
    }
}
