<?php

use Config\Database;

if (!function_exists('bulan')) {
    function bulan($bln)
    {
        switch ($bln) {
            case 1:
                return "Januari";
                break;
            case 2:
                return "Februari";
                break;
            case 3:
                return "Maret";
                break;
            case 4:
                return "April";
                break;
            case 5:
                return "Mei";
                break;
            case 6:
                return "Juni";
                break;
            case 7:
                return "Juli";
                break;
            case 8:
                return "Agustus";
                break;
            case 9:
                return "September";
                break;
            case 10:
                return "Oktober";
                break;
            case 11:
                return "November";
                break;
            case 12:
                return "Desember";
                break;
        }
    }
}

if (!function_exists('bulan_sort')) {
    function bulan_sort($bln)
    {
        switch ($bln) {
            case 1:
                return "Jan";
                break;
            case 2:
                return "Feb";
                break;
            case 3:
                return "Mar";
                break;
            case 4:
                return "Apr";
                break;
            case 5:
                return "May";
                break;
            case 6:
                return "Jun";
                break;
            case 7:
                return "Jul";
                break;
            case 8:
                return "Ags";
                break;
            case 9:
                return "Sep";
                break;
            case 10:
                return "Okt";
                break;
            case 11:
                return "Nov";
                break;
            case 12:
                return "Des";
                break;
        }
    }
}
if (!function_exists('longdate_indo')) {
    function longdate_indo($tanggal)
    {
        date_default_timezone_set('Asia/Jakarta');
        $ubah = gmdate($tanggal, time() + 60 * 60 * 8);
        $pecah = explode("-", $ubah);
        $tgl = $pecah[2];
        $bln = $pecah[1];
        $thn = $pecah[0];
        $bulan = bulan($pecah[1]);

        $nama =  date("l", mktime(0, 0, 0, $bln, $tgl, $thn));
        $nama_hari = "";
        if ($nama == "Sunday") {
            $nama_hari = "Minggu";
        } elseif ($nama == "Monday") {
            $nama_hari = "Senin";
        } elseif ($nama == "Tuesday") {
            $nama_hari = "Selasa";
        } elseif ($nama == "Wednesday") {
            $nama_hari = "Rabu";
        } elseif ($nama == "Thursday") {
            $nama_hari = "Kamis";
        } elseif ($nama == "Friday") {
            $nama_hari = "Jumat";
        } elseif ($nama == "Saturday") {
            $nama_hari = "Sabtu";
        }
        return $nama_hari . ', ' . $tgl . ' ' . $bulan . ' ' . $thn;
    }

    if (!function_exists('bulan_indo')) {
        function bulan_indo($tanggal)
        {
            if (!$tanggal || $tanggal == 'N/A') {
                return 'N/A';
            }

            $ubah = date('Y-m-d', strtotime($tanggal));
            $pecah = explode("-", $ubah);

            $tgl   = $pecah[2];
            $bulan = bulan_sort($pecah[1]);
            $thn   = $pecah[0];

            return $tgl . '-' . $bulan . '-' . $thn;
        }
    }

    if (!function_exists('bulan_indo2')) {
        function bulan_indo2($tanggal)
        {
            date_default_timezone_set('Asia/Jakarta');
            $ubah = gmdate($tanggal, time() + 60 * 60 * 8);
            $pecah = explode("-", $ubah);
            $tgl = $pecah[2];
            $thn = $pecah[0];
            $bulan = bulan_sort($pecah[1]);
            return $tgl . ' ' . $bulan;
        }
    }

    if (!function_exists('bulan_indo_miring')) {
        function bulan_indo_miring($tanggal)
        {
            date_default_timezone_set('Asia/Jakarta');
            $ubah = gmdate($tanggal, time() + 60 * 60 * 8);
            $pecah = explode("-", $ubah);
            $tgl = $pecah[2];
            $thn = $pecah[0];
            $bulan = $pecah[1];
            return $tgl . '/' . $bulan . '/' . $thn;
        }
    }
    if (!function_exists('bulan_tunggal')) {
        function bulan_tunggal($tanggal)
        {
            date_default_timezone_set('Asia/Jakarta');
            $ubah = gmdate($tanggal, time() + 60 * 60 * 8);
            $pecah = explode("-", $ubah);
            $bulan = $pecah[1];
            return bulan($bulan);
        }
    }
    if (!function_exists('bulan_indo_strip')) {
        function bulan_indo_strip($tanggal)
        {
            date_default_timezone_set('Asia/Jakarta');
            $ubah = gmdate($tanggal, time() + 60 * 60 * 8);
            $pecah = explode("-", $ubah);
            $tgl = $pecah[2];
            $thn = $pecah[0];
            $bulan = $pecah[1];
            return $tgl . '-' . bulan_sort($bulan) . '-' . $thn;
        }
    }


    if (!function_exists('hari')) {
        function hari($tanggal)
        {
            $hari   = date('l', microtime($tanggal));
            $hari_indonesia = array(
                'Monday'  => 'Senin',
                'Tuesday'  => 'Selasa',
                'Wednesday' => 'Rabu',
                'Thursday' => 'Kamis',
                'Friday' => 'Jumat',
                'Saturday' => 'Sabtu',
                'Sunday' => 'Minggu'
            );
            return $hari_indonesia[$hari];
        }
    }
    function durationText($created_at, $complete_at)
    {
        if ($complete_at === null) {
            return "-";
        }

        $start = new DateTime($created_at);
        $end   = new DateTime($complete_at);
        $diff  = $start->diff($end);

        $parts = [];

        if ($diff->d > 0) $parts[] = $diff->d . " days";
        if ($diff->h > 0) $parts[] = $diff->h . " hours";

        return implode(", ", $parts);
    }
}

function formatAngkaLeasing($inputAngka)
{
    // Menghapus semua karakter selain angka, titik, dan koma
    $cleanedInput = preg_replace('/[^0-9.,]/', '', $inputAngka);

    // Ganti koma menjadi titik untuk memudahkan pemrosesan
    $cleanedInput = str_replace(',', '.', $cleanedInput);

    // Pisahkan integer dan desimal
    $parts = explode('.', $cleanedInput);

    // Angka ribuan
    $integerPart = isset($parts[0]) && $parts[0] !== '' ? (int)$parts[0] : 0;
    $ribuan = number_format($integerPart, 0, ',', '.');

    // Angka desimal (maksimal 3 digit)
    $decimalPart = isset($parts[1]) ? substr(str_pad($parts[1], 2, '0'), 0, 2) : '00';

    // Gabungkan hasil akhir
    return $ribuan . ',' . $decimalPart;
}

function formatAngkaLeasingKoma($inputAngka)
{
    // Hapus semua karakter selain angka, titik, dan koma
    $cleanedInput = preg_replace('/[^0-9.,]/', '', $inputAngka);

    // Ganti titik menjadi koma agar seragam
    $cleanedInput = str_replace('.', ',', $cleanedInput);

    // Pisahkan integer dan desimal
    $parts = explode(',', $cleanedInput);

    // Integer (ribuan pakai koma)
    $integerPart = isset($parts[0]) && $parts[0] !== '' ? (int)$parts[0] : 0;
    $ribuan = number_format($integerPart, 0, '.', ',');

    // Desimal (pakai titik)
    $decimalPart = isset($parts[1]) ? substr(str_pad($parts[1], 2, '0'), 0, 2) : '00';

    // Gabungkan hasil akhir
    return $ribuan . '.' . $decimalPart;
}

function getEnergy($cuaca)
{
    $rataSolar = [];
    $totalSolar = [];

    foreach ($cuaca as $item) {
        $tgl = $item['tgl'];
        $jam = $item['jam'];

        // === PENTING: SAMA PERSIS CI3 ===
        $solar = round($item['solar'], 0);

        if (!isset($rataSolar[$tgl][$jam])) {
            $rataSolar[$tgl][$jam] = [
                'total' => $solar,
                'count' => 1
            ];
        } else {
            $rataSolar[$tgl][$jam]['total'] += $solar;
            $rataSolar[$tgl][$jam]['count']++;
        }

        if (!isset($totalSolar[$tgl])) {
            $totalSolar[$tgl] = $solar;
        } else {
            $totalSolar[$tgl] += $solar;
        }
    }

    return $totalSolar;
}


function energyOffset($date, $kode_project, $id_cluster)
{
    $db = Database::connect('database_smart');

    $builder = $db->table('tb_energy_offset')
        ->where([
            'kode_project' => $kode_project,
            'id_cluster'   => $id_cluster,
            'date'         => $date,
        ]);

    $getOffset = $builder->get()->getRowArray();

    // Jika data offset tidak ada
    if (!$getOffset) {
        return false;
    }

    /* ================= OLD METER ================= */
    $kwh_exp_start_old = $getOffset['kwh_exp_start_old'] / 1000;
    $kwh_exp_end_old   = $getOffset['kwh_exp_end_old'] / 1000;
    $kwh_imp_start_old = $getOffset['kwh_imp_start_old'] / 1000;
    $kwh_imp_end_old   = $getOffset['kwh_imp_end_old'] / 1000;

    $export_old = $kwh_exp_end_old - $kwh_exp_start_old;
    $import_old = $kwh_imp_end_old - $kwh_imp_start_old;
    $real_old   = $export_old - $import_old;

    /* ================= NEW METER ================= */
    $kwh_exp_start_new = $getOffset['kwh_exp_start_new'] / 1000;
    $kwh_exp_end_new   = $getOffset['kwh_exp_end_new'] / 1000;
    $kwh_imp_start_new = $getOffset['kwh_imp_start_new'] / 1000;
    $kwh_imp_end_new   = $getOffset['kwh_imp_end_new'] / 1000;

    $export_new = $kwh_exp_end_new - $kwh_exp_start_new;
    $import_new = $kwh_imp_end_new - $kwh_imp_start_new;
    $real_new   = $export_new - $import_new;

    /* ================= TOTAL ================= */
    return [
        'real'   => $real_old + $real_new,
        'export' => $export_old + $export_new,
    ];
}

if (!function_exists('jumlah_hari')) {
    function jumlah_hari($tanggal)
    {
        $kalender = CAL_GREGORIAN;
        $data = explode('-', $tanggal);
        $year = $data[0];
        $month = $data[1];
        return cal_days_in_month($kalender, $month, $year);
    }
}

function konversiTanggalLengkap($tanggal)
{
    // Mapping angka ke kata
    $angkaKata = [
        0 => 'Nol',
        1 => 'Satu',
        2 => 'Dua',
        3 => 'Tiga',
        4 => 'Empat',
        5 => 'Lima',
        6 => 'Enam',
        7 => 'Tujuh',
        8 => 'Delapan',
        9 => 'Sembilan',
        10 => 'Sepuluh',
        11 => 'Sebelas',
        12 => 'Dua Belas',
        13 => 'Tiga Belas',
        14 => 'Empat Belas',
        15 => 'Lima Belas',
        16 => 'Enam Belas',
        17 => 'Tujuh Belas',
        18 => 'Delapan Belas',
        19 => 'Sembilan Belas'
    ];

    $puluhanKata = [
        2 => 'Dua Puluh',
        3 => 'Tiga Puluh',
        4 => 'Empat Puluh',
        5 => 'Lima Puluh',
        6 => 'Enam Puluh',
        7 => 'Tujuh Puluh',
        8 => 'Delapan Puluh',
        9 => 'Sembilan Puluh'
    ];

    $bulanKata = [
        '01' => 'Januari',
        '02' => 'Februari',
        '03' => 'Maret',
        '04' => 'April',
        '05' => 'Mei',
        '06' => 'Juni',
        '07' => 'Juli',
        '08' => 'Agustus',
        '09' => 'September',
        '10' => 'Oktober',
        '11' => 'November',
        '12' => 'Desember'
    ];

    // Ambil hari, bulan, tahun
    list($hari, $bulan, $tahun) = explode('-', $tanggal);

    // Ambil nama hari
    $datetime = DateTime::createFromFormat('d-m-Y', $tanggal);
    $namaHari = $datetime->format('l');

    // Ubah nama hari ke Indonesia
    $hariIndonesia = [
        'Sunday' => 'Minggu',
        'Monday' => 'Senin',
        'Tuesday' => 'Selasa',
        'Wednesday' => 'Rabu',
        'Thursday' => 'Kamis',
        'Friday' => 'Jumat',
        'Saturday' => 'Sabtu'
    ];
    $namaHari = $hariIndonesia[$namaHari];

    // Konversi hari (tanggal)
    $hariHuruf = angkaToKata((int)$hari, $angkaKata, $puluhanKata);

    // Konversi bulan
    $bulanHuruf = $bulanKata[$bulan] ?? '';

    // Konversi tahun
    $tahunHuruf = tahunToKata($tahun, $angkaKata, $puluhanKata);

    return "{$namaHari}, tanggal {$hariHuruf}, bulan {$bulanHuruf}, tahun {$tahunHuruf}";
}

function angkaToKata($angka, $angkaKata, $puluhanKata)
{
    if ($angka < 20) {
        return $angkaKata[$angka];
    } elseif ($angka < 100) {
        $puluhan = floor($angka / 10);
        $satuan = $angka % 10;
        return $puluhanKata[$puluhan] . ($satuan ? ' ' . $angkaKata[$satuan] : '');
    }
    return '';
}

function tahunToKata($tahun, $angkaKata, $puluhanKata)
{
    $tahun = (int)$tahun;
    if ($tahun >= 2000 && $tahun < 3000) {
        $sisa = $tahun - 2000;
        $kata = 'Dua Ribu';
        if ($sisa > 0) {
            if ($sisa < 100) {
                $kata .= ' ' . angkaToKata($sisa, $angkaKata, $puluhanKata);
            } else {
                $ratusan = floor($sisa / 100);
                $sisaRatusan = $sisa % 100;
                $kata .= ' ' . $angkaKata[$ratusan] . ' Ratus';
                if ($sisaRatusan > 0) {
                    $kata .= ' ' . angkaToKata($sisaRatusan, $angkaKata, $puluhanKata);
                }
            }
        }
        return $kata;
    }
    return '';
}

if (!function_exists('periode_uiw')) {
    function periode_uiw($month)
    {
        $pecah = explode("-", $month);
        $thn = $pecah[0];
        $bulan = bulan_sort($pecah[1]);
        $lastTwoDigits = substr($thn, -2);
        return $bulan . '-' . $lastTwoDigits;
    }
}
if (!function_exists('hariLiburNasional')) {
    function hariLiburNasional($tanggal)
    {
        $year  = date('Y', strtotime($tanggal));
        $month = date('m', strtotime($tanggal));

        $apiKey = '82e86417a1c09d9a';
        $url = "https://kalenderindonesia.com/api/{$apiKey}/libur/masehi/{$year}/{$month}";

        $context = stream_context_create([
            'http' => [
                'timeout' => 10
            ],
            'ssl' => [
                'verify_peer'      => false,
                'verify_peer_name' => false,
            ]
        ]);

        $response = @file_get_contents($url, false, $context);
        if ($response === false) {
            return false;
        }

        $data = json_decode($response, true);
        if (!isset($data['data']['holidays'])) {
            return false;
        }

        foreach ($data['data']['holidays'] as $h) {
            if (!empty($h['masehi']) && $h['masehi'] === $tanggal) {
                return true;
            }
        }

        return false;
    }
}


function formatAngka($inputAngka)
{
    // Menghapus semua karakter selain angka, titik, dan koma
    $cleanedInput = preg_replace('/[^0-9.,]/', '', $inputAngka);

    // Ganti koma menjadi titik untuk memudahkan pemrosesan
    $cleanedInput = str_replace(',', '.', $cleanedInput);

    // Pisahkan integer dan desimal
    $parts = explode('.', $cleanedInput);

    // Angka ribuan
    $integerPart = isset($parts[0]) && $parts[0] !== '' ? (int)$parts[0] : 0;
    $ribuan = number_format($integerPart, 0, ',', '.');

    // Angka desimal (maksimal 3 digit)
    $decimalPart = isset($parts[1]) ? substr(str_pad($parts[1], 3, '0'), 0, 3) : '000';

    // Gabungkan hasil akhir
    return $ribuan . ',' . $decimalPart;
}

function formatAngka2Desimal($inputAngka)
{
    // Menghapus semua karakter selain angka, titik, dan koma
    $cleanedInput = preg_replace('/[^0-9.,]/', '', $inputAngka);

    // Ganti koma menjadi titik untuk memudahkan casting ke float
    $cleanedInput = str_replace(',', '.', $cleanedInput);

    // Ubah ke float
    $floatValue = floatval($cleanedInput);

    // Format angka dengan 2 angka di belakang koma dan pemisah ribuan
    return number_format($floatValue, 2, ',', '.');
}
function isDeviceOnlineByLastUpdate($lastTime, $timezone, $maxMinutes = 15)
{
    if (empty($lastTime)) {
        return false;
    }

    $nowSite = new DateTime('now', new DateTimeZone($timezone));

    // lastTime dari database dianggap sebagai waktu lokal site
    $lastSite = DateTime::createFromFormat(
        'Y-m-d H:i:s',
        $lastTime,
        new DateTimeZone($timezone)
    );

    if (!$lastSite) {
        return false;
    }

    $diffMinutes = ($nowSite->getTimestamp() - $lastSite->getTimestamp()) / 60;

    return $diffMinutes >= 0 && $diffMinutes <= $maxMinutes;
}
