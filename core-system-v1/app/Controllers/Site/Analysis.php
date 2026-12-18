<?php

namespace App\Controllers\Site;

use Config\Database;
use App\Models\EnergyModel;
use App\Models\ProjectModel;
use App\Controllers\BaseController;
use DateTime;
use DateTimeZone;



class Analysis extends BaseController
{
    protected $db;
    protected $dbsmart;
    protected $energy;
    protected $inverter_v3;
    protected $dbmeter;
    protected $dbload;
    protected $dbdg;
    protected $dbalarm;
    protected $dbstring;
    protected $ProjectModel;
    protected $dbbattery;

    public function __construct()
    {
        $this->db = Database::connect();
        $this->dbsmart = Database::connect('database_smart');
        $this->dbmeter = Database::connect('database_meter');
        $this->inverter_v3 = Database::connect('inverter_v3');
        $this->dbload = Database::connect('database_load');
        $this->dbbattery = Database::connect('database_battery');
        $this->dbalarm = Database::connect('database_alarm');
        $this->dbdg = Database::connect('database_dg');
        $this->dbstring = Database::connect('database_string');
        $this->energy = new EnergyModel();
        $this->ProjectModel = new ProjectModel();
    }

    public function assettracking($url_akses = null, $id_cluster = null)
    {
        $isVolex = $url_akses === '3huKI9';

        if ($isVolex && empty($id_cluster)) {
            helper('volex');
            $id_cluster = volexCluster($url_akses);
        }

        if (empty($id_cluster)) {
            $cluster = $this->dbsmart->table('tb_cluster_monitoring')
                ->select('id_cluster')
                ->where('kode_project', $url_akses)
                ->get()
                ->getRowArray();

            $id_cluster = $cluster['id_cluster'] ?? 'all';
        }

        $data['title'] = 'CORE';
        $data['no'] = 1;
        $data['side_title'] = $url_akses;
        $data['subtitle'] = 'System Analysis';
        $data['url_akses'] = $url_akses;
        $data['project'] = $this->dbsmart->table('tb_project')
            ->where('url_akses', $url_akses)
            ->get()
            ->getRowArray();

        if ($isVolex) {
            $deviceQuery = $this->dbsmart->table('tb_devices')
                ->where('kode_project', '3huKI9')
                ->groupStart()
                ->where('inverter_active', 1)
                ->orWhere('inverter_active IS NULL', null, false)
                ->groupEnd();

            if (in_array((string) $id_cluster, ['14', '15'], true)) {
                $deviceQuery->where('id_cluster', (int) $id_cluster);
            } else {
                $id_cluster = 'all';
            }

            $data['devices'] = $deviceQuery
                ->orderBy('id_cluster', 'ASC')
                ->orderBy('asset_id', 'ASC')
                ->get()
                ->getResultArray();

            $inverterQuery = $this->dbsmart->table('tb_devices')
                ->where('kode_project', '3huKI9')
                ->where('inverter_active', 1)
                ->where('device_type', 'Inverter');

            if (in_array((string) $id_cluster, ['14', '15'], true)) {
                $inverterQuery->where('id_cluster', (int) $id_cluster);
            }

            $data['inverter_device'] = $inverterQuery->get()->getRowArray();
            $data['volex_assets_combined'] = true;
        } elseif ($id_cluster == 'all') {
            $data['devices'] = $this->dbsmart->table('tb_devices')
                ->where('kode_project', $url_akses)
                ->groupStart()
                ->where('inverter_active', 1)
                ->orWhere('inverter_active IS NULL', null, false)
                ->groupEnd()
                ->orderBy('asset_id', 'ASC')
                ->get()
                ->getResultArray();
            $data['inverter_device'] = $this->dbsmart->table('tb_devices')
                ->where('kode_project', $url_akses)
                ->where('inverter_active', 1)
                ->where('device_type', 'Inverter')
                ->get()
                ->getRowArray();
        } else {
            $data['devices'] = $this->dbsmart->table('tb_devices')
                ->where('id_cluster', $id_cluster)
                ->groupStart()
                ->where('inverter_active', 1)
                ->orWhere('inverter_active IS NULL', null, false)
                ->groupEnd()
                ->orderBy('asset_id', 'ASC')
                ->get()
                ->getResultArray();
            $data['inverter_device'] = $this->dbsmart->table('tb_devices')
                ->where('id_cluster', $id_cluster)
                ->where('inverter_active', 1)
                ->where('device_type', 'Inverter')
                ->get()
                ->getRowArray();
        }

        $data['id_cluster'] = $id_cluster;
        return view('site/system_analysis/v_asset_tracking', $data);
    }
    public function clearAlarm($id_alarm, $kode_project, $id_cluster)
    {
        $data = array(
            'status' => 1,
            'clearance_type' => 0,
            'clearance_time' => date('Y-m-d H:i:s'),
            'correction_alarm' => $this->request->getPost('correction_alarm'),
            'corrective_by' => session()->get('nama_user'),

        );
        $query = $this->dbalarm->table('tb_alarm_system')->where('id_alarm', $id_alarm)->update($data);
        if ($query) {
            session()->setFlashdata(
                'messageAlert',
                $this->messageAlert('success', 'Success')
            );
            return redirect()->back();
        } else {
            session()->setFlashdata(
                'messageAlert',
                $this->messageAlert('success', 'Error')
            );
            return redirect()->back();
        }
    }
    public function alarmlogging($url_akses = null, $id_cluster = NULL)
    {
        $data['title'] = 'CORE';
        $data['no'] = 3;
        $data['side_title'] = $url_akses;
        $data['subtitle'] = 'System Analysis';
        $data['url_akses'] = $url_akses;
        // $id_cluster = decrypt_url($id_cluster);

        $start_date = $this->request->getGet('start_year');
        $end_date   = $this->request->getGet('end_year');

        if ($start_date && !$end_date) {
            $end_date = $start_date;
        }

        if ($end_date && !$start_date) {
            $start_date = $end_date;
        }

        $data['filter'] = [
            'start_date' => $start_date,
            'end_date'   => $end_date
        ];

        $data['project'] = $this->dbsmart->table('tb_project')
            ->where('url_akses', $url_akses)
            ->get()
            ->getRowArray();
        if ($id_cluster == NULL) {
            $id_cluster = 'all';
            $data['info'] = array(
                'id_cluster_selected' => $id_cluster,
                'nama_cluster' => 'All Cluster'
            );
        } else {
            if ($id_cluster == 'all') {
                $data['info'] = array(
                    'id_cluster_selected' => $id_cluster,
                    'nama_cluster' => 'All Cluster'
                );
            } else {
                $cluster_selected = $this->dbsmart->table('tb_cluster_monitoring')
                    ->where('id_cluster', $id_cluster)
                    ->get()
                    ->getRowArray();
                $data['info'] = array(
                    'id_cluster_selected' => $id_cluster,
                    'nama_cluster' => $cluster_selected
                );
            }
        }


        $data['total_alarm'] = $this->energy->getAlarmClusterTotal($url_akses, NULL, $id_cluster);
        $data['total_alarm_history'] = $this->energy->getAlarmClusterTotalHistory($url_akses);

        $data['total_alarm_pending'] = $this->energy->getAlarmPendingTotal($url_akses, NULL, $id_cluster);

        $data['critical'] = $this->energy->getAlarmClusterTotal($url_akses, 'Critical', $id_cluster);
        $data['major'] = $this->energy->getAlarmClusterTotal($url_akses, 'Major', $id_cluster);
        $data['minor'] = $this->energy->getAlarmClusterTotal($url_akses, 'Minor', $id_cluster);
        $data['warning'] = $this->energy->getAlarmClusterTotal($url_akses, 'Warning', $id_cluster);
        $data['data_alarm'] = $this->energy->getAlarmClusterData($url_akses, NULL, $id_cluster)->getResultArray();


        // $data['data_alarm_history'] = $this->energy->getAlarmHistory(
        //     $url_akses,
        //     NULL,
        //     $id_cluster,
        //     $start_date,
        //     $end_date
        // )->getResultArray();

        // History alarm akan diambil melalui AJAX server-side pagination.
        $data['data_alarm_history'] = [];


        return view('site/system_analysis/v_alarm_logging_tht', $data);
    }

    public function alarmHistoryAjax($url_akses = null)
    {
        if (empty($url_akses)) {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'Project is required']);
        }

        $draw = max(0, (int) $this->request->getGet('draw'));
        $start = max(0, (int) $this->request->getGet('start'));
        $length = max(1, min(100, (int) ($this->request->getGet('length') ?: 5)));
        $cluster = (string) ($this->request->getGet('id_cluster') ?: 'all');
        $from = $this->request->getGet('start_year');
        $to = $this->request->getGet('end_year');
        if ($from && !$to) $to = $from;
        if ($to && !$from) $from = $to;

        // Date picker saat ini mengirim YYYY-MM-DD.
        foreach ([$from, $to] as $value) {
            if ($value !== null && $value !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
                return $this->response->setStatusCode(422)->setJSON(['error' => 'Date format must be YYYY-MM-DD']);
            }
        }

        $order = $this->request->getGet('order');
        $direction = 'DESC';
        if (is_array($order) && isset($order[0]['column']) && (int) $order[0]['column'] === 2) {
            $direction = strtolower($order[0]['dir'] ?? 'desc') === 'asc' ? 'ASC' : 'DESC';
        }

        $total = $this->energy->countAlarmHistoryPage($url_akses, $cluster);
        $filtered = ($from || $to)
            ? $this->energy->countAlarmHistoryPage($url_akses, $cluster, $from, $to)
            : $total;
        $rows = $this->energy->getAlarmHistoryPage($url_akses, $cluster, $from, $to, $start, $length, $direction);

        // Dua database berbeda: ambil device maksimal satu batch per halaman.
        $sns = array_values(array_unique(array_filter(array_column($rows, 'sn'), function ($sn) {
            return $sn !== null && $sn !== '';
        })));
        $devices = [];
        if ($sns) {
            $deviceRows = $this->dbsmart->table('tb_devices')
                ->select('sn, asset_id, device_type')
                ->whereIn('sn', $sns)
                ->get()->getResultArray();
            foreach ($deviceRows as $device) {
                // Meniru pencarian berdasarkan SN yang digunakan view lama.
                if (!isset($devices[$device['sn']])) $devices[$device['sn']] = $device;
            }
        }

        $colors = [
            'Critical' => ['#E8171F80', '#E8171F33', '#E8171F'],
            'Major' => ['#F9A60280', '#F9A60233', '#F9A602'],
            'Minor' => ['#FB9A6A80', '#FB9A6A33', '#FB9A6A'],
            'Warning' => ['#FDB81380', '#FDB81333', '#FDB813'],
        ];
        $data = [];
        foreach ($rows as $alarm) {
            $device = $devices[$alarm['sn']] ?? [];
            $severity = (string) ($alarm['severity'] ?? '');
            $c = $colors[$severity] ?? ['#FFFFFF33', '#FFFFFF1A', '#FFFFFF'];
            $created = $alarm['created_at'] ?? null;
            $clearance = $alarm['clearance_time'] ?? null;
            $dateText = $created ? bulan_indo(date('Y-m-d', strtotime($created))) . ' ' . date('H:i', strtotime($created)) : '';
            $clearanceText = ($alarm['status'] == 1 && $clearance)
                ? bulan_indo(date('Y-m-d', strtotime($clearance))) . ' ' . date('H:i', strtotime($clearance))
                : '';
            $badge = '<span class="badge text-white badge-status" style="border:1px solid ' . $c[0] . ';background-color:' . $c[1] . ';">'
                . '<span style="color:' . $c[2] . ';">●</span> ' . esc($severity) . '</span>';
            $data[] = [
                'asset_id' => esc($device['asset_id'] ?? ''),
                'device_type' => esc($device['device_type'] ?? ''),
                'date_label' => esc($dateText),
                // 'alarm_title' => esc($alarm['code_response'] ?? ''),
                'alarm_title' => esc($alarm['code_response'] ?? '') . ' (' . esc($alarm['code'] ?? '') . ')',
                'severity_badge' => $badge,
                'clearance_duration' => esc($clearanceText),
                'clearance_type_label' => $alarm['status'] == 1
                    ? (((string) $alarm['clearance_type'] === '0') ? 'Manual' : 'Otomatis') : '',
            ];
        }
        return $this->response->setJSON([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'data' => $data,
        ]);
    }

    public function stringcheck($url_akses = null)
    {
        $data['title'] = 'CORE';
        $data['no'] = 2;
        $data['side_title'] = $url_akses;
        $data['subtitle'] = 'System Analysis';
        $data['url_akses'] = $url_akses;
        $data['filter_by'] = 'daily';

        $data['project'] = $this->dbsmart->table('tb_project')
            ->where('url_akses', $url_akses)
            ->get()
            ->getRowArray();
        $data['date'] = date('Y-m-d');


        if ($url_akses === '3huKI9') {
            helper('volex');
            $data['project']['nama_project'] = 'PLTS Atap PT Volex Indonesia';
            $data['id_cluster'] = volexCluster($url_akses);

            $data['inverters'] = $this->volexStringInverters($data['id_cluster'], $data['date']);
            $target = $this->energy->getTargetPrYear('3huKI9', date('Y'));
            $data['pr_target'] = (float) ($target['pr'] ?? 0);

            return view('site/system_analysis/asset_tracking/string/v_string_volex', $data);
        }

        $data['list_cluster'] = $this->dbsmart
            ->table('tb_cluster_monitoring')
            ->where('kode_project', $url_akses)
            ->get()->getResultArray();

        $cluster_selected = $this->dbsmart
            ->table('tb_cluster_monitoring')
            ->where('kode_project', $url_akses)
            ->get()->getRowArray();
        $data['info'] = array(
            'id_cluster_selected' => $cluster_selected['id_cluster'],
            'nama_cluster' => $cluster_selected
        );
        $year = date('Y');
        $targetPr = $this->energy->getTargetPrYear($url_akses, $year);

        // fallback kalau kosong
        $data['pr_target'] = (float) ($targetPr['pr'] ?? 0);


        // $data['sn_filter'] = $sn;
        if ($url_akses == "plnHambapraing") {
            return view('site/system_analysis/asset_tracking/string/v_string', $data);
        } elseif ($url_akses == "EgAczJ") {
            return view('site/system_analysis/asset_tracking/string/v_string_ippi', $data);
        } elseif ($url_akses == "plnWairbleler") {
            return view('site/system_analysis/asset_tracking/string/v_string_ipp_maumere', $data);
        } elseif ($url_akses == "plnWewaria") {
            return view('site/system_analysis/asset_tracking/string/v_string_ipp_ende', $data);
        } elseif ($url_akses == "RLbTfs") {
            return view('site/system_analysis/asset_tracking/string/v_string_hm', $data);
        } elseif ($url_akses == "b7ZRTA") {
            return view('site/system_analysis/asset_tracking/string/v_string_tht', $data);
        } elseif ($url_akses == "sPSKJ2") {
            return view('site/system_analysis/asset_tracking/string/v_string_kja2', $data);
        } elseif ($url_akses == "kja") {
            return view('site/system_analysis/asset_tracking/string/v_string_kja1', $data);
        }
    }

    private function volexStringInverters(string $cluster, string $date): array
    {
        $clusters = $cluster === 'all' ? [14, 15] : [(int) $cluster];

        $devices = $this->dbsmart->table('tb_devices')
            ->select('id_cluster, device_name, sn')
            ->where('kode_project', '3huKI9')
            ->whereIn('id_cluster', $clusters)
            ->where('device_type', 'Inverter')
            ->where('inverter_active', 1)
            ->get()->getResultArray();

        $inverters = [];
        $numbers = [];
        foreach ($devices as $device) {
            $id = $device['id_cluster'];
            $sn = trim((string) $device['sn']);
            if ($sn === '') {
                continue;
            }

            // Match Inverter1, Inverter-1 B2 and Inverter2-B2 without using the building suffix.
            if (!preg_match('/\bInv(?:erter)?[\s_-]*(\d+)(?!\d)/i', $device['device_name'] ?? '', $match)) {
                continue;
            }

            $number = (int) $match[1];
            $inverters[$id][$number] = ['sn' => $sn, 'name' => trim($device['device_name']), 'pr' => []];
            $numbers[$sn] = [$id, $number];
        }

        if (!$inverters) {
            return [];
        }

        $readings = $this->dbstring->table('tb_pv_string')
            ->select('id_cluster, sn, string_name, ROUND(AVG(pr), 2) AS average_pr')
            ->where('kode_project', '3huKI9')
            ->whereIn('id_cluster', $clusters)
            ->whereIn('sn', array_keys($numbers))
            ->where('created_at >=', $date . ' 06:00:00')
            ->where('created_at <=', $date . ' 17:00:00')
            ->groupBy(['id_cluster', 'sn', 'string_name'])
            ->get()->getResultArray();

        foreach ($readings as $reading) {
            [$id, $number] = $numbers[$reading['sn']] ?? [null, null];
            if ($number === null || (int) $id !== (int) $reading['id_cluster'] || $reading['average_pr'] === null) {
                continue;
            }

            $key = strtoupper(trim($reading['string_name']));
            $inverters[$id][$number]['pr'][$key] = min(100, (float) $reading['average_pr']);
        }

        return $inverters;
    }

    // Inverter
    // public function detail_inverter($url_akses = null, $id_device = null, $action = null)
    // {
    //     $data['title'] = 'CORE';
    //     $data['side_title'] = $url_akses;
    //     $data['subtitle'] = 'System Analysis';
    //     $data['url_akses'] = $url_akses;
    //     $decrypt_id_device = decrypt_url($id_device);
    //     $get_device = $this->dbsmart->table('tb_devices')
    //         ->where('id_device', $decrypt_id_device)->get()->getRowArray();
    //     $sn = $get_device['sn'];
    //     $data['sn'] = $sn;
    //     $data['get_device'] = $get_device;
    //     $data['breadcrumb_child'] = 'Inverter '.$get_device['asset_id'];

    //     if ($action == '2') {
    //         $data['no'] = 2;
    //         $start = $this->request->getGet('start_year');
    //         $end   = $this->request->getGet('end_year');
    //         $data['filter'] = [
    //             'start_date' => $start,
    //             'end_date'   => $end
    //         ];
    //         $data['data_alarm'] = $this->energy->getAlarmAssetData($url_akses, $sn, $start, $end)->getResultArray();
    //     } elseif ($action == '3') {
    //         $data['no'] = 3;
    //     } else {
    //         $data['no'] = 1;
    //         $data['get_data_inverter'] = $this->inverter_v3
    //             ->table('tb_inverter_data')
    //             ->where('sn', $sn)
    //             ->orderBy('created_at', 'DESC')
    //             ->limit(1)
    //             ->get()
    //             ->getRowArray();
    //         $data['strings'] = $this->energy->getPvStringsBySn($sn)->getResultArray();
    //     }
    //     return view('site/system_analysis/asset_tracking/v_detail_inverter', $data);
    // }

    public function detail_inverter($url_akses = null, $id_device = null, $action = null)
    {
        $data['title'] = 'CORE';
        $data['side_title'] = $url_akses;
        $data['subtitle'] = 'System Analysis';
        $data['url_akses'] = $url_akses;
        $decrypt_id_device = decrypt_url($id_device);
        $get_device = $this->dbsmart->table('tb_devices')->where('id_device', $decrypt_id_device)->get()->getRowArray();
        if (!$get_device) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Device not found');
        $sn = $get_device['sn'];
        $data['sn'] = $sn;
        $data['get_device'] = $get_device;
        $data['breadcrumb_child'] = 'Inverter ' . $get_device['asset_id'];
        if ($action == '2') {
            $data['no'] = 2;
            $start = $this->request->getGet('start_year');
            $end = $this->request->getGet('end_year');
            $data['filter'] = ['start_date' => $start, 'end_date' => $end];
            $data['data_alarm'] = []; // fetched on demand by AJAX
        } elseif ($action == '3') {
            $data['no'] = 3;
        } else {
            $data['no'] = 1;
            $data['get_data_inverter'] = $this->inverter_v3->table('tb_inverter_data')->where('sn', $sn)->orderBy('created_at', 'DESC')->limit(1)->get()->getRowArray();
            $data['strings'] = $this->energy->getPvStringsBySn($sn)->getResultArray();
        }
        return view('site/system_analysis/asset_tracking/v_detail_inverter', $data);
    }

    // ADD to same controller. Legacy CI4 auto-routing must be enabled; no Routes.php change.
    public function detailInverterAlarmAjax($url_akses = null, $id_device = null)
    {
        $deviceId = decrypt_url($id_device);
        $device = $this->dbsmart->table('tb_devices')->where('id_device', $deviceId)->get()->getRowArray();
        if (!$device) return $this->response->setStatusCode(404)->setJSON(['message' => 'Device not found']);
        $req = $this->request;
        $draw = max(0, (int)$req->getGet('draw'));
        $offset = max(0, (int)$req->getGet('start'));
        $limit = min(100, max(1, (int)($req->getGet('length') ?: 5)));
        $status = (string)($req->getGet('status') ?? '0');
        if (!in_array($status, ['0', '1', '2'], true)) $status = '0';
        $start = trim((string)$req->getGet('start_year'));
        $end = trim((string)$req->getGet('end_year'));
        foreach ([$start, $end] as $d) {
            if ($d !== '' && (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $d) || date('Y-m-d', strtotime($d)) !== $d)) {
                return $this->response->setStatusCode(422)->setJSON(['message' => 'Invalid date']);
            }
        }
        if ($start && $end && $start > $end) return $this->response->setStatusCode(422)->setJSON(['message' => 'Invalid date range']);
        $sn = $device['sn'];
        $total = $this->energy->countAlarmAssetPaged($url_akses, $sn, $status, null, null);
        $filtered = (!$start && !$end) ? $total : $this->energy->countAlarmAssetPaged($url_akses, $sn, $status, $start, $end);
        $rows = $this->energy->getAlarmAssetPaged($url_akses, $sn, $status, $start, $end, $limit, $offset);
        $result = [];
        foreach ($rows as $r) {
            $r['date_formatted'] = bulan_indo(date('Y-m-d', strtotime($r['created_at']))) . ' ' . date('H:i', strtotime($r['created_at']));
            $r['clearance_formatted'] = ((int)$r['status'] === 1 && !empty($r['clearance_time'])) ? bulan_indo(date('Y-m-d', strtotime($r['clearance_time']))) . ' ' . date('H:i', strtotime($r['clearance_time'])) : '';
            $r['clearance_type_label'] = ((int)$r['status'] === 1) ? (((int)$r['clearance_type'] === 0) ? 'Manual' : 'Otomatis') : '';
            $r['clear_url'] = base_url('site/analysis/clearAlarm/' . $r['id_alarm'] . '/' . $r['kode_project'] . '/' . encrypt_url($r['id_cluster']));
            $result[] = $r;
        }
        return $this->response->setJSON(['draw' => $draw, 'recordsTotal' => $total, 'recordsFiltered' => $filtered, 'data' => $result]);
    }
    public function chartAssetCondition()
    {
        $payload = $this->request->getJSON(true);

        $metric = $payload['metric'] ?? 'Daily';
        $period = $payload['period'] ?? 'daily';
        $date   = $payload['date'] ?? null;
        $month  = $payload['month'] ?? null;
        $sn  = $payload['sn'] ?? null;
        $url_akses  = $payload['url_akses'] ?? null;

        switch ($metric) {

            case 'Daily':
                return $this->dailyEnergyInverter($period, $date, $month, $sn, $url_akses);
            case 'Cummulative':
                return $this->cummulativeEnergyInverter($period, $date, $month, $sn, $url_akses);
            case 'Frequency':
                return $this->frequencyInverter($period, $date, $month, $sn, $url_akses);
            case 'Temperature':
                return $this->tempratureInverter($period, $date, $month, $sn, $url_akses);
            case 'Active Power':
                return $this->activePowerInverter($period, $date, $month, $sn, $url_akses);
            case 'Dc':
                return $this->dcInverter($period, $date, $month, $sn, $url_akses);
            case 'Ac':
                return $this->acInverter($period, $date, $month, $sn, $url_akses);

            default:
                return $this->response->setJSON([]);
        }
    }
    public function exportInverter()
    {
        $metric = $this->request->getGet('metric');
        $start  = $this->request->getGet('start_date');
        $end    = $this->request->getGet('end_date');
        $sn     = $this->request->getGet('sn');
        $url_akses     = $this->request->getGet('url_akses');
        $data['project'] = $this->ProjectModel->getProjectByUrl($url_akses);
        $data['start'] = $start;
        $data['end'] = $end;
        $data['metric'] = $metric;
        $date_next = date('Y-m-d', strtotime($end . ' +1 day'));

        switch ($metric) {
            case 'Daily':
                $graph = $this->inverter_v3->query(
                    "SELECT daily_energi,created_at FROM tb_inverter_data
                                WHERE sn = ?
                                AND created_at >= ?
                                AND created_at < ?
                                ORDER BY created_at ASC",
                    [$sn, $start, $date_next]
                )->getResultArray();
                $filename = "{$sn}_Cummulative_Energy_{$start}-{$end}.xls";
                break;
            case 'Cummulative':
                $graph = $this->inverter_v3->query(
                    "SELECT cummulative_energi,created_at FROM tb_inverter_data
                                WHERE sn = ?
                                AND created_at >= ?
                                AND created_at < ?
                                ORDER BY created_at ASC",
                    [$sn, $start, $date_next]
                )->getResultArray();
                $filename = "{$sn}_Daily_Energy_{$start}-{$end}.xls";
                break;
            case 'Frequency':
                $graph = $this->inverter_v3->query(
                    "SELECT grid_frequency,created_at FROM tb_inverter_data
                                WHERE sn = ?
                                AND created_at >= ?
                                AND created_at < ?
                                ORDER BY created_at ASC",
                    [$sn, $start, $date_next]
                )->getResultArray();
                $filename = "{$sn}_Frequency_{$start}-{$end}.xls";
                break;
            case 'Temperature':
                $graph = $this->inverter_v3->query(
                    "SELECT internal_temperature,created_at FROM tb_inverter_data
                                WHERE sn = ?
                                AND created_at >= ?
                                AND created_at < ?
                                ORDER BY created_at ASC",
                    [$sn, $start, $date_next]
                )->getResultArray();
                $filename = "{$sn}_Temperature_{$start}-{$end}.xls";
                break;
            case 'Active Power':
                $graph = $this->inverter_v3->query(
                    "SELECT active_power,created_at FROM tb_inverter_data
                                WHERE sn = ?
                                AND created_at >= ?
                                AND created_at < ?
                                ORDER BY created_at ASC",
                    [$sn, $start, $date_next]
                )->getResultArray();
                $filename = "{$sn}_Active_Power_{$start}-{$end}.xls";
                break;
            case 'Dc':
                $graph = $this->dbstring->query(
                    "SELECT string_name, pv_current, pv_voltage, created_at FROM tb_pv_string
                                WHERE sn = ?
                                AND created_at >= ?
                                AND created_at < ?
                                AND (string_name LIKE 'PV%' OR string_name LIKE 'MPPT%')
                                ORDER BY created_at ASC, string_name ASC",
                    [$sn, $start, $date_next]
                )->getResultArray();
                $filename = "{$sn}_DC_{$start}-{$end}.xls";
                break;
            case 'Ac':
                $graph = $this->inverter_v3->query(
                    "SELECT phase_a_current, phase_b_current, phase_c_current,phase_a_voltage, phase_b_voltage, phase_c_voltage,created_at FROM tb_inverter_data
                                WHERE sn = ?
                                AND created_at >= ?
                                AND created_at < ?
                                ORDER BY created_at ASC",
                    [$sn, $start, $date_next]
                )->getResultArray();
                $filename = "{$sn}_AC_{$start}-{$end}.xls";
                break;
            default:
                return redirect()->back();
        }
        $data['graph'] = $graph;
        if ($metric === 'Dc') {
            $pivot = [];
            $strings = [];

            foreach ($graph as $row) {
                $date = $row['created_at'];
                $stringName = $row['string_name'];

                $strings[$stringName] = true;

                if (!isset($pivot[$date])) {
                    $pivot[$date] = [
                        'created_at' => $date,
                    ];
                }

                $pivot[$date][$stringName . '_current'] = $row['pv_current'];
                $pivot[$date][$stringName . '_voltage'] = $row['pv_voltage'];
            }

            $strings = array_keys($strings);
            sort($strings);

            $data['graph'] = array_values($pivot);
            $data['strings'] = $strings;
        }
        return $this->response
            ->setHeader('Content-Type', 'application/vnd-ms-excel')
            ->setHeader('Content-Disposition', "attachment; filename=$filename")
            ->setBody(
                view('site/system_analysis/asset_tracking/detail_inverter/export/v_export_inverter', [
                    'data' => $data
                ])
            );
    }
    public function chartAssetPerformance()
    {
        $payload = $this->request->getJSON(true);

        $metric = $payload['metric'] ?? 'eaf_efor';
        $period = $payload['period'] ?? 'daily';
        $date   = $payload['date'] ?? null;
        $month  = $payload['month'] ?? null;
        $sn  = $payload['sn'] ?? null;
        $url_akses  = $payload['url_akses'] ?? null;
        $id_device  = $payload['id_device'] ?? null;

        switch ($metric) {

            case 'performance_ratio':
                return $this->performanceRatio($period, $date, $month, $sn, $url_akses);

            case 'eaf_efor':
                return $this->eaf_efor($period, $date, $month, $id_device);

                // case 'voltage':
                //     return $this->voltageChart($period, $date, $month);

            default:
                return $this->response->setJSON([]);
        }
    }

    public function chartAssetReliability()
    {
        $payload = $this->request->getJSON(true);

        $metric = $payload['metric'] ?? 'tech_availability';
        $period = $payload['period'] ?? 'daily';
        $date   = $payload['date'] ?? null;
        $month  = $payload['month'] ?? null;
        $sn  = $payload['sn'] ?? null;
        $url_akses  = $payload['url_akses'] ?? null;
        $id_device  = $payload['id_device'] ?? null;


        switch ($metric) {

            case 'tech_availability':
                return $this->techAvailability($period, $date, $month, $id_device);

            case 'reliability':
                return $this->reliabilityChart($period, $date, $month, $id_device);

            default:
                return $this->response->setJSON([]);
        }
    }

    // Chart Asset Reliability
    private function techAvailability($period, $date, $month, $id_device)
    {
        if ($period === 'daily') {
            $labels    = [];
            $times     = [];
            $data   = [];
            // $chartStart = strtotime($date . ' 06:00:00');
            // $chartEnd   = strtotime($date . ' 18:00:00');

            // jam operasi device (LOGIC)
            $opStart = strtotime($date . ' 06:00:00');
            $opEnd   = strtotime($date . ' 18:00:00');

            $operationSec = $opEnd - $opStart; // 12 jam = 43200

            // slot 5 menit
            // $slotSec   = 300;
            // $totalSlot = (($chartEnd - $chartStart) / $slotSec) + 1;
            $startHour = 6;
            $endHour   = 18;

            // ======================
            // VALIDASI DEVICE
            // ======================
            $device = $this->dbsmart->table('tb_devices')
                ->where('id_device', $id_device)
                ->get()
                ->getRowArray();
            $downtime = $this->energy
                ->getDeviceDowntime($id_device, $date);
            $totalDowntime = $totalDowntime = $downtime ? 1 : 0;

            $downStart = null;
            $downEnd   = null;

            if ($downtime) {
                $downStart = strtotime($downtime['down_time_start']);
                $downEnd   = strtotime($downtime['down_time_end']);
            }
            $effectiveDownStart = null;
            $effectiveDownEnd   = null;

            if ($downStart && $downEnd) {

                // irisan dengan jam operasi hari ini
                $effectiveDownStart = max($downStart, $opStart);
                $effectiveDownEnd   = min($downEnd, $opEnd);

                // kalau tidak overlap
                if ($effectiveDownStart >= $effectiveDownEnd) {
                    $effectiveDownStart = null;
                    $effectiveDownEnd   = null;
                }
            }

            $downTimeHour = 0;

            if ($downStart && $downEnd) {

                $dateStart = date('Y-m-d', $downStart);
                $dateEnd   = date('Y-m-d', $downEnd);

                $opStartTs = strtotime($date . ' 06:00:00');
                $opEndTs   = strtotime($date . ' 18:00:00');

                // =========================
                // CASE 1: tanggal start
                // =========================
                if ($date === $dateStart && $date === $dateEnd) {
                    // start & end di hari yang sama
                    $start = max($downStart, $opStartTs);
                    $end   = min($downEnd, $opEndTs);

                    if ($start < $end) {
                        $downTimeHour = ($end - $start) / 3600;
                    }
                }

                // =========================
                // CASE 2: hari pertama downtime
                // =========================
                elseif ($date === $dateStart) {
                    $start = max($downStart, $opStartTs);
                    if ($start < $opEndTs) {
                        $downTimeHour = ($opEndTs - $start) / 3600;
                    }
                }

                // =========================
                // CASE 3: hari terakhir downtime
                // =========================
                elseif ($date === $dateEnd) {
                    $end = min($downEnd, $opEndTs);
                    if ($opStartTs < $end) {
                        $downTimeHour = ($end - $opStartTs) / 3600;
                    }
                }

                // =========================
                // CASE 4: hari di tengah
                // =========================
                elseif ($date > $dateStart && $date < $dateEnd) {
                    $downTimeHour = 12;
                }
            }

            // safety clamp
            $downTimeHour = max(0, min(12, round($downTimeHour, 2)));

            $lastDataTs = $this->energy->getLastDataTimestampByDevice($id_device);

            for ($hour = $startHour; $hour <= $endHour; $hour++) {

                // $currentTimestamp = $chartStart + ($i * $slotSec);
                // $currentTime      = date('H:i', $currentTimestamp);
                $slotStart = strtotime($date . sprintf(' %02d:00:00', $hour));
                $slotEnd   = strtotime($date . sprintf(' %02d:00:00', $hour + 1));

                // label tiap 30 menit
                // $labels[] = ($i % 6 === 0) ? $currentTime : '';
                // $times[]  = $currentTime;

                // label tiap 1jam
                $label = sprintf('%02d:00', $hour);
                $labels[] = $label;
                $times[]  = $label;

                // di luar jam operasi → NULL
                if ($slotStart < $opStart || $slotEnd > $opEnd) {
                    $data[]  = null;
                    continue;
                }

                // =========================
                // LIMIT DATA BERDASARKAN LAST DATA
                // =========================
                if ($lastDataTs && $slotStart > $lastDataTs) {
                    $data[]  = null;
                    continue;
                }

                // cek apakah slot ini downtime
                $isDown = false;
                if ($effectiveDownStart && $effectiveDownEnd) {
                    if (
                        $slotStart >= $effectiveDownStart &&
                        $slotEnd <=  $effectiveDownEnd
                    ) {
                        $isDown = true;
                    }
                }

                if ($isDown) {
                    // SLOT DOWNTIME

                    $mtbf = (12 - $downTimeHour) / $totalDowntime;
                    $mttr = $downTimeHour / $totalDowntime;
                    $ta = ($mtbf / ($mttr + $mtbf)) * 100;

                    $data[] = round($ta, 2);
                } else {
                    if ($totalDowntime == 0) {
                        $totalDowntime = 1;
                    }

                    $mtbf = (12 - 0) / $totalDowntime;
                    $mttr = 0;
                    $ta = ($mtbf / ($mttr + $mtbf)) * 100;

                    $data[] = round($ta, 2);
                }
            }



            // ======================
            // RESPONSE
            // ======================
            $title = 'Tech Availability';
            return $this->response->setJSON([
                'title' => $title,
                'chart_type' => 'line',
                'type' => 'line',
                'unit_label' => 'Rate',
                'labels' => $labels,
                'times' => $times,
                'datasets' => [[
                    'label' => $title,
                    'data'  => $data,
                    'color' => '#8979FF66',
                    'color' => '#8979FF66'
                ]]
            ]);
        } elseif ($period === 'monthly') {
            $labels   = [];
            $data  = [];

            $totalDay = jumlah_hari($month);

            // jam operasi FIX
            $opStartHour = 6;
            $opEndHour   = 18;
            $maxHour     = 12;

            // ambil semua downtime bulan itu
            $downtimes = $this->energy
                ->getDeviceDowntimeMonthly($id_device, $month);

            $totalDowntime = count($downtimes);
            $lastDataTs = $this->energy->getLastDataTimestampByDevice($id_device);


            for ($day = 1; $day <= $totalDay; $day++) {

                $date = sprintf('%s-%02d', $month, $day);
                $labels[] = (string)$day;
                $times[] = $date;


                $opStartTs = strtotime($date . ' 06:00:00');
                $opEndTs   = strtotime($date . ' 18:00:00');

                $downTimeHour = 0;

                // =========================
                // LIMIT DATA BERDASARKAN LAST DATA
                // =========================
                if ($lastDataTs && $opStartTs > $lastDataTs) {
                    $data[]  = null;
                    continue;
                }

                foreach ($downtimes as $dt) {

                    $downStart = strtotime($dt['down_time_start']);
                    $downEnd   = strtotime($dt['down_time_end']);

                    $dateStart = date('Y-m-d', $downStart);
                    $dateEnd   = date('Y-m-d', $downEnd);

                    // ===== CASE 1: start & end di hari ini
                    if ($date === $dateStart && $date === $dateEnd) {

                        $start = max($downStart, $opStartTs);
                        $end   = min($downEnd, $opEndTs);

                        if ($start < $end) {
                            $downTimeHour += ($end - $start) / 3600;
                        }
                    }

                    // ===== CASE 2: hari pertama downtime
                    elseif ($date === $dateStart) {

                        $start = max($downStart, $opStartTs);
                        if ($start < $opEndTs) {
                            $downTimeHour += ($opEndTs - $start) / 3600;
                        }
                    }

                    // ===== CASE 3: hari terakhir downtime
                    elseif ($date === $dateEnd) {

                        $end = min($downEnd, $opEndTs);
                        if ($opStartTs < $end) {
                            $downTimeHour += ($end - $opStartTs) / 3600;
                        }
                    }

                    // ===== CASE 4: hari di tengah
                    elseif ($date > $dateStart && $date < $dateEnd) {
                        $downTimeHour += 12;
                    }
                }

                // safety clamp
                $downTimeHour = max(0, min(12, round($downTimeHour, 2)));

                // hitung mtbf & mttr
                if ($totalDowntime == 0) {
                    $totalDowntime = 1;
                }

                $mtbf = (12 - $downTimeHour) / $totalDowntime;
                $mttr = $downTimeHour / $totalDowntime;
                $ta = ($mtbf / ($mttr + $mtbf)) * 100;

                $data[] = round($ta, 2);
            }

            $title = 'Tech Availability';
            return $this->response->setJSON([
                'title' => $title,
                'chart_type' => 'line',
                'type' => 'line',
                'unit_label' => 'Rate',
                'labels' => $labels,
                'times' => $times,
                'datasets' => [[
                    'label' => $title,
                    'data'  => $data,
                    'color' => '#8979FF66',
                    'color' => '#8979FF66'
                ]]
            ]);
        }
    }
    private function reliabilityChart($period, $date, $month, $id_device)
    {
        if ($period === 'daily') {
            $labels    = [];
            $times     = [];
            $data   = [];
            // $chartStart = strtotime($date . ' 05:00:00');
            // $chartEnd   = strtotime($date . ' 18:30:00');

            // jam operasi device (LOGIC)
            $opStart = strtotime($date . ' 06:00:00');
            $opEnd   = strtotime($date . ' 18:00:00');

            $operationSec = $opEnd - $opStart; // 12 jam = 43200

            // slot 5 menit
            // $slotSec   = 300;
            // $totalSlot = (($chartEnd - $chartStart) / $slotSec) + 1;
            $startHour = 6;
            $endHour   = 18;

            // ======================
            // VALIDASI DEVICE
            // ======================
            $device = $this->dbsmart->table('tb_devices')
                ->where('id_device', $id_device)
                ->get()
                ->getRowArray();
            $downtime = $this->energy
                ->getDeviceDowntime($id_device, $date);
            $totalDowntime = $totalDowntime = $downtime ? 1 : 0;
            $lastDataTs = $this->energy->getLastDataTimestampByDevice($id_device);

            $downStart = null;
            $downEnd   = null;

            if ($downtime) {
                $downStart = strtotime($downtime['down_time_start']);
                $downEnd   = strtotime($downtime['down_time_end']);
            }
            $effectiveDownStart = null;
            $effectiveDownEnd   = null;

            if ($downStart && $downEnd) {

                // irisan dengan jam operasi hari ini
                $effectiveDownStart = max($downStart, $opStart);
                $effectiveDownEnd   = min($downEnd, $opEnd);

                // kalau tidak overlap
                if ($effectiveDownStart >= $effectiveDownEnd) {
                    $effectiveDownStart = null;
                    $effectiveDownEnd   = null;
                }
            }

            $downTimeHour = 0;

            if ($downStart && $downEnd) {

                $dateStart = date('Y-m-d', $downStart);
                $dateEnd   = date('Y-m-d', $downEnd);

                $opStartTs = strtotime($date . ' 06:00:00');
                $opEndTs   = strtotime($date . ' 18:00:00');

                // =========================
                // CASE 1: tanggal start
                // =========================
                if ($date === $dateStart && $date === $dateEnd) {
                    // start & end di hari yang sama
                    $start = max($downStart, $opStartTs);
                    $end   = min($downEnd, $opEndTs);

                    if ($start < $end) {
                        $downTimeHour = ($end - $start) / 3600;
                    }
                }

                // =========================
                // CASE 2: hari pertama downtime
                // =========================
                elseif ($date === $dateStart) {
                    $start = max($downStart, $opStartTs);
                    if ($start < $opEndTs) {
                        $downTimeHour = ($opEndTs - $start) / 3600;
                    }
                }

                // =========================
                // CASE 3: hari terakhir downtime
                // =========================
                elseif ($date === $dateEnd) {
                    $end = min($downEnd, $opEndTs);
                    if ($opStartTs < $end) {
                        $downTimeHour = ($end - $opStartTs) / 3600;
                    }
                }

                // =========================
                // CASE 4: hari di tengah
                // =========================
                elseif ($date > $dateStart && $date < $dateEnd) {
                    $downTimeHour = 12;
                }
            }

            // safety clamp
            $downTimeHour = max(0, min(12, round($downTimeHour, 2)));



            for ($hour = $startHour; $hour <= $endHour; $hour++) {

                // $currentTimestamp = $chartStart + ($i * $slotSec);
                // $currentTime      = date('H:i', $currentTimestamp);
                $slotStart = strtotime($date . sprintf(' %02d:00:00', $hour));
                $slotEnd   = strtotime($date . sprintf(' %02d:00:00', $hour + 1));

                // label tiap 30 menit
                // $labels[] = ($i % 6 === 0) ? $currentTime : '';
                // $times[]  = $currentTime;
                $label = sprintf('%02d:00', $hour);
                $labels[] = $label;
                $times[]  = $label;

                // di luar jam operasi → NULL
                if ($slotStart < $opStart || $slotEnd > $opEnd) {
                    $data[]  = null;
                    continue;
                }

                // =========================
                // LIMIT DATA BERDASARKAN LAST DATA
                // =========================
                if ($lastDataTs && $slotStart > $lastDataTs) {
                    $data[]  = null;
                    continue;
                }

                // cek apakah slot ini downtime
                $isDown = false;
                if ($effectiveDownStart && $effectiveDownEnd) {
                    if (
                        $slotStart >= $effectiveDownStart &&
                        $slotEnd <=  $effectiveDownEnd
                    ) {
                        $isDown = true;
                    }
                }

                if ($isDown) {
                    // SLOT DOWNTIME

                    $mtbf = (12 - $downTimeHour) / $totalDowntime;
                    $re = exp((-12 / $mtbf));

                    $data[] = round($re, 2) * 100;
                } else {

                    $data[] = 100;
                }
            }



            // ======================
            // RESPONSE
            // ======================
            $title = 'Reliability';
            return $this->response->setJSON([
                'title' => $title,
                'chart_type' => 'bar',
                'type' => 'bar',
                'labels' => $labels,
                'times' => $times,
                'unit_label' => 'Rate',
                'datasets' => [[
                    'label' => $title,
                    'data'  => $data,
                    'color' => '#14B8A6',
                    'color' => '#14B8A6'
                ]]
            ]);
        } elseif ($period === 'monthly') {
            // $labels   = [];
            // $data  = [];

            // $totalDay = jumlah_hari($month);

            // // jam operasi FIX
            // $opStartHour = 6;
            // $opEndHour   = 18;
            // $maxHour     = 12;
            // $lastDataTs = $this->energy->getLastDataTimestampByDevice($id_device);


            // // ambil semua downtime bulan itu
            // $downtimes = $this->energy
            //     ->getDeviceDowntimeMonthly($id_device, $month);

            // $totalDowntime = count($downtimes);

            // for ($day = 1; $day <= $totalDay; $day++) {

            //     $date = sprintf('%s-%02d', $month, $day);
            //     $labels[] = (string)$day;
            //     $times[] = $date;


            //     $opStartTs = strtotime($date . ' 06:00:00');
            //     $opEndTs   = strtotime($date . ' 18:00:00');

            //     $downTimeHour = 0;

            //     // =========================
            //     // LIMIT DATA BERDASARKAN LAST DATA
            //     // =========================
            //     if ($lastDataTs && $opStartTs > $lastDataTs) {
            //         $data[]  = null;
            //         continue;
            //     }

            //     foreach ($downtimes as $dt) {

            //         $downStart = strtotime($dt['down_time_start']);
            //         $downEnd   = strtotime($dt['down_time_end']);

            //         $dateStart = date('Y-m-d', $downStart);
            //         $dateEnd   = date('Y-m-d', $downEnd);

            //         // ===== CASE 1: start & end di hari ini
            //         if ($date === $dateStart && $date === $dateEnd) {

            //             $start = max($downStart, $opStartTs);
            //             $end   = min($downEnd, $opEndTs);

            //             if ($start < $end) {
            //                 $downTimeHour += ($end - $start) / 3600;
            //             }
            //         }

            //         // ===== CASE 2: hari pertama downtime
            //         elseif ($date === $dateStart) {

            //             $start = max($downStart, $opStartTs);
            //             if ($start < $opEndTs) {
            //                 $downTimeHour += ($opEndTs - $start) / 3600;
            //             }
            //         }

            //         // ===== CASE 3: hari terakhir downtime
            //         elseif ($date === $dateEnd) {

            //             $end = min($downEnd, $opEndTs);
            //             if ($opStartTs < $end) {
            //                 $downTimeHour += ($end - $opStartTs) / 3600;
            //             }
            //         }

            //         // ===== CASE 4: hari di tengah
            //         elseif ($date > $dateStart && $date < $dateEnd) {
            //             $downTimeHour += 12;
            //         }
            //     }

            //     // safety clamp
            //     $downTimeHour = max(0, min(12, round($downTimeHour, 2)));

            //     // hitung mtbf & mttr
            //     if ($totalDowntime == 0) {
            //         $data[] = 100;

            //     }else{
            //         $mtbf = (12 - $downTimeHour) / $totalDowntime;
            //         $re = exp((-12 / $mtbf));
            //         $data[] = round($re,2)*100;
            //     }
            // }
            $labels = [];
            $times  = [];
            $data   = [];

            $totalDay = jumlah_hari($month);

            // jam operasi FIX
            $opStartHour = 6;
            $opEndHour   = 18;
            $PH          = 12;

            $lastDataTs = $this->energy->getLastDataTimestampByDevice($id_device);

            // ambil semua downtime bulan itu
            $downtimes = $this->energy->getDeviceDowntimeMonthly($id_device, $month);

            for ($day = 1; $day <= $totalDay; $day++) {
                $date = sprintf('%s-%02d', $month, $day);
                $labels[] = (string)$day;
                $times[]  = $date;

                $opStartTs = strtotime($date . ' 06:00:00');
                $opEndTs   = strtotime($date . ' 18:00:00');

                // limit data berdasarkan last data
                if ($lastDataTs && $opStartTs > $lastDataTs) {
                    $data[] = null;
                    continue;
                }

                $dayReliability = 100; // default kalau tidak ada downtime yg kena hari ini

                foreach ($downtimes as $dt) {
                    $downStart = strtotime($dt['down_time_start']);
                    $downEnd   = strtotime($dt['down_time_end']);

                    $dateStart = date('Y-m-d', $downStart);
                    $dateEnd   = date('Y-m-d', $downEnd);

                    // cek apakah tanggal ini masuk range downtime event
                    if ($date < $dateStart || $date > $dateEnd) {
                        continue;
                    }

                    // =========================
                    // hitung total hari downtime event ini
                    // =========================
                    $startDayTs = strtotime($dateStart . ' 00:00:00');
                    $endDayTs   = strtotime($dateEnd . ' 00:00:00');
                    $totalDowntimeDays = (int)(($endDayTs - $startDayTs) / 86400) + 1;

                    // =========================
                    // hitung total outage kumulatif dalam event
                    // dari day-1 sampai tanggal yang sedang diloop
                    // =========================
                    $outageHourUntilN = 0;

                    $cursor = $dateStart;
                    while ($cursor <= $date) {
                        $cursorOpStart = strtotime($cursor . ' 06:00:00');
                        $cursorOpEnd   = strtotime($cursor . ' 18:00:00');

                        $start = max($downStart, $cursorOpStart);
                        $end   = min($downEnd, $cursorOpEnd);

                        if ($start < $end) {
                            $outageHourUntilN += ($end - $start) / 3600;
                        }

                        $cursor = date('Y-m-d', strtotime($cursor . ' +1 day'));
                    }

                    // clamp maksimum outage = PH x total hari downtime sampai tanggal ini
                    $daysElapsed = (int)((strtotime($date . ' 00:00:00') - $startDayTs) / 86400) + 1;
                    $maxOutagePossible = $PH * $daysElapsed;
                    $outageHourUntilN = max(0, min($maxOutagePossible, round($outageHourUntilN, 2)));

                    // total no outage dalam event ini = 1
                    $totalNoOutage = 1;

                    $mtbf = (($PH * $totalDay) - $outageHourUntilN) / $totalNoOutage;

                    if ($mtbf <= 0) {
                        $dayReliability = 0;
                    } else {
                        $re = exp((-$PH / $mtbf));
                        $dayReliability = round($re, 2) * 100;
                    }

                    // karena 1 tanggal cukup ikut 1 event yang overlap, pakai hasil ini lalu stop
                    break;
                }

                $data[] = $dayReliability;
            }

            $title = 'Reliability';
            return $this->response->setJSON([
                'title' => $title,
                'chart_type' => 'bar',
                'unit_label' => 'Rate',
                'type' => 'bar',
                'labels' => $labels,
                'times' => $times,
                'datasets' => [[
                    'label' => $title,
                    'data'  => $data,
                    'color' => '#14B8A6',
                    'color' => '#14B8A6'
                ]]
            ]);
        }
    }

    // Chart Asset Performance
    private function eaf_efor($period, $date, $month, $id_device)
    {
        if ($period === 'daily') {


            $labels    = [];
            $times     = [];
            $dataEAF   = [];
            $dataEFOR  = [];

            // $chartStart = strtotime($date . ' 05:00:00');
            // $chartEnd   = strtotime($date . ' 18:00:00');

            // jam operasi device (LOGIC)
            $opStart = strtotime($date . ' 06:00:00');
            $opEnd   = strtotime($date . ' 18:00:00');

            $operationSec = $opEnd - $opStart; // 12 jam = 43200

            // slot 5 menit
            // $slotSec   = 300;
            // $totalSlot = (($chartEnd - $chartStart) / $slotSec) + 1;

            $startHour = 6;
            $endHour   = 18;

            // ======================
            // VALIDASI DEVICE
            // ======================
            $device = $this->dbsmart->table('tb_devices')
                ->where('id_device', $id_device)
                ->get()
                ->getRowArray();
            $downtime = $this->energy
                ->getDeviceDowntime($id_device, $date);

            $downStart = null;
            $downEnd   = null;

            if ($downtime) {
                $downStart = strtotime($downtime['down_time_start']);
                $downEnd   = strtotime($downtime['down_time_end']);
            }
            $effectiveDownStart = null;
            $effectiveDownEnd   = null;

            if ($downStart && $downEnd) {

                // irisan dengan jam operasi hari ini
                $effectiveDownStart = max($downStart, $opStart);
                $effectiveDownEnd   = min($downEnd, $opEnd);

                // kalau tidak overlap
                if ($effectiveDownStart >= $effectiveDownEnd) {
                    $effectiveDownStart = null;
                    $effectiveDownEnd   = null;
                }
            }

            $downTimeHour = 0;

            if ($downStart && $downEnd) {

                $dateStart = date('Y-m-d', $downStart);
                $dateEnd   = date('Y-m-d', $downEnd);

                $opStartTs = strtotime($date . ' 06:00:00');
                $opEndTs   = strtotime($date . ' 18:00:00');

                // =========================
                // CASE 1: tanggal start
                // =========================
                if ($date === $dateStart && $date === $dateEnd) {
                    // start & end di hari yang sama
                    $start = max($downStart, $opStartTs);
                    $end   = min($downEnd, $opEndTs);

                    if ($start < $end) {
                        $downTimeHour = ($end - $start) / 3600;
                    }
                }

                // =========================
                // CASE 2: hari pertama downtime
                // =========================
                elseif ($date === $dateStart) {
                    $start = max($downStart, $opStartTs);
                    if ($start < $opEndTs) {
                        $downTimeHour = ($opEndTs - $start) / 3600;
                    }
                }

                // =========================
                // CASE 3: hari terakhir downtime
                // =========================
                elseif ($date === $dateEnd) {
                    $end = min($downEnd, $opEndTs);
                    if ($opStartTs < $end) {
                        $downTimeHour = ($end - $opStartTs) / 3600;
                    }
                }

                // =========================
                // CASE 4: hari di tengah
                // =========================
                elseif ($date > $dateStart && $date < $dateEnd) {
                    $downTimeHour = 12;
                }
            }

            // safety clamp
            $downTimeHour = max(0, min(12, round($downTimeHour, 2)));

            $lastDataTs = $this->energy->getLastDataTimestampByDevice($id_device);



            for ($hour = $startHour; $hour <= $endHour; $hour++) {

                $slotStart = strtotime($date . sprintf(' %02d:00:00', $hour));
                $slotEnd   = strtotime($date . sprintf(' %02d:00:00', $hour + 1));


                // label tiap 30 menit
                $label = sprintf('%02d:00', $hour);
                $labels[] = $label;
                $times[]  = $label;


                // =========================
                // LIMIT DATA BERDASARKAN LAST DATA
                // =========================
                if ($lastDataTs && $slotStart > $lastDataTs) {
                    $dataEAF[]  = null;
                    $dataEFOR[] = null;
                    continue;
                }

                // cek apakah slot ini downtime
                $isDown = false;
                if ($effectiveDownStart && $effectiveDownEnd) {
                    if (
                        $slotStart < $effectiveDownEnd &&
                        $slotEnd   > $effectiveDownStart
                    ) {
                        $isDown = true;
                    }
                }


                if ($isDown) {
                    // SLOT DOWNTIME
                    $efor = ($downTimeHour / 12) * 100;
                    $eaf  = ((12 - $downTimeHour) / 12) * 100;

                    $dataEFOR[] = round($efor, 2);
                    $dataEAF[]  = round($eaf, 2);
                } else {
                    $efor = (0) * 100;
                    $eaf  = ((12 - 0) / 12) * 100;
                    // SLOT NORMAL
                    $dataEFOR[] = round($efor, 2);
                    $dataEAF[]  = round($eaf, 2);
                }
            }



            // ======================
            // RESPONSE
            // ======================
            return $this->response->setJSON([
                'title'      => 'EAF & EFOR',
                'chart_type' => 'bar',
                'type'       => 'bar',
                'unit_label' => 'Rate',
                'stacked'    => true,
                'labels'     => $labels,
                'times'      => $times,
                'datasets'   => [
                    [
                        'label' => 'EAF',
                        'data'  => $dataEAF,
                        'color' => '#00CBF5',
                        'stack' => 'availability'
                    ],
                    [
                        'label' => 'EFOR',
                        'data'  => $dataEFOR,
                        'color' => '#E62727',
                        'stack' => 'availability'
                    ],
                ]
            ]);
        } elseif ($period === 'monthly') {
            $labels   = [];
            $times   = [];
            $dataEAF  = [];
            $dataEFOR = [];

            $totalDay = jumlah_hari($month);

            // jam operasi FIX
            $opStartHour = 6;
            $opEndHour   = 18;
            $maxHour     = 12;

            // ambil semua downtime bulan itu
            $downtimes = $this->energy
                ->getDeviceDowntimeMonthly($id_device, $month);
            $lastDataTs = $this->energy->getLastDataTimestampByDevice($id_device);

            for ($day = 1; $day <= $totalDay; $day++) {

                $date = sprintf('%s-%02d', $month, $day);
                $labels[] = (string)$day;
                $times[] = $date;

                $opStartTs = strtotime($date . ' 06:00:00');
                $opEndTs   = strtotime($date . ' 18:00:00');

                $downTimeHour = 0;

                // =========================
                // LIMIT DATA BERDASARKAN LAST DATA
                // =========================
                if ($lastDataTs && $opStartTs > $lastDataTs) {
                    $dataEAF[]  = null;
                    $dataEFOR[] = null;
                    continue;
                }

                foreach ($downtimes as $dt) {

                    $downStart = strtotime($dt['down_time_start']);
                    $downEnd   = strtotime($dt['down_time_end']);

                    $dateStart = date('Y-m-d', $downStart);
                    $dateEnd   = date('Y-m-d', $downEnd);

                    // ===== CASE 1: start & end di hari ini
                    if ($date === $dateStart && $date === $dateEnd) {

                        $start = max($downStart, $opStartTs);
                        $end   = min($downEnd, $opEndTs);

                        if ($start < $end) {
                            $downTimeHour += ($end - $start) / 3600;
                        }
                    }

                    // ===== CASE 2: hari pertama downtime
                    elseif ($date === $dateStart) {

                        $start = max($downStart, $opStartTs);
                        if ($start < $opEndTs) {
                            $downTimeHour += ($opEndTs - $start) / 3600;
                        }
                    }

                    // ===== CASE 3: hari terakhir downtime
                    elseif ($date === $dateEnd) {

                        $end = min($downEnd, $opEndTs);
                        if ($opStartTs < $end) {
                            $downTimeHour += ($end - $opStartTs) / 3600;
                        }
                    }

                    // ===== CASE 4: hari di tengah
                    elseif ($date > $dateStart && $date < $dateEnd) {
                        $downTimeHour += 12;
                    }
                }

                // safety clamp
                $downTimeHour = max(0, min(12, round($downTimeHour, 2)));

                // hitung EAF & EFOR
                $efor = ($downTimeHour / 12) * 100;
                $eaf  = ((12 - $downTimeHour) / 12) * 100;

                $dataEFOR[] = round($efor, 2);
                $dataEAF[]  = round($eaf, 2);
            }
            return $this->response->setJSON([
                'title'      => 'EAF & EFOR',
                'chart_type' => 'bar',
                'type'       => 'bar',
                'stacked'    => true,
                'unit_label' => 'Rate',
                'labels'     => $labels,
                'times'     => $times,
                'datasets'   => [
                    [
                        'label' => 'EAF',
                        'data'  => $dataEAF,
                        'color' => '#00CBF5',
                        'stack' => 'availability'
                    ],
                    [
                        'label' => 'EFOR',
                        'data'  => $dataEFOR,
                        'color' => '#E62727',
                        'stack' => 'availability'
                    ],
                ]
            ]);
        }
    }




    // Chart Asset Condition
    private function dailyEnergyInverter($period, $date, $month, $sn, $url_akses)
    {
        if ($period === 'daily') {
            $labels = [];
            $data   = [];
            $times = [];


            $startTime = strtotime('05:00');
            $endTime   = strtotime('18:30');
            $nowTime   = strtotime(date('H:i')); // waktu sekarang (jam:menit)

            // total slot 5 menit
            $totalSlot = (($endTime - $startTime) / 300) + 1;

            // ambil data DB
            $result = $this->energy
                ->reportInverter($date, 'Daily', $sn)
                ->getResultArray();

            // map data DB
            $dbMap = [];
            foreach ($result as $row) {
                $dbMap[$row['jam']] = (float) array_values($row)[0];
            }

            for ($i = 0; $i < $totalSlot; $i++) {

                $currentTimestamp = $startTime + ($i * 300);
                $currentTime      = date('H:i', $currentTimestamp);
                $times[]  = $currentTime;


                // =========================
                // LABEL per 30 menit
                // =========================
                if ($i % 6 === 0) {
                    $labels[] = $currentTime;
                } else {
                    $labels[] = '';
                }

                // =========================
                // DATA LOGIC
                // =========================
                $data[] = $dbMap[$currentTime] ?? null;
            }
            $title = 'Daily Cummulative Energy';
            return $this->response->setJSON([
                'title' => $title,
                'chart_type' => 'line',
                'use_y1' => false,
                'type' => 'line',
                'labels' => $labels,
                'times' => $times,
                'unit_label' => 'kWh',
                'datasets' => [[
                    'label' => $title,
                    'data'  => $data,
                    'color' => '#FACC15',
                    'color' => '#FACC15'
                ]]
            ]);
        } elseif ($period === 'monthly') {
            $labels = [];
            $data   = [];
            $times   = [];

            // =========================
            // TOTAL HARI (STATIC)
            // =========================
            $totalDay = jumlah_hari($month); // contoh: 31

            // hari sekarang (untuk putus line)
            $today = date('Y-m-d');

            // =========================
            // AMBIL DATA DB
            // =========================
            $result = $this->energy
                ->reportInverterMonth($month, 'Daily', $sn)
                ->getResultArray();

            // =========================
            // MAP DATA: tgl + jam 17:55
            // =========================
            $dbMap = [];
            $lastPerDay = [];
            $lastJamPerDay = [];

            foreach ($result as $row) {
                $tgl = $row['tgl'];
                $val = (float) array_values($row)[0];


                // Simpan kandidat jam terakhir (untuk fallback)
                if (!isset($lastJamPerDay[$tgl]) || $jam > $lastJamPerDay[$tgl]) {
                    $lastJamPerDay[$tgl] = $jam;
                    $lastPerDay[$tgl] = $val;
                }

                // PRIORITAS: kalau ada 17:55 langsung pakai
                if ($jam === '17:55') {
                    $dbMap[$tgl] = $val;
                }
            }

            // Fallback: kalau hari itu tidak punya 17:55, pakai jam terakhir
            foreach ($lastPerDay as $tgl => $val) {
                if (!isset($dbMap[$tgl])) {
                    $dbMap[$tgl] = $val;
                }
            }
            // =========================
            // LOOP TANGGAL 1 - N
            // =========================
            for ($day = 1; $day <= $totalDay; $day++) {

                $tgl = sprintf('%s-%02d', $month, $day);

                // LABEL STATIC
                $labels[] = (string) $day;
                $times[] =  $tgl;


                $data[] = $dbMap[$tgl] ?? null;
            }
            $title = 'Monthly Cummulative Energy';
            return $this->response->setJSON([
                'title' => $title,
                'chart_type' => 'line',
                'use_y1' => false,
                'type' => 'line',
                'labels' => $labels,
                'times' => $times,
                'unit_label' => 'kWh',
                'datasets' => [[
                    'label' => $title,
                    'data'  => $data,
                    'color' => '#FACC15',
                    'color' => '#FACC15'
                ]]
            ]);
        }
    }
    private function cummulativeEnergyInverter($period, $date, $month, $sn, $url_akses)
    {
        // helper: convert "HH:MM" -> minutes
        $toMin = function (string $hm): int {
            [$h, $m] = array_map('intval', explode(':', $hm));
            return $h * 60 + $m;
        };

        // helper: build time labels from start to end, step minutes
        $buildLabels = function (string $start, string $end, int $stepMin) use ($toMin): array {
            $labels = [];
            $s = $toMin($start);
            $e = $toMin($end);
            for ($t = $s; $t <= $e; $t += $stepMin) {
                $h = intdiv($t, 60);
                $m = $t % 60;
                $labels[] = str_pad((string)$h, 2, '0', STR_PAD_LEFT) . ':' . str_pad((string)$m, 2, '0', STR_PAD_LEFT);
            }
            return $labels;
        };

        if ($period === 'daily') {
            $labels = [];
            $data   = [];
            $times  = [];

            // =========================
            // STATIC LABEL 05:00 - 18:00 (per 1 jam)
            // =========================
            for ($h = 5; $h <= 18; $h++) {
                $jam = str_pad($h, 2, '0', STR_PAD_LEFT) . ':00';
                $labels[] = $jam;
                $times[]  = $jam;
            }

            // =========================
            // AMBIL DATA DB
            // =========================
            $result = $this->energy
                ->reportInverter($date, 'Daily', $sn)
                ->getResultArray();

            // =========================
            // MAP DATA → jam (HH:MM)
            // =========================
            $dbMap = [];
            foreach ($result as $row) {
                // NOTE: pastikan row punya key 'jam'
                $dbMap[$row['jam']] = (float) array_values($row)[0];
            }

            // urutkan key jam supaya pencarian konsisten
            $dbTimes = array_keys($dbMap);
            sort($dbTimes);

            // helper: ambil value pertama (>= target)
            $findFirstVal = function (string $targetJam) use ($dbTimes, $dbMap) {
                foreach ($dbTimes as $jam) {
                    if ($jam >= $targetJam) return $dbMap[$jam];
                }
                return null;
            };

            // helper: ambil value terakhir (< target)
            $findLastValBefore = function (string $targetJam) use ($dbTimes, $dbMap) {
                $last = null;
                foreach ($dbTimes as $jam) {
                    if ($jam < $targetJam) $last = $dbMap[$jam];
                    else break; // karena sudah sort ASC
                }
                return $last;
            };

            // =========================
            // HITUNG DIFF PER JAM (05 -> 18)
            // Definisi bucket:
            //   start = first value >= jamNow
            //   end   = last  value <  jamNext
            // =========================
            for ($h = 5; $h <= 18; $h++) {
                $jamNow  = str_pad($h, 2, '0', STR_PAD_LEFT) . ':00';

                // jam terakhir (18:00) -> 0 (tidak ada bucket setelahnya)
                if ($h === 18) {
                    $data[] = 0;
                    continue;
                }

                $jamNext = str_pad($h + 1, 2, '0', STR_PAD_LEFT) . ':00';

                $startVal = $findFirstVal($jamNow);        // >= jamNow
                $endVal   = $findLastValBefore($jamNext);  // < jamNext (misal 15:55 / 15:40)

                if ($startVal === null || $endVal === null) {
                    $data[] = 0;
                    continue;
                }

                $diff = $endVal - $startVal;
                $data[] = ($diff > 0) ? round($diff, 2) : 0;
            }

            $title = 'Daily Energy';
            return $this->response->setJSON([
                'title' => $title,
                'chart_type' => 'bar',
                'type' => 'bar',
                'use_y1' => false,
                'unit_label' => 'kWh',
                'labels' => $labels,
                'times' => $times,
                'datasets' => [[
                    'label' => $title,
                    'data'  => $data,
                    'color' => '#F59E0B',
                ]]
            ]);
        }

        if ($period === 'monthly') {
            $totalDay = jumlah_hari($month);

            // =========================
            // kalau month = bulan berjalan => tampil sampai kemarin
            // =========================
            $currentYm = date('Y-m');
            $endDay = $totalDay;

            if ($month === $currentYm) {
                $todayDay = (int) date('d');
                $endDay = $totalDay; // kalau tgl 7 => 6
            }

            // kalau endDay 0, balikin kosong (opsional)
            if ($endDay <= 0) {
                return $this->response->setJSON([
                    'title' => 'Daily Energy',
                    'chart_type' => 'bar',
                    'type' => 'bar',
                    'use_y1' => false,
                    'labels' => [],
                    'times' => [],
                    'datasets' => [[
                        'label' => 'Daily Energy',
                        'data'  => [],
                        'color' => '#FDB813',
                    ]]
                ]);
            }

            // =========================
            // AMBIL DATA DB (1 bulan)
            // PENTING: query harus ORDER BY created_at ASC
            // =========================
            $result = $this->energy
                ->reportInverterMonth($month, 'Daily', $sn)
                ->getResultArray();

            // =========================
            // KUMPULIN PER HARI: startVal (>=05:00) & endVal (<=18:30)
            // =========================
            $startVal = []; // tgl => value (first >=05:00)
            $endVal   = []; // tgl => value (last <=18:30)

            foreach ($result as $row) {
                $tgl = $row['tgl'];       // YYYY-MM-DD
                $jam = $row['jam'];       // HH:MM
                $val = (float) array_values($row)[0];

                // ambil last <= 18:30 (karena urutan ASC, overwrite aman)
                if ($jam <= '18:30') {
                    $endVal[$tgl] = $val;
                }
            }

            // =========================
            // LOOP 1 - endDay, energy = endVal - startVal
            // =========================
            $labels = [];
            $times  = [];
            $data   = [];

            for ($day = 1; $day <= $endDay; $day++) {
                $tgl = sprintf('%s-%02d', $month, $day);
                $labels[] = (string) $day;
                $times[]  = $tgl;

                $sv = $startVal[$tgl] ?? null;
                $ev = $endVal[$tgl] ?? null;

                if ($sv === null || $ev === null) {
                    $data[] = 0;
                    continue;
                }

                $diff = $ev - $sv;
                $data[] = ($diff > 0) ? round($diff, 2) : 0;
            }

            $title = 'Daily Energy';
            return $this->response->setJSON([
                'title' => $title,
                'chart_type' => 'bar',
                'type' => 'bar',
                'use_y1' => false,
                'labels' => $labels,
                'times' => $times,
                'datasets' => [[
                    'label' => $title,
                    'data'  => $data,
                    'color' => '#FDB813',
                ]]
            ]);
        }
    }
    private function activePowerInverter($period, $date, $month, $sn, $url_akses)
    {
        if ($period === 'daily') {
            $labels = [];
            $data   = [];
            $times   = [];


            $startTime = strtotime('05:00');

            $endTime   = strtotime('18:30');
            $nowTime   = strtotime(date('H:i')); // waktu sekarang (jam:menit)

            // total slot 5 menit
            $totalSlot = (($endTime - $startTime) / 300) + 1;

            // ambil data DB
            $result = $this->energy
                ->reportInverter($date, 'Active Power', $sn)
                ->getResultArray();

            // map data DB
            $dbMap = [];
            foreach ($result as $row) {
                $dbMap[$row['jam']] = (float) round(array_values($row)[0], 2);
            }

            for ($i = 0; $i < $totalSlot; $i++) {

                $currentTimestamp = $startTime + ($i * 300);
                $currentTime      = date('H:i', $currentTimestamp);
                $times[]      = $currentTime;

                // =========================
                // LABEL per 30 menit
                // =========================
                if ($i % 6 === 0) {
                    $labels[] = $currentTime;
                } else {
                    $labels[] = '';
                }

                // =========================
                // DATA LOGIC
                // =========================
                $data[] = $dbMap[$currentTime] ?? null;
            }
            $title = 'Active Power';
            return $this->response->setJSON([
                'title' => $title,
                'chart_type' => 'bar',
                'type' => 'bar',
                'use_y1' => false,
                'labels' => $labels,
                'unit_label' => 'kW',
                'times' => $times,
                'datasets' => [[
                    'label' => $title,
                    'data'  => $data,
                    'color' => '#FDB813',
                    'color' => '#FDB813'
                ]]
            ]);
        } elseif ($period === 'monthly') {
            $labels = [];
            $data   = [];
            $times   = [];

            // =========================
            // TOTAL HARI (STATIC)
            // =========================
            $totalDay = jumlah_hari($month); // contoh: 31
            $today    = date('Y-m-d');

            // =========================
            // AMBIL DATA DB
            // =========================
            $result = $this->energy
                ->reportInverterMonth($month, 'Active Power', $sn)
                ->getResultArray();

            // =========================
            // MAP DATA PER TANGGAL
            // =========================
            $tmpMap = [];

            foreach ($result as $row) {
                $tgl   = $row['tgl'];
                $value = (float) array_values($row)[0];

                // skip data aneh
                if ($value <= 0) continue;

                $tmpMap[$tgl][] = $value;
            }

            // =========================
            // HITUNG AVERAGE PER HARI
            // =========================
            $avgMap = [];

            foreach ($tmpMap as $tgl => $values) {
                $avgMap[$tgl] = round(array_sum($values) / count($values), 2);
            }

            // =========================
            // LOOP TANGGAL 1 - N
            // =========================
            for ($day = 1; $day <= $totalDay; $day++) {

                $tgl = sprintf('%s-%02d', $month, $day);

                // LABEL STATIC
                $labels[] = (string) $day;
                $times[] =  $tgl;

                $data[] = $avgMap[$tgl] ?? null;
            }

            $title = 'Active Power';
            return $this->response->setJSON([
                'title' => $title,
                'chart_type' => 'bar',
                'type' => 'bar',
                'use_y1' => false,
                'labels' => $labels,
                'unit_label' => 'kW',
                'times' => $times,
                'datasets' => [[
                    'label' => $title,
                    'data'  => $data,
                    'color' => '#F59E0B',
                    'color' => '#F59E0B'
                ]]
            ]);
        }
    }
    private function normalizePvName($name)
    {
        $name = trim($name);

        if (preg_match('/^PV[\s\-]*0*(\d+)/i', $name, $m)) {
            return 'PV ' . intval($m[1]);
        }

        if (preg_match('/^MPPT[\s\-]*0*(\d+)/i', $name, $m)) {
            return 'MPPT ' . intval($m[1]);
        }

        // if (preg_match('/^STR[\s\-]*0*(\d+)/i', $name, $m)) {
        //     return 'STR ' . intval($m[1]);
        // }

        return null;
    }
    private function pvSort($a, $b)
    {
        preg_match('/^\D+/', $a, $pa);
        preg_match('/^\D+/', $b, $pb);

        $prefixA = isset($pa[0]) ? trim($pa[0]) : '';
        $prefixB = isset($pb[0]) ? trim($pb[0]) : '';

        if ($prefixA !== $prefixB) {
            return strcmp($prefixA, $prefixB);
        }

        preg_match('/\d+/', $a, $ma);
        preg_match('/\d+/', $b, $mb);

        $na = isset($ma[0]) ? (int) $ma[0] : 0;
        $nb = isset($mb[0]) ? (int) $mb[0] : 0;

        return $na <=> $nb;
    }

    private function dcInverter($period, $date, $month, $sn, $url_akses)
    {
        if ($period === 'daily') {

            $labels = [];
            $times  = [];


            $startTime = strtotime('05:00');

            $endTime   = strtotime('18:30');
            $totalSlot = (($endTime - $startTime) / 300) + 1;

            $result = $this->energy
                ->reportDcStringDaily($date, $sn)
                ->getResultArray();

            // map: [PV][HH:ii] => voltage/current
            $pvSet = [];
            $dbMap = [];

            foreach ($result as $row) {
                $pv = $this->normalizePvName($row['string_name']);
                if (!$pv) continue; // skip yg bukan PV

                $pvSet[$pv] = true;

                $jam = date('H:i', strtotime($row['created_at']));
                $voltage = (float) $row['pv_voltage'];
                $current = (float) $row['pv_current'];

                if ($voltage == -21474836.48) $voltage = 0;
                if ($current == -2147483.648) $current = 0;

                $dbMap[$pv][$jam] = [
                    'voltage' => $voltage,
                    'current' => $current,
                ];
            }

            $pvKeys = array_keys($pvSet);
            usort($pvKeys, [$this, 'pvSort']);

            // init data per PV
            $pvVoltage = [];
            $pvCurrent = [];
            foreach ($pvKeys as $pv) {
                $pvVoltage[$pv] = [];
                $pvCurrent[$pv] = [];
            }

            // build slot 5 menit
            for ($i = 0; $i < $totalSlot; $i++) {
                $ts = $startTime + ($i * 300);
                $t  = date('H:i', $ts);

                $times[]  = $t;
                $labels[] = ($i % 6 === 0) ? $t : '';

                foreach ($pvKeys as $pv) {
                    $pvVoltage[$pv][] = $dbMap[$pv][$t]['voltage'] ?? 0;
                    $pvCurrent[$pv][] = $dbMap[$pv][$t]['current'] ?? 0;
                }
            }

            // datasets per PV: Voltage + Current
            $palette = ['#1F5BF5', '#0084FF', '#472EFD', '#FF981B', '#FF6C62', '#30DA72', '#FFD52D', '#8C63DA', '#10B9DB', '#0D97BB'];
            $datasets = [];
            $c = 0;

            foreach ($pvKeys as $pv) {
                $colorV = $palette[$c % count($palette)];
                $colorA = $palette[($c + 1) % count($palette)];
                $c += 2;

                $datasets[] = [
                    'label'   => $pv . ' Voltage (V)',
                    'data'    => $pvVoltage[$pv],
                    'color'   => $colorV,
                    'yAxisID' => 'y',
                    'pv_key'  => $pv,
                ];

                $datasets[] = [
                    'label'   => $pv . ' Current (A)',
                    'data'    => $pvCurrent[$pv],
                    'color'   => $colorA,
                    'yAxisID' => 'y1',
                    'pv_key'  => $pv,
                ];
            }

            return $this->response->setJSON([
                'title'      => 'DC System',
                'chart_type' => 'line',
                'type'       => 'line',
                'labels'     => $labels,
                'times'      => $times,
                'unit_label' => ['y' => 'V', 'y1' => 'A'],
                'use_y1'     => true,
                'meta' => [
                    'dc_selector'      => true,
                    'dc_selector_mode' => 'pv',
                    'pv_list'          => $pvKeys,
                ],
                'datasets' => $datasets
            ]);
        }

        if ($period === 'monthly') {

            $labels = [];
            $times  = [];

            $totalDay = jumlah_hari($month);

            $result = $this->energy
                ->reportDcStringMonth($month, $sn)
                ->getResultArray();

            // agg: [PV][tgl] => sum/count
            $pvSet = [];
            $agg = [];

            foreach ($result as $row) {
                $pv = $this->normalizePvName($row['string_name']);
                if (!$pv) continue;

                $pvSet[$pv] = true;

                $tgl = $row['tgl'];

                $v = (float) $row['pv_voltage'];
                $a = (float) $row['pv_current'];

                if ($v == -21474836.48) $v = 0;
                if ($a == -2147483.648) $a = 0;

                if (!isset($agg[$pv][$tgl])) {
                    $agg[$pv][$tgl] = ['sumV' => 0, 'cntV' => 0, 'sumA' => 0, 'cntA' => 0];
                }

                $agg[$pv][$tgl]['sumV'] += $v;
                $agg[$pv][$tgl]['cntV']++;

                $agg[$pv][$tgl]['sumA'] += $a;
                $agg[$pv][$tgl]['cntA']++;
            }

            $pvKeys = array_keys($pvSet);
            usort($pvKeys, [$this, 'pvSort']);

            $pvVoltage = [];
            $pvCurrent = [];
            foreach ($pvKeys as $pv) {
                $pvVoltage[$pv] = [];
                $pvCurrent[$pv] = [];
            }

            for ($day = 1; $day <= $totalDay; $day++) {
                $tgl = sprintf('%s-%02d', $month, $day);

                $labels[] = (string)$day;
                $times[]  = $tgl;

                foreach ($pvKeys as $pv) {
                    if (isset($agg[$pv][$tgl])) {
                        $pvVoltage[$pv][] = $agg[$pv][$tgl]['sumV'] / max(1, $agg[$pv][$tgl]['cntV']);
                        $pvCurrent[$pv][] = $agg[$pv][$tgl]['sumA'] / max(1, $agg[$pv][$tgl]['cntA']);
                    } else {
                        $pvVoltage[$pv][] = 0;
                        $pvCurrent[$pv][] = 0;
                    }
                }
            }

            $palette = ['#1F5BF5', '#0084FF', '#472EFD', '#FF981B', '#FF6C62', '#30DA72', '#FFD52D', '#8C63DA', '#10B9DB', '#0D97BB'];
            $datasets = [];
            $c = 0;

            foreach ($pvKeys as $pv) {
                $colorV = $palette[$c % count($palette)];
                $colorA = $palette[($c + 1) % count($palette)];
                $c += 2;

                $datasets[] = [
                    'label'   => $pv . ' Voltage (V)',
                    'data'    => $pvVoltage[$pv],
                    'color'   => $colorV,
                    'yAxisID' => 'y',
                    'pv_key'  => $pv,
                ];
                $datasets[] = [
                    'label'   => $pv . ' Current (A)',
                    'data'    => $pvCurrent[$pv],
                    'color'   => $colorA,
                    'yAxisID' => 'y1',
                    'pv_key'  => $pv,
                ];
            }

            return $this->response->setJSON([
                'title'      => 'DC System',
                'chart_type' => 'line',
                'type'       => 'line',
                'labels'     => $labels,
                'times'      => $times,
                'unit_label' => ['y' => 'V', 'y1' => 'A'],
                'use_y1'     => true,
                'meta' => [
                    'dc_selector'      => true,
                    'dc_selector_mode' => 'pv',
                    'pv_list'          => $pvKeys,
                ],
                'datasets' => $datasets
            ]);
        }

        // fallback
        return $this->response->setJSON([
            'title' => 'DC System',
            'type'  => 'line',
            'labels' => [],
            'times' => [],
            'datasets' => []
        ]);
    }
    private function acInverter($period, $date, $month, $sn, $url_akses)
    {
        // helper sanitasi nilai invalid
        $fixCurrent = function ($v) {
            return ($v == -2147483.648) ? 0 : (float)$v;
        };
        $fixVoltage = function ($v) {
            return ($v == 42949672.95) ? 0 : (float)$v;
        };

        if ($period === 'daily') {

            $labels = [];
            $times  = [];

            // 6 dataset (A/B/C voltage + A/B/C current)
            $vA = [];
            $vB = [];
            $vC = [];
            $cA = [];
            $cB = [];
            $cC = [];


            $startTime = strtotime('05:00');
            $endTime   = strtotime('18:30');
            $totalSlot = (($endTime - $startTime) / 300) + 1; // 5 menit

            // ambil data
            $currentResult = $this->energy->reportInverter($date, 'Current', $sn)->getResultArray();
            $voltageResult = $this->energy->reportInverter($date, 'Voltage', $sn)->getResultArray();

            // map per jam
            $dbMap = [];

            foreach ($currentResult as $row) {
                $jam = $row['jam'];

                $dbMap[$jam]['cA'] = round($fixCurrent($row['phase_a_current']), 2);
                $dbMap[$jam]['cB'] = round($fixCurrent($row['phase_b_current']), 2);
                $dbMap[$jam]['cC'] = round($fixCurrent($row['phase_c_current']), 2);
            }

            foreach ($voltageResult as $row) {
                $jam = $row['jam'];

                $dbMap[$jam]['vA'] = round($fixVoltage($row['phase_a_voltage']), 2);
                $dbMap[$jam]['vB'] = round($fixVoltage($row['phase_b_voltage']), 2);
                $dbMap[$jam]['vC'] = round($fixVoltage($row['phase_c_voltage']), 2);
            }

            // loop 5 menit
            for ($i = 0; $i < $totalSlot; $i++) {

                $ts = $startTime + ($i * 300);
                $t  = date('H:i', $ts);

                $times[]  = $t;
                $labels[] = ($i % 6 === 0) ? $t : ''; // label tiap 30 menit

                $vA[] = $dbMap[$t]['vA'] ?? null;
                $vB[] = $dbMap[$t]['vB'] ?? null;
                $vC[] = $dbMap[$t]['vC'] ?? null;

                $cA[] = $dbMap[$t]['cA'] ?? null;
                $cB[] = $dbMap[$t]['cB'] ?? null;
                $cC[] = $dbMap[$t]['cC'] ?? null;
            }

            return $this->response->setJSON([
                'title'      => 'AC System',
                'chart_type' => 'line',
                'type'       => 'line',
                'use_y1'     => true,
                'labels'     => $labels,
                'times'      => $times,
                'unit_label' => [
                    'y'  => 'V',
                    'y1' => 'A',
                ],
                'meta' => ['line_style_group' => 'phase3'],
                'datasets'   => [
                    ['label' => 'Voltage A (V)', 'data' => $vA, 'color' => '#FF7700', 'yAxisID' => 'y'],
                    ['label' => 'Voltage B (V)', 'data' => $vB, 'color' => '#FE9200', 'yAxisID' => 'y'],
                    ['label' => 'Voltage C (V)', 'data' => $vC, 'color' => '#FDAD00', 'yAxisID' => 'y'],

                    ['label' => 'Current A (A)', 'data' => $cA, 'color' => '#0077DE', 'yAxisID' => 'y1'],
                    ['label' => 'Current B (A)', 'data' => $cB, 'color' => '#004F94', 'yAxisID' => 'y1'],
                    ['label' => 'Current C (A)', 'data' => $cC, 'color' => '#0063B9', 'yAxisID' => 'y1'],
                ]
            ]);
        } elseif ($period === 'monthly') {

            $labels = [];
            $times  = [];

            // daily avg per phase (bukan avg 3 phase, tapi avg harian per phase)
            $vA = [];
            $vB = [];
            $vC = [];
            $cA = [];
            $cB = [];
            $cC = [];

            $totalDay = jumlah_hari($month);

            $currentResult = $this->energy->reportInverterMonth($month, 'Current', $sn)->getResultArray();
            $voltageResult = $this->energy->reportInverterMonth($month, 'Voltage', $sn)->getResultArray();

            $dbMap = [];

            // CURRENT per tgl kumpulin list
            foreach ($currentResult as $row) {
                $tgl = $row['tgl'];

                $dbMap[$tgl]['cA'][] = round($fixCurrent($row['phase_a_current']), 2);
                $dbMap[$tgl]['cB'][] = round($fixCurrent($row['phase_b_current']), 2);
                $dbMap[$tgl]['cC'][] = round($fixCurrent($row['phase_c_current']), 2);
            }

            // VOLTAGE per tgl kumpulin list
            foreach ($voltageResult as $row) {
                $tgl = $row['tgl'];

                $dbMap[$tgl]['vA'][] = round($fixVoltage($row['phase_a_voltage']), 2);
                $dbMap[$tgl]['vB'][] = round($fixVoltage($row['phase_b_voltage']), 2);
                $dbMap[$tgl]['vC'][] = round($fixVoltage($row['phase_c_voltage']), 2);
            }

            // helper avg aman
            $avgOrNull = function ($arr) {
                if (!is_array($arr) || count($arr) === 0) return null;
                return round(array_sum($arr) / count($arr), 2);
            };

            for ($day = 1; $day <= $totalDay; $day++) {
                $tgl = sprintf('%s-%02d', $month, $day);

                $labels[] = (string)$day;
                $times[]  = $tgl;

                $vA[] = isset($dbMap[$tgl]['vA']) ? $avgOrNull($dbMap[$tgl]['vA']) : null;
                $vB[] = isset($dbMap[$tgl]['vB']) ? $avgOrNull($dbMap[$tgl]['vB']) : null;
                $vC[] = isset($dbMap[$tgl]['vC']) ? $avgOrNull($dbMap[$tgl]['vC']) : null;

                $cA[] = isset($dbMap[$tgl]['cA']) ? $avgOrNull($dbMap[$tgl]['cA']) : null;
                $cB[] = isset($dbMap[$tgl]['cB']) ? $avgOrNull($dbMap[$tgl]['cB']) : null;
                $cC[] = isset($dbMap[$tgl]['cC']) ? $avgOrNull($dbMap[$tgl]['cC']) : null;
            }

            return $this->response->setJSON([
                'title'      => 'AC System',
                'chart_type' => 'line',
                'type'       => 'line',
                'use_y1'     => true,
                'labels'     => $labels,
                'times'      => $times,
                'unit_label' => [
                    'y'  => 'V',
                    'y1' => 'A',
                ],
                'meta' => ['line_style_group' => 'phase3'],
                'datasets'   => [
                    ['label' => 'Voltage A (V)', 'data' => $vA, 'color' => '#F95607', 'yAxisID' => 'y'],
                    ['label' => 'Voltage B (V)', 'data' => $vB, 'color' => '#FF8A00', 'yAxisID' => 'y'],
                    ['label' => 'Voltage C (V)', 'data' => $vC, 'color' => '#FFD166', 'yAxisID' => 'y'],

                    ['label' => 'Current A (A)', 'data' => $cA, 'color' => '#02C39A', 'yAxisID' => 'y1'],
                    ['label' => 'Current B (A)', 'data' => $cB, 'color' => '#00A896', 'yAxisID' => 'y1'],
                    ['label' => 'Current C (A)', 'data' => $cC, 'color' => '#028090', 'yAxisID' => 'y1'],
                ]
            ]);
        }
    }
    private function frequencyInverter($period, $date, $month, $sn, $url_akses)
    {
        if ($period === 'daily') {
            $labels = [];
            $data   = [];
            $times   = [];


            $startTime = strtotime('05:00');
            $endTime   = strtotime('18:30');
            $nowTime   = strtotime(date('H:i')); // waktu sekarang (jam:menit)

            // total slot 5 menit
            $totalSlot = (($endTime - $startTime) / 300) + 1;

            // ambil data DB
            $result = $this->energy
                ->reportInverter($date, 'Frequency', $sn)
                ->getResultArray();

            // map data DB
            $dbMap = [];
            foreach ($result as $row) {
                $values = array_values($row);
                $value  = isset($values[0]) ? (float) $values[0] : 0;

                if ($value == 42949671.99) {
                    $value = 0;
                }

                $dbMap[$row['jam']] = (float) round($value, 2);
            }

            for ($i = 0; $i < $totalSlot; $i++) {

                $currentTimestamp = $startTime + ($i * 300);
                $currentTime      = date('H:i', $currentTimestamp);
                $times[]      = $currentTime;

                // =========================
                // LABEL per 30 menit
                // =========================
                if ($i % 6 === 0) {
                    $labels[] = $currentTime;
                } else {
                    $labels[] = '';
                }

                // =========================
                // DATA LOGIC
                // =========================

                $data[] = $dbMap[$currentTime] ?? null;
            }
            $title = 'Frequency';
            return $this->response->setJSON([
                'title' => $title,
                'chart_type' => 'line',
                'type' => 'line',
                'labels' => $labels,
                'use_y1' => false,
                'unit_label' => 'Hz',
                'times' => $times,
                'datasets' => [[
                    'label' => $title,
                    'data'  => $data,
                    'color' => '#0057EB',
                    'color' => '#0057EB'
                ]]
            ]);
        } elseif ($period === 'monthly') {
            $labels = [];
            $data   = [];
            $times   = [];

            // =========================
            // TOTAL HARI (STATIC)
            // =========================
            $totalDay = jumlah_hari($month); // contoh: 31
            $today    = date('Y-m-d');

            // =========================
            // AMBIL DATA DB
            // =========================
            $result = $this->energy
                ->reportInverterMonth($month, 'Frequency', $sn)
                ->getResultArray();

            // =========================
            // MAP DATA PER TANGGAL
            // =========================
            $tmpMap = [];

            foreach ($result as $row) {
                $tgl   = $row['tgl'];

                $value = (float) array_values($row)[0];


                if ($value == 42949671.99) {
                    $value = 0;
                }

                // skip data aneh
                if ($value <= 0) continue;

                $tmpMap[$tgl][] = $value;
            }

            // =========================
            // HITUNG AVERAGE PER HARI
            // =========================
            $avgMap = [];

            foreach ($tmpMap as $tgl => $values) {
                $avgMap[$tgl] = round(array_sum($values) / count($values), 2);
            }

            // =========================
            // LOOP TANGGAL 1 - N
            // =========================
            for ($day = 1; $day <= $totalDay; $day++) {

                $tgl = sprintf('%s-%02d', $month, $day);

                // LABEL STATIC
                $labels[] = (string) $day;
                $times[] = $tgl;

                $data[] = $avgMap[$tgl] ?? null;
            }

            $title = 'Frequency';
            return $this->response->setJSON([
                'title' => $title,
                'chart_type' => 'line',
                'type' => 'line',
                'use_y1' => false,
                'unit_label' => 'Hz',
                'labels' => $labels,
                'times' => $times,
                'datasets' => [[
                    'label' => $title,
                    'data'  => $data,
                    'color' => '#0057EB',
                    'color' => '#0057EB'
                ]]
            ]);
        }
    }

    private function tempratureInverter($period, $date, $month, $sn, $url_akses)
    {
        if ($period === 'daily') {
            $labels = [];
            $data   = [];
            $times   = [];


            $startTime = strtotime('05:00');
            $endTime   = strtotime('18:30');
            $nowTime   = strtotime(date('H:i')); // waktu sekarang (jam:menit)

            // total slot 5 menit
            $totalSlot = (($endTime - $startTime) / 300) + 1;

            // ambil data DB
            $result = $this->energy
                ->reportInverter($date, 'Temperature', $sn)
                ->getResultArray();

            // map data DB
            $dbMap = [];

            foreach ($result as $row) {
                $values = array_values($row);
                $value  = isset($values[0]) ? (float) $values[0] : 0;

                if ($value == -214748364.8) {
                    $value = 0;
                }

                $dbMap[$row['jam']] = (float) round($value, 2);
            }

            for ($i = 0; $i < $totalSlot; $i++) {

                $currentTimestamp = $startTime + ($i * 300);
                $currentTime      = date('H:i', $currentTimestamp);
                $times[]      = $currentTime;

                // =========================
                // LABEL per 30 menit
                // =========================
                if ($i % 6 === 0) {
                    $labels[] = $currentTime;
                } else {
                    $labels[] = '';
                }

                // =========================
                // DATA LOGIC
                // =========================
                $data[] = $dbMap[$currentTime] ?? null;
            }
            $title = 'Temperature';
            return $this->response->setJSON([
                'title' => $title,
                'chart_type' => 'line',
                'type' => 'line',
                'labels' => $labels,
                'use_y1' => false,
                'unit_label' => '°C',
                'times' => $times,
                'datasets' => [[
                    'label' => $title,
                    'data'  => $data,
                    'color' => '#BB114A',
                    'color' => '#BB114A'
                ]]
            ]);
        } elseif ($period === 'monthly') {
            $labels = [];
            $times = [];
            $data   = [];

            // =========================
            // TOTAL HARI (STATIC)
            // =========================
            $totalDay = jumlah_hari($month); // contoh: 31
            $today    = date('Y-m-d');

            // =========================
            // AMBIL DATA DB
            // =========================
            $result = $this->energy
                ->reportInverterMonth($month, 'Temperature', $sn)
                ->getResultArray();

            // =========================
            // MAP DATA PER TANGGAL
            // =========================
            $tmpMap = [];

            foreach ($result as $row) {
                $tgl   = $row['tgl'];
                $value = (float) array_values($row)[0];

                // skip data aneh
                if ($value <= 0) continue;

                $tmpMap[$tgl][] = $value;
            }

            // =========================
            // HITUNG AVERAGE PER HARI
            // =========================
            $avgMap = [];

            foreach ($tmpMap as $tgl => $values) {
                $avgMap[$tgl] = round(array_sum($values) / count($values), 2);
            }

            // =========================
            // LOOP TANGGAL 1 - N
            // =========================
            for ($day = 1; $day <= $totalDay; $day++) {

                $tgl = sprintf('%s-%02d', $month, $day);

                // LABEL STATIC
                $labels[] = (string) $day;
                $times[] =  $tgl;

                $data[] = $avgMap[$tgl] ?? null;
            }

            $title = 'Temperature';
            return $this->response->setJSON([
                'title' => $title,
                'chart_type' => 'line',
                'type' => 'line',
                'use_y1' => false,
                'labels' => $labels,
                'times' => $times,
                'unit_label' => '°C',
                'datasets' => [[
                    'label' => $title,
                    'data'  => $data,
                    'color' => '#BB114A',
                    'color' => '#BB114A'
                ]]
            ]);
        }
    }


    private function performanceRatio($period, $date, $month, $sn, $url_akses)
    {
        // =========================
        // HELPER: map DB jam->value + sort key
        // =========================
        $buildDbMap = function (array $rows): array {
            $dbMap = [];
            foreach ($rows as $row) {
                $dbMap[$row['jam']] = (float) array_values($row)[0];
            }
            $dbTimes = array_keys($dbMap);
            sort($dbTimes);
            return [$dbMap, $dbTimes];
        };

        // helper cari value terdekat setelah jam target (>= target)
        $findNextVal = function (string $targetJam, array $dbTimes, array $dbMap) {
            foreach ($dbTimes as $jam) {
                if ($jam >= $targetJam) return $dbMap[$jam];
            }
            return null;
        };

        // =========================
        // DAILY
        // =========================
        if ($period === 'daily') {

            // ambil inverter data harian
            $resultInv = $this->energy
                ->reportInverter($date, 'Daily', $sn)
                ->getResultArray();

            [$dbMap, $dbTimes] = $buildDbMap($resultInv);

            // =========================
            // HITUNG ENERGY ACTUAL PER JAM (05:00 - 18:00) 1 jam
            // sama persis seperti cummulativeEnergyInverter(daily)
            // =========================
            $ecPerHour = []; // index by hour integer
            for ($h = 5; $h <= 18; $h++) {

                // jam terakhir (18:00) -> 0
                if ($h === 18) {
                    $ecPerHour[$h] = 0;
                    continue;
                }

                $jamNow  = str_pad($h, 2, '0', STR_PAD_LEFT) . ':00';
                $jamNext = str_pad($h + 1, 2, '0', STR_PAD_LEFT) . ':00';

                // NOTE: di logic kamu valNow default 0 kalau jamNow gak ada
                $valNow  = $dbMap[$jamNow] ?? 0;

                $valNext = $dbMap[$jamNext] ?? null;

                if ($valNext === null) {
                    $valNext = $findNextVal($jamNext, $dbTimes, $dbMap);
                }

                if ($valNext === null) {
                    $ecPerHour[$h] = 0;
                    continue;
                }

                $diff = $valNext - $valNow;
                $ecPerHour[$h] = ($diff > 0) ? round($diff, 2) : 0;
            }

            // =============================
            // ENERGY POTENTIAL PER JAM (06–18) (punya kamu)
            // =============================
            $energyPotential = [];
            for ($h = 6; $h <= 18; $h++) $energyPotential[$h] = 0;

            $projects = ($url_akses === 'all')
                ? $this->ProjectModel->getAllProject()->getResultArray()
                : [$this->ProjectModel->getProjectByUrl($url_akses)];

            $countInverter = $this->energy->countActiveInverter($url_akses);

            foreach ($projects as $project) {
                $url = $project['url_akses'];

                $irradiance = $this->energy
                    ->cuacaToday($url, $date)
                    ->getResult();

                $list_cluster = $this->ProjectModel
                    ->getClusterByProject($url)
                    ->getResultArray();

                foreach ($list_cluster as $lc) {
                    foreach ($irradiance as $data) {

                        $hour = (int) $data->jam;
                        if ($hour < 6 || $hour > 18) continue;

                        $solarValue = $data->solar;
                        if ($url_akses === 'RLbTfs') {
                            $solarValue = ($solarValue * 0.32) + $solarValue;
                        }

                        $ep = ($lc['modul_area'] * $lc['efesiensi_modul'] * $solarValue) / 1000;
                        $energyPotential[$hour] += round($ep / $countInverter, 2);
                    }
                }
            }

            // =========================
            // HITUNG PR (06–18)
            // ec pakai hasil jam yang sama (06-18) dari ecPerHour
            // =========================
            $labels = [];
            $times  = [];
            $data   = [];

            for ($hour = 6; $hour <= 18; $hour++) {
                $jam = str_pad($hour, 2, '0', STR_PAD_LEFT) . ':00';
                $labels[] = $jam;
                $times[]  = $jam;

                $ec = $ecPerHour[$hour] ?? 0;
                $ep = $energyPotential[$hour] ?? 0;

                // kalau ec null atau ep <=0 => null biar ga ada titik palsu
                if ($ec === null || $ep <= 0) {
                    $data[] = null;
                } else {
                    $val = round(($ec / $ep) * 100, 2);
                    $data[] = ($val > 0) ? $val : null;
                    // $data[] = round(($ec / $ep) * 100, 2);
                }
            }

            $title = 'Performance Ratio';
            return $this->response->setJSON([
                'title' => $title,
                'chart_type' => 'line',
                'type' => 'line',
                'labels' => $labels,
                'times' => $times,
                'unit_label' => 'Rate',
                'datasets' => [[
                    'label' => $title,
                    'data'  => $data,
                    'color' => '#90E0EF',
                ]]
            ]);
        }

        // =========================
        // MONTHLY
        // =========================
        if ($period === 'monthly') {

            $totalDay = jumlah_hari($month);

            // kalau month = bulan berjalan => tampil sampai kemarin
            $currentYm = date('Y-m');
            $endDay = $totalDay;
            if ($month === $currentYm) {
                $todayDay = (int) date('d');
                $endDay = $totalDay;
            }

            // kalau endDay <= 0 => kosong
            if ($endDay <= 0) {
                return $this->response->setJSON([
                    'title' => 'Performance Ratio',
                    'chart_type' => 'line',
                    'type' => 'line',
                    'labels' => [],
                    'times' => [],
                    'unit_label' => 'Rate',
                    'datasets' => [[
                        'label' => 'Performance Ratio',
                        'data'  => [],
                        'color' => '#90E0EF',
                    ]]
                ]);
            }

            // ambil data inverter sebulan (WAJIB order ASC dari query)
            $resultInv = $this->energy
                ->reportInverterMonth($month, 'Daily', $sn)
                ->getResultArray();

            // sama persis dengan cummulativeEnergyInverter(monthly)
            $startVal = []; // first >=05:00
            $endVal   = []; // last <=18:30

            foreach ($resultInv as $row) {
                $tgl = $row['tgl'];
                $jam = $row['jam'];
                $val = (float) array_values($row)[0];

                if ($jam <= '18:30') {
                    $endVal[$tgl] = $val; // overwrite => last <=18:30
                }
            }

            // energy actual per day (ec)
            $ecPerDay = []; // day => kWh or null
            for ($day = 1; $day <= $endDay; $day++) {
                $tgl = sprintf('%s-%02d', $month, $day);

                $sv = $startVal[$tgl] ?? null;
                $ev = $endVal[$tgl] ?? null;

                // IMPORTANT:
                // kalau salah satu gak ada => null (biar hari itu "no data", tidak bikin angka palsu)
                if ($sv === null || $ev === null) {
                    $ecPerDay[$day] = null;
                    continue;
                }

                $diff = $ev - $sv;
                $ecPerDay[$day] = ($diff > 0) ? round($diff, 2) : 0;
            }

            // =========================
            // ENERGY POTENTIAL PER HARI (punya kamu)
            // =========================
            $energyPotential = [];
            for ($day = 1; $day <= $endDay; $day++) {
                $energyPotential[$day] = 0;
            }

            $projects = ($url_akses === 'all')
                ? $this->ProjectModel->getAllProject()->getResultArray()
                : [$this->ProjectModel->getProjectByUrl($url_akses)];

            $countInverter = $this->energy->countActiveInverter($url_akses);

            foreach ($projects as $project) {
                $ma  = (float) $project['modul_area'];
                $em  = (float) $project['efesiensi_modul'];
                $url = $project['url_akses'];

                $irradiance = $this->potentialsMonth($url, $month); // tgl => solar

                foreach ($irradiance as $tgl => $solar) {
                    $d = (int) date('d', strtotime($tgl));
                    if ($d < 1 || $d > $endDay) continue;

                    $solarValue = $solar;
                    if ($url_akses === 'RLbTfs') {
                        $solarValue = ($solarValue * 0.32) + $solarValue;
                    }

                    $ep = ($ma * $em * $solarValue) / 1000;
                    $energyPotential[$d] += round($ep / $countInverter, 2);
                }
            }

            // =========================
            // HITUNG PR PER HARI
            // =========================
            $labels = [];
            $times  = [];
            $data   = [];

            for ($day = 1; $day <= $endDay; $day++) {
                $labels[] = str_pad((string)$day, 2, '0', STR_PAD_LEFT);
                $times[]  = $month . '-' . str_pad((string)$day, 2, '0', STR_PAD_LEFT);

                $ec = $ecPerDay[$day] ?? null;
                $ep = $energyPotential[$day] ?? 0;

                // kalau ec null atau ep <=0 => null biar ga ada titik palsu
                if ($ec === null || $ep <= 0) {
                    $data[] = null;
                } else {
                    $data[] = round(($ec / $ep) * 100, 2);
                }
            }

            $title = 'Performance Ratio';
            return $this->response->setJSON([
                'title' => $title,
                'chart_type' => 'line',
                'type' => 'line',
                'labels' => $labels,
                'times' => $times,
                'unit_label' => 'Rate',
                'datasets' => [[
                    'label' => $title,
                    'data'  => $data,
                    'color' => '#90E0EF',
                ]]
            ]);
        }
    }
    public function potentialsMonth($url, $month)
    {
        $irradiance = $this->energy->cuacaMonthoverview($url, $month)->getResultArray();
        $total_perjam = getEnergy($irradiance);
        // var_dump($irradiance); die;
        return $total_perjam;
    }


    // Power Meter
    public function detail_power_meter($url_akses = null, $id_device = null, $action = null)
    {
        $data['title'] = 'CORE';
        $data['side_title'] = $url_akses;
        $data['subtitle'] = 'System Analysis';
        $data['url_akses'] = $url_akses;
        $decrypt_id_device = decrypt_url($id_device);
        $get_device = $this->dbsmart->table('tb_devices')
            ->where('id_device', $decrypt_id_device)->get()->getRowArray();
        $sn = $get_device['sn'] ?? Null;
        $data['sn'] = $sn;
        $data['get_device'] = $get_device;
        $data['breadcrumb_child'] = 'Power Meter ' . $get_device['asset_id'];

        if ($action == '2') {
            $data['no'] = 2;
            $start = $this->request->getGet('start_year');
            $end   = $this->request->getGet('end_year');
            $data['filter'] = [
                'start_date' => $start,
                'end_date'   => $end
            ];
            $data['data_alarm'] = $this->energy->getAlarmAssetData($url_akses, $sn, $start, $end)->getResultArray();
        } elseif ($action == '3') {
            $data['no'] = 3;
        } else {
            $data['no'] = 1;
            $data['get_power_meter'] = $this->dbload
                ->table('tb_power_meter_data')
                ->where('sn', $sn)
                ->orderBy('id_data_power_meter', 'DESC')
                ->limit(1)
                ->get()
                ->getRowArray();
            function timezoneByUrlAkses($url_akses)
            {
                $map = [
                    'EgAczJ'         => 'Asia/Jakarta',   // Cilegon, Banten - WIB
                    'b7ZRTA'         => 'Asia/Jakarta',   // Cikande, Banten - WIB
                    'plnHambapraing' => 'Asia/Makassar',  // Sumba, NTT - WITA
                    'plnWairbleler'  => 'Asia/Makassar',  // Maumere, NTT - WITA
                    'plnWewaria'     => 'Asia/Makassar',  // Ende, NTT - WITA
                    'RLbTfs'         => 'Asia/Makassar',  // Morowali, Sulteng - WITA
                    'kja'            => 'Asia/Makassar',  // Paser, Kaltim - WITA
                    'sPSKJ2'         => 'Asia/Makassar',  // Paser, Kaltim - WITA
                ];

                return $map[$url_akses] ?? 'Asia/Jakarta';
            }

            $timezone = timezoneByUrlAkses($url_akses);
            $todaySite = (new DateTime('now', new DateTimeZone($timezone)))->format('Y-m-d');
            $status = $this->dbload
                ->table('tb_power_meter_data')
                ->where('sn', $sn)
                ->where('date(created_at)', $todaySite)
                ->orderBy('id_data_power_meter', 'DESC')
                ->limit(1)
                ->get()
                ->getRowArray();
            $isOnline = !empty($status) && isDeviceOnlineByLastUpdate($status['created_at'], $timezone, 15);
            $data['status'] = $isOnline;
        }
        return view('site/system_analysis/asset_tracking/v_detail_power_meter', $data);
    }
    public function chartAssetConditionPowerMeter()
    {
        $payload = $this->request->getJSON(true);

        $metric = $payload['metric'] ?? 'Daily';
        $period = $payload['period'] ?? 'daily';
        $date   = $payload['date'] ?? null;
        $month  = $payload['month'] ?? null;
        $sn  = $payload['sn'] ?? null;
        $url_akses  = $payload['url_akses'] ?? null;

        switch ($metric) {

            case 'Load':
                return $this->loadPowerMeter($period, $date, $month, $url_akses);
            case 'Active Power':
                return $this->activePowerPowerMeter($period, $date, $month, $sn);
            case 'Voltage':
                return $this->voltagePowerMeter($period, $date, $month, $sn);
            case 'Current':
                return $this->currentPowerMeter($period, $date, $month, $sn);

            default:
                return $this->response->setJSON([]);
        }
    }

    public function exportPowerMeter()
    {
        $metric = $this->request->getGet('metric');
        $start  = $this->request->getGet('start_date');
        $end    = $this->request->getGet('end_date');
        $sn     = $this->request->getGet('sn');
        $url_akses     = $this->request->getGet('url_akses');
        $data['project'] = $this->ProjectModel->getProjectByUrl($url_akses);
        $data['start'] = $start;
        $data['end'] = $end;
        $data['metric'] = $metric;
        $startDateTime = $start . ' 00:00:00';
        $endDateTime   = date('Y-m-d H:i:s', strtotime($end . ' +1 day'));
        switch ($metric) {
            case 'Load':
                $graph = $this->dbload->query(
                    "SELECT power,created_at FROM tb_load_customer
                                WHERE url_akses = ?
                                AND created_at >= ?
                                AND created_at <= ?
                                ORDER BY created_at ASC",
                    [$url_akses, $startDateTime, $endDateTime]
                )->getResultArray();
                $filename = "{$sn}_Load_{$start}-{$end}.xls";
                break;
            case 'Active Power':
                $graph = $this->dbload->query(
                    "SELECT active_power,created_at FROM tb_power_meter_data
                                WHERE sn = ?
                                AND created_at >= ?
                                AND created_at < ?
                                ORDER BY created_at ASC",
                    [$sn, $startDateTime, $endDateTime]
                )->getResultArray();
                $filename = "{$sn}_Active_Power_{$start}-{$end}.xls";
                break;
            case 'Voltage':
                $graph = $this->dbload->query(
                    "SELECT phasa_a_voltage,phasa_b_voltage,phasa_c_voltage,created_at FROM tb_power_meter_data
                                WHERE sn = ?
                                AND created_at >= ?
                                AND created_at < ?
                                ORDER BY created_at ASC",
                    [$sn, $startDateTime, $endDateTime]
                )->getResultArray();
                $filename = "{$sn}_Voltage_{$start}-{$end}.xls";
                break;
            case 'Current':
                $graph = $this->dbload->query(
                    "SELECT grid_phasa_a_current,grid_phasa_b_current,grid_phasa_c_current,created_at FROM tb_power_meter_data
                                WHERE sn = ?
                                AND created_at >= ?
                                AND created_at < ?
                                ORDER BY created_at ASC",
                    [$sn, $startDateTime, $endDateTime]
                )->getResultArray();
                $filename = "{$sn}_Current_{$start}-{$end}.xls";
                break;
            default:
                return redirect()->back();
        }
        $data['graph'] = $graph;
        return $this->response
            ->setHeader('Content-Type', 'application/vnd-ms-excel')
            ->setHeader('Content-Disposition', "attachment; filename=$filename")
            ->setBody(
                view('site/system_analysis/asset_tracking/detail_power_meter/export/v_export_power_meter', [
                    'data' => $data
                ])
            );
    }

    private function loadPowerMeter($period, $date, $month, $url_akses)
    {
        if ($period === 'daily') {

            $labels = [];
            $times  = [];
            $data   = [];

            $startTime = strtotime('00:00');
            $endTime   = strtotime('23:55');
            $totalSlot = (($endTime - $startTime) / 300) + 1;

            // tentukan kolom power

            // ambil data DB
            $result = $this->energy
                ->reportPowerMeter($date, 'Load', null, $url_akses, null)
                ->getResultArray();

            // map per jam
            $dbMap = [];
            foreach ($result as $row) {
                $dbMap[$row['jam']] = (float) $row['power'];
            }

            // loop slot 5 menit
            for ($i = 0; $i < $totalSlot; $i++) {

                $currentTimestamp = $startTime + ($i * 300);
                $currentTime      = date('H:i', $currentTimestamp);

                $labels[] = ($i % 6 === 0) ? $currentTime : '';
                $times[]  = $currentTime;

                $data[] = $dbMap[$currentTime] ?? null;
            }

            return $this->response->setJSON([
                'title'      => 'Load',
                'chart_type' => 'bar',
                'type'       => 'bar',
                'unit_label' => 'kW',
                'labels'     => $labels,
                'times'      => $times,
                'datasets'   => [[
                    'label' => 'Load',
                    'data'  => $data,
                    'color' => '#FDB813'
                ]]
            ]);
        } elseif ($period === 'monthly') {

            $labels = [];
            $data   = [];
            $times   = [];

            $totalDay = date('t', strtotime($month . '-01'));
            $today    = date('Y-m-d');

            // ambil data 1 bulan
            $result = $this->energy
                ->reportPowerMeterMonth($month, 'Load', null, $url_akses, null)
                ->getResultArray();

            // group per tanggal
            $tmp = [];
            foreach ($result as $row) {

                $tgl   = date('Y-m-d', strtotime($row['created_at']));
                $value = (float) $row['power'];

                if ($value > 0) {
                    $tmp[$tgl][] = $value;
                }
            }

            // hitung average per hari
            $avgMap = [];
            foreach ($tmp as $tgl => $values) {
                $avgMap[$tgl] = array_sum($values) / count($values);
            }

            // isi chart
            for ($day = 1; $day <= $totalDay; $day++) {

                $tgl = sprintf('%s-%02d', $month, $day);

                $labels[] = (string) $day;
                $times[] =  $tgl;

                $data[] = ($tgl <= $today)
                    ? round($avgMap[$tgl] ?? 0, 2)
                    : null;
            }

            return $this->response->setJSON([
                'title'      => 'Load',
                'chart_type' => 'bar',
                'type'       => 'bar',
                'unit_label' => 'kW',
                'labels'     => $labels,
                'times'     => $times,
                'datasets'   => [[
                    'label' => 'Load',
                    'data'  => $data,
                    'color' => '#FDB813'
                ]]
            ]);
        }
    }
    private function activePowerPowerMeter($period, $date, $month, $sn)
    {
        if ($period === 'daily') {

            $labels = [];
            $times  = [];
            $data   = [];

            $startTime = strtotime('00:00');
            $endTime   = strtotime('23:55');
            $totalSlot = (($endTime - $startTime) / 300) + 1;

            // tentukan kolom power

            // ambil data DB
            $result = $this->energy
                ->reportPowerMeter($date, 'Active Power', $sn, null, null)
                ->getResultArray();

            // map per jam
            $dbMap = [];
            foreach ($result as $row) {
                $dbMap[$row['jam']] = (float) $row['active_power'];
            }

            // loop slot 5 menit
            for ($i = 0; $i < $totalSlot; $i++) {

                $currentTimestamp = $startTime + ($i * 300);
                $currentTime      = date('H:i', $currentTimestamp);

                $labels[] = ($i % 6 === 0) ? $currentTime : '';
                $times[]  = $currentTime;

                $data[] = $dbMap[$currentTime] ?? null;
            }

            return $this->response->setJSON([
                'title'      => 'Active Power',
                'chart_type' => 'bar',
                'type'       => 'bar',
                'labels'     => $labels,
                'unit_label' => 'kW',
                'times'      => $times,
                'datasets'   => [[
                    'label' => 'Active Power',
                    'data'  => $data,
                    'color' => '#FDB813'
                ]]
            ]);
        } elseif ($period === 'monthly') {

            $labels = [];
            $data   = [];
            $times  = [];

            $totalDay = date('t', strtotime($month . '-01'));
            $today    = date('Y-m-d');

            // ambil data 1 bulan
            $result = $this->energy
                ->reportPowerMeterMonth($month, 'Active Power', $sn, null, null)
                ->getResultArray();

            // group per tanggal
            $tmp = [];
            foreach ($result as $row) {

                $tgl   = date('Y-m-d', strtotime($row['created_at']));
                $value = (float) $row['active_power'];

                if ($value > 0) {
                    $tmp[$tgl][] = $value;
                }
            }

            // hitung average per hari
            $avgMap = [];
            foreach ($tmp as $tgl => $values) {
                $avgMap[$tgl] = array_sum($values) / count($values);
            }

            // isi chart
            for ($day = 1; $day <= $totalDay; $day++) {

                $tgl = sprintf('%s-%02d', $month, $day);

                $labels[] = (string) $day;
                $times[] = $tgl;

                $data[] = ($tgl <= $today)
                    ? round($avgMap[$tgl] ?? 0, 2)
                    : null;
            }

            return $this->response->setJSON([
                'title'      => 'Active Power',
                'chart_type' => 'bar',
                'type'       => 'bar',
                'labels'     => $labels,
                'times'     => $times,
                'unit_label' => 'kW',
                'datasets'   => [[
                    'label' => 'Active Power',
                    'data'  => $data,
                    'color' => '#FDB813'
                ]]
            ]);
        }
    }
    private function voltagePowerMeter($period, $date, $month, $sn)
    {
        if ($period === 'daily') {

            $labels = [];
            $times  = [];

            $dataR = [];
            $dataS = [];
            $dataT = [];

            $startTime = strtotime('05:00');
            $endTime   = strtotime('18:30');
            $totalSlot = (($endTime - $startTime) / 300) + 1;

            // ambil data DB
            $result = $this->energy
                ->reportPowerMeter($date, 'Voltage', $sn)
                ->getResultArray();

            // map per jam
            $map = [];
            foreach ($result as $row) {
                $map[$row['jam']] = [
                    'r' => (float) $row['phasa_a_voltage'],
                    's' => (float) $row['phasa_b_voltage'],
                    't' => (float) $row['phasa_c_voltage'],
                ];
            }

            // loop slot 5 menit
            for ($i = 0; $i < $totalSlot; $i++) {

                $currentTimestamp = $startTime + ($i * 300);
                $currentTime      = date('H:i', $currentTimestamp);

                $labels[] = ($i % 6 === 0) ? $currentTime : '';
                $times[]  = $currentTime;

                $dataR[] = $map[$currentTime]['r'] ?? null;
                $dataS[] = $map[$currentTime]['s'] ?? null;
                $dataT[] = $map[$currentTime]['t'] ?? null;
            }

            return $this->response->setJSON([
                'title'      => 'Voltage',
                'chart_type' => 'line',
                'type'       => 'line',
                'stacked'    => false,
                'labels'     => $labels,
                'times'      => $times,
                'unit_label' => 'V',
                'datasets'   => [
                    [
                        'label' => 'Voltage A',
                        'data'  => $dataR,
                        'color' => '#FF7700',
                        'stack' => 'voltage'
                    ],
                    [
                        'label' => 'Voltage B',
                        'data'  => $dataS,
                        'color' => '#FB996A',
                        'stack' => 'voltage'
                    ],
                    [
                        'label' => 'Voltage C',
                        'data'  => $dataT,
                        'color' => '#953304',
                        'stack' => 'voltage'
                    ],
                ]
            ]);
        } elseif ($period === 'monthly') {

            $labels = [];
            $times = [];

            $dataR = [];
            $dataS = [];
            $dataT = [];

            $totalDay = jumlah_hari($month);
            $today    = date('Y-m-d');

            // ambil data sebulan
            $result = $this->energy
                ->reportPowerMeterMonth($month, 'Voltage', $sn)
                ->getResultArray();

            /**
             * Struktur:
             * tmpMap['2025-01-03']['r'][] = value
             */
            $tmpMap = [];

            foreach ($result as $row) {

                $tgl = $row['tgl'];

                if ($row['phasa_a_voltage'] > 0) {
                    $tmpMap[$tgl]['r'][] = (float) $row['phasa_a_voltage'];
                }
                if ($row['phasa_b_voltage'] > 0) {
                    $tmpMap[$tgl]['s'][] = (float) $row['phasa_b_voltage'];
                }
                if ($row['phasa_c_voltage'] > 0) {
                    $tmpMap[$tgl]['t'][] = (float) $row['phasa_c_voltage'];
                }
            }

            // hitung average per hari
            $avgMap = [];

            foreach ($tmpMap as $tgl => $phase) {

                $avgMap[$tgl] = [
                    'r' => isset($phase['r']) ? array_sum($phase['r']) / count($phase['r']) : 0,
                    's' => isset($phase['s']) ? array_sum($phase['s']) / count($phase['s']) : 0,
                    't' => isset($phase['t']) ? array_sum($phase['t']) / count($phase['t']) : 0,
                ];
            }

            // loop hari 1 - N
            for ($day = 1; $day <= $totalDay; $day++) {

                $tgl = sprintf('%s-%02d', $month, $day);
                $labels[] = (string) $day;
                $times[] =  $tgl;

                if ($tgl <= $today) {
                    $dataR[] = $avgMap[$tgl]['r'] ?? null;
                    $dataS[] = $avgMap[$tgl]['s'] ?? null;
                    $dataT[] = $avgMap[$tgl]['t'] ?? null;
                } else {
                    $dataR[] = null;
                    $dataS[] = null;
                    $dataT[] = null;
                }
            }

            return $this->response->setJSON([
                'title'      => 'Voltage',
                'chart_type' => 'line',
                'type'       => 'line',
                'stacked'    => false,
                'unit_label' => 'V',
                'labels'     => $labels,
                'times'     => $times,
                'datasets'   => [
                    [
                        'label' => 'Voltage A',
                        'data'  => $dataR,
                        'color' => '#FF7700',
                        'stack' => 'voltage'
                    ],
                    [
                        'label' => 'Voltage B',
                        'data'  => $dataS,
                        'color' => '#FB996A',
                        'stack' => 'voltage'
                    ],
                    [
                        'label' => 'Voltage C',
                        'data'  => $dataT,
                        'color' => '#953304',
                        'stack' => 'voltage'
                    ],
                ]
            ]);
        }
    }
    private function currentPowerMeter($period, $date, $month, $sn)
    {
        if ($period === 'daily') {

            $labels = [];
            $times  = [];

            $dataR = [];
            $dataS = [];
            $dataT = [];

            $startTime = strtotime('05:00');
            $endTime   = strtotime('18:30');
            $totalSlot = (($endTime - $startTime) / 300) + 1;

            // ambil data DB
            $result = $this->energy
                ->reportPowerMeter($date, 'Current', $sn)
                ->getResultArray();

            // map per jam
            $map = [];
            foreach ($result as $row) {
                $map[$row['jam']] = [
                    'r' => (float) $row['grid_phasa_a_current'],
                    's' => (float) $row['grid_phasa_b_current'],
                    't' => (float) $row['grid_phasa_c_current'],
                ];
            }

            // loop slot 5 menit
            for ($i = 0; $i < $totalSlot; $i++) {

                $currentTimestamp = $startTime + ($i * 300);
                $currentTime      = date('H:i', $currentTimestamp);

                $labels[] = ($i % 6 === 0) ? $currentTime : '';
                $times[]  = $currentTime;

                $dataR[] = $map[$currentTime]['r'] ?? null;
                $dataS[] = $map[$currentTime]['s'] ?? null;
                $dataT[] = $map[$currentTime]['t'] ?? null;
            }

            return $this->response->setJSON([
                'title'      => 'Current',
                'chart_type' => 'line',
                'type'       => 'line',
                'stacked'    => false,
                'labels'     => $labels,
                'unit_label' => 'A',
                'times'      => $times,
                'datasets'   => [
                    [
                        'label' => 'Current A',
                        'data'  => $dataR,
                        'color' => '#016550',
                        'stack' => 'current'
                    ],
                    [
                        'label' => 'Current B',
                        'data'  => $dataS,
                        'color' => '#02B18C',
                        'stack' => 'current'
                    ],
                    [
                        'label' => 'Current C',
                        'data'  => $dataT,
                        'color' => '#9AFEE9',
                        'stack' => 'current'
                    ],
                ]
            ]);
        } elseif ($period === 'monthly') {

            $labels = [];
            $times = [];

            $dataR = [];
            $dataS = [];
            $dataT = [];

            $totalDay = jumlah_hari($month);
            $today    = date('Y-m-d');

            // ambil data sebulan
            $result = $this->energy
                ->reportPowerMeterMonth($month, 'Current', $sn)
                ->getResultArray();

            /**
             * Struktur:
             * tmpMap['2025-01-03']['r'][] = value
             */
            $tmpMap = [];

            foreach ($result as $row) {

                $tgl = $row['tgl'];

                if ($row['grid_phasa_a_current'] > 0) {
                    $tmpMap[$tgl]['r'][] = (float) $row['grid_phasa_a_current'];
                }
                if ($row['grid_phasa_b_current'] > 0) {
                    $tmpMap[$tgl]['s'][] = (float) $row['grid_phasa_b_current'];
                }
                if ($row['grid_phasa_c_current'] > 0) {
                    $tmpMap[$tgl]['t'][] = (float) $row['grid_phasa_c_current'];
                }
            }

            // hitung average per hari
            $avgMap = [];

            foreach ($tmpMap as $tgl => $phase) {

                $avgMap[$tgl] = [
                    'r' => isset($phase['r']) ? array_sum($phase['r']) / count($phase['r']) : 0,
                    's' => isset($phase['s']) ? array_sum($phase['s']) / count($phase['s']) : 0,
                    't' => isset($phase['t']) ? array_sum($phase['t']) / count($phase['t']) : 0,
                ];
            }

            // loop hari 1 - N
            for ($day = 1; $day <= $totalDay; $day++) {

                $tgl = sprintf('%s-%02d', $month, $day);
                $labels[] = (string) $day;
                $times[] =  $tgl;

                if ($tgl <= $today) {
                    $dataR[] = $avgMap[$tgl]['r'] ?? 0;
                    $dataS[] = $avgMap[$tgl]['s'] ?? 0;
                    $dataT[] = $avgMap[$tgl]['t'] ?? 0;
                } else {
                    $dataR[] = null;
                    $dataS[] = null;
                    $dataT[] = null;
                }
            }

            return $this->response->setJSON([
                'title'      => 'Current',
                'chart_type' => 'bar',
                'type'       => 'bar',
                'stacked'    => true,
                'unit_label' => 'A',
                'labels'     => $labels,
                'times'     => $times,
                'datasets'   => [
                    [
                        'label' => 'Current A',
                        'data'  => $dataR,
                        'color' => '#016550',
                        'stack' => 'current'
                    ],
                    [
                        'label' => 'Current B',
                        'data'  => $dataS,
                        'color' => '#02B18C',
                        'stack' => 'current'
                    ],
                    [
                        'label' => 'Current C',
                        'data'  => $dataT,
                        'color' => '#9AFEE9',
                        'stack' => 'current'
                    ],
                ]
            ]);
        }
    }
    // Energy Meter
    public function detail_energy_meter($url_akses = null, $id_device = null, $action = null)
    {
        $data['title'] = 'CORE';
        $data['side_title'] = $url_akses;
        $data['subtitle'] = 'System Analysis';
        $data['url_akses'] = $url_akses;
        $decrypt_id_device = decrypt_url($id_device);
        $deviceQuery = $this->dbsmart->table('tb_devices')
            ->where('id_device', $decrypt_id_device);

        if ($url_akses === '3huKI9') {
            $deviceQuery->where('kode_project', '3huKI9');
        }

        $get_device = $deviceQuery->get()->getRowArray();
        if (!$get_device) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Energy meter tidak ditemukan');
        }

        if ($url_akses === '3huKI9' && !in_array((int) $get_device['id_cluster'], [14, 15], true)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Cluster energy meter Volex tidak valid');
        }

        $sn = $get_device['sn'];
        $data['sn'] = $sn;
        $data['get_device'] = $get_device;
        $data['breadcrumb_child'] = 'Energy Meter ' . $get_device['asset_id'];



        if ($action == '2') {
            $data['no'] = 2;
            $start = $this->request->getGet('start_year');
            $end   = $this->request->getGet('end_year');
            $data['filter'] = [
                'start_date' => $start,
                'end_date'   => $end
            ];
            $data['data_alarm'] = $this->energy->getAlarmAssetData($url_akses, $sn, $start, $end)->getResultArray();
        } elseif ($action == '3') {
            $data['no'] = 3;
        } else {
            $data['no'] = 1;
            $data['get_energy_meter'] = $this->dbmeter
                ->table('tbl_monitoring_kwh')
                ->where('kode_project', $url_akses)
                ->where($url_akses === '3huKI9' ? ['id_cluster' => $get_device['id_cluster']] : [])
                ->orderBy('id_monitoring', 'DESC')
                ->limit(1)
                ->get()
                ->getRowArray();
            function timezoneByUrlAkses($url_akses)
            {
                $map = [
                    'EgAczJ'         => 'Asia/Jakarta',   // Cilegon, Banten - WIB
                    'b7ZRTA'         => 'Asia/Jakarta',   // Cikande, Banten - WIB
                    'plnHambapraing' => 'Asia/Makassar',  // Sumba, NTT - WITA
                    'plnWairbleler'  => 'Asia/Makassar',  // Maumere, NTT - WITA
                    'plnWewaria'     => 'Asia/Makassar',  // Ende, NTT - WITA
                    'RLbTfs'         => 'Asia/Makassar',  // Morowali, Sulteng - WITA
                    'kja'            => 'Asia/Makassar',  // Paser, Kaltim - WITA
                    'sPSKJ2'         => 'Asia/Makassar',  // Paser, Kaltim - WITA
                ];

                return $map[$url_akses] ?? 'Asia/Jakarta';
            }

            $timezone = timezoneByUrlAkses($url_akses);
            $todaySite = (new DateTime('now', new DateTimeZone($timezone)))->format('Y-m-d');
            $status = $this->dbmeter
                ->table('tbl_monitoring_kwh')
                ->where('kode_project', $url_akses)
                ->where($url_akses === '3huKI9' ? ['id_cluster' => $get_device['id_cluster']] : [])
                ->where('date', $todaySite)
                ->orderBy('id_monitoring', 'DESC')
                ->limit(1)
                ->get()
                ->getRowArray();
            $isOnline = !empty($status) && isDeviceOnlineByLastUpdate($status['created'], $timezone, 15);
            $data['status'] = $isOnline;
        }
        return view('site/system_analysis/asset_tracking/v_detail_energy_meter', $data);
    }


    public function chartAssetConditionEnergyMeter()
    {
        $payload = $this->request->getJSON(true);

        $metric = $payload['metric'] ?? 'Active Power';
        $period = $payload['period'] ?? 'daily';
        $date   = $payload['date'] ?? null;
        $month  = $payload['month'] ?? null;
        $url_akses  = $payload['url_akses'] ?? null;

        if ($url_akses === '3huKI9') {
            $device = $this->dbsmart->table('tb_devices')
                ->select('id_cluster')
                ->where('id_device', $payload['id_device'] ?? null)
                ->where('kode_project', '3huKI9')
                ->get()
                ->getRowArray();

            if (!$device || !in_array((int) $device['id_cluster'], [14, 15], true)) {
                return $this->response->setStatusCode(400)
                    ->setJSON(['error' => 'Energy meter Volex tidak valid']);
            }

            $this->energy = $this->energy->forVolexCluster((int) $device['id_cluster']);
        }

        switch ($metric) {

            case 'Active Power':
                return $this->activePowerEnergyMeter($period, $date, $month, $url_akses);
            case 'Voltage':
                return $this->voltageEnergyMeter($period, $date, $month, $url_akses);
            case 'Current':
                return $this->currentEnergyMeter($period, $date, $month, $url_akses);
            case 'Export':
                return $this->exportChartEnergyMeter($period, $date, $month, $url_akses);
            case 'Import':
                return $this->importChartEnergyMeter($period, $date, $month, $url_akses);

            default:
                return $this->response->setJSON([]);
        }
    }
    public function exportEnergyMeter()
    {
        $metric = $this->request->getGet('metric');
        $start  = $this->request->getGet('start_date');
        $end    = $this->request->getGet('end_date');
        $sn     = $this->request->getGet('sn');
        $url_akses     = $this->request->getGet('url_akses');
        $data['project'] = $this->ProjectModel->getProjectByUrl($url_akses);
        $data['start'] = $start;
        $data['end'] = $end;
        $data['metric'] = $metric;
        $startDateTime = $start . ' 00:00:00';
        $endDateTime   = date('Y-m-d H:i:s', strtotime($end . ' +1 day'));

        switch ($metric) {
            case 'Active Power':
                $graph = $this->dbmeter->query(
                    "SELECT daya_aktif,created FROM tbl_monitoring_kwh
                                WHERE kode_project = ?
                                AND created >= ?
                                AND created < ?
                                ORDER BY created ASC",
                    [$url_akses, $startDateTime, $endDateTime]
                )->getResultArray();
                $filename = "{$sn}_Active_Power_{$start}-{$end}.xls";
                break;
            case 'Voltage':
                $graph = $this->dbmeter->query(
                    "SELECT tegangan_r,tegangan_s,tegangan_t,created FROM tbl_monitoring_kwh
                                WHERE kode_project = ?
                                AND created >= ?
                                AND created < ?
                                ORDER BY created ASC",
                    [$url_akses, $startDateTime, $endDateTime]
                )->getResultArray();
                $filename = "{$sn}_Voltage_{$start}-{$end}.xls";
                break;
            case 'Current':
                $graph = $this->dbmeter->query(
                    "SELECT arus_r,arus_s,arus_t,created FROM tbl_monitoring_kwh
                                WHERE kode_project = ?
                                AND created >= ?
                                AND created < ?
                                ORDER BY created ASC",
                    [$url_akses, $startDateTime, $endDateTime]
                )->getResultArray();
                $filename = "{$sn}_Current_{$start}-{$end}.xls";
                break;
            case 'Export':
                $graph = $this->dbmeter->query(
                    "SELECT kwh_export,created FROM tbl_monitoring_kwh
                                WHERE kode_project = ?
                                AND created >= ?
                                AND created < ?
                                ORDER BY created ASC",
                    [$url_akses, $startDateTime, $endDateTime]
                )->getResultArray();
                $filename = "{$sn}_Export_{$start}-{$end}.xls";
                break;
            case 'Import':
                $graph = $this->dbmeter->query(
                    "SELECT kwh_import,created FROM tbl_monitoring_kwh
                                WHERE kode_project = ?
                                AND created >= ?
                                AND created < ?
                                ORDER BY created ASC",
                    [$url_akses, $startDateTime, $endDateTime]
                )->getResultArray();
                $filename = "{$sn}_Import_{$start}-{$end}.xls";
                break;
            default:
                return redirect()->back();
        }
        $data['graph'] = $graph;
        return $this->response
            ->setHeader('Content-Type', 'application/vnd-ms-excel')
            ->setHeader('Content-Disposition', "attachment; filename=$filename")
            ->setBody(
                view('site/system_analysis/asset_tracking/detail_energy_meter/export/v_export_energy_meter', [
                    'data' => $data
                ])
            );
    }


    private function activePowerEnergyMeter($period, $date, $month, $url)
    {
        if ($period === 'daily') {

            $labels = [];
            $data   = [];
            $times  = [];


            $startTime = strtotime('05:00');
            $endTime   = strtotime('18:30');
            $nowTime   = strtotime(date('H:i'));

            // total slot 5 menit
            $totalSlot = (($endTime - $startTime) / 300) + 1;

            // =========================
            // AMBIL DATA DB (ENERGY METER)
            // =========================
            $result = $this->energy
                ->reportEnergiMeter($date, 'Active Power', $url)
                ->getResultArray();

            // =========================
            // MAP DATA PER JAM
            // =========================
            $dbMap = [];
            foreach ($result as $row) {
                $dbMap[$row['jam']] = (float) $row['daya_aktif'] / 1000;
            }

            // =========================
            // LOOP SLOT 5 MENIT
            // =========================
            for ($i = 0; $i < $totalSlot; $i++) {

                $currentTimestamp = $startTime + ($i * 300);
                $currentTime      = date('H:i', $currentTimestamp);

                // label tiap 30 menit
                $labels[] = ($i % 6 === 0) ? $currentTime : '';

                $value = $dbMap[$currentTime] ?? 0;
                $data[] = max(0, $value);
                $times[] = $currentTime;
            }

            return $this->response->setJSON([
                'title'      => 'Active Power',
                'chart_type' => 'bar',
                'type'       => 'bar',
                'labels'     => $labels,
                'times'      => $times,
                'unit_label' => 'kW',
                'datasets'   => [[
                    'label' => 'Active Power',
                    'data'  => $data,
                    'color' => '#FDB813'
                ]]
            ]);
        } elseif ($period === 'monthly') {

            $labels = [];
            $data   = [];
            $times  = [];


            $totalDay = jumlah_hari($month);
            $today    = date('Y-m-d');

            // =========================
            // AMBIL DATA DB (SEBULAN)
            // =========================
            $result = $this->energy
                ->reportEnergiMeterMonth($month, 'Active Power', $url)
                ->getResultArray();

            // =========================
            // MAP DATA PER TANGGAL
            // =========================
            $tmpMap = [];

            foreach ($result as $row) {
                $tgl   = $row['tgl'];
                $value = (float) $row['daya_aktif'];

                if ($value <= 0) continue;

                $tmpMap[$tgl][] = $value;
            }

            // =========================
            // HITUNG AVERAGE PER HARI
            // =========================
            $avgMap = [];
            foreach ($tmpMap as $tgl => $values) {
                $avgMap[$tgl] = (array_sum($values) / count($values)) / 1000;
            }

            // =========================
            // LOOP HARI 1 - N
            // =========================
            for ($day = 1; $day <= $totalDay; $day++) {

                $tgl = sprintf('%s-%02d', $month, $day);
                $labels[] = (string) $day;
                $times[] =  $tgl;

                if ($tgl <= $today) {
                    $data[] = $avgMap[$tgl] ?? 0;
                } else {
                    $data[] = null;
                }
            }

            return $this->response->setJSON([
                'title'      => 'Active Power',
                'chart_type' => 'bar',
                'type'       => 'bar',
                'labels'     => $labels,
                'times'     => $times,
                'unit_label' => 'kW',
                'datasets'   => [[
                    'label' => 'Active Power',
                    'data'  => $data,
                    'color' => '#FDB813'
                ]]
            ]);
        }
    }

    private function voltageEnergyMeter($period, $date, $month, $url)
    {
        if ($period === 'daily') {

            $labels = [];
            $times  = [];

            $dataR = [];
            $dataS = [];
            $dataT = [];

            $startTime = strtotime('05:00');
            $endTime   = strtotime('18:30');
            $totalSlot = (($endTime - $startTime) / 300) + 1;

            // ambil data DB
            $result = $this->energy
                ->reportEnergiMeter($date, 'Voltage', $url)
                ->getResultArray();

            // map per jam
            $map = [];
            foreach ($result as $row) {
                $map[$row['jam']] = [
                    'r' => (float) $row['tegangan_r'],
                    's' => (float) $row['tegangan_s'],
                    't' => (float) $row['tegangan_t'],
                ];
            }

            // loop slot 5 menit
            for ($i = 0; $i < $totalSlot; $i++) {

                $currentTimestamp = $startTime + ($i * 300);
                $currentTime      = date('H:i', $currentTimestamp);

                $labels[] = ($i % 6 === 0) ? $currentTime : '';
                $times[]  = $currentTime;

                $dataR[] = $map[$currentTime]['r'] ?? null;
                $dataS[] = $map[$currentTime]['s'] ?? null;
                $dataT[] = $map[$currentTime]['t'] ?? null;
            }

            return $this->response->setJSON([
                'title'      => 'Voltage',
                'chart_type' => 'line',
                'type'       => 'line',
                'stacked'    => false,
                'labels'     => $labels,
                'times'      => $times,
                'unit_label' => 'V',
                'datasets'   => [
                    [
                        'label' => 'Voltage A',
                        'data'  => $dataR,
                        'color' => '#FF7700',
                        'stack' => 'voltage'
                    ],
                    [
                        'label' => 'Voltage B',
                        'data'  => $dataS,
                        'color' => '#FB996A',
                        'stack' => 'voltage'
                    ],
                    [
                        'label' => 'Voltage C',
                        'data'  => $dataT,
                        'color' => '#953304',
                        'stack' => 'voltage'
                    ],
                ]
            ]);
        } elseif ($period === 'monthly') {

            $labels = [];
            $times = [];

            $dataR = [];
            $dataS = [];
            $dataT = [];

            $totalDay = jumlah_hari($month);
            $today    = date('Y-m-d');

            // ambil data sebulan
            $result = $this->energy
                ->reportEnergiMeterMonth($month, 'Voltage', $url)
                ->getResultArray();

            /**
             * Struktur:
             * tmpMap['2025-01-03']['r'][] = value
             */
            $tmpMap = [];

            foreach ($result as $row) {

                $tgl = $row['tgl'];

                if ($row['tegangan_r'] > 0) {
                    $tmpMap[$tgl]['r'][] = (float) $row['tegangan_r'];
                }
                if ($row['tegangan_s'] > 0) {
                    $tmpMap[$tgl]['s'][] = (float) $row['tegangan_s'];
                }
                if ($row['tegangan_t'] > 0) {
                    $tmpMap[$tgl]['t'][] = (float) $row['tegangan_t'];
                }
            }

            // hitung average per hari
            $avgMap = [];

            foreach ($tmpMap as $tgl => $phase) {

                $avgMap[$tgl] = [
                    'r' => isset($phase['r']) ? array_sum($phase['r']) / count($phase['r']) : null,
                    's' => isset($phase['s']) ? array_sum($phase['s']) / count($phase['s']) : null,
                    't' => isset($phase['t']) ? array_sum($phase['t']) / count($phase['t']) : null,
                ];
            }

            // loop hari 1 - N
            for ($day = 1; $day <= $totalDay; $day++) {

                $tgl = sprintf('%s-%02d', $month, $day);
                $labels[] = (string) $day;

                if ($tgl <= $today) {
                    $dataR[] = $avgMap[$tgl]['r'] ?? null;
                    $dataS[] = $avgMap[$tgl]['s'] ?? null;
                    $dataT[] = $avgMap[$tgl]['t'] ?? null;
                } else {
                    $dataR[] = null;
                    $dataS[] = null;
                    $dataT[] = null;
                }
            }

            return $this->response->setJSON([
                'title'      => 'Voltage',
                'chart_type' => 'line',
                'type'       => 'line',
                'stacked'    => false,
                'labels'     => $labels,
                'times'     => $times,
                'unit_label' => 'V',
                'datasets'   => [
                    [
                        'label' => 'Voltage A',
                        'data'  => $dataR,
                        'color' => '#FF7700',
                        'stack' => 'voltage'
                    ],
                    [
                        'label' => 'Voltage B',
                        'data'  => $dataS,
                        'color' => '#FB996A',
                        'stack' => 'voltage'
                    ],
                    [
                        'label' => 'Voltage C',
                        'data'  => $dataT,
                        'color' => '#953304',
                        'stack' => 'voltage'
                    ],
                ]
            ]);
        }
    }

    private function currentEnergyMeter($period, $date, $month, $url)
    {
        if ($period === 'daily') {

            $labels = [];
            $times  = [];

            $dataR = [];
            $dataS = [];
            $dataT = [];

            $startTime = strtotime('05:00');
            $endTime   = strtotime('18:30');
            $totalSlot = (($endTime - $startTime) / 300) + 1;

            // ambil data DB
            $result = $this->energy
                ->reportEnergiMeter($date, 'Current', $url)
                ->getResultArray();

            // map per jam
            $map = [];
            foreach ($result as $row) {
                $map[$row['jam']] = [
                    'r' => (float) $row['arus_r'],
                    's' => (float) $row['arus_s'],
                    't' => (float) $row['arus_t'],
                ];
            }

            // loop slot 5 menit
            for ($i = 0; $i < $totalSlot; $i++) {

                $currentTimestamp = $startTime + ($i * 300);
                $currentTime      = date('H:i', $currentTimestamp);

                $labels[] = ($i % 6 === 0) ? $currentTime : '';
                $times[]  = $currentTime;

                $dataR[] = $map[$currentTime]['r'] ?? null;
                $dataS[] = $map[$currentTime]['s'] ?? null;
                $dataT[] = $map[$currentTime]['t'] ?? null;
            }

            return $this->response->setJSON([
                'title'      => 'Current',
                'chart_type' => 'line',
                'type'       => 'line',
                'stacked'    => false,
                'labels'     => $labels,
                'times'      => $times,
                'unit_label' => 'A',
                'datasets'   => [
                    [
                        'label' => 'Current A',
                        'data'  => $dataR,
                        'color' => '#014C3C',
                        'stack' => 'current'
                    ],
                    [
                        'label' => 'Current B',
                        'data'  => $dataS,
                        'color' => '#02B18C',
                        'stack' => 'current'
                    ],
                    [
                        'label' => 'Current C',
                        'data'  => $dataT,
                        'color' => '#9AFEE9',
                        'stack' => 'current'
                    ],
                ]
            ]);
        } elseif ($period === 'monthly') {

            $labels = [];
            $times = [];

            $dataR = [];
            $dataS = [];
            $dataT = [];

            $totalDay = jumlah_hari($month);
            $today    = date('Y-m-d');

            // ambil data sebulan
            $result = $this->energy
                ->reportEnergiMeterMonth($month, 'Current', $url)
                ->getResultArray();

            /**
             * Struktur:
             * tmpMap['2025-01-03']['r'][] = value
             */
            $tmpMap = [];

            foreach ($result as $row) {

                $tgl = $row['tgl'];

                if ($row['arus_r'] > 0) {
                    $tmpMap[$tgl]['r'][] = (float) $row['arus_r'];
                }
                if ($row['arus_s'] > 0) {
                    $tmpMap[$tgl]['s'][] = (float) $row['arus_s'];
                }
                if ($row['arus_t'] > 0) {
                    $tmpMap[$tgl]['t'][] = (float) $row['arus_t'];
                }
            }

            // hitung average per hari
            $avgMap = [];

            foreach ($tmpMap as $tgl => $phase) {

                $avgMap[$tgl] = [
                    'r' => isset($phase['r']) ? array_sum($phase['r']) / count($phase['r']) : null,
                    's' => isset($phase['s']) ? array_sum($phase['s']) / count($phase['s']) : null,
                    't' => isset($phase['t']) ? array_sum($phase['t']) / count($phase['t']) : null,
                ];
            }

            // loop hari 1 - N
            for ($day = 1; $day <= $totalDay; $day++) {

                $tgl = sprintf('%s-%02d', $month, $day);
                $labels[] = (string) $day;
                $times[] =  $tgl;

                if ($tgl <= $today) {
                    $dataR[] = $avgMap[$tgl]['r'] ?? 0;
                    $dataS[] = $avgMap[$tgl]['s'] ?? 0;
                    $dataT[] = $avgMap[$tgl]['t'] ?? 0;
                } else {
                    $dataR[] = null;
                    $dataS[] = null;
                    $dataT[] = null;
                }
            }

            return $this->response->setJSON([
                'title'      => 'Current',
                'chart_type' => 'line',
                'type'       => 'line',
                'stacked'    => false,
                'labels'     => $labels,
                'times'     => $times,
                'unit_label' => 'A',
                'datasets'   => [
                    [
                        'label' => 'Current A',
                        'data'  => $dataR,
                        'color' => '#014C3C',
                        'stack' => 'current'
                    ],
                    [
                        'label' => 'Current B',
                        'data'  => $dataS,
                        'color' => '#02B18C',
                        'stack' => 'current'
                    ],
                    [
                        'label' => 'Current C',
                        'data'  => $dataT,
                        'color' => '#9AFEE9',
                        'stack' => 'current'
                    ],
                ]
            ]);
        }
    }

    private function exportChartEnergyMeter($period, $date, $month, $url)
    {
        if ($period === 'daily') {

            $labels = [];
            $data   = [];
            $times  = [];


            $startTime = strtotime('00:00');
            $endTime   = strtotime('23:55');
            $nowTime   = strtotime(date('H:i'));

            // total slot 5 menit
            $totalSlot = (($endTime - $startTime) / 300) + 1;

            // =========================
            // AMBIL DATA DB (ENERGY METER)
            // =========================
            $result = $this->energy
                ->reportEnergiMeter($date, 'Export', $url)
                ->getResultArray();

            // =========================
            // MAP DATA PER JAM
            // =========================
            $dbMap = [];
            foreach ($result as $row) {
                $dbMap[$row['jam']] = (float) $row['kwh_export'] / 1000;
            }

            // =========================
            // LOOP SLOT 5 MENIT
            // =========================
            for ($i = 0; $i < $totalSlot; $i++) {

                $currentTimestamp = $startTime + ($i * 300);
                $currentTime      = date('H:i', $currentTimestamp);

                // label tiap 30 menit
                $labels[] = ($currentTime === '00:00' || substr($currentTime, 3, 2) === '00' || $currentTime === '23:55') ? $currentTime : '';

                $value = $dbMap[$currentTime] ?? null;
                // $data[] = max(0, $value);
                $data[] = $value;
                $times[] = $currentTime;
            }

            return $this->response->setJSON([
                'title' => 'Export',
                'chart_type' => 'line',
                'use_y1' => false,
                'type' => 'line',
                'labels' => $labels,
                'times' => $times,
                'unit_label' => 'kWh',
                'datasets' => [[
                    'label' => 'Export',
                    'data'  => $data,
                    'color' => '#FACC15',
                    'color' => '#FACC15'
                ]]
            ]);
        } elseif ($period === 'monthly') {

            $labels = [];
            $data   = [];
            $times  = [];


            $totalDay = jumlah_hari($month);
            $today    = date('Y-m-d');

            // =========================
            // AMBIL DATA DB (SEBULAN)
            // =========================
            $result = $this->energy
                ->reportEnergiMeterMonth($month, 'Export', $url)
                ->getResultArray();

            // =========================
            // MAP DATA PER TANGGAL
            // =========================
            $tmpMap = [];

            foreach ($result as $row) {
                $tgl   = $row['tgl'];
                $value = (float) $row['kwh_export'];

                if ($value <= 0) continue;

                $tmpMap[$tgl][] = $value;
            }

            // =========================
            // HITUNG AVERAGE PER HARI
            // =========================
            $avgMap = [];
            foreach ($tmpMap as $tgl => $values) {
                $avgMap[$tgl] = (array_sum($values) / count($values)) / 1000;
            }

            // =========================
            // LOOP HARI 1 - N
            // =========================
            for ($day = 1; $day <= $totalDay; $day++) {

                $tgl = sprintf('%s-%02d', $month, $day);
                $labels[] = (string) $day;
                $times[] =  $tgl;

                if ($tgl <= $today) {
                    $data[] = $avgMap[$tgl] ?? null;
                } else {
                    $data[] = null;
                }
            }

            return $this->response->setJSON([
                'title' => 'Export',
                'chart_type' => 'line',
                'use_y1' => false,
                'type' => 'line',
                'labels' => $labels,
                'times' => $times,
                'unit_label' => 'kWh',
                'datasets' => [[
                    'label' => 'Export',
                    'data'  => $data,
                    'color' => '#FACC15',
                    'color' => '#FACC15'
                ]]
            ]);
        }
    }

    private function importChartEnergyMeter($period, $date, $month, $url)
    {
        if ($period === 'daily') {

            $labels = [];
            $data   = [];
            $times  = [];


            $startTime = strtotime('00:00');
            $endTime   = strtotime('23:55');
            $nowTime   = strtotime(date('H:i'));

            // total slot 5 menit
            $totalSlot = (($endTime - $startTime) / 300) + 1;

            // =========================
            // AMBIL DATA DB (ENERGY METER)
            // =========================
            $result = $this->energy
                ->reportEnergiMeter($date, 'Import', $url)
                ->getResultArray();

            // =========================
            // MAP DATA PER JAM
            // =========================
            $dbMap = [];
            foreach ($result as $row) {
                $dbMap[$row['jam']] = (float) $row['kwh_import'] / 1000;
            }

            // =========================
            // LOOP SLOT 5 MENIT
            // =========================
            for ($i = 0; $i < $totalSlot; $i++) {

                $currentTimestamp = $startTime + ($i * 300);
                $currentTime      = date('H:i', $currentTimestamp);

                // label tiap 30 menit
                $labels[] = ($currentTime === '00:00' || substr($currentTime, 3, 2) === '00' || $currentTime === '23:55') ? $currentTime : '';
                $value = $dbMap[$currentTime] ?? null;
                // $data[] = max(0, $value);
                $data[] = $value;
                $times[] = $currentTime;
            }

            return $this->response->setJSON([
                'title' => 'Import',
                'chart_type' => 'line',
                'use_y1' => false,
                'type' => 'line',
                'labels' => $labels,
                'times' => $times,
                'unit_label' => 'kWh',
                'datasets' => [[
                    'label' => 'Import',
                    'data'  => $data,
                    'color' => '#FACC15',
                    'color' => '#FACC15'
                ]]
            ]);
        } elseif ($period === 'monthly') {

            $labels = [];
            $data   = [];
            $times  = [];


            $totalDay = jumlah_hari($month);
            $today    = date('Y-m-d');

            // =========================
            // AMBIL DATA DB (SEBULAN)
            // =========================
            $result = $this->energy
                ->reportEnergiMeterMonth($month, 'Import', $url)
                ->getResultArray();

            // =========================
            // MAP DATA PER TANGGAL
            // =========================
            $tmpMap = [];

            foreach ($result as $row) {
                $tgl   = $row['tgl'];
                $value = (float) $row['kwh_import'];

                if ($value <= 0) continue;

                $tmpMap[$tgl][] = $value;
            }

            // =========================
            // HITUNG AVERAGE PER HARI
            // =========================
            $avgMap = [];
            foreach ($tmpMap as $tgl => $values) {
                $avgMap[$tgl] = (array_sum($values) / count($values)) / 1000;
            }

            // =========================
            // LOOP HARI 1 - N
            // =========================
            for ($day = 1; $day <= $totalDay; $day++) {

                $tgl = sprintf('%s-%02d', $month, $day);
                $labels[] = (string) $day;
                $times[] =  $tgl;

                if ($tgl <= $today) {
                    $data[] = $avgMap[$tgl] ?? null;
                } else {
                    $data[] = null;
                }
            }

            return $this->response->setJSON([
                'title' => 'Import',
                'chart_type' => 'line',
                'use_y1' => false,
                'type' => 'line',
                'labels' => $labels,
                'times' => $times,
                'unit_label' => 'kWh',
                'datasets' => [[
                    'label' => 'Import',
                    'data'  => $data,
                    'color' => '#FACC15',
                    'color' => '#FACC15'
                ]]
            ]);
        }
    }

    //Genset
    public function detail_genset($url_akses = null, $id_device = null, $action = null)
    {
        $data['title'] = 'CORE';
        $data['side_title'] = $url_akses;
        $data['subtitle'] = 'System Analysis';
        $data['url_akses'] = $url_akses;
        $data['breadcrumb_child'] = 'Detail Genset';
        $decrypt_id_device = decrypt_url($id_device);
        $get_device = $this->dbsmart->table('tb_devices')
            ->where('id_device', $decrypt_id_device)->get()->getRowArray();
        $sn = $get_device['sn'];
        $data['sn'] = $sn;
        $data['get_device'] = $get_device;
        $data['breadcrumb_child'] = 'Genset ' . $get_device['asset_id'];


        if ($action == '2') {
            $data['no'] = 2;
            $start = $this->request->getGet('start_year');
            $end   = $this->request->getGet('end_year');
            $data['filter'] = [
                'start_date' => $start,
                'end_date'   => $end
            ];
            $data['data_alarm'] = $this->energy->getAlarmAssetData($url_akses, $sn, $start, $end)->getResultArray();
        } elseif ($action == '3') {
            $data['no'] = 3;
        } else {
            $data['no'] = 1;
            $data['lastData'] = $this->energy->lastDataDg($url_akses)->getRowArray();
        }
        return view('site/system_analysis/asset_tracking/v_detail_genset', $data);
    }

    public function chartAssetConditionGenset()
    {
        $payload = $this->request->getJSON(true);

        $metric = $payload['metric'] ?? 'Active Power';
        $period = $payload['period'] ?? 'daily';
        $date   = $payload['date'] ?? null;
        $month  = $payload['month'] ?? null;
        $sn  = $payload['sn'] ?? null;

        switch ($metric) {

            case 'Active Power':
                return $this->activePowerGenset($period, $date, $month, $sn);

            default:
                return $this->response->setJSON([]);
        }
    }

    public function exportGenset()
    {
        $metric = $this->request->getGet('metric');
        $start  = $this->request->getGet('start_date');
        $end    = $this->request->getGet('end_date');
        $sn     = $this->request->getGet('sn');
        $url_akses     = $this->request->getGet('url_akses');
        $data['project'] = $this->ProjectModel->getProjectByUrl($url_akses);
        $data['start'] = $start;
        $data['end'] = $end;
        $data['metric'] = $metric;
        $startDateTime = $start . ' 00:00:00';
        $endDateTime   = date('Y-m-d H:i:s', strtotime($end . ' +1 day'));

        switch ($metric) {
            case 'Active Power':
                // $graph = $this->dbdg->table('tb_dg1 a')
                //     ->select('a.created_at, a.power AS power_dg1, b.power AS power_dg2')
                //     ->join('tb_dg2 b', 'a.created_at = b.created_at')
                //     ->where('a.created_at >=', $startDateTime)
                //     ->where('a.created_at <', $endDateTime)
                //     ->orderBy('a.created_at', 'ASC')
                //     ->get()->getResultArray();

                $graph = $this->dbdg
                    ->table('tb_dg1 a')
                    ->select('
                    a.created_at,
                    a.power AS power_dg1,
                    b.power AS power_dg2,
                    c.power AS power_dg3,
                    d.power AS power_dg4
                ')
                    ->join('tb_dg2 b', 'a.created_at = b.created_at')
                    ->join('tb_dg3 c', 'a.created_at = c.created_at AND a.url_akses = c.url_akses', 'left')
                    ->join('tb_dg4 d', 'a.created_at = d.created_at AND a.url_akses = d.url_akses', 'left')
                    ->where('a.created_at >=', $startDateTime)
                    ->where('a.created_at <', $endDateTime)
                    ->orderBy('a.created_at', 'ASC')
                    ->get()
                    ->getResultArray();

                $filename = "{$sn}_Genset_{$start}-{$end}.xls";
                break;

            default:
                return redirect()->back();
        }
        $data['graph'] = $graph;
        return $this->response->setHeader('Content-Type', 'application/vnd-ms-excel')->setHeader('Content-Disposition', "attachment; filename=$filename")
            ->setBody(
                view('site/system_analysis/asset_tracking/detail_genset/export/v_export_genset', [
                    'data' => $data
                ])
            );
    }

    // private function activePowerGenset($period, $date, $month, $sn)
    // {
    //     if ($period === 'daily') {

    //         $labels = [];
    //         $times  = [];
    //         $data   = [];

    //         $startTime = strtotime('00:00');
    //         $endTime   = strtotime('23:55');
    //         $totalSlot = (($endTime - $startTime) / 300) + 1;

    //         // tentukan kolom power
    //         $powerKey = ($sn === 'G-001') ? 'power_dg1' : 'power_dg2';

    //         // ambil data DB
    //         $result = $this->energy
    //             ->reportDg($date, 'Active Power', $sn)
    //             ->getResultArray();

    //         // map per jam
    //         $dbMap = [];
    //         foreach ($result as $row) {
    //             $jam = date('H:i', strtotime($row['created_at']));
    //             $dbMap[$jam] = (float) $row[$powerKey];
    //         }

    //         // loop slot 5 menit
    //         for ($i = 0; $i < $totalSlot; $i++) {

    //             $currentTimestamp = $startTime + ($i * 300);
    //             $currentTime      = date('H:i', $currentTimestamp);

    //             $labels[] = ($i % 6 === 0) ? $currentTime : '';
    //             $times[]  = $currentTime;

    //             $data[] = $dbMap[$currentTime] ?? null;
    //         }

    //         return $this->response->setJSON([
    //             'title'      => 'Power',
    //             'chart_type' => 'bar',
    //             'type'       => 'bar',
    //             'unit_label' => 'kWh',
    //             'labels'     => $labels,
    //             'times'      => $times,
    //             'datasets'   => [[
    //                 'label' => 'Power',
    //                 'data'  => $data,
    //                 'color' => '#FDB813'
    //             ]]
    //         ]);
    //     } elseif ($period === 'monthly') {

    //         $labels = [];
    //         $data   = [];
    //         $times   = [];

    //         $powerKey = ($sn === 'G-001') ? 'power_dg1' : 'power_dg2';

    //         $totalDay = date('t', strtotime($month . '-01'));
    //         $today    = date('Y-m-d');

    //         // ambil semua data 1 bulan
    //         $result = $this->energy
    //             ->reportDgByMonth($month,null, $sn) // 👈 asumsi model
    //             ->getResultArray();

    //         // group per tanggal
    //         $tmp = [];
    //         foreach ($result as $row) {

    //             $tgl   = date('Y-m-d', strtotime($row['created_at']));
    //             $value = (float) $row[$powerKey];

    //             if ($value > 0) {
    //                 $tmp[$tgl][] = $value;
    //             }
    //         }

    //         // hitung average per hari
    //         $avgMap = [];
    //         foreach ($tmp as $tgl => $values) {
    //             $avgMap[$tgl] = array_sum($values) / count($values);
    //         }

    //         // isi chart per tanggal
    //         for ($day = 1; $day <= $totalDay; $day++) {

    //             $tgl = sprintf('%s-%02d', $month, $day);

    //             $labels[] = (string) $day;
    //             $times[] = $tgl;

    //             $data[] = ($tgl <= $today)
    //                 ? round($avgMap[$tgl] ?? 0, 2)
    //                 : null;
    //         }

    //         return $this->response->setJSON([
    //             'title'      => 'Power',
    //             'chart_type' => 'bar',
    //             'type'       => 'bar',
    //             'labels'     => $labels,
    //             'times'     => $times,
    //             'unit_label' => 'kWh',
    //             'datasets'   => [[
    //                 'label' => 'Power (Avg)',
    //                 'data'  => $data,
    //                 'color' => '#FDB813'
    //             ]]
    //         ]);
    //     }
    // }

    private function activePowerGenset($period, $date, $month, $sn)
    {
        // Mapping SN berdasarkan sumber data genset
        $powerMapping = [
            'G-001' => 'power_dg1',
            'G-002' => 'power_dg2',
            'G-003' => 'power_dg3',
            'G-004' => 'power_dg4',
        ];

        $powerKey = $powerMapping[$sn] ?? 'power_dg2';

        // Identifikasi genset baru
        $isNewDg = in_array($sn, ['G-003', 'G-004'], true);

        if ($period === 'daily') {

            $labels = [];
            $times  = [];
            $data   = [];

            $startTime = strtotime('00:00');
            $endTime   = strtotime('23:55');
            $totalSlot = (($endTime - $startTime) / 300) + 1;

            // Ambil data DB
            $result = $this->energy
                ->reportDg($date, 'Active Power', $sn)
                ->getResultArray();

            // Map per jam
            $dbMap = [];
            foreach ($result as $row) {

                $jam = date('H:i', strtotime($row['created_at']));

                if ($isNewDg) {

                    // DG3 dan DG4
                    // Jika data belum tersedia, gunakan 0
                    $dbMap[$jam] = (float) ($row[$powerKey] ?? 0);
                } else {

                    // Logic existing DG1 dan DG2
                    $dbMap[$jam] = (float) $row[$powerKey];
                }
            }

            // Loop slot 5 menit
            for ($i = 0; $i < $totalSlot; $i++) {

                $currentTimestamp = $startTime + ($i * 300);
                $currentTime      = date('H:i', $currentTimestamp);

                $labels[] = ($i % 6 === 0) ? $currentTime : '';
                $times[]  = $currentTime;

                if ($isNewDg) {

                    // DG3 dan DG4
                    $data[] = $dbMap[$currentTime] ?? 0;
                } else {

                    // Logic existing DG1 dan DG2
                    $data[] = $dbMap[$currentTime] ?? null;
                }
            }

            return $this->response->setJSON([
                'title'      => 'Power',
                'chart_type' => 'bar',
                'type'       => 'bar',
                'unit_label' => 'kWh',
                'labels'     => $labels,
                'times'      => $times,
                'datasets'   => [[
                    'label' => 'Power',
                    'data'  => $data,
                    'color' => '#FDB813'
                ]]
            ]);
        } elseif ($period === 'monthly') {

            $labels = [];
            $data   = [];
            $times  = [];

            $totalDay = date('t', strtotime($month . '-01'));
            $today    = date('Y-m-d');

            // Ambil semua data 1 bulan
            $result = $this->energy
                ->reportDgByMonth($month, null, $sn)
                ->getResultArray();

            // Group per tanggal
            $tmp = [];

            foreach ($result as $row) {

                $tgl = date('Y-m-d', strtotime($row['created_at']));

                if ($isNewDg) {

                    // DG3 dan DG4
                    $value = (float) ($row[$powerKey] ?? 0);
                } else {

                    // Logic existing DG1 dan DG2
                    $value = (float) $row[$powerKey];
                }

                if ($value > 0) {
                    $tmp[$tgl][] = $value;
                }
            }

            // Hitung average per hari
            $avgMap = [];

            foreach ($tmp as $tgl => $values) {
                $avgMap[$tgl] = array_sum($values) / count($values);
            }

            // Isi chart per tanggal
            for ($day = 1; $day <= $totalDay; $day++) {

                $tgl = sprintf('%s-%02d', $month, $day);

                $labels[] = (string) $day;
                $times[]  = $tgl;

                $data[] = ($tgl <= $today)
                    ? round($avgMap[$tgl] ?? 0, 2)
                    : null;
            }

            return $this->response->setJSON([
                'title'      => 'Power',
                'chart_type' => 'bar',
                'type'       => 'bar',
                'labels'     => $labels,
                'times'      => $times,
                'unit_label' => 'kWh',
                'datasets'   => [[
                    'label' => 'Power (Avg)',
                    'data'  => $data,
                    'color' => '#FDB813'
                ]]
            ]);
        }
    }

    // Sensor
    public function detail_sensor($url_akses = null, $id_device = null, $action = null)
    {
        $data['title'] = 'CORE';
        $data['side_title'] = $url_akses;
        $data['subtitle'] = 'System Analysis';
        $data['url_akses'] = $url_akses;
        $data['breadcrumb_child'] = 'Detail Sensor';
        $decrypt_id_device = decrypt_url($id_device);
        $get_device = $this->dbsmart->table('tb_devices')
            ->where('id_device', $decrypt_id_device)->get()->getRowArray();
        $sn = $get_device['sn'];
        $data['sn'] = $sn;
        $data['get_device'] = $get_device;
        $data['breadcrumb_child'] = 'Sensor ' . $get_device['asset_id'];

        if ($action == '2') {
            $data['no'] = 2;
            $start = $this->request->getGet('start_year');
            $end   = $this->request->getGet('end_year');
            $data['filter'] = [
                'start_date' => $start,
                'end_date'   => $end
            ];
            $data['data_alarm'] = $this->energy->getAlarmAssetData($url_akses, $sn, $start, $end)->getResultArray();
        } elseif ($action == '3') {
            $data['no'] = 3;
        } else {
            $data['no'] = 1;
            $data['get_data_sensor'] = $this->dbsmart
                ->table('tbl_detail_cuaca')
                ->where('mac_address', $sn)
                ->orderBy('id_detail_cuaca', 'DESC')
                ->limit(1)
                ->get()
                ->getRowArray();
            function timezoneByUrlAkses($url_akses)
            {
                $map = [
                    'EgAczJ'         => 'Asia/Jakarta',   // Cilegon, Banten - WIB
                    'b7ZRTA'         => 'Asia/Jakarta',   // Cikande, Banten - WIB
                    'plnHambapraing' => 'Asia/Makassar',  // Sumba, NTT - WITA
                    'plnWairbleler'  => 'Asia/Makassar',  // Maumere, NTT - WITA
                    'plnWewaria'     => 'Asia/Makassar',  // Ende, NTT - WITA
                    'RLbTfs'         => 'Asia/Makassar',  // Morowali, Sulteng - WITA
                    'kja'            => 'Asia/Makassar',  // Paser, Kaltim - WITA
                    'sPSKJ2'         => 'Asia/Makassar',  // Paser, Kaltim - WITA
                ];

                return $map[$url_akses] ?? 'Asia/Jakarta';
            }

            $timezone = timezoneByUrlAkses($url_akses);
            $todaySite = (new DateTime('now', new DateTimeZone($timezone)))->format('Y-m-d');
            $status = $this->dbsmart
                ->table('tbl_detail_cuaca')
                ->where('mac_address', $sn)
                ->where('date_new', $todaySite)
                ->orderBy('id_detail_cuaca', 'DESC')
                ->limit(1)
                ->get()
                ->getRowArray();

            $isOnline = !empty($status) && isDeviceOnlineByLastUpdate($status['date'], $timezone, 15);
            $data['status'] = $isOnline;
        }
        return view('site/system_analysis/asset_tracking/v_detail_sensor', $data);
    }
    public function chartAssetConditionSensor()
    {
        $payload = $this->request->getJSON(true);

        $metric = $payload['metric'] ?? 'Daily';
        $period = $payload['period'] ?? 'daily';
        $date   = $payload['date'] ?? null;
        $month  = $payload['month'] ?? null;
        $sn  = $payload['sn'] ?? null;
        $url_akses  = $payload['url_akses'] ?? null;

        switch ($metric) {

            case 'Irradiance':
                return $this->irradianceSensor($period, $date, $month, $url_akses, $sn);
            case 'ModuleTemperature':
                return $this->moduleTemperatureSensor($period, $date, $month, $sn, $url_akses);
            case 'AmbientTemperature':
                return $this->ambientSensor($period, $date, $month, $sn, $url_akses);
            case 'Windspeed':
                return $this->windSpeedSensor($period, $date, $month, $sn, $url_akses);
            case 'WindDirection':
                return $this->windDirectionSensor($period, $date, $month, $sn, $url_akses);

            default:
                return $this->response->setJSON([]);
        }
    }
    public function exportSensor()
    {
        $metric = $this->request->getGet('metric');
        $start  = $this->request->getGet('start_date');
        $end    = $this->request->getGet('end_date');
        $sn     = $this->request->getGet('sn');
        $url_akses     = $this->request->getGet('url_akses');
        $data['project'] = $this->ProjectModel->getProjectByUrl($url_akses);
        $data['start'] = $start;
        $data['end'] = $end;
        $data['metric'] = $metric;
        $startDateTime = $start . ' 00:00:00';
        $endDateTime   = date('Y-m-d H:i:s', strtotime($end . ' +1 day'));

        switch ($metric) {
            case 'Irradiance':
                $graph = $this->dbsmart->query(
                    "SELECT solarradiation,date FROM tbl_detail_cuaca
                                WHERE mac_address = ?
                                AND date >= ?
                                AND date < ?
                                ORDER BY date ASC",
                    [$sn, $startDateTime, $endDateTime]
                )->getResultArray();
                $filename = "{$sn}_Irradiance_{$start}-{$end}.xls";
                break;
            case 'ModuleTemperature':
                $graph = $this->dbsmart->query(
                    "SELECT module_temp,date FROM tbl_detail_cuaca
                                WHERE mac_address = ?
                                AND date >= ?
                                AND date < ?
                                ORDER BY date ASC",
                    [$sn, $startDateTime, $endDateTime]
                )->getResultArray();
                $filename = "{$sn}_Module_Temperature_{$start}-{$end}.xls";
                break;
            case 'AmbientTemperature':
                $graph = $this->dbsmart->query(
                    "SELECT tempf,date FROM tbl_detail_cuaca
                                WHERE mac_address = ?
                                AND date >= ?
                                AND date < ?
                                ORDER BY date ASC",
                    [$sn, $startDateTime, $endDateTime]
                )->getResultArray();
                $filename = "{$sn}_Ambient_Temperature_{$start}-{$end}.xls";
                break;
            case 'Windspeed':
                $graph = $this->dbsmart->query(
                    "SELECT windspeedmph,date FROM tbl_detail_cuaca
                                WHERE mac_address = ?
                                AND date >= ?
                                AND date < ?
                                ORDER BY date ASC",
                    [$sn, $startDateTime, $endDateTime]
                )->getResultArray();
                $filename = "{$sn}_Windspeed_{$start}-{$end}.xls";
                break;
            case 'WindDirection':
                $graph = $this->dbsmart->query(
                    "SELECT winddir,date FROM tbl_detail_cuaca
                                WHERE mac_address = ?
                                AND date >= ?
                                AND date < ?
                                ORDER BY date ASC",
                    [$sn, $startDateTime, $endDateTime]
                )->getResultArray();
                $filename = "{$sn}_Winddirection_{$start}-{$end}.xls";
                break;
            default:
                return redirect()->back();
        }
        $data['graph'] = $graph;
        return $this->response
            ->setHeader('Content-Type', 'application/vnd-ms-excel')
            ->setHeader('Content-Disposition', "attachment; filename=$filename")
            ->setBody(
                view('site/system_analysis/asset_tracking/detail_sensor/export/v_export_sensor', [
                    'data' => $data
                ])
            );
    }


    private function irradianceSensor($period, $date, $month, $url, $sn)
    {
        if ($period === 'daily') {

            $labels = [];
            $data   = [];
            $times  = [];


            $startTime = strtotime('05:00');
            $endTime   = strtotime('18:30');
            $nowTime   = strtotime(date('H:i'));

            // total slot 5 menit
            $totalSlot = (($endTime - $startTime) / 300) + 1;

            // =========================
            // AMBIL DATA DB (ENERGY METER)
            // =========================
            $result = $this->energy
                ->reportSensor($date, 'Irradiance', $sn)
                ->getResultArray();
            if ($url === 'RLbTfs') {

                // 1) BUCKET ke slot 5 menit (floor), ambil yang terakhir jika bentrok
                $dbMap = [];        // key slot "HH:ii" => value
                $timeMap = [];      // key slot "HH:ii" => jam asli terakhir (buat tooltip)

                foreach ($result as $row) {
                    $jam = $row['jam']; // "HH:ii"

                    // parse jam
                    $h = (int) substr($jam, 0, 2);
                    $m = (int) substr($jam, 3, 2);

                    // floor ke 5 menit
                    $m5 = (int) (floor($m / 5) * 5);
                    $slot = sprintf('%02d:%02d', $h, $m5);

                    // kalau slot sudah ada, ambil yang "terakhir" berdasarkan jam asli
                    // (06:04 menang dari 06:01 dalam slot 06:00)
                    if (!isset($timeMap[$slot]) || $jam > $timeMap[$slot]) {
                        $dbMap[$slot]  = (float) $row['solarradiation'];
                        $timeMap[$slot] = $jam;
                    }
                }

                // 2) LOOP GRID 5 MENIT NORMAL (05:00 - 18:30)
                for ($i = 0; $i < $totalSlot; $i++) {

                    $currentTimestamp = $startTime + ($i * 300); // 5 menit
                    $currentTime      = date('H:i', $currentTimestamp);

                    // label tampil tiap 30 menit saja
                    $labels[] = ($i % 6 === 0) ? $currentTime : '';

                    // data: ambil dari bucket slot 5 menit
                    $data[]  = $dbMap[$currentTime] ?? null;

                    // tooltip time: kalau ada data, tampilkan jam asli terakhir; kalau tidak, pakai slotnya
                    $times[] = $timeMap[$currentTime] ?? $currentTime;
                }
            } else {

                // =========================
                // MAP DATA PER JAM
                // =========================
                $dbMap = [];
                foreach ($result as $row) {
                    $dbMap[$row['jam']] = (float) $row['solarradiation'];
                }

                // =========================
                // LOOP SLOT 5 MENIT
                // =========================
                for ($i = 0; $i < $totalSlot; $i++) {

                    $currentTimestamp = $startTime + ($i * 300);
                    $currentTime      = date('H:i', $currentTimestamp);

                    // label tiap 30 menit
                    $labels[] = ($i % 6 === 0) ? $currentTime : '';

                    $data[] = $dbMap[$currentTime] ?? null;
                    $times[] = $currentTime;
                }
            }

            return $this->response->setJSON([
                'title'      => 'Irradiance',
                'chart_type' => 'line',
                'type'       => 'line',
                'labels'     => $labels,
                'times'      => $times,
                'unit_label' => 'w/m2',
                'datasets'   => [[
                    'label' => 'Irradiance',
                    'data'  => $data,
                    'color' => '#FACC15'
                ]]
            ]);
        } elseif ($period === 'monthly') {

            $labels = [];
            $data   = [];
            $times = [];

            $totalDay = jumlah_hari($month);
            $today    = date('Y-m-d');

            // =========================
            // AMBIL DATA DB (SEBULAN)
            // =========================
            $result = $this->energy
                ->reportSensorMonth($month, 'Irradiance', $sn)
                ->getResultArray();

            // =========================
            // MAP DATA PER TANGGAL
            // =========================
            $tmpMap = [];

            foreach ($result as $row) {
                $tgl   = $row['tgl'];
                $value = (float) $row['solarradiation'];

                if ($value <= 0) continue;

                $tmpMap[$tgl][] = $value;
            }

            // =========================
            // HITUNG AVERAGE PER HARI
            // =========================
            $avgMap = [];
            foreach ($tmpMap as $tgl => $values) {
                $avgMap[$tgl] = array_sum($values) / count($values);
            }

            // =========================
            // LOOP HARI 1 - N
            // =========================
            for ($day = 1; $day <= $totalDay; $day++) {

                $tgl = sprintf('%s-%02d', $month, $day);
                $labels[] = (string) $day;
                $times[] = $tgl;

                if ($tgl <= $today) {
                    $data[] = $avgMap[$tgl] ?? null;
                } else {
                    $data[] = null;
                }
            }

            return $this->response->setJSON([
                'title'      => 'Irradiance',
                'chart_type' => 'line',
                'type'       => 'line',
                'labels'     => $labels,
                'times'     => $times,
                'unit_label' => 'w/m2',
                'datasets'   => [[
                    'label' => 'Irradiance',
                    'data'  => $data,
                    'color' => '#FACC15'
                ]]
            ]);
        }
    }
    private function moduleTemperatureSensor($period, $date, $month, $sn, $url)
    {
        if ($period === 'daily') {

            $labels = [];
            $data   = [];
            $times  = [];


            $startTime = strtotime('05:00');
            $endTime   = strtotime('18:30');
            $nowTime   = strtotime(date('H:i'));

            // total slot 5 menit
            $totalSlot = (($endTime - $startTime) / 300) + 1;

            // =========================
            // AMBIL DATA DB (ENERGY METER)
            // =========================
            $result = $this->energy
                ->reportSensor($date, 'ModuleTemperature', $sn)
                ->getResultArray();
            if ($url === 'RLbTfs') {

                // 1) BUCKET ke slot 5 menit (floor), ambil yang terakhir jika bentrok
                $dbMap = [];        // key slot "HH:ii" => value
                $timeMap = [];      // key slot "HH:ii" => jam asli terakhir (buat tooltip)

                foreach ($result as $row) {
                    $jam = $row['jam']; // "HH:ii"

                    // parse jam
                    $h = (int) substr($jam, 0, 2);
                    $m = (int) substr($jam, 3, 2);

                    // floor ke 5 menit
                    $m5 = (int) (floor($m / 5) * 5);
                    $slot = sprintf('%02d:%02d', $h, $m5);

                    // kalau slot sudah ada, ambil yang "terakhir" berdasarkan jam asli
                    // (06:04 menang dari 06:01 dalam slot 06:00)
                    if (!isset($timeMap[$slot]) || $jam > $timeMap[$slot]) {
                        $dbMap[$slot]  = (float) $row['module_temp'];
                        $timeMap[$slot] = $jam;
                    }
                }

                // 2) LOOP GRID 5 MENIT NORMAL (05:00 - 18:30)
                for ($i = 0; $i < $totalSlot; $i++) {

                    $currentTimestamp = $startTime + ($i * 300); // 5 menit
                    $currentTime      = date('H:i', $currentTimestamp);

                    // label tampil tiap 30 menit saja
                    $labels[] = ($i % 6 === 0) ? $currentTime : '';

                    // data: ambil dari bucket slot 5 menit
                    $data[]  = $dbMap[$currentTime] ?? null;

                    // tooltip time: kalau ada data, tampilkan jam asli terakhir; kalau tidak, pakai slotnya
                    $times[] = $timeMap[$currentTime] ?? $currentTime;
                }
            } else {

                // =========================
                // MAP DATA PER JAM
                // =========================
                $dbMap = [];
                foreach ($result as $row) {
                    $dbMap[$row['jam']] = (float) $row['module_temp'];
                }

                // =========================
                // LOOP SLOT 5 MENIT
                // =========================
                for ($i = 0; $i < $totalSlot; $i++) {

                    $currentTimestamp = $startTime + ($i * 300);
                    $currentTime      = date('H:i', $currentTimestamp);

                    // label tiap 30 menit
                    $labels[] = ($i % 6 === 0) ? $currentTime : '';

                    $data[] = $dbMap[$currentTime] ?? null;
                    $times[] = $currentTime;
                }
            }

            return $this->response->setJSON([
                'title'      => 'Module Temperature',
                'chart_type' => 'line',
                'type'       => 'line',
                'labels'     => $labels,
                'times'      => $times,
                'unit_label' => '°C',
                'datasets'   => [[
                    'label' => 'Module Temperature',
                    'data'  => $data,
                    'color' => '#FACC15'
                ]]
            ]);
        } elseif ($period === 'monthly') {

            $labels = [];
            $data   = [];
            $times   = [];

            $totalDay = jumlah_hari($month);
            $today    = date('Y-m-d');

            // =========================
            // AMBIL DATA DB (SEBULAN)
            // =========================
            $result = $this->energy
                ->reportSensorMonth($month, 'ModuleTemperature', $sn)
                ->getResultArray();

            // =========================
            // MAP DATA PER TANGGAL
            // =========================
            $tmpMap = [];

            foreach ($result as $row) {
                $tgl   = $row['tgl'];
                $value = (float) $row['module_temp'];

                if ($value <= 0) continue;

                $tmpMap[$tgl][] = $value;
            }

            // =========================
            // HITUNG AVERAGE PER HARI
            // =========================
            $avgMap = [];
            foreach ($tmpMap as $tgl => $values) {
                $avgMap[$tgl] = array_sum($values) / count($values);
            }

            // =========================
            // LOOP HARI 1 - N
            // =========================
            for ($day = 1; $day <= $totalDay; $day++) {

                $tgl = sprintf('%s-%02d', $month, $day);
                $labels[] = (string) $day;
                $times[] = $tgl;

                if ($tgl <= $today) {
                    $data[] = $avgMap[$tgl] ?? null;
                } else {
                    $data[] = null;
                }
            }

            return $this->response->setJSON([
                'title'      => 'Module Temperature',
                'chart_type' => 'line',
                'type'       => 'line',
                'labels'     => $labels,
                'times'     => $times,
                'unit_label' => '°C',
                'datasets'   => [[
                    'label' => 'Module Temperature',
                    'data'  => $data,
                    'color' => '#FACC15'
                ]]
            ]);
        }
    }

    private function ambientSensor($period, $date, $month, $sn, $url)
    {
        if ($period === 'daily') {

            $labels = [];
            $data   = [];
            $times  = [];


            $startTime = strtotime('05:00');
            $endTime   = strtotime('18:30');
            $nowTime   = strtotime(date('H:i'));

            // total slot 5 menit
            $totalSlot = (($endTime - $startTime) / 300) + 1;

            // =========================
            // AMBIL DATA DB (ENERGY METER)
            // =========================
            $result = $this->energy
                ->reportSensor($date, 'AmbientTemperature', $sn)
                ->getResultArray();
            if ($url === 'RLbTfs') {

                // 1) BUCKET ke slot 5 menit (floor), ambil yang terakhir jika bentrok
                $dbMap = [];        // key slot "HH:ii" => value
                $timeMap = [];      // key slot "HH:ii" => jam asli terakhir (buat tooltip)

                foreach ($result as $row) {
                    $jam = $row['jam']; // "HH:ii"

                    // parse jam
                    $h = (int) substr($jam, 0, 2);
                    $m = (int) substr($jam, 3, 2);

                    // floor ke 5 menit
                    $m5 = (int) (floor($m / 5) * 5);
                    $slot = sprintf('%02d:%02d', $h, $m5);

                    // kalau slot sudah ada, ambil yang "terakhir" berdasarkan jam asli
                    // (06:04 menang dari 06:01 dalam slot 06:00)
                    if (!isset($timeMap[$slot]) || $jam > $timeMap[$slot]) {
                        $dbMap[$slot]  = (float) $row['tempf'];
                        $timeMap[$slot] = $jam;
                    }
                }

                // 2) LOOP GRID 5 MENIT NORMAL (05:00 - 18:30)
                for ($i = 0; $i < $totalSlot; $i++) {

                    $currentTimestamp = $startTime + ($i * 300); // 5 menit
                    $currentTime      = date('H:i', $currentTimestamp);

                    // label tampil tiap 30 menit saja
                    $labels[] = ($i % 6 === 0) ? $currentTime : '';

                    // data: ambil dari bucket slot 5 menit
                    $data[]  = $dbMap[$currentTime] ?? null;

                    // tooltip time: kalau ada data, tampilkan jam asli terakhir; kalau tidak, pakai slotnya
                    $times[] = $timeMap[$currentTime] ?? $currentTime;
                }
            } else {

                // =========================
                // MAP DATA PER JAM
                // =========================
                $dbMap = [];
                foreach ($result as $row) {
                    $dbMap[$row['jam']] = (float) $row['tempf'];
                }

                // =========================
                // LOOP SLOT 5 MENIT
                // =========================
                for ($i = 0; $i < $totalSlot; $i++) {

                    $currentTimestamp = $startTime + ($i * 300);
                    $currentTime      = date('H:i', $currentTimestamp);

                    // label tiap 30 menit
                    $labels[] = ($i % 6 === 0) ? $currentTime : '';

                    $data[] = $dbMap[$currentTime] ?? null;
                    $times[] = $currentTime;
                }
            }

            return $this->response->setJSON([
                'title'      => 'Ambient Temperature',
                'chart_type' => 'line',
                'type'       => 'line',
                'labels'     => $labels,
                'unit_label' => '°C',
                'times'      => $times,
                'datasets'   => [[
                    'label' => 'Ambient Temperature',
                    'data'  => $data,
                    'color' => '#FACC15'
                ]]
            ]);
        } elseif ($period === 'monthly') {

            $labels = [];
            $data   = [];
            $times = [];

            $totalDay = jumlah_hari($month);
            $today    = date('Y-m-d');

            // =========================
            // AMBIL DATA DB (SEBULAN)
            // =========================
            $result = $this->energy
                ->reportSensorMonth($month, 'AmbientTemperature', $sn)
                ->getResultArray();

            // =========================
            // MAP DATA PER TANGGAL
            // =========================
            $tmpMap = [];

            foreach ($result as $row) {
                $tgl   = $row['tgl'];
                $value = (float) $row['tempf'];

                if ($value <= 0) continue;

                $tmpMap[$tgl][] = $value;
            }

            // =========================
            // HITUNG AVERAGE PER HARI
            // =========================
            $avgMap = [];
            foreach ($tmpMap as $tgl => $values) {
                $avgMap[$tgl] = array_sum($values) / count($values);
            }

            // =========================
            // LOOP HARI 1 - N
            // =========================
            for ($day = 1; $day <= $totalDay; $day++) {

                $tgl = sprintf('%s-%02d', $month, $day);
                $labels[] = (string) $day;
                $times[] =  $tgl;

                if ($tgl <= $today) {
                    $data[] = $avgMap[$tgl] ?? null;
                } else {
                    $data[] = null;
                }
            }

            return $this->response->setJSON([
                'title'      => 'Ambient Temperature',
                'chart_type' => 'line',
                'type'       => 'line',
                'unit_label' => '°C',
                'labels'     => $labels,
                'times'     => $times,
                'datasets'   => [[
                    'label' => 'Ambient Temperature',
                    'data'  => $data,
                    'color' => '#FACC15'
                ]]
            ]);
        }
    }

    private function windSpeedSensor($period, $date, $month, $sn, $url)
    {
        if ($period === 'daily') {

            $labels = [];
            $data   = [];
            $times  = [];


            $startTime = strtotime('05:00');
            $endTime   = strtotime('18:30');
            $nowTime   = strtotime(date('H:i'));

            // total slot 5 menit
            $totalSlot = (($endTime - $startTime) / 300) + 1;

            // =========================
            // AMBIL DATA DB (ENERGY METER)
            // =========================
            $result = $this->energy
                ->reportSensor($date, 'Windspeed', $sn)
                ->getResultArray();
            if ($url === 'RLbTfs') {

                // 1) BUCKET ke slot 5 menit (floor), ambil yang terakhir jika bentrok
                $dbMap = [];        // key slot "HH:ii" => value
                $timeMap = [];      // key slot "HH:ii" => jam asli terakhir (buat tooltip)

                foreach ($result as $row) {
                    $jam = $row['jam']; // "HH:ii"

                    // parse jam
                    $h = (int) substr($jam, 0, 2);
                    $m = (int) substr($jam, 3, 2);

                    // floor ke 5 menit
                    $m5 = (int) (floor($m / 5) * 5);
                    $slot = sprintf('%02d:%02d', $h, $m5);

                    // kalau slot sudah ada, ambil yang "terakhir" berdasarkan jam asli
                    // (06:04 menang dari 06:01 dalam slot 06:00)
                    if (!isset($timeMap[$slot]) || $jam > $timeMap[$slot]) {
                        $dbMap[$slot]  = (float) $row['windspeedmph'];
                        $timeMap[$slot] = $jam;
                    }
                }

                // 2) LOOP GRID 5 MENIT NORMAL (05:00 - 18:30)
                for ($i = 0; $i < $totalSlot; $i++) {

                    $currentTimestamp = $startTime + ($i * 300); // 5 menit
                    $currentTime      = date('H:i', $currentTimestamp);

                    // label tampil tiap 30 menit saja
                    $labels[] = ($i % 6 === 0) ? $currentTime : '';

                    // data: ambil dari bucket slot 5 menit
                    $data[]  = $dbMap[$currentTime] ?? null;

                    // tooltip time: kalau ada data, tampilkan jam asli terakhir; kalau tidak, pakai slotnya
                    $times[] = $timeMap[$currentTime] ?? $currentTime;
                }
            } else {
                // =========================
                // MAP DATA PER JAM
                // =========================
                $dbMap = [];
                foreach ($result as $row) {
                    $dbMap[$row['jam']] = (float) $row['windspeedmph'];
                }

                // =========================
                // LOOP SLOT 5 MENIT
                // =========================
                for ($i = 0; $i < $totalSlot; $i++) {

                    $currentTimestamp = $startTime + ($i * 300);
                    $currentTime      = date('H:i', $currentTimestamp);

                    // label tiap 30 menit
                    $labels[] = ($i % 6 === 0) ? $currentTime : '';

                    $data[] = $dbMap[$currentTime] ?? null;
                    $times[] = $currentTime;
                }
            }

            return $this->response->setJSON([
                'title'      => 'Wind Speed',
                'chart_type' => 'line',
                'type'       => 'line',
                'labels'     => $labels,
                'unit_label' => 'mph',
                'times'      => $times,
                'datasets'   => [[
                    'label' => 'Wind Speed',
                    'data'  => $data,
                    'color' => '#FACC15'
                ]]
            ]);
        } elseif ($period === 'monthly') {

            $labels = [];
            $data   = [];
            $times   = [];

            $totalDay = jumlah_hari($month);
            $today    = date('Y-m-d');

            // =========================
            // AMBIL DATA DB (SEBULAN)
            // =========================
            $result = $this->energy
                ->reportSensorMonth($month, 'Windspeed', $sn)
                ->getResultArray();

            // =========================
            // MAP DATA PER TANGGAL
            // =========================
            $tmpMap = [];

            foreach ($result as $row) {
                $tgl   = $row['tgl'];
                $value = (float) $row['windspeedmph'];

                if ($value <= 0) continue;

                $tmpMap[$tgl][] = $value;
            }

            // =========================
            // HITUNG AVERAGE PER HARI
            // =========================
            $avgMap = [];
            foreach ($tmpMap as $tgl => $values) {
                $avgMap[$tgl] = array_sum($values) / count($values);
            }

            // =========================
            // LOOP HARI 1 - N
            // =========================
            for ($day = 1; $day <= $totalDay; $day++) {

                $tgl = sprintf('%s-%02d', $month, $day);
                $labels[] = (string) $day;
                $times[] =  $tgl;

                if ($tgl <= $today) {
                    $data[] = $avgMap[$tgl] ?? null;
                } else {
                    $data[] = null;
                }
            }

            return $this->response->setJSON([
                'title'      => 'Wind Speed',
                'chart_type' => 'line',
                'type'       => 'line',
                'labels'     => $labels,
                'times'     => $times,
                'unit_label' => 'mph',
                'datasets'   => [[
                    'label' => 'Wind Speed',
                    'data'  => $data,
                    'color' => '#FACC15'
                ]]
            ]);
        }
    }

    private function windDirectionSensor($period, $date, $month, $sn, $url)
    {
        if ($period === 'daily') {

            $labels = [];
            $data   = [];
            $times  = [];


            $startTime = strtotime('05:00');
            $endTime   = strtotime('18:30');
            $nowTime   = strtotime(date('H:i'));

            // total slot 5 menit
            $totalSlot = (($endTime - $startTime) / 300) + 1;

            // =========================
            // AMBIL DATA DB (ENERGY METER)
            // =========================
            $result = $this->energy
                ->reportSensor($date, 'WindDirection', $sn)
                ->getResultArray();
            if ($url === 'RLbTfs') {

                // 1) BUCKET ke slot 5 menit (floor), ambil yang terakhir jika bentrok
                $dbMap = [];        // key slot "HH:ii" => value
                $timeMap = [];      // key slot "HH:ii" => jam asli terakhir (buat tooltip)

                foreach ($result as $row) {
                    $jam = $row['jam']; // "HH:ii"

                    // parse jam
                    $h = (int) substr($jam, 0, 2);
                    $m = (int) substr($jam, 3, 2);

                    // floor ke 5 menit
                    $m5 = (int) (floor($m / 5) * 5);
                    $slot = sprintf('%02d:%02d', $h, $m5);

                    // kalau slot sudah ada, ambil yang "terakhir" berdasarkan jam asli
                    // (06:04 menang dari 06:01 dalam slot 06:00)
                    if (!isset($timeMap[$slot]) || $jam > $timeMap[$slot]) {
                        $dbMap[$slot]  = (float) $row['winddir'];
                        $timeMap[$slot] = $jam;
                    }
                }

                // 2) LOOP GRID 5 MENIT NORMAL (05:00 - 18:30)
                for ($i = 0; $i < $totalSlot; $i++) {

                    $currentTimestamp = $startTime + ($i * 300); // 5 menit
                    $currentTime      = date('H:i', $currentTimestamp);

                    // label tampil tiap 30 menit saja
                    $labels[] = ($i % 6 === 0) ? $currentTime : '';

                    // data: ambil dari bucket slot 5 menit
                    $data[]  = $dbMap[$currentTime] ?? null;

                    // tooltip time: kalau ada data, tampilkan jam asli terakhir; kalau tidak, pakai slotnya
                    $times[] = $timeMap[$currentTime] ?? $currentTime;
                }
            } else {
                // =========================
                // MAP DATA PER JAM
                // =========================
                $dbMap = [];
                foreach ($result as $row) {
                    $dbMap[$row['jam']] = (float) $row['winddir'];
                }

                // =========================
                // LOOP SLOT 5 MENIT
                // =========================
                for ($i = 0; $i < $totalSlot; $i++) {

                    $currentTimestamp = $startTime + ($i * 300);
                    $currentTime      = date('H:i', $currentTimestamp);

                    // label tiap 30 menit
                    $labels[] = ($i % 6 === 0) ? $currentTime : '';

                    $data[] = $dbMap[$currentTime] ?? null;
                    $times[] = $currentTime;
                }
            }

            return $this->response->setJSON([
                'title'      => 'Wind Direction',
                'chart_type' => 'line',
                'type'       => 'line',
                'labels'     => $labels,
                'times'      => $times,
                'unit_label' => '°',
                'datasets'   => [[
                    'label' => 'Wind Direction',
                    'data'  => $data,
                    'color' => '#FACC15'
                ]]
            ]);
        } elseif ($period === 'monthly') {

            $labels = [];
            $data   = [];
            $times   = [];

            $totalDay = jumlah_hari($month);
            $today    = date('Y-m-d');

            // =========================
            // AMBIL DATA DB (SEBULAN)
            // =========================
            $result = $this->energy
                ->reportSensorMonth($month, 'WindDirection', $sn)
                ->getResultArray();

            // =========================
            // MAP DATA PER TANGGAL
            // =========================
            $tmpMap = [];

            foreach ($result as $row) {
                $tgl   = $row['tgl'];
                $value = (float) $row['winddir'];

                if ($value <= 0) continue;

                $tmpMap[$tgl][] = $value;
            }

            // =========================
            // HITUNG AVERAGE PER HARI
            // =========================
            $avgMap = [];
            foreach ($tmpMap as $tgl => $values) {
                $avgMap[$tgl] = array_sum($values) / count($values);
            }

            // =========================
            // LOOP HARI 1 - N
            // =========================
            for ($day = 1; $day <= $totalDay; $day++) {

                $tgl = sprintf('%s-%02d', $month, $day);
                $labels[] = (string) $day;
                $times[] =  $tgl;

                if ($tgl <= $today) {
                    $data[] = $avgMap[$tgl] ?? null;
                } else {
                    $data[] = null;
                }
            }

            return $this->response->setJSON([
                'title'      => 'Wind Direction',
                'chart_type' => 'line',
                'type'       => 'line',
                'unit_label' => '°',
                'labels'     => $labels,
                'times'     => $times,
                'datasets'   => [[
                    'label' => 'Wind Direction',
                    'data'  => $data,
                    'color' => '#FACC15'
                ]]
            ]);
        }
    }
    // Battery
    public function detail_battery($url_akses = null, $id_device = null, $action = null)
    {
        $data['title'] = 'CORE';
        $data['side_title'] = $url_akses;
        $data['subtitle'] = 'System Analysis';
        $data['url_akses'] = $url_akses;
        $data['breadcrumb_child'] = 'Detail Battery';
        $decrypt_id_device = decrypt_url($id_device);
        $get_device = $this->dbsmart->table('tb_devices')
            ->where('id_device', $decrypt_id_device)->get()->getRowArray();
        $sn = $get_device['sn'];
        $data['sn'] = $sn;
        $data['get_device'] = $get_device;
        $data['breadcrumb_child'] = 'Battery ' . $get_device['asset_id'];



        if ($action == '2') {
            $data['no'] = 2;
            $start = $this->request->getGet('start_year');
            $end   = $this->request->getGet('end_year');
            $data['filter'] = [
                'start_date' => $start,
                'end_date'   => $end
            ];
            $data['data_alarm'] = $this->energy->getAlarmAssetData($url_akses, $sn, $start, $end)->getResultArray();
        } elseif ($action == '3') {
            $data['no'] = 3;
        } else {
            $data['no'] = 1;
            $data['get_data_battery'] = $this->energy->lastDataBattery()->getRowArray();
        }
        return view('site/system_analysis/asset_tracking/v_detail_battery', $data);
    }

    public function chartAssetConditionBattery()
    {
        $payload = $this->request->getJSON(true);

        $metric = $payload['metric'] ?? 'Power';
        $period = $payload['period'] ?? 'daily';
        $date   = $payload['date'] ?? null;
        $month  = $payload['month'] ?? null;
        $sn  = $payload['sn'] ?? null;

        switch ($metric) {

            case 'Power':
                return $this->powerBattery($period, $date, $month, $sn);
            case 'Voltage':
                return $this->voltageBattery($period, $date, $month, $sn);
            case 'Current':
                return $this->currentBattery($period, $date, $month, $sn);
            case 'SOH':
                return $this->sohBattery($period, $date, $month, $sn);
            case 'SOC':
                return $this->socBattery($period, $date, $month, $sn);
            case 'temperature':
                return $this->temperatureBattery($period, $date, $month, $sn);

            default:
                return $this->response->setJSON([]);
        }
    }
    public function exportBattery()
    {
        $metric = $this->request->getGet('metric');
        $start  = $this->request->getGet('start_date');
        $end    = $this->request->getGet('end_date');
        $sn     = $this->request->getGet('sn');
        $url_akses     = $this->request->getGet('url_akses');
        $data['project'] = $this->ProjectModel->getProjectByUrl($url_akses);
        $data['start'] = $start;
        $data['end'] = $end;
        $data['metric'] = $metric;
        $startDateTime = $start . ' 00:00:00';
        $endDateTime   = date('Y-m-d H:i:s', strtotime($end . ' +1 day'));

        switch ($metric) {
            case 'Power':
                $graph = $this->dbbattery->query("
                    SELECT 
                        DATE_FORMAT(created_at, '%Y-%m-%d %H:%i:00') AS created_at,
                        MAX(value) AS value
                    FROM tb_power_battery
                    WHERE sn = ?
                    AND created_at >= ?
                    AND created_at < ?
                    GROUP BY DATE_FORMAT(created_at, '%Y-%m-%d %H:%i')
                    ORDER BY created_at ASC
                ", [$sn, $startDateTime, $endDateTime])->getResultArray();

                $filename = "{$sn}_Power_{$start}-{$end}.xls";
                break;
            case 'SOH':
                $graph = $this->dbbattery->query(
                    "
                                SELECT DATE_FORMAT(created_at, '%Y-%m-%d %H:%i:00') AS created_at,
                                MAX(value) AS value
                                FROM tb_soh
                                WHERE sn = ?
                                AND created_at >= ?
                                AND created_at < ?
                                GROUP BY DATE_FORMAT(created_at, '%Y-%m-%d %H:%i')
                                ORDER BY created_at ASC",
                    [$sn, $startDateTime, $endDateTime]
                )->getResultArray();
                $filename = "{$sn}_SOH_{$start}-{$end}.xls";
                break;
            case 'Voltage':
                $graph = $this->dbbattery->query(
                    "SELECT 
                                DATE_FORMAT(created_at, '%Y-%m-%d %H:%i:00') AS created_at,
                                MAX(value) AS value
                                FROM tb_voltage_battery
                                WHERE sn = ?
                                AND created_at >= ?
                                AND created_at < ?
                                GROUP BY DATE_FORMAT(created_at, '%Y-%m-%d %H:%i')
                                ORDER BY created_at ASC",
                    [$sn, $startDateTime, $endDateTime]
                )->getResultArray();
                $filename = "{$sn}_Voltage_{$start}-{$end}.xls";
                break;
            case 'Current':
                $graph = $this->dbbattery->query(
                    "SELECT 
                                DATE_FORMAT(created_at, '%Y-%m-%d %H:%i:00') AS created_at,
                                MAX(value) AS value
                                FROM tb_current_battery
                                WHERE sn = ?
                                AND created_at >= ?
                                AND created_at < ?
                                GROUP BY DATE_FORMAT(created_at, '%Y-%m-%d %H:%i')
                                ORDER BY created_at ASC",
                    [$sn, $startDateTime, $endDateTime]
                )->getResultArray();
                $filename = "{$sn}_Current_{$start}-{$end}.xls";
                break;
            case 'SOC':
                $graph = $this->dbbattery->query(
                    "SELECT 
                                DATE_FORMAT(created_at, '%Y-%m-%d %H:%i:00') AS created_at,
                                MAX(value) AS value
                                FROM tb_soh
                                WHERE sn = ?
                                AND created_at >= ?
                                AND created_at < ?
                                GROUP BY DATE_FORMAT(created_at, '%Y-%m-%d %H:%i')
                                ORDER BY created_at ASC",
                    [$sn, $startDateTime, $endDateTime]
                )->getResultArray();
                $filename = "{$sn}_SOC_{$start}-{$end}.xls";
                break;
            case 'temperature':
                $graph = $this->dbbattery->query("
                    SELECT 
                        a.created_at,
                        f.value AS high,
                        g.value AS low,
                        h.value AS maxi
                    FROM tb_power_battery a
            
                    LEFT JOIN tb_highest_cell_temperature f 
                        ON DATE_FORMAT(a.created_at, '%Y-%m-%d %H:%i') = DATE_FORMAT(f.created_at, '%Y-%m-%d %H:%i')
            
                    LEFT JOIN tb_lowest_cell_temperature g 
                        ON DATE_FORMAT(a.created_at, '%Y-%m-%d %H:%i') = DATE_FORMAT(g.created_at, '%Y-%m-%d %H:%i')
            
                    LEFT JOIN tb_maximum_cell_temperature h 
                        ON DATE_FORMAT(a.created_at, '%Y-%m-%d %H:%i') = DATE_FORMAT(h.created_at, '%Y-%m-%d %H:%i')
            
                    WHERE a.sn = ?
                      AND a.created_at >= ?
                      AND a.created_at < ?
            
                    GROUP BY DATE_FORMAT(a.created_at, '%Y-%m-%d %H:%i')
            
                    ORDER BY a.created_at ASC
                ", [$sn, $startDateTime, $endDateTime])->getResultArray();

                $filename = "{$sn}_Temperature_{$start}-{$end}.xls";
                break;
            default:
                return redirect()->back();
        }
        $data['graph'] = $graph;
        return $this->response
            ->setHeader('Content-Type', 'application/vnd-ms-excel')
            ->setHeader('Content-Disposition', "attachment; filename=$filename")
            ->setBody(
                view('site/system_analysis/asset_tracking/detail_battery/export/v_export_battery', [
                    'data' => $data
                ])
            );
    }
    private function powerBattery($period, $date, $month, $sn)
    {
        if ($period === 'daily') {

            $labels = [];
            $times  = [];
            $data   = [];

            $startTime = strtotime('00:00');
            $endTime   = strtotime('23:55');
            $totalSlot = (($endTime - $startTime) / 300) + 1;

            // tentukan kolom power

            // ambil data DB
            $result = $this->energy
                ->reportBattery($date, 'Power', $sn)
                ->getResultArray();

            // map per jam
            $dbMap = [];
            foreach ($result as $row) {
                $jam = date('H:i', strtotime($row['created_at']));
                $dbMap[$jam] = (float) $row['power'];
            }

            // loop slot 5 menit
            for ($i = 0; $i < $totalSlot; $i++) {

                $currentTimestamp = $startTime + ($i * 300);
                $currentTime      = date('H:i', $currentTimestamp);

                $labels[] = ($i % 6 === 0) ? $currentTime : '';
                $times[]  = $currentTime;

                $data[] = $dbMap[$currentTime] ?? null;
            }

            return $this->response->setJSON([
                'title'      => 'Power',
                'chart_type' => 'bar',
                'type'       => 'bar',
                'labels'     => $labels,
                'times'      => $times,
                'unit_label' => 'kWh',
                'datasets'   => [[
                    'label' => 'Power',
                    'data'  => $data,
                    'color' => '#F59E0B'
                ]]
            ]);
        } elseif ($period === 'monthly') {

            $labels = [];
            $data   = [];
            $times   = [];


            $totalDay = date('t', strtotime($month . '-01'));
            $today    = date('Y-m-d');

            // ambil semua data 1 bulan
            $result = $this->energy
                ->reportBatteryByMonth($month, 'Power', $sn) // 👈 asumsi model
                ->getResultArray();

            // group per tanggal
            $tmp = [];
            foreach ($result as $row) {

                $tgl   = date('Y-m-d', strtotime($row['created_at']));
                $value = (float) $row['power'];

                if ($value > 0) {
                    $tmp[$tgl][] = $value;
                }
            }

            // hitung average per hari
            $avgMap = [];
            foreach ($tmp as $tgl => $values) {
                $avgMap[$tgl] = array_sum($values) / count($values);
            }

            // isi chart per tanggal
            for ($day = 1; $day <= $totalDay; $day++) {

                $tgl = sprintf('%s-%02d', $month, $day);

                $labels[] = (string) $day;
                $times[] =  $tgl;

                $data[] = ($tgl <= $today)
                    ? round($avgMap[$tgl] ?? 0, 2)
                    : null;
            }

            return $this->response->setJSON([
                'title'      => 'Power',
                'chart_type' => 'bar',
                'type'       => 'bar',
                'unit_label' => 'kWh',
                'times'     => $times,
                'labels'     => $labels,
                'datasets'   => [[
                    'label' => 'Power (Avg)',
                    'data'  => $data,
                    'color' => '#F59E0B'
                ]]
            ]);
        }
    }
    private function voltageBattery($period, $date, $month, $sn)
    {
        if ($period === 'daily') {

            $labels = [];
            $times  = [];
            $data   = [];

            $startTime = strtotime('00:00');
            $endTime   = strtotime('23:55');
            $totalSlot = (($endTime - $startTime) / 300) + 1;

            // tentukan kolom power

            // ambil data DB
            $result = $this->energy
                ->reportBattery($date, 'Voltage', $sn)
                ->getResultArray();

            // map per jam
            $dbMap = [];
            foreach ($result as $row) {
                $jam = date('H:i', strtotime($row['created_at']));
                $dbMap[$jam] = (float) $row['voltage'];
            }

            // loop slot 5 menit
            for ($i = 0; $i < $totalSlot; $i++) {

                $currentTimestamp = $startTime + ($i * 300);
                $currentTime      = date('H:i', $currentTimestamp);

                $labels[] = ($i % 6 === 0) ? $currentTime : '';
                $times[]  = $currentTime;

                $data[] = $dbMap[$currentTime] ?? null;
            }

            return $this->response->setJSON([
                'title'      => 'Voltage',
                'chart_type' => 'bar',
                'type'       => 'bar',
                'labels'     => $labels,
                'unit_label' => 'V',
                'times'      => $times,
                'datasets'   => [[
                    'label' => 'Voltage',
                    'data'  => $data,
                    'color' => '#FDB813'
                ]]
            ]);
        } elseif ($period === 'monthly') {

            $labels = [];
            $data   = [];
            $times   = [];


            $totalDay = date('t', strtotime($month . '-01'));
            $today    = date('Y-m-d');

            // ambil semua data 1 bulan
            $result = $this->energy
                ->reportBatteryByMonth($month, 'Voltage', $sn) // 👈 asumsi model
                ->getResultArray();

            // group per tanggal
            $tmp = [];
            foreach ($result as $row) {

                $tgl   = date('Y-m-d', strtotime($row['created_at']));
                $value = (float) $row['voltage'];

                if ($value > 0) {
                    $tmp[$tgl][] = $value;
                }
            }

            // hitung average per hari
            $avgMap = [];
            foreach ($tmp as $tgl => $values) {
                $avgMap[$tgl] = array_sum($values) / count($values);
            }

            // isi chart per tanggal
            for ($day = 1; $day <= $totalDay; $day++) {

                $tgl = sprintf('%s-%02d', $month, $day);

                $labels[] = (string) $day;
                $times[] =  $tgl;

                $data[] = ($tgl <= $today)
                    ? round($avgMap[$tgl] ?? 0, 2)
                    : null;
            }

            return $this->response->setJSON([
                'title'      => 'Voltage',
                'chart_type' => 'bar',
                'type'       => 'bar',
                'unit_label' => 'V',
                'labels'     => $labels,
                'times'     => $times,
                'datasets'   => [[
                    'label' => 'Voltage',
                    'data'  => $data,
                    'color' => '#FDB813'
                ]]
            ]);
        }
    }
    private function currentBattery($period, $date, $month, $sn)
    {
        if ($period === 'daily') {

            $labels = [];
            $times  = [];
            $data   = [];

            $startTime = strtotime('00:00');
            $endTime   = strtotime('23:55');
            $totalSlot = (($endTime - $startTime) / 300) + 1;

            // tentukan kolom power

            // ambil data DB
            $result = $this->energy
                ->reportBattery($date, 'Current', $sn)
                ->getResultArray();

            // map per jam
            $dbMap = [];
            foreach ($result as $row) {
                $jam = date('H:i', strtotime($row['created_at']));
                $dbMap[$jam] = (float) $row['current'];
            }

            // loop slot 5 menit
            for ($i = 0; $i < $totalSlot; $i++) {

                $currentTimestamp = $startTime + ($i * 300);
                $currentTime      = date('H:i', $currentTimestamp);

                $labels[] = ($i % 6 === 0) ? $currentTime : '';
                $times[]  = $currentTime;

                $data[] = $dbMap[$currentTime] ?? null;
            }

            return $this->response->setJSON([
                'title'      => 'Current',
                'chart_type' => 'bar',
                'type'       => 'bar',
                'labels'     => $labels,
                'times'      => $times,
                'unit_label' => 'A',
                'datasets'   => [[
                    'label' => 'Current',
                    'data'  => $data,
                    'color' => '#02C39A'
                ]]
            ]);
        } elseif ($period === 'monthly') {

            $labels = [];
            $data   = [];
            $times   = [];


            $totalDay = date('t', strtotime($month . '-01'));
            $today    = date('Y-m-d');

            // ambil semua data 1 bulan
            $result = $this->energy
                ->reportBatteryByMonth($month, 'Current', $sn) // 👈 asumsi model
                ->getResultArray();

            // group per tanggal
            $tmp = [];
            foreach ($result as $row) {

                $tgl   = date('Y-m-d', strtotime($row['created_at']));
                $value = (float) $row['current'];

                if ($value > 0) {
                    $tmp[$tgl][] = $value;
                }
            }

            // hitung average per hari
            $avgMap = [];
            foreach ($tmp as $tgl => $values) {
                $avgMap[$tgl] = array_sum($values) / count($values);
            }

            // isi chart per tanggal
            for ($day = 1; $day <= $totalDay; $day++) {

                $tgl = sprintf('%s-%02d', $month, $day);

                $labels[] = (string) $day;

                $data[] = ($tgl <= $today)
                    ? round($avgMap[$tgl] ?? 0, 2)
                    : null;
            }

            return $this->response->setJSON([
                'title'      => 'Current',
                'chart_type' => 'bar',
                'type'       => 'bar',
                'unit_label' => 'kWh',
                'labels'     => $labels,
                'times'     => $times,
                'datasets'   => [[
                    'label' => 'Current',
                    'data'  => $data,
                    'color' => '#02C39A'
                ]]
            ]);
        }
    }
    private function socBattery($period, $date, $month, $sn)
    {
        if ($period === 'daily') {

            $labels = [];
            $times  = [];
            $data   = [];

            $startTime = strtotime('00:00');
            $endTime   = strtotime('23:55');
            $totalSlot = (($endTime - $startTime) / 300) + 1;

            // tentukan kolom power

            // ambil data DB
            $result = $this->energy
                ->reportBattery($date, 'SOC', $sn)
                ->getResultArray();

            // map per jam
            $dbMap = [];
            foreach ($result as $row) {
                $jam = date('H:i', strtotime($row['created_at']));
                $dbMap[$jam] = (float) $row['soc'];
            }

            // loop slot 5 menit
            for ($i = 0; $i < $totalSlot; $i++) {

                $currentTimestamp = $startTime + ($i * 300);
                $currentTime      = date('H:i', $currentTimestamp);

                $labels[] = ($i % 6 === 0) ? $currentTime : '';
                $times[]  = $currentTime;

                $data[] = $dbMap[$currentTime] ?? null;
            }

            return $this->response->setJSON([
                'title'      => 'SOC',
                'chart_type' => 'bar',
                'type'       => 'bar',
                'labels'     => $labels,
                'times'      => $times,
                'unit_label' => 'Rate',
                'datasets'   => [[
                    'label' => 'SOC',
                    'data'  => $data,
                    'color' => '#FDB813'
                ]]
            ]);
        } elseif ($period === 'monthly') {

            $labels = [];
            $data   = [];
            $times   = [];


            $totalDay = date('t', strtotime($month . '-01'));
            $today    = date('Y-m-d');

            // ambil semua data 1 bulan
            $result = $this->energy
                ->reportBatteryByMonth($month, 'SOC', $sn) // 👈 asumsi model
                ->getResultArray();

            // group per tanggal
            $tmp = [];
            foreach ($result as $row) {

                $tgl   = date('Y-m-d', strtotime($row['created_at']));
                $value = (float) $row['soc'];

                if ($value > 0) {
                    $tmp[$tgl][] = $value;
                }
            }

            // hitung average per hari
            $avgMap = [];
            foreach ($tmp as $tgl => $values) {
                $avgMap[$tgl] = array_sum($values) / count($values);
            }

            // isi chart per tanggal
            for ($day = 1; $day <= $totalDay; $day++) {

                $tgl = sprintf('%s-%02d', $month, $day);

                $labels[] = (string) $day;
                $times[] = $tgl;

                $data[] = ($tgl <= $today)
                    ? round($avgMap[$tgl] ?? 0, 2)
                    : null;
            }

            return $this->response->setJSON([
                'title'      => 'SOC',
                'chart_type' => 'bar',
                'type'       => 'bar',
                'unit_label' => 'Rate',
                'labels'     => $labels,
                'times'     => $times,
                'datasets'   => [[
                    'label' => 'SOC',
                    'data'  => $data,
                    'color' => '#FDB813'
                ]]
            ]);
        }
    }
    private function sohBattery($period, $date, $month, $sn)
    {
        if ($period === 'daily') {

            $labels = [];
            $times  = [];
            $data   = [];

            $startTime = strtotime('00:00');
            $endTime   = strtotime('23:55');
            $totalSlot = (($endTime - $startTime) / 300) + 1;

            // tentukan kolom power

            // ambil data DB
            $result = $this->energy
                ->reportBattery($date, 'SOH', $sn)
                ->getResultArray();

            // map per jam
            $dbMap = [];
            foreach ($result as $row) {
                $jam = date('H:i', strtotime($row['created_at']));
                $dbMap[$jam] = (float) $row['soh'];
            }

            // loop slot 5 menit
            for ($i = 0; $i < $totalSlot; $i++) {

                $currentTimestamp = $startTime + ($i * 300);
                $currentTime      = date('H:i', $currentTimestamp);

                $labels[] = ($i % 6 === 0) ? $currentTime : '';
                $times[]  = $currentTime;

                $data[] = $dbMap[$currentTime] ?? null;
            }

            return $this->response->setJSON([
                'title'      => 'SOH',
                'chart_type' => 'bar',
                'type'       => 'bar',
                'labels'     => $labels,
                'times'      => $times,
                'unit_label' => 'Rate',
                'datasets'   => [[
                    'label' => 'SOH',
                    'data'  => $data,
                    'color' => '#FDB813'
                ]]
            ]);
        } elseif ($period === 'monthly') {

            $labels = [];
            $data   = [];
            $times   = [];


            $totalDay = date('t', strtotime($month . '-01'));
            $today    = date('Y-m-d');

            // ambil semua data 1 bulan
            $result = $this->energy
                ->reportBatteryByMonth($month, 'SOH', $sn) // 👈 asumsi model
                ->getResultArray();

            // group per tanggal
            $tmp = [];
            foreach ($result as $row) {

                $tgl   = date('Y-m-d', strtotime($row['created_at']));
                $value = (float) $row['soh'];

                if ($value > 0) {
                    $tmp[$tgl][] = $value;
                }
            }

            // hitung average per hari
            $avgMap = [];
            foreach ($tmp as $tgl => $values) {
                $avgMap[$tgl] = array_sum($values) / count($values);
            }

            // isi chart per tanggal
            for ($day = 1; $day <= $totalDay; $day++) {

                $tgl = sprintf('%s-%02d', $month, $day);

                $labels[] = (string) $day;

                $data[] = ($tgl <= $today)
                    ? round($avgMap[$tgl] ?? 0, 2)
                    : null;
            }

            return $this->response->setJSON([
                'title'      => 'SOH',
                'chart_type' => 'bar',
                'type'       => 'bar',
                'labels'     => $labels,
                'times'     => $times,
                'unit_label' => 'Rate',
                'datasets'   => [[
                    'label' => 'SOH',
                    'data'  => $data,
                    'color' => '#FDB813'
                ]]
            ]);
        }
    }
    private function temperatureBattery($period, $date, $month, $sn)
    {
        if ($period === 'daily') {

            $labels = [];
            $times  = [];

            $highData = [];
            $lowData  = [];
            $maxData  = [];

            $startTime = strtotime('00:00');
            $endTime   = strtotime('23:55');
            $totalSlot = (($endTime - $startTime) / 300) + 1;

            $result = $this->energy
                ->reportBattery($date, 'Temperature', $sn)
                ->getResultArray();

            $highMap = [];
            $lowMap  = [];
            $maxMap  = [];

            foreach ($result as $row) {
                $jam = date('H:i', strtotime($row['created_at']));

                $highMap[$jam] = (float) $row['high'];
                $lowMap[$jam]  = (float) $row['low'];
                $maxMap[$jam]  = (float) $row['maxi'];
            }

            for ($i = 0; $i < $totalSlot; $i++) {

                $currentTimestamp = $startTime + ($i * 300);
                $currentTime      = date('H:i', $currentTimestamp);

                $labels[] = ($i % 6 === 0) ? $currentTime : '';
                $times[]  = $currentTime;

                $highData[] = $highMap[$currentTime] ?? null;
                $lowData[]  = $lowMap[$currentTime] ?? null;
                $maxData[]  = $maxMap[$currentTime] ?? null;
            }

            return $this->response->setJSON([
                'title'      => 'Temperature',
                'chart_type' => 'line',
                'type'       => 'line',
                'labels'     => $labels,
                'times'      => $times,
                'unit_label' => '°C',
                'datasets'   => [
                    [
                        'label' => 'Highest',
                        'data'  => $highData,
                        'color' => '#EF4444'
                    ],
                    [
                        'label' => 'Lowest',
                        'data'  => $lowData,
                        'color' => '#3B82F6'
                    ],
                    [
                        'label' => 'Maximum',
                        'data'  => $maxData,
                        'color' => '#F59E0B'
                    ],
                ]
            ]);
        } elseif ($period === 'monthly') {

            $labels = [];
            $times  = [];

            $highData = [];
            $lowData  = [];
            $maxData  = [];

            $totalDay = date('t', strtotime($month . '-01'));
            $today    = date('Y-m-d');

            $result = $this->energy
                ->reportBatteryByMonth($month, 'Temperature', $sn)
                ->getResultArray();

            $highTmp = [];
            $lowTmp  = [];
            $maxTmp  = [];

            foreach ($result as $row) {
                $tgl = date('Y-m-d', strtotime($row['created_at']));

                if ((float) $row['high'] > 0) {
                    $highTmp[$tgl][] = (float) $row['high'];
                }

                if ((float) $row['low'] > 0) {
                    $lowTmp[$tgl][] = (float) $row['low'];
                }

                if ((float) $row['maxi'] > 0) {
                    $maxTmp[$tgl][] = (float) $row['maxi'];
                }
            }

            $highAvgMap = [];
            $lowAvgMap  = [];
            $maxAvgMap  = [];

            foreach ($highTmp as $tgl => $values) {
                $highAvgMap[$tgl] = array_sum($values) / count($values);
            }

            foreach ($lowTmp as $tgl => $values) {
                $lowAvgMap[$tgl] = array_sum($values) / count($values);
            }

            foreach ($maxTmp as $tgl => $values) {
                $maxAvgMap[$tgl] = array_sum($values) / count($values);
            }

            for ($day = 1; $day <= $totalDay; $day++) {

                $tgl = sprintf('%s-%02d', $month, $day);

                $labels[] = (string) $day;
                $times[]  = $tgl;

                $highData[] = ($tgl <= $today) ? round($highAvgMap[$tgl] ?? 0, 2) : null;
                $lowData[]  = ($tgl <= $today) ? round($lowAvgMap[$tgl] ?? 0, 2) : null;
                $maxData[]  = ($tgl <= $today) ? round($maxAvgMap[$tgl] ?? 0, 2) : null;
            }

            return $this->response->setJSON([
                'title'      => 'Temperature',
                'chart_type' => 'line',
                'type'       => 'line',
                'unit_label' => '°C',
                'labels'     => $labels,
                'times'      => $times,
                'datasets'   => [
                    [
                        'label' => 'Highest',
                        'data'  => $highData,
                        'color' => '#EF4444'
                    ],
                    [
                        'label' => 'Lowest',
                        'data'  => $lowData,
                        'color' => '#3B82F6'
                    ],
                    [
                        'label' => 'Maximum',
                        'data'  => $maxData,
                        'color' => '#F59E0B'
                    ],
                ]
            ]);
        }
    }

    // Data Logger
    public function detail_logger($url_akses = null, $id_device = null, $action = null)
    {
        $data['title'] = 'CORE';
        $data['side_title'] = $url_akses;
        $data['subtitle'] = 'System Analysis';
        $data['url_akses'] = $url_akses;
        $decrypt_id_device = decrypt_url($id_device);
        $get_device = $this->dbsmart->table('tb_devices')
            ->where('id_device', $decrypt_id_device)->get()->getRowArray();
        $sn = $get_device['sn'];
        $data['sn'] = $sn;
        $data['get_device'] = $get_device;
        $data['breadcrumb_child'] = 'Data Logger ' . $get_device['asset_id'];


        if ($action == '2') {
            $data['no'] = 2;
            $start = $this->request->getGet('start_year');
            $end   = $this->request->getGet('end_year');
            $data['filter'] = [
                'start_date' => $start,
                'end_date'   => $end
            ];
            $data['data_alarm'] = $this->energy->getAlarmAssetData($url_akses, $sn, $start, $end)->getResultArray();
        } elseif ($action == '3') {
            $data['no'] = 3;
        } else {
            $data['no'] = 1;
            $data['get_data_logger'] = $this->dbload
                ->table('tb_pv_power')
                ->where('url_akses', $url_akses)
                ->orderBy('id_data', 'DESC')
                ->limit(1)
                ->get()
                ->getRowArray();
            function timezoneByUrlAkses($url_akses)
            {
                $map = [
                    'EgAczJ'         => 'Asia/Jakarta',   // Cilegon, Banten - WIB
                    'b7ZRTA'         => 'Asia/Jakarta',   // Cikande, Banten - WIB
                    'plnHambapraing' => 'Asia/Makassar',  // Sumba, NTT - WITA
                    'plnWairbleler'  => 'Asia/Makassar',  // Maumere, NTT - WITA
                    'plnWewaria'     => 'Asia/Makassar',  // Ende, NTT - WITA
                    'RLbTfs'         => 'Asia/Makassar',  // Morowali, Sulteng - WITA
                    'kja'            => 'Asia/Makassar',  // Paser, Kaltim - WITA
                    'sPSKJ2'         => 'Asia/Makassar',  // Paser, Kaltim - WITA
                ];

                return $map[$url_akses] ?? 'Asia/Jakarta';
            }

            $timezone = timezoneByUrlAkses($url_akses);
            $todaySite = (new DateTime('now', new DateTimeZone($timezone)))->format('Y-m-d');
            $status = $this->dbload
                ->table('tb_pv_power')
                ->where('url_akses', $url_akses)
                ->where('date(created_at)', $todaySite)
                ->orderBy('id_data', 'DESC')
                ->limit(1)
                ->get()
                ->getRowArray();
            $isOnline = !empty($status) && isDeviceOnlineByLastUpdate($status['created_at'], $timezone, 15);
            $data['status'] = $isOnline;
        }
        return view('site/system_analysis/asset_tracking/v_detail_logger', $data);
    }
    public function chartAssetConditionLogger()
    {
        $payload = $this->request->getJSON(true);

        $metric = $payload['metric'] ?? 'Active Power';
        $period = $payload['period'] ?? 'daily';
        $date   = $payload['date'] ?? null;
        $month  = $payload['month'] ?? null;
        $url_akses  = $payload['url_akses'] ?? null;

        switch ($metric) {

            case 'Active Power':
                return $this->activePowerLogger($period, $date, $month, $url_akses);

            default:
                return $this->response->setJSON([]);
        }
    }
    private function activePowerLogger($period, $date, $month, $url_akses)
    {
        if ($period === 'daily') {

            $labels = [];
            $times  = [];
            $data   = [];

            $startTime = strtotime('00:00');
            $endTime   = strtotime('23:55');
            $totalSlot = (($endTime - $startTime) / 300) + 1;

            // tentukan kolom power

            // ambil data DB
            $result = $this->energy
                ->reportPvPower($date, 'Active Power', $url_akses, null, null)
                ->getResultArray();

            // map per jam
            $dbMap = [];
            foreach ($result as $row) {
                $dbMap[$row['jam']] = (float) $row['power'];
            }

            // loop slot 5 menit
            for ($i = 0; $i < $totalSlot; $i++) {

                $currentTimestamp = $startTime + ($i * 300);
                $currentTime      = date('H:i', $currentTimestamp);

                $labels[] = ($i % 6 === 0) ? $currentTime : '';
                $times[]  = $currentTime;

                $data[] = $dbMap[$currentTime] ?? null;
            }

            return $this->response->setJSON([
                'title'      => 'Active Power',
                'chart_type' => 'bar',
                'type'       => 'bar',
                'labels'     => $labels,
                'times'      => $times,
                'unit_label' => 'kWh',
                'datasets'   => [[
                    'label' => 'Active Power',
                    'data'  => $data,
                    'color' => '#FDB813'
                ]]
            ]);
        } elseif ($period === 'monthly') {

            $labels = [];
            $data   = [];
            $times   = [];

            $totalDay = date('t', strtotime($month . '-01'));
            $today    = date('Y-m-d');

            // ambil data 1 bulan
            $result = $this->energy
                ->reportPvPowerMonth($month, 'Active Power', $url_akses, null, null)
                ->getResultArray();

            // group per tanggal
            $tmp = [];
            foreach ($result as $row) {

                $tgl   = date('Y-m-d', strtotime($row['created_at']));
                $value = (float) $row['power'];

                if ($value > 0) {
                    $tmp[$tgl][] = $value;
                }
            }

            // hitung average per hari
            $avgMap = [];
            foreach ($tmp as $tgl => $values) {
                $avgMap[$tgl] = array_sum($values) / count($values);
            }

            // isi chart
            for ($day = 1; $day <= $totalDay; $day++) {

                $tgl = sprintf('%s-%02d', $month, $day);

                $labels[] = (string) $day;
                $times[] =  $tgl;

                $data[] = ($tgl <= $today)
                    ? round($avgMap[$tgl] ?? 0, 2)
                    : null;
            }

            return $this->response->setJSON([
                'title'      => 'Active Power',
                'chart_type' => 'bar',
                'type'       => 'bar',
                'labels'     => $labels,
                'times'     => $times,
                'unit_label' => 'kWh',
                'datasets'   => [[
                    'label' => 'Active Power (Avg)',
                    'data'  => $data,
                    'color' => '#FDB813'
                ]]
            ]);
        }
    }

    public function reportDcStringDaily($date, $sn)
    {
        $date_next = date('Y-m-d', strtotime($date . ' +1 day'));

        return $this->dbstring->query("
        SELECT string_name, pv_current, pv_voltage, created_at
        FROM tb_pv_string
        WHERE created_at >= '$date 00:00:00'
          AND created_at < '$date_next 00:00:00'
          AND sn = '$sn'
          AND string_name LIKE 'PV%'
        ORDER BY created_at ASC, string_name ASC
    ");
    }

    public function reportDcStringMonth($month, $sn)
    {
        return $this->dbstring->query("
        SELECT string_name, pv_current, pv_voltage, created_at,
               DATE_FORMAT(created_at,'%Y-%m-%d') AS tgl
        FROM tb_pv_string
        WHERE DATE_FORMAT(created_at,'%Y-%m') = '$month'
          AND sn = '$sn'
          AND string_name LIKE 'PV%'
        ORDER BY created_at ASC, string_name ASC
    ");
    }


    //   public function addDevice($url_akses = null)
    //     {
    //         $idCluster = $this->request->getPost('id_cluster');
    //         $capacity  = $this->request->getPost('capacity');

    //         $data = [
    //             'asset_id'             => $this->request->getPost('asset_id'),
    //             'kode_project'         => $url_akses,
    //             'device_type'          => $this->request->getPost('device_type'),
    //             'device_name'          => $this->request->getPost('device_name'),
    //             'brand'                => $this->request->getPost('brand'),
    //             'device_model'         => $this->request->getPost('device_model'),
    //             'sn'                   => $this->request->getPost('sn'),
    //             'operation_start_time' => $this->request->getPost('operation_start_time'),
    //             'warranty'             => $this->request->getPost('warranty'),
    //             'warranty_number'      => $this->request->getPost('warranty_number'),
    //             'inverter_active'      => '1',
    //             'capacity'             => ($capacity !== null && $capacity !== '') ? (int) $capacity : null,
    //             'id_cluster'           => $idCluster !== '' ? (int) $idCluster : null,
    //         ];

    //         $insert = $this->dbsmart->table('tb_devices')->insert($data);

    //         if ($insert) {
    //             session()->setFlashdata(
    //                 'messageAlert',
    //                 $this->messageAlert('success', 'Asset successfully added')
    //             );
    //         } else {
    //             session()->setFlashdata(
    //                 'messageAlert',
    //                 $this->messageAlert('error', 'Failed to add asset')
    //             );
    //         }

    //         return redirect()->back();
    //     }

    public function addDevice($url_akses = null)
    {
        $idCluster = $this->request->getPost('id_cluster');
        $capacity  = $this->request->getPost('capacity');

        $data = [
            'asset_id'             => $this->request->getPost('asset_id'),
            'kode_project'         => $url_akses,
            'device_type'          => $this->request->getPost('device_type'),
            'device_name'          => $this->request->getPost('device_name'),
            'brand'                => $this->request->getPost('brand'),
            'device_model'         => $this->request->getPost('device_model'),
            'sn'                   => $this->request->getPost('sn'),
            'operation_start_time' => $this->request->getPost('operation_start_time'),
            'warranty'             => $this->request->getPost('warranty'),
            'warranty_number'      => $this->request->getPost('warranty_number'),
            'inverter_active'      => 1,

            'capacity' => ($capacity !== null && $capacity !== '')
                ? (int) $capacity
                : null,

            'id_cluster' => ($idCluster !== null && $idCluster !== '')
                ? (int) $idCluster
                : null,
        ];

        $insert = $this->dbsmart
            ->table('tb_devices')
            ->insert($data);

        if ($insert) {
            session()->setFlashdata(
                'messageAlert',
                $this->messageAlert('success', 'Asset successfully added')
            );
        } else {
            session()->setFlashdata(
                'messageAlert',
                $this->messageAlert('error', 'Failed to add asset')
            );
        }

        return redirect()->back();
    }

    // public function deleteasset($url_akses = null, $id_device = null)
    // {
    //     $id_device = decrypt_url($id_device);

    //     if (!$id_device) {
    //         session()->setFlashdata(
    //             'messageAlert',
    //             $this->messageAlert('error', 'Invalid asset data')
    //         );

    //         return redirect()->back();
    //     }

    //     $delete = $this->dbsmart->table('tb_devices')
    //         ->where('id_device', $id_device)
    //         ->where('kode_project', $url_akses)
    //         ->delete();

    //     if ($delete) {
    //         session()->setFlashdata(
    //             'messageAlert',
    //             $this->messageAlert('success', 'Asset successfully deleted')
    //         );
    //     } else {
    //         session()->setFlashdata(
    //             'messageAlert',
    //             $this->messageAlert('error', 'Failed to delete asset')
    //         );
    //     }

    //     return redirect()->to(base_url('site/analysis/assettracking/' . $url_akses));
    // }

    public function deleteasset($url_akses = null, $id_device = null)
    {
        $id_device = decrypt_url($id_device);

        if (!$id_device) {
            session()->setFlashdata(
                'messageAlert',
                $this->messageAlert('error', 'Invalid asset data')
            );

            return redirect()->back();
        }

        $update = $this->dbsmart->table('tb_devices')
            ->where('id_device', $id_device)
            ->where('kode_project', $url_akses)
            ->update([
                'inverter_active' => 2,
            ]);

        if ($update) {
            session()->setFlashdata(
                'messageAlert',
                $this->messageAlert('success', 'Asset successfully deleted')
            );
        } else {
            session()->setFlashdata(
                'messageAlert',
                $this->messageAlert('error', 'Failed to delete asset')
            );
        }

        return redirect()->to(
            base_url('site/analysis/assettracking/' . $url_akses)
        );
    }

    // public function editasset($url_akses = null, $id_device = null)
    // {
    //     $id_device = decrypt_url($id_device);

    //     if (!$id_device) {
    //         session()->setFlashdata(
    //             'messageAlert',
    //             $this->messageAlert('error', 'Invalid asset data')
    //         );

    //         return redirect()->back();
    //     }

    //     $data = [
    //         'asset_id'             => $this->request->getPost('asset_id'),
    //         'device_type'          => $this->request->getPost('device_type'),
    //         'device_name'          => $this->request->getPost('device_name'),
    //         'brand'                => $this->request->getPost('brand'),
    //         'device_model'         => $this->request->getPost('device_model'),
    //         'sn'                   => $this->request->getPost('sn'),
    //         'operation_start_time' => $this->request->getPost('operation_start_time'),
    //         'warranty'             => $this->request->getPost('warranty'),
    //         'warranty_number'      => $this->request->getPost('warranty_number'),
    //     ];

    //     $update = $this->dbsmart->table('tb_devices')
    //         ->where('id_device', $id_device)
    //         ->where('kode_project', $url_akses)
    //         ->update($data);

    //     if ($update) {
    //         session()->setFlashdata(
    //             'messageAlert',
    //             $this->messageAlert('success', 'Asset successfully updated')
    //         );
    //     } else {
    //         session()->setFlashdata(
    //             'messageAlert',
    //             $this->messageAlert('error', 'Failed to update asset')
    //         );
    //     }

    //     return redirect()->back();
    // }

    public function editasset($url_akses = null, $id_device = null)
    {
        $id_device = decrypt_url($id_device);

        if (!$id_device) {
            session()->setFlashdata(
                'messageAlert',
                $this->messageAlert('error', 'Invalid asset data')
            );

            return redirect()->back();
        }

        $capacity = $this->request->getPost('capacity');

        $data = [
            'asset_id'             => $this->request->getPost('asset_id'),
            'device_type'          => $this->request->getPost('device_type'),
            'device_name'          => $this->request->getPost('device_name'),
            'brand'                => $this->request->getPost('brand'),
            'device_model'         => $this->request->getPost('device_model'),
            'sn'                   => $this->request->getPost('sn'),
            'operation_start_time' => $this->request->getPost('operation_start_time'),
            'warranty'             => $this->request->getPost('warranty'),
            'warranty_number'      => $this->request->getPost('warranty_number'),
        ];

        // Capacity hanya di-update jika input tersedia.
        if ($capacity !== null && $capacity !== '') {
            $data['capacity'] = (int) $capacity;
        }

        $update = $this->dbsmart->table('tb_devices')
            ->where('id_device', $id_device)
            ->where('kode_project', $url_akses)
            ->update($data);

        if ($update) {
            session()->setFlashdata(
                'messageAlert',
                $this->messageAlert('success', 'Asset successfully updated')
            );
        } else {
            session()->setFlashdata(
                'messageAlert',
                $this->messageAlert('error', 'Failed to update asset')
            );
        }

        return redirect()->back();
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
