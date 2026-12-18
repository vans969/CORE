<?php

namespace App\Models;

use CodeIgniter\Model;
use Config\Database;

class TargetModel extends Model
{
    protected $db2;


    public function __construct()
    {
        parent::__construct();
        $this->db2 = Database::connect('database2');
    }

    public function getDailyTarget($url, $date)
    {
        return $this->db->table('tbl_energy_target a')
            ->select("
                a.id_target,
                a.daily_target,
                b.nama_project,
                a.tahun,
                SUM(a.pln_target) AS total_pln,
                SUM(a.company_target) AS total_company
            ")
            ->join('tb_project b', 'a.id_project = b.url_akses')
            ->where('a.id_project', $url)
            ->where('DATE(a.tahun)', $date) // filter per hari
            ->groupBy('a.tahun')           // group by tanggal
            ->orderBy('a.id_target', 'DESC')
            ->get();
    }

    // public function getTotalTarget($url, $year)
    // {
    //     return $this->db->table('tbl_energy_target a')
    //         ->select("
    //         a.id_target,
    //         a.daily_target,
    //         b.nama_project,
    //         a.tahun,
    //         SUM(a.pln_target) AS total_pln,
    //         SUM(a.company_target) AS total_company
    //     ")
    //         ->join('tb_project b', 'a.id_project = b.url_akses')
    //         ->where('a.id_project', $url)
    //         ->where('YEAR(a.tahun)', $year) // ⬅ filter tahun
    //         ->groupBy("DATE_FORMAT(a.tahun, '%Y-%m')")
    //         ->orderBy("DATE_FORMAT(a.tahun, '%Y-%m') DESC", false)
    //         ->get();
    // }
    
    
    public function getTotalTarget($url, $year)
    {
        $start = $year . '-01-01';
        $end   = ((int) $year + 1) . '-01-01';
    
        return $this->db->table('tbl_energy_target a')
            ->select("
                COALESCE(SUM(a.pln_target), 0) AS total_pln,
                COALESCE(SUM(a.company_target), 0) AS total_company
            ", false)
            ->where('a.id_project', $url)
            ->where('a.tahun >=', $start)
            ->where('a.tahun <', $end)
            ->get();
    }


    // public function getTotalTargetPerYear($url)
    // {
    //     return $this->db->table('tbl_energy_target a')
    //         ->select([
    //             'YEAR(a.tahun) AS tahun',
    //             'b.nama_project',
    //             'SUM(a.pln_target) AS total_pln',
    //             'SUM(a.company_target) AS total_company'
    //         ])
    //         ->join('tb_project b', 'a.id_project = b.url_akses')
    //         ->where('a.id_project', $url)
    //         ->groupBy('YEAR(a.tahun)')
    //         ->orderBy('YEAR(a.tahun)', 'DESC') // terbaru / terbesar
    //         ->get();
    // }

    // public function getMonthlyTarget($url, $month)
    // {
    //     return $this->db->table('tbl_energy_target a')
    //         ->select("
    //         a.id_target,
    //         a.daily_target,
    //         b.nama_project,
    //         a.tahun,
    //         SUM(a.pln_target) AS total_pln,
    //         SUM(a.company_target) AS total_company
    //     ")
    //         ->join('tb_project b', 'a.id_project = b.url_akses')
    //         ->where('a.id_project', $url)
    //         ->where("DATE_FORMAT(a.tahun, '%Y-%m')", $month)
    //         ->groupBy('YEAR(a.tahun), MONTH(a.tahun)')
    //         ->orderBy('a.tahun', 'DESC')
    //         ->get();
    // }

    public function getMonthlyTarget($url, $month)
    {
        $builder = $this->db->table('tbl_energy_target a')
            ->select("
            a.id_target,
            a.daily_target,
            b.nama_project,
            a.tahun,
            SUM(a.pln_target) AS total_pln,
            SUM(a.company_target) AS total_company
        ")
            ->join('tb_project b', 'a.id_project = b.url_akses')
            ->where("DATE_FORMAT(a.tahun, '%Y-%m')", $month);

        // ================= FILTER PROJECT =================
        if (!empty($url) && $url !== 'all') {
            $builder->where('a.id_project', $url);
        }

        return $builder
            ->groupBy('YEAR(a.tahun), MONTH(a.tahun)')
            ->orderBy('a.tahun', 'DESC')
            ->get();
    }

    // public function getTotalTargetPerYear($url, $year = null)
    // {
    //     $builder = $this->db->table('tbl_energy_target a')
    //         ->select([
    //             'YEAR(a.tahun) AS tahun',
    //             'b.nama_project',
    //             'SUM(a.pln_target) AS total_pln',
    //             'SUM(a.company_target) AS total_company'
    //         ])
    //         ->join('tb_project b', 'a.id_project = b.url_akses')
    //         ->where('a.id_project', $url);

    //     // 🔹 conditional year filter
    //     if (!empty($year)) {
    //         $builder->where('YEAR(a.tahun)', $year);
    //     }

    //     return $builder
    //         ->groupBy('YEAR(a.tahun)')
    //         ->orderBy('YEAR(a.tahun)', 'DESC')
    //         ->get();
    // }

    public function getTotalTargetPerYear($url, $year = null)
    {
        $builder = $this->db->table('tbl_energy_target a')
            ->select([
                'YEAR(a.tahun) AS tahun',
                'a.tahun AS tanggal',
                'b.nama_project',
                'b.fiscal',
                'SUM(a.pln_target) AS total_pln',
                'SUM(a.company_target) AS total_company'
            ])
            ->join('tb_project b', 'a.id_project = b.url_akses');

        // ================= FILTER PROJECT =================
        if (!empty($url) && $url !== 'all') {
            $builder->where('a.id_project', $url);
        }

        // ================= FILTER YEAR =================
        if (!empty($year)) {
            $builder->where('YEAR(a.tahun)', $year);
        }

        return $builder
            ->groupBy('YEAR(a.tahun)')
            ->orderBy('YEAR(a.tahun)', 'DESC')
            ->get();
    }
    public function getPR($url)
    {
        return $this->db->table('tb_pr_reference')
            ->select("*")
            ->where('kode_project', $url)
            ->orderBy('tahun', 'DESC')
            ->get();
    }

    public function getTotalTargetPerYearStrict($url, $year = null)
    {
        $builder = $this->db->table('tbl_energy_target a')
            ->select([
                'YEAR(a.tahun) AS tahun',
                'MIN(a.tahun) AS tanggal',                 // ✅ stabil untuk group by
                'b.nama_project',
                'b.fiscal',
                'SUM(a.pln_target) AS total_pln',
                'SUM(a.company_target) AS total_company'
            ])
            ->join('tb_project b', 'a.id_project = b.url_akses', 'left')  // ✅ sesuai asumsi kamu: id_project == url_akses
            ->where('a.id_project', $url);

        if (!empty($year)) {
            $builder->where('YEAR(a.tahun)', (int)$year);
        }

        return $builder
            ->groupBy('YEAR(a.tahun)')
            ->orderBy('YEAR(a.tahun)', 'DESC')
            ->get();
    }
    public function getTargetByRange($url, $startDate, $endDate)
    {
        return $this->db->table('tbl_energy_target a')
            ->select("
            MIN(a.id_target) AS id_target,
            a.daily_target,
            b.nama_project,
            a.tahun,
            SUM(a.pln_target) AS total_pln,
            SUM(a.company_target) AS total_company
        ")
            ->join('tb_project b', 'a.id_project = b.url_akses')
            ->where('a.id_project', $url)
            ->where('DATE(a.tahun) >=', $startDate)
            ->where('DATE(a.tahun) <=', $endDate)
            ->groupBy("DATE_FORMAT(a.tahun, '%Y-%m')")
            ->orderBy("DATE_FORMAT(a.tahun, '%Y-%m') DESC", false)
            ->get();
    }
    public function getTargetSummaryByRange($url, $startDate, $endDate)
    {
        return $this->db->table('tbl_energy_target a')
            ->select("
            SUM(a.pln_target) AS total_pln,
            SUM(a.company_target) AS total_company
        ")
            ->where('a.id_project', $url)
            ->where('DATE(a.tahun) >=', $startDate)
            ->where('DATE(a.tahun) <=', $endDate)
            ->get()
            ->getRowArray();
    }
    
    
    // range model overview
    
    // public function getTotalTargetRange($url, $start_month, $end_month)
    // {
    //     $start = $start_month . '-01';
    //     $end   = date('Y-m-t', strtotime($end_month . '-01'));

    //     $builder = $this->db->table('tbl_energy_target')
    //         ->select("
    //         SUM(company_target) AS company_target,
    //         SUM(pln_target) AS pln_target,
    //         MONTH(tahun) AS month,
    //         DATE_FORMAT(tahun, '%Y-%m') AS month_key
    //     ", false)
    //         ->where('tahun >=', $start)
    //         ->where('tahun <=', $end);

    //     if ($url !== 'all') {
    //         $builder->where('id_project', $url);
    //     }

    //     return $builder
    //         ->groupBy("DATE_FORMAT(tahun, '%Y-%m')", false)
    //         ->orderBy('tahun', 'ASC')
    //         ->get();
    // }
    public function getTotalTargetRange($url, $start_month, $end_month)
{
    $currentMonth = date('Y-m');

    // Jika end_month melewati bulan aktif, ubah menjadi bulan aktif
    if ($end_month > $currentMonth) {
        $end_month = $currentMonth;
    }

    $start = $start_month . '-01';
    $end   = date('Y-m-t', strtotime($end_month . '-01'));

    $builder = $this->db->table('tbl_energy_target')
        ->select("
            SUM(company_target) AS company_target,
            SUM(pln_target) AS pln_target,
            MONTH(tahun) AS month,
            DATE_FORMAT(tahun, '%Y-%m') AS month_key
        ", false)
        ->where('tahun >=', $start)
        ->where('tahun <=', $end);

    if ($url !== 'all') {
        $builder->where('id_project', $url);
    }

    return $builder
        ->groupBy("DATE_FORMAT(tahun, '%Y-%m')", false)
        ->orderBy('tahun', 'ASC')
        ->get();
}
    private $notification_api_url = "https://service.solar-archipelago.id/api/notification-alarm";

    public function sendNotificationEvent($data)
    {
        $ch = curl_init($this->notification_api_url);

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $data,
            CURLOPT_TIMEOUT        => 15,
        ]);

        $response = curl_exec($ch);
        $error    = curl_error($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        curl_close($ch);

        // gagal koneksi
        if ($error) {
            return [
                'status'  => 500,
                'success' => false,
                'message' => 'Connection failed: ' . $error,
                'data'    => null,
            ];
        }

        $decoded = json_decode($response, true);

        // kalau response service valid JSON
        if (json_last_error() === JSON_ERROR_NONE) {
            return $decoded;
        }

        // fallback kalau response tidak valid
        return [
            'status'  => $httpCode ?: 500,
            'success' => false,
            'message' => 'Invalid API response',
            'data'    => [
                'raw_response' => $response
            ],
        ];
    }
}
