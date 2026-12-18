-- Pilih database SMART di phpMyAdmin. Semua perintah di file ini hanya SELECT.
-- Verifikasi ID master sebelum memakai daftar di bawah.
SELECT id_project, url_akses, initial, nama_project, pv_capacity, modul_area, total_inverter, solar_module
FROM tb_project WHERE url_akses IN ('3huKI9', '3huKI8');

SELECT id_cluster, id_project, kode_project, nama_cluster, modul_area, efesiensi_modul, pv_capacity
FROM tb_cluster_monitoring WHERE id_cluster IN (14, 15);

SELECT kode_project, id_cluster, device_type, device_name, sn
FROM tb_devices WHERE kode_project IN ('3huKI9', '3huKI8') ORDER BY id_cluster, device_type, device_name;

SELECT kode_project, id_cluster, DATE_FORMAT(created,'%Y-%m') AS bulan,
       COUNT(*) AS jumlah, ROUND(SUM(energy_production), 2) AS kwh
FROM tb_summary_energy WHERE kode_project IN ('3huKI9', '3huKI8')
GROUP BY kode_project, id_cluster, DATE_FORMAT(created,'%Y-%m')
ORDER BY bulan, id_cluster;

-- Hasil SELECT terakhir berisi perintah cek. Salin kolom cek_sql lalu jalankan
-- per database sesuai hak akses. Periksa nilai 31 sesuai id_project B2 di server.
-- Data sensor dengan kode B2 tetap dipertahankan.
SELECT c.table_schema, c.table_name, c.column_name,
       CONCAT('SELECT ''', c.table_schema, '.', c.table_name, '.', c.column_name,
              ''' AS sumber, EXISTS(SELECT 1 FROM `', c.table_schema, '`.`', c.table_name,
              '` WHERE `', c.column_name, '` = ',
              CASE WHEN c.column_name = 'id_project' AND c.data_type IN ('int','bigint','smallint','mediumint','tinyint')
                   THEN '31' ELSE '''3huKI8''' END, ') AS ada_b2;') AS cek_sql
FROM information_schema.columns c
JOIN information_schema.tables t USING (table_schema, table_name)
WHERE c.table_schema REGEXP '^u126464583_'
  AND t.table_type = 'BASE TABLE'
  AND c.column_name IN ('kode_project','url_akses','id_project')
ORDER BY c.table_schema, c.table_name, c.column_name;
