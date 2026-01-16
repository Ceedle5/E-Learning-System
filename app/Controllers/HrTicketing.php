<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\HrTicketing;





class HrTicketing extends BaseController
{
    protected $session;
    protected $ffeDb;
    protected $hrModel;




    public function __construct()
    {
        $this->ffeDb = \Config\Database::connect('ffe');
        $this->session = \Config\Services::session();
        $this->hrModel = new HrTicketing();
    }


    public function index()
    {

        if (!$this->session->has('loggedIn')) {

            $this->session->destroy();
            return redirect()->to(base_url('welcome'));
        } else {
            return view('HrTicketing');
        }
    }


    public function AddressTo()
    {
        $data = $this->hrModel->ToAddress();

        return $this->response->setJSON($data);
    }
}
