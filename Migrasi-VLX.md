# Migrasi Volex ke satu project

## Urutan kerja

1. Backup database dan file server. Hentikan sementara pengiriman data dan proses pembentukan summary selama migrasi. Jalankan [Audit-VLX.sql](Audit-VLX.sql) di database smart. Salin dan jalankan hasil kolom `cek_sql` untuk mencari referensi lama. Cek nama schema, akses lintas database, serta ID master di server. Nilai di bawah mengacu ke struktur lokal.
2. Simpan total kWh per bulan per cluster dan daftar SN sebelum migrasi. Periksa data yang sudah ada di kode tujuan, termasuk potensi periode, tanggal atau SN yang sama. Rekonsiliasi duplikat dan referensi pengguna sebelum mengubah data.
3. Pindahkan referensi sesuai tabel di bawah, lalu siapkan master tunggal. Bandingkan jumlah baris dan kWh per cluster sebelum dan sesudah. Pastikan cluster 15 tidak pernah diubah ke 14.
4. Nonaktifkan lalu hapus master 31 hanya setelah referensi diverifikasi, termasuk job dan integrasi di luar aplikasi ini. Jika ada foreign key sensor ke master lama, selesaikan relasinya dulu.
5. Deploy file dalam daftar sebagai satu versi. Atur pengirim dan job summary untuk menulis 3huKI9 dengan id_cluster 14 atau 15. Pengirim cuaca tetap memakai dua kode. Uji All, B1, B2, laporan dan akses pengguna sebelum membuka kembali layanan.

## Referensi yang dipindahkan jika ada baris B2

| Schema | Tabel | Perubahan |
|---|---|---|
| u126464583_smart | tb_cluster_monitoring | Untuk id_cluster 15, id_project 31 ke 30 dan kode_project 3huKI8 ke 3huKI9. Cek modul_area, efesiensi_modul dan pv_capacity masing-masing cluster. |
| smart | tb_devices | kode_project ke 3huKI9, termasuk master perangkat sensor. Pertahankan id_device, id_cluster dan SN. Isi device_name misalnya Inverter 1 - B1, Inverter 1 - B2. Pertahankan nomor lokal 1-4 dan 1-3 sesuai peta string. |
| smart | tb_summary_energy, tb_summary_export, tb_energy_offset, tb_energy_offset_monthly, tbl_monitoring_kwh, tb_load | kode_project ke 3huKI9. Pastikan summary tetap satu per cluster per tanggal sesuai sumber. |
| smart | tb_trip, tb_detail_trip, tb_trip_off, tb_report_core, tb_last_production, tb_perfomance_days | url_akses ke 3huKI9. Pertahankan cluster bila tersedia. |
| smart | tb_energy_monthly, tb_invoice, tb_master_ba_approval | id_project ke 30 dan url_akses ke 3huKI9. Cek potensi duplikat per periode. |
| smart | tb_akses, tb_akses_onm, tb_asset_status, tb_finding_report, tb_user, tb_work_order | Periksa id_project 31. Jika kosong lewati. Verifikasi hak akses ke gabungan sebelum mengalihkan pengguna. |
| u126464583_energymeter | tbl_monitoring_kwh | kode_project ke 3huKI9 |
| u126464583_inverter_v3 | tb_inverter_data, tb_inverter_data_2 | kode_project ke 3huKI9 |
| u126464583_alarm | tb_alarm_system | kode_project ke 3huKI9 |
| u126464583_string3 | tb_pv_string | kode_project ke 3huKI9. Cek kecocokan id_cluster dan SN dengan tb_devices. |
| u126464583_load | tb_power_meter_data | kode_project ke 3huKI9 |
| u126464583_load | tb_load_customer, tb_pv_power | url_akses ke 3huKI9 |

## Master dan pengecualian

- Di tb_project pertahankan 30, 3huKI9. Isi initial VLX dan nama PLTS Atap PT Volex Indonesia. Simpan informasi gabungan untuk General Information. Verifikasi kapasitas 1.285,26 kWp, 2.073 modul, 7 inverter, kapasitas AC, luas total dan deskripsi dengan data final server. Kolom angka harus mengikuti format penyimpanan database.
- Pertahankan tbl_detail_cuaca dan tbl_detail_cuaca_raw dengan dua URL sensor. BMKG menggunakan master B1. Verifikasi bahwa pengirim sensor tetap dapat menentukan kode B2 setelah master dihapus.
- Pertahankan target B1 saja di tbl_energy_target.id_project (berisi teks 3huKI9), tb_pr_reference.kode_project dan satu konfigurasi tb_module_efficiency_project per periode. Hindari duplikasi dan penjumlahan target. Fiscal pertama November 2026 sampai Oktober 2027.
- Periksa juga tabel lain yang ditandai ada_b2 oleh audit. Audit memeriksa kolom id_project, kode_project dan url_akses yang terlihat oleh akun MySQL. Tinjau manual referensi berbentuk JSON, daftar ID, atau kolom lain.
- Uji energi All = B1 + B2, target tetap satu, PR rata-rata saat kedua nilai tersedia, data meter sesuai building, dan cuaca masing-masing sensor. Jika perlu rollback, pulihkan file, data dan konfigurasi pengirim secara bersamaan.

## File deploy dari root core-server

- `core-system-v1/app/Controllers/Home.php`
- `core-system-v1/app/Controllers/Site/Analysis.php`
- `core-system-v1/app/Controllers/Site/Generalinformation.php`
- `core-system-v1/app/Controllers/Site/Overview.php`
- `core-system-v1/app/Controllers/Site/Report.php`
- `core-system-v1/app/Controllers/Site/Weather.php`
- `core-system-v1/app/Helpers/volex_helper.php`
- `core-system-v1/app/Models/EnergyModel.php`
- `core-system-v1/app/Models/ProjectModel.php`
- `core-system-v1/app/Views/layout/navbar.php`
- `core-system-v1/app/Views/layout/sidebar.php`
- `core-system-v1/app/Views/site/report/v_report.php`
- `core-system-v1/app/Views/site/system_analysis/asset_tracking/detail_energy_meter/script_asset_condition.php`
- `core-system-v1/app/Views/site/system_analysis/asset_tracking/string/v_string_volex.php`
- `core-system-v1/app/Views/site/system_analysis/v_alarm_logging_tht.php`
- `core-system-v1/app/Views/site/system_analysis/v_asset_tracking.php`
