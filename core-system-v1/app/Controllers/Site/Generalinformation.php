<?php

namespace App\Controllers\Site;

use App\Controllers\BaseController;
use Config\Database;
use App\Models\ProjectModel;
use App\Models\TargetModel;
use App\Models\UserModel;



class Generalinformation extends BaseController
{
    protected $db;
    protected $ProjectModel;
    protected $TargetModel;
    protected $UserModel;

    private function checkTargetAccess(): void
    {
        if (!in_array(session()->get('role_app'), ['U', 'P'], true)) {
            throw new \RuntimeException('Target access denied.', 403);
        }
    }

    public function __construct()
    {
        $this->db = Database::connect();
        $this->ProjectModel = new ProjectModel();
        $this->TargetModel = new TargetModel();
        $this->UserModel = new UserModel();
    }

    // public function index($url_akses = null, $no = 1,$no_0=1)
    // {
    //     $data['title'] = 'CORE';
    //     $data['no'] = $no;
    //     $data['no_0'] = $no_0;
    //     $url_akses = decrypt_url($url_akses);
    //     $data['side_title'] = $url_akses;
    //     $data['url_akses'] = $url_akses;
    //     $data['subtitle'] = 'General Info';
    //     $data['project'] = $this->ProjectModel->getProjectByUrl($url_akses);
    //     $data['target_year'] = $this->TargetModel->getTotalTargetPerYear($url_akses)->getResultArray();
    //     $data['get_target_year'] = $this->TargetModel->getTotalTargetPerYearStrict($url_akses)->getResultArray();

    //     $id_project = $data['project']['id_project'] ?? null;
    //     $data['user_operator'] = $this->UserModel->getOperatorUser($id_project)->getResultArray();
    //     $data['pr'] = $this->TargetModel->getPR($url_akses)->getResultArray();



    //     $data['pv_system'] = $data['project']['pv_system'];

    //     return view('site/general_information/index', $data);
    // }
    public function index($url_akses = null, $no = 1)
    {
        if ((int) $no !== 1) {
            $this->checkTargetAccess();
        }
        $data['title'] = 'CORE';
        $data['no'] = $no;
    
        $url_akses = decrypt_url($url_akses);
        $data['side_title'] = $url_akses;
        $data['url_akses'] = $url_akses;
        $data['subtitle'] = 'General Info';
        $data['project'] = $this->ProjectModel->getProjectByUrl($url_akses);
    
        $data['target_year'] = $this->TargetModel->getTotalTargetPerYear($url_akses)->getResultArray();
        $data['get_target_year'] = $this->TargetModel->getTotalTargetPerYearStrict($url_akses)->getResultArray();
        $data['pr'] = $this->TargetModel->getPR($url_akses)->getResultArray();
    
        $id_project = $data['project']['id_project'] ?? null;
        $data['user_operator'] = $this->UserModel->getOperatorUser($id_project)->getResultArray();
        $data['pv_system'] = $data['project']['pv_system'];
    
        $rowsTarget = $data['get_target_year'] ?? [];
        $rowsPr     = $data['pr'] ?? [];
        $project    = $data['project'] ?? [];
    
        // mapping PR by tahun
        $prMap = [];
        foreach ($rowsPr as $row) {
            $prMap[(int) $row['tahun']] = $row;
        }
    
        $cod_year     = (int) date('Y', strtotime($project['cod'] ?? date('Y-m-d')));
        $current_year = !empty($rowsTarget)
        ? max(array_map(fn($r) => (int) $r['tahun'], $rowsTarget))
        : (int) date('Y');
    
        $dates = array_column($rowsTarget, 'tanggal');
        sort($dates);
    
        $base_date  = $dates[0] ?? ($project['cod'] ?? date('Y-m-d'));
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
    
        $targetYearMap = [];
        foreach ($rowsTarget as $row) {
            $targetYearMap[(int) $row['tahun']] = $row;
        }
    
        $isVolexFiscal = $url_akses === '3huKI9';
        if ($isVolexFiscal) {
            $fiscal_start_year = 2026;
            $fiscal_start_month = 11;
            $cod_year = $fiscal_start_year;

            $latestTarget = $this->db->table('tbl_energy_target')
                ->selectMax('tahun', 'latest_date')
                ->where('id_project', $url_akses)
                ->get()
                ->getRowArray();
            $lastDate = new \DateTimeImmutable($latestTarget['latest_date'] ?? 'today');
            $lastFiscalYear = (int) $lastDate->format('Y') - ((int) $lastDate->format('n') < $fiscal_start_month ? 1 : 0);
            $current_year = max($fiscal_start_year, $lastFiscalYear);
        }
        $isSpecialFiscal = $isVolexFiscal || in_array($url_akses, ['b7ZRTA', 'RLbTfs'], true);
    
        // FIX: untuk non-special, jangan sampai fiscal_start_year > cod_year
        if (!$isSpecialFiscal && $fiscal_start_year > $cod_year) {
            $fiscal_start_year = $cod_year;
        }
    
        $yearlyOverview = [];
        $no = 1;
    
        // for ($year = $current_year; $year >= $cod_year; $year--) {
        //     $t = $targetYearMap[$year] ?? null;
            
    
        //     if ($isSpecialFiscal) {
        //         // SPECIAL: fiscal 12 bulan
        //         $fiscal_number = ($year - $fiscal_start_year) + 1;
    
        //         $start_date  = strtotime($year . '-' . $fiscal_start_month . '-01');
        //         $end_date    = strtotime('+11 months', $start_date);
        //         $start_label = date('M Y', $start_date);
        //         $end_label   = date('M Y', $end_date);
    
        //         // PR ambil tahun akhir fiscal
        //         $pr_year = (int) date('Y', $end_date);
        //         // jumlahkan target dari resource yang SUDAH ADA, sesuai range fiscal
        //         $start_sql = date('Y-m-01', $start_date);
        //         $end_sql   = date('Y-m-t', $end_date);
        
        //         $sumCompany = 0;
        //         $sumPln     = 0;
        
        //         foreach ($rowsTarget as $rt) {
        //             $rowDate = !empty($rt['tanggal'])
        //                 ? date('Y-m-d', strtotime($rt['tanggal']))
        //                 : (!empty($rt['tahun']) ? date('Y-m-d', strtotime($rt['tahun'] . '-01-01')) : null);
        
        //             if (!$rowDate) {
        //                 continue;
        //             }
        
        //             if ($rowDate >= $start_sql && $rowDate <= $end_sql) {
        //                 $sumCompany += (float) ($rt['total_company'] ?? 0);
        //                 $sumPln     += (float) ($rt['total_pln'] ?? 0);
        //             }
        //         }
        
        //         $total_company = $sumCompany;
        //         $total_pln     = $sumPln;
        //     } else {
        //         // NON-SPECIAL: split seperti mekanisme awal kamu
        //         $fiscal_number = ($year - $fiscal_start_year);
    
        //         if ($year === $fiscal_start_year) {
        //             // contoh: Jun 2024 - Dec 2024
        //             $start_date  = strtotime($year . '-' . $fiscal_start_month . '-01');
        //             $end_date    = strtotime($year . '-12-01');
        //             $start_label = date('M Y', $start_date);
        //             $end_label   = date('M Y', $end_date);
    
        //             // PR ambil tahun akhir periode
        //             $pr_year = (int) date('Y', $end_date);
        //         } else {
        //             // contoh: Jan 2025 - Dec 2025
        //             $start_label = 'Jan ' . $year;
        //             $end_label   = 'Dec ' . $year;
    
        //             $pr_year = $year;
        //         }
        //     }
    
        //     $prRow = $prMap[$pr_year] ?? null;
    
        //     $yearlyOverview[] = [
        //         'no'                 => $no,
        //         'fiscal_number'      => $fiscal_number,
        //         'fiscal_label'       => $fiscal_number . ' (' . $start_label . ' - ' . $end_label . ')',
        //         'year'               => $year,
        //         'energy_target'  => $t['total_company'] ?? null,
        //         'min_energy_target'      => $t['total_pln'] ?? null,
        //         'pr_target'          => $prRow['pr'] ?? null,
        //         'up'                 => $prRow['up'] ?? null,
        //         'down'               => $prRow['down'] ?? null,
        //         'pr_year'            => $pr_year,
        //     ];
    
        //     $no++;
        // }
        for ($year = $cod_year; $year <= $current_year; $year++) {
            $total_company = null;
            $total_pln     = null;
        
            if ($isSpecialFiscal) {
                // SPECIAL: fiscal tetap 12 bulan penuh
                $fiscal_number = ($year - $fiscal_start_year) + 1;
        
                if ($isVolexFiscal) {
                    $fiscalStart = new \DateTimeImmutable(sprintf('%04d-%02d-01', $year, $fiscal_start_month));
                    $fiscalEnd = $fiscalStart->modify('+11 months');
                    $start_label = $fiscalStart->format('M Y');
                    $end_label = $fiscalEnd->format('M Y');
                    $pr_year = (int) $fiscalEnd->format('Y');
                    $start_sql = $fiscalStart->format('Y-m-01');
                    $end_sql = $fiscalEnd->format('Y-m-t');
                } else {
                    $start_date  = strtotime($year . '-' . $fiscal_start_month . '-01');
                    $end_date    = strtotime('+11 months', $start_date);
                    $start_label = date('M Y', $start_date);
                    $end_label   = date('M Y', $end_date);
                    $pr_year = (int) date('Y', $end_date);
                    $start_sql = date('Y-m-01', $start_date);
                    $end_sql   = date('Y-m-t', $end_date);
                }
                
                $fiscalTarget = $this->db->table('tbl_energy_target')
                    ->select('SUM(pln_target) as total_pln, SUM(company_target) as total_company')
                    ->where('id_project', $url_akses)
                    ->where('tahun >=', $start_sql)
                    ->where('tahun <=', $end_sql)
                    ->get()
                    ->getRowArray();
                
                $total_company = (float) ($fiscalTarget['total_company'] ?? 0);
                $total_pln     = (float) ($fiscalTarget['total_pln'] ?? 0);
            } else {
                // NON-SPECIAL tetap seperti semula
                $t = $targetYearMap[$year] ?? null;
                $fiscal_number = ($year - $fiscal_start_year);
        
                if ($year === $fiscal_start_year) {
                    $start_date  = strtotime($year . '-' . $fiscal_start_month . '-01');
                    $end_date    = strtotime($year . '-12-01');
                    $start_label = date('M Y', $start_date);
                    $end_label   = date('M Y', $end_date);
        
                    $pr_year = (int) date('Y', $end_date);
                } else {
                    $start_label = 'Jan ' . $year;
                    $end_label   = 'Dec ' . $year;
        
                    $pr_year = $year;
                }
        
                $total_company = $t['total_company'] ?? null;
                $total_pln     = $t['total_pln'] ?? null;
            }
        
            $prRow = $prMap[$pr_year] ?? null;
        
            $yearlyOverview[] = [
                'no'                 => $no,
                'fiscal_number'      => $fiscal_number,
                'fiscal_label'       => $fiscal_number . ' (' . $start_label . ' - ' . $end_label . ')',
                'year'               => $year,
                'energy_target'      => $total_company,
                'min_energy_target'  => $total_pln,
                'pr_target'          => $prRow['pr'] ?? null,
                'up'                 => $prRow['up'] ?? null,
                'down'               => $prRow['down'] ?? null,
                'pr_year'            => $pr_year,
            ];
        
            $no++;
        }
    
        $data['yearly_overview'] = $yearlyOverview;

        return view('site/general_information/index', $data);
    }

public function detail_target_roject($url_akses = null, $no, $year)
{
        $this->checkTargetAccess();
    $data['title'] = 'CORE';
    $data['no'] = 2;

    $url_akses = decrypt_url($url_akses);
    $data['side_title'] = $url_akses;
    $data['url_akses'] = $url_akses;
    $data['subtitle'] = 'General Info';
    $data['year'] = $year;

    $data['project'] = $this->ProjectModel->getProjectByUrl($url_akses);
    $data['pr'] = $this->TargetModel->getPR($url_akses)->getResultArray();

    $project = $data['project'];

    $cod_year = (int) date('Y', strtotime($project['cod'] ?? date('Y-m-d')));

    $fiscal_start_year  = null;
    $fiscal_start_month = null;

    if (!empty($project['fiscal'])) {
        $parts = explode('-', $project['fiscal']); // contoh 2025-12
        $fiscal_start_year  = (int) ($parts[0] ?? 0);
        $fiscal_start_month = (int) ($parts[1] ?? 0);
    }

    if (!$fiscal_start_year || !$fiscal_start_month) {
        $fiscal_start_year  = $cod_year;
        $fiscal_start_month = (int) date('m', strtotime($project['cod'] ?? date('Y-m-d')));
    }

    $isSpecialFiscal = in_array($url_akses, ['b7ZRTA', 'RLbTfs'], true);

    if (!$isSpecialFiscal && $fiscal_start_year > $cod_year) {
        $fiscal_start_year = $cod_year;
    }

    // hitung label fiscal berdasarkan year yang diklik
    if ($url_akses === '3huKI9') {
        $fiscalStart = new \DateTimeImmutable(sprintf('%04d-11-01', (int) $year));
        $fiscalEnd = $fiscalStart->modify('+11 months');
        $start_label = $fiscalStart->format('M Y');
        $end_label = $fiscalEnd->format('M Y');
        $start_date_sql = $fiscalStart->format('Y-m-01');
        $end_date_sql = $fiscalEnd->format('Y-m-t');
    } elseif ($isSpecialFiscal) {
        // SPECIAL: 12 bulan penuh
        $start_date  = strtotime($year . '-' . $fiscal_start_month . '-01');
        $end_date    = strtotime('+11 months', $start_date);

        $start_label = date('M Y', $start_date);
        $end_label   = date('M Y', $end_date);

        $start_date_sql = date('Y-m-01', $start_date);
        $end_date_sql   = date('Y-m-t', $end_date);
    } else {
        // NON-SPECIAL: tetap seperti mekanisme awal kamu
        if ((int) $year === (int) $fiscal_start_year) {
            // contoh: Jun 2024 - Dec 2024
            $start_date  = strtotime($year . '-' . $fiscal_start_month . '-01');
            $end_date    = strtotime($year . '-12-01');

            $start_label = date('M Y', $start_date);
            $end_label   = date('M Y', $end_date);

            $start_date_sql = date('Y-m-01', $start_date);
            $end_date_sql   = date('Y-m-t', $end_date);
        } else {
            // contoh: Jan 2025 - Dec 2025
            $start_date  = strtotime($year . '-01-01');
            $end_date    = strtotime($year . '-12-01');

            $start_label = 'Jan ' . $year;
            $end_label   = 'Dec ' . $year;

            $start_date_sql = date('Y-m-01', $start_date);
            $end_date_sql   = date('Y-m-t', $end_date);
        }
    }

    // detail tetap pakai range, tapi range-nya mengikuti mekanisme awal kamu
    $data['target'] = $this->TargetModel
        ->getTargetByRange($url_akses, $start_date_sql, $end_date_sql)
        ->getResultArray();

    $data['breadcrumb_label'] = $start_label . ' - ' . $end_label;

    return view('site/general_information/v_detail_target_year_project', $data);
}



    public function addTarget()
    {
        $this->checkTargetAccess();
        $session = session();

        $month          = $this->request->getPost('month');
        $jumlah_hari    = jumlah_hari($month);

        $daily_target   = $this->request->getPost('daily_target');
        $pln_target     = $this->request->getPost('pln_target');
        $company_target = $this->request->getPost('company_target');

        $pln_target     = $pln_target / $jumlah_hari;
        $company_target = $company_target / $jumlah_hari;

        for ($i = 1; $i <= $jumlah_hari; $i++) {
            $kode = sprintf("%02d", $i);
            $tgl  = "{$month}-{$kode}";

            $data = [
                'pln_target'     => $pln_target,
                'company_target' => $company_target,
                'daily_target'   => $daily_target,
                'id_project'     => $this->request->getPost('url_akses'),
                'id_cluster'     => $this->request->getPost('id_cluster'),
                'tahun'          => $tgl,
                'created_by'     => $session->get('nama_user'),
            ];
            $this->db->table('tbl_energy_target')->insert($data);
        }
        $nama_project=$this->ProjectModel->getProjectByUrl(decrypt_url($this->request->getPost('url_akses')))['nama_project'];
        
        $link_destination = base_url("site/Generalinformation/index/".encrypt_url($this->request->getPost('url_akses'))."/2/1");
        $title_notif = 'Energy Target Submitted:';
        $sender = $session->get('id_user');
        $notif_message = $session->get('nama_user') . ' has submitted the energy target for ' . $nama_project;
        $this->TargetModel->sendNotificationEvent([
            'app_code'    => 'core',
            'type_code'   => 'create',
            'recipient'   =>  13,
            'subject'     => $title_notif,
            'message'     => $notif_message,
            'final_link' => $link_destination,
            'created_by'  => $sender,
            'status'  => 0,
            'kode_project' => $this->request->getPost('url_akses'),
        ]);

        session()->setFlashdata('messageAlert', $this->messageAlert('success', 'Data Successfully Created!'));

        return redirect()->back();
    }

    public function editTarget()
    {
        $this->checkTargetAccess();
        $db      = \Config\Database::connect();
        $session = session();

        $monthOld = $this->request->getPost('month');
        $url      = $this->request->getPost('url_akses');

        // delete target lama
        $delete = $db->query(
            "DELETE FROM tbl_energy_target 
         WHERE id_project = ? 
         AND DATE_FORMAT(tahun, '%Y-%m') = ?",
            [$url, $monthOld]
        );

        if ($delete) {
            // generate target baru
            $month          = $this->request->getPost('month');
            $jumlah_hari    = jumlah_hari($month);
            $pln_target     = $this->request->getPost('pln_target');
            $company_target = $this->request->getPost('company_target');
            $daily_target   = $this->request->getPost('daily_target');

            $pln_target     = $pln_target / $jumlah_hari;
            $company_target = $company_target / $jumlah_hari;

            for ($i = 1; $i <= $jumlah_hari; $i++) {
                $kode = sprintf("%02d", $i);
                $tgl  = "{$month}-{$kode}";

                $data = [
                    'pln_target'     => $pln_target,
                    'company_target' => $company_target,
                    'daily_target'   => $daily_target,
                    'id_project'     => $url,
                    'id_cluster'     => $this->request->getPost('id_cluster'),
                    'tahun'          => $tgl,
                    'created_by'     => $session->get('nama_user'),
                ];

                $db->table('tbl_energy_target')->insert($data);
            }
        }
        $nama_project = $this->ProjectModel->getProjectByUrl(decrypt_url($this->request->getPost('url_akses')))['nama_project'];
        
        $link_destination = base_url("site/Generalinformation/index/" . encrypt_url($this->request->getPost('url_akses')) . "/2/1");
        $title_notif = 'Energy Target Revision Submitted:';
        $sender = $session->get('id_user');
        $notif_message = $session->get('nama_user') . ' has Revision submitted the energy target for ' . $nama_project;
        $this->TargetModel->sendNotificationEvent([
            'app_code'    => 'core',
            'type_code'   => 'create',
            'recipient'   => 13,
            'subject'     => $title_notif,
            'message'     => $notif_message,
            'final_link' => $link_destination,
            'created_by'  => $sender,
            'status'  => 0,
            'kode_project' => $this->request->getPost('url_akses'),
        ]);

        session()->setFlashdata('messageAlert', $this->messageAlert('success', 'Data Successfully Updated!'));

        return redirect()->back();
    }


    public function deleteTarget($url, $bulan)
    {
        $this->checkTargetAccess();
        $db      = \Config\Database::connect();
        $session = session();

        $bulan = date('Y-m', strtotime($bulan));

        $delete = $db->query(
            "DELETE FROM tbl_energy_target 
         WHERE id_project = ? 
         AND DATE_FORMAT(tahun, '%Y-%m') = ?",
            [$url, $bulan]
        );

        if ($delete) {
            session()->setFlashdata('messageAlert', $this->messageAlert('success', 'Success Delete'));
        } else {
            session()->setFlashdata('messageAlert', $this->messageAlert('error', 'Failed Delete'));
        }

        return redirect()->back();
    }
    public function managePR($url_akses = null, $action = null, $id = null)
    {
        $this->checkTargetAccess();
        $db      = \Config\Database::connect();
        $session = session();

        if ($action == 'add') {
            $data = [
                'kode_project' => $url_akses,
                'pr'           => $this->request->getPost('pr'),
                'up'           => $this->request->getPost('up'),
                'down'         => $this->request->getPost('down'),
                'tahun'        => $this->request->getPost('year'),
            ];

            $db->table('tb_pr_reference')->insert($data);
            $nama_project = $this->ProjectModel->getProjectByUrl($url_akses)['nama_project'];
            
            $link_destination = base_url("site/Generalinformation/index/" . encrypt_url($url_akses) . "/2/1");
            $title_notif = 'PR Submitted:';
            $sender = $session->get('id_user');
            $notif_message = $session->get('nama_user') . ' has submitted a new PR for ' . $nama_project;
            $this->TargetModel->sendNotificationEvent([
                'app_code'    => 'core',
                'type_code'   => 'create',
                'recipient'   => 13,
                'subject'     => $title_notif,
                'message'     => $notif_message,
                'final_link' => $link_destination,
                'created_by'  => $sender,
                'status'  => 0,
                'kode_project' => $url_akses,
            ]);

            session()->setFlashdata('messageAlert', $this->messageAlert('success', 'Data Successfully Created!'));
        } elseif ($action == 'edit') {
            $id_reference = $this->request->getPost('id_reference');

            $data = [
                'pr'    => $this->request->getPost('pr'),
                'up'    => $this->request->getPost('up'),
                'down'  => $this->request->getPost('down'),
                'tahun' => $this->request->getPost('year'),
            ];

            $db->table('tb_pr_reference')->update($data, ['id_reference' => $id_reference]);
            
            $nama_project = $this->ProjectModel->getProjectByUrl($url_akses)['nama_project'];
            $link_destination = base_url("site/Generalinformation/index/" . encrypt_url($url_akses) . "/2/1");
            $title_notif = 'PR Revision Submitted:';
            $sender = $session->get('id_user');
            $notif_message = $session->get('nama_user') . ' has revision submitted a new PR for ' . $nama_project;
            $this->TargetModel->sendNotificationEvent([
                'app_code'    => 'core',
                'type_code'   => 'create',
                'recipient'   => 13,
                'subject'     => $title_notif,
                'message'     => $notif_message,
                'final_link' => $link_destination,
                'created_by'  => $sender,
                'status'  => 0,
                'kode_project' => $url_akses,
            ]);

            session()->setFlashdata('messageAlert', $this->messageAlert('success', 'Data Successfully Updated!'));
        } elseif ($action == 'delete') {
            $delete = $db->table('tb_pr_reference')->delete(['id_reference' => $id]);

            if ($delete) {
                session()->setFlashdata('messageAlert', $this->messageAlert('success', 'Success Delete'));
            } else {
                session()->setFlashdata('messageAlert', $this->messageAlert('error', 'Failed Delete'));
            }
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
