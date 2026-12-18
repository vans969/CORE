<div class="title" style="margin: 35px;">
    <?php
    // all the data process here
    use Config\Database;

    $this->dbsmart = Database::connect('database_smart');

    $url_akses = $invoice['url_akses'];
    $month = $invoice['bulan'];
    $just_month = date('m', strtotime($month));
    $just_year = date('Y', strtotime($month));
    $pt_name = 0;

    if ($url_akses == "plnHambapraing") {
        $pt_name = "PT. BUANA ENERGI SURYA PERSADA";
        $project_name = "IPP PLTS 1 MWp SUMBA TIMUR";
        $ba_title = "Berdasarkan hasil pencatatan angka Stand kWh Meter Utama di unit pembangkit IPP PLTS Sumba Timur kapasitas terpasang 1 MWp yang berlokasi di desa Hambapraing, kec. Kanatang, Kab. Sumba 
            Timur–NTT, maka dengan ini PIHAK PERTAMA dan PIHAK KEDUA sepakat menyatakan bahwa:";
        $lokasi = "Waingapu";
    } elseif ($url_akses == "plnWairbleler") {
        $pt_name = "PT. INDO SOLUSI UTAMA";
        $project_name = "IPP PLTS 1 MWp MAUMERE";
        $ba_title = "Berdasarkan hasil pencatatan angka Stand kWh Meter Utama di unit pembangkit IPP PLTS Maumere kapasitas terpasang 1 MWp yang berlokasi di Desa Wairbleler, Kec. Waigete, Kab. Sikka–NTT, maka 
            dengan ini PIHAK PERTAMA dan PIHAK KEDUA sepakat menyatakan bahwa :";
        $lokasi = "Maumere";
    } elseif ($url_akses == "plnWewaria") {
        $pt_name = "PT. INDO SOLUSI UTAMA";
        $project_name = "IPP PLTS 1 MWp ENDE";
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

    <div class="content7">
        <div class="satu" style="border: 1px solid gray; margin-top: 10px; height: 20px;">
            <!-- Judul -->
            <table border="0" width="100%">
                <tr>
                    <td style="font-size: 16px; text-align: center; font-weight: bold;">
                        <span style="font-size: 16px;">
                            Target & Realisasi Produksi Energi <br> <?= $project_name ?> Periode <?= bulan($just_month) ?> <?= $just_year ?>
                        </span>
                    </td>
                </tr>
            </table>

            <!-- Isi: Gambar + Keterangan -->
            <table border="0" width="100%">
                <tr>
                    <td style="width: 70%;">

                        <img src="data:image/png;base64,<?= $invoice['grafik1'] ?>" alt="im1" style="height:auto;">
                    </td>
                    <td style="width: 10%;">
                        <table style="text-align: left;" border="0">
                            <tr>
                                <td>
                                    <span style="background-color: yellow; color:yellow; font-size:12px">aa</span>
                                </td>
                                <td>
                                    <span style="font-size:12px">REALISASI</span>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <span style="background-color: #2B3499; color:#2B3499; font-size:12px">aa</span>
                                </td>
                                <td>
                                    <span style="font-size:12px">Target</span>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <span style="background-color: #FE0000; color:#FE0000; font-size:12px">aa</span>
                                </td>
                                <td>
                                    <span style="font-size:12px">80%</span>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <span style="background-color: green; color:green; font-size:12px">aa</span>
                                </td>
                                <td>
                                    <span style="font-size:12px">110%</span>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>

        </div>

        <div class="dua" style="border: 1px solid gray; margin-top: 10px; height: 20px;">

            <!-- Isi: Gambar + Keterangan -->
            <table border="0" width="100%">

                <tr>
                    <td style="font-size: 12px; text-align: center; font-weight: 400;">
                        <span style="font-size: 12px;">
                            Target & Realisasi Produksi Energi <br> <?= $project_name ?> Periode <?= bulan($just_month) ?> <?= $just_year ?>
                        </span>
                    </td>
                    <td></td>
                </tr>
                <tr>
                    <td style="width: 60%;">
                        <img src="data:image/png;base64,<?= $invoice['grafik2'] ?>" alt="im1" style="height:200px;">
                    </td>
                    <td style="width: 40%; text-align: left;">
                        <table border="1" style="width: 100%; margin-top:10px;border-collapse: collapse;">
                            <tr>
                                <td style="width: 35%;padding:8px"><?= ucfirst($pt_name) ?></td>
                                <td style="width: 25%;padding:8px"></td>
                            </tr>
                            <tr>
                                <td style="width: 35%;padding:8px"><?= strtoupper($ba_pembacaan_meter_pengawas['pt'] ?? '') ?>
                                </td>
                                <td style="width: 25%;padding:8px"></td>
                            </tr>
                        </table>

                    </td>
                </tr>
            </table>

        </div>

    </div>

</div>
