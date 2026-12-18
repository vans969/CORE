<?php

namespace App\Models;

use CodeIgniter\Model;
use Config\Database;

class StringModel extends Model
{
    protected $dbsmart;
    protected $dbstring;

    public function __construct()
    {
        parent::__construct();
        $this->dbsmart = Database::connect('database_smart');
        $this->dbstring = Database::connect('database_string');
    }

    public function get_average_pr($kode_project, $sn, $created_at, $string_name)
    {
        // Menentukan rentang waktu mulai dan berhenti
        $start_time = $created_at . ' 06:00:00';
        $end_time   = $created_at . ' 17:00:00';

        $builder = $this->dbstring->table('tb_pv_string');

        $builder->select('sn, kode_project, string_name, ROUND(AVG(pr), 2) AS average_pr');
        $builder->where('kode_project', $kode_project);
        $builder->where('sn', $sn);
        $builder->where('DATE(created_at)', $created_at);
        $builder->where('string_name', $string_name);
        $builder->where('created_at >=', $start_time); // mulai 06:00
        $builder->where('created_at <=', $end_time);   // sampai 17:00
        $builder->groupBy(['sn', 'string_name']);

        $query = $builder->get();

        return $query->getRow(); // setara row()
    }

    public function getPrDaily($project, $date)
    {
        return $this->dbstring->table('tb_pv_string')
            ->select("
            DATE_FORMAT(created_at, '%Y-%m-%d %H:00') AS date,
            sn,
            string_name,
            ROUND(AVG(pr),2) as pr
        ")
            ->where('kode_project', $project)
            ->where('DATE(created_at)', $date)
            ->where('created_at >=', $date . ' 06:00:00')
            ->where('created_at <=', $date . ' 17:00:00')
            ->groupBy([
                "DATE_FORMAT(created_at, '%Y-%m-%d %H')",
                'sn',
                'string_name'
            ])
            ->orderBy('date')
            ->get()
            ->getResultArray();
    }

    public function getPrMonthly($project, $ym)
    {
        return $this->dbstring->table('tb_pv_string')
            ->select("
            DATE(created_at) AS date,
            sn,
            string_name,
            ROUND(AVG(pr),2) as pr
        ")
            ->where('kode_project', $project)
            ->where("DATE_FORMAT(created_at,'%Y-%m')", $ym)
            ->groupBy([
                "DATE(created_at)",
                'sn',
                'string_name'
            ])->orderBy('date')
            ->get()
            ->getResultArray();
    }
    public function getPrAnnual($project, $year)
    {
        return $this->dbstring->table('tb_pv_string')
            ->select("
            DATE_FORMAT(created_at,'%Y-%m') as date,
            sn,
            string_name,
            ROUND(AVG(pr),2) as pr
        ")
            ->where('kode_project', $project)
            ->where('YEAR(created_at)', $year)
            ->groupBy(['YEAR(created_at)', 'MONTH(created_at)', 'sn', 'string_name'])
            ->orderBy('date')
            ->get()
            ->getResultArray();
    }
}
