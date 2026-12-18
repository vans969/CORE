<?php

namespace App\Controllers\Site;

use Config\Database;
use App\Models\ProjectModel;
use App\Controllers\BaseController;



class Weather extends BaseController
{
    protected $db;
    protected $dbsmart;
    protected $ProjectModel;


    public function __construct()
    {
        $this->db = Database::connect();
        $this->dbsmart = Database::connect('database_smart');
        $this->ProjectModel = new ProjectModel();
    }

    public function index($url_akses = null, $id_cluster = null)
    {
        $data['title'] = 'CORE';
        $data['no'] = 1;
        $data['side_title'] = $url_akses;
        $data['url_akses'] = $url_akses;
        $data['spantitle'] = 'BMKG Resource';

        if (!empty($url_akses)) {
            $this->fetchAndSaveForecast($url_akses);
        }

        $data['project'] = $this->dbsmart->table('tb_project a')
            ->select('a.*, b.pic, b.nama_customer, c.nama_site, c.mac_address')
            ->join('tb_customer b', 'a.id_customer=b.id_customer', 'LEFT')
            ->join('tbl_cuaca c', 'a.id_cuaca=c.id_cuaca', 'LEFT')
            ->where('a.url_akses', $url_akses)
            ->get()
            ->getRowArray();

        $data['subtitle'] = 'Weather';

        $data['project_selected'] = $this->dbsmart
            ->table('tb_project')
            ->where('url_akses', $url_akses)
            ->get()
            ->getRowArray();

        // Khusus Volex
        if ($url_akses === '3huKI9') {

            $id_cluster = $this->request->getGet('id_cluster')
                ?? $id_cluster;

            if ((string) $id_cluster === '14') {

                $data['sensor'] = $this->latestSensorReading('3huKI9');
            } elseif ((string) $id_cluster === '15') {

                $data['sensor'] = $this->latestSensorReading('3huKI8');
            } else {

                $id_cluster = 'all';
                $data['sensor'] = $this->volexSensorAverage();
            }

            $data['volex_sensor_url'] = site_url(
                'site/weather/volexEnviro/3huKI9'
            ) . '?id_cluster=' . $id_cluster;

        } else {

            // Logic project lainnya tetap
            $data['sensor'] = $this->latestSensorReading($url_akses);
        }

        $data['weather_forecast'] = $this->dbsmart->table('tbl_weather_forecast')
            ->select('local_datetime, weather_desc, temprature, image')
            ->where('url_akses', $url_akses)
            ->orderBy('local_datetime', 'ASC')
            ->get()
            ->getResultArray();

        $data['info'] = [
            'id_cluster_selected' => $id_cluster ?? 'all',
        ];

        return view('site/weather/v_weather', $data);
    }


    public function volexEnviro($url_akses = null)
    {
        if ($url_akses !== '3huKI9') {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $cluster = (string) $this->request->getGet('id_cluster');

        if ($cluster === '14') {

            $reading = $this->latestSensorReading('3huKI9');
        } elseif ($cluster === '15') {

            $reading = $this->latestSensorReading('3huKI8');
        } else {

            $reading = $this->volexSensorAverage();
        }

        return $this->response
            ->setHeader('Cache-Control', 'no-store')
            ->setJSON($reading);
    }


    private function latestSensorReading($url_akses): ?array
    {
        return $this->dbsmart->table('tbl_detail_cuaca')
            ->where('url_akses', $url_akses)
            ->where('date_new', date('Y-m-d'))
            ->orderBy('date', 'DESC')
            ->limit(1)
            ->get()
            ->getRowArray();
    }

    private function volexSensorAverage(): ?array
    {
        $readings = array_filter([
            $this->latestSensorReading('3huKI9'),
            $this->latestSensorReading('3huKI8'),
        ]);

        return $this->averageSensorReadings($readings);
    }

    private function averageSensorReadings(array $readings): ?array
    {
        if (empty($readings)) {
            return null;
        }

        $summary = [
            'url_akses' => '3huKI9',
            'date'      => max(array_column($readings, 'date')),
            'date_new'  => date('Y-m-d'),
        ];

        $fields = [
            'solarradiation',
            'windspeedmph',
            'tempf',
            'body_temperature'
        ];

        foreach ($fields as $field) {

            $values = [];

            foreach ($readings as $reading) {

                $value = $reading[$field] ?? null;

                if (!is_numeric($value)) {
                    continue;
                }

                $number = (float) $value;

                if ($field === 'tempf' && $number > 45) {
                    $number = ($number - 32) * 5 / 9;
                }

                $values[] = $number;
            }

            $summary[$field] = !empty($values)
                ? round(array_sum($values) / count($values), 2)
                : null;
        }

        // Kompatibilitas dengan response Volex sebelumnya
        $summary['temperature_celsius'] = $summary['tempf'];

        return $summary;
    }

    public function fetchAndSaveForecast($url_akses)
    {
        $project = $this->dbsmart->table('tb_project')
            ->where('url_akses', $url_akses)
            ->get()
            ->getRowArray();

        if (!$project || empty($project['url_forcasting'])) {
            return false;
        }

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => $project['url_forcasting'],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                "Accept: application/json"
            ]
        ]);

        $response = curl_exec($curl);
        curl_close($curl);

        if (!$response) {
            return false;
        }

        $dataArray = json_decode($response, true);
        $cuaca = $dataArray['data'][0]['cuaca'] ?? [];

        $insert = [];

        foreach ($cuaca as $c) {
            foreach ($c as $cc) {
                $insert[] = [
                    'url_akses'      => $url_akses,
                    'local_datetime' => date('Y-m-d H:i:s', strtotime($cc['local_datetime'])),
                    'weather_desc'   => $cc['weather_desc_en'],
                    'temprature'    => $cc['t'],
                    'image'    => $cc['image'],
                    'created_at'          => date('Y-m-d H:i:s')
                ];
            }
        }

        if (!empty($insert)) {
            // optional: hapus data lama dulu tbl_weather_forecast
            $this->dbsmart->table('tbl_weather_forecast')
                ->where('url_akses', $url_akses)
                ->delete();

            $this->dbsmart->table('tbl_weather_forecast')
                ->insertBatch($insert);
        }

        return true;
    }
}
