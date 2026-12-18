<?php

namespace App\Models;

use Config\Database;
use CodeIgniter\Model;

class UserModel extends Model
{
    protected $db2;

    public function __construct()
    {
        parent::__construct();
        $this->db2 = Database::connect('database2');
    }

    public function getUserById($user_id)
    {
        return $this->db2->table('tb_user')
            ->select('tb_user.*, tb_unit.nama_unit')
            ->join('tb_unit', 'tb_unit.id_unit = tb_user.id_unit', 'left')
            ->where('tb_user.id_user', $user_id)
            ->get()
            ->getRowArray();
    }

    // public function getUserBypermision($username)
    // {
    //     return $this->db2->table('tb_user u')
    //         // ->select('u.*')
    //         ->select('u.*, p.core')
    //         ->join('tb_master_permission_apps p', 'p.id_user = u.id_user')
    //         ->where('u.username', $username)
    //         ->get()
    //         ->getRowArray();
    // }

    // public function getUserBypermision($username)
    // {
    //     return $this->db2->table('tb_user u')
    //         ->select('u.*, p.core')
    //         ->join('tb_master_permission_apps p', 'p.id_user = u.id_user')
    //         ->where('u.username', $username)
    //         ->where('p.core IS NOT NULL', null, false)
    //         ->where('p.core !=', '')
    //         ->get()
    //         ->getRowArray();
    // }

    public function getUserBypermision($username)
    {
        return $this->db2->table('tb_user u')
            // ->select('u.*')
            ->select('u.*, p.arm')
            ->join('tb_master_permission_apps p', 'p.id_user = u.id_user')
            ->where('u.username', $username)
            ->get()
            ->getRowArray();
    }


    public function getOperatorUser($id_project)
    {
        return $this->db->table('tb_user')
            ->select('tb_user.*')
            ->where('tb_user.id_project', $id_project)
            ->get();
    }
    public function updateUserProfile($id_user, $data)
    {
        return $this->db2->table('tb_user')
            ->where('id_user', $id_user)
            ->update($data);
    }



    // notification select
    public function getUserNotificationSettings($user_id, $app_code = 'arm')
    {
        $builder = $this->db2->table('tb_master_settings_apps msa');

        $builder->select([
            'msa.id',
            'msa.app_code',
            'msa.code',
            'msa.name',
            'msa.description',
            'msa.category',
            'msa.icon',

            'uns.id AS user_notification_id',
            'uns.user_id',
            'uns.notification_type_id',
            'COALESCE(uns.is_enable, 1) AS is_enable',

            // Sleep Mode pakai datetime langsung
            'uns.start_date',
            'uns.end_date',

            'uns.created_at',
            'uns.created_by',
            'uns.update_at',
            'uns.update_by'
        ]);

        $builder->join(
            'tb_user_notification_settings uns',
            'uns.notification_type_id = msa.id AND uns.user_id = ' . (int) $user_id,
            'left'
        );

        $builder->where('msa.app_code', $app_code);
        $builder->orderBy('msa.id', 'ASC');

        return $builder->get()->getResultArray();
    }

    public function getUserNotificationSettingById($user_id, $notification_type_id)
    {
        $builder = $this->db2->table('tb_user_notification_settings');

        $builder->where('user_id', $user_id);
        $builder->where('notification_type_id', $notification_type_id);

        return $builder->get()->getRowArray();
    }

    public function insertUserNotificationSetting($data)
    {
        return $this->db2
            ->table('tb_user_notification_settings')
            ->insert($data);
    }

    public function updateUserNotificationSetting($id, $data)
    {
        return $this->db2
            ->table('tb_user_notification_settings')
            ->where('id', $id)
            ->update($data);
    }
}
