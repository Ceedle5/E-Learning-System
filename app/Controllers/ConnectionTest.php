<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class ConnectionTest extends Controller
{
    protected $lambretta;
    protected $db;
    protected $paccss;
    protected $sandbox;


    public function __construct()
    {
        $this->lambretta = \Config\Database::connect('ffe');
        $this->paccss = \Config\Database::connect('paccss');
        $this->sandbox = \Config\Database::connect('sandbox');



        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        if ($this->lambretta->connect()) {
            echo 'Connected to FFE database';
        } else {
            echo 'Failed to connect to FFE database';
        }
    }


    public function sandbox(){
        if ($this->sandbox->connect()){
            echo 'Connected to SandBox';
        } else {
            echo 'Failed to connect to sandbox';
        }
    }


    public function test()
    {
        if ($this->db->connect()) {
            echo 'Connected to Default database';
        } else {
            echo 'Failed to connect to Default database';
        }
    }

    public function tests()
    {
        if ($this->paccss->connect()) {
            echo 'Connected to PACCS database';
        } else {
            echo 'Failed to connect to Default database';
        }
    }
}
