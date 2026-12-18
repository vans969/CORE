<?php

if (!function_exists('rupiah')) {
    function rupiah($angka)
    {
        return 'Rp. ' . number_format((float)$angka, 2, ',', '.');
    }
}

if (!function_exists('kurs')) {
    function kurs($kurs, $angka)
    {
        if ($kurs === 'IDR') {
            return 'Rp. ' . number_format((float)$angka, 2, ',', '.');
        } elseif ($kurs === 'SGD') {
            return 'SGD ' . number_format((float)$angka, 2, ',', '.');
        } else {
            return 'USD ' . number_format((float)$angka, 2, ',', '.');
        }
    }
}

if (!function_exists('rupiah2')) {
    function rupiah2($angka)
    {
        return number_format((float)$angka, 2, ',', '.'); // 111.005,00
    }
}

if (!function_exists('rupiah3')) {
    function rupiah3($angka)
    {
        return 'Rp. ' . number_format((float)$angka, 2, ',', '.');
    }
}

if (!function_exists('penyebut')) {
    function penyebut($nilai)
    {
        $nilai = abs((int)$nilai);

        $huruf = [
            "",
            "satu",
            "dua",
            "tiga",
            "empat",
            "lima",
            "enam",
            "tujuh",
            "delapan",
            "sembilan",
            "sepuluh",
            "sebelas"
        ];

        if ($nilai < 12) {
            return " " . $huruf[$nilai];
        } elseif ($nilai < 20) {
            return penyebut($nilai - 10) . " belas";
        } elseif ($nilai < 100) {
            return penyebut(intdiv($nilai, 10)) . " puluh" . penyebut($nilai % 10);
        } elseif ($nilai < 200) {
            return " seratus" . penyebut($nilai - 100);
        } elseif ($nilai < 1000) {
            return penyebut(intdiv($nilai, 100)) . " ratus" . penyebut($nilai % 100);
        } elseif ($nilai < 2000) {
            return " seribu" . penyebut($nilai - 1000);
        } elseif ($nilai < 1000000) {
            return penyebut(intdiv($nilai, 1000)) . " ribu" . penyebut($nilai % 1000);
        } elseif ($nilai < 1000000000) {
            return penyebut(intdiv($nilai, 1000000)) . " juta" . penyebut($nilai % 1000000);
        } elseif ($nilai < 1000000000000) {
            return penyebut(intdiv($nilai, 1000000000)) . " milyar" . penyebut($nilai % 1000000000);
        } elseif ($nilai < 1000000000000000) {
            return penyebut(intdiv($nilai, 1000000000000)) . " triliun" . penyebut($nilai % 1000000000000);
        }

        return "";
    }
}

if (!function_exists('terbilang')) {
    function terbilang($nilai)
    {
        if ($nilai < 0) {
            return "minus " . trim(penyebut($nilai));
        }

        return trim(penyebut($nilai));
    }
}
