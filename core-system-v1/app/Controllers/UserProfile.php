<?php

namespace App\Controllers;

use Config\Database;
use App\Models\UserModel;

class UserProfile extends BaseController
{
    protected $db;
    protected $UserModel;


    public function __construct()
    {
        $this->db = Database::connect();
        $this->UserModel = new UserModel();
    }


    public function index($type = 'edit_profile'): string
    {
        $session   = session();
        $code_app = 'core';
        $data['code_app'] = $code_app;
        $data['title'] = "Profile";
        $data['side_title'] = "Profile";
        $id_user = session()->get('id_user');
        $data['role_app'] = session()->get('role_app');
        // $data['project'] = $this->DashboardModel->getprojectbycategory();
        
        // Notification Settings (master + user setting)
        $data['notification_settings'] = $this->UserModel->getUserNotificationSettings($id_user, $code_app);

        $data['type'] = $type;
        $data['user'] = $this->UserModel->getUserById($id_user);


        return view('profile/index', $data);
    }
    public function save()
    {
        $id_user = session()->get('id_user');
        $file    = $this->request->getFile('profile_image');
        $removeImage  = $this->request->getPost('remove_image');

        $dataUpdate = [
            'nama_user' => $this->request->getPost('nama_user'),
            'email'     => $this->request->getPost('email'),
            'no_hp'     => $this->request->getPost('no_hp'),
        ];
        // kalau user klik delete
        if ($removeImage == '1') {
            $dataUpdate['profile_image']      = null;
            $dataUpdate['profile_image_name'] = null;
            $dataUpdate['profile_image_mime'] = null;
        }

        // kalau user pilih file baru, override delete
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $allowedMime = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
            $mimeType    = $file->getMimeType();

            if (!in_array($mimeType, $allowedMime)) {
                return redirect()->back()->with('error', 'Format file harus JPG, JPEG, PNG, atau WEBP');
            }

            if ($file->getSize() > 2 * 1024 * 1024) {
                return redirect()->back()->with('error', 'Ukuran file maksimal 2 MB');
            }

            $dataUpdate['profile_image']      = file_get_contents($file->getTempName());
            $dataUpdate['profile_image_name'] = $file->getClientName();
            $dataUpdate['profile_image_mime'] = $mimeType;
        }
        $this->UserModel->updateUserProfile($id_user, $dataUpdate);
        session()->setFlashdata(
            'messageAlert',
            $this->messageAlert('success', 'Success')
        );
        return redirect()->back();

        // return redirect()->to(base_url('UserProfile'))->with('success', 'Profile berhasil disimpan');
    }

    public function image($id_user)
    {
        $user = $this->UserModel->getUserById($id_user);

        if (!$user || empty($user['profile_image'])) {
            return $this->response->setStatusCode(404, 'Image not found');
        }

        return $this->response
            ->setHeader('Content-Type', $user['profile_image_mime'])
            ->setBody($user['profile_image']);
    }

    public function changePassword()
    {
        $id_user = session()->get('id_user');

        $oldPassword     = trim($this->request->getPost('old_password'));
        $newPassword     = trim($this->request->getPost('new_password'));
        $confirmPassword = trim($this->request->getPost('confirm_password'));

        $user = $this->UserModel->getUserById($id_user);

        if (empty($oldPassword) || empty($newPassword) || empty($confirmPassword)) {
            session()->setFlashdata(
                'messageAlert',
                $this->messageAlert('error', 'All password fields must be filled')
            );
            return redirect()->back();
        }

        // cek old password bcrypt
        if (!password_verify($oldPassword, $user['password'])) {
            session()->setFlashdata(
                'messageAlert',
                $this->messageAlert('error', 'Old password is incorrect')
            );
            return redirect()->back();
        }

        // cek password baru dan confirm
        if ($newPassword !== $confirmPassword) {
            session()->setFlashdata(
                'messageAlert',
                $this->messageAlert('error', 'New password and confirmation do not match')
            );
            return redirect()->back();
        }

        // optional: cegah password baru sama dengan password lama
        if (password_verify($newPassword, $user['password'])) {
            session()->setFlashdata(
                'messageAlert',
                $this->messageAlert('warning', 'New password must be different from old password')
            );
            return redirect()->back();
        }

        $newHashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

        $this->UserModel->updateUserProfile($id_user, [
            'password' => $newHashedPassword
        ]);

        session()->setFlashdata(
            'messageAlert',
            $this->messageAlert('success', 'Password changed successfully')
        );

        return redirect()->back();
    }
    
    
    
    
    /**
     * Toggle notification ON / OFF
     */
    public function updateNotificationSetting()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Invalid request'
            ]);
        }

        $session = session();

        $id_user = $session->get('id_user');

        $notification_type_id = $this->request->getPost('notification_type_id');
        $is_enable            = $this->request->getPost('is_enable');

        if (empty($notification_type_id)) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Notification type required'
            ]);
        }

        // Check existing setting
        $existing = $this->UserModel->getUserNotificationSettingById($id_user, $notification_type_id);

        $payload = [
            'user_id' => $id_user,
            'notification_type_id' => $notification_type_id,
            'is_enable' => (int) $is_enable,
            'update_at' => date('Y-m-d H:i:s'),
            'update_by' => $id_user,
        ];

        if ($existing) {
            // Update existing
            $this->UserModel->updateUserNotificationSetting($existing['id'], $payload);
        } else {
            // Insert new
            $payload['created_at'] = date('Y-m-d H:i:s');
            $payload['created_by'] = $id_user;

            $this->UserModel->insertUserNotificationSetting($payload);
        }

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Notification setting updated successfully'
        ]);
    }


    /**
     * Sleep Mode Save
     */
    public function updateSleepMode()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Invalid request'
            ]);
        }

        $id_user = session()->get('id_user');

        $notification_type_id = $this->request->getPost('notification_type_id');

        $start_date = $this->request->getPost('start_date');
        $end_date   = $this->request->getPost('end_date');
        $start_time = $this->request->getPost('start_time');
        $end_time   = $this->request->getPost('end_time');

        if (
            empty($notification_type_id) ||
            empty($start_date) ||
            empty($end_date) ||
            empty($start_time) ||
            empty($end_time)
        ) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Required field missing'
            ]);
        }

        // Gabungkan 4 input modal menjadi 2 kolom timestamp DB
        $start_datetime = date('Y-m-d H:i:s', strtotime($start_date . ' ' . $start_time));
        $end_datetime   = date('Y-m-d H:i:s', strtotime($end_date . ' ' . $end_time));

        $existing = $this->UserModel->getUserNotificationSettingById($id_user, $notification_type_id);

        $payload = [
            'user_id' => $id_user,
            'notification_type_id' => $notification_type_id,
            'is_enable' => 1,
            'start_date' => $start_datetime,
            'end_date' => $end_datetime,
            'update_at' => date('Y-m-d H:i:s'),
            'update_by' => $id_user,
        ];

        if ($existing) {
            $this->UserModel->updateUserNotificationSetting($existing['id'], $payload);
        } else {
            $payload['created_at'] = date('Y-m-d H:i:s');
            $payload['created_by'] = $id_user;

            $this->UserModel->insertUserNotificationSetting($payload);
        }

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Sleep mode updated successfully'
        ]);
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
