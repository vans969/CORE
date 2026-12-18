<?php

function coreUserPlants($idUser): ?array
{
    $access = [
        178 => ['plnHambapraing', 'plnWairbleler', 'plnWewaria', '3huKI9'],
        179 => ['plnHambapraing', '3huKI9'],
        180 => ['3huKI9'],
    ];
    return $access[(int) $idUser] ?? null;
}

function coreUserLandingUrl($idUser): string
{
    $plants = coreUserPlants($idUser);
    if ($plants === null) {
        return base_url('Dashboard');
    }

    $project = \Config\Database::connect('database_smart')->table('tb_project')
        ->select('url_akses')
        ->where('is_sesna', 1)
        ->whereIn('url_akses', $plants)
        ->orderBy('cod', 'ASC')
        ->orderBy('id_project', 'ASC')
        ->get()->getRowArray();

    if (!$project) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('No assigned plant available.');
    }

    return base_url('site/overview/index/' . $project['url_akses']);
}
