<div class="title" style="margin: 35px;font-family: Calibri, Candara, Segoe, " Segoe UI", Optima, Arial, sans-serif;">

    <?php

    use Config\Database;

    $this->dbsmart = Database::connect('database_smart');
    $operationModel = new \App\Models\OperationModel();

    // all the data process here
    $url_akses = $invoice['url_akses'];
    $month = $invoice['bulan'];
    $just_month = date('m', strtotime($month));
    $just_year = date('Y', strtotime($month));
    $monthly = $this->dbsmart->table('tb_energy_monthly')
        ->where('url_akses', $url_akses)
        ->where('month', $month)
        ->get()
        ->getRowArray();
    $fkm = $invoice['fkm'];
    $hasil_export = 0;
    $hasil_import = 0;
    $fkm_pembanding = $invoice['fkm_pembanding'];
    $fit = $invoice['fit'];
    $hasil_export_pembanding = 0;
    $hasil_import_pembanding = 0;
    $selisih_ex = 0;
    $selisih_im = 0;
    $prosentase_ex = 0;
    $prosentase_im = 0;
    $elt = 0;
    $elt_fkm = 0;
    $export_awal = 0;
    $export_akhir = 0;
    $import_awal = 0;
    $import_akhir = 0;
    $export_awal_pembanding = 0;
    $export_akhir_pembanding = 0;
    $import_awal_pembanding = 0;
    $import_akhir_pembanding = 0;
    $pt_name = 0;
    $elt = 0;
    $elt_fkm = 0;
    $edb = 0;
    $jp = 0;
    $jp_rp = 0;
    $kel = 0;
    if ($monthly != NULL) {
        $export_awal = ($monthly['export_awal'] != NULL) ? ($monthly['export_awal']) : 0;
        $export_akhir = ($monthly['export_akhir'] != NULL) ? ($monthly['export_akhir']) : 0;
        $hasil_export = ($export_akhir - $export_awal);
        $hasil_export = round($hasil_export, 3);

        $import_awal = ($monthly['import_awal'] != NULL) ? ($monthly['import_awal']) : 0;
        $import_akhir = ($monthly['import_akhir'] != NULL) ? ($monthly['import_akhir']) : 0;
        $hasil_import = ($import_akhir - $import_awal);
        $hasil_import = round($hasil_import, 3);

        // pembanding
        $export_awal_pembanding = ($monthly['export_awal_pembanding'] != NULL) ? ($monthly['export_awal_pembanding']) : 0;
        $export_akhir_pembanding = ($monthly['export_akhir_pembanding'] != NULL) ? ($monthly['export_akhir_pembanding']) : 0;
        $hasil_export_pembanding = ($export_akhir_pembanding - $export_awal_pembanding);
        $hasil_export_pembanding = round($hasil_export_pembanding, 3);

        $import_awal_pembanding = ($monthly['import_awal_pembanding'] != NULL) ? ($monthly['import_awal_pembanding']) : 0;
        $import_akhir_pembanding = ($monthly['import_akhir_pembanding'] != NULL) ? ($monthly['import_akhir_pembanding']) : 0;
        $hasil_import_pembanding = ($import_akhir_pembanding - $import_awal_pembanding);
        $hasil_import_pembanding = round($hasil_import_pembanding, 3);

        $selisih_ex = $hasil_export_pembanding - $hasil_export;
        $selisih_im = $hasil_import_pembanding - $hasil_import;

        $prosentase_ex = round(($selisih_ex / $hasil_export) * 100, 1);
        $prosentase_im = round(($selisih_im / $hasil_import) * 100, 1);
        $elt = $hasil_export - $hasil_import;
        $elt_fkm = $elt * $fkm;
        $kdd = 0;
        $edb = $elt_fkm + $kdd;
    }
    // var_dump($kel);
    // die;

    $active_year = date('Y', strtotime($invoice['bulan']));
    $kontrak = $this->dbsmart->table('tb_history_data_kontraktual')
        ->where('kode_project', $url_akses)
        ->where('month', $month)
        ->get()
        ->getRowArray();
    $dpb_bulanan = $kontrak['produksi_bulanan'] ?? 0;

    if ($edb < (1.1 * $dpb_bulanan)) {
        $kel = 0;
    } else {
        $kel = $edb - (1.1 * $dpb_bulanan);
    }
    // var_dump($kel); die;
    // var_dump($invoice['jisdor']); die;
    $jp = ((($edb - $kel) * $invoice['fit'])) +  (($kel * $invoice['fit']) / 2);
    $jp_rp = $jp * $invoice['jisdor'];
    $jp = round($jp, 2);

    $jp_rp = round($jp_rp, 2);

    // For N,M
    $last_operation = $this->dbsmart->table('tb_last_production')
        ->where('url_akses', $url_akses)
        ->get()
        ->getRowArray();
    $last_n = $last_operation['n'];
    $last_m = $last_operation['m'];
    $m_month = $last_operation['m_month'];
    $n_berjalan = $last_operation['tahun_berjalan'];

    // if ($n_berjalan != $active_year) {
    //     // cek selisih active year sama last year
    //     $selisih = $active_year - $n_berjalan;
    //     $last_n += $selisih;
    // }


    // M
    $foh = $operationModel->TripMonthCategory($url_akses, $month, 'FOH')->getRowArray();
    $foh = ($foh['total'] != NULL) ? $foh['total'] : 0;
    $moh = $operationModel->TripMonthCategory($url_akses, $month, 'MOH')->getRowArray();
    $moh = ($moh['total'] != NULL) ? $moh['total'] : 0;
    $poh = $operationModel->TripMonthCategory($url_akses, $month, 'POH')->getRowArray();
    $poh = ($poh['total'] != NULL) ? $poh['total'] : 0;
    $ppa = $operationModel->TripMonthCategory($url_akses, $month, 'PPA')->getRowArray();
    $ppa = ($ppa['total'] != NULL) ? $ppa['total'] : 0;

    // $sh = $this->energy->TripMonthCategory($url_akses, $month, 'SH')->row_array();
    // $sh = ($sh['total'] != NULL) ? $sh['total'] : 0;
    $rsh = $operationModel->TripMonthCategory($url_akses, $month, 'RSH')->getRowArray();
    $rsh = ($rsh['total'] != NULL) ? $rsh['total'] : 0;

    $total_hari_per_month =  jumlah_hari(date("$month"));

    $uh = $foh + $moh + $poh;
    $ph = 12 * $total_hari_per_month;
    $ah = $ph - $uh;
    $eaf_data = ($ah / $ph) * 100;
    $sh = $ah - $rsh;
    // if ($m_month != $month) {
    //     // kalo bulan terkir tidak sama dengan bulan invoice dibuat, makan jumlahlahkan last_m dengan operation bulan invoice berjalan
    //     $last_m += $sh;
    // }

    $date = DateTime::createFromFormat('Y-m', $month);
    // 1 tahun sebelumnya
    $oneYearBefore = $date->modify('-1 year')->format('Y');
    // EDTn-1
    $edtn_1 = $this->dbsmart->table('tb_summary_energy')
        ->selectSum('energy_production')
        ->like('created', $oneYearBefore, 'after') // filter month mulai dengan 2024
        ->where('kode_project', $url_akses)
        ->get()
        ->getRowArray();

    $edtn_1 = round($edtn_1['energy_production'], 3);

    // Karena modify() mengubah langsung objek $date, perlu buat baru lagi
    $date = DateTime::createFromFormat('Y-m', $month);
    // 2 tahun sebelumnya
    $twoYearsBefore = $date->modify('-2 years')->format('Y');

    $edtn_2 = $this->dbsmart->table('tb_summary_energy')
        ->selectSum('energy_production')
        ->like('created', $twoYearsBefore, 'after') // filter month mulai dengan 2024
        ->where('kode_project', $url_akses)
        ->get()
        ->getRowArray();



    $edtn_2 = round($edtn_2['energy_production'], 0);

    // 3 tahun fiskal
    $date = DateTime::createFromFormat('Y-m', $month);
    // 2 tahun sebelumnya
    $treeYearsBefore = $date->modify('-3 years')->format('Y');

    $edtn_3 = $this->dbsmart->table('tb_summary_energy')
        ->selectSum('energy_production')
        ->like('created', $treeYearsBefore, 'after') // filter month mulai dengan 2024
        ->where('kode_project', $url_akses)
        ->get()
        ->getRowArray();

    $edtn_3 = round($edtn_3['energy_production'], 0);

    // PDN
    $sum_edt = ($edtn_1 + $edtn_2 + $edtn_3) / $last_m;
    $sum_edt = round($sum_edt, 0);


    // KKD
    $totalSeconds = 0;
    $totalSeconds_sebelumnya = 0;
    $ppa_bulan_ini = $this->dbsmart->query("
        SELECT hours  
        FROM tb_trip 
        WHERE url_akses = ? 
        AND category = 'PPA' 
        AND DATE_FORMAT(date, '%Y-%m') = ?
    ", [$url_akses, $month])->getResultArray();
    foreach ($ppa_bulan_ini as $d) {
        list($hours, $minutes, $seconds) = explode(':', $d['hours']);
        $totalSeconds += ($hours * 3600) + ($minutes * 60) + $seconds;
    }
    // Konversi balik ke format jam
    $hours = floor($totalSeconds / 3600);
    $minutes = floor(($totalSeconds % 3600) / 60);
    $seconds = $totalSeconds % 60;
    // Format biar tetep 2 digit
    $totalTime = sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);


    // // PPA sebelumnya
    // // Buat objek tanggal dari string
    // $date = DateTime::createFromFormat('Y-m', $month);
    // // Kurangi 1 bulan
    // $date->modify('-1 month');
    // // Ambil hasilnya
    // $previousMonth = $date->format('Y-m');
    // $ppa_sebelumnya = $this->db->query("SELECT hours  FROM tb_trip WHERE url_akses='$url_akses' AND category='PPA' AND DATE_FORMAT(date, '%Y-%m')='$previousMonth'")->result_array();
    // foreach ($ppa_sebelumnya as $d) {
    //     list($hours, $minutes, $seconds) = explode(':', $d['hours']);
    //     $totalSeconds_sebelumnya += ($hours * 3600) + ($minutes * 60) + $seconds;
    // }
    // // Konversi balik ke format jam
    // $hours = floor($totalSeconds_sebelumnya / 3600);
    // $minutes = floor(($totalSeconds_sebelumnya % 3600) / 60);
    // $seconds = $totalSeconds_sebelumnya % 60;
    // // Format biar tetep 2 digit
    // $totalTimeSebelumnya = sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);

    // PPA sebelumnya
    // Buat objek tanggal dari string
    $date = DateTime::createFromFormat('Y-m', $month);
    // Kurangi 1 bulan
    $date->modify('-1 month');
    // Ambil hasilnya
    $previousMonth = $date->format('Y-m');
    $date = DateTime::createFromFormat('Y-m', $month);
    $currentMonth = (int)$date->format('m');
    $year = $date->format('Y');

    // Dapatkan semua bulan sebelumnya dalam tahun yang sama
    $previousMonths = [];
    for ($m = $currentMonth - 1; $m >= 1; $m--) {
        $previousMonths[] = sprintf('%s-%02d', $year, $m);
    }

    // Lanjut hanya jika ada bulan sebelumnya
    $totalSeconds_sebelumnya = 0;
    if (!empty($previousMonths)) {
        // Format untuk SQL IN clause
        $monthIn = "'" . implode("','", $previousMonths) . "'";

        // Query ambil data jam dari bulan-bulan sebelumnya
        $query = $this->dbsmart->query("
                    SELECT hours 
                    FROM tb_trip 
                    WHERE url_akses = '$url_akses'
                        AND category = 'PPA'
                        AND DATE_FORMAT(date, '%Y-%m') IN ($monthIn)
                ")->getResultArray();

        // Hitung total detik dari hours
        foreach ($query as $d) {
            list($hours, $minutes, $seconds) = explode(':', $d['hours']);
            $totalSeconds_sebelumnya += ($hours * 3600) + ($minutes * 60) + $seconds;
        }
    }

    // Konversi balik ke format jam
    $hours = floor($totalSeconds_sebelumnya / 3600);
    $minutes = floor(($totalSeconds_sebelumnya % 3600) / 60);
    $seconds = $totalSeconds_sebelumnya % 60;
    // Format biar tetep 2 digit
    $totalTimeSebelumnya = sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);

    // TOTAL PPA
    // Konversi ke detik
    list($h1, $m1, $s1) = explode(':', $totalTime);
    list($h2, $m2, $s2) = explode(':', $totalTimeSebelumnya);

    $seconds1 = $h1 * 3600 + $m1 * 60 + $s1;
    $seconds2 = $h2 * 3600 + $m2 * 60 + $s2;

    // Jumlahkan semua detik
    $totalSeconds = $seconds1 + $seconds2;

    // Konversi balik ke format jam
    $hours = floor($totalSeconds / 3600);
    $minutes = floor(($totalSeconds % 3600) / 60);
    $seconds = $totalSeconds % 60;

    $totalResult = sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);




    if ($url_akses == "plnHambapraing") {
        $catatan = 'Berdasarkan Stand kWh Meter Exim PLTS Sumba timur';
        $pt_name = "PT. Buana Energi Surya Persada";
        $project_name = "PLTS 1 MWp Sumba Timur";
        $ba_title = "Berdasarkan hasil pencatatan angka Stand kWh Meter Utama di unit pembangkit IPP PLTS Sumba Timur kapasitas terpasang 1 MWp yang berlokasi di desa Hambapraing, kec. Kanatang, Kab. Sumba 
            Timur–NTT, maka dengan ini PIHAK PERTAMA dan PIHAK KEDUA sepakat menyatakan bahwa:";
        $lokasi = "Waingapu";
    } elseif ($url_akses == "plnWairbleler") {
        $catatan = "Berdasarkan Stand kWh Meter Exim PLTS Maumere - Sikka Flores";
        $pt_name = "PT. Indo Solusi Utama";
        $project_name = "PLTS 1 MWp Maumere";
        $ba_title = "Berdasarkan hasil pencatatan angka Stand kWh Meter Utama di unit pembangkit IPP PLTS Maumere kapasitas terpasang 1 MWp yang berlokasi di Desa Wairbleler, Kec. Waigete, Kab. Sikka–NTT, maka 
            dengan ini PIHAK PERTAMA dan PIHAK KEDUA sepakat menyatakan bahwa :";
        $lokasi = "Maumere";
    } elseif ($url_akses == "plnWewaria") {
        $catatan = "Berdasarkan Stand kWh Meter Exim PLTS Ende-Kab. Ende Flores";
        $pt_name = "PT. Indo Solusi Utama";
        $project_name = "PLTS 1 MWp Ende";
        $ba_title = "Berdasarkan hasil pencatatan angka Stand kWh Meter Utama di unit pembangkit IPP PLTS Ende
kapasitas terpasang 1 MWp yang berlokasi di Desa Wewaria, Kec. Wewaria, Kab. Ende–NTT, maka
dengan ini PIHAK PERTAMA dan PIHAK KEDUA sepakat menyatakan bahwa:";
        $lokasi = "Ende";
    }




    $ba_pembacaan_meter_pertama = $this->dbsmart->table('tb_detail_ba_approval')
        ->where('url_akses', $url_akses)
        ->where('type_ba', 'BA Pembacaan kWh Utama')
        ->where('category', 'Pihak Pertama')
        ->get()
        ->getRowArray();
    $ba_pembacaan_meter_kedua = $this->dbsmart->table('tb_detail_ba_approval')
        ->where('url_akses', $url_akses)
        ->where('type_ba', 'BA Pembacaan kWh Utama')
        ->where('category', 'Pihak Kedua')
        ->get()
        ->getRowArray();
    $ba_pembacaan_meter_pengawas = $this->dbsmart->table('tb_detail_ba_approval')
        ->where('url_akses', $url_akses)
        ->where('type_ba', 'BA Produksi Listrik')
        ->where('category', 'Pengawas Pekerjaan')
        ->get()
        ->getRowArray();
    ?>

    <div class="content">
        <h3 style="text-align:center; margin:0;">BERITA ACARA</h3>
        <p style="font-size: 13px; text-align:center; margin:0;">No.<?= $invoice['no_ba_uiw'] ?></p>
        <h3 style="text-align:center; margin:0;">TENTANG</h3>
        <h3 style="text-align:center; margin:0;">PERHITUNGAN PEMBAYARAN</h3>
        <p style="font-size: 14px; text-align:center; margin:0;">PERIODE 01 s/d <?= $jumlah_hari ?> <?= bulan($just_month) ?> <?= $just_year ?></p>

    </div>
    <div class="isi-history" style="border-right: 1px solid gray; height:196px; width:100%">
        <table class="custom-table" style=" border-collapse: collapse;
                width: 100%;">
            <tr>
                <td colspan="4" class="header" style="background-color: #b4d27b;
                text-align: center;
                font-weight: bold;
                color: black;
                padding: 6px; border:1px solid black">HISTORI DATA KONTRAKTUAL</td>
            </tr>
            <tr>
                <td style="border: 1px solid black;padding: 4px;">Deklarasi Produksi Tahunan</td>
                <td style="border: 1px solid black;padding: 4px;">DPTn</td>
                <td style="border-right: 0px; border-bottom: 1px solid black;padding: 4px;text-align: center;"><?= isset($kontrak['produksi_tahunan']) ? formatAngkaLeasing($kontrak['produksi_tahunan']) : '0' ?></td>
                <td style="border-top: 1px;border-bottom: 1px solid black;" class="no-left-border">kWh</td>
            </tr>
            <tr>
                <td style="border: 1px solid black;padding: 4px;">Deklarasi Produksi Bulanan</td>
                <td style="border: 1px solid black;padding: 4px;">DPB</td>
                <td style="border-right: 0px; border-top: 1px;border-bottom: 1px solid black;padding: 4px;text-align: center;"><?= isset($kontrak['produksi_bulanan']) ? formatAngkaLeasing($kontrak['produksi_bulanan']) : '0' ?></td>
                <td style="border-top: 1px;border-bottom: 1px solid black;" class="no-left-border">kWh</td>
            </tr>
            <tr>
                <td style="border: 1px solid black;
                padding: 4px;">Jumlah Energi Yang Diperhitungkan Tahunan<br><br>pada Satu tahun fiskal sebelumnya</td>
                <td style="border: 1px solid black;
                padding: 4px;">EDTn-1</td>
                <td style="border-right: 0px; border-top: 1px;border-bottom: 1px solid black;padding: 4px;text-align: center;"><?= formatAngkaLeasing($edtn_1) ?></td>
                <td style="border-top: 1px;border-bottom: 1px solid black;" class="no-left-border">kWh</td>
            </tr>
            <tr>
                <td style="border: 1px solid black;
                padding: 4px;">Jumlah Energi Yang Diperhitungkan Tahunan<br><br>pada Dua tahun fiskal sebelumnya</td>
                <td style="border: 1px solid black;
                padding: 4px;">EDTn-2</td>
                <td style="border-right: 0px; border-top: 1px;border-bottom: 1px solid black;padding: 4px;text-align: center;"><?= formatAngkaLeasing($edtn_2) ?></td>
                <td style="border-top: 1px;border-bottom: 1px solid black;" class="no-left-border">kWh</td>
            </tr>
            <tr>
                <td style="border: 1px solid black;
                padding: 4px;">Jumlah Energi Yang Diperhitungkan Tahunan<br><br>pada Tiga tahun fiskal sebelumnya</td>
                <td style="border: 1px solid black;
                padding: 4px;">EDTn-3</td>
                <td style="border-right: 0px; border-top: 1px; border-bottom: 1px solid black;padding: 4px;text-align: center;"><?= formatAngkaLeasing($edtn_3) ?></td>
                <td style="border-top: 1px; border-bottom: 1px solid black;" class="no-left-border">kWh</td>
            </tr>
            <tr>
                <td style="border: 1px solid black;
                padding: 4px;">Harga Energi Listrik</td>
                <td style="border: 1px solid black;
                padding: 4px;">HEL</td>
                <td style="border-right: 0px; border-top: 1px;border-bottom: 1px solid black;padding: 4px;text-align: center;"><?= str_replace(".", ",", $invoice['fit']) ?></td>
                <td style="border-top: 1px; border-bottom: 1px solid black;" class="no-left-border">USD</td>
            </tr>
        </table>
    </div>
    <br>
    <div class="isi-history" style="border: 1px solid black; height:196px; width:100%">
        <table border="0" style="border-collapse: collapse; width: 100%;">
            <tr>
                <td colspan="2" style="background-color: #b4d27b; border: none; font-weight: bold; text-align: center;">
                    POTENSI DISALURKAN (PD)
                </td>
            </tr>
            <!-- Bagian definisi tanpa border, dengan posisi agak ke tengah -->
            <tr style="border: none;">
                <td style="border: none; padding-left: 60px; font-size: 12px; width: 150px;">EDT (kWh)</td>
                <td style="border: none;font-size: 12px;">JUMLAH ENERGI YANG DIPERHITUNGKAN Tahunan</td>
            </tr>
            <tr style="border: none;">
                <td style="border: none; padding-left: 60px; font-size: 12px;">DPT (kWh)</td>
                <td style="border: none;font-size: 12px;">DEKLARASI PRODUKSI TAHUNAN</td>
            </tr>
            <tr style="border: none;">
                <td style="border: none; padding-left: 60px; font-size: 12px;">m</td>
                <td style="border: none;font-size: 12px;">Jumlah JAM PRODUKSI dari TAHUN FISKAL n-1 s.d. n-3</td>
            </tr>
            <tr style="border: none;">
                <td style="border: none; padding-left: 60px; font-size: 12px;">n</td>
                <td style="border: none;font-size: 12px;">TAHUN FISKAL BERJALAN</td>
            </tr>
            <!-- Bagian kotak data -->
            <br>
            <tr>
                <td colspan="2">
                    <div class="isi-history" style="border: 1px solid black; height:196px; width:100%; padding: 10px; box-sizing: border-box;">
                        <table border="0" style="border-collapse: collapse; margin: 10px auto; width: 50%; margin-left:55px; border: 1px solid black;">

                            <tr>
                                <td colspan="2" style="padding-top: 10px; font-size: 12px;">Untuk Setelah TAHUN FISKAL 3</td>
                            </tr>
                            <tr>
                                <td style="padding: 10px;"></td>
                            </tr>
                            <tr>
                                <td>EDTn-1</td>
                                <td><?= formatAngkaLeasing($edtn_1) ?> kWh</td>
                            </tr>
                            <tr>
                                <td>EDTn-2</td>
                                <td><?= formatAngkaLeasing($edtn_2) ?> kWh</td>
                            </tr>
                            <tr>
                                <td>EDTn-3</td>
                                <td><?= formatAngkaLeasing($edtn_3) ?> kWh</td>
                            </tr>
                            <tr>
                                <td>n</td>
                                <td><?= $last_n ?></td>
                            </tr>
                            <tr>
                                <td>m</td>
                                <td><?= formatAngkaLeasing($last_m) ?></td>
                            </tr>
                            <tr style="border: 1px solid black;">
                                <td style="font-weight: bold;">PDn</td>
                                <td style="font-weight: bold;"><?= $sum_edt ?> kWh/Jam</td>
                            </tr>
                        </table>
                    </div>
                </td>
            </tr>
        </table>

    </div>
    <div class="page_break" style="page-break-before: always;"></div>
    <div class="content">
        <h3 style="text-align:center; margin:0;">BERITA ACARA</h3>
        <p style="font-size: 13px; text-align:center; margin:0;">No.<?= $invoice['no_ba_uiw'] ?></p>
        <h3 style="text-align:center; margin:0;">TENTANG</h3>
        <h3 style="text-align:center; margin:0;">PERHITUNGAN PEMBAYARAN</h3>
        <p style="font-size: 14px; text-align:center; margin:0;">PERIODE 01 s/d <?= $jumlah_hari ?> <?= bulan($just_month) ?> <?= $just_year ?></p>

    </div>
    <div class="isi-content3" style="border: 2px solid black; height:260px; width:80%;margin-left:auto;margin-right:auto;">
        <h5 style="text-align: center; margin:0; padding:0; border-bottom:1px solid gray;background-color: #b4d27b;">ENERGI LISTRIK TERUKUR (ELT)
        </h5>
        <p style="text-align: center; margin:0; padding:0;">Transaksi Energi <?= $project_name ?>
            <br>
            <?= $pt_name ?>
        </p>
        <table border="1" style="width: 100%; margin-top:0px;border-collapse: collapse; font-size: 12px;">
            <tr>
                <td colspan="5" style="width: 20%; text-align: center; font-size:12px">PERIODE : <?= periode_uiw($month) ?></td>
            </tr>
            <tr>
                <td colspan="5" style="width: 20%; border: none; font-size:12px">Catatan : </td>
            </tr>
            <tr>
                <td colspan="5" style="width: 20%; border: none; font-size:12px; text-align: center;"><?= $catatan ?> </td>
            </tr>
            <tr>
                <td style="width: 20%; font-size:12px;" colspan="5">Export </td>
            </tr>
            <tr>
                <td style="border:none; width: 20%;"></td>

                <td style="border:none; width: 20%; font-size:12px">Stand Awal kWh :</td>
                <td style="border:none; width: 10%; font-size:12px"><?= formatAngka($export_awal) ?></td>
                <td style="border:none; width: 20%;"></td>
                <td style="border:none; width: 10%;"></td>
            </tr>
            <tr>
                <td style="border:none;width: 20%;"></td>

                <td style="border:none;width: 20%; font-size:12px">Stand Akhir kWh :</td>
                <td style="border:none;width: 20%;"><?= formatAngka($export_akhir) ?></td>
                <td style="border:none;width: 20%; font-size:12px"></td>
                <td style="border:none;width: 10%;"></td>
            </tr>

            <tr>
                <td style="border:none;width: 20%; text-align:right; font-size:12px" colspan="2">Total kWh Export :</td>
                <td style="border:none;width: 10%;"><?= formatAngka($hasil_export) ?></td>
                <td colspan="2" style="border:none;width: 10%;">kWh (belum dikali FKM)</td>
                <!-- <td style="border:none;width: 10%;"></td> -->
            </tr>
            <tr>
                <td style="width: 20%; font-size:12px;" colspan="5">Impor </td>
            </tr>
            <tr>
                <td style="border:none; width: 20%;"></td>

                <td style="border:none; width: 20%; font-size:12px">Stand Awal kWh :</td>
                <td style="border:none; width: 10%; font-size:12px"><?= formatAngka($import_awal) ?></td>
                <td style="border:none; width: 20%;"></td>
                <td style="border:none; width: 10%;"></td>
            </tr>
            <tr>
                <td style="border:none;width: 20%;"></td>

                <td style="border:none;width: 20%; font-size:12px">Stand Akhir kWh :</td>
                <td style="border:none;width: 20%;"><?= formatAngka($import_akhir) ?></td>
                <td style="border:none;width: 20%; font-size:12px"></td>
                <td style="border:none;width: 10%;"></td>
            </tr>

            <tr>
                <td style="border:none;width: 20%; text-align:right; font-size:12px" colspan="2">Total kWh Impor :</td>
                <td style="border:none;width: 10%;"><?= formatAngka($hasil_import) ?></td>
                <td colspan="2" style="border:none;width: 10%;">kWh (belum dikali FKM)</td>
                <!-- <td style="border:none;width: 10%;"></td> -->
            </tr>

            <tr>
                <td style="width: 20%; text-align:left; padding-left: 20px; font-size:12px; font-weight:bold" colspan="3">ENERGI LISTRIK TERUKUR ELT :</td>
                <td colspan="2" style="width: 20%;"><?= formatAngka($elt) ?> kWh (belum dikali FKM)</td>

            </tr>
            <tr>
                <td style="width: 20%; text-align:center; font-size:12px; font-weight:bold" colspan="3">FKM</td>
                <td colspan="2" style="width: 20%;"><?= formatAngkaLeasing($invoice['fkm']) ?></td>
            </tr>
            <tr>
                <td style="width: 20%; text-align:left; padding-left: 20px; font-size:12px; font-weight:bold" colspan="3">ENERGI LISTRIK TERUKUR ELT :</td>
                <td colspan="2" style="width: 20%;"><?= formatAngkaLeasing($elt_fkm) ?> kWh
                </td>
            </tr>
        </table>
    </div>
    <div class="isi-content4" style="border: 1px solid black; margin-top:10px; height:160px; width:100%;margin-left:auto;margin-right:auto;">
        <h5 style="text-align: center; margin:0; padding:0; border-bottom:1px solid black;background-color: #b4d27b;">KOMPENSASI ATAS KELUAR DIPERHITUNGKAN
        </h5>
        <p style="font-size:10px; text-align:center; margin:0; padding:0;">Transaksi Energi <?= $project_name ?>
            <br>
            <?= $pt_name ?>
        </p>


        <table border="1" style="width: 100%; margin-top:0px;border-collapse: collapse; ">
            <tr>
                <td colspan="7" style="width: 20%; text-align: center; font-size:12px">PERIODE : <?= periode_uiw($month) ?></td>
            </tr>
            <tr>
                <td style="border:none;width: 70%; font-size:12px;padding:5px; margin:10px" colspan="4">Jumlah jam KELUAR DIPERHITUNGKAN bulan berjalan</td>
                <td style="border:none;width: 10%; font-size:12px">KDb :</td>
                <td style="border:none;width: 10%; font-size:12px"><?= $totalTime ?></td>
                <td style="border:none;width: 10%; font-size:12px">Jam</td>
            </tr>
            <tr>
                <td style="border:none;width: 70%; font-size:12px;padding:5px; margin:10px" colspan="4">Kumulatif ∑ KELUAR DIPERHITUNGKAN bulan sebelumnya</td>
                <td style="border:none;width: 10%; font-size:12px">∑KDb-1 :</td>
                <td style="border:none;width: 10%; font-size:12px"><?= $totalTimeSebelumnya ?></td>
                <td style="border:none;width: 10%; font-size:12px">Jam</td>
            </tr>
            <tr>
                <td style="border:none;width: 70%; font-size:12px;padding:5px; margin:10px" colspan="4">Kumulatif ∑ KELUAR DIPERHITUNGKAN pada akhir bulan ini</td>
                <td style="border:none;width: 10%; font-size:12px">∑KDb :</td>
                <td style="border:none;width: 10%; font-size:12px"><?= $totalResult ?></td>
                <td style="border:none;width: 10%; font-size:12px">Jam</td>
            </tr>
            <tr>
                <td style="border:none;width: 70%; font-size:12px;padding:5px; margin:10px" colspan="4">KELUAR DIPERHITUNGKAN dibayarkan bulan sebelumnya</td>
                <td style="border:none;width: 10%; font-size:12px">KKDb-1 :</td>
                <td style="border:none;width: 10%; font-size:12px">0</td>
                <td style="border:none;width: 10%; font-size:12px">Jam</td>
            </tr>
            <tr>
                <td style="border-right: 0px solid red; width: 70%; font-size:12px; font-weight:bold;padding:5px; margin:10px" colspan="4">KOMPENSASI KELUAR DIPERHITUNGKAN</td>
                <td style="border-left: 0px solid red; border-right: 0px solid red; width: 10%; font-size:12px">KKD :</td>
                <td style="border-left: 0px solid red; border-right: 0px solid red;width: 10%; font-size:12px">0</td>
                <td style="border-left: 0px solid red;width: 10%; font-size:12px">Jam</td>
            </tr>

        </table>
    </div>
    <div class="isi-content5" style="border: 1px solid black; margin-top:50px;width:100%;margin-left:auto;margin-right:auto;">
        <h5 style="text-align: center; margin:0; padding:0; border-bottom:1px solid black;background-color: #b4d27b;">ENERGI YANG DIPERHITUNGKAN BULANAN (EDB)
        </h5>
        <p style="font-size:10px; text-align:center; margin:0; padding:0;">Transaksi Energi <?= $project_name ?>
            <br>
            <?= $pt_name ?>
        </p>
        <table border="1" style="width: 100%; margin-top:0px;border-collapse: collapse; ">
            <tr>
                <td colspan="6" style="width: 20%; text-align: center; font-size:12px">PERIODE : <?= periode_uiw($month) ?></td>
            </tr>
            <tr>
                <td style="width: 10%; border:1px solid black; font-size:12px; text-align:right" colspan="4">ENERGI LISTRIK TERUKUR (ELT) :</td>
                <td style="width: 20%;border:1px solid black"><?= formatAngkaLeasing($elt_fkm) ?></td>
                <td style="width: 20%;border:1px solid black">kWh</td>
            </tr>
            <tr>
                <td style="width: 10%; border:1px solid black; font-size:12px; text-align:right" colspan="4">KOMPENSASI KELUAR DIPERHITUNGKAN (KKD) :</td>
                <td style="width: 20%;border:1px solid black">0</td>
                <td style="width: 20%;border:1px solid black">kWh</td>
            </tr>
            <tr>
                <td style="width: 10%; border:1px solid black; font-size:12px; text-align:right; font-weight: bold; " colspan="4">ELT + KKD = EDB =</td>
                <td style="width: 20%;border:1px solid black;font-weight: bold;"><?= formatAngkaLeasing($edb) ?></td>
                <td style="width: 20%;border:1px solid black;font-weight: bold;">kWh</td>
            </tr>


        </table>
    </div>


    <div class="page_break" style="page-break-before: always;"></div>
    <div class="content">
        <h3 style="text-align:center; margin:0;">BERITA ACARA</h3>
        <p style="font-size: 13px; text-align:center; margin:0;">No.<?= $invoice['no_ba_uiw'] ?></p>
        <h3 style="text-align:center; margin:0;">TENTANG</h3>
        <h3 style="text-align:center; margin:0;">PERHITUNGAN PEMBAYARAN</h3>
        <p style="font-size: 14px; text-align:center; margin:0;">PERIODE 01 s/d <?= $jumlah_hari ?> <?= bulan($just_month) ?> <?= $just_year ?></p>
    </div>
    <div class="isi-content4" style="border: 1px solid black; margin-top:10px; height:100px; width:100%;margin-left:auto;margin-right:auto;">
        <h5 style="text-align: center; margin:0; padding:0; border-bottom:1px solid black;background-color: #b4d27b;">KELEBIHAN ENERGI LISTRIK (KEL)
        </h5>
        <p style="text-align: center; margin:0; padding:0; font-size:14px;">PERIODE : <?= periode_uiw($month) ?>
        </p>
        <table border="1" style="width: 100%; margin-top:0px;border-collapse: collapse; ">
            <tr>
                <td style="width: 10%; border:1px solid black; font-size:12px; text-align:right" colspan="4">ENERGI YANG DIPERHITUNGKAN BULANAN (EDB):</td>
                <td style="width: 20%;border:1px solid black"><?= formatAngkaLeasing($edb) ?></td>
                <td style="width: 20%;border:1px solid black">kWh</td>
            </tr>
            <tr>
                <td style="width: 10%; border:1px solid black; font-size:12px; text-align:right" colspan="4">DEKLARASI PRODUKSI BULANAN (DPB):</td>
                <td style="width: 20%;border:1px solid black"><?= isset($kontrak['produksi_bulanan']) ? formatAngkaLeasing($kontrak['produksi_bulanan']) : '0' ?></td>
                <td style="width: 20%;border:1px solid black">kWh</td>
            </tr>
            <tr>
                <td style="width: 10%; border:1px solid black; font-size:12px; text-align:right; font-weight: bold;" colspan="4">EDB - 1,1*DPB = KEL =</td>
                <td style="width: 20%;border:1px solid black;font-weight: bold;"><?= formatAngkaLeasing(round($kel, 0)); ?></td>
                <td style="width: 20%;border:1px solid black;font-weight: bold;">kWh</td>
            </tr>


        </table>
    </div>
    <div class="isi-content5" style="border: 1px solid black; margin-top:50px; height:100px; width:100%;margin-left:auto;margin-right:auto;">
        <h5 style="text-align: center; margin:0; padding:0; border-bottom:1px solid black;background-color: #b4d27b;">PEMBAYARAN PERHITUNGAN TAGIHAN BULANAN
        </h5>
        <p style="text-align: center; margin:0; padding:0;"><?= $project_name ?>
            <br>
            <?= $pt_name ?>
        </p>
        <table border="1" style="width: 100%; margin-top:0px;border-collapse: collapse; ">
            <tr>
                <td colspan="4" style="width: 20%; text-align: center; font-size:12px">PERIODE : <?= periode_uiw($month) ?></td>
            </tr>
            <tr>
                <td style="width: 10%; border:1px solid black; font-size:12px; text-align:left">ENERGI YANG DIPERHITUNGKAN BULANAN (EDB) </td>
                <td style="width: 10%;border:1px solid black"></td>
                <td style="width: 10%;border:1px solid black"><?= formatAngka2Desimal($edb) ?></td>
                <td style="width: 10%;border:1px solid black">kWh</td>
            </tr>
            <tr>
                <td style="width: 10%; border:1px solid black; font-size:12px; text-align:left">KELEBIHAN ENERGI LISTRIK (KEL) </td>
                <td style="width: 10%;border:1px solid black"></td>
                <td style="width: 10%;border:1px solid black"><?= formatAngka2Desimal($kel); ?></td>
                <td style="width: 10%;border:1px solid black">kWh</td>
            </tr>
            <tr>
                <td style="width: 10%; border:1px solid black; font-size:12px; text-align:left">HARGA ENERGI LISTRIK (HEL) </td>
                <td style="width: 10%;border:1px solid black">$</td>
                <td style="width: 10%;border:1px solid black"><?= str_replace(".", ",", $invoice['fit']) ?></td>
                <td style="width: 10%;border:1px solid black"><?= $invoice['kurs'] ?></td>
            </tr>
            <tr>
                <td style="width: 10%; border:1px solid black; font-size:12px; text-align:left">JUMLAH PEMBAYARAN (USD) </td>
                <td style="width: 10%;border:1px solid black">$</td>

                <td style="width: 10%;border:1px solid black"><?= formatAngka2Desimal($jp); ?></td>
                <td style="width: 10%;border:1px solid black"></td>
            </tr>
            <tr>
                <td style="width: 10%; border:1px solid black; font-size:12px; text-align:left">Kurs USD - JISDOR (<?= bulan_indo($invoice['tgl_jisdor']) ?>) </td>
                <td style="width: 10%;border:1px solid black">Rp</td>
                <td style="width: 10%;border:1px solid black"><?= formatAngkaLeasing($invoice['jisdor']) ?></td>
                <td style="width: 10%;border:1px solid black"></td>
            </tr>

            <tr>
                <td style="width: 10%; border:1px solid black; font-weight:bold; font-size:12px; text-align:left; ">JUMLAH PEMBAYARAN (Rp) </td>
                <td style="width: 10%;border:1px solid black; font-weight:bold; ">Rp</td>
                <td style="width: 10%;border:1px solid black; font-weight:bold; "><?= formatAngkaLeasing($jp_rp) ?></td>
                <td style="border:1px solid black;font-weight:bold;"></td>
            </tr>
            <tr>
                <td colspan="4" style="vertical-align: middle; height: 50px; width: 10%; border:none; font-size:12px; text-align:left;">
                    <i>Jumlah Pembayaran (Rp) = (((EDB-KEL)*HEL)+(KEL*HEL/2))</i>
                </td>

            </tr>
        </table>
    </div>
    <br><br><br>
    <table border="0" style="width: 100%;">
        <tr>
            <td style="text-align: center; font-size:13px; ">Pihak Penjual,</td>
            <td style="text-align: center; font-size:13px;">Pihak Pembeli,</td>
        </tr>
        <tr>
            <td style="text-align: center; font-size:13px;font-weight:bold"><?= strtoupper(strtolower($pt_name)) ?></td>
            <td style="text-align: center; font-size:13px;font-weight:bold">PT. PLN (PERSERO) UIW NTT</td>
        </tr>
        <tr>
            <td style="text-align: center; font-size:13px;font-weight:bold;">DIREKTUR</td>
            <td style="text-align: center; font-size:13px;font-weight:bold">SENIOR MANAGER PERENCANAAN</td>
        </tr>
        <tr>
            <td style="text-align: center; font-size:13px; padding-top:100px;font-weight:bold">(RICO SYAH ALAM)</td>
            <!--<td style="text-align: center; font-size:13px; padding-top:100px;font-weight:bold">(SUDARTO)</u></td>-->
            <td style="text-align: center; font-size:13px; padding-top:100px;font-weight:bold">(MULKE GAL TUMANKEN)</u></td>
        </tr>
    </table>

</div>