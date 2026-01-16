<?php

namespace App\Controllers;
use App\Models\UsersModel;

class ChangePassword extends BaseController
{
    protected $session;
    protected $bannerModel;
    protected $db;
    public function __construct(){
        $this->db = \Config\Database::connect();
        $this->session = \Config\Services::session();
        $this->session->start();
        // $this->userModel = new UsersModel();
    }
    public function index()
    {
        if (!$this->session->has('loggedIn')) {
            $this->session->destroy();
            return redirect()->to(base_url('welcome'));
        } else {
            return view('changepassword_view');
        }
    }

    public function change_pass()
    {
        if (!$this->session->has('loggedIn')) {
            $this->session->destroy();
            return redirect()->to(base_url('welcome'));
        } else {
            return view('changepassword_view');
        }
    }

    public function update_password()
{
    $pass = $this->request->getVar('new_pass');
    $id = $this->session->get('UserID');
    // $hashedPassword = password_hash($pass, PASSWORD_DEFAULT);
    $data = ['UserPassword' => sha1(md5($pass))];
    // $this->userModel->change_password($id, $data);
    $response = ['status' => '1'];

    return $this->response->setJSON($response);
}

}
