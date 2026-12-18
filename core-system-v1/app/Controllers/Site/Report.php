<?php

namespace App\Controllers\Site;

use Config\Database;
use App\Models\EnergyModel;
use App\Models\ProjectModel;
use App\Controllers\BaseController;
use App\Models\TargetModel;
use App\Models\StringModel;
use App\Models\DashboardModel;

class Report extends BaseController
{
    private const VOLEX_URL = '3huKI9';

    protected $db;
    protected $dbsmart;
    protected $dbmeter;
    protected $dbalarm;
    protected $dbload;
    protected $dbbattery;
    protected $dbdg;
    protected $dbstring;
    protected $energy;
    protected $ProjectModel;
    protected $target;
    protected $string;
    protected $DashboardModel;
    protected $EnergyModel;


    public function __construct()
    {
        $this->db = Database::connect();
        $this->dbsmart = Database::connect('database_smart');
        $this->dbmeter = Database::connect('database_meter');
        $this->dbalarm = Database::connect('database_alarm');
        $this->dbload = Database::connect('database_load');
        $this->dbbattery = Database::connect('database_battery');
        $this->dbdg = Database::connect('database_dg');
        $this->dbstring = Database::connect('database_string');
        $this->energy = new EnergyModel();
        $this->ProjectModel = new ProjectModel();
        $this->target = new TargetModel();
        $this->string = new StringModel();
        $this->DashboardModel = new DashboardModel();
        $this->EnergyModel = new EnergyModel();
    }

    public function index($url_akses = null)
    {
        $data['title'] = 'CORE';
        $data['no'] = 1;
        $data['side_title'] = $url_akses;
        $data['url_akses'] = $url_akses;
        $data['subtitle'] = 'Report';
        $data['spantitle'] = 'View summarized and detailed reports to support monitoring, analysis, and decision-making.';

        $reports = $this->dbsmart->table('tb_report_core');
        $reports->where('url_akses', $url_akses);
        $data['report'] = $reports->get()->getResultArray();


        return view('site/report/v_report', $data);
    }

    public function create($url_akses, $step = 1, $id = null)
    {
        $step = (int) $step;

        $data['currentStep'] = $step;
        $data['side_title'] = $url_akses;
        $data['url_akses'] = $url_akses;
        $data['title'] = 'CORE';
        $data['subtitle'] = 'Report';
        $data['number'] = $step;
        $data['url_akses'] = $url_akses;
        $data['subtitle'] = 'Report';
        $data['existingParameter']  = '';
        $data['existingFilterType'] = '';
        $data['existingFilterValue'] = '';
        $data['report'] = '';
        $data['step1Parameter'] = '';


        if ($id) {
            $id_report = decrypt_url($id);
            $data['id_report'] = $id_report;


            $report = $this->dbsmart
                ->table('tb_report_core')
                ->where('id_report', $id_report)
                ->get()
                ->getRowArray();

            if ($report) {
                $data['step1Parameter'] = array_map(
                    'trim',
                    explode(',', $report['parameter'] ?? '')
                );
                $data['report'] = $report;
                $data['existingParameter']  = $report['parameter'];
                $data['existingFilterType'] = $report['periode_type'];
                $data['existingFilterValue'] = $report['date'];
            }
        }else{
            $data['id_report'] = $id;

        }
        
        return view("site/report/$step", $data);
    }

    public function manageReport($url_akses, $step = 1, $action = null, $id_report = null)
    {
        $step = (int) $step;

        $data['currentStep'] = $step;
        $data['side_title'] = $url_akses;
        $data['url_akses'] = $url_akses;
        $data['title'] = 'CORE';
        $data['number'] = $step;
        $data['subtitle'] = 'Report';


        if ($action == 'add') {
            if ($step == 1) {
                $payload = [
                    'url_akses'     => $url_akses,
                    'periode_type' => $this->request->getPost('filter_type'),
                    'date'         => $this->request->getPost('filter_value'),
                    'parameter'    => $this->request->getPost('parameter'),
                    'created_at'   => date('Y-m-d H:i:s'),
                    'created_by'   => session()->get('nama_user')
                ];

                $this->dbsmart->table('tb_report_core')->insert($payload);
                $id_report = $this->dbsmart->insertID();

                session()->setFlashdata(
                    'messageAlert',
                    $this->messageAlert('success', 'Success')
                );

                return redirect()->to(
                    base_url("site/report/create/$url_akses/2/" . encrypt_url($id_report))
                );
            }
        } elseif ($action == 'edit') {
            if ($step == 1) {
                $payload = [
                    'periode_type' => $this->request->getPost('filter_type'),
                    'date'         => $this->request->getPost('filter_value'),
                    'parameter'    => $this->request->getPost('parameter'),
                    'updated_at'   => date('Y-m-d H:i:s'),
                    'updated_by'   => session()->get('nama_user')
                ];

                $decrypt = decrypt_url($id_report);

                $this->dbsmart->table('tb_report_core')->where('id_report', $decrypt)->update($payload);

                session()->setFlashdata(
                    'messageAlert',
                    $this->messageAlert('update', 'Success')
                );

                return redirect()->to(
                    base_url("site/report/create/$url_akses/2/" . encrypt_url($decrypt))
                );
            } elseif ($step == 2) {
                $decrypt = decrypt_url($id_report);

                $payload = [
                    'system_overview'      => json_encode(
                        array_map('trim', explode(',', $this->request->getPost('system_overview')))
                    ),
                    'system_analysis'      => json_encode(
                        array_map('trim', explode(',', $this->request->getPost('system_analysis')))
                    ),
                    'general_information'  => json_encode(
                        array_map('trim', explode(',', $this->request->getPost('general_information')))
                    ),
                    'weather_information'  => json_encode(
                        array_map('trim', explode(',', $this->request->getPost('weather_information')))
                    ),
                    'updated_at' => date('Y-m-d H:i:s'),
                    'updated_by' => session()->get('nama_user')
                ];

                // bersihin null
                $payload = array_filter($payload, fn($v) => $v !== null && $v !== '[]');

                $this->dbsmart->table('tb_report_core')
                    ->where('id_report', $decrypt)
                    ->update($payload);

                session()->setFlashdata(
                    'messageAlert',
                    $this->messageAlert('update', 'Step 2 saved')
                );

                return redirect()->to(
                    base_url("site/report/create/$url_akses/3/" . encrypt_url($decrypt))
                );
            }
        }
    }
    public function preview($id_report, $mode = 'preview')
    {
        $decrypt_id_report = decrypt_url($id_report);

        $report = $this->dbsmart
            ->table('tb_report_core')
            ->where('id_report', $decrypt_id_report)
            ->get()
            ->getRowArray();
        $data['report'] = $report;
        $data['project_info'] = $this->ProjectModel->getProjectByUrl($report['url_akses']);
        $data['url_akses'] = $report['url_akses'];
        
        $filename = 'Report_' . $report['periode_type'] . '_' . $report['date'] . '.pdf';

        $pdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            
        ]);

        $pdf->useSubstitutions = false;
        $pdf->setAutoTopMargin = 'stretch';
        $pdf->SetDisplayMode('fullpage');

        $header = view('site/report/pdf/v_header', $data);
        // $footer = view('site/report/pdf/v_footer', $data);
        $pdf->AddPageByArray([
            'margin-left' => 0,
            'margin-right' => 0,
            'margin-top'  => 0,
            'margin-bottom' => 0
        ]);

        $this->writeHtmlChunked($pdf,$header);
        
        
        // $pdf->SetHTMLFooter($footer);


        if (!empty($report['system_overview']) && json_decode($report['system_overview'], true) !== [""] && json_decode($report['system_overview'], true) !== []) {
            $data['system_overview'] = json_decode($report['system_overview'], true) ?? [];

            if ($report['periode_type'] === 'Daily') {
                if (in_array('Energy Tracker', $data['system_overview'])) {
                    $data['tableEnergy'] = $this->energyTracker($report['url_akses'], 'Daily', $report['date']);
                }
                if (in_array('System Reliability Insight', $data['system_overview'])) {
                    $data['systemReliable'] = $this->systemReliabilityTracker($report['url_akses'], 'Daily', $report['date']);
                }
                if (in_array('System Availability Tracker', $data['system_overview'])) {
                    $data['systemAvail'] = $this->systemAvailabilityTracker($report['url_akses'], 'Daily', $report['date']);
                }
                if (in_array('System Performance Insight', $data['system_overview'])) {
                    $data['systemPerformance'] =
                        $this->systemPerformanceInsight($report['url_akses'], 'Daily', $report['date']);
                }
                if (in_array('System Period Hours Tracker', $data['system_overview'])) {
                    $data['systemPeriod'] =
                        $this->systemPeriodHoursTracker($report['url_akses'], 'Daily', $report['date']);
                }
            } elseif ($report['periode_type'] === 'Monthly') {
                if (in_array('Energy Tracker', $data['system_overview'])) {
                    $data['tableEnergy'] = $this->energyTracker($report['url_akses'], 'Monthly', $report['date']);
                }
                if (in_array('System Availability Tracker', $data['system_overview'])) {
                    $data['systemAvail'] = $this->systemAvailabilityTracker($report['url_akses'], 'Monthly', $report['date']);
                }
                if (in_array('System Reliability Insight', $data['system_overview'])) {
                    $data['systemReliable'] = $this->systemReliabilityTracker($report['url_akses'], 'Monthly', $report['date']);
                }
                if (in_array('System Period Hours Tracker', $data['system_overview'])) {
                    $data['systemPeriod'] =
                        $this->systemPeriodHoursTracker($report['url_akses'], 'Monthly', $report['date']);
                }
                if (in_array('System Performance Insight', $data['system_overview'])) {
                    $data['systemPerformance'] =
                        $this->systemPerformanceInsight($report['url_akses'], 'Monthly', $report['date']);
                }
            } elseif ($report['periode_type'] === 'Annual') {
                if (in_array('Energy Tracker', $data['system_overview'])) {
                    $data['tableEnergy'] = $this->energyTracker($report['url_akses'], 'Annual', $report['date']);
                }
                if (in_array('System Reliability Insight', $data['system_overview'])) {
                    $data['systemReliable'] = $this->systemReliabilityTracker($report['url_akses'], 'Annual', $report['date']);
                }
                if (in_array('System Availability Tracker', $data['system_overview'])) {
                    $data['systemAvail'] =
                        $this->systemAvailabilityTracker($report['url_akses'], 'Annual', $report['date']);
                }
                if (in_array('System Period Hours Tracker', $data['system_overview'])) {
                    $data['systemPeriod'] =
                        $this->systemPeriodHoursTracker($report['url_akses'], 'Annual', $report['date']);
                }
                if (in_array('System Performance Insight', $data['system_overview'])) {
                    $data['systemPerformance'] =
                        $this->systemPerformanceInsight($report['url_akses'], 'Annual', $report['date']);
                }
            }

            $so = view('site/report/pdf/v_cetak_system_overview', $data);
            $pdf->AddPageByArray([
                'margin-left' => 10,
                'margin-right' => 10,
                'margin-top'  => 10,
                'margin-bottom' => 10
            ]);
            $this->writeHtmlChunked($pdf,$so);
        }
        if (!empty($report['system_analysis'])&& json_decode($report['system_analysis'], true) !== [""] && json_decode($report['system_analysis'], true) !== []) {
            $data['system_analysis'] = json_decode($report['system_analysis'], true) ?? [];
            if ($report['periode_type'] === 'Daily') {
                if (in_array('String Check', $data['system_analysis'])) {
                    $data['stringReport'] = $this->string->getPrDaily(
                        $report['url_akses'],
                        $report['date']
                    );
                }
                $data['url_akses'] = $report['url_akses'];
            } elseif ($report['periode_type'] === 'Monthly') {
                if (in_array('String Check', $data['system_analysis'])) {

                    $data['stringReport'] = $this->string->getPrMonthly(
                        $report['url_akses'],
                        $report['date']
                    );
                }
                $data['url_akses'] = $report['url_akses'];
            } elseif ($report['periode_type'] === 'Annual') {
                if (in_array('String Check', $data['system_analysis'])) {
                    $data['stringReport'] = $this->string->getPrAnnual(
                        $report['url_akses'],
                        $report['date']
                    );
                }
                $data['url_akses'] = $report['url_akses'];
            }
            if (in_array('Asset Tracking', $data['system_analysis'])) {
                $data['devices'] = $this->dbsmart->table('tb_devices')
                    ->where('kode_project', $report['url_akses'])
                    ->groupStart()
                    ->where('inverter_active', 1)
                    ->orWhere('inverter_active IS NULL', null, false)
                    ->groupEnd()
                    ->orderBy('asset_id','ASC')
                    ->get()
                    ->getResultArray();
                $value = $report['date'] ?? date('Y-m-d');
                $type  = strtolower($report['periode_type'] ?? 'daily');

                switch ($type) {
                    case 'monthly':
                        // jika $value formatnya 'YYYY-MM'
                        $startDate = $value . '-01';
                        $endDate   = date('Y-m-t', strtotime($startDate));
                        break;

                    case 'annual': // <- bukan 'yearly' karena data kamu 'Annual'
                        // jika $value formatnya 'YYYY'
                        $startDate = $value . '-01-01';
                        $endDate   = $value . '-12-31';
                    break;

                    default: // daily
                        // jika $value formatnya 'YYYY-MM-DD'
                        $startDate = $value;
                        $endDate   = $value;
                        break;
                }

                $data['start_date_at'] = $startDate;
                $data['end_date_at']   = $endDate;
                $data['url_akses'] = $report['url_akses'];
                
            }
            if (in_array('Alarm Logging', $data['system_analysis'])) {
                $data['data_alarm'] = $this->energy->getAlarmClusterData(
                    $report['url_akses'],
                    NULL,
                    'all',
                    $report['periode_type'],
                    $report['date']
                )->getResultArray();
                $data['data_alarm_history'] = $this->energy->getAlarmHistory(
                    $report['url_akses'],
                    NULL,
                    'all',
                    null,
                    null,
                    strtolower($report['periode_type']),
                    $report['date']
                )->getResultArray();
            }
            $sa = view('site/report/pdf/v_cetak_system_analysis', $data);
            $pdf->AddPageByArray([
                'margin-left' => 10,
                'margin-right' => 10,
                'margin-top'  => 10,
                'margin-bottom' => 10
            ]);
            $this->writeHtmlChunked($pdf,$sa);
        }


        if (!empty($report['general_information']) && json_decode($report['general_information'], true) !== [""] && json_decode($report['general_information'], true) !== []) {
            $data['url_akses'] = $report['url_akses'];
            $data['periode_type'] = $report['periode_type'];
            $data['date'] = $report['date'];
            $data['general_information'] = json_decode($report['general_information'], true) ?? [];
            $data['project'] = $this->ProjectModel->getProjectByUrl($report['url_akses']);
            $data['targetReportRows'] = $this->targetReportRows(
                $report['url_akses'],
                $report['periode_type'],
                $report['date']
            );
            
            $isSpecialTargetLabel = in_array($data['project']['initial'] ?? '', ['HBP', 'WWR', 'WRB'], true);
            
            $data['targetMinLabel']    = $isSpecialTargetLabel ? 'PPA Target' : 'Min. Energy Target';
            $data['targetEnergyLabel'] = $isSpecialTargetLabel ? 'Company Target' : 'Energy Target';
            $gi = view('site/report/pdf/v_cetak_general_information', $data);
            $pdf->AddPageByArray([
                'margin-left' => 10,
                'margin-right' => 10,
                'margin-top'  => 10,
                'margin-bottom' => 10
            ]);
            $this->writeHtmlChunked($pdf,$gi);
        }

        if (!empty($report['weather_information']) && json_decode($report['weather_information'], true) !== [""] && json_decode($report['weather_information'], true) !== []) {
            if ($report['periode_type'] === 'Daily') {
                $weather = $this->dbsmart->query("SELECT * FROM tbl_detail_cuaca  WHERE url_akses = ?AND DATE_FORMAT(date_new, '%Y-%m-%d') = ?", [$report['url_akses'], $report['date']])->getResultArray();
                $data['weatherForecast'] =$this->weatherForecast($report['url_akses'], 'Daily', $report['date']);
            } elseif ($report['periode_type'] === 'Monthly') {
                $weather = $this->dbsmart->query("SELECT date_new as date,AVG(solarradiation) AS solarradiation,AVG(windspeedmph) / 2.236936 AS windspeedmph,AVG(uv) AS uv FROM tbl_detail_cuaca WHERE url_akses = ? AND DATE_FORMAT(date_new, '%Y-%m') = ? GROUP BY date_new ORDER BY date_new", [$report['url_akses'], $report['date']])->getResultArray();
                $data['weatherForecast'] = $this->weatherForecast($report['url_akses'], 'Monthly', $report['date']);
            } elseif ($report['periode_type'] === 'Annual') {
                $weather = $this->dbsmart->query("SELECT DATE_FORMAT(date_new, '%Y-%m') AS date,AVG(solarradiation) AS solarradiation,AVG(windspeedmph/ 2.236936)  AS windspeedmph,AVG(uv) AS uv FROM tbl_detail_cuaca WHERE url_akses = ? AND YEAR(date_new) = ? GROUP BY YEAR(date_new), MONTH(date_new) ORDER BY YEAR(date_new), MONTH(date_new)", [$report['url_akses'], $report['date']])->getResultArray();
                $data['weatherForecast'] = $this->weatherForecast($report['url_akses'], 'Annual', $report['date']);
            }
            $data['weather_information'] = json_decode($report['weather_information'], true) ?? [];
            $data['project'] =$data['weather'] = $weather ?? "";
            $wi = view('site/report/pdf/v_cetak_weather', $data);
            $pdf->AddPageByArray([
                'margin-left' => 10,
                'margin-right' => 10,
                'margin-top'  => 10,
                'margin-bottom' => 10
            ]);
            $this->writeHtmlChunked($pdf,$wi);
        }
        if ($mode === 'download') {
            $pdf->Output($filename, 'D');
            exit;
        } else {

            $pdfContent = $pdf->Output('', 'S');

            return $this->response
                ->setHeader('Content-Type', 'application/pdf')
                ->setHeader('Content-Disposition', 'inline; filename="report.pdf"')
                ->setBody($pdfContent);
        }
    }
    
    private function writeHtmlChunked(\Mpdf\Mpdf $pdf, string $html, int $chunkSize = 500000)
    {
        $len = strlen($html);

        for ($i = 0; $i < $len; $i += $chunkSize) {
            $pdf->WriteHTML(substr($html, $i, $chunkSize));
        }
    }

    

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
    
            foreach ($data as &$row) {
                $rowMonth = isset($row['month']) ? (int) $row['month'] : 0;
    
                if ($rowMonth === $currentMonth) {
                    $row['energy_production'] = round(
                        (float) ($row['energy_production'] ?? 0) + $realtimeToday,
                        2
                    );
                    break;
                }
            }
            unset($row);
        }
    
        return $data;
    }
    
    private function getRealtimeEnergyOneDay(string $url, string $date): float
    {
        $clusters = $this->ProjectModel->getClusterByProject($url)->getResultArray();
        $sumRealtime = 0.0;
    
        foreach ($clusters as $cluster) {
            $id_cluster = $cluster['id_cluster'] ?? null;
            if (!$id_cluster) {
                continue;
            }
    
            $rows = $this->EnergyModel->realEnergyRealtimeOneDay($url, $date, $id_cluster)->getResultArray();
    
            foreach ($rows as $row) {
                $ex  = round((float) ($row['last_ex'] ?? 0), 2) - round((float) ($row['first_ex'] ?? 0), 2);
                $im  = round((float) ($row['last_im'] ?? 0), 2) - round((float) ($row['first_im'] ?? 0), 2);
                $fkm = (float) ($row['fkm_utama'] ?? 1);
    
                $sumRealtime += (($ex - $im) * $fkm);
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

    // public function energyMonth($url, $month, $id_cluster)
    // {
    //     $data = $this->energy->realEnergyRealtimeThisMonth($url, $month, $id_cluster)->getResultArray();
    //     // var_dump($data);
    //     // die;
    //     return $data;
    // }
    public function energyMonth($url, $month, $id_cluster)
    {
        $cluster = $url === self::VOLEX_URL && in_array((string) $id_cluster, ['14', '15'], true)
            ? (int) $id_cluster
            : null;
        $data = $this->energy->summaryEnergy($url, $month, $cluster);
    
        if (!is_array($data)) {
            $data = [];
        }

        // Report Volex as one site: merge the two cluster summaries per date.
        if ($url === self::VOLEX_URL && $cluster === null) {
            $dailyTotals = [];
            foreach ($data as $row) {
                $rawDate = $row['date'] ?? $row['created'] ?? null;
                if (!$rawDate || strtotime($rawDate) === false) {
                    continue;
                }
                $date = date('Y-m-d', strtotime($rawDate));

                if (!isset($dailyTotals[$date])) {
                    $dailyTotals[$date] = $row;
                    $dailyTotals[$date]['energy_production'] = 0.0;
                    $dailyTotals[$date]['date'] = $date;
                }

                $dailyTotals[$date]['energy_production'] += (float) ($row['energy_production'] ?? 0);
            }
            $data = array_values($dailyTotals);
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
    
    public function potentialsMonth($url, $month)
    {
        $irradiance = $this->energy->cuacaMonthoverview($url, $month)->getResultArray();
        $total_perjam = getEnergy($irradiance);
        // var_dump($irradiance); die;
        return $total_perjam;
    }

    /** Return daily Volex energy potential using each building's own sensor and module area. */
    private function volexPotentialMonth(string $month): array
    {
        $potentialByDate = [];
        $moduleEfficiency = $this->ProjectModel->getModuleEfficiencyByProjectYear(self::VOLEX_URL, $month);

        foreach ([14, 15] as $cluster) {
            $clusterProject = $this->ProjectModel
                ->forVolexCluster($cluster)
                ->getProjectByUrl(self::VOLEX_URL);
            if (!$clusterProject) {
                continue;
            }

            $irradianceRows = $this->EnergyModel
                ->forVolexCluster($cluster)
                ->cuacaMonthoverview(self::VOLEX_URL, $month)
                ->getResultArray();
            $dailyIrradiance = getEnergy($irradianceRows);

            $efficiency = is_numeric($moduleEfficiency)
                ? (float) $moduleEfficiency
                : (float) ($clusterProject['efesiensi_modul'] ?? 0);
            $moduleArea = (float) ($clusterProject['modul_area'] ?? 0);

            foreach ($dailyIrradiance as $date => $irradiance) {
                $potentialByDate[$date] = ($potentialByDate[$date] ?? 0)
                    + (($moduleArea * $efficiency * (float) $irradiance) / 1000);
            }
        }

        return $potentialByDate;
    }

    public function potentialsYear($url, $yearly)
    {
        $irradiance = $this->energy->cuacaYear($url, $yearly)->getResultArray();
        $total_perjam = getEnergy($irradiance);
        // var_dump($total_perjam); die;

        $sumByMonthIrradiance = [];
        $start_date = '2025-07-25';
        foreach ($total_perjam as $item => $value) {
            $month = date('m', strtotime($item));

            if ($item < $start_date) {
                $value = ($value * 0.32) + $value;
                // $val = $val
            } else {
                $value = $value;
            }

            if ($month !== '10') {
                $month = ltrim($month, '0');
            }


            $val = floatval($value);
            // Jika tanggal belum ada di array $sumByMonthIrradiance, tambahkan
            if (!isset($sumByMonthIrradiance[$month])) {
                $sumByMonthIrradiance[$month] = 0;
            }
            // Tambahkan nilai first_cum ke jumlah yang sesuai dengan tanggal
            $sumByMonthIrradiance[$month] += $val;
        }
        return $sumByMonthIrradiance;
    }

    private function systemPeriodHoursTracker($url_akses, $filter, $date)
    {
        if ($filter == 'Monthly') {
            $month = $date;
            // jumlah hari dalam bulan
            $jml_hari = jumlah_hari($month);

            // =====================
            // LABEL TANGGAL
            // =====================
            $labels = [];
            for ($i = 1; $i <= $jml_hari; $i++) {
                $labels[] = str_pad($i, 2, '0', STR_PAD_LEFT);
            }

            // =====================
            // INIT DATA
            // =====================
            $fohData = $mohData = $pohData = [];
            $ppaData = $rshData = $shData = $uhData = [];

            $rawData = $this->energy->TripDaysCategoryBulk($url_akses, $month);
            $map = [];

            foreach ($rawData as $row) {
                $day = date('d', strtotime($row['day']));
                $map[$day][$row['type']] = (float)$row['total'];
            }

            // =====================
            // TABLE DATA
            // =====================
            $tableAvailability = [];
            $ph = 12; // jam operasional per hari

            foreach ($labels as $day) {

                $foh = $map[$day]['FOH'] ?? 0;
                $moh = $map[$day]['MOH'] ?? 0;
                $poh = $map[$day]['POH'] ?? 0;
                $ppa = $map[$day]['PPA'] ?? 0;
                $rsh = $map[$day]['RSH'] ?? 0;

                $uh = $foh + $moh + $poh;
                $ah = max($ph - $uh, 0);
                $sh = max($ah - $rsh, 0);

                // chart
                $fohData[] = $foh;
                $mohData[] = $moh;
                $pohData[] = $poh;
                $ppaData[] = $ppa;
                $rshData[] = $rsh;
                $uhData[]  = $uh;
                $shData[]  = $sh;

                // table
                $tableAvailability[] = [
                    'date' => $day . ' ' . date('M Y', strtotime($month . '-01')),
                    'foh'  => round($foh, 2),
                    'moh'  => round($moh, 2),
                    'poh'  => round($poh, 2),
                    'uh'   => round($uh, 2),
                    'rsh'  => round($rsh, 2),
                    'sh'   => round($sh, 2),
                ];
            }

            return $tableAvailability;
        } elseif ($filter == 'Annual') {
            $month_now = (int) date('m');

            $year = $date;

            $labels = range(1, 12);

            $fohData = $mohData = $pohData = [];
            $ppaData = $rshData = $shData = $uhData = [];

            // 🔹 TABLE
            $tableAvailability = [];

            $currentYear  = (int) date('Y');
            $currentMonth = (int) date('m');

            for ($i = 0; $i < count($labels); $i++) {

                $monthInt = (int)$labels[$i];
                $month    = str_pad($monthInt, 2, '0', STR_PAD_LEFT);
                $newMonth = $year . '-' . $month;

                // 🚫 BULAN BELUM TERJADI
                if ($year == $currentYear && $monthInt > $currentMonth) {
                    $shData[$i]  = 0;
                    $rshData[$i] = 0;
                    $uhData[$i]  = 0;

                    $tableAvailability[] = [
                        'date' => $month,
                        'foh'   => 0,
                        'moh'   => 0,
                        'poh'   => 0,
                        'uh'    => 0,
                        'rsh'   => 0,
                        'sh'    => 0,
                    ];
                    continue;
                }

                // === QUERY DATA ===
                $foh = (float)($this->energy->TripMonthCategory($url_akses, $newMonth, 'FOH')['total'] ?? 0);
                $moh = (float)($this->energy->TripMonthCategory($url_akses, $newMonth, 'MOH')['total'] ?? 0);
                $poh = (float)($this->energy->TripMonthCategory($url_akses, $newMonth, 'POH')['total'] ?? 0);
                $rsh = (float)($this->energy->TripMonthCategory($url_akses, $newMonth, 'RSH')['total'] ?? 0);

                $total_hari = jumlah_hari("$year-$month");

                $uh = $foh + $moh + $poh;
                $ph = 12 * $total_hari;
                $ah = max($ph - $uh, 0);
                $sh = max($ah - $rsh, 0);

                // chart
                $uhData[$i]  = $uh;
                $rshData[$i] = $rsh;
                $shData[$i]  = $sh;

                // table
                $tableAvailability[] = [
                    'date' => date('M Y', strtotime("$year-$month-01")),
                    'foh'   => round($foh, 2),
                    'moh'   => round($moh, 2),
                    'poh'   => round($poh, 2),
                    'uh'    => round($uh, 2),
                    'rsh'   => round($rsh, 2),
                    'sh'    => round($sh, 2),
                ];
            }

            $monthNames = [
                1  => 'Jan',
                2 => 'Feb',
                3 => 'Mar',
                4 => 'Apr',
                5  => 'Mei',
                6 => 'Jun',
                7 => 'Jul',
                8 => 'Aug',
                9  => 'Sep',
                10 => 'Oct',
                11 => 'Nov',
                12 => 'Dec',
            ];

            $labelText = array_map(fn($m) => $monthNames[$m], $labels);
            return $tableAvailability;
        } elseif ($filter == 'Daily') {

    $tableAvailability = [];

    $ph = 12; // tetap 12
    $startHour = 6;
    $endHour   = 18; // slot terakhir = 17:00 - 18:00

    // ambil semua trip yang relevan untuk hari itu
    $rows = $this->dbsmart->table('tb_trip')
        ->select('type, date, start_hours, end_hours')
        ->where('url_akses', $url_akses)
        ->whereIn('type', ['FOH', 'MOH', 'POH', 'PPA', 'RSH'])
        ->where('date', $date)
        ->get()
        ->getResultArray();

    for ($hour = $startHour; $hour < $endHour; $hour++) {

        $slotStart = strtotime($date . ' ' . sprintf('%02d:00:00', $hour));
        $slotEnd   = strtotime($date . ' ' . sprintf('%02d:00:00', $hour + 1));

        $foh = 0;
        $moh = 0;
        $poh = 0;
        $ppa = 0;
        $rsh = 0;

        foreach ($rows as $r) {
            $type = $r['type'] ?? null;

            if (!$type || empty($r['start_hours']) || empty($r['end_hours'])) {
                continue;
            }

            // gabungkan date + jam
            $tStart = strtotime($r['date'] . ' ' . $r['start_hours'] . ':00');
            $tEnd   = strtotime($r['date'] . ' ' . $r['end_hours'] . ':00');

            // fallback kalau format jam sudah ada detik
            if ($tStart === false) {
                $tStart = strtotime($r['date'] . ' ' . $r['start_hours']);
            }
            if ($tEnd === false) {
                $tEnd = strtotime($r['date'] . ' ' . $r['end_hours']);
            }

            if ($tStart === false || $tEnd === false) {
                continue;
            }

            // handle lintas hari
            if ($tEnd < $tStart) {
                $tEnd = strtotime('+1 day', $tEnd);
            }

            // hitung overlap dengan slot ini
            $overlapStart = max($tStart, $slotStart);
            $overlapEnd   = min($tEnd, $slotEnd);

            if ($overlapStart < $overlapEnd) {
                $outageSec   = $overlapEnd - $overlapStart;
                $outageHours = round($outageSec / 3600, 4);

                switch ($type) {
                    case 'FOH':
                        $foh += $outageHours;
                        break;
                    case 'MOH':
                        $moh += $outageHours;
                        break;
                    case 'POH':
                        $poh += $outageHours;
                        break;
                    case 'PPA':
                        $ppa += $outageHours;
                        break;
                    case 'RSH':
                        $rsh += $outageHours;
                        break;
                }
            }
        }

        $foh = round($foh, 2);
        $moh = round($moh, 2);
        $poh = round($poh, 2);
        $ppa = round($ppa, 2);
        $rsh = round($rsh, 2);

        $uh = round($foh + $moh + $poh, 2);
        $ah = $ph - $uh;
        $sh = round($ah - $rsh, 2);

        $tableAvailability[] = [
            'date' => sprintf('%02d:00 - %02d:00', $hour, $hour + 1),
            'foh'  => $foh,
            'moh'  => $moh,
            'poh'  => $poh,
            'uh'   => $uh,
            'rsh'  => $rsh,
            'sh'   => $sh,
        ];
    }

    return $tableAvailability;
}
    }

    private function systemPerformanceInsight($url_akses, $filter, $date)
    {
        if ($filter == 'Monthly') {
    
            $month = $date;
            if (strtotime($date) !== false) {
                $month = date('Y-m', strtotime($date));
            }
    
            $year = date('Y', strtotime($month));
    
            $energy = $this->energyMonth($url_akses, $month, 'all');
            $volexPotentials = $url_akses === self::VOLEX_URL
                ? $this->volexPotentialMonth($month)
                : null;
            $irradiance = $url_akses === self::VOLEX_URL
                ? []
                : $this->potentialsMonth($url_akses, $month);
    
            $project = $this->ProjectModel->getProjectByUrl($url_akses);
            $moduleEfficiencyFromTable = $this->ProjectModel->getModuleEfficiencyByProjectYear($url_akses, $year);
    
            $em = is_numeric($moduleEfficiencyFromTable)
                ? (float) $moduleEfficiencyFromTable
                : (float) ($project['efesiensi_modul'] ?? 0);
    
            $ma = (float) ($project['modul_area'] ?? 0);
    
            $jml_hari = jumlah_hari($month);
            $labels = [];
    
            for ($i = 1; $i <= $jml_hari; $i++) {
                $labels[] = str_pad($i, 2, '0', STR_PAD_LEFT);
            }
    
            $yieldData      = array_fill(0, count($labels), 0);
            $potentialsData = array_fill(0, count($labels), 0);
            $rawPotentialsData = array_fill(0, count($labels), 0.0);
    
            foreach ($energy as $e) {
                $day   = date('d', strtotime($e['date']));
                $index = array_search($day, $labels);
    
                if ($index !== false) {
                    $yieldData[$index] = round((float) ($e['energy_production'] ?? 0), 2);
                }
            }
    
            foreach (($url_akses === self::VOLEX_URL ? $volexPotentials : $irradiance) as $ct => $val) {
                $day   = date('d', strtotime($ct));
                $index = array_search($day, $labels);
    
                if ($index !== false) {
                    $rawPotential = $url_akses === self::VOLEX_URL
                        ? (float) $val
                        : (($ma * $em * (float) $val) / 1000);
                    $ep = round($rawPotential, 2);
                    $potentialsData[$index] = $ep;
                    $rawPotentialsData[$index] = $rawPotential;
                }
            }
    
            $prRef = $this->EnergyModel->getTargetPrYear($url_akses, $year);
            $targetPrValue = $prRef ? (float) $prRef['pr'] : 0;
    
            $actualPR = [];
            $targetPR = [];
    
            $todayDay = (int) date('d');
            $isThisMonth = ($month === date('Y-m'));
    
            foreach ($labels as $i => $label) {
                $day = (int) $label;
                $totalPot = $url_akses === self::VOLEX_URL
                    ? (float) $rawPotentialsData[$i]
                    : (float) $potentialsData[$i];
    
                if (!$isThisMonth || $day <= $todayDay) {
                    if ($totalPot > 0) {
                        $percentage = ($yieldData[$i] / $totalPot) * 100;
                        $actualPR[$i] = ($percentage > 150) ? 0 : round($percentage, 2);
                    } else {
                        $actualPR[$i] = 0;
                    }
    
                    $targetPR[$i] = $targetPrValue;
                } else {
                    $actualPR[$i] = null;
                    $targetPR[$i] = null;
                }
            }
    
            $actualPR = array_map(fn($v) => ($v !== null && $v < 0) ? 0 : $v, $actualPR);
            $targetPR = array_map(fn($v) => ($v !== null && $v < 0) ? 0 : $v, $targetPR);
    
            $tablePR = [];
    
            foreach ($labels as $i => $day) {
                $tablePR[] = [
                    'date'             => $day . ' ' . date('M Y', strtotime($month . '-01')),
                    'energy_delivered' => round((float) $yieldData[$i], 2),
                    'energy_potential' => round((float) $potentialsData[$i], 2),
                    'actual_pr'        => $actualPR[$i],
                    'target_pr'        => $targetPR[$i],
                ];
            }
    
            return $tablePR;
        }
    
        if ($filter == 'Annual') {
    
            $year = $date;
            if (preg_match('/^\d{4}$/', $date)) {
                $year = (int) $date;
            } elseif (strtotime($date) !== false) {
                $year = (int) date('Y', strtotime($date));
            }
    
            $currentYear  = (int) date('Y');
            $currentMonth = (int) date('n');
            $isThisYear   = ((int) $year === $currentYear);
    
            $irradiance = $this->potentialsYear($url_akses, $year);
    
            $project = $this->ProjectModel->getProjectByUrl($url_akses);
            $moduleEfficiencyFromTable = $this->ProjectModel->getModuleEfficiencyByProjectYear($url_akses, $year);
    
            $em = is_numeric($moduleEfficiencyFromTable)
                ? (float) $moduleEfficiencyFromTable
                : (float) ($project['efesiensi_modul'] ?? 0);
    
            $ma = (float) ($project['modul_area'] ?? 0);
    
            $labels = range(1, 12);
    
            $yieldData      = array_fill(0, 12, 0);
            $potentialsData = array_fill(0, 12, 0);
    
            $list_cluster = $this->ProjectModel->getClusterByProject($url_akses)->getResultArray();
    
            foreach ($list_cluster as $lc2) {
                $data2 = $this->energyYear($url_akses, $year, $lc2['id_cluster']);
    
                foreach ($data2 as $e) {
                    $monthNum = (int) $e['month'];
                    $index = array_search($monthNum, $labels);
    
                    if ($index !== false) {
                        $yieldData[$index] += (float) ($e['energy_production'] ?? 0);
                    }
                }
            }
    
            foreach ($irradiance as $month => $val) {
                $month = (int) $month;
                $index = array_search($month, $labels);
    
                if ($index !== false) {
                    $ep = round(($ma * $em * (float) $val) / 1000, 2);
                    $potentialsData[$index] = $ep;
                }
            }
    
            $prRef = $this->EnergyModel->getTargetPrYear($url_akses, $year);
            $targetPrValue = $prRef ? (float) $prRef['pr'] : 0;
    
            $monthNames = [
                1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
                5 => 'May', 6 => 'Jun', 7 => 'Jul', 8 => 'Aug',
                9 => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Dec',
            ];
    
            $actualPR = [];
            $targetPR = [];
    
            foreach ($labels as $i => $m) {
                if (!$isThisYear || $m <= $currentMonth) {
                    $totalPot = (float) $potentialsData[$i];
    
                    $actualPR[$i] = ($totalPot > 0)
                        ? round(($yieldData[$i] / $totalPot) * 100, 2)
                        : 0;
    
                    $targetPR[$i] = $targetPrValue;
                } else {
                    $actualPR[$i] = null;
                    $targetPR[$i] = null;
                }
            }
    
            $actualPR = array_map(fn($v) => ($v !== null && $v < 0) ? 0 : $v, $actualPR);
            $targetPR = array_map(fn($v) => ($v !== null && $v < 0) ? 0 : $v, $targetPR);
    
            $tablePR = [];
    
            foreach ($labels as $i => $monthNum) {
                $tablePR[] = [
                    'date'             => $monthNames[$monthNum] . ' ' . $year,
                    'energy_delivered' => round((float) $yieldData[$i], 2),
                    'energy_potential' => round((float) $potentialsData[$i], 2),
                    'actual_pr'        => $actualPR[$i],
                    'target_pr'        => $targetPR[$i],
                ];
            }
    
            return $tablePR;
        }
    
        if ($filter == 'Daily') {
    
            $date = date('Y-m-d', strtotime($date));
            $year = date('Y', strtotime($date));
        
            $irradiance = $this->EnergyModel->cuacaToday($url_akses, $date)->getResult();
            $list_cluster = $this->ProjectModel->getClusterByProject($url_akses)->getResultArray();
        
            $moduleEfficiencyFromTable = $this->ProjectModel
                ->getModuleEfficiencyByProjectYear($url_akses, $year);
        
            $prRef = $this->EnergyModel->getTargetPrYear($url_akses, $year);
            $targetPrValue = $prRef ? (float) $prRef['pr'] : 0;
        
            $labels = [];
            $energyDelivered = [];
            $energyPotential = [];
        
            for ($hour = 6; $hour <= 18; $hour++) {
                $labels[] = str_pad($hour, 2, '0', STR_PAD_LEFT) . '.00';
                $energyDelivered[] = 0;
                $energyPotential[] = 0;
            }
        
            foreach ($list_cluster as $lc) {
        
                $moduleEfficiency = is_numeric($moduleEfficiencyFromTable)
                    ? (float) $moduleEfficiencyFromTable
                    : (float) ($lc['efesiensi_modul'] ?? 0);
        
                $real_energy = $this->EnergyModel->realEnergyByDailyRealtimeMinute(
                    $url_akses,
                    $date,
                    $lc['id_cluster']
                );
        
                foreach ($real_energy as $ed) {
                    $hour = intval(date('H', strtotime($ed['time'])));
                    $index = $hour - 6;
        
                    if ($index >= 0 && $index < count($labels)) {
                        $ex = (float) $ed['last_ex'] - (float) $ed['first_ex'];
                        $im = (float) $ed['last_im'] - (float) $ed['first_im'];
                        $real = ($ex - $im) * (float) $ed['fkm_utama'];
        
                        $energyDelivered[$index] += $real;
                    }
                }
        
                foreach ($irradiance as $data) {
                    $hour = intval(date('H', strtotime($data->tgl . ' ' . $data->jam . ':00')));
                    $index = $hour - 6;
        
                    if ($index >= 0 && $index < count($labels)) {
                        $solarValue = (float) $data->solar;
                        $ep = ((float) $lc['modul_area'] * $moduleEfficiency * $solarValue) / 1000;
        
                        $energyPotential[$index] += round($ep, 2);
                    }
                }
            }
        
            $tablePR = [];
        
            foreach ($labels as $i => $label) {
                $delivered = round((float) $energyDelivered[$i], 2);
                $potential = round((float) $energyPotential[$i], 2);
        
                if ($potential > 0) {
                    $percentage = ($delivered / $potential) * 100;
                    $actualPr = ($percentage > 150) ? 0 : round($percentage, 2);
                } else {
                    $actualPr = 0;
                }
        
                if ($actualPr < 0) {
                    $actualPr = 0;
                }
        
                $targetPr = ($targetPrValue < 0) ? 0 : $targetPrValue;
        
                $tablePR[] = [
                    'date'             => $date . ' ' . $label,
                    'energy_delivered' => $delivered,
                    'energy_potential' => $potential,
                    'actual_pr'        => $actualPr,
                    'target_pr'        => $targetPr,
                ];
            }
        
            return $tablePR;
        }
    
        return [];
    }
//     private function energyTracker($url_akses, $filter, $date)
// {
//     if ($filter == 'Annual') {
//         $year_now  = (int) date('Y');
//         $month_now = (int) date('n');

//         $year = preg_match('/^\d{4}$/', $date)
//             ? (int) $date
//             : (int) date('Y', strtotime($date));

//         // =============================
//         // Ambil data
//         // =============================
//         $irradiance = $this->potentialsYear($url_akses, $year);
//         $target     = $this->energy->targetYear($url_akses, $year);

//         // =============================
//         // Labels bulan (SELALU 12 bulan, samakan chart)
//         // =============================
//         $labels = range(1, 12);

//         // =============================
//         // Init dataset dengan null untuk future month
//         // =============================
//         $yieldData         = [];
//         $potentialsData    = [];
//         $companyTargetData = [];

//         foreach ($labels as $m) {
//             if ($year < $year_now || ($year == $year_now && $m <= $month_now)) {
//                 $initialValue = 0;
//             } else {
//                 $initialValue = null;
//             }

//             $yieldData[]         = $initialValue;
//             $potentialsData[]    = $initialValue;
//             $companyTargetData[] = $initialValue;
//         }

//         // =============================
//         // ENERGY PRODUCTION
//         // =============================
//         $list_cluster = $this->ProjectModel->getClusterByProject($url_akses)->getResultArray();

//         foreach ($list_cluster as $lc2) {
//             $data2 = $this->energyYear($url_akses, $year, $lc2['id_cluster']);

//             foreach ($data2 as $e) {
//                 $formattedDate = (int) $e['month'];
//                 $index = array_search($formattedDate, $labels);

//                 if ($index !== false && $yieldData[$index] !== null) {
//                     $month2digit = str_pad($formattedDate, 2, '0', STR_PAD_LEFT);
//                     $month_konverter = "{$year}-{$month2digit}";

//                     $cek_offset = energyOffsetMonth($month_konverter, $url_akses, $lc2['id_cluster']);

//                     if ($cek_offset === false) {
//                         $ex = round((float)$e['last_ex'], 2) - round((float)$e['first_ex'], 2);
//                         $im = round((float)$e['last_im'], 2) - round((float)$e['first_im'], 2);
//                         $real = ($ex - $im) * (float)$e['fkm_utama'];
//                     } else {
//                         $real = (float)$cek_offset['real'] * (float)$e['fkm_utama'];
//                     }

//                     $yieldData[$index] += round($real, 2);
//                 }
//             }
//         }

//         // =============================
//         // ENERGY POTENTIAL
//         // =============================
//         $moduleEfficiencyFromTable = $this->ProjectModel->getModuleEfficiencyByProjectYear($url_akses, $year);

//         foreach ($irradiance as $month => $val) {
//             $month = (int) $month;
//             $index = array_search($month, $labels);

//             if ($index !== false && $potentialsData[$index] !== null) {
//                 foreach ($list_cluster as $lc2) {
//                     $ma = (float) ($lc2['modul_area'] ?? 0);
//                     $em = is_numeric($moduleEfficiencyFromTable)
//                         ? (float) $moduleEfficiencyFromTable
//                         : (float) ($lc2['efesiensi_modul'] ?? 0);

//                     $ep = round(($ma * $em * (float)$val) / 1000, 2);
//                     $potentialsData[$index] += $ep;
//                 }
//             }
//         }

//         // =============================
//         // ENERGY TARGET (COMPANY)
//         // =============================
//         foreach ($target as $t) {
//             $month = (int) $t['month'];
//             $index = array_search($month, $labels);

//             if ($index !== false && $companyTargetData[$index] !== null) {
//                 $companyTargetData[$index] = round((float)$t['company_target'], 2);
//             }
//         }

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

//         $tableEnergy = [];

//         foreach ($labels as $i => $monthNum) {
//             $monthName = $monthNames[$monthNum] ?? $monthNum;
//             $tableEnergy[] = [
//                 'time'             => "$monthName {$year}",
//                 'energy_delivered' => $yieldData[$i] !== null ? round($yieldData[$i], 2) : null,
//                 'energy_potential' => $potentialsData[$i] !== null ? round($potentialsData[$i], 2) : null,
//                 'energy_target'    => $companyTargetData[$i] !== null ? round($companyTargetData[$i], 2) : null,
//             ];
//         }

//         return $tableEnergy;

//     } elseif ($filter == 'Monthly') {

//         $month = $date;

//         $energy     = $this->energyMonth($url_akses, $month, 'all');
//         $irradiance = $this->potentialsMonth($url_akses, $month);
//         $target     = $this->energy->targetMonth($url_akses, $month);

//         // =============================
//         // Generate LABEL (tanggal)
//         // =============================
//         $jml_hari = jumlah_hari($month);
//         $labels = [];
//         for ($i = 1; $i <= $jml_hari; $i++) {
//             $labels[] = str_pad($i, 2, '0', STR_PAD_LEFT);
//         }

//         // =============================
//         // Init dataset: samakan chart
//         // future day bulan ini = null
//         // =============================
//         $yieldData         = [];
//         $potentialsData    = [];
//         $plnTarget100Data  = [];
//         $companyTargetData = [];

//         $todayDay   = (int) date('d');
//         $todayMonth = date('Y-m');

//         foreach ($labels as $label) {
//             $dayVal = (int)$label;

//             if ($month == $todayMonth && $dayVal > $todayDay) {
//                 $defaultValue = null;
//             } else {
//                 $defaultValue = 0;
//             }

//             $yieldData[]         = $defaultValue;
//             $potentialsData[]    = $defaultValue;
//             $plnTarget100Data[]  = $defaultValue;
//             $companyTargetData[] = $defaultValue;
//         }

//         // =============================
//         // ENERGY PRODUCTION
//         // =============================
//         foreach ($energy as $e) {
//             $day   = date('d', strtotime($e['date']));
//             $index = array_search($day, $labels);

//             if ($index !== false && $yieldData[$index] !== null) {
//                 $ex   = round((float)$e['last_ex'], 2) - round((float)$e['first_ex'], 2);
//                 $im   = round((float)$e['last_im'], 2) - round((float)$e['first_im'], 2);
//                 $real = round(($ex - $im) * (float)$e['fkm_utama'], 2);

//                 $yieldData[$index] = $real;
//             }
//         }

//         // =============================
//         // ENERGY POTENTIAL
//         // =============================
//         $year = (int) substr($month, 0, 4);
//         $list_cluster = $this->ProjectModel->getClusterByProject($url_akses)->getResultArray();
//         $moduleEfficiencyFromTable = $this->ProjectModel->getModuleEfficiencyByProjectYear($url_akses, $year);

//         foreach ($irradiance as $ct => $val) {
//             $day   = date('d', strtotime($ct));
//             $index = array_search($day, $labels);

//             if ($index !== false && $potentialsData[$index] !== null) {
//                 foreach ($list_cluster as $lc2) {
//                     $ma = (float) ($lc2['modul_area'] ?? 0);
//                     $em = is_numeric($moduleEfficiencyFromTable)
//                         ? (float) $moduleEfficiencyFromTable
//                         : (float) ($lc2['efesiensi_modul'] ?? 0);

//                     $ep = round(($ma * $em * (float)$val) / 1000, 2);
//                     $potentialsData[$index] += $ep;
//                 }
//             }
//         }

//         // =============================
//         // TARGET
//         // =============================
//         foreach ($target as $t) {
//             $day   = date('d', strtotime($t['tahun']));
//             $index = array_search($day, $labels);

//             if ($index !== false && $companyTargetData[$index] !== null) {
//                 $plnTarget100Data[$index]  = round((float)$t['pln_target'], 2);
//                 $companyTargetData[$index] = round((float)$t['company_target'], 2);
//             }
//         }

//         $tableEnergy = [];

//         foreach ($labels as $i => $label) {
//             $tableEnergy[] = [
//                 'time'             => $label . ' ' . date('M Y', strtotime($month . '-01')),
//                 'energy_delivered' => $yieldData[$i] !== null ? round($yieldData[$i], 2) : null,
//                 'energy_potential' => $potentialsData[$i] !== null ? round($potentialsData[$i], 2) : null,
//                 'pln_target'       => $plnTarget100Data[$i] !== null ? round($plnTarget100Data[$i], 2) : null,
//                 'company_target'   => $companyTargetData[$i] !== null ? round($companyTargetData[$i], 2) : null,
//             ];
//         }

//         return $tableEnergy;

//     } elseif ($filter == 'Daily') {

//         $irradiance = $this->energy->cuacaToday($url_akses, $date)->getResultArray();
//         $list_cluster = $this->ProjectModel->getClusterByProject($url_akses)->getResultArray();
//         $year = (int) date('Y', strtotime($date));

//         $moduleEfficiencyFromTable = $this->ProjectModel
//             ->getModuleEfficiencyByProjectYear($url_akses, $year);

//         $labels = [];
//         $energyDelivered = [];
//         $energyPotential = [];

//         for ($hour = 6; $hour <= 18; $hour++) {
//             $labels[] = str_pad($hour, 2, '0', STR_PAD_LEFT) . '.00';
//             $energyDelivered[] = 0;
//             $energyPotential[] = 0;
//         }

//         foreach ($list_cluster as $lc) {
//             $real_energy = $this->energy->realEnergyByDailyRealtimeMinute($url_akses, $date, $lc['id_cluster']);

//             foreach ($real_energy as $ed) {
//                 $hour = intval(date('H', strtotime($ed['time'])));
//                 $index = $hour - 6;

//                 if ($index >= 0 && $index < count($labels)) {
//                     $ex = (float)$ed['last_ex'] - (float)$ed['first_ex'];
//                     $im = (float)$ed['last_im'] - (float)$ed['first_im'];
//                     $real = ($ex - $im) * (float)$ed['fkm_utama'];

//                     $energyDelivered[$index] += $real;
//                 }
//             }

//             foreach ($irradiance as $data) {
//                 $hour = intval(date('H', strtotime($data['tgl'] . ' ' . $data['jam'] . ':00')));
//                 $index = $hour - 6;

//                 if ($index >= 0 && $index < count($labels)) {
//                     $solar_value = (float)$data['solar'];

//                     $moduleEfficiency = is_numeric($moduleEfficiencyFromTable)
//                         ? (float)$moduleEfficiencyFromTable
//                         : (float)($lc['efesiensi_modul'] ?? 0);

//                     $ep = ((float)$lc['modul_area'] * $moduleEfficiency * $solar_value) / 1000;
//                     $energyPotential[$index] += round($ep, 2);
//                 }
//             }
//         }

//         $tableEnergy = [];

//         foreach ($labels as $i => $label) {
//             $tableEnergy[] = [
//                 'time'              => $date . ' ' . $label,
//                 'energy_delivered'  => round($energyDelivered[$i], 2),
//                 'energy_potential'  => round($energyPotential[$i], 2),
//             ];
//         }

//         return $tableEnergy;
//     }
// }

private function energyTracker($url_akses, $filter, $date)
{
    if ($filter == 'Monthly') {

        $month = $date;
        if (strtotime($date) !== false) {
            $month = date('Y-m', strtotime($date));
        }

        $energy = $this->energyMonth($url_akses, $month, 'all');
        $volexPotentials = $url_akses === self::VOLEX_URL
            ? $this->volexPotentialMonth($month)
            : null;
        $irradiance = $url_akses === self::VOLEX_URL
            ? []
            : $this->potentialsMonth($url_akses, $month);
        $target     = $this->EnergyModel->targetMonth($url_akses, $month);

        $year = date('Y', strtotime($month));
        $moduleEfficiencyFromTable = $this->ProjectModel->getModuleEfficiencyByProjectYear($url_akses, $year);

        $project = $this->ProjectModel->getProjectByUrl($url_akses);
        $em = is_numeric($moduleEfficiencyFromTable)
            ? (float) $moduleEfficiencyFromTable
            : (float) ($project['efesiensi_modul'] ?? 0);

        $ma = (float) ($project['modul_area'] ?? 0);

        $jml_hari = jumlah_hari($month);
        $labels = [];
        for ($i = 1; $i <= $jml_hari; $i++) {
            $labels[] = str_pad($i, 2, '0', STR_PAD_LEFT);
        }

        $today_day   = (int) date('d');
        $today_month = date('Y-m');

        $yieldData         = [];
        $potentialsData    = [];
        $plnTarget100Data  = [];
        $companyTargetData = [];

        foreach ($labels as $label) {
            $day_val = (int) $label;

            $defaultValue = ($month == $today_month && $day_val > $today_day)
                ? null
                : 0;

            $yieldData[]         = $defaultValue;
            $potentialsData[]    = $defaultValue;
            $plnTarget100Data[]  = $defaultValue;
            $companyTargetData[] = $defaultValue;
        }

        foreach ($energy as $e) {
            $formattedDate = date('d', strtotime($e['date']));
            $index = array_search($formattedDate, $labels);

            if ($index !== false && $yieldData[$index] !== null) {
                $yieldData[$index] = round((float) ($e['energy_production'] ?? 0), 2);
            }
        }

        foreach (($url_akses === self::VOLEX_URL ? $volexPotentials : $irradiance) as $ct => $val) {
            $day = date('d', strtotime($ct));
            $index = array_search($day, $labels);

            if ($index !== false && $potentialsData[$index] !== null) {
                $ep = $url_akses === self::VOLEX_URL
                    ? round((float) $val, 2)
                    : round(($ma * $em * (float) $val) / 1000, 2);
                $potentialsData[$index] = $ep;
            }
        }

        foreach ($target as $t) {
            $day = date('d', strtotime($t['tahun']));
            $index = array_search($day, $labels);

            if ($index !== false && $companyTargetData[$index] !== null) {
                $plnTarget100Data[$index]  = round((float) ($t['pln_target'] ?? 0), 2);
                $companyTargetData[$index] = round((float) ($t['company_target'] ?? 0), 2);
            }
        }

        $tableEnergy = [];

        foreach ($labels as $i => $label) {
            $tableEnergy[] = [
                'time'             => $label . ' ' . date('M Y', strtotime($month . '-01')),
                'energy_delivered' => $yieldData[$i] !== null ? round($yieldData[$i], 2) : null,
                'energy_potential' => $potentialsData[$i] !== null ? round($potentialsData[$i], 2) : null,
                'pln_target'       => $plnTarget100Data[$i] !== null ? round($plnTarget100Data[$i], 2) : null,
                'company_target'   => $companyTargetData[$i] !== null ? round($companyTargetData[$i], 2) : null,
            ];
        }

        return $tableEnergy;
    }

    if ($filter == 'Annual') {

        $year = $date;
        if (preg_match('/^\d{4}$/', $date)) {
            $year = (int) $date;
        } elseif (strtotime($date) !== false) {
            $year = (int) date('Y', strtotime($date));
        }

        $year_now  = (int) date('Y');
        $month_now = (int) date('n');

        $irradiance = $this->potentialsYear($url_akses, $year);
        $target     = $this->EnergyModel->targetYear($url_akses, $year);

        $project = $this->ProjectModel->getProjectByUrl($url_akses);
        $moduleEfficiencyFromTable = $this->ProjectModel->getModuleEfficiencyByProjectYear($url_akses, $year);

        $em = is_numeric($moduleEfficiencyFromTable)
            ? (float) $moduleEfficiencyFromTable
            : (float) ($project['efesiensi_modul'] ?? 0);

        $ma = (float) ($project['modul_area'] ?? 0);

        $labels = range(1, 12);

        $yieldData = [];
        $potentialsData = [];
        $companyTargetData = [];

        foreach ($labels as $m) {
            if ($year < $year_now || ($year == $year_now && $m <= $month_now)) {
                $initialValue = 0;
            } else {
                $initialValue = null;
            }

            $yieldData[] = $initialValue;
            $potentialsData[] = $initialValue;
            $companyTargetData[] = $initialValue;
        }

        $list_cluster = $this->ProjectModel->getClusterByProject($url_akses)->getResultArray();

        foreach ($list_cluster as $lc2) {
            $energy = $this->energyYear($url_akses, $year, $lc2['id_cluster']);

            foreach ($energy as $e) {
                $formattedDate = (int) $e['month'];
                $index = array_search($formattedDate, $labels);

                if ($index !== false && $yieldData[$index] !== null) {
                    // disamakan dengan chart: pakai energy_production
                    $yieldData[$index] = round((float) ($e['energy_production'] ?? 0), 2);
                }
            }
        }

        foreach ($irradiance as $ct => $val) {
            $index = array_search((int) $ct, $labels);

            if ($index !== false && $potentialsData[$index] !== null) {
                $ep = ($ma * $em * (float) $val) / 1000;
                $potentialsData[$index] = round($ep, 2);
            }
        }

        foreach ($target as $t) {
            $m_target = (int) $t['month'];
            $index = array_search($m_target, $labels);

            if ($index !== false && $companyTargetData[$index] !== null) {
                $companyTargetData[$index] = round((float) ($t['company_target'] ?? 0), 2);
            }
        }

        $monthNames = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'May', 6 => 'Jun', 7 => 'Jul', 8 => 'Aug',
            9 => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Dec'
        ];

        $tableEnergy = [];

        foreach ($labels as $i => $monthNum) {
            $tableEnergy[] = [
                'time'             => ($monthNames[$monthNum] ?? $monthNum) . ' ' . $year,
                'energy_delivered' => $yieldData[$i] !== null ? round($yieldData[$i], 2) : null,
                'energy_potential' => $potentialsData[$i] !== null ? round($potentialsData[$i], 2) : null,
                'company_target'   => $companyTargetData[$i] !== null ? round($companyTargetData[$i], 2) : null,
                'energy_target'    => $companyTargetData[$i] !== null ? round($companyTargetData[$i], 2) : null,
            ];
        }

        return $tableEnergy;
    }

    if ($filter == 'Daily') {

        $date = date('Y-m-d', strtotime($date));
        $year = date('Y', strtotime($date));

        $irradiance = $this->EnergyModel->cuacaToday($url_akses, $date)->getResult();
        $list_cluster = $this->ProjectModel->getClusterByProject($url_akses)->getResultArray();

        $moduleEfficiencyFromTable = $this->ProjectModel
            ->getModuleEfficiencyByProjectYear($url_akses, $year);

        $labels = [];
        $energyDelivered = [];
        $energyPotential = [];

        for ($hour = 6; $hour <= 18; $hour++) {
            $labels[] = str_pad($hour, 2, '0', STR_PAD_LEFT) . '.00';
            $energyDelivered[] = 0;
            $energyPotential[] = 0;
        }

        foreach ($list_cluster as $lc) {

            $moduleEfficiency = is_numeric($moduleEfficiencyFromTable)
                ? (float) $moduleEfficiencyFromTable
                : (float) ($lc['efesiensi_modul'] ?? 0);

            $real_energy = $this->EnergyModel->realEnergyByDailyRealtimeMinute(
                $url_akses,
                $date,
                $lc['id_cluster']
            );

            foreach ($real_energy as $ed) {
                $hour = intval(date('H', strtotime($ed['time'])));
                $index = $hour - 6;

                if ($index >= 0 && $index < count($labels)) {
                    $ex = (float) $ed['last_ex'] - (float) $ed['first_ex'];
                    $im = (float) $ed['last_im'] - (float) $ed['first_im'];
                    $real = ($ex - $im) * (float) $ed['fkm_utama'];

                    $energyDelivered[$index] += $real;
                }
            }

            foreach ($irradiance as $data) {
                $hour = intval(date('H', strtotime($data->tgl . ' ' . $data->jam . ':00')));
                $index = $hour - 6;

                if ($index >= 0 && $index < count($labels)) {
                    $solar_value = (float) $data->solar;
                    $ep = ((float) $lc['modul_area'] * $moduleEfficiency * $solar_value) / 1000;

                    $energyPotential[$index] += round($ep, 2);
                }
            }
        }

        $tableEnergy = [];

        foreach ($labels as $i => $label) {
            $tableEnergy[] = [
                'time'             => $date . ' ' . $label,
                'energy_delivered' => round($energyDelivered[$i], 2),
                'energy_potential' => round($energyPotential[$i], 2),
            ];
        }

        return $tableEnergy;
    }

    return [];
}
    private function weatherForecast($url_akses, $filter, $date)
    {
        if ($filter === 'Annual') {

            $year_now   = date('Y');
            $month_now  = date('n');

            if ($date != $year_now) {
                $year = $date;
                $month_now = 12;
            } else {
                $year = $year_now;
            }

            // =============================
            // LABEL BULAN
            // =============================
            $labels = range(1, $month_now);

            $tempData = array_fill(0, count($labels), 0);

            // =============================
            // QUERY DATA
            // =============================
            $weather = $this->dbsmart->query("
            SELECT 
                MONTH(local_datetime) as month,
                AVG(temprature) as avg_temp
            FROM tbl_weather_forecast
            WHERE url_akses = ?
            AND YEAR(local_datetime) = ?
            GROUP BY MONTH(local_datetime)
            ORDER BY MONTH(local_datetime)
        ", [$url_akses, $year])->getResultArray();

            foreach ($weather as $w) {
                $index = array_search((int)$w['month'], $labels);
                if ($index !== false) {
                    $tempData[$index] = round($w['avg_temp'], 2);
                }
            }

            $monthNames = [
                1 => 'Jan',
                2 => 'Feb',
                3 => 'Mar',
                4 => 'Apr',
                5 => 'Mei',
                6 => 'Jun',
                7 => 'Jul',
                8 => 'Aug',
                9 => 'Sep',
                10 => 'Oct',
                11 => 'Nov',
                12 => 'Dec'
            ];

            $tableWeather = [];

            foreach ($labels as $i => $m) {
                $tableWeather[] = [
                    'time'        => $monthNames[$m] . ' ' . $year,
                    'temprature' => $tempData[$i],
                ];
            }

            return $tableWeather;
        } elseif ($filter === 'Monthly') {

            $month = $date;
            $jml_hari = jumlah_hari($month);

            // =============================
            // LABEL TANGGAL
            // =============================
            $labels = [];
            for ($i = 1; $i <= $jml_hari; $i++) {
                $labels[] = str_pad($i, 2, '0', STR_PAD_LEFT);
            }

            $tempData = array_fill(0, count($labels), 0);

            // =============================
            // QUERY DATA
            // =============================
            $weather = $this->dbsmart->query("
            SELECT 
                DATE(local_datetime) as date,
                AVG(temprature) as avg_temp
            FROM tbl_weather_forecast
            WHERE url_akses = ?
            AND DATE_FORMAT(local_datetime, '%Y-%m') = ?
            GROUP BY DATE(local_datetime)
            ORDER BY DATE(local_datetime)
        ", [$url_akses, $month])->getResultArray();

            foreach ($weather as $w) {
                $day = date('d', strtotime($w['date']));
                $index = array_search($day, $labels);

                if ($index !== false) {
                    $tempData[$index] = round($w['avg_temp'], 2);
                }
            }

            $tableWeather = [];

            foreach ($labels as $i => $d) {
                $tableWeather[] = [
                    'time'        => $d . ' ' . date('M Y', strtotime($month . '-01')),
                    'temprature' => $tempData[$i],
                ];
            }

            return $tableWeather;
        } elseif ($filter === 'Daily') {

            // =============================
            // FIX JAM 06.00 - 18.00
            // =============================
            $labels = [];
            $tempData = [];

            for ($hour = 6; $hour <= 18; $hour++) {
                $labels[] = str_pad($hour, 2, '0', STR_PAD_LEFT) . '.00';
                $tempData[] = 0;
            }

            // =============================
            // QUERY DATA
            // =============================
            $weather = $this->dbsmart->query("
            SELECT 
                HOUR(local_datetime) as hour,
                AVG(temprature) as avg_temp
            FROM tbl_weather_forecast
            WHERE url_akses = ?
            AND DATE(local_datetime) = ?
            GROUP BY HOUR(local_datetime)
            ORDER BY HOUR(local_datetime)
        ", [$url_akses, $date])->getResultArray();

            foreach ($weather as $w) {
                $index = (int)$w['hour'] - 6;
                if ($index >= 0 && $index < count($labels)) {
                    $tempData[$index] = round($w['avg_temp'], 2);
                }
            }

            $tableWeather = [];

            foreach ($labels as $i => $label) {
                $tableWeather[] = [
                    'time'        => $label,
                    'temprature' => $tempData[$i],
                ];
            }

            return $tableWeather;
        }

        return [];
    }


//     private function systemAvailabilityTracker($url_akses, $filter, $date)
//     {
//         if ($filter == 'Monthly') {


//             $month = $date;

//             $year  = (int)substr($month, 0, 4);
//             $bulan = (int)substr($month, 5, 2);

//             $downtimeRaw = $this->DashboardModel->getTotalDownHours($url_akses, 'monthly', $month);

//             // map downtime per tanggal
//             $map = [];
//             foreach ($downtimeRaw as $row) {
//                 $day = date('d', strtotime($row['period']));
//                 $map[$day] = (float)$row['downtime_hour'];
//             }

//             $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $bulan, $year);

//             $labels   = [];
//             $downtime = [];
//             $efor     = [];
//             $eaf      = [];

//             $periodeHours = 12; // jam operasional per hari

//             for ($i = 1; $i <= $daysInMonth; $i++) {
//                 $day = str_pad($i, 2, '0', STR_PAD_LEFT);
//                 $dt  = $map[$day] ?? 0;

//                 $labels[]   = $day;
//                 $downtime[] = round($dt, 2);

//                 if ($periodeHours > 0) {
//                     $efor[] = round(($dt / 12) * 100, 2);
//                     $eaf[]  = round((($periodeHours - $dt) / $periodeHours) * 100, 2);
//                 } else {
//                     $efor[] = 0;
//                     $eaf[]  = 100;
//                 }
//             }
//             $tableDowntime = [];

//             for ($i = 1; $i <= $daysInMonth; $i++) {
//                 $day = str_pad($i, 2, '0', STR_PAD_LEFT);
//                 $dt  = $map[$day] ?? 0;

//                 $eforValue = round(($dt / $periodeHours) * 100, 2);
//                 $eafValue  = round((($periodeHours - $dt) / $periodeHours) * 100, 2);

//                 $tableDowntime[] = [
//                     'date'      => $day . ' ' . date('M Y', strtotime($month . '-01')), // misal: 01 Jan 2026
//                     'downtime'  => round($dt, 2),
//                     'efor'      => $eforValue,
//                     'eaf'       => $eafValue,
//                 ];
//             }

//             return $tableDowntime;
//         } elseif ($filter == 'Annual') {
//             $year = $date;

//             $downtimeRaw = $this->DashboardModel->getTotalDownHours($url_akses, 'yearly', $year);

//             // map downtime per bulan
//             $map = [];
//             foreach ($downtimeRaw as $row) {
//                 $map[(int)$row['period']] = (float)$row['downtime_hour'];
//             }

//             $labels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
//             $downtime = [];
//             $efor = [];
//             $eaf = [];

//             for ($m = 1; $m <= 12; $m++) {

//                 $daysInMonth  = cal_days_in_month(CAL_GREGORIAN, $m, $year);
//                 $periodeHours = $daysInMonth * 12;

//                 $dt = $map[$m] ?? 0;

//                 $downtime[] = round($dt, 2);

//                 if ($periodeHours > 0) {
//                     $efor[] = round(($dt / $periodeHours) * 100, 2);
//                     $eaf[]  = round((($periodeHours - $dt) / $periodeHours) * 100, 2);
//                 } else {
//                     $efor[] = 0;
//                     $eaf[]  = 100;
//                 }
//             }



//             $tableData = [];

//             for ($i = 0; $i < 12; $i++) {
//                 $tableData[] = [
//                     'date'     => $labels[$i],       // Jan, Feb, dst
//                     'downtime'  => $downtime[$i],     // total downtime per bulan
//                     'efor'      => $efor[$i],         // % forced outage rate
//                     'eaf'       => $eaf[$i],          // % availability
//                 ];
//             }
//             return $tableData;
//         } elseif ($filter === 'Daily') {
//     $trips = $this->getTripDaily($url_akses, $date);

//     $tableDowntime = [];

//     $periodeHours = 12;
//     $startHour = 5;
//     $endHour   = 18;

//     for ($hour = $startHour; $hour <= $endHour; $hour++) {

//         $slotStart = strtotime("$date " . sprintf('%02d:00:00', $hour));
//         $slotEnd   = strtotime("$date " . sprintf('%02d:00:00', $hour + 1));

//         $dt = 0;

//         foreach ($trips as $trip) {

//             if (empty($trip['start_hours']) || empty($trip['end_hours'])) {
//                 continue;
//             }

//             // gabungkan dengan tanggal report
//             $tripStart = strtotime($date . ' ' . $trip['start_hours']);
//             $tripEnd   = strtotime($date . ' ' . $trip['end_hours']);

//             // fallback kalau format jam belum ada detik
//             if ($tripStart === false) {
//                 $tripStart = strtotime($date . ' ' . $trip['start_hours'] . ':00');
//             }
//             if ($tripEnd === false) {
//                 $tripEnd = strtotime($date . ' ' . $trip['end_hours'] . ':00');
//             }

//             if ($tripStart === false || $tripEnd === false) {
//                 continue;
//             }

//             // handle lintas hari
//             if ($tripEnd < $tripStart) {
//                 $tripEnd = strtotime('+1 day', $tripEnd);
//             }

//             // cek overlap
//             if ($tripStart < $slotEnd && $tripEnd > $slotStart) {
//                 $dt = 1;
//                 break;
//             }
//         }

//         $eforValue = round(($dt / $periodeHours) * 100, 2);
//         $eafValue  = round((($periodeHours - $dt) / $periodeHours) * 100, 2);

//         $tableDowntime[] = [
//             'date'      => sprintf('%s %02d:00', date('d M Y', strtotime($date)), $hour),
//             'downtime'  => $dt,
//             'efor'      => $eforValue,
//             'eaf'       => $eafValue,
//         ];
//     }

//     return $tableDowntime;
// }
//     }
private function systemAvailabilityTracker($url_akses, $filter, $date)
{
    if ($filter == 'Monthly') {

        $month = $date;

        $year  = (int) substr($month, 0, 4);
        $bulan = (int) substr($month, 5, 2);

        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $bulan, $year);

        $periodeHours = 12;
        $tableDowntime = [];

        for ($i = 1; $i <= $daysInMonth; $i++) {

            $day = str_pad($i, 2, '0', STR_PAD_LEFT);
            $dateDay = $month . '-' . $day;

            $foh = $this->EnergyModel->TripDaysCategory($url_akses, $dateDay, 'FOH')['total'] ?? 0;
            $moh = $this->EnergyModel->TripDaysCategory($url_akses, $dateDay, 'MOH')['total'] ?? 0;
            $poh = $this->EnergyModel->TripDaysCategory($url_akses, $dateDay, 'POH')['total'] ?? 0;

            $dt = (float)$foh + (float)$moh + (float)$poh;

            // clamp untuk rate, supaya tidak >100 / minus
            $dtRate = min(max($dt, 0), $periodeHours);
            $ah = max($periodeHours - $dtRate, 0);

            $eforValue = ($periodeHours > 0) ? round(($dtRate / $periodeHours) * 100, 2) : 0;
            $eafValue  = ($periodeHours > 0) ? round(($ah / $periodeHours) * 100, 2) : 100;

            $tableDowntime[] = [
                'date'     => $day . ' ' . date('M Y', strtotime($month . '-01')),
                'downtime' => round($dtRate, 2),
                'efor'     => $eforValue,
                'eaf'      => $eafValue,
            ];
        }

        return $tableDowntime;

    } elseif ($filter == 'Annual') {

        $year = (int) $date;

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

            $dtRate = min(max($dt, 0), $periodeHours);
            $ah = max($periodeHours - $dtRate, 0);

            $eforValue = ($periodeHours > 0) ? round(($dtRate / $periodeHours) * 100, 2) : 0;
            $eafValue  = ($periodeHours > 0) ? round(($ah / $periodeHours) * 100, 2) : 100;

            $tableData[] = [
                'date'     => $labels[$m - 1],
                'downtime' => round($dtRate, 2),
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

                $overlapStart = max($tripStart, $slotStart);
                $overlapEnd   = min($tripEnd, $slotEnd);

                if ($overlapStart < $overlapEnd) {
                    $dt += ($overlapEnd - $overlapStart) / 3600;
                }
            }

            // max 1 jam per slot
            $dt = min($dt, 1);
            $dt = round($dt, 2);

            $dtRate = min(max($dt, 0), $periodeHours);
            $ah = max($periodeHours - $dtRate, 0);

            $eforValue = ($periodeHours > 0) ? round(($dtRate / $periodeHours) * 100, 2) : 0;
            $eafValue  = ($periodeHours > 0) ? round(($ah / $periodeHours) * 100, 2) : 100;

            $tableDowntime[] = [
                'date'     => sprintf('%s %02d:00', date('d M Y', strtotime($date)), $hour),
                'downtime' => $dtRate,
                'efor'     => $eforValue,
                'eaf'      => $eafValue,
            ];
        }

        return $tableDowntime;
    }
}

    private function systemReliabilityTracker($url_akses, $filter, $date)
    {
        if ($filter == 'Monthly') {

    $month = $date;
    if (strtotime($date) !== false) {
        $month = date('Y-m', strtotime($date));
    }

    $jml_hari = jumlah_hari($month);

    $labelsR = [];
    for ($i = 1; $i <= $jml_hari; $i++) {
        $labelsR[] = str_pad($i, 2, '0', STR_PAD_LEFT);
    }

    $rawData = $this->energy->getSystemReliabilityRaw($url_akses, $month, 'all');

    $currentYearMonth = date('Y-m');
    $currentDay = (int) date('d');

    $taData          = array_fill(0, $jml_hari, null);
    $failureData     = array_fill(0, $jml_hari, null);
    $reliabilityData = array_fill(0, $jml_hari, null);
    $outageData      = array_fill(0, $jml_hari, null);

    // default sama seperti chart
    for ($i = 1; $i <= $jml_hari; $i++) {
        if ($month < $currentYearMonth || ($month === $currentYearMonth && $i <= $currentDay)) {
            $periodHours = 12;
            $uptime      = $periodHours;
            $ta          = ($periodHours > 0) ? ($uptime / $periodHours) * 100 : 0;
            $reliability = 100;

            $taData[$i - 1]          = round($ta, 2);
            $failureData[$i - 1]     = 0;
            $reliabilityData[$i - 1] = round($reliability, 2);
            $outageData[$i - 1]      = 0;
        }
    }

    if (!empty($rawData)) {
        foreach ($rawData as $row) {

            $dayNum   = (int) date('d', strtotime($row['period']));
            $dayIndex = $dayNum - 1;

            if ($month === $currentYearMonth && $dayNum > $currentDay) {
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

            $periodHours = 12;
            $ph          = 12;
            $days        = $jml_hari;

            $uptime = max($periodHours - $outage, 0);

            $ta = ($periodHours > 0) ? ($uptime / $periodHours) * 100 : 0;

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
            $outageData[$dayIndex]      = round($outage, 2);
        }
    }

    $systemReliable = [];
    foreach ($labelsR as $i => $label) {
        $systemReliable[] = [
            'day'          => $label,
            'ta'           => $taData[$i],
            'reliability'  => $reliabilityData[$i],
            'failure'      => $failureData[$i],
            'outage_hours' => $outageData[$i],
        ];
    }

    return $systemReliable;
}elseif ($filter == 'Annual') {

    $currentYear      = (int) date('Y');
    $currentMonthNum  = (int) date('n');

    if (preg_match('/^\d{4}$/', $date)) {
        $year = (int) $date;
    } else {
        $year = (strtotime($date) !== false) ? (int) date('Y', strtotime($date)) : $currentYear;
    }

    $labels = range(1, 12);

    $taData          = array_fill(0, 12, null);
    $failureData     = array_fill(0, 12, null);
    $reliabilityData = array_fill(0, 12, null);
    $outageData      = array_fill(0, 12, null);

    // default sama seperti chart
    for ($i = 1; $i <= 12; $i++) {
        if ($year < $currentYear || ($year === $currentYear && $i <= $currentMonthNum)) {
            $daysInMonth  = cal_days_in_month(CAL_GREGORIAN, $i, $year);
            $periodHours  = $daysInMonth * 12;
            $uptime       = $periodHours;
            $ta           = ($periodHours > 0) ? ($uptime / $periodHours) * 100 : 0;
            $reliability  = 100;

            $taData[$i - 1]          = round($ta, 2);
            $failureData[$i - 1]     = 0;
            $reliabilityData[$i - 1] = round($reliability, 2);
            $outageData[$i - 1]      = 0;
        }
    }

    $rawData = $this->energy->getSystemReliabilityRaw($url_akses, $year, 'all');

    if (!empty($rawData)) {
        foreach ($rawData as $row) {

            $time_period = strtotime($row['period']);
            $monthNum    = (int) date('n', $time_period);
            $rowYear     = (int) date('Y', $time_period);
            $monthIndex  = $monthNum - 1;

            if ($rowYear === $currentYear && $monthNum > $currentMonthNum) {
                continue;
            }

            $outage = (float) $row['outage_hours'];
            $freq   = (int) ($row['failure_freq'] ?? 0);

            $noOfFailures = $freq;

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

            $ta = ($periodHours > 0) ? ($uptime / $periodHours) * 100 : 0;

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
            $outageData[$monthIndex]      = $outage;
        }
    }

    $monthNames = [
        1=>'Jan',2=>'Feb',3=>'Mar',4=>'Apr',5=>'Mei',6=>'Jun',
        7=>'Jul',8=>'Aug',9=>'Sep',10=>'Oct',11=>'Nov',12=>'Dec',
    ];
    $labelText = array_map(fn($m) => $monthNames[$m], $labels);

    $systemReliable = [];
    foreach ($labels as $i => $m) {
        $systemReliable[] = [
            'day'          => $labelText[$i],
            'ta'           => $taData[$i],
            'reliability'  => $reliabilityData[$i],
            'failure'      => $failureData[$i],
            'outage_hours' => $outageData[$i],
        ];
    }

    return $systemReliable;
}elseif ($filter == 'Daily') {

    $table = [];

    $ph = 12; // tetap 12
    $startHour = 6;
    $endHour   = 18; // slot terakhir = 17:00 - 18:00

    for ($hour = $startHour; $hour < $endHour; $hour++) {

        $slotStart = strtotime($date . sprintf(' %02d:00:00', $hour));
        $slotEnd   = strtotime($date . sprintf(' %02d:00:00', $hour + 1));

        $label = date('H:i', $slotStart) . ' - ' . date('H:i', $slotEnd);

        // ambil trip di tanggal itu saja
        $trips = $this->dbsmart->table('tb_trip')
            ->select('start_hours, end_hours, date')
            ->where('url_akses', $url_akses)
            ->where('category', 'PLTS')
            ->where('date', $date)
            ->get()
            ->getResultArray();

        $noOfFailures = 0;
        $outageSec = 0;

        foreach ($trips as $t) {
            if (empty($t['start_hours']) || empty($t['end_hours'])) {
                continue;
            }

            // gabungkan date + jam
            $tStart = strtotime($t['date'] . ' ' . $t['start_hours'] . ':00');
            $tEnd   = strtotime($t['date'] . ' ' . $t['end_hours'] . ':00');

            // kalau ternyata format jam sudah ada detik, fallback aman
            if ($tStart === false) {
                $tStart = strtotime($t['date'] . ' ' . $t['start_hours']);
            }
            if ($tEnd === false) {
                $tEnd = strtotime($t['date'] . ' ' . $t['end_hours']);
            }

            if ($tStart === false || $tEnd === false) {
                continue;
            }

            // cek overlap slot
            $overlapStart = max($tStart, $slotStart);
            $overlapEnd   = min($tEnd, $slotEnd);

            if ($overlapStart < $overlapEnd) {
                $noOfFailures++; // kalau trip overlap slot ini, hitung 1 failure
                $outageSec += ($overlapEnd - $overlapStart);
            }
        }

        // clamp maksimal 1 jam
        $outageSec   = min($outageSec, 3600);
        $outageHours = round($outageSec / 3600, 4);

        // TA = ((PH - outage) / PH) * 100, PH tetap 12
        $ta = (($ph - $outageHours) / $ph) * 100;
        $ta = max(0, round($ta, 2));

        // RE = EXP(-PH / (((PH*1)-outage)/failure)) * 100
        if ($noOfFailures <= 0) {
            $reliability = 100;
        } else {
            $denominator = (($ph * 1) - $outageHours) / $noOfFailures;

            $reliability = ($denominator > 0)
                ? exp(-$ph / $denominator) * 100
                : 0;
        }

        $table[] = [
            'day'          => $label,
            'ta'           => $ta,
            'reliability'  => round($reliability, 2),
            'failure'      => (int) $noOfFailures,
            'outage_hours' => round($outageHours, 2),
        ];
    }

    return $table;
}
    }

    public function getTripDaily($url_akses, $date)
    {
        return $this->dbsmart->table('tb_trip')
            ->select('start_hours, end_hours')
            ->where('url_akses', $url_akses)
            ->whereIn('type', ['FOH', 'MOH', 'POH'])
            ->where('category !=','PPA')
            ->where('DATE(date)', $date)
            ->where('start_hours IS NOT NULL')
            ->where('end_hours IS NOT NULL')
            ->get()
            ->getResultArray();
    }
    private function targetReportRows(string $url_akses, string $periodeType, string $date): array
    {
        $prRows = $this->target->getPR($url_akses)->getResultArray();
    
        $prMap = [];
        foreach ($prRows as $p) {
            $prMap[(int) $p['tahun']] = $p['pr'] ?? null;
        }
    
        if ($periodeType === 'Daily') {
            $target = $this->dbsmart->query("
                SELECT 
                    DATE_FORMAT(tahun, '%Y-%m-%d') AS date_label,
                    pln_target,
                    company_target
                FROM tbl_energy_target
                WHERE id_project = ?
                  AND DATE_FORMAT(tahun, '%Y-%m-%d') = ?
                LIMIT 1
            ", [$url_akses, $date])->getRowArray();
    
            if (!$target) return [];
    
            $year = (int) date('Y', strtotime($date));
    
            return [[
                'date'              => $target['date_label'],
                'min_energy_target' => (float) ($target['pln_target'] ?? 0),
                'energy_target'     => (float) ($target['company_target'] ?? 0),
                'pr_target'         => $prMap[$year] ?? null,
            ]];
        }
    
        if ($periodeType === 'Monthly') {
            $year = (int) date('Y', strtotime($date . '-01'));
    
            $targets = $this->dbsmart->query("
                SELECT 
                    DATE_FORMAT(tahun, '%Y-%m-%d') AS date_label,
                    pln_target,
                    company_target
                FROM tbl_energy_target
                WHERE id_project = ?
                  AND DATE_FORMAT(tahun, '%Y-%m') = ?
                ORDER BY tahun ASC
            ", [$url_akses, $date])->getResultArray();
    
            $rows = [];
            foreach ($targets as $t) {
                $rows[] = [
                    'date'              => $t['date_label'],
                    'min_energy_target' => (float) ($t['pln_target'] ?? 0),
                    'energy_target'     => (float) ($t['company_target'] ?? 0),
                    'pr_target'         => $prMap[$year] ?? null,
                ];
            }
    
            return $rows;
        }
    
        if ($periodeType === 'Annual') {
            $year = (int) $date;
    
            $targets = $this->dbsmart->query("
                SELECT 
                    DATE_FORMAT(tahun, '%Y-%m') AS date_label,
                    SUM(pln_target) AS pln_target,
                    SUM(company_target) AS company_target
                FROM tbl_energy_target
                WHERE id_project = ?
                  AND DATE_FORMAT(tahun, '%Y') = ?
                GROUP BY DATE_FORMAT(tahun, '%Y-%m')
                ORDER BY DATE_FORMAT(tahun, '%Y-%m') ASC
            ", [$url_akses, $year])->getResultArray();
    
            $rows = [];
            foreach ($targets as $t) {
                $rows[] = [
                    'date'              => $t['date_label'],
                    'min_energy_target' => (float) ($t['pln_target'] ?? 0),
                    'energy_target'     => (float) ($t['company_target'] ?? 0),
                    'pr_target'         => $prMap[$year] ?? null,
                ];
            }
    
            return $rows;
        }
    
        return [];
    }


    public function messageAlert($type, $title)
    {
        $messageAlert = "
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        Toast.fire({
            icon: '$type',
            title: '$title'
        });
        ";
        return $messageAlert;
    }
}
