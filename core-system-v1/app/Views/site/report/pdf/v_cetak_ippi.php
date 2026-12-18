<div class="title" style="font-family: Calibri, Candara, Segoe, " Segoe UI", Optima, Arial, sans-serif;">
    <?php

    use Config\Database;

    $operationModel = new \App\Models\OperationModel();
    $this->dbsmart = Database::connect('database_smart');

    $url_akses = $invoice['url_akses'];
    $month = $invoice['bulan'];
    $ba_pembacaan_meter_pertama = $this->dbsmart->table('tb_detail_ba_approval')
        ->where([
            'url_akses' => $url_akses,
            'type_ba'   => 'BA Pembacaan kWh Utama',
            'category'  => 'Pihak Pertama'
        ])
        ->get()
        ->getRowArray();
    $ba_pembacaan_meter_kedua = $this->dbsmart->table('tb_detail_ba_approval')
        ->where([
            'url_akses' => $url_akses,
            'type_ba'   => 'BA Pembacaan kWh Utama',
            'category'  => 'Pihak Kedua'
        ])
        ->get()
        ->getRowArray();
    $just_month = date('m', strtotime($month));
    $just_year = date('Y', strtotime($month));
    $date_first = $month . '-01';
    $date_last = $month . '-' . $jumlah_hari;
    $real_energy = 0;
    $result_export = 0;
    $result_import = 0;

    $start_operation = $operationModel->getDailyOperationByDate($url_akses, $date_first)->getRowArray();
    $last_operation = $operationModel->getDailyOperationByDate($url_akses, $date_last)->getRowArray();

    if ($start_operation) {
        $result_export = $last_operation['export_end'] - $start_operation['export_start'];
        $result_import = $last_operation['import_end'] - $start_operation['import_start'];

        $real_energy = round($result_export - $result_import, 0);
    }
    if ($invoice['initial'] == 'IPPI') {
        $title_ba = "PLTS PT Indorama Polypet Indonesia 1,365 MWp";
        $pt_name = "PT INDORAMA POLYPET INDONESIA";
        $company_name = "PT PEJUANG SURYA NUSANTARA";
        $location = "Cilegon";
        $capacity = "1,365 MWp";
    } else {
        $title_ba = "PLTS PT Tong Hong Tannery 301,245 Wp";
        $pt_name = "PT TONG HONG TANNERY";
        $company_name = "PT SUMBER ENERGI SURYA NUSANTARA";
        $location = "Serang";
        $capacity = "301,245 Wp";
    }




    ?>
    <div class="content0">
        <div style="text-align:center;font-weight:bold; font-size:16px"> <span>BERITA ACARA</h3>
        </div>
        <div style="text-align:center; font-size:12px;"> <span>No. <?= $invoice['no_invoice'] ?> </span></div>
        <div style="text-align:center;font-weight:bold; font-size:16px"> TENTANG </div>
        <div style="text-align:center;font-weight:bold; font-size:16px"><?= $title_ba ?> </div>

        <div style="text-align:center; font-size:12px"> <span>Periode: 01 s/d <?= $jumlah_hari ?> <?= bulan($just_month) ?> <?= $just_year ?></span></div>

        <p style="font-size: 12px;text-align:justify;">Pada hari ini <?= konversiTanggalLengkap(date('d-m-Y', strtotime($invoice['tgl_ba']))) ?> (<?= date('d-m-Y', strtotime($invoice['tgl_ba'])) ?>) pukul 10:00 WIB, telah dilakukan pemeriksaan dan pencatatan secara bersama – sama antara pihak <?= $company_name ?> dan <?= $pt_name ?> tentang pencatatan
            operasi PLTS <?= $capacity ?> periode tanggal 01 s/d <?= $jumlah_hari ?> <?= bulan($just_month) ?> <?= $just_year ?> </p>

        <p style="font-size: 12px;"> Adapun hasil pemeriksaan dan pencatatan adalah sebagai berikut : </p>
        <table border="1" style="font-size:8px;border-collapse: collapse; width:100%; font-size: 12px; margin-left: 0px;">
            <tr>
                <td style="color: #fff; background-color:#00b050; text-align: center; font-weight: bold;">Stand kWh Meter Exim</td>
                <td style="color: #fff; background-color:#00b050; text-align: center; font-weight: bold;">Stand Awal</td>
                <td style="color: #fff; background-color:#00b050; text-align: center; font-weight: bold;">Stand Akhir</td>
                <td style="color: #fff; background-color:#00b050; text-align: center; font-weight: bold;">Hasil</td>
            </tr>
            <tr>
                <td style="text-align: center;">Stand kWh Export </td>
                <td style="text-align: center;"><?= formatAngkaLeasing(round($start_operation['export_start'], 0)) ?></td>
                <td style="text-align: center;"><?= formatAngkaLeasing(round($last_operation['export_end'], 0)) ?></td>
                <td style="text-align: center;"><?= formatAngkaLeasing(round($result_export, 0)) ?></td>
            </tr>
            <tr>
                <td style="text-align: center;">Stand kWh Import </td>
                <td style="text-align: center;"><?= formatAngkaLeasing(round($start_operation['import_start'], 0)) ?></td>
                <td style="text-align: center;"><?= formatAngkaLeasing(round($last_operation['import_end'], 0)) ?></td>
                <td style="text-align: center;"><?= formatAngkaLeasing(round($result_import, 0)) ?></td>
            </tr>
            <tr>
                <td colspan="3" style="font-weight: bold; text-align: center;">Total Energi Produksi </td>
                <td style="font-weight: bold; text-align: center;"><?= formatAngkaLeasing(round($real_energy, 0)) ?></td>
            </tr>
        </table>

        <br>
        <table border="1" style="font-size:9px;border-collapse: collapse; width:100%;">
            <thead>
                <tr>
                    <th class="text-center" style="color: #fff; background-color:#00b050; width:15%">Date</th>
                    <th class="text-center" style="color: #fff; background-color:#00b050;width:20%">Energy Production <br>(kWh)</th>
                    <th class="text-center" style="color: #fff; background-color:#00b050;width:25%"> Performance Ratio (%) </th>
                    <th class="text-center" style="color: #fff; background-color:#00b050;width:20%"> Target Energy <br>
                        Production (kWh)</th>
                    <th class="text-center" style="color: #fff; background-color:#00b050;width:20%"> Achievement</th>

                </tr>
            </thead>
            <tbody>

                <?php
                $pr_reference = $pr['pr'];
                $pr_upper = $pr['up']  + $pr_reference;
                $pr_lower = $pr_reference - $pr['down'];
                $processed_energy = [];
                $tot_prod = $tot_pot = $tot_abs = $tot_target = $tot_ach = 0;
                $no = 0;
                $url = $project_selected['url_akses'];
                $pr_weekday = [];
                $total_prod_cal = 0;
                $total_pot_cal = 0;
                $total_hari_weekday = 0;
                $total_hari_weekend =0;
                foreach ($daily_energy as $de) {
                    $date = $de['date'];
                    $import = $de['import'];
                    $export = $de['export'];
                    $real = round($export - $import, 2);

                    // $get_radiation = $this->db->query("SELECT AVG(solarradiation) as solarradiation FROM tbl_detail_cuaca WHERE url_akses='$url' AND date_new='$date' AND HOUR(date) >= 6 AND HOUR(date) <= 18")->row_array();

                    // $ep = round(($project_selected['efesiensi_modul'] * $project_selected['modul_area'] * $get_radiation['solarradiation']) / 1000, 2);



                    $targets = $this->dbsmart->query("
    SELECT company_target, daily_target, pln_target
    FROM tbl_energy_target
    WHERE id_project = '$url'
    AND tahun = '$date'
")->getRowArray();
                    $comp_target = $targets['pln_target'] ?? 0;
                    $daily_target = $targets['daily_target'] ?? 0;

                    $tar = ($daily_target > 0) ? round(($real / $daily_target) * 100, 0) : 0;

                    $ma = $project_selected['modul_area'];
                    $em = $project_selected['efesiensi_modul'];
                    $efisiensi_sitem = round($project_selected['efesiensi_sistem'] * 100, 2);


                    $total_radiation = $this->dbsmart->query("
    SELECT 
        date,
        DATE_FORMAT(DATE,'%Y-%m-%d') AS tgl,
        DATE_FORMAT(DATE,'%H') AS jam,
        AVG(solarradiation) AS solar
    FROM tbl_detail_cuaca
    WHERE date_new = '$date'
    AND url_akses = '$url'
    AND DATE_FORMAT(DATE,'%H') >= '06'
    AND DATE_FORMAT(DATE,'%H') <= '18'
    GROUP BY DATE_FORMAT(date, '%Y-%m-%d %H')
")->getResultArray();


                    // $total_radiation=[];
                    $irradiance =  getEnergy($total_radiation);
                    // var_dump($irradiance); die;
                    $ep = 0;
                    $abs = 0;
                    foreach ($irradiance as $ct => $val) {
                        $ep = ($ma * $em  * $val) / 1000;
                        $ep = round($ep, 2);
                    }
                    $abs = ($ep > 0) ? round(($real / $ep) * 100, 0) : 0;
                    $perfomance_ratio = ($abs * $efisiensi_sitem) / 100;
                    $perfomance_ratio = round($perfomance_ratio, 0);

                    $irr_total = 0;
                    // foreach ($total_radiation as $ti) {
                    //     $irr_total += $ti['solar'];
                    // }
                    foreach ($irradiance as $ct => $val) {
                        $irr_total = $val / 1000;
                    }

                    // PR THT
                    if ($url_akses == "b7ZRTA") {
                        $dayOfWeek = date('N', strtotime($date)); // Get the day of the week (1 = Monday, 7 = Sunday)
                        # Check if the date is a weekend or a weekday
                        $percentage = ($ep > 0) ? (($real / $ep) * 100) : 0;
                        # 6 = Saturday, 7 = Sunday
                        if ($dayOfWeek == 6 || $dayOfWeek == 7) {
                            $total_hari_weekend += 1;
                            if ($abs <= 0 || $abs > $pr_upper) {
                                // skip
                                $abs = 0;
                            } else {
                                // $total_prod_cal += $real;
                                // $total_pot_cal += $ep;
                                $pr_weekend[$date] = round($percentage, 2);
                                $abs = $abs;
                            }
                        } else {
                            $total_hari_weekday += 1;
                            $isLiburNasional = hariLiburNasional($date);

                            if ($abs <= 0 || $abs > $pr_upper) {
                                // skip
                                $abs = 0;
                            } else {
                                if ($isLiburNasional) {
                                    // skip
                                } else {
                                    $total_prod_cal += $real;
                                    $total_pot_cal += $ep;
                                    $pr_weekday[$date] = round($percentage, 2);
                                    $abs = $abs;
                                }
                            }
                        }
                        // $abs = $abs.'%';
                    } else {
                        $dayOfWeek = date('N', strtotime($date)); // Get the day of the week (1 = Monday, 7 = Sunday)
                        # Check if the date is a weekend or a weekday
                        $percentage = ($ep > 0) ? (($real / $ep) * 100) : 0;
                        # 6 = Saturday, 7 = Sunday
                        $total_hari_weekday += 1;

                        // if ($abs <= 0 || $abs > 100) {
                        if ($abs < $pr_lower || $abs > $pr_upper) {
                            // skip
                            $abs = 0;
                            //  $abs = $abs.'%';
                        } else {
                            $total_prod_cal += $real;
                            $total_pot_cal += $ep;
                            $pr_weekday[$date] = round($percentage, 2);
                            $abs = $abs;
                        }
                    }

                    // if($abs >100){
                    //     $abs ='-';

                    // }else{
                    //     $abs = $abs.' %';
                    // }

                    if ($real > $ep) {
                        $perfomance_ratio = '-';
                        // $abs ='-';
                    } else {
                        $perfomance_ratio = $perfomance_ratio . ' %';
                        // $abs = $abs.' %';
                    }




                    // Simpan data untuk dipakai di dua tabel
                    $processed_energy[] = [
                        'date' => $date,
                        'real' => $real,
                        'ep' => $ep,
                        'abs' => $abs,
                        'comp_target' => $daily_target,
                        'tar' => $tar,
                        'perfomance_ratio' => $perfomance_ratio,
                        'irr_total' => $irr_total,
                        'export_start' => $de['export_start'],
                        'export_end' => $de['export_end'],
                        'export' => $de['export'],
                        'import_start' => $de['import_start'],
                        'import_end' => $de['import_end'],
                        'import' => $de['import'],
                    ];

                    $tot_prod += $real;
                    $tot_pot += $ep;
                    $tot_abs += $abs;
                    $tot_target += $comp_target;
                    $tot_ach += $tar;
                    $no++;
                }
                ?>

                <?php foreach ($processed_energy as $row): ?>
                    <tr>
                        <td style="text-align: center;"><?= date('d', strtotime($row['date'])) . '-' .  bulan_sort(date('m', strtotime($row['date']))) ?></td>
                        <td style="text-align: center;"><?= round($row['real'], 0) ?></td>
                        <!--<td style="text-align: center;"><?= round($row['ep'], 0) ?></td>-->
                        <td style="text-align: center;"><?= ($row['abs'] == 0) ? '-' : $row['abs'] . '%' ?></td>
                        <td style="text-align: center;"><?= round($row['comp_target'], 0) ?></td>
                        <td style="text-align: center;"><?= $row['tar'] ?>%</td>
                        <!--<td style="text-align: center;"><?= $row['perfomance_ratio'] ?></td>-->
                        <!--<td style="text-align: center;"><?= formatAngka($row['irr_total']) ?></td>-->
                    </tr>
                <?php endforeach; ?>

                <tr>
                    <?php

                    if ($url_akses == "b7ZRTA") {
                        // // KALO THT
                        // #Weekday PR
                        $pr_weekday = array_filter($pr_weekday);
                        if (count($pr_weekday) === 0) {
                            $abs = 0;
                        } else {
                            $pr_weekday = array_sum($pr_weekday) / count($pr_weekday);
                            $abs = round($pr_weekday, 0);
                        }
                    } else {
                        $abs = ($total_prod_cal / $total_pot_cal) * 100;
                    }

                    // var_dump($total_pot_cal); die;

                    // $pr_weekday = array_filter($pr_weekday);
                    // // var_dump(); die;
                    // $total_pr = count($pr_weekday) + 1;
                    // // var_dump($total_pr); die;

                    // if (count($pr_weekday) === 0) {
                    //     $abs = 0;
                    // } else {
                    //     $pr_weekday = array_sum($pr_weekday) / $total_pr;
                    //     $abs = round($pr_weekday, 0);
                    // }

                    $ach_all = ($tot_prod / $tot_target) * 100;
                    $ach_all = round($ach_all, 0);
                    ?>

                    <td style="text-align: center; font-weight:bold;font-size:8px;color: #fff; background-color:#00b050">TOTAL</td>
                    <td style="text-align: center;font-weight:bold;font-size:8px;color: #fff; background-color:#00b050"> <?= formatAngkaLeasing(round($tot_prod, 0)) ?> </td>
                    <td style="text-align: center; font-weight:bold;font-size:8px;color: #fff; background-color:#00b050"> <?= round(($abs), 0) ?> %</td>
                    <td style="text-align: center; font-weight:bold;font-size:8px;color: #fff; background-color:#00b050"> <?= formatAngkaLeasing(round($tot_target, 0)) ?> </td>
                    <td style="text-align: center; font-weight:bold;font-size:8px;color: #fff; background-color:#00b050"> <?= $ach_all ?> % </td>


                </tr>

            </tbody>

        </table>
        <div class="notes" style="border: 1px solid black;height:50px; margin-top:5px;font-size:8px">
            <span style="font-weight:bold">Notes :</span><br>
            <span style="text-align: justify;font-size:10px"><?= $invoice['notes'] ?></p>
        </div>

    </div>

    <div class="page_break" style="page-break-before: always;"></div>
    <div class="content0">

        <div style="text-align: justify;font-size:12px"><span>
                Demikian Berita Acara ini dibuat dengan sebenar-benarnya untuk diketahui semua pihak terkait dan
                dipergunakan sebagaimana mestinya.

            </span></div>

        <p style="font-size: 12px; text-align:right"><?= $location ?>, <?= bulan_indo($invoice['tgl_ba']) ?></p>

        <?php if ($url_akses == "b7ZRTA") {
        ?>
            <table border="0" style="width: 100%;">
                <tr>
                    <td style="text-align: center; font-size:12px;">PIHAK PERTAMA</td>
                    <td style="text-align: center; font-size:12px;">PIHAK KEDUA</td>
                </tr>
                <tr>
                    <td style="text-align: center; font-size:12px">PT TONG HONG TANNERY </td>
                    <td style="text-align: center; font-size:12px">PT SUMBER ENERGI SURYA NUSANTARA</td>
                </tr>
                <tr>
                    <td style="text-align: center; font-size:12px;font-weight:bold"><?= $ba_pembacaan_meter_pertama['position'] ?></td>
                    <td style="text-align: center; font-size:12px;font-weight:bold">HEAD OF OPERATION & MAINTENANCE </td>
                </tr>
                <tr>
                    <td style="text-align: center; font-size:12px;"></td>
                    <td style="text-align: center; font-size:10px; padding-top: 60px;">
                        <?php if ($invoice['status'] == 5) {
                        ?>
                            <img src="<?= base_url('public/assets/uploads/rama.jpeg') ?>" alt="ttd" style="width: 80px; height:80px">
                        <?php  } ?>

                    </td>
                </tr>
                <tr>
                    <td style="text-align: center; font-size:12px;"><u><?= $ba_pembacaan_meter_pertama['pic_name'] ?></u></td>
                    <td style="text-align: center; font-size:12px;"><u><?= $ba_pembacaan_meter_kedua['pic_name'] ?></u></td>
                </tr>
            </table>
        <?php } else {
        ?>
            <table border="0" style="width: 100%;">
                <tr>
                    <td style="text-align: center; font-size:12px;">PIHAK PERTAMA</td>
                    <td style="text-align: center; font-size:12px;">PIHAK KEDUA</td>
                </tr>
                <tr>
                    <td style="text-align: center; font-size:12px">PT INDORAMA POLYPET INDONESIA </td>
                    <td style="text-align: center; font-size:12px">PT PEJUANG SURYA NUSANTARA</td>
                </tr>
                <tr>
                    <td style="text-align: center; font-size:12px;font-weight:bold"><?= $ba_pembacaan_meter_pertama['position'] ?></td>
                    <td style="text-align: center; font-size:12px;font-weight:bold">HEAD OF OPERATION & MAINTENANCE </td>
                </tr>
                <tr>
                    <td style="text-align: center; font-size:12px;"></td>
                    <td style="text-align: center; font-size:10px; padding-top: 60px;">
                        <?php if ($invoice['status'] == 5) {
                        ?>
                            <img src="<?= base_url('public/assets/uploads/rama.jpeg') ?>" alt="ttd" style="width: 80px; height:80px">
                        <?php  } ?>

                    </td>
                </tr>
                <tr>
                    <td style="text-align: center; font-size:12px;"><u><?= $ba_pembacaan_meter_pertama['pic_name'] ?></u></td>
                    <td style="text-align: center; font-size:12px;"><u><?= $ba_pembacaan_meter_kedua['pic_name'] ?></u></td>
                </tr>
            </table>


        <?php  } ?>

    </div>
    <div class="page_break" style="page-break-before: always;"></div>
    <div class="content0">
        <p><u>Lampiran 1. Definisi </u></p>
        <?php if ($invoice['initial'] == 'IPPI') { ?>
            <img src="<?= base_url('public/assets/uploads/lampiran_ippi_v2.png') ?>" alt="ttd" style="width: 1024px; ">
        <?php } else {
        ?>
            <img src="<?= base_url('public/assets/uploads/lampiran_tht_v2.png') ?>" alt="ttd" style="width: 1024px; ">
        <?php  } ?>
    </div>



</div>