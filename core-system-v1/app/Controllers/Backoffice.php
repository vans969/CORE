<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use App\Controllers\BaseController;

date_default_timezone_set('Asia/Jakarta');
class Backoffice extends BaseController
{
    protected $userModel;
    protected $helpers = ['form', 'url'];

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->userModel = new UserModel();
    }

    public function index()
    {
        helper('core_access');
        if (session()->get('login') && coreUserPlants(session()->get('id_user')) !== null) {
            return redirect()->to(coreUserLandingUrl(session()->get('id_user')));
        }
        $data['title'] = 'Login Page';
        return view('v_login', $data);
    }


    public function login()
    {
        $validation = \Config\Services::validation();

        $rules = [
            'username' => 'required',
            'password' => 'required'
        ];

        if (!$this->validate($rules)) {
            // return redirect()->to('/backoffice')->withInput()->with('validation', $validation);
            return redirect()->to('https://ieps.solar-archipelago.id/');
        }
        return $this->_login();
    }


    private function _login()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        // var_dump($username);
        // die;

        // $user = $this->userModel->where('username', $username)->first();
        $user = $this->userModel->getUserBypermision($username);

        if ($user) {
            if ($user['status'] == 1) {
                if (password_verify($password, $user['password'])) {
                    if (in_array($user['id_role'], [1, 2, 7, 8, 10])) {
                        $sessionData = [
                            'id_role'    => $user['id_role'],
                            'nama_user'  => $user['nama_user'],
                            'id_user'    => $user['id_user'],
                            'id_unit'    => $user['id_unit'],
                            'id_dept'    => $user['id_dept'],
                            'id_jabatan' => $user['id_jabatan'],
                            'role_app'   => $user['core'],
                            'login'      => true
                        ];
                        session()->set($sessionData);
                        helper('core_access');
                        return redirect()->to(coreUserLandingUrl($user['id_user']));
                    }
                    session()->setFlashdata('message', 'Access Denied');
                    return redirect()->to('/backoffice');
                }
                session()->setFlashdata('message', 'Wrong Password');
                return redirect()->to('/backoffice');
            }
            session()->setFlashdata('message', 'Account Not Active');
            return redirect()->to('/backoffice');
        }
        session()->setFlashdata('message', 'Username not found');
        return redirect()->to('/backoffice');
    }

    public function validateapp($username)
    {
        helper('encryption');
        // $username = decrypt_url($username);
        $session = session();
        $db = \Config\Database::connect('database2');

        // $user = $this->userModel->where('username', $username)->first();
        $user = $this->userModel->getUserBypermision($username);


        if ($user) {
            if ($user['status'] == 1) {
                $sessionData = [
                    'id_role'    => $user['id_role'],
                    'nama_user'  => $user['nama_user'],
                    'id_user'    => $user['id_user'],
                    'id_unit'    => $user['id_unit'],
                    'id_jabatan' => $user['id_jabatan'],
                    'role_app'   => $user['core'],
                    'login'      => true
                ];
                session()->set($sessionData);


                // INSERT LOG
                // $db->table('tb_log')->insert([
                //     'id_user'    => $user['id_user'],
                //     'session_id' => session_id(),
                //     'ip_address' => $this->request->getIPAddress(),
                //     'user_agent' => $this->request->getUserAgent()->getAgentString(),
                //     'login_at'   => date('Y-m-d H:i:s'),
                //     'status'     => 'login'
                // ]);

                // simpan id_log ke session (penting)
                // $session->set('log_id', $db->insertID());

                helper('core_access');
                return redirect()->to(coreUserLandingUrl($user['id_user']));
            } else {
                session()->setFlashdata('message', '<div class="alert alert-danger">Akun ini belum aktif</div>');
                return redirect()->to('https://ieps.solar-archipelago.id/dashboard?access=denied&app=CORE');
            }
        } else {
            // die;
            session()->setFlashdata('message', '<div class="alert alert-danger">Username tidak terdaftar</div>');
            return redirect()->to('https://ieps.solar-archipelago.id/dashboard?access=denied&app=CORE');
        }
    }

    public function logout()
    {
        session()->destroy();
        session()->setFlashdata('message', 'Thank You');
        return redirect()->to('https://ieps.solar-archipelago.id/');
    }
}
