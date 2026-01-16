<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class AnnouncementNotif extends BaseController
{
    protected $session;
    protected $agentModel;
    protected $bannerModel;
    protected $db;
    public function __construct()
    {
       
        $this->db = \Config\Database::connect();
        $this->session = \Config\Services::session();
    }

    public function index()
    {
        if (!$this->session->has('loggedIn')) {
            $this->session->destroy();
            return redirect()->to(base_url('welcome'));
        }else{
            return view('AnnouncementNotif');
        }

    }

}
