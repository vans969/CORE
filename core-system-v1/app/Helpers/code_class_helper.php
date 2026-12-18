<?php

function generatKode()
{
    $characters = "ABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890zyxwvutsrqponmlkjihgfedcba@!";
    return substr(str_shuffle($characters), 0, 6);
}


function statusLogistic($status)
{
    if ($status == 0) {
        return '<span style="color: #F69022;">Submitted</span>';
    } elseif ($status == 1) {
        return '<span style="color: #2C65EB;">Delivered</span>';
    } elseif ($status == 2) {
        return '<span style="color: #2C65EB;">Received</span>';
    } elseif ($status == 3) {
        return '<span style="color: #2C65EB;">Inspection</span>';
    } elseif ($status == 4) {
        return '<span style="color: #0D9900;">Approved</span>';
    } else {
        return '-';
    }
}

function milestoneStyle($stepStatus, $currentStatus, $isRejected = false)
{
    if ($isRejected && $stepStatus <= $currentStatus) {
        return ['color' => '#D61354', 'dot' => '#D61354'];
    }

    if ($stepStatus <= $currentStatus) {
        return ['color' => '#0066CC', 'dot' => '#0066CC'];
    }

    return ['color' => '#8A8A8A', 'dot' => '#8A8A8A'];
}

function formatDecimal($value)
{
    if (!is_numeric($value)) {
        return '0,00';
    }

    // format 2 angka di belakang koma
    return number_format((float)$value, 2, ',', '');
}
