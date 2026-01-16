<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class UserProfile extends BaseController
{
    protected $session;
    protected $db;

    public function __construct(){
        $this->db = \Config\Database::connect();
        $this->session = \Config\Services::session();
        $this->session->start();
    }

    public function index(){
        if(!$this->session->has('loggedIn')){
            $this->session->destroy();
            return redirect()->to(base_url('welcome'));
        }else{
            return view('userprofile_view');
        }
    }

}    