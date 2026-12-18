-- Run on u126464583_smart. Updates the existing VLX-B1 Fiscal 1 rows.
START TRANSACTION;

UPDATE tbl_energy_target
SET
    pln_target = ROUND(CAST(139491.4167 AS DECIMAL(24,12)) / DAY(LAST_DAY(tahun)), 10),
    company_target = ROUND(CAST(146465.9875 AS DECIMAL(24,12)) / DAY(LAST_DAY(tahun)), 10)
WHERE id_project = '3huKI9'
  AND id_cluster IS NULL
  AND tahun >= '2026-11-01'
  AND tahun < '2027-11-01';

SELECT
    COUNT(*) AS jumlah_baris,
    ROUND(SUM(CAST(pln_target AS DECIMAL(24,10))), 2) AS min_energy_target,
    ROUND(SUM(CAST(company_target AS DECIMAL(24,10))), 2) AS energy_target
FROM tbl_energy_target
WHERE id_project = '3huKI9'
  AND id_cluster IS NULL
  AND tahun >= '2026-11-01'
  AND tahun < '2027-11-01';

COMMIT;
