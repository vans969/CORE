<?php

use Config\Database;

function approval($id_request, $type, $total)
{
    $db = Database::connect();

    // Nilai dasar approval (default)
    $data = [
        'id_request'              => $id_request,
        'approve_finance'         => 26,
        'approve_finance_checked' => null,
        'tgl_approve_finance'     => null,
        'tgl_approve_finance_checked' => null,
        'tgl_approve_ga'          => null,
        'tgl_approve_head'        => null,
        'tgl_approve_dirut'       => null,
        'tgl_approve_control'     => null,
        'approve_control'         => 127,
    ];

    if ($type == 'EA') {

        $data['approve_ga'] = 19;
        $data['approve_head'] = 3;

        if ($total > 5000000) {
            $data['approve_dirut'] = 28;
        } else {
            $data['approve_dirut'] = null;
        }
    } elseif ($type == 'O&M') {

        $data['approve_ga'] = null;
        $data['approve_head'] = 3;

        if ($total > 5000000) {
            $data['approve_dirut'] = 28;
        } else {
            $data['approve_dirut'] = null;
        }
    } else {
        // PROJECT
        $data['approve_ga'] = null;
        $data['approve_head'] = 3;

        if ($total > 100000000) {
            $data['approve_dirut'] = 28;
        } else {
            $data['approve_dirut'] = null;
        }
    }

    return $db->table('tb_approval')->insert($data);
}

function statusInvoice($status)
{
    switch ($status) {
        case 0:
            return 'Created';
        case 1:
            return 'Submitted';
        case 2:
            return 'On Review by AMM';
        case 3:
            return 'Approve by AMM';
        case 4:
            return 'On Review by Head Of IEPS';
        case 5:
            return 'Approve by Head Of IEPS';
        case 6:
            return 'Rejected';
        default:
            return 'Unknown Status';
    }
}

function statusColorInvoice($status)
{
    switch ($status) {
        case 0:
            return '#D61354';
        case 1:
            return '#2C65EB';
        case 2:
            return '#F69022';
        case 3:
            return '#00B050';
        case 4:
            return '#F69022';
        case 5:
            return '#00B050';
        case 6:
            return '#D61354';
        default:
            return 'Unknown Status';
    }
}

function status($status)
{
    switch ($status) {
        case 0:
            return 'Created';
        case 1:
            return 'Submitted';
        case 2:
            return 'Verification by AMM';
        case 3:
            return 'Internal Approval by HOD or Director';
        case 4:
            return 'Client Approval by Client';
        case 5:
            return 'Paid';
        case 6:
            return 'Rejected';
        case 7:
            return 'Payment Process';
        default:
            return 'Unknown Status';
    }
}

function statusInverter($status)
{
    if ($status == 295 || $status == 307) {
        return 'OK';
    } elseif ($status == 1467) {
        return 'Start';
    } elseif ($status == 381 || $status == 303) {
        return 'Stop';
    } elseif ($status == 2119) {
        return 'Derating';
    } elseif ($status == 1469) {
        return 'Shut down';
    } elseif ($status == 1392 || $status == 35) {
        return 'Fault';
    } elseif ($status == 1480) {
        return 'Waiting for utilities company';
    } elseif ($status == 1393) {
        return 'Waiting for PV voltage';
    } elseif ($status == 443) {
        return 'Constant voltage';
    } elseif ($status == 1855) {
        return 'Stand-alone operation';
    } elseif ($status == 0 || $status == NULL) {
        return 'Waiting for the grid';
    } elseif ($status == 1) {
        return 'self-inspection';
    } elseif ($status == 2) {
        return 'normal';
    } elseif ($status == 3) {
        return 'device failure';
    } elseif ($status == 4) {
        return 'firmware update';
    } elseif ($status == 455) {
        return 'Warning';
    } elseif ($status == 336) {
        return 'Contact manufacturer (PrioA)';
    } elseif ($status == 0) {
        return 'Standby: initializing';
    } elseif ($status == 1) {
        return 'Standby: insulation resistance detecting';
    } elseif ($status == 2) {
        return 'Standby: irradiation detecting';
    } elseif ($status == 3) {
        return 'Standby: grid detecting';
    } elseif ($status == 256) {
        return 'Start';
    } elseif ($status == 512) {
        return 'Grid-connected';
    } elseif ($status == 513) {
        return 'Grid-connected: power limited';
    } elseif ($status == 514) {
        return 'Grid-connected: self-derating';
    } elseif ($status == 768) {
        return 'Shutdown: on fault';
    } elseif ($status == 769) {
        return 'Shutdown: on command';
    } elseif ($status == 770) {
        return 'Shutdown: OVGR';
    } elseif ($status == 771) {
        return 'Shutdown: communication interrupted';
    } elseif ($status == 772) {
        return 'Shutdown: power limited';
    } elseif ($status == 773) {
        return 'Shutdown: manual startup required';
    } elseif ($status == 774) {
        return 'Shutdown: DC switch disconnected';
    } elseif ($status == 1025) {
        return 'Grid scheduling: cosψ-P curve';
    } elseif ($status == 1026) {
        return 'Grid scheduling: Q-U curve';
    } elseif ($status == 1280) {
        return 'Ready for terminal test';
    } elseif ($status == 1281) {
        return 'Terminal testing...';
    } elseif ($status == 1536) {
        return 'Inspection in progress';
    } elseif ($status == 1792) {
        return 'AFCI self-check';
    } elseif ($status == 2048) {
        return 'I-V scanning';
    } elseif ($status == 2304) {
        return 'DC input detection';
    } elseif ($status == 40960) {
        return 'Standby: no irradiation';
    } elseif ($status == 45056) {
        return 'Communication interrupted (written by SmartLogger)';
    } elseif ($status == 49152) {
        return 'Loading... (written by SmartLogger)';
    }
}
function statusColorInverter($status)
{

    if ($status == 295 || $status == 2 || $status == 307) {
        return '#0D9900';
    } elseif ($status == 1467) {
        return '#0D9900';
    } elseif ($status == 381 || $status == 3 || $status == 303 || $status == 35) {
        return '#E8171F';
    } elseif ($status == 2119 || $status == 0 || $status == 455 || $status == 336) {
        return '#F06800';
    } elseif ($status == 1469 || $status == 4 || $status == 1) {
        return '#d3d3d3';
    } elseif ($status == 1392) {
        return '#E8171F';
    } elseif ($status == 1480) {
        return '#d3d3d3';
    } elseif ($status == 1393) {
        return '#d3d3d3';
    } elseif ($status == 443) {
        return '#d3d3d3';
    } elseif ($status == 1855) {
        return 'Stand-alone operation';
    }
}
function statusInverterSungrow($status)
{

    if ($status == 0) {
        return 'Run';
    } elseif ($status == 1) {
        return 'Stop';
    } elseif ($status == 3) {
        return 'Key stop';
    } elseif ($status == 5) {
        return 'Emergency Stop';
    } elseif ($status == 4) {
        return 'Standby';
    } elseif ($status == 2) {
        return 'Initial standby';
    } elseif ($status == 6) {
        return 'Starting';
    } elseif ($status == 10) {
        return 'Alarm run';
    } elseif ($status == 11) {
        return 'Derating run';
    } elseif ($status == 12) {
        return 'Dispatch run';
    } elseif ($status == 9) {
        return 'Fault';
    } elseif ($status == 13) {
        return 'Communicate fault';
    } elseif ($status == 17) {
        return 'Total run bit (device is grid-connected running)';
    } elseif ($status == 18) {
        return 'Total fault bit (device is in fault stop state)';
    }elseif ($status == 33280) {
        return 'Dispatched Running';
    }
}

function statusAssetTracking($object)
{
    if ($object == 'Inverter') {
        return 'detail_inverter';
    } elseif ($object == 'Energy Meter') {
        return 'detail_energy_meter';
    } elseif ($object == 'Sensor') {
        return 'detail_sensor';
    } elseif ($object == 'Power Meter') {
        return 'detail_power_meter';
    } elseif ($object == 'Genset') {
        return 'detail_genset';
    } elseif ($object == 'Battery') {
        return 'detail_battery';
    } elseif ($object == 'Datalogger') {
        return 'detail_logger';
    }
}
function paramsSetup($param)
{
    if ($param == 'Daily') {
        return 'daily_energi';
    } elseif ($param == 'Cummulative') {
        return 'cummulative_energi';
    } elseif ($param == 'Active Power') {
        return 'active_power';
    } elseif ($param == 'Current') {
        return 'current';
    } elseif ($param == 'Voltage') {
        return 'voltage';
    } elseif ($param == 'Frequency') {
        return 'grid_frequency';
    } elseif ($param == 'Temperature') {
        return 'internal_temperature';
    } elseif ($param == 'Battery') {
        return 'battery_persen';
    } elseif ($param == 'TemperatureBattery') {
        return 'battery_temp';
    } elseif ($param == 'Irradiance') {
        return 'solarradiation';
    } elseif ($param == 'ModuleTemperature') {
        return 'module_temp';
    } elseif ($param == 'AmbientTemperature') {
        return 'tempf';
    } elseif ($param == 'Windspeed') {
        return 'windspeedmph';
    } elseif ($param == 'WindDirection') {
        return 'winddir';
    }
}

function inverterName($sn, $url_akses)
{
    if ($url_akses == 'plnHambapraing') {
        $projects = [

            'plnHambapraing' => [
                '1900754403' => 'Inverter 1',
                '1900750169' => 'Inverter 2',
                '1900753990' => 'Inverter 3',
                '1900754470' => 'Inverter 4',
                '1900754413' => 'Inverter 5',
                '1900754274' => 'Inverter 6',
                '1900754449' => 'Inverter 7',
                '1900754063' => 'Inverter 8',
                '1900752837' => 'Inverter 9',
                '1900754318' => 'Inverter 10',
                '1900750204' => 'Inverter 11',
                '1900754368' => 'Inverter 12',
                '1900753184' => 'Inverter 13',
                '1900754433' => 'Inverter 14',
                '1900750348' => 'Inverter 15',
                '1900750128' => 'Inverter 16',
                '1900750196' => 'Inverter 17',
                '1900754069' => 'Inverter 18',
                '1900754285' => 'Inverter 19',
                '1900752531' => 'Inverter 20',
                '1900750674' => 'Inverter 21',
                '1900750475' => 'Inverter 22',
                '1900754288' => 'Inverter 23',
                '1900754310' => 'Inverter 24',
                '1900753452' => 'Inverter 25',
                '1900754304' => 'Inverter 26',
                '1901335162' => 'Inverter 27',
                '1900750325' => 'Inverter 28',
                '1901334061' => 'Inverter 29',
                '1900753986' => 'Inverter 30',
                '1900754303' => 'Inverter 31',
                '1900754367' => 'Inverter 32',
                '1900754037' => 'Inverter 33',
                '1900754558' => 'Inverter 34',
                '1900754166' => 'Inverter 35',
                '1900754345' => 'Inverter 36',
                '1901325188' => 'Inverter 37',
                '1900754521' => 'Inverter 38',
                '1900754511' => 'Inverter 39',
                '1900752834' => 'Inverter 40',
                '1900754453' => 'Inverter 41',
                '1900754512' => 'Inverter 42',
                '1900754563' => 'Inverter 43',
                '1900750839' => 'Inverter 44',
            ],

        ];
    } elseif ($url_akses == 'RLbTfs') {
        $projects = [

            'RLbTfs' => [
                'A2140605677' => 'Inverter 1',
                'A2140605681' => 'Inverter 2',
                'A2140605669' => 'Inverter 3',
                'A2140204048' => 'Inverter 4'
            ],

        ];
    } elseif ($url_akses == 'EgAczJ') {
        $projects = [

            'EgAczJ' => [
                '1102200202421034' => 'Inverter 1',
                '1102200202321034' => 'Inverter 2',
                '1102200202921034' => 'Inverter 3',
                '1102200200721034' => 'Inverter 4',
                '1102200200221034' => 'Inverter 5',
                '1102200200221034' => 'Inverter 6',
                '1102200202021034' => 'Inverter 7',
                '1102200202821034' => 'Inverter 8',
                '1102200202721034' => 'Inverter 9'
            ],

        ];
    } elseif ($url_akses == 'b7ZRTA') {
        $projects = [

            'b7ZRTA' => [
                '6T24A9010088' => 'Inverter 1',
                '6T24A9010129' => 'Inverter 2',
                '6T2469053598' => 'Inverter 3'
            ],

        ];
    } elseif ($url_akses == 'plnWairbleler') {
        $projects = [

            'plnWairbleler' => [
                '1901374854' => 'Inverter 1',
                '1980531702' => 'Inverter 2',
                '1901231628' => 'Inverter 3',
                '1901233108' => 'Inverter 4',
                '1901232339' => 'Inverter 5',
                '1901232347' => 'Inverter 6',
                '1901233221' => 'Inverter 7',
                '1901232238' => 'Inverter 8',
                '1901232353' => 'Inverter 9',
                '1901233201' => 'Inverter 10',
                '1901232895' => 'Inverter 11',
                '1901232348' => 'Inverter 12',
                '1901231483' => 'Inverter 13',
                '1901231946' => 'Inverter 14',
                '1901231897' => 'Inverter 15',
                '1901231689' => 'Inverter 16',
                '1901231673' => 'Inverter 17',
                '1901232260' => 'Inverter 18',
                '1901230463' => 'Inverter 19',
                '1901231945' => 'Inverter 20',
                '1901231951' => 'Inverter 21',
                '1901232020' => 'Inverter 22',
                '1901233193' => 'Inverter 23',
                '1901230622' => 'Inverter 24',
                '1901231895' => 'Inverter 25',
                '1901231020' => 'Inverter 26',
                '1901230435' => 'Inverter 27',
                '1901230504' => 'Inverter 28',
                '1901230433' => 'Inverter 29',
                '1901230984' => 'Inverter 30',
                '1901230165' => 'Inverter 31',
                '1901230286' => 'Inverter 32',
                '1901231491' => 'Inverter 33',
                '1901230455' => 'Inverter 34',
                '1901231701' => 'Inverter 35',
                '1901231917' => 'Inverter 36',
                '1901231874' => 'Inverter 37',
                '1901231648' => 'Inverter 38',
                '1901231993' => 'Inverter 39',
                '1901231676' => 'Inverter 40',
                '1901230462' => 'Inverter 41',
                '1901231892' => 'Inverter 42',
                '1901230487' => 'Inverter 43',
                '1901232024' => 'Inverter 44',
            ],
        ];
    } elseif ($url_akses == 'plnWewaria') {
        $projects = [

            'plnWewaria' => [
                '1901209374' => 'Inverter 1',
                '1901232899' => 'Inverter 2',
                '1901231484' => 'Inverter 3',
                '1901232105' => 'Inverter 4',
                '1901230652' => 'Inverter 5',
                '1901230319' => 'Inverter 6',
                '1901233175' => 'Inverter 7',
                '1901232341' => 'Inverter 8',
                '1901233292' => 'Inverter 9',
                '1901230655' => 'Inverter 10',
                '1901233308' => 'Inverter 11',
                '1901231487' => 'Inverter 12',
                '1901230468' => 'Inverter 13',
                '1901231076' => 'Inverter 14',
                '1901231976' => 'Inverter 15',
                '1980530115' => 'Inverter 16',
                '1901232351' => 'Inverter 17',
                '1901231674' => 'Inverter 18',
                '1901230628' => 'Inverter 19',
                '1901230464' => 'Inverter 20',
                '1901232340' => 'Inverter 21',
                '1901232333' => 'Inverter 22',
                '1901232333' => 'Inverter 23',
                '1901232106' => 'Inverter 24',
                '1901233268' => 'Inverter 25',
                '1901232329' => 'Inverter 26',
                '1901231957' => 'Inverter 27',
                '1901232081' => 'Inverter 28',
                '1901232323' => 'Inverter 29',
                '1901231528' => 'Inverter 30',
                '1901232886' => 'Inverter 31',
                '1901232322' => 'Inverter 32',
                '1901230294' => 'Inverter 33',
                '1901230667' => 'Inverter 34',
                '1901232350' => 'Inverter 35',
                '1901231891' => 'Inverter 36',
                '1901232352' => 'Inverter 37',
                '1901232805' => 'Inverter 38',
                '1901232805' => 'Inverter 39',
                '1901230428' => 'Inverter 40',
                '1901232897' => 'Inverter 41',
                '1901230665' => 'Inverter 42',
                '1901233319' => 'Inverter 43',
                '1901233233' => 'Inverter 44',
            ],
        ];
    }
    return $projects[$url_akses][$sn] ?? 'Inverter';
}
