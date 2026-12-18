<?php

namespace App\Models;

use CodeIgniter\Model;
use Config\Database;

class ProjectModel extends Model
{
    protected $dbsmart;

    public function __construct()
    {
        parent::__construct();
        $this->dbsmart = Database::connect('database_smart');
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

    // public function getProjectByUrl($url_akses)
    // {
    //     $builder = $this->dbsmart->table('tb_project a')
    //         ->select('a.*')
    //         ->where('a.url_akses', $url_akses);

    //     if ($url_akses === '3huKI9' && $this->volexCluster !== null) {
    //         $builder->join('tb_cluster_monitoring c', 'c.kode_project = a.url_akses')
    //             ->where('c.id_cluster', $this->volexCluster)
    //             ->select('c.modul_area, c.efesiensi_modul, c.pv_capacity');
    //     }
    //     return $builder->get()->getRowArray();
    // }


    public function getProjectByUrl($url_akses)
    {
        $builder = $this->dbsmart->table('tb_project a')
            ->select('a.*')
            ->where('a.url_akses', $url_akses);

        if ($url_akses === '3huKI9' && $this->volexCluster !== null) {
            $builder->join(
                'tb_cluster_monitoring c',
                'c.kode_project = a.url_akses'
            )
                ->where('c.id_cluster', $this->volexCluster)
                ->select('
            c.modul_area AS cluster_modul_area,
            c.efesiensi_modul AS cluster_efesiensi_modul,
            c.pv_capacity AS cluster_pv_capacity
        ');
        }

        $data = $builder->get()->getRowArray();

        if ($data && $url_akses === '3huKI9' && $this->volexCluster !== null) {
            $data['modul_area'] = $data['cluster_modul_area'];
            $data['efesiensi_modul'] = $data['cluster_efesiensi_modul'];
            $data['pv_capacity'] = $data['cluster_pv_capacity'];
        }

        return $data;
    }

    // public function getClusterByProject($url_akses)
    // {
    //     return $this->db
    //         ->table('tb_cluster_monitoring')
    //         ->where('kode_project', $url_akses)
    //         ->get();
    // }

    public function getClusterByProject($url_akses = null)
    {
        $builder = $this->db->table('tb_cluster_monitoring');

        // Jika url_akses bukan null dan bukan 'all', baru lakukan filter
        if ($url_akses !== null && $url_akses !== 'all') {
            $builder->where('kode_project', $url_akses);
        }
        if ($url_akses === '3huKI9' && $this->volexCluster !== null) {
            $builder->where('id_cluster', $this->volexCluster);
        }

        return $builder->get();
    }

    public function getAllProject()
    {
        $builder = $this->dbsmart->table('tb_project a')
            ->select('a.*')
            ->where('a.is_sesna', '1');
        return $builder->get();
    }

    // public function getModuleEfficiencyByProjectYear(string $kode_project, string $year)
    // {
    //     $row = $this->dbsmart->table('tb_module_efficiency_project')
    //         ->select('efesiensi_modul')
    //         ->where('kode_project', $kode_project)
    //         ->where('year', $year)
    //         ->get()
    //         ->getRowArray();

    //     return $row['efesiensi_modul'] ?? null;
    // }

    public function getModuleEfficiencyByProjectYear(string $kode_project, string $period)
    {
        // cek apakah project ini punya fiscal aktif
        $hasFiscal = $this->dbsmart->table('tb_module_efficiency_project')
            ->where('kode_project', $kode_project)
            ->where('fiscal_active', 1)
            ->countAllResults();

        // =========================
        // JIKA PROJECT FISCAL
        // =========================
        if ($hasFiscal > 0) {

            // format YYYY-MM-DD => cari by range bulan
            if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $period)) {
                $periodeCari = date('Y-m', strtotime($period));

                $row = $this->dbsmart->table('tb_module_efficiency_project')
                    ->select('efesiensi_modul')
                    ->where('kode_project', $kode_project)
                    ->where('fiscal_active', 1)
                    ->where('start_periode <=', $periodeCari)
                    ->where('end_periode >=', $periodeCari)
                    ->orderBy('start_periode', 'DESC')
                    ->get()
                    ->getRowArray();

                return $row['efesiensi_modul'] ?? null;
            }

            // format YYYY-MM => cari by range bulan
            if (preg_match('/^\d{4}-\d{2}$/', $period)) {
                $periodeCari = $period;

                $row = $this->dbsmart->table('tb_module_efficiency_project')
                    ->select('efesiensi_modul')
                    ->where('kode_project', $kode_project)
                    ->where('fiscal_active', 1)
                    ->where('start_periode <=', $periodeCari)
                    ->where('end_periode >=', $periodeCari)
                    ->orderBy('start_periode', 'DESC')
                    ->get()
                    ->getRowArray();

                return $row['efesiensi_modul'] ?? null;
            }

            // format YYYY => ambil fiscal terakhir di tahun itu
            if (preg_match('/^\d{4}$/', $period)) {
                $tahunCari = $period;

                $row = $this->dbsmart->table('tb_module_efficiency_project')
                    ->select('efesiensi_modul, start_periode')
                    ->where('kode_project', $kode_project)
                    ->where('fiscal_active', 1)
                    ->like('start_periode', $tahunCari . '-', 'after')
                    ->orderBy('start_periode', 'DESC')
                    ->get()
                    ->getRowArray();

                if (!empty($row)) {
                    return $row['efesiensi_modul'];
                }
            }
        }

        // =========================
        // LOGIKA LAMA
        // =========================
        $tahunCari = null;

        if (preg_match('/^\d{4}$/', $period)) {
            $tahunCari = $period;
        } elseif (
            preg_match('/^\d{4}-\d{2}$/', $period) ||
            preg_match('/^\d{4}-\d{2}-\d{2}$/', $period)
        ) {
            $tahunCari = date('Y', strtotime($period));
        }

        $row = $this->dbsmart->table('tb_module_efficiency_project')
            ->select('efesiensi_modul')
            ->where('kode_project', $kode_project)
            ->where('year', $tahunCari)
            ->get()
            ->getRowArray();

        return $row['efesiensi_modul'] ?? null;
    }
}
