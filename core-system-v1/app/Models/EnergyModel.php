<?php

namespace App\Models;

use CodeIgniter\Model;
use Config\Database;

class EnergyModel extends Model
{

    protected $dbmeter;
    protected $dbsmart;
    protected $dbalarm;
    protected $dbload;
    protected $dbbattery;
    protected $dbdg;
    protected $dbstring;
    protected $inverter_v3;
    protected $Projectmodel;


    public function __construct()
    {
        parent::__construct();
        $this->dbmeter = Database::connect('database_meter');
        $this->dbsmart = Database::connect('database_smart');
        $this->dbalarm = Database::connect('database_alarm');
        $this->dbload = Database::connect('database_load');
        $this->dbbattery = Database::connect('database_battery');
        $this->dbdg = Database::connect('database_dg');
        $this->dbstring = Database::connect('database_string');
        $this->inverter_v3 = Database::connect('inverter_v3');
        $this->Projectmodel = new ProjectModel();
    }

    private $volexCluster;
    public function forVolexCluster(int $cluster): self
    {
        if (!in_array($cluster, [14, 15], true)) {
            throw new \InvalidArgumentException('Invalid Volex cluster');
        }

        $model = clone $this;
        $model->volexCluster = $cluster;
        return $model;
    }

    private function filterSensor($builder, $url, $cluster = null): void
    {
        if ($url !== '3huKI9') {
            $builder->where('url_akses', $url);
            return;
        }

        // Sensor MAC identifies each building across the Volex URL migration.
        $builder->whereIn('url_akses', ['3huKI9', '3huKI8']);

        $deviceQuery = $this->dbsmart->table('tb_devices')
            ->select('sn')
            ->where('kode_project', $url);

        $idCluster = $cluster ?? $this->volexCluster;
        if (in_array((string) $idCluster, ['14', '15'], true)) {
            $idCluster = (int) $idCluster;
            $deviceQuery->where('id_cluster', $idCluster);
        }

        $devices = $deviceQuery->get()->getResultArray();
        $serialNumbers = array_values(array_unique(array_filter(array_map(
            static function (array $device): string {
                return trim((string) ($device['sn'] ?? ''));
            },
            $devices
        ))));

        // Avoid returning readings from every sensor when this cluster has
        // no registered device serial number.
        if ($serialNumbers === []) {
            $builder->where('mac_address', '__no_registered_volex_sensor__');
            return;
        }

        $builder->whereIn('mac_address', $serialNumbers);
    }

    private function filterVolexCluster($builder, $url, $cluster = null): void
    {
        $id = $this->volexCluster ?? $cluster;
        if ($url === '3huKI9' && in_array((string) $id, ['14', '15'], true)) {
            $builder->where('id_cluster', $id);
        }
    }

    private function summaryTable($url, $cluster)
    {
        $builder = $this->db->table('tb_summary_energy');
        $this->filterVolexCluster($builder, $url, $cluster);
        return $builder;
    }

    // public function realEnergyRealtime($url, $year = null, $id_cluster = null)
    // {
    //     $year = $year ?? date('Y');

    //     // filter cluster (sama seperti versi bulanan)
    //     $clusterWhere = '';
    //     $params = [$url, $year];

    //     if ($id_cluster !== 'all' && $id_cluster !== null) {
    //         $clusterWhere = ' AND id_cluster = ? ';
    //         $params[] = $id_cluster;
    //     }

    //     $sql = "
    //     SELECT 
    //         v.month,
    //         v.date,
    //         v.fkm_utama,
    //         v.mindt,
    //         u1.kwh_export/1000 AS first_ex,
    //         u1.kwh_import/1000 AS first_im,
    //         v.maxdt AS last_exxx,
    //         u2.kwh_export/1000 AS last_ex,
    //         u2.kwh_import/1000 AS last_im
    //     FROM (
    //         SELECT 
    //             MONTH(date) AS month,
    //             MIN(id_monitoring) AS mindt,
    //             MAX(id_monitoring) AS maxdt,
    //             MIN(date) AS date,
    //             kode_project,
    //             id_cluster,
    //             fkm_utama
    //         FROM tbl_monitoring_kwh
    //         WHERE kode_project = ?
    //           AND YEAR(date) = ?
    //           {$clusterWhere}
    //         GROUP BY MONTH(date)
    //     ) v
    //     JOIN tbl_monitoring_kwh u1 ON u1.id_monitoring = v.mindt
    //     JOIN tbl_monitoring_kwh u2 ON u2.id_monitoring = v.maxdt
    //     ORDER BY v.month ASC
    // ";

    //     return $this->dbmeter->query($sql, $params);
    // }

    public function countActiveInverter($url_akses, $cluster = null)
    {
        $builder = $this->dbsmart
            ->table('tb_devices')
            ->where('kode_project', $url_akses)
            ->where('device_type', 'Inverter')
            ->where('inverter_active', 1);
        $this->filterVolexCluster($builder, $url_akses, $cluster);
        $builder = $builder->countAllResults();
        return (int) $builder;
    }

    public function durationHoursOnGrid($date, $url)
    {
        return $this->dbalarm->query("
        SELECT created_at
        FROM tb_system_mode
        WHERE url_akses='$url'
        AND mode=3
        AND DATE(created_at)='$date'
        AND TIME(created_at) BETWEEN '06:00' AND '18:00'
    ");
    }

    public function durationHoursOffGrid($date, $url)
    {
        return $this->dbalarm->query("
        SELECT created_at
        FROM tb_system_mode
        WHERE url_akses='$url'
        AND mode=2
        AND DATE(created_at)='$date'
        AND TIME(created_at) BETWEEN '06:00' AND '18:00'
    ");
    }
    public function load($date, $id_cluster)
    {

        $query = $this->dbload->query("
        SELECT power,
               created_at,
               DATE_FORMAT(created_at, '%H:%i') AS jam
        FROM tb_load_customer
        WHERE created_at = '$date'
          AND id_cluster = '$id_cluster'
    ");

        return $query; // Query object
    }

    public function batteryPower($date, $id_cluster)
    {

        $query = $this->dbbattery->query("
        SELECT value,
               created_at,
               DATE_FORMAT(created_at, '%H:%i') AS jam
        FROM tb_power_battery
        WHERE created_at = '$date'
    ");

        return $query; // Query object
    }

    public function pvPower($date, $id_cluster)
    {

        $query = $this->dbload->query("
        SELECT power,
               created_at,
               DATE_FORMAT(created_at, '%H:%i') AS jam
        FROM tb_pv_power
        WHERE created_at = '$date'
          AND id_cluster = '$id_cluster'
    ");

        return $query; // Query object
    }

    public function dg1Power($url, $date)
    {
        $query = $this->dbdg->query("
        SELECT power,
               created_at,
               DATE_FORMAT(created_at, '%H:%i') AS jam
        FROM tb_dg1
        WHERE url_akses = '$url'
          AND created_at = '$date'
    ");

        return $query; // Query object
    }

    public function dg2Power($url, $date)
    {

        $query = $this->dbdg->query("
        SELECT power,
               created_at,
               DATE_FORMAT(created_at, '%H:%i') AS jam
        FROM tb_dg2
        WHERE url_akses = '$url'
          AND created_at = '$date'
    ");

        return $query; // Query object
    }

    public function realEnergyRealtime($url = null, $year = null, $id_cluster = null)
    {
        $year = $year ?? date('Y');

        // Inisialisasi parameter dan filter
        $params = [];
        $urlWhere = '';

        // Filter URL / Kode Project
        if ($url !== 'all' && $url !== null) {
            $urlWhere = ' AND kode_project = ? ';
            $params[] = $url;
        }

        // Filter Tahun (selalu ada)
        $params[] = $year;

        // Filter Cluster
        $clusterWhere = '';
        if ($id_cluster !== 'all' && $id_cluster !== null) {
            $clusterWhere = ' AND id_cluster = ? ';
            $params[] = $id_cluster;
        }

        $sql = "
        SELECT 
            v.month,
            v.date,
            v.fkm_utama,
            v.mindt,
            u1.kwh_export/1000 AS first_ex,
            u1.kwh_import/1000 AS first_im,
            v.maxdt AS last_exxx,
            u2.kwh_export/1000 AS last_ex,
            u2.kwh_import/1000 AS last_im
        FROM (
            SELECT 
                MONTH(date) AS month,
                MIN(id_monitoring) AS mindt,
                MAX(id_monitoring) AS maxdt,
                MIN(date) AS date,
                kode_project,
                id_cluster,
                fkm_utama
            FROM tbl_monitoring_kwh
            WHERE 1=1 
              $urlWhere
              AND YEAR(date) = ?
              $clusterWhere
            GROUP BY MONTH(date)
        ) v
        JOIN tbl_monitoring_kwh u1 ON u1.id_monitoring = v.mindt
        JOIN tbl_monitoring_kwh u2 ON u2.id_monitoring = v.maxdt
        ORDER BY v.month ASC
    ";

        return $this->dbmeter->query($sql, $params);
    }

    // Di EnergyModel.php
    public function getEnergyMonthlyList($url, $year, $id_cluster)
    {
        $params = [$url, $year, $id_cluster];

        // Kita gunakan GROUP BY date agar presisi harian sama dengan model Monthly
        $sql = "
            SELECT 
                v.month,
                v.date,
                v.fkm_utama,
                u1.kwh_export/1000 AS first_ex,
                u1.kwh_import/1000 AS first_im,
                u2.kwh_export/1000 AS last_ex,
                u2.kwh_import/1000 AS last_im
            FROM (
                SELECT 
                    MONTH(date) AS month,
                    date,
                    MIN(id_monitoring) AS mindt,
                    MAX(id_monitoring) AS maxdt,
                    fkm_utama
                FROM tbl_monitoring_kwh
                WHERE kode_project = ? 
                  AND YEAR(date) = ?
                  AND id_cluster = ?
                GROUP BY date -- INI KUNCINYA: Harus Group By Date agar sama dengan Monthly
            ) v
            JOIN tbl_monitoring_kwh u1 ON u1.id_monitoring = v.mindt
            JOIN tbl_monitoring_kwh u2 ON u2.id_monitoring = v.maxdt
            ORDER BY v.date ASC
        ";

        return $this->dbmeter->query($sql, $params)->getResultArray();
    }

    // public function realEnergyRealtimeThisMonth($url, $year = null, $id_cluster = NULL)
    // {
    //     if ($id_cluster != 'all' && $id_cluster != NULL) {
    //         $data = explode('-', $year);
    //         $year = $data[0];
    //         $month = $data[1];
    //         // 			echo $month; die;
    //         $query = $this->dbmeter->query(
    //             "SELECT v.id_cluster, v.month,v.date,v.fkm_utama, v.fkm_pembanding,
    // v.mindt,
    // u1.kwh_export/1000 AS first_ex,
    // u1.kwh_import/1000 AS first_im,
    // v.maxdt AS last_exxx,
    // u2.kwh_export/1000 AS last_ex,
    // u2.kwh_import/1000 AS last_im
    // 	FROM
    // (SELECT MONTH(DATE) AS month,
    // 		MIN(id_monitoring) mindt, MAX(id_monitoring) maxdt, date, kode_project, id_cluster, fkm_utama, fkm_pembanding,time
    // FROM tbl_monitoring_kwh WHERE kode_project ='$url' AND id_cluster='$id_cluster' AND YEAR(date) = '$year' AND MONTH(date) = '$month' GROUP BY date)  v
    // JOIN tbl_monitoring_kwh u1 ON u1.id_monitoring=v.mindt
    // JOIN tbl_monitoring_kwh u2 ON u2.id_monitoring=v.maxdt
    // WHERE YEAR(v.date) = '$year' AND v.id_cluster='$id_cluster' AND MONTH(v.date) = '$month' AND v.kode_project='$url' GROUP BY v.date"
    //         );
    //         return $query;
    //     } else {
    //         $data = explode('-', $year);
    //         $year = $data[0];
    //         $month = $data[1];
    //         // 		echo $url; die;
    //         $query = $this->dbmeter->query(
    //             "SELECT v.id_cluster, v.month,v.date,v.fkm_utama, v.fkm_pembanding,
    // v.mindt,
    // u1.kwh_export/1000 AS first_ex,
    // u1.kwh_import/1000 AS first_im,
    // v.maxdt AS last_exxx,
    // u2.kwh_export/1000 AS last_ex,
    // u2.kwh_import/1000 AS last_im
    // 	FROM
    // (SELECT MONTH(DATE) AS month,
    // 		MIN(id_monitoring) mindt, MAX(id_monitoring) maxdt, date, kode_project, id_cluster, fkm_utama, fkm_pembanding,time
    // FROM tbl_monitoring_kwh WHERE kode_project ='$url' AND YEAR(date) = '$year' AND MONTH(date) = '$month' GROUP BY date)  v
    // JOIN tbl_monitoring_kwh u1 ON u1.id_monitoring=v.mindt
    // JOIN tbl_monitoring_kwh u2 ON u2.id_monitoring=v.maxdt
    // WHERE YEAR(v.date) = '$year' AND MONTH(v.date) = '$month' AND v.kode_project='$url'"
    //         );
    //         return $query;
    //     }
    // }

    // public function realEnergyRealtimeThisMonth($url = null, $year = null, $id_cluster = NULL)
    // {
    //     // Persiapan data Year dan Month
    //     $data = explode('-', $year);
    //     $year_val = $data[0];
    //     $month_val = $data[1];

    //     // Filter untuk di DALAM subquery (tanpa alias v.)
    //     $url_filter_sub = "";
    //     $cluster_filter_sub = "";

    //     // Filter untuk di LUAR subquery (menggunakan alias v.)
    //     $url_filter_outer = "";
    //     $cluster_filter_outer = "";

    //     if ($url !== null && $url !== 'all') {
    //         $url_filter_sub = " AND kode_project = '$url'";
    //         $url_filter_outer = " AND v.kode_project = '$url'";
    //     }

    //     if ($id_cluster !== 'all' && $id_cluster !== NULL) {
    //         $cluster_filter_sub = " AND id_cluster = '$id_cluster'";
    //         $cluster_filter_outer = " AND v.id_cluster = '$id_cluster'";
    //     }

    //     $sql = "SELECT v.id_cluster, v.month, v.date, v.fkm_utama, v.fkm_pembanding,
    //               v.mindt,
    //               u1.kwh_export/1000 AS first_ex,
    //               u1.kwh_import/1000 AS first_im,
    //               v.maxdt AS last_exxx,
    //               u2.kwh_export/1000 AS last_ex,
    //               u2.kwh_import/1000 AS last_im
    //         FROM
    //         (
    //             SELECT MONTH(DATE) AS month,
    //                   MIN(id_monitoring) mindt, 
    //                   MAX(id_monitoring) maxdt, 
    //                   date, kode_project, id_cluster, fkm_utama, fkm_pembanding, time
    //             FROM tbl_monitoring_kwh 
    //             WHERE YEAR(date) = '$year_val' 
    //             AND MONTH(date) = '$month_val' 
    //             $url_filter_sub 
    //             $cluster_filter_sub 
    //             GROUP BY date
    //         ) v
    //         JOIN tbl_monitoring_kwh u1 ON u1.id_monitoring = v.mindt
    //         JOIN tbl_monitoring_kwh u2 ON u2.id_monitoring = v.maxdt
    //         WHERE YEAR(v.date) = '$year_val' 
    //         AND MONTH(v.date) = '$month_val'
    //         $url_filter_outer 
    //         $cluster_filter_outer
    //         GROUP BY v.date";

    //     $query = $this->dbmeter->query($sql);
    //     return $query;
    // }
    public function realEnergyRealtimeThisMonth($url = null, $year = null, $id_cluster = null)
    {
        $data = explode('-', $year);
        $year_val  = $data[0];
        $month_val = $data[1];

        $startDate = $year_val . '-' . $month_val . '-01';
        $endDate   = date('Y-m-d', strtotime($startDate . ' +1 month'));

        $params = [$startDate, $endDate];
        $url_filter_sub = '';
        $cluster_filter_sub = '';
        $url_filter_outer = '';
        $cluster_filter_outer = '';

        if ($url !== null && $url !== 'all') {
            $url_filter_sub   = " AND kode_project = ?";
            $url_filter_outer = " AND v.kode_project = ?";
            $params[] = $url;
        }

        if ($id_cluster !== 'all' && $id_cluster !== null) {
            $cluster_filter_sub   = " AND id_cluster = ?";
            $cluster_filter_outer = " AND v.id_cluster = ?";
            $params[] = $id_cluster;
        }

        $sql = "SELECT 
                v.id_cluster,
                v.month,
                v.date,
                v.fkm_utama,
                v.fkm_pembanding,
                v.mindt,
                u1.kwh_export/1000 AS first_ex,
                u1.kwh_import/1000 AS first_im,
                v.maxdt AS last_exxx,
                u2.kwh_export/1000 AS last_ex,
                u2.kwh_import/1000 AS last_im
            FROM
            (
                SELECT 
                    MONTH(date) AS month,
                    MIN(id_monitoring) AS mindt,
                    MAX(id_monitoring) AS maxdt,
                    date,
                    kode_project,
                    id_cluster,
                    fkm_utama,
                    fkm_pembanding,
                    time
                FROM tbl_monitoring_kwh
                WHERE date >= ?
                  AND date < ?
                  $url_filter_sub
                  $cluster_filter_sub
                GROUP BY date
            ) v
            JOIN tbl_monitoring_kwh u1 ON u1.id_monitoring = v.mindt
            JOIN tbl_monitoring_kwh u2 ON u2.id_monitoring = v.maxdt
            WHERE 1=1
              $url_filter_outer
              $cluster_filter_outer";

        $outerParams = [];
        if ($url !== null && $url !== 'all') {
            $outerParams[] = $url;
        }
        if ($id_cluster !== 'all' && $id_cluster !== null) {
            $outerParams[] = $id_cluster;
        }

        return $this->dbmeter->query($sql, array_merge($params, $outerParams));
    }

    public function realEnergyRealtimeYearly(string $url, int $year, $id_cluster = 'all')
    {
        $start = "$year-01-01";
        $end   = "$year-12-31";

        $clusterFilter = "";
        $params = [$url, $start, $end];

        if ($id_cluster !== 'all' && $id_cluster !== null) {
            $clusterFilter = " AND id_cluster = ? ";
            $params[] = $id_cluster;
        }

        $sql = "
            SELECT 
                MONTH(v.date) AS month,
                ROUND(SUM(
                    ((u2.kwh_export - u1.kwh_export) 
                    - (u2.kwh_import - u1.kwh_import)) 
                    * v.fkm_utama
                ) / 1000, 2) AS energy
            FROM (
                SELECT 
                    DATE(date) AS date,
                    kode_project,
                    id_cluster,
                    fkm_utama,
                    MIN(id_monitoring) AS mindt,
                    MAX(id_monitoring) AS maxdt
                FROM tbl_monitoring_kwh
                WHERE kode_project = ?
                  AND date BETWEEN ? AND ?
                  $clusterFilter
                GROUP BY DATE(date)
            ) v
            JOIN tbl_monitoring_kwh u1 ON u1.id_monitoring = v.mindt
            JOIN tbl_monitoring_kwh u2 ON u2.id_monitoring = v.maxdt
            GROUP BY MONTH(v.date)
        ";

        return $this->dbmeter->query($sql, $params)->getResultArray();
    }

    // public function realEnergyRealtimeThisDay($url = null, $date, $id_cluster = null)
    // {
    //     // ==============================
    //     // BASE QUERY
    //     // ==============================
    //     $sql = "
    // SELECT 
    //     v.month,
    //     v.date,
    //     v.id_cluster,
    //     v.fkm_utama,
    //     v.created,
    //     v.mindt,
    //     u1.kwh_export / 1000 AS first_ex,
    //     u1.kwh_import / 1000 AS first_im,
    //     v.maxdt AS last_exx,
    //     u2.kwh_export / 1000 AS last_ex,
    //     u2.kwh_import / 1000 AS last_im,
    //     u2.daya_aktif / 1000 AS daya_aktif
    // FROM (
    //     SELECT 
    //         DATE AS month,
    //         MIN(id_monitoring) AS mindt,
    //         MAX(id_monitoring) AS maxdt,
    //         fkm_utama,
    //         created,
    //         date,
    //         kode_project,
    //         id_cluster,
    //         time
    //     FROM tbl_monitoring_kwh
    //     WHERE date = ?
    // ";

    //     $params = [$date];

    //     // ==============================
    //     // FILTER KODE PROJECT (OPSIONAL: jika bukan null atau 'all')
    //     // ==============================
    //     if ($url !== null && $url !== 'all') {
    //         $sql .= " AND kode_project = ? ";
    //         $params[] = $url;
    //     }

    //     // ==============================
    //     // FILTER PER CLUSTER (OPSIONAL)
    //     // ==============================
    //     if ($id_cluster !== null && $id_cluster !== 'all') {
    //         $sql .= " AND id_cluster = ? ";
    //         $params[] = $id_cluster;
    //     }

    //     // ==============================
    //     // GROUPING & OUTER QUERY
    //     // ==============================
    //     $sql .= "
    //     GROUP BY id_cluster, date
    // ) v
    // JOIN tbl_monitoring_kwh u1 ON u1.id_monitoring = v.mindt
    // JOIN tbl_monitoring_kwh u2 ON u2.id_monitoring = v.maxdt
    // WHERE v.date = ?
    // ";

    //     $params[] = $date;

    //     // Filter kode_project di outer query jika $url bukan null atau 'all'
    //     if ($url !== null && $url !== 'all') {
    //         $sql .= " AND v.kode_project = ? ";
    //         $params[] = $url;
    //     }

    //     return $this->dbmeter->query($sql, $params)->getResultArray();
    // }

    // yang benar di smart
    // public function realEnergyRealtimeThisDay($url = null, $date, $id_cluster = null)
    // {
    //     // ==============================
    //     // BASE QUERY
    //     // ==============================
    //     $sql = "
    // SELECT 
    //     v.month,
    //     v.date,
    //     v.id_cluster,
    //     v.fkm_utama,
    //     v.created,
    //     v.mindt,
    //     u1.kwh_export / 1000 AS first_ex,
    //     u1.kwh_import / 1000 AS first_im,
    //     v.maxdt AS last_exx,
    //     u2.kwh_export / 1000 AS last_ex,
    //     u2.kwh_import / 1000 AS last_im,
    //     u2.daya_aktif / 1000 AS daya_aktif
    // FROM (
    //     SELECT 
    //         DATE AS month,
    //         MIN(id_monitoring) AS mindt,
    //         MAX(id_monitoring) AS maxdt,
    //         fkm_utama,
    //         created,
    //         date,
    //         kode_project,
    //         id_cluster,
    //         time
    //     FROM tbl_monitoring_kwh
    //     WHERE date = ?
    // ";

    //     $params = [$date];

    //     // ==============================
    //     // FILTER KODE PROJECT (OPSIONAL: jika bukan null atau 'all')
    //     // ==============================
    //     if ($url !== null && $url !== 'all') {
    //         $sql .= " AND kode_project = ? ";
    //         $params[] = $url;
    //     }

    //     // ==============================
    //     // FILTER PER CLUSTER (OPSIONAL)
    //     // ==============================
    //     if ($id_cluster !== null && $id_cluster !== 'all') {
    //         $sql .= " AND id_cluster = ? ";
    //         $params[] = $id_cluster;
    //     }

    //     // ==============================
    //     // GROUPING & OUTER QUERY
    //     // ==============================
    //     $sql .= "
    //     GROUP BY id_cluster, date
    // ) v
    // JOIN tbl_monitoring_kwh u1 ON u1.id_monitoring = v.mindt
    // JOIN tbl_monitoring_kwh u2 ON u2.id_monitoring = v.maxdt
    // WHERE v.date = ?
    // ";

    //     $params[] = $date;

    //     // Filter kode_project di outer query jika $url bukan null atau 'all'
    //     if ($url !== null && $url !== 'all') {
    //         $sql .= " AND v.kode_project = ? ";
    //         $params[] = $url;
    //     }

    //     return $this->dbmeter->query($sql, $params)->getResultArray();
    // }

    public function realEnergyRealtimeThisDay($url, $date, $id_cluster = null)
    {
        // Pastikan variabel dibersihkan untuk menghindari SQL Injection manual
        // atau gunakan binding parameter ? (lebih disarankan)

        $whereSub = "WHERE date = ? AND kode_project = ?";
        $params = [$date, $url];

        if ($id_cluster !== null && $id_cluster !== 'all') {
            $whereSub .= " AND id_cluster = ?";
            $params[] = $id_cluster;
        }

        $sql = "
            SELECT 
                v.*,
                u1.kwh_export/1000 AS first_ex,
                u1.kwh_import/1000 AS first_im,
                u2.kwh_export/1000 AS last_ex,
                u2.kwh_import/1000 AS last_im
            FROM (
                SELECT 
                    MONTH(date) as month,
                    MIN(id_monitoring) as mindt, 
                    MAX(id_monitoring) as maxdt, 
                    date, 
                    id_cluster, 
                    fkm_utama,
                    kode_project -- TAMBAHKAN INI AGAR TIDAK ERROR UNKNOWN COLUMN
                FROM tbl_monitoring_kwh 
                $whereSub
                GROUP BY id_cluster, date
            ) v
            JOIN tbl_monitoring_kwh u1 ON u1.id_monitoring = v.mindt
            JOIN tbl_monitoring_kwh u2 ON u2.id_monitoring = v.maxdt
            WHERE v.date = ? AND v.kode_project = ?
        ";

        // Tambahkan parameter untuk WHERE di luar subquery
        $params[] = $date;
        $params[] = $url;

        if ($id_cluster !== null && $id_cluster !== 'all') {
            $sql .= " AND v.id_cluster = ?";
            $params[] = $id_cluster;
        }

        return $this->dbmeter->query($sql, $params)->getResultArray();
    }
    // public function realEnergyRealtimeThisDay($url, $date, $id_cluster = null)
    // {
    //     // ==============================
    //     // BASE QUERY (SAMA DENGAN QUERY BENAR)
    //     // ==============================
    //     $sql = "
    //     SELECT 
    //         v.month,
    //         v.date,
    //         v.id_cluster,
    //         v.fkm_utama,
    //         v.created,
    //         v.mindt,
    //         u1.kwh_export / 1000 AS first_ex,
    //         u1.kwh_import / 1000 AS first_im,
    //         v.maxdt AS last_exx,
    //         u2.kwh_export / 1000 AS last_ex,
    //         u2.kwh_import / 1000 AS last_im,
    //         u2.daya_aktif / 1000 AS daya_aktif
    //     FROM (
    //         SELECT 
    //             DATE AS month,
    //             MIN(id_monitoring) AS mindt,
    //             MAX(id_monitoring) AS maxdt,
    //             fkm_utama,
    //             created,
    //             date,
    //             kode_project,
    //             id_cluster,
    //             time
    //         FROM tbl_monitoring_kwh
    //         WHERE kode_project = ?
    //           AND date = ?
    // ";

    //     $params = [$url, $date];

    //     // ==============================
    //     // FILTER PER CLUSTER (OPTIONAL)
    //     // ==============================
    //     if ($id_cluster !== null && $id_cluster !== 'all') {
    //         $sql .= " AND id_cluster = ? ";
    //         $params[] = $id_cluster;
    //     }

    //     // ==============================
    //     // GROUPING & OUTER QUERY
    //     // ==============================
    //     $sql .= "
    //         GROUP BY id_cluster, date
    //     ) v
    //     JOIN tbl_monitoring_kwh u1 ON u1.id_monitoring = v.mindt
    //     JOIN tbl_monitoring_kwh u2 ON u2.id_monitoring = v.maxdt
    //     WHERE v.date = ?
    //       AND v.kode_project = ?
    // ";

    //     $params[] = $date;
    //     $params[] = $url;

    //     return $this->dbmeter->query($sql, $params)->getResultArray();
    // }

    public function realEnergyTodayByClusters($url, $id_cluster, $now)
    {
        $db = \Config\Database::connect('dbmeter');

        $query = $db->query("
        SELECT  v.month, v.date, v.fkm_utama, v.fkm_pembanding, v.created,
                v.mindt,
                u1.kwh_export/1000 AS first_ex,
                u1.kwh_import/1000 AS first_im,
                v.maxdt AS last_exx,
                u2.kwh_export/1000 AS last_ex,
                u2.kwh_import/1000 AS last_im,
                u2.daya_aktif/1000 AS daya_aktif
        FROM
            (SELECT DATE AS month, 
                    MIN(id_monitoring) mindt, 
                    MAX(id_monitoring) maxdt,
                    fkm_utama, 
                    fkm_pembanding, 
                    date, 
                    kode_project,
                    id_cluster,
                    time, 
                    created
             FROM tbl_monitoring_kwh 
             WHERE kode_project ='$url' 
               AND date='$now' 
               AND id_cluster='$id_cluster' 
             GROUP BY date
            ) v
        JOIN tbl_monitoring_kwh u1 ON u1.id_monitoring = v.mindt
        JOIN tbl_monitoring_kwh u2 ON u2.id_monitoring = v.maxdt
        WHERE v.date = ?
          AND v.kode_project = ?
    ");

        // $params[] = $date;
        $params[] = $url;

        return $this->dbmeter->query($query, $params)->getResultArray();
    }


    // public function getEnergyProductionByProjectTbsummaryenergy($url)
    // {

    //     $builder = $this->db->table('tb_summary_energy');
    //     $builder->selectSum('energy_production', 'energy_production');
    //     $builder->where('kode_project', $url);

    //     return $builder->get();
    // }

    public function getEnergyProductionByProjectTbsummaryenergy($url)
    {
        $builder = $this->db->table('tb_summary_energy');
        $builder->selectSum('energy_production', 'energy_production');
        $builder->select('created AS date');
        $builder->where('kode_project', $url);

        return $builder->get();
    }



    // public function cuaca($url, $month = null)
    // {
    //     if ($month === null) {
    //         $year  = date('Y');
    //         $month = date('m');
    //     } else {
    //         [$year, $month] = explode('-', $month);
    //     }

    //     $start = "$year-$month-01 06:00:00";
    //     $end   = date("Y-m-t", strtotime("$year-$month-01")) . " 18:59:59";

    //     return $this->db
    //         ->table('tbl_detail_cuaca')
    //         ->select("
    //         date,
    //         DATE(date) as tgl,
    //         HOUR(date) as jam,
    //         AVG(solarradiation) AS solar
    //     ")
    //         ->where('date >=', $start)
    //         ->where('date <=', $end)
    //         ->where('url_akses', $url)
    //         ->groupBy('tgl')
    //         ->groupBy('jam')
    //         ->get();
    // }


    // public function cuacaYear($url, $year)
    // {
    //     if ($year === null) {
    //         $year = date('Y');
    //     }

    //     return $this->db
    //         ->table('tbl_detail_cuaca')
    //         ->select("
    //         DATE_FORMAT(date, '%Y-%m-%d') as tgl,
    //         DATE_FORMAT(date, '%H') as jam,
    //         ROUND(AVG(solarradiation), 2) AS solar
    //     ")
    //         ->where('YEAR(date)', $year)
    //         ->where('url_akses', $url)
    //         ->where("DATE_FORMAT(date, '%H') >=", '06')
    //         ->where("DATE_FORMAT(date, '%H') <=", '17')
    //         ->groupBy("DATE_FORMAT(date, '%Y-%m-%d %H')")
    //         ->get();
    // }


    public function cuacaYear($url, $year, $cluster = null)
    {
        if ($year === null) {
            $year = date('Y');
        }

        $builder = $this->db
            ->table('tbl_detail_cuaca')
            ->select("
                DATE_FORMAT(date, '%Y-%m-%d') as tgl,
                DATE_FORMAT(date, '%H') as jam,
                ROUND(AVG(solarradiation), 2) AS solar
            ")
            ->where('YEAR(date)', $year)
            ->where("DATE_FORMAT(date, '%H') >=", '06')
            ->where("DATE_FORMAT(date, '%H') <=", '18');

        // 🔹 filter url hanya jika bukan 'all'
        if ($url !== 'all') {
            $this->filterSensor($builder, $url, $cluster);
        }

        return $builder
            ->groupBy("DATE_FORMAT(date, '%Y-%m-%d %H')")
            ->get();
    }


    public function getDailyTarget($url, $date)
    {
        $builder = $this->db->table('tbl_energy_target a')
            ->select("
            DATE(a.tahun) AS tanggal,
            SUM(a.pln_target)     AS pln_target,
            SUM(a.company_target) AS company_target,
            SUM(a.daily_target)   AS daily_target
        ")
            ->where('DATE(a.tahun)', $date);

        if ($url !== 'all') {
            $builder->where('a.id_project', $url);
        }

        return $builder
            ->groupBy('DATE(a.tahun)')
            ->get()
            ->getResultArray();
    }




    // public function targetMonth($url, $month)
    // {
    //     $db = \Config\Database::connect();

    //     $sql = "
    //     SELECT tahun, company_target, pln_target
    //     FROM tbl_energy_target
    //     WHERE id_project = ?
    //       AND DATE_FORMAT(tahun, '%Y-%m') = ?
    // ";

    //     return $db->query($sql, [$url, $month])->getResultArray();
    // }

    public function targetMonth($url, $month)
    {
        $db = \Config\Database::connect();

        $sql = "
            SELECT tahun, company_target, pln_target
            FROM tbl_energy_target
            WHERE DATE_FORMAT(tahun, '%Y-%m') = ?
        ";

        $params = [$month];

        // 🔹 filter project hanya jika bukan 'all'
        if ($url !== 'all') {
            $sql .= " AND id_project = ?";
            $params[] = $url;
        }

        return $db->query($sql, $params)->getResultArray();
    }



    // public function targetYear($url, $year)
    // {
    //     $sql = "
    //     SELECT 
    //         SUM(company_target) AS company_target,
    //         SUM(pln_target) AS pln_target,
    //         MONTH(tahun) AS month
    //     FROM tbl_energy_target
    //     WHERE id_project = ?
    //       AND DATE_FORMAT(tahun, '%Y') = ?
    //     GROUP BY MONTH(tahun)
    // ";

    //     $query = $this->db->query($sql, [$url, $year]);

    //     return $query->getResultArray();
    // }


    public function targetYear($url, $year)
    {
        $sql = "
            SELECT 
                SUM(company_target) AS company_target,
                SUM(pln_target) AS pln_target,
                MONTH(tahun) AS month
            FROM tbl_energy_target
            WHERE DATE_FORMAT(tahun, '%Y') = ?
        ";

        $params = [$year];

        // 🔹 filter project hanya jika bukan 'all'
        if ($url !== 'all') {
            $sql .= " AND id_project = ?";
            $params[] = $url;
        }

        $sql .= " GROUP BY MONTH(tahun)";

        return $this->db->query($sql, $params)->getResultArray();
    }


    public function summaryExport($url, $date)
    {
        return $this->db->table('tb_summary_export')
            ->where('kode_project', $url)
            ->where('date', $date)
            ->get();
    }

    public function getMeter($url, $date)
    {
        return $this->dbmeter->table('tbl_monitoring_kwh')
            ->select('kwh_export, created, created_minute')
            ->where('kode_project', $url)
            ->where('created_minute', $date)
            ->get();
    }


    // public function cuacaToday($url, $today)
    // {
    //     $builder = $this->db->table('tbl_detail_cuaca');

    //     $builder->select("DATE_FORMAT(date, '%Y-%m-%d') as tgl, DATE_FORMAT(date, '%H') as jam, AVG(solarradiation) as solar")
    //         ->where('date_new', $today)
    //         ->where('url_akses', $url)
    //         ->where("DATE_FORMAT(date, '%H') >= '06'")
    //         ->where("DATE_FORMAT(date, '%H') <= '17'")
    //         ->groupBy("DATE_FORMAT(date, '%Y-%m-%d %H')");

    //     $query = $builder->get();

    //     return $query; // atau getResultArray() kalau mau array
    // }

    public function cuacaToday($url = null, $today = null, $cluster = null)
    {
        // Default ke tanggal hari ini jika $today null
        $today = $today ?? date('Y-m-d');

        $builder = $this->db->table('tbl_detail_cuaca');

        $builder->select("DATE_FORMAT(date, '%Y-%m-%d') as tgl, DATE_FORMAT(date, '%H') as jam, AVG(solarradiation) as solar")
            ->where('date_new', $today)
            ->where("DATE_FORMAT(date, '%H') >= '06'")
            ->where("DATE_FORMAT(date, '%H') <= '17'");

        // Logika Filter url_akses: dilewati jika null atau 'all'
        if ($url !== null && $url !== 'all') {
            $this->filterSensor($builder, $url, $cluster);
        }

        $builder->groupBy("DATE_FORMAT(date, '%Y-%m-%d %H')");

        $query = $builder->get();

        return $query;
    }

    // public function cuacaToday($url, $today)
    // {
    //     $builder = $this->db->table('tbl_detail_cuaca');

    //     $builder->select("DATE_FORMAT(date, '%Y-%m-%d') as tgl, DATE_FORMAT(date, '%H') as jam, AVG(solarradiation) as solar")
    //         ->where('date_new', $today)
    //         ->where('url_akses', $url)
    //         ->where("DATE_FORMAT(date, '%H') >= '06'")
    //         ->where("DATE_FORMAT(date, '%H') <= '17'")
    //         ->groupBy("tgl, jam"); // gunakan alias

    //     $query = $builder->get();

    //     return $query; // supaya langsung array
    // }



    // public function realEnergyByDailyRealtimeMinute($url, $now, $id_cluster = null)
    // {
    //     // ============================
    //     // SUBQUERY: ambil MIN & MAX per jam
    //     // ============================
    //     $sub = $this->dbmeter->table('tbl_monitoring_kwh')
    //         ->select('DATE(created) AS month, MIN(id_monitoring) AS mindt, MAX(id_monitoring) AS maxdt, date, time, kode_project, id_monitoring, id_cluster', false)
    //         ->where('kode_project', $url)
    //         ->where('date', $now);

    //     if ($id_cluster && $id_cluster !== 'all') {
    //         $sub->where('id_cluster', $id_cluster);
    //     }

    //     $sub->groupBy('hour(created), day(created)');
    //     $subQuery = $sub->getCompiledSelect(false); // false → jangan auto-wrap

    //     // ============================
    //     // QUERY UTAMA: JOIN METER START & END
    //     // ============================
    //     $builder = $this->dbmeter->table("($subQuery) v")
    //         ->select("
    //         v.month,
    //         v.date,
    //         v.time,
    //         v.mindt,
    //         u1.kwh_export / 1000 AS first_ex,
    //         u1.kwh_import / 1000 AS first_im,
    //         v.maxdt AS last_exx,
    //         u2.kwh_export / 1000 AS last_ex,
    //         u2.fkm_utama,
    //         u2.kwh_import / 1000 AS last_im
    //     ", false) // <-- penting, false supaya ekspresi tidak di-escape
    //         ->join('tbl_monitoring_kwh u1', 'u1.id_monitoring = v.mindt')
    //         ->join('tbl_monitoring_kwh u2', 'u2.id_monitoring = v.maxdt')
    //         ->where('v.date', $now)
    //         ->where('v.kode_project', $url);

    //     if ($id_cluster && $id_cluster !== 'all') {
    //         $builder->where('v.id_cluster', $id_cluster);
    //     }

    //     return $builder->get()->getResultArray();
    // }

    // public function realEnergyByDailyRealtimeMinute($url = null, $now = null, $id_cluster = null)
    // {
    //     // Default tanggal hari ini jika null
    //     $now = $now ?? date('Y-m-d');

    //     // ============================
    //     // SUBQUERY: ambil MIN & MAX per jam
    //     // ============================
    //     $sub = $this->dbmeter->table('tbl_monitoring_kwh')
    //         ->select('DATE(created) AS month, MIN(id_monitoring) AS mindt, MAX(id_monitoring) AS maxdt, date, time, kode_project, id_monitoring, id_cluster', false);

    //     // Filter URL di Subquery
    //     if ($url !== null && $url !== 'all') {
    //         $sub->where('kode_project', $url);
    //     }

    //     $sub->where('date', $now);

    //     if ($id_cluster && $id_cluster !== 'all') {
    //         $sub->where('id_cluster', $id_cluster);
    //     }

    //     $sub->groupBy('hour(created), day(created)');
    //     $subQuery = $sub->getCompiledSelect(false); 

    //     // ============================
    //     // QUERY UTAMA: JOIN METER START & END
    //     // ============================
    //     $builder = $this->dbmeter->table("($subQuery) v")
    //         ->select("
    //             v.month,
    //             v.date,
    //             v.time,
    //             v.mindt,
    //             u1.kwh_export / 1000 AS first_ex,
    //             u1.kwh_import / 1000 AS first_im,
    //             v.maxdt AS last_exx,
    //             u2.kwh_export / 1000 AS last_ex,
    //             u2.fkm_utama,
    //             u2.kwh_import / 1000 AS last_im
    //         ", false)
    //         ->join('tbl_monitoring_kwh u1', 'u1.id_monitoring = v.mindt')
    //         ->join('tbl_monitoring_kwh u2', 'u2.id_monitoring = v.maxdt')
    //         ->where('v.date', $now);

    //     // Filter URL di Query Utama (untuk konsistensi hasil join)
    //     if ($url !== null && $url !== 'all') {
    //         $builder->where('v.kode_project', $url);
    //     }

    //     if ($id_cluster && $id_cluster !== 'all') {
    //         $builder->where('v.id_cluster', $id_cluster);
    //     }

    //     return $builder->get()->getResultArray();
    // }

    public function realEnergyByDailyRealtimeMinute($url = null, $now = null, $id_cluster = null)
    {
        $now = $now ?? date('Y-m-d');

        // ============================
        // SUBQUERY: ambil id_monitoring dari record TERAWAL & TERAKHIR
        // berdasarkan urutan waktu (created), bukan urutan ID
        // ============================
        $sub = $this->dbmeter->table('tbl_monitoring_kwh')
            ->select("
                DATE(created) AS month,
                SUBSTRING_INDEX(SUBSTRING_INDEX(GROUP_CONCAT(id_monitoring ORDER BY created ASC, id_monitoring ASC), ',', 1), ',', -1) AS mindt,
                SUBSTRING_INDEX(SUBSTRING_INDEX(GROUP_CONCAT(id_monitoring ORDER BY created DESC, id_monitoring DESC), ',', 1), ',', -1) AS maxdt,
                date, time, kode_project, id_cluster
            ", false);

        if ($url !== null && $url !== 'all') {
            $sub->where('kode_project', $url);
        }

        $sub->where('date', $now);

        if ($id_cluster && $id_cluster !== 'all') {
            $sub->where('id_cluster', $id_cluster);
        }

        $sub->groupBy('hour(created), day(created), id_cluster'); // 🔥 tambahkan id_cluster biar tidak campur antar cluster
        $subQuery = $sub->getCompiledSelect(false);

        // ============================
        // QUERY UTAMA: tetap JOIN via id_monitoring (unique, aman)
        // ============================
        $builder = $this->dbmeter->table("($subQuery) v")
            ->select("
                v.month,
                v.date,
                v.time,
                v.mindt,
                u1.kwh_export / 1000 AS first_ex,
                u1.kwh_import / 1000 AS first_im,
                v.maxdt AS last_exx,
                u2.kwh_export / 1000 AS last_ex,
                u2.fkm_utama,
                u2.kwh_import / 1000 AS last_im
            ", false)
            ->join('tbl_monitoring_kwh u1', 'u1.id_monitoring = v.mindt')
            ->join('tbl_monitoring_kwh u2', 'u2.id_monitoring = v.maxdt')
            ->where('v.date', $now);

        if ($url !== null && $url !== 'all') {
            $builder->where('v.kode_project', $url);
        }

        if ($id_cluster && $id_cluster !== 'all') {
            $builder->where('v.id_cluster', $id_cluster);
        }

        return $builder->get()->getResultArray();
    }


    // public function TripDailyCategory($url, $filter_date = null, $type = null)
    // {
    //     $filter_date = $filter_date ?? date('Y-m-d');

    //     return $this->db->table('tb_trip')
    //         ->select('ROUND(SUM(TIME_TO_SEC(hours)) / 3600, 2) AS total')
    //         ->where('url_akses', $url)
    //         ->where('DATE(date)', $filter_date)
    //         ->where('type', $type)
    //         ->where('category', 'PLN')
    //         ->get()
    //         ->getRowArray(); // ⬅️ PENTING
    // }

    public function TripDailyCategory($url = null, $filter_date = null, $type = null)
    {
        $filter_date = $filter_date ?? date('Y-m-d');

        $builder = $this->db->table('tb_trip')
            ->select('ROUND(SUM(TIME_TO_SEC(hours)) / 3600, 2) AS total');

        // Filter url_akses jika bukan null dan bukan 'all'
        if ($url !== null && $url !== 'all') {
            $builder->where('url_akses', $url);
        }
        $this->filterVolexCluster($builder, $url);
        return $builder->where('DATE(date)', $filter_date)
            ->where('type', $type)
            ->where('category', 'PLN')
            ->get()
            ->getRowArray();
    }

    public function TripDaysCategory($url, $filter_date = null, $type = null)
    {
        $filter_date = $filter_date ?? date('Y-m-d');

        $clusterWhere = $url === '3huKI9' && $this->volexCluster !== null
            ? ' AND id_cluster = ' . (int) $this->volexCluster : '';
        $sql = "
        SELECT SUM(TIME_TO_SEC(hours)) / 3600 AS total
        FROM tb_trip
        WHERE url_akses = ? $clusterWhere
          AND DATE_FORMAT(date,'%Y-%m-%d') = ?
          AND type = ?
          AND category != 'PPA'
    ";

        $query = $this->db->query($sql, [
            $url,
            $filter_date,
            $type
        ]);

        return $query->getRowArray(); // ← hasil sama seperti CI3
    }

    public function TripDaysCategoryBulk($url, $month)
    {
        $clusterWhere = $url === '3huKI9' && $this->volexCluster !== null
            ? ' AND id_cluster = ' . (int) $this->volexCluster : '';
        $sql = "
        SELECT 
            DATE(date) AS day,
            type,
            ROUND(SUM(TIME_TO_SEC(hours)) / 3600, 2) AS total
        FROM tb_trip
        WHERE url_akses = ? $clusterWhere
          AND date >= ?
          AND date < DATE_ADD(?, INTERVAL 1 MONTH)
          AND category != 'PPA'
        GROUP BY DATE(date), type
    ";

        return $this->db->query($sql, [
            $url,
            $month . '-01',
            $month . '-01'
        ])->getResultArray();
    }


    //     public function TripMonthCategory($url, $filter_date = null, $type = null)
    //     {
    //         $query = $this->db->query("
    // SELECT ROUND(SUM(TIME_TO_SEC(hours)) / 3600, 2) AS total
    //     FROM tb_trip
    //     WHERE url_akses = ?
    //       AND DATE_FORMAT(date,'%Y-%m') = ?
    //       AND type = ?
    // ", [$url, $filter_date, $type]);

    //         return $query->getRowArray();
    //     }

    public function TripMonthCategory($url = null, $filter_date = null, $type = null)
    {
        // Jika filter_date null, default ke bulan berjalan
        $filter_date = $filter_date ?? date('Y-m');

        $params = [];
        $urlWhere = "";

        // Logika filter url_akses
        if ($url !== null && $url !== 'all') {
            $urlWhere = " AND url_akses = ? ";
            $params[] = $url;
            if ($url === '3huKI9' && $this->volexCluster !== null) {
                $urlWhere .= ' AND id_cluster = ? ';
                $params[] = $this->volexCluster;
            }
        }

        // Tambahkan sisa parameter lainnya
        $params[] = $filter_date;
        $params[] = $type;

        $sql = "
        SELECT ROUND(SUM(TIME_TO_SEC(hours)) / 3600, 2) AS total
        FROM tb_trip
        WHERE 1=1
          $urlWhere
          AND DATE_FORMAT(date,'%Y-%m') = ?
          AND type = ? AND category != 'PPA'
    ";

        $query = $this->db->query($sql, $params);
        return $query->getRowArray();
    }

    // public function TripYearCategory($url, $year = null, $type = null)
    // {
    //     $year = $year ?? date('Y');

    //     $builder = $this->db->table('tb_trip');

    //     $builder->select([
    //         'ROUND(SUM(TIME_TO_SEC(hours)) / 3600, 2) AS total',
    //         'MONTH(date) AS month',
    //         'DATE_FORMAT(date, "%Y-%m") AS month2'
    //     ], false);

    //     $builder->where('url_akses', $url);
    //     $builder->where('YEAR(date)', $year, false);
    //     $builder->where('type', $type);
    //     $builder->groupBy('MONTH(date)', false);
    //     $builder->orderBy('MONTH(date)', 'ASC', false);

    //     $query = $builder->get();

    //     return $query->getRow();
    // }

    // public function TripYearCategory($url = null, $year = null, $type = null)
    // {
    //     $year = $year ?? date('Y');

    //     $builder = $this->db->table('tb_trip');

    //     $builder->select([
    //         'ROUND(SUM(TIME_TO_SEC(hours)) / 3600, 2) AS total',
    //         'MONTH(date) AS month',
    //         'DATE_FORMAT(date, "%Y-%m") AS month2'
    //     ], false);

    //     // Filter url_akses jika bukan null dan bukan 'all'
    //     if ($url !== null && $url !== 'all') {
    //         $builder->where('url_akses', $url);
    //     }

    //     $builder->where('YEAR(date)', $year, false);
    //     $builder->where('type', $type);
    //     $builder->groupBy('MONTH(date)', false);
    //     $builder->orderBy('MONTH(date)', 'ASC', false);

    //     $query = $builder->get();

    //     // Catatan: Jika query ini mengembalikan banyak baris (satu per bulan), 
    //     // getRow() hanya akan mengambil baris pertama. 
    //     // Jika ingin semua bulan dalam setahun, gunakan getResult().
    //     return $query->getRow();
    // }

    // new update
    public function TripYearCategory($url = null, $year = null, $type = null)
    {
        $year = $year ?? date('Y');

        $builder = $this->db
            ->table('tb_trip')
            ->select(
                'ROUND(SUM(TIME_TO_SEC(hours)) / 3600, 2) AS total',
                false
            );

        if ($url !== null && $url !== 'all') {
            $builder->where('url_akses', $url);
        }
        $this->filterVolexCluster($builder, $url);
        $builder->where('YEAR(date)', $year, false);
        $builder->where('type', $type);

        // Konsisten dengan monthly
        $builder->where('category !=', 'PPA');

        $row = $builder->get()->getRow();

        return $row ?: (object) ['total' => 0];
    }


    public function TripYearCategorychart($url = null, $year = null, $type = null)
    {
        $year = $year ?? date('Y');

        $builder = $this->db->table('tb_trip');

        $builder->select([
            'ROUND(SUM(TIME_TO_SEC(hours)) / 3600, 2) AS total',
            'MONTH(date) AS month'
        ], false);

        if ($url !== null && $url !== 'all') {
            $builder->where('url_akses', $url);
        }
        $this->filterVolexCluster($builder, $url);
        $builder->where('YEAR(date)', $year, false);
        $builder->where('type', $type);
        $builder->where('category !=', 'PPA');
        $builder->groupBy('MONTH(date)', false);
        $builder->orderBy('MONTH(date)', 'ASC', false);

        return $builder->get()->getResultArray();
    }


    public function getAlarmClusterTotal($url, $type = null, $id_cluster = 'all')
    {
        $dbAlarm = \Config\Database::connect('database_alarm');

        $builder = $dbAlarm->table('tb_alarm_system a');
        // $builder->join('tb_master_alarm b', 'a.code = b.code');
        $this->joinMasterAlarmByProject($builder, $url);
        $builder->where('a.status', 0);
        $builder->where('b.is_show', 1);
        $this->filterAlarmProjects($builder, $url);

        if ($type !== null) {
            $builder->where('b.severity', $type);
        }

        if ($id_cluster !== 'all' && $id_cluster !== null) {
            $builder->where('a.id_cluster', $id_cluster);
        }

        $total = $builder->countAllResults();
        return (int) $total;
    }

    // public function getAlarmClusterTotal($url, $type = null, $id_cluster = 'all')
    // {
    //     $builder = $this->dbalarm->table('tb_alarm_system a');
    //     $builder->select('COUNT(a.id_alarm) as total');
    //     $builder->join('tb_master_alarm b', 'a.code = b.code');
    //     $builder->where('a.status', 0);
    //     $builder->where('b.is_show', 1);
    //     $builder->where('a.kode_project', $url);

    //     if ($type !== null) {
    //         $builder->where('b.severity', $type);
    //     }

    //     if ($id_cluster !== 'all') {
    //         $builder->where('a.id_cluster', $id_cluster);
    //     }

    //     $row = $builder->get()->getRowArray();

    //     return $row ?? ['total' => 0];
    // }

    public function getAlarmClusterTotalHistory($url, $id_cluster = 'all')
    {
        $builder = $this->dbalarm->table('tb_alarm_system a');
        $builder->select('a.id_alarm');
        // $builder->join('tb_master_alarm b', 'a.code = b.code');
        $this->joinMasterAlarmByProject($builder, $url);
        $builder->where('a.status', 1);
        $builder->where('b.is_show', 1);
        $this->filterAlarmProjects($builder, $url);
        if ($id_cluster !== 'all') {
            $builder->where('a.id_cluster', $id_cluster);
        }
        return $builder->countAllResults();
    }
    public function getAlarmPendingTotal($url, $type = null, $id_cluster = 'all')
    {
        $builder = $this->dbalarm->table('tb_alarm_system a');
        $builder->select('COUNT(a.id_alarm) as total');
        // $builder->join('tb_master_alarm b', 'a.code = b.code');
        $this->joinMasterAlarmByProject($builder, $url);
        $builder->where('a.status', 2);
        $builder->where('b.is_show', 1);
        $this->filterAlarmProjects($builder, $url);

        if ($type !== null) {
            $builder->where('b.severity', $type);
        }

        if ($id_cluster !== 'all') {
            $builder->where('a.id_cluster', $id_cluster);
        }

        if (!is_array($url)) {
            $builder->groupBy('a.code');
        }

        $row = $builder->get()->getRowArray();

        return (int) ($row['total'] ?? 0);
    }

    public function getAlarmClusterData($url, $type = null, $id_cluster = 'all', $period = null, $date = null)
    {
        $builder = $this->dbalarm->table('tb_alarm_system a');

        $builder->select(
            'a.id_alarm,
         a.code,
         a.kode_project,
         a.correction_alarm,
         a.id_cluster,
         a.created_at,
         a.sn,
         a.status,
         a.clearance_type,
         a.clearance_time,
         b.code_response,
         b.name,
         b.cause,
         b.suggestion,
         b.severity'
        );

        // $builder->join('tb_master_alarm b', 'a.code = b.code');
        $this->joinMasterAlarmByProject($builder, $url);
        $builder->where('a.status', 0);
        $builder->where('b.is_show', 1);
        $this->filterAlarmProjects($builder, $url);

        if ($type !== null) {
            $builder->where('b.severity', $type);
        }

        if ($id_cluster !== 'all') {
            $builder->where('a.id_cluster', $id_cluster);
        }
        if ($period && $date) {

            switch ($period) {
                case 'daily':
                    // contoh: 2026-01-11
                    $builder->where('DATE(a.created_at)', $date);
                    break;

                case 'monthly':
                    // contoh: 2026-01
                    $builder->where('DATE_FORMAT(a.created_at, "%Y-%m")', $date);
                    break;

                case 'annual':
                    // contoh: 2026
                    $builder->where('YEAR(a.created_at)', $date);
                    break;
            }
        }


        return $builder->get(); // return Result object (sama seperti CI3)
    }
    public function getAlarmHistory(
        $url,
        $type = null,
        $id_cluster = 'all',
        $start_date = null,
        $end_date = null,
        $period = null,
        $date = null
    ) {
        $builder = $this->dbalarm->table('tb_alarm_system a');

        $builder->select(
            'a.id_alarm,
         a.code,
         a.kode_project,
         a.correction_alarm,
         a.id_cluster,
         a.created_at,
         a.sn,
         a.status,
         a.clearance_type,
         a.clearance_time,
         b.code_response,
         b.name,
         b.cause,
         b.suggestion,
         b.severity'
        );

        // $builder->join('tb_master_alarm b', 'a.code = b.code');
        $this->joinMasterAlarmByProject($builder, $url);
        $builder->where('a.status', 1);
        $builder->where('b.is_show', 1);
        $builder->where('a.kode_project', $url);

        if ($type !== null) {
            $builder->where('b.severity', $type);
        }

        if ($id_cluster !== 'all') {
            $builder->where('a.id_cluster', $id_cluster);
        }
        // ================= DATE FILTER =================
        if (!empty($start_date)) {
            $builder->where('DATE(a.created_at) >=', $start_date);
        }

        if (!empty($end_date)) {
            $builder->where('DATE(a.created_at) <=', $end_date);
        }

        if ($period && $date) {

            switch ($period) {
                case 'daily':
                    // contoh: 2026-01-11
                    $builder->where('DATE(a.created_at)', $date);
                    break;

                case 'monthly':
                    // contoh: 2026-01
                    $builder->where('DATE_FORMAT(a.created_at, "%Y-%m")', $date);
                    break;

                case 'annual':
                    // contoh: 2026
                    $builder->where('YEAR(a.created_at)', $date);
                    break;
            }
        }

        return $builder->get(); // sama seperti CI3 (return result object)
    }


    public function getAlarmHistoryPage($url, $id_cluster = 'all', $start_date = null, $end_date = null, $start = 0, $length = 5, $direction = 'DESC')
    {
        $builder = $this->dbalarm->table('tb_alarm_system a');
        // $builder->select('a.id_alarm, a.created_at, a.sn, a.status, a.clearance_type, a.clearance_time, b.code_response, b.severity');
        $builder->select('a.id_alarm, a.code, a.created_at, a.sn, a.status, a.clearance_type, a.clearance_time, b.code_response, b.name, b.severity');
        // $builder->join('tb_master_alarm b', 'a.code = b.code');
        $this->joinMasterAlarmByProject($builder, $url);

        $builder->where('a.status', 1);
        $builder->where('b.is_show', 1);
        $this->filterAlarmProjects($builder, $url);
        if ($id_cluster !== 'all') {
            $builder->where('a.id_cluster', $id_cluster);
        }
        if (!empty($start_date)) {
            $builder->where('a.created_at >=', $start_date . ' 00:00:00');
        }
        if (!empty($end_date)) {
            $builder->where('a.created_at <', date('Y-m-d', strtotime($end_date . ' +1 day')) . ' 00:00:00');
        }
        $builder->orderBy('a.created_at', strtoupper($direction) === 'ASC' ? 'ASC' : 'DESC');
        $builder->orderBy('a.id_alarm', strtoupper($direction) === 'ASC' ? 'ASC' : 'DESC');
        return $builder->limit(max(1, min(100, (int) $length)), max(0, (int) $start))->get()->getResultArray();
    }

    public function countAlarmHistoryPage($url, $id_cluster = 'all', $start_date = null, $end_date = null)
    {
        $builder = $this->dbalarm->table('tb_alarm_system a');
        // $builder->join('tb_master_alarm b', 'a.code = b.code');
        $this->joinMasterAlarmByProject($builder, $url);
        $builder->where('a.status', 1);
        $builder->where('b.is_show', 1);
        $this->filterAlarmProjects($builder, $url);
        if ($id_cluster !== 'all') {
            $builder->where('a.id_cluster', $id_cluster);
        }
        if (!empty($start_date)) {
            $builder->where('a.created_at >=', $start_date . ' 00:00:00');
        }
        if (!empty($end_date)) {
            $builder->where('a.created_at <', date('Y-m-d', strtotime($end_date . ' +1 day')) . ' 00:00:00');
        }
        return $builder->countAllResults();
    }

    public function enviroToday($url, $now)
    {
        $builder = $this->dbsmart->table('tbl_detail_cuaca');
        $builder->select('solarradiation,tempf,module_temp,date,humidity,uv,windspeedmph');
        $builder->where('url_akses', $url);
        $builder->orderBy('date', 'DESC');
        $builder->limit(1);

        $row = $builder->get()->getRowArray();

        if ($row) {
            if (empty($row['tempf']) || !is_numeric($row['tempf'])) {
                $row['tempf'] = '-';
            }
        }

        return $row;
    }
    public function getPvStringsBySn(string $sn)
    {
        $sql = "
        SELECT t1.*
        FROM tb_pv_string t1
        INNER JOIN (
            SELECT string_name, MIN(id_string) AS min_id
            FROM tb_pv_string
            WHERE sn = ?
            GROUP BY string_name
        ) t2 
            ON t1.string_name = t2.string_name 
           AND t1.id_string = t2.min_id
        WHERE t1.sn = ?
        ORDER BY t1.id_string ASC
    ";

        return $this->dbstring
            ->query($sql, [$sn, $sn]);
    }
    public function getStringValueLates(string $sn, string $string_name): ?array
    {
        return $this->dbstring
            ->table('tb_pv_string')
            ->select('pv_voltage, pv_current, id_string')
            ->where('sn', $sn)
            ->where('string_name', $string_name)
            ->orderBy('created_at', 'DESC')
            ->get(1)
            ->getRowArray();
    }
    public function getAlarmAssetData($url, $sn, $start = null, $end = null)
    {
        $builder = $this->dbalarm->table('tb_alarm_system a');

        $builder->select(
            'a.id_alarm,
         a.code,
         a.kode_project,
         a.correction_alarm,
         a.id_cluster,
         a.created_at,
         a.sn,
         a.status,
         a.clearance_type,
         a.clearance_time,
         b.code_response,
         b.name,
         b.cause,
         b.suggestion,
         b.severity'
        );

        // $builder->join('tb_master_alarm b', 'a.code = b.code');
        $this->joinMasterAlarmByProject($builder, $url);
        $builder->where('b.is_show', 1);
        $builder->where('a.kode_project', $url);
        $builder->where('a.sn', $sn);
        if (!empty($start)) {
            $builder->where('DATE(a.created_at) >=', $start);
        }

        if (!empty($end)) {
            $builder->where('DATE(a.created_at) <=', $end);
        }
        $builder->orderBy('a.created_at', 'DESC');


        return $builder->get(); // return Result object (sama seperti CI3)
    }

    private function alarmAssetPagedBuilder($url, $sn, $status = null, $start = null, $end = null)
    {
        $b = $this->dbalarm->table('tb_alarm_system a');
        // $b->join('tb_master_alarm b', 'a.code = b.code');
        $this->joinMasterAlarmByProject($b, $url);
        $b->where('b.is_show', 1);
        $b->where('a.kode_project', $url);
        $b->where('a.sn', $sn);
        if ($status !== null && in_array((string)$status, ['0', '1', '2'], true)) {
            $b->where('a.status', (int)$status);
        }
        // Identical calendar day boundaries to DATE(a.created_at), index-friendly.
        if (!empty($start)) $b->where('a.created_at >=', $start . ' 00:00:00');
        if (!empty($end)) $b->where('a.created_at <', date('Y-m-d', strtotime($end . ' +1 day')) . ' 00:00:00');
        return $b;
    }

    public function countAlarmAssetPaged($url, $sn, $status = null, $start = null, $end = null)
    {
        return $this->alarmAssetPagedBuilder($url, $sn, $status, $start, $end)->countAllResults();
    }

    public function getAlarmAssetPaged($url, $sn, $status, $start, $end, $limit, $offset)
    {
        $builder = $this->alarmAssetPagedBuilder($url, $sn, $status, $start, $end);
        $builder->select('a.id_alarm,a.code,a.kode_project,a.correction_alarm,a.id_cluster,a.created_at,a.sn,a.status,a.clearance_type,a.clearance_time,b.code_response,b.name,b.cause,b.suggestion,b.severity');
        $builder->orderBy('a.created_at', 'DESC')->orderBy('a.id_alarm', 'DESC');
        return $builder->limit($limit, $offset)->get()->getResultArray();
    }

    public function reportInverter($date, $param, $sn)
    {
        $date_next = date('Y-m-d', strtotime($date . ' +1 day'));

        if ($param == 'Daily') {
            $kolom = paramsSetup($param);
            $query = $this->inverter_v3->query("
            SELECT $kolom, DATE_FORMAT(created_at, '%H:%i') AS jam
            FROM tb_inverter_data
            WHERE created_at >= '$date 00:00:00'
              AND created_at < '$date_next 00:00:00'
              AND sn = '$sn'
            ORDER BY created_at ASC
        ");
        } elseif ($param == 'Cummulative') {
            $kolom = paramsSetup($param);
            $query = $this->inverter_v3->query("
            SELECT $kolom, DATE_FORMAT(created_at, '%H:%i') AS jam
            FROM tb_inverter_data
            WHERE created_at >= '$date 00:00:00'
              AND created_at < '$date_next 00:00:00'
              AND sn = '$sn'
            ORDER BY created_at ASC
        ");
        } elseif ($param == 'Active Power') {
            $kolom = paramsSetup($param);
            $query = $this->inverter_v3->query("
            SELECT $kolom, DATE_FORMAT(created_at, '%H:%i') AS jam
            FROM tb_inverter_data
            WHERE created_at >= '$date 00:00:00'
              AND created_at < '$date_next 00:00:00'
              AND sn = '$sn'
            ORDER BY created_at ASC
        ");
        } elseif ($param == 'Current') {
            $query = $this->inverter_v3->query("
            SELECT phase_a_current, phase_b_current, phase_c_current,
                   DATE_FORMAT(created_at, '%H:%i') AS jam
            FROM tb_inverter_data
            WHERE created_at >= '$date 00:00:00'
              AND created_at < '$date_next 00:00:00'
              AND sn = '$sn'
            ORDER BY created_at ASC
        ");
        } elseif ($param == 'Voltage') {
            $query = $this->inverter_v3->query("
            SELECT phase_a_voltage, phase_b_voltage, phase_c_voltage,
                   DATE_FORMAT(created_at, '%H:%i') AS jam
            FROM tb_inverter_data
            WHERE created_at >= '$date 00:00:00'
              AND created_at < '$date_next 00:00:00'
              AND sn = '$sn'
            ORDER BY created_at ASC
        ");
        } elseif ($param == 'Frequency') {
            $kolom = paramsSetup($param);
            $query = $this->inverter_v3->query("
            SELECT $kolom, DATE_FORMAT(created_at, '%H:%i') AS jam
            FROM tb_inverter_data
            WHERE created_at >= '$date 00:00:00'
              AND created_at < '$date_next 00:00:00'
              AND sn = '$sn'
            ORDER BY created_at ASC
        ");
        } elseif ($param == 'Temperature') {
            $kolom = paramsSetup($param);
            $query = $this->inverter_v3->query("
            SELECT $kolom, DATE_FORMAT(created_at, '%H:%i') AS jam
            FROM tb_inverter_data
            WHERE created_at >= '$date 00:00:00'
              AND created_at < '$date_next 00:00:00'
              AND sn = '$sn'
            ORDER BY created_at ASC
        ");
        } elseif ($param == 'Dc') {
            $query = $this->dbstring->query("
            SELECT string_name, pv_current, pv_voltage, created_at
            FROM tb_pv_string
            WHERE created_at >= '$date 00:00:00'
              AND created_at < '$date_next 00:00:00'
              AND sn = '$sn'
            ORDER BY string_name ASC
        ");
        } else {
            $query = '';
        }

        return $query;
    }
    public function reportInverterMonth($month, $param, $sn)
    {
        if ($param == 'Daily') {
            $kolom = paramsSetup($param);
            $query = $this->inverter_v3->query("
            SELECT $kolom,
                   DATE_FORMAT(created_at,'%H:%i') AS jam,
                   DATE_FORMAT(created_at,'%Y-%m-%d') AS tgl
            FROM tb_inverter_data
            WHERE DATE_FORMAT(created_at,'%Y-%m') = '$month'
              AND sn = '$sn'
        ");
        } elseif ($param == 'Cummulative') {
            $kolom = paramsSetup($param);
            $query = $this->inverter_v3->query("
            SELECT $kolom,
                   DATE_FORMAT(created_at,'%H:%i') AS jam,
                   DATE_FORMAT(created_at,'%Y-%m-%d') AS tgl
            FROM tb_inverter_data
            WHERE DATE_FORMAT(created_at,'%Y-%m') = '$month'
              AND sn = '$sn'
        ");
        } elseif ($param == 'Active Power') {
            $kolom = paramsSetup($param);
            $query = $this->inverter_v3->query("
            SELECT $kolom,
                   DATE_FORMAT(created_at,'%H:%i') AS jam,
                   DATE_FORMAT(created_at,'%Y-%m-%d') AS tgl
            FROM tb_inverter_data
            WHERE DATE_FORMAT(created_at,'%Y-%m') = '$month'
              AND sn = '$sn'
            ORDER BY id_data ASC
        ");
        } elseif ($param == 'Current') {
            $query = $this->inverter_v3->query("
            SELECT phase_a_current, phase_b_current, phase_c_current,
                   DATE_FORMAT(created_at,'%H:%i') AS jam,
                   DATE_FORMAT(created_at,'%Y-%m-%d') AS tgl
            FROM tb_inverter_data
            WHERE DATE_FORMAT(created_at,'%Y-%m') = '$month'
              AND sn = '$sn'
        ");
        } elseif ($param == 'Voltage') {
            $query = $this->inverter_v3->query("
            SELECT phase_a_voltage, phase_b_voltage, phase_c_voltage,
                   DATE_FORMAT(created_at,'%H:%i') AS jam,
                   DATE_FORMAT(created_at,'%Y-%m-%d') AS tgl
            FROM tb_inverter_data
            WHERE DATE_FORMAT(created_at,'%Y-%m') = '$month'
              AND sn = '$sn'
        ");
        } elseif ($param == 'Frequency') {
            $kolom = paramsSetup($param);
            $query = $this->inverter_v3->query("
            SELECT $kolom,
                   DATE_FORMAT(created_at,'%H:%i') AS jam,
                   DATE_FORMAT(created_at,'%Y-%m-%d') AS tgl
            FROM tb_inverter_data
            WHERE DATE_FORMAT(created_at,'%Y-%m') = '$month'
              AND sn = '$sn'
        ");
        } elseif ($param == 'Temperature') {
            $kolom = paramsSetup($param);
            $query = $this->inverter_v3->query("
            SELECT $kolom,
                   DATE_FORMAT(created_at,'%H:%i') AS jam,
                   DATE_FORMAT(created_at,'%Y-%m-%d') AS tgl
            FROM tb_inverter_data
            WHERE DATE_FORMAT(created_at,'%Y-%m') = '$month'
              AND sn = '$sn'
        ");
        } elseif ($param == 'Dc') {
            $query = $this->dbstring->query("
            SELECT string_name, pv_current, pv_voltage, created_at,DATE_FORMAT(created_at,'%H:%i') AS jam, DATE_FORMAT(created_at,'%Y-%m-%d') AS tgl
            FROM tb_pv_string
            WHERE DATE_FORMAT(created_at,'%Y-%m') = '$month'
              AND sn = '$sn'
            ORDER BY string_name ASC
        ");
        } else {
            $query = '';
        }

        return $query;
    }
    public function reportEnergiMeter($date, $param, $url)
    {
        $start = $date . ' 00:00:00';
        $end   = $date . ' 23:59:59';

        $builder = $this->dbmeter->table('tbl_monitoring_kwh');
        $this->filterVolexCluster($builder, $url);
        $builder->where('created >=', $start)
            ->where('created <=', $end)
            ->where('kode_project', $url);

        if ($param === 'Active Power') {

            $builder->select([
                'daya_aktif',
                "DATE_FORMAT(created,'%H:%i') AS jam"
            ]);

            return $builder->get();
        } elseif ($param === 'Voltage') {

            $builder->select([
                'tegangan_r',
                'tegangan_s',
                'tegangan_t',
                "DATE_FORMAT(created,'%H:%i') AS jam"
            ]);

            return $builder->get();
        } elseif ($param === 'Current') {

            $builder->select([
                'arus_r',
                'arus_s',
                'arus_t',
                "DATE_FORMAT(created,'%H:%i') AS jam"
            ]);

            return $builder->get();
        } elseif ($param === 'Export') {

            $builder->select([
                'kwh_export',
                "DATE_FORMAT(created,'%H:%i') AS jam"
            ]);

            return $builder->get();
        } elseif ($param === 'Import') {

            $builder->select([
                'kwh_import',
                "DATE_FORMAT(created,'%H:%i') AS jam"
            ]);

            return $builder->get();
        }
        // elseif ($param === 'Energy') {

        //     $sql = "
        //     SELECT 
        //         v.month,
        //         v.date,
        //         v.time,
        //         v.fkm_utama,
        //         v.mindt,
        //         u1.kwh_export / 1000 AS first_ex,
        //         u1.kwh_import / 1000 AS first_im,
        //         v.maxdt AS last_exx,
        //         u2.kwh_export / 1000 AS last_ex,
        //         u2.kwh_import / 1000 AS last_im
        //     FROM (
        //         SELECT 
        //             DATE AS month,
        //             MIN(id_monitoring) AS mindt,
        //             MAX(id_monitoring) AS maxdt,
        //             date,
        //             time,
        //             kode_project,
        //             id_monitoring,
        //             id_cluster,
        //             fkm_utama
        //         FROM tbl_monitoring_kwh
        //         WHERE created BETWEEN ? AND ?
        //           AND kode_project = ?
        //           AND id_cluster = ?
        //         GROUP BY HOUR(created), DAY(created)
        //     ) v
        //     JOIN tbl_monitoring_kwh u1 ON u1.id_monitoring = v.mindt
        //     JOIN tbl_monitoring_kwh u2 ON u2.id_monitoring = v.maxdt
        //     WHERE v.date = ?
        //       AND v.kode_project = ?
        //       AND v.id_cluster = ?
        // ";

        //     return $this->dbmeter->query(
        //         $sql,
        //         [$start, $end, $url, $id_cluster, $date, $url, $id_cluster]
        //     );
        // }

        return null;
    }
    public function reportEnergiMeterMonth($month, $param, $url)
    {
        $builder = $this->dbmeter->table('tbl_monitoring_kwh');
        $this->filterVolexCluster($builder, $url);
        $builder->where("DATE_FORMAT(created,'%Y-%m')", $month)
            ->where('kode_project', $url);
        if ($param === 'Active Power') {

            $builder->select([
                'daya_aktif',
                "DATE_FORMAT(created,'%H:%i') AS jam",
                "DATE_FORMAT(created,'%Y-%m-%d') AS tgl"
            ]);

            return $builder->get();
        } elseif ($param === 'Voltage') {

            $builder->select([
                'tegangan_r',
                'tegangan_s',
                'tegangan_t',
                "DATE_FORMAT(created,'%H:%i') AS jam",
                "DATE_FORMAT(created,'%Y-%m-%d') AS tgl"
            ]);

            return $builder->get();
        } elseif ($param === 'Current') {

            $builder->select([
                'arus_r',
                'arus_s',
                'arus_t',
                "DATE_FORMAT(created,'%H:%i') AS jam",
                "DATE_FORMAT(created,'%Y-%m-%d') AS tgl"
            ]);

            return $builder->get();
        } elseif ($param === 'Export') {

            $builder->select([
                'kwh_export',
                "DATE_FORMAT(created,'%H:%i') AS jam",
                "DATE_FORMAT(created,'%Y-%m-%d') AS tgl"
            ]);

            return $builder->get();
        } elseif ($param === 'Import') {

            $builder->select([
                'kwh_import',
                "DATE_FORMAT(created,'%H:%i') AS jam",
                "DATE_FORMAT(created,'%Y-%m-%d') AS tgl"
            ]);

            return $builder->get();
        }
        //elseif ($param === 'Energy') {

        //     $sql = "
        //     SELECT 
        //         v.month,
        //         v.date,
        //         v.time,
        //         v.fkm_utama,
        //         v.mindt,
        //         u1.kwh_export / 1000 AS first_ex,
        //         u1.kwh_import / 1000 AS first_im,
        //         v.maxdt AS last_exx,
        //         u2.kwh_export / 1000 AS last_ex,
        //         u2.kwh_import / 1000 AS last_im
        //     FROM (
        //         SELECT 
        //             DATE AS month,
        //             MIN(id_monitoring) AS mindt,
        //             MAX(id_monitoring) AS maxdt,
        //             date,
        //             time,
        //             kode_project,
        //             id_monitoring,
        //             id_cluster,
        //             fkm_utama
        //         FROM tbl_monitoring_kwh
        //         WHERE kode_project = ?
        //           AND DATE_FORMAT(date,'%Y-%m') = ?
        //           AND id_cluster = ?
        //         GROUP BY HOUR(created), DAY(created)
        //     ) v
        //     JOIN tbl_monitoring_kwh u1 ON u1.id_monitoring = v.mindt
        //     JOIN tbl_monitoring_kwh u2 ON u2.id_monitoring = v.maxdt
        //     WHERE DATE_FORMAT(v.date,'%Y-%m') = ?
        //       AND v.kode_project = ?
        //       AND v.id_cluster = ?
        // ";

        //     return $this->dbmeter->query(
        //         $sql,
        //         [$url, $month, $id_cluster, $month, $url, $id_cluster]
        //     );
        // }

        return null;
    }
    // public function reportDg($date, $param = null, $sn = null)
    // {
    //     return $this->dbdg
    //         ->table('tb_dg1 a')
    //         ->select('a.created_at, a.power AS power_dg1, b.power AS power_dg2')
    //         ->join('tb_dg2 b', 'a.created_at = b.created_at')
    //         ->where('DATE(a.created_at)', $date)
    //         ->orderBy('a.created_at', 'ASC')
    //         ->get();
    // }

    public function reportDg($date, $param = null, $sn = null)
    {
        return $this->dbdg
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
            ->where('DATE(a.created_at)', $date)
            ->orderBy('a.created_at', 'ASC')
            ->get();
    }

    // public function reportDgByMonth($month, $param = null, $sn = null)
    // {
    //     $start = $month . '-01 00:00:00';
    //     $end   = date('Y-m-t 23:59:59', strtotime($month . '-01'));

    //     return $this->dbdg
    //         ->table('tb_dg1 a')
    //         ->select('a.created_at, a.power AS power_dg1, b.power AS power_dg2')
    //         ->join('tb_dg2 b', 'a.created_at = b.created_at')
    //         ->where('a.created_at >=', $start)
    //         ->where('a.created_at <=', $end)
    //         ->orderBy('a.created_at', 'ASC')
    //         ->get();
    // }

    public function reportDgByMonth($month, $param = null, $sn = null)
    {
        $start = $month . '-01 00:00:00';
        $end   = date('Y-m-t 23:59:59', strtotime($month . '-01'));

        return $this->dbdg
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
            ->where('a.created_at >=', $start)
            ->where('a.created_at <=', $end)
            ->orderBy('a.created_at', 'ASC')
            ->get();
    }

    public function durationHoursDg($date, $urlAkses)
    {
        $builder = $this->dbdg
            ->table('tb_dg1 a')
            ->select('a.created_at, a.power AS power_dg1, b.power AS power_dg2')
            ->join('tb_dg2 b', 'a.created_at = b.created_at')
            ->where('a.url_akses', $urlAkses)
            ->where('TIME(a.created_at) >=', '06:00:00')
            ->where('TIME(a.created_at) <=', '18:00:00');

        // =============================
        // DETECT DATE FORMAT
        // =============================

        // DAILY: 2025-10-11
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            $builder->where('DATE(a.created_at)', $date);
        }
        // MONTHLY: 2025-10
        elseif (preg_match('/^\d{4}-\d{2}$/', $date)) {
            [$year, $month] = explode('-', $date);
            $builder->where('YEAR(a.created_at)', $year);
            $builder->where('MONTH(a.created_at)', $month);
        }
        // ANNUAL: 2025
        elseif (preg_match('/^\d{4}$/', $date)) {
            $builder->where('YEAR(a.created_at)', $date);
        }

        return $builder
            ->orderBy('a.created_at', 'ASC')
            ->get();
    }

    // public function lastDataDg()
    // {
    //     return $this->dbdg
    //         ->table('tb_dg1 a')
    //         ->select('a.created_at, a.power AS power_dg1, b.power AS power_dg2')
    //         ->join('tb_dg2 b', 'a.created_at = b.created_at')
    //         ->orderBy('a.created_at', 'DESC')
    //         ->limit(1)
    //         ->get();
    // }

    // public function lastDataDg($url_akses)
    // {
    //     return $this->dbdg
    //         ->table('tb_dg1 a')
    //         ->select('
    //             a.created_at,
    //             MAX(a.power) AS power_dg1,
    //             MAX(b.power) AS power_dg2
    //         ')
    //         ->join('tb_dg2 b', 'a.created_at = b.created_at AND a.url_akses = b.url_akses', 'left')
    //         ->where('a.url_akses', $url_akses)
    //         ->where('DATE(a.created_at)', date('Y-m-d'))
    //         ->groupBy('a.created_at')
    //         ->orderBy('a.created_at', 'DESC')
    //         ->limit(1)
    //         ->get();
    // }

    public function lastDataDg($url_akses)
    {
        return $this->dbdg
            ->table('tb_dg1 a')
            ->select('
                a.created_at,
                MAX(a.power) AS power_dg1,
                MAX(b.power) AS power_dg2,
                MAX(c.power) AS power_dg3,
                MAX(d.power) AS power_dg4
            ')
            ->join('tb_dg2 b', 'a.created_at = b.created_at AND a.url_akses = b.url_akses', 'left')
            ->join('tb_dg3 c', 'a.created_at = c.created_at AND a.url_akses = c.url_akses', 'left')
            ->join('tb_dg4 d', 'a.created_at = d.created_at AND a.url_akses = d.url_akses', 'left')
            ->where('a.url_akses', $url_akses)
            ->where('DATE(a.created_at)', date('Y-m-d'))
            ->groupBy('a.created_at')
            ->orderBy('a.created_at', 'DESC')
            ->limit(1)
            ->get();
    }


    public function reportPowerMeter($date, $param, $sn = null, $url_akses = null, $id_cluster = null)
    {
        switch ($param) {

            case 'Active Power':
                return $this->dbload
                    ->table('tb_power_meter_data')
                    ->select("active_power, DATE_FORMAT(created_at,'%H:%i') AS jam")
                    ->where('DATE(created_at)', $date)
                    ->where('sn', $sn)
                    ->get();

            case 'Voltage':
                return $this->dbload
                    ->table('tb_power_meter_data')
                    ->select("phasa_a_voltage, phasa_b_voltage, phasa_c_voltage, DATE_FORMAT(created_at,'%H:%i') AS jam")
                    ->where('DATE(created_at)', $date)
                    ->where('sn', $sn)
                    ->get();

            case 'Current':
                return $this->dbload
                    ->table('tb_power_meter_data')
                    ->select("grid_phasa_a_current, grid_phasa_b_current, grid_phasa_c_current, DATE_FORMAT(created_at,'%H:%i') AS jam")
                    ->where('DATE(created_at)', $date)
                    ->where('sn', $sn)
                    ->get();

            case 'Load':
                return $this->dbload
                    ->table('tb_load_customer')
                    ->select("power, created_at, DATE_FORMAT(created_at,'%H:%i') AS jam")
                    ->where('DATE(created_at)', $date)
                    ->where('url_akses', $url_akses)
                    // ->where('id_cluster', $id_cluster)
                    ->get();

            default:
                return null;
        }
    }

    /* =========================
     * MONTHLY
     * ========================= */
    public function reportPowerMeterMonth($month, $param, $sn, $url_akses = null, $id_cluster = null)
    {
        $start = $month . '-01 00:00:00';
        $end   = date('Y-m-t 23:59:59', strtotime($start));

        switch ($param) {

            case 'Active Power':
                return $this->dbload
                    ->table('tb_power_meter_data')
                    ->select("active_power, DATE_FORMAT(created_at,'%H:%i') AS jam,DATE_FORMAT(created_at,'%Y-%m-%d') AS tgl,created_at")
                    ->where('created_at >=', $start)
                    ->where('created_at <=', $end)
                    ->where('sn', $sn)
                    ->orderBy('created_at', 'ASC')
                    ->get();

            case 'Voltage':
                return $this->dbload
                    ->table('tb_power_meter_data')
                    ->select("phasa_a_voltage, phasa_b_voltage, phasa_c_voltage, DATE_FORMAT(created_at,'%H:%i') AS jam,DATE_FORMAT(created_at,'%Y-%m-%d') AS tgl,created_at")
                    ->where('created_at >=', $start)
                    ->where('created_at <=', $end)
                    ->where('sn', $sn)
                    ->orderBy('created_at', 'ASC')
                    ->get();

            case 'Current':
                return $this->dbload
                    ->table('tb_power_meter_data')
                    ->select("grid_phasa_a_current, grid_phasa_b_current, grid_phasa_c_current, DATE_FORMAT(created_at,'%H:%i') AS jam,DATE_FORMAT(created_at,'%Y-%m-%d') AS tgl,created_at")
                    ->where('created_at >=', $start)
                    ->where('created_at <=', $end)
                    ->where('sn', $sn)
                    ->orderBy('created_at', 'ASC')
                    ->get();

            case 'Load':
                return $this->dbload
                    ->table('tb_load_customer')
                    ->select("power, created_at, DATE_FORMAT(created_at,'%H:%i') AS jam,DATE_FORMAT(created_at,'%Y-%m-%d') AS tgl")
                    ->where('created_at >=', $start)
                    ->where('created_at <=', $end)
                    // ->where('id_cluster', $id_cluster)
                    ->where('url_akses', $url_akses)
                    ->orderBy('created_at', 'ASC')
                    ->get();

            default:
                return null;
        }
    }
    public function reportSensor($date, $param, $sn)
    {
        $date_next = date('Y-m-d', strtotime($date . ' +1 day'));

        if ($param == 'Irradiance') {
            $kolom = paramsSetup($param);
            $query = $this->dbsmart->query(
                "SELECT $kolom, DATE_FORMAT(date, '%H:%i') AS jam 
             FROM tbl_detail_cuaca 
             WHERE mac_address = ? 
               AND date >= ? 
               AND date < ?",
                [$sn, "$date 00:00:00", "$date_next 00:00:00"]
            );
        } elseif ($param == 'ModuleTemperature') {
            $kolom = paramsSetup($param);
            $query = $this->dbsmart->query(
                "SELECT $kolom, DATE_FORMAT(date, '%H:%i') AS jam 
             FROM tbl_detail_cuaca 
             WHERE mac_address = ? 
               AND date >= ? 
               AND date < ?",
                [$sn, "$date 00:00:00", "$date_next 00:00:00"]
            );
        } elseif ($param == 'AmbientTemperature') {
            $kolom = paramsSetup($param);
            $query = $this->dbsmart->query(
                "SELECT $kolom, DATE_FORMAT(date, '%H:%i') AS jam 
             FROM tbl_detail_cuaca 
             WHERE mac_address = ? 
               AND date >= ? 
               AND date < ?",
                [$sn, "$date 00:00:00", "$date_next 00:00:00"]
            );
        } elseif ($param == 'Windspeed') {
            $kolom = paramsSetup($param);
            $query = $this->dbsmart->query(
                "SELECT $kolom, DATE_FORMAT(date, '%H:%i') AS jam 
             FROM tbl_detail_cuaca 
             WHERE mac_address = ? 
               AND date >= ? 
               AND date < ?",
                [$sn, "$date 00:00:00", "$date_next 00:00:00"]
            );
        } elseif ($param == 'WindDirection') {
            $kolom = paramsSetup($param);
            $query = $this->dbsmart->query(
                "SELECT $kolom, DATE_FORMAT(date, '%H:%i') AS jam 
             FROM tbl_detail_cuaca 
             WHERE mac_address = ? 
               AND date >= ? 
               AND date < ?",
                [$sn, "$date 00:00:00", "$date_next 00:00:00"]
            );
        } else {
            $query = '';
        }

        return $query;
    }
    public function reportSensorMonth($month, $param, $sn)
    {
        $kolom = paramsSetup($param);
        return $this->dbsmart->table('tbl_detail_cuaca')
            ->select("$kolom, date_new, DATE_FORMAT(date, '%H:%i') as jam, date_new as tgl", false)
            ->where("date_new >=", $month . '-01')
            ->where("date_new <=", date("Y-m-t", strtotime($month . '-01')))
            ->where('mac_address', $sn)
            ->orderBy('id_detail_cuaca', 'ASC')
            ->get();
    }

    //controller lama
    // public function cuacaMonthoverview($url, $month)
    // {
    //     if ($month === null) {
    //         $year  = date('Y');
    //         $month = date('m');
    //     } else {
    //         [$year, $month] = explode('-', $month);
    //     }

    //     $start = "$year-$month-01 06:00:00";
    //     $end   = date("Y-m-t", strtotime("$year-$month-01")) . " 18:59:59";

    //     return $this->dbsmart->table('tbl_detail_cuaca')
    //         ->select("date, DATE(date) as tgl, HOUR(date) as jam, AVG(solarradiation) AS solar", false)
    //         ->where("date >=", $start)
    //         ->where("date <=", $end)
    //         ->where("url_akses", $url)
    //         ->groupBy(["tgl", "jam"])
    //         ->get();
    // }

    public function cuacaMonthoverview($url, $month)
    {
        if ($month === null) {
            $year  = date('Y');
            $month = date('m');
        } else {
            [$year, $month] = explode('-', $month);
        }

        $builder = $this->dbsmart->table('tbl_detail_cuaca')
            ->select("date, DATE_FORMAT(date,'%Y-%m-%d') as tgl, DATE_FORMAT(date,'%H') as jam, AVG(solarradiation) AS solar", false)
            ->where("YEAR(date)", $year)
            ->where("MONTH(date)", $month);

        if ($url !== 'all') {
            $this->filterSensor($builder, $url);
        }

        // Gunakan filter jam yang identik dengan model 'Benar'
        $builder->where("DATE_FORMAT(date,'%H') >=", '06');
        $builder->where("DATE_FORMAT(date,'%H') <=", '18');

        return $builder
            ->groupBy("DATE_FORMAT(date,'%Y-%m-%d %H')")
            ->get();
    }


    public function cuaca($url, $month)
    {
        if ($month === null) {
            $year  = date('Y');
            $month = date('m');
        } else {
            [$year, $month] = explode('-', $month);
        }

        $start = "$year-$month-01 06:00:00";
        $end   = date("Y-m-t", strtotime("$year-$month-01")) . " 18:30:00";

        return $this->dbsmart->table('tbl_detail_cuaca')
            ->select("
            DATE(date) AS tgl,
            DATE_FORMAT(date,'%H:%i') AS jam,
            AVG(solarradiation) AS solar
        ")
            ->where('date >=', $start)
            ->where('date <=', $end)
            ->where('url_akses', $url)
            ->groupBy(['tgl', 'jam'])
            ->orderBy('date', 'ASC')
            ->get();
    }

    // public function reportBattery($date, $param, $sn)
    // {
    //     $query = $this->dbbattery->query("
    //     SELECT 
    //         a.created_at, 
    //         a.value AS power, 
    //         b.value AS current, 
    //         c.value AS voltage, 
    //         d.value AS soc, 
    //         e.value AS soh,
    //         f.value AS high,
    //         g.value AS low,
    //         h.value AS maxi
    //     FROM tb_power_battery a
    //     JOIN tb_current_battery b ON a.created_at = b.created_at
    //     JOIN tb_voltage_battery c ON a.created_at = c.created_at
    //     JOIN tb_soc d ON a.created_at = d.created_at
    //     JOIN tb_soh e ON a.created_at = e.created_at
    //     JOIN tb_highest_cell_temperature f ON a.created_at = f.created_at
    //     JOIN tb_lowest_cell_temperature g ON a.created_at = g.created_at
    //     JOIN tb_maximum_cell_temperature h ON a.created_at = h.created_at
    //     WHERE DATE_FORMAT(a.created_at,'%Y-%m-%d') = '$date'
    //     ORDER BY a.created_at ASC
    // ");

    //     return $query;
    // }
    public function reportBattery($date, $param, $sn)
    {
        $query = $this->dbbattery->query("
            SELECT 
                a.created_minute AS created_at,
                a.power,
                b.current,
                c.voltage,
                d.soc,
                e.soh,
                f.high,
                g.low,
                h.maxi
            FROM (
                SELECT 
                    DATE_FORMAT(created_at, '%Y-%m-%d %H:%i:00') AS created_minute,
                    MAX(value) AS power
                FROM tb_power_battery
                WHERE sn = '$sn'
                AND  DATE(created_at) = '$date'
                GROUP BY DATE_FORMAT(created_at, '%Y-%m-%d %H:%i')
            ) a
    
            LEFT JOIN (
                SELECT 
                    DATE_FORMAT(created_at, '%Y-%m-%d %H:%i:00') AS created_minute,
                    MAX(value) AS current
                FROM tb_current_battery
                WHERE sn = '$sn'
                AND  DATE(created_at) = '$date'
                GROUP BY DATE_FORMAT(created_at, '%Y-%m-%d %H:%i')
            ) b ON a.created_minute = b.created_minute
    
            LEFT JOIN (
                SELECT 
                    DATE_FORMAT(created_at, '%Y-%m-%d %H:%i:00') AS created_minute,
                    MAX(value) AS voltage
                FROM tb_voltage_battery
                WHERE sn = '$sn'
                AND  DATE(created_at) = '$date'
                GROUP BY DATE_FORMAT(created_at, '%Y-%m-%d %H:%i')
            ) c ON a.created_minute = c.created_minute
    
            LEFT JOIN (
                SELECT 
                    DATE_FORMAT(created_at, '%Y-%m-%d %H:%i:00') AS created_minute,
                    MAX(value) AS soc
                FROM tb_soc
                WHERE sn = '$sn'
                AND  DATE(created_at) = '$date'
                GROUP BY DATE_FORMAT(created_at, '%Y-%m-%d %H:%i')
            ) d ON a.created_minute = d.created_minute
    
            LEFT JOIN (
                SELECT 
                    DATE_FORMAT(created_at, '%Y-%m-%d %H:%i:00') AS created_minute,
                    MAX(value) AS soh
                FROM tb_soh
                WHERE sn = '$sn'
                AND  DATE(created_at) = '$date'
                GROUP BY DATE_FORMAT(created_at, '%Y-%m-%d %H:%i')
            ) e ON a.created_minute = e.created_minute
    
            LEFT JOIN (
                SELECT 
                    DATE_FORMAT(created_at, '%Y-%m-%d %H:%i:00') AS created_minute,
                    MAX(value) AS high
                FROM tb_highest_cell_temperature
                WHERE sn = '$sn'
                AND  DATE(created_at) = '$date'
                GROUP BY DATE_FORMAT(created_at, '%Y-%m-%d %H:%i')
            ) f ON a.created_minute = f.created_minute
    
            LEFT JOIN (
                SELECT 
                    DATE_FORMAT(created_at, '%Y-%m-%d %H:%i:00') AS created_minute,
                    MAX(value) AS low
                FROM tb_lowest_cell_temperature
                WHERE sn = '$sn'
                AND  DATE(created_at) = '$date'
                GROUP BY DATE_FORMAT(created_at, '%Y-%m-%d %H:%i')
            ) g ON a.created_minute = g.created_minute
    
            LEFT JOIN (
                SELECT 
                    DATE_FORMAT(created_at, '%Y-%m-%d %H:%i:00') AS created_minute,
                    MAX(value) AS maxi
                FROM tb_maximum_cell_temperature
                WHERE sn = '$sn'
                AND  DATE(created_at) = '$date'
                GROUP BY DATE_FORMAT(created_at, '%Y-%m-%d %H:%i')
            ) h ON a.created_minute = h.created_minute
    
            ORDER BY a.created_minute ASC
        ");

        return $query;
    }
    // public function reportBatteryByMonth($month, $param, $sn)
    // {
    //     // var_dump($month); die;
    //     $query = $this->dbbattery->query("
    //     SELECT 
    //         a.created_at, 
    //         a.value AS power, 
    //         b.value AS current, 
    //         c.value AS voltage, 
    //         d.value AS soc, 
    //         e.value AS soh,
    //         f.value AS high,
    //         g.value AS low,
    //         h.value AS maxi
    //     FROM tb_power_battery a
    //     JOIN tb_current_battery b ON a.created_at = b.created_at
    //     JOIN tb_voltage_battery c ON a.created_at = c.created_at
    //     JOIN tb_soc d ON a.created_at = d.created_at
    //     JOIN tb_soh e ON a.created_at = e.created_at
    //     JOIN tb_highest_cell_temperature f ON a.created_at = f.created_at
    //     JOIN tb_lowest_cell_temperature g ON a.created_at = g.created_at
    //     JOIN tb_maximum_cell_temperature h ON a.created_at = h.created_at
    //     WHERE a.created_at >= '$month-01 00:00:00' 
    //       AND a.created_at < '$month-31 00:00:00'
    //     ORDER BY a.created_at ASC
    // ");

    //     return $query;
    // }
    public function reportBatteryByMonth($month, $param, $sn)
    {
        $start = $month . '-01 00:00:00';
        $end   = date('Y-m-d H:i:s', strtotime($start . ' +1 month'));

        $query = $this->dbbattery->query("
            SELECT 
                a.created_minute AS created_at,
                a.power,
                b.current,
                c.voltage,
                d.soc,
                e.soh,
                f.high,
                g.low,
                h.maxi
            FROM (
                SELECT 
                    DATE_FORMAT(created_at, '%Y-%m-%d %H:%i:00') AS created_minute,
                    MAX(value) AS power
                FROM tb_power_battery
                WHERE created_at >= '$start'
                  AND created_at < '$end' AND sn = '$sn'
                GROUP BY DATE_FORMAT(created_at, '%Y-%m-%d %H:%i')
            ) a
    
            LEFT JOIN (
                SELECT 
                    DATE_FORMAT(created_at, '%Y-%m-%d %H:%i:00') AS created_minute,
                    MAX(value) AS current
                FROM tb_current_battery
                WHERE created_at >= '$start'
                  AND created_at < '$end' AND sn = '$sn'
                GROUP BY DATE_FORMAT(created_at, '%Y-%m-%d %H:%i')
            ) b ON a.created_minute = b.created_minute
    
            LEFT JOIN (
                SELECT 
                    DATE_FORMAT(created_at, '%Y-%m-%d %H:%i:00') AS created_minute,
                    MAX(value) AS voltage
                FROM tb_voltage_battery
                WHERE created_at >= '$start'
                  AND created_at < '$end' AND sn = '$sn'
                GROUP BY DATE_FORMAT(created_at, '%Y-%m-%d %H:%i')
            ) c ON a.created_minute = c.created_minute
    
            LEFT JOIN (
                SELECT 
                    DATE_FORMAT(created_at, '%Y-%m-%d %H:%i:00') AS created_minute,
                    MAX(value) AS soc
                FROM tb_soc
                WHERE created_at >= '$start'
                  AND created_at < '$end' AND sn = '$sn'
                GROUP BY DATE_FORMAT(created_at, '%Y-%m-%d %H:%i')
            ) d ON a.created_minute = d.created_minute
    
            LEFT JOIN (
                SELECT 
                    DATE_FORMAT(created_at, '%Y-%m-%d %H:%i:00') AS created_minute,
                    MAX(value) AS soh
                FROM tb_soh
                WHERE created_at >= '$start'
                  AND created_at < '$end' AND sn = '$sn'
                GROUP BY DATE_FORMAT(created_at, '%Y-%m-%d %H:%i')
            ) e ON a.created_minute = e.created_minute
    
            LEFT JOIN (
                SELECT 
                    DATE_FORMAT(created_at, '%Y-%m-%d %H:%i:00') AS created_minute,
                    MAX(value) AS high
                FROM tb_highest_cell_temperature
                WHERE created_at >= '$start'
                  AND created_at < '$end' AND sn = '$sn'
                GROUP BY DATE_FORMAT(created_at, '%Y-%m-%d %H:%i')
            ) f ON a.created_minute = f.created_minute
    
            LEFT JOIN (
                SELECT 
                    DATE_FORMAT(created_at, '%Y-%m-%d %H:%i:00') AS created_minute,
                    MAX(value) AS low
                FROM tb_lowest_cell_temperature
                WHERE created_at >= '$start'
                  AND created_at < '$end' AND sn = '$sn'
                GROUP BY DATE_FORMAT(created_at, '%Y-%m-%d %H:%i')
            ) g ON a.created_minute = g.created_minute
    
            LEFT JOIN (
                SELECT 
                    DATE_FORMAT(created_at, '%Y-%m-%d %H:%i:00') AS created_minute,
                    MAX(value) AS maxi
                FROM tb_maximum_cell_temperature
                WHERE created_at >= '$start'
                  AND created_at < '$end' AND sn = '$sn'
                GROUP BY DATE_FORMAT(created_at, '%Y-%m-%d %H:%i')
            ) h ON a.created_minute = h.created_minute
    
            ORDER BY a.created_minute ASC
        ");

        return $query;
    }
    public function lastDataBattery()
    {
        $query = $this->dbbattery->query("
        SELECT 
            a.created_at, 
            a.value AS power, 
            b.value AS current, 
            c.value AS voltage, 
            d.value AS soc, 
            e.value AS soh
        FROM tb_power_battery a
        JOIN tb_current_battery b ON a.created_at = b.created_at
        JOIN tb_voltage_battery c ON a.created_at = c.created_at
        JOIN tb_soc d ON a.created_at = d.created_at
        JOIN tb_soh e ON a.created_at = e.created_at
        ORDER BY a.created_at DESC 
        LIMIT 1
    ");

        return $query;
    }
    public function reportPvPower($date, $param, $url_akses, $sn, $id_cluster)
    {
        // var_dump($id_cluster); die;
        if ($param == 'Active Power') {
            $query = $this->dbload->query(
                "SELECT power, created_at, DATE_FORMAT(created_at,'%H:%i') as jam 
             FROM tb_pv_power 
             WHERE DATE(created_at) = '$date'
             AND url_akses = '$url_akses'"
            );
        }

        return $query;
    }
    public function reportPvPowerMonth($month, $param, $url_akses, $sn, $id_cluster)
    {
        // var_dump($id_cluster); die;
        if ($param == 'Active Power') {
            $query = $this->dbload->query(
                "SELECT power, created_at, DATE_FORMAT(created_at,'%H:%i') as jam 
             FROM tb_pv_power 
             WHERE created_at >= '$month-01 00:00:00' 
               AND created_at < '$month-31 00:00:00' 
               AND url_akses = '$url_akses'
             ORDER BY created_at ASC"
            );
        }

        return $query;
    }

    public function getDeviceDowntime($id_device, $date)
    {
        return $this->dbsmart->table('tb_work_order')
            ->select('down_time_start, down_time_end')
            ->where('id_device', $id_device)
            ->groupStart()
            ->groupStart()
            ->where('DATE(down_time_start)', $date)
            ->groupEnd()
            ->orGroupStart()
            ->where('DATE(down_time_start) <=', $date)
            ->where('DATE(down_time_end) >=', $date)
            ->groupEnd()
            ->groupEnd()
            ->orderBy('down_time_start', 'ASC')
            ->get()
            ->getRowArray();
    }
    public function getDeviceDowntimeMonthly($id_device, $month)
    {
        return $this->dbsmart->table('tb_work_order')
            ->select('down_time_start, down_time_end')
            ->where('id_device', $id_device)
            ->where("DATE_FORMAT(down_time_start, '%Y-%m') <=", $month)
            ->where("DATE_FORMAT(down_time_end, '%Y-%m') >=", $month)
            ->orderBy('down_time_start', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function reportPRInverter($date, $sn)
    {
        $date_next = date('Y-m-d', strtotime($date . ' +1 day'));

        $query = $this->dbstring->query("
            SELECT ROUND(AVG(pr), 2) AS average_pr, DATE_FORMAT(created_at, '%H:%i') AS jam
            FROM tb_pv_string
            WHERE created_at >= '$date 00:00:00'
              AND created_at < '$date_next 00:00:00'
              AND sn = '$sn'
            ORDER BY created_at ASC
        ");


        return $query;
    }
    public function reportPRInverterMonth($month, $sn)
    {
        $query = $this->dbstring->query("
            SELECT ROUND(AVG(pr), 2) as average_pr,
                   DATE_FORMAT(created_at,'%H:%i') AS jam,
                   DATE_FORMAT(created_at,'%Y-%m-%d') AS tgl
            FROM tb_pv_string
            WHERE DATE_FORMAT(created_at,'%Y-%m') = '$month'
              AND sn = '$sn'
        ");
        return $query;
    }




    public function getTechnicalAvailability(
        string $url_akses,
        string $start,
        string $end,
        string $groupBy // 'day' | 'month'
    ): array {

        $groupSelect = $groupBy === 'day'
            ? "DATE(t.date) AS period"
            : "DATE_FORMAT(t.date, '%Y-%m') AS period";

        $sql = "
        SELECT
            {$groupSelect},
            COALESCE(SUM(TIME_TO_SEC(t.hours)) / 3600, 0) AS outage_hours,
            COUNT(t.id_trip) AS failure_freq
        FROM tb_trip t
        JOIN tb_project p ON p.url_akses = t.url_akses
        WHERE t.url_akses = ?
          AND t.date BETWEEN ? AND ?
          AND t.category = 'PLN'
        GROUP BY period
        ORDER BY period ASC
    ";

        return $this->db->query($sql, [
            $url_akses,
            $start,
            $end
        ])->getResultArray();
    }



    // public function getSystemReliabilityRaw($url_akses, $date, $id_cluster = null)
    // {
    //     // ===============================
    //     // MODE & RANGE DATE
    //     // ===============================
    //     if (preg_match('/^\d{4}$/', $date)) {
    //         // YEARLY
    //         $mode  = 'yearly';
    //         $start = $date . '-01-01';
    //         $end   = $date . '-12-31';
    //     } else {
    //         // MONTHLY (YYYY-MM)
    //         $mode  = 'monthly';
    //         $start = $date . '-01';
    //         $end   = date('Y-m-t', strtotime($start));
    //     }

    //     $builder = $this->db->table('tb_trip t')
    //         ->select("
    //         DATE(t.date) AS period,
    //         COALESCE(SUM(TIME_TO_SEC(t.hours)) / 3600, 0) AS outage_hours,
    //         COUNT(t.id_trip) AS failure_freq
    //     ")
    //         ->where('t.url_akses', $url_akses)
    //         ->where('t.date >=', $start)
    //         ->where('t.date <=', $end);

    //     if (!empty($id_cluster) && $id_cluster !== 'all') {
    //         $builder->where('t.id_cluster', $id_cluster);
    //     }

    //     if ($mode === 'monthly') {
    //         $builder->groupBy('DATE(t.date)');
    //     } else {
    //         $builder->groupBy('MONTH(t.date)');
    //     }

    //     return $builder->get()->getResultArray();
    // }


    // public function getSystemReliabilityRaw($url_akses = null, $date = null, $id_cluster = null)
    // {
    //     // Default date ke bulan ini jika null
    //     $date = $date ?? date('Y-m');

    //     // ===============================
    //     // MODE & RANGE DATE
    //     // ===============================
    //     if (preg_match('/^\d{4}$/', $date)) {
    //         // YEARLY
    //         $mode  = 'yearly';
    //         $start = $date . '-01-01';
    //         $end   = $date . '-12-31';
    //     } else {
    //         // MONTHLY (YYYY-MM)
    //         $mode  = 'monthly';
    //         $start = $date . '-01';
    //         $end   = date('Y-m-t', strtotime($start));
    //     }

    //     $builder = $this->db->table('tb_trip t')
    //         ->select("
    //             DATE(t.date) AS period,
    //             COALESCE(SUM(TIME_TO_SEC(t.hours)) / 3600, 0) AS outage_hours,
    //             COUNT(t.id_trip) AS failure_freq
    //         ")
    //         ->where('t.date >=', $start)
    //         ->where('t.date <=', $end)
    //         ->where('t.category', 'PLTS');

    //     // Logika Filter url_akses: Jika bukan 'all' dan tidak null, baru difilter
    //     if ($url_akses !== 'all' && $url_akses !== null) {
    //         $builder->where('t.url_akses', $url_akses);
    //     }

    //     // Filter id_cluster
    //     if (!empty($id_cluster) && $id_cluster !== 'all') {
    //         $builder->where('t.id_cluster', $id_cluster);
    //     }

    //     // Grouping berdasarkan mode
    //     if ($mode === 'monthly') {
    //         $builder->groupBy('DATE(t.date)');
    //     } else {
    //         $builder->groupBy('MONTH(t.date)');
    //     }

    //     return $builder->get()->getResultArray();
    // }

    // new update

    public function getSystemReliabilityRaw($url_akses = null, $date = null, $id_cluster = null)
    {
        $date = $date ?? date('Y-m');

        /*
        |--------------------------------------------------------------------------
        | MODE & RANGE DATE
        |--------------------------------------------------------------------------
        */

        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {

            // DAILY
            $mode  = 'daily';
            $start = $date;
            $end   = $date;
        } elseif (preg_match('/^\d{4}-\d{2}$/', $date)) {

            // MONTHLY
            $mode  = 'monthly';
            $start = $date . '-01';
            $end   = date(
                'Y-m-t',
                strtotime($start)
            );
        } elseif (preg_match('/^\d{4}$/', $date)) {

            // YEARLY
            $mode  = 'yearly';
            $start = $date . '-01-01';
            $end   = $date . '-12-31';
        } else {

            // Fallback
            $mode  = 'monthly';
            $date  = date('Y-m');
            $start = $date . '-01';
            $end   = date(
                'Y-m-t',
                strtotime($start)
            );
        }

        /*
        |--------------------------------------------------------------------------
        | QUERY
        |--------------------------------------------------------------------------
        */

        $builder = $this->db
            ->table('tb_trip t')
            ->select("
                DATE(t.date) AS period,
                COALESCE(
                    SUM(TIME_TO_SEC(t.hours)) / 3600,
                    0
                ) AS outage_hours,
                COUNT(t.id_trip) AS failure_freq
            ")
            ->where('t.date >=', $start)
            ->where('t.date <=', $end)
            ->where('t.category', 'PLTS');

        /*
        |--------------------------------------------------------------------------
        | PROJECT
        |--------------------------------------------------------------------------
        */

        if (
            $url_akses !== 'all'
            && $url_akses !== null
        ) {
            $builder->where(
                't.url_akses',
                $url_akses
            );
        }

        /*
        |--------------------------------------------------------------------------
        | CLUSTER
        |--------------------------------------------------------------------------
        */

        if (
            !empty($id_cluster)
            && $id_cluster !== 'all'
        ) {
            $builder->where(
                't.id_cluster',
                $id_cluster
            );
        }

        /*
        |--------------------------------------------------------------------------
        | GROUPING
        |--------------------------------------------------------------------------
        */

        if ($mode === 'daily') {

            $builder->groupBy(
                'DATE(t.date)'
            );
        } elseif ($mode === 'monthly') {

            $builder->groupBy(
                'DATE(t.date)'
            );
        } else {

            // yearly
            $builder->groupBy(
                'MONTH(t.date)'
            );
        }

        return $builder
            ->get()
            ->getResultArray();
    }


    public function getActivePowerRealtimeToday($date, $url)
    {
        return $this->inverter_v3
            ->table('tb_inverter_data')
            ->select('sn, active_power, inverter_status, kode_project, created_at')
            ->where('kode_project', $url)
            ->where('created_at >=', $date . ' 00:00:00')
            ->where('created_at <=', $date . ' 23:59:59')
            ->orderBy('created_at', 'DESC')
            ->get();
    }
    public function getActivePowerPVMonthly($year, $month, $url)
    {
        return $this->inverter_v3
            ->table('tb_inverter_data')
            ->select('sn, AVG(active_power) AS active_power')
            ->where('kode_project', $url)
            ->where('YEAR(created_at)', $year)
            ->where('MONTH(created_at)', $month)
            ->groupBy('sn')
            ->get();
    }

    public function getActivePowerPVYearly($year, $url)
    {
        return $this->inverter_v3
            ->table('tb_inverter_data')
            ->select('sn, AVG(active_power) AS active_power')
            ->where('kode_project', $url)
            ->where('YEAR(created_at)', $year)
            ->groupBy('sn')
            ->get();
    }


    // overview project getLastDailyEnergiInverter
    public function getActivePowerRealtimeTodaybysn($date, $url, $snList = null)
    {
        $builder = $this->inverter_v3
            ->table('tb_inverter_data')
            ->select('sn, active_power, inverter_status, kode_project, created_at')
            ->where('kode_project', $url)
            ->where('created_at >=', $date . ' 00:00:00')
            ->where('created_at <=', $date . ' 23:59:59')
            ->orderBy('created_at', 'DESC');
        $this->filterVolexCluster($builder, $url);
        if ($snList) {
            $builder->whereIn('sn', $snList);
        }

        return $builder->get();
    }

    public function getActivePowerPVMonthlybysn($year, $month, $url, $snList = null)
    {
        $builder = $this->inverter_v3
            ->table('tb_inverter_data')
            ->select('sn, active_power')
            ->where('kode_project', $url)
            ->where('YEAR(created_at)', $year)
            ->where('MONTH(created_at)', $month);

        if ($snList) {
            $builder->whereIn('sn', $snList);
        }

        return $builder->get();
    }

    public function getActivePowerPVYearlybysn($year, $url, $snList = null)
    {
        $builder = $this->inverter_v3
            ->table('tb_inverter_data')
            ->select('sn, active_power')
            ->where('kode_project', $url)
            ->where('YEAR(created_at)', $year);

        if ($snList) {
            $builder->whereIn('sn', $snList);
        }

        return $builder->get();
    }

    public function getGridPowerRealtime($date, $url)
    {
        $builder = $this->dbload
            ->table('tb_power_meter_data')
            ->select('active_power, created_at')
            ->where('kode_project', $url)
            ->where('created_at >=', $date . ' 00:00:00')
            ->where('created_at <=', $date . ' 23:59:59');
        $this->filterVolexCluster($builder, $url);
        // Tambahan kondisi khusus untuk url sPSKJ2
        if ($url === 'sPSKJ2') {
            $builder->where('sn', 'AM03102536541724');
        }

        return $builder
            ->orderBy('created_at', 'DESC')
            ->limit(1)
            ->get();
    }

    public function getGridPowerMonthly($year, $month, $url)
    {
        $builder = $this->dbload
            ->table('tb_power_meter_data')
            ->select('AVG(active_power) AS active_power')
            ->where('kode_project', $url)
            ->where('YEAR(created_at)', $year)
            ->where('MONTH(created_at)', $month);

        // kondisi khusus SN
        if ($url === 'sPSKJ2') {
            $builder->where('sn', 'AM03102536541724');
        }

        return $builder->get()->getRowArray();
    }
    public function getGridPowerYearly($year, $url)
    {
        $builder = $this->dbload
            ->table('tb_power_meter_data')
            ->select('AVG(active_power) AS active_power')
            ->where('kode_project', $url)
            ->where('YEAR(created_at)', $year);

        // kondisi khusus SN
        if ($url === 'sPSKJ2') {
            $builder->where('sn', 'AM03102536541724');
        }

        return $builder->get()->getRowArray();
    }


    // Battrey
    //     public function getBatteryData($type, $date, $sn = 'null')
    //     {
    //     if ($type === 'daily') {

    //         return $this->dbbattery->query("
    //             SELECT 
    //                 a.created_at,
    //                 a.value AS power,
    //                 b.value AS current,
    //                 c.value AS voltage,
    //                 d.value AS soc,
    //                 e.value AS soh
    //             FROM tb_power_battery a
    //             JOIN tb_current_battery b ON a.created_at = b.created_at
    //             JOIN tb_voltage_battery c ON a.created_at = c.created_at
    //             JOIN tb_soc d ON a.created_at = d.created_at
    //             JOIN tb_soh e ON a.created_at = e.created_at
    //             WHERE DATE(a.created_at) = ?
    //             ORDER BY a.created_at DESC
    //             LIMIT 1
    //         ", [$date])->getRowArray();
    //     }

    //     if ($type === 'monthly') {

    //         [$year, $month] = array_map('intval', explode('-', $date));

    //         return $this->dbbattery->query("
    //             SELECT 
    //                 AVG(a.value) AS power,
    //                 AVG(b.value) AS current,
    //                 AVG(c.value) AS voltage,
    //                 AVG(d.value) AS soc,
    //                 AVG(e.value) AS soh
    //             FROM tb_power_battery a
    //             JOIN tb_current_battery b ON a.created_at = b.created_at
    //             JOIN tb_voltage_battery c ON a.created_at = c.created_at
    //             JOIN tb_soc d ON a.created_at = d.created_at
    //             JOIN tb_soh e ON a.created_at = e.created_at
    //             WHERE YEAR(a.created_at) = ?
    //               AND MONTH(a.created_at) = ?
    //         ", [$year, $month])->getRowArray();
    //     }

    //     if ($type === 'yearly') {

    //         $year = (int) $date;

    //         return $this->dbbattery->query("
    //             SELECT 
    //                 AVG(a.value) AS power,
    //                 AVG(b.value) AS current,
    //                 AVG(c.value) AS voltage,
    //                 AVG(d.value) AS soc,
    //                 AVG(e.value) AS soh
    //             FROM tb_power_battery a
    //             JOIN tb_current_battery b ON a.created_at = b.created_at
    //             JOIN tb_voltage_battery c ON a.created_at = c.created_at
    //             JOIN tb_soc d ON a.created_at = d.created_at
    //             JOIN tb_soh e ON a.created_at = e.created_at
    //             WHERE YEAR(a.created_at) = ?
    //         ", [$year])->getRowArray();
    //     }

    //     return null;
    // }

    //   public function getBatteryData($type, $date, $sn = null)
    //     {
    //     $snWhere  = '';
    //     $snParams = [];

    //     if ($sn !== null) {
    //         $snWhere  = ' AND sn = ? ';
    //         $snParams = [$sn];
    //     }

    //     /* =========================
    //      * DAILY → 5 minutes snapshot
    //      * ========================= */
    //     if ($type === 'daily') {

    //     if (!$date || !$sn) return null;

    //     $start = date('Y-m-d H:i:00', strtotime($date));
    //     $end   = date('Y-m-d H:i:59', strtotime($date));

    //     $getAgg = function ($table, $agg) use ($sn, $start, $end) {
    //         $row = $this->dbbattery->query("
    //             SELECT $agg(value) AS val
    //             FROM $table
    //             WHERE sn = ?
    //             AND created_at BETWEEN ? AND ?
    //         ", [$sn, $start, $end])->getRowArray();

    //         return (float) ($row['val'] ?? 0);
    //     };

    //     return [
    //         'power'   => $getAgg('tb_power_battery', 'SUM'),
    //         'current' => $getAgg('tb_current_battery', 'SUM'),
    //         'voltage' => $getAgg('tb_voltage_battery', 'AVG'),
    //         'soc'     => $getAgg('tb_soc', 'AVG'),
    //         'soh'     => $getAgg('tb_soh', 'AVG'),
    //     ];
    // }


    //     /* =========================
    //      * MONTHLY / YEARLY (range)
    //      * ========================= */
    //     if ($type === 'monthly') {
    //         [$year, $month] = explode('-', $date);
    //         $start = "$year-$month-01 00:00:00";
    //         $end   = date("Y-m-t 23:59:59", strtotime($start));
    //     } elseif ($type === 'yearly') {
    //         $start = "$date-01-01 00:00:00";
    //         $end   = "$date-12-31 23:59:59";
    //     } else {
    //         return null;
    //     }

    //     $getAgg = function ($table, $agg) use ($start, $end, $snWhere, $snParams) {
    //         $sql = "
    //             SELECT $agg(value) as val
    //             FROM $table
    //             WHERE created_at BETWEEN ? AND ?
    //             $snWhere
    //         ";
    //         $params = array_merge([$start, $end], $snParams);
    //         $row = $this->dbbattery->query($sql, $params)->getRowArray();
    //         return $row['val'] ?? 0;
    //     };

    //     return [
    //         'power'   => (float) $getAgg('tb_power_battery', 'SUM'),
    //         'current' => (float) $getAgg('tb_current_battery', 'SUM'),
    //         'voltage' => (float) $getAgg('tb_voltage_battery', 'AVG'),
    //         'soc'     => (float) $getAgg('tb_soc', 'AVG'),
    //         'soh'     => (float) $getAgg('tb_soh', 'AVG'),
    //         'time'    => null,
    //     ];
    // }


    public function getBatteryData($type, $date, $sn = null)
    {
        $snWhere  = '';
        $snParams = [];

        if ($sn !== null) {
            $snWhere  = ' AND sn = ? ';
            $snParams = [$sn];
        }

        /* =========================
     * DAILY → snapshot 5 menit
     * ========================= */
        if ($type === 'daily') {

            if (!$date || !$sn) return null;

            $onlyDate   = date('Y-m-d', strtotime($date));
            $targetSlot = date('Y-m-d H:i:00', floor(strtotime($date) / 300) * 300);

            $row = $this->dbbattery->query("
        SELECT 
            t.time_slot as created_at,
            p.value AS power,
            c.value AS current,
            v.value AS voltage,
            s.value AS soc,
            h.value AS soh
        FROM (
            SELECT DISTINCT 
                FROM_UNIXTIME(FLOOR(UNIX_TIMESTAMP(created_at) / 300) * 300) AS time_slot
            FROM tb_power_battery
            WHERE DATE(created_at) = ? AND sn = ?

            UNION

            SELECT DISTINCT 
                FROM_UNIXTIME(FLOOR(UNIX_TIMESTAMP(created_at) / 300) * 300) AS time_slot
            FROM tb_current_battery
            WHERE DATE(created_at) = ? AND sn = ?

            UNION

            SELECT DISTINCT 
                FROM_UNIXTIME(FLOOR(UNIX_TIMESTAMP(created_at) / 300) * 300) AS time_slot
            FROM tb_voltage_battery
            WHERE DATE(created_at) = ? AND sn = ?

            UNION

            SELECT DISTINCT 
                FROM_UNIXTIME(FLOOR(UNIX_TIMESTAMP(created_at) / 300) * 300) AS time_slot
            FROM tb_soc
            WHERE DATE(created_at) = ? AND sn = ?

            UNION

            SELECT DISTINCT 
                FROM_UNIXTIME(FLOOR(UNIX_TIMESTAMP(created_at) / 300) * 300) AS time_slot
            FROM tb_soh
            WHERE DATE(created_at) = ? AND sn = ?
        ) t
        LEFT JOIN (
            SELECT 
                FROM_UNIXTIME(FLOOR(UNIX_TIMESTAMP(created_at) / 300) * 300) AS time_slot,
                MAX(value) AS value
            FROM tb_power_battery
            WHERE DATE(created_at) = ? AND sn = ?
            GROUP BY time_slot
        ) p ON t.time_slot = p.time_slot
        LEFT JOIN (
            SELECT 
                FROM_UNIXTIME(FLOOR(UNIX_TIMESTAMP(created_at) / 300) * 300) AS time_slot,
                MAX(value) AS value
            FROM tb_current_battery
            WHERE DATE(created_at) = ? AND sn = ?
            GROUP BY time_slot
        ) c ON t.time_slot = c.time_slot
        LEFT JOIN (
            SELECT 
                FROM_UNIXTIME(FLOOR(UNIX_TIMESTAMP(created_at) / 300) * 300) AS time_slot,
                MAX(value) AS value
            FROM tb_voltage_battery
            WHERE DATE(created_at) = ? AND sn = ?
            GROUP BY time_slot
        ) v ON t.time_slot = v.time_slot
        LEFT JOIN (
            SELECT 
                FROM_UNIXTIME(FLOOR(UNIX_TIMESTAMP(created_at) / 300) * 300) AS time_slot,
                MAX(value) AS value
            FROM tb_soc
            WHERE DATE(created_at) = ? AND sn = ?
            GROUP BY time_slot
        ) s ON t.time_slot = s.time_slot
        LEFT JOIN (
            SELECT 
                FROM_UNIXTIME(FLOOR(UNIX_TIMESTAMP(created_at) / 300) * 300) AS time_slot,
                MAX(value) AS value
            FROM tb_soh
            WHERE DATE(created_at) = ? AND sn = ?
            GROUP BY time_slot
        ) h ON t.time_slot = h.time_slot
        WHERE t.time_slot = ?
        LIMIT 1
    ", [
                $onlyDate,
                $sn,
                $onlyDate,
                $sn,
                $onlyDate,
                $sn,
                $onlyDate,
                $sn,
                $onlyDate,
                $sn,

                $onlyDate,
                $sn,
                $onlyDate,
                $sn,
                $onlyDate,
                $sn,
                $onlyDate,
                $sn,
                $onlyDate,
                $sn,

                $targetSlot
            ])->getRowArray();

            if (!$row) {
                return [
                    'power'   => 0,
                    'current' => 0,
                    'voltage' => 0,
                    'soc'     => 0,
                    'soc_min' => 0,
                    'soc_max' => 0,
                    'soh'     => 0,
                    'time'    => $targetSlot,
                ];
            }

            $socVal = (float) ($row['soc'] ?? 0);

            return [
                'power'   => (float) ($row['power'] ?? 0),
                'current' => (float) ($row['current'] ?? 0),
                'voltage' => (float) ($row['voltage'] ?? 0),
                'soc'     => $socVal,
                'soc_min' => $socVal,
                'soc_max' => $socVal,
                'soh'     => (float) ($row['soh'] ?? 0),
                'time'    => $row['created_at'] ?? $targetSlot,
            ];
        }

        /* =========================
     * MONTHLY / YEARLY (range)
     * ========================= */
        if ($type === 'monthly') {
            [$year, $month] = explode('-', $date);
            $start = "$year-$month-01 00:00:00";
            $end   = date("Y-m-t 23:59:59", strtotime($start));
        } elseif ($type === 'yearly') {
            $start = "$date-01-01 00:00:00";
            $end   = "$date-12-31 23:59:59";
        } else {
            return null;
        }

        // helper agregasi umum
        $getAgg = function ($table, $agg) use ($start, $end, $snWhere, $snParams) {
            $sql = "
            SELECT $agg(value) AS val
            FROM $table
            WHERE created_at BETWEEN ? AND ?
            $snWhere
        ";
            $params = array_merge([$start, $end], $snParams);
            $row = $this->dbbattery->query($sql, $params)->getRowArray();
            return (float) ($row['val'] ?? 0);
        };

        // SOC min / max / avg (range)
        $socAgg = $this->dbbattery->query("
        SELECT
            MIN(value) AS min_soc,
            MAX(value) AS max_soc,
            AVG(value) AS avg_soc
        FROM tb_soc
        WHERE created_at BETWEEN ? AND ?
        $snWhere
        AND value > 0
    ", array_merge([$start, $end], $snParams))->getRowArray();

        return [
            'power'    => $getAgg('tb_power_battery', 'SUM'),
            'current'  => $getAgg('tb_current_battery', 'SUM'),
            'voltage'  => $getAgg('tb_voltage_battery', 'AVG'),

            'soc'     => $getAgg('tb_soc', 'AVG'),
            'soc_min'  => (float) ($socAgg['min_soc'] ?? 0),
            'soc_max'  => (float) ($socAgg['max_soc'] ?? 0),

            'soh'      => $getAgg('tb_soh', 'AVG'),
            'time'     => null,
        ];
    }


    public function getBatterySocLimit()
    {
        return $this->dbbattery->table('tb_soc_limit_battery')
            ->select('soc_low, soc_hi')
            ->orderBy('id_data', 'DESC')
            ->limit(1)
            ->get()
            ->getRowArray();
    }

    public function getLastDailyEnergiInverter($sn)
    {
        $row = $this->inverter_v3
            ->table('tb_inverter_data')
            ->select('daily_energi')
            ->where('sn', $sn)
            ->orderBy('created_at', 'DESC')
            ->limit(1)
            ->get()
            ->getRowArray();

        return (float) ($row['daily_energi'] ?? 0);
    }

    public function getTodayEnergyPotential(string $date, string $url_akses, $cluster = null): float
    {
        $totalPotential = 0;

        // ambil project
        $projects = ($url_akses === 'all')
            ? $this->Projectmodel->getAllProject()->getResultArray()
            : [$this->Projectmodel->getProjectByUrl($url_akses)];
        $countActiveInverter = $this->countActiveInverter($url_akses, $cluster);

        foreach ($projects as $project) {

            $url = $project['url_akses'];

            // cuaca hari ini
            $irradiance = $this
                ->cuacaToday($url, $date, $cluster)
                ->getResult();

            // cluster
            $clusters = $this->Projectmodel
                ->getClusterByProject($url)
                ->getResultArray();

            foreach ($clusters as $lc) {
                if (
                    $url === '3huKI9' && in_array((string) $cluster, ['14', '15'], true)
                    && (int) $lc['id_cluster'] !== (int) $cluster
                ) {
                    continue;
                }
                foreach ($irradiance as $ir) {

                    // 🔒 optional: batasi jam operasi
                    $hour = (int) $ir->jam;
                    if ($hour < 6 || $hour > 18) {
                        continue;
                    }

                    $solarValue = $ir->solar;

                    if ($url_akses === 'RLbTfs') {
                        $solarValue = ($ir->solar * 0.32) + $ir->solar;
                    }


                    $ep = (
                        $lc['modul_area']
                        * $lc['efesiensi_modul']
                        * $solarValue
                    ) / 1000;

                    $totalPotential += round($ep, 2);
                }
            }
        }

        return $url_akses === '3huKI9' && !$countActiveInverter ? 0.0 : round($totalPotential / $countActiveInverter, 2);
    }
    public function getLastDataTimestampByDevice($id_device)
    {
        // ambil device
        $device = $this->dbsmart
            ->table('tb_devices')
            ->select('kode_project, id_cluster, sn, device_type')
            ->where('id_device', $id_device)
            ->get()
            ->getRowArray();

        if (!$device) {
            return null;
        }

        $row = null;
        $field = null;

        // tentukan sumber data
        if ($device['device_type'] === 'Inverter') {
            $row = $this->inverter_v3
                ->table('tb_inverter_data')
                ->select('created_at')
                ->where('sn', $device['sn'])
                ->orderBy('created_at', 'DESC')
                ->limit(1)
                ->get()
                ->getRowArray();
            $field = 'created_at';
        } elseif ($device['device_type'] === 'Energy Meter') {
            $row = $this->dbmeter
                ->table('tbl_monitoring_kwh')
                ->select('created')
                ->where('kode_project', $device['kode_project'])
                ->where($device['kode_project'] === '3huKI9' ? ['id_cluster' => $device['id_cluster']] : [])
                ->orderBy('created', 'DESC')
                ->limit(1)
                ->get()
                ->getRowArray();
            $field = 'created';
        } elseif ($device['device_type'] === 'Sensor') {
            $row = $this->dbsmart
                ->table('tbl_detail_cuaca')
                ->select('date')
                ->where('url_akses', $device['kode_project'])
                ->orderBy('date', 'DESC')
                ->limit(1)
                ->get()
                ->getRowArray();
            $field = 'date';
        } elseif ($device['device_type'] === 'Power Meter') {
            $row = $this->dbload
                ->table('tb_power_meter_data')
                ->select('created_at')
                ->where('sn', $device['sn'])
                ->orderBy('created_at', 'DESC')
                ->limit(1)
                ->get()
                ->getRowArray();
            $field = 'created_at';
        } elseif ($device['device_type'] === 'Genset') {
            // $table = ($device['sn'] === 'G-001') ? 'tb_dg1' : 'tb_dg2';

            // $row = $this->dbdg
            //     ->table($table)
            //     ->select('created_at')
            //     ->where('id_device', $id_device)
            //     ->orderBy('created_at', 'DESC')
            //     ->limit(1)
            //     ->get()
            //     ->getRowArray();
            // $field = 'created_at';

            $tableMapping = [
                'G-001' => 'tb_dg1',
                'G-002' => 'tb_dg2',
                'G-003' => 'tb_dg3',
                'G-004' => 'tb_dg4',
            ];

            $table = $tableMapping[$device['sn']] ?? null;

            // Jika SN tidak terdaftar
            if ($table === null) {
                return null;
            }

            $builder = $this->dbdg
                ->table($table)
                ->select('created_at');

            if (in_array($device['sn'], ['G-003', 'G-004'], true)) {

                // Khusus genset baru
                $builder->where('url_akses', $device['kode_project']);
            } else {

                // Logic existing DG1 dan DG2
                $builder->where('id_device', $id_device);
            }

            $row = $builder
                ->orderBy('created_at', 'DESC')
                ->limit(1)
                ->get()
                ->getRowArray();

            $field = 'created_at';
        } elseif ($device['device_type'] === 'Battery') {
            $row = $this->dbbattery
                ->table('tb_power_battery')
                ->select('created_at')
                ->orderBy('created_at', 'DESC')
                ->limit(1)
                ->get()
                ->getRowArray();
            $field = 'created_at';
        } elseif ($device['device_type'] === 'Datalogger') {
            $row = $this->dbload
                ->table('tb_pv_power')
                ->select('created_at')
                ->where('url_akses', $device['kode_project'])
                ->orderBy('created_at', 'DESC')
                ->limit(1)
                ->get()
                ->getRowArray();
            $field = 'created_at';
        }

        return ($row && isset($row[$field]))
            ? strtotime($row[$field])
            : null;
    }


    public function getActiveAlarms($url = null)
    {
        $builder = $this->dbalarm->table('tb_alarm_system a');
        $builder->select('a.id_alarm, a.code, a.kode_project, a.id_cluster,a.created_at, a.sn, a.status, a.clearance_type,
                 a.clearance_time,b.code_response,b.name,b.cause, b.suggestion,b.severity');
        // $builder->join('tb_master_alarm b', 'a.code = b.code');
        $this->joinMasterAlarmByProject($builder, $url);
        $builder->where('a.status', 0);
        $builder->where('b.is_show', 1);

        if ($url !== 'all') {
            $this->filterAlarmProjects($builder, $url);
        }
        return $builder->get()->getResultArray();
    }
    public function countActiveAlarms(): int
    {
        return $this->dbalarm->table('tb_alarm_system a')
            ->join('tb_master_alarm b', 'a.code = b.code')
            ->where('a.status', '0')
            ->where('b.is_show', '1')
            ->countAllResults();
    }

    public function getEnergyPotentialByRange($startDate, $endDate, $url_akses): float
    {
        $totalPotential = 0;

        $projects = ($url_akses === 'all')
            ? $this->Projectmodel->getAllProject()->getResultArray()
            : [$this->Projectmodel->getProjectByUrl($url_akses)];

        $countActiveInverter = $this->countActiveInverter($url_akses);

        foreach ($projects as $project) {

            $url = $project['url_akses'];

            $irradiance = $this
                ->cuacaRange($url, $startDate, $endDate)
                ->getResult();

            $clusters = $this->Projectmodel
                ->getClusterByProject($url)
                ->getResultArray();

            foreach ($clusters as $lc) {

                foreach ($irradiance as $ir) {

                    $hour = (int) $ir->jam;
                    if ($hour < 6 || $hour > 18) {
                        continue;
                    }

                    $solarValue = $ir->solar;

                    if ($url_akses === 'RLbTfs') {
                        $solarValue = ($ir->solar * 0.32) + $ir->solar;
                    }

                    $ep = ($lc['modul_area'] * $lc['efesiensi_modul'] * $solarValue) / 1000; // kWh
                    $totalPotential += round($ep, 2);
                }
            }
        }

        return round($totalPotential / $countActiveInverter, 2);
    }

    // public function getEnergiInverterByRange($sn, $startDate, $endDate): float
    // {
    //     $endDate = date('Y-m-d', strtotime($endDate . ' +1 day'));

    //     $row = $this->inverter_v3
    //         ->table('tb_inverter_data')
    //         ->select('SUM(daily_energi) as total')
    //         ->where('sn', $sn)
    //         ->where('DATE(created_at) >=', $startDate)
    //         ->where('DATE(created_at) <', $endDate)
    //         ->where("DATE_FORMAT(created_at, '%H') >= '06'")
    //         ->where("DATE_FORMAT(created_at, '%H') <= '18'")
    //         ->get()
    //         ->getRowArray();

    //     return (float) ($row['total'] ?? 0);
    // }

    public function getEnergiInverterByRange(string $sn, string $startDate, string $endDate): float
    {
        // endExclusive = endDate + 1 day (exclusive)
        $endExclusive = date('Y-m-d', strtotime($endDate . ' +1 day'));

        $startDT = $startDate . ' 00:00:00';
        $endDT   = $endExclusive . ' 00:00:00';

        // Subquery: ambil max created_at per hari di jam operasional
        $sub = $this->inverter_v3->table('tb_inverter_data')
            ->select("DATE(created_at) AS d, MAX(created_at) AS max_created_at", false)
            ->where('sn', $sn)
            ->where('created_at >=', $startDT)
            ->where('created_at <',  $endDT)
            ->where("TIME(created_at) >=", '05:00:00')
            ->where("TIME(created_at) <=", '18:30:00')
            ->groupBy("DATE(created_at)");

        // Query utama: join ke record terakhir itu lalu SUM daily_energi-nya
        $row = $this->inverter_v3->table('tb_inverter_data t')
            ->select("COALESCE(SUM(t.daily_energi),0) AS total", false)
            ->join("({$sub->getCompiledSelect()}) last", "DATE(t.created_at)=last.d AND t.created_at=last.max_created_at", "INNER", false)
            ->where('t.sn', $sn)
            ->get()
            ->getRowArray();

        return (float)($row['total'] ?? 0);
    }


    public function cuacaRange($url, $startDate, $endDate)
    {
        $endDate = date('Y-m-d', strtotime($endDate . ' +1 day'));
        $builder = $this->db->table('tbl_detail_cuaca');

        $builder->select("
        DATE_FORMAT(date, '%H') as jam,
        AVG(solarradiation) as solar
    ")
            ->where('date_new >=', $startDate)
            ->where('date_new <', $endDate)
            ->where("DATE_FORMAT(date, '%H') >= '06'")
            ->where("DATE_FORMAT(date, '%H') <= '18'");

        if ($url !== null && $url !== 'all') {
            $builder->where('url_akses', $url);
        }

        $builder->groupBy("DATE_FORMAT(date, '%Y-%m-%d %H')");

        return $builder->get();
    }

    public function getTargetPrYear($kode_project, $year)
    {
        return $this->db->table('tb_pr_reference')
            ->select('pr')
            ->where('kode_project', $kode_project)
            ->where('tahun', $year)
            ->orderBy('created_at', 'DESC')
            ->limit(1)
            ->get()
            ->getRowArray();
    }


    public function realEnergyByDailyRealtime5Minute($url = null, $date = null, $id_cluster = null)
    {
        $date = $date ?? date('Y-m-d');

        $builder = $this->dbmeter->table('tbl_monitoring_kwh')
            ->select('
            date,
            time,
            kwh_export / 1000 AS ex,
            kwh_import / 1000 AS im,
            fkm_utama,
            id_cluster
        ', false) // ← WAJIB false
            ->where('date', $date)
            ->where('time >=', '06:00:00')
            ->where('time <=', '18:00:00')
            ->orderBy('time', 'ASC');

        if ($url !== null && $url !== 'all') {
            $builder->where('kode_project', $url);
        }

        if ($id_cluster && $id_cluster !== 'all') {
            $builder->where('id_cluster', $id_cluster);
        }

        return $builder->get()->getResultArray();
    }


    public function cuacaToday5Minute($url = null, $today = null)
    {
        $today = $today ?? date('Y-m-d');

        $builder = $this->db->table('tbl_detail_cuaca')
            ->select("date, solarradiation as solar")
            ->where('date_new', $today)
            ->where("TIME(date) >=", "06:00:00")
            ->where("TIME(date) <=", "18:00:00")
            ->orderBy('date', 'ASC');

        if ($url !== null && $url !== 'all') {
            $this->filterSensor($builder, $url);
        }

        return $builder->get()->getResult();
    }


    // public function getTotalPowerRealtime($date)
    // {
    //     $startDate = $date . ' 00:00:00';
    //     $endDate   = $date . ' 23:59:59';

    //     $builder = $this->dbdg->table('tb_dg1 a')
    //         ->select('a.created_at, (a.power + b.power) as total_power')
    //         ->join('tb_dg2 b', 'a.created_at = b.created_at')
    //         ->where('a.created_at >=', $startDate)
    //         ->where('a.created_at <=', $endDate);

    //     return $builder->orderBy('a.created_at', 'DESC')
    //                   ->limit(1)
    //                   ->get()
    //                   ->getRowArray();
    // }

    public function getTotalPowerRealtime($date)
    {
        $startDate = $date . ' 00:00:00';
        $endDate   = $date . ' 23:59:59';

        $builder = $this->dbdg->table('tb_dg1 a')
            ->select('
                a.created_at,
                (
                    COALESCE(a.power, 0) +
                    COALESCE(b.power, 0) +
                    COALESCE(c.power, 0) +
                    COALESCE(d.power, 0)
                ) AS total_power
            ', false)
            ->join(
                'tb_dg2 b',
                'a.created_at = b.created_at 
                 AND a.url_akses = b.url_akses'
            )
            ->join(
                'tb_dg3 c',
                'a.created_at = c.created_at 
                 AND a.url_akses = c.url_akses',
                'left'
            )
            ->join(
                'tb_dg4 d',
                'a.created_at = d.created_at 
                 AND a.url_akses = d.url_akses',
                'left'
            )
            ->where('a.url_akses', 'RLbTfs')
            ->where('a.created_at >=', $startDate)
            ->where('a.created_at <=', $endDate);

        return $builder->orderBy('a.created_at', 'DESC')
            ->limit(1)
            ->get()
            ->getRowArray();
    }



    public function getTotalPowerMonthly($month, $year = null)
    {
        // Kalau $month berformat YYYY-MM
        $year = (int) substr($month, 0, 4);
        $monthNum = (int) substr($month, 5, 2);

        $builder = $this->dbdg->table('tb_dg1 a')
            ->selectSum('(a.power + b.power)', 'total_power')
            ->join('tb_dg2 b', 'a.created_at = b.created_at')
            ->where('MONTH(a.created_at)', $monthNum)
            ->where('YEAR(a.created_at)', $year);

        return $builder->get()->getRowArray()['total_power'];
    }



    public function getTotalPowerYearly($year)
    {
        $builder = $this->dbdg->table('tb_dg1 a')
            ->selectSum('(a.power + b.power)', 'total_power')
            ->join('tb_dg2 b', 'a.created_at = b.created_at')
            ->where('YEAR(a.created_at)', $year);

        return $builder->get()->getRowArray()['total_power'];
    }


    public function getDowntime($url_akses, $category, $filter)
    {
        $builder = $this->db->table('tb_trip');

        $builder->select("
        SUM(
            (TIME_TO_SEC(end_hours) - TIME_TO_SEC(start_hours)) / 3600
        ) as total_hours
    ");

        if ($url_akses !== 'all') {
            $builder->where('url_akses', $url_akses);
        }

        $builder->where('category', $category);

        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $filter)) {
            $builder->where('date', $filter);
        } elseif (preg_match('/^\d{4}-\d{2}$/', $filter)) {
            $builder->where('YEAR(date)', substr($filter, 0, 4));
            $builder->where('MONTH(date)', substr($filter, 5, 2));
        } elseif (preg_match('/^\d{4}$/', $filter)) {
            $builder->where('YEAR(date)', $filter);
        }

        $result = $builder->get()->getRow();

        return (float) ($result->total_hours ?? 0);
    }



    // energy summary
    // public function summaryEnergy($url, $month)
    // {
    //     $start = $month . '-01';
    //     $end   = date('Y-m-t', strtotime($start));

    //     return $this->db->table('tb_summary_energy')
    //         ->where('kode_project', $url)
    //         ->where('created >=', $start)
    //         ->where('created <=', $end)
    //         ->get()
    //         ->getResultArray();
    // }

    public function summaryEnergy($url, $month, $cluster = null)
    {
        $start = $month . '-01';
        $end   = date('Y-m-t', strtotime($start));

        return $this->summaryTable($url, $cluster)
            ->select('*')
            ->select('created AS date') // alias di sini
            ->where('kode_project', $url)
            ->where('created >=', $start)
            ->where('created <=', $end)
            ->get()
            ->getResultArray();
    }


    public function summaryEnergyDaily($url, $date, $cluster = null)
    {
        return $this->summaryTable($url, $cluster)
            ->where('kode_project', $url)
            ->where('DATE(created)', $date)
            ->get()
            ->getResultArray();
    }

    public function summaryEnergyYear($url, $year, $cluster = null)
    {
        // Pastikan format tahun valid (4 digit angka)
        if (!preg_match('/^\d{4}$/', $year)) {
            return [];
        }

        $start = $year . '-01-01';
        $end   = $year . '-12-31';

        return $this->summaryTable($url, $cluster)
            ->select('SUM(energy_production) as energy_production, MONTH(created) as month')
            ->where('kode_project', $url)
            ->where('created >=', $start)
            ->where('created <=', $end)
            ->groupBy('MONTH(created)')
            ->orderBy('month', 'ASC')
            ->get()
            ->getResultArray();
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
          AND (
                string_name LIKE 'PV%'
                OR string_name LIKE 'MPPT%'
              )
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
        AND (
                string_name LIKE 'PV%'
                OR string_name LIKE 'MPPT%'
              )        ORDER BY created_at ASC, string_name ASC
    ");
    }

    public function getSystemReliabilityRawRange($url_akses = null, string $start_month, string $end_month, $id_cluster = 'all')
    {
        // start_month / end_month format: YYYY-MM
        $start = $start_month . '-01';
        $end   = date('Y-m-t', strtotime($end_month . '-01'));

        $builder = $this->db->table('tb_trip t')
            ->select("
            DATE_FORMAT(t.date, '%Y-%m') AS period,
            COALESCE(SUM(TIME_TO_SEC(t.hours)) / 3600, 0) AS outage_hours,
            COUNT(DISTINCT t.id_trip) AS failure_freq
        ", false)
            ->where('t.date >=', $start)
            ->where('t.date <=', $end)
            ->where('t.category', 'PLTS');

        if ($url_akses !== 'all' && $url_akses !== null) {
            $builder->where('t.url_akses', $url_akses);
        }

        if (!empty($id_cluster) && $id_cluster !== 'all') {
            $builder->where('t.id_cluster', $id_cluster);
        }

        // ✅ group per bulan dalam range
        $builder->groupBy("YEAR(t.date), MONTH(t.date)");

        return $builder->get()->getResultArray();
    }


    public function getServiceHoursMonthlySummary(string $filterValue, string $urlAkses): array
    {
        $year  = date('Y', strtotime($filterValue));
        $month = date('m', strtotime($filterValue));
        $days  = cal_days_in_month(CAL_GREGORIAN, (int) $month, (int) $year);

        $rows = $this->dbsmart->table('tb_summary_operation')
            ->select('created, pv_system_number, `12_hr_dg_system`, on_grid_number')
            ->where('kode_project', $urlAkses)
            ->where('YEAR(created)', $year)
            ->where('MONTH(created)', $month)
            ->get()
            ->getResultArray();

        $map = [];
        foreach ($rows as $row) {
            $day = (int) date('d', strtotime($row['created']));
            $map[$day] = [
                'pv'      => (float) ($row['pv_system_number'] ?? 0),
                'genset'  => (float) ($row['12_hr_dg_system'] ?? 0),
                'hybrid'  => (float) ($row['on_grid_number'] ?? 0),
            ];
        }

        $labels  = [];
        $pv      = [];
        $hybrid  = [];
        $genset  = [];

        for ($d = 1; $d <= $days; $d++) {
            $labels[]  = str_pad((string) $d, 2, '0', STR_PAD_LEFT);
            $pv[]      = round($map[$d]['pv'] ?? 0, 2);
            $hybrid[]  = round($map[$d]['hybrid'] ?? 0, 2);
            $genset[]  = round($map[$d]['genset'] ?? 0, 2);
        }

        return [
            'labels'  => $labels,
            'pv'      => $pv,
            'hybrid'  => $hybrid,
            'genset'  => $genset,
        ];
    }

    public function getServiceHoursAnnualSummary(string $filterValue, string $urlAkses): array
    {
        $year = (int) $filterValue;

        $rows = $this->dbsmart->table('tb_summary_operation')
            ->select("
            MONTH(created) AS month_no,
            SUM(CAST(pv_system_number AS DECIMAL(10,2))) AS total_pv,
            SUM(CAST(`12_hr_dg_system` AS DECIMAL(10,2))) AS total_genset,
            SUM(CAST(on_grid_number AS DECIMAL(10,2))) AS total_hybrid
        ")
            ->where('kode_project', $urlAkses)
            ->where('YEAR(created)', $year)
            ->groupBy('MONTH(created)')
            ->orderBy('MONTH(created)', 'ASC')
            ->get()
            ->getResultArray();

        $map = [];
        foreach ($rows as $row) {
            $monthNo = (int) $row['month_no'];
            $map[$monthNo] = [
                'pv'      => (float) ($row['total_pv'] ?? 0),
                'genset'  => (float) ($row['total_genset'] ?? 0),
                'hybrid'  => (float) ($row['total_hybrid'] ?? 0),
            ];
        }

        $labels  = [];
        $pv      = [];
        $hybrid  = [];
        $genset  = [];

        for ($m = 1; $m <= 12; $m++) {
            $labels[]  = date('M', mktime(0, 0, 0, $m, 1));
            $pv[]      = round($map[$m]['pv'] ?? 0, 2);
            $hybrid[]  = round($map[$m]['hybrid'] ?? 0, 2);
            $genset[]  = round($map[$m]['genset'] ?? 0, 2);
        }

        return [
            'labels'  => $labels,
            'pv'      => $pv,
            'hybrid'  => $hybrid,
            'genset'  => $genset,
        ];
    }
    public function getDowntimeRange($url_akses, $category, $start_month, $end_month)
    {
        $start = $start_month . '-01';
        $end   = date('Y-m-t', strtotime($end_month . '-01'));

        $builder = $this->db->table('tb_trip');

        $builder->select("
        SUM((TIME_TO_SEC(end_hours) - TIME_TO_SEC(start_hours)) / 3600) as total_hours
    ");

        if ($url_akses !== 'all') {
            $builder->where('url_akses', $url_akses);
        }

        $builder->where('category', $category);
        $builder->where('date >=', $start);
        $builder->where('date <=', $end);

        $result = $builder->get()->getRow();

        return (float) ($result->total_hours ?? 0);
    }


    public function getTotalPowerRealtimeDaily($date)
    {
        $startDate = $date . ' 00:00:00';
        $endDate   = $date . ' 23:59:59';

        return $this->dbdg->table('tb_dg1 a')
            ->select('a.created_at, (a.power + b.power) as total_power')
            ->join('tb_dg2 b', 'a.created_at = b.created_at')
            ->where('a.created_at >=', $startDate)
            ->where('a.created_at <=', $endDate)
            ->orderBy('a.created_at', 'ASC')
            ->get()
            ->getResultArray();
    }


    public function getGridPowerRealtimeDaily($date, $url)
    {
        $builder = $this->dbload
            ->table('tb_power_meter_data')
            ->select('active_power, created_at')
            ->where('kode_project', $url)
            ->where('created_at >=', $date . ' 00:00:00')
            ->where('created_at <=', $date . ' 23:59:59');

        if ($url === 'sPSKJ2') {
            $builder->where('sn', 'AM03102536541724');
        }

        return $builder
            ->orderBy('created_at', 'ASC')
            ->get()
            ->getResultArray();
    }


    // public function reportLoadHourly($date, $url_akses, $id_cluster = null)
    // {
    //     $builder = $this->dbload
    //         ->table('tb_load_customer')
    //         ->select("
    //             HOUR(created_at) AS jam,
    //             ROUND(MAX(power),2) AS max_load,
    //             ROUND(MIN(power),2) AS min_load,
    //             ROUND(AVG(power),2) AS avg_load
    //         ")
    //         ->where('DATE(created_at)', $date)
    //         ->where('url_akses', $url_akses);

    //     // jika nanti mau filter cluster
    //     if ($id_cluster !== null) {
    //         $builder->where('id_cluster', $id_cluster);
    //     }

    //     $builder->where('TIME(created_at) >=', '06:00:00')
    //         ->where('TIME(created_at) <=', '18:59:59')
    //         ->groupBy('HOUR(created_at)')
    //         ->orderBy('HOUR(created_at)', 'ASC');

    //     return $builder->get();
    // }


    public function reportLoadHourly($date, $url_akses, $id_cluster = null)
    {
        $startDate = $date . ' 06:00:00';
        $endDate   = $date . ' 19:00:00';

        $builder = $this->dbload
            ->table('tb_load_customer')
            ->select("
            created_at,
            CAST(power AS DECIMAL(20,6)) AS power,
            HOUR(created_at) AS jam
        ", false)
            ->where('created_at >=', $startDate)
            ->where('created_at <',  $endDate)
            ->where('url_akses', $url_akses)
            ->orderBy('created_at', 'ASC');

        if ($id_cluster !== null) {
            $builder->where('id_cluster', $id_cluster);
        }

        return $builder->get();
    }

    public function reportLoadDailyMonth($month, $url_akses, $id_cluster = null)
    {
        $builder = $this->dbload
            ->table('tb_load_customer')
            ->select("
                DAY(created_at) AS hari,
                ROUND(MAX(power), 2) AS max_load,
                ROUND(MIN(power), 2) AS min_load,
                ROUND(AVG(power), 2) AS avg_load
            ")
            ->where("DATE_FORMAT(created_at, '%Y-%m') =", $month)
            ->where('url_akses', $url_akses);

        // jika nanti mau filter per cluster
        if ($id_cluster !== null) {
            $builder->where('id_cluster', $id_cluster);
        }

        $builder->groupBy('DAY(created_at)')
            ->orderBy('DAY(created_at)', 'ASC');

        return $builder->get();
    }


    public function summaryEnergyMonth($url, $month, $cluster = null)
    {
        $builder = $this->summaryTable($url, $cluster);
        $builder->selectSum('energy_production', 'energy_production');
        $builder->where('kode_project', $url);
        $builder->where('DATE_FORMAT(created, "%Y-%m") =', $month);

        return $builder->get()->getRowArray();
    }

    public function realEnergyRealtimeOneDay($url = null, $date = null, $id_cluster = null)
    {
        $params = [];
        $urlWhere = '';
        $dateWhere = '';
        $clusterWhere = '';

        if ($url !== 'all' && $url !== null) {
            $urlWhere = ' AND kode_project = ? ';
            $params[] = $url;
        }

        if ($date !== null) {
            $dateWhere = ' AND DATE(date) = ? ';
            $params[] = $date;
        }

        if ($id_cluster !== 'all' && $id_cluster !== null) {
            $clusterWhere = ' AND id_cluster = ? ';
            $params[] = $id_cluster;
        }

        $sql = "
            SELECT 
                v.date,
                v.id_cluster,
                v.fkm_utama,
                u1.kwh_export / 1000 AS first_ex,
                u1.kwh_import / 1000 AS first_im,
                u2.kwh_export / 1000 AS last_ex,
                u2.kwh_import / 1000 AS last_im
            FROM (
                SELECT 
                    DATE(date) AS date,
                    id_cluster,
                    kode_project,
                    fkm_utama,
                    MIN(id_monitoring) AS mindt,
                    MAX(id_monitoring) AS maxdt
                FROM tbl_monitoring_kwh
                WHERE 1=1
                  $urlWhere
                  $dateWhere
                  $clusterWhere
                GROUP BY DATE(date), id_cluster, kode_project, fkm_utama
            ) v
            JOIN tbl_monitoring_kwh u1 ON u1.id_monitoring = v.mindt
            JOIN tbl_monitoring_kwh u2 ON u2.id_monitoring = v.maxdt
        ";

        return $this->dbmeter->query($sql, $params);
    }


    private function calculateMedian(array $values): float
    {
        $values = array_values(array_filter($values, function ($v) {
            return $v !== null && $v !== '';
        }));

        if (empty($values)) {
            return 0;
        }

        sort($values, SORT_NUMERIC);
        $count = count($values);
        $middle = (int) floor($count / 2);

        if ($count % 2) {
            return (float) $values[$middle];
        }

        return (float) (($values[$middle - 1] + $values[$middle]) / 2);
    }

    public function getPvPowerMedianHourlyDaily($date, $url, $snList = [])
    {
        if (empty($snList)) {
            return [];
        }

        $rows = $this->inverter_v3
            ->table('tb_inverter_data')
            ->select('created_at, active_power')
            ->where('kode_project', $url)
            ->whereIn('sn', $snList)
            ->where('created_at >=', $date . ' 00:00:00')
            ->where('created_at <=', $date . ' 23:59:59')
            ->orderBy('created_at', 'ASC')
            ->get()
            ->getResultArray();

        $sumPerTimestamp = [];

        foreach ($rows as $row) {
            if (empty($row['created_at'])) {
                continue;
            }

            $timestamp = date('Y-m-d H:i:s', strtotime($row['created_at']));

            if (!isset($sumPerTimestamp[$timestamp])) {
                $sumPerTimestamp[$timestamp] = 0;
            }

            $sumPerTimestamp[$timestamp] += (float) $row['active_power'];
        }

        $perHourValues = [];

        foreach ($sumPerTimestamp as $timestamp => $totalPower) {
            $hour = (int) date('H', strtotime($timestamp));

            if ($hour >= 6 && $hour <= 18) {
                $perHourValues[$hour][] = $totalPower;
            }
        }

        $result = [];
        for ($hour = 6; $hour <= 18; $hour++) {
            $result[$hour] = round($this->calculateMedian($perHourValues[$hour] ?? []), 2);
        }

        return $result;
    }


    // public function getGensetPowerMedianHourlyDaily($date)
    // {
    //     $startDate = $date . ' 00:00:00';
    //     $endDate   = $date . ' 23:59:59';

    //     $rows = $this->dbdg->table('tb_dg1 a')
    //         ->select('a.created_at, (a.power + b.power) as total_power')
    //         ->join('tb_dg2 b', 'a.created_at = b.created_at')
    //         ->where('a.created_at >=', $startDate)
    //         ->where('a.created_at <=', $endDate)
    //         ->orderBy('a.created_at', 'ASC')
    //         ->get()
    //         ->getResultArray();

    //     $perHourValues = [];

    //     foreach ($rows as $row) {
    //         if (empty($row['created_at'])) {
    //             continue;
    //         }

    //         $hour = (int) date('H', strtotime($row['created_at']));

    //         if ($hour >= 6 && $hour <= 18) {
    //             $perHourValues[$hour][] = (float) $row['total_power'];
    //         }
    //     }

    //     $result = [];
    //     for ($hour = 6; $hour <= 18; $hour++) {
    //         $result[$hour] = round($this->calculateMedian($perHourValues[$hour] ?? []), 2);
    //     }

    //     return $result;
    // }

    public function getGensetPowerMedianHourlyDaily($date)
    {
        $startDate = $date . ' 00:00:00';
        $endDate   = $date . ' 23:59:59';

        $rows = $this->dbdg->table('tb_dg1 a')
            ->select('
            a.created_at,
            (
                COALESCE(a.power, 0) +
                COALESCE(b.power, 0) +
                COALESCE(c.power, 0) +
                COALESCE(d.power, 0)
            ) AS total_power
        ', false)
            ->join(
                'tb_dg2 b',
                'a.created_at = b.created_at
             AND a.url_akses = b.url_akses'
            )
            ->join(
                'tb_dg3 c',
                'a.created_at = c.created_at
             AND a.url_akses = c.url_akses',
                'left'
            )
            ->join(
                'tb_dg4 d',
                'a.created_at = d.created_at
             AND a.url_akses = d.url_akses',
                'left'
            )
            ->where('a.url_akses', 'RLbTfs')
            ->where('a.created_at >=', $startDate)
            ->where('a.created_at <=', $endDate)
            ->orderBy('a.created_at', 'ASC')
            ->get()
            ->getResultArray();

        $perHourValues = [];

        foreach ($rows as $row) {
            if (empty($row['created_at'])) {
                continue;
            }

            $hour = (int) date('H', strtotime($row['created_at']));

            if ($hour >= 6 && $hour <= 18) {
                $perHourValues[$hour][] = (float) $row['total_power'];
            }
        }

        $result = [];

        for ($hour = 6; $hour <= 18; $hour++) {
            $result[$hour] = round(
                $this->calculateMedian($perHourValues[$hour] ?? []),
                2
            );
        }

        return $result;
    }

    public function getGridPowerMedianHourlyDaily($date, $url)
    {
        $builder = $this->dbload
            ->table('tb_power_meter_data')
            ->select('active_power, created_at')
            ->where('kode_project', $url)
            ->where('created_at >=', $date . ' 00:00:00')
            ->where('created_at <=', $date . ' 23:59:59');

        if ($url === 'sPSKJ2') {
            $builder->where('sn', 'AM03102536541724');
        }

        $rows = $builder
            ->orderBy('created_at', 'ASC')
            ->get()
            ->getResultArray();

        $perHourValues = [];

        foreach ($rows as $row) {
            if (empty($row['created_at'])) {
                continue;
            }

            $hour = (int) date('H', strtotime($row['created_at']));

            if ($hour >= 6 && $hour <= 18) {
                $perHourValues[$hour][] = abs((float) $row['active_power']);
            }
        }

        $result = [];
        for ($hour = 6; $hour <= 18; $hour++) {
            $result[$hour] = round($this->calculateMedian($perHourValues[$hour] ?? []), 2);
        }

        return $result;
    }

    public function getBatteryPowerMedianHourlyDaily($date, $snList = [])
    {
        if (empty($snList)) {
            return [];
        }

        $rows = $this->dbbattery
            ->table('tb_power_battery')
            ->select('sn, value, created_at')
            ->whereIn('sn', $snList)
            ->where('created_at >=', $date . ' 00:00:00')
            ->where('created_at <=', $date . ' 23:59:59')
            ->orderBy('created_at', 'ASC')
            ->get()
            ->getResultArray();

        $sumPerTimestamp = [];

        foreach ($rows as $row) {
            if (empty($row['created_at'])) {
                continue;
            }

            $timestamp = date('Y-m-d H:i:s', strtotime($row['created_at']));

            if (!isset($sumPerTimestamp[$timestamp])) {
                $sumPerTimestamp[$timestamp] = 0;
            }

            $sumPerTimestamp[$timestamp] += (float) $row['value'];
        }

        $perHourValues = [];

        foreach ($sumPerTimestamp as $timestamp => $totalPower) {
            $hour = (int) date('H', strtotime($timestamp));

            if ($hour >= 6 && $hour <= 18) {
                $perHourValues[$hour][] = $totalPower;
            }
        }

        $result = [];
        for ($hour = 6; $hour <= 18; $hour++) {
            $result[$hour] = round($this->calculateMedian($perHourValues[$hour] ?? []), 2);
        }

        return $result;
    }


    // range model overview

    // public function realEnergyRealtimeRangeMonth($url, $start_month, $end_month, $id_cluster = null)
    // {
    //     $startDate = $start_month . '-01';
    //     $endDate   = date('Y-m-t', strtotime($end_month . '-01'));

    //     $query = "
    //     SELECT 
    //         v.month,
    //         v.year,
    //         v.date,
    //         v.fkm_utama,
    //         v.mindt,
    //         u1.kwh_export/1000 AS first_ex,
    //         u1.kwh_import/1000 AS first_im,
    //         v.maxdt AS last_exxx,
    //         u2.kwh_export/1000 AS last_ex,
    //         u2.kwh_import/1000 AS last_im
    //     FROM (
    //         SELECT 
    //             YEAR(date) AS year,
    //             MONTH(date) AS month,
    //             MIN(id_monitoring) AS mindt,
    //             MAX(id_monitoring) AS maxdt,
    //             MIN(date) AS date,
    //             kode_project,
    //             id_cluster,
    //             fkm_utama
    //         FROM tbl_monitoring_kwh
    //         WHERE kode_project = ?
    //           AND id_cluster = ?
    //           AND date >= ?
    //           AND date <= ?
    //         GROUP BY YEAR(date), MONTH(date), kode_project, id_cluster, fkm_utama
    //     ) v
    //     JOIN tbl_monitoring_kwh u1 
    //         ON u1.id_monitoring = v.mindt
    //     JOIN tbl_monitoring_kwh u2 
    //         ON u2.id_monitoring = v.maxdt
    //     WHERE v.kode_project = ?
    //       AND v.id_cluster = ?
    //     ORDER BY v.year ASC, v.month ASC
    // ";

    //     return $this->dbmeter->query($query, [
    //         $url,
    //         $id_cluster,
    //         $startDate,
    //         $endDate,
    //         $url,
    //         $id_cluster
    //     ]);
    // }


    // public function realEnergyRealtimeRangeMonth($url, $start_month, $end_month)
    // {
    //     $start = $start_month . '-01';
    //     $end   = date('Y-m-t', strtotime($end_month . '-01'));

    //     return $this->db->table('tb_summary_energy')
    //         ->select('SUM(energy_production) as energy_production, MONTH(created) as month, YEAR(created) as year')
    //         ->where('kode_project', $url)
    //         ->where('created >=', $start)
    //         ->where('created <=', $end)
    //         ->groupBy('YEAR(created), MONTH(created)')
    //         ->orderBy('year', 'ASC')
    //         ->orderBy('month', 'ASC')
    //         ->get();
    // }
    public function realEnergyRealtimeRangeMonth($url, $start_month, $end_month)
    {
        $start = $start_month . '-01';
        $end   = date('Y-m-t', strtotime($end_month . '-01'));

        // 1. Ambil summary bulanan dari tb_summary_energy
        $data = $this->db->table('tb_summary_energy')
            ->select('SUM(energy_production) as energy_production, MONTH(created) as month, YEAR(created) as year')
            ->where('kode_project', $url)
            ->where('created >=', $start)
            ->where('created <=', $end)
            ->groupBy('YEAR(created), MONTH(created)')
            ->orderBy('year', 'ASC')
            ->orderBy('month', 'ASC')
            ->get()
            ->getResultArray();

        if (!is_array($data)) {
            $data = [];
        }

        // 2. Kalau range mencakup bulan sekarang, tambahkan 1 hari realtime
        $todayMonth = date('Y-m');
        if ($todayMonth >= $start_month && $todayMonth <= $end_month) {
            $todayDate  = date('Y-m-d');
            $todayYear  = (int) date('Y');
            $todayMonthNum = (int) date('m');

            // ambil realtime 1 hari dari semua cluster project
            $rows = $this->realEnergyRealtimeOneDay($url, $todayDate, null)->getResultArray();

            $sumRealtime = 0.0;
            foreach ($rows as $row) {
                $ex  = round((float) ($row['last_ex'] ?? 0), 2) - round((float) ($row['first_ex'] ?? 0), 2);
                $im  = round((float) ($row['last_im'] ?? 0), 2) - round((float) ($row['first_im'] ?? 0), 2);
                $fkm = (float) ($row['fkm_utama'] ?? 1);

                $sumRealtime += (($ex - $im) * $fkm);
            }

            $sumRealtime = round($sumRealtime, 2);

            // 3. Tambahkan ke bulan berjalan, bukan ke bulan awal
            $found = false;
            foreach ($data as &$row) {
                $rowYear  = (int) ($row['year'] ?? 0);
                $rowMonth = (int) ($row['month'] ?? 0);

                if ($rowYear === $todayYear && $rowMonth === $todayMonthNum) {
                    $row['energy_production'] = round(
                        (float) ($row['energy_production'] ?? 0) + $sumRealtime,
                        2
                    );
                    $found = true;
                    break;
                }
            }
            unset($row);

            // kalau bulan sekarang belum ada di hasil summary, buat row baru
            if (!$found && $sumRealtime > 0) {
                $data[] = [
                    'energy_production' => $sumRealtime,
                    'month'             => $todayMonthNum,
                    'year'              => $todayYear,
                ];

                usort($data, function ($a, $b) {
                    $ya = (int) ($a['year'] ?? 0);
                    $yb = (int) ($b['year'] ?? 0);
                    $ma = (int) ($a['month'] ?? 0);
                    $mb = (int) ($b['month'] ?? 0);

                    return [$ya, $ma] <=> [$yb, $mb];
                });
            }
        }

        return $data;
    }

    // public function TripRangeCategory($url = null, $start_month = null, $end_month = null, $type = null)
    // {
    //     if (
    //         empty($start_month) || empty($end_month) ||
    //         !preg_match('/^\d{4}-\d{2}$/', $start_month) ||
    //         !preg_match('/^\d{4}-\d{2}$/', $end_month)
    //     ) {
    //         return (object)['total' => 0];
    //     }

    //     $start = $start_month . '-01';
    //     $end   = date('Y-m-t', strtotime($end_month . '-01'));

    //     $builder = $this->db->table('tb_trip');

    //     $builder->select("
    //     ROUND(SUM(TIME_TO_SEC(hours)) / 3600, 2) AS total
    // ", false);

    //     // filter project
    //     if ($url !== null && $url !== 'all') {
    //         $builder->where('url_akses', $url);
    //     }

    //     $builder->where('date >=', $start);
    //     $builder->where('date <=', $end);

    //     if (!empty($type)) {
    //         $builder->where('type', $type);
    //     }

    //     $row = $builder->get()->getRow();

    //     return $row ?: (object)['total' => 0];
    // }


    // new update
    public function TripRangeCategory(
        $url = null,
        $start_month = null,
        $end_month = null,
        $type = null
    ) {
        if (
            empty($start_month)
            || empty($end_month)
            || !preg_match('/^\d{4}-\d{2}$/', $start_month)
            || !preg_match('/^\d{4}-\d{2}$/', $end_month)
        ) {
            return (object) ['total' => 0];
        }

        $start = $start_month . '-01';

        $end = date(
            'Y-m-t',
            strtotime($end_month . '-01')
        );

        $builder = $this->db
            ->table('tb_trip');

        $builder->select("
            ROUND(
                SUM(TIME_TO_SEC(hours)) / 3600,
                2
            ) AS total
        ", false);

        /*
        |--------------------------------------------------------------------------
        | PROJECT
        |--------------------------------------------------------------------------
        */

        if ($url !== null && $url !== 'all') {
            $builder->where(
                'url_akses',
                $url
            );
        }
        $this->filterVolexCluster($builder, $url);
        /*
        |--------------------------------------------------------------------------
        | RANGE
        |--------------------------------------------------------------------------
        */

        $builder->where(
            'date >=',
            $start
        );

        $builder->where(
            'date <=',
            $end
        );

        /*
        |--------------------------------------------------------------------------
        | TYPE
        |--------------------------------------------------------------------------
        */

        if (!empty($type)) {
            $builder->where(
                'type',
                $type
            );
        }

        /*
        |--------------------------------------------------------------------------
        | CATEGORY
        |--------------------------------------------------------------------------
        |
        | Disamakan dengan TripMonthCategory
        |--------------------------------------------------------------------------
        */

        $builder->where(
            'category !=',
            'PPA'
        );

        $row = $builder
            ->get()
            ->getRow();

        return $row ?: (object) [
            'total' => 0
        ];
    }


    public function cuacaRangeoverview($url, $startDate, $endDate)
    {
        $builder = $this->db
            ->table('tbl_detail_cuaca')
            ->select("
            DATE_FORMAT(date, '%Y-%m-%d') as tgl,
            DATE_FORMAT(date, '%H') as jam,
            ROUND(AVG(solarradiation), 2) AS solar
        ")
            ->where('date >=', $startDate . ' 00:00:00')
            ->where('date <=', $endDate . ' 23:59:59')
            ->where("DATE_FORMAT(date, '%H') >=", '06')
            ->where("DATE_FORMAT(date, '%H') <=", '18');

        if ($url !== 'all') {
            $this->filterSensor($builder, $url);
        }

        return $builder
            ->groupBy("DATE_FORMAT(date, '%Y-%m-%d %H')")
            ->get();
    }


    public function getSystemReliabilityRawRangechart($url_akses = null, $start_month = null, $end_month = null, $id_cluster = null)
    {
        if (
            empty($start_month) || empty($end_month) ||
            !preg_match('/^\d{4}-\d{2}$/', $start_month) ||
            !preg_match('/^\d{4}-\d{2}$/', $end_month)
        ) {
            return [];
        }

        $start = $start_month . '-01';
        $end   = date('Y-m-t', strtotime($end_month . '-01'));

        $builder = $this->db->table('tb_trip t')
            ->select("
                YEAR(t.date) AS year,
                MONTH(t.date) AS month,
                MIN(DATE(t.date)) AS period,
                COALESCE(SUM(TIME_TO_SEC(t.hours)) / 3600, 0) AS outage_hours,
                COUNT(t.id_trip) AS failure_freq
            ", false)
            ->where('t.date >=', $start)
            ->where('t.date <=', $end)
            ->where('t.category', 'PLTS');

        if ($url_akses !== 'all' && $url_akses !== null) {
            $builder->where('t.url_akses', $url_akses);
        }

        if (!empty($id_cluster) && $id_cluster !== 'all') {
            $builder->where('t.id_cluster', $id_cluster);
        }

        $builder->groupBy('YEAR(t.date), MONTH(t.date)', false);
        $builder->orderBy('YEAR(t.date)', 'ASC', false);
        $builder->orderBy('MONTH(t.date)', 'ASC', false);

        return $builder->get()->getResultArray();
    }


    public function getServiceHoursRangeSummary(string $startMonth, string $endMonth, string $urlAkses): array
    {
        if (
            empty($startMonth) || empty($endMonth) ||
            !preg_match('/^\d{4}-\d{2}$/', $startMonth) ||
            !preg_match('/^\d{4}-\d{2}$/', $endMonth)
        ) {
            return [
                'labels'      => [],
                'year_labels' => [],
                'pv'          => [],
                'hybrid'      => [],
                'genset'      => [],
            ];
        }

        $start = new \DateTime($startMonth . '-01');
        $end   = new \DateTime($endMonth . '-01');
        $end->modify('first day of next month');

        $period = new \DatePeriod($start, new \DateInterval('P1M'), $end);

        $rows = $this->dbsmart->table('tb_summary_operation')
            ->select("
                YEAR(created) AS year_no,
                MONTH(created) AS month_no,
                SUM(CAST(pv_system_number AS DECIMAL(10,2))) AS total_pv,
                SUM(CAST(`12_hr_dg_system` AS DECIMAL(10,2))) AS total_genset,
                SUM(CAST(on_grid_number AS DECIMAL(10,2))) AS total_hybrid
            ")
            ->where('kode_project', $urlAkses)
            ->where('DATE(created) >=', $startMonth . '-01')
            ->where('DATE(created) <=', date('Y-m-t', strtotime($endMonth . '-01')))
            ->groupBy('YEAR(created), MONTH(created)')
            ->orderBy('YEAR(created)', 'ASC')
            ->orderBy('MONTH(created)', 'ASC')
            ->get()
            ->getResultArray();

        $map = [];
        foreach ($rows as $row) {
            $ym = $row['year_no'] . '-' . str_pad($row['month_no'], 2, '0', STR_PAD_LEFT);
            $map[$ym] = [
                'pv'      => (float) ($row['total_pv'] ?? 0),
                'genset'  => (float) ($row['total_genset'] ?? 0),
                'hybrid'  => (float) ($row['total_hybrid'] ?? 0),
            ];
        }

        $labels      = [];
        $yearLabels  = [];
        $pv          = [];
        $hybrid      = [];
        $genset      = [];

        $tmpYear  = null;
        $tmpStart = 0;
        $i        = 0;

        foreach ($period as $dt) {
            $year = $dt->format('Y');
            $monthNo = (int) $dt->format('n');
            $ym = $dt->format('Y-m');

            $labels[] = $dt->format('M');

            $pv[]      = round($map[$ym]['pv'] ?? 0, 2);
            $hybrid[]  = round($map[$ym]['hybrid'] ?? 0, 2);
            $genset[]  = round($map[$ym]['genset'] ?? 0, 2);

            if ($tmpYear === null) {
                $tmpYear  = $year;
                $tmpStart = $i;
            } elseif ($tmpYear !== $year) {
                $yearLabels[] = [
                    'year'       => $tmpYear,
                    'startIndex' => $tmpStart,
                    'endIndex'   => $i - 1,
                ];
                $tmpYear  = $year;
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

        return [
            'labels'      => $labels,
            'year_labels' => $yearLabels,
            'pv'          => $pv,
            'hybrid'      => $hybrid,
            'genset'      => $genset,
        ];
    }

    public function getTodayCummulativeEnergyInverter(string $date, string $sn, string $url_akses): float
    {
        $result = $this->reportInverter($date, 'Daily', $sn)
            ->getResultArray();

        if (empty($result)) {
            return 0;
        }

        $dbMap = [];

        foreach ($result as $row) {
            $jam = $row['jam'];

            // ambil value energy dari kolom pertama seperti logic chart kamu
            $value = (float) array_values($row)[0];

            $dbMap[$jam] = $value;
        }

        if (empty($dbMap)) {
            return 0;
        }

        ksort($dbMap);

        $dbTimes = array_keys($dbMap);

        $findFirstVal = function (string $targetJam) use ($dbTimes, $dbMap) {
            foreach ($dbTimes as $jam) {
                if ($jam >= $targetJam) {
                    return $dbMap[$jam];
                }
            }

            return null;
        };

        $findLastValBefore = function (string $targetJam) use ($dbTimes, $dbMap) {
            $last = null;

            foreach ($dbTimes as $jam) {
                if ($jam < $targetJam) {
                    $last = $dbMap[$jam];
                } else {
                    break;
                }
            }

            return $last;
        };

        $totalEnergy = 0;
        $startHour = ($url_akses == 'EgAczJ') ? 6 : 5;

        for ($h = $startHour; $h <= 18; $h++) {
            if ($h === 18) {
                break;
            }

            $jamNow  = str_pad($h, 2, '0', STR_PAD_LEFT) . ':00';
            $jamNext = str_pad($h + 1, 2, '0', STR_PAD_LEFT) . ':00';

            $startVal = $findFirstVal($jamNow);
            $endVal   = $findLastValBefore($jamNext);

            if ($startVal === null || $endVal === null) {
                continue;
            }

            $diff = $endVal - $startVal;

            if ($diff > 0) {
                $totalEnergy += $diff;
            }
        }

        return round($totalEnergy, 2);
    }

    // private function joinMasterAlarmByProject($builder, $url)
    // {
    //     $isSungrow = in_array(
    //         $url,
    //         ['3huKI8', '3huKI9'],
    //         true
    //     );

    //     if ($isSungrow) {
    //         // Khusus project Sungrow
    //         $builder->join(
    //             'tb_master_alarm b',
    //             "a.code = b.code
    //              AND b.brand = 'Sungrow'
    //              AND a.brand = b.brand"
    //         );
    //     } else {
    //         // Project lain tidak boleh mengambil master alarm Sungrow
    //         $builder->join(
    //             'tb_master_alarm b',
    //             "a.code = b.code
    //              AND (b.brand IS NULL OR b.brand != 'Sungrow')"
    //         );
    //     }

    //     return $builder;
    // }

    // version old
    // private function joinMasterAlarmByProject($builder, $url)
    // {
    //     if (in_array($url, ['3huKI8', '3huKI9'], true)) {

    //         // Volex Sungrow - logic lama tetap
    //         // $builder->join(
    //         //     'tb_master_alarm b',
    //         //     "a.code = b.code
    //         //      AND b.brand = 'Sungrow'
    //         //      AND a.brand = b.brand"
    //         // );
    //         $builder->join(
    //             'tb_master_alarm b',
    //             "a.code = b.code
    //              AND b.brand = 'Sungrow'"
    //         );

    //     } elseif ($url === 'plnWairbleler') {

    //         // WRB SMA - tidak perlu cek a.brand karena NULL
    //         $builder->join(
    //             'tb_master_alarm b',
    //             "a.code = b.code
    //              AND b.brand = 'SMA'"
    //         );

    //     } else {

    //         // Project lainnya - logic lama tetap
    //         $builder->join(
    //             'tb_master_alarm b',
    //             "a.code = b.code
    //              AND (b.brand IS NULL OR b.brand != 'Sungrow')"
    //         );
    //     }

    //     return $builder;
    // }


    // new version
    private function filterAlarmProjects($builder, $url): void
    {
        if (!is_array($url)) {
            $builder->where('a.kode_project', $url);
            return;
        }

        $builder->groupStart();
        foreach ($url as $cluster => $project) {
            $builder->orGroupStart()
                ->where('a.kode_project', $project)
                ->where('a.id_cluster', $cluster)
                ->groupEnd();
        }
        $builder->groupEnd();
    }

    private function joinMasterAlarmByProject($builder, $url)
    {
        if (is_array($url) || in_array($url, ['3huKI8', '3huKI9'], true)) {

            // Volex - Sungrow
            $builder->join(
                'tb_master_alarm b',
                "a.code = b.code
                 AND b.brand = 'Sungrow'"
            );
        } elseif (in_array($url, ['plnWairbleler', 'plnHambapraing', 'plnWewaria'], true)) {

            // IPP WRB, HBP, WWR - SMA
            $builder->join(
                'tb_master_alarm b',
                "a.code = b.code
                 AND b.brand = 'SMA'"
            );
        } elseif ($url === 'EgAczJ') {

            // IPPI - Sunways
            $builder->join(
                'tb_master_alarm b',
                "a.code = b.code
                 AND b.brand = 'Sunways'"
            );
        } else {

            // Project lainnya - Default
            $builder->join(
                'tb_master_alarm b',
                "a.code = b.code
                 AND b.brand IS NULL"
            );
        }

        return $builder;
    }
}
