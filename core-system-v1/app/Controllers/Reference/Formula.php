<?php

namespace App\Controllers\Reference;

use App\Controllers\BaseController;
use Config\Database;



class Formula extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function index()
    {
        $data['title'] = 'CORE';
        $data['no'] = 2;
        $data['side_title'] = 'glossary';
        $data['subtitle'] = 'Formula';
        return view('reference/v_formula', $data);
    }

    public function messageAlert($type, $title)
    {
        $messageAlert = "
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        Toast.fire({
            icon: '$type',
            title: '$title'
        });
        ";
        return $messageAlert;
    }
}
