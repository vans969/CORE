<?php

namespace App\Controllers\Reference;

use App\Controllers\BaseController;
use Config\Database;



class Glossary extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function index($action = 'en')
    {
        $data['title'] = 'CORE';
        $data['no'] = 1;
        if ($action == 'en') {
            $data['no_'] = 'en';
            $data['subtitle'] = 'Glossary';
        } else {
            $data['no_'] = 'id';
            $data['subtitle'] = 'Glosarium';

        }
        $data['side_title'] = 'glossary';
        return view('reference/v_glossary', $data);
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
