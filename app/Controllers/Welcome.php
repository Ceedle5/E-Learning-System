<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Welcome extends BaseController
{
    protected $session;
    protected $d;
    
    public function __construct()
    {
        $this->session = \Config\Services::session();
        $this->session->start();
    }
    
    public function index()
    {
        if (!$this->session->has('loggedIn')) {
            $this->session->remove(['ObokCode', 'UserID', 'MobileNbr', 'Email', 'FirstName', 'UserRole', 'IsAdmin', 'AgreedToTerms', 'loggedIn', 'AID', 'KEY']);
            $this->session->destroy();

            return view('welcome_message');
        } else {
            return redirect()->to(base_url('Dashboard'));
        }
    }
}




// <?php

// namespace App\Controllers;

// use App\Controllers\BaseController;

// class Welcome extends BaseController
// {
//     protected $session;
//     protected $ffe;
//         protected $db;

//     public function __construct()
//     {
//         $this->session = \Config\Services::session();
//         $this->ffe = \Config\Database::connect('ffe');
//         $this->db = \Config\Database::connect();

//         $this->session->start();
        
//     }
    
//     public function index()
//     {
//        if($this->ffe->connect()){
//             echo 'Connected to Default database';
//         } else {
//             echo 'Failed to connect to Default database';
//         }
//     }

    
// }
