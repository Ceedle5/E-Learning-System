<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\SystemModuleModel;
class Module extends BaseController
{
    protected $session;
    protected $db;
    protected $helper;
   protected $moduleModel;

    public function __construct(){
        $this->db = \Config\Database::connect();
        $this->session = \Config\Services::session();
        $this->moduleModel = new SystemModuleModel();
        helper('utility');
        $this->session->start();

    }
	
    public function index() {
		if(!$this->session->has('loggedIn')) {
            $this->session->destroy();
            return redirect()->to('welcome');
        }else{
			 $data = [
				'fullName' => $this->session->FullName
			];
            return view('behavior_view',$data);
        }
    }

	public function fetchUserModule() {
		if(!$this->session->has('loggedIn')) {
            $this->session->destroy();
            return redirect()->to('welcome');
        }else{
			$role = $this->session->UserRole;		
			$module = $this->moduleModel->getUserModules($role);

			return $this->response->setJSON($module); 
		}	
	}

}
?>
